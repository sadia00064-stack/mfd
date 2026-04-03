<style>
.table th, .table td {
    padding: 0.5rem;
}


</style>

<?php $clients='selected' ?>
<div class="element-wrapper">
    <div class="element-header">Manage Notes</div>
    <div class="element-box">
 

                                         
		<form id="frmFolder" action="" method="post">
                    <div class="row">    <input type="hidden" id="cust_id" name="cust_id" value="<?=$_REQUEST["custid"];?>" />
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="col-md-4">Date <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txdate" name="txdate" max-lenght="10" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="col-md-4">Description </label>
                                <div class="col-md-8">
                                    <textarea class="form-control" id="txDescription" name="txDescription"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="AddFolder()">
                    </div>
                </form>
				
				
				           <div class="table-responsive" >
               <table id="tbNotes" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
						
                                
                                <th>date</th>
                                <th>notes</th>
                                <th>actions</th>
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
	
    <script>
 
        // Below code sets format to the 
        // datetimepicker having id as 
        // datetime
        $('#txdate').datetimepicker({
            format: 'L',
    ignoreReadonly: true
        });
    </script>
	
<script type="text/javascript">
    var c_table = "";
	
	    function AddFolder()
    {
        
        
        var frmData = $('#frmFolder').serializeArray({ checkboxesAsBools: true });
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?=site_url();?>Admin/saveNotes',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Notes added successfully');
                    c_table.ajax.reload();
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
    
	<?php if(isset($_REQUEST['m']) && $_REQUEST["m"]=='ok'){ ?>
	 swal('Customer Record(s) Deleted');
	<?php }  ?>
	var custid=<?=$_REQUEST["custid"]?>;
    $(document).ready(function () {
        $('#tbNotes').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>Admin/getNotes_req?custid=<?=$_REQUEST['custid']?>";
        c_table = $("#tbNotes").DataTable({
            "bRetrieve": true,
            //"bProcessing": true,
            "sAjaxSource": lurl,
            "order": [[ 0, 'desc' ]],
            "pageLength": 25,
            "aoColumns": [
			 { data: 'date' ,
			 "render":function(data)
                    {
                        return moment(data).format('MM/DD/YYYY');
                    }
			 
			},
			 
            { data: 'detail' },
            { data: 'id',
 "render":function(data)
                    {
                        return '<span class="btn btn-link" onclick="Delete('+data+')">Delete</span>'; 
                    }
			},
           
            ]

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
	
	 function Delete(id)
    {
		   $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Admin/deleteNote',
            data: {id:id},
            success: function (response) {
                if (response == "Success") {
                    $("#loaderwrapper").hide();
                    swal('Note deleted successfully');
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
