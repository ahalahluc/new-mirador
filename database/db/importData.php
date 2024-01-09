<?php
define('DB_USERNAME', '');
define('DB_PASSWORD', '');
define('DB_HOST', '');
define('OLD_DB_NAME', '');
define('CURRENT_DB_NAME', '');
define('NEW_DB_NAME', '');

$oldConn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, OLD_DB_NAME);
$currentConn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, CURRENT_DB_NAME);
$newConn = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, NEW_DB_NAME);

$organizationType = $organization = $department = $product = $userType = $adminUser = $staffUser = $dispenserConfig = array();
$dispenser = $firmware = $tag = $notAddedApiLogs = $staffUserActivity = array();

$dispenserStatus = array("approved"=>"Approved", "approval_pending"=>"Approval Pending", "provisioned"=>"Provisioned", "in_active"=>"Inactive");
$tagStatus = array('active'=>'Active', 'in_active'=>'Inactive');
$orderStatus = array('NEW'=>0, 'PROCESSING'=>1, 'SHIPPED'=>2, 'DONE'=>3, 'CANCELLED'=>4);
$dispenserHistoryStatus = array('offline'=>0, 'online'=>1);
$dispenserBatteryStatus = array('critical'=>0, 'low'=>1, 'good'=>2);

echo " ============================organization_type======================".PHP_EOL;
$organizationTypeQry = "select * from organization_type";
$organizationTypeRes = $oldConn->query($organizationTypeQry);
while ($organizationTypeRec = $organizationTypeRes->fetch_assoc()) {
    $insertOrganizationType = 'insert into organization_type set name="'.$organizationTypeRec['name'].'", ';
    $insertOrganizationType .= 'description="'.$organizationTypeRec['description'].'"';
    echo $insertOrganizationType.PHP_EOL;
    $insertOrganizationTypeRes = $newConn->query($insertOrganizationType);
    $organizationType[$organizationTypeRec['id']] = $newConn->insert_id;
}

echo " ============================organization======================".PHP_EOL;
$baseOrganizationQry = $oldConn->query("select * from organization where parent_id=0");
while ($baseOrganizationRes = $baseOrganizationQry->fetch_assoc()) {
    $insertOrganization = 'insert into organization set code="'.$baseOrganizationRes['code'].'", name="'.$baseOrganizationRes['name'].'", ';
    $insertOrganization .= 'description="'.$baseOrganizationRes['description'].'", url="'.$baseOrganizationRes['url'].'", parent_id=0, ';
    $insertOrganization .= 'email="'.$baseOrganizationRes['email'].'", phone="'.$baseOrganizationRes['phone'].'", ';
    $insertOrganization .= 'address="'.$baseOrganizationRes['address'].'", city="'.$baseOrganizationRes['city'].'", ';
    $insertOrganization .= 'state="'.$baseOrganizationRes['state'].'", zipcode="'.$baseOrganizationRes['zipcode'].'", ';
    $insertOrganization .= 'logo_image="'.$baseOrganizationRes['logo_image'].'", is_active="'.$baseOrganizationRes['status'].'", ';
    $insertOrganization .= 'is_deleted="'.$baseOrganizationRes['deleted'].'", timezone="'.$baseOrganizationRes['timezone'].'", ';
    $insertOrganization .= "configuration='".$baseOrganizationRes['configuration']."', ";
    $insertOrganization .= "created_at='".gmdate('Y-m-d H:i:s')."'";
    if (!empty($baseOrganizationRes['type_id'])) {
        $insertOrganization .= ', organization_type_id='.$organizationType[$baseOrganizationRes['type_id']];
    }
    echo $insertOrganization.PHP_EOL;
    $insertOrganizationRes = $newConn->query($insertOrganization);
    $organization[$baseOrganizationRes['id']] = $newConn->insert_id;
}

echo " ===========================organization======================= ".PHP_EOL;
$organizationQry = "select * from organization where parent_id!=0";
$organizationRes = $oldConn->query($organizationQry);
while ($organizationRec = $organizationRes->fetch_assoc()) {
    $insertOrganization = 'insert into organization set code="'.$organizationRec['code'].'", name="'.$organizationRec['name'].'", ';
    $insertOrganization .= 'description="'.$organizationRec['description'].'", url="'.$organizationRec['url'].'", ';
    $insertOrganization .= 'email="'.$organizationRec['email'].'", phone="'.$organizationRec['phone'].'", ';
    $insertOrganization .= 'address="'.$organizationRec['address'].'", city="'.$organizationRec['city'].'", ';
    $insertOrganization .= 'state="'.$organizationRec['state'].'", zipcode="'.$organizationRec['zipcode'].'", ';
    $insertOrganization .= 'logo_image="'.$organizationRec['logo_image'].'", is_active="'.$organizationRec['status'].'", ';
    $insertOrganization .= 'is_deleted="'.$organizationRec['deleted'].'", timezone="'.$organizationRec['timezone'].'", ';
    $insertOrganization .= "configuration='".$organizationRec['configuration']."',";
    $insertOrganization .= "created_at='".gmdate('Y-m-d H:i:s')."'";
    if (!empty($organizationRec['type_id'])) {
        $insertOrganization .= ', organization_type_id='.$organizationType[$organizationRec['type_id']];
    }
    echo $insertOrganization.PHP_EOL;
    $insertOrganizationRes = $newConn->query($insertOrganization);
    $organization[$organizationRec['id']] = $newConn->insert_id;
}

