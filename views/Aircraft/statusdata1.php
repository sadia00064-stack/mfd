<style> 

    .table tfoot th, .table thead th {
    
}
.full-width{
    width: 100% 
}

</style>


<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
    <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>

    <!-- Legacy Maintenance deprecation warning -->
    <div class="element-box" style="margin-bottom: 24px;">
        <div role="alert" style="background: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div style="display: flex; align-items: center; margin-bottom: 14px;">
                <i class="fa fa-exclamation-triangle fa-lg" style="color: #f0ad4e; margin-right: 12px; flex-shrink: 0;" aria-hidden="true"></i>
                <strong style="font-size: 1.1em; color: #333;">Maintenance Module Update</strong>
                <span style="display: inline-block; background: #fcf8e3; color: #5a4a2a; border: 1px solid #f5e6b3; font-size: 0.75em; padding: 3px 10px; border-radius: 6px; margin-left: 10px;">v2.0</span>
            </div>
            <div style="background: #fcf8e3; border: 1px solid #f5e6b3; border-radius: 6px; padding: 14px 16px; margin-bottom: 14px;">
                <i class="fa fa-hourglass-half" style="color: #8a6d3b; margin-right: 10px;" aria-hidden="true"></i>
                <span style="color: #5a4a2a;">The legacy maintenance page is being phased out. Please begin using the new <mark style="background: #fdf1cf; color: inherit; padding: 1px 4px; border-radius: 2px;">Maintenance (MX) module</mark> immediately to avoid disruption.</span>
            </div>
            <div style="border: 1px dashed #dee2e6; border-radius: 6px; padding: 12px 16px; background: #fff;">
                <a href="<?php echo base_url('Maintenance/Dashboard'); ?>" style="color: #007bff; text-decoration: none; font-weight: 500;">
                    <i class="fa fa-paper-plane" style="margin-right: 8px;" aria-hidden="true"></i>Access the new myFLIGHTDATA MX dashboard here
                </a>
            </div>
        </div>
    </div>

    <div class="element-box">     
	   <div style="padding-top: 10px; padding-bottom: 20px">
			<input type="button" value="Add Aircraft Inspection" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="$('#dvAir').slideToggle(700);">
		</div>
        <div style="padding-top: 10px; padding-bottom: 20px">
			<input type="button" value="Add MEL" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="$('#dvMEL').slideToggle(700);">
		</div>
		
		<!------ADD MEL------>
		<div class="section" id="dvMEL" style="display:none">
            <div class="sHeader2">Add MEL</div> 
            <div class="sBody" style="padding: 15px 20px;">
			   <form id="frmMEL" action="" method="post">
                    <div class="row">
					<div class="col-md-6"  >
						<div class="form-group row" id="dvDueDate" style="">
                                <label class="col-md-4">Aircraft </label>
                                <div class="col-md-8">
                                     <?php echo $Aircrafts3 ?>    </div>
                            </div>
					</div>
					
					<div class="col-md-6"  >
						<div class="form-group row" id="dvDueDate" style="">
                                <label class="col-md-4">Expires </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control single-daterange4" id="dtexpire" name="dtexpire" />
                                </div>
                            </div>
					</div>
					
			<div class="col-md-6"  >
						<div class="form-group row" id="dvDueDate" style="">
                                <label class="col-md-4">Repair Category  
			<a href="#" class="help" data-toggle="modal" data-target="#pilot_new_records">?</a></label>
                                <div class="col-md-8">
                                  <select id="drpRepair" name="drpRepair" class="form-control">
                                        <option value="A">Category A</option>
                                        <option value="B">Category B</option>
                                        <option value="C">Category C</option>
                                        <option value="D">Category D</option>
                                        <option value="N">Category N</option>
                                       
                                    </select> </div>
                            </div>
					</div>
					
					
					<div class="col-md-6"  >
						<div class="form-group row" id="dvDueDate" style="">
                                <label class="col-md-4">Authorized By </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control " id="txtAuthorized" name="txtAuthorized" />
                                </div>
                            </div>
					</div>
					
			<div class="col-md-6"  >
						<div class="form-group row" id="dvDueDate" style="">
                                <label class="col-md-4">ATA/MEL System number </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control " id="txtSystem" name="txtSystem" />
                                </div>
                            </div>
					</div>
				<div class="col-md-6"  >
						<div class="form-group row" id="dvDueDate" style="">
                                <label class="col-md-4">AML Page Number </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control " id="txtAML" name="txtAML" />
                                </div>
                            </div>
					</div>
				<div class="col-md-6"  >
						<div class="form-group row" id="dvDueDate" style="">
                                <label class="col-md-4">Notes </label>
                                <div class="col-md-8">
                                <textarea tabindex="18" id="txtNotes" name="txtNotes" class="form-control" row="4"></textarea>
                                </div>
                            </div>
					</div>

   			
			</div>
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="AddMel()">
                    </div>		
					</form>
			</div>
			</div>
			
		
		<!------------>
		<!--------
         <div class="section" id="dvAir" style="display:none">
            <div class="sHeader2">Add Maintenance</div> 
            <div class="sBody" style="padding: 15px 20px;">
                <form id="frmMaintenance" action="" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Aircraft Registration  <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $Aircrafts ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Inspection Item<span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $Inspections ?>
                                    <br />
                                    <div id="dvCustom" style="display: none"><br>
                                        <input type="text" id="txCustomItem" placeholder="Add Custom Item" name="txCustomItem" class="form-control" />
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Reference <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txReference" name="txReference" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Frequency Type <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <select id="drpFreqType" name="drpFreqType" class="form-control">
                                        <option value="Month">Calendar Month</option>
                                        <option value="Days">Days</option>
                                        
                                        <option value="Hours">Hours</option>
                                        <option value="Cycles">Cycles</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row" id="dvFreq">
                                <label class="col-md-4">Frequency <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $Frequency ?>
                                </div>
                            </div>
                            <div class="form-group row" id="dvDays" style="display: none">
                                <label class="col-md-4">Frequency (Days) </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="txDays" name="txDays" />
                                </div>
                            </div>
                            
                          
                            <div class="form-group row" id="dvHours" style="display: none">
                                <label class="col-md-4"><!---Frequency (Hours)--->
								<!--Next Due Hours </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="txHours" name="txHours" />
                                </div>
                            </div>
                            <div class="form-group row" id="dvCycles" style="display: none">
                                <label class="col-md-4">Frequency (Cycles) </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="txCycles" name="txCycles" />
                                </div>
                            </div>
							
														 
                          <div class="form-group row dvHours"  style="display: none">
                              <label class="col-md-4">Current Maint </label>
                              <div class="col-md-8">
                                  <input type="text" class="form-control" onchange="fn_Diff(1)" id="txStartMaint" name="txStartMaint" disabled>

								 
								  
								  
                          </div>

                      </div>
					  
                        </div>
                        <div class="col-md-6"  >
						
                            <div class="form-group row dvDD" id="dvDueDate" style="">
                                <label class="col-md-4">Due Next </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control single-daterange4" id="dtDueDate" name="dtDueDate" />
                                </div>
                            </div>
													  <div class="form-group row" id="dvDueHour1" style="display:none; ">
                                <label class="col-md-4">Due Hours </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="txDuehr" name="txDuehr" />
                                </div>
                            </div>
							  <div class="row" >
							  

					  
                                <label class="col-md-4">Scheduled Date </label>
                                <div class="col-md-8">
                                  <input type="text" class="form-control single-daterange-new" id="dtSchdate" name="dtSchdate" />
                                </div>
                            </div>
                            
								 
					
                            <div class="form-group row" style="display:none;">
                                <label class="col-md-4">Amount of time before alert <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="txBefore" name="txBefore" value=0 />
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="AddMaintenance()">
                    </div>
                </form>
            </div>
        </div>
		---->
         <!---------------------->
		 <div class="section" id="dvAir" style="display:none">
    <div class="sHeader2">Add Maintenance</div> 
    <div class="sBody" style="padding: 15px 20px;">
        <form id="frmMaintenance" action="" method="post">
            <!-- Section 1: Basic Information -->
            <div class="form-section">
                <h5 class="section-title">Basic Information</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="drpAircraft">Aircraft Registration <span class="text-danger">*</span></label>
                            
                               <?php echo $Aircrafts ?>
                            
                            <small class="form-text text-muted">Select the aircraft requiring maintenance</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="drpInspections">Inspection Item <span class="text-danger">*</span></label>
                            <?php echo $Inspections ?>
                            <div id="dvCustom" style="display: none; margin-top: 10px;">
                                <input type="text" id="txCustomItem" placeholder="Enter Custom Inspection Item" name="txCustomItem" class="form-control" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="txReference">Reference</label>
                            <input type="text" id="txReference" name="txReference" class="form-control" placeholder="Enter reference documentation or manual" />
                            <small class="form-text text-muted">Optional: Manual section, service bulletin, or other reference</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section 2: Scheduling & Frequency -->
            <div class="form-section">
                <h5 class="section-title">Scheduling & Frequency</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="drpFreqType">Frequency Type <span class="text-danger">*</span></label>
                            <select id="drpFreqType" name="drpFreqType" class="form-control" required>
                                <option value="Month">Calendar Month</option>
                                <option value="Days">Days</option>
                                <option value="Hours">Hours</option>
                                <option value="Cycles">Cycles</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <!-- Dynamic frequency input based on selection -->
                        <div id="frequency-input-container">
                            <!-- This will be populated dynamically via JavaScript -->
                            <div class="form-group" id="dvFreq">
                                <label for="drpFrequency">Frequency</label>
                                 <?php echo $Frequency ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="dtSchdate">Scheduled Date</label>
                            <input type="text" class="form-control single-daterange-new" id="dtSchdate" name="dtSchdate" placeholder="Select scheduled date" />
                            <small class="form-text text-muted">Planned date for maintenance</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group dvDD" id="dvDueDate">
                            <label for="dtDueDate">Due Next</label>
                            <input type="text" class="form-control single-daterange4" id="dtDueDate" name="dtDueDate" placeholder="Select due date" />
                            <small class="form-text text-muted">Date when maintenance is due</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Section 3: Additional Details -->
            <div class="form-section">
                <h5 class="section-title">Additional Details</h5>
                <div class="row">
                    <div class="col-md-6">
					<div class="form-group row" id="dvDays" style="display:none;">
                                <label class="col-md-4">Frequency (Days) </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="txDays" name="txDays">
                                </div>
                            </div>
							
                        <div class="form-group" id="dvHours" style="display: none">
                            <label for="txHours">Next Due Hours</label>
                            <input type="number" class="form-control" id="txHours" name="txHours" placeholder="Enter hours" min="0" step="0.1" />
                        </div>
                        <div class="form-group dvHours" style="display: none">
                            <label for="txStartMaint">Current Maintenance Hours</label>
                            <input type="text" class="form-control" id="txStartMaint" name="txStartMaint" disabled />
                            <small class="form-text text-muted">Current aircraft maintenance hours (auto-populated)</small>
                        </div>
                    </div>
                    <div class="col-md-6" style="display:none;">
                        <div class="form-group" id="dvDueHour1" style="display:none;">
                            <label for="txDuehr">Due Hours</label>
                            <input type="number" class="form-control" id="txDuehr" name="txDuehr" placeholder="Enter due hours" min="0" step="0.1" />
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="form-actions text-center" style="padding-top: 20px">
                <button type="button" class="btn btn-primary" onclick="AddMaintenance()">Save Maintenance Record</button>
                <button type="button" class="btn btn-secondary" onclick="$('#dvAir').slideToggle(700);">Cancel</button>
            </div>
        </form>
    </div>
