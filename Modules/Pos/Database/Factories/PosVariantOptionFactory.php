<?php

namespace Modules\Pos\Database\Factories;

use Modules\Pos\Models\PosProduct;
use Modules\Pos\Models\PosVariantOption;
use Modules\Pos\Models\PosVariantType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PosVariantOption>
 */
class PosVariantOptionFactory extends Factory
{
    protected $model = PosVariantOption::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pos_variant_type_id' => PosVariantType::factory(),
            'pos_product_id' => PosProduct::factory(),
            'name' => $this->faker->word(),
            'sort_order' => $this->faker->numberBetween(0, 10),
        ];
    }

    /**
     * Opsi ukuran untuk produk toko kelontong
     */
    public function sizeOptions(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => $this->faker->randomElement(['Kecil', 'Sedang', 'Besar', 'Jumbo', '250ml', '500ml', '1L', '1.5L']),
        ]);
    }

    /**
     * Opsi rasa
     */
    public function flavorOptions(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => $this->faker->randomElement(['Original', 'Pedas', 'Manis', 'Asin', 'Keju', 'BBQ', 'Balado', 'Jagung Bakar']),
        ]);
    }

    /**
     * Opsi kemasan
     */
    public function packagingOptions(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => $this->faker->randomElement(['Sachet', 'Botol', 'Kaleng', 'Dus', 'Plastik', 'Refill']),
        ]);
    }
}