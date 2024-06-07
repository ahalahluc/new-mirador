<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'ActivityAggregates.php';

class DispenserHistory extends BaseModel {

    public static $tableName = '`dispenser_history`';
    public static $fieldMap = array('id'=>'id', 'dispenserId'=>'dispenser_id', 'batteryVoltage'=>'battery_voltage', 'dispenseCount'=>'dispense_count', 'status'=>'status', 'createdAt'=>'created_at');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $dispenserId
    **/
    var $dispenserId;
    /**
    *@var $batteryVoltage
    **/
    var $batteryVoltage;
    /**
    *@var $dispenseCount
    **/
    var $dispenseCount;
    /**
    *@var $status
    **/
    var $status;
    /**
    *@var $createdAt
    **/
    var $createdAt;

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
     *initializes an DispenserHistory object
     *validates that all necessary field values are provided
     *@param $id integer the DispenserHistory id; pass an id <0 to get an empty DispenserHistory object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id']) && isset($values['dispenserId']) && isset($values['createdAt'])) {
                $dispenserHistory = new DispenserHistory($values);
                return $dispenserHistory;
            } //end if all required values are set
        } //end if $values is an array
        echo $id.PHP_EOL;
        if (isset($id) && $id < 0) {
            return new DispenserHistory; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select dispenser_history.id, dispenser.name as dispenser_id,";
            $sql .= " dispenser_history.battery_voltage, dispenser_history.dispense_count,";
            $sql .= " CASE WHEN dispenser_history.status=0 THEN 'OFFLINE' WHEN dispenser_history.status=1 THEN 'ONLINE' END AS status,";
            $sql .= " dispenser_history.created_at from `dispenser_history`";
            $sql .= " LEFT JOIN dispenser ON dispenser.id = dispenser_history.dispenser_id";
            $sql .= " WHERE dispenser_history.id=".$id;
        } else {
            $sql = "SELECT * from `dispenser_history` WHERE id=".$id;
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new DispenserHistory);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the dispenserHistory
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select dispenser_history.id,  dispenser.name as dispenser_id,";
            $sql .= " dispenser_history.battery_voltage, dispenser_history.dispense_count,";
            $sql .= " CASE WHEN dispenser_history.status=0 THEN 'OFFLINE' WHEN dispenser_history.status=1 THEN 'ONLINE' END AS status,";
            $sql .= " dispenser_history.created_at from `dispenser_history`";
            $sql .= " LEFT JOIN dispenser ON dispenser.id = dispenser_history.dispenser_id";
            $sql .= " ORDER BY dispenser_history.id DESC";
        } else {
            $sql = "select * from `dispenser_history` ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new DispenserHistory);
    }

    public static function getActiveDispenserHistory($dispenserId) {
        $dispenserHistory = null;
        $conn = DbUtil::connect();
        $sql = "select * from `dispenser_history` where dispenser_id=".$dispenserId;
        $sql .= " and created_at>='".gmdate('Y-m-d H:i:s')."' + INTERVAL -6 HOUR";
        $sql .= " and created_at<='".gmdate('Y-m-d H:i:s')."';";
        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new DispenserHistory);
        if ($list !== false && !empty($list)) {
            $dispenserHistory = $list[0];
        }
        return $dispenserHistory;
    }

    public static function getBatteryHistoryData($dispenserId, $startEndDate) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT activityDate, ROUND((bv/bv_cnt), 3) AS batteryVoltage FROM ";
        $sql .= "(SELECT date(created_at) AS activityDate, SUM(battery_voltage) AS bv, COUNT(battery_voltage) AS bv_cnt ";
        $sql .= "FROM dispenser_history WHERE date(created_at)>='".$startEndDate['startDate']."' AND date(created_at)<='".$startEndDate['endDate']."' ";
        $sql .= "AND dispenser_id=".$dispenserId." AND battery_voltage IS NOT NULL ";
        $sql .= "GROUP BY date(created_at) ORDER BY created_at ASC) AS dispenserBattery";

        $res = DbUtil::getSelectResult($conn, $sql);
        return BatteryHistoryVoltage::renderResultSet($res, BatteryHistoryVoltage::$fieldMap, new BatteryHistoryVoltage);
    }
}
?>
