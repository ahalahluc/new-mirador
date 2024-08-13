<?php
ini_set('memory_limit', '-1');
include_once dirname(dirname(__FILE__)).'/admin/conf/config.php';
include_once(UTIL.'/dbUtil.php');
include_once(SERVICE.'/EmailService.php');
include_once(ROOT.'scripts/plugins/fpdf/fpdf.php');
include_once(MODEL.'BaseModel.php');
include_once(CONTROLLER.'BaseController.php');

class PDF extends FPDF {
    function ImprovedTable($header, $data, $widthArr) {
        for ($i=0; $i<count($header); $i++) {
            $this->Cell($widthArr[$i],7,$header[$i],1,0,'C');
        }
        $this->Ln();
        foreach ($data as $row) {
            $i = 0;
            foreach ($row as $val) {
                $this->Cell($widthArr[$i],6,$val,1);
                $i++;
            }
            $this->Ln();
        }
        $this->Cell(array_sum($widthArr),0,'','T');
    }
}

function getFileNamePart () {
    $fileNamePart = date('ymd')."-".substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 5);
    return $fileNamePart;
}

function GUID() {
    return sprintf('%04X%04X-%04X-%04X-%04X-%04X%04X%04X', mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(16384, 20479), mt_rand(32768, 49151), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535));
}

$con = DbUtil::connect();
$currentDate = date('Y-m-d H:i:s');

$qry = "SELECT ad.*, au.email, CONCAT(au.first_name, ' ', au.last_name) AS admin_user_name ";
$qry .= "FROM asynchronous_download ad, `user` au ";
$qry .= "WHERE ad.user_id=au.id AND ad.status=0 ORDER BY ad.created_at ASC";

$emailData = new stdClass();
$emailData->subject = "Mirador Health - Your report is ready to download";
$emailData->from = FROM_EMAIL_ADDERSS;
$emailData->fromName = EMAIL_FROM_NAME;
$emailData->messageType = EMAIL_MESSAGE_TYPE;

$message = "Hello ##ADMINUSERNAME##,<br><br>";
$message .= "Your requested report export is now available. Please click the link below to download the file.<br><br>";
$message .= "<a href='".BASE_ADMIN."download/##GUID##'>Download</a><br><br>";
$message .= "Note: exports are held and available to download for 7 days after request.<br><br>";
$message .= "Warm Regards,<br>";
$message .= "The Mirador Team";

