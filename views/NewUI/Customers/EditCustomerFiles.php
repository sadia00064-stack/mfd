<script src="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.js"></script>

<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">

        <div class="modal-header">
            <h5 class="modal-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" class="me-2 icon text-primary">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M14 3v4a1 1 0 0 0 1 1h4"/>
                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/>
                    <path d="M12 11v6"/><path d="M9.5 13.5l2.5 -2.5l2.5 2.5"/>
                </svg>
                Upload Files
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">

            <!-- Dropzone area -->
            <div id="myDropzone" class="dropzone-upload-area mb-3">
                <div class="dz-message">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.5"
                         stroke-linecap="round" stroke-linejoin="round"
                         class="mb-2 text-muted">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"/>
                        <path d="M7 9l5 -5l5 5"/>
                        <path d="M12 4l0 12"/>
                    </svg>
                    <div class="fw-medium">Drag &amp; drop files here</div>
                    <div class="text-muted small">or click to browse — PDF files only</div>
                </div>
            </div>

        </div><!-- /.modal-body -->

        <div class="modal-footer">
            <button type="button" class="btn btn-link link-secondary"
                    data-bs-dismiss="modal">Cancel</button>
            <button id="btnsubmit" type="button" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"/>
                    <path d="M7 9l5 -5l5 5"/>
                    <path d="M12 4l0 12"/>
                </svg>
                Upload Files
            </button>
        </div>

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->


<style>
    /* Dropzone area — Tabler-themed */
    .dropzone-upload-area {
        border: 2px dashed var(--tblr-border-color, #dadcde);
        border-radius: var(--tblr-border-radius, 0.375rem);
        background: var(--tblr-bg-surface-secondary, #f8fafc);
        min-height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: border-color .2s, background .2s;
    }
    .dropzone-upload-area:hover,
    .dropzone-upload-area.dz-drag-hover {
        border-color: var(--tblr-primary, #206bc4);
        background: var(--tblr-primary-lt, #e8f0fb);
    }
    .dropzone-upload-area .dz-message {
        text-align: center;
        pointer-events: none;
    }
    /* Dark mode */
    html[data-bs-theme="dark"] .dropzone-upload-area {
        background: var(--tblr-bg-surface-secondary, #1a2332);
        border-color: var(--tblr-border-color, #2c3a4b);
    }
    html[data-bs-theme="dark"] .dropzone-upload-area:hover {
        border-color: var(--tblr-primary, #206bc4);
    }
    /* Ensure Swal sits above modal */
    .swal2-container { z-index: 10060 !important; }
</style>


<script>
(function () {

    Dropzone.autoDiscover = false;
    var myDropzone = null;

    /* Init Dropzone once the modal is fully shown — original logic preserved */
    $('#mdCustomer').on('shown.bs.modal', function () {

        if (myDropzone) {
            myDropzone.destroy();
        }

        myDropzone = new Dropzone('#myDropzone', {
            url:             '<?php echo base_url(); ?>EFB/UploadFile',
            paramName:       'flFile',
            acceptedFiles:   '.pdf',
            autoProcessQueue: false,
            uploadMultiple:  false,
            parallelUploads: 10,
            maxFiles:        10,
            timeout:         0,
            addRemoveLinks:  true,

            init: function () {
                var dz = this;

                /* Send button click — original logic preserved */
                document.getElementById('btnsubmit')
                    .addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        $('#btnsubmit').prop('disabled', true).text('Uploading…');
                        dz.processQueue();
                    });

                this.on('sending', function (data, xhr, formData) {
                    xhr.ontimeout = function () {
                        console.log('Server Timeout');
                    };
                });

                this.on('queuecomplete', function () {
                    $('#btnsubmit').prop('disabled', false).html(
                        '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="me-1 icon"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"/><path d="M7 9l5 -5l5 5"/><path d="M12 4l0 12"/></svg> Upload Files'
                    );
                    this.removeAllFiles();
                });
            }
        });

        /* Guard: alert if no files queued — original logic preserved */
        document.getElementById('btnsubmit')
            .addEventListener('click', function () {
                if (myDropzone && myDropzone.getQueuedFiles().length === 0) {
                    Swal.fire({
                        icon:               'warning',
                        title:              'No Files',
                        text:               'Please select at least one file to upload.',
                        confirmButtonColor: 'var(--tblr-primary, #206bc4)'
                    });
                }
            });
    });

})();
</script>