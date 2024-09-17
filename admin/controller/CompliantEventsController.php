<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'TagHistory.php');
require_once (DB_MODEL.'Dispenser.php');
require_once (DB_MODEL.'Tag.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'Organization.php');

class CompliantEventsController extends ReportController {

    protected static $CHECKEDIN = array(0=>'CHECKED IN', 1=>'CHECKED OUT');

    public function getModel() {
        return "TagHistory";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT dispenser_group.id AS dispenserGroup_id, dispenser_group.name AS dispenser_group_id, organization.id AS org_id, ";
        $sql .= "organization.name AS organization_id, tag_history.user_id AS usr_id, ";
        $sql .= "CASE WHEN tag_history.user_id is not null THEN concat(user.first_name, ' ', user.last_name) ELSE NULL END AS user_id, ";
        $sql .= "tag_history.tag_id as t_id, t.name AS tag_id, ";
        $sql .= "tag_history.created_at FROM tag_history ";
        $sql .= "LEFT JOIN dispenser_group ON dispenser_group.id=tag_history.dispenser_group_id ";
        $sql .= "LEFT JOIN organization ON organization.id=tag_history.organization_id ";
        $sql .= "LEFT JOIN tag AS t ON t.id=tag_history.tag_id ";
        $sql .= "LEFT JOIN user ON user.id=tag_history.user_id ";
        $sql .= "WHERE tag_history.is_compliant=1 AND organization.is_active=1 AND organization.is_deleted=0 ";
        $sql .= "AND tag_history.organization_id in (".implode(",", $_SESSION['organizationIdList']).") ";
        $sql .= "AND t.organization_id in (".implode(",", $_SESSION['organizationIdList']).") ";
        $sql .= "AND ((tag_history.event='Check In' AND tag_history.dispenser_compliant_events IN (1,3)) ";
        $sql .= "OR (tag_history.event='Check Out' AND tag_history.dispenser_compliant_events IN (2,3)))";
        return $sql;
    }

    public function getAdditionalConditionForTable($filterSql="") {
        if (!empty($filterSql) && strpos($filterSql, 'user_id') === false) {
            $sql = " tag_history.user_id is not null AND tag_history.user_id!=0";
            return $sql;
        }
        return "";
    }

    public function getColumnSpecs() {
        return array(
            'dispenserGroupId' => array('Label'=>'Group', 'Style'=>OPTIONS, 'dbFieldName'=>'dispenser_group_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'DispenserGroup', 'field'=>'dispenserGroup_id')),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Organization', 'field'=>'org_id')),
            'userId' => array('Label'=>'User', 'Style'=>OPTIONS, 'dbFieldName'=>'user_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'User', 'field'=>'usr_id')),
            'tagId' => array('Label'=>'Tag', 'Style'=>OPTIONS, 'dbFieldName'=>'tag_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Tag', 'field'=>'t_id')),
            'createdAt' => array('Label'=>'Date', 'Style'=>DATE, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Compliant Events',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>4,
            'orderByColumn'=>'created_at',
            'order'=>'desc'
        );
    }

    public function getAdditionalFilter() {
        return 'Include Unregistered Users? ';
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'onChange'=>'setDispenserGroup(\'organization_id\', \'dispenser_group_id\'); setUserDropdown(\'organization_id\', \'user_id\');'),
            'dispenser_group_id'=>array('Label'=>'Group', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id')),
            'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'uod.organization_id')),
            'created_at'=>array('Label'=>'Date Range', 'Style'=>DATEFILTER)
        );
    }

    public function getDashboardFilterField($params) {
        if (!empty($params['ref']) && $params['ref']=='dashboard') {
            return 'created_at';
        } else if (!empty($params['ref']) && $params['ref']=='relatedReport') {
            return 'user_id';
        } else {
            return null;
        }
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
