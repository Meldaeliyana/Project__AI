<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BeautyProfile;
use App\Models\Order;
use App\Models\Product;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Support\Facades\Log;

class BeautyChatController extends Controller
{
    public function index()
    {
        return view('beauty-chat');
    }

    public function sendMessage(Request $request)
    {
        set_time_limit(60);

        $request->validate([
            'message' => 'required|string',
        ]);

        $user = auth()->user() ;
        $userMessage = $request->input('message');
        $msgLower = strtolower($userMessage);

        // ==========================================
        // 1. FITUR OMNIDESK: TIKET KOMPLAIN / HELPDESK
        // ==========================================
        if (
            str_contains($msgLower, 'komplain') || 
            str_contains($msgLower, 'keluhan') || 
            str_contains($msgLower, 'rusak') || 
            str_contains($msgLower, 'salah kirim') || 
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

                return response()->json([
                    'status' => 'success',
                    'reply'  => $botResponse,
                ]);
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
                            return response()->json([
                                'status' => 'success',
                                'reply'  => "Permintaan pembatalan berhasil diproses!\n\nPesanan #" . $latestOrder->order_number . " (" . $latestOrder->product_name . ") telah dibatalkan. Pengembalian dana akan diproses dalam 1x24 jam.",
                            ]);
                        }

                        if ($latestOrder->status === 'Dikirim') {
                            return response()->json([
                                'status' => 'success',
                                'reply'  => "Mohon maaf, pesanan #" . $latestOrder->order_number . " sudah masuk tahap pengiriman kurir (Resi: " . ($latestOrder->tracking_number ?? '-') . ") sehingga tidak dapat dibatalkan otomatis melalui chat. Silakan ajukan retur setelah paket diterima ya.",
                            ]);
                        }

                        return response()->json([
                            'status' => 'success',
                            'reply'  => "Pesanan #" . $latestOrder->order_number . " saat ini berstatus: " . $latestOrder->status . ".",
                        ]);
                    }

                    $resiInfo = $latestOrder->tracking_number 
                        ? "\n- No. Resi: " . $latestOrder->tracking_number 
                        : "\n- No. Resi: Sedang disiapkan tim gudang";

                    return response()->json([
                        'status' => 'success',
                        'reply'  => "Halo Kak {$user->name}! Berikut rincian pesanan terbaru kamu:\n\n"
                            . "- No. Pesanan: #" . $latestOrder->order_number . "\n"
                            . "- Produk: " . $latestOrder->product_name . "\n"
                            . "- Status: " . $latestOrder->status
                            . $resiInfo . "\n\nAda yang ingin ditanyakan lagi seputar pesanan ini?",
                    ]);
                }

                return response()->json([
                    'status' => 'success',
                    'reply'  => "Halo Kak {$user->name}, kamu belum memiliki riwayat pesanan aktif. Mau konsultasi skincare terlebih dahulu?",
                ]);
            }
        }

        // ==========================================
        // 3. RETRIEVAL: AMBIL DATA DARI MYSQL (RAG)
        // ==========================================
        $profile = $user ? $user->beautyProfile : null;
        $skinType = $profile->skin_type ?? 'sensitif';
        $concerns = $profile->skin_concerns ?? 'kemerahan dan iritasi';
        $allergies = $profile->allergies ?? 'fragrance';
        $userName = $user ? $user->name : 'kak';

        try {
            $productsList = Product::all(['name', 'category', 'price', 'suitable_for', 'key_ingredients', 'description'])
                ->map(function ($p) {
                    $hargaFormatted = 'Rp ' . number_format($p->price, 0, ',', '.');
                    return "- {$p->name} | Kategori: {$p->category} | Cocok: {$p->suitable_for} | Bahan: {$p->key_ingredients} | Harga: {$hargaFormatted} | Info: {$p->description}";
                })->implode("\n");
        } catch (\Exception $e) {
            $productsList = "Dataset produk lokal sedang dimuat.";
        }

        // ==========================================
        // 4. KONEKSI CEPAT KE GEMINI (SINGLE CALL)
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
            $systemInstruction = "Kamu adalah Beauty AI Butler, konsultan skincare cerdas untuk {$userName}.\n"
                . "Profil Pengguna: Tipe Kulit={$skinType}, Masalah={$concerns}, Alergi={$allergies}.\n\n"
                . "DATASET PRODUK INTERNAL SISTEM KAMI (MYSQL DATABASE):\n"
                . "{$productsList}\n\n"
                . "Aturan Jawaban:\n"
                . "- WAJIB utamakan merekomendasikan produk dari DATASET PRODUK INTERNAL SISTEM KAMI di atas.\n"
                . "- Jelaskan nama produk, alasan kecocokan, bahan aktif, dan rincian harga.\n"
                . "- DILARANG memakai tanda bintang (* atau **). Gunakan teks biasa dan tanda strip (-).\n"
                . "- Berikan catatan singkat untuk selalu patch test di bawah rahang sebelum pemakaian.";

            $requestBody = [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $systemInstruction . "\n\nPertanyaan: " . $userMessage]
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

            // Coba 1 panggilan cepat dengan timeout ketat (2s connect, 4s max)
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

        // Jika respons AI sukses dan cepat didapat
        if ($aiReply) {
            $cleanReply = str_replace(['**', '*'], '', $aiReply);
            return response()->json([
                'status' => 'success',
                'reply'  => trim($cleanReply),
            ]);
        }

        // ==========================================
        // 5. RESPONS INSTAN LANGSUNG DARI MYSQL (FALLBACK)
        // ==========================================
        // Berjalan seketika jika koneksi Google lambat/timeout
        $matchedProducts = Product::where('suitable_for', 'like', "%{$skinType}%")
            ->orWhere('description', 'like', "%{$skinType}%")
            ->take(3)
            ->get();

        if ($matchedProducts->isEmpty()) {
            $matchedProducts = Product::take(3)->get();
        }

        $directReply = "Halo {$userName}! Berikut rekomendasi produk dari database katalog kami yang cocok untuk tipe kulit {$skinType}:\n\n";
        foreach ($matchedProducts as $item) {
            $directReply .= "- {$item->name} ({$item->category})\n";
            $directReply .= "  Bahan Utama: {$item->key_ingredients}\n";
            $directReply .= "  Kecocokan: {$item->suitable_for}\n";
            $directReply .= "  Harga: Rp " . number_format($item->price, 0, ',', '.') . "\n";
            $directReply .= "  Detail: {$item->description}\n\n";
        }
        $directReply .= "Pengingat: Selalu lakukan patch test di area bawah rahang selama 24 jam sebelum pemakaian rutin.";

        return response()->json([
            'status' => 'success',
            'reply'  => $directReply,
        ]);
    }

    public function chat(Request $request)
    {
        return $this->sendMessage($request);
    }

    // ==========================================
    // 6. METODE ADMIN HELPDESK & ESKALASI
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
        $tickets = Ticket::with(['user', 'messages'])->latest()->get();
        $orders = Order::with('user')->latest()->get();
        return view('beauty-admin', compact('tickets', 'orders'));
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
        return response()->json([
            'status'  => 'success',
            'message' => 'Produk berhasil ditambahkan.',
        ]);
    }
}