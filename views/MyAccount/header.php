<!DOCTYPE html>
<?php
$clogo = base_url() . 'assets/img/avatar2.png';
if ($_SESSION['AccountObject']['haslogo'] == 1) {
    $clogo = base_url() . 'assets/' . (str_replace('~/', '', $_SESSION['AccountObject']['logos']));
}

?>
 <?php $actype1= $_SESSION['AccountObject']['accounttype'];
 $custid= $_SESSION['AccountObject']['custid'];
 $plan=$_SESSION['AccountObject']['plan']; 
 $plan = $plan ?? 'full';
 $CI =& get_instance();
 $CI->load->helper('newui');
 $can_view_inspections = has_rbac_permission('Inspections / Due List', 'VIEW');
 $can_manage_inspections = has_rbac_permission('Inspections / Due List', 'MANAGE');
 $can_view_aftt = has_rbac_permission('AFTT', 'VIEW');
 $has_maintenance_access = $can_view_inspections || $can_manage_inspections || $can_view_aftt;
 $can_management_users = has_rbac_any_permission([['entity' => 'User Management', 'level' => 'VIEW'], ['entity' => 'Assign Management Personnel', 'level' => 'VIEW']]);
 $show_management_users = $can_management_users || $actype1 == 1;
 // Profile Settings URL: root operator -> new UI (Management/EditUser), others -> old pages
 $profile_settings_url = ($actype1 == 1)
     ? site_url('Management/EditUser/' . $custid)
     : (($actype1 == 2) ? base_url('PilotAdmin/MyProfile') : base_url('OperatorAdmin/MyProfile'));
 ?>
<html>
    <head>
        <title><?php if(!empty($title)) echo $title; else "myFLIGHTDATA"?></title>
        <meta charset="utf-8">
        <meta content="ie=edge" http-equiv="x-ua-compatible">
        <meta content="myFLIGHTDATA " name="description">
        <meta content="width=device-width, initial-scale=1" name="viewport">
        <link href="<?php echo base_url(); ?>favicon.ico" rel="shortcut icon">
        <link href="apple-touch-icon.png" rel="apple-touch-icon">
        <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500" rel="stylesheet" type="text/css">
		
<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="<?php echo base_url(); ?>assets/bower_components/select2/dist/css/select2.css" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.css" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/bower_components/fullcalendar/dist/fullcalendar.min.css" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/bower_components/perfect-scrollbar/css/perfect-scrollbar.min.css" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/bower_components/slick-carousel/slick/slick.css" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/css/main.css?version=4.4.5" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/bower_components/Loader/Loader.css" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/bower_components/icheck/skins/all.css" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/bower_components/font-awesome/css/font-awesome.css" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/css/custom.css" rel="stylesheet" />
        <style>
        /* Maintenance menu icon: MX badge */
        .main-menu .icon-w .icon-mx {
            display: inline-block;
            font-family: inherit;
            font-size: 16px !important;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: inherit;
            line-height: 1;
            padding: 0;
        }
        .menu-w.menu-layout-compact .main-menu .icon-w .icon-mx {
            font-size: 14px !important;
        }
        .sub-menu-icon .icon-mx {
            font-size: 80px;
            font-weight: 700;
            letter-spacing: -2px;
        }
        </style>
        <link href="<?php echo base_url(); ?>assets/bower_components/datatable-tools/buttons.dataTables.min.css" rel="stylesheet" />
        <link href="<?php echo base_url(); ?>assets/dist/introjs.css" rel="stylesheet" />
		
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">


        <script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/js/jquery-ui.js" type="text/javascript"></script>



        <script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/js/jquery-ui.js" type="text/javascript"></script>
        <script src ="https://code.jquery.com/ui/1.12.1/jquery-ui.js" integrity="sha256-T0Vest3yCU7pafRw9r+settMBX6JkKN06dqBnpQ8d30=" crossorigin="anonymous">
    </script>

    <script src="<?php echo base_url(); ?>assets/bower_components/popper.js/dist/umd/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/moment/moment.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/chart.js/dist/Chart.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/select2/dist/js/select2.full.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/datatables.net/js/jquery.dataTables.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>

    <script src="<?php  echo base_url(); ?>assets/bower_components/fullcalendar/dist/fullcalendar.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/perfect-scrollbar/js/perfect-scrollbar.jquery.min.js"></script>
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
 <script src="<?php echo base_url(); ?>assets/dist/intro.js" type="text/javascript"></script>
<style>
.menu-w ul.main-menu > li .icon-w
 {
    color: #929396 !important;
    font-size: 22px;
 }
 .menu-w ul.main-menu > li > a,.selected .icon-w .os-icon,.selected:hover span, .pShow:hover span {  
    color: #929396 !important;
 }
 .menu-w.sub-menu-style-over.sub-menu-color-bright ul.main-menu > li.active > a,.menu-w.sub-menu-style-over ul.main-menu > li.active,.selected:hover, .pShow:hover
 {  background: #fff !important;}
 .menu-w ul.main-menu > li {
    display: block;
    border-bottom: none !important;
    border: none;
}.menu-w.sub-menu-style-over ul.main-menu > li {
    min-height: 25px !important;
    max-height: 65px !important;
}
    </style>
	
 
<?


// Get the current page URL
$currentUrl = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

// Check if "MyProfile" is present in the URL
if (strpos($currentUrl, "MyProfile") !== false) {
    // Include the JS file dynamically
    echo '<script src="https://js.stripe.com/v3/" type="text/javascript"></script>';
?>
  <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f4f4f9;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            font-size: 24px;
            color: #333;
        }
        #payment-form {
            margin-top: 20px;
        }
        .form-row {
            margin-bottom: 20px;
        }
        .form-row label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }
        #card-element {
            border: 1px solid #ccc;
            padding: 12px;
            border-radius: 5px;
            background: #f9f9f9;
			width:500px;
        }
        #card-errors {
            color: red;
            margin-top: 10px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
		.menu-w ul.main-menu > li .icon-w
 {
    color: #929396 !important;
    font-size: 22px;
 }
 .menu-w ul.main-menu > li > a {  
    color: #929396 !important;
 }
    </style>
	
