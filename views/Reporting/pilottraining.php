<style> 

/* .btnExport{
    color: #5bc0de !important;
    background-color: transparent !important;
    background-image: none !important;
    border-color: #5bc0de !important;
    font-size: 10px !important;
}
 */
 tr.selected {
        background-color: #0a7cf854 !important;
    }

    table tbody tr {
        cursor: pointer;
    }
</style>
<div class="element-wrapper">
    <div class="element-actions"></div>
        <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>

    
    <div class="element-box">        
        
         <div class="section" id="dvPilotHour">
            <!--<div class="sHeader2">Pilot & Flight Crew Qualifications</div>-->
                
            <div class="">                
                 <div class="table-responsive" style="font-size:11px; display:none">
                    <table id="tbPilots" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Pilot</th>
                                <th>Training/Qual</th>
                                <th>Due By</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
                
                
                <div class="row" >
                   <div class="col-md-6" >
                       <div class="form-group row"  style="padding-left:10px">
                           <label class="col-md-4">Pilot Name <span class="text-danger" style="display:none;">*</span></label>
                           <div class="col-md-8">
                               <?php echo $Pilots ?>
                           </div>
                       </div>
                   </div>
                   <div class="col-md-6">

                   </div>
               </div>
                
                
                <div class="table-responsive" style="font-size:11px;" id="dvCurrency">
                    <table id="tbTraining" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
<!--                                <th>Pilot</th>-->
                                <th>Training/Qual</th>
                                <th>Due By</th>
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
    
    var pq_table = '';
    var cr_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
        //loadPilots();
        loadCurrency(-1);
     });
    
    function loadPilots()
    {
            $('#tbPilots').DataTable().clear().destroy();
                        
            var lurl = "<?php echo base_url(); ?>Reporting/GetTraining_req";
            
            pq_table = $("#tbPilots").DataTable({
//            "bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
//            dom: 'Bfrtip',
//            buttons: [
//                {
//                    extend: 'excelHtml5',
//                    className: 'btn btn-outline-info btnExport',
//                    messageTop: 'Pilot Currency',
//                    text: 'Export to Excel',
//                    title: 'My Flight Data (Pilot Currency)'
//                },
//                {
//                    extend: 'pdfHtml5',
//                    className: 'btn btn-outline-info btnExport',
//                    messageTop: 'Pilot Currency',
//                    text: 'Export to PDF',
//                    title: 'My Flight Data (Pilot Currency)'
//                }
//            ],
            "aoColumns": [
                { data: 'pilotname'},
                { data: 'nextqualtype'},
                { 
                    data: 'nextqualdue',
                    "render":function(data)
                    {
                        return moment(data).format('MM/DD/YYYY');
                    }
                }
            ]
        });
        
        
        //Add selection 
         $('#tbPilots tbody').on('click', 'tr', function () {
            if ($(this).hasClass('selected')) {
                $(this).removeClass('selected');
                $('#dvCurrency').hide();
            }
            else {
                pq_table.$('tr.selected').removeClass('selected');
                $(this).addClass('selected');

                data = null;
                var data = pq_table.rows('.selected').data()[0];
                loadCurrency(data.pilotid);


            }
        });
    }
    
    
    function PilotChanged()
    {
        var pid = $('#drpPilot').val();
        loadCurrency(pid);
    }
    
    function loadCurrency(pid)
    {
            $('#tbTraining').DataTable().clear().destroy();
            
            $('#dvCurrency').show();
            var lurl = "<?php echo base_url(); ?>Reporting/GetPilotTraining_req/"+pid;
            
            cr_table = $("#tbTraining").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Pilot Currency - ' + $('#drpPilot :selected').text(),
                    text: 'Export to Excel',
                    title: 'myFlightData (Pilot Currency)'
                },
                {
                    extend: 'pdfHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Pilot Currency - ' + $('#drpPilot :selected').text(),
                    text: 'Export to PDF',
                    title: 'myFlightData (Pilot Currency)'
                }
            ],
            "aoColumns": [
//                { data: 'pilotname'},
                { data: 'type'},
                { 
                    data: 'due',
                    "render":function(data)
                    {
                        return moment(data).format('MM/DD/YYYY');
                    }
                }
            ]

        });
        
    }
    function DelLogbook(id)
    {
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
                    pq_table.ajax.reload();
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