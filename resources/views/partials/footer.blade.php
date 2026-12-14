<footer class="relative overflow-hidden border-t border-white/10 bg-ink text-paper">
    <div class="absolute inset-0 hero-atmosphere opacity-50" aria-hidden="true"></div>
    <div class="container-naas relative section-y grid gap-12 md:grid-cols-2 lg:grid-cols-4">
        <div class="space-y-5 lg:col-span-1">
            <p class="font-display text-2xl font-extrabold tracking-[-0.03em]">NAAS Developers</p>
            <div class="rule-accent"></div>
            <p class="text-sm leading-relaxed text-mist/85">{{ config('naas.tagline') }}</p>
            <p class="text-sm text-mist/55">{{ config('naas.subtitle') }}</p>
        </div>

        <div>
            <p class="mb-4 text-[0.65rem] font-semibold uppercase tracking-[0.2em] text-accent">Services</p>
            <ul class="space-y-2.5 text-sm text-mist/80">
                @foreach (config('naas.services') as $slug => $service)
                    <li><a class="transition hover:text-accent" href="{{ route('services.show', $slug) }}">{{ $service['nav'] }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <p class="mb-4 text-[0.65rem] font-semibold uppercase tracking-[0.2em] text-accent">Company</p>
            <ul class="space-y-2.5 text-sm text-mist/80">
                <li><a class="transition hover:text-accent" href="{{ route('projects.index') }}">Projects</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('projects.index', ['type' => 'residential']) }}">Residential</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('projects.index', ['type' => 'commercial']) }}">Commercial</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('about') }}">About</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('process') }}">Process</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('insights.index') }}">Insights</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('portal') }}">Client Portal</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('privacy') }}">Privacy</a></li>
                <li><a class="transition hover:text-accent" href="{{ route('terms') }}">Terms</a></li>
            </ul>
        </div>

        <div>
            <p class="mb-4 text-[0.65rem] font-semibold uppercase tracking-[0.2em] text-accent">Contact</p>
            <ul class="space-y-2.5 text-sm text-mist/80">
                <li><a class="transition hover:text-accent" href="tel:+{{ config('naas.whatsapp_e164') }}">{{ config('naas.phone_display') }}</a></li>
                <li><a class="transition hover:text-accent" href="{{ \App\Support\Naas::whatsappUrl() }}" target="_blank" rel="noopener noreferrer">WhatsApp</a></li>
                <li class="max-w-xs leading-relaxed text-mist/60">{{ config('naas.address') }}</li>
                <li class="flex gap-5 pt-3">
                    <a class="text-xs uppercase tracking-[0.14em] transition hover:text-accent" href="{{ config('naas.facebook_url') }}" target="_blank" rel="noopener noreferrer">Facebook</a>
                    <a class="text-xs uppercase tracking-[0.14em] transition hover:text-accent" href="{{ config('naas.linkedin_url') }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                </li>
            </ul>
        </div>
    </div>
    <div class="relative border-t border-white/10 py-6">
        <div class="container-naas flex flex-col gap-2 text-xs tracking-wide text-mist/45 sm:flex-row sm:justify-between">
            <p>&copy; {{ date('Y') }} NAAS Developers (Pvt) Ltd</p>
            <p>{{ config('naas.closing_line') }}</p>
        </div>
    </div>
</footer>
