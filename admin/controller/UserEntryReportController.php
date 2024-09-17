<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'TagHistory.php');

class UserEntryReportController extends ReportController {

    public $searchFields = "";

    public function getModel(){
        return "TagHistory";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT tag_history.created_at, t.id AS t_id, t.name AS tag_id, user.id AS usr_id, CONCAT(user.first_name, ' ', user.last_name) AS user_id,";
        $sql .= " dispenser_group.name as dispenser_group_id";
        $sql .= " FROM tag_history LEFT JOIN dispenser_group ON dispenser_group.id=tag_history.dispenser_group_id";
        $sql .= " LEFT JOIN tag t ON t.id=tag_history.tag_id";
        $sql .= " LEFT JOIN user ON user.id=tag_history.user_id";
        $sql .= " WHERE tag_history.event='Check In' AND tag_history.dispenser_compliant_events IN (1,3)";
        $sql .= " AND tag_history.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        $sql .= " AND t.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'createdAt' => array('Label'=>'Date', 'Style'=>DATE, 'Required'=>REQUIRED, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'userId' => array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'user_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'User', 'field'=>'usr_id')),
            'tagId' => array('Label'=>'Tag', 'Style'=>OPTIONS, 'sql'=>BaseController::$TAGSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'tag_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Tag', 'field'=>'t_id')),
            'dispenserGroupId' => array('Label'=>'Group', 'Required'=>REQUIRED, 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERGROUPSQL, 'dbFieldName'=>'dispenser_group_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'DispenserGroup', 'field'=>'dispenserGroup_id'))
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'User Entry Report',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'created_at',
            'order'=>'desc'
        );
    }

    public function getTopFilters() {
        return array(
            'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'uod.organization_id'), 'Multiple'=>true),
            'dispenser_group_id'=>array('Label'=>'Group', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id'), 'Multiple'=>true),
            'created_at'=>array('Label'=>'Date Range', 'Style'=>DATEFILTER)
        );
    }
}
?>
