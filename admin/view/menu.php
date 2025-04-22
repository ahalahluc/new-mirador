            <?php
                $activeLink = "text-decoration: underline;";
            ?>
            <div class="menu d-none d-sm-none d-md-flex navbar navbar-expand p-0" style="font-size: 1rem;">
                <ul class="navbar-nav">
                    <?php if ($_SESSION['moduleAccessLevel'] > 3) { ?>
                        <li class="nav-item d-flex">
                            <a href="<?=BASE_ADMIN?>" style="padding: 1rem; <?=($menuHighlight == 'Dashboard')?$activeLink:"";?>">Dashboard</a>
                        </li>
                    <?php } ?>
                    <?php if ($userRole == 6) { /* ?>
                        <li class="nav-item d-flex">
                            <a href="<?=BASE_ADMIN?>UserTotalEvents" style="padding: 1rem; <?=($menuHighlight == 'UserTotalEvents')?$activeLink:"";?>">Event History</a>
                        </li>
                    <?php */ } else { ?>
                        <?php if (in_array('Maintenance Monitoring', $_SESSION['moduleAccess'])) { ?>
                            <li class="nav-item d-flex dropdown dropdown-hover">
                                <a href="<?=BASE_ADMIN?>MaintenanceMonitoring" style="padding: 1rem; <?=($menuHighlight == 'MaintenanceMonitoring')?$activeLink:"";?>">Maintenance Monitoring</a>
                                <div class="dropdown-menu dropdown-menu-lg" aria-labelledby="navbarDropdown" style="margin-top: -2px;">
                                    <a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserStatus">Dispenser Status</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="<?=BASE_ADMIN?>BatteryHistory">Dispenser Battery History</a>
                                </div>
                            </li>
                        <?php } ?>
                        <?php if (in_array('Untagged Hygiene Events', $_SESSION['moduleAccess'])) { ?>
                            <li class="nav-item d-flex dropdown dropdown-hover">
                                <a href="<?=BASE_ADMIN?>DispenserActivity" style="padding: 1rem; <?=($menuHighlight == 'DispenserActivity')?$activeLink:"";?>">Dispenser Activity</a>
                                <div class="dropdown-menu dropdown-menu-lg" aria-labelledby="navbarDropdown" style="margin-top: -2px;">
                                    <a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserRollup">Dispenser Activity Rollup</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserActivityHistory">Dispenser Activity History</a>
                                </div>
                            </li>
                        <?php } ?>
                        <li class="nav-item d-flex dropdown dropdown-hover">
                            <?php if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) { ?>
                                <a href="<?=BASE_ADMIN?>StaffActivity" style="padding: 1rem; <?=($menuHighlight == 'StaffActivity')?$activeLink:"";?>">Staff Activity</a>
                                <div class="dropdown-menu dropdown-menu-lg" aria-labelledby="navbarDropdown" style="margin-top: -2px;">
                                    <a class="dropdown-item" href="<?=BASE_ADMIN?>TagHistory">Tag History</a>
                                    <?php if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) { ?>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="<?=BASE_ADMIN?>Staff">Staff Performance</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="<?=BASE_ADMIN?>UserSnapshot">User Snapshot</a>
                                    <?php } ?>
                                </div>
                            <?php } ?>
                        </li>
                        <li class="nav-item d-flex dropdown dropdown-hover">
                            <?php if (in_array('Maintenance Monitoring', $_SESSION['moduleAccess'])) { ?>
                                <a href="<?=BASE_ADMIN?>OrganizationHierarchy" style="padding: 1rem; <?=($menuHighlight == 'Organizations')?$activeLink:"";?>">Organization</a>
                            <?php } ?>
                            <?php if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess']) || in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) { ?>
                                <div class="dropdown-menu dropdown-menu-lg" aria-labelledby="navbarDropdown" style="margin-top: -2px;">
                            <?php } ?>
                                    <?php if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) { ?>
                                        <a class="dropdown-item" href="<?=BASE_ADMIN?>UnresponsiveUsers">Unresponsive Users</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="<?=BASE_ADMIN?>UnassignedTags">Unassigned Tags</a>
                                    <?php } ?>
                                    <?php if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) { ?>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="<?=BASE_ADMIN?>UserEntryReport">User Entry Report</a>
                                    <?php } ?>
                            <?php if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess']) || in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) { ?>
                                </div>
                            <?php } ?>
                        </li>
                        <?php if (in_array('Maintenance Monitoring', $_SESSION['moduleAccess'])) { ?>
                            <li class="nav-item d-flex">
                                <a href="<?=BASE_ADMIN?>Dispenser" style="padding: 1rem; <?=($menuHighlight == 'Management')?$activeLink:"";?>">Management</a>
                            </li>
                        <?php } ?>
                        <?php if ($role == 'System Administrator') { ?>
                            <li class="nav-item d-flex">
                                <a href="<?=BASE_ADMIN?>Role" style="padding: 1rem; <?=($menuHighlight == 'Util')?$activeLink:"";?>">Util</a>
                            </li>
                        <?php } ?>
                    <?php } ?>
                </ul>
            </div>
