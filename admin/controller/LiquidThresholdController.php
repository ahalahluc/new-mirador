<?php
require_once (DB_MODEL.'LiquidThreshold.php');
require_once (DB_MODEL.'User.php');

class LiquidThresholdController extends BaseController {

    public $searchFields = "`liquid_threshold`.`name`, `liquid_threshold`.`description`";

    public function getModel() {
        return "LiquidThreshold";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT liquid_threshold.id, liquid_threshold.name, liquid_threshold.description,";
        $sql .= " CASE WHEN liquid_threshold.dispenser_type=0 THEN 'Sanitizer' WHEN liquid_threshold.dispenser_type=1 THEN 'Soap' END AS dispenser_type,";
        $sql .= " liquid_threshold.max_dipense_count, liquid_threshold.low_liquid_threshold,";
        $sql .= " liquid_threshold.critical_liquid_threshold,";
        $sql .= " CONCAT(c.first_name, ' ', c.last_name) AS created_by, liquid_threshold.created_at,";
        $sql .= " CONCAT(m.first_name, ' ', m.last_name) AS modified_by, liquid_threshold.modified_at";
        $sql .= " FROM liquid_threshold";
        $sql .= " LEFT JOIN user c ON c.id=liquid_threshold.created_by";
        $sql .= " LEFT JOIN user m ON m.id=liquid_threshold.modified_by";
        $sql .= " WHERE liquid_threshold.is_deleted=0";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'name' => array('Label'=>'Name', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'LiquidThreshold', 'field'=>'id')),
            'description' => array('Label'=>'Notes', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'Required'=>REQUIRED, 'dbFieldName'=>'description', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'dispenserType' => array('Label'=>'Type', 'Style'=>OPTIONS, 'data'=>BaseController::$TYPEARRAY, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_type', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'maxDipenseCount' => array('Label'=>'Max Dispense Count', 'Style'=>NUMBER, 'Required'=>REQUIRED, 'dbFieldName'=>'max_dipense_count', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'lowLiquidThreshold' => array('Label'=>'Low Liquid Threshold', 'Style'=>NUMBER, 'Required'=>REQUIRED, 'dbFieldName'=>'low_liquid_threshold', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'criticalLiquidThreshold' => array('Label'=>'Critical Liquid Threshold', 'Style'=>NUMBER, 'Required'=>REQUIRED, 'dbFieldName'=>'critical_liquid_threshold', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'createdBy' => array('Label'=>'Created By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'created_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Created At', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedBy' => array('Label'=>'Modified By', 'Style'=>TEXTFIELD, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'modified_by', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>true, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Liquid Threshold',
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
