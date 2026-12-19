@extends('admin.layout')
@section('title', $service->exists ? 'Edit service' : 'New service')
@section('content')
<form id="service-form" method="post" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" enctype="multipart/form-data" data-unsaved-form>
    @csrf
    @if ($service->exists) @method('PUT') @endif
    @include('admin.partials.editor-start', [
        'heading' => $service->exists ? 'Edit service' : 'New service',
        'formId' => 'service-form',
        'previewUrl' => $service->exists ? route('services.show', $service->slug) : null,
    ])
    <div data-panel="content" class="admin-card grid gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2"><label class="admin-label">Title</label><input class="admin-input" name="title" value="{{ old('title', $service->title) }}" required></div>
        <div><label class="admin-label">Nav label</label><input class="admin-input" name="nav" value="{{ old('nav', $service->nav) }}"></div>
        <div><label class="admin-label">Slug</label><input class="admin-input" name="slug" value="{{ old('slug', $service->slug) }}"></div>
        <div class="sm:col-span-2"><label class="admin-label">Excerpt</label><textarea class="admin-input min-h-20" name="excerpt" required>{{ old('excerpt', $service->excerpt) }}</textarea></div>
        <div class="sm:col-span-2"><label class="admin-label">Who it is for</label><textarea class="admin-input min-h-20" name="who">{{ old('who', $service->who) }}</textarea></div>
        <div class="sm:col-span-2"><label class="admin-label">Body</label><textarea class="admin-input min-h-32" name="body">{{ old('body', $service->body) }}</textarea></div>
        <div><label class="admin-label">Inclusions (one per line)</label><textarea class="admin-input min-h-32" name="inclusions_text">{{ old('inclusions_text', collect($service->inclusions)->implode("\n")) }}</textarea></div>
        <div><label class="admin-label">Outcomes (one per line)</label><textarea class="admin-input min-h-32" name="outcomes_text">{{ old('outcomes_text', collect($service->outcomes)->implode("\n")) }}</textarea></div>
        <div class="sm:col-span-2"><label class="admin-label">Process fit</label><input class="admin-input" name="process_fit" value="{{ old('process_fit', $service->process_fit) }}"></div>
        <div><label class="admin-label">Cover</label><input class="admin-input" type="file" name="cover" accept="image/*"></div>
        <div><label class="admin-label">Sort order</label><input class="admin-input" type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}"></div>
        <label class="text-sm"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $service->is_published ?? true))> Published</label>
    </div>
    <div data-panel="faqs" class="hidden">@include('admin.partials.faqs-tab', ['record' => $service])</div>
    <div data-panel="seo" class="hidden admin-card">@include('admin.partials.seo-tab', ['record' => $service])</div>
    <div data-panel="audit" class="hidden">@include('admin.partials.audit-tab', ['record' => $service])</div>
    @include('admin.partials.editor-end')
</form>
@if ($service->exists)
    <form method="post" action="{{ route('admin.services.destroy', $service) }}" class="mt-6" onsubmit="return confirm('Delete this service?')">
        @csrf @method('DELETE')
        <button class="text-sm text-red-700">Delete service</button>
    </form>
@endif
@endsection
