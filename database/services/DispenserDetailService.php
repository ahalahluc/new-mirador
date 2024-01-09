<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'DispenserDetail.php';

class DispenserDetailService extends BaseService {

    public function getModel() {
        return 'DispenserDetail';
    }
}
?>