<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'BaseModel.php';

class Role extends BaseModel {

    public static $tableName = 'role';
    public static $fieldMap = array('id'=>'id', 'role'=>'role', 'description'=>'description');

    /**
     *@var $id integer
     */
    var $id;
    /**
     *@var $role string
     */
    var $role;
    /**
     *@var $description string
     */
    var $description;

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
     *initializes an Role object
     *validates that all necessary field values are provided
     *@param $id integer the Role id; pass an id <0 to get an empty Role object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id']) && isset($values['role'])) {
                $role = new Role($values);
                return $role;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new Role; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }
        
        $res = DbUtil::getSelectResult($conn, $sql);
        $roles = parent::renderResultSet($res, self::$fieldMap, new Role);
        if ($roles !== false && !empty($roles)) {
            return $roles[0];
        }
        return null;
    }

    /**
     *returns the role
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Role);
    }

    /**
     *returns the role
     */
    public static function getRole($full=false) {
        $roles = array();
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }		
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Role);
    }

    /**
     *returns the roles for given role name
     *@param $role string the role
     */

    public static function getRoleByRole($role, $full=false) {
        $role = trim($role);
        if (!isset($role) || empty($role)) {
            throw new Exception("Role name is required to find User by role!\n");
        }
        $conn = DbUtil::connect();
        
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE role='".strtoupper($role)."'\n";
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE role='".strtoupper($role)."'\n";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Role);
    }

    /**
     *updates/insert the role in the database with the member variable values
     *@throws Exception if required fields are not populated
     */
    public function save() {
        if (!isset($this->role) || empty($this->role)) {
            throw new Exception("Role is required!\n");
        }
        $this->role = strtoupper(trim($this->role));
        $role = Role::getRoleByRole($this->role);
        //will we insert or update
        $insert = true;
        if ($this->id > 0) {
            $insert = false;
        } else {
            if ($role !== false) {
                throw new Exception("Role with given role name exists!\n");
            }
        }

        $conn = DbUtil::connect();

        if ($insert) {
            $sql = "insert into ".$this->getTableName()." (`role`, `description`)\n";
            $sql.= "values ('".$this->role."', '".$this->description."')\n";
        } else {
            if ($this->id && $this->id > 0) {
                $sql = "update ".$this->getTableName()." set ";
                $sql.= "`role`='".$this->role."', `description`='".mysqli_real_escape_string($conn, $this->description)."'\n";
                $sql.= "where id=".$this->id."\n";
            } else {
                return 'Failed to perform Role operation, please verify your input.';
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
