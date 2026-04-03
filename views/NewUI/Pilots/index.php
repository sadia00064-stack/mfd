<?php
/**
 * Pilots List — New UI (Tabler style)
 */
$actype = isset($_SESSION['AccountObject']['accounttype']) ? (int)$_SESSION['AccountObject']['accounttype'] : 0;
$accountTypeStr = isset($_SESSION['AccountType']) ? (string)$_SESSION['AccountType'] : '';
$canEdit = ($accountTypeStr !== '4' && $accountTypeStr !== '5');
$message = isset($message) ? $message : '';
$baseUrl = base_url();
?>
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="<?php echo $baseUrl; ?>assets/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Pilots</div>
                <h2 class="page-title">Pilots</h2>
                <div class="text-muted">Manage pilot records, qualifications, and status.</div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <?php if ($canEdit): ?>
                <a href="<?php echo site_url('Management?addUser=1&pilot=1'); ?>" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 5l0 14" /><path d="M5 12l14 0" /></svg>
                    Add Pilot
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">

        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-2 align-items-center">
                    <div class="col-auto">
                        <span class="text-muted">List:</span>
                    </div>
                    <div class="col-auto">
                        <div class="form-selectgroup">
                            <label class="form-selectgroup-item">
                                <input type="radio" name="rdListType" value="0" class="form-selectgroup-input" checked>
                                <span class="form-selectgroup-label">Active</span>
                            </label>
                            <label class="form-selectgroup-item">
                                <input type="radio" name="rdListType" value="1" class="form-selectgroup-input">
                                <span class="form-selectgroup-label">Inactive</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">All Pilots</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tbPilots" class="table table-vcenter card-table table-striped" style="width:100%;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Username</th>
                                <th>Hire Date</th>
                                <th>Medical Due</th>
                                <th>Email</th>
                                <th class="w-1">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Modals (empty - content via AJAX) -->
<div class="modal modal-blur fade" id="mdNotification" tabindex="-1"></div>
<div class="modal modal-blur fade" id="mdPilotLimit" tabindex="-1"></div>

<!-- Archive modal -->
<div class="modal modal-blur fade" id="mdArchive" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Archive Pilot</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="terminationForm">
                    <p>Are you sure you wish to archive this pilot?</p>
                    <p class="text-danger">IMPORTANT: FAA and regulatory retention periods exist for Part 135 Air Carriers.</p>
                    <div class="mb-3">
                        <label class="form-label">Reason</label>
                        <div class="form-selectgroup">
                            <label class="form-selectgroup-item">
                                <input type="radio" name="termination_reason" value="Resigned" class="form-selectgroup-input">
                                <span class="form-selectgroup-label">Resigned</span>
                            </label>
                            <label class="form-selectgroup-item">
                                <input type="radio" name="termination_reason" value="Medical Disqualification" class="form-selectgroup-input">
                                <span class="form-selectgroup-label">Medical Disqualification</span>
                            </label>
                            <label class="form-selectgroup-item">
                                <input type="radio" name="termination_reason" value="Professional Disqualification" class="form-selectgroup-input">
                                <span class="form-selectgroup-label">Professional Disqualification</span>
                            </label>
                            <label class="form-selectgroup-item">
                                <input type="radio" name="termination_reason" value="Fired" class="form-selectgroup-input" id="chk_fired">
                                <span class="form-selectgroup-label">Fired</span>
                            </label>
                        </div>
                    </div>
                    <div id="firedOptions" class="mb-3" style="display:none;">
                        <div class="mb-2">
                            <label class="form-label">By who</label>
                            <input type="text" class="form-control" id="txByWho" name="by_who" placeholder="Enter Name">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Rehireable?</label>
                            <div class="form-selectgroup">
                                <label class="form-selectgroup-item">
                                    <input type="radio" name="rehireable" value="Yes" class="form-selectgroup-input">
                                    <span class="form-selectgroup-label">Yes</span>
                                </label>
                                <label class="form-selectgroup-item">
                                    <input type="radio" name="rehireable" value="No" class="form-selectgroup-input">
                                    <span class="form-selectgroup-label">No</span>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" id="txDate" name="date">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Reason (optional)</label>
                        <input type="text" class="form-control" id="txReason" name="reason" placeholder="Enter reason">
                    </div>
                    <p class="text-muted small">Regulations require a reason for pilot discharge/termination, enter here if desired.</p>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">No</button>
                <button type="button" class="btn btn-primary" id="btnDoArchive">Yes</button>
            </div>
        </div>
    </div>
