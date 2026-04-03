<?php

    $from=$dest=$cphone=$note='';
    $id=$shid=$legid='';
    $isReturn = 0;
	$pnote='';
	//var_dump($Flight);
    if(isset($Flight))
    {
        $from = $Flight->depart;
        $dest = $Flight->destination;
        $cphone = $Flight->captainphone;
        $note = $Flight->notes;
        $pnote = $Flight->pnotes;
        $id = $Flight->id;
        $isReturn = 1;
    }
	if(isset($_GET['TripID']) && !(isset($_GET['SFID']))){
		$dest = $Flight->depart;
        $from = $Flight->destination;
		
	}
	if(isset($lastTrip[0]->notes))
	{
	
		//$note = $lastTrip[0]->notes;
		//$note = $lastTrip[0]->notes;
		
		}
    $leaving = '';
    $arrival = '';
    $pemail = '';
    $npass = '';
    $pass = '';
	 $cargo = '';
	$tLeaving=''; //time leaving
	$tArrival=''; //time arrival
    $isScheduled = 0;
   
   $lPassengerName='';
		$lPassengerWeight='';
		$lPassengerNumber='';
		$lBagWeight='';
		$lNumber='';
	//	var_dump($sfid);
   if(isset($sfid))
    {
        $shid = $sfid;
        $legid = $LegID;
        $isScheduled = 1;
        $leaving1 = $Flight->leavingat;
		$leaving = date("m/d/Y",strtotime($leaving1));
		 $tLeaving = date("H:i",strtotime($leaving1));
        $arrival = $Flight->eta;
		$tArrival = date("H:i",strtotime($arrival));
        $pemail = $Flight->emailto;
        $pass = '';
        $cargo = '';
        $npass = $Flight->noofpassengers;
		
		if(sizeof($Cargos)>0)
        {
            $cargo = json_encode($Cargos,JSON_HEX_APOS); 
          //  $pass = json_encode($Passengers);
		
        }
		//var_dump($Passengers);
		foreach($Passengers as $p)
		{
		if($p['IsLead']=='1')	
		{
	
		$lPassengerName = $p['PassengerName']; 
		$lPassengerWeight=$p['PassengerWeight'];
		$lBagWeight=$p['BagWeight'];
		$lNumber=$p['Number'];	
		}
		
		}
        if(sizeof($Passengers)>0)
        {
            $pass = json_encode($Passengers,JSON_HEX_APOS); 
          //  $pass = json_encode($Passengers);
		
        }
		
    }
    else
    {
        $sfid = -1;
    }

?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker.css">
<script>
$(function () {
  $("#dtLeaving").datepicker({ 
        autoclose: true, 
        todayHighlight: true
  }).datepicker('update', new Date());
});


</script>


<style>
    .full-width{
        width:100%;
    }
	.flow{
	padding-top:20px;
    width: 100%;
    width: 70%;
    margin: 0px 60px;
	}
    .dvSection{
            border: 1px solid #047bf8;
    padding: 10px;
    }
    .rsuccess{
        background: #8BC34A
    }
    .rdanger{
        background: #E91E63
    }
    .rcheck{
        color: white;
        padding: 7px;
        border-radius: 5px;
    }
</style>

<div class="element-wrapper">
	 <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
		 <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?>

		<div class="help-div">
			<!--<A href="#" onclick="$('.thumbnail').slideToggle(700);"  class="help">?</a>--></div>
			<A href="#" id="openModal"   class="help">?</a></div>
		</div>
		
<?php //$this->load->view('breadcrumb'); ?> <!-- Include header -->

		<div>
		
		</div>
<!---	<div style="padding-top: 10px; padding-bottom: 20px">
		<input type="button" value="Add Trip" class="bluebtn  btn-outline-info" style="display: block; margin: 0 auto; <?php //echo ($isReturn==1?'display: none':'') ?>" onclick="$('#dvTr').slideToggle(700);">
	</div>---->
	<div id="dvTr" style="<?php echo ($isReturn==0?'display: display':'') ?>">
		
		<div class="element-box">
        <form method="post" action="" id="frmAddTrip" name="frmAddTrip">
                <input type="hidden" id="txAddPassengerJson" name="txAddPassengerJson" />
                <input type="hidden" id="txAddCargoJson" name="txAddCargoJson" />
                <input type="hidden" id="txAddLegsJson" name="txAddLegsJson" />
                <input type="hidden" id="txCaptainMail" name="txCaptainMail" />
                <input type="hidden" id="isReturn" name="isReturn" />
                <input type="hidden" id="isScheduled" name="isScheduled" />
                <input type="hidden" id="isReturnFlight" name="isReturnFlight" value="<?php echo ($isReturn==1?'Yes':'No')  ?>" />
                <input type="hidden" id="txID" name="txID" value="<?php echo $legid ?>" />
                <input type="hidden" id="txScheduleID" name="txScheduleID" value="<?php echo $shid ?>" />
				
				
				
				<div class="dvSection">
                <div class="row">
				
				<div class="col-md-12">
                            <h5 class="head">Customer (Company or Lead Passenger name)<br></h5>
                        </div>
                 
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">  </label>
                            <!---<input type="text" class="form-control" tabindex=8 id="txLeadPName" name="txLeadPName" />--->
							<select class="form-control" name="txCustName" id="txCustName" tabindex=1><?
								if($lPassengerName!=''){ echo '<option value='.$lPassengerName.'>'.$lPassengerName.'</option>';}
								?></select>
                        </div>

                    </div>
                    </div>
				
    <div class="row">
				<p></p>
					<p></p>
				<div class="col-md-12">
                            <h5 class="head">Passenger(s) and Cargo<br></h5>
                        </div>
                 
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Lead Passenger Name </label>
                            <!---<input type="text" class="form-control" tabindex=8 id="txLeadPName" name="txLeadPName" />--->
							<select class="form-control" name="txLeadPName" id="txLeadPName" tabindex=2><?
								if($lPassengerName!=''){ echo '<option value='.$lPassengerName.'>'.$lPassengerName.'</option>';}
								?></select>
                        </div>

                    </div>
                    <div class="col-md-6" >

                        <div class="form-group">
                            <label for=""> Phone Number </label>
                            <input type="text" tabindex=9 class="form-control" id="txLeadPNumber" name="txLeadPhone" tabindex=3 value="<?=$lNumber;?>" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Email </label>
                            <input type="text" class="form-control" tabindex=10 id="txLeadPEmail" name="txLeadPEmail" tabindex=4 value="<?=$pemail;?>" onchange="$('#lblLeadEmail').text($(this).val())" />
                        </div>

                    </div>
                <div class="col-md-6">
    <div class="row">
        <div class="form-group col-md-6">
            <label for="">Weight</label>
            <input type="number" class="form-control" id="txLeadPWeight" name="txLeadPWeight" value="<?=$lPassengerWeight;?>" tabindex="11" />
        </div>
        <div class="form-group col-md-6">
            <label for="">Bag Weight</label>
            <input type="number" class="form-control" id="txLeadBagWeight" name="txLeadBagWeight" value="<?=$lBagWeight;?>" tabindex="11" />
        </div>
    </div>
