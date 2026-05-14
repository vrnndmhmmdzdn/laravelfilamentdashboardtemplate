<?php

namespace Modules\MembershipGym\Database\Seeders;

use Modules\MembershipGym\Models\Member;
use Modules\MembershipGym\Models\MemberAttendance;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $silverCount = 30;
        $goldCount = 15;
        $platinumCount = 5;

        $silverMembers = Member::factory($silverCount)->create([
            'package' => Member::PACKAGE_SILVER,
            'total_meetings' => 20,
            'price' => 500000,
        ]);

        $goldMembers = Member::factory($goldCount)->create([
            'package' => Member::PACKAGE_GOLD,
            'total_meetings' => 50,
            'price' => 1000000,
        ]);

        $platinumMembers = Member::factory($platinumCount)->create([
            'package' => Member::PACKAGE_PLATINUM,
            'total_meetings' => 150,
            'price' => 1500000,
        ]);

        $allMembers = $silverMembers->concat($goldMembers)->concat($platinumMembers);

        $startDate = Carbon::create(2025, 8, 1);
        $endDate = Carbon::create(2025, 10, 10);

        foreach ($allMembers as $member) {
            $baseAttendance = match($member->package) {
                Member::PACKAGE_SILVER => rand(5, 15),
                Member::PACKAGE_GOLD => rand(15, 35),
                Member::PACKAGE_PLATINUM => rand(30, 60),
            };
            
            $maxAttendance = min($baseAttendance, $member->total_meetings);
            
            $attendanceDates = [];
            for ($i = 0; $i < $maxAttendance; $i++) {
                do {
                    $randomDate = Carbon::create(
                        2025,
                        rand(8, 10),
                        rand(1, 31)
                    );
                    
                    if ($randomDate->month == 10 && $randomDate->day > 10) {
                        $randomDate->day = rand(1, 10);
                    }
                    
                    if ($randomDate->month == 9 && $randomDate->day > 30) {
                        $randomDate->day = rand(1, 30);
                    }
                    
                } while (in_array($randomDate->format('Y-m-d'), $attendanceDates));
                
                $attendanceDates[] = $randomDate->format('Y-m-d');
                
                MemberAttendance::create([
                    'member_id' => $member->id,
                    'attended_at' => $randomDate->setTime(
                        rand(8, 17),
                        rand(0, 59),
                        rand(0, 59)
                    ),
                ]);
            }
        }

        $this->command->info('Created 50 members with package system:');
        $this->command->info("- Silver (Rp 500.000, 20x): {$silverCount} members");
        $this->command->info("- Gold (Rp 1.000.000, 50x): {$goldCount} members");
        $this->command->info("- Platinum (Rp 1.500.000, 150x): {$platinumCount} members");
        $this->command->info('With attendance records from August to October 10, 2025');
    }
}