</div>



<script>
// Enhanced JavaScript for form handling
$(document).ready(function() {
    // Initialize Select2 for inspection dropdown
    var $select = $("#drpInspections");
    $select.select2({ width: '100%' });
    
    // Handle custom inspection item
    $select.on('select2:open', function (e) {
        if (!$('.select2-link').length) {
            $('.select2-dropdown').append('<div class="add-option"><span class="add-option-clk">+ Add Custom Item</span></div>');
        }
    });
    
    $(document).on("click", ".add-option-clk", function (e) {
        $('#drpInspections').select2('close');
        $('#dvCustom').show();
    });
    
    $('#drpInspections').change(function() {
        var selected = $(this).val();
        $('#dvCustom').hide();
        if(selected === 'Add Custom Item') {
            $('#dvCustom').show();
        }
    });
    
    // Handle frequency type changes
    $('#drpFreqType').change(function() {
        updateFrequencyInputs();
    });
    
    // Handle aircraft changes for maintenance tracking
    $('#drpAircraft').change(function() {
        AircraftChanged();
    });
    
    // Initialize form
    updateFrequencyInputs();
});

function updateFrequencyInputs() {
    var selected = $("#drpFreqType").val();
    
    // Hide all frequency inputs first
    $('#dvFreq, #dvDays, #dvHours, #dvCycles, .dvHours, .dvDD, #dvDueHour1').hide();
    
    // Show relevant inputs based on selection
    switch(selected) {
        case 'Month':
            $('#dvFreq, .dvDD').show();
            break;
        case 'Days':
            $('#dvDays, .dvDD').show();
            break;
        case 'Hours':
            $('#dvHours, .dvHours, #dvDueHour1').show();
            break;
        case 'Cycles':
            $('#dvCycles').show();
            break;
    }
}

