<div class="element-wrapper">
<div class="container mt-4">
 
  <h6 class="element-header">
      Open Discrepancies
    </h6>
	

<div class="element-box">

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Tail</th>
        <th>Description</th>
        <th>Discovered At</th>
        <th>Severity</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($discrepancies)): ?>
        <?php foreach($discrepancies as $d): ?>
          <tr>
            <td><?php echo $d->tail_number; ?></td>
            <td><?php echo $d->description; ?></td>
            <td><?php echo $d->discovered_at; ?></td>
            <td><?php echo $d->severity; ?></td>
            <td>
              <span class="badge badge-<?php echo $d->status=='OPEN'?'danger':'secondary'; ?>">
                <?php echo $d->status; ?>
              </span>
            </td>
            <td>
              <a href="<?php echo site_url('mel/create/'.$d->id); ?>" 
                 class="btn btn-sm btn-primary">
                Create MEL
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="6">No open discrepancies found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</div>
</div>
