<?php
include_once CONTROLLER.'BulkActionController.php';
require_once (DB_MODEL.'Tag.php');
require_once (DB_MODEL.'Organization.php');
require_once (DB_MODEL.'Department.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'DispenserTagActivity.php');

class TagController extends BulkActionController {

    protected static $TAGEMAILNOTIFICATION = array(0=>'Active', 1=>'30 days expiry mail sent', 2=>'Expired, mail sent');
    public $searchFields = "`tag`.`mac_address`, `tag`.`name`, `tag`.`description`, `tag`.`ble_badge`";
    private $hasEditPermission = true;

    public function getModel() {
        return "Tag";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT tag.id, tag.mac_address, tag.name, tag.description, o.id AS org_id, o.name AS organization_id,";
        $sql .= " tag.user_id, CONCAT(u.first_name, ' ', u.last_name) AS user_name, tag.ble_badge,";
        $sql .= " tag.major, tag.minor, tag.activation_date, tag.lifespan, tag.last_api_call_received,";
        $sql .= " CASE WHEN tag.is_active=0 THEN 'Inactive' WHEN tag.is_active=1 THEN 'Active' ELSE 'Expired' END AS is_active,";
        $sql .= " CASE WHEN tag.is_deleted=0 THEN 'NO' WHEN tag.is_deleted=1 THEN 'YES' END AS is_deleted,";
        $sql .= " CASE WHEN tag.email_notification=0 THEN 'Active' WHEN tag.email_notification=1 THEN '30 days expiry mail sent' WHEN tag.email_notification=2 THEN 'Expired, mail sent' END AS email_notification,";
        $sql .= " CONCAT(c.first_name, ' ', c.last_name) AS created_by, tag.created_at,";
        $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, tag.modified_at, da.check_in, da.check_out, da.dispenser_id, da.dispenser_name";
        $sql .= " FROM tag";
        $sql .= " LEFT JOIN organization o ON o.id=tag.organization_id";
        $sql .= " LEFT JOIN user u ON u.id=tag.user_id";
        $sql .= " LEFT JOIN user c ON c.id=tag.created_by";
        $sql .= " LEFT JOIN user m ON m.id=tag.modified_by";
        $sql .= " LEFT JOIN (SELECT dta.created_at AS check_in,";
        $sql .= " dta.modified_at AS check_out, dta.tag_id, d.id AS dispenser_id, d.name AS dispenser_name";
        $sql .= " FROM dispenser_tag_activity dta, dispenser d,";
        $sql .= " (SELECT max(id) AS max_id FROM dispenser_tag_activity GROUP BY tag_id) max_tag WHERE d.id=dta.dispenser_id AND";
        $sql .= " max_tag.max_id=dta.id) da ON da.tag_id=tag.id";
        $sql .= " WHERE tag.is_deleted=0 AND tag.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getAdditionalConditionForTable($filterSql="") {
        if (empty($filterSql) || (!empty($filterSql) && strpos($filterSql, 'is_active') === false)) {
            $sql = " tag.is_active!=0";
            return $sql;
        }
        return "";
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>$this->hasEditPermission, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'name' => array('Label'=>'Tag', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Tag', 'field'=>'id')),
            'macAddress' => array('Label'=>'Device ID', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'mac_address', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'maxlength'=>17),
            'description' => array('Label'=>'Notes', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'description', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Organization', 'field'=>'org_id')),
            'bleBadge' => array('Label'=>'Serial Number', 'Style'=>TEXTFIELD, 'dbFieldName'=>'ble_badge', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'userName' => array('Label'=>'Assigned User', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'user_name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'User', 'field'=>'user_id')),
            'checkIn' => array('Label'=>'Check In', 'Style'=>OPTIONS, 'dbFieldName'=>'check_in', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'checkOut' => array('Label'=>'Check Out', 'Style'=>OPTIONS, 'dbFieldName'=>'check_out', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'Dispenser' => array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'dbFieldName'=>'dispenser_name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'Dispenser', 'field'=>'dispenser_id')),
            'major' => array('Label'=>'Major', 'Style'=>NUMBER, 'dbFieldName'=>'major', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'minor' => array('Label'=>'Minor', 'Style'=>NUMBER, 'dbFieldName'=>'minor', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'activationDate' => array('Label'=>'Activation Date', 'Style'=>DATE, 'dbFieldName'=>'activation_date', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'lifespan' => array('Label'=>'Lifespan (weeks)', 'Style'=>OPTIONS, 'Range'=>array(0, 100), 'Required'=>REQUIRED, 'dbFieldName'=>'lifespan', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'lastApiCallReceived' => array('Label'=>'Last Api Call Received', 'Style'=>DATE, 'dbFieldName'=>'last_api_call_received', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'emailNotification' => array('Label'=>'Email Notification', 'Style'=>OPTIONS, 'data'=>TagController::$TAGEMAILNOTIFICATION, 'dbFieldName'=>'email_notification', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'isActive' => array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$TAGSTATUS, 'Required'=>REQUIRED, 'dbFieldName'=>'is_active', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'isDeleted' => array('Label'=>'Deleted', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'Required'=>REQUIRED, 'dbFieldName'=>'is_deleted', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdBy' => array('Label'=>'Created By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'created_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Created At', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedBy' => array('Label'=>'Modified By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'modified_by', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getAdditionalFilter() {
        return 'Include Inactive? ';
    }

    public function getTopOptions() {
        $orderByIndex = (($this->hasEditPermission)?1:0);
        return array(
            'name'=>'Tags',
            'showInNav'=>true,
            'bulkAction'=>true,
            'uploadOption'=>true,
            'showDeleted'=>false,
            'orderByIndex'=>$orderByIndex,
            'orderByColumn'=>'name',
            'order'=>'asc',
            'useSqlForCount'=>true
        );
    }

    public function getBulkActionOptions() {
        return array(
            'update_organization'=>array('Label'=>'Organization', 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'function'=>'getOrgOptionHtml', 'checkRole'=>false),
            'update_status'=>array('Label'=>'Update Status', 'data'=>BaseController::$TAGSTATUS, 'function'=>'getStatusOptionHtml', 'checkRole'=>false)
        );
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'onChange'=>'setUserDropdown(\'organization_id\', \'user_id\');'),
            'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'uod.organization_id')),
            'is_active'=>array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$TAGSTATUS, 'Multiple'=>true)
        );
    }

    public function saveEntity($id, $type, $params, $files) {
        if (!empty($params['updateAction'])) {
            $this->handleUpdateAction($params);
        } else if (!empty($params['bulkUpload'])) {
            $this->handleBulkUpload($params, $files);
        } else {
            if (isset($params['isActive']) && $params['isActive'] == 0) {
                $params['userId'] = null;
            }
            parent::saveEntity($id, $type, $params, $files);
        }
    }

    public function showEntity($id, $type, $editPermission=false, $deletePermission=false) {
        $this->hasEditPermission = $editPermission;
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        $topOptions = $this->getTopOptions();
        $getLastTaggedUserEvent = DispenserTagActivity::getLastTaggedUserEvent(null, $id);
        include VIEW.'listEntityTag.php';
    }

    public function editEntity($id, $type) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        if ($id<0) {
            $entity->lifespan = 52;
        }
        $topOptions = $this->getTopOptions();
        include VIEW.'editEntity.php';
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $this->hasEditPermission = $editPermission;
        if (isset($params['organizationId'])) {
            $tagOptions = array();
            $organizationIdList = "";
            if (!empty($params['organizationId'])) {
                $organizationIdList = $params['organizationId'];
            } else {
                $organizationIdList = implode(",", $_SESSION['organizationIdList']);
            }
            $tagOptions = Tag::getTagsByOrganization($organizationIdList, $params['userId']);
            $tagOptions = array_flip($tagOptions);
            $response = array('success'=>1, 'data'=>$tagOptions);
            echo json_encode($response);
        } else {
            $columns = $this->getColumnSpecs();
            $topFilters = $this->getTopFilters();
            $topOptions = $this->getTopOptions();
            $bulkActionOptions = $this->getBulkActionOptions();
            if (method_exists($this, 'getAdditionalFilter')) {
                $getAdditionalFilter = $this->getAdditionalFilter();
            }
            if ($this->ajax) {
                $dbcolumns = $this->getDbFields();
                include VIEW.'jsonDataList.php';
            } else {
                include VIEW.'listViewBulkAction.php';
            }
        }
    }

    protected function updateOrganizationDepartment($listValues, $conditionalField, $updateFields) {
        return Tag::updateByField($listValues, $conditionalField, $updateFields);
    }

    protected function updateStatus($listValues, $conditionalField, $updateFields) {
        return Tag::updateByField($listValues, $conditionalField, $updateFields);
    }

    private function handleBulkUpload($params, $files) {
        $organizationId = $params['uploadOrganizationId'];
        $errorMsg = "";
        if ($files['uploadFile']['error'] == 0) {
            $tmpName = $files['uploadFile']['tmp_name'];
            if (($handle = fopen($tmpName, 'r')) !== FALSE) {
                $inc = 0;
                while (($data = fgetcsv($handle)) !== FALSE) {
                    $lineNo = $inc+1;
                    $error = false;
                    $data = array_map('trim', $data);
                    if ($inc == 0) {
                        $header = $data;
                    } else {
                        if (!empty($data[6]) && !(strtotime($data[6]))) {
                            $error = true;
                            $errorMsg .= 'Invalid Activation Date ';
                        }
                        if (!$error) {
                            $oldEntity = null;
                            if (strlen($data[1]) > 17) {
                                $data[1] = substr($data[1], -17);
                            }
                            $entity = $this->getTagObject($data[1]);
                            if ($entity->id > 0) {
                                $oldEntity = unserialize(serialize($entity));
                                $oldEntity = $oldEntity->toJSON($oldEntity);
                            }
                            $entity->bleBadge = $data[2];
                            $entity->name = $data[0];
                            $entity->description = $data[3];
                            $entity->major = $data[4];
                            $entity->minor = $data[5];
                            if (!empty($data[6])) {
                                $entity->activationDate = date('Y-m-d', strtotime($data[6]));
                            }
                            $entity->isActive = (strtolower($data[7]) == 'active')?1:0;
                            $entity->lifespan = (!empty($data[8] && is_numeric($data[8]))?$data[8]:52);
                            $entity->organizationId = $organizationId;
                            $entity = $this->updateEntityDates($entity);
                            $res = $entity->save();
                            $this->createAdminEntry($entity->id, 'BULK_UPLOAD', $entity::class, $oldEntity, $entity);
                        } else {
                            $errorMsg .= '- line '.$lineNo.'<br>';
                        }
                    }
                    $inc++;
                }
            }
        }
        $response = new Response;
        if (!empty($errorMsg)) {
            $response->code = 1;
            $response->message = $errorMsg;
        } else {
            $response->code = 0;
            $response->message = "SUCCESS";
        }
        echo json_encode($response);
    }

    private function getTagObject($macAddress) {
        $object = new Tag();
        $entity = $object->getTagByMacAddress($macAddress);
        if (empty($entity)) {
            $entity = $object->get(-1);
            $entity->macAddress = $macAddress;
        }
        return $entity;
    }
}
?>
