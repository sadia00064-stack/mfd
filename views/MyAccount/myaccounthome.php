<?php 
    $subdate = "";
    if(isset($SubDate))
    {
        $subdate = $SubDate;
    }

    $ptype = '';
    if(isset($_SESSION['AccountObject']['plan']))
    {
        $ptype = $_SESSION['AccountObject']['plan'];
    }

$date=date('Y-m-d');
?>

<style>
    
    .fc-day-grid-event .fc-content {
    white-space: pre-wrap;
	text-indent: -0.3em;
    overflow: hidden;
}
</style>

<div class="element-wrapper">
    <div class="element-actions"></div>
   <!-- <div class="element-header"></div>-->
    
    <div class="element-box-tp">
        
        <div class="form-desc">
              Account Type: <code><?php echo $_SESSION['AccountType']?></code> | Operator ID: <code> <?php echo $_SESSION['AccountObject']['custid'] ?> </code> | Username: <code><?php echo $_SESSION['AccountObject']['username'] ?></code>
            <div id="dvSub" style="display: inline">            
                | <a href="<?php echo base_url() ?>OperatorAdmin/OperatorPayment">Full Subscriber: <code><?php echo $subdate ?></code></a> 
            </div>
        </div>
        
        
         <div class="section" id="dvPilotHour">
          <!---  <div class="sHeader2">Calender</div>
                <div style="padding-top: 10px; padding-bottom: 20px">
			<input type="button" value="View Calendar" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="$('#dvAir1').slideToggle(700);">
		</div>
		--->
            <div class="sBody" id="dvAir1" >
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group row">
                            <label class="col-md-4">Pilot</label>
                            <div class="col-md-8" id="dropPilot">
                                <?php echo $Pilots ?>
                            </div>
                            <div class="col-md-8" id="textPilot" style="display:none">
                                <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" style="padding-top: 6px;     padding-left: 30px;">
                        <input type="checkbox" id="chbPilot" checked onchange="loadCalender()" /> <span class="text-light bg-dark1">Currency and Training</span>  
                        <input type="checkbox" id="chbMaint" checked onchange="loadCalender()" /> <span class="text-light bg-dark2">Maintenance</span>  
                        <input type="checkbox" id="chbScheduling" checked onchange="loadCalender()" /> <span class="text-light bg-dark3">Scheduling</span>
                    </div>
                </div>
              
                <div id="dvCalender">
                    
                </div>
            </div>
        </div>
        
        <!---<div class="section">
   <div class="sHeader2">Past flights (no FlightLog)</div>         
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbExpScheduled" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                             
                                <th>Aircraft</th>
                                <th>Crew</th>
                                <th>From</th>
                                <th>To</th>
								<th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>--->
        
        
       <!---- <div class="section">
            <div class="sHeader2">Scheduled Flights (conflicting)</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbScheduled" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                              
                                <th>Aircraft</th>
                                <th>Crew</th>
                                <th>From</th>
                                <th>To</th>
								<th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>--->
       <!---<div class="section">
            <div class="sHeader2">Scheduled Flights</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                   <table id="tbActivity2" width="100%" class="table table-striped table-lightfont" style="width: 100%;">
                        <thead class="theader" style="">
                            <tr>
                                <th>Flight DATE</th>
                                <th>PIC</th>
                                <th>AIRCRAFT</th>
                                <th>FROM</th>
                                <th>To</th>
                                <th>Departure Time</th>
                                <? if ($_SESSION['AccountObject']['accounttype']==1 ){ ?> 
									
								<th>Sent Date</th>
								<? } ?>
								<th>Status</th>
                                
								<th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>----->
        
        
        <div class="section">
            <div class="sHeader2">Pilot Qualifications (training/quals)</div>
                
            <div class="sBody">
                    
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbPilotQuals" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Pilot Name</th>
                                <th>Type</th>
                                <th>DUE</th>
                                <th>REMAINING</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="section">
            <div class="sHeader2">Pilot Currency</div>
                
            <div class="sBody">
                    
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbPilotCurrency" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Pilot Name</th>
                                <th>Type</th>
                                <th>DUE</th>
                                <th>REMAINING</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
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
        
        
        
         <div class="section" style="display: none" id="dvActivity">
            <div class="sHeader2">My Activity</div>
                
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
        
        
         <div class="section" id="dvMaintenance" style="display: none">
            <div class="sHeader2">Aircraft Maintenance Status</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbMaitenance" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                
                                <th>Aircraft</th>
                                <th>Inspection Item</th>
                                <th>DUE</th>
								<th>REMAINING</th>
								<th>Scheduled</th>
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
    var pc_table = '';
    var ph_table = '';
    var ac_table = '';
    var m_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
	 
     $(document).ready(function () {
        MyCalendar.InitializeFullCalender('dvCalender', 'month', []);
         loadCalender();
		 // Handle clicks on date boxes
   
         loadScheduledTable();
       //  loadExpScheduledTable(); //expired schedule
		 
		 // loadActivityTable2();// for rejected schedulke
         loadPilotQualsTable();
         loadPilotCurrencyTable();
         if(actype != 2)
         {
             
            loadPilotHoursTable();
            loadMaintenanceTable();
         }
         else 
         {
//            loadActivityTable();
            $('#dropPilot').hide();
            $('#textPilot').show();
         }
         
         if('<?php echo $subdate ?>' == '')
         { 
             $('#dvSub').hide();
         }
         
     });
     
     function getMaintenance()
     {
         //aircraft id 
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/GetMaintForCalender_req',
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                    msg = JSON.parse(response);
                    return msg;                 
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                return null; 
            }
        });
     }
	   function loadActivityTable2()
    {
        var startDate = <?=DATE('Y/m/d')?>;
        //startDate = moment(startDate).format('YYYY/MM/DD');
        
       // var endDate = $('#txDate2').data('daterangepicker').endDate;
      //  endDate = moment(endDate).format('YYYY/MM/DD');
        endDate =<?=date('Y/m/d', strtotime('+1 month'))?>
        
			aircraft = "";
        
            pilotid = "";
        
        $('#tbActivity2').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>MyAccount/getFlightSchedule_req1?pilotid=&type=1&status=2&from="+startDate+"&to="+endDate+"&Aircraft="+aircraft;
        ac_table = $("#tbActivity2").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": true,"bInfo": true,
            "pageLength": 25,paging: true,
			 "order": [[ 0, "desc" ]],
            "sAjaxSource": lurl,
            "aoColumns": [
			
                { 
                    data: 'leg_out_time',
                    "render":function(data)
                    {
                        return moment(data).format('MM/DD/YYYY');
                    }
                },
				        { 
                    data: 'leg_out_time',
                    "render":function(data,type,full)
                    {
                        return full['firstname']+' '+full['lastname'];
                    }
                },
                { 
                    data: 'aircrafttailnumber',
                },
                { data: 'departure_airport'},
                { data: 'arrival_airport'},
               {  data: 'leg_out_time',
                    "render":function(data)
                    {
                        return moment(data).format('HH:mm');
						}
				},
				  <? if ($_SESSION['AccountObject']['accounttype']==1 ){ ?> 
				{  data: '_date',
                    "render":function(data)
                    {
				//return data;
				 return moment(data).format('MM/DD/YYYY');
                       // return moment(data).format('HH:mm');
						}
				},
				  <? } ?>
				
				 {  data: 'pilot_status',
                    "render":function(data, type, full)
                    {
					
					if(data ==null)
                        {
                            return '<span class="btn btn-link"  onclick="ChangeStatus(1,'+full['id']+')">Accept</span><br><span class="btn btn-link"  onclick="ChangeStatus(0,'+full['id']+')">Reject</span>';
                        }
						if(data ==0)
                        {
							return '<span>Pending</span>';
                        }
						else if(data ==1)
                        {
                            return '<span style="color:green;">Accepted</span> ';
                        }
						else if(data ==2)
                        {
                           return '<span style="color:red;">Rejected</span> ';
                        }
					return data;
                       // return moment(data).format('HH:mm');
						}
				},
				 {
                    data: 'id',
                    "render":function(data, type, full)
                    {
                        
						 if('<?php echo $_SESSION['AccountType']?>'==="Operator")
        {
						var btn = '<a class="btn btn-link" href="<?php echo base_url() ?>/MyAccount/AddTrip?TripID='+
                                data+'&SFID='+full['scheduleflightid']+'">Edit</a>';

                     
					 if(full['scheduleflightid'] != null && full['scheduleflightid'] != '')
                        {
					if(full['schedule_status']!=1){ //if flight log is not entered before
                            btn = btn + ' <br /> '+
                                    '<span class="btn btn-link"  onclick="FlightEnter('+data+')"> Create Flight Log</span>';
					}
					}
                         return btn; 
                        
                    }
					
					else 
					return '';
					}
					
                },
               
                {
                    data: 'id',
                    "render":function(data)
                    {
                       	 if('<?php echo $_SESSION['AccountType']?>'==="Operator")
        {
					   if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="DelLogbook('+data+')">Delete</span>';
                        }
		}
                        return '';
                    }
                }
            ]

        });
    }
     function loadCalender()
     {
        var pilot = $('#drpPilot :selected').val();
        pilot = (pilot==='-1'?'':pilot);
        var lpilot = $('#chbPilot').prop("checked");
        var lmaint = $('#chbMaint').prop("checked");
        var lshed = $('#chbScheduling').prop("checked");
        //Get data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/GetDashboardCalender_req',
            data: {pilot:pilot, loadPilot:lpilot, loadMaint:lmaint, loadSchedule:lshed},
            success: function (response) {
                $("#loaderwrapper").hide();
                    //console.log(response);
                    msg = JSON.parse(response);
                    //console.log(msg);
                    var eventArray = msg;
					
  /* $('#dvCalender').fullCalendar({
    theme: true,
    header: {
      left: 'prev,next today',
      center: 'title',
      right: 'month,agendaWeek,agendaDay'
    },
    editable: true,

    // add event name to title attribute on mouseover
    eventMouseover: function(event, jsEvent, view) {
      if (view.name !== 'agendaDay') {
        $(jsEvent.target).attr('title', event.title);
      }
    },
    eventDestroy: function(event, element, view) {
      alert("removing stuff");
    },
    eventClick: function(calEvent, jsEvent, view) {
    console.log(calEvent);
      alert('Clicked on: ' + calEvent.start);
      alert('Event: ' + calEvent.id);
      var r = confirm("Delete " + calEvent.title);
      if (r === true) {
        $('#calendar').fullCalendar('removeEvents', calEvent._id);
      }
    },

 
  }); */
  
                    $('#dvCalender').fullCalendar('removeEvents');
                    $('#dvCalender').fullCalendar('addEventSource', eventArray);   
					
                    $('#dvCalender').fullCalendar('rerenderEvents' );
                    
                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
     }
     
     
     function loadScheduledTable()
     {
            $('#tbScheduled').DataTable().clear().destroy();
            //var lurl = "<?php echo base_url(); ?>MyAccount/getScheduledFlights_req";
            //var lurl = "<?php echo base_url(); ?>MyAccount/getConflictSchedule_req";
          /*  sh_table = $("#tbScheduled").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "order": [[ 0, 'desc' ]],
            "aoColumns": [
        
		*/
		/*    { 
                data: 'scheduled_leg_out_time',
                "render": function (data) {
                    return moment(data).format('MM/DD/YYYY hh:mm');
                }
            },*/
			
			/*
            { data: 'aircrafttailnumber' },
            { data: 'pilotname' },
            { data: 'departure_airport' },
            { data: 'arrival_airport' },
				{ data: 'id',
                    "render":function(data)
                    {
                        return '<span style="color:red">!</span>';
                    }
				},]

        });
		*/
    }
    
	<?php 
	$from=date('Y/m/d', strtotime($date .' -1 day'));
	
	$to=date('Y/m/d', strtotime($date .' -30 day'));	
	
	?>
     function loadExpScheduledTable()
     {
            $('#tbExpScheduled').DataTable().clear().destroy();
            //var lurl = "<?php echo base_url(); ?>MyAccount/getScheduledFlights_req";
            var lurl = "<?php echo base_url(); ?>MyAccount/getFlightSchedule_req?pilotid=&type=&from=<?php echo $from;?>&to=<?php echo $to;?>";
            sh_table = $("#tbExpScheduled").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "order": [[ 0, 'desc' ]],
            "aoColumns": [
        /*    { 
                data: 'scheduled_leg_out_time',
                "render": function (data) {
                    return moment(data).format('MM/DD/YYYY hh:mm');
                }
            },*/
            { data: 'aircrafttailnumber' },
            { data: 'pilotname' },
            { data: 'departure_airport' },
            { data: 'arrival_airport' },
				{ data: 'id',
                    "render":function(data)
                    {
                        return '<span style="color:red">!</span>';
                    }
				},]

        });
    }
    
	
    function loadPilotQualsTable()
    {
            $.fn.dataTable.moment( 'MM/DD/YYYY' );
            $('#tbPilotQuals').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/getPilotQualForDashboard_req";
            pq_table = $("#tbPilotQuals").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "order": [[ 2, 'desc' ]],
            "aoColumns": [
                { data: 'pilotname'},
                { data: 'type'},
                { 
                    data: 'due',
                    "render":function(data,type,full)
                    {
					//return full['frequencytype'];
                        return moment(data).format('MM/DD/YYYY');
                   
				
				   
				   }
                },
                { 
                    data:'daystildue',
                    "render":function(data)
                    {
                        data = parseFloat(data);
						console.log(data);
						///console.log(full['frequencytype']);
            //        if(full['frequencytype']=="Month"){
					if(data<=0)
                        {
					
                            return '<span style="color: red">OVERDUE</span>';
                        }
                        else if(data>=30)
                        {
                            return data + " Days";
                        }
                        else 
                        {
                            return '<span>'+data+' Days</span>'
                        }
						 return '<span>'+data+' Days</span>'
				//		}
						
                        
                    }
                },
            ]

        });
    }
    function loadPilotCurrencyTable()
    {
            $.fn.dataTable.moment( 'MM/DD/YYYY' );
            $('#tbPilotCurrency').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/getPilotCurrencyForDashboard_req";
            pc_table = $("#tbPilotCurrency").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "order": [[ 2, 'desc' ]],
            "aoColumns": [
                { data: 'pilotname'},
                { data: 'type'},
                { 
                    data: 'due',
                    "render":function(data)
                    {
                        return moment(data).format('MM/DD/YYYY');
                    }
                },
                { 
                    data:'daystildue',
                    "render":function(data)
                    {
                        data = parseFloat(data);
                        if(data<=0)
                        {
                            return '<span style="color: red">OVERDUE</span>';
                        }
                        else if(data>=30)
                        {
                            return data + " Days";
                        }
                        else 
                        {
                            return '<span>'+data+' Days</span>'
                        }
                        
                    }
                },
            ]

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
            { data: 'OyTFtime'}
            ]

        });
    }
    
    
    
    function loadMaintenanceTable()
    {
            $('#dvMaintenance').show()
            $('#tbMaitenance').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>Aircraft/GetMaintenance_ForDashboard";
            ac_table = $("#tbMaitenance").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
          
            { data: 'aircrafttailnumber' },
            { data: 'type'},
            { 
                data: 'duedate',
                "render": function (data,type,full) {
				 if(full['frequencytype']=="Hours"){
							var startmaintenence=parseFloat(full['startmaintenence']);
							var frequency=parseFloat(full['frequency']);
							var result=frequency-startmaintenence;
							return full['nextinspectiondue'];
						}
                    if(data == '1900-01-01 00:00:00')
                        return '';
                    return moment(data).format('MM/DD/YYYY');
                }
            },
            {
                data: 'daystildue',
                render: function(data,type,full)
                {
				
				 if(full['frequencytype']=="Hours"){
							var startmaintenence=parseFloat(full['startmaintenence']);
							var frequency=parseFloat(full['frequency']);
							var result=frequency-startmaintenence;
							if(result>0){//return result +' hours';
							   return result.toFixed(1) + ' hours';
							}
							
						}
                
						 
                    if(data > 0)
                    {
                        return data + ' days';
                    }
                    else 
                    {
                        return '<label style="color: red">OVERDUE</label>';
                    }
                }
            
            },
			
			{
				data:"schedule_date",
				   render: function(data,type,full)
                {
					 if(full['schedule_date']=="0000-00-00"){
					 return "not scheduled";
					 }
					 else
						   return moment(data).format('MM/DD/YYYY');
					
				}
				
			},
            ]

        });
    }
