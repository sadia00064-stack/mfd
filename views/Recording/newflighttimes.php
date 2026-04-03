<?php 

	//	error_reporting(-1);
		//ini_set('display_errors', 1);
    $pilot=$cpos=$airc = $dep=$arriv=$leaving=$_schid='';
	$draft_status='';
	$txNotes='';
	$txTotalCycles=1;
    if(isset($schedule))
    {
        $pilot = $schedule->pilotid; 
        $_schid = $schedule->scheduleflightid; 
        $cpos = $schedule->crewposition; 
        $airc = $schedule->aircraftid; 
        $dep = $schedule->departure_airport; 
        $arriv = $schedule->arrival_airport; 
		$leaving1 = $schedule->leg_out_time;
		$_leaving1 =explode(' ', $schedule->leg_out_time);
		$leaving = date("m/d/Y",strtotime($leaving1));
		 $tLeaving = date("H:i",strtotime($leaving1));
        $arrival = $schedule->leg_in_time;
		$tArrival = date("H:i",strtotime($arrival));
	//	var_dump($tArrival);
		//var_dump($schedule);
    }
	else  if(isset($draft_data))
    {
		$draft_status=1;
		$draft_details=json_decode($draft_data, true);
		//var_dump($draft_details); die;
        $currencies = $draft_details['txCurrencies']; 
        $pilot = $draft_details['drpPilot']; 
        $_schid = $draft_details['schid'];; 
        $cpos = $draft_details['drpCrewPosition']; 
        $airc = $draft_details['drpAircraft']; 
        $dep = $draft_details['txFrom1']; 
        $arriv = $draft_details['txTo1']; 
       // $dep = $schedule->departure_airport; 
     //   $arriv = $schedule->arrival_airport; 
		//$leaving1 = $schedule->leg_out_time;
		//$_leaving1 =explode(' ', $schedule->leg_out_time);
		$leaving =  $draft_details['dtOutTime']; // date("m/d/Y",strtotime($leaving1));
		 $tLeaving = $draft_details['tmOut1']; 
        $arrival =$draft_details['txTo1'];  // $schedule->leg_in_time;
		$tArrival =$draft_details['tmIn1']; 
		$txNotes =$draft_details['txNotes']; 
		$txTotalCycles =$draft_details['txTotalCycles']; 
	//	var_dump($tArrival);
		//var_dump($schedule);
    
	}

?>

<!-- JavaScript for enhanced functionality -->

