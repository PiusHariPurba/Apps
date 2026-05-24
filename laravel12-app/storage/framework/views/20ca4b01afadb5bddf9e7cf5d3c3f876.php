<?php $__env->startSection('title', 'Daftar Gratis — SkillBantuin'); ?>

<?php $__env->startSection('content'); ?>
<section class="auth-section">
    <div class="auth-orb auth-orb--1"></div>
    <div class="auth-orb auth-orb--2"></div>
    <div class="auth-grain"></div>

    <div class="auth-card gsap-auth">
        <a href="<?php echo e(url('/')); ?>" class="auth-logo">
            <div class="auth-logo-icon">S</div>
            <span>SkillBantuin</span>
        </a>

        <h1 class="auth-title">Bergabung Gratis</h1>
        <p class="auth-sub">Buat akun dan temukan peluang karir terbaik untukmu.</p>

        <form id="registerForm" class="auth-form" novalidate>
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" placeholder="Contoh: Budi Santoso" required autofocus>
                <span class="form-error" id="error-name"></span>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="nama@email.com" required>
                <span class="form-error" id="error-email"></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" required>
                    <button type="button" class="toggle-pass" onclick="togglePassword('password', this)">👁</button>
                </div>
                <span class="form-error" id="error-password"></span>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <div class="password-wrap">
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                    <button type="button" class="toggle-pass" onclick="togglePassword('password_confirmation', this)">👁</button>
                </div>
                <span class="form-error" id="error-password_confirmation"></span>
            </div>

            <div class="form-group" style="flex-direction:row; align-items:flex-start; gap:10px;">
                <label class="remember" style="margin:0;">
                    <input type="checkbox" name="terms" id="terms" required>
                    <span class="checkmark"></span>
                </label>
                <span style="font-size:.82rem;color:var(--slate);line-height:1.5;">
                    Saya setuju dengan <a href="#" style="color:var(--green-deep);font-weight:600;text-decoration:none;">Syarat & Ketentuan</a> dan <a href="#" style="color:var(--green-deep);font-weight:600;text-decoration:none;">Kebijakan Privasi</a> SkillBantuin.
                </span>
            </div>
            <span class="form-error" id="error-terms" style="margin-top:-8px;"></span>

            <button type="submit" class="btn-auth" id="btnRegister">
                <span class="btn-text">Daftar Sekarang</span>
                <span class="btn-loader" style="display:none;">
                    <svg width="20" height="20" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" fill="none" stroke-dasharray="31.4 31.4" transform="rotate(-90 12 12)"><animateTransform attributeName="transform" type="rotate" from="0 12 12" to="360 12 12" dur="1s" repeatCount="indefinite"/></circle></svg>
                </span>
            </button>
        </form>

        <div class="auth-divider"><span>atau daftar dengan</span></div>

        <div class="social-login">
            <button type="button" class="btn-social btn-google" onclick="socialLogin('google')">
                <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                Google
            </button>
            <button type="button" class="btn-social btn-github" onclick="socialLogin('github')">
                <svg width="18" height="18" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0 1 12 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0 0 22 12.017C22 6.484 17.522 2 12 2z"/></svg>
                GitHub
            </button>
        </div>

        <p class="auth-footer">
            Sudah punya akun? <a href="<?php echo e(route('login')); ?>">Masuk di sini</a>
        </p>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* Menggunakan style yang sama persis dengan login.blade.php */
