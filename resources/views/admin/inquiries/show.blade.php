@extends('admin.layout')
@section('title', 'Inquiry')
@section('content')
<a href="{{ route('admin.inquiries.index') }}" class="text-sm text-accent-deep">← Inquiries</a>
<h1 class="mt-3 text-2xl font-semibold">{{ $inquiry->name }}</h1>
<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <div class="admin-card space-y-2 text-sm">
        <p><span class="text-muted">Phone:</span> <a href="tel:{{ $inquiry->phone }}">{{ $inquiry->phone }}</a></p>
        <p><span class="text-muted">Email:</span> <a href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></p>
        <p><span class="text-muted">WhatsApp:</span> <a href="https://wa.me/{{ preg_replace('/\D+/', '', $inquiry->phone) }}" target="_blank">Message</a></p>
        <p><span class="text-muted">Type:</span> {{ $inquiry->project_type }}</p>
        <p><span class="text-muted">Service:</span> {{ $inquiry->service ?: '—' }}</p>
        <p><span class="text-muted">Location:</span> {{ $inquiry->location ?: '—' }}</p>
        <p><span class="text-muted">Plot:</span> {{ $inquiry->plot_size ?: '—' }}</p>
        <p><span class="text-muted">Preferred:</span> {{ $inquiry->preferred_contact }}</p>
        <p><span class="text-muted">Origin:</span> {{ $inquiry->form_origin }}</p>
        <p><span class="text-muted">Source:</span> {{ $inquiry->source_url ?: '—' }}</p>
        <p class="whitespace-pre-line border-t border-ink/10 pt-3">{{ $inquiry->message }}</p>
    </div>
    <form method="post" action="{{ route('admin.inquiries.update', $inquiry) }}" class="admin-card space-y-4">
        @csrf @method('PATCH')
        <div>
            <label class="admin-label">Status</label>
            <select class="admin-input" name="status">
                @foreach (['new','contacted','qualified','won','lost'] as $status)
                    <option value="{{ $status }}" @selected($inquiry->status===$status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="admin-label">Notes</label>
            <textarea class="admin-input min-h-32" name="notes">{{ old('notes', $inquiry->notes) }}</textarea>
        </div>
        <button class="admin-btn">Update inquiry</button>
    </form>
</div>
@endsection
