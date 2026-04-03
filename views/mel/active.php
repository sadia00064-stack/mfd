<div class="element-wrapper">
<div class="container mt-4">
 
  <h6 class="element-header">
  Active MEL Deferrals</h6>
  <div class="element-box">
 <?php if (!empty($deferrals)): ?>
  <table class="table table-striped">
    <thead>
      <tr>
        <th>Tail</th>
        <th>MEL Item</th>
        <th>Category</th>
        <th>Start</th>
        <th>Due</th>
        <th>Days Left</th>
        <th>Status</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($deferrals as $d): ?>
        <?php
          $days = (new DateTime())->diff(new DateTime($d->due_date))->format('%r%a');
          $cls = $days < 0 ? 'text-danger' : ($days <= 7 ? 'text-warning' : 'text-success');
        ?>
        <tr>
          <td><?php echo $d->tail_number; ?></td>
          <td><?php echo $d->item_title; ?></td>
          <td><?php echo $d->category; ?></td>
          <td><?php echo $d->start_date; ?></td>
          <td><?php echo $d->due_date; ?></td>
          <td class="<?php echo $cls; ?>"><?php echo $days; ?></td>
          <td><?php echo $d->status; ?></td>
          <td><a href="<?php echo site_url('mel/show/'.$d->id); ?>" class="btn btn-sm btn-info">View</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
    <div class="alert alert-info mt-3">
      No active MEL deferrals found for your operation.
    </div>
  <?php endif; ?>
</div>
</div>
</div>
