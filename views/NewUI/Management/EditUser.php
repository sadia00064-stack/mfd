<?php
/**
 * Edit User — full page with tabs (Account, Permissions, pilot-specific tabs for pilots).
 * For non-pilots: only Account and Permissions tabs.
 */
$user = isset($user) ? $user : [];
$isPilot = !empty($isPilot);
$pilotid = isset($pilotid) ? (int) $pilotid : 0;
$roles = isset($roles) ? $roles : [];
$modules = isset($modules) ? $modules : [];
$levels = isset($levels) ? $levels : ['VIEW', 'EDIT', 'MANAGE', 'APPROVE', 'ADMIN'];
$roleTemplates = isset($roleTemplates) ? $roleTemplates : [];
$Pilot = isset($Pilot) ? $Pilot : null;
$PilotLogin = isset($PilotLogin) ? $PilotLogin : [];
$PilotCheckList = isset($PilotCheckList) ? $PilotCheckList : (object)[];
$FlightLimit = isset($FlightLimit) ? $FlightLimit : [];
$PilotMedical = isset($PilotMedical) ? $PilotMedical : null;
$MedicalFrequency = isset($MedicalFrequency) ? $MedicalFrequency : '';
$AdminFiles = isset($AdminFiles) ? $AdminFiles : null;
$userId = (int) ($user['id'] ?? 0);
$pilot_tabs_visible = !empty($pilot_tabs_visible);
$pilot_tabs_editable = !empty($pilot_tabs_editable);
$account_tabs_editable = !empty($account_tabs_editable);
$save_button_enabled = !empty($save_button_enabled);
$account_attr = $account_tabs_editable ? '' : 'disabled';
$readonly_attr = $pilot_tabs_visible && !$pilot_tabs_editable ? 'disabled' : '';
$disabled_attr = $pilot_tabs_visible && !$pilot_tabs_editable ? 'disabled' : '';
$show_permissions_tab = isset($show_permissions_tab) ? $show_permissions_tab : true;
$show_company_tab = !empty($show_company_tab);
$company_data = isset($company_data) ? $company_data : [];
$States = isset($States) ? $States : '';
?>
<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    <a href="<?php echo site_url('Management'); ?>" class="text-muted">Management & Users</a>
                </div>
                <h2 class="page-title">Edit User — <?php echo htmlspecialchars($user['fullName'] ?? 'User'); ?></h2>
                <div class="text-muted">
                    <?php if ($isPilot): ?>
                    <span class="badge bg-blue-lt">Pilot</span>
                    <?php else: ?>
                    <span class="badge bg-secondary-lt">Non-pilot</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="<?php echo site_url('Management'); ?>" class="btn btn-outline-secondary">Back to List</a>
            </div>
        </div>
    </div>
</div>

