<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'WifiSetting.php';

class WifiSettingService extends BaseService {

    public function getModel() {
        return 'WifiSetting';
    }
}
?>