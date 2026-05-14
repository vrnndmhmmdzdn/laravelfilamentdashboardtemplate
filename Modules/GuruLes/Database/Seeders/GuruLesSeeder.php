<?php

namespace Modules\GuruLes\Database\Seeders;

use Modules\GuruLes\Models\GuruLes; 
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GuruLesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GuruLes::factory(50)->create();
        
        // Tambahkan beberapa data manual untuk testing
        GuruLes::create([
            'name' => 'Budi Santoso',
            'whatsapp' => '081234567890',
            'subject' => 'Matematika',
            'latitude' => -6.2088,
            'longitude' => 106.8456,
        ]);
        
        GuruLes::create([
            'name' => 'Sari Dewi',
            'whatsapp' => '081987654321',
            'subject' => 'Bahasa Inggris',
            'latitude' => -6.1751,
            'longitude' => 106.8650,
        ]);
        
        GuruLes::create([
            'name' => 'Ahmad Rahman',
            'whatsapp' => '081122334455',
            'subject' => 'Fisika',
            'latitude' => -6.2297,
            'longitude' => 106.6890,
        ]);
    }
}