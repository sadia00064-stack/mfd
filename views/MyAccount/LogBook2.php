<style> 

    .table tfoot th, .table thead th {
    font-size: 0.5rem;
    max-width: 5px;
}
.btnExport{
    color: #5bc0de !important;
    background-color: transparent !important;
    background-image: none !important;
    border-color: #5bc0de !important;
    font-size: 10px !important;
}

</style>
<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    <div class="element-actions" id="dvAction">
        <!--<button class="btn btn-primary btn-sm" onclick="exportrecord()"><i class="os-icon os-icon-ui-22"></i><span>Export to excel</span></button>-->
    </div>
    <div class="element-header">Aircraft Activity</div>
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <div class="sHeader2">Operator History and Pilot Logbooks</div>
                
            <div class="sBody">
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group row" style="padding-left:10px">
                            <label class="col-md-4">Pilot:</label>
                            <div class="col-md-8">
                                <?php echo $Pilots ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group row" style="padding-left:10px">
                            <label class="col-md-4">N-Number:</label>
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

                            <label class="col-md-4">Date</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control multi-daterange" id="txDate" name="txDate" />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary" onclick="loadActivityTable()">Filter List</button>
                    </div>
                    <div class="col-md-5">
                    </div>
                </div>
                 <div class="table-responsive" style="font-size:0.5rem">
                    <table id="tbActivity" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>DATE</th>
                                <th>N-NUMBER</th>
                                <th>Type</th>
                                <th>FROM</th>
                                <th>To</th>
                                <th>Out Time</th>
                                <th>In Time</th>
                                <th>TOTAL TIME</th>
                                <th>CREW POSITION</th>
                                <th>LEG TYPE</th>
                                <th>TAKE OFF LANDINGS</th>
                                <th>INST. APPR</th>
                                <th>HOLDS</th>
                                <th>TRACKING</th>
                                <th>NIGHT</th>
                                <th>INSTR</th>
                                <th>NOTES</th>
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
     });
    
    function loadActivityTable()
    {
        var startDate = $('#txDate').data('daterangepicker').startDate;
        startDate = moment(startDate).format('YYYY/MM/DD');
        
        var endDate = $('#txDate').data('daterangepicker').endDate;
        endDate = moment(endDate).format('YYYY/MM/DD');
        
        pilotid = $('#drpPilot :selected').val();
        var aircraft = $('#drpAircraft :selected').val();
        if(aircraft === "-1")
        {
            aircraft = "";
        }
        $('#tbActivity').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>MyAccount/getPilotLogBook_req?pilotid="+pilotid+"&type="+type+
                "&from="+startDate+"&to="+endDate+"&Aircraft="+aircraft;
        ac_table = $("#tbActivity").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": true,
            "pageLength": 25,paging: true, 
            "sAjaxSource": lurl,
             dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Aircraft Activity From '+startDate+' To '+endDate,
                    text: 'Export to Excel',
                    title: 'My Flight Data (Aircraft Activity)',
                    exportOptions: {
                        columns: [ 0, 1,3,4,5,6,7,8,9,10,11,12,13,14,15 ]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Aircraft Activity From '+startDate+' To '+endDate,
                    text: 'Export to PDF',
                    title: 'My Flight Data (Aircraft Activity)',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: [ 0, 1,3,4,5,6,7,8,9,10,11,12,13,14,15 ]
                    }
                }
        ],
            "aoColumns": [
                { 
                    data: 'leg_out_time', 
                    "render":function(data)
                    {
                        return moment(data).format('MM/DD/YYYY');
                    }, width:"5%"
                },
                { 
                    data: 'aircrafttailnumber', width:"5%"
                },
                { data: 'aircraft_type', width:"5%"},
                { data: 'departure_airport', width:"5%"},
                { data: 'arrival_airport', width:"5%"},
                { 
                    data: 'leg_out_time',
                    "render":function(data)
                    {
                        return moment(data).format('HH:mm');
                    }, width:"5%"
                },
                { 
                    data: 'leg_in_time',
                    "render":function(data)
                    {
                        return moment(data).format('HH:mm');
                    }, width:"5%"
                },
                { 
                    data: 'new_calculated_time', width:"5%"
                },
                { data: 'crewposition', width:"5%"},
                { data: 'legtype', width:"5%"},
                { data: 'takeofflanding', width:"5%"},
                { data: 'instrumentapproaches', width:"5%"},
                { data: 'holds', width:"5%"},
                { data: 'tracking', width:"5%"},
                { data: 'night', width:"5%"},
                { data: 'instrumenttimes', width:"5%"},
                { 
                    data: 'notes',
                    "render":function(data)
                    {
                        if(data !== "")
                        {
                            return '<img src="<?php echo base_url(); ?>assets/img/Notes.jpg" />';                           
                        }
                        else 
                        {
                            return "";
                        }
                    }, width:"5%"
                }, 
                {
                    data:"id",
                    "render":function(data){
                        return '<span class="btn btn-link" style="font-size: 0.6rem;" onclick="Edit('+data+')">Edit</span>';
                    }, width:"3%"
                },
                {
                    data:"id",
                    "render":function(data){
                        return '<span class="btn btn-link" style="font-size: 0.6rem;" onclick="Delete('+data+')">Delete</span>';
                    }, width:"3%"
                }
            ]

        });
    }
    
    
    function Delete(id)
    {
        
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        if(confirm('Are you sure you want to delete this record?') === false)
        {
            return; 
        }
        
             //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/DelLogbook2/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Record deleted successfully!');
                    ac_table.ajax.reload();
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
    
    function Edit(id)
    {
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/GetLogBookEdit/'+id,
            data: {isEntered: 'No'},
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
    
</script>