<style> 
    .full-width{
        width:100%;
    }
    .dvSection{
           /* border: 1px solid #047bf8;
    padding: 10px;*/
	border: 1px solid #047bf8;
    padding: 10px;
    margin-bottom: 30px;
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 6px;
    border-left: 4px solid #3498db;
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

<!-- Verify Modal -->
<div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdVerify" role="dialog">
    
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
                        <button type="button" data-dismiss="modal" class="btn btn-success" id="btnTripCheckOk" onclick="if(!this.disabled) SaveLeg();" style="min-width: 140px; padding: 10px 30px; margin-right: 10px;">OK</button>
                        <button type="button" data-dismiss="modal" class="btn btn-outline-secondary" style="min-width: 140px; padding: 10px 30px;">Cancel</button>
                    </div> 
                </div>
            </div>
        </div>
    </div>

</div>

<div class="element-wrapper">
      <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>

    <div class="element-box">
        <form method="post" action="" id="frmAddLeg" name="frmAddLeg">
		 <input type="hidden" id="schid" name="schid" value=<?php if(isset($_GET["schid"]))echo ($_GET["schid"]);?>  />
                <input type="hidden" id="txPilotCPS" name="txPilotCPS" />
                <input type="hidden" id="txMaintType" name="txMaintType" />
                <input type="hidden" id="txCurrencies" name="txCurrencies" />
                <input type="hidden" id="txFlightlog" name="txFlightlog" />
                
            <div class="dvSection">
                
                <p>
                    <div class="row" style="padding-left: 10px; padding-right: 10px">

<div class="col-md-12 section-header">
                            <h5>Pilot(s)</h5>
                        </div> 
                        <div class="col-md-6" style="text-align: right; display:none" id="dvAddRemove">
                            <button type="button" class="btn btn-outline-primary" onclick="addPilot()">Add Pilot</button>
                            <button type="button" class="btn btn-outline-danger" onclick="deletePilot()">Delete Pilot</button>
                        </div>  
                    </div> 
                </p>
                
                
                <table id="tbPilots" style="width: 100%">

                    <tr class="row">
                        <td class="col-md-4">
                            <div class="form-group">
                                <label class="col-md-12"> Pilot Name </label>
                                <div class="col-md-12" id="dropPilot">
                                    <?php echo $Pilots ?>
                                </div>
                                <div class="col-md-12" id="textPilot" style="display:none">
                                    <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                                </div>
                            </div>

                        </td>
                        <td class="col-md-4">

                            <div class="form-group">
                                <label for="" class="col-md-12"> Crew Position </label>
                                
                                <div class="col-md-12">
                                    <!---<select class="form-control drCrewPosition" >
                                        <option value="1">PIC</option>
										 
                                    </select>--->
									 <?php echo $CrewPositions; ?>
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>  
                
                
                <div class="">

                    <p>
                        <div class="row" style="padding-left: 10px; padding-right: 10px">

                             <div class="col-md-6">
                                <h5>Currency</h5>
                            </div> 
                           <!---- <div class="col-md-6" style="text-align: right" id="dvAddRemoveCurrency">
                                <button type="button" class="btn btn-outline-primary" onclick="addCurrency()">+</button>
                                <button type="button" class="btn btn-outline-danger" onclick="deleteCurrency()">-</button>
                            </div>---->  
                        </div> 
                    </p>


                    <table id="tbCurrency" style="width:100%" >

                        <tr class="row">
                            <td class="col-md-4">
                                <div class="form-group">
                                    <label class="col-md-12"> Currency </label>
                                    <div class="col-md-12" id="drpCustomCurrency">
                                        <select class="form-control drpCurrency" >
                                            
											<?php if(isset($currency)) echo $currency; 
												else  echo '<option value="-1">Select</option>';?>
                                        </select>
                                    </div>
                                </div>

                            </td>
                            <td class="col-md-3">

                                <div class="form-group">
                                    <label for="" class="col-md-12"> No. of Times </label>

                                    <div class="col-md-12">
                                        <select class="form-control drpNoOfTimes" >>
                                            <?php echo$Numbering ?>
                                        </select>
                                    </div>
                                </div>
                            </td>
							
							<td class="col-md-1 customcontent">
                                <div class="form-group">
                                    <label for="" class="col-md-12">  </label>

						  <button type="button" class=" red btn btn-outline-primary btnCurrency" >+</button>	</div></td>
                        </tr>
                    </table>  
                </div>
                
                
                <div class="row" style="display:none">
                    
                      <div class="col-md-6">
                          <div class="form-group">
                              <label class="col-md-12"> Performed Takeoff/Landing </label>
                              <div class="col-md-12">
                                  <select class="form-control ltype" id="drpPerformed" name="drpPerformed">
                                      <?php echo $Numbering ?>
                                  </select>
                              </div>
                    
                          </div>

                      </div>
                      <div class="col-md-6">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Performed NVG OPS </label>
                              <div class="col-md-12">
                                 <select class="form-control ltype" id="drpPerformedNVG" name="drpPerformedNVG">
                                      <?php echo $Numbering ?>
                                  </select>
                              </div>
                          </div>
                      </div>
                    
                </div>
                
                
            </div>
            
                
                
            <div class="dvSection">
                  <p>
                    <div class="row" style="padding-left: 10px; padding-right: 10px">

                      <div class="col-md-12 section-header">
                            <h5>Aircraft</h5>
                        </div>  
                        <div class="col-md-6" style="text-align: right" id="dvAddLog">
                           
                        </div>  
                    </div> 
                </p>
                        
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group row">
                            <label class="col-md-4"> Aircraft Registration </label>
                            <div class="col-md-8">
                                <?php echo $Aircrafts ?>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-4">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Date Out </label>

                              <div class="col-md-8">
                                  <input type="text" class="form-control single-daterange4" id="dtOutTime" name="dtOutTime" />
                              </div>
                          </div>
                    </div>   <div class="col-md-4">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> FlightLog# </label>

                              <div class="col-md-8">
                                  <span class="flightlog"></span>
                              </div>
                          </div>
                    </div>
                    <div class="col-md-4" style="display: none">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Date In </label>

                              <div class="col-md-8">
                                  <input type="text" class="form-control single-daterange4" id="dtInTime" name="dtInTime" />
                              </div>
                          </div>
                    </div>
                </div>
                
                <div class="row" id="dvHobbs">
                      <div class="col-md-4">
                          <div class="form-group row">
                              <label class="col-md-4"> Start Maint </label>
                              <div class="col-md-8">
                                  <input type="text"    class="form-control"  onchange="fn_Diff(1)"  id="txStartMaint" name="txStartMaint"    onclick="ValidateDecimalInputs(this)" />

								 
								  
								  </div>
                          </div>

                      </div>
                      <div class="col-md-4">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> End Maint </label>

                              <div class="col-md-8">
                                  <input type="text"  onchange="fn_Diff(1)"  class="form-control" id="txEndMaint" name="txEndMaint"   />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-4" >

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Total Time  </label>

                              <div class="col-md-8">
                                  <input type="text" class="form-control" id="txtACTT" name="txtACTT" />
                              </div>
                          </div>
                      </div>
                </div>
      

                <div class="row" id="dvHobbs">
                      <div class="col-md-4" style="display:none">
                          <div class="form-group row">
                              <label class="col-md-4"> Discrepencies </label>
                              <div class="col-md-8">
                                  <input type="text" class="form-control" id="txDiscrepancy" name="txDiscrepancy" />
                              </div>
                          </div>

                      </div>
                      <div class="col-md-4"  style="display:none">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Return To Service </label>

                              <div class="col-md-8">
                                  <input type="text" class="form-control" id="txRetService" name="txRetService" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-4" style="display:none;">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> ACFT Maint Status Checked </label>

                              <div class="col-md-8">
                                  <input type="checkbox" class="form-control" id="chMaintStatus" name="chMaintStatus" />
                              </div>
                          </div>
                      </div>
                </div>
            
                
                
            </div>
                
            <div class="dvSection">
                 <p>
                    <div class="row" style="padding-left: 10px; padding-right: 10px">

                      <div class="col-md-12 section-header">
                            <h5>Legs</h5>
                        </div>  
                       <!--- <div class="col-md-6" style="text-align: right" id="dvAddLog">
                            <button type="button" class="btn btn-outline-primary" onclick="addLeg()">+</button>
                            <button type="button" class="btn btn-outline-danger" onclick="deleteLeg()">-</button>
                        </div> ---->  
                    </div> 
                </p> <div class="col-md-12">
				
				<div id="legsContainer"><div class="leg-container" id="legContainer1">
        <div class="row" id="legRow1">
            <div class="col-md-2">
                <div class="form-group">
                    <label class="col-md-12">Leg 1</label>
                    <div class="col-md-12">
                        <select class="form-control ltype" id="drpLegType1" name="drpLegType1">
                            <?php echo $LegTypes ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label for="" class="col-md-12"> From </label>
                    <div class="col-md-12">
                        <input type="text" class="form-control tfrom" id="txFrom1" name="txFrom1" value="">
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label for="" class="col-md-12"> To </label>
                    <div class="col-md-12">
                        <input type="text" class="form-control tTo" id="txTo1" name="txTo1" value="">
                    </div>
                </div>
            </div>
            <div class="col-md-1">
                <div class="form-group">
                    <label for="" class="col-md-12"> Out </label>
                    <input type="text" class="form-control time" id="tmOut1" value="" name="tmOut1" onchange="fnTimeDiff(1)">
                </div>
            </div>
            <div class="col-md-1">
                <div class="form-group">
                    <label for="" class="col-md-12"> In </label>
                    <input type="text" class="form-control time" id="tmIn1" name="tmIn1" value="" onchange="fnTimeDiff(1)">
                </div>
            </div>
            <div class="nextday" style="width: 8%;align-content: end;">
                <div class="form-group">
                    <label class="next-day-checkbox">
                        <input type="checkbox" id="chNDay1" name="chNDay1" style="margin-top: 10px" onchange="fnTimeDiff(1)"> 
                        <label style="font-size:12px">Landed Next Day</label>
                    </label>
                </div>                                       
            </div>
            <div class="col-md-1">
                <div class="form-group">
                    <label for="" class="col-md-12"> Block </label>
                    <div class="col-md-12">
                        <input type="text" class="form-control tblock" id="txBlock1" name="txBlock1" readonly="">
                    </div>
                </div>
            </div>
            <div class="">
                <div class="form-group">
                    <label for="" class="col-md-12"> </label>
					  <span class="wb-toggle" onclick="toggleWBSection(1)">
                  <img class="enter" width="30px;" style="margin-right:10px;" src="<?site_url();?>/assets/weight.svg" alt="flight log weight log flight" />
                        </span>
						
                    <button type="button" class="btn btn-outline-primary" onclick="addLeg(1)">+</button>
                
				
				</div>
            </div>
            <div class="col-md-1">
                <div class="form-group">
                    <label>&nbsp;</label>
                    <div>
                      
                    </div>
                </div>
            </div> 
        </div>
        <div class="row" style="margin-bottom: 15px; display: none;" id="wbLeg1">
            <div class="col-md-12">
                <div class="card">
                    <div class="col-md-12 section-header">
                        <h5>Weight &amp; Balance Details (Leg 1)</h5>
                    </div>
                    <div id="collapseWB1" class="collapse" style="display: none;">
                        <div class="card-body">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-2 w">
                                        <div class="form-group">
                                            <label>MTOW</label>
                                            <input type="number" class="form-control" id="maxTakeoffWeight1" name="maxTakeoffWeight1">
                                        </div>
                                    </div>
                                    <div class="col-md-2 w">
                                        <div class="form-group">
                                            <label>ACTUAL WT</label>
                                            <input type="number" class="form-control" id="actualTakeoffWeight1" name="actualTakeoffWeight1">
                                        </div>
                                    </div>
                                    <div class="col-md-2 w">
                                        <div class="form-group">
                                            <label>FWD CG LIMIT</label>
                                            <input type="number" step="0.01" class="form-control" id="cgForwardLimit1" name="cgForwardLimit1">
                                        </div>
                                    </div>
                                    <div class="col-md-2 w">
                                        <div class="form-group">
                                            <label>AFT CG LIMIT</label>
                                            <input type="number" step="0.01" class="form-control" id="cgAftLimit1" name="cgAftLimit1">
                                        </div>
                                    </div>
                                    <div class="col-md-2 w">
                                        <div class="form-group">
                                            <label>ACTUAL CG</label>
                                            <input type="number" step="0.01" class="form-control" id="actualCgLocation1" name="actualCgLocation1">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div></div>
	<div class="legs">
	</div>
     <!----->
			   <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                              <label for="" class="col-md-12"> Trip Cycles </label>

                              <div class="col-md-12">
                                  <input type="number" class="form-control tblock" id="txTotalCycles" name="txTotalCycles" value="<?=$txTotalCycles;?>" />
                              </div>
                          </div>
                    </div>
                    <div class="col-md-8"></div>
                </div>
            </div> 
            </div> 
            
            <div class="dvSection">
                <div class="row">
                    
                      <div class="col-md-12">
                          <div class="form-group">
                              <label class="col-md-12"> Notes </label>
                              <div class="col-md-12">
                                  <textarea class="form-control" id="txNotes" name="txNotes" rows="5"><?=$txNotes;?></textarea>
                              </div>
                          </div>

                      </div>
                    
                </div>
            </div>
                  <div class="dvSection">
					<div class="col-md-12">
						<label>Documents</label>
                        <table id="tbAddTripPaper" style="width: 100%;">
    <tbody>
        <tr id="R1" class="row">
            <td class="col-md-3">
                <div class="form-group">
                    <input type="text"  tabindex="15" class="form-control txtAddTitle">
                </div>
            </td>
            <td class="col-md-6">
                <div class="form-group">
                    <input  id="document2" type="file" data-browse-label="Browse ..." data-show-upload="false" data-show-preview="false" class="form-control file1">
                </div> 
            </td>
            <td>
                <div class="form-group">
                    <button type="button" tabindex="17" class="btn btn-outline-primary btnAddRow">+</button>
                </div>
            </td>
        </tr>
    </tbody>
</table>

                        </div>
                        </div>
						
						
         
				<div class="d-flex justify-content-center pt-3">
  <? if($_schid!='') { ?> <!---<input type="button" value="Update as Draft" class="bluebtn btn-outline-info mr-2" id="btnSaveDraft">----><? } ?>
  <input type="button" value="Save Flight Log" class="bluebtn btn-outline-info" onclick="VerifyLeg()"><!---<input type="button" value="Create Discrepancies" class="bluebtn btn-outline-info" onclick="VerifyLeg()">--->
</div>
                    
        </form>
    </div>
</div>

<script>
	var rowIdx = 0,rows=0;
	<? if($draft_status==1) { ?>
// Example usage:
const jsonData = <?=$draft_data;?>
	<?  } ?>

$(document).ready(function() {


		$("#tmOut1").mask("99:99");
		$("#tmIn1").mask("99:99");

    // Add new row
    $(document).on('click', '.btnAddRow', function() {
        var rowCount = $('#tbAddTripPaper tbody tr').length + 1;
        var newRow = `<tr id="R${rowCount}" class="row">
            <td class="col-md-3">
                <div class="form-group">
                    <input type="text" name="txtAddTitle[]" tabindex="15" class="form-control txtAddTitle">
                </div>
            </td>
            <td class="col-md-6">
                <div class="form-group">
                    <input name="file1[]" type="file" data-browse-label="Browse ..." data-show-upload="false" data-show-preview="false" class="form-control file1">
                </div> 
            </td>
            <td>
                <div class="form-group">
                    <button type="button" class="btn btn-outline-danger btnRemoveRow">-</button>
                </div>
            </td>
        </tr>`;
        
        $('#tbAddTripPaper tbody').append(newRow);
    });
    
    // Remove row
    $(document).on('click', '.btnRemoveRow', function() {
        $(this).closest('tr').remove();
        
        // Renumber remaining rows
        $('#tbAddTripPaper tbody tr').each(function(index) {
            $(this).attr('id', 'R' + (index + 1));
        });
    });
});
	
///
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
	
	<?php if($draft_status==1){ ?>
	 // const parsedLegs = JSON.parse('<?php // $draft_data?>');
/*
for (let i = 0; i <= 10; i++) {
    let legRow = $("#dvLeg" + i);

    if (legRow.length) {
		if(parsedLegs["txFrom" + i]!='' &&  parsedLegs["txTo" + i]!='' )
        { legRow.show();
        $("#drpLegType" + i).val(parsedLegs["drpLegType" + i] || "");
        $("#txFrom" + i).val(parsedLegs["txFrom" + i] || "");
        $("#txTo" + i).val(parsedLegs["txTo" + i] || "");
        $("#tmOut" + i).val(parsedLegs["tmOut" + i] || "");
        $("#tmIn" + i).val(parsedLegs["tmIn" + i] || "");
        $("#txBlock" + i).val(parsedLegs["txBlock" + i] || "");

        // Optional: handle 'Landed Next Day' checkbox if you have such a field
        const nextDayKey = "chNDay" + i;
        if (parsedLegs.hasOwnProperty(nextDayKey)) {
            $("#chNDay" + i).prop("checked", parsedLegs[nextDayKey] == 1);
        }}
    }
} */
	<? } ?>
	function ValidateDecimalInputs(e) {

        var beforeDecimal =5;
        var afterDecimal = 1;
    
        $('#'+e.id).on('input', function () {
            this.value = this.value
            .replace(/[^\d.]/g, '')            
            .replace(new RegExp("(^[\\d]{" + beforeDecimal + "})[\\d]", "g"), '$1') 
            .replace(/(\..*)\./g, '$1')         
            .replace(new RegExp("(\\.[\\d]{" + afterDecimal + "}).", "g"), '$1');   
        });
        //tmOut1
        ////tmIn1
        //txBlock1
        var OT = document.getElementById("txEndMaint");
        var sOT = OT.value;
       
        //alert(OT_HH);
        var IT = document.getElementById("txStartMaint");
        var sIT = IT.value;
        
        if(sIT === '' || sOT === '')
        {
            $('#txtACTT').val('');
            return; 
        }
		
		else 
		{
            var _v=sOT-sIT;
            
			$('#txtACTT').val(parseFloat(_v).toFixed(1));
            //$('#txtACTT').val(_v);
        }
	
	}
	
 
	function fn_Diff(id)
    {
        //tmOut1
        ////tmIn1
        //txBlock1
        var OT = document.getElementById("txEndMaint");
        var sOT = OT.value;
       
        //alert(OT_HH);
        var IT = document.getElementById("txStartMaint");
        var sIT = IT.value;
        
		if(sOT<sIT ){
			//swal('End Maint should be greater then Start Maint');
			//OT.value='';
		//return false;
		}
        if( sOT === '')
        {
			 $('#txtACTT').val('');
            return; 
        
		}
		else if(sIT === '')
        {
			console.log(OT.value);
            $('#txtACTT').val(OT.value);
            return; 
        }
		
		else 
		{
	var _v=(sOT-sIT).toFixed(2);
	
	 
			$('#txtACTT').val(parseFloat(_v).toFixed(1));
	//$('#txtACTT').val(_v);
		
			
			}
    
	}
	function fnTimeDiff(id)
    {
        //tmOut1
        ////tmIn1
        //txBlock1
        var OT = document.getElementById("tmOut"+id);
        var sOT = OT.value;
        var OT_HH = sOT.substr(0,2);
        var OT_MM = sOT.substr(3,2);

        //alert(OT_HH);
        var IT = document.getElementById("tmIn"+id);
        var sIT = IT.value;
        var IT_HH = sIT.substr(0,2);
        var IT_MM = sIT.substr(3,2);

        if(sIT === '' || sOT === '')
        {
            $('#txBlock'+id).val('');
            return; 
        }
        if (OT_MM > IT_MM)
        {
            IT_HH = IT_HH - 1;
            IT_MM = parseInt(IT_MM) + 60;
        }
        var nday = $('#chNDay'+id).is(':checked'); 
        if(nday == true)
        {
            IT_HH = parseFloat(IT_HH) + 24;
        }
        var DT = document.getElementById("txBlock"+id);
        var sDT = DT.value;
        var DT_HH = IT_HH - OT_HH; 
        if (DT_HH <10) { DT_HH = "0" + DT_HH;}
        var DT_MM = IT_MM - OT_MM; 
        if (DT_MM <10) { DT_MM = "0" + DT_MM;}
        //DT.value = DT_HH + ":" + DT_MM;
		console.log(DT_HH + ":" + DT_MM);
		document.getElementById("txBlock"+id).value=DT_HH + ":" + DT_MM;
    }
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
   
    var cleg = 1;
  /*   function addLeg()
    {
        //dvLeg2
        if(cleg == 10)
        {
            return; 
        }
        cleg++;
        $('#txTotalCycles').val(cleg);
        $('#dvLeg'+cleg).show();
    } */
	 function deleteLeg(divID)
    {
        //dvLeg2
        if(cleg == 10|| cleg==1)
        {
            return; 
        }
       console.log(cleg);
        $('#txTotalCycles').val(cleg);
        //$('#wbLeg'+divID).hide();
        $('#dvLeg'+divID).hide();
		 cleg--;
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
    
    function addCurrency()
    {
        
		if( $(this).text() == '-' ){
			
			$(this).parent().remove();
		}
        else{
			
			var trhtml = $("#tbCurrency tbody tr:first").html();
		   
            $("#tbCurrency tbody").append("<tr class='row'>" + trhtml + "</tr>");
            $("#tbCurrency tbody tr:last button").text('-');
		}
            
    }
    
    function deleteCurrency()
    {
        var table = document.getElementById('tbCurrency');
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
		if(id<=0)
			return;
        $("#loaderwrapper").show();
		
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Recording/GetAircraft/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                try 
                {
                    var aircraft1 = JSON.parse(response);
					var aircraft=aircraft1[0];
                    //Hide both 
					  $('.flightlog').text(aircraft.flight_log_val);
					  $('#txFlightlog').val(aircraft.flight_log_val);
					 // $('#txFlightlog').val(aircraft.flight_log_val);
					 // $('#txFlightlog').val(aircraft.flight_log_val);
					 // $('#txFlightlog').val(aircraft.flight_log_val);
					 // $('#txFlightlog').val(aircraft.flight_log_val);
                  
				   // Get the number of existing legs
                const _legCount = $('.leg-container').length;
                
                // Loop through each leg and set the CG values
                for (let i = 1; i <= _legCount; i++) {
					  $(`#cgForwardLimit${i}`).val('');
					 $(`#cgAftLimit${i}`).val('');
					 $(`#maxTakeoffWeight${i}`).val('');
					 
									// Set the leg type dropdown (if aircraft.legtype[i] exists)
				if (aircraft.legtype && aircraft.legtype[i] !== undefined) {
					const legTypeValue = aircraft.legtype[i]; // e.g., 1, 2, or 3
					$(`#drpLegType${i}`).val(legTypeValue); // Set the dropdown value
				}
	
				}
				   // Populate CG values to all existing legs
            if (aircraft.fwdCG) {
                // Get the number of existing legs
                const legCount = $('.leg-container').length;
                
                // Loop through each leg and set the CG values
                for (let i = 1; i <= legCount; i++) {
					  $(`#cgForwardLimit${i}`).val('');
					 $(`#cgAftLimit${i}`).val('');
					 $(`#maxTakeoffWeight${i}`).val('');
                    $(`#cgForwardLimit${i}`).val(aircraft.fwdCG);
                    $(`#cgAftLimit${i}`).val(aircraft.aftCG || ''); // Use optional chaining in case aftCG doesn't exist
                    
                    // If you also get actual CG from the aircraft data:
                    if (aircraft.aftCG) {
                        $(`#cgAftLimit${i}`).val(aircraft.aftCG);
                    }
					 if (aircraft.maxtakeoff) {
                        $(`#maxTakeoffWeight${i}`).val(aircraft.maxtakeoff);
                    }
                }
            }
			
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

function SaveLeg() {
    // Validate pilots
	 let scheduleFlightId = '<?=$_schid;?>'; 
    var pilots = [];
    $("#tbPilots tbody tr").each(function (i, row) {
        var p = $(".drpPilot", row);
        var c = $(".drCrewPosition", row);
        
        if(c.val() !== "-1" && p.val() !== "-1") {
            pilots.push({pilot:p.val(), cpos: c.val()});
        }
    });
    
    if($.isEmptyObject(pilots)) {
        swal('Please input at least one pilot and the crew position');
        return; 
    }
    $('#txPilotCPS').val(JSON.stringify(pilots));
    
    // Validate currencies
    var currencies = [];
    var pl = $('#tbPilots tbody tr:first select.drpPilot').val();
    $("#tbCurrency tbody tr").each(function (i, row) {
        var c = $(".drpCurrency", row);
        var n = $(".drpNoOfTimes", row);
        
        if(c.val() !== "-1" && n.val() !== "-1") {
            currencies.push({pilot:pl, currency:c.val(), number: n.val()});
        }
    });
    $('#txCurrencies').val(JSON.stringify(currencies));
    
    // Other validations
    if($('#drpAircraft :selected').val() === '-1') {
        swal('Please select an aircraft');
        return; 
    }
    
    if(moment($('#dtOutTime').val()) > moment()) {
        swal('Out time should not be a future date');
        return; 
    }

    if($('#drpLegType1 :selected').val() === '-1') {
        swal('Please select a leg type');
        return; 
    }
    
    if($('#txFrom1').val() === '' || $('#txTo1').val() === '') {
        swal('Please input From/To airports');
        return; 
    }
    
    // Create FormData and collect all files
    var formData = new FormData();
    
    // Add regular form data
    var formInputs = $('#frmAddLeg').serializeArray();
    $.each(formInputs, function(i, field) {
        formData.append(field.name, field.value);
    });
    
    // Add files from tbAddTripPaper
    var hasFiles = false;
    $("#tbAddTripPaper tbody tr").each(function(i, row) {
        var fileInput = $(".file1", row)[0];
        var titleInput = $(".txtAddTitle", row).val();
        
        if (fileInput.files.length > 0) {
            hasFiles = true;
            formData.append('trip_files[]', fileInput.files[0]);
            formData.append('trip_titles[]', titleInput);
        }
    });
    
    // Add the JSON data
    formData.append('txPilotCPS', $('#txPilotCPS').val());
    formData.append('txCurrencies', $('#txCurrencies').val());
    
    // Show loading indicator
    $("#loaderwrapper").show();
    
    // Send data
    $.ajax({
        type: 'POST',
        url: '<?php echo base_url(); ?>Recording/SaveNewLeg',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            $("#loaderwrapper").hide();
            try {
                var res = JSON.parse(response);
				
				
                    var res = JSON.parse(response);
                    if(res.Check === true)
                    {
                        swal(res.Message);
						
						if(scheduleFlightId!='')
						window.location.href = "<?= base_url('MyAccount/FlightScheduleLogBook'); ?>";
					else 
							window.location.href = "<?= base_url('MyAccount'); ?>";
                        
						clearField();
                    }
                    else
                    {
                        swal(res.Message);
                    
					}
					/*
                if(res.success) {
                    swal({
                        title: "Success!",
                        text: res.message,
                        icon: "success"
                    }).then(() => {
                        if(res.redirect) {
                            window.location.href = res.redirect;
                        }
                    });
                } else {
                    swal({
                        title: "Error!",
                        text: res.message,
                        icon: "error"
                    });
                }*/
            } catch(ex) {
                swal({
                    title: "Error!",
                    text: "An unexpected error occurred",
                    icon: "error"
                });
                console.error(ex);
            }
        },
        error: function(xhr, status, error) {
            $("#loaderwrapper").hide();
            swal({
                title: "Error!",
                text: "Request failed: " + error,
                icon: "error"
            });
            console.error(xhr.responseText);
        }
    });
}

    //The function attempts to check the limit and qualifications of the selected pilot 
    function VerifyLeg()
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
            swal('Please input at least one pilot and the crew position');
            return; 
        }
        
        //Curencies 
          // 🔴 STOP save if validation fails
			if (!validateMaintTimes()) {
			return false;
			}
        var currencies = [];
        //$('#tbPilots tbody tr:first select.drpPilot')
        var pl = $('#tbPilots tbody tr:first select.drpPilot').val();
        $("#tbCurrency tbody tr").each(function (i, row) {
            var c = $(".drpCurrency", row);
            var n = $(".drpNoOfTimes", row);
            
            if(c.val() !== "-1"  && n.val() !== "-1")
            {
                currencies.push({pilot:pl, currency:c.val(), number: n.val()});
            }
        });
        $('#txCurrencies').val(JSON.stringify(currencies));
        
        
        
        if($('#drpAircraft :selected').val() === '-1')
        {
            swal('Please select an aircraft');
            return; 
        }
    
        
        //dtOutTime
        if(moment($('#dtOutTime').val()) > moment())
        {
            swal('Out time should not be a future date');
            return; 
        }

        
        //Verification for first leg type and colleague
        
        if($('#drpLegType1 :selected').val() === '-1')
        {
            swal('Please select a leg type');
            return; 
        }
        
        if($('#txFrom1').val() === '' || $('#txTo1').val() === '')
        {
            swal('Please input From/To aiports');
            return; 
        }
         
       /*  
        if($('#txBlock1').val() === '')
        {
            swal('Please input out/in time');
            return; 
        } */
        
        
        var frmData = {};
        var l_info = $('#frmAddLeg').serializeArray({ checkboxesAsBools: true });
        $.each(l_info, function (key, input) {

             frmData[input.name] = input.value;

        });
        
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Recording/VerifyLimits',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                try 
                {
                    if(response == 'No Data Sent')
                    {
                        swal(response);
                    }
                    else 
                    {

				
                        var res = JSON.parse(response)[0];
                        //$("p").css("background-color", "yellow");
                        //Set the button colors 
                        //faQuals
                        //faCurrency
                        // Helper: ok=green, overdue=red+insight, na=gray+N/A (supports legacy true/false)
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
                        setCheckStatus('statusCurrency', 'insightCurrency', res.Currency, res.CurrencyInsight, 'Current', 'Overdue');
                        setCheckStatus('statusTraining', 'insightTraining', res.Medical, res.MedicalInsight, 'Qualified', 'Overdue');
                        
                        // Update Flight & Duty Limits
                        var limitsPass = res.Check === true && res.hourlimit !== false;
                        if(limitsPass) {
                            $('#statusLimits').html('<i class="fa fa-check"></i> Clear').removeClass('status-fail status-review').addClass('status-clear');
                            $('#insightLimits').text('—').removeClass('insight-error insight-warning');
                        } else {
                            $('#statusLimits').html('<i class="fa fa-times"></i> Not Legal').removeClass('status-current status-clear').addClass('status-fail');
                            if(res.LegalityDetails && res.LegalityDetails.trim() !== '') {
                                $('#insightLimits').text(res.LegalityDetails).addClass('insight-error');
                            } else {
                                $('#insightLimits').text('Flight or duty time limits exceeded').addClass('insight-error');
                            }
                        }
                        
                        var avail = JSON.parse(response);
						
						// Update Schedule Conflict
						if(avail[1] && avail[1].available == true) {
						    $('#statusSchedule').html('<i class="fa fa-check"></i> No Conflict').removeClass('status-fail status-review').addClass('status-clear');
						    $('#insightSchedule').text('—').removeClass('insight-error insight-warning');
						} else {
						    $('#statusSchedule').html('<i class="fa fa-times"></i> Conflict').removeClass('status-current status-clear').addClass('status-fail');
						    $('#insightSchedule').text('Pilot already scheduled at this time').addClass('insight-error');
						}
						
						setCheckStatus('statusMaintenanceNew', 'insightMaintenanceNew', res.MaintenanceNew, res.MaintenanceNewInsight, 'Clear', 'Overdue');
						
						// Block OK if any failed inspection has scheduling_impact BLOCK
						var okBlocked = res.MaintenanceNewHasBlock === true;
						var btnOk = document.getElementById('btnTripCheckOk');
						if(btnOk) {
						    btnOk.disabled = okBlocked;
						    btnOk.title = okBlocked ? 'Cannot proceed: maintenance inspection(s) with BLOCK impact are due' : '';
						    btnOk.classList.toggle('btn-success', !okBlocked);
						    btnOk.classList.toggle('btn-secondary', okBlocked);
						}
						
                        $('#mdVerify').modal('show');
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
        $('#txStartMaint').val('');
        $('#txEndMaint').val('');
        
        $('#drpPerformed').val('0').trigger('change');
        $('#drpPerformedNVG').val('0').trigger('change');
        $('#txNotes').val('');
        $('#txDiscrepancy').val('');
        $('#txRetService').val('');
        
        $('#chMaintStatus').attr('checked',false);
        
        //Remove troublesome guys 
        $("input.ltype").val("-1").trigger('change');
        $("input.tfrom").val("");
        $("input.tTo").val("");
        $("input.time").val("");
        $("input.tblock").val(""); 
        
    }
</script>
<script>

		  $("#txEndMaint").mask("99999.9");
		  $("#txStartMaint").mask("99999.9");
 $(document).ready(function () {

        
 currencyOptions = [];



    function firstPilotChanged(id)
    {
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Recording/GetCurrencyDrp/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                try 
                {
                    var res = JSON.parse(response);
                  
				  $('.drpCurrency').html(res.Currency);
				// initializeTable();	
				  <?php if($draft_status==1 ){  ?>
				const currencyOptionsHTML = res.Currency;
				const currencyOptionMatches = currencyOptionsHTML.matchAll(/<option value="([^"]*)">([^<]*)<\/option>/g);

				currencies = [];
				for (const match of currencyOptionMatches) {
				if (match[1] !== "-1") {  // Skip "Select" option
				currencyOptions.push(match[1]);  // Or use match[2] for display text
				}
				}

				  console.log("test");
							initializeCurrencyTable(jsonData);
				  <?php } ?>					
					//initializeTable(); 
					
                }
                catch(ex)
                {
                   console.log(ex); 
                }
                

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                console.log(response);
            }
        });
		
		
    }
	
	
 
		    // Save Draft button click handler
    
			$('body').on('click', '#btnSaveDraft', function(){
				var currencies=[];
        // Collect all form data
		  $("#tbCurrency tbody tr").each(function (i, row) {
        var c = $(".drpCurrency", row);
        var n = $(".drpNoOfTimes", row);
        
        if(c.val() !== "-1" && n.val() !== "-1") {
            currencies.push({pilot:pl, currency:c.val(), number: n.val()});
        }
    });
    $('#txCurrencies').val(JSON.stringify(currencies));
        var formData = $('#frmAddLeg').serializeArray();
        
        // Add additional data if needed
        formData.push({name: 'save_as_draft', value: true});
        
        $.ajax({
            url: '<?php echo site_url("recording/save_draft"); ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                  //  alert('Draft saved successfully');
				  swal('Draft saved successfully');
                } else {
                    alert('Error saving draft: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                alert('Error saving draft: ' + error);
            }
        });
        });
		///////
	
		$('body').on('click', '.btnCurrency', function(){
			
			if( $(this).text() == '-' ){
			
				$(this).parents('tr').remove();
			}
			else{
				
				var trhtml = $("#tbCurrency tbody tr:first").html();
			   
				$("#tbCurrency tbody").append("<tr class='row'>" + trhtml + "</tr>");
				$("#tbCurrency tbody tr:last button").text('-');
				$("#tbCurrency tbody tr:last button").addClass('btn-outline-danger');
			}
		});
		
		
		/////
	 $(".ltype").prop('selectedIndex', 2);
         if(actype == '2')
         {
            $('#dvAddRemove').hide(); 
            $('#dropPilot').hide();
            $('#textPilot').show();
            
         }
        
        //Get pilot currencies on change 
        $('#tbPilots tbody tr:first select.drpPilot').change(function(){
           firstPilotChanged($(this).val());
		    
        });



// Define the missing function
function createCurrencyRow(index, currencyData = {},btnAdd=false) {
    const row = document.createElement('tr');
     row.classList.add('row');  // Assigns the 'row' class
    // Your currency options - customize as needed
    
    
    // Create options HTML
    const currencyOptionsHTML = currencyOptions.map(opt => 
        `<option value="${opt}" ${opt === currencyData.currency ? 'selected' : ''}>${opt}</option>`
    ).join('');

    // Number options
    const numberOptions = [0,1, 2, 3, 4, 5,6,7,8,9];
    const numberOptionsHTML = numberOptions.map(num => 
        `<option value="${num}" ${num == currencyData.number ? 'selected' : ''}>${num}</option>`
    ).join('');

    // Row HTML structure
      const buttonHTML = btnAdd 
        ? '<button type="button" class="red btn btn-outline-primary btnCurrency">+</button>'
        : '<button type="button" class="red btn btn-outline-primary btnCurrency btn-outline-danger">-</button>';
row.innerHTML = `
    <tr class="row">
        <td class="col-md-4">
            <div class="form-group">
                <label class="col-md-12"> Currency </label>
                <div class="col-md-12" id="drpCustomCurrency">
                    <select class="form-control drpCurrency">
                        <option value="">Select Currency</option>
                        ${currencyOptionsHTML}
                    </select>
                </div>
            </div>
        </td>
        <td class="col-md-3">
            <div class="form-group">
                <label for="" class="col-md-12"> No. of Times </label>
                <div class="col-md-12">
                    <select class="form-control drpNoOfTimes">
                        <option value="">Select Number</option>
                        ${numberOptionsHTML}
                    </select>
                </div>
            </div>
        </td>
        <td class="col-md-1 customcontent">
            <div class="form-group">
                <label for="" class="col-md-12">  </label>
				
                 ${buttonHTML}
            </div>
        </td>
    </tr>
`;
    return row;
}


	
	function initializeCurrencyTable(jsonData) {
    // Get the table body
	console.log(jsonData.txCurrencies);
	console.log(currencyOptions);
    const tableBody = document.querySelector('#tbCurrency tbody');
    if (!tableBody) {
        console.error('Table body not found');
        return;
    }

    // Clear existing rows
   

    // Parse the currencies data
    let currencies = [];
    try {
        currencies = jsonData.txCurrencies ? JSON.parse(jsonData.txCurrencies) : [];
       //    currencies = jsonData.txCurrencies ;
	 } catch (e) {
        console.error('Error parsing currencies:', e);
        return;
    }

    console.log('Currencies data:', currencies);

    // If no currencies, add one empty row
    if (currencies.length === 0) {
       // tableBody.appendChild(createEmptyCurrencyRow(0));
        return;
    }
 tableBody.innerHTML = '';
    // Create rows for each currency
    currencies.forEach((currency, index) => {
		btn=false;
		if(index==0)btn=true;
        const row = createCurrencyRow(index,'',btn);
        
        // Set the select values
        const currencySelect = row.querySelector('select.drpCurrency');
        const numberSelect = row.querySelector('select.drpNoOfTimes');
        
        if (currencySelect) currencySelect.value = currency.currency || '';
        if (numberSelect) numberSelect.value = currency.number || '';
        
        tableBody.appendChild(row);
    });
}

// Helper function to create an empty currency row
function createEmptyCurrencyRow(index) {
    const row = document.createElement('tr');
    row.classList.add('row');  // Assigns the 'row' class
    row.innerHTML = `
        <td>
            <select class="form-control drpCurrency" name="txCurrencies[${index}][currency]">
                <option value="">Select Currency</option>
                <!-- Add your currency options here -->
            </select>
        </td>
        <td>
            <select class="form-control drpNoOfTimes" name="txCurrencies[${index}][number]">
                <option value="">Select Number</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <!-- Add more options as needed -->
            </select>
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-remove-currency">Remove</button>
        </td>
    `;
    
    return row;
}



        //Set values 
        // $pilot=$cpos=$airc
        var pl = '<?php echo $pilot ?>';
        var cpos = '<?php echo $cpos ?>';
        var airc = '<?php echo $airc ?>';
        if(pl != '')
        {
            $('.drpPilot').val(pl).trigger('change');
			
	  //initializeCurrencyTable(jsonData);
        }
        if(cpos != '')
        {
            $('.drCrewPosition').val(cpos).trigger('change');
        }
        if(airc != '')
        {
            $('#drpAircraft').val(airc).trigger('change');
        }
    
	
	   <?  if($leaving!=''){?>  
    $('input.single-daterange4').data('daterangepicker').setStartDate('<?=$leaving?>');
	   <? } ?>
	      
//});
//$(document).ready(function () {
    let scheduleFlightId = '<?=$_schid;?>'; // Replace with dynamic ID if needed
if(scheduleFlightId!=''){


	function showLegsDraft(jsonData) {
    const container = $('#legsContainer');
    container.empty();
    
    // First determine how many legs we have
    let legCount = 0;
    while (jsonData[`drpLegType${legCount+1}`] !== undefined) {
        legCount++;
    }
    
    // Create HTML for each leg
    for (let i = 1; i <= legCount; i++) {
        const legNumber = i;
           // Helper function to remove seconds from time strings
        const formatTime = (timeStr) => {
            if (!timeStr) return '';
            // Remove seconds if present (format HH:MM:SS)
            return timeStr.includes(':') && timeStr.split(':').length === 3 
                ? timeStr.substring(0, timeStr.lastIndexOf(':'))
                : timeStr;
        };
        
        const outTime = formatTime(jsonData[`tmOut${legNumber}`] || '');
        const inTime = formatTime(jsonData[`tmIn${legNumber}`] || '');
		
		
        const legHTML = `
        <div class="leg-container" id="legContainer${legNumber}">
            <div class="row leg-row" id="legRow${legNumber}">
                <!-- Leg Type -->
                <div class="col-md-2">
                    <div class="form-group">
                        <label class="col-md-12">Leg ${legNumber}</label>
                        <div class="col-md-12">
                            <select class="form-control ltype" id="drpLegType${legNumber}" name="drpLegType${legNumber}">
                                <option value="-1">Select</option>
                                <option value="1" ${jsonData[`drpLegType${legNumber}`] == '1' ? 'selected' : ''}>Part 91</option>
                                <option value="2" ${jsonData[`drpLegType${legNumber}`] == '2' ? 'selected' : ''}>Part 135</option>
                                <option value="3" ${jsonData[`drpLegType${legNumber}`] == '3' ? 'selected' : ''}>Part 121</option>
                                <option value="32" ${jsonData[`drpLegType${legNumber}`] == '32' ? 'selected' : ''}>Training</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- From Location -->
                <div class="col-md-2">
                    <div class="form-group">
                        <label>From</label>
                        <input type="text" class="form-control tfrom" id="txFrom${legNumber}" 
                               name="txFrom${legNumber}" value="${jsonData[`txFrom${legNumber}`] || ''}">
                    </div>
                </div>
                
                <!-- To Location -->
                <div class="col-md-2">
                    <div class="form-group">
                        <label>To</label>
                        <input type="text" class="form-control tTo" id="txTo${legNumber}" 
                               name="txTo${legNumber}" value="${jsonData[`txTo${legNumber}`] || ''}">
                    </div>
                </div>
                
                <!-- Out Time -->
                <div class="col-md-1">
                    <div class="form-group">
                        <label>Out</label>
                        <input type="text" class="form-control time" id="tmOut${legNumber}" 
                               name="tmOut${legNumber}" value="${outTime}" onchange="calculateBlockTime(${legNumber})">
                    </div>
                </div>
                
                <!-- In Time -->
                <div class="col-md-1">
                    <div class="form-group">
                        <label>In</label>
                        <input type="text" class="form-control time" id="tmIn${legNumber}" 
                               name="tmIn${legNumber}" value="${inTime}" onchange="fnTimeDiff(${legNumber})">
                    </div>
                </div>
                
                <!-- Next Day Checkbox -->
              
                    <div class="nextday" style="width: 8%;align-content: end;" >
                    <div class="form-group">
                        <label class="next-day-checkbox">
                            <input type="checkbox" id="chNDay${legNumber}" name="chNDay${legNumber}" 
                                   ${jsonData[`chNDay${legNumber}`] ? 'checked' : ''} onchange="fnTimeDiff(${legNumber})">
                            <span>Landed Next Day</span>
                        </label>
                    </div>
                    </div>
              
                
                <!-- Block Time -->
                <div class="col-md-1">
                    <div class="form-group">
                        <label>Block</label>
                        <input type="text" class="form-control tblock" id="txBlock${legNumber}" 
                               name="txBlock${legNumber}" readonly value="${jsonData[`txBlock${legNumber}`] || ''}">
                    </div>
                </div>
                
                <!-- Add/Remove Leg Button -->
                <div class="">
                    <div class="form-group">
                      <label for="" class="col-md-12"> </label>
						 <span class="wb-toggle" onclick="toggleWBSection(${legNumber})">
                            <img class="enter" width="30px;" style="margin-right:10px;margin-left:10px;" src="<?site_url();?>/assets/weight.svg" alt="flight log weight log flight" />
                        
                        </span>  
                        ${legNumber === 1 ? 
                          '<button type="button" class="btn btn-outline-primary" onclick="addLeg()">+</button>' : 
                          '<button type="button" class="btn btn-outline-danger" onclick="removeLeg(' + legNumber + ')">-</button>'}
						   
                    </div>
                </div>
                
                <!-- W&B Toggle -->
                <div class="col-md-1">
                    <div class="form-group">
                        <label>&nbsp;</label>
                       
                    </div>
                </div>
            </div>
            
            <!-- Weight & Balance Section -->
            <div class="row wb-section" id="wbLeg${legNumber}" style="display:none;">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Weight & Balance Details (Leg ${legNumber})</h5>
                        </div>
						 <div id="collapseWB${legNumber}" class="collapse" style="display: none;">
                        <div class="card-body">
                            <div class="row">
                                <!-- Weight Section -->
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>MTOW</label>
                                        <input type="number" class="form-control" id="maxTakeoffWeight${legNumber}" 
                                               name="maxTakeoffWeight${legNumber}" value="${jsonData[`maxTakeoffWeight${legNumber}`] || ''}">
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Actual WT</label>
                                        <input type="number" class="form-control" id="actualTakeoffWeight${legNumber}" 
                                               name="actualTakeoffWeight${legNumber}" value="${jsonData[`actualTakeoffWeight${legNumber}`] || ''}">
                                    </div>
                                </div>
                                
                                <!-- CG Section -->
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>FWD CG Limit</label>
                                        <input type="number" step="0.01" class="form-control" id="cgForwardLimit${legNumber}" 
                                               name="cgForwardLimit${legNumber}" value="${jsonData[`cgForwardLimit${legNumber}`] || ''}">
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>AFT CG Limit</label>
                                        <input type="number" step="0.01" class="form-control" id="cgAftLimit${legNumber}" 
                                               name="cgAftLimit${legNumber}" value="${jsonData[`cgAftLimit${legNumber}`] || ''}">
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Actual CG</label>
                                        <input type="number" step="0.01" class="form-control" id="actualCgLocation${legNumber}" 
                                               name="actualCgLocation${legNumber}" value="${jsonData[`actualCgLocation${legNumber}`] || ''}">
                                    </div>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        `;
        
        container.append(legHTML);
    }
    
    // Initialize any necessary event handlers
    if (legCount > 0) {
        // Calculate block times for all legs
        for (let i = 1; i <= legCount; i++) {
            fnTimeDiff(i);
        }
    }
		$("#tmOut1").mask("99:99");
		$("#tmIn1").mask("99:99");
}



// Example usage:
const jsonData = <?=$draft_data;?>



<? if ($draft_status==1) { ?>
        // Available currency options
        
        
        // Initialize the table when page loads
        document.addEventListener('DOMContentLoaded', function() {
           // initializeTable();
            
            // Add event listener for the Add Currency button
            document.getElementById('btnAddCurrency').addEventListener('click', addNewRow);
        });
		 
console.log('draft 1');
showLegsDraft(jsonData);

//initializeCurrencyTable(jsonData);
//processFlightData('<?=$draft_data?>'); 
<? } else { ?>
    $.ajax({
        url: "<?=site_url();?>/MyAccount/getScheduleLegsJson/" + scheduleFlightId,
        type: "GET",
        dataType: "json",
        success: function (response) {
            if (response.length > 0) {
                showLegs(response);
            } else {
                // No data, show only Leg 1 and Leg 2 with default values
                showDefaultLegs();
            }
        },
        error: function () {
            showDefaultLegs(); // Show defaults on error too
        }
});<? }   ?>

}
});
/* function processFlightData(flightData) {
    // Extract legs information from the data
    const legs = [];
    let legIndex = 1;
    
    // Loop through possible legs (assuming max 10 legs as per your original code)
    while (flightData[`drpLegType${legIndex}`]) {
        legs.push({
            leg_type: flightData[`drpLegType${legIndex}`],
            from_location: flightData[`txFrom${legIndex}`],
            to_location: flightData[`txTo${legIndex}`],
            etd: flightData[`tmOut${legIndex}`],
            eta: flightData[`tmIn${legIndex}`],
            block_time: flightData[`txBlock${legIndex}`],
            landed_next_day: flightData[`chNDay${legIndex}`] ? 1 : 0,
            max_takeoff_weight: flightData[`maxTakeoffWeight${legIndex}`],
            actual_weight: flightData[`actualTakeoffWeight${legIndex}`],
            fwd_cg_limit: flightData[`cgForwardLimit${legIndex}`],
            aft_cg_limit: flightData[`cgAftLimit${legIndex}`],
            actual_cg: flightData[`actualCgLocation${legIndex}`]
        });
        legIndex++;
    }
    
    // Now create the legs UI
    showLegs(legs);
} */

	
function processFlightData(flightData) {
    // Extract legs information from the data
    const legs = [];
    let legIndex = 1;
	console.log(flightData);
    
    // Loop through possible legs
    while (flightData[`drpLegType${legIndex}`] !== undefined) {
        legs.push({
            leg_type: flightData[`drpLegType${legIndex}`],
            from_location: flightData[`txFrom${legIndex}`],
            to_location: flightData[`txTo${legIndex}`],
            etd: flightData[`tmOut${legIndex}`],
            eta: flightData[`tmIn${legIndex}`],
            block_time: flightData[`txBlock${legIndex}`],
            landed_next_day: flightData[`chNDay${legIndex}`] ? 1 : 0,
            max_takeoff_weight: flightData[`maxTakeoffWeight${legIndex}`],
            actual_weight: flightData[`actualTakeoffWeight${legIndex}`],
            fwd_cg_limit: flightData[`cgForwardLimit${legIndex}`],
            aft_cg_limit: flightData[`cgAftLimit${legIndex}`],
            actual_cg: flightData[`actualCgLocation${legIndex}`],
            fuel_onboard: flightData[`fuelOnboard${legIndex}`],
            fuel_used: flightData[`fuelUsed${legIndex}`],
            oil_onboard: flightData[`oilOnboard${legIndex}`],
            oil_used: flightData[`oilUsed${legIndex}`],
            passengers: flightData[`passengers${legIndex}`],
            baggage: flightData[`baggage${legIndex}`]
        });
        legIndex++;
    }
    
    // Now create the legs UI
    showLegs(legs);
}

