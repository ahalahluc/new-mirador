<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class RolePermission extends BaseModel {

    public static $tableName = 'role_permission';
    public static $fieldMap = array('id'=>'id', 'roleId'=>'role_id', 'permissionId'=>'permission_id');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $roleId
    **/
    var $roleId;
    /**
    *@var $permissionId
    **/
    var $permissionId;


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
     *initializes an RolePermission object
     *validates that all necessary field values are provided
     *@param $id integer the RolePermission id; pass an id <0 to get an empty RolePermission object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['roleId'])
                && isset($values['permissionId'])
            ) {
                $rolePermission = new RolePermission($values);
                return $rolePermission;
            }//end if all required values are set
        }//end if $values is an array
        if(isset($id) && $id < 0)
            return new RolePermission;//return an empty object
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select rp.id, r.role as role_id, CONCAT(p.entity, '=>', p.operation) as permission_id";
            $sql .= " from ".self::$tableName." rp";
            $sql .= " LEFT JOIN role r ON r.id = rp.role_id";
            $sql .= " LEFT JOIN permission p ON p.id = rp.permission_id";
            $sql .= " WHERE rp.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new RolePermission);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the rolePermission
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select rp.id, r.role as role_id, CONCAT(p.entity, '=>', p.operation) as permission_id";
            $sql .= " from ".self::$tableName." rp";
            $sql .= " LEFT JOIN role r ON r.id = rp.role_id";
            $sql .= " LEFT JOIN permission p ON p.id = rp.permission_id";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new RolePermission);
    }

    /**
     *updates/insert the rolePermission in the database with the member variable values
     *@throws Exception if required fields are not populated
     */
    public function save() {
        /*if(!isset($this->userId) || empty($this->userId))
            throw new Exception("User Id is required!\n");*/
        //will we insert or update
        $insert = true;
        if ($this->id>0) {
            $insert = false;
        }

        $conn = DbUtil::connect();

        if ($insert) {
            $sql = "insert into ".$this->getTableName()." (`role_id`, `permission_id`)\n";
            $sql .= "values (".$this->roleId.", ".$this->permissionId.")\n";
        }
        else {
            if ($this->id && $this->id > 0) {
                $sql = "update ".$this->getTableName()." set ";
                $sql .= "`role_id`=".$this->roleId.", `permission_id`=".$this->permissionId."\n";
                $sql .= "where id=".$this->id."\n";
            } else {
                return 'Failed to perform RolePermission operation, please verify your input.';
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
