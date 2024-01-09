<?php
require_once (HELPER.'BaseHelper.php');
include_once CONTROLLER.'DashboardController.php';

class DispenserRollupController extends BaseController {

    public function __construct() {}

    public function getColumnSpecs() {
        return array();
    }

    public function getModel() {
        return null;
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $dashboardController = new DashboardController();
        $baseHelper = new BaseHelper();
        $dateRange = "";
        $organizationId = null;
        $organizationIdsList = $_SESSION['organizationIdList'];
        if (!empty($params['organizationId'])) {
            $organizationId = $params['organizationId'];
            $organizationIdsList = array($organizationId);
        }
        if (isset($params['dateFilter']) && $params['dateFilter']) {
            $dateRange = gmdate('Y-m-d', strtotime("-1 month")).' - '.gmdate('Y-m-d');
        }
        $totalSanitizationCount = $dashboardController->getMonthlySanitizations('Monthly', $organizationIdsList);
        $sanitizationsByDispenser = $dashboardController->getSanitizationsByDispenser('Month', $organizationIdsList);
        $taggedSanitizationChart = $dashboardController->getMonthlySanitizations('Monthly', $organizationIdsList, 'tagged');
        $unTaggedSanitizationChart = $dashboardController->getMonthlySanitizations('Monthly', $organizationIdsList, 'untagged');
        if ($ajax) {
            $response['totalSanitizationCount'] = $totalSanitizationCount;
            $response['sanitizationsByDispenser'] = $sanitizationsByDispenser;
            $response['taggedSanitizationChart'] = $taggedSanitizationChart;
            $response['unTaggedSanitizationChart'] = $unTaggedSanitizationChart;
            $response['dispenserEventHistory'] = array($organizationId, $dateRange);
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            include VIEW.'dispenserRollupDashBoardView.php';
        }
    }
}
