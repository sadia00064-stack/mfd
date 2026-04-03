<?php
    $mftype = $mfreq = $mdue = $mcomment = '';
    if(isset($PilotMedical))
    {
        $mftype = $PilotMedical->frequencytype;
        $mfreq = $PilotMedical->frequency;
        $mdue = $PilotMedical->due;
        if($mdue == '0000-00-00 00:00:00')
        {
            $mdue = date('m-d-Y');
        }
        $mcomment = $PilotMedical->comment;

    }

?>
<style>
    .full-width{
        width:100%;
    }
    .form-desc{
        border-bottom: 0px;
        padding-bottom: 0.3rem;
        margin-bottom: 0px;
    }
    fieldset{
        margin-top: 0px;
    }
    .checklist-label{
        width: 300px; font-weight: bold
    }
    .checklist-label2{
        width: 500px;
    }
    legend {
        font-weight: bold;
    }

    .dvSection{
        border: 1px solid #047bf8;
        padding: 10px;
        margin-bottom: 30px
    }
    .lblHeading{
        font-weight: bold;
        font-size: 20px;
        margin-bottom: 20px;
    }
</style>
	<script src="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.js"></script>
			
<div class="element-wrapper">
    <div class="element-actions">
        <a class="btn btn-primary btn-sm white"  href="<?php echo base_url(); ?>/MyAccount/Pilots"><i class="os-icon os-icon-arrow-left5"></i><span>Back to List</span></a>
    </div>
    <div class="element-header">
        Edit Pilot
    </div>
    <div class="element-box">

        <?php echo form_open_multipart('MyAccount/SaveEditPilot','id="frmEditPilot"');?>
        <form method="post" action="" id="frmEditPilot" name="frmEditPilot" style='padding-bottom: 40px' enctype="form/multipart">
            <input type='hidden' id='txPilotID' name='txPilotID' />
            <input type='hidden' id='hdnFile' name='hdnFile' value="<?php echo $Pilot->pilotfile ?>" />

			
			            <div class="dvSection">
                <!-- <legend> <span>Employement Details</span></legend> -->
                <label class="lblHeading">Account Information</label><br />
                <div class="row">
                   <div class="col-md-6">

                        <div class="form-group row">
                            <label for="" class="col-md-4"> Username <span class="text-danger" style="display:none;">*</span> </label>
							<div class="col-md-8">
                            <input type="text" class="form-control" id="username" name="username" disabled
                                value="<?php echo $PilotLogin["username"];?>"/>
                        </div>
                        </div>
                    </div>
					
					
					   <div class="col-md-6">

                        <div class="form-group row">
                            <label for="" class="col-md-4"> Pilot Email</label>
                           <div class="col-md-8">
							   <input type="text" class="form-control" id="txPilotEmail" name="txPilotEmail"
                                value="<?php echo $Pilot->email; ?>"/>
                        </div>
                        </div>
                    </div>
					    
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> New Password </label>
                            <div class="col-md-8">
                                <input type="password" class="form-control" id="txPassword" name="txPassword" value="<?php echo $PilotLogin["password"];?>" />
                            </div>

                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Retype Password </label>
                            <div class="col-md-8">
                                <input type="password" class="form-control" id="txRetype" name="txRetype" value="<?php echo $PilotLogin["password"];?>" />
                            </div>
                        </div>
                    </div>
                
                </div>

              
            </div>

            <div class="dvSection">
                <!-- <legend> <span>Employement Details</span></legend> -->
                <label class="lblHeading">Employment Information</label><br />
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for=""> First Name <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txFirstName" name="txFirstName"
                                value="<?php echo $Pilot->firstname; ?>" />
                        </div>

                    </div>
                    <div class="col-md-4">

                        <div class="form-group">
                            <label for=""> Last Name <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txLastName" name="txLastName"
                                value="<?php echo $Pilot->lastname; ?>"/>
                        </div>
                    </div>
					
					       <div class="col-md-4">

                        <div class="form-group">
                            <label for=""> Employee ID</label>
                            <input type="text" class="form-control" id="employee_id" name="employee_id"
                                value="<?php echo $Pilot->employee_id; ?>"/>
                        </div>
                    </div>
					
                         <div class="col-md-4">

                        <div class="form-group">
                            <label for=""> Address</label>
                            <input type="text" class="form-control" id="address" name="address"
                                value="<?php echo $Pilot->address; ?>"/>
                        </div>
                    </div>
					
					        <div class="col-md-4">

                        <div class="form-group">
                            <label for=""> City</label>
                            <input type="text" class="form-control" id="city" name="city"
                                value="<?php echo $Pilot->city; ?>"/>
                        </div>
                    </div>
            
                    <div class="col-md-4">

                        <div class="form-group">
                            <label for=""> State</label>
                            <input type="text" class="form-control" id="state" name="state"
                                value="<?php echo $Pilot->state; ?>"/>
                        </div>
                    </div>
                    <div class="col-md-4">

                        <div class="form-group">
                            <label for=""> Zip Code</label>
                            <input type="text" class="form-control" id="zip" name="zip"
                                value="<?php echo $Pilot->zip; ?>"/>
                        </div>
                    </div>
             
					
	
								 <div class="col-md-4">

                    <div class="form-group">
                        <label for="">Department  <span class="text-danger" style="display:none;">*</span> </label>
                        <input type="text" class="form-control" id="txDepartment" name="txDepartment"  value="<?php echo $Pilot->dep; ?>"/>
                    </div>
                </div>
				
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for=""> Hire Date </label>
                            <input type="text" class="form-control single-daterange-new1" id="dtHireDate" name="dtHireDate" />
                        </div>
                    </div>
                    <div class="col-md-4" style="display:none;">
                        <div class="form-group">
                            <label for=""> Document </label>
                            <input type="file" id="flPilot" name="flPilot" class="form-control" />
                        </div>
                    </div>
                    <div class="col-md-4" id="dvFile">
                        <div class="form-group">
                            <br />
                            <a href="<?php echo base_url().'assets/uploads/'.$Pilot->pilotfile ?>" download>Download File (<?php echo $Pilot->pilotfile ?>)</a>
                        </div>
                    </div>
                </div>

            </div>


            <div class="dvSection">
                <p>
                  <label class="lblHeading">Pre-Signup Details</label>
                (optional)                </p>
                <div class="form-desc">
                  <p>You may create a starting point for the pilot's flight time limits and total time. Enter the Commercial flight time flown prior to
