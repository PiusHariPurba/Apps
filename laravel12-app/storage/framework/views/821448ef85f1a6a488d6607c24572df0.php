<?php $__env->startSection('title', 'Pasang Proyek Baru'); ?>
<?php $__env->startSection('page-title', 'Pasang Proyek Baru'); ?>

<?php $__env->startPush('styles'); ?>
<style>
.create-wrap{display:grid;grid-template-columns:1fr 320px;gap:1.5rem;align-items:start;max-width:1080px;}
.step-indicator{display:flex;align-items:center;gap:0;margin-bottom:2rem;}
.step{display:flex;align-items:center;gap:.5rem;}
.step-circle{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:700;flex-shrink:0;transition:all .3s;}
.step-circle.done{background:var(--green-deep);color:white;}
.step-circle.active{background:var(--green-deep);color:white;box-shadow:0 0 0 4px rgba(61,166,104,.2);}
.step-circle.todo{background:var(--off-white);color:var(--mist);border:1.5px solid var(--border);}
.step-label{font-size:.78rem;font-weight:600;color:var(--slate);}
.step-label.active{color:var(--green-deep);}
.step-sep{width:40px;height:2px;background:var(--border);margin:0 .25rem;flex-shrink:0;}
.step-sep.done{background:var(--green-deep);}

