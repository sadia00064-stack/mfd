<?php
$actype  = isset($_SESSION['AccountObject']['accounttype']) ? (int)$_SESSION['AccountObject']['accounttype'] : 0;
$baseUrl = base_url();
?>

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
                <div class="text-muted mt-1">Send messages and attachments to pilots.</div>
            </div>
            <!----<div class="col-auto ms-auto d-print-none">
                <button type="button" class="btn btn-primary" id="btnToggleCompose">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                    </svg>
                    New Message
                </button>
            </div>----->
        </div>
    </div>
</div>

<!-- ── Page body ─────────────────────────────────────────────────────────── -->
<div class="page-body">
    <div class="container-xl">

        <!-- ── Compose panel (collapsible) ───────────────────────────────── -->
        <div id="dvTr" style="" class="mb-3">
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
                        Send New Message
                    </h3>
                </div>
                <div class="card-body">
                    <form method="post" action="" id="frmAddTraining" name="frmAddTraining"
                          enctype="multipart/form-data">

                        <!-- Row 1: Recipients -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label required">Pilot(s)</label>
                                <select name="drpPilot" id="drpPilot" multiple class="form-select">
                                    <?php echo $Pilots; ?>
                                </select>
                                <div class="mt-2">
                                    <label class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" id="chkSelectAll">
                                        <span class="form-check-label text-muted" style="font-size:.85rem;">
                                            Select All Pilots
                                        </span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Row 2: Subject -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label required">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject"
                                       placeholder="Enter message subject…">
                            </div>
                        </div>

                        <!-- Row 3: Message body -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label">Message</label>
                                <textarea class="form-control" id="txNotes" name="txNotes"
                                          rows="6" placeholder="Type your message here…"></textarea>
                            </div>
                        </div>

                        <!-- Row 4: File attachment -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label class="form-label">Attachment</label>
                                <input type="file" class="form-control" name="messageFile" id="messageFile">
                                <div class="form-hint">Optional. Attach a document or image.</div>
                            </div>
                        </div>

                    </form>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <!---<button type="button" class="btn btn-link link-secondary"
                            id="btnCancelCompose">Cancel</button>--->
                    <button type="button" class="btn btn-primary" id="btnSend"
                            onclick="SaveMessage()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M10 14l11 -11"/><path d="M21 3l-6.5 17a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l17 -6.5"/>
                        </svg>
                        Send Message
                    </button>
                </div>
            </div>
        </div>

        <!-- ── Placeholder: message list is on pilot_message.php ─────────── -->
        <!-- This page is the compose view; the list lives in pilot_message.php -->

    </div><!-- /.container-xl -->
</div><!-- /.page-body -->

<script>
(function () {

    var baseUrl = '<?php echo addslashes($baseUrl); ?>';

    $(document).ready(function () {

        /* Compose panel toggle */
        $('#btnToggleCompose').on('click', function () {
            $('#dvTr').slideToggle(300);
            $(this).toggleClass('btn-primary btn-outline-secondary');
        });
        $('#btnCancelCompose').on('click', function () {
            $('#dvTr').slideUp(300);
            $('#btnToggleCompose').removeClass('btn-outline-secondary').addClass('btn-primary');
        });

        /* Init Select2 on pilot multi-select */
        $('#drpPilot').select2({
            width:             '100%',
            placeholder:       'Select pilots…',
            allowClear:        true,
            dropdownCssClass:  'increasezindex'
        });

        /* Select All checkbox */
        $('#chkSelectAll').on('change', function () {
            var checked = $(this).is(':checked');
            $('#drpPilot option').prop('selected', checked);
            $('#drpPilot').trigger('change');
        });

        /* Deselect "select all" if any individual option is removed */
        $('#drpPilot').on('change', function () {
            var allSelected = $('#drpPilot option').length === $(this).val().length;
            $('#chkSelectAll').prop('checked', allSelected);
        });

    });

    /* ── SaveMessage ─────────────────────────────────────────────────────── */
    window.SaveMessage = function () {
        var txNotes   = $('#txNotes').val();
        var txSubject = $('#subject').val().trim();

        if (!txSubject) {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'Subject is required.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }

        var pids       = $('#drpPilot').val();
        var drpPilots  = $('#drpPilot').select2('data');
        var pilotTitle = '';
        drpPilots.forEach(function (item) { pilotTitle += item.text + ','; });

        if (!pids || pids.length === 0) {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'Please select at least one pilot.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }

        /* Build FormData to support file upload */
        var formData = new FormData();
        formData.append('message',    txNotes);
        formData.append('subject',    txSubject);
        formData.append('pid',        pids);
        formData.append('pilottitle', pilotTitle);

        var fileInput = $('#messageFile')[0].files[0];
        if (fileInput) {
            formData.append('messageFile', fileInput);
        }

        /* Disable Send button to prevent double-submit */
        $('#btnSend').prop('disabled', true);
        $('#loaderwrapper').show();

        $.ajax({
            type:        'POST',
            url:         baseUrl + 'EFB/saveMessage',
            data:        formData,
            contentType: false,
            processData: false,
            success: function () {
                $('#loaderwrapper').hide();
                $('#btnSend').prop('disabled', false);

                /* Clear form */
                $('#txNotes').val('');
                $('#subject').val('');
                $('#messageFile').val('');
                $('#drpPilot').val(null).trigger('change');
                $('#chkSelectAll').prop('checked', false);

                Swal.fire({
                    icon: 'success', title: 'Sent',
                    text: 'Message sent successfully.',
                    confirmButtonColor: 'var(--tblr-primary,#206bc4)'
                }).then(function () {
					 window.location.href = baseUrl + 'EFB/Archive';
                    /* Optionally collapse panel after send */
                   // $('#dvTr').slideUp(300);
                  //  $('#btnToggleCompose').removeClass('btn-outline-secondary').addClass('btn-primary');
                });
            },
            error: function () {
                $('#loaderwrapper').hide();
                $('#btnSend').prop('disabled', false);
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to send message. Please try again.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        });
    };

})();
</script>