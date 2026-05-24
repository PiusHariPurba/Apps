@extends('layouts.dashboard')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@push('styles')
<style>
.profile-grid{display:grid;grid-template-columns:1fr 340px;gap:1.5rem;align-items:start;}
.profile-header-card{background:linear-gradient(135deg,var(--green-deep) 0%,var(--green-mid) 100%);border-radius:20px;padding:2rem;color:white;display:flex;align-items:center;gap:1.5rem;margin-bottom:1.25rem;position:relative;overflow:hidden;}
.profile-header-card::before{content:'';position:absolute;right:-30px;top:-30px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.07);}
.profile-header-card::after{content:'';position:absolute;right:60px;bottom:-50px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.04);}
.profile-avatar-wrap{position:relative;flex-shrink:0;z-index:1;}
.profile-avatar-xl{width:90px;height:90px;border-radius:22px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:2rem;color:white;overflow:hidden;border:3px solid rgba(255,255,255,.3);}
.profile-avatar-xl img{width:100%;height:100%;object-fit:cover;}
.avatar-edit-btn{position:absolute;bottom:-6px;right:-6px;width:28px;height:28px;border-radius:8px;background:var(--white);border:2px solid var(--green-light);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:transform .2s;z-index:2;}
.avatar-edit-btn:hover{transform:scale(1.1);}
.profile-header-info{flex:1;z-index:1;}
.profile-header-name{font-family:'Instrument Serif',serif;font-size:1.5rem;margin-bottom:.2rem;}
.profile-header-sub{opacity:.8;font-size:.875rem;margin-bottom:.75rem;}
.profile-header-badges{display:flex;gap:.5rem;flex-wrap:wrap;}
.header-badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:.7rem;font-weight:700;background:rgba(255,255,255,.18);color:white;}
.section-card{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1.5rem;margin-bottom:1.25rem;}
.section-card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;padding-bottom:.875rem;border-bottom:1px solid var(--border);}
.section-card-title{font-weight:700;font-size:.95rem;color:var(--charcoal);}
.edit-btn{display:inline-flex;align-items:center;gap:5px;font-size:.78rem;font-weight:600;color:var(--green-deep);background:var(--green-light);border:none;padding:.35rem .875rem;border-radius:20px;cursor:pointer;transition:all .2s;}
.edit-btn:hover{background:var(--green-mid);color:white;}
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
.info-item{}
.info-item-label{font-size:.72rem;color:var(--mist);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.25rem;}
.info-item-value{font-size:.9rem;font-weight:600;color:var(--charcoal);}
.skill-chip{display:inline-block;padding:5px 13px;border-radius:20px;font-size:.8rem;font-weight:600;background:var(--green-light);color:var(--green-deep);margin:3px;}
.portfolio-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(110px,1fr));gap:.75rem;}
.portfolio-thumb{aspect-ratio:1;border-radius:12px;overflow:hidden;background:var(--off-white);border:1.5px dashed var(--border);display:flex;flex-direction:column;align-items:center;justify-content:center;font-size:.7rem;color:var(--mist);cursor:pointer;text-decoration:none;transition:all .2s;position:relative;}
.portfolio-thumb:hover{border-color:var(--green-bright);}
.portfolio-thumb img{width:100%;height:100%;object-fit:cover;}
.portfolio-thumb-label{position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,.55);color:white;font-size:.65rem;padding:3px 5px;text-align:center;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.add-portfolio-btn{aspect-ratio:1;border-radius:12px;border:2px dashed var(--border);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.35rem;font-size:.72rem;font-weight:600;color:var(--mist);cursor:pointer;background:var(--off-white);transition:all .2s;}
.add-portfolio-btn:hover{border-color:var(--green-bright);color:var(--green-deep);background:var(--green-pale);}
.sidebar-sticky{position:sticky;top:80px;display:flex;flex-direction:column;gap:1rem;}
.quick-stat{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:1.25rem;display:flex;align-items:center;justify-content:space-between;}
.stat-num{font-size:1.5rem;font-weight:700;color:var(--green-deep);}
.stat-label{font-size:.75rem;color:var(--mist);}
.danger-zone{background:var(--white);border:1px solid #f5c6cb;border-radius:14px;padding:1.25rem;}
.danger-title{font-size:.8rem;font-weight:700;color:#c62828;margin-bottom:.625rem;}
</style>
@endpush

@section('content')

<div id="profileLoader" class="page-loader" style="min-height:50vh;"><div class="spinner"></div></div>

<div id="profileWrap" style="display:none;">

    {{-- Hero header --}}
    <div class="profile-header-card">
        <div class="profile-avatar-wrap">
            <div class="profile-avatar-xl" id="myAvatar">?</div>
            <label class="avatar-edit-btn" title="Ganti foto profil" for="avatarInput">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--green-deep)" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            </label>
            <input type="file" id="avatarInput" accept="image/*" style="display:none" onchange="uploadAvatar(this)">
        </div>
        <div class="profile-header-info">
            <div class="profile-header-name" id="myName">Memuat...</div>
            <div class="profile-header-sub" id="myEmail">–</div>
            <div class="profile-header-badges">
                <span class="header-badge" id="myRoleBadge">–</span>
                <span class="header-badge" id="myVerifiedBadge" style="display:none;">✓ Terverifikasi</span>
                <span class="header-badge" id="myJoinedBadge">–</span>
            </div>
        </div>
    </div>

    <div class="profile-grid">
        <div>
            {{-- Info akun --}}
            <div class="section-card">
                <div class="section-card-header">
                    <span class="section-card-title">Informasi Akun</span>
                    <button class="edit-btn" onclick="openEditModal('account')">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit
                    </button>
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-item-label">Nama Lengkap</div>
                        <div class="info-item-value" id="infoName">–</div>
                    </div>
                    <div class="info-item">
                        <div class="info-item-label">Username</div>
                        <div class="info-item-value" id="infoUsername">–</div>
                    </div>
                    <div class="info-item">
                        <div class="info-item-label">Email</div>
                        <div class="info-item-value" id="infoEmail">–</div>
                    </div>
                    <div class="info-item">
                        <div class="info-item-label">Nomor HP</div>
                        <div class="info-item-value" id="infoPhone">–</div>
                    </div>
                </div>
            </div>

            {{-- Freelancer profile section --}}
            <div id="freelancerSection" style="display:none;">
                <div class="section-card">
                    <div class="section-card-header">
                        <span class="section-card-title">Profil Freelancer</span>
                        <button class="edit-btn" onclick="openEditModal('freelancer')">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Edit
                        </button>
                    </div>
                    <div class="form-group" style="margin-bottom:1rem;">
                        <div class="info-item-label" style="margin-bottom:.375rem;">Bio</div>
                        <div id="infoBio" style="font-size:.875rem;color:var(--slate);line-height:1.7;white-space:pre-wrap;">–</div>
                    </div>
                    <div class="info-grid" style="margin-bottom:1rem;">
                        <div class="info-item">
                            <div class="info-item-label">Lokasi</div>
                            <div class="info-item-value" id="infoLocation">–</div>
                        </div>
                        <div class="info-item">
                            <div class="info-item-label">Rate per Jam</div>
                            <div class="info-item-value" id="infoRate">–</div>
                        </div>
                    </div>
                    <div>
                        <div class="info-item-label" style="margin-bottom:.5rem;">Keahlian</div>
                        <div id="infoSkills"><span style="color:var(--mist);font-size:.85rem;">Belum ada keahlian ditambahkan.</span></div>
                    </div>
                </div>

                {{-- Portfolio --}}
                <div class="section-card">
                    <div class="section-card-header">
                        <span class="section-card-title">Portofolio</span>
                        <label class="edit-btn" for="portfolioInput" style="cursor:pointer;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            Upload
                        </label>
                        <input type="file" id="portfolioInput" accept="image/*,.pdf,.doc,.docx" style="display:none" onchange="uploadPortfolio(this)">
                    </div>
                    <div class="portfolio-grid" id="portfolioGrid">
                        <div class="add-portfolio-btn" onclick="document.getElementById('portfolioInput').click()">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            <span>Tambah</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Keamanan --}}
            <div class="section-card">
                <div class="section-card-header">
                    <span class="section-card-title">Keamanan</span>
                </div>
                <div style="display:flex;flex-direction:column;gap:.75rem;">
                    <button class="btn btn-outline btn-sm" onclick="openEditModal('password')" style="align-self:flex-start;display:inline-flex;align-items:center;gap:6px;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        Ganti Password
                    </button>
                    <p style="font-size:.78rem;color:var(--mist);">Gunakan password yang kuat dan unik untuk menjaga keamanan akun.</p>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="sidebar-sticky">
            <div class="section-card">
                <div class="section-card-title" style="margin-bottom:1rem;">Statistik Akun</div>
                <div style="display:flex;flex-direction:column;gap:.75rem;">
                    @foreach([
                        ['Proyek Dibuat','statTasks'],
                        ['Proyek Selesai','statDone'],
                        ['Penawaran Terkirim','statOffers'],
                        ['Ulasan Diterima','statReviews'],
                    ] as [$label,$id])
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:.5rem 0;border-bottom:1px solid var(--border);">
                        <span style="font-size:.82rem;color:var(--mist);">{{ $label }}</span>
                        <span style="font-weight:700;color:var(--charcoal);" id="{{ $id }}">–</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="danger-zone">
                <div class="danger-title">⚠ Zona Berbahaya</div>
                <p style="font-size:.78rem;color:var(--slate);margin-bottom:.875rem;line-height:1.6;">Keluar dari semua perangkat dan hapus semua token akses aktif.</p>
                <button onclick="doLogout()" style="width:100%;padding:.6rem;border-radius:10px;border:1.5px solid #f5c6cb;background:none;font-family:'DM Sans',sans-serif;font-size:.82rem;font-weight:600;color:#c62828;cursor:pointer;transition:all .2s;" onmouseover="this.style.background='#fdecea'" onmouseout="this.style.background='none'">
                    Keluar dari Semua Perangkat
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal: Edit Akun / Freelancer / Password --}}
<div class="modal-overlay" id="editModal" onclick="if(event.target===this)closeEditModal()">
    <div class="modal" style="max-width:520px;">
        <div class="modal-header">
            <span class="modal-title" id="editModalTitle">Edit</span>
            <button class="modal-close" onclick="closeEditModal()">✕</button>
        </div>
        <div class="modal-body" id="editModalBody"></div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeEditModal()">Batal</button>
            <button class="btn btn-primary" id="editModalSave" onclick="saveEdit()">Simpan</button>
        </div>
    </div>
