<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'TagHistory.php');
require_once (DB_MODEL.'Dispenser.php');
require_once (DB_MODEL.'Tag.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'Organization.php');

class UserTotalEventsController extends ReportController {

    public function getModel() {
        return "TagHistory";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT o.id AS org_id, dispenser_group.id AS dispenserGroup_id, t.id AS t_id, d.id AS disp_id,";
        $sql .= " tag_history.id, o.name AS organization_id, d.name AS dispenser_id, dispenser_group.name as dispenser_group_id,";
        $sql .= " CASE WHEN tag_history.event='Check In' THEN 'Entry' WHEN tag_history.event='Check Out' THEN 'Exit' ELSE tag_history.event END AS event,";
        $sql .= " t.name AS tag_id, tag_history.tag_rssi, tag_history.created_at, tag_history.user_id AS usr_id,";
        $sql .= " CASE WHEN tag_history.user_id IS NOT NULL THEN concat(user.first_name, ' ', user.last_name) ELSE '' END AS user_id,";
        if (isset($_SESSION['userRoleId']) && $_SESSION['userRoleId'] == 6) {
            $sql .= " CASE WHEN liquid_threshold.dispenser_type=0 THEN 'Sanitizer' WHEN liquid_threshold.dispenser_type=1 THEN 'Soap' END AS dispenser_type,";
        }
        $sql .= " CASE WHEN tag_history.event!='Sanitized' AND tag_history.is_compliant=0 THEN 'NO' WHEN tag_history.event!='Sanitized' AND tag_history.is_compliant=1 THEN 'YES' END AS is_compliant";
        $sql .= " FROM tag_history LEFT JOIN organization o ON o.id=tag_history.organization_id";
        $sql .= " LEFT JOIN dispenser d ON d.id=tag_history.dispenser_id";
        $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=d.dispenser_group_id";
        $sql .= " LEFT JOIN tag t ON t.id=tag_history.tag_id";
        $sql .= " LEFT JOIN user ON user.id=tag_history.user_id";
        if (isset($_SESSION['userRoleId']) && $_SESSION['userRoleId'] == 6) {
            $sql .= " LEFT JOIN liquid_threshold ON liquid_threshold.id=d.liquid_threshold_id";
        }
        $sql .= " WHERE ((tag_history.event='Check In' AND tag_history.dispenser_compliant_events in (1, 3)) OR";
        $sql .= " (tag_history.event='Check Out' AND tag_history.dispenser_compliant_events in (2, 3)) OR (tag_history.event='Sanitized'))";
        if (isset($_SESSION['userRoleId']) && isset($_SESSION['userId']) && $_SESSION['userRoleId'] == 6) {
            $sql .= " AND tag_history.user_id=".$_SESSION['userId'];
        } else {
            $sql .= " AND tag_history.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
            $sql .= " AND t.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        }
        return $sql;
    }

    public function getColumnSpecs() {
        $showColumn = true;
        $showDispenserType = false;
        if (isset($_SESSION['userRoleId']) && $_SESSION['userRoleId'] == 6) {
            $showDispenserType = true;
            if ($_SESSION['moduleAccessLevel'] == 3) {
                $showColumn = false;
            }
        }
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'event' => array('Label'=>'Event', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'event', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Organization', 'field'=>'org_id')),
            'dispenserGroupId' => array('Label'=>'Group', 'Required'=>REQUIRED, 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERGROUPSQL, 'dbFieldName'=>'dispenser_group_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'DispenserGroup', 'field'=>'dispenserGroup_id')),
            'dispenserId' => array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Dispenser', 'field'=>'disp_id')),
            'dispenserType' => array('Label'=>'Type', 'Required'=>REQUIRED, 'Style'=>OPTIONS, 'data'=>BaseController::$TYPEARRAY, 'dbFieldName'=>'dispenser_type', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>$showDispenserType, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'userId' => array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'user_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'User', 'field'=>'usr_id')),
            'tagId' => array('Label'=>'Tag', 'Style'=>OPTIONS, 'sql'=>BaseController::$TAGSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'tag_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'Tag', 'field'=>'t_id')),
            'tagRssi' => array('Label'=>'Tag RSSI (dBm)', 'Style'=>TEXTFIELD, 'dbFieldName'=>'tag_rssi', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'isCompliant' => array('Label'=>'Compliance', 'Style'=>TEXTFIELD, 'dbFieldName'=>'is_compliant', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>$showColumn, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'createdAt' => array('Label'=>'Date', 'Style'=>DATE, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        $orderByIndex = 8;
        if (isset($_SESSION['userRoleId']) && $_SESSION['userRoleId'] == 6) {
            $orderByIndex = 9;
            if ($_SESSION['moduleAccessLevel'] == 3) {
                $orderByIndex = 8;
            }
        }
        return array(
            'name'=>'Event History',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'showFilterIcon'=>true,
            'orderByIndex'=>$orderByIndex,
            'orderByColumn'=>'created_at',
            'order'=>'desc'
        );
    }

    public function getTopFilters() {
        if (isset($_SESSION['userRoleId']) && $_SESSION['userRoleId'] == 6) {
            $filterOptionsArray = array('dispenser_id'=>array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id')));
            $filterOptionsArray['dispenser_type'] = array('Label'=>'Type', 'Style'=>OPTIONS, 'data'=>BaseController::$TYPEARRAY, 'dbFieldName'=>'liquid_threshold.dispenser_type');
            if ($_SESSION['moduleAccessLevel'] == 4) {
                $filterOptionsArray['event'] = array('Label'=>'Event', 'Style'=>OPTIONS, 'data'=>BaseController::$EVENTARRAY, 'Multiple'=>true);
                $filterOptionsArray['is_compliant'] = array('Label'=>'Compliance', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY);
            }
            $filterOptionsArray['created_at'] = array('Label'=>'Date Range', 'Style'=>DATEFILTER);
            return $filterOptionsArray;
        } else {
            return array(
                'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'uod.organization_id')),
                'dispenser_id'=>array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id')),
                'dispenser_group_id'=>array('Label'=>'Group', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id')),
                'event' => array('Label'=>'Event', 'Style'=>OPTIONS, 'data'=>BaseController::$EVENTARRAY, 'Multiple'=>true),
                'is_compliant' => array('Label'=>'Compliance', 'Style'=>OPTIONS, 'data'=>BaseController::$YESNOARRAY),
                'created_at'=>array('Label'=>'Date Range', 'Style'=>DATEFILTER)
            );
        }
    }

    public function renderReport($type, $ajax=false, $params=null) {
        $this->ajax = $ajax;
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        $searchEnable = false;
        include VIEW.'listViewInlineReport.php';
    }
}
?>
