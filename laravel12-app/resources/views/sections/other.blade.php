{{-- resources/views/sections/testimoni.blade.php --}}
<section id="testimoni" class="section-pale">
    <div class="section-inner">
        <div class="gsap-fade-up" style="text-align:center;margin-bottom:3.5rem">
            <span class="section-tag">// Kata Mereka</span>
            <h2 class="section-title">50.000+ Talenta<br>Percaya SkillBantuin</h2>
        </div>

        <div class="testi-grid">
            @foreach ([
                ['initial'=>'R','bg'=>'#1a5c3a','name'=>'Rizky Aditya',  'role'=>'UX Designer · Tokopedia',    'text'=>'Dalam 2 minggu setelah daftar SkillBantuin, saya dapat 3 interview dari perusahaan impian. Kurasi-nya beneran relevan, bukan cuma spam lowongan.'],
                ['initial'=>'S','bg'=>'#2d7a52','name'=>'Siti Nurhaliza', 'role'=>'Product Manager · Gojek',    'text'=>'Fitur direct message ke rekruter itu game changer banget. Akhirnya bisa nanya soal work culture sebelum apply — nggak buang waktu lagi!'],
                ['initial'=>'B','bg'=>'#3da668','name'=>'Budi Santoso',   'role'=>'HR Lead · Traveloka',        'text'=>'Sebagai recruiter, kualitas kandidat dari SkillBantuin jauh di atas platform lain. CV mereka terstruktur, skills relevan, dan attitude profesional.'],
            ] as $i => $t)
            <div class="testi-card gsap-testi" data-index="{{ $i }}">
                <div class="testi-quote-mark">"</div>
                <p class="testi-text">{{ $t['text'] }}</p>
                <div class="testi-author">
                    <div class="testi-avatar" style="background:{{ $t['bg'] }}">{{ $t['initial'] }}</div>
                    <div>
                        <div class="testi-stars">★★★★★</div>
                        <div class="testi-name">{{ $t['name'] }}</div>
                        <div class="testi-role">{{ $t['role'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- resources/views/sections/tim.blade.php --}}
<section id="tim">
    <div class="section-inner">
        <div class="gsap-fade-up" style="text-align:center;margin-bottom:3.5rem">
            <span class="section-tag">// Tim Kami</span>
            <h2 class="section-title">Dibangun oleh<br>Orang-orang Berpengalaman</h2>
            <p class="section-sub" style="margin:0 auto;text-align:center">Tim SkillBantuin terdiri dari profesional HR, teknolog, dan desainer yang peduli pada masa depan karir Indonesia.</p>
        </div>

        <div class="team-grid">
            @foreach ([
                ['initials'=>'AR','bg'=>'#1a5c3a','name'=>'Arief Rahman', 'role'=>'CEO & Co-Founder',  'bio'=>'Ex-Google, 12 tahun di industri HR-Tech Asia Tenggara'],
                ['initials'=>'DL','bg'=>'#2d7a52','name'=>'Dina Lestari',  'role'=>'CTO & Co-Founder',  'bio'=>'Ex-Gojek Engineering Lead, spesialis platform skalabel'],
                ['initials'=>'MS','bg'=>'#3da668','name'=>'Maya Sari',     'role'=>'Head of Curation',  'bio'=>'15 tahun pengalaman HR di perusahaan Fortune 500'],
                ['initials'=>'FP','bg'=>'#1a5c3a','name'=>'Fajar Pratama', 'role'=>'Head of Design',    'bio'=>'Ex-Tokopedia Design Principal, pemenang Red Dot Award'],
            ] as $i => $m)
            <div class="team-card gsap-team" data-index="{{ $i }}">
                <div class="team-avatar-wrap">
                    <div class="team-avatar" style="background:{{ $m['bg'] }}">{{ $m['initials'] }}</div>
                </div>
                <div class="team-name">{{ $m['name'] }}</div>
                <div class="team-role">{{ $m['role'] }}</div>
                <div class="team-bio">{{ $m['bio'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- resources/views/sections/cta.blade.php --}}
<section class="cta-section" id="kontak">
    <div class="cta-orb cta-orb--1"></div>
    <div class="cta-orb cta-orb--2"></div>

    <div class="cta-inner gsap-fade-up">
        <div class="cta-badge">Mulai Gratis — Tidak Perlu Kartu Kredit</div>
        <h2 class="cta-title">Siap Membawa <em>Karir</em>mu<br>ke Level Berikutnya?</h2>
        <p class="cta-sub">Bergabung gratis hari ini dan dapatkan akses ke ribuan lowongan terkurasi terbaik Indonesia.</p>
        <div class="cta-actions">
            <a href="#" class="btn-white">🚀 Daftar Gratis Sekarang</a>
            <a href="#" class="btn-outline-white">📞 Hubungi Tim Kami</a>
        </div>
    </div>
</section>

<style>
/* ── TESTIMONI ── */
.section-pale { background: var(--green-pale); }
.testi-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 1.5rem; }
.testi-card {
    background: white; border-radius: 22px; padding: 2rem;
    border: 1px solid var(--border);
    transition: transform .35s var(--ease-expo), box-shadow .35s;
    position: relative; overflow: hidden;
}
.testi-card::before {
    content: ''; position: absolute;
    top: 0; left: 0; right: 0; height: 3px;
    background: linear-gradient(90deg, var(--green-bright), var(--green-mid));
    transform: scaleX(0); transform-origin: left;
    transition: transform .4s var(--ease-expo);
}
.testi-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,.1); }
.testi-card:hover::before { transform: scaleX(1); }
.testi-quote-mark {
    font-family: 'Instrument Serif', serif;
    font-size: 4rem; color: var(--green-light);
    line-height: .8; margin-bottom: .75rem;
}
.testi-text { font-size: .9rem; color: var(--slate); line-height: 1.72; margin-bottom: 1.5rem; font-style: italic; }
.testi-author { display: flex; align-items: center; gap: 12px; }
.testi-avatar {
    width: 42px; height: 42px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: white; font-weight: 700; font-size: .9rem; flex-shrink: 0;
}
.testi-stars { color: #f5a623; font-size: .75rem; margin-bottom: 2px; letter-spacing: 1px; }
.testi-name  { font-weight: 600; font-size: .875rem; color: var(--charcoal); }
.testi-role  { font-size: .75rem; color: var(--mist); }

/* ── TEAM ── */
.team-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 1.5rem; }
.team-card {
    text-align: center; padding: 2rem 1.5rem;
    border-radius: 22px; border: 1px solid var(--border);
    background: white;
    transition: transform .35s var(--ease-expo), box-shadow .35s, border-color .3s;
}
.team-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,.09); border-color: var(--green-bright); }
.team-avatar-wrap {
    width: 76px; height: 76px; border-radius: 50%;
    background: linear-gradient(135deg, var(--green-bright), var(--green-deep));
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 1rem; padding: 3px;
    transition: transform .35s var(--ease-expo);
}
.team-card:hover .team-avatar-wrap { transform: scale(1.08) rotate(-4deg); }
.team-avatar {
    width: 100%; height: 100%; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: white; font-weight: 700; font-size: 1rem;
}
.team-name { font-weight: 700; font-size: 1rem; color: var(--charcoal); margin-bottom: 4px; }
.team-role { font-size: .8rem; color: var(--green-deep); font-weight: 500; margin-bottom: 8px; }
.team-bio  { font-size: .8rem; color: var(--mist); line-height: 1.5; }

