<div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content">

        <div class="modal-header">
            <h5 class="modal-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" class="me-2 icon text-primary">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                    <path d="M12 7v5l3 3"/>
                </svg>
                Edit Flight Time Limit
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
            <form id="frmEditLimit">
                <input type="hidden" id="edtID" name="edtID" value="<?php echo (int)$Limit->id; ?>">

                <div class="mb-3">
                    <label class="form-label required">Hour Limit</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="edtLHour" name="edtLHour"
                               value="<?php echo htmlspecialchars($Limit->limits); ?>"
                               min="0" placeholder="e.g. 100">
                        <span class="input-group-text">hrs</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label required">Type of Period</label>
                    <select class="form-select" id="edtLType" name="edtLType">
                        <option value="Years">Years</option>
                        <option value="Months">Months</option>
                        <option value="Quarters">Quarters</option>
                        <option value="Days">Days</option>
                        <option value="Hours">Hours</option>
                    </select>
                </div>

                <div class="mb-1">
                    <label class="form-label required">Frequency</label>
                    <input type="number" class="form-control" id="edtFrequency" name="edtFrequency"
                           value="<?php echo htmlspecialchars($Limit->frequency); ?>"
                           min="1" placeholder="e.g. 1">
                    <div class="form-hint">How many times per period the limit applies.</div>
                </div>
            </form>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-link link-secondary"
                    data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary" onclick="SaveEditLimit()">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M6 4h10l4 4v10a2 2 0 0 1-2 2h-12a2 2 0 0 1-2-2v-12a2 2 0 0 1 2-2"/>
                    <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 0 0-4 0"/>
                    <path d="M14 4l0 4l-6 0l0-4"/>
                </svg>
                Save
            </button>
        </div>

    </div>
</div>

<script>
(function () {

    /* Set saved period type */
    $('#edtLType').val('<?php echo addslashes($Limit->frequency_type); ?>');

    window.SaveEditLimit = function () {

        var actype = '<?php echo addslashes($_SESSION['AccountType'] ?? ''); ?>';
        if (actype === '5') {
            Swal.fire({ icon: 'warning', title: 'Access Denied', text: 'Only view operation is allowed for FAA users.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }

        if (!$('#edtLHour').val()) {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'Please enter the limit hours.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }
        if (!$('#edtFrequency').val()) {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'Please enter the frequency.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            return;
        }

        var frmData = {};
        $.each($('#frmEditLimit').serializeArray(), function (k, inp) {
            frmData[inp.name] = inp.value;
        });

        $('#loaderwrapper').show();
        $.ajax({
            type: 'POST',
            url:  '<?php echo base_url(); ?>MyAccount/SaveEditLimit',
            data: frmData,
            success: function (response) {
                $('#loaderwrapper').hide();
                if (response === 'Success') {
                    Swal.fire({
                        icon: 'success', title: 'Saved',
                        text: 'Flight time limit updated successfully.',
                        confirmButtonColor: 'var(--tblr-primary,#206bc4)'
                    }).then(function () {
                        /* Close modal — flightduty.php listens for hidden.bs.modal
                           and reloads all tables automatically */
                        $('#mdEdit').modal('hide');
                    });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: response, confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
                }
            },
            error: function () {
                $('#loaderwrapper').hide();
                Swal.fire({ icon: 'error', title: 'Error', text: 'An error occurred. Please try again.', confirmButtonColor: 'var(--tblr-primary,#206bc4)' });
            }
        });
    };

})();
</script>