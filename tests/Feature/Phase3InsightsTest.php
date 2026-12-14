<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\PostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase3InsightsTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_insights_are_listed_and_filterable(): void
    {
        $this->seed(PostSeeder::class);

        $this->get('/insights')
            ->assertOk()
            ->assertSee('Five questions to ask before you approve a construction quotation')
            ->assertSee('How a client portal supports transparent builds');

        $this->get('/insights?category=Planning')
            ->assertOk()
            ->assertSee('Kitchen planning around how you actually cook')
            ->assertDontSee('How a client portal supports transparent builds');

        $this->assertSame(7, Post::query()->published()->count());
    }

    public function test_insight_article_page_includes_schema_and_internal_links(): void
    {
        $this->seed(PostSeeder::class);

        $this->get('/insights/five-questions-before-approving-a-construction-quotation')
            ->assertOk()
            ->assertSee('Five questions to ask before you approve a construction quotation')
            ->assertSee('"@type":"Article"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('Complete Construction');
    }

    public function test_home_shows_insight_teasers(): void
    {
        $this->seed(PostSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Planning with clarity')
            ->assertSee('All insights');
    }

    public function test_sitemap_includes_insights(): void
    {
        $this->seed(PostSeeder::class);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('insights')
            ->assertSee('insights/how-a-client-portal-supports-transparent-builds');
    }

    public function test_admin_can_manage_posts_when_authenticated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/posts')
            ->assertOk();

        $this->actingAs($user)
            ->post('/admin/posts', [
                'title' => 'Site supervision checklist',
                'slug' => 'site-supervision-checklist',
                'category' => 'Process',
                'excerpt' => 'A short checklist for reviewing progress on site.',
                'body' => "First paragraph.\n\nSecond paragraph.",
                'related_service_slug' => 'complete-construction',
                'sort_order' => 99,
                'is_published' => '1',
                'published_at' => now()->toDateTimeString(),
            ])
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'slug' => 'site-supervision-checklist',
            'is_published' => 1,
        ]);

        $this->get('/insights/site-supervision-checklist')
            ->assertOk()
            ->assertSee('Site supervision checklist');
    }

    public function test_service_page_includes_faq_schema(): void
    {
        $this->get('/services/complete-construction')
            ->assertOk()
            ->assertSee('"@type":"FAQPage"', false);
    }
}