<?
    echo '<script>console.log("MyProfile found in URL. JS file loaded.");</script>';
}

?>


<script>window.$zoho=window.$zoho || {};$zoho.salesiq=$zoho.salesiq||{ready:function(){}}</script><script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siq05715a11465e357458f31faa136183e40854b167f39535f1d090d5bb6b13b5b9" defer></script>
    <style>
        @media (min-width: 1025px) {
            .menu-w.sub-menu-style-over ul.main-menu > li { min-height: 44px !important; max-height: 44px !important; }
            .menu-w.sub-menu-style-over ul.main-menu > li.selected { max-height: 44px !important; }
            .menu-w.sub-menu-style-over ul.main-menu > li > a {
                display: flex !important; align-items: center !important; min-height: 44px;
            }
            .menu-w.sub-menu-style-over ul.main-menu > li > a span { padding-top: 0.5rem !important; padding-bottom: 0.5rem !important; }
        }
    </style>
</head>
<body class="menu-position-side menu-side-left full-screen" style="position: relative">
    <div id="loaderwrapper" class="lds-ring" style="display:none"><div></div><div></div><div></div><div></div></div>
    <div class="all-wrapper solid-bg-all" style="position: absolute; left:0; right: 0; top: 0; bottom: 0">
        <div class="layout-w">

            <!--------------------
            START - Mobile Menu 
            -------------------->
            <div class="menu-mobile menu-activated-on-click color-scheme-dark">
                <div class="mm-logo-buttons-w">
                    <a class="mm-logo" href="<?php echo base_url() ?>"><img src="<?php echo base_url(); ?>assets/images/logo/logo_6_rev4_final.png"><!---<span>myFlightData</span>---></a>
                    <div class="mm-buttons">
                        <div class="content-panel-open">
                            <div class="os-icon os-icon-grid-circles"></div>
                        </div>
                        <div class="mobile-menu-trigger">
                            <div class="os-icon os-icon-hamburger-menu-1"></div>
                        </div>
                    </div>
                </div>
                <div class="menu-and-user">

                    <!--------------------
                    START - Mobile Menu List
                    -------------------->
                    <ul class="main-menu">
                       <!-- <li class="sub-header">
                            <span>Main Menu</span>
                        </li>-->
                        <li class="selected">
                            <a href="<?php echo base_url() ?>MyAccount/myaccounthome">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-layout"></div>
                                </div>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="has-sub-menu">
                            <a href="#">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-calendar-time"></div>
                                </div>
                                <span class="s">Scheduling</span>
                            </a>

                            <ul class="sub-menu">
                                <li class="pHide">
                                    <a href="<?php echo base_url() ?>MyAccount/AddTrip">Add Trip</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url() ?>MyAccount/FlightScheduleLogBook">Flight Schedule</a>
                                </li>
                               <!--- <li>
                                    <a href="<?php //echo base_url() ?>MyAccount/ScheduleCalender">Calender</a>
                                </li>---->
                                <!----<li class="pHide">
                                    <a href="<?php echo base_url() ?>MyAccount/TripRequests"> Requested Trips</a>
                                </li>
                                <li  class="pHide"  >
                                    <a href="<?php echo base_url() ?>MyAccount/EmptyLegRequest">Publish Empty Leg</a>
                                </li>----->
                            </ul>
                        </li>

                        <li class="pHide">
                            <a href="<?php echo base_url() ?>MyAccount/Customers">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-user-male-circle2"></div>
                                </div>
                                <span>Customers</span>
                            </a>
                        </li>

                        <li class="pShow">
                            <a href="<?php echo base_url() ?>MyAccount/PilotTraining">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-user-male-circle2"></div>
                                </div>
                                <span>Training/Quals</span>
                            </a>
                        </li>


                        <li class="pShow">
                            <a href="<?php echo base_url() ?>MyAccount/PilotCurrency">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-donut-chart-2"></div>
                                </div>
                                <span>Currency</span>
                            </a>
                        </li>

                        <li class="has-sub-menu pHide">
                            <a href="<?php echo base_url() ?>MyAccount/Pilots">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-user-male-circle2"></div>
                                </div>
                                <span>Pilots</span>
                            </a>
                            <ul class="sub-menu">
                                <li>
                                    <a href="<?php echo base_url() ?>MyAccount/Pilots">View/Edit</a>
                                </li>
                                <li  class="pHide">
                                    <a href="<?php echo base_url() ?>MyAccount/FlightDuty">Flight Time Limits</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url() ?>MyAccount/PilotTraining">Training/Quals</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url() ?>MyAccount/PilotCurrency">Currency</a>
                                </li>
                            </ul>
                        </li>

                        <li class="has-sub-menu pHide " >
                            <a href="<?php echo base_url() ?>Aircraft/">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-mail-18"></div>
                                </div>
                                <span>Aircraft</span>
                            </a>
                            <ul class="sub-menu">
                                <li>
                                    <a href="<?php echo base_url() ?>Aircraft/Index">Aircraft List</a>
                                </li>
                            
                                <li>
                                    <a href="<?php echo base_url() ?>Aircraft/StatusData">Maintenance (Legacy)</a>
                                </li>
                            </ul>
                        </li>

                        <?php if ($has_maintenance_access): ?>
                        <li class="has-sub-menu">
                            <a href="<?php echo base_url() ?>Maintenance/Dashboard">
                                <div class="icon-w">
                                    <span class="icon-mx">MX</span>
                                </div>
                                <span>Maintenance</span>
                            </a>
                            <ul class="sub-menu">
                                <?php if ($can_view_inspections || $can_manage_inspections): ?>
                                <li>
                                    <a href="<?php echo base_url() ?>Maintenance/Dashboard">MX Dashboard</a>
                                </li>
                                <?php endif; ?>
                                <?php if ($can_view_aftt || $can_view_inspections || $can_manage_inspections): ?>
                                <li>
                                    <a href="<?php echo base_url() ?>Maintenance/AircraftList">Aircraft List</a>
                                </li>
                                <?php endif; ?>
                                <?php if ($can_view_inspections): ?>
                                <li>
                                    <a href="<?php echo base_url() ?>Maintenance/Status">Maintenance Status</a>
                                </li>
                                <?php endif; ?>
                                <?php if ($can_manage_inspections): ?>
                                <li>
                                    <a href="<?php echo base_url() ?>Maintenance/Inspections">Manage Inspections</a>
                                </li>
                                <?php endif; ?>
                                <li role="separator" class="divider"></li>
                                <li>
                                    <a href="#" class="disabled" style="opacity: 0.6; cursor: not-allowed; pointer-events: none;">eAML (Aircraft Logbook)</a>
                                </li>
                                <li>
                                    <a href="#" class="disabled" style="opacity: 0.6; cursor: not-allowed; pointer-events: none;">eMEL</a>
                                </li>
                            </ul>
                        </li>
                        <?php endif; ?>

                        <li class="has-sub-menu">
                            <a href="<?php echo base_url() ?>Recording/index">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-ui-65"></div>
                                </div>
                                <span>Recording</span>
								
                            </a>
                            <ul class="sub-menu">
                                <li>
                                    <a href="<?php echo base_url() ?>Recording/DutyTimes">Duty Time</a>
                                </li>
                                <!--                            <li>
                                                                <a href="<?php echo base_url() ?>Recording/FlightTimes">Flight</a>
                                                            </li>-->
                                <li>
                                    <a href="<?php echo base_url() ?>Recording/NewFlightTimes">Flight Log</a>
                                </li>
                            </ul>
                        </li>


                        <li class="has-sub-menu">
                            <a href="<?php echo base_url() ?>MyAccount/Flight">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-newspaper"></div>
                                </div>
                                <span>Reporting</span>
                            </a>
                            <ul class="sub-menu">
                                <li>
                                    <a href="<?php echo base_url() ?>Reporting/Currency">Currency</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url() ?>Reporting/PilotTraining">Training / Quals</a>
                                </li>
                                <li class="pHide">
                                    <a href="<?php echo base_url() ?>Reporting/AircraftStatus">Aircraft Maintenance</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url() ?>MyAccount/Flight">Flight Logs</a>
                                </li>

                                <li style="display:none;">
                                    <a href="<?php echo base_url() ?>Reporting/pilotoffduty">Pilot Off Duty</a>
                                </li>
                                <li class="pHide">
                                    <a href="<?php echo base_url() ?>Reporting/PFCReport">Compliance</a>
                                </li>
                                <li>
                                    <a href="<?php echo base_url() ?>Reporting/PilotLegalityTimeline">Pilot Legality</a>
                                </li>
                                <!--                                    <li>
                                                                        <a href="<?php echo base_url() ?>Reporting/FlightLogData">Flight Log</a>
                                                                    </li>-->
                                <!--                                    <li>
                                                                        <a href="<?php echo base_url() ?>Reporting/PilotQualification">Crew Training/Qualification</a>
                                                                    </li>
                                                                    <li>
                                                                        <a href="<?php echo base_url() ?>Reporting/ScheduleFlightTimeEntry">Calender</a>
                                                                    </li>-->
                                <!--                                    <li>
                                                                        <a href="<?php echo base_url() ?>Reporting/PFCReport">Compliance</a>
                                                                    </li>-->
                            </ul>
                        </li>

