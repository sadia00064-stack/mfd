<style> 
    .full-width{
        width:100%;
    }
    .form-desc{
        border-bottom: 0px;
        padding-bottom: 0.3rem;
        margin-bottom: 0px;
    }
    fieldset{
        margin-top: 0px;
    }
    
    .table tfoot th, .table thead th {
       font-size: 14px;
   
    border-top: none;
    border-top: none;
}
.table.table-lightfont td {
    font-weight: 400;
    font-size: 15px !important; 
}
</style>
<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdNotification" role="dialog">
    </div>
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdCustomer" role="dialog">
    </div>
    <h6 class="element-header" style="    font-weight: bold;">
        Customers
    </h6>
    <div class="element-box">
		
		
		 <legend style="display:none;">
            <span>All Customers</span>
        </legend>
        <div class='form-desc'>
            <p>
             
            </p>
        </div>
       
        <div class="table-responsive" >
            <table id="tbPilots" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;" >
                 <thead class="theader" style="background-color: #1977cc;color: white;">
                     <tr>
                       
                         <th>Company Name</th>
                         <th>Display Name</th>
                         <th>First Name</th>
                         
						 
                         <th>Work Phone</th>
						 <th>Address</th>
                         <th>City</th>
                         <th>Email</th>
                      
                     </tr>
                 </thead>
                 <tbody></tbody>
             </table>
    </div>
</div>

<script type="text/javascript">
    
    var p_table = "";
    
    var message = ''; 
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
    $(document).ready(function () {
        loadlistTable();
        
		//$('#mdCustomer').on('hidden.bs.modal', function () 
		//{
        // loadlistTable();
      //});
	  
	$(document.body).on('click', '.add-option-clk', function(){
	 $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?=site_url();?>MyAccount/AddCustomer',
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();

			//	 $('#txLeadPName').next(".select2-container--open").hide(); 
				// $("#txLeadPName").select2("destroy").select2();
                $('#mdCustomer').html(response);
                $('#mdCustomer').modal('show');
                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
		});

        if(actype==2)
        {
            $('#rdUserDefined').css('display','none');
        }
      
    });
    
   
	
    function loadlistTable()
    {
        var archive = $("input:radio[name='rdListType']:checked").val();
        $('#tbPilots').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>MyAccount/getCustomers_req?Archive="+archive;
        p_table = $("#tbPilots").DataTable({
            "bRetrieve": true,
			   dom: 'Bfrtip',
            //"bProcessing": true,
            "sAjaxSource": lurl,"bLengthChange": false,
//            "order": [[ 0, 'desc' ]],
            "pageLength": 25,
			  buttons: [
                {
                    extend: 'excelHtml5',
                    className: 'btn btn-outline-info btnExport',
                   // messageTop: 'Customers',
                    text: 'Export to Excel',
                    title: 'Customers',
                    exportOptions: {
                        columns: [ 0,1,2,3,4,5,6]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    className: 'btn btn-outline-info btnExport',
                   // messageTop: 'Customers',
                    text: 'Export to PDF',
                    title: 'Customers',
                    orientation: 'portrait',
                    pageSize: 'A4',
                    exportOptions: {
                        columns: [ 0,1,2,3,4,5,6]
						}
                }
        ],
		
            "aoColumns": [
                
                { data: 'company' },
				 { data: 'display_name' },
                { data: 'firstname' },
               
                { data: 'phone' },
                { data: 'address' },
                { data: 'city' },
                { data: 'email' },
           
            ]

        });
    }
    
    var pilotid = '';
	 
	
	 
     function edit(id)
	 {
		
		   $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?=base_url();?>MyAccount/EditCustomer/'+id,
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
	 
	 
    function del(id)  
    {
        if(confirm('Are you sure you want to delete this item?')== false)
        {
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?=base_url(); ?>MyAccount/delCustomer/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Record deleted successfully");
                    p_table.ajax.reload();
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
    function clearField()
    {
        $('#txFirstName').val('');
        $('#txLastName').val('');
        $('#txPilotEmail').val('');
        $('#txTTPrior').val('');
        $('#txTR2Months').val('');
        $('#txHF12Months').val('');
        $('#txHF6Months').val('');
        $('#txHF3Months').val('');
        $('#tbCustomLimit tbody tr:not(:first)').remove();
        
    }
</script>