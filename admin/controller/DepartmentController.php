<?php
require_once (DB_MODEL.'Department.php');
require_once (DB_MODEL.'Organization.php');

class DepartmentController extends BaseController {

    public $searchFields = "`department`.`name`, `department`.`description`";

    public function getModel() {
        return "Department";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT department.id, department.name, organization.name AS organization_id, department.description,";
        $sql .= " CASE WHEN department.is_deleted=0 THEN 'NO' WHEN department.is_deleted=1 THEN 'YES' END AS is_deleted,";
        $sql .= " CONCAT(c.first_name, ' ', c.last_name) AS created_by, `department`.created_at,";
        $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, `department`.modified_at";
        $sql .= " FROM department";
        $sql .= " LEFT JOIN organization ON organization.id=department.organization_id";
        $sql .= " LEFT JOIN user c ON c.id=`department`.created_by ";
        $sql .= " LEFT JOIN user m ON m.id=`department`.modified_by ";
        $sql .= " WHERE department.is_deleted=0 AND department.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'name' => array('Label'=>'Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Department', 'field'=>'id')),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'description' => array('Label'=>'Description', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'description', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'isDeleted' => array('Label'=>'Deleted', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'Required'=>REQUIRED, 'dbFieldName'=>'is_deleted', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdBy' => array('Label'=>'Created By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'created_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Created At', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedBy' => array('Label'=>'Modified By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'modified_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Departments',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>true,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'name',
            'order'=>'asc'
        );
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'))
        );
    }

    public function saveEntity($id, $type, $params, $files) {
        if (!empty($params['bulkUpload'])) {
            $this->handleBulkUpload($params, $files);
        } else {
            parent::saveEntity($id, $type, $params, $files);
        }
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        if (isset($params['organizationId'])) {
            $departmentOptions = array();
            if (!empty($params['organizationId'])) {
                $departmentList = Department::getDepartmentsByOrganization($params['organizationId']);
                foreach ($departmentList as $departments) {
                    foreach ($departments as $department) {
                        $departmentOptions[$department['name']] = $department['id'];
                    }
                }
            }
            $response = array('success'=>1, 'data'=>$departmentOptions);
            echo json_encode($response);
        } else {
            $columns = $this->getColumnSpecs();
            $topFilters = $this->getTopFilters();
            $topOptions = $this->getTopOptions();
            if ($this->ajax) {
                $dbcolumns = $this->getDbFields();
                include VIEW.'jsonDataList.php';
            } else {
                include VIEW.'listViewBulkUpload.php';
            }
        }
    }

    public function showEntity($id, $type, $editPermission=false, $deletePermission=false, $ajax=false) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        $topOptions = $this->getTopOptions();
        if ($ajax) {
            include VIEW.'listEntityDetail.php';
        } else {
            include VIEW.'listEntity.php';
        }
    }

    public function editEntity($id, $type) {
        $departmentListIds = Department::getDepartmentsIdsByOrganizationIds($_SESSION['organizationIdList']);
        if (in_array($id, $departmentListIds) or $id<0) {
            parent::editEntity($id, $type);
        } else {
            $errorMessage = "You do not have permission to perform the task!!";
            $_SESSION['displaySidebarMenu'] = false;
            include VIEW.'dashboardView.php';
        }
    }

    private function handleBulkUpload($params, $files) {
        $errorMsg = "";
        $organizationId = "";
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
                        $organization = Organization::find(array('name'=>$data[1]), Organization::$tableName, Organization::$fieldMap);
                        if (empty($data[1]) || (!empty($data[1]) && !$organization)) {
                            $error = true;
                            $errorMsg .= 'Organization ';
                        } else if ($organization) {
                            $organizationId = $organization[0]->id;
                        }
                        if (!$error) {
                            $oldEntity = null;
                            $entity = $this->getDepartmentObject($data[0]);
                            if ($entity->id > 0) {
                                $oldEntity = unserialize(serialize($entity));
                                $oldEntity = $oldEntity->toJSON($oldEntity);
                            }
                            $entity->name = $data[0];
                            $entity->organizationId = $organizationId;
                            $entity->description = $data[2];
                            $entity = $this->updateEntityDates($entity);
                            $res = $entity->save();
                            $this->createAdminEntry($entity->id, 'BULK_UPLOAD', $entity::class, $oldEntity, $entity);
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

    private function getDepartmentObject($name) {
        $object = new Department();
        $entity = $object->find(array('name'=>$name), Department::$tableName, Department::$fieldMap);
        if (!$entity) {
            $entity = $object->get(-1);
            $entity->name = $name;
        } else {
            $entity = $entity[0];
        }
        return $entity;
    }
}
?>
