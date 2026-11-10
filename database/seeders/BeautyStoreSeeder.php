<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\Product;

class BeautyStoreSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Katalog Produk Skincare Simulasi (Untuk Rekomendasi AI)
        Product::insert([
            [
                'name' => 'Ceramide Barrier Moisturizer',
                'category' => 'Moisturizer',
                'price' => 110000,
                'suitable_for' => 'Kering, Sensitif, Skin Barrier Rusak',
                'key_ingredients' => '5x Ceramide, Panthenol, Hyaluronic Acid',
                'description' => 'Pelembab untuk memperbaiki skin barrier, menenangkan kemerahan, dan menjaga kelembapan.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Gentle Low-pH Cleanser',
                'category' => 'Facial Wash',
                'price' => 65000,
                'suitable_for' => 'Semua jenis kulit, Sensitif, Berjerawat',
                'key_ingredients' => 'Amino Acid, Centella Asiatica, Glycerin',
                'description' => 'Sabun cuci muka lembut tanpa membuat kulit terasa kering atau ketarik.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'UV Tinted Sunscreen SPF 50',
                'category' => 'Sunscreen',
                'price' => 120000,
                'suitable_for' => 'Semua jenis kulit, Kusam, Kombinasi',
                'key_ingredients' => 'UV Filters, Niacinamide, Vitamin E',
                'description' => 'Tabir surya dengan efek tone-up natural yang meratakan warna kulit tanpa whitecast.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Cica Calm Gel Moisturizer',
                'category' => 'Moisturizer',
                'price' => 89000,
                'suitable_for' => 'Berminyak, Berjerawat, Sensitif',
                'key_ingredients' => 'Centella Asiatica, Panthenol, Allantoin',
                'description' => 'Pelembab gel ringan berbahan dasar air, bebas alkohol dan parfum, cepat meresap.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'name' => 'Salicylic Acid 2% Acne Serum',
                'category' => 'Serum',
                'price' => 98000,
                'suitable_for' => 'Berjerawat, Bruntusan, Pori-pori Besar',
                'key_ingredients' => 'Salicylic Acid (BHA) 2%, Tea Tree Oil, Zinc PCA',
                'description' => 'Mengempeskan jerawat aktif, membersihkan komedo, dan mengontrol minyak berlebih.',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        // 2. Data Pesanan Simulasi (Sesuai Struktur Kolom Asli)
        Order::create([
            'order_number' => 'ORD-SKIN-001',
            'customer_name' => 'Melda',
            'tracking_number' => null,
            'shipping_status' => 'processing',
            'total_amount' => 175000,
            'items_summary' => '1x Ceramide Barrier Moisturizer, 1x Gentle Cleanser',
        ]);

        Order::create([
            'order_number' => 'ORD-SKIN-002',
            'customer_name' => 'Siti Rahma',
            'tracking_number' => 'JNE-GLOW-99812',
            'shipping_status' => 'shipped',
            'total_amount' => 240000,
            'items_summary' => '2x UV Tinted Sunscreen SPF 50',
        ]);

        Order::create([
            'order_number' => 'ORD-SKIN-003',
            'customer_name' => 'Nadia Putri',
            'tracking_number' => 'SICEPAT-77412',
            'shipping_status' => 'delivered',
            'total_amount' => 187000,
            'items_summary' => '1x Cica Calm Gel Moisturizer, 1x Salicylic Acid 2% Acne Serum',
        ]);

        // 3. Tiket Awal untuk Pengujian Endpoint Chat
        Ticket::create([
            'customer_name' => 'Melda',
            'customer_email' => 'melda@example.com',
            'order_number' => 'ORD-SKIN-001',
            'category' => 'general_inquiry',
            'status' => 'open',
        ]);
    }
}