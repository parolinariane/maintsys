<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="MaintSys — Sistema de gestão de manutenção industrial.">
    <title>MaintSys — Manutenção Industrial</title>

    <link rel="icon" type="image/svg+xml" href="/logo.svg">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&family=jetbrains-mono:500" rel="stylesheet" />

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --red:       #E3000F;
            --red-dark:  #b80009;
            --red-glow:  rgba(227, 0, 15, .45);
            --ink:       #0b0b0e;
            --ink-2:     #141418;
            --ink-3:     #1d1d23;
            --line-dark: rgba(255, 255, 255, .08);
            --white:     #ffffff;
            --paper:     #f7f7f8;
            --text:      #16161a;
            --muted:     #5f5f6b;
            --muted-2:   #9b9ba8;
            --line:      #e6e6ea;
            --green:     #22c55e;
            --yellow:    #eab308;
            --mono:      'JetBrains Mono', ui-monospace, monospace;
            --ease:      cubic-bezier(.2, .7, .2, 1);
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
            background: var(--paper);
            color: var(--text);
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        a { text-decoration: none; color: inherit; }
        img, svg { display: block; }

        .container { width: min(1180px, 100% - 48px); margin-inline: auto; }

        /* ── BOTÕES ─────────────────────────────────────────── */
        .btn {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 14px 26px; border-radius: 999px;
            font: 600 15px/1 'Instrument Sans', sans-serif;
            border: 1px solid transparent; cursor: pointer;
            transition: transform .25s var(--ease), box-shadow .25s var(--ease), background .25s, border-color .25s, color .25s;
            white-space: nowrap;
        }
        .btn svg { width: 16px; height: 16px; transition: transform .25s var(--ease); }
        .btn:hover svg { transform: translateX(3px); }
        .btn-primary { background: var(--red); color: var(--white); box-shadow: 0 8px 24px -8px var(--red-glow); }
        .btn-primary:hover { background: #f5101f; transform: translateY(-2px); box-shadow: 0 14px 32px -10px var(--red-glow); }
        .btn-ghost { color: var(--white); border-color: rgba(255,255,255,.18); background: rgba(255,255,255,.04); }
        .btn-ghost:hover { border-color: rgba(255,255,255,.4); background: rgba(255,255,255,.08); transform: translateY(-2px); }
        .btn-sm { padding: 10px 18px; font-size: 14px; }

        /* ── NAV ────────────────────────────────────────────── */
        .nav {
            position: fixed; inset: 0 0 auto 0; z-index: 50;
            transition: background .3s, border-color .3s, backdrop-filter .3s;
            border-bottom: 1px solid transparent;
        }
        .nav.scrolled {
            background: rgba(11, 11, 14, .96);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-color: var(--line-dark);
        }
        .nav-inner { display: flex; align-items: center; justify-content: space-between; height: 72px; }
        .logo { display: flex; align-items: center; gap: 10px; color: var(--white); font-weight: 700; font-size: 19px; letter-spacing: -.3px; }
        .logo img { width: 30px; height: 30px; transition: transform .6s var(--ease); }
        .logo:hover img { transform: rotate(90deg); }
        .logo em { font-style: normal; color: var(--red); }
        .nav-links { display: flex; gap: 32px; }
        .nav-links a { color: rgba(255,255,255,.7); font-size: 15px; font-weight: 500; position: relative; transition: color .2s; }
        .nav-links a::after {
            content: ''; position: absolute; left: 0; bottom: -6px; height: 2px; width: 100%;
            background: var(--red); transform: scaleX(0); transform-origin: left; transition: transform .3s var(--ease);
        }
        .nav-links a:hover { color: var(--white); }
        .nav-links a:hover::after { transform: scaleX(1); }
        .nav-actions { display: flex; align-items: center; gap: 10px; }
        .nav-actions form { display: inline; }
        .nav-toggle { display: none; background: none; border: 0; color: var(--white); cursor: pointer; padding: 6px; }
        .nav-toggle svg { width: 26px; height: 26px; }

        /* ── HERO ───────────────────────────────────────────── */
        .hero {
            position: relative; overflow: hidden;
            background: var(--ink); color: var(--white);
            padding: 150px 0 110px;
        }
        .hero-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(var(--line-dark) 1px, transparent 1px),
                linear-gradient(90deg, var(--line-dark) 1px, transparent 1px);
            background-size: 56px 56px;
            mask-image: radial-gradient(ellipse 70% 60% at 50% 30%, #000 30%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 30%, #000 30%, transparent 80%);
            animation: grid-move 22s linear infinite;
        }
        @keyframes grid-move { to { background-position: 56px 56px, 56px 56px; } }
        .hero-glow {
            position: absolute; border-radius: 50%; filter: blur(90px); pointer-events: none;
            animation: float 12s ease-in-out infinite;
        }
        .hero-glow.g1 { width: 520px; height: 520px; background: var(--red-glow); top: -180px; right: -120px; }
        .hero-glow.g2 { width: 380px; height: 380px; background: rgba(227,0,15,.22); bottom: -160px; left: -120px; animation-delay: -6s; }
        @keyframes float { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(-30px, 30px) scale(1.08); } }

        .hero-inner { position: relative; display: grid; grid-template-columns: 1.05fr 1fr; gap: 64px; align-items: center; }

        .pill {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 7px 14px 7px 8px; border-radius: 999px;
            border: 1px solid var(--line-dark); background: rgba(255,255,255,.04);
            font-size: 13px; color: rgba(255,255,255,.75); margin-bottom: 28px;
        }
        .pill b { background: var(--red); color: var(--white); font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 999px; letter-spacing: .4px; }

        .hero h1 {
            font-size: clamp(40px, 5.6vw, 68px); line-height: 1.04; letter-spacing: -2px; font-weight: 700;
            margin-bottom: 24px;
        }
        .hero h1 .accent {
            background: linear-gradient(90deg, #ff3b45, var(--red) 40%, #ff7a5c 80%, #ff3b45);
            background-size: 200% auto;
            -webkit-background-clip: text; background-clip: text; color: transparent;
            animation: shine 6s linear infinite;
        }
        @keyframes shine { to { background-position: 200% center; } }
        .hero-desc { font-size: 18px; color: rgba(255,255,255,.66); max-width: 520px; margin-bottom: 36px; }
        .hero-cta { display: flex; flex-wrap: wrap; gap: 12px; }

        .hero-meta { display: flex; gap: 28px; margin-top: 44px; flex-wrap: wrap; }
        .hero-meta div { display: flex; align-items: center; gap: 8px; font-size: 14px; color: rgba(255,255,255,.6); }
        .hero-meta svg { width: 18px; height: 18px; color: var(--red); }

        /* Prévia do dashboard */
        .mockup-wrap { position: relative; perspective: 1400px; }
        .mockup {
            position: relative;
            background: linear-gradient(180deg, var(--ink-3), var(--ink-2));
            border: 1px solid rgba(255,255,255,.1); border-radius: 18px;
            padding: 18px; box-shadow: 0 40px 80px -30px rgba(0,0,0,.8), 0 0 0 1px rgba(255,255,255,.02) inset;
            transform: rotateY(-8deg) rotateX(4deg);
            transition: transform .8s var(--ease);
            animation: hover-y 7s ease-in-out infinite;
        }
        .mockup-wrap:hover .mockup { transform: rotateY(0) rotateX(0); }
        @keyframes hover-y { 0%,100% { translate: 0 0; } 50% { translate: 0 -12px; } }
        .mock-bar { display: flex; align-items: center; gap: 6px; margin-bottom: 16px; }
        .mock-bar i { width: 10px; height: 10px; border-radius: 50%; background: rgba(255,255,255,.14); }
        .mock-bar i:first-child { background: var(--red); }
        .mock-bar span { margin-left: auto; font: 500 11px var(--mono); color: var(--muted-2); }
        .mock-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 14px; }
        .mock-stat { background: rgba(255,255,255,.03); border: 1px solid var(--line-dark); border-radius: 10px; padding: 12px; }
        .mock-stat small { display: block; font: 500 9px var(--mono); color: var(--muted-2); letter-spacing: .8px; text-transform: uppercase; }
        .mock-stat b { font-size: 24px; font-weight: 700; letter-spacing: -.5px; }
        .mock-stat.g b { color: var(--green); } .mock-stat.y b { color: var(--yellow); } .mock-stat.r b { color: #ff4d57; }
        .mock-alert {
            display: flex; align-items: center; gap: 10px;
            background: rgba(227,0,15,.1); border: 1px solid rgba(227,0,15,.35); border-radius: 10px;
            padding: 10px 12px; margin-bottom: 14px; font-size: 13px;
        }
        .mock-alert em { font-style: normal; margin-left: auto; font: 500 11px var(--mono); color: #ff6b73; }
        .dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; position: relative; }
        .dot::after { content: ''; position: absolute; inset: 0; border-radius: 50%; background: inherit; animation: ping 1.8s var(--ease) infinite; }
        @keyframes ping { 0% { transform: scale(1); opacity: .7; } 100% { transform: scale(3); opacity: 0; } }
        .dot.r { background: #ff4d57; } .dot.g { background: var(--green); } .dot.y { background: var(--yellow); }
        .mock-rows { display: flex; flex-direction: column; gap: 6px; }
        .mock-row {
            display: grid; grid-template-columns: 1fr auto; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 8px; background: rgba(255,255,255,.025); font-size: 13px;
            opacity: 0; animation: row-in .6s var(--ease) forwards;
        }
        .mock-row:nth-child(1) { animation-delay: .9s; } .mock-row:nth-child(2) { animation-delay: 1.05s; }
        .mock-row:nth-child(3) { animation-delay: 1.2s; }
        @keyframes row-in { from { opacity: 0; transform: translateX(16px); } to { opacity: 1; transform: none; } }
        .mock-row small { display: block; font: 500 10px var(--mono); color: var(--muted-2); }
        .tag { display: inline-flex; align-items: center; gap: 6px; font: 600 10px var(--mono); padding: 4px 9px; border-radius: 999px; letter-spacing: .4px; }
        .tag.g { color: var(--green); background: rgba(34,197,94,.12); }
        .tag.y { color: var(--yellow); background: rgba(234,179,8,.12); }
        .tag.r { color: #ff6b73; background: rgba(227,0,15,.14); }

        .float-card {
            position: absolute; display: flex; align-items: center; gap: 10px;
            background: var(--white); color: var(--text); border-radius: 12px;
            padding: 10px 14px; font-size: 13px; font-weight: 600;
            box-shadow: 0 18px 40px -14px rgba(0,0,0,.55);
            animation: hover-y 6s ease-in-out infinite;
        }
        .float-card small { display: block; font-weight: 500; color: var(--muted); font-size: 11px; }
        .float-card .ic { width: 32px; height: 32px; border-radius: 8px; display: grid; place-items: center; }
        .float-card .ic svg { width: 18px; height: 18px; }
        .float-card.fc1 { left: -34px; bottom: -28px; animation-delay: -2s; }
        .float-card.fc1 .ic { background: rgba(34,197,94,.14); color: #15803d; }
        .float-card.fc2 { right: -22px; top: -22px; animation-delay: -4s; }
        .float-card.fc2 .ic { background: rgba(227,0,15,.1); color: var(--red); }

        /* ── FAIXA ROLANTE ──────────────────────────────────── */
        .marquee { background: var(--red); color: var(--white); overflow: hidden; padding: 18px 0; position: relative; }
        .marquee-track { display: flex; gap: 56px; width: max-content; animation: marquee 32s linear infinite; }
        .marquee:hover .marquee-track { animation-play-state: paused; }
        .marquee-item { display: flex; align-items: center; gap: 12px; font-weight: 600; font-size: 15px; white-space: nowrap; }
        .marquee-item svg { width: 18px; height: 18px; opacity: .85; }
        @keyframes marquee { to { transform: translateX(-50%); } }

        /* ── SEÇÕES ─────────────────────────────────────────── */
        section.block { padding: 120px 0; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; font: 500 12px var(--mono); color: var(--red); letter-spacing: 1.6px; text-transform: uppercase; margin-bottom: 16px; }
        .eyebrow::before { content: ''; width: 18px; height: 2px; background: var(--red); }
        .section-head { max-width: 640px; margin-bottom: 64px; }
        .section-head h2 { font-size: clamp(32px, 4vw, 48px); line-height: 1.1; letter-spacing: -1.4px; font-weight: 700; margin-bottom: 16px; }
        .section-head p { color: var(--muted); font-size: 17px; }

        /* Funcionalidades */
        .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .feat {
            position: relative; background: var(--white); border: 1px solid var(--line); border-radius: 18px;
            padding: 32px; overflow: hidden;
            transition: transform .35s var(--ease), box-shadow .35s var(--ease), border-color .35s;
        }
        .feat::before {
            content: ''; position: absolute; inset: 0; pointer-events: none; opacity: 0; transition: opacity .35s;
            background: radial-gradient(400px circle at var(--mx, 50%) var(--my, 0%), rgba(227,0,15,.08), transparent 45%);
        }
        .feat:hover { transform: translateY(-6px); box-shadow: 0 24px 50px -24px rgba(20,20,30,.25); border-color: rgba(227,0,15,.25); }
        .feat:hover::before { opacity: 1; }
        .feat-icon {
            width: 52px; height: 52px; border-radius: 14px; display: grid; place-items: center;
            background: rgba(227,0,15,.08); color: var(--red); margin-bottom: 24px;
            transition: background .35s, color .35s, transform .35s var(--ease);
        }
        .feat-icon svg { width: 24px; height: 24px; }
        .feat:hover .feat-icon { background: var(--red); color: var(--white); transform: rotate(-6deg) scale(1.05); }
        .feat h3 { font-size: 20px; letter-spacing: -.4px; margin-bottom: 10px; }
        .feat p { color: var(--muted); font-size: 15px; }
        .feat.soon { background: transparent; border-style: dashed; }
        .feat.soon .feat-icon { background: rgba(20,20,30,.05); color: var(--muted); }
        .badge-soon { position: absolute; top: 24px; right: 24px; font: 600 10px var(--mono); letter-spacing: .8px; text-transform: uppercase; color: var(--muted); border: 1px solid var(--line); border-radius: 999px; padding: 4px 10px; }

        /* Como funciona */
        .steps-section { background: var(--white); border-block: 1px solid var(--line); }
        .steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; position: relative; counter-reset: step; }
        .steps::before {
            content: ''; position: absolute; top: 27px; left: 8%; right: 8%; height: 2px;
            background: linear-gradient(90deg, var(--red), rgba(227,0,15,.15));
            transform: scaleX(var(--progress, 0)); transform-origin: left; transition: transform 1.4s var(--ease);
        }
        .steps.in-view { --progress: 1; }
        .step { position: relative; text-align: center; padding: 0 12px; }
        .step-num {
            width: 56px; height: 56px; margin: 0 auto 24px; border-radius: 50%;
            display: grid; place-items: center; background: var(--white); border: 2px solid var(--red);
            font: 600 18px var(--mono); color: var(--red); position: relative; z-index: 1;
            transition: background .3s, color .3s, transform .3s var(--ease);
        }
        .step:hover .step-num { background: var(--red); color: var(--white); transform: scale(1.08); }
        .step h3 { font-size: 19px; margin-bottom: 8px; letter-spacing: -.3px; }
        .step p { color: var(--muted); font-size: 15px; max-width: 300px; margin: 0 auto; }

        /* Números */
        .numbers { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 96px; }
        .num { padding: 28px; border-radius: 18px; background: var(--paper); border: 1px solid var(--line); }
        .num b { display: block; font-size: 44px; font-weight: 700; letter-spacing: -1.5px; line-height: 1; margin-bottom: 8px; }
        .num b span { color: var(--red); }
        .num small { color: var(--muted); font-size: 14px; }

        /* CTA final */
        .cta-section { padding-bottom: 24px; }
        .cta {
            position: relative; overflow: hidden; border-radius: 28px;
            background: var(--ink); color: var(--white); padding: 80px 64px;
            display: grid; grid-template-columns: 1.4fr auto; gap: 40px; align-items: center;
        }
        .cta::before {
            content: ''; position: absolute; width: 600px; height: 600px; right: -200px; top: -300px;
            background: radial-gradient(circle, var(--red-glow), transparent 65%);
            animation: float 10s ease-in-out infinite;
        }
        .cta > * { position: relative; }
        .cta h2 { font-size: clamp(30px, 3.6vw, 44px); line-height: 1.1; letter-spacing: -1.2px; margin-bottom: 14px; }
        .cta p { color: rgba(255,255,255,.65); font-size: 17px; max-width: 520px; }
        .cta-actions { display: flex; gap: 12px; flex-wrap: wrap; }

        /* Rodapé */
        footer { padding: 64px 0 40px; }
        .footer-inner { display: flex; justify-content: space-between; align-items: flex-start; gap: 40px; flex-wrap: wrap; padding-bottom: 40px; border-bottom: 1px solid var(--line); }
        footer .logo { color: var(--text); margin-bottom: 12px; }
        .footer-desc { color: var(--muted); font-size: 14px; max-width: 320px; }
        .footer-links { display: flex; gap: 28px; flex-wrap: wrap; }
        .footer-links a { color: var(--muted); font-size: 15px; transition: color .2s; }
        .footer-links a:hover { color: var(--red); }
        .footer-bottom { display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; padding-top: 28px; color: var(--muted); font-size: 14px; }
        .status { display: inline-flex; align-items: center; gap: 8px; font: 500 12px var(--mono); }

        /* Voltar ao topo */
        .to-top {
            position: fixed; right: 24px; bottom: 24px; z-index: 40;
            width: 46px; height: 46px; border-radius: 50%; border: 0; cursor: pointer;
            background: var(--red); color: var(--white); display: grid; place-items: center;
            box-shadow: 0 10px 24px -8px var(--red-glow);
            opacity: 0; transform: translateY(16px); pointer-events: none;
            transition: opacity .3s, transform .3s var(--ease);
        }
        .to-top.show { opacity: 1; transform: none; pointer-events: auto; }
        .to-top:hover { transform: translateY(-3px); }
        .to-top svg { width: 20px; height: 20px; }

        /* ── ANIMAÇÕES DE ENTRADA ───────────────────────────── */
        .reveal { opacity: 0; transform: translateY(28px); transition: opacity .8s var(--ease), transform .8s var(--ease); transition-delay: var(--d, 0s); }
        .reveal.in-view { opacity: 1; transform: none; }
        .hero .reveal { animation: hero-in .9s var(--ease) forwards; animation-delay: var(--d, 0s); transition: none; }
        @keyframes hero-in { to { opacity: 1; transform: none; } }

        /* ── RESPONSIVO ─────────────────────────────────────── */
        @media (max-width: 980px) {
            .hero { padding: 130px 0 90px; }
            .hero-inner { grid-template-columns: 1fr; gap: 72px; }
            .mockup { transform: none; }
            .features-grid { grid-template-columns: repeat(2, 1fr); }
            .numbers { grid-template-columns: repeat(2, 1fr); }
            .cta { grid-template-columns: 1fr; padding: 56px 36px; }
        }
        @media (max-width: 760px) {
            .nav-links, .nav-actions { display: none; }
            .nav-toggle { display: block; }
            .nav.open { background: rgba(11,11,14,.96); }
            .nav.open .nav-inner { flex-wrap: wrap; height: auto; padding: 18px 0; }
            .nav.open .nav-links, .nav.open .nav-actions {
                display: flex; flex-direction: column; align-items: flex-start; width: 100%; gap: 18px; padding-top: 22px;
            }
            .nav.open .nav-actions { flex-direction: row; flex-wrap: wrap; }
            .container { width: calc(100% - 32px); }
            section.block { padding: 84px 0; }
            .features-grid, .steps { grid-template-columns: 1fr; }
            .steps::before { display: none; }
            .mock-stats { grid-template-columns: repeat(2, 1fr); }
            .float-card.fc1 { left: -6px; bottom: -28px; }
            .float-card.fc2 { right: -6px; top: -30px; }
            .cta { padding: 44px 24px; border-radius: 22px; }
        }
        @media (max-width: 420px) {
            .numbers { grid-template-columns: 1fr; }
            .hero-cta .btn { width: 100%; justify-content: center; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            html { scroll-behavior: auto; }
            .reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body>

{{-- ── NAV ────────────────────────────────────────────────── --}}
<header class="nav" id="nav">
    <div class="container nav-inner">
        <a href="{{ url('/') }}" class="logo">
            <img src="/logo.svg" alt=""><span>Maint<em>Sys</em></span>
        </a>

        <button class="nav-toggle" id="nav-toggle" aria-label="Abrir menu" aria-expanded="false">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>

        <nav class="nav-links">
            <a href="#recursos">Recursos</a>
            <a href="#como-funciona">Como funciona</a>
        </nav>

        <div class="nav-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm">Sair</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Entrar</a>
                @if(Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Criar conta</a>
                @endif
            @endauth
        </div>
    </div>
</header>

{{-- ── HERO ────────────────────────────────────────────────── --}}
<section class="hero">
    <div class="hero-grid"></div>
    <div class="hero-glow g1"></div>
    <div class="hero-glow g2"></div>

    <div class="container hero-inner">
        <div>
            <div class="pill reveal" style="--d:.05s"><b>NOVO</b> Gestão de manutenção industrial 4.0</div>

            <h1 class="reveal" style="--d:.15s">
                Suas máquinas<br>sob <span class="accent">controle total</span>
            </h1>

            <p class="hero-desc reveal" style="--d:.25s">
                Troque as fichas de papel por um painel digital. Cadastre equipamentos,
                organize a equipe técnica e veja na hora qual máquina precisa de atenção.
            </p>

            <div class="hero-cta reveal" style="--d:.35s">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        Acessar dashboard
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        Entrar no sistema
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                @endauth
                <a href="#recursos" class="btn btn-ghost">Ver recursos</a>
            </div>

            <div class="hero-meta reveal" style="--d:.45s">
                <div>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    Acesso com login seguro
                </div>
                <div>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    Alertas em tempo real
                </div>
            </div>
        </div>

        {{-- Prévia ilustrativa do dashboard --}}
        <div class="mockup-wrap reveal" style="--d:.4s" aria-hidden="true">
            <div class="mockup">
                <div class="mock-bar"><i></i><i></i><i></i><span>maintsys / dashboard</span></div>

                <div class="mock-stats">
                    <div class="mock-stat"><small>Máquinas</small><b>24</b></div>
                    <div class="mock-stat g"><small>Operando</small><b>19</b></div>
                    <div class="mock-stat y"><small>Manutenção</small><b>4</b></div>
                    <div class="mock-stat r"><small>Crítica</small><b>1</b></div>
                </div>

                <div class="mock-alert">
                    <span class="dot r"></span>
                    Prensa Hidráulica PH-40 em parada crítica
                    <em>Galpão B</em>
                </div>

                <div class="mock-rows">
                    <div class="mock-row">
                        <div>Torno CNC TL-500<small>SN-2024-001 · Galpão A</small></div>
                        <span class="tag g"><span class="dot g"></span>OPERACIONAL</span>
                    </div>
                    <div class="mock-row">
                        <div>Compressor CX-12<small>SN-2023-118 · Galpão C</small></div>
                        <span class="tag y">MANUTENÇÃO</span>
                    </div>
                    <div class="mock-row">
                        <div>Prensa Hidráulica PH-40<small>SN-2022-045 · Galpão B</small></div>
                        <span class="tag r">PARADA CRÍTICA</span>
                    </div>
                </div>
            </div>

            <div class="float-card fc1">
                <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
                <div>Voltou a operar<small>Torno CNC TL-500</small></div>
            </div>
            <div class="float-card fc2">
                <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0zM12 9v4M12 17h.01"/></svg></span>
                <div>1 alerta crítico<small>agora mesmo</small></div>
            </div>
        </div>
    </div>
</section>

{{-- ── FAIXA ROLANTE ──────────────────────────────────────── --}}
@php
    $destaques = ['Inventário de máquinas', 'Equipe técnica organizada', 'Alertas de parada crítica', 'Dashboard em tempo real', 'Acesso com login seguro', 'Fim das fichas de papel'];
@endphp
<div class="marquee" aria-hidden="true">
    <div class="marquee-track">
        @foreach(array_merge($destaques, $destaques) as $item)
            <div class="marquee-item">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 16.8l-6.2 4.5 2.4-7.4L2 9.4h7.6z"/></svg>
                {{ $item }}
            </div>
        @endforeach
    </div>
</div>

{{-- ── FUNCIONALIDADES ────────────────────────────────────── --}}
<section id="recursos" class="block">
    <div class="container">
        <div class="section-head reveal">
            <div class="eyebrow">Funcionalidades</div>
            <h2>Tudo o que a manutenção precisa, em um só lugar</h2>
            <p>Uma plataforma simples para acompanhar o estado de cada equipamento e de quem cuida dele.</p>
        </div>

        <div class="features-grid">
            <article class="feat reveal" style="--d:0s">
                <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2M12 12v4M10 14h4"/></svg></div>
                <h3>Inventário de máquinas</h3>
                <p>Cadastre cada equipamento com número de série, modelo, fabricante, localização e data de instalação.</p>
            </article>

            <article class="feat reveal" style="--d:.08s">
                <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div>
                <h3>Status em tempo real</h3>
                <p>Operacional, em manutenção, parada crítica ou inativa: o status de cada máquina sempre visível.</p>
            </article>

            <article class="feat reveal" style="--d:.16s">
                <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 0 1-3.4 0"/></svg></div>
                <h3>Alertas de parada crítica</h3>
                <p>Quando uma máquina para, o painel destaca o alerta imediatamente para a equipe agir rápido.</p>
            </article>

            <article class="feat reveal" style="--d:0s">
                <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg></div>
                <h3>Equipe técnica</h3>
                <p>Cadastre técnicos com matrícula, especialidade e contato. Cada um já ganha seu acesso ao sistema.</p>
            </article>

            <article class="feat reveal" style="--d:.08s">
                <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg></div>
                <h3>Dashboard central</h3>
                <p>Uma visão geral com os números da fábrica e atalhos para as ações mais usadas no dia a dia.</p>
            </article>

            <article class="feat soon reveal" style="--d:.16s">
                <span class="badge-soon">Em breve</span>
                <div class="feat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h6"/></svg></div>
                <h3>Ordens de serviço e histórico</h3>
                <p>Manutenções preventivas e corretivas com histórico completo de cada equipamento.</p>
            </article>
        </div>
    </div>
</section>

{{-- ── COMO FUNCIONA ──────────────────────────────────────── --}}
<section id="como-funciona" class="block steps-section">
    <div class="container">
        <div class="section-head reveal">
            <div class="eyebrow">Como funciona</div>
            <h2>Comece em três passos</h2>
            <p>Sem instalação e sem papelada: tudo acontece no navegador.</p>
        </div>

        <div class="steps" id="steps">
            <div class="step reveal" style="--d:0s">
                <div class="step-num">01</div>
                <h3>Entre no sistema</h3>
                <p>Acesse com seu e-mail e senha em qualquer computador ou tablet da fábrica.</p>
            </div>
            <div class="step reveal" style="--d:.15s">
                <div class="step-num">02</div>
                <h3>Cadastre máquinas e técnicos</h3>
                <p>Monte o inventário de equipamentos e registre a equipe responsável pela manutenção.</p>
            </div>
            <div class="step reveal" style="--d:.3s">
                <div class="step-num">03</div>
                <h3>Acompanhe pelo painel</h3>
                <p>Veja o status de tudo e receba alertas quando uma máquina entrar em parada crítica.</p>
            </div>
        </div>

        <div class="numbers">
            <div class="num reveal" style="--d:0s"><b><span data-count="4">0</span></b><small>status de máquina monitorados</small></div>
            <div class="num reveal" style="--d:.08s"><b><span data-count="24">0</span>/7</b><small>acesso de qualquer lugar</small></div>
            <div class="num reveal" style="--d:.16s"><b><span data-count="1">0</span></b><small>painel central para a fábrica</small></div>
            <div class="num reveal" style="--d:.24s"><b><span data-count="0">0</span></b><small>fichas de papel nas máquinas</small></div>
        </div>
    </div>
</section>

{{-- ── CTA FINAL ───────────────────────────────────────────── --}}
<section class="block cta-section">
    <div class="container">
        <div class="cta reveal">
            <div>
                <h2>Pronto para modernizar a manutenção?</h2>
                <p>Acesse o MaintSys e tenha o controle dos equipamentos e da equipe técnica na palma da mão.</p>
            </div>
            <div class="cta-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        Ir para o dashboard
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        Entrar agora
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    </a>
                    @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-ghost">Criar conta</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</section>

{{-- ── FOOTER ──────────────────────────────────────────────── --}}
<footer>
    <div class="container">
        <div class="footer-inner">
            <div>
                <a href="{{ url('/') }}" class="logo"><img src="/logo.svg" alt=""><span>Maint<em>Sys</em></span></a>
                <p class="footer-desc">Sistema de gestão de manutenção industrial para manter as máquinas funcionando.</p>
            </div>
            <div class="footer-links">
                <a href="#recursos">Recursos</a>
                <a href="#como-funciona">Como funciona</a>
                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Entrar</a>
                @endauth
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} MaintSys. Todos os direitos reservados.</span>
            <span class="status"><span class="dot g"></span>Sistema operacional</span>
        </div>
    </div>
</footer>

<button class="to-top" id="to-top" aria-label="Voltar ao topo">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</button>

<script>
    // Nav com fundo ao rolar + botão de voltar ao topo
    const nav = document.getElementById('nav');
    const toTop = document.getElementById('to-top');
    const onScroll = () => {
        nav.classList.toggle('scrolled', window.scrollY > 20);
        toTop.classList.toggle('show', window.scrollY > 600);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    // Menu mobile
    const toggle = document.getElementById('nav-toggle');
    toggle.addEventListener('click', () => {
        const open = nav.classList.toggle('open');
        toggle.setAttribute('aria-expanded', open);
    });
    nav.querySelectorAll('.nav-links a').forEach(a => a.addEventListener('click', () => nav.classList.remove('open')));

    // Contador animado dos números
    const animateCount = el => {
        const target = +el.dataset.count;
        if (target === 0) return;
        const start = performance.now();
        const step = now => {
            const p = Math.min((now - start) / 1200, 1);
            el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };

    // Elementos aparecem ao entrar na tela
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('in-view');
            entry.target.querySelectorAll('[data-count]').forEach(animateCount);
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.15 });
    document.querySelectorAll('section:not(.hero) .reveal, #steps').forEach(el => observer.observe(el));

    // Brilho que segue o mouse nos cards
    document.querySelectorAll('.feat').forEach(card => {
        card.addEventListener('pointermove', e => {
            const r = card.getBoundingClientRect();
            card.style.setProperty('--mx', `${e.clientX - r.left}px`);
            card.style.setProperty('--my', `${e.clientY - r.top}px`);
        });
    });
</script>

</body>
</html>
