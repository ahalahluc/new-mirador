<?php
ini_set('memory_limit', '-1');
include_once dirname(dirname(__FILE__)).'/admin/conf/config.php';
include_once(UTIL.'/dbUtil.php');
include_once(SERVICE.'/EmailService.php');

function getEmailListByOrganization($organizationId, $notificationType) {
    $userEmailList = array();
    $conn = DbUtil::connect();
    $sql = "SELECT CONCAT(u.first_name, '', u.last_name) as name, u.email FROM user AS u";
    $sql .= " LEFT JOIN user_organization_department uod ON uod.user_id=u.id";
    $sql .= " LEFT JOIN user_role ur ON ur.user_organization_department_id=uod.id";
    $sql .= " WHERE uod.organization_id=".$organizationId." AND (ur.role_id=4 OR ur.role_id=5) AND u.is_active=1 AND u.is_deleted=0";
    $sql .= " AND u.email IS NOT NULL AND u.".$notificationType."=1";

    $res = DbUtil::getSelectResult($conn, $sql);
    while ($rec = $res->fetch_assoc()) {
        $userEmailList[$rec['email']] = $rec['name'];
    }
    return $userEmailList;
}

$con = DbUtil::connect();

$currentDate = date('Y-m-d H:i:s');

$deviceStatusQry = "SELECT d.id, d.mac_address, d.name, d.organization_id ";
$deviceStatusQry .= " FROM dispenser d ";
$deviceStatusQry .= " LEFT JOIN organization o ON o.id=d.organization_id ";
$deviceStatusQry .= " LEFT JOIN dispenser_detail dd ON dd.dispenser_id=d.id ";
$deviceStatusQry .= " WHERE (d.last_api_call_received<'".$currentDate."' - INTERVAL 2 HOUR)";
$deviceStatusQry .= " AND d.is_deleted=0 AND dd.offline_dispenser_notification=0 ";
$deviceStatusQry .= " AND d.status IN ('Approved', 'Approval Pending') ";

$emailData = new stdClass();
$emailData->subject = "Mirador Alert – Dispenser Offline";
$emailData->from = FROM_EMAIL_ADDERSS;
$emailData->fromName = EMAIL_FROM_NAME;
$emailData->messageType = EMAIL_MESSAGE_TYPE;

$message = "We have received an alert for the following device:<br><br>";
$message .= "Name: ##NAME##<br>";
$message .= "ID: ##MACADDRESS##<br>";
$message .= "This is an indicator that the dispenser has been offline for 2 hours. Dispensers communicate to the system hourly, so missing two scheduled check-ins might mean that the dispenser has lost connection to the network or needs battery replacements. Details on dispenser status can be found on the Dispensers page in the web app.<br><br>";
$message .= "If the dispenser disconnection is expected behavior - for example a power outage has affected your area - you can disregard this message. However, if you are unable to bring this dispenser back online please feel free to contact us at support@miradorhealth.com for additional assistance.<br><br>";
$message .= "Warm Regards,<br>The Mirador Team";

if ($res = $con->query($deviceStatusQry)) {
    while ($rec = $res->fetch_assoc()) {
        $emailList = getEmailListByOrganization($rec['organization_id'], 'offline_dispenser_notification');
        $emailMessage = str_replace('##NAME##', $rec['name'], $message);
        $emailMessage = str_replace('##MACADDRESS##', $rec['mac_address'], $emailMessage);
        $emailData->message = $emailMessage;
        $emailData->to = $emailList;
        $emailData->toName = "";
        $emailData->organizationId = $rec['organization_id'];
        $emailService = new EmailService();
        if (empty($emailList)) {
            $mailSend = array('code'=>202, 'message'=>'no-one opted', 'response'=>'No user opted to receive mail.');
        } else {
            $mailSend = $emailService->sendMail($emailData);
        }
        $emailData->response = json_encode($mailSend);
        $emailService->createEmailLog($emailData, 'script');

        if ($mailSend['code'] == 202) {
            $updateQry = "update dispenser_detail set offline_dispenser_notification=1 where dispenser_id=".$rec['id'];
            $updateRes = $con->query($updateQry);
            $offlineHistoryQry = "insert into dispenser_history(`dispenser_id`, `status`, `created_at`) values (".$rec['id'].", 0,'".$currentDate."')";
            $offlineHistoryRes = $con->query($offlineHistoryQry);
        }
    }
}
echo "Offline Dispenser Script Run Successfully - ".$currentDate.PHP_EOL;
?>
