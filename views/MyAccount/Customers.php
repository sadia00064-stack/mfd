<script src="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.js"></script><style> 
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
	 <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?>

		</div>
    <div class="element-box">
		
		<div style="padding-top: 20px">
			<input type="button" value="Add Customer" class="bluebtn btn-outline-info add-option-clk" style="display: block; margin: 0 auto;">
		</div>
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
                        <th>Display Name</th>
                         <th>Company Name</th>
                        
                        
						 
                         <th>Work Phone</th>
						 <th>Email</th>
                         <!--<th>Show Notification</th>-->
                         <th></th>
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
            //"bProcessing": true,
            "sAjaxSource": lurl,"bLengthChange": false,
//            "order": [[ 0, 'desc' ]],
            "pageLength": 25,
            "aoColumns": [
                 { data: 'display_name' },
                { data: 'company' },
				
              //  { data: 'firstname' },
               
                { data: 'phone' },
              //  { data: 'address' },
              //  { data: 'city' },
                { data: 'email',
"render": function (data, type, full) {
	return '<a href="mailto:'+data+'">'+data+'</a>';
}

				},
               { 
    data: 'custid', orderable: false,
    render: function (data, type, full) {

        if ('<?php echo $_SESSION['AccountType']?>' !== '4' &&
            '<?php echo $_SESSION['AccountType']?>' !== '5') {

            return `
              <div class="kebab-wrap">
                <span class="kebab-btn">•••</span>

                <ul class="kebab-menu">
                  <li><a href="#" onclick="view(${data})">View</a></li>
                  <li><a href="#" onclick="files(${data})">Documents</a></li>
                  <li class="divider"></li>
                  <li><a href="#" onclick="del(${data})" class="danger">Delete</a></li>
                </ul>
              </div>
            `;
        }

        return '';
    }
}

            ]

        });
    }
    
    var pilotid = '';
	 
	  function view(id)
	 {
		
		   $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?=base_url();?>MyAccount/viewCustomer/'+id,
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
	
	  function files(id)
	 {
		
		   $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
          //  url: '<?=base_url();?>MyAccount/editCustomerFiles/'+id,
            url: '<?=base_url();?>MyAccount/editCustomerFiles/'+id,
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
$(document).on('click', '.kebab-btn', function (e) {
    e.stopPropagation();

    const $menu = $(this).siblings('.kebab-menu');

    // close all other menus
    $('.kebab-menu').not($menu).hide();

    // toggle current menu
    $menu.toggle();
});

$(document).on('click', function () {
    $('.kebab-menu').hide();
});


</script>
<style>
.kebab-wrap{
  position: relative;
  display: inline-block;
}

.kebab-btn{
  cursor: pointer;
  font-size: 18px;
  letter-spacing: 2px;
  padding: 4px 6px;
}

.kebab-menu{
  position: absolute;
  right: 0;
  top: 26px;
  list-style: none;
  margin: 0;
  padding: 6px 0;
  background: #fff;
  border: 1px solid #ddd;
  border-radius: 6px;
  min-width: 140px;
  box-shadow: 0 4px 12px rgba(0,0,0,.12);
  display: none;
  z-index: 9999;
}

.kebab-menu li a{
  display: block;
  padding: 8px 14px;
  font-size: 13px;
  text-decoration: none;
  color: #333;
}

.kebab-menu li a:hover{
  background: #f5f5f5;
}

.kebab-menu .divider{
  height: 1px;
  margin: 4px 0;
  background: #e5e5e5;
}

.kebab-menu .danger{
  color: #dc3545;
}

</style>