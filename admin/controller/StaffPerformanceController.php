<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'DispenserActivityAggregates.php');

class StaffPerformanceController extends ReportController {

    public function getModel() {
        return "DispenserActivityAggregates";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT user.id AS usr_id, organization.id AS org_id, department.id AS dept_id, ";
        $sql .= "user.first_name, user.last_name, organization.name AS organization_id, department.name AS department_id, user_type.name AS user_type_id, ";
        $sql .= "(SUM(CASE WHEN dispenser_tag_activity.entry_compliant=1 AND dispenser_tag_activity.dispenser_compliant_events IN (1,3) THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.exit_compliant=1 AND dispenser_tag_activity.dispenser_compliant_events IN (2,3) AND dispenser_tag_activity.modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS events, ";
        $sql .= "(SUM(CASE WHEN dispenser_tag_activity.entry_compliant=0 AND dispenser_tag_activity.dispenser_compliant_events IN (1,3) THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.exit_compliant=0 AND dispenser_tag_activity.dispenser_compliant_events IN (2,3) AND dispenser_tag_activity.modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS opportunities ";
        $sql .= "FROM dispenser_tag_activity JOIN `user` ON `user`.id=dispenser_tag_activity.user_id ";
        $sql .= "LEFT JOIN user_type ON user_type.id=user.user_type_id ";
        $sql .= "LEFT JOIN user_organization_department ON user_organization_department.user_id=user.id ";
        $sql .= "LEFT JOIN department ON department.id=user_organization_department.department_id ";
        $sql .= "LEFT JOIN `organization` ON organization.id=user_organization_department.organization_id ";
        $sql .= "LEFT JOIN tag ON tag.id=dispenser_tag_activity.tag_id ";
        $sql .= "WHERE user.is_deleted=0 AND user_organization_department.organization_id in (".implode(",", $_SESSION['organizationIdList']).") ";
        $sql .= "AND (dispenser_tag_activity.tag_id IS NULL OR (dispenser_tag_activity.tag_id IS NOT NULL AND tag.organization_id IN (".implode(",", $_SESSION['organizationIdList'])."))) ";
        return $sql;
    }

    public function getAdditionalConditionForTable($filterSql="") {
        if (empty($filterSql) || (!empty($filterSql) && strpos($filterSql, 'is_active') === false)) {
            $sql = " user.is_active=1";
            return $sql;
        }
        return "";
    }

    public function getGroupBySqlForTable() {
        $sql = " GROUP BY org_id, dept_id, dispenser_tag_activity.user_id ";
        return $sql;
    }

    public function getFinalSql($sql) {
        return "select usr_id, org_id, dept_id, first_name, last_name, organization_id, department_id, user_type_id, events, opportunities, COALESCE(ROUND((events/(events+opportunities))*100,2), 0) AS compliance from (".$sql.") as staffPerformance";
    }

    public function getColumnSpecs() {
        return array(
            'lastName' => array('Label'=>'Last Name', 'Style'=>TEXTFIELD, 'dbFieldName'=>'last_name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'User', 'field'=>'usr_id')),
            'firstName' => array('Label'=>'First Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'first_name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationId' => array('Label'=>'Organization', 'Style'=>TEXTFIELD, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Organization', 'field'=>'org_id')),
            'departmentId' => array('Label'=>'Department', 'Style'=>TEXTFIELD, 'dbFieldName'=>'department_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Department', 'field'=>'dept_id')),
            'userTypeId' => array('Label'=>'Type', 'Style'=>TEXTFIELD, 'dbFieldName'=>'user_type_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'events' => array('Label'=>'Compliant Events', 'Style'=>TEXTFIELD, 'dbFieldName'=>'events', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'opportunities' => array('Label'=>'Missed Opportunities', 'Style'=>TEXTFIELD, 'dbFieldName'=>'opportunities', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'compliance' => array('Label'=>'Compliance', 'Style'=>TEXTFIELD, 'dbFieldName'=>'compliance', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Staff Performance',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>7,
            'orderByColumn'=>'compliance',
            'order'=>'desc',
            'useSqlForCount'=>true
        );
    }

    public function getAdditionalFilter() {
        return 'Include Inactive? ';
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'dbFieldName'=>'organization.id', 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'onChange'=>'setDepartment(\'organization_id\', \'department_id\')'),
            'department_id'=>array('Label'=>'Department', 'Style'=>OPTIONS, 'dbFieldName'=>'department.id', 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DEPARMENTSQL, 'organization_id'), 'Enabled'=>false),
            'user_type_id'=>array('Label'=>'Type', 'Style'=>OPTIONS, 'dbFieldName'=>'user.user_type_id', 'sql'=>BaseController::$USERTYPESQL, 'Multiple'=>true),
            'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'dbFieldName'=>'user.id', 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'organization_id')),
            'activity_date'=>array('Label'=>'Date Range', 'Style'=>DATEFILTER, 'dbFieldName'=>'dispenser_tag_activity.created_at')
        );
    }

    public function getDashboardFilterField($params) {
        return 'activity_date';
    }

    public function renderReport($type, $ajax=false, $params=null) {
        $this->ajax = $ajax;
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        $dashboardFilterField = $this->getDashboardFilterField($params);
        if (method_exists($this, 'getAdditionalFilter')) {
            $getAdditionalFilter = $this->getAdditionalFilter();
        }
        $searchEnable = false;
        include VIEW.'listViewInlineReport.php';
    }
}
?>
