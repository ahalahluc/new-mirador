<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class Firmware extends BaseModel {

    public static $tableName = 'firmware';
    public static $fieldMap = array('id'=>'id', 'version'=>'version', 'fileName'=>'file_name', 'type'=>'type', 'md5Checksum'=>'md5_checksum',
        'changeHistory'=>'change_history', 'isDeleted'=>'is_deleted', 'createdBy'=>'created_by', 'createdAt'=>'created_at', 'modifiedBy'=>'modified_by',
        'modifiedAt'=>'modified_at');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $version
    **/
    var $version;
    /**
    *@var $fileName
    **/
    var $fileName;
    /**
    *@var $type
    **/
    var $type;
    /**
    *@var $md5Checksum
    **/
    var $md5Checksum;
    /**
    *@var $changeHistory
    **/
    var $changeHistory;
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
     *initializes an Firmware object
     *validates that all necessary field values are provided
     *@param $id integer the Firmware id; pass an id <0 to get an empty Firmware object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['version'])
                && isset($values['changeHistory'])
                && isset($values['isDeleted'])
                && isset($values['createdBy'])
                && isset($values['createdAt'])
            ) {
                $firmware = new Firmware($values);
                return $firmware;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new Firmware; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT firmware.id, firmware.version, firmware.file_name, firmware.type, firmware.md5_checksum, firmware.change_history,";
            $sql .= " CASE WHEN firmware.is_deleted=0 THEN 'NO' WHEN firmware.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) AS created_by, firmware.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, firmware.modified_at";
            $sql .= " FROM ".Firmware::$tableName;
            $sql .= " LEFT JOIN user c ON c.id=firmware.created_by ";
            $sql .= " LEFT JOIN user m ON m.id=firmware.modified_by ";
            $sql .= " WHERE firmware.id=".$id;
        } else {
            $sql = "SELECT * FROM ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Firmware);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the firmware
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT firmware.id, firmware.version, firmware.file_name, firmware.type, firmware.md5_checksum, firmware.change_history,";
            $sql .= " CASE WHEN firmware.is_deleted=0 THEN 'NO' WHEN firmware.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) AS created_by, firmware.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, firmware.modified_at";
            $sql .= " FROM ".Firmware::$tableName." f";
            $sql .= " LEFT JOIN user c ON c.id=firmware.created_by ";
            $sql .= " LEFT JOIN user m ON m.id=firmware.modified_by ";
            $sql .= " ORDER BY firmware.id DESC";
        } else {
            $sql = "SELECT * FROM ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Firmware);
    }

    public static function getFirmwareByVersion($version) {
        $firmware = null;
        $conn = DbUtil::connect();
        $sql = "SELECT * FROM ".self::$tableName." where version='".trim($version)."';";
        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Firmware);
        if ($list !== false && !empty($list)) {
            $firmware = $list[0];
        }
        return $firmware;
    }
}
?>
