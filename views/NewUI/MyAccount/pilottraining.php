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
    /* FIX: table-responsive clips Bootstrap dropdowns.
       Allow overflow on the wrapper so dropdown menus appear above the table. */
    .table-responsive { overflow: visible !important; }

    /* DateRangePicker: hide range panel (single-date mode), ensure z-index */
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
                <h2 class="page-title">Pilot Training &amp; Qualifications</h2>
                <div class="text-muted mt-1">
                    Manage pilot training records, qualification types, and compliance due dates.
                </div>
            </div>
            <?php if ($canEdit): ?>
            <div class="col-auto ms-auto d-print-none">
                <button type="button" class="btn btn-primary" id="btnToggleAdd">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                    </svg>
                    Add Training / Quals
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ── Page body ─────────────────────────────────────────────────────────── -->
<div class="page-body">
    <div class="container-xl">

        <!-- ── Add Training collapsible panel ────────────────────────────── -->
        <?php if ($canEdit): ?>
        <div id="dvTr" style="display:none;" class="mb-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" class="me-1 icon text-primary">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                        </svg>
                        Add Pilot Training / Qualification
                    </h3>
                </div>
                <div class="card-body">
                    <form method="post" action="" id="frmAddTraining" name="frmAddTraining">

                        <!-- Row 1: Type + Pilot -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label required">Training Type</label>
                                <select id="drpType" name="drpType" class="form-select">
                                    <option value="">Select training type</option>
                                </select>
                                <!-- Edit/Delete for custom types -->
                                <div id="typeActions" style="display:none;" class="mt-2 d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="editBtn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="2" class="me-1 icon">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 20h4l10.5-10.5a2.828 2.828 0 1 0-4-4l-10.5 10.5v4"/>
                                            <path d="M13.5 6.5l4 4"/>
                                        </svg>
                                        Edit
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" id="deleteBtn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"
                                             fill="none" stroke="currentColor" stroke-width="2" class="me-1 icon">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2l1-12"/>
                                            <path d="M9 7v-3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/>
                                        </svg>
                                        Delete
                                    </button>
                                </div>
                                <!-- Inline edit field -->
                                <div id="editArea" style="display:none;" class="mt-2 input-group">
                                    <input type="text" id="editInput" class="form-control"
                                           placeholder="Edit type name…">
                                    <button type="button" class="btn btn-primary" id="saveEdit">Save</button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Pilot Name</label>
                                <?php echo $Pilots; ?>
                            </div>
                        </div>

                        <!-- Row 2: Frequency Type + Frequency/Days/Due Date -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label required">Frequency Type</label>
                                <?php echo $FreqType; ?>
                            </div>
                            <div class="col-md-6">
                                <!-- Calendar Month -->
                                <div id="dvFrequency">
                                    <label class="form-label required">Frequency</label>
                                    <select class="form-select" id="drpFrequency" name="drpFrequency">
                                        <?php echo $Frequencys; ?>
                                    </select>
                                </div>
                                <!-- Days -->
                                <div id="dvDays" style="display:none;">
                                    <label class="form-label required">Days</label>
                                    <input type="number" class="form-control" id="txDays" name="txDays"
                                           placeholder="Number of days">
                                </div>
                                <!-- Next Due Date -->
                                <div id="dvDueDate" style="display:none;">
                                    <label class="form-label required">Next Due Date</label>
                                    <input type="text" class="form-control"
                                           id="dtDueDate" name="dtDueDate" placeholder="MM/DD/YYYY"
                                           autocomplete="off" readonly>
                                </div>
                            </div>
                        </div>

                        <!-- Row 3: Last Complied With + Comments -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6" id="dvBeginOn">
                                <label class="form-label required">Last Complied With</label>
                                <input type="text" class="form-control"
                                       id="dtBeginOn" name="dtBeginOn" placeholder="MM/DD/YYYY"
                                       autocomplete="off" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Comments</label>
                                <input type="text" class="form-control" id="txComment" name="txComment"
                                       placeholder="Optional notes…">
                            </div>
                        </div>

                        <!-- Hidden: alert days -->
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

        <!-- ── Pilot training cards ───────────────────────────────────────── -->
        <div id="dvPilotQuals">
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
                    <div class="card-subtitle text-muted" style="padding-left:10px;">Training &amp; Qualifications</div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-striped tbPilotQuals1"
                               id="tbPilotQuals_<?php echo htmlspecialchars(preg_replace('/\W+/', '_', $pilotName)); ?>">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Last Complied With</th>
                                    <th>Due Date</th>
                                    <th>Days Until Due</th>
                                    <th>Comments</th>
                                    <?php if ($canEdit): ?>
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
                                    <td><?php echo date('m/d/Y', strtotime($value['column4'])); ?></td>
                                    <td><?php echo date('m/d/Y', strtotime($value['column5'])); ?></td>
                                    <td><?php echo $dueBadge; ?></td>
                                    <td class="text-muted"><?php echo htmlspecialchars($value['column7'] ?? ''); ?></td>
                                    <?php if ($canEdit): ?>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle"
                                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                Actions
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item"
                                                       href="<?php echo $baseUrl; ?>MyAccount/EditPilotTraining/<?php echo (int)$value['column8']; ?>">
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
        </div>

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

    var baseUrl      = '<?php echo addslashes($baseUrl); ?>';
    var actype       = <?php echo (int)$actype; ?>;
    var canEdit      = actype !== 4 && actype !== 5;
    var lastEditedType = '';

    var DEFAULT_TYPES = [
        'Basic Indoc', 'Ground Training', 'Flight Training', 'HAZMAT',
        'Special Segment Training', 'Flight Maneuvers',
        'Instructor (Ground)', 'Instructor (Flight)', 'Check Airman'
    ];

    /* ── document.ready ──────────────────────────────────────────────────── */
    $(document).ready(function () {

        /* Add panel toggle */
        $('#btnToggleAdd').on('click', function () { $('#dvTr').slideToggle(300); });
        $('#btnCancelAdd').on('click', function () { $('#dvTr').slideUp(300); });

        /* Init all pilot qual tables */
        $('.tbPilotQuals1').DataTable({
            searching:    false,
            bLengthChange:false,
            bInfo:        false,
            pagingType:   'simple',
            pageLength:   25
        });

        /* FIX: Init single-date pickers for Add Training form */
        if ($.fn.daterangepicker) {
            var pickerCfg = {
                singleDatePicker: true,
                showDropdowns:    true,
                autoUpdateInput:  false,   // don't pre-fill until user picks
                autoApply:        true,
                locale: { format: 'MM/DD/YYYY', firstDay: 0 }
            };

            $('#dtDueDate').daterangepicker(pickerCfg);
            $('#dtDueDate').on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('MM/DD/YYYY'));
            });

            $('#dtBeginOn').daterangepicker(pickerCfg);
            $('#dtBeginOn').on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('MM/DD/YYYY'));
            });
        }

        /* Frequency type toggle */
        $('#drFreqType').on('change', function () {
            var sel = $(this).val();
            $('#dvFrequency, #dvDays, #dvDueDate, #dvBeginOn').hide();
            if (sel === 'Calendar Month') {
                $('#dvFrequency').show();
                $('#dvBeginOn').show();
            } else if (sel === 'Days') {
                $('#dvDays').show();
                $('#dvBeginOn').show();
            } else {
                $('#dvDueDate').show();
            }
        });

        /* Load training types into Select2 */
        loadTypes();

        /* Custom type: show edit/delete on select */
        $('#drpType').on('change', function () {
            var val = $(this).val();
            $('#typeActions').toggle(!!(val && val.startsWith('c')));
        });

        /* Add new custom type on tag creation */
        $('#drpType').on('select2:select', function (e) {
            var val = e.params.data.id;
            if (DEFAULT_TYPES.includes(val) || val.startsWith('c')) return;
            $.ajax({
                url: '<?php echo site_url('training_types/add'); ?>',
                type: 'POST', dataType: 'json',
                data: { title: e.params.data.text },
                success: function (o) {
                    var opt = new Option(o.text, o.id, true, true);
                    $('#drpType').append(opt).trigger('change');
                }
            });
        });

        /* Edit custom type */
        $('#editBtn').on('click', function () {
            $('#editInput').val($('#drpType option:selected').text());
            $('#editArea').show();
        });
        $('#saveEdit').on('click', function () {
            var id = $('#drpType').val();
            var v  = $('#editInput').val().trim();
            if (!v) return;
            lastEditedType = v;
            $.ajax({
                url: '<?php echo site_url('training_types/update'); ?>',
                type: 'POST', data: { id: id, title: v },
                success: function () { $('#editArea').hide(); reloadTypes(); }
            });
        });

        /* Delete custom type */
        $('#deleteBtn').on('click', function () {
            var id = $('#drpType').val();
            $('#editArea').hide();
            Swal.fire({
                icon: 'warning', title: 'Delete Type?', text: 'This cannot be undone.',
                showCancelButton: true, confirmButtonText: 'Yes, delete',
                confirmButtonColor: '#d63939'
            }).then(function (r) {
                if (!r.isConfirmed) return;
                $.ajax({
                    url: '<?php echo site_url('training_types/delete'); ?>',
                    type: 'POST', data: { id: id },
                    success: function () { reloadTypes(); }
                });
            });
        });

    });

    /* ── Load types into Select2 ─────────────────────────────────────────── */
    function loadTypes() {
        $.ajax({
            url: '<?php echo site_url('training_types/load'); ?>',
            type: 'GET', dataType: 'json',
            success: function (custom) {
                var data = [];
                DEFAULT_TYPES.forEach(function (t) { data.push({ id: t, text: t }); });
                custom.forEach(function (c) { data.push({ id: 'c' + c.id, text: c.title }); });

                $('#drpType').empty().select2({
                    data: data, tags: true,
                    placeholder: 'Select or type a training type',
                    width: '100%'
                });

                /* Set stored value if editing */
                var valueToSelect = lastEditedType || '<?php echo addslashes(trim($Qualification->type ?? '')); ?>';
                if (valueToSelect) {
                    var foundId = null;
                    data.forEach(function (item) {
                        if (item.text.toLowerCase() === valueToSelect.toLowerCase()) foundId = item.id;
                    });
                    if (foundId) $('#drpType').val(foundId).trigger('change');
                }
                lastEditedType = '';
            }
        });
    }

    function reloadTypes() {
        $('#drpType').select2('destroy');
        loadTypes();
        $('#typeActions').hide();
    }

    /* ── Get selected type text (Select2-safe) ───────────────────────────── */
    function getDrpTypeText() {
        var text = $('#select2-drpType-container').text().trim();
        if (text) return text;
        var opt = $('#drpType option:selected').text();
        if (opt) return opt;
        return $('#drpType').val();
    }

    /* ── SaveQualification ───────────────────────────────────────────────── */
    window.SaveQualification = function () {
        if (actype === 5) {
            Swal.fire({ icon: 'warning', title: 'Access Denied', text: 'Only view operation is allowed for FAA users.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }
        if (!$('#drFreqType').val() || $('#drFreqType').val() === '-1') {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select a frequency type.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }
        if (!getDrpTypeText()) {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select a training type.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }
        var frmData = {};
        $.each($('#frmAddTraining').serializeArray(), function (k, inp) { frmData[inp.name] = inp.value; });
        frmData['drpType'] = getDrpTypeText();

        $('#loaderwrapper').show();
        $.ajax({
            type: 'POST', url: baseUrl + 'MyAccount/SavePilotQualification',
            data: frmData,
            success: function (response) {
                $('#loaderwrapper').hide();
                if (response === 'Success') {
                    Swal.fire({ icon: 'success', title: 'Saved', text: 'Pilot Training / Quals saved successfully.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' })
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

    /* ── Delete record ───────────────────────────────────────────────────── */
    window.DelLogbook = function (id) {
        Swal.fire({
            icon: 'warning', title: 'Delete Record?', text: 'This action cannot be undone.',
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
                        Swal.fire({ icon: 'success', title: 'Deleted', text: 'Record deleted successfully.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' })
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