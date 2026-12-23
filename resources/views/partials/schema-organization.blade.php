@php
$site = $site ?? \App\Support\SiteSettings::all();
$logo = \App\Support\SiteSettings::logoUrl();
$schema = [
    '@context' => 'https://schema.org',
    '@type' => ['Organization', 'LocalBusiness', 'HomeAndConstructionBusiness'],
    '@id' => rtrim(config('app.url'), '/').'/#organization',
    'name' => $site['site_name'] ?? 'NAAS Developers',
    'legalName' => $site['legal_name'] ?? 'NAAS Developers (Pvt) Ltd',
    'url' => config('app.url'),
    'email' => config('naas.public_email'),
    'telephone' => '+'.config('naas.whatsapp_e164'),
    'image' => \App\Support\SiteSettings::ogImageUrl(),
    'logo' => [
        '@type' => 'ImageObject',
        'url' => $logo,
    ],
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
    'areaServed' => [
        ['@type' => 'City', 'name' => 'Islamabad'],
        ['@type' => 'City', 'name' => 'Rawalpindi'],
    ],
    'openingHoursSpecification' => [[
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
        'opens' => '10:00',
        'closes' => '18:00',
    ]],
    'contactPoint' => [[
        '@type' => 'ContactPoint',
        'telephone' => '+'.config('naas.whatsapp_e164'),
        'contactType' => 'customer service',
        'areaServed' => 'PK',
        'availableLanguage' => ['English', 'Urdu'],
    ]],
    'founder' => [
        '@type' => 'Person',
        'name' => data_get($site, 'ceo.name', config('naas.ceo.name', 'Ali Hamza Gondal')),
        'jobTitle' => 'Chief Executive Officer',
    ],
    'sameAs' => array_values(array_filter([
        config('naas.facebook_url'),
        config('naas.linkedin_url'),
        config('naas.website_url'),
        config('naas.maps_url'),
    ])),
    'slogan' => config('naas.tagline'),
    'description' => $site['schema_description'] ?? 'Islamabad-based residential, commercial and turnkey construction — architecture, grey structure, premium finishing and renovation.',
];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
