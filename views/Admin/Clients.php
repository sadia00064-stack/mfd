<style>
.table th, .table td {
    padding: 0.5rem;
}


</style>

<?php $clients='selected' ?>
<div class="element-wrapper">
    <div class="element-header">Manage Clients</div>
    <div class="element-box">
    <div class="form-desc">
        Welcome <code>Admin</code> Login IP: <code> <?php echo $_SESSION['AdminObject']['lastloginip'] ?> </code> Login Times: <code><?php echo $_SESSION['AdminObject']['logintimes'] ?></code>
    </div>
	 <br>         
				<Div style="padding:0px 0;">	<select id="statusFilter">
    <option value="Active" selected>Active</option>
    <option value="Inactive">Inactive</option>
    <option value="">All</option>
</select>			</div><br>   		  
	 <a href="#" id="delete" data-action="delete" class="dropdown-item">
                                <i class="fa fa-trash-o"></i> DELETE
                            </a>
                            
           <div class="table-responsive" style="font-size:10px">
               <table id="tbClients" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
							<th>    <input type="checkbox" id="checkAll" /></th>
                                <th>CUSTID</th>
                                <th>USERNAME</th>
                                <th>COMPANY</th>
                                <th>NAME</th>
                                <th>Last Login</th>
                                <th>PHONE</th>
                              
                                <th>EMAIL</th>
                                <th>TYPE</th>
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
		// Add custom sorting logic for MM/DD/YYYY format
$.fn.dataTable.ext.type.order['date-us-pre'] = function (data) {
    if (!data) return 0; // Handle null or empty values
    const parsedDate = moment(data, 'MM/DD/YYYY');
    return parsedDate.isValid() ? parsedDate.valueOf() : 0;
};


        $('#tbClients').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>Admin/getClients_req";
        c_table = $("#tbClients").DataTable({
            "bRetrieve": true,
            //"bProcessing": true,
            "sAjaxSource": lurl,
			"initComplete": function () {
            this.api().columns().every(function () {
                var column = this;

                if (column.index() === 9) { // Assuming 'Active/Inactive' is in the second column (index 1)
                      column.search('^Active$', true, false).draw(); // Default filter to show only "Active"
                }
            });
        }
		,
            "order": [[ 5, 'desc' ]],
            "pageLength": 25,
            "aoColumns": [
			 { data: 'custid' ,
			 "mRender": function ( custid )  {
				return ' <input class="delete_check" type="checkbox" name="val[]" value="'+custid+'">';
			 }	 
			},
			 
            { data: 'custid' },
            { data: 'username' ,
			
                "render": function (data, type, full) {
					var custid=full['custid'];
                   // var dt =  data + (full['lastname'] == null?'': ' ' + full['lastname']);
                    return '<a target="_blank" href="<?=site_url();?>/MyAccount/Login?admin=1&custid='+custid+'">'+data+'</a>'; 
                }
			},
            { data: 'companyname' },
            {
                "data": 'firstname',
                "render": function (data, type, full) {
                    var dt =  data + (full['lastname'] == null?'': ' ' + full['lastname']);
                    return dt; 
                }
            },
            {
                "data": 'lastupdated',
				  "targets": [5], // Replace with the index of your date column
            "type": 'date-us', // Use the custom sorting type
				 "render":function(data)
                    {
						if(data==null)
							return '';
                        return moment(data).format('MM/DD/YYYY');
                    }
                /* "render": function (data, type, full) {
                    var dt = (data==null?'':data) + 
                            ', ' +(full['address2']==null?'':full['address2']) 
                            + (full['city']==null?'':(' <br /> '+ full['city']))+
                             (full['state'] == null?'':(', ' + full['state'])) +
                            (full['zip'] == null?'': ' ' + full['zip']);
                    return dt; 
                } */
            },
            {
                "data": 'phone',
                "render": function (data, type, full) {
                    var dt = (data==null?'':data) 
                            + (full['cell'] == null?'':' <br />'+ full['cell']) ;
                    return dt; 
                }
            },
            /* {
                "data": 'showinemptyleg',
                "render": function (data, type, full) {
                    var dt = '';
                    if(data==1)
                    {
                        return '<input type="checkbox" onclick="inEmpty(1, $(this), '+full['custid']+')" checked />';
                    }
                    return '<input type="checkbox" onclick="inEmpty(0, $(this), '+full['custid']+')" />';
                }
            }, */
            { data: 'email' },
            { 
                data: 'accounttype' ,
                "render": function (data, type, full) {
					console.log(data);
                    var dt = '';
                    if(full['operator']==0 && full['accounttype']==3)
                    {
                        dt = 'Operating Pilot';
                    }
                    else if(full['accounttype']==1)
                    {
                        dt = 'Operator';
                    }
                    else if (full['accounttype']==2)
                    {
                        dt = 'Pilot';
                    }
                    else 
                    {
                        dt = 'ERROR';
                    }
                    return dt; 
                }
            },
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
                        return '<a href="#" onclick="setStatus(1, '+full['custid']+' )">Disable</a> | <a href="<?=site_url();?>/admin/notes?custid='+full['custid']+'">Notes</a>';
                    }
                    return '<a href="#" onclick="setStatus(0, '+full['custid']+')">Enable</a> | <a href="<?=site_url();?>/admin/notes?custid='+full['custid']+'">Notes</a>';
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
            }/* ,
            {
                "data": 'useflightaware',
                "render": function (data, type, full) {
                    if(data == 1)
                    {
                        return '<input type="checkbox" onclick="useFlight(1, $(this), '+full['custid']+')" checked />';
                    }
                    return '<input type="checkbox" onclick="useFlight(0, $(this), '+full['custid']+')"  />';
                }
            } */
            ]

        });
		
 $('#statusFilter').on('change', function () {
        var value = this.value ? '^' + this.value + '$' : ''; // Exact match filter
        c_table.columns(9).search(value, true, false).draw();
    });
 
      // Select all checkbox logic
      $('#checkAll').on('click', function () {
        const isChecked = $(this).is(':checked');

        // Check/uncheck all visible checkboxes
        $('.delete_check').prop('checked', isChecked) ;
      });
 
     

    });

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
