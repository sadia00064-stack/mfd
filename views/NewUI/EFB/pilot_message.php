<?php
$actype  = isset($_SESSION['AccountObject']['accounttype']) ? (int)$_SESSION['AccountObject']['accounttype'] : 0;
$baseUrl = base_url();
?>
<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<style>
    /* "New" badge on unread messages */
    .badge-new {
        background-color: var(--tblr-danger, #d63939);
        color: #fff;
        font-size: .65rem;
        font-weight: 700;
        padding: .15em .45em;
        border-radius: .25rem;
        vertical-align: middle;
        margin-left: .35rem;
        letter-spacing: .02em;
        text-transform: uppercase;
    }
    /* Fix dropdown clipping inside table */
    .table-responsive { overflow: visible !important; }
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
                <h2 class="page-title">Message Center</h2>
                <div class="text-muted mt-1">View and manage messages sent to pilots.</div>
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
                        <path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-16a2 2 0 0 1-2-2v-12a2 2 0 0 1 2-2z"/>
                        <path d="M22 7l-10 7l-10-7"/>
                    </svg>
                    Messages
                </h3>
                <!-- DataTables search injected here -->
                <div class="card-options">
                    <div id="msgSearchWrapper"></div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="tbMessages"
                           class="table table-vcenter card-table table-striped"
                           style="width:100%;">
                        <thead>
                            <tr>
                                <th style="width:130px;">Date</th>
                                <th>Subject</th>
                                <th class="w-1"></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div><!-- /.container-xl -->
</div><!-- /.page-body -->

<!-- Modal: Message detail -->
<div class="modal modal-blur fade" id="mdEdit" tabindex="-1" aria-hidden="true" role="dialog"></div>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<!-- Moment JS (for date formatting) -->
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>

<script>
(function () {

    var baseUrl = '<?php echo addslashes($baseUrl); ?>';
    var actype  = <?php echo (int)$actype; ?>;
    var ac_table = null;

    /* ── document.ready ──────────────────────────────────────────────────── */
    $(document).ready(function () {
        loadMessages();

        /* Blur focused element before modal closes — prevents aria-hidden warning */
        $('#mdEdit').on('hide.bs.modal', function () {
            var $focused = $(this).find(':focus');
            if ($focused.length) $focused.blur();
        });
    });

    /* ── Load messages table ─────────────────────────────────────────────── */
    function loadMessages() {
        if ($.fn.DataTable.isDataTable('#tbMessages')) {
            $('#tbMessages').DataTable().clear().destroy();
        }

        ac_table = $('#tbMessages').DataTable({
            searching:    true,
            bLengthChange:false,
            bInfo:        false,
            pageLength:   25,
            order:        [[0, 'desc']],
            sAjaxSource:  baseUrl + 'EFB/listMessages/',
            dom:          '<"d-none"f>rt<"card-footer d-flex align-items-center justify-content-between"ip>',
            language: {
                emptyTable:  'No messages found.',
                zeroRecords: 'No messages match your search.',
                search:      '',
                searchPlaceholder: 'Search messages…'
            },
            aoColumns: [
                {
                    data: '_date',
                    render: function (data) {
                        return moment(data).format('MM/DD/YYYY');
                    }
                },
                {
                    data: 'subject',
                    render: function (data, type, full) {
                        var badge = '';
                        if (full.ifread == 0) {
                            badge = '<span class="badge-new">New</span>';
                        }
                        return '<span class="fw-medium">' + escHtml(data) + '</span>' + badge;
                    }
                },
                {
                    data: 'id',
                    orderable: false,
                    render: function (data) {
                        return '<button class="btn btn-sm btn-outline-primary" onclick="viewMessage(' + data + ')">'
                             + '<svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24"'
                             + ' fill="none" stroke="currentColor" stroke-width="2" class="me-1 icon">'
                             + '<path stroke="none" d="M0 0h24v24H0z" fill="none"/>'
                             + '<path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0-4 0"/>'
                             + '<path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6-2-9-6c2.4-4 5.4-6 9-6c3.6 0 6.6 2 9 6"/>'
                             + '</svg>View</button>';
                    }
                }
            ],
            initComplete: function () {
                /* Move DataTables search into card header */
                var $search = $('#tbMessages_filter').detach();
                $search.find('input')
                    .addClass('form-control form-control-sm')
                    .css('width', '220px')
                    .attr('placeholder', 'Search messages…');
                $search.find('label').contents().filter(function () {
                    return this.nodeType === 3;
                }).remove();
                $search.appendTo('#msgSearchWrapper');
            }
        });
    }

    /* ── Helpers ─────────────────────────────────────────────────────────── */
    function escHtml(t) {
        if (!t) return '';
        return String(t).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c];
        });
    }

    /* ── View message detail ─────────────────────────────────────────────── */
    window.viewMessage = function (id) {
        if (document.activeElement) document.activeElement.blur();
        $('#loaderwrapper').show();
        $.ajax({
            type: 'POST',
            url:  baseUrl + 'EFB/GetMessage/' + id,
            success: function (response) {
                $('#loaderwrapper').hide();
                $('#mdEdit').html(response).modal('show');
                /* Reload table after modal closes so read-status updates */
                $('#mdEdit').one('hidden.bs.modal', function () {
                    ac_table.ajax.reload(null, false);
                });
            },
            error: function () {
                $('#loaderwrapper').hide();
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load message.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        });
    };

    /* ── Delete message ──────────────────────────────────────────────────── */
    window.Delete = function (id) {
        if (actype !== 1) {
            Swal.fire({ icon: 'warning', title: 'Access Denied', text: 'Only administrators can delete messages.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }
        Swal.fire({
            icon: 'warning', title: 'Delete Message?', text: 'This action cannot be undone.',
            showCancelButton: true, confirmButtonText: 'Yes, delete',
            confirmButtonColor: '#d63939', cancelButtonColor: 'var(--tblr-secondary,#667085)'
        }).then(function (result) {
            if (!result.isConfirmed) return;
            $('#loaderwrapper').show();
            $.ajax({
                type: 'GET',
                url:  baseUrl + 'EFB/DeleteMessage/' + id,
                success: function (response) {
                    $('#loaderwrapper').hide();
                    if (response === 'Success') {
                        Swal.fire({ icon: 'success', title: 'Deleted', text: 'Message deleted successfully.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
                        ac_table.ajax.reload(null, false);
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

    /* ── SaveMessage (called from compose page) ──────────────────────────── */
    window.SaveMessage = function () {
        var txNotes    = $('#txNotes').val();
        var drpPilots  = $('#drpPilot').select2('data');
        var pids       = $('#drpPilot').select2('val');
        var pilotTitle = '';
        drpPilots.forEach(function (item) { pilotTitle += item.text + ','; });

        $('#loaderwrapper').show();
        $.ajax({
            type: 'POST',
            url:  baseUrl + 'EFB/saveMessage',
            data: { message: txNotes, pid: pids, pilottitle: pilotTitle },
            success: function () {
                $('#loaderwrapper').hide();
                loadMessages();
            },
            error: function () {
                $('#loaderwrapper').hide();
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to send message.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        });
    };

    /* Legacy alias */
    window.Edit = window.viewMessage;

})();
</script>