the Hire Date, or enter '0' zeros if none. </p>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for=""> Total Flight Time Prior to Sign Up <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="number" class="form-control" id="txTTPrior" name="txTTPrior"
                                value="<?php echo $Pilot->totalhourspriortosignup; ?>"/>
                        </div>

                    </div>
                    <div class="col-md-4">

                        <div class="form-group">
                            <label for=""> Total Rest Periods for Previous 2 Months <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="number" class="form-control" id="txTR2Months" name="txTR2Months"
                                value="<?php echo $Pilot->totalrest2monthsprior; ?>"/>
                        </div>
                    </div>
                    <div class="col-md-4">

                        <div class="form-group">
                            <label for=""> Total Hours Flown in previous 12 Months <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="number" class="form-control" id="txHF12Months" name="txHF12Months"
                                value="<?php echo $Pilot->totalhours12monthsprior; ?>"/>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for=""> Total Hours Flown in previous 2 consecutive  quarters (6 Months) <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="number" class="form-control" id="txHF6Months" name="txHF6Months"
                                value="<?php echo $Pilot->totalhours6monthsprior; ?>"/>
                        </div>

                    </div>
                    <div class="col-md-4">

                        <div class="form-group">
                            <label for="" style=""> Total Hours Flown in previous quarter <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="number" class="form-control" id="txHF3Months" name="txHF3Months"
                                value="<?php echo $Pilot->totalhours3monthsprior; ?>"/>
                        </div>
                    </div>
                    <div class="col-md-4">
                    </div>
                </div>
            </div>


            <div class="dvSection">
                <label class="lblHeading">Pilot New Hire Records </label>
                <span style="margin-left: 40px">
                    <a href="<?php echo base_url().'assets/adminfiles/'.$AdminFiles->pilot_details ?>">Download Form</a>
                <span>
                <div class="help-div">
			<a href="#" class="help" data-toggle="modal" data-target="#pilot_new_records" >?</a></div>
			
				<div class="row">
					<div class="col-md-4">

                        <div class="form-group"> 
                            <label for=""> File Name<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex="3" class="form-control " id="fileName2" name="fileName2">

                        </div>
                    </div>
					
					
					<div class="col-md-4">

                        <div class="form-group"> 
                            <label for=""> Due Date<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex="3" class="form-control single-daterange-new" id="dueDate2" name="dueDate2">

                        </div>
                    </div>
					
					<div class="col-md-12">
					
				
						<div class="col-md-4">

                        <div class="form-group"> 
                            <label for=""> Notes<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex="3" class="form-control" id="notes2" name="notes2">

                        </div>
                    </div>
			    <div class="">
                        
<div id="dZUpload2" class="dropzone">
      <div class="dz-default dz-message">Drop Files here to upload.</div>
</div>
       </div><br>
	   <input id="btnsubmit2" type="button" value="Process Files" class="btn btn-outline-info" style="display: block; margin: 0 auto;">
             
            
				</div>
				</div>
				
						
				<!-------------------->
				   <div class="row">
                    <div class="col-md-12">
                             <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbDirectories2" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                              <!---  <th></th>--->
                             
                                <th>File Name</th>
                             <th>Notes</th>
                                <th>Due Date</th>
                           
                                
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
						</div>
						</div>
						<!-------------------->
              
			  
				<div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="checklist-label"> Certificate </label>
                            <input type = "checkbox" id="chk_cert_com" name="chk_cert_com" <?php echo $PilotCheckList->chk_cert_com == true ? 'checked' : '' ?> /> Commercial &nbsp;&nbsp;
                            <input type = "checkbox" id="chk_cert_atp" name="chk_cert_atp" <?php echo $PilotCheckList->chk_cert_atp == true ? 'checked' : '' ?> /> ATP &nbsp;&nbsp;
                            <input type = "checkbox" id="chk_cert_fli" name="chk_cert_fli" <?php echo $PilotCheckList->chk_cert_fli == true ? 'checked' : '' ?> /> Flight Instructor
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="checklist-label"> Qualifications Audit (resume or form) </label>
                            <input type = "checkbox" id="chk_qual_audit" name="chk_qual_audit" <?php echo $PilotCheckList->chk_qual_audit == true ? 'checked' : '' ?> /> Completed, on file PBO
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="checklist-label">Proof of Initial Drug Test (not results)</label>
                            <input type = "checkbox" id="chk_proof_drug" name="chk_proof_drug" <?php echo $PilotCheckList->chk_proof_drug == true ? 'checked' : '' ?> /> Completed, on file PBO
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label  class="checklist-label"> Type Ratings </label>
                            <input type="text" class="form-control" id="type_rating" name="type_rating"
                                value="<?php echo $Pilot->type_rating; ?>"/>
                        </div>
                    </div>
                </div>

            </div>



            <div class="dvSection">
                <label class="lblHeading">Initial New Hire Training</label>
                <span style="margin-left: 40px">
                    <a href="<?php echo base_url().'assets/adminfiles/'.$AdminFiles->initial_hire ?>">Training Forms</a>
                <span>
				<div class="help-div">
			<a href="#" class="help" data-toggle="modal" data-target="#initial_new_hire">?</a></div>
			
				<div class="row">
				
				<div class="col-md-4">
					
                        <div class="form-group"> 
                            <label for=""> File Name<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex="3" class="form-control " id="fileName1" name="fileName1">

                        </div>
                    </div>
					
					
					<div class="col-md-4">

                        <div class="form-group"> 
                            <label for=""> Due Date<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex="3" class="form-control single-daterange-new" id="dueDate1" name="dueDate1">

                        </div>
                    </div>
					
					<div class="col-md-12">
					
				
						<div class="col-md-4">

                        <div class="form-group"> 
                            <label for=""> Notes<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex="3" class="form-control" id="notes1" name="notes1">

                        </div>
                    </div>
			    
			<div class="row">
                <div class="col-md-12">
                    <div class="">
                        
<div id="dZUpload1" class="dropzone">
      <div class="dz-default dz-message">Drop Files here to upload.</div>