</div>

                </div>
				 <div class="row">
                    <div class="col-md-6" style="display:none;">

                        <div class="form-group">
                            <label for=""> Number of Passengers </label>
                            <input type="number" tabindex=12 class="form-control" id="txPassengers" tabindex=6 name="txPassengers" value="<?=$npass?>" />
                        </div>
                    </div>
                    <div class="col-md-6">
                            <label for=""></label>
                        <div class="form-group">
                            <input type="checkbox" tabindex=13 id="chbTentative" name="chbTentative" tabindex=7 /> <label for=""> Tentative Booking? </label>
                        </div>

                    </div>
                </div>
				
					
					 <div class="row">
	<p></p>	<p></p><div class="col-md-12">
                            <h5 class="head">Additional Passenger<br></h5>
                        </div>
                      <div class="col-md-12">
                <table id="tbAddPassenger" style="width: 100%; ">

<tbody>

                    <tr id="R1" class="row">
                        <td class="col-md-3">
                            <div class="form-group">
                                <label for=""> Name </label>
                               <input name="txtAddPassengerName[]"   type="text" tabindex=14 class="form-control  txtAddPassengerName1" autocomplete  />
						 <!--- <select name="txtAddPassengerName[]" class="txtAddPassengerName">
							  </select>---->
                            </div>

                        </td>
						<td class="col-md-3">
                            <div class="form-group">
                                <label for=""> Email </label>
                               <input name="txtAddPassengerEmail[]"   type="text" tabindex=14 class="form-control  txtAddPassengerEmail" autocomplete  />
						 <!--- <select name="txtAddPassengerName[]" class="txtAddPassengerName">
							  </select>---->
                            </div>

                        </td>
                        <td class="col-md-2">

                            <div class="form-group">
                                <label for=""> Weight </label>
                                <input type="text" tabindex=15 class="form-control txtAddPassengerWeight"  />
                            </div>
                        </td> 
                        <td class="col-md-2">

                            <div class="form-group">
                                <label for=""> Bag Weight </label>
                                <input type="text" tabindex=16 class="form-control txtAddBagWeight" />
                            </div> 
                        </td>
						<td>  <div class="form-group">
                                <label for=""> </label><br>
						<button type="button" tabindex=17 class="btn btn-outline-primary btnPassenger" >+</button>
						</div></td>
						
                    </tr>
					</tbody>
                </table>

                    </div>
                    </div>
					 <div class="row">
	<p></p>	<p></p><div class="col-md-12">
                            <h5 class="head">Cargo<br></h5>
                        </div>
                      <div class="col-md-12">
                <table id="tbAddCargo" style="width: 100%; ">

<tbody>

                    <tr id="C1" class="row">
                        <td class="col-md-3">
                            <div class="form-group">
                                <label for=""> Description </label>
                               <input name="txtAddCargoName[]"   type="text" tabindex=14 class="form-control  txtAddCargoName" autocomplete  />
						 <!--- <select name="txtAddPassengerName[]" class="txtAddPassengerName">
							  </select>---->
                            </div>

                        </td>
                        <td class="col-md-2">

                            <div class="form-group">
                                <label for=""> Weight </label>
                                <input type="text" tabindex=15 class="form-control txtAddCargoWeight"  />
                            </div>
                        </td>
						<td>  <div class="form-group">
                                <label for=""> </label><br>
						<button type="button" tabindex=17 class="btn btn-outline-primary btnCargo" >+</button>
						</div></td>
						
                    </tr>
					</tbody>
                </table>

                    </div>
                    </div>
					
<div class="dvSection">               
  
			   <div class="row">
			   <div class="col-md-12">
                            <h5 class="head">Aircraft<br></h5>
                        </div>
						
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Aircraft <span class="text-danger" style="display:none;">*</span> </label>
                            <?php echo $Aircrafts ?>
                        </div>

                    </div>
                            </div>
				</div>
				<div class="dvSection">
				
				
                <div class="row">
				<div class="col-md-12">
                            <h5 class="head">Trip <br></h5>
                        </div>
				    
				                    <div class="col-md-4">

                        <div class="form-group"> 
                            <label for=""> DEP Date<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" data-date-format="mm-dd-yyyy"  tabindex=19  class="form-control " id="dtLeaving" name="dtLeaving" value="<?=$leaving;?>" >

                        </div>
                    </div>
					
					<div class="col-md-12">

<table id="tbAddLeg" style="width: 100%; ">

<tbody>

                    <tr id="Rleg" class="row">
                        <td class="col-md-2">
                            <div class="form-group">
                                <label for=""> Leg <span class="leg-number">1</span></label>
                               <select class="form-control ltype" id="drpLegType1" name="drpLegType1">
                                      <?php echo $LegTypes ?>
                                  </select>
					
                            </div>

                        </td>
						   <td class="col-md-2">
                            <div class="form-group">
                                <label for=""> From </label>
                              <input type="text" class="form-control tfrom" id="txLeaveFrom" name="txFrom[]" value="<? //dep;?>" />
					
                            </div>

                        </td>
						
						
						   <td class="col-md-2">
                            <div class="form-group">
                                <label for=""> To </label>
                              <input type="text" class="form-control tto" id="txDestination" name="txTo[]" value="<? //$dep;?>" />
					
                            </div>

                        </td>
						
                        <td class="col-md-2">
                            <div class="form-group">
                                <label for=""> ETD </label>
                             
                                  <input type="text" class="form-control  single-daterange-new0000  timepicker time etd" id="timeLeaving" name="etd[]"  />
                               
                         
                            </div>
                        </td>
                        <td class="col-md-2">
                            <div class="form-group">
                                <label for=""> ETA </label>
                             
                                  <input type="text" class="form-control  single-daterange-new0000  timepicker time eta" id="timeArrival" name="eta[]"  />
                                  <input type="checkbox" id="chNDay1" name="chNDay1" style="margin-top: 10px"  /> <label style="font-size:12px">Landed Next Day</label>
                         
                            </div>
                        </td>
						<td>  <div class="form-group">
                                <label for=""> </label><br>
						<button type="button" tabindex="17" class="btn btn-outline-primary btnLeg">+</button>
						</div></td>
						
                    </tr>
					</tbody>
                </table>
				
				<script>
    $(document).ready(function () {
        let legCount = 1;

          $(document).on("click", ".btnLeg", function () {
            legCount++;
            let newRow = $("#Rleg").clone();
            newRow.attr("id", "C" + legCount);
            newRow.find(".leg-number").text(legCount);
            newRow.find("input, select").val("");
            newRow.find(".btnLeg").removeClass("btnLeg btn-outline-primary").addClass("remove-row btn-outline-danger").text("-");
			 applyTimeMask(newRow.find(".timepicker")); // Apply mask to new input
            $("#tbAddLeg tbody").append(newRow);
        });

        $(document).on("click", ".remove-row", function () {
            $(this).closest("tr").remove();
            legCount--;
        });
    });
