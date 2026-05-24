<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SkillBantuin — Platform karir digital terkurasi untuk talenta Indonesia.">
    <title>SkillBantuin — Platform Karir Digital Indonesia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <style>
    /* ══════════════════════════════════════════════
       DESIGN TOKENS
    ══════════════════════════════════════════════ */
    :root {
        --green-deep:   #1a5c3a;
        --green-mid:    #2d7a52;
        --green-bright: #3da668;
        --green-light:  #e8f5ee;
        --green-pale:   #f0faf4;
        --charcoal:     #1c1f1e;
        --slate:        #4a5550;
        --mist:         #8fa89e;
        --white:        #ffffff;
        --off-white:    #f7faf8;
        --border:       #d6e8de;
        --ease-expo:    cubic-bezier(0.19, 1, 0.22, 1);
    }
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--white);
        color: var(--charcoal);
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
    }

    /* ══════════════════════════════════════════════
       CURSOR
    ══════════════════════════════════════════════ */
    .cursor {
        width: 10px; height: 10px;
        background: var(--green-deep);
        border-radius: 50%; position: fixed;
        pointer-events: none; z-index: 9999;
        transform: translate(-50%, -50%);
        transition: width .3s var(--ease-expo), height .3s var(--ease-expo);
        mix-blend-mode: multiply;
    }
    .cursor-ring {
        width: 34px; height: 34px;
        border: 1.5px solid var(--green-deep);
        border-radius: 50%; position: fixed;
        pointer-events: none; z-index: 9998;
        transform: translate(-50%, -50%);
        opacity: 0.45;
        transition: width .35s var(--ease-expo), height .35s var(--ease-expo), opacity .3s;
    }
    @media (hover: none) { .cursor, .cursor-ring { display: none; } }

    /* ══════════════════════════════════════════════
       NAVBAR
    ══════════════════════════════════════════════ */
    .navbar {
        position: fixed; top: 0; width: 100%; z-index: 200;
        padding: 0 5%; height: 70px;
        display: flex; align-items: center; justify-content: space-between;
        transition: background .4s, box-shadow .4s;
    }
    .navbar.scrolled {
        background: rgba(255,255,255,.96);
        backdrop-filter: blur(18px);
        box-shadow: 0 1px 0 var(--border), 0 4px 28px rgba(0,0,0,.06);
    }
    .nav-logo {
        display: flex; align-items: center; gap: 10px;
        font-family: 'Instrument Serif', serif;
        font-size: 1.5rem; color: var(--green-deep);
        text-decoration: none;
    }
    .nav-logo-icon {
        width: 38px; height: 38px; background: var(--green-deep);
        border-radius: 11px; display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 700;
        transition: transform .35s var(--ease-expo), box-shadow .35s;
    }
    .nav-logo:hover .nav-logo-icon {
        transform: rotate(-8deg) scale(1.1);
        box-shadow: 0 8px 20px rgba(26,92,58,.3);
    }
    .nav-links { display: flex; gap: 2rem; list-style: none; }
    .nav-links a {
        text-decoration: none; color: var(--slate);
        font-size: .9rem; font-weight: 500;
        position: relative; padding-bottom: 3px;
        transition: color .2s;
    }
    .nav-links a::after {
        content: ''; position: absolute;
        bottom: 0; left: 0; width: 0; height: 1.5px;
        background: var(--green-deep);
        transition: width .3s var(--ease-expo);
    }
    .nav-links a:hover { color: var(--green-deep); }
    .nav-links a:hover::after { width: 100%; }
    .nav-cta {
        background: var(--green-deep); color: white;
        border: none; padding: 10px 24px; border-radius: 50px;
        font-size: .875rem; font-weight: 600; cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        position: relative; overflow: hidden;
        transition: transform .2s, box-shadow .2s;
        text-decoration: none; display: inline-flex; align-items: center;
    }
    .nav-cta::after {
        content: ''; position: absolute; inset: 0;
        background: rgba(255,255,255,.15);
        transform: translateX(-100%);
        transition: transform .4s var(--ease-expo);
    }
    .nav-cta:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(26,92,58,.3); }
    .nav-cta:hover::after { transform: translateX(100%); }

    /* ══════════════════════════════════════════════
       SHARED SECTION STYLES
    ══════════════════════════════════════════════ */
    section { padding: 7rem 5%; }
    .section-inner { max-width: 1200px; margin: 0 auto; }
    .section-tag {
        font-family: 'Space Mono', monospace;
        font-size: .72rem; color: var(--green-bright);
        letter-spacing: .14em; text-transform: uppercase;
        margin-bottom: 1rem; display: block;
    }
    .section-title {
        font-family: 'Instrument Serif', serif;
        font-size: clamp(2rem, 3.5vw, 2.8rem);
        line-height: 1.15; color: var(--charcoal); margin-bottom: 1rem;
    }
    .section-sub { font-size: 1rem; color: var(--slate); line-height: 1.75; max-width: 520px; }

    /* ══════════════════════════════════════════════
       HERO
    ══════════════════════════════════════════════ */
    .hero {
        min-height: 100vh; background: var(--green-pale);
        display: flex; align-items: center;
        padding: 100px 5% 60px;
        position: relative; overflow: hidden;
    }
    .hero-orb {
        position: absolute; border-radius: 50%;
        pointer-events: none; filter: blur(80px);
    }
    .hero-orb--1 {
        width: 600px; height: 600px; top: -200px; right: -150px;
        background: radial-gradient(circle, rgba(61,166,104,.2), transparent 70%);
        animation: orbDrift1 12s ease-in-out infinite;
    }
    .hero-orb--2 {
        width: 400px; height: 400px; bottom: -100px; left: -80px;
        background: radial-gradient(circle, rgba(26,92,58,.12), transparent 70%);
        animation: orbDrift2 10s ease-in-out infinite 2s;
    }
    .hero-orb--3 {
        width: 300px; height: 300px; top: 40%; left: 35%;
        background: radial-gradient(circle, rgba(61,166,104,.08), transparent 70%);
        animation: orbDrift1 14s ease-in-out infinite 4s;
    }
    @keyframes orbDrift1 {
        0%,100% { transform: translate(0,0) scale(1); }
        33%      { transform: translate(30px,-20px) scale(1.05); }
        66%      { transform: translate(-20px,30px) scale(0.97); }
    }
    @keyframes orbDrift2 {
        0%,100% { transform: translate(0,0) scale(1); }
        50%      { transform: translate(-30px,-30px) scale(1.08); }
    }
    .hero-grain {
        position: absolute; inset: 0; pointer-events: none; opacity: .03;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23n)'/%3E%3C/svg%3E");
    }
    .hero-inner {
        max-width: 1200px; margin: 0 auto; width: 100%;
        display: grid; grid-template-columns: 1fr 1fr;
        gap: 4rem; align-items: center; position: relative; z-index: 1;
    }
    .hero-badge {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--green-light); color: var(--green-deep);
        padding: 6px 16px; border-radius: 50px;
        font-size: .8rem; font-weight: 600;
        letter-spacing: .07em; text-transform: uppercase;
        margin-bottom: 1.5rem;
        border: 1px solid rgba(61,166,104,.25);
        opacity: 0;
    }
    .hero-badge__dot {
        width: 7px; height: 7px;
        background: var(--green-bright); border-radius: 50%;
        animation: dotPulse 2s infinite;
    }
    @keyframes dotPulse {
        0%,100% { opacity:1; transform:scale(1); }
        50%      { opacity:.5; transform:scale(1.4); }
    }
    .hero-title {
        font-family: 'Instrument Serif', serif;
        font-size: clamp(2.8rem, 5vw, 4.4rem);
        line-height: 1.08; color: var(--charcoal);
        margin-bottom: 1.5rem; opacity: 0;
    }
    .hero-title em { font-style: italic; color: var(--green-deep); }
    .hero-desc {
        font-size: 1.05rem; color: var(--slate);
        line-height: 1.75; max-width: 460px;
        margin-bottom: 2.5rem; opacity: 0;
    }
    .hero-actions {
        display: flex; gap: 1rem; flex-wrap: wrap;
        margin-bottom: 2.5rem; opacity: 0;
    }
    .btn-primary {
        background: var(--green-deep); color: white;
        padding: 14px 28px; border-radius: 50px;
        font-size: .95rem; font-weight: 600;
        text-decoration: none; display: inline-flex; align-items: center; gap: 8px;
        position: relative; overflow: hidden;
        transition: transform .25s var(--ease-expo), box-shadow .25s;
    }
    .btn-primary::before {
        content: ''; position: absolute; inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,.15), transparent);
        transform: translateX(-100%);
        transition: transform .5s var(--ease-expo);
    }
    .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(26,92,58,.28); }
    .btn-primary:hover::before { transform: translateX(100%); }
    .btn-secondary {
        background: transparent; color: var(--green-deep);
        padding: 14px 28px; border-radius: 50px;
        font-size: .95rem; font-weight: 600;
        text-decoration: none; border: 2px solid var(--green-deep);
        transition: background .2s, transform .2s;
    }
    .btn-secondary:hover { background: var(--green-light); transform: translateY(-2px); }
    .hero-social-proof { display: flex; align-items: center; gap: 14px; opacity: 0; }
    .proof-avatars { display: flex; }
    .proof-avatar {
        width: 34px; height: 34px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: .75rem; font-weight: 700;
        border: 2px solid white; margin-left: -8px;
    }
    .proof-avatar:first-child { margin-left: 0; }
    .proof-avatar--more { background: var(--border); color: var(--slate); font-size: .65rem; }
    .proof-text { font-size: .875rem; color: var(--slate); }
    .proof-text strong { color: var(--charcoal); }

    /* Phone mockups */
    .hero-visual { position: relative; height: 580px; display: flex; justify-content: center; align-items: center; }
    .phone {
        position: absolute; background: white; border-radius: 36px;
        overflow: hidden;
        box-shadow: 0 32px 80px rgba(0,0,0,.18), 0 4px 16px rgba(0,0,0,.08);
        border: 1px solid var(--border);
    }
    .phone__notch {
        width: 80px; height: 24px; background: white;
        border-radius: 0 0 16px 16px;
        margin: 0 auto; position: relative; z-index: 2;
        box-shadow: 0 2px 8px rgba(0,0,0,.08);
    }
    .phone--main { width: 250px; z-index: 3; transform: rotate(-3deg); animation: phoneFloat1 5s ease-in-out infinite; }
    .phone--back { width: 205px; z-index: 2; right: -20px; top: 40px; opacity: .82; animation: phoneFloat2 5s ease-in-out infinite 1s; }
    @keyframes phoneFloat1 { 0%,100% { transform:rotate(-3deg) translateY(0); } 50% { transform:rotate(-3deg) translateY(-14px); } }
    @keyframes phoneFloat2 { 0%,100% { transform:rotate(5deg) translateY(0); } 50% { transform:rotate(5deg) translateY(-10px); } }
    .phone__screen { background: var(--green-pale); padding: 14px; min-height: 400px; }
    .phone__screen--dark { background: #1a2e25; }
    .phone__topbar { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
    .phone__logo { font-family: 'Instrument Serif', serif; color: var(--green-deep); font-size: 1.1rem; }
    .phone__searchbar { background: white; border-radius: 20px; padding: 8px 12px; font-size: .65rem; color: var(--mist); margin-bottom: 12px; }
    .phone__label { font-size: .5rem; color: var(--green-bright); font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .phone__title { font-family: 'Instrument Serif', serif; font-size: .95rem; font-weight: 700; color: var(--charcoal); margin-bottom: 10px; }
    .phone__job-card { background: white; border-radius: 12px; padding: 10px; margin-bottom: 8px; display: flex; align-items: flex-start; gap: 8px; }
    .phone__job-logo { width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0; }
    .phone__job-title { font-size: .63rem; font-weight: 700; color: var(--charcoal); }
    .phone__job-company { font-size: .58rem; color: var(--slate); }
    .phone__job-loc { font-size: .53rem; color: var(--mist); }
    .phone__job-time { font-size: .53rem; color: var(--mist); margin-left: auto; flex-shrink: 0; white-space: nowrap; }
    .profile-avatar-ring { width: 52px; height: 52px; border-radius: 50%; background: linear-gradient(135deg, var(--green-bright), var(--green-deep)); display: flex; align-items: center; justify-content: center; margin: 10px auto 8px; padding: 2px; }
    .profile-avatar { width: 100%; height: 100%; border-radius: 50%; background: #1a2e25; display: flex; align-items: center; justify-content: center; color: var(--green-bright); font-weight: 700; font-size: .85rem; }
    .profile-name { font-size: .8rem; font-weight: 700; color: white; text-align: center; margin-bottom: 2px; }
    .profile-role { font-size: .62rem; color: rgba(255,255,255,.55); text-align: center; margin-bottom: 12px; }
    .profile-skills-box { background: rgba(255,255,255,.08); border-radius: 10px; padding: 8px; margin-bottom: 10px; }
    .profile-skills-label { font-size: .6rem; color: rgba(255,255,255,.6); margin-bottom: 6px; font-weight: 600; }
    .profile-skills-tags { display: flex; gap: 4px; flex-wrap: wrap; }
    .profile-skills-tags span { background: rgba(61,166,104,.25); color: var(--green-bright); border-radius: 20px; padding: 2px 8px; font-size: .55rem; font-weight: 600; }
    .profile-match { padding: 0 2px; }
    .match-bar-label { font-size: .58rem; color: rgba(255,255,255,.5); margin-bottom: 4px; display: flex; justify-content: space-between; }
    .match-bar-label::after { content: '94%'; color: var(--green-bright); font-weight: 700; }
    .match-bar { height: 4px; background: rgba(255,255,255,.1); border-radius: 4px; overflow: hidden; }
    .match-bar-fill { height: 100%; background: linear-gradient(90deg, var(--green-bright), var(--green-mid)); border-radius: 4px; width: 0; animation: barFill 2s 1.5s var(--ease-expo) forwards; }
    @keyframes barFill { to { width: 94%; } }
    .hero-notif { position: absolute; z-index: 10; background: white; border-radius: 14px; padding: 10px 14px; display: flex; align-items: center; gap: 10px; box-shadow: 0 12px 36px rgba(0,0,0,.14), 0 2px 8px rgba(0,0,0,.06); border: 1px solid var(--border); min-width: 200px; }
    .hero-notif--1 { bottom: 80px; left: -20px; animation: notifFloat 4s ease-in-out infinite .5s; }
    .hero-notif--2 { top: 40px; right: -10px; animation: notifFloat 4s ease-in-out infinite 2s; }
    @keyframes notifFloat { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-8px); } }
    .notif-icon { font-size: 1.3rem; }
    .notif-title { font-size: .78rem; font-weight: 700; color: var(--charcoal); }
    .notif-sub { font-size: .68rem; color: var(--mist); }

    /* ══════════════════════════════════════════════
       STATS
    ══════════════════════════════════════════════ */
    .stats-strip {
        background: var(--green-deep); padding: 3.5rem 5%;
        display: grid; grid-template-columns: repeat(4,1fr);
        gap: 2rem; position: relative; overflow: hidden;
    }
    .stats-strip::before { content: ''; position: absolute; inset: 0; background: linear-gradient(135deg, rgba(255,255,255,.03), transparent); pointer-events: none; }
    .stat-item { text-align: center; }
    .stat-number { font-family: 'Instrument Serif', serif; font-size: clamp(2.2rem,4vw,3rem); display: block; color: var(--green-bright); line-height: 1; }
    .stat-label { font-size: .85rem; color: rgba(255,255,255,.6); margin-top: 6px; }

    /* ══════════════════════════════════════════════
       CARA KERJA
    ══════════════════════════════════════════════ */
    .section-cara-kerja { background: var(--off-white); }
    .section-header { margin-bottom: 3.5rem; }
    .steps-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 1.75rem; position: relative; }
    .step-card { background: white; border-radius: 22px; padding: 2.25rem; border: 1px solid var(--border); position: relative; overflow: hidden; transition: transform .35s var(--ease-expo), box-shadow .35s, border-color .3s; cursor: default; }
    .step-card__glow { position: absolute; inset: 0; border-radius: 22px; background: linear-gradient(135deg, var(--green-light), transparent); opacity: 0; transition: opacity .4s; pointer-events: none; }
    .step-card:hover { transform: translateY(-8px); box-shadow: 0 24px 60px rgba(0,0,0,.1); border-color: var(--green-bright); }
    .step-card:hover .step-card__glow { opacity: 1; }
    .step-num { font-family: 'Space Mono', monospace; font-size: .72rem; color: var(--green-bright); font-weight: 700; letter-spacing: .1em; margin-bottom: 1rem; }
    .step-icon { width: 54px; height: 54px; border-radius: 16px; background: var(--green-light); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1.25rem; transition: transform .3s var(--ease-expo); }
    .step-card:hover .step-icon { transform: scale(1.1) rotate(-5deg); }
    .step-card h3 { font-family: 'Instrument Serif', serif; font-size: 1.35rem; color: var(--charcoal); margin-bottom: .75rem; }
    .step-card p { font-size: .9rem; color: var(--slate); line-height: 1.65; }
    .step-line { position: absolute; bottom: 0; left: 0; height: 3px; width: 0; background: linear-gradient(90deg, var(--green-bright), var(--green-mid)); transition: width .5s var(--ease-expo); }
    .step-card:hover .step-line { width: 100%; }
    .step-connector { position: absolute; top: 2.25rem; right: -22px; color: var(--green-bright); font-size: 1.1rem; font-weight: 700; z-index: 2; }

    /* ══════════════════════════════════════════════
       FITUR
    ══════════════════════════════════════════════ */
    .features-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 5rem; align-items: center; }
    .features-list { display: flex; flex-direction: column; gap: 1rem; margin-top: 2rem; }
    .feature-item { display: flex; gap: 1rem; align-items: flex-start; padding: 1.25rem; border-radius: 18px; border: 1px solid var(--border); transition: all .3s var(--ease-expo); cursor: pointer; }
    .feature-item.active, .feature-item:hover { background: var(--green-light); border-color: var(--green-bright); box-shadow: 0 4px 20px rgba(61,166,104,.12); }
    .feature-icon { width: 46px; height: 46px; border-radius: 13px; background: var(--green-deep); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; transition: transform .3s var(--ease-expo); }
    .feature-item:hover .feature-icon, .feature-item.active .feature-icon { transform: scale(1.1) rotate(-5deg); }
    .feature-item h4 { font-size: 1rem; font-weight: 600; color: var(--charcoal); margin-bottom: 4px; }
    .feature-item p { font-size: .875rem; color: var(--slate); line-height: 1.6; }
    .features-visual { background: var(--green-pale); border-radius: 26px; padding: 2.5rem; position: relative; overflow: hidden; min-height: 420px; display: flex; align-items: center; justify-content: center; }
    .feat-card-demo { background: white; border-radius: 18px; padding: 1.75rem; width: 100%; max-width: 320px; box-shadow: 0 12px 40px rgba(0,0,0,.12); position: relative; z-index: 1; }
    .feat-card-tag { display: inline-flex; align-items: center; gap: 6px; background: var(--green-light); color: var(--green-deep); padding: 4px 12px; border-radius: 50px; font-size: .75rem; font-weight: 600; margin-bottom: 1.25rem; }
    .feat-job-row { display: flex; align-items: center; gap: 12px; padding: 12px; border-radius: 12px; border: 1px solid var(--border); margin-bottom: 10px; transition: all .25s; }
    .feat-job-row:hover { background: var(--green-pale); transform: translateX(3px); }
    .feat-logo { width: 36px; height: 36px; border-radius: 9px; flex-shrink: 0; }
    .feat-title { font-size: .85rem; font-weight: 600; color: var(--charcoal); }
    .feat-company { font-size: .75rem; color: var(--mist); }
    .feat-badge { margin-left: auto; font-size: .65rem; font-weight: 700; padding: 3px 9px; border-radius: 20px; flex-shrink: 0; }
    .feat-badge--baru { background: #e8f5ee; color: var(--green-deep); }
    .feat-badge--hot { background: #fff3e0; color: #e65100; }
    .feat-badge--match { background: #e3f2fd; color: #1565c0; }
    .feat-footer { margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; font-size: .75rem; color: var(--mist); }
    .feat-link { color: var(--green-deep); font-weight: 600; cursor: pointer; transition: transform .2s; }
    .feat-link:hover { transform: translateX(3px); }
    .feat-dots { position: absolute; bottom: 1.5rem; right: 1.5rem; display: grid; grid-template-columns: repeat(3,1fr); gap: 6px; opacity: .3; }
    .feat-dot { width: 5px; height: 5px; background: var(--green-deep); border-radius: 50%; }

    /* ══════════════════════════════════════════════
       LAYANAN
    ══════════════════════════════════════════════ */
    .section-dark { background: var(--charcoal); }
    .services-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 1.5rem; }
    .service-card { border: 1px solid rgba(255,255,255,.09); border-radius: 22px; padding: 2rem; transition: all .35s var(--ease-expo); position: relative; overflow: hidden; cursor: default; }
    .service-card__border { position: absolute; inset: 0; border-radius: 22px; background: linear-gradient(135deg, rgba(61,166,104,.18), transparent 60%); opacity: 0; transition: opacity .4s; }
    .service-card:hover { border-color: var(--green-bright); transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,.3); }
    .service-card:hover .service-card__border { opacity: 1; }
    .service-icon { font-size: 2rem; margin-bottom: 1.25rem; display: block; position: relative; }
    .service-card h3 { font-family: 'Instrument Serif', serif; font-size: 1.3rem; color: white; margin-bottom: .75rem; position: relative; }
    .service-card p { font-size: .875rem; color: rgba(255,255,255,.48); line-height: 1.65; position: relative; }
    .service-tag { display: inline-block; margin-top: 1.25rem; font-size: .7rem; padding: 4px 11px; border-radius: 20px; font-weight: 600; position: relative; }
    .service-tag--individu { background: rgba(61,166,104,.18); color: var(--green-bright); }
    .service-tag--perusahaan { background: rgba(255,255,255,.08); color: rgba(255,255,255,.6); }

    /* ══════════════════════════════════════════════
       TESTIMONI
    ══════════════════════════════════════════════ */
    .section-pale { background: var(--green-pale); }
    .testi-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 1.5rem; }
    .testi-card { background: white; border-radius: 22px; padding: 2rem; border: 1px solid var(--border); transition: transform .35s var(--ease-expo), box-shadow .35s; position: relative; overflow: hidden; }
    .testi-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background: linear-gradient(90deg, var(--green-bright), var(--green-mid)); transform: scaleX(0); transform-origin: left; transition: transform .4s var(--ease-expo); }
    .testi-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,.1); }
    .testi-card:hover::before { transform: scaleX(1); }
    .testi-quote-mark { font-family: 'Instrument Serif', serif; font-size: 4rem; color: var(--green-light); line-height: .8; margin-bottom: .75rem; }
    .testi-text { font-size: .9rem; color: var(--slate); line-height: 1.72; margin-bottom: 1.5rem; font-style: italic; }
    .testi-author { display: flex; align-items: center; gap: 12px; }
    .testi-avatar { width: 42px; height: 42px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: .9rem; flex-shrink: 0; }
    .testi-stars { color: #f5a623; font-size: .75rem; margin-bottom: 2px; letter-spacing: 1px; }
    .testi-name { font-weight: 600; font-size: .875rem; color: var(--charcoal); }
    .testi-role { font-size: .75rem; color: var(--mist); }

    /* ══════════════════════════════════════════════
       TIM
    ══════════════════════════════════════════════ */
    .team-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 1.5rem; }
    .team-card { text-align: center; padding: 2rem 1.5rem; border-radius: 22px; border: 1px solid var(--border); background: white; transition: transform .35s var(--ease-expo), box-shadow .35s, border-color .3s; }
    .team-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,.09); border-color: var(--green-bright); }
    .team-avatar-wrap { width: 76px; height: 76px; border-radius: 50%; background: linear-gradient(135deg, var(--green-bright), var(--green-deep)); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; padding: 3px; transition: transform .35s var(--ease-expo); }
    .team-card:hover .team-avatar-wrap { transform: scale(1.08) rotate(-4deg); }
    .team-avatar { width: 100%; height: 100%; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 1rem; }
    .team-name { font-weight: 700; font-size: 1rem; color: var(--charcoal); margin-bottom: 4px; }
    .team-role { font-size: .8rem; color: var(--green-deep); font-weight: 500; margin-bottom: 8px; }
    .team-bio { font-size: .8rem; color: var(--mist); line-height: 1.5; }

    /* ══════════════════════════════════════════════
       CTA
    ══════════════════════════════════════════════ */
    .cta-section { background: var(--green-deep); padding: 7rem 5%; text-align: center; position: relative; overflow: hidden; }
    .cta-orb { position: absolute; border-radius: 50%; pointer-events: none; filter: blur(80px); }
    .cta-orb--1 { width:600px;height:600px; top:-200px;right:-200px; background:rgba(255,255,255,.05); animation: orbDrift1 12s ease-in-out infinite; }
    .cta-orb--2 { width:400px;height:400px; bottom:-150px;left:-100px; background:rgba(61,166,104,.15); animation: orbDrift2 10s ease-in-out infinite 3s; }
    .cta-inner { position: relative; z-index: 1; }
    .cta-badge { display: inline-block; background: rgba(255,255,255,.12); color: rgba(255,255,255,.8); padding: 6px 18px; border-radius: 50px; font-size: .8rem; font-weight: 600; letter-spacing: .05em; border: 1px solid rgba(255,255,255,.15); margin-bottom: 2rem; }
    .cta-title { font-family: 'Instrument Serif', serif; font-size: clamp(2rem,4vw,3.2rem); color: white; margin-bottom: 1.25rem; }
    .cta-title em { font-style: italic; color: var(--green-bright); }
    .cta-sub { font-size: 1rem; color: rgba(255,255,255,.6); margin-bottom: 2.5rem; max-width: 500px; margin-left: auto; margin-right: auto; }
    .cta-actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
    .btn-white { background: white; color: var(--green-deep); padding: 14px 30px; border-radius: 50px; font-size: .95rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; transition: transform .25s var(--ease-expo), box-shadow .25s; }
    .btn-white:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,.2); }
    .btn-outline-white { background: transparent; color: white; padding: 14px 30px; border-radius: 50px; font-size: .95rem; font-weight: 600; text-decoration: none; border: 2px solid rgba(255,255,255,.4); transition: all .25s; }
    .btn-outline-white:hover { border-color: white; background: rgba(255,255,255,.1); transform: translateY(-2px); }

    /* ══════════════════════════════════════════════
       FOOTER
    ══════════════════════════════════════════════ */
    footer { background: var(--charcoal); padding: 5rem 5% 2.5rem; }
    .footer-inner { max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem; }
    .footer-logo { font-family: 'Instrument Serif', serif; font-size: 1.4rem; color: white; display: flex; align-items: center; gap: 10px; text-decoration: none; margin-bottom: 1rem; }
    .footer-logo-icon { width: 34px; height: 34px; background: var(--green-deep); border-radius: 9px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; }
    .footer-brand p { font-size: .85rem; color: rgba(255,255,255,.4); line-height: 1.75; }
    .footer-col h4 { color: white; font-size: .85rem; font-weight: 600; margin-bottom: 1.25rem; }
    .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: .7rem; }
    .footer-col a { text-decoration: none; color: rgba(255,255,255,.38); font-size: .85rem; display: inline-block; transition: color .2s, transform .2s; }
    .footer-col a:hover { color: var(--green-bright); transform: translateX(4px); }
    .footer-divider { max-width: 1200px; margin: 3rem auto 0; padding-top: 1.75rem; border-top: 1px solid rgba(255,255,255,.07); display: flex; justify-content: space-between; align-items: center; font-size: .78rem; color: rgba(255,255,255,.28); }

    /* ══════════════════════════════════════════════
       RESPONSIVE
    ══════════════════════════════════════════════ */
    @media (max-width: 768px) {
        .hero-inner { grid-template-columns: 1fr; text-align: center; }
        .hero-visual { display: none; }
        .hero-desc { margin: 0 auto 2.5rem; }
        .hero-actions { justify-content: center; }
        .hero-social-proof { justify-content: center; }
        .nav-links { display: none; }
        .steps-grid { grid-template-columns: 1fr; }
        .step-connector { display: none; }
        .features-layout { grid-template-columns: 1fr; }
        .services-grid { grid-template-columns: 1fr; }
        .testi-grid { grid-template-columns: 1fr; }
        .team-grid { grid-template-columns: repeat(2,1fr); }
        .stats-strip { grid-template-columns: repeat(2,1fr); }
        .footer-inner { grid-template-columns: 1fr 1fr; }
        .footer-divider { flex-direction: column; gap: .75rem; text-align: center; }
    }
    </style>