.auth-section {
    min-height: 100vh;
    background: var(--green-pale);
    display: flex; align-items: center; justify-content: center;
    padding: 100px 5% 40px;
    position: relative; overflow: hidden;
}
.auth-orb {
    position: absolute; border-radius: 50%; pointer-events: none; filter: blur(80px);
}
.auth-orb--1 {
    width: 500px; height: 500px; top: -150px; right: -100px;
    background: radial-gradient(circle, rgba(61,166,104,.18), transparent 70%);
    animation: orbDrift1 12s ease-in-out infinite;
}
.auth-orb--2 {
    width: 350px; height: 350px; bottom: -100px; left: -80px;
    background: radial-gradient(circle, rgba(26,92,58,.12), transparent 70%);
    animation: orbDrift2 10s ease-in-out infinite 2s;
}
.auth-grain {
    position: absolute; inset: 0; pointer-events: none; opacity: .03;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='300' height='300'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='300' height='300' filter='url(%23n)'/%3E%3C/svg%3E");
}
.auth-card {
    background: white; border-radius: 26px; padding: 2.75rem 2.5rem;
    width: 100%; max-width: 460px;
    box-shadow: 0 24px 70px rgba(0,0,0,.08), 0 4px 16px rgba(0,0,0,.04);
    border: 1px solid var(--border);
    position: relative; z-index: 1;
}
.auth-logo {
    display: inline-flex; align-items: center; gap: 10px;
    font-family: 'Instrument Serif', serif; font-size: 1.4rem;
    color: var(--green-deep); text-decoration: none; margin-bottom: 1.75rem;
}
.auth-logo-icon {
    width: 36px; height: 36px; background: var(--green-deep);
    border-radius: 10px; display: flex; align-items: center; justify-content: center;
    color: white; font-weight: 700; font-size: 1rem;
}
.auth-title {
    font-family: 'Instrument Serif', serif; font-size: 1.65rem;
    color: var(--charcoal); margin-bottom: .4rem; line-height: 1.2;
}
.auth-sub { font-size: .9rem; color: var(--mist); margin-bottom: 1.75rem; }

.auth-form { display: flex; flex-direction: column; gap: 1.1rem; }
.form-group { display: flex; flex-direction: column; gap: 6px; }
.form-group label {
    font-size: .78rem; font-weight: 600; color: var(--slate); text-transform: uppercase; letter-spacing: .06em;
}
.form-group input {
    height: 48px; padding: 0 14px; border-radius: 14px;
    border: 1.5px solid var(--border); background: var(--off-white);
    font-family: 'DM Sans', sans-serif; font-size: .9rem; color: var(--charcoal);
    transition: border-color .25s, box-shadow .25s, background .25s;
    outline: none;
}
.form-group input:focus {
    border-color: var(--green-bright); background: white;
    box-shadow: 0 0 0 4px rgba(61,166,104,.1);
}
.form-group input::placeholder { color: var(--mist); opacity: .7; }
.password-wrap { position: relative; }
.password-wrap input { width: 100%; padding-right: 44px; }
.toggle-pass {
    position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
    background: none; border: none; cursor: pointer; font-size: 1rem;
    opacity: .5; transition: opacity .2s; padding: 4px;
}
.toggle-pass:hover { opacity: 1; }
.form-error {
    font-size: .75rem; color: #e53935; min-height: 16px; display: block;
}

.btn-auth {
    height: 50px; border-radius: 50px; border: none;
    background: var(--green-deep); color: white;
    font-family: 'DM Sans', sans-serif; font-size: .95rem; font-weight: 600;
    cursor: pointer; position: relative; overflow: hidden;
    transition: transform .25s var(--ease-expo), box-shadow .25s;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    margin-top: .25rem;
}
.btn-auth:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(26,92,58,.28); }
.btn-auth:active { transform: translateY(0); }
.btn-auth:disabled { opacity: .7; cursor: not-allowed; transform: none; }

.auth-divider {
    display: flex; align-items: center; gap: 1rem;
    margin: 1.5rem 0; color: var(--mist); font-size: .78rem;
}
.auth-divider::before, .auth-divider::after {
    content: ''; flex: 1; height: 1px; background: var(--border);
}

.social-login { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }
.btn-social {
    height: 44px; border-radius: 12px; border: 1.5px solid var(--border);
    background: white; display: flex; align-items: center; justify-content: center; gap: 8px;
    font-family: 'DM Sans', sans-serif; font-size: .85rem; font-weight: 600;
    color: var(--charcoal); cursor: pointer; transition: all .2s;
}
.btn-social:hover { border-color: var(--green-bright); background: var(--green-light); transform: translateY(-1px); }

.auth-footer {
    text-align: center; margin-top: 1.75rem; font-size: .88rem; color: var(--slate);
}
.auth-footer a { color: var(--green-deep); font-weight: 600; text-decoration: none; }
.auth-footer a:hover { text-decoration: underline; }

