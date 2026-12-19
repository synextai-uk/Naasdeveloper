@php
    $audit = $audit ?? ($record->seoAudit ?? null);
    $score = (int) ($audit->score ?? 0);
    $checks = $audit->checks ?? [];
@endphp
<div class="grid gap-6 lg:grid-cols-[220px_1fr]">
    <div class="admin-card text-center">
        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-muted">On-page score</p>
        <p class="mt-3 text-5xl font-semibold text-ink">{{ $score }}</p>
        <p class="mt-1 text-sm text-muted">out of 100</p>
        <p class="mt-4 text-xs leading-relaxed text-muted">This is an editorial completeness score. Save the page to refresh it.</p>
    </div>
    <div class="space-y-3">
        @forelse ($checks as $check)
            <div class="flex items-start justify-between gap-4 border border-ink/10 bg-white px-4 py-3">
                <div>
                    <p class="text-sm font-medium text-ink">{{ $check['label'] }}</p>
                    @unless ($check['passed'])
                        <p class="mt-1 text-xs text-muted">{{ $check['hint'] }}</p>
                    @endunless
                </div>
                <span class="text-xs font-semibold {{ $check['passed'] ? 'text-emerald-700' : 'text-red-700' }}">{{ $check['passed'] ? 'Pass' : 'Fix' }} · {{ $check['points'] }}</span>
            </div>
        @empty
            <p class="text-sm text-muted">Save this record to generate the SEO audit and recommendations.</p>
        @endforelse
    </div>
</div>
