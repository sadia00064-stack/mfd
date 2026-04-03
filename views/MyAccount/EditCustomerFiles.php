<script src="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.js"></script>
<style>
    .dropzone-custom {
        width: 100%;
        min-height: 200px;
        border: 2px dashed #007bff;
        border-radius: 10px;
        text-align: center;
        padding: 20px;
        background-color: #f9f9f9;
        cursor: pointer;
    }
    .dropzone-custom .dz-message {
        font-size: 18px;
        color: #007bff;
    }
</style>

<!-- Bootstrap Modal -->

    <div class="modal-dialog modal-centered" role="document" style="max-width: 800px;">
        <div class="modal-content text-center">
            <button aria-label="Close" class="close" data-dismiss="modal" type="button">
                <span class="close-label">Close Window</span>
                <span class="os-icon os-icon-close"></span>
            </button>
            <div class="onboarding-content with-gradient" style="padding: 60px 30px;">
                <h4 class="onboarding-title">Upload Files</h4>

                <!-- Dropzone Div -->
                <div id="myDropzone" class="dropzone-custom">
                    <div class="dz-message">Drag & Drop files here or click to upload</div>
                </div>
       <!-- File List -->
                <div class="file-list" id="fileList">
                    <ul></ul>
                </div>
                <div style="padding-top: 20px">
                    <button id="btnsubmit"  type="button" class="btn btn-outline-info">Upload Files</button>
                </div>
            </div>
        </div>
    </div>


<script>
Dropzone.autoDiscover = false;
var myDropzone = null; // Declare globally

// Initialize Dropzone only when modal is opened
$('#mdCustomer').on('shown.bs.modal', function () {
    if (myDropzone) {
        myDropzone.destroy(); // Destroy existing instance if reopening
    }

    myDropzone = new Dropzone("#myDropzone", {
     /*    url: "<?php echo base_url(); ?>EFB/UploadFile",
        paramName: "flFile",
        acceptedFiles: ".pdf",
        maxFiles: 10,
        autoProcessQueue: false,
        uploadMultiple: false,
        parallelUploads: 10,
        timeout: 0,
        addRemoveLinks: true, */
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
              //if(checkInput())
              //{
                  
                $('#btnsubmit').attr('disabled',true);
                $('#btnsubmit').val('Processing.....');
                myDropzone.processQueue();
             // }
              
          });

          //send all the form data along with the files:
          this.on("sending", function(data, xhr, formData) {
               // formData.append("did", $("#drpDirectory :selected").val()  );
               // formData.append("dname", $("#drpDirectory :selected").data('drname') );
                xhr.ontimeout = (()=>{
                      console.log('Server Timeout');
                });
          });
        
            this.on("queuecomplete", function (file) {
                
				//loadDirectories();
               // loadFiles($("#drpDirectory :selected").val());
                $('#btnsubmit').attr('disabled',false);
                $('#btnsubmit').val('Process Files');
                this.removeAllFiles();
            });
        }
    });

    document.getElementById("btnsubmit").addEventListener("click", function () {
        if (myDropzone.getQueuedFiles().length === 0) {
            alert("No files selected!");
            return;
        }
        this.disabled = true;
        this.innerText = "Uploading...";
        myDropzone.processQueue();
    });

    myDropzone.on("queuecomplete", function () {
        document.getElementById("btnsubmit").disabled = false;
        document.getElementById("btnsubmit").innerText = "Upload Files";
        myDropzone.removeAllFiles();
    });
}); 
</script>
