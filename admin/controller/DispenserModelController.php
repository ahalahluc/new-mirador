<?php
require_once (DB_MODEL.'DispenserModel.php');
require_once (DB_MODEL.'User.php');

class DispenserModelController extends BaseController {

    public $searchFields = "`dispenser_model`.`name`, `dispenser_model`.`description`";

    public function getModel() {
        return "DispenserModel";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT dispenser_model.id, dispenser_model.name, dispenser_model.description,";
        $sql .= " CASE WHEN dispenser_model.dispenser_type=0 THEN 'Sanitizer' WHEN dispenser_model.dispenser_type=1 THEN 'Soap' END AS dispenser_type,";
        $sql .= " dispenser_model.max_dipense_count, dispenser_model.low_liquid_threshold,";
        $sql .= " dispenser_model.critical_liquid_threshold, dispenser_model.low_battery_threshold, dispenser_model.critical_battery_threshold,";
        $sql .= " CONCAT(c.first_name, ' ', c.last_name) AS created_by, dispenser_model.created_at,";
        $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, dispenser_model.modified_at";
        $sql .= " FROM dispenser_model";
        $sql .= " LEFT JOIN user c ON c.id=dispenser_model.created_by";
        $sql .= " LEFT JOIN user m ON m.id=dispenser_model.modified_by";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'name' => array('Label'=>'Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'DispenserModel', 'field'=>'id')),
            'description' => array('Label'=>'Description', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'Required'=>REQUIRED, 'dbFieldName'=>'description', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'dispenserType' => array('Label'=>'Type', 'Style'=>OPTIONS, 'data'=>BaseController::$TYPEARRAY, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_type', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'maxDipenseCount' => array('Label'=>'Max Dispense Count', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'max_dipense_count', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'lowLiquidThreshold' => array('Label'=>'Low Liquid Threshold', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'low_liquid_threshold', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'criticalLiquidThreshold' => array('Label'=>'Critical Liquid Threshold', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'critical_liquid_threshold', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'lowBatteryThreshold' => array('Label'=>'Low Battery Threshold (V)', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'low_battery_threshold', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'criticalBatteryThreshold' => array('Label'=>'Critical Battery Threshold (V)', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'critical_battery_threshold', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'createdBy' => array('Label'=>'Created By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'created_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Created At', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedBy' => array('Label'=>'Modified By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'modified_by', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Dispenser Models',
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
        return array(
            'dispenser_type'=>array('Label'=>'Type', 'Style'=>OPTIONS, 'data'=>BaseController::$TYPEARRAY)
        );
    }
}
?>
