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
        $emailNotificationSubject = array('OfflineAlerts'=>"'Mirador Alert – Dispenser Offline'",
                                        'LiquidAlerts'=>"'Mirador Alert – Low Liquid Level', 'Mirador Alert – Critical Liquid Level'",
                                        'BatteryAlerts'=>"'Mirador Alert – Low Battery Level', 'Mirador Alert – Critical Battery Level'",
                                        'TagAlerts'=>"'Mirador Alert – Tag Expiration Weekly Digest', 'Mirador Alert – Disabled Tags Weekly Digest'");
        $sql = $this->getSqlForTable($type);
        if ($ajax) {
            if (isset($params['notificationType'])) {
                $conn = DbUtil::connect();

                if (!empty($params['notificationType'])) {
                    $sql .= " AND subject in (".$emailNotificationSubject[$params['notificationType']].")";
                }
                if (!empty($params['notificationShort'])) {
                    $sql .= " ORDER BY sent_date ".$params['notificationShort'];
                }
                $notificationHtml = "";
                $notificationRes = DbUtil::getSelectResult($conn, $sql);
                $dateArr = array();

                while ($notificationRec = $notificationRes->fetch_assoc()) {
                    if (!in_array($notificationRec['date'], $dateArr)) {
                        $notificationHtml .= '<div class="time-label">';
                        $notificationHtml .= '<span class="bg-color">'.$notificationRec['date'].'</span>';
                        $notificationHtml .= '</div>';
                    }
                    array_push($dateArr, $notificationRec['date']);
                    $notificationHtml .= '<div>';
                    if (!in_array($_SESSION['role'], BaseController::$ADMIN_ROLES)) {
                        $notificationHtml .= '<span id="notificationRead'.$notificationRec['id'].'" class="d-none">'.$notificationRec['is_read'].'</span>';
                    }
                    $notificationHtml .= '<i class="fas fa-envelope bg-color"></i>';
                    $notificationHtml .= '<div class="timeline-item">';
                    $notificationHtml .= '<span class="time"><i class="fas fa-clock"></i>&nbsp;'.date("H:i", strtotime($notificationRec['time'])).'</span>';
                    $notificationHtml .= '<h3 class="timeline-header"><span class="color-blue">'.$notificationRec['subject'].'</span></h3>';
                    $notificationHtml .= '<div class="timeline-body">';
                    if (strlen($notificationRec['message']) > 150) {
                        $notificationHtml .= '<span id="dots'.$notificationRec['id'].'">'.$notificationRec['subject'].'</span>';
                        $notificationHtml .= '<span id="showCompleteMessage'.$notificationRec['id'].'" style="display: none;">'.$notificationRec['message'].'</span>';
                        $notificationHtml .= '</div>';
                        $notificationHtml .= '<div class="timeline-footer">';
                        $notificationHtml .= '<a id="readMoreBtn'.$notificationRec['id'].'" class="btn btn-dark" onclick="showMessage('.$notificationRec['id'].')">Read</a>';
                        $notificationHtml .= '<a id="readLessBtn'.$notificationRec['id'].'" class="btn btn-dark" onclick="showMessage('.$notificationRec['id'].')" style="display: none;">Hide</a>';
                        $notificationHtml .= '</div>';
                    } else { $notificationHtml .= $notificationRec['message']."</div>"; }
                    $notificationHtml .= '</div>';
                    $notificationHtml .= '</div>';
                }

                $response['notifications'] = $notificationHtml;
            } else if (isset($params['readNotification'])) {
                $notificationId = "";
                if (!empty($params['notificationId'])) {
                    $notificationId = $params['notificationId'];
                }
                $response = Email::updateReadNotification($_SESSION['organizationIdList'], $_SESSION['userId'], $notificationId);
            } else if (isset($params['unreadNotification'])) {
                $response = $this->getUnreadNotificationNumber();
                $_SESSION['emailNotificationUnRead'] = $response;
            }
            echo json_encode(array('success'=>1, 'data'=>$response));
        } else {
            $topOptions = $this->getTopOptions();
            $dbcolumns = $this->getDbFields();
            include VIEW.'emailNotificationView.php';
        }
    }

    public static function getUnreadNotificationNumber() {
        if (!in_array($_SESSION['role'], BaseController::$ADMIN_ROLES)) {
            return Email::getUnreadNotificationNumber($_SESSION['organizationIdList'], $_SESSION['userId']);
        }
        return 0;
    }
}
?>