</head>
<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>

{{-- ══ NAVBAR ══ --}}
<nav class="navbar" id="navbar">
    <a href="{{ url('/') }}" class="nav-logo">
        <div class="nav-logo-icon">S</div>
        SkillBantuin
    </a>
    <ul class="nav-links">
        <li><a href="#cara-kerja">Cara Kerja</a></li>
        <li><a href="#fitur">Fitur</a></li>
        <li><a href="#layanan">Layanan</a></li>
        <li><a href="#tim">Tim</a></li>
        <li><a href="#testimoni">Testimoni</a></li>
    </ul>
    <div style="display:flex;align-items:center;gap:.75rem;">
        <div id="navGuest" style="display:flex;align-items:center;gap:.75rem;">
            <a href="{{ route('login') }}" style="font-size:.875rem;font-weight:600;color:var(--green-deep);text-decoration:none;padding:8px 16px;border-radius:50px;border:1.5px solid var(--green-bright);transition:all .2s;" onmouseover="this.style.background='var(--green-light)'" onmouseout="this.style.background='transparent'">Masuk</a>
            <a href="{{ route('register') }}" class="nav-cta">Mulai Gratis</a>
        </div>
        <div id="navUser" style="display:none;align-items:center;gap:.75rem;">
            <a href="{{ route('dashboard') }}" class="nav-cta" style="display:inline-flex;align-items:center;gap:6px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
        </div>
    </div>
