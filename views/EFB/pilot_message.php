<div class="element-wrapper">

     <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
	
    <div class="element-actions"></div>
    <!--<div class="element-header">Training / Quals</div>-->
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <div class="sHeader2">Message Center</div>
                
            <div class="sBody">
			
				
			<!--	<legend><span> Messages</span></legend>-->
                 <div class="table-responsive" style="font-size:11px">
      
				
	<table id="tbMessages" width="100%" class="table table-striped table-lightfont tbMessages" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                      <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                               
                                <th>Date </th>
                               
                                <th>Subject</th>
                                <th></th>
                                
                            </tr>
                        </thead>
						<tbody>
					
 </tbody></table>
                </div>
            </div>
        </div>
        
    </div>
</div>
<script type="text/javascript">
    
    var ac_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
	
	$(document).ready(function () {
		loadMessages();
    $("#drpPilot").select2({
		width:'300px',
        dropdownCssClass:'increasezindex'
    });
});
 function loadMessages()
    {
        $('#tbMessages').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>EFB/listMessages/";
        ac_table = $("#tbMessages").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
               {
                    data: '_date',
                    "render":function(data)
                    {
                        return moment(data).format("MM/DD/YYYY");
                    }
                },
               
                { data: 'subject',
				
				"render":function(data, type, full)
                    {
						var ifread='';
						if(full['ifread']==0)
						ifread= ' <span class="ifnew">new</span>';
						return data+ifread;
						//return data+'<span class="btn btn-link"  onclick="Delete('+full['id']+')"></span>';
					}
				
				},
                { data: 'id',
				
				"render":function(data, type, full)
                    {
						
						 return '<span class="btn btn-link"  onclick="Edit('+data+')">View Details</span>';
						//return data+'<span class="btn btn-link"  onclick="Delete('+full['id']+')"></span>';
					}
				
				}
				
                
            ]

        });
    }
  function SaveMessage()
    {
       var txNotes = $('#txNotes').val();
   
	  var drpPilots = $('#drpPilot').select2('data'); 

		var pids = $("#drpPilot").select2('val'); //$('#afLegType').val();
	    var pilotTitle='';
	 
		drpPilots.forEach(function (item) { 
		pilotTitle  +=item.text+","; 
		})
	 
	//  var legType1 = legType.text.join(',');
		//  console.log(legType1); 
      
       $("#loaderwrapper").show();
       $.ajax({
           type: 'POST',
           url: '<?php echo base_url(); ?>EFB/saveMessage',
           data: {message:txNotes,pid:pids,pilottitle:pilotTitle},
           success: function (response) {
               $("#loaderwrapper").hide();
               
             loadMessages();
           },
           error: function (response) {

               $("#loaderwrapper").hide();
               swal(response);
           }
       });
    }
	    function Delete(id)
    {
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        
        if(confirm('Are you sure you want to proceed? ')== false)
        {
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>EFB/DeleteMessage/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Message deleted successfully");
                    ac_table.ajax.reload();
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
    function Edit(id)
    {
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>EFB/GetMessage/'+id,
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
	
</script>
<style>
.ifnew{
	background-color: red;
    color: white;
    /* border: 2px solid; */
    padding: 2px;
    border-radius: 5px;
}
</style>