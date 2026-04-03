<script>
	   var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
	</script>
<div class="element-wrapper">
	 <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?>

		</div>
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>  
    <div class="element-actions"></div>
    <!--<div class="element-header">Flight Schedule</div>-->
    
    <div class="element-box-tp" style="display:none;">        
        
         <div class="section" id="dvPilotHour">
            <div class="sHeader2">Flight Schedule</div>
            <div class="sBody">
                <div class="row">
                     <div class="col-md-3 col-sm-6">
                        <label for="drpPilot2" class="form-label">Pilot</label>
                       
                            
                                <?php echo $Pilots ?>
                          
                            <div class="col-md-8" id="textPilot" style="display:none">
                                <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                            </div>
                        </div>
						
                      <div class="col-md-2 col-sm-6">
                        <label for="drpAircraft2" class="form-label">Aircraft</label>
                           
                                <?php echo $Aircrafts ?>
                            
                        </div>
                   
				   
				    <div class="col-md-2 col-sm-6">
                        <label for="drpAircraft2" class="form-label">Start Date</label>
                           
                           
							<input type="text" class="form-control single-daterange4" id="dtOutTime" name="dtOutTime">
                              <!---  <input type="text" class="form-control multi-daterange-schedule" id="txDate" name="txDate" />--->
                            </div>
							
                           

				    <div class="col-md-2 col-sm-6">
                        <label for="drpAircraft2" class="form-label">End Date </label>
                           						  
							<input type="text" class="form-control single-daterange4" id="dtEndTime" name="dtEndTime">
                             
                            </div>
				 <div class="col-md-2 col-sm-6" style="align-content: end;">
 <button class="btn btn-primary" onclick="loadActivityTable()">Filter List</button>				
                </div>
                </div>
              
                 <div class="table-responsive" style="font-size:0.8rem; margin-top:20px;">
                    <table id="tbActivity" width="100%" class="table table-striped table-lightfont" style="width: 100%;">
                        <thead class="theader" style="">
                            <tr>
                                <th> DATE</th>
                                <th>AIRCRAFT</th>
								<th>Departs</th>
                                <th>FROM</th>
                                <th>To</th>
                                
                                <th>PIC</th>
                               
                               <!---- <th>ETA</th>
                                <th>ETE</th>
                                <th>TYPE</th>
                                <th>NOTES</th>
								--->
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
    </div>
</div>


<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    <div class="element-actions"></div>
    <!--<div class="element-header">Flight Schedule</div>-->
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <div class="sHeader2">Upcoming Flight Schedule</div>
            <div class="sBody">
                <div class="row">
				
                     <div class="col-md-3 col-sm-6">
                        <label for="drpPilot2" class="form-label">Pilot</label>
                                <?php echo $Pilots2 ?>
                            <div class="col-md-8" id="textPilot" style="display:none">
                                <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                            </div>
                        </div>
                    <div class="col-md-3 col-sm-6">
                        <label for="drpPilot2" class="form-label">Aircraft</label>
                       
					   <?php echo $Aircrafts2 ?>
                            </div>
							
							 <div class="col-md-3 col-sm-6">
                       
                            <label >Date (From/To)</label>
                                <input type="text" class="form-control multi-daterange-new-3" id="txDate2" name="txDate2" />
                            </div>
                      
					    							 <div class="col-md-3 col-sm-6" style="align-content: end;">
                        <button class="btn btn-primary" onclick="loadActivityTable2()">Filter List</button>
                    </div>
					
                    </div>
                 
                
                 <div class="table-responsive" style="font-size:0.8rem ; margin-top:30px;">
                    <table id="tbActivity2" width="100%" class="table table-striped table-lightfont" style="width: 100%;"> 
                        <thead class="theader" style="">
                            <tr>
                                <th> DATE</th>
                                <th>PIC</th>
                                <th>AIRCRAFT</th>
                                <th>FROM</th>
                                <th>To</th>
                                <th>Departs</th>
                                <?  if ($_SESSION['AccountObject']['accounttype']==1 ){ ?> 
									
								<!---<th>Sent Date</th>--->
								<? } ?>
								<th>Status</th>
                                
								<th></th>
                               
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
    </div>
</div>

