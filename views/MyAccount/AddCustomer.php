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
                Add Customer
            </h4>
            
            
                <form id="frmMaintenance" action="" method="post">
                  
                        <div class="row">
						<div class="col-md-12">
                            <div class="form-group row" id="edvFreq">
                               <!--- <label class="col-md-4"> <span class="text-danger" style="display:none;">*</span></label>--->
                                
								<div class="col-md-6">

                        <div class="form-group" style="display:none;" >Type  
                            <input type="radio" tabindex="24" value="1" name="buisness">  Buisness <label id="lblLeadEmail"></label>
                          
                            <input type="radio" tabindex="25" value="2" name="buisness" checked>  Individual <label id="lblCaptainEmail"></label>
                        </div>
                    </div>
                            </div>
                           
                            
                        
                        </div>
						
						
                        <div class="col-md-6">
                            <div class="form-group row">
                                <!--<label class="col-md-4">Company <span class="text-danger" style="display:none;">*</span></label>-->
                                <div class="col-md-12">
                                    <input placeholder="Company Name" type="text" id="company" name="company" class="form-control" />
                              </div>
                            </div>
                        </div>
						     <div class="col-md-6">
                            <div class="form-group row">
                                <!--<label class="col-md-4">Company <span class="text-danger" style="display:none;">*</span></label>-->
                                <div class="col-md-12">
                                    <input placeholder="Display Name" type="text" id="display_name" name="display_name" class="form-control"  required />
								<span style="
								color: grey;
								font-size: 12px;
								">This name will be displayed on the itineraries.</span>
                              </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group row">
                            <!--    <label class="col-md-4">Name <span class="text-danger" style="display:none;">*</span></label>--->
                                <div class="col-md-6">
                                    <input placeholder="First Name" type="text" id="fname" name="fname" class="form-control" required />
                              </div><div class="col-md-6">
							       <input  placeholder="Last Name" type="text" id="lname" name="lname" class="form-control" required />
                                
							  </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group row" id="edvFreq">
                               <!--- <label class="col-md-4">Email <span class="text-danger" style="display:none;">*</span></label>--->
                                <div class="col-md-6">
                                     <input type="text" id="email" name="email" class="form-control" placeholder="Email" required />
                                </div>
                           
                          <div class="col-md-6">
    <div class="row align-items-center">
        <div class="col-md-4">
            <label class="mb-0">PAX Weight</label>
        </div>
        <div class="col-md-8">
            <input type="number" id="weight" name="weight" class="form-control" placeholder="0">
        </div>
    </div>
</div>
                           </div>
                            
                        
                        </div>
                    </div>
					
					<div class="row">
                        <div class="col-md-12">
                            <div class="form-group row" id="edvFreq">
                                <!---<label class="col-md-4">Phone <span class="text-danger" style="display:none;">*</span></label>--->
                                <div class="col-md-6">
                                     <input  type="text" id="phone" name="phone" class="form-control" placeholder="Work Phone" />
                                </div>
								<div class="col-md-6">
                                     <input type="text" id="mobile" name="mobile" class="form-control"placeholder="Mobile" />
                                </div>
                            </div>
                           
                            
                        
                        </div>
                    </div>
                    
					
					<div class="row">
                        <div class="col-md-12">
                            <div class="form-group row" id="edvFreq">
                               <!--- <label class="col-md-4">Address <span class="text-danger" style="display:none;">*</span></label>-->
                                <div class="col-md-6">
                                     <input  type="text" id="address" name="address" class="form-control" placeholder="Address" />
                                </div>
								<div class="col-md-6">
                                     <input type="text" id="city" name="city" class="form-control"placeholder="City" />
                                </div>
                            </div>
                           
                            
                        
                        </div>
						<div class="col-md-12">
                            <div class="form-group row" id="edvFreq">
                               <!--- <label class="col-md-4"> <span class="text-danger" style="display:none;">*</span></label>--->
                                <div class="col-md-6">
                                     <input  type="text" id="state" name="state" class="form-control" placeholder="State" />
                                </div>
								<div class="col-md-6">
                                     <input type="text" id="zip" name="zip" class="form-control" placeholder="Zip" />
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
					 <input type='hidden' id='b' name='b' value="<?php echo $b; ?>" />
                    <div style="padding-top: 20px"><br>
                        <input type="button" value="Save" class="bluebtn  btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveEditCustomer()">
                    </div>
                </form>
        </div>
		</div>
</div>
<script>
	 function SaveEditCustomer()
    {
	 var raw = $('#frmMaintenance').serializeArray({ checkboxesAsBools: true });
        
		   var fname = $('#fname').val();
       var lname = $('#lname').val();
       var lname = $('#lname').val();
       var display_name = $('#display_name').val();
   
   if(fname==''){
	   swal ('First Name is required');
	//return false;   
   }
    if(display_name==''){
	   swal ('Display Name is required');
	//return false;   
   }
     if(lname==''){
	   swal ('Last Name is required');
	//return false;   
   }
   
   
   
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        if(fname!='' && lname!=''){
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
			 dataType: 'json',
            url: '<?=site_url();?>/MyAccount/SaveCustomer',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
				console.log(response);
				//swal(response.status);
                if(response.status === 'Success')
                {
                    swal('Record Saved Successfully');
					<? if($close==0){ ?>
                   p_table.ajax.reload();
				   
					 clearField();
					<? }else { ?>
					  $('#mdEdit').modal('hide');
					//  append option
					if(response.b==1){
						$("#txCustName").append('<option value="'+response.id+'">'+response.company+'</option>');
						$("#txCustName").val(response.id);
						$("#txCustName").trigger('change');
					}
					else{
						$("#txLeadPName").append('<option value="'+response.id+'">'+response.name+'</option>');
						$("#txLeadPName").val(response.id);
						$("#txLeadPName").trigger('change');
					}
					<? } ?>
                    $('#mdCustomer').modal('hide');
                }
				else if(response.status === 'error')
                {
					   swal("Company Name / Email is duplicated.");
				}
                else 
                {
                    swal(response);
                }

            },
            error: function (response) {
	console.log(response);
                $("#loaderwrapper").hide();
                swal(response);
            }
        });
        }
     
	}
	</script>
	
  <script>
    $(document).ready(function () {
      $('#company').on('input', function () {
        const companyText = $(this).val();
        $('#display_name').val(companyText);
      });
    });
  </script>
	<style>
	input:required {
   border: 2px solid #ff6e6e;
  border-radius: 4px;
}
.swal2-container {
	    z-index: 10060 !important;
}
	</style>
	<style>
/* Base style for inputs */
#frmMaintenance input {
    border: 2px solid #e0e0e0;
    border-radius: 4px;
    transition: all 0.3s ease;
}

/* Required fields empty state */
#frmMaintenance input:required {
    border-color: #ff6e6e;
}

/* Fields with content */
#frmMaintenance input:not(:placeholder-shown) {
    border-color: #4CAF50;
    border-width: 2px;
}

/* Focus state */
#frmMaintenance input:focus {
    outline: none;
    border-color: #2196F3;
    box-shadow: 0 0 5px rgba(33, 150, 243, 0.3);
}

/* Smooth transitions */
#frmMaintenance input {
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
</style>