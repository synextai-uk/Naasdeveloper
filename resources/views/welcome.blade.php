<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ config('app.name', 'Naasdeveloper') }} — site under construction.">
    <title>{{ config('app.name', 'Naasdeveloper') }} — Under Construction</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=syne:600,700,800|dm-sans:400,500,600" rel="stylesheet" />
    <style>
        :root {
            --ink: #07131f;
            --ink-soft: #0f2436;
            --mist: #d7e6ef;
            --paper: #f3f7fa;
            --accent: #2ec4b6;
            --accent-deep: #1a9e93;
            --glow: rgba(46, 196, 182, 0.35);
            --font-display: "Syne", ui-sans-serif, system-ui, sans-serif;
            --font-body: "DM Sans", ui-sans-serif, system-ui, sans-serif;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body { height: 100%; }

        body {
            min-height: 100vh;
            font-family: var(--font-body);
            color: var(--paper);
            background: var(--ink);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .stage {
            position: relative;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: clamp(1.5rem, 4vw, 3rem);
            isolation: isolate;
        }

        .atmosphere {
            position: absolute;
            inset: 0;
            z-index: -2;
            background:
                radial-gradient(ellipse 80% 60% at 15% 20%, rgba(46, 196, 182, 0.18), transparent 55%),
                radial-gradient(ellipse 70% 50% at 85% 75%, rgba(56, 120, 180, 0.22), transparent 50%),
                linear-gradient(165deg, var(--ink) 0%, var(--ink-soft) 48%, #061018 100%);
        }

        .grid {
            position: absolute;
            inset: 0;
            z-index: -1;
            background-image:
                linear-gradient(rgba(215, 230, 239, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(215, 230, 239, 0.04) 1px, transparent 1px);
            background-size: 64px 64px;
            mask-image: radial-gradient(ellipse 70% 65% at 50% 45%, #000 20%, transparent 75%);
            animation: grid-drift 28s linear infinite;
        }

        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(40px);
            pointer-events: none;
            z-index: -1;
        }

        .orb-a {
            width: min(42vw, 420px);
            height: min(42vw, 420px);
            top: -8%;
            right: -6%;
            background: var(--glow);
            animation: float-a 12s ease-in-out infinite;
        }

        .orb-b {
            width: min(34vw, 320px);
            height: min(34vw, 320px);
            bottom: 5%;
            left: -4%;
            background: rgba(56, 120, 180, 0.28);
            animation: float-b 15s ease-in-out infinite;
        }

        .content {
            width: min(100%, 42rem);
            text-align: center;
        }

        .brand {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: clamp(2.4rem, 8vw, 4.75rem);
            letter-spacing: -0.04em;
            line-height: 0.95;
            color: var(--paper);
            margin-bottom: 1.75rem;
            opacity: 0;
            animation: rise 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.1s forwards;
        }

        .brand span {
            display: inline-block;
            background: linear-gradient(120deg, var(--paper) 0%, var(--mist) 45%, var(--accent) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            margin-bottom: 1.15rem;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--accent);
            opacity: 0;
            animation: rise 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.25s forwards;
        }

        .pulse {
            width: 0.55rem;
            height: 0.55rem;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 0 0 var(--glow);
            animation: pulse 2.2s ease-out infinite;
        }

        h1 {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: clamp(1.65rem, 4.5vw, 2.35rem);
            letter-spacing: -0.03em;
            line-height: 1.15;
            margin-bottom: 0.85rem;
            opacity: 0;
            animation: rise 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.35s forwards;
        }

        .lede {
            max-width: 28rem;
            margin: 0 auto 2.25rem;
            font-size: clamp(1rem, 2.4vw, 1.125rem);
            line-height: 1.65;
            color: rgba(243, 247, 250, 0.72);
            opacity: 0;
            animation: rise 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.45s forwards;
        }

        .bar {
            width: min(100%, 18rem);
            height: 3px;
            margin: 0 auto;
            border-radius: 999px;
            background: rgba(215, 230, 239, 0.12);
            overflow: hidden;
            opacity: 0;
            animation: rise 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.55s forwards;
        }

        .bar > i {
            display: block;
            height: 100%;
            width: 38%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--accent-deep), var(--accent));
            animation: sweep 2.8s ease-in-out infinite;
        }

        .footer-note {
            margin-top: 2.5rem;
            font-size: 0.85rem;
            color: rgba(215, 230, 239, 0.45);
            opacity: 0;
            animation: rise 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.65s forwards;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(46, 196, 182, 0.55); }
            70% { box-shadow: 0 0 0 12px rgba(46, 196, 182, 0); }
            100% { box-shadow: 0 0 0 0 rgba(46, 196, 182, 0); }
        }

        @keyframes sweep {
            0% { transform: translateX(-120%); }
            100% { transform: translateX(320%); }
        }

        @keyframes float-a {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-4%, 6%) scale(1.06); }
        }

        @keyframes float-b {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(5%, -7%) scale(1.08); }
        }

        @keyframes grid-drift {
            from { background-position: 0 0, 0 0; }
            to { background-position: 64px 64px, 64px 64px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .orb-a, .orb-b, .grid, .pulse, .bar > i,
            .brand, .status, h1, .lede, .bar, .footer-note {
                animation: none !important;
            }
            .brand, .status, h1, .lede, .bar, .footer-note { opacity: 1; }
        }
    </style>
</head>
<body>
    <main class="stage">
        <div class="atmosphere" aria-hidden="true"></div>
        <div class="grid" aria-hidden="true"></div>
        <div class="orb orb-a" aria-hidden="true"></div>
        <div class="orb orb-b" aria-hidden="true"></div>

        <div class="content">
            <p class="brand"><span>{{ config('app.name', 'Naasdeveloper') }}</span></p>
            <p class="status"><span class="pulse" aria-hidden="true"></span> Coming soon</p>
            <h1>Under construction</h1>
            <p class="lede">We’re building a new experience. The site will be ready shortly — thank you for your patience.</p>
            <div class="bar" aria-hidden="true"><i></i></div>
            <p class="footer-note">naasdeveloperspk.com</p>
        </div>
    </main>
</body>
</html>
