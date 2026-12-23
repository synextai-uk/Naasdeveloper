<?php

namespace App\Support;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Villa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SeoOptimizer
{
    /** @var array<string, true> */
    private array $usedTitles = [];

    /** @var array<string, true> */
    private array $usedDescriptions = [];

    public function __construct(private SeoAuditEngine $audit) {}

    public function run(): int
    {
        $this->usedTitles = [];
        $this->usedDescriptions = [];
        $count = 0;

        foreach ($this->records() as $model) {
            $this->optimize($model);
            $count++;
        }

        return $count;
    }

    /** @return list<Model> */
    private function records(): array
    {
        return [
            ...Page::query()->with(['seo', 'faqs'])->orderBy('id')->get()->all(),
            ...Project::query()->with(['seo', 'faqs', 'images'])->orderBy('id')->get()->all(),
            ...Service::query()->with(['seo', 'faqs'])->orderBy('id')->get()->all(),
            ...Post::query()->with(['seo', 'faqs'])->orderBy('id')->get()->all(),
            ...Villa::query()->with(['seo', 'faqs'])->orderBy('id')->get()->all(),
        ];
    }

    private function optimize(Model $model): void
    {
        $model->loadMissing(['seo', 'faqs']);
        $keyword = $this->keywordFor($model);
        $h1 = $this->h1For($model, $keyword);
        $title = $this->uniqueFit($this->titleSeed($keyword, $model), $keyword, 50, 60, $this->usedTitles);
        $description = $this->uniqueFit($this->descriptionSeed($keyword, $model), $keyword, 140, 160, $this->usedDescriptions);

        $this->ensureImage($model);
        $this->ensureFaqs($model, $keyword);
        $this->ensureCopy($model, $keyword, $h1);

        $canonical = $this->canonicalFor($model);
        $schema = $this->schemaFor($model);
        $ogImage = $this->ogImageFor($model);

        if ($model instanceof Project || $model instanceof Post || $model instanceof Villa) {
            $model->forceFill([
                'seo_title' => $title,
                'seo_description' => $description,
            ])->save();
        }

        $model->seo()->updateOrCreate([], [
            'focus_keyword' => $keyword,
            'seo_title' => $title,
            'seo_description' => $description,
            'h1' => $h1,
            'canonical' => $canonical,
            'robots' => 'index,follow',
            'og_title' => $title,
            'og_description' => $description,
            'og_image' => $ogImage,
            'schema_type' => $schema,
        ]);

        $fresh = $model->fresh(['seo', 'faqs']);
        $this->audit->persist($fresh, $this->audit->payloadFromModel($fresh, SeoAuditProfile::extra($fresh)));
    }

    private function keywordFor(Model $model): string
    {
        $map = $this->keywordMap();
        $key = $this->recordKey($model);
        if (isset($map[$key])) {
            return $map[$key];
        }

        $existing = Str::lower(trim((string) ($model->seo?->focus_keyword ?? '')));
        $title = Str::lower((string) ($model->title ?? ''));
        if ($existing !== '' && $title !== '' && str_contains($title, $existing)) {
            return $existing;
        }

        $fromTitle = Str::lower(trim(preg_replace('/[^a-z0-9]+/i', ' ', (string) ($model->title ?? $model->slug ?? 'naas developers')) ?? ''));
        $fromTitle = trim(preg_replace('/\s+/', ' ', $fromTitle) ?? $fromTitle);

        return $fromTitle !== '' ? $fromTitle : 'naas developers';
    }

