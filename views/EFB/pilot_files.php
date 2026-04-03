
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

		
    <div class="element-box" id="dvDirectory" style="display:none;">
        <h5 class="form-header">
            Upload File(s)
        </h5>
		<p>After creating the Directory, upload any files that you Assigned user(s) to receive.</p>
        <form action="<?php echo  base_url() ?>Photographer/DoUpload" method="POST" class=""  enctype="multipart/form-data">
             <div class="row">
                <div class="col-md-8">
                    <div class="form-group row"  style="display:none;">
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
	
         <div class="section">
            <div class="sHeader2">Files List</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbDirectories" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                              <!---  <th></th>--->
                             
                                <th>File Name</th>
                               
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
		
</div>  <script>
        // Wait for the document to be fully loaded
        $(document).ready(function() {
             $(".myLink").on("click", function () {
                // Prevent the default behavior of the anchor tag
                event.preventDefault();

                // Your custom action goes here
                alert("Link clicked!");
            });
        });
    </script>

<a href="<?php echo base_url()?>/...." data-magnify="gallery" data-caption=""></a>
<script>
    var actype = '<?php echo $_SESSION['AccountObject']['accounttype'] ?>';
    var valid = '1';

	 $(document).ready(function () {
	 
	 $('#drpDirectory').val('<?=$_GET['id']?>').trigger("change");;
         loadDirectories();
     });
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
                
				loadDirectories();
               // loadFiles($("#drpDirectory :selected").val());
                $('#btnsubmit').attr('disabled',false);
                $('#btnsubmit').val('Process Files');
                this.removeAllFiles();
            });
        }
    };
    
    //loadPictures(-1);
	 function loadDirectories()
    {
		var did=$("#drpDirectory :selected").val();
        $('#tbDirectories').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>EFB/GetFiles_req?id="+did;
        ac_table = $("#tbDirectories").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
			
			
			{ data: 'id',
			 "render":function(data, type, full)
                    {
						
						return  '<div >' +
            '<span  ' +
            'onclick="filedownload(\'' + full['url'] + '\')" ' +
            'data-caption="' + full['filename'] + '">' +
                 full['filename'] + 
            '</span>' +
        '</div>';

								 
								 
					 return   '<a target="_blank"  class="myLink" href="<?php echo base_url()?>assets/EFB/'+full['url']+
                                '" data-caption="'+full['filename'] +'">'+full['filename']+'</a>';
								
								 
							 //var  filename=full['filename'];
						//return '<span class="btn btn-link" onclick="filedownload(\'' + filename + '\')">' + full['filename'] + '</span>';
					}
				
				
			},
			
			   { data: 'id',
				    "render":function(data, type, full)
                    {
						 return  '<div class="col-md-2 zeroside">'+
                                '<span style="color:blue;" onclick="filedownload(\'' +full['url']+ '\')" '+
							  '  data-caption="'+full['url']+ '">'+
                                  '  view</span></div>';
								 
						/*  return   '<a target="_blank"  class="myLink" href="<?php echo base_url()?>assets/EFB/'+full['url']+
                                '" data-caption="'+full['filename'] +'">View File</a>'; */
					}
				
				   
				   },
               
			   
			   ]

        });
    }
    
    
	 function filedownload(file)
	{
		 var id = <?=$_REQUEST["id"];?>//$("#drpDirectory :selected").val();
	 var valFileDownloadPath = file;
	 var site = '<?=base_url();?>assets/EFB/';
//console.log(site+valFileDownloadPath); return false;
   window.open(site+valFileDownloadPath , '_blank');
		 $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>EFB/pilot_download/'+id+'?file='+file,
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
                     /*    html += '<div class="col-md-2 zeroside">'+
                                '<a target="blank" href="<?php echo base_url()?>assets/EFB/'+fl.url+'" '+
                                '  data-caption="'+fname +'">'+
                                 '<img class="img img-thumbnail" src="<?php echo base_url() ?>assets/images/pdf.png" /> '+
                                 '  </a> <br />  <code>'+fname+'</code>&nbsp;&nbsp'
		+' <br><button style="margin-top: 5px" class="btn btn-sm btn-outline-danger"  onclick="Delete('+fl.id+')">Delete</button>'
								 +'</div>'; */
								 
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
					loadDirectories();
                 // old function   loadFiles($("#drpDirectory :selected").val());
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
       // loadFiles(id);
		loadDirectories();
    }
	
        $(document).ready(function () {
                 $(".download").on("click", function () {
					 alert('d');
					     event.preventDefault();
				console.log('f');
                // Replace 'your_document_id' with the actual document ID or any relevant identifier.
               /*  var documentId = 'your_document_id';

                // Make an Ajax request to update the download time
                $.ajax({
                    type: "POST",
                    url: "update_download.php", // Replace with your server-side script
                    data: { documentId: documentId },
                    success: function (response) {
                        if (response === "success") {
                            // Update was successful, open the document in a new tab
                            window.open("document.pdf", "_blank");
                        } else {
                            alert("Failed to update download time.");
                        }
                    }
                }); */
            });
        });
    
</script>