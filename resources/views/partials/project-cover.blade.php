@php
    $height = $height ?? 'h-52';
    $blueprint = $blueprint ?? false;
    $coverUrl = $project->coverUrl();
@endphp
<div class="media-frame relative {{ $height }} {{ $blueprint && $coverUrl ? 'blueprint-media overflow-hidden' : '' }}" @if ($blueprint && $coverUrl) data-blueprint-media @endif>
    @if ($coverUrl)
        <img src="{{ $coverUrl }}" alt="{{ $project->title }}" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink/40 to-transparent"></div>
        @if ($blueprint)
            <div class="blueprint-layer" aria-hidden="true">
                <img src="{{ $coverUrl }}" alt="" loading="lazy">
            </div>
            <span class="blueprint-tag blueprint-tag-draw" aria-hidden="true">Drawing</span>
            <span class="blueprint-tag blueprint-tag-built" aria-hidden="true">Built</span>
        @endif
    @else
        <div class="absolute inset-0" style="background: linear-gradient(145deg, #0c1f2e 0%, #134650 48%, #061018 100%);"></div>
        <img src="{{ asset('images/project-placeholder.svg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-30" loading="lazy">
    @endif
</div>
