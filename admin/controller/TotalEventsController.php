<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'Dispenser.php');
require_once (DB_MODEL.'Tag.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'Organization.php');

class TotalEventsController extends ReportController {

    public function getModel() {
        return "DispenserTagActivity";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL THEN 'Sanitization' ELSE 'Missed Opportunity' END AS event_name,";
        $sql .= " dispenser.name AS dispenser_id, organization.name AS organization_id, dispenser_group.name as dispenser_group_id,";
        $sql .= " CASE WHEN liquid_threshold.dispenser_type=0 THEN 'Sanitizer' WHEN liquid_threshold.dispenser_type=1 THEN 'Soap' END AS dispenser_type,";
        $sql .= " IFNULL(concat(user.first_name, ' ', user.last_name), tag.mac_address) as user_id,";
        $sql .= " CASE WHEN dispenser_tag_activity.modified_at IS NOT NULL AND dispenser_tag_activity.sanitized_at IS NULL THEN ";
        $sql .= "       dispenser_tag_activity.modified_at ELSE dispenser_tag_activity.sanitized_at END AS `sanitized_at`";
        $sql .= " FROM `dispenser_tag_activity`";
        $sql .= " LEFT JOIN dispenser ON dispenser.id=dispenser_tag_activity.dispenser_id";
        $sql .= " LEFT JOIN organization ON organization.id=dispenser_tag_activity.organization_id";
        $sql .= " LEFT JOIN user ON user.id=dispenser_tag_activity.user_id";
        $sql .= " LEFT JOIN tag ON tag.id=dispenser_tag_activity.tag_id";
        $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=dispenser_tag_activity.dispenser_group_id";
        $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id";
        $sql .= " WHERE organization.is_active=1 AND organization.is_deleted=0";
        $sql .= " AND dispenser.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'eventName' => array('Label'=>'Event', 'Style'=>NONE, 'dbFieldName'=>'event_name', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'dispenserGroupId' => array('Label'=>'Group', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERGROUPSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_group_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'dispenserType' => array('Label'=>'Type', 'Style'=>OPTIONS, 'data'=>BaseController::$TYPEARRAY, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_type', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'userId' => array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'user_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'sanitizedAt' => array('Label'=>'Date', 'Style'=>DATE, 'dbFieldName'=>'sanitized_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Total Events',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>5,
            'orderByColumn'=>'sanitized_at',
            'order'=>'desc'
        );
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'onChange'=>'setDispenserGroup(\'organization_id\', \'dispenser_group_id\'); setUserDropdown(\'organization_id\', \'user_id\');'),
            'dispenser_group_id'=>array('Label'=>'Group', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id')),
            'dispenser_type'=>array('Label'=>'Type', 'Style'=>OPTIONS, 'data'=>BaseController::$TYPEARRAY, 'dbFieldName'=>'liquid_threshold.dispenser_type'),
            'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'uod.organization_id')),
            'modified_at'=>array('Label'=>'Date Range', 'Style'=>DATEFILTER)
        );
    }

    public function renderReport($type, $ajax=false, $params=null) {
        $this->ajax = $ajax;
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        include VIEW.'listViewInlineReport.php';
    }
}
?>