function showLegs(legs) {
	console.log(legs);
    const container = $('#legsContainer');
    container.empty();
    
    legs.forEach((leg, index) => {
        const legNumber = index + 1;
          const formatTime = (timeStr) => {
            if (!timeStr) return '';
            // Remove seconds if present (format HH:MM:SS)
            return timeStr.includes(':') && timeStr.split(':').length === 3 
                ? timeStr.substring(0, timeStr.lastIndexOf(':'))
                : timeStr;
        };
        
         outTime = formatTime(`${leg.etd}`);
         inTime = formatTime(`${leg.eta}`);
		
        const legHTML = `
        <div class="leg-container" id="legContainer${legNumber}">
            <div class="row leg-row" id="legRow${legNumber}">
                <!-- Leg Type -->
                <div class="col-md-2">
                    <div class="form-group">
                        <label class="col-md-12">Leg ${legNumber}</label>
                        <div class="col-md-12">
                            <select class="form-control ltype" id="drpLegType${legNumber}" name="drpLegType${legNumber}">
                                <option value="-1">Select</option>
                                <option value="1" ${leg.leg_type == '1' ? 'selected' : ''}>Part 91</option>
                                <option value="2" ${leg.leg_type == '2' ? 'selected' : ''}>Part 135</option>
                                <option value="3" ${leg.leg_type == '3' ? 'selected' : ''}>Part 121</option>
                                <option value="32" ${leg.leg_type == '32' ? 'selected' : ''}>Training</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- From Location -->
                <div class="col-md-2">
                    <div class="form-group">
                        <label>From</label>
                        <input type="text" class="form-control tfrom" id="txFrom${legNumber}" 
                               name="txFrom${legNumber}" value="${leg.from_location || ''}">
                    </div>
                </div>
                
                <!-- To Location -->
                <div class="col-md-2">
                    <div class="form-group">
                        <label>To</label>
                        <input type="text" class="form-control tTo" id="txTo${legNumber}" 
                               name="txTo${legNumber}" value="${leg.to_location || ''}">
                    </div>
                </div>
                
                <!-- Out Time -->
                <div class="col-md-1">
                    <div class="form-group">
                        <label>Out</label>
                        <input type="text" class="form-control time" id="tmOut${legNumber}" 
                               name="tmOut${legNumber}" value="${outTime}" onchange="calculateBlockTime(${legNumber})">
                    </div>
                </div>
                
                <!-- In Time -->
                <div class="col-md-1">
                    <div class="form-group">
                        <label>In</label>
                        <input type="text" class="form-control time" id="tmIn${legNumber}" 
                               name="tmIn${legNumber}" value="${inTime}" onchange="fnTimeDiff(${legNumber})">
                    </div>
                </div>
                
                <!-- Next Day Checkbox -->
                <div class="nextday" style="align-content:end">
                    <div class="form-group">
                        <label class="next-day-checkbox">
                            <input type="checkbox" id="chNDay${legNumber}" name="chNDay${legNumber}" 
                                   ${leg.landed_next_day == 1 ? 'checked' : ''} onchange="fnTimeDiff(${legNumber})">
                            <span style="font-size:10px !important;">Landed Next Day</span>
                        </label>
                    </div>
                </div>
                
                <!-- Block Time -->
                <div class="col-md-1">
                    <div class="form-group">
                        <label>Block</label>
                        <input type="text" class="form-control tblock" id="txBlock${legNumber}" 
                               name="txBlock${legNumber}" readonly value="${leg.block_time || ''}">
                    </div>
                </div>
                
                <!-- Add Leg Button -->
				
                <div >
                    <div class="form-group">
                       <label for="" class="col-md-12"> </label>
						 <span class="wb-toggle" onclick="toggleWBSection(${legNumber})">
                            <img class="enter" width="30px;" style="margin-right:10px;margin-left:10px;" src="<?site_url();?>/assets/weight.svg" alt="flight log weight log flight" />
                        
                        </span>  
                         ${legNumber === 1 ? 
                      '<button type="button" class="btn btn-outline-primary" onclick="addLeg()">+</button>' : 
                      '<button type="button" class="btn btn-outline-danger" onclick="removeLeg(' + legNumber + ')">-</button>'}
					  
                    </div>
                </div>
                
               
            </div>
            
            <!-- Weight & Balance Section -->
            <div class="row wb-section" id="wbLeg${legNumber}" style="display:none;">
                <div class="col-md-12 ">
                    <div class="card">
                        <div class="col-md-12 section-header">
                            <h5>Weight & Balance Details (Leg ${legNumber})</h5>
                        </div>
						 <div id="collapseWB${legNumber}" class="collapse" style="display: none;">
                        <div class="card-body">
                            <div class="row">
                                <!-- Weight Section -->
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>MTOW</label>
                                        <input type="number" class="form-control" id="maxTakeoffWeight${legNumber}" 
                                               name="maxTakeoffWeight${legNumber}" value="${leg.max_takeoff_weight || ''}">
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Actual WT </label>
                                        <input type="number" class="form-control" id="actualTakeoffWeight${legNumber}" 
                                               name="actualTakeoffWeight${legNumber}" value="${leg.actual_weight || ''}">
                                    </div>
                                </div>
                                
                             
                                
                                <!-- CG Section -->
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>FWD CG Limit</label>
                                        <input type="number" step="0.01" class="form-control" id="cgForwardLimit${legNumber}" 
                                               name="cgForwardLimit${legNumber}" value="${leg.fwd_cg_limit || ''}">
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>AFT CG Limit</label>
                                        <input type="number" step="0.01" class="form-control" id="cgAftLimit${legNumber}" 
                                               name="cgAftLimit${legNumber}" value="${leg.aft_cg_limit || ''}">
                                    </div>
                                </div>
                                
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Actual CG </label>
                                        <input type="number" step="0.01" class="form-control" id="actualCgLocation${legNumber}" 
                                               name="actualCgLocation${legNumber}" value="${leg.actual_cg || ''}">
                                    </div>
                                </div>
                                
                                
                             
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        `;
        
        container.append(legHTML);
		    // ✅ Automatically calculate Block Time after populating each leg
    try {
        // Ensure function exists before calling
        if (typeof fnTimeDiff === "function") {
            fnTimeDiff(legNumber);
        }
    } catch (err) {
        console.warn("fnTimeDiff error for leg " + legNumber, err);
    }
    });
    
    // Add "Add Leg" button if there are fewer than 10 legs
 /*    if (legs.length < 10) {
        container.append(`
            <div class="row">
                <div class="col-md-12 text-center">
                    <button type="button" class="btn btn-primary" onclick="addNewLeg()">
                        <i class="fas fa-plus"></i> Add Leg
                    </button>
                </div>
            </div>
        `);
    } */
}



