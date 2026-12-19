<?php

namespace App\Models\Concerns;

use App\Models\Faq;
use App\Models\SeoAudit;
use App\Models\SeoMeta;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HasCms
{
    public function faqs(): MorphMany
    {
        return $this->morphMany(Faq::class, 'faqable')->orderBy('sort_order');
    }

    public function seo(): MorphOne
    {
        return $this->morphOne(SeoMeta::class, 'seoable');
    }

    public function seoAudit(): MorphOne
    {
        return $this->morphOne(SeoAudit::class, 'auditable');
    }

    /** @return list<array{q: string, a: string}> */
    public function faqPairs(): array
    {
        $this->loadMissing('faqs');

        return $this->faqs
            ->map(fn (Faq $faq) => ['q' => $faq->question, 'a' => $faq->answer])
            ->values()
            ->all();
    }

    public function seoValue(string $key, mixed $fallback = null): mixed
    {
        $this->loadMissing('seo');

        $value = $this->seo?->{$key};

        return filled($value) ? $value : $fallback;
    }
}
