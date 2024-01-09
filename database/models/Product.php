<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class Product extends BaseModel {

    public static $tableName = '`product`';
    public static $fieldMap = array('id'=>'id', 'name'=>'name', 'description'=>'description', 'quantity'=>'quantity', 'isDeleted'=>'is_deleted',
        'createdBy'=>'created_by', 'createdAt'=>'created_at', 'modifiedBy'=>'modified_by', 'modifiedAt'=>'modified_at');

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
    *@var $quantity
    **/
    var $quantity;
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
     *initializes an Product object
     *validates that all necessary field values are provided
     *@param $id integer the Product id; pass an id <0 to get an empty Product object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id']) && isset($values['name']) && isset($values['quantity']) && isset($values['isDeleted'])) {
                $product = new Product($values);
                return $product;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new Product; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT p.id, p.name, p.description, p.quantity,";
            $sql .= " CASE WHEN p.is_deleted=0 THEN 'NO' WHEN p.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, p.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, p.modified_at";
            $sql .= " from `product` as p";
            $sql .= " LEFT JOIN user c ON c.id = p.created_by";
            $sql .= " LEFT JOIN user m ON m.id = p.modified_by";
            $sql .= " WHERE p.id=".$id;
        } else {
            $sql = "SELECT * from `product` WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Product);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the product
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT p.id, p.name, p.description, p.quantity,";
            $sql .= " CASE WHEN p.is_deleted=0 THEN 'NO' WHEN p.is_deleted=1 THEN 'YES' END AS is_deleted,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, p.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, p.modified_at";
            $sql .= " from `product` as p";
            $sql .= " LEFT JOIN user c ON c.id = p.created_by";
            $sql .= " LEFT JOIN user m ON m.id = p.modified_by";
            $sql .= " ORDER BY id DESC";
        } else {
            $sql = "select * from `product` ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Product);
    }
}
?>
