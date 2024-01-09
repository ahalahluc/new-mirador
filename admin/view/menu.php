            <div class="menu d-none d-sm-none d-md-flex" style="font-size: 1rem;">
                <a href="<?=BASE_ADMIN?>" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Dashboard')?$menuBackgroundColor:"";?>">Dashboard</a>
                <?php if ($userRole == 6) { ?>
                    <a href="<?=BASE_ADMIN?>UserSnapshot" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Snapshot')?$menuBackgroundColor:"";?>">Snapshot</a>
                <?php } else { ?>
                    <a href="<?=BASE_ADMIN?>Dispensers" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Dispensers')?$menuBackgroundColor:"";?>">Dispensers</a>
                    <a href="<?=BASE_ADMIN?>Events" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Events')?$menuBackgroundColor:"";?>">Events</a>
                    <a href="<?=BASE_ADMIN?>Staff" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Staff')?$menuBackgroundColor:"";?>">Staff</a>
                    <a href="<?=BASE_ADMIN?>OrganizationHierarchy" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Organizations')?$menuBackgroundColor:"";?>">Organizations</a>
                    <a href="<?=BASE_ADMIN?>Dispenser" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Management')?$menuBackgroundColor:"";?>">Management</a>
                    <?php if ($role == 'System Administrator') { ?>
                        <a href="<?=BASE_ADMIN?>Role" style="padding: 1rem; color: #0A286A; <?=($menuHighlight == 'Util')?$menuBackgroundColor:"";?>">Util</a>
                    <?php } ?>
                <?php } ?>
            </div>
