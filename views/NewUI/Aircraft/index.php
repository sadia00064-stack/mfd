<?php
/**
 * Aircraft List — New UI (Tabler style)
 * Manage operator aircraft: add, adjust, archive, TT correction.
 */
$actype = isset($user['accounttype']) ? (int)$user['accounttype'] : 0;
$accountTypeStr = isset($_SESSION['AccountType']) ? $_SESSION['AccountType'] : '';
$canEdit = ($actype !== 4 && $actype !== 5); // 4=Pilot, 5=FAA View
$LegTypes = isset($LegTypes) ? $LegTypes : '';
$MOptions = isset($MOptions) ? $MOptions : '';
$baseUrl = base_url();
$csrfToken = $this->security->get_csrf_token_name();
$csrfHash = $this->security->get_csrf_hash();
$opsIconsPath = $baseUrl . 'assets/new_icons/';
$opsTooltips = [
    'VFR' => 'Aircraft and crew are authorized and equipped for VFR operations in accordance with applicable regulations. Operator is responsible for maintaining required approvals and equipment.',
    'IFR' => 'Aircraft and crew are authorized and equipped for IFR operations. This selection reflects operator-declared authorization; FAA approval is maintained outside the system.',
    'RVSM' => 'RVSM authorization exists for this aircraft/operator. Supporting FAA approvals, maintenance programs, and training requirements are managed outside this system.',
    'MNSP' => 'MNPS authorization exists. Operator is responsible for ensuring current compliance with applicable approvals and navigation requirements.',
    'ETOPS' => 'ETOPS authorization exists in accordance with the operator\'s FAA approvals. This system records declared authorization but does not grant ETOPS approval.',
];
?>
<!-- DataTables + dependencies (jQuery from Tabler) -->
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="<?php echo $baseUrl; ?>assets/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">
<style>.dropdown-toggle-no-caret::after { display: none; }</style>

