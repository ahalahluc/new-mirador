<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'DispenserTagActivity.php');
require_once (DB_MODEL.'Dispenser.php');
require_once (DB_MODEL.'Tag.php');
require_once (DB_MODEL.'User.php');
require_once (DB_MODEL.'Organization.php');

class DispenserTagActivityController extends BaseController {

    protected static $CHECKEDIN = array(0=>'CHECKED OUT', 1=>'CHECKED IN');

    public function getModel() {
        return "DispenserTagActivity";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT dispenser_tag_activity.id, d.name AS dispenser_id, t.name AS tag_id,";
        $sql .= " CONCAT(u.first_name, ' ', u.last_name) AS user_id,";
        $sql .= " o.name AS organization_id, dispenser_group.name as dispenser_group_id,";
        $sql .= " dispenser_tag_activity.sanitized_at,";
        $sql .= " d1.name as sanitized_by, dispenser_tag_activity.last_updated_at,";
        $sql .= " dispenser_tag_activity.created_at, dispenser_tag_activity.modified_at";
        $sql .= " FROM dispenser_tag_activity";
        $sql .= " LEFT JOIN dispenser d ON d.id=dispenser_tag_activity.dispenser_id";
        $sql .= " LEFT JOIN dispenser d1 ON d1.id=dispenser_tag_activity.sanitized_by";
        $sql .= " LEFT JOIN user u ON u.id=dispenser_tag_activity.user_id";
        $sql .= " LEFT JOIN dispenser_group ON dispenser_group.id=d.dispenser_group_id";
        $sql .= " LEFT JOIN tag t ON t.id=dispenser_tag_activity.tag_id";
        $sql .= " LEFT JOIN organization o ON o.id=dispenser_tag_activity.organization_id";
        $sql .= " WHERE dispenser_tag_activity.organization_id IN (".implode(",", $_SESSION['organizationIdList']).")";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false, 'hyperlink'=>array('className'=>'DispenserTagActivity', 'field'=>'id')),
            'dispenserId' => array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'dispenser_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'tagId' => array('Label'=>'Tag', 'Style'=>OPTIONS, 'sql'=>BaseController::$TAGSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'tag_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'userId' => array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERSQL, 'dbFieldName'=>'user_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'dispenserGroupId' => array('Label'=>'Group', 'Required'=>REQUIRED, 'Style'=>OPTIONS, 'sql'=>BaseController::$DISPENSERGROUPSQL, 'dbFieldName'=>'dispenser_group_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'sanitizedAt' => array('Label'=>'Sanitized At', 'Style'=>DATE, 'dbFieldName'=>'sanitized_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'sanitizedBy' => array('Label'=>'Sanitized By', 'Style'=>DATE, 'dbFieldName'=>'sanitized_by', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'lastUpdatedAt' => array('Label'=>'Last Updated At', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'last_updated_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>false),
            'createdAt' => array('Label'=>'Created At', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'created_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>false),
            'modifiedAt' => array('Label'=>'Modified At', 'Style'=>TEXTFIELD, 'dbFieldName'=>'modified_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Dispenser Tag Activity',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'id',
            'order'=>'desc'
        );
    }

    public function getTopFilters() {
        return array(
            'dispenser_id'=>array('Label'=>'Dispenser', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id')),
            'tag_id'=>array('Label'=>'Tag', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$TAGSQL, 'organization_id')),
            'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'uod.organization_id')),
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id')),
            'dispenser_group_id'=>array('Label'=>'Group', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id')),
            'sanitized_at'=>array('Label'=>'Sanitized At', 'Style'=>DATEFILTER),
            'last_updated_at'=>array('Label'=>'Last Updated At', 'Style'=>DATEFILTER)
        );
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        if (!empty($params['dailyCounter'])) {
            echo json_encode(DispenserTagActivity::getDailyDispenseEvents($params['entityName'], array($params['recordId'])));
        } else {
            parent::showList($type, $editPermission, $deletePermission, $ajax, $params);
        }
    }
}
?>
