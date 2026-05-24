@extends('layouts.dashboard')
@section('title', 'Profil Freelancer')
@section('page-title', 'Profil Freelancer')

@push('styles')
<style>
.profile-wrap{display:grid;grid-template-columns:1fr 320px;gap:1.5rem;align-items:start;}
.profile-hero{background:linear-gradient(135deg,var(--green-deep) 0%,var(--green-mid) 100%);border-radius:20px;padding:2rem;color:white;display:flex;align-items:center;gap:1.5rem;position:relative;overflow:hidden;}
.profile-hero::before{content:'';position:absolute;right:-30px;top:-30px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.07);}
.profile-avatar-lg{width:80px;height:80px;border-radius:20px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.8rem;color:white;flex-shrink:0;overflow:hidden;border:3px solid rgba(255,255,255,.3);}
.profile-avatar-lg img{width:100%;height:100%;object-fit:cover;}
.profile-hero-name{font-family:'Instrument Serif',serif;font-size:1.6rem;margin-bottom:.25rem;position:relative;}
.profile-hero-sub{opacity:.8;font-size:.9rem;margin-bottom:.5rem;position:relative;}
.profile-hero-stats{display:flex;gap:1.5rem;margin-top:.75rem;position:relative;}
.hero-stat{text-align:center;}
.hero-stat-val{font-weight:700;font-size:1.1rem;}
.hero-stat-label{font-size:.7rem;opacity:.7;text-transform:uppercase;letter-spacing:.06em;}
.stars-lg{color:#f59e0b;font-size:.9rem;letter-spacing:.06rem;}
.section-card{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1.5rem;margin-bottom:1.25rem;}
.section-card-title{font-weight:700;font-size:.95rem;color:var(--charcoal);margin-bottom:1rem;padding-bottom:.75rem;border-bottom:1px solid var(--border);}
.skill-chip{display:inline-block;padding:5px 13px;border-radius:20px;font-size:.8rem;font-weight:600;background:var(--green-light);color:var(--green-deep);margin:3px;}
.portfolio-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(130px,1fr));gap:.75rem;}
.portfolio-item{aspect-ratio:1;border-radius:12px;background:var(--off-white);border:1.5px dashed var(--border);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.4rem;font-size:.7rem;color:var(--mist);cursor:pointer;transition:all .2s;overflow:hidden;position:relative;text-decoration:none;}
.portfolio-item:hover{border-color:var(--green-bright);background:var(--green-pale);}
.portfolio-item img{width:100%;height:100%;object-fit:cover;}
.portfolio-item-label{position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,.6);color:white;font-size:.7rem;padding:.3rem .5rem;text-align:center;}
.sidebar-card{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1.25rem;margin-bottom:1.25rem;position:sticky;top:80px;}
.sidebar-card-title{font-weight:700;font-size:.9rem;color:var(--charcoal);margin-bottom:.875rem;}
.info-row{display:flex;align-items:center;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid var(--border);}
.info-row:last-child{border-bottom:none;padding-bottom:0;}
.info-label{font-size:.78rem;color:var(--mist);}
.info-value{font-size:.85rem;font-weight:600;color:var(--charcoal);text-align:right;}
.badge-verified{display:inline-flex;align-items:center;gap:4px;background:var(--green-light);color:var(--green-deep);font-size:.72rem;font-weight:700;padding:3px 9px;border-radius:20px;}
</style>
@endpush

@section('content')

<div style="margin-bottom:1.25rem;">
    <a href="{{ route('freelancers.index') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:.85rem;color:var(--slate);text-decoration:none;font-weight:500;" onmouseover="this.style.color='var(--green-deep)'" onmouseout="this.style.color='var(--slate)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        Kembali ke Daftar Freelancer
    </a>
</div>

<div id="profileLoader" class="page-loader" style="min-height:60vh;"><div class="spinner"></div></div>

