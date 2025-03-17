<?php
include_once dirname(dirname(__FILE__)).'/conf/config.php';
include_once DB_UTIL.'dbUtil.php';

class Aggregates {

    public function __construct($values = array()) {
        foreach($values as $k => $v)
            $this->$k = $v;
    }

    public static function dbToObject($row, $fieldMap) {
        $values = array();
        if (!empty($row) && !empty($fieldMap)) {
            foreach ($fieldMap as $phpField=>$dbField) {
                if (array_key_exists($dbField, $row)) {
                    $values[$phpField] = $row[$dbField];
                }
            }
        }
        return $values;
    }

    public static function renderResultSet($resultSet, $map, $class) {
        if ($resultSet != null) {
            while ($row = $resultSet->fetch_assoc()) {
                $values = self::dbToObject($row, $map);
                $object = new $class($values);
                $objects[] = $object;
            }
            if(!empty($objects)) {
                return $objects;
            }
        }
        return false;
    }
}

class ComplianceAggregates extends Aggregates {

    public static $fieldMap = array('activityDate'=>'activityDate', 'compliance'=>'compliance');

    /**
    *@var $activityDate
    **/
    var $activityDate;
    /**
    *@var $compliance
    **/
    var $compliance;
}

class SanitizationAggregates extends Aggregates {

    public static $fieldMap = array('activityDate'=>'activityDate', 'sanitizations'=>'sanitizations');

    /**
    *@var $activityDate
    **/
    var $activityDate;
    /**
    *@var $sanitizations
    **/
    var $sanitizations;
}

class MissedOpportunityAggregates extends Aggregates {

    public static $fieldMap = array('activityDate'=>'activityDate', 'missedOpportunities'=>'missedOpportunities');

    /**
    *@var $activityDate
    **/
    var $activityDate;
    /**
    *@var $missedOpportunities
    **/
    var $missedOpportunities;
}

class SanitizationMissedOpportunityAggregates extends SanitizationAggregates {

    public static $fieldMap = array('activityDate'=>'activityDate', 'sanitizations'=>'sanitizations', 'missedOpportunities'=>'missedOpportunities');

    /**
    *@var $missedOpportunities
    **/
    var $missedOpportunities;
}

class UserAggregates extends Aggregates {

    public static $fieldMap = array('name'=>'name', 'compliance'=>'compliance', 'missedOpportunities'=>'missedOpportunities',
        'lastDispenseEvent'=>'lastDispenseEvent', 'userType'=>'userType');

    /**
    *@var $name
    **/
    var $name;
    /**
    *@var $compliance
    **/
    var $compliance;
    /**
    *@var $missedOpportunities
    **/
    var $missedOpportunities;
    /**
    *@var $lastDispenseEvent
    **/
    var $lastDispenseEvent;
    /**
    *@var $userType
    **/
    var $userType;
}

class DispenserAggregates extends Aggregates {

    public static $fieldMap = array('name'=>'name', 'sanitizations'=>'sanitizations');

    /**
    *@var $name
    **/
    var $name;
    /**
    *@var $sanitizations
    **/
    var $sanitizations;
}

class DispenserTagUntagAggregates extends Aggregates {

    public static $fieldMap = array('name'=>'name', 'sanitizations'=>'sanitizations', 'taggedSanitizations'=>'taggedSanitizations', 'untaggedSanitizations'=>'untaggedSanitizations');

    /**
    *@var $name
    **/
    var $name;
    /**
    *@var $sanitizations
    **/
    var $sanitizations;
    /**
    *@var $taggedSanitizations
    **/
    var $taggedSanitizations;
    /**
    *@var $untaggedSanitizations
    **/
    var $untaggedSanitizations;
}

class DepartmentAggregates extends Aggregates {

    public static $fieldMap = array('name'=>'name', 'missedOpportunities'=>'missedOpportunities');

    /**
    *@var $name
    **/
    var $name;
    /**
    *@var $missedOpportunities
    **/
    var $missedOpportunities;
}

class TotalEventsByTags extends Aggregates {

    public static $fieldMap = array('name'=>'name', 'organizationName'=>'organizationName', 'totalEvents'=>'totalEvents');

    /**
    *@var $name
    **/
    var $name;
    /**
    *@var $organizationName
    **/
    var $organizationName;
    /**
    *@var $totalEvents
    **/
    var $totalEvents;
}

class BatteryHistoryVoltage extends Aggregates {

    public static $fieldMap = array('activityDate'=>'activityDate', 'batteryVoltage'=>'batteryVoltage');

    /**
    *@var $activityDate
    **/
    var $activityDate;
    /**
    *@var $batteryVoltage
    **/
    var $batteryVoltage;
}
?>
