<?php

namespace Modules\BookingFutsal\Database\Seeders;

use Modules\BookingFutsal\Models\Booking;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daftar nama tim/organisasi untuk booking futsal
        $teamNames = [
            'Tim Arsenal Jakarta',
            'Tim Barcelona FC', 
            'Tim Real Madrid',
            'Tim Chelsea FC',
            'Tim Manchester United',
            'Tim Liverpool FC',
            'Tim Manchester City',
            'Tim Tottenham Hotspur',
            'Tim AC Milan',
            'Tim Inter Milan',
            'Tim Juventus',
            'Tim Bayern Munich',
            'Tim Borussia Dortmund',
            'Tim Paris Saint-Germain',
            'Tim Atletico Madrid',
            'Tim Valencia CF',
            'Tim Sevilla FC',
            'Tim AS Roma',
            'Tim Napoli',
            'Tim Lazio',
            'Tim Atalanta',
            'Tim RB Leipzig',
            'Tim Bayer Leverkusen',
            'Tim Olympique Lyon',
            'Tim Marseille',
            'Tim Ajax Amsterdam',
            'Tim PSV Eindhoven',
            'Tim Benfica',
            'Tim Porto FC',
            'Tim Sporting CP',
            'Tim Celtic FC',
            'Tim Rangers FC',
            'Tim Galatasaray',
            'Tim Fenerbahce',
            'Tim Besiktas',
            'Tim Shakhtar Donetsk',
            'Tim Dynamo Kyiv',
            'Tim Red Star Belgrade',
            'Tim Partizan Belgrade',
            'Tim CSKA Moscow',
            'Tim Spartak Moscow',
            'Tim Zenit St. Petersburg',
            'Tim Club Brugge',
            'Tim Anderlecht',
            'Tim Standard Liege',
            'Tim FC Copenhagen',
            'Tim Malmo FF',
            'Tim IFK Goteborg',
            'Tim Rosenborg BK',
            'Tim Molde FK'
        ];

        // Lapangan futsal yang tersedia
        $futsalCourts = ['Lap A', 'Lap B', 'Lap C', 'Lap D'];

        // Slot waktu yang tersedia (dalam jam) - harga flat 200.000 per jam
        $timeSlots = [
            ['start' => 6, 'duration' => 1],   // 06:00 - 07:00
            ['start' => 7, 'duration' => 1],   // 07:00 - 08:00
            ['start' => 8, 'duration' => 1],   // 08:00 - 09:00
            ['start' => 9, 'duration' => 1],   // 09:00 - 10:00
            ['start' => 10, 'duration' => 1],  // 10:00 - 11:00
            ['start' => 11, 'duration' => 1],  // 11:00 - 12:00
            ['start' => 13, 'duration' => 1],  // 13:00 - 14:00
            ['start' => 14, 'duration' => 1],  // 14:00 - 15:00
            ['start' => 15, 'duration' => 1],  // 15:00 - 16:00
            ['start' => 16, 'duration' => 1],  // 16:00 - 17:00
            ['start' => 17, 'duration' => 1],  // 17:00 - 18:00
            ['start' => 18, 'duration' => 1],  // 18:00 - 19:00
            ['start' => 19, 'duration' => 1],  // 19:00 - 20:00
            ['start' => 20, 'duration' => 1],  // 20:00 - 21:00
            ['start' => 21, 'duration' => 1],  // 21:00 - 22:00
            // Durasi 2 jam
            ['start' => 6, 'duration' => 2],   // 06:00 - 08:00
            ['start' => 8, 'duration' => 2],   // 08:00 - 10:00
            ['start' => 10, 'duration' => 2],  // 10:00 - 12:00
            ['start' => 13, 'duration' => 2],  // 13:00 - 15:00
            ['start' => 15, 'duration' => 2],  // 15:00 - 17:00
            ['start' => 17, 'duration' => 2],  // 17:00 - 19:00
            ['start' => 19, 'duration' => 2],  // 19:00 - 21:00
            ['start' => 20, 'duration' => 2],  // 20:00 - 22:00
            // Durasi 3 jam
            ['start' => 6, 'duration' => 3],   // 06:00 - 09:00
            ['start' => 9, 'duration' => 3],   // 09:00 - 12:00
            ['start' => 13, 'duration' => 3],  // 13:00 - 16:00
            ['start' => 16, 'duration' => 3],  // 16:00 - 19:00
            ['start' => 19, 'duration' => 3],  // 19:00 - 22:00
            // Durasi 4 jam
            ['start' => 6, 'duration' => 4],   // 06:00 - 10:00
            ['start' => 10, 'duration' => 4],  // 10:00 - 14:00
            ['start' => 14, 'duration' => 4],  // 14:00 - 18:00
            ['start' => 18, 'duration' => 4],  // 18:00 - 22:00
            // Durasi 5 jam
            ['start' => 6, 'duration' => 5],   // 06:00 - 11:00
            ['start' => 11, 'duration' => 5],  // 11:00 - 16:00
            ['start' => 13, 'duration' => 5],  // 13:00 - 18:00
            ['start' => 17, 'duration' => 5],  // 17:00 - 22:00
        ];

        // Harga flat per jam
        $pricePerHour = 200000;

        // Daftar nomor telepon contoh
        $phoneNumbers = [
            '081234567890',
            '081234567890',
            '081234567890',
            '081234567890',
            '081234567890',
            '081234567890',
            '081234567890',
            '081234567890',
            '081234567890',
            '081234567890',
            '081234567890',
            '081234567890'
        ];

        // Daftar catatan contoh
        $notes = [
            'Booking untuk turnamen internal',
            'Latihan rutin mingguan',
            'Pertandingan persahabatan',
            'Training intensif',
            'Persiapan kompetisi',
            'Latihan teknik dasar',
            'Scrimmage match',
            'Kondisi fisik training',
            null, // Beberapa booking tanpa notes
            null,
        ];

        // Generate tanggal untuk 3 bulan ke depan
        $dates = [];
        $currentDate = Carbon::now();
        
        // 3 bulan ke depan
        for ($month = 0; $month < 3; $month++) {
            $monthDate = $currentDate->copy()->addMonths($month);
            $daysInMonth = $monthDate->daysInMonth;
            
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $dates[] = Carbon::create($monthDate->year, $monthDate->month, $day);
            }
        }

        // Shuffle array untuk randomisasi
        shuffle($dates);
        shuffle($teamNames);

        // Buat booking untuk setiap lapangan dengan berbagai slot waktu
        $bookingCount = 0;
        $maxBookingsPerDay = 8; // Maksimal 8 booking per hari (2 slot per lapangan)

        foreach ($dates as $date) {
            if ($bookingCount >= 200) { // Batasi total booking
                break;
            }

            // Skip weekend dengan probabilitas 30% (simulasi hari libur)
            if ($date->isWeekend() && rand(1, 100) <= 30) {
                continue;
            }

            $dailyBookings = 0;
            $usedSlots = []; // Track slot yang sudah digunakan per lapangan

            // Random jumlah booking per hari (1-4 booking)
            $bookingsToday = rand(1, min(4, $maxBookingsPerDay));

            for ($i = 0; $i < $bookingsToday; $i++) {
                if ($bookingCount >= 200 || $dailyBookings >= $maxBookingsPerDay) {
                    break;
                }

                // Pilih lapangan secara random
                $court = $futsalCourts[array_rand($futsalCourts)];
                
                // Pilih slot waktu secara random
                $timeSlot = $timeSlots[array_rand($timeSlots)];
                
                // Hitung jam selesai dan total harga
                $endHour = $timeSlot['start'] + $timeSlot['duration'];
                $totalPrice = $pricePerHour * $timeSlot['duration'];
                
                // Cek apakah kombinasi lapangan + slot sudah digunakan
                $slotKey = $court . '_' . $timeSlot['start'] . '_' . $endHour;
                if (in_array($slotKey, $usedSlots)) {
                    continue; // Skip jika slot sudah digunakan
                }

                // Pilih nama tim secara random
                $teamName = $teamNames[array_rand($teamNames)];
                
                // Pilih nomor telepon dan notes secara random
                $phone = $phoneNumbers[array_rand($phoneNumbers)];
                $note = $notes[array_rand($notes)];

                // Buat booking
                Booking::create([
                    'name' => $teamName,
                    'futsal_court' => $court,
                    'start_at' => $date->copy()->setHour($timeSlot['start'])->setMinute(0)->setSecond(0),
                    'end_at' => $date->copy()->setHour($endHour)->setMinute(0)->setSecond(0),
                    'price' => $totalPrice, // Total harga berdasarkan durasi
                    'phone' => $phone,
                    'notes' => $note,
                ]);

                // Tandai slot sebagai sudah digunakan
                $usedSlots[] = $slotKey;
                $dailyBookings++;
                $bookingCount++;
            }
        }

        $this->command->info("Berhasil membuat {$bookingCount} booking futsal untuk 4 lapangan (Lap A, B, C, D)");
        $this->command->info("Booking tersebar dalam 3 bulan ke depan dengan berbagai slot waktu dan harga");
    }
}