<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    <div class="element-actions"></div>
    <!--<div class="element-header">Flight Schedule</div>-->
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <div class="sHeader2">Completed Flights</div>
            <div class="sBody">
                <div class="row">


				
                     <div class="col-md-3 col-sm-6">
                        
				<label class="col-md-4">Pilot</label>
                             <?php echo $Pilots1 ?>
                            
                            <div class="col-md-8" id="textPilot" style="display:none">
                                <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                            </div>
                        </div>
                   
                    
                     <div class="col-md-3 col-sm-6">
                        
						<label class="col-md-4">Aircraft</label>
                           
                                <?php echo $Aircrafts1 ?>
                            </div>
                     
					 
					 
                     <div class="col-md-3 col-sm-6">
                        
                            <label>Date (From/To)</label>
                                <input type="text" class="form-control multi-daterange-new-2" id="txDate1" name="txDate1" />
                    </div>
                    

                     <div class="col-md-3 col-sm-6" style="align-content:end;">
                        
						<button class="btn btn-primary" onclick="loadActivityTable1()">Filter List</button>
                    </div>
                   
                </div>
                 <div class="table-responsive" style="font-size:0.8rem;margin-top:20px;">
                    <table id="tbActivity1" width="100%" class="table table-striped table-lightfont" style="width: 100%;">
                        <thead class="theader" style="">
                            <tr>
                                <th>Flight DATE</th>
                                <th>PIC</th>
                                <th>AIRCRAFT</th>
                                <th>FROM</th>
                                <th>To</th>
                                <th>Departed</th>
								  <? if ($_SESSION['AccountObject']['accounttype']==1 ){ ?> 
                                <th>Sent Date</th>
								  <? } ?>
                                 <th>Status</th>
                                <th></th>
                               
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
    
    var ac_table = '';
    var type = '<?php echo $Type ?>';
    var pilotid = '<?php echo $PilotID ?>';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
       
 $('#dtEndTime').val(moment().add('days', 90).format('MM/DD/YYYY'));
 $('#dtEndTime').data('daterangepicker').setStartDate((moment().add('days', 90).format('MM/DD/YYYY')));
	 ///  loadActivityTable();
	  loadActivityTable2();
	   loadActivityTable1();
         
		 
		 
			
        $('#dtOutTime').on('hide.daterangepicker', function(ev, picker) {
            //do something, like clearing an input
			
			if(moment(picker.startDate).format('MM/DD/YYYY')<moment().format('MM/DD/YYYY')){
				swal("To create Flight Log from schedules in the past go to Pending Confirmation Page.");
			 $('#dtOutTime').val(moment().format('MM/DD/YYYY'));
			}
			 $('#dtOutTime').val(moment(picker.startDate).add('days', 2).format('MM/DD/YYYY'));
			return false;
          $('#dtEndTime').data('daterangepicker').setStartDate( picker.startDate );
		  //document.getElementById('').focus();
			window.setTimeout(function () { 
			document.getElementById('timeLeaving').focus(); 
		}, 0); 
		  $('#dtEndTime').data('daterangepicker').minDate = picker.startDate;
		   $('#dtEndTime').val(moment(picker.startDate).format('MM/DD/YYYY'));
		      
            return false;
		  //  ev.preventDefault();
        });
		
		  $('#dtEndTime').on('hide.daterangepicker', function(ev, picker) {
            //do something, like clearing an input
			
			if(moment(picker.startDate).format('MM/DD/YYYY')<moment().format('MM/DD/YYYY')){
				swal("To create Flight Log from schedules in the past go to Pending Confirmation Page.");
			 $('#dtEndTime').val(moment().add('days', 5).format('MM/DD/YYYY'));
			}
			
            return false;
		  //  ev.preventDefault();
        });
	
	
	
         if(actype==2)
         {
            $('#dropPilot').hide();
            $('#textPilot').show();
         }
     });
    

	  function loadActivityTable2()
    {
        var startDate = $('#txDate2').data('daterangepicker').startDate;
        startDate = moment(startDate).format('YYYY/MM/DD');
        
        var endDate = $('#txDate2').data('daterangepicker').endDate;
        endDate = moment(endDate).format('YYYY/MM/DD');
        
        pilotid = $('#drpPilot2 :selected').val();
        var aircraft = $('#drpAircraft2 :selected').val();
        if(aircraft === -1 || aircraft === "-1")
        {
            aircraft = "";
        }
        if(pilotid == -1 || pilotid == "-1" || pilotid == null)
        {
            pilotid = "";
        }
        $('#tbActivity2').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>MyAccount/getFlightSchedule_req1?pilotid="+pilotid+"&type="+actype+
                "&status=&from="+startDate+"&to="+endDate+"&Aircraft="+aircraft;
        ac_table = $("#tbActivity2").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": true,"bInfo": true,
            "pageLength": 25,paging: true,
			 "order": [[ 0, "desc" ]],
            "sAjaxSource": lurl,
            "aoColumns": [
			
               {
    data: 'leg_out_time',
    render: function (data, type) {
        if (type === 'sort' || type === 'type') {
            // Use full ISO date or timestamp for correct sorting
            return moment(data).format('YYYYMMDD');
        }
        // Display format
        return moment(data).format('MM/DD/YYYY');
    }
}
,
				        { 
                    data: 'leg_out_time',sWidth: "20%",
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
				/**{  data: '_date',
                    "render":function(data)
                    {
				//return data;
				 return moment(data).format('MM/DD/YYYY');
                       // return moment(data).format('HH:mm');
						}
				},*/
				  <? } ?>
				
				 {  data: 'pilot_status',
                    "render":function(data, type, full)
                    {
					
					if(data ==0 && actype==2)
                        {
                            return '<span class="btn btn-link"  onclick="ChangeStatus(1,'+full['id']+')">Accept</span><br><span class="btn btn-link"  onclick="ChangeStatus(0,'+full['id']+')">Reject</span>';
                        }
						else if(data ==0)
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
				 /* {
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
                         //   btn = btn + ' <br /> '+
                               //     '<span class="btn btn-link"  //onclick="FlightEnter('+data+')"> Create Flight Log</span>';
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
                } */
{
    data: 'id',orderable: false,
    render: function (data, type, full)
    {
        // Only Operator can see actions
        if ('<?php echo $_SESSION['AccountType']?>' !== "Operator")
        {
            return '';
        }

        // No actions for read-only account types
        if (actype === 4 || actype === 5)
        {
            return '';
        }

        var editUrl = "<?php echo base_url() ?>/MyAccount/AddTrip?TripID=" +
                      data + "&SFID=" + full['scheduleflightid'];

        // Show reminder only if pilot has NOT accepted
        var reminderItem = '';
        if (full['pilot_status'] == 0 && full['scheduleflightid'])
        {
            reminderItem = `
                <li>
                    <a href="javascript:void(0)"
                       onclick="sendTripReminder(${full['scheduleflightid']})">
                        Send Email Reminder
                    </a>
                </li>
                <li class="divider"></li>
            `;
        }

        return `
            <div class="kebab-wrap">
                <span class="kebab-btn">•••</span>

                <ul class="kebab-menu">

                    <li>
                        <a href="${editUrl}">
                            Edit
                        </a>
                    </li>

                    ${reminderItem}

                    <li>
                        <a href="javascript:void(0)"
                           onclick="DelLogbook(${data})"
                           class="danger">
                            Delete
                        </a>
                    </li>

                </ul>
            </div>
        `;
    }
}



            ]

        });
    }
    
	
	
    function loadActivityTable1()
    {
        var startDate = $('#txDate1').data('daterangepicker').startDate;
        startDate = moment(startDate).format('YYYY/MM/DD');
        
        var endDate = $('#txDate1').data('daterangepicker').endDate;
        endDate = moment(endDate).format('YYYY/MM/DD');
        
        pilotid = $('#drpPilot1 :selected').val();
        var aircraft = $('#drpAircraft1 :selected').val();
        if(aircraft === -1 || aircraft === "-1")
        {
            aircraft = "";
        }
        if(pilotid == -1 || pilotid == "-1" || pilotid == null)
        {
            pilotid = "";
        }
        $('#tbActivity1').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>MyAccount/getFlightSchedule_req1?pilotid="+pilotid+"&type="+type+
                "&from="+startDate+"&to="+endDate+"&Aircraft="+aircraft;
        ac_table = $("#tbActivity1").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": true,"bInfo": true,
            "pageLength": 25,paging: true,
			 "order": [[ 0, "desc" ]],
            "sAjaxSource": lurl,
            "aoColumns": [
			   {
    data: 'leg_out_time',
    render: function (data, type) {
        if (type === 'sort' || type === 'type') {
            // Use full ISO date or timestamp for correct sorting
            return moment(data).format('YYYYMMDD');
        }
        // Display format
        return moment(data).format('MM/DD/YYYY');
    }
}
,
				{ 
                    data: 'leg_out_time',sWidth: "20%",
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
				
				 {
                    data: 'id',
                    "render":function(data, type, full)
                    {
                     //   var btn = '<a class="btn btn-link" href="<?php echo base_url() ?>/MyAccount/AddTrip?TripID='+
                       //         data+'&SFID='+full['scheduleflightid']+'">Edit</a>';

                     btn='';
					 if(full['scheduleflightid'] != null && full['scheduleflightid'] != '')
                        {
					if(full['schedule_status']!=1){ //if flight log is not entered before
                            btn ='<span class="btn btn-link" style="padding:5px 8px; color: white; font-weight: bold; background-color: #ff6a00; border-radius: 4px;"  onclick="FlightEnter('+data+')">Complete Flight Log</span>';
					}
					
					else {
						
						btn = '<a target="_blank" href="https://www.myflightdata.com/MyAccount/ViewLog/'+data+'"> View Flight Log</a>';
						
					}
					
					}
					
                         return btn; 
                        
                    }
                },
               
                 {
                    data: 'id',
                    orderable: false,
					render: function (data, type, full)
    {
        // Only Operator can see actions
        if ('<?php echo $_SESSION['AccountType']?>' !== "Operator")
        {
            return '';
        }

        // No actions for read-only account types
        if (actype === 4 || actype === 5)
        {
            return '';
        }

        var editUrl = "<?php echo base_url() ?>/MyAccount/AddTrip?TripID=" +
                      data + "&SFID=" + full['scheduleflightid'];

        // Show reminder only if pilot has NOT accepted
        var reminderItem = '';
   

        return `
            <div class="kebab-wrap">
                <span class="kebab-btn">•••</span>

                <ul class="kebab-menu">

                    <li>
                        <a href="${editUrl}">
                            Edit
                        </a>
                    </li>


                    <li>
                        <a href="javascript:void(0)"
                           onclick="DelLogbook(${data})"
                           class="danger">
                            Delete
                        </a>
                    </li>

                </ul>
            </div>
        `;
    }
                }
            ]

        });
    }
	
    function loadActivityTable()
    {
       /*  var startDate = $('#txDate').data('daterangepicker').startDate;
        startDate = moment(startDate).format('YYYY/MM/DD');
        
        var endDate = $('#txDate').data('daterangepicker').endDate;
        endDate = moment(endDate).format('YYYY/MM/DD');
		 */
		
		 var startDate = $('#dtOutTime').data('daterangepicker').startDate;
        startDate = moment(startDate).format('YYYY/MM/DD');
        
        var endDate = $('#dtEndTime').data('daterangepicker').startDate;
        endDate = moment(endDate).format('YYYY/MM/DD');
        
        pilotid = $('#drpPilot :selected').val();
        var aircraft = $('#drpAircraft :selected').val();
        if(aircraft === -1 || aircraft === "-1")
        {
            aircraft = "";
        }
        if(pilotid == -1 || pilotid == "-1" || pilotid == null)
        {
            pilotid = "";
        }
        $('#tbActivity').DataTable().clear().destroy();
       // var lurl = "<?php echo base_url(); ?>MyAccount/getFlightSchedule_req?pilotid="+pilotid+"&type="+type+
        var lurl = "<?php echo base_url(); ?>MyAccount/getFlightSchedule_req?pilotid="+pilotid+"&type="+type+
                "&from="+startDate+"&status=1&to="+endDate+"&Aircraft="+aircraft;
        ac_table = $("#tbActivity").DataTable({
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
                    data: 'aircrafttailnumber',
                },
				{ 
                    data: 'leg_out_time',
                    "render":function(data)
                    {
                        return moment(data).format('HH:mm');
                    }
                },
                { data: 'departure_airport'},
                { data: 'arrival_airport'},
                
				{ 
                    data: 'leg_out_time',sWidth: "20%",
                    "render":function(data,type,full)
                    {
                        return full['firstname']+' '+full['lastname'];
                    }
                },
				/*
				{data:'schedule_status',
					 "render":function(data, type, full)
                    { 
					if(full['schedule_status'] == null )
						return "scheduled";
						}
					
					},
					*/
				/*
                { 
                    data: 'leg_in_time',
                    "render":function(data)
                    {
                        return moment(data).format('HH:mm');
                    }
                },
                { 
                    data: 'new_calculated_time'
                },
                { 
                    data: 'istentative',
					render:function(data)
					{
						if(data == 1)
						{
							return "Tentative";
						}
						return "Booked";
					}
                },
                { 
                    data: 'notes',
                    "render":function(data)
                    {
                        if(data !== "")
                        {
                            return data+' <img src="<?php echo base_url(); ?>assets/img/Notes.jpg" />';                           
                        }
                        else 
                        {
                            return "";
                        }
                    }
                },*/
                {
                    data: 'id',
                    "render":function(data, type, full)
                    {
                         var btn = '<a class="btn btn-link" href="<?php echo base_url() ?>/MyAccount/AddTrip?TripID='+
                                data+'&SFID='+full['scheduleflightid']+'">Edit</a>';

                     
					 if(full['scheduleflightid'] != null && full['scheduleflightid'] != '')
                        {
					if(full['schedule_status']!=1){ //if flight log is not entered before
                           /*  btn = btn + ' <br /> '+
                                    '<span class="btn btn-link"  onclick="FlightEnter('+data+')"> Create Flight Log</span>'; */
					}
					}
					  
					 if(full['scheduleflightid'] != null && full['scheduleflightid'] != '')
                        {
					if(full['schedule_status']!=1){ //if flight log is not entered before
                            btn = btn + ' <br /> '+
                                    '<span class="btn btn-link"  onclick="FlightEnter('+data+')"> Create Flight Log</span>';
					}
					}
                       
                         return btn; 
                        
                    }
                },
                {
                    data: 'id',
                    "render":function(data, type, full)
                    {
						
						 var btn = '<a class="btn btn-link" href="<?php echo base_url() ?>/MyAccount/AddTrip?TripID='+
                                data+'&SFID='+full['scheduleflightid']+'">Edit</a>';

                        if(actype !== 4 && actype !== 5)
                        {
                            return btn+'|<span class="btn btn-link"  onclick="DelLogbook('+data+')">Delete</span>';
                        }
                        return '';
                    }
                }
            ]

        });
    }
    
    function DelLogbook(id)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        if(confirm('Are you sure you want to delete this item?')=== false)
        {
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/DelLogbook/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Record deleted successfully");
                    //ac_table.ajax.reload();
				loadActivityTable();
				loadActivityTable2();
				loadActivityTable1();
                }
                else
                {
                    swal(response);
                }
                $("#loaderwrapper").hide();

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }
    
    function FlightEnter(id)
    {
        window.location.href = '<?php echo base_url() ?>Recording/NewFlightTimes?schid='+id;
        //  $("#loaderwrapper").show();
        // $.ajax({
        //     type: 'POST',
        //     url: '<?php echo base_url(); ?>MyAccount/GetLogBookEdit/'+id,
        //     data: {isEntered: 'Yes'},
        //     success: function (response) {
        //         $("#loaderwrapper").hide();
                
        //         $('#mdEdit').html(response);
        //         $('#mdEdit').modal('show');
                
        //     },
        //     error: function (response) {

        //         $("#loaderwrapper").hide();
        //         swal(response);
        //     }
        // });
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
function sendTripReminder(sfid)
{
// Immediately send reminder email
$.ajax({
    url: "<?php echo base_url(); ?>MyAccount/SendTripReminder/" + sfid,
    type: "GET",
    dataType: "json",
    success: function (res) {
      swal(res.Message);
    },
    error: function () {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Failed to send reminder email.'
        });
    }
});

}


</script>
<style>
.kebab-wrap{
  position: relative;
  display: inline-block;
}

.kebab-btn{
  cursor: pointer;
  font-size: 18px;
  letter-spacing: 2px;
  padding: 4px 6px;
}

.kebab-menu{
  position: absolute;
  right: 0;
  top: 26px;
  list-style: none;
  margin: 0;
  padding: 6px 0;
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 6px;
  min-width: 200px;
  box-shadow: 0 4px 12px rgba(0,0,0,.12);
  display: none;
  z-index: 9999;
}

.kebab-menu li a{
  display: block;
  padding: 8px 14px;
  font-size: 13px;
  text-decoration: none;
  color: #333;
}

.kebab-menu li a:hover{
  background: #f5f5f5;
}

.kebab-menu .divider{
  height: 1px;
  margin: 4px 0;
  background: #e5e5e5;
}

.kebab-menu .danger{
  color: #dc3545;
}

</style>        