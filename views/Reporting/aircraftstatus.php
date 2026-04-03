<style> 

   
.full-width{
    width: 100% 
}

.btnExport{
    /*color: #5bc0de !important;
    background-color: transparent !important;
    background-image: none !important;
    border-color: #5bc0de !important;
    font-size: 10px !important;
	*/
	    border-radius: 4px;
	color: #fff !important;
    background-color: #047bf8 !important;
    border-color: #047bf8 !important;
}
</style>

<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
      <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>

    
    <div class="element-box">        
        
         <div class="section">
            <!--<div class="sHeader2">Aircraft Status Data</div>-->
                
            <div class="">
                
                <div class="row">
                     <div class="col-md-6">
                        <div class="form-group row" >
                            <label class="col-md-6">Aircraft Registration Number :</label>
                            <div class="col-md-6">
                                <?php echo $Aircrafts ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group row" >
                            <div class="col-md-12">
                                <button class="btn btn-primary" onclick="loadMaintenanceTable()">Filter List</button>
                            </div>
                        </div>
                    </div>
                   
                </div>
                 <div class="table-responsive" style="font-size:9px">
                    <table id="tbMaintenance" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                               
                                <th>REGISTRATION NUMBER</th>
                                <th>INSPECTION ITEM</th>
                                <!--<th>FREQUENCY TYPE</th>
                                <th>FREQUENCY</th>-->
                                <th>REFERENCE</th>
                               <!--- <th>DATE COMPLIED WITH</th>--->
                                <!---<th>LAST COMPLIED WITH</th>-->
                                <th>NEXT INSPECTION</th>
                               <!--- <th>ALERT TIME</th>--->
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
    
    var mt_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         loadMaintenanceTable();
     });
     
     
     function loadMaintenanceTable()
     {
         
        var aircraft = $('#drpAircraft :selected').val();
        aircraft = (aircraft == "-1"?"":aircraft);
        $('#tbMaintenance').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>Reporting/GetMaintenance_req?aicraft="+aircraft;
        mt_table = $("#tbMaintenance").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Aircraft Status Data',
                    text: 'Export to Excel',
                    title: 'myFlightData (Aircraft Status Data)',
                    exportOptions: {
                        columns: [ 1,2,3,4]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Aircraft Status Data',
                    text: 'Export to PDF',
                    orientation: 'landscape',
                    title: 'myFlightData (Aircraft Status Data)',
                    exportOptions: {
                        columns: [ 1,2,3,4 ]
                    }
                }
            ],
            "aoColumns": [
               
                { data: 'aircrafttailnumber'},
                { data: 'type'},
               /* { data: 'frequencytype'},
                { data: 'frequency'},
               */
			   { data: 'reference'},
                /*{ 
                    data: 'compliedwith',
                    "render":function(data)
                    {
                        if(data=='01/01/1900' || data === '1900-01-01 00:00:00')
                        {
                            return '';
                        }
                        return data;
                    }
                },*/
				/*
               { 
                    data: 'hourcompliedwith',
                    "render":function(data)
                    {
                        return data+' hours';
                    }
                },*/
                { 
                    data: 'nextinspectiondue',
                    "render":function(data, type, full)
                    {
                        try 
                        {
                            if(full['frequencytype'] === 'Hours')
                            {
                                if( parseInt(full[initialtime])/60 > parseInt(data))
                                {
                                    return '<span class="text-danger">'+parseFloat(data).toFixed(1)+' hours</span>';
                                }
                                return parseFloat(data).toFixed(1) + ' hours';
                            }
                            else if(full['frequencytype'] === 'Cycles')
                            {
                                var tcycle = parseFloat(full['initialcycles']) + parseFloat(full['initialcycles']);
                                data = parseFloat(full['hourcompliedwith']) + parseFloat(full['frequency']);
                                if( tcycle > data)
                                {
                                    return '<span class="text-danger">'+data.toFixed(1)+' cycles</span>';
                                }
                                return parseFloat(data).toFixed(1) + ' cycles';
                            }
                            else if(full['frequencytype'] === 'Date' ||full['frequencytype'] === 'Days')
                            {
                                data = '';
                                if(full['duedate'] != null)
                                {
                                    data = full['duedate'];
                                    if(moment() > moment(data))
                                    {
                                        return '<span class="text-danger">'+data+'</span>';
                                    }
                                }
                                return data;
                            }
                            else 
                            {
                                return data; 
                            }
                            
                            
                        }
                        catch
                        {
                            return data;
                        }
                    }
                },
             //   { data: 'alerttime'},
                 {
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="Edit('+data+')">Edit</span>';
                        }
                    }
                },
                {
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="Delete('+data+')">Delete</span>';
                        }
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
            url: '<?php echo base_url(); ?>Reporting/GetMaintEdit/'+id,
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
        
        if(confirm('Are you sure you want to delete this item?')=== false)
        {
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>Reporting/DeleteAircraftReminder/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Record deleted successfully");
                    mt_table.ajax.reload();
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
</script>