<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';
include_once DB_MODEL.'BaseModel.php';

class TotalEventsAggregates extends BaseModel {

    public static $tableName = 'total_events_aggregates';
    public static $fieldMap = array('id'=>'id', 'dispenserId'=>'dispenser_id', 'dispenserName'=>'dispenser_name', 'dispenserGroupId'=>'dispenser_group_id',
        'dispenserGroupName'=>'dispenser_group_name', 'organizationId'=>'organization_id', 'organizationName'=>'organization_name',
        'monthLastDate'=>'month_last_date', 'dispenserType'=>'dispenser_type', 'totalEvents'=>'total_events');

    /**
     *@var $id integer
     */
    var $id;
    /**
     *@var $dispenserId integer
     */
    var $dispenserId;
    /**
     *@var $dispenserName string
     */
    var $dispenserName;
    /**
     *@var $dispenserGroupId integer
     */
    var $dispenserGroupId;
    /**
     *@var $dispenserGroupName string
     */
    var $dispenserGroupName;
    /**
     *@var $organizationId integer
     */
    var $organizationId;
    /**
     *@var $organizationName string
     */
    var $organizationName;
    /**
     *@var $monthLastDate string
     */
    var $monthLastDate;
    /**
     *@var $dispenserType string
     */
    var $dispenserType;
    /**
     *@var $totalEvents string
     */
    var $totalEvents;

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
     *initializes an TotalEventsAggregates object
     *validates that all necessary field values are provided
     *@param $id integer the TotalEventsAggregates id; pass an id <0 to get an empty TotalEventsAggregates object
     *@param $values array if _every_ member variable is passed here by name, then we avoid a db call
     */
    public static function get($id, $values=null, $full=false) {
        if ($values && is_array($values)) {
            if (isset($values['id'])) {
                $totalEventsAggregates = new TotalEventsAggregates($values);
                return $totalEventsAggregates;
            } //end if all required values are set
        } //end if $values is an array
        if (isset($id) && $id < 0) {
            return new TotalEventsAggregates; //return an empty object
        }
        // if we got a valid id (but weren't spoon-fed the member values),
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        } else {
            $sql = "SELECT * from ".self::$tableName." WHERE id=".$id;
        }
        
        $res = DbUtil::getSelectResult($conn, $sql);
        $totalEventsAggregates = parent::renderResultSet($res, self::$fieldMap, new TotalEventsAggregates);
        if ($totalEventsAggregates !== false && !empty($totalEventsAggregates)) {
            return $totalEventsAggregates[0];
        }
        return null;
    }

    /**
     *returns the totalEventsAggregates
     */
    public static function getAll($full=false) {
        $conn = DbUtil::connect();
        if ($full) {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        } else {
            $sql = "select * from ".self::$tableName." ORDER BY id DESC";
        }
        $res = DbUtil::getSelectResult($conn, $sql);
        return parent::renderResultSet($res, self::$fieldMap, new TotalEventsAggregates);
    }

    public static function getTotalEventsAggregatesData($organizationId, $dispenserActivityDuration) {
        $conn = DbUtil::connect();
        $responseData = array();
        $endDate = date('Y-m-t');
        if ($dispenserActivityDuration == 'Last12Months' || empty($dispenserActivityDuration)) {
            $startDate = date('Y-m-01', strtotime('-11 months'));
        } else if ($dispenserActivityDuration == 'CurrentCalendarYear') {
            $startDate = date('Y-01-01');
        } else if ($dispenserActivityDuration == 'LastCalendarYear') {
            $lastYear = date('Y', strtotime('-1 years'));
            $startDate = $lastYear.'-01-01';
            $endDate = $lastYear.'-12-31';
        }
        $responseData['startDate'] = $startDate;
        $responseData['endDate'] = $endDate;

        $sql = "SELECT * FROM total_events_aggregates WHERE organization_id=".$organizationId." AND month_last_date>='".$startDate."' ";
        $sql .= "AND month_last_date<='".$endDate."' ORDER BY dispenser_group_name asc, dispenser_name asc, month_last_date asc";

        if ($res = DbUtil::getSelectResult($conn, $sql)) {
            while ($rec = $res->fetch_assoc()) {
                $responseData['total_events'][$rec['dispenser_group_id']][$rec['dispenser_type']][$rec['dispenser_id']][$rec['month_last_date']] = $rec['total_events'];
                $responseData['dispenser_groups'][$rec['dispenser_group_id']] = $rec['dispenser_group_name'];
                $responseData['dispensers'][$rec['dispenser_id']] = $rec['dispenser_name'];
            }
        }
        return $responseData;
    }
}
?>
