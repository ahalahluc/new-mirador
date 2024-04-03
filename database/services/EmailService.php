<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
require_once (ROOT.'vendor/autoload.php');
include_once DB_SERVICE.'BaseService.php';
include_once DB_MODEL.'Email.php';
include_once DB_MODEL.'Organization.php';
include_once DB_MODEL.'User.php';

class EmailService extends BaseService {

    public function getModel() {
        return 'Email';
    }

    public function getOrganization($organizationId) {
        return Organization::get($organizationId);
    }

    private static function getEmailFromAddress() {
        return FROM_EMAIL_ADDERSS;
    }

    private static function getEmailMessageType() {
        return EMAIL_MESSAGE_TYPE;
    }

    private static function getEmailFromName() {
        return EMAIL_FROM_NAME;
    }

    private static function getEmailList($organizationId) {
        return User::getEmailListByOrganization($organizationId, 'liquid_battery_notification');
    }

    private function getEmailSubject($entity, $status) {
        return "Mirador Alert – ".ucfirst($status)." ".ucfirst($entity)." Level";
    }

    private function getEmailMessage($dispenser, $status, $entity) {
        $message = "We have received a ".$status." ".$entity." alert for the following device:<br><br>";
        $message .= "Name: ".$dispenser->name."<br>ID: ".$dispenser->macAddress."(".$dispenser->serialNumber.")<br><br>";
        if ($entity == 'liquid') {
            if ($status == 'low') {
                $message .= "This is an indicator that liquid levels have reached 25%. Should you need to place an order for";
                $message .= " new liquid refills via your facilities or maintenance teams, we recommend that you do so as";
                $message .= " soon as possible to ensure that refills are available when needed. If you manage your organization's";
                $message .= " dispenser refills, a new order can be placed within the Inventory Orders section of the Mirador web application.<br><br>";
            } else if ($status == 'critical') {
                $message .= "This is an indicator that liquid levels have reached 10%. Please refill this dispenser as soon as";
                $message .= " possible to prevent sanitization coverage and data loss.<br><br>";
                $message .= "Reminder: Reset the dispenser's liquid level counter upon refill. Instructions can be found in our ";
                $message .= "<a href=\"https://learn.miradorhealth.com\">Help Center</a> if needed.<br><br>";
            }
        } else if ($entity == 'battery') {
            if ($status == 'low') {
                $message .= "This could be an indicator that power levels are decreasing. Low power levels can result in communication";
                $message .= " issues between the dispenser and the web application, meaning data could be lost.";
                $message .= " Further investigation could be required. Should you need to place an order for new batteries via your facilities";
                $message .= " or maintenance teams, we recommend that you do so as soon as possible.";
            } else if ($status == 'critical') {
                $message .= "This is an indicator that multiple low-level alerts have occurred, and that power levels are decreasing to a critical level.";
                $message .= " Please replace the batteries for this dispenser as soon as possible to prevent data loss.<br><br>";
            }
            $message .= " Each Mirador dispenser requires four (4) C-size batteries, and we recommend alkaline batteries for the best performance.<br><br>";
        }
        $message .= "Warm Regards,<br>The Mirador Team";
        return $message;
    }

    private function validateEmailParams($emailData) {
        if (empty($emailData->to)) {
            return false;
        }
        return true;
    }

    public function getEmailData($dispenser, $entity, $status) {
        $emailData = new stdClass();
        $organization = $this->getOrganization($dispenser->organizationId);
        $emailData->to = $this->getEmailList($organization->id);
        $emailData->from = EmailService::getEmailFromAddress();
        $emailData->fromName = EmailService::getEmailFromName();
        $emailData->subject = $this->getEmailSubject($entity, $status);
        $emailData->messageType = EmailService::getEmailMessageType();
        $emailData->message = $this->getEmailMessage($dispenser, $status, $entity);
        $emailData->organizationId = $organization->id;
        return $emailData;
    }

    public function createEmailLog($emailData, $application='api') {
        $email = new Email();
        $email->from = $emailData->from;
        if (is_array($emailData->to)) {
            $email->to = implode(',', array_keys($emailData->to));
        } else {
            $email->to = $emailData->to;
        }
        $email->subject = $emailData->subject;
        $email->message = $emailData->message;
        $email->response = $emailData->response;
        $email->sentDate = date('Y-m-d H:i:s');
        $email->organizationId = $emailData->organizationId;
        $email->application = $application;
        $email->save();
    }

    public function sendAndLogEmail($dispenser, $entity, $status) {
        $response = array();
        $emailData = $this->getEmailData($dispenser, $entity, $status);
        if ($this->validateEmailParams($emailData)) {
            $response = $this->sendMail($emailData);
        } else {
            $response = array('code'=>202, 'message'=>'no-one opted', 'response'=>'No user opted to receive mail.');
        }
        $emailData->response = json_encode($response);
        $this->createEmailLog($emailData);
        return $response;
    }

    public function sendMail($emailData) {
        $email = new \SendGrid\Mail\Mail();

        $email->setFrom($emailData->from, $emailData->fromName);
        $email->setSubject($emailData->subject);
        if (is_array($emailData->to)) {
            $email->addTos($emailData->to);
        } else {
            $email->addTo($emailData->to, $emailData->toName);
        }
        $email->addContent($emailData->messageType, $emailData->message);

        $sendgrid = new \SendGrid(SENDGRID_API_KEY);
        $response = array();
        $response['message'] = 'Mail Send Successfully';
        try {
            $mailResponse = $sendgrid->send($email);
            $response['code'] = $mailResponse->statusCode();
            $response['response'] = $mailResponse->body();

            if ($response['code'] != 202) {
                $response['message'] = 'Error Sending Mail';
            }
        } catch (Exception $e) {
            $response['code'] = '417';
            $response['message'] = $e->getMessage();
        }
        return $response;

        //return array('code'=>202, 'message'=>'Mail sent successfully', 'response'=>'This is message response');
    }
}
?>