</script>


<!--
                      <div class="col-md-2">
                          <div class="form-group">
                              <label class="col-md-12"> Leg 1 </label>
                              <div class="col-md-12">
                                 
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> From </label>

                              <div class="col-md-12">
                                  
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> To </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tTo" id="txTo1" name="txTo1" value="<?=$arriv;?>" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> ETD </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control time single-daterange-new0000  timepicker" id="tmOut1" name="tmOut1"  />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> ETA </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control  single-daterange-new0000  timepicker time" id="tmIn1" name="tmIn1"  />
                                  <input type="checkbox" id="chNDay1" name="chNDay1" style="margin-top: 10px" onchange="fnTimeDiff(1)" /> <label style="font-size:12px">Landed Next Day</label>
                              </div>
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
						   <label for="" class="col-md-12">  </label>
                                <button type="button" class="btn btn-outline-primary" onclick="addLeg()">+</button>
                          </div>
                      </div>---> 
                      </div>
                </div>
				</div>
			<!--	<div class="dvSection" style="display:none;">               

                <div class="row">
				<div class="col-md-12">
                            <h5 class="head">Trip <br></h5>
                        </div>
				     <div class="col-md-6">

                        <div class="form-group">
                            <label for=""> Leaving From <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex=17 class="form-control" id="txLeaveFrom" name="txLeaveFrom" value="<?php //echo $from ?>"  />
                        </div>
                    </div>
   
   
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Destination <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text"   tabindex=18 class="form-control" id="txDestination" name="txDestination" value="<?php //echo $dest ?>" />
                        </div>

                    </div>
                    <div class="col-md-4">

                        <div class="form-group"> 
                            <label for=""> DEP Date<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text"  tabindex=19  class="form-control single-daterange-new" id="dtLeaving" name="dtLeaving" value="<? //$leaving;?>" >

                        </div>
                    </div>
					<div class="col-md-2">

                        <div class="form-group">
                            <label for="">DEP Time <span class="text-danger"></span> </label>
                            <input type="text"  tabindex=20  class="form-control single-daterange-new0000  timepicker" id="timeLeaving" name="timeLeaving"  value="<? //echo $tLeaving; ?>">

                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for=""> Arrival Date <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control single-daterange-new" id="dtArrival" name="dtArrival" value="<? //$leaving;?>" />
                        </div>

                    </div>
					<div class="col-md-2">

                        <div class="form-group">
                            <label for="">  ETA <span class="text-danger"></span> </label>
                            <input type="text"   tabindex=21 class="form-control single-daterange-new0000  timepicker" id="timeArrival" name="timeArrival" value="<? echo $tArrival; ?>" />

                        </div>
                    </div>
					
                </div>
				</div>--->
				<div class="dvSection">
				<div class="row">
				
				<div class="col-md-12">
                            <h5 class="head">Pilot<br></h5>
					    <span class="btn btn-link" onClick="ScheduleAnalyzer()">Schedule Analyzer</span>
						</div>
                    <div class="col-md-6">

                        <div class="form-group">

                            <label for=""> Captain <span class="text-danger" style="display:none;">*</span> </label>
                            <?php echo $Captains ?>
                        </div>
                    </div>
					
					  <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Additional Crew </label>
                            <?php echo $AddCrews ?>
                        </div>

                    </div>
                 
				 
				</div>
				</div>
                <div class="row">
                     <div class="col-md-6" style="display:none;">

                        <div class="form-group">
                            <label for=""> Captain Phone </label>
                            <input type="text" tabindex=22 class="form-control" id="txCPhone" name="txCPhone" value="<?php echo $cphone ?>" />
                        </div>
                    </div>
                </div>
				
              
				<div class="dvSection">
                   
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Special Requests (for internal use only) </label>
                            <textarea tabindex=23 id="txSpecialRequest" name="txSpecialRequest" class="form-control" row="4"><?php echo $note ?></textarea>
                        </div>

                    </div>
					 <div class="col-md-6">
                        <div class="form-group">
                            <label for="">  Passenger pickup location and notes </label>
                            <textarea tabindex=23 id="txPassengerNotes" name="txPassengerNotes" class="form-control" row="4"><?php echo $pnote ?></textarea>
                        </div>

                    </div>
                    <div class="col-md-6">

                        <div class="form-group" style="padding-top: 30px">
                            <input type="checkbox" tabindex=24 id="chToLead" name="chToLead" checked /> Send this information to Lead Passenger at : <label id="lblLeadEmail"></label>
                            <br />
                            <input type="checkbox" tabindex=25 id="chToCaptain" name="chToCaptain" checked /> Send this information to Captain at :  <label id="lblCaptainEmail"></label>
                        </div>
                    </div>
                </div>
</div>       <div class="row"><p><br></p></div>

                <div class="row"><p><br></p>
                    <div class="col-md-4">
                        <button type="button" tabindex=26 class="btn btn-outline-primary full-width" onclick="VerifyTrip()">Trip Check & Save</button>
                    </div>
                    <div class="col-md-4" id="dvScheduleBtn">
                        <button type="button" tabindex=27 class="btn btn-outline-success full-width"  onclick="VerifyTrip(1)">Save & Schedule Return</button>
                    </div>
                    <div class="col-md-4">
                        <a class="btn btn-outline-danger full-width" tabindex=23 href="<?php echo base_url(); ?>MyAccount/FlightScheduleLogBook" >Cancel</a>
                    </div>
                </div>
        </form>
    </div>

	</div>


	 <div class="row">
  <div class="col-md-12">
    <div class="thumbnail" style="display:none;">

        <img src="<?php echo base_url() ?>assets/img/pilot.png" alt="Pilot flow"   />

    </div>
  </div>


	</div>

