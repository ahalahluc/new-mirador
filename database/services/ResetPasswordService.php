<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'ResetPassword.php';

class ResetPasswordService extends BaseService {

    public function getModel() {
        return 'ResetPassword';
    }
}
?>
