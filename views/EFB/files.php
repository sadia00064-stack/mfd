
<!-- <link href="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.css" rel="stylesheet" /> -->

<script src="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.js"></script>

<style> 
.download-link,.update-revision{
	
	color: black;
    text-decoration: none;

}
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
      <a href="<?=site_url();?>EFB/Directory" style="color:black"> EFB</a> > <?=$dirname[0]->directoryname?>
	   
    </h6>
	<div style="padding-top: 10px; padding-bottom: 20px">
			<input type="button" value="Add File" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="$('#dvDirectory').slideToggle(700);">
		</div>
		
    <div class="element-box" id="dvDirectory" style="display:none;">
        <h5 class="form-header">
            Upload File(s)
        </h5><? //var_dump($dirname);?>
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
                               
                               
                                <th>Revision</th>
								 <th>Description</th>
                                <th></th>
                               
                               
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
		
</div>  


<div id="activityLogModal" class="onboarding-modal modal fade animated show" role="document" style="display:none;">
<div class="modal-dialog modal-centered" role="document" style="">
    <div class="modal-content text-center">
 <button aria-label="Close"
        class="close"
        type="button"
        onclick="$('#activityLogModal').modal('hide');">
   
    <span class="os-icon os-icon-close"></span>
</button>

        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
    
    
            
             <div class="element-box-tp">        
 
       
        
         <div class="section">
          <div class="col-md-12">
                                     <input type="textbox" id="revision" name="revision" class="form-control" placeholder="revision">
                                </div>
                <div class="row"> 
			<div class="col-md-12">
				<input type="hidden" id="b" name="b" value="0"> <div style="padding-top: 20px"><br> <input type="button" value="Save" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveEditRevision()"> </div> </div> </div>
        
        </div>
        </div>
        
        
    </div>
        </div>
    </div>
</div>
</div>

<!-------EDIT MODAL--------->
<div id="editFileModal" class="onboarding-modal modal fade animated show" role="document" style="display:none;">
<div class="modal-dialog modal-centered" role="document" style="">
  <div class="modal-content p-4">
<button aria-label="Close"
        class="close"
        type="button"
        onclick="$('#editFileModal').modal('hide');">
  
    <span class="os-icon os-icon-close"></span>
</button>
    <h5>Edit Document</h5>

    <input type="hidden" id="edit_file_id">

    <div class="form-group">
        <label>Document Title</label>
        <input type="text" id="edit_file_name" class="form-control">
    </div>

    <div class="form-group">
        <label>Description</label>
        <input type="text" id="edit_file_desc" class="form-control">
    </div>

    <input type="button" class="bluebtn" onclick="SaveFileEdit()" value="Save">

  </div>
 </div>
</div>


<script>
        // Wait for the document to be fully loaded
		    function getFileCaption(fileUrl) {
            var fileName = fileUrl.split('/').pop();
            var caption = fileName.replace(/\.[^/.]+$/, "").replace(/[_-]/g, " ");
            return caption;
        }
        $(document).ready(function() {
			

             $(".myLink").on("click", function () {
                // Prevent the default behavior of the anchor tag
                event.preventDefault();

                // Your custom action goes here
                alert("Link clicked!");
            });
        });
		/******
		Open Edit Modal
		******/
		$(document).on('click','.edit-file',function(e){
    e.preventDefault();
    e.stopImmediatePropagation();

    $('#edit_file_id').val($(this).data('id'));
    $('#edit_file_name').val($(this).data('name'));
    $('#edit_file_desc').val($(this).data('desc'));

    $('#editFileModal').modal('show');
    $('.kebab-menu').hide();
});
function SaveFileEdit(){

   var id   = $('#edit_file_id').val();
   var name = $('#edit_file_name').val();
   var desc = $('#edit_file_desc').val();

   $.ajax({
       url:"<?=site_url('EFB/updateFile')?>",
       type:"POST",
       data:{
           id:id,
           display_name:name,
           description:desc
       },
       success:function(){
           $('#editFileModal').modal('hide');
           loadDirectories();
       }
   });
}
    </script>

