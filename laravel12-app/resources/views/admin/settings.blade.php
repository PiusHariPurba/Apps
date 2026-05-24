@extends('admin.layout')
@section('title', 'Settings')

@section('content')

<div class="adm-page-header">
    <h1>Settings</h1>
    <p>Platform configuration and admin profile.</p>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
    {{-- Admin Profile --}}
    <div class="adm-card">
        <div class="adm-card-header">
            <span class="adm-card-title">Admin Profile</span>
        </div>
        <div class="adm-card-body">
            <div class="adm-form-group">
                <label class="adm-form-label">Name</label>
                <input class="adm-form-control" id="settingName" disabled>
            </div>
            <div class="adm-form-group">
                <label class="adm-form-label">Email</label>
                <input class="adm-form-control" id="settingEmail" disabled>
            </div>
            <div class="adm-form-group">
                <label class="adm-form-label">Role</label>
                <input class="adm-form-control" id="settingRole" disabled>
            </div>
            <div class="adm-form-group">
                <label class="adm-form-label">Status</label>
                <input class="adm-form-control" id="settingStatus" disabled>
            </div>
        </div>
    </div>

    {{-- Platform Info --}}
    <div class="adm-card">
        <div class="adm-card-header">
            <span class="adm-card-title">Platform Information</span>
        </div>
        <div class="adm-card-body">
            <div style="display:grid;gap:1rem;">
                <div style="display:flex;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid var(--border);">
                    <span style="color:var(--ink-muted);font-size:.85rem;">Platform</span>
                    <span style="font-weight:600;">SkillBantuin</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid var(--border);">
                    <span style="color:var(--ink-muted);font-size:.85rem;">Backend</span>
                    <span style="font-weight:600;">Laravel 12</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid var(--border);">
                    <span style="color:var(--ink-muted);font-size:.85rem;">Mobile App</span>
                    <span style="font-weight:600;">Flutter</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid var(--border);">
                    <span style="color:var(--ink-muted);font-size:.85rem;">Auth</span>
                    <span style="font-weight:600;">Sanctum Token</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:.75rem 0;border-bottom:1px solid var(--border);">
                    <span style="color:var(--ink-muted);font-size:.85rem;">Review System</span>
                    <span style="font-weight:600;">Mutual (Client ↔ Freelancer)</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:.75rem 0;">
                    <span style="color:var(--ink-muted);font-size:.85rem;">Suspended Check</span>
                    <span class="badge badge-green">Active</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Stats Overview --}}
<div class="adm-card" style="margin-top:1rem;">
    <div class="adm-card-header">
        <span class="adm-card-title">Quick System Stats</span>
        <button class="adm-btn adm-btn-outline adm-btn-sm" onclick="loadQuickStats()">Refresh</button>
    </div>
    <div class="adm-card-body" id="quickStatsBody">
        <div class="adm-loader"><div class="adm-spinner"></div></div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    loadProfile();
    loadQuickStats();
});

function loadProfile() {
    if (ADM.user) {
        document.getElementById('settingName').value = ADM.user.name || '';
        document.getElementById('settingEmail').value = ADM.user.email || '';
        document.getElementById('settingRole').value = (ADM.user.role || 'admin') + (ADM.user.is_admin ? ' (Admin)' : '');
        document.getElementById('settingStatus').value = ADM.user.status || 'active';
    }
}

function loadQuickStats() {
    const el = document.getElementById('quickStatsBody');
    el.innerHTML = '<div class="adm-loader"><div class="adm-spinner"></div></div>';

    ADM.api('GET', '/admin/stats').then(d => {
        const s = d.data;
        el.innerHTML = `
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:1.5rem;">
                <div><span style="color:var(--ink-faint);font-size:.78rem;display:block;">Total Users</span><strong style="font-size:1.3rem;">${s.users.total}</strong></div>
                <div><span style="color:var(--ink-faint);font-size:.78rem;display:block;">Clients</span><strong style="font-size:1.3rem;">${s.users.clients}</strong></div>
                <div><span style="color:var(--ink-faint);font-size:.78rem;display:block;">Freelancers</span><strong style="font-size:1.3rem;">${s.users.freelancers}</strong></div>
                <div><span style="color:var(--ink-faint);font-size:.78rem;display:block;">Active Users</span><strong style="font-size:1.3rem;">${s.users.active}</strong></div>
                <div><span style="color:var(--ink-faint);font-size:.78rem;display:block;">Total Tasks</span><strong style="font-size:1.3rem;">${s.tasks.total}</strong></div>
                <div><span style="color:var(--ink-faint);font-size:.78rem;display:block;">Open Tasks</span><strong style="font-size:1.3rem;">${s.tasks.open}</strong></div>
                <div><span style="color:var(--ink-faint);font-size:.78rem;display:block;">Ongoing</span><strong style="font-size:1.3rem;">${s.tasks.ongoing}</strong></div>
                <div><span style="color:var(--ink-faint);font-size:.78rem;display:block;">Completed</span><strong style="font-size:1.3rem;">${s.tasks.completed}</strong></div>
                <div><span style="color:var(--ink-faint);font-size:.78rem;display:block;">Total Offers</span><strong style="font-size:1.3rem;">${s.offers.total}</strong></div>
                <div><span style="color:var(--ink-faint);font-size:.78rem;display:block;">Pending Offers</span><strong style="font-size:1.3rem;">${s.offers.pending}</strong></div>
                <div><span style="color:var(--ink-faint);font-size:.78rem;display:block;">Revenue</span><strong style="font-size:1.3rem;">Rp ${ADM.fmt(s.payments.total_revenue)}</strong></div>
                <div><span style="color:var(--ink-faint);font-size:.78rem;display:block;">Pending Payments</span><strong style="font-size:1.3rem;">${s.payments.pending_count}</strong></div>
            </div>
        `;
    }).catch(() => {
        el.innerHTML = '<p style="color:var(--red);text-align:center;">Failed to load stats.</p>';
    });
}
</script>
@endpush
