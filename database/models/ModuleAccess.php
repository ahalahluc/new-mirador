<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'BaseModel.php';

class ModuleAccess extends BaseModel {

    public static $tableName = 'module_access';
    public static $fieldMap = array('id'=>'id', 'name'=>'name', 'description'=>'description', 'packages'=>'packages', 'accessLevel'=>'access_level');
    public static $moduleAccessLevel = array('Maintenance Monitoring'=>1, 'Maintenance Monitoring,Untagged Hygiene Events'=>2,
        'Maintenance Monitoring,Untagged Hygiene Events,Tagged Hygiene Event Identification'=>3,
        'Maintenance Monitoring,Untagged Hygiene Events,Tagged Hygiene Event Identification,End-User Logins'=>3,
        'Maintenance Monitoring,Untagged Hygiene Events,Tagged Hygiene Event Identification,Entry & Exit Compliance'=>4,
        'Maintenance Monitoring,Untagged Hygiene Events,Tagged Hygiene Event Identification,Entry & Exit Compliance,End-User Logins'=>4);

    /**
     *@var $id integer
     */
    var $id;
    /**
     *@var $name string
     */
    var $name;
    /**
     *@var $description string
     */
    var $description;
    /**
     *@var $packages string
     */
    var $packages;
    /**
     *@var $accessLevel integer
     */
    var $accessLevel;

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
     *initializes an ModuleAccess object
     *validates that all necessary field values are provided
     *@param $id integer the ModuleAccess id; pass an id <0 to get an empty ModuleAccess object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id']) && isset($values['name'])) {
                $moduleAccess = new ModuleAccess($values);
                return $moduleAccess;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new ModuleAccess; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }
        
        $res = DbUtil::getSelectResult($conn, $sql);
        $moduleAccess = parent::renderResultSet($res, self::$fieldMap, new ModuleAccess);
        if ($moduleAccess !== false && !empty($moduleAccess)) {
            return $moduleAccess[0];
        }
        return null;
    }

    /**
     *returns the moduleAccess
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new ModuleAccess);
    }

    public static function getLowLevelModuleAccess($moduleAccessId) {
        $moduleAccessList = array();
        $conn = DbUtil::connect();
        $sql = "select `id`, `name` from ".self::$tableName." WHERE access_level<=(select access_level from ".self::$tableName." where id=".$moduleAccessId.") ORDER BY access_level ASC";
        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $moduleAccessList[$rec['id']] = $rec['name'];
            }
        }
        return $moduleAccessList;
    }

    public static function moduleAccessChange($moduleAccessId) {
        $conn = DbUtil::connect();
        $moduleAccess = ModuleAccess::get($moduleAccessId);
        $moduleAccess->accessLevel = self::$moduleAccessLevel[$moduleAccess->packages];
        $moduleAccess->save();
    }
}
?>
