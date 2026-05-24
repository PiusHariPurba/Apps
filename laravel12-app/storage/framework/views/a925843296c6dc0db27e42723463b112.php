<?php $__env->startSection('title', 'Proyek'); ?>
<?php $__env->startSection('page-title', 'Proyek'); ?>

<?php $__env->startPush('styles'); ?>
<style>
.filter-bar{display:flex;align-items:center;gap:.75rem;margin-bottom:1.75rem;flex-wrap:wrap;}
.filter-pill{padding:.45rem 1rem;border-radius:50px;border:1.5px solid var(--border);background:var(--white);font-size:.8rem;font-weight:600;color:var(--slate);cursor:pointer;transition:all .2s;white-space:nowrap;}
.filter-pill:hover,.filter-pill.active{background:var(--green-deep);color:white;border-color:var(--green-deep);}
.filter-select{height:38px;padding:0 10px;border-radius:10px;border:1.5px solid var(--border);background:var(--white);font-family:'DM Sans',sans-serif;font-size:.8rem;color:var(--slate);outline:none;cursor:pointer;}
.filter-select:focus{border-color:var(--green-bright);}
.search-bar{position:relative;flex:1;max-width:340px;}
.search-bar input{width:100%;height:38px;padding:0 12px 0 36px;border-radius:10px;border:1.5px solid var(--border);background:var(--white);font-family:'DM Sans',sans-serif;font-size:.85rem;outline:none;transition:border-color .2s,box-shadow .2s;}
.search-bar input:focus{border-color:var(--green-bright);box-shadow:0 0 0 3px rgba(61,166,104,.1);}
.search-bar svg{position:absolute;left:10px;top:50%;transform:translateY(-50%);opacity:.4;width:16px;height:16px;}
.task-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:1.25rem;}
.task-card{background:var(--white);border-radius:16px;border:1px solid var(--border);padding:1.25rem;transition:all .25s;text-decoration:none;display:block;position:relative;}
.task-card:hover{border-color:var(--green-bright);transform:translateY(-2px);box-shadow:0 8px 28px rgba(0,0,0,.08);}
.task-card-top{display:flex;align-items:flex-start;justify-content:space-between;gap:.5rem;margin-bottom:.875rem;}
.task-cat{display:inline-block;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--green-deep);background:var(--green-light);padding:3px 9px;border-radius:20px;}
.task-title{font-weight:700;font-size:1rem;color:var(--charcoal);line-height:1.35;margin-bottom:.5rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
.task-desc{font-size:.8rem;color:var(--mist);line-height:1.6;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:.875rem;}
.task-meta{display:flex;align-items:center;gap:1rem;flex-wrap:wrap;}
.task-meta-item{display:flex;align-items:center;gap:4px;font-size:.75rem;color:var(--slate);}
.task-meta-item svg{width:13px;height:13px;opacity:.6;}
.task-footer{display:flex;align-items:center;justify-content:space-between;margin-top:.875rem;padding-top:.75rem;border-top:1px solid var(--border);}
.task-budget{font-weight:700;color:var(--green-deep);font-size:.9rem;}
.task-offers{font-size:.75rem;color:var(--mist);}
.tabs{display:flex;gap:0;border-bottom:2px solid var(--border);margin-bottom:1.5rem;}
.tab-btn{padding:.75rem 1.25rem;border:none;background:none;font-family:'DM Sans',sans-serif;font-size:.875rem;font-weight:600;color:var(--mist);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;transition:color .2s,border-color .2s;}
.tab-btn.active{color:var(--green-deep);border-bottom-color:var(--green-deep);}
.tab-btn:hover{color:var(--charcoal);}
.tab-pane{display:none;}
.tab-pane.active{display:block;}
.skill-tag{display:inline-block;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:600;background:var(--off-white);color:var(--slate);border:1px solid var(--border);margin:2px;}
.pagination{display:flex;align-items:center;justify-content:center;gap:.5rem;margin-top:2rem;}
.page-btn{width:36px;height:36px;border-radius:8px;border:1.5px solid var(--border);background:var(--white);font-size:.85rem;font-weight:600;cursor:pointer;color:var(--slate);transition:all .2s;}
.page-btn:hover,.page-btn.active{background:var(--green-deep);color:white;border-color:var(--green-deep);}
.page-btn:disabled{opacity:.4;cursor:not-allowed;}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div class="tabs" id="mainTabs">
    <button class="tab-btn active" onclick="switchTab('all',this)">Semua Proyek</button>
    <button class="tab-btn" onclick="switchTab('mine',this)" id="mineTabBtn">Proyek Saya</button>
</div>


<div class="tab-pane active" id="tabAll">
    <div class="filter-bar">
        <div class="search-bar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" id="searchInput" placeholder="Cari judul atau deskripsi..." oninput="debounceSearch(this.value)">
        </div>

        <select class="filter-select" id="filterCategory" onchange="loadTasks()">
            <option value="">Semua Kategori</option>
            <?php $__currentLoopData = ['Desain Grafis','Programming','Translate','Data Entry','Akademik','Editing Video']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($cat); ?>"><?php echo e($cat); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>

        <select class="filter-select" id="filterSort" onchange="loadTasks()">
            <option value="latest">Terbaru</option>
            <option value="budget_desc">Budget Tertinggi</option>
            <option value="offers_asc">Sedikit Pesaing</option>
        </select>
    </div>

    
    <div style="display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1.5rem;" id="catPills">
        <button class="filter-pill active" onclick="filterByCat('',this)">Semua</button>
        <?php $__currentLoopData = ['Desain Grafis','Programming','Translate','Data Entry','Akademik','Editing Video']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button class="filter-pill" onclick="filterByCat('<?php echo e($cat); ?>',this)"><?php echo e($cat); ?></button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div id="taskGrid" class="task-grid">
        <div style="grid-column:1/-1;" class="page-loader"><div class="spinner"></div></div>
    </div>
    <div id="paginationAll"></div>
</div>


<div class="tab-pane" id="tabMine">
    
    <div id="clientMine">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
            <select class="filter-select" id="filterMineStatus" onchange="loadMyTasks()">
                <option value="">Semua Status</option>
                <option value="open">Terbuka</option>
                <option value="in_progress">Berjalan</option>
                <option value="completed">Selesai</option>
                <option value="cancelled">Dibatalkan</option>
            </select>
            <a href="<?php echo e(route('tasks.create')); ?>" class="btn btn-primary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Pasang Proyek Baru
            </a>
        </div>
        <div id="myTaskGrid" class="task-grid">
            <div style="grid-column:1/-1;" class="page-loader"><div class="spinner"></div></div>
        </div>
    </div>

    
    <div id="freelancerMine" style="display:none;">
        <div id="myAppliedGrid" class="task-grid">
            <div style="grid-column:1/-1;" class="page-loader"><div class="spinner"></div></div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let searchTimer;
let currentPage = 1;

// Auto-detect tab from URL param
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('mine') === '1') {
    switchTab('mine', document.getElementById('mineTabBtn'));
}
const initSearch = urlParams.get('search') || '';
if (initSearch) document.getElementById('searchInput').value = initSearch;

