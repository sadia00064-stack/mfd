<style>
.table th, .table td {
    padding: 0.5rem;
}


</style>

<?php $clients='selected' ?>
<div class="element-wrapper">
    <div class="element-header">Manage SignUp</div>
    <div class="element-box">
    <div class="form-desc">
        Welcome <code>Admin</code> Login IP: <code> <?php echo $_SESSION['AdminObject']['lastloginip'] ?> </code> Login Times: <code><?php echo $_SESSION['AdminObject']['logintimes'] ?></code>
    </div>
	  <div class="row">
                    <div class="col-md-5">
                        <div class="form-group row" style="padding-left:10px">

                            <label class="col-md-4">Date (From/To)</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control multi-daterange-schedule" id="txDate" name="txDate" />
                            </div>
                        </div>
                    </div>
					  <div class="col-md-2">
                        <button class="btn btn-primary" onclick="showOperators()">Filter List</button>
                    </div>
					
					</div>
                          
	              
										 
           <div class="table-responsive" style="font-size:10px">
               <table id="tbClients" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
							
                                <th>Reg. Date</th>
                                 <th>USERNAME</th>
                                <th>COMPANY</th>
                                <th>NAME</th>
                                <th>Payment Status</th>
                               
                                
                                <th>EMAIL</th>
                               
                                <th>STATUS</th>
                                <th>ACTIONS</th>
                                <th>Payment</th>
                           
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
    </div>
</div>

<?= form_open('admin/admin_action', 'id="action-form"') ?>
<div style="display: none;">
    <input type="hidden" name="form_action" value="" id="form_action"/>
	  <input type="hidden" name="form_chk[]" value="" id="form_chk"/>
    <?= form_submit('submit', 'submit', 'id="action-form-submit"') ?>
</div>
<?= form_close() ?>

<style>
	.dropdown-item {
	   background: blue;
    text-align: center;
    width: 20%;
    color: white;
	}</style>
