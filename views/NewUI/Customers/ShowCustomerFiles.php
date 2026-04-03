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
                </svg>
                Attached Documents
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
            <?php if (!empty($files)): ?>
                <div class="list-group list-group-flush">
                    <?php
                    $count = 1;
                    foreach ($files as $file):
                        $url      = base_url('assets/EFB/' . $file['url']);
                        $filename = htmlspecialchars($file['filename']);
                        $ext      = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                        /* Pick icon by extension */
                        if ($ext === 'pdf') {
                            $iconPath = 'M14 3v4a1 1 0 0 0 1 1h4M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z M9 17l0 -5 M12 17v-1a1 1 0 1 1 2 0v1a1 1 0 1 1 -2 0 M9 13a2 2 0 0 1 4 0';
                            $iconColor = 'text-red';
                        } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                            $iconPath = 'M15 8h.01 M3 6a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v12a3 3 0 0 1 -3 3h-12a3 3 0 0 1 -3 -3v-12z M3 16l5 -5c.928 -.893 2.072 -.893 3 0l4 4 M14 14l1 -1c.928 -.893 2.072 -.893 3 0l3 3';
                            $iconColor = 'text-green';
                        } else {
                            $iconPath = 'M14 3v4a1 1 0 0 0 1 1h4 M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z';
                            $iconColor = 'text-muted';
                        }
                    ?>
                    <a href="<?php echo $url; ?>" target="_blank" rel="noopener noreferrer"
                       class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3">

                        <!-- File icon -->
                        <span class="<?php echo $iconColor; ?> flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <?php foreach (explode(' M', $iconPath) as $i => $p): ?>
                                    <path d="<?php echo ($i === 0 ? '' : 'M') . $p; ?>"/>
                                <?php endforeach; ?>
                            </svg>
                        </span>

                        <!-- File name -->
                        <span class="flex-grow-1 fw-medium"><?php echo $filename; ?></span>

                        <!-- Counter badge -->
                        <span class="badge bg-secondary-lt text-secondary ms-auto"><?php echo $count; ?></span>

                        <!-- Open icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="text-muted flex-shrink-0">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 6h-6a2 2 0 0 0 -2 2v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-6"/>
                            <path d="M11 13l9 -9"/><path d="M15 4h5v5"/>
                        </svg>
                    </a>
                    <?php $count++; endforeach; ?>
                </div>
            <?php else: ?>
                <!-- Empty state -->
                <div class="empty py-4">
                    <div class="empty-img">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1" stroke-linecap="round" stroke-linejoin="round"
                             class="text-muted">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M14 3v4a1 1 0 0 0 1 1h4"/>
                            <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/>
                        </svg>
                    </div>
                    <p class="empty-title">No documents found</p>
                    <p class="empty-subtitle text-muted">
                        No files have been attached to this customer yet.
                    </p>
                </div>
            <?php endif; ?>
        </div><!-- /.modal-body -->

        <div class="modal-footer">
            <button type="button" class="btn btn-link link-secondary"
                    data-bs-dismiss="modal">Close</button>
        </div>

    </div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->