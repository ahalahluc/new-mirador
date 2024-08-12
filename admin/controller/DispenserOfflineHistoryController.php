<?php
require_once (CONTROLLER.'BaseController.php');
require_once (DB_MODEL.'DispenserHistory.php');
require_once (DB_MODEL.'Dispenser.php');

class DispenserOfflineHistoryController extends BaseController {

    protected static $STATUS = array(0=>'OFFLINE', 1=>'ONLINE');

    public function getModel() {
        return "DispenserHistory";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT dispenser_history.id, dispenser.name AS dispenser_id,";
        $sql .= " organization.name AS organization_id,";
        $sql .= " CASE WHEN dispenser_history.status=0 THEN 'OFFLINE' WHEN dispenser_history.status=1 THEN 'ONLINE' END AS status,";
        $sql .= " dispenser_history.created_at FROM dispenser_history";
        $sql .= " LEFT JOIN dispenser ON dispenser.id=dispenser_history.dispenser_id";
        $sql .= " LEFT JOIN organization ON organization.id=dispenser.organization_id WHERE dispenser_history.status IS NOT NULL";
        $sql .= " AND dispenser.organization_id IN (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'dispenserId' => array('Label'=>'Device Name', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id'), 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationId' => array('Label'=>'Organization', 'Style'=>TEXTFIELD, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'status' => array('Label'=>'Status', 'Style'=>OPTIONS, 'data'=>BaseController::$DISPENSERHISTORYSTATUS, 'dbFieldName'=>'status', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'createdAt' => array('Label'=>'Date', 'Style'=>DATE, 'Required'=>REQUIRED, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Dispenser Offline History',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>3,
            'orderByColumn'=>'created_at',
            'order'=>'desc'
        );
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'dbFieldName'=>'dispenser.organization_id', 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id')),
            'dispenser_id'=>array('Label'=>'Dispenser Name', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id')),
            'created_at'=>array('Label'=>'Date Range', 'Style'=>DATEFILTER)
        );
    }
}
?>
