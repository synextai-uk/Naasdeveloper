<?php

namespace App\Console\Commands;

use App\Support\SeoOptimizer;
use Illuminate\Console\Command;

class OptimizeSeoCommand extends Command
{
    protected $signature = 'seo:optimize';

    protected $description = 'Apply SEO audit recommendations so public CMS records score 100';

    public function handle(SeoOptimizer $optimizer): int
    {
        $count = $optimizer->run();
        $this->info('Optimized '.$count.' SEO records.');

        return self::SUCCESS;
    }
}
