<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'ApiLog.php');

class ApiLogController extends ReportController {

    public $searchFields = "`api_log`.`header`, `api_log`.`request_body`, `api_log`.`response`, `api_log`.`url`";
    protected static $APITYPE = array(API.'auth/token'=>'Auth Logs',
                            API.'event/dispenser/scan'=>'Scan Logs',
                            API.'event/sanitization'=>'Sanitization Logs',
                            API.'device/update'=>'Update Logs',
                            API.'event/dispenser/signOfLife'=>'SignOfLife Logs',
                            API.'device/updateFirmwareVersion'=>'Update Firmware Version Logs',
                            API.'device/updateSSID'=>'Update SSID Logs',
                            API.'device/configuration'=>'Configuration Logs',
                            API.'device/resetConsumable'=>'Reset Consumable Logs');
    public function getModel() {
        return "ApiLog";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT api_log.id, dispenser.name AS dispenser_id, api_log.url, api_log.header, api_log.request_body,";
        $sql .= " api_log.response_code, api_log.response, api_log.battery_level, api_log.requested_at, api_log.event_time";
        $sql .= " FROM api_log";
        $sql .= " LEFT JOIN dispenser ON dispenser.id=api_log.dispenser_id";
        $sql .= " WHERE dispenser.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'dispenserId' => array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'requestedAt' => array('Label'=>'Date', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'requested_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'eventTime' => array('Label'=>'Event Time', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'event_time', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'url' => array('Label'=>'URL', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'url', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'header' => array('Label'=>'Header', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'header', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'requestBody' => array('Label'=>'Request Body', 'Style'=>TEXTFIELD, 'dbFieldName'=>'request_body', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'responseCode' => array('Label'=>'Response Code', 'Style'=>TEXTFIELD, 'dbFieldName'=>'response_code', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'response' => array('Label'=>'Response', 'Style'=>TEXTFIELD, 'dbFieldName'=>'response', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'batteryLevel' => array('Label'=>'Battery Level', 'Style'=>TEXTFIELD, 'dbFieldName'=>'battery_level', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Api Log',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>2,
            'orderByColumn'=>'event_time',
            'order'=>'desc'
        );
    }

    public function getTopFilters() {
        return array(
            'dispenser_id'=>array('Label'=>'Dispenser', 'Required'=>REQUIRED, 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id')),
            'requested_at'=>array('Label'=>'Date', 'Style'=>DATEFILTER),
            'event_time'=>array('Label'=>'Event Time', 'Style'=>DATEFILTER),
            'url'=>array('Label'=>'Log Type', 'Style'=>OPTIONS, 'data'=>ApiLogController::$APITYPE, 'Multiple'=>true)
        );
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        if ($this->ajax) {
            $dbcolumns = $this->getDbFields();
            //include VIEW.'jsonDataList.php';
            include VIEW.'jsonDataListBatteryHistoryReport.php';
        } else {
            $apiLogPath = FILES."api_logs/";
            chdir($apiLogPath);
            array_multisort(array_map('filemtime', ($files = glob("*.csv"))), SORT_DESC, $files);
            include VIEW.'listViewAPILog.php';
        }
    }
}
?>
