@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')

<div class="adm-page-header">
    <h1>Admin Console Overview</h1>
    <p>Monitor platform activity, user growth, and active projects.</p>
</div>

{{-- ── STATS ── --}}
<div class="adm-stats" id="statsGrid">
    <div class="adm-stat-card">
        <div>
            <div class="adm-stat-label">Total Users</div>
            <div class="adm-stat-value" id="statUsers">-</div>
            <div class="adm-stat-delta up" id="statUsersDelta">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/></svg>
                <span>vs last month</span>
            </div>
        </div>
        <div class="adm-stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
    </div>
    <div class="adm-stat-card">
        <div>
            <div class="adm-stat-label">Active Projects</div>
            <div class="adm-stat-value" id="statProjects">-</div>
            <div class="adm-stat-delta up" id="statProjectsDelta">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/></svg>
                <span>vs last month</span>
            </div>
        </div>
        <div class="adm-stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        </div>
    </div>
    <div class="adm-stat-card">
        <div>
            <div class="adm-stat-label">Job Postings</div>
            <div class="adm-stat-value" id="statJobs">-</div>
            <div class="adm-stat-delta up" id="statJobsDelta">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/></svg>
                <span>vs last month</span>
            </div>
        </div>
        <div class="adm-stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
    </div>
    <div class="adm-stat-card">
        <div>
            <div class="adm-stat-label">Monthly Revenue</div>
            <div class="adm-stat-value" id="statRevenue">-</div>
            <div class="adm-stat-delta up" id="statRevenueDelta">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/></svg>
                <span>vs last month</span>
            </div>
        </div>
        <div class="adm-stat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
        </div>
    </div>
</div>

{{-- ── CONTENT GRID ── --}}
<div class="adm-grid-2">
    {{-- Recent Projects Progress --}}
    <div class="adm-card">
        <div class="adm-card-header">
            <span class="adm-card-title">Recent Projects Progress</span>
            <a href="{{ route('admin.projects') }}" class="adm-card-action">View All</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Project Name</th>
                        <th>Client / Freelancer</th>
                        <th>Status</th>
                        <th>Progress</th>
                    </tr>
                </thead>
                <tbody id="recentProjects">
                    <tr><td colspan="4" class="adm-loader"><div class="adm-spinner"></div></td></tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- System Activity --}}
    <div class="adm-card">
        <div class="adm-card-header">
            <span class="adm-card-title">System Activity</span>
        </div>
        <div class="adm-card-body">
            <div class="adm-timeline" id="activityTimeline">
                <div class="adm-loader"><div class="adm-spinner"></div></div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    loadStats();
    loadRecentProjects();
    loadActivity();
});

function loadStats() {
    ADM.api('GET', '/admin/stats').then(d => {
        const s = d.data;
        document.getElementById('statUsers').textContent = ADM.fmt(s.users.total);
        document.getElementById('statProjects').textContent = ADM.fmt(s.tasks.ongoing);
        document.getElementById('statJobs').textContent = ADM.fmt(s.tasks.total);
        document.getElementById('statRevenue').textContent = 'Rp ' + ADM.fmt(s.payments.total_revenue);

        // Delta percentages (simulated — real impl would need historical data)
        const deltas = [
            { el: 'statUsersDelta', pct: 12 },
            { el: 'statProjectsDelta', pct: 5 },
            { el: 'statJobsDelta', pct: 8 },
            { el: 'statRevenueDelta', pct: 15 },
        ];
        deltas.forEach(({ el, pct }) => {
            const d = document.getElementById(el);
            d.innerHTML = `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/></svg> ${pct}% <span>vs last month</span>`;
        });
    }).catch(e => {
        console.error('Stats error:', e);
    });
}

function loadRecentProjects() {
    ADM.api('GET', '/admin/tasks?per_page=5').then(d => {
        const tasks = d.data?.data || d.data || [];
        const tbody = document.getElementById('recentProjects');

        if (tasks.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--ink-faint);">Belum ada project.</td></tr>';
            return;
        }

        tbody.innerHTML = tasks.map(t => {
            const statusMap = {
                'open':        { label: 'Open', cls: 'badge-blue', pct: 0 },
                'in_progress': { label: 'On Track', cls: 'badge-green', pct: 40 },
                'completed':   { label: 'Completed', cls: 'badge-green', pct: 100 },
                'cancelled':   { label: 'Cancelled', cls: 'badge-red', pct: 0 },
            };
            const st = statusMap[t.status] || statusMap['open'];
            const clientName = t.client?.name || '-';
            const due = t.deadline ? 'Due: ' + new Date(t.deadline).toLocaleDateString('en-US', { month:'short', day:'numeric', year:'numeric' }) : '';
            const dotColor = st.pct >= 75 ? '#2E7D32' : st.pct >= 40 ? '#F57F17' : '#9E9E9E';

            return `<tr>
                <td>
                    <div class="adm-table-title">${escHtml(t.title)}</div>
                    <div class="adm-table-sub">${due}</div>
                </td>
                <td>
                    <div>${escHtml(clientName)}</div>
                    <div class="adm-table-sub">${t.offers_count || 0} offer(s)</div>
                </td>
                <td><span class="badge ${st.cls}">${st.label}</span></td>
                <td>
                    <div class="adm-progress">
                        <span class="adm-progress-dot" style="background:${dotColor}"></span>
                        <span class="adm-progress-text">${st.pct}%</span>
                    </div>
                </td>
            </tr>`;
        }).join('');
    }).catch(e => {
        document.getElementById('recentProjects').innerHTML =
            '<tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--red);">Gagal memuat data.</td></tr>';
    });
}

function loadActivity() {
    // Load recent notifications as system activity
    ADM.api('GET', '/notifications?per_page=5').then(d => {
        const items = d.data?.data || [];
        const timeline = document.getElementById('activityTimeline');

        if (items.length === 0) {
            timeline.innerHTML = '<p style="color:var(--ink-faint);text-align:center;padding:1rem;">Belum ada aktivitas.</p>';
            return;
        }

        const iconMap = {
            'new_message':      { icon: 'M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z', cls: 'warn' },
            'offer_received':   { icon: 'M22 11.08V12a10 10 0 1 1-5.93-9.14', cls: 'info' },
            'offer_accepted':   { icon: 'M22 11.08V12a10 10 0 1 1-5.93-9.14', cls: 'success' },
            'payment_verified': { icon: 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z', cls: 'success' },
            'review_received':  { icon: 'M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z', cls: 'info' },
        };

        timeline.innerHTML = items.map(n => {
            const ic = iconMap[n.type] || iconMap['new_message'];
            return `<div class="adm-timeline-item">
                <div class="adm-timeline-icon ${ic.cls}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="${ic.icon}"/></svg>
                </div>
                <div class="adm-timeline-content">
                    <div class="adm-timeline-head">
                        <span class="adm-timeline-title">${escHtml(n.title)}</span>
                        <span class="adm-timeline-time">${ADM.timeAgo(n.created_at)}</span>
                    </div>
                    <div class="adm-timeline-body">${escHtml(n.body || '')}</div>
                </div>
            </div>`;
        }).join('');
    }).catch(() => {
        document.getElementById('activityTimeline').innerHTML =
            '<p style="color:var(--ink-faint);text-align:center;padding:1rem;">Gagal memuat aktivitas.</p>';
    });
}

function escHtml(s) {
    const d = document.createElement('div');
    d.textContent = s || '';
    return d.innerHTML;
}
</script>
@endpush
