
<!-- <link href="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.css" rel="stylesheet" /> -->

<script src="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.js"></script>

<style> 
    .img-thumbnail {
        height: 40px;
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
            Upload File(s)
        </h5>
        <form action="<?php echo  base_url() ?>Photographer/DoUpload" method="POST" class=""  enctype="multipart/form-data">
             <div class="row">
                <div class="col-md-8">
                    <div class="form-group row">
                        <label class="col-md-3"> Select Directory</label>
                        <div class="col-md-7">
                            <?php echo $Dirs ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="dz-message dropzone" id="my-awesome-dropzone"></div>
            <div style="padding-top: 20px">
                        <input id="btnsubmit" type="button" value="Process Files" class="btn btn-outline-info" style="display: block; margin: 0 auto;">
            </div>
        </form>
        <div class="row prow" id="dvFiles"></div>
    </div>
</div>
<a href="<?php echo base_url()?>/...." data-magnify="gallery" data-caption=""></a>
<script>
    var actype = '<?php echo $_SESSION['AccountObject']['accounttype'] ?>';
    var valid = '1';
    Dropzone.options.myAwesomeDropzone = {
        paramName: "flFile", 
        url: "<?php echo  base_url() ?>EFB/UploadFile",
        acceptedFiles: ".pdf",
        autoProcessQueue: false,
        uploadMultiple: false,
        parallelUploads: 10,
        maxFiles: 10,
         timeout: 0,
        addRemoveLinks: true,
      init: function() {
          var dzClosure = this;
            // for Dropzone to process the queue (instead of default form behavior):
          document.getElementById("btnsubmit").addEventListener("click", function(e) {
              // Make sure that the form isn't actually being sent.
              e.preventDefault();
              e.stopPropagation();
              if(checkInput())
              {
                  
                $('#btnsubmit').attr('disabled',true);
                $('#btnsubmit').val('Processing.....');
                dzClosure.processQueue();
              }
              
          });

          //send all the form data along with the files:
          this.on("sending", function(data, xhr, formData) {
                formData.append("did", $("#drpDirectory :selected").val()  );
                formData.append("dname", $("#drpDirectory :selected").data('drname') );
                xhr.ontimeout = (()=>{
                      console.log('Server Timeout');
                });
          });
        
            this.on("queuecomplete", function (file) {
                
                loadFiles($("#drpDirectory :selected").val());
                $('#btnsubmit').attr('disabled',false);
                $('#btnsubmit').val('Process Files');
                this.removeAllFiles();
            });
        }
    };
    
    //loadPictures(-1);
    function loadFiles(id)
    {
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>EFB/GetFiles_req',
            data: {id:id},
            success: function (response) {
                $("#loaderwrapper").hide();
                
                try
                {
                    var fls = JSON.parse(response);
                    var html = '';
                     $.each(fls, function (key, fl) {
			
                        fname = fl.filename;
                        if(fname == null || fname == "")
                        {
                            return; 
                        }
                        fname = fname.replace(".pdf","");
                        html += '<div class="col-md-2 zeroside">'+
                                '<a target="blank" href="<?php echo base_url()?>assets/EFB/'+fl.url+'" '+
                                '  data-caption="'+fname +'">'+
                                 '<img class="img img-thumbnail" src="<?php echo base_url() ?>assets/images/pdf.png" /> '+
                                 '  </a> <br />  <code>'+fname+'</code>&nbsp;&nbsp'
		+' <br><button style="margin-top: 5px" class="btn btn-sm btn-outline-danger"  onclick="Delete('+fl.id+')">Delete</button>'
								 +'</div>';
                               
                    });
                    $('#dvFiles').html(html);
                }
                catch(ex)
                {
					//console.log('d');
                    swal(response);
                }
                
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