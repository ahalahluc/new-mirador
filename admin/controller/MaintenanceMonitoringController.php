<?php
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'Dispenser.php');


class MaintenanceMonitoringController extends BaseController {

    public function __construct() {}

    public function getColumnSpecs() {
        return array();
    }

    public function getModel() {
        return null;
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        if ($ajax) {
            $response = array('criticalRefileAlerts'=>'', 'criticalBatteryAlerts'=>'', 'lowRefileAlerts'=>'', 'lowBatteryAlerts'=>'', 'maintenanceDepartmentAlerts'=>'');
            if (!empty($params['organizationId'])) {
                $response['criticalRefileAlerts'] = $this->getCriticalRefileAlertsGraphData((!empty($params['organizationId'])?$params['organizationId']:$this->getOrganizationId()), 'critical_liquid_threshold');
                $response['criticalBatteryAlerts'] = $this->getCriticalBatteryAlertsGraphData((!empty($params['organizationId'])?$params['organizationId']:$this->getOrganizationId()), 0);
                $response['lowRefileAlerts'] = $this->getCriticalRefileAlertsGraphData((!empty($params['organizationId'])?$params['organizationId']:$this->getOrganizationId()), 'low_liquid_threshold');
                $response['lowBatteryAlerts'] = $this->getCriticalBatteryAlertsGraphData((!empty($params['organizationId'])?$params['organizationId']:$this->getOrganizationId()), 1);
                $response['maintenanceDepartmentAlerts'] = $this->getDispenserMaintenanceByDepartmentData((!empty($params['organizationId'])?$params['organizationId']:$this->getOrganizationId()));
            }
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            $organizationId = $this->getOrganizationId();
            include VIEW.'maintenanceMonitoringDashBoardView.php';
        }
    }

    public function getActiveDeviceCount() {
        return Dispenser::getActiveDeviceCount(implode(',', $_SESSION['organizationIdList']));
    }

    public function getCriticalRefileAlertsGraphData($organizationId, $thresholdLevel) {
        return Dispenser::getCriticalLiquidCountByDepartment($organizationId, $thresholdLevel);
    }

    public function getCriticalBatteryAlertsGraphData($organizationId, $batteryLevel=0) {
        return Dispenser::getCriticalBatteryCountByDepartment($organizationId, $batteryLevel);
    }

    public function getDispenserMaintenanceByDepartmentData($organizationId) {
        return Dispenser::getDispenserMaintenanceByDepartmentData($organizationId);
    }
}
