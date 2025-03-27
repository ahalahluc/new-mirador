<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'BaseModel.php';

class DispenserActivityHistory extends BaseModel {

    public static $tableName = 'dispenser_tag_activity';
    public static $fieldMap = array('id'=>'id', 'dispenserId'=>'dispenser_id', 'dispenserType'=>'dispenser_type', 'dispenserGroupId'=>'dispenser_group_id',
        'organizationId'=>'organization_id', 'departmentId'=>'department_id', 'userId'=>'user_id', 'userTypeId'=>'user_type_id', 'sanitizedAt'=>'sanitized_at');

    /**
     *@var $id integer
     */
    var $id;
    /**
     *@var $dispenserId string
     */
    var $dispenserId;
    /**
     *@var $dispenserType string
     */
    var $dispenserType;
    /**
     *@var $dispenserGroupId string
     */
    var $dispenserGroupId;
    /**
     *@var $organizationId string
     */
    var $organizationId;
    /**
     *@var $departmentId string
     */
    var $departmentId;
    /**
     *@var $userId string
     */
    var $userId;
    /**
     *@var $userTypeId string
     */
    var $userTypeId;
    /**
     *@var $sanitizedAt string
     */
    var $sanitizedAt;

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
     *initializes an DispenserActivityHistory object
     *validates that all necessary field values are provided
     *@param $id integer the DispenserActivityHistory id; pass an id <0 to get an empty DispenserActivityHistory object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])) {
                $dispenserActivityHistory = new DispenserActivityHistory($values);
                return $dispenserActivityHistory;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new DispenserActivityHistory; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }
        
        $res = DbUtil::getSelectResult($conn, $sql);
        $dispenserActivityHistorys = parent::renderResultSet($res, self::$fieldMap, new DispenserActivityHistory);
        if ($dispenserActivityHistorys !== false && !empty($dispenserActivityHistorys)) {
            return $dispenserActivityHistorys[0];
        }
        return null;
    }

    /**
     *returns the DispenserActivityHistory
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new DispenserActivityHistory);
    }

    public static function getForList($id, $values=null, $full=false, $organizationIdsList) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['dispenserId'])
                && isset($values['organizationId'])
            ) {
                $dispenserTagActivity = new DispenserTagActivity($values);
                return $dispenserTagActivity;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new DispenserTagActivity; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT dispenser_tag_activity.id, dispenser.name AS dispenser_id, organization.name AS organization_id, user_type.name AS user_type_id, ";
            $sql .= "CASE WHEN dispenser_tag_activity.user_id IS NOT NULL THEN CASE WHEN uod.organization_id IN (".implode(",", $organizationIdsList).") THEN concat(user.first_name, ' ', user.last_name) ELSE '' END ";
            $sql .= "ELSE CASE WHEN dispenser_tag_activity.tag_id IS NOT NULL THEN CASE WHEN tag.organization_id IN (".implode(",", $organizationIdsList).") THEN tag.mac_address ELSE '' END ELSE '' END END AS user_id, ";
            $sql .= "dispenser_tag_activity.sanitized_at AS sanitized_at, department.name AS department_id, dispenser_group.name AS dispenser_group_id, ";
            $sql .= "CASE WHEN liquid_threshold.dispenser_type=0 THEN 'Sanitizer' WHEN liquid_threshold.dispenser_type=1 THEN 'Soap' END AS dispenser_type ";
            $sql .= "FROM `dispenser_tag_activity` ";
            $sql .= "LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
            $sql .= "LEFT JOIN organization on organization.id=dispenser_tag_activity.organization_id ";
            $sql .= "LEFT JOIN user on user.id=dispenser_tag_activity.user_id ";
            $sql .= "LEFT JOIN user_organization_department AS uod ON uod.user_id=dispenser_tag_activity.user_id ";
            $sql .= "LEFT JOIN user_type ON user_type.id=user.user_type_id ";
            $sql .= "LEFT JOIN tag ON tag.id=dispenser_tag_activity.tag_id ";
            $sql .= "LEFT JOIN department ON department.id=dispenser.department_id ";
            $sql .= "LEFT JOIN dispenser_group ON dispenser_group.id=dispenser.dispenser_group_id ";
            $sql .= "LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id ";
            $sql .= " WHERE dispenser_tag_activity.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new DispenserTagActivity);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    public static function globalSearch($className, $searchString, $organizationIdsList) {
        $conn = DbUtil::connect();
        $searchResult = array();

        $sql = "SELECT concat('".$className."', ' = ', `id`) AS `id`, `id` AS name";
        $sql .= " FROM dispenser_tag_activity WHERE organization_id IN (".implode(",", $organizationIdsList).") AND ";
        $sql .= " id LIKE '%".trim($searchString)."%' ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $searchResult[$rec['id']] = $rec['name'];
            }
        }
        return $searchResult;
    }
}
?>
