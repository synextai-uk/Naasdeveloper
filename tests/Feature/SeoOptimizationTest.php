<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Support\SeoAuditEngine;
use App\Support\SeoAuditProfile;
use Database\Seeders\CmsContentSeeder;
use Database\Seeders\PostSeeder;
use Database\Seeders\ProjectSeeder;
use Database\Seeders\SeoOptimizeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoOptimizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_optimizer_raises_every_public_record_to_100(): void
    {
        $this->seed(ProjectSeeder::class);
        $this->seed(PostSeeder::class);
        $this->seed(CmsContentSeeder::class);
        $this->seed(SeoOptimizeSeeder::class);

        $engine = app(SeoAuditEngine::class);
        $records = [
            ...Page::query()->with(['seo', 'faqs'])->get(),
            ...Project::query()->with(['seo', 'faqs', 'images'])->get(),
            ...Service::query()->with(['seo', 'faqs'])->get(),
            ...Post::query()->with(['seo', 'faqs'])->get(),
        ];

        $this->assertNotEmpty($records);

        foreach ($records as $record) {
            $payload = $engine->payloadFromModel($record, SeoAuditProfile::extra($record));
            $result = $engine->audit($payload, $record);
            $failed = collect($result['checks'])->reject(fn ($check) => $check['passed'])->pluck('id')->implode(',');

            $this->assertSame(100, $result['score'], ($record->title ?? $record->key).' scored '.$result['score'].' failing '.$failed);
            $this->assertSame(100, $record->seoAudit()->first()?->score);
        }
    }

    public function test_public_home_and_service_use_optimized_seo(): void
    {
        $this->seed(ProjectSeeder::class);
        $this->seed(CmsContentSeeder::class);
        $this->seed(SeoOptimizeSeeder::class);

        $home = Page::query()->where('key', 'home')->firstOrFail();

        $this->get('/')
            ->assertOk()
            ->assertSee($home->seoValue('seo_title'), false)
            ->assertSee('Luxury Construction in Islamabad', false);

        $this->get('/services/architecture-planning')
            ->assertOk()
            ->assertSee('Architecture &amp; Planning', false);
    }
}
