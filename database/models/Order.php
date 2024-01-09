<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class Order extends BaseModel {

    public static $tableName = '`order`';
    public static $fieldMap = array('id'=>'id', 'orderId'=>'order_id', 'organizationId'=>'organization_id', 'productId'=>'product_id', 'quantity'=>'quantity', 'quantityShipped'=>'quantity_shipped', 'status'=>'status', 'createdBy'=>'created_by', 'createdAt'=>'created_at', 'modifiedBy'=>'modified_by', 'modifiedAt'=>'modified_at');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $orderId
    **/
    var $orderId;
    /**
    *@var $organizationId
    **/
    var $organizationId;
    /**
    *@var $productId
    **/
    var $productId;
    /**
    *@var $quantity
    **/
    var $quantity;
    /**
    *@var $quantityShipped
    **/
    var $quantityShipped;
    /**
    *@var $status
    **/
    var $status;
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
     *initializes an Order object
     *validates that all necessary field values are provided
     *@param $id integer the Order id; pass an id <0 to get an empty Order object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['orderId'])
                && isset($values['organizationId'])
                && isset($values['productId'])
                && isset($values['quantity'])
                && isset($values['status'])
                && isset($values['createdBy'])
                && isset($values['createdAt'])
            ) {
                $order = new Order($values);
                return $order;
            }//end if all required values are set
        }//end if $values is an array
        if (isset($id) && $id < 0)
            return new Order;//return an empty object
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select `order`.id, `order`.order_id, organization.name as organization_id,";
            $sql .= " product.name as product_id, `order`.quantity, `order`.quantity_shipped,";
            $sql .= " CASE WHEN `order`.status=0 THEN 'New' WHEN `order`.status=1 THEN 'Processing' WHEN `order`.status=2 THEN 'Shipped' WHEN `order`.status=3 THEN 'Done' WHEN `order`.status=4 THEN 'Cancelled' END AS status,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, `order`.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, `order`.modified_at from `order`";
            $sql .= " LEFT JOIN organization ON organization.id = `order`.organization_id";
            $sql .= " LEFT JOIN product ON product.id = `order`.product_id ";
            $sql .= " LEFT JOIN user c ON c.id = `order`.created_by ";
            $sql .= " LEFT JOIN user m ON m.id = `order`.modified_by ";
            $sql .= " WHERE `order`.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Order);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the order
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select `order`.id, `order`.order_id, organization.name as organization_id,";
            $sql .= " product.name as product_id, `order`.quantity, `order`.quantity_shipped,";
            $sql .= " CASE WHEN `order`.status=0 THEN 'New' WHEN `order`.status=1 THEN 'Processing' WHEN `order`.status=2 THEN 'Shipped' WHEN `order`.status=3 THEN 'Done' WHEN `order`.status=4 THEN 'Cancelled' END AS status,";
            $sql .= " CONCAT(c.first_name, ' ', c.last_name) as created_by, `order`.created_at,";
            $sql .= " CONCAT(m.first_name, ' ', m.last_name) as modified_by, `order`.modified_at from `order`";
            $sql .= " LEFT JOIN organization ON organization.id = `order`.organization_id";
            $sql .= " LEFT JOIN product ON product.id = `order`.product_id ";
            $sql .= " LEFT JOIN user c ON c.id = `order`.created_by ";
            $sql .= " LEFT JOIN user m ON m.id = `order`.modified_by ";
            $sql .= " ORDER BY `order`.id DESC";
        } else {
            $sql = "select * from `order` ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Order);
    }

    /**
     *updates/insert the order in the database with the member variable values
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

        if (!$this->quantityShipped)
            $this->quantityShipped = 0;

        if ($insert) {
            $sql = "insert into `order` (`order_id`, `organization_id`, `product_id`, `quantity`,";
            $sql .= " `quantity_shipped`, `status`, `created_by`, `created_at`)\n";
            $sql.= "values ('".$this->orderId."', ".$this->organizationId.", ".$this->productId.", ".$this->quantity.", ";
            $sql .= $this->quantityShipped.", '".$this->status."', ".$this->createdBy.", '".$this->createdAt."')\n";
        }
        else {
            if ($this->id && $this->id > 0) {
                $sql = "update `order` set ";
                $sql.= "`product_id`=".$this->productId.", `quantity`=".$this->quantity.", `quantity_shipped`=".$this->quantityShipped;
                $sql.= ", `status`='".$this->status."', `modified_by`=".$this->modifiedBy.", `modified_at`='".$this->modifiedAt."'\n";
                $sql.= "where `order`.id=".$this->id."\n";
            } else {
                return 'Failed to perform Order operation, please verify your input.';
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
