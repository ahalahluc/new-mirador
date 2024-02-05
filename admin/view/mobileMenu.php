                    <div class="nav nav-pills ml-auto mt-auto mb-auto pl-3 d-md-none d-lg-none">
                        <ul class="nav-item dropdown pl-0" style="list-style-type: none; display: contents;">
                            <li class="cursorPointer" data-toggle="dropdown" href="#" style="color: rgba(0,0,0,.5);">
                                <i class="fas fa-bars"></i>
                            </li>
                            <li style="z-index: 100;">
                                <ul class="p-0 dropdown-menu dropdown-menu-right" style="list-style-type: none;">
                                    <li>
                                        <a class="dropdown-item" href="<?=BASE_ADMIN?>" style="color: #0A286A; <?=($menuHighlight == 'Dashboard')?$menuBackgroundColor:"";?>">Dashboard</a>
                                    <li>
                                    <?php if ($userRole == 6) { ?>
                                        <li>
                                            <a class="dropdown-item" href="<?=BASE_ADMIN?>UserSnapshot" style="color: #0A286A; <?=($menuHighlight == 'Snapshot')?$menuBackgroundColor:"";?>">Snapshot</a>
                                        </li>
                                    <?php } else { ?>
                                        <li>
                                            <a class="dropdown-item" href="<?=BASE_ADMIN?>Dispensers" style="color: #0A286A; <?=($menuHighlight == 'Dispensers')?$menuBackgroundColor:"";?>">Dispensers</a>
                                            <ul class="submenu dropdown-menu dropdown-menu-left">
                                                <li><a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserBatteryHistory">Dispenser Battery History</a></li>
                                                <li><a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserRollup">Dispenser Rollup</a><li>
                                                <li><a class="dropdown-item" href="<?=BASE_ADMIN?>Sanitizations">Dispense Count</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?=BASE_ADMIN?>Events" style="color: #0A286A; <?=($menuHighlight == 'Events')?$menuBackgroundColor:"";?>">Events</a>
                                            <ul class="submenu dropdown-menu dropdown-menu-left">
                                                <li><a class="dropdown-item" href="<?=BASE_ADMIN?>CompliantEvents">Compliant Events</a></li>
                                                <li><a class="dropdown-item" href="<?=BASE_ADMIN?>MissedOpportunities">Missed Opportunities</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?=BASE_ADMIN?>Staff" style="color: #0A286A; <?=($menuHighlight == 'Staff')?$menuBackgroundColor:"";?>">Staff</a>
                                            <ul class="submenu dropdown-menu dropdown-menu-left">
                                                <li><a class="dropdown-item" href="<?=BASE_ADMIN?>UnresponsiveUsers">Unresponsive Users</a></li>
                                                <li><a class="dropdown-item" href="<?=BASE_ADMIN?>UserSnapshot">User Snapshot</a></li>
                                            </ul>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?=BASE_ADMIN?>OrganizationHierarchy" style="color: #0A286A; <?=($menuHighlight == 'Organizations')?$menuBackgroundColor:"";?>">Organizations</a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?=BASE_ADMIN?>Dispenser" style="color: #0A286A; <?=($menuHighlight == 'Management')?$menuBackgroundColor:"";?>">Management</a>
                                        </li>
                                        <?php if ($role == 'System Administrator') { ?>
                                            <li>
                                                <a class="dropdown-item" href="<?=BASE_ADMIN?>Role" style="color: #0A286A; <?=($menuHighlight == 'Util')?$menuBackgroundColor:"";?>">Util</a>
                                            </li>
                                        <?php } ?>
                                    <?php } ?>
                                </ul>
                            </li>
                        </ul>
                    </div>