</nav>

{{-- ══ HERO ══ --}}
<section class="hero" id="hero">
    <div class="hero-orb hero-orb--1"></div>
    <div class="hero-orb hero-orb--2"></div>
    <div class="hero-orb hero-orb--3"></div>
    <div class="hero-grain"></div>
    <div class="hero-inner">
        <div class="hero-content">
            <div class="hero-badge" id="heroBadge">
                <span class="hero-badge__dot"></span>
                Platform Karir #1 Indonesia
            </div>
            <h1 class="hero-title" id="heroTitle">
                Bantu <em>Skill</em>mu<br>Terbang Lebih Jauh
            </h1>
            <p class="hero-desc" id="heroDesc">
                SkillBantuin menghubungkan talenta digital Indonesia dengan peluang karir terbaik —
                dikurasi oleh para ahli, bukan algoritma sembarangan.
            </p>
            <div class="hero-actions" id="heroActions">
                <a href="#fitur" class="btn-primary"><span>🚀</span> Cari Peluang Sekarang</a>
                <a href="#cara-kerja" class="btn-secondary">Pelajari Lebih Lanjut</a>
            </div>
            <div class="hero-social-proof" id="heroProof">
                <div class="proof-avatars">
                    <div class="proof-avatar" style="background:#1a5c3a">R</div>
                    <div class="proof-avatar" style="background:#2d7a52">S</div>
                    <div class="proof-avatar" style="background:#3da668">A</div>
                    <div class="proof-avatar proof-avatar--more">+</div>
                </div>
                <div class="proof-text"><strong>50.000+</strong> talenta sudah bergabung</div>
            </div>
        </div>
        <div class="hero-visual" id="heroVisual">
            <div class="phone phone--main">
                <div class="phone__notch"></div>
                <div class="phone__screen">
                    <div class="phone__topbar">
                        <span class="phone__logo">SkillBantuin</span>
                        <span>🔍</span>
                    </div>
                    <div class="phone__searchbar">🔍 Cari lowongan terkurasi...</div>
                    <div class="phone__label">CURATION FEED</div>
                    <div class="phone__title">Pilihan Hari Ini</div>
                    <div class="phone__job-card phone-card-animate">
                        <div class="phone__job-logo" style="background:#1a5c3a"></div>
                        <div class="phone__job-info"><div class="phone__job-title">Senior UX Designer</div><div class="phone__job-company">Tokopedia</div><div class="phone__job-loc">📍 Jakarta (Remote)</div></div>
                        <div class="phone__job-time">2j</div>
                    </div>
                    <div class="phone__job-card phone-card-animate">
                        <div class="phone__job-logo" style="background:#2d7a52"></div>
                        <div class="phone__job-info"><div class="phone__job-title">Product Designer</div><div class="phone__job-company">Gojek</div><div class="phone__job-loc">📍 Jakarta</div></div>
                        <div class="phone__job-time">5j</div>
                    </div>
                    <div class="phone__job-card phone-card-animate">
                        <div class="phone__job-logo" style="background:#3da668"></div>
                        <div class="phone__job-info"><div class="phone__job-title">Brand Strategist</div><div class="phone__job-company">Traveloka</div><div class="phone__job-loc">📍 Bali (Hybrid)</div></div>
                        <div class="phone__job-time">1h</div>
                    </div>
                </div>
            </div>
            <div class="phone phone--back">
                <div class="phone__notch"></div>
                <div class="phone__screen phone__screen--dark">
                    <div class="profile-avatar-ring"><div class="profile-avatar">AS</div></div>
                    <div class="profile-name">Alex Santoso</div>
                    <div class="profile-role">Senior UX Designer</div>
                    <div class="profile-skills-box">
                        <div class="profile-skills-label">⚡ Skills</div>
                        <div class="profile-skills-tags"><span>Figma</span><span>React</span><span>UI/UX</span></div>
                    </div>
                    <div class="profile-match">
                        <div class="match-bar-label">Profile Match</div>
                        <div class="match-bar"><div class="match-bar-fill"></div></div>
                    </div>
                </div>
            </div>
            <div class="hero-notif hero-notif--1" id="notif1">
                <span class="notif-icon">✅</span>
                <div><div class="notif-title">Lamaran Diterima!</div><div class="notif-sub">Tokopedia · UX Designer</div></div>
            </div>
            <div class="hero-notif hero-notif--2" id="notif2">
                <span class="notif-icon">💬</span>
                <div><div class="notif-title">Pesan dari Rekruter</div><div class="notif-sub">Sarah J. — 2 mnt lalu</div></div>
            </div>
        </div>
    </div>
