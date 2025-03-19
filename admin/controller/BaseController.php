<?php
include_once UTIL.'dbUtil.php';
include_once ADMIN_UTIL.'Response.php';
require_once (DB_MODEL.'AdminLog.php');
require_once (VIEW.'validation.php');

abstract class BaseController {

    private $user;
    public $ajax = false;
    public $searchFields = "";

    public static $ORGANIZATIONSQL = 'select `id` as value, `name` as name from organization where is_active=1 and is_deleted=0';
    protected static $USERSQL = 'select u.`id` as value, CONCAT(u.`first_name`, " ", u.`last_name`) as name from user u LEFT JOIN user_organization_department uod ON u.id=uod.user_id where u.is_active=1 and u.is_deleted=0';
    protected static $STAFF_USER_SQL = 'select u.`id` as value, CONCAT(u.`first_name`, " ", u.`last_name`) as name from user u LEFT JOIN user_organization_department uod ON u.id=uod.user_id LEFT JOIN user_role ur ON ur.user_organization_department_id=uod.id where ur.role_id=6 and u.is_active=1 and u.is_deleted=0';
    protected static $USERTYPESQL = 'select `id` as value, `name` as name from user_type';
    protected static $DISPENSERSQL = 'select `id` as value, `name` as name from dispenser where status!="Inactive" and is_deleted=0';
    protected static $TAGSQL = 'select `id` as value, `name` as name from tag where is_active=1 and is_deleted=0';
    protected static $ORGANIZATIONTYPESQL = 'select `id` as value, `name` as name from organization_type';
    protected static $DEPARMENTSQL = 'select `id` as value, `name` as name from department where is_deleted=0';
    protected static $DISPENSERGROUPSQL = 'select `id` as value, `name` as name from dispenser_group where is_deleted=0';
    protected static $FIRMWARESQL = 'select `id` as value, `version` as name from firmware where is_deleted=0';
    protected static $RTOSFIRMWARESQL = 'select `id` as value, `version` as name from firmware where is_deleted=0 and type="RTOS"';
    protected static $BLEFIRMWARESQL = 'select `id` as value, `version` as name from firmware where is_deleted=0 and type="BLE"';
    public static $DISPENSERCONFIGURATIONSQL = 'select `id` as value, `name` as name from dispenser_configuration where is_deleted=0';
    protected static $ROLESQL = 'select `id` as value, `role` as name from role where id in (##VALUES##)';
    protected static $PERMISSIONSQL = 'select `id` as value, CONCAT(`entity`, "=>", `operation`) as name from permission';
    protected static $PRODUCTSQL = 'select `id` as value, `name` as name from product where is_deleted=0';
    protected static $DISPENSERMODELSQL = 'select `id` as value, `name` as name from dispenser_model where is_deleted=0';
    protected static $LIQUIDTHRESHOLDSQL = 'select `id` as value, `name` as name from liquid_threshold where is_deleted=0';
    protected static $HARDWARECONFIGURATIONSQL = 'select `id` as value, `name` as name from hardware_configuration where is_deleted=0';
    protected static $MODULEACCESSSQL = 'select `id` as value, `name` as name from module_access';

