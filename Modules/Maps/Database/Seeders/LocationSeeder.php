<?php

namespace Modules\Maps\Database\Seeders;

use Modules\Maps\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            // Jakarta Pusat
            ['name' => 'Monas (Monumen Nasional)', 'latitude' => -6.1754, 'longitude' => 106.8272],
            ['name' => 'Istana Merdeka', 'latitude' => -6.1701, 'longitude' => 106.8219],
            ['name' => 'Masjid Istiqlal', 'latitude' => -6.1702, 'longitude' => 106.8311],
            ['name' => 'Katedral Jakarta', 'latitude' => -6.1695, 'longitude' => 106.8313],
            ['name' => 'Museum Bank Indonesia', 'latitude' => -6.1368, 'longitude' => 106.8135],
            ['name' => 'Kota Tua Jakarta', 'latitude' => -6.1352, 'longitude' => 106.8133],
            ['name' => 'Museum Fatahillah', 'latitude' => -6.1349, 'longitude' => 106.8133],
            ['name' => 'Stasiun Gambir', 'latitude' => -6.1665, 'longitude' => 106.8308],
            ['name' => 'Plaza Indonesia', 'latitude' => -6.1944, 'longitude' => 106.8231],
            ['name' => 'Grand Indonesia', 'latitude' => -6.1953, 'longitude' => 106.8219],

            // Jakarta Selatan
            ['name' => 'Blok M Square', 'latitude' => -6.2441, 'longitude' => 106.7991],
            ['name' => 'Senayan City', 'latitude' => -6.2253, 'longitude' => 106.7981],
            ['name' => 'Plaza Senayan', 'latitude' => -6.2253, 'longitude' => 106.7981],
            ['name' => 'Pondok Indah Mall', 'latitude' => -6.2659, 'longitude' => 106.7844],
            ['name' => 'Kemang Village', 'latitude' => -6.2615, 'longitude' => 106.8166],
            ['name' => 'Ragunan Zoo', 'latitude' => -6.3110, 'longitude' => 106.8201],
            ['name' => 'Universitas Indonesia', 'latitude' => -6.3688, 'longitude' => 106.8313],
            ['name' => 'Cilandak Town Square', 'latitude' => -6.2916, 'longitude' => 106.8019],
            ['name' => 'Lippo Mall Kemang', 'latitude' => -6.2615, 'longitude' => 106.8166],
            ['name' => 'Gandaria City', 'latitude' => -6.2441, 'longitude' => 106.7991],

            // Jakarta Barat
            ['name' => 'Central Park Mall', 'latitude' => -6.1781, 'longitude' => 106.7906],
            ['name' => 'Taman Anggrek Mall', 'latitude' => -6.1781, 'longitude' => 106.7906],
            ['name' => 'Mall Taman Anggrek', 'latitude' => -6.1781, 'longitude' => 106.7906],
            ['name' => 'Puri Indah Mall', 'latitude' => -6.1888, 'longitude' => 106.7344],
            ['name' => 'Mal Ciputra', 'latitude' => -6.1888, 'longitude' => 106.7344],
            ['name' => 'Universitas Trisakti', 'latitude' => -6.1701, 'longitude' => 106.7906],
            ['name' => 'Pasar Tanah Abang', 'latitude' => -6.1888, 'longitude' => 106.8125],
            ['name' => 'Stasiun Tanah Abang', 'latitude' => -6.1888, 'longitude' => 106.8125],
            ['name' => 'Mall Ciputra', 'latitude' => -6.1888, 'longitude' => 106.7344],
            ['name' => 'Neo Soho', 'latitude' => -6.1781, 'longitude' => 106.7906],

            // Jakarta Utara
            ['name' => 'Ancol Dreamland', 'latitude' => -6.1222, 'longitude' => 106.8344],
            ['name' => 'Pantai Ancol', 'latitude' => -6.1222, 'longitude' => 106.8344],
            ['name' => 'Dunia Fantasi (Dufan)', 'latitude' => -6.1222, 'longitude' => 106.8344],
            ['name' => 'SeaWorld Ancol', 'latitude' => -6.1222, 'longitude' => 106.8344],
            ['name' => 'Atlantis Water Adventure', 'latitude' => -6.1222, 'longitude' => 106.8344],
            ['name' => 'Mall of Indonesia', 'latitude' => -6.1472, 'longitude' => 106.8906],
            ['name' => 'Kelapa Gading Mall', 'latitude' => -6.1472, 'longitude' => 106.8906],
            ['name' => 'Artha Gading Mall', 'latitude' => -6.1472, 'longitude' => 106.8906],
            ['name' => 'Pelabuhan Sunda Kelapa', 'latitude' => -6.1083, 'longitude' => 106.8072],
            ['name' => 'Pasar Ikan', 'latitude' => -6.1083, 'longitude' => 106.8072],

            // Jakarta Timur
            ['name' => 'Taman Mini Indonesia Indah', 'latitude' => -6.3025, 'longitude' => 106.8953],
            ['name' => 'Cibubur Junction', 'latitude' => -6.3688, 'longitude' => 106.8953],
            ['name' => 'Mall Klapa Gading', 'latitude' => -6.1472, 'longitude' => 106.8906],
            ['name' => 'Mal Arion', 'latitude' => -6.2253, 'longitude' => 106.8906],
            ['name' => 'Universitas Negeri Jakarta', 'latitude' => -6.1388, 'longitude' => 106.8719],
            ['name' => 'Pasar Jatinegara', 'latitude' => -6.2153, 'longitude' => 106.8719],
            ['name' => 'Stasiun Jatinegara', 'latitude' => -6.2153, 'longitude' => 106.8719],
            ['name' => 'Matraman Plaza', 'latitude' => -6.1944, 'longitude' => 106.8594],
            ['name' => 'Buaran Plaza', 'latitude' => -6.1472, 'longitude' => 106.8906],
            ['name' => 'Cipinang Indah Mall', 'latitude' => -6.2153, 'longitude' => 106.8719],

            // Bogor
            ['name' => 'Kebun Raya Bogor', 'latitude' => -6.5972, 'longitude' => 106.8000],
            ['name' => 'Istana Bogor', 'latitude' => -6.5972, 'longitude' => 106.8000],
            ['name' => 'Botani Square', 'latitude' => -6.5972, 'longitude' => 106.8000],
            ['name' => 'Ekalokasari Plaza', 'latitude' => -6.5972, 'longitude' => 106.8000],
            ['name' => 'Bogor Trade Mall', 'latitude' => -6.5972, 'longitude' => 106.8000],

            // Depok
            ['name' => 'Margonda Raya', 'latitude' => -6.3688, 'longitude' => 106.8313],
            ['name' => 'Depok Town Square', 'latitude' => -6.3688, 'longitude' => 106.8313],
            ['name' => 'Margo City', 'latitude' => -6.3688, 'longitude' => 106.8313],
            ['name' => 'ITC Depok', 'latitude' => -6.3688, 'longitude' => 106.8313],
            ['name' => 'Mall Pesona Square', 'latitude' => -6.3688, 'longitude' => 106.8313],

            // Tangerang
            ['name' => 'Alam Sutera', 'latitude' => -6.2382, 'longitude' => 106.6594],
            ['name' => 'Living World', 'latitude' => -6.2382, 'longitude' => 106.6594],
            ['name' => 'Mall @ Alam Sutera', 'latitude' => -6.2382, 'longitude' => 106.6594],
            ['name' => 'Supermall Karawaci', 'latitude' => -6.1888, 'longitude' => 106.6219],
            ['name' => 'Lippo Karawaci', 'latitude' => -6.1888, 'longitude' => 106.6219],

            // Bekasi
            ['name' => 'Metropolitan Mall', 'latitude' => -6.2382, 'longitude' => 107.0031],
            ['name' => 'Mega Bekasi Hypermall', 'latitude' => -6.2382, 'longitude' => 107.0031],
            ['name' => 'Bekasi Cyber Park', 'latitude' => -6.2382, 'longitude' => 107.0031],
            ['name' => 'Grand Mall Bekasi', 'latitude' => -6.2382, 'longitude' => 107.0031],
            ['name' => 'Blu Plaza', 'latitude' => -6.2382, 'longitude' => 107.0031],

            // Area lainnya sekitar Jakarta
            ['name' => 'Citra Raya', 'latitude' => -6.2382, 'longitude' => 106.5594],
            ['name' => 'BSD City', 'latitude' => -6.3025, 'longitude' => 106.6594],
            ['name' => 'Bintaro Jaya', 'latitude' => -6.2659, 'longitude' => 106.7344],
            ['name' => 'Serpong', 'latitude' => -6.3025, 'longitude' => 106.6594],
            ['name' => 'Gading Serpong', 'latitude' => -6.2382, 'longitude' => 106.6219],
            ['name' => 'Summarecon Mal Serpong', 'latitude' => -6.2382, 'longitude' => 106.6219],
            ['name' => 'AEON Mall BSD', 'latitude' => -6.3025, 'longitude' => 106.6594],
            ['name' => 'ITC BSD', 'latitude' => -6.3025, 'longitude' => 106.6594],
            ['name' => 'The Breeze BSD', 'latitude' => -6.3025, 'longitude' => 106.6594],
            ['name' => 'Bintaro Plaza', 'latitude' => -6.2659, 'longitude' => 106.7344],

            // Tambahan lokasi Jakarta
            ['name' => 'Sarinah Thamrin', 'latitude' => -6.1944, 'longitude' => 106.8231],
            ['name' => 'FX Sudirman', 'latitude' => -6.2253, 'longitude' => 106.8031],
            ['name' => 'Pacific Place', 'latitude' => -6.2253, 'longitude' => 106.8031],
            ['name' => 'Kuningan City', 'latitude' => -6.2253, 'longitude' => 106.8281],
            ['name' => 'Lotte Shopping Avenue', 'latitude' => -6.2253, 'longitude' => 106.8281],
            ['name' => 'Setiabudi One', 'latitude' => -6.2153, 'longitude' => 106.8281],
            ['name' => 'Epicentrum Walk', 'latitude' => -6.2253, 'longitude' => 106.8281],
            ['name' => 'Kota Kasablanka', 'latitude' => -6.2441, 'longitude' => 106.8406],
            ['name' => 'Mal Ambasador', 'latitude' => -6.2253, 'longitude' => 106.8281],
            ['name' => 'ITC Kuningan', 'latitude' => -6.2253, 'longitude' => 106.8281],

            // Lokasi tambahan untuk mencapai 100
            ['name' => 'Pasar Minggu Plaza', 'latitude' => -6.2916, 'longitude' => 106.8406],
            ['name' => 'Kalibata City', 'latitude' => -6.2659, 'longitude' => 106.8531],
            ['name' => 'Tebet Barat Dalam', 'latitude' => -6.2441, 'longitude' => 106.8531],
            ['name' => 'Warung Buncit', 'latitude' => -6.2659, 'longitude' => 106.8281],
            ['name' => 'Radio Dalam', 'latitude' => -6.2441, 'longitude' => 106.7844],
            ['name' => 'Fatmawati', 'latitude' => -6.2659, 'longitude' => 106.7991],
            ['name' => 'Cipete Raya', 'latitude' => -6.2659, 'longitude' => 106.8031],
            ['name' => 'Lebak Bulus', 'latitude' => -6.2916, 'longitude' => 106.7844],
            ['name' => 'Pondok Labu', 'latitude' => -6.2916, 'longitude' => 106.7991],
            ['name' => 'Cilandak KKO', 'latitude' => -6.2916, 'longitude' => 106.8031],
            ['name' => 'Jagakarsa', 'latitude' => -6.3372, 'longitude' => 106.8219],
            ['name' => 'Lenteng Agung', 'latitude' => -6.3372, 'longitude' => 106.8344],
            ['name' => 'Tanjung Barat', 'latitude' => -6.3110, 'longitude' => 106.8344],
            ['name' => 'Pasar Rebo', 'latitude' => -6.3372, 'longitude' => 106.8594],
            ['name' => 'Cibinong', 'latitude' => -6.4816, 'longitude' => 106.8544],
            ['name' => 'Sentul City', 'latitude' => -6.5972, 'longitude' => 106.8719],
            ['name' => 'Cileungsi', 'latitude' => -6.3944, 'longitude' => 106.9594],
            ['name' => 'Gunung Putri', 'latitude' => -6.3688, 'longitude' => 106.9219],
            ['name' => 'Citeureup', 'latitude' => -6.4816, 'longitude' => 106.8844],
            ['name' => 'Jonggol', 'latitude' => -6.4816, 'longitude' => 107.0406],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}