<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'UserRole.php';

class UserRoleService extends BaseService {

    public function getModel() {
        return 'UserRole';
    }
}
?>
