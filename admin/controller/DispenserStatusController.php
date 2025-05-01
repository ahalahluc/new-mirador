<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'Dispenser.php');
require_once (DB_MODEL.'Organization.php');

class DispenserStatusController extends ReportController {

    public $searchFields = "`dispenser`.`name`";

    public function getModel() {
        return "Dispenser";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT dispenser.id AS dispenser_id, organization.id AS org_id, department.id AS dept_id, dispenser_group.id AS dispenserGroup_id,";
        $sql .= " dispenser.name, organization.name AS organization_id, department.name AS department_id, dispenser_group.name AS dispenser_group_id,";
        $sql .= " dispenser.battery_voltage, dispenser.battery_status, CASE WHEN dispenser.sanitization_counter<0 THEN 0 ELSE dispenser.sanitization_counter END AS sanitization_counter,";
        $sql .= " CASE WHEN dispenser.sanitization_counter>liquid_threshold.low_liquid_threshold THEN '2' WHEN dispenser.sanitization_counter>liquid_threshold.critical_liquid_threshold THEN '1' ELSE '0' END AS liquid_status,";
        $sql .= " CASE WHEN dispenser.last_api_call_received=0 THEN NULL ELSE dispenser.last_api_call_received END as last_api_call_received,";
        $sql .= " CASE WHEN dispenser.last_api_call_received IS NULL THEN 0 WHEN TIMESTAMPDIFF(MINUTE, dispenser.last_api_call_received, NOW()) > 120 THEN 0 ELSE 2 END AS last_api_call_status";
        $sql .= " FROM dispenser";
        $sql .= " LEFT JOIN organization ON organization.id=dispenser.organization_id";
        $sql .= " LEFT JOIN department ON department.id=dispenser.department_id";
        $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=dispenser.dispenser_group_id";
        $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id";
        $sql .= " WHERE dispenser.is_deleted=0";
        $sql .= " AND dispenser.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getAdditionalConditionForTable($filterSql="") {
        if (empty($filterSql) || (!empty($filterSql) && substr_count($filterSql, 'status') == 0) || (!empty($filterSql) && substr_count($filterSql, 'battery_status') == 1 && substr_count($filterSql, 'status') == 1)) {
            $sql = " dispenser.status!='Inactive'";
            return $sql;
        }
        return "";
    }

    public function getColumnSpecs() {
        return array(
            'name' => array('Label'=>'Dispenser', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Dispenser', 'field'=>'dispenser_id')),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Organization', 'field'=>'org_id')),
            'departmentId' => array('Label'=>'Department', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DEPARMENTSQL, 'organization_id'), 'Required'=>REQUIRED, 'dbFieldName'=>'department_id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Department', 'field'=>'dept_id')),
            'dispenserGroupId' => array('Label'=>'Group', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id'), 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_group_id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'DispenserGroup', 'field'=>'dispenserGroup_id')),
            'batteryStatus' => array('Label'=>'Battery Status', 'Style'=>TEXTFIELD, 'dbFieldName'=>'battery_status', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'colorClass'=>BaseController::$COLORCLASSES, 'valueClass'=>BaseController::$BATTERYSTATUS),
            'liquidStatus' => array('Label'=>'Liquid Status', 'Style'=>TEXTFIELD, 'dbFieldName'=>'liquid_status', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'colorClass'=>BaseController::$COLORCLASSES, 'valueClass'=>BaseController::$BATTERYSTATUS),
            'lastApiCallReceived' => array('Label'=>'Last Msg Time', 'Style'=>DATE, 'dbFieldName'=>'last_api_call_received', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'colorClass'=>BaseController::$COLORCLASSES)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Dispenser Status',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'name',
            'order'=>'asc'
        );
    }

    public function getAdditionalFilter() {
        return 'Include Inactive? ';
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'onChange'=>'setDispenserGroup(\'organization_id\', \'dispenser_group_id\'); setDepartment(\'organization_id\', \'department_id\'); setDispenser(\'organization_id\', \'name\')'),
            'department_id'=>array('Label'=>'Department', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DEPARMENTSQL, 'organization_id'), 'Enabled'=>false),
            'dispenser_group_id'=>array('Label'=>'Group', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id')),
            'dispenser_id'=>array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id'), 'dbFieldName'=>'dispenser.id'),
            'battery_status'=>array('Label'=>'Battery Status', 'Style'=>OPTIONS, 'data'=>BaseController::$BATTERYSTATUS, 'dbFieldName'=>'dispenser.battery_status', 'Multiple'=>true),
            'sanitization_counter'=>array('Label'=>'Liquid Status', 'Style'=>OPTIONS, 'data'=>BaseController::$BATTERYSTATUS, 'dbFieldName'=>'dispenser.sanitization_counter', 'Multiple'=>true)
        );
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        if (method_exists($this, 'getAdditionalFilter')) {
            $getAdditionalFilter = $this->getAdditionalFilter();
        }
        if ($this->ajax) {
            $dbcolumns = $this->getDbFields();
            include VIEW.'jsonDataList.php';
        } else {
            include VIEW.'listViewReport.php';
        }
    }

    public function renderReport($type, $ajax=false, $params=null) {
        $this->ajax = $ajax;
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        if (method_exists($this, 'getAdditionalFilter')) {
            $getAdditionalFilter = $this->getAdditionalFilter();
        }
        $searchEnable = false;
        include VIEW.'listViewInlineReport.php';
    }
}
?>
