<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BeautyProfile;
use App\Models\ChatMessage;
use App\Models\IngredientLibrary;
use App\Models\Order;
use App\Models\Product;
use App\Models\SkincareFaq;
use App\Models\SkinGuide;
use App\Models\Ticket;
use App\Models\TicketMessage;

class BeautyChatController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $messages = $user
            ? ChatMessage::where('user_id', $user->id)->orderBy('id', 'asc')->get()
            : collect();
        $profile = $user ? $user->beautyProfile : null;

        return view('beauty-chat', compact('messages', 'profile'));
    }

    private function sendBotResponse($user, string $replyText)
    {
        if ($user) {
            ChatMessage::create([
                'user_id' => $user->id,
                'sender'  => 'bot',
                'message' => $replyText,
            ]);
        }

        $profile = $user ? $user->fresh()->beautyProfile : null;

        return response()->json([
            'status'  => 'success',
            'reply'   => $replyText,
            'profile' => $profile ? [
                'skin_type'     => ucfirst($profile->skin_type),
                'skin_concerns' => ucfirst($profile->skin_concerns),
                'allergies'     => ucfirst($profile->allergies),
            ] : null,
        ]);
    }

    public function sendMessage(Request $request)
    {
        set_time_limit(60);

        $request->validate([
            'message' => 'required|string',
        ]);

        $user = auth()->user();
        $userMessage = $request->input('message');
        $msgLower = strtolower($userMessage);
        $userName = $user ? $user->name : 'Kak';

        if ($user) {
            ChatMessage::create([
                'user_id' => $user->id,
                'sender'  => 'user',
                'message' => $userMessage,
            ]);
        }

        // ==========================================
        // 0. SAPAAN & DAFTAR KEMAMPUAN BOT
        // ==========================================
        if (
            str_contains($msgLower, 'bisa apa') ||
            str_contains($msgLower, 'fitur') ||
            str_contains($msgLower, 'bantu apa') ||
            in_array(trim($msgLower), ['halo', 'hai', 'hi', 'p', 'pagi', 'siang', 'sore', 'malam'])
        ) {
            $reply = "Halo {$userName}! Aku Beauty AI Butler, asisten konsultasi skincare dan layanan pelanggan kamu. Berikut beberapa hal yang bisa aku bantu:\n\n"
                . "- Konsultasi & Deteksi Tipe Kulit: Membantu mengenali apakah kulitmu kering, berminyak, normal, kombinasi, atau sensitif, serta menyimpannya ke profilmu.\n"
                . "- Rekomendasi Produk & Filter Budget: Mencarikan cleanser, toner, serum, moisturizer, hingga sunscreen sesuai tipe kulit, alergi, dan anggaran kamu.\n"
                . "- Kamus Bahan Aktif & Edukasi Skincare: Mengecek fungsi bahan (Niacinamide, Retinol, Salicylic Acid, dll), keamanan ibu hamil, serta urutan skincare.\n"
                . "- Pelacakan & Pembatalan Pesanan: Mengecek status pengiriman dan nomor resi paket kamu.\n"
                . "- Layanan Komplain (Helpdesk): Membuat tiket bantuan resmi jika pesanan rusak atau tidak sesuai.\n\n"
                . "Ada yang ingin kamu tanyakan atau konsultasikan sekarang?";

            return $this->sendBotResponse($user, $reply);
        }

        // ==========================================
        // 0.5. AUTO-DETECT & SIMPAN PROFIL KULIT (TIPE, ALERGI, KELUHAN)
        // ==========================================
        if ($user) {
            $existingProfile = $user->beautyProfile;
            $detectedSkinType = null;
            $detectedAllergy = null;
            $detectedConcern = null;

            if (str_contains($msgLower, 'kombinasi')) {
                $detectedSkinType = 'kombinasi';
            } elseif (str_contains($msgLower, 'berminyak') || str_contains($msgLower, 'oily')) {
                $detectedSkinType = 'berminyak';
            } elseif (str_contains($msgLower, 'kering') || str_contains($msgLower, 'dry')) {
                $detectedSkinType = 'kering';
            } elseif (str_contains($msgLower, 'sensitif') || str_contains($msgLower, 'sensitive')) {
                $detectedSkinType = 'sensitif';
            } elseif (str_contains($msgLower, 'normal')) {
                $detectedSkinType = 'normal';
            }

            if (str_contains($msgLower, 'alergi') || str_contains($msgLower, 'hindari') || str_contains($msgLower, 'sensitif sama')) {
                if (str_contains($msgLower, 'fragrance') || str_contains($msgLower, 'parfum') || str_contains($msgLower, 'pewangi')) {
                    $detectedAllergy = 'fragrance';
                } elseif (str_contains($msgLower, 'alkohol') || str_contains($msgLower, 'alcohol')) {
                    $detectedAllergy = 'alkohol';
                } elseif (str_contains($msgLower, 'retinol')) {
                    $detectedAllergy = 'retinol';
                }
            }

            if (str_contains($msgLower, 'jerawat') || str_contains($msgLower, 'bruntusan')) {
                $detectedConcern = 'jerawat dan bruntusan';
            } elseif (str_contains($msgLower, 'kusam') || str_contains($msgLower, 'flek') || str_contains($msgLower, 'bekas')) {
                $detectedConcern = 'kulit kusam dan noda hitam';
            } elseif (str_contains($msgLower, 'kemerahan') || str_contains($msgLower, 'iritasi') || str_contains($msgLower, 'barrier')) {
                $detectedConcern = 'kemerahan dan skin barrier';
            } elseif (str_contains($msgLower, 'komedo') || str_contains($msgLower, 'pori')) {
                $detectedConcern = 'komedo dan pori-pori besar';
            }

            $isAskingOptions = str_contains($msgLower, 'atau') || str_contains($msgLower, 'apa ya');

            if (($detectedSkinType && !$isAskingOptions) || $detectedAllergy || $detectedConcern) {
                BeautyProfile::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'skin_type'     => ($detectedSkinType && !$isAskingOptions) ? $detectedSkinType : ($existingProfile->skin_type ?? 'semua jenis kulit'),
                        'skin_concerns' => $detectedConcern ?? ($existingProfile->skin_concerns ?? 'perawatan harian'),
                        'allergies'     => $detectedAllergy ?? ($existingProfile->allergies ?? 'tidak ada'),
                    ]
                );
                $user->load('beautyProfile');
            }
        }

        // ==========================================
        // 1. FITUR OMNIDESK: TIKET KOMPLAIN / HELPDESK
        // ==========================================
        if (
            str_contains($msgLower, 'komplain') ||
            str_contains($msgLower, 'keluhan') ||
            str_contains($msgLower, 'rusak') ||
            str_contains($msgLower, 'salah kirim') ||
            str_contains($msgLower, 'rembes') ||
            str_contains($msgLower, 'tiket')
        ) {
            if ($user) {
                $ticketNumber = 'TCK-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

                $ticket = Ticket::create([
                    'user_id'       => $user->id,
                    'ticket_number' => $ticketNumber,
                    'subject'       => 'Keluhan Pelanggan: ' . substr($userMessage, 0, 40) . '...',
                    'status'        => 'open',
                    'priority'      => 'high',
                ]);

                TicketMessage::create([
                    'ticket_id'   => $ticket->id,
                    'user_id'     => $user->id,
                    'sender_type' => 'user',
                    'message'     => $userMessage,
                ]);

                $botResponse = "Laporan keluhan kamu sudah kami terima dan tiket bantuan resmi berhasil dibuat:\n\n"
                    . "- No. Tiket: #" . $ticketNumber . "\n"
                    . "- Status: Menunggu Respon Tim CS\n"
                    . "- Prioritas: Tinggi\n\n"
                    . "Tim customer support kami akan segera meninjau kendala ini. Kamu bisa memantau perkembangannya melalui menu bantuan.";

                TicketMessage::create([
                    'ticket_id'   => $ticket->id,
                    'user_id'     => null,
                    'sender_type' => 'bot',
                    'message'     => $botResponse,
                ]);

                return $this->sendBotResponse($user, $botResponse);
            }
        }

        // ==========================================
        // 2. FITUR OMNIDESK: CEK STATUS / BATAL PESANAN
        // ==========================================
        if (
            str_contains($msgLower, 'pesan') ||
            str_contains($msgLower, 'status') ||
            str_contains($msgLower, 'lacak') ||
            str_contains($msgLower, 'resi') ||
            str_contains($msgLower, 'paket') ||
            str_contains($msgLower, 'order')
        ) {
            if ($user) {
                $latestOrder = Order::where('user_id', $user->id)->latest()->first();

                if ($latestOrder) {
                    if (str_contains($msgLower, 'batal') || str_contains($msgLower, 'cancel')) {
                        if ($latestOrder->status === 'Diproses') {
                            $latestOrder->update(['status' => 'Dibatalkan']);
                            return $this->sendBotResponse(
                                $user,
                                "Permintaan pembatalan berhasil diproses!\n\nPesanan #" . $latestOrder->order_number . " (" . $latestOrder->product_name . ") telah dibatalkan. Pengembalian dana akan diproses dalam 1x24 jam."
                            );
                        }

                        if ($latestOrder->status === 'Dikirim') {
                            return $this->sendBotResponse(
                                $user,
                                "Mohon maaf, pesanan #" . $latestOrder->order_number . " sudah masuk tahap pengiriman kurir (Resi: " . ($latestOrder->tracking_number ?? '-') . ") sehingga tidak dapat dibatalkan otomatis melalui chat. Silakan ajukan retur setelah paket diterima ya."
                            );
                        }

                        return $this->sendBotResponse(
                            $user,
                            "Pesanan #" . $latestOrder->order_number . " saat ini berstatus: " . $latestOrder->status . "."
                        );
                    }

                    $resiInfo = $latestOrder->tracking_number
                        ? "\n- No. Resi: " . $latestOrder->tracking_number
                        : "\n- No. Resi: Sedang disiapkan tim gudang";

                    return $this->sendBotResponse(
                        $user,
                        "Halo {$userName}! Berikut rincian pesanan terbaru kamu:\n\n"
                            . "- No. Pesanan: #" . $latestOrder->order_number . "\n"
                            . "- Produk: " . $latestOrder->product_name . "\n"
                            . "- Status: " . $latestOrder->status
                            . $resiInfo . "\n\nAda yang ingin ditanyakan lagi seputar pesanan ini?"
                    );
                }

                return $this->sendBotResponse(
                    $user,
                    "Halo {$userName}, kamu belum memiliki riwayat pesanan aktif. Mau konsultasi skincare terlebih dahulu?"
                );
            }
        }

        // ==========================================
        // 2.5. FITUR KONSULTASI: DETEKSI TIPE KULIT
        // ==========================================
        if (
            str_contains($msgLower, 'tipe kulit') ||
            str_contains($msgLower, 'jenis kulit') ||
            str_contains($msgLower, 'kulitku apa') ||
            str_contains($msgLower, 'kulit aku apa') ||
            str_contains($msgLower, 'cara tahu kulit')
        ) {
            $guides = SkinGuide::all();
            $skinTestReply = "Halo {$userName}! Untuk mengetahui tipe kulitmu, lakukan tes 30 menit setelah mencuci muka (tanpa memakai skincare apa pun), lalu cocokkan dengan panduan berikut:\n\n";

            foreach ($guides as $g) {
                $skinTestReply .= "- {$g->skin_type}\n";
                $skinTestReply .= "  Ciri-ciri: {$g->characteristics}\n";
                $skinTestReply .= "  Saran Perawatan: {$g->care_tips}\n\n";
            }

            $skinTestReply .= "Dari ciri-ciri di atas, mana yang paling sesuai dengan kondisi wajahmu saat ini? Beri tahu aku ya agar langsung aku simpan ke profilmu dan carikan produknya!";

            return $this->sendBotResponse($user, $skinTestReply);
        }

        // ==========================================
        // 2.6. FITUR KONSULTASI: KAMUS BAHAN AKTIF
        // ==========================================
        $matchedIngredient = IngredientLibrary::all()->first(function ($ing) use ($msgLower) {
            $baseName = strtolower(trim(explode('(', $ing->name)[0]));
            return !empty($baseName) && str_contains($msgLower, $baseName);
        });

        if (
            $matchedIngredient &&
            (str_contains($msgLower, 'fungsi') ||
             str_contains($msgLower, 'manfaat') ||
             str_contains($msgLower, 'kandungan') ||
             str_contains($msgLower, 'bahan') ||
             str_contains($msgLower, 'gabung') ||
             str_contains($msgLower, 'campur') ||
             str_contains($msgLower, 'hamil') ||
             str_contains($msgLower, 'apa itu'))
        ) {
            $pregStatus = $matchedIngredient->pregnancy_safe ? 'Aman digunakan (konsultasikan juga ke dokter)' : 'Sebaiknya dihindari saat hamil/menyusui';
            $ingReply = "Halo {$userName}! Berikut informasi lengkap mengenai kandungan {$matchedIngredient->name}:\n\n"
                . "- Manfaat Utama: {$matchedIngredient->benefits}\n"
                . "- Cocok Digabung Dengan: {$matchedIngredient->good_with}\n"
                . "- Hindari Digabung Dengan: {$matchedIngredient->avoid_with}\n"
                . "- Keamanan Ibu Hamil: {$pregStatus}\n\n"
                . "Mau aku carikan produk yang mengandung {$matchedIngredient->name} dan cocok untuk kulitmu?";

            return $this->sendBotResponse($user, $ingReply);
        }

        // ==========================================
        // 2.7. FITUR KONSULTASI: EDUKASI & FAQ SKINCARE
        // ==========================================
        $matchedFaq = SkincareFaq::all()->first(function ($faq) use ($msgLower) {
            $keywords = array_map('trim', explode(',', strtolower($faq->keywords)));
            foreach ($keywords as $kw) {
                if (!empty($kw) && str_contains($msgLower, $kw)) {
                    return true;
                }
            }
            return false;
        });

        if ($matchedFaq) {
            $faqReply = "Halo {$userName}! Mengenai {$matchedFaq->topic}, berikut penjelasannya:\n\n{$matchedFaq->answer}\n\nAda keluhan kulit atau produk tertentu yang ingin kamu konsultasikan lagi?";
            return $this->sendBotResponse($user, $faqReply);
        }

        // ==========================================
        // 3. RETRIEVAL & FILTER SQL (BUDGET, KATEGORI, ALERGI)
        // ==========================================
        $profile = $user ? $user->beautyProfile : null;
        $skinType = $profile->skin_type ?? 'semua jenis kulit';
        $concerns = $profile->skin_concerns ?? 'perawatan harian';
        $allergies = $profile->allergies ?? 'tidak ada';

        // Deteksi kategori yang diminta user
        $requestedCategory = null;
        $categoriesMap = [
            'cleanser'    => 'Cleanser',
            'sabun'       => 'Cleanser',
            'cuci muka'   => 'Cleanser',
            'toner'       => 'Toner',
            'essence'     => 'Essence',
            'serum'       => 'Serum',
            'moisturizer' => 'Moisturizer',
            'pelembap'    => 'Moisturizer',
            'pelembab'    => 'Moisturizer',
            'sunscreen'   => 'Sunscreen',
            'tabir surya' => 'Sunscreen',
            'masker'      => 'Masker',
            'eye'         => 'Eye Care',
            'lip'         => 'Lip Care',
        ];
        foreach ($categoriesMap as $kw => $catName) {
            if (str_contains($msgLower, $kw)) {
                $requestedCategory = $catName;
                break;
            }
        }

        // Deteksi batas budget (misal: "di bawah 100 ribu", "maksimal 50rb", "under 80000")
        $maxBudget = null;
        if (preg_match('/(\d+)\s*(rb|ribu)/i', $msgLower, $matches)) {
            $maxBudget = (int) $matches[1] * 1000;
        } elseif (preg_match('/(bawah|maksimal|under|kurang dari)\s*rp\.?\s*(\d{4,6})/i', $msgLower, $matches)) {
            $maxBudget = (int) $matches[2];
        }

        // Bangun Query Terstruktur untuk Retrieval
        $productQuery = Product::query();
        if ($requestedCategory) {
            $productQuery->where('category', $requestedCategory);
        }
        if ($maxBudget) {
            $productQuery->where('price', '<=', $maxBudget);
        }
        if ($allergies && $allergies !== 'tidak ada') {
            $productQuery->where('key_ingredients', 'not like', "%{$allergies}%")
                         ->where('description', 'not like', "%mengandung {$allergies}%");
        }

        $filteredProducts = (clone $productQuery)
            ->where(function ($q) use ($skinType) {
                $q->where('suitable_for', 'like', "%{$skinType}%")
                  ->orWhere('suitable_for', 'like', '%Semua jenis kulit%');
            })
            ->get();

        if ($filteredProducts->isEmpty()) {
            $filteredProducts = $productQuery->get();
        }

        $productsList = ($filteredProducts->isNotEmpty() ? $filteredProducts : Product::all())
            ->map(function ($p) {
                $hargaFormatted = 'Rp ' . number_format($p->price, 0, ',', '.');
                return "- {$p->name} | Kategori: {$p->category} | Cocok: {$p->suitable_for} | Bahan: {$p->key_ingredients} | Harga: {$hargaFormatted} | Info: {$p->description}";
            })->implode("\n");

        // ==========================================
        // 4. KONEKSI CEPAT KE GEMINI (SINGLE CALL + MEMORI)
        // ==========================================
        $apiKey = env('GEMINI_API_KEY') ?: config('gemini.api_key');
        if (empty($apiKey)) {
            $envPath = base_path('.env');
            if (file_exists($envPath)) {
                $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                foreach ($lines as $line) {
                    if (str_starts_with(trim($line), 'GEMINI_API_KEY=')) {
                        $parts = explode('=', $line, 2);
                        if (isset($parts[1])) {
                            $apiKey = trim($parts[1], " \t\n\r\0\x0B\"'");
                            break;
                        }
                    }
                }
            }
        }

        $aiReply = null;

        if (!empty($apiKey)) {
            $recentHistory = $user
                ? ChatMessage::where('user_id', $user->id)->latest()->take(6)->get()->reverse()
                    ->map(fn($m) => ($m->sender === 'user' ? 'User' : 'Asisten') . ': ' . $m->message)
                    ->implode("\n")
                : '';

            $budgetNote = $maxBudget ? "Batas Budget User: Maksimal Rp " . number_format($maxBudget, 0, ',', '.') . "\n" : "";

            $systemInstruction = "Kamu adalah Beauty AI Butler, konsultan skincare cerdas untuk {$userName}.\n"
                . "Profil Tersimpan Pengguna: Tipe Kulit={$skinType}, Masalah={$concerns}, Alergi={$allergies}.\n"
                . $budgetNote . "\n"
                . "RIWAYAT PERCAKAPAN TERAKHIR:\n{$recentHistory}\n\n"
                . "KATALOG PRODUK YANG SUDAH DISARING SESUAI PROFIL & BUDGET:\n"
                . "{$productsList}\n\n"
                . "Aturan Jawaban:\n"
                . "- WAJIB utamakan merekomendasikan produk dari KATALOG PRODUK di atas.\n"
                . "- Jelaskan nama produk, alasan kecocokan dengan tipe kulit {$skinType}, bahan aktif, dan rincian harga.\n"
                . "- DILARANG memakai tanda bintang (* atau **). Gunakan teks biasa dan tanda strip (-).\n"
                . "- Berikan catatan singkat untuk selalu patch test di bawah rahang sebelum pemakaian.";

            $requestBody = [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $systemInstruction . "\n\nPertanyaan Saat Ini: " . $userMessage]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature'     => 0.7,
                    'maxOutputTokens' => 4096,
                ]
            ];

            $tempPayloadFile = tempnam(sys_get_temp_dir(), 'gemini_payload_');
            file_put_contents($tempPayloadFile, json_encode($requestBody, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
            $escapedFile = escapeshellarg($tempPayloadFile);

            $model = 'gemini-2.5-flash';
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . trim($apiKey);
            $escapedUrl = escapeshellarg($url);

            $command = "curl.exe -4 -k --connect-timeout 2 --max-time 4 -s -X POST {$escapedUrl} -H \"Content-Type: application/json\" --data-binary @{$escapedFile}";
            $rawResponse = shell_exec($command);

            if (!empty($rawResponse)) {
                $json = json_decode($rawResponse, true);
                if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
                    $aiReply = $json['candidates'][0]['content']['parts'][0]['text'];
                }
            }

            if (file_exists($tempPayloadFile)) {
                @unlink($tempPayloadFile);
            }
        }

        if ($aiReply) {
            $cleanReply = str_replace(['**', '*'], '', $aiReply);
            return $this->sendBotResponse($user, trim($cleanReply));
        }

        // ==========================================
        // 5. RESPONS INSTAN TERFILTER DARI MYSQL (FALLBACK)
        // ==========================================
        $topProducts = $filteredProducts->take(3);
        if ($topProducts->isEmpty()) {
            $topProducts = Product::take(3)->get();
        }

        $filterInfo = [];
        if ($requestedCategory) $filterInfo[] = "kategori {$requestedCategory}";
        if ($maxBudget) $filterInfo[] = "budget maksimal Rp " . number_format($maxBudget, 0, ',', '.');
        $filterText = !empty($filterInfo) ? " (" . implode(', ', $filterInfo) . ")" : "";

        $directReply = "Halo {$userName}! Berikut rekomendasi produk yang cocok untuk tipe kulit {$skinType}{$filterText}:\n\n";
        foreach ($topProducts as $item) {
            $directReply .= "- {$item->name} ({$item->category})\n";
            $directReply .= "  Bahan Utama: {$item->key_ingredients}\n";
            $directReply .= "  Kecocokan: {$item->suitable_for}\n";
            $directReply .= "  Harga: Rp " . number_format($item->price, 0, ',', '.') . "\n";
            $directReply .= "  Detail: {$item->description}\n\n";
        }
        $directReply .= "Pengingat: Selalu lakukan patch test di area bawah rahang selama 24 jam sebelum pemakaian rutin.";

        return $this->sendBotResponse($user, $directReply);
    }

    public function chat(Request $request)
    {
        return $this->sendMessage($request);
    }

    // ==========================================
    // 6. METODE ADMIN HELPDESK & KATALOG PRODUK
    // ==========================================
    public function escalate(Request $request)
    {
        $user = auth()->user() ?? \App\Models\User::first();
        $ticketNumber = 'TCK-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        $ticket = Ticket::create([
            'user_id'       => $user->id,
            'ticket_number' => $ticketNumber,
            'subject'       => $request->input('subject', 'Eskalasi Otomatis Tiket Bantuan'),
            'status'        => 'open',
            'priority'      => 'high',
        ]);

        TicketMessage::create([
            'ticket_id'   => $ticket->id,
            'user_id'     => $user->id,
            'sender_type' => 'user',
            'message'     => $request->input('message', 'User meminta eskalasi langsung ke CS.'),
        ]);

        return response()->json([
            'status'        => 'success',
            'ticket_number' => $ticketNumber,
            'message'       => 'Tiket berhasil dieskalasi.',
        ]);
    }

    public function submitFeedback(Request $request)
    {
        return response()->json([
            'status'  => 'success',
            'message' => 'Feedback diterima.',
        ]);
    }

    public function adminIndex()
    {
        if (!auth()->check() || auth()->user()->email !== 'admin@beautybutler.test') {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin Beauty Butler.');
        }

        $tickets = Ticket::with(['user', 'messages'])->latest()->get();
        $orders = Order::with('user')->latest()->get();
        $products = Product::latest()->get();
        return view('beauty-admin', compact('tickets', 'orders', 'products'));
    }

    public function suggestReply(Request $request)
    {
        return response()->json([
            'status'     => 'success',
            'suggestion' => 'Halo! Tim Beauty Butler sedang memproses pengiriman produk Anda.',
        ]);
    }

    public function adminReply(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'message'   => 'required|string',
        ]);

        TicketMessage::create([
            'ticket_id'   => $request->ticket_id,
            'user_id'     => auth()->id(),
            'sender_type' => 'agent',
            'message'     => $request->message,
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Balasan terkirim ke tiket pelanggan.',
        ]);
    }

    public function updateOrderStatus(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'status'   => 'required|string',
        ]);

        $order = Order::findOrFail($request->order_id);
        $order->update(['status' => $request->status]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Status pesanan berhasil diperbarui.',
        ]);
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'category'        => 'required|string|max:100',
            'price'           => 'required|numeric|min:0',
            'suitable_for'    => 'required|string',
            'key_ingredients' => 'required|string',
            'description'     => 'required|string',
        ]);

        $product = Product::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Produk baru berhasil ditambahkan ke katalog.',
            'product' => $product,
        ]);
    }
}