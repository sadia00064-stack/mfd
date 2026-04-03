<script src="<?php echo base_url() ?>assets/js/main.js" type="text/javascript"></script>
<style> 
    .section{
        width:100%;
    }
</style>

<div class="modal-dialog modal-centered" role="document" style="max-width: 400px;">
    <div class="modal-content text-center">
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
            <h4 class="onboarding-title">
                Edit Crew Position
            </h4>
            
                <form id="frmEditCrewPosition" action="" method="post">
                    <input type="hidden" id="edtID" name="edtID" value='<?php echo $CPosition->id ?>' />
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-md-12">Crew Position <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-12">
                                    <input type="text" id="edtCrewPosition" name="edtCrewPosition" class="form-control" value='<?php echo $CPosition->type ?>' />
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                   <div style="padding-top: 20px">
                        <input type="button" value="Save" data-dismiss="modal" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveEditPosition()">
                    </div>
                    
                </form>
        </div>
    </div>
</div>

<script>
    
    function SaveEditPosition()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
       
        if($('#edtCrewPosition').val() === '' )
        {
            swal('Please input a crew position');
            return false; 
        }
        var raw = $('#frmEditCrewPosition').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/SaveEditCrewPosition',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Record updated successfully');
                    ps_table.ajax.reload();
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
