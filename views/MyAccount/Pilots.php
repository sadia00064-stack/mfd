<style> 
    .full-width{
        width:100%;
    }
    .form-desc{
        border-bottom: 0px;
        padding-bottom: 0.3rem;
        margin-bottom: 0px;
    }
    fieldset{
        margin-top: 0px;
    }
    
    .table tfoot th, .table thead th {
  
    text-transform: uppercase;
    border-top: none;
}

/* Kebab menu - dropdown must be hidden by default */
.kebab-wrap {
    position: relative;
    display: inline-block;
}
.kebab-btn {
    cursor: pointer;
    font-size: 18px;
    letter-spacing: 2px;
    padding: 4px 6px;
}
.kebab-menu {
    position: absolute;
    right: 0;
    top: 26px;
    list-style: none;
    margin: 0;
    padding: 6px 0;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
    min-width: 140px;
    box-shadow: 0 4px 12px rgba(0,0,0,.12);
    display: none;
    z-index: 9999;
}
.kebab-menu li a {
    display: block;
    padding: 8px 14px;
    font-size: 13px;
    text-decoration: none;
    color: #333;
}
.kebab-menu li a:hover {
    background: #f5f5f5;
}
.kebab-menu .divider {
    height: 1px;
    margin: 4px 0;
    background: #e5e5e5;
}
.kebab-menu .danger {
    color: #dc3545;
}
</style>

<script src="<?=site_url();?>assets/datepicker/bootstrap-datepicker.js"></script>
<link rel="stylesheet" href="<?=site_url();?>assets/datepicker/datepicker.css">
<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdNotification" role="dialog">
    </div>
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdPilotLimit" role="dialog">
    </div>
    <div  aria-hidden="true" class="onboarding-modal modal fade animated" id="mdArchive" role="dialog"  aria-hidden="true" >
      <div class="modal-dialog modal-lg">
	        

      <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
            </h5>
            <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span aria-hidden="true"> ×</span></button>
          </div>
          <div class="modal-body">
              
			  <form id="terminationForm">
	  
    <div class="row">
        <div class="col-md-12">
		 <p>
                  Are you sure you wish to archive this pilot?
              </p>
              <p class="text-danger">
                  IMPORTANT: FAA and regulatory retention periods exist for Part 135 Air Carriers.
              </p>
			  
            <div class="form-group">
                <input type="radio" id="chk_resigned" name="termination_reason" value="Resigned"> Resigned &nbsp;&nbsp;
                <input type="radio" id="chk_medical" name="termination_reason" value="Medical Disqualification"> Medical Disqualification &nbsp;&nbsp;
                <input type="radio" id="chk_prof" name="termination_reason" value="Professional Disqualification"> Professional Disqualification &nbsp;&nbsp;
                <input type="radio" id="chk_fired" name="termination_reason" value="Fired"> Fired
            </div>
        </div>
    </div>

    <!-- Conditional Fields for "Fired" -->
    <div id="firedOptions" style="display: none;">
        <div class="form-group">
            <label for="txByWho">By who</label>
            <input class="form-control" placeholder="Enter Name" type="text" id="txByWho" name="by_who">
        </div>
        <div class="form-group">
            <label>Rehireable?</label> <br>
            <input type="radio" name="rehireable" value="Yes"> Yes &nbsp;&nbsp;
            <input type="radio" name="rehireable" value="No"> No
        </div>
    </div>

    <div class="form-group">
        <label for="txDate">Date</label>
        <input class="form-control" type="text" id="txDate" name="date">
    </div>
    <div class="form-group">
        <label for="txReason">Reason</label>
        <input class="form-control" placeholder="Enter Reason" type="text" id="txReason" name="reason">
    </div>
    <p class="text-danger">
        Regulations require a reason for pilot discharge/termination, enter here if desired.
    </p>
