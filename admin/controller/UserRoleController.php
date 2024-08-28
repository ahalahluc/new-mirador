<?php
require_once (DB_MODEL.'UserRole.php');

class UserRoleController extends BaseController {

    public function getModel() {
        return "UserRole";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT * FROM user_role";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'userOrganizationDepartmentId' => array('Label'=>'User Organization Department Id', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'user_organization_department_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'roleId' => array('Label'=>'Role Id', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'role_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'UserRole',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
        );
    }

    public function getTopFilters() {
        return array(
            'role_id'=>array('Label'=>'Role', 'Style'=>OPTIONS, 'sql'=>BaseController::getSqlWithSuffix(BaseController::$ROLESQL, BaseController::$ROLEPERMISSIONARRAY[$this->getUserRole()]))
        );
    }
}
?>
