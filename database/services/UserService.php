<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'User.php';

class UserService extends BaseService {

    public function getModel() {
        return 'User';
    }
}
?>
