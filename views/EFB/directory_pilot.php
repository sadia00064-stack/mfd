<style> 

  
.full-width{
    width: 100% 
}

</style>

<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdAdjust" role="dialog">
    </div>
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
       <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?> <div class="help-div">
			<a href="#" class="help" data-toggle="modal" data-target="#folder">?</a></div></div>
    
    <div class="element-box">        
     
  
        
        
         <div class="section">
            <div class="sHeader2">Folder List</div>
                
            <div class="sBody">
               <!-- Folder Header with Back Button -->
            <div class="folder-header" style="display:flex; align-items:center; justify-content:space-between; margin-bottom:15px; padding-bottom:10px; border-bottom:1px solid #ddd;">
                <div style="display:flex; align-items:center;">
                    <div class="folder-title" id="mainFolderTitle" style="font-size:20px; font-weight:600; color:#333;">
                        <i class="fas fa-folder-open" style="color:#0066cc; margin-right:10px;"></i><?=$operator_name?> EFB
                    </div>
                </div>
                <button class="upload-btn" id="backBtn" style="display:none; background:#777; color:white; border:none; padding:10px 10px; border-radius:6px; font-size:12px; cursor:pointer;" onclick="goBack()">
                    <i class="fas fa-arrow-left"></i> Back To Folders
                </button>
            </div>
            
            <!-- Access Info -->
           
            
            <!-- Folders Grid Section -->
            <div class="folders-section" id="foldersSection">
                <div class="folders-grid" id="foldersContainer" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:20px; margin-top:15px;">
                    <!-- Folders will be loaded here dynamically -->
                </div>
            </div>
            
            <!-- Files Grid Section (initially hidden) -->
            <div class="files-section" id="filesSection" style="display:none;">
               
                <div class="files-grid" id="filesContainer" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(200px, 1fr)); gap:20px; margin-top:15px;"></div>
            </div>
        </div>
    </div>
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
                    <strong>EFB Access </strong>
                </span>
            </span>
        </p>
    </div> <button type="button" class="close" data-dismiss="modal">&times;</button>
     
      </div>
      <div class="modal-body" style="padding-top:0px;">
	   
 <div class="OutlineElement Ltr">
        <p class="Paragraph">
            <span class="TextRun text-size-11">
                <span class="NormalTextRun">
                    Folder permissions are managed by the EFB Manager.
If you cannot see any folders or need access to a specific directory not listed, please contact your EFB Manager to update your user account permissions.  </span>
            </span>
        </p>
    </div>
    <!-- iOS EFB App Section Title -->
    <div class="OutlineElement Ltr section-header" style="
    padding-top: 10px;">
        <p class="Paragraph">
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
    
    </div>

  </div>
</div>


