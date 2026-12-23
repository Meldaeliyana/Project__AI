<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\IngredientLibrary;

class IngredientLibrarySeeder extends Seeder
{
    public function run(): void
    {
        $ingredients = [
            [
                'name' => 'Niacinamide',
                'benefits' => 'Mencerahkan kulit kusam, memudarkan noda hitam, mengontrol produksi minyak, dan memperkuat skin barrier.',
                'good_with' => 'Hyaluronic Acid, Ceramide, Salicylic Acid, Alpha Arbutin, Retinol',
                'avoid_with' => 'Vitamin C murni dosis tinggi (jika kulit sangat sensitif)',
                'pregnancy_safe' => true,
            ],
            [
                'name' => 'Salicylic Acid (BHA)',
                'benefits' => 'Membersihkan pori-pori tersumbat, mengurangi komedo hitam/putih, dan meredakan jerawat aktif.',
                'good_with' => 'Niacinamide, Centella Asiatica, Hyaluronic Acid, Ceramide',
                'avoid_with' => 'Retinol, AHA (Glycolic/Lactic Acid), Vitamin C secara bersamaan',
                'pregnancy_safe' => false,
            ],
            [
                'name' => 'Retinol',
                'benefits' => 'Merangsang produksi kolagen, menyamarkan garis halus, memperbaiki tekstur kulit, dan mempercepat regenerasi sel.',
                'good_with' => 'Hyaluronic Acid, Ceramide, Niacinamide, Peptide',
                'avoid_with' => 'AHA, BHA (Salicylic Acid), Vitamin C, Benzoyl Peroxide',
                'pregnancy_safe' => false,
            ],
            [
                'name' => 'Ceramide',
                'benefits' => 'Memperbaiki skin barrier yang rusak, mengunci kelembapan alami kulit, dan mencegah iritasi.',
                'good_with' => 'Semua bahan aktif (Retinol, AHA/BHA, Vitamin C, Niacinamide)',
                'avoid_with' => 'Tidak ada (aman untuk semua kombinasi)',
                'pregnancy_safe' => true,
            ],
            [
                'name' => 'Hyaluronic Acid',
                'benefits' => 'Menarik dan mengikat kadar air hingga ke lapisan kulit sehingga wajah terasa lembap dan kenyal.',
                'good_with' => 'Semua bahan aktif',
                'avoid_with' => 'Tidak ada',
                'pregnancy_safe' => true,
            ],
            [
                'name' => 'Alpha Arbutin',
                'benefits' => 'Menghambat pembentukan melanin berlebih untuk memudarkan bekas jerawat hitam (PIH) dan flek hitam.',
                'good_with' => 'Niacinamide, Vitamin C, Hyaluronic Acid',
                'avoid_with' => 'Tidak ada pantangan khusus',
                'pregnancy_safe' => true,
            ],
            [
                'name' => 'Centella Asiatica (Cica)',
                'benefits' => 'Menenangkan kemerahan, meredakan peradangan jerawat, dan mempercepat pemulihan iritasi kulit.',
                'good_with' => 'Semua bahan aktif',
                'avoid_with' => 'Tidak ada',
                'pregnancy_safe' => true,
            ],
            [
                'name' => 'Vitamin C',
                'benefits' => 'Antioksidan kuat untuk mencerahkan wajah, meratakan warna kulit, dan melindungi dari radikal bebas.',
                'good_with' => 'Vitamin E, Ferulic Acid, Hyaluronic Acid, Sunscreen',
                'avoid_with' => 'Retinol, AHA/BHA secara bersamaan',
                'pregnancy_safe' => true,
            ],
            [
                'name' => 'Bakuchiol',
                'benefits' => 'Alternatif alami retinol yang lembut untuk anti-aging dan perawatan jerawat tanpa memicu pengelupasan.',
                'good_with' => 'Ceramide, Hyaluronic Acid, Niacinamide, Centella Asiatica',
                'avoid_with' => 'Tidak ada pantangan berat',
                'pregnancy_safe' => true,
            ],
            [
                'name' => 'AHA (Glycolic / Lactic Acid)',
                'benefits' => 'Mengeksfoliasi sel kulit mati di permukaan wajah untuk mengatasi kulit kusam dan tekstur kasar.',
                'good_with' => 'Hyaluronic Acid, Ceramide, Centella Asiatica',
                'avoid_with' => 'Retinol, BHA konsentrasi tinggi, Vitamin C',
                'pregnancy_safe' => true,
            ],
        ];

        foreach ($ingredients as $item) {
            $record = IngredientLibrary::updateOrCreate(['name' => $item['name']], $item);
            $record->created_at = now();
            $record->updated_at = now();
            $record->save();
        }
    }
}