.alert {
    padding: 12px 14px; border-radius: 12px; font-size: .85rem; margin-bottom: 1rem;
    display: none; align-items: center; gap: 8px;
}
.alert-error { background: #fdecea; color: #c62828; border: 1px solid #f5c6cb; display: flex; }
.alert-success { background: #e8f5ee; color: var(--green-deep); border: 1px solid var(--border); display: flex; }

.remember {
    display: flex; align-items: center; gap: 8px; cursor: pointer;
    color: var(--slate); font-weight: 500; position: relative;
}
.remember input { position: absolute; opacity: 0; width: 0; height: 0; }
.checkmark {
    width: 18px; height: 18px; border-radius: 5px;
    border: 1.5px solid var(--border); background: var(--off-white);
    display: flex; align-items: center; justify-content: center;
    transition: all .2s; flex-shrink: 0;
}
.remember input:checked + .checkmark {
    background: var(--green-deep); border-color: var(--green-deep);
}
.remember input:checked + .checkmark::after {
    content: '✓'; color: white; font-size: .7rem; font-weight: 700;
}

@media (max-width: 480px) {
    .auth-card { padding: 2rem 1.5rem; border-radius: 20px; }
    .social-login { grid-template-columns: 1fr; }
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    gsap.fromTo('.gsap-auth', { opacity: 0, y: 40, scale: 0.97 }, {
        opacity: 1, y: 0, scale: 1, duration: 1, ease: "expo.out", delay: 0.1
    });

    const form = document.getElementById('registerForm');
    const btn = document.getElementById('btnRegister');
    const btnText = btn.querySelector('.btn-text');
    const btnLoader = btn.querySelector('.btn-loader');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors();

        const data = {
            name: form.name.value.trim(),
            email: form.email.value.trim(),
            password: form.password.value,
            password_confirmation: form.password_confirmation.value,
            terms: form.terms.checked
        };

        let hasError = false;
        if (!data.name) { showError('name', 'Nama lengkap wajib diisi'); hasError = true; }
        if (!data.email) { showError('email', 'Email wajib diisi'); hasError = true; }
        if (!data.password) { showError('password', 'Password wajib diisi'); hasError = true; }
        else if (data.password.length < 8) { showError('password', 'Password minimal 8 karakter'); hasError = true; }
        if (data.password !== data.password_confirmation) { showError('password_confirmation', 'Konfirmasi password tidak cocok'); hasError = true; }
        if (!data.terms) { showError('terms', 'Anda harus menyetujui syarat & ketentuan'); hasError = true; }
        if (hasError) return;

        setLoading(true);

        try {
            const res = await fetch('/api/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value
                },
                body: JSON.stringify(data)
            });
            const json = await res.json();

            if (!res.ok) {
                if (json.errors) {
                    Object.keys(json.errors).forEach(key => showError(key, json.errors[key][0]));
                } else {
                    showAlert(json.message || 'Pendaftaran gagal.', 'error');
                }
            } else {
                localStorage.setItem('sb_token', json.token);
                localStorage.setItem('sb_user', JSON.stringify(json.user));
                showAlert('Pendaftaran berhasil! Mengalihkan...', 'success');
                setTimeout(() => window.location.href = json.redirect || '/', 800);
            }
        } catch (err) {
            showAlert('Terjadi kesalahan jaringan. Coba lagi.', 'error');
        } finally {
            setLoading(false);
        }
    });

    function setLoading(v) {
        btn.disabled = v;
        btnText.style.display = v ? 'none' : 'inline';
        btnLoader.style.display = v ? 'inline' : 'none';
    }
    function showError(field, msg) {
        const el = document.getElementById('error-' + field);
        if (el) el.textContent = msg;
    }
    function clearErrors() {
        document.querySelectorAll('.form-error').forEach(el => el.textContent = '');
        document.querySelectorAll('.alert').forEach(el => el.remove());
    }
    function showAlert(msg, type) {
        const div = document.createElement('div');
        div.className = 'alert alert-' + type;
        div.textContent = msg;
        form.insertBefore(div, form.firstChild);
    }
});

function togglePassword(id, btn) {
    const input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.textContent = input.type === 'password' ? '👁' : '🙈';
}
function socialLogin(provider) {
    window.location.href = '/auth/' + provider + '/redirect';
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Apps\Appslastttt\Apps\apps\backup\SkillBantuin-Final-v2\laravel12-app\resources\views/autenti/register.blade.php ENDPATH**/ ?>