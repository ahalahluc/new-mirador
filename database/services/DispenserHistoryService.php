<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'DispenserHistory.php';

class DispenserHistoryService extends BaseService {

    public function getModel() {
        return 'DispenserHistory';
    }
}
?>
