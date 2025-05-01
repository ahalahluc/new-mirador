<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'Tag.php';
include_once DB_MODEL.'ActivityAggregates.php';

class DispenserTagActivity extends BaseModel {

    public static $tableName = '`dispenser_tag_activity`';
    public static $fieldMap = array('id'=>'id', 'dispenserId'=>'dispenser_id', 'tagId'=>'tag_id', 'userId'=>'user_id',
        'dispenserGroupId'=>'dispenser_group_id', 'organizationId'=>'organization_id', 'sanitizedAt'=>'sanitized_at', 'sanitizedBy'=>'sanitized_by',
        'entryCompliant'=>'entry_compliant', 'exitCompliant'=>'exit_compliant', 'dispenserCompliantEvents'=>'dispenser_compliant_events',
        'lastSeenRssi'=>'last_seen_rssi', 'lastUpdatedAt'=>'last_updated_at', 'createdAt'=>'created_at', 'modifiedAt'=>'modified_at');

    /**
    *@var $id
    **/
    var $id;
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
    *@var $organizationId
    **/
    var $organizationId;
    /**
    *@var $sanitizedAt
    **/
    var $sanitizedAt;
    /**
    *@var $sanitizedBy
    **/
    var $sanitizedBy;
    /**
    *@var $entryCompliant
    **/
    var $entryCompliant;
    /**
    *@var $exitCompliant
    **/
    var $exitCompliant;
    /**
    *@var $dispenserCompliantEvents
    **/
    var $dispenserCompliantEvents;
    /**
    *@var $lastSeenRssi
    **/
    var $lastSeenRssi;
    /**
    *@var $lastUpdatedAt
    **/
    var $lastUpdatedAt;
    /**
    *@var $createdAt
    **/
    var $createdAt;
    /**
    *@var $modifiedAt
    **/
    var $modifiedAt;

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
     *initializes an DispenserTagActivity object
     *validates that all necessary field values are provided
     *@param $id integer the DispenserTagActivity id; pass an id <0 to get an empty DispenserTagActivity object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])
                && isset($values['dispenserId'])
                && isset($values['organizationId'])
            ) {
                $dispenserTagActivity = new DispenserTagActivity($values);
                return $dispenserTagActivity;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new DispenserTagActivity; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select dta.id, d.name as dispenser_id, t.name as tag_id,";
            $sql .= " CONCAT(u.first_name, ' ', u.last_name) as user_id,";
            $sql .= " o.name as organization_id, dta.sanitized_at, d1.name as sanitized_by, dta.last_updated_at, dta.created_at, dta.modified_at,";
            $sql .= " dta.last_seen_rssi, dta.entry_compliant, dta.exit_compliant, dta.dispenser_compliant_events";
            $sql .= " from ".self::$tableName." dta";
            $sql .= " LEFT JOIN dispenser d ON d.id = dta.dispenser_id";
            $sql .= " LEFT JOIN dispenser d1 ON d1.id = dta.sanitized_by";
            $sql .= " LEFT JOIN user u ON u.id = dta.user_id ";
            $sql .= " LEFT JOIN tag t ON t.id = dta.tag_id";
            $sql .= " LEFT JOIN organization o ON o.id = dta.organization_id";
            $sql .= " WHERE dta.id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        $list = parent::renderResultSet($res, self::$fieldMap, new DispenserTagActivity);
        if ($list !== false && !empty($list)) {
            return $list[0];
        }
        return null;
    }

    /**
     *returns the dispenserTagActivity
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select dta.id, d.name as dispenser_id, t.name as tag_id,";
            $sql .= " CONCAT(u.first_name, ' ', u.last_name) as user_id,";
            $sql .= " o.name as organization_id, dta.sanitized_at, d1.name as sanitized_by, dta.last_updated_at, dta.created_at, dta.modified_at,";
            $sql .= " dta.last_seen_rssi, dta.entry_compliant, dta.exit_compliant, dta.dispenser_compliant_events";
            $sql .= " from ".self::$tableName." dta";
            $sql .= " LEFT JOIN dispenser d ON d.id = dta.dispenser_id";
            $sql .= " LEFT JOIN dispenser d1 ON d1.id = dta.sanitized_by";
            $sql .= " LEFT JOIN user u ON u.id = dta.user_id ";
            $sql .= " LEFT JOIN tag t ON t.id = dta.tag_id";
            $sql .= " LEFT JOIN organization o ON o.id = dta.organization_id";
            $sql = " ORDER BY dta.created_at DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new DispenserTagActivity);
    }

    public static function getActiveDispenserTagActivitiesByMac($macAddress) {
        $conn = DbUtil::connect();
        $sql = "select * from ".self::$tableName;
        $sql .= " where tag_id in (select id from ".Tag::$tableName." where `mac_address`='".$macAddress."')";
        $sql .= " and modified_at is null";
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new DispenserTagActivity);
    }

    public static function getActiveDispenserTagActivitiesByDispenser($dispenseId, $excludeIds=null) {
        $conn = DbUtil::connect();
        $sql = "select * from ".self::$tableName;
        $sql .= " where dispenser_id=".$dispenseId;
        if (!empty($excludeIds)) {
            $sql .= " and id not in (".implode(",", $excludeIds).") ";
        }
        $sql .= " and modified_at is null";
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new DispenserTagActivity);
    }

    public static function getActiveDispenserTagActivitiesByDispenserGroup($dispenseGroupId, $excludeIds=null) {
        $conn = DbUtil::connect();
        $sql = "select * from ".self::$tableName;
        $sql .= " where dispenser_group_id=".$dispenseGroupId;
        if (!empty($excludeIds)) {
            $sql .= " and id not in (".implode(",", $excludeIds).") ";
        }
        $sql .= " and modified_at is null";
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new DispenserTagActivity);
    }

    /**
     *updates/insert the dispenserTagActivity in the database with the member variable values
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
            $sql = "insert into ".$this->getTableName()." (`dispenser_id`, `dispenser_group_id`, `organization_id`";
            if ($this->tagId) {
                $sql .= ", `tag_id`";
            }
            if ($this->userId) {
                $sql .= ", `user_id`";
            }
            if ($this->sanitizedAt) {
                $sql .= ", `sanitized_at`";
            }
            if ($this->sanitizedBy) {
                $sql .= ", `sanitized_by`";
            }
            if ($this->entryCompliant) {
                $sql .= ", `entry_compliant`";
            }
            if (isset($this->dispenserCompliantEvents)) {
                $sql .= ", `dispenser_compliant_events`";
            }
            if ($this->lastSeenRssi) {
                $sql .= ", `last_seen_rssi`";
            }
            if ($this->lastUpdatedAt) {
                $sql .= ", `last_updated_at`";
            }
            if ($this->modifiedAt) {
                $sql .= ", `modified_at`";
            }
            $sql .= ", `created_at`)\n";
            $sql .= "values (".$this->dispenserId.", ".$this->dispenserGroupId.", ".$this->organizationId;
            if ($this->tagId) {
                $sql .= ",".$this->tagId;
            }
            if ($this->userId) {
                $sql .=  ",'".$this->userId."'";
            }
            if ($this->sanitizedAt) {
                $sql .=  ",'".$this->sanitizedAt."'";
            }
            if ($this->sanitizedBy) {
                $sql .= ",".$this->sanitizedBy;
            }
            if ($this->entryCompliant) {
                $sql .= ",".$this->entryCompliant;
            }
            if (isset($this->dispenserCompliantEvents)) {
                $sql .= ",".$this->dispenserCompliantEvents;
            }
            if ($this->lastSeenRssi) {
                $sql .= ",'".$this->lastSeenRssi."'";
            }
            if ($this->lastUpdatedAt) {
                $sql .= ",'".$this->lastUpdatedAt."'";
            }
            if ($this->modifiedAt) {
                $sql .= ",'".$this->modifiedAt."'";
            }
            $sql .=  ",'".$this->createdAt."')\n";
        } else {
            if ($this->id && $this->id > 0) {
                $sql = "update ".$this->getTableName()." set ";
                $sql .= " `dispenser_id`=".$this->dispenserId;
                $sql .= ", `dispenser_group_id`=".$this->dispenserGroupId;
                if ($this->tagId) {
                    $sql .= ", `tag_id`=".$this->tagId;
                }
                if ($this->userId) {
                    $sql .= ", `user_id`=".$this->userId;
                }
                $sql .= ", `organization_id`=".$this->organizationId;
                if ($this->sanitizedAt) {
                    $sql .= ", `sanitized_at`='".$this->sanitizedAt."'";
                }
                if ($this->sanitizedBy) {
                    $sql .= ", `sanitized_by`=".$this->sanitizedBy;
                }
                if ($this->entryCompliant) {
                    $sql .= ", `entry_compliant`=".$this->entryCompliant;
                }
                if ($this->exitCompliant) {
                    $sql .= ", `exit_compliant`=".$this->exitCompliant;
                }
                if ($this->lastSeenRssi) {
                    $sql .= ", `last_seen_rssi`='".$this->lastSeenRssi."'";
                }
                if ($this->lastUpdatedAt) {
                    $sql .= ", `last_updated_at`='".$this->lastUpdatedAt."'";
                }
                if ($this->modifiedAt) {
                    $sql .= ", `modified_at`='".$this->modifiedAt."'";
                }
                $sql .= " where id=".$this->id."\n";
            } else {
                return 'Failed to perform DispenserTagActivity operation, please verify your input.';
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

    public static function getLastDispenserUsedByUser($userId) {
        $conn = DbUtil::connect();
        $sql = "SELECT d.name, dta.sanitized_at FROM dispenser_tag_activity dta LEFT JOIN dispenser d ON d.id=dta.dispenser_id";
        $sql .= " WHERE dta.user_id=".$userId." AND dta.sanitized_at is not null ORDER BY dta.id DESC LIMIT 1";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            return $res->fetch_assoc();
        }
        return "";
    }

    public static function getLastDispenseEvent($organizationIdsList, $userIdsList=null, $dispenserId=null, $tagId=null) {
        $conn = DbUtil::connect();
        $sql = "SELECT sanitized_at FROM dispenser_tag_activity WHERE sanitized_at is not null";

        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".$organizationIdsList.")";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(',', $userIdsList).")";
        }
        if (!empty($dispenserId)) {
            $sql .= " AND dispenser_id=".$dispenserId;
        }
        if (!empty($tagId)) {
            $sql .= " AND tag_id=".$tagId;
        }
        $sql .= " ORDER BY id DESC LIMIT 1";
        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            return $res->fetch_assoc();
        }
        return "";
    }

    public static function getDailyDispenseEventsByType($startDate, $endDate, $organizationIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT DATE(sanitized_at) AS activityDate, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND liquid_threshold.dispenser_type=0 THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND liquid_threshold.dispenser_type=1 THEN 1 ELSE 0 END) AS soaps ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
        $sql .= "LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id ";
        $sql .= "WHERE DATE(dispenser_tag_activity.sanitized_at)>='".$startDate."' AND DATE(dispenser_tag_activity.sanitized_at)<='".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND dispenser_tag_activity.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND dispenser_tag_activity.user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= "GROUP BY DATE(dispenser_tag_activity.sanitized_at) ORDER BY dispenser_tag_activity.sanitized_at ";
        $sql .= "LIMIT 10 ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['sanitizations'][] = $rec['sanitizations'];
                $response['soaps'][] = $rec['soaps'];
            }
        }
        return $response;
    }

    public static function getWeeklyDispenseEventsByType($startDate, $endDate, $organizationIdsList=null, $userIdsList=null, $limit=10) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, sanitizations, soaps ";
        $sql .= "FROM (SELECT WEEK(dispenser_tag_activity.sanitized_at, 1) AS week_number, YEAR(dispenser_tag_activity.sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND liquid_threshold.dispenser_type=0 THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND liquid_threshold.dispenser_type=1 THEN 1 ELSE 0 END) AS soaps ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
        $sql .= "LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id ";
        $sql .= "WHERE DATE(dispenser_tag_activity.sanitized_at)>='".$startDate."' AND DATE(dispenser_tag_activity.sanitized_at)<='".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND dispenser_tag_activity.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND dispenser_tag_activity.user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= "GROUP BY YEAR(dispenser_tag_activity.sanitized_at), WEEK(dispenser_tag_activity.sanitized_at, 1) ORDER BY YEAR(dispenser_tag_activity.sanitized_at), WEEK(dispenser_tag_activity.sanitized_at, 1)) AS dispenseEvents ";
        $sql .= "LIMIT ".$limit." ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['sanitizations'][] = $rec['sanitizations'];
                $response['soaps'][] = $rec['soaps'];
            }
        }
        return $response;
    }

    public static function getBiWeeklyDispenseEventsByType($startDate, $endDate, $organizationIdsList=null, $userIdsList=null) {
        return self::getWeeklyDispenseEventsByType($startDate, $endDate, $organizationIdsList, $userIdsList, 20);
    }

    public static function getMonthlyDispenseEventsByType($startDate, $endDate, $organizationIdsList, $userIdsList) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, sanitizations, soaps ";
        $sql .= "FROM (SELECT MONTH(dispenser_tag_activity.sanitized_at) AS month_number, YEAR(dispenser_tag_activity.sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND liquid_threshold.dispenser_type=0 THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND liquid_threshold.dispenser_type=1 THEN 1 ELSE 0 END) AS soaps ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
        $sql .= "LEFT JOIN liquid_threshold ON liquid_threshold.id=dispenser.liquid_threshold_id ";
        $sql .= "WHERE DATE(dispenser_tag_activity.sanitized_at)>='".$startDate."' AND DATE(dispenser_tag_activity.sanitized_at)<='".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND dispenser_tag_activity.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND dispenser_tag_activity.user_id IN (".implode(',', $userIdsList).") ";
        }
        $sql .= "GROUP BY YEAR(dispenser_tag_activity.sanitized_at), MONTH(dispenser_tag_activity.sanitized_at) ORDER BY YEAR(dispenser_tag_activity.sanitized_at), MONTH(dispenser_tag_activity.sanitized_at)) AS dispenseEvents ";
        $sql .= "LIMIT 12 ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['sanitizations'][] = $rec['sanitizations'];
                $response['soaps'][] = $rec['soaps'];
            }
        }
        return $response;
    }

    public static function getDailyDispenseEventsByEntryExit($startDate, $endDate, $organizationIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT DATE(sanitized_at) AS activityDate, ";
        $sql .= "SUM(CASE WHEN entry_compliant=1 AND dispenser_compliant_events in (1,3) THEN 1 ELSE 0 END) AS roomEntry, ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND dispenser_compliant_events in (2,3) AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExit ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE DATE(sanitized_at)>='".$startDate."' AND DATE(sanitized_at)<='".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= " GROUP BY DATE(sanitized_at) ORDER BY DATE(sanitized_at) ";
        $sql .= " LIMIT 10 ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['roomEntry'][] = $rec['roomEntry'];
                $response['roomExit'][] = $rec['roomExit'];
            }
        }
        return $response;
    }

    public static function getWeeklyDispenseEventsByEntryExit($startDate, $endDate, $organizationIdsList=null, $userIdsList=null, $limit=10) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, roomEntry, roomExit ";
        $sql .= "FROM (SELECT WEEK(sanitized_at, 1) AS week_number, YEAR(sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN entry_compliant=1 AND dispenser_compliant_events in (1,3) THEN 1 ELSE 0 END) AS roomEntry, ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND dispenser_compliant_events in (2,3) AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExit ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE DATE(sanitized_at)>='".$startDate."' AND DATE(sanitized_at)<='".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= "GROUP BY YEAR(sanitized_at), WEEK(sanitized_at, 1) ORDER BY YEAR(sanitized_at), WEEK(sanitized_at, 1)) AS dispenseEvents ";
        $sql .= "LIMIT ".$limit." ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['roomEntry'][] = $rec['roomEntry'];
                $response['roomExit'][] = $rec['roomExit'];
            }
        }
        return $response;
    }

    public static function getBiWeeklyDispenseEventsByEntryExit($startDate, $endDate, $organizationIdsList=null, $userIdsList=null) {
        return self::getWeeklyDispenseEventsByEntryExit($startDate, $endDate, $organizationIdsList, $userIdsList, 20);
    }

    public static function getMonthlyDispenseEventsByEntryExit($startDate, $endDate, $organizationIdsList, $userIdsList) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, roomEntry, roomExit ";
        $sql .= "FROM (SELECT MONTH(sanitized_at) AS month_number, YEAR(sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN entry_compliant=1 AND dispenser_compliant_events in (1,3) THEN 1 ELSE 0 END) AS roomEntry, ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND dispenser_compliant_events in (2,3) AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExit ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE DATE(sanitized_at)>='".$startDate."' AND DATE(sanitized_at)<='".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= "AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND user_id IN (".implode(',', $userIdsList).") ";
        }
        $sql .= "GROUP BY YEAR(sanitized_at), MONTH(sanitized_at) ORDER BY YEAR(sanitized_at), MONTH(sanitized_at)) AS dispenseEvents ";
        $sql .= "LIMIT 12 ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['roomEntry'][] = $rec['roomEntry'];
                $response['roomExit'][] = $rec['roomExit'];
            }
        }
        return $response;
    }

    public static function getDailyDispenseEvents($entityName, $idsList) {
        $conn = DbUtil::connect();
        $response = array();
        $startDate = gmdate('Y-m-d')." 00:00:00";
        $endDate = gmdate('Y-m-d')." 23:59:59";

        $sql = "SELECT SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS total_events,";
        $sql .= " SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND dispenser_tag_activity.user_id!=0 THEN 1 ELSE 0 END) AS registered_user,";
        $sql .= " SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND (dispenser_tag_activity.user_id=0 or dispenser_tag_activity.user_id is null) THEN 1 ELSE 0 END) AS unregistered_user";
        $sql .= " FROM dispenser_tag_activity";
        if ($entityName == 'Organization') {
            $sql .= " WHERE dispenser_tag_activity.organization_id in (".implode(',', $idsList).")";
        } else {
            $sql .= " LEFT JOIN dispenser ON dispenser.id=dispenser_tag_activity.dispenser_id";
            $sql .= " WHERE dispenser.department_id in (".implode(',', $idsList).")";
        }
        $sql .= " AND DATE(dispenser_tag_activity.sanitized_at)>='".$startDate."' AND DATE(dispenser_tag_activity.sanitized_at)<='".$endDate."'";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['totalEvents'] = $rec['total_events'];
                $response['registeredUsers'] = $rec['registered_user'];
                $response['unregisteredUsers'] = $rec['unregistered_user'];
            }
        }
        return $response;
    }

    public static function getSanitizationsByDispenserGroup($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT (CASE WHEN dispenser_group.name IS NOT NULL THEN dispenser_group.name ELSE 'Default' END) AS name, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser_group on dispenser_group.id=dispenser_tag_activity.dispenser_group_id ";
        $sql .= "WHERE DATE(dispenser_tag_activity.sanitized_at)>='".$startDate."' AND DATE(dispenser_tag_activity.sanitized_at)<='".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dispenser_tag_activity.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList))
            $sql .= "AND dispenser_tag_activity.dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= "AND dispenser_tag_activity.user_id IN (".implode(",", $userIdsList).") ";
        $sql .= "GROUP BY dispenser_group_id ORDER BY sanitizations DESC ";
        $sql .= "LIMIT 10 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return DispenserAggregates::renderResultSet($res, DispenserAggregates::$fieldMap, new DispenserAggregates);
    }

    public static function getDailySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $userTagged=null, $dispenserGroupIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT sanitized_at AS activityDate, sanitizations FROM (SELECT DATE(dta.sanitized_at) AS sanitized_at, ";
        $sql .= "SUM(CASE WHEN dta.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity AS dta LEFT JOIN tag ON tag.id=dta.tag_id ";
        $sql .= "WHERE DATE(dta.sanitized_at)>='".$startDate."' AND DATE(dta.sanitized_at)<='".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dta.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList)) {
            $sql .= "AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND dta.user_id IN (".implode(",", $userIdsList).") ";
        }

        if (!empty($userTagged)) {
            if ($userTagged == 'tagged') {
                $sql .= "AND dta.tag_id IS NOT NULL AND dta.user_id IS NOT NULL AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
            } else if ($userTagged == 'untagged') {
                $sql .= "AND (dta.tag_id IS NULL OR dta.user_id IS NULL OR (dta.tag_id IS NOT NULL AND tag.organization_id NOT IN (".implode(",", $organizationIdsList)."))) ";
            }
        }
        if (!empty($dispenserGroupIdsList)) {
            $sql .= " AND dta.dispenser_group_id IN (".implode(",", $dispenserGroupIdsList).") ";
        }
        $sql .= "GROUP BY DATE(dta.sanitized_at) ORDER BY dta.sanitized_at) AS complianceData ";
        $sql .= "LIMIT 10 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return SanitizationAggregates::renderResultSet($res, SanitizationAggregates::$fieldMap, new SanitizationAggregates);
    }

    public static function getWeeklySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $userTagged=null, $dispenserGroupIdsList=null, $limit=10) {
        $conn = DbUtil::connect();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, sanitizations ";
        $sql .= "FROM (SELECT WEEK(dta.sanitized_at, 1) AS week_number, YEAR(dta.sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN dta.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity AS dta LEFT JOIN tag ON tag.id=dta.tag_id ";
        $sql .= "WHERE DATE(dta.sanitized_at)>='".$startDate."' AND DATE(dta.sanitized_at)<='".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dta.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList)) {
            $sql .= "AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND dta.user_id IN (".implode(",", $userIdsList).") ";
        }

        if (!empty($userTagged)) {
            if ($userTagged == 'tagged') {
                $sql .= "AND dta.tag_id IS NOT NULL AND dta.user_id IS NOT NULL AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
            } else if ($userTagged == 'untagged') {
                $sql .= "AND (dta.tag_id IS NULL OR dta.user_id IS NULL OR (dta.tag_id IS NOT NULL AND tag.organization_id NOT IN (".implode(",", $organizationIdsList)."))) ";
            }
        }
        if (!empty($dispenserGroupIdsList)) {
            $sql .= " AND dta.dispenser_group_id IN (".implode(",", $dispenserGroupIdsList).") ";
        }
        $sql .= "GROUP BY YEAR(dta.sanitized_at), WEEK(dta.sanitized_at) ORDER BY YEAR(dta.sanitized_at), WEEK(dta.sanitized_at)) AS complianceData ";
        $sql .= "LIMIT ".$limit;

        $res = DbUtil::getSelectResult($conn, $sql);
        return SanitizationAggregates::renderResultSet($res, SanitizationAggregates::$fieldMap, new SanitizationAggregates);
    }

    public static function getBiWeeklySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $userTagged=null, $dispenserGroupIdsList=null, $limit=10) {
        return self::getWeeklySanitizations($startDate, $endDate, $organizationIdsList, $dispenserIdsList, $userIdsList, $userTagged, $dispenserGroupIdsList, 20);
    }

    public static function getMonthlySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $userTagged=null, $dispenserGroupIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, sanitizations ";
        $sql .= "FROM (SELECT MONTH(dta.sanitized_at) AS month_number, YEAR(dta.sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN dta.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity AS dta LEFT JOIN tag ON tag.id=dta.tag_id ";
        $sql .= "WHERE DATE(dta.sanitized_at)>='".$startDate."' AND DATE(dta.sanitized_at)<='".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dta.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList)) {
            $sql .= "AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= "AND dta.user_id IN (".implode(",", $userIdsList).") ";
        }

        if (!empty($userTagged)) {
            if ($userTagged == 'tagged') {
                $sql .= "AND dta.tag_id IS NOT NULL AND dta.user_id IS NOT NULL AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
            } else if ($userTagged == 'untagged') {
                $sql .= "AND (dta.tag_id IS NULL OR dta.user_id IS NULL OR (dta.tag_id IS NOT NULL AND tag.organization_id NOT IN (".implode(",", $organizationIdsList)."))) ";
            }
        }
        if (!empty($dispenserGroupIdsList)) {
            $sql .= " AND dta.dispenser_group_id IN (".implode(",", $dispenserGroupIdsList).") ";
        }
        $sql .= "GROUP BY YEAR(dta.sanitized_at), MONTH(dta.sanitized_at) ORDER BY YEAR(dta.sanitized_at), MONTH(dta.sanitized_at)) AS complianceData ";
        $sql .= "LIMIT 12 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return SanitizationAggregates::renderResultSet($res, SanitizationAggregates::$fieldMap, new SanitizationAggregates);
    }

    public static function getDispenseCount($startDate, $endDate, $organizationIdsList=null, $includeTaggedEvents=true) {
        $response = array();
        $conn = DbUtil::connect();

        $sql = "SELECT ";
        if ($includeTaggedEvents) {
            $sql .= "SUM(CASE WHEN dta.tag_id IS NOT NULL AND dta.user_id IS NOT NULL AND tag.organization_id IN (".implode(",", $organizationIdsList).") THEN 1 ELSE 0 END) AS taggedSanitizations, ";
        }
        $sql .= "SUM(CASE WHEN dta.tag_id IS NULL THEN 1 WHEN dta.user_id IS NULL THEN 1 WHEN dta.tag_id IS NOT NULL AND tag.organization_id NOT IN (".implode(",", $organizationIdsList).") THEN 1 ELSE 0 END) AS untaggedSanitizations ";
        $sql .= "FROM dispenser_tag_activity AS dta LEFT JOIN tag ON tag.id=dta.tag_id ";
        $sql .= "WHERE dta.sanitized_at IS NOT NULL AND DATE(dta.sanitized_at)>='".$startDate."' AND DATE(dta.sanitized_at)<='".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dta.organization_id IN (".implode(",", $organizationIdsList).") ";
        }

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                if ($includeTaggedEvents) {
                    $response['taggedSanitizations'] = $rec['taggedSanitizations'];
                }
                $response['untaggedSanitizations'] = $rec['untaggedSanitizations'];
            }
        }
        return $response;
    }

    public static function getSanitizationsByDispenser($startDate, $endDate, $organizationIdsList=null, $includeTaggedEvents=true) {
        $conn = DbUtil::connect();

        $sql = "SELECT dispenser.name AS name, ";
        if ($includeTaggedEvents) {
            $sql .= "SUM(CASE WHEN dta.tag_id IS NOT NULL AND dta.user_id IS NOT NULL AND tag.organization_id IN (".implode(",", $organizationIdsList).") THEN 1 ELSE 0 END) AS taggedSanitizations, ";
        }
        $sql .= "SUM(CASE WHEN dta.tag_id IS NULL THEN 1 WHEN dta.user_id IS NULL THEN 1 WHEN dta.tag_id IS NOT NULL AND tag.organization_id NOT IN (".implode(",", $organizationIdsList).") THEN 1 ELSE 0 END) AS untaggedSanitizations, ";
        $sql .= "count(dta.id) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity AS dta LEFT JOIN dispenser on dispenser.id=dta.dispenser_id ";
        $sql .= "LEFT JOIN tag ON tag.id=dta.tag_id ";
        $sql .= "WHERE dta.sanitized_at IS NOT NULL AND DATE(dta.sanitized_at)>='".$startDate."' AND DATE(dta.sanitized_at)<='".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dta.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        $sql .= "GROUP BY dta.dispenser_id ORDER BY sanitizations DESC ";
        $sql .= "LIMIT 10";

        $res = DbUtil::getSelectResult($conn, $sql);
        return DispenserTagUntagAggregates::renderResultSet($res, DispenserTagUntagAggregates::$fieldMap, new DispenserTagUntagAggregates);
    }

    public static function getTaggedUntaggedSanitizationsByDispenserGroup($startDate, $endDate, $organizationIdsList=null, $includeTaggedEvents=true) {
        $conn = DbUtil::connect();

        $sql = "SELECT dispenser_group.name AS name, ";
        if ($includeTaggedEvents) {
            $sql .= "SUM(CASE WHEN dta.tag_id IS NOT NULL AND dta.user_id IS NOT NULL AND tag.organization_id IN (".implode(",", $organizationIdsList).") THEN 1 ELSE 0 END) AS taggedSanitizations, ";
        }
        $sql .= "SUM(CASE WHEN dta.tag_id IS NULL THEN 1 WHEN dta.user_id IS NULL THEN 1 WHEN dta.tag_id IS NOT NULL AND tag.organization_id NOT IN (".implode(",", $organizationIdsList).") THEN 1 ELSE 0 END) AS untaggedSanitizations, ";
        $sql .= "COUNT(dta.id) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity AS dta LEFT JOIN dispenser_group on dispenser_group.id=dta.dispenser_group_id ";
        $sql .= "LEFT JOIN tag ON tag.id=dta.tag_id ";
        $sql .= "WHERE dta.sanitized_at IS NOT NULL AND DATE(dta.sanitized_at)>='".$startDate."' AND DATE(dta.sanitized_at)<='".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dta.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        $sql .= "GROUP BY dta.dispenser_group_id ORDER BY sanitizations DESC ";
        $sql .= "LIMIT 10";

        $res = DbUtil::getSelectResult($conn, $sql);
        return DispenserTagUntagAggregates::renderResultSet($res, DispenserTagUntagAggregates::$fieldMap, new DispenserTagUntagAggregates);
    }

    public static function getTaggedUntaggedSanitizationsByDepartment($startDate, $endDate, $organizationIdsList=null, $includeTaggedEvents=true) {
        $conn = DbUtil::connect();

        $sql = "SELECT department.name AS name, ";
        if ($includeTaggedEvents) {
            $sql .= "SUM(CASE WHEN dta.tag_id IS NOT NULL AND dta.user_id IS NOT NULL AND tag.organization_id IN (".implode(",", $organizationIdsList).") THEN 1 ELSE 0 END) AS taggedSanitizations, ";
        }
        $sql .= "SUM(CASE WHEN dta.tag_id IS NULL THEN 1 WHEN dta.user_id IS NULL THEN 1 WHEN dta.tag_id IS NOT NULL AND tag.organization_id NOT IN (".implode(",", $organizationIdsList).") THEN 1 ELSE 0 END) AS untaggedSanitizations, ";
        $sql .= "COUNT(dta.id) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity AS dta LEFT JOIN dispenser on dispenser.id=dta.dispenser_id ";
        $sql .= "LEFT JOIN department ON department.id=dispenser.department_id LEFT JOIN tag ON tag.id=dta.tag_id ";
        $sql .= "WHERE dta.sanitized_at IS NOT NULL AND DATE(dta.sanitized_at)>='".$startDate."' AND DATE(dta.sanitized_at)<='".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dta.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        $sql .= "GROUP BY dispenser.department_id ORDER BY sanitizations DESC ";
        $sql .= "LIMIT 10";

        $res = DbUtil::getSelectResult($conn, $sql);
        return DispenserTagUntagAggregates::renderResultSet($res, DispenserTagUntagAggregates::$fieldMap, new DispenserTagUntagAggregates);
    }

    public static function getTotalEventsByUsers($startDate, $endDate, $organizationIdsList=null, $departmentIdList=null, $dispenserGroupIdsList=null) {
        $conn = DbUtil::connect();
        $organizationListIds = implode(",", $organizationIdsList);

        $sql = "SELECT CONCAT(user.first_name, ' ', user.last_name) AS name, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN user on user.id=dispenser_tag_activity.user_id ";
        $sql .= "LEFT JOIN user_organization_department uod ON uod.user_id=user.id ";
        $sql .= "LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.sanitized_by LEFT JOIN tag ON tag.id=dispenser_tag_activity.tag_id ";
        $sql .= "WHERE DATE(dispenser_tag_activity.sanitized_at)>='".$startDate."' AND DATE(dispenser_tag_activity.sanitized_at)<='".$endDate."' ";
        $sql .= "AND dispenser_tag_activity.user_id IS NOT NULL ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dispenser_tag_activity.organization_id IN (".$organizationListIds.") ";
            $sql .= "AND (dispenser_tag_activity.tag_id IS NULL OR (dispenser_tag_activity.tag_id IS NOT NULL AND tag.organization_id IN (".$organizationListIds."))) ";
            $sql .= "AND uod.organization_id IN (".$organizationListIds.") ";
        }
        if (!empty($departmentIdList)) {
            $sql .= " AND dispenser.department_id IN (".implode(",", $departmentIdList).") ";
        }
        if (!empty($dispenserGroupIdsList)) {
            $sql .= " AND dispenser_tag_activity.dispenser_group_id IN (".implode(",", $dispenserGroupIdsList).") ";
        }
        $sql .= "GROUP BY dispenser_tag_activity.user_id ORDER BY sanitizations DESC ";
        $sql .= "LIMIT 10";

        $res = DbUtil::getSelectResult($conn, $sql);
        return DispenserAggregates::renderResultSet($res, DispenserAggregates::$fieldMap, new DispenserAggregates);
    }

    public static function getTotalEventsByUserTypes($startDate, $endDate, $organizationIdsList=null, $dispenserGroupIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT user_type.name AS name, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN user on user.id=dispenser_tag_activity.user_id ";
        $sql .= "LEFT JOIN tag ON tag.id=dispenser_tag_activity.tag_id LEFT JOIN user_type ON user_type.id=user.user_type_id ";
        $sql .= "WHERE DATE(dispenser_tag_activity.sanitized_at)>='".$startDate."' AND DATE(dispenser_tag_activity.sanitized_at)<='".$endDate."' ";
        $sql .= "AND dispenser_tag_activity.user_id IS NOT NULL ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dispenser_tag_activity.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND (dispenser_tag_activity.tag_id IS NULL OR (dispenser_tag_activity.tag_id IS NOT NULL AND tag.organization_id IN (".implode(",", $organizationIdsList)."))) ";
        }
        if (!empty($dispenserGroupIdsList)) {
            $sql .= " AND dispenser_tag_activity.dispenser_group_id IN (".implode(",", $dispenserGroupIdsList).") ";
        }
        $sql .= "GROUP BY user.user_type_id ORDER BY sanitizations DESC ";
        $sql .= "LIMIT 10";

        $res = DbUtil::getSelectResult($conn, $sql);
        return DispenserAggregates::renderResultSet($res, DispenserAggregates::$fieldMap, new DispenserAggregates);
    }

    public static function getLastTaggedUserEvent($dispenserId=null, $tagId=null) {
        $conn = DbUtil::connect();
        $sql = "SELECT last_updated_at FROM dispenser_tag_activity WHERE user_id is not null AND user_id!=0 ";

        if (!empty($dispenserId)) {
            $sql .= " AND dispenser_id=".$dispenserId;
        }
        if (!empty($tagId)) {
            $sql .= " AND tag_id=".$tagId;
        }
        $sql .= " ORDER BY id DESC LIMIT 1";
        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            return $res->fetch_assoc();
        }
        return "";
    }

    public static function updateEntryCompliantEvents($tagId, $dateTime) {
        $conn = DbUtil::connect();
        $sql = "UPDATE dispenser_tag_activity SET entry_compliant=1 WHERE created_at >= '".$dateTime."' AND entry_compliant=0 AND tag_id=".$tagId;
        $res = DbUtil::insertRecord($conn, $sql);
        mysqli_close($conn);
        return;
    }

    public static function updateExitCompliantEvents($tagId, $dateTime) {
        $conn = DbUtil::connect();
        $sql = "UPDATE dispenser_tag_activity SET exit_compliant=1 WHERE modified_at is not null AND modified_at >= '".$dateTime."'";
        $sql .= " AND exit_compliant=0 AND tag_id=".$tagId;
        $res = DbUtil::insertRecord($conn, $sql);
        mysqli_close($conn);
        return;
    }

    public static function getTotalEventsByTags($startDate, $endDate, $organizationIdsList, $dispenserGroupIdsList, $assignedTags) {
        $conn = DbUtil::connect();

        $sql = "SELECT name, organizationName, totalEvents ";
        $sql .= "FROM (SELECT tag.name, organization.name as organizationName, count(dta.id)*2 as totalEvents ";
        $sql .= "FROM dispenser_tag_activity as dta LEFT JOIN tag on tag.id=dta.tag_id ";
        $sql .= "LEFT JOIN organization on organization.id=tag.organization_id ";
        $sql .= "WHERE DATE(dta.created_at)>='".$startDate."' AND DATE(dta.created_at)<='".$endDate."' AND dta.user_id IS NULL AND dta.tag_id IS NOT NULL ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dta.organization_id IN (".implode(",", $organizationIdsList).") ";
            $sql .= "AND tag.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserGroupIdsList)) {
            $sql .= "AND dta.dispenser_group_id IN (".implode(",", $dispenserGroupIdsList).") ";
        }
        $sql .= "GROUP BY dta.tag_id ORDER BY totalEvents) AS totalEventsData ";
        $sql .= "ORDER BY totalEvents DESC LIMIT 5 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return TotalEventsByTags::renderResultSet($res, TotalEventsByTags::$fieldMap, new TotalEventsByTags);
    }

    public static function getUntaggedEventsCount($startDate, $endDate, $organizationIdsList) {
        $conn = DbUtil::connect();

        $sql = "SELECT count(*) as untaggedEvents FROM dispenser_tag_activity AS dta LEFT JOIN tag ON tag.id=dta.tag_id ";
        $sql .= "WHERE DATE(dta.created_at)>='".$startDate."' AND DATE(dta.created_at)<='".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dta.organization_id IN (".$organizationIdsList.") ";
            $sql .= "AND (dta.tag_id IS NULL OR dta.user_id IS NULL OR (dta.tag_id IS NOT NULL AND tag.organization_id NOT IN (".$organizationIdsList."))) ";
        } else {
            $sql .= "AND (dta.tag_id IS NULL OR dta.user_id IS NULL) ";
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $untaggedEventsCount = $res->fetch_assoc()) {
            if (empty($untaggedEventsCount['untaggedEvents'])) {
                return 0;
            }
            return ($untaggedEventsCount['untaggedEvents']);
        }
        return 0;
    }

    public static function getIsCompliantEvent($tagId, $activityDate, $compliantDuration) {
        $conn = DbUtil::connect();
        $compliantEvent = 0;
        $sql = "SELECT count(*) as cnt FROM dispenser_tag_activity WHERE sanitized_at is not null AND tag_id=".$tagId;
        $sql .= " AND TIME_TO_SEC(TIMEDIFF('".$activityDate."', sanitized_at)) < ".$compliantDuration;
        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            $rec = $res->fetch_assoc();
            if ($rec['cnt'] > 0) {
                $compliantEvent = 1;
            }
        }
        return $compliantEvent;
    }
}
?>
