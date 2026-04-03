<?php
$actype  = isset($_SESSION['AccountObject']['accounttype']) ? (int)$_SESSION['AccountObject']['accounttype'] : 0;
$canEdit = ($actype !== 5);
$baseUrl = base_url();

$type = $Currency->type;
?>
<!-- DateRangePicker CSS -->
<link href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" rel="stylesheet">
<style>
    .daterangepicker .ranges { display: none !important; }
    .daterangepicker { z-index: 9999 !important; }
</style>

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
                <h2 class="page-title">Edit Pilot Currency</h2>
                <div class="text-muted mt-1">Update currency item details and compliance date.</div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="<?php echo $baseUrl; ?>MyAccount/PilotCurrency"
                   class="btn btn-outline-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M5 12l14 0"/><path d="M5 12l6 6"/><path d="M5 12l6-6"/>
                    </svg>
                    Back to List
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ── Page body ─────────────────────────────────────────────────────────── -->
<div class="page-body">
    <div class="container-xl">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="me-1 icon text-primary">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 20h4l10.5-10.5a2.828 2.828 0 1 0-4-4l-10.5 10.5v4"/>
                        <path d="M13.5 6.5l4 4"/>
                    </svg>
                    Edit Currency Record
                </h3>
            </div>
            <div class="card-body">
                <form method="post" action="" id="frmAddTraining" name="frmAddTraining">
                    <input type="hidden" id="txID"     name="txID"     value="<?php echo (int)$Currency->id; ?>">
                    <input type="hidden" id="txCustom" name="txCustom" value="<?php echo (int)$Currency->custom; ?>">
                    <input type="hidden" id="txBeforeAlert" name="txBeforeAlert"
                           value="<?php echo (int)($Currency->alertdays ?? 30); ?>">

                    <!-- Row 1: Currency Type + Pilot -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <?php if ($Currency->custom == 0): ?>
                                <label class="form-label required">Currency Item</label>
                                <?php echo $CurrencyType; ?>
                            <?php else: ?>
                                <label class="form-label required">Name of Currency Item</label>
                                <input type="text" class="form-control" id="txCurrencyName"
                                       name="txCurrencyName"
                                       value="<?php echo htmlspecialchars($Currency->type); ?>">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Pilot Name</label>
                            <div id="dropPilot">
                                <?php echo $Pilots; ?>
                            </div>
                            <div id="textPilot" style="display:none;" class="form-control-plaintext fw-semibold">
                                <?php echo htmlspecialchars(
                                    ($_SESSION['AccountObject']['pfirstname'] ?? '') . ' ' .
                                    ($_SESSION['AccountObject']['plastname']  ?? '')
                                ); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Custom type extra fields -->
                    <div id="dvCustomType" style="display:none;">
                        <div class="hr-text my-3">Custom Currency Definition</div>
                        <div class="row g-3 mb-3">
                            <?php if ($Currency->custom == 0): ?>
                            <div class="col-md-6">
                                <label class="form-label required">Name of Currency Item</label>
                                <input type="text" class="form-control" id="txCurrencyName"
                                       name="txCurrencyName"
                                       placeholder="e.g. Night Currency">
                            </div>
                            <?php endif; ?>
                            <div class="col-md-6">
                                <label class="form-label required">Times Must Be Completed</label>
                                <input type="number" class="form-control" id="txCurrencyTimes"
                                       name="txCurrencyTimes" placeholder="e.g. 3" min="1">
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label required">Within a Period Of</label>
                                <input type="number" class="form-control" id="txPeriodOf"
                                       name="txPeriodOf" placeholder="e.g. 90" min="1">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Period Type</label>
                                <select class="form-select" name="drpCustomOf" id="drpCustomOf">
                                    <option value="Days">Days</option>
                                    <option value="Weeks">Weeks</option>
                                    <option value="Months">Months</option>
                                    <option value="CalendarMonths">Calendar Months</option>
                                    <option value="Years">Years</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="hr-text my-4">Details</div>

                    <!-- Row 2: Aircraft + Last Complied With -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Aircraft</label>
                            <?php echo $Aircrafts; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Complied With</label>
                            <input type="text" class="form-control" id="dtDueDate"
                                   name="dtDueDate" placeholder="MM/DD/YYYY"
                                   autocomplete="off" readonly>
                        </div>
                    </div>

                    <!-- Row 3: Comments -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Comments</label>
                            <input type="text" class="form-control" id="txComment"
                                   name="txComment" placeholder="Optional notes…">
                        </div>
                    </div>

                </form>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="<?php echo $baseUrl; ?>MyAccount/PilotCurrency"
                   class="btn btn-link link-secondary">Cancel</a>
                <button type="button" class="btn btn-primary" onclick="SaveEditCurrency()">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M6 4h10l4 4v10a2 2 0 0 1-2 2h-12a2 2 0 0 1-2-2v-12a2 2 0 0 1 2-2"/>
                        <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 0 0-4 0"/>
                        <path d="M14 4l0 4l-6 0l0-4"/>
                    </svg>
                    Save Changes
                </button>
            </div>
        </div>

    </div><!-- /.container-xl -->