</section>

{{-- ══ STATS ══ --}}
<div class="stats-strip">
    <div class="stat-item gsap-stat"><span class="stat-number">50K+</span><div class="stat-label">Talenta Terdaftar</div></div>
    <div class="stat-item gsap-stat"><span class="stat-number">2.800+</span><div class="stat-label">Perusahaan Partner</div></div>
    <div class="stat-item gsap-stat"><span class="stat-number">92%</span><div class="stat-label">Tingkat Penempatan</div></div>
    <div class="stat-item gsap-stat"><span class="stat-number">4.8★</span><div class="stat-label">Rating Pengguna</div></div>
</div>

{{-- ══ CARA KERJA ══ --}}
<section id="cara-kerja" class="section-cara-kerja">
    <div class="section-inner">
        <div class="gsap-fade-up section-header">
            <span class="section-tag">// Cara Kerja</span>
            <h2 class="section-title">Tiga Langkah<br>Menuju Karir Impian</h2>
            <p class="section-sub">Platform kami menyederhanakan proses pencarian kerja menjadi pengalaman yang terasa personal dan menyenangkan.</p>
        </div>
        <div class="steps-grid">
            <div class="step-card gsap-step" style="position:relative;">
                <div class="step-card__glow"></div>
                <div class="step-num">01 — SETUP</div>
                <div class="step-icon">🧬</div>
                <h3>Buat Profil Lengkap</h3>
                <p>Unggah CV, tambahkan portofolio, dan ceritakan keahlianmu. Profil yang kuat = peluang yang lebih besar masuk radar rekruter.</p>
                <div class="step-line"></div>
                <div class="step-connector">→</div>
            </div>
            <div class="step-card gsap-step" style="position:relative;">
                <div class="step-card__glow"></div>
                <div class="step-num">02 — EXPLORE</div>
                <div class="step-icon">🎯</div>
                <h3>Terima Kurasi Harian</h3>
                <p>Setiap hari, tim kurator kami memilihkan lowongan terbaik yang sesuai dengan skill dan tujuan karirmu — tidak ada noise, hanya sinyal.</p>
                <div class="step-line"></div>
                <div class="step-connector">→</div>
            </div>
            <div class="step-card gsap-step" style="position:relative;">
                <div class="step-card__glow"></div>
                <div class="step-num">03 — CONNECT</div>
                <div class="step-icon">💬</div>
                <h3>Chat Langsung & Apply</h3>
                <p>Tidak perlu email formal. Chat langsung dengan rekruter, tanyakan detail peran, dan apply dengan satu ketukan.</p>
                <div class="step-line"></div>
            </div>
        </div>
    </div>
