<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'Permission.php';

class PermissionService extends BaseService {

    public function getModel() {
        return 'Permission';
    }
}
?>
