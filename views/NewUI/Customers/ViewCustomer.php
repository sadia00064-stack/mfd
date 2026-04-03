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
                Customer Details
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">

            <?php $c = $cust[0]; ?>

            <!-- Section: Identity -->
            <div class="mb-4">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-muted small mb-1">First Name</div>
                        <div class="fw-medium"><?php echo htmlspecialchars($c->firstname) ?: '—'; ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Last Name</div>
                        <div class="fw-medium"><?php echo htmlspecialchars($c->lastname) ?: '—'; ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Company Name</div>
                        <div class="fw-medium"><?php echo htmlspecialchars($c->company) ?: '—'; ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Display Name</div>
                        <div class="fw-medium"><?php echo htmlspecialchars($c->display_name) ?: '—'; ?></div>
                        <div class="text-muted" style="font-size:.75rem;">Shown on itineraries</div>
                    </div>
                </div>
            </div>

            <div class="hr-text hr-text-left my-3">Contact</div>

            <!-- Section: Contact -->
            <div class="mb-4">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-muted small mb-1">Email</div>
                        <?php if (!empty($c->email)): ?>
                            <a href="mailto:<?php echo htmlspecialchars($c->email); ?>" class="fw-medium">
                                <?php echo htmlspecialchars($c->email); ?>
                            </a>
                        <?php else: ?>
                            <div class="fw-medium text-muted">—</div>
                        <?php endif; ?>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">PAX Weight</div>
                        <div class="fw-medium">
                            <?php echo !empty($c->weight) ? htmlspecialchars($c->weight) . ' lbs' : '—'; ?>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Main Phone</div>
                        <?php if (!empty($c->phone)): ?>
                            <a href="tel:<?php echo htmlspecialchars($c->phone); ?>" class="fw-medium">
                                <?php echo htmlspecialchars($c->phone); ?>
                            </a>
                        <?php else: ?>
                            <div class="fw-medium text-muted">—</div>
                        <?php endif; ?>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Mobile</div>
                        <?php if (!empty($c->cell)): ?>
                            <a href="tel:<?php echo htmlspecialchars($c->cell); ?>" class="fw-medium">
                                <?php echo htmlspecialchars($c->cell); ?>
                            </a>
                        <?php else: ?>
                            <div class="fw-medium text-muted">—</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="hr-text hr-text-left my-3">Address</div>

            <!-- Section: Address -->
            <div class="mb-4">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-muted small mb-1">Address</div>
                        <div class="fw-medium"><?php echo htmlspecialchars($c->address) ?: '—'; ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">City</div>
                        <div class="fw-medium"><?php echo htmlspecialchars($c->city) ?: '—'; ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">State</div>
                        <div class="fw-medium"><?php echo htmlspecialchars($c->state) ?: '—'; ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-muted small mb-1">Zip</div>
                        <div class="fw-medium"><?php echo htmlspecialchars($c->zip) ?: '—'; ?></div>
                    </div>
                </div>
            </div>

            <?php if (!empty($c->notes)): ?>
            <div class="hr-text hr-text-left my-3">Notes</div>
            <div class="text-body"><?php echo nl2br(htmlspecialchars($c->notes)); ?></div>
            <?php endif; ?>

        </div><!-- /.modal-body -->

        <div class="modal-footer">
            <button type="button" class="btn btn-link link-secondary"
                    data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" id="btnEditFromView"
                    onclick="openEditFromView(<?php echo (int)$c->custid; ?>, this)">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" class="me-1 icon">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4"/>
                    <path d="M13.5 6.5l4 4"/>
                </svg>
                Edit Customer
            </button>
        </div>

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->

<script>
/*
 * openEditFromView — fixes "aria-hidden on focused element" warning.
 *
 * 1. blur() the button so nothing inside the modal holds focus.
 * 2. Listen once for 'hidden.bs.modal' (fires after animation ends).
 * 3. Hide the modal.
 * 4. editCustomer() is called only after the modal is fully gone.
 */
function openEditFromView(custId, btn) {
    if (btn) btn.blur();

    $('#mdCustomer')
        .one('hidden.bs.modal', function () {
            editCustomer(custId);
        })
        .modal('hide');
}
</script>