if ($res = $con->query($qry)) {
    while ($rec = $res->fetch_assoc()) {
        $controllerName = $rec['entity_name'].'Controller';
        $controllerPath = CONTROLLER.$controllerName.'.php';
        if (file_exists($controllerPath)) {
            include_once $controllerPath;
            $controller = new $controllerName(false);
            $columns = $controller->getColumnSpecs();
            $listQry = $rec['query'];
            if(strpos($listQry, "LIMIT") !== false){
                $listQry = substr($listQry, 0, strpos($listQry, "LIMIT"));
            }
            if ($listRes = $con->query($listQry)) {
                $fileName = "Mirador-".$rec['entity_name']."-".getFileNamePart().".".$rec['file_format'];
                $filePath = FILES."reports/".$fileName;
                $resFields = $listRes->fetch_fields();
                $fields = array();

                if ($rec['file_format'] == 'csv') {
                    foreach ($columns as $key=>$column) {
                        if (isset($column['visibleInList']) && $column['visibleInList'] == false) {
                            continue;
                        }
                        $fields[$column['dbFieldName']] = $column['Label'];
                    }
                    $fileObj = fopen($filePath, 'w');
                    fputcsv($fileObj, $fields);

                    while ($listRec = $listRes->fetch_assoc()) {
                        $tempArr = array();
                        foreach ($fields as $key=>$value) {
                            if (!empty($listRec[$key])) {
                                $tempArr[] = $listRec[$key];
                            } else {
                                $tempArr[] = "";
                            }
                        }
                        fputcsv($fileObj, $tempArr);
                    }
                    fclose($fileObj);
                } else if ($rec['file_format'] == 'xlsx') {
                    require_once(ROOT."scripts/plugins/SimpleXLSXGen.php");
                    $xlsx = new Shuchkin\SimpleXLSXGen();
                    $fileData = array();
                    $fields = array();
                    $header = array();

                    foreach ($columns as $key=>$column) {
                        if (isset($column['visibleInList']) && $column['visibleInList'] == false) {
                            continue;
                        }
                        $fields[$column['dbFieldName']] = $column['Label'];
                        $header[] = $column['Label'];
                    }
                    $cnt = 1;
                    $fileData[0] = $header;
                    while ($listRec = $listRes->fetch_assoc()) {
                        $fileDataSaved = false;
                        $tempArr = array();
                        foreach ($fields as $key=>$value) {
                            if (!empty($listRec[$key])) {
                                $tempArr[] = $listRec[$key];
                            } else {
                                $tempArr[] = "";
                            }
                        }
                        $fileData[] = $tempArr;
                        if ($cnt%50000 == 0) {
                            $fileDataSaved = true;
                            $xlsx->addSheet($fileData);
                            $xlsx->saveAs($filePath);
                            $fileData = array(0=>$header);
                        }
                        $cnt++;
                    }
                    if (!$fileDataSaved) {
                        $xlsx->addSheet($fileData);
                        $xlsx->saveAs($filePath);
                    }
                    //$xlsx = Shuchkin\SimpleXLSXGen::fromArray($fileData);
                    //$xlsx->saveAs($filePath);
                } else if ($rec['file_format'] == 'pdf') {
                    $pdf = new PDF('l');
                    $pdf->SetFont('Arial','',10);
                    $fields = $fileHeader = $data = $widthArr = array();
                    $i = 0;
                    foreach ($columns as $key=>$column) {
                        if (isset($column['visibleInList']) && $column['visibleInList'] == false) {
                            continue;
                        }
                        $fields[$column['dbFieldName']] = $column['Label'];
                        $fileHeader[] = $column['Label'];
                        $widthArr[$i] = round($pdf->GetStringWidth($column['Label']))+3;
                        $i++;
                    }
                    while ($listRec = $listRes->fetch_assoc()) {
                        $tempArr = array();
                        $i = 0;
                        foreach ($fields as $key=>$value) {
                            $tmpCellWidth = round($pdf->GetStringWidth($listRec[$key]))+3;
                            if ($tmpCellWidth > $widthArr[$i]) {
                                $widthArr[$i] = $tmpCellWidth;
                            }
                            $tempArr[] = $listRec[$key];
                            $i++;
                        }
                        $data[] = $tempArr;
                    }
                    $pdf->AddPage();
                    $pdf->ImprovedTable($fileHeader, $data, $widthArr);
                    $pdf->Output('F', $filePath);
                }
            }
        }
        if (file_exists($filePath)) {
            $guid = GUID();
            $userName = !empty($rec['admin_user_name'])?$rec['admin_user_name']:'';
            $emailData->to = $rec['email'];
            $emailData->toName = $userName;
            $messageWithUser = str_replace("##ADMINUSERNAME##", $userName, $message);
            $emailData->message = str_replace("##GUID##", $guid, $messageWithUser);
            $emailService = new EmailService();
            $mailSend = $emailService->sendMail($emailData);
            if ($mailSend['code'] == 202) {
                $updateQry = "update asynchronous_download set status=1, guid_code='".$guid."', file_name='".$fileName."', email_status=1 where id=".$rec['id'];
                $updateRes = $con->query($updateQry);
            }
            $emailData->message = '';
        }
    }
}
$con->close();
echo "Asynchronous Download Script Run Successfully - ".$currentDate.PHP_EOL;
?>
