<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'DispenserHistory.php');
require_once (DB_MODEL.'User.php');

class DispenserHistoryController extends BaseController {

    public function getModel() {
        return "DispenserHistory";
    }

    public function getSqlForTable($type) {

        $sql = "SELECT dispenser_history.id, dispenser.name as dispenser_id, dispenser_history.battery_voltage,";
        $sql .= " dispenser_history.dispense_count,";
        $sql .= " CASE WHEN dispenser_history.status=0 THEN 'OFFLINE' WHEN dispenser_history.status=1 THEN 'ONLINE' END AS status,";
        $sql .= " dispenser_history.created_at";
        $sql .= " FROM dispenser_history";
        $sql .= " LEFT JOIN dispenser ON dispenser.id=dispenser_history.dispenser_id";
        $sql .= " WHERE dispenser.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'dispenserId' => array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'batteryVoltage' => array('Label'=>'Battery Voltage', 'Style'=>TEXTFIELD, 'dbFieldName'=>'battery_voltage', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'dispenseCount' => array('Label'=>'Dispense Count', 'Style'=>TEXTFIELD, 'dbFieldName'=>'dispense_count', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'status' => array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$DISPENSERHISTORYSTATUS, 'Required'=>REQUIRED, 'dbFieldName'=>'status', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'createdAt' => array('Label'=>'Created At', 'Style'=>DATE, 'Required'=>REQUIRED, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Dispenser History',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>5,
            'orderByColumn'=>'created_at',
            'order'=>'desc'
        );
    }

    public function getTopFilters() {
        return array(
            'dispenser_id'=>array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id')),
            'status'=>array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$DISPENSERHISTORYSTATUS),
            'created_at'=>array('Label'=>'Creation Date', 'Style'=>DATEFILTER)
        );
    }
}
?>
