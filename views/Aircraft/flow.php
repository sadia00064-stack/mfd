<style> 

 
.full-width{
    width: 100% 
}
.btn-link{
    font-size: 12px
}
.flow{
	
	
	margin:0px 100px;
}
</style>

<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
    <div class="element-header">Aircraft </div>
    
	<div class="row">
	<div class="col-sm-6">
   <div style="padding-top: 10px; padding-bottom: 20px">
		<input type="button" value="Add Flight" class="btn btn-outline-info" style="display: block; width:50%; background:white;" onclick="location.href = 'https://www.myflightdata.com/Recording/NewFlightTimes';">
		</div>
		</div>
		<div class="col-sm-6">
		<div style="padding-top: 10px; padding-bottom: 20px">
		<input type="button" value="Add Duty" class="btn btn-outline-info" style="display: block; width:50%; background:white;" onclick="location.href = 'https://www.myflightdata.com/Recording/DutyTimes';" >
	</div>
    </div>
   </div>
   
   <div class="row">
  <div class="col-md-12">
    <div class="thumbnail">
      
        <img src="https://www.myflightdata.com/assets/img/aircraftflow.png" alt="Pilot flow" class="flow" div="">
  </div>
  
  
	</div>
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
                    <div class="col-md-8" style="text-align: left;">Pilot Currency</div> 
                    <div class="col-md-2"> <i class="fa fa-check rcheck" id="faCurrency"></i> </div> 
                </div>
                <div class="row" style="font-size: 20px; margin-bottom: 12px">
                    <div class="col-md-1"></div> 
                    <div class="col-md-8" style="text-align: left;">Pilot Quals</div> 
                    <div class="col-md-2"> <i class="fa fa-check rcheck" id="faQuals"></i> </div> 
                </div>
                <div class="row" style="font-size: 20px; margin-bottom: 12px">
                    <div class="col-md-1"></div> 
                    <div class="col-md-8" style="text-align: left;">Exceeded one/more Flight Time Limits</div> 
                    <div class="col-md-2"> <i class="fa fa-check rcheck" id="faLimits"></i> </div> 
                </div>
                <div class="row" style="font-size: 20px; margin-bottom: 12px">
                    <div class="col-md-1"></div> 
                    <div class="col-md-8" style="text-align: left;">Aircraft Maintenance</div> 
                    <div class="col-md-2"> <i class="fa fa-check rcheck rsuccess"></i> </div> 
                </div>
				  <div class="row" style="font-size: 20px; margin-bottom: 12px">
                    <div class="col-md-1"></div> 
                    <div class="col-md-8" style="text-align: left;">Available</div> 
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

<script src="https://www.myflightdata.com/assets/js/bootstrap-datetimepicker.js"></script>
<link rel="stylesheet" href="https://www.myflightdata.com/assets/css/home/bootstrap-datetimepicker.min.css">
                <!--------------------
                        END - Color Scheme Toggler
                        -------------------->
                    </div>
					
					
    </div>