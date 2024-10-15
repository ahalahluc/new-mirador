<?php
ini_set('memory_limit', '-1');
include_once dirname(dirname(__FILE__)).'/admin/conf/config.php';
include_once (UTIL.'dbUtil.php');
require_once (SERVICE.'EmailService.php');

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

$tagListQry = "select GROUP_CONCAT(tag.id) as ids, GROUP_CONCAT(tag.mac_address) as mac_addresses, GROUP_CONCAT(tag.name) as names, o.id as organization_id, o.name as organization_name ";
$tagListQry .= "FROM tag, organization o where tag.organization_id=o.id and tag.email_notification=0 and tag.is_active=1 and ";
$tagListQry .= "tag.activation_date is not null and DATEDIFF(DATE_ADD(activation_date, INTERVAL lifespan WEEK), CURDATE()) BETWEEN 0 AND 90 ";
$tagListQry .= "group by tag.organization_id";

if ($tagListRes = $con->query($tagListQry)) {
    $message = "Hello ##ORGANIZATIONNAME##,<br><br>";
    $message .= "The following tags are within their 90-day window of expiration and are currently listed as active:<br><br>";
    $message .= "##TAGLIST##";
    $message .= "<br>Tags must be replaced as they approach end-of-life to ensure a strong signal is maintained and the tag data is as accurate as possible. ";
    $message .= "Expired tags may provide erratic results and inaccurate readings associated to your user(s).<br><br>";
    $message .= "Please replace the expiring tag(s) at your earliest convenience. ";
    $message .= "Instructions for disabling a tag, as well as assigning a new tag to a user, can be found in our ";
    $message .= "<a href=\"https://miradorhealth.odoo.com\">Help Center</a>.<br><br>";
    $message .= "Warm Regards,<br>";
    $message .= "The Mirador Team";

    while ($tagListRec = $tagListRes->fetch_assoc()) {
        $emailList = getEmailListByOrganization($tagListRec['organization_id'], 'tag_expiry_notification');
        $tagNames = explode(",", $tagListRec['names']);
        $tagList = "";
        foreach ($tagNames as $tagName) {
            $tagList .= "Name: ".$tagName."<br>";
        }
        $modifiedMessage = str_replace('##ORGANIZATIONNAME##', $tagListRec['organization_name'], $message);
        $modifiedMessage = str_replace('##TAGLIST##', $tagList, $modifiedMessage);

        $emailData = new stdClass();
        $emailData->to = $emailList;
        $emailData->toName = "";
        $emailData->from = FROM_EMAIL_ADDERSS;
        $emailData->fromName = EMAIL_FROM_NAME;
        $emailData->subject = "Mirador Alert – Tag Expiration Weekly Digest";
        $emailData->messageType = EMAIL_MESSAGE_TYPE;
        $emailData->message = $modifiedMessage;
        $emailData->organizationId = $tagListRec['organization_id'];

        $mailSend = new EmailService();
        if (empty($emailList)) {
            $mailResponse = array('code'=>202, 'message'=>'no-one opted', 'response'=>'No user opted to receive mail.');
        } else {
            $mailResponse = $mailSend->sendMail($emailData);
        }
        $emailData->response = json_encode($mailResponse);
        $mailSend->createEmailLog($emailData, 'script');

        if ($mailResponse['code'] == 202) {
            $updateQry = "update tag set email_notification=1 where id in (".$tagListRec['ids'].")";
            $updateRes = $con->query($updateQry);
        }
    }
}

$tagListQry = "select GROUP_CONCAT(tag.id) as ids, GROUP_CONCAT(tag.mac_address) as mac_addresses, GROUP_CONCAT(tag.name) as names, o.id as organization_id, ";
$tagListQry .= "o.name as organization_name FROM tag, organization o where tag.is_active=1 and tag.activation_date is not null and ";
$tagListQry .= "tag.organization_id=o.id and CURDATE() >= DATE_ADD(tag.activation_date, INTERVAL tag.lifespan WEEK) ";
$tagListQry .= "group by tag.organization_id";

if ($tagListRes = $con->query($tagListQry)) {
    $message = "Hello ##ORGANIZATIONNAME##,<br><br>";
    $message .= "The following tags have surpassed their expiration date in the last week and have been deactivated:<br><br>";
    $message .= "##TAGLIST##";
    $message .= "<br>Tags must be replaced as they approach end-of-life to ensure the tag data is as accurate as possible and are therefore disabled if they are not replaced before their expiration date. ";
    $message .= "Deactivated tags will no longer collect data in the application.<br><br>";
    $message .= "Please replace the expired tag(s) at your earliest convenience to continue observation on the impacted user(s). ";
    $message .= "Instructions for disabling a tag, as well as assigning a new tag to a user, can be found in our ";
    $message .= "<a href=\"https://miradorhealth.odoo.com\">Help Center</a>.<br><br>";
    $message .= "Warm Regards,<br>";
    $message .= "The Mirador Team";

    while ($tagListRec = $tagListRes->fetch_assoc()) {
        $emailList = getEmailListByOrganization($tagListRec['organization_id'], 'tag_expiry_notification');
        $tagNames = explode(",", $tagListRec['names']);
        $tagList = "";
        foreach ($tagNames as $tagName) {
            $tagList .= "Name: ".$tagName."<br>";
        }
        $modifiedMessage = str_replace('##ORGANIZATIONNAME##', $tagListRec['organization_name'], $message);
        $modifiedMessage = str_replace('##TAGLIST##', $tagList, $modifiedMessage);

        $emailData = new stdClass();
        $emailData->to = $emailList;
        $emailData->toName = "";
        $emailData->from = FROM_EMAIL_ADDERSS;
        $emailData->fromName = EMAIL_FROM_NAME;
        $emailData->subject = "Mirador Alert – Disabled Tags Weekly Digest";
        $emailData->messageType = EMAIL_MESSAGE_TYPE;
        $emailData->message = $modifiedMessage;
        $emailData->organizationId = $tagListRec['organization_id'];

        $mailSend = new EmailService();
        if (empty($emailList)) {
            $mailResponse = array('code'=>202, 'message'=>'no-one opted', 'response'=>'No user opted to receive mail.');
        } else {
            $mailResponse = $mailSend->sendMail($emailData);
        }
        $emailData->response = json_encode($mailResponse);
        $mailSend->createEmailLog($emailData, 'script');

        if ($mailResponse['code'] == 202) {
            $updateQry = "update tag set is_active=2, email_notification=2 where id in (".$tagListRec['ids'].")";
            $updateRes = $con->query($updateQry);
        }
    }
}

$tagUpdateQry = "update tag set is_active=2 where tag.is_active=0 and CURDATE() >= DATE_ADD(tag.activation_date, INTERVAL tag.lifespan WEEK) and id>0";
$tagListRes = $con->query($tagUpdateQry);

$con->close();
echo "Tag Email Alert Script Run Successfully - ".$currentDate.PHP_EOL;
?>
