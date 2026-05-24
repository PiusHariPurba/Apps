<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SkillBantuin — Platform karir digital terkurasi untuk talenta Indonesia.">
    <title><?php echo $__env->yieldContent('title', 'SkillBantuin — Platform Karir Digital Indonesia'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <?php echo $__env->yieldPushContent('styles'); ?>

    <style>
    /* ── TOKENS ── */
    :root {
        --green-deep:   #1a5c3a;
        --green-mid:    #2d7a52;
        --green-bright: #3da668;
        --green-light:  #e8f5ee;
        --green-pale:   #f0faf4;
        --charcoal:     #1c1f1e;
        --slate:        #4a5550;
        --mist:         #8fa89e;
        --white:        #ffffff;
        --off-white:    #f7faf8;
        --border:       #d6e8de;
        --ease-expo:    cubic-bezier(0.19, 1, 0.22, 1);
    }
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior: smooth; }
    body {
        font-family: 'DM Sans', sans-serif;
        background: var(--white);
        color: var(--charcoal);
        overflow-x: hidden;
        -webkit-font-smoothing: antialiased;
    }

    /* ── CURSOR ── */
    .cursor {
        width: 10px; height: 10px;
        background: var(--green-deep);
        border-radius: 50%; position: fixed;
        pointer-events: none; z-index: 9999;
        transform: translate(-50%, -50%);
        transition: width .3s var(--ease-expo), height .3s var(--ease-expo);
        mix-blend-mode: multiply;
    }
    .cursor-ring {
        width: 34px; height: 34px;
        border: 1.5px solid var(--green-deep);
        border-radius: 50%; position: fixed;
        pointer-events: none; z-index: 9998;
        transform: translate(-50%, -50%);
        opacity: 0.45;
        transition: width .35s var(--ease-expo), height .35s var(--ease-expo), opacity .3s;
    }
    @media (hover: none) { .cursor, .cursor-ring { display: none; } }

    /* ── NAV ── */
    .navbar {
        position: fixed; top: 0; width: 100%; z-index: 200;
        padding: 0 5%; height: 70px;
        display: flex; align-items: center; justify-content: space-between;
        transition: background .4s, box-shadow .4s;
    }
    .navbar.scrolled {
        background: rgba(255,255,255,0.96);
        backdrop-filter: blur(18px);
        box-shadow: 0 1px 0 var(--border), 0 4px 28px rgba(0,0,0,0.06);
    }
    .nav-logo {
        display: flex; align-items: center; gap: 10px;
        font-family: 'Instrument Serif', serif;
        font-size: 1.5rem; color: var(--green-deep);
        text-decoration: none;
    }
    .nav-logo-icon {
        width: 38px; height: 38px; background: var(--green-deep);
        border-radius: 11px; display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 700;
        transition: transform .35s var(--ease-expo), box-shadow .35s;
    }
    .nav-logo:hover .nav-logo-icon {
        transform: rotate(-8deg) scale(1.1);
        box-shadow: 0 8px 20px rgba(26,92,58,.3);
    }
    .nav-links { display: flex; gap: 2rem; list-style: none; }
    .nav-links a {
        text-decoration: none; color: var(--slate);
        font-size: .9rem; font-weight: 500;
        position: relative; padding-bottom: 3px;
        transition: color .2s;
    }
    .nav-links a::after {
        content:''; position: absolute;
        bottom: 0; left: 0; width: 0; height: 1.5px;
        background: var(--green-deep);
        transition: width .3s var(--ease-expo);
    }
    .nav-links a:hover { color: var(--green-deep); }
    .nav-links a:hover::after { width: 100%; }
    .nav-cta {
        background: var(--green-deep); color: white;
        border: none; padding: 10px 24px; border-radius: 50px;
        font-size: .875rem; font-weight: 600; cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        position: relative; overflow: hidden;
        transition: transform .2s, box-shadow .2s;
        text-decoration: none; display: inline-flex; align-items: center;
    }
    .nav-cta::after {
        content: ''; position: absolute;
        inset: 0; background: rgba(255,255,255,0.15);
        transform: translateX(-100%);
        transition: transform .4s var(--ease-expo);
    }
    .nav-cta:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(26,92,58,.3); }
    .nav-cta:hover::after { transform: translateX(100%); }

    /* ── SHARED ── */
    section { padding: 7rem 5%; }
    .section-inner { max-width: 1200px; margin: 0 auto; }
    .section-tag {
        font-family: 'Space Mono', monospace;
        font-size: .72rem; color: var(--green-bright);
        letter-spacing: .14em; text-transform: uppercase;
        margin-bottom: 1rem; display: block;
    }
    .section-title {
        font-family: 'Instrument Serif', serif;
        font-size: clamp(2rem, 3.5vw, 2.8rem);
        line-height: 1.15; color: var(--charcoal); margin-bottom: 1rem;
    }
    .section-sub {
        font-size: 1rem; color: var(--slate); line-height: 1.75; max-width: 520px;
    }

    /* ── FOOTER ── */
    footer { background: var(--charcoal); padding: 5rem 5% 2.5rem; }
    .footer-inner {
        max-width: 1200px; margin: 0 auto;
        display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 3rem;
    }
    .footer-logo {
        font-family: 'Instrument Serif', serif;
        font-size: 1.4rem; color: white;
        display: flex; align-items: center; gap: 10px;
        text-decoration: none; margin-bottom: 1rem;
    }
    .footer-logo-icon {
        width: 34px; height: 34px; background: var(--green-deep);
        border-radius: 9px; display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 700;
    }
    .footer-brand p { font-size: .85rem; color: rgba(255,255,255,.4); line-height: 1.75; }
    .footer-col h4 { color: white; font-size: .85rem; font-weight: 600; margin-bottom: 1.25rem; }
    .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: .7rem; }
    .footer-col a {
        text-decoration: none; color: rgba(255,255,255,.38);
        font-size: .85rem; display: inline-block;
        transition: color .2s, transform .2s;
    }
    .footer-col a:hover { color: var(--green-bright); transform: translateX(4px); }
    .footer-divider {
        max-width: 1200px; margin: 3rem auto 0;
        padding-top: 1.75rem; border-top: 1px solid rgba(255,255,255,.07);
        display: flex; justify-content: space-between; align-items: center;
        font-size: .78rem; color: rgba(255,255,255,.28);
    }
    @media (max-width: 768px) {
        .nav-links { display: none; }
        .footer-inner { grid-template-columns: 1fr 1fr; }
        .footer-divider { flex-direction: column; gap: .75rem; text-align: center; }
    }
    </style>
