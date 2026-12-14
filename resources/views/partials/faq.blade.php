@props(['faqs' => []])

@if (count($faqs))
    <div class="mt-10 space-y-3" itemscope itemtype="https://schema.org/FAQPage">
        @foreach ($faqs as $i => $faq)
            <div class="border border-ink/10 bg-white" data-faq-item itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                <button
                    type="button"
                    class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left text-sm font-semibold text-ink"
                    data-faq-button
                    aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                >
                    <span itemprop="name">{{ $faq['q'] }}</span>
                    <span class="text-accent-deep" aria-hidden="true">+</span>
                </button>
                <div
                    class="{{ $i === 0 ? '' : 'hidden' }} border-t border-ink/10 px-5 py-4 text-sm leading-relaxed text-ink/75"
                    data-faq-panel
                    itemscope
                    itemprop="acceptedAnswer"
                    itemtype="https://schema.org/Answer"
                >
                    <p itemprop="text">{{ $faq['a'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endif
