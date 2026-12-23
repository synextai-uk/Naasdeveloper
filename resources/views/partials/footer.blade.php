<footer class="bg-ink text-white">
    <div class="container-naas section-y grid gap-12 lg:grid-cols-[1.15fr_0.95fr] lg:gap-16">
        <div>
            <a href="{{ route('home') }}" class="inline-block" aria-label="NAAS Developers home">
                <img src="{{ \App\Support\SiteSettings::logoUrl() }}" alt="NAAS Developers" class="h-14 w-auto" width="250" height="92">
            </a>
            <p class="mt-6 max-w-xl text-[15px] leading-relaxed text-white/70">NAAS Developers (Pvt) Ltd — residential, commercial and turnkey construction in Islamabad. Architecture, grey structure, premium finishing and renovation under one roof.</p>
            <div class="mt-8 space-y-2 text-sm text-white/80">
                <p>
                    <a class="hover:text-accent" href="tel:+{{ config('naas.whatsapp_e164') }}">{{ config('naas.phone_display') }}</a>
                    <span class="text-white/70"> · </span>
                    <a class="hover:text-accent" href="mailto:{{ config('naas.public_email') }}">{{ config('naas.public_email') }}</a>
                </p>
                @if (config('naas.phone_alt_display'))
                    <p><a class="hover:text-accent" href="tel:+{{ config('naas.phone_alt_e164') }}">{{ config('naas.phone_alt_display') }}</a> <span class="text-white/70">(office)</span></p>
                @endif
                <p class="max-w-sm text-white/60">{{ config('naas.address') }}</p>
            </div>
            <ul class="mt-8 flex flex-wrap gap-5 text-[12px] font-semibold uppercase tracking-[0.16em] text-white/70">
                @foreach (\App\Support\Naas::socialLinks() as $social)
                    <li><a class="hover:text-accent" href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer">{{ $social['label'] }}</a></li>
                @endforeach
                <li><a class="hover:text-accent" href="{{ config('naas.portal_url') }}" target="_blank" rel="noopener noreferrer">Client Portal Login</a></li>
            </ul>
            <ul class="mt-6 flex flex-wrap gap-6 text-[12px] font-semibold uppercase tracking-[0.16em] text-white/70">
                <li><a class="hover:text-accent" href="{{ route('home') }}">Home</a></li>
                <li><a class="hover:text-accent" href="{{ route('projects.index') }}">Projects</a></li>
                <li><a class="hover:text-accent" href="{{ route('services.index') }}">Services</a></li>
                <li><a class="hover:text-accent" href="{{ route('process') }}">Process</a></li>
                <li><a class="hover:text-accent" href="{{ route('portal') }}">Portal</a></li>
                <li><a class="hover:text-accent" href="{{ route('why') }}">Why NAAS</a></li>
                <li><a class="hover:text-accent" href="{{ route('locations.index') }}">Locations</a></li>
                <li><a class="hover:text-accent" href="{{ route('resources') }}">Resources</a></li>
                <li><a class="hover:text-accent" href="{{ route('costs.index') }}">Construction Cost</a></li>
                <li><a class="hover:text-accent" href="{{ route('tools.cost') }}">Cost Calculator</a></li>
                <li><a class="hover:text-accent" href="{{ route('compare.index') }}">Compare</a></li>
                <li><a class="hover:text-accent" href="{{ route('checklists.index') }}">Checklists</a></li>
                <li><a class="hover:text-accent" href="{{ route('glossary') }}">Glossary</a></li>
                <li><a class="hover:text-accent" href="{{ route('faqs') }}">FAQs</a></li>
                <li><a class="hover:text-accent" href="{{ route('guides.index') }}">Guides</a></li>
                <li><a class="hover:text-accent" href="{{ route('insights.index') }}">Insights</a></li>
                <li><a class="hover:text-accent" href="{{ route('sitemap.page') }}">Sitemap</a></li>
                <li><a class="hover:text-accent" href="{{ route('tour') }}">Schedule a Tour</a></li>
                <li><a class="hover:text-accent" href="{{ route('contact.show') }}">Contact</a></li>
            </ul>
        </div>

        <div class="bg-white p-7 text-charcoal sm:p-9">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-accent-ink">Make an enquiry</p>
            <p class="mt-3 text-sm leading-relaxed text-muted">Submit your enquiry and we’ll provide the information you need about available homes and the building process.</p>
            <form method="post" action="{{ route('contact.store') }}" class="mt-6 space-y-3">
                @csrf
                <div class="hidden" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <input class="input-naas" type="text" name="name" placeholder="Name" required>
                <input class="input-naas" type="tel" name="phone" placeholder="Phone number" required>
                <input class="input-naas" type="email" name="email" placeholder="Email address" required>
                <input type="hidden" name="project_type" value="custom">
                <input type="hidden" name="preferred_contact" value="whatsapp">
                <input type="hidden" name="consent" value="1">
                <textarea class="input-naas min-h-24" name="message" placeholder="Message" required></textarea>
                <button type="submit" class="btn-primary w-full">Submit Your Enquiry</button>
            </form>
        </div>
    </div>

    <div class="border-t border-white/10 py-5">
        <div class="container-naas flex flex-col gap-3 text-xs text-white/70 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} NAAS Developers (Pvt) Ltd. All rights reserved.</p>
            <div class="flex flex-wrap gap-5">
                <a class="hover:text-accent" href="{{ route('sitemap.page') }}">Sitemap</a>
                <a class="hover:text-accent" href="{{ route('privacy') }}">Privacy Policy</a>
                <a class="hover:text-accent" href="{{ route('terms') }}">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
