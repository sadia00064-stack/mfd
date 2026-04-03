<?php
$actype  = isset($_SESSION['AccountObject']['accounttype']) ? (int)$_SESSION['AccountObject']['accounttype'] : 0;
$canEdit = ($actype !== 5);
$baseUrl = base_url();

$ftype = $Qualification->frequencytype;
if ($Qualification->frequencytype === 'Date')     $ftype = 'Calendar Month';
if ($Qualification->frequencytype === 'Due Date') $ftype = 'Next Due Date';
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
                <h2 class="page-title">Edit Pilot Training / Qualification</h2>
                <div class="text-muted mt-1">
                    Update training record details, frequency, and compliance dates.
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="<?php echo $baseUrl; ?>MyAccount/pilottraining" class="btn btn-outline-secondary">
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
                    Pilot &amp; Flight Crew Qualification
                </h3>
            </div>
            <div class="card-body">
                <form method="post" action="" id="frmAddTraining" name="frmAddTraining">
                    <input type="hidden" id="txID" name="txID"
                           value="<?php echo (int)$Qualification->id; ?>">
                    <input type="hidden" id="txBeforeAlert" name="txBeforeAlert"
                           value="<?php echo (int)($Qualification->alertdays ?? 30); ?>">

                    <!-- Row 1: Type + Pilot -->
                    <div class="row g-3 mb-4">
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
                            <!-- Admin: dropdown; Pilot: locked name -->
                            <div id="dropPilot">
                                <?php echo $Pilots; ?>
                            </div>
                            <div id="textPilot" style="display:none;">
                                <div class="form-control-plaintext fw-semibold">
                                    <?php echo htmlspecialchars(
                                        ($_SESSION['AccountObject']['pfirstname'] ?? '') . ' ' .
                                        ($_SESSION['AccountObject']['plastname']  ?? '')
                                    ); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="hr-text my-4">Schedule</div>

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
                            <!-- Next Due Date / Last Complied -->
                            <div id="dvDueDate">
                                <label class="form-label required">Last Complied With</label>
                                <input type="text" class="form-control"
                                       id="dtDueDate" name="dtDueDate" placeholder="MM/DD/YYYY"
                                       autocomplete="off" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Comments -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Comments</label>
                            <input type="text" class="form-control" id="txComment" name="txComment"
                                   placeholder="Optional notes…">
                        </div>
                    </div>

                </form>
            </div>
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="<?php echo $baseUrl; ?>MyAccount/pilottraining"
                   class="btn btn-link link-secondary">Cancel</a>
                <button type="button" class="btn btn-primary" onclick="SaveQualification()">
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

    var baseUrl        = '<?php echo addslashes($baseUrl); ?>';
    var actype         = <?php echo (int)$actype; ?>;
    var lastEditedType = '';

    var DEFAULT_TYPES = [
        'Basic Indoc', 'Ground Training', 'Flight Training', 'HAZMAT',
        'Special Segment Training', 'Flight Maneuvers',
        'Instructor (Ground)', 'Instructor (Flight)', 'Check Airman'
    ];

    /* ── document.ready ──────────────────────────────────────────────────── */
    $(document).ready(function () {

        /* Pilot: admin sees dropdown, pilot sees locked name */
        if (actype === 2) {
            $('#dropPilot').hide();
            $('#textPilot').show();
        }

        /* Frequency type toggle */
        $('#drFreqType').on('change', function () {
            var sel = $(this).val();
            $('#dvFrequency, #dvDays, #dvDueDate').hide();
            if (sel === 'Calendar Month') {
                $('#dvFrequency').show();
            } else if (sel === 'Days') {
                $('#dvDays').show();
            } else {
                $('#dvDueDate').show();
            }
        });

        /* Load types and set saved values */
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

                /* Set saved value */
                var valueToSelect = lastEditedType || '<?php echo addslashes(trim($Qualification->type ?? '')); ?>';
                if (valueToSelect) {
                    var foundId = null;
                    data.forEach(function (item) {
                        if (item.text.toLowerCase() === valueToSelect.toLowerCase()) foundId = item.id;
                    });
                    if (foundId) $('#drpType').val(foundId).trigger('change');
                }
                lastEditedType = '';

                /* Set other field values after types loaded */
                setFieldValues();
            }
        });
    }

    function reloadTypes() {
        $('#drpType').select2('destroy');
        loadTypes();
        $('#typeActions').hide();
    }

    /* ── Set existing record values ──────────────────────────────────────── */
    function setFieldValues() {
        /* Pilot, frequency, comment */
        $('#drpPilot').val('<?php echo (int)($Qualification->pilotid ?? 0); ?>');
        $('#drFreqType').val('<?php echo addslashes($ftype); ?>').trigger('change');
        $('#drpFrequency').val('<?php echo addslashes($Qualification->frequency ?? ''); ?>');
        $('#txDays').val('<?php echo addslashes($Qualification->frequency ?? ''); ?>');
        $('#txComment').val('<?php echo addslashes($Qualification->comment ?? ''); ?>');

        /* FIX: Init single-date DateRangePicker for "Last Complied With" */
        var savedDate = '<?php echo !empty($Qualification->completed)
            ? date('m/d/Y', strtotime($Qualification->completed)) : ''; ?>';

        if ($.fn.daterangepicker) {
            $('#dtDueDate').daterangepicker({
                singleDatePicker: true,
                showDropdowns:    true,
                autoUpdateInput:  true,
                autoApply:        true,
                locale: {
                    format:   'MM/DD/YYYY',
                    firstDay: 0
                },
                startDate: savedDate ? moment(savedDate, 'MM/DD/YYYY') : moment()
            });

            /* Set the input value to the saved date */
            if (savedDate) {
                $('#dtDueDate').val(savedDate);
            }

            /* Keep corr-watch / change detection working */
            $('#dtDueDate').on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('MM/DD/YYYY'));
            });
        } else {
            /* Fallback: plain text if plugin not loaded */
            if (savedDate) $('#dtDueDate').val(savedDate);
        }
    }

    /* ── Get selected type text (Select2-safe) ───────────────────────────── */
    function getDrpTypeText() {
        var text = $('#select2-drpType-container').text().trim();
        if (text) return text;
        var opt = $('#drpType option:selected').text();
        if (opt) return opt;
        return $('#drpType').val();
    }

    /* ── Save ────────────────────────────────────────────────────────────── */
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
            type: 'POST', url: baseUrl + 'MyAccount/SaveEditTraining',
            data: frmData,
            success: function (response) {
                $('#loaderwrapper').hide();
                if (response === 'Success') {
                    Swal.fire({ icon: 'success', title: 'Saved', text: 'Pilot Training / Quals saved successfully.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' })
                        .then(function () {
                            window.location.href = baseUrl + 'MyAccount/pilottraining';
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