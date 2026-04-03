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
    
    .table tfoot th, .table thead th {
    font-size: 0.53rem;
    text-transform: uppercase;
    border-top: none;
}

    .dvSection{
        border: 1px solid #047bf8;
        padding: 10px;
        padding-top: 20px
    }
    
    .fpad{padding-top: 20px}
    .lpad{padding-bottom:  20px}
</style>
<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
        <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>
   
    
    <div class="element-box">
        <div class="">
            
            <form method="post" action="" id="frmAlert" name="frmAlert" style='padding-bottom: 40px'>
                <input type="hidden" id="id" name="id" value="<?php echo $setup->id ?>" />
                <legend class="row"><span>Training/Qualification</span></legend>   
                <div class="row">
                    <div class="col-md-6 row">
                        <input type="checkbox" id="training30days" name="training30days" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                            Send email notifications to operators email and pilots when training and qualifications are due 30 days prior to due dates
                        </div>
                    </div>
                    <div class="col-md-6 row">
                        <input type="checkbox" id="training15days" name="training15days" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                            Send email notifications to operators email and pilots when training and qualifications are due 15 days prior to due dates
                        </div>
                    </div>
                </div>
                <div class="row fpad lpad" >
                    <div class="col-md-6 row">
                        <input type="checkbox" id="trainingdue" name="trainingdue" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                            Send email notifications to operators email and pilots when training and qualifications on due dates
                        </div>
                    </div>
                    <div class="col-md-6 row">
                    </div>
                </div>
                
                
                <legend class="row"><span>Currency</span></legend>   
                <div class="row">
                    <div class="col-md-6 row">
                        <input type="checkbox" id="currency30days" name="currency30days" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                            Send email notifications to operators email and pilots when currency are due 30 days prior to due dates
                        </div>
                    </div>
                    <div class="col-md-6 row">
                        <input type="checkbox" id="currency15days" name="currency15days" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                            Send email notifications to operators email and pilots when currency are due 15 days prior to due dates
                        </div>
                    </div>
                </div>
                <div class="row fpad lpad" >
                    <div class="col-md-6 row">
                        <input type="checkbox" id="currencydue" name="currencydue" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                            Send email notifications to operators email and pilots when currency on due dates
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>
                
                
                <legend class="row"><span>Maintenance</span></legend>   
                <div class="row">
                    <div class="col-md-6 row">
                        <input type="checkbox" id="maintenance30days" name="maintenance30days" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                            Send an email notification for Maintenance due items 30 days prior to becoming due
                        </div>
                    </div>
                    <div class="col-md-6 row">
                        <input type="checkbox" id="maintenance15days" name="maintenance15days" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                            Send an email notification for Maintenance due items 15 days prior to becoming due
                        </div>
                    </div>
                </div>
                <div class="row fpad" >
                    <div class="col-md-6 row">
                        <input type="checkbox" id="maintenancedue" name="maintenancedue" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                            Send an email notification for Maintenance due items on due date
                        </div>
                    </div>
                    <div class="col-md-6 row" >
                        <input type="checkbox" id="maintenance25hours" name="maintenance25hours" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                           Send an email notification for Maintenance due items 25 hours prior to becoming due
                        </div>
                    </div>
                </div>
                <div class="row fpad" >
                    <div class="col-md-6 row">
                        <input type="checkbox" id="maintenance10hours" name="maintenance10hours" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                           Send an email notification for Maintenance due items 15 hours prior to becoming due
                        </div>
                    </div>
                    <div class="col-md-6 row">
                        <input type="checkbox" id="maintenance5hours" name="maintenance5hours" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                           Send an email notification for Maintenance due items 5 hours prior to becoming due
                        </div>
                    </div>
                </div>
                <div class="row fpad lpad" >
                    <div class="col-md-6 row">
                        <input type="checkbox" id="maintenancehoursdue" name="maintenancehoursdue" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                          Send an email notification for Maintenance due items when due.
                        </div>
                    </div>
                    <div class="col-md-6 row">
                    </div>
                </div>
				 <legend class="row"><span>Others</span></legend>  
   <div class="row fpad lpad" >
                    <div class="col-md-6 row">
                        <input type="checkbox" id="schedulependinglog" name="schedulependinglog" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                          	Post flight reminder to PIC to complete Flight Log.

                        </div>
                    </div>
					    <div class="col-md-6 row">
                        <input type="checkbox" id="passengerreminder" name="passengerreminder" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                      	PAX flight reminder 24 hours prior to departure.
  </div>
                    </div>
					    <div class="col-md-6 row fpad">
                        <input type="checkbox" id="picreminder" name="picreminder" style="padding-top:5px"  class="col-md-2" /> 
                        <div class="col-md-10">
                       
PIC flight reminder 24 hours prior to departure.					   </div>
                    </div>
                    <div class="col-md-6 row">
                    </div>
                </div>				 
                <div>
                     <input type="button" value="Save" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveAlert()">
                </div>
                
            </form>
            
            
        </div>
        
        
    </div>
</div>

<script type="text/javascript">
    
    var a_table = "";
    
    $(document).ready(function () {
       
        $("input[type='checkbox'], input[type='radio']").iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass: 'icheck-square'
        });
        
        //Set values, I'm lazy you know. 
        <?php 
            foreach ($setup as $key => $value) {
                if($value  == 1 )
                {
                    echo "$('#".$key."').iCheck('check');";
                }
            } 
        
        ?>
    });
    
    function SaveAlert()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
      
        var frmData = {};
        var p_info = $('#frmAlert').serializeArray({ checkboxesAsBools: true });
        $.each(p_info, function (key, input) {

             frmData[input.name] = input.value;

        });
        console.log(frmData);
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/SaveAlertSetup',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Alerts updated successfully');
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