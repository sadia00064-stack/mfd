<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">

        <div class="modal-header">
            <h5 class="modal-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" class="me-2 icon text-primary">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    <path d="M21 21v-2a4 4 0 0 0 -3.5 -3.92"/>
                </svg>
                Add Customer
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
            <form id="frmMaintenance" action="" method="post">

                <input type="hidden" id="b" name="b" value="<?php echo $b; ?>"/>

                <!-- hidden type radio (business/individual) — preserved, not shown in UI -->
                <input type="radio" name="buisness" value="1" style="display:none;">
                <input type="radio" name="buisness" value="2" checked style="display:none;">

                <!-- Row 1: Company / Display Name -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="company">Company Name</label>
                        <input type="text" id="company" name="company"
                               class="form-control" placeholder="Company Name"/>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required" for="display_name">Display Name</label>
                        <input type="text" id="display_name" name="display_name"
                               class="form-control" placeholder="Display Name" required/>
                        <div class="form-hint">This name will be displayed on itineraries.</div>
                    </div>
                </div>

                <!-- Row 2: First / Last Name -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label required" for="fname">First Name</label>
                        <input type="text" id="fname" name="fname"
                               class="form-control" placeholder="First Name" required/>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required" for="lname">Last Name</label>
                        <input type="text" id="lname" name="lname"
                               class="form-control" placeholder="Last Name" required/>
                    </div>
                </div>

                <!-- Row 3: Email / PAX Weight -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label required" for="email">Email</label>
                        <input type="email" id="email" name="email"
                               class="form-control" placeholder="Email" required/>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="weight">PAX Weight</label>
                        <input type="number" id="weight" name="weight"
                               class="form-control" placeholder="0"/>
                    </div>
                </div>

                <!-- Row 4: Phone / Mobile -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Main Phone</label>
                        <input type="text" id="phone" name="phone"
                               class="form-control" placeholder="Main Phone"/>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="mobile">Mobile</label>
                        <input type="text" id="mobile" name="mobile"
                               class="form-control" placeholder="Mobile"/>
                    </div>
                </div>

                <!-- Row 5: Address / City -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="address">Address</label>
                        <input type="text" id="address" name="address"
                               class="form-control" placeholder="Address"/>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="city">City</label>
                        <input type="text" id="city" name="city"
                               class="form-control" placeholder="City"/>
                    </div>
                </div>

                <!-- Row 6: State / Zip -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="state">State</label>
                        <input type="text" id="state" name="state"
                               class="form-control" placeholder="State"/>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="zip">Zip</label>
                        <input type="text" id="zip" name="zip"
                               class="form-control" placeholder="Zip"/>
                    </div>
                </div>

               
            </form>
        </div><!-- /.modal-body -->

        <div class="modal-footer">
            <button type="button" class="btn btn-link link-secondary"
                    data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-primary"
                    onclick="SaveEditCustomer()">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"/>
                    <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                    <path d="M14 4l0 4l-6 0l0 -4"/>
                </svg>
                Save Customer
            </button>
        </div>

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->


<script>
(function () {

    /* Auto-fill display_name from company — original logic preserved */
    $('#company').on('input', function () {
        $('#display_name').val($(this).val());
    });

    /* SaveEditCustomer — original AJAX logic preserved, swal → Swal.fire */
    window.SaveEditCustomer = function () {

        var fname        = $('#fname').val().trim();
        var lname        = $('#lname').val().trim();
        var display_name = $('#display_name').val().trim();

        if (!fname) {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'First Name is required.', confirmButtonColor: 'var(--tblr-primary, #206bc4)' });
            return;
        }
        if (!display_name) {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'Display Name is required.', confirmButtonColor: 'var(--tblr-primary, #206bc4)' });
            return;
        }
        if (!lname) {
            Swal.fire({ icon: 'warning', title: 'Required', text: 'Last Name is required.', confirmButtonColor: 'var(--tblr-primary, #206bc4)' });
            return;
        }

        var raw     = $('#frmMaintenance').serializeArray();
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] = input.value;
        });

        $('#loaderwrapper').show();
        $.ajax({
            type:     'POST',
            dataType: 'json',
            url:      '<?= site_url(); ?>/MyAccount/SaveCustomer',
            data:     frmData,
            success: function (response) {
                $('#loaderwrapper').hide();

                if (response.status === 'Success') {
                    Swal.fire({
                        icon: 'success', title: 'Saved!',
                        text: 'Record saved successfully.',
                        confirmButtonColor: 'var(--tblr-primary, #206bc4)'
                    });

                    <?php if ($close == 0): ?>
                        if (window.p_table) window.p_table.ajax.reload();
                       // clearField();
                    <?php else: ?>
                        $('#mdCustomer').modal('hide');
                        if (response.b == 1) {
                            $('#txCustName').append('<option value="' + response.id + '">' + response.company + '</option>');
                            $('#txCustName').val(response.id).trigger('change');
                        } else {
                            $('#txLeadPName').append('<option value="' + response.id + '">' + response.name + '</option>');
                            $('#txLeadPName').val(response.id).trigger('change');
                        }
                    <?php endif; ?>

                    $('#mdCustomer').modal('hide');

                } else if (response.status === 'error') {
                    Swal.fire({
                        icon: 'error', title: 'Duplicate',
                        text: 'Company Name / Email is already in use.',
                        confirmButtonColor: 'var(--tblr-primary, #206bc4)'
                    });
                } else {
                    Swal.fire({
                        icon: 'error', title: 'Error',
                        text: response.status || 'An error occurred.',
                        confirmButtonColor: 'var(--tblr-primary, #206bc4)'
                    });
                }
            },
            error: function (xhr) {
                $('#loaderwrapper').hide();
                Swal.fire({
                    icon: 'error', title: 'Error',
                    text: xhr.responseText || 'Request failed.',
                    confirmButtonColor: 'var(--tblr-primary, #206bc4)'
                });
            }
        });
    };

})();
</script>