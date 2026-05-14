<?php

namespace Modules\MembershipGym\Database\Factories;

use Modules\MembershipGym\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Member>
 */
class MemberFactory extends Factory
{
    protected $model = Member::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Pilih paket secara random
        $packages = [
            Member::PACKAGE_SILVER,
            Member::PACKAGE_GOLD,
            Member::PACKAGE_PLATINUM,
        ];
        
        $selectedPackage = $this->faker->randomElement($packages);
        $packageConfig = Member::getPackageConfig()[$selectedPackage];
        
        return [
            'name' => $this->faker->name(),
            'uuid' => Str::uuid(),
            'package' => $selectedPackage,
            'total_meetings' => $packageConfig['meetings'],
            'price' => $packageConfig['price'],
        ];
    }
}