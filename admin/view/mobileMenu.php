                    <ul class="nav nav-pills ml-auto mt-auto mb-auto pl-3 d-md-none d-lg-none">
                        <li class="nav-item dropdown">
                            <span class="cursorPointer" data-toggle="dropdown" href="#" style="color: rgba(0,0,0,.5);">
                                <i class="fas fa-bars"></i>
                            </span>
                            <div class="dropdown-menu dropdown-menu-right" style="z-index: 100;">
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>" style="color: #0A286A; <?=($menuHighlight == 'Dashboard')?$menuBackgroundColor:"";?>">Dashboard</a>
                                <?php if ($userRole == 6) { ?>
                                    <a class="dropdown-item" href="<?=BASE_ADMIN?>UserSnapshot" style="color: #0A286A; <?=($menuHighlight == 'Snapshot')?$menuBackgroundColor:"";?>">Snapshot</a>
                                <?php } else { ?>
                                    <a class="dropdown-item" href="<?=BASE_ADMIN?>Dispensers" style="color: #0A286A; <?=($menuHighlight == 'Dispensers')?$menuBackgroundColor:"";?>">Dispensers</a>
                                    <a class="dropdown-item" href="<?=BASE_ADMIN?>Events" style="color: #0A286A; <?=($menuHighlight == 'Events')?$menuBackgroundColor:"";?>">Events</a>
                                    <a class="dropdown-item" href="<?=BASE_ADMIN?>Staff" style="color: #0A286A; <?=($menuHighlight == 'Staff')?$menuBackgroundColor:"";?>">Staff</a>
                                    <a class="dropdown-item" href="<?=BASE_ADMIN?>OrganizationHierarchy" style="color: #0A286A; <?=($menuHighlight == 'Organizations')?$menuBackgroundColor:"";?>">Organizations</a>
                                    <a class="dropdown-item" href="<?=BASE_ADMIN?>Dispenser" style="color: #0A286A; <?=($menuHighlight == 'Management')?$menuBackgroundColor:"";?>">Management</a>
                                    <?php if ($role == 'System Administrator') { ?>
                                        <a class="dropdown-item" href="<?=BASE_ADMIN?>Role" style="color: #0A286A; <?=($menuHighlight == 'Util')?$menuBackgroundColor:"";?>">Util</a>
                                    <?php } ?>
                                <?php } ?>
                            </div>
                        </li>
                    </ul>
