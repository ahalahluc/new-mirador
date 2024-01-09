<?php
require_once (DB_MODEL.'ResetPassword.php');
require_once (SERVICE.'EmailService.php');

class Util {

    public static $alphaNumerals = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789 -/';

    public static function getIpAddress() {
        $ipaddress = "";
        if (isset($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] != "") {
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        } else if (isset($_SERVER['HTTP_X_FORWARDED_FOR']) && $_SERVER['HTTP_X_FORWARDED_FOR'] != "") {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else if (getenv('HTTP_X_FORWARDED_FOR') && trim(getenv('HTTP_X_FORWARDED_FOR')) != "") {
            $ipaddress = getenv('HTTP_X_FORWARD_FOR');
        }
        return $ipaddress;
    }

    public static function sendForgotPasswordEmail($user) {
        $token = md5($user->email).rand(10,9999);
        $resetPasswordLink = BASE_ADMIN.'resetPassword?token='.$token;

        $message = file_get_contents(VIEW."resetPasswordEmailTemplate.html");
        $message = str_replace('##FIRSTNAME##', $user->firstName, $message);
        $message = str_replace('##RESETPASSWORDLINK##', $resetPasswordLink, $message);

        $emailData = new stdClass();
        $emailData->to = $user->email;
        $emailData->toName = $user->firstName.' '.$user->lastName;
        $emailData->from = FROM_EMAIL_ADDERSS;
        $emailData->fromName = EMAIL_FROM_NAME;
        $emailData->subject = "Mirador Password Reset Request Received";
        $emailData->messageType = EMAIL_MESSAGE_TYPE;
        $emailData->message = $message;

        $mailSend = new EmailService();
        $mailResponse = $mailSend->sendMail($emailData);

        if ($mailResponse['code'] == 202) {
            $resetPassword = ResetPassword::get(-1);
            $resetPassword->userId = $user->id;
            $resetPassword->token = $token;
            $resetPassword->createdAt = gmdate('Y-m-d H:i:s');
            $resetPassword->expiresAt = gmdate('Y-m-d H:i:s', strtotime('+1 hours'));
            $resetPassword->save();
        }
        return $mailResponse;
    }

    public static function sendUserWelcomeEmail($user) {
        $token = md5($user->email).rand(10,9999);
        $resetPasswordLink = BASE_ADMIN.'resetPassword?token='.$token;

        $message = file_get_contents(VIEW."userWelcomeEmailTemplate.html");
        $message = str_replace('##FIRSTNAME##', $user->firstName, $message);
        $message = str_replace('##RESETPASSWORDLINK##', $resetPasswordLink, $message);
        $message = str_replace('##EMAIL##', $user->email, $message);

        $emailData = new stdClass();
        $emailData->to = $user->email;
        $emailData->toName = $user->firstName.' '.$user->lastName;
        $emailData->from = FROM_EMAIL_ADDERSS;
        $emailData->fromName = EMAIL_FROM_NAME;
        $emailData->subject = "Welcome! Confirm Your Mirador Account";
        $emailData->messageType = EMAIL_MESSAGE_TYPE;
        $emailData->message = $message;

        $mailSend = new EmailService();
        $mailResponse = $mailSend->sendMail($emailData);

        if ($mailResponse['code'] == 202) {
            $resetPassword = ResetPassword::get(-1);
            $resetPassword->userId = $user->id;
            $resetPassword->token = $token;
            $resetPassword->createdAt = gmdate('Y-m-d H:i:s');
            $resetPassword->expiresAt = gmdate('Y-m-d H:i:s', strtotime('+1 hours'));
            $resetPassword->save();
        }
        return $mailResponse;
    }

    public static function makeUrl($name) {
        if(is_null($name) || $name=='') {
            return '';
        }
        $url = trim($name);
        $finalUrl = '';
        //strip all non-alphas EXCEPT spaces
        for ($i=0; $i<strlen($url); $i++) {
            $ch = substr($url, $i, 1);
            if (strpos(self::$alphaNumerals, $ch) !== false) {
                $finalUrl .= $ch;
            }
        }
        //now replace all spaces with hyphens
        $finalUrl = str_replace(" ", "-", $finalUrl);
        //don't have two consecutive hyphens
        while (strpos($finalUrl, "--") !== false) {
            $finalUrl = str_replace("--", "-", $finalUrl);
        }
        //make sure we're within the 150 char limit
        $finalUrl = substr($finalUrl, 0, 150);
        return $finalUrl;
    }

    public static function getSqlConditionalOperator($sql) {
        if (strpos($sql, "WHERE") !== false || strpos($sql, "where") !== false) {
            return ' and ';
        } else {
            return ' where ';
        }
    }
}
?>
