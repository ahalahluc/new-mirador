<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'ActivityAggregates.php';

class TagHistory extends BaseModel {

    public static $tableName = 'tag_history';
    public static $searchFields = "`id`";
    public static $fieldMap = array('id'=>'id', 'event'=>'event', 'organizationId'=>'organization_id', 'dispenserId'=>'dispenser_id', 'tagId'=>'tag_id',
        'userId'=>'user_id', 'dispenserGroupId'=>'dispenser_group_id', 'tagRssi'=>'tag_rssi', 'isCompliant'=>'is_compliant',
        'dispenserCompliantEvents'=>'dispenser_compliant_events', 'createdAt'=>'created_at');
    public static $dispenserCompliantEventsQry = "((event='Check In' AND dispenser_compliant_events in (1, 3)) OR (event='Check Out' AND dispenser_compliant_events in (2, 3)))";

    /**
    *@var $id
    **/
    var $id;
    /**
    *@var $event
    **/
    var $event;
    /**
    *@var $organizationId
    **/
    var $organizationId;
    /**
    *@var $dispenserId
    **/
    var $dispenserId;
    /**
    *@var $tagId
    **/
    var $tagId;
    /**
    *@var $userId
    **/
    var $userId;
    /**
    *@var $dispenserGroupId
    **/
    var $dispenserGroupId;
    /**
    *@var $tagRssi
    **/
    var $tagRssi;
    /**
    *@var $isCompliant
    **/
    var $isCompliant;
    /**
    *@var $dispenserCompliantEvents
    **/
    var $dispenserCompliantEvents;
    /**
    *@var $createdAt
    **/
    var $createdAt;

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
     *initializes an TagHistory object
     *validates that all necessary field values are provided
     *@param $id integer the TagHistory id; pass an id <0 to get an empty TagHistory object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['event'])
                && isset($values['organizationId'])
                && isset($values['dispenserId'])
                && isset($values['tagId'])
                && isset($values['createdAt'])
            ) {
                $tagHistory = new TagHistory($values);
                return $tagHistory;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new TagHistory; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT department.name AS departmentId, tag_history.id, o.name AS organizationId, d.name AS dispenserId,";
            $sql .= " CASE WHEN tag_history.event='Check In' THEN 'Entry' WHEN tag_history.event='Check Out' THEN 'Exit' ELSE tag_history.event END AS event,";
            $sql .= " dispenser_group.name as dispenserGroupId, t.name AS tagId, tag_history.tag_rssi AS tagRssi, tag_history.created_at AS createdAt,";
            $sql .= " CASE WHEN tag_history.user_id is not null THEN CONCAT(user.first_name, ' ', user.last_name) ELSE '' END AS userId, user_type.name AS userTypeId,";
            $sql .= " CASE WHEN tag_history.event!='Sanitized' AND tag_history.is_compliant=0 THEN 'NO' WHEN tag_history.event!='Sanitized' AND tag_history.is_compliant=1 THEN 'YES' END AS isCompliant,";
            $sql .= " CASE WHEN tag_history.dispenser_compliant_events=0 THEN 'None' WHEN tag_history.dispenser_compliant_events=1 THEN 'Entry Compliant'";
            $sql .= " WHEN tag_history.dispenser_compliant_events=2 THEN 'Exit Compliant' WHEN tag_history.dispenser_compliant_events=3 THEN 'Both' END AS dispenserCompliantEvents";
            $sql .= " FROM tag_history LEFT JOIN organization o ON o.id=tag_history.organization_id";
            $sql .= " LEFT JOIN dispenser d ON d.id=tag_history.dispenser_id";
            $sql .= " LEFT JOIN department ON department.id=d.department_id";
            $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=tag_history.dispenser_group_id";
            $sql .= " LEFT JOIN tag t ON t.id=tag_history.tag_id";
            $sql .= " LEFT JOIN user ON user.id=tag_history.user_id";
            $sql .= " LEFT JOIN user_type ON user_type.id=user.user_type_id";
            $sql .= " WHERE tag_history.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res) {
            $rec = $res->fetch_assoc();
            $recObj = (object) $rec;
            return $recObj;
        }
        return null;
    }

    /**
     *returns the tagHistory
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select tg.id, tg.event, o.name as organization_id,";
            $sql .= " CONCAT(d.name, ' (', d.serial_number, ')') as dispenser_id,";
            $sql .= " CONCAT(t.name, ' (', t.ble_badge, ')') as tag_id,";
            $sql .= " CONCAT(u.first_name, ' ', u.last_name) as user_id,";
            $sql .= " CASE WHEN tg.is_compliant=0 THEN 'NO' WHEN tg.is_compliant=1 THEN 'YES' END AS is_compliant,";
            $sql .= " CASE WHEN tg.dispenser_compliant_events=0 THEN 'None' WHEN tg.dispenser_compliant_events=1 THEN 'Entry Compliant'";
            $sql .= " WHEN tg.dispenser_compliant_events=2 THEN 'Exit Compliant' WHEN tg.dispenser_compliant_events=3 THEN 'Both' END AS dispenser_compliant_events,";
            $sql .= " tg.tag_rssi, tg.created_at from ".self::$tableName." tg";
            $sql .= " LEFT JOIN organization o ON o.id=tg.organization_id";
            $sql .= " LEFT JOIN dispenser d ON d.id=tg.dispenser_id";
            $sql .= " LEFT JOIN tag t ON t.id=tg.tag_id";
            $sql .= " LEFT JOIN user u ON u.id=tg.user_id";
            $sql .= " ORDER BY tg.created_at DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new TagHistory);
    }

    public static function getForList($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['event'])
                && isset($values['organizationId'])
                && isset($values['dispenserId'])
                && isset($values['tagId'])
                && isset($values['createdAt'])
            ) {
                $tagHistory = new TagHistory($values);
                return $tagHistory;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new TagHistory; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT department.name AS departmentId, tag_history.id, o.name AS organizationId, d.name AS dispenserId,";
            $sql .= " CASE WHEN tag_history.event='Check In' THEN 'Entry' WHEN tag_history.event='Check Out' THEN 'Exit' ELSE tag_history.event END AS event,";
            $sql .= " dispenser_group.name as dispenserGroupId, t.name AS tagId, tag_history.tag_rssi AS tagRssi, tag_history.created_at AS createdAt,";
            $sql .= " CASE WHEN tag_history.user_id is not null THEN CONCAT(user.first_name, ' ', user.last_name) ELSE '' END AS userId, user_type.name AS userTypeId,";
            $sql .= " CASE WHEN tag_history.event!='Sanitized' AND tag_history.is_compliant=0 THEN 'NO' WHEN tag_history.event!='Sanitized' AND tag_history.is_compliant=1 THEN 'YES' END AS isCompliant,";
            $sql .= " CASE WHEN tag_history.dispenser_compliant_events=0 THEN 'None' WHEN tag_history.dispenser_compliant_events=1 THEN 'Entry Compliant'";
            $sql .= " WHEN tag_history.dispenser_compliant_events=2 THEN 'Exit Compliant' WHEN tag_history.dispenser_compliant_events=3 THEN 'Both' END AS dispenserCompliantEvents";
            $sql .= " FROM tag_history LEFT JOIN organization o ON o.id=tag_history.organization_id";
            $sql .= " LEFT JOIN dispenser d ON d.id=tag_history.dispenser_id";
            $sql .= " LEFT JOIN department ON department.id=d.department_id";
            $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=tag_history.dispenser_group_id";
            $sql .= " LEFT JOIN tag t ON t.id=tag_history.tag_id";
            $sql .= " LEFT JOIN user ON user.id=tag_history.user_id";
            $sql .= " LEFT JOIN user_type ON user_type.id=user.user_type_id";
            $sql .= " WHERE tag_history.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res) {
            $rec = $res->fetch_assoc();
            $recObj = (object) $rec;
            return $recObj;
        }
        return null;
    }

    public static function updateEntryCompliantEvents($tagId, $dateTime) {
        $conn = DbUtil::connect();
        $sql = "UPDATE tag_history SET is_compliant=1 WHERE event='Check In' AND created_at >= '".$dateTime."' AND is_compliant=0 AND tag_id=".$tagId;
        $res = DbUtil::insertRecord($conn, $sql);
        mysqli_close($conn);
        return;
    }

    public static function updateExitCompliantEvents($tagId, $dateTime) {
        $conn = DbUtil::connect();
        $sql = "UPDATE tag_history SET is_compliant=1 WHERE event='Check Out' AND created_at >= '".$dateTime."' AND is_compliant=0 AND tag_id=".$tagId;
        $res = DbUtil::insertRecord($conn, $sql);
        mysqli_close($conn);
        return;
    }

    public static function getDailyAgreegates($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $departmentIdList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT created_at AS activityDate, COALESCE(FORMAT(((sanitizations / (sanitizations + missedOpportunities))*100), 2), 0) AS compliance ";
        $sql .= "FROM (SELECT DATE(tag_history.created_at) AS created_at, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS missedOpportunities ";
        $sql .= "FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        if (!empty($departmentIdList)) {
            $sql .= "LEFT JOIN dispenser ON dispenser.id=tag_history.dispenser_id ";
        }
        $sql .= "WHERE event!='Sanitized' AND DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList))
            $sql .= "AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= "AND tag_history.user_id IN (".implode(",", $userIdsList).") ";
        if (!empty($departmentIdList))
            $sql .= "AND dispenser.department_id IN (".implode(",", $departmentIdList).") ";
        $sql .= "GROUP BY DATE(tag_history.created_at) ORDER BY tag_history.created_at) AS complianceData ";
        $sql .= "LIMIT 10 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return ComplianceAggregates::renderResultSet($res, ComplianceAggregates::$fieldMap, new ComplianceAggregates);
    }

    public static function getWeeklyAgreegates($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $departmentIdList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, ";
        $sql .= "COALESCE(FORMAT(((sanitizations / (sanitizations + missedOpportunities))*100), 2), 0) AS compliance ";
        $sql .= "FROM (SELECT WEEK(tag_history.created_at, 1) AS week_number, YEAR(tag_history.created_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS missedOpportunities ";
        $sql .= "FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        if (!empty($departmentIdList)) {
            $sql .= "LEFT JOIN dispenser ON dispenser.id=tag_history.dispenser_id ";
        }
        $sql .= "WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND event!='Sanitized' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList))
            $sql .= "AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= "AND tag_history.user_id IN (".implode(",", $userIdsList).") ";
        if (!empty($departmentIdList))
            $sql .= "AND dispenser.department_id IN (".implode(",", $departmentIdList).") ";
        $sql .= "GROUP BY YEAR(tag_history.created_at), WEEK(tag_history.created_at, 1) ";
        $sql .= "ORDER BY YEAR(tag_history.created_at), WEEK(tag_history.created_at, 1)) AS complianceData ";
        $sql .= "LIMIT 10 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return ComplianceAggregates::renderResultSet($res, ComplianceAggregates::$fieldMap, new ComplianceAggregates);
    }

    public static function getBiWeeklyAgreegates($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $departmentIdList=null) {
        $response = array();
        $conn = DbUtil::connect();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, ";
        $sql .= "sanitizations, missedOpportunities ";
        $sql .= "FROM (SELECT WEEK(tag_history.created_at, 1) AS week_number, YEAR(tag_history.created_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS missedOpportunities ";
        $sql .= "FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        if (!empty($departmentIdList)) {
            $sql .= "LEFT JOIN dispenser ON dispenser.id=tag_history.dispenser_id ";
        }
        $sql .= "WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND event!='Sanitized' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList))
            $sql .= "AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= "AND tag_history.user_id IN (".implode(",", $userIdsList).") ";
        if (!empty($departmentIdList))
            $sql .= "AND dispenser.department_id IN (".implode(",", $departmentIdList).") ";
        $sql .= "GROUP BY YEAR(tag_history.created_at), WEEK(tag_history.created_at, 1) ";
        $sql .= "ORDER BY YEAR(tag_history.created_at), WEEK(tag_history.created_at, 1)) AS complianceData ";
        $sql .= "LIMIT 20 ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['sanitizations'][] = $rec['sanitizations'];
                $response['missedOpportunities'][] = $rec['missedOpportunities'];
            }
        }
        return $response;
    }

    public static function getMonthlyAgreegates($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $departmentIdList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, ";
        $sql .= "COALESCE(FORMAT(((sanitizations / (sanitizations + missedOpportunities))*100), 2), 0) AS compliance ";
        $sql .= "FROM (SELECT MONTH(tag_history.created_at) AS month_number, YEAR(tag_history.created_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS missedOpportunities ";
        $sql .= "FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        if (!empty($departmentIdList)) {
            $sql .= "LEFT JOIN dispenser ON dispenser.id=tag_history.dispenser_id ";
        }
        $sql .= "WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND event!='Sanitized' ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList))
            $sql .= "AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= "AND tag_history.user_id IN (".implode(",", $userIdsList).") ";
        if (!empty($departmentIdList))
            $sql .= "AND dispenser.department_id IN (".implode(",", $departmentIdList).") ";
        $sql .= "GROUP BY YEAR(tag_history.created_at), MONTH(tag_history.created_at) ";
        $sql .= "ORDER BY YEAR(tag_history.created_at), MONTH(tag_history.created_at)) AS complianceData ";
        $sql .= "LIMIT 12 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return ComplianceAggregates::renderResultSet($res, ComplianceAggregates::$fieldMap, new ComplianceAggregates);
    }

    public static function getMonthToDateCompliance($organizationIdsList, $utcStartDate=null, $userIdsList=null) {
        $conn = DbUtil::connect();
        $utcCurrentDate = $utcStartDate;
        if (empty($utcCurrentDate))
            $utcCurrentDate = gmdate('Y-m-d H:i:s');

        $sql = "SELECT COALESCE(FORMAT((compliance.compliant_events/(compliance.compliant_events+compliance.missed_opportunity_events))*100, 2), 0) AS complianceAverage";
        $sql .= " FROM (SELECT SUM(CASE WHEN is_compliant=1 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS compliant_events,";
        $sql .= " SUM(CASE WHEN is_compliant=0 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS missed_opportunity_events";
        $sql .= " FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id";
        $sql .= " WHERE (tag_history.created_at BETWEEN '".$utcCurrentDate."' - INTERVAL 1 MONTH AND '".$utcCurrentDate."') AND event!='Sanitized'";
        if (!empty($userIdsList)) {
            $sql .= " AND tag_history.user_id IN (".implode(',', $userIdsList).")";
        }
        $sql .= " AND tag_history.organization_id IN (".$organizationIdsList.") AND tag.organization_id IN (".$organizationIdsList.")) AS compliance";

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $complianceAverageRec = $res->fetch_assoc()) {
            if (empty($complianceAverageRec['complianceAverage'])) {
                return 0;
            }
            return $complianceAverageRec['complianceAverage'];
        }
        return 0;
    }

    public static function getMonthlyMissedOpportunitiesCount($startDate, $endDate, $organizationIdsList, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT SUM(CASE WHEN is_compliant=0 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS missedOpportunity";
        $sql .= " FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id";
        $sql .= " WHERE event!='Sanitized' AND DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= " AND tag_history.organization_id IN (".$organizationIdsList.")";
            $sql .= " AND tag.organization_id IN (".$organizationIdsList.")";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND tag_history.user_id IN (".implode(',', $userIdsList).")";
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $missedOpportunityCountRes = $res->fetch_assoc()) {
            if (empty($missedOpportunityCountRes['missedOpportunity'])) {
                return 0;
            }
            return $missedOpportunityCountRes['missedOpportunity'];
        }
        return 0;
    }

    public static function getCompliantEventsCount($organizationIdsList, $startDate, $endDate, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT SUM(CASE WHEN is_compliant=1 AND ".self::$dispenserCompliantEventsQry." AND DATE(tag_history.created_at)>='".$startDate."'";
        $sql .= " AND DATE(tag_history.created_at)<='".$endDate."' THEN 1 ELSE 0 END) AS compliantCount";
        $sql .= " FROM `tag_history` LEFT JOIN tag ON tag.id=tag_history.tag_id WHERE event!='Sanitized'";
        if (!empty($organizationIdsList)) {
            $sql .= " AND tag_history.organization_id IN (".$organizationIdsList.")";
            $sql .= " AND tag.organization_id IN (".$organizationIdsList.")";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND tag_history.user_id IN (".implode(',', $userIdsList).")";
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $sanitizationCount = $res->fetch_assoc()) {
            if (empty($sanitizationCount['compliantCount'])) {
                return 0;
            }
            return $sanitizationCount['compliantCount'];
        }
        return 0;
    }

    public static function getDailyComplianceByEntryExit($startDate, $endDate, $organizationIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT activityDate, ";
        $sql .= "COALESCE(ROUND(((roomEntryCompliant / (roomEntryCompliant + roomEntryMissedOpportunity))*100), 2), 0) AS roomEntryCompliance, ";
        $sql .= "COALESCE(ROUND(((roomExitCompliant / (roomExitCompliant + roomExitMissedOpportunity))*100), 2), 0) AS roomExitCompliance ";
        $sql .= "FROM (SELECT DATE(tag_history.created_at) AS activityDate, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND dispenser_compliant_events in (1, 3) AND event='Check In' THEN 1 ELSE 0 END) AS roomEntryCompliant, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND dispenser_compliant_events in (1, 3) AND event='Check In' THEN 1 ELSE 0 END) AS roomEntryMissedOpportunity, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND dispenser_compliant_events in (2, 3) AND event='Check Out' THEN 1 ELSE 0 END) AS roomExitCompliant, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND dispenser_compliant_events in (2, 3) AND event='Check Out' THEN 1 ELSE 0 END) AS roomExitMissedOpportunity ";
        $sql .= "FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        $sql .= "WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND tag_id IS NOT NULL ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND tag_history.user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= " GROUP BY DATE(tag_history.created_at) ORDER BY DATE(tag_history.created_at)) AS dispenseEvents ";
        $sql .= " LIMIT 10 ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['roomEntry'][] = $rec['roomEntryCompliance'];
                $response['roomExit'][] = $rec['roomExitCompliance'];
            }
        }
        return $response;
    }

    public static function getWeeklyComplianceByEntryExit($startDate, $endDate, $organizationIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, ";
        $sql .= "COALESCE(ROUND(((roomEntryCompliant / (roomEntryCompliant + roomEntryMissedOpportunity))*100), 2), 0) AS roomEntryCompliance, ";
        $sql .= "COALESCE(ROUND(((roomExitCompliant / (roomExitCompliant + roomExitMissedOpportunity))*100), 2), 0) AS roomExitCompliance ";
        $sql .= "FROM (SELECT WEEK(tag_history.created_at, 1) AS week_number, YEAR(tag_history.created_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND dispenser_compliant_events in (1, 3) AND event='Check In' THEN 1 ELSE 0 END) AS roomEntryCompliant, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND dispenser_compliant_events in (1, 3) AND event='Check In' THEN 1 ELSE 0 END) AS roomEntryMissedOpportunity, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND dispenser_compliant_events in (2, 3) AND event='Check Out' THEN 1 ELSE 0 END) AS roomExitCompliant, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND dispenser_compliant_events in (2, 3) AND event='Check Out' THEN 1 ELSE 0 END) AS roomExitMissedOpportunity ";
        $sql .= "FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        $sql .= "WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND tag_id IS NOT NULL ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND tag_history.user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= "GROUP BY YEAR(tag_history.created_at), WEEK(tag_history.created_at, 1) ";
        $sql .= "ORDER BY YEAR(tag_history.created_at), WEEK(tag_history.created_at, 1)) AS dispenseEvents ";
        $sql .= "LIMIT 10 ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['roomEntry'][] = $rec['roomEntryCompliance'];
                $response['roomExit'][] = $rec['roomExitCompliance'];
            }
        }
        return $response;
    }

    public static function getBiWeeklyComplianceByEntryExit($startDate, $endDate, $organizationIdsList=null, $userIdsList=null) {
        //return self::getWeeklyComplianceByEntryExit($startDate, $endDate, $organizationIdsList, $userIdsList, 20);
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, ";
        $sql .= "roomEntryCompliant, roomEntryMissedOpportunity, roomExitCompliant, roomExitMissedOpportunity ";
        $sql .= "FROM (SELECT WEEK(tag_history.created_at, 1) AS week_number, YEAR(tag_history.created_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND dispenser_compliant_events in (1, 3) AND event='Check In' THEN 1 ELSE 0 END) AS roomEntryCompliant, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND dispenser_compliant_events in (1, 3) AND event='Check In' THEN 1 ELSE 0 END) AS roomEntryMissedOpportunity, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND dispenser_compliant_events in (2, 3) AND event='Check Out' THEN 1 ELSE 0 END) AS roomExitCompliant, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND dispenser_compliant_events in (2, 3) AND event='Check Out' THEN 1 ELSE 0 END) AS roomExitMissedOpportunity ";
        $sql .= "FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        $sql .= "WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND tag_id IS NOT NULL ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND tag_history.user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= "GROUP BY YEAR(tag_history.created_at), WEEK(tag_history.created_at, 1) ";
        $sql .= "ORDER BY YEAR(tag_history.created_at), WEEK(tag_history.created_at, 1)) AS dispenseEvents ";
        $sql .= "LIMIT 20 ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['roomEntryCompliant'][] = $rec['roomEntryCompliant'];
                $response['roomEntryMissedOpportunity'][] = $rec['roomEntryMissedOpportunity'];
                $response['roomExitCompliant'][] = $rec['roomExitCompliant'];
                $response['roomExitMissedOpportunity'][] = $rec['roomExitMissedOpportunity'];
            }
        }
        return $response;
    }

    public static function getMonthlyComplianceByEntryExit($startDate, $endDate, $organizationIdsList, $userIdsList) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, ";
        $sql .= "COALESCE(ROUND(((roomEntryCompliant / (roomEntryCompliant + roomEntryMissedOpportunity))*100), 2), 0) AS roomEntryCompliance, ";
        $sql .= "COALESCE(ROUND(((roomExitCompliant / (roomExitCompliant + roomExitMissedOpportunity))*100), 2), 0) AS roomExitCompliance ";
        $sql .= "FROM (SELECT MONTH(tag_history.created_at) AS month_number, YEAR(tag_history.created_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND dispenser_compliant_events in (1, 3) AND event='Check In' THEN 1 ELSE 0 END) AS roomEntryCompliant, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND dispenser_compliant_events in (1, 3) AND event='Check In' THEN 1 ELSE 0 END) AS roomEntryMissedOpportunity, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND dispenser_compliant_events in (2, 3) AND event='Check Out' THEN 1 ELSE 0 END) AS roomExitCompliant, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND dispenser_compliant_events in (2, 3) AND event='Check Out' THEN 1 ELSE 0 END) AS roomExitMissedOpportunity ";
        $sql .= "FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        $sql .= "WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND tag_id IS NOT NULL ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND tag_history.user_id IN (".implode(',', $userIdsList).") ";
        }
        $sql .= "GROUP BY YEAR(tag_history.created_at), MONTH(tag_history.created_at) ";
        $sql .= "ORDER BY YEAR(tag_history.created_at), MONTH(tag_history.created_at)) AS dispenseEvents ";
        $sql .= "LIMIT 12 ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['roomEntry'][] = $rec['roomEntryCompliance'];
                $response['roomExit'][] = $rec['roomExitCompliance'];
            }
        }
        return $response;
    }

    public static function getDailySanitizationMissedOpportunities($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $dispenserGroupIdsList=null, $departmentIdList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT activityDate, sanitizations, missedOpportunities ";
        $sql .= "FROM (SELECT DATE(tag_history.created_at) AS activityDate, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS missedOpportunities ";
        $sql .= "FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        if (!empty($departmentIdList)) {
            $sql .= "LEFT JOIN dispenser ON dispenser.id=tag_history.dispenser_id ";
        }
        $sql .= "WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND event!='Sanitized' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList)) {
            $sql .= "AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        }
        if (!empty($dispenserGroupIdsList)) {
            $sql .= "AND dispenser_group_id IN (".implode(",", $dispenserGroupIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND tag_history.user_id IN (".implode(",", $userIdsList).") ";
        }
        if (!empty($departmentIdList)) {
            $sql .= "AND dispenser.department_id IN (".implode(",", $departmentIdList).") ";
        }
        $sql .= "GROUP BY DATE(tag_history.created_at) ORDER BY DATE(tag_history.created_at)) AS complianceData ";
        $sql .= "LIMIT 10";

        $res = DbUtil::getSelectResult($conn, $sql);
        return SanitizationMissedOpportunityAggregates::renderResultSet($res, SanitizationMissedOpportunityAggregates::$fieldMap, new SanitizationMissedOpportunityAggregates);
    }

    public static function getWeeklySanitizationMissedOpportunities($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $dispenserGroupIdsList=null, $departmentIdList=null, $limit=10) {
        $conn = DbUtil::connect();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, sanitizations, missedOpportunities ";
        $sql .= "FROM (SELECT WEEK(tag_history.created_at, 1) AS week_number, YEAR(tag_history.created_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS missedOpportunities ";
        $sql .= "FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        if (!empty($departmentIdList)) {
            $sql .= "LEFT JOIN dispenser ON dispenser.id=tag_history.dispenser_id ";
        }
        $sql .= "WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND event!='Sanitized' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList)) {
            $sql .= "AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        }
        if (!empty($dispenserGroupIdsList)) {
            $sql .= "AND dispenser_group_id IN (".implode(",", $dispenserGroupIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND tag_history.user_id IN (".implode(",", $userIdsList).") ";
        }
        if (!empty($departmentIdList)) {
            $sql .= "AND dispenser.department_id IN (".implode(",", $departmentIdList).") ";
        }
        $sql .= "GROUP BY YEAR(tag_history.created_at), WEEK(tag_history.created_at, 1) ";
        $sql .= "ORDER BY YEAR(tag_history.created_at), WEEK(tag_history.created_at, 1)) AS complianceData ";
        $sql .= "LIMIT ".$limit;

        $res = DbUtil::getSelectResult($conn, $sql);
        return SanitizationMissedOpportunityAggregates::renderResultSet($res, SanitizationMissedOpportunityAggregates::$fieldMap, new SanitizationMissedOpportunityAggregates);
    }

    public static function getBiWeeklySanitizationMissedOpportunities($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $dispenserGroupIdsList=null, $departmentIdList=null) {
        return self::getWeeklySanitizationMissedOpportunities($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList, $dispenserGroupIdsList, $departmentIdList, 20);
    }

    public static function getMonthlySanitizationMissedOpportunities($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $dispenserGroupIdsList=null, $departmentIdList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, sanitizations, ";
        $sql .= "missedOpportunities FROM (SELECT MONTH(tag_history.created_at) AS month_number, YEAR(tag_history.created_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN is_compliant=1 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN is_compliant=0 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS missedOpportunities ";
        $sql .= "FROM tag_history LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        if (!empty($departmentIdList)) {
            $sql .= "LEFT JOIN dispenser ON dispenser.id=tag_history.dispenser_id ";
        }
        $sql .= "WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND event!='Sanitized' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList)) {
            $sql .= "AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        }
        if (!empty($dispenserGroupIdsList)) {
            $sql .= "AND dispenser_group_id IN (".implode(",", $dispenserGroupIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND tag_history.user_id IN (".implode(",", $userIdsList).") ";
        }
        if (!empty($departmentIdList)) {
            $sql .= "AND dispenser.department_id IN (".implode(",", $departmentIdList).") ";
        }

        $sql .= "GROUP BY YEAR(tag_history.created_at), MONTH(tag_history.created_at) ";
        $sql .= "ORDER BY YEAR(tag_history.created_at), MONTH(tag_history.created_at)) AS complianceData ";
        $sql .= "LIMIT 12 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return SanitizationMissedOpportunityAggregates::renderResultSet($res, SanitizationMissedOpportunityAggregates::$fieldMap, new SanitizationMissedOpportunityAggregates);
    }

    public static function getMonthlyMissedOpportunities($startDate, $endDate, $organizationIdsList=null, $departmentIdList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, missedOpportunities ";
        $sql .= "FROM (SELECT MONTH(tag_history.created_at) AS month_number, YEAR(tag_history.created_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN tag_history.is_compliant=0 AND ((tag_history.event='Check In' AND tag_history.dispenser_compliant_events in (1, 3)) OR (tag_history.event='Check Out' AND tag_history.dispenser_compliant_events in (2, 3))) THEN 1 ELSE 0 END) AS missedOpportunities ";
        $sql .= "FROM tag_history LEFT JOIN dispenser on dispenser.id=tag_history.dispenser_id ";
        $sql .= "LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        $sql .= "WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND tag_history.event!='Sanitized' AND tag_history.user_id IS NOT NULL ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($departmentIdList)) {
            $sql .= "AND dispenser.department_id IN (".implode(",", $departmentIdList).") ";
        }
        $sql .= "GROUP BY YEAR(tag_history.created_at), MONTH(tag_history.created_at) ";
        $sql .= "ORDER BY YEAR(tag_history.created_at), MONTH(tag_history.created_at)) AS complianceData ";
        $sql .= "LIMIT 12";

        $res = DbUtil::getSelectResult($conn, $sql);
        return MissedOpportunityAggregates::renderResultSet($res, MissedOpportunityAggregates::$fieldMap, new MissedOpportunityAggregates);
    }

    public static function getMissedOpportunitiesByDepartment($organizationIdsList, $userIdsList, $startDate, $endDate, $departmentIdList=null) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT (CASE WHEN department.name IS NULL THEN 'Default' ELSE department.name END) AS name, ";
        $sql .= "SUM(CASE WHEN tag_history.is_compliant=0 AND ((tag_history.event='Check In' AND tag_history.dispenser_compliant_events in (1, 3)) OR (tag_history.event='Check Out' AND tag_history.dispenser_compliant_events in (2, 3))) THEN 1 ELSE 0 END) AS missedopportunities ";
        $sql .= "FROM tag_history LEFT JOIN dispenser on dispenser.id=tag_history.dispenser_id ";
        $sql .= "LEFT JOIN tag ON tag.id=tag_history.tag_id ";
        $sql .= "LEFT JOIN department ON department.id=dispenser.department_id WHERE tag_history.event!='Sanitized' ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".$organizationIdsList.") ";
            $sql .= "AND tag.organization_id IN (".$organizationIdsList.") ";
        }
        if (!empty($startDate) && !empty($endDate)) {
            $sql .= "AND DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND tag_history.user_id IN (".implode(',', $userIdsList).") ";
        }
        if (!empty($departmentIdList)) {
            $sql .= "AND department.id IN (".implode(',', $departmentIdList).") ";
        }
        $sql .= "GROUP BY dispenser.department_id";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                if (!empty($rec['missedopportunities'])) {
                    $response['name'][] = $rec['name'];
                    $response['missedopportunities'][] = $rec['missedopportunities'];
                }
            }
        }
        return $response;
    }

    public static function getDailyDispenseEventsByDepartment($organizationIdsList, $userIdsList, $startDate, $endDate) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT activityDate, name, sanitizations FROM ";
        $sql .= "(SELECT DATE(tag_history.created_at) AS activityDate, ";
        $sql .= "(CASE WHEN department.name IS NULL THEN 'Default' ELSE department.name END) AS name, count(tag_history.id) AS sanitizations ";
        $sql .= "FROM tag_history LEFT JOIN dispenser on dispenser.id=tag_history.dispenser_id ";
        $sql .= "LEFT JOIN department ON department.id=dispenser.department_id ";
        $sql .= "LEFT JOIN tag ON tag.id=tag_history.tag_id WHERE tag_history.event='Sanitized' ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".$organizationIdsList.") ";
            $sql .= "AND tag.organization_id IN (".$organizationIdsList.") ";
        }
        if (!empty($startDate) && !empty($endDate)) {
            $sql .= "AND DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND tag_history.user_id IN (".implode(',', $userIdsList).") ";
        }
        $sql .= "GROUP BY dispenser.department_id, DATE(tag_history.created_at) ORDER BY DATE(tag_history.created_at)) AS complianceData ";
        $sql .= "LIMIT 10";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            $inc = 0;
            if ($res->num_rows > 0) {
                $response = array('activityDate'=>array());
                while ($rec = $res->fetch_assoc()) {
                    if (!empty($rec['sanitizations'])) {
                        if (in_array($rec['activityDate'], $response['activityDate'])) {
                            $inc--;
                        } else {
                            $response['activityDate'][] = $rec['activityDate'];
                        }
                        $response[$rec['name']][$inc] = $rec['sanitizations'];
                        $inc++;
                    }
                }
            }
        }
        return $response;
    }

    public static function getWeeklyDispenseEventsByDepartment($organizationIdsList, $userIdsList, $startDate, $endDate, $limit=10) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, name, sanitizations FROM ";
        $sql .= "(SELECT WEEK(tag_history.created_at, 1) AS week_number, YEAR(tag_history.created_at) AS year_number, ";
        $sql .= "(CASE WHEN department.name IS NULL THEN 'Default' ELSE department.name END) AS name, count(tag_history.id) AS sanitizations ";
        $sql .= "FROM tag_history LEFT JOIN dispenser on dispenser.id=tag_history.dispenser_id ";
        $sql .= "LEFT JOIN department ON department.id=dispenser.department_id ";
        $sql .= "LEFT JOIN tag ON tag.id=tag_history.tag_id WHERE tag_history.event='Sanitized' ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".$organizationIdsList.") ";
            $sql .= "AND tag.organization_id IN (".$organizationIdsList.") ";
        }
        if (!empty($startDate) && !empty($endDate)) {
            $sql .= "AND DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND tag_history.user_id IN (".implode(',', $userIdsList).") ";
        }
        $sql .= "GROUP BY dispenser.department_id, YEAR(tag_history.created_at), WEEK(tag_history.created_at, 1) ";
        $sql .= "ORDER BY YEAR(tag_history.created_at), WEEK(tag_history.created_at, 1)) AS complianceData ";
        $sql .= "LIMIT ".$limit;

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            $inc = 0;
            if ($res->num_rows > 0) {
                $response = array('activityDate'=>array());
                while ($rec = $res->fetch_assoc()) {
                    if (!empty($rec['sanitizations'])) {
                        if (in_array($rec['activityDate'], $response['activityDate'])) {
                            $inc--;
                        } else {
                            $response['activityDate'][] = $rec['activityDate'];
                        }
                        $response[$rec['name']][$inc] = $rec['sanitizations'];
                        $inc++;
                    }
                }
            }
        }
        return $response;
    }

    public static function getBiWeeklyDispenseEventsByDepartment($organizationIdsList, $userIdsList, $startDate, $endDate) {
        return self::getWeeklyDispenseEventsByDepartment($organizationIdsList, $userIdsList, $startDate, $endDate, 20);
    }

    public static function getMonthlyDispenseEventsByDepartment($organizationIdsList, $userIdsList, $startDate, $endDate) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, name, sanitizations FROM ";
        $sql .= "(SELECT MONTH(tag_history.created_at) AS month_number, YEAR(tag_history.created_at) AS year_number, ";
        $sql .= "(CASE WHEN department.name IS NULL THEN 'Default' ELSE department.name END) AS name, count(tag_history.id) AS sanitizations ";
        $sql .= "FROM tag_history LEFT JOIN dispenser on dispenser.id=tag_history.dispenser_id ";
        $sql .= "LEFT JOIN department ON department.id=dispenser.department_id ";
        $sql .= "LEFT JOIN tag ON tag.id=tag_history.tag_id WHERE tag_history.event='Sanitized' ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND tag_history.organization_id IN (".$organizationIdsList.") ";
            $sql .= "AND tag.organization_id IN (".$organizationIdsList.") ";
        }
        if (!empty($startDate) && !empty($endDate)) {
            $sql .= "AND DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND tag_history.user_id IN (".implode(',', $userIdsList).") ";
        }
        $sql .= "GROUP BY dispenser.department_id, YEAR(tag_history.created_at), MONTH(tag_history.created_at)) AS complianceData";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            $inc = 0;
            if ($res->num_rows > 0) {
                $response = array('activityDate'=>array());
                while ($rec = $res->fetch_assoc()) {
                    if (!empty($rec['sanitizations'])) {
                        if (in_array($rec['activityDate'], $response['activityDate'])) {
                            $inc--;
                        } else {
                            $response['activityDate'][] = $rec['activityDate'];
                        }
                        $response[$rec['name']][$inc] = $rec['sanitizations'];
                        $inc++;
                    }
                }
            }
        }
        return $response;
    }

    public static function getMonthlySanitizationCount($startDate, $endDate, $organizationIdsList, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT SUM(CASE WHEN tag_history.event='Sanitized' THEN 1 ELSE 0 END) AS sanitizationCount";
        $sql .= " FROM `tag_history` LEFT JOIN dispenser ON dispenser.id=tag_history.dispenser_id";
        $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id";
        $sql .= " LEFT JOIN tag ON tag.id=tag_history.tag_id";
        $sql .= " WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."'";
        if (!empty($organizationIdsList)) {
            $sql .= " AND tag_history.organization_id IN (".$organizationIdsList.")";
            $sql .= " AND tag.organization_id IN (".$organizationIdsList.")";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND tag_history.user_id IN (".implode(',', $userIdsList).")";
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $sanitizationCount = $res->fetch_assoc()) {
            if (empty($sanitizationCount['sanitizationCount'])) {
                return 0;
            }
            return $sanitizationCount['sanitizationCount'];
        }
        return 0;
    }

    public static function getMissedOpportunitiesByUser($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT CONCAT(complianceData.first_name, ' ', complianceData.last_name) AS name, missedOpportunities, ";
        $sql .= "COALESCE(ROUND(((sanitizations / (sanitizations + missedOpportunities))*100), 2), 0) AS compliance, userType, ";
        $sql .= "(SELECT created_at FROM tag_history WHERE user_id=userId AND event='Sanitized' ORDER BY created_at DESC LIMIT 1) AS lastDispenseEvent ";
        $sql .= "FROM (SELECT user.first_name, user.last_name, user.id AS userId, user_type.name as userType, ";
        $sql .= "SUM(CASE WHEN th.is_compliant=1 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN th.is_compliant=0 AND ".self::$dispenserCompliantEventsQry." THEN 1 ELSE 0 END) AS missedOpportunities ";
        $sql .= "FROM tag_history as th LEFT JOIN user on user.id=th.user_id ";
        $sql .= "LEFT JOIN user_type ON user_type.id=user.user_type_id ";
        $sql .= "LEFT JOIN user_organization_department AS uod ON uod.user_id=th.user_id ";
        $sql .= "LEFT JOIN tag ON tag.id=th.tag_id ";
        $sql .= "WHERE DATE(th.created_at)>='".$startDate."' AND DATE(th.created_at)<='".$endDate."' ";
        $sql .= "AND th.event!='Sanitized' AND th.user_id is not null ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND th.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND uod.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList))
            $sql .= "AND th.dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= "AND th.user_id IN (".implode(",", $userIdsList).") ";
        $sql .= "GROUP BY th.user_id ORDER BY missedOpportunities) AS complianceData ";
        $sql .= "ORDER BY missedOpportunities DESC, compliance ASC, name ASC LIMIT 5 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return UserAggregates::renderResultSet($res, UserAggregates::$fieldMap, new UserAggregates);
    }

    public static function getTotalEventsCount($startDate, $endDate, $userIdsList) {
        $conn = DbUtil::connect();
        $totalEventsCount = 0;
        $sql = "SELECT COUNT(id) as totalEventsCount FROM tag_history WHERE DATE(created_at)>='".$startDate."' AND DATE(created_at)<='".$endDate."' AND event!='Sanitized'";
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        }
        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            $rec = $res->fetch_assoc();
            if (!empty($rec['totalEventsCount'])) {
                $totalEventsCount = $rec['totalEventsCount'];
            }
        }
        return $totalEventsCount;
    }

    public static function getDailyTotalEvents($startDate, $endDate, $organizationIdsList, $userIdsList) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT DATE(created_at) AS activityDate, COUNT(id) as totalEvents ";
        $sql .= "FROM tag_history WHERE event='Sanitized' AND DATE(created_at)>='".$startDate."' AND DATE(created_at)<='".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND user_id IN (".implode(",", $userIdsList).") ";
        }
        $sql .= "GROUP BY DATE(created_at) ORDER BY created_at ";
        $sql .= "LIMIT 10 ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['date'][] = $rec['activityDate'];
                $response['totalEvents'][] = $rec['totalEvents'];
            }
        }
        return $response;
    }

    public static function getWeeklyTotalEvents($startDate, $endDate, $organizationIdsList, $userIdsList, $limit=10) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, totalEventsCount AS totalEvents ";
        $sql .= "FROM (SELECT WEEK(created_at, 1) AS week_number, YEAR(created_at) AS year_number, COUNT(id) as totalEventsCount ";
        $sql .= "FROM tag_history WHERE DATE(created_at)>='".$startDate."' AND DATE(created_at)<='".$endDate."' AND event='Sanitized' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND user_id IN (".implode(",", $userIdsList).") ";
        }
        $sql .= "GROUP BY YEAR(created_at), WEEK(created_at, 1) ORDER BY YEAR(created_at), WEEK(created_at, 1)) AS totalEventsData LIMIT ".$limit;

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['date'][] = $rec['activityDate'];
                $response['totalEvents'][] = $rec['totalEvents'];
            }
        }
        return $response;
    }

    public static function getBiWeeklyTotalEvents($startDate, $endDate, $organizationIdsList, $userIdsList) {
        return self::getWeeklyTotalEvents($startDate, $endDate, $organizationIdsList, $userIdsList, 20);
    }

    public static function getMonthlyTotalEvents($startDate, $endDate, $organizationIdsList, $userIdsList) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, totalEventsCount AS totalEvents ";
        $sql .= "FROM (SELECT MONTH(created_at) AS month_number, YEAR(created_at) AS year_number, COUNT(id) as totalEventsCount ";
        $sql .= "FROM tag_history ";
        $sql .= "WHERE DATE(created_at)>='".$startDate."' AND DATE(created_at)<='".$endDate."' AND event='Sanitized' ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND user_id IN (".implode(",", $userIdsList).") ";
        }
        $sql .= "GROUP BY YEAR(created_at), MONTH(created_at) ORDER BY YEAR(created_at), MONTH(created_at)) AS complianceData LIMIT 12";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['date'][] = $rec['activityDate'];
                $response['totalEvents'][] = $rec['totalEvents'];
            }
        }
        return $response;
    }

    public static function getDispenseEventsByGroup($startDate, $endDate, $userIdsList) {
        $conn = DbUtil::connect();
        $responseData = array();
        $sql = "SELECT SUM(CASE WHEN liquid_threshold.dispenser_type=0 THEN 1 ELSE 0 END) AS sanitizeDispenserCount,";
        $sql .= " SUM(CASE WHEN liquid_threshold.dispenser_type=1 THEN 1 ELSE 0 END) AS soapDispenserCount,";
        $sql .= " dispenser_group.name FROM tag_history LEFT JOIN dispenser_group ON dispenser_group.id=tag_history.dispenser_group_id";
        $sql .= " LEFT JOIN dispenser on dispenser.id=tag_history.dispenser_id";
        $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id";
        $sql .= " WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND tag_history.event='Sanitized'";
        if (!empty($userIdsList)) {
            $sql .= " AND tag_history.user_id IN (".implode(",", $userIdsList).") ";
        }
        $sql .= " GROUP BY tag_history.dispenser_group_id";
        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                if (!empty($rec['sanitizeDispenserCount']) || !empty($rec['soapDispenserCount'])) {
                    $responseData['name'][] = $rec['name'];
                    $responseData['sanitizeDispenserCount'][] = $rec['sanitizeDispenserCount'];
                    $responseData['soapDispenserCount'][] = $rec['soapDispenserCount'];
                }
            }
        }
        return $responseData;
    }

    public static function getDispenseEventsByDept($startDate, $endDate, $userIdsList) {
        $conn = DbUtil::connect();
        $responseData = array();
        $sql = "SELECT SUM(CASE WHEN liquid_threshold.dispenser_type=0 THEN 1 ELSE 0 END) AS sanitizeDispenserCount,";
        $sql .= " SUM(CASE WHEN liquid_threshold.dispenser_type=1 THEN 1 ELSE 0 END) AS soapDispenserCount,";
        $sql .= " (CASE WHEN department.name IS NULL THEN 'Default' ELSE department.name END) AS name FROM tag_history";
        $sql .= " LEFT JOIN dispenser on dispenser.id=tag_history.dispenser_id";
        $sql .= " LEFT JOIN department ON department.id=dispenser.department_id ";
        $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id";
        $sql .= " WHERE DATE(tag_history.created_at)>='".$startDate."' AND DATE(tag_history.created_at)<='".$endDate."' AND tag_history.event='Sanitized'";
        if (!empty($userIdsList)) {
            $sql .= " AND tag_history.user_id IN (".implode(",", $userIdsList).") ";
        }
        $sql .= " GROUP BY department.id";
        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $responseData['name'][] = $rec['name'];
                $responseData['sanitizeDispenserCount'][] = $rec['sanitizeDispenserCount'];
                $responseData['soapDispenserCount'][] = $rec['soapDispenserCount'];
            }
        }
        return $responseData;
    }

    public static function globalSearch($className, $searchString, $organizationIdsList) {
        $conn = DbUtil::connect();
        $searchResult = array();

        $sql = "SELECT concat('".$className."', ' = ', `id`) AS `id`, `id` AS name";
        $sql .= " FROM tag_history WHERE organization_id IN (".implode(",", $organizationIdsList).") AND ";
        $sql .= " id LIKE '%".trim($searchString)."%' ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $searchResult[$rec['id']] = $rec['name'];
            }
        }
        return $searchResult;
    }
}
?>
