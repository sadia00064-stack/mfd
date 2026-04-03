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
    
    <!-- Modal: TT Correction (Admin Only) -->
    <div class="modal fade" id="mdTTCorrection" tabindex="-1" role="dialog" aria-labelledby="ttCorrectionTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ttCorrectionTitle">Correct Aircraft Total Time</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frmTTCorrection">
                    <div class="modal-body">
                        <input type="hidden" id="ttAircraftId" name="ttAircraftId" />
                        
                        <!-- Current TT Display -->
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Current Total Time:</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="ttCurrentTT" name="ttCurrentTT" readonly style="background-color: #f0f0f0; font-weight: bold;" />
                            </div>
                        </div>
                        
                        <!-- New TT Input -->
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">New Total Time: <span class="text-danger">*</span></label>
                            <div class="col-md-8">
                                <input type="number" class="form-control" id="ttNewTT" name="ttNewTT" step="0.1" min="0" required placeholder="Enter corrected TT (e.g., 1442.7)" />
                                <small class="form-text text-muted">Hours (e.g., 1442.7)</small>
                            </div>
                        </div>
                        
                        <!-- Correction Date -->
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Date of Correction: <span class="text-danger">*</span></label>
                            <div class="col-md-8">
                                <input type="text" class="form-control single-daterange4" id="ttCorrectionDate" name="ttCorrectionDate" required placeholder="mm/dd/yyyy" />
                                <small class="form-text text-muted">When did this correction occur?</small>
                            </div>
                        </div>
                        
                        <!-- Reason (Free Text) -->
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Reason: <span class="text-danger">*</span></label>
                            <div class="col-md-8">
                                <textarea class="form-control" id="ttReason" name="ttReason" rows="3" required placeholder="e.g., Data entry error, Migration from paper logbook, Hobbs meter replacement..."></textarea>
                                <small class="form-text text-muted">Explain why this correction is needed</small>
                            </div>
                        </div>
                        
                        <!-- Optional Notes -->
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Additional Notes:</label>
                            <div class="col-md-8">
                                <textarea class="form-control" id="ttNotes" name="ttNotes" rows="2" placeholder="Optional additional details..."></textarea>
                            </div>
                        </div>
                        
                        <!-- Warning Message -->
                        <div class="alert alert-warning" role="alert">
                            <strong><i class="os-icon os-icon-alert-triangle"></i> Important:</strong>
                            This will update the aircraft's Total Time and affect maintenance forecasting from this point forward. 
                            <strong>Historical flight logs will NOT be changed.</strong>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="btnSaveTTCorrection">Save Correction</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Modal: TT Correction -->
    
    <div class="element-actions"></div>
    <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>

    <!---->
	<div class="card-body pt-2 pb-4 px-4">
                <!-- main heading: exactly "⚠️ Maintenance Module Update" with glyph -->
                <h2 class="display-5 font-weight-bold mb-3" style="color: #092133;">
                    <span class="mr-2" style="font-size: 2.4rem;">⚠️</span> 
                    Maintenance Module Update
                    <span class="badge badge-warning align-middle ml-2" style="font-size: 1rem; background: #f3b229; border: 1px solid #b17418;">v2.0</span>
                </h2>

                <!-- THE CORE MESSAGE: legacy maintenance page warning -->
                <div class="alert-mx mb-4 d-flex">
                    <div style="font-size: 2rem; line-height: 1; margin-right: 1rem;">⏳</div>
                    <div>
                        <strong class="text-dark" style="font-size: 1.3rem;">The legacy maintenance page is being phased out.</strong><br>
                        <span class="text-secondary" style="font-size: 1.2rem;">Please begin using the new <span class="font-weight-bold px-2 py-1" style="background: #ffecb3; border-radius: 30px;">Maintenance (MX) module</span> immediately to avoid disruption.</span>
                    </div>
                </div>

                <!-- 👉 Access the new myFLIGHTDATA MX dashboard here (prominent action) -->
                

                <!-- divider for extra context -->
                <hr class="dashed my-4">

                <!-- plain-text direct link as mentioned in the prompt, with a shortcode -->
                <div class="d-flex align-items-center dash-link">
                    <i class="fas fa-paper-plane text-primary mr-2"></i> 
                    <span> <a href="<?=site_url()?>Maintenance/Dashboard">Access the new myFLIGHTDATA MX dashboard here</a></span>
                    
                </div>

                <!-- subtle footer note with original screenshot consistency -->
                
            </div>
	<!---->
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
                                        <!---<option value="Due Date">Next Due Date</option>---->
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
                                <label class="col-md-4"><!---Frequency (Hours)--->Next Due Hours </label>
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
                                <label class="col-md-4">Due Next <div class="tooltip-container tooltip-right">
            <span class="question-mark">?</span>
            <div class="tooltip-text">
                Aircraft is flagged and cannot schedule, unless overridden. 
            </div>
        </div></label> 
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
							  

					  
                                <label class="col-md-4">Scheduled Date  <div class="tooltip-container tooltip-right">
            <span class="question-mark">?</span>
            <div class="tooltip-text">
               Optional scheduled reminder.
            </div>
        </div></label>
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
                    <div class="col-md-6">
                        <div class="form-group row" >
                            <div class="col-md-12">
                                <?php if($_SESSION['AccountObject']['accounttype'] == 1 || $_SESSION['AccountType'] == 'Operator'): // Admin or Operator only ?>
                                <button type="button" class="btn btn-sm btn-warning" onclick="openTTCorrectionModal()" id="btnCorrectTT" style="display:none;">
                                    <i class="os-icon os-icon-edit"></i> Correct Total Time
                                </button>
                                <span id="currentTTDisplay" style="margin-left: 10px; font-weight: bold; display:none;"></span>
                                <?php endif; ?>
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
                                <th>NEXT INSPECTION   <div class="tooltip-container tooltip-right">
            <span class="question-mark">?</span>
            <div class="tooltip-text">
              