<style>
    /* Folder and File Grid Items */
    .folder-item, .file-item {
        background-color: white;
        border-radius: 8px;
        padding: 20px 15px;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        cursor: pointer;
        border: 1px solid #e0e0e0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 160px;
    }

    .folder-item:hover, .file-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 102, 204, 0.1);
        border-color: #0066cc;
    }

    .folder-icon-large {
        font-size: 42px;
        color: #0066cc;
        margin-bottom: 15px;
        position: relative;
    }

    .folder-icon-large i {
        font-size: 40px;
    }

    .file-icon {
        font-size: 32px;
        margin-bottom: 15px;
    }

    .file-icon.pdf { color: #e74c3c; }
    .file-icon.excel { color: #27ae60; }
    .file-icon.word { color: #3498db; }
    .file-icon.image { color: #9b59b6; }
    .file-icon.text { color: #95a5a6; }
    .file-icon.default { color: #666; }

    .folder-name, .file-name {
        font-weight: 500;
        margin-bottom: 5px;
        word-break: break-word;
        color: #333;
        font-size: 15px;
        line-height: 1.3;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        width: 100%;
        padding: 0 5px;
		min-height:20px;
    }

    .folder-count, .file-size {
        font-size: 12px;
        color: #666;
        margin-top: 5px;
    }

    .folder-count {
        background-color: #f0f7ff;
        padding: 2px 8px;
        border-radius: 10px;
        color: #0066cc;
    }

    .file-actions {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 12px;
        width: 100%;
    }

    .action-btn {
        background-color: #f0f7ff;
        border: 1px solid #cce0ff;
        border-radius: 4px;
        padding: 6px 12px;
        font-size: 12px;
        cursor: pointer;
        color: #0066cc;
        transition: all 0.2s;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        text-decoration: none;
    }

    .action-btn:hover {
        background-color: #0066cc;
        color: white;
        text-decoration: none;
    }

    .action-btn i {
        font-size: 11px;
    }

    /* Loading States */
    .loading-spinner {
        text-align: center;
        padding: 40px;
        color: #666;
        grid-column: 1/-1;
    }

    .loading-spinner i {
        font-size: 2em;
        margin-bottom: 15px;
        color: #0066cc;
    }

    .error-message {
        text-align: center;
        padding: 40px;
        color: #dc3545;
        grid-column: 1/-1;
    }

    .error-message i {
        font-size: 2em;
        margin-bottom: 15px;
    }

    .empty-message {
        grid-column: 1/-1;
        text-align: center;
        padding: 40px;
        background: white;
        border-radius: 8px;
    }

    .empty-message i {
        font-size: 48px;
        color: #ccc;
        margin-bottom: 15px;
    }

    .empty-message h4 {
        color: #666;
        margin-bottom: 10px;
    }

    .empty-message p {
        color: #999;
        max-width: 400px;
        margin: 0 auto;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .folders-grid, .files-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
        }
        
        .folder-item, .file-item {
            height: 180px;
            padding: 15px 10px;
        }
        
        .folder-icon-large i, .file-icon i {
            font-size: 32px;
        }
    }

    @media (max-width: 480px) {
        .folders-grid, .files-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* Font Awesome Icons */
    .fa-spinner {
        animation: fa-spin 1s infinite linear;
    }

    @keyframes fa-spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Modal Styles */
    .modal-content {
        border-radius: 8px;
        border: none;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .modal-header {
        background-color: #f8f9fa;
        border-radius: 8px 8px 0 0;
        padding: 15px 20px;
    }

    .modal-body {
        padding: 20px;
    }

    .close {
        font-size: 24px;
        font-weight: 300;
        opacity: 0.5;
    }

    .close:hover {
        opacity: 0.8;
    }

    /* Table styling (keep for DataTable but hide initially) */
    #tbDirectories {
        display: none;
    }
</style>

<script type="text/javascript">
    
    var ac_table = '';
	var company_name='<?=$operator_name;?> EFB' ;
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         loadDirectories();
     });


  function loadDirectories()
{
    // Hide the DataTable
    $('#tbDirectories').hide();
    
    // Show loading state in the grid
    $('#foldersContainer').html('<div class="loading-spinner"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Loading folders...</div>');
    
    var lurl = "<?php echo base_url(); ?>EFB/GetPilotDirectoryList_req";
    
    $.ajax({
        url: lurl,
        type: 'GET',
        dataType: 'json',
        success: function(json) {
            if (json.aaData && json.aaData.length > 0) {
                // Display folders in grid format
                var html = '';
                json.aaData.forEach(function(folder) {
                    html += `
                        <div class="folder-item" onclick="openFolder('${folder.id}', '${folder.directoryname.replace(/'/g, "\\'")}')">
                            <div class="folder-icon-large">
                                <i class="fas fa-folder"></i>
                            </div>
                            <div class="folder-name">${folder.directoryname}</div>
                           
                        </div>
                    `;
                });
                $('#foldersContainer').html(html);
            } else {
                // Show empty state message
                $('#foldersContainer').html(`
                    <div class="empty-message">
                        <i class="fas fa-folder-open"></i>
                        <h4>No EFB folders are currently assigned to your account.</h4>
                        <p>To gain access, the administrator must assign folders to your pilot profile through the myFLIGHTDATA Operator EFB Portal.</p>
                    </div>
                `);
            }
        },
        error: function() {
            // Show error message
            $('#foldersContainer').html(`
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
                    Error loading folders. Please try again.
                </div>
            `);
        }
    });
}
function openFolder(dirID, dirName) {
    // Hide folders section and show files section
    $('#foldersSection').hide();
    $('#filesSection').show();
    
    // Update the UI
    $('#mainFolderTitle').html('<i class="fas fa-folder-open" style="color:#0066cc; margin-right:10px;"></i>' + dirName);
    $('#backBtn').show();
    $('#currentFolderTitle').text(dirName + ' Files');
    
    // Show loading state
    $("#loaderwrapper").show();
    $('#filesContainer').html('<div class="loading-spinner"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Loading files...</div>');
    
    $.ajax({
        type: 'GET',
        url: '<?php echo base_url(); ?>EFB/GetFiles_pilot',
        data: {id: dirID},
        success: function (response) {
            $("#loaderwrapper").hide();
            
            try {
                var fls = JSON.parse(response);
                if (fls && fls.length > 0) {
                    displayPilotFiles(fls, dirID);
                } else {
                    $('#filesContainer').html(`
                        <div class="empty-message">
                            <i class="fas fa-file"></i>
                            <h4>No Files</h4>
                            <p>This folder contains no files.</p>
                        </div>
                    `);
                }
            } catch(ex) {
                console.log("Error parsing response:", ex);
                $('#filesContainer').html(`
                    <div class="error-message">
                        <i class="fas fa-exclamation-triangle fa-2x"></i><br>
                        Error loading files. Please try again.
                    </div>
                `);
            }
        },
        error: function (response) {
            $("#loaderwrapper").hide();
            $('#filesContainer').html(`
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle fa-2x"></i><br>
                    Error loading files. Please try again.
                </div>
            `);
        }
    });
}

function displayPilotFiles(files, dirID) {
    var html = '';
    
    $.each(files, function (key, fl) {
        var fname = fl.display_name;
        var url = '<?php echo base_url() ?>assets/EFB/' + fl.url;
        
        if(fname == null || fname == "") {
            return true; // continue
        }
        
        // Remove extension for display
        var displayName = fname.replace(/\.[^/.]+$/, "");
        if(displayName.length > 20) {
            displayName = displayName.substring(0, 18) + '...';
        }
        
        // Get file icon based on extension
        var fileIcon = getFileIcon(fname);
        var fileSize = fl.filesize ? formatFileSize(fl.filesize) : 'Unknown size';
        
        html += '<div class="file-item" onclick="fileview(\'' + url + '\', ' + fl.id + ', ' + dirID + '); return false;">' +
                    '<div class="file-icon ' + fileIcon.class + '">' +
                        '<i class="' + fileIcon.icon + '"></i>' +
                    '</div>' +
                    '<div class="file-name" title="' + fname + '">' + displayName + '</div>' +
                   
                    '<div class="file-actions">' +
                        '<a href="#" onclick="fileview(\'' + url + '\', ' + fl.id + ', ' + dirID + '); return false;" class="action-btn">' +
                            '<i class="fas fa-eye"></i> View' +
                        '</a>' +
                        '<a href="#" onclick="filedownload(\'' + url + '\', ' + fl.id + ', ' + dirID + '); return false;" class="action-btn">' +
                            '<i class="fas fa-download"></i> Download' +
                        '</a>' +
                    '</div>' +
                '</div>';
    });
    
    $('#filesContainer').html(html);
}
function filedownload(file, fileId, dirId) {
    // Create a temporary anchor element for download
    var link = document.createElement('a');
    link.href = file;
    link.download = ''; // This will use the filename from the URL
    link.target = '_blank';
    
    // Append to body, click, and remove
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    // Log the download
    if (dirId && fileId) {
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>EFB/pilot_download/' + dirId + '/' + fileId,
            data: {},
            success: function (response) {
                console.log('Download logged successfully');
            },
            error: function (response) {
                console.log('Error logging download');
            }
        });
    }
    
    // Prevent default link behavior
    return false;
}
function fileview(file, fileId, dirId) {
    // Open file in new tab
    window.open(file, '_blank');
    
    // Log the download
    if (dirId) {
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>EFB/pilot_download/' + dirId + '/' + fileId,
            data: {},
            success: function (response) {
                console.log('Download logged');
            },
            error: function (response) {
                console.log('Error logging download');
            }
        });
    }
}

