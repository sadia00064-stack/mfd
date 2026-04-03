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
                Edit Directory
            </h4>
            
                <form id="frmEditDirectory" action="" method="post">
                    <input type="hidden" id="edtID" name="edtID" value='<?php echo $Dir->id ?>' />
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-md-12">Directory Name<span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-12">
                                    <input type="text" id="edtDName" name="edtDName" class="form-control" value='<?php echo $Dir->directoryname ?>' />
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="col-md-12">Description <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-12">
                                    <textarea id="edtDesc" name="edtDesc" class="form-control"><?php echo $Dir->description ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                   <div style="padding-top: 20px">
                        <input type="button" value="Save" data-dismiss="modal" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveEditDir()">
                    </div>
                    
                </form>
        </div>
    </div>
</div>

<script>
    var actype = <?php echo $_SESSION['AccountObject']['accounttype']?>;
    function SaveEditDir()
    {
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        
       //Verify input 
       if($('#edtDName').val() == '')
        {
            swal('Please input the directory name');
            return; 
        }
        var frmData = $('#frmEditDirectory').serializeArray({ checkboxesAsBools: true });
   
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>EFB/SaveEDitDirectory',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Folder Saved Successfully');
                 //   ac_table.ajax.reload();
				 loadDirectories();
				 loadCustomDirectories();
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
