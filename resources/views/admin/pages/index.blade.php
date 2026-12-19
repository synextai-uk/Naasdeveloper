@extends('admin.layout')
@section('title', 'Pages')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Pages</h1>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.pages.create', ['type' => 'location']) }}" class="admin-btn-ghost">Add location</a>
        <a href="{{ route('admin.pages.create', ['type' => 'guide']) }}" class="admin-btn-ghost">Add guide</a>
        <a href="{{ route('admin.pages.create', ['type' => 'cost']) }}" class="admin-btn">Add cost page</a>
    </div>
</div>
<form class="mt-5 flex flex-wrap gap-2" method="get">
    <input class="admin-input max-w-xs" name="q" value="{{ request('q') }}" placeholder="Search pages">
    <button class="admin-btn-ghost">Search</button>
</form>
<div class="mt-6 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-muted">
            <tr><th class="px-4 py-3">Page</th><th class="px-4 py-3">Path</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">SEO</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody>
            @foreach ($pages as $page)
                <tr class="border-b border-ink/5">
                    <td class="px-4 py-3 font-medium">{{ $page->title }}</td>
                    <td class="px-4 py-3 text-muted">{{ $page->path }}</td>
                    <td class="px-4 py-3">{{ $page->type }}</td>
                    <td class="px-4 py-3">@include('admin.partials.score', ['score' => $page->seoAudit->score ?? 0])</td>
                    <td class="px-4 py-3 text-right"><a class="text-accent-deep" href="{{ route('admin.pages.edit', $page) }}">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $pages->links() }}</div>
@endsection
