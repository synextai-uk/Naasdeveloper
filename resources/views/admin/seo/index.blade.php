@extends('admin.layout')
@section('title', 'SEO Overview')
@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-semibold">SEO Overview</h1>
    <a href="{{ route('admin.seo.index', ['low' => 1]) }}" class="admin-btn-ghost">Under 80</a>
</div>
<div class="mt-6 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-muted">
            <tr><th class="px-4 py-3">Item</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Score</th><th class="px-4 py-3">Updated</th></tr>
        </thead>
        <tbody>
            @forelse ($audits as $audit)
                <tr class="border-b border-ink/5">
                    <td class="px-4 py-3">{{ $audit->auditable->title ?? 'Record #'.$audit->auditable_id }}</td>
                    <td class="px-4 py-3">{{ class_basename($audit->auditable_type) }}</td>
                    <td class="px-4 py-3">@include('admin.partials.score', ['score' => $audit->score])</td>
                    <td class="px-4 py-3">{{ $audit->updated_at->format('Y-m-d H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-muted">Save a page or project to generate scores.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $audits->links() }}</div>
@endsection
