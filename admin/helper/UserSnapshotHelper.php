<?php
require_once (HELPER.'BaseHelper.php');
require_once (DB_MODEL.'DispenserActivityAggregates.php');
require_once (DB_MODEL.'DispenserTagActivity.php');

class UserSnapshotHelper extends BaseHelper {

    public function __construct() {}

    public function getStartEndDate($duration) {
        if ($duration == 'Monthly') {
            return date("Y-m-d", strtotime("-1 months")).' - '.date("Y-m-d", strtotime("+1 days"));
        } else if ($duration == 'BiWeekly') {
            return date("Y-m-d", strtotime("-15 days")).' - '.date("Y-m-d", strtotime("+1 days"));
        } else if ($duration == 'Weekly') {
            return date("Y-m-d", strtotime("-7 days")).' - '.date("Y-m-d", strtotime("+1 days"));
        } else if ($duration == 'Daily') {
            return date("Y-m-d").' - '.date("Y-m-d", strtotime("+1 days"));
        }
        return array();
    }

    public function getDispenseEventsByDepartment($dateRange, $userIdsList) {
        list($startDate, $endDate) = explode(" - ", $dateRange);
        return DispenserTagActivity::getDispenseEventsByDepartment(implode(',', $_SESSION['organizationIdList']), $userIdsList, $startDate, $endDate);
    }

    public function getMissedOpportunitiesByDepartment($dateRange, $userIdsList, $organizationIdList=null, $departmentIdList=null) {
        if (empty($organizationIdList)) {
            $organizationIdList = $_SESSION['organizationIdList'];
        }
        list($startDate, $endDate) = explode(" - ", $dateRange);
        return DispenserTagActivity::getMissedOpportunitiesByDepartment(implode(',', $organizationIdList), $userIdsList, $startDate, $endDate, $departmentIdList);
    }

    public function getMonthToDateCompliance($userIdsList) {
        return DispenserTagActivity::getMonthToDateCompliance(implode(',', $_SESSION['organizationIdList']), null, $userIdsList);
    }

    public function getMonthlyMissedOpportunitiesCount($userIdsList) {
        return DispenserTagActivity::getMonthlyMissedOpportunitiesCount(implode(',', $_SESSION['organizationIdList']), $userIdsList);
    }

    public function getMonthlySanitizationCount($userIdsList) {
        return DispenserTagActivity::getMonthlySanitizationCount(implode(',', $_SESSION['organizationIdList']), $userIdsList);
    }
}
