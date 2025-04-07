<?php
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'DispenserActivityAggregates.php');
require_once (DB_MODEL.'TagHistory.php');
require_once (DB_MODEL.'Dispenser.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'UserType.php');
require_once (DB_MODEL.'DispenserHistory.php');
require_once (DB_MODEL.'DispenserModel.php');
require_once (ADMIN_UTIL.'RenderUtil.php');
require_once (HELPER.'UserSnapshotHelper.php');

class DashboardController extends BaseController {

    public function __construct() {}

    public function getColumnSpecs() {
        return array();
    }

    public function getModel() {
        return null;
    }

    public function getWeeklyUnresponsiveUsersCount() {
        return User::getWeeklyUnresponsiveUsersCount(implode(',', $_SESSION['organizationIdList']));
    }

    public function getOfflineDeviceCount() {
        return Dispenser::getOfflineDeviceCount(implode(',', $_SESSION['organizationIdList']));
    }

    public function getLowBatteryCount() {
        return Dispenser::getLowBatteryCount(implode(',', $_SESSION['organizationIdList']));
    }

    public function getLowLiquidLevel2Count() {
        return Dispenser::getLowLiquidLevelCount(implode(',', $_SESSION['organizationIdList']), 'critical_liquid_threshold');
    }

    public static function getStartEndDate($duration) {
        if ($duration == 'Monthly') {
            return array('startDate'=>date("Y-m-01", strtotime("-11 months")), 'endDate'=>date("Y-m-t"));
        } else if ($duration == 'Month') {
            return array('startDate'=>date("Y-m-d", strtotime("-1 months")), 'endDate'=>date("Y-m-d"));
        } else if ($duration == 'BiWeekly') {
            return array('startDate'=>date("Y-m-d", strtotime("-19 weeks")), 'endDate'=>date("Y-m-d"));
        } else if ($duration == 'Weekly') {
            return array('startDate'=>date("Y-m-d", strtotime("-9 weeks")), 'endDate'=>date("Y-m-d"));
        } else if ($duration == 'Week') {
            return array('startDate'=>date("Y-m-d", strtotime("-7 days")), 'endDate'=>date("Y-m-d"));
        } else if ($duration == 'Daily') {
            return array('startDate'=>date("Y-m-d", strtotime("-9 days")), 'endDate'=>date("Y-m-d"));
        } else if ($duration == '30days') {
            return array('startDate'=>date("Y-m-d", strtotime("-30 days")), 'endDate'=>date("Y-m-d"));
        } else if ($duration == '60days') {
            return array('startDate'=>date("Y-m-d", strtotime("-60 days")), 'endDate'=>date("Y-m-d"));
        } else if ($duration == '90days') {
            return array('startDate'=>date("Y-m-d", strtotime("-90 days")), 'endDate'=>date("Y-m-d"));
        }
        return array();
    }

    private function fillMonthlyMissingData($responseData, $startEndDate) {
        $inc = 0;
        $keys = array_keys($responseData);
        for ($date=date("Y-m-01"); $date>=$startEndDate['startDate']; $date=date("Y-m-d", strtotime($date."-1 months"))) {
            $monthYear = date("M", strtotime($date))." ".date("Y", strtotime($date));
            if (!empty($responseData[$keys[0]]) && !in_array($monthYear, $responseData[$keys[0]])) {
                $response[$keys[0]][$inc] = $monthYear;
                for ($i=1; $i<count($keys); $i++) {
                    $response[$keys[$i]][$inc] = 0;
                }
            } else if (!empty($responseData[$keys[0]])) {
                $key = array_search ($monthYear, $responseData[$keys[0]]);
                $response[$keys[0]][$inc] = $responseData[$keys[0]][$key];
                for ($i=1; $i<count($keys); $i++) {
                    $response[$keys[$i]][$inc] = (!empty($responseData[$keys[$i]][$key]))?$responseData[$keys[$i]][$key]:0;
                }
            }
            $inc++;
        }
        $response[$keys[0]] = array_reverse($response[$keys[0]]);
        for ($i=1; $i<count($keys); $i++) {
            $response[$keys[$i]] = array_reverse($response[$keys[$i]]);
        }
        return $response;
    }

    private function fillBiWeeklyMissingData($responseData, $startEndDate) {
        $inc = 0;
        $keys = array_keys($responseData);
        $startDate = $startEndDate['endDate'];
        if (date('w', strtotime($startDate)) != 0) {
            $startDate = date('Y-m-d', strtotime('next sunday', strtotime($startDate)));
        }
        for ($date=$startDate; $date>=$startEndDate['startDate']; $date=date("Y-m-d", strtotime($date."-2 weeks"))) {
            if (!empty($responseData[$keys[0]]) && !in_array($date, $responseData[$keys[0]])) {
                $response[$keys[0]][$inc] = $date;
                for ($i=1; $i<count($keys); $i++) {
                    $response[$keys[$i]][$inc] = 0;
                }
            } else if (!empty($responseData[$keys[0]])) {
                $key = array_search ($date, $responseData[$keys[0]]);
                $response[$keys[0]][$inc] = $responseData[$keys[0]][$key];
                for ($i=1; $i<count($keys); $i++) {
                    $response[$keys[$i]][$inc] = (!empty($responseData[$keys[$i]][$key]))?$responseData[$keys[$i]][$key]:0;
                }
            }
            $dateBeforeWeek = date("Y-m-d", strtotime($date."-1 weeks"));
            if (in_array($dateBeforeWeek, $responseData[$keys[0]])) {
                $key = array_search ($dateBeforeWeek, $responseData[$keys[0]]);
                for ($i=1; $i<count($keys); $i++) {
                    $response[$keys[$i]][$inc] += (!empty($responseData[$keys[$i]][$key]))?$responseData[$keys[$i]][$key]:0;
                }
            }
            $inc++;
        }
        $response[$keys[0]] = array_reverse($response[$keys[0]]);
        for ($i=1; $i<count($keys); $i++) {
            $response[$keys[$i]] = array_reverse($response[$keys[$i]]);
        }
        return $response;
    }

    private function fillWeeklyMissingData($responseData, $startEndDate) {
        $inc = 0;
        $keys = array_keys($responseData);
        for ($date=$startEndDate['endDate']; $date>=$startEndDate['startDate']; $date=date("Y-m-d", strtotime($date."-1 weeks"))) {
            $weekEndDate = date('Y-m-d', strtotime('next sunday', strtotime($date)));
            if (!empty($responseData[$keys[0]]) && !in_array($weekEndDate, $responseData[$keys[0]])) {
                $response[$keys[0]][$inc] = $weekEndDate;
                for ($i=1; $i<count($keys); $i++) {
                    $response[$keys[$i]][$inc] = 0;
                }
            } else if (!empty($responseData[$keys[0]])) {
                $key = array_search ($weekEndDate, $responseData[$keys[0]]);
                $response[$keys[0]][$inc] = $responseData[$keys[0]][$key];
                for ($i=1; $i<count($keys); $i++) {
                    $response[$keys[$i]][$inc] = $responseData[$keys[$i]][$key];
                }
            }
            $inc++;
        }
        $response[$keys[0]] = array_reverse($response[$keys[0]]);
        for ($i=1; $i<count($keys); $i++) {
            $response[$keys[$i]] = array_reverse($response[$keys[$i]]);
        }
        return $response;
    }

    private function fillDailyMissingData($responseData, $startEndDate) {
        $inc = 0;
        $keys = array_keys($responseData);
        for ($date=$startEndDate['endDate']; $date>=$startEndDate['startDate']; $date=date("Y-m-d", strtotime($date."-1 days"))) {
            if (!empty($responseData[$keys[0]]) && !in_array($date, $responseData[$keys[0]])) {
                $response[$keys[0]][$inc] = $date;
                for ($i=1; $i<count($keys); $i++) {
                    $response[$keys[$i]][$inc] = 0;
                }
            } else if (!empty($responseData[$keys[0]])) {
                $key = array_search ($date, $responseData[$keys[0]]);
                $response[$keys[0]][$inc] = $responseData[$keys[0]][$key];
                for ($i=1; $i<count($keys); $i++) {
                    $response[$keys[$i]][$inc] = $responseData[$keys[$i]][$key];
                }
            }
            $inc++;
        }
        $response[$keys[0]] = array_reverse($response[$keys[0]]);
        for ($i=1; $i<count($keys); $i++) {
            $response[$keys[$i]] = array_reverse($response[$keys[$i]]);
        }
        return $response;
    }

    private function fillMissingData($responseData, $startEndDate, $duration) {
        $response = array();
        $fillFunction = "fill".$duration."MissingData";
        $response = $this->$fillFunction($responseData, $startEndDate);
        return $response;
    }

    public function getComplianceByEntryExitData($functionName, $duration, $organizationIdsList=array(), $userIdsList=array()) {
        $responseData = array();
        $response = array();
        $startEndDate = $this->getStartEndDate($duration);
        $data = TagHistory::$functionName($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, $userIdsList);
        if (!empty($data)) {
            if ($duration == 'BiWeekly') {
                $response['date'] = $data['activityDate'];
                $responseData1 = $this->fillBiWeeklyMissingData($data, $startEndDate);
                foreach ($responseData1['activityDate'] as $key=>$activityDate) {
                    $responseData['date'][$key] = $activityDate;
                    $responseData['roomEntry'][$key] = 0;
                    $responseData['roomExit'][$key] = 0;
                    $entryTotalNumber = $responseData1['roomEntryCompliant'][$key]+$responseData1['roomEntryMissedOpportunity'][$key];
                    $exitTotalNumber = $responseData1['roomExitCompliant'][$key]+$responseData1['roomExitMissedOpportunity'][$key];
                    if (!empty($entryTotalNumber)) {
                        $responseData['roomEntry'][$key] = round(($responseData1['roomEntryCompliant'][$key] / ($entryTotalNumber))*100, 2);
                    }
                    if (!empty($exitTotalNumber)) {
                        $responseData['roomExit'][$key] = round(($responseData1['roomExitCompliant'][$key] / ($exitTotalNumber))*100, 2);
                    }
                }
            } else {
                $response['date'] = $data['activityDate'];
                $response['roomEntry'] = $data['roomEntry'];
                $responseData = $this->fillMissingData($response, $startEndDate, $duration);

                unset($response['roomEntry']);
                $response['roomExit'] = $data['roomExit'];
                $response = $this->fillMissingData($response, $startEndDate, $duration);
                $responseData['roomExit'] = $response['roomExit'];
            }
        }
        $response = array();
        if (!empty($responseData)) {
            $response['date'] = $responseData['date'];
            $response['sanitizations']['Entry'] = $responseData['roomEntry'];
            $response['sanitizations']['Exit'] = $responseData['roomExit'];
        }
        return $response;
    }

    public function getMissedOpportunitiesVSSanitizationGraphData($duration, $userIdsList=null, $organizationIdsList=null, $dispenserGroupIdsList=null, $departmentIdList=null) {
        if (empty($organizationIdsList)) {
            $organizationIdsList = $_SESSION['organizationIdList'];
        }
        $responseData = array();
        $response = array();
        $startEndDate = $this->getStartEndDate($duration);
        $functionName = 'get'.$duration.'SanitizationMissedOpportunities';
        $data = TagHistory::$functionName($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, null, $userIdsList, $dispenserGroupIdsList, $departmentIdList);
        if (!empty($data)) {
            foreach ($data as $row) {
                $responseData['date'][] = $row->activityDate;
                $responseData['sanitizations'][] = $row->sanitizations;
                $responseData['missedOpportunities'][] = $row->missedOpportunities;
            }
            $responseData = $this->fillMissingData($responseData, $startEndDate, $duration);
            if (!empty($responseData)) {
                $response['date'] = $responseData['date'];
                $response['chartData']['Compliant Events'] = $responseData['sanitizations'];
                $response['chartData']['Missed Opportunities'] = $responseData['missedOpportunities'];
            }
        }
        return $response;
    }

    public function getMissedOpportunitiesByUser($duration, $organizationIdsList=array(), $userIdsList=array()) {
        $responseData = array();
        $startEndDate = $this->getStartEndDate($duration);
        $data = TagHistory::getMissedOpportunitiesByUser($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, null, $userIdsList);
        return $data;
    }

    public function getSanitizationsByDispenserGroup($duration, $organizationIdsList=array(), $userIdsList=array()) {
        $responseData = array();
        $startEndDate = $this->getStartEndDate($duration);
        $data = DispenserTagActivity::getSanitizationsByDispenserGroup($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, null, $userIdsList);
        if (!empty($data)) {
            foreach ($data as $row) {
                if (!empty($row->sanitizations)) {
                    $responseData['dispensers'][] = $row->name;
                    $responseData['sanitizations'][] = $row->sanitizations;
                }
            }
        }
        return $responseData;
    }

    public function getDispenseEventsByType($functionName, $duration, $organizationIdsList=array(), $userIdsList=array()) {
        $responseData = array();
        $response = array();
        $startEndDate = $this->getStartEndDate($duration);
        $data = DispenserTagActivity::$functionName($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, $userIdsList);
        if (!empty($data)) {
            $responseData = $this->fillMissingData($data, $startEndDate, $duration);
            if (!empty($responseData)) {
                $response['date'] = $responseData['activityDate'];
                $response['sanitizations']['Sanitizer'] = $responseData['sanitizations'];
                $response['sanitizations']['Soap'] = $responseData['soaps'];
            }
        }
        return $response;
    }

    public function getAllUserType() {
        return UserType::getAll();
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $userSnapshotHelper = new UserSnapshotHelper();
        $response = array();
        $duration = 'Monthly';
        $organizationIdsList = $_SESSION['organizationIdList'];
        $userIdsList = array();

        $dashboardType = "adminUser";
        if (!empty($params['type'])) {
            $dashboardType = $params['type'];
        }
        if (!empty($params['duration'])) {
            $duration = $params['duration'];
        }
        if (!empty($params['organizationId'])) {
            $organizationIdsList = array($params['organizationId']);
        }
        if (!empty($params['userTypeId'])) {
            $userTypeId = $params['userTypeId'];
            $userIdsList = User::getUserIdsByType($userTypeId, $organizationIdsList);
            if (empty($userIdsList)) {
                $userIdsList = array(-1);
            }
        } else if (!empty($params['userIdsList'])) {
            $userIdsList = $params['userIdsList'];
        }

        $complianceTrendFunction = 'get'.$duration.'Agreegates';

        if ($dashboardType == 'adminUser') {
            if ($_SESSION['moduleAccessLevel'] == 4) {
                $response['complianceTrend'] = $userSnapshotHelper->getComplianceTrendData($complianceTrendFunction, $duration, $organizationIdsList, $userIdsList);

                $dispenseEventsByEntryExitChartFunction = 'get'.$duration.'ComplianceByEntryExit';
                $response['dispenseEventsByEntryExitChart'] = $this->getComplianceByEntryExitData($dispenseEventsByEntryExitChartFunction, $duration, $organizationIdsList, $userIdsList);

                $missedOpportunitiesByUser = $this->getMissedOpportunitiesByUser($duration, $organizationIdsList, $userIdsList);
                $missedOpportunitiesByUserHtml = "";
                if (!empty($missedOpportunitiesByUser)) {
                    foreach ($missedOpportunitiesByUser as $row) {
                        $missedOpportunitiesByUserHtml .= $this->getMissedOpportunitiesByUserHtml($row);
                    }
                }
                $response['missedOpportunitiesByUser'] = $missedOpportunitiesByUserHtml;
            }

            $totalSanitizationCount = $this->getSanitizationsCounts($duration, $organizationIdsList, null, null, $userIdsList);
            $taggedSanitizationChart = $this->getSanitizationsCounts($duration, $organizationIdsList, 'tagged', null, $userIdsList);
            $unTaggedSanitizationChart = $this->getSanitizationsCounts($duration, $organizationIdsList, 'untagged', null, $userIdsList);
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
                $taggedVSuntaggedSanitizationChart = array('date'=>$dateRangeArr, 'sanitizations'=>array('Dispense Events'=>$totalDispenseEvents, 'Tagged Dispense Events'=>$taggedDispenseEvents, 'Untagged Dispense Events'=>$untaggedDispenseEvents));
            }
            $response['sanitizationCountChart'] = $taggedVSuntaggedSanitizationChart;

            $dispenseEventsByTypeFunction = 'get'.$duration.'DispenseEventsByType';
            $response['dispenseEventsByType'] = $this->getDispenseEventsByType($dispenseEventsByTypeFunction, $duration, $organizationIdsList, $userIdsList);
        } else if ($dashboardType == 'staffUser') {
            if ($_SESSION['moduleAccessLevel'] == 4) {
                $response['complianceTrend'] = $userSnapshotHelper->getUserVSOrganizationComplianceTrendData($complianceTrendFunction, $duration, $organizationIdsList, $params['userIdsList'], $userIdsList, $params['typeId']);
                $response['missedOpportunitiesVSSanitizationChart'] = $this->getMissedOpportunitiesVSSanitizationGraphData($duration, $userIdsList);
            }

            $response['totalEventTrends'] = $this->getTotalEventsByUserOrganizationType($duration, $organizationIdsList, $params['userIdsList'], $userIdsList, $params['typeId']);
            //$response['dispenseEventsByDepartment'] = $this->getDispenseEventsByDepartment($duration, $userIdsList);
            $response['dispenseEventsByDepartment'] = $this->getDispenseEventsByDept($duration, $params['userIdsList']);
            $response['dispenseEventsByGroup'] = $this->getDispenseEventsByGroup($duration, $params['userIdsList']);
        }

        echo json_encode(array('success'=>1, 'data'=>$response));
    }

    public function getDispenseEventsByDepartment($duration, $userIdsList) {
        $responseData = array();
        $response = array();
        $startEndDate = $this->getStartEndDate($duration);
        $functionName = 'get'.$duration.'DispenseEventsByDepartment';
        $data = TagHistory::$functionName(implode(',', $_SESSION['organizationIdList']), $userIdsList, $startEndDate['startDate'], $startEndDate['endDate']);
        if (!empty($data)) {
            $responseData = $this->fillMissingData($data, $startEndDate, $duration);
            if (!empty($responseData)) {
                $keys = array_keys($responseData);
                $response['date'] = $responseData['activityDate'];
                foreach ($keys as $key) {
                    if ($key != 'activityDate') {
                        $response['deptments'][$key] = $responseData[$key];
                    }
                }
            }
        }
        return $response;
    }

    public function getSanitizationsCounts($duration, $organizationIdsList, $userTagged=null, $dispenserGroupIdsList=null, $userIdsList=null) {
        $responseData = array();
        $response = array();
        $startEndDate = $this->getStartEndDate($duration);
        $functionName = 'get'.$duration.'Sanitizations';
        $data = DispenserTagActivity::$functionName($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, null, $userIdsList, $userTagged, $dispenserGroupIdsList);
        if (!empty($data)) {
            foreach ($data as $row) {
                $responseData['date'][] = $row->activityDate;
                $responseData['sanitizations'][] = $row->sanitizations;
            }
            $responseData = $this->fillMissingData($responseData, $startEndDate, $duration);
        }
        if (!empty($responseData['date'])) {
            $response['date'] = $responseData['date'];
        }
        $labelName = "Dispense Events";
        if (!empty($userTagged)) {
            $labelName = ucfirst($userTagged)." ".$labelName;
        }
        if (!empty($responseData['sanitizations'])) {
            $response['sanitizations'][$labelName] = $responseData['sanitizations'];
        }
        return $response;
    }

    public function getMonthlySanitizations($duration, $organizationIdsList, $userTagged=null, $dispenserGroupIdsList=null) {
        $responseData = array();
        $response = array();
        $startEndDate = $this->getStartEndDate($duration);
        $data = DispenserTagActivity::getMonthlySanitizations($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, null, null, $userTagged, $dispenserGroupIdsList);
        if (!empty($data)) {
            foreach ($data as $row) {
                $responseData['date'][] = $row->activityDate;
                $responseData['sanitizations'][] = $row->sanitizations;
            }
            $responseData = $this->fillMissingData($responseData, $startEndDate, $duration);
        }
        if (!empty($responseData['date'])) {
            $response['date'] = $responseData['date'];
        }
        $labelName = "Dispense Events";
        if (!empty($userTagged)) {
            $labelName = ucfirst($userTagged)." ".$labelName;
        }
        if (!empty($responseData['sanitizations'])) {
            $response['sanitizations'][$labelName] = $responseData['sanitizations'];
        }
        return $response;
    }

    public function getMonthlyMissedOpportunities($duration, $organizationIdList=null, $departmentIdList=null) {
        $responseData = array();
        $response = array();
        $startEndDate = $this->getStartEndDate($duration);
        if (empty($_SESSION['organizationIdList'])) {
            $organizationIdList = $_SESSION['organizationIdList'];
        }
        $data = TagHistory::getMonthlyMissedOpportunities($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdList, $departmentIdList);
        if (!empty($data)) {
            foreach ($data as $row) {
                $responseData['date'][] = $row->activityDate;
                $responseData['missedOpportunities'][] = $row->missedOpportunities;
            }
            $responseData = $this->fillMissingData($responseData, $startEndDate, $duration);
        }
        if (!empty($responseData['date'])) {
            $response['date'] = $responseData['date'];
        }
        if (!empty($responseData['missedOpportunities'])) {
            $response['missedOpportunities']['Missed Opportunities'] = $responseData['missedOpportunities'];
        }
        return $response;
    }

    public function getTotalEventsByUsers($duration, $organizationIdsList, $departmentIdList, $dispenserGroupIdsList=null) {
        $responseData = array();
        $startEndDate = $this->getStartEndDate($duration);
        $data = DispenserTagActivity::getTotalEventsByUsers($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, $departmentIdList, $dispenserGroupIdsList);
        if (!empty($data)) {
            foreach ($data as $row) {
                if (!empty($row->sanitizations)) {
                    $responseData['users'][] = $row->name;
                    $responseData['events'][] = $row->sanitizations;
                }
            }
        }
        return $responseData;
    }

    public function getTotalEventsByUserTypes($duration, $organizationIdsList, $dispenserGroupIdsList) {
        $responseData = array();
        $startEndDate = $this->getStartEndDate($duration);
        $data = DispenserTagActivity::getTotalEventsByUserTypes($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, $dispenserGroupIdsList);
        if (!empty($data)) {
            foreach ($data as $row) {
                if (!empty($row->sanitizations)) {
                    $responseData['userTypes'][] = $row->name;
                    $responseData['events'][] = $row->sanitizations;
                }
            }
        }
        return $responseData;
    }

    public function getTotalEventsByTags($duration, $organizationIdsList, $dispenserGroupIdsList, $assignedTags=false) {
        $html = "";
        $startEndDate = $this->getStartEndDate($duration);
        $data = DispenserTagActivity::getTotalEventsByTags($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, $dispenserGroupIdsList, $assignedTags);
        if (!empty($data)) {
            $lastRecordKey = array_key_last($data);
            foreach ($data as $key=>$row) {
                $paddingBottom = ($key == $lastRecordKey)?'pb-3':'pb-1';
                $html .= $this->getTotalEventsByTagsHtml($row, $paddingBottom);
            }
        }
        return $html;
    }

    public function getMissedOpportunitiesByUserHtml($row) {
        $html = '<tr class="row py-1 card-body-table-row">';
        $html .= '<td class="col-3">'.$row->name.'<br><span class="color-grey" style="font-size: 0.8rem;">'.$row->userType.'</span></td>';
        $html .= '<td class="col-3 m-auto">'.$row->lastDispenseEvent.'</td>';
        $html .= '<td class="text-center col-3 col-md-4 col-xl-3 m-auto">';
        $html .= '<div class="float-left mr-2 col-12 col-sm-6 col-md-5 col-lg-4 col-xl-6 col-xxl-4 p-0" style="text-align: end;">'.$row->compliance.'%</div>';
        $html .= '<div class="progress progress-xs rounded-edges" style="margin-top: 8px;">';
        $html .= '<div class="progress-bar" role="progressbar" aria-valuenow="'.$row->compliance.'" aria-valuemin="0" aria-valuemax="100" style="width: '.$row->compliance.'%">';
        $html .= '</div></div>';
        $html .= '</td>';
        $html .= '<td class="text-center col-3 col-md-2 col-xl-3 m-auto">'.$row->missedOpportunities.'</td>';
        $html .= '</tr>';
        return $html;
    }

    public function getTotalEventsByTagsHtml($row, $paddingBottom) {
        $html = '<tr class="row pt-3 '.$paddingBottom.' card-body-table-row"><td class="col-5">'.$row->name.'</td>';
        $html .= '<td class="col-4">'.$row->organizationName.'</td>';
        $html .= '<td class="col-3 text-center">'.$row->totalEvents.'</td></tr>';
        return $html;
    }

    public function getUntaggedEventsCount($duration, $organizationIdsList) {
        $startEndDate = $this->getStartEndDate($duration);
        return DispenserTagActivity::getUntaggedEventsCount($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList);
    }

    public function getBatteryHistoryData($dispenserId) {
        $response = $responseData = $goodBatteryVoltage = $lowBatteryVoltage = $criticalBatteryVoltage = array();
        $startEndDate = $this->getStartEndDate('30days');
        $data = DispenserHistory::getBatteryHistoryData($dispenserId, $startEndDate);
        $startDateIncluded = $endDateIncluded = true;

        if (!empty($data)) {
            foreach ($data as $row) {
                $responseData['date'][] = $row->activityDate;
                $responseData['batteryVoltage'][] = $row->batteryVoltage;
            }
        }
        if (!empty($responseData['date'])) {
            $response['date'] = $responseData['date'];
            $dateString = implode(",", $responseData['date']);
            if (strpos($dateString, $startEndDate['startDate']) === false) {
                $startDateIncluded = false;
            }
            if (strpos($dateString, $startEndDate['endDate']) === false) {
                $endDateIncluded = false;
            }
        }
        if (!empty($responseData['batteryVoltage'])) {
            $dispenserModel = DispenserModel::getDispenserModelByDispenserId($dispenserId);
            foreach ($responseData['batteryVoltage'] as $key=>$batteryVoltage) {
                if ($batteryVoltage > $dispenserModel->lowBatteryThreshold) {
                    $goodBatteryVoltage[] = array('x'=>$responseData['date'][$key], 'y'=>$batteryVoltage);
                } else if ($batteryVoltage > $dispenserModel->criticalBatteryThreshold) {
                    $lowBatteryVoltage[] = array('x'=>$responseData['date'][$key], 'y'=>$batteryVoltage);
                } else if (!empty($batteryVoltage) && $batteryVoltage <= $dispenserModel->criticalBatteryThreshold) {
                    $criticalBatteryVoltage[] = array('x'=>$responseData['date'][$key], 'y'=>$batteryVoltage);
                } else if (empty($batteryVoltage)) {
                    $criticalBatteryVoltage[] = array('x'=>$responseData['date'][$key]);
                }
            }
            if (!$startDateIncluded) {
                $criticalBatteryVoltage[] = array('x'=>$startEndDate['startDate']);
            }
            if (!$endDateIncluded) {
                $criticalBatteryVoltage[] = array('x'=>$startEndDate['endDate']);
            }
            $response['batteryVoltage']['Good'] = $goodBatteryVoltage;
            $response['batteryVoltage']['Low'] = $lowBatteryVoltage;
            $response['batteryVoltage']['Critical'] = $criticalBatteryVoltage;
        }
        return $response;
    }

    public function getTotalEventsByUserOrganizationType($duration, $organizationIdsList, $userId, $userIdsList, $userTypeId) {
        $totalEventsData = array();
        $userSnapshotHelper = new UserSnapshotHelper();
        unset($userIdsList[array_search($userId[0], $userIdsList)]);
        $userType = UserType::get($userTypeId);
        $startEndDate = $this->getStartEndDate($duration);
        $functionName = "get".$duration."TotalEvents";
        $totalEventsByUserType = array();
        $totalEventsByUser = TagHistory::$functionName($startEndDate['startDate'], $startEndDate['endDate'], null, $userId);
        if (!empty($totalEventsByUser)) {
            $totalEventsByUser = $this->fillMissingData($totalEventsByUser, $startEndDate, $duration);
        }
        $totalEventsByOrganization = TagHistory::$functionName($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, null);
        if (!empty($totalEventsByOrganization)) {
            $totalEventsByOrganization = $this->fillMissingData($totalEventsByOrganization, $startEndDate, $duration);
        }
        if (!empty($userIdsList)) {
            $totalEventsByUserType = TagHistory::$functionName($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, $userIdsList);
            if (!empty($totalEventsByUserType)) {
                $totalEventsByUserType = $this->fillMissingData($totalEventsByUserType, $startEndDate, $duration);
            }
        }

        $dateRangeArr = array();
        if (!empty($totalEventsByUser['date'])) {
            $dateRangeArr = $totalEventsByUser['date'];
        } else if (!empty($totalEventsByOrganization['date'])) {
            $dateRangeArr = $totalEventsByOrganization['date'];
        } else if (!empty($totalEventsByUserType['date'])) {
            $dateRangeArr = $totalEventsByUserType['date'];
        }
        $totalEventsByUserCounts = (!empty($totalEventsByUser['totalEvents']))?$totalEventsByUser['totalEvents']:array();
        $totalEventsByOrganizationCounts = (!empty($totalEventsByOrganization['totalEvents']))?$totalEventsByOrganization['totalEvents']:array();
        $totalEventsByUserTypeCounts = (!empty($totalEventsByUserType['totalEvents']))?$totalEventsByUserType['totalEvents']:array();
        if (!empty($dateRangeArr)) {
            $totalEventsData = array('date'=>$dateRangeArr, 'totalEvents'=>array('User'=>$totalEventsByUserCounts, 'Organization'=>$totalEventsByOrganizationCounts, $userType->name=>$totalEventsByUserTypeCounts));
        }

        return $totalEventsData;
    }

    public function getDispenseEventsByGroup($duration, $userIdsList) {
        $responseData = array();
        $response = array();
        $startEndDate = $this->getStartEndDate($duration);
        return TagHistory::getDispenseEventsByGroup($startEndDate['startDate'], $startEndDate['endDate'], $userIdsList);
    }

    public function getDispenseEventsByDept($duration, $userIdsList) {
        $responseData = array();
        $response = array();
        $startEndDate = $this->getStartEndDate($duration);
        return TagHistory::getDispenseEventsByDept($startEndDate['startDate'], $startEndDate['endDate'], $userIdsList);
    }
}