Aircraft is flagged and cannot schedule, unless overridden. 
            </div>
        </div></th>
								<th>Scheduled Date <div class="tooltip-container tooltip-right">
            <span class="question-mark">?</span>
            <div class="tooltip-text">
              

 Optional scheduled reminder.  
            </div>
        </div></th>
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
            $('.dvHours').hide();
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
		
		$('#drpAircraft').change(function() {
			  var selected = $("#drpFreqType :selected").val();
			  
			  if(selected=="Hours")
            AircraftChanged();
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
                        
                        // Show TT Correction button and current TT for admin or operator
                        <?php if($_SESSION['AccountObject']['accounttype'] == 1 || $_SESSION['AccountType'] == 'Operator'): ?>
                        $('#btnCorrectTT').show();
                        $('#currentTTDisplay').show().text('Current TT: ' + parseFloat(aircraft.startmaintenence).toFixed(1) + ' hours');
                        // Store aircraft data for TT correction
                        window.currentAircraftData = {
                            id: aircraft.id,
                            tailnumber: aircraft.aircrafttailnumber,
                            currentTT: aircraft.startmaintenence
                        };
                        <?php endif; ?>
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
    
    // ============= TT Correction Functions =============
    
    function openTTCorrectionModal() {
        if (!window.currentAircraftData) {
            swal('Error', 'Please select an aircraft first', 'error');
            return;
        }
        
        // Populate modal fields
        $('#ttAircraftId').val(window.currentAircraftData.id);
        $('#ttCurrentTT').val(parseFloat(window.currentAircraftData.currentTT).toFixed(1));
        $('#ttNewTT').val('');
        $('#ttCorrectionDate').val('');
        $('#ttReason').val('');
        $('#ttNotes').val('');
        
        // Open modal
        $('#mdTTCorrection').modal('show');
    }
    
    // Handle TT Correction form submission
    $(document).ready(function() {
        $('#frmTTCorrection').on('submit', function(e) {
            e.preventDefault();
            
            // Validation
            var newTT = parseFloat($('#ttNewTT').val());
            var currentTT = parseFloat($('#ttCurrentTT').val());
            var reason = $('#ttReason').val().trim();
            var correctionDate = $('#ttCorrectionDate').val();
            
            if (!newTT || newTT < 0) {
                swal('Error', 'Please enter a valid Total Time value', 'error');
                return;
            }
            
            if (!correctionDate) {
                swal('Error', 'Please select a correction date', 'error');
                return;
            }
            
            if (!reason) {
                swal('Error', 'Please provide a reason for this correction', 'error');
                return;
            }
            
            // Confirmation
            var confirmMsg = 'Are you sure you want to correct the Total Time from ' + 
                            currentTT.toFixed(1) + ' to ' + newTT.toFixed(1) + ' hours?\n\n' +
                            'This will affect maintenance forecasting from this point forward.\n' +
                            'Historical flight logs will NOT be changed.';
            
            if (!confirm(confirmMsg)) {
                return;
            }
            
            // Collect form data
            var formData = {
                aircraft_id: $('#ttAircraftId').val(),
                old_tt: currentTT,
                new_tt: newTT,
                correction_date: correctionDate,
                reason: reason,
                notes: $('#ttNotes').val()
            };
            
            // Submit to backend
            $("#loaderwrapper").show();
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url(); ?>Aircraft/SaveTTCorrection',
                data: formData,
                success: function (response) {
                    $("#loaderwrapper").hide();
                    
                    try {
                        var result = JSON.parse(response);
                        if (result.success) {
                            $('#mdTTCorrection').modal('hide');
                            swal('Success', result.message || 'Total Time corrected successfully', 'success');
                            
                            // Refresh aircraft data and maintenance table
                            AircraftChanged();
                            loadMaintenanceTable();
                        } else {
                            swal('Error', result.message || 'Failed to save TT correction', 'error');
                        }
                    } catch(ex) {
                        swal('Error', response, 'error');
                    }
                },
                error: function (xhr, status, error) {
                    $("#loaderwrapper").hide();
                    swal('Error', 'An error occurred: ' + error, 'error');
                }
            });
        });
    });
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
	</style>
	<style>
