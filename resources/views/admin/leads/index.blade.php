@extends('admin.layout')

@section('title', 'Leads')

@section('content')
<h1 class="font-display text-3xl font-bold">Leads</h1>
<div class="mt-6 flex flex-wrap gap-2">
    @foreach (['' => 'All', 'new' => 'New', 'contacted' => 'Contacted', 'qualified' => 'Qualified', 'won' => 'Won', 'lost' => 'Lost'] as $value => $label)
        <a href="{{ route('admin.leads.index', array_filter(['status' => $value ?: null])) }}" class="rounded-sm border px-3 py-1.5 text-sm {{ ($status ?: '') === $value ? 'border-accent bg-accent/15' : 'border-ink/15' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="mt-8 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-ink/50">
            <tr>
                <th class="px-4 py-3">When</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($leads as $lead)
                <tr class="border-b border-ink/5">
                    <td class="px-4 py-3 whitespace-nowrap">{{ $lead->created_at->format('Y-m-d H:i') }}</td>
                    <td class="px-4 py-3">{{ $lead->name }}</td>
                    <td class="px-4 py-3">{{ $lead->project_type }}</td>
                    <td class="px-4 py-3">{{ $lead->status }}</td>
                    <td class="px-4 py-3 text-right"><a class="link-accent" href="{{ route('admin.leads.show', $lead) }}">Open</a></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-ink/50">No leads.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $leads->links() }}</div>
@endsection
