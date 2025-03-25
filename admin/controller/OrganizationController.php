<?php
require_once (DB_MODEL.'Organization.php');
require_once (DB_MODEL.'OrganizationType.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'ModuleAccess.php');
require_once (DB_MODEL.'DispenserGroup.php');
require_once (DB_MODEL.'DispenserDetail.php');
require_once (DB_MODEL.'HardwareConfiguration.php');

class OrganizationController extends BaseController {

    public $searchFields = "`organization`.`name`, `organization`.`city`, `organization`.`state`, `organization`.`country`";
    protected static $USERSQL = 'SELECT u.`id` AS value, CONCAT(u.`first_name`, " ", u.`last_name`, " (", u.email, ")") AS name FROM user u LEFT JOIN user_organization_department uod ON u.id=uod.user_id LEFT JOIN user_role ur ON ur.user_organization_department_id=uod.id WHERE u.is_active=1 AND u.is_deleted=0 AND u.email IS NOT NULL AND ur.role_id=4 AND uod.organization_id=##VALUES##';

    public function getModel() {
        return "Organization";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT organization.id, organization.name, organization.description, organization.url,";
        $sql .= " CONCAT(u.first_name, ' ', u.last_name, ' (', u.email, ')') AS organization_administrator_id,";
        $sql .= " organization.phone, organization.address, organization.city, organization.state, organization.zipcode, organization.country, organization.logo_image,";
        $sql .= " po.name AS parent_id, organization.entry_compliant_duration, organization.exit_compliant_duration,";
        $sql .= " (CASE WHEN (organization.parent_id IS NOT NULL) THEN (SELECT o3.name FROM organization o2 JOIN organization o3 ON o3.id=o2.parent_id WHERE o2.id=organization.parent_id) ELSE NULL END) AS grand_parent_id,";
        $sql .= " ot.name AS organization_type_id, CASE WHEN organization.is_deleted=0 THEN 'NO' WHEN organization.is_deleted=1 THEN 'YES' END AS is_deleted,";
        $sql .= " CASE WHEN organization.is_partner=0 THEN 'NO' WHEN organization.is_partner=1 THEN 'YES' END AS is_partner,";
        $sql .= " CASE WHEN organization.is_active=0 THEN 'Inactive' WHEN organization.is_active=1 THEN 'Active' END AS is_active,";
        $sql .= " organization.configuration, organization.timezone, CONCAT(c.first_name, ' ', c.last_name) AS created_by,  organization.created_at,";
        $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by,  organization.modified_at, module_access.name AS module_access_id";
        $sql .= " FROM organization";
        $sql .= " LEFT JOIN user u ON u.id=organization.organization_administrator_id";
        $sql .= " LEFT JOIN user c ON c.id=organization.created_by";
        $sql .= " LEFT JOIN user m ON m.id=organization.modified_by";
        $sql .= " LEFT JOIN organization po ON po.id = organization.parent_id";
        $sql .= " LEFT JOIN organization_type ot ON ot.id = organization.organization_type_id";
        $sql .= " LEFT JOIN module_access ON module_access.id=organization.module_access_id";
        $sql .= " WHERE organization.is_active=1 AND organization.is_deleted=0 AND organization.id in (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'name' => array('Label'=>'Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Organization', 'field'=>'id')),
            'description' => array('Label'=>'Notes', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'description', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'url' => array('Label'=>'Url', 'Style'=>TEXTFIELD, 'dbFieldName'=>'url', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationAdministratorId' => array('Label'=>'Primary Organization Administrator', 'sql'=>OrganizationController::$USERSQL, 'Style'=>OPTIONS, 'dbFieldName'=>'organization_administrator_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'phone' => array('Label'=>'Phone', 'Style'=>TEXTFIELD, 'dbFieldName'=>'phone', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'maxlength'=>10),
            'organizationTypeId' => array('Label'=>'Organization Type', 'Style'=>OPTIONS, 'sql'=>BaseController::$ORGANIZATIONTYPESQL, 'Required'=>REQUIRED, 'dbFieldName'=>'organization_type_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'parentId' => array('Label'=>'Parent Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'parent_id', 'onChange'=>'setModuleAccess(\'parentId\', \'moduleAccessId\');', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'grandParentId' => array('Label'=>'Grandparent Organization', 'Style'=>OPTIONS, 'dbFieldName'=>'grand_parent_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'address' => array('Label'=>'Address', 'Style'=>TEXTFIELD, 'dbFieldName'=>'address', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'city' => array('Label'=>'City', 'Style'=>TEXTFIELD, 'dbFieldName'=>'city', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'state' => array('Label'=>'State/Province/Region', 'Style'=>TEXTFIELD, 'dbFieldName'=>'state', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'zipcode' => array('Label'=>'Zip/Postal Code', 'Style'=>TEXTFIELD, 'dbFieldName'=>'zipcode', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'maxlength'=>16),
            'country' => array('Label'=>'Country', 'Style'=>TEXTFIELD, 'dbFieldName'=>'country', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'logoImage' => array('Label'=>'Logo Image', 'Style'=>IMAGE, 'dbFieldName'=>'logo_image', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'entryCompliantDuration' => array('Label'=>'Entry Compliant Duration (sec)', 'Style'=>NUMBER, 'Required'=>REQUIRED, 'dbFieldName'=>'entry_compliant_duration', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'exitCompliantDuration' => array('Label'=>'Exit Compliant Duration (sec)', 'Style'=>NUMBER, 'Required'=>REQUIRED, 'dbFieldName'=>'exit_compliant_duration', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'isPartner' => array('Label'=>'Partner', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'Required'=>REQUIRED, 'dbFieldName'=>'is_partner', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'moduleAccessId' => array('Label'=>'Access Level', 'Style'=>OPTIONS, 'sql'=>BaseController::$MODULEACCESSSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'module_access_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'isActive' => array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$ACTIVESTATUS, 'Required'=>REQUIRED, 'dbFieldName'=>'is_active', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'isDeleted' => array('Label'=>'Deleted', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY, 'dbFieldName'=>'is_deleted', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'configuration' => array('Label'=>'Configuration', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'configuration', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdBy' => array('Label'=>'Created By', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'created_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Created At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedBy' => array('Label'=>'Modified By', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'modified_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Organizations',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'name',
            'order'=>'asc'
        );
    }

    public function getTopFilters() {
        return array(
            'organization_type_id'=>array('Label'=>'Organization Type', 'Style'=>OPTIONS, 'sql'=>BaseController::$ORGANIZATIONTYPESQL),
            'status'=>array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$ACTIVESTATUS)
        );
    }

    public function updateColumns($columns) {
        if (!in_array($_SESSION['role'], BaseController::$ADMIN_ROLES)) {
            $columns['parentId']['visibleInList'] = false;
            $columns['parentId']['visibleInDetail'] = false;
            $columns['parentId']['visibleInCreate'] = false;
            $columns['parentId']['visibleInEdit'] = false;
            $columns['entryCompliantDuration']['visibleInList'] = false;
            $columns['entryCompliantDuration']['visibleInDetail'] = false;
            $columns['entryCompliantDuration']['visibleInCreate'] = false;
            $columns['entryCompliantDuration']['visibleInEdit'] = false;
            $columns['exitCompliantDuration']['visibleInList'] = false;
            $columns['exitCompliantDuration']['visibleInDetail'] = false;
            $columns['exitCompliantDuration']['visibleInCreate'] = false;
            $columns['exitCompliantDuration']['visibleInEdit'] = false;
            $columns['isActive']['visibleInList'] = false;
            $columns['isActive']['visibleInDetail'] = false;
            $columns['isActive']['visibleInCreate'] = false;
            $columns['isActive']['visibleInEdit'] = false;
            $columns['moduleAccessId']['visibleInList'] = false;
            $columns['moduleAccessId']['visibleInDetail'] = false;
            $columns['moduleAccessId']['visibleInCreate'] = false;
            $columns['moduleAccessId']['visibleInEdit'] = false;
        }
        return $columns;
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        if (isset($params['organizationId'])) {
            $moduleAccessList = array();
            $organizations = Organization::find(array('id'=>$params['organizationId']), Organization::$tableName, Organization::$fieldMap);
            if ($organizations) {
                $moduleAccessId = $organizations[0]->moduleAccessId;
                $moduleAccessList = ModuleAccess::getLowLevelModuleAccess($moduleAccessId);
            }
            $response = array('success'=>1, 'data'=>$moduleAccessList);
            echo json_encode($response);
        } else {
            $columns = $this->getColumnSpecs();
            $columns = $this->updateColumns($columns);
            $topFilters = $this->getTopFilters();
            $topOptions = $this->getTopOptions();
            if (method_exists($this, 'getDashboardFilterField')) {
                $dashboardFilterField = $this->getDashboardFilterField($params);
            }
            if (method_exists($this, 'getAdditionalFilter')) {
                $getAdditionalFilter = $this->getAdditionalFilter();
            }
            if ($this->ajax) {
                $dbcolumns = $this->getDbFields();
                include VIEW.'jsonDataList.php';
            } else {
                include VIEW.'listView.php';
            }
        }
    }

    public function showEntity($id, $type, $editPermission=false, $deletePermission=false, $ajax=false) {
        $columns = $this->getColumnSpecs();
        $columns['organizationAdministratorId']['sql'] = BaseController::getSqlWithSuffix($columns['organizationAdministratorId']['sql'], $id);
        $columns = $this->updateColumns($columns);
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
        $columns = $this->getColumnSpecs();
        $columns['organizationAdministratorId']['sql'] = BaseController::getSqlWithSuffix($columns['organizationAdministratorId']['sql'], $id);
        $columns = $this->updateColumns($columns);
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->get($id, null, true);
        if ($id < 0) {
            $entity->entryCompliantDuration = 60;
            $entity->exitCompliantDuration = 60;
        }
        $topOptions = $this->getTopOptions();
        include VIEW.'editEntityFileUpload.php';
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
                $oldModuleAccessId = $entity->moduleAccessId;
                $oldValue = $entity->toJSON($entity);
                foreach ($params as $attribute=>$value) {
                    if ($attribute != SAVE && property_exists($entity, $attribute)) {
                        $entity->$attribute = $value;
                    }
                }
                if ($id < 1) {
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
                    if (!empty($files)) {
                        foreach ($files as $param=>$value) {
                            if ($value['size'] > 0) {
                                $tmpFile = $value['tmp_name'];
                                $imgInfo = pathinfo($value['name']);
                                $fileName = $entity->id.'.'.$imgInfo['extension'];
                                $target = ORGANIZATION_IMAGES.$fileName;
                                move_uploaded_file($tmpFile, $target);
                                $entity->logoImage = $fileName;
                                $entity->save();
                            }
                        }
                    }
                    $_SESSION['organizationIdList'] = Organization::getOrganizationIdLists($_SESSION['organizationId'], array($_SESSION['organizationId']));
                    $_SESSION['loginUserOrganizationIdList'] = Organization::getOrganizationIdLists($_SESSION['loginUserOrganizationId'], array($_SESSION['loginUserOrganizationId']));
                    $this->createAdminEntry($id, $method, $className, $oldValue, $entity);

                    if (!empty($oldModuleAccessId) && $oldModuleAccessId != $params['moduleAccessId']) {
                        $oldModuleAccess = ModuleAccess::get($oldModuleAccessId);
                        $moduleAccess = ModuleAccess::get($params['moduleAccessId']);
                        $moduleAccessPackages = explode(",", $moduleAccess->packages);
                        $hardwareConfigurationList = BaseController::$moduleAccessHardwareConfigurationMapping[$moduleAccess->packages];
                        $hardwareConfigurationId = HardwareConfiguration::getByCombinationOfValues($hardwareConfigurationList);
                        if ($oldModuleAccess->accessLevel != $moduleAccess->accessLevel && $oldModuleAccess->accessLevel > $moduleAccess->accessLevel) {
                            $organizationList = Organization::getOrganizationIdLists($entity->id, array($entity->id));
                            foreach ($organizationList as $key=>$id) {
                                $organization = Organization::get($id);
                                $orgModuleAccess = ModuleAccess::get($organization->moduleAccessId);
                                if ($orgModuleAccess->accessLevel != $moduleAccess->accessLevel && $orgModuleAccess->accessLevel > $moduleAccess->accessLevel) {
                                    $organization->moduleAccessId = $params['moduleAccessId'];
                                    $organization->save();
                                }
                                if (!in_array('Entry & Exit Compliance', $moduleAccessPackages)) {
                                    $updateDispenserGroup = DispenserGroup::updateDispenserGroupToNone($id);
                                }
                                if (!empty($hardwareConfigurationId)) {
                                    $cntHardwareConfigurationId = count($hardwareConfigurationId);
                                    if ($cntHardwareConfigurationId == 1) {
                                        $dispenserIds = Dispenser::getDispensersIdsByOrganization($id, -1);
                                        if (!empty($dispenserIds)) {
                                            DispenserDetail::updateByField($dispenserIds, 'dispenser_id', array("update_hardware_configuration"=>key($hardwareConfigurationId)));
                                        }
                                    }
                                    if ($cntHardwareConfigurationId > 1) {
                                        $ledDisabledDispenserIds = Dispenser::getDispensersIdsByOrganization($id, 0);
                                        $ledEnabledDispenserIds = Dispenser::getDispensersIdsByOrganization($id, 1);
                                        if (!empty($ledDisabledDispenserIds)) {
                                            DispenserDetail::updateByField($ledDisabledDispenserIds, 'dispenser_id', array("update_hardware_configuration"=>array_search(0, $hardwareConfigurationId)));
                                        }
                                        if (!empty($ledEnabledDispenserIds)) {
                                            DispenserDetail::updateByField($ledEnabledDispenserIds, 'dispenser_id', array("update_hardware_configuration"=>array_search(1, $hardwareConfigurationId)));
                                        }
                                    }
                                }
                            }
                        }
                    }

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
?>
