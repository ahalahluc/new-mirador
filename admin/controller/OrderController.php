<?php
require_once (DB_MODEL.'Order.php');
require_once (DB_MODEL.'Organization.php');
require_once (DB_MODEL.'Product.php');

class OrderController extends BaseController {

    public $searchFields = "`order`.`order_id`, `order`.`quantity`";

    public function getModel() {
        return "Order";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT `order`.id, `order`.order_id, organization.name AS organization_id,";
        $sql .= " product.name AS product_id, `order`.quantity, `order`.quantity_shipped,";
        $sql .= " CASE WHEN `order`.status=0 THEN 'New' WHEN `order`.status=1 THEN 'Processing' WHEN `order`.status=2 THEN 'Shipped' WHEN `order`.status=3 THEN 'Done' WHEN `order`.status=4 THEN 'Cancelled' END AS status,";
        $sql .= " CONCAT(c.first_name, ' ', c.last_name) AS created_by, `order`.created_at,";
        $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, `order`.modified_at FROM `order`";
        $sql .= " LEFT JOIN organization ON organization.id=`order`.organization_id";
        $sql .= " LEFT JOIN product ON product.id=`order`.product_id ";
        $sql .= " LEFT JOIN user c ON c.id=`order`.created_by ";
        $sql .= " LEFT JOIN user m ON m.id=`order`.modified_by ";
        $sql .= " WHERE order.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'orderId' => array('Label'=>'Order Id', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'order_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>false),
            'productId' => array('Label'=>'Product', 'Style'=>OPTIONS, 'sql'=>BaseController::$PRODUCTSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'product_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'quantity' => array('Label'=>'Quantity', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'quantity', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'quantityShipped' => array('Label'=>'Quantity Shipped', 'Style'=>TEXTFIELD, 'dbFieldName'=>'quantity_shipped', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>true),
            'status' => array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$ORDERSTATUS, 'Required'=>REQUIRED, 'dbFieldName'=>'status', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>true),
            'createdBy' => array('Label'=>'Created By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'created_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Date', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedBy' => array('Label'=>'Modified By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'modified_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Inventory Orders',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>5,
            'orderByColumn'=>'created_at',
            'order'=>'desc'
        );
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id')),
            'product_id'=>array('Label'=>'Product', 'Style'=>OPTIONS, 'sql'=>BaseController::$PRODUCTSQL),
            'status'=>array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$ORDERSTATUS),
            'created_at'=>array('Label'=>'Date Range', 'Style'=>DATEFILTER)
        );
    }

    public function saveEntity($id, $type, $params, $files) {
        try {
            $validation = new Validation();
            $tableName = $this->getTableName();
            $method = 'POST';
            $columns = $this->getColumnSpecs();
            $formValidation = $this->validateForm($params, $columns, $tableName);
            $response = new Response;
            if (!$formValidation['error']) {
                $className = $this->getModel();
                $object = new $className();
                $entity = $object->get($id);
                $oldValue = $entity->toJSON($entity);
                foreach ($params as $attribute=>$value) {
                    if ($attribute != SAVE && property_exists($entity, $attribute)) {
                        $entity->$attribute = $value;
                    }
                }
                if ($id < 1) {
                    $entity->orderId = $this->getOrderId();
                    $entity->status = 'New';
                    if (property_exists($entity, 'createdBy')) {
                        $entity->createdBy = $this->getUser()->id;
                    }
                    if (property_exists($entity, 'createdAt')) {
                        $entity->createdAt = gmdate('Y-m-d H:i:s');
                    }
                } else {
                    $method = 'PUT';
                    if (property_exists($entity, 'modifiedBy')) {
                        $entity->modifiedBy = $this->getUser()->id;
                    }
                    if (property_exists($entity, 'modifiedAt')) {
                        $entity->modifiedAt = gmdate('Y-m-d H:i:s');
                    }
                }
                $res = $entity->save();
                if ($res === true) {
                    $this->createAdminEntry($id, $method, $className, $oldValue, $entity);
                    $response->code = 0;
                    $response->message = "SUCCESS";
                } else {
                    $response->code = 1;
                    $response->message = $res;
                }
            } else {
                $response->code = 1;
                $response->message = $formValidation['message'];
            }
            echo json_encode($response);
        } catch (Exception $e) {
            $response = new Response;
            $response->code = 1;
            $response->message = "ERROR : ".$e->getMessage();
            echo json_encode($response);
        }
        //$this->showList($type, false);
    }

    public function getOrderId() {
        return date('ymd')."-".substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 5);
    }
}
?>
