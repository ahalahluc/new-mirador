<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class SignoflifeUpdate extends BaseModel {

    public static $tableName = 'signoflife_update';
    public static $fieldMap = array('id'=>'id', 'dispenserId'=>'dispenser_id', 'dispenserGroupId'=>'dispenser_group_id', 'signOfLife'=>'sign_of_life',
        'createdAt'=>'created_at');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $dispenserId
    **/
    var $dispenserId;
    /**
    *@var $dispenserGroupId
    **/
    var $dispenserGroupId;
    /**
    *@var $signOfLife
    **/
    var $signOfLife;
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
     *initializes an SignoflifeUpdate object
     *validates that all necessary field values are provided
     *@param $id integer the SignoflifeUpdate id; pass an id <0 to get an empty SignoflifeUpdate object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['dispenserId'])
                && isset($values['createdAt'])
            ) {
                $signoflifeUpdate = new SignoflifeUpdate($values);
                return $signoflifeUpdate;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new SignoflifeUpdate; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select signoflife_update.id, dispenser.name as dispenser_id, dispenser_group.name as dispenser_group_id,";
            $sql .= " signoflife_update.sign_of_life, signoflife_update.created_at from ".self::$tableName."";
            $sql .= " LEFT JOIN dispenser ON dispenser.id=signoflife_update.dispenser_id";
            $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=signoflife_update.dispenser_group_id";
            $sql .= " WHERE signoflife_update.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new SignoflifeUpdate);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the signoflifeUpdate
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select signoflife_update.id, dispenser.name as dispenser_id, dispenser_group.name as dispenser_group_id,";
            $sql .= " signoflife_update.sign_of_life, signoflife_update.created_at from ".self::$tableName."";
            $sql .= " LEFT JOIN dispenser ON dispenser.id=signoflife_update.dispenser_id";
            $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=signoflife_update.dispenser_group_id";
            $sql .= " ORDER BY signoflife_update.created_at DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new SignoflifeUpdate);
    }

    public static function getSignoflifeDispenserCount($dispenserGroupId, $dispenserIds) {
        $conn = DbUtil::connect();
        $dispenserCount = 0;
        if (!empty($dispenserGroupId)) {
            $sql = "SELECT COUNT(*) AS cnt FROM signoflife_update WHERE dispenser_group_id=".$dispenserGroupId." AND sign_of_life=1";
            if (!empty($dispenserIds)) {
                $sql .= " AND dispenser_id in (".$dispenserIds.")";
            }

            $res = DbUtil::getSelectResult($conn, $sql);
            if ($res && $rec = $res->fetch_assoc()) {
                $dispenserCount = $rec['cnt'];
            }
        }
        return $dispenserCount;
    }
}
?>
