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

	 <a  style="display:none;" href="#" id="delete" data-action="delete" class="dropdown-item">
                                <i class="fa fa-trash-o"></i> DELETE
                            </a>
							<div class="row">
                                      <div class="col-md-5">
                        <div class="form-group row" style="padding-left:10px">
                            <label class="col-md-4">Operator:</label>
                            <div class="col-md-8" id="dropPilot">

                                <select name="drpPilot" id="drpPilot" onchange="" class="form-control" value="">
								<option value=""> Select ...</option>
									<?php

								foreach($clientData as $val)
								{


								?>
									<option data-email="" value="<?=$val->custid ?>"><?=$val->username;?></option>
									<?  } ?>
									</select>                            </div>
                            <div class="col-md-8" id="textPilot" style="display:none">
                                <strong> </strong>
                            </div>
                        </div>
                    </div></div>


           <div class="table-responsive" style="font-size:10px">
               <table id="tbPilots" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
							<th></th>
                                <!--- <th>CUSTID</th>
                                <th>USERNAME</th>
                                <th>COMPANY</th>
                                <th>NAME</th>
                                <th>ADDRESS</th>
                                <th>PHONE</th>
                                <th>EMPTY LEG</th>
                                <th>EMAIL</th>
                                <th>TYPE</th>
                                <th>STATUS</th> ---->

                         <th>First Name</th>
                         <th>Last Name</th>

                         <th>Hire Date</th>
						 <th>Medical Due</th>
                         <th>Status</th>
                         <th>Email</th>
                                <th>ACTIONS</th>

                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
    </div>
</div>

<?= form_open('admin/admin_action2', 'id="action-form"') ?>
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

	loadPilotsTable();
	$('#drpPilot').change(
    function() {
        //var val1 = $('#drpPilot option:selected').val();

			loadPilotsTable();

        // Do something with val1 and val2 ...
    }
);

   });




    function loadPilotsTable()
    {
        var archive = $("input:radio[name='rdListType']:checked").val();
        $('#tbPilots').DataTable().clear().destroy();
		 var val1 = $('#drpPilot option:selected').val();

		 if(val1=="")
			 return;
		 var lurl = "<?php echo base_url(); ?>Admin/getPilots_req?operator="+val1;
        //var lurl = "<?php echo base_url(); ?>MyAccount/getPilots_req?Archive="+archive;
        p_table = $("#tbPilots").DataTable({
            "bRetrieve": true,
            //"bProcessing": true,
            "sAjaxSource": lurl,"bLengthChange": false,
//            "order": [[ 0, 'desc' ]],
            "pageLength": 25,
            "aoColumns": [

                { data: 'pilotid',
					"mRender": function ( data )  {
				return ' <input class="delete_check" type="checkbox" name="val[]" value="'+data+'">';
			 }	 },
                { data: 'firstname' },
                { data: 'lastname' },
                {
                        "data": 'datecreated',
                        "render":function(data)
                        {
                            return moment(data).format('MM/DD/YYYY');
                        }
                },

					{ data: 'due', "render":function(data)
                        {
						if(data==null)
							return '';
						else
                            return moment(data).format('MM/DD/YYYY');
                        } },
                {
                    data: 'isarchived',
                    "render": function (data, type, full) {
					 if(data === '1')
                            {
                                return '<span  class="btn btn-link">UnArchive</span>';
                            }
                            return '<span class="btn btn-link" >Archive</span>';
                       /*  if('<?php echo $_SESSION['AccountType']?>'!==4 && '<?php echo $_SESSION['AccountType']?>' !==5)
                        {
                            if(data === '1')
                            {
                                return '<span  class="btn btn-link" onclick="UnArchive('+full['pilotid']+')">UnArchive</span>';
                            }
                            return '<span class="btn btn-link" onclick="Archive('+full['pilotid']+')">Archive</span>';
                        } */
                        return '';
                    }
                },

                { data: 'email' },

                {
                    data: 'pilotid',
                    "render": function (data, type, full) {
                       /*  if('<?php echo $_SESSION['AccountType']?>'!==4 && '<?php echo $_SESSION['AccountType']?>' !==5)
                        {
                            return '<a href="<?php echo base_url() ?>/MyAccount/EditPilot/'+data+'">Edit</a>';
                        } */
                        return '<a href="<?php echo base_url() ?>/MyAccount/EditPilot/'+data+'">Edit</a>';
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
