@php
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'WebSite',
    '@id' => rtrim(config('app.url'), '/').'/#website',
    'name' => \App\Support\SiteSettings::get('site_name', 'NAAS Developers'),
    'url' => config('app.url'),
    'inLanguage' => 'en-PK',
    'publisher' => [
        '@id' => rtrim(config('app.url'), '/').'/#organization',
    ],
];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