<script type="text/javascript">
    var c_table = "";
	
	<?php if(isset($_REQUEST['m']) && $_REQUEST["m"]=='ok'){ ?>
	 swal('Customer Record(s) Deleted');
	<?php }  ?>
    $(document).ready(function () {
	  $('#txDate').daterangepicker({
      "startDate": moment().subtract(6, 'months').format('YYYY/MM/DD'), "endDate": moment().endOf('month').format('YYYY/MM/DD'),
       locale: {
          format: 'YYYY/MM/DD',
      },
      showDropdowns: true
  });
		showOperators();

    });

	function showOperators(){
	        var startDate = $('#txDate').data('daterangepicker').startDate;
        startDate = moment(startDate).format('YYYY/MM/DD');
        
        var endDate = $('#txDate').data('daterangepicker').endDate;
        endDate = moment(endDate).format('YYYY/MM/DD');
		
        $('#tbClients').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>Admin/getOP_req?from="+startDate+"&to="+endDate;
        c_table = $("#tbClients").DataTable({
            "bRetrieve": true,
            //"bProcessing": true,
            "sAjaxSource": lurl,
            "order": [[ 0, 'desc' ]],
            "pageLength": 25,
            "aoColumns": [
			
			 
            { 
                    data: 'datecreated',
                    "render":function(data)
                    {
                        return moment(data).format('MM/DD/YYYY');
                    }
                },
            { data: 'username' },
            { data: 'companyname' },
            {
                "data": 'firstname',
                "render": function (data, type, full) {
                    var dt =  data + (full['lastname'] == null?'': ' ' + full['lastname']);
                    return dt; 
                }
            },
            
            {
                "data": 'transactionidn',
                "render": function (data, type, full) {
                  if(data=='' || data==null) 
					  return '<span style="color:red">Not Paid</span>';
				  else
					   return 'Paid';
                }
            },

            { data: 'email' },
            { 
                data: 'active',
                "render":function(data)
                {
                    if(data == 1 )
                    {
                        return 'Active';
                    }
                    return 'Inactive';
                }
            
            },
            {
                "data": 'active',
                "render": function (data, type, full) {
                    if(data == 1)
                    {
                        return '<a href="#" onclick="setStatus(1, '+full['custid']+' )">Disable</a>';
                    }
                    return '<a href="#" onclick="setStatus(0, '+full['custid']+')">Enable</a>';
                }
            },
            {
                "data": 'signupfeepaid',
                "render": function (data, type, full) {
                    var btn = '<a href="#" title="Override Payment" class = "text-danger" onclick="override(0,'+full['custid']+' )">Override</a>';
                    if(data == '1')
                    {
                        btn = '<a href="#" title="Override Payment" class = "text-success" onclick="override(1,'+full['custid']+' )">Override</a>';
                    }
                    return btn; 
                }
            }
            ]

        });
		
		
		}
    function inEmpty(d, obj, id)
    {
        var msg = d == 0?"Are you sure to enable to show empty leg for this client?":"Are you sure to disable to show empty leg for this client?";
        
        if(!confirm(msg))
        {
            obj.prop('checked', !obj.prop('checked'));
            return false;
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Admin/SetEmptyLeg',
            data: {flag: d, id:id},
            success: function (response) {
                if (response == "Success") {
                    $("#loaderwrapper").hide();
                    swal('Record updated successfully');
                    c_table.ajax.reload();
                }
                else {
                    $("#loaderwrapper").hide();
                    obj.prop('checked', !obj.prop('checked'));
                    swal(response);
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                obj.prop('checked', !obj.prop('checked'));
                swal('Unable to update record, please try again');
            }
        });

        
    }
    
    
    function setStatus(d, id)
    {
        var msg = d == 0?"Are you sure you want to activate this account?":"Are you sure you want to Close this account?";
        
        if(!confirm(msg))
        {
            return false;
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Admin/SetClientStatus',
            data: {flag:d, id:id},
            success: function (response) {
                if (response == "Success") {
                    $("#loaderwrapper").hide();
                    swal('Record updated successfully');
                    c_table.ajax.reload();
                }
                else {
                    $("#loaderwrapper").hide();
                    swal(response);
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to update record, please try again');
            }
        });

        
    }
    
    function useFlight(d, obj, id)
    {
        var msg = d == 0?"Are you sure to enable flight aware service for this client?":"Are you sure to disable flight aware service for this client?";
        
        if(!confirm(msg))
        {
            obj.prop('checked', !obj.prop('checked'));
            return false;
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Admin/SetFlightAware',
            data: {flag:d, id:id},
            success: function (response) {
                if (response == "Success") {
                    $("#loaderwrapper").hide();
                    swal('Record updated successfully');
                    c_table.ajax.reload();
                }
                else {
                    $("#loaderwrapper").hide();
                    obj.prop('checked', !obj.prop('checked'));
                    swal(response);
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                obj.prop('checked', !obj.prop('checked'));
                swal('Unable to update record, please try again');
            }
        });

        
    }

    function override(flag, id)
    {
        var msg = '';
        if(flag == 1)
        {
            msg = 'This client already paid, are you sure you want to override his subscription expiry?';
        }
        else 
        {
            msg = 'This client have not made the necessary payment, this action will allow him to be able to log into his account?';
        }

        if(!confirm(msg))
        {
            return; 
        }

        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Admin/SetPaymentFlag',
            data: {flag:flag, id:id},
            success: function (response) {
                if (response == "Success") {
                    $("#loaderwrapper").hide();
                    swal('Record updated successfully');
                    c_table.ajax.reload();
                }
                else {
                swal('Unable to update record, please try again');
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to update record, please try again');
            }
        });

    }
</script>
<script language="javascript">
    jQuery(document).ready(function ($) {

        $('#delete').click(function (e) {
            e.preventDefault();
            $('#form_action').val($(this).attr('data-action'));
			
			  var deleteids_arr = [];
      // Read all checked checkboxes
      $("input:checkbox[class=delete_check]:checked").each(function () {
         deleteids_arr.push($(this).val());
      });

	  console.log(deleteids_arr);
	 
	   $('#form_chk').val(deleteids_arr);
			
          $('#action-form-submit').trigger('click');
        
		//return false;
		});



    });
</script>
