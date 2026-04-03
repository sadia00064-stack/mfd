<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Maintenance</div>
                <h2 class="page-title">Manage Inspections</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <span class="badge bg-azure-lt text-azure-lt-fg">PRM Only</span>
            </div>
        </div>
    </div>
</div>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <!-- Info banner -->
            <div class="col-12">
                <div class="alert alert-azure border-0 rounded-3 d-flex align-items-center" role="alert">
                    <div class="flex-grow-1">
                        <h3 class="mb-1">Manage Inspection Tracking</h3>
                        <p class="mb-0">Define how each inspection is tracked. Next Due values are calculated automatically based on the inputs below.</p>
                    </div>
                    <div class="ms-auto">
                        <span class="badge bg-azure-lt text-azure-lt-fg">PRM Only</span>
                    </div>
                </div>
            </div>

            <!-- Existing inspections table -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Existing Inspections</h3>
                        <div class="card-actions">
                            <button type="button" class="btn btn-primary btn-sm" id="btnAddNew" data-bs-toggle="modal" data-bs-target="#inspectionModal">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                                Add Inspection
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Aircraft</th>
                                    <th>Inspection Item</th>
                                    <th>Reference</th>
                                    <th class="text-nowrap">Next Due</th>
                                    <th class="text-nowrap">Remaining</th>
                                    <th>Status</th>
                                    <th class="w-1"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $inspections = isset($inspections) ? $inspections : [];
                                $statusClass = ['OK' => 'bg-success-lt text-success-lt-fg', 'DUE_SOON' => 'bg-warning-lt text-warning-lt-fg', 'DUE' => 'bg-danger-lt text-danger-lt-fg'];
                                foreach ($inspections as $i):
                                    $ref = !empty($i['reference_notes']) ? htmlspecialchars($i['reference_notes']) : '—';
                                    $cls = isset($i['status']) && isset($statusClass[$i['status']]) ? $statusClass[$i['status']] : 'bg-secondary-lt';
                                ?>
                                <tr data-id="<?= (int)($i['id'] ?? 0) ?>">
                                    <td><strong><?= htmlspecialchars($i['aircrafttailnumber'] ?? '') ?></strong></td>
                                    <td><?= htmlspecialchars($i['name'] ?? '') ?></td>
                                    <td><?= $ref ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($i['next_due_display'] ?? '—') ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($i['remaining_display'] ?? '—') ?></td>
                                    <td><span class="badge <?= $cls ?>"><?= htmlspecialchars(str_replace('_', ' ', $i['status'] ?? '—')) ?></span></td>
                                    <td><button type="button" class="btn btn-sm btn-outline-primary btn-edit-inspection" data-id="<?= (int)($i['id'] ?? 0) ?>">Edit</button></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($inspections)): ?>
                                <tr><td colspan="7" class="text-muted text-center py-4">No inspections yet. Click "Add Inspection" to create one.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Hidden trigger for programmatic modal open (Edit flow); Add uses data-bs-toggle on btnAddNew -->
<button type="button" class="d-none" id="inspectionModalTrigger" data-bs-toggle="modal" data-bs-target="#inspectionModal" aria-label="Open inspection form"></button>