<div id="profileContent" style="display:none;">
    <div class="profile-wrap">

        {{-- Left: Main --}}
        <div>
            {{-- Hero --}}
            <div class="profile-hero" style="margin-bottom:1.25rem;">
                <div class="profile-avatar-lg" id="profAvatar">?</div>
                <div style="flex:1;min-width:0;">
                    <div class="profile-hero-name" id="profName">–</div>
                    <div class="profile-hero-sub" id="profUsername">@freelancer</div>
                    <div id="profStars" class="stars-lg"></div>
                    <div class="profile-hero-stats">
                        <div class="hero-stat">
                            <div class="hero-stat-val" id="profRating">–</div>
                            <div class="hero-stat-label">Rating</div>
                        </div>
                        <div class="hero-stat">
                            <div class="hero-stat-val" id="profJobs">–</div>
                            <div class="hero-stat-label">Proyek</div>
                        </div>
                        <div class="hero-stat">
                            <div class="hero-stat-val" id="profReviews">–</div>
                            <div class="hero-stat-label">Ulasan</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bio --}}
            <div class="section-card" id="bioCard" style="display:none;">
                <div class="section-card-title">Tentang Saya</div>
                <p id="profBio" style="font-size:.875rem;color:var(--slate);line-height:1.8;"></p>
            </div>

            {{-- Skills --}}
            <div class="section-card" id="skillsCard" style="display:none;">
                <div class="section-card-title">Keahlian</div>
                <div id="profSkills"></div>
            </div>

            {{-- Portfolio --}}
            <div class="section-card" id="portfolioCard" style="display:none;">
                <div class="section-card-title">Portofolio</div>
                <div class="portfolio-grid" id="profPortfolio"></div>
            </div>

            {{-- Open Tasks --}}
            <div class="section-card">
                <div class="section-card-title">Ketersediaan</div>
                <div id="profAvailability" style="font-size:.875rem;color:var(--slate);">Memuat...</div>
            </div>
        </div>

        {{-- Right: Sidebar --}}
        <div>
            {{-- Info card --}}
            <div class="sidebar-card">
                <div class="sidebar-card-title">Informasi</div>
                <div class="info-row">
                    <span class="info-label">Rate per Jam</span>
                    <span class="info-value" id="profRate">–</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Lokasi</span>
                    <span class="info-value" id="profLocation">–</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span class="info-value"><span class="badge badge-open" id="profStatusBadge">Aktif</span></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Bergabung</span>
                    <span class="info-value" id="profJoined">–</span>
                </div>
            </div>

            {{-- Actions --}}
            <div class="sidebar-card">
                <div class="sidebar-card-title">Hubungi Freelancer</div>
                <p style="font-size:.8rem;color:var(--mist);margin-bottom:1rem;line-height:1.6;">Diskusikan kebutuhan proyekmu langsung dengan freelancer ini.</p>
                <button class="btn btn-primary" style="width:100%;justify-content:center;" id="btnHireChat" onclick="startChat()">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    Mulai Percakapan
                </button>
                <div style="margin-top:.625rem;"></div>
                <a href="{{ route('tasks.create') }}" class="btn btn-outline" style="width:100%;justify-content:center;" id="btnPostForThis">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Pasang Proyek
                </a>
            </div>

            {{-- Report / share --}}
            <div class="sidebar-card">
                <div class="sidebar-card-title">Lainnya</div>
                <button onclick="shareProfile()" style="width:100%;padding:.6rem;border-radius:10px;border:1.5px solid var(--border);background:none;font-family:'DM Sans',sans-serif;font-size:.82rem;color:var(--slate);cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;transition:all .2s;" onmouseover="this.style.background='var(--off-white)'" onmouseout="this.style.background='none'">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg>
                    Bagikan Profil
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const FL_ID = {{ $freelancerId }};
let flUser = null;

SB.api('GET', '/freelancers/' + FL_ID).then(d => {
    const { user, profile } = d.data;
    flUser = user;
    renderProfile(user, profile);
    document.getElementById('profileLoader').style.display = 'none';
    document.getElementById('profileContent').style.display = 'block';
}).catch(() => {
    document.getElementById('profileLoader').innerHTML = `<div class="empty-state">
        <h3>Freelancer tidak ditemukan</h3>
        <p>Profil ini mungkin tidak tersedia atau sudah tidak aktif.</p>
        <a href="/freelancers" class="btn btn-primary">Lihat Freelancer Lain</a>
    </div>`;
});