    protected static $YESNOARRAY = array(0=>'NO', 1=>'YES');
    protected static $ACTIVESTATUS = array(1=>'Active', 0=>'Inactive');
    protected static $PRIMARYSTATUS = array(1=>'Primary', 0=>'Secondary');
    protected static $EMAILNOTIFICATIONSTATUS = array(0=>'Good', 1=>'Good to Low', 2=>'Low to Critical');
    protected static $OFFLINEDISPENSERNOTIFICATIONSTATUS = array(0=>'Active', 1=>'Offline, mail sent');
    protected static $TAGSTATUS = array('1'=>'Active', '0'=>'Inactive', '2'=>'Expired');
    protected static $DISPENSERSTATUS = array('Approved'=>'Approved', 'Approval Pending'=>'Approval Pending', 'Inactive'=>'Inactive');
    protected static $BATTERYSTATUS = array(0=>'Critical', 1=>'Low', 2=>'Good');
    protected static $ORDERSTATUS = array(0=>'New', 1=>'Processing', 2=>'Shipped', 3=>'Done', 4=>'Cancelled');
    protected static $DISPENSERHISTORYSTATUS = array(0=>'OFFLINE', 1=>'ONLINE');
    protected static $TYPEARRAY = array(0=>'Sanitizer', 1=>'Soap');
    protected static $ADMIN_ROLES = array('System Administrator', 'Mirador Administrator', 'Mirador Support', 'Partner');
    protected static $COLORCLASSES = array('0'=>'text-background-box-red rounded-edges', '1'=>'text-background-box-yellow rounded-edges', '2'=>'text-background-box-green rounded-edges', '3'=>'red', '4'=>'orange', '5'=>'green');
    protected static $COUNTRY_CODES = array('AD'=>'AD', 'AE'=>'AE', 'AF'=>'AF', 'AI'=>'AI', 'AL'=>'AL', 'AM'=>'AM', 'AR'=>'AR', 'AS'=>'AS', 'AT'=>'AT', 'AU'=>'AU', 'AW'=>'AW', 'AZ'=>'AZ', 'BA'=>'BA', 'BB'=>'BB', 'BD'=>'BD', 'BE'=>'BE', 'BF'=>'BF', 'BG'=>'BG', 'BH'=>'BH', 'BL'=>'BL', 'BM'=>'BM', 'BN'=>'BN', 'BO'=>'BO', 'BR'=>'BR', 'BS'=>'BS', 'BT'=>'BT', 'BY'=>'BY', 'BZ'=>'BZ', 'CA'=>'CA', 'CF'=>'CF', 'CH'=>'CH', 'CI'=>'CI', 'CL'=>'CL', 'CN'=>'CN', 'CO'=>'CO', 'CR'=>'CR', 'CU'=>'CU', 'CX'=>'CX', 'CY'=>'CY', 'CZ'=>'CZ', 'DE'=>'DE', 'DK'=>'DK', 'DM'=>'DM', 'DO'=>'DO', 'DZ'=>'DZ', 'EC'=>'EC', 'EE'=>'EE', 'EG'=>'EG', 'ES'=>'ES', 'ET'=>'ET', 'EU'=>'EU', 'FI'=>'FI', 'FM'=>'FM', 'FR'=>'FR', 'GA'=>'GA', 'GB'=>'GB', 'GD'=>'GD', 'GE'=>'GE', 'GF'=>'GF', 'GH'=>'GH', 'GL'=>'GL', 'GP'=>'GP', 'GR'=>'GR', 'GT'=>'GT', 'GU'=>'GU', 'GY'=>'GY', 'HK'=>'HK', 'HN'=>'HN', 'HR'=>'HR', 'HT'=>'HT', 'HU'=>'HU', 'ID'=>'ID', 'IE'=>'IE', 'IL'=>'IL', 'IN'=>'IN', 'IR'=>'IR', 'IS'=>'IS', 'IT'=>'IT', 'JM'=>'JM', 'JO'=>'JO', 'JP'=>'JP', 'KE'=>'KE', 'KH'=>'KH', 'KN'=>'KN', 'KP'=>'KP', 'KR'=>'KR', 'KW'=>'KW', 'KY'=>'KY', 'KZ'=>'KZ', 'LB'=>'LB', 'LC'=>'LC', 'LI'=>'LI', 'LK'=>'LK', 'LS'=>'LS', 'LT'=>'LT', 'LU'=>'LU', 'LV'=>'LV', 'MA'=>'MA', 'MC'=>'MC', 'MD'=>'MD', 'ME'=>'ME', 'MF'=>'MF', 'MH'=>'MH', 'MK'=>'MK', 'MN'=>'MN', 'MO'=>'MO', 'MP'=>'MP', 'MQ'=>'MQ', 'MR'=>'MR', 'MT'=>'MT', 'MU'=>'MU', 'MV'=>'MV', 'MW'=>'MW', 'MX'=>'MX', 'MY'=>'MY', 'NG'=>'NG', 'NI'=>'NI', 'NL'=>'NL', 'NO'=>'NO', 'NP'=>'NP', 'NZ'=>'NZ', 'OM'=>'OM', 'PA'=>'PA', 'PE'=>'PE', 'PF'=>'PF', 'PG'=>'PG', 'PH'=>'PH', 'PK'=>'PK', 'PL'=>'PL', 'PM'=>'PM', 'PR'=>'PR', 'PT'=>'PT', 'PW'=>'PW', 'PY'=>'PY', 'QA'=>'QA', 'RE'=>'RE', 'RO'=>'RO', 'RS'=>'RS', 'RU'=>'RU', 'RW'=>'RW', 'SA'=>'SA', 'SE'=>'SE', 'SG'=>'SG', 'SI'=>'SI', 'SK'=>'SK', 'SN'=>'SN', 'SR'=>'SR', 'SV'=>'SV', 'SY'=>'SY', 'TC'=>'TC', 'TD'=>'TD', 'TG'=>'TG', 'TH'=>'TH', 'TN'=>'TN', 'TR'=>'TR', 'TT'=>'TT', 'TW'=>'TW', 'TZ'=>'TZ', 'UA'=>'UA', 'UG'=>'UG', 'UK'=>'UK', 'US'=>'US', 'UY'=>'UY', 'UZ'=>'UZ', 'VA'=>'VA', 'VC'=>'VC', 'VE'=>'VE', 'VI'=>'VI', 'VN'=>'VN', 'VU'=>'VU', 'WF'=>'WF', 'WS'=>'WS', 'YE'=>'YE', 'YT'=>'YT', 'ZA'=>'ZA', 'ZW'=>'ZW', 'ALL'=>'ALL');
    protected static $EVENTARRAY = array('Sanitized'=>'Sanitized', 'Check In'=>'Entry', 'Check Out'=>'Exit');
    protected static $COMPLIANTEVENTS = array(0=>'None', 1=>'Entry Compliant', 2=>'Exit Compliant', 3=>'Both');
    protected static $ROLEPERMISSIONARRAY = array(1=>'1,2,3,4,5,6,7', 2=>'2,3,4,5,6,7', 3=>'3,4,5,6', 4=>'4,5,6', 5=>'5,6', 6=>'6', 7=>'4,5,6,7');
    protected static $ACCESSLEVELPACKAGES = array('Maintenance Monitoring'=>'Maintenance Monitoring', 'Untagged Hygiene Events'=>'Untagged Hygiene Events', 'Tagged Hygiene Event Identification'=>'Tagged Hygiene Event Identification', 'Entry & Exit Compliance'=>'Entry & Exit Compliance', 'End-User Logins'=>'End-User Logins');
    protected static $MONTHNAMESSHORT = array(1=>"Jan",2=>"Feb",3=>"Mar",4=>"Apr",5=>"May",6=>"Jun",7=>"Jul",8=>"Aug",9=>"Sep",10=>"Oct",11=>"Nov",12=>"Dec");
    protected static $moduleAccessHardwareConfigurationMapping = array('Maintenance Monitoring'=>array('wifi_enabled'=>1, 'ble_enabled'=>0, 'motion_sensor_enabled'=>0),
        'Maintenance Monitoring,Untagged Hygiene Events'=>array('wifi_enabled'=>1, 'ble_enabled'=>0, 'motion_sensor_enabled'=>0),
        'Maintenance Monitoring,Untagged Hygiene Events,Tagged Hygiene Event Identification'=>array('wifi_enabled'=>1, 'ble_enabled'=>1, 'motion_sensor_enabled'=>0),
        'Maintenance Monitoring,Untagged Hygiene Events,Tagged Hygiene Event Identification,End-User Logins'=>array('wifi_enabled'=>1, 'ble_enabled'=>1, 'motion_sensor_enabled'=>0),
        'Maintenance Monitoring,Untagged Hygiene Events,Tagged Hygiene Event Identification,Entry & Exit Compliance'=>array('wifi_enabled'=>1, 'ble_enabled'=>1, 'motion_sensor_enabled'=>1),
        'Maintenance Monitoring,Untagged Hygiene Events,Tagged Hygiene Event Identification,Entry & Exit Compliance,End-User Logins'=>array('wifi_enabled'=>1, 'ble_enabled'=>1, 'motion_sensor_enabled'=>1));

