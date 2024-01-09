<!--Header BEGIN-->
<?php
$currSection = null;
$role = (!empty($_SESSION['role'])?$_SESSION['role']:"");

$sideBarMenuArray = array(
    'Dispensers'=>array('DispenserStatus'=>'Dispenser Status', 'DispenserBatteryHistory'=>'Dispenser Battery History', 'Sanitizations'=>'Dispense Count', 'DispenserRollup'=>'Dispenser Rollup'),
    'Events'=>array('CompliantEvents'=>'Compliant Events', 'MissedOpportunities'=>'Missed Opportunities', 'TagHistory'=>'Event History'),
    'Staff'=>array('UnresponsiveUsers'=>'Unresponsive Users', 'StaffPerformance'=>'Staff Performance', 'UserSnapshot'=>'User Snapshot'),
    'Management'=>array('Dispenser'=>'Dispensers', 'DispenserGroup'=>'Dispenser Groups', 'Tag'=>'Tags', 'User'=>'Users', 'WifiSetting'=>'Wi-Fi Settings'),
    'Util'=>array('Role'=>'Role', 'Permission'=>'Permission', 'RolePermission'=>'Role Permission', 'DispenserTagActivity'=>'Dispenser Tag Activity', 'DispenserDetail'=>'Dispenser Detail', 'DispenserHistory'=>'Dispenser History'),
    'MiradorAdmin'=>array('Firmware'=>'OTA Firmware', 'Organization'=>'Organizations', 'Department'=>'Departments', 'DispenserModel'=>'Dispenser Models',
    'OrganizationType'=>'Organization Types', 'UserType'=>'User Types', 'Product'=>'Product Types', 'DispenserConfiguration'=>'Room Type Configurations',
    'ApiLog'=>'API Logs', 'DispenserOfflineHistory'=>'Dispenser Offline History', 'AdminLog'=>'Audit Trail')
);

