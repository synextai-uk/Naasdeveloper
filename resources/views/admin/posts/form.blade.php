@extends('admin.layout')
@section('title', $post->exists ? 'Edit insight' : 'New insight')
@section('content')
<form id="post-form" method="post" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" data-unsaved-form>
    @csrf
    @if ($post->exists) @method('PUT') @endif
    @include('admin.partials.editor-start', [
        'heading' => $post->exists ? 'Edit insight' : 'New insight',
        'formId' => 'post-form',
        'previewUrl' => $post->exists ? route('insights.show', $post) : null,
    ])
    <div data-panel="content" class="admin-card grid gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2"><label class="admin-label">Title</label><input class="admin-input" name="title" value="{{ old('title', $post->title) }}" required></div>
        <div><label class="admin-label">Slug</label><input class="admin-input" name="slug" value="{{ old('slug', $post->slug) }}"></div>
        <div><label class="admin-label">Category</label><input class="admin-input" name="category" value="{{ old('category', $post->category) }}"></div>
        <div class="sm:col-span-2"><label class="admin-label">Excerpt</label><textarea class="admin-input min-h-20" name="excerpt" required>{{ old('excerpt', $post->excerpt) }}</textarea></div>
        <div class="sm:col-span-2"><label class="admin-label">Body</label><textarea class="admin-input min-h-48" name="body" required>{{ old('body', $post->body) }}</textarea></div>
        <div><label class="admin-label">Cover</label><input class="admin-input" type="file" name="cover" accept="image/*"></div>
        <div><label class="admin-label">Cover alt</label><input class="admin-input" name="cover_alt" value="{{ old('cover_alt', $post->cover_alt) }}"></div>
        <div><label class="admin-label">Related service slug</label><input class="admin-input" name="related_service_slug" value="{{ old('related_service_slug', $post->related_service_slug) }}"></div>
        <div><label class="admin-label">Related project slug</label><input class="admin-input" name="related_project_slug" value="{{ old('related_project_slug', $post->related_project_slug) }}"></div>
        <div><label class="admin-label">Published at</label><input class="admin-input" type="datetime-local" name="published_at" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}"></div>
        <label class="text-sm self-end"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $post->is_published))> Published</label>
    </div>
    <div data-panel="faqs" class="hidden">@include('admin.partials.faqs-tab', ['record' => $post])</div>
    <div data-panel="seo" class="hidden admin-card">@include('admin.partials.seo-tab', ['record' => $post])</div>
    <div data-panel="audit" class="hidden">@include('admin.partials.audit-tab', ['record' => $post])</div>
    @include('admin.partials.editor-end')
</form>
@endsection
