<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SkincareFaq;

class SkincareFaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'topic' => 'Urutan Pemakaian Skincare Pagi & Malam',
                'keywords' => 'urutan, step, langkah, cara pakai skincare, pagi, malam',
                'answer' => "Urutan pemakaian skincare yang tepat adalah dari tekstur paling cair ke paling kental:\n- Pagi: Cleanser (Sabun Muka) -> Toner -> Serum -> Moisturizer (Pelembap) -> Sunscreen (Wajib minimal SPF 30).\n- Malam: First Cleanser (Micellar Water/Cleansing Balm) -> Facial Wash -> Toner -> Serum -> Moisturizer."
            ],
            [
                'topic' => 'Skincare Dasar (Basic Skincare) untuk Pemula',
                'keywords' => 'pemula, dasar, basic, wajib, mulai skincare',
                'answer' => "Untuk pemula, cukup mulai dari 3 tahapan Basic Skincare (CTMP) terlebih dahulu selama 2 minggu untuk melihat reaksi kulit:\n1. Cleansing (Pembersih wajah lembut sesuai tipe kulit)\n2. Moisturizing (Pelembap untuk menjaga skin barrier)\n3. Protecting (Sunscreen di pagi/siang hari)."
            ],
            [
                'topic' => 'Bahan Aktif yang Tidak Boleh Digabung (Layering)',
                'keywords' => 'gabung, campur, layering, bentrok, kombinasi bahan, retinol dan aha',
                'answer' => "Beberapa bahan aktif sebaiknya tidak dipakai bersamaan dalam satu waktu karena berisiko memicu iritasi parah:\n- Retinol + AHA/BHA (Eksfoliasi): Gunakan di malam yang berbeda.\n- Retinol + Vitamin C: Pakai Vitamin C di pagi hari, dan Retinol di malam hari.\n- AHA/BHA + Vitamin C: Sebaiknya dipisah waktu pakainya agar pH kulit tetap stabil."
            ],
            [
                'topic' => 'Cara Memperbaiki Skin Barrier yang Rusak',
                'keywords' => 'skin barrier, barrier rusak, perih, mengelupas, over exfoliating, iritasi parah',
                'answer' => "Jika skin barrier sedang rusak (ditandai wajah perih, kemerahan, terasa panas, dan mengelupas):\n1. Hentikan sementara semua produk eksfoliasi (AHA/BHA/Scrub), Retinol, dan Vitamin C dosis tinggi.\n2. Kembali ke Basic Skincare yang menenangkan dengan kandungan Ceramide, Panthenol, Centella Asiatica, atau Hyaluronic Acid.\n3. Pastikan tetap memakai sunscreen setiap pagi."
            ],
            [
                'topic' => 'Aturan Pakai Retinol untuk Pemula',
                'keywords' => 'retinol, anti aging, penuaan, cara pakai retinol, sandwich',
                'answer' => "Aturan aman memakai Retinol:\n- Gunakan hanya pada malam hari dalam kondisi wajah benar-benar kering.\n- Mulai dengan frekuensi 1-2 kali seminggu saja (metode skin cycling).\n- Gunakan teknik Sandwich (Moisturizer -> Retinol -> Moisturizer) untuk meminimalkan risiko iritasi.\n- Wajib memakai sunscreen keesokan paginya."
            ],
            [
                'topic' => 'Takaran & Reapply Sunscreen yang Benar',
                'keywords' => 'sunscreen, tabir surya, takaran, dua jari, reapply, ulang',
                'answer' => "Gunakan takaran 2 ruas jari penuh untuk seluruh area wajah dan leher agar perlindungan SPF-nya optimal. Ulangi pemakaian (reapply) setiap 2-3 jam sekali jika banyak beraktivitas di luar ruangan atau setelah berkeringat."
            ],
            [
                'topic' => 'Perbedaan Purging dan Breakout',
                'keywords' => 'purging, breakout, tidak cocok, jerawat baru, bruntusan',
                'answer' => "Perbedaan mendasarnya:\n- Purging: Munculnya jerawat kecil/bruntusan di area wajah yang memang sering berjerawat setelah memakai bahan aktif pemicu regenerasi sel (AHA, BHA, Retinol). Biasanya membaik dalam 3-4 minggu.\n- Breakout: Muncul jerawat meradang, gatal, atau merah di area wajah yang sebelumnya bersih, dan tidak membaik setelah 1 bulan. Jika terjadi breakout, segera hentikan pemakaian produk."
            ],
            [
                'topic' => 'Teknik Double Cleansing',
                'keywords' => 'double cleansing, bersihkan makeup, micellar, cleansing oil, balm',
                'answer' => "Double cleansing dilakukan pada malam hari dengan 2 tahap pembersihan:\n1. First Cleanser (Micellar water, cleansing oil, atau cleansing balm) untuk melarutkan sisa sunscreen, makeup, dan sebum.\n2. Second Cleanser (Facial wash/sabun muka) untuk membersihkan sisa kotoran hingga ke pori-pori."
            ],
            [
                'topic' => 'Cara Mengatasi Jerawat Aktif dan Bekasnya',
                'keywords' => 'jerawat, bekas jerawat, pie, pih, bruntusan, komedo',
                'answer' => "Penanganan jerawat dibagi menjadi 2 tahap:\n- Saat jerawat aktif/meradang: Fokus menenangkan dan membunuh bakteri dengan Salicylic Acid (BHA), Tea Tree, Sulfur, atau Centella Asiatica.\n- Setelah jerawat kempes (bekas hitam/PIH): Gunakan bahan pencerah seperti Niacinamide, Alpha Arbutin, Vitamin C, atau Tranexamic Acid serta rutin memakai sunscreen."
            ],
            [
                'topic' => 'Frekuensi Eksfoliasi Wajah',
                'keywords' => 'eksfoliasi, exfoliating, angkat sel kulit mati, kusam, aha bha pha',
                'answer' => "Eksfoliasi cukup dilakukan 1 hingga 2 kali seminggu pada malam hari. Jangan melakukan eksfoliasi setiap hari karena dapat mengikis lapisan pelindung kulit (over-exfoliating) dan membuat kulit menjadi sensitif."
            ],
            [
                'topic' => 'Skincare Aman untuk Ibu Hamil dan Menyusui',
                'keywords' => 'hamil, bumil, menyusui, busui, aman untuk janin',
                'answer' => "Untuk ibu hamil dan menyusui, hindari kandungan turunan Vitamin A (Retinol, Retinoid, Tretinoin) serta Hydroquinone. Pilih bahan aktif yang aman seperti Hyaluronic Acid, Ceramide, Niacinamide, Centella Asiatica, atau Bakuchiol sebagai alternatif alami retinol."
            ],
            [
                'topic' => 'Cara Melakukan Patch Test Produk Baru',
                'keywords' => 'patch test, tes alergi, coba produk baru',
                'answer' => "Sebelum memakai produk baru ke seluruh wajah, oleskan sedikit produk di area belakang telinga atau bawah garis rahang. Tunggu selama 24 jam; jika tidak muncul kemerahan, gatal, atau perih, produk aman dilanjutkan ke seluruh wajah."
            ],
        ];

                foreach ($faqs as $faq) {
            $record = SkincareFaq::updateOrCreate(['topic' => $faq['topic']], $faq);
            $record->created_at = now();
            $record->updated_at = now();
            $record->save();
        }
    }
}