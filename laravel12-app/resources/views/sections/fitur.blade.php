{{-- resources/views/sections/fitur.blade.php --}}
<section id="fitur">
    <div class="section-inner">
        <div class="features-layout">
            <div class="features-left">
                <span class="section-tag gsap-fade-up">// Platform Features</span>
                <h2 class="section-title gsap-fade-up">Didesain untuk<br>Talenta Digital</h2>

                <div class="features-list">
                    @foreach ([
                        ['icon'=>'🗂️','title'=>'Curation Feed',          'desc'=>'Lowongan dikurasi manual oleh tim ahli HR kami — relevan, terpercaya, dan diperbarui setiap hari.'],
                        ['icon'=>'💼','title'=>'Job Detail Mendalam',     'desc'=>'Lihat salary range, benefit, culture fit, dan foto kantor sebelum apply. Keputusan lebih cerdas.'],
                        ['icon'=>'💬','title'=>'Direct Message Rekruter', 'desc'=>'Fitur messaging terenkripsi untuk komunikasi langsung — termasuk Job Alerts otomatis yang cerdas.'],
                        ['icon'=>'👤','title'=>'Profil Portofolio Dinamis','desc'=>'Upload case study, jurnal karir, dan skill badges yang membuat profilmu tampil beda dari kandidat lain.'],
                    ] as $i => $feat)
                    <div class="feature-item gsap-feat {{ $i===0?'active':'' }}" data-index="{{ $i }}">
                        <div class="feature-icon">{{ $feat['icon'] }}</div>
                        <div>
                            <h4>{{ $feat['title'] }}</h4>
                            <p>{{ $feat['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="features-visual gsap-fade-left">
                <div class="feat-card-demo">
                    <div class="feat-card-tag">⚡ Kurasi Hari Ini</div>
                    @foreach ([
                        ['logo'=>'#1a5c3a','title'=>'Lead UX Designer',    'company'=>'Shopee · Remote',  'badge'=>'BARU'],
                        ['logo'=>'#2d7a52','title'=>'Product Strategist',  'company'=>'OVO · Jakarta',    'badge'=>'HOT'],
                        ['logo'=>'#3da668','title'=>'Brand Designer',      'company'=>'Grab · Hybrid',    'badge'=>'MATCH'],
                    ] as $j)
                    <div class="feat-job-row">
                        <div class="feat-logo" style="background:{{ $j['logo'] }}"></div>
                        <div>
                            <div class="feat-title">{{ $j['title'] }}</div>
                            <div class="feat-company">{{ $j['company'] }}</div>
                        </div>
                        <div class="feat-badge feat-badge--{{ strtolower($j['badge']) }}">{{ $j['badge'] }}</div>
                    </div>
                    @endforeach
                    <div class="feat-footer">
                        <span>12 lowongan baru hari ini</span>
                        <span class="feat-link">Lihat Semua →</span>
                    </div>
                </div>

                {{-- Decorative dots --}}
                <div class="feat-dots">
                    @for($d=0;$d<9;$d++)<div class="feat-dot"></div>@endfor
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.features-layout {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 5rem; align-items: center;
}
.features-list { display: flex; flex-direction: column; gap: 1rem; margin-top: 2rem; }
.feature-item {
    display: flex; gap: 1rem; align-items: flex-start;
    padding: 1.25rem; border-radius: 18px;
    border: 1px solid var(--border);
    transition: all .3s var(--ease-expo); cursor: pointer;
}
.feature-item.active,
.feature-item:hover {
    background: var(--green-light); border-color: var(--green-bright);
    box-shadow: 0 4px 20px rgba(61,166,104,.12);
}
.feature-icon {
    width: 46px; height: 46px; border-radius: 13px;
    background: var(--green-deep); color: white;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem; flex-shrink: 0;
    transition: transform .3s var(--ease-expo);
}
.feature-item:hover .feature-icon, .feature-item.active .feature-icon { transform: scale(1.1) rotate(-5deg); }
.feature-item h4 { font-size: 1rem; font-weight: 600; color: var(--charcoal); margin-bottom: 4px; }
.feature-item p  { font-size: .875rem; color: var(--slate); line-height: 1.6; }

.features-visual {
    background: var(--green-pale); border-radius: 26px;
    padding: 2.5rem; position: relative; overflow: hidden;
    min-height: 420px; display: flex; align-items: center; justify-content: center;
}
.feat-card-demo {
    background: white; border-radius: 18px; padding: 1.75rem;
    width: 100%; max-width: 320px;
    box-shadow: 0 12px 40px rgba(0,0,0,.12);
    position: relative; z-index: 1;
}
.feat-card-tag {
    display: inline-flex; align-items: center; gap: 6px;
    background: var(--green-light); color: var(--green-deep);
    padding: 4px 12px; border-radius: 50px;
    font-size: .75rem; font-weight: 600; margin-bottom: 1.25rem;
}
.feat-job-row {
    display: flex; align-items: center; gap: 12px;
    padding: 12px; border-radius: 12px;
    border: 1px solid var(--border); margin-bottom: 10px;
    transition: all .25s;
}
.feat-job-row:hover { background: var(--green-pale); transform: translateX(3px); }
.feat-logo { width: 36px; height: 36px; border-radius: 9px; flex-shrink: 0; }
.feat-title   { font-size: .85rem; font-weight: 600; color: var(--charcoal); }
.feat-company { font-size: .75rem; color: var(--mist); }
.feat-badge {
    margin-left: auto; font-size: .65rem; font-weight: 700;
    padding: 3px 9px; border-radius: 20px; flex-shrink: 0;
}
.feat-badge--baru  { background: #e8f5ee; color: var(--green-deep); }
.feat-badge--hot   { background: #fff3e0; color: #e65100; }
.feat-badge--match { background: #e3f2fd; color: #1565c0; }
.feat-footer {
    margin-top: 1rem; padding-top: 1rem;
    border-top: 1px solid var(--border);
    display: flex; justify-content: space-between; align-items: center;
    font-size: .75rem; color: var(--mist);
}
.feat-link { color: var(--green-deep); font-weight: 600; cursor: pointer; transition: transform .2s; }
.feat-link:hover { transform: translateX(3px); }

.feat-dots {
    position: absolute; bottom: 1.5rem; right: 1.5rem;
    display: grid; grid-template-columns: repeat(3,1fr); gap: 6px;
    opacity: .3;
}
.feat-dot { width: 5px; height: 5px; background: var(--green-deep); border-radius: 50%; }

@media (max-width: 768px) {
    .features-layout { grid-template-columns: 1fr; }
}
</style>
