<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SkinGuide;

class SkinGuideSeeder extends Seeder
{
    public function run(): void
    {
        $guides = [
            [
                'skin_type' => 'Kulit Kering (Dry)',
                'keywords' => 'kering, dry, mengelupas, ketarik, kencang',
                'characteristics' => 'Wajah terasa kencang, ketarik setelah cuci muka, tampak kusam, atau terlihat ada bagian yang sedikit mengelupas.',
                'care_tips' => 'Gunakan cleanser lembut tanpa busa berlebih dan moisturizer kaya Ceramide atau Hyaluronic Acid.'
            ],
            [
                'skin_type' => 'Kulit Berminyak (Oily)',
                'keywords' => 'berminyak, oily, mengilap, licin, pori besar, komedo',
                'characteristics' => 'Seluruh wajah (dahi, hidung, pipi, dagu) tampak mengilap, licin saat disentuh, dan pori-pori terlihat besar.',
                'care_tips' => 'Pilih produk bertekstur gel ringan (oil-free/non-comedogenic) dengan kandungan BHA, Tea Tree, atau Niacinamide.'
            ],
            [
                'skin_type' => 'Kulit Normal',
                'keywords' => 'normal, seimbang, lembap pas',
                'characteristics' => 'Wajah terasa nyaman, kelembapan seimbang, tidak terasa ketarik dan tidak mengilap berlebihan.',
                'care_tips' => 'Pertahankan hidrasi dasar dengan gentle cleanser, pelembap ringan, dan rutin memakai sunscreen.'
            ],
            [
                'skin_type' => 'Kulit Kombinasi',
                'keywords' => 'kombinasi, t-zone, tzone, dahi berminyak pipi kering',
                'characteristics' => 'Area T-Zone (dahi, hidung, dagu) terasa berminyak, sedangkan area pipi terasa kering atau normal.',
                'care_tips' => 'Gunakan pelembap tekstur water-gel yang menyeimbangkan kadar air dan minyak secara merata.'
            ],
            [
                'skin_type' => 'Kulit Sensitif',
                'keywords' => 'sensitif, kemerahan, iritasi, perih, gatal, reaktif',
                'characteristics' => 'Wajah mudah memerah, terasa perih, panas, atau gatal saat terkena produk baru, parfum, atau cuaca panas.',
                'care_tips' => 'Wajib hindari fragrance dan alkohol; pilih produk berlabel hypoallergenic dengan Centella Asiatica atau Microbiome.'
            ],
        ];

                foreach ($guides as $guide) {
            $record = SkinGuide::updateOrCreate(['skin_type' => $guide['skin_type']], $guide);
            $record->created_at = now();
            $record->updated_at = now();
            $record->save();
        }
    }
}