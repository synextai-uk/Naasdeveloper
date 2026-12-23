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
                'summary' => 'Commercial tower in TopCity-1, Islamabad, near Islamabad International Airport — a landmark commercial work in the NAAS portfolio.',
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
                'summary' => '4 Kanal estate residence in Eighteen, Islamabad — a large-plot custom home shaped for privacy and permanence.',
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

        $deepBodies = [
            'bahria-enclave-residence' => <<<'TXT'
Context
A 2 Kanal custom residence in Bahria Enclave, Islamabad — one of the featured residential works in the NAAS Developers portfolio.

What this project represents
Family living at this scale needs careful planning: guest privacy, everyday circulation, and finishes that hold their quality over time. NAAS coordinates architecture, construction and finishing under one team so decisions stay aligned from brief to handover.

Scope typically aligned with this scale
• Architecture & planning for plot and lifestyle brief
• Complete construction with dedicated supervision
• Interior & finishing to an agreed specification
• Milestone visibility through the Client Portal

Explore related services
Architecture & Planning · Complete Construction · Interior & Finishing

Discuss a similar residence in Bahria Enclave or comparable Islamabad societies — share your plot size and priorities with our team.
TXT,
            'hadi-tower' => <<<'TXT'
Context
Hadi Tower is a commercial tower in TopCity-1, Islamabad, near Islamabad International Airport — a selected commercial work for NAAS Developers.

What this project represents
Commercial buildings demand clear coordination between structure, services and finishing standards. Proximity to the airport corridor makes TopCity-1 a strategic setting for business occupancy; NAAS brings planning discipline and site supervision so stages stay visible to stakeholders.

Scope typically aligned with commercial towers
• Pre-construction planning and documentation support
• Grey structure through coordinated MEP and exterior development
• Quality control against defined standards at each stage
• Transparent progress updates via the Client Portal

Explore related services
Complete Construction · Architecture & Planning

Planning a commercial project in TopCity-1 or elsewhere in Islamabad? Share location and required services to start a focused discussion.
TXT,
            'eighteen-estate-residence' => <<<'TXT'
Context
A 4 Kanal estate residence in Eighteen, Islamabad — among the largest residential plots featured in the NAAS selected works.

What this project represents
Estate-scale homes reward early clarity on privacy, outdoor living and how guest areas relate to family spaces. Larger plots amplify the value of coordinated design and finishing: samples reviewed in context, milestones named clearly, and one team accountable from concept to keys.

Scope typically aligned with estate residences
• Architecture & space planning for privacy and hosting
• Turnkey construction with dedicated supervision
• Premium interior & exterior finishing
• Transparent stage and payment visibility for the client

Explore related services
Architecture & Planning · Complete Construction · Interior & Finishing

If you are planning a large-plot home in Eighteen or a comparable community, contact NAAS with your plot details and lifestyle priorities.
TXT,
        ];

        $publicCovers = [
            'casablanca-murree' => 'images/projects/covers/casablanca-murree.jpg',
            'hadi-arcade-2' => 'images/projects/covers/hadi-arcade-2.jpg',
            'hadi-tower' => 'images/projects/covers/hadi-tower.jpg',
            'business-district-arcade' => 'images/projects/covers/business-district-arcade.jpg',
            'skyline-corporate-hub' => 'images/projects/covers/skyline-corporate-hub.jpg',
            'airport-business-centre' => 'images/projects/covers/airport-business-centre.jpg',
            'bahria-enclave-residence' => 'images/projects/covers/bahria-enclave-residence.jpg',
            'faisal-town-villa' => 'images/projects/covers/faisal-town-villa.jpg',
            'topcity-custom-villa' => 'images/projects/covers/topcity-custom-villa.jpg',
            'eighteen-estate-residence' => 'images/projects/covers/eighteen-estate-residence.jpg',
            'dha-custom-villa' => 'images/projects/covers/dha-custom-villa.jpg',
            'bahria-town-residence' => 'images/projects/covers/bahria-town-residence.jpg',
        ];

        foreach ($projects as $data) {
            $project = Project::query()->firstOrNew(['slug' => $data['slug']]);
            $isNew = ! $project->exists;

            $project->fill([
                'title' => $data['title'],
                'type' => $data['type'],
                'location' => $data['location'],
                'size' => $data['size'],
                'scope_tags' => $data['scope_tags'],
                'is_featured' => $data['is_featured'],
                'sort_order' => $data['sort_order'],
            ]);

            if ($isNew || blank($project->summary)) {
                $project->summary = $data['summary'];
            }
            if ($isNew || blank($project->seo_title)) {
                $project->seo_title = $data['title'].' | '.$data['location'].' — NAAS Developers';
            }
            if ($isNew || blank($project->seo_description)) {
                $project->seo_description = $data['summary'];
            }
            if ($isNew || blank($project->body)) {
                $project->body = $deepBodies[$data['slug']]
                    ?? ($data['summary']."\n\nNAAS Developers brings planning, construction and finishing coordination around project requirements. Contact us to discuss a similar build.");
            }

            $coverRel = $publicCovers[$data['slug']] ?? null;
            $coverAbs = $coverRel ? public_path($coverRel) : null;
            $hasPublicCover = $coverAbs && is_file($coverAbs);

            if ($isNew) {
                $project->is_published = true;
                $project->published_at = now();
            } else {
                $project->is_published = true;
                if (! $project->published_at) {
                    $project->published_at = now();
                }
            }

            // Prefer packaged public covers from NAAS/Hadi portfolio media when present.
            if ($hasPublicCover && (blank($project->cover_path) || str_starts_with((string) $project->cover_path, 'images/projects/'))) {
                $project->cover_path = $coverRel;
                $project->is_placeholder_media = false;
            } elseif ($isNew) {
                $project->is_placeholder_media = true;
            }

            $project->save();
        }
    }
}
