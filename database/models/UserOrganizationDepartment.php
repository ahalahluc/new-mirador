<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class UserOrganizationDepartment extends BaseModel {

    public static $tableName = 'user_organization_department';
    public static $fieldMap = array( 'id'=>'id', 'userId'=>'user_id', 'organizationId'=>'organization_id', 'departmentId'=>'department_id');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $userId
    **/
    var $userId;
    /**
    *@var $organizationId
    **/
    var $organizationId;
    /**
    *@var $departmentId
    **/
    var $departmentId;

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
     *initializes an UserOrganizationDepartment object
     *validates that all necessary field values are provided
     *@param $id integer the UserOrganizationDepartment id; pass an id <0 to get an empty UserOrganizationDepartment object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id']) && isset($values['userId']) && isset($values['organizationId'])) {
                $userOrganizationDepartment = new UserOrganizationDepartment($values);
                return $userOrganizationDepartment;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new UserOrganizationDepartment; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new UserOrganizationDepartment);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the userOrganizationDepartment
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new UserOrganizationDepartment);
    }
}
?>