</form>
   <div class="modal-footer">
              <button class="btn btn-secondary" data-dismiss="modal" type="button">No</button><button class="btn btn-primary" type="button" data-dismiss="modal" onclick="doArchive()">Yes</button>
          </div>
			  
			<!---  <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                          
                            <input type="checkbox" id="chk_cert_com" name="chk_cert_com"> Resigned  &nbsp;&nbsp;
                            <input type="checkbox" id="chk_cert_atp" name="chk_cert_atp" checked=""> Medical Disqualification  &nbsp;&nbsp;
                            <input type="checkbox" id="chk_cert_fli" name="chk_cert_fli" checked="">  Professional Disqualification &nbsp;&nbsp;
                            <input type="checkbox" id="chk_cert_fli" name="chk_cert_fli" checked="">  Fired 
							  <div class="form-group">
                <label for=""> By who </label>
                <input class="form-control" placeholder="Enter Reason" type="text" id="txReason">
				Rehireable?<input type="checkbox" id="chk_cert_fli" name="chk_cert_fli" checked="">  Yes &nbsp;&nbsp;
                            <input type="checkbox" id="chk_cert_fli" name="chk_cert_fli" checked="">  No 
              </div>
                        </div>
                    </div>
                </div>
				  <div class="form-group">
                <label for=""> Date </label>
                <input class="form-control" placeholder="Enter Reason" type="text" id="txReason">
              </div>
              <div class="form-group">
                <label for=""> Reason </label>
                <input class="form-control" placeholder="Enter Reason" type="text" id="txReason">
              </div>
              <p class="text-danger">
                  Regulations require reason for pilot discharge/termination, enter here if desired.
              </p>
          </div>
          <div class="modal-footer">
              <button class="btn btn-secondary" data-dismiss="modal" type="button">No</button><button class="btn btn-primary" type="button" data-dismiss="modal" onclick="doArchive()">Yes</button>
          </div>
        </div>---->
     
      </div>
    </div>
    </div>
    </div>
    <h6 class="element-header">
        Pilots
    </h6>
    <div class="element-box">
		
		<div style="padding-top: 20px">
			<input type="button" value="Add Pilot" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="window.location.href='<?php echo site_url('Management?addUser=1&pilot=1'); ?>'">
		</div>
        <legend>
            <span>All Pilots</span>
        </legend>
        <div class='form-desc'>
            <p>
             
            </p>
        </div>
        <div style="padding-left: 10px">
            <input type="radio" name="rdListType" value="0" checked /> Active  
            <input type="radio" name="rdListType" value="1" /> InActive
        </div>
        
        <div class="table-responsive" >
            <table id="tbPilots" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;" >
                 <thead class="theader" style="background-color: #1977cc;color: white;">
                     <tr>
                         <th>ID</th>
                         <th>First Name</th>
                         <th>Last Name</th>
                         <th>Username</th>
						 
                         <th>Hire Date</th>
						 <th>Medical Due</th>
                         
                         <th>Email</th>
                         <!--<th>Show Notification</th>-->
                         <th></th>
                     </tr>
                 </thead>
                 <tbody></tbody>
             </table>
    </div>
</div>

<div id="pilot_info" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
     
      </div>
      <div class="modal-body">
	     <h4 class="modal-title"> Pilot Username</h4>
      <p>

Pilot must use unique username.Pilot can have the same email as the operator just needs to be different user name.

 </p>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

    <script>
        (function() {
        var input = document.getElementById("username");
        var tick = document.getElementById("tick");
        var cross = document.getElementById("cross");
        if (!input || !tick || !cross) return;

        input.addEventListener("input", function() {
            let username = input.value.trim();
 
            if (username.length === 0) {
                tick.style.display = "none";
                cross.style.display = "none";
                input.classList.remove("valid", "invalid");
                return;
            }

            // AJAX call to check username existence
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "<?= base_url('MyAccount/check_username'); ?>", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    let response = JSON.parse(xhr.responseText);
                    if (response.exists) {
                        input.classList.add("invalid");
                        input.classList.remove("valid");
                        tick.style.display = "none";
                        cross.style.display = "inline";
                    } else {
                        input.classList.add("valid");
                        input.classList.remove("invalid");
                        tick.style.display = "inline";
                        cross.style.display = "none";
                    }
                }
            };

            xhr.send("username=" + encodeURIComponent(username));
        });
        })();
    </script>
	
<script type="text/javascript">

    
    var p_table = "";
    
    var message = '<?php echo $message ?>'; 
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;


