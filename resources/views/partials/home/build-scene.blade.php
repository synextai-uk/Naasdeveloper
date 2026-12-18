@php
    $ground = 620;

    // Residential villa (G+1 with cantilevered first floor)
    $vGfCols = [100, 230, 360, 504];
    $vFfCols = [170, 300, 430, 556];
    $vGfWalls = [[114, 230], [244, 360], [374, 504]];
    $vFfWalls = [[184, 300], [314, 430], [444, 556]];

    // Commercial tower: 2 podium levels + 10 typical floors
    $towerFloors = [];
    $towerFloors[] = ['top' => 568, 'bottom' => 620, 'x1' => 660, 'x2' => 1040, 'cols' => [664, 756, 848, 940, 1026], 'podium' => true];
    $towerFloors[] = ['top' => 516, 'bottom' => 568, 'x1' => 660, 'x2' => 1040, 'cols' => [664, 756, 848, 940, 1026], 'podium' => true];
    for ($i = 0; $i < 10; $i++) {
        $bottom = 516 - $i * 40;
        $towerFloors[] = ['top' => $bottom - 40, 'bottom' => $bottom, 'x1' => 700, 'x2' => 1000, 'cols' => [702, 768, 922, 988], 'podium' => false];
    }
    $litFloors = [0, 1, 3, 4, 6, 8, 9, 11];

    $towerOutline = 'M660 620 V516 H700 V116 H690 V96 H800 V70 H900 V96 H1010 V116 H1000 V516 H1040 V620';
    $villaOutline = 'M90 620 V482 H80 V470 H150 V336 H585 V482 H530 V620';
