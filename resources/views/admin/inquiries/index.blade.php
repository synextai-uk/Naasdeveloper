@extends('admin.layout')
@section('title', 'Inquiries')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Inquiries</h1>
    <a href="{{ route('admin.inquiries.export') }}" class="admin-btn-ghost">Export CSV</a>
</div>
<form class="mt-5 flex flex-wrap gap-2" method="get">
    <input class="admin-input max-w-xs" name="q" value="{{ $q }}" placeholder="Search name, phone, email">
    <select class="admin-input max-w-40" name="status">
        <option value="">All statuses</option>
        @foreach (['new','contacted','qualified','won','lost'] as $item)
            <option value="{{ $item }}" @selected($status===$item)>{{ ucfirst($item) }}</option>
        @endforeach
    </select>
    <button class="admin-btn-ghost">Filter</button>
</form>
<div class="mt-6 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-muted">
            <tr><th class="px-4 py-3">When</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">Phone</th><th class="px-4 py-3">Status</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($inquiries as $inquiry)
                <tr class="border-b border-ink/5 {{ $inquiry->is_read ? '' : 'bg-accent/5 font-medium' }}">
                    <td class="px-4 py-3">{{ $inquiry->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-3">{{ $inquiry->name }}</td>
                    <td class="px-4 py-3">{{ $inquiry->phone }}</td>
                    <td class="px-4 py-3">{{ $inquiry->status }}</td>
                    <td class="px-4 py-3 text-right"><a class="text-accent-deep" href="{{ route('admin.inquiries.show', $inquiry) }}">Open</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-muted">No inquiries.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $inquiries->links() }}</div>
@endsection