// Rest of the JavaScript functions (AddMaintenance, AircraftChanged, etc.) remain the same
// as in the original code but will work with the reorganized form structure
</script>
		 
		 <!-------------------->
        
         <div class="section">
            <div class="sHeader2"> Aircraft Inspection</div>
                
            <div class="sBody">
                <div class="row" style="padding-left: 15px;">
                     <div class="col-md-6">
                        <div class="form-group row" >
                            <label class="col-md-6">Aircraft Registration  :</label>
                            <div class="col-md-6">
                                <?php echo $Aircrafts2 ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group row" >
                            <div class="col-md-12">
                                
                            </div>
                        </div>
                    </div>
                   
                </div>
                 <div class="table-responsive" style="font-size:9px">
                    <table id="tbMaintenance" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <!--<th>REGISTRATION NUMBER</th>-->
                                <th>INSPECTION ITEM</th>
                                <!---<th>FREQUENCY TYPE</th>
                                <th>FREQUENCY</th>--->
                                <th>REFERENCE</th>
                                <!---<th>DATE COMPLIED WITH</th>
                                <!---<th>LAST COMPLIED WITH</th>--->
                                <th>NEXT INSPECTION</th>
								<th>Scheduled Date</th>
                               <!---- <th>ALERT TIME</th>--->
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
        
         
         <div class="section">
            <div class="sHeader2">MEL Tracking</div>
                
            <div class="sBody">
               <!---- <div class="row" style="padding-left: 15px;">
                     <div class="col-md-6">
                        <div class="form-group row" >
                            <label class="col-md-6">Aircraft Registration Number :</label>
                            <div class="col-md-6">
                                <?php //echo $Aircrafts3 ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group row" >
                            <div class="col-md-12">
                                
                            </div>
                        </div>
                    </div>
                   
                </div>----->
                 <div class="table-responsive" style="font-size:9px">
                    <table id="tbMel" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
							<th>Aircraft Registration </th>
							<th>Repair Category</th>
							<th>System #</th>
							<th>Authorized By</th>
							<th>Expire</th>
							<th>AML</th>
							<th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
		
		
    </div>
