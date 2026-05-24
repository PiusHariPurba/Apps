@extends('layouts.dashboard')
@section('title', 'Detail Proyek')
@section('page-title', 'Detail Proyek')

@push('styles')
<style>
.detail-wrap{display:grid;grid-template-columns:1fr 340px;gap:1.5rem;align-items:start;}
.detail-main{display:flex;flex-direction:column;gap:1.25rem;}
.detail-hero{background:linear-gradient(135deg,var(--green-deep) 0%,var(--green-mid) 100%);border-radius:20px;padding:2rem;color:white;position:relative;overflow:hidden;}
.detail-hero::before{content:'';position:absolute;right:-40px;top:-40px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,.06);}
.detail-hero::after{content:'';position:absolute;right:60px;bottom:-60px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.04);}
.hero-cat{display:inline-block;background:rgba(255,255,255,.2);color:white;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;padding:3px 10px;border-radius:20px;margin-bottom:.875rem;}
.hero-title{font-family:'Instrument Serif',serif;font-size:1.8rem;line-height:1.2;margin-bottom:.75rem;position:relative;}
.hero-desc{font-size:.875rem;line-height:1.7;opacity:.85;position:relative;}
.detail-metrics{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;}
.metric-card{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:1rem;}
.metric-label{font-size:.72rem;color:var(--mist);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.25rem;}
.metric-value{font-size:1.1rem;font-weight:700;color:var(--charcoal);}
.section-heading{font-weight:700;font-size:.95rem;color:var(--charcoal);margin-bottom:.75rem;}
.skill-tag{display:inline-block;padding:4px 12px;border-radius:20px;font-size:.78rem;font-weight:600;background:var(--green-light);color:var(--green-deep);margin:3px;}
.detail-sidebar{display:flex;flex-direction:column;gap:1.25rem;position:sticky;top:80px;}
.client-card{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1.25rem;}
.client-avatar{width:48px;height:48px;border-radius:14px;background:var(--green-light);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.1rem;color:var(--green-deep);overflow:hidden;flex-shrink:0;}
.client-avatar img{width:100%;height:100%;object-fit:cover;}
.offer-card{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1.25rem;transition:border-color .2s;}
.offer-card:hover{border-color:var(--green-bright);}
.offer-card.offer-top{border-color:var(--green-bright);background:var(--green-pale);}
.offer-card.offer-accepted{border-color:var(--green-deep);}
.offer-fl-avatar{width:40px;height:40px;border-radius:12px;background:var(--green-light);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--green-deep);flex-shrink:0;overflow:hidden;}
.offer-fl-avatar img{width:100%;height:100%;object-fit:cover;}
.stars{color:#f59e0b;font-size:.75rem;}
.offer-actions{display:flex;gap:.5rem;margin-top:.875rem;}
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.45);backdrop-filter:blur(4px);z-index:500;display:flex;align-items:center;justify-content:center;padding:1rem;}
</style>
@endpush

@section('content')

{{-- Back button --}}
<div style="margin-bottom:1.25rem;">
    <a href="{{ route('tasks.index') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:.85rem;color:var(--slate);text-decoration:none;font-weight:500;" onmouseover="this.style.color='var(--green-deep)'" onmouseout="this.style.color='var(--slate)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
        Kembali ke Daftar Proyek
    </a>
</div>

<div id="pageLoader" class="page-loader" style="min-height:60vh;"><div class="spinner"></div></div>

