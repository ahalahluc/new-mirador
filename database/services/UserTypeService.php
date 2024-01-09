<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'UserType.php';

class UserTypeService extends BaseService {

    public function getModel() {
        return 'UserType';
    }
}
?>
