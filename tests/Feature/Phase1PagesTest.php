<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use App\Mail\LeadSubmitted;
use Tests\TestCase;

class Phase1PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_pages_return_ok(): void
    {
        $paths = [
            '/',
            '/about',
            '/services',
            '/services/architecture-planning',
            '/services/complete-construction',
            '/services/interior-finishing',
            '/services/renovation-remodeling',
            '/projects',
            '/process',
            '/client-portal',
            '/contact',
            '/privacy',
            '/terms',
            '/sitemap',
            '/sitemap.xml',
            '/llms.txt',
            '/llms-full.txt',
            '/robots.txt',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_home_exposes_favicon_and_share_image(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('favicon.ico', false)
            ->assertSee('apple-touch-icon.png', false)
            ->assertSee('/images/og-default.jpg', false)
            ->assertSee('og:image:width" content="1200"', false)
            ->assertSee('og:image:height" content="630"', false)
            ->assertSee('twitter:image', false);

        $this->assertFileExists(public_path('favicon.ico'));
        $this->assertGreaterThan(500, filesize(public_path('favicon.ico')));
        $this->assertFileExists(public_path('images/og-default.jpg'));

        $size = getimagesize(public_path('images/og-default.jpg'));
        $this->assertSame(1200, $size[0]);
        $this->assertSame(630, $size[1]);
        $this->assertSame('image/jpeg', $size['mime']);
    }

    public function test_unknown_service_returns_404(): void
    {
        $this->get('/services/not-a-real-service')
            ->assertNotFound()
            ->assertSee('This page is not on the site');
    }

    public function test_contact_form_stores_lead_and_sends_mail(): void
    {
        Mail::fake();

        $response = $this->post('/contact', [
            'name' => 'Test Client',
            'phone' => '03001234567',
            'email' => 'test@example.com',
            'project_type' => 'custom',
            'location' => 'TopCity-1',
            'plot_size' => '1 Kanal',
            'service' => 'architecture-planning',
            'message' => 'I would like to discuss a custom home.',
            'preferred_contact' => 'whatsapp',
            'consent' => '1',
            'website' => '',
        ]);

        $response->assertRedirect(route('contact.show'));
        $this->assertDatabaseHas('leads', [
            'email' => 'test@example.com',
            'project_type' => 'custom',
            'status' => 'new',
        ]);
        Mail::assertSent(LeadSubmitted::class);
    }

    public function test_honeypot_does_not_store_lead(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Bot',
            'phone' => '03001234567',
            'email' => 'bot@example.com',
            'project_type' => 'other',
            'message' => 'spam',
            'preferred_contact' => 'email',
            'consent' => '1',
            'website' => 'http://spam.test',
        ])->assertRedirect(route('contact.show'));

        $this->assertDatabaseMissing('leads', ['email' => 'bot@example.com']);
        Mail::assertNothingSent();
    }
}
