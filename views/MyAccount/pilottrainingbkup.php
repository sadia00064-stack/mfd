<div class="element-wrapper">
    <div class="element-actions"></div>
    <!--<div class="element-header">Training / Quals</div>-->
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <div class="sHeader2">Training / Quals</div>
                
            <div class="sBody">
				<div style="padding-top: 10px; padding-bottom: 20px">
					<input type="button" id="bthd" value="Add Pilot Training / Quals" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="$('#dvTr').slideToggle(700);">
				</div>
                <div id="dvTr" style="display: none">
				
					<form method="post" action="" id="frmAddTraining" name="frmAddTraining" style='padding: 0px 10px; padding-bottom: 20px'>

                    <legend> <span>Add Pilot Training / Quals</span></legend>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="" class="col-md-3"> Type <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <?php echo $Type ?>
									<br>
									<div id="dvCustom" style="display: none;">
                                        <input type="text" id="txCustomItem" placeholder="Add Custom Type" name="txCustomItem" class="form-control">
                                    </div>
                                </div>    
								
								
                            </div>

                        </div>
                        <div class="col-md-6">

                            <div class="form-group row">
                                <label for="" class="col-md-4"> Pilot Name <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <?php echo $Pilots ?>
                                </div> 
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="" class="col-md-3"> Frequency Type <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <?php echo $FreqType ?>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="form-group row" id="dvFrequency">
                                <label for="" class="col-md-4"> Frequency <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <select class="form-control" id="drpFrequency" name="drpFrequency">
                                        <?php echo $Frequencys ?>
                                    </select>
                                </div>                                
                            </div>
                            <div class="form-group row" style="display: none" id="dvDays">
                                <label for="" class="col-md-4"> Days <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="txDays" name="txDays" />
                                </div>                                
                            </div>
                            <div class="form-group row" style="display: none" id="dvDueDate">
                                <label for="" class="col-md-4"> Next Due Date: <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control single-daterange4" id="dtDueDate" name="dtDueDate" />
                                </div>                                
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6" style="display:none;">
                            <div class="form-group row">
                                <label for="" class="col-md-3"> Amount of time before alert: <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="txBeforeAlert" name="txBeforeAlert" value="30" />
                                </div>
                            </div>

                        </div>
                        <div class="col-md-6">

                            <div class="form-group row">
                                <label for="" class="col-md-3"> Comments </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="txComment" name="txComment" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row"  id="dvBeginOn" >
                                <label for="" class="col-md-4"> Last Complied with <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control single-daterange4" id="dtBeginOn" name="dtBeginOn" />
                                </div>                                
                            </div>
                        </div>
                    </div>
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveQualification()">
                    </div>
                </form>
                
				</div>
				
				<legend><span>View Pilot Training / Quals</span></legend>
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbPilotQuals" width="100%" class="table table-striped table-lightfont tbPilotQuals" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                               
                                <th>Pilot Name</th>
                                <th>Type</th>
                                <th>Last Complied With</th>
                                <th>DUE DATE</th>
                                <th>DAYS UNTIL DUE</th>
                               <!--- <th>DAYS BEFORE ALERT</th>--->
                                <th>COMMENTS</th>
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
    
    var pq_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         loadPilotQualsTable();
		 
		   //Add custom inspection item 
        $('#drpType').append($('<option>', {value:'Add Custom Type', text:'Add Custom Type'}));
        //dvCustom
        $('#drpType').change(function() {
            var selected = $("#drpType :selected").val();
            $('#dvCustom').hide();
            if(selected === 'Add Custom Type')
            {
                $('#dvCustom').show();
            }
        });
		
		
         $('#drFreqType').change(function() {
            var selected = $("#drFreqType :selected").val();
            $('#dvFrequency').hide();
            $('#dvDays').hide();
            $('#dvDueDate').hide();
            $('#dvBeginOn').hide();
            if(selected === 'Calendar Month')
            {
                $('#dvFrequency').show();
                $('#dvBeginOn').show();
            }else if(selected === 'Days')
            {
                $('#dvDays').show();
                $('#dvBeginOn').show();
            }else
            {
                $('#dvDueDate').show();
            }
        });
        
        if(actype==2)
        {
            $('#frmAddTraining').css('display','none');
            $('#bthd').css('display','none');
        }
     });
    
    function loadPilotQualsTable()
    {
            $.fn.dataTable.moment( 'MM/DD/YYYY' );
            $('.tbPilotQuals').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/GetPilotTraining_req";
            pq_table = $(".tbPilotQuals").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "order": [[ 4, 'desc' ]],
            "aoColumns": [
               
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
                ///{ data: 'alertdays'},
                { 
                    data: 'comment',
                    "render":function(data)
                    {
                        if(data !== "")
                        {
                           // return '<img src="<?php echo base_url(); ?>assets/img/Notes.jpg" />';            
							 return data;            
                        }
                        else 
                        {
                            return "";
                        }
                    }
                },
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
                                //vw =  '<a href="<?php echo base_url(); ?>MyAccount/Flight?pilotid='+full['pilotid']+'&type='+full['type']+'">VIEW HISTORY</a>';
                            }
                            
                            if(full['itemtype'] == 'Pilot Qualifications')
                            {
                                return '<a href="<?php echo base_url(); ?>MyAccount/EditPilotTraining/'+data+'">EDIT</a> ' + vw;
                            }
                            return '<a href="<?php echo base_url(); ?>MyAccount/EditPilotCurrency/'+data+'">EDIT</a> ' + vw;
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
                    swal("Pilot Training/ Quals deleted successfully");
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
        
       // if($('#txBeforeAlert').val() === "")
        //{
          //  swal('Please input Amount of time before alert');
           /// return;
        ///}
        
        var frmData = {};
        var p_info = $('#frmAddTraining').serializeArray({ checkboxesAsBools: true });
        $.each(p_info, function (key, input) {

             frmData[input.name] = input.value;

        });
		
		 if($('#drpType').val() === 'Add Custom Type')
        {
            //txCustomItem
            frmData['drpType'] =  $('#txCustomItem').val();
        }
        
		//console.log(frmData);
		//return;
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/SavePilotQualification',
            data: frmData,
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Pilot Training/ Quals successfully saved");
//                    clearField();
                    pq_table.ajax.reload();
                }
                else
                {
                    swal(response);
                }
                $("#loaderwrapper").hide();
				$('#dvTr').slideToggle(700);

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }
    
</script>