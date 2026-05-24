@extends('layouts.app')

@section('title', 'Reset Password — SkillBantuin')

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

        {{-- Form state --}}
        <div id="stateForm">
            <h1 class="auth-title">Buat Password Baru</h1>
            <p class="auth-sub">Masukkan password baru yang kuat untuk akunmu. Gunakan kombinasi huruf besar, huruf kecil, dan angka.</p>

            <form id="resetForm" class="auth-form" novalidate onsubmit="return false;">
                <input type="hidden" id="token" value="{{ $token ?? '' }}">
                <input type="hidden" id="emailHidden" value="{{ $email ?? '' }}">

                {{-- Email field (prefilled, readonly if from URL param) --}}
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email"
                        value="{{ $email ?? '' }}"
                        placeholder="nama@email.com"
                        {{ isset($email) ? 'readonly style=background:var(--off-white);' : '' }}
                        required>
                    <span class="form-error" id="error-email"></span>
                </div>

                <div class="form-group">
                    <label for="password">Password Baru</label>
                    <div class="password-wrap">
                        <input type="password" id="password" name="password"
                            placeholder="min. 8 karakter" required autocomplete="new-password">
                        <button type="button" class="toggle-pass" onclick="togglePassword('password', this)">👁</button>
                    </div>
                    <span class="form-error" id="error-password"></span>

                    {{-- Password strength indicator --}}
                    <div id="strengthBar" style="margin-top:.5rem;display:none;">
                        <div style="height:4px;background:var(--border);border-radius:2px;overflow:hidden;margin-bottom:.25rem;">
                            <div id="strengthFill" style="height:100%;width:0%;transition:width .3s,background .3s;border-radius:2px;"></div>
                        </div>
                        <span id="strengthLabel" style="font-size:.72rem;color:var(--mist);"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password Baru</label>
                    <div class="password-wrap">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="ketik ulang password baru" required autocomplete="new-password">
                        <button type="button" class="toggle-pass" onclick="togglePassword('password_confirmation', this)">👁</button>
                    </div>
                    <span class="form-error" id="error-confirm"></span>
                </div>

                <button type="submit" class="btn-auth" id="btnReset" onclick="doReset()">
                    <span class="btn-text">Reset Password</span>
                    <span class="btn-loader" style="display:none;">
                        <svg width="20" height="20" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" fill="none" stroke-dasharray="31.4 31.4" transform="rotate(-90 12 12)"><animateTransform attributeName="transform" type="rotate" from="0 12 12" to="360 12 12" dur="1s" repeatCount="indefinite"/></circle></svg>
                    </span>
                </button>
            </form>
        </div>

        {{-- Invalid/expired token state --}}
        <div id="stateInvalid" style="display:none;text-align:center;">
            <div style="width:64px;height:64px;background:#fdecea;border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#c62828" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            </div>
            <h2 style="font-family:'Instrument Serif',serif;font-size:1.5rem;color:var(--charcoal);margin-bottom:.5rem;">Link Tidak Valid</h2>
            <p style="font-size:.875rem;color:var(--mist);line-height:1.7;margin-bottom:1.5rem;" id="invalidMsg">
                Link reset password sudah kadaluarsa atau tidak valid. Silakan minta link baru.
            </p>
            <a href="{{ route('password.request') }}" class="btn-auth" style="text-decoration:none;display:block;text-align:center;">
                Minta Link Baru
            </a>
        </div>

        {{-- Success state --}}
        <div id="stateSuccess" style="display:none;text-align:center;">
            <div style="width:64px;height:64px;background:var(--green-light);border-radius:20px;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--green-deep)" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h2 style="font-family:'Instrument Serif',serif;font-size:1.5rem;color:var(--charcoal);margin-bottom:.5rem;">Password Berhasil Direset!</h2>
            <p style="font-size:.875rem;color:var(--mist);line-height:1.7;margin-bottom:.5rem;">
                Password barumu sudah aktif. Semua sesi lama sudah dicabut otomatis untuk keamanan akun.
            </p>
            <p style="font-size:.8rem;color:var(--mist);margin-bottom:1.5rem;">
                Dialihkan ke halaman login dalam <span id="countdown">5</span> detik...
            </p>
            <a href="{{ route('login') }}" class="btn-auth" style="text-decoration:none;display:block;text-align:center;">
                Masuk Sekarang
            </a>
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
// Check if token exists from URL
const urlToken = new URLSearchParams(window.location.search).get('token');
const urlEmail = new URLSearchParams(window.location.search).get('email');
if (urlToken) document.getElementById('token').value = urlToken;
if (urlEmail) {
    document.getElementById('email').value = urlEmail;
    document.getElementById('emailHidden').value = urlEmail;
}

