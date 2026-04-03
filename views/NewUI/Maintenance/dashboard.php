<?php
/**
 * Maintenance Dashboard — fleet overview, critical inspections (All)
 * Tabler-based, live data from MaintenanceModel.
 */
// Display first name for greeting; fallback to username if firstname empty
$displayName = !empty(trim($user['firstname'] ?? '')) ? trim($user['firstname']) : (isset($user['username']) ? trim($user['username']) : '');
$userName = $displayName !== '' ? htmlspecialchars($displayName) : 'User';
$operatorName = isset($user['custid']) ? 'Operator #' . (int)$user['custid'] : 'Operator';
$roleLabel = isset($userRole) && $userRole !== '' ? $userRole : (!empty($is_operator) ? 'Admin' : 'PIC (Pilot)');
$currentDate = date('l, F j, Y');

$fleetStatus = $fleetStatus ?? ['ok' => 0, 'due_soon' => 0, 'overdue' => 0, 'total' => 0];
$notLegalSummary = $notLegalSummary ?? null;
$earliestDue = $earliestDue ?? null;
$lastUpdated = $lastUpdated ?? null;
$criticalInspections = $criticalInspections ?? [];
$chartLabels = $chartLabels ?? [];
$chartData = $chartData ?? [];
$activities = $activities ?? [];
?>
<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Maintenance</div>
                <h2 class="page-title">Dashboard</h2>
            </div>
        </div>
    </div>
