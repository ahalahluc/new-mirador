<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'RolePermission.php';

class RolePermissionService extends BaseService {

    public function getModel() {
        return 'RolePermission';
    }
}
?>
