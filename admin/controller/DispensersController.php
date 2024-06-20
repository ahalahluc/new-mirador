<?php
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'Dispenser.php');


class DispensersController extends BaseController {

    public function __construct() {}

    public function getColumnSpecs() {
        return array();
    }

    public function getModel() {
        return null;
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        if ($ajax) {
            $response = array('criticalRefileAlerts'=>'', 'criticalBatteryAlerts'=>'', 'maintenanceDepartmentAlerts'=>'');
            if (!empty($params['organizationId'])) {
                $response['criticalRefileAlerts'] = $this->getCriticalRefileAlertsGraphData((!empty($params['organizationId'])?$params['organizationId']:$this->getOrganizationId()));
                $response['criticalBatteryAlerts'] = $this->getCriticalBatteryAlertsGraphData((!empty($params['organizationId'])?$params['organizationId']:$this->getOrganizationId()));
                $response['maintenanceDepartmentAlerts'] = $this->getDispenserMaintenanceByDepartmentData((!empty($params['organizationId'])?$params['organizationId']:$this->getOrganizationId()));
            }
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            $organizationId = $this->getOrganizationId();
            $subOrganizationlist = Organization::getSubOrganizationList($this->getOrganizationId());
            include VIEW.'dispensersDashBoardView.php';
        }
    }

    public function getActiveDeviceCount() {
        return Dispenser::getActiveDeviceCount(implode(',', $_SESSION['organizationIdList']));
    }

    public function getCriticalRefileAlertsGraphData($organizationId) {
        return Dispenser::getCriticalLiquidCountByDepartment($organizationId, 'critical_liquid_threshold');
    }

    public function getCriticalBatteryAlertsGraphData($organizationId) {
        return Dispenser::getCriticalBatteryCountByDepartment($organizationId);
    }

    public function getDispenserMaintenanceByDepartmentData($organizationId) {
        return Dispenser::getDispenserMaintenanceByDepartmentData($organizationId);
    }
}
