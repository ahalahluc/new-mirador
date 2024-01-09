<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'ActivityAggregates.php';

class DispenserActivityAggregates extends BaseModel {

    public static $tableName = 'dispenser_activity_aggregates';
    public static $fieldMap = array('activityDate'=>'activity_date', 'organizationId'=>'organization_id', 'dispenserId'=>'dispenser_id', 'userId'=>'user_id', 'sanitization'=>'sanitization', 'missedOpportunity'=>'missed_opportunity');

    /**
    *@var $activityDate
    **/
    var $activityDate;
    /**
    *@var $organizationId
    **/
    var $organizationId;
    /**
    *@var $dispenserId
    **/
    var $dispenserId;
    /**
    *@var $userId
    **/
    var $userId;
    /**
    *@var $sanitization
    **/
    var $sanitization;
    /**
    *@var $missedOpportunity
    **/
    var $missedOpportunity;

    private static function agreegateCount($startDate, $endDate) {
        $count = 0;
        $sql = "SELECT count(*) as count FROM `dispenser_activity_aggregates` ";
        $sql .= " WHERE (activity_date BETWEEN '".$startDate."' AND '".$endDate."') ";
        $conn = DbUtil::connect();
        $res = DbUtil::getSelectResult($conn, $sql);

        if ($res !== false) {
            $row = $res->fetch_assoc();
            if (!empty($row['count']))
                $count = $row['count'];
        }
        return $count;
    }

    public function __construct($values = array()) {
        foreach($values as $k => $v)
            $this->$k = $v;
    }

    public static function getTableName() {
        return self::$tableName;
    }

    public static function getFieldMap() {
        return self::$fieldMap;
    }

