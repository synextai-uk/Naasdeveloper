<?php

namespace Database\Seeders;

use App\Support\SeoOptimizer;
use Illuminate\Database\Seeder;

class SeoOptimizeSeeder extends Seeder
{
    public function run(): void
    {
        app(SeoOptimizer::class)->run();
    }
}