.form-section{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1.5rem;margin-bottom:1.25rem;display:none;}
.form-section.active{display:block;}
.section-num{width:28px;height:28px;border-radius:8px;background:var(--green-light);color:var(--green-deep);font-weight:700;font-size:.8rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.section-head{display:flex;align-items:center;gap:.75rem;margin-bottom:1.25rem;}
.section-head-title{font-weight:700;font-size:1rem;color:var(--charcoal);}
.section-head-sub{font-size:.78rem;color:var(--mist);margin-top:.15rem;}
.char-count{font-size:.72rem;color:var(--mist);text-align:right;margin-top:4px;}
.skill-input-wrap{display:flex;gap:.5rem;}
.skill-input-wrap input{flex:1;}
.skill-chip{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:20px;background:var(--green-light);color:var(--green-deep);font-size:.78rem;font-weight:600;margin:3px;}
.skill-chip button{background:none;border:none;cursor:pointer;color:var(--green-deep);font-size:.85rem;line-height:1;padding:0;opacity:.6;transition:opacity .2s;}
.skill-chip button:hover{opacity:1;}
.budget-row{display:grid;grid-template-columns:1fr 1fr;gap:.875rem;}
.cat-pills{display:flex;flex-wrap:wrap;gap:.5rem;margin-top:.5rem;}
.cat-pill{padding:.45rem 1rem;border-radius:50px;border:1.5px solid var(--border);background:var(--white);font-size:.8rem;font-weight:600;color:var(--slate);cursor:pointer;transition:all .2s;}
.cat-pill:hover{border-color:var(--green-bright);}
.cat-pill.selected{background:var(--green-deep);color:white;border-color:var(--green-deep);}
.form-nav{display:flex;justify-content:space-between;margin-top:1.5rem;}
.preview-card{background:var(--white);border:1px solid var(--border);border-radius:16px;padding:1.25rem;position:sticky;top:80px;}
.preview-title{font-weight:700;font-size:.95rem;color:var(--charcoal);margin-bottom:1rem;padding-bottom:.75rem;border-bottom:1px solid var(--border);}
.preview-field{margin-bottom:.875rem;}
.preview-label{font-size:.7rem;color:var(--mist);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem;}
.preview-val{font-size:.875rem;color:var(--charcoal);font-weight:500;}
.progress-bar{height:4px;background:var(--border);border-radius:2px;margin-bottom:1.5rem;overflow:hidden;}
.progress-fill{height:100%;background:var(--green-deep);border-radius:2px;transition:width .4s var(--ease-expo);}
.tips-card{background:var(--green-pale);border:1px solid var(--border);border-radius:14px;padding:1.25rem;margin-bottom:1.25rem;}
.tips-title{font-size:.8rem;font-weight:700;color:var(--green-deep);margin-bottom:.5rem;}
.tips-item{display:flex;align-items:flex-start;gap:.5rem;font-size:.78rem;color:var(--slate);line-height:1.5;margin-bottom:.35rem;}
.tips-item::before{content:'✓';color:var(--green-bright);font-weight:700;flex-shrink:0;margin-top:.1rem;}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>


<div id="guardMsg" style="display:none;" class="empty-state">
    <div class="empty-state-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--green-deep)" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
    <h3>Akses Terbatas</h3>
    <p>Halaman ini hanya bisa diakses oleh Client. Freelancer bisa menjelajahi proyek dan mengirim penawaran.</p>
    <a href="<?php echo e(route('tasks.index')); ?>" class="btn btn-primary">Lihat Proyek Tersedia</a>
</div>

<div id="createForm">
    <div style="margin-bottom:1.25rem;">
        <a href="<?php echo e(route('tasks.index')); ?>" style="display:inline-flex;align-items:center;gap:6px;font-size:.85rem;color:var(--slate);text-decoration:none;font-weight:500;" onmouseover="this.style.color='var(--green-deep)'" onmouseout="this.style.color='var(--slate)'">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            Kembali
        </a>
    </div>

    
    <div class="step-indicator">
        <div class="step">
            <div class="step-circle active" id="sc1">1</div>
            <span class="step-label active" id="sl1">Informasi Dasar</span>
        </div>
        <div class="step-sep" id="ss1"></div>
        <div class="step">
            <div class="step-circle todo" id="sc2">2</div>
            <span class="step-label" id="sl2">Detail & Budget</span>
        </div>
        <div class="step-sep" id="ss2"></div>
        <div class="step">
            <div class="step-circle todo" id="sc3">3</div>
            <span class="step-label" id="sl3">Keahlian & Konfirmasi</span>
        </div>
    </div>

    
    <div class="progress-bar"><div class="progress-fill" id="progressFill" style="width:33%"></div></div>

    <div class="create-wrap">
        <div>
            
            <div class="form-section active" id="step1">
                <div class="section-head">
                    <div class="section-num">1</div>
                    <div>
                        <div class="section-head-title">Informasi Dasar Proyek</div>
                        <div class="section-head-sub">Judul dan kategori membantu freelancer menemukan proyekmu.</div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Judul Proyek *</label>
                    <input type="text" class="form-control" id="fTitle" maxlength="255" placeholder="cth. Desain poster seminar kampus ukuran A4" oninput="updatePreview();countChars('fTitle','cTitle',255)">
                    <div class="char-count"><span id="cTitle">0</span>/255</div>
                    <span class="form-error" id="eTitle"></span>
                </div>

                <div class="form-group">
                    <label class="form-label">Kategori *</label>
                    <input type="hidden" id="fCategory">
                    <div class="cat-pills">
                        <?php $__currentLoopData = ['Desain Grafis','Programming','Translate','Data Entry','Akademik','Editing Video']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" class="cat-pill" onclick="selectCat('<?php echo e($cat); ?>',this)"><?php echo e($cat); ?></button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <span class="form-error" id="eCategory"></span>
                </div>

                <div class="form-group">
                    <label class="form-label">Deskripsi Singkat *</label>
                    <textarea class="form-control" id="fDesc" rows="5" maxlength="2000" placeholder="Jelaskan apa yang dibutuhkan, konteks proyeknya, dan hasil akhir yang diharapkan..." oninput="updatePreview();countChars('fDesc','cDesc',2000)"></textarea>
                    <div class="char-count"><span id="cDesc">0</span>/2000</div>
                    <span class="form-error" id="eDesc"></span>
                </div>

                <div class="form-nav">
                    <div></div>
                    <button class="btn btn-primary" onclick="nextStep(1)">
                        Lanjut
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                </div>
            </div>

            
            <div class="form-section" id="step2">
                <div class="section-head">
                    <div class="section-num">2</div>
                    <div>
                        <div class="section-head-title">Detail & Budget</div>
                        <div class="section-head-sub">Tentukan batas waktu dan anggaran proyekmu.</div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Deadline Pengerjaan</label>
                    <input type="date" class="form-control" id="fDeadline" oninput="updatePreview()" min="<?php echo e(date('Y-m-d', strtotime('+1 day'))); ?>">
                    <span class="form-error" id="eDeadline"></span>
                </div>

                <div class="budget-row">
                    <div class="form-group">
                        <label class="form-label">Budget Minimum (Rp)</label>
                        <input type="number" class="form-control" id="fBudgetMin" placeholder="cth. 50000" min="0" oninput="updatePreview()">
                        <span class="form-error" id="eBudgetMin"></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Budget Maksimum (Rp)</label>
                        <input type="number" class="form-control" id="fBudgetMax" placeholder="cth. 150000" min="0" oninput="updatePreview()">
                        <span class="form-error" id="eBudgetMax"></span>
                    </div>
                </div>
                <p style="font-size:.75rem;color:var(--mist);margin-top:-.5rem;margin-bottom:1rem;">Biarkan kosong jika budget bisa dinegosiasikan dengan freelancer.</p>

                <div class="form-nav">
                    <button class="btn btn-outline" onclick="prevStep(2)">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                        Kembali
                    </button>
                    <button class="btn btn-primary" onclick="nextStep(2)">
                        Lanjut
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                </div>
            </div>

            
            <div class="form-section" id="step3">
                <div class="section-head">
                    <div class="section-num">3</div>
                    <div>
                        <div class="section-head-title">Keahlian & Konfirmasi</div>
                        <div class="section-head-sub">Tambahkan keahlian spesifik yang kamu butuhkan, lalu publikasikan.</div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Keahlian yang Dibutuhkan (opsional)</label>
                    <div class="skill-input-wrap">
                        <input type="text" class="form-control" id="skillInput" placeholder="cth. Adobe Illustrator, Figma, Python..." onkeydown="if(event.key==='Enter'){event.preventDefault();addSkill();}">
                        <button type="button" class="btn btn-outline btn-sm" onclick="addSkill()">Tambah</button>
                    </div>
                    <div id="skillChips" style="margin-top:.5rem;"></div>
                </div>

                
                <div style="background:var(--off-white);border-radius:14px;padding:1.25rem;margin-bottom:1.25rem;">
                    <div style="font-weight:700;font-size:.9rem;margin-bottom:1rem;color:var(--charcoal);">Ringkasan Proyek</div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
                        <div><div class="preview-label">Judul</div><div class="preview-val" id="sumTitle">–</div></div>
                        <div><div class="preview-label">Kategori</div><div class="preview-val" id="sumCat">–</div></div>
                        <div><div class="preview-label">Budget</div><div class="preview-val" id="sumBudget">–</div></div>
                        <div><div class="preview-label">Deadline</div><div class="preview-val" id="sumDeadline">–</div></div>
                    </div>
                    <div style="margin-top:.875rem;"><div class="preview-label">Deskripsi</div><div class="preview-val" id="sumDesc" style="line-height:1.6;"></div></div>
                </div>

                <div class="form-nav">
                    <button class="btn btn-outline" onclick="prevStep(3)">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                        Kembali
                    </button>
                    <button class="btn btn-primary" id="btnPublish" onclick="publishTask()" style="padding:.65rem 1.75rem;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 2L11 13"/><path d="M22 2L15 22 11 13 2 9l20-7z"/></svg>
                        Publikasikan Proyek
                    </button>
                </div>
            </div>
        </div>

        
        <div>
            <div class="tips-card">
                <div class="tips-title">💡 Tips Proyek Cepat Laku</div>
                <div class="tips-item">Tulis judul spesifik, bukan "Butuh designer"</div>
                <div class="tips-item">Sertakan konteks dan tujuan akhir proyek</div>
                <div class="tips-item">Budget realistis menarik lebih banyak freelancer</div>
                <div class="tips-item">Tambahkan deadline agar freelancer bisa mengatur waktu</div>
                <div class="tips-item">Sebutkan skill spesifik yang dibutuhkan</div>
            </div>

            <div class="preview-card">
                <div class="preview-title">Preview Kartu Proyek</div>
                <div style="background:var(--off-white);border-radius:12px;padding:1rem;border:1px dashed var(--border);">
                    <div style="font-size:.7rem;font-weight:700;color:var(--green-deep);background:var(--green-light);padding:3px 9px;border-radius:20px;display:inline-block;margin-bottom:.5rem;" id="prevCat">Kategori</div>
                    <div style="font-weight:700;font-size:.9rem;color:var(--charcoal);margin-bottom:.4rem;line-height:1.35;" id="prevTitle">Judul proyek akan muncul di sini</div>
                    <div style="font-size:.78rem;color:var(--mist);line-height:1.55;margin-bottom:.75rem;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;" id="prevDesc">Deskripsi singkat proyek...</div>
                    <div style="display:flex;justify-content:space-between;align-items:center;padding-top:.625rem;border-top:1px solid var(--border);">
                        <span style="font-weight:700;color:var(--green-deep);font-size:.85rem;" id="prevBudget">Rp ?</span>
                        <span style="font-size:.72rem;color:var(--mist);">0 penawaran</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Guard: client only
document.addEventListener('DOMContentLoaded', () => {
    const u = SB.user;
    if (!u || u.role !== 'client') {
        document.getElementById('createForm').style.display = 'none';
        document.getElementById('guardMsg').style.display = 'block';
    }
});

let currentStep = 1;
let skills = [];

// ── Step navigation ────────────────────────────────────────────────────────
function nextStep(from) {
    if (!validateStep(from)) return;
    goStep(from + 1);
}
function prevStep(from) { goStep(from - 1); }

function goStep(n) {
    currentStep = n;
    document.querySelectorAll('.form-section').forEach(s => s.classList.remove('active'));
    document.getElementById('step' + n).classList.add('active');

    // Update step indicators
    for (let i = 1; i <= 3; i++) {
        const circle = document.getElementById('sc' + i);
        const label  = document.getElementById('sl' + i);
        if (i < n)      { circle.className = 'step-circle done'; circle.textContent = '✓'; label.className = 'step-label'; }
        else if (i === n){ circle.className = 'step-circle active'; circle.textContent = i; label.className = 'step-label active'; }
        else             { circle.className = 'step-circle todo'; circle.textContent = i; label.className = 'step-label'; }
    }
    for (let i = 1; i <= 2; i++) {
        document.getElementById('ss' + i).className = 'step-sep' + (i < n ? ' done' : '');
    }

    // Progress
    document.getElementById('progressFill').style.width = (n / 3 * 100) + '%';

    // Update summary on step 3
    if (n === 3) updateSummary();

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ── Validation ─────────────────────────────────────────────────────────────
function validateStep(step) {
    let ok = true;

    if (step === 1) {
        const title = document.getElementById('fTitle').value.trim();
        const cat   = document.getElementById('fCategory').value;
        const desc  = document.getElementById('fDesc').value.trim();

        document.getElementById('eTitle').textContent    = '';
        document.getElementById('eCategory').textContent = '';
        document.getElementById('eDesc').textContent     = '';

        if (title.length < 5)  { document.getElementById('eTitle').textContent = 'Judul minimal 5 karakter'; ok = false; }
        if (!cat)              { document.getElementById('eCategory').textContent = 'Pilih kategori terlebih dahulu'; ok = false; }
        if (desc.length < 20)  { document.getElementById('eDesc').textContent = 'Deskripsi minimal 20 karakter'; ok = false; }
    }

    if (step === 2) {
        const min = parseFloat(document.getElementById('fBudgetMin').value);
        const max = parseFloat(document.getElementById('fBudgetMax').value);
        document.getElementById('eBudgetMin').textContent = '';
        document.getElementById('eBudgetMax').textContent = '';

        if (min && max && min > max) {
            document.getElementById('eBudgetMax').textContent = 'Budget maksimum harus lebih besar dari minimum';
            ok = false;
        }
    }

    return ok;
}

// ── Category selection ─────────────────────────────────────────────────────
function selectCat(cat, btn) {
    document.querySelectorAll('.cat-pill').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    document.getElementById('fCategory').value = cat;
    document.getElementById('eCategory').textContent = '';
    updatePreview();
}

// ── Skills ─────────────────────────────────────────────────────────────────
function addSkill() {
    const input = document.getElementById('skillInput');
    const val   = input.value.trim();
    if (!val || skills.includes(val) || skills.length >= 10) return;
    skills.push(val);
    input.value = '';
    renderSkillChips();
}

function removeSkill(s) {
    skills = skills.filter(x => x !== s);
    renderSkillChips();
}

function renderSkillChips() {
    document.getElementById('skillChips').innerHTML = skills.map(s =>
        `<span class="skill-chip">${s}<button onclick="removeSkill('${s}')">×</button></span>`
    ).join('');
}

// ── Preview & summary update ───────────────────────────────────────────────
function updatePreview() {
    const title  = document.getElementById('fTitle').value || 'Judul proyek akan muncul di sini';
    const cat    = document.getElementById('fCategory').value || 'Kategori';
    const desc   = document.getElementById('fDesc').value || 'Deskripsi singkat proyek...';
    const minB   = document.getElementById('fBudgetMin').value;
    const maxB   = document.getElementById('fBudgetMax').value;
    const budget = minB || maxB
        ? 'Rp ' + (minB ? fmtRp(minB) : '?') + (maxB ? '–' + fmtRp(maxB) : '+')
        : 'Negosiasi';

    document.getElementById('prevTitle').textContent  = title;
    document.getElementById('prevCat').textContent    = cat;
    document.getElementById('prevDesc').textContent   = desc;
    document.getElementById('prevBudget').textContent = budget;
}

function updateSummary() {
    const minB = document.getElementById('fBudgetMin').value;
    const maxB = document.getElementById('fBudgetMax').value;
    const dl   = document.getElementById('fDeadline').value;

    document.getElementById('sumTitle').textContent   = document.getElementById('fTitle').value || '–';
    document.getElementById('sumCat').textContent     = document.getElementById('fCategory').value || '–';
    document.getElementById('sumDesc').textContent    = document.getElementById('fDesc').value || '–';
    document.getElementById('sumBudget').textContent  = minB || maxB
        ? 'Rp ' + (minB ? fmtRp(minB) : '?') + (maxB ? '–' + fmtRp(maxB) : '+')
        : 'Negosiasi';
    document.getElementById('sumDeadline').textContent = dl
        ? new Date(dl).toLocaleDateString('id-ID', {day:'numeric', month:'long', year:'numeric'})
        : 'Fleksibel';
}

// ── Character counter ──────────────────────────────────────────────────────
function countChars(inputId, countId, max) {
    const len = document.getElementById(inputId).value.length;
    const el  = document.getElementById(countId);
    el.textContent = len;
    el.style.color = len > max * 0.9 ? '#e53935' : 'var(--mist)';
}

// ── Publish ────────────────────────────────────────────────────────────────
function publishTask() {
    const btn = document.getElementById('btnPublish');
    btn.disabled = true;
    btn.innerHTML = '<div class="spinner" style="width:16px;height:16px;border-width:2px;"></div> Mempublikasikan...';

    const payload = {
        title:           document.getElementById('fTitle').value.trim(),
        category:        document.getElementById('fCategory').value,
        description:     document.getElementById('fDesc').value.trim(),
        deadline:        document.getElementById('fDeadline').value || null,
        budget_min:      parseFloat(document.getElementById('fBudgetMin').value) || null,
        budget_max:      parseFloat(document.getElementById('fBudgetMax').value) || null,
        required_skills: skills.length ? skills : null,
    };

    SB.api('POST', '/tasks', payload).then(d => {
        SB.toast('Proyek berhasil dipublikasikan! 🎉');
        setTimeout(() => window.location.href = '/tasks/' + d.data.id, 1200);
    }).catch(e => {
        SB.toast(e.message || 'Gagal mempublikasikan proyek. Coba lagi.', 'error');
        btn.disabled = false;
        btn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 2L11 13"/><path d="M22 2L15 22 11 13 2 9l20-7z"/></svg> Publikasikan Proyek';
    });
}

function fmtRp(n) { return n ? Number(n).toLocaleString('id-ID') : '0'; }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Apps\Appslastttt\Apps\apps\backup\SkillBantuin-Final-v2\laravel12-app\resources\views/tasks/create.blade.php ENDPATH**/ ?>