<?php if ($pilot_tabs_visible): ?>
<link rel="stylesheet" href="<?php echo base_url('assets/bower_components/dropzone/dist/min/dropzone.min.css'); ?>">
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
/* Dropzone — Tabler integration */
.dropzone {
    border: 2px dashed var(--tblr-border-color);
    border-radius: var(--tblr-border-radius);
    background: var(--tblr-bg-surface-secondary);
    min-height: 140px;
    padding: 1.25rem;
    transition: border-color .15s, background-color .15s;
}
.dropzone:hover, .dropzone.dz-drag-hover {
    border-color: var(--tblr-primary);
    background: var(--tblr-bg-surface-secondary);
}
.dropzone .dz-message {
    margin: 0;
    padding: 1.5rem;
    text-align: center;
    color: var(--tblr-muted);
    font-size: 0.875rem;
}
.dropzone .dz-preview {
    margin: 0.5rem;
}
.dropzone .dz-preview .dz-image {
    border-radius: var(--tblr-border-radius);
}
.dropzone .dz-preview .dz-success-mark, .dropzone .dz-preview .dz-error-mark {
    margin-top: -20px;
}
/* DataTables + Tabler: full-width tables */
.dataTables_wrapper {
    width: 100%;
}
.dataTables_wrapper .dataTables_scroll {
    width: 100% !important;
}
.dataTables_wrapper table.dataTable {
    width: 100% !important;
}
.dataTables_wrapper .dataTables_paginate {
    padding-top: 0.75rem;
}
</style>
<?php endif; ?>
<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div id="alert-success-container" class="mb-3"></div>
        <form id="frmEditUser" method="post" action="<?php echo site_url('Management/UserUpdate'); ?>" enctype="multipart/form-data">
            <input type="hidden" name="<?php echo $csrf_token ?? 'csrf_test_name'; ?>" value="<?php echo $csrf_hash ?? ''; ?>">
            <input type="hidden" name="user_custid" value="<?php echo $userId; ?>">
            <input type="hidden" name="pilotid" value="<?php echo $pilotid ?: 0; ?>">
            <?php if (!$show_permissions_tab): ?>
            <input type="hidden" name="permissions" id="hdnPermissions" value="">
            <?php endif; ?>
            <?php if ($isPilot && $Pilot): ?>
            <input type="hidden" name="hdnFile" value="<?php echo htmlspecialchars($Pilot->pilotfile ?? ''); ?>">
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs">
                        <li class="nav-item">
                            <a href="#tab-account" class="nav-link active" data-bs-toggle="tab">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="7" r="4"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
                                Account
                            </a>
                        </li>
                        <?php if ($show_permissions_tab): ?>
                        <li class="nav-item">
                            <a href="#tab-permissions" class="nav-link" data-bs-toggle="tab">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"/><path d="M12 11m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/></svg>
                                Permissions
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php if ($show_company_tab): ?>
                        <li class="nav-item">
                            <a href="#tab-company" class="nav-link" data-bs-toggle="tab">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 21l18 0"/><path d="M9 8l1 0"/><path d="M9 12l1 0"/><path d="M9 16l1 0"/><path d="M14 8l1 0"/><path d="M14 12l1 0"/><path d="M14 16l1 0"/><path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16"/></svg>
                                Company Data
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php if ($pilot_tabs_visible): ?>
                        <li class="nav-item">
                            <a href="#tab-employment" class="nav-link" data-bs-toggle="tab">Employment</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-presignup" class="nav-link" data-bs-toggle="tab">Pre-Signup</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-newhire" class="nav-link" data-bs-toggle="tab">New Hire Records</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-training" class="nav-link" data-bs-toggle="tab">Training</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-management" class="nav-link" data-bs-toggle="tab">Management</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-recurrent" class="nav-link" data-bs-toggle="tab">Recurrent</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-medical" class="nav-link" data-bs-toggle="tab">Medical</a>
                        </li>
                        <li class="nav-item">
                            <a href="#tab-flightlimits" class="nav-link" data-bs-toggle="tab">Flight Limits</a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Tab: Account -->
                        <div class="tab-pane active show" id="tab-account">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">First name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="firstname" value="<?php echo htmlspecialchars($user['firstname'] ?? ''); ?>" required <?php echo $account_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Last name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="lastname" value="<?php echo htmlspecialchars($user['lastname'] ?? ''); ?>" required <?php echo $account_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="txPilotEmail" value="<?php echo htmlspecialchars($user['email'] ?? $PilotLogin['email'] ?? ''); ?>" <?php echo ($account_tabs_editable || ($isPilot && $pilot_tabs_editable)) ? '' : 'disabled'; ?>>
                                    <?php if ($isPilot): ?>
                                    <div class="form-text">Pilot email<?php echo ($account_tabs_editable || $pilot_tabs_editable) ? ' (can be edited)' : ' (read-only)'; ?>.</div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username'] ?? $PilotLogin['username'] ?? ''); ?>" readonly disabled>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Password</label>
                                    <input type="password" class="form-control" name="password" placeholder="Leave empty to keep" autocomplete="new-password" <?php echo $account_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Status</label>
                                    <?php if ($show_company_tab): ?>
                                    <input type="hidden" name="status" value="Active">
                                    <input type="text" class="form-control" value="Active" readonly disabled>
                                    <div class="form-text">Root operator cannot be deactivated.</div>
                                    <?php else: ?>
                                    <select class="form-select" name="status" <?php echo $account_attr; ?>>
                                        <option value="Active" <?php echo ($user['status'] ?? '') === 'Active' ? 'selected' : ''; ?>>Active</option>
                                        <option value="Inactive" <?php echo ($user['status'] ?? '') === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    </select>
                                    <?php endif; ?>
                                </div>
                                <?php if ($pilot_tabs_visible): ?>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="show_in_pilot_list" value="1" id="showInPilotList" <?php echo ($user['showInPilotList'] ?? 1) ? 'checked' : ''; ?> <?php echo ($account_tabs_editable ? '' : 'disabled'); ?>>
                                        <label class="form-check-label" for="showInPilotList">Show in pilot list</label>
                                    </div>
                                    <div class="form-text">When checked, pilot appears in MyAccount/Pilots and pilot dropdowns.</div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if ($show_company_tab): ?>
                        <!-- Tab: Company Data (root operator only) -->
                        <div class="tab-pane" id="tab-company">
                            <p class="text-muted small mb-3">Company address and contact information.</p>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Company Name</label>
                                    <input type="text" class="form-control" name="txCName" value="<?php echo htmlspecialchars($company_data['companyname'] ?? ''); ?>" <?php echo $account_attr; ?>>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">FAA Certificate #</label>
                                    <input type="text" class="form-control" name="txFaaCertNumber" maxlength="20" placeholder="e.g. ABCD123456" value="<?php echo htmlspecialchars($company_data['faa_cert_number'] ?? ''); ?>" <?php echo $account_attr; ?>>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address 1</label>
                                    <input type="text" class="form-control" name="txAddress1" value="<?php echo htmlspecialchars($company_data['address1'] ?? ''); ?>" <?php echo $account_attr; ?>>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address 2</label>
                                    <input type="text" class="form-control" name="txAddress2" value="<?php echo htmlspecialchars($company_data['address2'] ?? ''); ?>" <?php echo $account_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" name="txCity" value="<?php echo htmlspecialchars($company_data['city'] ?? ''); ?>" <?php echo $account_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">State</label>
                                    <?php echo $States; ?>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Zip</label>
                                    <input type="text" class="form-control" name="txZip" value="<?php echo htmlspecialchars($company_data['zip'] ?? ''); ?>" <?php echo $account_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Phone</label>
                                    <input type="text" class="form-control" name="txPhone" value="<?php echo htmlspecialchars($company_data['phone'] ?? ''); ?>" <?php echo $account_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Mobile</label>
                                    <input type="text" class="form-control" name="txMobile" value="<?php echo htmlspecialchars($company_data['cell'] ?? ''); ?>" <?php echo $account_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Fax</label>
                                    <input type="text" class="form-control" name="txFax" value="<?php echo htmlspecialchars($company_data['fax'] ?? ''); ?>" <?php echo $account_attr; ?>>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($show_permissions_tab): ?>
                        <!-- Tab: Permissions -->
                        <div class="tab-pane" id="tab-permissions">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Role template</label>
                                    <select class="form-select" name="role" <?php echo $account_attr; ?>>
                                        <?php foreach ($roles as $r): ?>
                                        <option value="<?php echo htmlspecialchars($r); ?>" <?php echo ($user['roleTemplate'] ?? '') === $r ? 'selected' : ''; ?>><?php echo htmlspecialchars($r); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-2 d-flex justify-content-between align-items-center">
                                <div>
                                    <h4 class="mb-1">Permissions</h4>
                                    <p class="text-muted small mb-0">Check one permission level per module. Unchecked means NONE.</p>
                                </div>
                                <?php if ($account_tabs_editable): ?>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnResetToTemplate">Reset to template</button>
                                <?php endif; ?>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table" id="permissionsMatrix">
                                    <thead>
                                        <tr>
                                            <th style="min-width: 220px;">Module / Function</th>
                                            <?php foreach ($levels as $lvl): ?>
                                            <th class="text-center" style="width: 70px;"><?php echo htmlspecialchars($lvl); ?></th>
                                            <?php endforeach; ?>
                                            <th class="text-center" style="width: 100px;">Effective</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $perms = $user['permissions'] ?? [];
                                        foreach ($modules as $m):
                                            $modKey = $m['key'] ?? '';
                                            $effective = $perms[$modKey] ?? 'NONE';
                                        ?>
                                        <tr data-module="<?php echo htmlspecialchars($modKey); ?>">
                                            <td>
                                                <div class="fw-semibold"><?php echo htmlspecialchars($modKey); ?></div>
                                                <div class="text-muted small"><?php echo htmlspecialchars($m['desc'] ?? ''); ?></div>
                                            </td>
                                            <?php foreach ($levels as $lvl): ?>
                                            <td class="text-center">
                                                <input type="checkbox" class="form-check-input perm-checkbox" data-module="<?php echo htmlspecialchars($modKey); ?>" data-level="<?php echo htmlspecialchars($lvl); ?>" aria-label="<?php echo htmlspecialchars($modKey . ' ' . $lvl); ?>" <?php echo $effective === $lvl ? 'checked' : ''; ?> <?php echo $account_attr; ?>>
                                            </td>
                                            <?php endforeach; ?>
                                            <td class="text-center">
                                                <span class="badge perm-effective <?php echo $effective && $effective !== 'NONE' ? 'bg-azure-lt text-azure-lt-fg' : 'bg-secondary-lt text-secondary-lt-fg'; ?>" data-module="<?php echo htmlspecialchars($modKey); ?>"><?php echo htmlspecialchars($effective); ?></span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <input type="hidden" name="permissions" id="hdnPermissions" value="">
                        </div>
                        <?php endif; ?>

                        <?php if ($pilot_tabs_visible && $Pilot): ?>
                        <!-- Tab: Employment -->
                        <div class="tab-pane" id="tab-employment">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Employee ID</label>
                                    <input type="text" class="form-control" name="employee_id" value="<?php echo htmlspecialchars($Pilot->employee_id ?? ''); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Department</label>
                                    <input type="text" class="form-control" name="txDepartment" value="<?php echo htmlspecialchars($Pilot->dep ?? ''); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Hire Date</label>
                                    <input type="date" class="form-control" name="dtHireDate" id="dtHireDate" value="<?php echo !empty($Pilot->datecreated) && $Pilot->datecreated !== '0000-00-00' ? date('Y-m-d', strtotime($Pilot->datecreated)) : ''; ?>" <?php echo $readonly_attr; ?>>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" name="address" value="<?php echo htmlspecialchars($Pilot->address ?? ''); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" name="city" value="<?php echo htmlspecialchars($Pilot->city ?? ''); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">State</label>
                                    <input type="text" class="form-control" name="state" value="<?php echo htmlspecialchars($Pilot->state ?? ''); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Zip Code</label>
                                    <input type="text" class="form-control" name="zip" value="<?php echo htmlspecialchars($Pilot->zip ?? ''); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                                <?php if ($pilot_tabs_editable): ?>
                                <div class="col-md-6">
                                    <label class="form-label">Pilot Document</label>
                                    <input type="file" class="form-control" name="flPilot" id="flPilot" accept=".pdf,.doc,.docx">
                                    <?php if (!empty($Pilot->pilotfile)): ?>
                                    <div class="form-text mt-1">
                                        <a href="<?php echo base_url('assets/uploads/' . htmlspecialchars($Pilot->pilotfile)); ?>" download><?php echo htmlspecialchars($Pilot->pilotfile); ?></a>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Tab: Pre-Signup -->
                        <div class="tab-pane" id="tab-presignup">
                            <p class="text-muted small mb-3">Pre-signup flight time for Part 135 cumulative limits.</p>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Total Flight Time Prior to Sign Up</label>
                                    <input type="number" class="form-control" name="txTTPrior" value="<?php echo htmlspecialchars($Pilot->totalhourspriortosignup ?? ''); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Total Rest Periods for Previous 2 Months</label>
                                    <input type="number" class="form-control" name="txTR2Months" value="<?php echo htmlspecialchars($Pilot->totalrest2monthsprior ?? ''); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Total Hours Flown in Previous 12 Months</label>
                                    <input type="number" class="form-control" name="txHF12Months" value="<?php echo htmlspecialchars($Pilot->totalhours12monthsprior ?? ''); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Total Hours Flown in Previous 6 Months</label>
                                    <input type="number" class="form-control" name="txHF6Months" value="<?php echo htmlspecialchars($Pilot->totalhours6monthsprior ?? ''); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Total Hours Flown in Previous Quarter</label>
                                    <input type="number" class="form-control" name="txHF3Months" value="<?php echo htmlspecialchars($Pilot->totalhours3monthsprior ?? ''); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                            </div>
                            <input type="hidden" name="txPilotID" value="<?php echo $pilotid; ?>">
                        </div>

                        <!-- Tab: New Hire Records -->
                        <div class="tab-pane" id="tab-newhire">
                            <?php if ($AdminFiles): ?>
                            <p class="mb-3"><a href="<?php echo base_url('assets/adminfiles/' . ($AdminFiles->pilot_details ?? '')); ?>" target="_blank" class="btn btn-outline-primary btn-sm">Download Form</a></p>
                            <?php endif; ?>
                            <?php if ($pilot_tabs_editable): ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h4 class="card-title mb-3">Upload File</h4>
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">File Name</label>
                                            <input type="text" class="form-control" id="fileName2" name="fileName2" placeholder="Optional">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Due Date</label>
                                            <input type="date" class="form-control" id="dueDate2" name="dueDate2">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Notes</label>
                                            <input type="text" class="form-control" id="notes2" name="notes2" placeholder="Optional">
                                        </div>
                                    </div>
                                    <div id="dZUpload2" class="dropzone"></div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-primary btn-sm" id="btnsubmit2">Process Files</button>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <h4 class="mb-2">Uploaded Files</h4>
                            <div class="card">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-vcenter card-table table-sm mb-0" id="tbDirectories2"><thead><tr><th>File Name</th><th>Notes</th><th>Due Date</th><th class="w-1"></th></tr></thead><tbody></tbody></table>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-12"><label class="form-label">Certificate</label><br>
                                    <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="chk_cert_com" id="chk_cert_com" value="1" <?php echo ($PilotCheckList->chk_cert_com ?? false) ? 'checked' : ''; ?> <?php echo $disabled_attr; ?>><label class="form-check-label" for="chk_cert_com">Commercial</label></div>
                                    <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="chk_cert_atp" id="chk_cert_atp" value="1" <?php echo ($PilotCheckList->chk_cert_atp ?? false) ? 'checked' : ''; ?> <?php echo $disabled_attr; ?>><label class="form-check-label" for="chk_cert_atp">ATP</label></div>
                                    <div class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="chk_cert_fli" id="chk_cert_fli" value="1" <?php echo ($PilotCheckList->chk_cert_fli ?? false) ? 'checked' : ''; ?> <?php echo $disabled_attr; ?>><label class="form-check-label" for="chk_cert_fli">Flight Instructor</label></div>
                                </div>
                                <div class="col-12"><label class="form-label">Qualifications Audit (resume or form)</label><br>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="chk_qual_audit" id="chk_qual_audit" value="1" <?php echo ($PilotCheckList->chk_qual_audit ?? false) ? 'checked' : ''; ?> <?php echo $disabled_attr; ?>><label class="form-check-label" for="chk_qual_audit">Completed, on file PBO</label></div>
                                </div>
                                <div class="col-12"><label class="form-label">Proof of Initial Drug Test (not results)</label><br>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="chk_proof_drug" id="chk_proof_drug" value="1" <?php echo ($PilotCheckList->chk_proof_drug ?? false) ? 'checked' : ''; ?> <?php echo $disabled_attr; ?>><label class="form-check-label" for="chk_proof_drug">Completed, on file PBO</label></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Type Ratings</label>
                                    <input type="text" class="form-control" name="type_rating" id="type_rating" value="<?php echo htmlspecialchars($Pilot->type_rating ?? ''); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                            </div>
                        </div>

                        <!-- Tab: Training -->
                        <div class="tab-pane" id="tab-training">
                            <?php if ($AdminFiles): ?>
                            <p class="mb-3"><a href="<?php echo base_url('assets/adminfiles/' . ($AdminFiles->initial_hire ?? '')); ?>" target="_blank" class="btn btn-outline-primary btn-sm">Training Forms</a></p>
                            <?php endif; ?>
                            <?php if ($pilot_tabs_editable): ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h4 class="card-title mb-3">Upload File</h4>
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">File Name</label>
                                            <input type="text" class="form-control" id="fileName1" name="fileName1" placeholder="Optional">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Due Date</label>
                                            <input type="date" class="form-control" id="dueDate1" name="dueDate1">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Notes</label>
                                            <input type="text" class="form-control" id="notes1" name="notes1" placeholder="Optional">
                                        </div>
                                    </div>
                                    <div id="dZUpload1" class="dropzone"></div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-primary btn-sm" id="btnsubmit1">Process Files</button>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <h4 class="mb-2">Uploaded Files</h4>
                            <div class="card">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-vcenter card-table table-sm mb-0" id="tbDirectories1"><thead><tr><th>File Name</th><th>Notes</th><th>Due Date</th><th class="w-1"></th></tr></thead><tbody></tbody></table>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-2 mt-2">
                                <?php
                                $trainingChecks = ['ck_basic_indoc'=>'Basic Indoc','ck_initial_ground'=>'Initial Ground','ck_initial_flight'=>'Initial Flight','ck_hamzat'=>'HAMZAT','ck_drug'=>'Drug & Alcohol','ck_security'=>'Security','ck_ground_ins'=>'Ground Instructor','ck_flight_ins'=>'Flight Instructor','ck_check_pilot'=>'Check Pilot'];
                                foreach ($trainingChecks as $k=>$l): ?>
                                <div class="col-md-6"><div class="form-check"><input class="form-check-input" type="checkbox" name="<?php echo $k; ?>" id="<?php echo $k; ?>" value="1" <?php echo ($PilotCheckList->$k ?? false) ? 'checked' : ''; ?> <?php echo $disabled_attr; ?>><label class="form-check-label" for="<?php echo $k; ?>"><?php echo $l; ?> — On file at PBO</label></div></div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Tab: Management -->
                        <div class="tab-pane" id="tab-management">
                            <?php if ($pilot_tabs_editable): ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h4 class="card-title mb-3">Upload File</h4>
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">File Name</label>
                                            <input type="text" class="form-control" id="fileName3" name="fileName3" placeholder="Optional">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Due Date</label>
                                            <input type="date" class="form-control" id="dueDate3" name="dueDate3">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Notes</label>
                                            <input type="text" class="form-control" id="notes3" name="notes3" placeholder="Optional">
                                        </div>
                                    </div>
                                    <div id="dZUpload3" class="dropzone"></div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-primary btn-sm" id="btnsubmit3">Process Files</button>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <h4 class="mb-2">Uploaded Files</h4>
                            <div class="card">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-vcenter card-table table-sm mb-0" id="tbDirectories3"><thead><tr><th>File Name</th><th>Notes</th><th>Due Date</th><th class="w-1"></th></tr></thead><tbody></tbody></table>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-2 mt-2">
                                <?php
                                $mgmtChecks = ['ck_dir_of_safety'=>'Director of Safety','ck_dir_of_operations'=>'Director of Operations','ck_chief_pilot'=>'Chief Pilot','ck_dir_of_maint'=>'Director of Maintenance'];
                                foreach ($mgmtChecks as $k=>$l): ?>
                                <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="<?php echo $k; ?>" id="<?php echo $k; ?>" value="1" <?php echo ($PilotCheckList->$k ?? false) ? 'checked' : ''; ?> <?php echo $disabled_attr; ?>><label class="form-check-label" for="<?php echo $k; ?>"><?php echo $l; ?> — On file at PBO</label></div></div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Tab: Recurrent -->
                        <div class="tab-pane" id="tab-recurrent">
                            <?php if ($pilot_tabs_editable): ?>
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h4 class="card-title mb-3">Upload File</h4>
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">File Name</label>
                                            <input type="text" class="form-control" id="fileName4" name="fileName4" placeholder="Optional">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Due Date</label>
                                            <input type="date" class="form-control" id="dueDate4" name="dueDate4">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Notes</label>
                                            <input type="text" class="form-control" id="notes4" name="notes4" placeholder="Optional">
                                        </div>
                                    </div>
                                    <div id="dZUpload4" class="dropzone"></div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-primary btn-sm" id="btnsubmit4">Process Files</button>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <h4 class="mb-2">Uploaded Files</h4>
                            <div class="card">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-vcenter card-table table-sm mb-0" id="tbDirectories4"><thead><tr><th>File Name</th><th>Notes</th><th>Due Date</th><th class="w-1"></th></tr></thead><tbody></tbody></table>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-2 mt-2">
                                <?php
                                $recChecks = ['ck_pilot_duty'=>'Pilot Duty Assignment','ck_rec_training'=>'Recurrent Training','ck_rec_checking'=>'Recurrent Checking','ck_flight_ins_check'=>'Flight Instructor/Check Pilot','ck_maint_hamzat'=>'HAZMAT'];
                                foreach ($recChecks as $k=>$l): ?>
                                <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="<?php echo $k; ?>" id="<?php echo $k; ?>" value="1" <?php echo ($PilotCheckList->$k ?? false) ? 'checked' : ''; ?> <?php echo $disabled_attr; ?>><label class="form-check-label" for="<?php echo $k; ?>"><?php echo $l; ?> — On file at PBO</label></div></div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Tab: Medical -->
                        <div class="tab-pane" id="tab-medical">
                            <?php
                            $mftype = $mfreq = $mdue = $mcomment = '';
                            if ($PilotMedical) {
                                $mfreq = $PilotMedical->frequency ?? '';
                                $mdue = $PilotMedical->due ?? '';
                                if ($mdue === '0000-00-00 00:00:00' || $mdue === '0000-00-00') $mdue = date('m/d/Y');
                                else $mdue = date('m/d/Y', strtotime($mdue));
                                $mcomment = $PilotMedical->comment ?? '';
                            }
                            ?>
                            <p class="text-muted small mb-3">Pilot medical information.</p>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Frequency</label>
                                    <select class="form-select" name="medFrequecyType" id="medFrequecyType" <?php echo $disabled_attr; ?>>
                                        <?php echo $MedicalFrequency; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Last Complied With</label>
                                    <input type="date" class="form-control" name="dtMDuedate" id="dtMDuedate" value="<?php $d = isset($PilotMedical) ? ($PilotMedical->due ?? '') : ''; echo (!empty($d) && $d !== '0000-00-00 00:00:00' && $d !== '0000-00-00') ? date('Y-m-d', strtotime($d)) : ''; ?>" <?php echo $readonly_attr; ?>>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Comments</label>
                                    <input type="text" class="form-control" name="txComments" id="txComments" value="<?php echo htmlspecialchars($mcomment); ?>" <?php echo $readonly_attr; ?>>
                                </div>
                            </div>
                            <input type="hidden" name="rdFreqType" value="Calender">
                        </div>

                        <!-- Tab: Flight Limits -->
                        <div class="tab-pane" id="tab-flightlimits">
                            <?php $ftType = (string)($Pilot->flighttimelimittype ?? '1'); ?>
                            <input type="hidden" name="OldLimitType" value="<?php echo htmlspecialchars($ftType); ?>">
                            <p class="text-muted small mb-3">Part 135 flight time limits.</p>
                            <div class="mb-3">
                                <div class="form-check"><input class="form-check-input" type="radio" name="rdFlightType" value="1" id="rdFlightType1" <?php echo $ftType==='1'?'checked':''; ?> <?php echo $disabled_attr; ?>><label class="form-check-label" for="rdFlightType1">Use PART 135 Scheduled Limits</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="rdFlightType" value="2" id="rdFlightType2" <?php echo $ftType==='2'?'checked':''; ?> <?php echo $disabled_attr; ?>><label class="form-check-label" for="rdFlightType2">Use PART 135 Non Scheduled Limits</label></div>
                                <div class="form-check"><input class="form-check-input" type="radio" name="rdFlightType" value="3" id="rdFlightType3" <?php echo $ftType==='3'?'checked':''; ?> <?php echo $disabled_attr; ?>><label class="form-check-label" for="rdFlightType3">User Defined</label></div>
                            </div>
                            <div id="dvFlightLimit" class="mb-3" style="display:<?php echo $ftType==='3'?'none':'block'; ?>">
                                <div class="table-responsive"><table class="table table-sm" id="tbFlightLimits"><thead><tr><th>Limit Type</th><th>Frequency Type</th><th>Frequency</th><th>Limits</th></tr></thead><tbody></tbody></table></div>
                            </div>
                            <div id="dvCustomLimit" style="display:<?php echo $ftType==='3'?'block':'none'; ?>">
                                <div class="table-responsive mb-2"><table class="table table-sm" id="tbCustomLimit"><thead><tr><th>Frequency Type</th><th>Frequency</th><th>Limit (Hrs)</th><th></th></tr></thead><tbody>
                                <?php foreach ($FlightLimit as $fl): $fl = is_object($fl)?(array)$fl:$fl; if ((int)($fl['limit_type_id']??0)!==3) continue; $flid=(int)($fl['id']??0); ?>
                                <tr data-limit-id="<?php echo $flid; ?>">
                                    <td><select class="form-select form-select-sm" name="CustomLimits[][FrequencyType]" <?php echo $disabled_attr; ?>><option value="Years" <?php echo ($fl['frequency_type']??'')==='Years'?'selected':''; ?>>Years</option><option value="Months" <?php echo ($fl['frequency_type']??'')==='Months'?'selected':''; ?>>Months</option><option value="Quarters" <?php echo ($fl['frequency_type']??'')==='Quarters'?'selected':''; ?>>Quarters</option><option value="Days" <?php echo ($fl['frequency_type']??'')==='Days'?'selected':''; ?>>Days</option><option value="Hours" <?php echo ($fl['frequency_type']??'')==='Hours'?'selected':''; ?>>Hours</option></select></td>
                                    <td><input type="number" class="form-control form-control-sm" name="CustomLimits[][Frequency]" value="<?php echo htmlspecialchars($fl['frequency']??''); ?>" <?php echo $readonly_attr; ?>></td>
                                    <td><input type="number" class="form-control form-control-sm" name="CustomLimits[][Limit]" value="<?php echo htmlspecialchars($fl['limits']??''); ?>" <?php echo $readonly_attr; ?>><input type="hidden" name="CustomLimits[][ID]" value="<?php echo $flid; ?>"></td>
                                    <td><?php if ($pilot_tabs_editable): ?><button type="button" class="btn btn-sm btn-outline-danger" onclick="editUserDeleteLimit(<?php echo $flid; ?>)">×</button><?php endif; ?></td>
                                </tr>
                                <?php endforeach; ?>
                                </tbody></table></div>
                                <?php if ($pilot_tabs_editable): ?>
                                <div class="row g-2">
                                    <div class="col-md-3"><select class="form-select form-select-sm" id="txAddFtype"><option value="Years">Years</option><option value="Months">Months</option><option value="Quarters">Quarters</option><option value="Days">Days</option><option value="Hours">Hours</option></select></div>
                                    <div class="col-md-2"><input type="number" class="form-control form-control-sm" id="txAddFreq" placeholder="Freq"></div>
                                    <div class="col-md-2"><input type="number" class="form-control form-control-sm" id="txAddLimit" placeholder="Limit"></div>
                                    <div class="col-md-2"><button type="button" class="btn btn-sm btn-outline-info" onclick="editUserAddLimit()">+ Add</button></div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary" id="btnSaveEditUser" <?php echo $save_button_enabled ? '' : 'disabled'; ?>>Save Changes</button>
                    <a href="<?php echo site_url('Management'); ?>" class="btn btn-link link-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
