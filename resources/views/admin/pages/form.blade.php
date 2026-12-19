@extends('admin.layout')
@section('title', $page->exists ? 'Edit page' : 'New page')
@section('content')
@php $content = old('content', $page->content ?? []); @endphp
<form id="page-form" method="post" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" data-unsaved-form>
    @csrf
    @if ($page->exists) @method('PUT') @endif
    <input type="hidden" name="type" value="{{ $page->type }}">
    @include('admin.partials.editor-start', [
        'heading' => $page->exists ? $page->title : 'New '.$page->type,
        'subheading' => $page->path,
        'formId' => 'page-form',
        'previewUrl' => $page->path ? url($page->path) : null,
    ])
    <div data-panel="content" class="space-y-5">
        <div class="admin-card grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2"><label class="admin-label">Admin title</label><input class="admin-input" name="title" value="{{ old('title', $page->title) }}" required></div>
            @unless ($page->is_system)
                <div><label class="admin-label">Slug</label><input class="admin-input" name="slug" value="{{ old('slug', $page->slug) }}"></div>
            @endunless
            <div><label class="admin-label">Hero title</label><input class="admin-input" name="hero_title" value="{{ old('hero_title', $content['hero_title'] ?? ($content['title'] ?? '')) }}"></div>
            <div class="sm:col-span-2"><label class="admin-label">Hero / excerpt</label><textarea class="admin-input min-h-20" name="hero_support">{{ old('hero_support', $content['hero_support'] ?? ($content['excerpt'] ?? '')) }}</textarea></div>
            <div class="sm:col-span-2"><label class="admin-label">Direct answer</label><textarea class="admin-input min-h-20" name="direct_answer">{{ old('direct_answer', $content['direct_answer'] ?? '') }}</textarea></div>
            <div class="sm:col-span-2"><label class="admin-label">Body</label><textarea class="admin-input min-h-40" name="body">{{ old('body', $content['body'] ?? '') }}</textarea></div>
            <label class="text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published ?? true))> Published</label>
        </div>
        <div class="admin-card space-y-4">
            <h2 class="font-semibold">Sections</h2>
            @foreach (($content['sections'] ?? [['h' => '', 'p' => '']]) as $i => $section)
                <div class="grid gap-2">
                    <input class="admin-input" name="sections[{{ $i }}][h]" value="{{ $section['h'] ?? '' }}" placeholder="Heading">
                    <textarea class="admin-input min-h-20" name="sections[{{ $i }}][p]" placeholder="Paragraph">{{ $section['p'] ?? '' }}</textarea>
                </div>
            @endforeach
            <div class="grid gap-2">
                <input class="admin-input" name="sections[99][h]" placeholder="Add another heading">
                <textarea class="admin-input min-h-20" name="sections[99][p]" placeholder="Add another paragraph"></textarea>
            </div>
        </div>
        <div class="admin-card">
            <label class="admin-label">Advanced content JSON</label>
            <p class="mb-2 text-xs text-muted">Use this for tables, cost bands, glossary terms and other structured fields.</p>
            <textarea class="admin-input min-h-48 font-mono text-xs" name="content_json">{{ old('content_json', json_encode($page->content ?? new stdClass(), JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)) }}</textarea>
        </div>
    </div>
    <div data-panel="faqs" class="hidden">@include('admin.partials.faqs-tab', ['record' => $page])</div>
    <div data-panel="seo" class="hidden admin-card">@include('admin.partials.seo-tab', ['record' => $page])</div>
    <div data-panel="audit" class="hidden">@include('admin.partials.audit-tab', ['record' => $page])</div>
    @include('admin.partials.editor-end')
</form>
@if ($page->exists && ! $page->is_system)
    <form method="post" action="{{ route('admin.pages.destroy', $page) }}" class="mt-6" onsubmit="return confirm('Delete this page?')">
        @csrf @method('DELETE')
        <button class="text-sm text-red-700">Delete page</button>
    </form>
@endif
@endsection