/* Card polish */
.card-body {
    background: #ffffff;
    border-radius: 18px;
}

/* Heading refinement */
.card-body h2 {
    letter-spacing: -0.5px;
}

/* Custom MX button */
.btn-mx {
    background: linear-gradient(135deg, #0d6efd, #092133);
    color: #fff;
    padding: 0.7rem 1.6rem;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.05rem;
    box-shadow: 0 6px 18px rgba(13, 110, 253, 0.25);
    transition: all 0.3s ease;
}

.btn-mx:hover {
    background: linear-gradient(135deg, #0b5ed7, #061521);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(13, 110, 253, 0.35);
}

/* Legacy alert box */
.alert-mx {
    background: linear-gradient(135deg, #fff8e1, #fff3cd);
    border-left: 6px solid #f3b229;
    padding: 1.4rem 1.5rem;
    border-radius: 14px;
    align-items: center;
}

/* Legacy pill */
.legacy-pill {
    background: #ffe6e6;
    color: #b02a37;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.95rem;
    border: 1px solid #f5c2c7;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
}

/* Dashed divider */
hr.dashed {
    border-top: 2px dashed #dee2e6;
}

/* Dashboard link section */
.dash-link {
    background: #f8fbff;
    padding: 0.9rem 1.2rem;
    border-radius: 12px;
    border: 1px solid #e3efff;
    font-size: 1rem;
}

.dash-link code {
    background: #e7f1ff;
    padding: 0.3rem 0.6rem;
    border-radius: 8px;
    font-size: 0.95rem;
    color: #0d6efd;
}

/* Footer note */
.small.text-secondary {
    font-size: 0.9rem;
}

/* Responsive improvements */
@media (max-width: 768px) {
    .display-5 {
        font-size: 1.8rem;
    }

    .btn-mx {
        width: 100%;
        text-align: center;
    }

    .legacy-pill {
        margin-top: 0.75rem;
    }
}
</style>