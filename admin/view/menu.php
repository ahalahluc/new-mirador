            <div class="menu d-none d-sm-none d-md-flex navbar navbar-expand p-0" style="font-size: 1rem;">
                <ul class="navbar-nav">
                    <li class="nav-item d-flex">
                        <a href="<?=BASE_ADMIN?>" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Dashboard')?$menuBackgroundColor:"";?>">Dashboard</a>
                    </li>
                    <?php if ($userRole == 6) { ?>
                        <li class="nav-item d-flex">
                            <a href="<?=BASE_ADMIN?>UserSnapshot" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Snapshot')?$menuBackgroundColor:"";?>">Snapshot</a>
                        </li>
                    <?php } else { ?>
                        <li class="nav-item d-flex dropdown dropdown-hover">
                            <a href="<?=BASE_ADMIN?>Dispensers" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Dispensers')?$menuBackgroundColor:"";?>">Dispensers</a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown" style="margin-top: -0.5px; color: #0A286A; background-color: #E9F8F9;">
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserBatteryHistory">Dispenser Battery History</a>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>DispenserRollup">Dispenser Rollup</a>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>Sanitizations">Dispense Count</a>
                            </div>
                        </li>
                        <li class="nav-item d-flex dropdown dropdown-hover">
                            <a href="<?=BASE_ADMIN?>Events" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Events')?$menuBackgroundColor:"";?>">Events</a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown" style="margin-top: -0.5px; color: #0A286A; background-color: #E9F8F9;">
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>CompliantEvents">Compliant Events</a>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>MissedOpportunities">Missed Opportunities</a>
                            </div>
                        </li>
                        <li class="nav-item d-flex dropdown dropdown-hover">
                            <a href="<?=BASE_ADMIN?>Staff" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Staff')?$menuBackgroundColor:"";?>">Staff</a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown" style="margin-top: -0.5px; color: #0A286A; background-color: #E9F8F9;">
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>UnresponsiveUsers">Unresponsive Users</a>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>UserSnapshot">User Snapshot</a>
                            </div>
                        </li>
                        <li class="nav-item d-flex">
                            <a href="<?=BASE_ADMIN?>OrganizationHierarchy" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Organizations')?$menuBackgroundColor:"";?>">Organizations</a>
                        </li>
                        <li class="nav-item d-flex">
                            <a href="<?=BASE_ADMIN?>Dispenser" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Management')?$menuBackgroundColor:"";?>">Management</a>
                        </li>
                        <?php if ($role == 'System Administrator') { ?>
                            <li class="nav-item d-flex">
                                <a href="<?=BASE_ADMIN?>Role" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Util')?$menuBackgroundColor:"";?>">Util</a>
                            </li>
                        <?php } ?>
                    <?php } ?>
                </ul>
            </div>
