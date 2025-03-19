<?php
require_once (DB_MODEL.'ModuleAccess.php');

class ModuleAccessController extends BaseController {

    public $searchFields = "`name`, `description`";

    public function getModel() {
        return "ModuleAccess";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT id, name, description, packages, access_level FROM module_access";
        return $sql;
    }

    public function getColumnSpecs() {
        $showAccessLevel = false;
        if ($_SESSION['roleId'] == 1) {
            $showAccessLevel = true;
        }
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'name' => array('Label'=>'Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'name', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'ModuleAccess', 'field'=>'id')),
            'description' => array('Label'=>'Notes', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'description', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'packages' => array('Label'=>'Packages', 'Style'=>MULTIPLE, 'data'=>BaseController::$ACCESSLEVELPACKAGES, 'dbFieldName'=>'packages', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'accessLevel' => array('Label'=>'Level', 'Style'=>TEXTFIELD, 'dbFieldName'=>'access_level', 'onChange'=>'', 'visibleInList'=>$showAccessLevel, 'visibleInDetail'=>$showAccessLevel, 'visibleInCreate'=>$showAccessLevel, 'visibleInEdit'=>$showAccessLevel)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Access Levels',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
        );
    }

    public function saveEntity($id, $type, $params, $files) {
        $entity = ModuleAccess::get($id);
        $response = parent::saveEntity($id, $type, $params, $files);
        if ($entity->packages != implode(",", $params['packages'])) {
            ModuleAccess::moduleAccessChange($id);
        }
        return $response;
    }
}
