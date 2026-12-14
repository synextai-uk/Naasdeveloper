@php
$schema = [
    '@context' => 'https://schema.org',
    '@type' => ['Organization', 'LocalBusiness'],
    'name' => 'NAAS Developers',
    'legalName' => 'NAAS Developers (Pvt) Ltd',
    'url' => config('app.url'),
    'telephone' => '+'.config('naas.whatsapp_e164'),
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Office No. 12, 6th Floor, Airport Business Centre, Kunwar Block',
        'addressLocality' => 'Top City-1, Islamabad',
        'addressCountry' => 'PK',
    ],
    'sameAs' => array_values(array_filter([
        config('naas.facebook_url'),
        config('naas.linkedin_url'),
    ])),
    'slogan' => config('naas.tagline'),
];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
