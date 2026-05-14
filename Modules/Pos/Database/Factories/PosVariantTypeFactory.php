<?php

namespace Modules\Pos\Database\Factories;

use Modules\Pos\Models\PosProduct;
use Modules\Pos\Models\PosVariantType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\Modules\Pos\Models\PosVariantType>
 */
class PosVariantTypeFactory extends Factory
{
    protected $model = PosVariantType::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $variantNames = ['Ukuran', 'Rasa', 'Kemasan', 'Varian', 'Isi', 'Jenis'];
        
        return [
            'pos_product_id' => PosProduct::factory(),
            'name' => $this->faker->randomElement($variantNames),
            'position' => 1,
        ];
    }
}