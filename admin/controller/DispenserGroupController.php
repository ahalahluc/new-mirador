<?php
require_once (CONTROLLER.'BulkActionController.php');
require_once (DB_MODEL.'DispenserGroup.php');
require_once (DB_MODEL.'Dispenser.php');
require_once (DB_MODEL.'User.php');

class DispenserGroupController extends BulkActionController {

    public $searchFields = "`dispenser_group`.`name`, `dispenser_group`.`description`";

    public function getModel() {
        return "DispenserGroup";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT dispenser_group.id, dispenser_group.name, dispenser_group.description, organization.id AS org_id, organization.name as organization_id,";
        $sql .= " CASE WHEN dispenser_group.compliant_events=0 THEN 'None' WHEN dispenser_group.compliant_events=1 THEN 'Entry Compliant'";
        $sql .= " WHEN dispenser_group.compliant_events=2 THEN 'Exit Compliant' WHEN dispenser_group.compliant_events=3 THEN 'Both' END AS compliant_events,";
        $sql .= " CASE WHEN dispenser_group.is_deleted=0 THEN 'NO' WHEN dispenser_group.is_deleted=1 THEN 'YES' END AS is_deleted,";
        $sql .= " CONCAT(c.first_name, ' ', c.last_name) AS created_by, dispenser_group.created_at,";
        $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, dispenser_group.modified_at";
        $sql .= " FROM dispenser_group";
        $sql .= " LEFT JOIN user c ON c.id=dispenser_group.created_by";
        $sql .= " LEFT JOIN user m ON m.id=dispenser_group.modified_by";
        $sql .= " LEFT JOIN organization ON organization.id=`dispenser_group`.organization_id ";
        $sql .= " WHERE dispenser_group.is_deleted=0 AND dispenser_group.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getColumnSpecs() {
        $showCompliantEvents = false;
        $enableCompliantEvents = false;
        $requiredCompliantEvents = 'NO';
        $compliantEventsData = array(0=>'None');
        if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) {
            $showCompliantEvents = true;
            $enableCompliantEvents = true;
            $requiredCompliantEvents = REQUIRED;
            $compliantEventsData = BaseController::$COMPLIANTEVENTS;
        }
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'name' => array('Label'=>'Group', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'DispenserGroup', 'field'=>'id')),
            'description' => array('Label'=>'Notes', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'Required'=>REQUIRED, 'dbFieldName'=>'description', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Organization', 'field'=>'org_id')),
            'compliantEvents' => array('Label'=>'Compliant Events', 'Style'=>OPTIONS, 'data'=>$compliantEventsData, 'Required'=>$requiredCompliantEvents, 'dbFieldName'=>'compliant_events', 'onChange'=>'', 'Hidden'=>false, 'Enabled'=>$enableCompliantEvents, 'visibleInList'=>$showCompliantEvents, 'visibleInDetail'=>$showCompliantEvents, 'visibleInCreate'=>$showCompliantEvents, 'visibleInEdit'=>$showCompliantEvents),
            'isDeleted' => array('Label'=>'Deleted', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'dbFieldName'=>'is_deleted', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdBy' => array('Label'=>'Created By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'created_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Created At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedBy' => array('Label'=>'Modified By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'modified_by', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Dispenser Groups',
            'showInNav'=>true,
            'bulkAction'=>true,
            'uploadOption'=>true,
            'showDeleted'=>false,
            'orderByIndex'=>1,
            'orderByColumn'=>'name',
            'order'=>'asc'
        );
    }

    public function getTopFilters() {
        $compliantEventsData = array(0=>'None');
        if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) {
            $compliantEventsData = BaseController::$COMPLIANTEVENTS;
        }
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id')),
            'compliant_events' => array('Label'=>'Compliant Events', 'Style'=>OPTIONS, 'data'=>$compliantEventsData)
        );
    }

    public function getBulkActionOptions() {
        $compliantEventsData = array(0=>'None');
        if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) {
            $compliantEventsData = BaseController::$COMPLIANTEVENTS;
        }
        return array(
            'update_compliant_events'=>array('Label'=>'Update Compliant Events', 'data'=>$compliantEventsData, 'function'=>'getCompliantEventsOptionHtml', 'checkRole'=>false),
        );
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        if (isset($params['organizationId'])) {
            $dispenserGroupOptions = array();
            $organizationIdList = "";
            if (!empty($params['organizationId'])) {
                $organizationIdList = $params['organizationId'];
            } else {
                $organizationIdList = implode(",", $_SESSION['organizationIdList']);
            }
            $dispenserGroupList = DispenserGroup::getDispenserGroupsByOrganization($organizationIdList);
            foreach ($dispenserGroupList as $dispenserGroups) {
                foreach ($dispenserGroups as $dispenserGroup) {
                    $dispenserGroupOptions[$dispenserGroup['name']] = $dispenserGroup['id'];
                }
            }
            $response = array('success'=>1, 'data'=>$dispenserGroupOptions);
            echo json_encode($response);
        } else {
            $columns = $this->getColumnSpecs();
            $topFilters = $this->getTopFilters();
            $topOptions = $this->getTopOptions();
            $bulkActionOptions = $this->getBulkActionOptions();
            if ($this->ajax) {
                $dbcolumns = $this->getDbFields();
                include VIEW.'jsonDataList.php';
            } else {
                include VIEW.'listViewBulkAction.php';
            }
        }
    }

    public function showEntity($id, $type, $editPermission=false, $deletePermission=false) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        $topOptions = $this->getTopOptions();
        include VIEW.'listEntityDispenserGroup.php';
    }

    public function saveEntity($id, $type, $params, $files) {
        if (!empty($params['updateAction'])) {
            $this->handleUpdateAction($params);
        } else if (!empty($params['bulkUpload'])) {
            $this->handleBulkUpload($params, $files);
        } else {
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
                    $oldEntityCompliantEventValue = $entity->compliantEvents;
                    $oldValue = $entity->toJSON($entity);
                    foreach ($params as $attribute=>$value) {
                        if ($attribute != SAVE && property_exists($entity, $attribute)) {
                            $entity->$attribute = $value;
                        }
                    }
                    $entity = $this->updateEntityDates($entity);
                    if ($id >= 1) {
                        $method = 'PUT';
                    }
                    $res = $entity->save();
                    if ($res === true) {
                        if ($id >= 1 && $oldEntityCompliantEventValue != $entity->compliantEvents) {
                            Dispenser::updateCompliantEvent($id, null, $entity->compliantEvents);
                        }
                        $this->createAdminEntry($entity->id, $method, $className, $oldValue, $entity);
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
    }

    private function handleBulkUpload($params, $files) {
        $errorMsg = "";
        $organizationId = $params['uploadOrganizationId'];
        if ($files['uploadFile']['error'] == 0) {
            $tmpName = $files['uploadFile']['tmp_name'];
            if (($handle = fopen($tmpName, 'r')) !== FALSE) {
                $inc = 0;
                while (($data = fgetcsv($handle)) !== FALSE) {
                    $lineNo = $inc+1;
                    $error = false;
                    $updateCompliantEvent = false;
                    $compliantEvent = 3;
                    $data = array_map('trim', $data);
                    if ($inc == 0) {
                        $header = $data;
                    } else {
                        if (!empty($data[2])) {
                            if (!in_array($data[2], BaseController::$COMPLIANTEVENTS)) {
                                if ($error) {
                                    $errorMsg .= '& ';
                                }
                                $error = true;
                                $errorMsg .= 'Compliant Event ';
                            } else {
                                $compliantEvent = array_search($data[2], BaseController::$COMPLIANTEVENTS);
                            }
                        }
                        if (!$error) {
                            $oldEntity = null;
                            $entity = $this->getDispenserGroupObject($data[0], $organizationId);
                            if ($entity->id > 0) {
                                $oldEntity = unserialize(serialize($entity));
                                if ($oldEntity->compliantEvents != $compliantEvent) {
                                    $updateCompliantEvent = true;
                                }
                                $oldEntity = $oldEntity->toJSON($oldEntity);
                            }
                            $entity->name = $data[0];
                            $entity->organizationId = $organizationId;
                            $entity->description = $data[1];
                            $entity->compliantEvents = $compliantEvent;
                            $entity = $this->updateEntityDates($entity);
                            $res = $entity->save();
                            $this->createAdminEntry($entity->id, 'BULK_UPLOAD', $entity::class, $oldEntity, $entity);
                            if ($updateCompliantEvent) {
                                Dispenser::updateCompliantEvent($entity->id, null, $entity->compliantEvents);
                            }
                        } else {
                            $errorMsg .= 'not found - line '.$lineNo.'<br>';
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

    private function getDispenserGroupObject($name, $organizationId) {
        $object = new DispenserGroup();
        $entity = $object->find(array('name'=>$name, 'organization_id'=>$organizationId), DispenserGroup::$tableName, DispenserGroup::$fieldMap);
        if (!$entity) {
            $entity = $object->get(-1);
            $entity->name = $name;
        } else {
            $entity = $entity[0];
        }
        return $entity;
    }

    protected function updateCompliantEvents($listValues, $conditionalField, $updateFields) {
        $response = DispenserGroup::updateByField($listValues, $conditionalField, $updateFields);
        Dispenser::updateCompliantEvent($listValues, null, $updateFields['update_compliant_events']);
        return $response;
    }
}
?>