echo " ========================organization========================== ".PHP_EOL;
$organizationRes = $oldConn->query($organizationQry);
while ($organizationRec = $organizationRes->fetch_assoc()) {
    $updateOrganization = "update organization set parent_id=".$organization[$organizationRec['parent_id']];
    $updateOrganization .= " where id=".$organization[$organizationRec['id']];
    echo $updateOrganization.PHP_EOL;
    $updateOrganizationRes = $newConn->query($updateOrganization);
}

echo " ========================organization_wifi_setting========================== ".PHP_EOL;
$organizationWifiQry = "select * from organization_wifi_setting";
$organizationWifiRes = $oldConn->query($organizationWifiQry);
while ($organizationWifiRec = $organizationWifiRes->fetch_assoc()) {
    $insertOrganizationWifi = 'insert into wifi_setting set organization_id='.$organization[$organizationWifiRec['organization_id']];
    $insertOrganizationWifi .= ' , ssid="'.$organizationWifiRec['ssid'].'", password="'.$organizationWifiRec['password'].'"';
    $insertOrganizationWifi .= ' ,country_code="'.$organizationWifiRec['country_code'].'", auth_mode="'.$organizationWifiRec['auth_mode'].'"';
    $insertOrganizationWifi .= ' ,encryption="'.$organizationWifiRec['encryption'].'", protected_management_frame="'.$organizationWifiRec['pmf'].'"';
    $insertOrganizationWifi .= ' ,hidden='.$organizationWifiRec['hidden'].' ,switch_now='.$organizationWifiRec['switch_now'].', created_at=now()';
    echo $insertOrganizationWifi.PHP_EOL;
    $updateOrganizationRes = $newConn->query($insertOrganizationWifi);
}


echo " ======================department============================ ".PHP_EOL;
$departmentsQry = $oldConn->query("select * from department");
while ($departmentsRes = $departmentsQry->fetch_assoc()) {
    $insertDepartment = 'insert into department set name="'.$departmentsRes['name'].'", description="'.$departmentsRes['name'].'"';
    if (!empty($departmentsRes['organization_id']) && array_key_exists($departmentsRes['organization_id'], $organization)) {
        $insertDepartment .= ', organization_id='.$organization[$departmentsRes['organization_id']];
    }
    echo $insertDepartment.PHP_EOL;
    $insertDepartmentRes = $newConn->query($insertDepartment);
    $department[$departmentsRes['id']] = $newConn->insert_id;
}

echo " =========================permission========================= ".PHP_EOL;
$permissionQry = $currentConn->query("select * from permission");
while ($permissionRes = $permissionQry->fetch_assoc()) {
    $insertPermission = "insert into permission set id=".$permissionRes['id'].", entity='".$permissionRes['entity']."', ";
    $insertPermission .= "operation='".$permissionRes['operation']."', description='".$permissionRes['description']."'";
    echo $insertPermission.PHP_EOL;
    $insertPermissionRes = $newConn->query($insertPermission);
}

echo " =========================role========================= ".PHP_EOL;
$rolesQry = $oldConn->query("select * from admin_role");
while ($rolesRes = $rolesQry->fetch_assoc()) {
    $insertRole = 'insert into role set role="'.$rolesRes['name'].'", description="'.$rolesRes['description'].'"';
    echo $insertRole.PHP_EOL;
    $rolesRes = $newConn->query($insertRole);
}
$insertRole = 'insert into role set role="Staff User", description="Staff User"';
echo $insertRole.PHP_EOL;
$rolesRes = $newConn->query($insertRole);

echo " ==========================role_permission======================== ".PHP_EOL;
$rolePermissionQry = $currentConn->query("select * from role_permission");
while ($rolePermissionRes = $rolePermissionQry->fetch_assoc()) {
    $insertRolePermission = "insert into role_permission set id=".$rolePermissionRes['id'].", role_id='".$rolePermissionRes['role_id']."', ";
    $insertRolePermission .= "permission_id='".$rolePermissionRes['permission_id']."'";
    echo $insertRolePermission.PHP_EOL;
    $insertRolePermissionRes = $newConn->query($insertRolePermission);
}

echo " =========================product========================= ".PHP_EOL;
$productQry = $oldConn->query("select * from product");
while ($productRes = $productQry->fetch_assoc()) {
    $insertProduct = "insert into product set name='".$productRes['name']."', quantity='".$productRes['quantity']."', ";
    $insertProduct .= "description='".$productRes['description']."', is_deleted=".$productRes['deleted'];
    echo $insertProduct.PHP_EOL;
    $insertProductRes = $newConn->query($insertProduct);
    $product[$productRes['id']] = $newConn->insert_id;
}

