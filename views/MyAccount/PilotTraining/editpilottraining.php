<?php 

    $ftype = $Qualification->frequencytype;
    if($Qualification->frequencytype=='Date')
    {
        $ftype = 'Calendar Month';
    }
    if($Qualification->frequencytype=='Due Date')
    {
        $ftype = 'Next Due Date';
    }
?>
<div class="element-wrapper">
    
    <div class="element-actions">
        <a class="btn btn-primary btn-sm white"  href="<?php echo base_url(); ?>/MyAccount/pilottraining"><i class="os-icon os-icon-arrow-left5"></i><span>Back to List</span></a>
    </div>
    <div class="element-header">Edit Pilot Crew Qualifications</div>
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <div class="sHeader2">Edit Pilot & Flight Crew Qualifications</div>
                
            <div class="sBody">
                
                
                <form method="post" action="" id="frmAddTraining" name="frmAddTraining" style='padding: 0px 10px; padding-bottom: 20px'>
                    <input type="hidden" id="txID"  name="txID" value="<?php echo $Qualification->id ?>"/>
                    <legend> <span>Enter Pilot Crew Qualifications</span></legend>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="" class="col-md-3"> Type <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <?php //echo $Type ?>
								<select id="drpType" name="drpType" style="width:350px;">
   <option value="">Select training type</option>
</select>
<div id="typeActions" style="display:none;margin-top:6px;">
   <button type="button" class="edit-btn" id="editBtn">Edit</button>
   <button type="button" class="delete-btn" id="deleteBtn">Delete</button>
</div>

<div id="editArea" style="display:none;margin-top:6px;">
   <input type="text" id="editInput">
   <button type="button" class="btn btn-outline-info" id="saveEdit">Save</button>
</div>    </div>    
                            </div>

                        </div>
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
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="" class="col-md-3"> Frequency Type <span class="text-danger" style="display:none;">*</span> </label>
                                <div class="col-md-8">
                                    <?php echo $FreqType ?>
                                </div>
                            </div>
 <div class="form-group row">
                                <label for="" class="col-md-3"> Comments </label>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" id="txComment" name="txComment" />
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
                            <div class="form-group row" style="display: " id="dvDueDate">
                                <label for="" class="col-md-4"><!--- Next Due Date:--->Last Complied with <span class="text-danger" style="display:none;">*</span> </label>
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

                           
                        </div>
                    </div>
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveQualification()">
                    </div>
                </form>
            </div>
        </div>
        
    </div>
</div>
<script type="text/javascript">
    
    var pq_table = '';
	var lastEditedType=''; 
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
	
