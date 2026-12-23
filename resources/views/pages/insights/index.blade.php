@extends('layouts.app')

@section('title', 'Insights | NAAS Developers')
@section('meta_description', 'Planning clarity for Islamabad construction — quotations, milestones, layouts, finishing and transparent builds from NAAS Developers.')

@section('content')
<section class="hero-stage">
    <div class="absolute inset-0 -z-10 hero-atmosphere"></div>
    <div class="container-naas py-20 sm:py-28">
        <p class="eyebrow text-accent">Insights</p>
        <h1 class="mt-4 heading-xl max-w-3xl text-paper">{{ \App\Support\Cms::visibleHeading('Construction insights') }}</h1>
        <p class="mt-5 max-w-xl text-mist/85">{{ \App\Support\Cms::leadCopy('Practical guidance on quotations, milestones, layouts and finishing — written for homeowners and commercial clients in Islamabad.') }}</p>
    </div>
</section>

<section class="section-y bg-paper">
    <div class="container-naas">
        @if ($categories->isNotEmpty())
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('insights.index') }}" class="rounded-sm border px-3 py-1.5 text-xs font-semibold uppercase tracking-wide {{ $category === '' ? 'border-ink bg-ink text-paper' : 'border-ink/15 text-ink/70 hover:border-ink/40' }}">All</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('insights.index', ['category' => $cat]) }}" class="rounded-sm border px-3 py-1.5 text-xs font-semibold uppercase tracking-wide {{ $category === $cat ? 'border-ink bg-ink text-paper' : 'border-ink/15 text-ink/70 hover:border-ink/40' }}">{{ $cat }}</a>
                @endforeach
            </div>
        @endif

        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <article class="flex flex-col border border-ink/10 bg-white p-6">
                    @if ($post->category)
                        <p class="text-xs font-semibold uppercase tracking-wider text-accent-deep">{{ $post->category }}</p>
                    @endif
                    <h2 class="mt-3 font-display text-xl font-bold leading-snug">
                        <a href="{{ route('insights.show', $post) }}" class="hover:text-accent-deep">{{ $post->title }}</a>
                    </h2>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-ink/70">{{ $post->excerpt }}</p>
                    <div class="mt-5 flex items-center justify-between gap-3 text-xs text-ink/50">
                        <time datetime="{{ optional($post->published_at)->toDateString() }}">{{ optional($post->published_at)->format('j M Y') }}</time>
                        <a href="{{ route('insights.show', $post) }}" class="link-accent">Read</a>
                    </div>
                </article>
            @empty
                <p class="col-span-full prose-naas">No insights published yet.</p>
            @endforelse
        </div>

        <div class="mt-10">{{ $posts->links() }}</div>
    </div>
</section>
@include('partials.cms-faqs')
@endsection

@push('head')
@include('partials.schema-breadcrumb', [
    'items' => [
        ['name' => 'Home', 'url' => route('home')],
        ['name' => 'Insights', 'url' => route('insights.index')],
    ],
])
@endpush