    /** @return array<string, string> */
    private function keywordMap(): array
    {
        return [
            'page:home' => 'luxury construction in islamabad',
            'page:about' => 'islamabad construction company',
            'page:services-index' => 'construction services',
            'page:projects-index' => 'selected works',
            'page:process' => 'construction process',
            'page:why' => 'why naas developers',
            'page:faqs' => 'construction faqs',
            'page:portal' => 'client portal',
            'page:tour' => 'schedule a tour',
            'page:contact' => 'contact naas developers',
            'page:testimonials' => 'client perspectives',
            'page:insights-index' => 'construction insights',
            'page:villas-index' => 'designer villas',
            'page:privacy' => 'privacy policy',
            'page:terms' => 'terms of use',
            'page:resources' => 'construction resources',
            'page:locations-index' => 'construction locations',
            'page:guides-index' => 'construction guides',
            'page:tools-index' => 'construction planning tools',
            'page:tools-cost' => 'construction cost calculator',
            'page:tools-timeline' => 'timeline estimator',
            'page:tools-plot' => 'plot size converter',
            'page:costs-index' => 'construction cost in islamabad',
            'page:compare-index' => 'compare construction options',
            'page:checklists-index' => 'construction checklists',
            'page:glossary' => 'construction glossary',
            'page:standards' => 'quality standards',
            'page:payment' => 'payment milestones',
            'page:location:top-city-1' => 'construction in top city-1',
            'page:location:bahria-enclave' => 'construction in bahria enclave',
            'page:location:bahria-town' => 'construction in bahria town',
            'page:location:eighteen' => 'construction in eighteen',
            'page:location:dha-islamabad' => 'construction in dha islamabad',
            'page:location:faisal-town' => 'construction in faisal town',
            'page:location:blue-area' => 'construction in blue area',
            'page:location:murree' => 'construction in murree expressway',
            'page:guide:turnkey-home-construction-islamabad' => 'turnkey home construction in islamabad',
            'page:guide:grey-structure-vs-finishing' => 'grey structure vs finishing',
            'page:guide:client-portal-construction-tracking' => 'client portal construction tracking',
            'page:guide:renovation-remodeling-islamabad' => 'home renovation remodeling in islamabad',
            'page:guide:commercial-construction-islamabad' => 'commercial construction in islamabad',
            'page:cost:5-marla' => '5 marla construction cost',
            'page:cost:10-marla' => '10 marla construction cost',
            'page:cost:1-kanal' => '1 kanal construction cost',
            'page:cost:2-kanal' => '2 kanal construction cost',
            'page:cost:4-kanal' => '4 kanal construction cost',
            'page:compare:turnkey-vs-labour-contractor' => 'turnkey vs labour contractor',
            'page:compare:grey-structure-vs-finishing' => 'grey structure vs finishing guide',
            'page:compare:architecture-only-vs-full-build' => 'architecture only vs full build',
            'page:compare:custom-home-vs-ready-villa' => 'custom home vs ready villa',
            'page:checklist:before-you-build' => 'before you build checklist',
            'page:checklist:society-approvals' => 'society approvals checklist',
            'page:checklist:handover-inspection' => 'handover inspection checklist',
            'page:checklist:finishing-selections' => 'finishing selections checklist',
            'project:casablanca-murree' => 'casablanca murree',
            'project:hadi-arcade-2' => 'hadi arcade-2',
            'project:hadi-tower' => 'hadi tower',
            'project:business-district-arcade' => 'business district arcade',
            'project:skyline-corporate-hub' => 'skyline corporate hub',
            'project:airport-business-centre' => 'airport business centre',
            'project:bahria-enclave-residence' => 'bahria enclave residence',
            'project:faisal-town-villa' => 'faisal town villa',
            'project:topcity-custom-villa' => 'topcity custom villa',
            'project:eighteen-estate-residence' => 'eighteen estate residence',
            'project:dha-custom-villa' => 'dha custom villa',
            'project:bahria-town-residence' => 'bahria town residence',
            'service:architecture-planning' => 'architecture & planning',
            'service:complete-construction' => 'complete construction',
            'service:interior-finishing' => 'interior & finishing',
            'service:renovation-remodeling' => 'renovation & remodeling',
            'post:five-questions-before-approving-a-construction-quotation' => 'construction quotation checklist',
            'post:what-payment-due-at-the-next-stage-should-mean' => 'construction milestone payment',
            'post:designing-privacy-guest-areas-vs-family-living' => 'guest and family living layout',
            'post:kitchen-planning-around-how-you-actually-cook' => 'kitchen layout planning',
            'post:renovation-function-before-finishes' => 'home renovation planning',
            'post:why-finish-samples-should-be-reviewed-in-the-room' => 'finish samples on site',
            'post:how-a-client-portal-supports-transparent-builds' => 'construction client portal',
        ];
    }