function toggleWBSection(legNumber) {
   $(`#wbLeg${legNumber}`).toggle();
}
/*
function toggleWBSection(legNumber) {
	console.log('d');
    // Toggle the visibility of the section if it exists
    const section = document.getElementById(`wbLeg${legNumber}`);
    if (section) {
        section.style.display = section.style.display === "none" ? "block" : "none";
    }

    // Now focus on the corresponding maxTakeoffWeight input
    const targetInput = document.getElementById(`maxTakeoffWeight${legNumber}`);
    if (targetInput) {
        // Smooth scroll to the input field
        targetInput.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });

        // Add a small highlight effect for user clarity
        targetInput.focus();
        targetInput.classList.add('highlight-focus');

        // Remove highlight after a short delay
        setTimeout(() => {
            targetInput.classList.remove('highlight-focus');
        }, 1500);
    }
}*/


function calculateBlockTime(legNumber) {
    const outTime = $(`#tmOut${legNumber}`).val();
    const inTime = $(`#tmIn${legNumber}`).val();
    const isNextDay = $(`#chNDay${legNumber}`).is(':checked');
    
    // Calculate block time logic here
    // This is a placeholder - implement your actual time calculation
    let blockTime = "01:00"; // Example value
    
    $(`#txBlock${legNumber}`).val(blockTime);
}


