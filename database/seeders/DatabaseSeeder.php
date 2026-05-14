<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\BookingFutsal\Database\Seeders\BookingSeeder;
use Modules\Maps\Database\Seeders\LocationSeeder;
use Modules\Blog\Database\Seeders\PostSeeder;
use Modules\CariKos\Database\Seeders\KosanSeeder;
use Modules\GuruLes\Database\Seeders\GuruLesSeeder;
use Modules\Tutorial\Database\Seeders\TutorialSeeder;
use Modules\MembershipGym\Database\Seeders\MemberSeeder;
use Modules\MembershipGym\Database\Seeders\MemberAttendanceSeeder;
use Modules\Restaurant\Database\Seeders\RestaurantCategorySeeder;
use Modules\Restaurant\Database\Seeders\RestaurantMenuItemSeeder;
use Modules\Restaurant\Database\Seeders\RestaurantTableSeeder;
use Modules\Pos\Database\Seeders\ProductSeeder;
use Modules\Pos\Database\Seeders\PosSeeder;
use Modules\TryoutOnline\Database\Seeders\TryoutSeeder;
use Modules\DynamicForm\Database\Seeders\FormSeeder;
use Modules\Invitation\Database\Seeders\InvitationSeeder;
use Modules\Donation\Database\Seeders\DonationSeeder;
use Modules\Forum\Database\Seeders\ForumSeeder;
use Modules\AuditLog\Database\Seeders\AuditLogSeeder;
use Modules\MediaAsset\Database\Seeders\MediaAssetSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $this->call([
            BookingSeeder::class,
            LocationSeeder::class,
            PostSeeder::class,
            KosanSeeder::class,
            GuruLesSeeder::class,
            TutorialSeeder::class,
            MemberSeeder::class,
            MemberAttendanceSeeder::class,
            RestaurantCategorySeeder::class,
            RestaurantMenuItemSeeder::class,
            RestaurantTableSeeder::class,
            ProductSeeder::class,
            PosSeeder::class,
            TryoutSeeder::class,
            FormSeeder::class,
            InvitationSeeder::class,
            DonationSeeder::class,
            AuditLogSeeder::class,
            ForumSeeder::class,
            MediaAssetSeeder::class,
        ]);
    }
}