</head>
<body>

<div class="cursor" id="cursor"></div>
<div class="cursor-ring" id="cursorRing"></div>


<nav class="navbar" id="navbar">
    <a href="<?php echo e(url('/')); ?>" class="nav-logo">
        <div class="nav-logo-icon">S</div>
        SkillBantuin
    </a>
    <ul class="nav-links">
        <li><a href="#cara-kerja">Cara Kerja</a></li>
        <li><a href="#fitur">Fitur</a></li>
        <li><a href="#layanan">Layanan</a></li>
        <li><a href="#tim">Tim</a></li>
        <li><a href="#testimoni">Testimoni</a></li>
    </ul>
    
    <div id="navCta" style="display:flex;align-items:center;gap:.75rem;">
        
        <div id="navGuest" style="display:flex;align-items:center;gap:.75rem;">
            <a href="<?php echo e(route('login')); ?>" style="font-size:.875rem;font-weight:600;color:var(--green-deep);text-decoration:none;padding:8px 16px;border-radius:50px;border:1.5px solid var(--green-bright);transition:all .2s;" onmouseover="this.style.background='var(--green-light)'" onmouseout="this.style.background='transparent'">Masuk</a>
            <a href="<?php echo e(route('register')); ?>" class="nav-cta">Mulai Gratis</a>
        </div>
        
        <div id="navUser" style="display:none;align-items:center;gap:.75rem;">
            <a href="<?php echo e(route('dashboard')); ?>" class="nav-cta" style="display:inline-flex;align-items:center;gap:6px;">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Dashboard
            </a>
        </div>
    </div>
