<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class AsynchronousDownload extends BaseModel {

    public static $tableName = 'asynchronous_download';
    public static $fieldMap = array( 'id'=>'id', 'userId'=>'user_id', 'guidCode'=>'guid_code', 'entityName'=>'entity_name', 'fileName'=>'file_name',
        'fileFormat'=>'file_format', 'query'=>'query', 'status'=>'status', 'emailStatus'=>'email_status', 'createdAt'=>'created_at');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $userId
    **/
    var $userId;
    /**
    *@var $guidCode
    **/
    var $guidCode;
    /**
    *@var $entityName
    **/
    var $entityName;
    /**
    *@var $fileName
    **/
    var $fileName;
    /**
    *@var $fileFormat
    **/
    var $fileFormat;
    /**
    *@var $query
    **/
    var $query;
    /**
    *@var $status
    **/
    var $status;
    /**
    *@var $emailStatus
    **/
    var $emailStatus;
    /**
    *@var $createdAt
    **/
    var $createdAt;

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
     *initializes an AsynchronousDownload object
     *validates that all necessary field values are provided
     *@param $id integer the AsynchronousDownload id; pass an id <0 to get an empty AsynchronousDownload object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])) {
                $userRole = new AsynchronousDownload($values);
                return $userRole;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new AsynchronousDownload; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new AsynchronousDownload);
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
        return parent::renderResultSet($res, self::$fieldMap, new AsynchronousDownload);
    }
}
?>
