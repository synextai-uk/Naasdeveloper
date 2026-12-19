@extends('admin.layout')
@section('title', 'Media')
@section('content')
<h1 class="text-2xl font-semibold">Media</h1>
<form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="admin-card mt-6 grid gap-3 sm:grid-cols-[1fr_1fr_auto]">
    @csrf
    <input class="admin-input" type="file" name="file" accept="image/*" required>
    <input class="admin-input" name="alt" placeholder="Alt text">
    <button class="admin-btn">Upload</button>
</form>
<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ($media as $item)
        <div class="admin-card">
            <img src="{{ $item->url() }}" alt="{{ $item->alt }}" class="h-32 w-full object-cover">
            <form method="post" action="{{ route('admin.media.update', $item) }}" class="mt-3 space-y-2">
                @csrf @method('PATCH')
                <input class="admin-input" name="alt" value="{{ $item->alt }}">
                <button class="admin-btn-ghost w-full">Save alt</button>
            </form>
            <form method="post" action="{{ route('admin.media.destroy', $item) }}" class="mt-2" onsubmit="return confirm('Delete this file?')">
                @csrf @method('DELETE')
                <button class="text-xs text-red-700">Delete</button>
            </form>
        </div>
    @endforeach
</div>
<div class="mt-4">{{ $media->links() }}</div>
@endsection
