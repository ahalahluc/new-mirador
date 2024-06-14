<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class DispenserConfiguration extends BaseModel {

    public static $tableName = 'dispenser_configuration';
    public static $fieldMap = array('id'=>'id', 'name'=>'name', 'description'=>'description', 'type'=>'type', 'wakeUpTrigger'=>'wake_up_trigger', 'sleepTrigger'=>'sleep_trigger',
        'ledAlert'=>'led_alert', 'interscanPeriod'=>'interscan_period', 'inactivityTimeout'=>'inactivity_timeout', 'checkinThreshold'=>'checkin_threshold',
        'checkoutThreshold'=>'checkout_threshold', 'hygieneThreshold'=>'hygiene_threshold', 'isDeleted'=>'is_deleted');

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
    *@var $type
    **/
    var $type;
    /**
    *@var $wakeUpTrigger
    **/
    var $wakeUpTrigger;
    /**
    *@var $sleepTrigger
    **/
    var $sleepTrigger;
    /**
    *@var $ledAlert
    **/
    var $ledAlert;
    /**
    *@var $interscanPeriod
    **/
    var $interscanPeriod;
    /**
    *@var $inactivityTimeout
    **/
    var $inactivityTimeout;
    /**
    *@var $checkinThreshold
    **/
    var $checkinThreshold;
    /**
    *@var $checkoutThreshold
    **/
    var $checkoutThreshold;
    /**
    *@var $hygieneThreshold
    **/
    var $hygieneThreshold;
    /**
    *@var $isDeleted
    **/
    var $isDeleted;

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
     *initializes an DispenserConfiguration object
     *validates that all necessary field values are provided
     *@param $id integer the DispenserConfiguration id; pass an id <0 to get an empty DispenserConfiguration object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['name'])
                && isset($values['type'])
                && isset($values['ledAlert'])
                && isset($values['interscanPeriod'])
                && isset($values['inactivityTimeout'])
                && isset($values['checkinThreshold'])
                && isset($values['checkoutThreshold'])
            ) {
                $dispenserConfiguration = new DispenserConfiguration($values);
                return $dispenserConfiguration;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new DispenserConfiguration; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT `id`, `name`, `description`, `type`, `wake_up_trigger`, `sleep_trigger`,";
            $sql .= " CASE WHEN led_alert=0 THEN 'FALSE' WHEN led_alert=1 THEN 'TRUE' END AS led_alert,";
            $sql .= " `interscan_period`, `inactivity_timeout`, `checkin_threshold`, `checkout_threshold`, `hygiene_threshold`, `is_deleted`";
            $sql .= " FROM dispenser_configuration WHERE id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new DispenserConfiguration);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the dispenserConfiguration
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT `id`, `name`, `description`, `type`, `wake_up_trigger`, `sleep_trigger`,";
            $sql .= " CASE WHEN led_alert=0 THEN 'FALSE' WHEN led_alert=1 THEN 'TRUE' END AS led_alert,";
            $sql .= " `interscan_period`, `inactivity_timeout`, `checkin_threshold`, `checkout_threshold`, `hygiene_threshold`, `is_deleted`";
            $sql .= " FROM dispenser_configuration ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new DispenserConfiguration);
    }
}
?>
