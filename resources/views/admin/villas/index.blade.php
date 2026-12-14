@extends('admin.layout')

@section('title', 'Villas')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="font-display text-3xl font-bold">Villas</h1>
    <a href="{{ route('admin.villas.create') }}" class="btn-ink">New villa</a>
</div>
<p class="mt-3 max-w-2xl text-sm text-ink/65">Published villas appear in the public nav and sitemap. Keep unpublished until inventory is ready — see <code class="text-xs">docs/VILLAS_LAUNCH_CHECKLIST.md</code>.</p>

<div class="mt-8 overflow-x-auto border border-ink/10 bg-white">
    <table class="min-w-full text-left text-sm">
        <thead class="border-b border-ink/10 bg-paper text-xs uppercase tracking-wide text-ink/50">
            <tr>
                <th class="px-4 py-3">Title</th>
                <th class="px-4 py-3">Location</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Live</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($villas as $villa)
                <tr class="border-b border-ink/5">
                    <td class="px-4 py-3 font-medium">{{ $villa->title }}</td>
                    <td class="px-4 py-3">{{ $villa->location }}</td>
                    <td class="px-4 py-3">{{ $villa->status }}</td>
                    <td class="px-4 py-3">{{ $villa->is_published ? 'Yes' : 'No' }}</td>
                    <td class="px-4 py-3 text-right"><a class="link-accent" href="{{ route('admin.villas.edit', $villa) }}">Edit</a></td>
                </tr>
            @empty
                <tr><td class="px-4 py-6 text-ink/50" colspan="5">No villas yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $villas->links() }}</div>
@endsection