</div>
       </div><br>
	   <input id="btnsubmit1" type="button" value="Process Files" class="btn btn-outline-info" style="display: block; margin: 0 auto;">
             
                </div>
            </div>
            
		
				</div>
				</div>
				
				<!-------------------->
				   <div class="row">
                    <div class="col-md-12">
                             <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbDirectories1" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                              <!---  <th></th>--->
                             
                                <th>File Name</th>
                           
                             <th>Notes</th>
                                <th>Due Date</th>
                                
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
						</div>
						</div>
						<!-------------------->
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="checklist-label"> Basic Indoc </label>
                            <input type = "checkbox" id="ck_basic_indoc" name="ck_basic_indoc" <?php echo $PilotCheckList->ck_basic_indoc == true ? 'checked' : '' ?> /> On file at PBO
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="checklist-label"> Initial Ground </label>
                            <input type = "checkbox" id="ck_initial_ground" name="ck_initial_ground" <?php echo $PilotCheckList->ck_initial_ground == true ? 'checked' : '' ?> /> On file at PBO
                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="checklist-label"> Initial Flight </label>
                            <input type = "checkbox" id="ck_initial_flight" name="ck_initial_flight" <?php echo $PilotCheckList->ck_initial_flight == true ? 'checked' : '' ?> /> On file at PBO
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="checklist-label"> HAMZAT </label>
                            <input type = "checkbox" id="ck_hamzat" name="ck_hamzat" <?php echo $PilotCheckList->ck_hamzat == true ? 'checked' : '' ?> /> On file at PBO
                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="checklist-label"> Drug & Alcohol </label>
                            <input type = "checkbox" id="ck_drug" name="ck_drug" <?php echo $PilotCheckList->ck_drug == true ? 'checked' : '' ?> /> On file at PBO
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="checklist-label"> Security </label>
                            <input type = "checkbox" id="ck_security" name="ck_security" <?php echo $PilotCheckList->ck_security == true ? 'checked' : '' ?> /> On file at PBO
                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="checklist-label"> Ground Instructor </label>
                            <input type = "checkbox" id="ck_ground_ins" name="ck_ground_ins" <?php echo $PilotCheckList->ck_ground_ins == true ? 'checked' : '' ?> /> On file at PBO
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="checklist-label"> Flight Instructor </label>
                            <input type = "checkbox" id="ck_flight_ins" name="ck_flight_ins" <?php echo $PilotCheckList->ck_flight_ins == true ? 'checked' : '' ?> /> On file at PBO
                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="checklist-label"> Check Pilot </label>
                            <input type = "checkbox" id="ck_check_pilot" name="ck_check_pilot" <?php echo $PilotCheckList->ck_check_pilot == true ? 'checked' : '' ?> /> On file at PBO
                        </div>

                    </div>
                </div>

            </div>

			<!----->
			<div class="dvSection">
			<label class="lblHeading">PRD</label>
				<div class="row">
				<div class="col-md-12">
			 
<p>Part 119 certificate holders must use the Pilot Records Database (PRD) to check a pilot's complete performance history before hiring. See <a href="https://www.faa.gov/documentLibrary/media/Advisory_Circular/AC_120-68J.pdf" target="_blank">AC 120-68JM</a> for guidance.  </p>    <br />
  <a href="https://www.faa.gov/regulations_policies/pilot_records_database" target="_blank">FAA Pilot Records Database (PRD) </a> <br /> 
   </p>
<p>&nbsp; </p>
			</div>
				</div>
			</div>
			<!---->
            <div class="dvSection">
                <label class="lblHeading">Management</label>
				<div class="help-div">
			<a href="#" class="help" data-toggle="modal" data-target="#management">?</a></div>
				
				<div class="row">
				
				
				<div class="col-md-4">
					
                        <div class="form-group"> 
                            <label for=""> File Name<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex="3" class="form-control " id="fileName3" name="fileName3">

                        </div>
                    </div>
					
					
					<div class="col-md-4">

                        <div class="form-group"> 
                            <label for=""> Due Date<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex="3" class="form-control single-daterange-new" id="dueDate3" name="dueDate3">

                        </div>
                    </div>
					
					<div class="col-md-12">
					
				
						<div class="col-md-4">

                        <div class="form-group"> 
                            <label for=""> Notes<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex="3" class="form-control" id="notes3" name="notes3">

                        </div>
                    </div>
				<div class="">
                        
<div id="dZUpload3" class="dropzone">
      <div class="dz-default dz-message">Drop Files here to upload.</div>
</div>
       </div><br>
	   <input id="btnsubmit3" type="button" value="Process Files" class="btn btn-outline-info" style="display: block; margin: 0 auto;">
             
            
				</div>
				</div>
				
						
				<!-------------------->
				   <div class="row">
                    <div class="col-md-12">
                             <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbDirectories3" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                              <!---  <th></th>--->
                             
                                <th>File Name</th>
                             <th>Notes</th>
                                <th>Due Date</th>
                           
                                
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
						</div>
						</div><br><Br>
						<!-------------------->
              
			  
			  
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="checklist-label2">
                                <a href="<?php echo base_url().'assets/adminfiles/'.$AdminFiles->dir_of_safety ?>">Director of Safety Qualifications Forms</a>
                            </label>
                            <input type = "checkbox" id="ck_dir_of_safety" name="ck_dir_of_safety" <?php echo $PilotCheckList->ck_dir_of_safety == true ? 'checked' : '' ?> />
                            On file at PBO
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="checklist-label2">
                                <a href="<?php echo base_url().'assets/adminfiles/'.$AdminFiles->dir_of_operations ?>">Director of Operations Qualifications Forms</a>
                            </label>
                            <input type = "checkbox" id="ck_dir_of_operations" name="ck_dir_of_operations" <?php echo $PilotCheckList->ck_dir_of_operations == true ? 'checked' : '' ?> />
                            On file at PBO
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="checklist-label2">
                                <a href="<?php echo base_url().'assets/adminfiles/'.$AdminFiles->chief_pilot ?>">Chief Pilot Qualifications Forms</a>
                            </label>
                            <input type = "checkbox" id="ck_chief_pilot" name="ck_chief_pilot" <?php echo $PilotCheckList->ck_chief_pilot == true ? 'checked' : '' ?> />
                            On file at PBO
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="checklist-label2">
                                <a href="<?php echo base_url().'assets/adminfiles/'.$AdminFiles->dir_of_maintenance ?>">Director of Maintenance Qualifications Forms</a>
                            </label>
                            <input type = "checkbox" id="ck_dir_of_maint" name="ck_dir_of_maint" <?php echo $PilotCheckList->ck_dir_of_maint == true ? 'checked' : '' ?> />
                            On file at PBO
                        </div>
                    </div>

                </div>
            </div>


            <div class="dvSection">
                <label class="lblHeading">Recurrent Training and Qualifications</label>
				
				<div class="help-div">
			<a href="#" class="help" data-toggle="modal" data-target="#recurrent_training">?</a></div>
			
				<div class="row">
				<div class="col-md-4">
					
                        <div class="form-group"> 
                            <label for=""> File Name<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex="3" class="form-control " id="fileName4" name="fileName4">

                        </div>
                    </div>
					
					
					<div class="col-md-4">

                        <div class="form-group"> 
                            <label for=""> Due Date<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex="3" class="form-control single-daterange-new" id="dueDate4" name="dueDate4">

                        </div>
                    </div>
					
					<div class="col-md-12">
					
				
						<div class="col-md-4">

                        <div class="form-group"> 
                            <label for=""> Notes<span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" tabindex="3" class="form-control" id="notes4" name="notes4">

                        </div>
                    </div>
			    <div class="">
                        
<div id="dZUpload4" class="dropzone">
      <div class="dz-default dz-message">Drop Files here to upload.</div>
