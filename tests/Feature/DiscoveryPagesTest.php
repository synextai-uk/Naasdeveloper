<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiscoveryPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_llms_files_describe_the_company(): void
    {
        $this->get('/llms.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('# NAAS Developers (Pvt) Ltd')
            ->assertSee('llms-full.txt')
            ->assertSee('/services/architecture-planning');

        $this->get('/llms-full.txt')
            ->assertOk()
            ->assertSee('full reference')
            ->assertSee('Frequently asked questions')
            ->assertSee('Ali Hamza Gondal');
    }

    public function test_robots_txt_points_crawlers_away_from_admin(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap:')
            ->assertSee('llms.txt')
            ->assertSee('llms-full.txt')
            ->assertSee('GPTBot')
            ->assertSee('OAI-SearchBot')
            ->assertSee('PerplexityBot')
            ->assertSee('Google-Extended');
    }

    public function test_html_and_xml_sitemaps_are_available(): void
    {
        $this->get('/sitemap')
            ->assertOk()
            ->assertSee('Sitemap')
            ->assertSee('Construction cost Islamabad')
            ->assertSee('llms-full.txt');

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee('<loc>', false)
            ->assertSee('/sitemap', false)
            ->assertSee('/construction-cost-islamabad', false);
    }

    public function test_missing_page_uses_branded_404(): void
    {
        $this->get('/this-page-does-not-exist-naas')
            ->assertNotFound()
            ->assertSee('This page is not on the site')
            ->assertSee('Open sitemap')
            ->assertSee('noindex,follow', false);
    }

    public function test_home_exposes_discovery_and_schema_tags(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('theme-color', false)
            ->assertSee('/llms.txt', false)
            ->assertSee('HomeAndConstructionBusiness', false)
            ->assertSee('"@type":"WebSite"', false);
    }
}
