<style> 

    .table tfoot th, .table thead th {
    font-size: 0.7rem;
}
.full-width{
    width: 100% 
}
.btn-link{
    font-size: 12px
}
.btnExport{
    color: #5bc0de !important;
    background-color: transparent !important;
    background-image: none !important;
    border-color: #5bc0de !important;
    font-size: 10px !important;
}

	tfoot{
		
		background: #1977cc;
		color: white;
	}
</style>

<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
    <div class="element-header">Pilot Off Duty</div>
    
    <div class="element-box">        
        
         <div class="section">
            <!--<div class="sHeader2">Aircraft Status Data</div>-->
                
            <div class="">
                
                <div class="row">
                     <div class="col-md-5">
                        <div class="form-group row" >
                            <label class="col-md-4">Select Pilot :</label>
                            <div class="col-md-8">
                                <?php echo $Pilots ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group row" style="padding-left:10px">

                            <label class="col-md-3">Date</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control multi-daterange-new2" id="txDate" name="txDate" />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group row" >
                            <div class="col-md-12">
                                <button class="btn btn-primary" onclick="loadOffDuty()">List</button>
                            </div>
                        </div>
                    </div>
                   
                </div>
                 <div class="table-responsive" style="font-size:12px">
                    <table id="tbOffDuty" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>SN</th>
                                <th>First Name</th>
                                <th>Last Name</th>
                                <th>Off Date</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
						<tfoot>
							<th></th>
							<th></th>
							<th></th>
							<th></th>
						</tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        
        
    </div>
</div>
<script type="text/javascript">
    
    var od_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         loadOffDuty();
     });
     
     
     function loadOffDuty()
     {
         
        var pilot = $('#drpPilot :selected').val();
        pilot = (pilot == "-1"?"":pilot);
		
		var startDate = $('#txDate').data('daterangepicker').startDate;
        startDate = moment(startDate).format('YYYY/MM/DD');
        
        var endDate = $('#txDate').data('daterangepicker').endDate;
        endDate = moment(endDate).format('YYYY/MM/DD');
		
		
        $('#tbOffDuty').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>Reporting/GetOffDuty_req?pilot="+pilot+
                "&from="+startDate+"&to="+endDate;
				
        od_table = $("#tbOffDuty").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Pilot Off Duty Report From '+startDate+' To '+endDate + ' for Pilot: ' + $('#drpPilot :selected').text(),
                    text: 'Export to Excel',
                    title: 'myFlightData (Pilot Off Duty Report)', footer: true, 
		    messageBottom: '0 rest periods taken this quarter, 13 rest periods are required by March 31, 2019.'
                },
                {
                    extend: 'pdfHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Pilot Off Duty Report From '+startDate+' To '+endDate + ' for Pilot: ' + $('#drpPilot :selected').text(),
                    text: 'Export to PDF',
                    title: 'myFlightData (Pilot Off Duty Report)', footer: true, 
		    messageBottom: '0 rest periods taken this quarter, 13 rest periods are required by March 31, 2019.'
                }
            ],
            "aoColumns": [
                { data: 'sn'},
                { data: 'firstname'},
                { data: 'lastname'},
                { data: 'off_date'}
               
            ], 
			
            "footerCallback": function (row, data, start, end, display) {
                var api = this.api();
				console.log(api);
               $(api.column(2).footer()).html('<div style="text-align: right">Total Days: </div>');
               $(api.column(3).footer()).html(api.rows().count());
            }

        });
     }
     
       
    </script>