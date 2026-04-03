<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">
<head>

<meta content="myFLIGHTDATA" name="description">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://www.myflightdata.com/myFLIGHTDATAFlightOperationsSoftwareFavicon.ico" rel="shortcut icon">

<title>myFLIGHTDATA | Documents</title>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<link href="https://www.myflightdata.com/assets/css/home/home.css" rel="stylesheet"/>
<link href="https://www.myflightdata.com/assets/css/home/jquery-ui.css" rel="stylesheet"/>
<link href="https://www.myflightdata.com/assets/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet"/>

<script src="https://www.myflightdata.com/assets/js/home/jquery.js"></script>

</head>

<body class="auth-wrapper">

<div class="all-wrapper">
<div class="auth-box-w">

<!-- ================= HEADER ================= -->

<div class="auth-header-container">

    <div class="auth-links">
        <a href="https://www.myflightdata.com/home/plans">SignUp</a> |
        <a href="https://www.myflightdata.com/MyAccount/Login">Login</a>
    </div>

    <div class="logo-w">
        <a href="https://www.myflightdata.com/">
            <img src="https://www.myflightdata.com/assets/images/logo/logo_5_rev4_final.jpg"
                 style="max-width:100%"/>
        </a>
    </div>

    <h1 class="auth-header">
        myFLIGHTDATA – Compliance and Flight Operations Software
    </h1>

</div>

<!-- ================= CONTENT ================= -->

<div class="content-container">
<div class="documents-container">

<div class="breadcrumb">
    <span id="breadcrumbText">
        <?= htmlspecialchars($operator_name) ?>'s Shared EFB Folders
    </span>
</div>

<div class="folder-structure">

<!-- ===== HEADER ===== -->
<div class="folder-header">

    <!-- LEFT SIDE (Icon + Title) -->
    <div style="display:flex; align-items:center;">
        

        <div class="folder-title" id="mainFolderTitle">
           Shared Folders
        </div>
    </div>

    <!-- RIGHT SIDE (Back Button) -->
    <button class="upload-btn"
            id="backBtn"
            style="background:#777; display:none;"
            onclick="goBack()">
        <i class="fas fa-arrow-left"></i> Back To Folders
    </button>

</div>


<p>
You have been granted <b>View Only</b> access.
</p>

<!-- ================= FOLDERS SECTION ================= -->

<div class="folders-section" id="foldersSection">



<div class="folders-grid" id="foldersContainer">
    <div style="text-align:center; padding:40px; color:#666;">
        <i class="fas fa-spinner fa-spin fa-2x" style="margin-bottom:15px;"></i><br>
        Loading folders...
    </div>
</div>

</div>

<!-- ================= FILES SECTION ================= -->

<div class="files-section" id="filesSection" style="display:none">

<!-- UPDATED: header row -->


<h3 class="section-title" id="currentFolderTitle"></h3>

<div class="files-grid" id="filesContainer">
</div>

</div>

</div>
</div>

<!-- ================= FOOTER ================= -->

<nav class="footer-nav">
    <a href="https://www.myflightdata.com/Home/">Home</a>
    <a href="https://www.myflightdata.com/Home/Electronicflightbag">Electronic Flight Bag</a>
    <a href="https://www.myflightdata.com/Home/Flightoperations">Flight Operations Software</a>
    <a href="https://www.myflightdata.com/Home/plans">Plans</a>
    <a href="https://www.myflightdata.com/Home/ContactUs">Contact us</a>
</nav>

</div>
</div>

<!-- ================= JAVASCRIPT ================= -->

<script>

const TOKEN = "<?php echo $token;?>";

/* Load folders on page load */
$(document).ready(function(){
    loadFolders();
});

/* ---------------- LOAD FOLDERS ---------------- */

function loadFolders()
{
    $("#foldersContainer").html('<div style="text-align:center; padding:40px; color:#666;"><i class="fas fa-spinner fa-spin fa-2x" style="margin-bottom:15px;"></i><br>Loading folders...</div>');

    $.get("<?php echo base_url();?>EFB/GetReadonlyFolders/"+TOKEN,function(res){
        $("#foldersContainer").html(res);
    }).fail(function(){
        $("#foldersContainer").html('<div style="text-align:center; padding:40px; color:#dc3545;"><i class="fas fa-exclamation-triangle fa-2x" style="margin-bottom:15px;"></i><br>Error loading folders. Please try again.</div>');
    });
}

/* ---------------- OPEN FOLDER ---------------- */

function openFolder(dirID, dirName)
{
  
    $("#foldersSection").hide();
    $("#filesSection").show();

    $("#mainFolderTitle").html(
        '<i class="fas fa-folder"></i> ' + dirName
    );

    $("#backBtn").show();

  // ⭐ Update breadcrumb exactly like screenshot
    $("#breadcrumbText").html(
        "<?= htmlspecialchars($operator_name) ?>'s Shared EFB Folders &#8594; " + dirName
    );

    $("#filesContainer").html('<div style="text-align:center; padding:40px; color:#666;"><i class="fas fa-spinner fa-spin fa-2x" style="margin-bottom:15px;"></i><br>Loading files...</div>');

    $.get("<?php echo base_url();?>EFB/GetReadonlyFiles/"+TOKEN+"/"+dirID,function(res){
        $("#filesContainer").html(res);
    }).fail(function(){
        $("#filesContainer").html('<div style="text-align:center; padding:40px; color:#dc3545;"><i class="fas fa-exclamation-triangle fa-2x" style="margin-bottom:15px;"></i><br>Error loading files. Please try again.</div>');
    });
}

