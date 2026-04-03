<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    <div class="element-actions"></div>
    <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>
    
    <div class="element-box">        
        
		
		<div style="padding-top: 10px; padding-bottom: 20px">
			<input type="button" value="Add Flight Time Limit" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="$('#dvAddLimit').slideToggle(700);">
		</div>
	<?
	function formatTime($data) {
    $data = str_replace(",", "", $data);
    $int = floor($data);
    $dec = $data - $int;
    $min = round($dec * 60);

    return leftPad($int, "0", 2) . ":" . leftPad($min, "0", 2);
}

function leftPad($str, $padStr, $length) {
    return str_pad($str, $length, $padStr, STR_PAD_LEFT);
}



	?>	
		
		<!------>
		<div class="container-fluid"><!---
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-5">Date : 7/11/2022</h4>

                <div class="hori-timeline" dir="ltr">
                    <ul class="list-inline events">
                        <li class="list-inline-item event-list">
                            <div class="px-4">
                               
                                <p class="text-muted">ETA 12:00</p>
                                <p class="text-muted">ETD 12:00</p>
                              
                            </div>
                        </li>
						  <li class="list-inline-item event-list">
                            <div class="px-4">
                                <p class="text-muted">ETA 12:00</p>
                               
                                <p class="text-muted">ETD 12:00</p>
                              
                            </div>
                        </li>
						
						  <li class="list-inline-item event-list">
                            <div class="px-4">
                                 <p class="text-muted">ETA 12:00</p>
                               
                                <p class="text-muted">ETD 12:00</p>
                              
                            </div>
                        </li>
						  <li class="list-inline-item event-list">
                            <div class="px-4">
                                 <p class="text-muted">8 Hours Fly</p>
                               
                                <p class="text-muted">Required Rest</p>
                              
                            </div>
                        </li>
						
                      
                    </ul>
                </div>
            </div>
        </div>
        <!-- end card -->
   <!-- </div>
</div>---->

<style>
.detail{
	
    float: left;
    border: 1px solid #d4d4d4;
    border-radius: 2px;
    padding: 20px;
    position: relative;
    -webkit-box-shadow: 0 1px 6px rgb(0 0 0 / 18%);
    box-shadow: 0 1px 6px rgb(0 0 0 / 18%);
}
.hori-timeline .events {
    border-top: 3px solid #e9ecef;
}
.hori-timeline .events .event-list {
    display: block;
    position: relative;
    text-align: center;
    padding-top: 70px;
    margin-right: 0;
}
.hori-timeline .events .event-list .event-date {
    position: absolute;
    top: 38px;
    left: 0;
    right: 0;
    width: 95px;
    margin: 0 auto;
    border-radius: 4px;
    padding: 2px 4px;
}
@media (min-width: 1140px) {
    .hori-timeline .events .event-list {
        display: inline-block;
        width: 24%;
        padding-top: 45px;
    }
	.hori-timeline .events .event-list {
    display: inline-block;
    width: 24%;
    padding-top: 45px;
    background: white;
}

    .hori-timeline .events .event-list .event-date {
        top: -12px;
    }
}
.bg-soft-primary {
    background-color: rgba(64,144,203,.3)!important;
}
.bg-soft-success {
    background-color: rgba(71,189,154,.3)!important;
}
.bg-soft-danger {
    background-color: rgba(231,76,94,.3)!important;
}
.bg-soft-warning {
    background-color: rgba(249,213,112,.3)!important;
}
.card {
    border: none;
    margin-bottom: 24px;
    -webkit-box-shadow: 0 0 13px 0 rgba(236,236,241,.44);
    box-shadow: 0 0 13px 0 rgba(236,236,241,.44);
}






