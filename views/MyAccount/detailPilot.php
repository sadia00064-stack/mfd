<div class="element-wrapper"><?  $seg = $this->uri->segment(3);  ?>
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
	
    <div class="element-actions"></div>
    <!--<div class="element-header">Currency Listing</div>-->
    <div class="element-header">Pilot Details</div>
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
           <!--- <div class="sHeader2">Pilot Currency</div>--->
                
            <div class="sBody ">
                
			
         
                 <div class="table-responsive" style="font-size:11px">
                   					<h2>Training / Quals</h2>
			<table id="tbPilotQuals1" width="100%" class="table table-striped table-lightfont tbPilotQuals" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                      <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                               
                                <th>Type</th>
                                <th>Last Complied With</th>
                                <th>DUE DATE</th>
                                <th>DAYS UNTIL DUE</th>
                               <!--- <th>DAYS BEFORE ALERT</th>--->
                                <th>COMMENTS</th>
								 <th></th>
                               
                            </tr>
                        </thead>
						<tbody>
						</tbody>
						</table>
						
						
								<h2>Currency</h2>
			<table id="tbPilotCurrency" width="100%" class="table table-striped table-lightfont ">
                    <thead class="theader" style="">
                            <tr>
                               
                                <th>Type</th>
                                
                                <th>DUE DATE</th>
                                <th>DAYS UNTIL DUE</th>
                               <!--- <th>DAYS BEFORE ALERT</th>--->
                                <th>COMMENTS</th>
								 <th></th>
                               
                            </tr>
                        </thead>
									
						<tbody>
						   <tr>
        <td>No Data</td>
        <td>N/A</td>
        <td>N/A</td>
        <td>N/A</td>
        <td></td>
    </tr>
						</tbody>
						</table>
						<h2>Flight Time Limits</h2>
						<table id="tbFlightTimeRem" width="100%" class=" tbPilotFTCLimit table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                               
                                <th>Limit</th>
                                <th>Accumulated</th>
                                <th>Remaining</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead><tbody>
						</tbody>
						<table>
                </div>
                
            </div>
        </div>
        
    </div>
</div>
<script type="text/javascript">
    
    var pq_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
	 
    function loadPilotQualsTable()
    {
            //$.fn.dataTable.moment( 'MM/DD/YYYY' );
           // $('#tbPilotCurrency').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/GetPilotCurrency_req/<?=$seg?>";
            pq_table = $("#tbPilotCurrency").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "order": [[ 2, 'desc' ]],
            "aoColumns": [
               
                { data: 'type'},
                { data: 'due',
				"render":function(data)
                    {
                        return moment(data).format('MM/DD/YYYY');
                    }
					},
                { data: 'daystildue',
				 "render":function(data)
                    {
                        data = parseFloat(data);
                        if(data<=0)
                        {
                            return '<span class="text-danger  txtred">OVERDUE</span>';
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
                { data: 'comment'},
                {   data: 'id',
                    width:"14%",
                    "render":function(data, type, full)
                    {
                        if(actype != 4 && actype != 5 && actype != 2)
                        {
                            var vw = '';
                            if(full['type']!='Pilot Medical')
                            {
                               // vw =  '<a href="<?php echo base_url(); ?>MyAccount/Flight?pilotid='+full['pilotid']+'&type='+full['type']+'">VIEW HISTORY</a>';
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
                        
                    }},
				
            ],
            "drawCallback": function (settings) { 
        // Here the response
        var response = settings.json;
        console.log(response);
    }

        });
    }
	
	
	function loadCustomLimitTable()
    {
        //cl_table
     //   $('#dvFlightTimeRemaining').show();
        $('#tbFlightTimeRem').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/GetAllPilotLimits_req/<?=$seg?>";
            cl_table = $("#tbFlightTimeRem").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
           
            { data: 'LimitType'},
            { data: 'HoursFlown'},
            { data: 'HoursLeft',
			 "render":function(data)
                {
				
				return data;
				//return data.toPrecision(2);
				alert(actype);
				return '<span class="btn btn-link" onclick="Edit('+data+')">Edit</span>';
                    
                }
				
				
				
				},
            { 
                data: 'id',
                "render":function(data)
                {
                    if(actype != 5)
                    {
                        return '<span class="btn btn-link" onclick="Edit('+data+')">Edit</span>';
                    }
                    return '';
                }
            },
            
            { 
                data: 'id',
                "render":function(data)
                {
                    if(actype != 5)
                    {
                       // return '<span class="btn btn-link" onclick="Delete('+data+')">Delete</span>';
                    }
                    return '';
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
            url: '<?php echo base_url(); ?>MyAccount/GetEditLimit/'+id,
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
    
	
	   function loadPilotQualsTable1() //pilot tranings
    {
            $.fn.dataTable.moment( 'MM/DD/YYYY' );
            $('.tbPilotQuals').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/GetPilotTraining_req/<?=$seg?>";
            pq_table = $(".tbPilotQuals").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "order": [[ 4, 'desc' ]],
            "aoColumns": [
               
               
                { data: 'type',sWidth: "25%"},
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
                }
            ],
            "drawCallback": function (settings) { 
        // Here the response
        var response = settings.json;
        console.log(response);
    }

        });
    }
    
     $(document).ready(function () {
		 	 /*  $("#tbPilotCurrency").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
		 });  */
		
         loadPilotQualsTable();
         loadPilotQualsTable1();
         loadCustomLimitTable();
         $('#drpType').change(function() {
            var selected = $("#drpType :selected").val();
            $('#dvCustomType').hide();
            if(selected === 'Custom')
            {
                $('#dvCustomType').show();
            }
        });
        
        if(actype==2)
        {
            $('#frmAddTraining').css('display','none');
            $('#bthd').css('display','none');
        }
     });
 
    function SaveQualification()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        if($('#drpType :selected').val() === "Custom")
        {
            if($('#txCurrencyName').val() === '')
            {
                swal('Please input the name of the currency item');
                return;
            }
            
            if($('#txCurrencyTimes').val() === '')
            {
                swal('Please input the Number of times the items must be completed');
                return;
            }
            
            if($('#txPeriodOf').val() === '')
            {
                swal('Please input Within a period');
                return;
            }
        }
        if($('#drpPilot :selected').val() === "-1")
        {
            swal('Please select a  pilot');
            return;
        }
        
        if($('#drpAircraft :selected').val() === "-1")
        {
            swal('Please select an aircraft');
            return;
        }
        
       // if($('#txBeforeAlert').val() === "-")
        //{
          //  swal('Please input Amount of time before alert');
           // return;
       // }
        
        var frmData = {};
        var p_info = $('#frmAddTraining').serializeArray({ checkboxesAsBools: true });
        $.each(p_info, function (key, input) {

             frmData[input.name] = input.value;

        });
        
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/SavePilotCurrency',
            data: frmData,
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Pilot Currency added successfully");
//                    clearField();
window.location.reload();
                   // pq_table.ajax.reload();
                }
                else
                {
                    swal(response);
                }
                $("#loaderwrapper").hide();
				$('#dvCr').slideToggle(700);

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }
    
</script>