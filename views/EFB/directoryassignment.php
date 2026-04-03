<script src="<?php echo base_url() ?>assets/js/main.js" type="text/javascript"></script>
<style> 
    .section{
        width:100%;
    }
	@media screen and (min-width: 780px) {
    .modal-dialog {
       max-width: 950px;
    }
   
}
.badge {
    font-size: 0.7rem;
    vertical-align: middle;
}
</style>

<div class="modal-dialog modal-centered" role="document" style="">
    <div class="modal-content text-center">
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
            <h4 class="onboarding-title">
              
            </h4>
			<p>Pilot/users automatically receive the files in the directory when signing in with the Apple app.To download files with the browser sign in with the Pilot account.</p>
            
             <div class="element-box-tp">        
        <div style="padding-top: 10px; padding-bottom: 20px">
				 <div class="text-center">
    <input type="button" value="Assign Pilot"
           class="btn btn-outline-info mr-2"
           onclick="$('#dvDirectory').slideToggle(700);">

    <input type="button" value="Invite via Email"
           class="btn btn-outline-secondary"
           onclick="$('#dvInvite').slideToggle(700);">
</div>
		</div>
         <div class="section" id="dvDirectory" style="display:none">
            <div class="sHeader2">New Record</div> 
            <div class="sBody" style="padding: 15px 20px;">
                <form id="frmDirectory" action="" method="post">
                    <div class="row">
                        <!---<div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Select Directory<span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
								
                                    <?php //echo $dirs; ?>
                                </div>
                            </div>
                        </div>---> <input type="hidden" id="drpDirectory" name="drpDirectory" value="<?=$dirID?>">
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="col-md-4">Select Pilot<span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $Pilots; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="AddAssignment()">
                    </div>
                </form>
            </div>
        </div>
         
          <div class="section" id="dvInvite" style="display:none">
    <div class="sHeader2">Invite User via Email</div>
    <div class="sBody" style="padding: 15px 20px;">
        <form id="frmInvite">
            <input type="hidden" name="directory_id" value="<?=$dirID?>">

            <div class="form-group row">
                <label class="col-md-4">Email Address</label>
                <div class="col-md-8">
                    <input type="email" name="invite_email" id="invite_email"
                           class="form-control" placeholder="user@example.com">
                </div>
            </div>

            <div class="text-center pt-3">
                <input type="button" value="Send Invite"
                       class="btn btn-outline-info"
                       onclick="SendInvite()">
            </div>
        </form>
    </div>
</div>
        
         <div class="section">
            <div class="sHeader2">Folder Assignment 

 </div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbDirectories" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                              <!---  <th></th>--->
                               
                                <th width="70%">User / Email</th>
                                <th>Access Type</th>
                                <th>Last Access</th>
                                <th width="50px"></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
        
    </div>
        </div>
    </div>
</div>


<div id="activityLogModal" class="onboarding-modal modal fade animated show" role="document" style="display:none;">
<div class="modal-dialog modal-centered" role="document" style="">
    <div class="modal-content text-center">
 <button aria-label="Close"
        class="close"
        type="button"
        onclick="$('#activityLogModal').modal('hide');">
    <span class="close-label">Close Window</span>
    <span class="os-icon os-icon-close"></span>
</button>

        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
    
    
            
             <div class="element-box-tp">        
 
       
        
         <div class="section">
          
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:0.8rem">
                    <table id="activityLogTable" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                              <!---  <th></th>--->
                               
                                <th>Date</th>
             
              <th>Access Type</th>
              <th>Activity</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
        
    </div>
        </div>
    </div>
</div>
</div>