</section>

{{-- ══ FITUR ══ --}}
<section id="fitur">
    <div class="section-inner">
        <div class="features-layout">
            <div class="features-left">
                <span class="section-tag gsap-fade-up">// Platform Features</span>
                <h2 class="section-title gsap-fade-up">Didesain untuk<br>Talenta Digital</h2>
                <div class="features-list">
                    <div class="feature-item gsap-feat active">
                        <div class="feature-icon">🗂️</div>
                        <div><h4>Curation Feed</h4><p>Lowongan dikurasi manual oleh tim ahli HR kami — relevan, terpercaya, dan diperbarui setiap hari.</p></div>
                    </div>
                    <div class="feature-item gsap-feat">
                        <div class="feature-icon">💼</div>
                        <div><h4>Job Detail Mendalam</h4><p>Lihat salary range, benefit, culture fit, dan foto kantor sebelum apply. Keputusan lebih cerdas.</p></div>
                    </div>
                    <div class="feature-item gsap-feat">
                        <div class="feature-icon">💬</div>
                        <div><h4>Direct Message Rekruter</h4><p>Fitur messaging terenkripsi untuk komunikasi langsung — termasuk Job Alerts otomatis yang cerdas.</p></div>
                    </div>
                    <div class="feature-item gsap-feat">
                        <div class="feature-icon">👤</div>
                        <div><h4>Profil Portofolio Dinamis</h4><p>Upload case study, jurnal karir, dan skill badges yang membuat profilmu tampil beda dari kandidat lain.</p></div>
                    </div>
                </div>
            </div>
            <div class="features-visual gsap-fade-left">
                <div class="feat-card-demo">
                    <div class="feat-card-tag">⚡ Kurasi Hari Ini</div>
                    <div class="feat-job-row"><div class="feat-logo" style="background:#1a5c3a"></div><div><div class="feat-title">Lead UX Designer</div><div class="feat-company">Shopee · Remote</div></div><div class="feat-badge feat-badge--baru">BARU</div></div>
                    <div class="feat-job-row"><div class="feat-logo" style="background:#2d7a52"></div><div><div class="feat-title">Product Strategist</div><div class="feat-company">OVO · Jakarta</div></div><div class="feat-badge feat-badge--hot">HOT</div></div>
                    <div class="feat-job-row"><div class="feat-logo" style="background:#3da668"></div><div><div class="feat-title">Brand Designer</div><div class="feat-company">Grab · Hybrid</div></div><div class="feat-badge feat-badge--match">MATCH</div></div>
                    <div class="feat-footer"><span>12 lowongan baru hari ini</span><span class="feat-link">Lihat Semua →</span></div>
                </div>
                <div class="feat-dots">
                    <div class="feat-dot"></div><div class="feat-dot"></div><div class="feat-dot"></div>
                    <div class="feat-dot"></div><div class="feat-dot"></div><div class="feat-dot"></div>
                    <div class="feat-dot"></div><div class="feat-dot"></div><div class="feat-dot"></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ LAYANAN ══ --}}
