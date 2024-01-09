<?php
class RoleController extends BaseController {

    public $searchFields = "`role`, `description`";

    public function getModel() {
        return "Role";
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'Role', 'field'=>'id')),
            'role' => array('Label'=>'Role', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'role', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'description' => array('Label'=>'Description', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'description', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Roles',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
        );
    }
}