echo " ========================user_type========================== ".PHP_EOL;
$userTypeQry = $oldConn->query("select * from staff_user_type");
$insertUserType = 'insert into user_type set name="Default", description="Default"';
$insertUserTypeRes = $newConn->query($insertUserType);
$adminUserType = $newConn->insert_id;
while ($userTypeRes = $userTypeQry->fetch_assoc()) {
    $insertUserType = 'insert into user_type set name="'.$userTypeRes['name'].'", description="'.$userTypeRes['description'].'"';
    echo $insertUserType.PHP_EOL;
    $insertUserTypeRes = $newConn->query($insertUserType);
    $userType[$userTypeRes['id']] = $newConn->insert_id;
}

echo " ========================user========================== ".PHP_EOL;
$adminUserQry = $oldConn->query("select * from admin_user");
while ($adminUserRes = $adminUserQry->fetch_assoc()) {
    $userId = $userOrganizationDepartmentId = 0;
    $login_attempt = (!empty($adminUserRes['invalid_login_attempts']))?$adminUserRes['invalid_login_attempts']:0;
    $insertUser = 'insert into user set email="'.$adminUserRes['email'].'", password="'.$adminUserRes['password'].'", ';
    $insertUser .= 'first_name="'.$adminUserRes['first_name'].'", last_name="'.$adminUserRes['last_name'].'", phone="'.$adminUserRes['phone'].'", ';
    $insertUser .= 'profile_image="'.$adminUserRes['profile_image'].'", user_type_id='.$adminUserType.', ';
    $insertUser .= 'invalid_login_attempts='.$login_attempt.', entries_per_page='.$adminUserRes['entries_per_page'].', ';
    $insertUser .= 'timezone="'.$adminUserRes['timezone'].'", is_deleted=0, is_active='.$adminUserRes['status'].',';
    $insertUser .= "created_at='".gmdate('Y-m-d H:i:s')."'";
    echo $insertUser.PHP_EOL;
    $insertUserRes = $newConn->query($insertUser);
    $userId = $newConn->insert_id;
    $adminUser[$adminUserRes['id']] = $userId;

    if (!empty($adminUserRes['organization_id']) && !empty($organization[$adminUserRes['organization_id']])) {
        $insertUserOrganization = 'insert into user_organization_department set user_id='.$userId;
        $insertUserOrganization .= ', organization_id='.$organization[$adminUserRes['organization_id']];
        echo $insertUserOrganization.PHP_EOL;
        $insertUserOrganizationRes = $newConn->query($insertUserOrganization);
        $userOrganizationDepartmentId = $newConn->insert_id;
    }

    if (!empty($userOrganizationDepartmentId) && !empty($adminUserRes['role_id'])) {
        $insertUserRole = 'insert into user_role set user_organization_department_id='.$userOrganizationDepartmentId.', role_id='.$adminUserRes['role_id'];
        echo $insertUserRole.PHP_EOL;
        $insertUserRoleRes = $newConn->query($insertUserRole);
    }
}

echo " ========================user========================== ".PHP_EOL;
$staffUserQry = $oldConn->query("select * from staff_user order by id asc");
$staffUserRoleIdRecords = $oldConn->query("select id from admin_role where name='Staff User'");
$staffUserRoleId=6;
$staffUserRoleIdRecord = $staffUserRoleIdRecords->fetch_assoc();
if ($staffUserRoleIdRecord)
    $staffUserRoleId = $staffUserRoleIdRecord['id'];
while ($staffUserRes = $staffUserQry->fetch_assoc()) {
    $checkUserQry = $newConn->query("select * from user where email='".$staffUserRes['email']."'");
    if ($checkUserQry->num_rows > 0) {
        $userRes = $checkUserQry->fetch_assoc();
        $staffUser[$staffUserRes['id']] = $userRes['id'];
    } else {
        $userId = $userOrganizationDepartmentId = 0;
        $insertUser = 'insert into user set email="'.$staffUserRes['email'].'", password="changeit", ';
        $insertUser .= 'first_name="'.$staffUserRes['first_name'].'", last_name="'.$staffUserRes['last_name'].'", phone="'.$staffUserRes['phone'].'", ';
        if (!empty($staffUserRes['type_id']) && !empty($userType[$staffUserRes['type_id']])) {
            $insertUser .= 'user_type_id='.$userType[$staffUserRes['type_id']].', ';
        }
        $insertUser .= 'is_deleted=0, is_active="'.$staffUserRes['status'].'",';
        $insertUser .= "created_at='".gmdate('Y-m-d H:i:s')."'";
        echo $insertUser.PHP_EOL;
        $insertUserRes = $newConn->query($insertUser);
        $userId = $newConn->insert_id;
        $staffUser[$staffUserRes['id']] = $userId;

        $staffUserOrganizationDepartment = $oldConn->query("select * from staff_user_mapping where staff_user_id=".$staffUserRes['id']);
        while ($staffUserOrganizationDepartmentRes = $staffUserOrganizationDepartment->fetch_assoc()) {
            $insertUserOrganization = 'insert into user_organization_department set user_id='.$userId;
            $insertUserOrganization .= ', organization_id='.$organization[$staffUserOrganizationDepartmentRes['organization_id']];
            if (!empty($staffUserOrganizationDepartmentRes['department_id']) && !empty($department[$staffUserOrganizationDepartmentRes['department_id']])) {
                $insertUserOrganization .= ', department_id='.$department[$staffUserOrganizationDepartmentRes['department_id']];
            }
            $insertUserOrganizationRes = $newConn->query($insertUserOrganization);
            $userOrganizationDepartmentId = $newConn->insert_id;

            if (!empty($userOrganizationDepartmentId)) {
                $insertUserRole = 'insert into user_role set user_organization_department_id='.$userOrganizationDepartmentId.', role_id='.$staffUserRoleId;
                $insertUserRoleRes = $newConn->query($insertUserRole);
            }
        }
    }
}

