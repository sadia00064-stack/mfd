<?php 
    $type = $Currency->type;
//    if($Currency->type === 'NVG OPS 61.57(f)(2)' || $Currency->type === 'NVG OPS 61.57(f)(1)')
//    {
//       $type  = 'NVG OPS';
//    }

?>
<div class="element-wrapper">
    <div class="element-actions">
        <a class="btn btn-primary btn-sm white"  href="<?php echo base_url(); ?>/MyAccount/PilotCurrency"><i class="os-icon os-icon-arrow-left5"></i><span>Back to List</span></a>
    </div>
	
    <div class="element-header">Edit Currency</div>
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <div class="sHeader2">Edit Currency</div>
                
            <div class="sBody ">               
                <form method="post" action="" id="frmAddTraining" name="frmAddTraining" style='padding: 0px 10px; padding-top: 20px'>
                    <input type="hidden" id="txID"  name="txID" value="<?php echo $Currency->id ?>"/>
                    <input type="hidden" id="txCustom"  name="txCustom" value="<?php echo $Currency->custom ?>"/>
                    <div class="row">
					<? if($Currency->custom==0){ ?>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="" class="col-md-3"> Create Currency Item <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <?php echo $CurrencyType ?>
                                </div>    
                            </div>

                        </div>
					<? }else {  ?>
					
					  <div class="col-md-6">

                                <div class="form-group row">
                                    <label for="" class="col-md-3"> Name of Currency Item </label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" value="<?=$Currency->type;?>" id="txCurrencyName" name="txCurrencyName" />
                                    </div>
                                </div>
                            </div>
					
					<? } ?>
                        <div class="col-md-6">

                            <div class="form-group row">
                                <label for="" class="col-md-4"> Pilot Name <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8" id="dropPilot">
                                    <?php echo $Pilots ?>
                                </div>
                                <div class="col-md-8" id="textPilot" style="display:none">
                                    <strong><?php echo $_SESSION['AccountObject']['pfirstname'].' '.$_SESSION['AccountObject']['plastname'] ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div id="dvCustomType" style="display: none">
                        
                        <div class="row">
						<? if($Currency->custom==0){ ?>
                           <div class="col-md-6">

                                <div class="form-group row">
                                    <label for="" class="col-md-3"> Name of Currency Item: </label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" id="txCurrencyName" name="txCurrencyName" />
                                    </div>
                                </div>
                            </div>
						<? } ?>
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
                                    <label for="" class="col-md-3"> Within a period of </label>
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
                        <div class="col-md-6" style="display:none;">
                            <div class="form-group row">
                                <label for="" class="col-md-4"> Time before Alert: <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <input type="number" class="form-control" id="txBeforeAlert" name="txBeforeAlert" value="30" />
                                </div>
                            </div>

                        </div>
                    </div>
                    
                    <div class="row">
                       <div class="col-md-6">

                            <div class="form-group row">
                                <label for="" class="col-md-3"> Last Complied with </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control single-daterange4" id="dtDueDate" name="dtDueDate" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">

                            <div class="form-group row">
                                <label for="" class="col-md-4"> Comments </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="txComment" name="txComment" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveEditCurrency()">
                    </div>
                </form>
                
            </div>
        </div>
        
    </div>
</div>
<script type="text/javascript">
    
    var pq_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         $('#drpType').change(function() {
            var selected = $("#drpType :selected").val();
//            $('#dvCustomType').hide();
            if(selected === 'Custom')
            {
                $('#dvCustomType').show();
            }
			else {
				  $('#dvCustomType').hide();
			}
        });
        //Set values 
        //Check if option exists, if not add it. 
        var tp = '<?php echo $type ?>';
        if ($("#drpType option[value='"+tp+"']").length == 0) {
		 $('#dvCustomType').show();
		 $("#txCurrencyTimes").val('<?php echo $Currency->frequency ?>');
		  $("#drpCustomOf").val('<?php echo $Currency->frequencytype ?>');
		    $("#txPeriodOf").val('<?php echo $Currency->period ?>');
			   //$('#txCurrencyName').prop("disabled", true);
           // $('#drpType').append($('<option>', {value:tp, text:tp}));
//            $('#txCurrencyName').val(tp);
    //        tp = 'Custom';
        }
        $('#drpType').val(tp).trigger('change');
        $('#txBeforeAlert').val('<?php echo $Currency->alertdays ?>');
		
        $('#dtDueDate').data('daterangepicker').setStartDate(moment('<?php echo $Currency->completed ?>'));
        $('#txComment').val('<?php echo $Currency->comment ?>');
        
        if(actype==2)
        {
           $('#dropPilot').hide();
           $('#textPilot').show();
        }
        
        // Multi-select aircraft with Select2
        $('#drpAircraft').select2({
            placeholder: 'Select aircraft...',
            allowClear: true,
            width: '100%'
        });
     });
    
    
    function SaveEditCurrency()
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
        
     //   if($('#txBeforeAlert').val() === "-")
      //  {
        //    swal('Please input Amount of time before alert');
          //  return;
        ///}
        
        var frmData = $('#frmAddTraining').serialize();
        
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/SaveEditCurrency',
            data: frmData,
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Pilot Currency successfully saved updated successfully");
					setTimeout(function(){

					window.location = "<? echo site_url();?>/MyAccount/PilotCurrency";
					},1000); //delay is in milliseconds 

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