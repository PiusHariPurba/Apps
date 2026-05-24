<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

<div id="clientDashboard" style="display:none;">
    
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;flex-wrap:wrap;gap:1rem;">
        <div>
            <h2 style="font-family:'Instrument Serif',serif;font-size:1.6rem;color:var(--charcoal);line-height:1.2;" id="greetingText">Selamat datang 👋</h2>
            <p style="font-size:.875rem;color:var(--mist);margin-top:.25rem;">Apa yang ingin kamu kerjakan hari ini?</p>
        </div>
        <a href="<?php echo e(route('tasks.create')); ?>" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Pasang Proyek Baru
        </a>
    </div>

    
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-bottom:2rem;" id="clientStats">
        <?php $__currentLoopData = [
            ['label'=>'Proyek Aktif','id'=>'statActive','color'=>'var(--green-deep)'],
            ['label'=>'Menunggu Penawaran','id'=>'statWaiting','color'=>'#856404'],
            ['label'=>'Selesai','id'=>'statDone','color'=>'var(--green-mid)'],
            ['label'=>'Total Proyek','id'=>'statTotal','color'=>'var(--charcoal)'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card" style="padding:1.25rem;">
            <div style="font-size:1.8rem;font-weight:700;color:<?php echo e($s['color']); ?>;" id="<?php echo e($s['id']); ?>">–</div>
            <div style="font-size:.78rem;color:var(--mist);margin-top:.25rem;"><?php echo e($s['label']); ?></div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="card" style="margin-bottom:2rem;">
        <div class="card-header">
            <span class="card-title">Proyek Saya</span>
            <a href="<?php echo e(route('tasks.index')); ?>?mine=1" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <div id="clientTaskList"><div class="page-loader"><div class="spinner"></div></div></div>
    </div>

    
    <div class="card">
        <div class="card-header">
            <span class="card-title">Freelancer Direkomendasikan</span>
            <a href="<?php echo e(route('freelancers.index')); ?>" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <div id="clientFreelancerList"><div class="page-loader"><div class="spinner"></div></div></div>
    </div>
</div>


<div id="freelancerDashboard" style="display:none;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.75rem;flex-wrap:wrap;gap:1rem;">
        <div>
            <h2 style="font-family:'Instrument Serif',serif;font-size:1.6rem;color:var(--charcoal);line-height:1.2;" id="greetingTextF">Selamat datang 👋</h2>
            <p style="font-size:.875rem;color:var(--mist);margin-top:.25rem;">Temukan proyek terbaru dan kelola pekerjaanmu.</p>
        </div>
        <a href="<?php echo e(route('tasks.index')); ?>" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            Cari Proyek
        </a>
    </div>

    
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1rem;margin-bottom:2rem;">
        <?php $__currentLoopData = [
            ['label'=>'Penawaran Terkirim','id'=>'fStatOffers','color'=>'var(--charcoal)'],
            ['label'=>'Diterima','id'=>'fStatAccepted','color'=>'var(--green-deep)'],
            ['label'=>'Sedang Dikerjakan','id'=>'fStatOngoing','color'=>'#856404'],
            ['label'=>'Selesai','id'=>'fStatDone','color'=>'var(--green-mid)'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card" style="padding:1.25rem;">
            <div style="font-size:1.8rem;font-weight:700;color:<?php echo e($s['color']); ?>;" id="<?php echo e($s['id']); ?>">–</div>
            <div style="font-size:.78rem;color:var(--mist);margin-top:.25rem;"><?php echo e($s['label']); ?></div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="card" style="margin-bottom:2rem;">
        <div class="card-header">
            <span class="card-title">Proyek Terbaru Untukmu</span>
            <a href="<?php echo e(route('tasks.index')); ?>" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <div id="freelancerTaskList"><div class="page-loader"><div class="spinner"></div></div></div>
    </div>

    
    <div class="card">
        <div class="card-header">
            <span class="card-title">Penawaran Aktif Saya</span>
        </div>
        <div id="freelancerOfferList"><div class="page-loader"><div class="spinner"></div></div></div>
    </div>
</div>

<style>
.task-row{display:flex;align-items:center;gap:1rem;padding:1rem 1.5rem;border-bottom:1px solid var(--border);transition:background .15s;}
.task-row:last-child{border-bottom:none;}
.task-row:hover{background:var(--off-white);}
.task-row-title{font-weight:600;font-size:.9rem;color:var(--charcoal);margin-bottom:.2rem;}
.task-row-meta{font-size:.78rem;color:var(--mist);}
.fl-card{display:flex;align-items:center;gap:.875rem;padding:1rem 1.5rem;border-bottom:1px solid var(--border);transition:background .15s;}
.fl-card:last-child{border-bottom:none;}
.fl-card:hover{background:var(--off-white);}
.fl-avatar{width:42px;height:42px;border-radius:12px;background:var(--green-light);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--green-deep);flex-shrink:0;overflow:hidden;}
.fl-avatar img{width:100%;height:100%;object-fit:cover;}
.stars{color:#f59e0b;font-size:.75rem;}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const u = SB.user;
    if (!u) return;

    const isClient = u.role === 'client';
    document.getElementById(isClient ? 'clientDashboard' : 'freelancerDashboard').style.display = 'block';

    const greet = `Halo, ${u.name.split(' ')[0]}! 👋`;
    (document.getElementById('greetingText') || document.getElementById('greetingTextF')).textContent = greet;
    if (!isClient) document.getElementById('greetingTextF') && (document.getElementById('greetingTextF').textContent = greet);

    if (isClient) {
        loadClientDashboard();
    } else {
        loadFreelancerDashboard();
    }
});

function loadClientDashboard() {
    // My tasks
    SB.api('GET', '/tasks?client_id=me&per_page=6').then(d => {
        const tasks = d.data?.data || [];
        const stats = { open:0, in_progress:0, completed:0, total: tasks.length };
        tasks.forEach(t => { if(t.status==='open') stats.open++; else if(t.status==='in_progress') stats.in_progress++; else if(t.status==='completed') stats.completed++; });

        // Load full count with another request
        SB.api('GET', '/tasks?per_page=1').then(d2 => {
            document.getElementById('statTotal').textContent = d2.data?.total || tasks.length;
        }).catch(()=>{});

        document.getElementById('statActive').textContent = stats.in_progress;
        document.getElementById('statWaiting').textContent = stats.open;
        document.getElementById('statDone').textContent = stats.completed;
        document.getElementById('statTotal').textContent = d.data?.total || stats.total;

        const list = document.getElementById('clientTaskList');
        if (!tasks.length) {
            list.innerHTML = `<div class="empty-state">
                <div class="empty-state-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--green-deep)" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                <h3>Belum ada proyek</h3><p>Pasang proyek pertamamu dan temukan freelancer terbaik.</p>
                <a href="${'<?php echo e(route("tasks.create")); ?>'}" class="btn btn-primary">Pasang Proyek</a>
            </div>`;
        } else {
            list.innerHTML = tasks.map(t => `
                <a href="/tasks/${t.id}" class="task-row" style="text-decoration:none;">
                    <div style="flex:1;">
                        <div class="task-row-title">${t.title}</div>
                        <div class="task-row-meta">${t.category || 'Umum'} · ${t.offers_count || 0} penawaran · Rp ${fmtRp(t.budget_min)}–${fmtRp(t.budget_max)}</div>
                    </div>
                    <span class="badge badge-${t.status.replace('_','-')}">${statusLabel(t.status)}</span>
                </a>`).join('');
        }
    }).catch(() => {
        document.getElementById('clientTaskList').innerHTML = '<div class="empty-state"><p>Gagal memuat data. Coba refresh halaman.</p></div>';
    });

    // Recommended freelancers
    SB.api('GET', '/freelancers?sort=rating&per_page=5').then(d => {
        const list = document.getElementById('clientFreelancerList');
        const fls = d.data?.data || [];
        if (!fls.length) {
            list.innerHTML = '<div class="empty-state"><p>Belum ada freelancer terdaftar.</p></div>';
        } else {
            list.innerHTML = fls.map(f => freelancerRow(f)).join('');
        }
    }).catch(() => {});
}

function loadFreelancerDashboard() {
    // Available tasks
    SB.api('GET', '/tasks?status=open&per_page=6').then(d => {
        const tasks = d.data?.data || [];
        const list = document.getElementById('freelancerTaskList');
        if (!tasks.length) {
            list.innerHTML = '<div class="empty-state"><h3>Belum ada proyek terbuka</h3><p>Cek kembali nanti.</p></div>';
        } else {
            list.innerHTML = tasks.map(t => `
                <a href="/tasks/${t.id}" class="task-row" style="text-decoration:none;">
                    <div style="flex:1;">
                        <div class="task-row-title">${t.title}</div>
                        <div class="task-row-meta">${t.category || 'Umum'} · Budget: Rp ${fmtRp(t.budget_min)}–${fmtRp(t.budget_max)} · Deadline: ${t.deadline || 'Fleksibel'}</div>
                    </div>
                    <span class="badge badge-open">Buka</span>
                </a>`).join('');
        }
    }).catch(() => {});

    // My offers
    SB.api('GET', '/tasks?per_page=100').then(async d => {
        // We don't have a direct "my offers" endpoint, so show placeholder
        document.getElementById('freelancerOfferList').innerHTML = `
            <div style="padding:1.5rem;text-align:center;">
                <p style="font-size:.875rem;color:var(--mist);margin-bottom:1rem;">Lihat semua proyek dan pantau penawaran kamu dari halaman Proyek.</p>
                <a href="/tasks" class="btn btn-outline btn-sm">Lihat Semua Proyek</a>
            </div>`;
        // Stats from tasks opened by client
        document.getElementById('fStatOffers').textContent = '–';
        document.getElementById('fStatAccepted').textContent = '–';
        document.getElementById('fStatOngoing').textContent = '–';
        document.getElementById('fStatDone').textContent = '–';
    }).catch(() => {});
}

function freelancerRow(f) {
    const p = f.profile || {};
    const name = f.user?.name || f.name || '?';
    const initial = name[0].toUpperCase();
    const avatar = f.user?.avatar || p.avatar;
    const rating = p.rating || f.rating || 0;
    const skills = (p.skills || f.skills || []).slice(0,3).join(', ') || 'Umum';
    return `<a href="/freelancers/${f.user?.id || f.user_id}" class="fl-card" style="text-decoration:none;">
        <div class="fl-avatar">${avatar ? `<img src="${avatar}" alt="${name}">` : initial}</div>
        <div style="flex:1;">
            <div style="font-weight:600;font-size:.9rem;color:var(--charcoal);">${name}</div>
            <div style="font-size:.78rem;color:var(--mist);">${skills}</div>
        </div>
        <div style="text-align:right;">
            <div class="stars">${'★'.repeat(Math.round(rating))}${'☆'.repeat(5-Math.round(rating))}</div>
            <div style="font-size:.72rem;color:var(--mist);">${rating.toFixed(1)}</div>
        </div>
    </a>`;
}

function fmtRp(n) { return n ? Number(n).toLocaleString('id-ID') : '?'; }
function statusLabel(s) {
    return {open:'Buka',in_progress:'Berjalan',completed:'Selesai',cancelled:'Batal'}[s] || s;
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Apps\Appslastttt\Apps\apps\backup\SkillBantuin-Final-v2\laravel12-app\resources\views/dashboard/index.blade.php ENDPATH**/ ?>