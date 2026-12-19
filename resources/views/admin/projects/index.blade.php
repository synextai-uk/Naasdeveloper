@extends('admin.layout')
@section('title', 'Projects')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Projects</h1>
    <a href="{{ route('admin.projects.create') }}" class="admin-btn">Add project</a>
</div>
<form class="mt-5 flex flex-wrap gap-2" method="get">
    <input class="admin-input max-w-xs" name="q" value="{{ request('q') }}" placeholder="Search projects">
    <select class="admin-input max-w-40" name="type">
        <option value="">All types</option>
        <option value="residential" @selected(request('type')==='residential')>Residential</option>
        <option value="commercial" @selected(request('type')==='commercial')>Commercial</option>
    </select>
    <button class="admin-btn-ghost">Filter</button>
</form>
<div class="mt-6 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-muted">
            <tr><th class="px-4 py-3">Title</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">SEO</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody>
            @foreach ($projects as $project)
                <tr class="border-b border-ink/5">
                    <td class="px-4 py-3 font-medium">{{ $project->title }}</td>
                    <td class="px-4 py-3">{{ $project->type }}</td>
                    <td class="px-4 py-3">{{ $project->is_published ? 'Published' : 'Draft' }}</td>
                    <td class="px-4 py-3">@include('admin.partials.score', ['score' => $project->seoAudit->score ?? 0])</td>
                    <td class="px-4 py-3 text-right">
                        <a class="text-accent-deep" href="{{ route('projects.show', $project) }}" target="_blank">View</a>
                        <a class="ml-3 text-accent-deep" href="{{ route('admin.projects.edit', $project) }}">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $projects->links() }}</div>
@endsection
