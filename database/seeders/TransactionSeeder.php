<?php

namespace Database\Seeders;

use App\Models\ProductSku;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productSkus = ProductSku::where('is_active', true)
            ->where('stock', '>', 0)
            ->get();

        if ($productSkus->isEmpty()) {
            $this->command->warn('Tidak ada product SKU yang tersedia. Jalankan ProductSeeder terlebih dahulu.');
            return;
        }

        // Buat 100 transaksi
        for ($i = 1; $i <= 100; $i++) {
            $transaction = Transaction::factory()->create([
                'transaction_code' => Transaction::generateTransactionCode(),
            ]);

            // Setiap transaksi punya 1-5 item
            $itemCount = rand(1, 5);
            $totalAmount = 0;

            for ($j = 0; $j < $itemCount; $j++) {
                $productSku = $productSkus->random();
                $quantity = rand(1, 3);
                $price = $productSku->price;
                $subtotal = $quantity * $price;

                // Buat variant info string
                $variantInfo = null;
                if ($productSku->variantOption1 || $productSku->variantOption2) {
                    $variants = [];
                    if ($productSku->variantOption1) {
                        $variants[] = $productSku->variantOption1->variantType->name . ': ' . $productSku->variantOption1->name;
                    }
                    if ($productSku->variantOption2) {
                        $variants[] = $productSku->variantOption2->variantType->name . ': ' . $productSku->variantOption2->name;
                    }
                    $variantInfo = implode(', ', $variants);
                }

                TransactionItem::factory()
                    ->for($transaction)
                    ->for($productSku)
                    ->create([
                        'product_name' => $productSku->product->name,
                        'variant_info' => $variantInfo,
                        'quantity' => $quantity,
                        'price' => $price,
                        'subtotal' => $subtotal,
                    ]);

                $totalAmount += $subtotal;

                // Update stock
                $productSku->decrement('stock', $quantity);
            }

            // Update total transaksi
            $transaction->update(['total' => $totalAmount]);
        }
    }
}