<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $site = $site ?? \App\Support\SiteSettings::all();
        $cmsSeo = $seo ?? \App\Support\SeoPresenter::fromCurrentRequest();
        if (! $cmsSeo && isset($page) && $page instanceof \App\Models\Page) {
            $cmsSeo = \App\Support\SeoPresenter::fromModel($page);
        } elseif (! $cmsSeo && request()->routeIs('projects.show') && isset($project) && $project instanceof \App\Models\Project) {
            $cmsSeo = \App\Support\SeoPresenter::fromModel($project, ['title' => $project->seo_title ?: $project->title, 'description' => $project->seo_description ?: $project->summary]);
        } elseif (! $cmsSeo && request()->routeIs('insights.show') && isset($post) && $post instanceof \App\Models\Post) {
            $cmsSeo = \App\Support\SeoPresenter::fromModel($post, ['title' => $post->seo_title ?: $post->title, 'description' => $post->seo_description ?: $post->excerpt, 'og_type' => 'article']);
        } elseif (! $cmsSeo && request()->routeIs('villas.show') && isset($villa) && $villa instanceof \App\Models\Villa) {
            $cmsSeo = \App\Support\SeoPresenter::fromModel($villa, ['title' => $villa->seo_title ?: $villa->title, 'description' => $villa->seo_description ?: $villa->summary]);
        }
        $ogImage = $cmsSeo['og_image'] ?? \App\Support\SiteSettings::ogImageUrl();
        $ogIsDefault = str_contains($ogImage, '/images/og-default.jpg') || str_ends_with($ogImage, 'images/og-default.jpg');
    @endphp
    @if (!empty($site['gsc_verification']))
        <meta name="google-site-verification" content="{{ $site['gsc_verification'] }}" />
    @endif
    @include('partials.brand-icons')
    <meta name="theme-color" content="#1c2b24">
    <meta name="format-detection" content="telephone=yes">
    <title>{{ $cmsSeo['title'] ?? trim($__env->yieldContent('title', config('app.name').' | Luxury Construction in Islamabad')) }}</title>
    <meta name="description" content="{{ $cmsSeo['description'] ?? trim($__env->yieldContent('meta_description', $site['seo_default_description'] ?? '')) }}">
    <meta name="robots" content="@hasSection('robots')@yield('robots')@else{{ $cmsSeo['robots'] ?? ($site['seo_default_robots'] ?? 'index,follow') }}@endif">
    <link rel="canonical" href="{{ $cmsSeo['canonical'] ?? trim($__env->yieldContent('canonical', url()->current())) }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">
    <link rel="alternate" type="text/plain" title="LLM overview" href="{{ url('/llms.txt') }}">
    <meta property="og:title" content="{{ $cmsSeo['og_title'] ?? trim($__env->yieldContent('title', config('app.name'))) }}">
    <meta property="og:description" content="{{ $cmsSeo['og_description'] ?? trim($__env->yieldContent('meta_description', $site['seo_default_description'] ?? '')) }}">
    <meta property="og:type" content="{{ $cmsSeo['og_type'] ?? trim($__env->yieldContent('og_type', 'website')) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $site['site_name'] ?? 'NAAS Developers' }}">
    <meta property="og:locale" content="en_PK">
    @hasSection('og_image')
        <meta property="og:image" content="@yield('og_image')">
    @else
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:image:secure_url" content="{{ $ogImage }}">
        <meta property="og:image:alt" content="NAAS Developers residential towers above a commercial podium in Islamabad">
        @if ($ogIsDefault)
            <meta property="og:image:type" content="image/jpeg">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
        @endif
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $cmsSeo['og_title'] ?? trim($__env->yieldContent('title', config('app.name'))) }}">
    <meta name="twitter:description" content="{{ $cmsSeo['og_description'] ?? trim($__env->yieldContent('meta_description', $site['seo_default_description'] ?? '')) }}">
    <meta name="twitter:image" content="@hasSection('og_image')@yield('og_image')@else{{ $ogImage }}@endif">
    <link rel="preload" href="{{ Illuminate\Support\Facades\Vite::asset('node_modules/@fontsource/selawik/files/selawik-latin-400-normal.woff2') }}?v=20261223" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ Illuminate\Support\Facades\Vite::asset('node_modules/@fontsource/selawik/files/selawik-latin-600-normal.woff2') }}?v=20261223" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.analytics')
    @stack('head')
    @include('partials.schema-organization')
    @include('partials.schema-website')
</head>
<body class="flex min-h-screen flex-col bg-paper text-charcoal">
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:bg-accent focus:px-4 focus:py-2 focus:text-white">Skip to content</a>
    @include('partials.header')
    <main id="main" class="flex-1">
        @yield('content')
    </main>
    @include('partials.footer')
    @include('partials.whatsapp-fab')
</body>
</html>