document.addEventListener("DOMContentLoaded", function () {
    let today = new Date();
    let formattedDate = ('0' + (today.getMonth() + 1)).slice(-2) + '/' + 
                        ('0' + today.getDate()).slice(-2) + '/' + 
                        today.getFullYear();
    document.getElementById("txDate").value = formattedDate;
});


    $(document).ready(function () {
		   $("#txDate").datepicker({
        dateFormat: "mm/dd/yy",
        changeMonth: true,
        changeYear: true
    });
	
        loadPilotsTable();
          
		    $("input[name='termination_reason']").change(function () {
        if ($("#chk_fired").is(":checked")) {
            $("#firedOptions").show();
        } else {
            $("#firedOptions").hide();
        }
    });
		
        $('input[name=rdFlightType]').change(function() {
            var selected = $("input:radio[name='rdFlightType']:checked").val();
            if(selected>2)
            {
                $('#dvFlightLimit').hide();
                $('#dvCustomLimit').show();
                
            }
            else 
            {
                $('#dvCustomLimit').hide();
                loadLimitTypeDetails(selected);
                $('#dvFlightLimit').show();
            }
        });
        
        
        $('input[name=rdListType]').change(function() {
                loadPilotsTable();
        });
        
        if(actype==2)
        {
            $('#rdUserDefined').css('display','none');
        }
        if(message != '')
        {
            swal(message);
        }
    });
    
    function loadLimitTypeDetails(id)
    {
         $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/LimitTypeDetails_req/'+id,
            data: {},
            success: function (response) {
                try
                {
                    
                    $("#loaderwrapper").hide();
                    var details = JSON.parse(response);
                    //Load rows 
                    $("#tbFlightLimits > tbody").html("");
                    $.each(details, function (key, det) {
                        var rw = '<tr><td>'+det.limit_type_name+'</td>'+
                                '<td>'+det.frequency_type+'</td>'+
                                '<td>'+det.frequency+'</td>'+
                                '<td>'+det.limits + '</td> </tr>';
                        $("#tbFlightLimits > tbody").append(rw);
                    });
                }
                catch
                {
                    swal('Unable to load details, please try again');
                    $("#loaderwrapper").hide();
                    console.log(response);
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to load details, please try again');
            }
        });
    }
    function addCustomLimit()
    {
        var trhtml = $("#tbCustomLimit tbody tr:first").html();
            $("#tbCustomLimit tbody").append("<tr class='row'>" + trhtml + "</tr>");
    }
    
    
    function loadPilotsTable()
    {
        var archive = $("input:radio[name='rdListType']:checked").val();
        $('#tbPilots').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>MyAccount/getPilots_req?Archive="+archive;
        p_table = $("#tbPilots").DataTable({
            "bRetrieve": true,
            //"bProcessing": true,
            "sAjaxSource": lurl,"bLengthChange": false,
//            "order": [[ 0, 'desc' ]],
            "pageLength": 25,
            "aoColumns": [
                
                { data: 'ids' },
                { data: 'firstname' },
                { data: 'lastname' },
                { data: 'username' },
                {
                        "data": 'datecreated',
                        "render":function(data)
                        {
                            return moment(data).format('MM/DD/YYYY');
                        }
                },
                    
					{ data: 'due', "render":function(data)
                        {
						if(data==null)
							return '';
						else 
                            return moment(data).format('MM/DD/YYYY');
                        } },
              /*   { 
                    data: 'isarchived',
                    "render": function (data, type, full) {
                        if('<?php echo $_SESSION['AccountType']?>'!==4 && '<?php echo $_SESSION['AccountType']?>' !==5)
                        {
                            if(data === '1')
                            {
                                return '<span  class="btn btn-link" onclick="UnArchive('+full['pilotid']+')">UnArchive</span>';
                            }
                            return '<span class="btn btn-link" onclick="Archive('+full['pilotid']+')">Archive</span>';
                        }
                        return ''; 
                    }
                }, */
                
                { data: 'email',sWidth: "25%", },
                
              { 
                data: 'pilotid',
                orderable: false,
                "render": function (data, type, full) {
                    // Get account type and archive status
                    const accountType = '<?php echo $_SESSION['AccountType']?>';
                    const isArchived = full['isarchived'] === '1';
                    
                    // Determine archive action text and class
                    const archiveAction = isArchived ? 'UnArchive' : 'Archive';
                    const archiveClass = isArchived ? '' : 'danger';
                    
                    // Build the kebab menu structure
                    let menuItems = '';
                    
                    // For users with full permissions (not type 4 or 5)
                    if(accountType !== '4' && accountType !== '5') {
                        menuItems = `
                            <li>
                                <a href="<?php echo base_url(); ?>/MyAccount/EditPilot/${data}">
                                    Edit
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo base_url(); ?>/MyAccount/detailsPilot/${data}">
                                    Details
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" 
                                   onclick="${archiveAction}(${full['pilotid']})" 
                                   class="${archiveClass}">
                                    ${archiveAction}
                                </a>
                            </li>
                        `;
                    } 
                    // For limited users (type 4 or 5) - only show archive/unarchive
                    else {
                        menuItems = `
                            <li>
                                <a href="#" 
                                   onclick="${archiveAction}(${full['pilotid']})" 
                                   class="${archiveClass}">
                                    ${archiveAction}
                                </a>
                            </li>
                        `;
                    }
                    
                    // Return the complete kebab menu
                    return `
                        <div class="kebab-wrap">
                            <span class="kebab-btn">•••</span>
                            <ul class="kebab-menu">
                                ${menuItems}
                            </ul>
                        </div>
                    `;
                }
            }
            ]

        });
    }
    
    function ShowNotifications(pid)
    {
        
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/getPilotNotifiaction_req/'+pid,
            data: {},
            success: function (response) {
                try
                {
                    
                    $("#loaderwrapper").hide();
                    $('#mdNotification').html(response);
                    $('#mdNotification').modal('show');
                }
                catch
                {
                    $("#loaderwrapper").hide();
                    console.log(response);
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to load notification, please try again');
            }
        });
    }
    
    function ShowFlightLimits(pid)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/getPilotFlightLimit_req/'+pid,
            data: {},
            success: function (response) {
                try
                {
                    
                    $("#loaderwrapper").hide();
                    $('#mdPilotLimit').html(response);
                    $('#mdPilotLimit').modal('show');
                }
                catch
                {
                    $("#loaderwrapper").hide();
                    swal('Unable to load Flight Limit, please try again');
                    console.log(response);
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to load notification, please try again');
            }
        });
    }
    //GroundFlight
    function GroundFlight(pid)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        if(confirm('Are you sure you want to Ground this pilot?')==false)
        {
            return; 
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/GroudPilot_req/'+pid,
            data: {},
            success: function (response) {
                if(response==="Success")
                {
                    swal('Pilot Grounded successfully');
                }
                else 
                {
                    swal('Unable to ground pilot, please try again');
                    console.log(response);
                }
                $("#loaderwrapper").hide();
                p_table.ajax.reload();
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to ground pilot, please try again');
            }
        });
    }
    
    
    function ActivateFlight(pid)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        if(confirm('Are you sure you want to Activate this pilot?')==false)
        {
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/Activate_req/'+pid,
            data: {},
            success: function (response) {
                if(response==="Success")
                {
                    swal('Pilot Activated successfully');
                }
                else 
                {
                    swal('Unable to activate pilot, please try again');
                    console.log(response);
                }
                $("#loaderwrapper").hide();
                p_table.ajax.reload();
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to activate pilot, please try again');
            }
        });
        
    }
    
    var pilotid = '';
    function Archive(pid)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
 
        pilotid = pid; 
        $('#mdArchive').modal('show');

    }
    
	function doArchive() {
    var formData = {
        termination_reasons: [],
        by_who: $("#txByWho").val(),
        rehireable: $("input[name='rehireable']:checked").val(),
        date: moment($("#txDate").val()).format("YYYY-MM-DD"), //$("#txDate").val(),
        reason: $("#txReason").val(),
		pid:pilotid
    };

    // Collect selected termination reasons
    $("input[name='termination_reason']:checked").each(function () {
        formData.termination_reasons.push($(this).val());
    });

    // If "Fired" is not selected, remove related fields
    if (!$("#chk_fired").is(":checked")) {
        delete formData.by_who;
        delete formData.rehireable;
    }

    // Send data to backend as JSON
    $.ajax({
      url: '<?php echo base_url(); ?>MyAccount/saveTerminationData', // Update with actual backend URL
        type: "POST",
        contentType: "application/json",
        data: JSON.stringify(formData),
        success: function (response) {
			// loadPilotsTable();
			alert("Archived successfully!");
			if(response.status=="success")
            alert("Data saved successfully!");
		 p_table.ajax.reload();
        },
        error: function (xhr, status, error) {
            alert("Error: " + error);
        }
    });
}

    /* function doArchive()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        if($('#txReason').val() ==''  || pilotid == '')
        {
            swal('Please check your input');
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/ArchivePilot',
            data: {pid:pilotid, reason: $('#txReason').val()},
            success: function (response) {
                if(response==="Success")
                {
                    swal('Pilot Archived successfully');
                }
                else 
                {
                    swal('Unable to Archive pilot, please try again');
                    console.log(response);
                }
                $("#loaderwrapper").hide();
                p_table.ajax.reload();
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to Archive pilot, please try again');
            }
        });
    }
     */
    
    function UnArchive($pid)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/UnArchivePilot',
            data: {pid:$pid},
            success: function (response) {
                if(response==="Success")
                {
                    swal('Pilot UnArchived successfully');
                }
                else 
                {
                    swal('Unable to UnArchived pilot, please try again');
                    console.log(response);
                }
                $("#loaderwrapper").hide();
                p_table.ajax.reload();
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to UnArchived pilot, please try again');
            }
        });
    }
    
    function AddPilot()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        //Check details 
        if($('#txFirstName').val() == ''|| $('#username').val() == '' || $('#pass').val() == ''|| $('#txLastName').val() == '')
        {
            swal('Please check the pilot details');
            return; 
        }
		if( $('#txPilotEmail').val() == '')
		{ swal('Pilot Email is required');
            return; }

			var pass1 = $('#pass').val();
			var pass2 = $('#confpass').val();
			if(pass1 != '' && pass1 != pass2) {
			swal('Password  and confirm password should be same');
			return; 
			}

		if (!($('#pass').attr('value') == $('#confpass').attr('value'))) {
		  swal('Password  and confirm password should be same');
            return; 
		
		} 
      ///  if($('#txTTPrior').val() == '' || $('#txTR2Months').val() == '' || $('#txHF12Months').val() == '' || $('#txHF6Months').val() == '' || $('#txHF3Months').val() == '')
      ///  {
         //   swal('Please check the Pre-Signup Details');
          //  return; 
        //}
        
        var ftLimitType = $("input:radio[name='rdFlightType']:checked").val();
        var CustomLimits = [];
        if(ftLimitType == null)
        {
            swal('Please Flight Time Limit type');
            return; 
        }
        
      
        var mFreqType = $("input:radio[name='rdFreqType']:checked").val();
        if(mFreqType == null)
        {
            swal('Please select a medical frequency type');
            return; 
        }
        
        var frmData = {};
        var p_info = $('#frmAddPilot').serializeArray({ checkboxesAsBools: true });
        $.each(p_info, function (key, input) {

             frmData[input.name] = input.value;

        });
          //Do another check for custom limit 
        if(ftLimitType == 3)
        {
             $("#tbCustomLimit tbody tr").each(function (i, row) {
                var ftype = $(".txCFtype :selected", row);
                var freq = $(".txCFreq", row);
                var limit = $(".txLimit", row);

                if (ftype.val() != '' && freq.val() != '' &&  limit.val() != '')
                    CustomLimits.push({ FrequencyType: ftype.val(), Frequency: freq.val(), Limit: limit.val() });
                });
                
            if( $.isEmptyObject(CustomLimits)   )
            {
                swal('Please add at least one custom flight limit');
                return; 
            }
        }
        
        $('#txCustomLimit').val( JSON.stringify(CustomLimits) );  
        //console.log(frmData);
        $('#frmAddPilot').submit();
    }
    
    function clearField()
    {
        $('#txFirstName').val('');
        $('#txLastName').val('');
        $('#txPilotEmail').val('');
        $('#txTTPrior').val('');
        $('#txTR2Months').val('');
        $('#txHF12Months').val('');
        $('#txHF6Months').val('');
        $('#txHF3Months').val('');
        $('#tbCustomLimit tbody tr:not(:first)').remove();
        
    }
		$(document).on('click', '.kebab-btn', function (e) {
    e.stopPropagation();

    const $menu = $(this).siblings('.kebab-menu');

    // close all other menus
    $('.kebab-menu').not($menu).hide();

    // toggle current menu
    $menu.toggle();
});

$(document).on('click', function () {
    $('.kebab-menu').hide();
});
</script>