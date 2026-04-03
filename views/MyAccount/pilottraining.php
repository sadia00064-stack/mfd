<div class="element-wrapper">
    <div class="element-actions"></div>
    <!--<div class="element-header">Training / Quals</div>-->
    
    <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
		 
         <!---   <div class="sHeader2">Training / Quals</div>-->
                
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
                                    <?php //echo $Type ?>
									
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
                        <input type="button" value="Save" class="bluebtn  btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveQualification()">
                    </div>
                </form>
                
				</div>
				
				<legend><span>View Pilot Training / Quals</span></legend>
                 <div class="table-responsive" style="font-size:11px">
                    <!----<table id="tbPilotQuals" width="100%" class="table table-striped table-lightfont tbPilotQuals" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                               
                                <th>Pilot Name</th>
                                <th>Type</th>
                                <th>Last Complied With</th>
                                <th>DUE DATE</th>
                                <th>DAYS UNTIL DUE</th>
                               <!--- <th>DAYS BEFORE ALERT</th>--->
                                <!---<th>COMMENTS</th>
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
                                <th>Last Complied With</th>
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
		
		$actions='<a href="'.base_url().'MyAccount/EditPilotTraining/'.$value["column8"].'">Edit</a> <span class="btn btn-link"  onclick="DelLogbook('.$value["column8"].')">Delete</span>' ;
        echo "<tr>";
		echo "<td>".$value["column3"]."</td>";
		echo "<td>".date("m/d/Y", strtotime($value["column4"]))."</td>";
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
	var lastEditedType=''; 
   
	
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

     /* SET EXISTING VALUE */
    /*  let existing = "<?php echo addslashes($Qualification->type); ?>";

     if(existing !== ""){
        let foundId = null;

        data.forEach(function(item){
           if(item.text === existing){
             foundId = item.id;
           }
        });

        if(foundId !== null){
           $("#drpType").val(foundId).trigger("change");
        }
     } */
	 
	 // ================= SELECT LAST EDITED =================
/* if(lastEditedType !== ""){

   let foundId = null;

   data.forEach(function(item){
      if(item.text.toLowerCase() === lastEditedType.toLowerCase()){
         foundId = item.id;
      }
   });

   if(foundId !== null){
      $("#drpType").val(foundId).trigger("change");
   }

   lastEditedType = ""; // reset

   } */
   /* ================= SET SELECTED VALUE ================= */

let valueToSelect = "";

// Priority 1 → recently edited value
if(lastEditedType !== ""){
   valueToSelect = lastEditedType;
}
// Priority 2 → DB stored value
else{
   valueToSelect = "<?php echo addslashes(trim($Qualification->type)); ?>";
}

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
 lastEditedType = v;   // ✅ store edited value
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

	
	
	 function loadTable()
	 {
		
		   $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: 'https://www.myflightdata.com/MyAccount/EditCustomer/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                
                $('#mdCustomer').html(response);
                $('#mdCustomer').modal('show');
                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
	 }
	 
     $(document).ready(function () {
		 $(".tbPilotQuals1").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
		 });
        // loadPilotQualsTable();
		 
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
					location.reload();
                  //  pq_table.ajax.reload();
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
		
		/*  if($('#drpType').val() === 'Add Custom Type')
        {
            //txCustomItem
            frmData['drpType'] =  $('#txCustomItem').val();
        } */
          
frmData["drpType"]=getDrpTypeText();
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
					location.reload();
//                    clearField();
                   // pq_table.ajax.reload();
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
        
        function getDrpTypeText(){

 
   // 🔥 BEST SOURCE (Select2 rendered text)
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
}
.rowopt{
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