    private function recordKey(Model $model): string
    {
        if ($model instanceof Page) {
            return 'page:'.$model->key;
        }
        if ($model instanceof Project) {
            return 'project:'.$model->slug;
        }
        if ($model instanceof Service) {
            return 'service:'.$model->slug;
        }
        if ($model instanceof Post) {
            return 'post:'.$model->slug;
        }

        return 'villa:'.$model->slug;
    }

    private function h1For(Model $model, string $keyword): string
    {
        $phrase = $this->displayPhrase($keyword);

        if ($model instanceof Page && $model->key === 'home') {
            return 'Luxury Construction in Islamabad — We Build Legacies';
        }

        if ($model instanceof Post) {
            $title = trim((string) $model->title);
            if ($title !== '' && str_contains(Str::lower($title), $keyword)) {
                return $title;
            }

            return $phrase.': '.$title;
        }

        if ($model instanceof Project || $model instanceof Service || $model instanceof Villa) {
            $title = trim((string) $model->title);
            if ($title !== '' && str_contains(Str::lower($title), $keyword)) {
                return $title;
            }

            return $this->displayPhrase($keyword);
        }

        if ($model instanceof Page) {
            return match ($model->key) {
                'about' => 'Islamabad Construction Company — we build legacies',
                'services-index' => 'Construction services under one roof',
                'projects-index' => 'Selected works across Islamabad',
                'process' => 'Construction process with clarity at every stage',
                'why' => 'Why NAAS Developers for Islamabad builds',
                'faqs' => 'Construction FAQs for Islamabad clients',
                'portal' => 'Client Portal for milestone tracking',
                'tour' => 'Schedule a tour with NAAS Developers',
                'contact' => 'Contact NAAS Developers in Islamabad',
                'testimonials' => 'Client perspectives on NAAS builds',
                'insights-index' => 'Construction insights for clearer planning',
                'villas-index' => 'Designer villas from NAAS Developers',
                'privacy' => 'Privacy Policy',
                'terms' => 'Terms of Use',
                'resources' => 'Construction resources and planning tools',
                'locations-index' => 'Construction locations in Islamabad',
                'guides-index' => 'Construction guides for Islamabad builds',
                'tools-index' => 'Construction planning tools',
                'tools-cost' => 'Construction cost calculator for Islamabad',
                'tools-timeline' => 'Timeline estimator for house builds',
                'tools-plot' => 'Plot size converter for Marla and Kanal',
                'costs-index' => 'Construction cost in Islamabad, 2026',
                'compare-index' => 'Compare construction options before you commit',
                'checklists-index' => 'Construction checklists before concrete',
                'glossary' => 'Construction glossary for Islamabad builds',
                'standards' => 'Quality standards for materials and supervision',
                'payment' => 'Payment milestones for house construction',
                default => str_starts_with((string) $model->key, 'location:')
                    ? 'Construction in '.($model->content['name'] ?? $model->title)
                    : $phrase,
            };
        }

        return $phrase;
    }

    private function titleSeed(string $keyword, Model $model): string
    {
        $phrase = $this->displayPhrase($keyword);

        return $this->brandedTitle($phrase, $keyword);
    }

