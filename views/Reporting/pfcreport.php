<style> 

    .table tfoot th, .table thead th {
    font-size: 14px;
}
.full-width{
    width: 100% 
}

.text-danger{ color: red !important}

@media print {
 #dvReport {
  display: block !important;
 }
}
</style>

<!--- <link href="<?php echo base_url(); ?>assets/css/select2.min.css" type="text/css" rel="stylesheet" />
 <script src="<?php echo base_url(); ?>assets/js/select2.js" type="text/javascript"></script>--->
<script src="<?php echo base_url(); ?>assets/js/printThis.js" type="text/javascript"></script>


<div id="dvReport" style="display:none"></div>
<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
    <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>


    
    <div class="element-box-tp">        
        
        
         <div class="section">
            <div class="sHeader2">Flight Time Projection Report</div> 
            <div class="sBody" style="padding: 15px 20px;">
                
                <div class="row">
                    <div class="col-md-2">
                        <label>Pilot Name </label>
                    </div>
                    <div class="col-md-3">
                            <div class="col-md-12" id="dropPilot">
                                <?php echo $Pilots2 ?>
                            </div>
                            <div class="col-md-12" id="textPilot" style="display:none">
                                <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                            </div>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary" onclick="printFlightTime()">Print</button>
                    </div>
                </div>
                
            </div>
        </div>
        
        
        
         <div class="section">
            <div class="sHeader2">Annual Flight Time Report</div> 
            <div class="sBody" style="padding: 15px 20px;">
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group row">
                            <label class="col-md-12">Pilot Name</label>
                            <div class="col-md-12" id="dropPilot">
                                <?php echo $Pilots3 ?>
                            </div>
                            <div class="col-md-12" id="textPilot" style="display:none">
                                <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group row">

                            <label class="col-md-12">Year</label>
                            <div class="col-md-12">
                                <select class="form-control year" id="afYear">
                                    <?php echo $years ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group row">

                            <label class="col-md-12">Leg Type</label>
                            <div class="col-md-12">
				           <select class="form-control select2" id="afLegType" multiple>
                                    <?php  echo $LegTypes ?>
									
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                            <label class="col-md-12"></label>
                        <button class="btn btn-primary " onclick="printAnnualFlightTime()">Print</button>
                    </div>
                </div>
                
            </div>
        </div>
        
        
        <div class="section">
            <div class="sHeader2">Flight & Duty Time Report</div> 
            <div class="sBody" style="padding: 15px 20px;">
                
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group row" >
                            <label class="col-md-12">Pilot</label>
                            <div class="col-md-12" id="dropPilot">
                                <?php echo $Pilots ?>
                            </div>
                            <div class="col-md-12" id="textPilot" style="display:none">
                                <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group row" >
                            <label class="col-md-12">Month</label>
                            <div class="col-md-12">
                                <select class="form-control month" id="fdMonth">
                                    <?php echo $months ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group row">

                            <label class="col-md-12">Year</label>
                            <div class="col-md-12">
                                <select class="form-control year" id="fdYear">
                                    <?php echo $years ?>
                                </select>
                            </div>
                        </div>
                    </div>
					
					  <div class="col-md-3">
                        <div class="form-group row">

                            <label class="col-md-12">Leg Type</label>
                            <div class="col-md-12">
				           <select class="form-control select2" id="afLegType1" multiple>
                                    <?php  echo $LegTypes ?>
									
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                            <label class="col-md-12"></label>
                        <button class="btn btn-primary " onclick="displayFDReport()">Display</button>
                    </div>
                </div>
                 <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbFDReport" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Date</th>
                                <th>Duty Start</th>
                                <th>Duty End</th>
                                <th>Duty Total</th>
                                <th>Flight Time</th>
                                <!-- <th>Other</th>
                                <th>TOTAL</th> -->
                                <th>Rest Period</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                        <tfoot class="theader tbfdfooter" style="display: none">
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <!-- <th></th>
                            <th></th> -->
                            <th></th>
                        </tfoot>
                    </table>
                </div>
                
            </div>
        </div>
         
        
         <div class="section">
            <div class="sHeader2">Training, Qualifications & Currencies</div> 
            <div class="sBody" style="padding: 15px 20px;">
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group row" >
                            <label class="col-md-12">Pilot</label>
                            <div class="col-md-12" id="dropPilot">
                                <?php echo $Pilots4 ?>
                            </div>
                            <div class="col-md-12" id="textPilot" style="display:none">
                                <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group row">

                            <label class="col-md-12">Type</label>
                            <div class="col-md-12">
                                <?php echo $Type ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3" style="display:none;">
                        <div class="form-group row">

                            <label class="col-md-12">Status</label>
                            <div class="col-md-12">
                                <select class="form-control" id="fqStatus">
                                    <option value="">Select All</option>
                                    <option value="Overdue">Overdue</option>
                                    <option value="Upcoming">Upcoming</option>
                                    <option value="Future">Future</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                            <label class="col-md-12"></label>
                        <button class="btn btn-primary " onclick="displayPilotQualifications()">Display</button>
                    </div>
                </div>
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbPilotQuals" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <!---<th></th>
                                <th>Pilot Name</th>
								---->
                                <th>Type</th>
                                <th>Last Complied With</th>
                                <th>DUE DATE</th>
                                <th>DAYS UNTIL DUE</th>
                                <th>COMMENTS</th>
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
    
	$("#afLegType").attr("data-placeholder","Select Leg");
	$("#afLegType").select2();	
	$("#afLegType1").select2();	
    var mt_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
            //Select current month 
            var mnt = moment().format('M');
            $('.month').val(mnt).trigger('change');
            $('.year').val(moment().format('YYYY')).trigger('change');
            if(actype==2)
            {
               $('#dropPilot').hide();
               $('#textPilot').show();
            }
            displayFDReport
         //   displayPilotQualifications();
     });
     
    var totals = [0,0,0,0,0,0];
    var trest = 0;
     function displayFDReport()
     {
			var mnt = $('#fdMonth :selected').val();
			var yr = $('#fdYear :selected').val();
			var pid = $('#drpPilot :selected').val();
			/* console.log(mnt);
			console.log(yr);
			console.log(pid); */
			var leg = $("#afLegType1").select2('val'); //$('#afLegType').val();

			var Legs=leg.join(',');
			var legType = $('#afLegType1').select2('data'); 

			var legTitle='';
	 
			//legType.forEach(function (item) { 
			//console.log(item);
			//legTitle  +=item.text+","; 
			//})
			
			leg = (leg=='-1'?'':leg);
			
			
	   
			$('#tbFDReport').DataTable().clear().destroy();
			var lurl = "<?php echo base_url(); ?>Reporting/getFlightDuty_req?pilotid="+pid+"&month="+mnt+
                "&year="+yr+'&leg='+Legs;
        ac_table = $("#tbFDReport").DataTable({
            searching: true, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop:  $('#drpPilot :selected').text(),
                    text: 'Export to Excel',
                    title: 'FLIGHT AND DUTY TIME RECORD ('+$('#fdMonth :selected').text()+ ' / '+$('#fdYear :selected').text()+
                            ')' ,  footer: true, 
		            messageBottom:  function () { return getTotalRest(); }
                },
                {
                    extend: 'pdfHtml5',
                    className: 'btn btn-outline-info btnExport',
                    messageTop:  $('#drpPilot :selected').text(),
                    text: 'Export to PDF',
                    title: 'FLIGHT AND DUTY TIME RECORD ('+$('#fdMonth :selected').text()+ ' / '+$('#fdYear :selected').text()+
                            ')' ,  footer: true, 
		            messageBottom:  function () { return getTotalRest(); }
                }
            ],
            "aoColumns": [
		
                { 
                    data: 'theday'
                },	
                { 
                    data: 'start', 
                    render:function(data)
                    {
                        if(data == '1900-1-1')
                            return '';
                        return moment(data).format("HH:mm");
                    }
                },	
                { 
                    data: 'end', 
                    render:function(data)
                    {
                        if(data == '1900-1-1')
                            return '';
                        return moment(data).format("HH:mm");
                    }
                },
                { 
                    data: 'totaldutytime',
                    render:function(data)
                    {
                        if(data ==0)
                            return "";
                        return data.toString().toHHMM();
                    }
                },
                { 
                    data: 'pic',
                    render:function(data)
                    {
                        if(data ==0)
                            return "";
                        return data.toString().toHHMM();
                    }
                },
                // { 
                //     data: 'other',
                //     render:function(data)
                //     {
                //         if(data ==0)
                //             return "";
                //         return data.toString().toHHMM();
                //     }
                // },
                // { 
                //     data: 'pic',
                //     render:function(data)
                //     {
                //         if(data ==0)
                //             return "";
                //         return data.toString().toHHMM();
                //     }
                // },
                { 
                    data: 'restperiod', 
                    render:function(data)
                    {
                        if(data == '1')
                            return 'RP';
                        return '';
                    }
                }
            ],
            "footerCallback": function (row, data, start, end, display) {
                var api = this.api();
                
                for(i=3; i<6; i++)
                {
                    if (api.column(i).data().length) {
                        tot = api.column(i).data().reduce(function (a, b) { return a + b; });
                        totals[i] = tot;
                    }
                    else 
                    {
                        totals[i] = 0;
                    }
                }
                for (i = 1; i < 6; i++) {
                    if(i==5)
                    {
                        $(api.column(i).footer()).html(totals[i])
                        trest = totals[i]; 
                        console.log(trest);
                    }
                    else 
                    {   
                        $(api.column(i).footer()).html( totals[i].toString().toHHMM())
                    }
                }
               $(api.column(0).footer()).html('Totals');
               $(api.column(1).footer()).html('');
               $(api.column(2).footer()).html('');
               $('.tbfdfooter').show();
            }

        });
     }
     function getTotalRest()
     {
         return  trest + ' rest periods taken this quarter, 13 rest periods are required by March 31, 2019.';
     }
     function printFlightTime()
     {
        var pid = $('#drpFLPilot :selected').val();
        if(pid == '-1')
        {
            swal('Please select a pilot');
            return; 
        }
        $("#loaderwrapper").show();
        
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Reporting/getFlightLimit_req',
            data: {pilot:pid},
//            xhrFields: {
//                responseType: 'blob'
//            },
            success: function (response, status, xhr) {
                $("#loaderwrapper").hide();
                $('#dvReport').html(response);
                printReport();
 
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
     }
     
    function printAnnualFlightTime()
    {
       var pid = $('#drpAFLPilot :selected').val();
       var year = $('#afYear :selected').val();
     //  var leg = $('#afLegType :selected').val();
	    var leg = $("#afLegType").select2('val'); //$('#afLegType').val();
	   //console.log(leg);
	  // return false;
	  var legType = $('#afLegType').select2('data'); 

	    var legTitle='';
	 
		legType.forEach(function (item) { 
		legTitle  +=item.text+","; 
		})
	 
	//  var legType1 = legType.text.join(',');
		//  console.log(legType1); 
       leg = (leg=='-1'?'':leg);
       if(pid == '-1')
       {
           swal('Please select a pilot');
           return; 
       }

       $("#loaderwrapper").show();
       $.ajax({
           type: 'POST',
           url: '<?php echo base_url(); ?>Reporting/getAnnualFlightLimit_req',
           data: {pilot:pid, year:year, leg: leg,legtitle:legTitle},
           success: function (response) {
               $("#loaderwrapper").hide();
                $('#dvReport').html(response);
                printReport();
           },
           error: function (response) {

               $("#loaderwrapper").hide();
               swal(response);
           }
       });
    }
     
    function printReport()
    {

               $("#dvReport").printThis({
                   copyTagClasses: true,
                   importStyle: true,
                   importCSS: true,
                   header: null,
                   footer: null,
                   canvas: true
               });
    }
    function displayPilotQualifications()
    {
        var pid = $('#drpFQLPilot :selected').val();
        pid = (pid=='-1'?'':pid);
		var type_text='';
        var type = $('#drpType :selected').val();
		var type_text = $('#drpFQLPilot :selected').text(); 

		 //var type_text = $('#drpType :selected').text();
        type = (type == '-1'?'':type);
        var status = $('#fqStatus :selected').val();
        $('#tbPilotQuals').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>Reporting/GetPFCPilotTraining_req?pilot="+pid+
                "&type="+type+"&status="+status;
        pq_table = $("#tbPilotQuals").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "order": [[ 4, 'desc' ]],
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    className: 'btn btn-outline-info btnExport',
                    title: 'Pilot & Flight Crew Training Quals',
                    text: 'Export to Excel',
                    messageTop: 'Pilot : '+type_text ,  footer: true
                },
                {
                    extend: 'pdfHtml5',
                    className: 'btn btn-outline-info btnExport',
                    title: 'Pilot & Flight Crew Training Quals Report',
                    text: 'Export to PDF',
                    messageTop: 'Pilot : '+type_text ,  footer: true
                }
            ],
            "aoColumns": [
                /*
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
				*/
              //  { data: 'pilotname'},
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
                }
            ]

        });
    }
    
         	
</script>

