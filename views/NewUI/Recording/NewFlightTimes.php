<?php
/* ── Pre-fill variables from schedule or draft ─────────────────────────── */
$pilot = $cpos = $airc = $dep = $arriv = $leaving = $_schid = '';
$tLeaving = $tArrival = '';
$draft_status = 0;
$txNotes = '';
$txTotalCycles = 1;

if (isset($schedule)) {
    $pilot      = $schedule->pilotid;
    $_schid     = $schedule->scheduleflightid;
    $cpos       = $schedule->crewposition;
    $airc       = $schedule->aircraftid;
    $dep        = $schedule->departure_airport;
    $arriv      = $schedule->arrival_airport;
    $leaving    = date('m/d/Y', strtotime($schedule->leg_out_time));
    $tLeaving   = date('H:i',   strtotime($schedule->leg_out_time));
    $tArrival   = date('H:i',   strtotime($schedule->leg_in_time));
} elseif (isset($draft_data)) {
    $draft_status   = 1;
    $draft_details  = json_decode($draft_data, true);
    $pilot      = $draft_details['drpPilot']       ?? '';
    $_schid     = $draft_details['schid']           ?? '';
    $cpos       = $draft_details['drpCrewPosition'] ?? '';
    $airc       = $draft_details['drpAircraft']     ?? '';
    $dep        = $draft_details['txFrom1']         ?? '';
    $arriv      = $draft_details['txTo1']           ?? '';
    $leaving    = $draft_details['dtOutTime']       ?? '';
    $tLeaving   = $draft_details['tmOut1']          ?? '';
    $tArrival   = $draft_details['tmIn1']           ?? '';
    $txNotes    = $draft_details['txNotes']         ?? '';
    $txTotalCycles = $draft_details['txTotalCycles'] ?? 1;
}

$actype  = (int)($_SESSION['AccountObject']['accounttype'] ?? 1);
$baseUrl = base_url();
$siteUrl = site_url();

// Encode leg types options for JS (for dynamically added legs)
$legTypesHtml = is_object($LegTypes) ? '' : (string)$LegTypes;
?>

<!-- Flatpickr CSS + jQuery Mask -->
<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">

<!-- Hidden trigger for Trip Check modal (avoids bootstrap global dependency) -->
<button type="button" id="btnTriggerVerifyModal" data-bs-toggle="modal"
        data-bs-target="#mdVerify" style="display:none" aria-hidden="true"></button>

<!-- ── Trip Check Modal ─────────────────────────────────────────────────── -->
<div class="modal modal-blur fade" id="mdVerify" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="icon me-2 text-primary">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M9 12l2 2l4 -4"/>
                        <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"/>
                    </svg>
                    Trip Check
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <table class="table table-vcenter mb-0">
                    <thead>
                        <tr>
                            <th style="width:28%">Item</th>
                            <th style="width:28%">Status</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-medium">Currency</td>
                            <td><span id="statusCurrency" class="badge bg-success-lt text-success">Current</span></td>
                            <td><span id="insightCurrency" class="text-muted small">—</span></td>
                        </tr>
                        <tr>
                            <td class="fw-medium">Training</td>
                            <td><span id="statusTraining" class="badge bg-success-lt text-success">Qualified</span></td>
                            <td><span id="insightTraining" class="text-muted small">—</span></td>
                        </tr>
                        <tr>
                            <td class="fw-medium">Flight &amp; Duty</td>
                            <td><span id="statusLimits" class="badge bg-success-lt text-success">Clear</span></td>
                            <td><span id="insightLimits" class="text-muted small">—</span></td>
                        </tr>
                        <tr>
                            <td class="fw-medium">Maintenance</td>
                            <td><span id="statusMaintenanceNew" class="badge bg-success-lt text-success">Clear</span></td>
                            <td><span id="insightMaintenanceNew" class="text-muted small">—</span></td>
                        </tr>
                        <tr>
                            <td class="fw-medium">Schedule</td>
                            <td><span id="statusSchedule" class="badge bg-success-lt text-success">No Conflict</span></td>
                            <td><span id="insightSchedule" class="text-muted small">—</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary me-auto"
                        data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" id="btnTripCheckOk" data-bs-dismiss="modal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 12l5 5l10 -10"/>
                    </svg>
                    Save Flight Log
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ── Page header ──────────────────────────────────────────────────────── -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-muted mb-1">
                        <?php echo render_breadcrumbs($breadcrumbs); ?>
                    </ol>
                </nav>
                <h2 class="page-title">Flight Log Entry</h2>
            </div>
        </div>
    </div>
</div>

