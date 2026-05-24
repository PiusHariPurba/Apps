@extends('admin.layout')
@section('title', 'Users')

@section('content')

<div class="adm-page-header" style="display:flex;align-items:center;justify-content:space-between;">
    <div>
        <h1>Users Management</h1>
        <p>Manage all platform users, roles, and access.</p>
    </div>
    <button class="adm-btn adm-btn-primary" onclick="openCreateUserModal()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add User
    </button>
</div>

{{-- Filters --}}
<div style="display:flex;gap:.75rem;margin-bottom:1rem;flex-wrap:wrap;">
    <input type="text" class="adm-form-control" style="width:260px;height:38px;" placeholder="Search name, email..." id="filterSearch" oninput="debounceLoad()">
    <select class="adm-form-control" style="width:140px;height:38px;" id="filterRole" onchange="loadUsers()">
        <option value="">All Roles</option>
        <option value="client">Client</option>
        <option value="freelancer">Freelancer</option>
    </select>
    <select class="adm-form-control" style="width:140px;height:38px;" id="filterStatus" onchange="loadUsers()">
        <option value="">All Status</option>
        <option value="active">Active</option>
        <option value="suspended">Suspended</option>
    </select>
</div>

<div class="adm-card">
    <div style="overflow-x:auto;">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody id="usersBody">
                <tr><td colspan="5" class="adm-loader"><div class="adm-spinner"></div></td></tr>
            </tbody>
        </table>
    </div>
    <div class="adm-pagination" id="usersPagination"></div>
</div>

@endsection

@push('modals')
{{-- Create/Edit User Modal --}}
<div class="adm-modal-overlay" id="userModal">
    <div class="adm-modal">
        <div class="adm-modal-header">
            <span class="adm-modal-title" id="userModalTitle">Add User</span>
            <button class="adm-modal-close" onclick="closeModal('userModal')">&times;</button>
        </div>
        <div class="adm-modal-body">
            <input type="hidden" id="editUserId">
            <div class="adm-form-group">
                <label class="adm-form-label">Name</label>
                <input class="adm-form-control" id="inputName" placeholder="Full name">
            </div>
            <div class="adm-form-group">
                <label class="adm-form-label">Email</label>
                <input class="adm-form-control" id="inputEmail" placeholder="email@example.com" type="email">
            </div>
            <div class="adm-form-group">
                <label class="adm-form-label">Username</label>
                <input class="adm-form-control" id="inputUsername" placeholder="username">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
                <div class="adm-form-group">
                    <label class="adm-form-label">Role</label>
                    <select class="adm-form-control" id="inputRole">
                        <option value="client">Client</option>
                        <option value="freelancer">Freelancer</option>
                    </select>
                </div>
                <div class="adm-form-group">
                    <label class="adm-form-label">Status</label>
                    <select class="adm-form-control" id="inputStatus">
                        <option value="active">Active</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
            </div>
            <div class="adm-form-group" id="passwordGroup">
                <label class="adm-form-label">Password</label>
                <input class="adm-form-control" id="inputPassword" type="password" placeholder="Min 8 chars, mixed case + number">
            </div>
            <div class="adm-form-group" id="passwordConfirmGroup">
                <label class="adm-form-label">Confirm Password</label>
                <input class="adm-form-control" id="inputPasswordConfirm" type="password" placeholder="Re-type password">
            </div>
            <div id="userFormError" style="color:var(--red);font-size:.82rem;margin-top:.5rem;display:none;"></div>
        </div>
        <div class="adm-modal-footer">
            <button class="adm-btn adm-btn-outline" onclick="closeModal('userModal')">Cancel</button>
            <button class="adm-btn adm-btn-primary" id="userModalSubmit" onclick="submitUser()">Save</button>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
let currentPage = 1;
let debounceTimer;

document.addEventListener('DOMContentLoaded', () => loadUsers());

function debounceLoad() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => { currentPage=1; loadUsers(); }, 300);
}

function loadUsers(page) {
    if (page) currentPage = page;
    const search = document.getElementById('filterSearch').value;
    const role = document.getElementById('filterRole').value;
    const status = document.getElementById('filterStatus').value;

    let url = `/admin/users?page=${currentPage}&per_page=15`;
    if (search) url += `&search=${encodeURIComponent(search)}`;
    if (role) url += `&role=${role}`;
    if (status) url += `&status=${status}`;

    ADM.api('GET', url).then(d => {
        const users = d.data?.data || [];
        const tbody = document.getElementById('usersBody');

        if (users.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--ink-faint);">No users found.</td></tr>';
            document.getElementById('usersPagination').innerHTML = '';
            return;
        }

        tbody.innerHTML = users.map(u => {
            const initial = (u.name||'?')[0].toUpperCase();
            const avatarHtml = u.avatar
                ? `<img src="${u.avatar}" style="width:100%;height:100%;object-fit:cover;">`
                : initial;
            const roleCls = u.role === 'freelancer' ? 'badge-blue' : 'badge-green';
            const statusCls = u.status === 'suspended' ? 'badge-red' : 'badge-green';
            const date = new Date(u.created_at).toLocaleDateString('en-US', { month:'short', day:'numeric', year:'numeric' });
            const suspendLabel = u.status === 'suspended' ? 'Activate' : 'Suspend';
            const suspendAction = u.status === 'suspended' ? 'active' : 'suspended';

            return `<tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;border-radius:50%;background:var(--bg-muted);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;color:var(--ink-muted);overflow:hidden;flex-shrink:0;">${avatarHtml}</div>
                        <div>
                            <div class="adm-table-title">${escHtml(u.name)}</div>
                            <div class="adm-table-sub">${escHtml(u.email)}</div>
                        </div>
                    </div>
                </td>
                <td><span class="badge ${roleCls}">${u.role}</span></td>
                <td><span class="badge ${statusCls}">${u.status || 'active'}</span></td>
                <td style="color:var(--ink-muted);font-size:.85rem;">${date}</td>
                <td style="text-align:right;">
                    <button class="adm-btn adm-btn-outline adm-btn-sm" onclick="editUser(${u.id})">Edit</button>
                    <button class="adm-btn adm-btn-outline adm-btn-sm" onclick="toggleStatus(${u.id},'${suspendAction}')" style="margin-left:4px;">${suspendLabel}</button>
                </td>
            </tr>`;
        }).join('');

        // Pagination
        const pg = d.data;
        const totalPages = pg.last_page || 1;
        renderPagination('usersPagination', currentPage, totalPages, loadUsers);
    }).catch(e => {
        document.getElementById('usersBody').innerHTML =
            '<tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--red);">Failed to load.</td></tr>';
    });
}