</div>
       </div><br>
	   <input id="btnsubmit4" type="button" value="Process Files" class="btn btn-outline-info" style="display: block; margin: 0 auto;">
             
            
				</div>
				</div>
				
						
				<!-------------------->
				   <div class="row">
                    <div class="col-md-12">
                             <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbDirectories4" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                              <!---  <th></th>--->
                             
                                <th>File Name</th>
                                <th>Notes</th>
                                <th>Due Date</th>
                           
                                
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
						</div>
						</div>
						<!-------------------->
              
			  
			  
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="checklist-label2">
                                <a href="<?php echo base_url().'assets/adminfiles/'.$AdminFiles->pil_duty_assignment ?>">Pilot Duty Assignment</a>
                            </label>
                            <input type = "checkbox" id="ck_pilot_duty" name="ck_pilot_duty" <?php echo $PilotCheckList->ck_pilot_duty == true ? 'checked' : '' ?> />
                            On file at PBO
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="checklist-label2">
                                <a href="<?php echo base_url().'assets/adminfiles/'.$AdminFiles->rec_training ?>">Recurrent Training</a>
                            </label>
                            <input type = "checkbox" id="ck_rec_training" name="ck_rec_training" <?php echo $PilotCheckList->ck_rec_training == true ? 'checked' : '' ?> />
                            On file at PBO
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="checklist-label2">
                                <a href="<?php echo base_url().'assets/adminfiles/'.$AdminFiles->rec_checking ?>">Recurrent Checking (.293/.297/.299)</a>
                            </label>
                            <input type = "checkbox" id="ck_rec_checking" name="ck_rec_checking" <?php echo $PilotCheckList->ck_rec_checking == true ? 'checked' : '' ?> />
                            On file at PBO
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="checklist-label2">
                                <a href="<?php echo base_url().'assets/adminfiles/'.$AdminFiles->flight_instructor ?>">Flight Instructor/Check Pilot</a>
                            </label>
                            <input type = "checkbox" id="ck_flight_ins_check" name="ck_flight_ins_check" <?php echo $PilotCheckList->ck_flight_ins_check == true ? 'checked' : '' ?> />
                            On file at PBO
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="checklist-label2">
                                <a href="<?php echo base_url().'assets/adminfiles/'.$AdminFiles->hamzat ?>">HAZMAT</a>
                            </label>
                            <input type = "checkbox" id="ck_maint_hamzat" name="ck_maint_hamzat" <?php echo $PilotCheckList->ck_maint_hamzat == true ? 'checked' : '' ?> />
                            On file at PBO
                        </div>
                    </div>
                </div>

            </div>

            <div class="dvSection">
                <label class="lblHeading">Pilot Medical</label>
                <div class="form-desc">
                    <p>
                        IT IS THE RESPONSIBILITY OF THE PILOT TO COMPLETE AN FAA MEDICAL AND PROVIDE THE NECESSARY INFORMATION TO THE COMPANY BEFORE THE 20TH DAY OF THE DUE MONTH. IF BY THE 20TH DAY OF THE DUE MONTH THE EXAMINATION IS NOT COMPLETED CREWMEMBERS MUST INFORM THEIR CHIEF PILOT.
                        ALSO REMEMBER AFTER A PILOT RECEIVES HIS MEDICAL, HE MUST ENTER THE INFORMATION INTO myFLIGHTDATA. IF YOU HAVE ANY QUESTIONS PLEASE CONTACT YOUR CHIEF PILOT.
                    </p>
                </div>
                <div class="row">
                    <div class="col-md-6" style="display:none;">
                        <label for="">Frequency Type</label>
                        <fieldset>
                            <input type="radio"  value="Calender" name="rdFreqType"  <?php echo $mftype == 'Date'?'checked':''; ?>  /> Calender Month &nbsp;&nbsp;&nbsp;
                            <input type="radio"  value="NextDue" name="rdFreqType" <?php echo $mftype == 'Due Date'?'checked':''; ?>  /> Next Due Date
                        </fieldset>
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label for="" style="   "> Frequency</label>
                        <select id="medFrequecyType" name="medFrequecyType" class="form-control">
                            <?php echo $MedicalFrequency ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="" style="   "> Last Complied With  </label>
                        <input type="text" class="form-control single-daterange4" id="dtMDuedate" name="dtMDuedate" />
                    </div>

                <div class="col-md-6">
                        <label for="" style=" "> Comments </label>
                        <input type="text" class="form-control" id="txComments" name="txComments" value="<?php echo $mcomment ?>" />
                    </div>
                </div>
            </div>


            <div class="dvSection">
                <label class="lblHeading">Flight Time Limits:</label>
				<div class="help-div">
			<a href="#"  class="help" data-toggle="modal" data-target="#flight_time">?</a></div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <fieldset>
                                <input type="radio"  value="1" name="rdFlightType" /> Use PART 135 Scheduled Limits  <br /> <br />
                                <input type="radio"  value="2" name="rdFlightType"  /> Use PART 135 Non Scheduled Limits <br /> <br />
                                <input type="radio"  value="3" name="rdFlightType" /> User Defined  <br /> <br />
                            </fieldset>
                        </div>
                    </div>
                </div>
                <div class="row" id="dvFlightLimit" style="display: none">
                    <div class="col-md-12">
                        <div class="table-responsive" style="font-size:11px">
                            <table id="tbFlightLimits" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px; margin-bottom: 35px;">
                                <thead class="theader" style="background-color: #1977cc;color: white;">
                                    <tr>
                                        <th>Limit Type</th>
                                        <th>Frequency Type</th>
                                        <th>Frequency</th>
                                        <th>Limits</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="row" id="dvCustomLimit" style="display: none">
                    <div class="col-md-12">

                        <table id="tbCustomLimit" style="width: 100%">
                            <tr class="row">
                                <td class="col-md-4">
                                    <div class="form-group">
                                        <label for=""> Frequency Type</label>
                                        <select class="form-control txCFtype" id="txCFtype" name="txCFtype" value="-type" data-dt="-id">
                                            <option value="Years">Years</option>
                                            <option value="Months">Months</option>
                                            <option value="Quarters">Quarters</option>
                                            <option value="Days">Days</option>
                                            <option value="Hours">Hours</option>
                                        </select>
                                    </div>

                                </td>
                                <td class="col-md-4">

                                    <div class="form-group">
                                        <label for=""> Frequency </label>
                                        <input type="number" class="form-control txCFreq" id="txCFreq" value="-11" />
                                    </div>
                                </td>
                                <td class="col-md-4">

                                    <div class="form-group">
                                        <label for=""> Limit(Hrs.)</label>
                                        <input type="number" class="form-control txLimit" id="txLimit" value="-100" />
                                    </div>
                                </td>
                            </tr>
                        </table>
                        <table id="tbHiddenLimit" style="width: 100%; display: none">
                            <tr class="row">
                                <input type="hidden" id="hdID" class="hdID" value="-id"/>
                                <td class="col-md-4">
                                    <div class="form-group">
                                        <label for="" > Frequency Type</label>
                                        <select class="form-control txCFtype" id="txCFtype" name="txCFtype" value="-type" data-dt="-id">
                                            <option value="Years">Years</option>
                                            <option value="Months">Months</option>
                                            <option value="Quarters">Quarters</option>
                                            <option value="Days">Days</option>
                                            <option value="Hours">Hours</option>
                                        </select>
                                    </div>

                                </td>
                                <td class="col-md-4">

                                    <div class="form-group">
                                        <label for=""> Frequency </label>
                                        <input type="number" class="form-control txCFreq" id="txCFreq" value="-11" />
                                    </div>
                                </td>
                                <td class="col-md-3">

                                    <div class="form-group">
                                        <label for=""> Limit(Hrs.)</label>
                                        <input type="number" class="form-control txLimit" id="txLimit" value="-100" />
                                    </div>
                                </td>
                                <td class="col-md-1">
                                    <button class="btn btn-outline-danger full-width" type="button" style="margin-top: 27px;" onclick='deleteLimit(-id)' title="Delete Limit">x</button>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <legend><span>Additional Flight Limits</span></legend>
                <div class="row" id="dvAdditionalLimits">
                    <div class="col-md-11">

                        <table id="tbAddionalLimits" style="width: 100%">
                            <tr class="row">
                                <td class="col-md-4">
                                    <div class="form-group">
                                        <label for="" s> Frequency Type</label>
                                        <!--<input type="text" class="form-control txAddFtype" id="txAddFtype" />-->
                                        <select class="form-control" id="txAddFtype" name="txAddFtype" value="-type">
                                            <option value="Years">Years</option>
                                            <option value="Months">Months</option>
                                            <option value="Quarters">Quarters</option>
                                            <option value="Days">Days</option>
                                            <option value="Hours">Hours</option>
                                        </select>
                                    </div>

                                </td>
                                <td class="col-md-4">

                                    <div class="form-group">
                                        <label for=""> Frequency </label>
                                        <input type="number" class="form-control txAddFreq" id="txAddFreq" />
                                    </div>
                                </td>
                                <td class="col-md-4">

                                    <div class="form-group">
                                        <label for=""> Limit(Hrs.)</label>
                                        <input type="number" class="form-control txAddLimit" id="txAddLimit" />
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-1">
                        <button class="btn btn-outline-info full-width" type="button" style="margin-top: 30px;" onclick="addAdditionalLimit()">+</button>
                    </div>
                </div>

            </div>



            <div style="padding-top: 20px">
                <input type="button" value="Update Pilot" class="bluebtn  btn-outline-info" style="display: block; margin: 0 auto;" onclick="UpdatePilot()">
            </div>
        </form>

    </div>
