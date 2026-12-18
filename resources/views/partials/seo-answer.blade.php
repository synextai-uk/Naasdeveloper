@props(['answer', 'updatedAt' => null])
<div class="border border-accent/30 bg-accent/10 p-5 sm:p-6">
    <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-accent-deep">Quick answer</p>
    <p class="mt-3 text-base leading-relaxed text-ink sm:text-lg">{{ $answer }}</p>
    @if ($updatedAt)
        <p class="mt-4 text-xs text-ink/55">Updated {{ \Illuminate\Support\Carbon::parse($updatedAt)->toFormattedDateString() }} · Indicative guidance for planning conversations</p>
    @endif
</div>
