<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'Dispenser.php');
require_once (DB_MODEL.'Tag.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'Organization.php');

class DispenserEventHistoryController extends ReportController {

    protected static $CHECKEDIN = array(0=>'CHECKED IN', 1=>'CHECKED OUT');
    public $searchFields = "`department`.`name`, `dispenser`.`name`";

    public function getModel() {
        return "DispenserTagActivity";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT organization.id AS org_id, organization.name AS organization_id, department.id AS department_id, department.name AS department_name,";
        $sql .= " dispenser.id AS disp_id, dispenser.name AS dispenser_id, dispenser_group.id AS disp_group_id, dispenser_group.name AS dispenser_group_id,";
        $sql .= " COUNT(dispenser_tag_activity.id) AS total_events,";
        $sql .= " SUM(CASE WHEN dispenser_tag_activity.tag_id IS NOT NULL AND dispenser_tag_activity.user_id IS NOT NULL AND tag.organization_id IN (".implode(",", $_SESSION['organizationIdList']).") THEN 1 ELSE 0 END) AS registered_user,";
        $sql .= " SUM(CASE WHEN (dispenser_tag_activity.tag_id IS NULL OR dispenser_tag_activity.user_id IS NULL OR (dispenser_tag_activity.tag_id IS NOT NULL AND tag.organization_id NOT IN (".implode(",", $_SESSION['organizationIdList'])."))) THEN 1 ELSE 0 END) AS unregistered_user,";
        $sql .= " CASE WHEN dispenser.last_api_call_received=0 OR dispenser.last_api_call_received IS NULL THEN NULL ELSE dispenser.last_api_call_received END AS last_event FROM `dispenser_tag_activity`";
        $sql .= " LEFT JOIN organization ON organization.id=dispenser_tag_activity.organization_id";
        $sql .= " LEFT JOIN dispenser ON dispenser.id=dispenser_tag_activity.dispenser_id";
        $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=dispenser_tag_activity.dispenser_group_id";
        $sql .= " LEFT JOIN department ON department.id=dispenser.department_id";
        $sql .= " LEFT JOIN tag ON tag.id=dispenser_tag_activity.tag_id";
        $sql .= " WHERE dispenser_tag_activity.sanitized_at IS NOT NULL AND dispenser_tag_activity.organization_id IN (".implode(",", $_SESSION['organizationIdList']).")";
        $sql .= " AND organization.is_active=1 AND organization.is_deleted=0 AND dispenser.status!='Inactive' AND dispenser.is_deleted=0";
        return $sql;
    }

    public function getGroupBySqlForTable() {
        $sql = " GROUP BY dispenser_tag_activity.dispenser_id, organization.name, department.name";
        return $sql;
    }

    public function getColumnSpecs() {
        $showInListView = false;
        if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) {
            $showInListView = true;
        }
        return array(
            'dispenserId' => array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Dispenser', 'field'=>'disp_id')),
            'dispenserGroupId' => array('Label'=>'Group', 'Style'=>OPTIONS, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_group_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'DispenserGroup', 'field'=>'disp_group_id')),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Organization', 'field'=>'org_id')),
            'departmentId' => array('Label'=>'Department', 'Style'=>OPTIONS, 'dbFieldName'=>'department_name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Department', 'field'=>'department_id')),
            'totalEvents' => array('Label'=>'Total Count', 'Style'=>OPTIONS, 'dbFieldName'=>'total_events', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>$showInListView, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'registeredUser' => array('Label'=>'Registered Events', 'Style'=>OPTIONS, 'dbFieldName'=>'registered_user', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>$showInListView, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'unregisteredUser' => array('Label'=>'Unregistered Events', 'Style'=>OPTIONS, 'dbFieldName'=>'unregistered_user', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'lastEvent' => array('Label'=>'Last Event', 'Style'=>DATE, 'dbFieldName'=>'last_event', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'dispenser_id',
            'order'=>'asc',
            'useSqlForCount'=>true
        );
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'onChange'=>'setDepartment(\'organization_id\', \'department_name\'); setDispenserGroup(\'organization_id\', \'dispenser_group_id\'); setDispenser(\'organization_id\', \'dispenser_id\');'),
            'department_name' => array('Label'=>'Department', 'Style'=>OPTIONS, 'dbFieldName'=>'department.id'),
            'dispenser_group_id' => array('Label'=>'Group', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id'), 'dbFieldName'=>'dispenser_group.id'),
            'dispenser_id' => array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id'), 'dbFieldName'=>'dispenser.id'),
            'created_at'=>array('Label'=>'Date Range', 'Style'=>DATEFILTER)
        );
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        if ($this->ajax) {
            $dbcolumns = $this->getDbFields();
            include VIEW.'jsonDataList.php';
        } else {
            include VIEW.'listViewDispenserEventHistory.php';
        }
    }

    public function renderReport($type, $ajax=false, $params=null) {
        $this->ajax = $ajax;
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        $searchEnable = false;
        include VIEW.'listViewInlineReport.php';
    }
}
?>
