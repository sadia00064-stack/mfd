<?php
$thour = $Aircraft->initialtime / 60;
$ttext = '';
if ($Aircraft->trackmaintenancetime === 'HOBBS meter') {
    $ttext = 'HOBBS';
    $thour = number_format((double)$thour, 1);
} elseif ($Aircraft->trackmaintenancetime === 'Off/On time') {
    $ttext = '';
    $thour = number_format((double)$thour, 1);
} else {
    $thour = 0.0;
}
$sel = function($a, $b) { return ($a === $b) ? ' selected' : ''; };
$opsTooltips = [
    'VFR' => 'Aircraft and crew are authorized and equipped for VFR operations in accordance with applicable regulations. Operator is responsible for maintaining required approvals and equipment.',
    'IFR' => 'Aircraft and crew are authorized and equipped for IFR operations. This selection reflects operator-declared authorization; FAA approval is maintained outside the system.',
    'RVSM' => 'RVSM authorization exists for this aircraft/operator. Supporting FAA approvals, maintenance programs, and training requirements are managed outside this system.',
    'MNSP' => 'MNPS authorization exists. Operator is responsible for ensuring current compliance with applicable approvals and navigation requirements.',
    'ETOPS' => 'ETOPS authorization exists in accordance with the operator\'s FAA approvals. This system records declared authorization but does not grant ETOPS approval.',
];
?>
<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Adjust Aircraft</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="frmAdjust" method="post">
            <div class="modal-body">
                <input type="hidden" id="drpID" name="drpID" value="<?php echo (int)$Aircraft->id; ?>" />
                <input type="hidden" id="drpMaintenance" name="drpMaintenance" value="<?php echo htmlspecialchars($Aircraft->trackmaintenancetime ?? ''); ?>" />
                <input type="hidden" id="adjICycle" name="adjICycle" value="<?php echo (int)($Aircraft->initialcycles ?? 0); ?>" />
                <input type="hidden" id="adjChours" name="adjChours" value="<?php echo htmlspecialchars($Aircraft->initialtime ?? 0); ?>" />

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Aircraft Registration</label>
                        <input type="text" id="adjRegNumber" name="adjRegNumber" class="form-control" value="<?php echo htmlspecialchars($Aircraft->aircrafttailnumber ?? ''); ?>" readonly />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <select name="adjCategory" class="form-select" id="adjCategory">
                            <option value="airplane"<?php echo $sel($Aircraft->category ?? '', 'airplane'); ?>>Airplane</option>
                            <option value="rotocraft"<?php echo $sel($Aircraft->category ?? '', 'rotocraft'); ?>>Rotorcraft</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Class</label>
                        <select name="adjClass" class="form-select" id="adjClass">
                            <option value="single-engine-land"<?php echo $sel($Aircraft->class ?? '', 'single-engine-land'); ?>>Single-engine land</option>
                            <option value="multi-engine-land"<?php echo $sel($Aircraft->class ?? '', 'multi-engine-land'); ?>>Multi-engine land</option>
                            <option value="single-engine-sea"<?php echo $sel($Aircraft->class ?? '', 'single-engine-sea'); ?>>Single-engine sea</option>
                            <option value="multi-engine-sea"<?php echo $sel($Aircraft->class ?? '', 'multi-engine-sea'); ?>>Multi-engine sea</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Default Leg Type</label>
                        <?php echo $LegTypes ?? ''; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Track Maintenance Time</label>
                        <?php echo $MOptions ?? ''; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Current Cycle</label>
                        <input type="text" id="adjCCycle" name="adjCCycle" class="form-control" value="<?php echo (int)(($Aircraft->totalCycles ?? 0) + ($Aircraft->initialcycles ?? 0)); ?>" readonly />
                    </div>
                    <div class="col-md-6" id="dvHobbs1" style="display:none;">
                        <label class="form-label">Current Hours</label>
                        <input type="number" step="0.1" value="<?php echo htmlspecialchars($Aircraft->startmaintenence ?? ''); ?>" class="form-control" id="txStartMaint1" name="txStartMaint1" readonly style="background-color: var(--tblr-bg-surface-secondary);" />
                    </div>
                </div>

                <div class="hr-text my-3">Weight & Balance</div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Max Take Off Weight</label>
                        <input type="number" id="txMaxtakeoff1" name="txMaxtakeoff1" value="<?php echo htmlspecialchars($Aircraft->maxtakeoff ?? ''); ?>" class="form-control" />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Max Landing Weight</label>
                        <input type="number" id="txMaxlanding1" name="txMaxlanding1" value="<?php echo htmlspecialchars($Aircraft->maxlanding ?? ''); ?>" class="form-control" />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Forward CG Limit</label>
                        <input type="number" id="txFwdCG1" name="txFwdCG1" value="<?php echo htmlspecialchars($Aircraft->fwdCG ?? ''); ?>" class="form-control" />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Aft CG Limit</label>
                        <input type="number" id="txAftCG1" name="txAftCG1" value="<?php echo htmlspecialchars($Aircraft->aftCG ?? ''); ?>" class="form-control" />
                    </div>
                </div>

                <div class="hr-text my-3">Operational Authorization</div>
                <div class="mb-3">
                    <style>#mdAdjust .form-selectgroup-ops-compact .form-selectgroup-label { padding: 0.35rem 0.75rem; }</style>
                    <div class="form-selectgroup form-selectgroup-boxes form-selectgroup-ops-compact d-flex flex-wrap">
                        <label class="form-selectgroup-item" title="<?php echo htmlspecialchars($opsTooltips['VFR'] ?? ''); ?>">
                            <input type="checkbox" name="operations1[]" value="VFR" class="form-selectgroup-input" id="adj_vfr">
                            <span class="form-selectgroup-label">VFR</span>
                        </label>
                        <label class="form-selectgroup-item" title="<?php echo htmlspecialchars($opsTooltips['IFR'] ?? ''); ?>">
                            <input type="checkbox" name="operations1[]" value="IFR" class="form-selectgroup-input" id="adj_ifr">
                            <span class="form-selectgroup-label">IFR</span>
                        </label>
                        <label class="form-selectgroup-item" title="<?php echo htmlspecialchars($opsTooltips['RVSM'] ?? ''); ?>">
                            <input type="checkbox" name="operations1[]" value="RVSM" class="form-selectgroup-input" id="adj_rvsm">
                            <span class="form-selectgroup-label">RVSM</span>
                        </label>
                        <label class="form-selectgroup-item" title="<?php echo htmlspecialchars($opsTooltips['MNSP'] ?? ''); ?>">
                            <input type="checkbox" name="operations1[]" value="MNSP" class="form-selectgroup-input" id="adj_mnsp">
                            <span class="form-selectgroup-label">MNSP</span>
                        </label>
                        <label class="form-selectgroup-item" title="<?php echo htmlspecialchars($opsTooltips['ETOPS'] ?? ''); ?>">
                            <input type="checkbox" name="operations1[]" value="ETOPS" class="form-selectgroup-input" id="adj_etops">
                            <span class="form-selectgroup-label">ETOPS</span>
                        </label>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Additional Operational Authorization</label>
                    <div id="customOperationsContainer1">
                        <div class="input-group mb-2">
                            <input name="custom_operations1[]" type="text" class="form-control" placeholder="Enter additional declared authorization (e.g., CPDLC, RNP AR, NAT HLA)" autocomplete="off">
                            <button type="button" class="btn btn-outline-primary" onclick="addCustomOperation1()">+</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="UpdateAdjust()">Save</button>
            </div>
        </form>
    </div>