function openCreateUserModal() {
    document.getElementById('userModalTitle').textContent = 'Add User';
    document.getElementById('editUserId').value = '';
    document.getElementById('inputName').value = '';
    document.getElementById('inputEmail').value = '';
    document.getElementById('inputUsername').value = '';
    document.getElementById('inputRole').value = 'client';
    document.getElementById('inputStatus').value = 'active';
    document.getElementById('inputPassword').value = '';
    document.getElementById('inputPasswordConfirm').value = '';
    document.getElementById('passwordGroup').style.display = '';
    document.getElementById('passwordConfirmGroup').style.display = '';
    document.getElementById('inputEmail').disabled = false;
    document.getElementById('userFormError').style.display = 'none';
    document.getElementById('userModal').classList.add('open');
}

function editUser(id) {
    ADM.api('GET', `/admin/users?search=&per_page=100`).then(d => {
        const u = (d.data?.data || []).find(x => x.id === id);
        if (!u) return ADM.toast('User not found', 'err');
        document.getElementById('userModalTitle').textContent = 'Edit User';
        document.getElementById('editUserId').value = u.id;
        document.getElementById('inputName').value = u.name || '';
        document.getElementById('inputEmail').value = u.email || '';
        document.getElementById('inputEmail').disabled = true;
        document.getElementById('inputUsername').value = u.username || '';
        document.getElementById('inputRole').value = u.role || 'client';
        document.getElementById('inputStatus').value = u.status || 'active';
        document.getElementById('passwordGroup').style.display = 'none';
        document.getElementById('passwordConfirmGroup').style.display = 'none';
        document.getElementById('userFormError').style.display = 'none';
        document.getElementById('userModal').classList.add('open');
    });
}

function submitUser() {
    const id = document.getElementById('editUserId').value;
    const errEl = document.getElementById('userFormError');
    errEl.style.display = 'none';

    if (id) {
        // Update
        const body = {
            name: document.getElementById('inputName').value,
            username: document.getElementById('inputUsername').value,
            role: document.getElementById('inputRole').value,
            status: document.getElementById('inputStatus').value,
        };
        ADM.api('PUT', `/admin/users/${id}`, body).then(() => {
            ADM.toast('User updated!');
            closeModal('userModal');
            loadUsers();
        }).catch(e => {
            errEl.textContent = e.message; errEl.style.display = '';
        });
    } else {
        // Create
        const body = {
            name: document.getElementById('inputName').value,
            email: document.getElementById('inputEmail').value,
            username: document.getElementById('inputUsername').value,
            role: document.getElementById('inputRole').value,
            status: document.getElementById('inputStatus').value,
            password: document.getElementById('inputPassword').value,
            password_confirmation: document.getElementById('inputPasswordConfirm').value,
        };
        ADM.api('POST', `/admin/users`, body).then(() => {
            ADM.toast('User created!');
            closeModal('userModal');
            loadUsers();
        }).catch(e => {
            errEl.textContent = e.message; errEl.style.display = '';
        });
    }
}

function toggleStatus(id, newStatus) {
    const label = newStatus === 'suspended' ? 'suspend' : 'activate';
    if (!confirm(`Are you sure you want to ${label} this user?`)) return;
    ADM.api('PUT', `/admin/users/${id}`, { status: newStatus }).then(() => {
        ADM.toast(`User ${label}d.`);
        loadUsers();
    }).catch(e => ADM.toast(e.message, 'err'));
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}

function renderPagination(elId, current, total, loadFn) {
    if (total <= 1) { document.getElementById(elId).innerHTML = ''; return; }
    const el = document.getElementById(elId);
    let html = `<span>Page ${current} of ${total}</span><div class="adm-pagination-btns">`;
    const start = Math.max(1, current - 2);
    const end = Math.min(total, current + 2);
    if (current > 1) html += `<button onclick="${loadFn.name}(${current-1})">‹</button>`;
    for (let i = start; i <= end; i++) {
        html += `<button class="${i===current?'active':''}" onclick="${loadFn.name}(${i})">${i}</button>`;
    }
    if (current < total) html += `<button onclick="${loadFn.name}(${current+1})">›</button>`;
    html += '</div>';
    el.innerHTML = html;
}

function escHtml(s) {
    const d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML;
}
</script>
@endpush
