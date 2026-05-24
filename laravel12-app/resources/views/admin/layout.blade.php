<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Console') — SkillBantuin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    @stack('styles')
    <style>
    :root {
        --bg:          #FAF9F7;
        --bg-card:     #FFFFFF;
        --bg-muted:    #F5F3F0;
        --bg-sidebar:  #FAFAF8;
        --ink:         #1A1A1A;
        --ink-muted:   #6B6B6B;
        --ink-faint:   #9E9E9E;
        --border:      #EEEDEB;
        --border-dark: #D8D6D2;
        --accent:      #2D6A4F;
        --accent-light:#E8F5EE;
        --accent-warm: #D4A574;
        --warm-bg:     #FFF8F0;
        --red:         #D32F2F;
        --red-light:   #FDECEA;
        --amber:       #F9A825;
        --amber-light: #FFF8E1;
        --green:       #2E7D32;
        --green-light: #E8F5E9;
        --blue:        #1565C0;
        --blue-light:  #E3F2FD;
        --sidebar-w:   250px;
        --radius:      12px;
        --radius-sm:   8px;
        --shadow-sm:   0 1px 3px rgba(0,0,0,.04), 0 1px 2px rgba(0,0,0,.03);
        --shadow-md:   0 4px 16px rgba(0,0,0,.06);
        --ease:        cubic-bezier(.19,1,.22,1);
    }
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior:smooth; }
    body {
        font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
        background: var(--bg);
        color: var(--ink);
        -webkit-font-smoothing: antialiased;
        line-height: 1.5;
    }
    a { text-decoration:none; color:inherit; }
    button { cursor:pointer; font-family:inherit; }

    /* ── SIDEBAR ── */
    .adm-sidebar {
        position: fixed; left:0; top:0; bottom:0;
        width: var(--sidebar-w);
        background: var(--bg-sidebar);
        border-right: 1px solid var(--border);
        display: flex; flex-direction: column;
        z-index: 100;
        transition: transform .3s var(--ease);
    }
    .adm-sidebar-header {
        padding: 1.5rem 1.25rem;
        border-bottom: 1px solid var(--border);
    }
    .adm-logo {
        display: flex; align-items:center; gap:10px;
        text-decoration:none;
    }
    .adm-logo-icon {
        width:40px; height:40px;
        background: var(--ink);
        border-radius: 12px;
        display:flex; align-items:center; justify-content:center;
        overflow:hidden;
    }
    .adm-logo-icon svg { width:22px; height:22px; color:white; }
    .adm-logo-text {
        display:flex; flex-direction:column;
    }
    .adm-logo-title {
        font-family: 'Instrument Serif', serif;
        font-size: 1.25rem; font-weight:400;
        color: var(--ink); line-height:1.1;
    }
    .adm-logo-sub {
        font-size: .68rem; color: var(--ink-faint);
        font-weight: 500; letter-spacing:.03em;
    }

    .adm-nav { flex:1; padding:1rem 0; overflow-y:auto; }
    .adm-nav-item {
        display:flex; align-items:center; gap:10px;
        padding: .7rem 1.25rem;
        margin: 2px .75rem;
        border-radius: var(--radius-sm);
        font-size: .875rem; font-weight:500;
        color: var(--ink-muted);
        transition: all .15s ease;
    }
    .adm-nav-item svg {
        width:20px; height:20px; flex-shrink:0;
        opacity:.5; transition: opacity .15s;
    }
    .adm-nav-item:hover {
        background: var(--bg-muted);
        color: var(--ink);
    }
    .adm-nav-item:hover svg { opacity:.8; }
    .adm-nav-item.active {
        background: var(--bg-muted);
        color: var(--ink);
        font-weight: 600;
    }
    .adm-nav-item.active svg { opacity:1; }

    /* ── MAIN ── */
    .adm-main { margin-left: var(--sidebar-w); min-height:100vh; }
    .adm-topbar {
        position:sticky; top:0; z-index:50;
        background: rgba(250,249,247,.88);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--border);
        padding: .75rem 2rem;
        display:flex; align-items:center; gap:1rem;
    }
    .adm-search {
        flex:1; max-width:480px; position:relative;
    }
    .adm-search input {
        width:100%; height:40px;
        padding: 0 14px 0 40px;
        border-radius: 50px;
        border: 1px solid var(--border);
        background: var(--bg-card);
        font-family: inherit; font-size:.85rem;
        color: var(--ink); outline:none;
        transition: border-color .2s, box-shadow .2s;
    }
    .adm-search input::placeholder { color: var(--ink-faint); }
    .adm-search input:focus {
        border-color: var(--border-dark);
        box-shadow: 0 0 0 3px rgba(0,0,0,.04);
    }
    .adm-search svg {
        position:absolute; left:14px; top:50%;
        transform:translateY(-50%);
        width:16px; height:16px; color:var(--ink-faint);
    }
    .adm-topbar-actions {
        display:flex; align-items:center; gap:.5rem;
        margin-left:auto;
    }
    .adm-icon-btn {
        width:38px; height:38px;
        border-radius:50%;
        border: 1px solid var(--border);
        background: var(--bg-card);
        display:flex; align-items:center; justify-content:center;
        color: var(--ink-muted);
        transition: all .15s;
        position:relative;
    }
    .adm-icon-btn:hover {
        background: var(--bg-muted);
        border-color: var(--border-dark);
    }
    .adm-icon-btn svg { width:18px; height:18px; }
    .adm-icon-btn .notif-dot {
        position:absolute; top:6px; right:6px;
        width:8px; height:8px; border-radius:50%;
        background: var(--red);
        border:2px solid var(--bg-card);
    }
    .adm-avatar {
        width:38px; height:38px;
        border-radius:50%;
        background: var(--ink);
        display:flex; align-items:center; justify-content:center;
        color:white; font-size:.85rem; font-weight:700;
        cursor:pointer; overflow:hidden;
    }
    .adm-avatar img { width:100%; height:100%; object-fit:cover; }

    .adm-page { padding: 1.75rem 2rem; }

    /* ── PAGE HEADER ── */
    .adm-page-header { margin-bottom:1.75rem; }
    .adm-page-header h1 {
        font-size:1.5rem; font-weight:700; color:var(--ink);
        margin-bottom:.25rem;
    }
    .adm-page-header p {
        font-size:.875rem; color:var(--ink-muted);
    }

    /* ── STAT CARDS ── */
    .adm-stats {
        display:grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1rem; margin-bottom: 1.75rem;
    }
    .adm-stat-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 1.25rem 1.5rem;
        display:flex; align-items:flex-start;
        justify-content:space-between;
        transition: box-shadow .2s;
    }
    .adm-stat-card:hover { box-shadow: var(--shadow-md); }
    .adm-stat-label {
        font-size:.7rem; font-weight:700;
        text-transform:uppercase;
        letter-spacing:.06em;
        color: var(--ink-faint);
        margin-bottom:.35rem;
    }
    .adm-stat-value {
        font-size: 1.85rem; font-weight:800;
        color: var(--ink); line-height:1.1;
    }
    .adm-stat-delta {
        display:flex; align-items:center; gap:4px;
        font-size:.78rem; font-weight:600;
        margin-top:.5rem;
    }
    .adm-stat-delta.up { color: var(--green); }
    .adm-stat-delta.down { color: var(--red); }
    .adm-stat-delta span { color: var(--ink-faint); font-weight:400; }
    .adm-stat-icon {
        width:42px; height:42px;
        border-radius: var(--radius-sm);
        background: var(--bg-muted);
        display:flex; align-items:center; justify-content:center;
        flex-shrink:0;
    }
    .adm-stat-icon svg { width:20px; height:20px; color:var(--ink-muted); }

    /* ── CARDS / PANELS ── */
    .adm-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .adm-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border);
        display:flex; align-items:center;
        justify-content:space-between;
    }
    .adm-card-title {
        font-size: .95rem; font-weight:700;
        color: var(--ink);
    }
    .adm-card-action {
        font-size:.8rem; font-weight:600;
        color: var(--accent); cursor:pointer;
    }
    .adm-card-action:hover { text-decoration:underline; }
    .adm-card-body { padding:1.25rem 1.5rem; }

    /* ── TABLE ── */
    .adm-table { width:100%; border-collapse:collapse; }
    .adm-table th {
        text-align:left;
        font-size:.72rem; font-weight:700;
        text-transform:uppercase;
        letter-spacing:.04em;
        color: var(--ink-faint);
        padding:.75rem 1rem;
        border-bottom:1px solid var(--border);
    }
    .adm-table td {
        padding:.85rem 1rem;
        font-size:.875rem;
        border-bottom: 1px solid var(--border);
        vertical-align:middle;
    }
    .adm-table tr:last-child td { border-bottom:none; }
    .adm-table tr:hover td { background: var(--bg-muted); }
    .adm-table-title { font-weight:600; color:var(--ink); }
    .adm-table-sub { font-size:.78rem; color:var(--ink-faint); margin-top:2px; }

    /* ── BADGES ── */
    .badge {
        display:inline-flex; align-items:center; gap:4px;
        padding: 3px 10px; border-radius:20px;
        font-size:.72rem; font-weight:700;
        white-space:nowrap;
    }
    .badge-green { background:#E8F5E9; color:#2E7D32; }
    .badge-amber { background:#FFF8E1; color:#F57F17; }
    .badge-red   { background:#FDECEA; color:#C62828; }
    .badge-blue  { background:#E3F2FD; color:#1565C0; }
    .badge-gray  { background:#F5F5F5; color:#616161; }

    /* ── ACTIVITY TIMELINE ── */
    .adm-timeline { position:relative; }
    .adm-timeline-item {
        display:flex; gap:14px; padding-bottom:1.75rem;
        position:relative;
    }
    .adm-timeline-item:last-child { padding-bottom:0; }
    .adm-timeline-item::before {
        content:'';
        position:absolute;
        left:19px; top:42px; bottom:0;
        width:2px;
        background: var(--border);
    }
    .adm-timeline-item:last-child::before { display:none; }
    .adm-timeline-icon {
        width:40px; height:40px;
        border-radius:50%;
        background: var(--accent);
        display:flex; align-items:center; justify-content:center;
        flex-shrink:0; z-index:1;
    }
    .adm-timeline-icon svg { width:18px; height:18px; color:white; }
    .adm-timeline-icon.warn { background: var(--ink-muted); }
    .adm-timeline-icon.success { background: var(--accent); }
    .adm-timeline-icon.info { background: var(--accent-warm); }
    .adm-timeline-content {
        background: var(--bg-muted);
        border-radius: var(--radius-sm);
        padding: .85rem 1rem;
        flex:1;
    }
    .adm-timeline-head {
        display:flex; align-items:center;
        justify-content:space-between;
        margin-bottom:.35rem;
    }
    .adm-timeline-title {
        font-size:.85rem; font-weight:700; color:var(--ink);
    }
    .adm-timeline-time {
        font-size:.72rem; color:var(--ink-faint);
    }
    .adm-timeline-body {
        font-size:.8rem; color:var(--ink-muted); line-height:1.5;
    }

    /* ── PROGRESS BAR ── */
    .adm-progress {
        display:flex; align-items:center; gap:8px;
    }
    .adm-progress-dot {
        width:8px; height:8px; border-radius:50%;
        flex-shrink:0;
    }
    .adm-progress-text {
        font-size:.85rem; font-weight:600;
        color: var(--ink);
    }

    /* ── GRID ── */
    .adm-grid-2 {
        display:grid;
        grid-template-columns: 1.5fr 1fr;
        gap:1rem;
    }

    /* ── PAGINATION ── */
    .adm-pagination {
        display:flex; align-items:center;
        justify-content:space-between;
        padding:1rem 1.5rem;
        border-top:1px solid var(--border);
        font-size:.8rem; color:var(--ink-muted);
    }
    .adm-pagination-btns {
        display:flex; gap:.25rem;
    }
    .adm-pagination-btns button {
        width:32px; height:32px;
        border-radius: var(--radius-sm);
        border:1px solid var(--border);
        background: var(--bg-card);
        font-size:.8rem; font-weight:600;
        color: var(--ink-muted);
        transition: all .15s;
    }
    .adm-pagination-btns button:hover { background:var(--bg-muted); }
    .adm-pagination-btns button.active {
        background:var(--ink); color:white;
        border-color:var(--ink);
    }

    /* ── MODAL ── */
    .adm-modal-overlay {
        position:fixed; inset:0;
        background:rgba(0,0,0,.35);
        backdrop-filter:blur(4px);
        z-index:500;
        display:flex; align-items:center; justify-content:center;
        padding:1rem;
        opacity:0; pointer-events:none;
        transition: opacity .2s;
    }
    .adm-modal-overlay.open { opacity:1; pointer-events:all; }
    .adm-modal {
        background:white; border-radius:16px;
        width:100%; max-width:520px;
        box-shadow: 0 24px 60px rgba(0,0,0,.15);
        transform:scale(.96);
        transition: transform .25s var(--ease);
    }
    .adm-modal-overlay.open .adm-modal { transform:scale(1); }
    .adm-modal-header {
        padding:1.5rem; border-bottom:1px solid var(--border);
        display:flex; align-items:center; justify-content:space-between;
    }
    .adm-modal-title { font-weight:700; font-size:1.05rem; }
    .adm-modal-close {
        width:32px; height:32px; border:none;
        background:var(--bg-muted); border-radius:8px;
        display:flex; align-items:center; justify-content:center;
        font-size:1.1rem; color:var(--ink-muted);
        transition: background .15s;
    }
    .adm-modal-close:hover { background:var(--border); }
    .adm-modal-body { padding:1.5rem; }
    .adm-modal-footer {
        padding:1rem 1.5rem; border-top:1px solid var(--border);
        display:flex; justify-content:flex-end; gap:.5rem;
    }

    /* ── FORM ── */
    .adm-form-group { margin-bottom:1rem; }
    .adm-form-label {
        display:block;
        font-size:.78rem; font-weight:600;
        color:var(--ink-muted);
        margin-bottom:6px;
    }
    .adm-form-control {
        width:100%; height:42px;
        padding: 0 12px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border);
        background: var(--bg);
        font-family:inherit; font-size:.875rem;
        color: var(--ink); outline:none;
        transition: border-color .2s, box-shadow .2s;
    }
    .adm-form-control:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(45,106,79,.1);
    }
    select.adm-form-control { appearance:auto; }

    /* ── BUTTONS ── */
    .adm-btn {
        display:inline-flex; align-items:center; gap:6px;
        padding:.55rem 1.1rem;
        border-radius: 50px;
        border:none; font-family:inherit;
        font-size:.82rem; font-weight:600;
        transition: all .15s;
    }
    .adm-btn-primary {
        background:var(--ink); color:white;
    }
    .adm-btn-primary:hover {
        transform:translateY(-1px);
        box-shadow: 0 6px 20px rgba(0,0,0,.15);
    }
    .adm-btn-outline {
        background:transparent; color:var(--ink);
        border:1.5px solid var(--border-dark);
    }
    .adm-btn-outline:hover { background:var(--bg-muted); }
    .adm-btn-danger {
        background:var(--red); color:white;
    }
    .adm-btn-sm { padding:.35rem .75rem; font-size:.78rem; }

    /* ── TOAST ── */
    #admToast {
        position:fixed; bottom:1.5rem; right:1.5rem;
        z-index:9999; display:flex;
        flex-direction:column; gap:.5rem;
    }
    .adm-toast {
        padding:.875rem 1.25rem;
        border-radius:var(--radius-sm);
        font-size:.85rem; font-weight:500;
        box-shadow: var(--shadow-md);
        animation: admSlideUp .3s var(--ease);
    }
    .adm-toast-ok { background:var(--accent); color:white; }
    .adm-toast-err { background:var(--red); color:white; }
    @keyframes admSlideUp {
        from { transform:translateY(20px); opacity:0; }
        to { transform:translateY(0); opacity:1; }
    }

    /* ── LOADING ── */
    .adm-spinner {
        display:inline-block; width:20px; height:20px;
        border:2px solid var(--border);
        border-top-color:var(--ink);
        border-radius:50%;
        animation: admSpin .7s linear infinite;
    }
    @keyframes admSpin { to { transform:rotate(360deg); } }
    .adm-loader {
        display:flex; align-items:center; justify-content:center;
        min-height:200px;
    }

    /* ── SKELETON ── */
    .adm-skel {
        background: linear-gradient(90deg, var(--bg-muted) 25%, var(--border) 50%, var(--bg-muted) 75%);
        background-size: 200% 100%;
        animation: admShimmer 1.5s ease-in-out infinite;
        border-radius: var(--radius-sm);
    }
    @keyframes admShimmer {
        0% { background-position:200% 0; }
        100% { background-position:-200% 0; }
    }

    /* ── RESPONSIVE ── */
    .adm-mobile-toggle {
        display:none; position:fixed; bottom:1.5rem; left:1.5rem;
        z-index:200; width:44px; height:44px;
        border-radius:12px; background:var(--ink);
        color:white; border:none;
        align-items:center; justify-content:center;
        box-shadow: 0 4px 16px rgba(0,0,0,.2);
    }
    @media(max-width:900px) {
        .adm-sidebar { transform:translateX(-100%); }
        .adm-sidebar.open { transform:translateX(0); }
        .adm-main { margin-left:0; }
        .adm-mobile-toggle { display:flex; }
        .adm-page { padding:1rem; }
        .adm-grid-2 { grid-template-columns:1fr; }
        .adm-stats { grid-template-columns: 1fr 1fr; }
        .adm-topbar { padding:.75rem 1rem; }
    }
    @media(max-width:600px) {
        .adm-stats { grid-template-columns:1fr; }
    }
    </style>
</head>
<body>

<button class="adm-mobile-toggle" onclick="document.getElementById('admSidebar').classList.toggle('open')">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
</button>

{{-- ── SIDEBAR ── --}}
<div class="adm-sidebar" id="admSidebar">
    <div class="adm-sidebar-header">
        <a href="{{ route('admin.dashboard') }}" class="adm-logo">
            <div class="adm-logo-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 12l2 2 4-4"/></svg>
            </div>
            <div class="adm-logo-text">
                <span class="adm-logo-title">SkillBantuin</span>
                <span class="adm-logo-sub">Admin Console</span>
            </div>
        </a>
    </div>

    <nav class="adm-nav" id="admNav">
        <a href="{{ route('admin.dashboard') }}" class="adm-nav-item" data-page="dashboard">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></svg>
            Dashboard
        </a>
        <a href="{{ route('admin.users') }}" class="adm-nav-item" data-page="users">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Users
        </a>
        <a href="{{ route('admin.jobs') }}" class="adm-nav-item" data-page="jobs">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
            Jobs
        </a>
        <a href="{{ route('admin.projects') }}" class="adm-nav-item" data-page="projects">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
            Projects
        </a>
        <a href="{{ route('admin.settings') }}" class="adm-nav-item" data-page="settings">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            Settings
        </a>
    </nav>
</div>

{{-- ── MAIN ── --}}
<div class="adm-main">
    <div class="adm-topbar">
        <div class="adm-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" placeholder="Search users, jobs, projects..." id="admSearch">
        </div>
        <div class="adm-topbar-actions">
            <button class="adm-icon-btn" title="Notifications" id="admBtnNotif">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="notif-dot" id="admNotifDot" style="display:none"></span>
            </button>
            <button class="adm-icon-btn" title="Help">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </button>
            <div class="adm-avatar" id="admAvatar" title="Admin">A</div>
        </div>
    </div>

    <div class="adm-page">
        @yield('content')
    </div>
</div>

<div id="admToast"></div>

@stack('modals')

<script>
const ADM = {
    token: localStorage.getItem('sb_token'),
    user:  JSON.parse(localStorage.getItem('sb_user') || 'null'),

    api(method, path, body) {
        return fetch('/api' + path, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...(this.token ? { 'Authorization': 'Bearer ' + this.token } : {}),
            },
            ...(body ? { body: JSON.stringify(body) } : {}),
        }).then(async r => {
            const j = await r.json();
            if (!r.ok) throw Object.assign(new Error(j.message || 'Error'), { data: j, status: r.status });
            return j;
        });
    },

    toast(msg, type = 'ok') {
        const el = document.createElement('div');
        el.className = 'adm-toast adm-toast-' + type;
        el.textContent = msg;
        document.getElementById('admToast').appendChild(el);
        setTimeout(() => el.remove(), 3500);
    },

    fmt(n) {
        if (n >= 1000000) return (n/1000000).toFixed(1) + 'M';
        if (n >= 1000) return (n/1000).toFixed(n >= 10000 ? 0 : 1) + 'k';
        return n.toLocaleString('id-ID');
    },

    timeAgo(d) {
        const diff = Math.floor((Date.now() - new Date(d).getTime()) / 1000);
        if (diff < 60) return 'baru saja';
        if (diff < 3600) return Math.floor(diff/60) + 'm ago';
        if (diff < 86400) return Math.floor(diff/3600) + 'h ago';
        return Math.floor(diff/86400) + 'd ago';
    }
};

