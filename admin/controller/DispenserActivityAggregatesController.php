<?php
require_once (DB_MODEL.'DispenserActivityAggregates.php');

class DispenserActivityAggregatesController extends BaseController {

    public function getModel() {
        return "DispenserActivityAggregates";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT * FROM ".DispenserActivityAggregates::$tableName;
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'activityDate' => array('Label'=>'Activity Date', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'activity_date', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'Hidden'=>false),
            'organizationId' => array('Label'=>'Organization Id', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'Hidden'=>false),
            'dispenserId' => array('Label'=>'Dispenser Id', 'Style'=>TEXTFIELD, 'dbFieldName'=>'dispenser_id', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'Hidden'=>false),
            'userId' => array('Label'=>'User Id', 'Style'=>TEXTFIELD, 'dbFieldName'=>'user_id', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'Hidden'=>false),
            'sanitization' => array('Label'=>'Sanitization', 'Style'=>TEXTFIELD, 'dbFieldName'=>'sanitization', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'Hidden'=>false),
            'missedOpportunity' => array('Label'=>'Missed Opportunity', 'Style'=>TEXTFIELD, 'dbFieldName'=>'missed_opportunity', 'onChange'=>'', 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'Hidden'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Dispenser Activity Aggregates',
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
                'sent_date'=>array('Label'=>array('Start Date', 'End Date'), 'Style'=>DATEFILTER)
            );
        } else {
            return array(
                'sent_date'=>array('Label'=>array('Start Date', 'End Date'), 'Style'=>DATEFILTER)           );
        }
        */
        return array(
        );
    }
}
?>
