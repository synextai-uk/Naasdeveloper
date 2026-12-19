@extends('admin.layout')
@section('title', 'Insights')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Insights</h1>
    <a href="{{ route('admin.posts.create') }}" class="admin-btn">New insight</a>
</div>
<div class="mt-6 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-muted">
            <tr><th class="px-4 py-3">Title</th><th class="px-4 py-3">Category</th><th class="px-4 py-3">SEO</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody>
            @foreach ($posts as $post)
                <tr class="border-b border-ink/5">
                    <td class="px-4 py-3 font-medium">{{ $post->title }}</td>
                    <td class="px-4 py-3">{{ $post->category ?: '—' }}</td>
                    <td class="px-4 py-3">@include('admin.partials.score', ['score' => $post->seoAudit->score ?? 0])</td>
                    <td class="px-4 py-3 text-right"><a class="text-accent-deep" href="{{ route('admin.posts.edit', $post) }}">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $posts->links() }}</div>
@endsection