// Guard — redirect if not logged in or not admin
if (!ADM.token) {
    window.location.href = '/login';
} else if (ADM.user && !ADM.user.is_admin) {
    window.location.href = '/dashboard';
}

// Verify admin status via API
ADM.api('GET', '/user').then(d => {
    ADM.user = d.user;
    localStorage.setItem('sb_user', JSON.stringify(d.user));
    if (!d.user.is_admin) {
        window.location.href = '/dashboard';
        return;
    }
    const av = document.getElementById('admAvatar');
    if (d.user.avatar) {
        av.innerHTML = `<img src="${d.user.avatar}" alt="${d.user.name}">`;
    } else {
        av.textContent = (d.user.name || 'A')[0].toUpperCase();
    }
}).catch(() => {
    localStorage.removeItem('sb_token');
    localStorage.removeItem('sb_user');
    window.location.href = '/login';
});

// Active nav
(function() {
    const path = window.location.pathname;
    document.querySelectorAll('.adm-nav-item').forEach(a => {
        const pg = a.dataset.page;
        if (!pg) return;
        const isActive = (pg === 'dashboard' && path === '/admin')
            || (pg === 'dashboard' && path === '/admin/')
            || (pg !== 'dashboard' && path.includes('/admin/' + pg));
        a.classList.toggle('active', isActive);
    });
})();
</script>

@stack('scripts')
</body>
</html>
