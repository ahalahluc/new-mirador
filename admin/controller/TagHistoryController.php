<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'TagHistory.php');

class TagHistoryController extends ReportController {

    public $searchFields = "`tag_history`.`event`";

    public function getModel(){
        return "TagHistory";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT o.id AS org_id, dispenser_group.id AS dispenserGroup_id, t.id AS t_id, user.id AS usr_id, department.id AS dept_id, department.name AS department_id,";
        $sql .= " tag_history.id, o.name AS organization_id, d.id AS disp_id, d.name AS dispenser_id,";
        $sql .= " CASE WHEN tag_history.event='Check In' THEN 'Entry' WHEN tag_history.event='Check Out' THEN 'Exit' ELSE tag_history.event END AS event,";
        $sql .= " dispenser_group.name as dispenser_group_id, t.name AS tag_id, tag_history.tag_rssi, tag_history.created_at,";
        $sql .= " CASE WHEN tag_history.user_id is not null THEN CONCAT(user.first_name, ' ', user.last_name) ELSE '' END AS user_id, user_type.name AS user_type_id,";
        $sql .= " CASE WHEN tag_history.event!='Sanitized' AND tag_history.is_compliant=0 THEN 'NO' WHEN tag_history.event!='Sanitized' AND tag_history.is_compliant=1 THEN 'YES' END AS is_compliant,";
        $sql .= " CASE WHEN tag_history.dispenser_compliant_events=0 THEN 'None' WHEN tag_history.dispenser_compliant_events=1 THEN 'Entry Compliant'";
        $sql .= " WHEN tag_history.dispenser_compliant_events=2 THEN 'Exit Compliant' WHEN tag_history.dispenser_compliant_events=3 THEN 'Both' END AS dispenser_compliant_events";
        $sql .= " FROM tag_history LEFT JOIN organization o ON o.id=tag_history.organization_id";
        $sql .= " LEFT JOIN dispenser d ON d.id=tag_history.dispenser_id";
        $sql .= " LEFT JOIN department ON department.id=d.department_id";
        $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=tag_history.dispenser_group_id";
        $sql .= " LEFT JOIN tag t ON t.id=tag_history.tag_id";
        $sql .= " LEFT JOIN user ON user.id=tag_history.user_id";
        $sql .= " LEFT JOIN user_type ON user_type.id=user.user_type_id";
        $sql .= " WHERE tag_history.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        $sql .= " AND t.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        if (!in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) {
            $sql .= " AND tag_history.event='Sanitized'";
        } else {
            $sql .= " AND ((tag_history.event='Check In' AND tag_history.dispenser_compliant_events IN (1,3))";
            $sql .= " OR (tag_history.event='Check Out' AND tag_history.dispenser_compliant_events IN (2,3)) OR (tag_history.event='Sanitized'))";
        }
        return $sql;
    }

    public function getColumnSpecs() {
        $enableColumn = true;
        if (!in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) {
            $enableColumn = false;
        }
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'event' => array('Label'=>'Event', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'event', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Organization', 'field'=>'org_id')),
            'departmentId' => array('Label'=>'Department', 'Style'=>OPTIONS, 'dbFieldName'=>'department_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Department', 'field'=>'dept_id')),
            'dispenserGroupId' => array('Label'=>'Group', 'Required'=>REQUIRED, 'Style'=>OPTIONS, 'dbFieldName'=>'dispenser_group_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'DispenserGroup', 'field'=>'dispenserGroup_id')),
            'tagId' => array('Label'=>'Tag', 'Style'=>OPTIONS, 'Required'=>REQUIRED, 'dbFieldName'=>'tag_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Tag', 'field'=>'t_id')),
            'userId' => array('Label'=>'User', 'Style'=>OPTIONS, 'Required'=>REQUIRED, 'dbFieldName'=>'user_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'User', 'field'=>'usr_id')),
            'userTypeId' => array('Label'=>'User Type', 'Style'=>OPTIONS, 'dbFieldName'=>'user_type_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'dispenserId' => array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Dispenser', 'field'=>'disp_id')),
            'tagRssi' => array('Label'=>'Tag RSSI (dBm)', 'Style'=>TEXTFIELD, 'dbFieldName'=>'tag_rssi', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'isCompliant' => array('Label'=>'Compliance', 'Style'=>TEXTFIELD, 'dbFieldName'=>'is_compliant', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>$enableColumn, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'dispenserCompliantEvents' => array('Label'=>'Compliant Events', 'Style'=>OPTIONS, 'dbFieldName'=>'dispenser_compliant_events', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Date', 'Style'=>DATE, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        $orderByIndex = 10;
        if (!in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) {
            $orderByIndex = 9;
        }
        return array(
            'name'=>'Tag History',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>$orderByIndex,
            'orderByColumn'=>'created_at',
            'order'=>'desc'
        );
    }

    public function getTopFilters() {
        $hideFilter = false;
        if (!in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) {
            $hideFilter = true;
        }
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Required'=>REQUIRED, 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'onChange'=>'setDepartment(\'organization_id\', \'department_id\'); setDispenserAndUser(\'organization_id\', \'dispenser_id\', \'user_id\'); setDispenserGroup(\'organization_id\', \'dispenser_group_id\'); setTag(\'organization_id\', \'tag_id\', \'\');'),
            'department_id'=>array('Label'=>'Department', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DEPARMENTSQL, 'organization_id'), 'Enabled'=>false, 'dbFieldName'=>'department.id'),
            'tag_id'=>array('Label'=>'Tag', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$TAGSQL, 'organization_id')),
            'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'uod.organization_id'), 'pageTitle'=>'TagHistory'),
            'user_type_id'=>array('Label'=>'User Type', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERTYPESQL, 'dbFieldName'=>'user_type.id'),
            'dispenser_id'=>array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id')),
            'dispenser_group_id'=>array('Label'=>'Group', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id')),
            'event' => array('Label'=>'Event', 'Style'=>OPTIONS, 'Hidden'=>$hideFilter, 'data'=>BaseController::$EVENTARRAY, 'Multiple'=>true),
            'is_compliant' => array('Label'=>'Compliance', 'Style'=>OPTIONS, 'Hidden'=>$hideFilter, 'data'=>BaseController::$YESNOARRAY),
            'created_at'=>array('Label'=>'Date Range', 'Style'=>DATEFILTER)
        );
    }

    public function getDashboardFilterField($params) {
        return 'created_at';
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
