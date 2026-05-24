<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — SkillBantuin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <?php echo $__env->yieldPushContent('styles'); ?>
    <style>
    :root{--green-deep:#1a5c3a;--green-mid:#2d7a52;--green-bright:#3da668;--green-light:#e8f5ee;--green-pale:#f0faf4;--charcoal:#1c1f1e;--slate:#4a5550;--mist:#8fa89e;--white:#fff;--off-white:#f7faf8;--border:#d6e8de;--sidebar-w:240px;--ease-expo:cubic-bezier(.19,1,.22,1);}
    *,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
    html{scroll-behavior:smooth;}
    body{font-family:'DM Sans',sans-serif;background:var(--off-white);color:var(--charcoal);-webkit-font-smoothing:antialiased;}

    /* ── SIDEBAR ── */
    .sidebar{position:fixed;left:0;top:0;bottom:0;width:var(--sidebar-w);background:var(--white);border-right:1px solid var(--border);display:flex;flex-direction:column;z-index:100;transition:transform .3s var(--ease-expo);}
    .sidebar-logo{padding:1.5rem 1.25rem 1rem;display:flex;align-items:center;gap:10px;text-decoration:none;border-bottom:1px solid var(--border);}
    .sidebar-logo-icon{width:36px;height:36px;background:var(--green-deep);border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:1rem;flex-shrink:0;}
    .sidebar-logo-text{font-family:'Instrument Serif',serif;font-size:1.2rem;color:var(--green-deep);}
    .sidebar-nav{flex:1;padding:1rem 0;overflow-y:auto;}
    .nav-section-label{font-family:'Space Mono',monospace;font-size:.62rem;color:var(--mist);letter-spacing:.12em;text-transform:uppercase;padding:.5rem 1.25rem .3rem;margin-top:.5rem;}
    .nav-item{display:flex;align-items:center;gap:10px;padding:.65rem 1.25rem;text-decoration:none;color:var(--slate);font-size:.875rem;font-weight:500;border-radius:0;transition:all .2s;position:relative;margin:1px .5rem;border-radius:10px;}
    .nav-item svg{width:18px;height:18px;flex-shrink:0;opacity:.7;}
    .nav-item:hover{background:var(--green-light);color:var(--green-deep);}
    .nav-item:hover svg{opacity:1;}
    .nav-item.active{background:var(--green-light);color:var(--green-deep);font-weight:600;}
    .nav-item.active svg{opacity:1;}
    .nav-item.active::before{content:'';position:absolute;left:-8px;top:50%;transform:translateY(-50%);width:3px;height:60%;background:var(--green-deep);border-radius:2px;}
    .nav-badge{margin-left:auto;background:var(--green-deep);color:white;font-size:.65rem;font-weight:700;padding:2px 7px;border-radius:20px;}
    .sidebar-user{padding:1rem 1.25rem;border-top:1px solid var(--border);}
    .sidebar-user-inner{display:flex;align-items:center;gap:10px;cursor:pointer;padding:.5rem;border-radius:12px;transition:background .2s;text-decoration:none;}
    .sidebar-user-inner:hover{background:var(--off-white);}
    .sidebar-avatar{width:36px;height:36px;border-radius:10px;background:var(--green-deep);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:.9rem;flex-shrink:0;overflow:hidden;}
    .sidebar-avatar img{width:100%;height:100%;object-fit:cover;}
    .sidebar-user-info{flex:1;min-width:0;}
    .sidebar-user-name{font-size:.85rem;font-weight:600;color:var(--charcoal);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
    .sidebar-user-role{font-size:.72rem;color:var(--mist);}

    /* ── MAIN ── */
    .main-wrap{margin-left:var(--sidebar-w);min-height:100vh;}
    .topbar{position:sticky;top:0;z-index:50;background:rgba(247,250,248,.92);backdrop-filter:blur(12px);border-bottom:1px solid var(--border);padding:.875rem 2rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;}
    .topbar-title{font-family:'Instrument Serif',serif;font-size:1.3rem;color:var(--charcoal);}
    .topbar-search{flex:1;max-width:340px;position:relative;}
    .topbar-search input{width:100%;height:38px;padding:0 12px 0 36px;border-radius:10px;border:1.5px solid var(--border);background:var(--white);font-family:'DM Sans',sans-serif;font-size:.85rem;color:var(--charcoal);outline:none;transition:border-color .2s,box-shadow .2s;}
    .topbar-search input:focus{border-color:var(--green-bright);box-shadow:0 0 0 3px rgba(61,166,104,.1);}
    .topbar-search svg{position:absolute;left:10px;top:50%;transform:translateY(-50%);opacity:.4;width:16px;height:16px;}
    .topbar-actions{display:flex;align-items:center;gap:.75rem;}
    .btn-icon-round{width:36px;height:36px;border-radius:10px;border:1.5px solid var(--border);background:var(--white);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;position:relative;color:var(--slate);}
    .btn-icon-round:hover{border-color:var(--green-bright);background:var(--green-light);color:var(--green-deep);}
    .notif-dot{position:absolute;top:6px;right:6px;width:7px;height:7px;border-radius:50%;background:#e53935;border:1.5px solid white;}
    .page-content{padding:2rem;}

    /* ── ROLE BADGE ── */
    .role-pill{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em;}
    .role-client{background:rgba(61,166,104,.12);color:var(--green-deep);}
    .role-freelancer{background:rgba(26,92,58,.12);color:var(--green-deep);}

    /* ── CARDS ── */
    .card{background:var(--white);border-radius:16px;border:1px solid var(--border);overflow:hidden;}
    .card-header{padding:1.25rem 1.5rem;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
    .card-title{font-weight:600;font-size:.95rem;color:var(--charcoal);}
    .card-body{padding:1.5rem;}

    /* ── BUTTONS ── */
    .btn{display:inline-flex;align-items:center;gap:6px;padding:.6rem 1.25rem;border-radius:50px;border:none;font-family:'DM Sans',sans-serif;font-size:.85rem;font-weight:600;cursor:pointer;transition:all .2s;text-decoration:none;}
    .btn-primary{background:var(--green-deep);color:white;}
    .btn-primary:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(26,92,58,.25);}
    .btn-outline{background:transparent;color:var(--green-deep);border:1.5px solid var(--green-bright);}
    .btn-outline:hover{background:var(--green-light);}
    .btn-sm{padding:.4rem .9rem;font-size:.8rem;}

    /* ── STATUS BADGES ── */
    .badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:.72rem;font-weight:700;}
    .badge-open{background:#e8f5ee;color:var(--green-deep);}
    .badge-in-progress{background:#fff3cd;color:#856404;}
    .badge-completed{background:#e8f5ee;color:var(--green-mid);}
    .badge-cancelled{background:#fdecea;color:#c62828;}
    .badge-pending{background:#f3f4f6;color:#374151;}
    .badge-accepted{background:#e8f5ee;color:var(--green-deep);}
    .badge-rejected{background:#fdecea;color:#c62828;}

    /* ── EMPTY STATE ── */
    .empty-state{text-align:center;padding:4rem 2rem;}
    .empty-state-icon{width:64px;height:64px;background:var(--green-light);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;}
    .empty-state h3{font-size:1.1rem;font-weight:600;color:var(--charcoal);margin-bottom:.4rem;}
    .empty-state p{font-size:.875rem;color:var(--mist);max-width:280px;margin:0 auto 1.5rem;}

    /* ── LOADER ── */
    .spinner{display:inline-block;width:20px;height:20px;border:2px solid var(--border);border-top-color:var(--green-deep);border-radius:50%;animation:spin .7s linear infinite;}
    @keyframes spin{to{transform:rotate(360deg);}}
    .page-loader{display:flex;align-items:center;justify-content:center;min-height:200px;}

    /* ── TOAST ── */
    #toast-container{position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;display:flex;flex-direction:column;gap:.5rem;}
    .toast{padding:.875rem 1.25rem;border-radius:12px;font-size:.875rem;font-weight:500;box-shadow:0 8px 24px rgba(0,0,0,.1);animation:slideUp .3s var(--ease-expo);}
    .toast-success{background:var(--green-deep);color:white;}
    .toast-error{background:#c62828;color:white;}
    @keyframes slideUp{from{transform:translateY(20px);opacity:0;}to{transform:translateY(0);opacity:1;}}

    /* ── MODAL ── */
    .modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.4);backdrop-filter:blur(4px);z-index:500;display:flex;align-items:center;justify-content:center;padding:1rem;opacity:0;pointer-events:none;transition:opacity .2s;}
    .modal-overlay.open{opacity:1;pointer-events:all;}
    .modal{background:white;border-radius:20px;width:100%;max-width:520px;box-shadow:0 24px 60px rgba(0,0,0,.15);transform:scale(.96);transition:transform .25s var(--ease-expo);}
    .modal-overlay.open .modal{transform:scale(1);}
    .modal-header{padding:1.5rem;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
    .modal-title{font-weight:700;font-size:1.05rem;color:var(--charcoal);}
    .modal-close{width:30px;height:30px;border:none;background:var(--off-white);border-radius:8px;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:1rem;transition:background .2s;}
    .modal-close:hover{background:var(--border);}
    .modal-body{padding:1.5rem;}
    .modal-footer{padding:1rem 1.5rem;border-top:1px solid var(--border);display:flex;justify-content:flex-end;gap:.75rem;}

    /* ── FORM ── */
    .form-group{display:flex;flex-direction:column;gap:6px;margin-bottom:1rem;}
    .form-label{font-size:.78rem;font-weight:600;color:var(--slate);text-transform:uppercase;letter-spacing:.06em;}
    .form-control{height:44px;padding:0 12px;border-radius:10px;border:1.5px solid var(--border);background:var(--off-white);font-family:'DM Sans',sans-serif;font-size:.875rem;color:var(--charcoal);outline:none;transition:border-color .2s,box-shadow .2s;}
    .form-control:focus{border-color:var(--green-bright);background:white;box-shadow:0 0 0 3px rgba(61,166,104,.1);}
    textarea.form-control{height:auto;padding:10px 12px;resize:vertical;}
    .form-error{font-size:.75rem;color:#e53935;}

    /* ── RESPONSIVE ── */
    .mobile-toggle{display:none;position:fixed;bottom:1.5rem;left:1.5rem;z-index:200;width:44px;height:44px;border-radius:12px;background:var(--green-deep);color:white;border:none;cursor:pointer;align-items:center;justify-content:center;box-shadow:0 4px 16px rgba(26,92,58,.3);}
    @media(max-width:900px){
        .sidebar{transform:translateX(-100%);}
        .sidebar.open{transform:translateX(0);}
        .main-wrap{margin-left:0;}
        .mobile-toggle{display:flex;}
        .topbar-search{max-width:200px;}
        .page-content{padding:1rem;}
    }
    </style>
</head>
<body>

<button class="mobile-toggle" id="mobileToggle" onclick="document.getElementById('sidebar').classList.toggle('open')" aria-label="Toggle menu">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
</button>

<div class="sidebar" id="sidebar">
    <a href="<?php echo e(url('/')); ?>" class="sidebar-logo">
        <div class="sidebar-logo-icon">S</div>
        <span class="sidebar-logo-text">SkillBantuin</span>
    </a>

    <nav class="sidebar-nav" id="sidebarNav">
        <span class="nav-section-label">Utama</span>
        <a href="<?php echo e(route('dashboard')); ?>" class="nav-item" data-route="dashboard">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Dashboard
        </a>
        <a href="<?php echo e(route('tasks.index')); ?>" class="nav-item" data-route="tasks">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
            Proyek
        </a>
        <a href="<?php echo e(route('freelancers.index')); ?>" class="nav-item" data-route="freelancers">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Freelancer
        </a>

        <span class="nav-section-label" style="margin-top:.75rem;">Komunikasi</span>
        <a href="<?php echo e(route('chat.index')); ?>" class="nav-item" data-route="chat" id="navChat">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            Pesan
            <span class="nav-badge" id="unreadBadge" style="display:none">0</span>
        </a>

        <span class="nav-section-label" style="margin-top:.75rem;">Akun</span>
        <a href="<?php echo e(route('profile')); ?>" class="nav-item" data-route="profile">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Profil Saya
        </a>

        
        <div id="clientNav" style="display:none;">
            <a href="<?php echo e(route('tasks.create')); ?>" class="nav-item" style="margin:.5rem .5rem 0;background:var(--green-deep);color:white;border-radius:10px;" id="btnPostTask">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Pasang Proyek
            </a>
        </div>
    </nav>

    <div class="sidebar-user">
        <a href="<?php echo e(route('profile')); ?>" class="sidebar-user-inner" id="sidebarUser">
            <div class="sidebar-avatar" id="sidebarAvatar">?</div>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name" id="sidebarName">Memuat...</div>
                <div class="sidebar-user-role" id="sidebarRole"></div>
            </div>
        </a>
        <button onclick="doLogout()" style="width:100%;margin-top:.5rem;padding:.5rem;border-radius:8px;border:1px solid var(--border);background:none;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:.8rem;color:var(--slate);transition:all .2s;" onmouseover="this.style.background='#fdecea';this.style.color='#c62828'" onmouseout="this.style.background='none';this.style.color='var(--slate)'">
            Keluar
        </button>
    </div>
</div>

<div class="main-wrap">
    <div class="topbar">
        <h1 class="topbar-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
        <div class="topbar-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" placeholder="Cari proyek, freelancer..." id="globalSearch" onkeydown="if(event.key==='Enter')handleSearch(this.value)">
        </div>
        <div class="topbar-actions">
            <button class="btn-icon-round" title="Notifikasi" id="btnNotif">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="notif-dot" id="notifDot" style="display:none"></span>
            </button>
        </div>
    </div>

    <div class="page-content">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<div id="toast-container"></div>

<?php echo $__env->yieldPushContent('modals'); ?>

<script>
// ── Auth Guard & User Init ──────────────────────────────────────────────────
const SB = {
    token: localStorage.getItem('sb_token'),
    user:  JSON.parse(localStorage.getItem('sb_user') || 'null'),

    api(method, path, body) {
        return fetch('/api' + path, {
            method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...(this.token ? { 'Authorization': 'Bearer ' + this.token } : {})
            },
            ...(body ? { body: JSON.stringify(body) } : {})
        }).then(async r => {
            const j = await r.json();
            if (!r.ok) throw Object.assign(new Error(j.message || 'Error'), { data: j });
            return j;
        });
    },

    toast(msg, type = 'success') {
        const el = document.createElement('div');
        el.className = 'toast toast-' + type;
        el.textContent = msg;
        document.getElementById('toast-container').appendChild(el);
        setTimeout(() => el.remove(), 3500);
    }
};

// Redirect ke login jika tidak ada token
if (!SB.token) {
    window.location.href = '/login';
}

// Init sidebar user info
(function initUser() {
    const u = SB.user;
    if (!u) return;
    const initial = (u.name || '?')[0].toUpperCase();
    const avatarEl = document.getElementById('sidebarAvatar');
    if (u.avatar) {
        avatarEl.innerHTML = `<img src="${u.avatar}" alt="${u.name}">`;
    } else {
        avatarEl.textContent = initial;
    }
    document.getElementById('sidebarName').textContent = u.name || 'Pengguna';
    const roleLabel = u.role === 'freelancer' ? 'Freelancer' : 'Client';
    document.getElementById('sidebarRole').textContent = roleLabel;

    // Show client-only nav
    if (u.role === 'client') {
        document.getElementById('clientNav').style.display = 'block';
    }

    // Refresh user data in background
    SB.api('GET', '/user').then(d => {
        SB.user = d.user;
        localStorage.setItem('sb_user', JSON.stringify(d.user));
    }).catch(() => {});
})();

// Active nav item
(function setActiveNav() {
    const path = window.location.pathname;
    document.querySelectorAll('.nav-item').forEach(a => {
        const route = a.dataset.route;
        if (!route) return;
        const active = (route === 'dashboard' && path === '/dashboard') ||
                       (route !== 'dashboard' && path.startsWith('/' + route));
        a.classList.toggle('active', active);
    });
})();

// Global logout
function doLogout() {
    SB.api('POST', '/logout', {}).finally(() => {
        localStorage.removeItem('sb_token');
        localStorage.removeItem('sb_user');
        window.location.href = '/login';
    });
}

// Global search
function handleSearch(q) {
    if (q.trim()) window.location.href = '/tasks?search=' + encodeURIComponent(q.trim());
}

// Unread chat badge
SB.api('GET', '/chats').then(d => {
    const total = (d.data || []).reduce((s, c) => s + (c.unread_count || 0), 0);
    if (total > 0) {
        const badge = document.getElementById('unreadBadge');
        badge.textContent = total;
        badge.style.display = 'inline';
        document.getElementById('notifDot').style.display = 'block';
    }
}).catch(() => {});
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH D:\Apps\Appslastttt\Apps\apps\backup\SkillBantuin-Final-v2\laravel12-app\resources\views/layouts/dashboard.blade.php ENDPATH**/ ?>