</div>

<!----->


<div class="modal" id="my_modal">
 <div class="modal-dialog modal-centered" role="document" style="max-width: 400px;">
    <div class="modal-content">
      <div class="modal-header">
       <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label"></span><span class="os-icon os-icon-close"></span></button>
          
          <h4 class="modal-title"></h4><input id="dirID" value="" type="hidden"/>
      </div><input id="hdName" value="" type="hidden"/>
    
      <div class="modal-body">
        <p>Are you sure you want to delete it?</p>
        <div class="row" style="font-size: 20px; margin-top: 40px">
                    <div class="col-md-1"></div> 
                    <div class="col-md-5">
                        <button type="button" data-dismiss="modal" class="btn btn-outline-success full-width" onclick="DeleteFile(1,1)">Yes</button>
                    </div> 
                    <div class="col-md-5">
                        <button type="button" data-dismiss="modal" class="btn btn-outline-danger full-width">Cancel</button>
                    </div> 
                </div>
      </div>
      
    </div>
  </div>
</div>
<!-------->
<script type="text/javascript">
    
    var ac_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
    
	  
</script>
<script>
	
	$('#my_modal').on('show.bs.modal', function(e) {
    var id = $(e.relatedTarget).data('id');
    var dir = $(e.relatedTarget).data('dir');
	   $("#hdName").val(id);
	   $("#dirID").val(dir);
		});

	
	Dropzone.autoDiscover = false;
	$(document).ready(function () {
   
   loadDirectories(1);
   loadDirectories(2);
   loadDirectories(3);
   loadDirectories(4);
    $("#dZUpload1").dropzone({
	  paramName: "flFile", 
				url: "<?php echo  base_url() ?>PilotFiles/UploadPilotFile",
				acceptedFiles: ".pdf",
				autoProcessQueue: false,
				uploadMultiple: false,
				parallelUploads: 10,
				maxFiles: 1,
				timeout: 0,
				init: function() {
				var dzClosure = this;
				// for Dropzone to process the queue (instead of default form behavior):
				document.getElementById("btnsubmit1").addEventListener("click", function(e) {
				// Make sure that the form isn't actually being sent.
				e.preventDefault();
				e.stopPropagation();
				// if(checkInput())
              //{
                  
                $('#btnsubmit').attr('disabled',true);
                $('#btnsubmit').val('Processing.....');
                dzClosure.processQueue();
              //}
              
          });

          //send all the form data along with the files:
          this.on("sending", function(data, xhr, formData) {
                formData.append("did","1");
				
			var dueDate=$('#dueDate1').val();
			var fileName1=$('#fileName1').val();
			var notes=$('#notes1').val();
			
              
                formData.append("dueDate",dueDate);
                formData.append("fileName",fileName1);
                formData.append("notes",notes);
				
               // formData.append("dname", $("#drpDirectory :selected").data('drname') );
                xhr.ontimeout = (()=>{
                      console.log('Server Timeout');
                });
          });
        
            this.on("queuecomplete", function (file) {
                
              //  loadFiles($("#drpDirectory :selected").val());
                $('#btnsubmit').attr('disabled',false);
                $('#btnsubmit').val('Process Files');
                this.removeAllFiles();
            });
        },
        success: function (file, response) {
            var imgName = response;
        //    file.previewElement.classList.add("dz-success");
          //  console.log("Successfully uploaded :" + imgName);
			loadDirectories(1);
        },
		
        error: function (file, response) {
          //  file.previewElement.classList.add("dz-error");
        }
    });

	$("#dZUpload2").dropzone({
	  paramName: "flFile", 
	  url: "<?php echo  base_url() ?>PilotFiles/UploadPilotFile",
				acceptedFiles: ".pdf",
				autoProcessQueue: false,
				uploadMultiple: false,
				parallelUploads: 10,
				maxFiles: 1,
				timeout: 0,
				init: function() {
				var dzClosure = this;
				// for Dropzone to process the queue (instead of default form behavior):
				document.getElementById("btnsubmit2").addEventListener("click", function(e) {
				// Make sure that the form isn't actually being sent.
				e.preventDefault();
				e.stopPropagation();
				// if(checkInput())
              //{
                  
                $('#btnsubmit2').attr('disabled',true);
                $('#btnsubmit2').val('Processing.....');
                dzClosure.processQueue();
              //}
              
          });

          //send all the form data along with the files:
          this.on("sending", function(data, xhr, formData) {
			var dueDate=$('#dueDate2').val();
			var fileName1=$('#fileName2').val();
			var notes=$('#notes2').val();
			
                formData.append("did","2");
                formData.append("dueDate",dueDate);
                formData.append("fileName",fileName1);
                formData.append("notes",notes);
            //    formData.append("did","2");
               // formData.append("dname", $("#drpDirectory :selected").data('drname') );
                xhr.ontimeout = (()=>{
                      console.log('Server Timeout');
                });
          });
        
            this.on("queuecomplete", function (file) {
                
              //  loadFiles($("#drpDirectory :selected").val());
                $('#btnsubmit2').attr('disabled',false);
                $('#btnsubmit2').val('Process Files');
                this.removeAllFiles();
            });
        },
        success: function (file, response) {
            var imgName = response;
			loadDirectories(2);
        },
		
        error: function (file, response) {
          //  file.previewElement.classList.add("dz-error");
        }
    });
	
	$("#dZUpload4").dropzone({
	  paramName: "flFile", 
	  url: "<?php echo  base_url() ?>PilotFiles/UploadPilotFile",
				acceptedFiles: ".pdf",
				autoProcessQueue: false,
				uploadMultiple: false,
				parallelUploads: 10,
				maxFiles: 1,
				timeout: 0,
				init: function() {
				var dzClosure = this;
				// for Dropzone to process the queue (instead of default form behavior):
				document.getElementById("btnsubmit4").addEventListener("click", function(e) {
				// Make sure that the form isn't actually being sent.
				e.preventDefault();
				e.stopPropagation();
				// if(checkInput())
              //{
                  
                $('#btnsubmit4').attr('disabled',true);
                $('#btnsubmit4').val('Processing.....');
                dzClosure.processQueue();
              //}
              
          });

          //send all the form data along with the files:
          this.on("sending", function(data, xhr, formData) {
                formData.append("did","4");
				
			var dueDate=$('#dueDate4').val();
			var fileName1=$('#fileName4').val();
			var notes=$('#notes4').val();
			
                formData.append("dueDate",dueDate);
                formData.append("fileName",fileName1);
                formData.append("notes",notes);
               // formData.append("dname", $("#drpDirectory :selected").data('drname') );
                xhr.ontimeout = (()=>{
                      console.log('Server Timeout');
                });
          });
        
            this.on("queuecomplete", function (file) {
                
              //  loadFiles($("#drpDirectory :selected").val());
                $('#btnsubmit4').attr('disabled',false);
                $('#btnsubmit4').val('Process Files');
                this.removeAllFiles();
            });
        },
        success: function (file, response) {
            var imgName = response;
			loadDirectories(4);
        },
		
        error: function (file, response) {
          //  file.previewElement.classList.add("dz-error");
        }
    });
	
	$("#dZUpload3").dropzone({
	  paramName: "flFile", 
	  url: "<?php echo  base_url() ?>PilotFiles/UploadPilotFile",
				acceptedFiles: ".pdf",
				autoProcessQueue: false,
				uploadMultiple: false,
				parallelUploads: 10,
				maxFiles: 1,
				timeout: 0,
				init: function() {
				var dzClosure = this;
				// for Dropzone to process the queue (instead of default form behavior):
				document.getElementById("btnsubmit3").addEventListener("click", function(e) {
				// Make sure that the form isn't actually being sent.
				e.preventDefault();
				e.stopPropagation();
				// if(checkInput())
              //{
                  
                $('#btnsubmit3').attr('disabled',true);
                $('#btnsubmit3').val('Processing.....');
                dzClosure.processQueue();
              //}
              
          });

          //send all the form data along with the files:
          this.on("sending", function(data, xhr, formData) {
                formData.append("did","3");
				
			var dueDate=$('#dueDate3').val();
			var fileName1=$('#fileName3').val();
			var notes=$('#notes3').val();
			
                formData.append("dueDate",dueDate);
                formData.append("fileName",fileName1);
                formData.append("notes",notes);
               
               // formData.append("dname", $("#drpDirectory :selected").data('drname') );
                xhr.ontimeout = (()=>{
                      console.log('Server Timeout');
                });
          });
        
            this.on("queuecomplete", function (file) {
                
              //  loadFiles($("#drpDirectory :selected").val());
                $('#btnsubmit3').attr('disabled',false);
                $('#btnsubmit3').val('Process Files');
                this.removeAllFiles();
            });
        },
        success: function (file, response) {
            var imgName = response;
			loadDirectories(3);
        },
		
        error: function (file, response) {
          //  file.previewElement.classList.add("dz-error");
        }
    });
	
	$("#dZUpload").dropzone({
         url: "<?php echo  base_url() ?>EFB/UploadFile2",
        acceptedFiles: ".pdf",
        autoProcessQueue: true,
        uploadMultiple: false,
        parallelUploads: 10,
        maxFiles: 10,
         timeout: 0,
        success: function (file, response) {
            var imgName = response;
            file.previewElement.classList.add("dz-success");
            console.log("Successfully uploaded :" + imgName);
        },
        error: function (file, response) {
            file.previewElement.classList.add("dz-error");
        }
    });
})

	var actype = '<?php echo $_SESSION['AccountObject']['accounttype'] ?>';
    var valid = '1';
   
   
     function loadDirectories(dir)
    {
        $('#tbDirectories'+dir).DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>PilotFiles/GetFiles_req/"+dir;
       // var lurl = "<?php echo base_url(); ?>EFB/GetDirectoryList_req/1";
        ac_table = $("#tbDirectories"+dir).DataTable({ 
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
			 { data: 'filename',
			 
			 "render":function(data, type, full)
			 {
			 
								 
								 return '<a target="blank" href="<?php echo base_url()?>assets/pilots/'+full['url']+
								  '">'+data+'</a>';
			 }
			 },
			 {data:'notes'},
			 {data:'due'},
			    {
                    data: 'id',
                    "render":function(data)
                    {
                        return '<a class="btn btn-link" data-dir='+dir+' href="#my_modal" data-id='+data+' data-toggle="modal" >Delete</a>'; 
                       // return '<span class="btn btn-link" onclick="DeleteFile('+data+',1)">Delete</span>'; 
                    }
                }
             
            ]

        });
    }
    
	
    function DeleteFile(id,dir)
    {
	id=$("#hdName").val();
	dir=$("#dirID").val();
       // if(confirm('Are you sure you want to delete this file?') == false)
       // {
         //   return; 
        //}
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>PilotFiles/DeleteFile/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response == 'Success')
                {
                    swal('File deleted successfully');
                    //loadFiles($("#drpDirectory :selected").val());
					loadDirectories(dir);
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
	
    var currentLimitType = '<?php echo $Pilot->flighttimelimittype ?>';
    var pilotid = '<?php echo $Pilot->pilotid ?>';
    $(document).ready(function () {
        $('#txPilotID').val('<?php echo $Pilot->pilotid ?>');
        $('input[name=rdFlightType]').change(function() {
            var selected = $("input:radio[name='rdFlightType']:checked").val();
            if(selected>2)
            {
                $('#dvFlightLimit').hide();
                if(currentLimitType == 3)
                {
                    //Get existing limits
                    LoadCustomLimit(3, 3);
                }
                else
                {
                    LoadCustomLimit(3, currentLimitType);
                }
                $('#dvCustomLimit').show();
            }
            else
            {
                $('#dvCustomLimit').hide();
                loadLimitTypeDetails(selected, currentLimitType);
                $('#dvFlightLimit').show();
            }
        });

        $("input[name='rdFlightType'][value='"+currentLimitType+"']").attr("checked", true).trigger('change');

        if('<?php echo $Pilot->pilotfile?>' == '')
        {
            $('#dvFile').hide();
        }

        //Medical
        $('#medFrequecyType').val('<?php echo $mfreq  ?>').trigger('change');
        if('<?php echo $mdue ?>' != ''){
            $('#dtMDuedate').data('daterangepicker').setStartDate(moment('<?php echo $mdue ?>'));
        }
        if('<?php echo $Pilot->datecreated   ?>' != ''){
            $('#dtHireDate').data('daterangepicker').setStartDate(moment('<?php echo $Pilot->datecreated  ?>'));
        }

	});

    function addAdditionalLimit()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return;
        }
        if($('#txAddFtype').val() == '' ||  $('#txAddFreq').val() == '' || $('#txAddLimit').val() == '')
        {
            swal('Please check your input (Frequency type | Frequency | Limit)');
            return;
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/AddAdditionalFlightLimit',
            data: {ftype:$('#txAddFtype').val(), freq:$('#txAddFreq').val(), limit:$('#txAddLimit').val(), pid:pilotid},
            success: function (response) {
                if(response == "Success")
                {
                    swal('Record added successfully')
                    //reload current limit type
                    $("#loaderwrapper").hide();
                    $('input[name="rdFlightType"]').prop('checked', false);
                    $("input[name='rdFlightType'][value='"+currentLimitType+"']").prop('checked', true).trigger('change');
                    $('#txAddFtype').val('');
                    $('#txAddFreq').val('');
                    $('#txAddLimit').val('');
                }
                else
                {
                    swal('Unable to add flight limit, please try again.');
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to add flight limit, please try again');
            }
        });
    }
    function LoadCustomLimit(nlimit, olimit)
    {
        var trhtml = $("#tbHiddenLimit tbody tr:first").html();
        if(nlimit !== olimit)
        {
            $('#tbCustomLimit tbody tr').remove(); //Remove all rows
            nhtml = trhtml.replace("-type","");
            nhtml = nhtml.replace("-11","");
            nhtml = nhtml.replace("-100","");
            nhtml = nhtml.replace("-id","");
            nhtml = nhtml.replace( new RegExp('-id', 'g'),'');
            $("#tbCustomLimit tbody").append("<tr class='row'>" + nhtml + "</tr>");
        }
       // $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/PilotLimitDetails_req',
            data: {nlimit:nlimit, olimit:olimit, pilotid:pilotid},
            success: function (response) {
                try
                {

                  //  $("#loaderwrapper").hide();
                    var details = JSON.parse(response);
                    //Load rows
                    var rows = '';
                    if(!$.isEmptyObject(details))
                    {
                        $('#tbCustomLimit tbody tr').remove(); //Remove all rows
                    }
                    $.each(details, function (key, det) {
                           // console.log(det);
                            nhtml = trhtml.replace("-type",det.frequency_type);
                            nhtml = nhtml.replace("-11",det.frequency);
                            nhtml = nhtml.replace("-100",det.limits);
                            nhtml = nhtml.replace( new RegExp('-id', 'g'),det.id);
                            $("#tbCustomLimit tbody").append("<tr class='row'>" + nhtml + "</tr>");
                            $('.txCFtype[data-dt="'+det.id+'"]').val(det.frequency_type).trigger('change');

                    });
                }
                catch
                {
                    $('#tbCustomLimit tbody tr').remove(); //Remove all rows
                    nhtml = trhtml.replace("-type","");
                    nhtml = nhtml.replace("-11","");
                    nhtml = nhtml.replace("-100","");
                    nhtml = nhtml.replace( new RegExp('-id', 'g'),det.id);
                    $("#tbCustomLimit tbody").append("<tr class='row'>" + nhtml + "</tr>");
                    swal('Unable to load details, please try again');
                    $("#loaderwrapper").hide();
                  //  console.log(response);
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to load details, please try again');
            }
        });
    }
    function loadLimitTypeDetails(nlimit, olimit)
    {
//$("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/PilotLimitDetails_req',
            data: {nlimit:nlimit, olimit:olimit, pilotid:pilotid},
            success: function (response) {
                try
                {

                    $("#loaderwrapper").hide();
                    var details = JSON.parse(response);
                    console.log(details);
                    //Load rows
                    $("#tbFlightLimits > tbody").html("");
                    $.each(details, function (key, det) {
                        var rw = '<tr><td>'+det.label+'</td>'+
                                '<td>'+det.frequency_type+'</td>'+
                                '<td>'+det.frequency+'</td>'+
                                '<td>'+det.limits + '</td>';//</tr>';
                        var del = '<td></td>';
                        if(det.limit_type_id == '3')
                        {
                            del = '<td> <button type="button" class="btn btn-sm btn-danger" onclick="deleteLimit('+det.id+
                                    ')" title="Delete Flight Limit">'+
                                    '<i class="fa fa-times"></i></button> </td>';
                        }
                        rw += (del + '</tr>');

                        $("#tbFlightLimits > tbody").append(rw);
                    });
                }
                catch
                {
                    swal('Unable to load details, please try again');
                    $("#loaderwrapper").hide();
                   // console.log(response);
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to load details, please try again');
            }
        });
    }
    function deleteLimit(id)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return;
        }
        if(id==null)
        {
            return;
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/DeleteFlightLimit/'+id,
            data: {},
            success: function (response) {
                if(response == "Success")
                {
                    swal('Record updated successfully')
                    //reload current limit type
                    $("#loaderwrapper").hide();
                    $("input[name='rdFlightType'][value='"+currentLimitType+"']").attr("checked", true).trigger('change');
                }
                else
                {
                    swal('Unable to updated record, please try again.');
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to updated record, please try again');
            }
        });
    }

    function UpdatePilot()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return;
        }
        //Check details
        if($('#txFirstName').val() == '' || $('#txLastName').val() == '')
        {
            swal('Please check the pilot details');
            return;
        }

		  if($('#txPassword').val() !== $('#txRetype').val())
        {
            swal('The two password fields must match');
            return;
        }


        if($('#txTTPrior').val() == '' || $('#txTR2Months').val() == '' || $('#txHF12Months').val() == '' || $('#txHF6Months').val() == '' || $('#txHF3Months').val() == '')
        {
            swal('Please check the Pre-Signup Details');
            return;
        }

        var ftLimitType = $("input:radio[name='rdFlightType']:checked").val();
        var CustomLimits = [];
        if(ftLimitType == null)
        {
            swal('Please Flight Time Limit type');
            return;
        }



        var frmData = {};
        var p_info = $('#frmEditPilot').serializeArray({ checkboxesAsBools: true });
        $.each(p_info, function (key, input) {

             frmData[input.name] = input.value;

        });

        console.log(frmData);
              //Do another check for custom limit
        if(ftLimitType == 3)
        {
             $("#tbCustomLimit tbody tr").each(function (i, row) {
                var ftype = $(".txCFtype :selected", row)
                var freq = $(".txCFreq", row)
                var limit = $(".txLimit", row);
                var id = $(".hdID", row);
                var tp = ftype.val();
                if (ftype.val() != '' && freq.val() != '' &&  limit.val() != '')
                    CustomLimits.push({ FrequencyType: ftype.val(), Frequency: freq.val(), Limit: limit.val(),
                    ID: id.val() });
                });

            if( $.isEmptyObject(CustomLimits)   )
            {
                swal('Please add at least one custom flight limit');
                return;
            }
        }

        frmData['CustomLimits'] = CustomLimits;

        frmData['OldLimitType'] = currentLimitType;
        $('#frmEditPilot').submit();
