<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'Tag.php';

class TagService extends BaseService {

    public function getModel() {
        return 'Tag';
    }
}
?>
