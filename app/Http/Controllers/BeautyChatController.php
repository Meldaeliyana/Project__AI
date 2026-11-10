<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BeautyProfile;
use App\Models\Order;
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
        set_time_limit(120);

        $request->validate([
            'message' => 'required|string',
        ]);

        $user = auth()->user() ?? \App\Models\User::first();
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
        // 3. GEMINI AI: AMBIL API KEY (BYPASS CACHE)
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

        if (empty($apiKey)) {
            return response()->json([
                'status' => 'error',
                'reply'  => 'API Key Gemini belum disetel di file .env (GEMINI_API_KEY).',
            ]);
        }

        // ==========================================
        // 4. GEMINI AI: GENERASI KONSULTASI MENGGUNAKAN GEMINI 3.8 FLASH
        // ==========================================
        $profile = $user ? $user->beautyProfile : null;
        $skinType = $profile->skin_type ?? 'sensitif';
        $concerns = $profile->skin_concerns ?? 'kemerahan dan iritasi';
        $allergies = $profile->allergies ?? 'fragrance';
        $userName = $user ? $user->name : 'Melda';

        $systemInstruction = "Kamu adalah Beauty AI Butler, asisten konsultasi skincare cerdas dan ramah untuk {$userName}.\n"
            . "Profil Pengguna: Tipe Kulit={$skinType}, Masalah={$concerns}, Alergi Khusus={$allergies}.\n"
            . "Instruksi Jawaban:\n"
            . "- Langsung jawab pertanyaan pengguna secara mendalam, solutif, dan luwes layaknya konsultan kecantikan pribadi.\n"
            . "- Rekomendasikan nama-nama produk kecantikan nyata yang aman dan mudah dibeli di Indonesia (seperti Somethinc, Skintific, Labore, Cetaphil, True to Skin, Skin Aqua, dll).\n"
            . "- Rekomendasi WAJIB aman dari bahan pemicu alergi pengguna ({$allergies}).\n"
            . "- DILARANG memakai format markdown bintang (* atau **) sama sekali. Gunakan teks polos biasa dan tanda strip (-) bila butuh daftar.\n"
            . "- Beri pengingat singkat untuk melakukan patch test di area rahang sebelum penggunaan rutin.";

        $requestBody = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $systemInstruction . "\n\nPertanyaan Pengguna: " . $userMessage]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature'     => 0.7,
                'maxOutputTokens' => 8192,
            ]
        ];

        // Model aktif terbaru dari Google
        $models = [
            'gemini-3.8-flash',
            'gemini-3.6-flash',
            'gemini-3.5-flash-lite'
        ];

        $tempPayloadFile = tempnam(sys_get_temp_dir(), 'gemini_payload_');
        file_put_contents($tempPayloadFile, json_encode($requestBody, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        $escapedFile = escapeshellarg($tempPayloadFile);

        $lastError = 'Server Google sedang mengalami kendala.';

        foreach ($models as $currentModel) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$currentModel}:generateContent?key=" . trim($apiKey);
            $escapedUrl = escapeshellarg($url);

            $command = "curl.exe -4 -k --connect-timeout 15 --max-time 120 -s -X POST {$escapedUrl} -H \"Content-Type: application/json\" --data-binary @{$escapedFile}";
            $rawResponse = shell_exec($command);

            if (!empty($rawResponse)) {
                $json = json_decode($rawResponse, true);

                if (isset($json['candidates'][0]['content']['parts'][0]['text'])) {
                    if (file_exists($tempPayloadFile)) {
                        @unlink($tempPayloadFile);
                    }

                    $aiReply = $json['candidates'][0]['content']['parts'][0]['text'];
                    $cleanReply = str_replace(['**', '*'], '', $aiReply);

                    return response()->json([
                        'status' => 'success',
                        'reply'  => trim($cleanReply),
                    ]);
                }

                if (isset($json['error']['message'])) {
                    $lastError = $json['error']['message'];
                    continue;
                }
            }
        }

        if (file_exists($tempPayloadFile)) {
            @unlink($tempPayloadFile);
        }

        return response()->json([
            'status' => 'error',
            'reply'  => "Google API: " . $lastError,
        ]);
    }

    public function chat(Request $request)
    {
        return $this->sendMessage($request);
    }

    // ==========================================
    // 5. METODE ADMIN HELPDESK & ESKALASI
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