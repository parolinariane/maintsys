<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MaintSys')</title>

    <script>
    (function(){var t=localStorage.getItem('theme');if(t==='dark'||(t===null&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.setAttribute('data-theme','dark');}})();
    </script>

    <link rel="icon" type="image/svg+xml" href="/logo.svg">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&family=jetbrains-mono:500" rel="stylesheet" />

    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --red:       #E3000F;
            --red-hover: #f5101f;
            --red-glow:  rgba(227, 0, 15, .45);
            --ink:       #0b0b0e;
            --ink-3:     #1d1d23;
            --line-dark: rgba(255, 255, 255, .08);
            --bg:        #f7f7f8;
            --surface:   #ffffff;
            --field:     #ffffff;
            --border:    #e3e3e8;
            --border-hi: #c9c9d2;
            --text:      #16161a;
            --muted:     #62626e;
            --error:     #dc2626;
            --success:   #16a34a;
            --green:     #22c55e;
            --yellow:    #eab308;
            --mono:      'JetBrains Mono', ui-monospace, monospace;
            --sans:      'Instrument Sans', system-ui, sans-serif;
            --ease:      cubic-bezier(.2, .7, .2, 1);
        }

        [data-theme="dark"] {
            --bg:        #0e0e12;
            --surface:   #16161b;
            --field:     #1b1b21;
            --border:    #2a2a33;
            --border-hi: #3a3a45;
            --text:      #ececf1;
            --muted:     #9a9aa6;
            --red:       #ff2a37;
            --red-hover: #ff4550;
        }

        html, body { min-height: 100vh; }

        body {
            display: grid;
            grid-template-columns: minmax(420px, 46%) 1fr;
            font-family: var(--sans);
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            transition: background .3s, color .3s;
        }

        a { text-decoration: none; color: inherit; }

        /* ── PAINEL ESQUERDO ────────────────────────────────── */
        .auth-left {
            position: relative; overflow: hidden;
            background: var(--ink); color: #fff;
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 40px 56px;
            min-height: 100vh;
        }
        .auth-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(var(--line-dark) 1px, transparent 1px),
                linear-gradient(90deg, var(--line-dark) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: radial-gradient(ellipse 80% 70% at 30% 40%, #000 25%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse 80% 70% at 30% 40%, #000 25%, transparent 80%);
            animation: grid-move 22s linear infinite;
        }
        @keyframes grid-move { to { background-position: 48px 48px, 48px 48px; } }
        .auth-glow { position: absolute; border-radius: 50%; filter: blur(90px); pointer-events: none; animation: float 12s ease-in-out infinite; }
        .auth-glow.g1 { width: 460px; height: 460px; background: var(--red-glow); top: -160px; right: -180px; }
        .auth-glow.g2 { width: 340px; height: 340px; background: rgba(227,0,15,.2); bottom: -140px; left: -120px; animation-delay: -6s; }
        @keyframes float { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(-26px, 26px) scale(1.08); } }
        .auth-left > :not(.auth-grid):not(.auth-glow) { position: relative; }

        .brand { display: inline-flex; align-items: center; gap: 10px; font-weight: 700; font-size: 20px; letter-spacing: -.3px; }
        .brand img { width: 32px; height: 32px; transition: transform .6s var(--ease); }
        .brand:hover img { transform: rotate(90deg); }
        .brand em { font-style: normal; color: var(--red); }

        .auth-left-headline {
            font-size: clamp(34px, 3.4vw, 48px); line-height: 1.08; letter-spacing: -1.6px; font-weight: 700;
            margin-bottom: 18px;
        }
        .auth-left-headline .accent {
            background: linear-gradient(90deg, #ff3b45, #E3000F 40%, #ff7a5c 80%, #ff3b45);
            background-size: 200% auto;
            -webkit-background-clip: text; background-clip: text; color: transparent;
            animation: shine 6s linear infinite;
        }
        @keyframes shine { to { background-position: 200% center; } }
        .auth-left-sub { color: rgba(255,255,255,.62); font-size: 16px; line-height: 1.6; max-width: 420px; margin-bottom: 36px; }

        /* Cartão de status que alterna sozinho */
        .live-card {
            max-width: 400px;
            background: linear-gradient(180deg, var(--ink-3), #141418);
            border: 1px solid rgba(255,255,255,.1); border-radius: 16px; padding: 18px;
            box-shadow: 0 30px 60px -30px rgba(0,0,0,.8);
            animation: hover-y 7s ease-in-out infinite;
        }
        @keyframes hover-y { 0%,100% { translate: 0 0; } 50% { translate: 0 -10px; } }
        .live-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; font: 500 11px var(--mono); color: #9b9ba8; letter-spacing: .8px; text-transform: uppercase; }
        .live-head span { display: inline-flex; align-items: center; gap: 8px; }
        .live-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 12px; border-radius: 10px; background: rgba(255,255,255,.03); }
        .live-row + .live-row { margin-top: 6px; }
        .live-row b { display: block; font-size: 14px; font-weight: 600; }
        .live-row small { font: 500 10px var(--mono); color: #9b9ba8; }
        .tag { display: inline-flex; align-items: center; gap: 6px; font: 600 10px var(--mono); padding: 4px 9px; border-radius: 999px; letter-spacing: .4px; white-space: nowrap; transition: color .4s, background .4s; }
        .tag.g { color: var(--green); background: rgba(34,197,94,.12); }
        .tag.y { color: var(--yellow); background: rgba(234,179,8,.12); }
        .tag.r { color: #ff6b73; background: rgba(227,0,15,.14); }
        .tag.swap { animation: tag-pop .5s var(--ease); }
        @keyframes tag-pop { 0% { transform: scale(.7); opacity: 0; } 100% { transform: none; opacity: 1; } }
        .dot { width: 8px; height: 8px; border-radius: 50%; position: relative; flex-shrink: 0; background: var(--green); }
        .dot::after { content: ''; position: absolute; inset: 0; border-radius: 50%; background: inherit; animation: ping 1.8s var(--ease) infinite; }
        @keyframes ping { 0% { transform: scale(1); opacity: .7; } 100% { transform: scale(3); opacity: 0; } }

        .auth-left-foot { display: flex; gap: 24px; flex-wrap: wrap; color: rgba(255,255,255,.5); font-size: 13px; }
        .auth-left-foot span { display: inline-flex; align-items: center; gap: 8px; }
        .auth-left-foot svg { width: 16px; height: 16px; color: var(--red); }

        /* ── LADO DO FORMULÁRIO ─────────────────────────────── */
        .auth-right { display: flex; flex-direction: column; min-height: 100vh; position: relative; }
        .auth-topbar { display: flex; align-items: center; justify-content: space-between; padding: 28px 48px; }
        .auth-topbar-link { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 500; color: var(--muted); transition: color .2s, gap .25s var(--ease); }
        .auth-topbar-link:hover { color: var(--text); gap: 12px; }
        .auth-topbar-link svg { width: 16px; height: 16px; }
        .auth-topbar .brand { display: none; color: var(--text); font-size: 18px; }

        .theme-btn {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--surface); border: 1px solid var(--border); color: var(--muted);
            padding: 8px 14px; border-radius: 999px; cursor: pointer;
            font: 500 13px var(--sans);
            transition: border-color .2s, color .2s, transform .2s var(--ease);
        }
        .theme-btn:hover { color: var(--text); border-color: var(--border-hi); transform: translateY(-1px); }
        .theme-btn svg { width: 15px; height: 15px; }

        .auth-content { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 24px 48px 64px; }
        .auth-form-wrap, .auth-content > form, .auth-content > div:not(.auth-form-wrap) { width: 100%; max-width: 420px; }

        .auth-form-title { font-size: 34px; line-height: 1.15; letter-spacing: -1px; font-weight: 700; margin-bottom: 8px; }
        .auth-form-sub { color: var(--muted); font-size: 15px; margin-bottom: 36px; }

        /* Campos */
        .form-group { margin-bottom: 20px; }
        .auth-content label:not(.remember) { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 8px; }
        .field { position: relative; }
        .field > svg {
            position: absolute; left: 16px; top: 50%; translate: 0 -50%;
            width: 18px; height: 18px; color: var(--muted); pointer-events: none; transition: color .2s;
        }
        .auth-content input[type="email"],
        .auth-content input[type="password"],
        .auth-content input[type="text"] {
            width: 100%; height: 52px; padding: 0 16px;
            background: var(--field); color: var(--text);
            border: 1.5px solid var(--border); border-radius: 12px;
            font: 500 15px var(--sans); outline: none;
            transition: border-color .2s, box-shadow .2s, background .3s;
        }
        .field input { padding-left: 46px !important; }
        .field.has-toggle input { padding-right: 50px !important; }
        .auth-content input::placeholder { color: var(--muted); opacity: .6; }
        .auth-content input:hover { border-color: var(--border-hi); }
        .auth-content input:focus { border-color: var(--red); box-shadow: 0 0 0 4px rgba(227,0,15,.12); }
        .field:focus-within > svg { color: var(--red); }

        .toggle-pass {
            position: absolute; right: 8px; top: 50%; translate: 0 -50%;
            width: 36px; height: 36px; border: 0; background: transparent; border-radius: 8px;
            display: grid; place-items: center; color: var(--muted); cursor: pointer;
            transition: color .2s, background .2s;
        }
        .toggle-pass:hover { color: var(--text); background: rgba(127,127,140,.1); }
        .toggle-pass svg { width: 18px; height: 18px; }
        .toggle-pass .eye-off { display: none; }
        .toggle-pass.on .eye-on { display: none; }
        .toggle-pass.on .eye-off { display: block; }

        .form-error, .auth-content ul.text-sm { display: flex; align-items: center; gap: 6px; color: var(--error); font-size: 13px; margin-top: 8px; list-style: none; animation: shake .4s; }
        @keyframes shake { 20%, 60% { transform: translateX(-4px); } 40%, 80% { transform: translateX(4px); } }

        .form-row-2 { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 4px 0 28px; flex-wrap: wrap; }
        .remember { display: inline-flex; align-items: center; gap: 10px; font-size: 14px; color: var(--muted); cursor: pointer; user-select: none; }
        .remember input {
            appearance: none; width: 18px; height: 18px; border: 1.5px solid var(--border-hi); border-radius: 5px;
            background: var(--field); cursor: pointer; display: grid; place-items: center;
            transition: background .2s, border-color .2s;
        }
        .remember input::after { content: ''; width: 5px; height: 9px; border: solid #fff; border-width: 0 2px 2px 0; rotate: 45deg; translate: 0 -1px; scale: 0; transition: scale .2s var(--ease); }
        .remember input:checked { background: var(--red); border-color: var(--red); }
        .remember input:checked::after { scale: 1; }
        .forgot { font-size: 14px; font-weight: 600; color: var(--red); position: relative; }
        .forgot::after { content: ''; position: absolute; left: 0; bottom: -2px; width: 100%; height: 1.5px; background: currentColor; transform: scaleX(0); transform-origin: left; transition: transform .3s var(--ease); }
        .forgot:hover::after { transform: scaleX(1); }

        /* Botão principal (também estiliza os botões das demais telas de acesso) */
        .btn-submit, .auth-content button[type="submit"]:not(.toggle-pass) {
            position: relative; overflow: hidden;
            width: 100%; height: 54px; border: 0; border-radius: 12px; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 10px;
            background: var(--red); color: #fff; font: 600 16px var(--sans);
            box-shadow: 0 10px 26px -10px var(--red-glow);
            transition: background .25s, transform .25s var(--ease), box-shadow .25s var(--ease);
        }
        .btn-submit:hover, .auth-content button[type="submit"]:not(.toggle-pass):hover { background: var(--red-hover); transform: translateY(-2px); box-shadow: 0 16px 32px -12px var(--red-glow); }
        .btn-submit:active { transform: translateY(0) scale(.99); }
        .btn-submit::before {
            content: ''; position: absolute; top: 0; left: -60%; width: 40%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.28), transparent);
            transform: skewX(-20deg); transition: left .7s var(--ease);
        }
        .btn-submit:hover::before { left: 120%; }
        .btn-submit svg { width: 18px; height: 18px; transition: transform .25s var(--ease); }
        .btn-submit:hover svg { transform: translateX(4px); }
        .btn-submit .spinner { display: none; width: 20px; height: 20px; border: 2.5px solid rgba(255,255,255,.35); border-top-color: #fff; border-radius: 50%; animation: spin .7s linear infinite; }
        .btn-submit.loading { pointer-events: none; }
        .btn-submit.loading .label, .btn-submit.loading svg { display: none; }
        .btn-submit.loading .spinner { display: block; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .auth-alt { text-align: center; margin-top: 28px; font-size: 14px; color: var(--muted); }
        .auth-alt a { color: var(--red); font-weight: 600; }
        .auth-alt a:hover { text-decoration: underline; }

        .alert { display: flex; align-items: center; gap: 10px; padding: 12px 14px; border-radius: 12px; margin-bottom: 24px; font-size: 14px; border: 1px solid; animation: fade-up .5s var(--ease); }
        .alert-error   { background: rgba(220,38,38,.07); border-color: rgba(220,38,38,.3); color: var(--error); }
        .alert-success { background: rgba(22,163,74,.07); border-color: rgba(22,163,74,.3); color: var(--success); }

        /* Classes usadas pelas telas de recuperação/confirmação de senha */
        .auth-content .mb-4 { margin-bottom: 16px; }
        .auth-content .mt-4 { margin-top: 20px; }
        .auth-content .mt-1 { margin-top: 6px; }
        .auth-content .text-sm { font-size: 14px; color: var(--muted); line-height: 1.6; }
        .auth-content .text-green-600 { color: var(--success); }
        .auth-content .flex { display: flex; gap: 12px; align-items: center; }
        .auth-content .justify-between { justify-content: space-between; }
        .auth-content .justify-end { justify-content: flex-end; }
        .auth-content .underline { background: none; border: 0; text-decoration: underline; cursor: pointer; font: inherit; }

        /* ── ANIMAÇÕES DE ENTRADA ───────────────────────────── */
        .enter { opacity: 0; transform: translateY(18px); animation: fade-up .7s var(--ease) forwards; animation-delay: var(--d, 0s); }
        @keyframes fade-up { to { opacity: 1; transform: none; } }

        /* ── RESPONSIVO ─────────────────────────────────────── */
        @media (max-width: 960px) {
            body { grid-template-columns: 1fr; }
            .auth-left { display: none; }
            .auth-topbar { padding: 20px 24px; }
            .auth-topbar .brand { display: inline-flex; }
            .auth-topbar-link .txt { display: none; }
            .auth-content { padding: 16px 20px 48px; justify-content: flex-start; }
            .auth-form-wrap { padding-top: 24px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
            .enter { opacity: 1; transform: none; }
        }
    </style>

    @yield('styles')
</head>
<body>

{{-- ── PAINEL ESQUERDO ──────────────────────────────────────── --}}
<aside class="auth-left">
    <div class="auth-grid"></div>
    <div class="auth-glow g1"></div>
    <div class="auth-glow g2"></div>

    <a href="{{ url('/') }}" class="brand enter"><img src="/logo.svg" alt=""><span>Maint<em>Sys</em></span></a>

    <div>
        <h2 class="auth-left-headline enter" style="--d:.1s">
            Controle total da<br><span class="accent">manutenção industrial</span>
        </h2>
        <p class="auth-left-sub enter" style="--d:.2s">
            Acompanhe máquinas e equipe técnica em um só painel e saiba na hora quando algo precisa de atenção.
        </p>

        {{-- Cartão ilustrativo: o status da 1ª máquina alterna sozinho --}}
        <div class="live-card enter" style="--d:.3s" aria-hidden="true">
            <div class="live-head">
                <span><span class="dot"></span>Ao vivo</span>
                <span>Galpão A</span>
            </div>
            <div class="live-row">
                <div><b>Torno CNC TL-500</b><small>SN-2024-001</small></div>
                <span class="tag g" id="live-tag">OPERACIONAL</span>
            </div>
            <div class="live-row">
                <div><b>Compressor CX-12</b><small>SN-2023-118</small></div>
                <span class="tag y">MANUTENÇÃO</span>
            </div>
            <div class="live-row">
                <div><b>Fresadora FR-08</b><small>SN-2021-077</small></div>
                <span class="tag g">OPERACIONAL</span>
            </div>
        </div>
    </div>

    <div class="auth-left-foot enter" style="--d:.4s">
        <span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            Acesso seguro
        </span>
        <span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>
            Alertas em tempo real
        </span>
    </div>
</aside>

{{-- ── FORMULÁRIO ───────────────────────────────────────────── --}}
<main class="auth-right">
    <div class="auth-topbar">
        <a href="{{ url('/') }}" class="auth-topbar-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>
            <span class="txt">Voltar ao início</span>
        </a>
        <a href="{{ url('/') }}" class="brand"><img src="/logo.svg" alt=""><span>Maint<em>Sys</em></span></a>
        <button id="theme-btn" class="theme-btn" type="button">
            <svg id="theme-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></svg>
            <span id="theme-label">Escuro</span>
        </button>
    </div>

    <div class="auth-content enter" style="--d:.15s">
        @yield('content')
        {{-- Telas que usam <x-guest-layout> enviam o conteúdo pelo $slot --}}
        {{ $slot ?? '' }}
    </div>
</main>

<script>
(function () {
    // Alternância de tema claro/escuro
    const btn   = document.getElementById('theme-btn');
    const icon  = document.getElementById('theme-icon');
    const label = document.getElementById('theme-label');
    const html  = document.documentElement;
    const moon  = '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>';
    const sun   = '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>';

    function apply(t) {
        if (t === 'dark') {
            html.setAttribute('data-theme', 'dark');
            icon.innerHTML = sun;
            label.textContent = 'Claro';
        } else {
            html.removeAttribute('data-theme');
            icon.innerHTML = moon;
            label.textContent = 'Escuro';
        }
        try { localStorage.setItem('theme', t); } catch (e) {}
    }

    let saved = null;
    try { saved = localStorage.getItem('theme'); } catch (e) {}
    apply(saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));
    btn.addEventListener('click', () => apply(html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark'));

    // Mostrar/ocultar senha
    document.querySelectorAll('.toggle-pass').forEach(t => {
        t.addEventListener('click', () => {
            const input = document.getElementById(t.dataset.target);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            t.classList.toggle('on', show);
            t.setAttribute('aria-label', show ? 'Ocultar senha' : 'Mostrar senha');
        });
    });

    // Estado de carregamento ao enviar o formulário
    document.querySelectorAll('form').forEach(f => {
        f.addEventListener('submit', () => f.querySelector('.btn-submit')?.classList.add('loading'));
    });

    // Cartão ilustrativo: alterna o status da primeira máquina
    const tag = document.getElementById('live-tag');
    if (tag && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const estados = [['g', 'OPERACIONAL'], ['y', 'MANUTENÇÃO'], ['r', 'PARADA CRÍTICA'], ['y', 'MANUTENÇÃO']];
        let i = 0;
        setInterval(() => {
            i = (i + 1) % estados.length;
            tag.className = 'tag swap ' + estados[i][0];
            tag.textContent = estados[i][1];
        }, 2600);
    }
})();
</script>

@yield('scripts')
</body>
</html>