<div class="detail-wrap" id="detailContent" style="display:none;">

    {{-- Left: Main content --}}
    <div class="detail-main">

        {{-- Hero --}}
        <div class="detail-hero">
            <span class="hero-cat" id="dCat">–</span>
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;">
                <h1 class="hero-title" id="dTitle">Memuat...</h1>
                <span class="badge" id="dStatus" style="background:rgba(255,255,255,.2);color:white;white-space:nowrap;flex-shrink:0;margin-top:.25rem;"></span>
            </div>
            <p class="hero-desc" id="dDesc"></p>
        </div>

        {{-- Metrics --}}
        <div class="detail-metrics">
            <div class="metric-card">
                <div class="metric-label">Budget</div>
                <div class="metric-value" id="dBudget">–</div>
            </div>
            <div class="metric-card">
                <div class="metric-label">Deadline</div>
                <div class="metric-value" id="dDeadline">–</div>
            </div>
            <div class="metric-card">
                <div class="metric-label">Penawaran Masuk</div>
                <div class="metric-value" id="dOfferCount">–</div>
            </div>
        </div>

        {{-- Skills required --}}
        <div class="card card-body" id="dSkillsWrap" style="display:none;">
            <div class="section-heading">Keahlian yang Dibutuhkan</div>
            <div id="dSkills"></div>
        </div>

        {{-- Description full --}}
        <div class="card card-body">
            <div class="section-heading">Deskripsi Lengkap</div>
            <div id="dDescFull" style="font-size:.875rem;color:var(--slate);line-height:1.8;white-space:pre-wrap;"></div>
        </div>

        {{-- Offers section (visible to task owner client or everyone) --}}
        <div class="card" id="offersSection" style="display:none;">
            <div class="card-header" id="offersHeader">
                <span class="card-title">Daftar Penawaran</span>
            </div>
            <div id="offersList" style="padding:1.25rem;display:flex;flex-direction:column;gap:.875rem;">
                <div class="page-loader"><div class="spinner"></div></div>
            </div>
        </div>

    </div>

    {{-- Right: Sidebar --}}
    <div class="detail-sidebar">

        {{-- Client info --}}
        <div class="client-card">
            <div class="section-heading">Dipasang oleh</div>
            <div style="display:flex;align-items:center;gap:.875rem;">
                <div class="client-avatar" id="clientAvatar">?</div>
                <div>
                    <div style="font-weight:700;font-size:.95rem;color:var(--charcoal);" id="clientName">–</div>
                    <div style="font-size:.78rem;color:var(--mist);" id="clientMeta">Client</div>
                </div>
            </div>
            <div style="margin-top:.875rem;padding-top:.875rem;border-top:1px solid var(--border);">
                <div style="font-size:.78rem;color:var(--mist);margin-bottom:.3rem;">Diposting</div>
                <div style="font-size:.875rem;font-weight:600;color:var(--charcoal);" id="dPosted">–</div>
            </div>
            <button id="btnContactClient" class="btn btn-outline" style="width:100%;justify-content:center;margin-top:.875rem;display:none;" onclick="openChat()">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                Hubungi Client
            </button>
        </div>

        {{-- Action card (freelancer: offer form; client: manage) --}}
        <div class="card card-body" id="actionCard">
            <div id="actionCardContent">
                <div class="page-loader"><div class="spinner"></div></div>
            </div>
        </div>

    </div>
</div>

{{-- Offer Modal (Freelancer) --}}
<div id="offerModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);backdrop-filter:blur(4px);z-index:500;align-items:center;justify-content:center;padding:1rem;">
    <div class="modal" style="max-width:500px;">
        <div class="modal-header">
            <span class="modal-title">Ajukan Penawaran</span>
            <button class="modal-close" onclick="closeOfferModal()">✕</button>
        </div>
        <div class="modal-body">
            <div class="form-group">
                <label class="form-label">Harga Penawaran (Rp) *</label>
                <input type="number" class="form-control" id="offerPrice" placeholder="cth. 150000" min="1000">
                <span class="form-error" id="errPrice"></span>
            </div>
            <div class="form-group">
                <label class="form-label">Estimasi Durasi (hari) *</label>
                <input type="number" class="form-control" id="offerDuration" placeholder="cth. 3" min="1" max="365">
                <span class="form-error" id="errDuration"></span>
            </div>
            <div class="form-group">
                <label class="form-label">Cover Letter / Pesan *</label>
                <textarea class="form-control" id="offerMessage" rows="5" placeholder="Ceritakan pengalamanmu, kenapa kamu cocok untuk proyek ini, dan rencana pengerjaanmu..."></textarea>
                <span class="form-error" id="errMessage"></span>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="closeOfferModal()">Batal</button>
            <button class="btn btn-primary" id="btnSubmitOffer" onclick="submitOffer()">Kirim Penawaran</button>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const TASK_ID = {{ $taskId }};
let taskData = null;

// Load task detail
SB.api('GET', '/tasks/' + TASK_ID).then(d => {
    taskData = d.data;
    renderTask(d.data);
    document.getElementById('pageLoader').style.display = 'none';
    document.getElementById('detailContent').style.display = 'grid';
}).catch(() => {
    document.getElementById('pageLoader').innerHTML = '<div class="empty-state"><h3>Proyek tidak ditemukan</h3><p>Proyek ini mungkin sudah dihapus atau tidak tersedia.</p><a href="/tasks" class="btn btn-primary">Kembali</a></div>';
});

