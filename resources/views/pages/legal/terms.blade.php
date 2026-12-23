@extends('layouts.app')

@section('title', 'Terms of Use | NAAS Developers')
@section('meta_description', 'Terms of use for the NAAS Developers website. Website content is informational and does not form a construction contract.')

@section('content')
<section class="section-y bg-white">
    <div class="container-naas max-w-3xl">
        <h1 class="heading-lg">{{ \App\Support\Cms::visibleHeading('Terms of Use') }}</h1>
        <p class="mt-2 text-sm text-ink/70">Last updated: {{ date('F j, Y') }}</p>
        <div class="prose-naas mt-8 space-y-4">
            <p>{{ \App\Support\Cms::leadCopy('Terms of use for the NAAS Developers website. Content is informational and does not form a construction contract.') }}</p>
            <p>By using naasdeveloperspk.com you agree to these terms. If you do not agree, please do not use the site.</p>
            <h2 class="heading-md !text-xl">Informational content</h2>
            <p>Project descriptions, services and process information on this website are for general information. They do not constitute a binding quotation, specification or construction contract. Formal agreements are issued separately.</p>
            <h2 class="heading-md !text-xl">Client Portal</h2>
            <p>The Client Portal is provided via a third-party system (Remoff). Use of that system is subject to its own terms and access controls.</p>
            <h2 class="heading-md !text-xl">Intellectual property</h2>
            <p>Website content, branding and materials remain the property of NAAS Developers unless otherwise stated.</p>
            <h2 class="heading-md !text-xl">Limitation</h2>
            <p>We aim to keep information accurate but do not warrant completeness. To the fullest extent permitted by law, NAAS is not liable for losses arising from reliance on website content alone.</p>
            <h2 class="heading-md !text-xl">Contact</h2>
            <p>Questions about these terms: use our <a class="link-accent" href="{{ route('contact.show') }}">contact page</a>.</p>
        </div>
    </div>
</section>
@include('partials.cms-faqs')
@endsection
