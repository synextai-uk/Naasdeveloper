@extends('admin.layout')

@section('title', $post->exists ? 'Edit insight' : 'New insight')

@section('content')
<h1 class="font-display text-3xl font-bold">{{ $post->exists ? 'Edit insight' : 'New insight' }}</h1>

<form method="post" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="mt-8 max-w-3xl space-y-5">
    @csrf
    @if ($post->exists) @method('PUT') @endif

    <div>
        <label class="label-naas" for="title">Title</label>
        <input class="input-naas" name="title" id="title" value="{{ old('title', $post->title) }}" required>
        @error('title') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label-naas" for="slug">Slug</label>
            <input class="input-naas" name="slug" id="slug" value="{{ old('slug', $post->slug) }}">
        </div>
        <div>
            <label class="label-naas" for="category">Category</label>
            <input class="input-naas" name="category" id="category" value="{{ old('category', $post->category) }}" placeholder="Planning, Finishing, Process…">
        </div>
    </div>

    <div>
        <label class="label-naas" for="excerpt">Excerpt</label>
        <textarea class="input-naas min-h-20" name="excerpt" id="excerpt" required>{{ old('excerpt', $post->excerpt) }}</textarea>
        @error('excerpt') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="label-naas" for="body">Body (paragraphs separated by blank lines)</label>
        <textarea class="input-naas min-h-48" name="body" id="body" required>{{ old('body', $post->body) }}</textarea>
        @error('body') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label-naas" for="related_service_slug">Related service slug</label>
            <input class="input-naas" name="related_service_slug" id="related_service_slug" value="{{ old('related_service_slug', $post->related_service_slug) }}" placeholder="complete-construction">
        </div>
        <div>
            <label class="label-naas" for="related_project_slug">Related project slug</label>
            <input class="input-naas" name="related_project_slug" id="related_project_slug" value="{{ old('related_project_slug', $post->related_project_slug) }}" placeholder="bahria-enclave-residence">
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label-naas" for="published_at">Published at</label>
            <input class="input-naas" type="datetime-local" name="published_at" id="published_at" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}">
        </div>
        <div>
            <label class="label-naas" for="sort_order">Sort order</label>
            <input class="input-naas" type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $post->sort_order ?? 0) }}">
        </div>
    </div>

    <div class="flex items-center gap-2 text-sm">
        <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))> Published</label>
    </div>

    <div>
        <label class="label-naas" for="seo_title">SEO title</label>
        <input class="input-naas" name="seo_title" id="seo_title" value="{{ old('seo_title', $post->seo_title) }}">
    </div>
    <div>
        <label class="label-naas" for="seo_description">SEO description</label>
        <textarea class="input-naas" name="seo_description" id="seo_description">{{ old('seo_description', $post->seo_description) }}</textarea>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="btn-ink">Save</button>
        <a href="{{ route('admin.posts.index') }}" class="btn-ghost">Cancel</a>
        @if ($post->exists)
            <button form="delete-post" type="submit" class="btn-ghost text-red-700" onclick="return confirm('Delete this insight?')">Delete</button>
        @endif
    </div>
</form>

@if ($post->exists)
    <form id="delete-post" method="post" action="{{ route('admin.posts.destroy', $post) }}" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endif
@endsection
