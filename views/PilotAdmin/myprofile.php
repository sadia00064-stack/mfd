
<?php 
    $actype = 'Operator'; // 
    if($_SESSION['AccountObject']['username'] == 3)
    {
        $actype = 'Operating Pilot';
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
    
    .table tfoot th, .table thead th {
    font-size: 0.53rem;
    text-transform: uppercase;
    border-top: none;
}

    .dvSection{
        border: 1px solid #047bf8;
        padding: 15px;
        padding-top: 20px;
        margin-top: 20px
    }
    #tbTasks_wrapper .row:first-child {
        display: none;
    }
    
    #tbTasks_wrapper{
        padding-left: 0px
    }
    
    .imgLogo{
        height: 96px;
        width:192px;
        border: solid 1px black;
    }

</style>
<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    <h6 class="element-header">
        Update Profile
    </h6>
    <div class="element-box" style="    padding-top: 50px;">
        <div class="">
            <form id="frmProfile" name="frmProfile" action="" method="post">             
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> New Password: </label>
                            <div class="col-md-8">
                                <input type="password" class="form-control" id="txPassword" name="txPassword" value="<?php echo $_SESSION['AccountObject']['password'] ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Retype Password: </label>
                            <div class="col-md-8">
                                <input type="password" class="form-control" id="txRetype" name="txRetype" value="<?php echo $_SESSION['AccountObject']['password'] ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                  <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Email: </label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="txEmail" name="txEmail" value="<?php echo $_SESSION['AccountObject']['email'] ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                    </div>
                </div>
                
                 <div style="padding-top: 20px">
                    <input type="button" value="Save" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveProfile()">
                </div>
                
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    
    var a_table = "";
    
    $(document).ready(function () {
    });
    
    function SaveProfile()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        
        
        if($('#txEmail').val() === '')
        {
            swal('The email field is required');
            return; 
        }
        
        if($('#txPassword').val() === '')
        {
            swal('Password field is required');
            return; 
        }
        
        
        if($('#txPassword').val() !== $('#txRetype').val())
        {
            swal('The two password fields must match');
            return; 
        }
        
        var raw = $('#frmProfile').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>PilotAdmin/SaveProfile',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Profile updated successfully');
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