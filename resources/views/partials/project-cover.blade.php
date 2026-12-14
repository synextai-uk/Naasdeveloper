@php
    $height = $height ?? 'h-44';
    $coverUrl = $project->coverUrl();
@endphp
<div class="relative {{ $height }} overflow-hidden bg-ink-soft">
    @if ($coverUrl)
        <img src="{{ $coverUrl }}" alt="{{ $project->title }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
        <div class="absolute inset-0 bg-gradient-to-t from-ink/50 to-transparent"></div>
    @else
        <div class="absolute inset-0 opacity-40" style="background: linear-gradient(135deg, #0B1C1F 0%, #1A4F56 55%, #12363B 100%);"></div>
        <img src="{{ asset('images/project-placeholder.svg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-30" loading="lazy">
    @endif
    <div class="relative z-10 flex h-full items-end p-5">
        <span class="rounded-sm bg-accent/20 px-2 py-1 text-xs font-semibold uppercase tracking-wider text-accent">{{ $project->typeLabel() }}</span>
    </div>
</div>