</div>

<script>
(function() {
    var baseUrl = '<?php echo addslashes(base_url()); ?>';
    var edtOpt = document.getElementById('edtMOption');
    if (edtOpt) {
        edtOpt.addEventListener('change', function() {
            var v = this.value;
            var dv = document.getElementById('dvHobbs1');
            if (dv) dv.style.display = (v === 'HOBBS meter' || v === 'track by meter') ? '' : 'none';
        });
        var v = edtOpt.value;
        var dv = document.getElementById('dvHobbs1');
        if (dv) dv.style.display = (v === 'HOBBS meter' || v === 'track by meter') ? '' : 'none';
    }

    window.addCustomOperation1 = function(value, isFirstRow) {
        value = value || '';
        isFirstRow = (isFirstRow !== false);
        var c = document.getElementById('customOperationsContainer1');
        if (!c) return;
        var div = document.createElement('div');
        div.className = 'input-group mb-2';
        div.innerHTML = '<input name="custom_operations1[]" type="text" class="form-control" placeholder="Enter additional declared authorization (e.g., CPDLC, RNP AR, NAT HLA)" value="' + value.replace(/"/g, '&quot;') + '" autocomplete="off">' +
            '<button type="button" class="btn ' + (isFirstRow ? 'btn-outline-primary' : 'btn-outline-danger') + '" onclick="' + (isFirstRow ? 'addCustomOperation1()' : 'this.closest(\'.input-group\').remove()') + '">' + (isFirstRow ? '+' : '−') + '</button>';
        c.appendChild(div);
    };

    window.removeCustomOperation = function(btn) {
        var g = btn.closest('.input-group');
        if (g) g.remove();
    };

    window.UpdateAdjust = function() {
        var ops = [];
        document.querySelectorAll('#frmAdjust input[name="operations1[]"]:checked').forEach(function(c) { ops.push(c.value); });
        document.querySelectorAll('#frmAdjust input[name="custom_operations1[]"]').forEach(function(i) { if (i.value.trim()) ops.push(i.value.trim()); });
        var fd = new FormData(document.getElementById('frmAdjust'));
        fd.append('operations', JSON.stringify(ops));
        fd.append('Adjust', 'adjust');
        var btn = document.querySelector('#frmAdjust button[onclick="UpdateAdjust()"]');
        if (btn) btn.disabled = true;
        fetch(baseUrl + 'Aircraft/SaveAdjustFlight', { method: 'POST', body: fd })
            .then(function(r) { return r.text(); })
            .then(function(resp) {
                if (btn) btn.disabled = false;
                if (resp === 'Success') {
                    var msg = 'This system records operator-declared operational authorizations. It does not grant, approve, or certify FAA operational authority.';
                    if (typeof Swal !== 'undefined') Swal.fire('Saved', msg, 'success');
                    else alert('Saved.\n\n' + msg);
                    var closeBtn = document.querySelector('#mdAdjust [data-bs-dismiss="modal"]');
                    if (closeBtn) closeBtn.click();
                    if (typeof ac_table !== 'undefined' && ac_table && ac_table.ajax) ac_table.ajax.reload();
                    if (typeof mp_table !== 'undefined' && mp_table && mp_table.ajax) mp_table.ajax.reload();
                } else {
                    if (typeof Swal !== 'undefined') Swal.fire('Error', resp || 'Error', 'error');
                    else alert(resp || 'Error');
                }
            })
            .catch(function() {
                if (btn) btn.disabled = false;
                if (typeof Swal !== 'undefined') Swal.fire('Error', 'Request failed', 'error');
                else alert('Request failed');
            });
    };

    fetch(baseUrl + 'Aircraft/getOperations?aircraft_id=<?php echo (int)$Aircraft->id; ?>')
        .then(function(r) { return r.json(); })
        .then(function(data) {
            var defs = data.default_operations || [];
            var customs = data.custom_operations || [];
            ['VFR','IFR','RVSM','MNSP','ETOPS'].forEach(function(v) {
                var el = document.getElementById('adj_' + v.toLowerCase());
                if (el) el.checked = defs.indexOf(v) >= 0;
            });
            var c = document.getElementById('customOperationsContainer1');
            if (c) {
                c.innerHTML = '';
                if (customs.length) {
                    customs.forEach(function(val, i) { addCustomOperation1(val, i === 0); });
                } else {
                    addCustomOperation1('', true);
                }
            }
        })
        .catch(function() {
            var c = document.getElementById('customOperationsContainer1');
            if (c && c.children.length === 0) addCustomOperation1('', true);
        });
})();
</script>