</div><!-- /.page-body -->

<!-- Moment + DateRangePicker JS -->
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
(function () {

    var baseUrl  = '<?php echo addslashes($baseUrl); ?>';
    var actype   = <?php echo (int)$actype; ?>;

    $(document).ready(function () {

        /* Pilot display: admin sees dropdown, actype 2 sees name */
        if (actype === 2) {
            $('#dropPilot').hide();
            $('#textPilot').show();
        }

        /* Currency type change — show custom fields */
        $('#drpType').on('change', function () {
            var sel = $(this).val();
            if (sel === 'Custom') {
                $('#dvCustomType').show();
            } else {
                $('#dvCustomType').hide();
            }
        });

        /* Restore saved values */
        var tp = '<?php echo addslashes($type); ?>';

        /* If option doesn't exist → it's a custom type */
        if (tp && $('#drpType option[value="' + tp + '"]').length === 0) {
            $('#dvCustomType').show();
            $('#txCurrencyTimes').val('<?php echo addslashes($Currency->frequency ?? ''); ?>');
            $('#drpCustomOf').val('<?php echo addslashes($Currency->frequencytype ?? ''); ?>');
            $('#txPeriodOf').val('<?php echo addslashes($Currency->period ?? ''); ?>');
        }

        $('#drpType').val(tp).trigger('change');
        $('#drpPilot').val('<?php echo (int)($Currency->pilotid ?? 0); ?>');
        $('#txComment').val('<?php echo addslashes($Currency->comment ?? ''); ?>');

        /* Select2 on Aircraft */
        $('#drpAircraft').select2({
            placeholder: 'Select aircraft…',
            allowClear:  true,
            width:       '100%'
        });

        /* ── FIX: Single-date picker for Last Complied With ── */
        var savedDate = '<?php echo !empty($Currency->completed)
            ? date('m/d/Y', strtotime($Currency->completed)) : ''; ?>';

        if ($.fn.daterangepicker) {
            $('#dtDueDate').daterangepicker({
                singleDatePicker: true,
                showDropdowns:    true,
                autoUpdateInput:  true,
                autoApply:        true,
                locale: { format: 'MM/DD/YYYY', firstDay: 0 },
                startDate: savedDate ? moment(savedDate, 'MM/DD/YYYY') : moment()
            });
            /* Pre-fill the input with the saved date */
            if (savedDate) {
                $('#dtDueDate').val(savedDate);
            }
            $('#dtDueDate').on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('MM/DD/YYYY'));
            });
        } else {
            /* Fallback if plugin not loaded */
            if (savedDate) $('#dtDueDate').val(savedDate);
        }

    });

    /* ── SaveEditCurrency ────────────────────────────────────────────────── */
    window.SaveEditCurrency = function () {
        if (actype === 5) {
            Swal.fire({ icon: 'warning', title: 'Access Denied', text: 'Only view operation is allowed for FAA users.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }

        if ($('#drpType').val() === 'Custom') {
            if (!$('#txCurrencyName').val()) {
                Swal.fire({ icon: 'warning', title: 'Required', text: 'Please enter the name of the currency item.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' }); return;
            }
            if (!$('#txCurrencyTimes').val()) {
                Swal.fire({ icon: 'warning', title: 'Required', text: 'Please enter the number of times the item must be completed.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' }); return;
            }
            if (!$('#txPeriodOf').val()) {
                Swal.fire({ icon: 'warning', title: 'Required', text: 'Please enter the period.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' }); return;
            }
        }

        if (!$('#drpPilot').val() || $('#drpPilot').val() === '-1') {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select a pilot.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' }); return;
        }

        var aircraft = $('#drpAircraft').val();
        if (!aircraft || aircraft.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select at least one aircraft.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' }); return;
        }

        $('#loaderwrapper').show();
        $.ajax({
            type: 'POST', url: baseUrl + 'MyAccount/SaveEditCurrency',
            data: $('#frmAddTraining').serialize(),
            success: function (response) {
                $('#loaderwrapper').hide();
                if (response === 'Success') {
                    Swal.fire({ icon: 'success', title: 'Saved', text: 'Pilot currency updated successfully.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' })
                        .then(function () {
                            window.location.href = baseUrl + 'MyAccount/PilotCurrency';
                        });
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

})();
</script>