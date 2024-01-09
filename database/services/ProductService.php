<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_MODEL.'Product.php';

class ProductService extends BaseService {

    public function getModel() {
        return 'Product';
    }
}
?>
