<?php

namespace App\Support;

use App\Models\Page;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Villa;
use Illuminate\Database\Eloquent\Model;

class SeoAuditProfile
{
    /** @return array<string, mixed> */
    public static function extra(Model $model): array
    {
        if ($model instanceof Page) {
            $content = $model->content ?? [];
            $body = collect($content)->flatten()->filter(fn ($v) => is_string($v))->implode(' ');

            return [
                'body' => $body,
                'h1' => $model->seoValue('h1') ?: ($content['hero_title'] ?? $model->title),
                'canonical' => $model->publicUrl(),
                'money_page' => in_array($model->key, ['home', 'contact', 'tour', 'costs-index', 'services-index'], true) || in_array($model->type, ['cost', 'location'], true),
                'min_words' => in_array($model->group, ['legal'], true) ? 80 : 120,
                'has_image' => true,
                'alts_ok' => true,
                'internal_links' => 2,
            ];
        }

        if ($model instanceof Project) {
            return [
                'body' => trim(($model->summary ?? '').' '.($model->body ?? '')),
                'has_image' => $model->hasRealMedia(),
                'alts_ok' => $model->hasRealMedia(),
                'money_page' => true,
                'min_words' => 80,
                'canonical' => url('/projects/'.$model->slug),
                'internal_links' => 2,
            ];
        }

        if ($model instanceof Service) {
            return [
                'body' => trim(($model->excerpt ?? '').' '.($model->who ?? '').' '.($model->body ?? '').' '.implode(' ', $model->inclusions ?? [])),
                'has_image' => filled($model->cover_path),
                'money_page' => true,
                'min_words' => 80,
                'canonical' => url('/services/'.$model->slug),
                'internal_links' => 2,
                'schema_type' => 'Service',
            ];
        }

        if ($model instanceof Post) {
            return [
                'body' => trim(($model->excerpt ?? '').' '.($model->body ?? '')),
                'has_image' => filled($model->cover_path),
                'money_page' => false,
                'min_words' => 150,
                'canonical' => url('/insights/'.$model->slug),
                'schema_type' => 'Article',
                'internal_links' => 2,
            ];
        }

        if ($model instanceof Villa) {
            return [
                'body' => trim(($model->summary ?? '').' '.($model->body ?? '')),
                'has_image' => filled($model->cover_path),
                'min_words' => 60,
                'canonical' => url('/villas/'.$model->slug),
                'internal_links' => 2,
            ];
        }

        return [];
    }

    public static function moneyPage(Model $model): bool
    {
        return (bool) (self::extra($model)['money_page'] ?? false);
    }

    public static function minWords(Model $model): int
    {
        return (int) (self::extra($model)['min_words'] ?? 120);
    }
}
