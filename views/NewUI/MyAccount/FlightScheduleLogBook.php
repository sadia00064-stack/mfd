<?php
$actype      = (int)($_SESSION['AccountObject']['accounttype'] ?? 0);
$accountType = $_SESSION['AccountType'] ?? '';
$isOperator  = ($accountType === 'Operator');
$isReadOnly  = ($actype === 4 || $actype === 5);
$isPilot     = ($actype === 2);
$baseUrl     = base_url();

// Pilot select IDs change depending on account type (set by controller model calls)
$pilotDropId1 = $isPilot ? 'drpCaptains1' : 'drpPilot1';
$pilotDropId2 = $isPilot ? 'drpCaptains2' : 'drpPilot2';
?>

<!-- DataTables + Flatpickr -->
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">

<!-- ── Page header ─────────────────────────────────────────────────────── -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-muted mb-1">
                        <?php echo render_breadcrumbs($breadcrumbs); ?>
                    </ol>
                </nav>
                <h2 class="page-title">Flight Schedule</h2>
            </div>
            <?php if ($isOperator && !$isReadOnly): ?>
            <div class="col-auto ms-auto d-print-none">
                <a href="<?php echo $baseUrl; ?>MyAccount/AddTrip" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                    </svg>
                    Schedule a Trip
                </a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ── Page body ───────────────────────────────────────────────────────── -->
<div class="page-body">
    <div class="container-xl">

        <!-- ══ UPCOMING FLIGHT SCHEDULE ══════════════════════════════════ -->
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="icon me-2 text-primary">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z"/>
                        <path d="M16 3v4"/><path d="M8 3v4"/><path d="M4 11h16"/>
                        <path d="M11 15h1"/><path d="M12 15v3"/>
                    </svg>
                    Upcoming Flight Schedule
                </h3>
            </div>
            <div class="card-body border-bottom py-3">
                <div class="row g-3 align-items-end">
                    <?php if (!$isPilot): ?>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label">Pilot</label>
                        <?php echo $Pilots2; ?>
                    </div>
                    <?php endif; ?>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label">Aircraft</label>
                        <?php echo $Aircrafts2; ?>
                    </div>
                    <div class="col-md-<?php echo $isPilot ? '3' : '2'; ?> col-sm-6">
                        <label class="form-label">Date From</label>
                        <input type="text" class="form-control" id="upFromDate" placeholder="MM/DD/YYYY" autocomplete="off">
                    </div>
                    <div class="col-md-<?php echo $isPilot ? '3' : '2'; ?> col-sm-6">
                        <label class="form-label">Date To</label>
                        <input type="text" class="form-control" id="upToDate" placeholder="MM/DD/YYYY" autocomplete="off">
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <button type="button" class="btn btn-primary w-100" onclick="loadUpcomingTable()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 9a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                <path d="M3.6 15h16.8"/>
                            </svg>
                            Filter
                        </button>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table id="tbUpcoming" class="table table-vcenter card-table table-striped" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>PIC</th>
                            <th>Aircraft</th>
                            <th>Departs</th>
                            <th>Route</th>
                            <th>Status</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

        <!-- ══ COMPLETED FLIGHTS ══════════════════════════════════════════ -->
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="icon me-2 text-success">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 12l5 5l10 -10"/>
                    </svg>
                    Completed Flights
                </h3>
            </div>
            <div class="card-body border-bottom py-3">
                <div class="row g-3 align-items-end">
                    <?php if (!$isPilot): ?>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label">Pilot</label>
                        <?php echo $Pilots1; ?>
                    </div>
                    <?php endif; ?>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label">Aircraft</label>
                        <?php echo $Aircrafts1; ?>
                    </div>
                    <div class="col-md-<?php echo $isPilot ? '3' : '2'; ?> col-sm-6">
                        <label class="form-label">Date From</label>
                        <input type="text" class="form-control" id="compFromDate" placeholder="MM/DD/YYYY" autocomplete="off">
                    </div>
                    <div class="col-md-<?php echo $isPilot ? '3' : '2'; ?> col-sm-6">
                        <label class="form-label">Date To</label>
                        <input type="text" class="form-control" id="compToDate" placeholder="MM/DD/YYYY" autocomplete="off">
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <button type="button" class="btn btn-primary w-100" onclick="loadCompletedTable()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 9a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                <path d="M3.6 15h16.8"/>
                            </svg>
                            Filter
                        </button>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table id="tbCompleted" class="table table-vcenter card-table table-striped" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Flight Date</th>
                            <th>PIC</th>
                            <th>Aircraft</th>
                            <th>Departed</th>
                            <th>Route</th>
                            <?php if ($actype === 1): ?><th>Sent Date</th><?php endif; ?>
                            <th>Status</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>

    </div><!-- /.container-xl -->
