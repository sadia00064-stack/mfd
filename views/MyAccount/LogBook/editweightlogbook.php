<script src="<?php echo base_url() ?>assets/js/main.js" type="text/javascript"></script>
<?php 

    $btText = "Save";
    if($isEntered == 'Yes')
    {
        $btText = 'Flight Enter';
    }
?>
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
                Edit Weight
            </h4>
            
        <form method="post" action="" id="frmAddLeg" name="frmAddLeg">
                <input type="hidden" id="txID"  name="txID" value="<?php echo $weight->id; ?>"/>
                <input type="hidden" id="txLegID"  name="txLegID" value="<?php echo $leg_id; ?>"/>
     
               
                <div class="row" style="padding-top: 20px">
    <!-- MTOW (Maximum Takeoff Weight) -->
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-md-4">MTOW</label>
            <div class="col-md-8">
                <input type="number" class="form-control" id="txMaxTakeoffWeight" name="txMaxTakeoffWeight" value="<?=$weight->max_takeoff_weight;?>" />
            </div>
        </div>
    </div>
    
    <!-- Actual Weight -->
    <div class="col-md-6">
        <div class="form-group row">
            <label for="" class="col-md-4">Actual WT</label>
            <div class="col-md-8">
                <input type="number" class="form-control" id="txActualWeight" name="txActualWeight" value="<?=$weight->actual_takeoff_weight;?>" />
            </div>
        </div>
    </div>
</div>

<div class="row" style="padding-top: 20px">
    <!-- Forward CG Limit -->
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-md-4">FWD CG Limit</label>
            <div class="col-md-8">
                <input type="number" step="0.01" class="form-control" id="txFwdCgLimit" name="txFwdCgLimit" value="<?=$weight->cg_forward_limit;?>" />
            </div>
        </div>
    </div>
    
    <!-- Aft CG Limit -->
    <div class="col-md-6">
        <div class="form-group row">
            <label for="" class="col-md-4">AFT CG Limit</label>
            <div class="col-md-8">
                <input type="number" step="0.01" class="form-control" id="txAftCgLimit" name="txAftCgLimit" value="<?=$weight->cg_aft_limit;?>" />
            </div>
        </div>
    </div>
</div>

<div class="row" style="padding-top: 20px">
    <!-- Actual CG Position -->
    <div class="col-md-6">
        <div class="form-group row">
            <label class="col-md-4">Actual CG</label>
            <div class="col-md-8">
                <input type="number" step="0.01" class="form-control" id="txActualCg" name="txActualCg" value="<?=$weight->actual_cg_location;?>" />
            </div>
        </div>
    </div>
    
    <!-- Empty column to maintain layout -->
    <div class="col-md-6"></div>
</div>
              
			  
			  
			  
                 <div style="padding-top: 20px">
                    <input type="button" value="<?php echo $btText ?>" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveLeg()">
                </div>
                    
        </form>
    
        </div>
    </div>
</div>

<?php  // var_dump($Logbook); ?>
<script>
 
    
    function SaveLeg()
    {
     
        var frmData = {};
        var l_info = $('#frmAddLeg').serializeArray({ checkboxesAsBools: true });
        $.each(l_info, function (key, input) {

             frmData[input.name] = input.value;

        });
        
//        console.log(frmData);
//        alert($('#drpAircraft').val());
//        return; 
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/SaveEditWeight',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                try 
                {
                    var res = JSON.parse(response);
                    if(res.Check === true)
                    {
                        swal(res.Message);
						$('#mdEdit').modal('hide');
						ac_table.ajax.reload();
                    
					}
                    else
                    {
                        swal(res.Message);
                    }
                }
                catch(ex)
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
