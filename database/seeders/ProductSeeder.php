<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Labore Gentle Biome Mild Cleanser',
                'category' => 'Cleanser',
                'price' => 95000,
                'suitable_for' => 'Kulit sensitif, kemerahan, iritasi, bebas fragrance',
                'key_ingredients' => 'Microbiome Technology, Bifida Ferment Lysate',
                'description' => 'Pembersih gel lembut non-stripping tanpa busa berlebih untuk merawat skin barrier sensitif.'
            ],
            [
                'name' => 'Cetaphil Gentle Skin Cleanser',
                'category' => 'Cleanser',
                'price' => 120000,
                'suitable_for' => 'Semua jenis kulit, sensitif, kering',
                'key_ingredients' => 'Niacinamide, Panthenol, Glycerin',
                'description' => 'Formula lembut bebas sabun yang menjaga hidrasi alami kulit tanpa rasa tertarik.'
            ],
            [
                'name' => 'Hada Labo Gokujyun Ultimate Moisturizing Face Wash',
                'category' => 'Cleanser',
                'price' => 45000,
                'suitable_for' => 'Kulit kering, normal, bebas pewangi sintetis',
                'key_ingredients' => 'Hyaluronic Acid, Nano Hyaluronic Acid',
                'description' => 'Sabun cuci muka dengan kelembapan ganda tanpa tambahan wewangian dan alkohol.'
            ],
            [
                'name' => 'True to Skin Mugwort Cica Soothing Toner',
                'category' => 'Toner',
                'price' => 89000,
                'suitable_for' => 'Kulit berjerawat, kemerahan, meradang',
                'key_ingredients' => 'Mugwort Extract, Centella Asiatica, Salicylic Acid',
                'description' => 'Toner penenang peradangan jerawat dan kemerahan dengan formula lembut.'
            ],
            [
                'name' => 'Somethinc Calm Down! Skinpair Barrier Toner',
                'category' => 'Toner',
                'price' => 109000,
                'suitable_for' => 'Kulit sangat sensitif, reaktif, mudah memerah',
                'key_ingredients' => 'CalmDown, Madecassoside, Heartleaf',
                'description' => 'Toner pereda iritasi instan yang mengembalikan kesegaran dan barrier kulit.'
            ],
            [
                'name' => 'Skintific 5X Ceramide Barrier Repair Moisture Gel',
                'category' => 'Moisturizer',
                'price' => 139000,
                'suitable_for' => 'Semua jenis kulit, sensitif, skin barrier rusak',
                'key_ingredients' => '5X Ceramide, Hyaluronic Acid, Centella Asiatica',
                'description' => 'Pelembap tekstur gel ringan yang mengunci hidrasi dan memperbaiki skin barrier.'
            ],
            [
                'name' => 'Labore BiomeRepair Barrier Revitalizing Cream',
                'category' => 'Moisturizer',
                'price' => 145000,
                'suitable_for' => 'Kulit sangat kering, mengelupas, rentan perih',
                'key_ingredients' => 'Microbiome, Revive Complex',
                'description' => 'Krim pelembap intensif yang ramah untuk kulit hipersensitif di iklim tropis.'
            ],
            [
                'name' => 'Skin Aqua UV Moisture Milk SPF 50+ PA+++',
                'category' => 'Sunscreen',
                'price' => 58000,
                'suitable_for' => 'Semua jenis kulit, pemakaian harian',
                'key_ingredients' => 'Hyaluronic Acid, Collagen',
                'description' => 'Perlindungan harian sinar UV bertesktur susu ringan tanpa rasa lengket.'
            ],
            [
                'name' => 'Azarine Calm My Acne Sunscreen SPF 35 PA+++',
                'category' => 'Sunscreen',
                'price' => 39000,
                'suitable_for' => 'Kulit berminyak, berjerawat, sensitif',
                'key_ingredients' => 'Bakuchiol, Pionin, Canadian Willowherb',
                'description' => 'Sunscreen gel dingin bebas whitecast yang aman untuk meredakan jerawat aktif.'
            ],
            [
                'name' => 'Labore BiomeProtect Physical Sunscreen SPF 45 PA+++',
                'category' => 'Sunscreen',
                'price' => 165000,
                'suitable_for' => 'Kulit sensitif, alergi fragrance, ibu hamil',
                'key_ingredients' => 'Zinc Oxide, Titanium Dioxide, Microbiome',
                'description' => 'Tabir surya mineral 100% aman untuk perlindungan maksimal tanpa memicu iritasi.'
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}