<a href="<?php echo base_url()?>/...." data-magnify="gallery" data-caption=""></a>
<script>
function getFileIcon(filename) {
    if (!filename) return 'fas fa-file';

    var ext = filename.split('.').pop().toLowerCase();

    switch (ext) {
        case 'pdf':
            return 'fas fa-file-pdf';

        case 'doc':
        case 'docx':
            return 'fas fa-file-word';

        case 'xls':
        case 'xlsx':
        case 'csv':
            return 'fas fa-file-excel';

        case 'ppt':
        case 'pptx':
            return 'fas fa-file-powerpoint';

        case 'jpg':
        case 'jpeg':
        case 'png':
        case 'gif':
        case 'bmp':
        case 'svg':
        case 'webp':
            return 'fas fa-file-image';

        case 'zip':
        case 'rar':
        case '7z':
        case 'tar':
        case 'gz':
            return 'fas fa-file-archive';

        case 'txt':
        case 'log':
        case 'rtf':
            return 'fas fa-file-alt';

        case 'mp3':
        case 'wav':
        case 'ogg':
            return 'fas fa-file-audio';

        case 'mp4':
        case 'avi':
        case 'mov':
        case 'mkv':
            return 'fas fa-file-video';

        case 'js':
        case 'php':
        case 'html':
        case 'css':
        case 'json':
        case 'xml':
            return 'fas fa-file-code';

        default:
            return 'fas fa-file';
    }
}

    var actype = '<?php echo $_SESSION['AccountObject']['accounttype'] ?>';
    var valid = '1';

function formatBytes(bytes) {
    if (!bytes || isNaN(bytes)) return '';
    var k = 1024;
    var sizes = ['B', 'KB', 'MB', 'GB'];
    var i = Math.floor(Math.log(bytes) / Math.log(k));
    return (bytes / Math.pow(k, i)).toFixed(2) + ' ' + sizes[i];
}

var _fileSizeCache = {};