<section id="layanan" class="section-dark">
    <div class="section-inner">
        <div class="gsap-fade-up" style="margin-bottom:3.5rem">
            <span class="section-tag">// Layanan Kami</span>
            <h2 class="section-title" style="color:white">Solusi Lengkap<br>untuk Semua Pihak</h2>
            <p class="section-sub" style="color:rgba(255,255,255,.5)">Dari pencari kerja hingga perusahaan Fortune 500 — SkillBantuin punya solusi yang tepat.</p>
        </div>
        <div class="services-grid">
            <div class="service-card gsap-service"><div class="service-card__border"></div><span class="service-icon">🎓</span><h3>Career Coaching</h3><p>Sesi 1-on-1 dengan career coach berpengalaman untuk memetakan jalur karir yang sesuai potensimu.</p><span class="service-tag service-tag--individu">Untuk Individu</span></div>
            <div class="service-card gsap-service"><div class="service-card__border"></div><span class="service-icon">📋</span><h3>CV & Portfolio Review</h3><p>Tim kurator kami mereview dan mengoptimasi CV serta portofoliomu agar menonjol di hadapan rekruter.</p><span class="service-tag service-tag--individu">Untuk Individu</span></div>
            <div class="service-card gsap-service"><div class="service-card__border"></div><span class="service-icon">🏢</span><h3>Talent Sourcing</h3><p>Jangkau 50.000+ talenta digital terseleksi. Kami bantu menemukan kandidat yang tepat dan cepat.</p><span class="service-tag service-tag--perusahaan">Untuk Perusahaan</span></div>
            <div class="service-card gsap-service"><div class="service-card__border"></div><span class="service-icon">🔔</span><h3>Job Alert Premium</h3><p>Notifikasi real-time untuk lowongan sesuai profilmu — termasuk posisi eksklusif yang tidak dipost lain.</p><span class="service-tag service-tag--individu">Untuk Individu</span></div>
            <div class="service-card gsap-service"><div class="service-card__border"></div><span class="service-icon">🤝</span><h3>Employer Branding</h3><p>Bangun citra perusahaanmu di mata talenta terbaik Indonesia melalui konten dan profil perusahaan.</p><span class="service-tag service-tag--perusahaan">Untuk Perusahaan</span></div>
            <div class="service-card gsap-service"><div class="service-card__border"></div><span class="service-icon">📊</span><h3>Salary Benchmark</h3><p>Akses data salary komprehensif berdasarkan industri, role, dan level untuk keputusan yang data-driven.</p><span class="service-tag service-tag--perusahaan">Untuk Perusahaan</span></div>
        </div>
    </div>
</section>

