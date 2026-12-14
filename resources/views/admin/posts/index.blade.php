@extends('admin.layout')

@section('title', 'Insights')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="font-display text-3xl font-bold">Insights</h1>
    <a href="{{ route('admin.posts.create') }}" class="btn-ink">New insight</a>
</div>

<div class="mt-8 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-ink/50">
            <tr>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Published</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($posts as $post)
                <tr class="border-b border-ink/5">
                    <td class="px-4 py-3 font-medium">{{ $post->title }}</td>
                    <td class="px-4 py-3">{{ $post->category ?: '—' }}</td>
                    <td class="px-4 py-3">{{ optional($post->published_at)->format('Y-m-d') ?: '—' }}</td>
                    <td class="px-4 py-3">{{ $post->is_published ? 'Live' : 'Draft' }}</td>
                    <td class="px-4 py-3 text-right">
                        <a class="link-accent" href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                    </td>
                </tr>
            @empty
                <tr><td class="px-4 py-6 text-ink/50" colspan="5">No insights yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $posts->links() }}</div>
@endsection