echo " =========================dispenser_configuration========================= ".PHP_EOL;
$dispenserConfigQry = $oldConn->query("select * from device_configuration order by id asc");
while ($dispenserConfigRes = $dispenserConfigQry->fetch_assoc()) {
    $insertDispenserConfig = 'insert into dispenser_configuration set name="'.$dispenserConfigRes['name'].'", type="'.$dispenserConfigRes['type'].'", ';
    $insertDispenserConfig .= 'wake_up_trigger="'.$dispenserConfigRes['wake_up_trigger'].'", sleep_trigger="'.$dispenserConfigRes['sleep_trigger'].'", ';
    $insertDispenserConfig .= 'led_alert="'.$dispenserConfigRes['led_level'].'", interscan_period="'.$dispenserConfigRes['t_scan'].'", ';
    $insertDispenserConfig .= 'inactivity_timeout="'.$dispenserConfigRes['t_inactivity'].'", checkin_threshold="'.$dispenserConfigRes['checkin_threshold'].'", ';
    $insertDispenserConfig .= 'checkout_threshold="'.$dispenserConfigRes['checkout_threshold'].'", is_deleted=0';
    echo $insertDispenserConfig.PHP_EOL;
    $insertDispenserConfigRes = $newConn->query($insertDispenserConfig);
    $dispenserConfig[$dispenserConfigRes['id']] = $newConn->insert_id;
}

echo " ===========================firmware======================= ".PHP_EOL;
$firmwareQry = $oldConn->query("select * from ota_firmware order by id asc");
while ($firmwareRes = $firmwareQry->fetch_assoc()) {
    $insertFirmware = 'insert into firmware set version="'.$firmwareRes['version'].'", file_name="'.$firmwareRes['file_name'].'", ';
    $insertFirmware .= 'md5_checksum="'.$firmwareRes['md5_checksum'].'", change_history="'.mysqli_real_escape_string($newConn, $firmwareRes['updates']).'", is_deleted="'.$firmwareRes['deleted'].'", ';
    if (!empty($firmwareRes['created_by']) && !empty($adminUser[$firmwareRes['created_by']])) {
        $insertFirmware .= 'created_by="'.$adminUser[$firmwareRes['created_by']].'", ';
    }
    if (!empty($firmwareRes['modified_by']) && !empty($adminUser[$firmwareRes['modified_by']])) {
        $insertFirmware .= 'modified_by="'.$adminUser[$firmwareRes['modified_by']].'", ';
    }
    $insertFirmware .= 'created_at="'.$firmwareRes['created_on'].'"';
    if (!empty($firmwareRes['modified_on']))
        $insertFirmware .= ", modified_at='".$firmwareRes['modified_on']."'";
    echo $insertFirmware.PHP_EOL;
    $insertFirmwareRes = $newConn->query($insertFirmware);
    $firmware[$firmwareRes['id']] = $newConn->insert_id;
}