function getFileSize(url, callback) {

    // use cache if available
    if (_fileSizeCache[url]) {
        callback(_fileSizeCache[url]);
        return;
    }

    fetch(url, { method: 'HEAD' })
        .then(function (res) {
            var size = res.headers.get('content-length');
            var formatted = size ? formatBytes(parseInt(size, 10)) : '';
            _fileSizeCache[url] = formatted;
            callback(formatted);
        })
        .catch(function () {
            callback('');
        });
}

	 $(document).ready(function () {
	 
           
      
	
	 $('#drpDirectory').val('<?=$_GET['id']?>').trigger("change");;
         loadDirectories();
     });
	Dropzone.options.myAwesomeDropzone = {
        paramName: "flFile", 
        url: "<?php echo  base_url() ?>EFB/UploadFile",
        acceptedFiles: ".pdf,.jpeg,.png,.doc,.docx,.xls,.csv,.rtf",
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
			  "columnDefs": [
             // Disable sorting on column index 0 and 2
        ],
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
			
			/* 
			{ data: 'id',
			 "render":function(data, type, full)
                    {
					 return   '<a target="_blank"  class="myLink" href="<?php echo base_url()?>assets/EFB/'+full['url']+
                                '" data-caption="'+full['filename'] +'">'+full['filename']+'</a>';
							 //var  filename=full['filename'];
						//return '<span class="btn btn-link" onclick="filedownload(\'' + filename + '\')">' + full['filename'] + '</span>';
					}
				
				
			}, */
		{
    data: 'id',
    render: function (data, type, full) {

        var fileUrl = "<?php echo base_url()?>assets/EFB/" + full.url;
        var sizeId  = "file-size-" + full.id;
        var icon    = getFileIcon(full.filename);

        // async size calculation
        setTimeout(function () {
            getFileSize(fileUrl, function (size) {
                var el = document.getElementById(sizeId);
                if (el) {
                    el.innerText = size;
                }
            });
        }, 0);

        return `
            <div style="display:flex; align-items:flex-start;">
                <i class="${icon}" style="font-size:18px; margin-right:8px; margin-top:3px;"></i>

                <div>
                    <a target="_blank"
                       class="myLink"
                       href="${fileUrl}"
                       data-caption="${full.filename}">
                        ${full.display_name }
                    </a>

                    <div id="${sizeId}" style="font-size:11px; color:#888;">
                        calculating…
                    </div>
                </div>
            </div>
        `;
    }
}

,
			   { data: 'revision',
				    "render":function(data, type, full)
                    {
						if (data !=null) 
					return data;
return '';				
			   }}
,
{
    data:'description',
    render:function(data){
        return data ? data : '';
    }
},
			
			   { data: 'id',orderable: false,
			   width:"60px",
				    "render":function(data, type, full)
                    {
						
						
						
							return `
    <div class="kebab-wrap">
        <span class="kebab-btn">•••</span>

        <ul class="kebab-menu">

            <li>
              <a href="#"  class="  download-link" data-file="<?php echo base_url()?>assets/EFB/'+full['url']+'" >Download</a>
            </li>


            <li>
               <a href="#" class=" kebab-action update-revision"
                    data-id="${full.id}"
                    data-revision="${full.revision || ''}">
                Update Revision</a>
            </li>
			<li>
   <a href="#" class="kebab-action edit-file"
      data-id="${full.id}"
      data-name="${full.display_name ? full.display_name : full.filename}"
      data-desc="${full.description || ''}">
      Edit
   </a>
</li>
<li class="divider"></li>
            <li>
              <a  href="#"  class="danger"  onclick="Delete(${full.id})">Delete</a>
            </li>
        </ul>
    </div>
`;
					}
				
				   
				   },
				   
				   
			/* 
			   { data: 'id',
				    "render":function(data, type, full)
                    {
						
						return '';
					}
				
				   
				   }, */
               
			   
			   ]

        });
    }
	function openRevisionModal(fileId, revision) {
    $('#revision').val(revision);
    $('#b').val(fileId);
    $('#activityLogModal').modal('show');
}

    $(document).on('click', '.update-revision', function (e) {
    e.preventDefault();
    e.stopImmediatePropagation();

    const id = $(this).data('id');
    const rev = $(this).data('revision');

    openRevisionModal(id, rev);
    $('.kebab-menu').hide();
});

     $(document).on("click",".download-link", function () {
                var fileUrl = $(this).data("file");
                var fileName =getFileCaption(fileUrl);// $(this).data("caption");
				console.log('k');
                if (!fileUrl) {
                    alert("No file URL found!");
                    return;
                }

                var link = document.createElement("a");
                link.href = fileUrl;
                link.download = fileName || "downloaded_file"; // Default name if caption is missing
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            });
	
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
	
	function filedownload(file)
	{
		
		console.log(file);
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
       
// Open kebab menu (delegated)
$(document).on('click', '.kebab-btn', function (e) {
    e.preventDefault();
    e.stopImmediatePropagation();

    const $wrap = $(this).closest('.kebab-wrap');
    const $menu = $wrap.find('.kebab-menu');

    // Close others
    $('.kebab-menu').not($menu).hide();

    // Toggle current
    $menu.toggle();

    // Ensure above modal backdrop
    $menu.css({
        'z-index': 1060,
        'position': 'absolute'
    });
});

// Click inside menu → keep open
$(document).on('click', '.kebab-menu', function (e) {
    e.stopImmediatePropagation();
});

  function SaveEditRevision()
{
    var revision = $('#revision').val();
    var fileId   = $('#b').val();

    if (!fileId) {
        alert('Invalid file');
        return;
    }

    if (revision === '') {
        alert('Please enter revision');
        return;
    }

    $.ajax({
        url: '<?php echo base_url(); ?>EFB/updateFileRevision',
        type: 'POST',
        data: {
            file_id: fileId,
            revision: revision
        },
        success: function (res) {

            if (res === 'Success') {
                $('#activityLogModal').modal('hide');
                $('#revision').val('');
                $('#b').val('0');

                // reload DataTable
                loadDirectories();
            } else {
                alert(res);
            }
        },
        error: function () {
            alert('Server error');
        }
    });
}
 $(document).on('click', function () {
    $('.kebab-menu').hide();
});
</script>