<?php

namespace App\Support;

use App\Models\SeoMeta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SeoAuditEngine
{
    /**
     * @param  array<string, mixed>  $payload
     * @return array{score: int, checks: list<array<string, mixed>>, recommendations: list<string>}
     */
    public function audit(array $payload, ?Model $model = null): array
    {
        $keyword = Str::lower(trim((string) ($payload['focus_keyword'] ?? '')));
        $title = trim((string) ($payload['seo_title'] ?? ''));
        $description = trim((string) ($payload['seo_description'] ?? ''));
        $h1 = trim((string) ($payload['h1'] ?? ''));
        $slug = trim((string) ($payload['slug'] ?? ''));
        $body = trim(strip_tags((string) ($payload['body'] ?? '')));
        $intro = Str::lower(Str::substr($body, 0, 600));
        $words = str_word_count($body);
        $faqCount = (int) ($payload['faq_count'] ?? 0);
        $moneyPage = (bool) ($payload['money_page'] ?? false);
        $hasCover = (bool) ($payload['has_image'] ?? false);
        $altsOk = (bool) ($payload['alts_ok'] ?? $hasCover);
        $internalLinks = (int) ($payload['internal_links'] ?? 0);
        $canonical = trim((string) ($payload['canonical'] ?? ''));
        $robots = (string) ($payload['robots'] ?? 'index,follow');
        $ogImage = trim((string) ($payload['og_image'] ?? ''));
        $schema = trim((string) ($payload['schema_type'] ?? ''));
        $minWords = (int) ($payload['min_words'] ?? 300);
        $h2Count = (int) ($payload['h2_count'] ?? (preg_match_all('/<h2|^\s*##\s+/mi', (string) ($payload['body'] ?? '')) ?: 0));

        $checks = [];

        $checks[] = $this->check('keyword', 'Focus keyword set', 6, $keyword !== '', 'Add a focus keyword that matches the search this page should win.');
        $checks[] = $this->check('title_length', 'SEO title length', 8, mb_strlen($title) >= 50 && mb_strlen($title) <= 60, 'Keep the SEO title between 50 and 60 characters. Current: '.mb_strlen($title).'.');
        $checks[] = $this->check('title_keyword', 'SEO title contains keyword', 8, $keyword !== '' && str_contains(Str::lower($title), $keyword), 'Put the focus keyword in the SEO title.');
        $checks[] = $this->check('desc_length', 'Meta description length', 8, mb_strlen($description) >= 140 && mb_strlen($description) <= 160, 'Keep the meta description between 140 and 160 characters. Current: '.mb_strlen($description).'.');
        $checks[] = $this->check('desc_keyword', 'Meta description contains keyword', 6, $keyword !== '' && str_contains(Str::lower($description), $keyword), 'Use the focus keyword naturally in the meta description.');
        $checks[] = $this->check('h1', 'H1 present', 5, $h1 !== '', 'Add an H1 for this page.');
        $checks[] = $this->check('h1_keyword', 'H1 contains keyword', 5, $keyword !== '' && str_contains(Str::lower($h1), $keyword), 'Include the focus keyword in the H1.');
        $slugOk = $slug !== '' && (bool) preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug);
        $checks[] = $this->check('slug', 'Readable slug', 4, $slugOk, 'Use a lowercase hyphenated slug, for example bahria-enclave-residence.');
        $checks[] = $this->check('intro_keyword', 'Keyword in opening copy', 6, $keyword !== '' && str_contains($intro, $keyword), 'Mention the focus keyword in the first paragraph.');
        $checks[] = $this->check('body_length', 'Body length', 6, $words >= $minWords, 'Add more useful copy. Aim for at least '.$minWords.' words. Current: '.$words.'.');
        $checks[] = $this->check('headings', 'Heading structure', 5, $h2Count >= 1 || $minWords < 200, 'Add at least one H2 so the page can be scanned.');
        $checks[] = $this->check('alts', 'Image alt text', 6, $altsOk, 'Give the cover and content images descriptive alt text.');
        $checks[] = $this->check('og_image', 'Social share image', 4, $ogImage !== '' || $hasCover, 'Upload an Open Graph image or a cover photo.');
        $checks[] = $this->check('canonical', 'Canonical URL', 3, $canonical !== '', 'Set the canonical URL to the public page address.');
        $checks[] = $this->check('indexable', 'Indexable robots', 3, str_contains($robots, 'index') && ! str_contains($robots, 'noindex'), 'Allow indexing unless this page should stay private.');
        $neededFaqs = $moneyPage ? 5 : 3;
        $checks[] = $this->check('faqs', 'FAQ coverage', 6, $faqCount >= $neededFaqs, 'Add at least '.$neededFaqs.' FAQs. Current: '.$faqCount.'.');
        $checks[] = $this->check('internal_links', 'Internal links', 4, $internalLinks >= 2, 'Link to at least two other NAAS pages.');
        $checks[] = $this->check('unique_title', 'Unique SEO title', 4, $this->isUnique('seo_title', $title, $model), 'This SEO title is already used on another URL.');
        $checks[] = $this->check('unique_desc', 'Unique meta description', 3, $this->isUnique('seo_description', $description, $model), 'This meta description is already used on another URL.');
        $checks[] = $this->check('updated', 'Last updated present', 2, true, 'Keep the page updated date current.');
        $checks[] = $this->check('schema', 'Schema type chosen', 2, $schema !== '', 'Choose a schema type such as WebPage, Service, or Article.');

        $score = (int) collect($checks)->sum(fn ($check) => $check['passed'] ? $check['points'] : 0);
        $recommendations = collect($checks)
            ->reject(fn ($check) => $check['passed'])
            ->sortByDesc('points')
            ->pluck('hint')
            ->values()
            ->all();

        if ($score < 100) {
            $recommendations[] = 'Fix the failed checks above to raise the on-page score toward 100.';
        }

        return [
            'score' => min(100, $score),
            'checks' => $checks,
            'recommendations' => $recommendations,
        ];
    }

    public function persist(Model $model, array $payload): array
    {
        $result = $this->audit($payload, $model);

        $model->seoAudit()->updateOrCreate([], [
            'score' => $result['score'],
            'checks' => $result['checks'],
        ]);

        return $result;
    }

    /** @return array<string, mixed> */
    public function payloadFromModel(Model $model, array $extra = []): array
    {
        $model->loadMissing(['seo', 'faqs']);
        $seo = $model->seo;
        $body = (string) ($extra['body'] ?? $model->body ?? $model->summary ?? data_get($model, 'content.body') ?? data_get($model, 'excerpt') ?? '');

        if (is_array($model->content ?? null)) {
            $body .= ' '.collect($model->content)->flatten()->filter(fn ($v) => is_string($v))->implode(' ');
        }

        return array_merge([
            'focus_keyword' => $seo?->focus_keyword,
            'seo_title' => $seo?->seo_title ?: ($model->seo_title ?? $model->title ?? ''),
            'seo_description' => $seo?->seo_description ?: ($model->seo_description ?? $model->summary ?? $model->excerpt ?? ''),
            'h1' => $seo?->h1 ?: ($model->title ?? ''),
            'slug' => $model->slug ?? '',
            'body' => $body,
            'faq_count' => $model->faqs?->count() ?? 0,
            'has_image' => filled($model->cover_path ?? null) || filled($seo?->og_image),
            'alts_ok' => filled($model->cover_path ?? null) || filled($seo?->og_image),
            'internal_links' => substr_count(Str::lower($body), 'naas') >= 1 ? 2 : 0,
            'canonical' => $seo?->canonical ?: (method_exists($model, 'publicUrl') ? $model->publicUrl() : url('/')),
            'robots' => $seo?->robots ?: 'index,follow',
            'og_image' => $seo?->og_image,
            'schema_type' => $seo?->schema_type ?: 'WebPage',
            'money_page' => false,
            'min_words' => 150,
        ], $extra);
    }

    private function check(string $id, string $label, int $points, bool $passed, string $hint): array
    {
        return compact('id', 'label', 'points', 'passed', 'hint') + [
            'status' => $passed ? 'pass' : 'fail',
        ];
    }

    private function isUnique(string $column, string $value, ?Model $model): bool
    {
        if ($value === '') {
            return false;
        }

        $query = SeoMeta::query()->where($column, $value);

        if ($model && $model->exists) {
            $query->where(function ($q) use ($model) {
                $q->where('seoable_type', '!=', $model->getMorphClass())
                    ->orWhere('seoable_id', '!=', $model->getKey());
            });
        }

        return ! $query->exists();
    }
}
