<style> 

    .table tfoot th, .table thead th {
    font-size: 0.5rem;
    max-width: 10px;
}


</style>
<div class="element-wrapper">
    <div class="element-actions">
    </div>
    <div class="element-header">Aircraft Activity</div>
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <div class="sHeader2">Operator History and Pilot Logbooks</div>
                
            <div class="sBody">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group row" >
                            <label class="col-md-4">Pilot:</label>
                            <div class="col-md-8">
                                <?php echo $Pilots ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group row" >
                            <label class="col-md-4">Origin:</label>
                            <div class="col-md-8">
                                <?php echo $Origins ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group row" >
                            <label class="col-md-4">Destination:</label>
                            <div class="col-md-8">
                                <?php echo $Destinations ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                     <div class="col-md-4">
                        <div class="form-group row" >
                            <label class="col-md-4">N-Number:</label>
                            <div class="col-md-8">
                                <?php echo $Aircrafts ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group row" >
                            <label class="col-md-4">Leg Type:</label>
                            <div class="col-md-8">
                                <?php echo $LegTypes ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                         <div class="form-group row" >

                            <label class="col-md-4">Date</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control multi-daterange" id="txDate" name="txDate" />
                            </div>
                        </div>
                    </div>
                   
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group row" >
                            <div class="col-md-4"></div>
                            <div class="col-md-8">
                                <button class="btn btn-primary" onclick="loadActivityTable()">Filter List</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                    </div>
                </div>
                 <div class="table-responsive" style="font-size:0.5rem">
                    <table id="tbActivity" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>CUST ID</th>
                                <th>AIRCRAFT</th>
                                <th>MTOW</th>
                                <th>NUMBER</th>
                                <th>DATE FLIGHT</th>
                                <th>PIC</th>
                                <th>ACM</th>
                                <th>FROM</th>
                                <th>TO</th>
                                <th>OUT</th>
                                <th>IN</th>
                                <th>BLOCK TIME</th>
                                <th>MAINTSTART</th>
                                <th>MAINTEND</th>
                                <th>TOTAL FLIGHT</th>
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
        
        var pilot = $('#drpPilot :selected').val();
        var aircraft = $('#drpAircraft :selected').val();
        var origin = $('#drpOrigin :selected').val();
        var destination = $('#drpDestination :selected').val();
        var legtype = $('#drpLegType :selected').val();
      
        $('#tbActivity').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>Reporting/getFlightLogBook_req?pilot="+pilot+"&legtype="+legtype+
                "&from="+startDate+"&to="+endDate+"&Aircraft="+aircraft+"&origin="+origin+
                "&destination="+destination;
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
                    messageTop: 'Flight Log Data From '+startDate+' To '+endDate,
                    text: 'Export to Excel',
                    title: 'myFlightData (Flight Log Data)',
                    exportOptions: {
                        columns: [ 0, 1,3,4,5,6,7,8,9,10,11,12,13,14 ]
                    }
                },
                
                {
                    extend: 'pdfHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Flight Log Data From '+startDate+' To '+endDate,
                    text: 'Export to PDF',
                    title: 'myFlightData (Flight Log Data)',
                    orientation: 'landscape',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: [ 0, 1,3,4,5,6,7,8,9,10,11,12,13,14 ]
                    }
                }
        ],
            "aoColumns": [
                { 
                    data: 'custid',  width:"5%"
                },
                { 
                    data: 'aircraft', width:"5%"
                },
                { data: 'mtow', width:"5%"},
                { data: 'number', width:"5%"},
                { data: 'dateflight', width:"5%"},
         
                { data: 'pic', width:"5%"},
                { data: 'acm', width:"5%"},
                { data: 'from', width:"5%"},
                { data: 'to', width:"5%"},
                { data: 'out', width:"5%"},
                { data: 'in', width:"5%"},
                { data: 'blocktime', width:"5%"},
                { data: 'maint_start', width:"5%"},
                
                
                { data: 'maint_end', width:"5%"},
                { data: 'totalflight', width:"5%"},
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
    
</script>