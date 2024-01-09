<?php
require_once (DB_MODEL.'ResetPassword.php');

class ResetPasswordController extends BaseController {

    public function getModel() {
        return "ResetPassword";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT * FROM reset_password";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'userId' => array('Label'=>'User Id', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'user_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'token' => array('Label'=>'Token', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'token', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'createdAt' => array('Label'=>'Created At', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'createdFrom' => array('Label'=>'Created From', 'Style'=>TEXTFIELD, 'dbFieldName'=>'created_from', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'expiresAt' => array('Label'=>'Expires At', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'expires_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'closesAt' => array('Label'=>'Closes At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'closes_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Reset Password',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
        );
    }

    public function getTopFilters() {
        /*
        if ($this->getUser()->id == 1) {
            return array(
                'sent_date'=>array('Label'=>'Sent Date', 'Style'=>DATEFILTER)
            );
        } else {
            return array(
                'sent_date'=>array('Label'=>'Sent Date', 'Style'=>DATEFILTER)
            );
        }
        */
        return array(
            'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERSQL),
            'created_at'=>array('Label'=>'Created At', 'Style'=>DATEFILTER),
            'expires_at'=>array('Label'=>'Expires At', 'Style'=>DATEFILTER),
            'closes_at'=>array('Label'=>'Closes At', 'Style'=>DATEFILTER)
        );
    }
}
?>
