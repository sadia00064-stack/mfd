<?php
/* ── Pre-fill variables ────────────────────────────────────────────────── */
$from = $dest = $cphone = $note = '';
$id = $shid = $legid = '';
$isReturn = 0;
$pnote = '';
$_customer = '';
$chbLeadPsg = 1;

if (isset($Flight)) {
    $from      = $Flight->depart;
    $_customer = $Flight->customer;
    $dest      = $Flight->destination;
    $cphone    = $Flight->captainphone;
    $note      = $Flight->notes;
    $pnote     = $Flight->pnotes;
    $id        = $Flight->id;
    $isReturn  = 1;
}
if (isset($_GET['TripID']) && !(isset($_GET['SFID']))) {
    $dest = $Flight->depart;
    $from = $Flight->destination;
}

$leaving  = '';
$arrival  = '';
$pemail   = '';
$npass    = '';
$pass     = '';
$cargo    = '';
$_tripLegs = '';
$tLeaving = '';
$tArrival = '';
$isScheduled = 0;

$lPassengerName   = '';
$lPassengerWeight = '';
$lPassengerNumber = '';
$lBagWeight       = '';
$lNumber          = '';

if (isset($sfid)) {
    $shid       = $sfid;
    $legid      = $LegID;
    $isScheduled = 1;
    $chbLeadPsg  = $Flight->chbLeadPsg;
    $leaving1    = $Flight->leavingat;
    $leaving     = date('m/d/Y', strtotime($leaving1));
    $tLeaving    = date('H:i',   strtotime($leaving1));
    $arrival     = $Flight->eta;
    $tArrival    = date('H:i',   strtotime($arrival));
    $pemail      = $Flight->emailto;
    $npass       = $Flight->noofpassengers;

    if (sizeof($Cargos) > 0)    $cargo     = json_encode($Cargos,    JSON_HEX_APOS);
    if (sizeof($TripLegs) > 0)  $_tripLegs = json_encode($TripLegs,  JSON_HEX_APOS);

    foreach ($Passengers as $p) {
        if ($p['IsLead'] == '1') {
            $lPassengerName   = $p['PassengerName'];
            $lPassengerWeight = $p['PassengerWeight'];
            $lBagWeight       = $p['BagWeight'];
            $lNumber          = $p['Number'];
        }
    }
    if (sizeof($Passengers) > 0) $pass = json_encode($Passengers, JSON_HEX_APOS);
} else {
    $sfid = -1;
}
?>

<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-ui@1.14.1/dist/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.30.1/moment.min.js"></script>

