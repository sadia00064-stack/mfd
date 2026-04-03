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
                Edit Duty Time
            </h4>
            
                <form id="frmEditDutyTime" action="" method="post">
                    <input type="hidden" id="edtID" name="edtID" value='<?php echo $DutyTime->id ?>' />
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-md-12">Pilot Name <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-12" id="dropPilot">
                                    <?php echo $Pilots ?>
                                </div>
                                <div class="col-md-12" id="textPilot" style="display:none">
                                    <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-md-12">Duty Start Time <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-12">
                                    <input type="text" id="edtStartTime" name="edtStartTime" class="form-control single-daterange3" value='<?php echo $DutyTime->start_time ?>' />
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-md-12">Duty End Time <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-12">
                                    <input type="text" id="edtEndTime" name="edtEndTime" class="form-control single-daterange3" value='<?php echo $DutyTime->end_time ?>' />
                                </div>
                            </div>
                        </div>
                    </div>
                    
                   <div style="padding-top: 20px">
                        <input type="button" value="Save" data-dismiss="modal" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveEditDTime()">
                    </div>
                    
                </form>
        </div>
    </div>
</div>

<script>
    var actype = <?php echo $_SESSION['AccountObject']['accounttype']?>;
    if(actype==2)
    {
       $('#dropPilot').hide();
       $('#textPilot').show();
    }
    function SaveEditDTime()
    {
        if(actype==5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        //Verify input 
        if($('#edtPilot :selected').val() === '-1')
        {
            swal('Please select a pilot');
            return; 
        }
        if(moment($('#edtStartTime').val()) > moment())
        {
            swal('You cant enter future date in Duty Start Time');
            return; 
        }
         if(moment($('#edtEndTime').val()) > moment())
        {
            swal('You cant enter future date in Duty End Time');
            return; 
        }
        
        if(moment($('#edtStartTime').val()) >moment($('#edtEndTime').val()) )
        {
            swal('Start time cannot be later than end time');
            return false; 
        }
        var raw = $('#frmEditDutyTime').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Recording/SaveEditDutyTime',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Duty Time updated successfully');
                    dt_table.ajax.reload();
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
