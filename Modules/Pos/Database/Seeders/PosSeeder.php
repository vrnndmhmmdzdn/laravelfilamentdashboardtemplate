<?php

namespace Modules\Pos\Database\Seeders;

use Modules\Pos\Models\PosProduct;
use Modules\Pos\Models\PosProductSku;
use Modules\Pos\Models\PosTransaction;
use Modules\Pos\Models\PosTransactionItem;
use Modules\Pos\Models\PosVariantOption;
use Modules\Pos\Models\PosVariantType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Indomie (Mie Instan) - Has variants: Rasa
        $indomie = PosProduct::factory()->create([
            'name' => 'Indomie',
            'description' => 'Mie Instan',
            'category' => 'Makanan',
            'has_variants' => true,
        ]);

        $rasaVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $indomie->id,
            'name' => 'Rasa',
            'position' => 1,
        ]);

        $rasaOptions = [
            ['name' => 'Goreng', 'price' => 3500, 'stock' => 100],
            ['name' => 'Soto', 'price' => 3500, 'stock' => 80],
            ['name' => 'Ayam Bawang', 'price' => 3500, 'stock' => 90],
        ];

        foreach ($rasaOptions as $index => $rasa) {
            $rasaOption = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $rasaVariantType->id,
                'pos_product_id' => $indomie->id,
                'name' => $rasa['name'],
                'sort_order' => $index + 1,
            ]);

            PosProductSku::factory()->create([
                'pos_product_id' => $indomie->id,
                'sku' => 'IDM-' . strtoupper(substr($rasa['name'], 0, 3)),
                'pos_variant_option_1_id' => $rasaOption->id,
                'pos_variant_option_2_id' => null,
                'price' => $rasa['price'],
                'stock' => $rasa['stock'],
            ]);
        }

        // 2. Aqua (Air Mineral) - Has variants: Ukuran
        $aqua = PosProduct::factory()->create([
            'name' => 'Aqua',
            'description' => 'Air Mineral',
            'category' => 'Minuman',
            'has_variants' => true,
        ]);

        $ukuranVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $aqua->id,
            'name' => 'Ukuran',
            'position' => 1,
        ]);

        $ukuranOptions = [
            ['name' => '330ml', 'price' => 3000, 'stock' => 150],
            ['name' => '600ml', 'price' => 4000, 'stock' => 120],
            ['name' => '1500ml', 'price' => 7000, 'stock' => 80],
        ];

        foreach ($ukuranOptions as $index => $ukuran) {
            $ukuranOption = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $ukuranVariantType->id,
                'pos_product_id' => $aqua->id,
                'name' => $ukuran['name'],
                'sort_order' => $index + 1,
            ]);

            PosProductSku::factory()->create([
                'pos_product_id' => $aqua->id,
                'sku' => 'AQU-' . $ukuran['name'],
                'pos_variant_option_1_id' => $ukuranOption->id,
                'pos_variant_option_2_id' => null,
                'price' => $ukuran['price'],
                'stock' => $ukuran['stock'],
            ]);
        }

        // 3. Beras Pandan Wangi - Has variants: Berat
        $berasPandanWangi = PosProduct::factory()->create([
            'name' => 'Beras Pandan Wangi',
            'description' => 'Beras Premium',
            'category' => 'Sembako',
            'has_variants' => true,
        ]);

        $beratVariantType1 = PosVariantType::factory()->create([
            'pos_product_id' => $berasPandanWangi->id,
            'name' => 'Berat',
            'position' => 1,
        ]);

        $beratOptions1 = [
            ['name' => '5kg', 'price' => 75000, 'stock' => 50],
            ['name' => '10kg', 'price' => 145000, 'stock' => 40],
        ];

        foreach ($beratOptions1 as $index => $berat) {
            $beratOption = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $beratVariantType1->id,
                'pos_product_id' => $berasPandanWangi->id,
                'name' => $berat['name'],
                'sort_order' => $index + 1,
            ]);

            PosProductSku::factory()->create([
                'pos_product_id' => $berasPandanWangi->id,
                'sku' => 'BRS-PW-' . $berat['name'],
                'pos_variant_option_1_id' => $beratOption->id,
                'pos_variant_option_2_id' => null,
                'price' => $berat['price'],
                'stock' => $berat['stock'],
            ]);
        }

        // 4. Beras Rojo Lele - Has variants: Berat
        $berasRojoLele = PosProduct::factory()->create([
            'name' => 'Beras Rojo Lele',
            'description' => 'Beras Pulen',
            'category' => 'Sembako',
            'has_variants' => true,
        ]);

        $beratVariantType2 = PosVariantType::factory()->create([
            'pos_product_id' => $berasRojoLele->id,
            'name' => 'Berat',
            'position' => 1,
        ]);

        $beratOptions2 = [
            ['name' => '5kg', 'price' => 70000, 'stock' => 45],
            ['name' => '10kg', 'price' => 135000, 'stock' => 35],
        ];

        foreach ($beratOptions2 as $index => $berat) {
            $beratOption = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $beratVariantType2->id,
                'pos_product_id' => $berasRojoLele->id,
                'name' => $berat['name'],
                'sort_order' => $index + 1,
            ]);

            PosProductSku::factory()->create([
                'pos_product_id' => $berasRojoLele->id,
                'sku' => 'BRS-RL-' . $berat['name'],
                'pos_variant_option_1_id' => $beratOption->id,
                'pos_variant_option_2_id' => null,
                'price' => $berat['price'],
                'stock' => $berat['stock'],
            ]);
        }

        // 5. Telur Ayam Negeri - No variants
        $telur = PosProduct::factory()->create([
            'name' => 'Telur Ayam Negeri',
            'description' => 'Telur Segar per Kg',
            'category' => 'Protein',
            'has_variants' => false,
        ]);

        PosProductSku::factory()->create([
            'pos_product_id' => $telur->id,
            'sku' => 'TLR-001',
            'pos_variant_option_1_id' => null,
            'pos_variant_option_2_id' => null,
            'price' => 28000,
            'stock' => 60,
        ]);

        // 6. Gula Pasir - Has variants: Ukuran
        $gula = PosProduct::factory()->create([
            'name' => 'Gula Pasir',
            'description' => 'Gula Pasir Putih',
            'category' => 'Sembako',
            'has_variants' => true,
        ]);

        $gulaUkuranVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $gula->id,
            'name' => 'Ukuran',
            'position' => 1,
        ]);

        $gulaUkuranOptions = [
            ['name' => '1kg', 'price' => 15000, 'stock' => 70],
            ['name' => '5kg', 'price' => 72000, 'stock' => 40],
        ];

        foreach ($gulaUkuranOptions as $index => $ukuran) {
            $ukuranOption = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $gulaUkuranVariantType->id,
                'pos_product_id' => $gula->id,
                'name' => $ukuran['name'],
                'sort_order' => $index + 1,
            ]);

            PosProductSku::factory()->create([
                'pos_product_id' => $gula->id,
                'sku' => 'GUL-' . $ukuran['name'],
                'pos_variant_option_1_id' => $ukuranOption->id,
                'pos_variant_option_2_id' => null,
                'price' => $ukuran['price'],
                'stock' => $ukuran['stock'],
            ]);
        }

        // 7. Minyak Goreng Bimoli - Has variants: Ukuran
        $minyakBimoli = PosProduct::factory()->create([
            'name' => 'Minyak Goreng Bimoli',
            'description' => 'Minyak Goreng',
            'category' => 'Sembako',
            'has_variants' => true,
        ]);

        $minyakUkuranVariantType1 = PosVariantType::factory()->create([
            'pos_product_id' => $minyakBimoli->id,
            'name' => 'Ukuran',
            'position' => 1,
        ]);

        $minyakBimoliOptions = [
            ['name' => '1L', 'price' => 18000, 'stock' => 55],
            ['name' => '2L', 'price' => 35000, 'stock' => 45],
        ];

        foreach ($minyakBimoliOptions as $index => $ukuran) {
            $ukuranOption = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $minyakUkuranVariantType1->id,
                'pos_product_id' => $minyakBimoli->id,
                'name' => $ukuran['name'],
                'sort_order' => $index + 1,
            ]);

            PosProductSku::factory()->create([
                'pos_product_id' => $minyakBimoli->id,
                'sku' => 'MYK-BIM-' . $ukuran['name'],
                'pos_variant_option_1_id' => $ukuranOption->id,
                'pos_variant_option_2_id' => null,
                'price' => $ukuran['price'],
                'stock' => $ukuran['stock'],
            ]);
        }

        // 8. Minyak Goreng Sania - Has variants: Ukuran
        $minyakSania = PosProduct::factory()->create([
            'name' => 'Minyak Goreng Sania',
            'description' => 'Minyak Goreng',
            'category' => 'Sembako',
            'has_variants' => true,
        ]);

        $minyakUkuranVariantType2 = PosVariantType::factory()->create([
            'pos_product_id' => $minyakSania->id,
            'name' => 'Ukuran',
            'position' => 1,
        ]);

        $minyakSaniaOptions = [
            ['name' => '1L', 'price' => 17000, 'stock' => 50],
            ['name' => '2L', 'price' => 33000, 'stock' => 40],
        ];

        foreach ($minyakSaniaOptions as $index => $ukuran) {
            $ukuranOption = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $minyakUkuranVariantType2->id,
                'pos_product_id' => $minyakSania->id,
                'name' => $ukuran['name'],
                'sort_order' => $index + 1,
            ]);

            PosProductSku::factory()->create([
                'pos_product_id' => $minyakSania->id,
                'sku' => 'MYK-SAN-' . $ukuran['name'],
                'pos_variant_option_1_id' => $ukuranOption->id,
                'pos_variant_option_2_id' => null,
                'price' => $ukuran['price'],
                'stock' => $ukuran['stock'],
            ]);
        }

        // 9. Susu Frisian Flag - No variants (Ukuran sudah fixed 1L)
        $susuFrisianFlag = PosProduct::factory()->create([
            'name' => 'Susu Frisian Flag',
            'description' => 'Susu UHT 1L',
            'category' => 'Minuman',
            'has_variants' => false,
        ]);

        PosProductSku::factory()->create([
            'pos_product_id' => $susuFrisianFlag->id,
            'sku' => 'SSU-FRI-001',
            'pos_variant_option_1_id' => null,
            'pos_variant_option_2_id' => null,
            'price' => 12000,
            'stock' => 65,
        ]);

        // 10. Susu Indomilk - No variants
        $susuIndomilk = PosProduct::factory()->create([
            'name' => 'Susu Indomilk',
            'description' => 'Susu UHT 1L',
            'category' => 'Minuman',
            'has_variants' => false,
        ]);

        PosProductSku::factory()->create([
            'pos_product_id' => $susuIndomilk->id,
            'sku' => 'SSU-IND-001',
            'pos_variant_option_1_id' => null,
            'pos_variant_option_2_id' => null,
            'price' => 11000,
            'stock' => 70,
        ]);

        // 11. Sabun Lifebuoy - Has variants: Varian
        $sabunLifebuoy = PosProduct::factory()->create([
            'name' => 'Sabun Lifebuoy',
            'description' => 'Sabun Mandi Batangan',
            'category' => 'Toiletries',
            'has_variants' => true,
        ]);

        $sabunVarianVariantType1 = PosVariantType::factory()->create([
            'pos_product_id' => $sabunLifebuoy->id,
            'name' => 'Varian',
            'position' => 1,
        ]);

        $sabunLifebuoyOptions = [
            ['name' => 'Mild Care', 'price' => 4500, 'stock' => 85],
            ['name' => 'Total 10', 'price' => 5000, 'stock' => 80],
        ];

        foreach ($sabunLifebuoyOptions as $index => $varian) {
            $varianOption = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $sabunVarianVariantType1->id,
                'pos_product_id' => $sabunLifebuoy->id,
                'name' => $varian['name'],
                'sort_order' => $index + 1,
            ]);

            PosProductSku::factory()->create([
                'pos_product_id' => $sabunLifebuoy->id,
                'sku' => 'SBN-LFB-' . strtoupper(substr($varian['name'], 0, 3)),
                'pos_variant_option_1_id' => $varianOption->id,
                'pos_variant_option_2_id' => null,
                'price' => $varian['price'],
                'stock' => $varian['stock'],
            ]);
        }

        // 12. Sabun Lux - Has variants: Varian
        $sabunLux = PosProduct::factory()->create([
            'name' => 'Sabun Lux',
            'description' => 'Sabun Mandi Batangan',
            'category' => 'Toiletries',
            'has_variants' => true,
        ]);

        $sabunVarianVariantType2 = PosVariantType::factory()->create([
            'pos_product_id' => $sabunLux->id,
            'name' => 'Varian',
            'position' => 1,
        ]);

        $sabunLuxOptions = [
            ['name' => 'Soft Touch', 'price' => 5500, 'stock' => 75],
            ['name' => 'Fresh Splash', 'price' => 5500, 'stock' => 70],
        ];

        foreach ($sabunLuxOptions as $index => $varian) {
            $varianOption = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $sabunVarianVariantType2->id,
                'pos_product_id' => $sabunLux->id,
                'name' => $varian['name'],
                'sort_order' => $index + 1,
            ]);

            PosProductSku::factory()->create([
                'pos_product_id' => $sabunLux->id,
                'sku' => 'SBN-LUX-' . strtoupper(substr($varian['name'], 0, 3)),
                'pos_variant_option_1_id' => $varianOption->id,
                'pos_variant_option_2_id' => null,
                'price' => $varian['price'],
                'stock' => $varian['stock'],
            ]);
        }

        // 13. Kapal Api Special Mix - No variants
        $kopi = PosProduct::factory()->create([
            'name' => 'Kapal Api Special Mix',
            'description' => 'Kopi Sachet',
            'category' => 'Minuman',
            'has_variants' => false,
        ]);

        PosProductSku::factory()->create([
            'pos_product_id' => $kopi->id,
            'sku' => 'KPI-001',
            'pos_variant_option_1_id' => null,
            'pos_variant_option_2_id' => null,
            'price' => 2000,
            'stock' => 200,
        ]);

        // 14. Deterjen Rinso - Has variants: Ukuran
        $deterjenRinso = PosProduct::factory()->create([
            'name' => 'Deterjen Rinso',
            'description' => 'Deterjen Bubuk',
            'category' => 'Kebersihan',
            'has_variants' => true,
        ]);

        $deterjenUkuranVariantType1 = PosVariantType::factory()->create([
            'pos_product_id' => $deterjenRinso->id,
            'name' => 'Ukuran',
            'position' => 1,
        ]);

        $deterjenRinsoOptions = [
            ['name' => '800gr', 'price' => 15000, 'stock' => 50],
            ['name' => '1.8kg', 'price' => 32000, 'stock' => 35],
        ];

        foreach ($deterjenRinsoOptions as $index => $ukuran) {
            $ukuranOption = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $deterjenUkuranVariantType1->id,
                'pos_product_id' => $deterjenRinso->id,
                'name' => $ukuran['name'],
                'sort_order' => $index + 1,
            ]);

            PosProductSku::factory()->create([
                'pos_product_id' => $deterjenRinso->id,
                'sku' => 'DTR-RIN-' . $ukuran['name'],
                'pos_variant_option_1_id' => $ukuranOption->id,
                'pos_variant_option_2_id' => null,
                'price' => $ukuran['price'],
                'stock' => $ukuran['stock'],
            ]);
        }

        // 15. Deterjen Attack - Has variants: Ukuran
        $deterjenAttack = PosProduct::factory()->create([
            'name' => 'Deterjen Attack',
            'description' => 'Deterjen Bubuk',
            'category' => 'Kebersihan',
            'has_variants' => true,
        ]);

        $deterjenUkuranVariantType2 = PosVariantType::factory()->create([
            'pos_product_id' => $deterjenAttack->id,
            'name' => 'Ukuran',
            'position' => 1,
        ]);

        $deterjenAttackOptions = [
            ['name' => '800gr', 'price' => 14000, 'stock' => 45],
            ['name' => '1.8kg', 'price' => 30000, 'stock' => 30],
        ];

        foreach ($deterjenAttackOptions as $index => $ukuran) {
            $ukuranOption = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $deterjenUkuranVariantType2->id,
                'pos_product_id' => $deterjenAttack->id,
                'name' => $ukuran['name'],
                'sort_order' => $index + 1,
            ]);

            PosProductSku::factory()->create([
                'pos_product_id' => $deterjenAttack->id,
                'sku' => 'DTR-ATK-' . $ukuran['name'],
                'pos_variant_option_1_id' => $ukuranOption->id,
                'pos_variant_option_2_id' => null,
                'price' => $ukuran['price'],
                'stock' => $ukuran['stock'],
            ]);
        }

        // Buat beberapa transaksi
        for ($i = 1; $i <= 10; $i++) {
            $transaction = PosTransaction::factory()->create([
                'transaction_code' => 'TRX-' . date('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'transaction_date' => now()->subDays(rand(0, 30)),
                'total' => 0,
            ]);

            $totalAmount = 0;
            $itemCount = rand(1, 5);

            for ($j = 1; $j <= $itemCount; $j++) {
                $productSku = PosProductSku::inRandomOrder()->first();
                
                if ($productSku) {
                    $quantity = rand(1, 3);
                    $price = $productSku->price;
                    $subtotal = $quantity * $price;
                    $totalAmount += $subtotal;

                    $variantInfo = null;
                    if ($productSku->variantOption1 || $productSku->variantOption2) {
                        $variants = [];
                        if ($productSku->variantOption1 && $productSku->variantOption1->variantType) {
                            $variants[] = $productSku->variantOption1->variantType->name . ': ' . $productSku->variantOption1->name;
                        }
                        if ($productSku->variantOption2 && $productSku->variantOption2->variantType) {
                            $variants[] = $productSku->variantOption2->variantType->name . ': ' . $productSku->variantOption2->name;
                        }
                        $variantInfo = implode(', ', $variants);
                    }

                    PosTransactionItem::factory()->create([
                        'pos_transaction_id' => $transaction->id,
                        'pos_product_sku_id' => $productSku->id,
                        'pos_product_name' => $productSku->product ? $productSku->product->name : 'Unknown Product',
                        'pos_variant_info' => $variantInfo,
                        'pos_quantity' => $quantity,
                        'price' => $price,
                        'subtotal' => $subtotal,
                    ]);
                }
            }

            $transaction->update(['total' => $totalAmount]);
        }

        // 16. Teh Sariwangi - Has 2 variants: Ukuran × Jenis
        $tehSariwangi = PosProduct::factory()->create([
            'name' => 'Teh Sariwangi',
            'description' => 'Teh Celup',
            'category' => 'Minuman',
            'has_variants' => true,
        ]);

        $tehUkuranVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $tehSariwangi->id,
            'name' => 'Ukuran',
            'position' => 1,
        ]);

        $tehJenisVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $tehSariwangi->id,
            'name' => 'Jenis',
            'position' => 2,
        ]);

        $tehSariwangiData = [
            ['ukuran' => 'Isi 25', 'jenis' => 'Original', 'price' => 8500, 'stock' => 60],
            ['ukuran' => 'Isi 25', 'jenis' => 'Melati', 'price' => 9000, 'stock' => 55],
            ['ukuran' => 'Isi 50', 'jenis' => 'Original', 'price' => 16000, 'stock' => 45],
            ['ukuran' => 'Isi 50', 'jenis' => 'Melati', 'price' => 17000, 'stock' => 40],
        ];

        $tehUkuranOptions = ['Isi 25', 'Isi 50'];
        $tehJenisOptions = ['Original', 'Melati'];

        $tehUkuranVariantOptions = [];
        foreach ($tehUkuranOptions as $index => $ukuran) {
            $tehUkuranVariantOptions[$ukuran] = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $tehUkuranVariantType->id,
                'pos_product_id' => $tehSariwangi->id,
                'name' => $ukuran,
                'sort_order' => $index + 1,
            ]);
        }

        $tehJenisVariantOptions = [];
        foreach ($tehJenisOptions as $index => $jenis) {
            $tehJenisVariantOptions[$jenis] = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $tehJenisVariantType->id,
                'pos_product_id' => $tehSariwangi->id,
                'name' => $jenis,
                'sort_order' => $index + 1,
            ]);
        }

        foreach ($tehSariwangiData as $data) {
            PosProductSku::factory()->create([
                'pos_product_id' => $tehSariwangi->id,
                'sku' => 'TEH-' . str_replace(' ', '', $data['ukuran']) . '-' . strtoupper(substr($data['jenis'], 0, 3)),
                'pos_variant_option_1_id' => $tehUkuranVariantOptions[$data['ukuran']]->id,
                'pos_variant_option_2_id' => $tehJenisVariantOptions[$data['jenis']]->id,
                'price' => $data['price'],
                'stock' => $data['stock'],
            ]);
        }

        // 17. Kopi Kapal Api - Has 2 variants: Ukuran × Jenis
        $kopiKapalApi = PosProduct::factory()->create([
            'name' => 'Kopi Kapal Api',
            'description' => 'Kopi Bubuk',
            'category' => 'Minuman',
            'has_variants' => true,
        ]);

        $kopiUkuranVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $kopiKapalApi->id,
            'name' => 'Ukuran',
            'position' => 1,
        ]);

        $kopiJenisVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $kopiKapalApi->id,
            'name' => 'Jenis',
            'position' => 2,
        ]);

        $kopiKapalApiData = [
            ['ukuran' => '165gr', 'jenis' => 'Bubuk Biasa', 'price' => 13000, 'stock' => 50],
            ['ukuran' => '165gr', 'jenis' => 'Special Mix', 'price' => 14500, 'stock' => 45],
            ['ukuran' => '380gr', 'jenis' => 'Bubuk Biasa', 'price' => 28000, 'stock' => 35],
            ['ukuran' => '380gr', 'jenis' => 'Special Mix', 'price' => 31000, 'stock' => 30],
        ];

        $kopiUkuranOptions = ['165gr', '380gr'];
        $kopiJenisOptions = ['Bubuk Biasa', 'Special Mix'];

        $kopiUkuranVariantOptions = [];
        foreach ($kopiUkuranOptions as $index => $ukuran) {
            $kopiUkuranVariantOptions[$ukuran] = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $kopiUkuranVariantType->id,
                'pos_product_id' => $kopiKapalApi->id,
                'name' => $ukuran,
                'sort_order' => $index + 1,
            ]);
        }

        $kopiJenisVariantOptions = [];
        foreach ($kopiJenisOptions as $index => $jenis) {
            $kopiJenisVariantOptions[$jenis] = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $kopiJenisVariantType->id,
                'pos_product_id' => $kopiKapalApi->id,
                'name' => $jenis,
                'sort_order' => $index + 1,
            ]);
        }

        foreach ($kopiKapalApiData as $data) {
            PosProductSku::factory()->create([
                'pos_product_id' => $kopiKapalApi->id,
                'sku' => 'KPI-' . $data['ukuran'] . '-' . strtoupper(substr($data['jenis'], 0, 3)),
                'pos_variant_option_1_id' => $kopiUkuranVariantOptions[$data['ukuran']]->id,
                'pos_variant_option_2_id' => $kopiJenisVariantOptions[$data['jenis']]->id,
                'price' => $data['price'],
                'stock' => $data['stock'],
            ]);
        }

        // 18. Shampo Pantene - Has 2 variants: Ukuran × Varian
        $shampoPantene = PosProduct::factory()->create([
            'name' => 'Shampo Pantene',
            'description' => 'Shampo Rambut',
            'category' => 'Toiletries',
            'has_variants' => true,
        ]);

        $shampoUkuranVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $shampoPantene->id,
            'name' => 'Ukuran',
            'position' => 1,
        ]);

        $shampoVarianVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $shampoPantene->id,
            'name' => 'Varian',
            'position' => 2,
        ]);

        $shampoPanteneData = [
            ['ukuran' => '170ml', 'varian' => 'Anti Dandruff', 'price' => 18000, 'stock' => 40],
            ['ukuran' => '170ml', 'varian' => 'Hair Fall Control', 'price' => 18000, 'stock' => 38],
            ['ukuran' => '340ml', 'varian' => 'Anti Dandruff', 'price' => 32000, 'stock' => 30],
            ['ukuran' => '340ml', 'varian' => 'Hair Fall Control', 'price' => 32000, 'stock' => 28],
        ];

        $shampoUkuranOptions = ['170ml', '340ml'];
        $shampoVarianOptions = ['Anti Dandruff', 'Hair Fall Control'];

        $shampoUkuranVariantOptions = [];
        foreach ($shampoUkuranOptions as $index => $ukuran) {
            $shampoUkuranVariantOptions[$ukuran] = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $shampoUkuranVariantType->id,
                'pos_product_id' => $shampoPantene->id,
                'name' => $ukuran,
                'sort_order' => $index + 1,
            ]);
        }

        $shampoVarianVariantOptions = [];
        foreach ($shampoVarianOptions as $index => $varian) {
            $shampoVarianVariantOptions[$varian] = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $shampoVarianVariantType->id,
                'pos_product_id' => $shampoPantene->id,
                'name' => $varian,
                'sort_order' => $index + 1,
            ]);
        }

        foreach ($shampoPanteneData as $data) {
            PosProductSku::factory()->create([
                'pos_product_id' => $shampoPantene->id,
                'sku' => 'SHP-' . $data['ukuran'] . '-' . strtoupper(substr($data['varian'], 0, 3)),
                'pos_variant_option_1_id' => $shampoUkuranVariantOptions[$data['ukuran']]->id,
                'pos_variant_option_2_id' => $shampoVarianVariantOptions[$data['varian']]->id,
                'price' => $data['price'],
                'stock' => $data['stock'],
            ]);
        }

        // 19. Pasta Gigi Pepsodent - Has 2 variants: Ukuran × Varian
        $pastaGigiPepsodent = PosProduct::factory()->create([
            'name' => 'Pasta Gigi Pepsodent',
            'description' => 'Pasta Gigi',
            'category' => 'Toiletries',
            'has_variants' => true,
        ]);

        $pastaUkuranVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $pastaGigiPepsodent->id,
            'name' => 'Ukuran',
            'position' => 1,
        ]);

        $pastaVarianVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $pastaGigiPepsodent->id,
            'name' => 'Varian',
            'position' => 2,
        ]);

        $pastaPepsodentData = [
            ['ukuran' => '120gr', 'varian' => 'Whitening', 'price' => 11000, 'stock' => 55],
            ['ukuran' => '120gr', 'varian' => 'Herbal', 'price' => 10500, 'stock' => 50],
            ['ukuran' => '190gr', 'varian' => 'Whitening', 'price' => 17000, 'stock' => 35],
            ['ukuran' => '190gr', 'varian' => 'Herbal', 'price' => 16500, 'stock' => 32],
        ];

        $pastaUkuranOptions = ['120gr', '190gr'];
        $pastaVarianOptions = ['Whitening', 'Herbal'];

        $pastaUkuranVariantOptions = [];
        foreach ($pastaUkuranOptions as $index => $ukuran) {
            $pastaUkuranVariantOptions[$ukuran] = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $pastaUkuranVariantType->id,
                'pos_product_id' => $pastaGigiPepsodent->id,
                'name' => $ukuran,
                'sort_order' => $index + 1,
            ]);
        }

        $pastaVarianVariantOptions = [];
        foreach ($pastaVarianOptions as $index => $varian) {
            $pastaVarianVariantOptions[$varian] = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $pastaVarianVariantType->id,
                'pos_product_id' => $pastaGigiPepsodent->id,
                'name' => $varian,
                'sort_order' => $index + 1,
            ]);
        }

        foreach ($pastaPepsodentData as $data) {
            PosProductSku::factory()->create([
                'pos_product_id' => $pastaGigiPepsodent->id,
                'sku' => 'PST-' . $data['ukuran'] . '-' . strtoupper(substr($data['varian'], 0, 3)),
                'pos_variant_option_1_id' => $pastaUkuranVariantOptions[$data['ukuran']]->id,
                'pos_variant_option_2_id' => $pastaVarianVariantOptions[$data['varian']]->id,
                'price' => $data['price'],
                'stock' => $data['stock'],
            ]);
        }

        // 20. Tissue Nice - Has 2 variants: Jenis × Ukuran
        $tissueNice = PosProduct::factory()->create([
            'name' => 'Tissue Nice',
            'description' => 'Tissue',
            'category' => 'Toiletries',
            'has_variants' => true,
        ]);

        $tissueJenisVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $tissueNice->id,
            'name' => 'Jenis',
            'position' => 1,
        ]);

        $tissueUkuranVariantType = PosVariantType::factory()->create([
            'pos_product_id' => $tissueNice->id,
            'name' => 'Ukuran',
            'position' => 2,
        ]);

        $tissueNiceData = [
            ['jenis' => 'Facial', 'ukuran' => '50 sheets', 'price' => 5000, 'stock' => 80],
            ['jenis' => 'Facial', 'ukuran' => '250 sheets', 'price' => 22000, 'stock' => 45],
            ['jenis' => 'Toilet', 'ukuran' => '10 roll', 'price' => 18000, 'stock' => 55],
            ['jenis' => 'Toilet', 'ukuran' => '20 roll', 'price' => 35000, 'stock' => 30],
        ];

        $tissueJenisOptions = ['Facial', 'Toilet'];
        $tissueUkuranOptions = ['50 sheets', '250 sheets', '10 roll', '20 roll'];

        $tissueJenisVariantOptions = [];
        foreach ($tissueJenisOptions as $index => $jenis) {
            $tissueJenisVariantOptions[$jenis] = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $tissueJenisVariantType->id,
                'pos_product_id' => $tissueNice->id,
                'name' => $jenis,
                'sort_order' => $index + 1,
            ]);
        }

        $tissueUkuranVariantOptions = [];
        $sortOrder = 1;
        foreach ($tissueUkuranOptions as $ukuran) {
            $tissueUkuranVariantOptions[$ukuran] = PosVariantOption::factory()->create([
                'pos_variant_type_id' => $tissueUkuranVariantType->id,
                'pos_product_id' => $tissueNice->id,
                'name' => $ukuran,
                'sort_order' => $sortOrder++,
            ]);
        }

        foreach ($tissueNiceData as $data) {
            PosProductSku::factory()->create([
                'pos_product_id' => $tissueNice->id,
                'sku' => 'TSU-' . strtoupper(substr($data['jenis'], 0, 3)) . '-' . str_replace(' ', '', $data['ukuran']),
                'pos_variant_option_1_id' => $tissueJenisVariantOptions[$data['jenis']]->id,
                'pos_variant_option_2_id' => $tissueUkuranVariantOptions[$data['ukuran']]->id,
                'price' => $data['price'],
                'stock' => $data['stock'],
            ]);
        }
    }
}