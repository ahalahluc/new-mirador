<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class ApiLog extends BaseModel {

    public static $tableName = '`api_log`';
    public static $fieldMap = array('id'=>'id', 'dispenserId'=>'dispenser_id', 'url'=>'url', 'header'=>'header', 'requestBody'=>'request_body',
        'responseCode'=>'response_code', 'response'=>'response', 'batteryLevel'=>'battery_level', 'requestedAt'=>'requested_at', 'eventTime'=>'event_time');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $dispenserId
    **/
    var $dispenserId;
    /**
    *@var $url
    **/
    var $url;
    /**
    *@var $header
    **/
    var $header;
    /**
    *@var $requestBody
    **/
    var $requestBody;
    /**
    *@var $responseCode
    **/
    var $responseCode;
    /**
    *@var $response
    **/
    var $response;
    /**
    *@var $batteryLevel
    **/
    var $batteryLevel;
    /**
    *@var $requestedAt
    **/
    var $requestedAt;
    /**
    *@var $eventTime
    **/
    var $eventTime;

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
     *initializes an ApiLog object
     *validates that all necessary field values are provided
     *@param $id integer the ApiLog id; pass an id <0 to get an empty ApiLog object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['dispenserId'])
                && isset($values['url'])
                && isset($values['header'])
                && isset($values['requestedAt'])
            ) {
                $apiLog = new ApiLog($values);
                return $apiLog;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new ApiLog; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT `api_log`.id, d.name AS dispenser_id,";
            $sql .= " `api_log`.url, api_log.header, `api_log`.request_body, `api_log`.response_code, `api_log`.response,";
            $sql .= " `api_log`.battery_level, `api_log`.requested_at, `api_log`.eventTime";
            $sql .= " FROM ".self::$tableName;
            $sql .= " LEFT JOIN dispenser d ON d.id = `api_log`.dispenser_id";
            $sql .= " WHERE `api_log`.id=".$id;
        } else {
            $sql = "SELECT * FROM ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new ApiLog);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the apiLog
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * FROM ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "SELECT * FROM ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new ApiLog);
    }

    /**
     *updates/insert the apiLog in the database with the member variable values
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
            $sql = "insert into `api_log` (`dispenser_id`, `url`, `header`, `request_body`, `response_code`, `response`,";
            if ($this->batteryLevel)
                $sql .= " `battery_level`,";
            $sql .= " `requested_at`, `event_time`)\n";
            $sql .= "values ('".$this->dispenserId."', '".$this->url."',";
            $sql .= " '". $this->header."', '".htmlentities($this->requestBody, ENT_QUOTES, 'UTF-8')."',";
            $sql .= " '".$this->responseCode."', '".$this->response."',";
            if ($this->batteryLevel)
                $sql .= " ".$this->batteryLevel.",";
            $sql .= " '".$this->requestedAt."', '".$this->eventTime."')\n";
        } else {
            return 'Api Log can not be updated.';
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
