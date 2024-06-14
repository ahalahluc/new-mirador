<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class WifiSetting extends BaseModel {

    public static $tableName = '`wifi_setting`';
    public static $fieldMap = array('id'=>'id', 'organizationId'=>'organization_id', 'ssid'=>'ssid', 'password'=>'password', 'description'=>'description',
        'countryCode'=>'country_code', 'authMode'=>'auth_mode', 'encryption'=>'encryption', 'protectedManagementFrame'=>'protected_management_frame',
        'hidden'=>'hidden', 'isDeleted'=>'is_deleted', 'createdBy'=>'created_by', 'createdAt'=>'created_at', 'modifiedBy'=>'modified_by', 'modifiedAt'=>'modified_at');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $organizationId
    **/
    var $organizationId;
    /**
    *@var $ssid
    **/
    var $ssid;
    /**
    *@var $password
    **/
    var $password;
    /**
    *@var $description
    **/
    var $description;
    /**
    *@var $countryCode
    **/
    var $countryCode;
    /**
    *@var $authMode
    **/
    var $authMode;
    /**
    *@var $encryption
    **/
    var $encryption;
    /**
    *@var $protectedManagementFrame
    **/
    var $protectedManagementFrame;
    /**
    *@var $hidden
    **/
    var $hidden;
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
     *initializes an WifiSetting object
     *validates that all necessary field values are provided
     *@param $id integer the WifiSetting id; pass an id <0 to get an empty WifiSetting object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['organizationId'])
                && isset($values['ssid'])
                && isset($values['password'])
                && isset($values['countryCode'])
                && isset($values['authMode'])
                && isset($values['encryption'])
                && isset($values['protectedManagementFrame'])
                && isset($values['hidden'])
                && isset($values['isDeleted'])
                && isset($values['createdBy'])
                && isset($values['createdAt'])
            ) {
                $wifiSetting = new WifiSetting($values);
                return $wifiSetting;
            }//end if all required values are set
        }//end if $values is an array
        if (isset($id) && $id < 0)
            return new WifiSetting;//return an empty object
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select wifi_setting.id, o.name as organization_id, wifi_setting.ssid, '' as password, wifi_setting.description, wifi_setting.country_code,";
            $sql .= " wifi_setting.auth_mode, wifi_setting.encryption, wifi_setting.protected_management_frame,";
            $sql .= " CASE WHEN wifi_setting.hidden=0 THEN 'NO' WHEN wifi_setting.hidden=1 THEN 'YES' END AS hidden,";
            $sql .= " CASE WHEN wifi_setting.is_deleted=0 THEN 'NO' WHEN wifi_setting.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, wifi_setting.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, wifi_setting.modified_at";
            $sql .= " from wifi_setting";
            $sql .= " LEFT JOIN organization o ON o.id = wifi_setting.organization_id";
            $sql .= " LEFT JOIN user c ON c.id = wifi_setting.created_by ";
            $sql .= " LEFT JOIN user m ON m.id = wifi_setting.modified_by ";
            $sql .= " WHERE wifi_setting.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new WifiSetting);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the wifiSetting
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select wifi_setting.id, o.name as organization_id, wifi_setting.ssid, '' as password, wifi_setting.description, wifi_setting.country_code,";
            $sql .= " wifi_setting.auth_mode, wifi_setting.encryption, wifi_setting.protected_management_frame, wifi_setting.hidden,";
            $sql .= " CASE WHEN wifi_setting.is_deleted=0 THEN 'NO' WHEN wifi_setting.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, wifi_setting.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, wifi_setting.modified_at";
            $sql .= " from wifi_setting";
            $sql .= " LEFT JOIN organization o ON o.id = wifi_setting.organization_id";
            $sql .= " LEFT JOIN user c ON c.id = wifi_setting.created_by ";
            $sql .= " LEFT JOIN user m ON m.id = wifi_setting.modified_by ";
            $sql .= " ORDER BY wifi_setting.id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new WifiSetting);
    }

    public static function getWifiSettingsBySSID($ssid) {
        $wifiSetting = null;
        $conn = DbUtil::connect();
        $sql = "SELECT * FROM ".self::$tableName." where `ssid`='".$ssid."'";
        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new WifiSetting);
        if ($list !== false && !empty($list)) {
            $wifiSetting = $list[0];
        }
        return $wifiSetting;
    }

    /**
     * Used to change password
     * @param $password string
     */
    public function changePassword($password) {
        if (!isset($password) || empty($password)) {
            throw new Exception("password is required!\n");
        }
        if ($this->id > 0) {
            $sql = "update ".$this->getTableName()." set password='".$password."'\n";
            $sql .= "where id=".$this->id."\n";
            $conn = DbUtil::connect();
            $res = DbUtil::insertRecord($conn, $sql);
        } else {
            throw new Exception("Invalid user data for change of password!!");
        }
    }
}

?>
