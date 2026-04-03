<?php
$actype     = isset($_SESSION['AccountObject']['accounttype']) ? (int)$_SESSION['AccountObject']['accounttype'] : 0;
$canEdit    = ($actype !== 5);
$baseUrl    = base_url();

function formatTime($data) {
    $data = str_replace(',', '', $data);
    $int  = floor($data);
    $dec  = $data - $int;
    $min  = round($dec * 60);
    return str_pad($int, 2, '0', STR_PAD_LEFT) . ':' . str_pad($min, 2, '0', STR_PAD_LEFT);
}
?>

<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<!-- ── Page header ──────────────────────────────────────────────────────── -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-muted">
                        <?php echo render_breadcrumbs($breadcrumbs); ?>
                    </ol>
                </nav>
                <h2 class="page-title">Flight Duty &amp; Time Limits</h2>
                <div class="text-muted mt-1">
                    Monitor pilot flight time limits, accumulated hours, and remaining time per regulatory requirements.
                </div>
            </div>
            <?php if ($canEdit): ?>
            <div class="col-auto ms-auto d-print-none">
                <button type="button" class="btn btn-primary" id="btnToggleAddLimit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                    </svg>
                    Add Flight Time Limit
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ── Page body ─────────────────────────────────────────────────────────── -->
<div class="page-body">
    <div class="container-xl">

        <!-- ── Add Limit collapsible panel ───────────────────────────────── -->
        <?php if ($canEdit): ?>
        <div id="dvAddLimit" style="display:none;" class="mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" class="me-1 icon text-primary">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                        </svg>
                        Add Pilot Flight Time Limit
                    </h3>
                </div>
                <div class="card-body">
                    <form id="frmAddLimit">

                        <!-- Pilot -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-5">
                                <label class="form-label required">Pilot</label>
                                <?php echo $Pilots; ?>
                            </div>
                        </div>

                        <!-- Limit type -->
                        <div class="mb-4">
                            <label class="form-label required">Limit Type</label>
                            <div class="d-flex flex-column gap-2">
                                <label class="form-check">
                                    <input class="form-check-input" type="radio" name="rdFlightType" value="1">
                                    <span class="form-check-label">
                                        <strong>PART 135 Scheduled</strong>
                                        <span class="text-muted ms-2 fw-normal">Use standard Part 135 Scheduled limits</span>
                                    </span>
                                </label>
                                <label class="form-check">
                                    <input class="form-check-input" type="radio" name="rdFlightType" value="2">
                                    <span class="form-check-label">
                                        <strong>PART 135 Non-Scheduled</strong>
                                        <span class="text-muted ms-2 fw-normal">Use standard Part 135 Non-Scheduled limits</span>
                                    </span>
                                </label>
                                <label class="form-check">
                                    <input class="form-check-input" type="radio" name="rdFlightType" value="3">
                                    <span class="form-check-label">
                                        <strong>User Defined</strong>
                                        <span class="text-muted ms-2 fw-normal">Enter custom hour limits below</span>
                                    </span>
                                </label>
                            </div>
                        </div>

                        <!-- Part 135 preview table -->
                        <div id="dvFlightLimit" style="display:none;" class="mb-4">
                            <div class="table-responsive">
                                <table id="tbFlightLimits" class="table table-vcenter card-table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Limit Type</th>
                                            <th>Frequency Type</th>
                                            <th>Frequency</th>
                                            <th>Limit (hrs)</th>
                                            <th class="w-1"></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- User-defined fields -->
                        <div id="dvCustomLimit" style="display:none;">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label required">Flight Hour Limit</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="txLimit" name="txLimit"
                                               placeholder="e.g. 100" min="0">
                                        <span class="input-group-text">hrs</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Within a Period Of</label>
                                    <input type="number" class="form-control" id="txFrequency" name="txFrequency"
                                           placeholder="e.g. 1, 3, 12" min="1">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Period Type</label>
                                    <select class="form-select" id="drpLType" name="drpLType">
                                        <option value="Years">Years</option>
                                        <option value="Months">Months</option>
                                        <option value="Quarters">Quarters</option>
                                        <option value="Days">Days</option>
                                        <option value="Hours">Hours</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Custom limits edit table -->
                            <div id="dvCustomLimitTable" style="display:none;" class="table-responsive mt-3">
                                <table id="tbCustomLimit" class="table table-vcenter table-striped">
                                    <thead>
                                        <tr>
                                            <th>Frequency Type</th>
                                            <th>Frequency</th>
                                            <th>Limit (hrs)</th>
                                            <th class="w-1"></th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Hidden row template for custom limits -->
                        <table id="tbHiddenLimit" style="display:none;">
                            <tbody>
                                <tr class="row">
                                    <input type="hidden" class="hdID" value="-id"/>
                                    <td class="col-md-4">
                                        <select class="form-select txCFtype" name="txCFtype" data-dt="-id">
                                            <option value="Years">Years</option>
                                            <option value="Months">Months</option>
                                            <option value="Quarters">Quarters</option>
                                            <option value="Days">Days</option>
                                            <option value="Hours">Hours</option>
                                        </select>
                                    </td>
                                    <td class="col-md-4">
                                        <input type="number" class="form-control txCFreq" value="-11">
                                    </td>
                                    <td class="col-md-3">
                                        <input type="number" class="form-control txCLimit" value="-100">
                                    </td>
                                    <td class="col-md-1">
                                        <button class="btn btn-outline-danger btn-sm" type="button"
                                                style="margin-top:4px;"
                                                onclick="deleteLimit(-id)">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12"/>
                                                <path d="M9 7v-3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </form>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-link link-secondary" id="btnCancelAddLimit">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="AddLimit()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M6 4h10l4 4v10a2 2 0 0 1-2 2h-12a2 2 0 0 1-2-2v-12a2 2 0 0 1 2-2"/>
                            <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 0 0-4 0"/>
                            <path d="M14 4l0 4l-6 0l0-4"/>
                        </svg>
                        Save Limit
                    </button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- ── ADMIN VIEW: Pilot FTC limit cards ─────────────────────────── -->
        <?php if ($actype == 1): ?>

        <div id="dvPilotFTCLimit">
            <?php foreach ($pilotsArr as $object):
                $pilotName = $object[0][0]['PilotName'] ?? 'Unknown Pilot';
                $records   = $object[0];
            ?>
            <div class="card mb-3">
