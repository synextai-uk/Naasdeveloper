@extends('layouts.app')

@section('title', 'Privacy Policy | NAAS Developers')
@section('meta_description', 'Privacy policy for naasdeveloperspk.com — how NAAS Developers handles enquiry data and site analytics.')

@section('content')
<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        <h1 class="heading-lg">{{ \App\Support\Cms::visibleHeading('Privacy Policy') }}</h1>
        <p class="mt-2 text-sm text-ink/70">Last updated: {{ date('F j, Y') }}</p>
        <div class="prose-naas mt-8 space-y-4">
            <p>{{ \App\Support\Cms::leadCopy('Privacy policy for naasdeveloperspk.com. NAAS Developers explains how enquiry data and site analytics are handled.') }}</p>
            <p>NAAS Developers (Pvt) Ltd (“we”) operates naasdeveloperspk.com. This notice explains how we handle information submitted through our website.</p>
            <h2 class="heading-md !text-xl">Information we collect</h2>
            <p>When you submit the contact form we collect your name, phone number, email address, project details and message. We may also receive technical data such as IP address and browser type via hosting and analytics tools.</p>
            <h2 class="heading-md !text-xl">How we use it</h2>
            <p>We use enquiry data to respond to your request and to follow up about NAAS services. We do not sell your personal information.</p>
            <h2 class="heading-md !text-xl">Retention</h2>
            <p>Enquiry records are kept for as long as needed to manage client conversations and legitimate business records, then deleted or anonymised when no longer required.</p>
            <h2 class="heading-md !text-xl">Cookies & analytics</h2>
            <p>We may use essential cookies for site operation and analytics tools to understand aggregate traffic. Non-essential cookies will be disclosed when enabled.</p>
            <h2 class="heading-md !text-xl">Contact</h2>
            <p>For privacy requests, contact us via the <a class="link-accent" href="{{ route('contact.show') }}">contact form</a> or WhatsApp at {{ config('naas.phone_display') }}.</p>
        </div>
    </div>
</section>
@include('partials.cms-faqs')
@endsection
