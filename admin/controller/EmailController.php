<?php
require_once (DB_MODEL.'Email.php');
require_once (DB_MODEL.'Organization.php');

class EmailController extends BaseController {

    public function getModel() {
        return "Email";
    }

    public function getSqlForTable($type) {
        $startDate = gmdate('Y-m-d', strtotime('-7 days'));
        $sql = "SELECT `id`, `from`, `to`, `bcc`, `subject`, `message`, `response`, `application`, `is_read`,";
        $sql .= " DATE(sent_date) AS date, TIME(sent_date) AS time FROM email";
        $sql .= " WHERE DATE(sent_date)>'".$startDate."' AND organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'from' => array('Label'=>'From', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'from', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'to' => array('Label'=>'To', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'to', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'bcc' => array('Label'=>'Bcc', 'Style'=>TEXTFIELD, 'dbFieldName'=>'bcc', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'subject' => array('Label'=>'Subject', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'subject', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'message' => array('Label'=>'Message', 'Style'=>TEXTAREA, 'Rows'=>'5', 'Cols'=>'50', 'Required'=>REQUIRED, 'dbFieldName'=>'message', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'response' => array('Label'=>'Response', 'Style'=>TEXTFIELD, 'dbFieldName'=>'response', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'application' => array('Label'=>'Application', 'Style'=>TEXTFIELD, 'dbFieldName'=>'application', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'sentDate' => array('Label'=>'Sent Date', 'Style'=>DATE, 'Required'=>REQUIRED, 'dbFieldName'=>'sent_date', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Notifications',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
        );
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'))
        );
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $topOptions = $this->getTopOptions();
        $sql = $this->getSqlForTable($type);
        $dbcolumns = $this->getDbFields();
        include VIEW.'emailNotificationView.php';
    }

    public static function getUnreadNotificationNumber() {
        if ($_SESSION['roleId'] > 3) {
            return Email::getUnreadNotificationNumber($_SESSION['organizationIdList']);
        }
        return 0;
    }
}
?>
