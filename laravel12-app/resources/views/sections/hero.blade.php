{{-- resources/views/sections/hero.blade.php --}}
<section class="hero" id="hero">

    {{-- Animated background orbs --}}
    <div class="hero-orb hero-orb--1"></div>
    <div class="hero-orb hero-orb--2"></div>
    <div class="hero-orb hero-orb--3"></div>

    {{-- Grain texture overlay --}}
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
                <a href="#fitur" class="btn-primary">
                    <span class="btn-icon">🚀</span>
                    Cari Peluang Sekarang
                </a>
                <a href="#cara-kerja" class="btn-secondary">Pelajari Lebih Lanjut</a>
            </div>

            {{-- Social proof --}}
            <div class="hero-social-proof" id="heroProof">
                <div class="proof-avatars">
                    <div class="proof-avatar" style="background:#1a5c3a">R</div>
                    <div class="proof-avatar" style="background:#2d7a52">S</div>
                    <div class="proof-avatar" style="background:#3da668">A</div>
                    <div class="proof-avatar proof-avatar--more">+</div>
                </div>
                <div class="proof-text">
                    <strong>50.000+</strong> talenta sudah bergabung
                </div>
            </div>
        </div>

        <div class="hero-visual" id="heroVisual">
            {{-- Main phone --}}
            <div class="phone phone--main">
                <div class="phone__notch"></div>
                <div class="phone__screen">
                    <div class="phone__topbar">
                        <span class="phone__logo">SkillBantuin</span>
                        <span class="phone__search-icon">🔍</span>
                    </div>
                    <div class="phone__searchbar">🔍 Cari lowongan terkurasi...</div>
                    <div class="phone__label">CURATION FEED</div>
                    <div class="phone__title">Pilihan Hari Ini</div>

                    @foreach ([
                        ['title' => 'Senior UX Designer', 'company' => 'Tokopedia', 'loc' => 'Jakarta (Remote)', 'time' => '2j', 'color' => '#1a5c3a'],
                        ['title' => 'Product Designer',   'company' => 'Gojek',     'loc' => 'Jakarta',          'time' => '5j', 'color' => '#2d7a52'],
                        ['title' => 'Brand Strategist',   'company' => 'Traveloka', 'loc' => 'Bali (Hybrid)',    'time' => '1h', 'color' => '#3da668'],
                    ] as $job)
                    <div class="phone__job-card phone-card-animate">
                        <div class="phone__job-logo" style="background:{{ $job['color'] }}"></div>
                        <div class="phone__job-info">
                            <div class="phone__job-title">{{ $job['title'] }}</div>
                            <div class="phone__job-company">{{ $job['company'] }}</div>
                            <div class="phone__job-loc">📍 {{ $job['loc'] }}</div>
                        </div>
                        <div class="phone__job-time">{{ $job['time'] }} lalu</div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Back phone (profile) --}}
            <div class="phone phone--back">
                <div class="phone__notch"></div>
                <div class="phone__screen phone__screen--dark">
                    <div class="profile-avatar-ring">
                        <div class="profile-avatar">AS</div>
                    </div>
                    <div class="profile-name">Alex Santoso</div>
                    <div class="profile-role">Senior UX Designer</div>
                    <div class="profile-skills-box">
                        <div class="profile-skills-label">⚡ Skills</div>
                        <div class="profile-skills-tags">
                            <span>Figma</span><span>React</span><span>UI/UX</span>
                        </div>
                    </div>
                    <div class="profile-match">
                        <div class="match-bar-label">Profile Match</div>
                        <div class="match-bar"><div class="match-bar-fill"></div></div>
                    </div>
                </div>
            </div>

            {{-- Floating notification cards --}}
            <div class="hero-notif hero-notif--1" id="notif1">
                <span class="notif-icon">✅</span>
                <div>
                    <div class="notif-title">Lamaran Diterima!</div>
                    <div class="notif-sub">Tokopedia · UX Designer</div>
                </div>
            </div>
            <div class="hero-notif hero-notif--2" id="notif2">
                <span class="notif-icon">💬</span>
                <div>
                    <div class="notif-title">Pesan dari Rekruter</div>
                    <div class="notif-sub">Sarah J. — 2 mnt lalu</div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ── HERO ── */
