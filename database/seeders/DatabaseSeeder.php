<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            V3DemoSeeder::class,
            V3FullPhasesDemoSeeder::class,
            LandingCmsSeeder::class,
            SinalUsersSeeder::class,
        ]);
    }
}
