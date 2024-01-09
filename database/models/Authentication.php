<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class Authentication extends BaseModel {

    public static $tableName = '`authentication`';
    public static $fieldMap = array('id'=>'id', 'userId'=>'user_id', 'dispenserId'=>'dispenser_id', 'authToken'=>'auth_token', 'createdFrom'=>'created_from', 'generatedAt'=>'generated_at', 'expiredAt'=>'expired_at', 'refreshToken'=>'refresh_token');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $userId
    **/
    var $userId;
    /**
    *@var $dispenserId
    **/
    var $dispenserId;
    /**
    *@var $authToken
    **/
    var $authToken;
    /**
    *@var $createdFrom
    **/
    var $createdFrom;
    /**
    *@var $generatedAt
    **/
    var $generatedAt;
    /**
    *@var $expiredAt
    **/
    var $expiredAt;
    /**
    *@var $refreshToken
    **/
    var $refreshToken;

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
     *initializes an Authentication object
     *validates that all necessary field values are provided
     *@param $id integer the Authentication id; pass an id <0 to get an empty Authentication object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && (isset($values['userId']) || isset($values['dispenserId']))
                && isset($values['authToken'])
                && isset($values['generatedAt'])
                && isset($values['expiredAt'])
            ) {
                $authentication = new Authentication($values);
                return $authentication;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new Authentication; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from `authentication` WHERE id=".$id;
        } else {
            $sql = "SELECT * from `authentication` WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Authentication);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the authentication
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select * from `authentication` ORDER BY id DESC";
        } else {
            $sql = "select * from `authentication` ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Authentication);
    }

    public static function getAuthenticationByUser($userId) {
        $authentication = null;
        $conn = DbUtil::connect();
        $sql = "SELECT * from `authentication` WHERE user_id=".$userId." and expired_at>NOW()";
        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Authentication);
        if ($list !== false && !empty($list)) {
            $authentication = $list[0];
        }
        return $authentication;
    }

    public static function getAuthenticationByDispenser($dispenserId) {
        $authentication = null;
        $conn = DbUtil::connect();
        $sql = "SELECT * from `authentication` WHERE dispenser_id=".$dispenserId." and expired_at>NOW()";
        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Authentication);
        if ($list !== false && !empty($list)) {
            $authentication = $list[0];
        }
        return $authentication;
    }

    public static function getAuthenticationByToken($token) {
        $authentication = null;
        $conn = DbUtil::connect();
        $sql = "SELECT * from `authentication` WHERE auth_token='".$token."'";
        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Authentication);
        if ($list !== false && !empty($list)) {
            $authentication = $list[0];
        }
        return $authentication;
    }

    /**
     *updates/insert the authentication in the database with the member variable values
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
            $sql = "insert into `authentication` ( ";
            if ($this->userId)
                $sql .= "`user_id`,";
            if ($this->dispenserId)
                $sql .= " `dispenser_id`,";
            $sql .= " `auth_token`,  `created_from`,  `generated_at`,  `expired_at`,  `refresh_token`)\n";
            $sql .= " values (";
            if ($this->userId)
                $sql .= $this->userId.",";
            if ($this->dispenserId)
                $sql .= $this->dispenserId.",";
            $sql .= " '".$this->authToken."', '".$this->createdFrom."', '".date('Y-m-d H:i:s')."', '".date('Y-m-d H:i:s')."' + INTERVAL 24 HOUR, '".$this->refreshToken."')\n";
        } else {
            if ($this->id && $this->id > 0) {
                $sql = "update `authentication` set ";
                if ($this->userId)
                    $sql .= "user_id=".$this->userId.", ";
                if ($this->dispenserId)
                    $sql .= "dispenser_id=".$this->dispenserId.", ";
                $sql .= ", auth_token='".$this->authToken."', created_from='".$this->createdFrom."', generated_at='".$this->generatedAt."', expired_at='".$this->expiredAt."', refresh_token='".$this->refreshToken."'\n";
                $sql .= "where id=".$this->id."\n";
            } else {
                return 'Failed to perform Authentication operation, please verify your input.';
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
