<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'AdminLog.php';

class AdminLogService extends BaseService {

    public function getModel() {
        return 'AdminLog';
    }
}
?>
