<!DOCTYPE html>
<html>
  <head>
     <title>myFLIGHTDATA</title>
    <meta charset="utf-8">
    <meta content="ie=edge" http-equiv="x-ua-compatible">
    <meta content="template language" name="keywords">
 
    <meta content="myFlightData " name="description">
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <link href="favicon.png" rel="shortcut icon">
    <link href="apple-touch-icon.png" rel="apple-touch-icon">
    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500" rel="stylesheet" type="text/css">
	   
    <link href="<?php echo base_url(); ?>assets/bower_components/select2/dist/css/select2.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/bower_components/fullcalendar/dist/fullcalendar.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/bower_components/perfect-scrollbar/css/perfect-scrollbar.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/bower_components/slick-carousel/slick/slick.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/css/main.css?version=4.4.0" rel="stylesheet">

    <link href="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/css/Loader/Loader.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/css/Loader/Loader.css" rel="stylesheet" />

    <script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/popper.js/dist/umd/popper.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/moment/moment.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/chart.js/dist/Chart.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/select2/dist/js/select2.full.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/jquery-bar-rating/dist/jquery.barrating.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/ckeditor/ckeditor.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/bootstrap-validator/dist/validator.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/ion.rangeSlider/js/ion.rangeSlider.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/editable-table/mindmup-editabletable.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/fullcalendar/dist/fullcalendar.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/perfect-scrollbar/js/perfect-scrollbar.jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/tether/dist/js/tether.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/slick-carousel/slick/slick.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/util.js"></script>
    <script src="<?php echo base_url(); ?>assets/bower_components/bootstrap/js/dist/alert.js"></script>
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