//        $("#loaderwrapper").show();
//        $.ajax({
//            type: 'POST',
//            url: '<?php echo base_url(); ?>MyAccount/SaveEditPilot',
//            data: frmData,
//            success: function (response) {
//                swal(response);
//                console.log(response);
//                var res = JSON.parse(response);
//                if(res.Check === true)
//                {
//                    swal("Pilot updated successfully");
//                    currentLimitType = ftLimitType;
//                }
//                else
//                {
//                    swal(res.Message);
//                }
//                $("#loaderwrapper").hide();
//
//            },
//            error: function (response) {
//
//                $("#loaderwrapper").hide();
//                swal(response);
//            }
//        });
    }
</script>
<!-- Modal -->
<div id="pilot_new_records" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
     
      </div>
      <div class="modal-body">
	     <h4 class="modal-title">Pilot New Hire Records</h4>
        

<p>This section is used to help the operator comply with <a href="https://www.ecfr.gov/current/title-14/chapter-I/subchapter-G/part-135/subpart-B/section-135.63#p-135.63(a)(4)">14  CFR Part 135.63(a)(4)</a> new hire pilot documentation. <br />
  Use the regulation and the Initial New Hire checklist below to  help gather the records and upload or keep them on file at the Principal Base  of Operations.  <br />
  The records should show pilot’s licenses, ratings, and  qualifications and ensure that person meets the experience requirements of Part  119.  Additional PRIA and Medical records  also apply, details below. </p>
