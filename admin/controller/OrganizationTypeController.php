<?php
require_once (DB_MODEL.'OrganizationType.php');

class OrganizationTypeController extends BaseController {

    public $searchFields = "`name`, `description`";

    public function getModel() {
        return "OrganizationType";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT * FROM organization_type";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'name' => array('Label'=>'Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'OrganizationType', 'field'=>'id')),
            'description' => array('Label'=>'Description', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'description', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Organization Types',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'name',
            'order'=>'asc'
        );
    }

    public function getTopFilters() {
        return array();
    }
}
?>