@endphp
<svg class="build-svg" viewBox="0 0 1200 720" role="img" aria-labelledby="build-svg-title build-svg-desc" data-build-svg>
    <title id="build-svg-title">From plot to keys: a residential villa and a commercial tower built stage by stage</title>
    <desc id="build-svg-desc">Architectural elevation drawing. Plot survey, design outline, foundations, RCC frame, brickwork, MEP inspection, finishing and handover of a G+1 villa and a twelve-level commercial tower in Islamabad.</desc>

    <defs>
        <pattern id="bs-grid-minor" width="20" height="20" patternUnits="userSpaceOnUse">
            <path d="M20 0H0V20" fill="none" stroke="rgba(245,237,223,0.045)" stroke-width="1"/>
        </pattern>
        <pattern id="bs-grid" width="100" height="100" patternUnits="userSpaceOnUse">
            <rect width="100" height="100" fill="url(#bs-grid-minor)"/>
            <path d="M100 0H0V100" fill="none" stroke="rgba(201,179,122,0.09)" stroke-width="1"/>
        </pattern>
        <pattern id="bs-hatch" width="8" height="8" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <line x1="0" y1="0" x2="0" y2="8" stroke="rgba(201,179,122,0.32)" stroke-width="1.4"/>
        </pattern>
        <pattern id="bs-brick" width="24" height="12" patternUnits="userSpaceOnUse">
            <rect width="24" height="12" fill="#5a3f30"/>
            <path d="M0 0.5H24M0 6.5H24M12 0.5V6.5M0 6.5V12M24 6.5V12" stroke="#3b2a20" stroke-width="1"/>
        </pattern>
        <pattern id="bs-stone" width="40" height="20" patternUnits="userSpaceOnUse">
            <rect width="40" height="20" fill="#cdb88f"/>
            <path d="M0 0.5H40M0 10.5H40M20 0.5V10.5M10 10.5V20M30 10.5V20" stroke="#b39d72" stroke-width="1"/>
        </pattern>
        <pattern id="bs-mullion" width="30" height="40" patternUnits="userSpaceOnUse">
            <line x1="0.75" y1="0" x2="0.75" y2="40" stroke="rgba(18,28,24,0.85)" stroke-width="1.5"/>
        </pattern>
        <linearGradient id="bs-glass" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#d8c99d" stop-opacity="0.55"/>
            <stop offset="1" stop-color="#6f8f86" stop-opacity="0.35"/>
        </linearGradient>
        <linearGradient id="bs-light" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#ffd98f" stop-opacity="0.85"/>
            <stop offset="1" stop-color="#f2b866" stop-opacity="0.5"/>
        </linearGradient>
        <radialGradient id="bs-glow" cx="0.5" cy="0.5" r="0.5">
            <stop offset="0" stop-color="#ffd98f" stop-opacity="0.35"/>
            <stop offset="1" stop-color="#ffd98f" stop-opacity="0"/>
        </radialGradient>
    </defs>

    {{-- 01 · Drafting sheet --}}
    <g data-b="sheet">
        <rect x="20" y="20" width="1160" height="680" fill="url(#bs-grid)"/>
    </g>
    <rect x="20" y="20" width="1160" height="680" fill="none" stroke="#c9b37a" stroke-opacity="0.45" stroke-width="1.2" data-b="frame"/>
    <g data-b="titleblock" class="bs-text">
        <rect x="20" y="20" width="340" height="62" fill="#1c2b24" stroke="#c9b37a" stroke-opacity="0.45"/>
        <line x1="20" y1="52" x2="360" y2="52" stroke="#c9b37a" stroke-opacity="0.3"/>
        <line x1="290" y1="52" x2="290" y2="82" stroke="#c9b37a" stroke-opacity="0.3"/>
        <text x="34" y="42" class="bs-t-strong">NAAS DEVELOPERS · ISLAMABAD</text>
        <text x="34" y="71" class="bs-t">FRONT ELEVATION · PLOT TO KEYS</text>
        <text x="325" y="71" text-anchor="middle" class="bs-t-accent" data-b-sheet-no>A-08</text>
    </g>
    <g data-b="scalebar" class="bs-text">
        <path d="M34 104H194M34 98V110M74 100V108M114 98V110M154 100V108M194 98V110" stroke="#c9b37a" stroke-opacity="0.6" fill="none"/>
        <text x="204" y="108" class="bs-t">0 · 5 · 10 M</text>
    </g>
    <line x1="30" y1="{{ $ground }}" x2="1170" y2="{{ $ground }}" stroke="#c9b37a" stroke-width="1.6" data-b="ground"/>

    {{-- 02 · Site assessment --}}
    <g data-b="site" class="bs-text">
        <path d="M70 682H580M70 674V690M580 674V690" stroke="#c9b37a" stroke-opacity="0.75" fill="none" data-b="dim"/>
        <text x="325" y="676" text-anchor="middle" class="bs-t" data-b="dimlabel">RESIDENTIAL PLOT · 1 KANAL</text>
        <path d="M640 682H1060M640 674V690M1060 674V690" stroke="#c9b37a" stroke-opacity="0.75" fill="none" data-b="dim"/>
        <text x="850" y="676" text-anchor="middle" class="bs-t" data-b="dimlabel">COMMERCIAL PLOT</text>
        @foreach ([70, 580, 640, 1060] as $x)
            <g data-b="stake">
                <line x1="{{ $x }}" y1="{{ $ground }}" x2="{{ $x }}" y2="{{ $ground - 26 }}" stroke="#c9b37a" stroke-width="1.6"/>
                <path d="M{{ $x }} {{ $ground - 26 }} l12 4 -12 4z" fill="#c9b37a"/>
            </g>
        @endforeach
        @foreach ([90, 560, 660, 1040] as $x)
            <line x1="{{ $x }}" y1="{{ $ground }}" x2="{{ $x }}" y2="300" stroke="#c9b37a" stroke-opacity="0.35" stroke-dasharray="4 6" data-b="setback"/>
        @endforeach
    </g>

    {{-- 03 · Design outline (ghost) --}}
    <g data-b="design" fill="none" stroke="#c9b37a" stroke-width="1.2">
        <path d="{{ $villaOutline }}" data-b="ghost" opacity="0.18"/>
        <path d="{{ $towerOutline }}" data-b="ghost" opacity="0.18"/>
        <g class="bs-text" data-b="villa-dim">
            <path d="M52 620V336M46 620H58M46 336H58" stroke="#c9b37a" stroke-opacity="0.7"/>
            <text x="44" y="478" transform="rotate(-90 44 478)" text-anchor="middle" class="bs-t">+8.4 M</text>
        </g>
    </g>

    {{-- 04 · Setting out + excavation --}}
    <g data-b="setout">
        @foreach (array_merge($vGfCols, [664, 756, 848, 940, 1026]) as $x)
            <path d="M{{ $x + 7 - 6 }} {{ $ground + 8 }} l12 0 M{{ $x + 7 }} {{ $ground + 2 }} l0 12" stroke="#c9b37a" stroke-width="1.4" data-b="mark"/>
        @endforeach
    </g>
    <rect x="88" y="{{ $ground }}" width="446" height="40" fill="#121c18" data-b="excavate"/>
    <rect x="656" y="{{ $ground }}" width="388" height="34" fill="#121c18" data-b="excavate"/>

    {{-- 05 · Construction — VILLA --}}
    <g data-b-villa class="bs-villa">
        <g data-b="v-footing">
            @foreach ($vGfCols as $x)
                <path d="M{{ $x - 14 }} 656 h42 l-8 -16 h-26z" fill="#46564e" stroke="#c9b37a" stroke-opacity="0.5"/>
            @endforeach
        </g>
        <rect x="90" y="600" width="440" height="20" fill="#46564e" stroke="#c9b37a" stroke-opacity="0.5" data-b="v-plinth"/>
        <g data-b="v-gf-cols">
            @foreach ($vGfCols as $x)
                <rect x="{{ $x }}" y="482" width="14" height="118" fill="#55655c" stroke="#c9b37a" stroke-opacity="0.5"/>
            @endforeach
        </g>
        <g data-b="v-gf-walls">
            @foreach ($vGfWalls as [$a, $b])
                <rect x="{{ $a }}" y="482" width="{{ $b - $a }}" height="118" fill="url(#bs-brick)"/>
            @endforeach
        </g>
        <rect x="80" y="470" width="490" height="12" fill="#5d6d64" stroke="#c9b37a" stroke-opacity="0.6" data-b="v-slab1"/>
        <g data-b="v-ff-cols">
            @foreach ($vFfCols as $x)
                <rect x="{{ $x }}" y="362" width="14" height="108" fill="#55655c" stroke="#c9b37a" stroke-opacity="0.5"/>
            @endforeach
        </g>
        <g data-b="v-ff-walls">
            @foreach ($vFfWalls as [$a, $b])
                <rect x="{{ $a }}" y="362" width="{{ $b - $a }}" height="108" fill="url(#bs-brick)"/>
            @endforeach
        </g>
        <rect x="150" y="350" width="435" height="12" fill="#5d6d64" stroke="#c9b37a" stroke-opacity="0.6" data-b="v-slab2"/>
        <rect x="150" y="336" width="435" height="14" fill="#55655c" stroke="#c9b37a" stroke-opacity="0.5" data-b="v-parapet"/>
        <rect x="210" y="292" width="90" height="44" fill="#55655c" stroke="#c9b37a" stroke-opacity="0.5" data-b="v-mumty"/>

        {{-- 07 · Villa finishes --}}
        <g data-b="v-finish">
            <rect x="90" y="482" width="440" height="118" fill="#ece3d0" data-b="v-skin"/>
            <rect x="374" y="482" width="156" height="118" fill="url(#bs-stone)" data-b="v-skin"/>
            <rect x="150" y="362" width="435" height="108" fill="#f4efe4" data-b="v-skin"/>
            <rect x="80" y="470" width="490" height="12" fill="#2a3a32" data-b="v-skin"/>
            <rect x="150" y="336" width="435" height="26" fill="#2a3a32" data-b="v-skin"/>
            <rect x="210" y="292" width="90" height="44" fill="#ece3d0" data-b="v-skin"/>
            <rect x="126" y="510" width="46" height="90" fill="#9c6b43" data-b="v-skin"/>
            <circle cx="164" cy="556" r="2.5" fill="#c9b37a" data-b="v-skin"/>
        </g>
        <g data-b="v-glass">
            <rect x="244" y="498" width="116" height="92" fill="url(#bs-glass)" stroke="#1c2b24" stroke-width="3"/>
            <rect x="190" y="380" width="104" height="70" fill="url(#bs-glass)" stroke="#1c2b24" stroke-width="3"/>
            <rect x="452" y="376" width="104" height="86" fill="url(#bs-glass)" stroke="#1c2b24" stroke-width="3"/>
        </g>
        <g data-b="v-fins">
            @for ($x = 318; $x <= 418; $x += 12)
                <rect x="{{ $x }}" y="368" width="6" height="96" fill="#9c6b43"/>
            @endfor
        </g>
        <g data-b="v-light">
            <rect x="247" y="501" width="110" height="86" fill="url(#bs-light)" opacity="0.7"/>
            <rect x="193" y="383" width="98" height="64" fill="url(#bs-light)" opacity="0.55"/>
            <rect x="455" y="379" width="98" height="80" fill="url(#bs-light)" opacity="0.65"/>
            <ellipse cx="300" cy="545" rx="120" ry="70" fill="url(#bs-glow)"/>
        </g>
    </g>

    {{-- 05 · Construction — TOWER --}}
    <g data-b-tower class="bs-tower">
        <rect x="656" y="{{ $ground }}" width="388" height="30" fill="#46564e" stroke="#c9b37a" stroke-opacity="0.5" data-b="t-raft"/>
        <rect x="826" y="70" width="48" height="550" fill="#3c4c44" stroke="#c9b37a" stroke-opacity="0.45" data-b="t-core"/>
        <rect x="826" y="70" width="48" height="550" fill="url(#bs-hatch)" data-b="t-core"/>
        @foreach ($towerFloors as $f)
            <g data-b="t-floor">
                @foreach ($f['cols'] as $x)
                    <rect x="{{ $x }}" y="{{ $f['top'] + 6 }}" width="10" height="{{ $f['bottom'] - $f['top'] - 6 }}" fill="#55655c" stroke="#c9b37a" stroke-opacity="0.45"/>
                @endforeach
                <rect x="{{ $f['x1'] - 6 }}" y="{{ $f['top'] }}" width="{{ $f['x2'] - $f['x1'] + 12 }}" height="6" fill="#5d6d64" stroke="#c9b37a" stroke-opacity="0.6"/>
            </g>
        @endforeach
        <g data-b="t-crown">
            <rect x="690" y="96" width="320" height="20" fill="#55655c" stroke="#c9b37a" stroke-opacity="0.5"/>
            <rect x="800" y="70" width="100" height="26" fill="#55655c" stroke="#c9b37a" stroke-opacity="0.5"/>
        </g>

        {{-- 07 · Tower curtain wall --}}
        @foreach ($towerFloors as $i => $f)
            <g data-b="t-glass">
                <rect x="{{ $f['x1'] }}" y="{{ $f['top'] + 6 }}" width="{{ $f['x2'] - $f['x1'] }}" height="{{ $f['bottom'] - $f['top'] - 6 }}" fill="url(#bs-glass)"/>
                @if (in_array($i, $litFloors, true))
                    <rect x="{{ $f['x1'] + ($i % 3) * 30 }}" y="{{ $f['top'] + 8 }}" width="{{ $f['podium'] ? 260 : 150 + ($i % 4) * 30 }}" height="{{ $f['bottom'] - $f['top'] - 10 }}" fill="url(#bs-light)" opacity="0.55" data-b="t-light"/>
                @endif
                <rect x="{{ $f['x1'] }}" y="{{ $f['top'] + 6 }}" width="{{ $f['x2'] - $f['x1'] }}" height="{{ $f['bottom'] - $f['top'] - 6 }}" fill="url(#bs-mullion)"/>
            </g>
        @endforeach
        <g data-b="t-crown-finish">
            <rect x="690" y="96" width="320" height="20" fill="#2a3a32"/>
            <rect x="800" y="70" width="100" height="26" fill="#ece3d0"/>
            <rect x="660" y="508" width="380" height="8" fill="#2a3a32"/>
            <text x="850" y="560" text-anchor="middle" class="bs-sign">NAAS</text>
        </g>
    </g>

    {{-- 06 · MEP + inspections (concealed after finishing) --}}
    <g data-b="mep" fill="none" stroke-width="2" stroke-linecap="round" opacity="0">
        <path d="M120 590 V500 H350 V430 H540" stroke="#ffd98f" data-b="mep-line"/>
        <path d="M480 600 V520 H260 V400 H200" stroke="#8fc2b0" data-b="mep-line"/>
        <path d="M840 620 V80" stroke="#ffd98f" data-b="mep-line"/>
        <path d="M860 620 V80" stroke="#8fc2b0" data-b="mep-line"/>
        <path d="M840 480 H720 M860 400 H980 M840 320 H720 M860 240 H980 M840 160 H720" stroke="#ffd98f" stroke-opacity="0.8" data-b="mep-line"/>
    </g>
    <g data-b="qc" opacity="0">
        @foreach ([[200, 540], [500, 410], [760, 590], [960, 440], [740, 300], [960, 180]] as [$cx, $cy])
            <g data-b="check" transform="translate({{ $cx }} {{ $cy }})">
                <circle r="13" fill="#1c2b24" stroke="#c9b37a" stroke-width="1.6"/>
                <path d="M-6 0 l4 4 l8 -9" fill="none" stroke="#c9b37a" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </g>
        @endforeach
    </g>

    <g class="bs-tower-x">
    {{-- Level line tracking the tower --}}
    <g data-b="level" class="bs-text">
        <line x1="640" y1="116" x2="1060" y2="116" stroke="#c9b37a" stroke-dasharray="2 5" stroke-width="1.4"/>
        <path d="M1060 116 l10 -6 v12z" fill="#c9b37a"/>
        <text x="1074" y="120" class="bs-t-accent" data-b-level-text>+43.0 M</text>
    </g>

    {{-- Tower crane (mobilised at stage 04, demobilised at handover) --}}
    <g data-b="crane" opacity="0" class="bs-crane">
        <g fill="none" stroke="#c9b37a" stroke-width="1.6">
            <path d="M1090 620 V56 M1112 620 V56" data-b="crane-line"/>
            <path d="M1090 620 L1112 590 L1090 560 L1112 530 L1090 500 L1112 470 L1090 440 L1112 410 L1090 380 L1112 350 L1090 320 L1112 290 L1090 260 L1112 230 L1090 200 L1112 170 L1090 140 L1112 110 L1090 80" stroke-width="1" stroke-opacity="0.75" data-b="crane-line"/>
            <path d="M740 56 H1180 M740 70 H1180" data-b="crane-line"/>
            <path d="M740 70 L760 56 L780 70 L800 56 L820 70 L840 56 L860 70 L880 56 L900 70 L920 56 L940 70 L960 56 L980 70 L1000 56 L1020 70 L1040 56 L1060 70 L1080 56" stroke-width="1" stroke-opacity="0.75" data-b="crane-line"/>
            <path d="M1101 24 L740 56 M1101 24 L1180 56 M1090 56 L1101 24 L1112 56" data-b="crane-line"/>
        </g>
        <rect x="1146" y="70" width="34" height="24" fill="#c9b37a" data-b="crane-solid"/>
        <rect x="1072" y="70" width="18" height="18" fill="#c9b37a" data-b="crane-solid"/>
        <g data-b="trolley" transform="translate(900 0)">
            <rect x="-10" y="70" width="20" height="6" fill="#c9b37a"/>
            <line x1="0" y1="76" x2="0" y2="200" stroke="#c9b37a" stroke-width="1.2" data-b="cable"/>
            <g data-b="hook" transform="translate(0 200)">
                <path d="M0 0 v8 a5 5 0 1 0 5 5" fill="none" stroke="#c9b37a" stroke-width="2"/>
                <path d="M0 0 L-26 18 M0 0 L26 18" stroke="#c9b37a" stroke-opacity="0.6"/>
                <rect x="-30" y="18" width="60" height="8" fill="#5d6d64" stroke="#c9b37a"/>
            </g>
        </g>
    </g>
    </g>

    {{-- 08 · Handover: landscape, stamps --}}
    <g data-b="landscape">
        <rect x="30" y="612" width="1140" height="8" fill="#355e45" data-b="lawn"/>
        @foreach ([[66, 0.9], [606, 1.15], [1080, 1], [1140, 0.8]] as [$x, $s])
            <g data-b="tree" transform="translate({{ $x }} {{ $ground }}) scale({{ $s }})">
                <rect x="-2.5" y="-46" width="5" height="46" fill="#6b4c35"/>
                <circle cx="0" cy="-58" r="22" fill="#2f5a40"/>
                <circle cx="-12" cy="-48" r="14" fill="#3b6c4c"/>
                <circle cx="12" cy="-46" r="13" fill="#2a5039"/>
            </g>
        @endforeach
    </g>
    <g class="bs-villa-x">
        <g data-b="stamp" class="bs-stamp" transform="translate(410 262) rotate(-7)">
            <rect x="-82" y="-20" width="164" height="40" fill="none" stroke="#c9b37a" stroke-width="2"/>
            <text x="0" y="6" text-anchor="middle">KEYS HANDED OVER</text>
        </g>
    </g>
    <g class="bs-tower-x">
        <g data-b="stamp" class="bs-stamp" transform="translate(1100 300) rotate(6)">
            <rect x="-66" y="-20" width="132" height="40" fill="none" stroke="#c9b37a" stroke-width="2"/>
            <text x="0" y="6" text-anchor="middle">READY TO LET</text>
        </g>
    </g>
</svg>
