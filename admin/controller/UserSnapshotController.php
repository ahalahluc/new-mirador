<?php
require_once CONTROLLER.'DashboardController.php';
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'TagHistory.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'UserType.php');
require_once (HELPER.'UserSnapshotHelper.php');
require_once (ADMIN_UTIL.'RenderUtil.php');

class UserSnapshotController extends BaseController {

    public function __construct() {}

    public function getColumnSpecs() {
        return array();
    }

    public function getModel() {
        return null;
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $userSnapshotHelper = new UserSnapshotHelper();
        $dashboardController = new DashboardController();
        $userId = '';
        if (!empty($params['userId'])) {
            $userId = $params['userId'];
        }
        $userIdsList = array($userId);
        $duration = 'Monthly';
        if (!empty($params['duration'])) {
            $duration = $params['duration'];
        }
        $dateRange = $dashboardController->getStartEndDate($duration);

        $response = array('lastLogin'=>'', 'lastDispenserUsed'=>'', 'lastDispenseEvent'=>'', 'complianceAverageMTD'=>0, 'sanitizationCount'=>0, 'compliantEventsCount'=>0,
            'missedOpportunitiesCount'=>0, 'complianceTrendData'=>'', 'dispenseEventsByDepartment'=>'', 'missedOpportunitiesVSSanitizationChart'=>'');

        if ($ajax) {
            if (!empty($userId)) {
                $response['lastLogin'] = User::getUserLastLogin($userId);
                $response['lastDispenserUsed'] = DispenserTagActivity::getLastDispenserUsedByUser($userId);
                $response['lastDispenseEvent'] = DispenserTagActivity::getLastDispenseEvent(implode(',', $_SESSION['organizationIdList']), $userIdsList);
                $response['complianceAverageMTD'] = $userSnapshotHelper->getMonthToDateCompliance($userIdsList);
                $response['sanitizationCount'] = $userSnapshotHelper->getSanitizationCount($userIdsList, 'Month');
                $response['compliantEventsCount'] = $userSnapshotHelper->getCompliantEventsCount('30days', $userIdsList);
                $response['missedOpportunitiesCount'] = $userSnapshotHelper->getMonthlyMissedOpportunitiesCount(implode(',', $_SESSION['organizationIdList']), $userIdsList);
                $userData = User::get($userId);
                $functionName = 'get'.$duration.'Agreegates';
                $response['complianceTrendData'] = $userSnapshotHelper->getUserVSOrganizationComplianceTrendData($functionName, $duration, $_SESSION['organizationIdList'], array($userId), array(), $userData->userTypeId);
                $response['dispenseEventsByDepartment'] = $dashboardController->getDispenseEventsByDepartment($duration, $userIdsList);
                $response['missedOpportunitiesVSSanitizationChart'] = $dashboardController->getMissedOpportunitiesVSSanitizationGraphData($duration, $userIdsList);
            }

            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            if ($this->getUserRole() == 6) {
                $compliancePercentage = $userSnapshotHelper->getMonthToDateCompliance($userIdsList);
                $sanitizationCount = $userSnapshotHelper->getSanitizationCount($userIdsList, 'Month');
                $missedOpportunitiesCount = $userSnapshotHelper->getMonthlyMissedOpportunitiesCount(implode(',', $_SESSION['organizationIdList']), $userIdsList);
                $complianceTrendData = $userSnapshotHelper->getUserVSOrganizationComplianceTrendData('getMonthlyAgreegates', $duration, $_SESSION['organizationIdList'], array($userId), $userIdsList);
                include VIEW.'snapshotDashBoardView.php';
            } else {
                /*$complianceAverageMTD = $userSnapshotHelper->getMonthToDateCompliance($userIdsList);
                $compliantEventsCount = $userSnapshotHelper->getCompliantEventsCount('30days', $userIdsList);
                $sanitizationCount = $userSnapshotHelper->getSanitizationCount($userIdsList, 'Month');
                $missedOpportunitiesCount = $userSnapshotHelper->getMonthlyMissedOpportunitiesCount(implode(',', $_SESSION['organizationIdList']), $userIdsList);*/
                $complianceAverageMTD = $compliantEventsCount = $sanitizationCount = $missedOpportunitiesCount = 0;
                include VIEW.'userSnapshotDashBoardView.php';
            }
        }
    }
}
