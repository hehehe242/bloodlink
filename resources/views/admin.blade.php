@extends('layouts.app')

@section('title', 'System Administration')
@section('breadcrumbs', 'System Admin & Logs')

@section('content')
<link rel="stylesheet" href="{{ asset('css/bloodlink-ui.css') }}">

@php
    $totalUsers = $users->count();
    $adminCount = $users->where('role', 'admin')->count();
    $hospitalCount = $users->where('role', 'hospital')->count();
    $riderCount = $users->where('role', 'rider')->count();
    $clientCount = $users->whereNotIn('role', ['admin', 'hospital', 'rider'])->count();
@endphp

<div class="bl-wrap">
    <div class="bl-page-header">
        <div>
            <div class="bl-eyebrow">
                <span class="bl-eyebrow-dot"></span>
                Access Governance &amp; Security
            </div>
            <h2 class="bl-title">System Administration</h2>
            <p class="bl-subtitle">Manage role-based access controls across Valencia City hospitals, riders, and donors.</p>
        </div>

        <div class="bl-header-actions">
            <button type="button" class="bl-btn bl-btn-outline" id="exportBtn" onclick="exportUsersCSV()">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Export Users CSV
            </button>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="bl-btn bl-btn-blood">
                    Sign Out
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="bl-alert bl-alert-success">
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bl-alert bl-alert-error">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Role Breakdown KPIs -->
    <div class="bl-kpi-grid">
        <div class="bl-kpi">
            <div class="bl-kpi-top">
                <span class="bl-kpi-label">Total Accounts</span>
                <span class="bl-kpi-icon" style="background: #F1F5F9; color: #0F172A;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
                </span>
            </div>
            <div class="bl-kpi-value">{{ $totalUsers }}</div>
            <div class="bl-kpi-foot">{{ $clientCount }} donor / client accounts</div>
        </div>

        <div class="bl-kpi">
            <div class="bl-kpi-top">
                <span class="bl-kpi-label">System Admins</span>
                <span class="bl-kpi-icon" style="background: #EEF2FF; color: #4338CA;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                </span>
            </div>
            <div class="bl-kpi-value" style="color: #3730A3;">{{ $adminCount }}</div>
            <div class="bl-kpi-foot">Full governance authority</div>
        </div>

        <div class="bl-kpi">
            <div class="bl-kpi-top">
                <span class="bl-kpi-label">Hospital Staff</span>
                <span class="bl-kpi-icon" style="background: #ECFDF5; color: #059669;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15"/></svg>
                </span>
            </div>
            <div class="bl-kpi-value" style="color: #047857;">{{ $hospitalCount }}</div>
            <div class="bl-kpi-foot">Command Center operators</div>
        </div>

        <div class="bl-kpi">
            <div class="bl-kpi-top">
                <span class="bl-kpi-label">Dispatch Riders</span>
                <span class="bl-kpi-icon" style="background: #EFF6FF; color: #0284C7;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                </span>
            </div>
            <div class="bl-kpi-value" style="color: #0369A1;">{{ $riderCount }}</div>
            <div class="bl-kpi-foot">Active blood logistics fleet</div>
        </div>
    </div>

    <!-- Main RBAC & Audit Card -->
    <div class="bl-card">
        <div class="bl-tabs">
            <button type="button" class="bl-tab-btn is-active" onclick="switchTab('rbac', this)">User Management (RBAC)</button>
            <button type="button" class="bl-tab-btn" onclick="switchTab('audit', this)">System Audit Logs</button>
        </div>

        <div id="tab-rbac" class="tab-content">
            <div class="bl-toolbar">
                <div class="bl-field" style="flex: 2; min-width: 220px;">
                    <label class="bl-label" for="adminSearchInput">Search User</label>
                    <input type="text" id="adminSearchInput" class="bl-input" placeholder="Search by name or email..." oninput="filterUsers()">
                </div>
                <div class="bl-field" style="flex: 1; min-width: 170px;">
                    <label class="bl-label" for="adminRoleFilter">Filter Role</label>
                    <select id="adminRoleFilter" class="bl-select" onchange="filterUsers()">
                        <option value="">All Roles</option>
                        <option value="admin">System Admin</option>
                        <option value="hospital">Hospital Admin</option>
                        <option value="rider">Dispatch Rider</option>
                        <option value="client">Standard Client</option>
                    </select>
                </div>
                <div style="margin-left: auto; font-size: 12px; font-weight: 700; color: #64748B; padding-bottom: 10px;" id="userVisibleCount">
                    Showing {{ $totalUsers }} of {{ $totalUsers }} users
                </div>
            </div>

            <div class="bl-table-wrap">
                <table class="bl-table" id="rbacTable">
                    <thead>
                        <tr>
                            <th>Staff / Member</th>
                            <th>Email Address</th>
                            <th>Assigned Role</th>
                            <th>Last Profile Update</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            @php
                                $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
                                if ($fullName === '') { $fullName = $user->name ?? $user->email; }
                                $roleValue = $user->role ?: 'client';
                            @endphp
                            <tr class="rbac-row"
                                data-search="{{ strtolower($fullName . ' ' . $user->email) }}"
                                data-role="{{ in_array($roleValue, ['admin', 'hospital', 'rider'], true) ? $roleValue : 'client' }}">
                                <td>
                                    <div style="font-weight: 700; color: #0F172A;">{{ $fullName }}</div>
                                    @if($user->id === auth()->id())
                                        <span style="font-size: 11px; font-weight: 700; color: #BE123C;">Current Session</span>
                                    @endif
                                </td>
                                <td class="bl-mono" style="font-size: 12.5px; color: #475569;">{{ $user->email }}</td>
                                <td>
                                    @if($roleValue === 'admin')
                                        <span class="bl-badge bl-badge-indigo"><span class="bl-dot" style="background: #4338CA;"></span>System Admin</span>
                                    @elseif($roleValue === 'hospital')
                                        <span class="bl-badge bl-badge-success"><span class="bl-dot" style="background: #059669;"></span>Hospital Admin</span>
                                    @elseif($roleValue === 'rider')
                                        <span class="bl-badge bl-badge-info"><span class="bl-dot" style="background: #0284C7;"></span>Dispatch Rider</span>
                                    @else
                                        <span class="bl-badge bl-badge-slate"><span class="bl-dot" style="background: #64748B;"></span>Standard Client</span>
                                    @endif
                                </td>
                                <td style="font-size: 12.5px; color: #64748B;">{{ $user->updated_at ? $user->updated_at->diffForHumans() : 'Never' }}</td>
                                <td style="text-align: right;">
                                    <button type="button"
                                            class="bl-btn bl-btn-outline bl-btn-sm"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $fullName }}"
                                            data-role="{{ $roleValue }}"
                                            onclick="openRoleModal(this)">
                                        Edit Role
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="bl-empty">No users found in the database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div id="tab-audit" class="tab-content" style="display: none;">
            <div class="bl-empty" style="padding: 56px 20px;">
                <div style="font-size: 15px; font-weight: 800; color: #0F172A; margin-bottom: 6px;">System Audit Trail</div>
                <div>Detailed security event logging is scheduled for Phase 2. Role changes and dispatches are currently enforced via server-side RBAC middleware.</div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Role Modal -->
