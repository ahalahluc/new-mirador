<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class DispenserConfigurationUpdateLog extends BaseModel {

    public static $tableName = '`dispenser_configuration_update_log`';
    public static $fieldMap = array('id'=>'id', 'dispenserId'=>'dispenser_id', 'oldConfigurationId'=>'old_configuration_id', 'newConfigurationId'=>'new_configuration_id', 'oldConfiguration'=>'old_configuration', 'newConfiguration'=>'new_configuration', 'updatedAt'=>'updated_at');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $dispenserId
    **/
    var $dispenserId;
    /**
    *@var $oldConfigurationId
    **/
    var $oldConfigurationId;
    /**
    *@var $newConfigurationId
    **/
    var $newConfigurationId;
    /**
    *@var $oldConfiguration
    **/
    var $oldConfiguration;
    /**
    *@var $newConfiguration
    **/
    var $newConfiguration;
    /**
    *@var $updatedAt
    **/
    var $updatedAt;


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
     *initializes an DispenserConfigurationUpdateLog object
     *validates that all necessary field values are provided
     *@param $id integer the DispenserConfigurationUpdateLog id; pass an id <0 to get an empty DispenserConfigurationUpdateLog object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['updatedAt'])
            ) {
                $dispenserConfigurationUpdateLog = new DispenserConfigurationUpdateLog($values);
                return $dispenserConfigurationUpdateLog;
            }//end if all required values are set
        }//end if $values is an array
        if (isset($id) && $id < 0)
            return new DispenserConfigurationUpdateLog;//return an empty object
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select dispenser_configuration_update_log.id, CONCAT(dispenser.name, ' (', dispenser.serial_number, ')') as dispenser_id ";
            $sql .= ", dispenser_configuration_update_log.old_configuration_id, dispenser_configuration_update_log.new_configuration_id ";
            $sql .= ", dispenser_configuration_update_log.old_configuration, dispenser_configuration_update_log.new_configuration ";
            $sql .= ", dispenser_configuration_update_log.updated_at ";
            $sql .= " from dispenser_configuration_update_log ";
            $sql .= " LEFT JOIN dispenser ON dispenser.id = dispenser_configuration_update_log.dispenser_id ";
            $sql .= " WHERE dispenser_configuration_update_log.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new DispenserConfigurationUpdateLog);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the dispenserConfigurationUpdateLog
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select dispenser_configuration_update_log.id, CONCAT(dispenser.name, ' (', dispenser.serial_number, ')') as dispenser_id ";
            $sql .= ", dispenser_configuration_update_log.old_configuration_id, dispenser_configuration_update_log.new_configuration_id ";
            $sql .= ", dispenser_configuration_update_log.old_configuration, dispenser_configuration_update_log.new_configuration ";
            $sql .= ", dispenser_configuration_update_log.updated_at ";
            $sql .= " from dispenser_configuration_update_log ";
            $sql .= " LEFT JOIN dispenser ON dispenser.id = dispenser_configuration_update_log.dispenser_id ";
            $sql .= " ORDER BY dispenser_configuration_update_log.id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new DispenserConfigurationUpdateLog);
    }

    /**
     *updates/insert the dispenserConfigurationUpdateLog in the database with the member variable values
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
            $sql = "insert into ".$this->getTableName()." (`dispenser_id`, `old_configuration_id`, `new_configuration_id`, `old_configuration`, `new_configuration`, `updated_at`)\n";
            $sql.= "values (".$this->dispenserId.", ".$this->oldConfigurationId.", ".$this->newConfigurationId.", '".$this->oldConfiguration."', '".$this->newConfiguration."', '".$this->updatedAt."')\n";
        }
        else {
            return 'Dispenser Configuration Update Log can not be changed.';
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