// ── Tab switching ──────────────────────────────────────────────────────────
function switchTab(tab, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab' + (tab === 'all' ? 'All' : 'Mine')).classList.add('active');

    if (tab === 'all') {
        loadTasks();
    } else {
        const u = SB.user;
        if (u?.role === 'client') {
            document.getElementById('clientMine').style.display = 'block';
            document.getElementById('freelancerMine').style.display = 'none';
            loadMyTasks();
        } else {
            document.getElementById('clientMine').style.display = 'none';
            document.getElementById('freelancerMine').style.display = 'block';
            loadAppliedTasks();
        }
    }
}

// ── Category pills ─────────────────────────────────────────────────────────
function filterByCat(cat, btn) {
    document.querySelectorAll('#catPills .filter-pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('filterCategory').value = cat;
    currentPage = 1;
    loadTasks();
}

// ── Debounced search ───────────────────────────────────────────────────────
function debounceSearch(val) {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => { currentPage = 1; loadTasks(); }, 400);
}

// ── Load all tasks ─────────────────────────────────────────────────────────
function loadTasks() {
    const grid = document.getElementById('taskGrid');
    grid.innerHTML = '<div style="grid-column:1/-1;" class="page-loader"><div class="spinner"></div></div>';

    const params = new URLSearchParams({
        status: 'open',
        per_page: 12,
        page: currentPage,
    });
    const search = document.getElementById('searchInput').value.trim();
    const cat    = document.getElementById('filterCategory').value;
    const sort   = document.getElementById('filterSort').value;
    if (search) params.set('search', search);
    if (cat)    params.set('category', cat);
    if (sort === 'budget_desc') params.set('sort', 'budget_desc');

    SB.api('GET', '/tasks?' + params).then(d => {
        const tasks = d.data?.data || [];
        const meta  = d.data || {};
        renderTaskGrid('taskGrid', tasks, false);
        renderPagination('paginationAll', meta.current_page, meta.last_page);
    }).catch(() => {
        grid.innerHTML = '<div style="grid-column:1/-1;" class="empty-state"><p>Gagal memuat proyek. Coba refresh halaman.</p></div>';
    });
}

// ── Load my tasks (client) ─────────────────────────────────────────────────
function loadMyTasks() {
    const grid = document.getElementById('myTaskGrid');
    grid.innerHTML = '<div style="grid-column:1/-1;" class="page-loader"><div class="spinner"></div></div>';

    const params = new URLSearchParams({ per_page: 20 });
    const status = document.getElementById('filterMineStatus').value;
    if (status) params.set('status', status);

    SB.api('GET', '/tasks?' + params).then(d => {
        const tasks = d.data?.data || [];
        renderTaskGrid('myTaskGrid', tasks, true);
    }).catch(() => {
        grid.innerHTML = '<div style="grid-column:1/-1;" class="empty-state"><p>Gagal memuat data.</p></div>';
    });
}