/* function showLegs(legs) {
    // Hide all rows initially
    for (let i = 1; i <= 10; i++) {
        $("#dvLeg" + i).hide();
    }

    $.each(legs, function (index, leg) {
        let legNumber = index + 1; // Leg numbering starts at 1
        let legRow = $("#dvLeg" + legNumber);

        if (legRow.length) {
            legRow.show();
            $("#drpLegType" + legNumber).val(leg.leg_type);
            $("#txFrom" + legNumber).val(leg.from_location);
            $("#txTo" + legNumber).val(leg.to_location);
            $("#tmOut" + legNumber).val(leg.etd);
            $("#tmIn" + legNumber).val(leg.eta);
            $("#txBlock" + legNumber).val(""); // Set block time if needed

            // Set checkbox for 'Landed Next Day'
            $("#chNDay" + legNumber).prop("checked", leg.landed_next_day == 1);
        }
    });
} */

function showDefaultLegs() {
   // for (let i = 1; i <= 10; i++) {
    //    $("#dvLeg" + i).hide();
    //}

   /*  // Show Leg 1 with default values
    $("#dvLeg1").show();
    $("#txFrom1").val("ABC");
    $("#txTo1").val("WWW");
    $("#tmOut1").val("13:00");
    $("#tmIn1").val("16:00");
    $("#txBlock1").val("");

    // Show Leg 2 with default values
    $("#dvLeg2").show();
    $("#txFrom2").val("XYZ");
    $("#txTo2").val("LMN");
    $("#tmOut2").val("14:00");
    $("#tmIn2").val("17:30");
    $("#txBlock2").val(""); */
}
  // Function to toggle Weight & Balance section
