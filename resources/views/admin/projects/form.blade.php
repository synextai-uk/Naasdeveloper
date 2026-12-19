@extends('admin.layout')
@section('title', $project->exists ? 'Edit project' : 'New project')
@section('content')
<form id="project-form" method="post" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" enctype="multipart/form-data" data-unsaved-form>
    @csrf
    @if ($project->exists) @method('PUT') @endif
    @include('admin.partials.editor-start', [
        'heading' => $project->exists ? 'Edit project' : 'New project',
        'formId' => 'project-form',
        'previewUrl' => $project->exists ? route('projects.show', $project) : null,
    ])
    <div data-panel="content" class="space-y-5">
        <div class="admin-card grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2"><label class="admin-label">Title</label><input class="admin-input" name="title" value="{{ old('title', $project->title) }}" required></div>
            <div><label class="admin-label">Slug</label><input class="admin-input" name="slug" value="{{ old('slug', $project->slug) }}"></div>
            <div><label class="admin-label">Type</label>
                <select class="admin-input" name="type">
                    <option value="residential" @selected(old('type', $project->type)==='residential')>Residential</option>
                    <option value="commercial" @selected(old('type', $project->type)==='commercial')>Commercial</option>
                </select>
            </div>
            <div><label class="admin-label">Location</label><input class="admin-input" name="location" value="{{ old('location', $project->location) }}" required></div>
            <div><label class="admin-label">Size</label><input class="admin-input" name="size" value="{{ old('size', $project->size) }}"></div>
            <div class="sm:col-span-2"><label class="admin-label">Summary</label><textarea class="admin-input min-h-24" name="summary" required>{{ old('summary', $project->summary) }}</textarea></div>
            <div class="sm:col-span-2"><label class="admin-label">Body</label><textarea class="admin-input min-h-40" name="body">{{ old('body', $project->body) }}</textarea></div>
            <div class="sm:col-span-2"><label class="admin-label">Scope tags</label><input class="admin-input" name="scope_tags_text" value="{{ old('scope_tags_text', collect($project->scope_tags)->implode(', ')) }}"></div>
            <div><label class="admin-label">Cover image</label><input class="admin-input" type="file" name="cover" accept="image/*"></div>
            <div><label class="admin-label">Gallery</label><input class="admin-input" type="file" name="gallery[]" accept="image/*" multiple></div>
            <div><label class="admin-label">Sort order</label><input class="admin-input" type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}"></div>
            <div class="flex flex-col justify-end gap-2 text-sm">
                <label><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published))> Published</label>
                <label><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))> Featured on home</label>
            </div>
        </div>
        @if ($project->exists && $project->images->isNotEmpty())
            <div class="admin-card grid gap-3 sm:grid-cols-3">
                @foreach ($project->images as $image)
                    <label class="block text-xs"><img src="{{ asset('storage/'.$image->path) }}" alt="" class="mb-2 h-24 w-full object-cover"><input type="checkbox" name="remove_images[]" value="{{ $image->id }}"> Remove</label>
                @endforeach
            </div>
        @endif
    </div>
    <div data-panel="faqs" class="hidden">@include('admin.partials.faqs-tab', ['record' => $project])</div>
    <div data-panel="seo" class="hidden admin-card">@include('admin.partials.seo-tab', ['record' => $project])</div>
    <div data-panel="audit" class="hidden">@include('admin.partials.audit-tab', ['record' => $project])</div>
    @include('admin.partials.editor-end')
</form>
@if ($project->exists)
    <form method="post" action="{{ route('admin.projects.destroy', $project) }}" class="mt-6" onsubmit="return confirm('Delete this project?')">
        @csrf @method('DELETE')
        <button class="text-sm text-red-700">Delete project</button>
    </form>
@endif
@endsection
