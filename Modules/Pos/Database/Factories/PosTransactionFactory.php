<?php

namespace Modules\Pos\Database\Factories;

use Modules\Pos\Models\PosTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PosTransaction>
 */
class PosTransactionFactory extends Factory
{
    protected $model = PosTransaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'transaction_code' => 'TRX' . $this->faker->unique()->numerify('########'),
            'customer_name' => $this->faker->name(),
            'total' => $this->faker->numberBetween(50000, 1000000),
            'payment_method' => $this->faker->randomElement(['cash', 'card', 'qris', 'e-wallet']),
            'transaction_date' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}