<style>
/* ── Select2 single-select: match Tabler form-control ── */
.select2-container--default .select2-selection--single {
    height: calc(1.4285714em + 0.875rem + calc(var(--tblr-border-width) * 2));
    padding: 0.4375rem 0.75rem;
    font-size: var(--tblr-body-font-size, .875rem);
    line-height: 1.4285714;
    border: var(--tblr-border-width, 1px) solid var(--tblr-border-color, #dadcde);
    border-radius: var(--tblr-border-radius, 0.375rem);
    background-color: var(--tblr-bg-forms, #fff);
    color: var(--tblr-body-color);
    transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 1.4285714;
    padding-left: 0;
    color: var(--tblr-body-color);
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 100%;
    right: 8px;
}
.select2-container--default.select2-container--focus .select2-selection--single,
.select2-container--default.select2-container--open .select2-selection--single {
    border-color: var(--tblr-primary, #206bc4);
    box-shadow: 0 0 0 0.25rem rgba(32, 107, 196, 0.25);
    outline: none;
}
/* Dark mode single-select */
html[data-bs-theme="dark"] .select2-container--default .select2-selection--single {
    background-color: var(--tblr-bg-forms, #1a2332);
    border-color: var(--tblr-border-color, #2c3a4b);
    color: var(--tblr-body-color, #f8fafc);
}
html[data-bs-theme="dark"] .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: var(--tblr-body-color, #f8fafc);
}
html[data-bs-theme="dark"] .select2-container--default .select2-selection--single .select2-selection__arrow b {
    border-color: var(--tblr-body-color, #f8fafc) transparent transparent transparent;
}
/* jQuery UI autocomplete — base styles (no UI CSS loaded) */
.ui-autocomplete {
    position: absolute;
    z-index: 9999;
    list-style: none;
    margin: 2px 0 0;
    padding: 4px 0;
    background-color: var(--tblr-bg-surface, #fff);
    border: 1px solid var(--tblr-border-color, #dadcde);
    border-radius: var(--tblr-border-radius, 0.375rem);
    box-shadow: 0 4px 16px rgba(0,0,0,.12);
    min-width: 200px;
    max-height: 220px;
    overflow-y: auto;
    overflow-x: hidden;
}
.ui-menu-item-wrapper {
    display: block;
    padding: 6px 12px;
    font-size: var(--tblr-body-font-size, .875rem);
    color: var(--tblr-body-color);
    cursor: pointer;
    white-space: nowrap;
}
.ui-menu-item-wrapper.ui-state-active,
.ui-menu-item-wrapper:hover {
    background-color: var(--tblr-primary, #206bc4);
    color: #fff;
    border-radius: calc(var(--tblr-border-radius, 0.375rem) - 2px);
}
/* Dark mode */
html[data-bs-theme="dark"] .ui-autocomplete {
    background-color: var(--tblr-bg-surface, #1e2a3a);
    border-color: var(--tblr-border-color, #2c3a4b);
}
html[data-bs-theme="dark"] .ui-menu-item-wrapper {
    color: var(--tblr-body-color, #f8fafc);
}
</style>

<!-- ── Hidden modal triggers ────────────────────────────────────────────── -->
<button type="button" id="btnTriggerTripCheck" class="d-none"
        data-bs-toggle="modal" data-bs-target="#mdTripCheck"></button>
<button type="button" id="btnTriggerMdEdit" class="d-none"
        data-bs-toggle="modal" data-bs-target="#mdEdit"></button>

<!-- ── Modal: Add Customer/Passenger (dynamic AJAX content) ─────────────── -->
<div class="modal fade" id="mdEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"></div>
</div>

<div class="container-xl">
    <div class="page-header d-print-none">
        <div class="row align-items-center">
            <div class="col">
                <?php if (!empty($breadcrumbs)): ?>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <?php foreach ($breadcrumbs as $i => $crumb): ?>
                                <?php if ($i < count($breadcrumbs) - 1): ?>
                                    <li class="breadcrumb-item">
                                        <?php if (!empty($crumb['url'])): ?><a href="<?= base_url($crumb['url']) ?>"><?= htmlspecialchars($crumb['label']) ?></a>
                                        <?php else: ?><?= htmlspecialchars($crumb['label']) ?>
                                        <?php endif; ?>
                                    </li>
                                <?php else: ?>
                                    <li class="breadcrumb-item active"><?= htmlspecialchars($crumb['label']) ?></li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                <?php endif; ?>
                <h2 class="page-title">Flight Itinerary</h2>
            </div>
        </div>
    </div>

    <form method="post" action="" id="frmAddTrip" name="frmAddTrip">
        <!-- Hidden fields -->
        <input type="hidden" id="txAddPassengerJson" name="txAddPassengerJson">
        <input type="hidden" id="txAddCargoJson"     name="txAddCargoJson">
        <input type="hidden" id="txAddLegsJson"      name="txAddLegsJson">
        <input type="hidden" id="txCaptainMail"      name="txCaptainMail">
        <input type="hidden" id="isReturn"           name="isReturn">
        <input type="hidden" id="isScheduled"        name="isScheduled">
        <input type="hidden" id="isReturnFlight"     name="isReturnFlight" value="<?= $isReturn == 1 ? 'Yes' : 'No' ?>">
        <input type="hidden" id="txID"               name="txID"           value="<?= $legid ?>">
        <input type="hidden" id="txScheduleID"       name="txScheduleID"   value="<?= $shid ?>">
        <!-- Lead hidden fields -->
        <input type="hidden" id="txLeadPEmail"   name="txLeadPEmail"  value="<?= htmlspecialchars($pemail) ?>">
        <input type="hidden" id="txLeadPWeight"  name="txLeadPWeight" value="<?= htmlspecialchars($lPassengerWeight) ?>">
        <input type="hidden" id="txLeadPNumber"  name="txLeadPhone"   value="<?= htmlspecialchars($lNumber) ?>">
        <input type="hidden" id="txPassengers"   name="txPassengers"  value="<?= htmlspecialchars($npass) ?>">
        <input type="hidden" id="txCPhone"       name="txCPhone"      value="<?= htmlspecialchars($cphone) ?>">

        <!-- ── 1. Customer ────────────────────────────────────────────────── -->
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Customer</h3>
            </div>
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-6">
                        <label class="form-label">Company or Lead Passenger Name</label>
                        <select name="txLeadPName" id="txLeadPName" style="width:100%">
                            <?php if ($lPassengerName != ''): ?>
                                <option value="<?= htmlspecialchars($lPassengerName) ?>"><?= htmlspecialchars($lPassengerName) ?></option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end pb-1">
                        <label class="form-check mb-0">
                            <input type="checkbox" class="form-check-input" id="chbTentative" name="chbTentative">
                            <span class="form-check-label text-muted">Tentative Booking?</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── 2. Passengers & Cargo ──────────────────────────────────────── -->
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Passengers &amp; Cargo</h3>
            </div>
            <div class="card-body">
                <!-- Lead passenger row -->
                <div class="d-flex flex-wrap align-items-center gap-4 mb-3 pb-3 border-bottom">
                    <label class="form-check mb-0">
                        <input type="checkbox" class="form-check-input" id="chbLeadPsg" name="chbLeadPsg" value="1"
                            <?= (!isset($chbLeadPsg) || $chbLeadPsg == 1) ? 'checked' : '' ?>>
                        <span class="form-check-label">Lead Passenger On Board?</span>
                    </label>
                    <div class="divLeadpsg d-flex align-items-center gap-2">
                        <label class="form-label mb-0 text-muted small text-nowrap">Bag Weight</label>
                        <input type="number" class="form-control form-control-sm" id="txLeadBagWeight"
                               name="txLeadBagWeight" style="width:90px"
                               value="<?= htmlspecialchars($lBagWeight ?? '') ?>">
                    </div>
                    <label class="form-check mb-0 divLeadpsg">
                        <input type="checkbox" class="form-check-input" id="chToLead" name="chToLead" checked>
                        <span class="form-check-label">
                            Send confirmation to
                            <span class="text-blue ms-1 fw-normal" id="lblLeadEmail"><?= htmlspecialchars($pemail ?? '') ?></span>
                        </span>
                    </label>
                </div>

                <!-- Additional Passengers -->
                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <h4 class="mb-0 me-2">Additional Passengers</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm" id="tbAddPassenger">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Weight</th>
                                    <th>Bag Weight</th>
                                    <th style="width:60px"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="R1">
                                    <td>
                                        <input name="txtAddPassengerName[]" type="text"
                                               class="form-control form-control-sm txtAddPassengerName1" autocomplete="off">
                                    </td>
                                    <td>
                                        <input name="txtAddPassengerEmail[]" type="text"
                                               class="form-control form-control-sm txtAddPassengerEmail" autocomplete="off">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm txtAddPassengerWeight">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm txtAddBagWeight">
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary btnPassenger">+</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Cargo -->
                <div>
                    <h4 class="mb-2">Cargo</h4>
                    <div class="table-responsive">
                        <table class="table table-sm" id="tbAddCargo">
                            <thead>
                                <tr>
                                    <th>Description</th>
                                    <th>Weight</th>
                                    <th style="width:60px"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="C1">
                                    <td>
                                        <input name="txtAddCargoName[]" type="text"
                                               class="form-control form-control-sm txtAddCargoName" autocomplete="off">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control form-control-sm txtAddCargoWeight">
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary btnCargo">+</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── 3. Aircraft ────────────────────────────────────────────────── -->
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Aircraft</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5">
                        <label class="form-label">Aircraft <span class="text-danger">*</span></label>
                        <?= $Aircrafts ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── 4. Trip / Legs ─────────────────────────────────────────────── -->
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Trip</h3>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Departure Date <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="dtLeaving" name="dtLeaving"
                               value="<?= htmlspecialchars($leaving) ?>" placeholder="MM/DD/YYYY">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm" id="tbAddLeg">
                        <thead>
                            <tr>
                                <th style="width:120px">Leg</th>
                                <th>From</th>
                                <th>To</th>
                                <th style="width:120px">ETD</th>
                                <th style="width:150px">ETA</th>
                                <th style="width:60px"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr id="Rleg">
                                <td>
                                    <select class="form-select form-select-sm ltype" id="drpLegType1" name="drpLegType1">
                                        <?= $LegTypes ?>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm tfrom"
                                           id="txLeaveFrom" name="txFrom[]">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm tto"
                                           id="txDestination" name="txTo[]">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm timepicker time etd"
                                           id="timeLeaving" name="etd[]" placeholder="HH:MM" maxlength="5">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm timepicker time eta"
                                           id="timeArrival" name="eta[]" placeholder="HH:MM" maxlength="5">
                                    <div class="form-check mt-1">
                                        <input type="checkbox" class="form-check-input" id="chNDay1" name="chNDay1">
                                        <label class="form-check-label small" for="chNDay1">Next Day</label>
                                    </div>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary btnLeg">+</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ── 5. Pilot ───────────────────────────────────────────────────── -->
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Pilot</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5">
                        <label class="form-label">Captain <span class="text-danger">*</span></label>
                        <?= $Captains ?>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Additional Crew</label>
                        <?= $AddCrews ?>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-10">
                        <span class="text-muted small">Send info to:
                            <span class="text-blue ms-1" id="lblCaptainEmail"></span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── 6. Notes ───────────────────────────────────────────────────── -->
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">Notes</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Special Requests <span class="text-muted small">(internal use only)</span></label>
                        <textarea id="txSpecialRequest" name="txSpecialRequest" class="form-control" rows="3"><?= htmlspecialchars($note) ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Passenger Pickup Location &amp; Notes</label>
                        <textarea id="txPassengerNotes" name="txPassengerNotes" class="form-control" rows="3"><?= htmlspecialchars($pnote) ?></textarea>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-12">
                        <label class="form-check">
                            <input type="checkbox" class="form-check-input" id="chToCaptain" name="chToCaptain" checked>
                            <span class="form-check-label">Send this information to Captain at:
                                <span class="text-blue ms-1 fw-normal" id="lblCaptainEmailNotes"></span>
                            </span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Action Buttons ─────────────────────────────────────────────── -->
        <div class="row mb-4">
            <div class="col-md-4">
                <button type="button" class="btn btn-primary w-100" onclick="VerifyTrip()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                         stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <polyline points="9 11 12 14 20 6"/>
                        <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"/>
                    </svg>
                    Trip Check &amp; Save
                </button>
            </div>
            <div class="col-md-4" id="dvScheduleBtn">
                <button type="button" class="btn btn-success w-100" onclick="VerifyTrip(1)">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                         stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <rect x="4" y="5" width="16" height="16" rx="2"/>
                        <line x1="16" y1="3" x2="16" y2="7"/>
                        <line x1="8" y1="3" x2="8" y2="7"/>
                        <line x1="4" y1="11" x2="20" y2="11"/>
                        <line x1="11" y1="15" x2="12" y2="15"/>
                        <line x1="12" y1="15" x2="12" y2="18"/>
                    </svg>
                    Save &amp; Schedule Return
                </button>
            </div>
            <div class="col-md-4">
                <a class="btn btn-outline-secondary w-100"
                   href="<?= base_url() ?>MyAccount/FlightScheduleLogBook">Cancel</a>
            </div>
        </div>
    </form>
</div>

<!-- ── Trip Check Modal ───────────────────────────────────────────────────── -->
<div class="modal modal-blur fade" id="mdTripCheck" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-primary" width="24" height="24"
                         viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <polyline points="9 11 12 14 20 6"/>
                        <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"/>
                    </svg>
                    Trip Check
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th style="width:25%">Item</th>
                            <th style="width:30%">Status</th>
                            <th>Insight</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Currency</td>
                            <td id="statusCurrency"><span class="badge bg-success-lt text-success">Current</span></td>
                            <td class="text-muted small" id="insightCurrency">—</td>
                        </tr>
                        <tr>
                            <td>Training</td>
                            <td id="statusTraining"><span class="badge bg-success-lt text-success">Qualified</span></td>
                            <td class="text-muted small" id="insightTraining">—</td>
                        </tr>
                        <tr>
                            <td>Flight &amp; Duty</td>
                            <td id="statusLimits"><span class="badge bg-success-lt text-success">Clear</span></td>
                            <td class="text-muted small" id="insightLimits">—</td>
                        </tr>
                        <tr>
                            <td>Maintenance</td>
                            <td id="statusMaintenanceNew"><span class="badge bg-success-lt text-success">Clear</span></td>
                            <td class="text-muted small" id="insightMaintenanceNew">—</td>
                        </tr>
                        <tr>
                            <td>Schedule</td>
                            <td id="statusSchedule"><span class="badge bg-success-lt text-success">No Conflict</span></td>
                            <td class="text-muted small" id="insightSchedule">—</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="btnSaveTrip" class="btn btn-success btnsavetrip"
                        data-bs-dismiss="modal" onclick="SaveTrip()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                         viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"/>
                        <polyline points="14 4 14 8 6 8"/>
                        <circle cx="12" cy="15" r="2"/>
                    </svg>
                    Save Trip
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    /* ── PHP → JS variables ───────────────────────────────────────────── */
    var actype     = <?= (int) $_SESSION['AccountObject']['accounttype'] ?>;
    var isRet      = <?= (int) $isReturn ?>;
    var shced      = <?= (int) $isScheduled ?>;
    var sfid       = <?= (int) $sfid ?>;
    var phpFrom    = <?= json_encode($from) ?>;
    var phpDest    = <?= json_encode($dest) ?>;
    var phpTLeaving = <?= json_encode($tLeaving) ?>;
    var phpTArrival = <?= json_encode($tArrival) ?>;

    /* ── Flatpickr date picker ────────────────────────────────────────── */
    flatpickr('#dtLeaving', {
        dateFormat: 'm/d/Y',
        allowInput: true,
        defaultDate: <?= $leaving ? json_encode($leaving) : 'new Date()' ?>
    });

    /* ── Time mask (HH:MM) ────────────────────────────────────────────── */
    function applyTimeMask(el) {
        $(el).off('input.timemask').on('input.timemask', function () {
            var v = this.value.replace(/[^0-9]/g, '');
            if (v.length >= 3) v = v.substring(0, 2) + ':' + v.substring(2, 4);
            this.value = v;
        });
    }

    $(document).on('focus', '.timepicker', function () {
        applyTimeMask(this);
    });

    /* ── Aircraft → auto-fill leg type ───────────────────────────────── */
    $(document).on('change', '#drpAircrafts', function () {
        var legType = $(this).find('option:selected').data('legtype');
        $('select[id^="drpLegType"]').each(function () {
            $(this).val(legType).trigger('change');
        });
    });

    /* ── Lead passenger on board toggle ──────────────────────────────── */
    $('#chbLeadPsg').on('change', function () {
        if ($(this).is(':checked')) {
            $('.divLeadpsg').show();
        } else {
            $('.divLeadpsg').hide();
        }
    }).trigger('change');

    /* ── Captain changed ──────────────────────────────────────────────── */
    window.captainChanged = function (obj) {
        var em = obj.find(':selected').data('email');
        $('#lblCaptainEmail').text(em || '');
        $('#lblCaptainEmailNotes').text(em || '');
        $('#txCaptainMail').val(em || '');
    };

    // Initial email set on page load
    (function () {
        var em = $('#drpCaptains').find(':selected').data('email');
        $('#lblCaptainEmail').text(em || '');
        $('#lblCaptainEmailNotes').text(em || '');
        $('#txCaptainMail').val(em || '');
    }());

    /* ── Captain / Crew mutual exclusion ─────────────────────────────── */
    (function () {
        var $cap  = $('#drpCaptains');
        var $crew = $('#drpAddCrews');

        function syncDropdowns() {
            var capVal  = $cap.val();
            var crewVal = $crew.val();

            $('option', $cap).prop('disabled', false);
            $('option', $crew).prop('disabled', false);

            if (capVal && capVal === crewVal) {
                alert('Error: Same person cannot be both Captain and Crew!');
                $crew.val('');
                return;
            }
            if (capVal)  $crew.find('option[value="' + capVal  + '"]').prop('disabled', true);
            if (crewVal) $cap.find('option[value="'  + crewVal + '"]').prop('disabled', true);
        }

        $cap.add($crew).on('change', syncDropdowns);
    }());

    /* ── Leg add / remove ─────────────────────────────────────────────── */
    var legCount = 1;

    $(document).on('click', '.btnLeg', function () {
        legCount++;
        var newRow = $('#Rleg').clone();
        newRow.attr('id', 'C' + legCount);
        newRow.find('.leg-number').text(legCount);
        newRow.find('input[type="text"], select').val('');
        newRow.find('input[type="checkbox"]').prop('checked', false);
        newRow.find('select').removeAttr('id'); // avoid duplicate ids on cloned rows
        newRow.find('.timepicker').each(function () { applyTimeMask(this); });
        newRow.find('.btnLeg')
              .removeClass('btnLeg btn-outline-primary')
              .addClass('remove-row btn-outline-danger')
              .text('-');
        $('#tbAddLeg tbody').append(newRow);
    });

    $(document).on('click', '.remove-row', function () {
        $(this).closest('tr').remove();
        legCount--;
    });

    /* ── Passenger row add / remove ──────────────────────────────────── */
    $('body').on('click', '.btnPassenger', function () {
        if ($(this).text() === '-') {
            $(this).closest('tr').remove();
        } else {
            var trHtml = $('#tbAddPassenger tbody tr:first').prop('outerHTML');
            var $newRow = $(trHtml);
            $newRow.removeAttr('id');
            $newRow.find('input').val('');
            $newRow.find('.btnPassenger').text('-').removeClass('btn-outline-primary').addClass('btn-outline-danger');
            $('#tbAddPassenger tbody').append($newRow);
            initAutoComplete();
        }
    });

    /* ── Cargo row add / remove ───────────────────────────────────────── */
    $('body').on('click', '.btnCargo', function () {
        if ($(this).text() === '-') {
            $(this).closest('tr').remove();
        } else {
            var trHtml = $('#tbAddCargo tbody tr:first').prop('outerHTML');
            var $newRow = $(trHtml);
            $newRow.removeAttr('id');
            $newRow.find('input').val('');
            $newRow.find('.btnCargo').text('-').removeClass('btn-outline-primary').addClass('btn-outline-danger');
            $('#tbAddCargo tbody').append($newRow);
        }
    });

    /* ── Select2: Lead Passenger ─────────────────────────────────────── */
    var dropdownCount = 0;

    $('#txLeadPName').select2({
        dropdownCssClass: 'custom-dropdown1',
        placeholder: 'Search passenger or customer…',
        allowClear: true,
        width: '100%',
        minimumInputLength: 1,
        ajax: {
            url: '<?= site_url() ?>MyAccount/suggestions',
            dataType: 'json',
            type: 'GET',
            delay: 50,
            data: function (params) { return { term: params.term }; },
            processResults: function (data) {
                return {
                    results: $.map(data.results, function (item) {
                        return { id: item.text, text: item.text, email: item.email, phone: item.phone, weight: item.weight };
                    })
                };
            }
        }
    }).on('select2:select', function (e) {
        var d = e.params.data;
        $('#txLeadPNumber').val(d.phone  || '');
        $('#txLeadPEmail').val(d.email   || '');
        $('#txLeadPWeight').val(d.weight || '');
        $('#lblLeadEmail').text(d.email  || '');
    }).on('select2:open', function () {
        dropdownCount++;
        if (dropdownCount < 9) {
            setTimeout(function () {
                if (!$('.add-option').length) {
                    $('.select2-dropdown').append(
                        '<div class="add-option" style="padding:6px 8px;border-top:1px solid #ddd;">' +
                        '<span class="add-option-clk" style="color:#206bc4;cursor:pointer;">+ Add Passenger</span>' +
                        '</div>'
                    );
                }
            }, 0);
        }
    });

    // Pre-fill lead passenger from schedule
    <?php if ($lPassengerName != ''): ?>
    (function () {
        var name = <?= json_encode($lPassengerName) ?>;
        if (name) {
            var opt = new Option(name, name, true, true);
            $('#txLeadPName').append(opt).trigger('change');
        }
    }());
    <?php endif; ?>

    /* ── Select2: Additional Passenger autocomplete ───────────────────── */
    function initAutoComplete() {
        $('.txtAddPassengerName1').not('.autocomplete-init').each(function () {
            $(this).addClass('autocomplete-init').autocomplete({
                source: function (request, response) {
                    $.ajax({
                        url: '<?= base_url() ?>MyAccount/getPassengerSuggestion',
                        method: 'GET',
                        data: { query: request.term },
                        success: function (data) {
                            response($.map(JSON.parse(data), function (item) {
                                return { label: item.name, value: item.name, weight: item.weight, bagweight: item.bagweight };
                            }));
                        }
                    });
                },
                minLength: 2,
                select: function (event, ui) {
                    var $row = $(this).closest('tr');
                    $('.txtAddPassengerWeight', $row).val(ui.item.weight);
                    $('.txtAddBagWeight',       $row).val(ui.item.bagweight);
                }
            });
        });
    }

    /* ── "+ Add Passenger" click in Select2 dropdown ──────────────────── */
    $(document).on('click', '.add-option-clk', function () {
        $('#loaderwrapper').show();
        $.ajax({
            type: 'POST',
            url: '<?= site_url() ?>MyAccount/AddCustomer?close=1&b=2',
            success: function (response) {
                $('#loaderwrapper').hide();
                $('#txLeadPName').select2('close');
                $('#mdEdit').html(response);
                document.getElementById('btnTriggerMdEdit').click();
            },
            error: function () { $('#loaderwrapper').hide(); }
        });
    });

    /* ── Lead email label sync ────────────────────────────────────────── */
    $(document).on('change', '#txLeadPEmail', function () {
        $('#lblLeadEmail').text(this.value);
    });

    /* ── Schedule mode: set date, lock captain, parse pax/cargo/legs ─── */
    if (sfid !== -1) {
        flatpickr('#dtLeaving', {
            dateFormat: 'm/d/Y',
            allowInput: true,
            defaultDate: <?= $leaving ? json_encode($leaving) : 'null' ?>
        });

        $('#drpCaptains').attr('readonly', true);
        $('#drpCaptains option:not(:selected)').attr('disabled', true);

        parsePassengers(<?= json_encode($pass) ?>);
        parseCargos(<?= json_encode($cargo) ?>);
        parseTripLegs(<?= json_encode($_tripLegs) ?>);
        $('#txPassengers').val('<?= $npass ?>');
    }

    // Set departure date from ?date= param if provided
    <?php if (isset($_GET['date'])): ?>
    flatpickr('#dtLeaving', {
        dateFormat: 'm/d/Y',
        allowInput: true,
        defaultDate: moment('<?= $_GET['date'] ?>').format('MM/DD/YYYY')
    });
    <?php endif; ?>

    // Hide "Save & Schedule Return" in return-flight mode
    if (isRet === 1) {
        $('#dvScheduleBtn').hide();
    }

    /* ── Parse helpers (schedule / edit prefill) ─────────────────────── */
    function parsePassengers(pass) {
        var passengers = [];
        try { passengers = pass ? JSON.parse(pass) : []; } catch (e) { passengers = []; }

        var $tbody = $('#tbAddPassenger tbody');
        var $template = $tbody.find('tr:first').clone();
        $template.find('input').val('');
        $template.find('.btnPassenger').text('+').removeClass('btn-outline-danger').addClass('btn-outline-primary');
        $tbody.empty();

        var nonLeadCount = 0;
        passengers.forEach(function (p) {
            if (p.IsLead == 1) {
                // Lead passenger
                var name = p.PassengerName || '';
                if (name && $('#txLeadPName').data('select2')) {
                    var opt = new Option(name, name, true, true);
                    $('#txLeadPName').append(opt).trigger('change');
                } else {
                    $('#txLeadPName').val(name);
                }
                $('#txLeadPNumber').val(p.Number || '');
                $('#txLeadPEmail').val('<?= $pemail ?>');
                $('#lblLeadEmail').text('<?= $pemail ?>');
                $('#txLeadPWeight').val(p.PassengerWeight || '0');
            } else {
                nonLeadCount++;
                var $row = $template.clone();
                if (nonLeadCount > 1) {
                    $row.find('.btnPassenger').text('-').removeClass('btn-outline-primary').addClass('btn-outline-danger');
                }
                $('.txtAddPassengerName1',  $row).val(p.PassengerName  || '');
                $('.txtAddPassengerEmail',  $row).val(p.PassengerEmail || '');
                $('.txtAddPassengerWeight', $row).val(p.PassengerWeight || '0');
                $('.txtAddBagWeight',       $row).val(p.BagWeight || '0');
                $tbody.append($row);
            }
        });

        if (nonLeadCount === 0) $tbody.append($template.clone());
        initAutoComplete();
    }

    function parseCargos(pass) {
        var items = [];
        try { items = pass ? JSON.parse(pass) : []; } catch (e) { items = []; }

        var i = 0;
        items.forEach(function (c) {
            i++;
            if (i > 1) {
                var trHtml = $('#tbAddCargo tbody tr:first').prop('outerHTML');
                var $newRow = $(trHtml);
                $newRow.find('input').val('');
                $newRow.find('.btnCargo').text('-').removeClass('btn-outline-primary').addClass('btn-outline-danger');
                $('#tbAddCargo tbody').append($newRow);
            }
        });
        if (i > 0) {
            $('#tbAddCargo tbody tr').each(function (idx) {
                $('.txtAddCargoName',   this).val(items[idx].cargoDetail || '');
                $('.txtAddCargoWeight', this).val(items[idx].cargoWeight  || '');
            });
        }
    }

    function parseTripLegs(pass) {
        var legs = [];
        try { legs = pass ? JSON.parse(pass) : []; } catch (e) { legs = []; }

        if (legs.length > 0) {
            var i = 0;
            legs.forEach(function () {
                i++;
                if (i > 1) {
                    var $template = $('#Rleg').clone();
                    $template.attr('id', 'C' + i);
                    $template.find('input[type="text"], select').val('');
                    $template.find('input[type="checkbox"]').prop('checked', false);
                    $template.find('select').removeAttr('id');
                    $template.find('.btnLeg')
                             .removeClass('btnLeg btn-outline-primary')
                             .addClass('remove-row btn-outline-danger')
                             .text('-');
                    $('#tbAddLeg tbody').append($template);
                }
            });
            $('#tbAddLeg tbody tr').each(function (idx) {
                var leg = legs[idx];
                if (!leg) return;
                $('.ltype',  this).val(leg.leg_type || '');
                $('.tfrom',  this).val(leg.from_location || '');
                $('.tto',    this).val(leg.to_location   || '');
                $('.etd',    this).val(leg.etd || '');
                $('.eta',    this).val(leg.eta || '');
                $('.leg-number', this).text(idx + 1);
            });
            legCount = legs.length;
        } else {
            // Default values from Flight record
            $('#tbAddLeg tbody tr:first').each(function () {
                $('.tfrom', this).val(phpFrom);
                $('.tto',   this).val(phpDest);
                $('.etd',   this).val(phpTLeaving);
                $('.eta',   this).val(phpTArrival);
            });
        }
    }

    /* ── Validate form ────────────────────────────────────────────────── */
    function validateInput() {
        if ('<?= $_SESSION['AccountType'] ?>' == 5) {
            Swal.fire({ icon: 'warning', text: 'Only View Operation is Allowed For FAA User.' });
            return false;
        }
        if ($('#drpAircrafts').find(':selected').val() == -1) {
            Swal.fire({ icon: 'warning', text: 'Please select an Aircraft.' });
            return false;
        }
        if ($('#drpCaptains').find(':selected').val() == -1) {
            Swal.fire({ icon: 'warning', text: 'Please select a Captain.' });
            return false;
        }
        if (!$('#dtLeaving').val()) {
            Swal.fire({ icon: 'warning', text: 'Please enter the departure date.' });
            return false;
        }
        return true;
    }

    /* ── Collect form data ────────────────────────────────────────────── */
    function GetFormData(ret) {
        if (!validateInput()) return false;

        $('#isReturn').val(ret == 1 ? 'Yes' : 'No');
        $('#isScheduled').val(shced == 1 ? 'Yes' : 'No');

        // Passengers JSON
        var passengers = [];
        $('#tbAddPassenger tbody tr').each(function () {
            var name = $('.txtAddPassengerName1', this).val();
            if (name !== '') {
                passengers.push({
                    PassengerName:   name,
                    PassengerEmail:  $('.txtAddPassengerEmail',   this).val(),
                    PassengerWeight: $('.txtAddPassengerWeight', this).val(),
                    BagWeight:       $('.txtAddBagWeight',        this).val()
                });
            }
        });
        $('#txAddPassengerJson').val(JSON.stringify(passengers));

        // Cargo JSON
        var cargos = [];
        $('#tbAddCargo tbody tr').each(function () {
            var detail = $('.txtAddCargoName', this).val();
            if (detail !== '') {
                cargos.push({ CargoDetail: detail, CargoWeight: $('.txtAddCargoWeight', this).val() });
            }
        });
        $('#txAddCargoJson').val(JSON.stringify(cargos));

        // Legs JSON
        var legs = [];
        $('#tbAddLeg tbody tr').each(function () {
            legs.push({
                legType:      $(this).find('.ltype').val(),
                from:         $(this).find('.tfrom').val(),
                to:           $(this).find('.tto').val(),
                etd:          $(this).find('.etd').val(),
                eta:          $(this).find('.eta').val(),
                landedNextDay: $(this).find('input[type="checkbox"]').is(':checked') ? 1 : 0
            });
        });
        $('#txAddLegsJson').val(JSON.stringify(legs));

        // Extract first/last leg for legacy fields
        var $firstRow = $('#tbAddLeg tbody tr:first');
        var $lastRow  = $('#tbAddLeg tbody tr:last');
        var dtLeaving = moment($('#dtLeaving').val()).format('YYYY-MM-DD');

        var frmData = {};
        frmData['aircraftname']  = $('#drpAircrafts option:selected').text();
        frmData['pilotname']     = $('#drpCaptains option:selected').text();
        frmData['txLeaveFrom']   = $firstRow.find('.tfrom').val();
        frmData['txDestination'] = $lastRow.find('.tto').val();
        frmData['timeLeaving']   = $firstRow.find('.etd').val();
        frmData['timeArrival']   = $lastRow.find('.eta').val();
        frmData['dtLeaving']     = dtLeaving;
        frmData['dtArrival']     = dtLeaving;

        $.each($('#frmAddTrip').serializeArray(), function (k, input) {
            frmData[input.name] = input.value;
        });
        return frmData;
    }

    /* ── Trip Check badge helpers ────────────────────────────────────── */
    function setCheckStatus(statusId, insightId, status, insight, okLabel, failLabel) {
        var $st = $('#' + statusId);
        var $in = $('#' + insightId);

        if (status === 'ok' || status === true) {
            $st.html('<span class="badge bg-success-lt text-success">' + okLabel + '</span>');
            $in.text('—').removeClass('text-danger text-warning').addClass('text-muted');
        } else if (status === 'overdue' || status === false) {
            $st.html('<span class="badge bg-danger-lt text-danger">' + failLabel + '</span>');
            $in.text(insight || failLabel).removeClass('text-muted text-warning').addClass('text-danger');
        } else {
            $st.html('<span class="badge bg-secondary-lt text-secondary">N/A</span>');
            $in.text('—').removeClass('text-danger text-warning').addClass('text-muted');
        }
    }

    function formatMinutes(minutes) {
        var h = Math.floor(minutes / 60);
        var m = Math.round(minutes % 60);
        return ('0' + h).slice(-2) + ':' + ('0' + m).slice(-2);
    }

    function formatDateTime(str) {
        var dt = new Date(str);
        var mo = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        return mo[dt.getMonth()] + ' ' + dt.getDate() + ', ' +
               ('0' + dt.getHours()).slice(-2) + ':' + ('0' + dt.getMinutes()).slice(-2);
    }

    function showTripCheckModal(checkData) {
        var canSave = true;

        // Currency
        setCheckStatus('statusCurrency', 'insightCurrency',
            checkData.Currency, checkData.CurrencyInsight, 'Current', 'Overdue');

        // Training / Medical
        setCheckStatus('statusTraining', 'insightTraining',
            checkData.Medical, checkData.MedicalInsight, 'Qualified', 'Overdue');

        // Flight & Duty
        if (checkData.LegalityData && checkData.LegalityData.checks) {
            var legality = checkData.LegalityData;
            if (legality.status === 'LEGAL') {
                $('#statusLimits').html('<span class="badge bg-success-lt text-success">Clear</span>');
                $('#insightLimits').text('—').addClass('text-muted').removeClass('text-danger');
            } else {
                $('#statusLimits').html('<span class="badge bg-danger-lt text-danger">Not Legal</span>');
                canSave = false;
                var limitText = 'Flight or duty time limits exceeded';
                if (legality.first_limiting_factor && legality.checks[legality.first_limiting_factor]) {
                    var fl = legality.checks[legality.first_limiting_factor];
                    if (fl.has_overlap) {
                        limitText = 'Schedule conflict: Pilot already has duty scheduled';
                    } else {
                        limitText = fl.title + ': ' + formatMinutes(fl.current) + ' / ' + formatMinutes(fl.limit);
                        if (legality.earliest_legal_time) limitText += ' (Legal at: ' + formatDateTime(legality.earliest_legal_time) + ')';
                    }
                }
                $('#insightLimits').text(limitText).removeClass('text-muted').addClass('text-danger');
            }
        } else {
            var limitsPass = checkData.Check === true;
            if (limitsPass) {
                $('#statusLimits').html('<span class="badge bg-success-lt text-success">Clear</span>');
                $('#insightLimits').text('—').addClass('text-muted').removeClass('text-danger');
            } else {
                $('#statusLimits').html('<span class="badge bg-danger-lt text-danger">Not Legal</span>');
                $('#insightLimits').text(checkData.LegalityDetails || 'Flight or duty time limits exceeded').addClass('text-danger');
                canSave = false;
            }
        }

        // Maintenance
        setCheckStatus('statusMaintenanceNew', 'insightMaintenanceNew',
            checkData.MaintenanceNew, checkData.MaintenanceNewInsight, 'Clear', 'Overdue');

        // Schedule availability
        if (checkData.PilotAvailable === false || checkData.AircraftAvailable === false) {
            $('#statusSchedule').html('<span class="badge bg-danger-lt text-danger">Conflict</span>');
            canSave = false;
            var conflicts = [];
            if (checkData.PilotAvailable    === false) conflicts.push('Pilot already scheduled');
            if (checkData.AircraftAvailable === false) conflicts.push('Aircraft already scheduled');
            $('#insightSchedule').html(conflicts.join(' / ')).addClass('text-danger').removeClass('text-muted');
        } else {
            $('#statusSchedule').html('<span class="badge bg-success-lt text-success">No Conflict</span>');
            $('#insightSchedule').text('—').addClass('text-muted').removeClass('text-danger');
        }

        // Block save if hard maintenance block
        var blocked = checkData.MaintenanceNewHasBlock === true;
        $('#btnSaveTrip')
            .prop('disabled', blocked)
            .attr('title', blocked ? 'Cannot proceed: maintenance inspection with BLOCK impact is due' : '')
            .toggleClass('btn-success',   !blocked)
            .toggleClass('btn-secondary',  blocked);

        document.getElementById('btnTriggerTripCheck').click();
    }

    /* ── VerifyTrip ───────────────────────────────────────────────────── */
    window.VerifyTrip = function (ret) {
        if ($('#drpAircrafts :selected').val() === '-1') {
            Swal.fire({ icon: 'warning', text: 'Please select an aircraft.' });
            return;
        }
        var frmData = GetFormData(ret);
        if (frmData === false) return;

        frmData['dtLeaving'] = moment($('#dtLeaving').val()).format('YYYY-MM-DD');
        $('#loaderwrapper').show();

        $.ajax({
            type: 'POST',
            url: '<?= base_url() ?>MyAccount/VerifyTrip',
            data: frmData,
            success: function (response) {
                $('#loaderwrapper').hide();
                if (response === 'No Data Sent') {
                    Swal.fire({ icon: 'error', text: response });
                    return;
                }
                try {
                    var data = JSON.parse(response);
                    showTripCheckModal(data);
                } catch (e) {
                    Swal.fire({ icon: 'error', text: 'Unexpected server response.' });
                }
            },
            error: function () {
                $('#loaderwrapper').hide();
                Swal.fire({ icon: 'error', text: 'Network error. Please try again.' });
            }
        });
    };

    /* ── SaveTrip ─────────────────────────────────────────────────────── */
    window.SaveTrip = function () {
        var ret = $('#isReturn').val() === 'Yes' ? 1 : 0;
        var frmData = GetFormData(ret);
        if (frmData === false) return;

        frmData['dtLeaving'] = moment($('#dtLeaving').val()).format('YYYY-MM-DD');
        $('#loaderwrapper').show();

        $.ajax({
            type: 'POST',
            url: '<?= base_url() ?>MyAccount/SaveTrip',
            data: frmData,
            success: function (response) {
                $('#loaderwrapper').hide();
                try {
                    var clean = response.replace(/<\/?pre>/g, '').trim();
                    var res = JSON.parse(clean);
                    if (res.Check === true) {
                        if (res.FlightID === '') {
                            Swal.fire({ icon: 'success', text: res.Message }).then(function () {
                                window.location.href = '<?= base_url() ?>MyAccount/FlightScheduleLogBook';
                            });
                        } else {
                            Swal.fire({ icon: 'success', text: 'Flight Scheduled! Navigating to return trip…' }).then(function () {
                                window.location.href = '<?= base_url() ?>MyAccount/AddTrip?TripID=' + res.FlightID;
                            });
                        }
                    } else {
                        Swal.fire({ icon: 'error', text: res.Message });
                    }
                } catch (ex) {
                    Swal.fire({ icon: 'error', text: response });
                }
            },
            error: function () {
                $('#loaderwrapper').hide();
                Swal.fire({ icon: 'error', text: 'Network error. Please try again.' });
            }
        });
    };

    /* ── Init autocomplete on first passenger row ────────────────────── */
    $(function () {
        initAutoComplete();
        initPassengerTabComplete();
    });

    /* ── Additional passenger name: background match only; Tab completes ─ */
    //
    // Does NOT append text into the input while typing (no "ghost" tail), so Backspace
    // and editing work normally. Same minLength as jQuery UI autocomplete (2).
    // After debounced fetch, first matching suggestion is stored; Tab applies full name
    // (+ weight / bag weight) and moves focus to Email. Shift+Tab is unchanged.
    //
    function initPassengerTabComplete() {
        var MIN_LEN = 2;

        $(document).on('input', '.txtAddPassengerName1', function () {
            var el = this;
            var typed = el.value;
            el._pendingSuggestion = null;
            if (typed.length < MIN_LEN) {
                return;
            }
            var snapshot = typed;
            clearTimeout(el._pendingTimer);
            el._pendingTimer = setTimeout(function () {
                $.ajax({
                    url: '<?= base_url() ?>MyAccount/getPassengerSuggestion',
                    method: 'GET',
                    data: { query: snapshot },
                    success: function (data) {
                        if (el.value !== snapshot) {
                            return;
                        }
                        try {
                            var items = JSON.parse(data);
                            if (!items || !items.length) {
                                return;
                            }
                            var suggestion = items[0].name;
                            if (!suggestion.toLowerCase().startsWith(el.value.toLowerCase())) {
                                return;
                            }
                            el._pendingSuggestion = {
                                name: suggestion,
                                weight: items[0].weight || '',
                                bagweight: items[0].bagweight || ''
                            };
                        } catch (ignore) {}
                    }
                });
            }, 180);
        });

        $(document).on('keydown', '.txtAddPassengerName1', function (e) {
            if (e.key !== 'Tab' || e.shiftKey) {
                return;
            }
            var el = this;
            var pending = el._pendingSuggestion;
            var typed = el.value;
            if (!pending || !pending.name || typed.length < MIN_LEN) {
                return;
            }
            if (!pending.name.toLowerCase().startsWith(typed.toLowerCase())) {
                return;
            }
            if (pending.name.length <= typed.length) {
                return;
            }
            e.preventDefault();
            el.value = pending.name;
            el._pendingSuggestion = null;
            var $row = $(el).closest('tr');
            if (pending.weight) {
                $('.txtAddPassengerWeight', $row).val(pending.weight);
            }
            if (pending.bagweight) {
                $('.txtAddBagWeight', $row).val(pending.bagweight);
            }
            $row.find('.txtAddPassengerEmail').focus();
        });
    }

}());
</script>
