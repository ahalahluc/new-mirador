<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'DispenserConfiguration.php';

class DispenserConfigurationService extends BaseService {

    public function getModel() {
        return 'DispenserConfiguration';
    }
}
?>
