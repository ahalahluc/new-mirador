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

            $dateRangeArr = array();
            if (!empty($totalSanitizationCount['date'])) {
                $dateRangeArr = $totalSanitizationCount['date'];
            } else if (!empty($taggedSanitizationChart['date'])) {
                $dateRangeArr = $taggedSanitizationChart['date'];
            } else if (!empty($unTaggedSanitizationChart['date'])) {
                $dateRangeArr = $unTaggedSanitizationChart['date'];
            }
            $totalDispenseEvents = (!empty($totalSanitizationCount['sanitizations']['Dispense Events']))?$totalSanitizationCount['sanitizations']['Dispense Events']:array();
            $taggedDispenseEvents = (!empty($taggedSanitizationChart['sanitizations']['Tagged Dispense Events']))?$taggedSanitizationChart['sanitizations']['Tagged Dispense Events']:array();
            $untaggedDispenseEvents = (!empty($unTaggedSanitizationChart['sanitizations']['Untagged Dispense Events']))?$unTaggedSanitizationChart['sanitizations']['Untagged Dispense Events']:array();
            $taggedVSuntaggedSanitizationChart = array();
            if (!empty($dateRangeArr)) {
                $taggedVSuntaggedSanitizationChart = array('date'=>$dateRangeArr,
                                                'sanitizations'=>array('Dispense Events'=>$totalDispenseEvents, 'Tagged Dispense Events'=>$taggedDispenseEvents, 'Untagged Dispense Events'=>$untaggedDispenseEvents));
            }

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
