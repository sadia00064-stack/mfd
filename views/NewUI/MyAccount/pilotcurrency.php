<?php
$actype  = isset($_SESSION['AccountObject']['accounttype']) ? (int)$_SESSION['AccountObject']['accounttype'] : 0;
$canEdit = ($actype !== 4 && $actype !== 5);
$baseUrl = base_url();
?>
<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<!-- DateRangePicker CSS -->
<link href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" rel="stylesheet">

<style>
    /* Fix: table-responsive clips Bootstrap dropdowns */
    .table-responsive { overflow: visible !important; }
    /* DateRangePicker */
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
                <h2 class="page-title">Pilot Currency</h2>
                <div class="text-muted mt-1">
                    Track pilot currency requirements, due dates, and compliance status.
                </div>
            </div>
            <?php if ($canEdit && $actype !== 2): ?>
            <div class="col-auto ms-auto d-print-none">
                <button type="button" class="btn btn-primary" id="btnToggleAdd">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                    </svg>
                    Add Pilot Currency
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ── Page body ─────────────────────────────────────────────────────────── -->
<div class="page-body">
    <div class="container-xl">

        <!-- ── Add Currency collapsible panel ────────────────────────────── -->
        <?php if ($canEdit && $actype !== 2): ?>
        <div id="dvCr" style="display:none;" class="mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" class="me-1 icon text-primary">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                        </svg>
                        Add Pilot Currency
                    </h3>
                </div>
                <div class="card-body">
                    <form method="post" action="" id="frmAddTraining" name="frmAddTraining">

                        <!-- Row 1: Currency Type + Pilot -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label required">Currency Item</label>
                                <?php echo $CurrencyType; ?>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Pilot Name</label>
                                <?php echo $Pilots; ?>
                            </div>
                        </div>

                        <!-- Custom type fields (shown when Custom selected) -->
                        <div id="dvCustomType" style="display:none;">
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label required">Name of Currency Item</label>
                                    <input type="text" class="form-control" id="txCurrencyName"
                                           name="txCurrencyName" placeholder="e.g. Night Currency">
                                </div>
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

                        <!-- Hidden -->
                        <input type="hidden" id="txBeforeAlert" name="txBeforeAlert" value="30">

                    </form>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-link link-secondary"
                            id="btnCancelAdd">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="SaveQualification()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M6 4h10l4 4v10a2 2 0 0 1-2 2h-12a2 2 0 0 1-2-2v-12a2 2 0 0 1 2-2"/>
                            <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 0 0-4 0"/>
                            <path d="M14 4l0 4l-6 0l0-4"/>
                        </svg>
                        Save
                    </button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- ── Pilot currency cards ───────────────────────────────────────── -->
        <?php foreach ($pilots as $object):
            $pilotName = $object[0]['column2'] ?? 'Unknown Pilot';
        ?>
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="me-1 icon text-primary">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0-8 0"/>
                        <path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
                    </svg>
                    <?php echo htmlspecialchars($pilotName); ?>
                </h3>
                <div class="card-subtitle text-muted" style="padding-left:10px;">Currency Requirements</div>
            </div>
            <div class="card-body ">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table table-striped tbPilotQuals1"
                           id="tbCurrency_<?php echo htmlspecialchars(preg_replace('/\W+/', '_', $pilotName)); ?>">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Due Date</th>
                                <th>Days Until Due</th>
                                <th>Comments</th>
                                <?php if ($canEdit && $actype !== 2): ?>
                                <th class="w-1">Actions</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($object as $value):
                                $daysLeft = (int)$value['column6'];
                                if ($daysLeft < 0) {
                                    $dueBadge = '<span class="badge bg-danger-lt text-danger">Overdue</span>';
                                } elseif ($daysLeft <= 30) {
                                    $dueBadge = '<span class="badge bg-warning-lt text-warning">' . $daysLeft . ' Days Left</span>';
                                } else {
                                    $dueBadge = '<span class="badge bg-success-lt text-success">' . $daysLeft . ' Days Left</span>';
                                }
                            ?>
                            <tr>
                                <td class="fw-medium"><?php echo htmlspecialchars($value['column3']); ?></td>
                                <td><?php echo date('m/d/Y', strtotime($value['column5'])); ?></td>
                                <td><?php echo $dueBadge; ?></td>
                                <td class="text-muted"><?php echo htmlspecialchars($value['column7'] ?? ''); ?></td>
                                <?php if ($canEdit && $actype !== 2): ?>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item"
                                                   href="<?php echo $baseUrl; ?>MyAccount/EditPilotCurrency/<?php echo (int)$value['column8']; ?>">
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
                                                   onclick="DelLogbook(<?php echo (int)$value['column8']; ?>); return false;">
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

    </div><!-- /.container-xl -->
</div><!-- /.page-body -->

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<!-- Moment + DateRangePicker JS -->
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
(function () {

    var baseUrl  = '<?php echo addslashes($baseUrl); ?>';
    var actype   = <?php echo (int)$actype; ?>;
    var canEdit  = actype !== 4 && actype !== 5 && actype !== 2;

    $(document).ready(function () {

        /* Panel toggle */
        $('#btnToggleAdd').on('click', function () { $('#dvCr').slideToggle(300); });
        $('#btnCancelAdd').on('click', function () { $('#dvCr').slideUp(300); });

        /* Init DataTables on all pilot currency tables */
        $('.tbPilotQuals1').DataTable({
            searching:    false,
            bLengthChange:false,
            bInfo:        false,
            pagingType:   'simple',
            pageLength:   25
        });

        /* Show/hide custom type fields */
        $('#drpType').on('change', function () {
            $('#dvCustomType').toggle($(this).val() === 'Custom');
        });

        /* Select2 on Aircraft (multi-select) */
        $('#drpAircraft').select2({
            placeholder: 'Select aircraft…',
            allowClear:  true,
            width:       '100%'
        });

        /* Date picker — Last Complied With */
        if ($.fn.daterangepicker) {
            $('#dtDueDate').daterangepicker({
                singleDatePicker: true,
                showDropdowns:    true,
                autoUpdateInput:  false,
                autoApply:        true,
                locale: { format: 'MM/DD/YYYY', firstDay: 0 }
            });
            $('#dtDueDate').on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('MM/DD/YYYY'));
            });
        }

    });

    /* ── SaveQualification ───────────────────────────────────────────────── */
    window.SaveQualification = function () {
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
            type: 'POST', url: baseUrl + 'MyAccount/SavePilotCurrency',
            data: $('#frmAddTraining').serialize(),
            success: function (response) {
                $('#loaderwrapper').hide();
                if (response === 'Success') {
                    Swal.fire({ icon: 'success', title: 'Saved', text: 'Pilot currency added successfully.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' })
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

    /* ── Delete ──────────────────────────────────────────────────────────── */
    window.DelLogbook = function (id) {
        Swal.fire({
            icon: 'warning', title: 'Delete Currency?', text: 'This action cannot be undone.',
            showCancelButton: true, confirmButtonText: 'Yes, delete',
            confirmButtonColor: '#d63939', cancelButtonColor: 'var(--tblr-secondary,#667085)'
        }).then(function (result) {
            if (!result.isConfirmed) return;
            $('#loaderwrapper').show();
            $.ajax({
                type: 'GET', url: baseUrl + 'MyAccount/DelLogbook/' + id,
                success: function (response) {
                    $('#loaderwrapper').hide();
                    if (response === 'Success') {
                        Swal.fire({ icon: 'success', title: 'Deleted', text: 'Pilot currency deleted successfully.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' })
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
        });
    };

})();
</script>