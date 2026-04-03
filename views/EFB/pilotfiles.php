
<!-- <link href="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.css" rel="stylesheet" /> -->

<script src="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.js"></script>

<style> 
    .img-thumbnail {
        height: 50px; 
        margin: 10px 0px;
    }
    .prow{
        padding-top: 50px
    }
    .zeroside {
    padding-left: 3px;
    padding-right: 3px;
    text-align: center;
    }
    .btn-sm{
        /*float:right;*/
    }
</style>
<style>
  .magnify-modal {
    box-shadow: 0 0 6px 2px rgba(0, 0, 0, 0.3);
  }

  .magnify-header .magnify-toolbar {
    background-color: rgba(0, 0, 0, .5);
  }

  .magnify-stage {
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    border-width: 0;
  }

  .magnify-footer .magnify-toolbar {
    background-color: rgba(0, 0, 0, .5);
    border-top-left-radius: 5px;
    border-top-right-radius: 5px;
  }

  .magnify-header,
  .magnify-footer {
    pointer-events: none;
  }

  .magnify-button {
    pointer-events: auto;
  }

</style>
<div class="element-wrapper">
    <h6 class="element-header">
        File Manager 
    </h6>
    <div class="element-box">
        <h5 class="form-header">
            
        </h5>
        <form action="<?php echo  base_url() ?>Photographer/DoUpload" method="POST" class=""  enctype="multipart/form-data">
             <div class="row">
                <div class="col-md-8">
                    <div class="form-group row">
                        <label class="col-md-3"> Select Directory</label>
                        <div class="col-md-7">
                           
							<select onchange="DirectoryChanged()" name="drpDirectory" id="drpDirectory" class="form-control">
						
							<?php  
									foreach($Dirs as $dir)
									{
										?><option data-drname="<?php echo  $dir->directoryname; ?>" value="<?php echo  $dir->directoryid; ?>"><?php echo  $dir->directoryname; ?></option>
									
										<?php
										}?>
											
								</select>
							
                        </div>
                    </div>
                </div>
            </div>
           <iframe id="my_iframe" style="display:none;"></iframe>
        </form>
        <div class="row prow" id="dvFiles"></div>
    </div>
</div>
<a href="<?php echo base_url()?>/...." data-magnify="gallery" data-caption=""></a>
<script>
    var actype = '<?php echo $_SESSION['AccountObject']['accounttype'] ?>';
    var valid = '1';
    
    //loadPictures(-1);
	loadFiles();
    function loadFiles()
    {
		var id='';
		if($('#drpDirectory').val()!='')
			id=$('#drpDirectory').val();
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>EFB/GetFiles_pilot',
            data: {id:id},
            success: function (response) {
                $("#loaderwrapper").hide();
                
                try
                {
                    var fls = JSON.parse(response);
                    var html = '';
				//	console.log(fls);
                     $.each(fls, function (key, fl) {
                        fname = fl.filename;
                        url = '<?php echo base_url() ?>assets/EFB/'+fl.url;
	
                        if(fname == null || fname == "")
                        {
                            return; 
                        }
                        fname = fname.replace(".pdf","");
                        html += '<div class="col-md-2 zeroside">'+
                                '<a target="#"  href="#"  onclick="filedownload(\'' +url+ '\')" '+
							  '  data-caption="'+fname +'">'+
                                 '<img class="img img-thumbnail" src="<?php echo base_url() ?>assets/images/pdf.png" /> '+
                                 '<br />  <code>'+fname+'</code>&nbsp;&nbsp; <br />   </a>  </div>';
                               
                    });
                    $('#dvFiles').html(html);
                }
                catch(ex)
                {
					console.log("error");
                    swal(response);
                }
                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }
    function filedownload(file)
	{
		 var id = $("#drpDirectory :selected").val();
	 var valFileDownloadPath = file;

   window.open(valFileDownloadPath , '_blank');
		 $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>EFB/pilot_download/'+id,
            data: {},
            success: function (response) {
				
                //$("#loaderwrapper").hide();
              /*   if(response == 'Success')
                {
                    swal('File deleted successfully');
                    loadFiles($("#drpDirectory :selected").val());
                }
                else 
                {
                    swal(response);
                } */
                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
	}
    function Delete(id)
    {
        if(confirm('Are you sure you want to delete this file?') == false)
        {
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>EFB/DeleteFile/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response == 'Success')
                {
                    swal('File deleted successfully');
                    loadFiles($("#drpDirectory :selected").val());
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
    
    function checkInput()
    {
        if(actype != '1')
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return false; 
        }
        var id = $("#drpDirectory :selected").val();

        if(id != "")
        {
            return true; 
        }

        return confirm('You did not select a directory, do you want to upload to your root direcotry?');
    }
    function DirectoryChanged()
    {
        var id = $("#drpDirectory :selected").val();
        loadFiles(id);
    }
</script>