<div id="roleModal" class="bl-modal-backdrop" onclick="if(event.target === this) closeRoleModal()">
    <div class="bl-modal-card">
        <div class="bl-modal-head">
            <h3 style="margin: 0; font-size: 16px; font-weight: 800; color: #0F172A;">Edit Access Level</h3>
            <button type="button" onclick="closeRoleModal()" style="background: none; border: none; font-size: 22px; color: #64748B; cursor: pointer; line-height: 1;">&times;</button>
        </div>
        <form action="{{ route('admin.updateRole') }}" method="POST" style="margin: 0;">
            @csrf
            <input type="hidden" name="user_id" id="modalUserId">
            <div class="bl-modal-body">
                <p style="margin: 0 0 14px 0; font-size: 13.5px; color: #475569;">
                    Assign a new portal permission tier for <strong id="modalUserName" style="color: #0F172A;">User</strong>:
                </p>
                <div class="bl-field">
                    <label class="bl-label" for="modalUserRole">System Role</label>
                    <select name="role" id="modalUserRole" class="bl-select">
                        <option value="client">Standard Client (Donor &amp; Patient Portal)</option>
                        <option value="rider">Dispatch Rider (Rider Logistics Console)</option>
                        <option value="hospital">Hospital Admin (Command Center)</option>
                        <option value="admin">System Admin (Full Access)</option>
                    </select>
                </div>
            </div>
            <div class="bl-modal-foot">
                <button type="button" class="bl-btn bl-btn-outline" onclick="closeRoleModal()">Cancel</button>
                <button type="submit" class="bl-btn bl-btn-blood">Save Permissions</button>
            </div>
        </form>
    </div>
</div>

<script>
    function switchTab(tabId, buttonElement) {
        document.querySelectorAll('.tab-content').forEach(tab => tab.style.display = 'none');
        document.querySelectorAll('.bl-tab-btn').forEach(btn => btn.classList.remove('is-active'));
        document.getElementById('tab-' + tabId).style.display = 'block';
        buttonElement.classList.add('is-active');
    }

    function filterUsers() {
        const query = (document.getElementById('adminSearchInput').value || '').toLowerCase().trim();
        const role = document.getElementById('adminRoleFilter').value;
        const rows = document.querySelectorAll('.rbac-row');
        let visible = 0;

        rows.forEach(row => {
            const matchSearch = !query || (row.dataset.search || '').includes(query);
            const matchRole = !role || row.dataset.role === role;
            const show = matchSearch && matchRole;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const counter = document.getElementById('userVisibleCount');
        if (counter) counter.textContent = `Showing ${visible} of ${rows.length} users`;
    }

    function openRoleModal(button) {
        document.getElementById('modalUserId').value = button.getAttribute('data-id');
        document.getElementById('modalUserName').innerText = button.getAttribute('data-name');
        document.getElementById('modalUserRole').value = button.getAttribute('data-role') || 'client';
        document.getElementById('roleModal').classList.add('is-open');
    }

    function closeRoleModal() {
        document.getElementById('roleModal').classList.remove('is-open');
    }

    function exportUsersCSV() {
        const rows = [['Name', 'Email', 'Role', 'Last Updated']];
        document.querySelectorAll('.rbac-row').forEach(tr => {
            if (tr.style.display === 'none') return;
            const cols = tr.querySelectorAll('td');
            rows.push([
                cols[0].innerText.replace('Current Session', '').trim(),
                cols[1].innerText.trim(),
                cols[2].innerText.trim(),
                cols[3].innerText.trim()
            ]);
        });
        const csv = rows.map(r => r.map(v => `"${v.replace(/"/g, '""')}"`).join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'bloodlink-users-rbac.csv';
        link.click();
    }

    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeRoleModal(); });
</script>
@endsection
