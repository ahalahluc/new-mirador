<?php
require_once (HELPER.'DispenserRollupHelper.php');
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
        $dispenserRollupHelper = new DispenserRollupHelper();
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
        if ($ajax) {
            $totalSanitizationCount = $dashboardController->getMonthlySanitizations('Monthly', $organizationIdsList);
            $taggedSanitizationChart = $dashboardController->getMonthlySanitizations('Monthly', $organizationIdsList, 'tagged');
            $unTaggedSanitizationChart = $dashboardController->getMonthlySanitizations('Monthly', $organizationIdsList, 'untagged');
            $sanitizationsByDispenser = $dispenserRollupHelper->getSanitizationsByDispenser('Month', $organizationIdsList);
            $lastMonthTaggedUntaggedDispenseEvents = $dispenserRollupHelper->getLastMonthTaggedUntaggedDispenseEvents('Month', $organizationIdsList);
            $taggedUntaggedSanitizationsByDispenserGroup = $dispenserRollupHelper->getTaggedUntaggedSanitizationsByDispenserGroup('Month', $organizationIdsList);
            $taggedUntaggedSanitizationsByDepartment = $dispenserRollupHelper->getTaggedUntaggedSanitizationsByDepartment('Month', $organizationIdsList);

            $taggedVSuntaggedSanitizationChart = array('date'=>$totalSanitizationCount['date'],
                                                'sanitizations'=>array('Dispense Events'=>$totalSanitizationCount['sanitizations']['Dispense Events'],
                                                                    'Tagged Dispense Events'=>$taggedSanitizationChart['sanitizations']['Tagged Dispense Events'],
                                                                    'Untagged Dispense Events'=>$unTaggedSanitizationChart['sanitizations']['Untagged Dispense Events']));

            $response['sanitizationCountChart'] = $taggedVSuntaggedSanitizationChart;
            $response['sanitizationsByDispenser'] = $sanitizationsByDispenser;
            $response['taggedSanitizationChart'] = $taggedSanitizationChart;
            $response['unTaggedSanitizationChart'] = $unTaggedSanitizationChart;
            $response['monthDispenseCountChart'] = $lastMonthTaggedUntaggedDispenseEvents;
            $response['taggedUntaggedSanitizationsByDispenserGroup'] = $taggedUntaggedSanitizationsByDispenserGroup;
            $response['taggedUntaggedSanitizationsByDepartment'] = $taggedUntaggedSanitizationsByDepartment;
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            include VIEW.'dispenserRollupDashBoardView.php';
        }
    }
}