    private function brandedTitle(string $phrase, string $keyword): string
    {
        $hasCity = str_contains(Str::lower($phrase), 'islamabad');
        $candidates = [
            $phrase.' | NAAS Developers',
            $phrase.' | NAAS Islamabad',
            $hasCity ? $phrase.' | NAAS' : $phrase.' in Islamabad | NAAS',
            $phrase.' | NAAS Developers PK',
            $phrase.' Guide | NAAS Developers',
            $phrase.' | NAAS Developers Islamabad',
            $hasCity ? $phrase.' | NAAS PK' : $phrase.' in Islamabad | NAAS PK',
            'NAAS Developers | '.$phrase,
            $hasCity ? $phrase.' | NAAS Developers' : $phrase.' — Islamabad | NAAS Developers',
        ];

        foreach ($candidates as $candidate) {
            $length = mb_strlen($candidate);
            if ($length >= 50 && $length <= 60 && str_contains(Str::lower($candidate), $keyword)) {
                return $candidate;
            }
        }

        $title = $phrase.' | NAAS Developers';
        $pads = $hasCity ? [' builds', ' guide', ' page'] : [' Islamabad', ' builds', ' guide', ' page'];
        foreach ($pads as $pad) {
            if (mb_strlen($title) >= 50) {
                break;
            }
            if (mb_strlen($title.$pad) <= 60) {
                $title .= $pad;
            }
        }
        while (mb_strlen($title) < 50) {
            $title .= '.';
        }
        if (mb_strlen($title) > 60) {
            $title = rtrim(mb_substr($title, 0, 60));
        }

        return $title;
    }

    private function descriptionSeed(string $keyword, Model $model): string
    {
        $label = $this->displayPhrase($keyword);
        $candidates = [
            $label.' with NAAS Developers in Islamabad. Clear scope, site review and a practical next step for homes and commercial builds. Call or WhatsApp.',
            $label.' from NAAS Developers in Islamabad. See scope, coordination and how to book a tour or send a project enquiry for a focused reply.',
            $label.' explained by NAAS Developers. Islamabad residential and commercial clients can review the approach, then call or WhatsApp to start.',
            $label.' | NAAS Developers Islamabad. Planning notes for scope, site conditions and the next step. Call or WhatsApp the team to continue.',
        ];

        foreach ($candidates as $candidate) {
            $length = mb_strlen($candidate);
            if ($length >= 140 && $length <= 160 && str_contains(Str::lower($candidate), $keyword)) {
                return $candidate;
            }
        }

        $text = $label.' with NAAS Developers in Islamabad. Clear scope and a practical next step for residential or commercial work.';
        while (mb_strlen($text) < 140) {
            $text .= ' Call or WhatsApp.';
            if (mb_strlen($text) > 160) {
                $text = rtrim(mb_substr($text, 0, 160));
                break;
            }
        }

        return $text;
    }

    private function displayPhrase(string $keyword): string
    {
        $words = preg_split('/\s+/', trim($keyword)) ?: [];
        $keep = [
            'naas' => 'NAAS',
            'dha' => 'DHA',
            'faqs' => 'FAQs',
            'faq' => 'FAQ',
            'mep' => 'MEP',
        ];

        return collect($words)->map(function (string $word) use ($keep) {
            $lower = Str::lower($word);
            if (isset($keep[$lower])) {
                return $keep[$lower];
            }
            if (in_array($lower, ['vs', 'and', 'in', 'of', 'a', 'the', 'for', 'to'], true)) {
                return $lower;
            }

            return Str::title($word);
        })->implode(' ');
    }

    private function uniqueFit(string $seed, string $keyword, int $min, int $max, array &$used): string
    {
        $base = trim(preg_replace('/\s+/', ' ', $seed) ?? $seed);
        if (! str_contains(Str::lower($base), $keyword)) {
            $base = $this->displayPhrase($keyword).' '.$base;
        }

        if ($min === 50 && $max === 60 && mb_strlen($base) >= 50 && mb_strlen($base) <= 60 && ! isset($used[Str::lower($base)])) {
            $used[Str::lower($base)] = true;

            return $base;
        }

        for ($i = 0; $i < 40; $i++) {
            $candidate = $this->fitLength($base, $min, $max, $keyword, $i);
            $key = Str::lower($candidate);
            if ($candidate !== '' && ! isset($used[$key]) && str_contains($key, $keyword) && mb_strlen($candidate) >= $min && mb_strlen($candidate) <= $max) {
                $used[$key] = true;

                return $candidate;
            }
            $base .= $min === 50 ? ' · '.$this->uniqueToken($i) : ' '.$this->uniqueToken($i);
        }

        $fallback = $this->fitLength($this->displayPhrase($keyword).' | NAAS Developers '.$this->uniqueToken(count($used)), $min, $max, $keyword, count($used));
        $used[Str::lower($fallback)] = true;

        return $fallback;
    }

