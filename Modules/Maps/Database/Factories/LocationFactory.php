<?php

namespace Modules\Maps\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Maps\Models\Location;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Location>
 */
class LocationFactory extends Factory
{
    protected $model = Location::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Koordinat sekitar Jakarta
        $jakartaLat = -6.2088;
        $jakartaLng = 106.8456;
        
        // Radius sekitar 50km dari Jakarta
        $radius = 0.5; // dalam derajat (sekitar 50km)
        
        return [
            'name' => $this->faker->randomElement([
                'Mall Taman Anggrek',
                'Monas',
                'Bundaran HI',
                'Kota Tua Jakarta',
                'Ancol Dreamland',
                'Ragunan Zoo',
                'Kemang Village',
                'Plaza Indonesia',
                'Grand Indonesia',
                'Central Park Mall',
                'Senayan City',
                'Pacific Place',
                'Pondok Indah Mall',
                'Kelapa Gading Mall',
                'Sunter Mall',
                'Cibubur Junction',
                'Depok Town Square',
                'Bintaro Jaya Xchange',
                'Lippo Mall Kemang',
                'ITC Cempaka Mas',
                'Pasar Baru',
                'Tanah Abang',
                'Blok M Square',
                'Fatmawati City Center',
                'Cilandak Town Square',
                'Pejaten Village',
                'Kalibata City',
                'Tebet Eco Park',
                'Taman Suropati',
                'Menteng Park',
                'Taman Cattleya',
                'Taman Langsat',
                'Taman Ayodya',
                'Taman Spathodea',
                'Taman Mataram',
                'Stasiun Gambir',
                'Stasiun Senen',
                'Stasiun Pasar Minggu',
                'Stasiun Tanah Abang',
                'Stasiun Manggarai',
                'Universitas Indonesia',
                'Universitas Trisakti',
                'Universitas Bina Nusantara',
                'Universitas Pancasila',
                'SCBD',
                'Kuningan City',
                'Epicentrum Walk',
                'Casablanca',
                'MT Haryono',
                'Cawang',
            ]) . ' - ' . $this->faker->streetName,
            'latitude' => $jakartaLat + $this->faker->randomFloat(6, -$radius, $radius),
            'longitude' => $jakartaLng + $this->faker->randomFloat(6, -$radius, $radius),
        ];
    }
}