    public function __construct($ajax, $user=null) {
        $this->ajax = $ajax;
        $this->user = null;
    }

    /**
     * This is spec for the rendring UI (list/view/edit/create)
     **/
    public abstract function getColumnSpecs();

    public function getDbFields() {
        $dbFields = array();
        $columnSpecs = $this->getColumnSpecs();
        foreach ($columnSpecs as $key=>$spec) {
            if (!empty($spec['visibleInList']) && $spec['visibleInList']) {
                array_push($dbFields, $spec['dbFieldName']);
            }
        }
        return $dbFields;
    }

    /**
     * This is list of options to be shown on top
     **/
    public function getTopOptions() {
        return array(
            "name"=>"Base",
            "showInNav"=>true,
            "bulkAction"=>false,
            "uploadOption"=>false,
            "showDeleted"=>false,
        );
    }

    /**
     * This is list of filters to be shown on top
     **/

    public function getTopFilters() {
        return array();
    }

    public abstract function getModel();

    function setUser($user) {
        $this->user = $user;
    }

    public function getUser() {
        return $this->user;
    }

    public function getUserRole() {
        return $_SESSION['roleId'];
    }

    function setTenantDetail($tenantDetail) {
        $this->tenantDetail = $tenantDetail;
    }

    public function getTenantDetail() {
        return $this->tenantDetail;
    }

