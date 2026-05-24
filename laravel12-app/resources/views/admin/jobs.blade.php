@extends('admin.layout')
@section('title', 'Jobs')

@section('content')

<div class="adm-page-header">
    <h1>Jobs & Offers</h1>
    <p>Monitor all freelancer proposals and offer statuses.</p>
</div>

<div style="display:flex;gap:.75rem;margin-bottom:1rem;flex-wrap:wrap;">
    <select class="adm-form-control" style="width:150px;height:38px;" id="jobFilterStatus" onchange="loadOffers()">
        <option value="">All Status</option>
        <option value="pending">Pending</option>
        <option value="accepted">Accepted</option>
        <option value="rejected">Rejected</option>
    </select>
</div>

<div class="adm-card">
    <div style="overflow-x:auto;">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Freelancer</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Status</th>
                    <th>Submitted</th>
                </tr>
            </thead>
            <tbody id="offersBody">
                <tr><td colspan="6" class="adm-loader"><div class="adm-spinner"></div></td></tr>
            </tbody>
        </table>
    </div>
    <div class="adm-pagination" id="offersPagination"></div>
</div>

@endsection

@push('scripts')
<script>
let offersPage = 1;
document.addEventListener('DOMContentLoaded', () => loadOffers());

function loadOffers(page) {
    if (page) offersPage = page;
    const status = document.getElementById('jobFilterStatus').value;
    let url = `/admin/offers?page=${offersPage}&per_page=15`;
    if (status) url += `&status=${status}`;

    ADM.api('GET', url).then(d => {
        const offers = d.data?.data || [];
        const tbody = document.getElementById('offersBody');

        if (offers.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--ink-faint);">No offers found.</td></tr>';
            document.getElementById('offersPagination').innerHTML = '';
            return;
        }

        const statusMap = {
            'pending':  'badge-amber',
            'accepted': 'badge-green',
            'rejected': 'badge-red',
            'withdrawn':'badge-gray',
        };

        tbody.innerHTML = offers.map(o => {
            const task = o.task || {};
            const fl = o.freelancer || {};
            const cls = statusMap[o.status] || 'badge-gray';
            const price = 'Rp ' + Number(o.price).toLocaleString('id-ID');
            const date = new Date(o.created_at).toLocaleDateString('en-US', { month:'short', day:'numeric' });

            return `<tr>
                <td>
                    <div class="adm-table-title">${escHtml(task.title)}</div>
                    <div class="adm-table-sub">${escHtml(task.status || '')}</div>
                </td>
                <td>
                    <div class="adm-table-title">${escHtml(fl.name)}</div>
                    <div class="adm-table-sub">${escHtml(fl.email)}</div>
                </td>
                <td style="font-weight:600;">${price}</td>
                <td>${o.duration_days}d</td>
                <td><span class="badge ${cls}">${o.status}</span></td>
                <td style="color:var(--ink-muted);font-size:.85rem;">${date}</td>
            </tr>`;
        }).join('');

        const pg = d.data;
        renderPagination('offersPagination', offersPage, pg.last_page||1, loadOffers);
    }).catch(() => {
        document.getElementById('offersBody').innerHTML =
            '<tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--red);">Failed to load.</td></tr>';
    });
}

function renderPagination(elId, current, total, loadFn) {
    if (total <= 1) { document.getElementById(elId).innerHTML = ''; return; }
    const el = document.getElementById(elId);
    let html = `<span>Page ${current} of ${total}</span><div class="adm-pagination-btns">`;
    if (current > 1) html += `<button onclick="${loadFn.name}(${current-1})">‹</button>`;
    for (let i = Math.max(1,current-2); i <= Math.min(total,current+2); i++)
        html += `<button class="${i===current?'active':''}" onclick="${loadFn.name}(${i})">${i}</button>`;
    if (current < total) html += `<button onclick="${loadFn.name}(${current+1})">›</button>`;
    el.innerHTML = html + '</div>';
}

function escHtml(s) { const d = document.createElement('div'); d.textContent = s||''; return d.innerHTML; }
</script>
@endpush