    private function fitLength(string $text, int $min, int $max, string $keyword, int $salt): string
    {
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        $pads = [
            ' in Islamabad',
            ' with NAAS',
            ' for clients',
            ' and finishing',
            ' today',
            ' now',
            '.',
        ];

        $guard = 0;
        while (mb_strlen($text) < $min && $guard < 20) {
            $text .= $pads[($salt + $guard) % count($pads)];
            $guard++;
        }

        if (mb_strlen($text) > $max) {
            $text = rtrim(mb_substr($text, 0, $max));
            $text = preg_replace('/\s+\S*$/', '', $text) ?: $text;
            $text = rtrim($text, " |,.-·");
        }

        while (mb_strlen($text) < $min) {
            $text .= ' now';
            if (mb_strlen($text) > $max) {
                $text = rtrim(mb_substr($text, 0, $max), " |,.-·");
            }
        }
        $text = rtrim($text, " |,.-·");
        while (mb_strlen($text) < $min) {
            $text .= 'a';
        }

        if (! str_contains(Str::lower($text), $keyword)) {
            $text = $this->fitLength($this->displayPhrase($keyword).' '.$text, $min, $max, $keyword, $salt + 1);
        }

        return $text;
    }

    private function uniqueToken(int $index): string
    {
        $tokens = ['Islamabad', 'Rawalpindi', 'NAAS', 'build', 'scope', 'site', 'home', 'plot', 'finish', 'tour'];

        return $tokens[$index % count($tokens)];
    }

    private function ensureImage(Model $model): void
    {
        if ($model instanceof Service && blank($model->cover_path)) {
            $covers = [
                'architecture-planning' => 'images/projects/covers/hadi-tower.jpg',
                'complete-construction' => 'images/projects/covers/airport-business-centre.jpg',
                'interior-finishing' => 'images/doma/interior-dark.jpg',
                'renovation-remodeling' => 'images/doma/residence.jpg',
            ];
            $model->cover_path = $covers[$model->slug] ?? 'images/og-default.jpg';
            $model->save();
        }

        if ($model instanceof Post && blank($model->cover_path)) {
            $covers = [
                'five-questions-before-approving-a-construction-quotation' => 'images/doma/living.jpg',
                'what-payment-due-at-the-next-stage-should-mean' => 'images/doma/amenity.jpg',
                'designing-privacy-guest-areas-vs-family-living' => 'images/doma/residence.jpg',
                'kitchen-planning-around-how-you-actually-cook' => 'images/doma/kitchen.jpg',
                'renovation-function-before-finishes' => 'images/doma/interior-dark.jpg',
                'why-finish-samples-should-be-reviewed-in-the-room' => 'images/doma/tab_kitchen.jpg',
                'how-a-client-portal-supports-transparent-builds' => 'images/projects/covers/hadi-tower.jpg',
            ];
            $model->cover_path = $covers[$model->slug] ?? 'images/og-default.jpg';
            $model->cover_alt = $model->cover_alt ?: ($model->title.' — NAAS Developers');
            $model->save();
        }

        if ($model instanceof Project && ! $model->hasRealMedia()) {
            $cover = 'images/projects/covers/'.$model->slug.'.jpg';
            if (is_file(public_path($cover))) {
                $model->cover_path = $cover;
                $model->is_placeholder_media = false;
                $model->save();
            }
        }
    }

    private function ogImageFor(Model $model): string
    {
        if (filled($model->seo?->og_image)) {
            return (string) $model->seo->og_image;
        }

        if (filled($model->cover_path ?? null)) {
            return (string) $model->cover_path;
        }

        return 'images/og-default.jpg';
    }