/*function toggleWBSection(legNumber) {
	console.log('f');
    const wbSection = document.getElementById('wbLeg' + legNumber);
    const collapseContent = document.getElementById('collapseWB' + legNumber);
    
    if (wbSection.style.display === 'none') {
        wbSection.style.display = 'flex';
        collapseContent.style.display = 'block'; // Show content
    } else {
        wbSection.style.display = 'none';
        collapseContent.style.display = 'none'; // Hide content
    }
	
}*/
function toggleWBSection(legNumber) {
    console.log('f');

    const wbSection = document.getElementById('wbLeg' + legNumber);
    const collapseContent = document.getElementById('collapseWB' + legNumber);
    const targetInput = document.getElementById('maxTakeoffWeight' + legNumber);

    if (!wbSection || !collapseContent) {
        console.warn('WB section or collapse content not found for leg:', legNumber);
        return;
    }

    // Toggle display of section and collapse content
    if (wbSection.style.display === 'none' || wbSection.style.display === '') {
        wbSection.style.display = 'flex';
        collapseContent.style.display = 'block'; // Show content
    } else {
        wbSection.style.display = 'none';
        collapseContent.style.display = 'none'; // Hide content
    }

    // After toggling, move focus to the related maxTakeoffWeight input (if it exists)
    if (targetInput) {
        // Small timeout ensures smooth behavior if section is newly shown
        setTimeout(() => {
            targetInput.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
            targetInput.focus();

            // Highlight input for user clarity
            targetInput.classList.add('highlight-focus');
            setTimeout(() => {
                targetInput.classList.remove('highlight-focus');
            }, 1500);
        }, 300);
    } else {
        console.warn('Target input not found for leg:', legNumber);
    }
}


