@extends('admin.layout')
@section('title', 'Projects')

@section('content')

<div class="adm-page-header">
    <h1>Projects Management</h1>
    <p>Track task progress, manage status, and verify payments.</p>
</div>

<div style="display:flex;gap:.75rem;margin-bottom:1rem;flex-wrap:wrap;">
    <input type="text" class="adm-form-control" style="width:260px;height:38px;" placeholder="Search projects..." id="projSearch" oninput="debounceProj()">
    <select class="adm-form-control" style="width:150px;height:38px;" id="projStatus" onchange="loadProjects()">
        <option value="">All Status</option>
        <option value="open">Open</option>
        <option value="in_progress">In Progress</option>
        <option value="completed">Completed</option>
        <option value="cancelled">Cancelled</option>
    </select>
</div>

{{-- Tabs: Tasks | Payments --}}
<div style="display:flex;gap:.5rem;margin-bottom:1rem;">
    <button class="adm-btn adm-btn-primary adm-btn-sm" id="tabTasks" onclick="switchTab('tasks')">Tasks</button>
    <button class="adm-btn adm-btn-outline adm-btn-sm" id="tabPayments" onclick="switchTab('payments')">Payments</button>
</div>

{{-- Tasks Table --}}
<div class="adm-card" id="tasksPanel">
    <div style="overflow-x:auto;">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Client</th>
                    <th>Status</th>
                    <th>Offers</th>
                    <th>Created</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody id="projBody">
                <tr><td colspan="6" class="adm-loader"><div class="adm-spinner"></div></td></tr>
            </tbody>
        </table>
    </div>
    <div class="adm-pagination" id="projPagination"></div>
</div>

{{-- Payments Table --}}
<div class="adm-card" id="paymentsPanel" style="display:none;">
    <div style="overflow-x:auto;">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Client</th>
                    <th>Freelancer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody id="payBody">
                <tr><td colspan="6" class="adm-loader"><div class="adm-spinner"></div></td></tr>
            </tbody>
        </table>
    </div>
    <div class="adm-pagination" id="payPagination"></div>
</div>

@endsection

@push('scripts')
<script>
let projPage = 1, payPage = 1, debTimer;
document.addEventListener('DOMContentLoaded', () => { loadProjects(); loadPayments(); });

function debounceProj() { clearTimeout(debTimer); debTimer = setTimeout(()=>{projPage=1;loadProjects();},300); }

function switchTab(tab) {
    const isTask = tab === 'tasks';
    document.getElementById('tasksPanel').style.display = isTask ? '' : 'none';
    document.getElementById('paymentsPanel').style.display = isTask ? 'none' : '';
    document.getElementById('tabTasks').className = 'adm-btn adm-btn-sm ' + (isTask ? 'adm-btn-primary' : 'adm-btn-outline');
    document.getElementById('tabPayments').className = 'adm-btn adm-btn-sm ' + (isTask ? 'adm-btn-outline' : 'adm-btn-primary');
}