<style>
.card-header .card-title {
    margin-right: 10px;
}
</style>

<div class="card-header">
    <h3 class="card-title">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round" class="icon text-primary">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0-8 0"/>
            <path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
        </svg>
        <?php echo htmlspecialchars($pilotName); ?>
    </h3>
    <div class="card-subtitle text-muted">Pilot Flight Time Limits</div>
</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-striped tbPilotFTCLimit"
                               id="tbPilotFTCLimit_<?php echo htmlspecialchars(preg_replace('/\W/', '_', $pilotName)); ?>">
                            <thead>
                                <tr>
                                    <th>Limit</th>
                                    <th>Accumulated</th>
                                    <th>Remaining</th>
                                    <?php if ($canEdit): ?>
                                    <th class="w-1">Actions</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($records as $value):
                                    $remaining  = (float)str_replace(',', '', $value['HoursLeft'] ?? 0);
                                    $badgeCls   = $remaining <= 0
                                        ? 'bg-danger-lt text-danger'
                                        : ($remaining < 5 ? 'bg-warning-lt text-warning' : 'bg-success-lt text-success');
                                    $limitLabel = trim(($value['label'] !== '' ? $value['label'] : '') . $value['LimitType']);
                                ?>
                                <tr>
                                    <td class="fw-medium"><?php echo htmlspecialchars($limitLabel); ?></td>
                                    <td>
                                        <span class="badge bg-blue-lt text-blue">
                                            <?php echo formatTime($value['HoursFlown']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $badgeCls; ?>">
                                            <?php echo formatTime($value['HoursLeft']); ?>
                                        </span>
                                    </td>
                                    <?php if ($canEdit): ?>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                Actions
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="#"
                                                       onclick="Edit(<?php echo (int)$value['id']; ?>); return false;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                             stroke-width="2" class="me-1 icon">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M4 20h4l10.5-10.5a2.828 2.828 0 1 0-4-4l-10.5 10.5v4"/>
                                                            <path d="M13.5 6.5l4 4"/>
                                                        </svg>
                                                        Edit
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#"
                                                       onclick="Delete(<?php echo (int)$value['id']; ?>); return false;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                             stroke-width="2" class="me-1 icon">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12"/>
                                                            <path d="M9 7v-3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/>
                                                        </svg>
                                                        Delete
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                    <?php endif; ?>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pilot Hours (regulatory) card — admin -->
        <div id="dvPilotHour" style="display:none;" class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="me-1 icon text-primary">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0-18 0"/>
                        <path d="M12 7v5l3 3"/>
                    </svg>
                    Pilot Hours — Regulatory Limits
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="tbPilotHours" class="table table-vcenter card-table table-striped" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Pilot Name</th>
                                <th>Prev. 3 Months</th>
                                <th>Prev. 6 Months</th>
                                <th>Previous Year</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php else: ?>
        <!-- ── PILOT / DISPATCHER VIEW ───────────────────────────────────── -->

        <!-- My Activity -->
        <div id="dvActivity" style="display:none;" class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="me-1 icon text-primary">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M3 12h4l3 8l4-16l3 8h4"/>
                    </svg>
                    My Activity
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="tbActivity" class="table table-vcenter card-table table-striped" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Pilot Name</th>
                                <th>8 hrs (HH:MM)</th>
                                <th>3 Months (HH:MM)</th>
                                <th>6 Months (HH:MM)</th>
                                <th>Year (HH:MM)</th>
                                <th>Year Alt</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Flight Time Remaining -->
        <div id="dvFlightTimeRemaining" style="display:none;" class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="me-1 icon text-success">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0-18 0"/>
                        <path d="M12 7v5l3 3"/>
                    </svg>
                    Flight Time Remaining
                </h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="tbFlightTimeRem" class="table table-vcenter card-table table-striped" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Pilot</th>
                                <th>Limit</th>
                                <th>Hours Flown</th>
                                <th>Remaining</th>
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

        <?php endif; ?>

    </div><!-- /.container-xl -->
</div><!-- /.page-body -->

<!-- Modal: Edit Limit (AJAX-loaded content) -->
<div class="modal modal-blur fade" id="mdEdit" tabindex="-1" aria-hidden="true" role="dialog"></div>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
/* ── flightduty.php page script ─────────────────────────────────────────── */

var _fd = (function () {

    var baseUrl          = '<?php echo addslashes($baseUrl); ?>';
    var actype           = <?php echo (int)$actype; ?>;
    var canEdit          = actype !== 5;
    /* addslashes prevents single-quote in value from breaking JS string */
    var currentLimitType = '<?php echo addslashes($Pilot->flighttimelimittype ?? ''); ?>';
    var cl_table         = null;
    var ac_table         = null;

    /* ── Helpers ─────────────────────────────────────────────────────────── */
    function leftpad(str, pad, len) { return String(str).padStart(len, pad); }

    function fmtHours(data) {
        data = String(data).replace(',', '');
        var int_ = Math.floor(parseFloat(data) || 0);
        var dec  = (parseFloat(data) || 0) - int_;
        var min  = Math.round(dec * 60);
        return leftpad(int_, '0', 2) + ':' + leftpad(min, '0', 2);
    }

    function svgEdit() {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"'
             + ' fill="none" stroke="currentColor" stroke-width="2" class="me-1 icon">'
             + '<path stroke="none" d="M0 0h24v24H0z" fill="none"/>'
             + '<path d="M4 20h4l10.5-10.5a2.828 2.828 0 1 0-4-4l-10.5 10.5v4"/>'
             + '<path d="M13.5 6.5l4 4"/></svg>';
    }
    function svgDelete() {
        return '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"'
             + ' fill="none" stroke="currentColor" stroke-width="2" class="me-1 icon">'
             + '<path stroke="none" d="M0 0h24v24H0z" fill="none"/>'
             + '<path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>'
             + '<path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12"/>'
             + '<path d="M9 7v-3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>';
    }

    function actionsDropdown(id) {
        if (!canEdit) return '';
        return '<div class="dropdown">'
             +   '<button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"'
             +           ' data-bs-toggle="dropdown" aria-expanded="false">Actions</button>'
             +   '<ul class="dropdown-menu dropdown-menu-end">'
             +     '<li><a class="dropdown-item" href="#" onclick="Edit(' + id + '); return false;">'
             +       svgEdit() + 'Edit</a></li>'
             +     '<li><hr class="dropdown-divider"></li>'
             +     '<li><a class="dropdown-item text-danger" href="#" onclick="Delete(' + id + '); return false;">'
             +       svgDelete() + 'Delete</a></li>'
             +   '</ul>'
             + '</div>';
    }

    /* ── document.ready ──────────────────────────────────────────────────── */
    $(document).ready(function () {

        /* Add Limit toggle */
        $('#btnToggleAddLimit').on('click', function () { $('#dvAddLimit').slideToggle(300); });
        $('#btnCancelAddLimit').on('click', function () { $('#dvAddLimit').slideUp(300); });

        /* Radio: show/hide Part 135 table or custom fields */
        $('input[name=rdFlightType]').on('change', function () {
            var sel = parseInt($(this).val(), 10);
            if (sel > 2) {
                $('#dvFlightLimit').hide();
                LoadCustomLimit(3, currentLimitType);
                $('#dvCustomLimit').show();
            } else {
                $('#dvCustomLimit').hide();
                loadLimitTypeDetails(sel, currentLimitType);
                $('#dvFlightLimit').show();
            }
        });

        /* Admin: init all static pilot FTC DataTables */
        if (actype === 1) {
            $('.tbPilotFTCLimit').DataTable({
                bRetrieve:    true,
                searching:    false,
                bLengthChange:false,
                bInfo:        false,
                pagingType:   'simple',
                pageLength:   25
            });
        } else {
            loadActivityTable();
            loadCustomLimitTable();
        }

        /*
         * FIX: Reload tables when Edit Limit modal closes.
         * window.Edit / window.Delete call modal('show') — on close we
         * reload all tables so changes are reflected immediately.
         */
        /*
         * FIX: blur any focused element inside the modal BEFORE Bootstrap
         * sets aria-hidden="true" — prevents the aria-hidden focus warning.
         */
        $('#mdEdit').on('hide.bs.modal', function () {
            var focused = $(this).find(':focus');
            if (focused.length) focused.blur();
        });

        /* Refresh page when Edit Limit modal closes */
        $('#mdEdit').on('hidden.bs.modal', function () {
            location.reload();
        });

    });

    /* ── Part 135 limits preview ─────────────────────────────────────────── */
    function loadLimitTypeDetails(nlimit, olimit) {
        var pilotid = $('#drpPilot').val();
        $('#loaderwrapper').show();
        $.ajax({
            type: 'GET',
            url:  baseUrl + 'MyAccount/PilotLimitDetails_req',
            data: { nlimit: nlimit, olimit: olimit, pilotid: pilotid },
            success: function (response) {
                $('#loaderwrapper').hide();
                try {
                    var details = JSON.parse(response);
                    $('#tbFlightLimits tbody').empty();
                    $.each(details, function (k, det) {
                        var delBtn = (det.limit_type_id == '3' && canEdit)
                            ? '<button class="btn btn-sm btn-outline-danger" onclick="deleteLimit(' + det.id + ')">'
                              + svgDelete() + '</button>'
                            : '';
                        $('#tbFlightLimits tbody').append(
                            '<tr>'
                            + '<td class="fw-medium">' + (det.label || '') + '</td>'
                            + '<td>' + det.frequency_type + '</td>'
                            + '<td>' + det.frequency + '</td>'
                            + '<td>' + det.limits + ' hrs</td>'
                            + '<td>' + delBtn + '</td>'
                            + '</tr>'
                        );
                    });
                } catch (e) {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to load limit details.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
                }
            },
            error: function () {
                $('#loaderwrapper').hide();
                Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to load limit details.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        });
    }

    /* ── Custom limits editable rows ─────────────────────────────────────── */
    function LoadCustomLimit(nlimit, olimit) {
        var pilotid = $('#drpPilot').val();
        var trhtml  = $('#tbHiddenLimit tbody tr:first').html();
        if (nlimit !== olimit) {
            $('#tbCustomLimit tbody').empty();
            var nhtml = trhtml.replace(/-type/g,'').replace(/-11/g,'').replace(/-100/g,'').replace(/-id/g,'');
            $('#tbCustomLimit tbody').append("<tr class='row'>" + nhtml + '</tr>');
        }
        $.ajax({
            type: 'GET',
            url:  baseUrl + 'MyAccount/PilotLimitDetails_req',
            data: { nlimit: nlimit, olimit: olimit, pilotid: pilotid },
            success: function (response) {
                try {
                    var details = JSON.parse(response);
                    if (!$.isEmptyObject(details)) { $('#tbCustomLimit tbody').empty(); }
                    $.each(details, function (k, det) {
                        var nhtml = trhtml
                            .replace(/-type/g, det.frequency_type)
                            .replace(/-11/g,   det.frequency)
                            .replace(/-100/g,  det.limits)
                            .replace(/-id/g,   det.id);
                        $('#tbCustomLimit tbody').append("<tr class='row'>" + nhtml + '</tr>');
                        $('.txCFtype[data-dt="' + det.id + '"]').val(det.frequency_type).trigger('change');
                    });
                    $('#dvCustomLimitTable').show();
                } catch (e) {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to load custom limits.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
                }
            },
            error: function () {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to load custom limits.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        });
    }

    /* ── Save new limit ──────────────────────────────────────────────────── */
    window.AddLimit = function () {
        if (actype === 5) {
            Swal.fire({ icon: 'warning', title: 'Access Denied', text: 'Only view operation is allowed for FAA users.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }
        var pilotVal = $('#drpPilot').val();
        if (!pilotVal || pilotVal === '-1') {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select a pilot.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }
        if (!$('input[name=rdFlightType]:checked').length) {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select a flight limit type.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }
        var sel = parseInt($('input[name=rdFlightType]:checked').val(), 10);
        if (sel === 3) {
            if (!$('#txLimit').val()) {
                Swal.fire({ icon: 'warning', title: 'Required', text: 'Please enter the limit hours.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' }); return;
            }
            if (!$('#txFrequency').val()) {
                Swal.fire({ icon: 'warning', title: 'Required', text: 'Please enter the frequency.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' }); return;
            }
        }
        var raw = $('#frmAddLimit').serializeArray();
        var frmData = {};
        $.each(raw, function (k, inp) { frmData[inp.name] = inp.value; });
        $('#loaderwrapper').show();
        $.ajax({
            type: 'POST',
            url:  baseUrl + 'MyAccount/SaveAddLimit',
            data: frmData,
            success: function (response) {
                $('#loaderwrapper').hide();
                if (response === 'Success') {
                    Swal.fire({ icon: 'success', title: 'Saved', text: 'Flight time limit saved successfully.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' })
                        .then(function () { location.reload(); });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: response, confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
                }
            },
            error: function () {
                $('#loaderwrapper').hide();
                Swal.fire({ icon: 'error', title: 'Error', text: 'An error occurred. Please try again.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        });
    };

    /* ── Activity table ──────────────────────────────────────────────────── */
    function loadActivityTable() {
        $('#dvActivity').show();
        if ($.fn.DataTable.isDataTable('#tbActivity')) { $('#tbActivity').DataTable().clear().destroy(); }
        ac_table = $('#tbActivity').DataTable({
            bRetrieve: true, searching: false, bLengthChange: false, bInfo: false,
            pagingType: 'simple', pageLength: 25,
            sAjaxSource: baseUrl + 'MyAccount/getActivity_req',
            aoColumns: [
                { data: 'pilotname' }, { data: 'EhTFtime' }, { data: 'TmTFtime' },
                { data: 'SmTFtime' }, { data: 'OyTFtime' }, { data: 'OyTFtime' }
            ]
        });
    }

    /* ── Flight time remaining table ─────────────────────────────────────── */
    function loadCustomLimitTable() {
        $('#dvFlightTimeRemaining').show();
        if ($.fn.DataTable.isDataTable('#tbFlightTimeRem')) { $('#tbFlightTimeRem').DataTable().clear().destroy(); }
        cl_table = $('#tbFlightTimeRem').DataTable({
            bRetrieve: true, searching: false, bLengthChange: false, bInfo: false,
            pagingType: 'simple', pageLength: 25,
            sAjaxSource: baseUrl + 'MyAccount/GetAllPilotLimits_req',
            aoColumns: [
                { data: 'PilotName' },
                { data: 'LimitType' },
                { data: 'HoursFlown', render: function (d) { return fmtHours(d); } },
                { data: 'HoursLeft', render: function (d) {
                    var hrs = parseFloat(String(d).replace(',', '')) || 0;
                    var cls = hrs <= 0 ? 'badge bg-danger-lt text-danger'
                            : (hrs < 5  ? 'badge bg-warning-lt text-warning'
                                        : 'badge bg-success-lt text-success');
                    return '<span class="' + cls + '">' + fmtHours(d) + '</span>';
                }},
                { data: 'id', orderable: false, visible: canEdit,
                  render: function (d) { return actionsDropdown(d); } }
            ]
        });
    }

    /* ── Return public API ───────────────────────────────────────────────── */
    return {
        reloadTables: function () {
            location.reload();
        }
    };

})();

/*
 * Global functions — defined OUTSIDE the IIFE so onclick="" attributes
 * in PHP-generated HTML can reach them.
 */
window.Edit = function (id) {
    /* Blur active element so aria-hidden warning doesn't fire on modal open */
    if (document.activeElement) document.activeElement.blur();
    $('#loaderwrapper').show();
    $.ajax({
        type: 'POST',
        url:  '<?php echo addslashes($baseUrl); ?>MyAccount/GetEditLimit/' + id,
        success: function (response) {
            $('#loaderwrapper').hide();
            $('#mdEdit').html(response).modal('show');
        },
        error: function () {
            $('#loaderwrapper').hide();
            Swal.fire({ icon: 'error', title: 'Error', text: 'Unable to load edit form.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        }
    });
};

window.Delete = function (id) {
    if (<?php echo (int)$actype; ?> === 5) {
        Swal.fire({ icon: 'warning', title: 'Access Denied', text: 'Only view operation is allowed for FAA users.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        return;
    }
    Swal.fire({
        icon: 'warning', title: 'Delete Limit?', text: 'This action cannot be undone.',
        showCancelButton: true, confirmButtonText: 'Yes, delete',
        confirmButtonColor: '#d63939', cancelButtonColor: 'var(--tblr-secondary,#667085)'
    }).then(function (result) {
        if (!result.isConfirmed) return;
        $('#loaderwrapper').show();
        $.ajax({
            type: 'POST',
            url:  '<?php echo addslashes($baseUrl); ?>MyAccount/DeleteFlightLimit/' + id,
            success: function (response) {
                $('#loaderwrapper').hide();
                if (response === 'Success') {
                    Swal.fire({ icon: 'success', title: 'Deleted', text: 'Record deleted successfully.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
                    _fd.reloadTables();
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: response, confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
                }
            },
            error: function () {
                $('#loaderwrapper').hide();
                Swal.fire({ icon: 'error', title: 'Error', text: 'An error occurred. Please try again.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        });
    });
};

window.deleteLimit = function (id) { window.Delete(id); };
</script>