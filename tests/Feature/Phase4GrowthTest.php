<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use App\Models\Villa;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase4GrowthTest extends TestCase
{
    use RefreshDatabase;

    public function test_priority_case_studies_have_deepened_copy(): void
    {
        $this->seed(ProjectSeeder::class);

        $this->get('/projects/bahria-enclave-residence')
            ->assertOk()
            ->assertSee('What this project represents')
            ->assertSee('Bahria Enclave');

        $this->get('/projects/hadi-tower')
            ->assertOk()
            ->assertSee('commercial tower')
            ->assertSee('What this project represents');

        $this->get('/projects/eighteen-estate-residence')
            ->assertOk()
            ->assertSee('4 Kanal')
            ->assertSee('estate residence');
    }

    public function test_admin_can_upload_project_cover(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->seed(ProjectSeeder::class);
        $project = Project::query()->where('slug', 'bahria-enclave-residence')->firstOrFail();

        $this->actingAs($user)
            ->put(route('admin.projects.update', $project), [
                'title' => $project->title,
                'slug' => $project->slug,
                'type' => $project->type,
                'location' => $project->location,
                'size' => $project->size,
                'summary' => $project->summary,
                'body' => $project->body,
                'scope_tags_text' => collect($project->scope_tags)->implode(', '),
                'sort_order' => $project->sort_order,
                'is_published' => '1',
                'is_featured' => '1',
                'is_placeholder_media' => '1',
                'cover' => UploadedFile::fake()->image('enclave.jpg', 800, 600),
            ])
            ->assertRedirect(route('admin.projects.index'));

        $project->refresh();
        $this->assertNotNull($project->cover_path);
        $this->assertFalse($project->is_placeholder_media);
        Storage::disk('public')->assertExists($project->cover_path);
    }

    public function test_seeder_preserves_uploaded_cover(): void
    {
        Storage::fake('public');
        $this->seed(ProjectSeeder::class);
        $project = Project::query()->where('slug', 'hadi-tower')->firstOrFail();
        $project->update([
            'cover_path' => 'projects/hadi-tower/cover.jpg',
            'is_placeholder_media' => false,
        ]);

        $this->seed(ProjectSeeder::class);
        $project->refresh();

        $this->assertSame('projects/hadi-tower/cover.jpg', $project->cover_path);
        $this->assertFalse($project->is_placeholder_media);
        $this->assertStringContainsString('What this project represents', $project->body);
    }

    public function test_admin_can_manage_unpublished_villas(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.villas.store'), [
                'title' => 'Sample Designer Villa',
                'slug' => 'sample-designer-villa',
                'location' => 'Islamabad',
                'plot_size' => '1 Kanal',
                'beds' => 5,
                'baths' => 6,
                'status' => 'coming_soon',
                'price_note' => 'On request',
                'summary' => 'A sample villa held unpublished until inventory is ready.',
                'body' => 'Body copy',
                'sort_order' => 10,
                'is_published' => '0',
            ])
            ->assertRedirect(route('admin.villas.index'));

        $this->assertDatabaseHas('villas', [
            'slug' => 'sample-designer-villa',
            'is_published' => 0,
        ]);

        $this->get('/villas')->assertNotFound();
    }

    public function test_publishing_villa_enables_public_index(): void
    {
        Villa::query()->create([
            'title' => 'Live Villa',
            'slug' => 'live-villa',
            'location' => 'Islamabad',
            'plot_size' => '10 Marla',
            'status' => 'available',
            'summary' => 'Published test villa.',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        $this->get('/villas')
            ->assertOk()
            ->assertSee('Live Villa');

        $this->get('/villas/live-villa')
            ->assertOk()
            ->assertSee('Enquire about this villa');
    }

    public function test_portal_and_home_expose_conversion_hooks(): void
    {
        $this->get('/client-portal')
            ->assertOk()
            ->assertSee('portal_login_click', false)
            ->assertSee('portal-mock.svg');

        $this->get('/')
            ->assertOk()
            ->assertSee('data-ga-event="cta_contact"', false)
            ->assertSee('data-ga-event="whatsapp_click"', false);
    }
}