</div>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <!-- Welcome Banner -->
            <div class="col-12">
                <div class="alert alert-blue border-0 rounded-3 d-flex align-items-center" role="alert">
                    <div class="flex-grow-1">
                        <h3 class="mb-1">Welcome back, <?php echo $userName; ?>!</h3>
                        <p class="mb-0"><?php echo $currentDate; ?> • Fleet Overview Dashboard</p>
                    </div>
                    <div class="ms-auto">
                        <span class="badge bg-blue-lt text-blue-lt-fg me-1"><?php echo $operatorName; ?></span>
                        <span class="badge bg-blue-lt text-blue-lt-fg"><?php echo $roleLabel; ?></span>
                    </div>
                </div>
            </div>

            <!-- Fleet Status Overview — 4 stat cards -->
            <div class="col-12">
                <div class="row row-deck row-cards">
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-muted small text-uppercase fw-semibold">Fleet Status</div>
                                <div class="h4 mt-2 mb-1"><?php echo $fleetStatus['ok']; ?> OK / <?php echo $fleetStatus['due_soon']; ?> Due Soon / <?php echo $fleetStatus['overdue']; ?> Overdue</div>
                                <div class="text-muted small">Aircraft maintenance overview</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-muted small text-uppercase fw-semibold">Not Legal Aircraft</div>
                                <div class="h4 mt-2 mb-1"><?php echo $fleetStatus['overdue']; ?></div>
                                <?php if ($notLegalSummary): ?>
                                <div class="text-danger small"><?php echo htmlspecialchars($notLegalSummary['label']); ?></div>
                                <div class="text-danger small"><?php echo htmlspecialchars($notLegalSummary['remaining']); ?></div>
                                <?php else: ?>
                                <div class="text-success small">No overdue inspections</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-muted small text-uppercase fw-semibold">Earliest Due</div>
                                <?php if ($earliestDue): ?>
                                <div class="h4 mt-2 mb-1 text-break"><?php echo htmlspecialchars($earliestDue['label']); ?></div>
                                <div class="small <?php echo $earliestDue['is_overdue'] ? 'text-danger' : 'text-warning'; ?>"><?php echo htmlspecialchars($earliestDue['remaining']); ?></div>
                                <?php else: ?>
                                <div class="text-muted small mt-2">No upcoming inspections</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="text-muted small text-uppercase fw-semibold">Last Updated</div>
                                <?php if ($lastUpdated): ?>
                                <div class="h4 mt-2 mb-1"><?php echo htmlspecialchars($lastUpdated['timestamp']); ?></div>
                                <div class="text-success small"><?php echo htmlspecialchars($lastUpdated['message']); ?></div>
                                <?php else: ?>
                                <div class="text-muted small mt-2">No recent updates</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Critical Inspections Table -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Most Critical Inspections</h3>
                        <?php if (!empty($is_operator)): ?>
                        <div class="card-actions">
                            <a href="<?php echo base_url('Maintenance/Inspections'); ?>" class="btn btn-primary btn-sm">Manage Inspections</a>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">Sorted by urgency — overdue and due soon items first</p>
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>Aircraft</th>
                                        <th>Inspection</th>
                                        <th class="text-nowrap">Next Due</th>
                                        <th class="text-nowrap">Remaining</th>
                                        <th>Status</th>
                                        <th class="w-1"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($criticalInspections as $item): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($item['aircrafttailnumber'] ?? $item['aircraft'] ?? ''); ?></strong></td>
                                        <td><?php echo htmlspecialchars($item['name'] ?? $item['inspection'] ?? ''); ?></td>
                                        <td class="text-nowrap"><?php echo htmlspecialchars($item['next_due_display'] ?? $item['next_due'] ?? '—'); ?></td>
                                        <td class="text-nowrap"><?php echo htmlspecialchars($item['remaining_display'] ?? $item['remaining'] ?? '—'); ?></td>
                                        <td>
                                            <?php
                                            $badgeClass = 'bg-success-lt text-success-lt-fg';
                                            $badgeText = 'OK';
                                            if ($item['status'] === 'DUE') {
                                                $badgeClass = 'bg-danger-lt text-danger-lt-fg';
                                                $badgeText = 'OVERDUE';
                                            } elseif ($item['status'] === 'DUE_SOON') {
                                                $badgeClass = 'bg-warning-lt text-warning-lt-fg';
                                                $badgeText = 'DUE SOON';
                                            }
                                            ?>
                                            <span class="badge <?php echo $badgeClass; ?>"><?php echo $badgeText; ?></span>
                                        </td>
                                        <td>
                                            <a href="<?php echo base_url('Maintenance/Status'); ?>?aircraft=<?php echo (int)($item['aircraft_id'] ?? 0); ?>" class="btn btn-ghost-primary btn-icon btn-sm" title="View Status">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Inspections Chart + Recent Activity -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Upcoming Inspections (next 60 days)</h3>
                        <div class="card-actions">
                            <span class="badge bg-warning-lt text-warning-lt-fg">Calendar-based only</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="chart-upcoming-inspections" style="height: 280px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Activity</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-3">Latest updates and changes across your fleet</p>
                        <div class="list-group list-group-flush list-group-hoverable">
                            <?php foreach ($activities as $a): ?>
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="avatar avatar-sm bg-<?php echo $a['color']; ?>-lt text-<?php echo $a['color']; ?>-lt-fg rounded">
                                            <?php if ($a['icon'] === 'tool'): ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 10h3v-3l-3.5 -3.5a6 6 0 0 1 8 8l-3.5 3.5" /><path d="M17 10h-3v3l3.5 3.5a6 6 0 0 1 -8 -8l3.5 -3.5" /></svg>
                                            <?php elseif ($a['icon'] === 'clock'): ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M12 7v5l4 2" /></svg>
                                            <?php elseif ($a['icon'] === 'alert-triangle'): ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v4" /><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" /><path d="M12 16h.01" /></svg>
                                            <?php else: ?>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 8l4 -4" /><path d="M4 16l4 4" /><path d="M20 8l-4 -4" /><path d="M20 16l-4 4" /><path d="M8 4l4 4l4 -4" /><path d="M8 20l4 4l4 -4" /></svg>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="text-reset d-block"><?php echo htmlspecialchars($a['message']); ?></div>
                                        <?php if (!empty($a['tail'])): ?>
                                        <div class="text-muted small"><?php echo htmlspecialchars($a['tail']); ?></div>
                                        <?php endif; ?>
                                        <div class="text-muted small"><?php echo htmlspecialchars($a['time']); ?></div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var chartEl = document.getElementById('chart-upcoming-inspections');
    if (!chartEl) return;

    var labels = <?php echo json_encode(!empty($chartLabels) ? $chartLabels : ['No data']); ?>;
    var data = <?php echo json_encode(!empty($chartData) ? $chartData : [0]); ?>;

    new ApexCharts(chartEl, {
        chart: {
            type: 'bar',
            height: 280,
            toolbar: { show: false },
            fontFamily: 'inherit',
            animations: { enabled: true }
        },
        series: [{
            name: 'Inspections due',
            data: data
        }],
        xaxis: {
            categories: labels,
            labels: { style: { fontSize: '11px' } }
        },
        yaxis: {
            labels: { style: { fontSize: '11px' } },
            min: 0,
            tickAmount: 4
        },
        colors: ['var(--tblr-warning)'],
        plotOptions: {
            bar: {
                borderRadius: 4,
                columnWidth: '60%',
                distributed: false
            }
        },
        dataLabels: { enabled: false },
        legend: { show: false },
        grid: {
            borderColor: 'var(--tblr-border-color)',
            strokeDashArray: 4,
            xaxis: { lines: { show: false } },
            yaxis: { lines: { show: true } }
        }
    }).render();
});
</script>
