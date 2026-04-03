<script src="<?php echo base_url() ?>assets/js/main.js" type="text/javascript"></script>
<?php 

    $btText = "Save Flight Leg Times";
    if($isEntered == 'Yes')
    {
        $btText = 'Flight Enter';
    }
?>
<style> 
    .section{
        width:100%;
    }
</style>

<div class="modal-dialog modal-centered" role="document" style="max-width: 800px;">
    <div class="modal-content text-center">
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
            <h4 class="onboarding-title">
                Edit Flight Entry
            </h4>
            
        <form method="post" action="" id="frmAddLeg" name="frmAddLeg">
                <input type="hidden" id="txID"  name="txID" value="<?php echo $Logbook->id ?>"/>
                <input type="hidden" id="txMaintType" name="txMaintType" />
                <input type="hidden" id="txCalculated" name="txCalculated" value="<?php echo $Logbook->calculated_time?>" />
                <input type="hidden" id="txPilot" name="txPilot" value="<?php echo $Logbook->pilotid?>" />
                 <div class="row" style="padding-top: 20px">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> Pilot Name: </label>
                              <div class="col-md-8">
                                  <strong><?php echo $Logbook->pilotname ?></strong>
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Crew Position </label>

                              <div class="col-md-8">
                                  <?php echo $CrewPositions ?>
                              </div>
                          </div>
                      </div>
                </div>
                
                <div class="row" style="padding-top: 20px">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> Aircraft Registration No </label>
                              <div class="col-md-8">
                                  <?php echo $Aircrafts ?>
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Departure Airport </label>

                              <div class="col-md-8">
                                  <input type="text" class="form-control" id="txDepart" name="txDepart" value="<?php echo $Logbook->departure_airport  ?>" />
                              </div>
                          </div>
                      </div>
                </div>
                
                <div class="row">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> Arrival Airport </label>
                              <div class="col-md-8">
                                  <input type="text" class="form-control" id="txArrival" name="txArrival" value="<?php echo $Logbook->arrival_airport  ?>" />
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Out Time </label>

                              <div class="col-md-8">
							        <input type="text" class="form-control edit-daterange" id="dtOutTime" name="dtOutTime" value="<?php echo $Logbook->leg_out_time  ?>" />
                              </div>
                          </div>
                      </div>
                </div>
                <div class="row" id="dvOnOff">
                      <div class="col-md-6" style="display:none;">
                          <div class="form-group row">
                              <label class="col-md-4"> Off Time </label>
                              <div class="col-md-8">
                                  <input type="text" class="form-control edit-daterange" id="dtOffTime" name="dtOffTime" value="<?php echo $Logbook->leg_off_time  ?>" />
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6" style="display:none;">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> On Time </label>

                              <div class="col-md-8">
                                  <input type="text" class="form-control single-daterange2" id="dtOnTime" name="dtOnTime" value="<?php echo $Logbook->leg_on_time  ?>" />
                              </div>
                          </div>
                      </div>
                </div>
                
                
                <div class="row" id="dvHobbs">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> Start Maint </label>
                              <div class="col-md-8">
                                  <input type="number" class="form-control" id="txStartMaint" name="txStartMaint" value="<?php echo $Logbook->hobbsstartreading  ?>" />
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> End Maint </label>

                              <div class="col-md-8">
                                  <input type="number" class="form-control" id="txEndMaint" name="txEndMaint" value="<?php echo $Logbook->hobbsstopreading  ?>" />
                              </div>
                          </div>
                      </div>
                </div>
                
                <div class="row">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> In Time </label>
                              <div class="col-md-8">
                                  <input type="text" class="form-control edit-daterange" id="dtInTime" name="dtInTime" value="<?php echo $Logbook->leg_in_time  ?>" />
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Leg Type </label>
                              <div class="col-md-8">
                                  <?php echo $LegTypes ?>
                              </div>
                          </div>
                      </div>
                </div>
                
                
                <div class="row" style="display: none">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> Performed Takeoff/Landing </label>
                              <div class="col-md-8">
                                  <select class="form-control" id="drpPerformed" name="drpPerformed">
                                      <?php echo $Numbering ?>
                                  </select>
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Night Takeoff/Landing </label>
                              <div class="col-md-8">
                                 <select class="form-control" id="drpNight" name="drpNight">
                                      <?php echo $Numbering ?>
                                  </select>
                              </div>
                          </div>
                      </div>
                </div>
                
                      
                <div class="row"  style="display: none">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> Instrument Approaches </label>
                              <div class="col-md-8">
                                  <select class="form-control" id="drpInstrument" name="drpInstrument">
                                      <?php echo $Numbering ?>
                                  </select>
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Holds </label>
                              <div class="col-md-8">
                                 <select class="form-control" id="drpHolds" name="drpHolds">
                                      <?php echo $Numbering ?>
                                  </select>
                              </div>
                          </div>
                      </div>
                </div>
                
                
                <div class="row"  style="display: none">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> Tracking </label>
                              <div class="col-md-8">
                                  <select class="form-control" id="drpTracking" name="drpTracking">
                                      <?php echo $Numbering ?>
                                  </select>
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Instrument Time </label>
                              <div class="col-md-8">
                                 <input type="number" class="form-control" id="txtITime" name="txtITime" value="<?php echo $Logbook->instrumenttimes  ?>" />
                              </div>
                          </div>
                      </div>
                </div>
                
                <div class="row">
                      <div class="col-md-6">
							<div class="form-group row">
									<label for="" class="col-md-4"> Total Cycles </label>
									<div class="col-md-8">
									 <input type="number" class="form-control" id="txTotalCycles" name="txTotalCycles" value="<?php echo $Logbook->totalcycles  ?>" />
								  </div>
							</div>
							

                      </div>
                      <div class="col-md-6">
                           <div class="form-group row">
                              <label class="col-md-4"> Notes </label>
                              <div class="col-md-8">
                                  <textarea class="form-control" id="txNotes" name="txNotes" rows="3"><?php echo $Logbook->notes  ?></textarea>
                              </div>
                          </div>
                      </div>
                </div>
                 <div style="padding-top: 20px">
                    <input type="button" value="<?php echo $btText ?>" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveLeg()">
                </div>
                    
        </form>
    
        </div>
    </div>
