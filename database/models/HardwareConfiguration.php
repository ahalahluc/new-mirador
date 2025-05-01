<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class HardwareConfiguration extends BaseModel {

    public static $tableName = '`hardware_configuration`';
    public static $fieldMap = array('id'=>'id', 'name'=>'name', 'description'=>'description', 'dispenserModelId'=>'dispenser_model_id',
        'wifiEnabled'=>'wifi_enabled', 'bleEnabled'=>'ble_enabled', 'motionSensorEnabled'=>'motion_sensor_enabled', 'ledEnabled'=>'led_enabled',
        'isDeleted'=>'is_deleted', 'createdBy'=>'created_by', 'createdAt'=>'created_at', 'modifiedBy'=>'modified_by', 'modifiedAt'=>'modified_at');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $name
    **/
    var $name;
    /**
    *@var $description
    **/
    var $description;
    /**
    *@var $dispenserModelId
    **/
    var $dispenserModelId;
    /**
    *@var $wifiEnabled
    **/
    var $wifiEnabled;
    /**
    *@var $bleEnabled
    **/
    var $bleEnabled;
    /**
    *@var $motionSensorEnabled
    **/
    var $motionSensorEnabled;
    /**
    *@var $ledEnabled
    **/
    var $ledEnabled;
    /**
    *@var $isDeleted
    **/
    var $isDeleted;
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
     *initializes an HardwareConfiguration object
     *validates that all necessary field values are provided
     *@param $id integer the HardwareConfiguration id; pass an id <0 to get an empty HardwareConfiguration object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['name'])
                && isset($values['wifiEnabled'])
                && isset($values['bleEnabled'])
                && isset($values['motionSensorEnabled'])
                && isset($values['ledEnabled'])
                && isset($values['isDeleted'])
                && isset($values['createdBy'])
                && isset($values['createdAt'])
            ) {
                $hardwareConfiguration = new HardwareConfiguration($values);
                return $hardwareConfiguration;
            }//end if all required values are set
        }//end if $values is an array
        if (isset($id) && $id < 0)
            return new HardwareConfiguration;//return an empty object
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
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
            $sql .= "WHERE hc.id=".$id;
        } else {
            $sql = "SELECT * FROM hardware_configuration WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new HardwareConfiguration);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the hardwareConfiguration
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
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
            $sql .= "ORDER BY hc.id DESC";
        } else {
            $sql = "SELECT * FROM hardware_configuration ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new HardwareConfiguration);
    }

    public static function getHardwareConfigurationByModel($modelId, $hardwareConfigurationCombinations) {
        $hardwareConfigurationList = array();
        $conn = DbUtil::connect();
        $sql = "SELECT `id`, `name` FROM ".self::$tableName." WHERE is_deleted=0";
        if (!empty($modelId)) {
            $sql .= " AND dispenser_model_id in (".$modelId.")";
        }
        if (!empty($hardwareConfigurationCombinations)) {
            $sql .= " AND (";
            foreach ($hardwareConfigurationCombinations as $hardwareConfigurationCombination) {
                $sql .= "(";
                foreach ($hardwareConfigurationCombination as $key=>$value) {
                    $sql .= $key."=".$value." AND ";
                }
                $sql = rtrim($sql, " AND ");
                $sql .= ") OR ";
            }
            $sql = rtrim($sql, " OR ");
            $sql .= ")";
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        while ($rec = $res->fetch_assoc()) {
            $hardwareConfigurationList[$rec['id']] = $rec['name'];
        }
        return $hardwareConfigurationList;
    }

    public static function getByCombinationOfValues($values) {
        $hardwareConfigurationList = array();
        $conn = DbUtil::connect();
        if (!empty($values)) {
            $sql = "SELECT `id`, led_enabled FROM ".self::$tableName." WHERE 1=1";
            foreach ($values as $field=>$value) {
                $sql .= " AND ".$field."=".$value;
            }
            $res = DbUtil::getSelectResult($conn, $sql);
            while ($rec = $res->fetch_assoc()) {
                $hardwareConfigurationList[$rec['id']] = $rec['led_enabled'];
            }
        }
        return $hardwareConfigurationList;
    }
}
?>
