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
        $criticalRefileAlerts = $this->getCriticalRefileAlertsGraphData((!empty($params['organizationId'])?$params['organizationId']:$this->getOrganizationId()));
        if ($ajax) {
            $response['criticalRefileAlerts'] = $criticalRefileAlerts;
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            $subOrganizationlist = Organization::getSubOrganizationList($this->getOrganizationId());
            include VIEW.'dispensersDashBoardView.php';
        }
    }

    public function getActiveDeviceCount() {
        return Dispenser::getDeviceCountByStatus(implode(',', $_SESSION['organizationIdList']), 'Approved');
    }

    public function getCriticalRefileAlertsGraphData($organizationId) {
        return Dispenser::getCriticalLiquidCountByDepartment($organizationId, 'critical_liquid_threshold');
    }
}
