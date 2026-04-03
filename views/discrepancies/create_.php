
<div class="container mt-4">
 
  <h6 class="element-header">
       Create Discrepancy
    </h6>
	<div class="element-box">
  <?php echo form_open('discrepancies/store'); ?>
    <input type="hidden" name="flight_log_id" value="<?php  //echo $flight->id; ?>">

    <div class="form-group">
      <label>Date/Time Discovered</label>
      <input type="datetime-local" name="discovered_at" class="form-control" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
    </div>

    <div class="form-group">
      <label>Tail Number</label>
      <?php echo $Aircrafts;  ?>
    </div>

    <div class="form-group">
      <label>Location (ICAO)</label>
      <input type="text" name="location" class="form-control" maxlength="10" required>
    </div>

    <div class="form-group">
      <label>Description of Discrepancy</label>
      <textarea name="description" class="form-control" rows="4" required></textarea>
    </div>

    <div class="form-group">
      <label>Discovery Phase</label>
      <select name="discovery_phase" class="form-control" required>
        <option value="">--Select--</option>
        <option>Preflight</option>
        <option>In-Flight</option>
        <option>Postflight</option>
      </select>
    </div>

    <div class="form-group">
      <label>Severity</label>
      <select name="severity" class="form-control" required>
        <option value="">--Select--</option>
        <option>Airworthiness</option>
        <option>Non-Airworthiness</option>
      </select>
    </div>

    <button type="submit" class="btn btn-danger">Add Discrepancy</button>
  <?php echo form_close(); ?>
</div>

</div>
