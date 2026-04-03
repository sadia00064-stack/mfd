<?php
/**
 * Management & Users — Roles, Permissions, Management Personnel, Users
 * RBAC: User Management, Assign Management Personnel
 */
$this->load->helper('newui');
$can_view_assign = has_rbac_permission('Assign Management Personnel', 'VIEW');
$can_manage_assign = has_rbac_permission('Assign Management Personnel', 'MANAGE');
$can_view_users = has_rbac_permission('User Management', 'VIEW');
$can_manage_users = has_rbac_permission('User Management', 'MANAGE');

$operator = isset($operator) ? $operator : [];
$people = isset($people) ? $people : [];
$users = isset($users) ? $users : [];
$usersForDropdown = isset($usersForDropdown) ? $usersForDropdown : [];
$authorityMap = isset($authorityMap) ? $authorityMap : [];
$audit = isset($audit) ? $audit : [];
$roles = isset($roles) ? $roles : [];
$modules = isset($modules) ? $modules : [];
$levels = isset($levels) ? $levels : ['VIEW', 'EDIT', 'MANAGE', 'APPROVE', 'ADMIN'];
$roleTemplates = isset($roleTemplates) ? $roleTemplates : [];
$current_user_custid = isset($current_user_custid) ? (int) $current_user_custid : 0;
?>
<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Roles & Permissions</div>
                <h2 class="page-title">Management & Users</h2>
                <div class="text-muted">Management personnel, user roles, and authority separation.</div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <?php if ($can_view_assign): ?>
                    <button class="btn btn-outline-secondary" type="button" id="btnViewAuditHistory">
                        View Audit History
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">

        <!-- Header panel -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3 align-items-center">
                    <div class="col-md-7">
                        <div class="h3 mb-1"><?php echo htmlspecialchars($operator['name'] ?? '[Operator Name]'); ?></div>
                        <div class="text-muted">
                            Certificate #: <?php echo htmlspecialchars($operator['certificateNo'] ?? 'N/A'); ?> •
                            Timezone: <?php echo htmlspecialchars($operator['timezone'] ?? 'America/New_York'); ?> •
                            Last Activity: <?php echo htmlspecialchars($operator['lastActivity'] ?? '[timestamp]'); ?>
                        </div>
                        <div class="text-muted small mt-2">
                            Reference: FAA-style roles aligned to 14 CFR 119.69 and Part 5 (SMS).
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                            <span class="badge bg-success-lt">Fixed FAA Roles Enabled</span>
                            <span class="badge bg-success-lt">Protected Accounts: ON</span>
                            <span class="badge bg-success-lt">Audit Logging: ON</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Management Personnel Cards (Assign Management Personnel) -->
        <?php if ($can_view_assign): ?>
        <div class="row row-cards mb-3">
            <?php
            $positions = [
                'AE' => ['title' => 'Accountable Executive (AE)', 'color' => 'primary'],
                'DO' => ['title' => 'Director of Operations (DO)', 'color' => 'indigo'],
                'CP' => ['title' => 'Chief Pilot (CP)', 'color' => 'azure'],
                'PRM' => ['title' => 'Director of Maintenance / PRM', 'color' => 'red'],
                'SAFETY' => ['title' => 'Safety Manager', 'color' => 'green'],
            ];
            foreach ($positions as $key => $pos):
                $p = isset($people[$key]) ? $people[$key] : [];
                $isAssigned = !empty($p['name']) && ($p['name'] ?? '') !== 'TBD';
            ?>
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card">
                    <div class="card-status-top bg-<?php echo $pos['color']; ?>"></div>
                    <div class="card-header">
                        <div class="card-title"><?php echo htmlspecialchars($pos['title']); ?></div>
                        <div class="card-actions">
                            <?php if ($can_manage_assign): ?>
                            <button class="btn btn-sm btn-outline-primary js-assign-position" type="button" data-bs-toggle="modal" data-bs-target="#modalAssignPosition"
                                data-position="<?php echo $key; ?>"
                                data-position-title="<?php echo htmlspecialchars($pos['title']); ?>"
                                data-is-assigned="<?php echo $isAssigned ? '1' : '0'; ?>"
                                data-user-custid="<?php echo isset($p['user_custid']) && $p['user_custid'] ? (int)$p['user_custid'] : ''; ?>"
                                data-user-display="<?php echo htmlspecialchars(($p['name'] ?? '') . ' (' . ($p['email'] ?? '') . ')'); ?>"
                                data-reason="<?php echo htmlspecialchars($p['reason'] ?? ''); ?>"
                                data-base="<?php echo htmlspecialchars(($p['base'] ?? '') === '—' ? '' : ($p['base'] ?? '')); ?>"
                                data-effective="<?php echo htmlspecialchars(($p['effective'] ?? '') === '—' ? '' : ($p['effective'] ?? '')); ?>"
                                data-reference="<?php echo htmlspecialchars($p['reference_path'] ?? ''); ?>">
                                <?php echo $isAssigned ? 'Change / Unassign' : 'Assign User'; ?>
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="h4 mb-1"><?php echo htmlspecialchars($p['name'] ?? '[Name]'); ?></div>
                        <div class="text-muted mb-2"><?php echo htmlspecialchars($p['title'] ?? '[Title]'); ?></div>
                        <div class="mb-2">
                            <div>Email: <?php echo htmlspecialchars($p['email'] ?? '—'); ?></div>
                            <div>Phone: <?php echo htmlspecialchars($p['phone'] ?? '—'); ?></div>
                            <div>Base: <?php echo htmlspecialchars($p['base'] ?? '—'); ?></div>
                        </div>
                        <div class="mb-2">
                            <span class="badge bg-success-lt"><?php echo htmlspecialchars($p['status'] ?? 'Active'); ?></span>
                            <span class="text-muted ms-2">Effective: <?php echo htmlspecialchars($p['effective_display'] ?? $p['effective'] ?? '—'); ?></span>
                        </div>
                        <div class="text-muted small">
                            Protected account: cannot be deleted; may be set <strong>Inactive (Retained)</strong> only.
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Users (User Management) -->
        <?php if ($can_view_users): ?>
        <div class="card mb-3" id="usersSection">
            <div class="card-header">
                <div class="card-title">Users</div>
                <div class="card-actions">
                    <?php if ($can_manage_users): ?>
                    <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalAddUser">
                        Add User
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="input-icon">
                            <span class="input-icon-addon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
                            </span>
                            <input type="text" class="form-control" id="userSearch" placeholder="Search name or email…">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="Active" selected>Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select" id="roleFilter">
                            <option value="">All Roles</option>
                            <?php foreach ($roles as $r): ?>
                            <option value="<?php echo htmlspecialchars($r); ?>"><?php echo htmlspecialchars($r); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-vcenter card-table table-striped">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Last Login</th>
                                <th>Updated</th>
                                <th class="w-1">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <?php foreach ($users as $u): ?>
                            <tr data-user-row data-status="<?php echo htmlspecialchars($u['status'] ?? '—'); ?>" data-role="<?php echo htmlspecialchars($u['roleTemplate'] ?? ''); ?>" data-search="<?php echo htmlspecialchars(strtolower(($u['fullName'] ?? '') . ' ' . ($u['email'] ?? ''))); ?>">
                                <td>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($u['fullName']); ?></div>
                                    <div class="text-muted small"><?php echo htmlspecialchars($u['email']); ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-blue-lt"><?php echo htmlspecialchars($u['roleTemplate']); ?></span>
                                </td>
                                <td>
                                    <span class="badge <?php echo ($u['status'] ?? '') === 'Active' ? 'bg-success-lt' : 'bg-secondary-lt'; ?>"><?php echo htmlspecialchars($u['status'] ?? '—'); ?></span>
                                </td>
                                <td class="text-muted"><?php echo htmlspecialchars($u['lastLoginAt'] ?? '—'); ?></td>
                                <td class="text-muted"><?php echo htmlspecialchars($u['updatedAt'] ?? '—'); ?></td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <?php if ($can_view_users): ?>
                                        <a href="<?php echo site_url('Management/EditUser/' . (int)($u['id'] ?? 0)); ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <?php endif; ?>
                                        <?php if ($can_manage_users && (int)($u['id'] ?? 0) !== $current_user_custid): ?>
                                        <button class="btn btn-sm btn-outline-secondary js-activate-deactivate" type="button"
                                            data-id="<?php echo (int)($u['id'] ?? 0); ?>"
                                            data-status="<?php echo htmlspecialchars($u['status'] ?? 'Active'); ?>"
                                            data-name="<?php echo htmlspecialchars($u['fullName'] ?? ''); ?>"><?php echo ($u['status'] ?? '') === 'Active' ? 'Deactivate' : 'Activate'; ?></button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No users found.</td>
                            </tr>
                            <?php endif; ?>
                            <tr id="usersNoMatchRow" class="d-none" data-user-nomatch>
                                <td colspan="6" class="text-center text-muted py-4">No users match your filters.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Authority Map (User Management) -->
        <?php if ($can_view_users):
        $authMapRoles = $authorityMap['roles'] ?? [];
        $authMapRows = $authorityMap['rows'] ?? [];
        ?>
        <div class="card mb-3">
            <div class="card-header">
                <div class="card-title">Authority Map (Separation of Duties)</div>
                <div class="card-subtitle text-muted">Key controls that protect compliance and prevent unauthorized changes.</div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Key Action</th>
                            <?php foreach ($authMapRoles as $roleName): ?>
                            <th class="text-center" style="width: 92px;"><?php echo htmlspecialchars($roleName); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($authMapRows as $row): ?>
                        <tr>
                            <td class="fw-semibold"><?php echo htmlspecialchars($row['action']); ?></td>
                            <?php foreach ($authMapRoles as $roleName):
                                $val = $row[$roleName] ?? 'NO';
                                $badge = $val === 'ALLOWED' ? '<span class="badge bg-success-lt">✓ Alwd</span>' : ($val === 'VIEW' ? '<span class="badge bg-azure-lt">View</span>' : '<span class="badge bg-secondary-lt">No</span>');
                            ?>
                            <td class="text-center"><?php echo $badge; ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Role Change History (Assign Management Personnel) -->
        <?php if ($can_view_assign): ?>
        <div class="card mb-3" id="auditTrailSection">
            <div class="card-header">
                <div class="card-title">Role Change History (Audit Trail)</div>
                <div class="card-actions">
                    <div class="input-icon">
                        <span class="input-icon-addon">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
                        </span>
                        <input type="text" class="form-control" placeholder="Search history (name, role, reason)…" id="auditSearch">
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table" id="auditTable">
                    <thead>
                        <tr>
                            <th style="width: 170px;">Date/Time</th>
                            <th style="width: 120px;">Role</th>
                            <th>Previous</th>
                            <th>New</th>
                            <th style="width: 180px;">Changed By</th>
                            <th>Reason</th>
                            <th style="width: 150px;">Reference</th>
                        </tr>
                    </thead>
                    <tbody id="auditTableBody">
                        <?php foreach ($audit as $a): ?>
                        <tr data-audit-row>
                            <td><?php echo htmlspecialchars($a['dt']); ?></td>
                            <td><span class="badge bg-secondary-lt"><?php echo htmlspecialchars($a['role']); ?></span></td>
                            <td><?php echo htmlspecialchars($a['prev']); ?></td>
                            <td><?php echo htmlspecialchars($a['next']); ?></td>
                            <td><?php echo htmlspecialchars($a['by']); ?></td>
                            <td><?php echo htmlspecialchars($a['reason']); ?></td>
                            <td><?php echo !empty($a['ref']) ? '<a href="' . base_url('assets/uploads/' . htmlspecialchars($a['ref'])) . '" target="_blank" class="link" download>' . htmlspecialchars($a['ref']) . '</a>' : '—'; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between flex-wrap gap-2" id="auditPaginationContainer">
                <div class="text-muted small" id="auditPaginationInfo">—</div>
                <ul class="pagination mb-0" id="auditPagination"></ul>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<!-- Modal: Assign Position (AE, DO, CP, PRM, Safety) -->