</div>

<?php  // var_dump($Logbook); ?>
<script>
  
    $(document).ready(function () {
        $('#drpAircraft').val(<?php echo $Logbook->aircraftid ?>).trigger('change');
        $('#drpAircraft').attr('disabled',true);
        $('#drpPerformed').val(<?php echo $Logbook->takeofflanding ?>).trigger('change');
        $('#drpNight').val(<?php echo $Logbook->night ?>).trigger('change');
        $('#drpInstrument').val(<?php echo $Logbook->instrumentapproaches ?>).trigger('change');
        $('#drpHolds').val(<?php echo $Logbook->holds ?>).trigger('change');
        $('#drpTracking').val(<?php echo $Logbook->tracking ?>).trigger('change');
        
        
        //Set the dates 
		$('#dtOutTime').data('daterangepicker').setStartDate(moment('<?php echo $Logbook->leg_out_time ?>').format('MM/DD/YYYY HH:mm'));
        $('#dtOffTime').data('daterangepicker').setStartDate(moment('<?php echo $Logbook->leg_off_time ?>').format('MM/DD/YYYY HH:mm'));
		$('#dtOnTime').data('daterangepicker').setStartDate(moment('<?php echo $Logbook->leg_on_time ?>').format('MM/DD/YYYY HH:mm'));
		$('#dtInTime').data('daterangepicker').setStartDate(moment('<?php echo $Logbook->leg_in_time ?>').format('MM/DD/YYYY HH:mm'));
    });
    function AircraftChanged()
    {
        id = $('#drpAircraft :selected').val();
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Recording/GetAircraft/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                try 
                {
                    var aircraft = JSON.parse(response);
                    //Hide both 
                    $('#dvOnOff').hide();
                    $('#dvHobbs').hide();
                    if(aircraft.trackmaintenancetime === 'HOBBS meter')
                    {
                        $('#dvHobbs').show();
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
    
    function SaveLeg()
    {
        //Validate
        
        
        if($('#drpAircraft :selected').val() === '-1' || $('#drpAircraft').val() ===null)
        {
            swal('Please select an aircraft');
            return; 
        }
        
        if($('#txDepart').val() === '' || $('#txDepart').val() === '')
        {
            swal('Please enter departure airport');
            return; 
        }
        
        if($('#txArrival').val() === '' || $('#txArrival').val() === '')
        {
            swal('Please enter arrival airport');
            return; 
        }
        //dtOutTime
        if(moment($('#dtOutTime').val()) > moment())
        {
            swal('Out time should not be a future date');
            return; 
        }
        
        if(moment($('#dtOffTime').val()) > moment())
        {
            swal('Off time should not be a future date');
            return; 
        }
        
        
        if(moment($('#dtOnTime').val()) > moment())
        {
            swal('On time should not be a future date');
            return; 
        }
        
        
        if(moment($('#dtInTime').val()) > moment())
        {
            swal('In time should not be a future date');
            return; 
        }
		/* 	var outTimeStr = $('#dtOutTime').val();
			var inTimeStr = $('#dtInTime').val();

			// Parse with explicit format (YYYY-MM-DD HH:mm:ss)
			var outTime = moment(outTimeStr, 'YYYY-MM-DD HH:mm:ss');
			var inTime = moment(inTimeStr, 'YYYY-MM-DD HH:mm:ss');

			// Debug output (check console)
		//	console.log("Out Time:", outTime.format(), "In Time:", inTime.format());
console.log('OutTime is before InTime?', outTime.isBefore(inTime));
			// Compare properly
		if (!(outTime.isAfter(inTime))) {  // Changed to isAfter
    swal('Out time must be before In time');  // Original message
    return false;
}
 */
/* 

        if(moment($('#dtOutTime').val()) > moment($('#dtInTime').val())  )
        {
            swal('Out time must be before In time');
            return; 
        } */
        // Get the input values
var outTimeStr = $('#dtOutTime').val();
var inTimeStr = $('#dtInTime').val();

// Parse with explicit format
var outTime = moment(outTimeStr, 'YYYY-MM-DD HH:mm');
var inTime = moment(inTimeStr, 'YYYY-MM-DD HH:mm:ss');

// Validate the dates
if (!outTime.isValid() || !inTime.isValid()) {
    swal('Error', 'Invalid date/time format', 'error');
    return false;
}

// Compare the times
if (outTime.isAfter(inTime)) {
    swal('Error', 'Out time must be before In time', 'error');
    return false;
}
      /*   if(moment($('#dtOffTime').val()) > moment($('#dtOnTime').val())  )
        {
           // swal('Off time must be before on time');
            swal('Out time must be before In time');
            return; 
        }
         */
        if($('#drpLegType :selected').val() === '-1')
        {
            swal('Please select an leg type');
            return; 
        }
        
        var frmData = {};
        var l_info = $('#frmAddLeg').serializeArray({ checkboxesAsBools: true });
        $.each(l_info, function (key, input) {

             frmData[input.name] = input.value;

        });
        frmData['drpAircraft'] = $('#drpAircraft').val();
//        console.log(frmData);
//        alert($('#drpAircraft').val());
//        return; 
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/SaveEditLeg',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                try 
                {
                    var res = JSON.parse(response);
                    if(res.Check === true)
                    {
                        swal(res.Message);
						$('#mdEdit').modal('hide');
						ac_table.ajax.reload();
                    
					}
                    else
                    {
                        swal(res.Message);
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
    
</script>
