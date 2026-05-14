<?php

namespace Modules\GuruLes\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\GuruLes\Models\GuruLes;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GuruLes>
 */
class GuruLesFactory extends Factory
{
    protected $model = GuruLes::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subjects = [
            'Matematika',
            'Fisika',
            'Kimia',
            'Biologi',
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'Sejarah',
            'Geografi',
            'Ekonomi',
            'Akuntansi',
            'Komputer',
            'Musik',
            'Seni'
        ];

        return [
            'name' => fake()->name(),
            'whatsapp' => fake()->phoneNumber(),
            'subject' => fake()->randomElement($subjects),
            'latitude' => fake()->latitude(-6.9, -6.1), // Jakarta area
            'longitude' => fake()->longitude(106.7, 107.0), // Jakarta area
        ];
    }
}