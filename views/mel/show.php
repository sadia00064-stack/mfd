<div class="element-wrapper">
<div class="container mt-4">
 
  <h6 class="element-header">
  
  MEL Deferral Detail</h6>
  <div class="element-box">
  

  <table class="table table-bordered">
    <tr><th>Tail Number</th><td><?php echo $def->tail_number; ?></td></tr>
    <tr><th>MEL Item</th><td><?php echo $def->item_title; ?></td></tr>
    <tr><th>Category</th><td><?php echo $def->category; ?></td></tr>
    <tr><th>Start Date</th><td><?php echo $def->start_date; ?></td></tr>
    <tr><th>Due Date</th><td><?php echo $def->due_date; ?></td></tr>
    <tr><th>Status</th><td><span class="badge badge-<?php echo $def->status=='ACTIVE'?'success':($def->status=='EXPIRED'?'danger':'secondary'); ?>"><?php echo $def->status; ?></span></td></tr>
    <tr><th>Ops Restrictions</th><td><?php echo nl2br($def->ops_restrictions); ?></td></tr>
  </table>

  <h5>Placard</h5>
  <?php if($def->placard_photo): ?>
    <img src="<?php echo base_url('uploads/mel/placards/'.$def->placard_photo); ?>" style="max-width:300px;">
  <?php else: ?>
    <p>No photo uploaded</p>
  <?php endif; ?>

  <div class="mt-3">
    <?php if($def->status=='ACTIVE'): ?>
      <a href="<?php echo site_url('mel/extend/'.$def->id); ?>" class="btn btn-warning">Request Extension</a>
      <a href="<?php echo site_url('mel/close/'.$def->id); ?>" class="btn btn-success">Close/Repair</a>
    <?php endif; ?>
  </div>

<h5 class="mt-4">Extension History</h5>
<?php if (!empty($def->extensions)): ?>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Reason</th>
        <th>New Due Date</th>
        
        <th>Requested At</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($def->extensions as $ext): ?>
      <tr>
        <td><?php echo nl2br(htmlspecialchars($ext->reason)); ?></td>
        <td><?php echo $ext->new_due_date; ?></td>
        <!---<td>
          <a href="<?php echo base_url('uploads/mel/fsdo_docs/'.$ext->fsdo_doc); ?>" target="_blank">
            View Document
          </a>
        </td>--->
        <td><?php echo $ext->requested_at; ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php else: ?>
  <p>No extensions recorded.</p>
<?php endif; ?>
</div>
</div>
</div>