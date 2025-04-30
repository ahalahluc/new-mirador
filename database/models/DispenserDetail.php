<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class DispenserDetail extends BaseModel {

    public static $tableName = 'dispenser_detail';
    public static $fieldMap = array('id'=>'id', 'dispenserId'=>'dispenser_id', 'deviceSecret'=>'device_secret', 'isActive'=>'is_active',
        'macAddressSha'=>'mac_address_sha', 'wifiSettingId'=>'wifi_setting_id', 'wifiSettingSsid'=>'wifi_setting_ssid',
        'wifiSettingUpdateId'=>'wifi_setting_update_id', 'wifiActivationDate'=>'wifi_activation_date', 'wifiIsPrimary'=>'wifi_is_primary',
        'sanitizationBaseCounter'=>'sanitization_base_counter', 'batteryEmailNotification'=>'battery_email_notification',
        'liquidEmailNotification'=>'liquid_email_notification', 'offlineDispenserNotification'=>'offline_dispenser_notification',
        'lastLiquidRefillDate'=>'last_liquid_refill_date', 'hardwareConfigurationId'=>'hardware_configuration_id',
        'hardwareConfigurationUpdateId'=>'hardware_configuration_update_id');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $dispenserId
    **/
    var $dispenserId;
    /**
    *@var $deviceSecret
    **/
    var $deviceSecret;
    /**
    *@var $isActive
    **/
    var $isActive;
    /**
    *@var $macAddressSha
    **/
    var $macAddressSha;
    /**
    *@var $wifiSettingId
    **/
    var $wifiSettingId;
    /**
    *@var $wifiSettingSsid
    **/
    var $wifiSettingSsid;
    /**
    *@var $wifiSettingUpdateId
    **/
    var $wifiSettingUpdateId;
    /**
    *@var $wifiActivationDate
    **/
    var $wifiActivationDate;
    /**
    *@var $wifiIsPrimary
    **/
    var $wifiIsPrimary;
    /**
    *@var $hardwareConfigurationId
    **/
    var $hardwareConfigurationId;
    /**
    *@var $hardwareConfigurationUpdateId
    **/
    var $hardwareConfigurationUpdateId;
    /**
    *@var $sanitizationBaseCounter
    **/
    var $sanitizationBaseCounter;
    /**
    *@var $batteryEmailNotification
    **/
    var $batteryEmailNotification;
    /**
    *@var $liquidEmailNotification
    **/
    var $liquidEmailNotification;
    /**
    *@var $offlineDispenserNotification
    **/
    var $offlineDispenserNotification;
    /**
    *@var $lastLiquidRefillDate
    **/
    var $lastLiquidRefillDate;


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
     *initializes an DispenserDetail object
     *validates that all necessary field values are provided
     *@param $id integer the DispenserDetail id; pass an id <0 to get an empty DispenserDetail object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['dispenserId'])
            ) {
                $dispenserDetail = new DispenserDetail($values);
                return $dispenserDetail;
            }//end if all required values are set
        }//end if $values is an array
        if(isset($id) && $id < 0)
            return new DispenserDetail;//return an empty object
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT dispenser_detail.id, dispenser.name as dispenser_id, dispenser_detail.device_secret, ";
            $sql .= " CASE WHEN dispenser_detail.is_active=0 THEN 'Inactive' WHEN dispenser_detail.is_active=1 THEN 'Active' END AS is_active,";
            $sql .= " mac_address_sha, wifi_setting_id, wifi_setting_ssid, wifi_setting_update_id, wifi_activation_date,";
            $sql .= " CASE WHEN dispenser_detail.wifi_is_primary=0 THEN 'Secondary' WHEN dispenser_detail.wifi_is_primary=1 THEN 'Primary' END AS wifi_is_primary,";
            $sql .= " sanitization_base_counter, hardware_configuration_id, hardware_configuration_update_id,";
            $sql .= " CASE WHEN dispenser_detail.battery_email_notification=0 THEN 'Good' WHEN dispenser_detail.battery_email_notification=1 THEN 'Good to Low'";
            $sql .= " WHEN dispenser_detail.battery_email_notification=2 THEN 'Low to Critical' END AS battery_email_notification,";
            $sql .= " CASE WHEN dispenser_detail.liquid_email_notification=0 THEN 'Good' WHEN dispenser_detail.liquid_email_notification=1 THEN 'Good to Low'";
            $sql .= " WHEN dispenser_detail.liquid_email_notification=2 THEN 'Low to Critical' END AS liquid_email_notification,";
            $sql .= " CASE WHEN dispenser_detail.offline_dispenser_notification=0 THEN 'Active' WHEN dispenser_detail.offline_dispenser_notification=1";
            $sql .= " THEN 'Offline, mail sent' END AS offline_dispenser_notification, last_liquid_refill_date";
            $sql .= " FROM dispenser_detail";
            $sql .= " LEFT JOIN dispenser ON dispenser.id=dispenser_detail.dispenser_id";
            $sql .= " WHERE dispenser_detail.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new DispenserDetail);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the dispenserDetail
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT dispenser_detail.id, dispenser.name as dispenser_id, dispenser_detail.device_secret, ";
            $sql .= " CASE WHEN dispenser_detail.is_active=0 THEN 'Inactive' WHEN dispenser_detail.is_active=1 THEN 'Active' END AS is_active,";
            $sql .= " mac_address_sha, wifi_setting_id, wifi_setting_ssid, wifi_setting_update_id, wifi_activation_date,";
            $sql .= " CASE WHEN dispenser_detail.wifi_is_primary=0 THEN 'Secondary' WHEN dispenser_detail.wifi_is_primary=1 THEN 'Primary' END AS wifi_is_primary,";
            $sql .= " sanitization_base_counter, hardware_configuration_id, hardware_configuration_update_id,";
            $sql .= " CASE WHEN dispenser_detail.battery_email_notification=0 THEN 'Good' WHEN dispenser_detail.battery_email_notification=1 THEN 'Good to Low'";
            $sql .= " WHEN dispenser_detail.battery_email_notification=2 THEN 'Low to Critical' END AS battery_email_notification,";
            $sql .= " CASE WHEN dispenser_detail.liquid_email_notification=0 THEN 'Good' WHEN dispenser_detail.liquid_email_notification=1 THEN 'Good to Low'";
            $sql .= " WHEN dispenser_detail.liquid_email_notification=2 THEN 'Low to Critical' END AS liquid_email_notification,";
            $sql .= " CASE WHEN dispenser_detail.offline_dispenser_notification=0 THEN 'Active' WHEN dispenser_detail.offline_dispenser_notification=1";
            $sql .= " THEN 'Offline, mail sent' END AS offline_dispenser_notification, last_liquid_refill_date";
            $sql .= " FROM dispenser_detail";
            $sql .= " LEFT JOIN dispenser ON dispenser.id=dispenser_detail.dispenser_id";
            $sql .= " ORDER BY dispenser_detail.id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new DispenserDetail);
    }

    /**
     *returns the dispenserDetail
     */
    public static function getByDispenserId($dispenserId) {
        $conn = DbUtil::connect();
        $sql = "select * from ".self::$tableName." WHERE dispenser_id=".$dispenserId;
        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new DispenserDetail);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    public static function updateByField($listValues, $conditionalField, $updateFields) {
        $conn = DbUtil::connect();
        $updateFieldMapping = array("update_wifi_setting"=>"wifi_setting_update_id", "update_switchnow"=>"wifi_is_primary",
            "update_wifi_datetime"=>"wifi_activation_date", "update_hardware_configuration"=>"hardware_configuration_update_id");
        $whereSql = '';

        $sql = "UPDATE ".self::$tableName." set ";
        foreach ($updateFields as $key=>$value) {
            if ($key == 'wifiTimeZoneOffset') {
                continue;
            }
            if ($key == 'update_wifi_datetime') {
                $value = date("Y-m-d H:i:s", strtotime($value." ".$updateFields['wifiTimeZoneOffset']." minutes"));
            }
            if (array_key_exists($key, $updateFieldMapping)) {
                $sql .= $updateFieldMapping[$key]."='".$value."', ";
                if ($key == 'update_hardware_configuration') {
                    $whereSql = " AND hardware_configuration_id!=".$value;
                }
            } else {
                $sql .= $key."='".$value."', ";
            }
        }
        $sql = rtrim($sql, ", ");
        $sql .= " WHERE ".$conditionalField." in (".$listValues.")".$whereSql;
        $res = DbUtil::insertRecord($conn, $sql);
        if ($res !== true) {
            $res = $conn->error;
        }
        mysqli_close($conn);
        return $res;
    }
}

?>
