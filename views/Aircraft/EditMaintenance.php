<?php 

    $schdate = date('Y-m-d H:i:s');
    if(!empty($Reminder->schedule_date) && $Reminder->schedule_date != "0000-00-00")
    {
        $schdate = $Reminder->schedule_date;
    }

?>


<style> 
    .section{
        width:100%;
    }
</style>

<div class="modal-dialog modal-centered" role="document" style="max-width: 800px;">
    <div class="modal-content text-center">
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
            <h4 class="onboarding-title">
                Edit Maintenance Item
            </h4>
            
            
                <form id="frmEditMaintenance" action="" method="post">
                    <input type="hidden" id="edID" name="edID" value="<?php echo $Reminder->id  ?>" />
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Aircraft Registration  <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $Aircrafts ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Inspection Item<span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $Inspections ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Reference <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="edtReference" name="edtReference" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Frequency Type <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <select id="edtFreqType" name="edtFreqType" class="form-control">
                                        <option value="Month">Calendar Month</option>
                                        <option value="Days">Days</option>
                                        <!---<option value="Due Date">Next Due Date</option>--->
                                        <option value="Hours">Hours</option>
                                        <option value="Cycles">Cycles</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row" id="edvFreq">
                                <label class="col-md-4">Frequency <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $Frequency ?>
                                </div>
                            </div>
                            <div class="form-group row" id="edvDays" style="display: none">
                                <label class="col-md-4">Frequency (Days) </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="edtDays" name="edtDays" />
                                </div>
                            </div>
                            
                        
                            
                            <div class="form-group row" id="edvHours" style="display: none">
                                <label class="col-md-4"><!---Frequency (Hours)-->Next Due hours </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="edtHours" name="edtHours" />
                                </div>
                            </div>
                            <div class="form-group row" id="edvCycles" style="display: none">
                                <label class="col-md-4">Frequency (Cycles) </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="edtCycles" name="edtCycles" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
							    <div class="form-group row" id="edvDueDate" style="display: none">
                                <label class="col-md-4">Last Complied with </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control single-daterange" id="edtDueDate" name="edtDueDate" />
								 </div>
                            </div>
													  <div class="form-group row" id="edvDueHour" style="display:none; ">
                                <label class="col-md-4">Due Hours </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="etxDuehr" name="etxDuehr" />
                                </div>
                            </div>
							
                            <div class="form-group row" style="display:none;">
                                <label class="col-md-4">Amount of time before alert <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="edtBefore" name="edtBefore" value=0 />
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    
					
					<div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Scheduled Date<span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                        
						  <input type="text" class="form-control single-daterange-new" id="edtSchdate" name="edtSchdate" /></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                   </div>
                        </div>
                    </div>
					
                    <div style="padding-top: 20px"><br>
                        <input type="button" value="Save" data-dismiss="modal" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveEditMaintenance()">
                    </div>
                </form>
        </div>
		</div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
                    
					$('#edtDueDate').daterangepicker({ "singleDatePicker": true,
                        locale: {
                                format: 'MM/DD/YYYY',
                            }
                            
                    });
                                
                                        $('#edtSchdate').daterangepicker({ "singleDatePicker": true,
                        locale: {
                                format: 'MM/DD/YYYY',
                            }
                    });
                    
  
        $('#edtFreqType').change(function() {
                var selected = $("#edtFreqType :selected").val();
                $('#edvFreq').hide();
                $('#edvDays').hide();
                $('#edvDueDate').hide();
                $('#edvHours').hide();
				//$('#edvDueHour').hide();
                $('#edvCycles').hide();
                if(selected === 'Month')
                {
				$('#edvDueDate').show();
                    $('#edvFreq').show();
                }
                if(selected === 'Days')
                {
			 $('#edvDueDate').show();
                    $('#edvDays').show();
                }
                if(selected === 'Due Date')
                {
			 $('#edvDueDate').hide();
                    $('#edvDueDate').show();
                }
                if(selected === 'Hours')
                {
                    $('#edvHours').show();
				//	$('#edvDueHour').show();
                }
                if(selected === 'Cycles')
                {
                    $('#edvCycles').show();
                }
        });
        var tp = '<?php echo $Reminder->type ?>';
        if ($("#edtInspections option[value='"+tp+"']").length === 0) {
            $('#edtInspections').append($('<option>', {value:tp, text:tp}));
        }
        $('#edtInspections').val(tp).trigger('change');
        $('#edtReference').val('<?php echo $Reminder->reference ?>');
        $('#edtFreqType').val('<?php echo $Reminder->frequencytype ?>').trigger('change');
        
           
        //Set value for frequency 
        if('<?php echo $Reminder->frequencytype?>' === 'Month')
        {
            $('#edtFrequency').val('<?php echo $Reminder->frequency ?>').trigger('change');
        }

       if('<?php echo $Reminder->frequencytype?>' === 'Days')
        {
            $('#edtDays').val('<?php echo $Reminder->frequency ?>');
        }

       if('<?php echo $Reminder->frequencytype?>' === 'Hours')
       {
           $('#edtHours').val('<?php echo $Reminder->frequency ?>');
		   $('#etxDuehr').val('<?php echo $Reminder->nextinspectiondue ?>');
       }

       if('<?php echo $Reminder->frequencytype?>' === 'Cycles')
       {
           $('#edtCycles').val('<?php echo $Reminder->frequency ?>');
       }
       
        $('#edtDueDate').data('daterangepicker').setStartDate(moment('<?php echo $Reminder->duedate ?>'));
		$('#edtSchdate').data('daterangepicker').setStartDate(moment('<?php echo $schdate ?>'));
        console.log('<?php echo $schdate ?>');
	   
       $('#edtBefore').val('<?php echo $Reminder->alerttime ?>');
    
    });
    
  
  
    
    
    function SaveEditMaintenance()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        //validate input 
        if($('#edtAircraft :selected').val() === '-1')
        {
            swal('Please select an aircraft');
            return; 
        }
        if($('#edtInspections :selected').val() === '-1')
        {
            swal('Please select an inspection type');
            return; 
        }
        
        if($('#edtInspections').val() === '')
        {
            swal('Please select an inspection type');
            return; 
        }
        
        if($('#edtFreqType :selected').val() === 'Days' && $('#edtDays').val() ==='')
        {
            swal('Please input frequecy (Days)');
            return; 
        }
        
        if($('#edtFreqType :selected').val() === 'Cycles' && $('#edtCycles').val() ==='')
        {
            swal('Please input frequecy (Cycles)');
            return; 
        }
        if($('#edtFreqType :selected').val() === 'Hours' && $('#edtHours').val() ==='')
        {
            swal('Please input frequecy (Hours)');
            return; 
        }
        
        /*if($('#edtBefore').val() === '')
        {
            swal('Please input time before alert');
            return; 
        }*/
        
        var raw = $('#frmEditMaintenance').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Aircraft/SaveEditMaintenance',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Record saved successfully');
                    mt_table.ajax.reload();
                    clearField();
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