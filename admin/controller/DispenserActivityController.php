<?php
require_once (DB_MODEL.'TotalEventsAggregates.php');


class DispenserActivityController extends BaseController {

    public function __construct() {}

    public function getColumnSpecs() {
        return array();
    }

    public function getModel() {
        return null;
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        if ($ajax) {
            $responseData = '';
            if (!empty($params['organizationId'])) {
                $response = TotalEventsAggregates::getTotalEventsAggregatesData($params['organizationId']);
                for ($i=0; $i<12; $i++) {
                    $monthArray[date("m", strtotime("-".$i." months"))] = date("M", strtotime("-".$i." months"));
                }
                if (array_key_exists('total_events', $response)) {
                    foreach ($response['total_events'] as $groupId=>$data) {
                        $dispenserSanitizerGroupTotalData = $dispenserSoapGroupTotalData = array();
                        $dispenserSanitizerGroupTotal = $dispenserSoapGroupTotal = 0;
                        $groupData = "";
                        if (!empty($data['Sanitizer'])) {
                            foreach ($data['Sanitizer'] as $dispenserId=>$dispenserData) {
                                $dispenserRowTotal = 0;
                                $dispenserTotalData = array();
                                $groupData .= '<tr><td>'.$response['dispensers'][$dispenserId].'</td>';
                                foreach ($dispenserData as $key=>$value) {
                                    $dateMonth = date("m", strtotime($key));
                                    $dispenserTotalData[$dateMonth] = $value;
                                    if (!array_key_exists($dateMonth, $dispenserSanitizerGroupTotalData)) {
                                        $dispenserSanitizerGroupTotalData[$dateMonth] = 0;
                                    }
                                    $dispenserSanitizerGroupTotalData[$dateMonth] += $value;
                                    $dispenserRowTotal += $value;
                                    $dispenserSanitizerGroupTotal += $value;
                                }
                                $groupData .= '<td><table class="table m-0"><tr>';
                                foreach ($monthArray as $key=>$value) {
                                    if (array_key_exists($key, $dispenserTotalData)) {
                                        $groupData .= '<td class="col-1 text-center">'.$dispenserTotalData[$key].'</td>';
                                    } else {
                                        $groupData .= '<td class="col-1">&nbsp;</td>';
                                    }
                                }
                                $groupData .= '</tr></table></td>';
                                $groupData .= '<td class="text-center">'.$dispenserRowTotal.'</td><td>&nbsp;</td><td>&nbsp;</td>';
                                $groupData .= '<td class="text-center">'.$dispenserRowTotal.'</td></tr>';
                            }
                        }
                        if (!empty($data['Soap'])) {
                            foreach ($data['Soap'] as $dispenserId=>$dispenserData) {
                                $dispenserRowTotal = 0;
                                $dispenserTotalData = array();
                                $groupData .= '<tr><td>'.$response['dispensers'][$dispenserId].'</td>';
                                foreach ($dispenserData as $key=>$value) {
                                    $dateMonth = date("m", strtotime($key));
                                    $dispenserTotalData[$dateMonth] = $value;
                                    if (!array_key_exists($dateMonth, $dispenserSoapGroupTotalData)) {
                                        $dispenserSoapGroupTotalData[$dateMonth] = 0;
                                    }
                                    $dispenserSoapGroupTotalData[$dateMonth] += $value;
                                    $dispenserRowTotal += $value;
                                    $dispenserSoapGroupTotal += $value;
                                }
                                $groupData .= '<td>&nbsp;</td><td>&nbsp;</td><td><table class="table m-0"><tr>';
                                foreach ($monthArray as $key=>$value) {
                                    if (array_key_exists($key, $dispenserTotalData)) {
                                        $groupData .= '<td class="col-1 text-center">'.$dispenserTotalData[$key].'</td>';
                                    } else {
                                        $groupData .= '<td class="col-1">&nbsp;</td>';
                                    }
                                }
                                $groupData .= '</tr></table></td>';
                                $groupData .= '<td class="text-center">'.$dispenserRowTotal.'</td><td class="text-center">'.$dispenserRowTotal.'</td></tr>';
                            }
                        }
                        $responseData .= '<tr class="font-weight-bold"><td>'.$response['dispenser_groups'][$groupId].'</td>';
                        $responseData .= '<td><table class="table m-0"><tr>';
                        foreach ($monthArray as $key=>$value) {
                            if (array_key_exists($key, $dispenserSanitizerGroupTotalData)) {
                                $responseData .= '<td class="col-1 text-center">'.$dispenserSanitizerGroupTotalData[$key].'</td>';
                            } else {
                                $responseData .= '<td class="col-1">&nbsp;</td>';
                            }
                        }
                        $responseData .= '</tr></table></td>';
                        if ($dispenserSanitizerGroupTotal > 0) {
                            $responseData .= '<td class="text-center">'.$dispenserSanitizerGroupTotal.'</td>';
                        } else {
                            $responseData .= '<td class="text-center"></td>';
                        }

                        $responseData .= '<td><table class="table m-0"><tr>';
                        foreach ($monthArray as $key=>$value) {
                            if (array_key_exists($key, $dispenserSoapGroupTotalData)) {
                                $responseData .= '<td class="col-1 text-center">'.$dispenserSoapGroupTotalData[$key].'</td>';
                            } else {
                                $responseData .= '<td class="col-1">&nbsp;</td>';
                            }
                        }
                        $responseData .= '</tr></table></td>';
                        if ($dispenserSoapGroupTotal > 0) {
                            $responseData .= '<td class="text-center">'.$dispenserSoapGroupTotal.'</td>';
                        } else {
                            $responseData .= '<td class="text-center"></td>';
                        }

                        $responseData .= '<td class="text-center">'.$dispenserSanitizerGroupTotal+$dispenserSoapGroupTotal.'</td></tr>';
                        $responseData .= $groupData;
                    }
                } else {
                    $responseData = '<tr class="text-center font-weight-bold"><td colspan=6>No Data Available</td></tr>';
                }
            }
            echo json_encode(array('success'=>1, 'data'=>$responseData));
        } else {
            $organizationId = $this->getOrganizationId();
            include VIEW.'dispenserActivityDashBoardView.php';
        }
    }
}
