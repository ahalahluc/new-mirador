<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class ResetPassword extends BaseModel {

    public static $tableName = 'reset_password';
    public static $fieldMap = array('id'=>'id', 'userId'=>'user_id', 'token'=>'token', 'createdAt'=>'created_at', 'createdFrom'=>'created_from', 'expiresAt'=>'expires_at', 'closesAt'=>'closes_at');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $userId
    **/
    var $userId;
    /**
    *@var $token
    **/
    var $token;
    /**
    *@var $createdAt
    **/
    var $createdAt;
    /**
    *@var $createdFrom
    **/
    var $createdFrom;
    /**
    *@var $expiresAt
    **/
    var $expiresAt;
    /**
    *@var $closesAt
    **/
    var $closesAt;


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
     *initializes an ResetPassword object
     *validates that all necessary field values are provided
     *@param $id integer the ResetPassword id; pass an id <0 to get an empty ResetPassword object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['userId'])
                && isset($values['token'])
                && isset($values['createdAt'])
                && isset($values['expiresAt'])
            ) {
                $resetPassword = new ResetPassword($values);
                return $resetPassword;
            }//end if all required values are set
        }//end if $values is an array
        if(isset($id) && $id < 0)
            return new ResetPassword;//return an empty object
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new ResetPassword);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the resetPassword
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new ResetPassword);
    }

    public static function getResetPasswordByToken($token=null) {
        if (!empty($token)) {
            $conn = DbUtil::connect();
            $sql = "SELECT * FROM ".self::$tableName." WHERE token='".$token."' ORDER BY id DESC";
            $res = DbUtil::getSelectResult($conn, $sql);
            $list = parent::renderResultSet($res, self::$fieldMap, new ResetPassword);
            if ($list !== false && !empty($list)) {
                return $list[0];
            }
        }
        return false;
    }
    /**
     *updates/insert the resetPassword in the database with the member variable values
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
            $sql = "insert into ".$this->getTableName()." (`user_id`, `token`, `created_at`, `created_from`, `expires_at`, `closes_at`)\n";
            $sql .= "values (".$this->userId.", '".$this->token."', '".$this->createdAt."', '".$this->createdFrom."', '".$this->expiresAt."', '".$this->closesAt."')\n";
        }
        else {
            if ($this->id && $this->id > 0) {
                $sql = "update ".$this->getTableName()." set ";
                $sql .= "`user_id`=".$this->userId.", `token`='".$this->token."', `created_at`='".$this->createdAt."', `created_from`='".$this->createdFrom."', `expires_at`='".$this->expiresAt."', `closes_at`='".$this->closesAt."'\n";
                $sql .= "where id=".$this->id."\n";
            } else {
                return 'Failed to perform ResetPassword operation, please verify your input.';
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
