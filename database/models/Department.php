<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class Department extends BaseModel {

    public static $tableName = '`department`';
    public static $fieldMap = array('id'=>'id', 'organizationId'=>'organization_id', 'name'=>'name', 'description'=>'description', 'isDeleted'=>'is_deleted',
        'createdBy'=>'created_by', 'createdAt'=>'created_at', 'modifiedBy'=>'modified_by', 'modifiedAt'=>'modified_at');
    public static $searchFields = "`name`";

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $organizationId
    **/
    var $organizationId;
    /**
    *@var $name
    **/
    var $name;
    /**
    *@var $description
    **/
    var $description;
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
        foreach ($values as $k=>$v) {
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
     *initializes an Department object
     *validates that all necessary field values are provided
     *@param $id integer the Department id; pass an id <0 to get an empty Department object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id']) && isset($values['organizationId']) && isset($values['name'])) {
                $department = new Department($values);
                return $department;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new Department; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select `department`.id, `department`.name, organization.name as organization_id, `department`.description,";
            $sql .= " CASE WHEN `department`.is_deleted=0 THEN 'NO' WHEN `department`.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, `department`.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, `department`.modified_at";
            $sql .= " FROM `department` ";
            $sql .= " LEFT JOIN organization ON organization.id = `department`.organization_id";
            $sql .= " LEFT JOIN user c ON c.id = `department`.created_by";
            $sql .= " LEFT JOIN user m ON m.id = `department`.modified_by";
            $sql .= " WHERE `department`.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Department);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the department
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select `department`.id, `department`.name, organization.name as organization_id, `department`.description,";
            $sql .= " CASE WHEN `department`.is_deleted=0 THEN 'NO' WHEN `department`.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, `department`.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, `department`.modified_at";
            $sql .= " FROM `department` ";
            $sql .= " LEFT JOIN organization ON organization.id = `department`.organization_id";
            $sql .= " LEFT JOIN user c ON c.id = `department`.created_by";
            $sql .= " LEFT JOIN user m ON m.id = `department`.modified_by";
            $sql .= " ORDER BY id DESC";
        } else {
            $sql = "select * from `department` ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Department);
    }

    /**
     *updates/insert the department in the database with the member variable values
     *@throws Exception if required fields are not populated
     */
    public function save() {
        /*if(!isset($this->userId) || empty($this->userId))
            throw new Exception("User Id is required!\n");*/
        //will we insert or update
        $insert = true;
        if ($this->id > 0) {
            $insert = false;
        }

        $conn = DbUtil::connect();

        if ($insert) {
            $sql = "insert into `department` (`organization_id`, `name`, `description`, `created_by`, `created_at`)\n";
            $sql .= "values (".$this->organizationId.", '".$this->name."',";
            $sql .= " '".mysqli_real_escape_string($conn, $this->description)."', ".$this->createdBy.", '".$this->createdAt."')\n";
        } else {
            if ($this->id && $this->id > 0) {
                $sql = "update ".$this->getTableName()." set ";
                $sql .= "`organization_id`=".$this->organizationId.", `name`='".$this->name."', ";
                $sql .= "`description`='".mysqli_real_escape_string($conn, $this->description)."', ";
                $sql .= "`is_deleted`=".$this->isDeleted.", `modified_by`=".$this->modifiedBy.", `modified_at`='".$this->modifiedAt."'\n";
                $sql .= "where id=".$this->id."\n";
            } else {
                return 'Failed to perform Department operation, please verify your input.';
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

    public static function getDepartmentsByOrganization($organizationId) {
        $conn = DbUtil::connect();
        $departmentList = array();
        $sql = "SELECT id, name, organization_id FROM department WHERE organization_id IN (".$organizationId.") AND is_deleted=0 ORDER BY name ASC";
        $res = DbUtil::getSelectResult($conn, $sql);
        while ($rec = $res->fetch_assoc()) {
            $departmentList[$rec['organization_id']][] = $rec;
        }
        return $departmentList;
    }

    public static function getDepartmentsIdsByOrganizationIds($organizationIds) {
        $conn = DbUtil::connect();
        $departmentList = array();
        $sql = "select GROUP_CONCAT(id) as ids from department where organization_id in (".implode(",", $organizationIds).") and is_deleted=0";
        $res = DbUtil::getSelectResult($conn, $sql);
        while ($rec = $res->fetch_assoc()) {
            $departmentList = explode(',', $rec['ids']);
        }
        return $departmentList;
    }
}
?>
