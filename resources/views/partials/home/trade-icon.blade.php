<span class="trade-icon trade-icon-{{ $icon }}" aria-hidden="true">
    @switch($icon)
        @case('plan')
            <svg viewBox="0 0 64 64">
                <path class="ti-draw" pathLength="1" d="M8 52 V14 H40 V30 H56 V52 Z M8 32 H26 V52 M40 30 V40 M26 14 V24"/>
                <g class="ti-compass">
                    <path d="M44 6 L36 26 M44 6 L52 26"/>
                    <circle cx="44" cy="6" r="2.5"/>
                </g>
            </svg>
            @break
        @case('crane')
            <svg viewBox="0 0 64 64">
                <path class="ti-draw" pathLength="1" d="M14 60 V8 M20 60 V8 M14 8 L32 2 L60 8 M6 8 H60 M6 12 H60 M6 12 V18 H14"/>
                <line class="ti-cable" x1="44" y1="12" x2="44" y2="34"/>
                <path class="ti-load" d="M36 34 H52 V39 H36 Z"/>
                <path class="ti-draw" pathLength="1" d="M30 60 V48 H58 V60"/>
            </svg>
            @break
        @case('tiles')
            <svg viewBox="0 0 64 64">
                @foreach ([[8, 8], [26, 8], [44, 8], [8, 26], [26, 26], [44, 26], [8, 44], [26, 44], [44, 44]] as $k => [$x, $y])
                    <rect class="ti-tile" style="--k: {{ $k }}" x="{{ $x }}" y="{{ $y }}" width="14" height="14"/>
                @endforeach
            </svg>
            @break
        @case('portal')
            <svg viewBox="0 0 64 64">
                <rect class="ti-draw" pathLength="1" x="14" y="4" width="36" height="56" rx="4"/>
                <path d="M20 16 H44 M20 22 H36"/>
                <rect x="20" y="32" width="24" height="4" class="ti-track"/>
                <rect x="20" y="32" width="24" height="4" class="ti-fill"/>
                <path class="ti-check" pathLength="1" d="M25 47 l5 5 l10 -11"/>
            </svg>
            @break
    @endswitch
</span>
