<?php

namespace Modules\MembershipGym\Database\Seeders;

use Modules\MembershipGym\Models\Member;
use Modules\MembershipGym\Models\MemberAttendance;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MemberAttendanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $members = Member::all();
        
        if ($members->isEmpty()) {
            $this->command->info('Tidak ada member yang ditemukan. Jalankan MemberSeeder terlebih dahulu.');
            return;
        }

        $startDate = Carbon::create(2025, 8, 1);
        $endDate = Carbon::create(2025, 10, 10);

        $this->command->info("Membuat attendance records untuk periode {$startDate->format('d M Y')} - {$endDate->format('d M Y')}");

        $members->each(function ($member) use ($startDate, $endDate) {
            MemberAttendance::where('member_id', $member->id)
                ->whereBetween('attended_at', [$startDate, $endDate])
                ->delete();

            $baseAttendance = match($member->package) {
                'silver' => rand(5, 15),
                'gold' => rand(15, 25),
                'platinum' => rand(25, 40),
                default => rand(5, 15),
            };
            
            $attendanceCount = min($baseAttendance, $member->total_meetings);
            
            $this->command->info("Membuat {$attendanceCount} attendance records untuk member: {$member->name} (Package: {$member->package}, Max: {$member->total_meetings})");
            
            $attendanceDates = [];
            for ($i = 0; $i < $attendanceCount; $i++) {
                do {
                    $randomDate = Carbon::createFromTimestamp(
                        rand($startDate->timestamp, $endDate->timestamp)
                    );
                    $dateKey = $randomDate->format('Y-m-d');
                } while (in_array($dateKey, $attendanceDates));
                
                $attendanceDates[] = $dateKey;
                
                MemberAttendance::create([
                    'member_id' => $member->id,
                    'attended_at' => $randomDate->setTime(
                        rand(7, 21),
                        rand(0, 59),
                        rand(0, 59)
                    ),
                ]);
            }
        });

        $totalAttendances = MemberAttendance::whereBetween('attended_at', [$startDate, $endDate])->count();
        $this->command->info("Selesai! Total {$totalAttendances} attendance records telah dibuat.");
    }
}