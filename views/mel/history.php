<div class="element-wrapper">
<div class="container mt-4">
 
  <h6 class="element-header">
  MEL History</h6>
<div class="element-box">
  <?php echo form_open('mel/history',['method'=>'get','class'=>'form-inline']); ?>
    <input type="date" name="from" class="form-control mr-2" value="<?php echo $this->input->get('from'); ?>">
    <input type="date" name="to" class="form-control mr-2" value="<?php echo $this->input->get('to'); ?>">
    <button class="btn btn-primary">Filter</button>
  <?php echo form_close(); ?>
<?php if (!empty($history)): ?>
  <table class="table table-bordered mt-3">
    <thead>
      <tr>
        <th>Tail</th>
        <th>MEL Item</th>
        <th>Category</th>
        <th>Start</th>
        <th>Due</th>
        <th>Closed</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($history as $h): ?>
        <tr>
          <td><?php echo $h->tail_number; ?></td>
          <td><?php echo $h->item_title; ?></td>
          <td><?php echo $h->category; ?></td>
          <td><?php echo $h->start_date; ?></td>
          <td><?php echo $h->due_date; ?></td>
          <td><?php echo $h->closed_at; ?></td>
          <td><a href="<?php echo site_url('mel/deferral/'.$h->id); ?>" class="btn btn-sm btn-info">Detail</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table><?php else: ?>
    <div class="alert alert-info mt-3">
      No active MEL deferrals found for your operation.
    </div><?php endif; ?>
</div>
</div>
</div>
