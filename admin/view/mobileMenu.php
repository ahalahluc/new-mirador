                    <?php
                        $activeLink = "text-decoration: underline;";
                    ?>
                    <div id="mobile-menu" class="nav nav-pills ml-auto mt-auto mb-auto pl-3 d-md-none d-lg-none">
                        <ul class="nav-item dropdown pl-0" style="list-style-type: none; display: contents;">
                            <li class="cursorPointer" data-toggle="dropdown" href="#" style="color: rgba(0,0,0,.5);" onclick="mobileMenu()">
                                <i class="fas fa-bars"></i>
                            </li>
                            <li style="z-index: 100;">
                                <ul class="p-0 dropdown-menu dropdown-menu-right" style="list-style-type: none;">
                                    <?php if ($_SESSION['moduleAccessLevel'] > 2) { ?>
                                        <li>
                                            <a class="dropdown-item" href="<?=BASE_ADMIN?>" style="<?=($menuHighlight == 'Dashboard')?$activeLink:"";?>">Dashboard</a>
                                        <li>
                                    <?php } ?>
                                    <?php if ($userRole == 6) { /* ?>
                                        <li>
                                            <a class="dropdown-item" href="<?=BASE_ADMIN?>UserTotalEvents" style="<?=($menuHighlight == 'UserTotalEvents')?$activeLink:"";?>">Event History</a>
                                        </li>
                                    <?php */ } else { ?>
                                        <?php if (in_array('Maintenance Monitoring', $_SESSION['moduleAccess'])) { ?>
                                            <li class="mobile-menu-li">
                                                <a class="dropdown-item" href="<?=BASE_ADMIN?>MaintenanceMonitoring" style="<?=($menuHighlight == 'MaintenanceMonitoring')?$activeLink:"";?>">Maintenance Monitoring</a>
                                                <ul class="submenu dropdown-menu dropdown-menu-left">
                                                    <li><a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserStatus">Dispenser Status</a></li>
                                                    <li><a class="dropdown-item" href="<?=BASE_ADMIN?>BatteryHistory">Dispenser Battery History</a></li>
                                                </ul>
                                            </li>
                                        <?php } ?>
                                        <?php if (in_array('Untagged Hygiene Events', $_SESSION['moduleAccess'])) { ?>
                                            <li class="mobile-menu-li">
                                                <a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserActivity" style="<?=($menuHighlight == 'DispenserActivity')?$activeLink:"";?>">Dispenser Activity</a>
                                                <ul class="submenu dropdown-menu dropdown-menu-left">
                                                    <li><a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserRollup">Dispenser Activity Rollup</a><li>
                                                    <li><a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserActivityHistory">Dispenser Activity History</a></li>
                                                </ul>
                                            </li>
                                        <?php } ?>
                                        <li class="mobile-menu-li">
                                            <?php if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) { ?>
                                                <a class="dropdown-item" href="<?=BASE_ADMIN?>StaffActivity" style="<?=($menuHighlight == 'StaffActivity')?$activeLink:"";?>">Staff Activity</a>
                                                <ul class="submenu dropdown-menu dropdown-menu-left">
                                                    <li><a class="dropdown-item" href="<?=BASE_ADMIN?>TagHistory">Tag History</a></li>
                                                    <?php if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) { ?>
                                                        <li><a class="dropdown-item" href="<?=BASE_ADMIN?>Staff">Staff Performance</a></li>
                                                        <li><a class="dropdown-item" href="<?=BASE_ADMIN?>UserSnapshot">User Snapshot</a></li>
                                                    <?php } ?>
                                                </ul>
                                            <?php } ?>
                                        </li>
                                        <li class="mobile-menu-li">
                                            <?php if (in_array('Maintenance Monitoring', $_SESSION['moduleAccess'])) { ?>
                                                <a class="dropdown-item" href="<?=BASE_ADMIN?>OrganizationHierarchy" style="<?=($menuHighlight == 'Organizations')?$activeLink:"";?>">Organization</a>
                                            <?php } ?>
                                            <?php if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess']) || in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) { ?>
                                                <ul class="submenu dropdown-menu dropdown-menu-left">
                                            <?php } ?>
                                                <?php if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) { ?>
                                                    <li><a class="dropdown-item" href="<?=BASE_ADMIN?>UnresponsiveUsers">Unresponsive Users</a></li>
                                                    <li><a class="dropdown-item" href="<?=BASE_ADMIN?>UnassignedTags">Unassigned Tags</a></li>
                                                <?php } ?>
                                                <?php if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) { ?>
                                                    <li><a class="dropdown-item" href="<?=BASE_ADMIN?>UserEntryReport">User Entry Report</a></li>
                                                <?php } ?>
                                            <?php if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess']) || in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) { ?>
                                                </ul>
                                            <?php } ?>
                                        </li>
                                        <?php if (in_array('Maintenance Monitoring', $_SESSION['moduleAccess'])) { ?>
                                            <li>
                                                <a class="dropdown-item" href="<?=BASE_ADMIN?>Dispenser" style="<?=($menuHighlight == 'Management')?$activeLink:"";?>">Management</a>
                                            </li>
                                        <?php } ?>
                                        <?php if ($role == 'System Administrator') { ?>
                                            <li>
                                                <a class="dropdown-item" href="<?=BASE_ADMIN?>Role" style="<?=($menuHighlight == 'Util')?$activeLink:"";?>">Util</a>
                                            </li>
                                        <?php } ?>
                                    <?php } ?>
                                </ul>
                            </li>
                        </ul>
                    </div>