echo " =======================dispenser=========================== ".PHP_EOL;
$dispenserQry = $oldConn->query("select * from device where type_id=1 order by id asc");
while ($dispenserRes = $dispenserQry->fetch_assoc()) {
    if (!empty($dispenserRes['battery_level']) && array_key_exists($dispenserRes['battery_level'], $dispenserBatteryStatus))
        $batteryStatus = $dispenserBatteryStatus[$dispenserRes['battery_level']];
    else
        $batteryStatus = '1';
    if (!empty($dispenserRes['battery_status']))
        $batteryVoltage = $dispenserRes['battery_status'];
    else
        $batteryVoltage = "0.0";
    $insertDispenser = 'insert into dispenser set mac_address="'.$dispenserRes['device_id'].'", serial_number="'.$dispenserRes['serial_number'].'", ';
    $insertDispenser .= 'name="'.$dispenserRes['name'].'", description="'.mysqli_real_escape_string($newConn, $dispenserRes['description']).'", ';
    if (!empty($dispenserRes['organization_id']) && !empty($organization[$dispenserRes['organization_id']])) {
        $insertDispenser .= 'organization_id="'.$organization[$dispenserRes['organization_id']].'", ';
    }
    if (!empty($dispenserRes['department_id']) && !empty($department[$dispenserRes['department_id']])) {
        $insertDispenser .= 'department_id="'.$department[$dispenserRes['department_id']].'", ';
    }
    $statusVal = 'Inactive';
    if (!empty($dispenserRes['status']) && !empty($dispenserStatus[$dispenserRes['status']])) {
        $statusVal = $dispenserStatus[$dispenserRes['status']];
    }
    $insertDispenser .= 'status="'.$statusVal.'", ';
    if (!empty($dispenserRes['device_configuration_id']) && !empty($dispenserConfig[$dispenserRes['device_configuration_id']])) {
        $insertDispenser .= 'configuration_id="'.$dispenserConfig[$dispenserRes['device_configuration_id']].'", ';
    }
    if (!empty($dispenserRes['device_configuration_update_id']) && !empty($dispenserConfig[$dispenserRes['device_configuration_update_id']])) {
        $insertDispenser .= 'configuration_update_id="'.$dispenserConfig[$dispenserRes['device_configuration_update_id']].'", ';
    }
    if (!empty($dispenserRes['version'])) {
        $firmwareQry = $newConn->query("select id from firmware where version='".$dispenserRes['version']."'");
        if ($firmwareQry->num_rows > 0) {
            $firmwareRes = $firmwareQry->fetch_assoc();
            $insertDispenser .= 'firmware_id="'.$firmwareRes['id'].'", ';
        }
    }
    if (!empty($dispenserRes['ota_firmware_id']) && !empty($firmware[$dispenserRes['ota_firmware_id']])) {
        $insertDispenser .= 'firmware_update_id="'.$firmware[$dispenserRes['ota_firmware_id']].'", ';
    }
    if (!empty($dispenserRes['ota_firmware_datetime']))
        $insertDispenser .= 'firmware_activation_date="'.$dispenserRes['ota_firmware_datetime'].'", ';
    $insertDispenser .= 'sanitization_counter="'.$dispenserRes['sanitization_counter'].'", battery_voltage="'.$batteryVoltage.'", ';
    $insertDispenser .= 'battery_status="'.$batteryStatus.'",';
    if (!empty($dispenserRes['last_api_call_received']))
        $insertDispenser .= ' last_api_call_received="'.$dispenserRes['last_api_call_received'].'", ';
    $insertDispenser .= 'is_deleted="'.$dispenserRes['deleted'].'" ';
    if (!empty($dispenserRes['created_by']) && !empty($adminUser[$dispenserRes['created_by']])) {
        $insertDispenser .= ', created_by="'.$adminUser[$dispenserRes['created_by']].'" ';
    }
    if (!empty($dispenserRes['modified_by']) && !empty($adminUser[$dispenserRes['modified_by']])) {
        $insertDispenser .= ', modified_by="'.$adminUser[$dispenserRes['modified_by']].'" ';
    }
    if (!empty($dispenserRes['created_on']))
        $insertDispenser .= ', created_at="'.$dispenserRes['created_on'].'" ';
    if (!empty($dispenserRes['modified_on']))
        $insertDispenser .= ', modified_at="'.$dispenserRes['modified_on'].'"';

    echo $insertDispenser.PHP_EOL;
    $insertDispenserRes = $newConn->query($insertDispenser);
    $dispenserId = $newConn->insert_id;
    $dispenser[$dispenserRes['id']] = $dispenserId;

    $insertDispenserDetail = 'insert into dispenser_detail set dispenser_id='.$dispenserId.', device_secret="'.$dispenserRes['device_secret'].'", ';
    $insertDispenserDetail .= 'is_active="'.$dispenserRes['activated'].'", mac_address_sha="'.$dispenserRes['mac_address_sha'].'", ';
    $insertDispenserDetail .= 'sanitization_base_counter="'.$dispenserRes['sanitization_base_counter'].'", ';
    $insertDispenserDetail .= 'battery_email_notification="'.$dispenserRes['battery_email_notification'].'", ';
    $insertDispenserDetail .= 'liquid_email_notification="'.$dispenserRes['liquid_email_notification'].'", ';
    $insertDispenserDetail .= 'offline_dispenser_notification="'.$dispenserRes['offline_dispenser_notification'].'"';
    if (!empty($dispenserRes['liquid_refill_date']))
        $insertDispenserDetail .= ', last_liquid_refill_date="'.$dispenserRes['liquid_refill_date'].'"';
    echo $insertDispenserDetail.PHP_EOL;
    $insertDispenserDetailRes = $newConn->query($insertDispenserDetail);
}

