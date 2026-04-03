<?php
$actype         = isset($user['accounttype'])      ? (int)$user['accounttype']            : 0;
$accountTypeStr = isset($_SESSION['AccountType'])  ? $_SESSION['AccountType']             : '';
$canEdit        = ($actype !== 4 && $actype !== 5); // 4 = Pilot, 5 = FAA View
$baseUrl        = base_url();
?>
<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-muted">
                        <?php echo render_breadcrumbs($breadcrumbs); ?>
                    </ol>
                </nav>
                <h2 class="page-title">Customers</h2>
                <div class="text-muted">Manage customer contacts, documents, and records.</div>
            </div>
            <?php if ($canEdit): ?>
            <div class="col-auto ms-auto d-print-none">
                <button type="button" class="btn btn-primary" id="btnAddCustomer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                         viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                         fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                    </svg>
                    Add Customer
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Page body -->
<div class="page-body">
    <div class="container-xl">

        <!-- Customers table card -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round"
                         class="me-1 icon text-muted">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                        <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        <path d="M21 21v-2a4 4 0 0 0 -3.5 -3.92"/>
                    </svg>
                    All Customers
                </h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="tbPilots"
                           class="table table-vcenter card-table table-striped"
                           style="width:100%;">
                        <thead>
                            <tr>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Company</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <?php if ($canEdit): ?>
                                <th class="w-1">Actions</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div><!-- /.container-xl -->
</div><!-- /.page-body -->

<!-- Modal: Customer (content loaded via AJAX — full modal-dialog injected) -->
<div class="modal modal-blur fade" id="mdCustomer"
     tabindex="-1" aria-hidden="true" role="dialog"></div>

<!-- Modal: Notification (content loaded via AJAX) -->
<div class="modal modal-blur fade" id="mdNotification"
     tabindex="-1" aria-hidden="true" role="dialog"></div>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
