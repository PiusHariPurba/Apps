@extends('layouts.dashboard')
@section('title', 'Freelancer')
@section('page-title', 'Cari Freelancer')

@push('styles')
<style>
.fl-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.25rem;}
.fl-card{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1.5rem;transition:all .25s;text-decoration:none;display:block;}
.fl-card:hover{border-color:var(--green-bright);transform:translateY(-2px);box-shadow:0 8px 28px rgba(0,0,0,.08);}
.fl-card-top{display:flex;align-items:flex-start;gap:1rem;margin-bottom:1rem;}
.fl-big-avatar{width:56px;height:56px;border-radius:16px;background:var(--green-light);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.2rem;color:var(--green-deep);flex-shrink:0;overflow:hidden;}
.fl-big-avatar img{width:100%;height:100%;object-fit:cover;}
.fl-name{font-weight:700;font-size:1rem;color:var(--charcoal);margin-bottom:.2rem;}
.fl-title{font-size:.78rem;color:var(--mist);}
.fl-rating{display:flex;align-items:center;gap:.3rem;margin-top:.25rem;}
.fl-stars{color:#f59e0b;font-size:.78rem;letter-spacing:.05rem;}
.fl-rating-num{font-size:.75rem;color:var(--slate);font-weight:600;}
.fl-bio{font-size:.8rem;color:var(--slate);line-height:1.6;margin-bottom:1rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
.fl-skills{display:flex;flex-wrap:wrap;gap:.35rem;margin-bottom:1rem;}
.fl-skill{padding:3px 9px;border-radius:20px;font-size:.72rem;font-weight:600;background:var(--off-white);color:var(--slate);border:1px solid var(--border);}
.fl-footer{display:flex;align-items:center;justify-content:space-between;padding-top:.875rem;border-top:1px solid var(--border);}
.fl-rate{font-weight:700;font-size:.9rem;color:var(--green-deep);}
.fl-jobs{font-size:.75rem;color:var(--mist);}
.filter-sidebar{width:240px;flex-shrink:0;}
.filter-box{background:var(--white);border:1px solid var(--border);border-radius:14px;padding:1.25rem;margin-bottom:1rem;position:sticky;top:80px;}
.filter-group{margin-bottom:1.25rem;}
.filter-group:last-child{margin-bottom:0;}
.filter-group-title{font-size:.75rem;font-weight:700;color:var(--charcoal);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.625rem;}
.fl-main{flex:1;min-width:0;}
.fl-wrap{display:flex;gap:1.5rem;align-items:flex-start;}
.range-label{display:flex;justify-content:space-between;font-size:.75rem;color:var(--mist);margin-top:.25rem;}
input[type=range]{width:100%;accent-color:var(--green-deep);}
.sort-bar{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;flex-wrap:wrap;gap:.75rem;}
.result-count{font-size:.85rem;color:var(--mist);}
</style>
@endpush

@section('content')

<div class="fl-wrap">

    {{-- Filter sidebar --}}
    <div class="filter-sidebar">
        <div class="filter-box">
            <div style="font-weight:700;font-size:.9rem;margin-bottom:1rem;color:var(--charcoal);">
                Filter Freelancer
            </div>

            <div class="filter-group">
                <div class="filter-group-title">Keahlian</div>
                <div class="search-bar" style="position:relative;margin-bottom:.5rem;">
                    <input type="text" id="skillFilter" placeholder="cth. Figma, Python..." style="width:100%;height:36px;padding:0 10px 0 32px;border-radius:8px;border:1.5px solid var(--border);font-family:'DM Sans',sans-serif;font-size:.8rem;outline:none;" oninput="debounceLoad()" onfocus="this.style.borderColor='var(--green-bright)'" onblur="this.style.borderColor='var(--border)'">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position:absolute;left:8px;top:50%;transform:translateY(-50%);opacity:.4;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:.35rem;">
                    @foreach(['Figma','Adobe XD','Illustrator','Python','JavaScript','Laravel','Vue','React','Translate','Data Entry','Excel','Video Edit'] as $s)
                    <button class="fl-skill" style="cursor:pointer;border:1.5px solid var(--border);background:var(--white);" onclick="toggleSkillFilter('{{ $s }}',this)">{{ $s }}</button>
                    @endforeach
                </div>
            </div>

            <div class="filter-group">
                <div class="filter-group-title">Rating Minimum</div>
                <input type="range" id="filterRating" min="0" max="5" step="0.5" value="0" oninput="document.getElementById('ratingVal').textContent=this.value;debounceLoad()">
                <div class="range-label">
                    <span>0</span>
                    <span id="ratingVal">0</span>
                    <span>5</span>
                </div>
            </div>

            <div class="filter-group">
                <div class="filter-group-title">Rate per Jam (Rp)</div>
                <input type="range" id="filterRate" min="0" max="500000" step="25000" value="500000" oninput="document.getElementById('rateVal').textContent=fmtRp(this.value);debounceLoad()">
                <div class="range-label">
                    <span>0</span>
                    <span id="rateVal">Semua</span>
                </div>
            </div>

            <button class="btn btn-outline btn-sm" style="width:100%;justify-content:center;" onclick="resetFilters()">Reset Filter</button>
        </div>
    </div>

    {{-- Main content --}}
    <div class="fl-main">

        <div class="sort-bar">
            <div class="result-count">Menampilkan <span id="resultCount">–</span> freelancer</div>
            <select class="filter-select" id="sortBy" onchange="loadFreelancers()" style="height:36px;padding:0 10px;border-radius:8px;border:1.5px solid var(--border);font-family:'DM Sans',sans-serif;font-size:.8rem;outline:none;">
                <option value="rating">Urutkan: Rating Tertinggi</option>
                <option value="completed_jobs">Paling Berpengalaman</option>
                <option value="hourly_rate">Rate Terendah</option>
                <option value="total_reviews">Ulasan Terbanyak</option>
            </select>
        </div>

        <div id="flGrid" class="fl-grid">
            <div style="grid-column:1/-1;" class="page-loader"><div class="spinner"></div></div>
        </div>
        <div id="flPagination"></div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let flPage = 1;
let selectedSkills = [];
let searchTimer2;

function debounceLoad() {
    clearTimeout(searchTimer2);
    searchTimer2 = setTimeout(() => { flPage = 1; loadFreelancers(); }, 400);
}

function toggleSkillFilter(skill, btn) {
    if (selectedSkills.includes(skill)) {
        selectedSkills = selectedSkills.filter(s => s !== skill);
        btn.style.background = 'var(--white)';
        btn.style.color      = 'var(--slate)';
        btn.style.borderColor = 'var(--border)';
    } else {
        selectedSkills.push(skill);
        btn.style.background  = 'var(--green-deep)';
        btn.style.color       = 'white';
        btn.style.borderColor = 'var(--green-deep)';
    }
    flPage = 1;
    loadFreelancers();
}

function resetFilters() {
    selectedSkills = [];
    document.getElementById('skillFilter').value   = '';
    document.getElementById('filterRating').value  = 0;
    document.getElementById('ratingVal').textContent = '0';
    document.getElementById('filterRate').value    = 500000;
    document.getElementById('rateVal').textContent = 'Semua';
    document.querySelectorAll('.fl-skill').forEach(b => {
        b.style.background = 'var(--white)'; b.style.color = 'var(--slate)'; b.style.borderColor = 'var(--border)';
    });
    flPage = 1;
    loadFreelancers();
}

function loadFreelancers() {
    const grid = document.getElementById('flGrid');
    grid.innerHTML = '<div style="grid-column:1/-1;" class="page-loader"><div class="spinner"></div></div>';

    const params = new URLSearchParams({
        sort:     document.getElementById('sortBy').value,
        per_page: 12,
        page:     flPage,
    });

    const skill      = document.getElementById('skillFilter').value.trim() || (selectedSkills[0] || '');
    const minRating  = parseFloat(document.getElementById('filterRating').value);
    const maxRate    = parseInt(document.getElementById('filterRate').value);

    if (skill)              params.set('skill', skill);
    if (minRating > 0)      params.set('min_rating', minRating);
    if (maxRate < 500000)   params.set('max_rate', maxRate);

    SB.api('GET', '/freelancers?' + params).then(d => {
        const fls  = d.data?.data || [];
        const meta = d.data || {};
        document.getElementById('resultCount').textContent = meta.total ?? fls.length;
        renderFlGrid(fls);
        renderFlPagination(meta.current_page, meta.last_page);
    }).catch(() => {
        grid.innerHTML = '<div style="grid-column:1/-1;" class="empty-state"><p>Gagal memuat data freelancer.</p></div>';
    });
}

function renderFlGrid(fls) {
    const grid = document.getElementById('flGrid');
    if (!fls.length) {
        grid.innerHTML = `<div style="grid-column:1/-1;" class="empty-state">
            <div class="empty-state-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--green-deep)" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
            <h3>Tidak ada freelancer ditemukan</h3>
            <p>Coba ubah filter atau keahlian yang dicari.</p>
            <button class="btn btn-outline" onclick="resetFilters()">Reset Filter</button>
        </div>`;
        return;
    }
    grid.innerHTML = fls.map(f => flCard(f)).join('');
}

function flCard(f) {
    const u    = f.user || f;
    const p    = f.profile || f;
    const name = u.name || '?';
    const initial = name[0].toUpperCase();
    const avatar  = u.avatar || p.avatar;
    const rating  = p.rating || 0;
    const stars   = '★'.repeat(Math.round(rating)) + '☆'.repeat(5 - Math.round(rating));
    const skills  = (p.skills || []).slice(0, 5);
    const rate    = p.hourly_rate ? 'Rp ' + fmtRp(p.hourly_rate) + '/jam' : 'Negosiasi';
    const uid     = u.id || f.user_id;

    return `<a href="/freelancers/${uid}" class="fl-card">
        <div class="fl-card-top">
            <div class="fl-big-avatar">${avatar ? `<img src="${avatar}" alt="${name}">` : initial}</div>
            <div style="flex:1;min-width:0;">
                <div class="fl-name">${name}</div>
                <div class="fl-title">${(skills[0] || 'Freelancer')}</div>
                <div class="fl-rating">
                    <span class="fl-stars">${stars}</span>
                    <span class="fl-rating-num">${rating.toFixed(1)}</span>
                    <span style="font-size:.72rem;color:var(--mist);">(${p.total_reviews || 0})</span>
                </div>
            </div>
        </div>
        ${p.bio ? `<div class="fl-bio">${p.bio}</div>` : ''}
        ${skills.length ? `<div class="fl-skills">${skills.map(s => `<span class="fl-skill">${s}</span>`).join('')}</div>` : ''}
        <div class="fl-footer">
            <span class="fl-rate">${rate}</span>
            <span class="fl-jobs">${p.completed_jobs || 0} proyek selesai</span>
        </div>
    </a>`;
}

function renderFlPagination(current, last) {
    const el = document.getElementById('flPagination');
    if (!last || last <= 1) { el.innerHTML = ''; return; }

    let html = '<div class="pagination">';
    html += `<button class="page-btn" onclick="flGoPage(${current - 1})" ${current === 1 ? 'disabled' : ''}>‹</button>`;
    for (let i = 1; i <= last; i++) {
        if (i === 1 || i === last || Math.abs(i - current) <= 2) {
            html += `<button class="page-btn ${i === current ? 'active' : ''}" onclick="flGoPage(${i})">${i}</button>`;
        } else if (Math.abs(i - current) === 3) {
            html += `<span style="color:var(--mist);padding:0 4px;">…</span>`;
        }
    }
    html += `<button class="page-btn" onclick="flGoPage(${current + 1})" ${current === last ? 'disabled' : ''}>›</button>`;
    html += '</div>';
    el.innerHTML = html;
}

function flGoPage(p) { flPage = p; loadFreelancers(); window.scrollTo({top:0,behavior:'smooth'}); }
function fmtRp(n) { return n ? Number(n).toLocaleString('id-ID') : '0'; }

loadFreelancers();
</script>
@endpush
