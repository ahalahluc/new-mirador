<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class DispenserModel extends BaseModel {

    public static $tableName = '`dispenser_model`';
    public static $fieldMap = array('id'=>'id', 'name'=>'name', 'description'=>'description', 'dispenserType'=>'dispenser_type',
        'maxDipenseCount'=>'max_dipense_count', 'lowLiquidThreshold'=>'low_liquid_threshold', 'criticalLiquidThreshold'=>'critical_liquid_threshold',
        'lowBatteryThreshold'=>'low_battery_threshold', 'criticalBatteryThreshold'=>'critical_battery_threshold', 'createdBy'=>'created_by',
        'createdAt'=>'created_at', 'modifiedBy'=>'modified_by', 'modifiedAt'=>'modified_at');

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
    *@var $dispenserType
    **/
    var $dispenserType;
    /**
    *@var $maxDipenseCount
    **/
    var $maxDipenseCount;
    /**
    *@var $lowLiquidThreshold
    **/
    var $lowLiquidThreshold;
    /**
    *@var $criticalLiquidThreshold
    **/
    var $criticalLiquidThreshold;
    /**
    *@var $lowBatteryThreshold
    **/
    var $lowBatteryThreshold;
    /**
    *@var $criticalBatteryThreshold
    **/
    var $criticalBatteryThreshold;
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
        foreach ($values as $k => $v) {
            $this->$k = $v;
        }
        return $this;
    }

    public static function getTableName() {
        return self::$tableName;
    }

    public static function getFieldMap() {
        return self::$fieldMap;
    }

    /**
     *initializes an DispenserModel object
     *validates that all necessary field values are provided
     *@param $id integer the DispenserModel id; pass an id <0 to get an empty DispenserModel object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['name'])
            ) {
                $dispenserModel = new DispenserModel($values);
                return $dispenserModel;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new DispenserModel; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT `dispenser_model`.id, `dispenser_model`.name, `dispenser_model`.description, `dispenser_model`.max_dipense_count,";
            $sql .= " CASE WHEN `dispenser_model`.dispenser_type=0 THEN 'Sanitizer' WHEN `dispenser_model`.dispenser_type=1 THEN 'Soap' END AS dispenser_type,";
            $sql .= " `dispenser_model`.low_liquid_threshold, `dispenser_model`.critical_liquid_threshold, `dispenser_model`.low_battery_threshold,";
            $sql .= " `dispenser_model`.critical_battery_threshold, CONCAT(c.first_name, ' ', c.last_name) AS created_by, `dispenser_model`.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, `dispenser_model`.modified_at";
            $sql .= " FROM `dispenser_model`";
            $sql .= " LEFT JOIN user c ON c.id = `dispenser_model`.created_by";
            $sql .= " LEFT JOIN user m ON m.id = `dispenser_model`.modified_by";
            $sql .= " WHERE `dispenser_model`.id=".$id;
        } else {
            $sql = "SELECT * FROM `dispenser_model` WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new DispenserModel);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the dispenserModel
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT `dispenser_model`.id, `dispenser_model`.name, `dispenser_model`.description, `dispenser_model`.max_dipense_count,";
            $sql .= " CASE WHEN `dispenser_model`.dispenser_type=0 THEN 'Sanitizer' WHEN `dispenser_model`.dispenser_type=1 THEN 'Soap' END AS dispenser_type,";
            $sql .= " `dispenser_model`.low_liquid_threshold, `dispenser_model`.critical_liquid_threshold, `dispenser_model`.low_battery_threshold,";
            $sql .= " `dispenser_model`.critical_battery_threshold, CONCAT(c.first_name, ' ', c.last_name) AS created_by, `dispenser_model`.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, `dispenser_model`.modified_at";
            $sql .= " FROM `dispenser_model` ";
            $sql .= " LEFT JOIN user c ON c.id = `dispenser_model`.created_by ";
            $sql .= " LEFT JOIN user m ON m.id = `dispenser_model`.modified_by ";
            $sql .= " ORDER BY `dispenser_model`.id DESC";
        } else {
            $sql = "SELECT * FROM `dispenser_model` ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new DispenserModel);
    }

    public static function getDispenserModelByDispenserId($dispenserId) {
        $dispenserModel = null;
        $conn = DbUtil::connect();
        $sql = "SELECT * FROM dispenser_model";
        $sql .= " where id in (SELECT dispenser_model_id from dispenser WHERE `id`='".$dispenserId."')";
        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new DispenserModel);
        if ($list !== false && !empty($list)) {
            $dispenserModel = $list[0];
        }
        return $dispenserModel;
    }
}
?>
