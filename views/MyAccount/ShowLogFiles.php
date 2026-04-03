<style> 
    .section{
        width:100%;
    }
	.edit-label{
		    position: absolute;
    top: 15px;
    left: 20px;
    float: none;
    z-index: 999;
    color: #111;
    opacity: 1;
    text-shadow: none;
    font-weight: bold;
	}
</style>

<div class="modal-dialog modal-centered" role="document" style="max-width: 800px;">
    <div class="modal-content text-center">
	
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
            <h4 class="onboarding-title">
                Attached Documents
            </h4>
             
<form id="uploadForm" enctype="multipart/form-data">
<table><tr><td>
    <input type="hidden" name="flight_leg_id" value="<?=$flightlog;?>">
    <input type="file" name="trip_files[]" multiple>
    </td><td><input type="text" class="form-control " name="trip_titles[]" placeholder="Title for file "> 
  </td><td>
    <button type="submit" class="btn btn-primary">Upload</button>
</td>	</tr></table>
</form>

<div id="uploadStatus"></div>
 
            <?
			/*
    $count=1;
    if (!empty($files)) {
      
        foreach ($files as $file) {
            echo "<li>$count - <a href='".site_url()."assets/flightlog/" .$file['file_name']. "' target='_blank'>" . $file['title'] . "</a></li>";
        
		$count++;
		}
        echo "</ul>";
    } else {
        echo "<p>No files found for this flight.</p>";
    }
			*/
			?>
			<table class="table table-striped table-lightfont no-footer dataTable" id="filesTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            
            <th>Action</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
<script>
 flight_leg_id = <?=$flightlog;?>;

function loadFiles() {
        $.getJSON("<?php echo site_url('MyAccount/list_trip_files/'); ?>" + flight_leg_id, function(res) {
        if (res.status === "success" && res.files.length > 0) {
            let rows = "";
            res.files.forEach(file => {
                rows += `
                    <tr>
                        <td>${file.id}</td>
                        <td> <a href="<?=site_url();?>/assets/flightlog/${file.file_name}" target="_blank" >
    ${file.title}
  </a></td>
                       
                        <td><button  class="btn btn-primary" onclick="deleteFile(${file.id})">Delete</button></td>
                    </tr>`;
            });
            $("#filesTable tbody").html(rows);
        } else {
            $("#filesTable tbody").html(
                `<tr><td colspan="3" style="text-align:center; color:red;">No files found for this flight</td></tr>`
            );
        }
    });
}

function deleteFile(id) {
    if (confirm("Are you sure you want to delete this file?")) {
        $.post("<?php echo site_url('MyAccount/delete_trip_file/'); ?>" + id, function(res) {
            let response = JSON.parse(res);
            alert(response.message);
            loadFiles();
        });
    }
}


$("#uploadForm").on("submit", function(e) {
    e.preventDefault();
    $.ajax({
        url: "<?php echo site_url('MyAccount/upload_trip_files'); ?>",
        type: "POST",
        data: new FormData(this),
        processData: false,
        contentType: false,
        success: function(res) {
           // let response = JSON.parse(res);
			 loadFiles();
			 if(res=="success")
			  $("#uploadStatus").html("<p style='color:green;'> File uploaded successfully.</p>");
		  else 
			  $("#uploadStatus").html("<p style='color:red;'> File not uploaded successfully.</p>");
          /*   if (response.status === 'success') {
                $("#uploadStatus").html("<p style='color:green;'>" + response.message + "</p>");
				
            } else {
                $("#uploadStatus").html("<p style='color:red;'>" + response.message + "</p>");
            } */
        }
    });
});
// Initial load
loadFiles();
</script>
       </div>
</div>