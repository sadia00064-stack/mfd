<style> 
    .full-width{
        width:100%;
    }
</style>
<div class="element-wrapper">
    <h6 class="element-header">
        Enter Flight 
    </h6>
    <div class="element-box">
        <form method="post" action="" id="frmAddLeg" name="frmAddLeg">
                <input type="hidden" id="txPilotCPS" name="txPilotCPS" />
                <input type="hidden" id="txMaintType" name="txMaintType" />
                 <p>
                    <div class="row" id="dvAddRemove">

                        <div class="col-md-6">
                        Pilots/Crew Positions</div>  
                        <div class="col-md-6" style="text-align: right">
                            <button type="button" class="btn btn-outline-primary" onclick="addPilot()">Add Pilot</button>
                            <button type="button" class="btn btn-outline-danger" onclick="deletePilot()">Delete Pilot</button>
                        </div>  
                    </div> 
                </p>
                <table id="tbPilots" style="width: 100%">

                    <tr class="row">
                        <td class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4"> Pilot Name </label>
                                <div class="col-md-8">
                                    <?php echo $Pilots ?>
                                </div>
                            </div>

                        </td>
                        <td class="col-md-6">

                            <div class="form-group row">
                                <label for="" class="col-md-4"> Crew Position </label>
                                
                                <div class="col-md-8">
                                    <select class="form-control drCrewPosition" >
                                        <option value="-1">Select</option>
                                        <option value="1">PIC</option>
                                    </select>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>  
                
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
                                  <input type="text" class="form-control" id="txDepart" name="txDepart" />
                              </div>
                          </div>
                      </div>
                </div>
                
                <div class="row">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> Arrival Airport </label>
                              <div class="col-md-8">
                                  <input type="text" class="form-control" id="txArrival" name="txArrival" />
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Out Time </label>

                              <div class="col-md-8">
                                  <input type="text" class="form-control single-daterange3" id="dtOutTime" name="dtOutTime" />
                              </div>
                          </div>
                      </div>
                </div>
                <div class="row" id="dvOnOff">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> Off Time </label>
                              <div class="col-md-8">
                                  <input type="text" class="form-control single-daterange3" id="dtOffTime" name="dtOffTime" />
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> On Time </label>

                              <div class="col-md-8">
                                  <input type="text" class="form-control single-daterange3" id="dtOnTime" name="dtOnTime" />
                              </div>
                          </div>
                      </div>
                </div>
                
                
                <div class="row" id="dvHobbs">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> Start Maint </label>
                              <div class="col-md-8">
                                  <input type="number" class="form-control" id="txStartMaint" name="txStartMaint" />
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> End Maint </label>

                              <div class="col-md-8">
                                  <input type="number" class="form-control" id="txEndMaint" name="txEndMaint" />
                              </div>
                          </div>
                      </div>
                </div>
                
                <div class="row">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> In Time </label>
                              <div class="col-md-8">
                                  <input type="text" class="form-control single-daterange3" id="dtInTime" name="dtInTime" />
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
                
                
                <div class="row">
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
                
                      
                <div class="row">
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
                
                
                <div class="row">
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
                                 <input type="number" class="form-control" id="txtITime" name="txtITime" />
                              </div>
                          </div>
                      </div>
                </div>
                
                <div class="row">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> Notes </label>
                              <div class="col-md-8">
                                  <textarea class="form-control" id="txNotes" name="txNotes" rows="3"></textarea>
                              </div>
                          </div>

                      </div>
                      <div class="col-md-6">
                      </div>
                </div>
                 <div style="padding-top: 20px">
                    <input type="button" value="Save Flight Leg Times" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveLeg()">
                </div>
                    
        </form>
    </div>
</div>

<script>
//dvAddRemove
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         if(actype == '2')
         {
            $('#dvAddRemove').hide(); 
         }
     });
   function addPilot()
    {
        if($('#tbPilots tr').length >= 4)
        {
            swal('allows only a maximum of 4 pilots');
            return; 
        }
        var trhtml = $("#tbPilots tbody tr:first").html();
            $("#tbPilots tbody").append("<tr class='row'>" + trhtml + "</tr>");
            
    }
    
    
    function deletePilot()
    {
        var table = document.getElementById('tbPilots');
        var rowCount = table.rows.length;
        if(rowCount > 1)
        {
            table.deleteRow(rowCount -1);
        }
    }
    //AircraftChanged
    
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
        
        //Pilots 
        var pilots = [];

        $("#tbPilots tbody tr").each(function (i, row) {
            var p = $(".drpPilot", row);
            var c = $(".drCrewPosition", row);
            
            if(c.val() !== "-1"  && p.val() !== "-1")
            {
                pilots.push({pilot:p.val(), cpos: c.val()});
            }
        });
        $('#txPilotCPS').val(JSON.stringify(pilots));
        if($.isEmptyObject(pilots))
        {
            swal('Please input at least one pilot and its crew position');
            return; 
        }
        
        if($('#drpAircraft :selected').val() === '-1')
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
        
        if(moment($('#dtOutTime').val()) > moment($('#dtInTime').val())  )
        {
            swal('Out time must be before in time');
            return; 
        }
        
        if(moment($('#dtOffTime').val()) > moment($('#dtOnTime').val())  )
        {
            swal('Off time must be before on time');
            return; 
        }
        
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
            
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Recording/SaveLeg',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                try 
                {
                    var res = JSON.parse(response);
                    if(res.Check === true)
                    {
                        swal(res.Message);
                        clearField();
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
    
    function clearField()
    {
        $('#tbPilots tbody tr:not(:first)').remove();
        $('#drpAircraft').val('-1').trigger('change');
        $('#txDepart').val('');
        $('#txArrival').val('');
        $('#txStartMaint').val('');
        $('#txEndMaint').val('');
        
        
        $('#drpLegType').val('-1').trigger('change');
        $('#drpPerformed').val('0').trigger('change');
        
        $('#drpNight').val('0').trigger('change');
        $('#drpInstrument').val('0').trigger('change');
        $('#drpHolds').val('0').trigger('change');
        $('#drpTracking').val('0').trigger('change');
        $('#txtITime').val('').trigger('change');
        $('#txNotes').val('');
        //txNotes
    }
</script>