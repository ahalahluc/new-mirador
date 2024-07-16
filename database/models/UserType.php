<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class UserType extends BaseModel {

    public static $tableName = 'user_type';
    public static $fieldMap = array( 'id'=>'id', 'name'=>'name', 'description'=>'description');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $name
    **/
    var $name;
    /**
    *@var $description
    **/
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
     *initializes an UserType object
     *validates that all necessary field values are provided
     *@param $id integer the UserType id; pass an id <0 to get an empty UserType object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id']) && isset($values['name'])) {
                $userType = new UserType($values);
                return $userType;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new UserType; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new UserType);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the userType
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY name ASC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new UserType);
    }
}
?>