$(document).ready(function(){

const DEFAULT_TYPES = [
 "Basic Indoc",
 "Ground Training",
 "Flight Training",
 "HAZMAT",
 "Special Segment Training",
 "Flight Maneuvers",
 "Instructor (Ground)",
 "Instructor (Flight)",
 "Check Airman"
];

loadTypes();

/* ================= LOAD ================= */
function loadTypes(){

 $.ajax({
   url: "<?=site_url('training_types/load')?>",
   type: "GET",
   dataType: "json",
   success: function(custom){

     let data = [];

     // Defaults
     DEFAULT_TYPES.forEach(t=>{
       data.push({id:t,text:t});
     });

     // Custom from DB
     custom.forEach(c=>{
       data.push({
         id:'c'+c.id,
         text:c.title
       });
     });

     $("#drpType").empty();

     $("#drpType").select2({
       data:data,
       tags:true,
       placeholder:"Select training type",
       width:"100%"
     });

  
   /* ================= SET SELECTED VALUE ================= */

let valueToSelect = "";

// Priority 1 ? recently edited value
if(lastEditedType !== ""){
   valueToSelect = lastEditedType;
}
// Priority 2 ? DB stored value
else{
   valueToSelect = "<?php echo addslashes(trim($Qualification->type)); ?>";
}
/* 
if(valueToSelect !== ""){

   let foundId = null;

   data.forEach(function(item){
      if(item.text.toLowerCase() === valueToSelect.toLowerCase()){
         foundId = item.id;
      }
   });

   if(foundId !== null){
      $("#drpType").val(foundId).trigger("change");
   }

}
 */
 
if(valueToSelect !== ""){

   let foundId = null;

   // Search in loaded data
   data.forEach(function(item){
      if(item.text.toLowerCase() === valueToSelect.toLowerCase()){
         foundId = item.id;
      }
   });

   // If found ? select it
   if(foundId !== null){
      $("#drpType").val(foundId).trigger("change");
   }
 /*   else{
      // ? NOT FOUND ? INSERT INTO DB AS CUSTOM
      $.ajax({
         url:"<?=site_url('training_types/add')?>",
         type:"POST",
         dataType:"json",
         data:{title:valueToSelect},
         success:function(o){

            let opt = new Option(o.text,o.id,true,true);
            $("#drpType").append(opt).trigger("change");

         }
      });
   } */
}

lastEditedType = "";   // reset after selection

   }
 });

}

/* ================= ADD CUSTOM ================= */
$("#drpType").on("select2:select",function(e){

 let val = e.params.data.id;

 if(DEFAULT_TYPES.includes(val)) return;
 if(val.startsWith("c")) return;

 $.ajax({
   url:"<?=site_url('training_types/add')?>",
   type:"POST",
   dataType:"json",
   data:{title:e.params.data.text},
   success:function(o){

     let opt = new Option(o.text,o.id,true,true);
     $("#drpType").append(opt).trigger("change");

   }
 });

});

/* ================= SHOW / HIDE BUTTONS ================= */
$("#drpType").on("change",function(){

 let val = $(this).val();

 if(val && val.startsWith("c")){
   $("#typeActions").show();
 }else{
   $("#typeActions").hide();
 }

});

/* ================= EDIT ================= */
$("#editBtn").on("click",function(){

 let text = $("#drpType option:selected").text();
 $("#editInput").val(text);
 $("#editArea").show();

});

$("#saveEdit").on("click",function(){

 let id = $("#drpType").val();
 let v = $("#editInput").val().trim();
 if(!v) return;
 lastEditedType = v;   // ? store edited value
 $.ajax({
   url:"<?=site_url('training_types/update')?>",
   type:"POST",
   data:{id:id,title:v},
   success:function(){
     $("#editArea").hide();
     reloadTypes();
   }
 });

});

/* ================= DELETE ================= */
$("#deleteBtn").on("click",function(){

 let id = $("#drpType").val();
 
  $("#editArea").hide();
 if(!confirm("Delete this option?")) return;

 $.ajax({
   url:"<?=site_url('training_types/delete')?>",
   type:"POST",
   data:{id:id},
   success:function(){
     reloadTypes();
   }
 });

});

/* ================= RELOAD ================= */
function reloadTypes(){
 $("#drpType").select2("destroy");
 loadTypes();
 $("#typeActions").hide();
}

});

	
	
	//////
     $(document).ready(function () {
         $('#drFreqType').change(function() {
            var selected = $("#drFreqType :selected").val();
            $('#dvFrequency').hide();
            $('#dvDays').hide();
           // $('#dvDueDate').hide();
            if(selected === 'Calendar Month')
            {
                $('#dvFrequency').show();
            }else if(selected === 'Days')
            {
                $('#dvDays').show();
            }else
            {
                $('#dvDueDate').show();
            }
        });
        //Set values 
         $('#drpType').val('<?php echo $Qualification->type ?>');
		 key="<?php echo $Qualification->type ?>";
			if ( $("#drpType option[value='"+key+"']").length == 0 ){


			$('#drpType').append("<option value='"+key+"'>"+key+"</option>");
			$('#drpType').val(key);
			$('#drpType').trigger("chosen:updated");
			}
						 
         $('#drpPilot').val('<?php echo $Qualification->pilotid ?>');
         $('#drFreqType').val('<?php echo $ftype ?>').trigger('change');
         $('#drpFrequency').val('<?php echo $Qualification->frequency ?>');
         $('#txDays').val('<?php echo $Qualification->frequency ?>');
          $('#dtDueDate').data('daterangepicker').setStartDate(moment('<?php echo $Qualification->completed ?>'));
         $('#txBeforeAlert').val('<?php echo $Qualification->alertdays ?>');
         $('#txComment').val('<?php echo $Qualification->comment ?>');
         
        if(actype==2)
        {
           $('#dropPilot').hide();
           $('#textPilot').show();
        }
     });
    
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
        
        //if($('#txBeforeAlert').val() === "")
        //{
         //   swal('Please input Amount of time before alert');
          //  return;
        //}
        
        var frmData = {};
		
        
	$("#drpType").val($("#drpType option:selected").text());
        var p_info = $('#frmAddTraining').serializeArray({ checkboxesAsBools: true });
        $.each(p_info, function (key, input) {

             frmData[input.name] = input.value;

        });
        
	
    // ? FORCE TYPE AS TEXT (DEFAULT + CUSTOM)
    //frmData["drpType"] = $("#drpType option:selected").text();
   
frmData["drpType"]=getDrpTypeText();

    if($('#drFreqType :selected').val() === "-1")
    {
        swal('Please select a frequency type');
        return; 
    }
	
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/SaveEditTraining',
            data: frmData,
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Pilot Training/ Quals successfully saved");
					window.location.href = "<? echo base_url();?>MyAccount/pilottraining";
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
function getDrpTypeText(){

 
   // ?? BEST SOURCE (Select2 rendered text)
   let text = $("#select2-drpType-container").text().trim();
   if(text) return text;

   // fallback
   let opt = $("#drpType option:selected").text();
   if(opt) return opt;

   // last fallback
   return $("#drpType").val();
}

</script>
<style>
/* In your CSS file or style tag */
.select2-container--default {
    width: 100% !important;
    max-width: 500px;
}

@media (max-width: 576px) {
    .select2-container--default {
        max-width: 100%;
    }
}.rowopt{
 display:flex;
 justify-content:space-between;
 align-items:center;
}
.actions span{
 cursor:pointer;
 margin-left:6px;
}
.inlineEdit{
 width:150px;
 padding:3px;
 border:1px solid #ccc;
}
.action-btn{
  border:none;
  padding:7px 14px;
  border-radius:6px;
  font-size:14px;
  cursor:pointer;
  display:inline-flex;
  align-items:center;
  gap:6px;
  transition:0.2s;
}

/* EDIT */
.edit-btn{
  background:#e8f1ff;
  color:#1d4ed8;
  border:1px solid #e8f1ff;
}
.edit-btn:hover{
  background:#1d4ed8;
  color:white;
}

/* DELETE */
.delete-btn{
  background:#ffeaea;
  color:#b91c1c;
   border:1px solid #ffeaea;
}
.delete-btn:hover{
  background:#b91c1c;
  color:white;
}

<style>