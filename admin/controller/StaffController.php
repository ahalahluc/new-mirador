<?php
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'TagHistory.php');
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
        $organizationId = (!empty($params['organizationId']))?array($params['organizationId']):$_SESSION['organizationIdList'];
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
            $monthlyMissedOpportunities = $dashboardController->getMonthlyMissedOpportunities('Monthly', $organizationId, $departmentIdList);
            $totalEventsByUsers = $dashboardController->getTotalEventsByUsers('Month', $organizationId, $departmentIdList);
            $missedOpportunitiesBreakupByDepartment = $userSnapshotHelper->getMissedOpportunitiesByDepartment($dateRange, null, $organizationId, $departmentIdList);
            $response['totalMissedOpportunities'] = $monthlyMissedOpportunities;
            $response['totalEventsByUsers'] = $totalEventsByUsers;
            $response['missedOpportunitiesBreakupByDepartment'] = $missedOpportunitiesBreakupByDepartment;
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            //$deptOrgId = $organizationId;
            $deptOrgId = (!empty($params['organizationId']))?$params['organizationId']:'';
            if (!empty($_COOKIE['staffDashboardOrgId'])) {
                $deptOrgId = $_COOKIE['staffDashboardOrgId'];
            }
            if (!empty($deptOrgId)) {
                $departmentList = RenderUtil::getOptionData(BaseController::$DEPARMENTSQL." AND organization_id=".$deptOrgId);
            }
            include VIEW.'staffDashBoardView.php';
        }
    }

    public function getWeeklyUnresponsiveUsersCount() {
        return User::getWeeklyUnresponsiveUsersCount(implode(',', $_SESSION['organizationIdList']));
    }

    public function getActiveUsersCount() {
        $userRole = $this->getUserRole();
        $userRoleIds = BaseController::$ROLEPERMISSIONARRAY[$userRole];
        return User::getActiveUsersCount(implode(',', $_SESSION['organizationIdList']), $userRoleIds);
    }
}
