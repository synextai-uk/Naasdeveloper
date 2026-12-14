<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Casablanca Murree',
                'slug' => 'casablanca-murree',
                'type' => 'commercial',
                'location' => 'Musyari, Murree Expressway',
                'size' => null,
                'summary' => 'Commercial development along Musyari, Murree Expressway — featured in NAAS selected commercial works.',
                'scope_tags' => ['commercial', 'development'],
                'is_featured' => false,
                'sort_order' => 10,
            ],
            [
                'title' => 'Hadi Arcade-2',
                'slug' => 'hadi-arcade-2',
                'type' => 'commercial',
                'location' => 'Plot 168, BD North, Phase 8, Bahria Town, Rawalpindi',
                'size' => null,
                'summary' => 'Arcade project at Plot 168, BD North, Phase 8, Bahria Town, Rawalpindi.',
                'scope_tags' => ['commercial', 'arcade'],
                'is_featured' => false,
                'sort_order' => 20,
            ],
            [
                'title' => 'Hadi Tower',
                'slug' => 'hadi-tower',
                'type' => 'commercial',
                'location' => 'TopCity-1, Islamabad (near IIAP)',
                'size' => null,
                'summary' => 'Commercial tower in TopCity-1, Islamabad, near Islamabad International Airport.',
                'scope_tags' => ['commercial', 'tower'],
                'is_featured' => true,
                'sort_order' => 30,
            ],
            [
                'title' => 'Business District Arcade',
                'slug' => 'business-district-arcade',
                'type' => 'commercial',
                'location' => 'Central Business District, Bahria Town Phase 8',
                'size' => null,
                'summary' => 'Arcade within the Central Business District, Bahria Town Phase 8.',
                'scope_tags' => ['commercial', 'arcade'],
                'is_featured' => false,
                'sort_order' => 40,
            ],
            [
                'title' => 'Skyline Corporate Hub',
                'slug' => 'skyline-corporate-hub',
                'type' => 'commercial',
                'location' => 'Blue Area, Islamabad',
                'size' => null,
                'summary' => 'Corporate and commercial address in Blue Area, Islamabad.',
                'scope_tags' => ['commercial', 'corporate'],
                'is_featured' => false,
                'sort_order' => 50,
            ],
            [
                'title' => 'Airport Business Centre',
                'slug' => 'airport-business-centre',
                'type' => 'commercial',
                'location' => 'Top City-1, Kunwar Block, Islamabad',
                'size' => null,
                'summary' => 'Business centre in Top City-1, Kunwar Block, Islamabad — also home to the NAAS office.',
                'scope_tags' => ['commercial', 'business-centre'],
                'is_featured' => false,
                'sort_order' => 60,
            ],
            [
                'title' => 'Bahria Enclave Residence',
                'slug' => 'bahria-enclave-residence',
                'type' => 'residential',
                'location' => 'Bahria Enclave, Islamabad',
                'size' => '2 Kanal',
                'summary' => '2 Kanal custom residence in Bahria Enclave, Islamabad — planned around family living and lasting craft.',
                'scope_tags' => ['residential', 'custom', 'turnkey'],
                'is_featured' => true,
                'sort_order' => 70,
            ],
            [
                'title' => 'Faisal Town Villa',
                'slug' => 'faisal-town-villa',
                'type' => 'residential',
                'location' => 'Faisal Town, Islamabad',
                'size' => '1 Kanal',
                'summary' => '1 Kanal villa in Faisal Town, Islamabad.',
                'scope_tags' => ['residential', 'villa'],
                'is_featured' => false,
                'sort_order' => 80,
            ],
            [
                'title' => 'TopCity Custom Villa',
                'slug' => 'topcity-custom-villa',
                'type' => 'residential',
                'location' => 'I-Block, TopCity-1, Islamabad',
                'size' => '1 Kanal',
                'summary' => '1 Kanal custom villa in I-Block, TopCity-1, Islamabad.',
                'scope_tags' => ['residential', 'custom', 'villa'],
                'is_featured' => false,
                'sort_order' => 90,
            ],
            [
                'title' => 'Eighteen Estate Residence',
                'slug' => 'eighteen-estate-residence',
                'type' => 'residential',
                'location' => 'Eighteen, Islamabad',
                'size' => '4 Kanal',
                'summary' => '4 Kanal estate residence in Eighteen, Islamabad.',
                'scope_tags' => ['residential', 'estate'],
                'is_featured' => true,
                'sort_order' => 100,
            ],
            [
                'title' => 'DHA Custom Villa',
                'slug' => 'dha-custom-villa',
                'type' => 'residential',
                'location' => 'DHA Phase II, Islamabad',
                'size' => '2 Kanal',
                'summary' => '2 Kanal custom villa in DHA Phase II, Islamabad.',
                'scope_tags' => ['residential', 'custom', 'villa'],
                'is_featured' => false,
                'sort_order' => 110,
            ],
            [
                'title' => 'Bahria Town Residence',
                'slug' => 'bahria-town-residence',
                'type' => 'residential',
                'location' => 'Bahria Town, Rawalpindi',
                'size' => '1 Kanal',
                'summary' => '1 Kanal residence in Bahria Town, Rawalpindi.',
                'scope_tags' => ['residential'],
                'is_featured' => false,
                'sort_order' => 120,
            ],
        ];

        foreach ($projects as $data) {
            Project::query()->updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, [
                    'is_published' => true,
                    'is_placeholder_media' => true,
                    'published_at' => now(),
                    'seo_title' => $data['title'].' | '.$data['location'].' — NAAS Developers',
                    'seo_description' => $data['summary'],
                    'body' => $data['summary']."\n\nNAAS Developers brings planning, construction and finishing coordination around project requirements. Contact us to discuss a similar build.",
                ])
            );
        }
    }
}