<script type="text/javascript">
    
    var ac_table = '';
	var activityTable = null;
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         loadAssignment();
     });
    $('#activityLogModal').on('hidden.bs.modal', function () {

    // If Modal A is still visible, restore body state
    if ($('#dvDirectoryModal').hasClass('show')) {
        $('body').addClass('modal-open');
    }

    // Restore backdrop for Modal A
    if ($('.modal-backdrop').length === 0) {
        $('<div class="modal-backdrop fade show"></div>').appendTo(document.body);
    }
});

	  function SendInvite()
{
    if(actype != '1') {
        swal('Only View Operation is Allowed For FAA and Maintenance User.');
        return;
    }

    // Get values explicitly
    var email = $('#invite_email').val().trim();
    var directory_id = $('#frmInvite input[name="directory_id"]').val();

    if(email === '') {
        swal('Please enter an email address');
        return;
    }

    if(!directory_id) {
        swal('Directory ID missing');
        return;
    }

    $("#loaderwrapper").show();
    $.ajax({
        type: 'POST',
        url: '<?php echo base_url(); ?>EFB/InviteDirectoryAccess',
        data: {
            invite_email: email,
            directory_id: directory_id
        },
        success: function(response) {
            $("#loaderwrapper").hide();
			// loadAssignment();
			  if(response.Check === true)
    {
        
		   swal('Invitation sent successfully');
                $('#invite_email').val('');
                loadAssignment();
    }
             else {
                swal(response);
            }
        },
        error: function(response) {
            $("#loaderwrapper").hide();
            swal('Error sending invite');
        }
    });
}

     function loadAssignment()
    {
        $('#tbDirectories').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>EFB/GetDirectoryAss_req/<?=$dirID;?>";
        ac_table = $("#tbDirectories").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,autoWidth: false,
            "aoColumns": [
              
                { data: 'pilotname',
				    render: function (data, type, row)
                {
					 return data;
                    // Fallback safety (prevents breakage)
                    if (!row || !row._type) {
                        return data;
                    }

                    if (row._type === 'invite') {
                        return data + ' <span class="badge badge-secondary ml-1">Invited</span>';
                    }

                    // default: pilot
                    return data + ' <span class="badge badge-info ml-1">Pilot</span>';
                }
				
				},{data: 'pilotname',
				  render: function (data, type, row)
                {
					
                    // Fallback safety (prevents breakage)
                    if (!row || !row._type) {
                        return data;
                    }

                    if (row._type === 'invite') {
                        return 'Guest Link';
                    }

                    // default: pilot
                    return  'Pilot (EFB)'//data + ' <span class="badge badge-info ml-1">Pilot</span>';
                }
				
				},
                /* {
                    data: 'dateassigned',
                    "render":function(data)
                    {
                        return moment(data).format("MM/DD/YYYY");
                    }
                }, */
				{
                    data: 'datedownload',
                    "render":function(data)
                    {
						if(data=="0000-00-00" || data==null)
							return '';
                        return moment(data).format("MM/DD/YYYY");
                    }
                },
                {
                    data: 'id',
                                    
				"render": function (data, type, full)
				{
					var id = full["id"];
					 
					/* 	
					if(full["_type"] === 'invite')
					{
						var directoryid = full["directoryid"];

						return '<span class="btn btn-link" '+
							   'onclick="DeleteInvite('+id+','+directoryid+')">Delete</span>';
					}

					// pilot delete (existing)
					if(full["_type"] === 'pilot')
					{
						return '<span class="btn btn-link" onclick="Delete('+id+')">Delete</span>';
					}

					return ''; */
					
					return `
    <div class="kebab-wrap">
        <span class="kebab-btn">•••</span>

        <ul class="kebab-menu">

            <li>
              
    
                ${
                    full._type === 'pilot'
                    ? `<a href="javascript:void(0)"
                           class="activity-log"
       data-directoryid="<?=$dirID;?>"
       data-user="${full.pilotid}"
       data-type="${full._type}">
        Activity Log
                       </a>`
                    : `<a href="javascript:void(0)"
                            class="activity-log"
       data-directoryid="<?=$dirID;?>"
       data-user="${full.pilotname}"
       data-type="${full._type}">
        Activity Log
                       </a>`
                }
           
</li>
            
			
   <!-- Resend Invite (ONLY FOR INVITE TYPE) -->
                ${ full._type === 'invite' ? `
                <li>
                    <a href="javascript:void(0)"
                       class="resend-invite"
                       data-id="${full.id}">
                        Resend Invite
                    </a>
                </li>
                ` : '' }<li class="divider"></li>
            <li>
                ${
                    full._type === 'invite'
                    ? `<a href="javascript:void(0)"
                           onclick="DeleteInvite(${full.id}, ${full.directoryid})"
                           class="danger">
                           Remove Access
                       </a>`
                    : `<a href="javascript:void(0)"
                           onclick="Delete(${full.id})"
                           class="danger">
                           Remove Access
                       </a>`
                }
            </li>

        </ul>
    </div>
`;

				}
				,"width":"40px"
                }
            ]

        });
    }
    
   $(document)
