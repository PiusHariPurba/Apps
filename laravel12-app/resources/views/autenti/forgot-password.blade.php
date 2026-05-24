@extends('layouts.app')

@section('title', 'Lupa Password — SkillBantuin')

@section('content')
<section class="auth-section">
    <div class="auth-orb auth-orb--1"></div>
    <div class="auth-orb auth-orb--2"></div>
    <div class="auth-grain"></div>

    <div class="auth-card gsap-auth">
        <a href="{{ url('/') }}" class="auth-logo">
            <div class="auth-logo-icon">S</div>
            <span>SkillBantuin</span>
        </a>

        {{-- Step 1: Input email --}}
        <div id="stepEmail">
            <h1 class="auth-title">Lupa Password?</h1>
            <p class="auth-sub">Tenang, itu wajar. Masukkan emailmu dan kami kirimkan link untuk reset password.</p>

            <form id="forgotForm" class="auth-form" novalidate onsubmit="return false;">
                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" placeholder="nama@email.com" required autofocus autocomplete="email">
                    <span class="form-error" id="error-email"></span>
                </div>

                <button type="submit" class="btn-auth" id="btnForgot" onclick="sendResetLink()">
                    <span class="btn-text">Kirim Link Reset</span>
                    <span class="btn-loader" style="display:none;">
                        <svg width="20" height="20" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" fill="none" stroke-dasharray="31.4 31.4" transform="rotate(-90 12 12)"><animateTransform attributeName="transform" type="rotate" from="0 12 12" to="360 12 12" dur="1s" repeatCount="indefinite"/></circle></svg>
                    </span>
                </button>
            </form>
        </div>

        {{-- Step 2: Success state --}}
        <div id="stepSuccess" style="display:none; text-align:center;">
            <div style="width:64px;height:64px;background:var(--green-light);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--green-deep)" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h2 style="font-family:'Instrument Serif',serif;font-size:1.5rem;color:var(--charcoal);margin-bottom:.5rem;">Link Terkirim!</h2>
            <p style="font-size:.875rem;color:var(--mist);line-height:1.7;margin-bottom:1.5rem;">
                Kami sudah mengirimkan link reset password ke <strong id="sentEmailDisplay" style="color:var(--charcoal);"></strong>.
                Cek inbox atau folder spam kamu.
            </p>
            <div style="background:var(--off-white);border-radius:12px;padding:1rem;font-size:.8rem;color:var(--slate);line-height:1.7;margin-bottom:1.5rem;text-align:left;">
                <strong style="color:var(--charcoal);">Tidak menerima email?</strong><br>
                • Cek folder <em>Spam</em> atau <em>Junk</em><br>
                • Pastikan email yang dimasukkan sudah benar<br>
                • Tunggu beberapa menit, kadang ada delay
            </div>
            <button class="btn-auth" onclick="resendLink()" id="btnResend">
                <span class="btn-text">Kirim Ulang Link</span>
                <span class="btn-loader" style="display:none;">
                    <svg width="20" height="20" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" fill="none" stroke-dasharray="31.4 31.4" transform="rotate(-90 12 12)"><animateTransform attributeName="transform" type="rotate" from="0 12 12" to="360 12 12" dur="1s" repeatCount="indefinite"/></circle></svg>
                </span>
            </button>
        </div>

        <div class="auth-footer" style="margin-top:1.5rem;text-align:center;font-size:.85rem;color:var(--mist);">
            Ingat passwordmu?
            <a href="{{ route('login') }}" style="color:var(--green-deep);font-weight:600;text-decoration:none;margin-left:4px;">Masuk Sekarang</a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
let lastEmail = '';

function sendResetLink(isResend = false) {
    const email    = isResend ? lastEmail : document.getElementById('email').value.trim();
    const errEl    = document.getElementById('error-email');
    const btnId    = isResend ? 'btnResend' : 'btnForgot';
    const btn      = document.getElementById(btnId);

    if (errEl) errEl.textContent = '';

    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        if (errEl) errEl.textContent = 'Masukkan alamat email yang valid.';
        return;
    }

    btn.querySelector('.btn-text').style.display   = 'none';
    btn.querySelector('.btn-loader').style.display = 'inline-block';
    btn.disabled = true;

    fetch('/api/forgot-password', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body:    JSON.stringify({ email }),
    }).then(r => r.json()).then(d => {
        if (d.success) {
            lastEmail = email;
            document.getElementById('sentEmailDisplay').textContent = email;
            document.getElementById('stepEmail').style.display   = 'none';
            document.getElementById('stepSuccess').style.display = 'block';

            if (isResend) {
                showToast('Link reset password dikirim ulang!');
                // Cooldown 60 detik
                let sec = 60;
                btn.disabled = true;
                const t = setInterval(() => {
                    btn.querySelector('.btn-text').textContent = `Kirim Ulang (${--sec}s)`;
                    if (sec <= 0) { clearInterval(t); btn.disabled = false; btn.querySelector('.btn-text').textContent = 'Kirim Ulang Link'; }
                }, 1000);
            }
        } else {
            if (errEl) errEl.textContent = d.message || 'Gagal mengirim email. Coba lagi.';
        }
    }).catch(() => {
        if (errEl) errEl.textContent = 'Terjadi kesalahan. Periksa koneksi internet kamu.';
    }).finally(() => {
        btn.querySelector('.btn-text').style.display   = 'inline';
        btn.querySelector('.btn-loader').style.display = 'none';
        if (!isResend) btn.disabled = false;
    });
}

function resendLink() { sendResetLink(true); }

function showToast(msg) {
    const el = document.createElement('div');
    el.style.cssText = 'position:fixed;bottom:1.5rem;right:1.5rem;background:var(--green-deep);color:white;padding:.875rem 1.25rem;border-radius:12px;font-size:.875rem;font-weight:500;z-index:9999;box-shadow:0 8px 24px rgba(0,0,0,.1);';
    el.textContent = msg;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 3500);
}

// Enter key support
document.getElementById('email')?.addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); sendResetLink(); }
});
</script>
@endpush
