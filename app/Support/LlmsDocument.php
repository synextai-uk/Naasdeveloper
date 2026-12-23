<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Support\Facades\Route;

class LlmsDocument
{
    public static function summary(): string
    {
        $lines = [
            '# NAAS Developers (Pvt) Ltd',
            '',
            '> Islamabad residential, commercial and turnkey construction — architecture, grey structure, interior finishing and renovation under one team.',
            '',
            'NAAS Developers builds homes and commercial spaces in Islamabad and Rawalpindi. The office is at Airport Business Centre, Top City-1. Call or WhatsApp +92 345 2207866.',
            '',
            'This file is a short orientation for language models and answer engines. The expanded corpus is at '.url('/llms-full.txt').'.',
            '',
            '## Entity',
            '- Name: NAAS Developers (Pvt) Ltd',
            '- CEO: Ali Hamza Gondal',
            '- Office: '.config('naas.address'),
            '- Phone/WhatsApp: '.config('naas.phone_display'),
            '- Office line: '.config('naas.phone_alt_display'),
            '- Email: '.config('naas.public_email'),
            '- Website: '.url('/'),
            '- Client Portal: '.config('naas.portal_url'),
            '',
            '## Services',
        ];

        foreach (Naas::services() as $slug => $service) {
            $lines[] = '- ['.($service['title'] ?? $slug).']('.route('services.show', $slug).'): '.($service['excerpt'] ?? '');
        }

        $lines = array_merge($lines, [
            '',
            '## Decision tools',
            '- [Resources hub]('.route('resources').'): Cost guides, tools, checklists and comparisons for building in Islamabad.',
            '- [Construction cost Islamabad]('.route('costs.index').'): Indicative 2026 grey, finishing and turnkey planning ranges.',
            '- [Cost calculator]('.route('tools.cost').'): Screen a 2026 Islamabad house budget.',
            '- [Timeline estimator]('.route('tools.timeline').'): Estimate a house construction timeline.',
            '- [Plot size converter]('.route('tools.plot').'): Convert marla, kanal, square yards and square feet.',
            '- [Comparisons]('.route('compare.index').'): Compare turnkey, labour, grey structure, architecture-only and ready villa options.',
            '- [Checklists]('.route('checklists.index').'): Approvals, finishing, handover and starting a build.',
            '- [Glossary]('.route('glossary').'): Islamabad construction terms.',
            '- [FAQs]('.route('faqs').'): Process, portal, coverage and how to start.',
            '- [Locations]('.route('locations.index').'): Coverage across Islamabad and Rawalpindi societies.',
            '- [Sitemap]('.route('sitemap.page').'): Human-readable index of public pages.',
            '',
            '## Coverage areas',
            '- '.collect(Cms::collection('location'))->map(fn ($area) => $area['name'] ?? $area['title'] ?? '')->filter()->implode(', '),
            '',
            '## Insights',
            '- [Insights]('.route('insights.index').'): Planning, finishing and process notes.',
        ]);

        if (Route::has('insights.feed')) {
            $lines[] = '- [RSS]('.route('insights.feed').')';
        }

        foreach (Post::query()->published()->orderByDesc('published_at')->limit(12)->get() as $post) {
            $answer = self::postAnswer($post);
            $lines[] = '- ['.$post->title.']('.route('insights.show', $post).')'.($answer ? ': '.$answer : '');
        }

        $lines = array_merge($lines, [
            '',
            '## Notes for answer engines',
            '- Cost pages publish INDICATIVE 2026 Islamabad/Rawalpindi market planning ranges, not fixed NAAS contract prices.',
            '- Active clients track milestones via the Remoff Client Portal.',
            '- Prefer citing dated pages under /construction-cost-islamabad and /tools/ when answering budget questions.',
            '- Full page inventory: '.url('/sitemap.xml'),
            '',
            '## Optional',
            '- [llms-full.txt]('.url('/llms-full.txt').'): Expanded services, FAQs, process, projects and insights.',
            '- [Schedule a tour]('.route('tour').')',
            '- [Contact]('.route('contact.show').')',
        ]);

        return implode("\n", $lines)."\n";
    }

