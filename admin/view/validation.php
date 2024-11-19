<?php
class Validation {

    public function validateEmail($str) {
        if (is_null($str)) {
            return false;
        }

        $emailChars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@.+-_~';
        $str = trim(strtolower($str));

        //no email can be less than five characters long
        if (strlen($str) < 5) {
            return false;
        }

        //if the @ and a . are consecutive, it is invalid
        if (strpos($str, '@.') !== false) {
            return false;
        }

        //if it contains a comma, semicolon, or space, it is invalid
        if (strpos($str, ',') !== false) {
            return false;
        }

        if (strpos($str, ';') !== false) {
            return false;
        }

        if (strpos($str, ' ') !== false) {
            return false;
        }

        //check for ..
        if (strpos($str, '..') !== false) {
            return false;
        }

        for ($i=0; $i<strlen($str); $i++) {
            $ch = substr($str, $i, 1);
            if (strpos($emailChars, $ch) === false) {
                return false;
            }
        }

        //if it doesn't have exactly 1 @ it is invalid
        $tmp = str_replace('@', '', $str);
        if (strlen($tmp) !== strlen($str)-1) {
            return false;
        }

        //if it ends in . it is invalid
        $ch = substr($str, strlen($str)-1, 1);
        if ($ch == '.') {
            return false;
        }

        //if it doesn't have at least 1 . after the @ it is invalid
        $tmp = substr($str, strpos($str, '@'));
        $foundDot = strpos($tmp, '.');

        if ($foundDot === false) {
            return false; //anything else to check, add here //check for restricted characters
        }

        $filteredEmail = filter_var($str, FILTER_VALIDATE_EMAIL);
        if ($filteredEmail != $str) {
            return false;
        }
        return true;
    }

    public function validatePassword($str) {
        $pattern = "/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*]).{8,16}$/";
        if (empty(trim($str)) || !preg_match($pattern, trim($str))) {
            return false;
        }
        return true;
    }

    public function validateEmpty($str) {
        $str = trim($str);
        if (strlen(trim($str)) == 0) {
            return false;
        }
        return true;
    }

    public function validatePhoneNumber($str) {
        $pattern = "/^[0-9]{10}$/";
        if (empty(trim($str)) || !preg_match($pattern, trim($str))) {
            return false;
        }
        return true;
    }

    public function validateNumber($str) {
        if (empty($str) || !preg_match("/^[0-9]+$/", trim($str))) {
            return false;
        }
        return true;
    }

    public function validateZipCode($str) {
        if (empty($str) || !preg_match("/^[0-9a-zA-Z-]*$/", trim($str))) {
            return false;
        }
        return true;
    }

    public function validateDeviceId($str) {
        if (empty($str) || !preg_match("/^([0-9A-Fa-f:]){17}$/", trim($str))) {
            return false;
        }
        return true;
    }

    public function isValidSSID($str) {
        if (empty($str) || !preg_match("/^[\x20-\x7E]{1,32}$/", trim($str))) {
            return false;
        }
        return true;
    }

    public function validateAlphaNumeric($str) {
        if (empty($str) || !preg_match("/^[0-9a-zA-Z]*$/", trim($str))) {
            return false;
        }
        return true;
    }

    public function validateAlphaNumericSpecial($str) {
        if (empty($str) || !preg_match("/^[0-9a-zA-Z ._-]*$/", trim($str))) {
            return false;
        }
        return true;
    }

    public static function getSiteMessageArr() {
        $messages = array();
        $messages['errorServer'] = 'Server not Available.';
        $messages['errorWorng'] = 'Someting wrong, please try again later';
        $messages['errorRequest'] = 'Invalid Request.';
        $messages['401-403'] = 'The request requires user authentication OR Server Refused It!';
        $messages['500'] = 'Internal Server Error!';
        $messages['405'] = 'Invalid Method';

        $messages['errorName'] = 'Please enter valid name.';
        $messages['errorFirstName'] = 'Please enter valid first name.';
        $messages['errorLastName'] = 'Please enter valid last name.';
        $messages['errorEmail'] = 'Please enter valid email address.';
        $messages['errorPassword'] = 'Your password must be at least 8 characters long, contain at least one number, one special character from "!@#$%^&*", one uppercase and one lowercase letters.';
        $messages['maxFailedAttempt'] = 'Maximum invalid attempts exceeded. These credentials have been blocked. Please contact the Mirador team for further assistance.';
        $messages['errorEmailPassword'] = 'Please enter valid email address and password.';
        $messages['errorConfirmPassword'] = 'Confirm password do not match with password.';
        $messages['errorSubject'] = 'Please enter valid subject.';
        $messages['errorAddressType'] = 'Please select type of address';
        $messages['errorAddress'] = "Please enter valid Address.";
        $messages['errorApt'] = 'Please enter valid APT#.';
        $messages['errorCity'] = 'Please enter valid city.';
        $messages['errorState'] = 'Please enter valid state.';
        $messages['errorZipCode'] = 'Please enter valid zip.';
        $messages['errorPhoneNumber'] = 'Please enter valid phone number.';
        $messages['errorMessage'] = 'Please enter valid message.';

        $messages['errorEmailNotExist'] = 'Email does not exist.';
        $messages['errorUapdateEmailExist'] = 'Email Already exists.';
        $messages['errorEmailExist'] = 'Email already registered, Please login.';
        $messages['errorLoginPassword'] = 'Please enter password.';
        $messages['errorLoginEmailNotExist'] = 'Email address is not registered in our system. To create a new account.';
        $messages['errorResetPassToken'] = 'Token is mandatory.';
        $messages['forgotPasswordThanks'] = 'Send Link in Mail for Reset Password to your Email Address [EMAIL].<br /> This link is valid for next 2 Hours.';
        //$messages['errorSearchMimmum'] = 'Type at least 3 characters.';
        //$messages['errorSearchEmpty'] = 'Please enter valid search term minimum 3 letters.';

        $messages['changePassword'] = 'Password has been changed successfully';
        return $messages;
    }

    public static function getSiteMessage($key) {
        $messages = Validation::getSiteMessageArr();
        if (isset($messages[$key]) && !empty($messages[$key])) {
            return $messages[$key];
        } else {
            return $key;
        }
    }
}
?>