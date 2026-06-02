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
            AdminUserSeeder::class,
            SiteSettingSeeder::class,
            CategorySeeder::class,
            LeaderSeeder::class,
            DepartmentSeeder::class,
            ServiceSeeder::class,
            HotlineSeeder::class,
            BannerSeeder::class,
            PostSeeder::class,
            AlertPostSeeder::class,
            LatestPostSeeder::class,
            DocumentSeeder::class,
            LatestDocumentSeeder::class,
        ]);
    }
}