<!-- ── Page body ────────────────────────────────────────────────────────── -->
<div class="page-body">
    <div class="container-xl">
        <form id="frmAddLeg" method="post" action="" enctype="multipart/form-data">

            <!-- Hidden fields -->
            <input type="hidden" id="schid"       name="schid"
                   value="<?php echo isset($_GET['schid']) ? htmlspecialchars($_GET['schid']) : ''; ?>">
            <input type="hidden" id="txPilotCPS"  name="txPilotCPS">
            <input type="hidden" id="txMaintType" name="txMaintType">
            <input type="hidden" id="txCurrencies" name="txCurrencies">
            <input type="hidden" id="txFlightlog" name="txFlightlog">

            <!-- ══ Card 1: Pilot(s) & Currency ══════════════════════════ -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" class="icon me-2 text-primary">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0-8 0"/>
                            <path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
                        </svg>
                        Pilot(s)
                    </h3>
                </div>

                <!-- Pilot rows -->
                <div class="card-body border-bottom pb-0">
                    <table id="tbPilots" class="table table-borderless mb-0" style="width:100%">
                        <tbody>
                            <tr>
                                <td style="width:40%; padding-left:0">
                                    <div class="mb-3" id="dropPilot">
                                        <label class="form-label">Pilot Name</label>
                                        <?php echo $Pilots; ?>
                                    </div>
                                    <div id="textPilot" style="display:none" class="mb-3">
                                        <label class="form-label">Pilot Name</label>
                                        <div class="form-control-plaintext fw-medium">
                                            <?php echo htmlspecialchars($_SESSION['AccountObject']['pfirstname'] . ' ' . $_SESSION['AccountObject']['plastname']); ?>
                                        </div>
                                    </div>
                                </td>
                                <td style="width:40%; padding-left:0">
                                    <div class="mb-3">
                                        <label class="form-label">Crew Position</label>
                                        <?php echo $CrewPositions; ?>
                                    </div>
                                </td>
                                <td style="width:20%"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Currency rows -->
                <div class="card-body">
                    <h4 class="card-subtitle mb-3 text-muted">Currency</h4>
                    <table id="tbCurrency" class="table table-borderless mb-0" style="width:100%">
                        <tbody>
                            <tr>
                                <td style="width:40%; padding-left:0">
                                    <div class="mb-2">
                                        <label class="form-label">Currency</label>
                                        <select class="form-select drpCurrency">
                                            <?php if (isset($currency)) echo $currency;
                                            else echo '<option value="-1">Select…</option>'; ?>
                                        </select>
                                    </div>
                                </td>
                                <td style="width:30%; padding-left:8px">
                                    <div class="mb-2">
                                        <label class="form-label">No. of Times</label>
                                        <select class="form-select drpNoOfTimes">
                                            <?php echo $Numbering; ?>
                                        </select>
                                    </div>
                                </td>
                                <td style="width:30%; vertical-align:bottom; padding-left:8px">
                                    <div class="mb-2">
                                        <button type="button" class="btn btn-outline-primary btnCurrency">+</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Hidden: Performed T/O & NVG (used by server) -->
                <div style="display:none">
                    <select id="drpPerformed"    name="drpPerformed"    class="ltype"><?php echo $Numbering; ?></select>
                    <select id="drpPerformedNVG" name="drpPerformedNVG" class="ltype"><?php echo $Numbering; ?></select>
                </div>
            </div>

            <!-- ══ Card 2: Aircraft & Maintenance ═══════════════════════ -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" class="icon me-2 text-primary">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M16 6h3a1 1 0 0 1 1 1v3"/>
                            <path d="M10 5a2 2 0 0 1 4 0l3 9l2 1a1 1 0 0 1 0 2h-18a1 1 0 0 1 0 -2l2 -1z"/>
                        </svg>
                        Aircraft
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Aircraft Registration <span class="text-red">*</span></label>
                            <?php echo $Aircrafts; ?>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date Out <span class="text-red">*</span></label>
                            <input type="text" class="form-control" id="dtOutTime" name="dtOutTime"
                                   placeholder="MM/DD/YYYY" autocomplete="off"
                                   value="<?php echo htmlspecialchars($leaving); ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">FlightLog #</label>
                            <div class="form-control-plaintext fw-medium flightlog text-muted" id="flightLogDisplay">—</div>
                        </div>
                    </div>

                    <!-- Hobbs meter fields (shown when aircraft tracks HOBBS) -->
                    <div id="dvHobbs" class="row g-3 mt-1" style="display:none;">
                        <div class="col-12">
                            <div class="alert alert-info d-flex align-items-center py-2 mb-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2" class="icon me-2">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                    <path d="M12 8l0 4"/><path d="M12 16l.01 0"/>
                                </svg>
                                <small>Hobbs meter tracking enabled</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Start Maint (Hobbs)</label>
                            <input type="text" class="form-control" id="txStartMaint" name="txStartMaint"
                                   placeholder="e.g. 1234.5" onchange="fn_Diff()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">End Maint (Hobbs)</label>
                            <input type="text" class="form-control" id="txEndMaint" name="txEndMaint"
                                   placeholder="e.g. 1236.2" onchange="fn_Diff()">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Total Time (ACTT)</label>
                            <input type="text" class="form-control" id="txtACTT" name="txtACTT" readonly>
                        </div>
                    </div>

                    <!-- Off/On time info badge (shown when aircraft tracks Off/On) -->
                    <div id="dvOnOff" class="mt-3" style="display:none;">
                        <div class="alert alert-azure d-flex align-items-center py-2 mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" class="icon me-2">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/>
                                <path d="M12 8l0 4"/><path d="M12 16l.01 0"/>
                            </svg>
                            <small>Off/On time tracking — maintenance times will be derived from leg Out/In times.</small>
                        </div>
                    </div>

                    <!-- Hidden maintenance fields (submitted to server, not user-facing) -->
                    <div style="display:none">
                        <input type="text"     id="txDiscrepancy" name="txDiscrepancy">
                        <input type="text"     id="txRetService"  name="txRetService">
                        <input type="checkbox" id="chMaintStatus" name="chMaintStatus">
                    </div>
                </div>
            </div>

            <!-- ══ Card 3: Flight Legs ════════════════════════════════ -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" class="icon me-2 text-primary">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M14.5 6.5l-9.5 5.5l9.5 5.5"/>
                            <path d="M19 12h-14"/>
                        </svg>
                        Flight Legs
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Leg 1 is always present in initial HTML -->
                    <div id="legsContainer">
                        <div class="leg-container border rounded p-3 mb-2" id="legContainer1">
                            <div class="row g-2 align-items-end" id="legRow1">
                                <div class="col-md-2 col-6">
                                    <label class="form-label fw-medium">Leg 1 — Type <span class="text-red">*</span></label>
                                    <select class="form-select form-select-sm ltype" id="drpLegType1" name="drpLegType1">
                                        <?php echo $LegTypes; ?>
                                    </select>
                                </div>
                                <div class="col-md-2 col-6">
                                    <label class="form-label">From <span class="text-red">*</span></label>
                                    <input type="text" class="form-control form-control-sm tfrom"
                                           id="txFrom1" name="txFrom1"
                                           placeholder="ICAO/IATA"
                                           value="<?php echo htmlspecialchars($dep); ?>">
                                </div>
                                <div class="col-md-2 col-6">
                                    <label class="form-label">To <span class="text-red">*</span></label>
                                    <input type="text" class="form-control form-control-sm tTo"
                                           id="txTo1" name="txTo1"
                                           placeholder="ICAO/IATA"
                                           value="<?php echo htmlspecialchars($arriv); ?>">
                                </div>
                                <div class="col-md-1 col-6">
                                    <label class="form-label">Out</label>
                                    <input type="text" class="form-control form-control-sm time"
                                           id="tmOut1" name="tmOut1"
                                           placeholder="HH:MM"
                                           value="<?php echo htmlspecialchars($tLeaving); ?>"
                                           onchange="fnTimeDiff(1)">
                                </div>
                                <div class="col-md-1 col-6">
                                    <label class="form-label">In</label>
                                    <input type="text" class="form-control form-control-sm time"
                                           id="tmIn1" name="tmIn1"
                                           placeholder="HH:MM"
                                           value="<?php echo htmlspecialchars($tArrival); ?>"
                                           onchange="fnTimeDiff(1)">
                                </div>
                                <div class="col-md-1 col-6" style="padding-bottom:4px">
                                    <label class="form-check form-check-inline mb-0 mt-3">
                                        <input class="form-check-input" type="checkbox"
                                               id="chNDay1" name="chNDay1" onchange="fnTimeDiff(1)">
                                        <span class="form-check-label small text-muted">Next Day</span>
                                    </label>
                                </div>
                                <div class="col-md-1 col-6">
                                    <label class="form-label">Block</label>
                                    <input type="text" class="form-control form-control-sm tblock"
                                           id="txBlock1" name="txBlock1" readonly placeholder="HH:MM">
                                </div>
                                <div class="col-auto d-flex align-items-end gap-1 pb-1">
                                    <!-- W&B toggle -->
                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                            onclick="toggleWBSection(1)" title="Weight & Balance">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M7 20h10"/><path d="M12 4v4"/>
                                            <path d="M5 8h14l-4 8h-6z"/>
                                        </svg>
                                        W&amp;B
                                    </button>
                                    <!-- Add leg -->
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                            onclick="addLeg()" title="Add leg">+</button>
                                </div>
                            </div>
                            <!-- Weight & Balance panel (hidden by default) -->
                            <div id="wbLeg1" class="mt-3 p-3 border rounded" style="display:none; background-color: var(--tblr-bg-surface-secondary);">
                                <div class="row g-2">
                                    <div class="col-12 mb-1">
                                        <h5 class="mb-0 small fw-semibold text-muted text-uppercase">
                                            Weight &amp; Balance — Leg 1
                                        </h5>
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label class="form-label small">MTOW</label>
                                        <input type="number" class="form-control form-control-sm"
                                               id="maxTakeoffWeight1" name="maxTakeoffWeight1">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label class="form-label small">Actual WT</label>
                                        <input type="number" class="form-control form-control-sm"
                                               id="actualTakeoffWeight1" name="actualTakeoffWeight1">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label class="form-label small">FWD CG Limit</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm"
                                               id="cgForwardLimit1" name="cgForwardLimit1">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label class="form-label small">AFT CG Limit</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm"
                                               id="cgAftLimit1" name="cgAftLimit1">
                                    </div>
                                    <div class="col-md-2 col-6">
                                        <label class="form-label small">Actual CG</label>
                                        <input type="number" step="0.01" class="form-control form-control-sm"
                                               id="actualCgLocation1" name="actualCgLocation1">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Trip Cycles -->
                    <div class="row g-3 mt-1">
                        <div class="col-md-3">
                            <label class="form-label">Trip Cycles</label>
                            <input type="number" class="form-control" id="txTotalCycles" name="txTotalCycles"
                                   value="<?php echo (int)$txTotalCycles; ?>" min="1" max="10">
                        </div>
                    </div>
                </div>
            </div>

            <!-- ══ Card 4: Notes & Documents ═════════════════════════ -->
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Notes</label>
                            <textarea class="form-control" id="txNotes" name="txNotes"
                                      rows="3" placeholder="Optional flight notes…"><?php echo htmlspecialchars($txNotes); ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Documents</label>
                            <table id="tbAddTripPaper" class="table table-sm table-borderless mb-2"
                                   style="width:100%">
                                <tbody>
                                    <tr id="R1">
                                        <td style="width:35%">
                                            <input type="text" class="form-control form-control-sm txtAddTitle"
                                                   placeholder="Document title">
                                        </td>
                                        <td style="width:50%">
                                            <input type="file" class="form-control form-control-sm file1">
                                        </td>
                                        <td style="width:15%">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary btnAddRow">+</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <?php if ($_schid !== ''): ?>
                    <button type="button" class="btn btn-outline-secondary me-2" id="btnSaveDraft">
                        Save Draft
                    </button>
                    <?php endif; ?>
                    <button type="button" class="btn btn-primary" onclick="VerifyLeg()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" class="icon me-1">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M6 4h10l4 4v10a2 2 0 0 1-2 2h-12a2 2 0 0 1-2-2v-12a2 2 0 0 1 2-2"/>
                            <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0-4 0"/>
                            <path d="M14 4l0 4l-6 0l0-4"/>
                        </svg>
                        Save Flight Log
                    </button>
                </div>
            </div>

        </form>
    </div>
