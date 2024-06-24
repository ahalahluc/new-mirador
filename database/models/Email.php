<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class Email extends BaseModel {

    public static $tableName = 'email';
    public static $fieldMap = array('id'=>'id', 'from'=>'from', 'to'=>'to', 'bcc'=>'bcc', 'subject'=>'subject', 'message'=>'message', 'response'=>'response',
        'organizationId'=>'organization_id', 'application'=>'application', 'isRead'=>'is_read', 'sentDate'=>'sent_date');

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $from
    **/
    var $from;
    /**
    *@var $to
    **/
    var $to;
    /**
    *@var $bcc
    **/
    var $bcc;
    /**
    *@var $subject
    **/
    var $subject;
    /**
    *@var $message
    **/
    var $message;
    /**
    *@var $response
    **/
    var $response;
    /**
    *@var $organizationId
    **/
    var $organizationId;
    /**
    *@var $application
    **/
    var $application;
    /**
    *@var $isRead
    **/
    var $isRead;
    /**
    *@var $sentDate
    **/
    var $sentDate;

    public function __construct($values = array()) {
        foreach ($values as $k => $v) {
            $this->$k = $v;
        }
        return $this;
    }

    public static function getTableName() {
        return self::$tableName;
    }

    public static function getFieldMap() {
        return self::$fieldMap;
    }

    /**
     *initializes an Email object
     *validates that all necessary field values are provided
     *@param $id integer the Email id; pass an id <0 to get an empty Email object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['from'])
                && isset($values['to'])
                && isset($values['subject'])
                && isset($values['message'])
                && isset($values['organizationId'])
                && isset($values['sentDate'])
            ) {
                $email = new Email($values);
                return $email;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new Email; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT email.id, email.from, email.to, email.bcc, email.subject, email.message, email.response, organization.name AS organization_id,";
            $sql .= " email.application, email.is_read, email.sent_date FROM ".self::$tableName;
            $sql .= " LEFT JOIN organization ON orgnaization.id=email.organization_id";
            $sql .= " WHERE email.id=".$id;
        } else {
            $sql = "SELECT * FROM ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new Email);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the email
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT email.id, email.from, email.to, email.bcc, email.subject, email.message, email.response, organization.name as organization_id,";
            $sql .= " email.application, email.is_read, email.sent_date FROM ".self::$tableName;
            $sql .= " LEFT JOIN organization ON organization.id = email.organization_id";
            $sql .= " WHERE email.id=".$id;
        } else {
            $sql = "SELECT * FROM ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new Email);
    }

    /**
     *updates/insert the email in the database with the member variable values
     *@throws Exception if required fields are not populated
     */
    public function save() {
        /*if(!isset($this->userId) || empty($this->userId))
            throw new Exception("User Id is required!\n");*/
        //will we insert or update
        $insert = true;
        if ($this->id > 0) {
            $insert = false;
        }

        $conn = DbUtil::connect();

        if ($insert) {
            $sql = "insert into ".$this->getTableName()." (`from`, `to`, `bcc`, `subject`, `message`, `response`, `organization_id`, `application`, `sent_date`)\n";
            $sql .= "values ('".$this->from."', '".$this->to."', '".$this->bcc."', '".$this->subject."', '".mysqli_real_escape_string($conn, $this->message)."', '".mysqli_real_escape_string($conn, $this->response)."', ".$this->organizationId.", '".$this->application."', '".$this->sentDate."')\n";
        } else {
            if ($this->id && $this->id > 0) {
                $sql = "update ".$this->getTableName()." set ";
                $sql .= "`from`='".$this->from."', `to`='".$this->to."', `bcc`='".$this->bcc."', `subject`='".$this->subject."', `message`='".mysqli_real_escape_string($conn, $this->message)."', `response`='".mysqli_real_escape_string($conn, $this->response)."', `organization_id`=".$this->organizationId.", `application`='".$this->application."', `sent_date`='".$this->sentDate."'\n";
                if (isset($this->isRead)) {
                    $sql .= ", `is_read`=".$this->isRead;
                }
                $sql .= " where id=".$this->id."\n";
            } else {
                return 'Failed to perform Email operation, please verify your input.';
            }
        }

        $res = DbUtil::insertRecord($conn, $sql);
        if ($res !== true) {
            $res = $conn->error;
        } else if ($insert) {
            $this->id = $conn->insert_id;
        }
        mysqli_close($conn);
        return $res;
    }

    public static function getUnreadNotificationNumber($organizationIdsList, $userId) {
        $conn = DbUtil::connect();

        $startDate = gmdate('Y-m-d', strtotime('-7 days'));
        $sql = "SELECT COUNT(*) AS notificationCounter FROM email WHERE organization_id IN (".implode(',', $organizationIdsList).")";
        $sql .= " AND DATE(sent_date)>'".$startDate."' AND is_read NOT LIKE '%,".$userId.",%'";
        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $rec = $res->fetch_assoc()) {
            if (empty($rec['notificationCounter'])) {
                return 0;
            }
            return $rec['notificationCounter'];
        }
        return 0;
    }

    public static function updateReadNotification($organizationIdsList, $userId, $notificationId=null) {
        $conn = DbUtil::connect();

        $startDate = gmdate('Y-m-d', strtotime('-7 days'));
        $sql = "UPDATE email SET is_read=concat(is_read, '".$userId.",') WHERE organization_id IN (".implode(',', $organizationIdsList).")";
        $sql .= " AND DATE(sent_date)>'".$startDate."' AND is_read NOT LIKE '%,".$userId.",%'";
        if (!empty($notificationId)) {
            $sql .= " AND id=".$notificationId;
        }
        $res = DbUtil::insertRecord($conn, $sql);
        mysqli_close($conn);
        return true;
    }
}
?>
