@extends('admin.layout')
@section('title', 'Tour request')
@section('content')
<a href="{{ route('admin.tours.index') }}" class="text-sm text-accent-deep">← Tour Data</a>
<h1 class="mt-3 text-2xl font-semibold">{{ $tour->name }}</h1>
<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div class="admin-card space-y-2 text-sm">
        <p><span class="text-muted">Phone:</span> {{ $tour->phone }}</p>
        <p><span class="text-muted">Email:</span> {{ $tour->email }}</p>
        <p><span class="text-muted">Intent:</span> {{ $tour->intentLabel() }}</p>
        <p><span class="text-muted">Preferred slot:</span> {{ $tour->preferred_slot ?: '—' }}</p>
        <p><span class="text-muted">Attendees:</span> {{ $tour->attendees ?: '—' }}</p>
        <p><span class="text-muted">Project type:</span> {{ $tour->project_type ?: '—' }}</p>
        <p><span class="text-muted">Location:</span> {{ $tour->location ?: '—' }}</p>
        <p><span class="text-muted">Plot:</span> {{ $tour->plot_size ?: '—' }}</p>
        <p><span class="text-muted">Service:</span> {{ $tour->service ?: '—' }}</p>
        <p class="whitespace-pre-line border-t border-ink/10 pt-3">{{ $tour->message }}</p>
    </div>
    <form method="post" action="{{ route('admin.tours.update', $tour) }}" class="admin-card space-y-4">
        @csrf @method('PATCH')
        <div>
            <label class="admin-label">Status</label>
            <select class="admin-input" name="status">
                @foreach (['new','confirmed','completed','cancelled'] as $status)
                    <option value="{{ $status }}" @selected($tour->status===$status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="admin-label">Confirmed slot</label>
            <input class="admin-input" name="confirmed_slot" value="{{ old('confirmed_slot', $tour->confirmed_slot) }}">
        </div>
        <div>
            <label class="admin-label">Notes</label>
            <textarea class="admin-input min-h-32" name="notes">{{ old('notes', $tour->notes) }}</textarea>
        </div>
        <button class="admin-btn">Update tour</button>
    </form>
</div>
@endsection
