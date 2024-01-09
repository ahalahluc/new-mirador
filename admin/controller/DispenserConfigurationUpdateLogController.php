<?php
require_once (DB_MODEL.'DispenserConfigurationUpdateLog.php');

class DispenserConfigurationUpdateLogController extends BaseController {

    public function getModel() {
        return "DispenserConfigurationUpdateLog";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT dispenser_configuration_update_log.id, dispenser.name AS dispenser_id,";
        $sql .= " dispenser_configuration_update_log.old_configuration_id, dispenser_configuration_update_log.new_configuration_id,";
        $sql .= " dispenser_configuration_update_log.old_configuration, dispenser_configuration_update_log.new_configuration,";
        $sql .= " dispenser_configuration_update_log.updated_at";
        $sql .= " FROM dispenser_configuration_update_log";
        $sql .= " LEFT JOIN dispenser ON dispenser.id=dispenser_configuration_update_log.dispenser_id";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'dispenserId' => array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERSQL, 'dbFieldName'=>'dispenser_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'oldConfigurationId' => array('Label'=>'Old Configuration Id', 'Style'=>TEXTFIELD, 'dbFieldName'=>'old_configuration_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'newConfigurationId' => array('Label'=>'New Configuration Id', 'Style'=>TEXTFIELD, 'dbFieldName'=>'new_configuration_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'oldConfiguration' => array('Label'=>'Old Configuration', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'old_configuration', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'newConfiguration' => array('Label'=>'New Configuration', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'dbFieldName'=>'new_configuration', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'updatedAt' => array('Label'=>'Updated At', 'Style'=>DATE, 'Required'=>REQUIRED, 'dbFieldName'=>'updated_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Dispenser Configuration Update Log',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
        );
    }

    public function getTopFilters() {
        return array(
            'updated_at'=>array('Label'=>'Updated At', 'Style'=>DATEFILTER)
        );
    }
}
?>
