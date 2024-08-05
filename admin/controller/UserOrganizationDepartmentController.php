<?php
require_once (DB_MODEL.'UserOrganizationDepartment.php');

class UserOrganizationDepartmentController extends BaseController {

    public function getModel() {
        return "UserOrganizationDepartment";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT * FROM user_organization_department";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'userId' => array('Label'=>'User Id', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'user_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationId' => array('Label'=>'Organization Id', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'departmentId' => array('Label'=>'Department Id', 'Style'=>TEXTFIELD, 'dbFieldName'=>'department_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'UserOrganizationDepartment',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
        );
    }

    public function getTopFilters() {
        return array(
            'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'uod.organization_id')),
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'))
        );
    }
}
?>