<? if ($actype1 == 1) { ?>
<li>
                        <a href="<?php echo base_url() ?>token/api?site=sms">
                            <div class="icon-w">
                                <div class="os-icon font-sms"></div>
                            </div>
                            <span>eSMS</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url() ?>token/api?site=cass">
                            <div class="icon-w">
                                <div class="os-icon font-cass"></div>
                            </div>
                            <span>eCASS</span>
                        </a>
                    </li>
									 <? } ?>
						
						   <li class="has-sub-menu pEFB" style="">
                            <a href="<?php echo base_url() ?>EFB/pilot">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-hierarchy-structure-2"></div>
                                </div>
                                <span>EFB</span>
                            </a>
							</li>

                        <li class="has-sub-menu pHide">
                            <a href="<?php echo base_url() ?>EFB/flow">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-hierarchy-structure-2"></div>
                                </div>
                                <span>EFB</span>
                            </a>
                            <ul class="sub-menu">
                                <li>
                                    <a href="<?php echo base_url() ?>EFB/Directory">Directory</a>
                                </li>
                               <!---- <li>
                                    <a href="<?php echo base_url() ?>EFB/Files">Files</a>
                                </li>
                                <li class="">
                                    <a href="<?php echo base_url() ?>EFB/DirectoryAssigment">Directory Assignment</a>
                                </li>---->
                            </ul>
                        </li>
							
						
    <li class="has-sub-menu pHide"> 
                            <a href="<?php echo base_url() ?>EFB/Message">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-hierarchy-structure-2"></div>
                                </div>
                                <span>Message Center</span>
                            </a> <ul class="sub-menu">
                                <li>
                                 <a href="<?=site_url();?>/EFB/message">New Message</a>
                                </li>
                              <li>
                                <a href="<?=site_url();?>/EFB/Archive">Message History </a>
                                </li>
                            
                            </ul>
							</li>
                        <li class="has-sub-menu pHide">
                            <a href="<?php echo $profile_settings_url; ?>">
                                <div class="icon-w">

                                    <div class="os-icon os-icon-coins-4"></div>
                                </div>
                                <span>Admin</span>
                            </a>

                            <ul class="sub-menu">
                                <li  class="pHide">
                                    <a href="<?php echo base_url() ?>OperatorAdmin/ManageCrewPosition">Crew Position</a>
                                </li>
                                <li  class="pHide">
                                    <a href="<?php echo base_url() ?>OperatorAdmin/ManageLegType">Leg Type</a>
                                </li>
                                <li style="display:none;">
                                    <a href="<?php echo base_url() ?>OperatorAdmin/ManageAlerts">Alert</a>
                                </li>

                                <li>
                                    <a href="<?php echo base_url() ?>OperatorAdmin/AlertSetup">Alerts</a>
                                </li>
                                <li  class="pHide">
                                    <a href="<?php echo base_url() ?>OperatorAdmin/LegalityLimits">Pilot Legality Limits</a>
                                </li>
                                <li  class="pHide" style="display:none;">
                                    <a href="<?php echo base_url() ?>OperatorAdmin/MaintenanceUser">Add Maintenance/FAA User</a>
                                </li>

							  <li  class="pHide" >
                                    <a href="<?php echo $profile_settings_url; ?>">Profile Settings</a>
                                </li>

                            </ul>
                        </li>

						<!---
                        <li class="pShow">
                            <a href="<?php echo base_url() ?>PilotAdmin/MyProfile">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-user-male-circle2"></div>
                                </div>
                                <span>Update Profile</span>
                            </a>
                        </li>

                        <li class="pHide">
                            <a href="<?php echo base_url() ?>OperatorAdmin/MyProfile">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-user-male-circle2"></div>
                                </div>
                                <span>Manage Profile</span>
                            </a>
                        </li>--->

                    </ul>
                    <!--------------------
                    END - Mobile Menu List
                    -------------------->
                </div>
            </div>
            <!--------------------
            END - Mobile Menu
            --------------------><!--------------------
            START - Main Menu
            -------------------->
            <div class="menu-w color-scheme-light color-style-transparent menu-position-side menu-side-left menu-layout-full sub-menu-style-over sub-menu-color-bright selected-menu-color-light menu-activated-on-hover menu-has-selected-link"
                 style="    background: #f2f4f8;">
                <div class="logo-w">
                    <a class="logo" href="<?php echo base_url() ?>">
                        <img src="<?php echo base_url(); ?>assets/images/logo/logo_6_rev4_final.png" style="max-width: 200px;">
                    </a>
                </div>
                <h1 class="menu-page-header">
                    Page Header
                </h1>
                <ul class="main-menu">
                    <!--<li class="sub-header">
                        <span>Main Menu</span>
                    </li>--->
                    <li class="selected">
                        <a href="<?php echo base_url() ?>MyAccount/myaccounthome">
                            <div class="icon-w">
                                <div class="os-icon os-icon-layout"></div>
                            </div>
                            <span>Dashboard</span>
                        </a>
                    </li>
 

                    <li class="has-sub-menu">
                        <a href="#">
                            <div class="icon-w">
                                <div class="os-icon os-icon-calendar-time"></div>
                            </div>
                            <span class="s">Scheduling </span> <span class="plus sch" style="    font-size: 16px;
     ;
    font-weight: bold;">+</span>
                        </a>
                        <div class="sub-menu-w">
                            <div class="sub-menu-header">
                                Scheduling  
                            </div>
                            <div class="sub-menu-icon">
                                <i class="os-icon os-icon-calendar-time"></i>
                            </div>
                            <div class="sub-menu-i">
                                <ul class="sub-menu">
                                    <li>
                                        <a href="<?php echo base_url() ?>MyAccount/AddTrip">Add Trip</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url() ?>MyAccount/FlightScheduleLogBook">Flight Schedule</a>
                                    </li>
                                    <!---- <li  class="pHide">
                                         <a href="<?php //echo base_url()  ?>MyAccount/TripRequests">Requested Trips</a>
                                     </li>
                                     <li class="pHide">
                                         <a href="<?php ///echo base_url()  ?>MyAccount/EmptyLegRequest">Publish Empty Leg</a>
                                     </li>----->
                                </ul>
                            </div>
                        </div>
                    </li>
			
					    <li class="has-sub-menu pHide">
                        <a href="<?php echo base_url() ?>MyAccount/Customers">
                            <div class="icon-w">
                                <div class="fa-regular fa fa-user  fa-xs"></div>
                            </div>
                            <span>Customers</span>
                        </a>
            
                    </li>
					
                    <li class="pShow">
                        <a href="<?php echo base_url() ?>MyAccount/PilotTraining">
                            <div class="icon-w">
                                <div class="os-icon os-icon-user-male-circle2"></div>
                            </div>
                            <span>Training/Quals</span>
                        </a>
                    </li>


                    <li class="pShow">
                        <a href="<?php echo base_url() ?>MyAccount/PilotCurrency">
                            <div class="icon-w">
                                <div class="os-icon os-icon-donut-chart-2"></div>
                            </div>
                            <span>Currency</span>
                        </a>
                    </li>

                    <li class="has-sub-menu pHide">
                        <a href="<?php echo base_url() ?>/MyAccount/Pilots">
                            <div class="icon-w">
                                <div class="os-icon os-icon-user-male-circle2"></div>
                            </div>
                            <span>Pilots</span>
                        </a>
                        <div class="sub-menu-w">
                            <div class="sub-menu-header">
                                Pilots
                            </div>
                            <div class="sub-menu-icon">
                                <i class="os-icon os-icon-calendar-time"></i>
                            </div>
                            <div class="sub-menu-i">
                                <ul class="sub-menu">
                                    <li>
                                        <a href="<?php echo base_url() ?>MyAccount/Pilots">View/Edit</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url() ?>MyAccount/FlightDuty">Flight Time Limits</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url() ?>MyAccount/PilotTraining">Training/Quals</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url() ?>MyAccount/PilotCurrency">Currency</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>

                    <li class="has-sub-menu pHide" id="menuaircraft">
                        <a href="<?php echo base_url() ?>Aircraft/">
                            <div class="icon-w">
                                <div class="os-icon os-icon-mail-18"></div>
                            </div>
                            <span>Aircraft</span>
                        </a>
                        <div class="sub-menu-w">
                            <div class="sub-menu-header">
                                Aircraft
                            </div>
                            <div class="sub-menu-icon">
                                <i class="os-icon os-icon-calendar-time"></i>
                            </div>
                            <div class="sub-menu-i">
                                <ul class="sub-menu">
                                    <li>
                                        <a href="<?php echo base_url() ?>Aircraft/Index">Aircraft List</a>
                                    </li>
                              
                                    <li>
                                        <a href="<?php echo base_url() ?>Aircraft/StatusData">Maintenance (Legacy)</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>

                    <?php if ($has_maintenance_access): ?>
                    <li class="has-sub-menu">
                        <a href="<?php echo base_url() ?>Maintenance/Dashboard">
                            <div class="icon-w">
                                <span class="icon-mx">MX</span>
                            </div>
                            <span>Maintenance</span>
                        </a>
                        <div class="sub-menu-w">
                            <div class="sub-menu-header">
                                Maintenance
                            </div>
                            <div class="sub-menu-icon">
                                <span class="icon-mx">MX</span>
                            </div>
                            <div class="sub-menu-i">
                                <ul class="sub-menu">
                                    <?php if ($can_view_inspections || $can_manage_inspections): ?>
                                    <li>
                                        <a href="<?php echo base_url() ?>Maintenance/Dashboard">MX Dashboard</a>
                                    </li>
                                    <?php endif; ?>
                                    <?php if ($can_view_aftt || $can_view_inspections || $can_manage_inspections): ?>
                                    <li>
                                        <a href="<?php echo base_url() ?>Maintenance/AircraftList">Aircraft List</a>
                                    </li>
                                    <?php endif; ?>
                                    <?php if ($can_view_inspections): ?>
                                    <li>
                                        <a href="<?php echo base_url() ?>Maintenance/Status">Maintenance Status</a>
                                    </li>
                                    <?php endif; ?>
                                    <?php if ($can_manage_inspections): ?>
                                    <li>
                                        <a href="<?php echo base_url() ?>Maintenance/Inspections">Manage Inspections</a>
                                    </li>
                                    <?php endif; ?>
                                    <li role="separator" class="divider"></li>
                                    <li>
                                        <a href="#" class="disabled" style="opacity: 0.6; cursor: not-allowed; pointer-events: none;">eAML (Aircraft Logbook)</a>
                                    </li>
                                    <li>
                                        <a href="#" class="disabled" style="opacity: 0.6; cursor: not-allowed; pointer-events: none;">eMEL</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                    <?php endif; ?>

                    <li class="has-sub-menu">
                        <a href="<?php echo base_url() ?>Recording/NewFlightTimes">
                            <div class="icon-w">
                                <div class="os-icon os-icon-ui-65"></div>
                            </div>
                            <span>Recording</span>
							<span class="plus" style="    font-size: 16px;
     ;
    font-weight: bold;">+</span>
                        </a>
                        <div class="sub-menu-w">
                            <div class="sub-menu-header">
                                Recording
                            </div>
                            <div class="sub-menu-icon">
                                <i class="os-icon os-icon-ui-65"></i>
                            </div>
                            <div class="sub-menu-i">
                                <ul class="sub-menu">
                                    <li>
                                        <a href="<?php echo base_url() ?>Recording/DutyTimes">Duty Time</a>
                                    </li>
                                    <!--                                    <li>
                                                                            <a href="<?php echo base_url() ?>Recording/FlightTimes">Flight</a>
                                                                        </li>-->
                                    <li>
                                        <a href="<?php echo base_url() ?>Recording/NewFlightTimes">Flight Log</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>





                    <li class="has-sub-menu" >
                        <a href="<?php echo base_url() ?>MyAccount/Flight">
                            <div class="icon-w">
                                <div class="os-icon os-icon-newspaper"></div>
                            </div>
                            <span>Reporting</span>
                        </a>
                        <div class="sub-menu-w">
                            <div class="sub-menu-header">
                                Reporting
                            </div>
                            <div class="sub-menu-icon">
                                <i class="os-icon os-icon-newspaper"></i>
                            </div>
                            <div class="sub-menu-i">
                                <ul class="sub-menu">
                                    <li>
                                        <a href="<?php echo base_url() ?>Reporting/Currency">Currency</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url() ?>Reporting/PilotTraining">Training / Quals</a>
                                    </li>
                                    <li class="pHide">
                                        <a href="<?php echo base_url() ?>Reporting/AircraftStatus">Aircraft Maintenance</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url() ?>MyAccount/Flight">Flight Logs</a>
                                    </li>

                                   
                                <li style="display:none;">
                                        <a href="<?php echo base_url() ?>Reporting/pilotoffduty">Pilot Off Duty</a>
                                    </li>

                                    <li class="pHide">
                                        <a href="<?php echo base_url() ?>Reporting/PFCReport">Compliance</a>
                                    </li>
                                    <li>
                                        <a href="<?php echo base_url() ?>Reporting/PilotLegalityTimeline">Pilot Legality</a>
                                    </li>
									 <li class="pHide">
                                        <a href="<?php echo base_url() ?>Reporting/eforms">eForms</a>
                                    </li>
									  <!---<li class="pHide">
                                        <a href="<?php echo base_url() ?>Reporting/dutyHrReport">Duty Hours</a>
                                    </li>--->
                                    <!--                                    <li>
                                                                            <a href="<?php echo base_url() ?>Reporting/FlightLogData">Flight Log</a>
                                                                        </li>-->
                                    <!--                                    <li>
                                                                            <a href="<?php echo base_url() ?>Reporting/PilotQualification">Crew Training/Qualification</a>
                                                                        </li>
                                                                        <li>
                                                                            <a href="<?php echo base_url() ?>Reporting/ScheduleFlightTimeEntry">Calender</a>
                                                                        </li>-->
                                    <!--                                    <li>
                                                                            <a href="<?php echo base_url() ?>Reporting/PFCReport">Compliance</a>
                                                                        </li>-->
                                </ul>
                            </div>
                        </div>
                    </li>

									 <? if ($actype1 == 1) { ?>
<li class="has-sub-menu">
                        <a href="<?php echo base_url() ?>token/api?site=sms">
                            <div class="icon-w">
                                <div class="os-icon font-sms"></div>
                            </div>
                            <span>eSMS</span>
                        </a>
                    </li>
                    <li class="has-sub-menu">
                        <a class="cass_check" href="<?php echo base_url() ?>token/api?site=cass" data-package="<?php echo $plan; ?>" id="cass-link">
                            <div class="icon-w">
                                <div class="os-icon font-cass"></div>
                            </div>
                            <span>eCASS</span>
                        </a>
                    </li>
									 <? }else { ?>
									 
									 <li class="has-sub-menu">
                        <a  href="https://part135sms.com/?opid=<?=$custid?>" target="_blank">
                            <div class="icon-w">
                                <div class="os-icon font-sms"></div>
                            </div>
                            <span>SMS</span>
                        </a>
                    </li>
									 
									 <?php } ?>
						  <!---<li class="selected pEFB">
                            <a href="<?php //echo base_url() ?>EFB/pilot">
                                <div class="icon-w">
                                    <div class="os-icon os-icon-hierarchy-structure-2"></div>
                                </div>
                                <span>EFB</span>
                            </a>
                        </li>--->
				<li class="selected pEFB">
				<a href="<?php echo base_url() ?>EFB/Directory">
				<div class="icon-w">
				<div class="os-icon os-icon-hierarchy-structure-2"></div>
				</div>
				<span>EFB</span>
				</a>
				</li>
	<li class="selected pEFB">
				<a href="<?php echo base_url() ?>EFB/Message">
				<div class="icon-w">
				<i class="fa-regular fa fa-envelope-o  fa-xs"></i>
				<!--<div class="os-icon os-icon-hierarchy-structure-2"></div>--->
				</div>
				<span>Message Center</span>
				</a>
				</li>

                    <li class="has-sub-menu pHide" id="menuEFB" >
                       <!--- <a href="<?php echo base_url() ?>EFB/flow">--->
                        <a href="<?php echo base_url() ?>EFB/Directory">
                            <div class="icon-w">
                                <div class="os-icon os-icon-hierarchy-structure-2"></div>
                            </div>
                            <span>EFB</span>
                        </a>
						<!----
                        <div class="sub-menu-w">
                            <div class="sub-menu-header">
                                EFB
                            </div>
                            <div class="sub-menu-icon">
                                <i class="os-icon os-icon-hierarchy-structure-2"></i>
                            </div>
                            <div class="sub-menu-i">
                                <ul class="sub-menu">
                                    <li>
                                        <a href="<?php //echo base_url() ?>EFB/Directory">Directory</a>
                                    </li>
                                    <!----<li>
                                        <a href="<?php //echo base_url() ?>EFB/Files">Files</a>
                                    </li>
                                    <li class="">
                                        <a href="<?php //echo base_url() ?>EFB/DirectoryAssigment">Directory Assignment</a>
                                    </li>
                                </ul>
                            </div>
                        </div>---->
                    </li>
    <li class="has-sub-menu pHide"> 
                            <a href="<?php echo base_url() ?>EFB/Message">
                                <div class="icon-w">
								<i class="fa-regular fa fa-envelope-o  fa-xs"></i>
                                    <!---<div class="os-icon os-icon-hierarchy-structure-2"></div>--->
                                </div>
                                <span>Message Center</span>
                            </a>
							 <div class="sub-menu-w">
                            <div class="sub-menu-header">
                                Message Center
                            </div>
							
							 <div class="sub-menu-i">
                                <ul class="sub-menu">