{{-- ══ TESTIMONI ══ --}}
<section id="testimoni" class="section-pale">
    <div class="section-inner">
        <div class="gsap-fade-up" style="text-align:center;margin-bottom:3.5rem">
            <span class="section-tag">// Kata Mereka</span>
            <h2 class="section-title">50.000+ Talenta<br>Percaya SkillBantuin</h2>
        </div>
        <div class="testi-grid">
            <div class="testi-card gsap-testi"><div class="testi-quote-mark">"</div><p class="testi-text">Dalam 2 minggu setelah daftar SkillBantuin, saya dapat 3 interview dari perusahaan impian. Kurasi-nya beneran relevan, bukan cuma spam lowongan.</p><div class="testi-author"><div class="testi-avatar" style="background:#1a5c3a">R</div><div><div class="testi-stars">★★★★★</div><div class="testi-name">Rizky Aditya</div><div class="testi-role">UX Designer · Tokopedia</div></div></div></div>
            <div class="testi-card gsap-testi"><div class="testi-quote-mark">"</div><p class="testi-text">Fitur direct message ke rekruter itu game changer banget. Akhirnya bisa nanya soal work culture sebelum apply — nggak buang waktu lagi!</p><div class="testi-author"><div class="testi-avatar" style="background:#2d7a52">S</div><div><div class="testi-stars">★★★★★</div><div class="testi-name">Siti Nurhaliza</div><div class="testi-role">Product Manager · Gojek</div></div></div></div>
            <div class="testi-card gsap-testi"><div class="testi-quote-mark">"</div><p class="testi-text">Sebagai recruiter, kualitas kandidat dari SkillBantuin jauh di atas platform lain. CV mereka terstruktur, skills relevan, dan attitude profesional.</p><div class="testi-author"><div class="testi-avatar" style="background:#3da668">B</div><div><div class="testi-stars">★★★★★</div><div class="testi-name">Budi Santoso</div><div class="testi-role">HR Lead · Traveloka</div></div></div></div>
        </div>
    </div>
</section>

{{-- ══ TIM ══ --}}
<section id="tim">
    <div class="section-inner">
        <div class="gsap-fade-up" style="text-align:center;margin-bottom:3.5rem">
            <span class="section-tag">// Tim Kami</span>
            <h2 class="section-title">Dibangun oleh<br>Orang-orang Berpengalaman</h2>
            <p class="section-sub" style="margin:0 auto;text-align:center">Tim SkillBantuin terdiri dari profesional HR, teknolog, dan desainer yang peduli pada masa depan karir Indonesia.</p>
        </div>
        <div class="team-grid">
            <div class="team-card gsap-team"><div class="team-avatar-wrap"><div class="team-avatar" style="background:#1a5c3a">AR</div></div><div class="team-name">Arief Rahman</div><div class="team-role">CEO & Co-Founder</div><div class="team-bio">Ex-Google, 12 tahun di industri HR-Tech Asia Tenggara</div></div>
            <div class="team-card gsap-team"><div class="team-avatar-wrap"><div class="team-avatar" style="background:#2d7a52">DL</div></div><div class="team-name">Dina Lestari</div><div class="team-role">CTO & Co-Founder</div><div class="team-bio">Ex-Gojek Engineering Lead, spesialis platform skalabel</div></div>
            <div class="team-card gsap-team"><div class="team-avatar-wrap"><div class="team-avatar" style="background:#3da668">MS</div></div><div class="team-name">Maya Sari</div><div class="team-role">Head of Curation</div><div class="team-bio">15 tahun pengalaman HR di perusahaan Fortune 500</div></div>
            <div class="team-card gsap-team"><div class="team-avatar-wrap"><div class="team-avatar" style="background:#1a5c3a">FP</div></div><div class="team-name">Fajar Pratama</div><div class="team-role">Head of Design</div><div class="team-bio">Ex-Tokopedia Design Principal, pemenang Red Dot Award</div></div>
        </div>
    </div>
</section>

{{-- ══ CTA ══ --}}
<section class="cta-section" id="kontak">
    <div class="cta-orb cta-orb--1"></div>
    <div class="cta-orb cta-orb--2"></div>
    <div class="cta-inner gsap-fade-up">
        <div class="cta-badge">Mulai Gratis — Tidak Perlu Kartu Kredit</div>
        <h2 class="cta-title">Siap Membawa <em>Karir</em>mu<br>ke Level Berikutnya?</h2>
        <p class="cta-sub">Bergabung gratis hari ini dan dapatkan akses ke ribuan lowongan terkurasi terbaik Indonesia.</p>
        <div class="cta-actions">
            <a href="{{ route('register') }}" class="btn-white">🚀 Daftar Gratis Sekarang</a>
            <a href="#kontak" class="btn-outline-white">📞 Hubungi Tim Kami</a>
        </div>
    </div>
</section>

{{-- ══ FOOTER ══ --}}
<footer>
    <div class="footer-inner">
        <div class="footer-brand">
            <a href="{{ url('/') }}" class="footer-logo">
                <div class="footer-logo-icon">S</div>
                SkillBantuin
            </a>
            <p>Platform karir digital terkurasi untuk talenta Indonesia yang ingin berkembang dan perusahaan yang ingin menemukan yang terbaik.</p>
        </div>
        <div class="footer-col">
            <h4>Platform</h4>
            <ul>
                <li><a href="#">Curation Feed</a></li>
                <li><a href="#">Job Board</a></li>
                <li><a href="#">Messages</a></li>
                <li><a href="{{ route('profile') }}">Profil Saya</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Layanan</h4>
            <ul>
                <li><a href="#">Career Coaching</a></li>
                <li><a href="#">CV Review</a></li>
                <li><a href="#">Talent Sourcing</a></li>
                <li><a href="#">Salary Benchmark</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Perusahaan</h4>
            <ul>
                <li><a href="#">Tentang Kami</a></li>
                <li><a href="#">Blog Karir</a></li>
                <li><a href="#">Karir di Sini</a></li>
                <li><a href="#">Kebijakan Privasi</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-divider">
        <span>© {{ date('Y') }} SkillBantuin. Seluruh hak cipta dilindungi.</span>
        <span>Made with 💚 in Indonesia</span>
    </div>
</footer>

