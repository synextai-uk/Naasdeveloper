@php $stages = config('naas.build_story', []); @endphp
<section class="build-story" data-build-story data-mode="both" aria-labelledby="build-story-title">
    <div class="build-story-pin" data-build-pin>
        <div class="container-naas build-story-grid">
            <div class="build-story-copy">
                <p class="eyebrow eyebrow-line">From plot to keys</p>
                <h2 id="build-story-title" class="mt-4 font-display text-[clamp(1.6rem,2.2vw,2.05rem)] font-normal leading-[1.15] text-white">Watch a NAAS build rise — residential and commercial, stage by stage</h2>

                <div class="build-mode" role="group" aria-label="Choose building type">
                    <button type="button" class="build-mode-btn" data-build-mode="res" aria-pressed="false">Residential</button>
                    <button type="button" class="build-mode-btn" data-build-mode="com" aria-pressed="false">Commercial</button>
                    <button type="button" class="build-mode-btn is-active" data-build-mode="both" aria-pressed="true">Both</button>
                </div>

                <ol class="build-stages" data-build-stages>
                    @foreach ($stages as $i => $stage)
                        <li class="build-stage {{ $loop->last ? 'is-active' : 'is-done' }}" data-build-stage="{{ $i }}">
                            <button type="button" class="build-stage-head" data-build-goto="{{ $i }}">
                                <span class="build-stage-num">{{ $stage['num'] }}</span>
                                <span class="build-stage-title">{{ $stage['title'] }}</span>
                                <span class="build-stage-bar" aria-hidden="true"><span></span></span>
                            </button>
                            <div class="build-stage-body">
                                <p data-variant="res"><strong>Residential:</strong> {{ $stage['res'] }}</p>
                                <p data-variant="com"><strong>Commercial:</strong> {{ $stage['com'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="build-story-stage">
                <div class="build-sheet">
                    @include('partials.home.build-scene')
                </div>
                <div class="build-readout" aria-live="polite">
                    <div>
                        <p class="build-readout-k">Stage</p>
                        <p class="build-readout-v"><span data-build-stage-num>08</span><span class="text-white/70"> / 08</span></p>
                        <p class="build-readout-s" data-build-stage-title>Inspection &amp; Handover</p>
                    </div>
                    <div>
                        <p class="build-readout-k">Tower level</p>
                        <p class="build-readout-v" data-build-level>+43.0 m</p>
                        <p class="build-readout-s">Villa · G+1 · 1 Kanal</p>
                    </div>
                    <div>
                        <p class="build-readout-k">Complete</p>
                        <p class="build-readout-v"><span data-build-pct>100</span>%</p>
                        <div class="build-progress" aria-hidden="true"><span data-build-progress></span></div>
                    </div>
                    <div class="build-portal" data-build-portal>
                        <span class="build-portal-dot" aria-hidden="true"></span>
                        <span><span class="text-white/70">Client Portal</span> · <span data-build-portal-text>Handover documents shared</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
