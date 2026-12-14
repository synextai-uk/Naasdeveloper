@extends('admin.layout')

@section('title', $villa->exists ? 'Edit villa' : 'New villa')

@section('content')
<h1 class="font-display text-3xl font-bold">{{ $villa->exists ? 'Edit villa' : 'New villa' }}</h1>

<form method="post" action="{{ $villa->exists ? route('admin.villas.update', $villa) : route('admin.villas.store') }}" class="mt-8 max-w-3xl space-y-5" enctype="multipart/form-data">
    @csrf
    @if ($villa->exists) @method('PUT') @endif

    <div>
        <label class="label-naas" for="title">Title</label>
        <input class="input-naas" name="title" id="title" value="{{ old('title', $villa->title) }}" required>
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label-naas" for="slug">Slug</label>
            <input class="input-naas" name="slug" id="slug" value="{{ old('slug', $villa->slug) }}">
        </div>
        <div>
            <label class="label-naas" for="status">Status</label>
            <select class="input-naas" name="status" id="status" required>
                @foreach (['coming_soon' => 'Coming soon', 'available' => 'Available', 'reserved' => 'Reserved', 'sold' => 'Sold'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $villa->status) === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label-naas" for="location">Location</label>
            <input class="input-naas" name="location" id="location" value="{{ old('location', $villa->location) }}" required>
        </div>
        <div>
            <label class="label-naas" for="plot_size">Plot size</label>
            <input class="input-naas" name="plot_size" id="plot_size" value="{{ old('plot_size', $villa->plot_size) }}">
        </div>
    </div>
    <div class="grid gap-5 sm:grid-cols-3">
        <div>
            <label class="label-naas" for="beds">Beds</label>
            <input class="input-naas" type="number" name="beds" id="beds" value="{{ old('beds', $villa->beds) }}">
        </div>
        <div>
            <label class="label-naas" for="baths">Baths</label>
            <input class="input-naas" type="number" name="baths" id="baths" value="{{ old('baths', $villa->baths) }}">
        </div>
        <div>
            <label class="label-naas" for="price_note">Price note</label>
            <input class="input-naas" name="price_note" id="price_note" value="{{ old('price_note', $villa->price_note) }}" placeholder="On request">
        </div>
    </div>
    <div>
        <label class="label-naas" for="summary">Summary</label>
        <textarea class="input-naas min-h-24" name="summary" id="summary" required>{{ old('summary', $villa->summary) }}</textarea>
    </div>
    <div>
        <label class="label-naas" for="body">Body</label>
        <textarea class="input-naas min-h-32" name="body" id="body">{{ old('body', $villa->body) }}</textarea>
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label-naas" for="sort_order">Sort order</label>
            <input class="input-naas" type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $villa->sort_order ?? 0) }}">
        </div>
        <div class="flex items-end pb-1 text-sm">
            <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $villa->is_published))> Published (shows in nav)</label>
        </div>
    </div>
    <div>
        <label class="label-naas" for="cover">Cover image</label>
        <input class="input-naas" type="file" name="cover" id="cover" accept="image/*">
        @if ($villa->cover_path)
            <div class="mt-3 flex items-center gap-4">
                <img src="{{ asset('storage/'.$villa->cover_path) }}" alt="" class="h-20 w-32 object-cover border border-ink/10">
                <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" name="remove_cover" value="1"> Remove cover</label>
            </div>
        @endif
    </div>
    <div>
        <label class="label-naas" for="seo_title">SEO title</label>
        <input class="input-naas" name="seo_title" id="seo_title" value="{{ old('seo_title', $villa->seo_title) }}">
    </div>
    <div>
        <label class="label-naas" for="seo_description">SEO description</label>
        <textarea class="input-naas" name="seo_description" id="seo_description">{{ old('seo_description', $villa->seo_description) }}</textarea>
    </div>

    <div class="flex flex-wrap gap-3">
        <button type="submit" class="btn-ink">Save</button>
        <a href="{{ route('admin.villas.index') }}" class="btn-ghost">Cancel</a>
        @if ($villa->exists)
            <button form="delete-villa" type="submit" class="btn-ghost text-red-700" onclick="return confirm('Delete this villa?')">Delete</button>
        @endif
    </div>
</form>

@if ($villa->exists)
    <form id="delete-villa" method="post" action="{{ route('admin.villas.destroy', $villa) }}" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endif
@endsection