</script>
<style>
.btn{
margin-top: 10px;
}
</style>

<!-- CSS for the modern form -->
<style>
.modern-flight-form {
    background-color: #fff;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.form-section {
    margin-bottom: 30px;
    padding: 20px;
    background-color: #f8f9fa;
    border-radius: 6px;
    border-left: 4px solid #3498db;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e0e0e0;
}

.section-header h4 {
    color: #2c3e50;
    font-weight: 600;
    margin: 0;
}

.section-header h4 i {
    margin-right: 10px;
    color: #3498db;
}

.leg-container {
    background-color: white;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 15px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.leg-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.leg-header h5 {
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
}

.form-group label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 5px;
}



.flightlog {
    padding: 0.375rem 0.75rem;
    background-color: #f8f9fa;
    border-radius: 0.25rem;
    color: #495057;
}

.timepicker, .datepicker {
    background-color: white;
}

.input-group-text {
    background-color: #f8f9fa;
}

.btn-outline-secondary {
    border-color: #6c757d;
    color: #6c757d;
}

.btn-outline-secondary:hover {
    background-color: #6c757d;
    color: white;
}

.btn-primary {
    background-color: #3498db;
    border-color: #3498db;
}

.btn-primary:hover {
    background-color: #2980b9;
    border-color: #2980b9;
}

.btn-success {
    background-color: #28a745;
    border-color: #28a745;
}