</div>

@push('modals')
@endpush

@endsection

@push('scripts')
<script>
let myUser    = null;
let myProfile = null;
let editMode  = '';

// ── Load profile ───────────────────────────────────────────────────────────
SB.api('GET', '/user').then(d => {
    myUser = d.user;
    renderProfile(myUser);
    if (myUser.role === 'freelancer') {
        document.getElementById('freelancerSection').style.display = 'block';
        return SB.api('GET', '/freelancers/' + myUser.id).then(d2 => {
            myProfile = d2.data.profile;
            renderFreelancerProfile(myProfile);
        });
    }
}).finally(() => {
    document.getElementById('profileLoader').style.display = 'none';
    document.getElementById('profileWrap').style.display   = 'block';
}).catch(() => {
    document.getElementById('profileLoader').innerHTML = '<div class="empty-state"><p>Gagal memuat profil. Coba refresh.</p></div>';
});

// ── Render user info ───────────────────────────────────────────────────────
function renderProfile(u) {
    document.title = u.name + ' — Profil Saya';

    const initial  = (u.name || '?')[0].toUpperCase();
    const avatarEl = document.getElementById('myAvatar');
    if (u.avatar) avatarEl.innerHTML = `<img src="${u.avatar}" alt="${u.name}">`;
    else avatarEl.textContent = initial;

    document.getElementById('myName').textContent        = u.name || '–';
    document.getElementById('myEmail').textContent       = u.email || '–';
    document.getElementById('myRoleBadge').textContent   = u.role === 'freelancer' ? '🎨 Freelancer' : '💼 Client';
    document.getElementById('myJoinedBadge').textContent = 'Bergabung ' + fmtDate(u.created_at);
    if (u.verified) document.getElementById('myVerifiedBadge').style.display = 'inline-flex';

    document.getElementById('infoName').textContent     = u.name || '–';
    document.getElementById('infoUsername').textContent = '@' + (u.username || '–');
    document.getElementById('infoEmail').textContent    = u.email || '–';
    document.getElementById('infoPhone').textContent    = u.phone_number || 'Belum diisi';

    // Stats placeholder
    document.getElementById('statTasks').textContent   = '–';
    document.getElementById('statDone').textContent    = '–';
    document.getElementById('statOffers').textContent  = '–';
    document.getElementById('statReviews').textContent = '–';

    SB.api('GET', '/tasks?per_page=1').then(d => {
        document.getElementById('statTasks').textContent = d.data?.total || 0;
    }).catch(() => {});
}