function renderProfile(u, p) {
    document.title = (u.name || 'Freelancer') + ' — SkillBantuin';
    document.querySelector('.topbar-title').textContent = u.name || 'Profil Freelancer';

    // Avatar
    const avatarEl = document.getElementById('profAvatar');
    if (u.avatar) avatarEl.innerHTML = `<img src="${u.avatar}" alt="${u.name}">`;
    else avatarEl.textContent = (u.name || '?')[0].toUpperCase();

    // Basic info
    document.getElementById('profName').textContent     = u.name || '–';
    document.getElementById('profUsername').textContent = '@' + (u.username || 'freelancer');

    const rating = p.rating || 0;
    const stars  = '★'.repeat(Math.round(rating)) + '☆'.repeat(5 - Math.round(rating));
    document.getElementById('profStars').textContent   = stars;
    document.getElementById('profRating').textContent  = rating.toFixed(1);
    document.getElementById('profJobs').textContent    = p.completed_jobs || 0;
    document.getElementById('profReviews').textContent = p.total_reviews || 0;

    // Info sidebar
    document.getElementById('profRate').textContent     = p.hourly_rate ? 'Rp ' + fmtRp(p.hourly_rate) + '/jam' : 'Negosiasi';
    document.getElementById('profLocation').textContent = p.location || 'Indonesia';
    document.getElementById('profJoined').textContent   = u.created_at ? fmtDate(u.created_at) : '–';

    // Bio
    if (p.bio) {
        document.getElementById('bioCard').style.display   = 'block';
        document.getElementById('profBio').textContent     = p.bio;
    }

    // Skills
    if (p.skills?.length) {
        document.getElementById('skillsCard').style.display  = 'block';
        document.getElementById('profSkills').innerHTML      = p.skills.map(s => `<span class="skill-chip">${s}</span>`).join('');
    }

    // Portfolio
    if (p.portfolio?.length) {
        document.getElementById('portfolioCard').style.display = 'block';
        document.getElementById('profPortfolio').innerHTML = p.portfolio.map(item => {
            const isImg = /\.(jpg|jpeg|png|webp|gif)$/i.test(item.url || '');
            return `<a href="${item.url}" target="_blank" class="portfolio-item" title="${item.name || 'File'}">
                ${isImg
                    ? `<img src="${item.url}" alt="${item.name || 'Portfolio'}">`
                    : `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--mist)" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    <span>${(item.name || 'File').slice(0, 16)}</span>`}
                ${isImg ? `<div class="portfolio-item-label">${(item.name || 'File').slice(0, 20)}</div>` : ''}
            </a>`;
        }).join('');
    }

    // Availability
    document.getElementById('profAvailability').innerHTML = `
        <div style="display:flex;align-items:center;gap:.625rem;">
            <div style="width:10px;height:10px;border-radius:50%;background:var(--green-bright);flex-shrink:0;"></div>
            <span>Freelancer ini aktif dan menerima proyek baru.</span>
        </div>`;

    // Hide actions if viewing own profile
    const me = SB.user;
    if (me?.id === u.id) {
        document.getElementById('btnHireChat').textContent = 'Ini profil Anda';
        document.getElementById('btnHireChat').disabled = true;
        document.getElementById('btnPostForThis').style.display = 'none';
    }
}

function startChat() {
    if (!flUser) return;
    const me = SB.user;
    if (!me) return;

    const body = me.role === 'client'
        ? { freelancer_id: flUser.id }
        : { freelancer_id: me.id };

    SB.api('POST', '/chats', { freelancer_id: flUser.id }).then(d => {
        window.location.href = '/chat/' + d.data.id;
    }).catch(() => {
        SB.toast('Gagal membuka percakapan. Coba lagi.', 'error');
    });
}

function shareProfile() {
    const url = window.location.href;
    if (navigator.share) {
        navigator.share({ title: document.title, url });
    } else {
        navigator.clipboard.writeText(url).then(() => SB.toast('Link profil disalin!'));
    }
}

function fmtRp(n) { return n ? Number(n).toLocaleString('id-ID') : '0'; }
function fmtDate(d) { return d ? new Date(d).toLocaleDateString('id-ID', {month:'long', year:'numeric'}) : '–'; }
</script>
@endpush
