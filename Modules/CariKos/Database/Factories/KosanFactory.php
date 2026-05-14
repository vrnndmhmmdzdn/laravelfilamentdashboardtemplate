<?php

namespace Modules\CariKos\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\CariKos\Models\Kosan;

class KosanFactory extends Factory
{
    protected $model = Kosan::class;

    public function definition(): array
    {
        // Area-area di Jakarta dengan koordinat yang berbeda
        $jakartaAreas = [
            'Jakarta Pusat' => ['lat' => -6.1745, 'lng' => 106.8227, 'kelurahan' => ['Menteng', 'Gambir', 'Tanah Abang', 'Kemayoran', 'Senen', 'Cempaka Putih', 'Johar Baru', 'Sawah Besar']],
            'Jakarta Selatan' => ['lat' => -6.2615, 'lng' => 106.8106, 'kelurahan' => ['Kebayoran Baru', 'Kebayoran Lama', 'Pesanggrahan', 'Cilandak', 'Pasar Minggu', 'Jagakarsa', 'Mampang Prapatan', 'Pancoran', 'Tebet', 'Setiabudi']],
            'Jakarta Timur' => ['lat' => -6.2250, 'lng' => 106.9004, 'kelurahan' => ['Matraman', 'Pulogadung', 'Jatinegara', 'Duren Sawit', 'Kramat Jati', 'Pasar Rebo', 'Cakung', 'Cipayung', 'Makasar', 'Cakung']],
            'Jakarta Barat' => ['lat' => -6.1352, 'lng' => 106.7606, 'kelurahan' => ['Grogol Petamburan', 'Taman Sari', 'Tambora', 'Kebon Jeruk', 'Kalideres', 'Palmerah', 'Cengkareng', 'Kembangan']],
            'Jakarta Utara' => ['lat' => -6.1388, 'lng' => 106.8650, 'kelurahan' => ['Penjaringan', 'Pademangan', 'Tanjung Priok', 'Koja', 'Kelapa Gading', 'Cilincing']]
        ];
        
        // Pilih area Jakarta secara random
        $selectedArea = $this->faker->randomElement(array_keys($jakartaAreas));
        $areaData = $jakartaAreas[$selectedArea];
        $kelurahan = $this->faker->randomElement($areaData['kelurahan']);
        
        // Generate koordinat dalam radius area tersebut
        $baseCoord = $areaData;
        $latitude = $baseCoord['lat'] + $this->faker->randomFloat(4, -0.05, 0.05);
        $longitude = $baseCoord['lng'] + $this->faker->randomFloat(4, -0.05, 0.05);
        
        // Nama kosan yang lebih realistis
        $kosanNames = [
            'Kosan Mahasiswa ' . $kelurahan,
            'Kosan Putri ' . $kelurahan, 
            'Kosan Putra ' . $kelurahan,
            'Kosan Exclusive ' . $kelurahan,
            'Kosan Nyaman ' . $kelurahan,
            'Kosan Modern ' . $kelurahan,
            'Kosan Strategis ' . $kelurahan,
            'Kosan Bersih ' . $kelurahan
        ];
        
        // Alamat yang lebih spesifik untuk Jakarta
        $jalanNames = [
            'Jl. Raya ' . $kelurahan,
            'Jl. ' . $kelurahan . ' Raya',
            'Jl. ' . $kelurahan . ' Utara',
            'Jl. ' . $kelurahan . ' Selatan',
            'Jl. ' . $kelurahan . ' Timur',
            'Jl. ' . $kelurahan . ' Barat',
            'Jl. ' . $kelurahan . ' Tengah'
        ];
        
        $alamat = $this->faker->randomElement($jalanNames) . ' No. ' . $this->faker->numberBetween(1, 999) . ', ' . $kelurahan . ', ' . $selectedArea . ', DKI Jakarta';
        
        return [
            'nama' => $this->faker->randomElement($kosanNames),
            'kota' => $selectedArea, // Menggunakan area Jakarta sebagai kota
            'alamat' => $alamat,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'harga' => $this->faker->numberBetween(800000, 4000000), // Harga disesuaikan untuk Jakarta
            'jumlah_kamar' => $this->faker->numberBetween(8, 50),
            'whatsapp' => '081234567890',
        ];
    }
}