// ── Render freelancer profile ──────────────────────────────────────────────
function renderFreelancerProfile(p) {
    if (!p) return;
    document.getElementById('infoBio').textContent      = p.bio || 'Belum ada bio.';
    document.getElementById('infoLocation').textContent = p.location || 'Belum diisi';
    document.getElementById('infoRate').textContent     = p.hourly_rate ? 'Rp ' + fmtRp(p.hourly_rate) + '/jam' : 'Belum diisi';

    const skillsEl = document.getElementById('infoSkills');
    if (p.skills?.length) {
        skillsEl.innerHTML = p.skills.map(s => `<span class="skill-chip">${s}</span>`).join('');
    }

    renderPortfolio(p.portfolio || []);
    document.getElementById('statDone').textContent    = p.completed_jobs || 0;
    document.getElementById('statReviews').textContent = p.total_reviews || 0;
}

// ── Render portfolio ───────────────────────────────────────────────────────
function renderPortfolio(items) {
    const grid = document.getElementById('portfolioGrid');
    const addBtn = `<div class="add-portfolio-btn" onclick="document.getElementById('portfolioInput').click()">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        <span>Tambah</span>
    </div>`;

    if (!items.length) { grid.innerHTML = addBtn; return; }

    grid.innerHTML = items.map(item => {
        const isImg = /\.(jpg|jpeg|png|webp|gif)$/i.test(item.url || '');
        return `<a href="${item.url}" target="_blank" class="portfolio-thumb">
            ${isImg
                ? `<img src="${item.url}" alt="${item.name || 'Portfolio'}">`
                : `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--mist)" stroke-width="1.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>`}
            <div class="portfolio-thumb-label">${(item.name || 'File').slice(0, 18)}</div>
        </a>`;
    }).join('') + addBtn;
}

