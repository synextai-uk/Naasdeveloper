@php $score = (int) ($score ?? 0); @endphp
<span class="score-pill {{ $score >= 80 ? 'score-high' : ($score >= 60 ? 'score-mid' : 'score-low') }}">{{ $score }}</span>
