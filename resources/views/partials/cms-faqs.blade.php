@php
    $cmsFaqs = $faqs ?? \App\Support\Cms::currentFaqs();
@endphp
@if (! empty($cmsFaqs))
<section class="section-y bg-paper">
    <div class="container-naas max-w-3xl">
        <h2 class="heading-md">FAQs</h2>
        @include('partials.faq', ['faqs' => $cmsFaqs])
    </div>
</section>
@include('partials.schema-faq', ['faqs' => $cmsFaqs])
@endif