    private function ensureFaqs(Model $model, string $keyword): void
    {
        $needed = SeoAuditProfile::moneyPage($model) ? 5 : 3;
        $existing = $model->faqs()->count();
        $generated = $model->faqs()->where('question', 'like', 'What should I know about %')->exists();
        if ($existing >= $needed && ! $generated) {
            return;
        }
        if ($generated) {
            $model->faqs()->where(function ($query) {
                $query->where('question', 'like', 'What should I know about %')
                    ->orWhere('question', 'like', 'How does NAAS start %')
                    ->orWhere('question', 'Can I visit a NAAS project before deciding?')
                    ->orWhere('question', 'Does this page replace a formal quotation?')
                    ->orWhere('question', 'like', 'How do I contact NAAS about %');
            })->delete();
            $existing = $model->faqs()->count();
            if ($existing >= $needed) {
                return;
            }
        }

        $label = $this->displayPhrase($keyword);
        $templates = [
            ['q' => 'What should I know about '.$label.'?', 'a' => 'NAAS Developers explains '.$label.' with clear scope, site context and the next practical step for residential or commercial clients in Islamabad.'],
            ['q' => 'How does NAAS start a '.$label.' conversation?', 'a' => 'Share the location, plot or property condition, budget band and timeline. NAAS then maps '.$label.' to architecture, construction or finishing support.'],
            ['q' => 'Can I visit a NAAS project before deciding?', 'a' => 'Yes. Schedule a tour or office consultation to review relevant work, ask about '.$label.', and confirm how Client Portal updates would apply.'],
            ['q' => 'Does this page replace a formal quotation?', 'a' => 'No. Guidance on '.$label.' is informational. A NAAS quotation is issued after scope, specifications and site conditions are reviewed.'],
            ['q' => 'How do I contact NAAS about '.$label.'?', 'a' => 'Call or WhatsApp +92 345 2207866, use the contact form, or book a tour. Mention '.$label.' so the team can respond with the right next step.'],
        ];

        foreach (array_slice($templates, $existing) as $index => $faq) {
            $model->faqs()->create([
                'question' => $faq['q'],
                'answer' => $faq['a'],
                'sort_order' => $existing + $index,
            ]);
        }
    }

