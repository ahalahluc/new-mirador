<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'DispenserActivityHistory.php');
require_once (DB_MODEL.'Dispenser.php');
require_once (DB_MODEL.'Tag.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'Organization.php');

class DispenserActivityHistoryController extends ReportController {

    protected static $CHECKEDIN = array(0=>'CHECKED IN', 1=>'CHECKED OUT');

    public function getModel() {
        return "DispenserActivityHistory";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT dispenser_tag_activity.id, dispenser.id AS disp_id, dispenser_group.id AS dispenserGroup_id, organization.id AS org_id, department.id AS dept_id, ";
        $sql .= "user.id AS usr_id, dispenser.name AS dispenser_id, organization.name AS organization_id, user_type.name AS user_type_id, ";
        $sql .= "CASE WHEN dispenser_tag_activity.user_id IS NOT NULL THEN CASE WHEN uod.organization_id IN (".implode(",", $_SESSION['organizationIdList']).") THEN concat(user.first_name, ' ', user.last_name) ELSE '' END ";
        $sql .= "ELSE CASE WHEN dispenser_tag_activity.tag_id IS NOT NULL THEN CASE WHEN tag.organization_id IN (".implode(",", $_SESSION['organizationIdList']).") THEN tag.mac_address ELSE '' END ELSE '' END END AS user_id, ";
        $sql .= "dispenser_tag_activity.sanitized_at AS sanitized_at, department.name AS department_id, dispenser_group.name AS dispenser_group_id, ";
        $sql .= "CASE WHEN liquid_threshold.dispenser_type=0 THEN 'Sanitizer' WHEN liquid_threshold.dispenser_type=1 THEN 'Soap' END AS dispenser_type ";
        $sql .= "FROM `dispenser_tag_activity` ";
        $sql .= "LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
        $sql .= "LEFT JOIN organization on organization.id=dispenser_tag_activity.organization_id ";
        $sql .= "LEFT JOIN user on user.id=dispenser_tag_activity.user_id ";
        $sql .= "LEFT JOIN user_organization_department AS uod ON uod.user_id=dispenser_tag_activity.user_id ";
        $sql .= "LEFT JOIN user_type ON user_type.id=user.user_type_id ";
        $sql .= "LEFT JOIN tag ON tag.id=dispenser_tag_activity.tag_id ";
        $sql .= "LEFT JOIN department ON department.id=dispenser.department_id ";
        $sql .= "LEFT JOIN dispenser_group ON dispenser_group.id=dispenser_tag_activity.dispenser_group_id ";
        $sql .= "LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id ";
        $sql .= "WHERE dispenser_tag_activity.sanitized_at is not null AND organization.is_active=1 AND organization.is_deleted=0 ";
        $sql .= "AND dispenser_tag_activity.organization_id in (".implode(",", $_SESSION['organizationIdList']).") ";
        if ($this->getUserRole() == 6) {
            $sql .= "AND dispenser_tag_activity.user_id=".$_SESSION['user']->id;
        }
        return $sql;
    }

    public function getAdditionalConditionForTable($filterSql="") {
        if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess']) && (!empty($filterSql) && strpos($filterSql, 'user_id') === false)) {
            $sql = " dispenser_tag_activity.user_id is not null AND dispenser_tag_activity.user_id!=0";
            return $sql;
        }
        return "";
    }

    public function getColumnSpecs() {
        $showUserId = false;
        if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) {
            $showUserId = true;
        }
        return array(
            'id' => array('Label'=>'Event ID', 'Style'=>NONE, 'dbFieldName'=>'id', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'DispenserActivityHistory', 'field'=>'id')),
            'dispenserId' => array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'dbFieldName'=>'dispenser_id', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'Dispenser', 'field'=>'disp_id')),
            'dispenserType' => array('Label'=>'Type', 'Style'=>OPTIONS, 'dbFieldName'=>'dispenser_type', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'dispenserGroupId' => array('Label'=>'Group', 'Style'=>OPTIONS, 'dbFieldName'=>'dispenser_group_id', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'DispenserGroup', 'field'=>'dispenserGroup_id')),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'dbFieldName'=>'organization_id', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'Organization', 'field'=>'org_id')),
            'departmentId' => array('Label'=>'Department', 'Style'=>OPTIONS, 'dbFieldName'=>'department_id', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'Department', 'field'=>'dept_id')),
            'userId' => array('Label'=>'User', 'Style'=>OPTIONS, 'dbFieldName'=>'user_id', 'visibleInList'=>$showUserId, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'User', 'field'=>'usr_id')),
            'userTypeId' => array('Label'=>'User Type', 'Style'=>OPTIONS, 'dbFieldName'=>'user_type_id', 'visibleInList'=>$showUserId, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'sanitizedAt' => array('Label'=>'Date', 'Style'=>DATE, 'dbFieldName'=>'sanitized_at', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        $orderByIndex = 6;
        if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) {
            $orderByIndex = 8;
        }
        return array(
            'name'=>'Dispenser Activity History',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>$orderByIndex,
            'orderByColumn'=>'sanitized_at',
            'order'=>'desc'
        );
    }

    public function getAdditionalFilter() {
        if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) {
            return 'Include Unregistered Users? ';
        }
        return '';
    }

    public function getTopFilters() {
        $showUserFilter = true;
        if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) {
            $showUserFilter = false;
        }
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'onChange'=>'setDepartment(\'organization_id\', \'department_id\'); setDispenserGroup(\'organization_id\', \'dispenser_group_id\'); setDispenserAndUser(\'organization_id\', \'dispenser_id\', \'user_id\');'),
            'department_id'=>array('Label'=>'Department', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DEPARMENTSQL, 'organization_id'), 'Enabled'=>false, 'dbFieldName'=>'department.id'),
            'dispenser_type'=>array('Label'=>'Type', 'Style'=>OPTIONS, 'data'=>BaseController::$TYPEARRAY, 'dbFieldName'=>'liquid_threshold.dispenser_type'),
            'dispenser_group_id'=>array('Label'=>'Group', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id')),
            'dispenser_id'=>array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id')),
            'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'Hidden'=>$showUserFilter, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'uod.organization_id'), 'onChange'=>'setDispenserActivityUser()', 'pageTitle'=>'DispenserActivityHistory'),
            'user_type_id'=>array('Label'=>'User Type', 'Style'=>OPTIONS, 'Hidden'=>$showUserFilter, 'sql'=>BaseController::$USERTYPESQL, 'dbFieldName'=>'user_type.id'),
            'sanitized_at'=>array('Label'=>'Date Range', 'Style'=>DATEFILTER)
        );
    }

    public function getDashboardFilterField($params) {
        if (!empty($params['ref']) && ($params['ref']=='dashboard' || $params['ref']=='userSnapshot' || $params['ref']=='staff')) {
            return 'sanitized_at';
        } else if (!empty($params['ref']) && $params['ref']=='relatedReport' && !empty($params['userId'])) {
            return 'user_id';
        } else if (!empty($params['ref']) && $params['ref']=='relatedReport' && !empty($params['dateRange'])) {
            return 'sanitized_at';
        } else {
            return null;
        }
    }

    public function showEntity($id, $type, $editPermission=false, $deletePermission=false) {
        $columns = $this->getColumnSpecs();
        $className = $this->getModel();
        $object = new $className();
        $entity = $object->getForList($id, null, true, $_SESSION['organizationIdList']);
        $topOptions = $this->getTopOptions();
        include VIEW.'listEntity.php';
    }

    public function renderReport($type, $ajax=false, $params=null) {
        $this->ajax = $ajax;
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $dashboardFilterField = $this->getDashboardFilterField($params);
        unset($topFilters['organization_id'], $topFilters['dispenser_id'], $topFilters['user_id']);
        $topOptions = $this->getTopOptions();
        include VIEW.'listViewInlineReport.php';
    }
}
?>