echo " ===========================tag======================= ".PHP_EOL;
$tagQry = $oldConn->query("select * from device where type_id=2 order by id asc");
while ($tagRes = $tagQry->fetch_assoc()) {
    $insertTag = 'insert into tag set mac_address="'.$tagRes['device_id'].'", name="'.$tagRes['name'].'"';
    $insertTag .= ', description="'.mysqli_real_escape_string($newConn, $tagRes['description']).'" ';
    if (!empty($tagRes['organization_id']) && !empty($organization[$tagRes['organization_id']])) {
        $insertTag .= ', organization_id="'.$organization[$tagRes['organization_id']].'" ';
    }
    if (!empty($tagRes['department_id']) && !empty($department[$tagRes['department_id']])) {
        $insertTag .= ', department_id="'.$tagRes['department_id'].'" ';
    }
    if (!empty($tagRes['staff_user_id']) && !empty($staffUser[$tagRes['staff_user_id']])) {
        $insertTag .= ', user_id="'.$staffUser[$tagRes['staff_user_id']].'" ';
    }
    $insertTag .= ', ble_badge="'.$tagRes['ble_badge'].'", major="'.$tagRes['major'].'", minor="'.$tagRes['minor'].'" ';
    if (!empty($tagRes['tag_activation_date']))
        $insertTag .= ', activation_date="'.$tagRes['tag_activation_date'].'"';
    $insertTag .= ', lifespan="'.$tagRes['tag_lifespan'].'", is_active='.(strtolower($tagRes['status'])=="active")?"1":"0".', ';
    $insertTag .= 'is_deleted="'.$tagRes['deleted'].'" ';
    if (!empty($tagRes['created_by']) && !empty($adminUser[$tagRes['created_by']])) {
        $insertTag .= ', created_by="'.$adminUser[$tagRes['created_by']].'" ';
    }
    if (!empty($tagRes['modified_by']) && !empty($adminUser[$tagRes['modified_by']])) {
        $insertTag .= ', modified_by="'.$adminUser[$tagRes['modified_by']].'" ';
    }
    if (!empty($tagRes['tag_email_notification']))
        $insertTag .= ', email_notification="'.$tagRes['tag_email_notification'].'" ';
    if (!empty($tagRes['created_on']))
        $insertTag .= ', created_at="'.$tagRes['created_on'].'" ';
    if (!empty($tagRes['modified_on']))
        $insertTag .= ', modified_at="'.$tagRes['modified_on'].'"';

    echo $insertTag.PHP_EOL;
    $insertTagRes = $newConn->query($insertTag);
    $tag[$tagRes['id']] = $newConn->insert_id;
}

echo " =======================order=========================== ".PHP_EOL;
$orderQry = $oldConn->query("select * from `order` order by id asc");
while ($orderRes = $orderQry->fetch_assoc()) {
    $insertOrder = 'insert into `order` set order_id="'.$orderRes['order_id'].'", status="'.$orderStatus[$orderRes['status']].'" ';
    if (!empty($orderRes['organization_id']) && !empty($organization[$orderRes['organization_id']])) {
        $insertOrder .= ', organization_id="'.$organization[$orderRes['organization_id']].'" ';
    }
    if (!empty($orderRes['product_id']) && !empty($product[$orderRes['product_id']])) {
        $insertOrder .= ', product_id="'.$product[$orderRes['product_id']].'" ';
    }
    $insertOrder .= ', quantity="'.$orderRes['quantity'].'", quantity_shipped="'.$orderRes['quantity_shipped'].'" ';
    if (!empty($orderRes['created_by']) && !empty($adminUser[$orderRes['created_by']])) {
        $insertOrder .= ', created_by="'.$adminUser[$orderRes['created_by']].'" ';
    }
    if (!empty($orderRes['modified_by']) && !empty($adminUser[$orderRes['modified_by']])) {
        $insertOrder .= ', modified_by="'.$adminUser[$orderRes['modified_by']].'" ';
    }
    if (!empty($orderRes['created_on']))
        $insertOrder .= ', created_at="'.$orderRes['created_on'].'"';
    if (!empty($orderRes['modified_on']))
        $insertOrder .= ', modified_at="'.$orderRes['modified_on'].'"';
    
    echo $insertOrder.PHP_EOL;
    $insertOrderRes = $newConn->query($insertOrder);
}

echo " ============================dispenser_history====================== ".PHP_EOL;
$dispenserHistoryQry = $oldConn->query("select * from dispenser_history order by id asc");
while ($dispenserHistoryRes = $dispenserHistoryQry->fetch_assoc()) {
    if (!empty($dispenserHistoryRes['device_id']) && !empty($dispenser[$dispenserHistoryRes['device_id']])) {
        $insertDispenserHistory = 'insert into dispenser_history set dispenser_id="'.$dispenser[$dispenserHistoryRes['device_id']].'" ';
        if (!empty($dispenserHistoryRes['battery_level']))
            $insertDispenserHistory .= ', battery_voltage="'.$dispenserHistoryRes['battery_level'].'"';
        if (!empty($dispenserHistoryRes['liquid_level']))
            $insertDispenserHistory .= ', dispense_count="'.$dispenserHistoryRes['liquid_level'].'" ';
        if (!empty($dispenserHistoryRes['created_on']))
            $insertDispenserHistory .= ', created_at="'.$dispenserHistoryRes['created_on'].'"';
        else
            $insertDispenserHistory .= ', created_at="'.gmdate('Y-m-d H:i:s').'"';

        echo $insertDispenserHistory.PHP_EOL;
        $insertDispenserHistoryRes = $newConn->query($insertDispenserHistory);
    }
}

