
<style> 
    .full-width{
        width:100%;
    }
</style>
<div class="element-wrapper">
    <h6 class="element-header">
        Trip Check
    </h6>
    <div class="element-box">
        <form method="post" action="" id="frmTripCheck" name="frmTripCheck">
                <div class="row">
                    
                    <div class="col-md-6">

                        <div class="form-group">
                            
                            <label for=""> Pilot Name  </label>
                            <div id="dropPilot">
                                <?php echo $Captains ?> 
                            </div>
                            <div id="textPilot" style="display:none">
                                <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Aircraft  </label>
                            <?php echo $Aircrafts ?>
                        </div>

                    </div>
                    
                </div>
                <div class="row">
                    <div class="col-md-6">

                        <div class="form-group">
                            <label for=""> Departure Airport  </label>
                            <input type="text" class="form-control" id="txLeaveFrom" name="txLeaveFrom" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Arrival Airport  </label>
                            <input type="text" class="form-control" id="txDestination" name="txDestination"  />
                        </div>

                    </div>
                   
                </div>
                <div class="row">
                     <div class="col-md-6">

                        <div class="form-group">
                            <label for=""> Estimated Time Dept.  </label>
                            <input type="text" class="form-control single-daterange3" id="dtLeaving" name="dtLeaving" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Estimated Time Arrival  </label>
                            <input type="text" class="form-control single-daterange3" id="dtArrival" name="dtArrival" />
                        </div>

                    </div>
                </div>
                <div class="row">
                    
                    <div class="col-md-6">

                        <div class="form-group" id="dvCrewposition">
                            
                            <label for=""> Crew Position  </label>
                            <?php echo $CrewPositions ?>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                    </div>
                    
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <button type="button" class="btn btn-outline-primary full-width" onclick="CheckTrip()">Trip Check & Save</button>
                    </div>
                    <div class="col-md-4">
                        <a class="btn btn-outline-danger full-width" href="<?php echo base_url(); ?>MyAccount/FlightScheduleLogBook" >Cancel</a>
                    </div>
                </div>
        </form>
    </div>
</div>


<script>
    //drpCrewPosition
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
    if(actype == 2)
    {
        $('#dvCrewposition').css('display', 'none');
        $('#dropPilot').hide();
        $('#textPilot').show();
    }
    function CheckTrip()
    {
        if(!validateInput())
        {
            return; 
        }
        //frmTripCheck  
        var raw = $('#frmTripCheck').serializeArray({ checkboxesAsBools: true });
        
         var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/DoCheckTrip',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                try 
                {
                    var res = JSON.parse(response);
                    swal(res.Message);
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
    
     
    function validateInput()
    {
        if($('#drpAircrafts').find(':selected').val() == -1)
        {
            swal('Please select an Aircraft');
            return false; 
        }
        
        if($('#txLeaveFrom').val() == '' ||  $('#txDestination').val() == '')
        {
            swal('Please check departure and destination field');
            return false; 
        }
        
        if($('#drpCaptains').find(':selected').val() == -1)
        {
            swal('Please select a pilot');
            return false; 
        }
        
        if( moment($('#dtLeaving').val())==='' ||  moment($('#dtArrival').val()) === '')
        {
            swal('Please cehck the departure and arrival dates');
            return false;
        }
        if(moment($('#dtLeaving').val()) > moment($('#dtArrival').val()))
        {
            swal('Dept time must be before Arrival time.');
            return false; 
        }
        
        if(moment($('#dtLeaving').val()) == moment($('#dtArrival').val()))
        {
            swal('Dept time must be before Arrival time.');
            return false; 
        }
        return true; 
        
        //frmTripCheck
        
    }
    

</script>