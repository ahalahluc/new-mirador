<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'Department.php';

class DepartmentService extends BaseService {

    public function getModel() {
        return 'Department';
    }
}
?>