echo " ===========================dispenser_history======================= ".PHP_EOL;
$dispenserOfflineHistoryQry = $oldConn->query("select * from dispenser_offline_history order by id asc");
while ($dispenserOfflineHistoryRes = $dispenserOfflineHistoryQry->fetch_assoc()) {
    if (!empty($dispenserOfflineHistoryRes['device_id']) && !empty($dispenser[$dispenserOfflineHistoryRes['device_id']])) {
        $insertDispenserOfflineHistory = 'insert into dispenser_history set dispenser_id="'.$dispenser[$dispenserHistoryRes['device_id']].'" ';
        $insertDispenserOfflineHistory .= ', status='.$dispenserHistoryStatus[$dispenserOfflineHistoryRes['status']].' ';
        if (!empty($dispenserOfflineHistoryRes['date_time']))
            $insertDispenserOfflineHistory .= ', created_at="'.$dispenserOfflineHistoryRes['date_time'].'"';
        else
            $insertDispenserOfflineHistory .= ', created_at="'.gmdate('Y-m-d H:i:s').'"';

        echo $insertDispenserOfflineHistory.PHP_EOL;
        $insertDispenserOfflineHistoryRes = $newConn->query($insertDispenserOfflineHistory);
    }
}

echo " ==========================dispenser_configuration_update_log======================== ".PHP_EOL;
$dispenserLogQry = $oldConn->query("select * from device_configuration_update_log order by id asc");
while ($dispenserLogRes = $dispenserLogQry->fetch_assoc()) {
    if (!empty($dispenserLogRes['device_id']) && !empty($dispenser[$dispenserLogRes['device_id']]) && 
        !empty($dispenserLogRes['configuration_id']) && !empty($dispenserConfig[$dispenserLogRes['configuration_id']])) {

        $insertDispenserLog = 'insert into dispenser_configuration_update_log set dispenser_id='.$dispenser[$dispenserLogRes['device_id']].' ';
        $insertDispenserLog .= ', new_configuration_id='.$dispenserConfig[$dispenserLogRes['configuration_id']];
        $insertDispenserLog .= ', new_configuration="'.mysqli_real_escape_string($newConn, $dispenserLogRes['configuration']).'"';
        if (!empty($dispenserLogRes['update_date']))
            $insertDispenserLog .= ', updated_at="'.$dispenserLogRes['update_date'].'"';

        echo $insertDispenserLog.PHP_EOL;
        $insertDispenserLogRes = $newConn->query($insertDispenserLog);
    }
}

echo " ===========================tag_history======================= ".PHP_EOL;
$tagHistoryQry = $oldConn->query("select * from tag_history order by id asc");
while ($tagHistoryRes = $tagHistoryQry->fetch_assoc()) {
    if (!empty($tagHistoryRes['organization_id']) && !empty($organization[$tagHistoryRes['organization_id']]) && 
    !empty($tagHistoryRes['dispenser_id']) && !empty($dispenser[$tagHistoryRes['dispenser_id']]) && 
    !empty($tagHistoryRes['tag_id']) && !empty($tag[$tagHistoryRes['tag_id']])) {
        $insertTagHistory = 'insert into tag_history set event="'.$tagHistoryRes['event'].'", ';
        $insertTagHistory .= 'organization_id="'.$organization[$tagHistoryRes['organization_id']].'", ';
        $insertTagHistory .= 'dispenser_id="'.$dispenser[$tagHistoryRes['dispenser_id']].'", tag_id="'.$tag[$tagHistoryRes['tag_id']].'", ';
        $insertTagHistory .= 'tag_rssi="'.$tagHistoryRes['tag_rssi'].'", created_at="'.$tagHistoryRes['created_on'].'"';

        echo $insertTagHistory.PHP_EOL;
        $insertTagHistoryRes = $newConn->query($insertTagHistory);
    }
}

echo " ==========================dispenser_tag_activity======================== ".PHP_EOL;
$userActivityQry = $oldConn->query("select * from staff_user_activity order by id asc");
while ($userActivityRes = $userActivityQry->fetch_assoc()) {
    if (!empty($userActivityRes['device_id']) && array_key_exists($userActivityRes['device_id'], $dispenser)) {
        $insertUserActivity = 'insert into dispenser_tag_activity set dispenser_id='.$dispenser[$userActivityRes['device_id']].', ';
        if (!empty($userActivityRes['tag_id']) && !empty($tag[$userActivityRes['tag_id']])) {
            $insertUserActivity .= 'tag_id='.$tag[$userActivityRes['tag_id']].', ';
        }
        if (!empty($userActivityRes['staff_user_id']) && $staffUser[$userActivityRes['staff_user_id']]) {
            $insertUserActivity .= 'user_id='.$staffUser[$userActivityRes['staff_user_id']].', ';
        }
        if (!empty($userActivityRes['organization_id']) && !empty($organization[$userActivityRes['organization_id']])) {
            $insertUserActivity .= 'organization_id='.$organization[$userActivityRes['organization_id']].', ';
        }
        $insertUserActivity .= 'checked_in='.$userActivityRes['in_room'].', ';
        if (!empty($userActivityRes['sanitized_on'])) {
            $insertUserActivity .= 'sanitized_at="'.$userActivityRes['sanitized_on'].'", ';
        }
        if (!empty($userActivityRes['created_on'])) {
            $insertUserActivity .= 'created_at="'.$userActivityRes['created_on'].'", ';
        }
        if (!empty($userActivityRes['modified_on'])) {
            $insertUserActivity .= 'modified_at="'.$userActivityRes['modified_on'].'", ';
        }
        $insertUserActivity .= 'scan_missed_counter="'.$userActivityRes['scan_missed_counter'].'"';

        echo $insertUserActivity.PHP_EOL;
        if (!$insertUserActivity = $newConn->query($insertUserActivity)) {
            $staffUserActivity[] = $userActivityRes['id'];
        }
    } else {
        $staffUserActivity[] = $userActivityRes['id'];
    }
}
if (!empty($staffUserActivity)) {
    echo "staffUserActivity: ".print_r($staffUserActivity, true)."</pre>";
}

