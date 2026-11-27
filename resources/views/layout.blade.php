<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — EduPro AI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
    /* ═══════════════════════════════════════════════
       DESIGN SYSTEM — EduPro AI
       Niveau: Enterprise SaaS / School Management
    ═══════════════════════════════════════════════ */
    :root {
        /* Brand */
        --brand:          #2563eb;
        --brand-dark:     #1d4ed8;
        --brand-soft:     #eff6ff;
        --brand-mid:      #3b82f6;
        --accent:         #7c3aed;
        --accent-soft:    #f5f3ff;
        --accent-mid:     #8b5cf6;

        /* Status */
        --success:        #059669;
        --success-soft:   #ecfdf5;
        --warning:        #d97706;
        --warning-soft:   #fffbeb;
        --danger:         #dc2626;
        --danger-soft:    #fef2f2;
        --info:           #0284c7;
        --info-soft:      #f0f9ff;

        /* Neutrals */
        --gray-50:  #f9fafb;
        --gray-100: #f3f4f6;
        --gray-200: #e5e7eb;
        --gray-300: #d1d5db;
        --gray-400: #9ca3af;
        --gray-500: #6b7280;
        --gray-600: #4b5563;
        --gray-700: #374151;
        --gray-800: #1f2937;
        --gray-900: #111827;

        /* Layout */
        --sidebar-w:   256px;
        --topbar-h:    60px;

        /* Theme tokens */
        --bg:          #f3f4f6;
        --surface:     #ffffff;
        --surface2:    #f9fafb;
        --border:      #e5e7eb;
        --text:        #111827;
        --text-2:      #374151;
        --text-muted:  #6b7280;
        --text-light:  #9ca3af;

        /* Aliases */
        --tx1:         var(--text);
        --tx2:         var(--text-2);
        --tx3:         var(--text-muted);
        --warn:        var(--warning);
        --brd:         var(--border);

        /* Shadows */
        --s1: 0 1px 2px rgba(0,0,0,0.05);
        --s2: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
        --s3: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
        --s4: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        --s5: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);

        /* Radius */
        --r-sm:  6px;
        --r:     8px;
        --r-md:  10px;
        --r-lg:  12px;
        --r-xl:  16px;
        --r-2xl: 20px;
        --r-full: 9999px;
    }

    [data-theme="dark"] {
        --bg:        #0d1117;
        --surface:   #161b22;
        --surface2:  #1c2128;
        --border:    #30363d;
        --text:      #e6edf3;
        --text-2:    #c9d1d9;
        --text-muted:#8b949e;
        --text-light:#484f58;
        --brand-soft: rgba(37,99,235,0.1);
        --accent-soft: rgba(124,58,237,0.1);
        --success-soft: rgba(5,150,105,0.1);
        --warning-soft: rgba(217,119,6,0.1);
        --danger-soft: rgba(220,38,38,0.1);
        --s1: 0 1px 2px rgba(0,0,0,0.3);
        --s2: 0 1px 3px rgba(0,0,0,0.4);
        --s3: 0 4px 6px -1px rgba(0,0,0,0.4);
        --s4: 0 10px 15px -3px rgba(0,0,0,0.5);
        --s5: 0 20px 25px -5px rgba(0,0,0,0.5);
    }

    /* ─── RESET ─── */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; font-size: 14px; }
    body {
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        background: var(--bg);
        color: var(--text);
        min-height: 100vh;
        line-height: 1.6;
        transition: background .2s, color .2s;
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
    }

    /* ─── SIDEBAR ─── */
    .sidebar {
        position: fixed; top: 0; left: 0;
        width: var(--sidebar-w);
        height: 100vh;
        background: var(--surface);
        border-right: 1px solid var(--border);
        display: flex; flex-direction: column;
        z-index: 100;
        transition: transform .25s cubic-bezier(.4,0,.2,1);
    }

    /* Sidebar Logo */
    .sb-logo {
        display: flex; align-items: center; gap: 10px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        text-decoration: none;
        min-height: var(--topbar-h);
    }
    .sb-logo-icon {
        width: 34px; height: 34px;
        background: var(--brand);
        border-radius: var(--r-md);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 1rem; font-weight: 800; letter-spacing: -1px;
        flex-shrink: 0;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
    }
    .sb-logo-text { line-height: 1.2; }
    .sb-logo-text b { display: block; font-size: .9rem; font-weight: 800; color: var(--text); letter-spacing: -.3px; }
    .sb-logo-text small { font-size: .68rem; color: var(--text-muted); font-weight: 500; }

    /* Sidebar Nav */
    .sb-nav { flex: 1; overflow-y: auto; padding: 10px 12px; }
    .sb-nav::-webkit-scrollbar { width: 0; }

    .sb-label {
        font-size: .68rem; font-weight: 700; text-transform: uppercase;
        letter-spacing: .8px; color: var(--text-light);
        padding: 12px 10px 4px; display: block;
    }

    .sb-link {
        display: flex; align-items: center; gap: 9px;
        padding: 7px 10px; border-radius: var(--r);
        text-decoration: none; color: var(--text-muted);
        font-size: .82rem; font-weight: 500;
        transition: all .15s; margin-bottom: 1px;
        position: relative;
    }
    .sb-link i { width: 18px; text-align: center; font-size: .95rem; flex-shrink: 0; }
    .sb-link:hover { background: var(--gray-100); color: var(--text); }
    [data-theme="dark"] .sb-link:hover { background: var(--surface2); color: var(--text); }
    .sb-link.active {
        background: var(--brand-soft);
        color: var(--brand);
        font-weight: 600;
    }
    [data-theme="dark"] .sb-link.active { background: rgba(37,99,235,0.15); color: #60a5fa; }
    .sb-link.active i { color: var(--brand); }
    [data-theme="dark"] .sb-link.active i { color: #60a5fa; }

    .sb-count {
        margin-left: auto; font-size: .68rem; font-weight: 700;
        background: var(--gray-100); color: var(--text-muted);
        padding: 1px 7px; border-radius: var(--r-full);
        min-width: 20px; text-align: center;
    }
    [data-theme="dark"] .sb-count { background: var(--surface2); }
    .sb-link.active .sb-count { background: rgba(37,99,235,0.15); color: var(--brand); }

    .sb-ai-link {
        background: linear-gradient(135deg, rgba(124,58,237,.08), rgba(37,99,235,.06));
        border: 1px solid rgba(124,58,237,.18);
        color: #7c3aed !important;
    }
    .sb-ai-link:hover { background: linear-gradient(135deg, rgba(124,58,237,.14), rgba(37,99,235,.1)) !important; }
    [data-theme="dark"] .sb-ai-link { border-color: rgba(124,58,237,.3); color: #a78bfa !important; }
    .sb-ai-link i { color: #7c3aed !important; }
    [data-theme="dark"] .sb-ai-link i { color: #a78bfa !important; }

    /* Sidebar Footer */
    .sb-footer { padding: 12px; border-top: 1px solid var(--border); }
    .sb-user {
        display: flex; align-items: center; gap: 10px;
        padding: 8px 10px; border-radius: var(--r);
        background: var(--surface2); border: 1px solid var(--border);
        cursor: default;
    }
    .sb-user-av {
        width: 30px; height: 30px; border-radius: 50%;
        background: linear-gradient(135deg, var(--brand), var(--accent));
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: .78rem; font-weight: 700; flex-shrink: 0;
    }
    .sb-user-name { font-size: .78rem; font-weight: 600; color: var(--text); line-height: 1.2; }
    .sb-user-role { font-size: .68rem; color: var(--text-muted); }

    /* ─── TOPBAR ─── */
    .topbar {
        position: fixed; top: 0; left: var(--sidebar-w); right: 0;
        height: var(--topbar-h);
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; padding: 0 20px; gap: 12px;
        z-index: 90;
        transition: left .25s;
    }

    .tb-search {
        flex: 1; max-width: 380px; position: relative;
    }
    .tb-search input {
        width: 100%; background: var(--surface2);
        border: 1px solid var(--border); border-radius: var(--r-full);
        padding: 7px 14px 7px 36px; font-size: .82rem;
        color: var(--text); font-family: inherit; outline: none;
        transition: all .15s;
    }
    .tb-search input::placeholder { color: var(--text-light); }
    .tb-search input:focus {
        background: var(--surface); border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }
    .tb-search i {
        position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
        color: var(--text-light); font-size: .85rem; pointer-events: none;
    }

    .tb-title { flex: 1; font-size: .9rem; font-weight: 600; color: var(--text); }
    .tb-title small { display: block; font-size: .72rem; color: var(--text-muted); font-weight: 400; }

    .tb-actions { display: flex; align-items: center; gap: 6px; }

    .tb-btn {
        width: 36px; height: 36px; border-radius: var(--r);
        border: 1px solid var(--border); background: var(--surface);
        color: var(--text-muted); display: flex; align-items: center;
        justify-content: center; cursor: pointer; font-size: .9rem;
        transition: all .15s; position: relative;
    }
    .tb-btn:hover { background: var(--surface2); color: var(--text); border-color: var(--gray-300); }
    .tb-btn.ai-btn {
        background: linear-gradient(135deg, var(--brand), var(--accent));
        border: none; color: #fff; width: auto; padding: 0 14px;
        font-size: .78rem; font-weight: 600; gap: 5px; border-radius: var(--r-full);
    }
    .tb-btn.ai-btn:hover { opacity: .9; transform: translateY(-1px); box-shadow: var(--s3); }
    .notif-dot {
        position: absolute; top: 5px; right: 5px;
        width: 7px; height: 7px; background: #ef4444;
        border-radius: 50%; border: 1.5px solid var(--surface);
    }
    .sb-toggle { display: none; }

    /* Notifications Dropdown */
    .notif-wrap { position: relative; }
    .notif-dropdown {
        position: absolute; top: calc(100% + 8px); right: 0;
        width: 300px; background: var(--surface);
        border: 1px solid var(--border); border-radius: var(--r-lg);
        box-shadow: var(--s5); z-index: 999; display: none;
        overflow: hidden;
    }
    .notif-dropdown.open { display: block; animation: dropIn .15s ease; }
    @keyframes dropIn { from { opacity: 0; transform: translateY(-6px); } to { opacity: 1; transform: translateY(0); } }
    .nd-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 12px 16px; border-bottom: 1px solid var(--border);
        font-size: .82rem; font-weight: 600; color: var(--text);
    }
    .nd-clear { font-size: .72rem; color: var(--brand); cursor: pointer; font-weight: 500; }
    .nd-item {
        display: flex; align-items: flex-start; gap: 10px;
        padding: 10px 16px; border-bottom: 1px solid var(--border);
        cursor: pointer; transition: background .12s;
    }
    .nd-item:last-child { border-bottom: none; }
    .nd-item:hover { background: var(--surface2); }
    .nd-icon {
        width: 32px; height: 32px; border-radius: var(--r);
        display: flex; align-items: center; justify-content: center;
        font-size: .85rem; flex-shrink: 0;
    }
    .nd-txt p { font-size: .78rem; color: var(--text); font-weight: 500; margin: 0 0 1px; }
    .nd-txt span { font-size: .7rem; color: var(--text-muted); }

    /* ─── AI PANEL ─── */
    .ai-panel-overlay {
        position: fixed; inset: 0;
        background: rgba(0,0,0,.2); backdrop-filter: blur(2px);
        z-index: 198; display: none;
    }
    .ai-panel-overlay.open { display: block; }

    .ai-panel {
        position: fixed; top: 0; right: -400px;
        width: 380px; height: 100vh;
        background: var(--surface); border-left: 1px solid var(--border);
        box-shadow: var(--s5); z-index: 199;
        display: flex; flex-direction: column;
        transition: right .3s cubic-bezier(.4,0,.2,1);
    }
    .ai-panel.open { right: 0; }

    .aip-head {
        padding: 16px 18px; border-bottom: 1px solid var(--border);
        display: flex; align-items: center; gap: 10px;
    }
    .aip-av {
        width: 36px; height: 36px; border-radius: var(--r-md);
        background: linear-gradient(135deg, var(--brand), var(--accent));
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 1rem; flex-shrink: 0;
    }
    .aip-info { flex: 1; }
    .aip-info strong { display: block; font-size: .85rem; font-weight: 700; color: var(--text); }
    .aip-info span { font-size: .7rem; color: var(--success); display: flex; align-items: center; gap: 4px; }
    .aip-info span::before { content: ''; width: 6px; height: 6px; background: var(--success); border-radius: 50%; display: inline-block; }

    .aip-body { flex: 1; overflow-y: auto; padding: 16px; display: flex; flex-direction: column; gap: 10px; }
    .aip-body::-webkit-scrollbar { width: 4px; }
    .aip-body::-webkit-scrollbar-thumb { background: var(--border); border-radius: 2px; }

    .ai-msg { display: flex; gap: 8px; align-items: flex-start; }
    .ai-msg.user { flex-direction: row-reverse; }
    .ai-msg-av {
        width: 28px; height: 28px; border-radius: var(--r);
        background: linear-gradient(135deg, var(--brand), var(--accent));
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: .78rem; flex-shrink: 0;
    }
    .ai-bubble {
        max-width: 82%; padding: 9px 13px;
        border-radius: var(--r-lg); font-size: .8rem; line-height: 1.55;
    }
    .ai-msg.bot .ai-bubble {
        background: var(--surface2); color: var(--text);
        border: 1px solid var(--border);
        border-radius: 2px var(--r-lg) var(--r-lg) var(--r-lg);
    }
    .ai-msg.user .ai-bubble {
        background: linear-gradient(135deg, var(--brand), var(--accent));
        color: #fff;
        border-radius: var(--r-lg) 2px var(--r-lg) var(--r-lg);
    }

    .ai-chips { display: flex; flex-wrap: wrap; gap: 6px; padding: 0 0 4px 36px; }
    .ai-chip {
        display: inline-flex; align-items: center; gap: 4px;
        background: var(--surface2); border: 1px solid var(--border);
        color: var(--text-muted); border-radius: var(--r-full);
        padding: 4px 11px; font-size: .72rem; font-weight: 500;
        cursor: pointer; transition: all .12s; font-family: inherit;
    }
    .ai-chip:hover { background: var(--brand-soft); border-color: var(--brand); color: var(--brand); }

    .typing-ind { display: flex; gap: 3px; padding: 10px 13px; }
    .typing-ind span {
        width: 6px; height: 6px; background: var(--text-light);
        border-radius: 50%; animation: typeDot 1.2s infinite;
    }
    .typing-ind span:nth-child(2) { animation-delay: .2s; }
    .typing-ind span:nth-child(3) { animation-delay: .4s; }
    @keyframes typeDot {
        0%,60%,100% { transform: translateY(0); opacity: .4; }
        30% { transform: translateY(-5px); opacity: 1; }
    }

    .aip-foot {
        padding: 12px 16px; border-top: 1px solid var(--border);
        display: flex; gap: 8px;
    }
    .ai-input {
        flex: 1; background: var(--surface2); border: 1px solid var(--border);
        border-radius: var(--r-full); padding: 8px 14px;
        font-size: .82rem; color: var(--text); font-family: inherit; outline: none;
        transition: border .15s;
    }
    .ai-input:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    .ai-send {
        width: 36px; height: 36px; border-radius: 50%;
        background: linear-gradient(135deg, var(--brand), var(--accent));
        border: none; color: #fff; display: flex; align-items: center;
        justify-content: center; cursor: pointer; font-size: .9rem;
        transition: all .15s; flex-shrink: 0;
    }
    .ai-send:hover { transform: scale(1.05); box-shadow: var(--s3); }

    /* ─── MAIN ─── */
    .main-wrap {
        margin-left: var(--sidebar-w);
        padding-top: var(--topbar-h);
        min-height: 100vh;
        transition: margin-left .25s;
    }
    .main-inner { padding: 24px; max-width: 1440px; }

    /* ─── ALERTS ─── */
    .alert {
        border: 1px solid; border-radius: var(--r-md);
        padding: 11px 14px; font-size: .82rem; font-weight: 500;
        display: flex; align-items: center; gap: 9px; margin-bottom: 20px;
    }
    .alert-success { background: var(--success-soft); border-color: #a7f3d0; color: #065f46; }
    .alert-danger  { background: var(--danger-soft);  border-color: #fca5a5; color: #991b1b; }
    .alert-info    { background: var(--info-soft);    border-color: #7dd3fc; color: #0c4a6e; }
    .alert-warning { background: var(--warning-soft); border-color: #fde68a; color: #92400e; }

    /* ─── PAGE HEADER ─── */
    .pg-head {
        display: flex; justify-content: space-between; align-items: flex-start;
        margin-bottom: 20px; gap: 12px; flex-wrap: wrap;
    }
    .pg-head h2, .pg-title {
        font-size: 1.25rem; font-weight: 800; color: var(--text);
        letter-spacing: -.3px; margin: 0 0 2px;
    }
    .pg-head p, .pg-sub { font-size: .78rem; color: var(--text-muted); margin: 0; }
    .pg-actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }

    /* ─── STAT CARDS ─── */
    .kpi {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: var(--r-lg); padding: 18px 20px;
        display: flex; align-items: center; gap: 14px;
        transition: box-shadow .15s, transform .15s;
        cursor: default;
    }
    .kpi:hover { box-shadow: var(--s4); transform: translateY(-2px); }
    .kpi-icon {
        width: 46px; height: 46px; border-radius: var(--r-md);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem; flex-shrink: 0;
    }
    .kpi-val { font-size: 1.75rem; font-weight: 800; letter-spacing: -.5px; line-height: 1; }
    .kpi-label { font-size: .75rem; color: var(--text-muted); font-weight: 500; margin-top: 3px; }
    .kpi-trend {
        font-size: .7rem; font-weight: 600; margin-top: 4px;
        display: flex; align-items: center; gap: 2px;
    }
    .kpi-trend.up   { color: var(--success); }
    .kpi-trend.info { color: var(--info); }
    .kpi-trend.warn { color: var(--warning); }

    /* ─── CARDS ─── */
    .card {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: var(--r-lg); overflow: hidden;
    }
    .card-hd {
        display: flex; align-items: center; gap: 8px;
        padding: 13px 18px; border-bottom: 1px solid var(--border);
        font-size: .82rem; font-weight: 700; color: var(--text);
    }
    .card-hd-ic {
        width: 26px; height: 26px; border-radius: var(--r-sm);
        display: flex; align-items: center; justify-content: center; font-size: .8rem;
    }
    .card-bd { padding: 18px; }

    /* ─── TABLE ─── */
    .tbl-wrap {
        background: var(--surface); border: 1px solid var(--border);
        border-radius: var(--r-lg); overflow: hidden;
    }
    .tbl-toolbar {
        display: flex; align-items: center; gap: 10px; padding: 14px 18px;
        border-bottom: 1px solid var(--border); flex-wrap: wrap;
    }
    .tbl-search {
        position: relative; flex: 1; min-width: 180px; max-width: 320px;
    }
    .tbl-search input {
        width: 100%; background: var(--surface2); border: 1px solid var(--border);
        border-radius: var(--r-full); padding: 7px 12px 7px 32px;
        font-size: .78rem; color: var(--text); font-family: inherit; outline: none;
        transition: all .15s;
    }
    .tbl-search input:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37,99,235,.1); background: var(--surface); }
    .tbl-search i { position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: var(--text-light); font-size: .8rem; }

    .tbl-filter {
        background: var(--surface2); border: 1px solid var(--border);
        border-radius: var(--r-full); padding: 6px 12px;
        font-size: .78rem; color: var(--text); font-family: inherit; outline: none;
        cursor: pointer; transition: border .15s;
    }
    .tbl-filter:focus { border-color: var(--brand); }

    .tbl-clear {
        background: var(--surface2); border: 1px solid var(--border);
        border-radius: var(--r-full); padding: 6px 12px;
        font-size: .78rem; color: var(--text-muted); font-family: inherit;
        cursor: pointer; display: flex; align-items: center; gap: 4px;
        transition: all .12s;
    }
    .tbl-clear:hover { background: var(--danger-soft); border-color: #fca5a5; color: var(--danger); }

    .tbl-count { font-size: .72rem; color: var(--text-muted); margin-left: auto; }

    .proTable { width: 100%; border-collapse: collapse; }
    .proTable thead { background: var(--surface2); }
    .proTable thead th {
        padding: 10px 14px; font-size: .7rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .6px;
        color: var(--text-muted); border-bottom: 1px solid var(--border);
        white-space: nowrap; cursor: pointer; user-select: none;
    }
    .proTable thead th:hover { color: var(--brand); }
    .proTable tbody tr { border-bottom: 1px solid var(--border); transition: background .1s; }
    .proTable tbody tr:last-child { border-bottom: none; }
    .proTable tbody tr:hover { background: var(--surface2); }
    .proTable tbody td { padding: 10px 14px; font-size: .82rem; color: var(--text); vertical-align: middle; }

    /* ─── AVATAR ─── */
    .avatar {
        width: 36px; height: 36px; border-radius: 50%;
        object-fit: cover; border: 2px solid var(--border);
        background: var(--surface2);
    }

    /* ─── BADGES ─── */
    .badge {
        display: inline-flex; align-items: center; gap: 4px;
        padding: 3px 9px; border-radius: var(--r-full);
        font-size: .7rem; font-weight: 600; white-space: nowrap;
        border: 1px solid;
    }
    .badge-blue   { background: var(--brand-soft);   color: #1e40af; border-color: #bfdbfe; }
    .badge-green  { background: var(--success-soft);  color: #065f46; border-color: #a7f3d0; }
    .badge-red    { background: var(--danger-soft);   color: #991b1b; border-color: #fca5a5; }
    .badge-yellow { background: var(--warning-soft);  color: #92400e; border-color: #fde68a; }
    .badge-purple { background: var(--accent-soft);   color: #5b21b6; border-color: #ddd6fe; }
    .badge-gray   { background: var(--gray-100);      color: var(--gray-600); border-color: var(--gray-200); }

    /* ─── BUTTONS ─── */
    .btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 14px; border-radius: var(--r-md);
        font-size: .78rem; font-weight: 600; cursor: pointer;
        border: 1px solid transparent; white-space: nowrap;
        font-family: inherit; transition: all .15s; outline: none;
        text-decoration: none;
    }
    .btn-primary { background: var(--brand); color: #fff; border-color: var(--brand); }
    .btn-primary:hover { background: var(--brand-dark); color: #fff; box-shadow: 0 0 0 3px rgba(37,99,235,.2); }
    .btn-success { background: var(--success); color: #fff; border-color: var(--success); }
    .btn-success:hover { background: #047857; color: #fff; box-shadow: 0 0 0 3px rgba(5,150,105,.2); }
    .btn-warning { background: var(--warning); color: #fff; border-color: var(--warning); }
    .btn-warning:hover { background: #b45309; color: #fff; box-shadow: 0 0 0 3px rgba(217,119,6,.2); }
    .btn-danger  { background: var(--danger);  color: #fff; border-color: var(--danger); }
    .btn-danger:hover  { background: #b91c1c; color: #fff; box-shadow: 0 0 0 3px rgba(220,38,38,.2); }
    .btn-ghost { background: transparent; color: var(--text-muted); border-color: var(--border); }
    .btn-ghost:hover { background: var(--surface2); color: var(--text); }
    .btn-outline-blue { background: var(--brand-soft); color: var(--brand); border-color: #bfdbfe; }
    .btn-outline-blue:hover { background: #dbeafe; }
    .btn-ai { background: linear-gradient(135deg, var(--brand), var(--accent)); color: #fff; border: none; }
    .btn-ai:hover { opacity: .92; box-shadow: var(--s3); color: #fff; }
    .btn-info { background: var(--info); color: #fff; border-color: var(--info); }
    .btn-info:hover { background: #0369a1; color: #fff; }

    .btn-sm { padding: 5px 10px; font-size: .72rem; border-radius: var(--r-sm); }
    .btn-lg { padding: 10px 20px; font-size: .88rem; }
    .btn-icon { width: 32px; height: 32px; padding: 0; justify-content: center; border-radius: var(--r); }

    /* ─── FORMS ─── */
    .form-control, .form-select {
        width: 100%; background: var(--surface);
        border: 1px solid var(--border); border-radius: var(--r-md);
        padding: 8px 12px; font-size: .82rem; color: var(--text);
        font-family: inherit; outline: none; transition: all .15s;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--brand); box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        background: var(--surface);
    }
    .form-control.is-invalid, .form-select.is-invalid { border-color: var(--danger); }
    .form-label {
        display: block; font-size: .75rem; font-weight: 600;
        color: var(--text-2); margin-bottom: 5px; letter-spacing: .1px;
    }
    .form-hint { font-size: .72rem; color: var(--text-muted); margin-top: 4px; }
    .invalid-feedback { font-size: .72rem; color: var(--danger); margin-top: 4px; }

    /* ─── DETAIL TABLE ─── */
    .dtbl { width: 100%; border-collapse: collapse; }
    .dtbl tr { border-bottom: 1px solid var(--border); }
    .dtbl tr:last-child { border-bottom: none; }
    .dtbl th {
        width: 32%; padding: 10px 14px; font-size: .72rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: .4px;
        color: var(--text-muted); background: var(--surface2);
    }
    .dtbl td { padding: 10px 14px; font-size: .82rem; color: var(--text); }

    /* ─── EMPTY STATE ─── */
    .empty {
        text-align: center; padding: 56px 20px; color: var(--text-muted);
    }
    .empty-icon {
        width: 72px; height: 72px; border-radius: 50%;
        background: var(--surface2); border: 2px dashed var(--border);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem; margin: 0 auto 16px;
    }
    .empty h5 { font-size: .95rem; font-weight: 700; color: var(--text); margin: 0 0 6px; }
    .empty p  { font-size: .8rem; margin: 0 0 20px; }

    /* ─── AI INSIGHT ─── */
    .ai-insight {
        display: flex; align-items: flex-start; gap: 12px;
        background: var(--surface); border: 1px solid var(--border);
        border-left: 3px solid var(--brand);
        border-radius: var(--r-lg); padding: 13px 16px; margin-bottom: 20px;
    }
    .ai-insight-ic {
        width: 32px; height: 32px; border-radius: var(--r-md);
        background: linear-gradient(135deg, var(--brand), var(--accent));
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: .9rem; flex-shrink: 0;
    }
    .ai-insight h6 { font-size: .78rem; font-weight: 700; color: var(--brand); margin: 0 0 2px; }
    .ai-insight p  { font-size: .78rem; color: var(--text-muted); margin: 0; line-height: 1.55; }

    /* ─── PROGRESS ─── */
    .prog-bar {
        background: var(--surface2); border-radius: var(--r-full);
        height: 6px; overflow: hidden; border: 1px solid var(--border);
    }
    .prog-fill { height: 100%; border-radius: var(--r-full); transition: width .6s ease; }

    /* ─── RESPONSIVE ─── */
    @media (max-width: 1024px) {
        .sidebar { transform: translateX(-100%); }
        .sidebar.open { transform: none; box-shadow: var(--s5); }
        .sb-overlay { display: block !important; }
        .topbar { left: 0 !important; }
        .main-wrap { margin-left: 0 !important; }
        .sb-toggle { display: flex !important; }
        .tb-search { max-width: 220px; }
    }
    @media (max-width: 640px) {
        .main-inner { padding: 16px; }
        .pg-head h2 { font-size: 1.1rem; }
        .tb-search { display: none; }
    }

    /* ─── SIDEBAR OVERLAY ─── */
    .sb-overlay {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,.35); z-index: 99; backdrop-filter: blur(2px);
    }

    /* ─── FADE IN ─── */
    @keyframes fadeUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    .fade-in { animation: fadeUp .3s ease both; }

    /* ─── AI PULSE ─── */
    @keyframes aipulse { 0%,100%{opacity:1} 50%{opacity:.4} }
    .aipulse { animation: aipulse 2s infinite; }

    /* ─── SCROLL ─── */
    ::-webkit-scrollbar { width: 5px; height: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: var(--gray-200); border-radius: 3px; }
    [data-theme="dark"] ::-webkit-scrollbar-thumb { background: var(--border); }

    /* breadcrumb */
    .breadcrumb { background: none; padding: 0; margin: 0; font-size: .75rem; }
    .breadcrumb-item { color: var(--text-muted); }
    .breadcrumb-item a { color: var(--brand); text-decoration: none; }
    .breadcrumb-item.active { color: var(--text-2); font-weight: 500; }
    </style>
</head>
<body>

{{-- OVERLAYS --}}
<div class="sb-overlay" id="sbOverlay" onclick="closeSb()"></div>
<div class="ai-panel-overlay" id="aiOverlay" onclick="closeAI()"></div>

{{-- ═══════ SIDEBAR ═══════ --}}
<aside class="sidebar" id="sidebar">
    <a class="sb-logo" href="{{ url('/') }}">
        <div class="sb-logo-icon">E</div>
        <div class="sb-logo-text">
            <b>EduPro AI</b>
            <small>Gestion Scolaire</small>
        </div>
    </a>

    <nav class="sb-nav">
        <span class="sb-label">Principal</span>

        <a href="{{ url('/') }}" class="sb-link {{ request()->is('/') ? 'active' : '' }}">
            <i class="bi bi-squares"></i>
            <span>Tableau de Bord</span>
        </a>

        <span class="sb-label" style="margin-top:4px;">Personnes</span>

        <a href="{{ url('/students') }}" class="sb-link {{ request()->is('students*') ? 'active' : '' }}">
            <i class="bi bi-mortarboard"></i>
            <span>Étudiants</span>
            <span class="sb-count">{{ \App\Models\Student::count() }}</span>
        </a>

        <a href="{{ url('/teachers') }}" class="sb-link {{ request()->is('teachers*') ? 'active' : '' }}">
            <i class="bi bi-person-chalkboard"></i>
            <span>Enseignants</span>
            <span class="sb-count">{{ \App\Models\Teacher::count() }}</span>
        </a>

        <a href="{{ url('/administrators') }}" class="sb-link {{ request()->is('administrators*') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i>
            <span>Administrateurs</span>
            <span class="sb-count">{{ \App\Models\Administrator::count() }}</span>
        </a>

        <span class="sb-label" style="margin-top:4px;">Ressources</span>

        <a href="{{ url('/library') }}" class="sb-link {{ request()->is('library*') ? 'active' : '' }}">
            <i class="bi bi-books"></i>
            <span>Bibliothèque</span>
            <span class="sb-count">{{ \App\Models\Book::count() }}</span>
        </a>

        <span class="sb-label" style="margin-top:4px;">Intelligence</span>

        <a href="#" class="sb-link sb-ai-link" onclick="openAI();return false;">
            <i class="bi bi-stars aipulse"></i>
            <span>Assistant EduAI</span>
            <span style="margin-left:auto;font-size:.62rem;font-weight:700;background:rgba(124,58,237,.12);color:#7c3aed;padding:1px 7px;border-radius:999px;border:1px solid rgba(124,58,237,.2);">IA</span>
        </a>
    </nav>

    <div class="sb-footer">
        <div class="sb-user">
            <div class="sb-user-av">
                {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
            </div>
            <div style="flex:1;min-width:0;">
                @auth
                <div class="sb-user-name" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
                <div class="sb-user-role">
                    @if(auth()->user()->role === 'teacher') Enseignant
                    @elseif(auth()->user()->role === 'admin') Administrateur
                    @else Directeur
                    @endif
                </div>
                @else
                <div class="sb-user-name">Invité</div>
                @endauth
            </div>
            @auth
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" title="Déconnexion" style="background:none;border:none;cursor:pointer;color:var(--text-light);padding:3px;border-radius:var(--r-sm);display:flex;align-items:center;transition:color .15s;" onmouseover="this.style.color='var(--danger)'" onmouseout="this.style.color='var(--text-light)'">
                    <i class="bi bi-box-arrow-right" style="font-size:.95rem;"></i>
                </button>
            </form>
            @endauth
        </div>
    </div>
</aside>

{{-- ═══════ AI PANEL ═══════ --}}
<div class="ai-panel" id="aiPanel">
    <div class="aip-head">
        <div class="aip-av"><i class="bi bi-stars"></i></div>
        <div class="aip-info">
            <strong>EduAI Assistant</strong>
            <span>En ligne — Intelligence Artificielle</span>
        </div>
        <button onclick="closeAI()" style="background:none;border:none;cursor:pointer;color:var(--text-muted);font-size:1rem;padding:4px;border-radius:var(--r-sm);">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="aip-body" id="aiMsgs">
        <div class="ai-msg bot">
            <div class="ai-msg-av"><i class="bi bi-stars"></i></div>
            <div class="ai-bubble">
                Bonjour ! Je suis votre assistant EduAI 👋<br>
                Je peux analyser vos données et générer des rapports intelligents.
            </div>
        </div>
        <div class="ai-chips">
            <button class="ai-chip" onclick="askAI('Résumé des statistiques')"><i class="bi bi-graph-up"></i> Statistiques</button>
            <button class="ai-chip" onclick="askAI('Analyse des étudiants')"><i class="bi bi-mortarboard"></i> Étudiants</button>
            <button class="ai-chip" onclick="askAI('État de la bibliothèque')"><i class="bi bi-books"></i> Bibliothèque</button>
            <button class="ai-chip" onclick="askAI('Conseils de gestion')"><i class="bi bi-lightbulb"></i> Conseils</button>
        </div>
    </div>

    <div class="aip-foot">
        <input type="text" class="ai-input" id="aiInput" placeholder="Posez votre question..." onkeydown="if(event.key==='Enter')sendAI()">
        <button class="ai-send" onclick="sendAI()"><i class="bi bi-send-fill"></i></button>
    </div>
</div>

{{-- ═══════ TOPBAR ═══════ --}}
<header class="topbar" id="topbar">
    <button class="tb-btn sb-toggle" onclick="toggleSb()" style="display:none;" aria-label="Menu">
        <i class="bi bi-list" style="font-size:1.1rem;"></i>
    </button>

    <div class="tb-search">
        <i class="bi bi-search"></i>
        <input type="text" id="gSearch" placeholder="Rechercher..." oninput="gSearch(this.value)">
    </div>

    <div class="tb-title">
        @yield('page-title','Tableau de Bord')
        <small>@yield('page-subtitle','EduPro AI — Système de Gestion Scolaire')</small>
    </div>

    <div class="tb-actions">
        <button class="tb-btn ai-btn" onclick="openAI()">
            <i class="bi bi-stars aipulse"></i> EduAI
        </button>

        <div class="notif-wrap">
            <button class="tb-btn" id="notifBtn" onclick="toggleNotif()">
                <i class="bi bi-bell"></i>
                <span class="notif-dot"></span>
            </button>
            <div class="notif-dropdown" id="notifDd">
                <div class="nd-head">
                    Notifications
                    <span class="nd-clear">Tout lire</span>
                </div>
                <div class="nd-item">
                    <div class="nd-icon" style="background:var(--brand-soft);color:var(--brand);"><i class="bi bi-person-plus-fill"></i></div>
                    <div class="nd-txt"><p>Nouvel étudiant inscrit</p><span>Il y a 2 min</span></div>
                </div>
                <div class="nd-item">
                    <div class="nd-icon" style="background:var(--success-soft);color:var(--success);"><i class="bi bi-books"></i></div>
                    <div class="nd-txt"><p>Catalogue bibliothèque mis à jour</p><span>Il y a 20 min</span></div>
                </div>
                <div class="nd-item">
                    <div class="nd-icon" style="background:var(--accent-soft);color:var(--accent);"><i class="bi bi-stars"></i></div>
                    <div class="nd-txt"><p>EduAI a généré un rapport</p><span>Il y a 1h</span></div>
                </div>
                <div class="nd-item">
                    <div class="nd-icon" style="background:var(--warning-soft);color:var(--warning);"><i class="bi bi-exclamation-triangle"></i></div>
                    <div class="nd-txt"><p>3 livres en rupture de stock</p><span>Aujourd'hui</span></div>
                </div>
            </div>
        </div>

        <button class="tb-btn" onclick="toggleDark()" id="darkBtn" title="Thème">
            <i class="bi bi-moon" id="darkIc"></i>
        </button>
    </div>
</header>

{{-- ═══════ MAIN ═══════ --}}
<div class="main-wrap" id="mainWrap">
    <div class="main-inner fade-in">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @yield('content')

    </div>

    <footer style="padding:14px 24px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
        <span style="font-size:.72rem;color:var(--text-muted);">© {{ date('Y') }} <strong>EduPro AI</strong> — Laravel 10</span>
        <span style="font-size:.72rem;color:var(--brand);display:flex;align-items:center;gap:5px;font-weight:600;">
            <i class="bi bi-stars aipulse"></i> Propulsé par EduAI
        </span>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* ── THEME ── */
const html = document.documentElement;
function applyTheme(dark) {
    html.setAttribute('data-theme', dark ? 'dark' : 'light');
    const ic = document.getElementById('darkIc');
    if (ic) ic.className = dark ? 'bi bi-sun' : 'bi bi-moon';
    localStorage.setItem('theme', dark ? 'dark' : 'light');
}
applyTheme(localStorage.getItem('theme') === 'dark');
function toggleDark() { applyTheme(html.dataset.theme !== 'dark'); }

/* ── SIDEBAR ── */
function toggleSb() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sbOverlay').style.display = document.getElementById('sidebar').classList.contains('open') ? 'block' : 'none';
}
function closeSb() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sbOverlay').style.display = 'none';
}

/* ── NOTIFICATIONS ── */
function toggleNotif() {
    document.getElementById('notifDd').classList.toggle('open');
}
document.addEventListener('click', e => {
    const btn = document.getElementById('notifBtn');
    const dd  = document.getElementById('notifDd');
    if (btn && !btn.contains(e.target) && dd && !dd.contains(e.target))
        dd.classList.remove('open');
});

/* ── AI PANEL ── */
function openAI() {
    document.getElementById('aiPanel').classList.add('open');
    document.getElementById('aiOverlay').classList.add('open');
    setTimeout(() => document.getElementById('aiInput')?.focus(), 350);
}
function closeAI() {
    document.getElementById('aiPanel').classList.remove('open');
    document.getElementById('aiOverlay').classList.remove('open');
}

/* ── AI CHAT ── */
const _stats = {
    s: {{ \App\Models\Student::count() }},
    t: {{ \App\Models\Teacher::count() }},
    a: {{ \App\Models\Administrator::count() }},
    b: {{ \App\Models\Book::count() }}
};

const _aiReply = {
    'Résumé des statistiques': () =>
        `📊 **Résumé EduPro AI :**\n\n• ${_stats.s} étudiants inscrits\n• ${_stats.t} enseignants actifs\n• ${_stats.a} administrateurs\n• ${_stats.b} livres en catalogue\n\nRatio enseignant/étudiant : **1/${Math.ceil(_stats.s/Math.max(_stats.t,1))}**`,
    'Analyse des étudiants': () =>
        `🎓 **Analyse étudiants :**\n\n${_stats.s} étudiants inscrits répartis sur 5 sections : Mathématiques, SVT, Physique, Informatique, Littéraire.\n\n💡 Conseil : Pensez à vérifier l'équilibre entre les sections.`,
    'État de la bibliothèque': () =>
        `📚 **Bibliothèque :**\n\n${_stats.b} livres en catalogue.\n\n💡 Vérifiez les livres avec stock = 0 pour les réapprovisionner rapidement.`,
    'Conseils de gestion': () =>
        `💡 **Recommandations IA :**\n\n1. Mettre à jour les dossiers régulièrement\n2. Vérifier le stock de la bibliothèque\n3. Maintenir un ratio enseignant/étudiant équilibré\n4. Générer des rapports mensuels`,
};

function _addMsg(text, isUser) {
    const c = document.getElementById('aiMsgs');
    const d = document.createElement('div');
    d.className = 'ai-msg ' + (isUser ? 'user' : 'bot');
    const fmt = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>').replace(/\n/g, '<br>');
    const ic = isUser ? '' : `<div class="ai-msg-av"><i class="bi bi-stars"></i></div>`;
    d.innerHTML = ic + `<div class="ai-bubble">${fmt}</div>`;
    c.appendChild(d); c.scrollTop = 9999;
}

function _typing() {
    const c = document.getElementById('aiMsgs');
    const d = document.createElement('div');
    d.className = 'ai-msg bot'; d.id = 'typingInd';
    d.innerHTML = `<div class="ai-msg-av"><i class="bi bi-stars"></i></div><div class="ai-bubble"><div class="typing-ind"><span></span><span></span><span></span></div></div>`;
    c.appendChild(d); c.scrollTop = 9999;
}
function _rmTyping() { document.getElementById('typingInd')?.remove(); }

function askAI(q) {
    _addMsg(q, true); _typing();
    setTimeout(() => {
        _rmTyping();
        const fn = _aiReply[q];
        _addMsg(fn ? fn() : `J'analyse votre question : **"${q}"** — tout va bien dans votre établissement ! 🎯`, false);
    }, 1200);
}

function sendAI() {
    const inp = document.getElementById('aiInput');
    const v = inp.value.trim(); if (!v) return; inp.value = '';
    _addMsg(v, true); _typing();
    setTimeout(() => {
        _rmTyping();
        const lv = v.toLowerCase();
        let r;
        if (lv.includes('étudiant')||lv.includes('eleve')) r = _aiReply['Analyse des étudiants']();
        else if (lv.includes('stat')||lv.includes('résumé')||lv.includes('nombre')) r = _aiReply['Résumé des statistiques']();
        else if (lv.includes('livre')||lv.includes('biblio')) r = _aiReply['État de la bibliothèque']();
        else if (lv.includes('conseil')||lv.includes('améliorer')) r = _aiReply['Conseils de gestion']();
        else r = `Je suis EduAI 🤖. Essayez : **Statistiques**, **Étudiants**, **Bibliothèque** ou **Conseils**.`;
        _addMsg(r, false);
    }, 1400);
}

/* ── GLOBAL SEARCH ── */
function gSearch(q) {
    if (!q) return;
    document.querySelectorAll('.proTable tbody tr').forEach(r => {
        r.style.display = r.textContent.toLowerCase().includes(q.toLowerCase()) ? '' : 'none';
    });
}

/* ── TABLE SEARCH ── */
const _ts = document.getElementById('tableSearch');
if (_ts) _ts.addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.proTable tbody tr').forEach(r => {
        r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
});

/* ── ALERTS AUTO DISMISS ── */
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(el => {
        try { bootstrap.Alert.getOrCreateInstance(el).close(); } catch(e) {}
    });
}, 5000);
</script>
</body>
</html>
