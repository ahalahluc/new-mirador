<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class AdminLog extends BaseModel {

    public static $tableName = '`admin_log`';
    public static $fieldMap = array('id'=>'id', 'method'=>'method', 'userId'=>'user_id', 'organizationId'=>'organization_id',
        'entityName'=>'entity_name', 'recordId'=>'record_id', 'oldValue'=>'old_value', 'newValue'=>'new_value', 'delta'=>'delta', 'changedAt'=>'changed_at');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $method
    **/
    var $method;
    /**
    *@var $userId
    **/
    var $userId;
    /**
    *@var $organizationId
    **/
    var $organizationId;
    /**
    *@var $entityName
    **/
    var $entityName;
    /**
    *@var $recordId
    **/
    var $recordId;
    /**
    *@var $oldValue
    **/
    var $oldValue;
    /**
    *@var $newValue
    **/
    var $newValue;
    /**
    *@var $delta
    **/
    var $delta;
    /**
    *@var $changedAt
    **/
    var $changedAt;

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
     *initializes an AdminLog object
     *validates that all necessary field values are provided
     *@param $id integer the AdminLog id; pass an id <0 to get an empty AdminLog object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['method'])
                && isset($values['userId'])
                && isset($values['entityName'])
                && isset($values['recordId'])
                && isset($values['changedAt'])
            ) {
                $adminLog = new AdminLog($values);
                return $adminLog;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new AdminLog; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select `admin_log`.id, `admin_log`.method, CONCAT(user.first_name, ' ', user.last_name) as user_id,";
            $sql .= " organization.name as organization_id, `admin_log`.entity_name, `admin_log`.record_id, `admin_log`.delta,";
            $sql .= " `admin_log`.delta, `admin_log`.changed_at";
            $sql .= " from ".self::$tableName;
            $sql .= " LEFT JOIN user ON user.id = `admin_log`.user_id";
            $sql .= " LEFT JOIN organization ON organization.id = `admin_log`.organization_id";
            $sql .= " WHERE `admin_log`.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new AdminLog);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the adminLog
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select `admin_log`.id, `admin_log`.method, CONCAT(user.first_name, ' ', user.last_name) as user_id,";
            $sql .= " organization.name as organization_id, `admin_log`.entity_name, `admin_log`.record_id, `admin_log`.delta,";
            $sql .= " `admin_log`.delta, `admin_log`.changed_at";
            $sql .= " from ".self::$tableName;
            $sql .= " LEFT JOIN user ON user.id = `admin_log`.user_id";
            $sql .= " LEFT JOIN organization ON organization.id = `admin_log`.organization_id";
            $sql .= " ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new AdminLog);
    }

    /**
     *updates/insert the adminLog in the database with the member variable values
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
            $oldValue = (!empty($this->oldValue))?mysqli_real_escape_string($conn, $this->oldValue):'';
            $newValue = (!empty($this->newValue))?mysqli_real_escape_string($conn, $this->newValue):'';
            $delta = (!empty($this->delta))?mysqli_real_escape_string($conn, $this->delta):'';
            $sql = "insert into ".$this->getTableName()." (`method`, `user_id`, `organization_id`, `entity_name`, `record_id`, `old_value`, `new_value`,";
            $sql .= " `delta`, `changed_at`)\n";
            $sql .= "values ('".$this->method."', ".$this->userId.", ".$this->organizationId.", '".$this->entityName."', ";
            $sql .= $this->recordId.", '".$oldValue."', '".$newValue."', '".$delta."', '".$this->changedAt."')\n";
        } else {
            return 'Admin Log can not be updated.';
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
