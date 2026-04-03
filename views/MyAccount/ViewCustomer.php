<style> 
    .section{
        width:100%;
    }
	.edit-label{
		    position: absolute;
    top: 15px;
    left: 20px;
    float: none;
    z-index: 999;
    color: #111;
    opacity: 1;
    text-shadow: none;
    font-weight: bold;
	    margin-right: 10px;
    color: #C26C6C;
    letter-spacing: 1px;
    font-weight: 500;
    font-size: 0.81rem;
	
	}
</style>

<div class="modal-dialog modal-centered" role="document" style="max-width: 800px;">
    <div class="modal-content text-center">
	<a href="#" onclick="edit('<?=$cust[0]->custid; ?>')"><span class="edit-label">Edit Customer</span></a>
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
            <h4 class="onboarding-title">
                View Customer
            </h4>
            
            
                <form id="frmMaintenance" action="" method="post">
                  
                      <input type='hidden' id='custid' name='custid' value="<?php echo $cust[0]->custid; ?>" />

                        <div class="row">
								<div class="col-md-12">
                            <div class="form-group row" id="edvFreq">
                               <!--- <label class="col-md-4"> <span class="text-danger" style="display:none;">*</span></label>--->
                                
								<div class="col-md-6">

                        <div class="form-group" style="display:none;" >Type  
                            <input type="radio" tabindex="24" value="1" name="buisness" <? if($cust[0]->_type==1) echo "checked"; ?>>  Buisness <label id="lblLeadEmail"></label>
                          
                            <input type="radio" tabindex="25" value="2" name="buisness" <? if($cust[0]->_type==2) echo "checked"; ?>>  Individual <label id="lblCaptainEmail"></label>
                        </div>
                    </div>
                            </div>
                           
                            
                        
                        </div>
						
                        <div class="col-md-12">
                            <div class="form-group row">
                              <!---  <label class="col-md-4">Company <span class="text-danger" style="display:none;">*</span></label>-->
                                <div class="col-md-12">
                                    <input placeholder="Company Name" type="text" id="company" name="company" class="form-control"  value="<?=$cust[0]->company?>" />
                              </div>
                            </div>
                        </div>
							     <div class="col-md-12">
                            <div class="form-group row">
                                <!--<label class="col-md-4">Company <span class="text-danger" style="display:none;">*</span></label>-->
                                <div class="col-md-12">
                                    <input placeholder="Display Name" type="text" id="display_name" name="display_name" class="form-control" value="<?=$cust[0]->display_name?>"  />
                              </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group row">
                              <!---  <label class="col-md-4">Name <span class="text-danger" style="display:none;">*</span></label>--->
                                <div class="col-md-6">
                                    <input placeholder="First Name" type="text" id="fname" name="fname" class="form-control" value="<?=$cust[0]->firstname?>" />
                              </div><div class="col-md-6">
							       <input  placeholder="Last Name" type="text" id="lname" name="lname" class="form-control" value="<?=$cust[0]->lastname?>" />
                                
							  </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group row" id="edvFreq">
                                <!---<label class="col-md-4">Email <span class="text-danger" style="display:none;">*</span></label>--->
                                <div class="col-md-6">
                                     <input type="text" id="email"  value="<?=$cust[0]->email?>" name="email" class="form-control" />
                                </div>
								
								
								<div class="col-md-6">
                                     <input type="number" id="weight" name="weight" class="form-control" placeholder="Weight"  value="<?=$cust[0]->weight?>"  />
                                </div>
                        
                            </div>
                           
                             
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <div class="form-group row" id="edvFreq">
                               <!--- <label class="col-md-4">Phone <span class="text-danger" style="display:none;">*</span></label>--->
                                <div class="col-md-6">
                                     <input  type="text" value="<?=$cust[0]->phone?>"  id="phone" name="phone" class="form-control" placeholder="Work Phone" />
                                </div>
								<div class="col-md-6">
                                     <input type="text" id="mobile" value="<?=$cust[0]->cell?>"  name="mobile" class="form-control"placeholder="Mobile" />
                                </div>
                            </div>
                           
                            
                        
                        </div>
                    </div>
                    
					
					<div class="row">
                        <div class="col-md-12">
                            <div class="form-group row" id="edvFreq">
                                <!---<label class="col-md-4">Address <span class="text-danger" style="display:none;">*</span></label>--->
                                <div class="col-md-6">
                                     <input  type="text"  value="<?=$cust[0]->address?>" id="address" name="address" class="form-control" placeholder="Address" />
                                </div>
								<div class="col-md-6">
                                     <input type="text" id="city" value="<?=$cust[0]->city?>"  name="city" class="form-control"placeholder="City" />
                                </div>
                            </div>
                           
                            
                        
                        </div>
						<div class="col-md-12">
                            <div class="form-group row" id="edvFreq">
                               <!--- <label class="col-md-4"> <span class="text-danger" style="display:none;">*</span></label>--->
                                <div class="col-md-6">
                                     <input  type="text"  value="<?=$cust[0]->state?>" id="state" name="state" class="form-control" placeholder="state" />
                                </div>
								<div class="col-md-6">
                                     <input type="text" id="zip" value="<?=$cust[0]->zip?>"  name="zip" class="form-control"placeholder="zip" />
                                </div>
                            </div>
                           
                            
                        
                        </div>
						
							<div class="col-md-12">
                            <div class="form-group row" id="edvFreq">
                               <!--- <label class="col-md-4"> <span class="text-danger" style="display:none;">*</span></label>--->
                                
								<div class="col-md-12">
                                     <input type="text" id="notes" name="notes" class="form-control" placeholder="Notes" />
                                </div>
                            </div>
                           
                            
                        
                        </div>
                    </div>
                    
					
					
					<div class="row">
                      <div class="col-md-6">
					  </div>
					
                
                </form>
        </div>
		</div>
</div>
<script>
	 function SaveEditCustomer()
    {
	 var raw = $('#frmMaintenance').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?=site_url();?>/MyAccount/UpdateCustomer',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
				console.log(response);
                if(response === 'Success')
                {
                    swal('Record saved successfully');
                     p_table.ajax.reload();
                    clearField();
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
$(document).ready(function () {
    $("input[type='text'], textarea").prop("disabled", true);
});
	</script>