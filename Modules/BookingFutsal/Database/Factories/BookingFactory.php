<?php

namespace Modules\BookingFutsal\Database\Factories;

use Modules\BookingFutsal\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        // Durasi random antara 1-5 jam (tidak ada pecahan)
        $duration = $this->faker->numberBetween(1, 5);
        
        // Harga flat 200.000 per jam
        $pricePerHour = 200000;
        $totalPrice = $pricePerHour * $duration;
        
        // Jam operasional 06:00 - 22:00
        $startHour = $this->faker->numberBetween(6, 22 - $duration); // Pastikan tidak melebihi jam 22:00
        $startTime = $this->faker->dateTimeBetween('now', '+30 days');
        $startTime = Carbon::parse($startTime)->setHour($startHour)->setMinute(0)->setSecond(0);
        $endTime = $startTime->copy()->addHours($duration);
        
        $courts = ['Lap A', 'Lap B', 'Lap C', 'Lap D'];

        return [
            'name' => $this->faker->name(),
            'futsal_court' => $this->faker->randomElement($courts),
            'start_at' => $startTime,
            'end_at' => $endTime,
            'price' => $totalPrice, // Total harga berdasarkan durasi
            'notes' => $this->faker->optional()->sentence(),
            'phone' => $this->faker->optional()->phoneNumber(),
        ];
    }

    /**
     * State untuk lapangan tertentu
     */
    public function court($court)
    {
        return $this->state(function (array $attributes) use ($court) {
            return [
                'futsal_court' => $court,
            ];
        });
    }

    /**
     * State untuk booking hari ini
     */
    public function today()
    {
        return $this->state(function (array $attributes) {
            // Durasi random antara 1-5 jam
            $duration = $this->faker->numberBetween(1, 5);
            
            // Jam operasional 06:00 - 22:00
            $startHour = $this->faker->numberBetween(6, 22 - $duration);
            $startTime = $this->faker->dateTimeBetween('today', 'today');
            $startTime = Carbon::parse($startTime)->setHour($startHour)->setMinute(0)->setSecond(0);
            $endTime = $startTime->copy()->addHours($duration);
            
            // Harga flat 200.000 per jam
            $pricePerHour = 200000;
            $totalPrice = $pricePerHour * $duration;
            
            return [
                'start_at' => $startTime,
                'end_at' => $endTime,
                'price' => $totalPrice,
            ];
        });
    }
}