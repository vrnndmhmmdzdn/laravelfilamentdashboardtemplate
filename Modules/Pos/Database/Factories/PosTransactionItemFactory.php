<?php

namespace Modules\Pos\Database\Factories;

use Modules\Pos\Models\PosProductSku;
use Modules\Pos\Models\PosTransaction;
use Modules\Pos\Models\PosTransactionItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PosTransactionItem>
 */
class PosTransactionItemFactory extends Factory
{
    protected $model = PosTransactionItem::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quantity = $this->faker->numberBetween(1, 5);
        $price = $this->faker->numberBetween(10000, 100000);
        $subtotal = $quantity * $price;

        return [
            'pos_transaction_id' => PosTransaction::factory(),
            'pos_product_sku_id' => PosProductSku::factory(),
            'pos_product_name' => $this->faker->words(2, true),
            'pos_variant_info' => $this->faker->optional()->sentence(3),
            'pos_quantity' => $quantity,
            'price' => $price,
            'subtotal' => $subtotal,
        ];
    }
}