<style> 

.btnExport{
    color: #5bc0de !important;
    background-color: transparent !important;
    background-image: none !important;
    border-color: #5bc0de !important;
    font-size: 10px !important;
}

</style>
<div class="element-wrapper">
    <div class="element-actions"></div>
    <div class="element-header">Pilot Crew Qualifications</div>
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <div class="sHeader2">Pilot & Flight Crew Qualifications</div>
                
            <div class="sBody">
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group row" >
                            <label class="col-md-4">Pilot:</label>
                            <div class="col-md-8" id="dropPilot">
                                <?php echo $Pilots ?>
                            </div>
                            <div class="col-md-8" id="textPilot" style="display:none">
                                <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group row" >
                            <label class="col-md-4">Type:</label>
                            <div class="col-md-8">
                                <?php echo $Type ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group row" >
                            <label class="col-md-4">Status:</label>
                            <div class="col-md-8">
                                <select id="drpStatus" name="drpStatus" class="form-control">
                                    <option value="">Select All</option>
                                    <option value="1">Overdue</option>
                                    <option value="2">Upcoming</option>
                                    <option value="3">Future</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group row" >
                            <div class="col-md-4"></div>
                            <div class="col-md-8">
                                <button class="btn btn-primary" onclick="loadPilotQualsTable()">Display</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                    </div>
                </div>
                
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbPilotQuals" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th></th>
                                <th>Pilot Name</th>
                                <th>Type</th>
                                <th>Last Complied With</th>
                                <th>DUE DATE</th>
                                <th>DAYS UNTIL DUE</th>
                                <th>DAYS BEFORE ALERT</th>
                                <th>COMMENTS</th>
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
    
    var pq_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
        loadPilotQualsTable();
        if(actype==2)
        {
           $('#dropPilot').hide();
           $('#textPilot').show();
        }
     });
    
    function loadPilotQualsTable()
    {
            $('#tbPilotQuals').DataTable().clear().destroy();
            
            var pilot = $('#drpPilot :selected').val();
            pilot = (pilot === "-1"?"":pilot);
            
            var type = $('#drpType :selected').val();
            type = (type==="-1"?"":type);
            
            var status = $('#drpStatus :selected').val();
            
            var lurl = "<?php echo base_url(); ?>Reporting/GetAllPilotQuals_req?pilot="+pilot+"&type="+type+
                    "&status="+status;
            
            pq_table = $("#tbPilotQuals").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Pilot Qualifications',
                    text: 'Export to Excel',
                    title: 'myFlightData (Pilot Qualifications)',
                    exportOptions: {
                        columns: [ 1,2,3,4,5,6 ]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop: 'Pilot Qualifications',
                    text: 'Export to PDF',
                    title: 'myFlightData (Pilot Qualifications)',
                    exportOptions: {
                        columns: [ 1,2,3,4,5,6 ]
                    }
                }
            ],
            "aoColumns": [
                { 
                    data: 'id',
                    width:"14%",
                    "render":function(data, type, full)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            var vw = '';
                            if(full['type']!='Pilot Medical')
                            {
                                vw =  '<a href="<?php echo base_url(); ?>MyAccount/Flight?pilotid='+full['pilotid']+'&type='+full['type']+'">VIEW HISTORY</a>';
                            }
                            return '<a href="<?php echo base_url(); ?>MyAccount/EditPilotTraining/'+data+'">EDIT</a> ' + vw;
                        }
                        else 
                        {
                            if(full['type']!='Pilot Medical')
                            {
                                return '<a href="<?php echo base_url(); ?>MyAccount/Flight?pilotid="'+full['pilotid']+">VIEW HISTORY</a>";
                            }
                            return '';
                        }
                        
                    }
                },
                { data: 'pilotname'},
                { data: 'type'},
                { 
                    data: 'completed',
                    "render":function(data)
                    {
                        return moment(data).format('MM/DD/YYYY');
                    }
                },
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
                        if(data<=0)
                        {
                            return '<span class="text-danger">OVERDUE</span>';
                        }
                        else if(data>=30)
                        {
                            return data + " Days";
                        }
                        else 
                        {
                            return '<span class="text-warning">'+data+' Days</span>'
                        }
                        
                    }
                },
                { data: 'alertdays'},
                { 
                    data: 'comment',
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
                    }
                }
            ],
            "drawCallback": function (settings) { 
        // Here the response
        var response = settings.json;
        console.log(response);
    }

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
    
    
    function SaveQualification()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        if($('#drFreqType :selected').val() === "-1")
        {
            swal('Please select a frequency type');
        }
        
        if($('#drFreqType :selected').val() === "-1")
        {
            swal('Please select a frequency type');
            return;
        }
        
        if($('#drpType :selected').val() === "-1")
        {
            swal('Please select a  type');
            return;
        }
        
        if($('#txBeforeAlert').val() === "")
        {
            swal('Please input Amount of time before alert');
            return;
        }
        
        var frmData = {};
        var p_info = $('#frmAddTraining').serializeArray({ checkboxesAsBools: true });
        $.each(p_info, function (key, input) {

             frmData[input.name] = input.value;

        });
        
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/SavePilotQualification',
            data: frmData,
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Record added successfully");
//                    clearField();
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