</script><?php 
	
	$show_policy_popup=$_SESSION['AccountObject']['policy_accepted'];
	//var_dump($_SESSION['AccountObject']); die;
	if ($show_policy_popup==0): $_SESSION['AccountObject']['policy_accepted']=1; ?>

<div class="policy-modal modal animated " id="policyModal" role="dialog" style="">
  
<div class="modal-dialog modal-centered" role="document" style="max-width: 800px;">
    <div class="modal-content text-center">
	
        
        <div class="onboarding-content " style="    padding: 60px 30px;">
            <h4 class="onboarding-title">
                Policy Agreement
            </h4>
           
    <p>Please read and accept our policies before continuing. <a href="https://www.myflightdata.com/assets/Terms_of _Use_Data_Responsibility_Policy_Rev00.pdf" target="_blank">Click here</a></p>
          
		<button aria-label="Close" class="bluebtn1 closepolicy" data-dismiss="modal" type="button"><span class="close-label">Close </span></button>	
    <button class="bluebtn1 btn-outline-info" id="acceptBtn">Accept</button>     </div>
</div></div></div>

<style>
/* Modal background overlay */
.policy-modal.modal {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0, 0, 0, 0.6);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1050;
  overflow: hidden;
}

/* Modal dialog */
.policy-modal .modal-dialog {
  max-width: 700px;
  width: 90%;
  margin: auto;
  transform: translateY(0);
  top:0px;
}

