<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class TagHistory extends BaseModel {

    public static $tableName = 'tag_history';
    public static $fieldMap = array('id'=>'id', 'event'=>'event', 'organizationId'=>'organization_id', 'dispenserId'=>'dispenser_id', 'tagId'=>'tag_id',
        'userId'=>'user_id', 'dispenserGroupId'=>'dispenser_group_id', 'tagRssi'=>'tag_rssi', 'isCompliant'=>'is_compliant', 'createdAt'=>'created_at');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $event
    **/
    var $event;
    /**
    *@var $organizationId
    **/
    var $organizationId;
    /**
    *@var $dispenserId
    **/
    var $dispenserId;
    /**
    *@var $tagId
    **/
    var $tagId;
    /**
    *@var $userId
    **/
    var $userId;
    /**
    *@var $dispenserGroupId
    **/
    var $dispenserGroupId;
    /**
    *@var $tagRssi
    **/
    var $tagRssi;
    /**
    *@var $isCompliant
    **/
    var $isCompliant;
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
     *initializes an TagHistory object
     *validates that all necessary field values are provided
     *@param $id integer the TagHistory id; pass an id <0 to get an empty TagHistory object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['event'])
                && isset($values['organizationId'])
                && isset($values['dispenserId'])
                && isset($values['tagId'])
                && isset($values['createdAt'])
            ) {
                $tagHistory = new TagHistory($values);
                return $tagHistory;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new TagHistory; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select tg.id, tg.event, o.name as organization_id,";
            $sql .= " CONCAT(d.name, ' (', d.serial_number, ')') as dispenser_id,";
            $sql .= " CONCAT(t.name, ' (', t.ble_badge, ')') as tag_id,";
            $sql .= " CONCAT(u.first_name, ' ', u.last_name) as user_id,";
            $sql .= " CASE WHEN tg.is_compliant=0 THEN 'NO' WHEN tg.is_compliant=1 THEN 'YES' END AS is_compliant,";
            $sql .= " tg.tag_rssi, tg.created_at from ".self::$tableName." tg";
            $sql .= " LEFT JOIN organization o ON o.id=tg.organization_id";
            $sql .= " LEFT JOIN dispenser d ON d.id=tg.dispenser_id";
            $sql .= " LEFT JOIN tag t ON t.id=tg.tag_id";
            $sql .= " LEFT JOIN user u ON u.id=tg.user_id";
            $sql .= " WHERE tg.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new TagHistory);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the tagHistory
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select tg.id, tg.event, o.name as organization_id,";
            $sql .= " CONCAT(d.name, ' (', d.serial_number, ')') as dispenser_id,";
            $sql .= " CONCAT(t.name, ' (', t.ble_badge, ')') as tag_id,";
            $sql .= " CONCAT(u.first_name, ' ', u.last_name) as user_id,";
            $sql .= " CASE WHEN tg.is_compliant=0 THEN 'NO' WHEN tg.is_compliant=1 THEN 'YES' END AS is_compliant,";
            $sql .= " tg.tag_rssi, tg.created_at from ".self::$tableName." tg";
            $sql .= " LEFT JOIN organization o ON o.id=tg.organization_id";
            $sql .= " LEFT JOIN dispenser d ON d.id=tg.dispenser_id";
            $sql .= " LEFT JOIN tag t ON t.id=tg.tag_id";
            $sql .= " LEFT JOIN user u ON u.id=tg.user_id";
            $sql .= " ORDER BY tg.created_at DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new TagHistory);
    }

    public static function updateEntryCompliantEvents($tagId, $dateTime) {
        $conn = DbUtil::connect();
        $sql = "UPDATE tag_history SET is_compliant=1 WHERE event='Check In' AND created_at >= '".$dateTime."' AND is_compliant=0 AND tag_id=".$tagId;
        $res = DbUtil::insertRecord($conn, $sql);
        mysqli_close($conn);
        return;
    }

    public static function updateExitCompliantEvents($tagId, $dateTime) {
        $conn = DbUtil::connect();
        $sql = "UPDATE tag_history SET is_compliant=1 WHERE event='Check Out' AND created_at >= '".$dateTime."' AND is_compliant=0 AND tag_id=".$tagId;
        $res = DbUtil::insertRecord($conn, $sql);
        mysqli_close($conn);
        return;
    }
}
?>