/* ── CTA ── */
.cta-section {
    background: var(--green-deep);
    padding: 7rem 5%; text-align: center;
    position: relative; overflow: hidden;
}
.cta-orb {
    position: absolute; border-radius: 50%;
    pointer-events: none; filter: blur(80px);
}
.cta-orb--1 { width:600px;height:600px; top:-200px;right:-200px; background:rgba(255,255,255,.05); animation: orbDrift1 12s ease-in-out infinite; }
.cta-orb--2 { width:400px;height:400px; bottom:-150px;left:-100px; background:rgba(61,166,104,.15); animation: orbDrift2 10s ease-in-out infinite 3s; }
.cta-inner { position: relative; z-index: 1; }
.cta-badge {
    display: inline-block; background: rgba(255,255,255,.12);
    color: rgba(255,255,255,.8); padding: 6px 18px; border-radius: 50px;
    font-size: .8rem; font-weight: 600; letter-spacing: .05em;
    border: 1px solid rgba(255,255,255,.15); margin-bottom: 2rem;
}
.cta-title {
    font-family: 'Instrument Serif', serif;
    font-size: clamp(2rem,4vw,3.2rem); color: white; margin-bottom: 1.25rem;
}
.cta-title em { font-style: italic; color: var(--green-bright); }
.cta-sub { font-size: 1rem; color: rgba(255,255,255,.6); margin-bottom: 2.5rem; max-width: 500px; margin-left: auto; margin-right: auto; }
.cta-actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
.btn-white {
    background: white; color: var(--green-deep);
    padding: 14px 30px; border-radius: 50px;
    font-size: .95rem; font-weight: 700; text-decoration: none;
    display: inline-flex; align-items: center; gap: 8px;
    transition: transform .25s var(--ease-expo), box-shadow .25s;
}
.btn-white:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(0,0,0,.2); }
.btn-outline-white {
    background: transparent; color: white;
    padding: 14px 30px; border-radius: 50px;
    font-size: .95rem; font-weight: 600; text-decoration: none;
    border: 2px solid rgba(255,255,255,.4);
    transition: all .25s;
}
.btn-outline-white:hover { border-color: white; background: rgba(255,255,255,.1); transform: translateY(-2px); }

@media (max-width: 768px) {
    .testi-grid { grid-template-columns: 1fr; }
    .team-grid  { grid-template-columns: repeat(2,1fr); }
}
</style>
