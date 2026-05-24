{{-- resources/views/sections/layanan.blade.php --}}
<section id="layanan" class="section-dark">
    <div class="section-inner">
        <div class="gsap-fade-up" style="margin-bottom:3.5rem">
            <span class="section-tag">// Layanan Kami</span>
            <h2 class="section-title" style="color:white">Solusi Lengkap<br>untuk Semua Pihak</h2>
            <p class="section-sub" style="color:rgba(255,255,255,.5)">Dari pencari kerja hingga perusahaan Fortune 500 — SkillBantuin punya solusi yang tepat.</p>
        </div>

        <div class="services-grid">
            @foreach ([
                ['icon'=>'🎓','title'=>'Career Coaching',     'desc'=>'Sesi 1-on-1 dengan career coach berpengalaman untuk memetakan jalur karir yang sesuai potensimu.','tag'=>'Individu'],
                ['icon'=>'📋','title'=>'CV & Portfolio Review','desc'=>'Tim kurator kami mereview dan mengoptimasi CV serta portofoliomu agar menonjol di hadapan rekruter.','tag'=>'Individu'],
                ['icon'=>'🏢','title'=>'Talent Sourcing',     'desc'=>'Jangkau 50.000+ talenta digital terseleksi. Kami bantu menemukan kandidat yang tepat dan cepat.','tag'=>'Perusahaan'],
                ['icon'=>'🔔','title'=>'Job Alert Premium',   'desc'=>'Notifikasi real-time untuk lowongan sesuai profilmu — termasuk posisi eksklusif yang tidak dipost lain.','tag'=>'Individu'],
                ['icon'=>'🤝','title'=>'Employer Branding',   'desc'=>'Bangun citra perusahaanmu di mata talenta terbaik Indonesia melalui konten dan profil perusahaan.','tag'=>'Perusahaan'],
                ['icon'=>'📊','title'=>'Salary Benchmark',    'desc'=>'Akses data salary komprehensif berdasarkan industri, role, dan level untuk keputusan yang data-driven.','tag'=>'Perusahaan'],
            ] as $i => $svc)
            <div class="service-card gsap-service" data-index="{{ $i }}">
                <div class="service-card__border"></div>
                <span class="service-icon">{{ $svc['icon'] }}</span>
                <h3>{{ $svc['title'] }}</h3>
                <p>{{ $svc['desc'] }}</p>
                <span class="service-tag service-tag--{{ strtolower($svc['tag']) }}">Untuk {{ $svc['tag'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
.section-dark { background: var(--charcoal); }
.services-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 1.5rem; }
.service-card {
    border: 1px solid rgba(255,255,255,.09); border-radius: 22px; padding: 2rem;
    transition: all .35s var(--ease-expo); position: relative; overflow: hidden;
    cursor: default;
}
.service-card__border {
    position: absolute; inset: 0; border-radius: 22px;
    background: linear-gradient(135deg, rgba(61,166,104,.18), transparent 60%);
    opacity: 0; transition: opacity .4s;
}
.service-card:hover { border-color: var(--green-bright); transform: translateY(-6px); box-shadow: 0 20px 50px rgba(0,0,0,.3); }
.service-card:hover .service-card__border { opacity: 1; }
.service-icon { font-size: 2rem; margin-bottom: 1.25rem; display: block; position: relative; }
.service-card h3 {
    font-family: 'Instrument Serif', serif; font-size: 1.3rem;
    color: white; margin-bottom: .75rem; position: relative;
}
.service-card p { font-size: .875rem; color: rgba(255,255,255,.48); line-height: 1.65; position: relative; }
.service-tag {
    display: inline-block; margin-top: 1.25rem;
    font-size: .7rem; padding: 4px 11px; border-radius: 20px; font-weight: 600; position: relative;
}
.service-tag--individu   { background: rgba(61,166,104,.18); color: var(--green-bright); }
.service-tag--perusahaan { background: rgba(255,255,255,.08); color: rgba(255,255,255,.6); }
@media (max-width: 768px) { .services-grid { grid-template-columns: 1fr; } }
</style>
