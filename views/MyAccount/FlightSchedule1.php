<style> 

    .table tfoot th, .table thead th {
    font-size: 0.7rem;
}
</style>
<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    <div class="element-actions"></div>
    <!--<div class="element-header">Flight Schedule</div>-->
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <div class="sHeader2">Previous Flights Not Logged</div>
            <div class="sBody">
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group row" style="padding-left:10px">
                            <label class="col-md-4">Pilot:</label>
                            <div class="col-md-8" id="dropPilot">
                                <?php echo $Pilots ?>
                            </div>
                            <div class="col-md-8" id="textPilot" style="display:none">
                                <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group row" style="padding-left:10px">
                            <label class="col-md-4">Aircraft:</label>
                            <div class="col-md-8">
                                <?php echo $Aircrafts ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2"></div>
                </div>
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group row" style="padding-left:10px">

                            <label class="col-md-4">Date (From/To)</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control multi-daterange-new-2" id="txDate" name="txDate" />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary" onclick="loadActivityTable()">Filter List</button>
                    </div>
                    <div class="col-md-5">
                    </div>
                </div>
                 <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbActivity" width="100%" class="table table-striped table-lightfont" style="width: 100%;">
                        <thead class="theader" style="">
                            <tr>
                                <th>DATE</th>
                                <th>AIRCRAFT</th>
                                <th>FROM</th>
                                <th>To</th>
                                <th>Departure Time</th>
                               
                                <th></th>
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
         loadActivityTable();
         
         if(actype==2)
         {
            $('#dropPilot').hide();
            $('#textPilot').show();
         }
     });
    

	
    function loadActivityTable()
    {
        var startDate = $('#txDate').data('daterangepicker').startDate;
        startDate = moment(startDate).format('YYYY/MM/DD');
        
        var endDate = $('#txDate').data('daterangepicker').endDate;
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
        var lurl = "<?php echo base_url(); ?>MyAccount/getFlightSchedule_req?pilotid="+pilotid+"&type="+type+
                "&from="+startDate+"&to="+endDate+"&Aircraft="+aircraft;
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
                { data: 'departure_airport'},
                
             
				 { data: 'arrival_airport'},
				{  data: 'leg_out_time',
                    "render":function(data)
                    {
                        return moment(data).format('HH:mm');
						}
				},
               
				 
                {
                    data: 'id',
                    "render":function(data, type, full)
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
                },
                
				{
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="DelLogbook('+data+')">Delete</span>';
                        }
                        return '';
                    }
                },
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
    
</script>