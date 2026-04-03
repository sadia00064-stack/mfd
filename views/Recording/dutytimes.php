<style> 

 
.full-width{
    width: 100% 
}
label {
   
    font-size: 14px;
}
</style>

<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
     <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>

    
    <div class="element-box">        
        
         <div class="section">
            <div class="sHeader2">Enter Duty Times </div> 
            <div class="sBody" style="padding: 15px 20px;">
                <form id="frmDutyTime" action="" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Pilot Name <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $Pilots ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Duty Start Time <span class="text-danger" style="display:none;">*</span></label>
                                
								  <div class="col-md-4">
                                    <input type="text" id="dtStartTime" name="dtStartTime" class="form-control single-daterange-new" />
									</div>
									<div class="col-md-4">
									<input type="text"  tabindex=4  class="form-control single-daterange-new0000  timepicker" id="timeStart" name="timeStart"  value="<? echo $tLeaving; ?>">
                                </div>
								
                            </div>
                        </div>
                        <div class="col-md-6">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Duty End Time <span class="text-danger" style="display:none;">*</span></label>
                              
								  <div class="col-md-4">
                                    <input type="text" id="dtEndTime" name="dtEndTime" class="form-control single-daterange-new" />
									</div>
									<div class="col-md-4">
									<input type="text"  tabindex=4  class="form-control single-daterange-new0000  timepicker" id="timeLeaving" name="timeLeaving"  value="<? echo $tLeaving; ?>">
                                </div>
								
								
                            </div>
                        </div>
                        <div class="col-md-6">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <div class="col-md-4"></div>
                                <div class="col-md-6">
                                    <input type="button" value="Add Duty Time" class="bluebtn btn-outline-info" onclick="AddDutyTime()">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                        </div>
                    </div>
                    
                </form>
            </div>
        </div>
                 
         <div class="section">
            <div class="sHeader2">Pilot Duty Times</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:9px">
                    <table id="tbDutyTime" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>PILOT ID</th>
                                <th>PILOT NAME</th>
                                <th>DUTY START TIME</th>
                                <th>DUTY END TIME</th>
                                <th>DUTY TIME</th>
                                <th>DELETE</th>
                                <th>EDIT</th>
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
    
    var dt_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         loadDutyTime();
		  $('#dtStartTime').on('hide.daterangepicker', function(ev, picker) {
            //do something, like clearing an input
          $('#dtEndTime').data('daterangepicker').setStartDate( picker.startDate );
		  $('#dtEndTime').data('daterangepicker').minDate = picker.startDate;
		   $('#dtEndTime').val(moment(picker.startDate).format('MM/DD/YYYY'));
        });

       
     });
    
    function loadDutyTime()
    {
        $('#tbDutyTime').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>Recording/GetDutyTimes_req";
        dt_table = $("#tbDutyTime").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": true,"bInfo": true,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
			order: [
        [2, 'desc'],  // Sort by first column ascending
        [3, 'desc']   // Then by second column ascending
    ],
            "aoColumns": [
                { data: 'ids'},
                { data: 'pilotname'},
                { 
                    data: 'start_time',
                    render:function(data, type, row)
                    {
				if (type === 'sort') {
				// Return timestamp for sorting
				return moment(data).valueOf();
				}
                        return moment(data).format('MM/DD/YYYY HH:mm')
                    }
                },
                { 
                    data: 'end_time',
                    render:function(data, type, row)
                    {
						if (type === 'sort') {
						// Return timestamp for sorting
						return moment(data).valueOf();
						}
                        return moment(data).format('MM/DD/YYYY HH:mm')
                    }
                },
                
                { 
                    data: 'duty_time',
                    "render":function(data)
                    {
                        var cv = data/60;
                        return leftpad(parseInt(cv), '0', 2) +':'+ leftpad(parseInt(data%60), '0', 2);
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
                        return '';
                    }
                },
               
                {
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="Edit('+data+')">Edit</span>';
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
            url: '<?php echo base_url(); ?>Recording/GetEdit/'+id,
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
        
        if(confirm('Are you sure you want to permanently delete this item?') === false)
        {
            return; 
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Recording/DeleteDutyTime/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Duty Time Added Successfully');
                    dt_table.ajax.reload();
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
    function AddDutyTime()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        //Verify input 
        if($('#drpPilot :selected').val() === '-1')
        {
            swal('Please select a pilot');
            return; 
        }
		if( $('#dtStartTime').val()=='' ||  $('#dtStartTime').val()=='')
		{
			
			swal('Duty Start Time / Duty End Time cannot empty');
            return; 
		}
        if(moment($('#dtStartTime').val()) > moment())
        {
            swal('You cant enter future date in Duty Start Time');
            return; 
        }
         if(moment($('#dtEndTime').val()) > moment()  || $('#dtEndTime').val()=='')
        {
            swal('You cant enter future date in Duty End Time');
            return; 
        }
        
        if(moment($('#dtStartTime').val()) >moment($('#dtEndTime').val()) )
        {
            swal('Start time cannot be later than end time');
            return; 
        }
        var raw = $('#frmDutyTime').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Recording/SaveAddDutyTime',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Duty Time saved successfully');
                    dt_table.ajax.reload();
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
</script>