<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Aircraft</div>
                <h2 class="page-title">Aircraft List</h2>
                <div class="text-muted">Manage aircraft registrations, total time, and operational authorization.</div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <?php if ($canEdit): ?>
                <button type="button" class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#dvAir" aria-expanded="false" aria-controls="dvAir">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    Add Aircraft
                </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">

        <!-- Add Aircraft form (collapsible) -->
        <div class="card mb-3 collapse" id="dvAir">
            <div class="card-header">
                <h3 class="card-title">New Aircraft</h3>
            </div>
            <div class="card-body">
                <form id="frmAircraft" action="" method="post">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">Aircraft Registration</label>
                            <input type="text" id="txRegNo" name="txRegNo" class="form-control" required />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Start Flight Log numbers at</label>
                            <input type="number" id="txFlightLogNo" name="txFlightLogNo" value="10001" class="form-control" />
                        </div>
                        <input type="hidden" id="txType" name="txType" value="0" />
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="txCategory" class="form-select" id="txCategory">
                                <option value="airplane">Airplane</option>
                                <option value="rotocraft">Rotorcraft</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Class</label>
                            <select name="txClass" class="form-select" id="txClass">
                                <option value="single-engine-land">Single-engine land</option>
                                <option value="multi-engine-land" selected>Multi-engine land</option>
                                <option value="single-engine-sea">Single-engine sea</option>
                                <option value="multi-engine-sea">Multi-engine sea</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Default Leg Type</label>
                            <?php echo $LegTypes; ?>
                        </div>
                    </div>

                    <div class="hr-text my-3">Load Manifest Information</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Max Take Off Weight</label>
                            <input type="number" id="txMaxtakeoff" name="txMaxtakeoff" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Max Landing Weight</label>
                            <input type="number" id="txMaxlanding" name="txMaxlanding" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Forward CG Limit</label>
                            <input type="number" id="txFwdCG" name="txFwdCG" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Aft CG Limit</label>
                            <input type="number" id="txAftCG" name="txAftCG" class="form-control" />
                        </div>
                    </div>

                    <div class="hr-text my-3">Operational Authorization</div>
                    <div class="mb-3">
                        <div class="form-selectgroup form-selectgroup-boxes d-flex flex-wrap">
                            <?php $tipVfr = 'Aircraft and crew are authorized and equipped for VFR operations in accordance with applicable regulations. Operator is responsible for maintaining required approvals and equipment.'; ?>
                            <label class="form-selectgroup-item" title="<?php echo htmlspecialchars($tipVfr); ?>">
                                <input type="checkbox" name="operations[]" value="VFR" class="form-selectgroup-input" id="vfr">
                                <span class="form-selectgroup-label">VFR</span>
                            </label>
                            <?php $tipIfr = 'Aircraft and crew are authorized and equipped for IFR operations. This selection reflects operator-declared authorization; FAA approval is maintained outside the system.'; ?>
                            <label class="form-selectgroup-item" title="<?php echo htmlspecialchars($tipIfr); ?>">
                                <input type="checkbox" name="operations[]" value="IFR" class="form-selectgroup-input" id="ifr">
                                <span class="form-selectgroup-label">IFR</span>
                            </label>
                            <?php $tipRvsm = 'RVSM authorization exists for this aircraft/operator. Supporting FAA approvals, maintenance programs, and training requirements are managed outside this system.'; ?>
                            <label class="form-selectgroup-item" title="<?php echo htmlspecialchars($tipRvsm); ?>">
                                <input type="checkbox" name="operations[]" value="RVSM" class="form-selectgroup-input" id="rvsm">
                                <span class="form-selectgroup-label">RVSM</span>
                            </label>
                            <?php $tipMnsp = 'MNPS authorization exists. Operator is responsible for ensuring current compliance with applicable approvals and navigation requirements.'; ?>
                            <label class="form-selectgroup-item" title="<?php echo htmlspecialchars($tipMnsp); ?>">
                                <input type="checkbox" name="operations[]" value="MNSP" class="form-selectgroup-input" id="mnsp">
                                <span class="form-selectgroup-label">MNSP</span>
                            </label>
                            <?php $tipEtops = 'ETOPS authorization exists in accordance with the operator\'s FAA approvals. This system records declared authorization but does not grant ETOPS approval.'; ?>
                            <label class="form-selectgroup-item" title="<?php echo htmlspecialchars($tipEtops); ?>">
                                <input type="checkbox" name="operations[]" value="ETOPS" class="form-selectgroup-input" id="etops">
                                <span class="form-selectgroup-label">ETOPS</span>
                            </label>
                        </div>
                    </div>
                    <div class="mb-3" id="customOperationsWrapper">
                        <label class="form-label">Additional Operational Authorization</label>
                        <div id="customOperationsContainer">
                            <div class="input-group mb-2">
                                <input type="text" name="custom_operations[]" class="form-control" placeholder="Enter additional declared authorization (e.g., CPDLC, RNP AR, NAT HLA)" autocomplete="off">
                                <button type="button" class="btn btn-outline-primary" onclick="addCustomOperation()">+</button>
                            </div>
                        </div>
                    </div>

                    <div class="hr-text my-3">Maintenance Tracking</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Track Maintenance Time</label>
                            <?php echo $MOptions; ?>
                        </div>
                        <div class="col-md-6 ttb" style="display:none;">
                            <label class="form-label">Track Time By</label>
                            <select id="timeSelect" class="form-select">
                                <option value="TT" data-label="Aircraft Total Time" data-placeholder="Enter aircraft total time in service (TTIS)">Total Time (TT)</option>
                                <option value="Hobbs" data-label="Hobbs Time" data-placeholder="Enter the current Hobbs time (e.g. 3,521.4)">Hobbs Meter</option>
                                <option value="Tach" data-label="Tach Time" data-placeholder="Enter the current Tach time">Tach Time</option>
                                <option value="Other" data-label="Other Time" data-placeholder="Enter custom/other time">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mt-1" id="dvOptions" style="display:none;">
                        <div class="col-md-6">
                            <label class="form-label" id="timeLabel">Aircraft Total Time</label>
                            <input type="text" id="txATime" name="txATime" class="form-control" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cycles</label>
                            <input type="number" id="txCycles" name="txCycles" class="form-control" />
                        </div>
                    </div>
                    <div class="row g-3 mt-1" id="dvHobbs" style="display:none;">
                        <div class="col-md-6">
                            <label class="form-label">Start Maint</label>
                            <input type="text" class="form-control" id="txStartMaint" name="txStartMaint" />
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="button" class="btn btn-primary" id="btnSaveAircraft">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Aircraft List -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Aircraft List</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tbAircraftList" class="table table-vcenter card-table table-striped" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Registration</th>
                                <th>Operational Authorization</th>
                                <th>Total Time</th>
                                <th>Total Cycles</th>
                                <?php if ($canEdit): ?>
                                <th class="w-1">Actions</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Hidden triggers for programmatic modal open (avoids bootstrap global / double-load conflict) -->
