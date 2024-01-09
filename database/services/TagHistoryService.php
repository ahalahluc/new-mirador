<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'TagHistory.php';

class TagHistoryService extends BaseService {

    public function getModel() {
        return 'TagHistory';
    }
}
?>
