<div class="element-wrapper">
<div class="container mt-4">
 
  <h6 class="element-header">
  
  Close MEL Deferral</h6>
  <div class="element-box"><p>
    <strong>Tail:</strong> <?php echo $def->tail_number; ?> |
    <strong>MEL Item:</strong> <?php echo $def->item_title; ?> |
    <strong>Current Due:</strong> <?php echo $def->due_date; ?>
  </p>

  <?php echo form_open('mel/close/'.$def->id.''); ?>
    <div class="form-group">
      <label>Close Notes (what was repaired, parts replaced, etc.)</label>
      <textarea name="close_notes" class="form-control" rows="4" required></textarea>
    </div>

    <button type="submit" class="btn btn-success">Close MEL</button>
    <a href="<?php echo site_url('mel/show/'.$def->id); ?>" class="btn btn-secondary">Cancel</a>
  <?php echo form_close(); ?>
</div>
</div>
</div>
