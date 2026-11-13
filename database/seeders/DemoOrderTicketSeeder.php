<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketMessage;

class DemoOrderTicketSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (!$user) return;

        // Contoh pesanan 1 (Diproses -> Bisa diuji untuk pembatalan)
        Order::updateOrCreate(
            ['order_number' => 'ORD-20261112-001'],
            [
                'user_id'         => $user->id,
                'product_name'    => 'Skintific 5X Ceramide Barrier Repair Moisture Gel',
                'status'          => 'Diproses',
                'tracking_number' => null,
            ]
        );

        // Contoh pesanan 2 (Dikirim -> Bisa diuji untuk cek resi)
        Order::updateOrCreate(
            ['order_number' => 'ORD-20261110-089'],
            [
                'user_id'         => $user->id,
                'product_name'    => 'Somethinc Niacinamide + Moisture Sabi Beet Serum',
                'status'          => 'Dikirim',
                'tracking_number' => 'JNE8829104421',
            ]
        );

        // Contoh tiket keluhan untuk Admin Dashboard
        $ticket = Ticket::updateOrCreate(
            ['ticket_number' => 'TCK-20261112-DEMO'],
            [
                'user_id'  => $user->id,
                'subject'  => 'Tutup botol serum sedikit rembes saat diterima',
                'status'   => 'open',
                'priority' => 'high',
            ]
        );

        TicketMessage::firstOrCreate(
            ['ticket_id' => $ticket->id, 'sender_type' => 'user'],
            [
                'user_id' => $user->id,
                'message' => 'Halo kak, paket serum saya baru sampai tapi bagian tutup pipetnya agak rembes.',
            ]
        );
    }
}