function goBack() {
    $('#filesSection').hide();
    $('#foldersSection').show();
    $('#filesContainer').html('');
    $('#backBtn').hide();
    $('#mainFolderTitle').html('<i class="fas fa-folder-open" style="color:#0066cc; margin-right:10px;"></i>'+company_name);
    $('#currentFolderTitle').html('');
}




// Helper function to get file icon based on extension
function getFileIcon(filename) {
    var ext = filename.split('.').pop().toLowerCase();
    var icons = {
        'pdf': { icon: 'fas fa-file-pdf', class: 'pdf' },
        'xls': { icon: 'fas fa-file-excel', class: 'excel' },
        'xlsx': { icon: 'fas fa-file-excel', class: 'excel' },
        'doc': { icon: 'fas fa-file-word', class: 'word' },
        'docx': { icon: 'fas fa-file-word', class: 'word' },
        'jpg': { icon: 'fas fa-file-image', class: 'image' },
        'jpeg': { icon: 'fas fa-file-image', class: 'image' },
        'png': { icon: 'fas fa-file-image', class: 'image' },
        'gif': { icon: 'fas fa-file-image', class: 'image' },
        'txt': { icon: 'fas fa-file-alt', class: 'text' },
        'csv': { icon: 'fas fa-file-csv', class: 'text' },
        'zip': { icon: 'fas fa-file-archive', class: 'archive' },
        'rar': { icon: 'fas fa-file-archive', class: 'archive' },
        'mp4': { icon: 'fas fa-file-video', class: 'video' },
        'mp3': { icon: 'fas fa-file-audio', class: 'audio' }
    };
    return icons[ext] || { icon: 'fas fa-file', class: 'default' };
}

// Helper function to format file size
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    var k = 1024;
    var sizes = ['Bytes', 'KB', 'MB', 'GB'];
    var i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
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
    

    function Edit(id)
    {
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