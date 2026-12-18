<?php

return [

    'whatsapp_e164' => env('NAAS_WHATSAPP_E164', '923452207866'),

    'phone_display' => env('NAAS_PHONE_DISPLAY', '+92 345 2207866'),

    /** Secondary office line listed on business directories (WhatsApp primary remains above). */
    'phone_alt_display' => env('NAAS_PHONE_ALT_DISPLAY', '+92 330 4985146'),

    'phone_alt_e164' => env('NAAS_PHONE_ALT_E164', '923304985146'),

    'portal_url' => env('NAAS_PORTAL_URL', 'https://naas.remoffsystem.com/'),

    'address' => env(
        'NAAS_ADDRESS',
        'Office No. 12, 6th Floor, Airport Business Centre, Kunwar Block, Top City-1, Islamabad, Pakistan'
    ),

    'address_lines' => [
        'Office No. 12, 6th Floor',
        'Airport Business Centre',
        'Kunwar Block, Top City-1',
        'Islamabad, Pakistan',
    ],

    'geo' => [
        'lat' => 33.58213,
        'lng' => 72.862954,
    ],

    'facebook_url' => env('NAAS_FACEBOOK_URL', 'https://www.facebook.com/NaasDevelopers/'),

    'linkedin_url' => env('NAAS_LINKEDIN_URL', 'https://www.linkedin.com/company/naasdeveloperspk/'),

    'website_url' => env('NAAS_WEBSITE_URL', 'https://naasdeveloperspk.com/'),

    'maps_url' => env('NAAS_MAPS_URL', 'https://www.google.com/maps/search/?api=1&query=33.58213,72.862954'),

    'yellpk_url' => env('NAAS_YELLPK_URL', 'https://naas-developers.yellpk.com/'),

    'lead_notification_email' => env('LEAD_NOTIFICATION_EMAIL', 'info@naasdeveloperspk.com'),

    'public_email' => env('NAAS_PUBLIC_EMAIL', 'info@naasdeveloperspk.com'),

    /** GA4 measurement ID (e.g. G-XXXXXXXX). Leave empty until property is created. */
    'ga4_measurement_id' => env('NAAS_GA4_MEASUREMENT_ID'),

    /** Meta (Facebook) Pixel ID. Leave empty until ads are active. */
    'meta_pixel_id' => env('NAAS_META_PIXEL_ID'),

    'tagline' => 'Luxury. Precision. Permanence.',

    'subtitle' => 'Where architecture meets legacy',

    'home_headline' => 'Building More Than Residencies — We Build Legacies',

    'home_support' => 'Residential · Commercial · Turnkey construction in Islamabad',

    'commitments' => [
        'Professional Planning',
        'Dedicated Supervision',
        'Transparent Communication',
        'Quality-Focused Execution',
    ],

    'closing_line' => 'We build with integrity — every project, every detail, every handover.',

    'closing_sub' => 'From vision to home, one dedicated team. One uncompromising standard.',

    'ceo' => [
        'name' => 'Ali Hamza Gondal',
        'title' => 'Chief Executive Officer',
        'message' => 'Naas Developers (Pvt) Ltd was founded with a passion to create luxurious living through innovation, technology, and precision. My vision is to deliver complete luxury living solutions that redefine the modern lifestyle with elegance, comfort, and perfection — bringing international standards and refined design to Islamabad’s residential and commercial market.',
    ],

    'about' => [
        'NAAS Developers (Pvt) Ltd is an Islamabad-based construction and development company providing residential, commercial and turnkey building solutions. From ready-made designer villas to custom homes and commercial spaces, we bring architectural planning, construction and premium finishing together under one roof.',
        'Our services include house design, space planning, 3D visualization, grey structure construction, civil and structural works, interior finishing, renovation and remodeling. We combine professional planning, dedicated supervision, quality control and clear communication — from the first consultation to final inspection and handover.',
        'Based at Airport Business Centre, Top City-1, we serve clients across Islamabad and Rawalpindi societies who expect lasting craftsmanship. An exclusive online Client Portal keeps every milestone visible, so the home or commercial space you imagined is what you receive — on time, and to the standard we promised.',
    ],

    'team' => [
        ['name' => 'Ali Hamza Gondal', 'role' => 'CEO · Also Director, Hadi Developers (Pvt) Ltd'],
        ['name' => 'Shahzaib Gondal', 'role' => 'COO'],
        ['name' => 'Muhammad Kashi Afzal', 'role' => 'Chief Engineer'],
        ['name' => 'Zahid Iqbal Gondal', 'role' => 'Marketing Manager'],
    ],

    'process_intro' => 'Building a home should not feel complicated. Our process is designed to provide clarity, coordination and professional oversight at every stage.',

    'process_steps' => [
        ['num' => '01', 'title' => 'Consultation', 'body' => 'We understand your requirements, lifestyle, preferences, budget and project objectives.'],
        ['num' => '02', 'title' => 'Site & Project Assessment', 'body' => 'Our team evaluates the property and project requirements to establish the appropriate scope of work.'],
        ['num' => '03', 'title' => 'Design & Planning', 'body' => 'Architectural concepts, layouts, specifications and project plans are developed and finalized.'],
        ['num' => '04', 'title' => 'Cost & Scope', 'body' => 'The project scope, specifications, estimated costs and execution plan are established.'],
        ['num' => '05', 'title' => 'Construction', 'body' => 'Our project team coordinates construction activities and monitors progress throughout execution.'],
        ['num' => '06', 'title' => 'Quality Control', 'body' => 'Materials, workmanship and construction stages are inspected and monitored against defined standards.'],
        ['num' => '07', 'title' => 'Finishing', 'body' => 'Interior and exterior finishing works are completed according to the approved specifications and design.'],
        ['num' => '08', 'title' => 'Inspection & Handover', 'body' => 'The completed property undergoes final inspection before handover to the client.'],
    ],

    /*
     * Home "From Plot to Keys" build sequence. One entry per process stage;
     * `res` / `com` describe what that stage means on a residential vs commercial build.
     */
    'build_story' => [
        ['num' => '01', 'title' => 'Consultation', 'res' => 'Family brief, plot size, budget band and lifestyle needs are recorded before any drawing starts.', 'com' => 'Use case, tenancy mix, floor-area targets and investment horizon are defined with the owner.'],
        ['num' => '02', 'title' => 'Site & Project Assessment', 'res' => 'Plot boundary, setbacks, levels and access are checked against the society’s by-laws.', 'com' => 'Frontage, permissible height, parking and setback limits are assessed for the commercial plot.'],
        ['num' => '03', 'title' => 'Design & Planning', 'res' => 'Layouts, elevations and 3D views are developed until the home reads right on paper.', 'com' => 'Podium, typical floors, core and façade are planned for efficiency and leasable area.'],
        ['num' => '04', 'title' => 'Cost & Scope', 'res' => 'Grey structure and finishing scope, specifications and the payment schedule are fixed in writing.', 'com' => 'BOQ, phasing and milestone-linked payments are agreed before mobilisation.'],
        ['num' => '05', 'title' => 'Construction', 'res' => 'Foundation, plinth, RCC frame, slabs and brickwork rise floor by floor under supervision.', 'com' => 'Raft, core and typical floors climb in sequence with crane-supported RCC work.'],
        ['num' => '06', 'title' => 'Quality Control', 'res' => 'Steel, concrete, plumbing and electrical rough-ins are inspected before they are covered.', 'com' => 'Each floor’s structure and MEP risers are checked against drawings before close-up.'],
        ['num' => '07', 'title' => 'Finishing', 'res' => 'Glazing, stone, timber, fixtures and lighting bring the approved design to life.', 'com' => 'Curtain wall, lobby, common areas and services are completed to specification.'],
        ['num' => '08', 'title' => 'Inspection & Handover', 'res' => 'A final walkthrough and snag list are closed out, then the keys are handed over.', 'com' => 'Final inspection, as-built documents and handover of a building ready to occupy.'],
    ],

    'services_intro' => 'From the first concept to the final finishing touch, Naas Developers provides integrated construction and development services designed to simplify the building experience.',

    'services' => [
        'architecture-planning' => [
            'title' => 'Architecture & Planning',
            'nav' => 'Architecture & Planning',
            'excerpt' => 'Concepts, layouts, visualization and approvals — clarity before construction begins.',
            'who' => 'Homeowners and commercial clients who want a coordinated design brief before build.',
            'inclusions' => [
                'Architectural planning',
                'House design',
                'Space planning',
                '3D visualization',
                'Pre-construction planning',
                'Approvals and documentation',
            ],
            'faqs' => [
                ['q' => 'Do you handle society and authority approvals?', 'a' => 'We support approvals and documentation as part of pre-construction planning. Requirements vary by location and project type — we clarify scope during consultation.'],
                ['q' => 'Can you work from an existing plot and lifestyle brief?', 'a' => 'Yes. Consultation captures how you live, host, and move through the home so layouts reflect daily use — not only elevations.'],
                ['q' => 'Is 3D visualization included?', 'a' => '3D visualization is part of our architecture and planning capability. We confirm deliverables when the design scope is set.'],
                ['q' => 'Can architecture be commissioned without construction?', 'a' => 'Yes. Architecture & planning can be engaged as a standalone service, or as the first phase of a turnkey build with NAAS.'],
                ['q' => 'How long does design typically take?', 'a' => 'Duration depends on plot complexity, revision cycles and approval requirements. We outline a design programme after consultation and site assessment.'],
            ],
        ],
        'complete-construction' => [
            'title' => 'Complete Construction',
            'nav' => 'Complete Construction',
            'excerpt' => 'Grey structure to exterior development with coordinated civil, structural and MEP works.',
            'who' => 'Clients who need end-to-end construction execution with dedicated supervision.',
            'inclusions' => [
                'Grey structure',
                'Civil works',
                'Structural construction',
                'Electrical works',
                'Plumbing',
                'HVAC / MEP coordination',
                'Exterior development',
            ],
            'faqs' => [
                ['q' => 'What does grey structure include?', 'a' => 'Grey structure covers the structural shell and related civil works defined in your agreed scope. We document inclusions and exclusions before construction starts.'],
                ['q' => 'How do you supervise each project?', 'a' => 'Our approach combines professional planning, dedicated supervision and transparent communication through each stage of execution.'],
                ['q' => 'Can construction progress be tracked online?', 'a' => 'Yes. Clients use our exclusive Client Portal for milestone visibility during the build.'],
                ['q' => 'Do you manage electrical, plumbing and HVAC?', 'a' => 'MEP coordination is part of complete construction packages as defined in your scope — electrical, plumbing and HVAC are planned with the structure, not as afterthoughts.'],
                ['q' => 'What if site conditions change mid-build?', 'a' => 'Material or sequence changes are documented for cost and programme impact before execution, so decisions stay transparent.'],
            ],
        ],
        'interior-finishing' => [
            'title' => 'Interior & Finishing',
            'nav' => 'Interior & Finishing',
            'excerpt' => 'Premium interiors — flooring, kitchens, bathrooms, joinery, lighting and decorative finishes.',
            'who' => 'Clients completing a new build or upgrading interiors to an agreed specification.',
            'inclusions' => [
                'Flooring',
                'Kitchens',
                'Bathrooms',
                'Woodwork',
                'False ceilings',
                'Paint and decorative finishes',
                'Lighting',
                'Customized finishing',
            ],
            'faqs' => [
                ['q' => 'Can finishing selections be customized?', 'a' => 'Yes. Finishes are tailored to modern, luxury or classic directions based on your brief and approved samples.'],
                ['q' => 'Should samples be reviewed on site?', 'a' => 'Where practical, review samples in the space where they will be installed — light and surrounding materials change how finishes read.'],
                ['q' => 'Do you coordinate finishing with construction?', 'a' => 'Turnkey projects keep planning, construction and finishing under one coordinated team so decisions stay aligned.'],
                ['q' => 'Which rooms are typically included?', 'a' => 'Scopes often cover flooring, kitchens, bathrooms, woodwork, false ceilings, paint, lighting and decorative finishes — confirmed item by item in your package.'],
                ['q' => 'Can finishing start on an existing grey structure?', 'a' => 'Yes. We assess the existing shell and define a finishing scope that matches its condition and your design direction.'],
            ],
        ],
        'renovation-remodeling' => [
            'title' => 'Renovation & Remodeling',
            'nav' => 'Renovation & Remodeling',
            'excerpt' => 'Thoughtful upgrades that improve how a property works — then how it looks.',
            'who' => 'Owners of existing homes or commercial spaces who need layout, kitchen or interior modernization.',
            'inclusions' => [
                'Planned renovation',
                'Remodeling',
                'Modernization solutions',
                'Layout and circulation improvements',
                'Kitchen and interior refreshes',
            ],
            'faqs' => [
                ['q' => 'Should renovation start with finishes or layout?', 'a' => 'Start by identifying what needs to change functionally — circulation, storage, lighting — then select finishes that support those priorities.'],
                ['q' => 'Can you renovate without a full rebuild?', 'a' => 'Often yes. We assess existing conditions and define a scope that separates essential improvements from purely cosmetic changes.'],
                ['q' => 'How do we define renovation scope?', 'a' => 'Consultation and site assessment establish priorities, then cost and scope are agreed before work proceeds.'],
                ['q' => 'Can occupied homes be renovated in phases?', 'a' => 'Where practical, we phase work to reduce disruption — kitchens, baths or floors sequenced around how you use the home.'],
                ['q' => 'Do renovations include MEP updates?', 'a' => 'Electrical, plumbing or HVAC updates can be included when the assessment shows they are required for safety or the new layout.'],
            ],
        ],
    ],

    /*
    | Featured works (CMS featured flag preferred on home; these backfill / marketing).
    */
    'featured_projects' => [
        [
            'title' => 'Hadi Tower',
            'type' => 'Commercial',
            'meta' => 'TopCity-1, Islamabad (near IIAP)',
            'slug' => 'hadi-tower',
        ],
        [
            'title' => 'Bahria Enclave Residence',
            'type' => 'Residential',
            'meta' => '2 Kanal · Bahria Enclave, Islamabad',
            'slug' => 'bahria-enclave-residence',
        ],
        [
            'title' => 'Eighteen Estate Residence',
            'type' => 'Residential',
            'meta' => '4 Kanal · Eighteen, Islamabad',
            'slug' => 'eighteen-estate-residence',
        ],
    ],

    'project_types' => [
        'custom' => 'Custom home',
        'villa' => 'Villa interest',
        'commercial' => 'Commercial',
        'renovation' => 'Renovation',
        'architecture' => 'Architecture only',
        'other' => 'Other',
    ],
];