</div><!-- /.page-body -->

<!-- Loading overlay (local, doesn't depend on old header) -->
<div id="loaderwrapper" style="display:none; position:fixed; inset:0;
     background:rgba(255,255,255,.55); z-index:9999;
     align-items:center; justify-content:center;">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading…</span>
    </div>
</div>

<!-- ── Scripts ─────────────────────────────────────────────────────────── -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.30.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
(function () {

    /* ── Config ──────────────────────────────────────────────────────── */
    var BASE_URL    = '<?php echo addslashes($baseUrl); ?>';
    var ACTYPE      = <?php echo $actype; ?>;
    var IS_OPERATOR = <?php echo $isOperator ? 'true' : 'false'; ?>;
    var IS_READONLY = <?php echo $isReadOnly ? 'true' : 'false'; ?>;
    var IS_PILOT    = <?php echo $isPilot ? 'true' : 'false'; ?>;

    var PILOT_ID1   = '<?php echo $pilotDropId1; ?>';
    var PILOT_ID2   = '<?php echo $pilotDropId2; ?>';

    /* ── Date picker setup ───────────────────────────────────────────── */
    var fpUpFrom = flatpickr('#upFromDate',   { dateFormat: 'm/d/Y', defaultDate: 'today' });
    var fpUpTo   = flatpickr('#upToDate',     { dateFormat: 'm/d/Y', defaultDate: new Date(+new Date() + 180*86400000) });
    var fpCoFrom = flatpickr('#compFromDate', { dateFormat: 'm/d/Y', defaultDate: new Date(+new Date() - 30*86400000) });
    var fpCoTo   = flatpickr('#compToDate',   { dateFormat: 'm/d/Y', defaultDate: 'today' });

    /* ── Helpers ─────────────────────────────────────────────────────── */
    function loader(show) {
        var el = document.getElementById('loaderwrapper');
        el.style.display = show ? 'flex' : 'none';
    }

    function fmtApiDate(mmddyyyy) {
        // MM/DD/YYYY → YYYY/MM/DD
        if (!mmddyyyy) return '';
        var p = mmddyyyy.split('/');
        return p.length === 3 ? p[2] + '/' + p[0] + '/' + p[1] : '';
    }

    function getPilotVal(dropId) {
        var v = $('#' + dropId).val();
        return (v == null || v == '-1' || v === '') ? '' : v;
    }

    function getAircraftVal(dropId) {
        var v = $('#' + dropId).val();
        return (v == null || v == '-1' || v === '') ? '' : v;
    }

    /**
     * Route column: full multi-leg chain (MIA > MCO > MIA) when full_route is set,
     * else single leg dep → arr.
     */
    function formatRouteCell(full, type) {
        var chain = (full['full_route'] || '').trim();
        if (type === 'sort' || type === 'filter') {
            if (chain) return chain;
            return (full['departure_airport'] || '') + ' ' + (full['arrival_airport'] || '');
        }
        if (chain) {
            var parts = chain.split(' > ');
            var esc = parts.map(function (p) {
                return $('<div>').text($.trim(p)).html();
            });
            return esc.join(' <span class="text-muted mx-1">&gt;</span> ');
        }
        var from = full['departure_airport'] || '—';
        var to = full['arrival_airport'] || '—';
        return from + ' <span class="text-muted mx-1">→</span> ' + to;
    }

    /* ── Status badge (upcoming table) ──────────────────────────────── */
    function renderPilotStatus(data, full) {
        if (data == 0 && IS_PILOT) {
            // Pilot can accept their own flight
            return '<button class="btn btn-sm btn-warning" onclick="ChangeStatus(1,' + full['id'] + ')">'
                 + '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"'
                 + ' fill="none" stroke="currentColor" stroke-width="2" class="icon me-1">'
                 + '<path stroke="none" d="M0 0h24v24H0z" fill="none"/>'
                 + '<path d="M5 12l5 5l10 -10"/></svg>Accept</button>';
        }
        if (data == 0) return '<span class="badge bg-yellow-lt text-yellow">Pending</span>';
        if (data == 1) return '<span class="badge bg-success-lt text-success">Accepted</span>';
        if (data == 2) return '<span class="badge bg-danger-lt text-danger">Rejected</span>';
        return '<span class="badge bg-secondary-lt">—</span>';
    }

    /* ── Actions dropdown ────────────────────────────────────────────── */
    function renderActionsUpcoming(data, full) {
        if (!IS_OPERATOR || IS_READONLY) return '';

        var editUrl = BASE_URL + 'MyAccount/AddTrip?TripID=' + data
                    + '&SFID=' + (full['scheduleflightid'] || '');

        var reminderHtml = '';
        if (full['pilot_status'] == 0 && full['scheduleflightid']) {
            reminderHtml = '<li><hr class="dropdown-divider"></li>'
                + '<li>'
                + '<a class="dropdown-item" href="#" onclick="sendTripReminder(' + full['scheduleflightid'] + '); return false;">'
                + '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"'
                + ' fill="none" stroke="currentColor" stroke-width="2" class="icon me-1">'
                + '<path stroke="none" d="M0 0h24v24H0z" fill="none"/>'
                + '<path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6"/>'
                + '<path d="M9 17v1a3 3 0 0 0 6 0v-1"/></svg>'
                + 'Send Reminder</a></li>';
        }

        return '<div class="dropdown">'
             +   '<button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"'
             +           ' data-bs-toggle="dropdown" aria-expanded="false">Actions</button>'
             +   '<ul class="dropdown-menu dropdown-menu-end">'
             +     '<li><a class="dropdown-item" href="' + editUrl + '">'
             +       '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"'
             +       ' fill="none" stroke="currentColor" stroke-width="2" class="icon me-1">'
             +       '<path stroke="none" d="M0 0h24v24H0z" fill="none"/>'
             +       '<path d="M4 20h4l10.5-10.5a2.828 2.828 0 1 0-4-4l-10.5 10.5v4"/>'
             +       '<path d="M13.5 6.5l4 4"/></svg>Edit</a></li>'
             +     reminderHtml
             +     '<li><hr class="dropdown-divider"></li>'
             +     '<li><a class="dropdown-item text-danger" href="#" onclick="DelLogbook(' + data + '); return false;">'
             +       '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"'
             +       ' fill="none" stroke="currentColor" stroke-width="2" class="icon me-1">'
             +       '<path stroke="none" d="M0 0h24v24H0z" fill="none"/>'
             +       '<path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>'
             +       '<path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12"/>'
             +       '<path d="M9 7v-3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>'
             +       'Delete</a></li>'
             +   '</ul>'
             + '</div>';
    }

    function renderStatusCompleted(data, full) {
        if (full['scheduleflightid'] && full['scheduleflightid'] !== '') {
            if (full['schedule_status'] != 1) {
                return '<button class="btn btn-sm btn-warning" onclick="FlightEnter(' + data + ')">'
                     + '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"'
                     + ' fill="none" stroke="currentColor" stroke-width="2" class="icon me-1">'
                     + '<path stroke="none" d="M0 0h24v24H0z" fill="none"/>'
                     + '<path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2"/>'
                     + '<path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z"/>'
                     + '<path d="M9 12l2 2l4 -4"/></svg>'
                     + 'Complete Flight Log</button>';
            } else {
                return '<a href="' + BASE_URL + 'MyAccount/ViewLog/' + data + '" target="_blank"'
                     + ' class="btn btn-sm btn-success">'
                     + '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"'
                     + ' fill="none" stroke="currentColor" stroke-width="2" class="icon me-1">'
                     + '<path stroke="none" d="M0 0h24v24H0z" fill="none"/>'
                     + '<path d="M12 12m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>'
                     + '<path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7"/>'
                     + '</svg>View Flight Log</a>';
            }
        }
        return '<span class="badge bg-azure-lt text-azure">Logged</span>';
    }

    function renderActionsCompleted(data, full) {
        if (!IS_OPERATOR || IS_READONLY) return '';

        var editUrl = BASE_URL + 'MyAccount/AddTrip?TripID=' + data
                    + '&SFID=' + (full['scheduleflightid'] || '');

        return '<div class="dropdown">'
             +   '<button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button"'
             +           ' data-bs-toggle="dropdown" aria-expanded="false">Actions</button>'
             +   '<ul class="dropdown-menu dropdown-menu-end">'
             +     '<li><a class="dropdown-item" href="' + editUrl + '">'
             +       '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"'
             +       ' fill="none" stroke="currentColor" stroke-width="2" class="icon me-1">'
             +       '<path stroke="none" d="M0 0h24v24H0z" fill="none"/>'
             +       '<path d="M4 20h4l10.5-10.5a2.828 2.828 0 1 0-4-4l-10.5 10.5v4"/>'
             +       '<path d="M13.5 6.5l4 4"/></svg>Edit</a></li>'
             +     '<li><hr class="dropdown-divider"></li>'
             +     '<li><a class="dropdown-item text-danger" href="#" onclick="DelLogbook(' + data + '); return false;">'
             +       '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"'
             +       ' fill="none" stroke="currentColor" stroke-width="2" class="icon me-1">'
             +       '<path stroke="none" d="M0 0h24v24H0z" fill="none"/>'
             +       '<path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>'
             +       '<path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12"/>'
             +       '<path d="M9 7v-3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>'
             +       'Delete</a></li>'
             +   '</ul>'
             + '</div>';
    }

    /* ── Upcoming table ──────────────────────────────────────────────── */
    window.loadUpcomingTable = function () {
        var from    = fmtApiDate($('#upFromDate').val());
        var to      = fmtApiDate($('#upToDate').val());
        var pilotid = getPilotVal(PILOT_ID2);
        var acft    = getAircraftVal('drpAircraft2');

        var url = BASE_URL + 'MyAccount/getFlightSchedule_req1'
                + '?pilotid=' + pilotid
                + '&type='    + ACTYPE
                + '&status='
                + '&from='    + from
                + '&to='      + to
                + '&Aircraft='+ acft;

        if ($.fn.DataTable.isDataTable('#tbUpcoming')) {
            $('#tbUpcoming').DataTable().clear().destroy();
        }

        var cols = [
            {
                data: 'leg_out_time',
                render: function (d, type) {
                    return type === 'sort' ? moment(d).format('YYYYMMDD') : moment(d).format('MM/DD/YYYY');
                }
            },
            {
                data: 'leg_out_time',
                render: function (d, type, full) { return full['firstname'] + ' ' + full['lastname']; }
            },
            { data: 'aircrafttailnumber' },
            {
                data: 'leg_out_time',
                render: function (d) { return moment(d).format('HH:mm'); }
            },
            {
                data: 'departure_airport',
                render: function (d, type, full) {
                    return formatRouteCell(full, type);
                }
            },
            {
                data: 'pilot_status',
                render: function (d, type, full) { return renderPilotStatus(d, full); }
            },
            {
                data: 'id',
                orderable: false,
                render: function (d, type, full) { return renderActionsUpcoming(d, full); }
            }
        ];

        $('#tbUpcoming').DataTable({
            searching:    true,
            lengthChange: true,
            pageLength:   25,
            paging:       true,
            order:        [[0, 'asc']],
            sAjaxSource:  url,
            aoColumns:    cols,
            dom: '<"d-flex align-items-center border-bottom px-3 py-2"<l><"ms-auto"f>>t' +
                 '<"d-flex align-items-center px-3 py-2"<"me-auto text-muted small"i>p>'
        });
    };

    /* ── Completed table ─────────────────────────────────────────────── */
    window.loadCompletedTable = function () {
        var from    = fmtApiDate($('#compFromDate').val());
        var to      = fmtApiDate($('#compToDate').val());
        var pilotid = getPilotVal(PILOT_ID1);
        var acft    = getAircraftVal('drpAircraft1');

        var url = BASE_URL + 'MyAccount/getFlightSchedule_req1'
                + '?pilotid=' + pilotid
                + '&type='    + ACTYPE
                + '&from='    + from
                + '&to='      + to
                + '&Aircraft='+ acft;

        if ($.fn.DataTable.isDataTable('#tbCompleted')) {
            $('#tbCompleted').DataTable().clear().destroy();
        }

        var cols = [
            {
                data: 'leg_out_time',
                render: function (d, type) {
                    return type === 'sort' ? moment(d).format('YYYYMMDD') : moment(d).format('MM/DD/YYYY');
                }
            },
            {
                data: 'leg_out_time',
                render: function (d, type, full) { return full['firstname'] + ' ' + full['lastname']; }
            },
            { data: 'aircrafttailnumber' },
            {
                data: 'leg_out_time',
                render: function (d) { return moment(d).format('HH:mm'); }
            },
            {
                data: 'departure_airport',
                render: function (d, type, full) {
                    return formatRouteCell(full, type);
                }
            }
        ];

        <?php if ($actype === 1): ?>
        cols.push({
            data: '_date',
            render: function (d) { return d ? moment(d).format('MM/DD/YYYY') : '—'; }
        });
        <?php endif; ?>

        cols.push({
            data: 'id',
            render: function (d, type, full) { return renderStatusCompleted(d, full); }
        });

        cols.push({
            data: 'id',
            orderable: false,
            render: function (d, type, full) { return renderActionsCompleted(d, full); }
        });

        $('#tbCompleted').DataTable({
            searching:    true,
            lengthChange: true,
            pageLength:   25,
            paging:       true,
            order:        [[0, 'desc']],
            sAjaxSource:  url,
            aoColumns:    cols,
            dom: '<"d-flex align-items-center border-bottom px-3 py-2"<l><"ms-auto"f>>t' +
                 '<"d-flex align-items-center px-3 py-2"<"me-auto text-muted small"i>p>'
        });
    };

    /* ── Pilot accepts/rejects a scheduled flight ────────────────────── */
    window.ChangeStatus = function (status, id) {
        loader(true);
        $.ajax({
            type: 'GET',
            url:  BASE_URL + 'MyAccount/UpdateStatus/' + id + '?status=' + status,
            success: function (resp) {
                loader(false);
                if (resp === 'Success') {
                    Swal.fire({
                        icon: status == 1 ? 'success' : 'info',
                        title: status == 1 ? 'Flight Accepted' : 'Flight Rejected',
                        text:  status == 1 ? 'You have accepted this flight.' : 'You have rejected this flight.',
                        confirmButtonColor: 'var(--tblr-primary,#206bc4)'
                    }).then(function () { loadUpcomingTable(); });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: resp,
                                confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
                }
            },
            error: function () {
                loader(false);
                Swal.fire({ icon: 'error', title: 'Error', text: 'Request failed.',
                            confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        });
    };

    /* ── Navigate to complete flight log ─────────────────────────────── */
    window.FlightEnter = function (id) {
        window.location.href = BASE_URL + 'Recording/NewFlightTimes?schid=' + id;
    };

    /* ── Delete flight log entry ─────────────────────────────────────── */
    window.DelLogbook = function (id) {
        if (ACTYPE === 5) {
            Swal.fire({ icon: 'warning', title: 'Access Denied',
                        text: 'Only view operations are allowed for FAA users.',
                        confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }

        Swal.fire({
            icon: 'warning',
            title: 'Delete Entry?',
            text:  'This action cannot be undone.',
            showCancelButton:    true,
            confirmButtonText:   'Yes, delete',
            confirmButtonColor:  '#d63939',
            cancelButtonColor:   'var(--tblr-secondary,#667085)'
        }).then(function (result) {
            if (!result.isConfirmed) return;
            loader(true);
            $.ajax({
                type: 'GET',
                url:  BASE_URL + 'MyAccount/DelLogbook/' + id,
                success: function (resp) {
                    loader(false);
                    if (resp === 'Success') {
                        Swal.fire({ icon: 'success', title: 'Deleted',
                                    text: 'Record deleted successfully.',
                                    confirmButtonColor: 'var(--tblr-primary,#206bc4)' })
                            .then(function () {
                                loadUpcomingTable();
                                loadCompletedTable();
                            });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: resp,
                                    confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
                    }
                },
                error: function () {
                    loader(false);
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Request failed.',
                                confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
                }
            });
        });
    };

    /* ── Send email reminder to pilot ────────────────────────────────── */
    window.sendTripReminder = function (sfid) {
        loader(true);
        $.ajax({
            url:      BASE_URL + 'MyAccount/SendTripReminder/' + sfid,
            type:     'GET',
            dataType: 'json',
            success: function (res) {
                loader(false);
                Swal.fire({
                    icon: res.Check ? 'success' : 'warning',
                    title: res.Check ? 'Reminder Sent' : 'Notice',
                    text:  res.Message,
                    confirmButtonColor: 'var(--tblr-primary,#206bc4)'
                });
            },
            error: function () {
                loader(false);
                Swal.fire({ icon: 'error', title: 'Error',
                            text: 'Failed to send reminder email.',
                            confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        });
    };

    /* ── Init on DOM ready ───────────────────────────────────────────── */
    $(document).ready(function () {
        loadUpcomingTable();
        loadCompletedTable();
    });

})();
</script>
