<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    <div class="element-actions"></div>
    <div class="element-header">Flight Time Limit</div>
    
    <div class="element-box">        
        
		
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
		<div class="container-fluid">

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
        
         
         
         <div class="section" id="dvFlightTimeRemaining"  >
           
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbFlightTimeRem" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Pilot</th>
                                <th>Limit</th>
                                <th>Hours Flown</th>
                                <th>Remaining Time</th>
                               
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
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
	  loadCustomLimitTable();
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
            swal('Please select the pilot that the limt applies to');
            return; 
        }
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
			     buttons: [
                {
                    extend: 'excelHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Flight Time Remaining',
                    text: 'Export to Excel',
                    title: 'Flight Time Remaining',
                    exportOptions: {
                        columns: [ 0,1,2,3]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Flight Time Remaining ',
                    text: 'Export to PDF',
                    title: 'Flight Time Remaining',
                    orientation: 'portrait',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: [ 0,1,2,3]
						}
                }
        ],
		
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
			  dom: 'Bfrtip',
			  buttons: [
                {
                    extend: 'excelHtml5',
                    className: 'btn btn-outline-info btnExport',
                   // messageTop: 'Flight Time Remaining',
                    text: 'Export to Excel',
                    title: 'Flight Time Remaining',
                    exportOptions: {
                        columns: [ 0,1,2,3]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    className: 'btn btn-outline-info btnExport',
                    //messageTop: 'Flight Time Remaining ',
                    text: 'Export to PDF',
                    title: 'Flight Time Remaining',
                    orientation: 'portrait',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: [ 0,1,2,3]
						}
                }
        ],
		
            "aoColumns": [
            { data: 'PilotName' },
            { data: 'LimitType'},
            { data: 'HoursFlown'},
            { data: 'HoursLeft',
			 "render":function(data)
                {
				
			//return data.toPrecision(2);
			return data;
			//	alert(actype);
				return '<span class="btn btn-link" onclick="Edit('+data+')">Edit</span>';
                    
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