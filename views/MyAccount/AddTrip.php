<?php

    $from=$dest=$cphone=$note='';
    $id=$shid=$legid='';
    $isReturn = 0;
	$pnote='';
	$_customer='';
	$chbLeadPsg=1;
	//var_dump($Flight);
    if(isset($Flight))
    {
        $from = $Flight->depart;
        $_customer = $Flight->customer;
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
	 $_tripLegs = '';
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
        $chbLeadPsg =$Flight->chbLeadPsg;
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
		if(sizeof($TripLegs)>0)
        {
            $_tripLegs = json_encode($TripLegs,JSON_HEX_APOS); 
          //  $pass = json_encode($Passengers);
		
        }
		
		foreach($Passengers as $p)
		{
		if($p['IsLead']=="1")	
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
<script src="<?=site_url();?>assets/datepicker/bootstrap-datepicker.js"></script>
<link rel="stylesheet" href="<?=site_url();?>assets/datepicker/datepicker.css">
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
				
				
						<div class="col-md-12 section-header">
                            <h5>Customer (Company or Lead Passenger name)</h5>
                        </div>
                 
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">  </label>
                            <!---<input type="text" class="form-control" tabindex=8 id="txLeadPName" name="txLeadPName" />--->
							<!---<select class="form-control" name="txCustName" id="txCustName" ><?
								//if($_customer!=''){ echo '<option selected value="'.$_customer.'">'.$_customer.'</option>';}
								?></select>---->
								<select class="form-control" name="txLeadPName" id="txLeadPName" ><?
								if($lPassengerName!=''){ echo '<option value='.$lPassengerName.'>'.$lPassengerName.'</option>'; }
								?></select>
                        </div>

                    </div>
					<div class="col-md-6">
                            <label for=""></label>
                        <div class="form-group" >
                            <input type="checkbox" id="chbTentative" name="chbTentative"  /> <label for=""> Tentative Booking? </label>
                        </div>

                    </div>
                    </div>
                    </div>
				<div class="dvSection">
  
  <div class="row">
    <div class="col-md-12 section-header">
        <h5>Passenger(s) and Cargo</h5>
    </div>
    
    <!-- Lead Passenger Checkbox -->
    <div class="col-md-3">
        <div class="form-group" style="padding-top: 30px;">
            <input type="checkbox" id="chbLeadPsg" name="chbLeadPsg" value="1" <?php echo (!isset($chbLeadPsg) || $chbLeadPsg == 1) ? 'checked' : ''; ?>>
            <label for="chbLeadPsg">Lead Passenger On Board?</label>
        </div>
    </div>
    
    <!-- Bag Weight and Send Confirmation Section -->
    <div class="col-md-9">
        <div class="row">
            <!-- Bag Weight -->
            <div class="col-md-3 divLeadpsg">
                <div class="form-group">
                    <label for="txLeadBagWeight">Bag Weight</label>
                    <input type="number" class="form-control" id="txLeadBagWeight" name="txLeadBagWeight" value="<?php echo htmlspecialchars($lBagWeight ?? ''); ?>">
                </div>
            </div>
            
            <!-- Send Confirmation -->
            <div class="col-md-9">
                <div class="form-group" style="padding-top: 30px;">
                    <input type="checkbox" id="chToLead" name="chToLead" <?php echo (!isset($chToLead) || $chToLead == 1) ? 'checked' : ''; ?>>
                    <label for="chToLead">Send confirmation to</label>
                    <label style="margin-left:10px; font-weight:normal; color:#007bff;" id="lblLeadEmail"><?php echo htmlspecialchars($leadEmail ?? ''); ?></label>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Hidden Phone Number Field -->
    <div class="col-md-6" style="display:none;">
        <div class="form-group">
            <label for="txLeadPNumber">Phone Number</label>
            <input type="hidden" class="form-control" id="txLeadPNumber" name="txLeadPhone" value="<?php echo htmlspecialchars($lNumber ?? ''); ?>">
        </div>
    </div>
</div>

  
                <div class="row">
                    <div class="col-md-6" style="display:none;">
                        <div class="form-group">
                            <label for=""> Email </label>
                            <input type="hidden" class="form-control"  id="txLeadPEmail" name="txLeadPEmail"  value="<?=$pemail;?>" onchange="$('#lblLeadEmail').text($(this).val())" />
                        </div>

                    </div>
                <div class="col-md-6">
    <div class="row">
        <div class="form-group col-md-6" style="display:none;">
            <label for="">Weight</label>
            <input type="hidden" class="form-control" id="txLeadPWeight" name="txLeadPWeight" value="<?=$lPassengerWeight;?>"  />
        </div>
      
    </div>
</div>

                </div>
				 <div class="row">
                    <div class="col-md-6" style="display:none;">

                        <div class="form-group">
                            <label for=""> Number of Passengers </label>
                            <input type="number"  class="form-control" id="txPassengers"  name="txPassengers" value="<?=$npass?>" />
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
                               <input name="txtAddPassengerName[]"   type="text"  class="form-control  txtAddPassengerName1" autocomplete  />
						 <!--- <select name="txtAddPassengerName[]" class="txtAddPassengerName">
							  </select>---->
                            </div>

                        </td>
						<td class="col-md-3">
                            <div class="form-group">
                                <label for=""> Email </label>
                               <input name="txtAddPassengerEmail[]"   type="text"  class="form-control  txtAddPassengerEmail" autocomplete  />
						 <!--- <select name="txtAddPassengerName[]" class="txtAddPassengerName">
							  </select>---->
                            </div>

                        </td>
                        <td class="col-md-2">

                            <div class="form-group">
                                <label for=""> Weight </label>
                                <input type="text"  class="form-control txtAddPassengerWeight"  />
                            </div>
                        </td> 
                        <td class="col-md-2">

                            <div class="form-group">
                                <label for=""> Bag Weight </label>
                                <input type="text"  class="form-control txtAddBagWeight" />
                            </div> 
                        </td>
						<td>  <div class="form-group">
                                <label for=""> </label><br>
						<button type="button"  class="btn btn-outline-primary btnPassenger" >+</button>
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
                               <input name="txtAddCargoName[]"   type="text"  class="form-control  txtAddCargoName" autocomplete  />
						 <!--- <select name="txtAddPassengerName[]" class="txtAddPassengerName">
							  </select>---->
                            </div>

                        </td>
                        <td class="col-md-2">

                            <div class="form-group">
                                <label for=""> Weight </label>
                                <input type="text"  class="form-control txtAddCargoWeight"  />
                            </div>
                        </td>
						<td>  <div class="form-group">
                                <label for=""> </label><br>
						<button type="button"  class="btn btn-outline-primary btnCargo" >+</button>
						</div></td>
						
                    </tr>
					</tbody>
                </table>

                    </div>
                    </div>
                    </div>
					
<div class="dvSection">               
  
			   <div class="row">
			 
						<div class="col-md-12 section-header">
                            <h5>Aircraft</h5>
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
				<div class="col-md-12 section-header">
                            <h5>Trip</h5>
                        </div>
				    
				                    <div class="col-md-4">

                        <div class="form-group"> 
                            <label for=""> DEP Date<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" data-date-format="mm-dd-yyyy"    class="form-control " id="dtLeaving" name="dtLeaving" value="<?=$leaving;?>" >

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
						<button type="button"  class="btn btn-outline-primary btnLeg">+</button>
						</div></td>
						
                    </tr>
					</tbody>
                </table>
				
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
                            <input type="text"   tabindex=21 class="form-control single-daterange-new0000  timepicker" id="timeArrival" name="timeArrival" value="<? //echo $tArrival; ?>" />

                        </div>
                    </div>
					
                </div>
				</div>--->
				<div class="dvSection">
				<div class="row">
				
			<div class="col-md-12 section-header">
                            <h5>Pilot</h5>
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
                            <input type="text"  class="form-control" id="txCPhone" name="txCPhone" value="<?php echo $cphone ?>" />
                        </div>
                    </div>
                </div>
				
              
				<div class="dvSection">
                   
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Special Requests (for internal use only) </label>
                            <textarea  id="txSpecialRequest" name="txSpecialRequest" class="form-control" row="4"><?php echo $note ?></textarea>
                        </div>

                    </div>
					 <div class="col-md-6">
                        <div class="form-group">
                            <label for="">  Passenger pickup location and notes </label>
                            <textarea  id="txPassengerNotes" name="txPassengerNotes" class="form-control" row="4"><?php echo $pnote ?></textarea>
                        </div>

                    </div>
                    <div class="col-md-6">

                        <div class="form-group" style="padding-top: 30px">
                            
                            <input type="checkbox"  id="chToCaptain" name="chToCaptain" checked /> Send this information to Captain at :  <label id="lblCaptainEmail"></label>
                        </div>
                    </div>
                </div>
</div>       <div class="row"><p><br></p></div>

                <div class="row"><p><br></p>
                    <div class="col-md-4">
                        <button type="button"  class="btn btn-outline-primary full-width" onclick="VerifyTrip()">Trip Check & Save</button>
                    </div>
                    <div class="col-md-4" id="dvScheduleBtn">
                        <button type="button"  class="btn btn-outline-success full-width"  onclick="VerifyTrip(1)">Save & Schedule Return</button>
                    </div>
                    <div class="col-md-4">
                        <a class="btn btn-outline-danger full-width"  href="<?php echo base_url(); ?>MyAccount/FlightScheduleLogBook" >Cancel</a>
                    </div>
                </div>
        </form>
    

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

<!-- Trip Check Modal (Same design as NewFlightTimes) -->
<div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdTripCheck" role="dialog">
    <div class="modal-dialog modal-centered" role="document" style="max-width: 700px;">
        <div class="modal-content">
            <button aria-label="Close" class="close" data-dismiss="modal" type="button" style="position: absolute; right: 15px; top: 15px; z-index: 10;"><span class="close-label"></span><span class="os-icon os-icon-close"></span></button>
            <div class="onboarding-content with-gradient" style="padding: 40px 30px;">
                <h4 class="onboarding-title" style="margin-bottom: 30px; text-align: center;">
                    Trip Check
                </h4>
                
                <style>
                    .verification-table {
                        width: 100%;
                        border-collapse: separate;
                        border-spacing: 0;
                        font-size: 14px;
                    }
                    .verification-table thead th {
                        background: #f8f9fa;
                        padding: 12px 15px;
                        text-align: left;
                        font-weight: 600;
                        color: #495057;
                        border-bottom: 2px solid #dee2e6;
                    }
                    .verification-table tbody td {
                        padding: 15px 15px;
                        border-bottom: 1px solid #f0f0f0;
                        vertical-align: middle;
                    }
                    .verification-table tbody tr:last-child td {
                        border-bottom: none;
                    }
                    .status-badge {
                        display: inline-flex;
                        align-items: center;
                        gap: 6px;
                        padding: 5px 12px;
                        border-radius: 4px;
                        font-weight: 500;
                        font-size: 13px;
                    }
                    .status-current { background: #d4edda; color: #155724; }
                    .status-review { background: #fff3cd; color: #856404; }
                    .status-clear { background: #d4edda; color: #155724; }
                    .status-fail { background: #f8d7da; color: #721c24; }
                    .status-na { background: #e9ecef; color: #6c757d; }
                    .insight-text {
                        color: #6c757d;
                        font-size: 13px;
                        line-height: 1.4;
                    }
                    .insight-warning {
                        color: #856404;
                        font-weight: 500;
                    }
                    .insight-error {
                        color: #721c24;
                        font-weight: 500;
                    }
                </style>
                
                <table class="verification-table">
                    <thead>
                        <tr>
                            <th style="width: 25%;">Item</th>
                            <th style="width: 30%;">Status</th>
                            <th style="width: 45%;">Insight</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Currency</td>
                            <td><span class="status-badge status-current" id="statusCurrency"><i class="fa fa-check"></i> Current</span></td>
                            <td><span class="insight-text" id="insightCurrency">—</span></td>
                        </tr>
                        <tr>
                            <td>Training</td>
                            <td><span class="status-badge status-current" id="statusTraining"><i class="fa fa-check"></i> Qualified</span></td>
                            <td><span class="insight-text" id="insightTraining">—</span></td>
                        </tr>
                        <tr>
                            <td>Flight & Duty</td>
                            <td><span class="status-badge status-clear" id="statusLimits"><i class="fa fa-check"></i> Clear</span></td>
                            <td><span class="insight-text" id="insightLimits">—</span></td>
                        </tr>
                        <tr>
                            <td>Maintenance</td>
                            <td><span class="status-badge status-clear" id="statusMaintenanceNew"><i class="fa fa-check"></i> Clear</span></td>
                            <td><span class="insight-text" id="insightMaintenanceNew">—</span></td>
                        </tr>
                        <tr>
                            <td>Schedule</td>
                            <td><span class="status-badge status-clear" id="statusSchedule"><i class="fa fa-check"></i> No Conflict</span></td>
                            <td><span class="insight-text" id="insightSchedule">—</span></td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="row" style="font-size: 16px; margin-top: 40px;">
                    <div class="col-md-12 text-center">
                        <button type="button" data-dismiss="modal" class="btn btn-success btnsavetrip" onclick="SaveTrip()" style="min-width: 140px; padding: 10px 30px; margin-right: 10px;">OK</button>
                        <button type="button" data-dismiss="modal" class="btn btn-outline-secondary" style="min-width: 140px; padding: 10px 30px;">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Trip Check Modal -->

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
$(document).ready(function() {
    $('#drpAircrafts').on('change', function() {
        const selectedOption = $(this).find('option:selected');
        const legType = selectedOption.data('legtype'); // Get legtype from data attribute

        // Update ALL drpLegType dropdowns on the page
        $('select[id^="drpLegType"]').each(function() {
            $(this).val(legType).trigger('change');
        });
    });
});
    function handleModalClose() {
        console.log('Modal closed! You can perform additional actions here.');
  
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


// Separate function to update email label
function updateEmailLabel() {
    var $select = $('#txLeadPName');
    var selectedOption = $select.find('option:selected');
    
    if (selectedOption.length > 0 && selectedOption.val()) {
        var email = selectedOption.attr('data-value');
        if (email) {
            $('#lblLeadEmail').text(email).show();
        } else {
            $('#lblLeadEmail').hide();
        }
    } else {
        $('#lblLeadEmail').hide();
    }
}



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
					id: item.text,
					weight: item.weight
				}
			})
			};

			},

	  }
			}).on('select2:select', function (e) {
    var data = e.params.data;   

	$('#txLeadPNumber').val(data['phone']);
	$('#txLeadPEmail').val(data['email']);
	console.log(data['weight']);
	$('#txLeadPWeight').val(data['weight']);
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
	//.append($("<option/>") //add option tag in select
      // .val(escapedValue) //set value for option to post it
       // .text(escapedValue)) //set a text for show in select
    //.val(escapedValue) //select option of select2
    //.trigger("change"); //apply to select2 */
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
	 //$("#drpAircrafts").prop('tabindex', -1);
	// $("#drpAircrafts").prop('selectedIndex', 1);
	 //$('#drpCaptains').attr('tabindex', '14');
	// $('#drpAddCrews').attr('tabindex', '6');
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
            parseTripLegs('<?php echo $_tripLegs?>');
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
				
                    // Show new Trip Check modal with detailed legality info
                    showTripCheckModal(response);
                }
            },
            error: function (error) {

                $("#loaderwrapper").hide();
                swal(error);
            }
        });
    }
    
    // Helper: ok=green, overdue=red+insight, na=gray+N/A (same as NewFlightTimes)
    function setCheckStatus(statusId, insightId, status, insight, okLabel, failLabel) {
        var $st = $('#' + statusId), $in = $('#' + insightId);
        $st.removeClass('status-current status-clear status-fail status-review status-na');
        $in.removeClass('insight-error insight-warning');
        if (status === 'ok' || status === true) {
            $st.html('<i class="fa fa-check"></i> ' + okLabel).addClass('status-current');
            $in.text('—');
        } else if (status === 'overdue' || status === false) {
            $st.html('<i class="fa fa-times"></i> ' + failLabel).addClass('status-fail');
            $in.text(insight || failLabel).addClass('insight-error');
        } else {
            $st.html('N/A').addClass('status-na');
            $in.text('—');
        }
    }

    // New function to display Trip Check modal (same design as NewFlightTimes)
    function showTripCheckModal(checkData) {
        var canSave = true;
        
        // 1. Currency
        setCheckStatus('statusCurrency', 'insightCurrency', checkData.Currency, checkData.CurrencyInsight, 'Current', 'Overdue');
        
        // 2. Training (Medical key = Training from backend)
        setCheckStatus('statusTraining', 'insightTraining', checkData.Medical, checkData.MedicalInsight, 'Qualified', 'Overdue');
        
        // 3. Update Flight & Duty Limits (with detailed legality check)
        if (checkData.LegalityData && checkData.LegalityData.checks) {
            var legality = checkData.LegalityData;
            var checks = legality.checks;
            var crewText = checkData.CrewMode == 2 ? 'two pilots' : 'single-pilot';
            
            // Determine overall status
            if (legality.status === 'LEGAL') {
                $('#statusLimits').html('<i class="fa fa-check"></i> Clear').removeClass('status-fail status-review').addClass('status-clear');
                $('#insightLimits').text('—').removeClass('insight-error insight-warning');
            } else if (legality.status === 'NOT_LEGAL') {
                $('#statusLimits').html('<i class="fa fa-times"></i> Not Legal').removeClass('status-current status-clear').addClass('status-fail');
                canSave = false;
                
                // Build detailed insight message
                if (legality.first_limiting_factor && checks[legality.first_limiting_factor]) {
                    var firstLimit = checks[legality.first_limiting_factor];
                    
                    // Check for schedule overlap
                    if (firstLimit.has_overlap) {
                        $('#insightLimits').text('Schedule conflict: Pilot already has duty scheduled').addClass('insight-error');
                    } else {
                        var limitText = firstLimit.title + ': ' + formatMinutes(firstLimit.current) + ' / ' + formatMinutes(firstLimit.limit);
                        if (legality.earliest_legal_time) {
                            limitText += ' (Legal at: ' + formatDateTime(legality.earliest_legal_time) + ')';
                        }
                        $('#insightLimits').text(limitText).addClass('insight-error');
                    }
                } else {
                    $('#insightLimits').text('Flight or duty time limits exceeded').addClass('insight-error');
                }
            }
        } else {
            // No detailed legality data available
            var limitsPass = checkData.Check === true;
            if (limitsPass) {
                $('#statusLimits').html('<i class="fa fa-check"></i> Clear').removeClass('status-fail status-review').addClass('status-clear');
                $('#insightLimits').text('—').removeClass('insight-error insight-warning');
            } else {
                $('#statusLimits').html('<i class="fa fa-times"></i> Not Legal').removeClass('status-current status-clear').addClass('status-fail');
                $('#insightLimits').text(checkData.LegalityDetails || 'Flight or duty time limits exceeded').addClass('insight-error');
                canSave = false;
            }
        }
        
        // 4. Maintenance
        setCheckStatus('statusMaintenanceNew', 'insightMaintenanceNew', checkData.MaintenanceNew, checkData.MaintenanceNewInsight, 'Clear', 'Overdue');
        
        // 5. Update Schedule (Pilot & Aircraft Availability)
        if (checkData.PilotAvailable === false || checkData.AircraftAvailable === false) {
            $('#statusSchedule').html('<i class="fa fa-times"></i> Conflict').removeClass('status-current status-clear').addClass('status-fail');
            canSave = false;
            
            var conflicts = [];
            if (checkData.PilotAvailable === false) {
                conflicts.push('Pilot already scheduled at this time');
            }
            if (checkData.AircraftAvailable === false) {
                conflicts.push('Aircraft already scheduled at this time');
            }
            $('#insightSchedule').html(conflicts.join('<br>')).addClass('insight-error');
        } else {
            $('#statusSchedule').html('<i class="fa fa-check"></i> No Conflict').removeClass('status-fail status-review').addClass('status-clear');
            $('#insightSchedule').text('—').removeClass('insight-error insight-warning');
        }
        
        // Block OK if maintenance inspection with BLOCK impact is due
        var okBlocked = checkData.MaintenanceNewHasBlock === true;
        $('.btnsavetrip').show().prop('disabled', okBlocked);
        $('.btnsavetrip').attr('title', okBlocked ? 'Cannot proceed: maintenance inspection(s) with BLOCK impact are due' : '');
        $('.btnsavetrip').toggleClass('btn-success', !okBlocked).toggleClass('btn-secondary', okBlocked);
        
        // Show modal
        $('#mdTripCheck').modal('show');
    }
    
    // Helper function to format minutes to HH:MM
    function formatMinutes(minutes) {
        var hours = Math.floor(minutes / 60);
        var mins = Math.round(minutes % 60);
        return ('0' + hours).slice(-2) + ':' + ('0' + mins).slice(-2);
    }
    
    // Helper function to format datetime
    function formatDateTime(dateTimeStr) {
        var dt = new Date(dateTimeStr);
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        return months[dt.getMonth()] + ' ' + dt.getDate() + ', ' + ('0' + dt.getHours()).slice(-2) + ':' + ('0' + dt.getMinutes()).slice(-2);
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
        //  pass = JSON.parse(pass);
		  pass = pass ? JSON.parse(pass) : [];
          i = 0;
		  console.log(pass);
            $.each(pass, function (key, p) {
                                
                    var trhtml = $("#tbAddCargo tbody tr:first").html();
     
                    i=i+1;
                
                    if (i > 1) {
                        $("#tbAddCargo tbody").append("<tr class='row'>" + trhtml + "</tr>");
						    // Replace the last column button with the "-" remove button
                $("#tbAddCargo tbody tr:last td:last").html('<div class="form-group">                <label for=""> </label><br><button type="button"  class="btn btn-outline-danger btnCargo">-</button></div>');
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
//cargo parse 
	    function parseTripLegs(pass)
    {
		console.log(pass);
         // pass = JSON.parse(pass);
          i = 0;
		  console.log(pass);
		  pass = pass ? JSON.parse(pass) : [];
		    if (pass.length > 0) {
            $.each(pass, function (key, p) {
                                
                    var trhtml = $("#tbAddLeg tbody tr:first").html();
     
                    i=i+1;
                
                    if (i > 1) {
                        $("#tbAddLeg tbody").append("<tr class='row'>" + trhtml + "</tr>");
						    // Replace the last column button with the "-" remove button
                $("#tbAddLeg tbody tr:last td:last").html('<div class="form-group">                <label for=""> </label><br><button type="button"  class="btn btn-outline-danger btnCargo">-</button></div>');
                    }
                
				
            });
            if(i>0)
            {
				c=1;
                 $("#tbAddLeg tbody tr").each(function (index, row) {
                    var ltype = $(".ltype", row);
                    var lno = $(".leg-number", row);
                    var tfrom = $(".tfrom", row);
                    var tto = $(".tto", row);
                    var etd = $(".etd", row);
                    var eta = $(".eta", row);
                    tfrom.val(pass[index].from_location);
                    lno.text(c++);
                    tto.val(pass[index].to_location);
                    etd.val(pass[index].etd);
                    eta.val(pass[index].eta);
					ltype.val(pass[index].leg_type); // Set selected value in dropdown
                    //txtAddCargoWeight.val(pass[index].cargoWeight);
                  
                }); 
            }
			
			}
			else {
        // If no data is passed, set custom default values
        let defaultFrom = '<?=$from?>';
        let defaultTo = '<?=$dest?>';
        let defaultETD = '<?=$tLeaving?>';
        let defaultETA = '<?=$tArrival?>';

        $("#tbAddLeg tbody tr:first").each(function () {
            var ltype = $(".ltype", this);
            var lno = $(".leg-number", this);
            var tfrom = $(".tfrom", this);
            var tto = $(".tto", this);
            var etd = $(".etd", this);
            var eta = $(".eta", this);

            lno.text(1);
            tfrom.val(defaultFrom);
            tto.val(defaultTo);
            etd.val(defaultETD);
            eta.val(defaultETA);
            ltype.val("-1"); // Set default select value
        });
    }

    }



    //Parse the passenger from database (for edit)
	// Parse the passengers from database (for edit)
function parsePassengers(pass) {
    console.log("Raw passenger JSON:", pass);

    let passengers = [];
    try {
        passengers = pass ? JSON.parse(pass) : [];
    } catch (e) {
        console.error("Invalid passenger JSON:", e);
        passengers = [];
    }

    // Get and clear base row
    const $tbody = $("#tbAddPassenger tbody");
    const rowTemplate = $tbody.find("tr:first").clone(); // clone template
    $tbody.empty(); // remove all rows before adding new ones

    let nonLeadCount = 0;

    passengers.forEach((p) => {
        if (p.IsLead == 1) {
            // ---- Lead Passenger ----
            $('#txLeadPName').val(p.PassengerName || "");
            $('#txLeadPNumber').val(p.Number || "");
            const leadEmail = '<?php echo $pemail ?>';
            $('#txLeadPEmail').val(leadEmail);
            $('#lblLeadEmail').text(leadEmail);
            $('#txLeadPWeight').val(p.PassengerWeight || "0");
			
			   // ---- Lead Passenger ----
            const leadName = p.PassengerName || "";
            //const leadEmail = '<?php echo $pemail ?>';
            
            // ✅ Properly set Select2 dropdown value
            const $leadSelect = $('#txLeadPName');
               if ($leadSelect.data('select2')) {
                const safeLeadName = CSS.escape(leadName);
                if ($leadSelect.find("option[value='" + safeLeadName + "']").length === 0 && leadName !== "") {
                    const newOption = new Option(leadName, leadName, true, true);
                    $leadSelect.append(newOption).trigger('change');
                } else {
                    $leadSelect.val(leadName).trigger('change');
                }
            } else {
                $leadSelect.val(leadName);
            }
        } else {
            // ---- Regular Passenger ----
            nonLeadCount++;

            // Clone a clean template row
            let newRow = rowTemplate.clone();

            // For all rows except the first one, change "+" to "-"
            if (nonLeadCount > 1) {
                $("td:last", newRow).html(`
                    <div class="form-group">
                        <label> </label><br>
                        <button type="button" class="btn btn-outline-danger btnPassenger">-</button>
                    </div>
                `);
            }

            // Fill passenger info safely
            $(".txtAddPassengerName1", newRow).val(p.PassengerName || "");
            $(".txtAddPassengerWeight", newRow).val(p.PassengerWeight || "0");
            $(".txtAddPassengerEmail", newRow).val(p.PassengerEmail || "");
            $(".txtAddBagWeight", newRow).val(p.BagWeight || "0");

            // Append filled row
            $tbody.append(newRow);
        }
    });

    // If no regular passengers exist, leave one empty row for new entry
    if (nonLeadCount === 0) {
        $tbody.append(rowTemplate.clone());
    }

    console.log("Passengers parsed successfully:", passengers);
}

    /****************
	function parsePassengers(pass)
    {
		console.log(pass);
            pass = pass ? JSON.parse(pass) : [];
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
                $("#tbAddPassenger tbody tr:last td:last").html('<div class="form-group">                <label for=""> </label><br><button type="button"  class="btn btn-outline-danger btnPassenger">-</button></div>');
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
	*/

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
                                '<input type="text"  class="form-control txtAddPassengerWeight"  />'+
                          '  </div>'+
                        '</td>'+
                        '<td class="col-md-4">'+
                           ' <div class="form-group">'+
                                '<label for=""> Bag Weight </label>'+
                                '<input type="text"  class="form-control txtAddBagWeight" />'+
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
	/////////chbLeadPsg is checked
	$(document).ready(function() {
    $('#chbLeadPsg').on('change', function() {
        if (!$(this).is(':checked')) {
            // If chbLeadPsg is unchecked, uncheck chToLead and hide div
            //$('#chToLead').prop('checked', false);
            $('.divLeadpsg').hide();
        } else {
            // If chbLeadPsg is checked, show div
            $('.divLeadpsg').show();
        }
    });
    
    // Trigger on page load to set initial state
    $('#chbLeadPsg').trigger('change');
});
</script>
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

$(document).ready(function() {
  const $captain = $('#drpCaptains');
  const $crew = $('#drpAddCrews');
  
  function syncDropdowns() {
    const captainVal = $captain.val();
    const crewVal = $crew.val();
    
    // Reset disabled states
    $('option', $captain).prop('disabled', false);
    $('option', $crew).prop('disabled', false);
    
    if (captainVal && captainVal === crewVal) {
      alert('Error: Same person cannot be both Captain and Crew!');
      $crew.val('');
      return;
    }
    
    // Disable selected values in opposite dropdowns
    if (captainVal) $crew.find(`option[value="${captainVal}"]`).prop('disabled', true);
    if (crewVal) $captain.find(`option[value="${crewVal}"]`).prop('disabled', true);
  }
  
  $captain.add($crew).on('change', syncDropdowns);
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
.help{float:right;}
.dvSection {
    border: 1px solid #047bf8;
    padding: 10px;
    margin-bottom: 30px;
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 6px;
    border-left: 4px solid #3498db;
}
.section-header {
    display: flex
;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e0e0e0;
}
	</style>

<?php $this->load->view('MyAccount/flowchart'); ?>  <!-- Include flowchart -->	