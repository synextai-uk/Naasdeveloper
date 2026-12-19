@extends('admin.layout')
@section('title', $villa->exists ? 'Edit villa' : 'New villa')
@section('content')
<form id="villa-form" method="post" action="{{ $villa->exists ? route('admin.villas.update', $villa) : route('admin.villas.store') }}" enctype="multipart/form-data" data-unsaved-form>
    @csrf
    @if ($villa->exists) @method('PUT') @endif
    @include('admin.partials.editor-start', [
        'heading' => $villa->exists ? 'Edit villa' : 'New villa',
        'formId' => 'villa-form',
        'previewUrl' => $villa->exists && $villa->is_published ? route('villas.show', $villa) : null,
    ])
    <div data-panel="content" class="admin-card grid gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2"><label class="admin-label">Title</label><input class="admin-input" name="title" value="{{ old('title', $villa->title) }}" required></div>
        <div><label class="admin-label">Slug</label><input class="admin-input" name="slug" value="{{ old('slug', $villa->slug) }}"></div>
        <div><label class="admin-label">Status</label>
            <select class="admin-input" name="status">
                @foreach (['coming_soon' => 'Coming soon', 'available' => 'Available', 'reserved' => 'Reserved', 'sold' => 'Sold'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $villa->status)===$value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div><label class="admin-label">Location</label><input class="admin-input" name="location" value="{{ old('location', $villa->location) }}" required></div>
        <div><label class="admin-label">Plot size</label><input class="admin-input" name="plot_size" value="{{ old('plot_size', $villa->plot_size) }}"></div>
        <div><label class="admin-label">Beds</label><input class="admin-input" type="number" name="beds" value="{{ old('beds', $villa->beds) }}"></div>
        <div><label class="admin-label">Baths</label><input class="admin-input" type="number" name="baths" value="{{ old('baths', $villa->baths) }}"></div>
        <div class="sm:col-span-2"><label class="admin-label">Price note</label><input class="admin-input" name="price_note" value="{{ old('price_note', $villa->price_note) }}"></div>
        <div class="sm:col-span-2"><label class="admin-label">Summary</label><textarea class="admin-input min-h-24" name="summary" required>{{ old('summary', $villa->summary) }}</textarea></div>
        <div class="sm:col-span-2"><label class="admin-label">Body</label><textarea class="admin-input min-h-32" name="body">{{ old('body', $villa->body) }}</textarea></div>
        <div><label class="admin-label">Cover</label><input class="admin-input" type="file" name="cover" accept="image/*"></div>
        <label class="text-sm self-end"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $villa->is_published))> Published</label>
    </div>
    <div data-panel="faqs" class="hidden">@include('admin.partials.faqs-tab', ['record' => $villa])</div>
    <div data-panel="seo" class="hidden admin-card">@include('admin.partials.seo-tab', ['record' => $villa])</div>
    <div data-panel="audit" class="hidden">@include('admin.partials.audit-tab', ['record' => $villa])</div>
    @include('admin.partials.editor-end')
</form>
@endsection