    /**
     *initializes an DispenserActivityAggregates object
     *validates that all necessary field values are provided
     *@param $id integer the DispenserActivityAggregates id; pass an id <0 to get an empty DispenserActivityAggregates object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['activityDate'])
                && isset($values['organizationId'])
            ) {
                $dispenserActivityAggregates = new DispenserActivityAggregates($values);
                return $dispenserActivityAggregates;
            }//end if all required values are set
        }//end if $values is an array
        if (isset($id) && $id < 0)
            return new DispenserActivityAggregates;//return an empty object
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new DispenserActivityAggregates);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the dispenserActivityAggregates
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new DispenserActivityAggregates);
    }

    /**
     *updates/insert the dispenserActivityAggregates in the database with the member variable values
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
            $sql = "insert into ".$this->getTableName()." (`activity_date`, `organization_id`, `dispenser_id`, `user_id`, `sanitization`, `missed_opportunity`)\n";
            $sql.= "values ('".$this->activityDate."', '".$this->organizationId."', '".$this->dispenserId."', '".$this->userId."', '".$this->sanitization."', '".$this->missedOpportunity."')\n";
        }
        else {
            if ($this->id && $this->id > 0) {
                $sql = "update ".$this->getTableName()." set ";
                $sql.= "`activity_date`='".$this->activityDate."', `organization_id`='".$this->organizationId."', `dispenser_id`='".$this->dispenserId."', `user_id`='".$this->userId."', `sanitization`='".$this->sanitization."', `missed_opportunity`='".$this->missedOpportunity."'\n";
                $sql.= "where id=".$this->id."\n";
            } else {
                return 'Failed to perform DispenserActivityAggregates operation, please verify your input.';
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

    public static function populateAgreegate($startDate, $endDate) {
        $message = true;
        $count = self::agreegateCount($startDate, $endDate);
        if ($count > 0) {
            $message = $count.' Aggregates already exists between '.$startDate.' and '.$endDate;
        } else {
            $conn = DbUtil::connect();

            $sql = "INSERT INTO dispenser_activity_aggregates ";
            $sql .= " SELECT DATE(created_at) AS activity_date, organization_id, dispenser_id, user_id, SUM(CASE WHEN sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitization, ";
            $sql .= " SUM(CASE WHEN modified_at IS NOT NULL AND sanitized_at IS NULL THEN 1 ELSE 0 END) AS missedOpportunity";
            $sql .= " FROM dispenser_tag_activity";
            $sql .= " WHERE (created_at BETWEEN '".$startDate." 00:00:00' AND '".$endDate." 23:59:59' ) ";
            $sql .= " GROUP BY DATE(created_at), organization_id, dispenser_id, user_id";

            $res = DbUtil::insertRecord($conn, $sql);
            if ($res !== true) {
                $message = $conn->error;
            }
            mysqli_close($conn);
        }
        return $message;
    }

    public static function getDailySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT activity_date AS activityDate, SUM(sanitization) AS sanitizations ";
        $sql .= " FROM dispenser_activity_aggregates ";
        $sql .= " WHERE activity_date BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList))
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        if (!empty($dispenserIdsList))
            $sql .= " AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        $sql .= " GROUP BY activity_date ORDER BY activity_date ";
        $sql .= " LIMIT 10 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return SanitizationAggregates::renderResultSet($res, SanitizationAggregates::$fieldMap, new SanitizationAggregates);
    }

    public static function getWeeklySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, sanitizations ";
        $sql .= " FROM (SELECT WEEK(activity_date, 1) AS week_number, YEAR(activity_date) AS year_number, SUM(sanitization) AS sanitizations ";
        $sql .= " FROM dispenser_activity_aggregates ";
        $sql .= " WHERE activity_date BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList))
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        if (!empty($dispenserIdsList))
            $sql .= " AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        $sql .= " GROUP BY YEAR(activity_date), WEEK(activity_date, 1) ORDER BY YEAR(activity_date), WEEK(activity_date, 1)) AS complianceData";
        $sql .= " LIMIT 10 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return SanitizationAggregates::renderResultSet($res, SanitizationAggregates::$fieldMap, new SanitizationAggregates);
    }

    public static function getBiWeeklySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, (week_number*2) + 1),' Sunday'), '%x%v %W') AS activityDate, sanitizations ";
        $sql .= " FROM (SELECT WEEK(activity_date, 1) DIV 2 AS week_number, YEAR(activity_date) AS year_number, SUM(sanitization) AS sanitizations ";
        $sql .= " FROM dispenser_activity_aggregates ";
        $sql .= " WHERE activity_date BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList))
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        if (!empty($dispenserIdsList))
            $sql .= " AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        $sql .= " GROUP BY YEAR(activity_date), WEEK(activity_date, 1) DIV 2 ORDER BY YEAR(activity_date), WEEK(activity_date, 1) DIV 2) AS complianceData ";
        $sql .= " WHERE STR_TO_DATE(CONCAT(CONCAT(year_number, (week_number*2) + 1),' Sunday'), '%x%v %W') IS NOT NULL ";
        $sql .= " LIMIT 10 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return SanitizationAggregates::renderResultSet($res, SanitizationAggregates::$fieldMap, new SanitizationAggregates);
    }

    public static function getMonthlySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $userTagged=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, sanitizations ";
        $sql .= " FROM (SELECT MONTH(activity_date) AS month_number, YEAR(activity_date) AS year_number, SUM(sanitization) AS sanitizations ";
        $sql .= " FROM dispenser_activity_aggregates ";
        $sql .= " WHERE activity_date BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList))
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        if (!empty($dispenserIdsList))
            $sql .= " AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";

        if (!empty($userTagged)) {
            if ($userTagged == 'tagged') {
                $sql .= " AND user_id is not null ";
            } else if ($userTagged == 'untagged') {
                $sql .= " AND user_id is null ";
            }
        }
        $sql .= " GROUP BY YEAR(activity_date), MONTH(activity_date) ORDER BY YEAR(activity_date), MONTH(activity_date)) AS complianceData";
        $sql .= " LIMIT 12 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return SanitizationAggregates::renderResultSet($res, SanitizationAggregates::$fieldMap, new SanitizationAggregates);
    }
}

?>
