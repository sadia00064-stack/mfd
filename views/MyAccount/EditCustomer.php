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
	}
</style>

<div class="modal-dialog modal-centered" role="document" style="max-width: 800px;">
    <div class="modal-content text-center">
	
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
            <h4 class="onboarding-title">
                Edit Customer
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
                                
								<div class="col-md-8">
                                     <input type="text" id="notes" name="notes" class="form-control" placeholder="Notes" />
                                </div>
                            </div>
                           
                            
                        
                        </div>
						
						<div class="col-md-12">
						<label>Documents</label>
                          <table id="tbAddPassenger" style="width: 100%; ">

<tbody>

                    <tr id="R1" class="row">
                       
                        <td class="col-md-3">

                            <div class="form-group">
                                
                                <input type="text" name="txtAddName[]"  tabindex="15" class="form-control txtAddPassengerWeight">
                            </div>
                        </td>
                        <td class="col-md-6">

                            <div class="form-group">
                                <input name="file1[]" id="document2" type="file" data-browse-label="Browse ..." name="document1" data-show-upload="false" data-show-preview="false" class="form-control file1">
                            </div> 
                        </td>
						<td>  <div class="form-group">
                                
						<button type="button" tabindex="17" class="btn btn-outline-primary btnPassenger">+</button>
						</div></td>
						
                    </tr>
					</tbody>
                </table>
                        </div>
						
						
                    </div>
                    
					
					
					<div class="row">
                      <div class="col-md-6">
					  </div>
					
                    <div style="padding-top: 20px"><br>
                        <input type="button" value="Save" data-dismiss="modal" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveEditCustomer()">
                    </div>
                </form>
        </div>
		</div>
</div>
<script>
	 /* function SaveEditCustomer()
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
	 */
	function SaveEditCustomer() {
    var form = document.getElementById("frmMaintenance");
    var formData = new FormData(form); // Collect all form data, including files

    // Show loader before sending the request
    $("#loaderwrapper").show();

    $.ajax({
        type: "POST",
        url: "<?= site_url(); ?>/MyAccount/UpdateInfo",
        data: formData,
        processData: false,  // Important: Prevent jQuery from processing the data
        contentType: false,  // Important: Prevent jQuery from setting contentType
        success: function (response) {
            $("#loaderwrapper").hide();
            console.log(response);
            if (response === "Success") {
                swal("Record saved successfully");
                p_table.ajax.reload();
                clearField();
            } else {
                swal(response);
            }
        },
        error: function (response) {
            $("#loaderwrapper").hide();
            swal("Error: " + response.responseText);
        }
    });
}
	var rowIdx = 0,rows=0;
$(document).ready(function () {
		  	$('body').on('click', '.btnPassenger', function(){
		console.log(rows);
		if(rows>3)return false;
			if( $(this).text() == '-' ){
			
				$(this).parents('tr').remove();
			}
			else{
				
				var trhtml = $("#tbAddPassenger tbody tr:first").html();
			   
				$("#tbAddPassenger tbody").append("<tr class='row'>" + trhtml + "</tr>");
				//  initAutoComplete();
				$("#tbAddPassenger tbody tr:last button").text('-');
				$("#tbAddPassenger tbody tr:last button").addClass('btn-outline-danger');
				rows++;
			}
          
		});
		
		
      // jQuery button click event to remove a row.
      $('#tbAddPassenger').on('click', '.remove', function () {
		  rows--;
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
	
	</script>