<h2>&nbsp;</h2>
<h2>Pilot New Hire Checklist</h2>
<p> Pilot Profile Form, or Resume <br />
  Proof of Citizenship – Copy of  driver’s license and passport                          <br />
  Pilot safety background check, PRIA  check completion checklist<br />
  Proof of initial and random drug  testing completion (not the results)</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>


<!-- Modal -->
<div id="initial_new_hire" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
     
      </div>
      <div class="modal-body">
	     <h4 class="modal-title">Initial New Hire Training and Currency Records</h4>
<p>
	This section helps you ensure that the pilot initial  training and records are completed. Reference 14 CFR <a href="https://www.ecfr.gov/current/title-14/chapter-I/subchapter-G/part-135/subpart-H?toc=1">Part  135 Subpart H</a>. <br />
  Select ‘Training  Forms’ and complete all applicable New Hire Training Forms or use your own. Go  to the Qualifications section for Recurrent form set. </p>
<p>    For tracking training and  qualifications and determining currency; Basic Indoc, Initial and/Recurrent,  HAZMAT, Drug Program, other training.
	</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<!------>
	<div id="management" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
     
      </div>
      <div class="modal-body">
	     <h4 class="modal-title">Management</h4>
        <p>This section helps you show compliance with Management  (DO,CP,DM) Qualifications and Experience. Reference <a href="https://www.ecfr.gov/current/title-14/chapter-I/subchapter-G/part-119/subpart-C/section-119.71">14  CFR Part 119.71</a>. Upload the necessary work history and experience documents  to show that person meets the requirements. 
		</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

