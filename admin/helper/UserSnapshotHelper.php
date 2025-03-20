<?php
require_once (HELPER.'BaseHelper.php');
require_once (DB_MODEL.'DispenserActivityAggregates.php');
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'TagHistory.php');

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
        } else if ($duration == '30days') {
            return array('startDate'=>date("Y-m-d", strtotime("-30 days")), 'endDate'=>date("Y-m-d"));
        }
        return array();
    }

    public function getMissedOpportunitiesByDepartment($dateRange, $userIdsList, $organizationIdList=null, $departmentIdList=null) {
        if (empty($organizationIdList)) {
            $organizationIdList = $_SESSION['organizationIdList'];
        }
        list($startDate, $endDate) = explode(" - ", $dateRange);
        return TagHistory::getMissedOpportunitiesByDepartment(implode(',', $organizationIdList), $userIdsList, $startDate, $endDate, $departmentIdList);
    }

    public function getMonthlySanitizationCount($userIdsList) {
        $startEndDate = $this->getStartEndDate('30days');
        return TagHistory::getMonthlySanitizationCount($startEndDate['startDate'], $startEndDate['endDate'], implode(',', $_SESSION['organizationIdList']), $userIdsList);
    }
}