<div class="modal modal-blur fade" id="modalAssignPosition" tabindex="-1" aria-hidden="true" data-position="">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAssignPositionTitle">Assign User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Select user</label>
                    <select class="form-select" id="assignPositionUser">
                        <option value="">— Select user —</option>
                        <?php foreach ($usersForDropdown as $u): ?>
                        <option value="<?php echo (int)($u['id'] ?? 0); ?>"><?php echo htmlspecialchars($u['fullName'] . ' (' . $u['email'] . ')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-9">
                        <label class="form-label">Reason <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="assignReason" placeholder="e.g., Personnel change, interim coverage…" required>
                    </div>
                    <div class="col-3">
                        <label class="form-label">Base</label>
                        <input type="text" class="form-control" id="assignBase" placeholder="e.g., MIA, PBI">
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label">Effective</label>
                        <input type="date" class="form-control" id="assignEffective">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Reference (document)</label>
                        <input type="hidden" id="hdnReference" name="hdnReference" value="">
                        <input type="file" class="form-control" id="assignReferenceFile" name="reference_file" accept=".pdf,.doc,.docx,.txt">
                        <div class="form-text mt-1" id="assignReferenceCurrent"></div>
                    </div>
                </div>
                <div class="mt-3 d-none" id="assignUnassignMode">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="assignUnassignCheck">
                        <label class="form-check-label text-danger" for="assignUnassignCheck">Unassign this position</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-outline-danger me-auto" id="btnUnassignPosition">Unassign</button>
                <button type="button" class="btn btn-primary" id="btnSaveAssignment">Save Assignment</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add User -->
<div class="modal modal-blur fade" id="modalAddUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">First name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="addUserFirstName" placeholder="First name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Last name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="addUserLastName" placeholder="Last name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="addUserEmail" placeholder="name@operator.com" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="addUserUsername" placeholder="e.g., jsmith" autocomplete="username" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="addUserPassword" placeholder="••••••••" autocomplete="new-password" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Role template</label>
                        <select class="form-select" id="addUserRole">
                            <?php foreach ($roles as $r): ?>
                            <option value="<?php echo htmlspecialchars($r); ?>"><?php echo htmlspecialchars($r); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="addUserStatus">
                            <option selected>Active</option>
                            <option>Inactive</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="addUserPilotAccount" value="1">
                            <label class="form-check-label" for="addUserPilotAccount">Pilot Account?</label>
                        </div>
                        <div class="form-text">When checked, creates a pilot record (appears in Pilots list, flight dropdowns). Cannot be changed after creation.</div>
                    </div>
                    <div class="col-12 d-none" id="addUserPilotFields">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Employee ID</label>
                                <input type="text" class="form-control" id="addUserEmployeeId" placeholder="e.g., EMP001">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Department</label>
                                <input type="text" class="form-control" id="addUserDepartment" placeholder="e.g., Flight Ops">
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="addUserShowInPilotList" value="1" checked>
                                    <label class="form-check-label" for="addUserShowInPilotList">Show in pilot list</label>
                                </div>
                                <div class="form-text">When checked, pilot appears in MyAccount/Pilots and pilot dropdowns.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="btnSaveAddUser">Save User</button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    // View Audit History: scroll to Role Change History section
    var btnViewAudit = document.getElementById('btnViewAuditHistory');
    var auditSection = document.getElementById('auditTrailSection');
    if (btnViewAudit && auditSection) {
        btnViewAudit.addEventListener('click', function () {
            auditSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    // Audit table: pagination (10 per page) + search
    var AUDIT_PER_PAGE = 10;
    var auditTableBody = document.getElementById('auditTableBody');
    var auditSearch = document.getElementById('auditSearch');
    var auditPagination = document.getElementById('auditPagination');
    var auditPaginationInfo = document.getElementById('auditPaginationInfo');

    function getAuditRows() {
        return auditTableBody ? Array.from(auditTableBody.querySelectorAll('tr[data-audit-row]')) : [];
    }

    function getFilteredAuditRows() {
        var rows = getAuditRows();
        var q = (auditSearch && auditSearch.value || '').toLowerCase().trim();
        if (!q) return rows;
        return rows.filter(function (tr) {
            return tr.textContent.toLowerCase().indexOf(q) >= 0;
        });
    }

    function renderAuditPage(page) {
        var filtered = getFilteredAuditRows();
        var total = filtered.length;
        var totalPages = Math.max(1, Math.ceil(total / AUDIT_PER_PAGE));
        page = Math.max(1, Math.min(page, totalPages));
        var start = (page - 1) * AUDIT_PER_PAGE;
        var end = start + AUDIT_PER_PAGE;

        getAuditRows().forEach(function (tr) {
            tr.style.display = 'none';
        });
        filtered.forEach(function (tr, i) {
            if (i >= start && i < end) tr.style.display = '';
        });

        // Pagination info
        if (auditPaginationInfo) {
            var from = total === 0 ? 0 : start + 1;
            var to = Math.min(end, total);
            auditPaginationInfo.textContent = total === 0 ? 'No records' : 'Showing ' + from + '–' + to + ' of ' + total;
        }

        // Pagination controls
        if (auditPagination) {
            auditPagination.innerHTML = '';
            if (totalPages <= 1) return;
            var prevLi = document.createElement('li');
            prevLi.className = 'page-item' + (page <= 1 ? ' disabled' : '');
            prevLi.innerHTML = '<a class="page-link" href="#" data-page="' + (page - 1) + '">' +
                '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M15 6l-6 6l6 6"/></svg></a>';
            auditPagination.appendChild(prevLi);
            for (var p = 1; p <= totalPages; p++) {
                var li = document.createElement('li');
                li.className = 'page-item' + (p === page ? ' active' : '');
                li.innerHTML = '<a class="page-link" href="#" data-page="' + p + '">' + p + '</a>';
                auditPagination.appendChild(li);
            }
            var nextLi = document.createElement('li');
            nextLi.className = 'page-item' + (page >= totalPages ? ' disabled' : '');
            nextLi.innerHTML = '<a class="page-link" href="#" data-page="' + (page + 1) + '">' +
                '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path d="M9 6l6 6l-6 6"/></svg></a>';
            auditPagination.appendChild(nextLi);

            auditPagination.querySelectorAll('a[data-page]').forEach(function (a) {
                a.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (this.closest('.page-item.disabled')) return;
                    renderAuditPage(parseInt(this.getAttribute('data-page'), 10));
                });
            });
        }
    }

    if (auditTableBody) {
        renderAuditPage(1);
        if (auditSearch) {
            auditSearch.addEventListener('input', function () {
                renderAuditPage(1);
            });
        }
    }

    // Users table: filter by search, status, role
    var usersTableBody = document.getElementById('usersTableBody');
    var userSearch = document.getElementById('userSearch');
    var statusFilter = document.getElementById('statusFilter');
    var roleFilter = document.getElementById('roleFilter');

    function applyUsersTableFilter() {
        if (!usersTableBody) return;
        var search = (userSearch && userSearch.value || '').toLowerCase().trim();
        var status = statusFilter && statusFilter.value ? statusFilter.value.trim() : '';
        var role = roleFilter && roleFilter.value ? roleFilter.value.trim() : '';

        var rows = usersTableBody.querySelectorAll('tr[data-user-row]');
        var visibleCount = 0;
        rows.forEach(function (tr) {
            var matchSearch = !search || (tr.getAttribute('data-search') || '').indexOf(search) >= 0;
            var matchStatus = !status || (tr.getAttribute('data-status') || '') === status;
            var matchRole = !role || (tr.getAttribute('data-role') || '') === role;
            var show = matchSearch && matchStatus && matchRole;
            tr.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        var noMatchRow = document.getElementById('usersNoMatchRow');
        if (noMatchRow) {
            noMatchRow.classList.toggle('d-none', visibleCount > 0 || rows.length === 0);
        }
    }

    if (usersTableBody) {
        [userSearch, statusFilter, roleFilter].forEach(function (el) {
            if (el) {
                el.addEventListener(el.tagName === 'SELECT' ? 'change' : 'input', applyUsersTableFilter);
            }
        });
        applyUsersTableFilter();
    }

    // Assign Position modal
    var modalAssign = document.getElementById('modalAssignPosition');
    var assignPositionUser = document.getElementById('assignPositionUser');
    var assignReason = document.getElementById('assignReason');
    var assignBase = document.getElementById('assignBase');
    var assignEffective = document.getElementById('assignEffective');
    var assignReferenceFile = document.getElementById('assignReferenceFile');
    var hdnReference = document.getElementById('hdnReference');
    var assignReferenceCurrent = document.getElementById('assignReferenceCurrent');
    var assignUnassignMode = document.getElementById('assignUnassignMode');
    var assignUnassignCheck = document.getElementById('assignUnassignCheck');
    var btnUnassignPosition = document.getElementById('btnUnassignPosition');
    var btnSaveAssignment = document.getElementById('btnSaveAssignment');
    var CSRF_TOKEN = '<?php echo htmlspecialchars($csrf_token ?? ''); ?>';
    var CSRF_HASH = '<?php echo htmlspecialchars($csrf_hash ?? ''); ?>';

    if (modalAssign) {
        modalAssign.addEventListener('show.bs.modal', function (e) {
            var btn = e.relatedTarget;
            if (!btn || !btn.classList.contains('js-assign-position')) return;
            var position = btn.getAttribute('data-position') || '';
            var title = btn.getAttribute('data-position-title') || 'Position';
            var isAssigned = btn.getAttribute('data-is-assigned') === '1';
            var userCustid = btn.getAttribute('data-user-custid') || '';
            var userDisplay = btn.getAttribute('data-user-display') || '';
            var reason = btn.getAttribute('data-reason') || '';
            var base = btn.getAttribute('data-base') || '';
            var effective = btn.getAttribute('data-effective') || '';
            var reference = btn.getAttribute('data-reference') || '';

            // If assigned user is inactive, they won't be in dropdown — add option so we can show current assignment
            if (userCustid && assignPositionUser && !assignPositionUser.querySelector('option[value="' + userCustid + '"]')) {
                var opt = document.createElement('option');
                opt.value = userCustid;
                opt.textContent = userDisplay || ('User #' + userCustid);
                opt.setAttribute('data-dynamic-assigned', '1');
                assignPositionUser.appendChild(opt);
            }

            modalAssign.setAttribute('data-position', position);
            document.getElementById('modalAssignPositionTitle').textContent = 'Assign User — ' + title;
            assignPositionUser.value = userCustid || '';
            assignReason.value = reason;
            assignBase.value = base;
            assignEffective.value = effective;
            if (hdnReference) hdnReference.value = reference || '';
            if (assignReferenceFile) assignReferenceFile.value = '';
            if (assignReferenceCurrent) {
                assignReferenceCurrent.innerHTML = reference
                    ? '<a href="<?php echo base_url(); ?>assets/uploads/' + reference + '" target="_blank" class="link">Current: ' + reference + '</a>'
                    : '';
            }
            assignUnassignCheck.checked = false;
            assignPositionUser.disabled = false;
            assignUnassignMode.classList.toggle('d-none', !isAssigned);
            btnUnassignPosition.style.display = isAssigned ? '' : 'none';
        });
        modalAssign.addEventListener('hidden.bs.modal', function () {
            if (assignPositionUser) {
                [].slice.call(assignPositionUser.querySelectorAll('option[data-dynamic-assigned="1"]')).forEach(function (o) { o.remove(); });
            }
        });
    }

    function toggleUnassignMode() {
        var unassign = assignUnassignCheck && assignUnassignCheck.checked;
        if (assignPositionUser) assignPositionUser.disabled = unassign;
    }
    if (assignUnassignCheck) assignUnassignCheck.addEventListener('change', toggleUnassignMode);

    function doAssignSave() {
        var position = modalAssign.getAttribute('data-position');
        var userCustid = assignPositionUser ? assignPositionUser.value : '';
        var reason = assignReason ? assignReason.value.trim() : '';
        if (!position || !userCustid || !reason) {
            alert('Please select a user and enter a reason.');
            return;
        }
        var fd = new FormData();
        fd.append(CSRF_TOKEN, CSRF_HASH);
        fd.append('position', position);
        fd.append('user_custid', userCustid);
        fd.append('reason', reason);
        fd.append('effective', assignEffective ? assignEffective.value : '');
        fd.append('base', assignBase ? assignBase.value : '');
        if (assignReferenceFile && assignReferenceFile.files && assignReferenceFile.files[0]) {
            fd.append('reference_file', assignReferenceFile.files[0]);
        } else if (hdnReference && hdnReference.value) {
            fd.append('reference', hdnReference.value);
        }
        fetch('<?php echo site_url('Management/AssignSave'); ?>', { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.success) { location.reload(); } else { alert(res.message || 'Error'); }
            })
            .catch(function () { alert('Request failed'); });
    }

    function doAssignUnassign() {
        var position = modalAssign.getAttribute('data-position');
        var reason = assignReason ? assignReason.value.trim() : '';
        if (!position || !reason) {
            alert('Please enter a reason for unassigning.');
            return;
        }
        if (!confirm('Unassign this position? This will remove the current assignment.')) return;
        var fd = new FormData();
        fd.append(CSRF_TOKEN, CSRF_HASH);
        fd.append('position', position);
        fd.append('reason', reason);
        fetch('<?php echo site_url('Management/AssignUnassign'); ?>', { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.success) { location.reload(); } else { alert(res.message || 'Error'); }
            })
            .catch(function () { alert('Request failed'); });
    }

    if (btnSaveAssignment) btnSaveAssignment.addEventListener('click', function () {
        if (assignUnassignCheck && assignUnassignCheck.checked) {
            doAssignUnassign();
        } else {
            doAssignSave();
        }
    });
    if (btnUnassignPosition) btnUnassignPosition.addEventListener('click', doAssignUnassign);

    // Add User: reset form on modal open
    var modalAddUser = document.getElementById('modalAddUser');
    var addUserPilotAccount = document.getElementById('addUserPilotAccount');
    var addUserPilotFields = document.getElementById('addUserPilotFields');
    if (modalAddUser) {
        modalAddUser.addEventListener('show.bs.modal', function () {
            document.getElementById('addUserFirstName').value = '';
            document.getElementById('addUserLastName').value = '';
            document.getElementById('addUserEmail').value = '';
            document.getElementById('addUserUsername').value = '';
            document.getElementById('addUserPassword').value = '';
            var roleSel = document.getElementById('addUserRole');
            if (roleSel && roleSel.options.length) roleSel.selectedIndex = 0;
            document.getElementById('addUserStatus').value = 'Active';
            if (addUserPilotAccount) addUserPilotAccount.checked = false;
            if (addUserPilotFields) addUserPilotFields.classList.add('d-none');
            if (document.getElementById('addUserEmployeeId')) document.getElementById('addUserEmployeeId').value = '';
            if (document.getElementById('addUserDepartment')) document.getElementById('addUserDepartment').value = '';
            var addShowInList = document.getElementById('addUserShowInPilotList');
            if (addShowInList) addShowInList.checked = true;
        });
    }
    // Toggle pilot fields when Pilot Account checkbox changes
    if (addUserPilotAccount && addUserPilotFields) {
        addUserPilotAccount.addEventListener('change', function () {
            addUserPilotFields.classList.toggle('d-none', !this.checked);
        });
    }

    // Activate / Deactivate user
    document.querySelectorAll('.js-activate-deactivate').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = this.getAttribute('data-id');
            var status = this.getAttribute('data-status');
            var name = this.getAttribute('data-name') || 'this user';
            var willActivate = status !== 'Active';
            var action = willActivate ? 'activate' : 'deactivate';
            if (!confirm('Are you sure you want to ' + action + ' ' + name + '?')) return;
            var fd = new FormData();
            fd.append(CSRF_TOKEN, CSRF_HASH);
            fd.append('user_custid', id);
            fd.append('active', willActivate ? 1 : 0);
            fetch('<?php echo site_url('Management/UserSetStatus'); ?>', { method: 'POST', body: fd })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (res.success) { location.reload(); } else { alert(res.message || 'Error'); }
                })
                .catch(function () { alert('Request failed'); });
        });
    });

    // Add User: Save
    document.getElementById('btnSaveAddUser').addEventListener('click', function () {
        var firstname = document.getElementById('addUserFirstName').value.trim();
        var lastname = document.getElementById('addUserLastName').value.trim();
        var email = document.getElementById('addUserEmail').value.trim();
        var username = document.getElementById('addUserUsername').value.trim();
        var password = document.getElementById('addUserPassword').value;
        if (!firstname || !lastname || !email || !username || !password) {
            alert('First name, last name, email, username and password are required.');
            return;
        }
        if (password.length < 4) {
            alert('Password must be at least 4 characters.');
            return;
        }
        var fd = new FormData();
        fd.append(CSRF_TOKEN, CSRF_HASH);
        fd.append('firstname', firstname);
        fd.append('lastname', lastname);
        fd.append('email', email);
        fd.append('username', username);
        fd.append('password', password);
        fd.append('role', document.getElementById('addUserRole').value);
        fd.append('status', document.getElementById('addUserStatus').value);
        var pilotAccountEl = document.getElementById('addUserPilotAccount');
        fd.append('pilot_account', pilotAccountEl && pilotAccountEl.checked ? '1' : '0');
        if (pilotAccountEl && pilotAccountEl.checked) {
            fd.append('employee_id', (document.getElementById('addUserEmployeeId') || {}).value || '');
            fd.append('department', (document.getElementById('addUserDepartment') || {}).value || '');
            var addShowInList = document.getElementById('addUserShowInPilotList');
            fd.append('show_in_pilot_list', addShowInList && addShowInList.checked ? '1' : '0');
        }
        fetch('<?php echo site_url('Management/UserSave'); ?>', { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (res.success) { location.reload(); } else { alert(res.message || 'Error'); }
            })
            .catch(function () { alert('Request failed'); });
    });

    // Open Add User modal when arriving from Pilots page (e.g. ?addUser=1&pilot=1)
    (function () {
        var params = new URLSearchParams(window.location.search);
        var addUser = params.get('addUser') === '1';
        var asPilot = params.get('pilot') === '1';
        if (addUser) {
            var usersSection = document.getElementById('usersSection');
            if (usersSection) {
                usersSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
            var btnAddUser = document.querySelector('[data-bs-target="#modalAddUser"]');
            if (btnAddUser) {
                setTimeout(function () {
                    btnAddUser.click();
                    if (asPilot) {
                        var pilotChk = document.getElementById('addUserPilotAccount');
                        var pilotFields = document.getElementById('addUserPilotFields');
                        if (pilotChk) {
                            pilotChk.checked = true;
                            if (pilotFields) pilotFields.classList.remove('d-none');
                        }
                        var roleSel = document.getElementById('addUserRole');
                        if (roleSel) {
                            for (var i = 0; i < roleSel.options.length; i++) {
                                if (roleSel.options[i].text.indexOf('PIC') >= 0 || roleSel.options[i].text.indexOf('Pilot') >= 0) {
                                    roleSel.selectedIndex = i;
                                    break;
                                }
                            }
                        }
                    }
                    history.replaceState(null, '', window.location.pathname);
                }, 400);
            }
        }
    })();
})();
</script>
