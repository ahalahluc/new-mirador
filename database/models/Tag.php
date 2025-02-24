<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class Tag extends BaseModel {

    public static $tableName = 'tag';
    public static $fieldMap = array('id'=>'id', 'macAddress'=>'mac_address', 'name'=>'name', 'description'=>'description', 'organizationId'=>'organization_id',
        'userId'=>'user_id', 'userName'=>'user_name', 'assignedDate'=>'assigned_date', 'bleBadge'=>'ble_badge',
        'major'=>'major', 'minor'=>'minor', 'activationDate'=>'activation_date', 'lifespan'=>'lifespan', 'isActive'=>'is_active', 'isDeleted'=>'is_deleted',
        'lastApiCallReceived'=>'last_api_call_received', 'emailNotification'=>'email_notification', 'createdBy'=>'created_by', 'createdAt'=>'created_at',
        'modifiedBy'=>'modified_by', 'modifiedAt'=>'modified_at');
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
    *@var $userId
    **/
    var $userId;
    /**
    *@var $userName
    **/
    var $userName;
    /**
    *@var $assignedDate
    **/
    var $assignedDate;
    /**
    *@var $bleBadge
    **/
    var $bleBadge;
    /**
    *@var $major
    **/
    var $major;
    /**
    *@var $minor
    **/
    var $minor;
    /**
    *@var $activationDate
    **/
    var $activationDate;
    /**
    *@var $lifespan
    **/
    var $lifespan;
    /**
    *@var $isActive
    **/
    var $isActive;
    /**
    *@var $isDeleted
    **/
    var $isDeleted;
    /**
    *@var $lastApiCallReceived
    **/
    var $lastApiCallReceived;
    /**
    *@var $emailNotification
    **/
    var $emailNotification;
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
     *initializes an Tag object
     *validates that all necessary field values are provided
     *@param $id integer the Tag id; pass an id <0 to get an empty Tag object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['macAddress'])
                && isset($values['isActive'])
                && isset($values['isDeleted'])
                && isset($values['createdBy'])
                && isset($values['createdAt'])
            ) {
                $tag = new Tag($values);
                return $tag;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new Tag; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select t.id, t.mac_address, t.name, t.description, o.name as organization_id,";
            $sql .= " t.user_id, CONCAT(u.first_name, ' ', u.last_name) as user_name, t.assigned_date, t.ble_badge,";
            $sql .= " t.major, t.minor, t.activation_date, t.lifespan,";
            $sql .= " CASE WHEN t.is_active=0 THEN 'Inactive' WHEN t.is_active=1 THEN 'Active' ELSE 'Expired' END AS is_active,";
            $sql .= " CASE WHEN t.is_deleted=0 THEN 'NO' WHEN t.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " t.last_api_call_received,";
            $sql .= " CASE WHEN t.email_notification=0 THEN 'Active' WHEN t.email_notification=1 THEN '30 days expiry mail sent' WHEN t.email_notification=2 THEN 'Expired, mail sent' END AS email_notification,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, t.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, t.modified_at";
            $sql .= " from ".Tag::$tableName." t";
            $sql .= " LEFT JOIN organization o ON o.id=t.organization_id";
            $sql .= " LEFT JOIN user u ON u.id=t.user_id";
            $sql .= " LEFT JOIN user c ON c.id=t.created_by";
            $sql .= " LEFT JOIN user m ON m.id=t.modified_by";
            $sql .= " WHERE t.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Tag);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the tag
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select t.id, t.mac_address, t.name, t.description, o.name as organization_id,";
            $sql .= " t.user_id, CONCAT(u.first_name, ' ', u.last_name) as user_name, t.assigned_date, t.ble_badge,";
            $sql .= " t.major, t.minor, t.activation_date, t.lifespan,";
            $sql .= " CASE WHEN t.is_active=0 THEN 'Inactive' WHEN t.is_active=1 THEN 'Active' ELSE 'Expired' END AS is_active,";
            $sql .= " CASE WHEN t.is_deleted=0 THEN 'NO' WHEN t.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " t.last_api_call_received,";
            $sql .= " CASE WHEN t.email_notification=0 THEN 'Active' WHEN t.email_notification=1 THEN '30 days expiry mail sent' WHEN t.email_notification=2 THEN 'Expired, mail sent' END AS email_notification,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, t.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, t.modified_at";
            $sql .= " from ".Tag::$tableName." t";
            $sql .= " LEFT JOIN organization o ON o.id=t.organization_id";
            $sql .= " LEFT JOIN user u ON u.id=t.user_id";
            $sql .= " LEFT JOIN user c ON c.id=t.created_by";
            $sql .= " LEFT JOIN user m ON m.id=t.modified_by";
            $sql .= " ORDER BY t.id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Tag);
    }

    public static function getTagByMacAddress($macAddress) {
        $tag = null;
        $conn = DbUtil::connect();
        $sql = "SELECT * FROM ".self::$tableName." WHERE `mac_address`='".$macAddress."'";
        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Tag);
        if ($list !== false && !empty($list)) {
            $tag = $list[0];
        }
        return $tag;
    }

    public static function updateByField($listValues, $conditionalField, $updateFields) {
        $conn = DbUtil::connect();
        $updateFieldMapping = array("updateorganization_id"=>"organization_id", "update_status"=>"is_active");

        $sql = "UPDATE ".self::$tableName." set ";
        foreach ($updateFields as $key=>$value) {
            if (array_key_exists($key, $updateFieldMapping)) {
                if ($key == 'update_status' && $value == 0) {
                    $sql .= "user_id=null, ";
                }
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

    public static function getTagsByOrganization($organizationIdsList, $userId=null) {
        $tagList = array();
        $conn = DbUtil::connect();
        $sql = "SELECT `id`, `name` FROM ".self::$tableName." WHERE is_deleted=0 AND is_active=1";
        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id in (".$organizationIdsList.")";
        }
        if (!empty($userId)) {
            $sql .= " AND (activation_date IS NULL OR DATEDIFF(DATE_ADD(activation_date, INTERVAL lifespan WEEK), CURDATE())>0)";
            $sql .= " AND (user_id IS NULL OR user_id=0)";
            $sql .= " UNION SELECT `id` AS value, `name` AS name FROM tag WHERE user_id=".$userId." AND is_active=1 AND organization_id in (".$organizationIdsList.")";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        while ($rec = $res->fetch_assoc()) {
            $tagList[$rec['id']] = $rec['name'];
        }
        return $tagList;
    }

    public static function getTagStatus($macAddress) {
        $tagStatus = false;
        if (!empty($macAddress)) {
            $conn = DbUtil::connect();
            $sql = "SELECT count(*) as tagCount FROM ".self::$tableName." WHERE `mac_address`='".$macAddress."' AND is_active=1 AND is_deleted=0 ";
            $sql .= "AND (activation_date IS NULL OR DATE_ADD(activation_date, INTERVAL lifespan WEEK)>DATE(now()))";
            $res = DbUtil::getSelectResult($conn, $sql);
            $rec = $res->fetch_assoc();
            if ($rec['tagCount'] > 0) {
                $tagStatus = true;
            }
        }
        return $tagStatus;
    }
}
?>