(function () {
    var ROLE_TEMPLATES = <?php echo json_encode($roleTemplates); ?>;
    var MODULES = <?php echo json_encode(array_column($modules, 'key')); ?>;
    var LEVELS = <?php echo json_encode($levels); ?>;
    var accountTabsEditable = <?php echo $account_tabs_editable ? 'true' : 'false'; ?>;
    var pilotTabsEditable = <?php echo $pilot_tabs_editable ? 'true' : 'false'; ?>;
    var pilotTabsVisible = <?php echo $pilot_tabs_visible ? 'true' : 'false'; ?>;

    function showSuccessAlert(message) {
        var container = document.getElementById('alert-success-container');
        if (!container) return;
        var txt = document.createElement('div');
        txt.textContent = message || 'User updated.';
        var escaped = txt.innerHTML;
        container.innerHTML = '<div class="alert alert-success alert-dismissible" role="alert"><div class="d-flex"><div><svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg></div><div><h4 class="alert-title">Completed successfully!</h4><div class="text-secondary">' + escaped + '</div></div></div><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        container.scrollIntoView({ behavior: 'smooth', block: 'start' });
        setTimeout(function () { window.scrollBy(0, -100); }, 350);
    }

    function normalizeTemplate(tpl, def) {
        var out = {};
        MODULES.forEach(function (k) {
            out[k] = (tpl && tpl[k]) ? tpl[k] : (def || 'NONE');
        });
        return out;
    }

    function updateEffectiveBadge(moduleKey, level) {
        var badge = document.querySelector('.perm-effective[data-module="' + moduleKey + '"]');
        if (badge) {
            badge.textContent = level || 'NONE';
            badge.className = 'badge perm-effective ' + (level && level !== 'NONE' ? 'bg-azure-lt text-azure-lt-fg' : 'bg-secondary-lt text-secondary-lt-fg');
        }
    }

    function setPermission(moduleKey, level) {
        var row = document.querySelector('tr[data-module="' + moduleKey + '"]');
        if (!row) return;
        var effective = level && level !== 'NONE' ? level : 'NONE';
        row.querySelectorAll('.perm-checkbox').forEach(function (cb) {
            cb.checked = (cb.getAttribute('data-level') === effective);
        });
        updateEffectiveBadge(moduleKey, effective);
    }

    function getPermissionsFromMatrix() {
        var perms = {};
        document.querySelectorAll('#permissionsMatrix tbody tr').forEach(function (tr) {
            var mod = tr.getAttribute('data-module');
            var effective = tr.querySelector('.perm-effective');
            perms[mod] = effective ? effective.textContent : 'NONE';
        });
        return perms;
    }

    function applyPermissionsToMatrix(perms) {
        var p = perms || {};
        MODULES.forEach(function (mod) {
            var level = p[mod] || 'NONE';
            setPermission(mod, level);
        });
    }

    // Form submit: serialize permissions and send via AJAX
    var form = document.getElementById('frmEditUser');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = document.getElementById('btnSaveEditUser');
            if (btn && btn.disabled) return;
            var hdnPerms = document.getElementById('hdnPermissions');
            if (hdnPerms) {
                hdnPerms.value = JSON.stringify(getPermissionsFromMatrix());
            }
            var fd = new FormData(form);
            if (hdnPerms) {
                fd.set('permissions', hdnPerms.value);
            }
            if (btn) btn.disabled = true;
            fetch(form.action, { method: 'POST', body: fd })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (btn) btn.disabled = false;
                    if (res.success) {
                        showSuccessAlert(res.message || 'User updated.');
                    } else {
                        alert(res.message || 'Error saving.');
                    }
                })
                .catch(function () {
                    if (btn) btn.disabled = false;
                    alert('Request failed.');
                });
        });
    }

    // Permission checkboxes: only one per row (radio-like)
    document.querySelectorAll('.perm-checkbox').forEach(function (cb) {
        cb.addEventListener('change', function () {
            var mod = this.getAttribute('data-module');
            var lvl = this.getAttribute('data-level');
            if (this.checked) {
                setPermission(mod, lvl);
            } else {
                setPermission(mod, 'NONE');
            }
        });
    });

    // Role template change: apply template
    var roleSelect = document.querySelector('select[name="role"]');
    if (roleSelect) {
        roleSelect.addEventListener('change', function () {
            var role = this.value;
            var tpl = ROLE_TEMPLATES[role] ? normalizeTemplate(ROLE_TEMPLATES[role]) : {};
            applyPermissionsToMatrix(tpl);
        });
    }

    // Reset to template
    var btnReset = document.getElementById('btnResetToTemplate');
    if (btnReset) {
        btnReset.addEventListener('click', function () {
            var role = roleSelect ? roleSelect.value : '';
            var tpl = ROLE_TEMPLATES[role] ? normalizeTemplate(ROLE_TEMPLATES[role]) : {};
            applyPermissionsToMatrix(tpl);
        });
    }

    // Save button: disable when active tab is read-only (Account/Permissions vs pilot tabs)
    var btnSave = document.getElementById('btnSaveEditUser');
    var accountTabIds = ['tab-account', 'tab-permissions'];
    var pilotTabIds = ['tab-employment', 'tab-presignup', 'tab-newhire', 'tab-training', 'tab-management', 'tab-recurrent', 'tab-medical', 'tab-flightlimits'];
    function updateSaveButtonForTab(tabId) {
        if (!btnSave) return;
        if (accountTabIds.indexOf(tabId) >= 0) {
            btnSave.disabled = !accountTabsEditable;
        } else if (pilotTabsVisible && pilotTabIds.indexOf(tabId) >= 0) {
            btnSave.disabled = !pilotTabsEditable;
        } else {
            btnSave.disabled = !accountTabsEditable && !(pilotTabsVisible && pilotTabsEditable);
        }
    }
    document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function (el) {
        el.addEventListener('shown.bs.tab', function (e) {
            var href = (e.target.getAttribute('href') || '').replace('#', '');
            if (href) updateSaveButtonForTab(href);
        });
    });
    updateSaveButtonForTab('tab-account');

})();
</script>
<?php if ($pilot_tabs_visible): ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="<?php echo base_url('assets/bower_components/dropzone/dist/min/dropzone.min.js'); ?>"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
(function() {
    var pilotid = <?php echo (int)$pilotid; ?>;
    var baseUrl = '<?php echo base_url(); ?>';
    var csrfName = '<?php echo $csrf_token ?? "csrf_test_name"; ?>';
    var csrfHash = '<?php echo $csrf_hash ?? ""; ?>';
    var pilotEditable = <?php echo $pilot_tabs_editable ? 'true' : 'false'; ?>;
    var fileTables = {};

    function initFileTable(dirId) {
        var sel = '#tbDirectories' + dirId;
        if (fileTables[dirId]) {
            try { $(sel).DataTable().destroy(); } catch(e) {}
        }
        fileTables[dirId] = $(sel).DataTable({
            ajax: { url: baseUrl + 'PilotFiles/GetFiles_req/' + dirId, dataSrc: 'aaData' },
            autoWidth: false,
            pageLength: 25,
            paging: true,
            searching: false,
            bLengthChange: false,
            bInfo: false,
            columns: [
                { data: 'filename', render: function(d, t, row) {
                    return d ? '<a target="_blank" href="' + baseUrl + 'assets/pilots/' + (row.url || '') + '">' + (d || '') + '</a>' : '';
                }},
                { data: 'notes' },
                { data: 'due' },
                { data: 'id', orderable: false, render: function(id) {
                    return pilotEditable ? '<a href="#" class="btn btn-sm btn-outline-danger" data-id="' + id + '" data-dir="' + dirId + '">Delete</a>' : '';
                }}
            ]
        });
    }

    function reloadFileTable(dirId) {
        if (fileTables[dirId] && fileTables[dirId].ajax) {
            fileTables[dirId].ajax.reload();
        } else {
            initFileTable(dirId);
        }
    }

    document.addEventListener('click', function(e){
        var a = e.target.closest('a[data-id][data-dir]');
        if (a && confirm('Delete this file?')) {
            fetch(baseUrl + 'PilotFiles/DeleteFile/' + a.getAttribute('data-id'))
                .then(function(r){return r.text();})
                .then(function(){
                    reloadFileTable(a.getAttribute('data-dir'));
                });
        }
    });

    [1,2,3,4].forEach(function(d){
        initFileTable(d);
    });

    if (typeof Dropzone !== 'undefined' && pilotEditable) {
        Dropzone.autoDiscover = false;
        var dzConfig = function(did, btnId, fnId, dueId, notesId){
            return {
                paramName: 'flFile', url: baseUrl + 'PilotFiles/UploadPilotFile', acceptedFiles: '.pdf',
                autoProcessQueue: false, maxFiles: 1,
                dictDefaultMessage: 'Drop PDF here or click to browse',
                addRemoveLinks: true,
                init: function(){
                    var dz = this;
                    document.getElementById(btnId).addEventListener('click', function(e){ e.preventDefault(); dz.processQueue(); });
                    this.on('sending', function(file, xhr, formData){
                        formData.append('did', did);
                        formData.append('fileName', document.getElementById(fnId) ? document.getElementById(fnId).value : '');
                        formData.append('dueDate', document.getElementById(dueId) ? document.getElementById(dueId).value : '');
                        formData.append('notes', document.getElementById(notesId) ? document.getElementById(notesId).value : '');
                        formData.append(csrfName, csrfHash);
                    });
                    this.on('queuecomplete', function(){ this.removeAllFiles(); reloadFileTable(did); });
                }
            };
        };
        new Dropzone('#dZUpload1', dzConfig(1,'btnsubmit1','fileName1','dueDate1','notes1'));
        new Dropzone('#dZUpload2', dzConfig(2,'btnsubmit2','fileName2','dueDate2','notes2'));
        new Dropzone('#dZUpload3', dzConfig(3,'btnsubmit3','fileName3','dueDate3','notes3'));
        new Dropzone('#dZUpload4', dzConfig(4,'btnsubmit4','fileName4','dueDate4','notes4'));
    }

    var ftType = '<?php echo addslashes($Pilot->flighttimelimittype ?? "1"); ?>';
    var medFreq = '<?php echo addslashes($mfreq ?? ""); ?>';
    if (medFreq && document.getElementById('medFrequecyType')) document.getElementById('medFrequecyType').value = medFreq;

    function loadLimitDetails(sel, oldType) {
        fetch(baseUrl + 'MyAccount/PilotLimitDetails_req?nlimit=' + sel + '&olimit=' + oldType + '&pilotid=' + pilotid)
            .then(function(r){return r.json();})
            .then(function(details){
                var tbody = document.querySelector('#tbFlightLimits tbody');
                tbody.innerHTML = '';
                (details || []).forEach(function(d){
                    var tr = document.createElement('tr');
                    tr.innerHTML = '<td>' + (d.limit_type_name || '') + '</td><td>' + (d.frequency_type || '') + '</td><td>' + (d.frequency || '') + '</td><td>' + (d.limits || '') + '</td>';
                    tbody.appendChild(tr);
                });
            });
    }

    document.querySelectorAll('input[name=rdFlightType]').forEach(function(r){
        r.addEventListener('change', function(){
            var v = document.querySelector('input[name=rdFlightType]:checked');
            if (!v) return;
            var sel = v.value;
            if (sel === '3') {
                document.getElementById('dvFlightLimit').style.display = 'none';
                document.getElementById('dvCustomLimit').style.display = 'block';
            } else {
                document.getElementById('dvFlightLimit').style.display = 'block';
                document.getElementById('dvCustomLimit').style.display = 'none';
                loadLimitDetails(sel, ftType);
            }
        });
    });
    if (ftType !== '3') {
        var rd = document.querySelector('input[name=rdFlightType][value="' + ftType + '"]');
        if (rd) { rd.checked = true; rd.dispatchEvent(new Event('change')); }
    }

    window.editUserAddLimit = function(){
        var ftype = document.getElementById('txAddFtype').value;
        var freq = document.getElementById('txAddFreq').value;
        var limit = document.getElementById('txAddLimit').value;
        if (!ftype || !freq || !limit) { alert('Fill Frequency type, Frequency, Limit'); return; }
        var tbody = document.querySelector('#tbCustomLimit tbody');
        var tr = document.createElement('tr');
        tr.innerHTML = '<td><select class="form-select form-select-sm" name="CustomLimits[][FrequencyType]"><option value="Years">Years</option><option value="Months">Months</option><option value="Quarters">Quarters</option><option value="Days">Days</option><option value="Hours">Hours</option></select></td><td><input type="number" class="form-control form-control-sm" name="CustomLimits[][Frequency]" value="' + freq + '"></td><td><input type="number" class="form-control form-control-sm" name="CustomLimits[][Limit]" value="' + limit + '"><input type="hidden" name="CustomLimits[][ID]" value="0"></td><td><button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest(\'tr\').remove()">×</button></td>';
        var sel = tr.querySelector('select'); if (sel) sel.value = ftype;
        tbody.appendChild(tr);
        document.getElementById('txAddFreq').value = ''; document.getElementById('txAddLimit').value = '';
    };

    window.editUserDeleteLimit = function(id){
        if (!confirm('Delete this limit?')) return;
        fetch(baseUrl + 'MyAccount/DeleteFlightLimit/' + id).then(function(){
            document.querySelector('tr[data-limit-id="' + id + '"]') && document.querySelector('tr[data-limit-id="' + id + '"]').remove();
        });
    };
})();
</script>
<?php endif; ?>