</div>

<!-- Loading overlay -->
<div id="loaderwrapper" style="display:none; position:fixed; inset:0;
     background:rgba(255,255,255,.6); z-index:9999;
     align-items:center; justify-content:center;">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading…</span>
    </div>
</div>

<!-- ── Scripts ──────────────────────────────────────────────────────────── -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.30.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<script>
(function () {

/* ── Config ──────────────────────────────────────────────────────────── */
var BASE_URL  = '<?php echo addslashes($baseUrl); ?>';
var SITE_URL  = '<?php echo addslashes($siteUrl); ?>';
var ACTYPE    = <?php echo $actype; ?>;
var SCHID     = '<?php echo addslashes($_schid); ?>';
var DRAFT_STATUS = <?php echo $draft_status ? 1 : 0; ?>;

<?php if ($draft_status): ?>
var DRAFT_DATA = <?php echo $draft_data; ?>;
<?php else: ?>
var DRAFT_DATA = null;
<?php endif; ?>

/* Leg types HTML to reuse when adding legs dynamically.
   Rendered from server-side $LegTypes variable. */
var LEG_TYPES_HTML = <?php echo json_encode($legTypesHtml); ?>;

/* ── Loading indicator ───────────────────────────────────────────────── */
function loader(show) {
    document.getElementById('loaderwrapper').style.display = show ? 'flex' : 'none';
}

/* ── Flatpickr date picker for Date Out ─────────────────────────────── */
var fpDateOut = flatpickr('#dtOutTime', {
    dateFormat: 'm/d/Y',
    defaultDate: <?php echo $leaving ? json_encode($leaving) : 'null'; ?>
});

/* ── Mask time inputs (HH:MM) ───────────────────────────────────────── */
function maskTimeInputs() {
    $('input.time').each(function () {
        if (!$(this).data('masked')) {
            $(this).mask('99:99');
            $(this).data('masked', true);
        }
    });
}

/* ── Hobbs diff calculator ───────────────────────────────────────────── */
window.fn_Diff = function () {
    var start = parseFloat($('#txStartMaint').val());
    var end   = parseFloat($('#txEndMaint').val());
    if (isNaN(end)) { $('#txtACTT').val(''); return; }
    if (isNaN(start)) { $('#txtACTT').val(end.toFixed(1)); return; }
    $('#txtACTT').val(Math.max(0, end - start).toFixed(1));
}

/* ── Block time calculator ───────────────────────────────────────────── */
window.fnTimeDiff = function (id) {
    var sOT = $('#tmOut' + id).val();
    var sIT = $('#tmIn' + id).val();
    if (!sOT || !sIT) { $('#txBlock' + id).val(''); return; }

    var OT_HH = parseInt(sOT.substr(0, 2), 10);
    var OT_MM = parseInt(sOT.substr(3, 2), 10);
    var IT_HH = parseInt(sIT.substr(0, 2), 10);
    var IT_MM = parseInt(sIT.substr(3, 2), 10);

    if (OT_MM > IT_MM) { IT_HH -= 1; IT_MM += 60; }
    if ($('#chNDay' + id).is(':checked')) { IT_HH += 24; }

    var DT_HH = IT_HH - OT_HH;
    var DT_MM = IT_MM - OT_MM;
    if (DT_HH < 10) DT_HH = '0' + DT_HH;
    if (DT_MM < 10) DT_MM = '0' + DT_MM;
    $('#txBlock' + id).val(DT_HH + ':' + DT_MM);
}

/* ── Aircraft change → load maint type, CG, FlightLog# ─────────────── */
window.AircraftChanged = function () {
    var id = $('#drpAircraft').val();
    if (!id || id <= 0 || id === '-1') return;

    loader(true);
    $.ajax({
        type: 'POST',
        url:  BASE_URL + 'Recording/GetAircraft/' + id,
        success: function (resp) {
            loader(false);
            try {
                var data    = JSON.parse(resp);
                var aircraft = data[0];

                /* Flight log number */
                $('.flightlog').text(aircraft.flight_log_val || '—');
                $('#txFlightlog').val(aircraft.flight_log_val || '');

                /* CG / MTOW for existing legs */
                var legCount = $('.leg-container').length;
                for (var i = 1; i <= legCount; i++) {
                    $('#cgForwardLimit'    + i).val('');
                    $('#cgAftLimit'        + i).val('');
                    $('#maxTakeoffWeight'  + i).val('');
                    if (aircraft.legtype && aircraft.legtype[i] !== undefined) {
                        $('#drpLegType' + i).val(aircraft.legtype[i]);
                    }
                    if (aircraft.fwdCG) {
                        $('#cgForwardLimit'   + i).val(aircraft.fwdCG);
                        $('#cgAftLimit'       + i).val(aircraft.aftCG || '');
                        if (aircraft.maxtakeoff) {
                            $('#maxTakeoffWeight' + i).val(aircraft.maxtakeoff);
                        }
                    }
                }

                /* Maintenance tracking mode */
                $('#dvHobbs').hide();
                $('#dvOnOff').hide();
                var mtype = aircraft.trackmaintenancetime || '';
                $('#txMaintType').val(mtype);

                if (mtype === 'HOBBS meter') {
                    $('#txStartMaint').val(aircraft.startmaintenence || '');
                    $('#dvHobbs').show();
                } else if (mtype === 'Off/On time') {
                    $('#dvOnOff').show();
                } else if (mtype !== 'Do not track') {
                    $('#dvOnOff').show();
                }
            } catch (ex) {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Could not load aircraft data.',
                            confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        },
        error: function () {
            loader(false);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Request failed.',
                        confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        }
    });
}

/* ── First pilot change → reload currency options ───────────────────── */
function firstPilotChanged(id) {
    if (!id || id === '-1') return;
    loader(true);
    $.ajax({
        type: 'POST',
        url:  BASE_URL + 'Recording/GetCurrencyDrp/' + id,
        success: function (resp) {
            loader(false);
            try {
                var res = JSON.parse(resp);
                $('.drpCurrency').html(res.Currency);

                /* If draft, reinitialise currency rows from saved data */
                if (DRAFT_STATUS && DRAFT_DATA) {
                    var html  = res.Currency;
                    var re    = /<option value="([^"]*)">/g;
                    var opts  = [], m;
                    while ((m = re.exec(html)) !== null) {
                        if (m[1] !== '-1') opts.push(m[1]);
                    }
                    initializeCurrencyTable(DRAFT_DATA, opts);
                }
            } catch (ex) {
                console.error('GetCurrencyDrp error', ex);
            }
        },
        error: function () { loader(false); }
    });
}

/* ── Currency table: rebuild from draft data ────────────────────────── */
function initializeCurrencyTable(data, opts) {
    var currencies = [];
    try {
        currencies = data.txCurrencies ? JSON.parse(data.txCurrencies) : [];
    } catch (e) { return; }
    if (!currencies.length) return;

    var tbody = document.querySelector('#tbCurrency tbody');
    tbody.innerHTML = '';
    currencies.forEach(function (c, idx) {
        var optsHtml = opts.map(function (o) {
            return '<option value="' + o + '"' + (o === c.currency ? ' selected' : '') + '>' + o + '</option>';
        }).join('');
        var numOpts = [0,1,2,3,4,5,6,7,8,9].map(function (n) {
            return '<option value="' + n + '"' + (n == c.number ? ' selected' : '') + '>' + n + '</option>';
        }).join('');
        var btnHtml = idx === 0
            ? '<button type="button" class="btn btn-sm btn-outline-primary btnCurrency">+</button>'
            : '<button type="button" class="btn btn-sm btn-outline-danger btnCurrency">−</button>';

        tbody.insertAdjacentHTML('beforeend',
            '<tr><td><select class="form-select form-select-sm drpCurrency">' + optsHtml + '</select></td>' +
            '<td><select class="form-select form-select-sm drpNoOfTimes">' + numOpts + '</select></td>' +
            '<td>' + btnHtml + '</td></tr>');
    });
}

/* ── Currency rows: + / − ───────────────────────────────────────────── */
$(document).on('click', '.btnCurrency', function () {
    if ($(this).text().trim() === '+' || $(this).text().trim() === '+') {
        /* Clone first row */
        var trHtml = $('#tbCurrency tbody tr:first').clone();
        trHtml.find('button').text('−').removeClass('btn-outline-primary').addClass('btn-outline-danger');
        $('#tbCurrency tbody').append(trHtml);
    } else {
        $(this).closest('tr').remove();
    }
});

/* ── Leg template builder ────────────────────────────────────────────── */
function buildLegHtml(n, data) {
    data = data || {};

    var isFirst = (n === 1);
    var legTypeOpts = LEG_TYPES_HTML || '<option value="-1">Select…</option>';

    /* Pre-select leg type if data has value */
    if (data.leg_type) {
        legTypeOpts = legTypeOpts.replace('value="' + data.leg_type + '"',
                                          'value="' + data.leg_type + '" selected');
    }

    var addRemoveBtn = isFirst
        ? '<button type="button" class="btn btn-sm btn-outline-primary" onclick="addLeg()" title="Add leg">+</button>'
        : '<button type="button" class="btn btn-sm btn-outline-danger" onclick="removeLeg(' + n + ')" title="Remove leg">−</button>';

    var fmtTime = function (t) {
        if (!t) return '';
        return t.includes(':') && t.split(':').length === 3 ? t.substring(0, t.lastIndexOf(':')) : t;
    };

    return (
        '<div class="leg-container border rounded p-3 mb-2" id="legContainer' + n + '">' +
        '  <div class="row g-2 align-items-end" id="legRow' + n + '">' +
        '    <div class="col-md-2 col-6">' +
        '      <label class="form-label fw-medium">Leg ' + n + ' — Type</label>' +
        '      <select class="form-select form-select-sm ltype" id="drpLegType' + n + '" name="drpLegType' + n + '">' +
               legTypeOpts +
        '      </select>' +
        '    </div>' +
        '    <div class="col-md-2 col-6">' +
        '      <label class="form-label">From</label>' +
        '      <input type="text" class="form-control form-control-sm tfrom" id="txFrom' + n + '" name="txFrom' + n + '" placeholder="ICAO/IATA" value="' + (data.from_location || '') + '">' +
        '    </div>' +
        '    <div class="col-md-2 col-6">' +
        '      <label class="form-label">To</label>' +
        '      <input type="text" class="form-control form-control-sm tTo" id="txTo' + n + '" name="txTo' + n + '" placeholder="ICAO/IATA" value="' + (data.to_location || '') + '">' +
        '    </div>' +
        '    <div class="col-md-1 col-6">' +
        '      <label class="form-label">Out</label>' +
        '      <input type="text" class="form-control form-control-sm time" id="tmOut' + n + '" name="tmOut' + n + '" placeholder="HH:MM" value="' + fmtTime(data.etd || '') + '" onchange="fnTimeDiff(' + n + ')">' +
        '    </div>' +
        '    <div class="col-md-1 col-6">' +
        '      <label class="form-label">In</label>' +
        '      <input type="text" class="form-control form-control-sm time" id="tmIn' + n + '" name="tmIn' + n + '" placeholder="HH:MM" value="' + fmtTime(data.eta || '') + '" onchange="fnTimeDiff(' + n + ')">' +
        '    </div>' +
        '    <div class="col-md-1 col-6" style="padding-bottom:4px">' +
        '      <label class="form-check form-check-inline mb-0 mt-3">' +
        '        <input class="form-check-input" type="checkbox" id="chNDay' + n + '" name="chNDay' + n + '"' + (data.landed_next_day == 1 ? ' checked' : '') + ' onchange="fnTimeDiff(' + n + ')">' +
        '        <span class="form-check-label small text-muted">Next Day</span>' +
        '      </label>' +
        '    </div>' +
        '    <div class="col-md-1 col-6">' +
        '      <label class="form-label">Block</label>' +
        '      <input type="text" class="form-control form-control-sm tblock" id="txBlock' + n + '" name="txBlock' + n + '" readonly placeholder="HH:MM" value="' + (data.block_time || '') + '">' +
        '    </div>' +
        '    <div class="col-auto d-flex align-items-end gap-1 pb-1">' +
        '      <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleWBSection(' + n + ')" title="Weight & Balance">' +
        '        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 20h10"/><path d="M12 4v4"/><path d="M5 8h14l-4 8h-6z"/></svg>' +
        '        W&amp;B' +
        '      </button>' +
        '      ' + addRemoveBtn +
        '    </div>' +
        '  </div>' +
        '  <div id="wbLeg' + n + '" class="mt-3 p-3 border rounded" style="display:none; background-color: var(--tblr-bg-surface-secondary);">' +
        '    <div class="row g-2">' +
        '      <div class="col-12 mb-1"><h5 class="mb-0 small fw-semibold text-muted text-uppercase">Weight &amp; Balance — Leg ' + n + '</h5></div>' +
        '      <div class="col-md-2 col-6"><label class="form-label small">MTOW</label><input type="number" class="form-control form-control-sm" id="maxTakeoffWeight' + n + '" name="maxTakeoffWeight' + n + '" value="' + (data.max_takeoff_weight || '') + '"></div>' +
        '      <div class="col-md-2 col-6"><label class="form-label small">Actual WT</label><input type="number" class="form-control form-control-sm" id="actualTakeoffWeight' + n + '" name="actualTakeoffWeight' + n + '" value="' + (data.actual_weight || '') + '"></div>' +
        '      <div class="col-md-2 col-6"><label class="form-label small">FWD CG Limit</label><input type="number" step="0.01" class="form-control form-control-sm" id="cgForwardLimit' + n + '" name="cgForwardLimit' + n + '" value="' + (data.fwd_cg_limit || '') + '"></div>' +
        '      <div class="col-md-2 col-6"><label class="form-label small">AFT CG Limit</label><input type="number" step="0.01" class="form-control form-control-sm" id="cgAftLimit' + n + '" name="cgAftLimit' + n + '" value="' + (data.aft_cg_limit || '') + '"></div>' +
        '      <div class="col-md-2 col-6"><label class="form-label small">Actual CG</label><input type="number" step="0.01" class="form-control form-control-sm" id="actualCgLocation' + n + '" name="actualCgLocation' + n + '" value="' + (data.actual_cg || '') + '"></div>' +
        '    </div>' +
        '  </div>' +
        '</div>'
    );
}

/* ── Add leg ────────────────────────────────────────────────────────── */
window.addLeg = function () {
    var n = $('.leg-container').length + 1;
    if (n >= 6) {
        Swal.fire({ icon: 'warning', title: 'Limit reached',
                    text: 'Maximum 5 legs per flight log.',
                    confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        return;
    }
    $('.leg-container:last').after(buildLegHtml(n, {}));
    maskTimeInputs();
    updateTotalCycles();
};

/* ── Remove leg ─────────────────────────────────────────────────────── */
window.removeLeg = function (n) {
    $('#legContainer' + n).remove();
    renumberLegs();
    updateTotalCycles();
};

/* ── Renumber legs after removal ────────────────────────────────────── */
function renumberLegs() {
    var idx = 1;
    $('.leg-container').each(function () {
        var old = this.id.replace('legContainer', '');
        if (idx != old) {
            $(this).find('*').each(function () {
                $.each(this.attributes, function () {
                    if (this.name === 'id' || this.name === 'name' || this.name === 'for') {
                        this.value = this.value.replace(new RegExp(old + '$'), idx);
                    }
                    if (this.name === 'onchange' || this.name === 'onclick') {
                        this.value = this.value.replace(new RegExp('\\(?' + old + '\\)?'), '(' + idx + ')');
                    }
                });
            });
            $(this).find('.leg-container > .row label:first-of-type').text('Leg ' + idx + ' — Type');
            $(this).find('.wb-section h5').text('Weight & Balance — Leg ' + idx);
            this.id = 'legContainer' + idx;
        }
        idx++;
    });
}

function updateTotalCycles() {
    $('#txTotalCycles').val($('.leg-container').length);
}

/* ── Show legs from schedule API response ───────────────────────────── */
function showLegs(legs) {
    var container = $('#legsContainer').empty();
    legs.forEach(function (leg, i) {
        var n = i + 1;
        container.append(buildLegHtml(n, leg));
        try { fnTimeDiff(n); } catch (e) {}
    });
    maskTimeInputs();
    updateTotalCycles();
}

/* ── Show legs from draft data ──────────────────────────────────────── */
function showLegsDraft(data) {
    var container = $('#legsContainer').empty();
    var n = 1;
    while (data['drpLegType' + n] !== undefined) {
        container.append(buildLegHtml(n, {
            leg_type:           data['drpLegType' + n],
            from_location:      data['txFrom'     + n],
            to_location:        data['txTo'       + n],
            etd:                data['tmOut'      + n],
            eta:                data['tmIn'       + n],
            landed_next_day:    data['chNDay'     + n] ? 1 : 0,
            block_time:         data['txBlock'    + n],
            max_takeoff_weight: data['maxTakeoffWeight' + n],
            actual_weight:      data['actualTakeoffWeight' + n],
            fwd_cg_limit:       data['cgForwardLimit' + n],
            aft_cg_limit:       data['cgAftLimit'     + n],
            actual_cg:          data['actualCgLocation' + n]
        }));
        try { fnTimeDiff(n); } catch (e) {}
        n++;
    }
    maskTimeInputs();
    updateTotalCycles();
}

/* ── Toggle Weight & Balance panel ─────────────────────────────────── */
window.toggleWBSection = function (n) {
    var $wb = $('#wbLeg' + n);
    $wb.toggle();
    if ($wb.is(':visible')) {
        setTimeout(function () {
            var el = document.getElementById('maxTakeoffWeight' + n);
            if (el) { el.scrollIntoView({ behavior: 'smooth', block: 'center' }); el.focus(); }
        }, 200);
    }
};

/* ── Hobbs input mask ───────────────────────────────────────────────── */
function applyHobbsMask() {
    $('#txStartMaint').mask('99999.9');
    $('#txEndMaint').mask('99999.9');
}

/* ── Validate maint times (only for HOBBS mode) ─────────────────────── */
function validateMaintTimes() {
    var mtype = $('#txMaintType').val();
    if (mtype !== 'HOBBS meter') return true;

    var start = parseFloat($('#txStartMaint').val());
    var end   = parseFloat($('#txEndMaint').val());
    if (isNaN(start) || start <= 0) {
        Swal.fire({ icon: 'warning', title: 'Required',
                    text: 'Start Maint (Hobbs) is required and must be > 0.',
                    confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        $('#txStartMaint').focus();
        return false;
    }
    if (isNaN(end) || end <= 0) {
        Swal.fire({ icon: 'warning', title: 'Required',
                    text: 'End Maint (Hobbs) is required and must be > 0.',
                    confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        $('#txEndMaint').focus();
        return false;
    }
    if (end <= start) {
        Swal.fire({ icon: 'warning', title: 'Invalid',
                    text: 'End Maint must be greater than Start Maint.',
                    confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        $('#txEndMaint').focus();
        return false;
    }
    return true;
}

/* ── Collect pilots JSON ────────────────────────────────────────────── */
function collectPilots() {
    var pilots = [];
    $('#tbPilots tbody tr').each(function () {
        var p = $('.drpPilot',       this).val();
        var c = $('.drCrewPosition', this).val();
        if (p && p !== '-1' && c && c !== '-1') {
            pilots.push({ pilot: p, cpos: c });
        }
    });
    return pilots;
}

/* ── Collect currencies JSON ────────────────────────────────────────── */
function collectCurrencies() {
    var pl = $('#tbPilots tbody tr:first .drpPilot').val();
    var currencies = [];
    $('#tbCurrency tbody tr').each(function () {
        var c = $('.drpCurrency',  this).val();
        var n = $('.drpNoOfTimes', this).val();
        if (c && c !== '-1' && n && n !== '-1') {
            currencies.push({ pilot: pl, currency: c, number: n });
        }
    });
    return currencies;
}

/* ── Trip Check status badge helper ────────────────────────────────── */
function setCheckBadge(statusId, insightId, status, insight, okLabel, failLabel) {
    var $st = $('#' + statusId);
    var $in = $('#' + insightId);
    $st.removeClass('bg-success-lt text-success bg-danger-lt text-danger bg-warning-lt text-warning bg-secondary-lt text-secondary');
    $in.text('');

    if (status === 'ok' || status === true) {
        $st.addClass('bg-success-lt text-success').text(okLabel);
        $in.text('—');
    } else if (status === 'overdue' || status === false) {
        $st.addClass('bg-danger-lt text-danger').text(failLabel);
        $in.text(insight || failLabel);
    } else {
        $st.addClass('bg-secondary-lt text-secondary').text('N/A');
        $in.text('—');
    }
}

/* ── VerifyLeg → calls VerifyLimits, shows Trip Check modal ────────── */
window.VerifyLeg = function () {
    /* Pilots */
    var pilots = collectPilots();
    if (!pilots.length) {
        Swal.fire({ icon: 'warning', title: 'Required',
                    text: 'Please select at least one pilot and crew position.',
                    confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        return;
    }
    $('#txPilotCPS').val(JSON.stringify(pilots));

    /* Hobbs validation */
    if (!validateMaintTimes()) return;

    /* Currencies */
    var currencies = collectCurrencies();
    $('#txCurrencies').val(JSON.stringify(currencies));

    /* Aircraft */
    if (!$('#drpAircraft').val() || $('#drpAircraft').val() === '-1') {
        Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select an aircraft.',
                    confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        return;
    }

    /* Date not future */
    var dateVal = $('#dtOutTime').val();
    if (dateVal && moment(dateVal, 'MM/DD/YYYY').isAfter(moment())) {
        Swal.fire({ icon: 'warning', title: 'Invalid Date',
                    text: 'Out date cannot be in the future.',
                    confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        return;
    }

    /* Leg type */
    if (!$('#drpLegType1').val() || $('#drpLegType1').val() === '-1') {
        Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select a leg type for Leg 1.',
                    confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        return;
    }

    /* From / To */
    if (!$('#txFrom1').val() || !$('#txTo1').val()) {
        Swal.fire({ icon: 'warning', title: 'Required', text: 'Please fill in From/To airports for Leg 1.',
                    confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        return;
    }

    /* Send to VerifyLimits */
    var frmData = {};
    $.each($('#frmAddLeg').serializeArray(), function (k, f) { frmData[f.name] = f.value; });

    loader(true);
    $.ajax({
        type: 'POST',
        url:  BASE_URL + 'Recording/VerifyLimits',
        data: frmData,
        success: function (resp) {
            loader(false);
            if (resp === 'No Data Sent') {
                Swal.fire({ icon: 'error', title: 'Error', text: resp,
                            confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
                return;
            }
            try {
                var parsed = JSON.parse(resp);
                var res    = parsed[0];
                var sched  = parsed[1];

                setCheckBadge('statusCurrency',       'insightCurrency',       res.Currency,        res.CurrencyInsight,        'Current',     'Overdue');
                setCheckBadge('statusTraining',        'insightTraining',        res.Medical,         res.MedicalInsight,         'Qualified',   'Overdue');
                setCheckBadge('statusMaintenanceNew', 'insightMaintenanceNew', res.MaintenanceNew,  res.MaintenanceNewInsight,  'Clear',       'Due');

                /* Flight & Duty */
                var limitsOk = res.Check === true && res.hourlimit !== false;
                setCheckBadge('statusLimits', 'insightLimits',
                    limitsOk ? 'ok' : 'overdue',
                    res.LegalityDetails || 'Flight or duty time limits exceeded',
                    'Clear', 'Not Legal');

                /* Schedule conflict */
                var schedOk = sched && sched.available === true;
                setCheckBadge('statusSchedule', 'insightSchedule',
                    schedOk ? 'ok' : 'overdue',
                    'Pilot already scheduled at this time',
                    'No Conflict', 'Conflict');

                /* Block OK button if maintenance blocks the flight */
                var blocked = res.MaintenanceNewHasBlock === true;
                var $ok     = $('#btnTripCheckOk');
                $ok.prop('disabled', blocked)
                   .toggleClass('btn-success', !blocked)
                   .toggleClass('btn-secondary', blocked)
                   .attr('title', blocked ? 'Maintenance inspection(s) with BLOCK impact are due' : '');

                /* Show Trip Check modal via hidden trigger (reliable across BS5 bundles) */
                document.getElementById('btnTriggerVerifyModal').click();

            } catch (ex) {
                Swal.fire({ icon: 'error', title: 'Error', text: resp || 'Unexpected error.',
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

/* ── Trip Check OK → SaveLeg ────────────────────────────────────────── */
/* data-bs-dismiss="modal" on the button handles closing automatically */
$('#btnTripCheckOk').on('click', function () {
    if ($(this).prop('disabled')) return;
    SaveLeg();
});

/* ── SaveLeg → POST SaveNewLeg ──────────────────────────────────────── */
function SaveLeg() {
    /* Re-validate */
    var pilots = collectPilots();
    if (!pilots.length) return;
    $('#txPilotCPS').val(JSON.stringify(pilots));

    var currencies = collectCurrencies();
    $('#txCurrencies').val(JSON.stringify(currencies));

    if (!$('#drpAircraft').val() || $('#drpAircraft').val() === '-1') return;
    if (!$('#drpLegType1').val() || $('#drpLegType1').val() === '-1') return;
    if (!$('#txFrom1').val() || !$('#txTo1').val()) return;

    var formData = new FormData();
    $.each($('#frmAddLeg').serializeArray(), function (i, f) { formData.append(f.name, f.value); });

    /* Attach files */
    $('#tbAddTripPaper tbody tr').each(function () {
        var fileInput = $('.file1', this)[0];
        if (fileInput && fileInput.files.length > 0) {
            formData.append('trip_files[]',  fileInput.files[0]);
            formData.append('trip_titles[]', $('.txtAddTitle', this).val() || '');
        }
    });

    /* Ensure JSON fields are in FormData */
    formData.set('txPilotCPS',   $('#txPilotCPS').val());
    formData.set('txCurrencies', $('#txCurrencies').val());

    loader(true);
    $.ajax({
        type:        'POST',
        url:         BASE_URL + 'Recording/SaveNewLeg',
        data:        formData,
        processData: false,
        contentType: false,
        success: function (resp) {
            loader(false);
            try {
                var res = JSON.parse(resp);
                if (res.Check === true) {
                    Swal.fire({
                        icon: 'success', title: 'Saved', text: res.Message,
                        confirmButtonColor: 'var(--tblr-primary,#206bc4)'
                    }).then(function () {
                        if (SCHID !== '') {
                            window.location.href = BASE_URL + 'MyAccount/FlightScheduleLogBook';
                        } else {
                            window.location.href = BASE_URL + 'MyAccount';
                        }
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: res.Message,
                                confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
                }
            } catch (ex) {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Unexpected server response.',
                            confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        },
        error: function () {
            loader(false);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Save request failed.',
                        confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        }
    });
}

/* ── Save draft ─────────────────────────────────────────────────────── */
$(document).on('click', '#btnSaveDraft', function () {
    var currencies = collectCurrencies();
    $('#txCurrencies').val(JSON.stringify(currencies));
    var formData = $('#frmAddLeg').serializeArray();
    formData.push({ name: 'save_as_draft', value: true });

    loader(true);
    $.ajax({
        url:      SITE_URL + 'recording/save_draft',
        type:     'POST',
        data:     formData,
        dataType: 'json',
        success: function (res) {
            loader(false);
            if (res && res.status === 'success') {
                Swal.fire({ icon: 'success', title: 'Draft Saved',
                            text: 'Your draft has been saved.',
                            confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            } else {
                Swal.fire({ icon: 'error', title: 'Error',
                            text: (res && res.message) || 'Could not save draft.',
                            confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        },
        error: function () {
            loader(false);
            Swal.fire({ icon: 'error', title: 'Error', text: 'Draft save failed.',
                        confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
        }
    });
});

/* ── Document rows: + / − ───────────────────────────────────────────── */
$(document).on('click', '.btnAddRow', function () {
    var n = $('#tbAddTripPaper tbody tr').length + 1;
    $('#tbAddTripPaper tbody').append(
        '<tr id="R' + n + '">' +
        '  <td><input type="text" name="txtAddTitle[]" class="form-control form-control-sm txtAddTitle" placeholder="Document title"></td>' +
        '  <td><input type="file"  name="file1[]"      class="form-control form-control-sm file1"></td>' +
        '  <td><button type="button" class="btn btn-sm btn-outline-danger btnRemoveRow">−</button></td>' +
        '</tr>'
    );
});
$(document).on('click', '.btnRemoveRow', function () {
    $(this).closest('tr').remove();
});

/* ── Init on DOM ready ──────────────────────────────────────────────── */
$(document).ready(function () {

    /* Mask Hobbs inputs */
    applyHobbsMask();

    /* Mask time inputs on Leg 1 */
    maskTimeInputs();

    /* Default leg type index = 2 (index 0 = "Select", 1 = first option) */
    /* Preserve pre-filled values; only set default if empty */
    if (!$('#drpLegType1').val() || $('#drpLegType1').val() === '-1') {
        $('#drpLegType1').prop('selectedIndex', 1);
    }

    /* Pilot type: hide dropdown for pilots (actype 2), show name */
    if (ACTYPE == 2) {
        $('#dropPilot').hide();
        $('#textPilot').show();
    }

    /* First pilot change → reload currencies */
    $('#tbPilots tbody tr:first').on('change', '.drpPilot', function () {
        firstPilotChanged($(this).val());
    });

    /* Pre-fill from PHP variables */
    var prePilot = <?php echo json_encode($pilot); ?>;
    var preCpos  = <?php echo json_encode($cpos); ?>;
    var preAirc  = <?php echo json_encode($airc); ?>;

    if (prePilot) { $('.drpPilot').val(prePilot).trigger('change'); }
    if (preCpos)  { $('.drCrewPosition').val(preCpos); }
    if (preAirc)  { $('#drpAircraft').val(preAirc).trigger('change'); }

    /* Load legs */
    if (SCHID !== '') {
        if (DRAFT_STATUS && DRAFT_DATA) {
            showLegsDraft(DRAFT_DATA);
        } else {
            $.ajax({
                url:      SITE_URL + '/MyAccount/getScheduleLegsJson/' + SCHID,
                type:     'GET',
                dataType: 'json',
                success: function (resp) {
                    if (resp && resp.length > 0) {
                        showLegs(resp);
                    }
                    /* else: keep default Leg 1 in HTML */
                },
                error: function () { /* keep default Leg 1 */ }
            });
        }
    }
});

})(); /* end IIFE */
</script>

<style>
/* ── Leg compact density ─────────────────────────────────────────────── */
@media (min-width: 768px) {
    .leg-container .form-label { font-size: 0.75rem; margin-bottom: 2px; }
    .leg-container .form-control-sm,
    .leg-container .form-select-sm { font-size: 0.8rem; }
    .leg-container .form-check-label { font-size: 0.72rem; }
}
/* Suppress number input spinners on W&B fields */
input[id^="maxTakeoffWeight"], input[id^="actualTakeoffWeight"],
input[id^="cgForwardLimit"],   input[id^="cgAftLimit"],
input[id^="actualCgLocation"] {
    -moz-appearance: textfield;
}
input[id^="maxTakeoffWeight"]::-webkit-inner-spin-button,
input[id^="actualTakeoffWeight"]::-webkit-inner-spin-button,
input[id^="cgForwardLimit"]::-webkit-inner-spin-button,
input[id^="cgAftLimit"]::-webkit-inner-spin-button,
input[id^="actualCgLocation"]::-webkit-inner-spin-button { -webkit-appearance: none; }
</style>
