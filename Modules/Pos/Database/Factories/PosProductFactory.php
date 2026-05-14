<?php

namespace Modules\Pos\Database\Factories;

use Modules\Pos\Models\PosProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class PosProductFactory extends Factory
{
    protected $model = PosProduct::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Makanan Ringan', 'Minuman', 'Bumbu Dapur', 'Kebutuhan Harian', 'Rokok', 'Perlengkapan Mandi'];
        
        $products = [
            // Makanan Ringan
            'Chitato', 'Taro', 'Lays', 'Cheetos', 'Pringles', 'Oreo', 'Roma Biskuit', 'Khong Guan',
            'Richeese', 'Nabati', 'Wafer Tango', 'Beng Beng', 'SilverQueen', 'Toblerone',
            
            // Minuman
            'Aqua', 'Teh Botol Sosro', 'Coca Cola', 'Sprite', 'Fanta', 'Pocari Sweat', 'Mizone',
            'Ultra Milk', 'Susu Bendera', 'Kopi Kapal Api', 'Good Day', 'Nescafe', 'Teh Celup Sariwangi',
            
            // Bumbu Dapur
            'Royco', 'Masako', 'Kecap Bango', 'Kecap ABC', 'Saos Sambal ABC', 'Bon Cabe',
            'Garam Dolphin', 'Gula Pasir', 'Minyak Bimoli', 'Minyak Tropical', 'Tepung Terigu Segitiga',
            
            // Kebutuhan Harian
            'Sabun Lifebuoy', 'Sabun Lux', 'Shampo Pantene', 'Shampo Clear', 'Pasta Gigi Pepsodent',
            'Pasta Gigi Close Up', 'Deterjen Rinso', 'Deterjen Attack', 'Tissue Paseo', 'Tissue Tessa',
            
            // Rokok
            'Gudang Garam Merah', 'Gudang Garam Surya', 'Djarum Super', 'Marlboro', 'Sampoerna Mild',
            'LA Lights', 'Dji Sam Soe', 'Bentoel Biru',
            
            // Perlengkapan Mandi
            'Sabun Mandi Nuvo', 'Sabun Mandi Biore', 'Shampo Sunsilk', 'Shampo Rejoice',
            'Kondisioner Pantene', 'Body Lotion Vaseline', 'Deodorant Rexona'
        ];
        
        return [
            'name' => $this->faker->randomElement($products),
            'category' => $this->faker->randomElement($categories),
            'description' => $this->faker->sentence(10),
            'has_variants' => $this->faker->boolean(70), // 70% kemungkinan punya varian
        ];
    }

    /**
     * Product tanpa varian
     */
    public function withoutVariants(): static
    {
        return $this->state(fn (array $attributes) => [
            'has_variants' => false,
        ]);
    }

    /**
     * Product dengan varian
     */
    public function withVariants(): static
    {
        return $this->state(fn (array $attributes) => [
            'has_variants' => true,
        ]);
    }
}