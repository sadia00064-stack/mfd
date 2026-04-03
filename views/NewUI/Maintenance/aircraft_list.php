<?php
/**
 * Aircraft List — PRM view of fleet with maintenance status
 * No aircraft creation. Links to Maintenance Status per aircraft.
 * RBAC AFTT: VIEW = AFTT History link; MANAGE = Correction button + modal.
 */
$this->load->helper('newui');
$can_view_aftt = has_rbac_permission('AFTT', 'VIEW');
$can_manage_aftt = has_rbac_permission('AFTT', 'MANAGE');

$aircraft = isset($aircraft) ? $aircraft : [];
$is_operator = !empty($is_operator);
?>
<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Maintenance</div>
                <h2 class="page-title">Aircraft List</h2>
                <div class="text-secondary mt-1"><?php echo count($aircraft); ?> aircraft</div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <span class="badge <?php echo $is_operator ? 'bg-azure-lt text-azure-lt-fg' : 'bg-secondary-lt text-secondary-lt-fg'; ?>"><?php echo $is_operator ? 'PRM' : 'Read Only'; ?></span>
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
                        <h3 class="mb-1">Fleet Maintenance Overview</h3>
                        <p class="mb-0">View maintenance status for each aircraft. Click an aircraft to see detailed inspection status and AFTT history.</p>
                    </div>
                    <div class="ms-auto">
                        <span class="badge <?php echo $is_operator ? 'bg-azure-lt text-azure-lt-fg' : 'bg-secondary-lt text-secondary-lt-fg'; ?>"><?php echo $is_operator ? 'PRM' : 'Read Only'; ?></span>
                    </div>
                </div>
            </div>

            <!-- Aircraft table card -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="card-title">Aircraft with Maintenance Status</h3>
                                <p class="text-secondary mb-0">Current AFTT and inspection summary per aircraft</p>
                            </div>
                            <div class="col-auto ms-auto d-print-none d-flex align-items-center gap-2">
                                <div class="input-icon">
                                    <input type="text" class="form-control" id="searchAircraft" placeholder="Search aircraft…" autocomplete="off">
                                    <span class="input-icon-addon">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-nowrap" id="tbAircraftList">
                            <thead>
                                <tr>
                                    <th>Aircraft</th>
                                    <th>Type</th>
                                    <th class="text-nowrap">Current AFTT</th>
                                    <th class="text-nowrap">Time Basis</th>
                                    <th>Inspections</th>
                                    <th>Status</th>
                                    <th class="w-1"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($aircraft)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="empty">
                                            <div class="empty-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 10h4a2 2 0 0 1 0 4h-4" /><path d="M3 20v-4a2 2 0 0 1 2 -2h14" /><path d="M7 14v-4a2 2 0 0 1 2 -2h14" /><path d="M7 10v-4a2 2 0 0 1 2 -2h14" /></svg>
                                            </div>
                                            <p class="empty-title">No aircraft found</p>
                                            <p class="empty-subtitle text-secondary">Aircraft are managed in the main Aircraft module. Add aircraft there to see them here.</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($aircraft as $ac): ?>
                                <tr class="aircraft-row" data-tail="<?php echo htmlspecialchars($ac['aircrafttailnumber'] ?? ''); ?>" data-type="<?php echo htmlspecialchars($ac['aircraft_type'] ?? ''); ?>">
                                    <td>
                                        <strong><?php echo htmlspecialchars($ac['aircrafttailnumber'] ?? '—'); ?></strong>
                                    </td>
                                    <td class="text-secondary"><?php echo htmlspecialchars($ac['aircraft_type'] ?? '—'); ?></td>
                                    <td class="text-nowrap">
                                        <?php if ($ac['current_aftt_hours'] !== null): ?>
                                            <?php echo number_format((float)$ac['current_aftt_hours'], 1); ?> hrs
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-nowrap">
                                        <?php if (!empty($ac['maintenance_time_basis'])): ?>
                                            <?php
                                            $basis = $ac['maintenance_time_basis'];
                                            $label = $basis === 'DO_NOT_TRACK' ? 'Do not track' : $basis;
                                            ?>
                                            <span class="badge bg-secondary-lt text-secondary-lt-fg"><?php echo htmlspecialchars($label); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php $cnt = (int)($ac['inspection_count'] ?? 0); ?>
                                        <?php if ($cnt > 0): ?>
                                            <span class="badge bg-blue-lt text-blue-lt-fg"><?php echo $cnt; ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">0</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                        $status = $ac['critical_status'] ?? null;
                                        if ($status === 'DUE'): ?>
                                            <span class="badge bg-danger-lt text-danger-lt-fg">DUE</span>
                                        <?php elseif ($status === 'DUE_SOON'): ?>
                                            <span class="badge bg-warning-lt text-warning-lt-fg">DUE SOON</span>
                                        <?php elseif ($status === 'OK'): ?>
                                            <span class="badge bg-success-lt text-success-lt-fg">OK</span>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-list flex-row flex-nowrap">
                                            <a href="<?php echo site_url('Maintenance/Status'); ?>?aircraft=<?php echo (int)$ac['id']; ?>" class="btn btn-sm btn-outline-primary">Status</a>
                                            <?php if ($can_view_aftt): ?>
                                            <a href="<?php echo site_url('Maintenance/AfttHistory'); ?>?aircraft=<?php echo (int)$ac['id']; ?>" class="btn btn-sm btn-outline-secondary">AFTT History</a>
                                            <?php endif; ?>
                                            <?php if ($can_manage_aftt): $hasBaseline = $ac['current_aftt_hours'] !== null; ?>
                                            <button type="button" class="btn btn-sm btn-outline-warning btn-correction"
                                                data-bs-toggle="modal"
                                                data-bs-target="#afttCorrectionModal"
                                                data-id="<?php echo (int)$ac['id']; ?>"
                                                data-tail="<?php echo htmlspecialchars($ac['aircrafttailnumber'] ?? ''); ?>"
                                                data-aftt="<?php echo $hasBaseline ? number_format((float)$ac['current_aftt_hours'], 1, '.', '') : ''; ?>"
                                                data-basis="<?php echo htmlspecialchars($ac['maintenance_time_basis'] ?? '—'); ?>"
                                                title="<?php echo $hasBaseline ? 'Add AFTT Correction' : 'Sync required first'; ?>"
                                                <?php echo $hasBaseline ? '' : 'disabled'; ?>>
                                                Correction
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($can_manage_aftt): ?>
<!-- AFTT Correction Modal (RBAC: AFTT MANAGE) -->
<div class="modal modal-blur fade" id="afttCorrectionModal" tabindex="-1" aria-labelledby="afttCorrectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="afttCorrectionModalLabel">AFTT Correction (PRM)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="afttCorrectionForm">
                <div class="modal-body">
                    <div class="alert alert-secondary small mb-3">
                        Controlled correction to aircraft Total Time (AFTT). Use only when source records cannot be corrected (e.g. logbook reconciliation). All corrections are logged.
                    </div>

                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Aircraft</label>
                                    <input type="text" class="form-control" id="afttAircraftDisplay" readonly disabled>
                                    <input type="hidden" name="aircraft_id" id="afttAircraftId">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Current AFTT (hrs)</label>
                                    <input type="text" class="form-control" id="afttCurrentDisplay" readonly disabled>
                                    <input type="hidden" id="afttCurrent">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Time Basis</label>
                                    <input type="text" class="form-control" id="afttBasisDisplay" readonly disabled>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="afttAdjustment" class="form-label">Adjustment (Hours) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="afttAdjustment" name="adjustment_hours"
                                inputmode="decimal" step="0.01" placeholder="e.g. -0.20 or +0.50" required>
                            <div class="form-text">Negative value reduces AFTT.</div>
                        </div>
                        <div class="col-md-8">
                            <label for="afttReason" class="form-label">Reason (Required, min 10 chars) <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="afttReason" name="reason" rows="3" minlength="10"
                                placeholder="e.g. Reconciled with airframe logbook entry dated 01/15/2026." required></textarea>
                        </div>
                        <div class="col-12">
                            <label for="afttReference" class="form-label">Reference (Optional)</label>
                            <input type="text" class="form-control" id="afttReference" name="reference"
                                placeholder="Logbook page, Work Order #, etc.">
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-body">
                            <h6 class="mb-2">Preview</h6>
                            <div class="row g-2 small">
                                <div class="col-md-4">
                                    <div class="text-muted">Current AFTT</div>
                                    <div><span id="prevCurrent">0</span> hrs</div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-muted">Adjustment</div>
                                    <div><span id="prevAdj">0.00</span> hrs</div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-muted fw-semibold">New AFTT</div>
                                    <div class="fw-semibold"><span id="prevNew">0</span> hrs</div>
                                </div>
                            </div>
                            <hr class="my-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="afttConfirm" required>
                                <label class="form-check-label" for="afttConfirm">
                                    I confirm this correction is accurate and supported by aircraft records.
                                </label>
                            </div>
                            <div id="largeCorrectionWarning" class="alert alert-warning mt-3 d-none">
                                <div class="fw-semibold">Large correction detected.</div>
                                <div class="small">Verify records. Second confirmation required for adjustments over 5.00 hours.</div>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" value="1" id="afttConfirmLarge">
                                    <label class="form-check-label" for="afttConfirmLarge">
                                        I confirm this large correction is necessary and documented.
                                    </label>
                                </div>
                            </div>
                            <input type="hidden" name="current_aftt_before" id="afttBeforeHidden">
                            <input type="hidden" name="computed_aftt_after" id="afttAfterHidden">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</a>
                    <button type="submit" class="btn btn-primary ms-auto" id="afttSaveBtn">Save Correction</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var search = document.getElementById('searchAircraft');
    var rows = document.querySelectorAll('.aircraft-row');
    if (search && rows.length > 0) {
        search.addEventListener('input', function() {
            var q = (this.value || '').toLowerCase().trim();
            rows.forEach(function (row) {
                var tail = (row.getAttribute('data-tail') || '').toLowerCase();
                var type = (row.getAttribute('data-type') || '').toLowerCase();
                var show = !q || tail.indexOf(q) >= 0 || type.indexOf(q) >= 0;
                row.style.display = show ? '' : 'none';
            });
        });
    }

    // AFTT Correction modal
    var correctionModal = document.getElementById('afttCorrectionModal');
    var correctionForm = document.getElementById('afttCorrectionForm');
    if (correctionModal && correctionForm) {
        var aircraftIdEl = document.getElementById('afttAircraftId');
        var aircraftDisplayEl = document.getElementById('afttAircraftDisplay');
        var currentDisplayEl = document.getElementById('afttCurrentDisplay');
        var currentHiddenEl = document.getElementById('afttCurrent');
        var basisDisplayEl = document.getElementById('afttBasisDisplay');
        var adjustmentEl = document.getElementById('afttAdjustment');
        var reasonEl = document.getElementById('afttReason');
        var referenceEl = document.getElementById('afttReference');
        var prevCurrentEl = document.getElementById('prevCurrent');
        var prevAdjEl = document.getElementById('prevAdj');
        var prevNewEl = document.getElementById('prevNew');
        var afterHiddenEl = document.getElementById('afttAfterHidden');
        var beforeHiddenEl = document.getElementById('afttBeforeHidden');
        var largeWarnEl = document.getElementById('largeCorrectionWarning');
        var confirmLargeEl = document.getElementById('afttConfirmLarge');

        // Populate modal when shown (data-bs-toggle opens it; we fill from triggering button)
        correctionModal.addEventListener('shown.bs.modal', function(event) {
            var btn = event.relatedTarget;
            if (!btn || !btn.classList.contains('btn-correction')) return;
            var id = btn.getAttribute('data-id');
            var tail = btn.getAttribute('data-tail') || '—';
            var aftt = btn.getAttribute('data-aftt') || '0';
            var basis = btn.getAttribute('data-basis') || '—';
            var basisLabel = basis === 'DO_NOT_TRACK' ? 'Do not track' : basis;

            aircraftIdEl.value = id;
            aircraftDisplayEl.value = tail;
            currentDisplayEl.value = aftt;
            currentHiddenEl.value = aftt;
            basisDisplayEl.value = basisLabel;
            prevCurrentEl.textContent = aftt;
            prevAdjEl.textContent = '0.00';
            prevNewEl.textContent = aftt;
            afterHiddenEl.value = aftt;
            beforeHiddenEl.value = aftt;
            adjustmentEl.value = '';
            reasonEl.value = '';
            referenceEl.value = '';
            if (confirmLargeEl) { confirmLargeEl.checked = false; confirmLargeEl.required = false; }
            document.getElementById('afttConfirm').checked = false;
            if (largeWarnEl) largeWarnEl.classList.add('d-none');
            correctionForm.classList.remove('was-validated');
        });

        function toNum(v) {
            if (v == null || v === '') return 0;
            var s = String(v).replace(/,/g, '');
            var n = parseFloat(s);
            return isFinite(n) ? n : 0;
        }
        function fmt(n) {
            return (Math.round(n * 100) / 100).toFixed(2);
        }
        function updatePreview() {
            var current = toNum(currentHiddenEl.value);
            var adjRaw = (adjustmentEl.value || '').trim();
            var adj = toNum(adjRaw);
            prevCurrentEl.textContent = fmt(current);
            prevAdjEl.textContent = (adj >= 0 ? '+' : '') + fmt(adj);
            var newVal = current + adj;
            prevNewEl.textContent = fmt(newVal);
            afterHiddenEl.value = fmt(newVal);
            var isLarge = Math.abs(adj) > 5.0;
            if (largeWarnEl) {
                if (isLarge) {
                    largeWarnEl.classList.remove('d-none');
                    if (confirmLargeEl) confirmLargeEl.required = true;
                } else {
                    largeWarnEl.classList.add('d-none');
                    if (confirmLargeEl) { confirmLargeEl.checked = false; confirmLargeEl.required = false; }
                }
            }
            if (adjRaw.length === 0 || Math.abs(adj) < 0.000001) {
                adjustmentEl.setCustomValidity('Adjustment must be non-zero.');
            } else {
                adjustmentEl.setCustomValidity('');
            }
        }
        adjustmentEl.addEventListener('input', updatePreview);

        correctionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            updatePreview();
            var adj = toNum(adjustmentEl.value);
            var needsSecondConfirm = Math.abs(adj) > 5.0;
            if (needsSecondConfirm && confirmLargeEl && !confirmLargeEl.checked) {
                confirmLargeEl.focus();
                correctionForm.classList.add('was-validated');
                return;
            }
            var reason = (reasonEl.value || '').trim();
            if (reason.length < 10) {
                reasonEl.setCustomValidity('Reason must be at least 10 characters.');
            } else {
                reasonEl.setCustomValidity('');
            }
            if (!correctionForm.checkValidity()) {
                correctionForm.classList.add('was-validated');
                return;
            }

            var btn = document.getElementById('afttSaveBtn');
            var origText = btn ? btn.innerHTML : '';
            if (btn) btn.disabled = true;
            if (btn) btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving…';

            var fd = new FormData(correctionForm);
            fd.append('<?php echo htmlspecialchars($csrf_token ?? ''); ?>', '<?php echo htmlspecialchars($csrf_hash ?? ''); ?>');

            fetch('<?php echo site_url("Maintenance/SaveCorrection"); ?>', {
                method: 'POST',
                body: fd,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.success) {
                    var closeBtn = correctionModal.querySelector('[data-bs-dismiss="modal"]');
                    if (closeBtn) closeBtn.click();
                    window.location.reload();
                } else {
                    alert(data.message || 'Error saving correction');
                }
            })
            .catch(function(err) {
                alert('Error: ' + (err.message || 'Network error'));
            })
            .finally(function() {
                if (btn) { btn.disabled = false; btn.innerHTML = origText; }
            });
        });
    }
});
</script>
