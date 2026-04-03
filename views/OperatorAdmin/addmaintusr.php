<style> 

    .table tfoot th, .table thead th {
    font-size: 0.53rem;
}
.full-width{
    width: 100% 
}
.btn-link{
    font-size: 12px
}
</style>

<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdAdjust" role="dialog">
    </div>
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
    <!--<div class="element-header">Manage Pilots</div>-->
    
    <div class="element-box-tp">        
        
         <div class="section">
            <div class="sHeader2" style="font-size: 0.9rem">Add Maintenance </div> 
            <div class="sBody" style="padding: 15px 30px;">
                <form id="frmAddMaitenance" action="" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4"> First Name <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txMFirstName" name="txMFirstName" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Last Name <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txMLastName" name="txMLastName" class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Maintenance User Email <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txMEmail" name="txMEmail" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                           
                        </div>
                    </div>
                    
                    
                    <div style="padding-top: 20px">
                        <input type="button" value="Add Maint. User" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="AddMaintenance()">
                    </div>
                </form>
            </div>
        </div>  
        
        
         <div class="section">
            <div class="sHeader2" style="font-size: 0.9rem">Add FAA User </div> 
            <div class="sBody" style="padding: 15px 30px;">
                <form id="frmAddFAA" action="" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4"> First Name <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txFFirstName" name="txFFirstName" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Last Name <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txFLastName" name="txFLastName" class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">FAA User Email <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txFEmail" name="txFEmail" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                           
                        </div>
                    </div>
                    
                    
                    <div style="padding-top: 20px">
                        <input type="button" value="Add FAA" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="AddFAA()">
                    </div>
                </form>
            </div>
        </div>  
    </div>
</div>
<script type="text/javascript">
    
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
     });
    
    function AddMaintenance()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        //Verify input 
        if($('#txMFirstName').val() === '')
        {
            swal('Please input First Name');
            return; 
        }
        if($('#txMLastName').val() === '')
        {
            swal('Please input Last Name');
            return; 
        }
        if($('#txMEmail').val() === '')
        {
            swal('Please input Email Address');
            return; 
        }       
        var raw = $('#frmAddMaitenance').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/SaveAddMaintenance',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Maintenance user added successfully');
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
    
    
    function AddFAA()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        //Verify input 
        if($('#txFFirstName').val() === '')
        {
            swal('Please input First Name');
            return; 
        }
        if($('#txFLastName').val() === '')
        {
            swal('Please input Last Name');
            return; 
        }
        if($('#txFEmail').val() === '')
        {
            swal('Please input Email Address');
            return; 
        }       
        var raw = $('#frmAddFAA').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/SaveAddFAA',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('FAA user added successfully');
                    clearField2();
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
    
    function clearField()
    {
        $('#txMFirstName').val('');
        $('#txMLastName').val('');
        $('#txMEmail').val('');     
    }
    function clearField2()
    {
        $('#txFFirstName').val('');
        $('#txFLastName').val('');
        $('#txFEmail').val('');
    }
</script>