<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase2PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_projects_are_listed_and_filterable(): void
    {
        $this->seed(ProjectSeeder::class);

        $this->get('/projects')->assertOk()->assertSee('Bahria Enclave Residence')->assertSee('Hadi Tower');
        $this->get('/projects?type=residential')->assertOk()->assertSee('Bahria Enclave Residence')->assertDontSee('Hadi Tower');
        $this->get('/projects?type=commercial')->assertOk()->assertSee('Hadi Tower')->assertDontSee('Bahria Enclave Residence');
        $this->assertSame(12, Project::query()->published()->count());
    }

    public function test_project_case_study_page(): void
    {
        $this->seed(ProjectSeeder::class);

        $this->get('/projects/bahria-enclave-residence')
            ->assertOk()
            ->assertSee('Bahria Enclave Residence')
            ->assertSee('2 Kanal');
    }

    public function test_home_uses_featured_projects_from_database(): void
    {
        $this->seed(ProjectSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('Bahria Enclave Residence')
            ->assertSee('See all projects');
    }

    public function test_sitemap_includes_projects(): void
    {
        $this->seed(ProjectSeeder::class);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('projects/hadi-tower')
            ->assertSee('projects/bahria-enclave-residence');
    }

    public function test_admin_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_manage_projects_when_authenticated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/projects')
            ->assertOk();

        $this->actingAs($user)
            ->post('/admin/projects', [
                'title' => 'Test Residence',
                'slug' => 'test-residence',
                'type' => 'residential',
                'location' => 'Islamabad',
                'size' => '1 Kanal',
                'summary' => 'A test project summary.',
                'body' => 'Body',
                'scope_tags_text' => 'residential, test',
                'sort_order' => 1,
                'is_published' => '1',
                'is_featured' => '1',
                'is_placeholder_media' => '1',
            ])
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('projects', ['slug' => 'test-residence', 'is_featured' => 1]);
    }

    public function test_villas_index_is_hidden_when_empty(): void
    {
        $this->get('/villas')->assertNotFound();
    }
}
