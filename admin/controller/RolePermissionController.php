<?php
require_once (DB_MODEL.'RolePermission.php');
require_once (DB_MODEL.'Role.php');
require_once (DB_MODEL.'Permission.php');


class RolePermissionController extends BaseController {

    public $searchFields = "r.role, p.entity, p.operation";

    public function getModel() {
        return "RolePermission";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT role_permission.id, r.role AS role_id, CONCAT(p.entity, '=>', p.operation) AS permission_id";
        $sql .= " FROM role_permission";
        $sql .= " LEFT JOIN role r ON r.id=role_permission.role_id";
        $sql .= " LEFT JOIN permission p ON p.id=role_permission.permission_id";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'RolePermission', 'field'=>'id')),
            'roleId' => array('Label'=>'Role', 'Style'=>OPTIONS, 'sql'=>BaseController::getSqlWithSuffix(BaseController::$ROLESQL, BaseController::$ROLEPERMISSIONARRAY[$this->getUserRole()]), 'Required'=>REQUIRED, 'dbFieldName'=>'role_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'permissionId' => array('Label'=>'Permission', 'Style'=>OPTIONS, 'sql'=>BaseController::$PERMISSIONSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'permission_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Role Permission',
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