    public function getSqlForTable($type) {
        return "SELECT * FROM ".strtolower($type);
    }

    public function showSelectionList($id, $type) {
        return '';
    }

    public function getTableName() {
        return $this->getModel()::$tableName;
    }

    public function getSearchFields() {
        return $this->searchFields;
    }

    public static function getSqlConditionalOperator($sql) {
        if (strpos($sql, "WHERE") !== false || strpos($sql, "where") !== false) {
            return ' and ';
        } else {
            return ' where ';
        }
    }

    public static function getFilteredSqlForOrganization ($sql, $fieldName='id', $organizationId=null) {
        if (!empty($organizationId)) {
            $sql .= self::getSqlConditionalOperator($sql).$fieldName.' in ('.$organizationId.')';
        } else if (!empty($_SESSION['organizationIdList'])) {
            $sql .= self::getSqlConditionalOperator($sql).$fieldName.' in ('.implode(",", $_SESSION['organizationIdList']).')';
        }
        return $sql;
    }

    public static function getSqlWithSuffix ($sql, $fieldValue) {
        $sql = str_replace('##VALUES##', $fieldValue, $sql);
        return $sql;
    }

    public static function getJsonDiff($firstJson, $secondJson) {
        if (empty($firstJson) && !empty($secondJson))
            return $secondJson;
        $diff = '';
        $firstJson = json_decode($firstJson, true);
        $secondJson = json_decode($secondJson, true);
        foreach ($firstJson as $key=>$value) {
            if ($key == 'modifiedAt' || $key == 'modifiedBy')
                continue;
            if (isset($secondJson[$key]) and ($firstJson[$key] != $secondJson[$key]))
                $diff .= '"'.$key.'" was changed from "'.$firstJson[$key].'" to "'.$secondJson[$key].'". ';
        }
        if ($diff == '') {
            $diff = 'No change';
        }
        return $diff;
    }

    public static function getOrganizationId() {
        return $_SESSION['organizationId'];
    }

    public function checkEntityPermission($entityId, $organizationIdsList) {
        $tableName = $this->getTableName();
        if (!empty($tableName)) {
            return BaseModel::checkEntityPermission($tableName, $entityId, $organizationIdsList, $this::$ROLEPERMISSIONARRAY[$this->getUserRole()]);
        }
        return true;
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        if (method_exists($this, 'getDashboardFilterField')) {
            $dashboardFilterField = $this->getDashboardFilterField($params);
        }
        if (method_exists($this, 'getAdditionalFilter')) {
            $getAdditionalFilter = $this->getAdditionalFilter();
        }
        if ($this->ajax) {
            $dbcolumns = $this->getDbFields();
            include VIEW.'jsonDataList.php';
        } else {
            include VIEW.'listView.php';
        }
    }

