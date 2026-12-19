@extends('admin.layout')
@section('title', 'Villas')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Villas</h1>
    <a href="{{ route('admin.villas.create') }}" class="admin-btn">New villa</a>
</div>
<div class="mt-6 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-muted">
            <tr><th class="px-4 py-3">Title</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">SEO</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody>
            @foreach ($villas as $villa)
                <tr class="border-b border-ink/5">
                    <td class="px-4 py-3 font-medium">{{ $villa->title }}</td>
                    <td class="px-4 py-3">{{ $villa->is_published ? 'Published' : 'Draft' }}</td>
                    <td class="px-4 py-3">@include('admin.partials.score', ['score' => $villa->seoAudit->score ?? 0])</td>
                    <td class="px-4 py-3 text-right"><a class="text-accent-deep" href="{{ route('admin.villas.edit', $villa) }}">Edit</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $villas->links() }}</div>
@endsection