.hero {
    min-height: 100vh;
    background: var(--green-pale);
    display: flex; align-items: center;
    padding: 100px 5% 60px;
    position: relative; overflow: hidden;
}
.hero-orb {
    position: absolute; border-radius: 50%;
    pointer-events: none; filter: blur(80px);
}
.hero-orb--1 {
    width: 600px; height: 600px;
    top: -200px; right: -150px;
    background: radial-gradient(circle, rgba(61,166,104,.2), transparent 70%);
    animation: orbDrift1 12s ease-in-out infinite;
}
.hero-orb--2 {
    width: 400px; height: 400px;
    bottom: -100px; left: -80px;
    background: radial-gradient(circle, rgba(26,92,58,.12), transparent 70%);
    animation: orbDrift2 10s ease-in-out infinite 2s;
}
.hero-orb--3 {
    width: 300px; height: 300px;
    top: 40%; left: 35%;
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
    position: absolute; inset: 0; pointer-events: none;
    opacity: .03;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23n)'/%3E%3C/svg%3E");
}
.hero-inner {
    max-width: 1200px; margin: 0 auto; width: 100%;
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 4rem; align-items: center; position: relative; z-index: 1;
}

/* Hero content */
.hero-badge {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--green-light); color: var(--green-deep);
    padding: 6px 16px; border-radius: 50px;
    font-size: .8rem; font-weight: 600;
    letter-spacing: .07em; text-transform: uppercase;
    margin-bottom: 1.5rem;
    border: 1px solid rgba(61,166,104,.25);
    opacity: 0; /* GSAP target */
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
    margin-bottom: 1.5rem;
    opacity: 0; /* GSAP target */
}
.hero-title em { font-style: italic; color: var(--green-deep); }
.hero-desc {
    font-size: 1.05rem; color: var(--slate);
    line-height: 1.75; max-width: 460px;
    margin-bottom: 2.5rem;
    opacity: 0; /* GSAP target */
}
.hero-actions {
    display: flex; gap: 1rem; flex-wrap: wrap;
    margin-bottom: 2.5rem;
    opacity: 0; /* GSAP target */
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
    content:''; position: absolute;
    inset: 0; background: linear-gradient(135deg, rgba(255,255,255,.15), transparent);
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

/* Social proof */
.hero-social-proof {
    display: flex; align-items: center; gap: 14px;
    opacity: 0; /* GSAP target */
}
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

/* ── PHONE MOCKUPS ── */
.hero-visual {
    position: relative; height: 580px;
    display: flex; justify-content: center; align-items: center;
}
.phone {
    position: absolute;
    background: white;
    border-radius: 36px;
    overflow: hidden;
    box-shadow: 0 32px 80px rgba(0,0,0,.18), 0 4px 16px rgba(0,0,0,.08);
    border: 1px solid var(--border);
}
.phone__notch {
    width: 80px; height: 24px;
    background: white; border-radius: 0 0 16px 16px;
    margin: 0 auto; position: relative; z-index: 2;
    box-shadow: 0 2px 8px rgba(0,0,0,.08);
}
.phone--main {
    width: 250px; z-index: 3;
    transform: rotate(-3deg);
    animation: phoneFloat1 5s ease-in-out infinite;
}
.phone--back {
    width: 205px; z-index: 2;
    right: -20px; top: 40px;
    opacity: .82;
    animation: phoneFloat2 5s ease-in-out infinite 1s;
}
@keyframes phoneFloat1 {
    0%,100% { transform: rotate(-3deg) translateY(0); }
    50%      { transform: rotate(-3deg) translateY(-14px); }
}
@keyframes phoneFloat2 {
    0%,100% { transform: rotate(5deg) translateY(0); }
    50%      { transform: rotate(5deg) translateY(-10px); }
}
.phone__screen {
    background: var(--green-pale); padding: 14px;
    min-height: 400px;
}
.phone__screen--dark { background: #1a2e25; }
.phone__topbar {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 10px;
}
.phone__logo { font-family: 'Instrument Serif', serif; color: var(--green-deep); font-size: 1.1rem; }
.phone__searchbar {
    background: white; border-radius: 20px;
    padding: 8px 12px; font-size: .65rem; color: var(--mist);
    margin-bottom: 12px; display: flex; align-items: center; gap: 6px;
}
.phone__label { font-size: .5rem; color: var(--green-bright); font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
.phone__title { font-family: 'Instrument Serif', serif; font-size: .95rem; font-weight: 700; color: var(--charcoal); margin-bottom: 10px; }
.phone__job-card {
    background: white; border-radius: 12px; padding: 10px;
    margin-bottom: 8px; display: flex; align-items: flex-start; gap: 8px;
    transition: transform .2s, box-shadow .2s;
}
.phone__job-card:hover { transform: translateX(2px); box-shadow: 0 4px 16px rgba(0,0,0,.08); }
.phone__job-logo { width: 30px; height: 30px; border-radius: 8px; flex-shrink: 0; }
.phone__job-title { font-size: .63rem; font-weight: 700; color: var(--charcoal); }
.phone__job-company { font-size: .58rem; color: var(--slate); }
.phone__job-loc { font-size: .53rem; color: var(--mist); }
.phone__job-time { font-size: .53rem; color: var(--mist); margin-left: auto; flex-shrink: 0; white-space: nowrap; }

/* Profile phone content */
.profile-avatar-ring {
    width: 52px; height: 52px; border-radius: 50%;
    background: linear-gradient(135deg, var(--green-bright), var(--green-deep));
    display: flex; align-items: center; justify-content: center;
    margin: 10px auto 8px; padding: 2px;
}
.profile-avatar {
    width: 100%; height: 100%; border-radius: 50%;
    background: #1a2e25;
    display: flex; align-items: center; justify-content: center;
    color: var(--green-bright); font-weight: 700; font-size: .85rem;
}
.profile-name { font-size: .8rem; font-weight: 700; color: white; text-align: center; margin-bottom: 2px; }
.profile-role { font-size: .62rem; color: rgba(255,255,255,.55); text-align: center; margin-bottom: 12px; }
.profile-skills-box {
    background: rgba(255,255,255,.08); border-radius: 10px; padding: 8px;
    margin-bottom: 10px;
}
.profile-skills-label { font-size: .6rem; color: rgba(255,255,255,.6); margin-bottom: 6px; font-weight: 600; }
.profile-skills-tags { display: flex; gap: 4px; flex-wrap: wrap; }
.profile-skills-tags span {
    background: rgba(61,166,104,.25); color: var(--green-bright);
    border-radius: 20px; padding: 2px 8px; font-size: .55rem; font-weight: 600;
}
.profile-match { padding: 0 2px; }
.match-bar-label { font-size: .58rem; color: rgba(255,255,255,.5); margin-bottom: 4px; display: flex; justify-content: space-between; }
.match-bar-label::after { content: '94%'; color: var(--green-bright); font-weight: 700; }
.match-bar { height: 4px; background: rgba(255,255,255,.1); border-radius: 4px; overflow: hidden; }
.match-bar-fill {
    height: 100%; background: linear-gradient(90deg, var(--green-bright), var(--green-mid));
    border-radius: 4px; width: 0;
    animation: barFill 2s 1.5s var(--ease-expo) forwards;
}
@keyframes barFill { to { width: 94%; } }

/* ── Floating Notifications ── */
.hero-notif {
    position: absolute; z-index: 10;
    background: white; border-radius: 14px;
    padding: 10px 14px; display: flex; align-items: center; gap: 10px;
    box-shadow: 0 12px 36px rgba(0,0,0,.14), 0 2px 8px rgba(0,0,0,.06);
    border: 1px solid var(--border);
    min-width: 200px;
}
.hero-notif--1 { bottom: 80px; left: -20px; animation: notifFloat 4s ease-in-out infinite 0.5s; }
.hero-notif--2 { top: 40px; right: -10px; animation: notifFloat 4s ease-in-out infinite 2s; }
@keyframes notifFloat {
    0%,100% { transform: translateY(0); }
    50%      { transform: translateY(-8px); }
}
.notif-icon { font-size: 1.3rem; }
.notif-title { font-size: .78rem; font-weight: 700; color: var(--charcoal); }
.notif-sub { font-size: .68rem; color: var(--mist); }

@media (max-width: 768px) {
    .hero-inner { grid-template-columns: 1fr; text-align: center; }
    .hero-visual { display: none; }
    .hero-desc { margin: 0 auto 2.5rem; }
    .hero-actions { justify-content: center; }
    .hero-social-proof { justify-content: center; }
}
</style>