</div>

<button type="button" data-bs-toggle="modal" data-bs-target="#mdNotification" id="triggerMdNotification" class="d-none"></button>
<button type="button" data-bs-toggle="modal" data-bs-target="#mdPilotLimit" id="triggerMdPilotLimit" class="d-none"></button>
<button type="button" data-bs-toggle="modal" data-bs-target="#mdArchive" id="triggerMdArchive" class="d-none"></button>

<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
<script src="<?php echo $baseUrl; ?>assets/sweetalert2/dist/sweetalert2.min.js"></script>
<script>
(function () {
    var Swal = window.Swal || { fire: function(a,b,c) { var o=typeof a==='object'?a:{title:a,text:b,icon:c}; if(o.showCancelButton){ var ok=confirm((o.title||'')+(o.text?'\n\n'+o.text:'')); return Promise.resolve({isConfirmed:ok}); } alert((o.title||'')+(o.text?'\n'+o.text:'')); return Promise.resolve({isConfirmed:true}); }};
    var baseUrl = '<?php echo addslashes($baseUrl); ?>';
    var accountTypeStr = '<?php echo addslashes($accountTypeStr); ?>';
    var canEdit = accountTypeStr !== '4' && accountTypeStr !== '5';
    var pilotid = '';
    var p_table = null;

    if ('<?php echo addslashes($message); ?>') {
        Swal.fire('<?php echo addslashes($message); ?>');
    }

    document.getElementById('txDate').value = moment().format('YYYY-MM-DD');

    $('input[name=termination_reason]').on('change', function() {
        $('#firedOptions').toggle($('#chk_fired').is(':checked'));
    });

    function loadPilotsTable() {
        if (p_table) try { p_table.destroy(); } catch(e) {}
        var archive = $('input[name=rdListType]:checked').val();
        p_table = $('#tbPilots').DataTable({
            ajax: { url: baseUrl + 'MyAccount/getPilots_req?Archive=' + archive, dataSrc: 'aaData' },
            columns: [
                { data: 'ids' },
                { data: 'firstname' },
                { data: 'lastname' },
                { data: 'username' },
                {
                    data: 'datecreated',
                    render: function (d, type) {
                        if (type === 'display') {
                            if (!d) return '';
                            var m = moment(d);
                            return m.isValid() ? m.format('MM/DD/YYYY') : '';
                        }
                        if (!d) return 0;
                        var m = moment(d);
                        return m.isValid() ? m.valueOf() : 0;
                    }
                },
                {
                    data: 'due',
                    render: function (d, type) {
                        if (type === 'display') {
                            if (!d) return '';
                            var m = moment(d);
                            return m.isValid() ? m.format('MM/DD/YYYY') : '';
                        }
                        if (!d) return 0;
                        var m = moment(d);
                        return m.isValid() ? m.valueOf() : 0;
                    }
                },
                { data: 'email' },
                {
                    data: 'pilotid',
                    orderable: false,
                    render: function (data, type, full) {
                        var isArchived = full.isarchived === '1';
                        var archiveAction = isArchived ? 'UnArchive' : 'Archive';
                        var archiveClass = isArchived ? '' : ' text-danger';
                        var items = '';
                        if (canEdit) {
                            var editUserId = full.user_custid || full.pilotid;
                            if (editUserId) items += '<a href="' + baseUrl + 'Management/EditUser/' + editUserId + '" class="dropdown-item">Edit</a>';
                            items += '<a href="' + baseUrl + 'MyAccount/detailsPilot/' + data + '" class="dropdown-item">Details</a>';
                            items += '<div class="dropdown-divider"></div>';
                        }
                        items += '<a href="#" class="dropdown-item' + archiveClass + '" onclick="window.' + archiveAction + '(' + full.pilotid + '); return false;">' + archiveAction + '</a>';
                        return '<div class="dropdown"><button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Actions</button><div class="dropdown-menu">' + items + '</div></div>';
                    }
                }
            ],
            pageLength: 25,
            searching: true,
            lengthChange: true,
            info: true,
            order: [[0, 'asc']]
        });
    }

    $('input[name=rdListType]').on('change', loadPilotsTable);

    window.Archive = function(pid) {
        if (accountTypeStr === '5') { Swal.fire('Info', 'Only View Operation is Allowed For FAA User.', 'info'); return; }
        pilotid = pid;
        document.getElementById('triggerMdArchive').click();
    };

    window.UnArchive = function(pid) {
        if (accountTypeStr === '5') { Swal.fire('Info', 'Only View Operation is Allowed For FAA User.', 'info'); return; }
        Swal.fire({ title: 'Unarchive Pilot?', text: 'Are you sure?', icon: 'question', showCancelButton: true }).then(function(r) {
            if (!r.isConfirmed) return;
            $.post(baseUrl + 'MyAccount/UnArchivePilot', { pid: pid })
                .done(function(resp) {
                    if (resp === 'Success') { Swal.fire('Success', 'Pilot UnArchived successfully', 'success'); p_table.ajax.reload(); }
                    else Swal.fire('Error', resp || 'Error', 'error');
                })
                .fail(function() { Swal.fire('Error', 'Request failed', 'error'); });
        });
    };

    document.getElementById('btnDoArchive').addEventListener('click', function() {
        var reason = $('input[name=termination_reason]:checked').val();
        var formData = {
            pid: pilotid,
            by_who: $('#txByWho').val(),
            rehireable: $('input[name=rehireable]:checked').val(),
            date: $('#txDate').val(),
            reason: $('#txReason').val()
        };
        $.ajax({
            url: baseUrl + 'MyAccount/saveTerminationData',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(formData),
            success: function(r) {
                var resp = typeof r === 'string' ? JSON.parse(r) : r;
                if (resp.status === 'success') {
                    document.querySelector('#mdArchive [data-bs-dismiss="modal"]').click();
                    Swal.fire('Success', 'Archived successfully', 'success');
                    p_table.ajax.reload();
                } else Swal.fire('Error', resp.message || 'Error', 'error');
            },
            error: function() { Swal.fire('Error', 'Request failed', 'error'); }
        });
    });

    window.ShowNotifications = function(pid) {
        if (accountTypeStr === '5') { Swal.fire('Info', 'Only View Operation is Allowed For FAA User.', 'info'); return; }
        $('#mdNotification').html('<div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-body text-center py-5"><span class="spinner-border"></span></div></div></div>');
        document.getElementById('triggerMdNotification').click();
        $.get(baseUrl + 'MyAccount/getPilotNotifiaction_req/' + pid).done(function(html) {
            $('#mdNotification').html(html);
            $('#mdNotification [data-dismiss="modal"]').attr('data-bs-dismiss', 'modal').removeAttr('data-dismiss');
        }).fail(function() { Swal.fire('Error', 'Unable to load notifications', 'error'); });
    };

    window.ShowFlightLimits = function(pid) {
        if (accountTypeStr === '5') { Swal.fire('Info', 'Only View Operation is Allowed For FAA User.', 'info'); return; }
        $('#mdPilotLimit').html('<div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-body text-center py-5"><span class="spinner-border"></span></div></div></div>');
        document.getElementById('triggerMdPilotLimit').click();
        $.get(baseUrl + 'MyAccount/getPilotFlightLimit_req/' + pid).done(function(html) {
            $('#mdPilotLimit').html(html);
            $('#mdPilotLimit [data-dismiss="modal"]').attr('data-bs-dismiss', 'modal').removeAttr('data-dismiss');
        }).fail(function() { Swal.fire('Error', 'Unable to load flight limits', 'error'); });
    };

    loadPilotsTable();
})();
</script>
