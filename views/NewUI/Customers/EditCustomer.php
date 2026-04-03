<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">

        <div class="modal-header">
            <h5 class="modal-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" class="me-2 icon text-primary">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4"/>
                    <path d="M13.5 6.5l4 4"/>
                </svg>
                Edit Customer
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
            <form id="frmMaintenance" action="" method="post" enctype="multipart/form-data">

                <input type="hidden" id="custid" name="custid"
                       value="<?php echo $cust[0]->custid; ?>"/>

                <!-- hidden type radio — preserved -->
                <input type="radio" name="buisness" value="1" style="display:none;"
                       <?php if ($cust[0]->_type == 1) echo 'checked'; ?>>
                <input type="radio" name="buisness" value="2" style="display:none;"
                       <?php if ($cust[0]->_type == 2) echo 'checked'; ?>>

                <!-- Row 1: Company / Display Name -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="company">Company Name</label>
                        <input type="text" id="company" name="company"
                               class="form-control" placeholder="Company Name"
                               value="<?php echo htmlspecialchars($cust[0]->company); ?>"/>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="display_name">Display Name</label>
                        <input type="text" id="display_name" name="display_name"
                               class="form-control" placeholder="Display Name"
                               value="<?php echo htmlspecialchars($cust[0]->display_name); ?>"/>
                        <div class="form-hint">This name will be displayed on itineraries.</div>
                    </div>
                </div>

                <!-- Row 2: First / Last Name -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label required" for="fname">First Name</label>
                        <input type="text" id="fname" name="fname"
                               class="form-control" placeholder="First Name"
                               value="<?php echo htmlspecialchars($cust[0]->firstname); ?>" required/>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required" for="lname">Last Name</label>
                        <input type="text" id="lname" name="lname"
                               class="form-control" placeholder="Last Name"
                               value="<?php echo htmlspecialchars($cust[0]->lastname); ?>" required/>
                    </div>
                </div>

                <!-- Row 3: Email / PAX Weight -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email"
                               class="form-control" placeholder="Email"
                               value="<?php echo htmlspecialchars($cust[0]->email); ?>"/>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="weight">PAX Weight</label>
                        <input type="number" id="weight" name="weight"
                               class="form-control" placeholder="0"
                               value="<?php echo htmlspecialchars($cust[0]->weight); ?>"/>
                    </div>
                </div>

                <!-- Row 4: Phone / Mobile -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Main Phone</label>
                        <input type="text" id="phone" name="phone"
                               class="form-control" placeholder="Main Phone"
                               value="<?php echo htmlspecialchars($cust[0]->phone); ?>"/>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="mobile">Mobile</label>
                        <input type="text" id="mobile" name="mobile"
                               class="form-control" placeholder="Mobile"
                               value="<?php echo htmlspecialchars($cust[0]->cell); ?>"/>
                    </div>
                </div>

                <!-- Row 5: Address / City -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="address">Address</label>
                        <input type="text" id="address" name="address"
                               class="form-control" placeholder="Address"
                               value="<?php echo htmlspecialchars($cust[0]->address); ?>"/>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="city">City</label>
                        <input type="text" id="city" name="city"
                               class="form-control" placeholder="City"
                               value="<?php echo htmlspecialchars($cust[0]->city); ?>"/>
                    </div>
                </div>
				
				   <!-- Row 6: State / Zip -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label" for="state">State</label>
                        <input type="text" id="state" name="state"
                               class="form-control" placeholder="State" value="<?php echo htmlspecialchars($cust[0]->state); ?>" />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="zip">Zip</label>
                        <input type="text" id="zip" name="zip"
                               class="form-control" placeholder="Zip" value="<?php echo htmlspecialchars($cust[0]->zip); ?>" />
                    </div>
                </div>

               

                <!-- Row 7: Documents upload table -->
                <div class="mb-0">
                    <label class="form-label">Documents</label>
                    <table id="tbAddPassenger" class="table table-sm table-borderless mb-0"
                           style="width:100%;">
                        <tbody>
                            <tr id="R1">
                                <td style="width:35%;">
                                    <input type="text" name="txtAddName[]"
                                           class="form-control form-control-sm txtAddPassengerWeight"
                                           placeholder="Document label"/>
                                </td>
                                <td style="width:55%;">
                                    <input name="file1[]" id="document2" type="file"
                                           class="form-control form-control-sm file1"/>
                                </td>
                                <td style="width:10%;">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary btnPassenger">+</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="form-hint">Maximum 4 document rows.</div>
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
                Save Changes
            </button>
        </div>

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->


<script>
(function () {

    var rows = 0;

    /* Add / remove document rows — original logic preserved */
    $('body').on('click', '.btnPassenger', function () {
        if ($(this).text() === '-') {
            $(this).closest('tr').remove();
            rows--;
        } else {
            if (rows >= 3) return;
            var trHtml = $('#tbAddPassenger tbody tr:first').html();
            $('#tbAddPassenger tbody').append('<tr>' + trHtml + '</tr>');
            $('#tbAddPassenger tbody tr:last .btnPassenger').text('-')
                .removeClass('btn-outline-primary').addClass('btn-outline-danger');
            rows++;
        }
    });

    /* SaveEditCustomer — FormData POST, original logic, swal → Swal.fire */
    window.SaveEditCustomer = function () {
        var formData = new FormData(document.getElementById('frmMaintenance'));

        $('#loaderwrapper').show();
        $.ajax({
            type:        'POST',
            url:         '<?= site_url(); ?>/MyAccount/UpdateInfo',
            data:        formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#loaderwrapper').hide();
                if (response === 'Success') {
                    $('#mdCustomer').modal('hide');
                    Swal.fire({
                        icon: 'success', title: 'Saved!',
                        text: 'Record saved successfully.',
                        confirmButtonColor: 'var(--tblr-primary, #206bc4)'
                    });
                    if (window.p_table) window.p_table.ajax.reload();
                } else {
                    Swal.fire({
                        icon: 'error', title: 'Error',
                        text: response || 'An error occurred.',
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