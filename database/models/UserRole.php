<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class UserRole extends BaseModel {

    public static $tableName = 'user_role';
    public static $fieldMap = array( 'id'=>'id', 'userOrganizationDepartmentId'=>'user_organization_department_id', 'roleId'=>'role_id');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $userOrganizationDepartmentId
    **/
    var $userOrganizationDepartmentId;
    /**
    *@var $roleId
    **/
    var $roleId;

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
     *initializes an UserRole object
     *validates that all necessary field values are provided
     *@param $id integer the UserRole id; pass an id <0 to get an empty UserRole object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id']) && isset($values['userOrganizationDepartmentId']) && isset($values['roleId'])) {
                $userRole = new UserRole($values);
                return $userRole;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new UserRole; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new UserRole);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the userRole
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new UserRole);
    }

    /**
     *updates/insert the userRole in the database with the member variable values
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
            $sql = "insert into ".$this->getTableName()." (`user_organization_department_id`, `role_id`)\n";
            $sql.= "values ('".$this->userOrganizationDepartmentId."', '".$this->roleId."')\n";
        } else {
            if ($this->id && $this->id > 0) {
                $sql = "update ".$this->getTableName()." set ";
                $sql.= "`user_organization_department_id`=".$this->userOrganizationDepartmentId."', `role_id`=".$this->roleId."\n";
                $sql.= "where id=".$this->id."\n";
            } else {
                return 'Failed to perform UserRole operation, please verify your input.';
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
}
?>
