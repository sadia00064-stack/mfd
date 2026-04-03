
<!DOCTYPE html>
<html>
  <head>
    <title>My Flight Data</title>
    <meta charset="utf-8">
    <meta content="ie=edge" http-equiv="x-ua-compatible">
    <meta content="template language" name="keywords">
    <meta content="Tamerlan Soziev" name="author">
    <meta content="My flight data by ReedTech (www.reed-tech.com)" name="description">
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <link href="favicon.png" rel="shortcut icon">
    <link href="apple-touch-icon.png" rel="apple-touch-icon">
    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500" rel="stylesheet" type="text/css">
    <link href="http://localhost:8080/myFlightData/assets/bower_components/select2/dist/css/select2.min.css" rel="stylesheet">
    <link href="http://localhost:8080/myFlightData/assets/bower_components/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <link href="http://localhost:8080/myFlightData/assets/bower_components/dropzone/dist/dropzone.css" rel="stylesheet">
    <link href="http://localhost:8080/myFlightData/assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="http://localhost:8080/myFlightData/assets/bower_components/fullcalendar/dist/fullcalendar.min.css" rel="stylesheet">
    <link href="http://localhost:8080/myFlightData/assets/bower_components/perfect-scrollbar/css/perfect-scrollbar.min.css" rel="stylesheet">
    <link href="http://localhost:8080/myFlightData/assets/bower_components/slick-carousel/slick/slick.css" rel="stylesheet">
    <link href="http://localhost:8080/myFlightData/assets/css/main.css?version=4.4.0" rel="stylesheet">
    
    
    
        <script src="http://localhost:8080/myFlightData/assets/bower_components/jquery/dist/jquery.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/popper.js/dist/umd/popper.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/moment/moment.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/chart.js/dist/Chart.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/select2/dist/js/select2.full.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/jquery-bar-rating/dist/jquery.barrating.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/ckeditor/ckeditor.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/bootstrap-validator/dist/validator.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/ion.rangeSlider/js/ion.rangeSlider.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/dropzone/dist/dropzone.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/editable-table/mindmup-editabletable.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/fullcalendar/dist/fullcalendar.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/perfect-scrollbar/js/perfect-scrollbar.jquery.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/tether/dist/js/tether.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/slick-carousel/slick/slick.min.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/bootstrap/js/dist/util.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/bootstrap/js/dist/alert.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/bootstrap/js/dist/button.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/bootstrap/js/dist/carousel.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/bootstrap/js/dist/collapse.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/bootstrap/js/dist/dropdown.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/bootstrap/js/dist/modal.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/bootstrap/js/dist/tab.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/bootstrap/js/dist/tooltip.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/bower_components/bootstrap/js/dist/popover.js"></script>
    <script src="http://localhost:8080/myFlightData/assets/js/demo_customizer.js?version=4.4.0"></script>
    <script src="http://localhost:8080/myFlightData/assets/js/main.js?version=4.4.0"></script>
    
  </head>
  <body class="menu-position-top full-screen">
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
            <a class="mm-logo" href="index.html"><img src="http://localhost:8080/myFlightData/assets/images/logo/logo_6_rev4_final.png"><span>Clean Admin</span></a>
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
            <div class="logged-user-w">
              <div class="avatar-w">
                <img alt="" src="http://localhost:8080/myFlightData/assets/img/avatar1.jpg">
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
            <!--------------------
            START - Mobile Menu List
            -------------------->
            <ul class="main-menu">
              <li class="has-sub-menu">
                <a href="index.html">
                  <div class="icon-w">
                    <div class="os-icon os-icon-layout"></div>
                  </div>
                  <span>Dashboard</span></a>
                <ul class="sub-menu">
                  <li>
                    <a href="index.html">Dashboard 1</a>
                  </li>
                  <li>
                    <a href="apps_crypto.html">Crypto Dashboard <strong class="badge badge-danger">Hot</strong></a>
                  </li>
                  <li>
                    <a href="apps_support_dashboard.html">Dashboard 3</a>
                  </li>
                  <li>
                    <a href="apps_projects.html">Dashboard 4</a>
                  </li>
                  <li>
                    <a href="apps_bank.html">Dashboard 5</a>
                  </li>
                  <li>
                    <a href="layouts_menu_top_image.html">Dashboard 6</a>
                  </li>
                </ul>
              </li>
              <li class="">
                <a href="layouts_menu_top_image.html">
                  <div class="icon-w">
                    <div class="os-icon os-icon-layers"></div>
                  </div>
                  <span>Menu Styles</span></a>
              </li>
            </ul>
            <!--------------------
            END - Mobile Menu List
            -------------------->
            <div class="mobile-menu-magic">
              <h4>
                Light Admin
              </h4>
              <p>
                Clean Bootstrap 4 Template
              </p>
              <div class="btn-w">
                <a class="btn btn-white btn-rounded" href="https://themeforest.net/item/light-admin-clean-bootstrap-dashboard-html-template/19760124?ref=Osetin" target="_blank">Purchase Now</a>
              </div>
            </div>
          </div>
        </div>
        <!--------------------
        END - Mobile Menu
        --------------------><!--------------------
        START - Main Menu
        -------------------->
        <div class="menu-w color-scheme-dark color-style-bright menu-position-top menu-layout-compact sub-menu-style-over sub-menu-color-bright selected-menu-color-light menu-activated-on-hover menu-with-image menu-has-selected-link">
          <div class="logo-w">
            <a class="logo" href="index.html">
                <img alt="" src="http://localhost:8080/myFlightData/assets/images/logo/logo_6_rev4_final.png">
            </a>
          </div>
          <div class="logged-user-w avatar-inline">
            <div class="logged-user-i">
              <div class="avatar-w">
                <img alt="" src="http://localhost:8080/myFlightData/assets/img/avatar1.jpg">
              </div>
              <div class="logged-user-info-w">
                <div class="logged-user-name">
                  Maria Gomez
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
                    <img alt="" src="http://localhost:8080/myFlightData/assets/img/avatar1.jpg">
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
                    <a href="#"><i class="os-icon os-icon-signs-11"></i><span>Logout</span></a>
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
                        <img alt="" src="http://localhost:8080/myFlightData/assets/img/avatar1.jpg">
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
            <div class="top-icon top-settings os-dropdown-trigger os-dropdown-position-right">
              <i class="os-icon os-icon-ui-46"></i>
              <div class="os-dropdown">
                <div class="icon-w">
                  <i class="os-icon os-icon-ui-46"></i>
                </div>
                <ul>
                  <li>
                    <a href="users_profile_small.html"><i class="os-icon os-icon-ui-49"></i><span>Profile Settings</span></a>
                  </li>
                  <li>
                    <a href="users_profile_small.html"><i class="os-icon os-icon-grid-10"></i><span>Billing Info</span></a>
                  </li>
                  <li>
                    <a href="users_profile_small.html"><i class="os-icon os-icon-ui-44"></i><span>My Invoices</span></a>
                  </li>
                  <li>
                    <a href="users_profile_small.html"><i class="os-icon os-icon-ui-15"></i><span>Cancel Account</span></a>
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
            <li class="selected has-sub-menu">
              <a href="index.html">
                <div class="icon-w">
                  <div class="os-icon os-icon-layout"></div>
                </div>
                <span>Dashboard</span></a>
              <div class="sub-menu-w">
                <div class="sub-menu-header">
                  Dashboard
                </div>
                <div class="sub-menu-icon">
                  <i class="os-icon os-icon-layout"></i>
                </div>
                <div class="sub-menu-i">
                  <ul class="sub-menu">
                    <li>
                      <a href="index.html">Dashboard 1</a>
                    </li>
                    <li>
                      <a href="apps_crypto.html">Crypto Dashboard <strong class="badge badge-danger">Hot</strong></a>
                    </li>
                    <li>
                      <a href="apps_support_dashboard.html">Dashboard 3</a>
                    </li>
                    <li>
                      <a href="apps_projects.html">Dashboard 4</a>
                    </li>
                    <li>
                      <a href="apps_bank.html">Dashboard 5</a>
                    </li>
                    <li>
                      <a href="layouts_menu_top_image.html">Dashboard 6</a>
                    </li>
                  </ul>
                </div>
              </div>
            </li>
            <li class="">
              <a href="layouts_menu_top_image.html">
                <div class="icon-w">
                  <div class="os-icon os-icon-layers"></div>
                </div>
                <span>Menu Styles</span></a>
            </li>
            <li class="sub-header">
              <span>Options</span>
            </li>
          </ul>
          <div class="side-menu-magic">
            <h4>
              Light Admin
            </h4>
            <p>
              Clean Bootstrap 4 Template
            </p>
            <div class="btn-w">
              <a class="btn btn-white btn-rounded" href="https://themeforest.net/item/light-admin-clean-bootstrap-dashboard-html-template/19760124?ref=Osetin" target="_blank">Purchase Now</a>
            </div>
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
                          <img alt="" src="http://localhost:8080/myFlightData/assets/img/avatar1.jpg">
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
                      <a href="users_profile_small.html"><i class="os-icon os-icon-ui-49"></i><span>Profile Settings</span></a>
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
                    <img alt="" src="http://localhost:8080/myFlightData/assets/img/avatar1.jpg">
                  </div>
                  <div class="logged-user-menu color-style-bright">
                    <div class="logged-user-avatar-info">
                      <div class="avatar-w">
                        <img alt="" src="http://localhost:8080/myFlightData/assets/img/avatar1.jpg">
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
                        <a href="users_profile_big.html"><i class="os-icon os-icon-user-male-circle2"></i><span>Profile Details</span></a>
                      </li>
                      <li>
                        <a href="#"><i class="os-icon os-icon-signs-11"></i><span>Logout</span></a>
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
            <div class="content-box"><div class="element-wrapper">
    <div class="element-header">Manage Clients</div>
    <div class="element-box">
           <div class="table-responsive">
                    <table id="tbClients" width="100%" class="table table-striped table-lightfont">
                        <thead class="theader">
                            <tr>
                                <th>CUSTID</th>
                                <th>USERNAME</th>
                                <th>COMPANY</th>
                                <th>NAME</th>
                                <th>ADDRESS</th>
                                <th>PHONE</th>
                                <th>EMAIL</th>
                                <th>TYPE</th>
                                <th>STATUS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
    </div>
