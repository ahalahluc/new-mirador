<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'DispenserHistory.php');
require_once (DB_MODEL.'Dispenser.php');

class DispenserBatteryHistoryController extends ReportController {

    public function getModel() {
        return "DispenserHistory";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT dispenser.id AS disp_id, dispenser.name as dispenser_id, dispenser_history.battery_voltage, dispenser_history.created_at,";
        $sql .= " CASE WHEN dispenser_history.battery_voltage>dispenser_model.low_battery_threshold THEN '2' WHEN dispenser_history.battery_voltage>dispenser_model.critical_battery_threshold THEN '1' ELSE '0' END as battery_status";
        $sql .= " FROM dispenser_history LEFT JOIN dispenser ON dispenser.id=dispenser_history.dispenser_id";
        $sql .= " LEFT JOIN dispenser_model ON dispenser_model.id=dispenser.dispenser_model_id";
        $sql .= " WHERE dispenser.organization_id in (".implode(",", $_SESSION['organizationIdList']).") AND dispenser_history.battery_voltage IS NOT NULL";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'dispenserId' => array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Dispenser', 'field'=>'disp_id')),
            'batteryStatus' => array('Label'=>'Battery Status', 'Style'=>TEXTFIELD, 'dbFieldName'=>'battery_status', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'colorClass'=>BaseController::$COLORCLASSES, 'valueClass'=>BaseController::$BATTERYSTATUS),
            'batteryVoltage' => array('Label'=>'Battery Voltage (V)', 'Style'=>TEXTFIELD, 'dbFieldName'=>'battery_voltage', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Date', 'Style'=>DATE, 'Required'=>REQUIRED, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Dispenser Battery History',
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
            'dispenser_id'=>array('Label'=>'Dispenser', 'Required'=>REQUIRED, 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id')),
            'created_at'=>array('Label'=>'Date Range', 'Style'=>DATEFILTER)
        );
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        if ($this->ajax) {
            $dbcolumns = $this->getDbFields();
            include VIEW.'jsonDataListBatteryHistoryReport.php';
        } else {
            include VIEW.'listViewHideBinfo.php';
        }
    }

    public function renderReport($type, $ajax=false, $params=null) {
        $this->ajax = $ajax;
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        $dashboardFilterField = $this->getDashboardFilterField($params);
        $searchEnable = false;
        include VIEW.'listViewInlineReport.php';
    }
}
?>