</div>
<div id="pilot_new_records" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
     
      </div>
      <div class="modal-body">
	     <h4 class="modal-title">MEL</h4>
        
<p>
Repair Category Column: FAA requires us to accomplish repairs of inoperative instrument or equipment items, deferred in accordance with the MEL or CDL, at or prior to the repair times established by the following letter designators. The responsibility for compliance with repair time limitations rests with the Director of Maintenance. Deferrals fall within one of the following classifications:
Category A: Must be repaired within the time interval specified in the Remarks and Exceptions column of the MEL or CDL. For time intervals specified in consecutive “calendar days” or “flight days”, the Date Of Deferral is excluded. For all other time intervals (flights, flight legs, cycles, hours, etc.), repair interval begins at the point when the item is deferred in accordance with the MEL or CDL.

</p>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

<script type="text/javascript">
    
    var mt_table=mt_table1 = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
	var count=0;
     $(document).ready(function () {
		var $select = $("#drpInspections");

		$select.select2({ width: '100%' });

		$select.on("select2:select", function(e) { 
        var a = $element.data('select2');
    });
			$select.on('select2:open', function (e) {
						$element = $(this);
                  count++;
				  if(count<9){
						var a = $element.data('select2');
						if (!$('.select2-link').length) {
							$parent = a.$results.parents('.select2-dropdown');
							if($(".add-option" ).length == 0) {
							$('.select2-dropdown').append('<div class="add-option"><span class="add-option-clk">+ Add custom Item</span></div>');
							}
				  }}
				  
					});
					
         loadMaintenanceTable();
         loadMelTable();
         
        $('#drpFreqType').change(function() {
            var selected = $("#drpFreqType :selected").val();
            $('#dvFreq').hide();
            $('#dvDays').hide();
            $('#dvDueDate').hide();
			 $('#dvDueHour').hide();
            $('#dvHours').hide();
            $('#dvCycles').hide();
            $('.dvDD').show();
			
			 if(selected === 'Cycles')
            {
				$('.dvDD').hide();
               // $('#dvFreq').show();
            }
            if(selected === 'Month')
            {
				$('#dvDueDate').show();
                $('#dvFreq').show();
            }
            if(selected === 'Days')
            {
				$('#dvDueDate').show();
                $('#dvDays').show();
            }
            if(selected === 'Due Date')
            {
                $('#dvDueDate').show();
            }
            if(selected === 'Hours')
            {
				$('#dvDueHour').show();
                $('#dvHours').show();
				$('.dvHours').show();
				$('.dvDD').hide();
				AircraftChanged();
				//
				/*
				 id = $('#drpAircraft :selected').val();
				 console.log(id);
        //Send data
		if(id<=0)
			return;
        $("#loaderwrapper").show();
		
        $.ajax({
            type: 'POST',
            url: 'https://www.myflightdata.com/Recording/GetAircraft/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                try 
                {
                    var aircraft1 = JSON.parse(response);
					var aircraft=aircraft1[0];
                    //Hide both 
					//console.log(aircraft);
                    $('#dvOnOff').hide();
                    $('#dvHobbs').hide();
					//console.log(aircraft.trackmaintenancetime);
                    if(aircraft.trackmaintenancetime == 'HOBBS meter')
                    {
                        $('#dvHobbs').show();
						$('#txStartMaint').val(aircraft.startmaintenence);
                        $('#txMaintType').val(aircraft.trackmaintenancetime);
                    }
                    else if (aircraft.trackmaintenancetime === 'Off/On time')
                    {
                        $('#dvOnOff').show();
                        $('#txMaintType').val(aircraft.trackmaintenancetime);
                    }
                    else if (aircraft.trackmaintenancetime === 'Do not track')
                    {
                        $('#txMaintType').val(aircraft.trackmaintenancetime);
                    }
                    else 
                    {
                        $('#dvOnOff').show();
                    }
                }
                catch(ex)
                {
                   swal(response); 
                }
                

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });

				*/
				//
				
            }
            if(selected === 'Cycles')
            {
                $('#dvCycles').show();
            }
        });
        
        //Add custom inspection item 
        $('#drpInspections').append($('<option>', {value:'Add Custom Item', text:'Add Custom Item'}));
        //dvCustom
		$(this).on("click", ".add-option-clk", function (e) {
		//$(this).closest(".select2-container").hide();
		$('#drpInspections').select2('close');
			$select.select2();
		$('#dvCustom').show();
		});
        $('#drpInspections').change(function() {
            var selected = $("#drpInspections :selected").val();
			
            $('#dvCustom').hide();
            if(selected === 'Add Custom Item')
            {
                $('#dvCustom').show();
            }
        });
        
        $('#drpAircraft2').change(function() {
            loadMaintenanceTable();
        });
        
        $('#drpAircraft3').change(function() {
            loadMelTable();
        });
        
     });
    
	function AircraftChanged()
    {
        id = $('#drpAircraft :selected').val();
        //Send data
		if(id<=0)
			return;
        $("#loaderwrapper").show();
		
        $.ajax({
            type: 'POST',
            url: '<? echo site_url(); ?>/Recording/GetAircraft/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                try 
                {
                    var aircraft1 = JSON.parse(response);
					var aircraft=aircraft1[0];
                    //Hide both 
					//console.log(aircraft);
                    $('#dvOnOff').hide();
                    $('#dvHobbs').hide();
					//console.log(aircraft.trackmaintenancetime);
                    if(aircraft.trackmaintenancetime == 'HOBBS meter')
                    {
                        $('#dvHobbs').show();
						$('#txStartMaint').val(aircraft.startmaintenence);
                        $('#txMaintType').val(aircraft.trackmaintenancetime);
                    }
                    else if (aircraft.trackmaintenancetime === 'Off/On time')
                    {
                        $('#dvOnOff').show();
                        $('#txMaintType').val(aircraft.trackmaintenancetime);
                    }
                    else if (aircraft.trackmaintenancetime === 'Do not track')
                    {
                        $('#txMaintType').val(aircraft.trackmaintenancetime);
                    }
                    else 
                    {
                        $('#dvOnOff').show();
                    }
                }
                catch(ex)
                {
                   swal(response); 
                }
                

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }
    

        
     function loadMelTable()
     {
        $('#tbMel').DataTable().clear().destroy();
        var airc = $("#drpAircraft3 :selected").val();
        var lurl = "<?php echo base_url(); ?>Aircraft/GetMel_req?Aircraft="+airc;
        mt_table1 = $("#tbMel").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true, "order": [[ 2, "desc" ]],
            "sAjaxSource": lurl,
            "aoColumns": [
			{data:'aircrafttailnumber'},
			{data:'drpRepair',
			"render":function(data)
                    {
						
						return data;
						
					}
			
			},
			{data:'txtSystem'},
			{data:'txtAuthorized'},
			{data:'dtexpire',
			render:function(data)
			{
				return moment(data).format('MM/DD/YYYY');
				
				
			}
			
			
			},
			{data:'txtAML'},
			
                {
                    data: 'id', 
                    "render":function(data)
                    {
                       // if(actype !== 4 && actype !== 5)
                       // {
                            return '<span class="btn btn-link"  onclick="DeleteMel('+data+')">Delete</span>';
                       // }
                    }
                }
			
              
            ]

        });
     }
     function loadMaintenanceTable()
     {
        $('#tbMaintenance').DataTable().clear().destroy();
        var airc = $("#drpAircraft2 :selected").val();
        var lurl = "<?php echo base_url(); ?>Aircraft/GetMaintenance2_req?Aircraft="+airc;
        mt_table = $("#tbMaintenance").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true, "order": [[ 2, "desc" ]],
            "sAjaxSource": lurl,
            "aoColumns": [
//                { data: 'aircrafttailnumber'},
                { data: 'type'},
               // { data: 'frequencytype'},
             ///   { data: 'frequency'},
                { data: 'reference'},
                /*{ 
                    data: 'compliedwith',
                    "render":function(data)
                    {
                        if(data=='01/01/1900' || data === '1900-01-01 00:00:00')
                        {
                            return '';
                        }
                        return data;
                    }
                },*/
              /*  { 
                    data: 'hourcompliedwith',
                    "render":function(data)
                    {
                        return data+' hours';
                    }
                },*/
                { 
                    data: 'nextinspectiondue',
                    "render":function(data, type, full)
                    {
                        try 
                        {
						 if(full['frequencytype'] === 'Month')
                            {
                                data = full['duedate'];
                                    if(moment() > moment(data))
                                    {
                                        return '<span  style="">'+moment(data).format('MM/DD/YYYY')+'</span>';
                                    }
									
									  return '<span  style="">'+moment(data).format('MM/DD/YYYY')+'</span>';
                            }
							
                            else if(full['frequencytype'] === 'Hours')
                            {
                                if( parseInt(full[initialtime])/60 > parseInt(data))
                                {
                                    return '<span class="text-danger">'+parseFloat(data).toFixed(1)+' hours</span>';
                                }
                                return parseFloat(data).toFixed(1) + ' hours';
                            }
                            else if(full['frequencytype'] === 'Cycles')
                            {
                                var tcycle = parseFloat(full['initialcycles']) + parseFloat(full['initialcycles']);
                                data = parseFloat(full['hourcompliedwith']) + parseFloat(full['frequency']);
                                if( tcycle > data)
                                {
                                    return '<span class="text-danger">'+data.toFixed(1)+' cycles</span>';
                                }
                                return parseFloat(data).toFixed(1) + ' cycles';
                            }
                            else if(full['frequencytype'] == 'Date' ||full['frequencytype'] == 'Days' || full['frequencytype'] == 'Due Date' )
                            {
                                data = '';
                                if(full['duedate'] != null)
                                {
                                    data = full['duedate'];
                                    if(moment() > moment(data))
                                    {
                                        return '<span  style="color:red">'+moment(data).format('MM/DD/YYYY')+'</span>';
                                    }
                                }
                                return moment(data).format('MM/DD/YYYY');
                            }
                            else 
                            {
                                return data; 
                            }
                            
                            
                        }
                        catch
                        {
                            return data;
                        }
                    }
                },
				 { 
                    data: 'schedule_date',
                    "render":function(data)
                    {
                        if(data!="0000-00-00"  && data != null)
                            return moment(data).format('MM/DD/YYYY');
                    
                        else 
                            return '';
					}
                },
                ///{ data: 'alerttime'},
                {
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="Edit('+data+')">Edit</span>';
                        }
                    }
                },
                {
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="Delete('+data+')">Delete</span>';
                        }
                    }
                }
            ]

        });
     }
      function Delete(id)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        if(confirm('Are you sure you want to permanently delete this item?') === false)
        {
            return; 
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Aircraft/DeleteMaintenance/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Deleted Aircraft Inspection Successfully');
                    mt_table.ajax.reload();
                }
                else 
                {
                    swal(response);
                }

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    } 
	
		 function DeleteMel(id)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        if(confirm('Are you sure you want to permanently delete this item?') === false)
        {
            return; 
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Aircraft/DeleteMel/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('MEL deleted successfully');
                    mt_table1.ajax.reload();
                }
                else 
                {
                    swal(response);
                }

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    } 
	
		
    function AddMel()
    {
		 var raw = $('#frmMEL').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
		  $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Aircraft/SaveAddMEL',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('MEL saved successfully');
                    mt_table1.ajax.reload();
                    clearField();
                }
                else 
                {
                    swal(response);
                }

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
	}
    function AddMaintenance()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        //validate input 
        if($('#drpAircraft :selected').val() === '-1')
        {
            swal('Please select an aircraft');
            return; 
        }
        if($('#drpInspections :selected').val() === '-1')
        {
            swal('Please select an inspection type');
            return; 
        }
        
        if($('#drpInspections').val() === '')
        {
            swal('Please select an inspection type');
            return; 
        }
        
        if($('#drpInspections').val() === 'Add Custom Item' && $('#txCustomItem').val() === '')
        {
            swal('Please input custom inspection type');
            return; 
        }
        //txCustomItem
        
        if($('#drpFreqType :selected').val() === 'Days' && $('#txDays').val() ==='')
        {
            swal('Please input frequecy (Days)');
            return; 
        }
        
        if($('#drpFreqType :selected').val() === 'Cycles' && $('#txCycles').val() ==='')
        {
            swal('Please input frequecy (Cycles)');
            return; 
        }
        if($('#drpFreqType :selected').val() === 'Hours' && $('#txHours').val() ==='')
        {
            swal('Please input frequecy (Hours)');
            return; 
        }
        
     //   if($('#txBefore').val() === '')
       // {
         //   swal('Please input time before alert');
          //  return; 
        //}
        
        var raw = $('#frmMaintenance').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        //Change form data if it's custom inspection 
        if($('#drpInspections').val() === 'Add Custom Item')
        {
            //txCustomItem
            frmData['drpInspections'] =  $('#txCustomItem').val();
        }
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Aircraft/SaveAddMaintenance',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Aircraft Inspection Saved Successfully');
                    mt_table.ajax.reload();
                    clearField();
                }
                else 
                {
                    swal(response);
                }

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
        
    }
    
       
    function Edit(id)
    {
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Aircraft/GetMaintEdit/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                
                $('#mdEdit').html(response);
                $('#mdEdit').modal('show');
                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }
    function clearField()
    {
        $('#txReference').val('');
        $('#txDays').val('');
        $('#txHours').val('');
        $('#txCycles').val('');
        $('#txBefore').val('');
    }
</script>
<style>
	
			.add-option {
				padding: 5px;
				border-top: 1px solid #ddd;
			}
			.add-option .add-option-clk {
				color: #5897fb;
				cursor: pointer;
			}
			.add-option .add-option-area {
				position: relative;
				height: 25px;
			}
			.add-option .add-option-area .add-option-input {
				position: absolute;
				left: 0;
				top: 0;
				width: 100%;
				height: 100%;
				padding-right: 40px;
				padding-left: 25px;
			}
			.section-title {
    color: #1977cc;
    margin-bottom: 15px;
    font-weight: 600;
}
	</style>