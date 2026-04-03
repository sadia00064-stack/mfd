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
                Edit Limit
            </h4>
            
                <form id="frmEditLimit" action="" method="post">
                    <input type="hidden" id="edtID" name="edtID" value='<?php echo $Limit->id ?>' />
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-md-12">Hour Limit <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-12">
                                   <input type="number" value="<?php echo $Limit->limits ?>" id="edtLHour" name="edtLHour" class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-md-12">Type of Period <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-12">
                                    <select class="form-control" id="edtLType" name="edtLType">
                                        <option value="Years">Years</option>
                                        <option value="Months">Months</option>
                                        <option value="Quarters">Quarters</option>
                                        <option value="Days">Days</option>
                                        <option value="Hours">Hours</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-md-12">Time in Period(Frequency) <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-12">
                                    <input type="number" value="<?php echo $Limit->frequency ?>" id="edtFrequency" name="edtFrequency" class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    
                   <div style="padding-top: 20px">
                        <input type="button" value="Save" data-dismiss="modal" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveEditLimit()">
                    </div>
                    
                </form>
        </div>
    </div>
</div>

<script>
    $('#edtLType').val('<?php echo $Limit->frequency_type ?>').trigger('change');
    function SaveEditLimit()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        //Verify input 
        if($('#edtLHour').val() === '')
        {
            swal('Please input limit hours');
            return; 
        }
        if($('#edtFrequency').val() === '')
        {
            swal('Please input frequency');
            return; 
        }
      
        var raw = $('#frmEditLimit').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/SaveEditLimit',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Flight Time Limit updated successfully');
                    if(fr_table != '')
                    {
                        fr_table.ajax.reload();
                    }
                    
                    if(cl_table != '')
                    {
                        cl_table.ajax.reload()
                    }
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