</div>


<script type="text/javascript">
    $(document).ready(function () {
        $('#tbClients').DataTable().clear().destroy();
        var lurl = "http://localhost:8080/myFlightData/Admin/getClients_req";
        c_table = $("#tbClients").DataTable({
            "bRetrieve": true,
            //"bProcessing": true,
            "sAjaxSource": lurl,
            "aoColumns": [
            { data: 'custid' },
            { data: 'username' },
            { data: 'companyname' },
            {
                "data": 'firstname',
                "render": function (data, type, full) {
                    return data;// + ' ' + full['lastname']
                }
            },
            {
                "data": 'address1',
                "render": function (data, type, full) {
                    return data ;//+ ', ' + full['address2'] + ' <br /> '+ full['city']+
//                            ', ' + full['state'] + ' ' + full['zip'];
                }
            },
            {
                "data": 'phone',
                "render": function (data, type, full) {
                    return data ;// + ' <br />'+ full['cell'];
                }
            },
            { data: 'email' },
            { data: 'active' },
            { data: 'accounttype' },
            {
                "data": 'custid',
                "render": function (data) {
                    return data;
                }
            }
            ]

        });

    });

</script></div>
          </div>
        </div>
      </div>
      <div class="display-type"></div>
    </div>


  </body>
</html>
