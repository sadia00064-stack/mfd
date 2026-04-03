<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Aircraft</div>
                <h2 class="page-title">Maintenance Management</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="#" class="btn btn-primary d-none d-sm-inline-block">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                        Add Inspection
                    </a>
                    <a href="#" class="btn btn-primary d-sm-none btn-icon" aria-label="Add Inspection">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    </a>
                </div>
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
                        <form id="inspectionFilterForm" class="row g-2 align-items-end" novalidate>
                            <div class="col-md-4">
                                <label class="form-label" for="aircraftSelect">Aircraft Registration Number</label>
                                <select class="form-select" id="aircraftSelect" name="aircraft">
                                    <option value="">Select...</option>
                                    <option value="N1">N1</option>
                                    <option value="N2">N2</option>
                                    <option value="N98DL">N98DL</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="inspectionSearch">Search</label>
                                <input type="text" class="form-control" placeholder="Search inspections..." id="inspectionSearch" name="search">
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary w-100" id="filterBtn" type="submit">Filter List</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Stats Tiles -->
            <div class="col-12">
                <div class="row row-cards">
                    <div class="col-md-4">
                        <div class="card border">
                            <div class="card-body">
                                <div class="text-truncate">
                                    <small class="text-muted text-uppercase fw-semibold">Current AFTT</small>
                                </div>
                                <div class="h3 mb-1 mt-2">7,772.5 hrs</div>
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
                                <div class="h3 mb-1 mt-2">AIR (Off–On)</div>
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
                                <div class="h3 mb-1 mt-2">
                                    <span class="badge bg-warning-lt text-warning-lt-fg">DUE SOON</span>
                                </div>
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
                        <table class="table card-table table-vcenter">
                            <caption class="visually-hidden">Inspection status list for selected aircraft</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Inspection Item</th>
                                    <th scope="col" class="text-nowrap">Reference</th>
                                    <th scope="col" class="text-nowrap">Next Due</th>
                                    <th scope="col" class="text-nowrap">Remaining</th>
                                    <th scope="col" class="text-nowrap">Status</th>
                                    <th scope="col">Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <th scope="row">
                                        <strong>100 Hour Inspection</strong>
                                    </th>
                                    <td class="text-nowrap">AM</td>
                                    <td class="text-nowrap">7,780.0 hrs (AFTT)</td>
                                    <td class="text-nowrap">7.5 hrs</td>
                                    <td class="text-nowrap">
                                        <span class="badge bg-warning-lt text-warning-lt-fg">DUE SOON</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">Verify logbook entry</small>
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <strong>Annual Inspection</strong>
                                    </th>
                                    <td class="text-nowrap">—</td>
                                    <td class="text-nowrap">04/30/2026</td>
                                    <td class="text-nowrap">102 days</td>
                                    <td class="text-nowrap">
                                        <span class="badge bg-success-lt text-success-lt-fg">OK</span>
                                    </td>
                                    <td>—</td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <strong>ELT Battery</strong>
                                    </th>
                                    <td class="text-nowrap">—</td>
                                    <td class="text-nowrap">10/14/2027</td>
                                    <td class="text-nowrap">634 days</td>
                                    <td class="text-nowrap">
                                        <span class="badge bg-success-lt text-success-lt-fg">OK</span>
                                    </td>
                                    <td>—</td>
                                </tr>
                                <tr>
                                    <th scope="row">
                                        <strong>Transponder #1</strong>
                                    </th>
                                    <td class="text-nowrap">—</td>
                                    <td class="text-nowrap">03/31/2026</td>
                                    <td class="text-nowrap">72 days</td>
                                    <td class="text-nowrap">
                                        <span class="badge bg-success-lt text-success-lt-fg">OK</span>
                                    </td>
                                    <td>—</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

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

<script>
    (function () {
        var filterForm = document.getElementById('inspectionFilterForm');

        if (!filterForm) {
            return;
        }

        filterForm.addEventListener('submit', function (event) {
            event.preventDefault();

            var searchInput = document.getElementById('inspectionSearch');
            var aircraftSelect = document.getElementById('aircraftSelect');

            var searchValue = searchInput ? searchInput.value : '';
            var aircraftValue = aircraftSelect ? aircraftSelect.value : '';

            // Placeholder for future server-side or client-side filtering implementation.
            document.dispatchEvent(
                new CustomEvent('maintenance:filter', {
                    detail: {
                        search: searchValue,
                        aircraft: aircraftValue
                    }
                })
            );
        });
    })();
</script>
