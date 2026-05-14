<?php

namespace Modules\MembershipGym\Database\Factories;

use Modules\MembershipGym\Models\MemberAttendance;
use Modules\MembershipGym\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MemberAttendance>
 */
class MemberAttendanceFactory extends Factory
{
    protected $model = MemberAttendance::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Periode Agustus - 10 Oktober 2025
        $startDate = Carbon::create(2025, 8, 1);
        $endDate = Carbon::create(2025, 10, 10);
        
        return [
            'member_id' => Member::factory(),
            'attended_at' => $this->faker->dateTimeBetween($startDate, $endDate),
        ];
    }

    /**
     * State untuk member tertentu dengan validasi total meetings
     */
    public function forMember($member)
    {
        return $this->state(function (array $attributes) use ($member) {
            // Hitung jumlah attendance yang sudah ada untuk member ini
            $existingAttendanceCount = \App\Models\MemberAttendance::where('member_id', $member->id)->count();
            
            // Jika sudah mencapai batas, jangan buat attendance baru
            if ($existingAttendanceCount >= $member->total_meetings) {
                throw new \Exception("Member {$member->name} telah mencapai batas maksimal kehadiran ({$member->total_meetings} pertemuan)");
            }
            
            return [
                'member_id' => $member->id,
            ];
        });
    }

    /**
     * State untuk tanggal tertentu
     */
    public function onDate($date)
    {
        return $this->state(function (array $attributes) use ($date) {
            return [
                'attended_at' => Carbon::parse($date)->setTime(
                    $this->faker->numberBetween(8, 17), // Jam 8-17
                    $this->faker->numberBetween(0, 59), // Menit random
                    $this->faker->numberBetween(0, 59)  // Detik random
                ),
            ];
        });
    }
}