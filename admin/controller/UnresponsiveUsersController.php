<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'User.php');

class UnresponsiveUsersController extends ReportController {

    public function getModel() {
        return "User";
    }

    public function getSqlForTable($type) {
        $utcDateBeforeWeek = gmdate('Y-m-d', strtotime('-7 days'));
        $sql = "SELECT user.id AS usr_id, `user`.first_name, `user`.last_name, role.role AS role_id, department.id AS dept_id, department.name AS department_name,";
        $sql .= " SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS `events`,";
        $sql .= " SUM(TIMESTAMPDIFF(MINUTE, dispenser_tag_activity.created_at, dispenser_tag_activity.modified_at)) AS `usage`,";
        $sql .= " MAX(dispenser_tag_activity.last_updated_at) AS last_activity, user_type.name AS user_type_id, organization.name AS organization_id, organization.id AS org_id";
        $sql .= " FROM `user`";
        $sql .= " LEFT JOIN dispenser_tag_activity ON dispenser_tag_activity.user_id=`user`.id";
        $sql .= " LEFT JOIN user_organization_department ON user_organization_department.user_id=`user`.id";
        $sql .= " LEFT JOIN organization ON organization.id=user_organization_department.organization_id";
        $sql .= " LEFT JOIN department ON department.id=user_organization_department.department_id";
        $sql .= " LEFT JOIN user_role ON user_role.user_organization_department_id=user_organization_department.id";
        $sql .= " LEFT JOIN `role` ON `role`.id=user_role.role_id";
        $sql .= " LEFT JOIN user_type ON user_type.id=user.user_type_id";
        $sql .= " WHERE `user`.id NOT IN (SELECT DISTINCT dispenser_tag_activity.user_id FROM dispenser_tag_activity";
        $sql .= " LEFT JOIN user_organization_department ON user_organization_department.user_id=dispenser_tag_activity.user_id";
        $sql .= " WHERE DATE(dispenser_tag_activity.last_updated_at)>='".$utcDateBeforeWeek."' AND dispenser_tag_activity.user_id IS NOT NULL";
        $sql .= " AND user_organization_department.organization_id IN (".implode(',', $_SESSION['organizationIdList'])."))";
        $sql .= " AND user.is_active=1 and user.is_deleted=0";
        $sql .= " AND user_organization_department.organization_id IN (".implode(',', $_SESSION['organizationIdList']).")";
        $sql .= " AND dispenser_tag_activity.organization_id IN (".implode(',', $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getGroupBySqlForTable() {
        $sql = " GROUP BY usr_id ";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'lastName' => array('Label'=>'Last Name', 'dbFieldName'=>'last_name', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'User', 'field'=>'usr_id')),
            'firstName' => array('Label'=>'First Name', 'dbFieldName'=>'first_name', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'roleId' => array('Label'=>'Role', 'dbFieldName'=>'role_id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'userTypeId' => array('Label'=>'Type', 'dbFieldName'=>'user_type_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationId' => array('Label'=>'Organization', 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Organization', 'field'=>'org_id')),
            'departmentName' => array('Label'=>'Department', 'dbFieldName'=>'department_name', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'Department', 'field'=>'dept_id')),
            'events' => array('Label'=>'Registered Events', 'dbFieldName'=>'events', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'usage' => array('Label'=>'Usage (In Minutes)', 'dbFieldName'=>'usage', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'lastActivity' => array('Label'=>'Last Activity', 'dbFieldName'=>'last_activity', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Unresponsive Users',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'last_name',
            'order'=>'asc',
            'useSqlForCount'=>true
        );
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'dbFieldName'=>'dispenser_tag_activity.organization_id,user_organization_department.organization_id', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'onChange'=>'setDepartment(\'organization_id\', \'department_id\');', 'MultipleOrganization'=>true),
            'department_id'=>array('Label'=>'Department', 'dbFieldName'=>'department.id', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DEPARMENTSQL, 'organization_id'), 'Enabled'=>false),
            'role_id'=>array('Label'=>'Role', 'dbFieldName'=>'user_role.role_id', 'Style'=>OPTIONS, 'sql'=>BaseController::getSqlWithSuffix(BaseController::$ROLESQL, BaseController::$ROLEPERMISSIONARRAY[$this->getUserRole()]), 'Multiple'=>true),
            'user_type_id'=>array('Label'=>'Type', 'Style'=>OPTIONS, 'dbFieldName'=>'user.user_type_id', 'sql'=>BaseController::$USERTYPESQL, 'Multiple'=>true),
            'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'dbFieldName'=>'user.id', 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'organization_id')),
        );
    }
}
?>