    public function showEntity($id, $type, $editPermission=false, $deletePermission=false) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        $topOptions = $this->getTopOptions();
        include VIEW.'listEntity.php';
    }

    public function editEntity($id, $type) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        $topOptions = $this->getTopOptions();
        include VIEW.'editEntity.php';
    }

    public function saveEntity($id, $type, $params, $files) {
        try {
            $validation = new Validation();
            $tableName = $this->getTableName();
            $method = 'POST';
            $columns = $this->getColumnSpecs();
            $formValidation = $this->validateForm($params, $columns, $tableName);
            $response = new Response;
            if (!$formValidation['error']) {
                $className = $this->getModel();
                $object = new $className();
                $entity = $object->get($id);
                $oldValue = $entity->toJSON($entity);
                foreach ($params as $attribute=>$value) {
                    if ($attribute != SAVE && property_exists($entity, $attribute)) {
                        if ($attribute == 'packages') {
                            $entity->$attribute = implode(",", $value);
                        } else {
                            $entity->$attribute = $value;
                        }
                    }
                }
                if ($type == 'ModuleAccess' && !array_key_exists('packages', $params)) {
                    $entity->packages = '';
                }
                $entity = $this->updateEntityDates($entity);
                if ($id >= 1) {
                    $method = 'PUT';
                }
                $res = $entity->save();
                if ($res === true) {
                    $this->createAdminEntry($entity->id, $method, $className, $oldValue, $entity);
                    $response->code = 0;
                    $response->message = "SUCCESS";
                } else {
                    $response->code = 1;
                    $response->message = $res;
                }
            } else {
                $response->code = 1;
                $response->message = $formValidation['message'];
            }
            echo json_encode($response);
        } catch (Exception $e) {
            $response = new Response;
            $response->code = 1;
            $response->message = "ERROR : ".$e->getMessage();
            echo json_encode($response);
        }
        //$this->showList($type, false);
    }

    public function replaceEntity($orderItemId, $storeItemId) {
    }

    public function deleteEntity($id) {
        try {
            $className = $this->getModel();
            $object = new $className();
            $entity = $object->get($id);
            $oldValue = $entity->toJSON($entity);
            $deleteResponse = $entity->delete();
            $response = new Response;
            $response->code = 0;
            $response->message = "SUCCESS";
            if ($deleteResponse === true) {
                $this->createAdminEntry($id, "DELETE", $className, $oldValue, "");
            } else {
                $response->code = -1;
                $response->message = "Error while deleting record. Please contact Mirador Health.";
            }
            echo json_encode($response);
        } catch (Exception $e) {
            $response = new Response;
            $response->code = 1;
            $response->message = "ERROR : ".$e->getMessage();
            echo json_encode($response);
        }
        //$this->showList($type, false);
    }

    protected function updateEntityDates($entity) {
        if ($entity->id < 1) {
            if (property_exists($entity, 'createdBy')) {
                $entity->createdBy = $this->getUser()->id;
            }
            if (property_exists($entity, 'createdAt')) {
                $entity->createdAt = gmdate('Y-m-d H:i:s');
            }
        } else {
            if (property_exists($entity, 'modifiedBy')) {
                $entity->modifiedBy = $this->getUser()->id;
            }
            if (property_exists($entity, 'modifiedAt')) {
                $entity->modifiedAt = gmdate('Y-m-d H:i:s');
            }
        }
        return $entity;
    }

    public function createAdminEntry($id, $method, $className, $oldValue, $newValue) {
        $log = new AdminLog();
        $log->method = $method;
        $log->userId = $this->user->id;
        $log->organizationId = BaseController::getOrganizationId();
        $log->entityName = $className;
        $log->recordId = $id;
        if ($newValue instanceof $className) {
            $newValue = $newValue->toJSON($newValue);
        }
        $log->newValue = $newValue;
        if ($id > 0) {
            $log->oldValue = $oldValue;
        } else {
            $log->oldValue = "";
        }
        if ($log->method == 'DELETE') {
            $log->delta = $oldValue;
        } elseif ($log->method == 'POST') {
            $log->delta = $newValue;
        } elseif ($log->method == 'PUT' || $log->method == 'BULK_UPLOAD') {
            $log->delta = BaseController::getJsonDiff($oldValue, $newValue);
        }

        $log->changedAt = gmdate('Y-m-d H:i:s');
        $log->save();
    }

    public function getTotalDataCount($sql) {
        $conn = DbUtil::connect();
        $totalData = 0;
        $countSql = 'SELECT COUNT(*) as count '.substr($sql, strripos($sql, 'from'));
        $result = DbUtil::getSelectResult($conn, $countSql);
        if ($result && $row = mysqli_fetch_array($result)) {
            $totalData = $row['count'];
        }
        return $totalData;
    }

    public function getNumRowsCount($sql) {
        $conn = DbUtil::connect();
        $totalData = 0;
        $result = DbUtil::getSelectResult($conn, $sql);
        if (isset($result->num_rows)) {
            $totalData = $result->num_rows;
        }
        return $totalData;
    }

    public static function validateForm($params, $columns, $tableName) {
        $validation = new Validation();
        $error = false;
        $requiredFieldErr = false;
        $errorMessage = "";
        $alphaNumericFields = ["serialNumber"=>"Serial Number", "bleBadge"=>"Serial Number"];
        $alphaNumericSpecialFields = ["version"=>"Version Number"];
        $floatFields = ["lowBatteryThreshold"=>"Low Battery Threshold", "criticalBatteryThreshold"=>"Critical Battery Threshold"];
        $booleanFields = array('dispenserType', 'isActive', 'wifiEnabled', 'isPartner', 'wifiIsPrimary');
        $numericFieldsHasZero = array('compliantEvents');

        if (!array_key_exists('updateCancellation', $params)) {
            foreach ($columns as $key=>$column) {
                if (isset($column['Required']) && $column['Required'] == REQUIRED && $column['Style'] != 'file') {
                    if ((!in_array($key, $booleanFields) && !in_array($key, $numericFieldsHasZero) && empty($params[$key]))
                    || (in_array($key, $booleanFields) && (!isset($params[$key]) || (isset($params[$key]) && $params[$key]<0)))
                    || (in_array($key, $numericFieldsHasZero) && (!isset($params[$key]) || (isset($params[$key]) && $params[$key]<0)))) {
                        $error = true;
                        $requiredFieldErr = true;
                        $errorMessage = 'Please enter or select values for all required fields.';
                    }
                } else if (isset($column['Required']) && $column['Required'] == REQUIRED && $column['Style'] == 'file' && empty($_FILES)) {
                    $error = true;
                    $requiredFieldErr = true;
                    $errorMessage = 'Please enter or select values for all required fields.';
                }

                if (!$requiredFieldErr && !empty($params[$key])) {
                    if (!is_array($params[$key]) && (strpos(strtolower($params[$key]), 'insert ') !== false || strpos(strtolower($params[$key]), 'delete ') !== false
                        || strpos(strtolower($params[$key]), 'update ') !== false || strpos(strtolower($params[$key]), 'alter ') !== false
                        || strpos(strtolower($params[$key]), 'drop ') !== false || strpos(strtolower($params[$key]), 'sleep (') !== false
                        || strpos(strtolower($params[$key]), 'kill') !== false || strpos(strtolower($params[$key]), ' union ') !== false
                        || strpos(strtolower($params[$key]), 'sleep(') !== false || strpos(strtolower($params[$key]), 'select ') !== false
                        || strpos(strtolower($params[$key]), '<script') !== false)) {
                        $errorMessage .= "<br>Invalid Operation";
                        $error = true;
                    } else if ($key == 'email' && !$validation->validateEmail($params[$key])) {
                        $errorMessage .= "<br>Enter Valid Email Address";
                        $error = true;
                    } else if ($column['Style'] == 'password' && $tableName == 'admin_user' && !$validation->validatePassword($params[$key])) {
                        $errorMessage .= "<br>Password must be between 8 to 16 characters that include at least 1 lowercase character, 1 uppercase character, 1 number and special character in (!@#$%^&*)";
                        $error = true;
                    } else if ($key == 'phone' && !$validation->validatePhoneNumber($params[$key])) {
                        $errorMessage .= "<br>Phone Number must include only numbers";
                        $error = true;
                    } else if ($column['Style'] == 'number' && !$validation->validateNumber($params[$key])) {
                        $errorMessage .= "<br>".ucfirst($key)." must include only numbers";
                        $error = true;
                    } else if ($key == 'macAddress' && !$validation->validateDeviceId($params[$key])) {
                        $errorMessage .= "<br>Device ID must include Alphanumeric (A-F, 0-9) & : only";
                        $error = true;
                    } else if ($key == 'zipcode' && !$validation->validateZipCode($params[$key])) {
                        $errorMessage .= "<br>Zip/Postal Code must include Alphanumeric, -";
                        $error = true;
                    } else if ($key == 'ssid' && !$validation->isValidSSID($params[$key])) {
                        $errorMessage .= "<br>Enter Valid SSID";
                        $error = true;
                    } else if (in_array($key, $alphaNumericFields) && !$validation->validateAlphaNumeric($params[$key])) {
                        $errorMessage .= "<br>".$alphaNumericFields[$key]." must include Alphanumeric";
                        $error = true;
                    } else if (in_array($key, $alphaNumericSpecialFields) && !$validation->validateAlphaNumericSpecial($params[$key])) {
                        $errorMessage .= "<br>".$alphaNumericSpecialFields[$key]." must include Alphanumeric, Space, ., -, _";
                        $error = true;
                    } else if (in_array($key, $floatFields) && !$validation->validateFloatNumber($params[$key])) {
                        $errorMessage .= "<br>".$floatFields[$key]." must include only float numbers";
                        $error = true;
                    }
                }
            }
        }

        $response['error'] = $error;
        $response['message'] = $errorMessage;
        return $response;
    }
}
