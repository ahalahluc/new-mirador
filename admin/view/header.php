<!--Header BEGIN-->
<?php
$currSection = null;
$role = (!empty($_SESSION['role'])?$_SESSION['role']:"");
$superAdminSettingsRoleIds = array(1=>'Firmware', 2=>'Firmware', 7=>'Organization');
$superAdminMirroring = array(1, 2, 7);
$userList = array();

$sideBarMenuArray = array(
    'Management'=>array('Dispenser'=>array('label'=>'Dispensers', 'accesslevel'=>'Maintenance Monitoring'),
        'DispenserGroup'=>array('label'=>'Dispenser Groups', 'accesslevel'=>'Maintenance Monitoring'), 'Tag'=>array('label'=>'Tags', 'accesslevel'=>'Tagged Hygiene Event Identification'),
        'User'=>array('label'=>'Users', 'accesslevel'=>'Tagged Hygiene Event Identification'), 'WifiSetting'=>array('label'=>'Wi-Fi Settings', 'accesslevel'=>'Maintenance Monitoring')),
    'Util'=>array('Role'=>'Role', 'Permission'=>'Permission', 'RolePermission'=>'Role Permission', 'DispenserTagActivity'=>'Dispenser Tag Activity', 'DispenserDetail'=>'Dispenser Detail', 'DispenserHistory'=>'Dispenser History'),
    'MiradorAdmin'=>array('Firmware'=>'OTA Firmware', 'Organization'=>'Organizations', 'Department'=>'Departments', 'DispenserModel'=>'Hardware Models', 'LiquidThreshold'=>'Liquid Threshold',
    'OrganizationType'=>'Organization Types', 'UserType'=>'User Types', 'Product'=>'Product Types', 'DispenserConfiguration'=>'Room Type Configurations',
    'HardwareConfiguration'=>'Hardware Configuration', 'ModuleAccess'=>'Access Levels', 'ApiLog'=>'API Logs', 'DispenserOfflineHistory'=>'Dispenser Offline History',
    'AdminLog'=>'Audit Trail')
);

$hightlightMenu = array('MaintenanceMonitoring'=>'MaintenanceMonitoring', 'DispenserStatus'=>'MaintenanceMonitoring', 'BatteryHistory'=>'MaintenanceMonitoring',
    'DispenserActivity'=>'DispenserActivity', 'DispenserActivityHistory'=>'DispenserActivity', 'DispenserRollup'=>'DispenserActivity', 'StaffActivity'=>'StaffActivity',
    'TagHistory'=>'StaffActivity', 'CompliantEvents'=>'StaffActivity', 'MissedOpportunities'=>'StaffActivity', 'Staff'=>'StaffActivity',
    'OrganizationHierarchy'=>'Organizations', 'UnresponsiveUsers'=>'Organizations', 'UserTotalEvents'=>'UserTotalEvents', 'UserEntryReport'=>'Organizations');

$userRole = $_SESSION['roleId'];
$menuHighlight = 'Dashboard';
if (array_key_exists($type, $hightlightMenu)) {
    $menuHighlight = $hightlightMenu[$type];
} else if ($type == 'UserSnapshot') {
    if ($userRole == 6) {
        $menuHighlight = 'Snapshot';
    } else {
        $menuHighlight = 'StaffActivity';
    }
}
$menuBackgroundColor = 'background-color: #E9F8F9;';