// ── Load applied tasks (freelancer) ────────────────────────────────────────
function loadAppliedTasks() {
    const grid = document.getElementById('myAppliedGrid');
    grid.innerHTML = '<div style="grid-column:1/-1;" class="page-loader"><div class="spinner"></div></div>';
    // Show informational state - no dedicated endpoint for freelancer's applied tasks
    grid.innerHTML = `<div style="grid-column:1/-1;" class="empty-state">
        <div class="empty-state-icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--green-deep)" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <h3>Cari proyek untuk ditawar</h3>
        <p>Jelajahi semua proyek terbuka dan kirimkan penawaran terbaikmu.</p>
        <button class="btn btn-primary" onclick="switchTab('all', document.querySelector('.tab-btn'))">Lihat Proyek Terbuka</button>
    </div>`;
}

// ── Render task grid ───────────────────────────────────────────────────────
function renderTaskGrid(containerId, tasks, isOwner) {
    const grid = document.getElementById(containerId);
    if (!tasks.length) {
        grid.innerHTML = `<div style="grid-column:1/-1;" class="empty-state">
            <div class="empty-state-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--green-deep)" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            </div>
            <h3>Tidak ada proyek ditemukan</h3>
            <p>Coba ubah filter atau kata kunci pencarian.</p>
        </div>`;
        return;
    }
    grid.innerHTML = tasks.map(t => taskCard(t, isOwner)).join('');
}

// ── Task card HTML ─────────────────────────────────────────────────────────
function taskCard(t, isOwner) {
    const skills = (t.required_skills || []).slice(0, 3).map(s => `<span class="skill-tag">${s}</span>`).join('');
    const budgetText = t.budget_min || t.budget_max
        ? `Rp ${fmtRp(t.budget_min)}${t.budget_max ? '–' + fmtRp(t.budget_max) : '+'}`
        : 'Negosiasi';

    const ownerActions = isOwner ? `
        <div style="display:flex;gap:.5rem;margin-top:.875rem;padding-top:.75rem;border-top:1px solid var(--border);">
            <a href="/tasks/${t.id}" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;">Detail</a>
            ${t.status === 'open' ? `
            <a href="/tasks/${t.id}#offers" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                ${t.offers_count || 0} Penawaran
            </a>` : ''}
        </div>` : '';

    return `<a href="/tasks/${t.id}" class="task-card" ${isOwner ? 'style="text-decoration:none;"' : ''}>
        <div class="task-card-top">
            <span class="task-cat">${t.category || 'Umum'}</span>
            <span class="badge badge-${(t.status || 'open').replace('_','-')}">${statusLabel(t.status)}</span>
        </div>
        <div class="task-title">${t.title}</div>
        <div class="task-desc">${t.description || ''}</div>
        ${skills ? `<div style="margin-bottom:.75rem;">${skills}</div>` : ''}
        <div class="task-meta">
            ${t.deadline ? `<span class="task-meta-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                ${t.deadline}
            </span>` : ''}
            <span class="task-meta-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                ${t.client?.name || 'Client'}
            </span>
        </div>
        <div class="task-footer">
            <span class="task-budget">${budgetText}</span>
            <span class="task-offers">${t.offers_count || 0} penawaran</span>
        </div>
        ${ownerActions}
    </a>`;
}

// ── Pagination ─────────────────────────────────────────────────────────────
function renderPagination(containerId, current, last) {
    const el = document.getElementById(containerId);
    if (!last || last <= 1) { el.innerHTML = ''; return; }

    let html = '<div class="pagination">';
    html += `<button class="page-btn" onclick="goPage(${current - 1})" ${current === 1 ? 'disabled' : ''}>‹</button>`;
    for (let i = 1; i <= last; i++) {
        if (i === 1 || i === last || Math.abs(i - current) <= 2) {
            html += `<button class="page-btn ${i === current ? 'active' : ''}" onclick="goPage(${i})">${i}</button>`;
        } else if (Math.abs(i - current) === 3) {
            html += `<span style="color:var(--mist);padding:0 4px;">…</span>`;
        }
    }
    html += `<button class="page-btn" onclick="goPage(${current + 1})" ${current === last ? 'disabled' : ''}>›</button>`;
    html += '</div>';
    el.innerHTML = html;
}

function goPage(p) { currentPage = p; loadTasks(); window.scrollTo({top: 0, behavior:'smooth'}); }

// ── Utils ──────────────────────────────────────────────────────────────────
function fmtRp(n) { return n ? Number(n).toLocaleString('id-ID') : '?'; }
function statusLabel(s) {
    return {open:'Buka',in_progress:'Berjalan',completed:'Selesai',cancelled:'Batal'}[s] || s || 'Buka';
}

// Init on load
loadTasks();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Apps\Appslastttt\Apps\apps\backup\SkillBantuin-Final-v2\laravel12-app\resources\views/tasks/index.blade.php ENDPATH**/ ?>