echo " =========================email========================= ".PHP_EOL;
$emailNotificationQry = $oldConn->query("select * from email_notification order by id asc");
while ($emailNotificationRes = $emailNotificationQry->fetch_assoc()) {
    if (!empty($emailNotificationRes['organization_id']) && !empty($organization[$emailNotificationRes['organization_id']])) {
        $insertEmail = 'insert into email set `from`="'.$emailNotificationRes['from'].'", `to`="'.$emailNotificationRes['to'].'", ';
        $insertEmail .= '`bcc`="'.$emailNotificationRes['bcc'].'", `subject`="'.mysqli_real_escape_string($newConn, $emailNotificationRes['subject']).'", ';
        $insertEmail .= '`message`="'.mysqli_real_escape_string($newConn, $emailNotificationRes['message']).'", ';
        $insertEmail .= 'organization_id="'.$organization[$emailNotificationRes['organization_id']].'", ';
        $insertEmail .= 'sent_date="'.$emailNotificationRes['datetime'].'"';
        echo $insertEmail.PHP_EOL;
        $insertEmailRes = $newConn->query($insertEmail);
    }
}

echo " ========================API Log========================== ".PHP_EOL;
$apiLogQry = $oldConn->query("select * from api_log order by id asc");
while ($apiLogRes = $apiLogQry->fetch_assoc()) {
    if (!empty($apiLogRes['device_id']) && !empty($dispenser[$apiLogRes['device_id']])) {
        $insertApiLog = 'insert into api_log set dispenser_id='.$dispenser[$apiLogRes['device_id']].', url="'.mysqli_real_escape_string($newConn, $apiLogRes['url']).'", ';
        $insertApiLog .= 'header=\''.mysqli_real_escape_string($newConn, $apiLogRes['header']).'\', request_body=\''.mysqli_real_escape_string($newConn, $apiLogRes['request']).'\', ';
        $insertApiLog .= 'response_code="'.$apiLogRes['response_code'].'", response=\''.mysqli_real_escape_string($newConn, $apiLogRes['response']).'\', ';
        $insertApiLog .= 'battery_level='.$apiLogRes['battery_level'].', requested_at="'.$apiLogRes['requested_at'].'"';
        echo $insertApiLog."<br><br>";
        $insertApiLogRes = $newConn->query($insertApiLog);
    } else {
        array_push($notAddedApiLogs, $apiLogRes['id']);
    }
}
echo "<pre>".print_r($notAddedApiLogs, true)."</pre>";

echo " ========================Update Dispenser Group========================== ".PHP_EOL;
$deviceNameQry = $newConn->query('select id, name, organization_id from dispenser where name is not null and (dispenser_group_id=0 OR dispenser_group_id is NULL) order by id asc');
$groupNameQry = 'select * from `dispenser_group` where UPPER(name)="';
$groupInsertQry = 'insert into `dispenser_group`(`name`, `description`, `organization_id`, `created_at`, `created_by`) values ';
$dispnerUpdateQry = 'update dispenser set dispenser_group_id=##group_id## where id=';
while ($deviceNameRes = $deviceNameQry->fetch_assoc()) {
    $updated = false;
    $deviceName = strtoupper($deviceNameRes['name']);
    $organizationId = strtoupper($deviceNameRes['organization_id']);
    echo $groupNameQry.$deviceName.'"'.PHP_EOL;
    $groupResult = $newConn->query($groupNameQry.$deviceName.'"');
    if ($groupResult != null) {
        $row = $groupResult->fetch_assoc();
        if ($row && !empty($row['id'])) {
            // Below two lines are repeated at next block but do not want to optimize
            $dispnerUpdateQryTemp = str_replace('##group_id##', $row['id'], $dispnerUpdateQry);
            echo 'Found Update=>'.$dispnerUpdateQryTemp.$deviceNameRes['id'].PHP_EOL;
            $result = $newConn->query($dispnerUpdateQryTemp.$deviceNameRes['id']);
            $updated = true;
        }
    }
    if (!$updated) {
        echo 'Not Found=>'.$groupInsertQry.'("'.$deviceName.'","'.$deviceName.'",'.$organizationId.',NOW(),0)'.PHP_EOL;
        $result = $newConn->query($groupInsertQry.'("'.$deviceName.'","'.$deviceName.'",'.$organizationId.',NOW(),0)');
        $group_id = $newConn->insert_id;
        $dispnerUpdateQryTemp = str_replace('##group_id##', $group_id, $dispnerUpdateQry);
        echo 'Update=>'.$dispnerUpdateQryTemp.$deviceNameRes['id'].PHP_EOL;
        $result = $newConn->query($dispnerUpdateQryTemp.$deviceNameRes['id']);
    }
}
echo " ========================End of Update Dispenser Group========================== ".PHP_EOL;
?>
