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

?>

<style>
    
    .fc-day-grid-event .fc-content {
    white-space: pre-wrap;
    overflow: hidden;
}
</style>

<div class="element-wrapper">
    <div class="element-actions"></div>
    <div class="element-header"></div>
    
    <div class="element-box-tp">
        
        <div class="form-desc">
              Account Type: <code><?php echo $_SESSION['AccountType']?></code> | Operator ID: <code> <?php echo $_SESSION['AccountObject']['custid'] ?> </code> | Username: <code><?php echo $_SESSION['AccountObject']['username'] ?></code>
            <div id="dvSub" style="display: inline">            
                | <a href="<?php echo base_url() ?>OperatorAdmin/OperatorPayment">Full Subscriber: <code><?php echo $subdate ?></code></a> 
            </div>
        </div>
        
        
         <div class="section" id="dvPilotHour">
            <div class="sHeader2">Calender</div>
                
            <div class="sBody">
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group row">
                            <label class="col-md-4">Pilot:</label>
                            <div class="col-md-8" id="dropPilot">
                                <?php echo $Pilots ?>
                            </div>
                            <div class="col-md-8" id="textPilot" style="display:none">
                                <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6" style="padding-top: 6px;display:none;     padding-left: 30px;">
                        <input type="checkbox" id="chbPilot"  onchange="loadCalender()" /> <span class="text-light bg-dark1">Pilots</span>  
                        <input type="checkbox" id="chbMaint"  onchange="loadCalender()" /> <span class="text-light bg-dark2">Maintenance</span>  
                        <input type="checkbox" id="chbScheduling" checked onchange="loadCalender()" /> <span class="text-light bg-dark3">Scheduling</span>
                    </div>
                </div>
              
                <div id="dvCalender">
                    
                </div>
            </div>
        </div>
        
       <!--- <div class="section">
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
        </div>-->
        
        
       <!-- <div class="section">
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
        </div>
        
        --->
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
                                
                                <th>Registration Number</th>
                                <th>Reference Number</th>
                                <th>DUE</th>
								<th>REMAINING</th>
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
      //   loadScheduledTable();
       //  loadExpScheduledTable(); //expired schedule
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
                    console.log(response);
                    msg = JSON.parse(response);
                    console.log(msg);
                    var eventArray = msg;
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
            var lurl = "<?php echo base_url(); ?>MyAccount/getConflictSchedule_req";
            sh_table = $("#tbScheduled").DataTable({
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
    
	<?php 
	$date=DATE('Y/m/d');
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
                "render": function (data) {
                    if(data == '1900-01-01 00:00:00')
                        return '';
                    return moment(data).format('MM/DD/YYYY');
                }
            },
            {
                data: 'daystildue',
                render: function(data)
                {
                    if(data > 0)
                    {
                        return data + ' Days';
                    }
                    else 
                    {
                        return '<label style="color: red">OVERDUE</label>';
                    }
                }
            
            },
            ]

        });
    }
</script>