<!--                                    <li>
                                        <a href="<?php echo base_url() ?>OperatorAdmin/MyProfile">Account</a>
                                    </li>-->
									<li  class="pHide">
                                        <a href="<?php echo base_url() ?>EFB/message">New Message</a>
                                    </li>
                                    <li  class="pHide">
                                        <a href="<?php echo base_url() ?>EFB/Archive">Message History </a>
                                    </li>
									</ul>
                            </div>
							
							</li><!---
							   <li class="has-sub-menu pHide">
                        <a href="<?php echo base_url() ?>OperatorAdmin/MyProfile">
                            <div class="icon-w">
                                <div class="os-icon os-icon-coins-4"></div>
                            </div>
                            <span>Backup</span>
                        </a>
                        <div class="sub-menu-w">
                            <div class="sub-menu-header">
                                Backup
                            </div>
                            <div class="sub-menu-icon">
                                <i class="os-icon os-icon-coins-4"></i>
                            </div>
                            <div class="sub-menu-i">
                                <ul class="sub-menu">
<!--                                    <li>
                                        <a href="<?php echo base_url() ?>OperatorAdmin/MyProfile">Account</a>
                                    </li>-->
                                  <!---  <li  class="pHide">
                                        <a href="<?php echo base_url() ?>backup/flight">Flight Logs</a>
                                    </li>
									  <li  class="pHide">
                                        <a href="<?php echo base_url() ?>backup/customers">Customers</a>
                                    </li>  <li  class="pHide">
                                        <a href="<?php echo base_url() ?>backup/dutytimes">Duty Times</a>
                                    </li>
									
                                </ul>
                            </div>
                        </div>
                    </li>--->
					
                    <li class="has-sub-menu pHide">
                        <a href="<?php echo $profile_settings_url; ?>">
                            <div class="icon-w">
                                <div class="os-icon os-icon-coins-4"></div>
                            </div>
                            <span>Admin</span>
                        </a>
                        <div class="sub-menu-w">
                            <div class="sub-menu-header">
                                Admin
                            </div>
                            <div class="sub-menu-icon">
                                <i class="os-icon os-icon-coins-4"></i>
                            </div>
                            <div class="sub-menu-i">
                                <ul class="sub-menu">