</nav>


<?php echo $__env->yieldContent('content'); ?>


<footer>
    <div class="footer-inner">
        <div class="footer-brand">
            <a href="<?php echo e(url('/')); ?>" class="footer-logo">
                <div class="footer-logo-icon">S</div>
                SkillBantuin
            </a>
            <p>Platform karir digital terkurasi untuk talenta Indonesia yang ingin berkembang dan perusahaan yang ingin menemukan yang terbaik.</p>
        </div>
        <div class="footer-col">
            <h4>Platform</h4>
            <ul>
                <li><a href="#">Curation Feed</a></li>
                <li><a href="#">Job Board</a></li>
                <li><a href="#">Messages</a></li>
                <li><a href="#">Profil Saya</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Layanan</h4>
            <ul>
                <li><a href="#">Career Coaching</a></li>
                <li><a href="#">CV Review</a></li>
                <li><a href="#">Talent Sourcing</a></li>
                <li><a href="#">Salary Benchmark</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Perusahaan</h4>
            <ul>
                <li><a href="#">Tentang Kami</a></li>
                <li><a href="#">Blog Karir</a></li>
                <li><a href="#">Karir di Sini</a></li>
                <li><a href="#">Kebijakan Privasi</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-divider">
        <span>© <?php echo e(date('Y')); ?> SkillBantuin. Seluruh hak cipta dilindungi.</span>
        <span>Made with 💚 in Indonesia</span>
    </div>
</footer>


<script>
document.addEventListener('DOMContentLoaded', () => {

    /* ── Custom Cursor ── */
    const cursor = document.getElementById('cursor');
    const ring   = document.getElementById('cursorRing');
    let mx=0, my=0, rx=0, ry=0;
    document.addEventListener('mousemove', e => {
        mx = e.clientX; my = e.clientY;
        cursor.style.left = mx+'px'; cursor.style.top = my+'px';
    });
    (function tick() {
        rx += (mx-rx)*.1; ry += (my-ry)*.1;
        ring.style.left = rx+'px'; ring.style.top = ry+'px';
        requestAnimationFrame(tick);
    })();
    document.querySelectorAll('a,button,.step-card,.service-card,.testi-card,.team-card,.feature-item').forEach(el => {
        el.addEventListener('mouseenter', () => {
            cursor.style.width='18px'; cursor.style.height='18px';
            ring.style.width='50px'; ring.style.height='50px'; ring.style.opacity='.25';
        });
        el.addEventListener('mouseleave', () => {
            cursor.style.width='10px'; cursor.style.height='10px';
            ring.style.width='34px'; ring.style.height='34px'; ring.style.opacity='.45';
        });
    });

    /* ── Navbar scroll ── */
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => navbar.classList.toggle('scrolled', scrollY>40), {passive:true});

    /* ── Feature tab ── */
    document.querySelectorAll('.feature-item').forEach(el => {
        el.addEventListener('click', () => {
            document.querySelectorAll('.feature-item').forEach(i => i.classList.remove('active'));
            el.classList.add('active');
        });
    });

});
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
<script>
// ── Auth-aware navbar ──────────────────────────────────────────────────────
(function() {
    const token = localStorage.getItem('sb_token');
    if (token) {
        document.getElementById('navGuest').style.display = 'none';
        document.getElementById('navUser').style.display  = 'flex';
    }
})();
</script>
</body>
</html>
<?php /**PATH D:\Apps\Appslastttt\Apps\apps\backup\SkillBantuin-Final-v2\laravel12-app\resources\views/layouts/app.blade.php ENDPATH**/ ?>