function renderTask(t) {
    document.title = t.title + ' — SkillBantuin';
    document.querySelector('.topbar-title').textContent = t.title;

    // Hero
    document.getElementById('dCat').textContent       = t.category || 'Umum';
    document.getElementById('dTitle').textContent     = t.title;
    document.getElementById('dDesc').textContent      = (t.description || '').substring(0, 200) + (t.description?.length > 200 ? '…' : '');
    document.getElementById('dDescFull').textContent  = t.description || '';
    document.getElementById('dStatus').textContent    = statusLabel(t.status);

    // Metrics
    const budgetText = t.budget_min || t.budget_max
        ? 'Rp ' + fmtRp(t.budget_min) + (t.budget_max ? '–' + fmtRp(t.budget_max) : '+')
        : 'Negosiasi';
    document.getElementById('dBudget').textContent    = budgetText;
    document.getElementById('dDeadline').textContent  = t.deadline ? fmtDate(t.deadline) : 'Fleksibel';
    document.getElementById('dOfferCount').textContent = (t.offers?.length ?? t.offers_count ?? 0) + ' penawaran';
    document.getElementById('dPosted').textContent    = fmtDate(t.created_at);

    // Skills
    if (t.required_skills?.length) {
        document.getElementById('dSkillsWrap').style.display = 'block';
        document.getElementById('dSkills').innerHTML = t.required_skills.map(s => `<span class="skill-tag">${s}</span>`).join('');
    }

    // Client
    const cl = t.client;
    if (cl) {
        const initial = (cl.name || '?')[0].toUpperCase();
        const avatarEl = document.getElementById('clientAvatar');
        if (cl.avatar) avatarEl.innerHTML = `<img src="${cl.avatar}" alt="${cl.name}">`;
        else avatarEl.textContent = initial;
        document.getElementById('clientName').textContent = cl.name || 'Client';
        document.getElementById('clientMeta').textContent = '@' + (cl.username || 'client');
    }

    // Render role-based action
    renderActionCard(t);
}

function renderActionCard(t) {
    const u = SB.user;
    if (!u) return;
    const isOwner = u.role === 'client' && t.client?.id === u.id;
    const isFreelancer = u.role === 'freelancer';

    const actionEl = document.getElementById('actionCardContent');

    if (isOwner) {
        // Client owner: show manage options
        document.getElementById('offersSection').style.display = 'block';
        document.getElementById('offersHeader').innerHTML = `
            <span class="card-title">Penawaran Masuk</span>
            <span class="badge badge-open">${t.offers?.length || 0} total</span>`;
        loadOffers(t.id);

        actionEl.innerHTML = `
            <div class="section-heading">Kelola Proyek</div>
            <div style="display:flex;flex-direction:column;gap:.5rem;">
                ${t.status === 'open' ? `
                <a href="/tasks/${t.id}/edit" class="btn btn-outline" style="justify-content:center;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit Proyek
                </a>
                <button class="btn" style="justify-content:center;background:#fdecea;color:#c62828;border:1.5px solid #f5c6cb;" onclick="confirmDelete(${t.id})">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                    Hapus Proyek
                </button>` : `<div style="font-size:.875rem;color:var(--mist);text-align:center;padding:.5rem 0;">Proyek ini sudah tidak aktif.</div>`}
            </div>`;

        if (t.status === 'in_progress') {
            document.getElementById('btnContactClient').style.display = 'flex';
        }

    } else if (isFreelancer) {
        // Check if already offered
        const myOffer = (t.offers || []).find(o => o.freelancer_id === u.id);
        document.getElementById('btnContactClient').style.display = 'flex';

        if (t.status !== 'open') {
            actionEl.innerHTML = `<div class="empty-state" style="padding:1.5rem 0;">
                <h3>Proyek Ditutup</h3>
                <p>Proyek ini sudah tidak menerima penawaran.</p>
            </div>`;
        } else if (myOffer) {
            actionEl.innerHTML = `
                <div class="section-heading">Penawaran Saya</div>
                <div style="background:var(--green-pale);border-radius:12px;padding:1rem;margin-bottom:.875rem;">
                    <div style="font-size:.78rem;color:var(--mist);margin-bottom:.25rem;">Harga ditawar</div>
                    <div style="font-weight:700;font-size:1.1rem;color:var(--green-deep);">Rp ${fmtRp(myOffer.price)}</div>
                    <div style="font-size:.8rem;color:var(--slate);margin-top:.25rem;">Durasi: ${myOffer.duration_days} hari</div>
                </div>
                <div style="padding:.75rem;background:var(--off-white);border-radius:10px;font-size:.82rem;color:var(--slate);line-height:1.6;margin-bottom:.875rem;">
                    "${myOffer.cover_letter}"
                </div>
                <span class="badge badge-${myOffer.status}" style="display:block;text-align:center;padding:.5rem;">${offerStatusLabel(myOffer.status)}</span>`;
        } else {
            actionEl.innerHTML = `
                <div class="section-heading">Tertarik dengan proyek ini?</div>
                <p style="font-size:.82rem;color:var(--mist);margin-bottom:1rem;line-height:1.6;">Kirim penawaran terbaikmu. Client akan meninjau dan menghubungimu jika cocok.</p>
                <button class="btn btn-primary" style="width:100%;justify-content:center;padding:.75rem;" onclick="openOfferModal()">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 2L11 13"/><path d="M22 2L15 22 11 13 2 9l20-7z"/></svg>
                    Ajukan Penawaran
                </button>`;
        }
    } else {
        // Client browsing others' tasks
        document.getElementById('btnContactClient').style.display = 'flex';
        actionEl.innerHTML = `<div style="font-size:.82rem;color:var(--mist);text-align:center;padding:.5rem 0;">Login sebagai freelancer untuk mengirim penawaran.</div>`;
    }
}