{{-- ══ SCRIPTS ══ --}}
<script>
document.addEventListener('DOMContentLoaded', () => {

    /* ── Custom Cursor ────────────────────────────────────────── */
    const cursor = document.getElementById('cursor');
    const ring   = document.getElementById('cursorRing');
    let mx=0, my=0, rx=0, ry=0;
    document.addEventListener('mousemove', e => {
        mx = e.clientX; my = e.clientY;
        cursor.style.left = mx+'px'; cursor.style.top = my+'px';
    });
    (function tick() {
        rx += (mx-rx)*.1; ry += (my-ry)*.1;
        ring.style.left = rx+'px'; ring.style.top = ry+'px';
        requestAnimationFrame(tick);
    })();
    document.querySelectorAll('a,button,.step-card,.service-card,.testi-card,.team-card,.feature-item').forEach(el => {
        el.addEventListener('mouseenter', () => { cursor.style.width='18px'; cursor.style.height='18px'; ring.style.width='50px'; ring.style.height='50px'; ring.style.opacity='.25'; });
        el.addEventListener('mouseleave', () => { cursor.style.width='10px'; cursor.style.height='10px'; ring.style.width='34px'; ring.style.height='34px'; ring.style.opacity='.45'; });
    });

    /* ── Navbar scroll ────────────────────────────────────────── */
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => navbar.classList.toggle('scrolled', scrollY > 40), { passive: true });

    /* ── Feature tab ──────────────────────────────────────────── */
    document.querySelectorAll('.feature-item').forEach(el => {
        el.addEventListener('click', () => {
            document.querySelectorAll('.feature-item').forEach(i => i.classList.remove('active'));
            el.classList.add('active');
        });
    });

    /* ── Auth-aware navbar ────────────────────────────────────── */
    if (localStorage.getItem('sb_token')) {
        document.getElementById('navGuest').style.display = 'none';
        document.getElementById('navUser').style.display  = 'flex';
    }

    /* ── GSAP Animations ──────────────────────────────────────── */
    gsap.registerPlugin(ScrollTrigger);
    const EASE_EXPO = "expo.out";
    const EASE_OUT  = "power4.out";

    // Hero entrance
    const heroTl = gsap.timeline({ delay: 0.15 });
    heroTl
        .to('#heroBadge',  { opacity:1, y:0, duration:.8, ease:EASE_EXPO, from:{opacity:0,y:30} })
        .fromTo('#heroTitle',   { opacity:0, y:50, clipPath:'inset(0 0 100% 0)' }, { opacity:1, y:0, clipPath:'inset(0 0 0% 0)', duration:1.1, ease:EASE_EXPO }, '-=0.5')
        .fromTo('#heroDesc',   { opacity:0, y:25 }, { opacity:1, y:0, duration:.9, ease:EASE_OUT }, '-=0.7')
        .fromTo('#heroActions',{ opacity:0, y:20 }, { opacity:1, y:0, duration:.8, ease:EASE_OUT }, '-=0.6')
        .fromTo('#heroProof',  { opacity:0, y:15 }, { opacity:1, y:0, duration:.7, ease:EASE_OUT }, '-=0.5')
        .fromTo('#heroVisual', { opacity:0, x:60, scale:.94 }, { opacity:1, x:0, scale:1, duration:1.2, ease:EASE_EXPO }, '-=0.9')
        .fromTo('#notif1',     { opacity:0, x:-30, scale:.85 }, { opacity:1, x:0, scale:1, duration:.7, ease:"back.out(1.7)" }, '-=0.4')
        .fromTo('#notif2',     { opacity:0, x:30,  scale:.85 }, { opacity:1, x:0, scale:1, duration:.7, ease:"back.out(1.7)" }, '-=0.5');

    // Stats
    gsap.fromTo('.gsap-stat', { opacity:0, y:40 }, { opacity:1, y:0, duration:.8, ease:EASE_EXPO, stagger:.12, scrollTrigger:{ trigger:'.stats-strip', start:'top 85%' } });

    // Section headers
    document.querySelectorAll('.gsap-fade-up').forEach(el => {
        gsap.fromTo(el, { opacity:0, y:50 }, { opacity:1, y:0, duration:1, ease:EASE_EXPO, scrollTrigger:{ trigger:el, start:'top 88%' } });
    });

    // Steps
    gsap.fromTo('.gsap-step', { opacity:0, y:60, clipPath:'inset(100% 0 0 0)' }, { opacity:1, y:0, clipPath:'inset(0% 0 0 0)', duration:.9, ease:EASE_EXPO, stagger:.18, scrollTrigger:{ trigger:'.steps-grid', start:'top 82%' } });

    // Features
    gsap.fromTo('.gsap-feat',       { opacity:0, x:-40 }, { opacity:1, x:0, duration:.7, ease:EASE_EXPO, stagger:.12, scrollTrigger:{ trigger:'.features-list',   start:'top 84%' } });
    gsap.fromTo('.features-visual', { opacity:0, x:50, scale:.95 }, { opacity:1, x:0, scale:1, duration:1, ease:EASE_EXPO, scrollTrigger:{ trigger:'.features-visual', start:'top 85%' } });
    gsap.fromTo('.feat-job-row',    { opacity:0, x:20  }, { opacity:1, x:0, duration:.6, ease:EASE_EXPO, stagger:.1, scrollTrigger:{ trigger:'.feat-card-demo', start:'top 85%', delay:.3 } });

    // Services
    gsap.fromTo('.gsap-service', { opacity:0, y:50, scale:.95 }, { opacity:1, y:0, scale:1, duration:.75, ease:"back.out(1.2)", stagger:.1, scrollTrigger:{ trigger:'.services-grid', start:'top 84%' } });

    // Testimoni
    gsap.fromTo('.gsap-testi', { opacity:0, y:50, rotation:2 }, { opacity:1, y:0, rotation:0, duration:.85, ease:EASE_EXPO, stagger:.15, scrollTrigger:{ trigger:'.testi-grid', start:'top 84%' } });

    // Tim
    gsap.fromTo('.gsap-team', { opacity:0, y:40, scale:.9 }, { opacity:1, y:0, scale:1, duration:.75, ease:"back.out(1.4)", stagger:.12, scrollTrigger:{ trigger:'.team-grid', start:'top 85%' } });

    // CTA
    gsap.fromTo('.cta-inner', { opacity:0, y:50, scale:.97 }, { opacity:1, y:0, scale:1, duration:1.1, ease:EASE_EXPO, scrollTrigger:{ trigger:'.cta-section', start:'top 80%' } });

    // Footer
    gsap.fromTo('footer .footer-col', { opacity:0, y:30 }, { opacity:1, y:0, stagger:.1, duration:.7, ease:EASE_OUT, scrollTrigger:{ trigger:'footer', start:'top 88%' } });

    // Parallax orbs
    gsap.to('.hero-orb--1', { y:-80, ease:'none', scrollTrigger:{ trigger:'.hero', scrub:1 } });
    gsap.to('.hero-orb--2', { y:-40, ease:'none', scrollTrigger:{ trigger:'.hero', scrub:1.5 } });

    // Phone cards stagger
    gsap.fromTo('.phone-card-animate', { opacity:0, x:-20 }, { opacity:1, x:0, stagger:.15, duration:.6, ease:EASE_EXPO, delay:1.5 });

    // Magnetic buttons
    document.querySelectorAll('.btn-primary, .btn-white').forEach(btn => {
        btn.addEventListener('mousemove', e => {
            const rect = btn.getBoundingClientRect();
            gsap.to(btn, { x:(e.clientX-rect.left-rect.width/2)*.2, y:(e.clientY-rect.top-rect.height/2)*.2, duration:.4, ease:'power2.out' });
        });
        btn.addEventListener('mouseleave', () => {
            gsap.to(btn, { x:0, y:0, duration:.5, ease:'elastic.out(1,.4)' });
        });
    });

    // Scroll progress bar
    const bar = document.createElement('div');
    bar.style.cssText = 'position:fixed;top:0;left:0;height:3px;z-index:9000;background:linear-gradient(90deg,#3da668,#1a5c3a);width:0%;transform-origin:left;pointer-events:none;';
    document.body.appendChild(bar);
    ScrollTrigger.create({ start:0, end:'max', onUpdate: self => { bar.style.width = (self.progress*100)+'%'; } });

    // Section titles
    document.querySelectorAll('.section-title').forEach(title => {
        gsap.fromTo(title, { opacity:0, y:30 }, { opacity:1, y:0, duration:.9, ease:EASE_EXPO, scrollTrigger:{ trigger:title, start:'top 88%' } });
    });
});
</script>

</body>
</html>
