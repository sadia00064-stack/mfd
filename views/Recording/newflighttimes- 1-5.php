<?php 
    $pilot=$cpos=$airc = $dep=$arriv=$leaving=$_schid='';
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
		$draft_details=json_decode($draft_data, true);
		//var_dump($draft_details); die;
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
    
    <div class="modal-dialog modal-centered" role="document" style="max-width: 400px;">
        <div class="modal-content text-center">
            <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label"></span><span class="os-icon os-icon-close"></span></button>
            <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
                <!-- <h4 class="onboarding-title">
                    Flight Verification                    
                </h4> -->
                
                <div class="row" style="font-size: 20px; margin-bottom: 12px">
                    <div class="col-md-1"></div> 
                    <div class="col-md-8" style="text-align: left;">Check currency</div> 
                    <div class="col-md-2"> <i class="fa fa-check rcheck" id="faCurrency"></i> </div> 
                </div>
                <div class="row" style="font-size: 20px; margin-bottom: 12px">
                    <div class="col-md-1"></div> 
                    <div class="col-md-8" style="text-align: left;">Check training/quals</div> 
                    <div class="col-md-2"> <i class="fa fa-check rcheck" id="faQuals"></i> </div> 
                </div>
                <div class="row" style="font-size: 20px; margin-bottom: 12px">
                    <div class="col-md-1"></div> 
                    <div class="col-md-8" style="text-align: left;">Check limits</div> 
                    <div class="col-md-2"> <i class="fa fa-check rcheck" id="faLimits"></i> </div> 
                </div>
                <div class="row" style="font-size: 20px; margin-bottom: 12px">
                    <div class="col-md-1"></div> 
                    <div class="col-md-8" style="text-align: left;">Check maintenance</div> 
                    <div class="col-md-2"> <i class="fa fa-check rcheck rsuccess"></i> </div> 
                </div>
				  <div class="row" style="font-size: 20px; margin-bottom: 12px">
                    <div class="col-md-1"></div> 
                    <div class="col-md-8" style="text-align: left;">Schedule conflict</div> 
                    <div class="col-md-2"> <i class="fa fa-check rcheck rsuccess" id="faAvailable"></i> </div> 
                </div>
                <div class="row" style="font-size: 20px; margin-top: 40px">
                    <div class="col-md-1"></div> 
                    <div class="col-md-5">
                        <button type="button" data-dismiss="modal" class="btn btn-outline-success full-width" onclick="SaveLeg()">OK</button>
                    </div> 
                    <div class="col-md-5">
                        <button type="button" data-dismiss="modal" class="btn btn-outline-danger full-width">Cancel</button>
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


                    <table id="tbCurrency" style="width: 100%">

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
      <div class="row" id="dvweight">
                      <div class="col-md-4">
                          <div class="form-group row">
                              <label class="col-md-4"> Maximum Takeoff Weight </label>
                              <div class="col-md-8">
                                  <input type="number"    class="form-control"  onchange="fn_Diff(1)"  id="txMaxTakeoffW" name="txMaxTakeoffW"     />

								 
								  
								  </div>
                          </div>

                      </div>
                      <div class="col-md-4">

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Actual Takeoff Weight</label>

                              <div class="col-md-8">
                                  <input type="number"    class="form-control" id="txActualTakeoffW" name="txActualTakeoffW"   />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-4" >

                          <div class="form-group row">
                              <label for="" class="col-md-4"> C.G. Forward Limit  </label>

                              <div class="col-md-8">
                                  <input type="text" class="form-control" id="txtCGFwd" name="txtCGFwd" />
                              </div>
                          </div>
                      </div>
					     <div class="col-md-4">

                          <div class="form-group row">
                              <label for="" class="col-md-4">C.G. Aft Limit</label>

                              <div class="col-md-8">
                                  <input type="text"   class="form-control" id="txtCGAft" name="txtCGAft"   />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-4" >

                          <div class="form-group row">
                              <label for="" class="col-md-4"> Actual C.G. Location</label>

                              <div class="col-md-8">
                                  <input type="text" class="form-control" id="txtCGAct" name="txtCGAct" />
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
                <div class="row">
				
                      <div class="col-md-2">
                          <div class="form-group">
                              <label class="col-md-12"> Leg 1 </label>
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
                                  <input type="text" class="form-control tfrom" id="txFrom1" name="txFrom1" value="<?=$dep;?>" />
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
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Out </label>

                             
              <input type="text" class="form-control time" id="tmOut1" value='<?=$tLeaving;?>' name="tmOut1" onchange="fnTimeDiff(1)" />
                              
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> In </label>

                              
    <input type="text" class="form-control time" id="tmIn1" name="tmIn1" value='<?=$tArrival;?>'  onchange="fnTimeDiff(1)" />
                                  <!---<input type="checkbox" id="chNDay1" name="chNDay1" style="margin-top: 10px" onchange="fnTimeDiff(1)" /> <label style="font-size:12px">Landed Next Day</label>--->
                            
                          </div>
                      </div>
					   <div class="nextday" style="width: 8%;align-content: end;">

                   <div class="form-group">
                        <label class="next-day-checkbox">
                          <input type="checkbox" id="chNDay1" name="chNDay1" style="margin-top: 10px" onchange="fnTimeDiff(1)" /> <label style="font-size:12px">Landed Next Day</label>
                        </label>
                    </div>                                       
                      </div>
					  
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Block </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tblock" id="txBlock1" name="txBlock1" readonly />
                              </div>
                          </div>
                      </div><div class="col-md-1">

                          <div class="form-group">
						   <label for="" class="col-md-12">  </label>
                                <button type="button" class="btn btn-outline-primary" onclick="addLeg()">+</button>
                          </div>
                      </div>
					  <div class="col-md-1">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div>
                            <span class="wb-toggle" onclick="toggleWBSection(1)">
                                <svg class="svg-inline--fa fa-weight-hanging" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="weight-hanging" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M224 96a32 32 0 1 1 64 0 32 32 0 1 1 -64 0zm122.5 32c3.5-10 5.5-20.8 5.5-32c0-53-43-96-96-96s-96 43-96 96c0 11.2 1.9 22 5.5 32H120c-22 0-41.2 15-46.6 36.4l-72 288c-3.6 14.3-.4 29.5 8.7 41.2S33.2 512 48 512H464c14.8 0 28.7-6.8 37.8-18.5s12.3-26.8 8.7-41.2l-72-288C433.2 143 414 128 392 128H346.5z"></path></svg><!-- <i class="fas fa-weight-hanging"></i> Font Awesome fontawesome.com --> W&amp;B
                            </span>
                        </div>
                    </div>
                </div> 
				
                </div>
    <!-- Weight and Balance Section for Leg 1 -->
    <div class="row" style="margin-bottom: 15px; display: none;" id="wbLeg1">
        <div class="col-md-12">
            <div class="card">
             
				<div class="col-md-12 section-header">
                            <h5>Weight & Balance Details (Leg 1)</h5>
                        </div>
						
                <div id="collapseWB1" class="collapse">
                    <div class="card-body">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>Maximum Takeoff Weight</label>
                                    <input type="number" class="form-control" id="maxTakeoffWeight1" name="maxTakeoffWeight1">
                                </div>
                            </div>
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>Actual Takeoff Weight</label>
                                    <input type="number" class="form-control" id="actualTakeoffWeight1" name="actualTakeoffWeight1">
                                </div>
                            </div>
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>C.G. Forward Limit</label>
                                    <input type="number" step="0.01" class="form-control" id="cgForwardLimit1" name="cgForwardLimit1">
                                </div>
                            </div>
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>C.G. Aft Limit</label>
                                    <input type="number" step="0.01" class="form-control" id="cgAftLimit1" name="cgAftLimit1">
                                </div>
                            </div>
							
							<div class="col-md-2 w">
                                <div class="form-group">
                                    <label>Actual C.G. Location</label>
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

                <div class="row" id="dvLeg2" style="display: none">
                      <div class="col-md-2">
                          <div class="form-group">
                              <label class="col-md-12"> Leg 2 </label>
                              <div class="col-md-12">
                                  <select class="form-control ltype" id="drpLegType2" name="drpLegType2">
                                      <?php echo $LegTypes ?>
                                  </select>
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> From </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tfrom" id="txFrom2" name="txFrom2" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> To </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tTo" id="txTo2" name="txTo2" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Out </label>

                            
                                  <input type="text" class="form-control time" id="tmOut2" name="tmOut2" onchange="fnTimeDiff(2)" />
                            
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> In </label>

                             
                                  <input type="text" class="form-control time" id="tmIn2" name="tmIn2" onchange="fnTimeDiff(2)" />
                                  <!---<input type="checkbox" id="chNDay2" name="chNDay2" style="margin-top: 10px" onchange="fnTimeDiff(2)" /> <label style="font-size:12px">Landed Next Day</label>--->
                             
                          </div>
                      </div>
					  
		   <div class="nextday" style="width: 8%;align-content: end;">

                   <div class="form-group">
                        <label class="next-day-checkbox">
                         <input type="checkbox" id="chNDay2" name="chNDay2" style="margin-top: 10px" onchange="fnTimeDiff(2)" /> <label style="font-size:12px">Landed Next Day</label>
                        </label>
                    </div>                                       
                      </div>
					  
					  
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Block </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tblock" id="txBlock2" name="txBlock2" readonly />
                              </div>
                          </div>
                      </div>
					  <div class="col-md-1">
  <label for="" class="col-md-12">  </label>
                          <div class="form-group">
                                <button type="button" class="btn btn-outline-danger" onclick="deleteLeg(2)">-</button>
                          </div>
                      </div>
					  
					  <div class="col-md-1">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div>
                            <span class="wb-toggle" onclick="toggleWBSection(2)">
                                <svg class="svg-inline--fa fa-weight-hanging" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="weight-hanging" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M224 96a32 32 0 1 1 64 0 32 32 0 1 1 -64 0zm122.5 32c3.5-10 5.5-20.8 5.5-32c0-53-43-96-96-96s-96 43-96 96c0 11.2 1.9 22 5.5 32H120c-22 0-41.2 15-46.6 36.4l-72 288c-3.6 14.3-.4 29.5 8.7 41.2S33.2 512 48 512H464c14.8 0 28.7-6.8 37.8-18.5s12.3-26.8 8.7-41.2l-72-288C433.2 143 414 128 392 128H346.5z"></path></svg><!-- <i class="fas fa-weight-hanging"></i> Font Awesome fontawesome.com --> W&amp;B
                            </span>
                        </div>
                    </div>
                </div>
				
				
                </div>
				
				<div class="row" style="margin-bottom: 15px; display: none;" id="wbLeg2">
        <div class="col-md-12"> 
            <div class="card">
                	<div class="col-md-12 section-header">
                            <h5>Weight & Balance Details (Leg 1)</h5>
                        </div>
                <div id="collapseWB1" class="collapse" style="display: block;">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2 w ">
                                <div class="form-group">
                                    <label>Maximum Takeoff Weight</label>
                                    <input type="number" class="form-control" id="maxTakeoffWeight2" name="maxTakeoffWeight2">
                                </div>
                            </div>
                            <div class="col-md-2 w ">
                                <div class="form-group">
                                    <label>Actual Takeoff Weight</label>
                                    <input type="number" class="form-control" id="actualTakeoffWeight2" name="actualTakeoffWeight2">
                                </div>
                            </div>
                            <div class="col-md-2 w ">
                                <div class="form-group">
                                    <label>C.G. Forward Limit</label>
                                    <input type="number" step="0.01" class="form-control" id="cgForwardLimit2" name="cgForwardLimit2">
                                </div>
                            </div>
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>C.G. Aft Limit</label>
                                    <input type="number" step="0.01" class="form-control" id="cgAftLimit2" name="cgAftLimit2">
                                </div>
                            </div>
							
							<div class="col-md-2 w">
                                <div class="form-group">
                                    <label>Actual C.G. Location</label>
                                    <input type="number" step="0.01" class="form-control" id="actualCgLocation2" name="actualCgLocation2">
                                </div>
                            </div>
							
							
                        </div>
                       
                    </div>
                </div>
            </div>
        </div>
    </div>
	

                <div class="row" id="dvLeg3" style="display: none">
                      <div class="col-md-2">
                          <div class="form-group">
                              <label class="col-md-12"> Leg 3 </label>
                              <div class="col-md-12">
                                  <select class="form-control ltype" id="drpLegType3" name="drpLegType3">
                                      <?php echo $LegTypes ?>
                                  </select>
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> From </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tfrom" id="txFrom3" name="txFrom3" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> To </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tTo" id="txTo3" name="txTo3" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Out </label>

                             
                                  <input type="text" class="form-control time" id="tmOut3" name="tmOut3" onchange="fnTimeDiff(3)" />
                            
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> In </label>

                            
                                  <input type="text" class="form-control time" id="tmIn3" name="tmIn3" onchange="fnTimeDiff(3)" />
                                 
                            
                          </div>
                      </div>
					  
					  <div class="nextday" style="width: 8%;align-content: end;">

                   <div class="form-group">
                        <label class="next-day-checkbox">
                          <input type="checkbox" id="chNDay3" name="chNDay3" style="margin-top: 10px" onchange="fnTimeDiff(3)" /> <label style="font-size:12px">Landed Next Day</label>
                        </label>
                    </div>                                       
                      </div>
					  
					  
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Block </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tblock" id="txBlock3" name="txBlock3" readonly />
                              </div>
                          </div>
                      </div><div class="col-md-1">
 <label for="" class="col-md-12">  </label>
                          <div class="form-group">
                                <button type="button" class="btn btn-outline-danger" onclick="deleteLeg(3)">-</button>
                          </div>
                      </div>
					  <div class="col-md-1">
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div>
                            <span class="wb-toggle" onclick="toggleWBSection(3)">
                                <svg class="svg-inline--fa fa-weight-hanging" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="weight-hanging" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg=""><path fill="currentColor" d="M224 96a32 32 0 1 1 64 0 32 32 0 1 1 -64 0zm122.5 32c3.5-10 5.5-20.8 5.5-32c0-53-43-96-96-96s-96 43-96 96c0 11.2 1.9 22 5.5 32H120c-22 0-41.2 15-46.6 36.4l-72 288c-3.6 14.3-.4 29.5 8.7 41.2S33.2 512 48 512H464c14.8 0 28.7-6.8 37.8-18.5s12.3-26.8 8.7-41.2l-72-288C433.2 143 414 128 392 128H346.5z"></path></svg><!-- <i class="fas fa-weight-hanging"></i> Font Awesome fontawesome.com --> W&amp;B
                            </span>
                        </div>
                    </div>
                </div>
				
                </div>
				
				
    <!-- Weight and Balance Section for Leg 1 -->
    <div class="row" style="margin-bottom: 15px; display: none;" id="wbLeg3">
        <div class="col-md-12">
            <div class="card">
             
				<div class="col-md-12 section-header">
                            <h5>Weight & Balance Details (Leg 3)</h5>
                        </div>
						
                <div id="collapseWB1" class="collapse">
                    <div class="card-body">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>Maximum Takeoff Weight</label>
                                    <input type="number" class="form-control" id="maxTakeoffWeight3" name="maxTakeoffWeight3">
                                </div>
                            </div>
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>Actual Takeoff Weight</label>
                                    <input type="number" class="form-control" id="actualTakeoffWeight3" name="actualTakeoffWeight3">
                                </div>
                            </div>
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>C.G. Forward Limit</label>
                                    <input type="number" step="0.01" class="form-control" id="cgForwardLimit3" name="cgForwardLimit3">
                                </div>
                            </div>
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>C.G. Aft Limit</label>
                                    <input type="number" step="0.01" class="form-control" id="cgAftLimit3" name="cgAftLimit3">
                                </div>
                            </div>
							
							<div class="col-md-2 w">
                                <div class="form-group">
                                    <label>Actual C.G. Location</label>
                                    <input type="number" step="0.01" class="form-control" id="actualCgLocation3" name="actualCgLocation3">
                                </div>
                            </div>
							
							
                        </div>
                       
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

                <div class="row" id="dvLeg4" style="display: none">
                      <div class="col-md-2">
                          <div class="form-group">
                              <label class="col-md-12"> Leg 4 </label>
                              <div class="col-md-12">
                                  <select class="form-control ltype" id="drpLegType4" name="drpLegType4">
                                      <?php echo $LegTypes ?>
                                  </select>
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> From </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tfrom" id="txFrom4" name="txFrom4" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> To </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tTo" id="txTo4" name="txTo4" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Out </label>

                             
                                  <input type="text" class="form-control time" id="tmOut4" name="tmOut4" onchange="fnTimeDiff(4)" />
                           
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> In </label>

                            
                                  <input type="text" class="form-control time" id="tmIn4" name="tmIn4" onchange="fnTimeDiff(4)" />
                                  
                            
                          </div>
                      </div>
					  	  <div class="nextday" style="width: 8%;align-content: end;">

                   <div class="form-group">
                        <label class="next-day-checkbox">
                         <input type="checkbox" id="chNDay4" name="chNDay4" style="margin-top: 10px" onchange="fnTimeDiff(4)" /> <label style="font-size:12px">Landed Next Day</label>
                        </label>
                    </div>                                       
                      </div>
					  
					  
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Block </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tblock" id="txBlock4" name="txBlock4" readonly />
                              </div>
                          </div>
                      </div>
					  <div class="col-md-1">
 <label for="" class="col-md-12">  </label>
                          <div class="form-group">
                                <button type="button" class="btn btn-outline-danger" onclick="deleteLeg(4)">-</button>
                          </div>
                      </div>
                </div>

    <!-- Weight and Balance Section for Leg 1 -->
    <div class="row" style="margin-bottom: 15px; display: none;" id="wbLeg3">
        <div class="col-md-12">
            <div class="card">
             
				<div class="col-md-12 section-header">
                            <h5>Weight & Balance Details (Leg 4)</h5>
                        </div>
						
                <div id="collapseWB1" class="collapse">
                    <div class="card-body">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>Maximum Takeoff Weight</label>
                                    <input type="number" class="form-control" id="maxTakeoffWeight4" name="maxTakeoffWeight4">
                                </div>
                            </div>
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>Actual Takeoff Weight</label>
                                    <input type="number" class="form-control" id="actualTakeoffWeight4" name="actualTakeoffWeight4">
                                </div>
                            </div>
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>C.G. Forward Limit</label>
                                    <input type="number" step="0.01" class="form-control" id="cgForwardLimit4" name="cgForwardLimit4">
                                </div>
                            </div>
                            <div class="col-md-2 w">
                                <div class="form-group">
                                    <label>C.G. Aft Limit</label>
                                    <input type="number" step="0.01" class="form-control" id="cgAftLimit4" name="cgAftLimit4">
                                </div>
                            </div>
							
							<div class="col-md-2 w">
                                <div class="form-group">
                                    <label>Actual C.G. Location</label>
                                    <input type="number" step="0.01" class="form-control" id="actualCgLocation4" name="actualCgLocation4">
                                </div>
                            </div>
							
							
                        </div>
                       
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
                <div class="row" id="dvLeg5" style="display: none">
                      <div class="col-md-2">
                          <div class="form-group">
                              <label class="col-md-12"> Leg 5 </label>
                              <div class="col-md-12">
                                  <select class="form-control ltype" id="drpLegType5" name="drpLegType5">
                                      <?php echo $LegTypes ?>
                                  </select>
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> From </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tfrom" id="txFrom5" name="txFrom5" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> To </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tTo" id="txTo5" name="txTo5" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Out </label>

                             
                                  <input type="text" class="form-control time" id="tmOut5" name="tmOut5" onchange="fnTimeDiff(5)" />
                              
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> In </label>

                             
                                  <input type="text" class="form-control time" id="tmIn5" name="tmIn5" onchange="fnTimeDiff(5)" />
                                 
                          </div>
                      </div>
					  	  <div class="nextday" style="width: 8%;align-content: end;">

                   <div class="form-group">
                        <label class="next-day-checkbox">
                         <input type="checkbox" id="chNDay5" name="chNDay5" style="margin-top: 10px" onchange="fnTimeDiff(5)" /> <label style="font-size:12px">Landed Next Day</label>
                        </label>
                    </div>                                       
                      </div>
					  
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Block </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tblock" id="txBlock5" name="txBlock5" readonly />
                              </div>
                          </div>
                      </div>
					  <div class="col-md-1">
 <label for="" class="col-md-12">  </label>
                          <div class="form-group">
                                <button type="button" class="btn btn-outline-danger" onclick="deleteLeg(5)">-</button>
                          </div>
                      </div>
                </div>

                <div class="row" id="dvLeg6" style="display: none">
                      <div class="col-md-2">
                          <div class="form-group">
                              <label class="col-md-12"> Leg 6 </label>
                              <div class="col-md-12">
                                  <select class="form-control ltype" id="drpLegType6" name="drpLegType6">
                                      <?php echo $LegTypes ?>
                                  </select>
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> From </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tfrom" id="txFrom6" name="txFrom6" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> To </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tTo" id="txTo6" name="txTo6" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Out </label>

                              
                                  <input type="text" class="form-control time" id="tmOut6" name="tmOut6" onchange="fnTimeDiff(6)" />
                              
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> In </label>

                           
                                  <input type="text" class="form-control time" id="tmIn6" name="tmIn6" onchange="fnTimeDiff(6)" />
                                
                          </div>
                      </div>
					  	  <div class="nextday" style="width: 8%;align-content: end;">

                   <div class="form-group">
                        <label class="next-day-checkbox">
                         <input type="checkbox" id="chNDay6" name="chNDay6" style="margin-top: 10px" onchange="fnTimeDiff(6)" /> <label style="font-size:12px">Landed Next Day</label>
                        </label>
                    </div>                                       
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Block </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tblock" id="txBlock6" name="txBlock6" readonly />
                              </div>
                          </div>
                      </div>
					  <div class="col-md-1">
 <label for="" class="col-md-12">  </label>
                          <div class="form-group">
                                <button type="button" class="btn btn-outline-danger" onclick="deleteLeg(6)">-</button>
                          </div>
                      </div>
                </div>
               
			   <!---->
			    <div class="row" id="dvLeg7" style="display: none">
                      <div class="col-md-2">
                          <div class="form-group">
                              <label class="col-md-12"> Leg 7 </label>
                              <div class="col-md-12">
                                  <select class="form-control ltype" id="drpLegType7" name="drpLegType7">
                                      <?php echo $LegTypes ?>
                                  </select>
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> From </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tfrom" id="txFrom7" name="txFrom7" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> To </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tTo" id="txTo7" name="txTo7" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Out </label>

                            
                                  <input type="text" class="form-control time" id="tmOut7" name="tmOut7" onchange="fnTimeDiff(7)" />
                            
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> In </label>

                              
                                  <input type="text" class="form-control time" id="tmIn7" name="tmIn7" onchange="fnTimeDiff(7)" />
                                
                          </div>
                      </div>
					  	  <div class="nextday" style="width: 8%;align-content: end;">

                   <div class="form-group">
                        <label class="next-day-checkbox">
                         <input type="checkbox" id="chNDay7" name="chNDay7" style="margin-top: 10px" onchange="fnTimeDiff(7)" /> <label style="font-size:12px">Landed Next Day</label>
                        </label>
                    </div>                                       
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Block </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tblock" id="txBlock7" name="txBlock7" readonly />
                              </div>
                          </div>
                      </div>
					  <div class="col-md-1">
 <label for="" class="col-md-12">  </label>
                          <div class="form-group">
                                <button type="button" class="btn btn-outline-danger" onclick="deleteLeg(7)">-</button>
                          </div>
                      </div>
                </div>
               
			   <!-- LEG 8-->
			     <div class="row" id="dvLeg8" style="display: none">
                      <div class="col-md-2">
                          <div class="form-group">
                              <label class="col-md-12"> Leg 8 </label>
                              <div class="col-md-12">
                                  <select class="form-control ltype" id="drpLegType8" name="drpLegType8">
                                      <?php echo $LegTypes ?>
                                  </select>
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> From </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tfrom" id="txFrom8" name="txFrom8" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> To </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tTo" id="txTo8" name="txTo8" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Out </label>

                             
                                  <input type="text" class="form-control time" id="tmOut8" name="tmOut8" onchange="fnTimeDiff(8)" />
                            
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> In </label>

                             
                                  <input type="text" class="form-control time" id="tmIn8" name="tmIn8" onchange="fnTimeDiff(8)" />
                                 
                          </div>
                      </div>
					  	  <div class="nextday" style="width: 8%;align-content: end;">

                   <div class="form-group">
                        <label class="next-day-checkbox">
                         <input type="checkbox" id="chNDay8" name="chNDay8" style="margin-top: 10px" onchange="fnTimeDiff(8)" /> <label style="font-size:12px">Landed Next Day</label>
                        </label>
                    </div>                                       
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Block </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tblock" id="txBlock8" name="txBlock8" readonly />
                              </div>
                          </div>
                      </div>
					  <div class="col-md-1">
 <label for="" class="col-md-12">  </label>
                          <div class="form-group">
                                <button type="button" class="btn btn-outline-danger" onclick="deleteLeg(8)">-</button>
                          </div>
                      </div>
                </div>
                  
			   	   <!--LEG 9---->
			     <div class="row" id="dvLeg9" style="display: none">
                      <div class="col-md-2">
                          <div class="form-group">
                              <label class="col-md-12"> Leg 9 </label>
                              <div class="col-md-12">
                                  <select class="form-control ltype" id="drpLegType9" name="drpLegType9">
                                      <?php echo $LegTypes ?>
                                  </select>
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> From </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tfrom" id="txFrom9" name="txFrom9" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> To </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tTo" id="txTo9" name="txTo9" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Out </label>

                             
                                  <input type="text" class="form-control time" id="tmOut9" name="tmOut9" onchange="fnTimeDiff(9)" />
                             
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> In </label>

                             
                                  <input type="text" class="form-control time" id="tmIn9" name="tmIn9" onchange="fnTimeDiff(9)" />
                                
                          </div>
                      </div>
					  	  <div class="nextday" style="width: 8%;align-content: end;">

                   <div class="form-group">
                        <label class="next-day-checkbox">
                         <input type="checkbox" id="chNDay9" name="chNDay9" style="margin-top: 10px" onchange="fnTimeDiff(9)" /> <label style="font-size:12px">Landed Next Day</label>
                        </label>
                    </div>                                       
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Block </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tblock" id="txBlock9" name="txBlock9" readonly />
                              </div>
                          </div>
                      </div>
					  <div class="col-md-1">
 <label for="" class="col-md-12">  </label>
                          <div class="form-group">
                                <button type="button" class="btn btn-outline-danger" onclick="deleteLeg(9)">-</button>
                          </div>
                      </div>
                </div>
               
			   <!------Leg 10---->
                 <div class="row" id="dvLeg10" style="display: none">
                      <div class="col-md-2">
                          <div class="form-group">
                              <label class="col-md-12"> Leg 10 </label>
                              <div class="col-md-12">
                                  <select class="form-control ltype" id="drpLegType10" name="drpLegType10">
                                      <?php echo $LegTypes ?>
                                  </select>
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> From </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tfrom" id="txFrom10" name="txFrom10" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-2">

                          <div class="form-group">
                              <label for="" class="col-md-12"> To </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tTo" id="txTo10" name="txTo10" />
                              </div>
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Out </label>

                            
                                  <input type="text" class="form-control time" id="tmOut10" name="tmOut10" onchange="fnTimeDiff(10)" />
                            
                          </div>
                      </div>
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> In </label>

                             
                                  <input type="text" class="form-control time" id="tmIn10" name="tmIn10" onchange="fnTimeDiff(10)" />
                                 
                          </div>
                      </div>
					  	  <div class="nextday" style="width: 8%;align-content: end;">

                   <div class="form-group">
                        <label class="next-day-checkbox">
                         <input type="checkbox" id="chNDay10" name="chNDay10" style="margin-top: 10px" onchange="fnTimeDiff(10)" /> <label style="font-size:12px">Landed Next Day</label>
                        </label>
                    </div>                                       
                      </div>
					  
                      <div class="col-md-1">

                          <div class="form-group">
                              <label for="" class="col-md-12"> Block </label>

                              <div class="col-md-12">
                                  <input type="text" class="form-control tblock" id="txBlock10" name="txBlock10" readonly />
                              </div>
                          </div>
                      </div>
					  <div class="col-md-1">
 <label for="" class="col-md-12">  </label>
                          <div class="form-group">
                                <button type="button" class="btn btn-outline-danger" onclick="deleteLeg(10)">-</button>
                          </div>
                      </div>
                </div>
               
			   <!----->
			   <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                              <label for="" class="col-md-12"> Total Cycles </label>

                              <div class="col-md-12">
                                  <input type="number" class="form-control tblock" id="txTotalCycles" name="txTotalCycles" value="1" />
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
                                  <textarea class="form-control" id="txNotes" name="txNotes" rows="5"></textarea>
                              </div>
                          </div>

                      </div>
                    
                </div>
            </div>
                
         
				<div class="d-flex justify-content-center pt-3">
  <? if($_schid!='') { ?> <input type="button" value="Update as Draft" class="bluebtn btn-outline-info mr-2" id="btnSaveDraft"><? } ?>
  <input type="button" value="Save Flight Log" class="bluebtn btn-outline-info" onclick="VerifyLeg()">
