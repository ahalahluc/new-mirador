<?php
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'Organization.php');
require_once (CONTROLLER.'DashboardController.php');
require_once (HELPER.'UserSnapshotHelper.php');

class StaffController extends BaseController {

    public function __construct() {}

    public function getColumnSpecs() {
        return array();
    }

    public function getModel() {
        return null;
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $dashboardController = new DashboardController();
        $userSnapshotHelper = new UserSnapshotHelper();
        $dateRange = $userSnapshotHelper->getStartEndDate('Monthly');
        $organizationId = (!empty($params['organizationId']))?$params['organizationId']:$_SESSION['organizationId'];
        $dateRange = "";
        $departmentId = null;
        $departmentIdList = array();
        if (!empty($params['departmentId'])) {
            $departmentId = $params['departmentId'];
            $departmentIdList = array($departmentId);
        }
        if (isset($params['dateFilter']) && $params['dateFilter']) {
            $dateRange = gmdate('Y-m-d', strtotime("-1 month")).' - '.gmdate('Y-m-d');
        }

        if ($ajax) {
            $monthlyMissedOpportunities = $dashboardController->getMonthlyMissedOpportunities('Monthly', array($organizationId), $departmentIdList);
            $totalEventsByUsers = $dashboardController->getTotalEventsByUsers('Month', array($organizationId), $departmentIdList);
            $missedOpportunitiesBreakupByDepartment = $userSnapshotHelper->getMissedOpportunitiesByDepartment($dateRange, null, array($organizationId), $departmentIdList);
            $response['totalMissedOpportunities'] = $monthlyMissedOpportunities;
            $response['totalEventsByUsers'] = $totalEventsByUsers;
            $response['missedOpportunitiesBreakupByDepartment'] = $missedOpportunitiesBreakupByDepartment;
            $response['staffPerformance'] = array($organizationId, $departmentId, $dateRange);
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            include VIEW.'staffDashBoardView.php';
        }
    }

    public function getMonthToDateCompliance() {
        return DispenserTagActivity::getMonthToDateCompliance(implode(',', $_SESSION['organizationIdList']));
    }

    public function getWeeklyUnresponsiveUsersCount() {
        return User::getWeeklyUnresponsiveUsersCount(implode(',', $_SESSION['organizationIdList']));
    }

    public function getActiveUsersCount() {
        return User::getActiveUsersCount(implode(',', $_SESSION['organizationIdList']));
    }
}