/* Modal content */
.policy-modal .modal-content {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 12px 40px rgba(0,0,0,0.2);
  border: none;
  padding: 40px 30px;
  position: relative;
  animation: fadeInUp 0.4s ease;
}

/* Heading */
.policy-modal h4 {
  font-size: 1.8rem;
  font-weight: 600;
  color: #2c3e50;
  margin-bottom: 20px;
}

/* Paragraph text */
.policy-modal p {
  font-size: 1rem;
  color: #555;
  margin-bottom: 30px;
  line-height: 1.6;
}

/* Close button (top-right) */

/* Accept button */
.bluebtn1 {
  background: #007bff;
  color: #fff !important;
  padding: 12px 28px;
  font-size: 1rem;
  font-weight: 500;
  border-radius: 30px;
  border: none;
  cursor: pointer;
  transition: all 0.3s ease;
}


/* Animation for smooth appearance */
@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>
<?php endif; ?>
<script>
$(document).ready(function(){
    <?php if ((int)$show_policy_popup==0): ?>
        $("#policyModal").fadeIn(); // show modal on page load
    <?php endif; ?>

    // Close (X) -> hide until next login
    $(".closepolicy").click(function(){
        $("#policyModal").fadeOut();
    });

    // Accept -> save in DB
    $("#acceptBtn").click(function(){
        $.post("<?= site_url('MyAccount/accept_policy') ?>", {}, function(resp){
            if(resp.trim() === "success"){
                $("#policyModal").fadeOut();
            }
        });
    });
});
</script>