</div>
                    
        </form>
    </div>
</div>

<script>
///
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
	
	<? if($draft==1){ ?>
	const parsedLegs = JSON.parse('<?=$draft_data?>');

for (let i = 1; i <= 10; i++) {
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
}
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
	
    $(document).ready(function () {
		
		    // Save Draft button click handler
    
			$('body').on('click', '#btnSaveDraft', function(){
        // Collect all form data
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
        $("input.time").mask("99:99");
		  $("#txEndMaint").mask("99999.9");
		   $("#txStartMaint").mask("99999.9");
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

        //Set values 
        // $pilot=$cpos=$airc
        var pl = '<?php echo $pilot ?>';
        var cpos = '<?php echo $cpos ?>';
        var airc = '<?php echo $airc ?>';
        if(pl != '')
        {
            $('.drpPilot').val(pl).trigger('change');
        }
        if(cpos != '')
        {
            $('.drCrewPosition').val(cpos).trigger('change');
        }
        if(airc != '')
        {
            $('#drpAircraft').val(airc).trigger('change');
        }
    
    });
    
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
        if(sIT === '' || sOT === '')
        {
            $('#txtACTT').val('');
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
    function addLeg()
    {
        //dvLeg2
        if(cleg == 10)
        {
            return; 
        }
        cleg++;
        $('#txTotalCycles').val(cleg);
        $('#dvLeg'+cleg).show();
    }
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
            swal('Please input at least one pilot and the crew position');
            return; 
        }
        
        //Curencies 
        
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
        //        if(moment($('#dtInTime').val()) > moment())
        //        {
        //            swal('In time should not be a future date');
        //            return; 
        //        }
                
        //        if(moment($('#dtOutTime').val()) > moment($('#dtInTime').val())  )
        //        {
        //            swal('Out time must be before in time');
        //            return; 
        //        }
        
        //Verification for first leg type and colleague
        
        if($('#drpLegType1 :selected').val() === '-1')
        {
            swal('Please select a leg type');
            return; 
        }
        
        if($('#txFrom1').val() === '' || $('#txTo1').val() === '')
        {
            swal('Please input From/To airports');
            return; 
        }
         
        
        /* if($('#txBlock1').val() === '')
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
            url: '<?php echo base_url(); ?>Recording/SaveNewLeg',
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

					return;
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
                        $('#faQuals').css("background-color", res.Medical == true? '#8BC34A': '#E91E63' );
                        $('#faCurrency').css("background-color", res.Currency == true? '#8BC34A': '#E91E63' );
                        $('#faLimits').css("background-color", res.Check == true? '#8BC34A': '#E91E63' );
						
						if(res.hourlimit == false)
						 $('#faLimits').css("background-color", '#E91E63' );
						 var avail = JSON.parse(response);
						
						   $('#faAvailable').css("background-color", avail[1].available == true? '#8BC34A': '#E91E63' );
						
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
 $(document).ready(function () {
 
	   <?  if($leaving!=''){?>  
    $('input.single-daterange4').data('daterangepicker').setStartDate('<?=$leaving?>');
	   <? } ?>
	      
});
$(document).ready(function () {
    let scheduleFlightId = '<?=$_schid;?>'; // Replace with dynamic ID if needed
if(scheduleFlightId!=''){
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
    });
}
});

function showLegs(legs) {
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
}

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
function toggleWBSection(legNumber) {
    const wbSection = document.getElementById('wbLeg' + legNumber);
    const collapseContent = document.getElementById('collapseWB' + legNumber);
    
    if (wbSection.style.display === 'none') {
        wbSection.style.display = 'flex';
        collapseContent.style.display = 'block'; // Show content
    } else {
        wbSection.style.display = 'none';
        collapseContent.style.display = 'none'; // Hide content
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