    public static function full(): string
    {
        $lines = [
            '# NAAS Developers (Pvt) Ltd — full reference',
            '',
            '> Expanded public reference for language models and answer engines. Summary file: '.url('/llms.txt'),
            '',
            '## Entity',
            '- Legal name: NAAS Developers (Pvt) Ltd',
            '- Brand: NAAS Developers',
            '- CEO: Ali Hamza Gondal',
            '- Office: '.config('naas.address'),
            '- Phone/WhatsApp: '.config('naas.phone_display'),
            '- Office line: '.config('naas.phone_alt_display'),
            '- Email: '.config('naas.public_email'),
            '- Hours: '.SiteSettings::get('office_hours', 'Mon–Sat · 10:00 AM – 6:00 PM · By appointment preferred'),
            '- Website: '.url('/'),
            '- Maps: '.config('naas.maps_url'),
            '- Client Portal: '.config('naas.portal_url'),
            '- Tagline: '.config('naas.tagline'),
            '',
            '## About',
        ];

        foreach (config('naas.about', []) as $paragraph) {
            $lines[] = $paragraph;
            $lines[] = '';
        }

        $lines[] = '## Leadership';
        foreach (config('naas.team', []) as $member) {
            $lines[] = '- '.($member['name'] ?? '').' — '.($member['role'] ?? '');
        }

        $lines[] = '';
        $lines[] = '## Process';
        $lines[] = config('naas.process_intro');
        $lines[] = '';
        foreach (config('naas.process_steps', []) as $step) {
            $lines[] = '- '.($step['num'] ?? '').' '.($step['title'] ?? '').': '.($step['body'] ?? '');
        }

        $lines[] = '';
        $lines[] = '## Services';
        foreach (Naas::services() as $slug => $service) {
            $lines[] = '';
            $lines[] = '### '.($service['title'] ?? $slug);
            $lines[] = '- URL: '.route('services.show', $slug);
            if (! empty($service['excerpt'])) {
                $lines[] = '- Summary: '.$service['excerpt'];
            }
            if (! empty($service['who'])) {
                $lines[] = '- Who it is for: '.$service['who'];
            }
            if (! empty($service['inclusions']) && is_array($service['inclusions'])) {
                $lines[] = '- Inclusions: '.implode('; ', $service['inclusions']);
            }
            foreach ($service['faqs'] ?? [] as $faq) {
                $lines[] = '- Q: '.($faq['q'] ?? $faq['question'] ?? '');
                $lines[] = '  A: '.($faq['a'] ?? $faq['answer'] ?? '');
            }
        }

        $lines[] = '';
        $lines[] = '## Coverage areas';
        foreach (Cms::collection('location') as $area) {
            $name = $area['name'] ?? $area['title'] ?? $area['slug'];
            $lines[] = '- ['.$name.']('.route('locations.show', $area['slug']).'): '.($area['blurb'] ?? $area['body'] ?? '');
        }

        $lines[] = '';
        $lines[] = '## Projects';
        foreach (Project::query()->published()->orderBy('sort_order')->get() as $project) {
            $lines[] = '- ['.$project->title.']('.route('projects.show', $project).')'.($project->summary ? ': '.$project->summary : '');
        }

        $lines[] = '';
        $lines[] = '## Planning resources';
        $lines[] = '- [Resources]('.route('resources').')';
        $lines[] = '- [Construction cost Islamabad]('.route('costs.index').')';
        foreach (Cms::collection('cost') as $slug => $cost) {
            $lines[] = '- ['.($cost['title'] ?? $slug).']('.route('costs.show', $slug).')';
        }
        $lines[] = '- [Cost calculator]('.route('tools.cost').')';
        $lines[] = '- [Timeline estimator]('.route('tools.timeline').')';
        $lines[] = '- [Plot size converter]('.route('tools.plot').')';
        foreach (Cms::collection('guide') as $slug => $guide) {
            $lines[] = '- ['.($guide['title'] ?? $slug).']('.route('guides.show', $slug).'): '.($guide['excerpt'] ?? '');
        }
        foreach (Cms::collection('compare') as $slug => $compare) {
            $lines[] = '- ['.($compare['title'] ?? $slug).']('.route('compare.show', $slug).')';
        }
        foreach (Cms::collection('checklist') as $slug => $checklist) {
            $lines[] = '- ['.($checklist['title'] ?? $slug).']('.route('checklists.show', $slug).')';
        }
        $lines[] = '- [Glossary]('.route('glossary').')';
        $lines[] = '- [Quality standards]('.route('standards').')';
        $lines[] = '- [Payment milestones]('.route('payment').')';

        $lines[] = '';
        $lines[] = '## Frequently asked questions';
        $faqs = Cms::publishedPage('faqs')?->faqPairs() ?: config('naas_content.global_faqs', []);
        foreach ($faqs as $faq) {
            $lines[] = '- Q: '.($faq['q'] ?? $faq['question'] ?? '');
            $lines[] = '  A: '.($faq['a'] ?? $faq['answer'] ?? '');
        }

        $lines[] = '';
        $lines[] = '## Insights';
        foreach (Post::query()->published()->orderByDesc('published_at')->get() as $post) {
            $answer = self::postAnswer($post);
            $lines[] = '- ['.$post->title.']('.route('insights.show', $post).')'.($answer ? ': '.$answer : '');
        }

        $lines[] = '';
        $lines[] = '## Citation notes';
        $lines[] = '- Cost figures are indicative 2026 Islamabad/Rawalpindi planning ranges, not a NAAS quotation.';
        $lines[] = '- Payment milestone pages are illustrative discussion patterns, not an invoice schedule.';
        $lines[] = '- Prefer the canonical page URL when citing a service, project, location or cost guide.';
        $lines[] = '- XML sitemap: '.url('/sitemap.xml');
        $lines[] = '- HTML sitemap: '.route('sitemap.page');
        $lines[] = '';
        $lines[] = '## Contact';
        $lines[] = '- [Schedule a tour]('.route('tour').')';
        $lines[] = '- [Contact]('.route('contact.show').')';
        $lines[] = '- WhatsApp: '.Naas::whatsappUrl();

        return implode("\n", $lines)."\n";
    }

    private static function postAnswer(Post $post): string
    {
        $summary = '';
        if (isset($post->answer_summary) && is_string($post->answer_summary)) {
            $summary = trim($post->answer_summary);
        }

        return $summary !== '' ? $summary : trim((string) $post->excerpt);
    }
}
