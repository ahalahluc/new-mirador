<?php
include_once MODEL.'Store.php';

class UtilitiesController extends BaseController {

    public function getModel() {
        return "";
    }

    public function getColumnSpecs() {
        return array();
    }

    public function getSqlForTable($type) {
        return null;
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false) {
        include VIEW.'utilView.php';
    }

    /**
     * Used to render all views given in util. Currently, it takes list of stores from session if
     * exists else will get list of all stores for suadmin. Store is being used for upload inventory and
     * payment. This may need to modify as and when we add more utility as required.
     **/
    public function showEntity($id, $type, $editPermission=false, $deletePermission=false) {
        if (isset($id) && !empty($id)) {
            $storeList = array();
            if ($_SESSION['role'] == "SUPERUSER") {
            }
            $utilityPath = VIEW.$id.'.php';
            if (file_exists($utilityPath)) {
                include $utilityPath;
            } else {
                include VIEW.'dashboardView.php';
            }
        }
    }
}
