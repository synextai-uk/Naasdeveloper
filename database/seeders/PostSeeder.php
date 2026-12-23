<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Five questions to ask before you approve a construction quotation',
                'slug' => 'five-questions-before-approving-a-construction-quotation',
                'category' => 'Planning',
                'excerpt' => 'Two quotations can look similar until you compare scope, specifications, exclusions and payment triggers.',
                'related_service_slug' => 'complete-construction',
                'related_project_slug' => 'bahria-enclave-residence',
                'body' => <<<'TXT'
Before you compare totals, make sure each quotation covers the same work.

Ask these five questions:

1. What is included, and what is excluded?
2. Which specifications are already agreed?
3. Which selections remain as allowances?
4. What triggers each payment?
5. How will changes be reviewed and approved?

Clear answers give you a more useful basis for deciding how to proceed. A lower total is not always the more affordable path if scope is thinner.

Planning a residential or commercial build in Islamabad? Share your project location and required services with NAAS Developers to start a focused discussion.
TXT,
            ],
            [
                'title' => 'What “payment due at the next stage” should mean',
                'slug' => 'what-payment-due-at-the-next-stage-should-mean',
                'category' => 'Planning',
                'excerpt' => 'Milestone language only helps when the stage, the work it covers and the review method are named clearly.',
                'related_service_slug' => 'complete-construction',
                'related_project_slug' => null,
                'body' => <<<'TXT'
“Payment due at the next stage” is only useful when everyone shares the same definition of that stage.

A clear discussion should name:

• The milestone itself
• The work it covers
• How that stage will be reviewed before payment

Also ask how advance payments, material purchases and approved changes are handled. Understanding the schedule helps you prepare for the financial commitments ahead.

Keep these questions beside your quotation when reviewing a proposed agreement. Transparency in payments is part of how NAAS manages projects — including visibility through the Client Portal.
TXT,
            ],
            [
                'title' => 'Designing privacy: guest areas vs family living',
                'slug' => 'designing-privacy-guest-areas-vs-family-living',
                'category' => 'Planning',
                'excerpt' => 'A small layout question — can guests reach the drawing room without crossing family living? — shapes everyday comfort.',
                'related_service_slug' => 'architecture-planning',
                'related_project_slug' => 'bahria-enclave-residence',
                'body' => <<<'TXT'
Can guests reach your drawing room without walking through your family living area?

It is a small question with a meaningful impact on everyday privacy. The entrance, guest seating and nearby washroom should be considered together when reviewing a home’s layout.

At NAAS Developers, these conversations help shape a design around how your household lives and hosts — not only how rooms look on a plan.

Would a separate guest entrance be on your wish list? Bring that preference into the design brief early, before structure locks circulation in place.
TXT,
            ],
            [
                'title' => 'Kitchen planning around how you actually cook',
                'slug' => 'kitchen-planning-around-how-you-actually-cook',
                'category' => 'Planning',
                'excerpt' => 'Imagine carrying groceries in, washing vegetables and reaching the cooker — those movements are useful starting points for layout.',
                'related_service_slug' => 'interior-finishing',
                'related_project_slug' => 'topcity-custom-villa',
                'body' => <<<'TXT'
Imagine carrying groceries into your new kitchen. Where do they go first?

Now picture washing vegetables, preparing a meal and reaching the cooker. Those everyday movements are useful starting points for a kitchen layout.

Storage, counter space and appliance placement should reflect the people using the kitchen and how they cook. Catalogue photos help — daily routine decides.

With NAAS Developers, make your daily routine part of the design brief. What frustrates you most about your current kitchen? That answer often reveals the first priority.
TXT,
            ],
            [
                'title' => 'Renovation: fix how the space works before how it looks',
                'slug' => 'renovation-function-before-finishes',
                'category' => 'Renovation',
                'excerpt' => 'A renovation can rethink circulation, storage and light — not only surfaces and colour.',
                'related_service_slug' => 'renovation-remodeling',
                'related_project_slug' => null,
                'body' => <<<'TXT'
A renovation can be an opportunity to rethink how a space works, not just how it looks.

Before choosing new finishes, consider circulation, storage, lighting, existing conditions and the way the space is used every day. A clear brief helps distinguish essential improvements from purely cosmetic changes.

Start by listing what needs to change: Is the layout inconvenient? Is storage limited? Do the finishes need updating? Priorities keep the project focused on practical difference.

NAAS Developers offers renovation and remodeling shaped around your requirements. Share the property type and your top three priorities to begin.
TXT,
            ],
            [
                'title' => 'Why finish samples should be reviewed in the room',
                'slug' => 'why-finish-samples-should-be-reviewed-in-the-room',
                'category' => 'Finishing',
                'excerpt' => 'Light, surrounding colours and installation details can change how a catalogue finish appears on site.',
                'related_service_slug' => 'interior-finishing',
                'related_project_slug' => 'dha-custom-villa',
                'body' => <<<'TXT'
Love a finish in a catalogue? Ask to see a sample in the space where it will be used.

Light, surrounding colours and installation details can change how a selection appears. Where practical, review a sample or small mock-up before approving the wider application.

Record the selected product, colour, finish and relevant installation details so the team has a clear reference. That discipline protects both quality and schedule when finishing begins.

Which would you want to see first: a paint sample or a tile arrangement? Either way, viewing it in context beats approving from a printed page alone.
TXT,
            ],
            [
                'title' => 'How a client portal supports transparent builds',
                'slug' => 'how-a-client-portal-supports-transparent-builds',
                'category' => 'Process',
                'excerpt' => 'Construction progress is easier to understand when updates, photos and milestones live in one place.',
                'related_service_slug' => 'complete-construction',
                'related_project_slug' => 'hadi-tower',
                'body' => <<<'TXT'
Construction progress is easier to understand when you can see how a project develops over time.

NAAS Developers provides an exclusive online Client Portal so milestones stay visible — progress photos, stage updates and clearer financial context alongside the agreed plan.

Transparency does not replace site visits or conversations. It supports them. When everyone shares the same record of what has been completed and what comes next, decisions are faster and surprises are fewer.

Existing clients can log in through the Client Portal. If you are planning a new build, ask how portal updates will fit your project communication from day one.
TXT,
            ],
        ];

        foreach ($posts as $i => $data) {
            $post = Post::query()->firstOrNew(['slug' => $data['slug']]);
            $isNew = ! $post->exists;

            if ($isNew) {
                $post->fill($data);
                $post->published_at = now()->subDays(count($posts) - $i);
                $post->seo_title = $data['title'].' | NAAS Developers Insights';
                $post->seo_description = $data['excerpt'];
            } else {
                $post->fill([
                    'title' => $data['title'],
                    'category' => $data['category'],
                    'related_service_slug' => $data['related_service_slug'],
                    'related_project_slug' => $data['related_project_slug'],
                ]);
            }

            $post->is_published = true;
            $post->sort_order = ($i + 1) * 10;
            if (! $post->published_at) {
                $post->published_at = now()->subDays(count($posts) - $i);
            }
            $post->save();
        }
    }
}