<!-- Verify Modal -->
<div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdVerify" role="dialog">

    <div class="modal-dialog modal-centered" role="document" >
        <div class="modal-content text-center">
            <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label"></span><span class="os-icon os-icon-close"></span></button>
            <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
                <!-- <h4 class="onboarding-title">
                    Flight Verification
                </h4> -->


               <!--- <div class="row" style="font-size: 20px; margin-bottom: 12px">
                   <!--- <div class="col-md-1"></div>--->
                   <!-- <div class="col-md-6"  style="text-align: left;">Pilot Currency</div>
                    <div class="col-md-6" id="faCurrency"> </div>
                </div>--->
             <!---   <div class="row" style="font-size: 20px; margin-bottom: 12px">
                 
                    <div class="col-md-6 " id="faQualstxt" style="text-align: left;">Pilot Quals</div>
                    <div class="col-md-6" id="faQuals"> </div>
                </div>
                <div class="row" style="font-size: 20px; margin-bottom: 12px">
                    
                    <div class="col-md-6"  id="falimitstxt" style="text-align: left;">Exceeded one/more Flight Time limits</div>
                    <div class="col-md-6"  id="faLimits"> </div>
                </div>
                <div class="row" style="font-size: 20px; margin-bottom: 12px">
                    
                    <div class="col-md-6"  style="text-align: left;">Aircraft Maintenance</div>
                    <div class="col-md-6"> <i class="fa fa-check rcheck rsuccess"></i> </div>
                </div>
                <div class="row" style="font-size: 20px; margin-bottom: 12px">
                    
                    <div class="col-md-6" id="faAvailabletxt" style="text-align: left;">Pilot Available </div>
                    <div class="col-md-6"  id="faAvailable"> </div>
                </div>
                <div class="row" style="font-size: 20px; margin-bottom: 12px">
                 
                    <div class="col-md-6" id="faAircrafttxt" style="text-align: left;">Aircraft Available</div>
                    <div class="col-md-6"  id="faAircraft">  </div>
                </div>
				
				--->
				   <div class="row" style="font-size: 20px; margin-bottom: 12px">
				   
                    <div class="col-md-12 msg" id="tripmsg" >
                 </div>
                 </div>
                <div class="row" style="font-size: 20px; margin-top: 40px">
                    <div class="col-md-1"></div>
                    <div class="col-md-5">
                        <button type="button" data-dismiss="modal" class="btn btn-outline-success full-width btnsavetrip" onclick="SaveTrip()">Save</button>
                    </div>
                    <div class="col-md-5">
                        <button type="button" data-dismiss="modal" class="btn btn-outline-danger full-width">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- End Verify Modal -->
<script src="https://www.myflightdata.com/assets/js/bootstrap-datetimepicker.js"></script>
<link rel="stylesheet" href="https://www.myflightdata.com/assets/css/home/bootstrap-datetimepicker.min.css">

<script type="text/javascript">

