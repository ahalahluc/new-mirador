<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'UserOrganizationDepartment.php';

class UserOrganizationDepartmentService extends BaseService {

    public function getModel() {
        return 'UserOrganizationDepartment';
    }
}
?>