</style>
		<!------>
					
        <div class="section" id="dvAddLimit" style="display: none">
            <div class="sHeader2">Add Pilot Flight Limit</div>
                
            <div class="sBody" style="padding-left:20px; padding-right: 20px">
                <form id="frmAddLimit" action="">
                      <div class="row">
					        <div class="col-md-6">
                              <div class="form-group row">
                                  <label class="col-md-4"> Pilot </label>
                                  <div class="col-md-8">
                                      <?php echo $Pilots ?>
                                  </div>
                              </div>

                          </div>
						  
                    <div class="col-md-12">
                        <div class="form-group">
                            <fieldset>
                                <input type="radio"  value="1" name="rdFlightType" /> Use PART 135 Scheduled Limits  <br /> <br />
                                <input type="radio"  value="2" name="rdFlightType"  /> Use PART 135 Non Scheduled Limits <br /> <br />
                                <input type="radio"  value="3" name="rdFlightType" /> User Defined  <br /> <br />
                            </fieldset>
                        </div>
                    </div>
					
                </div>
                <div class="row" id="dvFlightLimit" style="display: none">
                    <div class="col-md-12">
                        <div class="table-responsive" style="font-size:11px">
                            <table id="tbFlightLimits" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px; margin-bottom: 35px;">
                                <thead class="theader" style="background-color: #1977cc;color: white;">
                                    <tr>
                                        <th>Limit Type</th>
                                        <th>Frequency Type</th>
                                        <th>Frequency</th>
                                        <th>Limits</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
				   <div id="dvCustomLimit" style="display: none">
                    <div class="row" style="display:none;">
					 <div class="col-md-6">
                              <div class="form-group row">
                                  <label class="col-md-4"> Title of the Limit </label>
                                  <div class="col-md-8">
                                        <input type="text" class="form-control" id="txTitleLimit" name="txTitleLimit" placeholder="Title of the Limit" />
                                 
                                  </div>
                              </div>

                          </div>
                          </div>
						               
										  
						  <div class="row">
                    
                          <div class="col-md-6">

                              <div class="form-group row">
                                  <label for="" class="col-md-4"> Is Limited to Fly </label>

                                  <div class="col-md-8">
                                      <input type="number" class="form-control" id="txLimit" name="txLimit" placeholder="Number of Hours" />
                                  </div>
                              </div>
                          </div>
                    </div>

                    <div class="row">
					          <div class="col-md-6">

                              <div class="form-group row">
                                  <label for="" class="col-md-4"> Within A Period Of </label>

                                  <div class="col-md-8">
                                      <input type="number" class="form-control" id="txFrequency" name="txFrequency" placeholder="1,2,3,4,5,......." />
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-6">
                              <div class="form-group row">
                                  <label class="col-md-4"> Type of Period </label>
                                  <div class="col-md-8">
                                       <select class="form-control" id="drpLType" name="drpLType">
                                            <option value="Years">Years</option>
                                            <option value="Months">Months</option>
                                            <option value="Quarters">Quarters</option>
                                            <option value="Days">Days</option>
                                            <option value="Hours">Hours</option>
                                        </select>
                                  </div>
                              </div>

                          </div>
                
                    </div>
                   
                    </div>
 <div style="padding-top: 20px">
                        <input type="button" value="Save" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="AddLimit()">
                    </div>
                </form>
				    <table id="tbHiddenLimit" style="width: 100%; display: none">
                            <tr class="row">
                                <input type="hidden" id="hdID" class="hdID" value="-id"/>
                                <td class="col-md-4">
                                    <div class="form-group">
                                        <label for="" > Frequency Type</label>
                                        <select class="form-control txCFtype" id="txCFtype" name="txCFtype" value="-type" data-dt="-id">
                                            <option value="Years">Years</option>
                                            <option value="Months">Months</option>
                                            <option value="Quarters">Quarters</option>
                                            <option value="Days">Days</option>
                                            <option value="Hours">Hours</option>
                                        </select>
                                    </div>

                                </td>
                                <td class="col-md-4">

                                    <div class="form-group">
                                        <label for=""> Frequency </label>
                                        <input type="number" class="form-control txCFreq" id="txCFreq" value="-11" />
                                    </div>
                                </td>
                                <td class="col-md-3">

                                    <div class="form-group">
                                        <label for=""> Limit(Hrs.)</label>
                                        <input type="number" class="form-control txLimit" id="txLimit" value="-100" />
                                    </div>
                                </td>
                                <td class="col-md-1">
                                    <button class="btn btn-outline-danger full-width" type="button" style="margin-top: 27px;" onclick='deleteLimit(-id)' title="Delete Limit">x</button>
                                </td>
                            </tr>
                        </table>
            </div>
        </div>
        
        
         <div class="section" id="dvPilotHour"  style="display: none">
            <div class="sHeader2">Pilot Hours - By Regulatory Limits</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbPilotHours" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Pilot Name</th>
                                <th>Previous 3 months</th>
                                <th>Previous 6 months</th>
                                <th>Previous year</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
        
        
         <div class="section" style="display: none">
            <div class="sHeader2" id="dvActivity">My Activity</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbActivity" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Pilot Name</th>
                                <th>Hours (8hrs) HH:MM</th>
                                <th>Hours (3mos) HH:MM</th>
                                <th>Hours (6mos) HH:MM</th>
                                <th>year HH:MM</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
         
         
         <div class="section" id="dvFlightTimeRemaining"  style="display: none">
            <div class="sHeader2">Flight Time Remaining</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbFlightTimeRem" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Pilot</th>
                                <th>Limit</th>
                                <th>Hours Flown</th>
                                <th>Remaining Time</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
         
         <div class="section" id="dvPilotFTCLimit"  >
        
			<?
					 
					 foreach ($pilotsArr as $object) 
					 {
						// var_dump($object);
					?>
					<h2><? echo($object[0][0]["PilotName"]);?></h2>
					<div class="sHeader2">Pilot Flight Time</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbPilotFTCLimit_<?=$object[0][0]["PilotName"];?>" width="100%" class=" tbPilotFTCLimit table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                               
                                <th>Limit</th>
                                <th>Accumulated</th>
                                <th>Remaining</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead><tbody>
						<?php
						//var_dump($object[0]);
						$recordFlight=$object[0];
    foreach ($recordFlight as $property => $value) {   ?>
	<tr>
	<td><?   if($value["label"]!='') echo ($value["label"]);  echo ($value["LimitType"]);?></td>
	<td><? echo (formatTime($value["HoursFlown"]));?></td>
	<td><? echo (formatTime($value["HoursLeft"]));?></td>
	<td><span class="btn btn-link" onclick="Edit(<?=$value["id"]?>)">Edit</span></td>
	<td><span class="btn btn-link" onclick="Delete(<?=$value["id"]?>)">Delete</span></td>

	</tr>
	
					 <? } ?> 
				      </tbody>
                    </table>	 
	</div>				 
	</div>				 
					 
					 <? } ?>
                 
               
            </div>
        
        
        
    </div>
