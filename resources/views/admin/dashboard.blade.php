@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-accent-deep">Overview</p>
<h1 class="mt-2 text-3xl font-semibold tracking-tight text-ink">Dashboard</h1>
<p class="mt-1 text-sm text-muted">Update the website, review enquiries, and lift SEO scores from one place.</p>

<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <div class="admin-card"><p class="text-xs uppercase tracking-wide text-muted">New inquiries</p><p class="mt-2 text-3xl font-semibold">{{ $leadCount }}</p></div>
    <div class="admin-card"><p class="text-xs uppercase tracking-wide text-muted">New tours</p><p class="mt-2 text-3xl font-semibold">{{ $tourCount }}</p></div>
    <div class="admin-card"><p class="text-xs uppercase tracking-wide text-muted">Avg SEO score</p><p class="mt-2 text-3xl font-semibold">{{ $avgScore ?: '—' }}</p></div>
    <div class="admin-card"><p class="text-xs uppercase tracking-wide text-muted">Pages under 80</p><p class="mt-2 text-3xl font-semibold">{{ $lowScoreCount }}</p></div>
</div>

<div class="mt-6 flex flex-wrap gap-2">
    <a href="{{ route('admin.projects.create') }}" class="admin-btn">New project</a>
    <a href="{{ route('admin.services.create') }}" class="admin-btn-ghost">New service</a>
    <a href="{{ route('admin.pages.index') }}" class="admin-btn-ghost">Edit pages</a>
    <a href="{{ route('admin.settings.edit') }}" class="admin-btn-ghost">Settings</a>
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-2">
    <div class="admin-card">
        <h2 class="font-semibold">Recent inquiries</h2>
        <ul class="mt-4 space-y-3 text-sm">
            @forelse ($recentLeads as $lead)
                <li class="flex justify-between gap-3"><span>{{ $lead->name }}</span><a class="text-accent-deep" href="{{ route('admin.inquiries.show', $lead) }}">Open</a></li>
            @empty
                <li class="text-muted">No inquiries yet.</li>
            @endforelse
        </ul>
    </div>
    <div class="admin-card">
        <h2 class="font-semibold">Recent tours</h2>
        <ul class="mt-4 space-y-3 text-sm">
            @forelse ($recentTours as $tour)
                <li class="flex justify-between gap-3"><span>{{ $tour->name }}</span><a class="text-accent-deep" href="{{ route('admin.tours.show', $tour) }}">Open</a></li>
            @empty
                <li class="text-muted">No tour requests yet.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection
