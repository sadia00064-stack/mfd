<style> 

  
.full-width{
    width: 100% 
}

</style>

<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdAdjust" role="dialog">
    </div>
    <div  class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
     <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?>
	 
	 <div class="help-div">
			
			<a href="#" class="help" data-toggle="modal" data-target="#folder">?</a></div>
	 </div>
</div>
    
    <div class="element-box">        
        <div style="padding-top: 10px; padding-bottom: 20px">
			<input type="button" value="Add Folder" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="$('#dvFolder').slideToggle(700);">
		</div>
         <div class="section" id="dvFolder" style="display:none">
            <div class="sHeader2">New Folder</div> 
            <div class="sBody" style="padding: 15px 20px;">
                <form id="frmFolder" action="" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Folder Name <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txDirectoryName" name="txDirectoryName" max-lenght="10" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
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
            </div>
        </div>
         
        
        
         <div class="section">
            <div class="sHeader2">Company Folders </div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbDirectories" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                               
                                <th>Folder Name</th>
                               
                                <th>Description</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
             <div class="section">
            <div class="sHeader2">Customer Folders <div class="help-div">
			
			<a href="#" class="help1" data-toggle="modal" data-target="#folder_details">?</a></div></div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbCustomDirectories" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                               <th>Folder Name</th>
                               
                                <th>First</th>
                                <th>Last</th>
                                <th>Description</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="folder" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="padding-bottom:0px;">
      <div class="OutlineElement Ltr title-section">
        <p class="Paragraph">
            <span class="TextRun">
                <span class="NormalTextRun">
                    <strong>EFB Sharing & Access</strong>
                </span>
            </span>
        </p>
    </div> <button type="button" class="close" data-dismiss="modal">&times;</button>
     
      </div>
      <div class="modal-body" style="padding-top:0px;">
	    
        
 <!-- Title Section -->
        <!-- Title Section -->
   

    <!-- Introduction -->
    <div class="OutlineElement Ltr">
        <p class="Paragraph">
            <span class="TextRun text-size-11">
                <span class="NormalTextRun">
                    Operators can assign View Only permissions in the Users window.
                </span>
            </span>
        </p>
    </div>

    <!-- Bullet List Section -->
    <div class="OutlineElement Ltr">
        <ul class="BulletListStyle1">
            <li class="OutlineElement Ltr">
                <p class="Paragraph">
                    <span class="TextRun text-size-11">
                        <span class="NormalTextRun">
                            <strong>Pilots:</strong> Select the pilot from the dropdown menu. The pilot will be notified of access automatically.
                        </span>
                    </span>
                </p>
            </li>
            <li class="OutlineElement Ltr">
                <p class="Paragraph">
                    <span class="TextRun text-size-11">
                        <span class="NormalTextRun">
                            <strong>External Users:</strong> Enter the individual's email address. A secure view-only link will be sent automatically.
                        </span>
                    </span>
                </p>
            </li>
        </ul>
    </div>

    <!-- Activity Monitoring -->
    <div class="OutlineElement Ltr">
        <p class="Paragraph">
            <span class="TextRun text-size-11">
                <span class="NormalTextRun">
                    To view a user's activity, open the Users window and select Activity Log from the menu to the right of that user's name. Access can also be removed at any time within the Users window.
                </span>
            </span>
        </p>
    </div>

    <!-- iOS EFB App Section Title -->
    <div class="OutlineElement Ltr section-header">
        <p class="Paragraph" style="
    padding-top: 10px;">
            <span class="TextRun">
                <span class="NormalTextRun">
                    <strong>iOS EFB App</strong>
                </span>
            </span>
        </p>
    </div>

    <!-- App Synchronization Info -->
    <div class="OutlineElement Ltr">
        <p class="Paragraph">
            <span class="TextRun text-size-11">
                <span class="NormalTextRun">
                    Folders assigned to pilots will automatically synchronize in the myFLIGHTDATA EFB App on that pilot's device.
                </span>
            </span>
        </p>
    </div>

    <!-- Important Note -->
    <div class="OutlineElement Ltr important-note">
        <p class="Paragraph">
            <span class="TextRun">
                <span class="NormalTextRun">
                    <em>Important:</em> Pilots must sign in using their pilot account credentials, not the operator administration account.
                </span>
            </span>
        </p>
    </div>

    <!-- Download Link -->
    <div class="OutlineElement Ltr">
        <p class="Paragraph">
            <span class="TextRun text-size-11">
                <span class="NormalTextRun">
                    Download the iOS EFB App: 
                </span>
            </span>
            <a class="HyperlinkV2" href="https://apps.apple.com/in/app/efb/id1239198628" target="_blank" rel="noopener noreferrer">
                <span class="TextRun">
                    <span class="NormalTextRun">
                        https://apps.apple.com/in/app/efb/id1239198628
                    </span>
                </span>
            </a>
        </p>
    </div>

      </div>
     <!--- <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>--->
    </div>

  </div>
</div>
<!-- Modal -->
<div id="folder_details" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="padding-bottom:0px;">
      
    <div class="OutlineElement Ltr section-header">
        <p class="Paragraph">
            <span class="TextRun">
                <span class="NormalTextRun">
                    <strong>Customer Folders</strong>
                </span>
            </span>
        </p>
    </div>	   <button type="button" class="close" data-dismiss="modal">&times;</button>
     
      </div>
      <div class="modal-body" style="padding-top:0px;">
	     
        
		    <div class="OutlineElement Ltr">
        <p class="Paragraph">
            <span class="TextRun text-size-11">
                <span class="NormalTextRun">
                
Customer Folders keep all documents and images for each customer neatly organized in your EFB. When you upload an item—such as identification, passport images, or other travel documents—the system automatically creates a folder with that customer’s name and stores all future uploads for that customer in the same place. 
                </span>
            </span>
        </p>
    </div>
	
     
                            
                           
							   <div class="OutlineElement Ltr section-header">
        <p class="Paragraph">
            <span class="TextRun">
                <span class="NormalTextRun">
                    <strong>This setup helps you:</strong>
                </span>
            </span>
        </p>
    </div>	
							
							    <div class="OutlineElement Ltr">
        <ul class="BulletListStyle1">
            <li class="OutlineElement Ltr">
                <p class="Paragraph">
                    <span class="TextRun text-size-11">
                        <span class="NormalTextRun">
                            Quickly access customer records
                        </span>
                    </span>
                </p>
            </li>
            <li class="OutlineElement Ltr">
                <p class="Paragraph">
                    <span class="TextRun text-size-11">
                        <span class="NormalTextRun">
                           Avoid searching for scattered files
                        </span>
                    </span>
                </p>
            </li>
			   <li class="OutlineElement Ltr">
                <p class="Paragraph">
                    <span class="TextRun text-size-11">
                        <span class="NormalTextRun">
                         Maintain clean, compliant, and organized documentation
                        </span>
                    </span>
                </p>
            </li>
        </ul>
    </div>
	
	
      </div>
     <!--- <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>--->
    </div>

  </div>
</div>


<style>

	</style>
<script type="text/javascript">
    
    var ac_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         loadDirectories();
         loadCustomDirectories();
     });


     function loadDirectories()
    {
        $('#tbDirectories').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>EFB/GetDirectoryList_req";
        ac_table = $("#tbDirectories").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
			      
               
                { data: 'directoryname',
					"render":function(data,type,full)
                    {
                  
				  return '<i class="fas fa-folder" style="margin-right: 8px"></i>  <a href="<?=base_url();?>/EFB/files?id='+full["id"]+'">'+data+'</a>';
				  }
					
					
					}, 
					{ data: 'description',
					"render":function(data,type,full)
                    {
                  
				  return data;
				  }
					
					
					},
              
                {
                    data: 'id',  orderable: false,
                    "render":function(data,type,full) 
                    {
												  return `
							<div class="kebab-wrap">
								<span class="kebab-btn">•••</span>

								<ul class="kebab-menu">

									<li>
										<a href="javascript:void(0)"
										   onclick="Edit(${full.id})">
										   Edit
										</a>
									</li>

									<li>
										<a href="javascript:void(0)"
										   onclick="Users(${data})">
										   Users
										</a>
									</li>
<li class="divider"></li>
									<li>
										<a href="javascript:void(0)"
										   onclick="Delete(${data})"
										   class="danger">
										   Delete
										</a>
									</li>

								</ul>
							</div>
							`;

                    }
                }
            ]

        });
    }
       // Helper function to capitalize first letter
    function capitalizeFirstLetter(string) {
        if (!string) return '';
        return string.charAt(0).toUpperCase() + string.slice(1).toLowerCase();
    }
	
	    function loadCustomDirectories()
{
    $('#tbCustomDirectories').DataTable().clear().destroy();
    var lurl = "<?php echo base_url(); ?>EFB/GetDirectoryCustomList_req";
    ac_table = $("#tbCustomDirectories").DataTable({
        //"bRetrieve": true,
        searching: true, // Enable searching
        "bLengthChange": false,
        "bInfo": false,
        "pageLength": 25,
        paging: true,
        "sAjaxSource": lurl,
        "aoColumns": [
            { 
                data: 'directoryname',
                "render": function(data, type, full) {
                    // Split the directoryname into first and last name
                    var nameParts = data.split('_');
                    var firstName = nameParts[0] || '';
                    var lastName = nameParts[1] || '';
                    
                    // Store both names in the data object for searching
                    full.first_name = firstName;
                    full.last_name = lastName;
                    
                    // Return the display with folder icon and link
                    return '<i class="fas fa-folder" style="margin-right: 8px"></i> <a href="<?=base_url();?>/EFB/files?id='+full["id"]+'">'+data+'</a>';
                }
            },
            { 
                data: 'first_name',
                "render": function(data, type, full) {
                    // Extract first name from directoryname if not already set
                    if (!data && full.directoryname) {
                        var nameParts = full.directoryname.split('_');
                        return  capitalizeFirstLetter(nameParts[0]) || '';
                    }
                    return capitalizeFirstLetter(data) || '';
                }
            },
            { 
                data: 'last_name',
                "render": function(data, type, full) {
                    // Extract last name from directoryname if not already set
                    if (!data && full.directoryname) {
                        var nameParts = full.directoryname.split('_');
                              return capitalizeFirstLetter(nameParts[1])  || '';
                    }
                    return capitalizeFirstLetter(data) || '';
                }
            },
            { 
                data: 'description',
                "render": function(data, type, full) {
                    return data || '';
                }
            },
            {
                data: 'id',
                orderable: false,
                "render": function(data, type, full) {
                    return `
                    <div class="kebab-wrap">
                        <span class="kebab-btn">•••</span>
                        <ul class="kebab-menu">
                            <li>
                                <a href="javascript:void(0)"
                                   onclick="Edit(${full.id})">
                                   Edit
                                </a>
                            </li>
                            <li>
                                <a href="javascript:void(0)"
                                   onclick="Users(${data})">
                                   Users
                                </a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="javascript:void(0)"
                                   onclick="Delete(${data})"
                                   class="danger">
                                   Delete
                                </a>
                            </li>
                        </ul>
                    </div>`;
                }
            }
        ]
    });
}
    /*    $('#tbDirectories tbody').on('click', 'td.details-control', function () {
			        var tr = $(this).closest('tr');
			        var row = ac_table.row( tr );
			 
			        if ( row.child.isShown() ) {
			            row.child.hide();
			            tr.removeClass('shown');
			        } else {
			        	row.child( childFormat(row.data()) ).show();
			            tr.addClass('shown');
			        }
			    });
				 */
    function AddFolder()
    {
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        
        //Verify input 
        if($('#txDirectoryName').val() == '')
        {
            swal('Please input the Folder name');
            return; 
        }

        
        
        var frmData = $('#frmFolder').serializeArray({ checkboxesAsBools: true });
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>EFB/SaveAddDirectory',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Folder added successfully');
					loadDirectories()
                    //ac_table.ajax.reload();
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
    

    function Edit(id)
    {
		 $('.kebab-menu').hide();
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>EFB/GetDirectoryEdit/'+id,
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
	
    function Users(id)
    {
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>EFB/DirectoryAssigment/'+id,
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
    function Delete(id)
    {
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        
        if(confirm('Deleting this Folder will remove all the files within. Are you sure you want to proceed? ')== false)
        {
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>EFB/DeleteDirectory/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Folder deleted successfully");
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
    
    function clearField()
    {
        $('#txDirectoryName').val('');
        $('#txDescription').val('');
    }
	$('#mdEdit').on('hidden.bs.modal', function () {
    $('.kebab-menu').hide();
});
// Close menu when mouse leaves kebab area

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
    $(document).on('click', function () {
    $('.kebab-menu').hide();
});

</script>
<style>
  /* Outline Elements */
        .OutlineElement {
            margin: 0;
            padding: 0;
            clear: both;
            direction: ltr;
        }

        .OutlineElement + .OutlineElement {
            margin-top: 4px;
        }

        /* Paragraph Styles */
        .Paragraph {
            margin: 0 0 12px 0;
            padding: 0;
            overflow-wrap: break-word;
            vertical-align: baseline;
            color: windowtext;
            text-align: left;
        }

        /* Text Run Styles */
        .TextRun {
            font-family: Calibri, sans-serif;
            line-height: 1.5;
        }

        /* Font Size Classes */
        .TextRun.text-size-12 {
            font-size: 12pt;
        }

        .TextRun.text-size-11 {
            font-size: 11pt;
        }

        .TextRun.text-size-10 {
            font-size: 10pt;
        }

        /* Normal Text Run */
        .NormalTextRun {
            color: black !important;
        }

        /* Bold Text */
        .NormalTextRun strong,
        strong .NormalTextRun {
            font-weight: bold;
        }

        /* Italic Text */
        .NormalTextRun em,
        em .NormalTextRun {
            font-style: italic;
        }

        /* Bullet List Styles */
        .BulletListStyle1 {
            margin: 0 0 12px 0;
            padding: 0;
            list-style-type: disc;
            font-family: Calibri, sans-serif;
        }

        .BulletListStyle1 li {
            margin: 0 0 8px 24px;
            padding: 0;
            vertical-align: baseline;
        }

        .BulletListStyle1 li .Paragraph {
            margin-bottom: 4px;
        }

        /* Hyperlink Styles */
        .HyperlinkV2 {
            color: #467886;
            text-decoration: underline;
            cursor: pointer;
            font-family: Calibri, sans-serif;
            font-size: 11pt;
            word-break: break-all;
        }

        .HyperlinkV2:hover {
            color: #2a4d5c;
            text-decoration: none;
        }

        /* Title Section */
        .title-section .TextRun {
            font-size: 12pt;
            font-weight: bold;
        }

        /* Section Headers */
        .section-header .TextRun {
            font-size: 12pt;
            font-weight: bold;
        }

        /* Important Note */
        .important-note .TextRun {
            background-color: #f8f9fa;
            padding: 8px 12px;
            border-left: 4px solid #dc3545;
            display: block;
            margin: 16px 0;
        }

        /* Footer Note */
        .footer-note .Paragraph {
            color: #6c757d;
        }

        .footer-note .TextRun {
            font-size: 10pt;
        }

        /* Separator */
        .separator {
            margin-top: 30px;
        }

        .separator hr {
            border: none;
            border-top: 1px solid #e5e7eb;
            margin: 20px 0;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            body#tinymce {
                margin: 10px;
                padding: 10px;
            }
            
            .BulletListStyle1 li {
                margin-left: 16px;
            }
        }
    </style>