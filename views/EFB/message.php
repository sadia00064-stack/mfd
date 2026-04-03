<div class="element-wrapper">

     <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>
	 
    <div class="element-actions"></div>
    <!--<div class="element-header">Training / Quals</div>-->
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <!---<div class="sHeader2">Message Center</div>--->
                 <script>
        $(document).ready(function () {
            // Attach a click event to the button
            $('#bthd').on('click', function () {
                // Hide the button when it's clicked
                $(this).hide();
            });
        });
    </script>
            <div class="sBody">
				<div style="padding-top: 10px; padding-bottom: 20px">
					<input type="button" id="bthd" value="New Message" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="$('#dvTr').slideToggle(700);">
				</div>
                <div id="dvTr" style="display:none;" >
				
					<form method="post" action="" id="frmAddTraining" name="frmAddTraining" style='padding: 0px 10px; padding-bottom: 20px'>

                    <legend> <span>Send New Message</span></legend>
                    <div class="row">
                        
                        <div class="col-md-6">

                            <div class="form-group row">
                                <label for="" class="col-md-4"> Pilot Name <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
							<select name="drpPilot" id="drpPilot" multiple>
							 
							<?php echo $Pilots ?>
							</select>    <br><input type="checkbox" id="checkbox" > Select All

                                </div> 
                            </div>
                        </div>
                    </div>
					    <div class="row">
                        
                        <div class="col-md-6">

                            <div class="form-group row">
                                <label for="" class="col-md-4"> Subject <span class="text-danger" style=";">*</span> </label>
                                <div class="col-md-8">
                                <input type="text" tabindex="11" class="form-control" id="subject" name="subject" value="" required>
                                </div> 
                            </div>
                        </div>
                    </div>
                   
                    
                    <div class="row">
                        
                        <div class="col-md-6">

                            <div class="form-group row">
                                <label for="" class="col-md-4"> Message <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                  <textarea class="form-control" id="txNotes" name="txNotes" rows="5"></textarea>
                                </div> 
                            </div>
                        </div>
                    </div>
                     <div class="row">
                        
                        <div class="col-md-6">

                            <div class="form-group row">
                                <label for="" class="col-md-4"> File <span class="text-danger" style="display:none;"></span> </label>
                                <div class="col-md-8">
                               <input type="file" name="messageFile" id="messageFile">
                                </div> 
                            </div>
                        </div>
                    </div>
                    
           
                    <div style="padding-top: 20px">
                        <input type="button" value="Send" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveMessage()">
                    </div>
                </form>
                
				</div>

            </div>
        </div>
        
    </div>
</div>
<script type="text/javascript">
    
    var ac_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
	
	$(document).ready(function () {

      var select2Element =$("#drpPilot").select2({
		width:'300px',
        dropdownCssClass:'increasezindex'
    });

    $("#checkbox").click(function(){
      if($("#checkbox").is(':checked') ){ //select all
        $("#drpPilot").find('option').prop("selected",true);
        $("#drpPilot").trigger('change');
      } else { //deselect all
        $("#drpPilot").find('option').prop("selected",false);
        $("#drpPilot").trigger('change');
      }
  });

  
});
 
  function SaveMessage()
    {
       var txNotes = $('#txNotes').val();
       var txSubject = $('#subject').val();
   
   if(txSubject==''){
	   swal ('Subject is required');
	return false;   
   }
	  var drpPilots = $('#drpPilot').select2('data'); 

		var pids = $("#drpPilot").select2('val'); //$('#afLegType').val();
	    var pilotTitle='';
	 
		drpPilots.forEach(function (item) { 
		pilotTitle  +=item.text+","; 
		})
	 $('.bluebtn').prop('disabled', true);
	//  var legType1 = legType.text.join(',');
		//  console.log(legType1); 
      
	    var formData = new FormData();
    formData.append('message', txNotes);
    formData.append('pid', pids);
    formData.append('pilottitle', pilotTitle);
    formData.append('subject', txSubject);

    var fileInput = $('#messageFile')[0].files[0]; // Get the selected file
    if (fileInput) {
        formData.append('messageFile', fileInput); // Append file if selected
    }


       $("#loaderwrapper").show();
       $.ajax({
           type: 'POST',
           url: '<?php echo base_url(); ?>EFB/saveMessage',
		    data: formData,
			      contentType: false,
        processData: false,
          // data: {message:txNotes,pid:pids,pilottitle:pilotTitle,subject:txSubject,messageFile:fileInput},
           success: function (response) {
               $("#loaderwrapper").hide();
               $('#txNotes').val('');
               $('#subject').val('');
               swal('Message sent successfully.');
			    $('.bluebtn').prop('disabled', false);
           //  loadMessages();
           },
           error: function (response) {

               $("#loaderwrapper").hide();
               swal(response);
           }
       });
    }   
     
	/* function SaveMessage() {
    var txNotes = $('#txNotes').val();
    var txSubject = $('#subject').val();
    
    if (txSubject == '') {
        swal('Subject is required');
        return false;
    }

    var drpPilots = $('#drpPilot').select2('data');
    var pids = $("#drpPilot").select2('val'); 
    var pilotTitle = '';

    drpPilots.forEach(function (item) { 
        pilotTitle += item.text + ","; 
    });

    $('.bluebtn').prop('disabled', true);
    $("#loaderwrapper").show();

    // Create FormData to send the file
    var formData = new FormData();
    formData.append('message', txNotes);
    formData.append('pid', pids);
    formData.append('pilottitle', pilotTitle);
    formData.append('subject', txSubject);

    var fileInput = $('#messageFile')[0].files[0]; // Get the selected file
    if (fileInput) {
        formData.append('messageFile', fileInput); // Append file if selected
    }

    $.ajax({
        type: 'POST',
        url: '<?php echo base_url(); ?>EFB/saveMessage',
        data: formData,
        contentType: false,
        processData: false,
        success: function (response) {
            $("#loaderwrapper").hide();
            $('#txNotes').val('');
            $('#subject').val('');
            $('#messageFile').val(''); // Clear file input
            swal('Message sent successfully.');
            $('.bluebtn').prop('disabled', false);
        },
        error: function (response) {
            $("#loaderwrapper").hide();
            swal(response);
        }
    });
} */
</script>