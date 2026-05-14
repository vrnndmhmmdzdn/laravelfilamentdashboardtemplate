<?php

namespace Modules\CariKos\Database\Seeders;

use Modules\CariKos\Models\Kosan;   
use Illuminate\Database\Seeder;

class KosanSeeder extends Seeder
{
    public function run(): void
    {
        Kosan::factory(50)->create();
    }
}