.off('click', '.resend-invite')
.on('click', '.resend-invite', function (e) {

    e.preventDefault();
    e.stopImmediatePropagation();

    const inviteID = $(this).data('id');

    $.post('<?=site_url();?>EFB/ResendInvite', {
        invite_id: inviteID
    }, function (res) {

        if (res.Check) {
            swal('Invite resent successfully');
        } else {
            swal(res.Message);
        }

    }, 'json');
});


    function AddAssignment()
    {
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        
        //Verify input 
        if($('#drpDirectory :selected').val() == '')
        {
            swal('Please select  a directory');
            return; 
        }
        if($('#drpPilot :selected').val() == '-1')
        {
            swal('Please select  a pilot');
            return; 
        }

        var frmData = $('#frmDirectory').serializeArray({ checkboxesAsBools: true });
        frmData.push({ name: 'dname', value:$('#drpDirectory :selected').data('drname') });
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>EFB/SaveDirectoryAssignment',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Folder assigned successfully');
                    ac_table.ajax.reload();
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
            url: '<?php echo base_url(); ?>EFB/DeleteDirAssignment/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Folder assigned deleted successfully");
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
        
	  function DeleteInvite(inviteID, directoryID)
{
    if(actype != '1'){
        swal('Only Operator can delete');
        return;
    }

    if(!confirm("Remove this user's access?"))
        return;

    $("#loaderwrapper").show();

    $.ajax({
        url: '<?php echo base_url();?>EFB/DeleteInviteAssignment/'+inviteID+'/'+directoryID,
        type: 'GET',
        success:function(res){
            $("#loaderwrapper").hide();

            if(res === 'Success'){
                swal("Access removed");
                ac_table.ajax.reload();
            }else{
                swal(res);
            }
        },
        error:function(){
            $("#loaderwrapper").hide();
            swal("Server error");
        }
    });
}
    
// Open kebab menu (delegated)
$(document).on('click', '.kebab-btn', function (e) {
    e.preventDefault();
    e.stopImmediatePropagation();

    const $wrap = $(this).closest('.kebab-wrap');
    const $menu = $wrap.find('.kebab-menu');

    // Close others
    $('.kebab-menu').not($menu).hide();

    // Toggle current
    $menu.toggle();

    // Ensure above modal backdrop
    $menu.css({
        'z-index': 1060,
        'position': 'absolute'
    });
});

// Click inside menu → keep open
$(document).on('click', '.kebab-menu', function (e) {
    e.stopImmediatePropagation();
});

// Click outside (BUT only inside modal)
$(document).on('click', '.modal.show', function () {
    $('.kebab-menu').hide();
});



    function clearField()
    {
    }
	


$(document).on('click', '.activity-log', function () {

    const directoryId = $(this).data('directoryid');
    const user        = $(this).data('user');
    const type        = $(this).data('type');

    $('#activityLogModal').modal('show');

    if (activityTable !== null) {
        activityTable.destroy();
        $('#activityLogTable tbody').empty();
    }

    activityTable = $('#activityLogTable').DataTable({
        processing: true,
        searching: false,
        paging: false,
        ordering: false,
        ajax: {
            url: '<?php echo base_url();?>EFB/ajax_log_list',
            type: 'POST',
            data: {
                directory_id: directoryId,
                user: user,
                type: type
            }
        },
        columns: [
            { data: 'log_date' },
           
            { data: 'access_type' },
            { data: 'description' }
        ]
    });
});


</script>