<button type="button" data-bs-toggle="modal" data-bs-target="#mdAdjust" id="triggerMdAdjust" class="d-none"></button>
<button type="button" data-bs-toggle="modal" data-bs-target="#mdEdit" id="triggerMdEdit" class="d-none"></button>
<button type="button" data-bs-toggle="modal" data-bs-target="#mdTTCorrection" id="triggerTTCorrection" class="d-none"></button>
<button type="button" data-bs-toggle="modal" data-bs-target="#mdTTFullHistory" id="triggerTTHistory" class="d-none"></button>

<!-- Modal: Adjust Aircraft (content loaded via AJAX — full modal-dialog injected) -->
<div class="modal modal-blur fade" id="mdAdjust" tabindex="-1" aria-hidden="true" role="dialog"></div>

<!-- Modal: Edit Aircraft (content loaded via AJAX — full modal-dialog injected) -->
<div class="modal modal-blur fade" id="mdEdit" tabindex="-1" aria-hidden="true" role="dialog"></div>

<!-- Modal: TT Full History -->
<div class="modal modal-blur fade" id="mdTTFullHistory" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3v18" /><path d="M9 4h6" /><path d="M7 20h10" /></svg>
                    Total Time Correction History: <span id="historyAircraftTail"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="fullHistoryList" class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Old</th>
                                <th>New</th>
                                <th>Change</th>
                                <th>Reason</th>
                                <th>Notes</th>
                                <th>Modified By</th>
                            </tr>
                        </thead>
                        <tbody id="fullHistoryBody"></tbody>
                    </table>
                </div>
                <div id="noHistoryMessage" class="text-center text-muted py-4" style="display:none;">
                    <p>No correction history found for this aircraft.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: TT Correction -->
<div class="modal modal-blur fade" id="mdTTCorrection" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Correct Aircraft Total Time</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="frmTTCorrection">
                <div class="modal-body">
                    <input type="hidden" id="ttAircraftId" name="ttAircraftId" />
                    <div class="mb-3">
                        <label class="form-label">Aircraft</label>
                        <input type="text" class="form-control" id="ttAircraftTail" readonly style="background-color: var(--tblr-bg-surface-secondary); font-weight: 600;" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Current Total Time</label>
                        <input type="text" class="form-control" id="ttCurrentTT" name="ttCurrentTT" readonly style="background-color: var(--tblr-bg-surface-secondary); font-weight: 600;" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">New Total Time</label>
                        <input type="number" class="form-control" id="ttNewTT" name="ttNewTT" step="0.1" min="0" required placeholder="e.g., 1442.7" />
                        <div class="form-hint">Hours</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Date of Correction</label>
                        <input type="date" class="form-control" id="ttCorrectionDate" name="ttCorrectionDate" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Reason</label>
                        <textarea class="form-control" id="ttReason" name="ttReason" rows="3" required placeholder="e.g., Data entry error, Migration from paper logbook..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Additional Notes</label>
                        <textarea class="form-control" id="ttNotes" name="ttNotes" rows="2" placeholder="Optional..."></textarea>
                    </div>
                    <div class="alert alert-warning">This will update Total Time and affect maintenance forecasting. Historical flight logs will <strong>NOT</strong> be changed.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="btnSaveTTCorrection">Save Correction</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="<?php echo $baseUrl; ?>assets/sweetalert2/dist/sweetalert2.min.js"></script>