// If no token in URL and no token in hidden field, show invalid state
if (!document.getElementById('token').value) {
    document.getElementById('stateForm').style.display   = 'none';
    document.getElementById('stateInvalid').style.display = 'block';
    document.getElementById('invalidMsg').textContent = 'Link tidak valid. Tidak ada token reset yang ditemukan.';
}

// ── Password strength ──────────────────────────────────────────────────────
document.getElementById('password').addEventListener('input', function () {
    const val = this.value;
    const bar  = document.getElementById('strengthBar');
    const fill = document.getElementById('strengthFill');
    const lbl  = document.getElementById('strengthLabel');

    if (!val) { bar.style.display = 'none'; return; }
    bar.style.display = 'block';

    let score = 0;
    if (val.length >= 8)         score++;
    if (val.length >= 12)        score++;
    if (/[A-Z]/.test(val))       score++;
    if (/[0-9]/.test(val))       score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { pct:'20%', color:'#e53935', label:'Sangat Lemah' },
        { pct:'40%', color:'#f57c00', label:'Lemah' },
        { pct:'60%', color:'#f9a825', label:'Cukup' },
        { pct:'80%', color:'#43a047', label:'Kuat' },
        { pct:'100%',color:'#1b5e20', label:'Sangat Kuat' },
    ];
    const lvl = levels[Math.min(score - 1, 4)] || levels[0];
    fill.style.width      = lvl.pct;
    fill.style.background = lvl.color;
    lbl.textContent       = lvl.label;
    lbl.style.color       = lvl.color;
});

// ── Submit reset ───────────────────────────────────────────────────────────
function doReset() {
    const token    = document.getElementById('token').value;
    const email    = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirm  = document.getElementById('password_confirmation').value;

    // Clear errors
    ['email','password','confirm'].forEach(id => {
        document.getElementById('error-' + id).textContent = '';
    });

    let valid = true;
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        document.getElementById('error-email').textContent = 'Masukkan email yang valid.';
        valid = false;
    }
    if (password.length < 8) {
        document.getElementById('error-password').textContent = 'Password minimal 8 karakter.';
        valid = false;
    }
    if (!/[A-Z]/.test(password)) {
        document.getElementById('error-password').textContent = 'Password harus mengandung minimal satu huruf besar.';
        valid = false;
    }
    if (!/[0-9]/.test(password)) {
        document.getElementById('error-password').textContent = 'Password harus mengandung minimal satu angka.';
        valid = false;
    }
    if (password !== confirm) {
        document.getElementById('error-confirm').textContent = 'Konfirmasi password tidak cocok.';
        valid = false;
    }
    if (!valid) return;

    const btn = document.getElementById('btnReset');
    btn.querySelector('.btn-text').style.display   = 'none';
    btn.querySelector('.btn-loader').style.display = 'inline-block';
    btn.disabled = true;

    fetch('/api/reset-password', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body:    JSON.stringify({
            token,
            email,
            password,
            password_confirmation: confirm,
        }),
    }).then(r => r.json()).then(d => {
        if (d.success) {
            // Clear any stored token
            localStorage.removeItem('sb_token');
            localStorage.removeItem('sb_user');

            document.getElementById('stateForm').style.display    = 'none';
            document.getElementById('stateSuccess').style.display = 'block';

            // Countdown redirect
            let sec = 5;
            const t = setInterval(() => {
                document.getElementById('countdown').textContent = --sec;
                if (sec <= 0) { clearInterval(t); window.location.href = '/login'; }
            }, 1000);
        } else {
            const errMsg = d.message || 'Gagal mereset password.';
            const tokenErrors = ['Token tidak valid', 'kadaluarsa', 'INVALID_TOKEN'];
            if (tokenErrors.some(e => errMsg.includes(e))) {
                document.getElementById('stateForm').style.display    = 'none';
                document.getElementById('stateInvalid').style.display = 'block';
                document.getElementById('invalidMsg').textContent     = errMsg;
            } else {
                document.getElementById('error-password').textContent = errMsg;
            }
        }
    }).catch(() => {
        document.getElementById('error-password').textContent = 'Terjadi kesalahan. Periksa koneksi internet kamu.';
    }).finally(() => {
        btn.querySelector('.btn-text').style.display   = 'inline';
        btn.querySelector('.btn-loader').style.display = 'none';
        btn.disabled = false;
    });
}

// ── Enter key support ──────────────────────────────────────────────────────
['password','password_confirmation'].forEach(id => {
    document.getElementById(id)?.addEventListener('keydown', e => {
        if (e.key === 'Enter') { e.preventDefault(); doReset(); }
    });
});
</script>
@endpush
