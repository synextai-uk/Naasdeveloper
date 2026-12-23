<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            ProjectSeeder::class,
            PostSeeder::class,
            CmsContentSeeder::class,
            SeoOptimizeSeeder::class,
        ]);
    }
}