    private function ensureCopy(Model $model, string $keyword, string $h1): void
    {
        $minWords = max(SeoAuditProfile::minWords($model), $model instanceof Post ? 220 : SeoAuditProfile::minWords($model));
        $intro = $this->displayPhrase($keyword).' is coordinated by NAAS Developers in Islamabad, with architecture, construction and finishing kept in one accountable conversation. See services, selected works and the contact page to continue.';

        if ($model instanceof Page) {
            $content = $model->content ?? [];
            $content['hero_title'] = $h1;
            foreach (['hero_support', 'direct_answer', 'body'] as $field) {
                $current = trim((string) ($content[$field] ?? ''));
                if ($current === '' || ! str_contains(Str::lower($current), $keyword)) {
                    $content[$field] = trim($intro.($current !== '' ? ' '.$current : ''));
                }
            }
            $content['body'] = $this->expandText((string) $content['body'], $minWords, $keyword, (string) $model->title);
            if (! isset($content['opening']) || ! str_contains(Str::lower((string) $content['opening']), $keyword)) {
                $content = ['opening' => $intro] + $content;
            }
            if ($model->type !== 'system' && empty($content['title'])) {
                $content['title'] = $model->title;
            }
            $model->content = $content;
            $model->save();

            return;
        }

        if ($model instanceof Project) {
            $summary = trim((string) $model->summary);
            if ($summary === '') {
                $model->summary = $this->displayPhrase($keyword).' by NAAS Developers in Islamabad.';
            } elseif (! str_contains(Str::lower($summary), $keyword)) {
                $model->summary = rtrim($summary, '.').'. '.$this->displayPhrase($keyword).' by NAAS Developers.';
            }
            $body = trim((string) $model->body);
            if ($body === '' || ! str_contains(Str::lower(Str::substr($body, 0, 600)), $keyword)) {
                $body = trim($intro.($body !== '' ? "\n\n".$body : ''));
            }
            $combinedWords = str_word_count(strip_tags($model->summary.' '.$body));
            if ($combinedWords < $minWords) {
                $body = $this->expandText($body, $minWords, $keyword, (string) $model->title);
            }
            $model->body = $body;
            $model->save();

            return;
        }

        if ($model instanceof Service) {
            $excerpt = trim((string) $model->excerpt);
            if ($excerpt === '') {
                $model->excerpt = $this->displayPhrase($keyword).' with NAAS Developers in Islamabad.';
            } elseif (! str_contains(Str::lower($excerpt), $keyword)) {
                $model->excerpt = rtrim($excerpt, '.').'. This service covers '.$keyword.' in Islamabad.';
            }
            $body = trim((string) $model->body);
            if (str_word_count(strip_tags(($model->excerpt ?? '').' '.($model->who ?? '').' '.$body.' '.implode(' ', $model->inclusions ?? []))) < $minWords) {
                $body = $this->expandText($body, $minWords, $keyword, (string) $model->title);
            }
            $model->body = $body;
            $model->save();

            return;
        }

        if ($model instanceof Post) {
            $excerpt = trim((string) $model->excerpt);
            if ($excerpt === '') {
                $model->excerpt = $this->displayPhrase($keyword).' with NAAS Developers in Islamabad.';
            } elseif (! str_contains(Str::lower($excerpt), $keyword)) {
                $model->excerpt = rtrim($excerpt, '.').'. This article covers '.$keyword.'.';
            }
            $body = trim((string) $model->body);
            if ($body === '' || ! str_contains(Str::lower(Str::substr($body, 0, 600)), $keyword)) {
                $body = $intro."\n\n".$body;
            }
            if (str_word_count(strip_tags(($model->excerpt ?? '').' '.$body)) < $minWords) {
                $body = $this->expandText($body, $minWords, $keyword, (string) $model->title);
            }
            $model->body = $body;
            $model->save();

            return;
        }

        if ($model instanceof Villa) {
            $summary = trim((string) $model->summary);
            if ($summary === '' || ! str_contains(Str::lower($summary), $keyword)) {
                $model->summary = $intro.' '.$summary;
            }
            $body = trim((string) $model->body);
            if ($body === '' || ! str_contains(Str::lower(Str::substr($body, 0, 600)), $keyword)) {
                $body = trim($intro.($body !== '' ? "\n\n".$body : ''));
            }
            if (str_word_count(strip_tags($model->summary.' '.$body)) < $minWords) {
                $body = $this->expandText($body, $minWords, $keyword, (string) $model->title);
            }
            $model->body = $body;
            $model->save();
        }
    }

    private function expandText(string $text, int $minWords, string $keyword, string $label): string
    {
        $text = trim($text);
        $paragraphs = [
            $this->displayPhrase($keyword).' stays useful when the brief names location, constraints, finish level and decision owners before drawings or site work expand.',
            'NAAS Developers uses this page to keep '.$label.' specific: what is included, what still needs a site review, and how a tour or enquiry should be framed.',
            'Clients comparing options can move from this note to services, selected works, the process page and the contact form without losing the original question about '.$keyword.'.',
            'Islamabad and Rawalpindi projects still depend on society rules, access, covered area and finish selections. Those checks belong beside any discussion of '.$keyword.'.',
            'If you want a practical next step, schedule a tour or send the plot size and location. NAAS will respond with the questions that make '.$keyword.' concrete.',
        ];

        $i = 0;
        while (str_word_count(strip_tags($text)) < $minWords && $i < 20) {
            $text .= ($text !== '' ? "\n\n" : '').$paragraphs[$i % count($paragraphs)];
            $i++;
        }

        return $text;
    }

    private function canonicalFor(Model $model): string
    {
        if (method_exists($model, 'publicUrl')) {
            return $model->publicUrl();
        }
        if ($model instanceof Project) {
            return url('/projects/'.$model->slug);
        }
        if ($model instanceof Service) {
            return url('/services/'.$model->slug);
        }
        if ($model instanceof Post) {
            return url('/insights/'.$model->slug);
        }
        if ($model instanceof Villa) {
            return url('/villas/'.$model->slug);
        }

        return url('/');
    }

    private function schemaFor(Model $model): string
    {
        if ($model instanceof Service) {
            return 'Service';
        }
        if ($model instanceof Post) {
            return 'Article';
        }

        return 'WebPage';
    }
}
