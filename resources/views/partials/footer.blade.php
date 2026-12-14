<footer class="border-t border-ink/10 bg-ink text-paper">
    <div class="container-naas section-y grid gap-10 md:grid-cols-2 lg:grid-cols-4">
        <div class="space-y-4">
            <p class="font-display text-xl font-extrabold">NAAS Developers</p>
            <p class="text-sm text-mist/90">{{ config('naas.tagline') }}</p>
            <p class="text-sm text-mist/70">{{ config('naas.subtitle') }}</p>
        </div>

        <div>
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.16em] text-accent">Services</p>
            <ul class="space-y-2 text-sm text-mist/90">
                @foreach (config('naas.services') as $slug => $service)
                    <li><a class="hover:text-accent" href="{{ route('services.show', $slug) }}">{{ $service['nav'] }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.16em] text-accent">Company</p>
            <ul class="space-y-2 text-sm text-mist/90">
                <li><a class="hover:text-accent" href="{{ route('projects.index') }}">Projects</a></li>
                <li><a class="hover:text-accent" href="{{ route('projects.index', ['type' => 'residential']) }}">Residential</a></li>
                <li><a class="hover:text-accent" href="{{ route('projects.index', ['type' => 'commercial']) }}">Commercial</a></li>
                <li><a class="hover:text-accent" href="{{ route('about') }}">About</a></li>
                <li><a class="hover:text-accent" href="{{ route('process') }}">Process</a></li>
                <li><a class="hover:text-accent" href="{{ route('insights.index') }}">Insights</a></li>
                <li><a class="hover:text-accent" href="{{ route('portal') }}">Client Portal</a></li>
                <li><a class="hover:text-accent" href="{{ route('privacy') }}">Privacy</a></li>
                <li><a class="hover:text-accent" href="{{ route('terms') }}">Terms</a></li>
            </ul>
        </div>

        <div>
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.16em] text-accent">Contact</p>
            <ul class="space-y-2 text-sm text-mist/90">
                <li><a class="hover:text-accent" href="tel:+{{ config('naas.whatsapp_e164') }}">{{ config('naas.phone_display') }}</a></li>
                <li><a class="hover:text-accent" href="{{ \App\Support\Naas::whatsappUrl() }}" target="_blank" rel="noopener noreferrer">WhatsApp</a></li>
                <li class="leading-relaxed">{{ config('naas.address') }}</li>
                <li class="flex gap-4 pt-2">
                    <a class="hover:text-accent" href="{{ config('naas.facebook_url') }}" target="_blank" rel="noopener noreferrer">Facebook</a>
                    <a class="hover:text-accent" href="{{ config('naas.linkedin_url') }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                </li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10 py-5">
        <div class="container-naas flex flex-col gap-2 text-xs text-mist/60 sm:flex-row sm:justify-between">
            <p>&copy; {{ date('Y') }} NAAS Developers (Pvt) Ltd</p>
            <p>{{ config('naas.closing_line') }}</p>
        </div>
    </div>
</footer>