// ── Load offers (client view) ──────────────────────────────────────────────
function loadOffers(taskId) {
    SB.api('GET', '/tasks/' + taskId + '/offers').then(d => {
        const offers = d.data || [];
        const listEl = document.getElementById('offersList');
        document.getElementById('dOfferCount').textContent = offers.length + ' penawaran';

        if (!offers.length) {
            listEl.innerHTML = '<div class="empty-state" style="padding:1rem 0;"><h3>Belum ada penawaran</h3><p>Tunggu freelancer mengirimkan penawaran mereka.</p></div>';
            return;
        }

        listEl.innerHTML = offers.map((o, i) => {
            const fl = o.freelancer || {};
            const fp = fl.freelancer_profile || {};
            const name = fl.name || 'Freelancer';
            const initial = name[0].toUpperCase();
            const rating = fp.rating || 0;
            const stars = '★'.repeat(Math.round(rating)) + '☆'.repeat(5 - Math.round(rating));
            const isTop = i === 0;

            return `<div class="offer-card ${isTop ? 'offer-top' : ''} ${o.status === 'accepted' ? 'offer-accepted' : ''}">
                ${isTop ? '<div style="font-size:.7rem;font-weight:700;color:var(--green-deep);margin-bottom:.5rem;">⭐ PENAWARAN TERBAIK</div>' : ''}
                <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.875rem;">
                    <a href="/freelancers/${fl.id}" class="offer-fl-avatar" style="text-decoration:none;">
                        ${fl.avatar ? `<img src="${fl.avatar}" alt="${name}">` : initial}
                    </a>
                    <div style="flex:1;">
                        <a href="/freelancers/${fl.id}" style="font-weight:700;font-size:.9rem;color:var(--charcoal);text-decoration:none;">${name}</a>
                        <div style="font-size:.75rem;color:var(--mist);">${(fp.skills || []).slice(0,2).join(', ') || 'Freelancer'}</div>
                        <div class="stars">${stars} <span style="color:var(--mist);font-size:.72rem;">${rating.toFixed(1)} · ${fp.completed_jobs || 0} proyek</span></div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-weight:700;color:var(--green-deep);font-size:.95rem;">Rp ${fmtRp(o.price)}</div>
                        <div style="font-size:.75rem;color:var(--mist);">${o.duration_days} hari</div>
                    </div>
                </div>
                <div style="background:var(--off-white);border-radius:10px;padding:.75rem;font-size:.82rem;color:var(--slate);line-height:1.6;margin-bottom:.75rem;">
                    "${o.cover_letter}"
                </div>
                ${o.status === 'pending' ? `
                <div class="offer-actions">
                    <button class="btn btn-primary btn-sm" style="flex:1;justify-content:center;" onclick="acceptOffer(${taskData.id}, ${o.id}, '${name}')">
                        ✓ Terima
                    </button>
                    <button class="btn btn-sm" style="flex:1;justify-content:center;background:#fdecea;color:#c62828;border:1.5px solid #f5c6cb;" onclick="rejectOffer(${taskData.id}, ${o.id})">
                        ✕ Tolak
                    </button>
                    <a href="/chat" class="btn btn-outline btn-sm" style="justify-content:center;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        Chat
                    </a>
                </div>` : `<span class="badge badge-${o.status}" style="display:block;text-align:center;padding:.5rem;">${offerStatusLabel(o.status)}</span>`}
            </div>`;
        }).join('');
    }).catch(() => {
        document.getElementById('offersList').innerHTML = '<div class="empty-state"><p>Gagal memuat penawaran.</p></div>';
    });
}

