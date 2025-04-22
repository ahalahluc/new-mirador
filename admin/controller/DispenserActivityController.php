<?php
require_once (HELPER.'DispenserRollupHelper.php');
include_once CONTROLLER.'DashboardController.php';

class DispenserActivityController extends BaseController {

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
        $organizationId = null;
        $organizationIdsList = $_SESSION['organizationIdList'];
        if (!empty($params['organizationId'])) {
            $organizationId = $params['organizationId'];
            $organizationIdsList = array($organizationId);
        }
        if ($ajax) {
            $unTaggedSanitizationChart = $dashboardController->getMonthlySanitizations('Monthly', $organizationIdsList, 'untagged');
            $includeTaggedEvents = false;
            if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) {
                $totalSanitizationCount = $dashboardController->getMonthlySanitizations('Monthly', $organizationIdsList);
                $taggedSanitizationChart = $dashboardController->getMonthlySanitizations('Monthly', $organizationIdsList, 'tagged');
                $includeTaggedEvents = true;
            } else {
                $totalSanitizationCount = $unTaggedSanitizationChart;
                if (!empty($totalSanitizationCount['sanitizations']) && !empty($totalSanitizationCount['sanitizations']['Untagged Dispense Events'])) {
                    $totalSanitizationCount['sanitizations']['Dispense Events'] = $totalSanitizationCount['sanitizations']['Untagged Dispense Events'];
                }
            }

            $sanitizationsByDispenser = $dispenserRollupHelper->getSanitizationsByDispenser('Month', $organizationIdsList, $includeTaggedEvents);
            $lastMonthTaggedUntaggedDispenseEvents = $dispenserRollupHelper->getLastMonthTaggedUntaggedDispenseEvents('Month', $organizationIdsList, $includeTaggedEvents);
            $taggedUntaggedSanitizationsByDispenserGroup = $dispenserRollupHelper->getTaggedUntaggedSanitizationsByDispenserGroup('Month', $organizationIdsList, $includeTaggedEvents);
            $taggedUntaggedSanitizationsByDepartment = $dispenserRollupHelper->getTaggedUntaggedSanitizationsByDepartment('Month', $organizationIdsList, $includeTaggedEvents);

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
                if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) {
                    $taggedVSuntaggedSanitizationChart = array('date'=>$dateRangeArr,
                                                'sanitizations'=>array('Dispense Events'=>$totalDispenseEvents, 'Tagged Dispense Events'=>$taggedDispenseEvents, 'Untagged Dispense Events'=>$untaggedDispenseEvents));
                } else {
                    $taggedVSuntaggedSanitizationChart = array('date'=>$dateRangeArr,
                                                'sanitizations'=>array('Dispense Events'=>$totalDispenseEvents, 'Untagged Dispense Events'=>$untaggedDispenseEvents));
                }
            }

            $response['sanitizationCountChart'] = $taggedVSuntaggedSanitizationChart;
            $response['dispenseEventsByType'] = $dashboardController->getDispenseEventsByType('getMonthlyDispenseEventsByType', 'Monthly', $organizationIdsList);
            $response['sanitizationsByDispenser'] = $sanitizationsByDispenser;
            //$response['taggedSanitizationChart'] = $taggedSanitizationChart;
            //$response['unTaggedSanitizationChart'] = $unTaggedSanitizationChart;
            $response['monthDispenseCountChart'] = $lastMonthTaggedUntaggedDispenseEvents;
            $response['taggedUntaggedSanitizationsByDispenserGroup'] = $taggedUntaggedSanitizationsByDispenserGroup;
            $response['taggedUntaggedSanitizationsByDepartment'] = $taggedUntaggedSanitizationsByDepartment;
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            include VIEW.'dispenserActivityDashBoardView.php';
        }
    }
}
