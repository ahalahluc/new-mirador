<?php
require_once (HELPER.'BaseHelper.php');
include_once CONTROLLER.'DashboardController.php';

class BatteryHistoryController extends BaseController {

    public function __construct() {}

    public function getColumnSpecs() {
        return array();
    }

    public function getModel() {
        return null;
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $dashboardController = new DashboardController();
        if ($ajax) {
            $response['batteryHistoryData'] = $dashboardController->getBatteryHistoryData($params['dispenserId']);
            $response['batteryHistoryData']['batteryConfiguration'] = array();
            if (!empty($params['dispenserId'])) {
                $dispenserModel = DispenserModel::getDispenserModelByDispenserId($params['dispenserId']);
                $response['batteryHistoryData']['batteryConfiguration'] = array($dispenserModel->lowBatteryThreshold, $dispenserModel->criticalBatteryThreshold);
            }
            $response['dispenserBatteryHistory'] = array($params['dispenserId']);
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            include VIEW.'batteryHistoryDashBoardView.php';
        }
    }
}
