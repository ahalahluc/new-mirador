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
            $fileOutputData = array();
            $monthNamesShort = BaseController::$MONTHNAMESSHORT;
            if (array_key_exists('downloadCSV', $params) && $params['downloadCSV']) {
                $filename = "DispenserActivityReport.csv";
                $filePath = FILES."reports/".$filename;
                $fp = fopen("php://output", "w");
                header('Content-Type: text/csv');
                header('Content-Disposition: attachment; filename="'.$filename.'";');
                header("Pragma: no-cache");
                header("Expires: 0");
            }
            if (!empty($params['organizationId'])) {
                $response = TotalEventsAggregates::getTotalEventsAggregatesData($params['organizationId']);
                $monthNumber = ltrim(date('m'), '0');
                for ($i=0; $i<12; $i++) {
                    $monthArray[$monthNumber] = $monthNamesShort[$monthNumber];
                    $monthNumber -= 1;
                    if ($monthNumber == 0) {
                        $monthNumber = 12;
                    }
                }
                if (array_key_exists('total_events', $response)) {
                    foreach ($response['total_events'] as $groupId=>$data) {
                        $sanitizationOutputData = $soapOutputData = $groupOutputData = array();
                        $dispenserSanitizerGroupTotalData = $dispenserSoapGroupTotalData = array();
                        $dispenserSanitizerGroupTotal = $dispenserSoapGroupTotal = 0;
                        $groupData = "";
                        if (!empty($data['Sanitizer'])) {
                            foreach ($data['Sanitizer'] as $dispenserId=>$dispenserData) {
                                $td = array();
                                $dispenserRowTotal = 0;
                                $dispenserTotalData = array();
                                $groupData .= '<tr><td>'.$response['dispensers'][$dispenserId].'</td>';
                                $td[] = $response['dispensers'][$dispenserId];
                                foreach ($dispenserData as $key=>$value) {
                                    $dateMonth = ltrim(date("m", strtotime($key)), '0');
                                    $dispenserTotalData[$dateMonth] = $value;
                                    if (!array_key_exists($dateMonth, $dispenserSanitizerGroupTotalData)) {
                                        $dispenserSanitizerGroupTotalData[$dateMonth] = 0;
                                    }
                                    $dispenserSanitizerGroupTotalData[$dateMonth] += $value;
                                    $dispenserRowTotal += $value;
                                    $dispenserSanitizerGroupTotal += $value;
                                }
                                foreach ($monthArray as $key=>$value) {
                                    if (array_key_exists($key, $dispenserTotalData)) {
                                        $groupData .= '<td class="col-1 text-center border-right-0">'.$dispenserTotalData[$key].'</td>';
                                        $td[] = $dispenserTotalData[$key];
                                    } else {
                                        $groupData .= '<td class="col-1 border-right-0">&nbsp;</td>';
                                        $td[] = '';
                                    }
                                }
                                $groupData .= '<td class="text-center">'.$dispenserRowTotal.'</td>';
                                $td[] = $dispenserRowTotal;
                                for ($i=0; $i<13; $i++) {
                                    $groupData .= '<td>&nbsp;</td>';
                                    $td[] = '';
                                }
                                $groupData .= '<td class="text-center">'.$dispenserRowTotal.'</td></tr>';
                                $td[] = $dispenserRowTotal;
                                if (array_key_exists('downloadCSV', $params) && $params['downloadCSV']) {
                                    $sanitizationOutputData[] = $td;
                                }
                            }
                        }
                        if (!empty($data['Soap'])) {
                            foreach ($data['Soap'] as $dispenserId=>$dispenserData) {
                                $td = array();
                                $dispenserRowTotal = 0;
                                $dispenserTotalData = array();
                                $groupData .= '<tr><td>'.$response['dispensers'][$dispenserId].'</td>';
                                $td[] = $response['dispensers'][$dispenserId];
                                foreach ($dispenserData as $key=>$value) {
                                    $dateMonth = ltrim(date("m", strtotime($key)), '0');
                                    $dispenserTotalData[$dateMonth] = $value;
                                    if (!array_key_exists($dateMonth, $dispenserSoapGroupTotalData)) {
                                        $dispenserSoapGroupTotalData[$dateMonth] = 0;
                                    }
                                    $dispenserSoapGroupTotalData[$dateMonth] += $value;
                                    $dispenserRowTotal += $value;
                                    $dispenserSoapGroupTotal += $value;
                                }
                                for ($i=0; $i<13; $i++) {
                                    $groupData .= '<td>&nbsp;</td>';
                                    $td[] = '';
                                }
                                foreach ($monthArray as $key=>$value) {
                                    if (array_key_exists($key, $dispenserTotalData)) {
                                        $groupData .= '<td class="col-1 text-center border-right-0">'.$dispenserTotalData[$key].'</td>';
                                        $td[] = $dispenserTotalData[$key];
                                    } else {
                                        $groupData .= '<td class="col-1 border-right-0">&nbsp;</td>';
                                        $td[] = '';
                                    }
                                }
                                $groupData .= '<td class="text-center">'.$dispenserRowTotal.'</td><td class="text-center">'.$dispenserRowTotal.'</td></tr>';
                                $td[] = $dispenserRowTotal;
                                $td[] = $dispenserRowTotal;
                                if (array_key_exists('downloadCSV', $params) && $params['downloadCSV']) {
                                    $soapOutputData[] = $td;
                                }
                            }
                        }
                        $responseData .= '<tr class="font-weight-bold"><td>'.$response['dispenser_groups'][$groupId].'</td>';
                        $groupOutputData[] = $response['dispenser_groups'][$groupId];
                        foreach ($monthArray as $key=>$value) {
                            if (array_key_exists($key, $dispenserSanitizerGroupTotalData)) {
                                $responseData .= '<td class="col-1 text-center border-right-0">'.$dispenserSanitizerGroupTotalData[$key].'</td>';
                                $groupOutputData[] = $dispenserSanitizerGroupTotalData[$key];
                            } else {
                                $responseData .= '<td class="col-1 border-right-0">&nbsp;</td>';
                                $groupOutputData[] = '';
                            }
                        }
                        if ($dispenserSanitizerGroupTotal > 0) {
                            $responseData .= '<td class="text-center">'.$dispenserSanitizerGroupTotal.'</td>';
                            $groupOutputData[] = $dispenserSanitizerGroupTotal;
                        } else {
                            $responseData .= '<td class="text-center"></td>';
                            $groupOutputData[] = '';
                        }

                        foreach ($monthArray as $key=>$value) {
                            if (array_key_exists($key, $dispenserSoapGroupTotalData)) {
                                $responseData .= '<td class="col-1 text-center border-right-0">'.$dispenserSoapGroupTotalData[$key].'</td>';
                                $groupOutputData[] = $dispenserSoapGroupTotalData[$key];
                            } else {
                                $responseData .= '<td class="col-1 border-right-0">&nbsp;</td>';
                                $groupOutputData[] = '';
                            }
                        }
                        if ($dispenserSoapGroupTotal > 0) {
                            $responseData .= '<td class="text-center border-right-0">'.$dispenserSoapGroupTotal.'</td>';
                            $groupOutputData[] = $dispenserSoapGroupTotal;
                        } else {
                            $responseData .= '<td class="text-center border-right-0"></td>';
                            $groupOutputData[] = '';
                        }

                        $responseData .= '<td class="text-center">'.$dispenserSanitizerGroupTotal+$dispenserSoapGroupTotal.'</td></tr>';
                        $responseData .= $groupData;
                        $groupOutputData[] = $dispenserSanitizerGroupTotal+$dispenserSoapGroupTotal;
                        $fileOutputData[] = $groupOutputData;
                        foreach ($sanitizationOutputData as $row) {
                            $fileOutputData[] = $row;
                        }
                        foreach ($soapOutputData as $row) {
                            $fileOutputData[] = $row;
                        }
                    }
                } else {
                    $responseData = '<tr class="text-center font-weight-bold"><td colspan=28>No Data Available</td></tr>';
                }
            }
            if (array_key_exists('downloadCSV', $params) && $params['downloadCSV']) {
                $csvHeaders = array("", "", "", "", "", "", "Sanitizer", "", "", "", "", "", "", "Sanitizer Total", "", "", "", "", "", "Soap", "", "", "", "", "", "", "Soap Total", "Grand Total");
                fputcsv($fp, $csvHeaders);
                $csvHeaders = array("Row Labels");
                foreach ($monthArray as $key=>$value) {
                    $csvHeaders[] = $value;
                }
                $csvHeaders[] = "";
                foreach ($monthArray as $key=>$value) {
                    $csvHeaders[] = $value;
                }
                $csvHeaders[] = "";
                $csvHeaders[] = "";
                fputcsv($fp, $csvHeaders);
                foreach ($fileOutputData as $row) {
                    fputcsv($fp, $row);
                }
                fclose($fp);
                exit;
            } else {
                echo json_encode(array('success'=>1, 'data'=>$responseData));
            }
        } else {
            $organizationId = $this->getOrganizationId();
            include VIEW.'dispenserActivityDashBoardView.php';
        }
    }
}
