<?php

namespace Modules\Pos\Database\Seeders;

use Modules\Pos\Models\PosProduct;
use Modules\Pos\Models\PosProductSku;
use Modules\Pos\Models\PosVariantOption;
use Modules\Pos\Models\PosVariantType;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Produk tanpa varian (30 produk)
        $productsWithoutVariants = PosProduct::factory()
            ->count(30)
            ->withoutVariants()
            ->create();

        // Buat SKU untuk produk tanpa varian
        foreach ($productsWithoutVariants as $product) {
            PosProductSku::factory()->create([
                'pos_product_id' => $product->id,
                'sku' => 'SKU-' . $product->id . '-001',
            ]);
        }

        // Produk dengan varian (20 produk)
        $productsWithVariants = PosProduct::factory()
            ->count(20)
            ->withVariants()
            ->create();

        foreach ($productsWithVariants as $product) {
            // Buat 2 tipe varian untuk setiap produk
            $variantType1 = PosVariantType::factory()->create([
                'pos_product_id' => $product->id,
                'name' => 'Ukuran',
                'position' => 1,
            ]);

            $variantType2 = PosVariantType::factory()->create([
                'pos_product_id' => $product->id,
                'name' => 'Warna',
                'position' => 2,
            ]);

            // Buat opsi untuk varian 1 (Ukuran)
            $sizeOptions = [];
            $sizes = ['S', 'M', 'L', 'XL'];
            foreach ($sizes as $index => $size) {
                $sizeOptions[] = PosVariantOption::factory()->create([
                    'pos_variant_type_id' => $variantType1->id,
                    'pos_product_id' => $product->id,
                    'name' => $size,
                    'sort_order' => $index,
                ]);
            }

            // Buat opsi untuk varian 2 (Warna)
            $colorOptions = [];
            $colors = ['Merah', 'Biru', 'Hijau'];
            foreach ($colors as $index => $color) {
                $colorOptions[] = PosVariantOption::factory()->create([
                    'pos_variant_type_id' => $variantType2->id,
                    'pos_product_id' => $product->id,
                    'name' => $color,
                    'sort_order' => $index,
                ]);
            }

            // Buat SKU untuk setiap kombinasi varian
            $skuCounter = 1;
            foreach ($sizeOptions as $sizeOption) {
                foreach ($colorOptions as $colorOption) {
                    PosProductSku::factory()->create([
                        'pos_product_id' => $product->id,
                        'sku' => 'SKU-' . $product->id . '-' . str_pad($skuCounter, 3, '0', STR_PAD_LEFT),
                        'pos_variant_option_1_id' => $sizeOption->id,
                        'pos_variant_option_2_id' => $colorOption->id,
                    ]);
                    $skuCounter++;
                }
            }
        }
    }
}