<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'Tag.php';
include_once DB_MODEL.'ActivityAggregates.php';

class DispenserTagActivity extends BaseModel {

    public static $tableName = '`dispenser_tag_activity`';
    public static $fieldMap = array('id'=>'id', 'dispenserId'=>'dispenser_id', 'tagId'=>'tag_id', 'userId'=>'user_id',
        'dispenserGroupId'=>'dispenser_group_id', 'organizationId'=>'organization_id', 'sanitizedAt'=>'sanitized_at', 'sanitizedBy'=>'sanitized_by',
        'entryCompliant'=>'entry_compliant', 'exitCompliant'=>'exit_compliant', 'isDispenserHallway'=>'is_dispenser_hallway',
        'lastUpdatedAt'=>'last_updated_at', 'createdAt'=>'created_at', 'modifiedAt'=>'modified_at');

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
    *@var $isDispenserHallway
    **/
    var $isDispenserHallway;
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
            $sql .= " dta.entry_compliant, dta.exit_compliant, dta.is_dispenser_hallway";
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
            $sql .= " dta.entry_compliant, dta.exit_compliant, dta.is_dispenser_hallway";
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
            if ($this->isDispenserHallway) {
                $sql .= ", `is_dispenser_hallway`";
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
            if ($this->isDispenserHallway) {
                $sql .= ",".$this->isDispenserHallway;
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

    public static function getHourlySanitizationCount($organizationIdsList) {
        $conn = DbUtil::connect();
        $startDate = gmdate('Y-m-d H:i:s', time() - (60 * 60));
        $endDate = gmdate('Y-m-d H:i:s');
        return self::getSanitizationCount($organizationIdsList, $startDate, $endDate);
    }

    public static function getDailySanitizationCount($organizationIdsList, $userIdsList=null) {
        $conn = DbUtil::connect();
        $startDate = gmdate('Y-m-d')." 00:00:00";
        $endDate = gmdate('Y-m-d')." 23:59:59";
        return self::getSanitizationCount($organizationIdsList, $startDate, $endDate, $userIdsList);
    }

    public static function getMonthlySanitizationCount($organizationIdsList, $userIdsList=null) {
        $conn = DbUtil::connect();
        $startDate = gmdate('Y-m-d H:i:s', time() - (60 * 60 * 24 * 30));
        $endDate = gmdate('Y-m-d H:i:s');
        return self::getSanitizationCount($organizationIdsList, $startDate, $endDate, $userIdsList);
    }

    public static function getSanitizationCount($organizationIdsList, $startDate, $endDate, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitizationCount";
        $sql .= " FROM `dispenser_tag_activity` LEFT JOIN dispenser ON dispenser.id=dispenser_tag_activity.dispenser_id";
        $sql .= " LEFT JOIN dispenser_model ON dispenser_model.id=dispenser.dispenser_model_id";
        $sql .= " WHERE dispenser_model.dispenser_type=0";
        if (!empty($startDate) && !empty($endDate)) {
            $sql .= " AND (dispenser_tag_activity.sanitized_at BETWEEN '".$startDate."' AND '".$endDate."')";
        }
        if (!empty($organizationIdsList)) {
            $sql .= " AND dispenser_tag_activity.organization_id IN (".$organizationIdsList.")";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND dispenser_tag_activity.user_id IN (".implode(',', $userIdsList).")";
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

    public static function getDailyMissedOpportunitiesCount($organizationIdsList, $userIdsList=null) {
        $conn = DbUtil::connect();
        $startDate = gmdate('Y-m-d')." 00:00:00";
        $endDate = gmdate('Y-m-d')." 23:59:59";
        return self::getMissedOpportunitiesCount($organizationIdsList, $startDate, $endDate, $userIdsList);
    }

    public static function getMonthlyMissedOpportunitiesCount($organizationIdsList, $userIdsList=null) {
        $conn = DbUtil::connect();
        $startDate = gmdate('Y-m-d H:i:s', time() - (60 * 60 * 24 * 30));
        $endDate = gmdate('Y-m-d H:i:s');
        return self::getMissedOpportunitiesCount($organizationIdsList, $startDate, $endDate, $userIdsList);
    }

    public static function getMissedOpportunitiesCount($organizationIdsList, $startDate, $endDate, $userIdsList=null) {
        $conn = DbUtil::connect();
        $utcCurrentDate = gmdate("Y-m-d");

        $sql = "SELECT (SUM(CASE WHEN entry_compliant=0 AND is_dispenser_hallway=0 AND (created_at BETWEEN '".$startDate."' AND '".$endDate."') THEN 1 ELSE 0 END)+";
        $sql .= "SUM(CASE WHEN exit_compliant=0 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL AND (modified_at BETWEEN '".$startDate."' AND '".$endDate."') THEN 1 ELSE 0 END)) AS missedOpportunity";
        $sql .= " FROM dispenser_tag_activity WHERE tag_id IS NOT NULL";
        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".$organizationIdsList.")";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(',', $userIdsList).")";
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

    public static function getMonthToDateCompliance($organizationIdsList, $utcStartDate=null, $userIdsList=null) {
        $conn = DbUtil::connect();
        $utcCurrentDate = $utcStartDate;
        if (empty($utcCurrentDate))
            $utcCurrentDate = gmdate('Y-m-d H:i:s');

        $sql = "SELECT COALESCE(FORMAT(((compliance.entry_compliant+compliance.exit_compliant)/(compliance.entry_compliant+compliance.exit_compliant+compliance.entry_missed_opportunity+compliance.exit_missed_opportunity))*100, 2), 0) AS complianceAverage";
        $sql .= " FROM (SELECT SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS entry_compliant,";
        $sql .= " SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS exit_compliant,";
        $sql .= " SUM(CASE WHEN entry_compliant=0 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS entry_missed_opportunity,";
        $sql .= " SUM(CASE WHEN exit_compliant=0 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS exit_missed_opportunity";
        $sql .= " FROM dispenser_tag_activity WHERE (created_at BETWEEN '".$utcCurrentDate."' - INTERVAL 1 MONTH AND '".$utcCurrentDate."')";
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(',', $userIdsList).")";
        }
        $sql .= " AND tag_id IS NOT NULL AND organization_id IN (".$organizationIdsList.")) AS compliance";

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $complianceAverageRec = $res->fetch_assoc()) {
            if (empty($complianceAverageRec['complianceAverage'])) {
                return 0;
            }
            return $complianceAverageRec['complianceAverage'];
        }
        return 0;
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

    public static function getDispenseEventsByDepartment($organizationIdsList, $userIdsList, $startDate, $endDate) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT (CASE WHEN department.name IS NULL THEN 'Default' ELSE department.name END) AS name, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
        $sql .= "LEFT JOIN department ON department.id=dispenser.department_id ";

        if (!empty($organizationIdsList)) {
            $sql .= DbUtil::getSqlConditionOperator($sql)." dispenser_tag_activity.organization_id IN (".$organizationIdsList.") ";
        }
        if (!empty($startDate) && !empty($endDate)) {
            $sql .= DbUtil::getSqlConditionOperator($sql)." (dispenser_tag_activity.sanitized_at BETWEEN '".$startDate."' AND '".$endDate."') ";
        }
        if (!empty($userIdsList)) {
            $sql .= DbUtil::getSqlConditionOperator($sql)." dispenser_tag_activity.user_id IN (".implode(',', $userIdsList).") ";
        }
        $sql .= "group by dispenser.department_id";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['name'][] = $rec['name'];
                $response['sanitizations'][] = $rec['sanitizations'];
            }
        }
        return $response;
    }

    public static function getDailyDispenseEventsByType($startDate, $endDate, $organizationIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT DATE(sanitized_at) AS activityDate, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND dispenser_model.dispenser_type=0 THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND dispenser_model.dispenser_type=1 THEN 1 ELSE 0 END) AS soaps ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
        $sql .= "LEFT JOIN dispenser_model ON dispenser_model.id=dispenser.dispenser_model_id ";
        $sql .= "WHERE dispenser_tag_activity.sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= " AND dispenser_tag_activity.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND dispenser_tag_activity.user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= " GROUP BY DATE(dispenser_tag_activity.sanitized_at) ORDER BY dispenser_tag_activity.sanitized_at ";
        $sql .= " LIMIT 10 ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['sanitizations'][] = $rec['sanitizations'];
                $response['soaps'][] = $rec['soaps'];
            }
        }
        return $response;
    }

    public static function getWeeklyDispenseEventsByType($startDate, $endDate, $organizationIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, sanitizations, soaps ";
        $sql .= "FROM (SELECT WEEK(dispenser_tag_activity.sanitized_at, 1) AS week_number, YEAR(dispenser_tag_activity.sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND dispenser_model.dispenser_type=0 THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND dispenser_model.dispenser_type=1 THEN 1 ELSE 0 END) AS soaps ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
        $sql .= "LEFT JOIN dispenser_model ON dispenser_model.id=dispenser.dispenser_model_id ";
        $sql .= "WHERE dispenser_tag_activity.sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= " AND dispenser_tag_activity.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND dispenser_tag_activity.user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= "GROUP BY YEAR(dispenser_tag_activity.sanitized_at), MONTH(dispenser_tag_activity.sanitized_at) ORDER BY YEAR(dispenser_tag_activity.sanitized_at), MONTH(dispenser_tag_activity.sanitized_at)) AS dispenseEvents ";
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

    public static function getBiWeeklyDispenseEventsByType($startDate, $endDate, $organizationIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, (week_number*2) + 1),' Sunday'), '%x%v %W') AS activityDate, sanitizations, soaps ";
        $sql .= "FROM (SELECT WEEK(dispenser_tag_activity.sanitized_at, 1) DIV 2 AS week_number, YEAR(dispenser_tag_activity.sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND dispenser_model.dispenser_type=0 THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND dispenser_model.dispenser_type=1 THEN 1 ELSE 0 END) AS soaps ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
        $sql .= "LEFT JOIN dispenser_model ON dispenser_model.id=dispenser.dispenser_model_id ";
        $sql .= "WHERE dispenser_tag_activity.sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= " AND dispenser_tag_activity.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND dispenser_tag_activity.user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= "GROUP BY YEAR(dispenser_tag_activity.sanitized_at), MONTH(dispenser_tag_activity.sanitized_at) ORDER BY YEAR(dispenser_tag_activity.sanitized_at), MONTH(dispenser_tag_activity.sanitized_at)) AS dispenseEvents ";
        $sql .= " WHERE STR_TO_DATE(CONCAT(CONCAT(year_number, (week_number*2) + 1),' Sunday'), '%x%v %W') IS NOT NULL ";
        $sql .= " LIMIT 10 ";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['activityDate'][] = $rec['activityDate'];
                $response['sanitizations'][] = $rec['sanitizations'];
                $response['soaps'][] = $rec['soaps'];
            }
        }
        return $response;
    }

    public static function getMonthlyDispenseEventsByType($startDate, $endDate, $organizationIdsList, $userIdsList) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, sanitizations, soaps ";
        $sql .= "FROM (SELECT MONTH(dispenser_tag_activity.sanitized_at) AS month_number, YEAR(dispenser_tag_activity.sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND dispenser_model.dispenser_type=0 THEN 1 ELSE 0 END) AS sanitizations, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND dispenser_model.dispenser_type=1 THEN 1 ELSE 0 END) AS soaps ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
        $sql .= "LEFT JOIN dispenser_model ON dispenser_model.id=dispenser.dispenser_model_id ";
        $sql .= "WHERE dispenser_tag_activity.sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";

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
        $sql .= "SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS roomEntry, ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExit ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";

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

    public static function getWeeklyDispenseEventsByEntryExit($startDate, $endDate, $organizationIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, roomEntry, roomExit ";
        $sql .= "FROM (SELECT WEEK(sanitized_at, 1) AS week_number, YEAR(sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS roomEntry, ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExit ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= "GROUP BY YEAR(sanitized_at), WEEK(sanitized_at, 1) ORDER BY YEAR(sanitized_at), WEEK(sanitized_at, 1)) AS dispenseEvents ";
        $sql .= "LIMIT 10 ";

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
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, (week_number*2) + 1),' Sunday'), '%x%v %W') AS activityDate, roomEntry, roomExit ";
        $sql .= "FROM (SELECT WEEK(sanitized_at, 1) DIV 2 AS week_number, YEAR(sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS roomEntry, ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExit ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= "GROUP BY YEAR(sanitized_at), WEEK(sanitized_at, 1) DIV 2 ORDER BY YEAR(sanitized_at), WEEK(sanitized_at, 1) DIV 2) AS dispenseEvents ";
        $sql .= " WHERE STR_TO_DATE(CONCAT(CONCAT(year_number, (week_number*2) + 1),' Sunday'), '%x%v %W') IS NOT NULL ";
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

    public static function getMonthlyDispenseEventsByEntryExit($startDate, $endDate, $organizationIdsList, $userIdsList) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, roomEntry, roomExit ";
        $sql .= "FROM (SELECT MONTH(sanitized_at) AS month_number, YEAR(sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS roomEntry, ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExit ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";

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

    public static function getDailyComplianceByEntryExit($startDate, $endDate, $organizationIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT activityDate, ";
        $sql .= "COALESCE(ROUND(((roomEntryCompliant / (roomEntryCompliant + roomEntryMissedOpportunity))*100), 2), 0) AS roomEntryCompliance, ";
        $sql .= "COALESCE(ROUND(((roomExitCompliant / (roomExitCompliant + roomExitMissedOpportunity))*100), 2), 0) AS roomExitCompliance ";
        $sql .= "FROM (SELECT DATE(sanitized_at) AS activityDate, ";
        $sql .= "SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS roomEntryCompliant, ";
        $sql .= "SUM(CASE WHEN entry_compliant=0 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS roomEntryMissedOpportunity, ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExitCompliant, ";
        $sql .= "SUM(CASE WHEN exit_compliant=0 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExitMissedOpportunity ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= " GROUP BY DATE(sanitized_at) ORDER BY DATE(sanitized_at)) AS dispenseEvents ";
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
        $sql .= "FROM (SELECT WEEK(sanitized_at, 1) AS week_number, YEAR(sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS roomEntryCompliant, ";
        $sql .= "SUM(CASE WHEN entry_compliant=0 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS roomEntryMissedOpportunity, ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExitCompliant, ";
        $sql .= "SUM(CASE WHEN exit_compliant=0 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExitMissedOpportunity ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= "GROUP BY YEAR(sanitized_at), WEEK(sanitized_at, 1) ORDER BY YEAR(sanitized_at), WEEK(sanitized_at, 1)) AS dispenseEvents ";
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
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, (week_number*2) + 1),' Sunday'), '%x%v %W') AS activityDate, ";
        $sql .= "COALESCE(ROUND(((roomEntryCompliant / (roomEntryCompliant + roomEntryMissedOpportunity))*100), 2), 0) AS roomEntryCompliance, ";
        $sql .= "COALESCE(ROUND(((roomExitCompliant / (roomExitCompliant + roomExitMissedOpportunity))*100), 2), 0) AS roomExitCompliance ";
        $sql .= "FROM (SELECT WEEK(sanitized_at, 1) DIV 2 AS week_number, YEAR(sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS roomEntryCompliant, ";
        $sql .= "SUM(CASE WHEN entry_compliant=0 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS roomEntryMissedOpportunity, ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExitCompliant, ";
        $sql .= "SUM(CASE WHEN exit_compliant=0 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExitMissedOpportunity ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";

        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= "GROUP BY YEAR(sanitized_at), WEEK(sanitized_at, 1) DIV 2 ORDER BY YEAR(sanitized_at), WEEK(sanitized_at, 1) DIV 2) AS dispenseEvents ";
        $sql .= " WHERE STR_TO_DATE(CONCAT(CONCAT(year_number, (week_number*2) + 1),' Sunday'), '%x%v %W') IS NOT NULL ";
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

    public static function getMonthlyComplianceByEntryExit($startDate, $endDate, $organizationIdsList, $userIdsList) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, ";
        $sql .= "COALESCE(ROUND(((roomEntryCompliant / (roomEntryCompliant + roomEntryMissedOpportunity))*100), 2), 0) AS roomEntryCompliance, ";
        $sql .= "COALESCE(ROUND(((roomExitCompliant / (roomExitCompliant + roomExitMissedOpportunity))*100), 2), 0) AS roomExitCompliance ";
        $sql .= "FROM (SELECT MONTH(sanitized_at) AS month_number, YEAR(sanitized_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS roomEntryCompliant, ";
        $sql .= "SUM(CASE WHEN entry_compliant=0 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) AS roomEntryMissedOpportunity, ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExitCompliant, ";
        $sql .= "SUM(CASE WHEN exit_compliant=0 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END) AS roomExitMissedOpportunity ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";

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
                $response['roomEntry'][] = $rec['roomEntryCompliance'];
                $response['roomExit'][] = $rec['roomExitCompliance'];
            }
        }
        return $response;
    }

    public static function getMissedOpportunitiesByDepartment($organizationIdsList, $userIdsList, $startDate, $endDate, $departmentIdList=null) {
        $conn = DbUtil::connect();
        $response = array();

        $sql = "SELECT (CASE WHEN department.name IS NULL THEN 'Default' ELSE department.name END) AS name, ";
        $sql .= "(SUM(CASE WHEN dispenser_tag_activity.entry_compliant=0 AND dispenser_tag_activity.is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.exit_compliant=0 AND dispenser_tag_activity.is_dispenser_hallway=0 AND dispenser_tag_activity.modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS missedopportunities ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
        $sql .= "LEFT JOIN department ON department.id=dispenser.department_id ";

        if (!empty($organizationIdsList)) {
            $sql .= DbUtil::getSqlConditionOperator($sql)." dispenser_tag_activity.organization_id IN (".$organizationIdsList.") ";
        }
        if (!empty($startDate) && !empty($endDate)) {
            $sql .= DbUtil::getSqlConditionOperator($sql)." (dispenser_tag_activity.modified_at BETWEEN '".$startDate."' AND '".$endDate."') ";
        }
        if (!empty($userIdsList)) {
            $sql .= DbUtil::getSqlConditionOperator($sql)." dispenser_tag_activity.user_id IN (".implode(',', $userIdsList).") ";
        }
        if (!empty($departmentIdList)) {
            $sql .= DbUtil::getSqlConditionOperator($sql)." department.id IN (".implode(',', $departmentIdList).") ";
        }
        $sql .= "group by dispenser.department_id";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['name'][] = $rec['name'];
                $response['missedopportunities'][] = $rec['missedopportunities'];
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
        $sql .= " AND (dispenser_tag_activity.sanitized_at BETWEEN '".$startDate."' AND '".$endDate."')";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $response['totalEvents'] = $rec['total_events'];
                $response['registeredUsers'] = $rec['registered_user'];
                $response['unregisteredUsers'] = $rec['unregistered_user'];
            }
        }
        return $response;
    }

    public static function getMonthlySanitizationMissedOpportunities($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $dispenserGroupIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, sanitizations, ";
        $sql .= "missedOpportunities FROM (SELECT MONTH(created_at) AS month_number, YEAR(created_at) AS year_number, ";
        $sql .= "(SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS sanitizations, ";
        $sql .= "(SUM(CASE WHEN entry_compliant=0 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN exit_compliant=0 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS missedOpportunities ";
        $sql .= "FROM dispenser_tag_activity WHERE created_at BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList)) {
            $sql .= " AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        }
        if (!empty($dispenserGroupIdsList)) {
            $sql .= " AND dispenser_group_id IN (".implode(",", $dispenserGroupIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        }

        $sql .= " GROUP BY YEAR(created_at), MONTH(created_at) ORDER BY YEAR(created_at), MONTH(created_at)) AS complianceData";
        $sql .= " LIMIT 12 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return SanitizationMissedOpportunityAggregates::renderResultSet($res, SanitizationMissedOpportunityAggregates::$fieldMap, new SanitizationMissedOpportunityAggregates);
    }

    public static function getSanitizationsByDispenserGroup($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT (CASE WHEN dispenser_group.name IS NOT NULL THEN dispenser_group.name ELSE 'Default' END) AS name, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser_group on dispenser_group.id=dispenser_tag_activity.dispenser_group_id ";
        $sql .= "WHERE dispenser_tag_activity.sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList))
            $sql .= " AND dispenser_tag_activity.organization_id IN (".implode(",", $organizationIdsList).") ";
        if (!empty($dispenserIdsList))
            $sql .= " AND dispenser_tag_activity.dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= " AND dispenser_tag_activity.user_id IN (".implode(",", $userIdsList).") ";
        $sql .= " GROUP BY dispenser_group_id ORDER BY sanitizations DESC";
        $sql .= " LIMIT 10 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return DispenserAggregates::renderResultSet($res, DispenserAggregates::$fieldMap, new DispenserAggregates);
    }

    public static function getMissedOpportunitiesByUser($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT CONCAT(complianceData.first_name, ' ', complianceData.last_name) AS name, missedOpportunities, ";
        $sql .= "COALESCE(ROUND(((sanitizations / (sanitizations + missedOpportunities))*100), 2), 0) AS compliance, userType, ";
        $sql .= "(SELECT created_at FROM tag_history WHERE user_id=userId AND event='Sanitized' ORDER BY created_at DESC LIMIT 1) AS lastDispenseEvent ";
        $sql .= "FROM (SELECT user.first_name, user.last_name, user.id AS userId, user_type.name as userType, ";
        $sql .= "(SUM(CASE WHEN dta.entry_compliant=1 AND dta.is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN dta.exit_compliant=1 AND dta.is_dispenser_hallway=0 AND dta.modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS sanitizations, ";
        $sql .= "(SUM(CASE WHEN dta.entry_compliant=0 AND dta.is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN dta.exit_compliant=0 AND dta.is_dispenser_hallway=0 AND dta.modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS missedOpportunities ";
        $sql .= "FROM dispenser_tag_activity as dta LEFT JOIN user on user.id=dta.user_id ";
        $sql .= "LEFT JOIN user_type ON user_type.id=user.user_type_id ";
        $sql .= "WHERE dta.created_at BETWEEN '".$startDate."' AND '".$endDate."' AND user_id is not null ";
        if (!empty($organizationIdsList))
            $sql .= " AND dta.organization_id IN (".implode(",", $organizationIdsList).") ";
        if (!empty($dispenserIdsList))
            $sql .= " AND dta.dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= " AND dta.user_id IN (".implode(",", $userIdsList).") ";
        $sql .= " GROUP BY dta.user_id ORDER BY missedOpportunities) AS complianceData ";
        $sql .= " ORDER BY missedOpportunities DESC LIMIT 5 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return UserAggregates::renderResultSet($res, UserAggregates::$fieldMap, new UserAggregates);
    }

    public static function getDailyAgreegates($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT created_at AS activityDate, COALESCE(FORMAT(((sanitizations / (sanitizations + missedOpportunities))*100), 2), 0) AS compliance ";
        $sql .= "FROM (SELECT DATE(created_at) AS created_at, ";
        $sql .= "(SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS sanitizations, ";
        $sql .= "(SUM(CASE WHEN entry_compliant=0 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN exit_compliant=0 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS missedOpportunities ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE created_at BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList))
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        if (!empty($dispenserIdsList))
            $sql .= " AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        $sql .= " GROUP BY DATE(created_at) ORDER BY created_at) AS complianceData ";
        $sql .= " LIMIT 10 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return ComplianceAggregates::renderResultSet($res, ComplianceAggregates::$fieldMap, new ComplianceAggregates);
    }

    public static function getWeeklyAgreegates($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, week_number),' Sunday'), '%x%v %W') AS activityDate, ";
        $sql .= "COALESCE(FORMAT(((sanitizations / (sanitizations + missedOpportunities))*100), 2), 0) AS compliance ";
        $sql .= "FROM (SELECT WEEK(created_at, 1) AS week_number, YEAR(created_at) AS year_number, ";
        $sql .= "(SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS sanitizations, ";
        $sql .= "(SUM(CASE WHEN entry_compliant=0 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN exit_compliant=0 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS missedOpportunities ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE created_at BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList))
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        if (!empty($dispenserIdsList))
            $sql .= " AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        $sql .= " GROUP BY YEAR(created_at), WEEK(created_at, 1) ORDER BY YEAR(created_at), WEEK(created_at, 1)) AS complianceData";
        $sql .= " LIMIT 10 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return ComplianceAggregates::renderResultSet($res, ComplianceAggregates::$fieldMap, new ComplianceAggregates);
    }

    public static function getBiWeeklyAgreegates($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT STR_TO_DATE(CONCAT(CONCAT(year_number, (week_number*2) + 1),' Sunday'), '%x%v %W') AS activityDate, ";
        $sql .= "COALESCE(FORMAT(((sanitizations / (sanitizations + missedOpportunities))*100), 2), 0) AS compliance ";
        $sql .= "FROM (SELECT WEEK(created_at, 1) DIV 2 AS week_number, YEAR(created_at) AS year_number, ";
        $sql .= "(SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS sanitizations, ";
        $sql .= "(SUM(CASE WHEN entry_compliant=0 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN exit_compliant=0 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS missedOpportunities ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE created_at BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList))
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        if (!empty($dispenserIdsList))
            $sql .= " AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        $sql .= " GROUP BY YEAR(created_at), WEEK(created_at, 1) DIV 2 ORDER BY YEAR(created_at), WEEK(created_at, 1) DIV 2) AS complianceData ";
        $sql .= " WHERE STR_TO_DATE(CONCAT(CONCAT(year_number, (week_number*2) + 1),' Sunday'), '%x%v %W') IS NOT NULL ";
        $sql .= " LIMIT 10 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return ComplianceAggregates::renderResultSet($res, ComplianceAggregates::$fieldMap, new ComplianceAggregates);
    }

    public static function getMonthlyAgreegates($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, ";
        $sql .= "COALESCE(FORMAT(((sanitizations / (sanitizations + missedOpportunities))*100), 2), 0) AS compliance ";
        $sql .= "FROM (SELECT MONTH(created_at) AS month_number, YEAR(created_at) AS year_number, ";
        $sql .= "(SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS sanitizations, ";
        $sql .= "(SUM(CASE WHEN entry_compliant=0 AND is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN exit_compliant=0 AND is_dispenser_hallway=0 AND modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS missedOpportunities ";
        $sql .= "FROM dispenser_tag_activity ";
        $sql .= "WHERE created_at BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList))
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        if (!empty($dispenserIdsList))
            $sql .= " AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        if (!empty($userIdsList))
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        $sql .= " GROUP BY YEAR(created_at), MONTH(created_at) ORDER BY YEAR(created_at), MONTH(created_at)) AS complianceData";
        $sql .= " LIMIT 12 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return ComplianceAggregates::renderResultSet($res, ComplianceAggregates::$fieldMap, new ComplianceAggregates);
    }

    public static function getMonthlySanitizations($startDate, $endDate, $organizationIdsList=null, $dispenserIdsList=null, $userIdsList=null, $userTagged=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, sanitizations ";
        $sql .= "FROM (SELECT MONTH(created_at) AS month_number, YEAR(created_at) AS year_number, ";
        $sql .= "SUM(CASE WHEN sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity WHERE created_at BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserIdsList)) {
            $sql .= " AND dispenser_id IN (".implode(",", $dispenserIdsList).") ";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(",", $userIdsList).") ";
        }

        if (!empty($userTagged)) {
            if ($userTagged == 'tagged') {
                $sql .= " AND user_id is not null ";
            } else if ($userTagged == 'untagged') {
                $sql .= " AND user_id is null ";
            }
        }
        $sql .= " GROUP BY YEAR(created_at), MONTH(created_at) ORDER BY YEAR(created_at), MONTH(created_at)) AS complianceData";
        $sql .= " LIMIT 12 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return SanitizationAggregates::renderResultSet($res, SanitizationAggregates::$fieldMap, new SanitizationAggregates);
    }

    public static function getSanitizationsByDispenser($startDate, $endDate, $organizationIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT dispenser.name AS name, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND user_id IS NOT NULL THEN 1 ELSE 0 END) AS taggedSanitizations, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL AND user_id IS NULL THEN 1 ELSE 0 END) AS untaggedSanitizations, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
        $sql .= "WHERE dispenser_tag_activity.created_at BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dispenser_tag_activity.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        $sql .= "GROUP BY dispenser_tag_activity.dispenser_id ORDER BY sanitizations DESC ";
        $sql .= "LIMIT 10";

        $res = DbUtil::getSelectResult($conn, $sql);
        return DispenserTagUntagAggregates::renderResultSet($res, DispenserTagUntagAggregates::$fieldMap, new DispenserTagUntagAggregates);
    }

    public static function getMonthlyMissedOpportunities($startDate, $endDate, $organizationIdsList=null, $departmentIdList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT CONCAT(DATE_FORMAT(CONCAT(year_number,'-',month_number,'-01'), '%b'),' ',year_number) AS activityDate, missedOpportunities ";
        $sql .= "FROM (SELECT MONTH(dispenser_tag_activity.modified_at) AS month_number, YEAR(dispenser_tag_activity.modified_at) AS year_number, ";
        $sql .= "(SUM(CASE WHEN dispenser_tag_activity.entry_compliant=0 AND dispenser_tag_activity.is_dispenser_hallway=0 THEN 1 ELSE 0 END) + ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.exit_compliant=0 AND dispenser_tag_activity.is_dispenser_hallway=0 AND dispenser_tag_activity.modified_at IS NOT NULL THEN 1 ELSE 0 END)) AS missedOpportunities ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.dispenser_id ";
        $sql .= "WHERE dispenser_tag_activity.modified_at BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= " AND dispenser_tag_activity.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($departmentIdList)) {
            $sql .= " AND dispenser.department_id IN (".implode(",", $departmentIdList).") ";
        }
        $sql .= "GROUP BY YEAR(dispenser_tag_activity.modified_at), MONTH(dispenser_tag_activity.modified_at) ";
        $sql .= "ORDER BY YEAR(dispenser_tag_activity.modified_at), MONTH(dispenser_tag_activity.modified_at)) AS complianceData ";
        $sql .= "LIMIT 12";

        $res = DbUtil::getSelectResult($conn, $sql);
        return MissedOpportunityAggregates::renderResultSet($res, MissedOpportunityAggregates::$fieldMap, new MissedOpportunityAggregates);
    }

    public static function getTotalEventsByUsers($startDate, $endDate, $organizationIdsList=null, $departmentIdList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT CONCAT(user.first_name, ' ', user.last_name) AS name, ";
        $sql .= "SUM(CASE WHEN dispenser_tag_activity.sanitized_at IS NOT NULL THEN 1 ELSE 0 END) AS sanitizations ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN user on user.id=dispenser_tag_activity.user_id ";
        $sql .= "LEFT JOIN dispenser on dispenser.id=dispenser_tag_activity.sanitized_by ";
        $sql .= "WHERE dispenser_tag_activity.sanitized_at BETWEEN '".$startDate."' AND '".$endDate."' AND dispenser_tag_activity.user_id IS NOT NULL ";
        if (!empty($organizationIdsList)) {
            $sql .= "AND dispenser_tag_activity.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($departmentIdList)) {
            $sql .= " AND dispenser.department_id IN (".implode(",", $departmentIdList).") ";
        }
        $sql .= "GROUP BY dispenser_tag_activity.user_id ORDER BY sanitizations DESC ";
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

    public static function getCompliantEventsCount($organizationIdsList, $startDate, $endDate, $userIdsList=null) {
        $conn = DbUtil::connect();

        $sql = "SELECT (SUM(CASE WHEN entry_compliant=1 AND is_dispenser_hallway=0 AND (created_at BETWEEN '".$startDate."' AND '".$endDate."') THEN 1 ELSE 0 END)";
        $sql .= "+SUM(CASE WHEN exit_compliant=1 AND is_dispenser_hallway=0 AND (modified_at BETWEEN '".$startDate."' AND '".$endDate."') THEN 1 ELSE 0 END)) AS compliantCount";
        $sql .= " FROM `dispenser_tag_activity` WHERE tag_id IS NOT NULL ";
        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".$organizationIdsList.")";
        }
        if (!empty($userIdsList)) {
            $sql .= " AND user_id IN (".implode(',', $userIdsList).")";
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

    public static function getTotalEventsByTags($startDate, $endDate, $organizationIdsList, $dispenserGroupIdsList, $assignedTags) {
        $conn = DbUtil::connect();

        $sql = "SELECT name, organizationName, totalEvents ";
        $sql .= "FROM (SELECT tag.name, organization.name as organizationName, count(dta.id)*2 as totalEvents ";
        $sql .= "FROM dispenser_tag_activity as dta LEFT JOIN tag on tag.id=dta.tag_id ";
        $sql .= "LEFT JOIN organization on organization.id=tag.organization_id ";
        $sql .= "WHERE dta.created_at BETWEEN '".$startDate."' AND '".$endDate."' AND dta.user_id IS NULL AND dta.tag_id IS NOT NULL ";
        if (!empty($organizationIdsList)) {
            $sql .= " AND dta.organization_id IN (".implode(",", $organizationIdsList).") ";
        }
        if (!empty($dispenserGroupIdsList)) {
            $sql .= " AND dta.dispenser_group_id IN (".implode(",", $dispenserGroupIdsList).") ";
        }
        $sql .= " GROUP BY dta.tag_id ORDER BY totalEvents) AS totalEventsData ";
        $sql .= " ORDER BY totalEvents DESC LIMIT 5 ";

        $res = DbUtil::getSelectResult($conn, $sql);
        return TotalEventsByTags::renderResultSet($res, TotalEventsByTags::$fieldMap, new TotalEventsByTags);
    }

    public static function getUntaggedEventsCount($startDate, $endDate, $organizationIdsList) {
        $conn = DbUtil::connect();

        $sql = "SELECT count(*) as untaggedEvents FROM dispenser_tag_activity WHERE user_id IS NULL AND modified_at IS NOT NULL ";
        $sql .= "AND created_at BETWEEN '".$startDate."' AND '".$endDate."' ";
        if (!empty($organizationIdsList)) {
            $sql .= " AND organization_id IN (".$organizationIdsList.") ";
        }

        $res = DbUtil::getSelectResult($conn, $sql);
        if ($res && $untaggedEventsCount = $res->fetch_assoc()) {
            if (empty($untaggedEventsCount['untaggedEvents'])) {
                return 0;
            }
            return ($untaggedEventsCount['untaggedEvents']*2);
        }
        return 0;
    }
}
?>