</div>

<script type="text/javascript">
    
    var sh_table = '';
    var pq_table = '';
    var ph_table = '';
    var ac_table = '';
    var m_table = '';
    var fr_table = '';
    var cl_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
	    function LoadCustomLimit(nlimit, olimit)
    {
        var trhtml = $("#tbHiddenLimit tbody tr:first").html();
        if(nlimit !== olimit)
        {
            $('#tbCustomLimit tbody tr').remove(); //Remove all rows
            nhtml = trhtml.replace("-type","");
            nhtml = nhtml.replace("-11","");
            nhtml = nhtml.replace("-100","");
            nhtml = nhtml.replace("-id","");
            nhtml = nhtml.replace( new RegExp('-id', 'g'),'');
            $("#tbCustomLimit tbody").append("<tr class='row'>" + nhtml + "</tr>");
        }
       // $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/PilotLimitDetails_req',
            data: {nlimit:nlimit, olimit:olimit, pilotid:pilotid},
            success: function (response) {
                try
                {

                  //  $("#loaderwrapper").hide();
                    var details = JSON.parse(response);
                    //Load rows
                    var rows = '';
                    if(!$.isEmptyObject(details))
                    {
                        $('#tbCustomLimit tbody tr').remove(); //Remove all rows
                    }
                    $.each(details, function (key, det) {
                           // console.log(det);
                            nhtml = trhtml.replace("-type",det.frequency_type);
                            nhtml = nhtml.replace("-11",det.frequency);
                            nhtml = nhtml.replace("-100",det.limits);
                            nhtml = nhtml.replace( new RegExp('-id', 'g'),det.id);
                            $("#tbCustomLimit tbody").append("<tr class='row'>" + nhtml + "</tr>");
                            $('.txCFtype[data-dt="'+det.id+'"]').val(det.frequency_type).trigger('change');

                    });
                }
                catch
                {
                    $('#tbCustomLimit tbody tr').remove(); //Remove all rows
                    nhtml = trhtml.replace("-type","");
                    nhtml = nhtml.replace("-11","");
                    nhtml = nhtml.replace("-100","");
                    nhtml = nhtml.replace( new RegExp('-id', 'g'),det.id);
                    $("#tbCustomLimit tbody").append("<tr class='row'>" + nhtml + "</tr>");
                    swal('Unable to load details, please try again');
                    $("#loaderwrapper").hide();
                  //  console.log(response);
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to load details, please try again');
            }
        });
    }
	    function loadLimitTypeDetails(nlimit, olimit)
    {
		        var pilotid = $("#drpPilot").children("option:selected").val();
//$("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/PilotLimitDetails_req',
            data: {nlimit:nlimit, olimit:olimit, pilotid:pilotid},
            success: function (response) {
                try
                {

                    $("#loaderwrapper").hide();
                    var details = JSON.parse(response);
                    console.log(details);
                    //Load rows
                    $("#tbFlightLimits > tbody").html("");
                    $.each(details, function (key, det) {
                        var rw = '<tr><td>'+det.label+'</td>'+
                                '<td>'+det.frequency_type+'</td>'+
                                '<td>'+det.frequency+'</td>'+
                                '<td>'+det.limits + '</td>';//</tr>';
                        var del = '<td></td>';
                        if(det.limit_type_id == '3')
                        {
                            del = '<td> <button type="button" class="btn btn-sm btn-danger" onclick="deleteLimit('+det.id+
                                    ')" title="Delete Flight Limit">'+
                                    '<i class="fa fa-times"></i></button> </td>';
                        }
                        rw += (del + '</tr>');

                        $("#tbFlightLimits > tbody").append(rw);
                    });
                }
                catch
                {
                    swal('Unable to load details, please try again');
                    $("#loaderwrapper").hide();
                   // console.log(response);
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to load details, please try again');
            }
        });
    }
	    var currentLimitType = '<?php echo $Pilot->flighttimelimittype ?>';
     $(document).ready(function () {
		 
		   $('input[name=rdFlightType]').change(function() {
            var selected = $("input:radio[name='rdFlightType']:checked").val();
            if(selected>2)
            {
                $('#dvFlightLimit').hide();
                if(currentLimitType == 3)
                {
                    //Get existing limits
                    LoadCustomLimit(3, 3);
                }
                else
                {
                    LoadCustomLimit(3, currentLimitType);
                }
                $('#dvCustomLimit').show();
            }
            else
            {
                $('#dvCustomLimit').hide();
                loadLimitTypeDetails(selected, currentLimitType);
                $('#dvFlightLimit').show();
            }
        });
         if(actype == 1)
         {
             
           // loadPilotHoursTable();
			  $(".tbPilotFTCLimit").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true
			 });
			
            //loadRemFlightTable();
         }
         else 
         {
            loadActivityTable();
            loadCustomLimitTable();
         }
         
     });
    function LoadCustomLimit(nlimit, olimit)
    {
		  var pilotid = $("#drpPilot").children("option:selected").val();
        var trhtml = $("#tbHiddenLimit tbody tr:first").html();
        if(nlimit !== olimit)
        {
            $('#tbCustomLimit tbody tr').remove(); //Remove all rows
            nhtml = trhtml.replace("-type","");
            nhtml = nhtml.replace("-11","");
            nhtml = nhtml.replace("-100","");
            nhtml = nhtml.replace("-id","");
            nhtml = nhtml.replace( new RegExp('-id', 'g'),'');
            $("#tbCustomLimit tbody").append("<tr class='row'>" + nhtml + "</tr>");
        }
       // $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/PilotLimitDetails_req',
            data: {nlimit:nlimit, olimit:olimit, pilotid:pilotid},
            success: function (response) {
                try
                {

                  //  $("#loaderwrapper").hide();
                    var details = JSON.parse(response);
                    //Load rows
                    var rows = '';
                    if(!$.isEmptyObject(details))
                    {
                        $('#tbCustomLimit tbody tr').remove(); //Remove all rows
                    }
                    $.each(details, function (key, det) {
                           // console.log(det);
                            nhtml = trhtml.replace("-type",det.frequency_type);
                            nhtml = nhtml.replace("-11",det.frequency);
                            nhtml = nhtml.replace("-100",det.limits);
                            nhtml = nhtml.replace( new RegExp('-id', 'g'),det.id);
                            $("#tbCustomLimit tbody").append("<tr class='row'>" + nhtml + "</tr>");
                            $('.txCFtype[data-dt="'+det.id+'"]').val(det.frequency_type).trigger('change');

                    });
                }
                catch
                {
                    $('#tbCustomLimit tbody tr').remove(); //Remove all rows
                    nhtml = trhtml.replace("-type","");
                    nhtml = nhtml.replace("-11","");
                    nhtml = nhtml.replace("-100","");
                    nhtml = nhtml.replace( new RegExp('-id', 'g'),det.id);
                    $("#tbCustomLimit tbody").append("<tr class='row'>" + nhtml + "</tr>");
                    swal('Unable to load details, please try again');
                    $("#loaderwrapper").hide();
                  //  console.log(response);
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to load details, please try again');
            }
        });
    }
    function AddLimit()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        //Verify input 
        if($('#drpPilot').val() === '-1')
        {
            swal('Please select  pilot');
            return; 
        }
	 if (!$('input[name=rdFlightType]:checked').length) {
                // None of the radio buttons are checked
                swal("Please select flight limit");
				return;
            } 
			var selectedValue = $('input[name=rdFlightType]:checked').val();
            if(selectedValue==3) {
        if($('#txLimit').val() === '')
        {
            swal('Please input limit hours');
            return; 
        }
        if($('#txFrequency').val() === '')
        {
            swal('Please input frequency');
            return; 
        }
			}
      
        var raw = $('#frmAddLimit').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/SaveAddLimit',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Flight Time Limit saved successfully');
					location.reload();
					
                    if(fr_table != '')
                    {
                        fr_table.ajax.reload();
                    }
                    
                    if(cl_table != '')
                    {
                        cl_table.ajax.reload()
                    }
					$('#dvAddLimit').slideToggle(700);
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
    function loadPilotHoursTable()
     {
         $('#dvPilotHour').show();
            $('#tbPilotHours').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/getPilotHours_req";
            ph_table = $("#tbPilotHours").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
            { data: 'pilotname' },
            { data: 'TmTFtime'},
            { data: 'SmTFtime'},
            { data: 'OyTFtime'}
            ]

        });
    }
    
    //tbActivity
      
    function loadActivityTable()
     {
            $('#dvActivity').show();
            $('#tbActivity').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/getActivity_req";
            ac_table = $("#tbActivity").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
            { data: 'pilotname' },
            { data: 'EhTFtime'},
            { data: 'TmTFtime'},
            { data: 'SmTFtime'},
            { data: 'OyTFtime'},
            { data: 'OyTFtime'}
            ]

        });
    }
    
    function loadRemFlightTable()
    {
       // $('#dvPilotFTCLimit').show();
        $('.tbPilotFTCLimit').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/GetAllPilotLimits_req";
            fr_table = $(".tbPilotFTCLimit").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
            { data: 'PilotName' },
            { data: 'LimitType'},
            { 
				data: 'HoursFlown', 
				render:function(data)
				{
                                    //return data;
                                    //remove comma
                                    data= data.toString().replace(",","");
                                    var int = Math.floor(data);
                                    var dec = data - int; 
                                    var min =Math.round(dec*60);
                                    
                                    return leftpad(int,"0",2) + ":"+leftpad(min,"0",2);
				}
			},
            { 
				data: 'HoursLeft', 
				render:function(data)
				{
                                    //return data; 
                                    data= data.toString().replace(",","");
                                    var int = Math.floor(data);
                                    var dec = data - int; 
                                    var min =Math.round(dec*60);
                                    
                                    return leftpad(int,"0",2) + ":"+leftpad(min,"0",2);
				}
			
			},
            { 
                data: 'id',
                "render":function(data)
                {
                    if(actype != 5)
                    {
                        return '<span class="btn btn-link" onclick="Edit('+data+')">Edit</span>';
                    }
                    return '';
                }
            },
            
            { 
                data: 'id',
                "render":function(data)
                {
                    if(actype != 5)
                    {
                        return '<span class="btn btn-link" onclick="Delete('+data+')">Delete</span>';
                    }
                    return '';
                }
            }
            ]

        });
    }
    
    function loadCustomLimitTable()
    {
        //cl_table
        $('#dvFlightTimeRemaining').show();
        $('#tbFlightTimeRem').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/GetAllPilotLimits_req";
            cl_table = $("#tbFlightTimeRem").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
            { data: 'PilotName' },
            { data: 'LimitType'},
            { data: 'HoursFlown'},
            { data: 'HoursLeft',
			 "render":function(data)
                {
				
				return data.toPrecision(2);
				alert(actype);
				return '<span class="btn btn-link" onclick="Edit('+data+')">Edit</span>';
                    
                }
				
				
				
				},
            { 
                data: 'id',
                "render":function(data)
                {
                    if(actype != 5)
                    {
                        return '<span class="btn btn-link" onclick="Edit('+data+')">Edit</span>';
                    }
                    return '';
                }
            },
            
            { 
                data: 'id',
                "render":function(data)
                {
                    if(actype != 5)
                    {
                        return '<span class="btn btn-link" onclick="Delete('+data+')">Delete</span>';
                    }
                    return '';
                }
            }
            ]

        });
    }
    
    function Edit(id)
    {
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/GetEditLimit/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                
                $('#mdEdit').html(response);
                $('#mdEdit').modal('show');
                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }
    
    function Delete(id)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        if(confirm('Are you sure you want to permanently delete this item?') === false)
        {
            return; 
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/DeleteFlightLimit/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Record deleted successfully');
                    if(fr_table != '')
                    {
                        fr_table.ajax.reload();
                    }
                    
                    if(cl_table != '')
                    {
                        cl_table.ajax.reload()
                    }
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