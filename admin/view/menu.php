            <?php
                $activeLink = "text-decoration: underline;";
            ?>
            <div class="menu d-none d-sm-none d-md-flex navbar navbar-expand p-0" style="font-size: 1rem;">
                <ul class="navbar-nav">
                    <li class="nav-item d-flex">
                        <a href="<?=BASE_ADMIN?>" style="padding: 1rem; <?=($menuHighlight == 'Dashboard')?$activeLink:"";?>">Dashboard</a>
                    </li>
                    <?php if ($userRole == 6) { ?>
                        <li class="nav-item d-flex">
                            <a href="<?=BASE_ADMIN?>UserSnapshot" style="padding: 1rem; <?=($menuHighlight == 'Snapshot')?$activeLink:"";?>">Snapshot</a>
                        </li>
                    <?php } else { ?>
                        <li class="nav-item d-flex dropdown dropdown-hover">
                            <a href="<?=BASE_ADMIN?>Dispensers" style="padding: 1rem; <?=($menuHighlight == 'Dispensers')?$activeLink:"";?>">Dispensers</a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown" style="margin-top: -0.5px; color: #0A286A; background-color: #E9F8F9;">
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserBatteryHistory">Dispenser Battery History</a>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserRollup">Dispenser Rollup</a>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>Sanitizations">Dispense Count</a>
                            </div>
                        </li>
                        <li class="nav-item d-flex dropdown dropdown-hover">
                            <a href="<?=BASE_ADMIN?>Events" style="padding: 1rem; <?=($menuHighlight == 'Events')?$activeLink:"";?>">Events</a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown" style="margin-top: -0.5px; color: #0A286A; background-color: #E9F8F9;">
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>CompliantEvents">Compliant Events</a>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>MissedOpportunities">Missed Opportunities</a>
                            </div>
                        </li>
                        <li class="nav-item d-flex dropdown dropdown-hover">
                            <a href="<?=BASE_ADMIN?>Staff" style="padding: 1rem; <?=($menuHighlight == 'Staff')?$activeLink:"";?>">Staff</a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown" style="margin-top: -0.5px; color: #0A286A; background-color: #E9F8F9;">
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>UnresponsiveUsers">Unresponsive Users</a>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>UserSnapshot">User Snapshot</a>
                            </div>
                        </li>
                        <li class="nav-item d-flex">
                            <a href="<?=BASE_ADMIN?>OrganizationHierarchy" style="padding: 1rem; <?=($menuHighlight == 'Organizations')?$activeLink:"";?>">Organizations</a>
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
