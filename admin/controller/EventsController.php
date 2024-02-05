<?php
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (HELPER.'BaseHelper.php');
include_once CONTROLLER.'DashboardController.php';

class EventsController extends BaseController {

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
        $missedOpportunitiesVSSanitizationChart = $dashboardController->getMissedOpportunitiesVSSanitizationGraphData('Monthly', null, $organizationIdsList, $dispenserGroupIdsList);
        $complianceTrendData = $baseHelper->getComplianceTrendData('getMonthlyAgreegates', 'Monthly', $organizationIdsList);
        $sanitizationsByDispenserGroup = $dashboardController->getSanitizationsByDispenserGroup('Month', $organizationIdsList);
        if ($ajax) {
            $response['missedOpportunitiesVSSanitizationChart'] = $missedOpportunitiesVSSanitizationChart;
            $response['complianceTrend'] = $complianceTrendData;
            $response['sanitizationsByDispenserGroup'] = $sanitizationsByDispenserGroup;
            $response['tagHistory'] = array($organizationId, $dispenserGroupId);
            $response['activeTagsWithNoUser'] = $dashboardController->getTotalEventsByTags('Month', $organizationIdsList, $dispenserGroupIdsList, false);
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            $complianceAverageMTD = $this->getMonthToDateCompliance();
            $sanitizationCount = $this->getCompliantEventsCount();
            $missedOpportunitiesCount = $this->getMonthlyMissedOpportunitiesCount();
            include VIEW.'eventsDashBoardView.php';
        }
    }

    public function getMonthToDateCompliance() {
        return DispenserTagActivity::getMonthToDateCompliance(implode(',', $_SESSION['organizationIdList']));
    }

    public function getMonthlyMissedOpportunitiesCount() {
        return DispenserTagActivity::getMonthlyMissedOpportunitiesCount(implode(',', $_SESSION['organizationIdList']));
    }

    public function getCompliantEventsCount() {
        $startDate = gmdate('Y-m-d H:i:s', time() - (60 * 60 * 24 * 30));
        $endDate = gmdate('Y-m-d H:i:s');
        return DispenserTagActivity::getCompliantEventsCount(implode(',', $_SESSION['organizationIdList']), $startDate, $endDate);
    }
}