var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
    var isRet = <?php echo $isReturn ?>;
    var shced = <?php echo $isScheduled ?>;

	var count=0;
	/* 	$( ".add-option" ).on( "click", function() {
	alert( "Handler for .click() called." );
	}); */
    function handleModalClose() {
        console.log('Modal closed! You can perform additional actions here.');
    //  append option
//$("#txLeadPName").append('<option value="5">Twitter</option>');
//$("#txLeadPName").val('5');
//$("#txLeadPName").trigger('change');
	}

    
    $(document).ready(function () {
		   $(document).on("focus", ".timepicker", function () {
        applyTimeMask(this);
    });

        $('#mdEdit').on('hidden.bs.modal', function () {
            handleModalClose();
        });
		// Handle clicks on date boxes
    $(document).on('click', '.fc-day-top, .fc-day-number', function () {
        // Get the clicked date
        var clickedDate = $(this).data('date'); // FullCalendar adds `data-date` attribute
        console.log('Clicked Date:', clickedDate);

        // Redirect or perform other actions
        if (clickedDate) {
            window.location.href = `https://example.com/add-schedule?date=${clickedDate}`;
        } else {
            console.log('No valid date found.');
        }
    });
	
		 <? if (isset($_GET['date'])){?>
	  $('#dtLeaving').val(moment('<?=$_GET["date"]?>').format('MM/DD/YYYY'));
	 // $('#dtArrival').val(moment('<?=$_GET["date"]?>').format('MM/DD/YYYY'));
	  //$('#dtArrival').val('<?=$_GET["date"]?>');
	  //$('#dtLeaving').data('daterangepicker').setStartDate('<?=$_GET["date"]?>'); 
      $('#dtLeaving').data('daterangepicker').setStartDate(moment('<?=$_GET["date"]?>').format('MM/DD/YYYY'));
    //  $('#dtArrival').data('daterangepicker').setStartDate(moment('<?=$_GET["date"]?>').format('MM/DD/YYYY'));
      //$('#dtArrival').data('daterangepicker').setStartDate('<?=$_GET["date"]?>');
			
	<? } ?>

			//var Captain=$('#drpCaptains').find(':selected').val();
			var Captain=$('#drpCaptains').find(':selected').data("email");
		
			$('#lblCaptainEmail').text(Captain);
			  $('#txCaptainMail').val(Captain);

		
		  $(document.body).on("change","#txLeadPEmail",function()
		  {

			var Pname=this.value;
			$("#lblLeadEmail").text(Pname);
			//console.log($('#txLeadPEmail').val());
			//$("#lblLeadEmail").text($('#txLeadPEmail').val());
		});

	$(document.body).on('click', '.add-option-clk', function(){
	 $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?=site_url();?>MyAccount/AddCustomer?close=1&b=2',
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                $('#txLeadPName').select2('close');
                $('#txCustName').select2('close');
			//	 $('#txLeadPName').next(".select2-container--open").hide(); 
				// $("#txLeadPName").select2("destroy").select2();
                $('#mdEdit').html(response);
                $('#mdEdit').modal('show');
                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
});
	$(document.body).on('click', '.add-option-clk-1', function(){
	 $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?=site_url();?>MyAccount/AddCustomer?close=1&b=1',
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                $('#txLeadPName').select2('close');
                $('#txCustName').select2('close');
			//	 $('#txLeadPName').next(".select2-container--open").hide(); 
				// $("#txLeadPName").select2("destroy").select2();
                $('#mdEdit').html(response);
                $('#mdEdit').modal('show');
                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
});
  //event handler for enter key
$(document).on('keyup keydown', '.custom-dropdown1 input.select2-search__field', function(e) {   
    
            if(e.keyCode === 13){
				console.log($('#txCustName').select2('val'));
				  var $select2 = $('#txCustName');
				   // Locate the container for the dropdown
        var $select2Container = $('.select2-container--open');
        
        // Find the "No results found" message within the dropdown
        var noResultsElement = $select2Container.find('.select2-results__message');
        
        // Check if the element exists and contains the "No results found" text
        if (noResultsElement.length > 0 && noResultsElement.text().trim().toLowerCase() === 'no results found') {
            console.log('No results found detected.');
            // Add your custom logic here for "No results found"
        } else {
            console.log('Results are available or message not detected.');
        }
		
        var noResults = $select2.next('.select2-container').find('.select2-results__message').text().toLowerCase().includes('No results found');
        console.log(noResults);
				    if (noResultsElement.length > 0 && noResultsElement.text().trim().toLowerCase() === 'no results found'  || $('#txCustName').select2('val') === null || $('#txLeadPName').select2('val') === '') {
						 var typedText = $(this).val();
                        $.ajax({
            type: 'POST',
            url: '<?=site_url();?>MyAccount/AddCustomer',
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                $('#txCustName').select2('close');
			//	 $('#txLeadPName').next(".select2-container--open").hide(); 
				// $("#txLeadPName").select2("destroy").select2();
                $('#mdEdit').html(response);
                $('#mdEdit').modal('show');
                 $('#display_name').val(typedText); // Populate modal input with user text
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
					}
            }
       });
//	$( ".add-option-clk" ).click(function() {

	<? if($lPassengerName!='') { ?> 
var optionValue = "<?=$lPassengerName?>"; // Example dynamic value
var escapedValue = optionValue.replace(/'/g, "\\'"); // Escape apostrophes
	<? } ?>
			var $select = $("#txLeadPName");
			var $selectCust = $("#txCustName");
			var $selecttxAddPassenger = $(".txtAddPassengerName");

			$select.select2({ 
			  dropdownCssClass: "custom-dropdown1", 
			  formatInputTooShort: "enter customer name",
			      placeholder: "Select",
			width: '100%',
			minimumInputLength: 1,
			tags: false,
			ajax: {
			url: "<?=site_url();?>/MyAccount/suggestions",
			dataType: 'json',
			type: "GET",
			quietMillis: 50,
			data: function (term) {
			return {
			term: term
			};
			},
			processResults: function (data) {
			//  return {
			//  results: data.results
			//};
			return {
			results: $.map(data.results, function (item) {

				return {
					text: item.text,
					email: item.email,
					phone: item.phone,
					id: item.text
				}
			})
			};

			},

			/* processResults: function (data) {
		   console.log(data);
                results: $.map(data.results, function (item) {
                    return {
                        text: item.name,
                        id: item.id
         //               contryflage:item.state.coutry.sortname
                    }
                })
          
                },
                cache: true,
           *///  },
			
		/*
			results: function (data) {
		console.log(data);
            return {
                results: $.map(data, function (item) {
				
                    return {
                        text: item.text,
                        slug: item.text,
                        id: item.custid
                    }
                })
            };
        }*/
    }
			}).on('select2:select', function (e) {
    var data = e.params.data;    
	$('#txLeadPNumber').val(data['phone']);
	$('#txLeadPEmail').val(data['email']);
	$('#lblLeadEmail').text(data['email']);
	
    $(this).children('[value="'+data['id']+'"]').attr(
       {
        'data-value':data['email'], //dynamic value from data array
        'key':data['id'], // fixed value
       }
    );
})
<? if($lPassengerName!='') { ?> 
console.log(optionValue);
console.log(escapedValue);

/* 	.append($("<option/>") //add option tag in select
       .val(escapedValue) //set value for option to post it
        .text(escapedValue)) //set a text for show in select
    .val(escapedValue) //select option of select2
    .trigger("change"); //apply to select2 */
<? } else { ?>
.val(0).trigger('change');;
<? } ?>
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
							$('.select2-dropdown').append('<div class="add-option"><span class="add-option-clk">+ Add Passenger</span></div>');
							}
				  }}
				  
					});
				
				
				///select customer name
				
			$selectCust.select2({ 
			  dropdownCssClass: "custom-dropdown1", 
			  formatInputTooShort: "enter customer name",
			      placeholder: "Select",
			width: '100%',
			minimumInputLength: 1,
			tags: false,
			ajax: {
			url: "<?=site_url();?>/MyAccount/suggestionsCompany",
			dataType: 'json',
			type: "GET",
			quietMillis: 50,
			data: function (term) {
			return {
			term: term
			};
			},
			processResults: function (data) {
			//  return {
			//  results: data.results
			//};
			return {
			results: $.map(data.results, function (item) {

				return {
					text: item.text,
					email: item.email,
					phone: item.phone,
					id: item.text
				}
			})
			};

			},

    }
			}).on('select2:select', function (e) {
    var data = e.params.data;    
	$(this).children('[value="'+data['id']+'"]').attr(
       {
        'data-value':data['email'], //dynamic value from data array
        'key':data['id'], // fixed value
       }
    );
})
<? if($lPassengerName!='') { ?> 
	.append($("<option/>") //add option tag in select
       .val(escapedValue) //set value for option to post it
        .text(escapedValue)) //set a text for show in select
    .val(escapedValue) //select option of select2
    .trigger("change"); //apply to select2 */
	/* .append($("<option/>") //add option tag in select
       .val('<?=$lPassengerName?>') //set value for option to post it
        .text("<?=$lPassengerName?>")) //set a text for show in select
    .val("<?=$lPassengerName?>") //select option of select2
    .trigger("change"); //apply to select2 */
<? } else { ?>
.val(0).trigger('change');;
<? } ?>
		$selectCust.on("select2:select", function(e) { 
        var a = $element.data('select2');
    });
			$selectCust.on('select2:open', function (e) {
						$element = $(this);
                  count++;
				  if(count<9){
						var a = $element.data('select2');
						if (!$('.select2-link').length) {
							$parent = a.$results.parents('.select2-dropdown');
							if($(".add-option" ).length == 0) {
							$('.select2-dropdown').append('<div class="add-option"><span class="add-option-clk-1">+ Add Customer</span></div>');
							}
				  }}
				  
					});
				
	<? if($lPassengerName!='') { ?> 
	$select.select2('data', {id: 100, a_key: 'Lorem Ipsum'});
	//$select.select2("val", <?=$lPassengerName;?>);
	<?}?>			
	///for add passenger box
			$selecttxAddPassenger.select2({ 
			width: '100%',
			minimumInputLength: 1,
			tags: false,
			ajax: {
			url: "<?=site_url();?>/MyAccount/suggestions",
			dataType: 'json',
			type: "GET",
			quietMillis: 50,
			data: function (term) {
			return {
			term: term
			};
			},
			processResults: function (data) {
			//  return {
			//  results: data.results
			//};
			return {
			results: $.map(data.results, function (item) {

				return {
					text: item.text,
					email: item.email,
					phone: item.phone,
					id: item.text
				}
			})
			};

			},

		}
	}).on('select2:select', function (e) {
    var data = e.params.data;    
	//$('#txLeadPNumber').val(data['phone']);
	//$('#txLeadPEmail').val(data['email']);
    $(this).children('[value="'+data['id']+'"]').attr(
       {
        'data-value':data['email'], //dynamic value from data array
        'key':data['id'], // fixed value
       }
    );
}).val(0).trigger('change');;

		$selecttxAddPassenger.on("select2:select", function(e) { 
        var a = $element.data('select2');
    });
			$selecttxAddPassenger.on('select2:open', function (e) {
						$element = $(this);
                  count++;
				  if(count<9){
						var a = $element.data('select2');
						if (!$('.select2-link').length) {
							$parent = a.$results.parents('.select2-dropdown');
							if($(".add-option" ).length == 0) {
							$('.select2-dropdown').append('<div class="add-option"><span class="add-option-clk">+ Add Passenger</span></div>');
							}
				  }}
				  
					});
							
					
	 $("#txCustName").focus();
	 $("#drpAircrafts").prop('tabindex', -1);
	 $("#drpAircrafts").prop('selectedIndex', 1);
	 $('#drpCaptains').attr('tabindex', '14');
	 $('#drpAddCrews').attr('tabindex', '6');
	// $('#dtArrival').attr('tabindex', '-1');
	 
	
        if(isRet == 1)
        {
            $('#dvScheduleBtn').hide();
        }
		
		
		 var sfid=<?=$sfid; ?>;
		 date1='';
		 <? if(isset($_GET['date'])) { ?>
		  date1='<?=$_GET['date'];?>';
		 <? } ?>
        //Check if schedule, if yes, do magic
        if(sfid!= -1)
        {
            var myDateVal = moment('<?php echo $leaving ?>').format('MM/DD/YYYY HH:mm');
            //$('#dtLeaving').datetimepicker('setDate', myDateVal );
            //$('#dtLeaving').data("DateTimePicker").date(myDateVal);
            //$('#dtLeaving').data('daterangepicker').setStartDate(moment('<?php echo $leaving ?>').format('MM/DD/YYYY')); 
           $("#dtLeaving").datepicker("setDate", new Date(moment('<?php echo $leaving ?>').format('MM/DD/YYYY')));
		   //$('#dtArrival').data('daterangepicker').setStartDate(moment('<?php echo $arrival ?>').format('MM/DD/YYYY'));
            //$('#dtArrival').data('DateTimePicker').date(moment('<?php echo $arrival ?>').format('MM/DD/YYYY HH:mm'));

            $('#drpCaptains').attr('readonly', true);
            $('#drpCaptains option:not(:selected)').attr('disabled', true);

            //Parse passengers
            parsePassengers('<?php echo $pass?>');
            parseCargos('<?php echo $cargo?>');
            $('#txPassengers').val('<?php echo $npass ?>');
        }

		
        $('#dtLeaving').on('hide.daterangepicker', function(ev, picker) {
            //do something, like clearing an input
			
         /*  $('#dtArrival').data('daterangepicker').setStartDate( picker.startDate );
		  //document.getElementById('').focus();
			window.setTimeout(function () { 
			document.getElementById('timeLeaving').focus(); 
		}, 0); 
		  $('#dtArrival').data('daterangepicker').minDate = picker.startDate;
		   $('#dtArrival').val(moment(picker.startDate).format('MM/DD/YYYY'));
		       */
            return false;
		  //  ev.preventDefault();
        });
	
	$('#dtArrival').on('hide.daterangepicker', function(ev, picker) {
            //do something, like clearing an input
			window.setTimeout(function () { 
			document.getElementById('timeLeaving').focus(); 
		}, 0); 
		   
            return false;
		  //  ev.preventDefault();
        });
	

        initAutoComplete();
    });

    //The function attempts to check the limit and qualifications of the selected pilot and also check  the aircraft and pilot's availability
    function VerifyTrip(ret){
	 if($('#drpAircrafts :selected').val() === '-1')
                {
                    swal('Please select an aircraft');
                    return; 
                }
            
			
        var frmData = GetFormData(ret);
		if(frmData==false)
			return false;
		 frmData['dtLeaving'] =  moment($("#dtLeaving").val()).format("YYYY-MM-DD");  //$("#dtLeaving").val();
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/VerifyTrip',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response == 'No Data Sent'){
                        swal(response);
                }
                else {
                    response = JSON.parse(response);
                    console.log(response);
				
				$("#tripmsg").html("");
						if(response.Currency == true){
					 $("#faCurrency").append('<i class="fa fa-check rcheck" id="faQuals"></i>');
						}
						else 
					 $("#faCurrency").append('<span style="color:red">Check Currency</span>');	
				 
				 
					if(response.Medical == true){
					 $("#faQuals").append('<i class="fa fa-check rcheck" id="faQuals"></i>');
						}
						else 
					 $("#faQuals").append('<span style="color:red">Check training/quals</span>');	
				 
				
				 if(response.Check == true){
					 $("#faLimits").append('<i class="fa fa-check rcheck rsuccess" id="faQuals"></i>');
						}
						else {
					 $("#faLimits").append('<span style="color:red">Check Limits</span>');	
					
						}
				 
				 if(response.PilotAvailable == true){
					 $(".btnsavetrip").show();
					 $("#faAvailable").append('<i class="fa fa-check rcheck rsuccess" ></i>');
					  $("#tripmsg").append('<span style="color:green">The Pilot is available during this time.</span><br>');	
						}
						else {
							$(".btnsavetrip").hide();
					 $("#faAvailable").append('<span style="color:red">Schedule Conflict</span>');	
					  $("#tripmsg").append('<span style="color:red">The Pilot is scheduled during this time.</span>');	
						}
				 if(response.AircraftAvailable == true){
					 $(".btnsavetrip").show();
					 $("#faAircraft").append('<i class="fa fa-check rcheck rsuccess" id=""></i>');
					   $("#tripmsg").append('<span style="color:green">The Aircraft is available during this time.</span>');	
						}
						else {
							$(".btnsavetrip").hide();
					 $("#faAircraft").append('<span style="color:red">Schedule Conflict</span>');	
				  $("#tripmsg").append('<span style="color:red">The Aircraft is scheduled during this time.</span>');	
						}
                    /* $('#faQuals').css("background-color", response.Medical == true? '#8BC34A': '#E91E63' );
					$('#faQualstxt').css("color", response.Medical == true? '#8BC34A': '#E91E63' );
					
                    $('#faLimits').css("background-color", response.Check == true? '#8BC34A': '#E91E63' );
                     
					$('#faLimitsstxt').css("color", response.Check == true? '#8BC34A': '#E91E63' ); */
                    if(response.hourlimit == false)
                        $('#faLimits').css("background-color", '#E91E63' );
/* 
                    $('#faAvailable').css("background-color", response.PilotAvailable == true? '#8BC34A': '#E91E63' );
                    $('#faAircraft').css("background-color", response.AircraftAvailable == true? '#8BC34A': '#E91E63' ); */

                    $('#mdVerify').modal('show');
                }
            },
            error: function (error) {

                $("#loaderwrapper").hide();
                swal(error);
            }
        });
    }

    function SaveTrip(){
        var ret = $('#isReturn').val() == 'Yes' ? 1 : 0;
		$("#loaderwrapper").show();
        var frmData = GetFormData(ret);
		frmData['dtLeaving'] =  moment($("#dtLeaving").val()).format("YYYY-MM-DD");  //$("#dtLeaving").val();
		
      //  $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/SaveTrip',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                try
                {
					var cleanResponse = response.replace(/<\/?pre>/g, "").trim();
                    var res = JSON.parse(cleanResponse);
                    if(res.Check === true)
                    {
                        if(res.FlightID == "")
                        {
                            swal(res.Message);
                            window.location.href = "<?php echo base_url(); ?>MyAccount/FlightScheduleLogBook";
                        }
                        else
                        {
                            swal('Flight Scheduled, Navigating to return trip');
                            window.location.href = "<?php echo base_url(); ?>MyAccount/AddTrip?TripID="+res.FlightID; 
                        }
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


    //Allows ajax autocomplete for passenger records
    function initAutoComplete(){

        $( ".txtAddPassengerName" ).autocomplete({

            source: function( request, response ) {
                $.ajax({
                    url: "<?php echo base_url(); ?>MyAccount/getPassengerSuggestion",
                    // dataType: "jsonp",
                    method: 'GET',
                    data: {
                        query: request.term
                    },
                    success: function( data ) {
                        response($.map(JSON.parse(data), function (item) {
                            // console.log(item)
                            return {
                                label: item.name,
                                value: item.name,
                                weight: item.weight,
                                bagweight: item.bagweight
                            };
                        }));
                    },
                    error: function(error){
                        console.log(error)
                    }
                });
            },
            minLength: 4,
            select: function( event, ui ) {
                var row = $(this).parents('.row');
                $(".txtAddPassengerWeight", row).val(ui.item.weight);
                $(".txtAddBagWeight", row).val(ui.item.bagweight);
            },
            open: function() {
                $( this ).removeClass( "ui-corner-all" ).addClass( "ui-corner-top" );
            },
            close: function() {
                $( this ).removeClass( "ui-corner-top" ).addClass( "ui-corner-all" );
            }
        });
    }
	
	//cargo parse 
	    function parseCargos(pass)
    {
		console.log(pass);
          pass = JSON.parse(pass);
          i = 0;
		  console.log(pass);
            $.each(pass, function (key, p) {
                                
                    var trhtml = $("#tbAddCargo tbody tr:first").html();
     
                    i=i+1;
                
                    if (i > 1) {
                        $("#tbAddCargo tbody").append("<tr class='row'>" + trhtml + "</tr>");
						    // Replace the last column button with the "-" remove button
                $("#tbAddCargo tbody tr:last td:last").html('<div class="form-group">                <label for=""> </label><br><button type="button" tabindex="17" class="btn btn-outline-danger btnCargo">-</button></div>');
                    }
                
				
            });
            if(i>0)
            {
                 $("#tbAddCargo tbody tr").each(function (index, row) {
                    var txtAddCargoName = $(".txtAddCargoName", row);
                    var txtAddCargoWeight = $(".txtAddCargoWeight", row);
                    txtAddCargoName.val(pass[index].cargoDetail);
                    txtAddCargoWeight.val(pass[index].cargoWeight);
                  
                }); 
            }

    }



    //Parse the passenger from database (for edit)
    function parsePassengers(pass)
    {
		console.log(pass);
          pass = JSON.parse(pass);
          i = 0;
            $.each(pass, function (key, p) {
                if(p.IsLead ==1 )
                {
                    $('#txLeadPName').val(p.PassengerName);
                    $('#txLeadPNumber').val(p.Number);
                    $('#txLeadPEmail').val('<?php echo $pemail ?>');
                  //  $('#lblLeadEmail').val('<?php echo $pemail ?>');
                    $('#lblLeadEmail').text('<?php echo $pemail ?>');
                    $('#txLeadPWeight').val(p.PassengerWeight);
                }
                else
                {
                    i=i+1;
                    var trhtml = $("#tbAddPassenger tbody tr:first").html();

                    if (i > 1) {
                        $("#tbAddPassenger tbody").append("<tr class='row'>" + trhtml + "</tr>");
						    // Replace the last column button with the "-" remove button
                $("#tbAddPassenger tbody tr:last td:last").html('<div class="form-group">                <label for=""> </label><br><button type="button" tabindex="17" class="btn btn-outline-danger btnPassenger">-</button></div>');
                    }
                }
            });
            if(i>0)
            {
                $("#tbAddPassenger tbody tr").each(function (index, row) {
                    var txtAddPassengerName = $(".txtAddPassengerName1", row);
                    var txtAddPassengerWeight = $(".txtAddPassengerWeight", row);
                    var txtAddPassengerEmail = $(".txtAddPassengerEmail", row);
                    var txtAddBagWeight = $(".txtAddBagWeight", row);

                    txtAddPassengerName.val(pass[index+1].PassengerName);
                    txtAddPassengerEmail.val(pass[index+1].PassengerEmail);
                    txtAddPassengerWeight.val(pass[index+1].PassengerWeight);
                    txtAddBagWeight.val(pass[index+1].BagWeight);
                });
            }

    }

var visible=0;


    function captainChanged(obj)
    {
        var em = obj.find(':selected').data("email");
		console.log(em);
        $('#lblCaptainEmail').text(em);
        $('#txCaptainMail').val(em);
    }

    function GetFormData(ret) {
         if(!validateInput())
         {
             return false;
         }

         if(ret == 1)
         {
             $('#isReturn').val('Yes');
         }
         else
         {
             $('#isReturn').val('No');
         }



         if(shced == 1)
         {
             $('#isScheduled').val('Yes');
         }
         else
         {
             $('#isScheduled').val('No');
         }
        var jsonstring = [];

        $("#tbAddPassenger tbody tr").each(function (i, row) {
            var txtAddPassengerName = $(".txtAddPassengerName1", row);
            var txtAddPassengerEmail = $(".txtAddPassengerEmail", row);
            var txtAddPassengerWeight = $(".txtAddPassengerWeight", row);
            var txtAddBagWeight = $(".txtAddBagWeight", row);

            if (txtAddPassengerName.val() !== '')
                jsonstring.push({ PassengerName: txtAddPassengerName.val(), PassengerWeight: txtAddPassengerWeight.val(),PassengerEmail: txtAddPassengerEmail.val(), BagWeight: txtAddBagWeight.val() });
        });

        $("#txAddPassengerJson").val(JSON.stringify(jsonstring));
		
		     jsonstring = [];

        $("#tbAddCargo tbody tr").each(function (i, row) {
            var txtAddCargoName = $(".txtAddCargoName", row);
            var txtAddCargoWeight = $(".txtAddCargoWeight", row);
        

            if (txtAddCargoName.val() !== '')
                jsonstring.push({ CargoDetail: txtAddCargoName.val(), CargoWeight: txtAddCargoWeight.val()});
        });

        $("#txAddCargoJson").val(JSON.stringify(jsonstring));
		///Legs 
    let legs = [];

        $("#tbAddLeg tbody tr").each(function () {
            let legType = $(this).find(".ltype").val();
            let from = $(this).find(".tfrom").val();
            let to = $(this).find(".tto").val();
            let etd = $(this).find(".etd").val();
            let eta = $(this).find(".eta").val();
            let landedNextDay = $(this).find("input[type='checkbox']").is(":checked") ? 1 : 0;

            let legData = {
                legType: legType,
                from: from,
                to: to,
                etd: etd,
                eta: eta,
                landedNextDay: landedNextDay
            };

            legs.push(legData);
        });

      //  let jsonData = JSON.stringify({ legs: legs });
		  $("#txAddLegsJson").val(JSON.stringify(legs));

		//		

        var raw = $('#frmAddTrip').serializeArray({ checkboxesAsBools: true });

        var frmData = {};
			
			///ADD LEG TABLE
		let firstRow = $("#tbAddLeg tbody tr:first");
        let lastRow = $("#tbAddLeg tbody tr:last");

        let etd = firstRow.find(".etd").val(); // ETD from first row
        let eta = lastRow.find(".eta").val(); // ETA from last row
        let from = firstRow.find(".tfrom").val(); // FROM from first row
        let to = lastRow.find(".tto").val(); // TO from last row
		////
		 frmData['aircraftname'] =   $("#drpAircrafts option:selected").text();
		 frmData['pilotname'] =   $("#drpCaptains option:selected").text();
		 frmData['txLeaveFrom'] =  from; //$("#from").val();
		 frmData['txDestination'] = to; // $("#to").val();
		 frmData['timeLeaving'] =  etd; //$("#etd").val();
		 frmData['timeArrival'] = eta; // $("#to").val();
		 frmData['dtLeaving'] =  moment($("#dtLeaving").val()).format("YYYY-MM-DD");  //$("#dtLeaving").val();
		 frmData['dtArrival'] =  moment($("#dtLeaving").val()).format("YYYY-MM-DD");  //$("#dtLeaving").val();
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
		//console.log(frmData);
        return frmData;
    }

    function validateInput()
    {
        if('<?php echo $_SESSION['AccountType']?>'==5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return;
        }
        if($('#drpAircrafts').find(':selected').val() == -1)
        {
            swal('Please select an Aircraft');
            return false;
        }
/* 
        if($('#txLeaveFrom').val() == '' ||  $('#txDestination').val() == '')
        {
            swal('Please check leave from and destination field');
            return false;
        } */

        if($('#drpCaptains').find(':selected').val() == -1)
        {
            swal('Please select a captain');
            return false;
        }


        if( moment($('#dtLeaving').val())==='')
        {
            swal('Please check the departure and arrival dates');
            return false;
        }
        /* if(moment($('#dtLeaving').val()) > moment($('#dtArrival').val()))
        {
            swal('Dept time must be before Arrival time.');
            return false;
        } */
        return true;

    }  
	var rowIdx = 0;
$(document).ready(function () {
  
    	  	$('body').on('click', '.btnPassenger', function(){
		
			if( $(this).text() == '-' ){
			
				$(this).parents('tr').remove();
			}
			else{
				
				var trhtml = $("#tbAddPassenger tbody tr:first").html();
			   
				$("#tbAddPassenger tbody").append("<tr class='row'>" + trhtml + "</tr>");
				  initAutoComplete();
				$("#tbAddPassenger tbody tr:last button").text('-');
				$("#tbAddPassenger tbody tr:last button").addClass('btn-outline-danger');
			}
          
		});
		
		$('body').on('click', '.btnCargo', function(){
		
			if( $(this).text() == '-' ){
			
				$(this).parents('tr').remove();
			}
			else{
				
				var trhtml = $("#tbAddCargo tbody tr:first").html();
			   
				$("#tbAddCargo tbody").append("<tr class='row'>" + trhtml + "</tr>");
				  //initAutoComplete();
				$("#tbAddCargo tbody tr:last button").text('-');
				$("#tbAddCargo tbody tr:last button").addClass('btn-outline-danger');
			}
          
		});
		
      // jQuery button click event to remove a row.
      $('#tbAddPassenger').on('click', '.remove', function () {
		  
		  if(rowIdx==0)
		{$("#tbAddPassenger").css("display","none");
			return;
	}
	
		     $('#tbAddPassenger tr:last').remove();
			  rowIdx--;
  /* 
        // Getting all the rows next to the row
        // containing the clicked button
        var child = $(this).closest('tr').nextAll();
  
        // Iterating across all the rows 
        // obtained to change the index
        child.each(function () {
  
          // Getting <tr> id.
          var id = $(this).attr('id');
  
          // Getting the <p> inside the .row-index class.
          var idx = $(this).children('.row-index').children('p');
  
          // Gets the row number from <tr> id.
          var dig = parseInt(id.substring(1));
  
          // Modifying row index.
          idx.html('Row ${dig - 1}');
  
          // Modifying row id.
          $(this).attr('id', 'R${dig - 1}');
        });
  
        // Removing the current row.
        $(this).closest('tr').remove();
  
        // Decreasing total number of rows by 1.
        rowIdx--;
		 */
      });
    });
	    function addPassengerRow()
    {
		
		
       var trhtml = $("#tbAddPassenger tbody tr:first").html();
	
	++rowIdx;
		 /*  var trhtml='<tr  id="R'+rowIdx+'" class="row">'+
                        '<td class="col-md-3">'+
                            '<div class="form-group">'+
                               ' <label for=""> Name </label>'+
							  '<select name="txtAddPassengerName[]" class="txtAddPassengerName">'+
							'  </select>'+
                          '  </div>'+
                        '</td><td class="col-md-3"><div class="form-group">'+
                                '<label for=""> Weight </label>'+
                                '<input type="text" tabindex=15 class="form-control txtAddPassengerWeight"  />'+
                          '  </div>'+
                        '</td>'+
                        '<td class="col-md-4">'+
                           ' <div class="form-group">'+
                                '<label for=""> Bag Weight </label>'+
                                '<input type="text" tabindex=16 class="form-control txtAddBagWeight" />'+
                            '</div></td>'+
						'<td class="col-md-2">'+
						'<button class="btn btn-danger remove" type="button">-</button>'+
						'</td>'+
                   ' </tr>'; */
				     // console.log(trhtml);
            $("#tbAddPassenger tbody").append("<tr id='"+rowIdx+"'  class='row'>" + trhtml + "<td class='col-md-2'><br><div class='form-group'><label></label></div></td></tr>");


            initAutoComplete();
		
    }
</script>
<script type="text/javascript">
    

   function ScheduleAnalyzer()
    {
		var frmData ;
		   if($('#drpCaptains').find(':selected').val() == -1)
        {
            swal('Please select a captain');
            return false;
        }

		  if( ($('#dtLeaving').val())=='' ||  ($('#dtArrival').val()) == '')
        {
            swal('Please check the departure and arrival dates');
            return false;
        }
		var Captain=$('#drpCaptains').find(':selected').val();

     // var frmData = GetFormData();
	//  console.log($('#dtLeaving').val());
	 // frmData["dtLeaving"]=$('#dtLeaving').val();
	  //frmData["dtArrival"]=$('#dtArrival').val();
	  
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: "<?=site_url()?>MyAccount/GetScheduleAnalyzer/"+Captain,
            data: {"drpAircrafts":$('#drpAircrafts').find(':selected').val() ,"dtLeaving":$('#dtLeaving').val(),"dtArrival":$('#dtLeaving').val(),"timeLeaving":$('#timeLeaving').val(),"timeArrival":$('#timeArrival').val()},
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
.help{float:right;}
	</style>

<?php $this->load->view('MyAccount/flowchart'); ?>  <!-- Include flowchart -->	