<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'DispenserDetail.php';

class Dispenser extends BaseModel {

    public static $tableName = 'dispenser';
    public static $fieldMap = array('id'=>'id', 'macAddress'=>'mac_address', 'serialNumber'=>'serial_number', 'dispenserModelId'=>'dispenser_model_id',
        'liquidThresholdId'=>'liquid_threshold_id', 'name'=>'name', 'description'=>'description', 'organizationId'=>'organization_id',
        'departmentId'=>'department_id', 'dispenserGroupId'=>'dispenser_group_id', 'status'=>'status', 'configurationId'=>'configuration_id',
        'configurationUpdateId'=>'configuration_update_id', 'firmwareVersion'=>'firmware_version', 'firmwareUpdateId'=>'firmware_update_id',
        'firmwareActivationDate'=>'firmware_activation_date', 'bleFirmwareVersion'=>'ble_firmware_version', 'bleFirmwareUpdateId'=>'ble_firmware_update_id',
        'bleFirmwareActivationDate'=>'ble_firmware_activation_date', 'sanitizationCounter'=>'sanitization_counter', 'batteryVoltage'=>'battery_voltage',
        'batteryStatus'=>'battery_status', 'lastApiCallReceived'=>'last_api_call_received', 'isDeleted'=>'is_deleted', 'compliantEvents'=>'compliant_events',
        'createdBy'=>'created_by', 'createdAt'=>'created_at', 'modifiedBy'=>'modified_by', 'modifiedAt'=>'modified_at');
    public static $searchFields = "`name`, `description`";

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $macAddress
    **/
    var $macAddress;
    /**
    *@var $serialNumber
    **/
    var $serialNumber;
    /**
    *@var $dispenserModelId
    **/
    var $dispenserModelId;
    /**
    *@var $liquidThresholdId
    **/
    var $liquidThresholdId;
    /**
    *@var $dispenserType
    **/
    var $dispenserType;
    /**
    *@var $name
    **/
    var $name;
    /**
    *@var $description
    **/
    var $description;
    /**
    *@var $organizationId
    **/
    var $organizationId;
    /**
    *@var $departmentId
    **/
    var $departmentId;
    /**
    *@var $dispenserGroupId
    **/
    var $dispenserGroupId;
    /**
    *@var $status
    **/
    var $status;
    /**
    *@var $configurationId
    **/
    var $configurationId;
    /**
    *@var $configurationUpdateId
    **/
    var $configurationUpdateId;
    /**
    *@var $firmwareVersion
    **/
    var $firmwareVersion;
    /**
    *@var $firmwareUpdateId
    **/
    var $firmwareUpdateId;
    /**
    *@var $firmwareActivationDate
    **/
    var $firmwareActivationDate;
    /**
    *@var $bleFirmwareVersion
    **/
    var $bleFirmwareVersion;
    /**
    *@var $bleFirmwareUpdateId
    **/
    var $bleFirmwareUpdateId;
    /**
    *@var $bleFirmwareActivationDate
    **/
    var $bleFirmwareActivationDate;
    /**
    *@var $sanitizationCounter
    **/
    var $sanitizationCounter;
    /**
    *@var $batteryVoltage
    **/
    var $batteryVoltage;
    /**
    *@var $batteryStatus
    **/
    var $batteryStatus;
    /**
    *@var $lastApiCallReceived
    **/
    var $lastApiCallReceived;
    /**
    *@var $isDeleted
    **/
    var $isDeleted;
    /**
    *@var $compliantEvents
    **/
    var $compliantEvents;
    /**
    *@var $createdBy
    **/
    var $createdBy;
    /**
    *@var $createdAt
    **/
    var $createdAt;
    /**
    *@var $modifiedBy
    **/
    var $modifiedBy;
    /**
    *@var $modifiedAt
    **/
    var $modifiedAt;


    public function __construct($values = array()) {
        foreach($values as $k => $v)
            $this->$k = $v;
        return $this;
    }