<!--                                    <li>
                                        <a href="<?php echo base_url() ?>OperatorAdmin/MyProfile">Account</a>
                                    </li>-->
                                    <li  class="pHide">
                                        <a href="<?php echo base_url() ?>OperatorAdmin/ManageCrewPosition">Crew Position</a>
                                    </li>
									 <li  class="pHide">
                                        <a href="<?php echo base_url() ?>OperatorAdmin/Management">Management</a>
                                    </li>
                                    <li  class="pHide">
                                        <a href="<?php echo base_url() ?>OperatorAdmin/ManageLegType">Leg Type</a>
                                    </li>
                                    <!----<li>
                                        <a href="<?php ///echo base_url()  ?>OperatorAdmin/ManageAlerts">Alert</a>
                                    </li>----->

                                    <li>
                                        <a href="<?php echo base_url() ?>OperatorAdmin/AlertSetup">Alerts</a>
                                    </li>
                                    <li  class="pHide">
                                        <a href="<?php echo base_url() ?>OperatorAdmin/LegalityLimits">Pilot Legality Limits</a>
                                    </li>
								  <li>
                                        <a href="<?php echo base_url() ?>MyAccount/backup">Backup</a>
                                    </li>
                                    <li class="pHide">
                                        <a href="<?php echo $profile_settings_url; ?>">Profile Settings</a>
                                    </li>
                                    <li class="pHide" style="display:none;">
                                        <a href="<?php echo base_url() ?>OperatorAdmin/MaintenanceUser">Add Maintenance/FAA User</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>


                </ul>
            </div>
            <!--------------------
            END - Main Menu
            -------------------->
            <div class="content-w">
                <!--------------------
                START - Top Bar
                -------------------->
                <div class="top-bar color-scheme-transparent">
                    <!--------------------
                    START - Top Menu Controls
                    -------------------->
                    <div class="top-menu-controls">
					
					<?php if($_SESSION['AccountObject']['accounttype']==2) { ?>
					<!---<div class="center notification icon"><a href="<?=site_url();?>/EFB/Message">
  <div class="fa fa-envelope"></div>
  <div class="notification-number"></div></a>
  </div>--->
					<?php } ?>
					<!---<div class="dropdown show">
  <a class="bluebtn btn-secondary dropdown-toggle  topbtn" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
   + New
  </a>

  <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
    <a class="dropdown-item" href="https://www.myflightdata.com/Recording/NewFlightTimes">New Flight Log</a>
    <a class="dropdown-item" href= "https://www.myflightdata.com/MyAccount/FlightScheduleLogBook">Log From Schedule</a>
    <a class="dropdown-item" href="https://www.myflightdata.com/Recording/DutyTimes">Duty Period</a>
  </div>
