<div class="element-wrapper">
<div class="container mt-4">
 
  <h6 class="element-header">
     Create MEL Deferral
    </h6>
	<div class="element-box">
  
  <p><strong>Discrepancy:</strong> <?php echo $disc->description; ?> (Tail <?php echo $disc->tail_number; ?>)</p>

  <?php echo form_open_multipart('mel/store'); ?>
    <input type="hidden" name="discrepancy_id" value="<?php echo $disc->id; ?>">
    <input type="hidden" name="tail_number" value="<?php echo $disc->tail_number; ?>">

    <div class="form-group">
  <label>Select MEL Item</label>
  <select name="mel_item_id" class="form-control" required>
    <option value="">--Select--</option>
    <?php foreach($items as $i): ?>
      <option value="<?php echo $i->id; ?>">
        [<?php echo $i->ata_code; ?>] <?php echo $i->ref_number; ?> - <?php echo $i->title; ?> (Default Cat <?php echo $i->default_category; ?>)
      </option>
    <?php endforeach; ?>
  </select>
</div>

    <div class="form-group">
      <label>Category</label>
      <select name="category" class="form-control" required>
        <option value="">--Select--</option>
        <option value="A">A</option>
        <option value="B">B (3 days)</option>
        <option value="C">C (10 days)</option>
        <option value="D">D (120 days)</option>
      </select>
    </div>

    <div class="form-group">
      <label>Start Date</label>
      <input type="date" name="start_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
    </div>

    <div class="form-group">
      <label>Placard</label><br>
      <input type="checkbox" name="placard_required" value="1" checked> Placard applied<br>
      <input type="file" name="placard_photo" class="form-control mt-2">
    </div>

    <div class="form-group">
      <label>Operational Restrictions</label>
      <textarea name="ops_restrictions" class="form-control" rows="3"></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Create Deferral</button>
  <?php echo form_close(); ?>
</div>
</div>
</div>