// ── Upload avatar ──────────────────────────────────────────────────────────
function uploadAvatar(input) {
    const file = input.files[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('file', file);
    fd.append('type', 'avatar');
    SB.toast('Mengupload foto...');
    fetch('/api/upload', {
        method:  'POST',
        headers: { 'Authorization': 'Bearer ' + SB.token, 'Accept': 'application/json' },
        body:    fd,
    }).then(r => r.json()).then(d => {
        if (!d.success) throw new Error(d.message);
        const u = SB.user;
        u.avatar = d.data.url;
        localStorage.setItem('sb_user', JSON.stringify(u));
        const el = document.getElementById('myAvatar');
        el.innerHTML = `<img src="${d.data.url}" alt="Avatar">`;
        document.getElementById('sidebarAvatar').innerHTML = `<img src="${d.data.url}" alt="Avatar">`;
        SB.toast('Foto profil berhasil diperbarui!');
    }).catch(e => SB.toast(e.message || 'Gagal upload foto.', 'error'));
}

// ── Upload portfolio ───────────────────────────────────────────────────────
function uploadPortfolio(input) {
    const file = input.files[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('file', file);
    fd.append('type', 'portfolio');
    SB.toast('Mengupload portofolio...');
    fetch('/api/upload', {
        method:  'POST',
        headers: { 'Authorization': 'Bearer ' + SB.token, 'Accept': 'application/json' },
        body:    fd,
    }).then(r => r.json()).then(d => {
        if (!d.success) throw new Error(d.message);
        SB.toast('Portofolio berhasil ditambahkan!');
        // Reload profile to get updated portfolio
        SB.api('GET', '/freelancers/' + myUser.id).then(d2 => {
            myProfile = d2.data.profile;
            renderPortfolio(myProfile.portfolio || []);
        });
    }).catch(e => SB.toast(e.message || 'Gagal upload portofolio.', 'error'));
}

// ── Edit modals ────────────────────────────────────────────────────────────
function openEditModal(mode) {
    editMode = mode;
    const modal = document.getElementById('editModal');
    const body  = document.getElementById('editModalBody');
    const title = document.getElementById('editModalTitle');

    if (mode === 'account') {
        title.textContent = 'Edit Informasi Akun';
        const u = myUser || {};
        body.innerHTML = `
            <div class="form-group"><label class="form-label">Nama Lengkap *</label>
                <input type="text" class="form-control" id="eName" value="${u.name || ''}" maxlength="100"></div>
            <div class="form-group"><label class="form-label">Username *</label>
                <input type="text" class="form-control" id="eUsername" value="${u.username || ''}" maxlength="50"></div>
            <div class="form-group"><label class="form-label">Nomor HP</label>
                <input type="tel" class="form-control" id="ePhone" value="${u.phone_number || ''}" placeholder="cth. 08123456789"></div>
            <span class="form-error" id="eErrAccount"></span>`;

    } else if (mode === 'freelancer') {
        title.textContent = 'Edit Profil Freelancer';
        const p = myProfile || {};
        const skills = (p.skills || []).join(', ');
        body.innerHTML = `
            <div class="form-group"><label class="form-label">Bio</label>
                <textarea class="form-control" id="eBio" rows="4" maxlength="1000" placeholder="Ceritakan tentang dirimu, pengalamanmu, dan keahlianmu...">${p.bio || ''}</textarea></div>
            <div class="form-group"><label class="form-label">Lokasi</label>
                <input type="text" class="form-control" id="eLocation" value="${p.location || ''}" placeholder="cth. Surabaya, Jawa Timur"></div>
            <div class="form-group"><label class="form-label">Rate per Jam (Rp)</label>
                <input type="number" class="form-control" id="eRate" value="${p.hourly_rate || ''}" placeholder="cth. 75000" min="0"></div>
            <div class="form-group"><label class="form-label">Keahlian (pisahkan dengan koma)</label>
                <input type="text" class="form-control" id="eSkills" value="${skills}" placeholder="cth. Figma, Illustrator, Photoshop"></div>
            <span class="form-error" id="eErrFreelancer"></span>`;

    } else if (mode === 'password') {
        title.textContent = 'Ganti Password';
        body.innerHTML = `
            <div class="form-group"><label class="form-label">Password Saat Ini *</label>
                <input type="password" class="form-control" id="eOldPass" placeholder="••••••••"></div>
            <div class="form-group"><label class="form-label">Password Baru *</label>
                <input type="password" class="form-control" id="eNewPass" placeholder="min. 8 karakter, huruf besar & angka"></div>
            <div class="form-group"><label class="form-label">Konfirmasi Password Baru *</label>
                <input type="password" class="form-control" id="eConfirmPass" placeholder="••••••••"></div>
            <span class="form-error" id="eErrPass"></span>`;
    }

    modal.classList.add('open');
}

function closeEditModal() {
    document.getElementById('editModal').classList.remove('open');
}

// ── Save edit ──────────────────────────────────────────────────────────────
function saveEdit() {
    const btn = document.getElementById('editModalSave');
    btn.disabled = true;
    btn.textContent = 'Menyimpan...';

    const reset = () => { btn.disabled = false; btn.textContent = 'Simpan'; };

    if (editMode === 'account') {
        const name     = document.getElementById('eName').value.trim();
        const username = document.getElementById('eUsername').value.trim();
        const phone    = document.getElementById('ePhone').value.trim();
        if (!name) { document.getElementById('eErrAccount').textContent = 'Nama tidak boleh kosong.'; reset(); return; }

        SB.api('PUT', '/user', { name, username, phone_number: phone })
            .then(d => {
                myUser = { ...myUser, name, username, phone_number: phone };
                localStorage.setItem('sb_user', JSON.stringify(myUser));
                renderProfile(myUser);
                closeEditModal();
                SB.toast('Informasi akun diperbarui!');
            }).catch(e => { document.getElementById('eErrAccount').textContent = e.message || 'Gagal menyimpan.'; reset(); });

    } else if (editMode === 'freelancer') {
        const bio      = document.getElementById('eBio').value.trim();
        const location = document.getElementById('eLocation').value.trim();
        const rate     = parseFloat(document.getElementById('eRate').value) || null;
        const skillRaw = document.getElementById('eSkills').value;
        const skills   = skillRaw.split(',').map(s => s.trim()).filter(Boolean);

        SB.api('PUT', '/freelancers/profile', { bio, location, hourly_rate: rate, skills })
            .then(d => {
                myProfile = { ...myProfile, bio, location, hourly_rate: rate, skills };
                renderFreelancerProfile(myProfile);
                closeEditModal();
                SB.toast('Profil freelancer diperbarui!');
            }).catch(e => { document.getElementById('eErrFreelancer').textContent = e.message || 'Gagal menyimpan.'; reset(); });

    } else if (editMode === 'password') {
        const oldPass     = document.getElementById('eOldPass').value;
        const newPass     = document.getElementById('eNewPass').value;
        const confirmPass = document.getElementById('eConfirmPass').value;

        if (newPass.length < 8)          { document.getElementById('eErrPass').textContent = 'Password baru minimal 8 karakter.'; reset(); return; }
        if (newPass !== confirmPass)      { document.getElementById('eErrPass').textContent = 'Konfirmasi password tidak cocok.'; reset(); return; }
        if (!/[A-Z]/.test(newPass))      { document.getElementById('eErrPass').textContent = 'Password harus mengandung minimal satu huruf besar.'; reset(); return; }
        if (!/[0-9]/.test(newPass))      { document.getElementById('eErrPass').textContent = 'Password harus mengandung minimal satu angka.'; reset(); return; }

        SB.api('PUT', '/user/password', { current_password: oldPass, password: newPass, password_confirmation: confirmPass })
            .then(() => { closeEditModal(); SB.toast('Password berhasil diperbarui!'); })
            .catch(e => { document.getElementById('eErrPass').textContent = e.message || 'Gagal mengganti password.'; reset(); });
    }
}

function fmtRp(n)   { return n ? Number(n).toLocaleString('id-ID') : '0'; }
function fmtDate(d) { return d ? new Date(d).toLocaleDateString('id-ID', { month:'long', year:'numeric' }) : '–'; }
</script>
@endpush
