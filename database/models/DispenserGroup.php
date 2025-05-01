<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'Dispenser.php';

class DispenserGroup extends BaseModel {

    public static $tableName = 'dispenser_group';
    public static $fieldMap = array('id'=>'id', 'name'=>'name', 'description'=>'description', 'organizationId'=>'organization_id',
        'compliantEvents'=>'compliant_events', 'isDeleted'=>'is_deleted', 'createdBy'=>'created_by', 'createdAt'=>'created_at', 'modifiedBy'=>'modified_by',
        'modifiedAt'=>'modified_at');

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
    *@var $organizationId
    **/
    var $organizationId;
    /**
    *@var $compliantEvents
    **/
    var $compliantEvents;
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
     *initializes an DispenserGroup object
     *validates that all necessary field values are provided
     *@param $id integer the DispenserGroup id; pass an id <0 to get an empty DispenserGroup object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['name'])
                && isset($values['organizationId'])
            ) {
                $dispenserGroup = new DispenserGroup($values);
                return $dispenserGroup;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new DispenserGroup; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select `dispenser_group`.id, `dispenser_group`.name, `dispenser_group`.description, organization.name as organization_id,";
            $sql .= " CASE WHEN `dispenser_group`.compliant_events=0 THEN 'None' WHEN `dispenser_group`.compliant_events=1 THEN 'Entry Compliant'";
            $sql .= " WHEN `dispenser_group`.compliant_events=2 THEN 'Exit Compliant' WHEN `dispenser_group`.compliant_events=3 THEN 'Both' END AS compliant_events,";
            $sql .= " CASE WHEN `dispenser_group`.is_deleted=0 THEN 'NO' WHEN `dispenser_group`.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, `dispenser_group`.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, `dispenser_group`.modified_at";
            $sql .= " from `dispenser_group` ";
            $sql .= " LEFT JOIN user c ON c.id = `dispenser_group`.created_by ";
            $sql .= " LEFT JOIN user m ON m.id = `dispenser_group`.modified_by ";
            $sql .= " LEFT JOIN organization ON organization.id = `dispenser_group`.organization_id ";
            $sql .= " WHERE `dispenser_group`.id=".$id;
        } else {
            $sql = "SELECT * from `dispenser_group` WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new DispenserGroup);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the dispenserGroup
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select `dispenser_group`.id, `dispenser_group`.name, `dispenser_group`.description, organization.name as organization_id,";
            $sql .= " CASE WHEN `dispenser_group`.compliant_events=0 THEN 'None' WHEN `dispenser_group`.compliant_events=1 THEN 'Entry Compliant'";
            $sql .= " WHEN `dispenser_group`.compliant_events=2 THEN 'Exit Compliant' WHEN `dispenser_group`.compliant_events=3 THEN 'Both' END AS compliant_events,";
            $sql .= " CASE WHEN `dispenser_group`.is_deleted=0 THEN 'NO' WHEN `dispenser_group`.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, `dispenser_group`.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, `dispenser_group`.modified_at";
            $sql .= " from `dispenser_group` ";
            $sql .= " LEFT JOIN user c ON c.id = `dispenser_group`.created_by ";
            $sql .= " LEFT JOIN user m ON m.id = `dispenser_group`.modified_by ";
            $sql .= " LEFT JOIN organization ON organization.id = `dispenser_group`.organization_id ";
            $sql .= " ORDER BY `dispenser_group`.id DESC";
        } else {
            $sql = "select * from `dispenser_group` ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new DispenserGroup);
    }

    public function save() {
        $insert = true;
        if ($this->id > 0) {
            $insert = false;
        }
        $compliantEvent = ($this->compliantEvents != "")?$this->compliantEvents:0;
        $conn = DbUtil::connect();

        if ($insert) {
            $sql = "insert into `dispenser_group` (`name`, `description`, `organization_id`, `compliant_events`, `created_by`, `created_at`)\n";
            $sql .= "values ('".mysqli_real_escape_string($conn, $this->name)."', '".mysqli_real_escape_string($conn, $this->description)."',";
            $sql .= " ".$this->organizationId.", ".$compliantEvent.", ".$this->createdBy.", '".$this->createdAt."')\n";
        } else {
            if ($this->id && $this->id > 0) {
                $sql = "update dispenser_group set ";
                $sql .= "`organization_id`=".$this->organizationId.", `name`='".mysqli_real_escape_string($conn, $this->name)."', ";
                $sql .= "`description`='".mysqli_real_escape_string($conn, $this->description)."', `compliant_events`=".$compliantEvent.", ";
                $sql .= "`modified_by`=".$this->modifiedBy.", `modified_at`='".$this->modifiedAt."'\n";
                $sql .= "where id=".$this->id."\n";
            } else {
                return 'Failed to perform Dispenser Group operation, please verify your input.';
            }
        }
        $res = DbUtil::insertRecord($conn, $sql);
        if ($res !== true) {
            $res = $conn->error;
        } else if ($insert) {
            $this->id = $conn->insert_id;
        }
        mysqli_close($conn);
        return $res;
    }

    public static function getDispenserGroupsByOrganization($organizationId) {
        $conn = DbUtil::connect();
        $dispenserGroupList = array();
        $sql = "select id, name from dispenser_group where is_deleted=0";
        if (!empty($organizationId)) {
            $sql .= " and organization_id in (".$organizationId.")";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        while ($rec = $res->fetch_assoc()) {
            $dispenserGroupList[$organizationId][] = $rec;
        }
        return $dispenserGroupList;
    }

    public static function updateByField($listValues, $conditionalField, $updateFields) {
        $conn = DbUtil::connect();
        $updateFieldMapping = array("update_compliant_events"=>"compliant_events");

        $sql = "UPDATE ".self::$tableName." set ";
        foreach ($updateFields as $key=>$value) {
            if (array_key_exists($key, $updateFieldMapping)) {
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

    public static function updateDispenserGroupToNone($organizationId) {
        $conn = DbUtil::connect();
        $groupList = "";
        $sql = "UPDATE dispenser_group SET compliant_events=0 WHERE organization_id=".$organizationId;
        $res = DbUtil::insertRecord($conn, $sql);
        if ($res !== true) {
            $res = $conn->error;
        }
        $sql = "SELECT GROUP_CONCAT(DISTINCT(id)) AS groupIds FROM dispenser_group WHERE organization_id=".$organizationId;
        if ($result = DbUtil::getSelectResult($conn, $sql)) {
            $rec = $result->fetch_assoc();
            $groupList = $rec['groupIds'];
        }
        if (!empty($groupList)) {
            Dispenser::updateCompliantEvent($groupList, null, 0);
        }
        return $res;
    }
}
?>
