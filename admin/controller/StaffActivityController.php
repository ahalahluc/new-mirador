<?php
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'TagHistory.php');
require_once (HELPER.'BaseHelper.php');
include_once CONTROLLER.'DashboardController.php';

class StaffActivityController extends BaseController {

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
        $organizationId = null;
        $dispenserGroupId = null;
        $organizationIdsList = $_SESSION['organizationIdList'];
        $dispenserGroupIdsList = array();
        if (!empty($params['organizationId'])) {
            $organizationId = $params['organizationId'];
            $organizationIdsList = array($organizationId);
        }
        if (!empty($params['dispenserGroupId'])) {
            $dispenserGroupId = $params['dispenserGroupId'];
            $dispenserGroupIdsList = array($dispenserGroupId);
        }
        if ($ajax) {
            if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) {
                $response['missedOpportunitiesVSSanitizationChart'] = $dashboardController->getMissedOpportunitiesVSSanitizationGraphData('Monthly', null, $organizationIdsList, $dispenserGroupIdsList);
                $response['complianceTrend'] = $baseHelper->getComplianceTrendData('getMonthlyAgreegates', 'Monthly', $organizationIdsList);
                $response['sanitizationsByDispenserGroup'] = $dashboardController->getSanitizationsByDispenserGroup('Month', $organizationIdsList);
            }
            //$response['activeTagsWithNoUser'] = $dashboardController->getTotalEventsByTags('Week', $organizationIdsList, $dispenserGroupIdsList, false);

            $totalSanitizationCount = $dashboardController->getMonthlySanitizations('Monthly', $organizationIdsList, null, $dispenserGroupIdsList);
            $taggedSanitizationChart = $dashboardController->getMonthlySanitizations('Monthly', $organizationIdsList, 'tagged', $dispenserGroupIdsList);
            $unTaggedSanitizationChart = $dashboardController->getMonthlySanitizations('Monthly', $organizationIdsList, 'untagged', $dispenserGroupIdsList);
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
            $response['totalEventsByUserTypes'] = $dashboardController->getTotalEventsByUserTypes('Month', $organizationIdsList, $dispenserGroupIdsList);
            $response['totalEventsByUsers'] = $dashboardController->getTotalEventsByUsers('Month', $organizationIdsList, null, $dispenserGroupIdsList);
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) {
                $complianceAverageMTD = $baseHelper->getMonthToDateCompliance();
                $sanitizationCount = $baseHelper->getCompliantEventsCount('30days');
                $missedOpportunitiesCount = $baseHelper->getMonthlyMissedOpportunitiesCount(implode(',', $_SESSION['organizationIdList']), null);
            }
            include VIEW.'staffActivityDashBoardView.php';
        }
    }
}
