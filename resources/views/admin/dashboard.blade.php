@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<h1 class="font-display text-3xl font-bold">Dashboard</h1>
<div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
    <div class="border border-ink/10 bg-white p-5"><p class="text-xs uppercase tracking-wide text-ink/50">Projects</p><p class="mt-2 font-display text-3xl font-bold">{{ $projectCount }}</p></div>
    <div class="border border-ink/10 bg-white p-5"><p class="text-xs uppercase tracking-wide text-ink/50">Published</p><p class="mt-2 font-display text-3xl font-bold">{{ $publishedCount }}</p></div>
    <div class="border border-ink/10 bg-white p-5"><p class="text-xs uppercase tracking-wide text-ink/50">Real media</p><p class="mt-2 font-display text-3xl font-bold">{{ $mediaReadyCount }}</p></div>
    <div class="border border-ink/10 bg-white p-5"><p class="text-xs uppercase tracking-wide text-ink/50">Insights</p><p class="mt-2 font-display text-3xl font-bold">{{ $postCount }}</p></div>
    <div class="border border-ink/10 bg-white p-5"><p class="text-xs uppercase tracking-wide text-ink/50">New leads</p><p class="mt-2 font-display text-3xl font-bold">{{ $leadCount }}</p></div>
    <div class="border border-ink/10 bg-white p-5"><p class="text-xs uppercase tracking-wide text-ink/50">Villas live</p><p class="mt-2 font-display text-3xl font-bold">{{ $publishedVillaCount }}/{{ $villaCount }}</p></div>
</div>

<div class="mt-10 flex flex-wrap gap-3">
    <a href="{{ route('admin.projects.index') }}" class="btn-ink">Manage projects</a>
    <a href="{{ route('admin.posts.index') }}" class="btn-ghost">Manage insights</a>
    <a href="{{ route('admin.villas.index') }}" class="btn-ghost">Manage villas</a>
    <a href="{{ route('admin.leads.index') }}" class="btn-ghost">View leads</a>
</div>

<h2 class="mt-12 font-display text-xl font-bold">Recent leads</h2>
<div class="mt-4 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-ink/50">
            <tr>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recentLeads as $lead)
                <tr class="border-b border-ink/5">
                    <td class="px-4 py-3">{{ $lead->name }}</td>
                    <td class="px-4 py-3">{{ $lead->project_type }}</td>
                    <td class="px-4 py-3">{{ $lead->status }}</td>
                    <td class="px-4 py-3 text-right"><a class="link-accent" href="{{ route('admin.leads.show', $lead) }}">Open</a></td>
                </tr>
            @empty
                <tr><td class="px-4 py-6 text-ink/50" colspan="4">No leads yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
