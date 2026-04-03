<?php
			$actype= $_SESSION['AccountObject']['accounttype'];
			$user= $_SESSION['AccountObject'];

		?>
       <!-- Sidebar: expand at lg (992px) - collapsed as overlay on mobile/tablet -->
        <aside class="navbar navbar-vertical navbar-expand-lg position-absolute">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <h1 class="navbar-brand navbar-brand-autodark">
                    <a href="#">
                        <img class="logo-dark" src="<?php echo base_url('assets/images/logo/logo_6_rev4_final.png'); ?>" alt="myFLIGHTDATA logo" style="height: 18px;">
                        <img class="logo-light" src="<?php echo base_url('assets/images/logo/logo_light.png'); ?>" alt="myFLIGHTDATA light logo" style="height: 18px;">
                    </a>
                </h1>
                <!-- Invisible placeholder: preserves layout space so logo stays left-aligned (icons moved to top bar) -->
                <div class="navbar-nav flex-row d-lg-none" style="visibility: hidden; pointer-events: none;" aria-hidden="true">
                    <div class="d-flex">
                        <span class="nav-link px-0"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"><path stroke="none" d="M0 0h24v24H0z" fill="none"/></svg></span>
                        <span class="nav-link px-0"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"><path stroke="none" d="M0 0h24v24H0z" fill="none"/></svg></span>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link px-0"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"><path stroke="none" d="M0 0h24v24H0z" fill="none"/></svg><span class="badge bg-red"></span></a>
                    </div>
                </div>
                <?php
                $actype = isset($user['accounttype']) ? $user['accounttype'] : null;
                $active_menu = isset($active_menu) ? $active_menu : '';
                $is_maintenance_page  = in_array($active_menu, ['maint_dashboard', 'maint_aircraft_list', 'maint_status', 'maint_inspections'], true);
                $is_aircraft_list_page = ($active_menu === 'aircraft_list');
                $is_pilots_page       = ($active_menu === 'pilots');
                $is_scheduling_page   = in_array($active_menu, ['scheduling_addtrip', 'scheduling_logbook'], true);
                $is_recording_page    = in_array($active_menu, ['recording_flightlog', 'recording_duty'], true);
                $this->load->helper('newui');
                $can_view_inspections = has_rbac_permission('Inspections / Due List', 'VIEW');
                $can_manage_inspections = has_rbac_permission('Inspections / Due List', 'MANAGE');
                $can_view_aftt = has_rbac_permission('AFTT', 'VIEW');
                $has_maintenance_access = $can_view_inspections || $can_manage_inspections || $can_view_aftt;
                ?>
                <div class="collapse navbar-collapse" id="sidebar-menu">
                    <ul class="navbar-nav pt-lg-3">
                        <!-- Dashboard -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('MyAccount/myaccounthome'); ?>">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" class="icon icon-tabler icons-tabler-filled icon-tabler-layout-dashboard"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 3a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-4a2 2 0 0 1 -2 -2v-6a2 2 0 0 1 2 -2zm0 12a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-4a2 2 0 0 1 -2 -2v-2a2 2 0 0 1 2 -2zm10 -4a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-4a2 2 0 0 1 -2 -2v-6a2 2 0 0 1 2 -2zm0 -8a2 2 0 0 1 2 2v2a2 2 0 0 1 -2 2h-4a2 2 0 0 1 -2 -2v-2a2 2 0 0 1 2 -2z" /></svg>
                                </span>
                                <span class="nav-link-title">Dashboard</span>
                            </a>
                        </li>

                        <!-- Scheduling -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-calendar-stats"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M11.795 21h-6.795a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4" /><path d="M18 14v4h4" /><path d="M14 18a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M15 3v4" /><path d="M7 3v4" /><path d="M3 11h16" /></svg>
                                </span>
                                <span class="nav-link-title">Scheduling</span>
                            </a>
                            <div class="dropdown-menu <?php echo $is_scheduling_page ? 'show' : ''; ?>">
                                <a class="dropdown-item <?php echo ($active_menu === 'scheduling_addtrip')  ? 'active' : ''; ?>" href="<?php echo base_url('MyAccount/AddTrip'); ?>">Add Trip</a>
                                <a class="dropdown-item <?php echo ($active_menu === 'scheduling_logbook') ? 'active' : ''; ?>" href="<?php echo base_url('MyAccount/FlightScheduleLogBook'); ?>">Flight Schedule</a>
                            </div>
                        </li>

                        <!-- Customers (Operator only) -->
                        <li class="nav-item pHide">
                            <a class="nav-link" href="<?php echo base_url('MyAccount/Customers'); ?>">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-users"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3.5 -3.92" /></svg>
                                </span>
                                <span class="nav-link-title">Customers</span>
                            </a>
                        </li>

                        <!-- Discrepancies (Operator only) -->
                        <?php if ($actype == 2): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="false">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3h7a2 2 0 0 1 2 2v7a2 2 0 0 1 -2 2h-7m0 0H5a2 2 0 0 1 -2 -2v-7a2 2 0 0 1 2 -2h7m0 0v7m0 -7h7"/></svg>
                                    </span>
                                    <span class="nav-link-title">Discrepancies</span>
                                </a>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="<?php echo base_url('Discrepancies/create'); ?>">Create Discrepancies</a>
                                    <a class="dropdown-item" href="<?php echo base_url('Discrepancies'); ?>">View / Edit</a>
                                </div>
                            </li>
                        <?php endif; ?>

                        <!-- Pilots -->
                        <li class="nav-item dropdown pHide <?php echo $is_pilots_page ? 'show' : ''; ?>">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="false" <?php echo $is_pilots_page ? 'aria-expanded="true"' : ''; ?>>
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3h7a2 2 0 0 1 2 2v7a2 2 0 0 1 -2 2h-7m0 0H5a2 2 0 0 1 -2 -2v-7a2 2 0 0 1 2 -2h7m0 0v7m0 -7h7"/></svg>
                                </span>
                                <span class="nav-link-title">Pilots</span>
                            </a>
                            <div class="dropdown-menu <?php echo $is_pilots_page ? 'show' : ''; ?>">
                                <a class="dropdown-item <?php echo $is_pilots_page ? 'active' : ''; ?>" href="<?php echo base_url('MyAccount/Pilots'); ?>">View / Edit</a>
                                <a class="dropdown-item" href="<?php echo base_url('MyAccount/FlightDuty'); ?>">Flight Time Limits</a>
                                <a class="dropdown-item" href="<?php echo base_url('MyAccount/PilotTraining'); ?>">Training / Quals</a>
                                <a class="dropdown-item" href="<?php echo base_url('MyAccount/PilotCurrency'); ?>">Currency</a>
                            </div>
                        </li>

                        <!-- Aircraft -->
                        <li class="nav-item dropdown pHide <?php echo $is_aircraft_list_page ? 'show' : ''; ?>">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="false" <?php echo $is_aircraft_list_page ? 'aria-expanded="true"' : ''; ?>>
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-plane-tilt"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14.5 6.5l3 -2.9a2.05 2.05 0 0 1 2.9 2.9l-2.9 3l2.5 7.5l-2.5 2.55l-3.5 -6.55l-3 3v3l-2 2l-1.5 -4.5l-4.5 -1.5l2 -2h3l3 -3l-6.5 -3.5l2.5 -2.5l7.5 2.5" /></svg>
                                </span>
                                <span class="nav-link-title">Aircraft</span>
                            </a>
                            <div class="dropdown-menu <?php echo $is_aircraft_list_page ? 'show' : ''; ?>">
                                <a class="dropdown-item <?php echo $is_aircraft_list_page ? 'active' : ''; ?>" href="<?php echo base_url('Aircraft/Index'); ?>">Aircraft List</a>
                                <a class="dropdown-item disabled" href="#">Authorized Operations</a>
                            </div>
                        </li>

                        <!-- Maintenance (RBAC: Inspections / Due List VIEW=Status, MANAGE=Inspections; AFTT=Aircraft List) -->
                        <?php if ($has_maintenance_access): ?>
                        <li class="nav-item dropdown <?php echo $is_maintenance_page ? 'show' : ''; ?>">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="false" <?php echo $is_maintenance_page ? 'aria-expanded="true"' : ''; ?>>
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-tool"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 10h3v-3l-3.5 -3.5a6 6 0 0 1 8 8l-3.5 3.5" /><path d="M17 10h-3v3l3.5 3.5a6 6 0 0 1 -8 -8l3.5 -3.5" /></svg>
                                </span>
                                <span class="nav-link-title">Maintenance</span>
                            </a>
                            <div class="dropdown-menu <?php echo $is_maintenance_page ? 'show' : ''; ?>">
                                <?php if ($can_view_inspections || $can_manage_inspections): ?>
                                <a class="dropdown-item <?php echo (isset($active_menu) && $active_menu == 'maint_dashboard') ? 'active' : ''; ?>" href="<?php echo base_url('Maintenance/Dashboard'); ?>">MX Dashboard</a>
                                <?php endif; ?>
                                <?php if ($can_view_aftt || $can_view_inspections || $can_manage_inspections): ?>
                                <a class="dropdown-item <?php echo (isset($active_menu) && $active_menu == 'maint_aircraft_list') ? 'active' : ''; ?>" href="<?php echo base_url('Maintenance/AircraftList'); ?>">Aircraft List</a>
                                <?php endif; ?>
                                <?php if ($can_view_inspections): ?>
                                <a class="dropdown-item <?php echo (isset($active_menu) && $active_menu == 'maint_status') ? 'active' : ''; ?>" href="<?php echo base_url('Maintenance/Status'); ?>">Maintenance Status</a>
                                <?php endif; ?>
                                <?php if ($can_manage_inspections): ?>
                                <a class="dropdown-item <?php echo (isset($active_menu) && $active_menu == 'maint_inspections') ? 'active' : ''; ?>" href="<?php echo base_url('Maintenance/Inspections'); ?>">Manage Inspections</a>
                                <?php endif; ?>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item disabled" href="#">eAML (Aircraft Logbook)</a>
                                <a class="dropdown-item disabled" href="#">eMEL</a>
                            </div>
                        </li>
                        <?php endif; ?>

                        <!-- Recording -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-camera-plus"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 20h-7a2 2 0 0 1 -2 -2v-9a2 2 0 0 1 2 -2h1a2 2 0 0 0 2 -2a1 1 0 0 1 1 -1h6a1 1 0 0 1 1 1a2 2 0 0 0 2 2h1a2 2 0 0 1 2 2v3.5" /><path d="M16 19h6" /><path d="M19 16v6" /><path d="M9 13a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /></svg>
                                </span>
                                <span class="nav-link-title">Recording</span>
                            </a>
                            <div class="dropdown-menu <?php echo $is_recording_page ? 'show' : ''; ?>">
                                <a class="dropdown-item <?php echo ($active_menu === 'recording_duty')      ? 'active' : ''; ?>" href="<?php echo base_url('Recording/DutyTimes'); ?>">Duty Time</a>
                                <a class="dropdown-item <?php echo ($active_menu === 'recording_flightlog') ? 'active' : ''; ?>" href="<?php echo base_url('Recording/NewFlightTimes'); ?>">Flight Log</a>
                            </div>
                        </li>

                        <!-- Reporting -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clipboard-text"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" /><path d="M9 5a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2" /><path d="M9 12h6" /><path d="M9 16h6" /></svg>
                                </span>
                                <span class="nav-link-title">Reporting</span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="<?php echo base_url('Reporting/Currency'); ?>">Currency</a>
                                <a class="dropdown-item" href="<?php echo base_url('Reporting/PilotTraining'); ?>">Training / Quals</a>
                                <a class="dropdown-item pHide" href="<?php echo base_url('Reporting/AircraftStatus'); ?>">Aircraft Maintenance</a>
                                <a class="dropdown-item" href="<?php echo base_url('MyAccount/Flight'); ?>">Flights</a>
                                <a class="dropdown-item pHide" href="<?php echo base_url('Reporting/PFCReport'); ?>">Compliance</a>
                                <a class="dropdown-item" href="<?php echo base_url('Reporting/PilotLegalityTimeline'); ?>">Pilot Legality</a>
                                <a class="dropdown-item" href="<?php echo base_url('Reporting/eforms'); ?>">eForms</a>
                            </div>
                        </li>

			  <?php if ($actype == 1): ?>
                        <!-- EFB -->
                        <li class="nav-item pEFB">
                            <a class="nav-link" href="<?php echo base_url('EFB/Directory'); ?>">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3h7a2 2 0 0 1 2 2v7a2 2 0 0 1 -2 2h-7m0 0H5a2 2 0 0 1 -2 -2v-7a2 2 0 0 1 2 -2h7m0 0v7m0 -7h7"/></svg>
                                </span>
                                <span class="nav-link-title">EFB</span>
                            </a>
                        </li>
						   <?php else: ?>
						
						 <!-- EFB -->
                        <li class="nav-item pEFB">
                            <a class="nav-link" href="<?php echo base_url('EFB/Directories'); ?>">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3h7a2 2 0 0 1 2 2v7a2 2 0 0 1 -2 2h-7m0 0H5a2 2 0 0 1 -2 -2v-7a2 2 0 0 1 2 -2h7m0 0v7m0 -7h7"/></svg>
                                </span>
                                <span class="nav-link-title">EFB</span>
                            </a>
                        </li>
   <?php endif; ?>
                        <!-- CASS / SMS -->
                        <?php if ($actype == 1): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo base_url('token/api?site=sms'); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3h7a2 2 0 0 1 2 2v7a2 2 0 0 1 -2 2h-7m0 0H5a2 2 0 0 1 -2 -2v-7a2 2 0 0 1 2 -2h7m0 0v7m0 -7h7"/></svg>
                                    </span>
                                    <span class="nav-link-title">eSMS</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo base_url('token/api?site=cass'); ?>">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3h7a2 2 0 0 1 2 2v7a2 2 0 0 1 -2 2h-7m0 0H5a2 2 0 0 1 -2 -2v-7a2 2 0 0 1 2 -2h7m0 0v7m0 -7h7"/></svg>
                                    </span>
                                    <span class="nav-link-title">eCASS</span>
                                </a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="https://part135sms.com/?opid=<?php echo $user['custid'] ?? ''; ?>" target="_blank">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 3h7a2 2 0 0 1 2 2v7a2 2 0 0 1 -2 2h-7m0 0H5a2 2 0 0 1 -2 -2v-7a2 2 0 0 1 2 -2h7m0 0v7m0 -7h7"/></svg>
                                    </span>
                                    <span class="nav-link-title">SMS</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <!-- Message Center -->
                        <li class="nav-item pEFB">
                            <a class="nav-link" href="<?php echo base_url('EFB/Message'); ?>">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-mail"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10" /><path d="M3 7l9 6l9 -6" /></svg>
                                </span>
                                <span class="nav-link-title">Message Center</span>
                            </a>
                        </li>

                        <!-- Admin -->
                        <li class="nav-item dropdown pHide">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" data-bs-auto-close="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-settings"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065" /><path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /></svg>
                                </span>
                                <span class="nav-link-title">Admin</span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="<?php echo base_url('OperatorAdmin/ManageCrewPosition'); ?>">Crew Position</a>
                                <a class="dropdown-item" href="<?php echo base_url('OperatorAdmin/Management'); ?>">Management</a>
                                <a class="dropdown-item" href="<?php echo base_url('OperatorAdmin/ManageLegType'); ?>">Leg Type</a>
                                <a class="dropdown-item" href="<?php echo base_url('OperatorAdmin/AlertSetup'); ?>">Alerts</a>
                                <a class="dropdown-item" href="<?php echo base_url('OperatorAdmin/LegalityLimits'); ?>">Part 135.267 Limits</a>
                                <a class="dropdown-item" href="<?php echo base_url('MyAccount/backup'); ?>">Backup</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </aside>
<script>
// Run immediately (before paint) to open the correct sidebar dropdown without flash
(function () {
    var currentPath = window.location.pathname.toLowerCase().replace(/\/+$/, '');
    var sidebar = document.querySelector('.navbar-vertical');
    if (!sidebar) return;
    sidebar.querySelectorAll('.nav-item.dropdown').forEach(function (navItem) {
        var links = navItem.querySelectorAll('.dropdown-menu .dropdown-item');
        for (var i = 0; i < links.length; i++) {
            var href = (links[i].getAttribute('href') || '').toLowerCase();
            if (!href || href === '#') continue;
            try {
                var linkPath = new URL(href, window.location.origin).pathname.toLowerCase().replace(/\/+$/, '');
                if (currentPath === linkPath) {
                    navItem.classList.add('show');
                    var toggle = navItem.querySelector('[data-bs-toggle="dropdown"]');
                    var menu = navItem.querySelector('.dropdown-menu');
                    if (toggle) toggle.setAttribute('aria-expanded', 'true');
                    if (menu) menu.classList.add('show');
                    links[i].classList.add('active');
                    break;
                }
            } catch(e) {}
        }
    });
})();
</script>