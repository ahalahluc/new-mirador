<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class LiquidThreshold extends BaseModel {

    public static $tableName = '`liquid_threshold`';
    public static $fieldMap = array('id'=>'id', 'name'=>'name', 'description'=>'description', 'dispenserType'=>'dispenser_type',
        'maxDipenseCount'=>'max_dipense_count', 'lowLiquidThreshold'=>'low_liquid_threshold', 'criticalLiquidThreshold'=>'critical_liquid_threshold',
        'isDeleted'=>'is_deleted', 'createdBy'=>'created_by', 'createdAt'=>'created_at', 'modifiedBy'=>'modified_by', 'modifiedAt'=>'modified_at');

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
    /**
    *@var $dispenserType
    **/
    var $dispenserType;
    /**
    *@var $maxDipenseCount
    **/
    var $maxDipenseCount;
    /**
    *@var $lowLiquidThreshold
    **/
    var $lowLiquidThreshold;
    /**
    *@var $criticalLiquidThreshold
    **/
    var $criticalLiquidThreshold;
    /**
    *@var $isDeleted
    **/
    var $isDeleted;
    /**
    *@var $createdBy
    **/
    var $createdBy;
    /**
    *@var $createdAt
    **/
    var $createdAt;
    /**
    *@var $modifiedBy
    **/
    var $modifiedBy;
    /**
    *@var $modifiedAt
    **/
    var $modifiedAt;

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
     *initializes an LiquidThreshold object
     *validates that all necessary field values are provided
     *@param $id integer the LiquidThreshold id; pass an id <0 to get an empty LiquidThreshold object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['name'])
            ) {
                $liquidThreshold = new LiquidThreshold($values);
                return $liquidThreshold;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new LiquidThreshold; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT `liquid_threshold`.id, `liquid_threshold`.name, `liquid_threshold`.description, `liquid_threshold`.max_dipense_count,";
            $sql .= " CASE WHEN `liquid_threshold`.dispenser_type=0 THEN 'Sanitizer' WHEN `liquid_threshold`.dispenser_type=1 THEN 'Soap' END AS dispenser_type,";
            $sql .= " `liquid_threshold`.low_liquid_threshold, `liquid_threshold`.critical_liquid_threshold,";
            $sql .= " CASE WHEN `liquid_threshold`.is_deleted=0 THEN 'NO' WHEN `liquid_threshold`.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) AS created_by, `liquid_threshold`.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, `liquid_threshold`.modified_at";
            $sql .= " FROM `liquid_threshold`";
            $sql .= " LEFT JOIN user c ON c.id=`liquid_threshold`.created_by";
            $sql .= " LEFT JOIN user m ON m.id=`liquid_threshold`.modified_by";
            $sql .= " WHERE `liquid_threshold`.id=".$id;
        } else {
            $sql = "SELECT * FROM `liquid_threshold` WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new LiquidThreshold);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the liquidThreshold
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT `liquid_threshold`.id, `liquid_threshold`.name, `liquid_threshold`.description, `liquid_threshold`.max_dipense_count,";
            $sql .= " CASE WHEN `liquid_threshold`.dispenser_type=0 THEN 'Sanitizer' WHEN `liquid_threshold`.dispenser_type=1 THEN 'Soap' END AS dispenser_type,";
            $sql .= " `liquid_threshold`.low_liquid_threshold, `liquid_threshold`.critical_liquid_threshold,";
            $sql .= " CASE WHEN `liquid_threshold`.is_deleted=0 THEN 'NO' WHEN `liquid_threshold`.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) AS created_by, `liquid_threshold`.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, `liquid_threshold`.modified_at";
            $sql .= " FROM `liquid_threshold` ";
            $sql .= " LEFT JOIN user c ON c.id=`liquid_threshold`.created_by ";
            $sql .= " LEFT JOIN user m ON m.id=`liquid_threshold`.modified_by ";
            $sql .= " ORDER BY `liquid_threshold`.id DESC";
        } else {
            $sql = "SELECT * FROM `liquid_threshold` ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new LiquidThreshold);
    }
}
?>