<!------>
	<div id="management" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
     
      </div>
      <div class="modal-body">
	     <h4 class="modal-title">Management</h4>
        <p>This section helps you show compliance with Management  (DO,CP,DM) Qualifications and Experience. Reference <a href="https://www.ecfr.gov/current/title-14/chapter-I/subchapter-G/part-119/subpart-C/section-119.71">14  CFR Part 119.71</a>. Upload the necessary work history and experience documents  to show that person meets the requirements. 
		</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

	<div id="recurrent_training" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
     
      </div>
      <div class="modal-body">
	     <h4 class="modal-title">Recurrent Training and Qualifications</h4>
       
<p>Qualifications audit; shows that the pilot meets the  experience requirements for the position and aircraft.  This can be in the form of a resume, or  report that shows enough information for the air carrier management to  determine the management (DO CP DM) are qualified under <a href="https://www.ecfr.gov/current/title-14/chapter-I/subchapter-G/part-119/subpart-C#p-119.67(a)">14  CFR Part 119</a> and that the PIC is qualified under <a href="https://www.ecfr.gov/current/title-14/part-135#p-135.247(a)">14 CFR 135.247</a>. </p>
<p>    Copy of pilot  license and ratings showing at least minimum ratings required for the aircraft  he/she will operate. <br />
  Annual resume updating flight  experience or the Pilot Profile form<br />
  Check ride form or FAA 8410 showing  qualifications for 135 (.293/.297/.299)<br />
  Duty Assignment Form containing  authorizations, limitations, assignment, duties and responsibilities (as  applicable)</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

	<div id="flight_time" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
     
      </div>
      <div class="modal-body">
	     <h4 class="modal-title"> Pilot Flight and Duty Time Reports </h4>
      <p>

Pilot flight and duty time reports are created when the pilots log flights in the Post Flight Logs. Time and limits are automatically tracked for any limit you set up here. </p>
<p>
For FAA required reports you can view or print anytime under the Main Menu PILOTS>FAR Compliance.
</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
