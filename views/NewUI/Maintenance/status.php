<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Maintenance</div>
                <h2 class="page-title">Maintenance Status</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <span class="badge bg-blue-lt text-blue-lt-fg">Read Only</span>
            </div>
        </div>
    </div>
</div>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <!-- Status Banner -->
            <div class="col-12">
                <div class="alert alert-blue border-0 rounded-3 d-flex align-items-center" role="alert">
                    <div class="flex-grow-1">
                        <h3 class="mb-1">Maintenance Status (Read Only)</h3>
                        <p class="mb-0">Inspection tracking is maintained by your PRM. Contact PRM for updates.</p>
                    </div>
                    <div class="ms-auto">
                        <span class="badge bg-blue-lt text-blue-lt-fg">Operator • Read Only</span>
                    </div>
                </div>
            </div>

            <!-- Filter Card -->
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label" for="aircraftSelect">Aircraft Registration Number</label>
                                <select class="form-select" id="aircraftSelect" name="aircraft">
                                    <option value="">Select...</option>
                                    <?php foreach (isset($aircraft) ? $aircraft : [] as $ac): ?>
                                    <option value="<?= (int)$ac['id'] ?>" <?= (isset($selected_aircraft_id) && $selected_aircraft_id == $ac['id']) ? 'selected' : '' ?>><?= htmlspecialchars($ac['aircrafttailnumber'] ?? '') ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <script>
                        (function(){
                            var base = '<?= base_url('Maintenance/Status') ?>';
                            document.getElementById('aircraftSelect').addEventListener('change', function(){
                                var v = this.value;
                                if (v) window.location = base + '?aircraft=' + encodeURIComponent(v);
                            });
                        })();
                        </script>
                    </div>
                </div>
            </div>

            <?php if (!empty($selected_aircraft_id)): ?>
            <!-- Stats Tiles -->
            <div class="col-12">
                <div class="row row-cards">
                    <div class="col-md-4">
                        <div class="card border">
                            <div class="card-body">
                                <div class="text-truncate">
                                    <small class="text-muted text-uppercase fw-semibold">Current AFTT</small>
                                </div>
                                <div class="h3 mb-1 mt-2"><?= isset($baseline['current_aftt_hours']) ? number_format((float)$baseline['current_aftt_hours'], 1) . ' hrs' : '—' ?></div>
                                <small class="text-muted">Computed from baseline + flight logs</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border">
                            <div class="card-body">
                                <div class="text-truncate">
                                    <small class="text-muted text-uppercase fw-semibold">Maintenance Time Basis</small>
                                </div>
                                <div class="h3 mb-1 mt-2"><?= isset($baseline['maintenance_time_basis']) ? htmlspecialchars($baseline['maintenance_time_basis']) : '—' ?></div>
                                <small class="text-muted">Used for hour-based inspections</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border">
                            <div class="card-body">
                                <div class="text-truncate">
                                    <small class="text-muted text-uppercase fw-semibold">Overall Status</small>
                                </div>
                                <?php
                                $inspList = isset($inspections) ? $inspections : [];
                                $worst = null;
                                foreach ($inspList as $i) {
                                    if (isset($i['status']) && $i['status'] === 'DUE') { $worst = 'DUE'; break; }
                                    if (isset($i['status']) && $i['status'] === 'DUE_SOON' && ($worst === null || $worst === 'OK')) $worst = 'DUE_SOON';
                                    if (isset($i['status']) && $i['status'] === 'OK' && $worst === null) $worst = 'OK';
                                }
                                $cls = $worst === 'DUE' ? 'bg-danger-lt' : ($worst === 'DUE_SOON' ? 'bg-warning-lt' : ($worst === 'OK' ? 'bg-success-lt' : ''));
                                ?>
                                <div class="h3 mb-1 mt-2"><?php if ($worst !== null): ?><span class="badge <?= $cls ?>"><?= htmlspecialchars(str_replace('_', ' ', $worst)) ?></span><?php else: ?><span class="text-muted">—</span><?php endif; ?></div>
                                <small class="text-muted">Based on the most critical item</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Inspections Table Card -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <h3 class="card-title mb-0">Inspection Status</h3>
                            <span class="badge bg-blue-lt text-blue-lt-fg">Read Only</span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Inspection Item</th>
                                    <th>Reference</th>
                                    <th class="text-nowrap">Next Due</th>
                                    <th class="text-nowrap">Remaining</th>
                                    <th>Status</th>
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
                                <tr>
                                    <td><?= htmlspecialchars($i['name'] ?? '') ?></td>
                                    <td><?= $ref ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($i['next_due_display'] ?? '—') ?></td>
                                    <td class="text-nowrap"><?= htmlspecialchars($i['remaining_display'] ?? '—') ?></td>
                                    <td><span class="badge <?= $cls ?>"><?= htmlspecialchars(str_replace('_', ' ', $i['status'] ?? '—')) ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($inspections)): ?>
                                <tr><td colspan="5" class="text-muted text-center py-4">No inspections for this aircraft.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <p class="text-muted mb-0">Select an aircraft to see maintenance status and inspections.</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Info Box -->
            <div class="col-12">
                <div class="alert alert-info border-0 rounded-3" role="alert">
                    <div class="d-flex">
                        <div>
                            <h4 class="alert-title mb-2">Need to update an inspection?</h4>
                            <p class="mb-0">Inspection intervals and last-completed values are controlled by your PRM. If you believe something is incorrect, contact your PRM to review aircraft records and update inspection tracking.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