<script language="javascript" src="https://momentjs.com/downloads/moment.js"></script>
<script language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.43/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.43/css/bootstrap-datetimepicker.min.css">



    <script src="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.js"></script>
  </head>

  <body class="menu-position-top full-screen">
 

    <div id="loaderwrapper" class="lds-ring" style="display:none"><div></div><div></div><div></div><div></div></div>
    <div class="all-wrapper solid-bg-all">
      <div class="search-with-suggestions-w">
        <div class="search-with-suggestions-modal">
          <div class="element-search">
            <input class="search-suggest-input" placeholder="Start typing to search..." type="text">
              <div class="close-search-suggestions">
                <i class="os-icon os-icon-x"></i>
              </div>
            </input>
          </div>
        </div>
      </div>
      <div class="layout-w">
        <!--------------------
        START - Mobile Menu
        -------------------->
        <div class="menu-mobile menu-activated-on-click color-scheme-dark">
          <div class="mm-logo-buttons-w">
              <a class="mm-logo" href="<?php echo base_url() ?>"><img src="<?php echo base_url(); ?>assets/images/logo/logo_6_rev4_final.png"><span>myFLIGHTDATA</span></a>
            <div class="mm-buttons">
              <div class="content-panel-open">
                <div class="os-icon os-icon-grid-circles"></div>
              </div>
              <div class="mobile-menu-trigger">
                <div class="os-icon os-icon-hamburger-menu-1"></div>
              </div>
            </div>
			
          </div>
		      <script>
        $(document).ready(function () {
            $(".mobile-menu-trigger").on("click", function () {
                $(".menu-and-user").toggleClass("active");
            });
        });
    </script>
		  <style>
		  .active {
			  display:block !important;
		  }
		  </style>
          <div class="menu-and-user">
            <div class="logged-user-w">
              <div class="avatar-w">
                <img alt="" src="<?php echo base_url(); ?>assets/img/avatar2.png">
              </div>
              <div class="logged-user-info-w">
                <div class="logged-user-name">
                  Super User
                </div>
                <div class="logged-user-role">
                  Administrator
                </div>
              </div>
            </div>
            <!--------------------
            START - Mobile Menu List
            -------------------->
            <ul class="main-menu">
              
			  
			    <li class="<?php if(isset($clients)) { echo 'selected';}  ?>">
                <a href="<?php echo base_url() ?>Admin/ManageOperators">
                <div class="icon-w">
                  <div class="os-icon os-icon-users"></div>
                </div>
                <span>Manage operators</span></a>
            </li>
            <li class="<?php if(isset($clients)) { echo 'selected';}  ?>">
                <a href="<?php echo base_url() ?>Admin/ManageClients">
                <div class="icon-w">
                  <div class="os-icon os-icon-users"></div>
                </div>
                <span>Manage Clients</span></a>
            </li>
          <!---  <li class="<?php ///if(isset($orders)) { echo 'selected';}  ?>">
              <a href="<?php ///echo base_url() ?>Admin/ManageOrders">
                <div class="icon-w">
                  <div class="os-icon os-icon-coins-4"></div>
                </div>
                <span>Manage Orders</span></a>
            </li>---->
            <li class="<?php if(isset($payments)) { echo 'selected';}  ?>">
              <a href="<?php echo base_url() ?>Admin/Operators">
                <div class="icon-w">
                  <div class="os-icon os-icon-wallet-loaded"></div>
                </div>
                <span>Manage Payments</span></a>
            </li>
			 <li class="<?php if(isset($payments)) { echo 'selected';}  ?>">
              <a href="<?php echo base_url() ?>Admin/ManagePayments">
                <div class="icon-w">
                  <div class="os-icon os-icon-wallet-loaded"></div>
                </div>
                <span>Stripe Received Payments</span></a>
            </li>

            <li class=" <?php if(isset($aircrafts)) { echo 'selected';}  ?>">
              <a href="<?php echo base_url() ?>Admin/ManageAircrafts">
                <div class="icon-w">
                  <div class="os-icon os-icon-ui-92"></div>
                </div>
                <span>Manage Aircrafts</span></a>
            </li>

            <li class=" <?php if(isset($files)) { echo 'selected';}  ?>">
              <a href="<?php echo base_url() ?>Admin/AdminFiles">
                <div class="icon-w">
                  <div class="os-icon os-icon-mail-14"></div>
                </div>
                <span>Files</span></a>
            </li>
            <li class=" <?php if(isset($contact)) { echo 'selected';}  ?>">
              <a href="<?php echo base_url() ?>Admin/ManageContactUs">
                <div class="icon-w">
                  <div class="os-icon os-icon-mail-14"></div>
                </div>
                <span>Contact Us</span></a>
            </li>
			  
			  <!------>
			  <li class="">
                <a href="<?php echo base_url() ?>Admin/ChangePassword">
                  <div class="icon-w">
                    <div class="os-icon os-icon-database"></div>
                  </div>
                  <span>Change Password</span></a>
              </li>
			   <li>
                        <a href="<?php echo base_url() ?>Admin/Logout"><i class="os-icon os-icon-signs-11"></i><span>Logout</span></a>
                      </li>
            </ul>
            <!--------------------
            END - Mobile Menu List
            -------------------->
            <!---<div class="mobile-menu-magic">
              <h4>
                My Flight Data
              </h4>
              <p>
                An Responsive web based flight manager
              </p>
			  <ul>
			     <li class="<?php //if(isset($clients)) { echo 'selected';}  ?>">
                <a href="<?php //echo base_url() ?>Admin/ManageClients">
                <div class="icon-w">
                  <div class="os-icon os-icon-users"></div>
                </div>
                <span>Manage Clients</span></a>
            </li>
			  </ul>
            </div>----->
          </div>
        </div>
        <!--------------------
        END - Mobile Menu
        --------------------><!--------------------
        START - Main Menu
        -------------------->
        <div class="menu-w color-scheme-dark color-style-bright menu-position-top menu-layout-compact sub-menu-style-over sub-menu-color-bright selected-menu-color-light menu-activated-on-hover menu-with-image menu-has-selected-link">
          <div class="logo-w">
              <a class="logo" href="<?php echo base_url() ?>">
                <img alt="" src="<?php echo base_url(); ?>assets/images/logo/logo_6_rev4_final.png">
            </a>
          </div>
          <div class="logged-user-w avatar-inline">
            <div class="logged-user-i">
              <div class="avatar-w">
                <img alt="" src="<?php echo base_url(); ?>assets/img/avatar2.png">
              </div>
              <div class="logged-user-info-w">
                <div class="logged-user-name">
                  Super User
                </div>
                <div class="logged-user-role">
                  Administrator
                </div>
              </div>
              <div class="logged-user-toggler-arrow">
                <div class="os-icon os-icon-chevron-down"></div>
              </div>
              <div class="logged-user-menu color-style-bright">
                <div class="logged-user-avatar-info">
                  <div class="avatar-w">
                    <img alt="" src="<?php echo base_url(); ?>assets/img/avatar2.png">
                  </div>
                  <div class="logged-user-info-w">
                    <div class="logged-user-name">
                      Super User
                    </div>
                    <div class="logged-user-role">
                      Administrator
                    </div>
                  </div>
                </div>
                <div class="bg-icon">
                  <i class="os-icon os-icon-wallet-loaded"></i>
                </div>
                <ul>
                  <li>
                    <a href="#"><i class="os-icon os-icon-user-male-circle2"></i><span>Profile Details</span></a>
                  </li>
                  <li>
                      <a href="<?php echo base_url() ?>Admin/Logout"><i class="os-icon os-icon-signs-11"></i><span>Logout</span></a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
          <div class="menu-actions">
            <!--------------------
            START - Messages Link in secondary top menu
            -------------------->
            <div class="messages-notifications os-dropdown-trigger os-dropdown-position-right">
              <i class="os-icon os-icon-mail-14"></i>
              <div class="new-messages-count">
                12
              </div>
              <div class="os-dropdown light message-list">
                <ul>
                  <li>
                    <a href="#">
                      <div class="user-avatar-w">
                        <img alt="" src="<?php echo base_url(); ?>assets/img/avatar2.png">
                      </div>
                      <div class="message-content">
                        <h6 class="message-from">
                          Super User
                        </h6>
                        <h6 class="message-title">
                          Account Update
                        </h6>
                      </div>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
            <!--------------------
            END - Messages Link in secondary top menu
            --------------------><!--------------------
            START - Settings Link in secondary top menu
            -------------------->
            <div class="top-icon top-settings os-dropdown-trigger os-dropdown-position-right">
              <i class="os-icon os-icon-ui-46"></i>
              <div class="os-dropdown">
                <div class="icon-w">
                  <i class="os-icon os-icon-ui-46"></i>
                </div>
                <ul>
                  <li>
                    <a href="#"><i class="os-icon os-icon-ui-49"></i><span>Profile Settings</span></a>
                  </li>
                  <li>
                    <a href="#"><i class="os-icon os-icon-ui-15"></i><span>Cancel Account</span></a>
                  </li>
                </ul>
              </div>
            </div>
            <!--------------------
            END - Settings Link in secondary top menu
            -------------------->
          </div>
          <div class="element-search autosuggest-search-activator">
            <input placeholder="Start typing to search..." type="text">
          </div>
          <ul class="main-menu">
            <li class="sub-header">
              <span>Layouts</span>
            </li>
			    <li class="<?php if(isset($clients)) { echo 'selected';}  ?>">
                <a href="<?php echo base_url() ?>Admin/ManageOperators">
                <div class="icon-w">
                  <div class="os-icon os-icon-users"></div>
                </div>
                <span>Manage operators</span></a>
            </li>
            <li class="<?php if(isset($clients)) { echo 'selected';}  ?>">
                <a href="<?php echo base_url() ?>Admin/ManageClients">
                <div class="icon-w">
                  <div class="os-icon os-icon-users"></div>
                </div>
                <span>Manage Clients</span></a>
            </li>
          <!---  <li class="<?php ///if(isset($orders)) { echo 'selected';}  ?>">
              <a href="<?php ///echo base_url() ?>Admin/ManageOrders">
                <div class="icon-w">
                  <div class="os-icon os-icon-coins-4"></div>
                </div>
                <span>Manage Orders</span></a>
            </li>---->
            <li class="<?php if(isset($payments)) { echo 'selected';}  ?>">
              <a href="<?php echo base_url() ?>Admin/Operators">
                <div class="icon-w">
                  <div class="os-icon os-icon-wallet-loaded"></div>
                </div>
                <span>Manage Payments</span></a>
            </li>
			 <li class="<?php if(isset($payments)) { echo 'selected';}  ?>">
              <a href="<?php echo base_url() ?>Admin/ManagePayments">
                <div class="icon-w">
                  <div class="os-icon os-icon-wallet-loaded"></div>
                </div>
                <span>Stripe Received Payments</span></a>
            </li>

            <li class=" <?php if(isset($aircrafts)) { echo 'selected';}  ?>">
              <a href="<?php echo base_url() ?>Admin/ManageAircrafts">
                <div class="icon-w">
                  <div class="os-icon os-icon-ui-92"></div>
                </div>
                <span>Manage Aircrafts</span></a>
            </li>

            <li class=" <?php if(isset($files)) { echo 'selected';}  ?>">
              <a href="<?php echo base_url() ?>Admin/AdminFiles">
                <div class="icon-w">
                  <div class="os-icon os-icon-notebook"></div>
                </div>
                <span>Files</span></a>
            </li>
            <li class=" <?php if(isset($contact)) { echo 'selected';}  ?>">
              <a href="<?php echo base_url() ?>Admin/ManageContactUs">
                <div class="icon-w">
                  <div class="os-icon os-icon-mail-14"></div>
                </div>
                <span>Contact Us</span></a>
            </li>
            <li class=" <?php if(isset($password)) { echo 'selected';}  ?>">
              <a href="<?php echo base_url() ?>Admin/ChangePassword">
                <div class="icon-w">
                  <div class="os-icon os-icon-database"></div>
                </div>
                <span>Change Password</span></a>
            </li>
            <li class="sub-header">
              <span>Options</span>
            </li>
          </ul>
          <div class="side-menu-magic">
            <h4>
              
            </h4>
            <p>
             
            </p>
          </div>
        </div>
        <!--------------------
        END - Main Menu
        -------------------->
        <div class="content-w">
          <!--------------------
          START - Top Bar
          -------------------->
          <div class="top-bar color-scheme-transparent d-none">
            <!--------------------
            START - Top Menu Controls
            -------------------->
            <div class="top-menu-controls">
              <div class="element-search autosuggest-search-activator">
                <input placeholder="Start typing to search..." type="text">
              </div>
              <!--------------------
              START - Messages Link in secondary top menu
              -------------------->
              <div class="messages-notifications os-dropdown-trigger os-dropdown-position-left">
                <i class="os-icon os-icon-mail-14"></i>
                <div class="new-messages-count">
                  12
                </div>
                <div class="os-dropdown light message-list">
                  <ul>
                    <li>
                      <a href="#">
                        <div class="user-avatar-w">
                          <img alt="" src="<?php echo base_url(); ?>assets/img/avatar2.png">
                        </div>
                        <div class="message-content">
                          <h6 class="message-from">
                            John Mayers
                          </h6>
                          <h6 class="message-title">
                            Account Update
                          </h6>
                        </div>
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
              <!--------------------
              END - Messages Link in secondary top menu
              --------------------><!--------------------
              START - Settings Link in secondary top menu
              -------------------->
              <div class="top-icon top-settings os-dropdown-trigger os-dropdown-position-left">
                <i class="os-icon os-icon-ui-46"></i>
                <div class="os-dropdown">
                  <div class="icon-w">
                    <i class="os-icon os-icon-ui-46"></i>
                  </div>
                  <ul>
                    <li>
                      <a href="#"><i class="os-icon os-icon-ui-49"></i><span>Profile Settings</span></a>
                    </li>
                  </ul>
                </div>
              </div>
              <!--------------------
              END - Settings Link in secondary top menu
              --------------------><!--------------------
              START - User avatar and menu in secondary top menu
              -------------------->
              <div class="logged-user-w">
                <div class="logged-user-i">
                  <div class="avatar-w">
                    <img alt="" src="<?php echo base_url(); ?>assets/img/avatar2.png">
                  </div>
                  <div class="logged-user-menu color-style-bright">
                    <div class="logged-user-avatar-info">
                      <div class="avatar-w">
                        <img alt="" src="<?php echo base_url(); ?>assets/img/avatar2.png">
                      </div>
                      <div class="logged-user-info-w">
                        <div class="logged-user-name">
                          Maria Gomez
                        </div>
                        <div class="logged-user-role">
                          Administrator
                        </div>
                      </div>
                    </div>
                    <div class="bg-icon">
                      <i class="os-icon os-icon-wallet-loaded"></i>
                    </div>
                    <ul>
                      <li>
                        <a href="#"><i class="os-icon os-icon-user-male-circle2"></i><span>Profile Details</span></a>
                      </li>
                      <li>
                        <a href="<?php echo base_url() ?>Admin/Logout"><i class="os-icon os-icon-signs-11"></i><span>Logout</span></a>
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
			<!---->
		