</div>---->

<script>
$("body").on('click', ".s", function(){ 
window.location.href = '<?=base_url();?>MyAccount/FlightScheduleLogBook';  
});

$("body").on('click', ".sch", function(){ 
window.location.href = '<?=base_url();?>MyAccount/AddTrip';  
});

	$('ul.nav li.dropdown').hover(function() {
  $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
}, function() {
  $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
});
	$('#dropdownMenuLink').hover(function() {
	console.log('d');
  $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeIn(500);
}, function() {
  $(this).find('.dropdown-menu').stop(true, true).delay(200).fadeOut(500);
});
	</script>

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
                                                <?php echo htmlspecialchars(navbar_user_display_name($_SESSION['AccountObject'] ?? [])); ?>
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
                                            <a href="<?php echo base_url(); ?>/MyAccount/Logout"><i class="os-icon os-icon-signs-11"></i><span>Logout</span></a>
                                        </li>
                                        <li>
                                            <a href="<?php echo $profile_settings_url; ?>">
                                                <i class="os-icon os-icon-user-male-circle2"></i>
                                                <span>Profile Settings</span>
                                            </a>
                                        </li>
                                        <?php if ($show_management_users): ?>
                                        <li>
                                            <a href="<?php echo base_url() ?>Management"><span>Management & Users</span></a>
                                        </li>
                                        <?php endif; ?>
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
				    <!-- Popup for unauthorized access -->
   <!-- Popup for basic package -->
    <div class="popup-overlay" id="popup-overlay">
        <div class="popup">
            <h2>Basic Package Selected</h2>
            <p>You are currently using the standard package. Upgrade the  package to access eCASS features.</p>
            <button class="popup-btn" id="close-popup">Close</button>
            <button class="popup-btn" id="upgrade-btn" style="margin-left: 10px; background: #2ecc71;">Upgrade Your Plan</button>
        </div>
    </div>
                <div class="content-i">