$userRole = $_SESSION['roleId'];
$menuHighlight = 'Dashboard';
if ($type == 'OrganizationHierarchy') {
    $menuHighlight = 'Organizations';
} else if ($type == 'UserSnapshot') {
    if ($userRole == 6) {
        $menuHighlight = 'Snapshot';
    } else {
        $menuHighlight = 'Staff';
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
?>
<!DOCTYPE html>
<html>
    <?php include 'htmlHeader.php'; ?>
    <body class="layout-top-nav bg-color-white">
        <div class="wrapper" style="padding: 1rem;">
            <nav class="main-header navbar navbar-white navbar-light" style="border: unset; padding: 0; margin-bottom: 1rem; margin-left: 0;">
                <!-- Left navbar links -->
                <div class="col-9 col-sm-9 col-md-9 col-lg-9 col-xl-3 p-0 d-flex">
                    <a href="<?=BASE_ADMIN?>">
                        <img src="<?=IMAGEURL?>logo.png" alt="Mirador Logo" class="brand-image" style="margin: 0; height: 40px;">
                    </a>
                    <span class="d-flex">
                        <div class="form-inline ml-3">
                            <div class="input-group input-group-sm">
                                <input class="form-control form-control-navbar bg-color-white" type="search" placeholder="Search" aria-label="Search" onkeyup="advSearch(this.value)">
                                <div class="input-group-append">
                                    <button class="btn btn-navbar" type="submit" style="background: white;">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </span>
                </div>

                <!-- Right navbar links -->
                <div class="row col-xl-9 p-0 right-header d-none d-sm-none d-md-none d-lg-none d-xl-flex">
                    <span class="color-dark-grey" style="margin: auto 1rem auto 0;">
                        <b>Time is displayed in UTC</b>
                    </span>
                    <?php
                    if (!empty($_SESSION['userRoleId']) && $_SESSION['userRoleId'] < 3) {
                        $userList = User::getOrganizationAdminUserList($_SESSION['user']->id);
                    ?>
                        <span class="nav-item dropdown mr-2">
                            <select name="organizationUser" id="organizationUser" class="form-control" onchange="changeUserRole('organizationUser')" tabindex="-1" aria-hidden="true">
                                <option value="">---- Change User Role ----</option>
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
                        <a href="https://medguardtechnologies.atlassian.net/servicedesk/customer/portal/1/article/44400843" class="dropdown-item" style="padding: 0 .25rem;" target="_blank">
                            <i class="fa fa-question" aria-hidden="true" style="color: darkgray; font-size: 1.7rem;"></i>
                        </a>
                    </span>
                    <?php if (!empty($userRole) && $userRole < 3) { ?>
                        <span class="nav-item dropdown my-auto">
                            <a href="<?=BASE_ADMIN?>Firmware" class="dropdown-item" style="padding: 0 .25rem;">
                                <i class="fa fa-cog" aria-hidden="true" style="color: darkgray; font-size: 1.5rem;"></i>
                            </a>
                        </span>
                    <?php } ?>
                    <?php if (!empty($userRole) && $userRole < 6) { ?>
                        <span class="nav-item dropdown my-auto">
                            <a href="<?=BASE_ADMIN?>Email" class="iconClass dropdown-item" style="padding: 0 .25rem;">
                                <i class="fa fa-bell" aria-hidden="true" style="color: darkgray; font-size: 1.35rem;"></i>
                                <?php if (isset($_SESSION['emailNotificationUnRead']) && $_SESSION['emailNotificationUnRead']>0) {
                                    echo '<span class="badge rounded-pill badge-notification bg-danger">'.$_SESSION['emailNotificationUnRead'].'</span>';
                                } ?>
                            </a>
                        </span>
                    <?php } ?>
                    <span class="nav-item dropdown my-auto">
                        <a class="dropdown-item" data-toggle="dropdown" href="#" style="padding: 0 .25rem;">
                            <?php if (!empty($_SESSION['user']->profileImage) && file_exists(PROFILE_IMAGES.$_SESSION['user']->profileImage)) {
                                echo '<img src="'.PROFILE_IMAGES_URL.$_SESSION['user']->profileImage.'?'.rand(1000, 9999).'" width="30" height="30">';
                            } else {
                                echo '<img src="'.PROFILE_IMAGES_URL.'default.png" width="30" height="30">';
                            } ?>
                        </a>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right" style="margin-top: 0.5rem;">
                            <a href="<?=BASE_ADMIN?>UserProfile/<?=$_SESSION['userId']?>" class="dropdown-item">
                                <i class="fa fa-external-link mr-2"></i> Profile Settings
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="<?=BASE_ADMIN?>logout" class="dropdown-item">
                                <i class="fa fa-sign-out mr-2"></i> Logout
                            </a>
                        </div>
                    </span>
                </div>
                <div class="d-flex d-sm-flex d-md-flex d-lg-flex d-xl-none">
                    <ul class="nav nav-pills ml-auto">
                        <li class="nav-item dropdown">
                            <a data-toggle="dropdown" href="#">
                                <i class="fa fa-cog" aria-hidden="true" style="color: darkgray; font-size: 1.5rem;"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" style="">
                                <a class="dropdown-item cursorPointer">Time is displayed in UTC</a>
                                <?php if (!empty($_SESSION['userRoleId']) && $_SESSION['userRoleId'] < 3) { ?>
                                    <a class="dropdown-item cursorPointer" data-toggle="modal" data-target="#modal-user-role">User Role</a>
                                <?php } ?>
                                <a class="dropdown-item" href="https://learn.miradorhealth.com/" target="_blank">Help</a>
                                <?php if (!empty($userRole) && $userRole < 3) { ?>
                                    <a class="dropdown-item" href="<?=BASE_ADMIN?>Firmware">Management</a>
                                <?php } ?>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>Email">Notifications</a>
                                <a class="dropdown-item" href="<?=BASE_ADMIN?>UserProfile/<?=$_SESSION['userId']?>">Profile</a>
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
                            <h4 class="modal-title">User Role</h4>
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
