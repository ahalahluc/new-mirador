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
        $dispenserId = null;
        if (!empty($params['dispenserId'])) {
            $dispenserId = $params['dispenserId'];
        }
        if ($ajax) {
            $response = array('batteryHistoryData'=>'', 'dispenserBatteryHistory'=>'');
            if (!empty($params['dispenserId'])) {
                $response['batteryHistoryData'] = $dashboardController->getBatteryHistoryData($dispenserId);
                $response['dispenserBatteryHistory'] = array($dispenserId);
            }
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            include VIEW.'batteryHistoryDashBoardView.php';
        }
    }
}