<script>
(function () {
    var Swal = window.Swal || {
        fire: function(a1, a2, a3) {
            var o = typeof a1 === 'object' ? a1 : { title: a1, text: a2, icon: a3 };
            if (o.showCancelButton) {
                var ok = confirm((o.title || '') + (o.text ? '\n\n' + o.text : ''));
                return Promise.resolve({ isConfirmed: ok });
            }
            alert((o.title || '') + (o.text ? '\n' + o.text : ''));
            return Promise.resolve({ isConfirmed: true });
        }
    };
    var actype = <?php echo (int)$actype; ?>;
    var accountTypeStr = '<?php echo addslashes($accountTypeStr); ?>';
    var baseUrl = '<?php echo addslashes($baseUrl); ?>';
    var opsIconsPath = '<?php echo addslashes($opsIconsPath); ?>';
    var opsTooltips = <?php echo json_encode($opsTooltips); ?>;
    var canEdit = actype !== 4 && actype !== 5;
    var ac_table = null;

    // MOption change: show/hide time inputs
    var drpMOption = document.getElementById('drpMOption');
    var dvOptions = document.getElementById('dvOptions');
    var dvHobbs = document.getElementById('dvHobbs');
    var ttb = document.querySelector('.ttb');
    if (drpMOption) {
        drpMOption.addEventListener('change', function () {
            var v = this.value;
            if (dvOptions) dvOptions.style.display = v === 'Do not track' ? 'none' : '';
            if (dvHobbs) dvHobbs.style.display = v === 'HOBBS meter' || v === 'track by meter' ? '' : 'none';
            if (ttb) ttb.style.display = dvHobbs && dvHobbs.style.display ? '' : 'none';
        });
    }

    // timeSelect: update label/placeholder
    var timeSelect = document.getElementById('timeSelect');
    var timeLabel = document.getElementById('timeLabel');
    var txATime = document.getElementById('txATime');
    if (timeSelect) {
        timeSelect.addEventListener('change', function () {
            var o = this.options[this.selectedIndex];
            if (timeLabel) timeLabel.textContent = (o.dataset.label || '') + ' *';
            if (txATime) txATime.placeholder = o.dataset.placeholder || '';
        });
    }

    function loadAircrafts() {
        if (ac_table) {
            try { ac_table.destroy(); } catch (e) {}
        }
        ac_table = $('#tbAircraftList').DataTable({
            ajax: { url: baseUrl + 'Aircraft/GetAircraftList_req', dataSrc: 'aaData' },
            columns: [
                { data: 'aircrafttailnumber' },
                {
                    data: 'operations',
                    render: function (data) {
                        if (!data) return '';
                        var ops = String(data).split(',');
                        var icons = { VFR: 'VFR.png', IFR: 'IFR.png', RVSM: 'RVSM.png', MNSP: 'MNSP.png', ETOPS: 'ETOPS.png' };
                        var out = '';
                        ops.forEach(function (op) {
                            op = op.trim();
                            if (icons[op]) {
                                var tip = (opsTooltips && opsTooltips[op]) ? opsTooltips[op] : op;
                                out += '<img src="' + opsIconsPath + icons[op] + '" alt="' + escapeHtml(op) + '" title="' + escapeHtml(tip) + '" data-bs-toggle="tooltip" data-bs-placement="top" style="width:28px;height:28px;margin-right:4px;cursor:help;">';
                            } else if (op) {
                                out += '<span class="badge badge-outline-primary">' + escapeHtml(op) + '</span> ';
                            }
                        });
                        return out;
                    }
                },
                {
                    data: 'startmaintenence',
                    render: function (data) {
                        var tt = data > 0 ? parseFloat(data).toFixed(1) : '0.0';
                        return '<span class="text-end d-inline-block" style="min-width:6ch;">' + tt + '</span>';
                    }
                },
                {
                    data: null,
                    render: function (d, t, full) {
                        var c = parseFloat(full.totalCycles || 0) + parseFloat(full.initialcycles || 0);
                        return c.toFixed(0);
                    }
                },
                <?php if ($canEdit): ?>
                {
                    data: null,
                    orderable: false,
                    render: function (d, type, full) {
                        var id = full.id;
                        var tail = (full.aircrafttailnumber || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                        var tt = parseFloat(full.startmaintenence || 0);
                        var showTT = (full.trackmaintenancetime === 'HOBBS meter' || full.trackmaintenancetime === 'track by meter');
                        var menu = '<li><a class="dropdown-item" href="#" onclick="window.Adjust(' + id + '); return false;">Adjust Aircraft Details</a></li>';
                        if (showTT) {
                            menu += '<li><a class="dropdown-item" href="#" onclick="window.openTTCorrectionModal(' + id + ',\'' + tail + '\',' + tt + '); return false;">Correct Total Time</a></li>';
                            menu += '<li><a class="dropdown-item" href="#" onclick="window.showFullTTHistory(' + id + ',\'' + tail + '\'); return false;">TT Correction History</a></li>';
                        }
                        menu += '<li><hr class="dropdown-divider"></li>';
                        menu += '<li><a class="dropdown-item text-danger" href="#" onclick="window.Archive(' + id + '); return false;">Archive</a></li>';
                        return '<div class="dropdown"><button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Actions</button><ul class="dropdown-menu dropdown-menu-end">' + menu + '</ul></div>';
                    }
                }
                <?php endif; ?>
            ],
            pageLength: 25,
            responsive: true,
            searching: false,
            lengthChange: false,
            info: true,
            order: [[0, 'asc']],
            drawCallback: function () {
                var ttList = [].slice.call(document.querySelectorAll('#tbAircraftList [data-bs-toggle="tooltip"]'));
                ttList.forEach(function (el) {
                    if (window.bootstrap && window.bootstrap.Tooltip) {
                        try { (window.bootstrap.Tooltip.getInstance(el) || new window.bootstrap.Tooltip(el)); } catch (e) {}
                    }
                });
            }
        });
    }

    function escapeHtml(t) {
        if (!t) return '';
        var m = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(t).replace(/[&<>"']/g, function (c) { return m[c] || c; });
    }

    window.Adjust = function (id) {
        $('#mdAdjust').html('<div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-body text-center py-5"><span class="spinner-border spinner-border-lg"></span></div></div></div>');
        document.getElementById('triggerMdAdjust').click();
        $.get(baseUrl + 'Aircraft/GetAdjust/' + id, function (html) {
            $('#mdAdjust').html(html);
            $('#mdAdjust [data-dismiss="modal"]').attr('data-bs-dismiss', 'modal').removeAttr('data-dismiss');
        }).fail(function () {
            $('#mdAdjust').html('<div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-body alert alert-danger">Error loading Adjust form.</div></div></div>');
        });
    };

    window.Edit = function (id) {
        $('#mdEdit').html('<div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content"><div class="modal-body text-center py-5"><span class="spinner-border spinner-border-lg"></span></div></div></div>');
        document.getElementById('triggerMdEdit').click();
        $.get(baseUrl + 'Aircraft/GetEdit/' + id, function (html) {
            $('#mdEdit').html(html);
            $('#mdEdit [data-dismiss="modal"]').attr('data-bs-dismiss', 'modal').removeAttr('data-dismiss');
        }).fail(function () {
            $('#mdEdit').html('<div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content"><div class="modal-body alert alert-danger">Error loading Edit form.</div></div></div>');
        });
    };

    window.Archive = function (id) {
        if (accountTypeStr === '5') {
            Swal.fire('Info', 'Only View Operation is Allowed For FAA User.', 'info');
            return;
        }
        Swal.fire({ title: 'Archive Aircraft?', text: 'Are you sure you want to archive this aircraft?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Yes, archive' }).then(function (r) {
            if (r.isConfirmed) {
                $.get(baseUrl + 'Aircraft/ArchiveAircraft/' + id).done(function (resp) {
                    if (resp === 'Success') {
                        Swal.fire('Success', 'Aircraft archived successfully', 'success');
                        loadAircrafts();
                    } else {
                        Swal.fire('Error', resp || 'Error', 'error');
                    }
                }).fail(function () {
                    Swal.fire('Error', 'Request failed', 'error');
                });
            }
        });
    };

    window.openTTCorrectionModal = function (aircraftId, tailNumber, currentTT) {
        document.getElementById('ttAircraftId').value = aircraftId;
        document.getElementById('ttAircraftTail').value = tailNumber;
        document.getElementById('ttCurrentTT').value = parseFloat(currentTT).toFixed(1);
        document.getElementById('ttNewTT').value = '';
        document.getElementById('ttCorrectionDate').value = '';
        document.getElementById('ttReason').value = '';
        document.getElementById('ttNotes').value = '';
        document.getElementById('triggerTTCorrection').click();
    };

    window.showFullTTHistory = function (aircraftId, tailNumber) {
        document.getElementById('historyAircraftTail').textContent = tailNumber || '';
        document.getElementById('fullHistoryList').style.display = '';
        document.getElementById('noHistoryMessage').style.display = 'none';
        document.getElementById('fullHistoryBody').innerHTML = '<tr><td colspan="7" class="text-center">Loading...</td></tr>';
        document.getElementById('triggerTTHistory').click();
        $.get(baseUrl + 'Aircraft/GetTTCorrections', { aircraft_id: aircraftId }).done(function (r) {
            var tbody = document.getElementById('fullHistoryBody');
            tbody.innerHTML = '';
            if (r.success && r.data && r.data.length) {
                r.data.forEach(function (item) {
                    var ch = parseFloat(item.new_tt) - parseFloat(item.old_tt);
                    var cls = ch >= 0 ? 'text-success' : 'text-danger';
                    var sgn = ch >= 0 ? '+' : '';
                    var row = '<tr><td>' + formatDate(item.correction_date) + '</td><td>' + parseFloat(item.old_tt).toFixed(1) + '</td><td>' + parseFloat(item.new_tt).toFixed(1) + '</td><td class="' + cls + '"><strong>' + sgn + ch.toFixed(1) + '</strong></td><td>' + escapeHtml(item.reason) + '</td><td>' + (item.notes ? escapeHtml(item.notes) : '—') + '</td><td>' + escapeHtml(item.created_by_username) + '</td></tr>';
                    tbody.insertAdjacentHTML('beforeend', row);
                });
            } else {
                document.getElementById('fullHistoryList').style.display = 'none';
                document.getElementById('noHistoryMessage').style.display = '';
            }
        }).fail(function () {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-danger">Error loading history</td></tr>';
        });
    };

    function formatDate(s) {
        if (!s) return '—';
        var d = new Date(s);
        return ('0' + (d.getMonth() + 1)).slice(-2) + '/' + ('0' + d.getDate()).slice(-2) + '/' + d.getFullYear();
    }

    document.getElementById('frmTTCorrection').addEventListener('submit', function (e) {
        e.preventDefault();
        var newTT = parseFloat(document.getElementById('ttNewTT').value);
        var currentTT = parseFloat(document.getElementById('ttCurrentTT').value);
        var reason = document.getElementById('ttReason').value.trim();
        var date = document.getElementById('ttCorrectionDate').value;
        if (!newTT || newTT < 0) { Swal.fire('Error', 'Please enter a valid Total Time', 'error'); return; }
        if (!date) { Swal.fire('Error', 'Please select a correction date', 'error'); return; }
        if (!reason) { Swal.fire('Error', 'Please provide a reason', 'error'); return; }
        if (!confirm('Correct Total Time from ' + currentTT.toFixed(1) + ' to ' + newTT.toFixed(1) + ' hours?')) return;
        $.post(baseUrl + 'Aircraft/SaveTTCorrection', {
            aircraft_id: document.getElementById('ttAircraftId').value,
            old_tt: currentTT,
            new_tt: newTT,
            correction_date: date,
            reason: reason,
            notes: document.getElementById('ttNotes').value
        }).done(function (resp) {
            try {
                var r = typeof resp === 'string' ? JSON.parse(resp) : resp;
                if (r.success) {
                    var closeBtn = document.querySelector('#mdTTCorrection [data-bs-dismiss="modal"]');
                    if (closeBtn) closeBtn.click();
                    Swal.fire('Success', r.message || 'Total Time corrected', 'success');
                    loadAircrafts();
                } else {
                    Swal.fire('Error', r.message || 'Failed', 'error');
                }
            } catch (x) {
                Swal.fire('Error', resp, 'error');
            }
        }).fail(function () {
            Swal.fire('Error', 'Request failed', 'error');
        });
    });

    window.addCustomOperation = function () {
        var div = document.createElement('div');
        div.className = 'input-group mb-2';
        div.innerHTML = '<input type="text" name="custom_operations[]" class="form-control" placeholder="Enter additional declared authorization (e.g., CPDLC, RNP AR, NAT HLA)" autocomplete="off"><button type="button" class="btn btn-outline-danger" onclick="this.closest(\'.input-group\').remove()">−</button>';
        document.getElementById('customOperationsContainer').appendChild(div);
    };

    document.getElementById('btnSaveAircraft').addEventListener('click', function () {
        if (accountTypeStr === '5') { Swal.fire('Info', 'Only View Operation is Allowed For FAA User.', 'info'); return; }
        if (!document.getElementById('txRegNo').value.trim()) { Swal.fire('Error', 'Please enter Aircraft Registration', 'error'); return; }
        if (document.getElementById('drpLegType') && document.getElementById('drpLegType').value === '-1') { Swal.fire('Error', 'Please select a default leg type', 'error'); return; }
        var mOpt = document.getElementById('drpMOption') ? document.getElementById('drpMOption').value : '';
        if (mOpt !== 'Do not track') {
            var isHobbs = (mOpt === 'HOBBS meter' || mOpt === 'track by meter');
            if (isHobbs) {
                if (!document.getElementById('txStartMaint').value.trim()) { Swal.fire('Error', 'Please enter Start Maint (Hobbs)', 'error'); return; }
            } else {
                if (!document.getElementById('txATime').value || !document.getElementById('txCycles').value) { Swal.fire('Error', 'Please enter Aircraft Time and Cycles', 'error'); return; }
            }
        }
        var ops = [];
        document.querySelectorAll('input[name="operations[]"]:checked').forEach(function (c) { ops.push(c.value); });
        document.querySelectorAll('input[name="custom_operations[]"]').forEach(function (i) { if (i.value.trim()) ops.push(i.value.trim()); });
        var fd = new FormData(document.getElementById('frmAircraft'));
        fd.append('operations', JSON.stringify(ops));
        fd.append('<?php echo $csrfToken; ?>', '<?php echo $csrfHash; ?>');
        if (mOpt === 'HOBBS meter' || mOpt === 'track by meter') {
            var sm = document.getElementById('txStartMaint').value;
            fd.set('txATime', sm);
        }
        var btn = this;
        btn.disabled = true;
        $.ajax({ url: baseUrl + 'Aircraft/SaveAddAircraft', type: 'POST', data: fd, processData: false, contentType: false })
            .done(function (r) {
                if (r === 'Success') {
                    Swal.fire('Success', 'Aircraft saved successfully', 'success');
                    loadAircrafts();
                    document.getElementById('frmAircraft').reset();
                    document.getElementById('txFlightLogNo').value = '10001';
                } else {
                    Swal.fire('Error', r || 'Error', 'error');
                }
            })
            .fail(function () { Swal.fire('Error', 'Request failed', 'error'); })
            .always(function () { btn.disabled = false; });
    });

    loadAircrafts();
})();
</script>
