@extends('admin.layout')

@section('title', 'Lead — '.$lead->name)

@section('content')
<a href="{{ route('admin.leads.index') }}" class="text-sm link-accent">← Back to leads</a>
<h1 class="mt-4 font-display text-3xl font-bold">{{ $lead->name }}</h1>

<div class="mt-8 grid gap-8 lg:grid-cols-2">
    <div class="space-y-3 border border-ink/10 bg-white p-6 text-sm">
        <p><span class="text-ink/50">Phone:</span> <a class="link-accent" href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a></p>
        <p><span class="text-ink/50">Email:</span> <a class="link-accent" href="mailto:{{ $lead->email }}">{{ $lead->email }}</a></p>
        <p><span class="text-ink/50">Type:</span> {{ $lead->project_type }}</p>
        <p><span class="text-ink/50">Service:</span> {{ $lead->service ?: '—' }}</p>
        <p><span class="text-ink/50">Location:</span> {{ $lead->location ?: '—' }}</p>
        <p><span class="text-ink/50">Plot:</span> {{ $lead->plot_size ?: '—' }}</p>
        <p><span class="text-ink/50">Preferred:</span> {{ $lead->preferred_contact }}</p>
        <p><span class="text-ink/50">Source:</span> {{ $lead->source_url ?: '—' }}</p>
        <div class="border-t border-ink/10 pt-4">
            <p class="text-ink/50">Message</p>
            <p class="mt-2 whitespace-pre-line">{{ $lead->message }}</p>
        </div>
    </div>

    <form method="post" action="{{ route('admin.leads.update', $lead) }}" class="space-y-4 border border-ink/10 bg-paper p-6">
        @csrf
        @method('PATCH')
        <div>
            <label class="label-naas" for="status">Status</label>
            <select class="input-naas" name="status" id="status">
                @foreach (['new', 'contacted', 'qualified', 'won', 'lost'] as $status)
                    <option value="{{ $status }}" @selected($lead->status === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label-naas" for="notes">Notes</label>
            <textarea class="input-naas min-h-32" name="notes" id="notes">{{ old('notes', $lead->notes) }}</textarea>
        </div>
        <button type="submit" class="btn-ink">Update lead</button>
    </form>
</div>
@endsection
