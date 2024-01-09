<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class Permission extends BaseModel {

    public static $tableName = 'permission';
    public static $fieldMap = array('id'=>'id', 'entity'=>'entity', 'operation'=>'operation', 'description'=>'description');
    /**
     *@var $id integer
     */
    var $id;
    /**
     *@var $entity string
     */
    var $entity;
    /**
     *@var $operation string
     */
    var $operation;
    /**
     *@var $description string
     */
    var $description;

    public function __construct($values = array()){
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
     *initializes an Permission object
     *validates that all necessary field values are provided
     *@param $id integer the Permission id; pass an id <0 to get an empty Permission object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false){
        if ($values && is_array($values)) {
            if (isset($values['id']) && isset($values['entity']) && isset($values['operation'])) {
                $permission = new Permission($values);
                return $permission;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new Permission; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }
        
        $res = DbUtil::getSelectResult($conn, $sql);
        $permissions = parent::renderResultSet($res, self::$fieldMap, new Permission);
        if ($permissions !== false && !empty($permissions)) {
            return $permissions[0];
        }
        return null;
    }

    /**
     *returns the permission
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Permission);
    }

    /**
     *returns the permission
     */
    public static function getPermission($full=false) {
        $permissions = array();
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }		
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Permission);
    }

    /**
     *returns the permissions for given entity name and operation
     *@param $permission string the permission
     */
    public static function getPermissionByEntity($entity, $operation=null, $full=false) {
        $entity = trim($entity);
        if (!isset($entity) || empty($entity)) {
            throw new Exception("Entity name is required to find Permission by entity!\n");
        }
        $conn = DbUtil::connect();
        $operationPart = "";
        if ($operation != null) {
            $operationPart = " and operation='".strtoupper($operation)."' ";
        }
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE entity='".strtoupper($entity)."'".$operationPart."\n";
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE entity='".strtoupper($entity)."'".$operationPart."\n";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Permission);
    }

    /**
     *updates/insert the permission in the database with the member variable values
     *@throws Exception if required fields are not populated
     */
    public function save(){
        if (!isset($this->entity) || empty($this->entity)) {
            throw new Exception("Entity is required!\n");
        }
        $this->entity = strtoupper(trim($this->entity));
        if (!isset($this->operation) || empty($this->operation)) {
            throw new Exception("Operation is required!\n");
        }
        $this->operation = strtoupper(trim($this->operation));

        //will we insert or update
        $insert = true;
        if ($this->id > 0) {
            $insert = false;
        } else {
            $permission = Permission::getPermissionByEntity($this->entity, $this->operation);
            if ($permission !== false) {
                throw new Exception("Permission with given entity and operation name exists!\n");
            }
        }

        $conn = DbUtil::connect();

        if ($insert) {
            $sql = "insert into ".$this->getTableName()." (`entity`, `operation`, `description`)\n";
            $sql.= "values ('".$this->entity."', '".$this->operation."', '".$this->description."')\n";
        } else {
            if ($this->id && $this->id > 0) {
                $sql = "update ".$this->getTableName()." set ";
                $sql.= "`entity`='".$this->entity."', `operation`='".$this->operation."', `description`='".mysqli_real_escape_string($conn, $this->description)."'\n";
                $sql.= "where id=".$this->id."\n";
            } else {
                return 'Failed to perform Permission operation, please verify your input.';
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
