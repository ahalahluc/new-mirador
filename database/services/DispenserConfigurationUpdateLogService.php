<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'DispenserConfigurationUpdateLog.php';

class DispenserConfigurationUpdateLogService extends BaseService {

    public function getModel() {
        return 'DispenserConfigurationUpdateLog';
    }
}
?>