/* ---------------- BACK ---------------- */

function goBack()
{
    $("#filesSection").hide();
    $("#foldersSection").show();

    $("#filesContainer").html("");
$("#backBtn").hide();
    $("#breadcrumbText").html(
        "<?= htmlspecialchars($operator_name) ?>'s Shared EFB Folders"
    );
    // ✅ Restore heading back to default
    $("#mainFolderTitle").html(
        ' Shared Folders'
    );

    $("#currentFolderTitle").html('');
}


/* ---------------- FILE DOWNLOAD ---------------- */

function downloadFile(fileId, fileName) {
    // Create a temporary link to trigger download
    const link = document.createElement('a');
    link.href = "<?php echo base_url();?>EFB/DownloadReadonlyFile/" + TOKEN + "/" + fileId;
    link.download = fileName;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
function readonlyView(fileId, dirId, email, filename, url)
{
    $.post('<?= base_url('EFB/logReadonlyView') ?>', {
        file_id: fileId,
        directory_id: dirId,
        email: email,
        filename: filename
    });

    window.open(url, '_blank');
}

function readonlyDownload(fileId, dirId, email, filename, url)
{
    $.post('<?= base_url('EFB/logReadonlyDownload') ?>', {
        file_id: fileId,
        directory_id: dirId,
        email: email,
        filename: filename
    }, function () {
        window.location.href = url;
    });
}

</script>

<style>
.documents-container {
    padding: 20px 0;
}

.folder-structure {
    background-color: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 25px;
    border: 1px solid #e0e0e0;
}

.folder-header {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #ddd;
}

.folder-icon {
    font-size: 24px;
    margin-right: 10px;
    color: #0066cc;
}

.folder-title {
    font-size: 20px;
    font-weight: 600;
    color: #333;
}

.breadcrumb {
    background-color: #f0f0f0;
    padding: 8px 15px;
    border-radius: 4px;
    margin-bottom: 20px;
    font-size: 14px;
}

.breadcrumb a {
    color: #0066cc;
    text-decoration: none;
}

.breadcrumb a:hover {
    text-decoration: underline;
}

.breadcrumb span {
    color: #666;
}

.folders-grid, .files-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 15px;
}

.folder-item, .file-item {
    background-color: white;
    border-radius: 6px;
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

.folder-icon-large, .file-icon {
    margin-bottom: 15px;
    color: #0066cc;
    position: relative;
}

.folder-icon-large {
    font-size: 42px;
    height: 50px;
    width: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.folder-icon-large i, .file-icon i {
    font-size: 40px;
}

.folder-icon-large .folder-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background-color: #4CAF50;
    color: white;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: bold;
}

.file-icon {
    color: #666;
}

.pdf-file .file-icon {
    color: #e74c3c;
}

.excel-file .file-icon {
    color: #27ae60;
}

.word-file .file-icon {
    color: #3498db;
}

.image-file .file-icon {
    color: #9b59b6;
}

.text-file .file-icon {
    color: #95a5a6;
}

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

.files-section, .folders-section {
    margin-bottom: 30px;
}

.section-title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin-bottom: 15px;
    padding-bottom: 8px;
    border-bottom: 2px solid #0066cc;
    display: inline-block;
}

.file-actions {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 12px;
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
}

.action-btn:hover {
    background-color: #0066cc;
    color: white;
}

.action-btn i {
    font-size: 11px;
}

.upload-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background-color: #0066cc;
    color: white;
    padding: 12px 25px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 15px;
}

.upload-btn:hover {
    background-color: #0052a3;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 102, 204, 0.2);
}

.upload-btn i {
    font-size: 16px;
}

@media (max-width: 768px) {
    .folders-grid, .files-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }
    
    .folder-item, .file-item {
        height: 140px;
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

/* Status indicators */
.file-status {
    display: inline-block;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    margin-right: 5px;
}

.status-approved {
    background-color: #27ae60;
}

.status-pending {
    background-color: #f39c12;
}

.status-review {
    background-color: #3498db;
}

.last-modified {
    font-size: 11px;
    color: #999;
    margin-top: 3px;
}

/* Loading spinner */
.fa-spinner {
    animation: fa-spin 1s infinite linear;
}

@keyframes fa-spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
.folder-header {
    display: flex;
    align-items: center;
    justify-content: space-between; /* ⭐ pushes button right */
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 1px solid #ddd;
}

</style>
<Script>
/* ---------------- FILE DOWNLOAD ---------------- */

function downloadFile(fileId, fileName, fileUrl) {
    // Create a temporary link to trigger download
    const link = document.createElement('a');
    link.href = fileUrl;
    link.download = fileName;
    link.target = '_blank';
    
    // Add to document, click, and remove
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    // Optional: Show download confirmation
    setTimeout(() => {
        Swal.fire({
            title: 'Download Started',
            text: `Downloading "${fileName}"`,
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
        });
    }, 500);
}
</Script>
</body>
</html>