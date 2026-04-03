<?php 
    $thour = $Aircraft->initialtime/60;
    $ttext = '';
    if($Aircraft->trackmaintenancetime === 'HOBBS meter')
    {
        $ttext = 'HOBBS';
        $thour = number_format((double)$thour, 1);
    }
    elseif($Aircraft->trackmaintenancetime==='Off/On time')
    {
        $ttext = '';
        $thour = number_format((double)$thour, 1);
    }
    else 
    {
        $thour = 0.0;
    }
    
    $status = 'Good';
    if($Aircraft->status != null)
    {
        $status = $Aircraft->status;
    }
    
    $plantype = 'IFR';
    if($Aircraft->flightplantype != null)
    {
        $plantype = $Aircraft->flightplantype;
    }
    //TrackMaintenanceTime
    $maint = 'HOBBS meter';
    if($Aircraft->trackmaintenancetime != null)
    {
        $maint = $Aircraft->trackmaintenancetime;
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
                Edit Aircraft
            </h4>
            
            <form id="frmEditAircraft" action="" method="post" style="    font-size: 10px;">
                
                <input type="hidden" id="drpID" name="edtID" value="<?php echo $Aircraft->id ?>" />
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> Regestration Number</label>
                            <div class="col-md-8">
                                <input type="text" id="edtRegNumber" name="edtRegNumber" class="form-control" value="<?php echo $Aircraft->aircrafttailnumber ?>" readonly />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4">Type</label>
                            <div class="col-md-8">
                                <input type="text" id="edtAirType" name="edtAirType" class="form-control" value="<?php echo $Aircraft->aircraft_type ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> Category</label>
                            <div class="col-md-8">
                                <input type="text" id="edtCategory" name="edtCategory" class="form-control" value="<?php echo $Aircraft->category ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> Class</label>
                            <div class="col-md-8">
                                <input type="text" id="edtClass" name="edtClass" class="form-control" value="<?php echo $Aircraft->class ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                
                 <div class="row">
                   
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> Default Leg Type</label>
                            <div class="col-md-8">
                                <?php echo $LegTypes ?>
                            </div>
                        </div>
                    </div>
                     
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> Track Maintenance Time</label>
                            <div class="col-md-8">
                                <?php echo $MOptions ?>
                            </div>
                        </div>
                    </div>
                </div>
                
				
                
                 <div class="row" id="dvTotalTime" style="display: none">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> Total Time: </label>
                            <div class="col-md-8">
                                <input type="number" id="edtTotalTime" name="edtTotalTime" class="form-control" value="<?php echo $thour ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>
                
				  <div class="row">
					  <div class="col-md-6">
					   <input type="hidden" id="adjICycle" name="adjICycle" value="<?php echo $Aircraft->initialcycles ?>" />
              
			  <div class="form-group row">
                            <label class="col-md-4"> Current Hours</label>
                            <div class="col-md-8">
                                <input type="text" id="adjChours" name="adjChours" class="form-control" value="<?php echo $thour ?>"  readonly />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> Actual Time <?php echo $ttext == ''?'':('('.$ttext.')') ?></label>
                            <div class="col-md-8">
                                <input type="number" id="adjActualTime" name="adjActualTime" class="form-control"  />
                            </div>
                        </div>
                    </div>
                </div>
                
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> Current Cycle</label>
                            <div class="col-md-8">
                                <input type="text" id="adjCCycle" name="adjCCycle" class="form-control" readonly value="<?php  echo $Aircraft->initialcycles;//echo $Aircraft->totalCycles + $Aircraft->initialcycles ?>"  />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> Actual Cycle </label>
                            <div class="col-md-8">
                                <input type="number" id="adjActCycle" name="adjActCycle" class="form-control" />
                            </div>
                        </div>
                    </div>
                </div>
              
				
                <div style="display: none">  <!-- These fields are hidden -->
                     <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> Status</label>
                            <div class="col-md-8">
                                <select id="edtStatus" name="edtStatus" class="form-control">
                                    <option value="Good">Good</option>
                                    <option value="Grounded">Grounded</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> Heart Beat Unit No</label>
                            <div class="col-md-8">
                                <input type="text" id="edtHeartBeat" name="edtHeartBeat" class="form-control" value="<?php echo $Aircraft->heartbeatunitno ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="row">
                       <div class="col-md-6">
                           <div class="form-group row">
                               <label class="col-md-4"> Crew</label>
                               <div class="col-md-8">
                                   <select id="edtCrew" name="edtCrew" class="form-control">
                                       <option value="1">One Pilot</option>
                                       <option value="2">Two Pilots</option>
                                   </select>
                               </div>
                           </div>
                       </div>
                       <div class="col-md-6">
                           <div class="form-group row">
                               <label class="col-md-4"> Tracking</label>
                               <div class="col-md-8">
                                   <select id="edtPlanType" name="edtPlanType" class="form-control">
                                               <option value="NONE">None</option>
                                               <option value="IFR">IFR</option>
                                               <option value="HW">Honeywell</option>
                                               <option value="ST">Spider Tracks</option>
                                   </select>
                               </div>
                           </div>
                       </div>
                   </div>
                </div>
                
                
                <div style="padding-top: 20px">
                    <input type="button" value="Save" data-dismiss="modal" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="UpdateAircraft()">
                    </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    $('#edtMOption').change(function() {
            var selected = $("#edtMOption :selected").val();
            $('#dvTotalTime').show();
            if(selected === 'Do not track')
            {
                $('#dvTotalTime').hide();
            }
    });
    
    $('#edtStatus').val('<?php echo $status ?>').trigger('change');
    $('#edtCrew').val('<?php echo $Aircraft->noofpilots ?>').trigger('change');
    $('#edtPlanType').val('<?php echo $plantype ?>').trigger('change');
    $('#edtMOption').val('<?php echo $maint ?>').trigger('change');
    function UpdateAircraft()
    {
        if($('#edtAirType').val() === '')
        {
            swal('Please input aircraft type');
            return; 
        }
        if($('#edtCategory').val() === '')
        {
            swal('Please input category');
            return; 
        }
        if($('#edtClass').val() === '')
        {
            swal('Please input Class');
            return; 
        }
        
        if($('#edtLegType :selected').val() === '-1')
        {
            swal('Please select a default leg type');
            return; 
        }
        
        
        if($('#edtMOption :selected').val() !== 'Do not track' && ($('#edtTotalTime').val() === ''))
        {
            swal('Please check Aircraft Time ');
            return; 
        }
        
        var raw = $('#frmEditAircraft').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        frmData['EditAircraft'] =  'EditAircraft';
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Aircraft/SaveEditAircraft',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Record updated ssuccessfully');
                    ac_table.ajax.reload();
                    mp_table.ajax.reload();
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
</script>