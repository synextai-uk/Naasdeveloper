@php
$article = [
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $post->title,
    'description' => $post->excerpt,
    'datePublished' => optional($post->published_at)?->toIso8601String(),
    'dateModified' => optional($post->updated_at)?->toIso8601String(),
    'author' => [
        '@type' => 'Organization',
        'name' => 'NAAS Developers',
    ],
    'publisher' => [
        '@type' => 'Organization',
        'name' => 'NAAS Developers',
        'url' => config('app.url'),
    ],
    'mainEntityOfPage' => route('insights.show', $post),
];
@endphp
<script type="application/ld+json">{!! json_encode($article, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
