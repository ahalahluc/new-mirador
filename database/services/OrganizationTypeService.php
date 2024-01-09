<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'OrganizationType.php';

class OrganizationTypeService extends BaseService {

    public function getModel() {
        return 'OrganizationType';
    }
}
?>
