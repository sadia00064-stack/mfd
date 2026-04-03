<!DOCTYPE html>
<?php
$clogo = base_url() . 'assets/img/avatar2.png';
?>
<html>

<head>
	<title>myFlightData</title>
	<meta charset="utf-8">
	<meta content="ie=edge" http-equiv="x-ua-compatible">
	<meta content="www.reed-tech.com" name="author">
	<meta content="myFlightData by reed-tech.com" name="description">
	<meta content="width=device-width, initial-scale=1" name="viewport">
	<link href="favicon.png" rel="shortcut icon">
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
				<!--------------------
                START - Top Bar
                -------------------->
				<div class="top-bar color-scheme-transparent">
					<!--------------------
                    START - Top Menu Controls
                    -------------------->
					<div class="top-menu-controls">

						<!--------------------
                        START - Messages Link in secondary top menu
                        -------------------->

						<!--------------------
                        END - Messages Link in secondary top menu
                        -------------------->



						<!--------------------
                        START - User avatar and menu in secondary top menu
                        -------------------->
						<div class="logged-user-w">
							<div class="logged-user-i">
								<div class="avatar-w">
									<img alt="" src="<?php echo $clogo; ?>">
								</div>
								<div class="logged-user-menu color-style-bright">
									<div class="logged-user-avatar-info">
										<div class="avatar-w">
											<img alt="" src="<?php echo $clogo; ?>">
										</div>
										<div class="logged-user-info-w">
											<div class="logged-user-name">
												<?php echo $_SESSION['AccountObject']['username'] ?>
											</div>
											<div class="logged-user-role">
												<?php echo $_SESSION['AccountType'] ?>
											</div>
										</div>
									</div>
									<div class="bg-icon">
										<i class="os-icon os-icon-wallet-loaded"></i>
									</div>
									<ul>
										<li>
											<a href="<?php echo base_url(); ?>/MyAccount/Logout"><i
													class="os-icon os-icon-signs-11"></i><span>Logout</span></a>
										</li>

									</ul>
								</div>
							</div>
						</div>
						<!--------------------
                        END - User avatar and menu in secondary top menu
                        -------------------->
					</div>
					<!--------------------
                    END - Top Menu Controls
                    -------------------->
				</div>
				<!--------------------
                END - Top Bar
                -------------------->
				<div class="content-i">

					<div class="content-box">