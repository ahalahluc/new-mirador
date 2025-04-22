<?php
class BaseHelper {

    public function __construct() {}

    private function getStartEndDate($duration) {
        if ($duration == 'Monthly') {
            return array('startDate'=>date("Y-m-01", strtotime("-11 months")), 'endDate'=>date("Y-m-t"));
        } else if ($duration == 'Month') {
            return array('startDate'=>date("Y-m-d", strtotime("-1 months")), 'endDate'=>date("Y-m-d"));
        } else if ($duration == 'BiWeekly') {
            return array('startDate'=>date("Y-m-d", strtotime("-19 weeks")), 'endDate'=>date("Y-m-d"));
        } else if ($duration == 'Weekly') {
            return array('startDate'=>date("Y-m-d", strtotime("-9 weeks")), 'endDate'=>date("Y-m-d"));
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
                $response[$keys[1]][$inc] = 0;
                if (!empty($keys[2])) {
                    $response[$keys[2]][$inc] = 0;
                }
            } else if (!empty($responseData[$keys[0]])) {
                $key = array_search ($monthYear, $responseData[$keys[0]]);
                $response[$keys[0]][$inc] = $responseData[$keys[0]][$key];
                $response[$keys[1]][$inc] = $responseData[$keys[1]][$key];
                if (!empty($keys[2])) {
                    $response[$keys[2]][$inc] = $responseData[$keys[2]][$key];
                }
            }
            $inc++;
        }
        $response[$keys[0]] = array_reverse($response[$keys[0]]);
        $response[$keys[1]] = array_reverse($response[$keys[1]]);
        if (!empty($keys[2])) {
            $response[$keys[2]] = array_reverse($response[$keys[2]]);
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
                $response[$keys[1]][$inc] = 0;
                if (!empty($keys[2])) {
                    $response[$keys[2]][$inc] = 0;
                }
            } else if (!empty($responseData[$keys[0]])) {
                $key = array_search ($date, $responseData[$keys[0]]);
                $response[$keys[0]][$inc] = $responseData[$keys[0]][$key];
                $response[$keys[1]][$inc] = $responseData[$keys[1]][$key];
                if (!empty($keys[2])) {
                    $response[$keys[2]][$inc] = $responseData[$keys[2]][$key];
                }
            }
            $dateBeforeWeek = date("Y-m-d", strtotime($date."-1 weeks"));
            if (in_array($dateBeforeWeek, $responseData[$keys[0]])) {
                $key = array_search ($dateBeforeWeek, $responseData[$keys[0]]);
                $response[$keys[1]][$inc] += $responseData[$keys[1]][$key];
                if (!empty($keys[2])) {
                    $response[$keys[2]][$inc] += $responseData[$keys[2]][$key];
                }
            }
            $inc++;
        }
        $response[$keys[0]] = array_reverse($response[$keys[0]]);
        $response[$keys[1]] = array_reverse($response[$keys[1]]);
        if (!empty($keys[2])) {
            $response[$keys[2]] = array_reverse($response[$keys[2]]);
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
                $response[$keys[1]][$inc] = 0;
                if (!empty($keys[2])) {
                    $response[$keys[2]][$inc] = 0;
                }
            } else if (!empty($responseData[$keys[0]])) {
                $key = array_search ($weekEndDate, $responseData[$keys[0]]);
                $response[$keys[0]][$inc] = $responseData[$keys[0]][$key];
                $response[$keys[1]][$inc] = $responseData[$keys[1]][$key];
                if (!empty($keys[2])) {
                    $response[$keys[2]][$inc] = $responseData[$keys[2]][$key];
                }
            }
            $inc++;
        }
        $response[$keys[0]] = array_reverse($response[$keys[0]]);
        $response[$keys[1]] = array_reverse($response[$keys[1]]);
        if (!empty($keys[2])) {
            $response[$keys[2]] = array_reverse($response[$keys[2]]);
        }
        return $response;
    }

    private function fillDailyMissingData($responseData, $startEndDate) {
        $inc = 0;
        $keys = array_keys($responseData);
        for ($date=$startEndDate['endDate']; $date>=$startEndDate['startDate']; $date=date("Y-m-d", strtotime($date."-1 days"))) {
            if (!empty($responseData[$keys[0]]) && !in_array($date, $responseData[$keys[0]])) {
                $response[$keys[0]][$inc] = $date;
                $response[$keys[1]][$inc] = 0;
                if (!empty($keys[2])) {
                    $response[$keys[2]][$inc] = 0;
                }
            } else if (!empty($responseData[$keys[0]])) {
                $key = array_search ($date, $responseData[$keys[0]]);
                $response[$keys[0]][$inc] = $responseData[$keys[0]][$key];
                $response[$keys[1]][$inc] = $responseData[$keys[1]][$key];
                if (!empty($keys[2])) {
                    $response[$keys[2]][$inc] = $responseData[$keys[2]][$key];
                }
            }
            $inc++;
        }
        $response[$keys[0]] = array_reverse($response[$keys[0]]);
        $response[$keys[1]] = array_reverse($response[$keys[1]]);
        if (!empty($keys[2])) {
            $response[$keys[2]] = array_reverse($response[$keys[2]]);
        }
        return $response;
    }

    private function fillMissingData($responseData, $startEndDate, $duration) {
        $response = array();
        $fillFunction = "fill".$duration."MissingData";
        $response = $this->$fillFunction($responseData, $startEndDate);
        return $response;
    }

    public function getComplianceTrendData($functionName, $duration, $organizationIdsList=array(), $userIdsList=array(), $departmentIdList=null) {
        $responseData = array();
        $response = array();
        $startEndDate = $this->getStartEndDate($duration);
        $data = TagHistory::$functionName($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, null, $userIdsList, $departmentIdList);

        if (!empty($data)) {
            if ($duration == 'BiWeekly') {
                $compliceData = $this->fillMissingData($data, $startEndDate, $duration);
                foreach ($compliceData['activityDate'] as $key=>$activityDate) {
                    $responseData['date'][$key] = $activityDate;
                    $responseData['compliance'][$key] = 0;
                    $totalNumber = $compliceData['sanitizations'][$key] + $compliceData['missedOpportunities'][$key];
                    if(!empty($totalNumber)) {
                        $responseData['compliance'][$key] = round(($compliceData['sanitizations'][$key] / ($totalNumber))*100, 2);
                    }
                }
            } else {
                foreach ($data as $row) {
                    $responseData['date'][] = $row->activityDate;
                    $responseData['compliance'][] = $row->compliance;
                }
                $responseData = $this->fillMissingData($responseData, $startEndDate, $duration);
            }
        }
        if (!empty($responseData['date'])) {
            $response['date'] = $responseData['date'];
        }
        if (!empty($responseData['compliance'])) {
            $response['compliance']['Compliance'] = $responseData['compliance'];
        }
        return $response;
    }

    public function getUserVSOrganizationComplianceTrendData($functionName, $duration, $organizationIdsList=array(), $userId=array(), $userIdsList=array(), $userTypeId=null) {
        $responseData = array();
        $response = array();
        $startEndDate = $this->getStartEndDate($duration);

        $userData = TagHistory::$functionName($startEndDate['startDate'], $startEndDate['endDate'], array(), null, $userId);
        if (!empty($userData)) {
            if ($duration == 'BiWeekly') {
                $compliceData = $this->fillMissingData($userData, $startEndDate, $duration);
                foreach ($compliceData['activityDate'] as $key=>$activityDate) {
                    $responseData['date'][$key] = $activityDate;
                    $responseData['compliance'][$key] = 0;
                    $totalNumber = $compliceData['sanitizations'][$key] + $compliceData['missedOpportunities'][$key];
                    if(!empty($totalNumber)) {
                        $responseData['compliance'][$key] = round(($compliceData['sanitizations'][$key] / ($totalNumber))*100, 2);
                    }
                }
            } else {
                foreach ($userData as $row) {
                    $responseData['date'][] = $row->activityDate;
                    $responseData['compliance'][] = $row->compliance;
                }
                $responseData = $this->fillMissingData($responseData, $startEndDate, $duration);
            }
            if (!empty($responseData['date'])) {
                $response['date'] = $responseData['date'];
            }
            if (!empty($responseData['compliance'])) {
                $response['compliance']['User'] = $responseData['compliance'];
            }
        }

        $organizationData = TagHistory::$functionName($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, null, null);
        if (!empty($organizationData)) {
            $responseData = array();
            if ($duration == 'BiWeekly') {
                $compliceData = $this->fillMissingData($organizationData, $startEndDate, $duration);
                foreach ($compliceData['activityDate'] as $key=>$activityDate) {
                    $responseData['date'][$key] = $activityDate;
                    $responseData['compliance'][$key] = 0;
                    $totalNumber = $compliceData['sanitizations'][$key] + $compliceData['missedOpportunities'][$key];
                    if(!empty($totalNumber)) {
                        $responseData['compliance'][$key] = round(($compliceData['sanitizations'][$key] / $totalNumber)*100, 2);
                    }
                }
            } else {
                foreach ($organizationData as $row) {
                    $responseData['date'][] = $row->activityDate;
                    $responseData['compliance'][] = $row->compliance;
                }
                $responseData = $this->fillMissingData($responseData, $startEndDate, $duration);
            }
            if (!empty($responseData['compliance'])) {
                $response['compliance']['Organization'] = $responseData['compliance'];
            }
            if (empty($response['date'])) {
                $response['date'] = $responseData['date'];
            }
        }

        if (!empty($userTypeId)) {
            //$userId = $userIdsList[0];
            $userListIds = $userIdsList;
            if (empty($userListIds)) {
                $userListIds = User::getUserIdsByType($userTypeId, $organizationIdsList);
            }
            unset($userListIds[array_search($userId[0], $userListIds)]);
            $typeData = TagHistory::$functionName($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, null, $userListIds);
            $userType = UserType::get($userTypeId);
            if (!empty($typeData)) {
                $responseData = array();
                if ($duration == 'BiWeekly') {
                    $compliceData = $this->fillMissingData($typeData, $startEndDate, $duration);
                    foreach ($compliceData['activityDate'] as $key=>$activityDate) {
                        $responseData['date'][$key] = $activityDate;
                        $responseData['compliance'][$key] = 0;
                        $totalNumber = $compliceData['sanitizations'][$key] + $compliceData['missedOpportunities'][$key];
                        if(!empty($totalNumber)) {
                            $responseData['compliance'][$key] = round(($compliceData['sanitizations'][$key] / ($totalNumber))*100, 2);
                        }
                    }
                } else {
                    foreach ($typeData as $row) {
                        $responseData['date'][] = $row->activityDate;
                        $responseData['compliance'][] = $row->compliance;
                    }
                    $responseData = $this->fillMissingData($responseData, $startEndDate, $duration);
                }
                if (!empty($responseData['compliance'])) {
                    $response['compliance'][$userType->name] = $responseData['compliance'];
                }
                if (empty($response['date'])) {
                    $response['date'] = $responseData['date'];
                }
            }
        }
        return $response;
    }

    public function getMonthToDateCompliance($userIdsList=null) {
        return TagHistory::getMonthToDateCompliance(implode(',', $_SESSION['organizationIdList']), null, $userIdsList);
    }

    public function getMonthlyMissedOpportunitiesCount($organizationIdsList=null, $userIdsList=null, $duration='30days') {
        $startEndDate = $this->getStartEndDate($duration);
        return TagHistory::getMonthlyMissedOpportunitiesCount($startEndDate['startDate'], $startEndDate['endDate'], $organizationIdsList, $userIdsList);
    }

    public function getCompliantEventsCount($duration, $userIdsList=array()) {
        $startEndDate = $this->getStartEndDate($duration);
        return TagHistory::getCompliantEventsCount(implode(',', $_SESSION['organizationIdList']), $startEndDate['startDate'], $startEndDate['endDate'], $userIdsList);
    }

    public function getTotalEventsCount($duration, $userIdsList) {
        $startEndDate = $this->getStartEndDate($duration);
        return TagHistory::getTotalEventsCount($startEndDate['startDate'], $startEndDate['endDate'], $userIdsList);
    }
}