.btn-danger {
    background-color: #dc3545;
    border-color: #dc3545;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .leg-container .row > div {
        margin-bottom: 15px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .form-actions button {
        width: 100%;
        margin-bottom: 10px;
    }
}.wb-toggle {
    cursor: pointer;
    color: #0d6efd;
    font-size: 0.9rem;
}.svg-inline--fa {
    display: var(--fa-display, inline-block);
    height: 1em;
    overflow: visible;
    vertical-align: -.125em;
}
.w{
	
	    align-content: end;

}
</style>
<script>
// Function to add a new leg
function addLeg() {
    // Find how many legs currently exist
    const legCount = $('.leg-container').length + 1;
    if(legCount>=6){swal('Leg count reached to its limit'); return false;}
    // Create the new leg HTML with W&B section
    const newLegHtml = `
    <div class="leg-container" id="legContainer${legCount}">
        <div class="row" id="legRow${legCount}">
            <div class="col-md-2">
                <div class="form-group">
                    <label class="col-md-12"> Leg ${legCount} </label>
                    <div class="col-md-12">
                        <select class="form-control ltype" id="drpLegType${legCount}" name="drpLegType${legCount}">
                            <option value="-1">Select</option>
                            <option value="1">Part 91</option>
                            <option value="2">Part 135</option>
                            <option value="32">Training</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label for="" class="col-md-12"> From </label>
                    <div class="col-md-12">
                        <input type="text" class="form-control tfrom" id="txFrom${legCount}" name="txFrom${legCount}" value="">
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label for="" class="col-md-12"> To </label>
                    <div class="col-md-12">
                        <input type="text" class="form-control tTo" id="txTo${legCount}" name="txTo${legCount}" value="">
                    </div>
                </div>
            </div>
            <div class="col-md-1">
                <div class="form-group">
                    <label for="" class="col-md-12"> Out </label>
                    <input type="text" class="form-control time" id="tmOut${legCount}" value="" name="tmOut${legCount}" onchange="fnTimeDiff(${legCount})">
                </div>
            </div>
            <div class="col-md-1">
                <div class="form-group">
                    <label for="" class="col-md-12"> In </label>
                    <input type="text" class="form-control time" id="tmIn${legCount}" name="tmIn${legCount}" value="" onchange="fnTimeDiff(${legCount})">
                </div>
            </div>
            <div class="nextday" style="width: 8%;align-content: end;">
                <div class="form-group">
                    <label class="next-day-checkbox">
                        <input type="checkbox" id="chNDay${legCount}" name="chNDay${legCount}" style="margin-top: 10px" onchange="fnTimeDiff(${legCount})"> 
                        <label style="font-size:12px">Landed Next Day</label>
                    </label>
                </div>                                       
            </div>
            <div class="col-md-1">
                <div class="form-group">
                    <label for="" class="col-md-12"> Block </label>
                    <div class="col-md-12">
                        <input type="text" class="form-control tblock" id="txBlock${legCount}" name="txBlock${legCount}" readonly="">
                    </div>
                </div>
            </div>
            <div class="">
                <div class="form-group">
                    <label for="" class="col-md-12"> </label>
					<span class="wb-toggle" onclick="toggleWBSection(${legCount})">
                            <img class="enter"  style="margin-right:10px;" width="30px;" src="<?site_url();?>/assets/weight.svg" alt=" flight log weight" />
                        </span>
						
                    ${legCount === 1 ? 
                      '<button type="button" class="btn btn-outline-primary" onclick="addLeg()">+</button>' : 
                      '<button type="button" class="btn btn-outline-danger" onclick="removeLeg(' + legCount + ')">-</button>'}
					  
                </div>
            </div>
            <div class="col-md-1">
                <div class="form-group">
                    <label>&nbsp;</label>
                    <div>
                        
                    </div>
                </div>
            </div> 
        </div>
        <div class="row" style="margin-bottom: 15px; display: none;" id="wbLeg${legCount}">
            <div class="col-md-12">
                <div class="card">
                    <div class="col-md-12 section-header">
                        <h5>Weight &amp; Balance Details (Leg ${legCount})</h5>
                    </div>
                    <div id="collapseWB${legCount}" class="collapse" style="display: none;">
                        <div class="card-body">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-2 w">
                                        <div class="form-group">
                                            <label>MTOW</label>
                                            <input type="number" class="form-control" id="maxTakeoffWeight${legCount}" name="maxTakeoffWeight${legCount}">
                                        </div>
                                    </div>
                                    <div class="col-md-2 w">
                                        <div class="form-group">
                                            <label>ACTUAL WT</label>
                                            <input type="number" class="form-control" id="actualTakeoffWeight${legCount}" name="actualTakeoffWeight${legCount}">
                                        </div>
                                    </div>
                                    <div class="col-md-2 w">
                                        <div class="form-group">
                                            <label>FWD CG LIMIT</label>
                                            <input type="number" step="0.01" class="form-control" id="cgForwardLimit${legCount}" name="cgForwardLimit${legCount}">
                                        </div>
                                    </div>
                                    <div class="col-md-2 w">
                                        <div class="form-group">
                                            <label>AFT CG LIMIT</label>
                                            <input type="number" step="0.01" class="form-control" id="cgAftLimit${legCount}" name="cgAftLimit${legCount}">
                                        </div>
                                    </div>
                                    <div class="col-md-2 w">
                                        <div class="form-group">
                                            <label>ACTUAL CG</label>
                                            <input type="number" step="0.01" class="form-control" id="actualCgLocation${legCount}" name="actualCgLocation${legCount}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>`;
    
    // Append the new leg to the container
    if (legCount === 1) {
        $('#legsContainer').append(newLegHtml);
    } else {
        $('.leg-container:last').after(newLegHtml);
    }
         updateTotalCycles();
    // Update the + button on Leg 1 to be a - button if we're adding Leg 2
    /* if (legCount === 2) {
        $('#legRow1 .btn-outline-primary').replaceWith('<button type="button" class="btn btn-outline-danger" onclick="removeLeg(1)">-</button>');
    } */
    
    // Initialize any plugins or handlers for the new elements
    initializeTimeInputs();
}
function initializeTimeInputs() {
	$("input.time").mask("99:99");
    // Initialize any time picker plugins for new time inputs
    // Example if using a timepicker plugin:
    // $('.time').timepicker({...});
}


// Function to remove a leg and its weight section
function removeLeg(legNumber) {
    // Remove the leg container (which contains both the leg and its W&B section)
    $('#legContainer' + legNumber).remove();
    
    // Renumber all remaining legs
    renumberLegs();
	     updateTotalCycles();
}

// Function to renumber legs after deletion

function updateTotalCycles() {
    var count = $('.leg-container').length;
    $('#txTotalCycles').val(count);
}

function renumberLegs() {
    let legIndex = 1;
    $('.leg-container').each(function() {
        const $container = $(this);
        const oldNum = this.id.replace('legContainer', '');
        
        if (legIndex != oldNum) {
            // Update all IDs and references in this leg
            $container.find('*').each(function() {
                $.each(this.attributes, function() {
                    if (this.name === 'id' || this.name === 'name' || this.name === 'for') {
                        this.value = this.value.replace(new RegExp(oldNum + '$'), legIndex);
                    }
                    if (this.name === 'onchange' || this.name === 'onclick') {
                        this.value = this.value.replace(new RegExp('\\(?' + oldNum + '\\)?'), '(' + legIndex + ')');
                    }
                });
            });
            
            // Update the leg label
            $container.find('.row:first label:first').text(`Leg ${legIndex}`);
            
            // Update the W&B section title
            $container.find('h5').text(`Weight & Balance Details (Leg ${legIndex})`);
            
            // Update the container ID
            this.id = `legContainer${legIndex}`;
        }
        
        // Update the button - show + only on last leg, - on others
     /*    if (legIndex === 1 && $('.leg-container').length > 1) {
            $container.find('.btn-outline-primary').replaceWith('<button type="button" class="btn btn-outline-danger" onclick="removeLeg(' + legIndex + ')">-</button>');
        } else if (legIndex === $('.leg-container').length) {
            $container.find('.btn-outline-danger').replaceWith('<button type="button" class="btn btn-outline-primary" onclick="addLeg()">+</button>');
        } */
        
        legIndex++;
    });
}

// Initialize with Leg 1 when the page loads
$(document).ready(function() {
   // addLeg(); // This will add Leg 1 by default
});

</script>
<Style>
.wb-toggle{
	    vertical-align: bottom;
    margin-left: 5px;
}
@media ((min-width: 768px)) {
    .leg-container .col-md-2,
    .leg-container .col-md-1,
    .leg-container .nextday {
        padding-left: 5px !important;
        padding-right: 5px !important;
    }
    
    .leg-container .form-group label {
        font-size: 12px;
    }
    
    .leg-container .form-control {
        padding: 5px 8px;
        font-size: 12px;
    }
    
    .leg-container .btn {
        padding: 5px 8px;
        font-size: 12px;
    }
    
    .next-day-checkbox label {
        font-size: 10px !important;
    }
    
    .wb-toggle {
        font-size: 12px;
    }
    
    /* Adjust the width of columns on smaller screens */
    .leg-container .col-md-2 {
        width: 16.666%;
        max-width: 16.666%;
    }
    
    .leg-container .col-md-1 {
        width: 8.333%;
        max-width: 8.333%;
    }
    
    .nextday {
        width: 10% !important;
    }
}
/* Chrome, Safari, Edge, Opera */
input[name^="maxTakeoffWeight"]::-webkit-inner-spin-button,
input[name^="maxTakeoffWeight"]::-webkit-outer-spin-button,
input[name^="actualTakeoffWeight"]::-webkit-inner-spin-button,
input[name^="actualTakeoffWeight"]::-webkit-outer-spin-button,
input[name^="cgForwardLimit"]::-webkit-inner-spin-button,
input[name^="cgForwardLimit"]::-webkit-outer-spin-button,
input[name^="cgAftLimit"]::-webkit-inner-spin-button,
input[name^="cgAftLimit"]::-webkit-outer-spin-button,
input[name^="actualCgLocation"]::-webkit-inner-spin-button,
input[name^="actualCgLocation"]::-webkit-outer-spin-button
 {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[name^="maxTakeoffWeight"],input[name^="actualTakeoffWeight"],
input[name^="cgForwardLimit"],input[name^="cgAftLimit"],input[name^="actualCgLocation"] {
  -moz-appearance: textfield;
}
.highlight-focus {
    box-shadow: 0 0 8px 2px #0d6efd; /* Bootstrap primary blue */
    border-color: #0d6efd;
    transition: box-shadow 0.3s ease-in-out;
}
</style>
<script>
function validateMaintTimes() {
    const startEl = document.getElementById('txStartMaint');
    const endEl   = document.getElementById('txEndMaint');

    const start = parseFloat(startEl.value);
    const end   = parseFloat(endEl.value);

    // Start Maint is required
    if (isNaN(start) || start <= 0) {
        swal('Start Maint is required and must be greater than zero.');
        startEl.focus();
        return false;
    }

    // End Maint is required
    if (isNaN(end) || end <= 0) {
        swal('End Maint is required and must be greater than zero.');
        endEl.focus();
        return false;
    }

    // End Maint must be greater than Start Maint
    if (end <= start) {
        swal('End Maint must be greater than Start Maint.');
        endEl.focus();
        return false;
    }

    return true;
}
</script>
