            <?php
                $activeLink = "text-decoration: underline;";
            ?>
            <div class="menu d-none d-sm-none d-md-flex navbar navbar-expand p-0" style="font-size: 1rem;">
                <ul class="navbar-nav">
                    <li class="nav-item d-flex">
                        <a href="<?=BASE_ADMIN?>" style="padding: 1rem; <?=($menuHighlight == 'Dashboard')?$activeLink:"";?>">Dashboard</a>
                    </li>
                    <?php if ($userRole == 6) { /* ?>
                        <li class="nav-item d-flex">
                            <a href="<?=BASE_ADMIN?>UserTotalEvents" style="padding: 1rem; <?=($menuHighlight == 'UserTotalEvents')?$activeLink:"";?>">Event History</a>
                        </li>
                    <?php */ } else { ?>
                        <li class="nav-item d-flex dropdown dropdown-hover">
                            <a href="<?=BASE_ADMIN?>Dispensers" style="padding: 1rem; <?=($menuHighlight == 'Dispensers')?$activeLink:"";?>">Dispensers</a>
                            <div class="dropdown-menu dropdown-menu-lg" aria-labelledby="navbarDropdown" style="margin-top: -2px;">
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserStatus">Dispenser Status</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>BatteryHistory">Dispenser Battery History</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserRollup">Dispenser Activity Rollup</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>Sanitizations">Dispenser Activity History</a>
                            </div>
                        </li>
                        <li class="nav-item d-flex dropdown dropdown-hover">
                            <a href="<?=BASE_ADMIN?>Events" style="padding: 1rem; <?=($menuHighlight == 'Events')?$activeLink:"";?>">Compliance</a>
                            <div class="dropdown-menu dropdown-menu-lg" aria-labelledby="navbarDropdown" style="margin-top: -2px;">
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>TagHistory">Tag History</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>CompliantEvents">Compliant Events</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>MissedOpportunities">Missed Opportunities</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>Staff">Staff Performance</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>UserSnapshot">User Snapshot</a>
                            </div>
                        </li>
                        <li class="nav-item d-flex dropdown dropdown-hover">
                            <a href="<?=BASE_ADMIN?>OrganizationHierarchy" style="padding: 1rem; <?=($menuHighlight == 'Organizations')?$activeLink:"";?>">Organization</a>
                            <div class="dropdown-menu dropdown-menu-lg" aria-labelledby="navbarDropdown" style="margin-top: -2px;">
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>UnresponsiveUsers">Unresponsive Users</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>UserEntryReport">User Entry Report</a>
                            </div>
                        </li>
                        <li class="nav-item d-flex">
                            <a href="<?=BASE_ADMIN?>Dispenser" style="padding: 1rem; <?=($menuHighlight == 'Management')?$activeLink:"";?>">Management</a>
                        </li>
                        <?php if ($role == 'System Administrator') { ?>
                            <li class="nav-item d-flex">
                                <a href="<?=BASE_ADMIN?>Role" style="padding: 1rem; <?=($menuHighlight == 'Util')?$activeLink:"";?>">Util</a>
                            </li>
                        <?php } ?>
                    <?php } ?>
                </ul>
            </div>
