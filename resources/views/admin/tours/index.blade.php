@extends('admin.layout')
@section('title', 'Tour Data')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Tour Data</h1>
    <a href="{{ route('admin.tours.export') }}" class="admin-btn-ghost">Export CSV</a>
</div>
<div class="mt-6 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-muted">
            <tr><th class="px-4 py-3">When</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">Intent</th><th class="px-4 py-3">Slot</th><th class="px-4 py-3">Status</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($tours as $tour)
                <tr class="border-b border-ink/5 {{ $tour->is_read ? '' : 'bg-accent/5 font-medium' }}">
                    <td class="px-4 py-3">{{ $tour->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-3">{{ $tour->name }}</td>
                    <td class="px-4 py-3">{{ $tour->intentLabel() }}</td>
                    <td class="px-4 py-3">{{ $tour->preferred_slot ?: '—' }}</td>
                    <td class="px-4 py-3">{{ $tour->status }}</td>
                    <td class="px-4 py-3 text-right"><a class="text-accent-deep" href="{{ route('admin.tours.show', $tour) }}">Open</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-muted">No tour requests.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $tours->links() }}</div>
@endsection
