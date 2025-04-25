<?php
require_once (DB_MODEL.'HardwareConfiguration.php');
require_once (DB_MODEL.'DispenserModel.php');
require_once (DB_MODEL.'Organization.php');

class HardwareConfigurationController extends BaseController {

    public function getModel() {
        return "HardwareConfiguration";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT hc.id, hc.name, hc.description, dispenser_model.name AS dispenser_model_id, ";
        $sql .= "CASE WHEN hc.wifi_enabled=0 THEN 'NO' WHEN hc.wifi_enabled=1 THEN 'YES' END AS wifi_enabled, ";
        $sql .= "CASE WHEN hc.ble_enabled=0 THEN 'NO' WHEN hc.ble_enabled=1 THEN 'YES' END AS ble_enabled, ";
        $sql .= "CASE WHEN hc.motion_sensor_enabled=0 THEN 'NO' WHEN hc.motion_sensor_enabled=1 THEN 'YES' END AS motion_sensor_enabled, ";
        $sql .= "CASE WHEN hc.led_enabled=0 THEN 'NO' WHEN hc.led_enabled=1 THEN 'YES' END AS led_enabled, ";
        $sql .= "CASE WHEN hc.is_deleted=0 THEN 'NO' WHEN hc.is_deleted=1 THEN 'YES' END AS is_deleted, ";
        $sql .= "CONCAT(c.first_name, ' ', c.last_name) AS created_by, hc.created_at, ";
        $sql .= "CONCAT(m.first_name, ' ', m.last_name) AS modified_by, hc.modified_at ";
        $sql .= "FROM hardware_configuration AS hc ";
        $sql .= "LEFT JOIN dispenser_model ON dispenser_model.id=hc.dispenser_model_id ";
        $sql .= "LEFT JOIN user AS c ON c.id=hc.created_by ";
        $sql .= "LEFT JOIN user AS m ON m.id=hc.modified_by ";
        $sql .= "WHERE hc.is_deleted=0";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'name' => array('Label'=>'Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'HardwareConfiguration', 'field'=>'id')),
            'description' => array('Label'=>'Notes', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'description', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'dispenserModelId' => array('Label'=>'Model', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERMODELSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_model_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'wifiEnabled' => array('Label'=>'Wi-Fi Enabled', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'Required'=>REQUIRED, 'dbFieldName'=>'wifi_enabled', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'bleEnabled' => array('Label'=>'BLE Enabled', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'dbFieldName'=>'ble_enabled', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'motionSensorEnabled' => array('Label'=>'Motion Sensor Enabled', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'dbFieldName'=>'motion_sensor_enabled', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'ledEnabled' => array('Label'=>'LED Enabled', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'dbFieldName'=>'led_enabled', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'isDeleted' => array('Label'=>'Is Deleted', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'dbFieldName'=>'is_deleted', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdBy' => array('Label'=>'Created By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'created_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Created At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedBy' => array('Label'=>'Modified By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'modified_by', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Hardware Configuration',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'name',
            'order'=>'asc'
        );
    }

    public function getTopFilters() {
        return array();
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $this->hasEditPermission = $editPermission;
        if (isset($params['dispenserModelId'])) {
            $hardwareConfigurationOptions = array();
            $hardwareConfigurationCombinations = array();
            if (!empty($params['organizationId'])) {
                $moduleAccessLevel = Organization::getModuleAccessLevelByOrganizationId($params['organizationId']);
                foreach (BaseController::$moduleAccessHardwareConfigurationMapping as $accessLevel=>$hardwareConfigurationCombination) {
                    if ($accessLevel <= $moduleAccessLevel) {
                        $hardwareConfigurationCombinations[] = $hardwareConfigurationCombination;
                    }
                }
            }
            $hardwareConfigurationOptions = HardwareConfiguration::getHardwareConfigurationByModel($params['dispenserModelId'], $hardwareConfigurationCombinations);
            $hardwareConfigurationOptions = array_flip($hardwareConfigurationOptions);
            $response = array('success'=>1, 'data'=>$hardwareConfigurationOptions);
            echo json_encode($response);
        } else {
            parent::showList($type, $editPermission, $deletePermission, $ajax, $params);
        }
    }
}
?>