function loadProjects(page) {
    if (page) projPage = page;
    const search = document.getElementById('projSearch').value;
    const status = document.getElementById('projStatus').value;
    let url = `/admin/tasks?page=${projPage}&per_page=15`;
    if (search) url += `&search=${encodeURIComponent(search)}`;
    if (status) url += `&status=${status}`;

    ADM.api('GET', url).then(d => {
        const tasks = d.data?.data || [];
        const tbody = document.getElementById('projBody');
        const statusMap = { open:'badge-blue', in_progress:'badge-amber', completed:'badge-green', cancelled:'badge-red' };

        if (!tasks.length) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--ink-faint);">No projects.</td></tr>';
            document.getElementById('projPagination').innerHTML = '';
            return;
        }

        tbody.innerHTML = tasks.map(t => {
            const cls = statusMap[t.status] || 'badge-gray';
            const client = t.client?.name || '-';
            const date = new Date(t.created_at).toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'});
            return `<tr>
                <td><div class="adm-table-title">${escHtml(t.title)}</div><div class="adm-table-sub">${t.category||''}</div></td>
                <td>${escHtml(client)}</td>
                <td><span class="badge ${cls}">${t.status}</span></td>
                <td>${t.offers_count||0}</td>
                <td style="color:var(--ink-muted);font-size:.85rem;">${date}</td>
                <td style="text-align:right;">
                    <select class="adm-form-control" style="width:120px;height:30px;font-size:.75rem;display:inline;"
                            onchange="updateTaskStatus(${t.id},this.value,this)">
                        <option value="" disabled selected>Change…</option>
                        <option value="open" ${t.status==='open'?'disabled':''}>Open</option>
                        <option value="in_progress" ${t.status==='in_progress'?'disabled':''}>In Progress</option>
                        <option value="completed" ${t.status==='completed'?'disabled':''}>Completed</option>
                        <option value="cancelled" ${t.status==='cancelled'?'disabled':''}>Cancelled</option>
                    </select>
                    <button class="adm-btn adm-btn-outline adm-btn-sm" style="margin-left:4px;color:var(--red);" onclick="deleteTask(${t.id})">Delete</button>
                </td>
            </tr>`;
        }).join('');

        renderPagination('projPagination', projPage, d.data.last_page||1, loadProjects);
    }).catch(() => {
        document.getElementById('projBody').innerHTML = '<tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--red);">Failed.</td></tr>';
    });
}

function loadPayments(page) {
    if (page) payPage = page;
    ADM.api('GET', `/admin/payments?page=${payPage}&per_page=15`).then(d => {
        const payments = d.data?.data || [];
        const tbody = document.getElementById('payBody');
        const statusMap = { pending:'badge-amber', verified:'badge-green', rejected:'badge-red' };

        if (!payments.length) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--ink-faint);">No payments.</td></tr>';
            return;
        }

        tbody.innerHTML = payments.map(p => {
            const cls = statusMap[p.status] || 'badge-gray';
            const amount = 'Rp ' + Number(p.amount).toLocaleString('id-ID');
            return `<tr>
                <td>${escHtml(p.task?.title||'-')}</td>
                <td>${escHtml(p.client?.name||'-')}</td>
                <td>${escHtml(p.freelancer?.name||'-')}</td>
                <td style="font-weight:600;">${amount}</td>
                <td><span class="badge ${cls}">${p.status}</span></td>
                <td style="text-align:right;">
                    ${p.status==='pending' ? `<button class="adm-btn adm-btn-primary adm-btn-sm" onclick="verifyPayment(${p.id})">Verify</button>` : '<span style="color:var(--ink-faint);font-size:.8rem;">—</span>'}
                </td>
            </tr>`;
        }).join('');

        renderPagination('payPagination', payPage, d.data.last_page||1, loadPayments);
    }).catch(() => {
        document.getElementById('payBody').innerHTML = '<tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--red);">Failed.</td></tr>';
    });
}

function updateTaskStatus(id, status, selectEl) {
    ADM.api('PUT', `/admin/tasks/${id}`, { status }).then(() => {
        ADM.toast('Status updated!');
        loadProjects();
    }).catch(e => {
        ADM.toast(e.message, 'err');
        selectEl.value = '';
    });
}

function deleteTask(id) {
    if (!confirm('Delete this task permanently?')) return;
    ADM.api('DELETE', `/admin/tasks/${id}`).then(() => {
        ADM.toast('Task deleted.');
        loadProjects();
    }).catch(e => ADM.toast(e.message, 'err'));
}

function verifyPayment(id) {
    if (!confirm('Verify this payment?')) return;
    ADM.api('PUT', `/admin/payments/${id}/verify`).then(() => {
        ADM.toast('Payment verified!');
        loadPayments();
    }).catch(e => ADM.toast(e.message, 'err'));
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
