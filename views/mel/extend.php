<div class="element-wrapper">
<div class="container mt-4">
 
  <h6 class="element-header">
  Extend MEL Deferral</h6>
   <div class="element-box">
  <p>
    <strong>Tail:</strong> <?php echo $def->tail_number; ?> |
    <strong>MEL Item:</strong> <?php echo $def->item_title; ?> |
    <strong>Current Due:</strong> <?php echo $def->due_date; ?>
  </p>

  <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
  <?php endif; ?>

  <?php echo form_open_multipart('mel/extend/'.$def->id.''); ?>
    <div class="form-group">
      <label>Reason for Extension</label>
      <textarea name="reason" class="form-control" rows="3" required></textarea>
    </div>

    <div class="form-group">
      <label>New Due Date</label>
      <input type="date" name="new_due_date" class="form-control" required>
    </div>

    <div class="form-group"style="display:none;">
      <label>FAA Approval Document</label>
      <input type="file" name="fsdo_doc" class="form-control" accept=".pdf,.jpg,.jpeg,.png" >
    </div>

    <button type="submit" class="btn btn-warning">Submit Extension</button>
    <a href="<?php echo site_url('mel/show/'.$def->id); ?>" class="btn btn-secondary">Cancel</a>
  <?php echo form_close(); ?>
</div>
</div>
</div>
