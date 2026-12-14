@extends('admin.layout')

@section('title', 'Projects')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="font-display text-3xl font-bold">Projects</h1>
    <a href="{{ route('admin.projects.create') }}" class="btn-ink">Add project</a>
</div>

<div class="mt-8 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-ink/50">
            <tr>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Published</th>
                <th class="px-4 py-3">Featured</th>
                <th class="px-4 py-3">Media</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($projects as $project)
                <tr class="border-b border-ink/5">
                    <td class="px-4 py-3 font-medium">{{ $project->title }}</td>
                    <td class="px-4 py-3">{{ $project->type }}</td>
                    <td class="px-4 py-3">{{ $project->is_published ? 'Yes' : 'No' }}</td>
                    <td class="px-4 py-3">{{ $project->is_featured ? 'Yes' : 'No' }}</td>
                    <td class="px-4 py-3">{{ $project->is_placeholder_media ? 'Placeholder' : 'Ready' }}</td>
                    <td class="px-4 py-3 text-right">
                        <a class="link-accent mr-3" href="{{ route('projects.show', $project) }}" target="_blank">View</a>
                        <a class="link-accent" href="{{ route('admin.projects.edit', $project) }}">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $projects->links() }}</div>
@endsection
