<?php
require_once (HELPER.'BaseHelper.php');
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'TagHistory.php');

class DispenserRollupHelper extends BaseHelper {

    public function __construct() {}

    public function getStartEndDate($duration) {
        if ($duration == 'Monthly') {
            return array('startDate'=>date("Y-m-d", strtotime("-1 months")), 'endDate'=>date("Y-m-d", strtotime("+1 days")));
        } else if ($duration == 'Month') {
            return array('startDate'=>date("Y-m-d", strtotime("-1 months")), 'endDate'=>date("Y-m-d"));
        } else if ($duration == 'BiWeekly') {
            return array('startDate'=>date("Y-m-d", strtotime("-15 days")), 'endDate'=>date("Y-m-d", strtotime("+1 days")));
        } else if ($duration == 'Weekly') {
            return array('startDate'=>date("Y-m-d", strtotime("-7 days")), 'endDate'=>date("Y-m-d", strtotime("+1 days")));
        } else if ($duration == 'Daily') {
            return array('startDate'=>date("Y-m-d"), 'endDate'=>date("Y-m-d", strtotime("+1 days")));
        }
        return array();
    }

    public function getSanitizationsByDispenser($duration, $organizationIdsList=array(), $includeTaggedEvents=true) {
        $responseData = array();
        $startEndDate = $this->getStartEndDate($duration);
        $data = DispenserTagActivity::getSanitizationsByDispenser($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, $includeTaggedEvents);
        if (!empty($data)) {
            foreach ($data as $row) {
                if (!empty($row->taggedSanitizations) || !empty($row->untaggedSanitizations)) {
                    $responseData['dispensers'][] = $row->name;
                    if ($includeTaggedEvents) {
                        $responseData['taggedSanitizations'][] = $row->taggedSanitizations;
                    }
                    $responseData['untaggedSanitizations'][] = $row->untaggedSanitizations;
                }
            }
        }
        return $responseData;
    }

    public function getLastMonthTaggedUntaggedDispenseEvents($duration, $organizationIdsList, $includeTaggedEvents=true) {
        $responseData = array();
        $startEndDate = $this->getStartEndDate($duration);
        $dispenseCounts = DispenserTagActivity::getDispenseCount($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, $includeTaggedEvents);
        if (!empty($dispenseCounts['taggedSanitizations'])) {
            $responseData['labels'][] = 'Tagged Dispense Count';
            $responseData['counts'][] = $dispenseCounts['taggedSanitizations'];
        }
        if (!empty($dispenseCounts['untaggedSanitizations'])) {
            $responseData['labels'][] = 'Untagged Dispense Count';
            $responseData['counts'][] = $dispenseCounts['untaggedSanitizations'];
        }
        return $responseData;
    }

    public function getTaggedUntaggedSanitizationsByDispenserGroup($duration, $organizationIdsList=array(), $includeTaggedEvents=true) {
        $responseData = array();
        $startEndDate = $this->getStartEndDate($duration);
        $data = DispenserTagActivity::getTaggedUntaggedSanitizationsByDispenserGroup($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, $includeTaggedEvents);
        if (!empty($data)) {
            foreach ($data as $row) {
                if (!empty($row->taggedSanitizations) || !empty($row->untaggedSanitizations)) {
                    $responseData['dispenserGroups'][] = $row->name;
                    if ($includeTaggedEvents) {
                        $responseData['taggedSanitizations'][] = $row->taggedSanitizations;
                    }
                    $responseData['untaggedSanitizations'][] = $row->untaggedSanitizations;
                }
            }
        }
        return $responseData;
    }

    public function getTaggedUntaggedSanitizationsByDepartment($duration, $organizationIdsList=array(), $includeTaggedEvents=true) {
        $responseData = array();
        $startEndDate = $this->getStartEndDate($duration);
        $data = DispenserTagActivity::getTaggedUntaggedSanitizationsByDepartment($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, $includeTaggedEvents);
        if (!empty($data)) {
            foreach ($data as $row) {
                if (!empty($row->taggedSanitizations) || !empty($row->untaggedSanitizations)) {
                    $responseData['departments'][] = $row->name;
                    if ($includeTaggedEvents) {
                        $responseData['taggedSanitizations'][] = $row->taggedSanitizations;
                    }
                    $responseData['untaggedSanitizations'][] = $row->untaggedSanitizations;
                }
            }
        }
        return $responseData;
    }
}
