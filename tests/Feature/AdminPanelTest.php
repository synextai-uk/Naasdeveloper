<?php

namespace Tests\Feature;

use App\Mail\AdminNotice;
use App\Models\Lead;
use App\Models\Page;
use App\Models\Service;
use App\Models\TourRequest;
use App\Models\User;
use App\Notifications\AdminResetPassword;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CmsContentSeeder;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_has_remember_and_password_toggle(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Remember me')
            ->assertSee('Forgot password?')
            ->assertSee('data-password-toggle', false);
    }

    public function test_admin_seeder_sets_requested_login(): void
    {
        User::factory()->create([
            'username' => 'admin',
            'email' => 'admin@naasdeveloperspk.com',
            'password' => 'ChangeMeNow!2026',
        ]);

        $this->seed(AdminUserSeeder::class);

        $this->post('/admin/login', [
            'login' => 'admin@gmail.com',
            'password' => 'Admin@123',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_can_login_with_username(): void
    {
        $user = User::factory()->create([
            'username' => 'siteadmin',
            'email' => 'admin@example.com',
            'password' => 'Password123',
        ]);

        $this->post('/admin/login', [
            'login' => 'siteadmin',
            'password' => 'Password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_forgot_password_sends_reset_notification(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'admin@example.com']);

        $this->post('/admin/forgot-password', ['email' => 'admin@example.com'])
            ->assertSessionHas('success');

        Notification::assertSentTo($user, AdminResetPassword::class);
    }

    public function test_password_can_be_reset(): void
    {
        Mail::fake();
        $user = User::factory()->create(['email' => 'admin@example.com']);
        $token = Password::createToken($user);

        $this->post('/admin/reset-password', [
            'token' => $token,
            'email' => 'admin@example.com',
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ])->assertRedirect(route('admin.login'));

        $this->post('/admin/login', [
            'login' => 'admin@example.com',
            'password' => 'NewPassword123',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_seeded_cms_keeps_public_pages_working(): void
    {
        $this->seed(ProjectSeeder::class);
        $this->seed(CmsContentSeeder::class);

        foreach ([
            '/',
            '/about',
            '/services',
            '/services/architecture-planning',
            '/projects',
            '/process',
            '/faqs',
            '/contact',
            '/schedule-a-tour',
            '/locations',
            '/locations/top-city-1',
            '/guides',
            '/guides/turnkey-home-construction-islamabad',
            '/construction-cost-islamabad',
            '/construction-cost-islamabad/5-marla',
            '/compare',
            '/checklists',
            '/glossary',
            '/quality-standards',
            '/payment-milestones',
            '/testimonials',
            '/resources',
        ] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get('/about')->assertSee('Islamabad construction');
        $this->get('/locations/top-city-1')->assertSee('Top City-1')->assertSee('The NAAS office is in Kunwar Block');
        $this->assertTrue(Service::query()->where('slug', 'complete-construction')->exists());
        $this->assertTrue(Page::query()->where('key', 'home')->exists());
    }

    public function test_admin_can_create_service_with_faqs_and_seo(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/admin/services', [
                'title' => 'Landscape Coordination',
                'slug' => 'landscape-coordination',
                'excerpt' => 'External works planned with the house.',
                'who' => 'Owners finishing a new build.',
                'inclusions_text' => "Boundary\nLandscape",
                'is_published' => '1',
                'focus_keyword' => 'landscape coordination',
                'seo_title' => 'Landscape Coordination Islamabad | NAAS Developers',
                'seo_description' => 'Landscape and external works coordination for Islamabad homes by NAAS Developers, planned with the house scope.',
                'h1' => 'Landscape Coordination',
                'faqs' => [
                    ['question' => 'Do you plan boundary walls?', 'answer' => 'Yes, when external works are in scope.'],
                ],
            ])
            ->assertRedirect();

        $this->get('/services/landscape-coordination')
            ->assertOk()
            ->assertSee('Landscape Coordination')
            ->assertSee('Do you plan boundary walls?');
    }

    public function test_contact_and_tour_go_to_separate_inboxes(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Contact Client',
            'phone' => '03001234567',
            'email' => 'contact@example.com',
            'project_type' => 'custom',
            'message' => 'Please call me about a house.',
            'preferred_contact' => 'whatsapp',
            'consent' => '1',
        ])->assertRedirect(route('contact.show'));

        $this->post('/contact', [
            'name' => 'Tour Client',
            'phone' => '03007654321',
            'email' => 'tour@example.com',
            'project_type' => 'custom',
            'message' => 'I want a site visit.',
            'preferred_contact' => 'call',
            'consent' => '1',
            'from_tour' => '1',
            'tour_intent' => 'plot_visit',
            'preferred_slot' => 'Saturday 3 PM',
            'attendees' => '2',
        ])->assertRedirect(route('tour'));

        $this->assertDatabaseHas('leads', ['email' => 'contact@example.com']);
        $this->assertDatabaseMissing('leads', ['email' => 'tour@example.com']);
        $this->assertDatabaseHas('tour_requests', [
            'email' => 'tour@example.com',
            'tour_intent' => 'plot_visit',
            'preferred_slot' => 'Saturday 3 PM',
        ]);
        $this->assertSame(1, Lead::query()->count());
        $this->assertSame(1, TourRequest::query()->count());
    }

    public function test_settings_update_changes_public_phone(): void
    {
        $user = User::factory()->create();
        $this->seed(CmsContentSeeder::class);

        $this->actingAs($user)
            ->put('/admin/settings', [
                'site_name' => 'NAAS Developers',
                'legal_name' => 'NAAS Developers (Pvt) Ltd',
                'whatsapp_e164' => '923452207866',
                'phone_display' => '+92 300 0000000',
                'public_email' => 'info@naasdeveloperspk.com',
                'lead_notification_email' => 'info@naasdeveloperspk.com',
                'address' => 'Office No. 12, 6th Floor, Airport Business Centre, Kunwar Block, Top City-1, Islamabad, Pakistan',
            ])
            ->assertRedirect();

        $this->get('/contact')->assertOk()->assertSee('+92 300 0000000');
    }

    public function test_admin_shell_has_view_site_and_user_menu(): void
    {
        $user = User::factory()->create([
            'name' => 'NAAS Admin',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
        ]);

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertSee('View site')
            ->assertSee('Settings')
            ->assertSee('Logout')
            ->assertSee('data-user-toggle', false)
            ->assertSee('admin-sidebar', false);
    }

    public function test_admin_can_update_username(): void
    {
        $user = User::factory()->create(['username' => 'oldname']);

        $this->actingAs($user)
            ->put('/admin/account/profile', [
                'name' => 'NAAS Admin',
                'username' => 'newadmin',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $user->id, 'username' => 'newadmin']);
    }
}
