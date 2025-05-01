<?php
include_once CONTROLLER.'BulkActionController.php';
require_once (DB_MODEL.'Dispenser.php');
require_once (DB_MODEL.'DispenserDetail.php');
require_once (DB_MODEL.'Organization.php');
require_once (DB_MODEL.'Department.php');
require_once (DB_MODEL.'Firmware.php');
require_once (DB_MODEL.'DispenserConfiguration.php');
require_once (DB_MODEL.'DispenserGroup.php');
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'DispenserModel.php');
require_once (DB_MODEL.'LiquidThreshold.php');

class DispenserController extends BulkActionController {

    public $searchFields = "`dispenser`.`mac_address`, `dispenser`.`serial_number`, `dispenser`.`name`, `dispenser`.`description`";
    private $hasEditPermission = true;

    public function getModel() {
        return "Dispenser";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT dispenser.id, dispenser.mac_address, dispenser.serial_number, dispenser_model.name AS dispenser_model_id, dispenser.name,";
        $sql .= " dispenser.description, o.id AS org_id, o.name AS organization_id, department.id AS dept_id, department.name AS department_id,";
        $sql .= " dispenser_group.id AS dispenserGroup_id, dispenser_group.name as dispenser_group_id, dispenser.status, dc1.name AS configuration_id,";
        $sql .= " CASE WHEN dispenser.configuration_update_id is not null AND dispenser.configuration_update_id>0 THEN 'Yes' ELSE 'No' END AS configuration_update_id,";
        $sql .= " firmware_version, ble_firmware_version, dispenser.battery_status, dd.wifi_setting_ssid, liquid_threshold.name AS liquid_threshold_id,";
        $sql .= " CASE WHEN dispenser.firmware_update_id is not null AND dispenser.firmware_update_id>0 THEN CASE WHEN dispenser.firmware_activation_date!=0 AND dispenser.firmware_activation_date>NOW() THEN CONCAT('Scheduled for ', dispenser.firmware_activation_date) ELSE 'Yes' END ELSE 'No' END AS firmware_update_id,";
        $sql .= " CASE WHEN dispenser.ble_firmware_update_id is not null AND dispenser.ble_firmware_update_id>0 THEN CASE WHEN dispenser.ble_firmware_activation_date!=0 AND dispenser.ble_firmware_activation_date>NOW() THEN CONCAT('Scheduled for ', dispenser.ble_firmware_activation_date) ELSE 'Yes' END ELSE 'No' END AS ble_firmware_update_id,";
        $sql .= " CASE WHEN dd.wifi_setting_update_id is not null AND dd.wifi_setting_update_id>0 THEN CASE WHEN dd.wifi_activation_date!=0 AND dd.wifi_activation_date>NOW() THEN CONCAT('Scheduled for ', dd.wifi_activation_date) ELSE 'Yes' END ELSE 'No' END AS wifi_setting_update_id,";
        $sql .= " CASE WHEN dd.hardware_configuration_id is not null AND dd.hardware_configuration_id>0 THEN hardware_configuration.name ELSE NULL END AS hardware_configuration_id,";
        $sql .= " CASE WHEN dd.hardware_configuration_update_id is not null AND dd.hardware_configuration_update_id>0 THEN 'Yes' ELSE 'No' END AS hardware_configuration_update_id,";
        $sql .= " CASE WHEN dispenser.sanitization_counter<0 THEN 0 ELSE dispenser.sanitization_counter END AS sanitization_counter, dispenser.battery_voltage,";
        $sql .= " CASE WHEN dispenser.last_api_call_received=0 THEN NULL ELSE dispenser.last_api_call_received END AS last_api_call_received,";
        $sql .= " CASE WHEN dispenser.sanitization_counter>liquid_threshold.low_liquid_threshold THEN '2' WHEN dispenser.sanitization_counter>liquid_threshold.critical_liquid_threshold THEN '1' ELSE '0' END AS liquid_status,";
        $sql .= " CASE WHEN dispenser.is_deleted=0 THEN 'NO' WHEN dispenser.is_deleted=1 THEN 'YES' END AS is_deleted,";
        $sql .= " CASE WHEN dispenser.last_api_call_received IS NULL THEN 0 WHEN TIMESTAMPDIFF(MINUTE, dispenser.last_api_call_received, NOW()) > 120 THEN 0 ELSE 2 END AS last_api_call_status,";
        $sql .= " CONCAT(c.first_name, ' ', c.last_name) AS created_by, dispenser.created_at,";
        $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, dispenser.modified_at FROM dispenser";
        $sql .= " LEFT JOIN dispenser_detail dd ON dd.dispenser_id=dispenser.id";
        $sql .= " LEFT JOIN organization o ON o.id=dispenser.organization_id";
        $sql .= " LEFT JOIN department ON department.id=dispenser.department_id";
        $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=dispenser.dispenser_group_id";
        $sql .= " LEFT JOIN user c ON c.id=dispenser.created_by";
        $sql .= " LEFT JOIN user m ON m.id=dispenser.modified_by";
        $sql .= " LEFT JOIN dispenser_configuration dc1 ON dc1.id=dispenser.configuration_id";
        $sql .= " LEFT JOIN dispenser_model ON dispenser_model.id=dispenser.dispenser_model_id";
        $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id";
        $sql .= " LEFT JOIN hardware_configuration ON hardware_configuration.id=dd.hardware_configuration_id";
        $sql .= " WHERE dispenser.is_deleted=0 AND dispenser.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getAdditionalConditionForTable($filterSql="") {
        if (empty($filterSql) || (!empty($filterSql) && substr_count($filterSql, 'status') == 0) || (!empty($filterSql) && substr_count($filterSql, 'battery_status') == 1 && substr_count($filterSql, 'status') == 1)) {
            $sql = " dispenser.status!='Inactive'";
            return $sql;
        }
        return "";
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false,  'visibleInList'=>$this->hasEditPermission, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'name' => array('Label'=>'Dispenser', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Dispenser', 'field'=>'id')),
            'lastApiCallReceived' => array('Label'=>'Last Msg Time', 'Style'=>DATE, 'dbFieldName'=>'last_api_call_received', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'colorClass'=>BaseController::$COLORCLASSES),
            'liquidStatus' => array('Label'=>'Liquid Status', 'Style'=>TEXTFIELD, 'dbFieldName'=>'liquid_status', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'colorClass'=>BaseController::$COLORCLASSES, 'valueClass'=>BaseController::$BATTERYSTATUS),
            'batteryStatus' => array('Label'=>'Battery Status', 'Style'=>OPTIONS, 'data'=>BaseController::$BATTERYSTATUS, 'dbFieldName'=>'battery_status', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'colorClass'=>BaseController::$COLORCLASSES, 'valueClass'=>BaseController::$BATTERYSTATUS),
            'dispenserModelId' => array('Label'=>'Dispenser Model', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERMODELSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_model_id', 'onChange'=>'setHardwareConfiguration(\'dispenserModelId\', \'hardwareConfigurationId\', \'organizationId\')', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'liquidThresholdId' => array('Label'=>'Liquid Threshold', 'Style'=>OPTIONS, 'sql'=>BaseController::$LIQUIDTHRESHOLDSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'liquid_threshold_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'hardwareConfigurationId' => array('Label'=>'Hardware Configuration', 'Style'=>OPTIONS, 'sql'=>BaseController::$HARDWARECONFIGURATIONSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'hardware_configuration_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'status' => array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$DISPENSERSTATUS, 'Required'=>REQUIRED, 'dbFieldName'=>'status', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'setDepartment(\'organizationId\', \'departmentId\'); setDispenserGroup(\'organizationId\', \'dispenserGroupId\'); setHardwareConfiguration(\'dispenserModelId\', \'hardwareConfigurationId\', \'organizationId\');', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Organization', 'field'=>'org_id')),
            'departmentId' => array('Label'=>'Department', 'Style'=>OPTIONS, 'sql'=>BaseController::$DEPARMENTSQL, 'dbFieldName'=>'department_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Department', 'field'=>'dept_id')),
            'dispenserGroupId' => array('Label'=>'Group', 'Required'=>REQUIRED, 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERGROUPSQL, 'dbFieldName'=>'dispenser_group_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'DispenserGroup', 'field'=>'dispenserGroup_id')),
            'serialNumber' => array('Label'=>'Serial Number', 'Style'=>TEXTFIELD, 'dbFieldName'=>'serial_number', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'macAddress' => array('Label'=>'Device ID', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'mac_address', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'maxlength'=>17),
            'description' => array('Label'=>'Notes', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'description', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'configurationId' => array('Label'=>'Scan Parameters', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERCONFIGURATIONSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'configuration_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'configurationUpdateId' => array('Label'=>'Scan Parameters Update Pending', 'Style'=>LABEL, 'dbFieldName'=>'configuration_update_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>true),
            'wifiSettingSsid' => array('Label'=>'Wi-Fi SSID', 'Style'=>DATE, 'dbFieldName'=>'wifi_setting_ssid', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'wifiSettingUpdateId' => array('Label'=>'Wi-Fi Update Pending', 'Style'=>LABEL, 'dbFieldName'=>'wifi_setting_update_id', 'onChange'=>'', 'Hidden'=>false, 'Enabled'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>true),
            'wifiActivationDate' => array('Label'=>'Wi-Fi Update Schedule', 'Style'=>DATE, 'dbFieldName'=>'wifi_activation_date', 'onChange'=>'', 'Hidden'=>false, 'Enabled'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'firmwareVersion' => array('Label'=>'RTOS Version', 'Style'=>OPTIONS, 'sql'=>BaseController::$FIRMWARESQL, 'dbFieldName'=>'firmware_version', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'firmwareUpdateId' => array('Label'=>'RTOS Update Pending', 'Style'=>LABEL, 'dbFieldName'=>'firmware_update_id', 'onChange'=>'', 'Hidden'=>false, 'Enabled'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>true),
            'firmwareActivationDate' => array('Label'=>'RTOS Update Schedule', 'Style'=>DATE, 'dbFieldName'=>'firmware_activation_date', 'onChange'=>'', 'Hidden'=>false, 'Enabled'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'bleFirmwareVersion' => array('Label'=>'BLE Version', 'Style'=>OPTIONS, 'sql'=>BaseController::$FIRMWARESQL, 'dbFieldName'=>'ble_firmware_version', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'bleFirmwareUpdateId' => array('Label'=>'BLE Update Pending', 'Style'=>LABEL, 'dbFieldName'=>'ble_firmware_update_id', 'onChange'=>'', 'Hidden'=>false, 'Enabled'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>true),
            'bleFirmwareActivationDate' => array('Label'=>'BLE Update Schedule', 'Style'=>DATE, 'dbFieldName'=>'ble_firmware_activation_date', 'onChange'=>'', 'Hidden'=>false, 'Enabled'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'hardwareConfigurationUpdateId' => array('Label'=>'Hardware Configuration Update Pending', 'Style'=>LABEL, 'dbFieldName'=>'hardware_configuration_update_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>true),
            'batteryVoltage' => array('Label'=>'Battery Voltage (V)', 'Style'=>TEXTFIELD, 'dbFieldName'=>'battery_voltage', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'colorClass'=>BaseController::$COLORCLASSES),
            'sanitizationCounter' => array('Label'=>'Dispenses Remaining', 'Style'=>TEXTFIELD, 'dbFieldName'=>'sanitization_counter', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'colorClass'=>BaseController::$COLORCLASSES),
            'isDeleted' => array('Label'=>'Deleted', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'dbFieldName'=>'is_deleted', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdBy' => array('Label'=>'Created By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'created_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Created At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedBy' => array('Label'=>'Modified By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'modified_by', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        $orderByIndex = (($this->hasEditPermission)?1:0);
        return array(
            'name'=>'Dispensers',
            'showInNav'=>true,
            'bulkAction'=>true,
            'uploadOption'=>true,
            'showDeleted'=>false,
            'orderByIndex'=>$orderByIndex,
            'orderByColumn'=>'name',
            'order'=>'asc'
        );
    }

    public function getAdditionalFilter() {
        return 'Include Inactive? ';
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'onChange'=>'setDepartment(\'organization_id\', \'department_id\'); setDispenserGroup(\'organization_id\', \'dispenser_group_id\');'),
            'department_id'=>array('Label'=>'Department', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DEPARMENTSQL, 'organization_id'), 'Enabled'=>false),
            'dispenser_group_id'=>array('Label'=>'Group', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id')),
            'dispenser_model_id'=>array('Label'=>'Model', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERMODELSQL),
            'liquid_threshold_id'=>array('Label'=>'Liquid Threshold', 'Style'=>OPTIONS, 'sql'=>BaseController::$LIQUIDTHRESHOLDSQL),
            'status'=>array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$DISPENSERSTATUS, 'Multiple'=>true),
            'battery_status'=>array('Label'=>'Battery Status', 'Style'=>OPTIONS, 'data'=>BaseController::$BATTERYSTATUS, 'Multiple'=>true),
            'sanitization_counter'=>array('Label'=>'Liquid Status', 'Style'=>OPTIONS, 'data'=>BaseController::$BATTERYSTATUS, 'Multiple'=>true)
        );
    }

    public function getBulkActionOptions() {
        return array(
            'update_organization_department'=>array('Label'=>'Organization, Department & Group', 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'function'=>'getOrgDeptOptionHtml', 'checkRole'=>false),
            'update_ota_firmware'=>array('Label'=>'RTOS Firmware Update', 'sql'=>BaseController::$RTOSFIRMWARESQL, 'function'=>'getFirmwareOptionHtml', 'checkRole'=>true),
            'update_ble_firmware'=>array('Label'=>'BLE Firmware Update', 'sql'=>BaseController::$BLEFIRMWARESQL, 'function'=>'getBleFirmwareOptionHtml', 'checkRole'=>true),
            'update_configuration'=>array('Label'=>'Update Scan Parameters', 'sql'=>BaseController::$DISPENSERCONFIGURATIONSQL, 'function'=>'getConfigurationOptionHtml', 'checkRole'=>true),
            'update_status'=>array('Label'=>'Update Status', 'data'=>BaseController::$DISPENSERSTATUS, 'function'=>'getStatusOptionHtml', 'checkRole'=>false),
            'update_wifi_settings'=>array('Label'=>'Update Wi-Fi Settings', 'sql'=>BaseController::getFilteredSqlForOrganization('select id as value, ssid as name from wifi_setting where is_deleted=0', 'organization_id'), 'function'=>'getWifiSettingOptionHtml', 'checkRole'=>false),
            'update_model'=>array('Label'=>'Update Model', 'sql'=>BaseController::$DISPENSERMODELSQL, 'function'=>'getModelOptionHtml', 'checkRole'=>false),
            'update_liquid_threshold'=>array('Label'=>'Update Liquid Threshold', 'sql'=>BaseController::$LIQUIDTHRESHOLDSQL, 'function'=>'getLiquidThresholdOptionHtml', 'checkRole'=>false),
            'update_hardware_configuration'=>array('Label'=>'Update Hardware Configuration', 'sql'=>BaseController::$HARDWARECONFIGURATIONSQL, 'function'=>'getHardwareConfigurationOptionHtml', 'checkRole'=>true)
        );
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $this->hasEditPermission = $editPermission;
        if (isset($params['organizationId'])) {
            $dispenserOptions = array();
            $organizationIdList = "";
            if (!empty($params['organizationId'])) {
                $organizationIdList = $params['organizationId'];
            } else {
                $organizationIdList = implode(",", $_SESSION['organizationIdList']);
            }
            $dispenserOptions = Dispenser::getDispensersByOrganization($organizationIdList);
            $dispenserOptions = array_flip($dispenserOptions);
            $response = array('success'=>1, 'data'=>$dispenserOptions);
            echo json_encode($response);
        } else {
            $columns = $this->getColumnSpecs();
            $topFilters = $this->getTopFilters();
            $topOptions = $this->getTopOptions();
            $bulkActionOptions = $this->getBulkActionOptions();
            if (method_exists($this, 'getAdditionalFilter')) {
                $getAdditionalFilter = $this->getAdditionalFilter();
            }
            if ($this->ajax) {
                $dbcolumns = $this->getDbFields();
                include VIEW.'jsonDataList.php';
            } else {
                include VIEW.'listViewBulkActionDispenser.php';
            }
        }
    }

    public function showEntity($id, $type, $editPermission=false, $deletePermission=false) {
        $this->hasEditPermission = $editPermission;
        $columns = $this->getColumnSpecs();
        $object = new ExtendedDispenser();
        $entity = $object->get($id, null, true);
        $topOptions = $this->getTopOptions();
        $getLastDispenseEvent = "";
        $getLastTaggedUserEvent = "";
        if (in_array('Untagged Hygiene Events', $_SESSION['moduleAccess'])) {
            $getLastDispenseEvent = DispenserTagActivity::getLastDispenseEvent(null, null, $id);
            $getLastTaggedUserEvent = DispenserTagActivity::getLastTaggedUserEvent($id);
        }
        include VIEW.'listEntityDispenser.php';
    }

    public function editEntity($id, $type) {
        $columns = $this->getColumnSpecs();
        $object = new ExtendedDispenser();
        $entity = $object->get($id, null, true);
        $topOptions = $this->getTopOptions();
        $dispenserDetailEntity = DispenserDetail::getByDispenserId($id);
        include VIEW.'editEntityDispenser.php';
    }

    public function createDispenserAndDetail($id, $type, $params, $files) {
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
                $groupOldValue = $entity->dispenserGroupId;
                $liquidThresholdOldValue = $entity->liquidThresholdId;
                $oldValue = $entity->toJSON($entity);
                foreach ($params as $attribute=>$value) {
                    if ($attribute != SAVE && property_exists($entity, $attribute)) {
                        if ($attribute == 'configurationId' && $entity->$attribute != $value) {
                            $entity->configurationUpdateId = $value;
                        }
                        $entity->$attribute = $value;
                    }
                }
                $entity = $this->updateEntityDates($entity);
                if ($id >= 1) {
                    $method = 'PUT';
                }
                $newLiquidThreshold = LiquidThreshold::get($entity->liquidThresholdId);
                if ($method == 'PUT' && $liquidThresholdOldValue != $entity->liquidThresholdId) {
                    $oldLiquidThreshold = LiquidThreshold::get($liquidThresholdOldValue);
                    $entity->sanitizationCounter = $newLiquidThreshold->maxDipenseCount - ($oldLiquidThreshold->maxDipenseCount - $entity->sanitizationCounter);
                } else if ($method == 'POST') {
                    $entity->sanitizationCounter = $newLiquidThreshold->maxDipenseCount;
                }
                $res = $entity->save();
                if ($res === true) {
                    if ($groupOldValue != $entity->dispenserGroupId) {
                        $dispenserGroup = DispenserGroup::get($entity->dispenserGroupId);
                        Dispenser::updateCompliantEvent(null, $entity->id, $dispenserGroup->compliantEvents);
                    }
                    $this->createAdminEntry($id, $method, $className, $oldValue, $entity);

                    $oldDetailEntity = '';
                    $detailEntity = $this->getDispenserDetail($entity->id);
                    if ($detailEntity->id > 0) {
                        $oldDetailEntity = unserialize(serialize($detailEntity));
                        $oldDetailEntity = $oldDetailEntity->toJSON($oldDetailEntity);
                    }
                    $hardwareConfigurationId = '';
                    if (!empty($params['hardwareConfigurationId'])) {
                        $hardwareConfigurationId = $params['hardwareConfigurationId'];
                    }
                    $detailEntity = $this->createDispenserDetail($detailEntity, $entity->id, $entity->macAddress, $hardwareConfigurationId);
                    $this->createAdminEntry($detailEntity->id, $method, $detailEntity::class, $oldDetailEntity, $detailEntity);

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

    public function saveEntity($id, $type, $params, $files) {
        if (!empty($params['updateAction'])) {
            $this->handleUpdateAction($params);
        } else if (!empty($params['bulkUpload'])) {
            $this->handleBulkUpload($params, $files);
        } else {
            $this->createDispenserAndDetail($id, $type, $params, $files);
        }
    }

    protected function updateOrganizationDepartment($listValues, $conditionalField, $updateFields) {
        $response = Dispenser::updateByField($listValues, $conditionalField, $updateFields);
        if (array_key_exists('update_dispenser_group', $updateFields)) {
            $dispenserGroup = DispenserGroup::get($updateFields['update_dispenser_group']);
            Dispenser::updateCompliantEvent(null, $listValues, $dispenserGroup->compliantEvents);
        }
        return $response;
    }

    protected function updateFirmware($listValues, $conditionalField, $updateFields) {
        return Dispenser::updateByField($listValues, $conditionalField, $updateFields);
    }

    protected function updateConfiguration($listValues, $conditionalField, $updateFields) {
        return Dispenser::updateByField($listValues, $conditionalField, $updateFields);
    }

    protected function updateStatus($listValues, $conditionalField, $updateFields) {
        return Dispenser::updateByField($listValues, $conditionalField, $updateFields);
    }

    protected function updateWifiSetting($listValues, $conditionalField, $updateFields) {
        return DispenserDetail::updateByField($listValues, 'dispenser_id', $updateFields);
    }

    protected function updateHardwareConfiguration($listValues, $conditionalField, $updateFields) {
        return DispenserDetail::updateByField($listValues, 'dispenser_id', $updateFields);
    }

    protected function updateDispenserGroup($listValues, $conditionalField, $updateFields) {
        $response = Dispenser::updateByField($listValues, $conditionalField, $updateFields);
        if (array_key_exists('update_dispenser_group', $updateFields)) {
            $dispenserGroup = DispenserGroup::get($updateFields['update_dispenser_group']);
            Dispenser::updateCompliantEvent(null, $listValues, $dispenserGroup->compliantEvents);
        }
        return $response;
    }

    protected function updateDispenserModel($listValues, $conditionalField, $updateFields) {
        $dispenserModel = $updateFields['update_dispenser_model'];
        $newDispenserModel = DispenserModel::get($dispenserModel);
        $idsList = explode(',', $listValues);
        foreach ($idsList as $dispenerId) {
            $dispenser = Dispenser::get($dispenerId);
            $dispenser->dispenserModelId = $dispenserModel;
            $dispenser->save();
        }
        return true;
    }

    protected function updateLiquidThreshold($listValues, $conditionalField, $updateFields) {
        $liquidThreshold = $updateFields['update_liquid_threshold'];
        $newLiquidThreshold = LiquidThreshold::get($liquidThreshold);
        $idsList = explode(',', $listValues);
        foreach ($idsList as $dispenerId) {
            $dispenser = Dispenser::get($dispenerId);
            $oldLiquidThreshold = LiquidThreshold::get($dispenser->liquidThresholdId);
            $dispenser->sanitizationCounter = $newLiquidThreshold->maxDipenseCount - ($oldLiquidThreshold->maxDipenseCount - $dispenser->sanitizationCounter);
            $dispenser->liquidThresholdId = $liquidThreshold;
            $dispenser->save();
        }
        return true;
    }

    private function handleBulkUpload($params, $files) {
        $organizationId = $params['uploadOrganizationId'];
        $departmentId = $params['uploadDepartmentId'];
        $dispenserModelId = $params['uploadDispenserModelId'];
        $liquidThresholdId = $params['uploadLiquidThresholdId'];
        $hardwareConfigurationId = $params['uploadHardwareConfigurationId'];
        $dispenserTypes = BaseController::$TYPEARRAY;
        $allLiquidThresholds = LiquidThreshold::getAll();
        foreach ($allLiquidThresholds as $liquidThreshold) {
            $liquidThresholdMaxCount[$liquidThreshold->id] = $liquidThreshold->maxDipenseCount;
        }

        $errorMsg = "";
        if ($files['uploadFile']['error'] == 0) {
            $tmpName = $files['uploadFile']['tmp_name'];
            if (($handle = fopen($tmpName, 'r')) !== FALSE) {
                $inc = 0;
                while (($data = fgetcsv($handle)) !== FALSE) {
                    $lineNo = $inc+1;
                    $error = false;
                    $data = array_map('trim', $data);
                    if ($inc == 0) {
                        $header = $data;
                    } else {
                        $dispenserGroup = DispenserGroup::find(array('name'=>$data[3]), DispenserGroup::$tableName, DispenserGroup::$fieldMap);
                        if (empty($data[3]) || (!empty($data[3]) && !$dispenserGroup)) {
                            $error = true;
                            $errorMsg .= 'Group ';
                        }
                        if (!$error) {
                            $oldEntity = null;
                            if (strlen($data[1]) > 17) {
                                $data[1] = substr($data[1], -17);
                            }
                            $entity = $this->getDispenserObject($data[1]);
                            if ($entity->id > 0) {
                                $oldEntity = unserialize(serialize($entity));
                                $oldEntity = $oldEntity->toJSON($oldEntity);
                            }
                            $entity->name = $data[0];
                            $entity->serialNumber = $data[2];
                            $entity->dispenserModelId = $dispenserModelId;
                            $entity->liquidThresholdId = $liquidThresholdId;
                            $entity->description = $data[4];
                            $entity->dispenserGroupId = $dispenserGroup[0]->id;
                            $entity->configurationId = $params['uploadConfigurationId'];
                            $entity->status = 'Approval Pending';
                            $entity->sanitizationCounter = $liquidThresholdMaxCount[$liquidThresholdId];
                            $entity->organizationId = $organizationId;
                            $entity->departmentId = $departmentId;
                            $entity = $this->updateEntityDates($entity);
                            $res = $entity->save();
                            $this->createAdminEntry($entity->id, 'BULK_UPLOAD', $this->getModel(), $oldEntity, $entity);
                            $oldDetailEntity = '';
                            $detailEntity = $this->getDispenserDetail($entity->id);
                            if ($detailEntity->id > 0) {
                                $oldDetailEntity = unserialize(serialize($detailEntity));
                                $oldDetailEntity = $oldDetailEntity->toJSON($oldDetailEntity);
                            }
                            $detailEntity = $this->createDispenserDetail($detailEntity, $entity->id, $entity->macAddress, $hardwareConfigurationId);
                            $this->createAdminEntry($detailEntity->id, 'BULK_UPLOAD', $detailEntity::class, $oldDetailEntity, $detailEntity);
                        } else {
                            $errorMsg .= 'not found - line '.$lineNo.'<br>';
                        }
                    }
                    $inc++;
                }
            }
        }
        $response = new Response;
        if (!empty($errorMsg)) {
            $response->code = 1;
            $response->message = $errorMsg;
        } else {
            $response->code = 0;
            $response->message = "SUCCESS";
        }
        echo json_encode($response);
    }

    private function getDispenserObject($macAddress) {
        $object = new Dispenser();
        $entity = $object->find(array('mac_address'=>$macAddress), Dispenser::$tableName, Dispenser::$fieldMap);
        if (!$entity) {
            $entity = $object->get(-1);
            $entity->macAddress = $macAddress;
        } else {
            $entity = $entity[0];
        }
        return $entity;
    }

    private function getDispenserDetail($id) {
        $detailEntity = DispenserDetail::getByDispenserId($id);
        if ($detailEntity == null)
            $detailEntity = DispenserDetail::get(-1);
        return $detailEntity;
    }

    private function createDispenserDetail($detailEntity, $id, $macAddress, $hardwareConfigurationId=null) {
        $detailEntity->dispenserId = $id;
        $detailEntity->isActive = 1;
        $detailEntity->macAddressSha = sha1($macAddress);
        if (!empty($hardwareConfigurationId)) {
            $detailEntity->hardwareConfigurationId = $hardwareConfigurationId;
        }
        $detailEntity->save();
        return $detailEntity;
    }
}
?>
