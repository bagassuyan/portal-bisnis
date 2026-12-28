<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            SiteSettingSeeder::class,
            StartupSeeder::class,
            ProductSeeder::class,
            PostSeeder::class,
            AnnouncementSeeder::class,
        ]);
    }
}
