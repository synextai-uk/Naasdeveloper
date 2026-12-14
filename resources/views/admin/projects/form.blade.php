@extends('admin.layout')

@section('title', $project->exists ? 'Edit project' : 'New project')

@section('content')
<h1 class="font-display text-3xl font-bold">{{ $project->exists ? 'Edit project' : 'New project' }}</h1>

<form method="post" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="mt-8 max-w-3xl space-y-5">
    @csrf
    @if ($project->exists) @method('PUT') @endif

    <div>
        <label class="label-naas" for="title">Title</label>
        <input class="input-naas" name="title" id="title" value="{{ old('title', $project->title) }}" required>
        @error('title') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label-naas" for="slug">Slug</label>
            <input class="input-naas" name="slug" id="slug" value="{{ old('slug', $project->slug) }}">
        </div>
        <div>
            <label class="label-naas" for="type">Type</label>
            <select class="input-naas" name="type" id="type" required>
                <option value="residential" @selected(old('type', $project->type) === 'residential')>Residential</option>
                <option value="commercial" @selected(old('type', $project->type) === 'commercial')>Commercial</option>
            </select>
        </div>
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label-naas" for="location">Location</label>
            <input class="input-naas" name="location" id="location" value="{{ old('location', $project->location) }}" required>
        </div>
        <div>
            <label class="label-naas" for="size">Size</label>
            <input class="input-naas" name="size" id="size" value="{{ old('size', $project->size) }}">
        </div>
    </div>
    <div>
        <label class="label-naas" for="summary">Summary</label>
        <textarea class="input-naas min-h-24" name="summary" id="summary" required>{{ old('summary', $project->summary) }}</textarea>
    </div>
    <div>
        <label class="label-naas" for="body">Body</label>
        <textarea class="input-naas min-h-32" name="body" id="body">{{ old('body', $project->body) }}</textarea>
    </div>
    <div>
        <label class="label-naas" for="scope_tags_text">Scope tags (comma-separated)</label>
        <input class="input-naas" name="scope_tags_text" id="scope_tags_text" value="{{ old('scope_tags_text', collect($project->scope_tags)->implode(', ')) }}">
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label-naas" for="sort_order">Sort order</label>
            <input class="input-naas" type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}">
        </div>
        <div class="flex flex-col justify-end gap-2 pb-1 text-sm">
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published))> Published</label>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))> Featured on home</label>
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_placeholder_media" value="1" @checked(old('is_placeholder_media', $project->is_placeholder_media ?? true))> Placeholder media</label>
        </div>
    </div>
    <div>
        <label class="label-naas" for="seo_title">SEO title</label>
        <input class="input-naas" name="seo_title" id="seo_title" value="{{ old('seo_title', $project->seo_title) }}">
    </div>
    <div>
        <label class="label-naas" for="seo_description">SEO description</label>
        <textarea class="input-naas" name="seo_description" id="seo_description">{{ old('seo_description', $project->seo_description) }}</textarea>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="btn-ink">Save</button>
        <a href="{{ route('admin.projects.index') }}" class="btn-ghost">Cancel</a>
        @if ($project->exists)
            <button form="delete-project" type="submit" class="btn-ghost text-red-700" onclick="return confirm('Delete this project?')">Delete</button>
        @endif
    </div>
</form>

@if ($project->exists)
    <form id="delete-project" method="post" action="{{ route('admin.projects.destroy', $project) }}" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endif
@endsection