(function () {

    var baseUrl        = '<?php echo addslashes($baseUrl); ?>';
    var actype         = <?php echo (int)$actype; ?>;
    var accountTypeStr = '<?php echo addslashes($accountTypeStr); ?>';
    var canEdit        = actype !== 4 && actype !== 5;
    var p_table        = null;
    window.p_table = null;

    /* ------------------------------------------------------------------ */
    /* Init                                                                 */
    /* ------------------------------------------------------------------ */
    $(document).ready(function () {

        loadlistTable();

        /* Add Customer button */
        $('#btnAddCustomer').on('click', function () {
            loadModal('<?php echo site_url(); ?>MyAccount/AddCustomer', 'POST');
        });

    });

    /* ------------------------------------------------------------------ */
    /* loadlistTable                                                        */
    /* ------------------------------------------------------------------ */
    function loadlistTable() {
        if ($.fn.DataTable.isDataTable('#tbPilots')) {
            $('#tbPilots').DataTable().clear().destroy();
        }

        var archive = $("input:radio[name='rdListType']:checked").val();
        var lurl    = baseUrl + 'MyAccount/getCustomers_req?Archive=' + (archive || '');

        window.p_table = p_table = $('#tbPilots').DataTable({
            bRetrieve:    true,
            sAjaxSource:  lurl,
            bLengthChange: false,
            pageLength:   25,
            aoColumns: [
                { data: 'firstname' },
                { data: 'lastname'  },
                { data: 'company'   },
                { data: 'phone'     },
                {
                    data: 'email',
                    render: function (data) {
                        if (!data) return '—';
                        return '<a href="mailto:' + escapeHtml(data) + '">'
                             + escapeHtml(data) + '</a>';
                    }
                },
                /* Actions column — only rendered when canEdit */
                {
                    data:      'custid',
                    orderable: false,
                    visible:   canEdit,
                    render: function (data) {
                        if (!canEdit) return '';

                        var menu = ''
                            + '<li><a class="dropdown-item" href="#" onclick="viewCustomer(' + data + '); return false;">'
                            +     '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>'
                            +     'View</a></li>'
                            + '<li><a class="dropdown-item" href="#" onclick="filesCustomer(' + data + '); return false;">'
                            +     '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/></svg>'
                            +     'Documents</a></li>'
                            + '<li><hr class="dropdown-divider"></li>'
                            + '<li><a class="dropdown-item text-danger" href="#" onclick="delCustomer(' + data + '); return false;">'
                            +     '<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="me-1"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>'
                            +     'Delete</a></li>';

                        return '<div class="dropdown">'
                             +   '<button class="btn btn-sm btn-outline-secondary dropdown-toggle" '
                             +           'type="button" data-bs-toggle="dropdown" aria-expanded="false">'
                             +     'Actions'
                             +   '</button>'
                             +   '<ul class="dropdown-menu dropdown-menu-end">' + menu + '</ul>'
                             + '</div>';
                    }
                }
            ]
        });
    }

    /* ------------------------------------------------------------------ */
    /* Helper: load AJAX content into #mdCustomer and show modal           */
    /* ------------------------------------------------------------------ */
    function loadModal(url, method) {
        $('#loaderwrapper').show();
        $.ajax({
            type:    method || 'POST',
            url:     url,
            data:    {},
            success: function (response) {
                $('#loaderwrapper').hide();
                $('#mdCustomer').html(response);
                $('#mdCustomer').modal('show');
            },
            error: function (xhr) {
                $('#loaderwrapper').hide();
                Swal.fire({
                    icon:  'error',
                    title: 'Error',
                    text:  xhr.responseText || 'An error occurred.',
                    confirmButtonColor: 'var(--tblr-primary, #206bc4)'
                });
            }
        });
    }

    /* ------------------------------------------------------------------ */
    /* escapeHtml                                                           */
    /* ------------------------------------------------------------------ */
    function escapeHtml(t) {
        if (!t) return '';
        var m = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
        return String(t).replace(/[&<>"']/g, function (c) { return m[c] || c; });
    }

    /* ------------------------------------------------------------------ */
    /* Action handlers — exposed on window so DataTables onclick can reach */
    /* ------------------------------------------------------------------ */
    window.viewCustomer = function (id) {
        loadModal(baseUrl + 'MyAccount/viewCustomer/' + id, 'POST');
    };

    window.filesCustomer = function (id) {
        loadModal(baseUrl + 'MyAccount/editCustomerFiles/' + id, 'POST');
    };

    window.editCustomer = function (id) {
        loadModal(baseUrl + 'MyAccount/EditCustomer/' + id, 'POST');
    };

    window.delCustomer = function (id) {
        Swal.fire({
            icon:              'warning',
            title:             'Delete Customer?',
            text:              'This action cannot be undone.',
            showCancelButton:  true,
            confirmButtonText: 'Yes, delete',
            confirmButtonColor: '#d63939',
            cancelButtonColor:  'var(--tblr-secondary, #667085)'
        }).then(function (result) {
            if (!result.isConfirmed) return;

            $('#loaderwrapper').show();
            $.ajax({
                type: 'GET',
                url:  baseUrl + 'MyAccount/delCustomer/' + id,
                success: function (response) {
                    $('#loaderwrapper').hide();
                    if (response === 'Success') {
                        Swal.fire({
                            icon:               'success',
                            title:              'Deleted',
                            text:               'Customer deleted successfully.',
                            confirmButtonColor: 'var(--tblr-primary, #206bc4)'
                        });
                        p_table.ajax.reload();
                    } else {
                        Swal.fire({
                            icon:               'error',
                            title:              'Error',
                            text:               response,
                            confirmButtonColor: 'var(--tblr-primary, #206bc4)'
                        });
                    }
                },
                error: function (xhr) {
                    $('#loaderwrapper').hide();
                    Swal.fire({
                        icon:               'error',
                        title:              'Error',
                        text:               xhr.responseText || 'Request failed.',
                        confirmButtonColor: 'var(--tblr-primary, #206bc4)'
                    });
                }
            });
        });
    };

})();
</script>