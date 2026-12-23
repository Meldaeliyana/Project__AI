<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\BeautyProfile;
use App\Models\ChatMessage;
use App\Models\IngredientLibrary;
use App\Models\Order;
use App\Models\Product;
use App\Models\SkincareFaq;
use App\Models\SkinGuide;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;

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
        set_time_limit(300);
        ini_set('max_execution_time', 300);

        try {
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
            // 0.0. DOMAIN GUARDRAIL PRIORITAS UTAMA (TOLAK TOPIK DI LUAR SKINCARE/TOKO)
            // ==========================================
            $outOfScopeKeywords = [
                'mobil', 'motor', 'otomotif', 'avanza', 'brio', 'toyota', 'honda', 'yamaha',
                'bola', 'sepak bola', 'politik', 'presiden', 'pemilu',
                'coding', 'koding', 'php', 'laravel', 'python', 'matematika', 'rumus',
                'masak', 'resep', 'nasi goreng', 'game', 'musik', 'lagu', 'film',
                'saham', 'crypto', 'bitcoin', 'cuaca', 'pesawat', 'kereta', 'laptop', 'hp', 'iphone'
            ];

            foreach ($outOfScopeKeywords as $badWord) {
                if (preg_match('/\b' . preg_quote($badWord, '/') . '\b/i', $msgLower)) {
                    $outOfScopeReply = "Waduh {$userName}, maaf banget ya, kategori ini tidak ada dalam layanan Beauty AI Butler. "
                        . "Aku cuma dirancang untuk ngobrol seputar skincare, kondisi kulit, bahan aktif, rekomendasi produk, atau pesanan kamu di toko ini. "
                        . "Ada yang mau dikonsultasikan soal kulit kamu?";

                    return $this->sendBotResponse($user, $outOfScopeReply);
                }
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
                    $ticketNumber = 'TCK-' . now('Asia/Jakarta')->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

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
                            ? "\nNo. Resi: " . $latestOrder->tracking_number
                            : "\nNo. Resi: Sedang disiapkan tim gudang";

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
            // 2.5. FITUR KONSULTASI: DETEKSI TIPE KULIT (TERBARU PALING ATAS)
            // ==========================================
            if (
                str_contains($msgLower, 'tipe kulit') ||
                str_contains($msgLower, 'jenis kulit') ||
                str_contains($msgLower, 'kulitku apa') ||
                str_contains($msgLower, 'kulit aku apa') ||
                str_contains($msgLower, 'cara tahu kulit')
            ) {
                $guides = SkinGuide::latest()->get();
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
            // 2.6. FITUR KONSULTASI: KAMUS BAHAN AKTIF (TERBARU PALING ATAS)
            // ==========================================
            $matchedIngredient = IngredientLibrary::latest()->get()->first(function ($ing) use ($msgLower) {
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
            // 2.7. FITUR KONSULTASI: EDUKASI & FAQ SKINCARE (TERBARU PALING ATAS)
            // ==========================================
            $matchedFaq = SkincareFaq::latest()->get()->first(function ($faq) use ($msgLower) {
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
            // 3. RETRIEVAL & FILTER SQL (BUDGET, KATEGORI, ALERGI — TERBARU PALING ATAS)
            // ==========================================
            $profile = $user ? $user->beautyProfile : null;
            $skinType = $profile->skin_type ?? 'semua jenis kulit';
            $concerns = $profile->skin_concerns ?? 'perawatan harian';
            $allergies = $profile->allergies ?? 'tidak ada';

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

            $maxBudget = null;
            if (preg_match('/(\d+)\s*(rb|ribu|k)/i', $msgLower, $matches)) {
                $maxBudget = (int) $matches[1] * 1000;
            } elseif (preg_match('/(bawah|maksimal|under|kurang dari)\s*rp\.?\s*(\d{4,7})/i', $msgLower, $matches)) {
                $maxBudget = (int) $matches[2];
            }

            $productQuery = Product::latest();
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

            // ==========================================
            // 3.5. FAST-PATH RAG MYSQL (INSTAN < 0.5 DETIK)
            // ==========================================
            $hasProductKeyword = preg_match('/\b(rekomendasi|cari|carikan|cariin|produk|skincare|serum|moisturizer|pelembab|pelembap|sunscreen|cleanser|sabun|toner|essence|masker|eye|lip|dibawah|di bawah|budget)\b/i', $msgLower);
            $hasPriceWithBeauty = str_contains($msgLower, 'harga') && ($requestedCategory !== null || preg_match('/\b(skincare|produk|serum|moisturizer|pelembab|pelembap|sunscreen|cleanser|toner|essence|masker)\b/i', $msgLower));

            if ($hasProductKeyword || $hasPriceWithBeauty) {
                $topProducts = $filteredProducts->take(3);
                if ($topProducts->isEmpty()) {
                    $topProducts = Product::latest()->take(3)->get();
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

            // ==========================================
            // 4. KONEKSI LOKAL KE OLLAMA DENGAN MEMORI PERCAKAPAN
            // ==========================================
            $aiReply = null;

            try {
                $ollamaHost  = rtrim(env('OLLAMA_HOST', 'http://127.0.0.1:11434'), '/');
                $ollamaModel = env('OLLAMA_MODEL', 'qwen2.5:1.5b');

                $shortCatalog = ($filteredProducts->isNotEmpty() ? $filteredProducts->take(3) : Product::latest()->take(3)->get())
                    ->map(fn($p) => "{$p->name} (Rp " . number_format($p->price, 0, ',', '.') . ", bahan: {$p->key_ingredients})")
                    ->implode('; ');

                $systemInstruction = "Kamu adalah Beauty AI Butler, konsultan kecantikan ramah yang ngobrol santai dan natural seperti teman ahli skincare kepada {$userName}. "
                    . "Data kulit {$userName}: tipe kulit {$skinType}, keluhan {$concerns}, alergi {$allergies}. "
                    . "Produk relevan di toko: {$shortCatalog}. "
                    . "Aturan penting:\n"
                    . "1. Jawab nyambung dengan riwayat obrolan sebelumnya. Kalau pengguna bilang 'oke', 'iya', 'lanjut', atau 'makasih', tanggapi dengan hangat dan tawarkan langkah berikutnya secara alami.\n"
                    . "2. Gunakan Bahasa Indonesia sehari-hari yang sopan, hangat, tidak kaku seperti robot, maksimal 3-4 kalimat singkat.\n"
                    . "3. Kalau pengguna menanyakan hal di luar kecantikan/skincare/toko (seperti kendaraan, olahraga, politik, masakan, dll), tolak dengan sopan bahwa kategori ini tidak ada di layanan Beauty AI Butler.\n"
                    . "4. Jangan gunakan tanda bintang (** atau *).";

                $ollamaMessages = [
                    [
                        'role'    => 'system',
                        'content' => $systemInstruction,
                    ],
                ];

                if ($user) {
                    $recentChats = ChatMessage::where('user_id', $user->id)
                        ->orderBy('id', 'desc')
                        ->take(5)
                        ->get()
                        ->reverse();

                    foreach ($recentChats as $chat) {
                        $ollamaMessages[] = [
                            'role'    => $chat->sender === 'user' ? 'user' : 'assistant',
                            'content' => $chat->message,
                        ];
                    }
                } else {
                    $ollamaMessages[] = [
                        'role'    => 'user',
                        'content' => $userMessage,
                    ];
                }

                $response = Http::timeout(120)
                    ->connectTimeout(5)
                    ->post("{$ollamaHost}/api/chat", [
                        'model'      => $ollamaModel,
                        'stream'     => false,
                        'keep_alive' => '60m',
                        'messages'   => $ollamaMessages,
                        'options'    => [
                            'temperature' => 0.7,
                            'num_predict' => 200,
                            'num_ctx'     => 1536,
                            'num_thread'  => 4,
                        ],
                    ]);

                if ($response->successful()) {
                    $aiReply = $response->json('message.content');
                } else {
                    Log::error('Ollama HTTP Error: ' . $response->body());
                }
            } catch (\Throwable $e) {
                Log::error('Ollama Exception: ' . $e->getMessage());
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
                $topProducts = Product::latest()->take(3)->get();
            }

            $directReply = "Halo {$userName}! Berikut rekomendasi produk yang cocok untuk tipe kulit {$skinType}:\n\n";
            foreach ($topProducts as $item) {
                $directReply .= "- {$item->name} ({$item->category})\n";
                $directReply .= "  Bahan Utama: {$item->key_ingredients}\n";
                $directReply .= "  Kecocokan: {$item->suitable_for}\n";
                $directReply .= "  Harga: Rp " . number_format($item->price, 0, ',', '.') . "\n";
                $directReply .= "  Detail: {$item->description}\n\n";
            }
            $directReply .= "Pengingat: Selalu lakukan patch test di area bawah rahang selama 24 jam sebelum pemakaian rutin.";

            return $this->sendBotResponse($user, $directReply);

        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Pesan tidak boleh kosong.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('BeautyChatController sendMessage Exception: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => 'Maaf, terjadi gangguan sistem saat memproses permintaan Anda. Silakan coba beberapa saat lagi.',
            ], 500);
        }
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
        try {
            $user = auth()->user() ?? User::first();
            $ticketNumber = 'TCK-' . now('Asia/Jakarta')->format('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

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
        } catch (\Throwable $e) {
            Log::error('Escalate Exception: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal membuat tiket eskalasi: ' . $e->getMessage(),
            ], 500);
        }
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
        $skinGuides = SkinGuide::latest()->get();
        $ingredients = IngredientLibrary::latest()->get();
        $faqs = SkincareFaq::latest()->get();

        return view('beauty-admin', compact('tickets', 'orders', 'products', 'skinGuides', 'ingredients', 'faqs'));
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
        try {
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
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data balasan tiket tidak valid.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('AdminReply Exception: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat mengirim balasan tiket.',
            ], 500);
        }
    }

    public function updateOrderStatus(Request $request)
    {
        try {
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
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data status pesanan tidak valid.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('UpdateOrderStatus Exception: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memperbarui status pesanan.',
            ], 500);
        }
    }

    public function storeProduct(Request $request)
    {
        try {
            if ($request->has('price')) {
                $cleanPrice = preg_replace('/\D/', '', (string) $request->input('price'));
                $request->merge(['price' => $cleanPrice !== '' ? (int) $cleanPrice : null]);
            }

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
                'product' => [
                    'id'              => $product->id,
                    'name'            => $product->name,
                    'category'        => $product->category,
                    'price'           => $product->price,
                    'price_formatted' => 'Rp ' . number_format((int) $product->price, 0, ',', '.'),
                    'suitable_for'    => $product->suitable_for,
                    'key_ingredients' => $product->key_ingredients,
                    'description'     => $product->description,
                    'created_at_wib'  => $product->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
                ],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi data produk gagal. Pastikan semua kolom terisi dengan benar.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('StoreProduct Exception: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan sistem saat menyimpan produk: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function updateProduct(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);

            if ($request->has('price')) {
                $cleanPrice = preg_replace('/\D/', '', (string) $request->input('price'));
                $request->merge(['price' => $cleanPrice !== '' ? (int) $cleanPrice : null]);
            }

            $validated = $request->validate([
                'name'            => 'required|string|max:255',
                'category'        => 'required|string|max:100',
                'price'           => 'required|numeric|min:0',
                'suitable_for'    => 'required|string',
                'key_ingredients' => 'required|string',
                'description'     => 'required|string',
            ]);

            $product->update($validated);

            return response()->json([
                'status'  => 'success',
                'message' => 'Data produk berhasil diperbarui.',
                'product' => [
                    'id'              => $product->id,
                    'name'            => $product->name,
                    'category'        => $product->category,
                    'price'           => $product->price,
                    'price_formatted' => 'Rp ' . number_format((int) $product->price, 0, ',', '.'),
                    'suitable_for'    => $product->suitable_for,
                    'key_ingredients' => $product->key_ingredients,
                    'description'     => $product->description,
                    'created_at_wib'  => $product->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
                ],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi edit produk gagal. Periksa kembali isian form.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('UpdateProduct Exception: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat memperbarui produk.',
            ], 500);
        }
    }

    public function destroyProduct($id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'Produk berhasil dihapus dari katalog.',
            ]);
        } catch (\Throwable $e) {
            Log::error('DestroyProduct Exception: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat menghapus produk.',
            ], 500);
        }
    }

    public function storeSkinGuide(Request $request)
    {
        try {
            $validated = $request->validate([
                'skin_type'       => 'required|string|max:100',
                'keywords'        => 'required|string|max:255',
                'characteristics' => 'required|string',
                'care_tips'       => 'required|string',
            ]);

            $guide = SkinGuide::create($validated);

            return response()->json([
                'status'  => 'success',
                'message' => 'Panduan tipe kulit baru berhasil disimpan ke database!',
                'guide'   => [
                    'id'              => $guide->id,
                    'skin_type'       => $guide->skin_type,
                    'keywords'        => $guide->keywords,
                    'characteristics' => $guide->characteristics,
                    'care_tips'       => $guide->care_tips,
                    'created_at_wib'  => $guide->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
                ],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi panduan tipe kulit gagal. Periksa kembali isian Anda.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('StoreSkinGuide Exception: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan sistem saat menyimpan panduan tipe kulit.',
            ], 500);
        }
    }

    public function storeIngredient(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'           => 'required|string|max:255',
                'benefits'       => 'required|string',
                'good_with'      => 'required|string',
                'avoid_with'     => 'required|string',
                'pregnancy_safe' => 'required|boolean',
            ]);

            $ingredient = IngredientLibrary::create($validated);

            return response()->json([
                'status'     => 'success',
                'message'    => 'Bahan aktif baru berhasil disimpan ke database!',
                'ingredient' => [
                    'id'             => $ingredient->id,
                    'name'           => $ingredient->name,
                    'benefits'       => $ingredient->benefits,
                    'good_with'      => $ingredient->good_with,
                    'avoid_with'     => $ingredient->avoid_with,
                    'pregnancy_safe' => (bool) $ingredient->pregnancy_safe,
                    'created_at_wib' => $ingredient->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
                ],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi bahan aktif gagal. Periksa kembali isian Anda.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('StoreIngredient Exception: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan sistem saat menyimpan bahan aktif.',
            ], 500);
        }
    }

    public function storeFaq(Request $request)
    {
        try {
            $validated = $request->validate([
                'topic'    => 'required|string|max:255',
                'keywords' => 'required|string|max:255',
                'answer'   => 'required|string',
            ]);

            $faq = SkincareFaq::create($validated);

            return response()->json([
                'status'  => 'success',
                'message' => 'Data edukasi/FAQ skincare berhasil disimpan ke database!',
                'faq'     => [
                    'id'             => $faq->id,
                    'topic'          => $faq->topic,
                    'keywords'       => $faq->keywords,
                    'answer'         => $faq->answer,
                    'created_at_wib' => $faq->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB',
                ],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi edukasi/FAQ gagal. Periksa kembali isian Anda.',
                'errors'  => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            Log::error('StoreFaq Exception: ' . $e->getMessage());
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan sistem saat menyimpan edukasi/FAQ.',
            ], 500);
        }
    }
}
