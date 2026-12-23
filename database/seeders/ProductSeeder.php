<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // === CLEANSER (8 Produk) ===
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
                'name' => 'Cosrx Low pH Good Morning Gel Cleanser',
                'category' => 'Cleanser',
                'price' => 85000,
                'suitable_for' => 'Kulit berminyak, berjerawat, kombinasi',
                'key_ingredients' => 'Tea Tree Oil, BHA (Betaine Salicylate)',
                'description' => 'Pembersih wajah ber-pH rendah yang membersihkan minyak berlebih dan sel kulit mati dengan lembut.'
            ],
            [
                'name' => 'Senka Perfect Whip Acne Care',
                'category' => 'Cleanser',
                'price' => 62000,
                'suitable_for' => 'Kulit berjerawat, berminyak, pori-pori tersumbat',
                'key_ingredients' => 'Kyoto Chamomile Extract, Salicylic Acid, White Cocoon',
                'description' => 'Busa pembersih padat yang membantu meredakan bakteri penyebab jerawat dan mengontrol sebum.'
            ],
            [
                'name' => 'Somethinc Low pH Gentle Jelly Cleanser',
                'category' => 'Cleanser',
                'price' => 99000,
                'suitable_for' => 'Semua jenis kulit, sensitif, berjerawat, vegan',
                'key_ingredients' => 'Japanese Mugwort, Tea Tree, Centella, Peppermint',
                'description' => 'Pembersih wajah bertekstur jelly lembut yang menenangkan kemerahan tanpa merusak lapisan pelindung kulit.'
            ],
            [
                'name' => 'Skintific 5X Ceramide Low pH Cleanser',
                'category' => 'Cleanser',
                'price' => 98000,
                'suitable_for' => 'Kulit kering, sensitif, skin barrier rusak',
                'key_ingredients' => '5X Ceramide, Amino Acid, Niacinamide',
                'description' => 'Pembersih wajah dengan pH seimbang yang menjaga kelembapan dan mengembalikan kekuatan skin barrier.'
            ],
            [
                'name' => 'Garnier Micellar Cleansing Water Pink',
                'category' => 'Cleanser',
                'price' => 38000,
                'suitable_for' => 'Kulit sensitif, kering, pembersih makeup harian',
                'key_ingredients' => 'Micelles, Glycerin',
                'description' => 'First cleanser tanpa bilas dan tanpa parfum untuk mengangkat kotoran serta makeup dengan lembut.'
            ],

            // === TONER & ESSENCE (8 Produk) ===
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
                'name' => 'Pyunkang Yul Essence Toner',
                'category' => 'Toner',
                'price' => 135000,
                'suitable_for' => 'Kulit kering, dehidrasi, sensitif, bebas parfum',
                'key_ingredients' => 'Astragalus Membranaceus Root Extract',
                'description' => 'Toner kental kaya antioksidan yang memberi hidrasi mendalam tanpa bahan iritan.'
            ],
            [
                'name' => 'Avoskin Miraculous Refining Toner',
                'category' => 'Toner',
                'price' => 169000,
                'suitable_for' => 'Kulit kusam, tekstur kasar, komedo, bekas jerawat',
                'key_ingredients' => 'AHA, BHA, PHA, Niacinamide, Tea Tree',
                'description' => 'Toner eksfoliasi lembut untuk mengangkat sel kulit mati dan mencerahkan warna kulit tidak merata.'
            ],
            [
                'name' => 'NPURE Centella Asiatica Face Toner',
                'category' => 'Toner',
                'price' => 98000,
                'suitable_for' => 'Kulit berjerawat, meradang, berminyak',
                'key_ingredients' => 'Real Centella Leaves, Green Tea, Tranexamic Acid',
                'description' => 'Toner dengan daun Centella asli untuk menenangkan jerawat aktif dan menyegarkan kulit.'
            ],
            [
                'name' => 'Hada Labo Gokujyun Ultimate Moisturizing Lotion',
                'category' => 'Toner',
                'price' => 48000,
                'suitable_for' => 'Kulit kering, dehidrasi, sensitif, bebas fragrance',
                'key_ingredients' => '3 Tipe Hyaluronic Acid',
                'description' => 'Hydrating toner legendaris tanpa pewangi dan pewarna untuk mengunci kelembapan ekstra.'
            ],
            [
                'name' => 'Cosrx Advanced Snail 96 Mucin Power Essence',
                'category' => 'Essence',
                'price' => 185000,
                'suitable_for' => 'Kulit kering, bekas jerawat, tekstur tidak rata, sensitif',
                'key_ingredients' => 'Snail Secretion Filtrate 96%, Sodium Hyaluronate, Panthenol',
                'description' => 'Essence kaya nutrisi untuk mempercepat regenerasi sel kulit, memudarkan bekas jerawat, dan menghidrasi.'
            ],
            [
                'name' => 'Skintific 4D Hyaluronic Acid Barrier Essence Toner',
                'category' => 'Toner',
                'price' => 115000,
                'suitable_for' => 'Kulit dehidrasi, kering, kusam, sensitif',
                'key_ingredients' => '4D Hyaluronic Acid, Ceramide, Centella Asiatica',
                'description' => 'Essence toner yang menghidrasi kulit hingga lapisan terdalam dalam 10 detik dan menjaga elastisitas.'
            ],

            // === SERUM (11 Produk) ===
            [
                'name' => 'Somethinc Niacinamide + Moisture Sabi Beet Serum',
                'category' => 'Serum',
                'price' => 115000,
                'suitable_for' => 'Kulit kusam, noda hitam, hiperpigmentasi, semua jenis kulit',
                'key_ingredients' => 'Niacinamide 5%, SabiWhite, Beet Extract',
                'description' => 'Serum pencerah yang membantu memudarkan flek hitam dan memperkuat pelindung kulit.'
            ],
            [
                'name' => 'Skintific 10% Niacinamide Brightening Serum',
                'category' => 'Serum',
                'price' => 129000,
                'suitable_for' => 'Kulit kusam, bekas jerawat kehitaman (PIH)',
                'key_ingredients' => 'Niacinamide 10%, Alpha Arbutin, Ceramide',
                'description' => 'Serum pencerah intensif untuk meratakan warna kulit kusam tanpa membuat kulit kering.'
            ],
            [
                'name' => 'Avoskin Your Skin Bae Hyacross 3% + Green Tea',
                'category' => 'Serum',
                'price' => 139000,
                'suitable_for' => 'Kulit kering, dehidrasi, sensitif',
                'key_ingredients' => 'Hyacross 3%, Green Tea Extract',
                'description' => 'Serum hidrasi tinggi untuk mengunci kelembapan kulit dan menenangkan kemerahan.'
            ],
            [
                'name' => 'Scarlett Whitening Acne Serum',
                'category' => 'Serum',
                'price' => 75000,
                'suitable_for' => 'Kulit berjerawat, bruntusan, berminyak',
                'key_ingredients' => 'Tea Tree Water, Salicylic Acid, Centella Asiatica',
                'description' => 'Serum lokal terjangkau untuk membantu mengeringkan jerawat meradang dan meredakan bruntusan.'
            ],
            [
                'name' => 'Somethinc Level 1% Encapsulated Retinol',
                'category' => 'Serum',
                'price' => 155000,
                'suitable_for' => 'Penuaan dini, garis halus, tekstur kasar, pemula retinol',
                'key_ingredients' => 'Encapsulated Retinol 1%, Ceramide, Hyaluronic Acid',
                'description' => 'Serum anti-aging lembut dengan teknologi enkapsulasi yang minim iritasi untuk regenerasi kulit.'
            ],
            [
                'name' => 'The Originote Hyalu-C Serum',
                'category' => 'Serum',
                'price' => 48000,
                'suitable_for' => 'Kulit kusam, lelah, butuh antioksidan harian',
                'key_ingredients' => 'Vitamin C, Hyaluronic Acid, Flower Blend',
                'description' => 'Serum vitamin C ringan untuk menjaga kecerahan wajah dan melindungi dari radikal bebas.'
            ],
            [
                'name' => 'Skintific 2% Salicylic Acid Anti Acne Serum',
                'category' => 'Serum',
                'price' => 132000,
                'suitable_for' => 'Jerawat aktif, komedo hitam, pori-pori besar, berminyak',
                'key_ingredients' => 'ACS-Salicylic Acid 2%, Niacinamide, Ceramide',
                'description' => 'Serum khusus jerawat dengan teknologi enkapsulasi yang membersihkan pori tersumbat tanpa membuat kering.'
            ],
            [
                'name' => 'Avoskin Your Skin Bae Alpha Arbutin 3% + Grapeseed',
                'category' => 'Serum',
                'price' => 142000,
                'suitable_for' => 'Bekas jerawat hitam, flek hitam, warna kulit tidak merata',
                'key_ingredients' => 'Alpha Arbutin 3%, Grapeseed Extract',
                'description' => 'Serum pencerah target spesifik untuk memudarkan bekas jerawat PIE maupun PIH dan mencerahkan.'
            ],
            [
                'name' => 'Somethinc Bakuchiol Skinpair Oil Serum',
                'category' => 'Serum',
                'price' => 89000,
                'suitable_for' => 'Kulit sensitif, ibu hamil, anti-aging alternatif retinol',
                'key_ingredients' => 'Bakuchiol, Sunflower Seed Oil, Salicylic Acid',
                'description' => 'Alternatif alami retinol yang aman untuk kulit sensitif guna merangsang kolagen dan merawat jerawat.'
            ],
            [
                'name' => 'True to Skin Bakuchiol Anti-Aging Serum',
                'category' => 'Serum',
                'price' => 119000,
                'suitable_for' => 'Garis halus, kulit kendur, sensitif, kusam',
                'key_ingredients' => 'Bakuchiol 1%, PHA, Probiotics, 7 Seed Extracts',
                'description' => 'Serum anti-aging ringan yang mengencangkan kulit dan memperbaiki tekstur tanpa efek mengelupas.'
            ],
            [
                'name' => 'Whitelab Brightening Booster Serum',
                'category' => 'Serum',
                'price' => 78000,
                'suitable_for' => 'Kulit kusam, noda hitam, berminyak',
                'key_ingredients' => 'Niacinamide 10%, HyaluComplex-10, Marine Collagen',
                'description' => 'Serum lokal dengan kombinasi Niacinamide dan kolagen untuk wajah tampak cerah dan kenyal.'
            ],

            // === MOISTURIZER (10 Produk) ===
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
                'suitable_for' => 'Kulit sangat kering, mengelupas, rentan perih, bebas fragrance',
                'key_ingredients' => 'Microbiome, Revive Complex',
                'description' => 'Krim pelembap intensif yang ramah untuk kulit hipersensitif di iklim tropis.'
            ],
            [
                'name' => 'The Originote Hyalucera Moisturizer Gel',
                'category' => 'Moisturizer',
                'price' => 42000,
                'suitable_for' => 'Kulit berminyak, kombinasi, remaja, budget hemat',
                'key_ingredients' => 'Hyaluronic Acid, Ceramide, Chlorelina',
                'description' => 'Pelembap gel bening bebas minyak yang cepat meresap tanpa menyumbat pori.'
            ],
            [
                'name' => 'Dear Me Beauty Skin Barrier Water Cream',
                'category' => 'Moisturizer',
                'price' => 119000,
                'suitable_for' => 'Kulit normal, kering, sensitif, kusam',
                'key_ingredients' => 'Niacinamide, Ceramide, Peptide, Watermelon Extract',
                'description' => 'Pelembap berbasis air yang memberikan efek kenyal dan menenangkan kulit iritasi.'
            ],
            [
                'name' => 'Somethinc Ceramic Skin Saviour Moisturizer Gel',
                'category' => 'Moisturizer',
                'price' => 169000,
                'suitable_for' => 'Kulit kering, kombinasi, penghalang kulit lemah',
                'key_ingredients' => 'Hydrolyzed Marine Collagen, Palmitoyl Tripeptide, Ceramide NP',
                'description' => 'Pelembap kaya nutrisi untuk menjaga elastisitas dan mengunci kelembapan hingga 24 jam.'
            ],
            [
                'name' => 'Wardah Calm & Soothe Gel Moisturizer',
                'category' => 'Moisturizer',
                'price' => 55000,
                'suitable_for' => 'Kulit berminyak, berjerawat, kemerahan ringan',
                'key_ingredients' => 'Cica Complex, Panthenol, Allantoin',
                'description' => 'Pelembap gel ringan dengan sensasi sejuk untuk meredakan kemerahan akibat sinar matahari atau jerawat.'
            ],
            [
                'name' => 'The Originote Cica-B5 Soothing Moisturizer',
                'category' => 'Moisturizer',
                'price' => 46000,
                'suitable_for' => 'Kulit berjerawat, kemerahan, iritasi ringan',
                'key_ingredients' => 'Centella Asiatica, Panthenol (Vitamin B5)',
                'description' => 'Pelembap gel penenang kulit berjerawat dan sensitif dengan harga sangat terjangkau.'
            ],
            [
                'name' => 'Skintific Truffle Biome Skin Reborn Cream Gel',
                'category' => 'Moisturizer',
                'price' => 149000,
                'suitable_for' => 'Kulit kemerahan, iritasi, kulit stres, sensitif',
                'key_ingredients' => 'White Truffle, 5X Ceramide, Probiotic Complex',
                'description' => 'Pelembap dengan teknologi bubble gel yang meredakan kemerahan dan menyeimbangkan mikrobioma kulit.'
            ],
            [
                'name' => 'Emina Bright Stuff Moisturizing Cream',
                'category' => 'Moisturizer',
                'price' => 26000,
                'suitable_for' => 'Kulit normal, kusam, remaja, pemula skincare',
                'key_ingredients' => 'Summer Plum Extract, Vitamin E, UVA/UVB Filter',
                'description' => 'Krim pelembap harian ringan untuk mencerahkan wajah kusam dengan hasil akhir matte lembut.'
            ],
            [
                'name' => 'Cetaphil Moisturizing Cream',
                'category' => 'Moisturizer',
                'price' => 175000,
                'suitable_for' => 'Kulit sangat kering, eksim, sensitif, bebas parfum',
                'key_ingredients' => 'Sweet Almond Oil, Niacinamide, Panthenol, Glycerin',
                'description' => 'Krim pelembap kaya nutrisi tanpa pewangi untuk mengatasi kulit kering kronis dan pecah-pecah.'
            ],

            // === SUNSCREEN (8 Produk) ===
            [
                'name' => 'Skin Aqua UV Moisture Milk SPF 50+ PA+++',
                'category' => 'Sunscreen',
                'price' => 58000,
                'suitable_for' => 'Semua jenis kulit, pemakaian harian',
                'key_ingredients' => 'Hyaluronic Acid, Collagen',
                'description' => 'Perlindungan harian sinar UV bertekstur susu ringan tanpa rasa lengket.'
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
            [
                'name' => 'Facetology Triple Care Sunscreen SPF 40 PA+++',
                'category' => 'Sunscreen',
                'price' => 79000,
                'suitable_for' => 'Kulit berminyak, kombinasi, butuh efek mencerahkan',
                'key_ingredients' => 'Niacinamide, Tranexamic Acid, Mugwort, Cica',
                'description' => 'Hybrid sunscreen ringan yang melindungi dari sinar UV sekaligus menenangkan dan mencerahkan wajah.'
            ],
            [
                'name' => 'Wardah UV Shield Essential Gel Sunscreen Serum SPF 35 PA+++',
                'category' => 'Sunscreen',
                'price' => 37000,
                'suitable_for' => 'Kulit normal, kering, aktivitas luar ruangan',
                'key_ingredients' => 'Vitamin E, Pro Vitamin B5, Glutathione',
                'description' => 'Sunscreen gel tanpa alkohol yang melembapkan dan melindungi kulit dari paparan sinar biru dan UV.'
            ],
            [
                'name' => 'Azarine Hydrasoothe Sunscreen Gel SPF 45 PA++++',
                'category' => 'Sunscreen',
                'price' => 65000,
                'suitable_for' => 'Kulit berminyak, kombinasi, berjerawat, bebas alkohol',
                'key_ingredients' => 'Royal Jelly, Aloe Vera, Green Tea, Resveratrol',
                'description' => 'Tabir surya gel berbahan dasar air yang dingin, cepat meresap, dan tidak meninggalkan residu putih.'
            ],
            [
                'name' => 'Carasun Solar Smart UV Protector SPF 45 PA++++',
                'category' => 'Sunscreen',
                'price' => 72000,
                'suitable_for' => 'Semua jenis kulit, sensitif, iklim tropis',
                'key_ingredients' => 'Rice Extract, CityStem',
                'description' => 'Sunscreen dengan tekstur seringan awan (CloudLike) yang melindungi kulit dari polusi dan sinar UV.'
            ],
            [
                'name' => 'Skintific 5X Ceramide Serum Sunscreen SPF 50+ PA++++',
                'category' => 'Sunscreen',
                'price' => 118000,
                'suitable_for' => 'Skin barrier rusak, kulit kering, sensitif',
                'key_ingredients' => '5X Ceramide, Hyaluronic Acid, Tinosorb S/M',
                'description' => 'Sunscreen dengan perlindungan tinggi yang sekaligus memperbaiki pelindung kulit dan mengunci hidrasi.'
            ],

            // === TREATMENT, MASK & EYE/LIP CARE (5 Produk) ===
            [
                'name' => 'Acnes Sealing Jell',
                'category' => 'Spot Treatment',
                'price' => 32000,
                'suitable_for' => 'Jerawat batu, jerawat meradang, bruntusan lokal',
                'key_ingredients' => 'Sulfur, Salicylic Acid, Vitamin E',
                'description' => 'Gel totol jerawat transparan untuk mengecilkan volume jerawat dan mengurangi kemerahan.'
            ],
            [
                'name' => 'Skintific Mugwort Acne Clay Stick',
                'category' => 'Masker',
                'price' => 89000,
                'suitable_for' => 'Kulit berminyak, komedo, pori-pori besar, berjerawat',
                'key_ingredients' => 'Mugwort, Salicylic Acid, Niacinamide',
                'description' => 'Masker clay bentuk stick praktis untuk membersihkan pori-pori tanpa membuat kulit tertarik.'
            ],
            [
                'name' => 'Cosrx Acne Pimple Master Patch',
                'category' => 'Spot Treatment',
                'price' => 45000,
                'suitable_for' => 'Jerawat matang, melindungi jerawat dari debu dan sentuhan',
                'key_ingredients' => 'Hydrocolloid',
                'description' => 'Plester jerawat tipis yang menyerap cairan jerawat sekaligus mencegah bekas luka.'
            ],
            [
                'name' => 'Somethinc Game Changer Tripeptide Eye Concentrate Gel',
                'category' => 'Eye Care',
                'price' => 145000,
                'suitable_for' => 'Mata panda, kantung mata, garis halus area mata',
                'key_ingredients' => '3 Peptides, Aloe Vera, Hyaluronic Acid',
                'description' => 'Gel mata ringan dengan aplikator keramik dingin untuk menyamarkan lingkaran hitam dan kelelahan mata.'
            ],
            [
                'name' => 'Vaseline Lip Therapy Rosy Lips',
                'category' => 'Lip Care',
                'price' => 42000,
                'suitable_for' => 'Bibir kering, pecah-pecah, kusam',
                'key_ingredients' => 'Petroleum Jelly, Rose Oil, Sweet Almond Oil',
                'description' => 'Pelembap bibir intensif yang mengunci kelembapan alami dan memberikan rona merah muda alami.'
            ],
        ];

                foreach ($products as $item) {
            $product = Product::updateOrCreate(['name' => $item['name']], $item);
            $product->created_at = now();
            $product->updated_at = now();
            $product->save();
        }
    }
}