if ($userRole != 6) {
    foreach ($sideBarMenuArray as $menukey=>$menuArr) {
        if (array_key_exists($type, $menuArr) || $type == $menukey) {
            $menuHighlight = $menukey;
            break;
        }
    }
}
$logoRedirect = BASE_ADMIN;
if ($_SESSION['moduleAccessLevel'] <= 2 && $userRole != 6) {
    $logoRedirect = BASE_ADMIN.'MaintenanceMonitoring';
}
?>
<!DOCTYPE html>
<html>
    <?php include 'htmlHeader.php'; ?>
    <body class="layout-top-nav bg-color-white">
        <div class="wrapper" style="padding: 1rem;">
            <nav class="main-header navbar">
                <!-- Left navbar links -->
                <div class="col-9 col-sm-9 col-md-9 col-lg-9 col-xl-3 p-0 d-flex">
                    <a href="<?=$logoRedirect?>">
                        <img src="<?=$logoUrl?>" alt="Mirador Logo" class="brand-image" style="margin: 0; height: 40px;">
                    </a>
                    <span class="d-flex">
                        <div class="form-inline ml-3">
                            <div class="input-group input-group-sm">
                                <input class="form-control" type="search" placeholder="Search" aria-label="Search" onkeyup="advSearch(this.value)">
                                <div class="input-group-append">
                                    <button class="btn btn-navbar search-btn" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </span>
                </div>

                <!-- Right navbar links -->
                <div class="row col-xl-9 p-0 right-header d-none d-xl-flex m-0">
                    <span class="color-dark-grey" style="margin: auto 1rem auto 0;">
                        <b>Time is displayed in UTC</b>
                    </span>
                    <?php
                    if (!empty($_SESSION['userRoleId']) && in_array($_SESSION['userRoleId'], $superAdminMirroring)) {
                        $userList = User::getOrganizationAdminUserList($_SESSION['user']->id, $_SESSION['loginUserOrganizationIdList'], $_SESSION['userRoleId']);
                    ?>
                        <span class="nav-item dropdown mr-2">
                            <select name="organizationUser" id="organizationUser" class="form-control" onchange="changeUserRole('organizationUser')" tabindex="-1" aria-hidden="true" placeholdername="User Role">
                                <option></option>
                                <?php foreach ($userList as $key=>$value) {
                                    $selected = "";
                                    if ($key == $_SESSION['userId']) {
                                        $selected = 'selected';
                                    }
                                    echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
                                } ?>
                            </select>
                        </span>
                    <?php } ?>
                    <span class="nav-item dropdown my-auto">
                        <a href="https://miradorhealth.odoo.com/" class="dropdown-item nav-icons" style="padding: 0 .25rem;" target="_blank">
                            <i class="fa fa-question nav-icon" aria-hidden="true" style="font-size: 1.7rem;"></i>
                        </a>
                    </span>
                    <?php if (!empty($userRole) && array_key_exists($userRole, $superAdminSettingsRoleIds)) { ?>
                        <span class="nav-item dropdown my-auto">
                            <a href="<?=BASE_ADMIN.$superAdminSettingsRoleIds[$userRole]?>" class="dropdown-item nav-icons" style="padding: 0 .25rem;">
                                <i class="fa fa-cog nav-icon" aria-hidden="true" style="font-size: 1.5rem;"></i>
                            </a>
                        </span>
                    <?php } ?>
                    <?php if (!empty($userRole) && AuthenticationController::userHasPermission($_SESSION['user'], 'Email', 'GET')) { ?>
                        <span class="nav-item dropdown my-auto">
                            <a href="<?=BASE_ADMIN?>Email" class="iconClass dropdown-item nav-icons" style="padding: 0 .25rem;">
                                <i class="fa fa-bell nav-icon" aria-hidden="true" style="font-size: 1.35rem;"></i>
                                <?php if (isset($_SESSION['emailNotificationUnRead']) && $_SESSION['emailNotificationUnRead']>0) {
                                    echo '<span class="badge rounded-pill badge-notification bg-danger">'.$_SESSION['emailNotificationUnRead'].'</span>';
                                } ?>
                            </a>
                        </span>
                    <?php } ?>
                    <span class="nav-item dropdown my-auto">
                        <a class="dropdown-item nav-icons" data-toggle="dropdown" href="#" style="padding: 0 .25rem;">
                            <?php if (!empty($_SESSION['user']->profileImage) && file_exists(PROFILE_IMAGES.$_SESSION['user']->profileImage)) {
                                echo '<img src="'.PROFILE_IMAGES_URL.$_SESSION['user']->profileImage.'?'.rand(1000, 9999).'" width="30" height="30">';
                            } else {
                                echo '<img src="'.PROFILE_IMAGES_URL.'default.png" width="30" height="30">';
                            } ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="margin-top: 0.5rem;">
                            <a href="<?=BASE_ADMIN?>UserProfile/<?=$_SESSION['userId']?>" class="dropdown-item">
                                <i class="fa fa-external-link mr-2 btn"></i> Profile Settings
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="javascript:changeTheme('light')" class="dropdown-item">
                                <i class="fa fa-circle mr-2 btn" style="background-color:#CBEEF1;color:#CBEEF1;"></i> Light (Default) Theme
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="javascript:changeTheme('bright')" class="dropdown-item">
                                <i class="fa fa-circle mr-2 btn" style="background-color:#25B9C0;;color:#25B9C0;"></i> Bright Theme
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="javascript:changeTheme('dark')" class="dropdown-item btn">
                                <i class="fa fa-circle mr-2 btn" style="background-color:#441B3D;;color:#441B3D;"></i> Dark Theme
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="<?=BASE_ADMIN?>logout" class="dropdown-item">
                                <i class="fa fa-sign-out mr-2 btn"></i> Logout
                            </a>
                        </div>
                    </span>
                </div>
                <div class="d-flex d-xl-none">
                    <ul class="nav nav-pills ml-auto">
                        <li class="nav-item dropdown my-auto">
                            <a data-toggle="dropdown" href="#">
                                <i class="fa fa-cog" aria-hidden="true" style="color: darkgray; font-size: 1.5rem;"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" style="">
                                <a class="dropdown-item cursorPointer">Time is displayed in UTC</a>
                                <?php if (!empty($_SESSION['userRoleId']) && in_array($_SESSION['userRoleId'], $superAdminMirroring)) { ?>
                                    <a class="dropdown-item cursorPointer" data-toggle="modal" data-target="#modal-user-role">Super-Admin Mirroring</a>
                                <?php } ?>
                                <?php if (!empty($userRole) && !empty($userRole) && array_key_exists($userRole, $superAdminSettingsRoleIds)) { ?>
                                    <a class="dropdown-item" href="<?=BASE_ADMIN.$superAdminSettingsRoleIds[$userRole]?>">Super-Admin Settings</a>
                                <?php } ?>
                                <a class="dropdown-item" href="https://miradorhealth.odoo.com/" target="_blank">Help</a>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>Email">Notifications</a>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>UserProfile/<?=$_SESSION['userId']?>">Profile</a>
                                <a href="javascript:changeTheme('light')" class="dropdown-item">
                                    <i class="fa fa-circle mr-2" style="color:#CBEEF1;"></i> Light (Default) Theme
                                </a>
                                <a href="javascript:changeTheme('bright')" class="dropdown-item">
                                    <i class="fa fa-circle mr-2" style="color:#25B9C0;"></i> Bright Theme
                                </a>
                                <a href="javascript:changeTheme('dark')" class="dropdown-item btn">
                                    <i class="fa fa-circle mr-2" style="color:#441B3D;"></i> Dark Theme
                                </a>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>logout">Logout</a>
                            </div>
                        </li>
                    </ul>

                    <?php include "mobileMenu.php"; ?>
                </div>
            </nav>

            <div class="modal fade" id="modal-user-role" aria-hidden="true" style="display: none;">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title">Super-Admin Mirroring</h4>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>

                        <div class="modal-body">
                            <select name="organizationUser_mobile" id="organizationUser_mobile" class="form-control">
                                <option value="">---- Change User Role ----</option>
                                <?php foreach ($userList as $key=>$value) {
                                    $selected = "";
                                    if ($key == $_SESSION['userId']) {
                                        $selected = 'selected';
                                    }
                                    echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
                                } ?>
                            </select>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" onclick="changeUserRole('organizationUser_mobile')">Save changes</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card card-body" id="related-search-result" style=""></div>

            <?php
            include "menu.php";
            if ($_SESSION['displaySidebarMenu'] && $type != 'UserSnapshot') {
                $user = $this->getUser();
                include "sidebarMenu.php";
            }
            ?>