    public static function getTableName() {
        return self::$tableName;
    }

    public static function getFieldMap() {
        return self::$fieldMap;
    }

    /**
     *initializes an Dispenser object
     *validates that all necessary field values are provided
     *@param $id integer the Dispenser id; pass an id <0 to get an empty Dispenser object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['macAddress'])
                && isset($values['status'])
                && isset($values['isDeleted'])
                && isset($values['createdBy'])
                && isset($values['createdAt'])
            ) {
                $dispenser = new Dispenser($values);
                return $dispenser;
            }//end if all required values are set
        }//end if $values is an array
        if(isset($id) && $id < 0)
            return new Dispenser;//return an empty object
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select d.id, d.mac_address, d.serial_number, dispenser_model.name AS dispenser_model_id,";
            $sql .= " liquid_threshold.name AS liquid_threshold_id, d.name, d.description, o.name as organization_id,";
            $sql .= " dept.name as department_id, dispenser_group.name AS dispenser_group_id, d.status, dc1.name as configuration_id, firmware_version,";
            $sql .= " CASE WHEN d.configuration_update_id is not null AND d.configuration_update_id>0 THEN 'Yes' ELSE 'No' END AS configuration_update_id,";
            $sql .= " CASE WHEN d.firmware_update_id is not null THEN CASE WHEN d.firmware_activation_date!=0 AND d.firmware_activation_date>NOW() THEN CONCAT('Scheduled for ', d.firmware_activation_date) ELSE 'Yes' END ELSE 'No' END AS firmware_update_id,";
            $sql .= " CASE WHEN d.ble_firmware_update_id is not null THEN CASE WHEN d.ble_firmware_activation_date!=0 AND d.ble_firmware_activation_date>NOW() THEN CONCAT('Scheduled for ', d.ble_firmware_activation_date) ELSE 'Yes' END ELSE 'No' END AS ble_firmware_update_id,";
            $sql .= " CASE WHEN d.sanitization_counter<0 THEN 0 ELSE d.sanitization_counter END AS sanitization_counter,";
            $sql .= " d.ble_firmware_version, d.firmware_activation_date, d.ble_firmware_activation_date, d.battery_voltage, d.last_api_call_received,";
            $sql .= " CASE WHEN d.battery_status=0 THEN 'CRITICAL' WHEN d.battery_status=1 THEN 'LOW' WHEN d.battery_status=2 THEN 'GOOD' END AS battery_status,";
            $sql .= " CASE WHEN d.is_deleted=0 THEN 'NO' WHEN d.is_deleted=1 THEN 'YES' END AS is_deleted, d.compliant_events,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, d.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, d.modified_at from ".Dispenser::$tableName. " d";
            $sql .= " LEFT JOIN organization o ON o.id = d.organization_id";
            $sql .= " LEFT JOIN department dept ON dept.id = d.department_id";
            $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=d.dispenser_group_id";
            $sql .= " LEFT JOIN user c ON c.id=d.created_by";
            $sql .= " LEFT JOIN user m ON m.id=d.modified_by";
            $sql .= " LEFT JOIN dispenser_configuration dc1 ON dc1.id=d.configuration_id";
            $sql .= " LEFT JOIN dispenser_model ON dispenser_model.id=d.dispenser_model_id";
            $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=d.liquid_threshold_id";
            $sql .= " WHERE d.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Dispenser);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the dispenser
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select d.id, d.mac_address, d.serial_number, dispenser_model.name AS dispenser_model_id,";
            $sql .= " liquid_threshold.name AS liquid_threshold_id, d.name, d.description, o.name as organization_id,";
            $sql .= " dept.name as department_id, dispenser_group.name AS dispenser_group_id, d.status, dc1.name as configuration_id, firmware_version,";
            $sql .= " CASE WHEN d.configuration_update_id is not null AND d.configuration_update_id>0 THEN 'Yes' ELSE 'No' END AS configuration_update_id,";
            $sql .= " CASE WHEN d.firmware_update_id is not null THEN CASE WHEN d.firmware_activation_date!=0 AND d.firmware_activation_date>NOW() THEN CONCAT('Scheduled for ', d.firmware_activation_date) ELSE 'Yes' END ELSE 'No' END AS firmware_update_id,";
            $sql .= " CASE WHEN d.ble_firmware_update_id is not null THEN CASE WHEN d.ble_firmware_activation_date!=0 AND d.ble_firmware_activation_date>NOW() THEN CONCAT('Scheduled for ', d.ble_firmware_activation_date) ELSE 'Yes' END ELSE 'No' END AS ble_firmware_update_id,";
            $sql .= " CASE WHEN d.sanitization_counter<0 THEN 0 ELSE d.sanitization_counter END AS sanitization_counter,";
            $sql .= " d.ble_firmware_version, d.firmware_activation_date, d.ble_firmware_activation_date, d.battery_voltage, d.last_api_call_received,";
            $sql .= " CASE WHEN d.battery_status=0 THEN 'CRITICAL' WHEN d.battery_status=1 THEN 'LOW' WHEN d.battery_status=2 THEN 'GOOD' END AS battery_status,";
            $sql .= " CASE WHEN d.is_deleted=0 THEN 'NO' WHEN d.is_deleted=1 THEN 'YES' END AS is_deleted, d.compliant_events,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, d.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, d.modified_at from ".Dispenser::$tableName. " d";
            $sql .= " LEFT JOIN organization o ON o.id = d.organization_id";
            $sql .= " LEFT JOIN department dept ON dept.id = d.department_id";
            $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=d.dispenser_group_id";
            $sql .= " LEFT JOIN user c ON c.id=d.created_by";
            $sql .= " LEFT JOIN user m ON m.id=d.modified_by";
            $sql .= " LEFT JOIN dispenser_configuration dc1 ON dc1.id=d.configuration_id";
            $sql .= " LEFT JOIN dispenser_model ON dispenser_model.id=d.dispenser_model_id";
            $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=d.liquid_threshold_id";
            $sql .= " ORDER BY d.id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Dispenser);
    }

    public static function updateCompliantEvent($groupId=array(), $dispenserId=array(), $compliantEvent=3) {
        $conn = DbUtil::connect();
        $sql = "UPDATE dispenser SET compliant_events=".$compliantEvent." WHERE id>0";
        if (!empty($groupId)) {
            $sql .= " AND dispenser_group_id in (".$groupId.")";
        }
        if (!empty($dispenserId)) {
            $sql .= " AND id in (".$dispenserId.")";
        }
        $res = DbUtil::insertRecord($conn, $sql);
        mysqli_close($conn);
    }

    public static function getDispenserByMac($macAddress) {
        $dispenser = null;
        $conn = DbUtil::connect();
        $sql = "SELECT * FROM ".self::$tableName;
        $sql .= " where id in (SELECT dispenser_id from ".DispenserDetail::$tableName." WHERE `mac_address_sha`='".$macAddress."')";
        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Dispenser);
        if ($list !== false && !empty($list)) {
            $dispenser = $list[0];
        }
        return $dispenser;
    }

    public static function getDispensersByOrganization($organizationIdsList) {
        $dispenserList = array();
        $conn = DbUtil::connect();
        $sql = "SELECT `id`, `name` FROM ".self::$tableName." where `status`!='Inactive'";
        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id in (".$organizationIdsList.")";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        while ($rec = $res->fetch_assoc()) {
            $dispenserList[$rec['id']] = $rec['name'];
        }
        return $dispenserList;
    }

    public static function updateDispenserForConfigurationChange($configurationId) {
        $conn = DbUtil::connect();
        $sql = "update ".self::$tableName;
        $sql .= " set configuration_update_id=".$configurationId." where configuration_id=".$configurationId." and configuration_update_id is null;";
        $res = DbUtil::insertRecord($conn, $sql);
        if ($res !== true) {
            $res = $conn->error;
        }
        mysqli_close($conn);
        return $res;
    }

    public function isUpdateAvailable() {
        if ($this->configurationUpdateId)
            return true;
        $currentTime = date("Y-m-d H:i:s");
        if ($this->firmwareUpdateId && $this->firmwareActivationDate && $this->firmwareActivationDate <= $currentTime)
            return true;
        if ($this->bleFirmwareUpdateId && $this->bleFirmwareActivationDate && $this->bleFirmwareActivationDate <= $currentTime)
            return true;
        $dispenserDetail = DispenserDetail::getByDispenserId($this->id);
        if ($dispenserDetail->wifiSettingUpdateId && $dispenserDetail->wifiActivationDate && $dispenserDetail->wifiActivationDate <= $currentTime)
            return true;
        if ($dispenserDetail->hardwareConfigurationUpdateId)
            return true;
        return false;
    }

    public static function getOfflineDeviceCount($organizationIdsList) {
        $conn = DbUtil::connect();

        $sql = "SELECT COUNT(*) AS offline_device_count FROM dispenser ";
        $sql .= " WHERE (last_api_call_received<='".date('Y-m-d H:i:s')."' - INTERVAL 2 HOUR OR last_api_call_received IS NULL) ";
        $sql .= " AND is_deleted=0 AND status!='Inactive' AND organization_id IN (".$organizationIdsList.")";

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $offlineDeviceCount = $res->fetch_assoc()) {
            return $offlineDeviceCount['offline_device_count'];
        }
        return 0;
    }

    public static function getLowBatteryCount($organizationIdsList) {
        $conn = DbUtil::connect();

        $sql = "SELECT COUNT(*) AS low_battery_count FROM dispenser";
        $sql .= " WHERE status!='Inactive' AND battery_status=0 AND is_deleted=0 AND organization_id IN (".$organizationIdsList.")";

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $lowBatteryCount = $res->fetch_assoc()) {
            return $lowBatteryCount['low_battery_count'];
        }
        return 0;
    }

    public static function getLowLiquidLevelCount($organizationIdsList, $liquidLevel) {
        $conn = DbUtil::connect();

        $sql = "SELECT COUNT(dispenser.id) AS low_liquid_level_count FROM dispenser";
        $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id";
        $sql .= " WHERE dispenser.status!='Inactive' AND dispenser.is_deleted=0 AND dispenser.sanitization_counter<=liquid_threshold.".$liquidLevel;
        $sql .= " AND dispenser.organization_id IN (".$organizationIdsList.")";

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $lowLiquidLevelCount = $res->fetch_assoc()) {
            return $lowLiquidLevelCount['low_liquid_level_count'];
        }
        return 0;
    }

    public static function getCriticalLiquidCountByDepartment($organizationId, $liquidLevel) {
        $conn = DbUtil::connect();
        $departmentList = array();

        $additionalCondition = '';
        if ($liquidLevel == 'low_liquid_threshold') {
            $additionalCondition = " AND dispenser.sanitization_counter>liquid_threshold.critical_liquid_threshold";
        }
        $sql = "SELECT SUM(CASE WHEN dispenser.sanitization_counter<=liquid_threshold.".$liquidLevel.$additionalCondition." AND liquid_threshold.dispenser_type=0 THEN 1 ELSE 0 END) AS sanitizeDispenserCount,";
        $sql .= " SUM(CASE WHEN dispenser.sanitization_counter<=liquid_threshold.".$liquidLevel.$additionalCondition." AND liquid_threshold.dispenser_type=1 THEN 1 ELSE 0 END) AS soapDispenserCount,";
        $sql .= " (CASE WHEN department.name IS NULL THEN 'Default' ELSE department.name END) AS name FROM dispenser";
        $sql .= " LEFT JOIN department ON department.id=dispenser.department_id";
        $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id";
        $sql .= " WHERE dispenser.organization_id=".$organizationId." AND dispenser.is_deleted=0 AND dispenser.status!='Inactive'";
        $sql .= " GROUP BY dispenser.department_id";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                if (!empty($rec['sanitizeDispenserCount']) || !empty($rec['soapDispenserCount'])) {
                    $departmentList['name'][] = $rec['name'];
                    $departmentList['sanitizeDispenserCount'][] = $rec['sanitizeDispenserCount'];
                    $departmentList['soapDispenserCount'][] = $rec['soapDispenserCount'];
                }
            }
        }
        return $departmentList;
    }

    public static function getCriticalBatteryCountByDepartment($organizationId, $batteryLevel) {
        $conn = DbUtil::connect();
        $departmentList = array();

        $sql = "SELECT SUM(CASE WHEN liquid_threshold.dispenser_type=0 THEN 1 ELSE 0 END) AS sanitizeDispenserCount,";
        $sql .= " SUM(CASE WHEN liquid_threshold.dispenser_type=1 THEN 1 ELSE 0 END) AS soapDispenserCount,";
        $sql .= " (CASE WHEN department.name IS NULL THEN 'Default' ELSE department.name END) AS name FROM dispenser";
        $sql .= " LEFT JOIN department ON department.id=dispenser.department_id";
        $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id";
        $sql .= " WHERE dispenser.organization_id=".$organizationId." AND dispenser.is_deleted=0 AND dispenser.status!='Inactive' AND dispenser.battery_status=".$batteryLevel;
        $sql .= " GROUP BY dispenser.department_id";
        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                if (!empty($rec['sanitizeDispenserCount']) || !empty($rec['soapDispenserCount'])) {
                    $departmentList['name'][] = $rec['name'];
                    $departmentList['sanitizeDispenserCount'][] = $rec['sanitizeDispenserCount'];
                    $departmentList['soapDispenserCount'][] = $rec['soapDispenserCount'];
                }
            }
        }
        return $departmentList;
    }

    public static function getDispenserMaintenanceByDepartmentData($organizationId) {
        $conn = DbUtil::connect();
        $departmentList = array();

        $sql = "SELECT SUM(CASE WHEN dispenser.battery_status=0 THEN 1 ELSE 0 END) AS criticalBatteryCount,";
        $sql .= " SUM(CASE WHEN dispenser.sanitization_counter<=liquid_threshold.critical_liquid_threshold THEN 1 ELSE 0 END) AS criticalLiquidCount,";
        $sql .= " SUM(CASE WHEN dispenser.last_api_call_received<='".date('Y-m-d H:i:s')."' - INTERVAL 2 HOUR OR last_api_call_received IS NULL THEN 1 ELSE 0 END) AS offlineDispenseCount,";
        $sql .= " (CASE WHEN department.name IS NULL THEN 'Default' ELSE department.name END) AS name FROM dispenser";
        $sql .= " LEFT JOIN department ON department.id=dispenser.department_id";
        $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id";
        $sql .= " WHERE dispenser.organization_id=".$organizationId." AND dispenser.is_deleted=0 AND dispenser.status!='Inactive'";
        $sql .= " GROUP BY dispenser.department_id ORDER BY name ASC";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                if (!empty($rec['criticalBatteryCount']) || !empty($rec['criticalLiquidCount']) || !empty($rec['offlineDispenseCount'])) {
                    $departmentList['name'][] = $rec['name'];
                    $departmentList['data']['Critical Battery'][] = $rec['criticalBatteryCount'];
                    $departmentList['data']['Critical Liquid'][] = $rec['criticalLiquidCount'];
                    $departmentList['data']['Offline Dispenser'][] = $rec['offlineDispenseCount'];
                }
            }
        }
        return $departmentList;
    }

    public static function getActiveDeviceCount($organizationIdsList) {
        $conn = DbUtil::connect();

        $sql = "SELECT COUNT(*) AS active_device_count FROM dispenser ";
        $sql .= " WHERE status!='Inactive' AND is_deleted=0 AND organization_id IN (".$organizationIdsList.")";

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $activeDeviceCount = $res->fetch_assoc()) {
            return $activeDeviceCount['active_device_count'];
        }
        return 0;
    }

    public static function updateByField($listValues, $conditionalField, $updateFields) {
        $conn = DbUtil::connect();
        $updateFieldMapping = array(
            "update_organization_id"=>"organization_id", "update_department_id"=>"department_id", "update_firware_id"=>"firmware_update_id",
            "update_firmware_datetime"=>"firmware_activation_date", "update_configuration"=>"configuration_update_id", "update_status"=>"status",
            "update_dispenser_group"=>"dispenser_group_id", "update_ble_firware_id"=>"ble_firmware_update_id",
            "update_ble_firmware_datetime"=>"ble_firmware_activation_date", "update_dispenser_model"=>"dispenser_model_id");

        $sql = "UPDATE ".self::$tableName." set ";
        foreach ($updateFields as $key=>$value) {
            if ($key == 'rtosTimeZoneOffset' || $key == 'bleTimeZoneOffset') {
                continue;
            }
            if ($key == 'update_firmware_datetime') {
                $value = date("Y-m-d H:i:s", strtotime($value." ".$updateFields['rtosTimeZoneOffset']." minutes"));
            }
            if ($key == 'update_ble_firmware_datetime') {
                $value = date("Y-m-d H:i:s", strtotime($value." ".$updateFields['bleTimeZoneOffset']." minutes"));
            }
            if (array_key_exists($key, $updateFieldMapping)) {
                $sql .= $updateFieldMapping[$key]."='".$value."', ";
            } else {
                $sql .= $key."='".$value."', ";
            }
        }
        $sql = rtrim($sql, ", ");
        $sql .= " WHERE ".$conditionalField." in (".$listValues.")";
        $res = DbUtil::insertRecord($conn, $sql);
        if ($res !== true) {
            $res = $conn->error;
        }
        mysqli_close($conn);
        return $res;
    }

    public static function getScanMissedCounter($dispenserGroupId) {
        $conn = DbUtil::connect();
        $sql = "SELECT SUM(counter)-1 AS ScanMissedCounter FROM (SELECT CASE WHEN dc.sleep_trigger='Never' THEN 3 ";
        $sql .= "ELSE CASE WHEN dc.sleep_trigger='Timeout' AND CEIL(dc.inactivity_timeout/dc.interscan_period)<3 ";
        $sql .= "THEN CEIL(dc.inactivity_timeout/dc.interscan_period) ELSE 3 END END AS counter ";
        $sql .= "FROM dispenser d LEFT JOIN dispenser_configuration dc ON dc.id=d.configuration_id WHERE d.dispenser_group_id=".$dispenserGroupId.") AS MissedCounter";
        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $rec = $res->fetch_assoc()) {
            return $rec['ScanMissedCounter'];
        }
        return 3;
    }

    public static function getActiveDipenserCount($groupId=null) {
        $dispenerIds = "";
        $conn = DbUtil::connect();

        $sql = "SELECT GROUP_CONCAT(id) AS ids FROM dispenser ";
        $sql .= " WHERE (last_api_call_received>='".date('Y-m-d H:i:s')."' - INTERVAL 2 HOUR) ";
        $sql .= " AND is_deleted=0 AND status='Approved'";
        if (!empty($groupId)) {
            $sql .= " AND dispenser_group_id=".$groupId;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $rec = $res->fetch_assoc()) {
            $dispenerIds = $rec['ids'];
        }
        return $dispenerIds;
    }

    public static function getDispensersIdsByOrganization($organizationIdsList, $hardwareConfigurationCombination, $ledEnabled) {
        $dispenserIds = array();
        $conn = DbUtil::connect();
        if (!empty($organizationIdsList)) {
            $sql = "SELECT GROUP_CONCAT(dispenser.`id`) AS ids FROM dispenser ";
            $sql .= "LEFT JOIN dispenser_detail ON dispenser_detail.dispenser_id=dispenser.id ";
            $sql .= "LEFT JOIN hardware_configuration ON hardware_configuration.id=dispenser_detail.hardware_configuration_id ";
            $sql .= "WHERE dispenser.organization_id in (".$organizationIdsList.") ";
            $sql .= "AND (dispenser_detail.hardware_configuration_id IS NULL";
            if (!empty($hardwareConfigurationCombination)) {
                $sql .= " OR (dispenser_detail.hardware_configuration_id IS NOT NULL AND hardware_configuration.led_enabled=".$ledEnabled;
                foreach ($hardwareConfigurationCombination as $key=>$value) {
                    $sql .= " AND hardware_configuration.".$key."=".$value;
                }
                $sql .= ")";
            }
            $sql .= ")";
            $res = DbUtil::getSelectResult($conn, $sql);
            if ($res && $rec = $res->fetch_assoc()) {
                $dispenserIds = $rec['ids'];
            }
        }
        return $dispenserIds;
    }
}

class ExtendedDispenser extends Dispenser {
    public static $fieldMap = array('id'=>'id', 'macAddress'=>'mac_address', 'serialNumber'=>'serial_number', 'dispenserModelId'=>'dispenser_model_id',
        'liquidThresholdId'=>'liquid_threshold_id', 'name'=>'name', 'description'=>'description', 'organizationId'=>'organization_id',
        'departmentId'=>'department_id', 'dispenserGroupId'=>'dispenser_group_id', 'status'=>'status', 'configurationId'=>'configuration_id',
        'configurationUpdateId'=>'configuration_update_id', 'firmwareVersion'=>'firmware_version', 'firmwareUpdateId'=>'firmware_update_id',
        'firmwareActivationDate'=>'firmware_activation_date', 'bleFirmwareVersion'=>'ble_firmware_version', 'bleFirmwareUpdateId'=>'ble_firmware_update_id',
        'bleFirmwareActivationDate'=>'ble_firmware_activation_date', 'sanitizationCounter'=>'sanitization_counter', 'batteryVoltage'=>'battery_voltage',
        'batteryStatus'=>'battery_status', 'lastApiCallReceived'=>'last_api_call_received', 'isDeleted'=>'is_deleted', 'compliantEvents'=>'compliant_events',
        'createdBy'=>'created_by', 'createdAt'=>'created_at', 'modifiedBy'=>'modified_by', 'modifiedAt'=>'modified_at', 'wifiSettingUpdateId'=>'wifi_setting_update_id',
        'wifiActivationDate'=>'wifi_activation_date', 'wifiSettingSsid'=>'wifi_setting_ssid', 'lastLiquidRefillDate'=>'last_liquid_refill_date',
        'hardwareConfigurationId'=>'hardware_configuration_id', 'hardwareConfigurationUpdateId'=>'hardware_configuration_update_id');

    /**
    *@var $wifiSettingUpdateId
    **/
    var $wifiSettingUpdateId;
    /**
    *@var $wifiActivationDate
    **/
    var $wifiActivationDate;
    /**
    *@var $wifiSettingSsid
    **/
    var $wifiSettingSsid;
    /**
    *@var $hardwareConfigurationId
    **/
    var $hardwareConfigurationId;
    /**
    *@var $hardwareConfigurationUpdateId
    **/
    var $hardwareConfigurationUpdateId;
    /**
    *@var $lastLiquidRefillDate
    **/
    var $lastLiquidRefillDate;

    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['macAddress'])
                && isset($values['status'])
                && isset($values['isDeleted'])
                && isset($values['createdBy'])
                && isset($values['createdAt'])
            ) {
                $extendedDispenser = new ExtendedDispenser($values);
                return $extendedDispenser;
            }
        }
        $conn = DbUtil::connect();
        if(isset($id) && $id < 0)
            return new Dispenser;//return an empty object
        // if we got a valid id (but weren't spoon-fed the member values),
        if ($full) {
            $sql = "select d.id, d.mac_address, d.serial_number, dispenser_model.name AS dispenser_model_id,";
            $sql .= " liquid_threshold.name AS liquid_threshold_id, d.name, d.description, o.name as organization_id,";
            $sql .= " dept.name as department_id, dispenser_group.name AS dispenser_group_id, d.status, dc1.name as configuration_id, firmware_version,";
            $sql .= " CASE WHEN d.configuration_update_id is not null AND d.configuration_update_id>0 THEN 'Yes' ELSE 'No' END AS configuration_update_id,";
            $sql .= " CASE WHEN d.firmware_update_id is not null AND d.firmware_update_id>0 THEN CASE WHEN d.firmware_activation_date!=0 AND d.firmware_activation_date>NOW() THEN CONCAT('Scheduled for ', d.firmware_activation_date) ELSE 'Yes' END ELSE 'No' END AS firmware_update_id,";
            $sql .= " CASE WHEN d.ble_firmware_update_id is not null THEN CASE WHEN d.ble_firmware_activation_date!=0 AND d.ble_firmware_activation_date>NOW() THEN CONCAT('Scheduled for ', d.ble_firmware_activation_date) ELSE 'Yes' END ELSE 'No' END AS ble_firmware_update_id,";
            $sql .= " CASE WHEN dd.wifi_setting_update_id is not null AND dd.wifi_setting_update_id>0 THEN CASE WHEN dd.wifi_activation_date!=0 AND dd.wifi_activation_date>NOW() THEN CONCAT('Scheduled for ', dd.wifi_activation_date) ELSE 'Yes' END ELSE 'No' END AS wifi_setting_update_id,";
            $sql .= " CASE WHEN dd.hardware_configuration_id is not null AND dd.hardware_configuration_id>0 THEN hardware_configuration.name ELSE NULL END AS hardware_configuration_id,";
            $sql .= " CASE WHEN dd.hardware_configuration_update_id is not null AND dd.hardware_configuration_update_id>0 THEN 'Yes' ELSE 'No' END AS hardware_configuration_update_id,";
            $sql .= " d.ble_firmware_version, d.firmware_activation_date, d.ble_firmware_activation_date, dd.wifi_activation_date, dd.wifi_setting_ssid, dd.last_liquid_refill_date,";
            $sql .= " CASE WHEN d.sanitization_counter<0 THEN 0 ELSE d.sanitization_counter END AS sanitization_counter, d.battery_voltage, d.last_api_call_received,";
            $sql .= " CASE WHEN d.battery_status=0 THEN 'CRITICAL' WHEN d.battery_status=1 THEN 'LOW' WHEN d.battery_status=2 THEN 'GOOD' END AS battery_status,";
            $sql .= " CASE WHEN d.is_deleted=0 THEN 'NO' WHEN d.is_deleted=1 THEN 'YES' END AS is_deleted, d.compliant_events,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, d.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, d.modified_at from ".Dispenser::$tableName. " d";
            $sql .= " LEFT JOIN dispenser_detail dd ON dd.dispenser_id=d.id";
            $sql .= " LEFT JOIN organization o ON o.id=d.organization_id";
            $sql .= " LEFT JOIN department dept ON dept.id=d.department_id";
            $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=d.dispenser_group_id";
            $sql .= " LEFT JOIN user c ON c.id=d.created_by";
            $sql .= " LEFT JOIN user m ON m.id=d.modified_by";
            $sql .= " LEFT JOIN dispenser_configuration dc1 ON dc1.id=d.configuration_id";
            $sql .= " LEFT JOIN dispenser_model ON dispenser_model.id=d.dispenser_model_id";
            $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=d.liquid_threshold_id";
            $sql .= " LEFT JOIN hardware_configuration ON hardware_configuration.id=dd.hardware_configuration_id";
            $sql .= " WHERE d.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, ExtendedDispenser::$fieldMap, new ExtendedDispenser);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    public function save() {}
}
?>