<!-- Add / Edit Inspection Modal (Tabler) -->
<div class="modal modal-blur fade" id="inspectionModal" tabindex="-1" aria-labelledby="inspectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="inspectionModalLabel">Add / Edit Inspection Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="inspectionId" value="">
                <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label required" for="inspectionAircraft">Aircraft</label>
                                <select class="form-select" id="inspectionAircraft" name="aircraft_id">
                                    <option value="">Select…</option>
                                    <?php foreach (isset($aircraft) ? $aircraft : [] as $ac): ?>
                                    <option value="<?= (int)$ac['id'] ?>" data-aftt="<?= $ac['current_aftt_hours'] !== null ? (float)$ac['current_aftt_hours'] : '' ?>"><?= htmlspecialchars($ac['aircrafttailnumber'] ?? '') ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="form-hint">Select the aircraft this inspection applies to.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required" for="inspectionItem">Inspection Item</label>
                                <select class="form-select" id="inspectionItem">
                                    <option value="">Select…</option>
                                    <?php foreach (isset($inspection_types) ? $inspection_types : [] as $t): ?>
                                    <option value="<?= htmlspecialchars($t['value']) ?>"><?= htmlspecialchars($t['label']) ?></option>
                                    <?php endforeach; ?>
                                    <option value="__CUSTOM__">+ Add custom Item</option>
                                </select>
                                <div id="inspectionCustomWrap" class="mt-2 d-none">
                                    <input type="text" class="form-control" id="inspectionCustomName" placeholder="Enter custom inspection name…" maxlength="255">
                                </div>
                                <small class="form-hint">Select the inspection or maintenance task being tracked.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="inspectionRef">Reference / Notes (optional)</label>
                                <input type="text" class="form-control" id="inspectionRef" placeholder="WO#1452, Logbook p.18, CAMP card reference…">
                                <small class="form-hint">Optional reference for records/audit trail. Does not affect due calculations.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="inspectionImpact">Scheduling Impact</label>
                                <select class="form-select" id="inspectionImpact">
                                    <option value="BLOCK" selected>Block Scheduling if Due</option>
                                    <option value="WARN_ONLY">Warn Only</option>
                                </select>
                                <small class="form-hint">Controls how the scheduler responds when this inspection becomes due.</small>
                            </div>
                </div>

                <hr class="my-4">

                <div class="mb-3">
                            <label class="form-label">Due Type</label>
                            <small class="form-hint d-block mb-2">Choose how the system determines when this inspection is due. Next Due is calculated automatically.</small>
                            <div class="form-selectgroup form-selectgroup-boxes d-flex flex-row flex-wrap gap-2">
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="radio" name="dueType" value="HOURS_AFTT" class="form-selectgroup-input" id="dueHours" checked>
                                    <div class="form-selectgroup-label d-flex align-items-start p-3">
                                        <div class="me-3">
                                            <span class="form-selectgroup-check"></span>
                                        </div>
                                        <div>
                                            <span class="fw-bold d-block">Hours (AFTT) — Computed</span>
                                            <span class="text-muted small">Use aircraft total time (AFTT) to calculate when the inspection is due.</span>
                                        </div>
                                    </div>
                                </label>
                                <label class="form-selectgroup-item flex-fill">
                                    <input type="radio" name="dueType" value="CALENDAR_DATE" class="form-selectgroup-input" id="dueDate">
                                    <div class="form-selectgroup-label d-flex align-items-start p-3">
                                        <div class="me-3">
                                            <span class="form-selectgroup-check"></span>
                                        </div>
                                        <div>
                                            <span class="fw-bold d-block">Date (Calendar) — Computed</span>
                                            <span class="text-muted small">Use calendar intervals to calculate when the inspection is due.</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                </div>

                <!-- Hours mode -->
                <div id="hoursMode">
                            <hr class="my-4">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label required" for="intervalHours">Interval (Hours)</label>
                                    <input type="number" class="form-control" id="intervalHours" value="100" step="1" min="1">
                                    <small class="form-hint">Number of flight hours between inspections.</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required" for="lastDoneAftt">Last Completed AFTT (Hours)</label>
                                    <input type="number" class="form-control" id="lastDoneAftt" value="7680.0" step="0.1" min="0">
                                    <small class="form-hint">Aircraft total time at the moment this inspection was completed.</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label" for="lastDoneDateHours">Last Completed Date (optional)</label>
                                    <input type="date" class="form-control" id="lastDoneDateHours">
                                    <small class="form-hint">Optional reference date for records. Does not affect calculations.</small>
                                </div>
                            </div>
                            <div class="card mb-0">
                                <div class="card-body bg-body-secondary rounded">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h4 class="card-title mb-0">Calculated Preview (Read Only)</h4>
                                        <span class="text-muted small">Updates automatically as inputs change</span>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-6 col-md-3">
                                            <div class="text-muted small text-uppercase fw-semibold">Next Due (AFTT)</div>
                                            <div class="h4 mb-0" id="pvNextDueAftt">7,780.0 hrs</div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="text-muted small text-uppercase fw-semibold">Current Aircraft AFTT</div>
                                            <div class="h4 mb-0" id="pvCurrentAftt">7,772.5 hrs</div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="text-muted small text-uppercase fw-semibold">Remaining</div>
                                            <div class="h4 mb-0" id="pvRemainingHours">7.5 hrs</div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="text-muted small text-uppercase fw-semibold">Status</div>
                                            <div class="h4 mb-0" id="pvStatusHours"><span class="badge bg-warning-lt text-warning-lt-fg">DUE SOON</span></div>
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mt-2">Next Due is calculated from Last Completed AFTT + Interval and compared to the aircraft's computed total time.</small>
                                </div>
                            </div>
                </div>

                <!-- Date mode -->
                <div id="dateMode" class="d-none">
                            <hr class="my-4">
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label required" for="lastDoneDate">Last Completed Date</label>
                                    <input type="date" class="form-control" id="lastDoneDate">
                                    <small class="form-hint">Date the inspection or task was completed.</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required" for="intervalUnit">Interval Unit</label>
                                    <select class="form-select" id="intervalUnit">
                                        <option value="MONTHS" selected>Months</option>
                                        <option value="DAYS">Days</option>
                                    </select>
                                    <small class="form-hint">Select how the calendar interval is measured.</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required" for="intervalValue">Interval Value</label>
                                    <input type="number" class="form-control" id="intervalValue" value="12" step="1" min="1">
                                    <small class="form-hint">Number of months or days between inspections.</small>
                                </div>
                            </div>
                            <div class="card mb-0">
                                <div class="card-body bg-body-secondary rounded">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h4 class="card-title mb-0">Calculated Preview (Read Only)</h4>
                                        <span class="text-muted small">Updates automatically as inputs change</span>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-6 col-md-3">
                                            <div class="text-muted small text-uppercase fw-semibold">Next Due Date</div>
                                            <div class="h4 mb-0" id="pvNextDueDate">—</div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="text-muted small text-uppercase fw-semibold">Remaining</div>
                                            <div class="h4 mb-0" id="pvRemainingDays">—</div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="text-muted small text-uppercase fw-semibold">Status</div>
                                            <div class="h4 mb-0" id="pvStatusDate">—</div>
                                        </div>
                                        <div class="col-6 col-md-3">
                                            <div class="text-muted small text-uppercase fw-semibold">Scheduling Impact</div>
                                            <div class="h4 mb-0" id="pvImpact">Block Scheduling if Due</div>
                                        </div>
                                    </div>
                                    <small class="text-muted d-block mt-2">Next Due Date is calculated from Last Completed Date + Interval.</small>
                                </div>
                            </div>
                </div>

                <hr class="my-4">
            </div>
            <div class="modal-footer">
                <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</a>
                <button type="button" class="btn btn-primary ms-auto" id="btnSave">Save Inspection</button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var baseUrl = '<?= rtrim(base_url(), '/') ?>';
    var dueHours = document.getElementById('dueHours');
    var dueDate = document.getElementById('dueDate');
    var hoursMode = document.getElementById('hoursMode');
    var dateMode = document.getElementById('dateMode');
    var impact = document.getElementById('inspectionImpact');
    var intervalHours = document.getElementById('intervalHours');
    var lastDoneAftt = document.getElementById('lastDoneAftt');
    var lastDoneDate = document.getElementById('lastDoneDate');
    var intervalUnit = document.getElementById('intervalUnit');
    var intervalValue = document.getElementById('intervalValue');
    var inspectionAircraft = document.getElementById('inspectionAircraft');
    var inspectionItem = document.getElementById('inspectionItem');
    var inspectionCustomWrap = document.getElementById('inspectionCustomWrap');
    var inspectionCustomName = document.getElementById('inspectionCustomName');
    var inspectionId = document.getElementById('inspectionId');

    function getCurrentAftt() {
        var opt = inspectionAircraft.options[inspectionAircraft.selectedIndex];
        if (!opt || !opt.dataset.aftt) return 0;
        return parseFloat(opt.dataset.aftt) || 0;
    }

    function getInspectionName() {
        var v = inspectionItem.value;
        if (v === '__CUSTOM__') return inspectionCustomName.value.trim();
        return v || '';
    }

    function toggleCustomInput() {
        if (inspectionItem.value === '__CUSTOM__') {
            inspectionCustomWrap.classList.remove('d-none');
            inspectionCustomName.required = true;
        } else {
            inspectionCustomWrap.classList.add('d-none');
            inspectionCustomName.required = false;
        }
    }

    var pvNextDueAftt = document.getElementById('pvNextDueAftt');
    var pvCurrentAftt = document.getElementById('pvCurrentAftt');
    var pvRemainingHours = document.getElementById('pvRemainingHours');
    var pvStatusHours = document.getElementById('pvStatusHours');
    var pvNextDueDate = document.getElementById('pvNextDueDate');
    var pvRemainingDays = document.getElementById('pvRemainingDays');
    var pvStatusDate = document.getElementById('pvStatusDate');
    var pvImpact = document.getElementById('pvImpact');

    function fmtNum(n) { return n.toLocaleString('en-US', {minimumFractionDigits: 1, maximumFractionDigits: 1}); }

    function setStatus(el, status) {
        el.innerHTML = '';
        var badge = document.createElement('span');
        badge.className = 'badge';
        if (status === 'OK') { badge.className += ' bg-success-lt text-success-lt-fg'; badge.textContent = 'OK'; }
        else if (status === 'DUE_SOON') { badge.className += ' bg-warning-lt text-warning-lt-fg'; badge.textContent = 'DUE SOON'; }
        else if (status === 'DUE') { badge.className += ' bg-danger-lt text-danger-lt-fg'; badge.textContent = 'DUE'; }
        else { badge.textContent = '—'; }
        el.appendChild(badge);
    }

    function toggleMode() {
        if (dueHours.checked) {
            hoursMode.classList.remove('d-none');
            dateMode.classList.add('d-none');
        } else {
            hoursMode.classList.add('d-none');
            dateMode.classList.remove('d-none');
        }
    }

    function updateHoursPreview() {
        var currentAftt = getCurrentAftt();
        var interval = parseFloat(intervalHours.value || 0);
        var last = parseFloat(lastDoneAftt.value || 0);
        var next = last + interval;
        var remaining = next - currentAftt;

        pvCurrentAftt.textContent = fmtNum(currentAftt) + ' hrs';
        pvNextDueAftt.textContent = interval > 0 ? fmtNum(next) + ' hrs' : '—';
        pvRemainingHours.textContent = interval > 0 ? fmtNum(remaining) + ' hrs' : '—';

        if (interval <= 0) setStatus(pvStatusHours, null);
        else if (remaining <= 0) setStatus(pvStatusHours, 'DUE');
        else if (remaining <= 10) setStatus(pvStatusHours, 'DUE_SOON');
        else setStatus(pvStatusHours, 'OK');
    }

    function addMonths(date, months) {
        var d = new Date(date.getTime());
        var day = d.getDate();
        d.setMonth(d.getMonth() + months);
        if (d.getDate() !== day) d.setDate(0);
        return d;
    }

    function updateDatePreview() {
        pvImpact.textContent = impact.options[impact.selectedIndex].text;

        var dStr = lastDoneDate.value;
        var unit = intervalUnit.value;
        var val = parseInt(intervalValue.value || 0, 10);

        if (!dStr || !val) {
            pvNextDueDate.textContent = '—';
            pvRemainingDays.textContent = '—';
            setStatus(pvStatusDate, null);
            return;
        }

        var last = new Date(dStr + 'T00:00:00');
        var next = unit === 'MONTHS' ? addMonths(last, val) : new Date(last.getTime() + (val * 24 * 60 * 60 * 1000));
        var today = new Date();
        var today0 = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        var days = Math.round((next.getTime() - today0.getTime()) / (24 * 60 * 60 * 1000));

        pvNextDueDate.textContent = next.toLocaleDateString();
        pvRemainingDays.textContent = days + ' days';

        if (days < 0) setStatus(pvStatusDate, 'DUE');
        else if (days <= 30) setStatus(pvStatusDate, 'DUE_SOON');
        else setStatus(pvStatusDate, 'OK');
    }

    function setModalTitle(isEdit) {
        var titleEl = document.getElementById('inspectionModalLabel');
        if (titleEl) titleEl.textContent = isEdit ? 'Edit Inspection Item' : 'Add Inspection Item';
    }

    function resetForm() {
        setModalTitle(false);
        inspectionId.value = '';
        inspectionAircraft.value = '';
        inspectionAircraft.disabled = false;
        inspectionItem.value = '';
        inspectionCustomName.value = '';
        toggleCustomInput();
        document.getElementById('inspectionRef').value = '';
        impact.value = 'BLOCK';
        dueHours.checked = true;
        toggleMode();
        intervalHours.value = '100';
        lastDoneAftt.value = '';
        lastDoneDate.value = '';
        intervalUnit.value = 'MONTHS';
        intervalValue.value = '12';
        updateHoursPreview();
        updateDatePreview();
    }

    function loadInspectionForEdit(data) {
        setModalTitle(true);
        inspectionId.value = data.id || '';
        inspectionAircraft.value = data.aircraft_id || '';
        inspectionAircraft.disabled = true;
        document.getElementById('inspectionRef').value = data.reference_notes || '';
        impact.value = data.scheduling_impact || 'BLOCK';
        dueHours.checked = (data.due_type || 'HOURS_AFTT') === 'HOURS_AFTT';
        dueDate.checked = (data.due_type || '') === 'CALENDAR_DATE';
        toggleMode();
        if (data.due_type === 'CALENDAR_DATE') {
            lastDoneDate.value = data.last_completed_date || '';
            intervalUnit.value = data.interval_unit || 'MONTHS';
            intervalValue.value = data.interval_value || '12';
        } else {
            intervalHours.value = data.interval_hours || '100';
            lastDoneAftt.value = data.last_completed_aftt !== null && data.last_completed_aftt !== '' ? data.last_completed_aftt : '';
        }
        var name = data.name || '';
        var found = false;
        for (var i = 0; i < inspectionItem.options.length; i++) {
            if (inspectionItem.options[i].value === name) {
                inspectionItem.value = name;
                found = true;
                break;
            }
        }
        if (!found) {
            inspectionItem.value = '__CUSTOM__';
            inspectionCustomName.value = name;
            toggleCustomInput();
        } else {
            inspectionCustomName.value = '';
            toggleCustomInput();
        }
        updateHoursPreview();
        updateDatePreview();
    }

    function openInspectionModal() {
        var trigger = document.getElementById('inspectionModalTrigger');
        if (trigger) trigger.click();
    }

    dueHours.addEventListener('change', toggleMode);
    dueDate.addEventListener('change', toggleMode);
    impact.addEventListener('change', updateDatePreview);
    intervalHours.addEventListener('input', updateHoursPreview);
    lastDoneAftt.addEventListener('input', updateHoursPreview);
    lastDoneDate.addEventListener('change', updateDatePreview);
    intervalUnit.addEventListener('change', updateDatePreview);
    intervalValue.addEventListener('input', updateDatePreview);
    inspectionAircraft.addEventListener('change', function() { updateHoursPreview(); });
    inspectionItem.addEventListener('change', toggleCustomInput);

    document.getElementById('btnAddNew').addEventListener('click', function() {
        resetForm();
    });

    document.getElementById('btnSave').addEventListener('click', function() {
        var aircraftId = inspectionAircraft.value;
        var name = getInspectionName();
        if (!aircraftId) { alert('Please select an aircraft.'); return; }
        if (!name) { alert('Please select or enter an inspection item.'); return; }

        var dueType = dueHours.checked ? 'HOURS_AFTT' : 'CALENDAR_DATE';
        var fd = new FormData();
        <?php if (isset($csrf_token) && isset($csrf_hash)): ?>
        fd.append('<?= $csrf_token ?>', '<?= $csrf_hash ?>');
        <?php endif; ?>
        fd.append('id', inspectionId.value);
        fd.append('aircraft_id', aircraftId);
        fd.append('name', name);
        fd.append('reference_notes', document.getElementById('inspectionRef').value);
        fd.append('due_type', dueType);
        fd.append('scheduling_impact', impact.value);
        if (dueType === 'HOURS_AFTT') {
            fd.append('interval_hours', intervalHours.value);
            fd.append('last_completed_aftt', lastDoneAftt.value);
        } else {
            fd.append('interval_value', intervalValue.value);
            fd.append('interval_unit', intervalUnit.value);
            fd.append('last_completed_date', lastDoneDate.value);
        }

        var btn = document.getElementById('btnSave');
        btn.disabled = true;
        fetch(baseUrl + '/Maintenance/SaveInspection', {
            method: 'POST',
            body: fd,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function(r) { return r.json(); }).then(function(res) {
            btn.disabled = false;
            if (res.success) {
                window.location.reload();
            } else {
                alert(res.message || 'Save failed.');
            }
        }).catch(function() {
            btn.disabled = false;
            alert('Request failed.');
        });
    });

    document.querySelectorAll('.btn-edit-inspection').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id = parseInt(btn.getAttribute('data-id'), 10);
            if (!id) return;
            fetch(baseUrl + '/Maintenance/GetInspection?id=' + id, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function(r) { return r.json(); })
                .then(function(res) {
                    if (res.success && res.data) {
                        loadInspectionForEdit(res.data);
                        openInspectionModal();
                    } else {
                        alert('Could not load inspection.');
                    }
                }).catch(function() { alert('Request failed.'); });
        });
    });

    toggleMode();
    toggleCustomInput();
    updateHoursPreview();
    updateDatePreview();
})();
</script>
