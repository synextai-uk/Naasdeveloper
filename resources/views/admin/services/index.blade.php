@extends('admin.layout')
@section('title', 'Services')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Services</h1>
    <a href="{{ route('admin.services.create') }}" class="admin-btn">Add service</a>
</div>
<div class="mt-6 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-muted">
            <tr><th class="px-4 py-3">Title</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">SEO</th><th class="px-4 py-3"></th></tr>
        </thead>
        <tbody>
            @forelse ($services as $service)
                <tr class="border-b border-ink/5">
                    <td class="px-4 py-3 font-medium">{{ $service->title }}</td>
                    <td class="px-4 py-3">{{ $service->is_published ? 'Published' : 'Draft' }}</td>
                    <td class="px-4 py-3">@include('admin.partials.score', ['score' => $service->seoAudit->score ?? 0])</td>
                    <td class="px-4 py-3 text-right"><a class="text-accent-deep" href="{{ route('admin.services.edit', $service) }}">Edit</a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-muted">No services yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $services->links() }}</div>
@endsection