<?php //var_dump( $_SESSION['AccountObject']);?>
                    <div class="content-box">
                        <script>
						
						  var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
						  var is_new_user = <?php echo $_SESSION['AccountObject']['is_new_user'] ?>;
                            $(document).ready(function () {
                    
   $('#notshow').on('change', function () {
                if ($(this).is(':checked')) {
                       $.ajax({
            type: 'POST',
            url: '<?=base_url();?>MyAccount/update_notshow',
            data: {},
            success: function (response) {
              //  $("#loaderwrapper").hide();
             
                
            },
            error: function (response) {

               // $("#loaderwrapper").hide();
             //   swal(response);
            }
        });
    }
                 else {
                    console.log('Checkbox is now unchecked');
                }
            });					
console.log(actype);
                                if (actype == 2)
                                {
									$('.pEFB').show();
                                    $('.pHide').hide();
                                }

                                if (actype != 2)
                                {
									$('.pEFB').hide();
                                    $('.pShow').hide();
                                }
                            });

          $(document).ready(function() {
            // Cache DOM elements
            const $cassLink = $('#cass-link');
            const $popupOverlay = $('#popup-overlay');
            const $closeBtn = $('#close-popup');
            const $upgradeBtn = $('#upgrade-btn');
            const $setBasicBtn = $('#set-basic');
            const $setAdvancedBtn = $('#set-advanced');
            
            // Update the href based on package type
            function updateHref() {
                const packageType = $cassLink.data('package');
                if (packageType === 'full') {
                    $cassLink.attr('href', 'javascript:void(0);');
                } else {
                    $cassLink.attr('href', '<?=site_url();?>/token/api?site=cass');
                }
            }
            
            // Update UI based on package type
            function updateAccessUI() {
                const packageType = $cassLink.data('package');
                if (packageType === 'full') {
                   // $cassLink.css('background', '#3498db');
                } else {
                   // $cassLink.css('background', '#2ecc71');
                }
            }
            
            // Handle CASS link click
            function handleCassClick(e) {
                const packageType = $(this).data('package');
                
                if (packageType === 'full') {
                    e.preventDefault();
                    // Show popup instead of redirecting
                    $popupOverlay.addClass('active');
                }
                // For 'advanced', the default link behavior will proceed
            }
            
            // Close popup
            function closePopup() {
                $popupOverlay.removeClass('active');
            }
            
            // Handle upgrade button click
            function handleUpgrade() {
              //  alert('Redirecting to upgrade page...');
			  window.location.href = '<?=site_url();?>/token/api?site=cass&upgrade=yes';
                closePopup();
                // In a real scenario, you would redirect to an upgrade page
                // window.location.href = '/upgrade';
            }
            
            // Set to basic package
            function setToBasic() {
                $cassLink.data('package', 'basic');
                updateHref();
                updateAccessUI();
                alert('Package set to Basic. Click the CASS link to test.');
            }
            
            // Set to advanced package
            function setToAdvanced() {
                $cassLink.data('package', 'advanced');
                updateHref();
                updateAccessUI();
                alert('Package set to Advanced. Click the CASS link to test.');
            }
            
            // Add event handlers
            $cassLink.on('click', handleCassClick);
            $setBasicBtn.on('click', setToBasic);
            $setAdvancedBtn.on('click', setToAdvanced);
            $upgradeBtn.on('click', handleUpgrade);
            $closeBtn.on('click', closePopup);
            
            // Close popup if clicked outside
            $popupOverlay.on('click', function(e) {
                if (e.target === this) {
                    closePopup();
                }
            });
            
            // Initialize UI
            updateHref();
            updateAccessUI();
        });
 
    </script>
						
