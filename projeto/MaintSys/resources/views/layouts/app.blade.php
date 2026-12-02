<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MaintSys — @yield('title', 'Controle de Manutenção')</title>

    <script>
    (function(){var t=null;try{t=localStorage.getItem('theme');}catch(e){}if(t==='dark'||(t===null&&window.matchMedia('(prefers-color-scheme: dark)').matches)){document.documentElement.setAttribute('data-theme','dark');}})();
    </script>

    <link rel="icon" type="image/svg+xml" href="/logo.svg">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&family=jetbrains-mono:500" rel="stylesheet" />

    <style>
        /* ── TOKENS ── */
        :root {
            --red:       #E3000F;
            --red-dark:  #c4000d;
            --red-glow:  rgba(227, 0, 15, .4);
            --red-soft:  rgba(227, 0, 15, .08);

            --ink:       #0b0b0e;
            --ink-2:     #141418;
            --line-dark: rgba(255, 255, 255, .08);

            --bg:        #f7f7f8;
            --surface:   #ffffff;
            --card:      #ffffff;
            --field:     #ffffff;
            --border:    #e6e6ea;
            --border-hi: #cfcfd8;
            --text:      #16161a;
            --muted:     #62626e;

            --green:     #16a34a;
            --red-badge: #dc2626;
            --yellow:    #b45309;
            --blue:      #2563eb;
            --orange:    #c2410c;

            --mono:  'JetBrains Mono', ui-monospace, monospace;
            --sans:  'Instrument Sans', system-ui, sans-serif;
            /* alias de compatibilidade — views antigas usam --cond e --accent */
            --cond:  var(--sans);
            --accent:  var(--red);
            --accent2: var(--orange);

            --radius:    16px;
            --shadow:    0 1px 2px rgba(20,20,30,.04), 0 8px 24px -16px rgba(20,20,30,.18);
            --shadow-hi: 0 24px 48px -24px rgba(20,20,30,.3);
            --ease:      cubic-bezier(.2, .7, .2, 1);
            --sidebar-w: 264px;
        }

        [data-theme="dark"] {
            --bg:        #0e0e12;
            --surface:   #141419;
            --card:      #16161b;
            --field:     #1b1b21;
            --border:    #26262e;
            --border-hi: #383843;
            --text:      #ececf1;
            --muted:     #9a9aa6;

            --red:       #ff2a37;
            --red-dark:  #e0101d;
            --red-soft:  rgba(255, 42, 55, .1);
            --green:     #3ccf6e;
            --red-badge: #ff5c66;
            --yellow:    #e3b341;
            --blue:      #60a5fa;
            --orange:    #f0883e;

            --shadow:    0 1px 2px rgba(0,0,0,.3), 0 8px 24px -16px rgba(0,0,0,.6);
            --shadow-hi: 0 24px 48px -24px rgba(0,0,0,.8);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { height: 100%; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: var(--sans);
            font-size: 15px;
            line-height: 1.55;
            min-height: 100vh;
            display: flex;
            -webkit-font-smoothing: antialiased;
            transition: background .3s, color .3s;
        }

        a { text-decoration: none; color: inherit; }
        svg { flex-shrink: 0; }

        /* ─────────────────────────────────────────────────────
           SIDEBAR (sempre escura, igual ao painel do login)
        ───────────────────────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--ink);
            color: #fff;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            overflow: hidden auto;
            transition: transform .4s var(--ease);
        }

        .sidebar-glow {
            position: absolute; width: 320px; height: 320px; border-radius: 50%;
            background: var(--red-glow); filter: blur(90px); opacity: .55;
            top: -180px; left: -120px; pointer-events: none;
            animation: float 12s ease-in-out infinite;
        }
        @keyframes float { 0%,100% { transform: translate(0,0); } 50% { transform: translate(40px, 30px); } }
        .sidebar > :not(.sidebar-glow) { position: relative; }

        .sidebar-header { padding: 26px 22px 18px; }

        .brand { display: inline-flex; align-items: center; gap: 10px; font-weight: 700; font-size: 20px; letter-spacing: -.3px; }
        .brand img { width: 32px; height: 32px; transition: transform .6s var(--ease); }
        .brand:hover img { transform: rotate(90deg); }
        .brand em { font-style: normal; color: var(--red); }

        .sidebar-sub {
            font-family: var(--mono);
            font-size: 10px;
            color: rgba(255,255,255,.45);
            letter-spacing: 1.6px;
            text-transform: uppercase;
            margin-top: 6px;
        }

        .sidebar-section {
            padding: 20px 22px 8px;
            font-family: var(--mono);
            font-size: 10px;
            color: rgba(255,255,255,.38);
            letter-spacing: 1.6px;
            text-transform: uppercase;
        }

        .sidebar nav { padding: 0 12px; }

        .sidebar nav a {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            margin-bottom: 2px;
            color: rgba(255,255,255,.64);
            font-size: 15px;
            font-weight: 500;
            border-radius: 12px;
            transition: color .2s, background .2s, transform .2s var(--ease);
        }
        .sidebar nav a svg { width: 19px; height: 19px; transition: transform .3s var(--ease); }
        .sidebar nav a:hover { color: #fff; background: rgba(255,255,255,.06); }
        .sidebar nav a:hover svg { transform: scale(1.1); }

        .sidebar nav a.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(227,0,15,.9), rgba(227,0,15,.7));
            box-shadow: 0 10px 24px -12px var(--red-glow);
            font-weight: 600;
        }
        .sidebar nav a.active::before {
            content: ''; position: absolute; left: -12px; top: 10px; bottom: 10px; width: 3px;
            border-radius: 0 3px 3px 0; background: var(--red);
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 16px;
            border-top: 1px solid var(--line-dark);
        }

        .user-card { position: relative; display: flex; align-items: center; gap: 12px; padding: 6px; border-radius: 12px; color: inherit; text-decoration: none; transition: background .2s; }
        a.user-card:hover { background: rgba(255,255,255,.06); }
        a.user-card.active { background: rgba(227,0,15,.14); }
        .notif-count {
            position: absolute; top: 0; left: 36px;
            min-width: 18px; height: 18px; padding: 0 5px; border-radius: 999px;
            display: grid; place-items: center;
            background: var(--red); color: #fff; font: 700 10px var(--sans);
            box-shadow: 0 0 0 2px var(--ink);
        }
        .avatar {
            width: 40px; height: 40px; border-radius: 12px; flex-shrink: 0;
            display: grid; place-items: center;
            background: linear-gradient(135deg, var(--red), #ff6b4a);
            color: #fff; font-weight: 700; font-size: 15px;
        }
        .user-info { min-width: 0; }
        .user-name { font-weight: 600; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-email { color: rgba(255,255,255,.5); font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-role {
            display: inline-block; margin-top: 4px;
            font-family: var(--mono); font-size: 9px; letter-spacing: 1.2px; text-transform: uppercase;
            padding: 2px 8px; border-radius: 999px;
            color: #ff6b73; background: rgba(227,0,15,.16);
        }

        .btn-logout {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; margin-top: 12px; padding: 10px 14px;
            background: rgba(255,255,255,.04); border: 1px solid var(--line-dark); border-radius: 12px;
            color: rgba(255,255,255,.7); font: 500 14px var(--sans); cursor: pointer;
            transition: color .2s, border-color .2s, background .2s;
        }
        .btn-logout svg { width: 16px; height: 16px; }
        .btn-logout:hover { color: #fff; border-color: rgba(227,0,15,.6); background: rgba(227,0,15,.14); }

        .sidebar-backdrop {
            position: fixed; inset: 0; z-index: 90; background: rgba(0,0,0,.5);
            backdrop-filter: blur(2px); opacity: 0; pointer-events: none; transition: opacity .3s;
        }

        /* ─────────────────────────────────────────────────────
           MAIN
        ───────────────────────────────────────────────────── */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* ── TOPBAR ── */
        .topbar {
            height: 68px;
            display: flex;
            align-items: center;
            padding: 0 36px;
            gap: 14px;
            position: sticky;
            top: 0;
            z-index: 50;
            background: color-mix(in srgb, var(--bg) 80%, transparent);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
        }

        .menu-toggle {
            display: none; width: 40px; height: 40px; border-radius: 12px;
            border: 1px solid var(--border); background: var(--surface); color: var(--text);
            place-items: center; cursor: pointer;
        }
        .menu-toggle svg { width: 20px; height: 20px; }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--muted);
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
        }
        .breadcrumb a { color: var(--muted) !important; transition: color .2s; }
        .breadcrumb a:hover { color: var(--text) !important; }
        .breadcrumb > span:last-child { color: var(--text); font-weight: 600; overflow: hidden; text-overflow: ellipsis; }
        .breadcrumb .home { color: var(--muted); }
        .breadcrumb .sep { color: var(--border-hi); }

        .topbar-alert {
            display: inline-flex; align-items: center; gap: 10px;
            padding: 8px 14px; border-radius: 999px;
            font-size: 13px; font-weight: 500;
            color: var(--red); background: var(--red-soft); border: 1px solid rgba(227,0,15,.25);
            animation: slide-down .5s var(--ease);
            max-width: 46%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        @keyframes slide-down { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: none; } }

        .theme-toggle {
            margin-left: auto;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 999px;
            color: var(--muted);
            font: 500 13px var(--sans);
            cursor: pointer;
            transition: color .2s, border-color .2s, transform .2s var(--ease);
        }
        .theme-toggle svg { width: 15px; height: 15px; }
        .theme-toggle:hover { color: var(--text); border-color: var(--border-hi); transform: translateY(-1px); }

        /* ── CONTENT ── */
        .content {
            padding: 32px 36px 56px;
            flex: 1;
            width: 100%;
            max-width: 1320px;
        }

        /* Entrada suave dos blocos da página */
        .content > * { animation: fade-up .6s var(--ease) both; }
        .content > *:nth-child(2) { animation-delay: .06s; }
        .content > *:nth-child(3) { animation-delay: .12s; }
        .content > *:nth-child(4) { animation-delay: .18s; }
        .content > *:nth-child(n+5) { animation-delay: .24s; }
        @keyframes fade-up { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }

        /* ── ALERTS ── */
        .alert {
            display: flex; align-items: center; gap: 12px;
            padding: 14px 16px;
            margin-bottom: 20px;
            border: 1px solid;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 500;
            transition: opacity .4s, transform .4s var(--ease);
        }
        .alert svg { width: 18px; height: 18px; }
        .alert .alert-close { margin-left: auto; background: none; border: 0; color: inherit; opacity: .6; cursor: pointer; font-size: 18px; line-height: 1; }
        .alert .alert-close:hover { opacity: 1; }
        .alert.hide { opacity: 0; transform: translateY(-8px); }

        .alert-success { background: rgba(22,163,74,.08); border-color: rgba(22,163,74,.28); color: var(--green); }
        .alert-error   { background: rgba(220,38,38,.08); border-color: rgba(220,38,38,.28); color: var(--red-badge); }
        .alert-warning { background: var(--red-soft);     border-color: rgba(227,0,15,.28); color: var(--red); }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .page-title {
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -1px;
            line-height: 1.15;
            color: var(--text);
        }

        .page-title small {
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: var(--mono);
            font-size: 11px;
            font-weight: 500;
            color: var(--red);
            letter-spacing: 1.6px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .page-title small::before { content: ''; width: 18px; height: 2px; background: var(--red); }

        .page-actions { display: flex; gap: 10px; flex-wrap: wrap; }

        /* ── STATS GRID ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            --tone: var(--text);
            position: relative;
            overflow: hidden;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 22px;
            box-shadow: var(--shadow);
            transition: transform .3s var(--ease), box-shadow .3s var(--ease), border-color .3s;
        }
        .stat-card::after {
            content: ''; position: absolute; width: 140px; height: 140px; border-radius: 50%;
            right: -60px; top: -60px; background: var(--tone); opacity: .07;
            transition: transform .5s var(--ease), opacity .3s;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-hi); border-color: var(--border-hi); }
        .stat-card:hover::after { transform: scale(1.4); opacity: .12; }

        .stat-card.green  { --tone: var(--green); }
        .stat-card.red    { --tone: var(--red); }
        .stat-card.yellow { --tone: var(--yellow); }
        .stat-card.blue   { --tone: var(--blue); }

        .stat-label {
            display: flex; align-items: center; gap: 8px;
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            margin-bottom: 10px;
        }
        .stat-label::before { content: ''; width: 8px; height: 8px; border-radius: 50%; background: var(--tone); }
        .stat-card:not(.green):not(.red):not(.yellow):not(.blue) .stat-label::before { background: var(--border-hi); }

        .stat-value {
            font-size: 38px;
            font-weight: 700;
            letter-spacing: -1.4px;
            line-height: 1;
            color: var(--tone) !important;
        }

        /* ── CARD GENÉRICO / TABELA ── */
        .card, .table-wrap {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }
        .card { padding: 24px; }
        .table-wrap { overflow-x: auto; }
        /* Segunda linha pequena dentro de uma célula (ex.: técnico abaixo da máquina) */
        .cell-sub { display: block; margin-top: 2px; font-size: 12.5px; font-weight: 400; color: var(--muted); white-space: nowrap; }
        td.nowrap, td .badge { white-space: nowrap; }

        table { width: 100%; border-collapse: collapse; }

        thead th {
            padding: 14px 18px;
            text-align: left;
            font-family: var(--mono);
            font-size: 10.5px;
            font-weight: 500;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .2s;
            animation: row-in .5s var(--ease) both;
        }
        tbody tr:nth-child(1) { animation-delay: .12s; } tbody tr:nth-child(2) { animation-delay: .16s; }
        tbody tr:nth-child(3) { animation-delay: .2s; }  tbody tr:nth-child(4) { animation-delay: .24s; }
        tbody tr:nth-child(5) { animation-delay: .28s; } tbody tr:nth-child(n+6) { animation-delay: .32s; }
        @keyframes row-in { from { opacity: 0; transform: translateX(-8px); } to { opacity: 1; transform: none; } }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: var(--red-soft); }

        tbody td {
            padding: 14px 18px;
            font-size: 14px;
            color: var(--text);
            white-space: normal;
        }

        .cell-strong { font-weight: 600; }
        .cell-muted  { color: var(--muted); }
        .cell-code   { font-family: var(--mono); font-size: 12.5px; color: var(--red); white-space: nowrap; }
        .cell-id     { font-family: var(--mono); font-size: 12px; color: var(--muted); white-space: nowrap; }

        .empty-state { text-align: center; padding: 56px 24px !important; color: var(--muted); white-space: normal; }
        .empty-state svg { width: 40px; height: 40px; margin: 0 auto 12px; opacity: .45; display: block; }
        .empty-state b { display: block; color: var(--text); font-size: 16px; margin-bottom: 4px; }

        /* ── BADGES ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 11px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 999px;
            white-space: nowrap;
            color: var(--muted);
            background: rgba(127,127,140,.1);
        }
        .badge::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }

        .badge-green  { color: var(--green);     background: rgba(22,163,74,.1); }
        .badge-red    { color: var(--red-badge); background: rgba(220,38,38,.1); }
        .badge-red::before { animation: pulse 1.6s ease-in-out infinite; }
        .badge-yellow { color: var(--yellow);    background: rgba(180,83,9,.1); }
        .badge-blue   { color: var(--blue);      background: rgba(37,99,235,.1); }
        .badge-orange { color: var(--orange);    background: rgba(194,65,12,.1); }
        .badge-gray   { color: var(--muted);     background: rgba(127,127,140,.1); }
        .badge-lg     { font-size: 14px; padding: 8px 16px; }
        @keyframes pulse { 0%,100% { box-shadow: 0 0 0 0 currentColor; } 50% { box-shadow: 0 0 0 4px transparent; opacity: .6; } }

        /* ── BUTTONS ── */
        .btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            font: 600 14px var(--sans);
            text-decoration: none;
            border: 1px solid transparent;
            border-radius: 999px;
            cursor: pointer;
            white-space: nowrap;
            transition: background .2s, color .2s, border-color .2s, transform .25s var(--ease), box-shadow .25s var(--ease);
        }
        .btn svg { width: 16px; height: 16px; transition: transform .25s var(--ease); }
        .btn:active { transform: scale(.98); }

        .btn-primary { background: var(--red); color: #fff; box-shadow: 0 8px 20px -10px var(--red-glow); }
        .btn-primary:hover { background: var(--red-dark); transform: translateY(-2px); box-shadow: 0 14px 28px -12px var(--red-glow); }
        .btn-primary:hover svg { transform: rotate(90deg); }

        .btn-secondary { background: var(--surface); border-color: var(--border); color: var(--text); }
        .btn-secondary:hover { border-color: var(--border-hi); transform: translateY(-1px); box-shadow: var(--shadow); }

        .btn-danger { background: transparent; border-color: rgba(220,38,38,.3); color: var(--red-badge); }
        .btn-danger:hover { background: rgba(220,38,38,.1); border-color: var(--red-badge); }

        .btn-sm { padding: 7px 13px; font-size: 13px; }
        .btn-icon { width: 34px; height: 34px; padding: 0; border-radius: 10px; }
        .btn-icon svg { width: 16px; height: 16px; }

        /* ── FORMS ── */
        .form-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 32px;
            max-width: 820px;
        }

        .form-section-title {
            display: flex; align-items: center; gap: 10px;
            font-size: 15px; font-weight: 600; margin-bottom: 18px;
        }
        .form-section-title svg { width: 18px; height: 18px; color: var(--red); }
        .form-divider { border: 0; border-top: 1px solid var(--border); margin: 8px 0 26px; }

        .form-group { margin-bottom: 20px; }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            height: 48px;
            padding: 0 16px;
            background: var(--field);
            border: 1.5px solid var(--border);
            border-radius: 12px;
            color: var(--text);
            font: 500 15px var(--sans);
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .3s;
        }
        textarea.form-control { height: auto; padding: 14px 16px; resize: vertical; line-height: 1.5; }
        select.form-control {
            appearance: none; cursor: pointer; padding-right: 44px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2362626e' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 14px center; background-size: 18px;
        }
        .form-control::placeholder { color: var(--muted); opacity: .6; }
        .form-control:hover { border-color: var(--border-hi); }
        .form-control:focus { border-color: var(--red); box-shadow: 0 0 0 4px var(--red-soft); }
        [data-theme="dark"] .form-control { color-scheme: dark; }
        .form-control option { background: var(--surface); color: var(--text); }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-hint { margin-top: 6px; font-size: 12.5px; color: var(--muted); }
        .form-error { margin-top: 6px; font-size: 13px; color: var(--red-badge); animation: shake .4s; }
        @keyframes shake { 20%, 60% { transform: translateX(-4px); } 40%, 80% { transform: translateX(4px); } }

        .form-check { display: inline-flex; align-items: center; gap: 10px; cursor: pointer; font-size: 14px; font-weight: 500; user-select: none; }
        .form-check input {
            appearance: none; width: 20px; height: 20px; border: 1.5px solid var(--border-hi); border-radius: 6px;
            background: var(--field); cursor: pointer; display: grid; place-items: center; transition: background .2s, border-color .2s;
        }
        .form-check input::after { content: ''; width: 5px; height: 10px; border: solid #fff; border-width: 0 2px 2px 0; rotate: 45deg; translate: 0 -1px; scale: 0; transition: scale .2s var(--ease); }
        .form-check input:checked { background: var(--red); border-color: var(--red); }
        .form-check input:checked::after { scale: 1; }

        .form-group-check { display: flex; align-items: flex-end; min-height: 76px; padding-bottom: 14px; }
        .form-group-check label.form-check { display: inline-flex; margin-bottom: 0; font-size: 14px; font-weight: 500; }

        .form-callout { padding: 18px 18px 0; margin-bottom: 20px; border-radius: 14px; border: 1px dashed var(--border-hi); background: rgba(127,127,140,.04); }
        .form-callout-title { font-size: 14px; font-weight: 600; margin-bottom: 14px; }
        .form-callout-title span { font-weight: 400; color: var(--muted); }

        .form-actions { display: flex; gap: 10px; flex-wrap: wrap; padding-top: 24px; margin-top: 8px; border-top: 1px solid var(--border); }

        /* ── FICHA DE DETALHES ── */
        .detail-layout { display: grid; grid-template-columns: minmax(0, 380px) minmax(0, 1fr); gap: 20px; align-items: start; }
        .detail-hero { display: flex; align-items: center; gap: 16px; margin-bottom: 22px; }
        .detail-icon {
            width: 56px; height: 56px; border-radius: 16px; display: grid; place-items: center;
            background: var(--red-soft); color: var(--red);
        }
        .detail-icon svg { width: 26px; height: 26px; }
        .detail-row { display: flex; justify-content: space-between; align-items: baseline; gap: 16px; padding: 13px 0; border-bottom: 1px solid var(--border); }
        .detail-row:last-child { border-bottom: 0; }
        .detail-label { font-size: 13px; color: var(--muted); }
        .detail-value { font-size: 14px; font-weight: 600; text-align: right; word-break: break-word; }
        .section-label { font-family: var(--mono); font-size: 10.5px; letter-spacing: 1.2px; text-transform: uppercase; color: var(--muted); margin-bottom: 10px; }
        .detail-text { color: var(--muted); font-size: 14px; line-height: 1.7; white-space: pre-line; }

        /* ── PAGINATION ── */
        .pagination {
            display: flex;
            gap: 6px;
            padding: 14px;
            justify-content: center;
            border-top: 1px solid var(--border);
            flex-wrap: wrap;
        }
        .pagination:not(:has(a, span)) { display: none; }
        .pagination a, .pagination span {
            min-width: 36px; height: 36px; padding: 0 10px;
            display: inline-grid; place-items: center;
            font-size: 13px; font-weight: 600;
            color: var(--muted);
            border: 1px solid var(--border);
            border-radius: 10px;
            transition: color .2s, border-color .2s, background .2s;
        }
        .pagination a:hover { color: var(--red); border-color: var(--red); }
        .pagination .active-page { color: #fff; background: var(--red); border-color: var(--red); }
        .pagination span[aria-disabled] { opacity: .4; }

        /* ── UTILS ── */
        .mono { font-family: var(--mono); }
        .muted { color: var(--muted); }
        .actions { display: flex; gap: 6px; align-items: center; }
        .actions form { display: inline-flex; }

        /* ── MODAL ── */
        .modal {
            position: fixed; inset: 0; z-index: 9999;
            display: flex; align-items: center; justify-content: center; padding: 20px;
            background: rgba(10,10,14,.55); backdrop-filter: blur(6px);
            opacity: 0; pointer-events: none; transition: opacity .25s;
        }
        .modal.open { opacity: 1; pointer-events: auto; }
        .modal-box {
            width: 100%; max-width: 420px; padding: 28px;
            background: var(--card); border: 1px solid var(--border); border-radius: 20px;
            box-shadow: 0 40px 80px -30px rgba(0,0,0,.5);
            transform: scale(.94) translateY(10px); transition: transform .35s var(--ease);
        }
        .modal.open .modal-box { transform: none; }
        .modal-icon { width: 48px; height: 48px; border-radius: 14px; display: grid; place-items: center; background: rgba(220,38,38,.1); color: var(--red-badge); margin-bottom: 18px; }
        .modal-icon svg { width: 24px; height: 24px; }
        .modal-title { font-size: 18px; font-weight: 700; margin-bottom: 6px; }
        .modal-text { color: var(--muted); font-size: 14px; margin-bottom: 24px; }
        .modal-actions { display: flex; gap: 10px; justify-content: flex-end; }
        .modal-actions .btn-danger { background: var(--red-badge); color: #fff; border-color: var(--red-badge); }
        .modal-actions .btn-danger:hover { background: #b91c1c; }

        /* ── SCROLLBAR ── */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-hi); border-radius: 8px; border: 2px solid var(--bg); }
        ::-webkit-scrollbar-thumb:hover { background: var(--red); }

        /* ── RESPONSIVO ── */
        @media (max-width: 1100px) {
            .detail-layout { grid-template-columns: 1fr; }
        }
        @media (max-width: 900px) {
            .sidebar { transform: translateX(-100%); }
            body.menu-open .sidebar { transform: none; }
            body.menu-open .sidebar-backdrop { opacity: 1; pointer-events: auto; }
            .main { margin-left: 0; }
            .menu-toggle { display: grid; }
            .topbar { padding: 0 16px; height: 62px; }
            .topbar-alert { display: none; }
            .theme-toggle .label { display: none; }
            .content { padding: 22px 16px 48px; }
            .page-title { font-size: 26px; }
            .form-card { padding: 22px; }
            .form-row { grid-template-columns: 1fr; gap: 0; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .stat-card { padding: 16px; }
            .stat-value { font-size: 30px; }
            tbody td { white-space: nowrap; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
        }

        /* ── PRINT ── */
        @media print {
            .sidebar, .topbar, .actions, .pagination,
            .btn-export-group, .no-print { display: none !important; }
            .main { margin-left: 0 !important; }
            .content { padding: 0 !important; }
            body { background: #fff !important; color: #000 !important; font-size: 11pt; }
            .table-wrap, .card, .stat-card { box-shadow: none !important; border: 1px solid #ccc !important; }
            a { color: #000 !important; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- MODAL DE CONFIRMAÇÃO --}}
<div id="modal-confirm" class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-msg">
    <div class="modal-box">
        <div class="modal-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M10 11v6M14 11v6"/></svg>
        </div>
        <div id="modal-msg" class="modal-title"></div>
        <div class="modal-text">Esta ação não pode ser desfeita.</div>
        <div class="modal-actions">
            <button type="button" onclick="modalCancel()" class="btn btn-secondary">Cancelar</button>
            <button type="button" id="modal-confirm-btn" class="btn btn-danger">Excluir</button>
        </div>
    </div>
</div>

<script>
let _modalForm = null;
function confirmDelete(form, msg) {
    _modalForm = form;
    document.getElementById('modal-msg').textContent = msg;
    document.getElementById('modal-confirm').classList.add('open');
}
function modalCancel() {
    document.getElementById('modal-confirm').classList.remove('open');
    _modalForm = null;
}
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('modal-confirm-btn').addEventListener('click', function () {
        if (_modalForm) _modalForm.submit();
    });
    document.getElementById('modal-confirm').addEventListener('click', function (e) {
        if (e.target === this) modalCancel();
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') modalCancel(); });
});
</script>

{{-- ── SIDEBAR ────────────────────────────────────────── --}}
<aside class="sidebar" id="sidebar">
    <div class="sidebar-glow"></div>

    <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="brand"><img src="/logo.svg" alt=""><span>Maint<em>Sys</em></span></a>
        <div class="sidebar-sub">Manutenção Industrial</div>
    </div>

    <div class="sidebar-section">Sistema</div>
    <nav>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
            Dashboard
        </a>
    </nav>

    @php $usuarioLogado = auth()->user(); @endphp

    <div class="sidebar-section">Equipamentos</div>
    <nav>
        @if($usuarioLogado->hasPermission('maquinas.visualizar'))
        <a href="{{ route('maquinas.index') }}" class="{{ request()->routeIs('maquinas.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1z"/></svg>
            Máquinas
        </a>
        @endif
        @if($usuarioLogado->hasPermission('historico.visualizar'))
        <a href="{{ route('historico.index') }}" class="{{ request()->routeIs('historico.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 3"/></svg>
            Histórico
        </a>
        @endif
    </nav>

    <div class="sidebar-section">Operações</div>
    <nav>
        @if($usuarioLogado->hasPermission('ordens.visualizar'))
        <a href="{{ route('ordens.index') }}" class="{{ request()->routeIs('ordens.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2"/><rect x="9" y="2" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
            Ordens de Serviço
        </a>
        @endif
        @if($usuarioLogado->hasPermission('tecnicos.visualizar'))
        <a href="{{ route('tecnicos.index') }}" class="{{ request()->routeIs('tecnicos.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg>
            Técnicos
        </a>
        @endif
    </nav>

    {{-- Área administrativa: só aparece para quem pode gerenciar usuários --}}
    @if($usuarioLogado->canManageUsers())
    <div class="sidebar-section">Administração</div>
    <nav>
        @if($usuarioLogado->hasPermission('usuarios.visualizar'))
        <a href="{{ route('usuarios.index') }}" class="{{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg>
            Usuários
        </a>
        @endif
        @if($usuarioLogado->hasPermission('acesso.gerenciar'))
        <a href="{{ route('acesso.index') }}" class="{{ request()->routeIs('acesso.*') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
            Gerenciar Acesso
        </a>
        @endif
    </nav>
    @endif

    <div class="sidebar-footer">
        @php
            // Iniciais do usuário para o avatar (ex.: "Carlos Silva" → "CS")
            $iniciais = collect(explode(' ', trim($usuarioLogado->name)))->filter()->take(2)
                ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
            // Notificações não lidas (ex.: O.S. atribuída ao técnico)
            $notificacoesNaoLidas = $usuarioLogado->unreadNotifications()->count();
        @endphp
        {{-- Cartão do usuário: leva ao perfil, onde ficam as notificações --}}
        <a href="{{ route('profile.edit') }}" class="user-card {{ request()->routeIs('profile.*') ? 'active' : '' }}" title="Meu perfil e notificações">
            <div class="avatar">{{ $iniciais }}</div>
            @if($notificacoesNaoLidas > 0)
                <span class="notif-count" aria-label="{{ $notificacoesNaoLidas }} notificações não lidas">{{ $notificacoesNaoLidas > 9 ? '9+' : $notificacoesNaoLidas }}</span>
            @endif
            <div class="user-info">
                <div class="user-name">{{ $usuarioLogado->name }}</div>
                <div class="user-email">{{ $usuarioLogado->email }}</div>
                <div class="user-role">{{ $usuarioLogado->role }}</div>
            </div>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>
                Sair do sistema
            </button>
        </form>
    </div>
</aside>
<div class="sidebar-backdrop" id="sidebar-backdrop"></div>

{{-- ── MAIN ─────────────────────────────────────────────── --}}
<div class="main">

    {{-- TOPBAR --}}
    <header class="topbar">
        <button type="button" class="menu-toggle" id="menu-toggle" aria-label="Abrir menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>

        <div class="breadcrumb">
            <span class="home">MaintSys</span>
            <span class="sep">/</span>
            {!! $__env->yieldContent('breadcrumb', '<span>dashboard</span>') !!}
        </div>

        @if(session('alerta'))
        <div class="topbar-alert" title="{{ session('alerta') }}">
            {{ session('alerta') }}
        </div>
        @endif

        <button id="theme-toggle" class="theme-toggle" type="button" title="Alternar tema claro/escuro">
            <svg id="theme-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></svg>
            <span id="theme-label" class="label">Escuro</span>
        </button>
    </header>

    {{-- CONTENT --}}
    <main class="content">

        @if(session('alerta'))
        <div class="alert alert-warning" data-mobile-only>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0zM12 9v4M12 17h.01"/></svg>
            {{ session('alerta') }}
            <button type="button" class="alert-close" aria-label="Fechar">×</button>
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            {{ session('success') }}
            <button type="button" class="alert-close" aria-label="Fechar">×</button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-error">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M15 9l-6 6M9 9l6 6"/></svg>
            {{ session('error') }}
            <button type="button" class="alert-close" aria-label="Fechar">×</button>
        </div>
        @endif

        @yield('content')
    </main>

</div>

<script>
(function () {
    // Alternância de tema claro/escuro
    const toggle = document.getElementById('theme-toggle');
    const icon   = document.getElementById('theme-icon');
    const label  = document.getElementById('theme-label');
    const html   = document.documentElement;
    const moon   = '<path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>';
    const sun    = '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>';

    function apply(theme) {
        if (theme === 'dark') {
            html.setAttribute('data-theme', 'dark');
            icon.innerHTML = sun;
            label.textContent = 'Claro';
        } else {
            html.removeAttribute('data-theme');
            icon.innerHTML = moon;
            label.textContent = 'Escuro';
        }
        try { localStorage.setItem('theme', theme); } catch (e) {}
    }

    let saved = null;
    try { saved = localStorage.getItem('theme'); } catch (e) {}
    apply(saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));
    toggle.addEventListener('click', () => apply(html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark'));

    // Menu lateral no celular
    const body = document.body;
    document.getElementById('menu-toggle').addEventListener('click', () => body.classList.add('menu-open'));
    document.getElementById('sidebar-backdrop').addEventListener('click', () => body.classList.remove('menu-open'));

    // Alerta de status: no computador aparece na barra do topo; no celular, como aviso no conteúdo
    const mobileAlert = document.querySelector('[data-mobile-only]');
    const syncAlert = () => { if (mobileAlert) mobileAlert.style.display = matchMedia('(max-width: 900px)').matches ? '' : 'none'; };
    syncAlert();
    addEventListener('resize', syncAlert);

    // Fechar alertas (e fechar sozinho os de sucesso)
    const close = el => { el.classList.add('hide'); setTimeout(() => el.remove(), 400); };
    document.querySelectorAll('.alert .alert-close').forEach(b => b.addEventListener('click', () => close(b.parentElement)));
    document.querySelectorAll('.alert-success').forEach(el => setTimeout(() => close(el), 5000));

    // Contador animado nos cards de estatística
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.querySelectorAll('.stat-value').forEach(el => {
            const target = parseInt(el.textContent.trim(), 10);
            if (!Number.isFinite(target) || target <= 0) return;
            const start = performance.now();
            const step = now => {
                const p = Math.min((now - start) / 900, 1);
                el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(step);
            };
            el.textContent = '0';
            requestAnimationFrame(step);
        });
    }

    // Estado de carregamento nos botões de salvar
    document.querySelectorAll('form').forEach(f => f.addEventListener('submit', () => {
        const btn = f.querySelector('button[type="submit"].btn-primary');
        if (btn) { btn.style.opacity = '.7'; btn.style.pointerEvents = 'none'; }
    }));
})();
</script>

@stack('scripts')
</body>
</html>
