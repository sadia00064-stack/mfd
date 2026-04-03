<!DOCTYPE html>
<?php
$clogo = base_url() . 'assets/img/avatar2.png';
?>
<html>

<head>
	
    <meta name="description" content="Part 135 recordkeeping and electronic flight bag; monitor pilot training and qualifications, flight and duty time, aircraft maintenance, and complete scheduling and dispatch." />
    <meta name="keywords" content="electronic flight bag, EFB, part 135 software, duty time software, scheduling, part 135 management, electronic pilot and aircraft records, flight and duty time, flight tracking, aircraft maintenance tracking, Part 135 records, flight and duty time, flight time limits, FAA approved part 135 recordkeeping, air charter software" />
    <title>Part 135 Flight Operations Software</title>
<meta charset="utf-8">
	<meta content="ie=edge" http-equiv="x-ua-compatible">
	
	<meta content="width=device-width, initial-scale=1" name="viewport">
	<link href="myFLIGHTDATA Flight Operations Software Favicon.ico" rel="shortcut icon">
	<link href="apple-touch-icon.png" rel="apple-touch-icon">
	<link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500" rel="stylesheet" type="text/css">
	<link href="<?php echo base_url(); ?>assets/bower_components/select2/dist/css/select2.css" rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.css"
		rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.css" rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css"
		rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/bower_components/fullcalendar/dist/fullcalendar.min.css"
		rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/bower_components/perfect-scrollbar/css/perfect-scrollbar.min.css"
		rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/bower_components/slick-carousel/slick/slick.css" rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/css/main.css?version=4.4.5" rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/bower_components/Loader/Loader.css" rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/bower_components/icheck/skins/all.css" rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/bower_components/font-awesome/css/font-awesome.css" rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/css/custom.css" rel="stylesheet" />
	<link href="<?php echo base_url(); ?>assets/bower_components/datatable-tools/buttons.dataTables.min.css"
		rel="stylesheet" />


	<script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/jquery-ui.js" type="text/javascript"></script>
	<!--<script src ="https://code.jquery.com/ui/1.12.1/jquery-ui.js" integrity="sha256-T0Vest3yCU7pafRw9r+settMBX6JkKN06dqBnpQ8d30=" crossorigin="anonymous">-->
	</script>
	<script src="<?php echo base_url(); ?>assets/bower_components/popper.js/dist/umd/popper.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/moment/moment.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/chart.js/dist/Chart.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/select2/dist/js/select2.full.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.js">
	</script>
	<script src="<?php echo base_url(); ?>assets/bower_components/datatables.net/js/jquery.dataTables.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>

	<script src="<?php echo base_url(); ?>assets/bower_components/fullcalendar/dist/fullcalendar.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/perfect-scrollbar/js/perfect-scrollbar.jquery.min.js">
	</script>
	<script src="<?php echo base_url(); ?>assets/bower_components/tether/dist/js/tether.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/slick-carousel/slick/slick.min.js"></script>

	<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/alert.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/util.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/button.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/carousel.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/collapse.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/dropdown.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/modal.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/tab.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/tooltip.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/popover.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/dataTables.bootstrap4.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/demo_customizer.js?version=4.4.0"></script>
	<script src="<?php echo base_url(); ?>assets/js/main.js?version=4.4.5"></script>
	<script src="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/icheck/icheck.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/iCheck.js" type="text/javascript"></script>
	<script src="<?php echo base_url(); ?>assets/js/customFix.js" type="text/javascript"></script>
	<script src="<?php echo base_url(); ?>assets/js/jquery.maskedinput-1.3.js" type="text/javascript"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/datatable-tools/dataTables.buttons.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/datatable-tools/jszip.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/datatable-tools/pdfmake.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/datatable-tools/vfs_fonts.js"></script>
	<script src="<?php echo base_url(); ?>assets/bower_components/datatable-tools/buttons.html5.min.js"></script>
	<script src="<?php echo base_url(); ?>assets/js/MyCalendar2.js" type="text/javascript"></script>
	<script src="<?php echo base_url(); ?>assets/js/datetime-moment.js" type="text/javascript"></script>

<script>window.$zoho=window.$zoho || {};$zoho.salesiq=$zoho.salesiq||{ready:function(){}}</script><script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siq05715a11465e357458f31faa136183e40854b167f39535f1d090d5bb6b13b5b9" defer></script>
   
</head>

<body class="menu-position-side menu-side-left full-screen" style="position: relative">
	<div id="loaderwrapper" class="lds-ring" style="display:none">
		<div></div>
		<div></div>
		<div></div>
		<div></div>
	</div>
	<div class="all-wrapper solid-bg-all" style="position: absolute; left:0; right: 0; top: 0; bottom: 0">
		<div class="layout-w">

	
			<div class="content-w">
			
				<div class="content-i">

					<div class="content-box">