<script type="text/javascript">
	<?php if($_SESSION['AccountObject']['accounttype']==1) { ?>
      function startIntro(){
        var intro = introJs();
          intro.setOptions({
            steps: [
              {
                intro: "Welcome to myFLIGHTDATA.com! We'll walk you through just a couple more steps and you can start using the system. <br><br><input type='checkbox' name='notshow' id='notshow' value='1'> Do not show this again"
              },
              {
                element: document.querySelector('#menuaircraft'),
                intro: "Add your aircraft here, this will be required for scheduling and logging flights."
              },
			  {
                element: document.querySelector('#menuaircraft'),
                intro: "Now add your aircraft tail number and type information.  You can also add maintenance or come back and complete later. "
              },{
                element: document.querySelector('#menuEFB'),
                intro: "Using EFB? Upload your manuals here. "
              },{
                element: document.querySelector('#menuEFB'),
                intro: "After you are done uploading, assign the personnel that you want to be able to receive access to them.  "
              },
			   {
                intro: "Congratulations! This completes the initial set up for your Operator Account. Pilots can download the myFLIGHTDATA app at the apple store anytime."
              }
              /* {
                element: document.querySelectorAll('#step2')[0],
                intro: "Ok, wasn't that fun?",
                position: 'right'
              },
              {
                element: '#step3',
                intro: 'More features, more fun.',
                position: 'left'
              },
              {
                element: '#step4',
                intro: "Another step.",
                position: 'bottom'
              },
              {
                element: '#step5',
                intro: 'Get it, use it.'
              } */
            ]
          },"dontShowAgain", true);

          //intro.setOption("dontShowAgain", true).start();
          intro.start();
      }if(is_new_user==1)startIntro();
	<? } ?>
    </script><?php $_SESSION['AccountObject']['is_new_user']=0; ?>
	<style>
	
           /* Popup Styling */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .popup-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .popup {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 450px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            transform: translateY(20px);
            transition: transform 0.4s ease;
        }
        
        .popup-overlay.active .popup {
            transform: translateY(0);
        }
        
        .popup h2 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .popup p {
            color: #7f8c8d;
            margin-bottom: 25px;
        }
        
        .popup-btn {
            padding: 12px 30px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        
        .popup-btn:hover {
            background: #2980b9;
        }
	</style>
	
	</style>
	
	