// ── Accept / Reject offer ──────────────────────────────────────────────────
function acceptOffer(taskId, offerId, name) {
    if (!confirm(`Terima penawaran dari ${name}? Penawaran lain akan otomatis ditolak.`)) return;
    SB.api('PUT', `/tasks/${taskId}/offers/${offerId}/accept`, {}).then(() => {
        SB.toast('Penawaran diterima! Chat room sudah dibuat.');
        setTimeout(() => location.reload(), 1200);
    }).catch(e => SB.toast(e.message || 'Gagal menerima penawaran.', 'error'));
}

function rejectOffer(taskId, offerId) {
    if (!confirm('Tolak penawaran ini?')) return;
    SB.api('PUT', `/tasks/${taskId}/offers/${offerId}/reject`, {}).then(() => {
        SB.toast('Penawaran ditolak.');
        setTimeout(() => location.reload(), 1000);
    }).catch(e => SB.toast(e.message || 'Gagal menolak penawaran.', 'error'));
}

// ── Delete task ────────────────────────────────────────────────────────────
function confirmDelete(taskId) {
    if (!confirm('Hapus proyek ini? Tindakan ini tidak bisa dibatalkan.')) return;
    SB.api('DELETE', '/tasks/' + taskId, {}).then(() => {
        SB.toast('Proyek dihapus.');
        setTimeout(() => window.location.href = '/tasks', 1000);
    }).catch(e => SB.toast(e.message || 'Gagal menghapus proyek.', 'error'));
}

// ── Offer modal ────────────────────────────────────────────────────────────
function openOfferModal()  { document.getElementById('offerModal').style.display = 'flex'; }
function closeOfferModal() { document.getElementById('offerModal').style.display = 'none'; }

function submitOffer() {
    const price    = parseInt(document.getElementById('offerPrice').value);
    const duration = parseInt(document.getElementById('offerDuration').value);
    const message  = document.getElementById('offerMessage').value.trim();

    // Clear errors
    ['Price','Duration','Message'].forEach(f => document.getElementById('err' + f).textContent = '');

    let valid = true;
    if (!price || price < 1000)   { document.getElementById('errPrice').textContent = 'Masukkan harga minimal Rp 1.000'; valid = false; }
    if (!duration || duration < 1){ document.getElementById('errDuration').textContent = 'Masukkan durasi minimal 1 hari'; valid = false; }
    if (message.length < 20)      { document.getElementById('errMessage').textContent = 'Cover letter minimal 20 karakter'; valid = false; }
    if (!valid) return;

    const btn = document.getElementById('btnSubmitOffer');
    btn.disabled = true;
    btn.textContent = 'Mengirim...';

    SB.api('POST', '/tasks/' + TASK_ID + '/offers', {
        price, duration_days: duration, cover_letter: message
    }).then(() => {
        closeOfferModal();
        SB.toast('Penawaran berhasil dikirim! Client akan segera meninjau.');
        setTimeout(() => location.reload(), 1500);
    }).catch(e => {
        SB.toast(e.message || 'Gagal mengirim penawaran.', 'error');
        btn.disabled = false;
        btn.textContent = 'Kirim Penawaran';
    });
}

// ── Open chat with client ──────────────────────────────────────────────────
function openChat() {
    if (!taskData?.client?.id) return;
    const u = SB.user;
    const body = u.role === 'freelancer'
        ? { freelancer_id: u.id, task_id: TASK_ID }
        : { freelancer_id: taskData.client.id, task_id: TASK_ID };

    SB.api('POST', '/chats', { freelancer_id: taskData.client.id, task_id: TASK_ID }).then(d => {
        window.location.href = '/chat/' + d.data.id;
    }).catch(() => { window.location.href = '/chat'; });
}

// ── Utils ──────────────────────────────────────────────────────────────────
function fmtRp(n) { return n ? Number(n).toLocaleString('id-ID') : '0'; }
function fmtDate(d) { if (!d) return '–'; return new Date(d).toLocaleDateString('id-ID', {day:'numeric', month:'long', year:'numeric'}); }
function statusLabel(s) { return {open:'Buka',in_progress:'Berjalan',completed:'Selesai',cancelled:'Batal'}[s] || s || 'Buka'; }
function offerStatusLabel(s) { return {pending:'Menunggu Review',accepted:'Diterima ✓',rejected:'Ditolak',withdrawn:'Ditarik'}[s] || s; }
</script>
@endpush
