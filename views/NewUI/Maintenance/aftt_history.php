<?php
/**
 * AFTT History — maintenance_aftt_history for selected aircraft
 * Drill-down from Maintenance/AircraftList. Not in menu.
 */
$aircraft = isset($aircraft) ? $aircraft : ['aircrafttailnumber' => '—'];
$history = isset($history) ? $history : [];
$backUrl = isset($back_url) ? $back_url : site_url('Maintenance/AircraftList');
?>
<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    <a href="<?php echo htmlspecialchars($backUrl); ?>" class="text-muted">Maintenance / Aircraft List</a>
                </div>
                <h2 class="page-title">AFTT History — <?php echo htmlspecialchars($aircraft['aircrafttailnumber'] ?? '—'); ?></h2>
                <div class="text-secondary mt-1"><?php echo count($history); ?> record(s)</div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="<?php echo htmlspecialchars($backUrl); ?>" class="btn btn-outline-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0" /><path d="M5 12l6 6" /><path d="M5 12l6 -6" /></svg>
                    Back to Aircraft List
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">AFTT Change History</h3>
                        <p class="text-secondary mb-0">Baseline, flight legs, and corrections</p>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-nowrap">
                            <thead>
                                <tr>
                                    <th>Date / Time</th>
                                    <th>Type</th>
                                    <th class="text-end">Change (hrs)</th>
                                    <th class="text-end">AFTT After</th>
                                    <th>Reference</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($history)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="empty">
                                            <div class="empty-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                                            </div>
                                            <p class="empty-title">No history yet</p>
                                        </div>
                                    </td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($history as $row): ?>
                                <tr>
                                    <td class="text-nowrap text-secondary">
                                        <?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($row['created_at'] ?? ''))); ?>
                                    </td>
                                    <td>
                                        <?php
                                        $type = $row['change_type'] ?? '';
                                        if ($type === 'BASELINE'): ?>
                                            <span class="badge bg-azure-lt text-azure-lt-fg">BASELINE</span>
                                        <?php elseif ($type === 'FLIGHT'): ?>
                                            <span class="badge bg-blue-lt text-blue-lt-fg">FLIGHT</span>
                                        <?php elseif ($type === 'CORRECTION'): ?>
                                            <span class="badge bg-warning-lt text-warning-lt-fg">CORRECTION</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary-lt text-secondary-lt-fg"><?php echo htmlspecialchars($type); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end"><?php echo number_format((float)($row['change_hours'] ?? 0), 1); ?></td>
                                    <td class="text-end fw-semibold"><?php echo number_format((float)($row['aftt_after'] ?? 0), 1); ?></td>
                                    <td class="text-secondary"><?php echo htmlspecialchars($row['reference'] ?? '—'); ?></td>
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
