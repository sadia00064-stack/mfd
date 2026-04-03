<div class="element-wrapper">
    <div class="element-actions"></div>
    <!--<div class="element-header">Currency Listing</div>-->
    <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
           <!--- <div class="sHeader2">Pilot Currency</div>--->
                
            <div class="sBody ">
                
				<div style="padding-top: 10px; padding-bottom: 20px">
					<input type="button" value="Add Pilot Currency" class="bluebtn btn-outline-info"  id="bthd"  style="display: block; margin: 0 auto;" onclick="$('#dvCr').slideToggle(700);">
				</div>
                <div id="dvCr" style="display: none">
				
					<form method="post" action="" id="frmAddTraining" name="frmAddTraining" style='padding: 0px 10px; padding-bottom: 20px'>

                    <legend> <span>Add Currency</span></legend>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="" class="col-md-3"> Create Currency Item <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <?php echo $CurrencyType ?>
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
                    
                    <div id="dvCustomType" style="display: none">
                        
                        <div class="row">
                           <div class="col-md-6">

                                <div class="form-group row">
                                    <label for="" class="col-md-3"> Name of Currency Item </label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" id="txCurrencyName" name="txCurrencyName" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">

                                <div class="form-group row">
                                    <label for="" class="col-md-4"> Number of times the items must be completed </label>
                                    <div class="col-md-8">
                                        <input type="number" class="form-control" id="txCurrencyTimes" name="txCurrencyTimes" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    

                        <div class="row">
                           <div class="col-md-6">

                                <div class="form-group row">
                                    <label for="" class="col-md-3"> Within a period of</label>
                                    <div class="col-md-8">
                                        <input type="number" class="form-control" id="txPeriodOf" name="txPeriodOf" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">

                                <div class="form-group row">
                                    <label for="" class="col-md-4"> Of </label>
                                    <div class="col-md-8">
                                        <select class="form-control" name="drpCustomOf" id="drpCustomOf">
                                            <option value="Days">Days</option>
                                            <option value="Weeks">Weeks</option>
                                            <option value="Months">Months</option>
                                            <option value="CalendarMonths">Calendar Months</option>
                                            <option value="Years">Years</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="" class="col-md-3"> Aircraft <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <?php echo $Aircrafts ?>
                                </div>
                            </div>

							
                        </div>
                        
						
						    <div class="col-md-6">

                            <div class="form-group row">
                                <label for="" class="col-md-4">Last Complied with </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control single-daterange4" id="dtDueDate" name="dtDueDate" />
                                </div>
                            </div>
                        </div>
						
						<div class="col-md-6"  style="display:none;">
                            <div class="form-group row">
                                <label for="" class="col-md-3"> Time before Alert: <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="txBeforeAlert" name="txBeforeAlert" value="30" />
                                </div>
                            </div>

                        </div>
                    </div>
                    
                    <div class="row">
                   
                        <div class="col-md-6">

                            <div class="form-group row">
                                <label for="" class="col-md-3"> Comments </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="txComment" name="txComment" />
									</div>
                            </div>
                        </div>
                    </div>
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="bluebtn  btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveQualification()">
                    </div>
                </form>
                
				</div>
                
                 <div class="table-responsive" style="font-size:11px">
                    <!----<table id="tbPilotQuals" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Pilot Name</th>
                                <th>Type</th>
                                <th>DUE</th>
                                <th>REMAINING</th>
                                <th>DAYS BEFORE ALERT</th>
                                <th>COMMENTS</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>---->
					
					<?
					 
					 foreach ($pilots as $object) 
					 {
					?>
					<h2><?=$object[0]["column2"];?></h2>
			<table id="tbPilotQuals1" width="100%" class="table table-striped table-lightfont tbPilotQuals1" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                      <thead class="theader" style="background-color: #1977cc;color: white;">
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
						<?
    foreach ($object as $property => $value) {
		
		if($value["column6"]<0)
			$text="<span class='text-danger'>Overdue</span>";
		else 
			$text=$value["column6"]." Days Left";
		
		$actions='<a href="'.base_url().'MyAccount/EditPilotCurrency/'.$value["column8"].'">Edit</a> <span class="btn btn-link"  onclick="DelLogbook('.$value["column8"].')">Delete</span>' ;
        echo "<tr>";
		echo "<td>".$value["column3"]."</td>";
		
		echo "<td>".date("m/d/Y", strtotime($value["column5"]))."</td>";
		echo "<td>".$text."</td>";
		echo "<td>".$value["column7"]."</td>";
		echo "<td>".$actions."</td>";
		
		echo "</tr>";

    }?> </tbody><?
    echo "</table><br>";
}

					 ?>
                </div>
                
            </div>
        </div>
        
    </div>
</div>
<script type="text/javascript">
    
    var pq_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
		 	 $(".tbPilotQuals1").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
		 });
		 
        // loadPilotQualsTable();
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
        
        // Multi-select aircraft with Select2 (same pattern as pfcreport.php)
        $('#drpAircraft').select2({
            placeholder: 'Select aircraft...',
            allowClear: true,
            width: '100%'
        });
     });
    
    function loadPilotQualsTable()
    {
            $.fn.dataTable.moment( 'MM/DD/YYYY' );
            $('#tbPilotQuals').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/GetPilotCurrency_req";
            pq_table = $("#tbPilotQuals").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "order": [[ 2, 'desc' ]],
            "aoColumns": [
                { data: 'pilotname'},
                { data: 'type'},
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
                        
                    }
                },
                {
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5 && actype != 2)
                        {
                            return '<span class="btn btn-link"  onclick="DelLogbook('+data+')">Delete</span>';
                        }
                        return '';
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
        if(confirm('Are you sure you want to delete this item?')== false)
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
                    swal("Pilot Currency deleted successfully");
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
        
        var aircraftSelected = $('#drpAircraft').val();
        if(!aircraftSelected || aircraftSelected.length === 0)
        {
            swal('Please select at least one aircraft');
            return;
        }
        
       // if($('#txBeforeAlert').val() === "-")
        //{
          //  swal('Please input Amount of time before alert');
           // return;
       // }
        
        var frmData = $('#frmAddTraining').serialize();
        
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