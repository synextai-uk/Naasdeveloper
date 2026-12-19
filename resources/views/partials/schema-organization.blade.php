@php
$schema = [
    '@context' => 'https://schema.org',
    '@type' => ['Organization', 'LocalBusiness'],
    'name' => \App\Support\SiteSettings::get('site_name', 'NAAS Developers'),
    'legalName' => \App\Support\SiteSettings::get('legal_name', 'NAAS Developers (Pvt) Ltd'),
    'url' => config('app.url'),
    'email' => config('naas.public_email'),
    'telephone' => '+'.config('naas.whatsapp_e164'),
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Office No. 12, 6th Floor, Airport Business Centre, Kunwar Block',
        'addressLocality' => 'Top City-1, Islamabad',
        'postalCode' => '44000',
        'addressCountry' => 'PK',
    ],
    'geo' => [
        '@type' => 'GeoCoordinates',
        'latitude' => config('naas.geo.lat'),
        'longitude' => config('naas.geo.lng'),
    ],
    'sameAs' => array_values(array_filter([
        config('naas.facebook_url'),
        config('naas.linkedin_url'),
        config('naas.website_url'),
    ])),
    'slogan' => config('naas.tagline'),
    'description' => \App\Support\SiteSettings::get('schema_description', 'Islamabad-based residential, commercial and turnkey construction — architecture, grey structure, premium finishing and renovation.'),
];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
