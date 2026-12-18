<?php

/**
 * Extended marketing, SEO/GEO/AEO and page content for NAAS Developers.
 */

return [

    'social' => [
        ['label' => 'LinkedIn', 'url' => env('NAAS_LINKEDIN_URL', 'https://www.linkedin.com/company/naasdeveloperspk/')],
        ['label' => 'Facebook', 'url' => env('NAAS_FACEBOOK_URL', 'https://www.facebook.com/NaasDevelopers/')],
        ['label' => 'WhatsApp', 'url' => 'https://wa.me/'.env('NAAS_WHATSAPP_E164', '923452207866')],
        ['label' => 'Google Maps', 'url' => 'https://www.google.com/maps/search/?api=1&query=33.58213,72.862954'],
        ['label' => 'YellPK', 'url' => 'https://naas-developers.yellpk.com/'],
        ['label' => 'Website', 'url' => env('NAAS_WEBSITE_URL', 'https://naasdeveloperspk.com/')],
    ],

    'stats' => [
        ['value' => '1–4', 'suffix' => 'Kanal', 'label' => 'Typical residential plots'],
        ['value' => '8', 'suffix' => 'stages', 'label' => 'Defined delivery process'],
        ['value' => '4', 'suffix' => 'services', 'label' => 'Integrated under one roof'],
        ['value' => 'ISB', 'suffix' => '+ RWP', 'label' => 'Primary coverage area'],
    ],

    'why_pillars' => [
        ['title' => 'One coordinated team', 'body' => 'Architecture, grey structure, finishing and renovation sit under one accountable team — fewer handoffs, clearer decisions.'],
        ['title' => 'Transparent milestones', 'body' => 'Named stages, documented scope and Client Portal visibility so progress is easier to understand.'],
        ['title' => 'Islamabad craftsmanship', 'body' => 'Local society knowledge across Top City, Bahria, DHA, Eighteen and commercial corridors near IIAP.'],
        ['title' => 'Luxury with permanence', 'body' => 'Materials, detailing and supervision chosen for how a home or commercial space performs years after handover.'],
    ],

    'coverage_areas' => [
        [
            'name' => 'Top City-1',
            'slug' => 'top-city-1',
            'blurb' => 'Residential villas and commercial works near Islamabad International Airport, including Airport Business Centre.',
            'body' => 'Top City-1 sits on the airport corridor — a practical address for homeowners and commercial clients who want proximity to Islamabad International Airport with coordinated villa and tower delivery. NAAS Developers is based at Airport Business Centre, Kunwar Block, and delivers residential and commercial construction with architecture, grey structure and finishing under one team.',
        ],
        [
            'name' => 'Bahria Enclave',
            'slug' => 'bahria-enclave',
            'blurb' => 'Custom 1–2 Kanal residences planned around family living, privacy and lasting finishes.',
            'body' => 'Bahria Enclave homes reward careful planning for guest-family privacy, outdoor living and finish quality. NAAS shapes 1–2 Kanal residences around how households actually live — then executes structure and interiors with the same accountable team.',
        ],
        [
            'name' => 'Bahria Town',
            'slug' => 'bahria-town',
            'blurb' => 'Homes and arcade-scale commercial work across Rawalpindi / Islamabad Bahria sectors.',
            'body' => 'Across Bahria Town sectors, NAAS delivers custom homes and commercial works that respect society context, circulation and presentation standards — from residential layouts to arcade-scale commercial spaces.',
        ],
        [
            'name' => 'Eighteen',
            'slug' => 'eighteen',
            'blurb' => 'Large-plot estate residences where privacy, outdoor living and coordinated finishing matter most.',
            'body' => 'Eighteen estate plots amplify the value of early design clarity. Privacy, outdoor rooms and guest-family relationships need to be resolved before construction — then delivered through coordinated finishing and Client Portal milestone visibility.',
        ],
        [
            'name' => 'DHA Islamabad',
            'slug' => 'dha-islamabad',
            'blurb' => 'Custom villas with careful planning for society rules, lifestyle brief and premium interiors.',
            'body' => 'DHA Islamabad villas require society-aware planning and premium interior discipline. NAAS supports architecture, complete construction and finishing so lifestyle briefs stay intact from drawings to handover.',
        ],
        [
            'name' => 'Faisal Town',
            'slug' => 'faisal-town',
            'blurb' => '1 Kanal villas and turnkey builds shaped for everyday circulation and modern finishes.',
            'body' => 'In Faisal Town, efficient 1 Kanal planning and modern finishing make daily living feel intentional. Turnkey engagements keep design, structure and interiors aligned under one NAAS team.',
        ],
        [
            'name' => 'Blue Area',
            'slug' => 'blue-area',
            'blurb' => 'Corporate and commercial addresses requiring coordinated structure, MEP and presentation.',
            'body' => 'Blue Area commercial addresses demand coordinated structure, MEP and front-of-house presentation. NAAS works with clients on planning, construction coordination and finishing standards suited to corporate and retail use.',
        ],
        [
            'name' => 'Murree Expressway',
            'slug' => 'murree',
            'blurb' => 'Hillside commercial and apartment development experience along Musyari / Murree corridor.',
            'body' => 'Along the Murree Expressway corridor, hillside and climate context shape access, structure and finishing. NAAS brings commercial and apartment development experience — including works such as Casablanca Murree — with clear scope before build.',
        ],
    ],

    'guides' => [
        'turnkey-home-construction-islamabad' => [
            'title' => 'Turnkey Home Construction in Islamabad',
            'excerpt' => 'What turnkey really includes — design, grey structure, finishing and Client Portal milestones.',
            'meta' => 'Guide to turnkey villa construction in Islamabad with NAAS Developers — process, inclusions and how to start.',
            'sections' => [
                ['h' => 'What “turnkey” should mean', 'p' => 'Turnkey is more than a slogan. At NAAS it means architecture & planning, complete construction and interior finishing can sit under one accountable team — so decisions do not fragment across disconnected contractors.'],
                ['h' => 'Typical plot sizes', 'p' => 'Residential turnkey work commonly spans about 1 Kanal to 4 Kanal estate plots across societies such as Top City-1, Bahria Enclave, DHA Islamabad and Eighteen.'],
                ['h' => 'How progress stays visible', 'p' => 'During construction, active clients follow milestones through the Remoff Client Portal — progress photos, stage status and payment clarity alongside WhatsApp and site visits.'],
                ['h' => 'How to start', 'p' => 'Schedule a tour or consultation. Share society, plot size, budget band and whether you need design-led, full turnkey or finishing-only support.'],
            ],
            'faqs' => [
                ['q' => 'Is architecture included in turnkey?', 'a' => 'It can be. Many clients begin with Architecture & Planning, then continue into construction and finishing with the same team.'],
                ['q' => 'Can I change finishes mid-project?', 'a' => 'Yes, within practical constraints. Changes are documented for cost and sequence impact before execution.'],
                ['q' => 'Do you work outside Islamabad?', 'a' => 'Primary coverage is Islamabad and Rawalpindi societies, with select corridor experience such as Murree Expressway commercial works.'],
                ['q' => 'How long does turnkey take?', 'a' => 'Timelines depend on plot, design complexity, approvals and finishing scope. We set a realistic programme after assessment and design freeze.'],
                ['q' => 'Who do I contact?', 'a' => 'Call or WhatsApp +92 345 2207866, or use Schedule a Tour on naasdeveloperspk.com.'],
            ],
        ],
        'grey-structure-vs-finishing' => [
            'title' => 'Grey Structure vs Finishing — What Clients Should Know',
            'excerpt' => 'Understand the shell versus the living layer — and why coordination between them matters.',
            'meta' => 'Grey structure vs interior finishing explained for Islamabad home builders — scope, sequence and quality gates.',
            'sections' => [
                ['h' => 'Grey structure', 'p' => 'Grey structure covers the structural shell and related civil works defined in your agreed scope. Clarity on inclusions and exclusions before pouring concrete protects budget and programme.'],
                ['h' => 'Interior & finishing', 'p' => 'Finishing is the living layer — kitchens, baths, joinery, floors, ceilings and lighting. Sample-led decisions reduce mid-build regret.'],
                ['h' => 'Why one team helps', 'p' => 'When structure and finishing teams do not talk, MEP clashes and finish compromises appear late. Integrated delivery keeps drawings, services and interiors aligned.'],
                ['h' => 'Quality gates', 'p' => 'NAAS inspects materials and workmanship against defined standards at named stages — then closes with final inspection before handover.'],
            ],
            'faqs' => [
                ['q' => 'Can I hire NAAS for grey structure only?', 'a' => 'Yes. Complete Construction can be engaged for structure and related works; finishing can follow later or with NAAS Interior & Finishing.'],
                ['q' => 'When should finishing samples be locked?', 'a' => 'As early as practical after design freeze — ideally before MEP and joinery pathways are constrained on site.'],
                ['q' => 'Is MEP part of grey structure?', 'a' => 'MEP coordination is planned with the structure in complete construction packages as defined in your scope.'],
                ['q' => 'How do I track both phases?', 'a' => 'Active clients use the Client Portal for milestone visibility across construction stages.'],
                ['q' => 'What if I already have structure?', 'a' => 'We can assess existing work and propose a finishing or renovation scope that respects what is already built.'],
            ],
        ],
        'client-portal-construction-tracking' => [
            'title' => 'Client Portal Construction Tracking',
            'excerpt' => 'How Remoff portal milestones, photos and payment clarity reduce surprise for NAAS clients.',
            'meta' => 'NAAS Client Portal guide — progress photos, milestones and payment clarity for Islamabad construction projects.',
            'sections' => [
                ['h' => 'Why portals matter', 'p' => 'WhatsApp updates are useful; a durable milestone record is better. The portal gives stakeholders a structured view of progress.'],
                ['h' => 'What you typically see', 'p' => 'Progress photos, named stages, stage notes and payment alignment against the agreed plan — depending on engagement scope.'],
                ['h' => 'Who gets access', 'p' => 'Credentials are issued to active clients after kick-off for stakeholders agreed in your engagement.'],
                ['h' => 'It complements, not replaces', 'p' => 'Site visits and direct communication continue. The portal reduces ambiguity for busy or overseas clients.'],
            ],
            'faqs' => [
                ['q' => 'Is the portal mobile-friendly?', 'a' => 'Yes. Remoff Client Portal works in desktop and mobile browsers.'],
                ['q' => 'When do I receive login details?', 'a' => 'Typically after engagement and kick-off, as construction stages begin.'],
                ['q' => 'Can commercial projects use it?', 'a' => 'Yes. Commercial stakeholders agreed in the engagement can follow milestones online.'],
                ['q' => 'Where do I log in?', 'a' => 'Use the Client Portal page on this site, or open https://naas.remoffsystem.com/ directly.'],
                ['q' => 'How do I become a portal client?', 'a' => 'Start with a tour or enquiry. Portal access follows once your project is underway.'],
            ],
        ],
        'renovation-remodeling-islamabad' => [
            'title' => 'Home Renovation & Remodeling in Islamabad',
            'excerpt' => 'Function-first remodels — kitchens, layouts and interiors planned before demolition.',
            'meta' => 'Islamabad home renovation with NAAS — layout, kitchens, lighting and phased remodeling guidance.',
            'sections' => [
                ['h' => 'Start with how you live', 'p' => 'Successful remodels begin with functional priorities — circulation, kitchens, light and storage — not only finishes.'],
                ['h' => 'Phased where needed', 'p' => 'Where occupancy matters, we discuss sequencing so disruption is planned rather than accidental.'],
                ['h' => 'Document inclusions', 'p' => 'Clear inclusions and exclusions before demolition or fit-out protect relationships and budgets.'],
                ['h' => 'When to call NAAS', 'p' => 'If you need coordinated renovation with the same quality discipline as new builds — from assessment through finishing.'],
            ],
            'faqs' => [
                ['q' => 'Do you remodel occupied homes?', 'a' => 'Often yes, with a phased plan. We discuss constraints during assessment.'],
                ['q' => 'Can renovation include structural changes?', 'a' => 'Where feasible and approved, structural adjustments are scoped carefully before work begins.'],
                ['q' => 'Is design support available?', 'a' => 'Yes. Architecture & planning or finishing design can precede remodel execution.'],
                ['q' => 'How do I get a quote?', 'a' => 'Share property photos, location and priorities via enquiry or WhatsApp — then we arrange assessment.'],
                ['q' => 'Which areas do you cover?', 'a' => 'Islamabad and Rawalpindi societies listed on our Locations pages, plus select corridor projects.'],
            ],
        ],
        'commercial-construction-islamabad' => [
            'title' => 'Commercial Construction in Islamabad',
            'excerpt' => 'Towers, arcades and business centres — structure, MEP coordination and presentation standards.',
            'meta' => 'Commercial construction Islamabad — NAAS Developers towers, arcades, MEP coordination and Client Portal tracking.',
            'sections' => [
                ['h' => 'Commercial clarity', 'p' => 'Commercial projects succeed when space use, visitor flow, deliveries and services are planned early — not after the façade is fixed.'],
                ['h' => 'What we coordinate', 'p' => 'Planning, civil/structural works, electrical, plumbing and HVAC / MEP coordination as defined in scope, plus finishing standards suited to the brand or tenant mix.'],
                ['h' => 'Portfolio context', 'p' => 'Selected works include commercial addresses such as Hadi Tower in TopCity-1 and corridor developments like Casablanca Murree.'],
                ['h' => 'Stakeholder visibility', 'p' => 'Client Portal access keeps agreed stakeholders aligned on milestones and documentation.'],
            ],
            'faqs' => [
                ['q' => 'Do you build commercial towers?', 'a' => 'We deliver commercial construction for towers, arcades and business centres according to agreed scope — enquire with location and use.'],
                ['q' => 'Can you work with our architect?', 'a' => 'Yes. We can execute from provided documentation or contribute planning support as needed.'],
                ['q' => 'How are variations handled?', 'a' => 'Documented for cost and programme impact before execution.'],
                ['q' => 'Is Blue Area in coverage?', 'a' => 'Yes — see our Blue Area location page for commercial focus.'],
                ['q' => 'How do we start?', 'a' => 'Schedule a walkthrough or send an enquiry with location, floors/area and required services.'],
            ],
        ],
    ],

    'portal_features' => [
        ['title' => 'Progress photos', 'body' => 'Verified site photos tied to stages so you can see structure, services and finishing evolve over time.'],
        ['title' => 'Named milestones', 'body' => 'Follow consultation through grey structure, MEP, finishing and handover with clear stage language.'],
        ['title' => 'Payment alignment', 'body' => 'Keep financial commitments visible against agreed stages and documented variations.'],
        ['title' => 'Document access', 'body' => 'Access drawings, approvals notes and agreed specifications in one place instead of scattered chats.'],
        ['title' => 'Fewer surprises', 'body' => 'Transparent communication reduces ambiguity — especially valuable for overseas or busy clients.'],
        ['title' => 'Secure login', 'body' => 'Clients receive portal credentials after engagement; login opens the Remoff Client Portal in a new tab.'],
    ],

    'portal_faqs' => [
        ['q' => 'Who gets Client Portal access?', 'a' => 'Active NAAS clients receive login credentials after project kick-off. Access is for stakeholders agreed in your engagement.'],
        ['q' => 'What can I see in the portal?', 'a' => 'Typical visibility includes milestone status, progress photos, stage notes and payment clarity against the agreed plan.'],
        ['q' => 'Is the portal available on mobile?', 'a' => 'Yes. The Remoff Client Portal is designed for desktop and mobile browsers so you can check updates anywhere.'],
        ['q' => 'Does the portal replace WhatsApp or site visits?', 'a' => 'No. It complements direct communication and site reviews by giving a structured record of progress.'],
        ['q' => 'How do I get started?', 'a' => 'Enquire about your project. Once work begins, we issue portal access and walk you through how to follow milestones.'],
    ],

    'process_highlights' => [
        ['title' => 'Clarity before concrete', 'body' => 'Scope, specifications and estimated costs are established before major construction commitments.'],
        ['title' => 'Supervision you can name', 'body' => 'Dedicated oversight keeps materials, workmanship and stage gates aligned to the agreed standard.'],
        ['title' => 'Portal-backed transparency', 'body' => 'During construction, clients track milestones online while decisions stay documented.'],
        ['title' => 'Inspection before keys', 'body' => 'Final inspection and handover close the loop so delivery matches what was promised.'],
    ],

    'process_faqs' => [
        ['q' => 'How long does a typical custom home take?', 'a' => 'Timelines depend on plot size, design complexity, approvals and finishing scope. We establish a realistic programme after site assessment and design freeze.'],
        ['q' => 'When do I get access to the Client Portal?', 'a' => 'Portal access is typically issued after engagement and kick-off, so milestone tracking begins as construction stages start.'],
        ['q' => 'Can I change finishes mid-project?', 'a' => 'Yes, within practical constraints. Changes are documented for cost, sequence and quality impact before they are executed.'],
        ['q' => 'Do you manage society approvals?', 'a' => 'We support approvals and documentation as part of pre-construction planning. Exact requirements vary by society and project type.'],
        ['q' => 'What happens at handover?', 'a' => 'The completed property undergoes final inspection against the agreed scope. Keys and closing documentation follow a successful inspection.'],
    ],

    'tour_intents' => [
        'plot_visit' => 'Visit my plot / site',
        'office_meeting' => 'Meet at NAAS office',
        'design_review' => 'Design / 3D review meeting',
        'villa_tour' => 'View a ready villa or similar home',
        'commercial_walkthrough' => 'Commercial space walkthrough',
        'virtual_call' => 'Virtual consultation (video / call)',
    ],

    'tour_benefits' => [
        ['title' => 'Clear brief capture', 'body' => 'We document lifestyle needs, plot constraints, budget band and preferred services in one structured conversation.'],
        ['title' => 'Honest feasibility', 'body' => 'You leave with a clearer sense of what is practical for your society, timeline and finishing direction.'],
        ['title' => 'Next-step roadmap', 'body' => 'We outline whether architecture, turnkey construction, finishing or renovation is the right starting point.'],
        ['title' => 'No pressure theatre', 'body' => 'Tours and meetings are consultative — designed to reduce ambiguity, not rush signatures.'],
    ],

    'tour_faqs' => [
        ['q' => 'What happens after I submit a tour request?', 'a' => 'Our team confirms availability by WhatsApp, call or email — usually within one business day — and shares what to bring or prepare.'],
        ['q' => 'Can I visit my plot with NAAS?', 'a' => 'Yes. Select “Visit my plot / site” as the tour intent. Site assessment is part of how we establish scope before design and costing.'],
        ['q' => 'Do I need to pay for a first consultation?', 'a' => 'Initial tours and consultations are arranged to understand your brief. Any paid design or assessment packages are explained before you commit.'],
        ['q' => 'Can overseas clients book a virtual consultation?', 'a' => 'Yes. Choose the virtual consultation option — we can review plots, priorities and next steps by video or call.'],
        ['q' => 'What should I prepare for the meeting?', 'a' => 'Plot or property details, approximate budget band, society name, and whether you need architecture, turnkey construction, finishing or renovation.'],
    ],

    'global_faqs' => [
        ['q' => 'What does NAAS Developers build in Islamabad?', 'a' => 'NAAS Developers (Pvt) Ltd delivers residential, commercial and turnkey construction — including architecture & planning, grey structure, interior finishing, and renovation across Islamabad and Rawalpindi societies.'],
        ['q' => 'Where is the NAAS office?', 'a' => 'Office No. 12, 6th Floor, Airport Business Centre, Kunwar Block, Top City-1, Islamabad. Call or WhatsApp +92 345 2207866.'],
        ['q' => 'Do you offer turnkey home construction?', 'a' => 'Yes. Turnkey projects coordinate design, construction and finishing under one team, with milestone visibility through the Client Portal.'],
        ['q' => 'Which plot sizes do you typically work on?', 'a' => 'Residential work commonly ranges from about 1 Kanal to 4 Kanal estate plots, alongside commercial towers, arcades and business centres.'],
        ['q' => 'How do I start a project with NAAS?', 'a' => 'Schedule a tour or consultation via the contact form, WhatsApp +92 345 2207866, or visit the office. Share location, plot size and the services you need.'],
        ['q' => 'Is there a Client Portal for tracking progress?', 'a' => 'Yes. Active clients use the Remoff Client Portal for progress photos, stage visibility and payment clarity.'],
        ['q' => 'Do you renovate existing homes?', 'a' => 'Yes. Renovation & remodeling starts with functional priorities — layout, kitchens, lighting — then finishes that support those goals.'],
        ['q' => 'Who leads NAAS Developers?', 'a' => 'Ali Hamza Gondal is Chief Executive Officer. Leadership also includes COO Shahzaib Gondal, Chief Engineer Muhammad Kashi Afzal, and Marketing Manager Zahid Iqbal Gondal.'],
    ],

    'about_values' => [
        ['title' => 'Integrity', 'body' => 'We build with integrity — every project, every detail, every handover.'],
        ['title' => 'Precision', 'body' => 'Specifications, samples and stage gates keep quality measurable, not vague.'],
        ['title' => 'Permanence', 'body' => 'Homes and commercial spaces are designed to perform beyond the first season of occupancy.'],
        ['title' => 'Clarity', 'body' => 'Transparent communication and portal milestones reduce uncertainty for families and investors.'],
    ],

    'about_milestones' => [
        ['label' => 'Focus', 'text' => 'Islamabad & Rawalpindi residential and commercial delivery'],
        ['label' => 'Model', 'text' => 'Architecture + construction + finishing under one roof'],
        ['label' => 'Transparency', 'text' => 'Exclusive Client Portal for milestone visibility'],
        ['label' => 'Office', 'text' => 'Airport Business Centre, Top City-1'],
    ],

    'project_default_faqs' => [
        'residential' => [
            ['q' => 'Can NAAS deliver a similar home on my plot?', 'a' => 'Yes. Share your society, plot size and lifestyle priorities. We assess site conditions and define architecture, construction and finishing scope around your brief.'],
            ['q' => 'What plot sizes do you typically build?', 'a' => 'Residential work commonly spans about 1 Kanal to 4 Kanal estate plots, with layouts tailored to how your family lives and hosts.'],
            ['q' => 'Do you handle grey structure and finishing together?', 'a' => 'Turnkey engagements keep structure and finishing under one coordinated team so decisions stay aligned from drawings to handover.'],
            ['q' => 'How do I track construction progress?', 'a' => 'Active clients use the NAAS Client Portal for milestone visibility, progress photos and payment clarity against agreed stages.'],
            ['q' => 'What is the first step?', 'a' => 'Schedule a consultation or site visit. Bring plot details, approximate budget band and whether you need design-only, turnkey or finishing support.'],
        ],
        'commercial' => [
            ['q' => 'Can NAAS deliver a similar commercial project?', 'a' => 'Yes. Share location, intended use (tower, arcade, offices) and required services. We clarify planning, structure, MEP coordination and finishing standards.'],
            ['q' => 'Do you coordinate MEP and exterior development?', 'a' => 'Complete construction scopes include civil/structural works with electrical, plumbing and HVAC / MEP coordination as defined in the agreed package.'],
            ['q' => 'How is quality controlled on commercial builds?', 'a' => 'Materials, workmanship and stages are inspected against defined standards, with transparent communication through each phase.'],
            ['q' => 'Is Client Portal access available for commercial clients?', 'a' => 'Yes. Stakeholders agreed in your engagement can follow milestones and progress documentation online.'],
            ['q' => 'How do we start?', 'a' => 'Enquire with location and space requirements, or schedule a walkthrough. We outline scope, estimated costs and an execution plan before construction.'],
        ],
    ],

    'project_faqs' => [
        'hadi-tower' => [
            ['q' => 'Where is Hadi Tower located?', 'a' => 'Hadi Tower sits in TopCity-1, Islamabad, near Islamabad International Airport — a strategic commercial address in the airport corridor.'],
            ['q' => 'What type of project is Hadi Tower?', 'a' => 'It is a commercial tower featured in the NAAS Developers portfolio, representing coordinated commercial construction and presentation standards.'],
            ['q' => 'Can NAAS build similar commercial towers?', 'a' => 'Yes. We discuss space requirements, structural priorities, MEP coordination and finishing standards for commercial projects of this nature.'],
            ['q' => 'How do commercial clients track progress?', 'a' => 'Active clients use the Client Portal for milestone visibility, progress photos and payment clarity.'],
            ['q' => 'Who should I contact about a similar project?', 'a' => 'Call or WhatsApp +92 345 2207866, or submit an enquiry selecting commercial project type.'],
        ],
        'bahria-enclave-residence' => [
            ['q' => 'What is the Bahria Enclave Residence scale?', 'a' => 'It is a 2 Kanal custom residence in Bahria Enclave, Islamabad — planned around family living and lasting craft.'],
            ['q' => 'Do you build other homes in Bahria Enclave?', 'a' => 'Yes. Share your plot size and priorities. We tailor architecture, construction and finishing to society context and lifestyle brief.'],
            ['q' => 'Is turnkey delivery available?', 'a' => 'Yes. Turnkey keeps planning, construction and finishing coordinated under one NAAS team.'],
            ['q' => 'Can I see progress online during the build?', 'a' => 'Clients receive Client Portal access for milestones and progress documentation.'],
            ['q' => 'How do I enquire about a similar villa?', 'a' => 'Schedule a tour or consultation and mention Bahria Enclave / 2 Kanal so we can focus the discussion.'],
        ],
        'eighteen-estate-residence' => [
            ['q' => 'What makes the Eighteen residence different?', 'a' => 'It is a 4 Kanal estate-scale home where privacy, outdoor living and guest-family relationships need early design clarity.'],
            ['q' => 'Do you handle large-plot estates elsewhere?', 'a' => 'Yes. Estate plots amplify the value of coordinated design and finishing — we apply the same discipline across comparable communities.'],
            ['q' => 'Are premium interiors included?', 'a' => 'Interior & finishing can be included in turnkey scope or defined as a dedicated finishing package after structure.'],
            ['q' => 'How are costs controlled on large plots?', 'a' => 'Scope, specifications and estimated costs are established before construction, with documented changes if the brief evolves.'],
            ['q' => 'What should I prepare for a consultation?', 'a' => 'Plot details, lifestyle priorities (privacy, hosting, outdoors) and whether you need full turnkey or design-led delivery.'],
        ],
        'casablanca-murree' => [
            ['q' => 'Where is Casablanca Murree?', 'a' => 'It is a commercial development along Musyari on the Murree Expressway — featured among NAAS selected commercial works.'],
            ['q' => 'Does NAAS work on hillside commercial projects?', 'a' => 'Yes. Hillside and expressway-corridor projects need careful planning for access, structure and finishing in climate context.'],
            ['q' => 'Can you deliver similar commercial apartments or blocks?', 'a' => 'Share your site and product mix. We clarify planning, construction coordination and quality standards.'],
            ['q' => 'How do we discuss a Murree project?', 'a' => 'Contact NAAS with location details and required services — architecture, construction or finishing.'],
            ['q' => 'Is site assessment required?', 'a' => 'Yes. Site and project assessment establish scope before design and cost planning proceed.'],
        ],
    ],

    'service_extras' => [
        'architecture-planning' => [
            'outcomes' => [
                'Layouts that match how you live or operate',
                'Visual clarity before construction spend',
                'Documentation ready for next-stage build',
                'Fewer redesign surprises on site',
            ],
            'process_fit' => 'Consultation → Site assessment → Design & planning',
        ],
        'complete-construction' => [
            'outcomes' => [
                'Coordinated grey structure and services',
                'Dedicated supervision and quality gates',
                'Client Portal milestone visibility',
                'Clear path into finishing and handover',
            ],
            'process_fit' => 'Cost & scope → Construction → Quality control',
        ],
        'interior-finishing' => [
            'outcomes' => [
                'Sample-led finish decisions',
                'Kitchens, baths and joinery to specification',
                'Lighting and ceilings that support daily use',
                'Alignment with the architectural brief',
            ],
            'process_fit' => 'Finishing → Inspection & handover',
        ],
        'renovation-remodeling' => [
            'outcomes' => [
                'Function-first improvement plan',
                'Phased work that respects occupancy where possible',
                'Modernized kitchens, layouts and interiors',
                'Clear inclusions before demolition or fit-out',
            ],
            'process_fit' => 'Assessment → Scope → Remodel execution',
        ],
    ],
];
