<?php

namespace Modules\Pos\Database\Factories;

use Modules\Pos\Models\PosProduct;
use Modules\Pos\Models\PosProductSku;
use Modules\Pos\Models\PosVariantOption;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PosProductSku>
 */
class PosProductSkuFactory extends Factory
{
    protected $model = PosProductSku::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pos_product_id' => PosProduct::factory(),
            'sku' => 'SKU-' . $this->faker->unique()->numerify('######'),
            'pos_variant_option_1_id' => null,
            'pos_variant_option_2_id' => null,
            'price' => $this->faker->numberBetween(10000, 500000),
            'stock' => $this->faker->numberBetween(0, 100),
            'is_active' => $this->faker->boolean(90), // 90% aktif
        ];
    }

    /**
     * SKU dengan varian
     */
    public function withVariants(): static
    {
        return $this->state(fn (array $attributes) => [
            'pos_variant_option_1_id' => PosVariantOption::factory(),
            'pos_variant_option_2_id' => $this->faker->boolean(50) ? PosVariantOption::factory() : null,
        ]);
    }
}