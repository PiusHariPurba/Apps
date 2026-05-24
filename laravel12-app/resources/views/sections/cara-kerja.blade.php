{{-- resources/views/sections/cara-kerja.blade.php --}}
<section id="cara-kerja" class="section-cara-kerja">
    <div class="section-inner">
        <div class="gsap-fade-up section-header">
            <span class="section-tag">// Cara Kerja</span>
            <h2 class="section-title">Tiga Langkah<br>Menuju Karir Impian</h2>
            <p class="section-sub">Platform kami menyederhanakan proses pencarian kerja menjadi pengalaman yang terasa personal dan menyenangkan.</p>
        </div>

        <div class="steps-grid">
            @foreach ([
                ['num'=>'01','step'=>'SETUP',   'icon'=>'🧬', 'title'=>'Buat Profil Lengkap',    'desc'=>'Unggah CV, tambahkan portofolio, dan ceritakan keahlianmu. Profil yang kuat = peluang yang lebih besar masuk radar rekruter.'],
                ['num'=>'02','step'=>'EXPLORE', 'icon'=>'🎯', 'title'=>'Terima Kurasi Harian',   'desc'=>'Setiap hari, tim kurator kami memilihkan lowongan terbaik yang sesuai dengan skill dan tujuan karirmu — tidak ada noise, hanya sinyal.'],
                ['num'=>'03','step'=>'CONNECT', 'icon'=>'💬', 'title'=>'Chat Langsung & Apply',  'desc'=>'Tidak perlu email formal. Chat langsung dengan rekruter, tanyakan detail peran, dan apply dengan satu ketukan.'],
            ] as $i => $step)
            <div class="step-card gsap-step" data-index="{{ $i }}">
                <div class="step-card__glow"></div>
                <div class="step-num">{{ $step['num'] }} — {{ $step['step'] }}</div>
                <div class="step-icon">{{ $step['icon'] }}</div>
                <h3>{{ $step['title'] }}</h3>
                <p>{{ $step['desc'] }}</p>
                <div class="step-line"></div>
                @if($i < 2)
                <div class="step-connector">→</div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
.section-cara-kerja { background: var(--off-white); }
.section-header { margin-bottom: 3.5rem; }
.steps-grid {
    display: grid; grid-template-columns: repeat(3,1fr);
    gap: 1.75rem; position: relative;
}
.step-card {
    background: white; border-radius: 22px; padding: 2.25rem;
    border: 1px solid var(--border);
    position: relative; overflow: hidden;
    transition: transform .35s var(--ease-expo), box-shadow .35s, border-color .3s;
    cursor: default;
}
.step-card__glow {
    position: absolute; inset: 0; border-radius: 22px;
    background: linear-gradient(135deg, var(--green-light), transparent);
    opacity: 0; transition: opacity .4s;
    pointer-events: none;
}
.step-card:hover { transform: translateY(-8px); box-shadow: 0 24px 60px rgba(0,0,0,.1); border-color: var(--green-bright); }
.step-card:hover .step-card__glow { opacity: 1; }
.step-num {
    font-family: 'Space Mono', monospace;
    font-size: .72rem; color: var(--green-bright);
    font-weight: 700; letter-spacing: .1em;
    margin-bottom: 1rem;
}
.step-icon {
    width: 54px; height: 54px; border-radius: 16px;
    background: var(--green-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.5rem; margin-bottom: 1.25rem;
    transition: transform .3s var(--ease-expo);
}
.step-card:hover .step-icon { transform: scale(1.1) rotate(-5deg); }
.step-card h3 {
    font-family: 'Instrument Serif', serif;
    font-size: 1.35rem; color: var(--charcoal); margin-bottom: .75rem;
}
.step-card p { font-size: .9rem; color: var(--slate); line-height: 1.65; }
.step-line {
    position: absolute; bottom: 0; left: 0;
    height: 3px; width: 0;
    background: linear-gradient(90deg, var(--green-bright), var(--green-mid));
    transition: width .5s var(--ease-expo);
}
.step-card:hover .step-line { width: 100%; }
.step-connector {
    position: absolute; top: 2.25rem; right: -22px;
    color: var(--green-bright); font-size: 1.1rem;
    font-weight: 700; z-index: 2;
}
@media (max-width: 768px) {
    .steps-grid { grid-template-columns: 1fr; }
    .step-connector { display: none; }
}
</style>
