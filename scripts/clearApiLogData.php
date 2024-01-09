<?php
ini_set('memory_limit', '-1');
include_once dirname(dirname(__FILE__)).'/admin/conf/config.php';
include_once(UTIL.'/dbUtil.php');

echo "Connecting to database...".PHP_EOL;

$con = DbUtil::connect();
$backupTableName = "api_log_".date('MY', strtotime('first day of -2 month'));
$startDate = date('Y-m-d', strtotime('first day of last month'));
$endDate = date('Y-m-d', strtotime('last day of last month'));
$fileName = FILES."api_logs/".date("F_Y", strtotime('first day of last month')).".csv";

echo "Creating API Log backup from ".$startDate." to ".$endDate.PHP_EOL;

$qry = "SELECT al.id, o.name AS ORGANIZATION, d.mac_address AS MAC_Address, d.name AS Dispenser_Name, al.requested_at AS `DATE`, al.url, ";
$qry .= " (CASE WHEN (al.url LIKE '%token%') THEN NULL ELSE al.request_body END) AS request, al.response_code, al.response ";
$qry .= " FROM api_log AS al, dispenser AS d, organization AS o ";
$qry .= " WHERE al.dispenser_id=d.id AND d.organization_id=o.id and DATE(al.requested_at)>='".$startDate."' ";
$qry .= "and DATE(al.requested_at)<='".$endDate."' group by al.id order by al.id desc";

echo "Writing backup data to ".$fileName.PHP_EOL;

if ($res = $con->query($qry)) {
    $fileObj = fopen($fileName, 'w');
    $resFields = $res->fetch_fields();
    $fields = array();
    foreach ($resFields as $resField) {
        $fields[] = $resField->name;
    }
    fputcsv($fileObj, $fields);

    while ($rec = $res->fetch_assoc()) {
        $tempArr = array();
        foreach ($rec as $key=>$value) {
            $tempArr[] = $value;
        }
        fputcsv($fileObj, $tempArr);
    }
    fclose($fileObj);
}

echo "Completed writing data to the file".PHP_EOL;

if (file_exists($fileName)) {
    $previousStartDate = date('Y-m-d', strtotime('first day of -2 month'));
    $previousEndDate = date('Y-m-d', strtotime('last day of -2 month'));
    $dataBackupQry = "create TABLE ".$backupTableName." select * FROM api_log where DATE(requested_at)>='".$previousStartDate."' and DATE(requested_at)<='".$previousEndDate."' order by id asc";
    echo "Writing data to ".$backupTableName." table".PHP_EOL;
    $dataBackupRes = $con->query($dataBackupQry);
    echo "Completed writing data to the table".PHP_EOL;
    if ($dataBackupRes) {
        echo "Deleting data from api_log table".PHP_EOL;
        $deleteQry = 'delete from api_log where DATE(requested_at)>="'.$previousStartDate.'" and DATE(requested_at)<="'.$previousEndDate.'"';
        $deleteRes = $con->query($deleteQry);
        echo "Completed data deletion data from api_log table".PHP_EOL;
    }
}
$con->close();
?>
