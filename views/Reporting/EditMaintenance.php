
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
                                <label class="col-md-4">Aircraft Registration Number <span class="text-danger" style="display:none;">*</span></label>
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
                                        <option value="Due Date">Next Due Date</option>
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
                            
                            <div class="form-group row" id="edvDueDate" style="display: none">
                                <label class="col-md-4">Due Date </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control single-daterange" id="edtDueDate" name="edtDueDate" />
                                </div>
                            </div>
                            
                            <div class="form-group row" id="edvHours" style="display: none">
                                <label class="col-md-4">Frequency (Hours) </label>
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
                            <div class="form-group row">
                                <label class="col-md-4">Amount of time before alert <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="edtBefore" name="edtBefore" />
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" data-dismiss="modal" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveEditMaintenance()">
                    </div>
                </form>
        </div>
    </div>
</div>

<script type="text/javascript">
           
    $('#edtFreqType').change(function() {
            var selected = $("#edtFreqType :selected").val();
            $('#edvFreq').hide();
            $('#edvDays').hide();
            $('#edvDueDate').hide();
            $('#edvHours').hide();
            $('#edvCycles').hide();
            if(selected === 'Month')
            {
                $('#edvFreq').show();
            }
            if(selected === 'Days')
            {
                $('#edvDays').show();
            }
            if(selected === 'Due Date')
            {
                $('#edvDueDate').show();
            }
            if(selected === 'Hours')
            {
                $('#edvHours').show();
            }
            if(selected === 'Cycles')
            {
                $('#edvCycles').show();
            }
    });
     $('#edtInspections').val('<?php echo $Reminder->type ?>').trigger('change');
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
    }
     
    if('<?php echo $Reminder->frequencytype?>' === 'Cycles')
    {
        $('#edtCycles').val('<?php echo $Reminder->frequency ?>');
    }
    $('#edtDueDate').val('<?php echo $Reminder->duedate ?>');
    $('#edtBefore').val('<?php echo $Reminder->alerttime ?>');
    
    
    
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
        
        if($('#edtBefore').val() === '')
        {
            swal('Please input time before alert');
            return; 
        }
        
        var raw = $('#frmEditMaintenance').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Reporting/SaveEditMaintenance',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Record saved successfully');
                    mt_table.ajax.reload();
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