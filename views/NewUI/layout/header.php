<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title><?php echo isset($title) ? $title : 'myFLIGHTDATA'; ?></title>
    <!-- CSS files -->
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.4.0/dist/css/tabler.min.css" rel="stylesheet"/>
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet"/>
    <style>
        :root {
            --tblr-font-sans-serif: -apple-system,BlinkMacSystemFont,San Francisco,Segoe UI,Roboto,Helvetica Neue,sans-serif;
        }
        body {
            font-feature-settings: "cv03", "cv04", "cv11";
        }
        .navbar-brand img.logo-light {
            display: none;
        }
        html[data-bs-theme="dark"] .navbar-brand img.logo-light {
            display: inline;
        }
        html[data-bs-theme="dark"] .navbar-brand img.logo-dark {
            display: none;
        }
        /* Sidebar logo: align left (Tabler defaults to center) */
        .navbar-vertical .navbar-brand {
            justify-content: flex-start;
        }
        /* Sidebar nav links: larger tap targets on desktop (min 44px per WCAG 2.5.5) */
        :root {
            --sidebar-nav-link-padding-y: 1rem;
        }
        @media (min-width: 992px) {
            .navbar-vertical .navbar-collapse .navbar-nav .nav-link {
                padding-top: var(--sidebar-nav-link-padding-y);
                padding-bottom: var(--sidebar-nav-link-padding-y);
                min-height: 50px;
                align-items: center;
            }
        }
        /* Sidebar toggle: force visible when < 992px (Bootstrap navbar-expand-md hides .navbar-toggler at 768px+) */
        @media (max-width: 991.98px) {
            .navbar .navbar-toggler.sidebar-toggler {
                display: block !important;
            }
        }
        @media (min-width: 992px) {
            .navbar .navbar-toggler.sidebar-toggler {
                display: none !important;
            }
        }
        /* Sidebar overlay for mobile/tablet (< 992px) */
        @media (max-width: 991.98px) {
            .navbar-vertical.navbar-expand-lg {
                transform: translateX(-100%);
                z-index: 1050;
                transition: transform 0.2s ease-in-out;
            }
            body.sidebar-overlay-show .navbar-vertical.navbar-expand-lg {
                transform: translateX(0);
            }
            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                z-index: 1040;
                background: rgba(0, 0, 0, 0.5);
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.2s;
            }
            body.sidebar-overlay-show .sidebar-backdrop {
                opacity: 1;
                pointer-events: auto;
            }
        }
        /* Table: ensure horizontal scroll on narrow screens */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .table-responsive .table {
            min-width: 600px;
        }

        /* -- Select2 ? Tabler theme bridge (global) -- */
        .select2-container { width: 100% !important; }
        .select2-container--default .select2-selection--multiple {
            border: 1px solid var(--tblr-border-color, #dadcde);
            background-color: var(--tblr-bg-forms, #fff);
            border-radius: var(--tblr-border-radius, 0.375rem);
            min-height: calc(2.5rem + 2px);
            padding: 2px 6px;
        }
        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: var(--tblr-primary, #206bc4);
            box-shadow: 0 0 0 0.25rem rgba(32,107,196,.25);
            outline: none;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: var(--tblr-primary, #206bc4);
            color: #fff;
            border: none;
            border-radius: 4px;
            padding: 2px 8px;
            font-size: .8125rem;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: rgba(255,255,255,.8);
            margin-right: 4px;
            border: none;
            background: transparent;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            color: #fff;
            background: transparent;
        }
        .select2-dropdown {
            border-color: var(--tblr-border-color, #dadcde);
            background-color: var(--tblr-bg-surface, #fff);
            border-radius: var(--tblr-border-radius, 0.375rem);
            box-shadow: 0 4px 16px rgba(0,0,0,.12);
        }
        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: var(--tblr-primary, #206bc4);
        }
        .select2-search--dropdown .select2-search__field {
            border: 1px solid var(--tblr-border-color, #dadcde);
            border-radius: var(--tblr-border-radius, 0.375rem);
            padding: 4px 8px;
        }
        .select2-container--open { z-index: 9999; }
        /* Select2 dark mode */
        html[data-bs-theme="dark"] .select2-container--default .select2-selection--multiple {
            background-color: var(--tblr-bg-forms, #1a2332);
            border-color: var(--tblr-border-color, #2c3a4b);
            color: var(--tblr-body-color, #f8fafc);
        }
        html[data-bs-theme="dark"] .select2-dropdown {
            background-color: var(--tblr-bg-surface, #1e2a3a);
            border-color: var(--tblr-border-color, #2c3a4b);
        }
        html[data-bs-theme="dark"] .select2-container--default .select2-results__option {
            color: var(--tblr-body-color, #f8fafc);
            background-color: var(--tblr-bg-surface, #1e2a3a);
        }
        html[data-bs-theme="dark"] .select2-search--dropdown .select2-search__field {
            background-color: var(--tblr-bg-forms, #1a2332);
            border-color: var(--tblr-border-color, #2c3a4b);
            color: var(--tblr-body-color, #f8fafc);
        }
		
//modal issue fix

body.modal-open {
    overflow: hidden;
    padding-right: 0 !important;
}
html {
    overflow-y: scroll;
}

body.modal-open {
    padding-right: 0 !important;
}
    </style>
    <script>
        (function () {
            const storageKey = 'myflightdata-theme';
            const savedTheme = localStorage.getItem(storageKey);
            document.documentElement.setAttribute('data-bs-theme', savedTheme || 'light');
        })();
    </script>
    <!-- Zoho SalesIQ chat widget (support) -->
    <script>window.$zoho=window.$zoho || {};$zoho.salesiq=$zoho.salesiq||{ready:function(){}}</script>
    <script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siq05715a11465e357458f31faa136183e40854b167f39535f1d090d5bb6b13b5b9" defer></script>
</head>
<body>
<?php
			$actype= $_SESSION['AccountObject']['accounttype'];
			$user= $_SESSION['AccountObject'];
			$this->load->helper('newui');
			$navbar_display_name = navbar_user_display_name($user);
			$navbar_avatar_initials = navbar_user_avatar_initials($user);

		?> 
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.4.0/dist/js/tabler.min.js"></script>
    <!-- jQuery (required by Select2, DataTables, and all page scripts) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    <script>
        /* Override SweetAlert2 defaults to match Tabler primary color */
        if (typeof Swal !== 'undefined') {
            window.Swal = Swal.mixin({
                confirmButtonColor: '#206bc4',
                cancelButtonColor:  '#6c7a8d'
            });
        }
    </script>

    <div class="sidebar-backdrop d-lg-none" id="sidebarBackdrop" aria-hidden="true"></div>
    <div class="page">
        <?php $this->load->view('NewUI/layout/menu'); ?>
        <div class="page-wrapper">
            <!-- Navbar -->
            <header class="navbar navbar-expand-md d-print-none">
                <div class="container-xl">
                    <!-- Sidebar toggle: always visible when sidebar is collapsed (< 992px). Override Bootstrap's navbar-expand-md which hides toggler at 768px+ -->
                    <button class="navbar-toggler sidebar-toggler me-2" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle sidebar">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="navbar-nav flex-row ms-auto">
                        <div class="d-flex">
                            <a href="#" class="nav-link px-0 hide-theme-dark" data-theme="dark" title="Enable dark mode">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" /></svg>
                            </a>
                            <a href="#" class="nav-link px-0 hide-theme-light" data-theme="light" title="Enable light mode">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" /></svg>
                            </a>
                            <div class="nav-item dropdown me-3">
                                <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1" aria-label="Show notifications">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" /><path d="M9 17v1a3 3 0 0 0 6 0v-1" /></svg>
                                    <span class="badge bg-red"></span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card">
                                    <div class="card">
                                        <div class="card-header">
                                            <h3 class="card-title">Last updates</h3>
                                        </div>
                                        <div class="list-group list-group-flush list-group-hoverable">
                                            <div class="list-group-item">
                                                <span class="text-muted">No new notifications</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                                <span class="avatar avatar-sm bg-blue-lt text-blue-lt-fg"><?php echo htmlspecialchars($navbar_avatar_initials); ?></span>
                                <div class="d-none d-xl-block ps-2">
                                    <div><?php echo htmlspecialchars($navbar_display_name); ?></div>
                                    <div class="mt-1 small text-muted">
                                        <?php
                                            echo htmlspecialchars(get_newui_user_role($user ?? []));
                                        ?>
                                    </div>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <?php
                                $actype = isset($user['accounttype']) ? (int)$user['accounttype'] : 0;
                                $custid = isset($user['custid']) ? (int)$user['custid'] : 0;
                                $profile_url = ($actype === 1)
                                    ? site_url('Management/EditUser/' . $custid)
                                    : (($actype === 2) ? base_url('PilotAdmin/MyProfile') : base_url('OperatorAdmin/MyProfile'));
                                ?>
                                <a href="<?php echo $profile_url; ?>" class="dropdown-item">Profile Settings</a>
                                <?php
                                $show_mgmt = has_rbac_any_permission([['entity' => 'User Management', 'level' => 'VIEW'], ['entity' => 'Assign Management Personnel', 'level' => 'VIEW']]) || $actype === 1;
                                if ($show_mgmt): ?>
                                <a href="<?php echo base_url() ?>Management" class="dropdown-item">Management & Users</a>
                                <?php endif; ?>
                                <div class="dropdown-divider"></div>
                                <a href="<?php echo site_url('Aircraft/Logout'); ?>" class="dropdown-item">Logout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
