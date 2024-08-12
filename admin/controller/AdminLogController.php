<?php
require_once (DB_MODEL.'AdminLog.php');

class AdminLogController extends BaseController {

    public function getModel() {
        return "AdminLog";
    }

    public function getSqlForTable($type) {
        if (in_array($_SESSION['role'], BaseController::$ADMIN_ROLES)) {
            $sql = "SELECT admin_log.id, admin_log.method, CONCAT(user.first_name, ' ', user.last_name) as user_id, organization.name as organization_id,";
            $sql .= " admin_log.entity_name, admin_log.record_id, admin_log.delta, admin_log.changed_at";
            $sql .= " FROM admin_log";
            $sql .= " LEFT JOIN user ON user.id=admin_log.user_id";
            $sql .= " LEFT JOIN organization ON organization.id=admin_log.organization_id";
            $sql .= " WHERE admin_log.organization_id in (".implode(",", $_SESSION['organizationIdList']).")";
        } else {
            $sql = "SELECT admin_log.id, admin_log.method, CONCAT(user.first_name, ' ', user.last_name) as user_id, organization.name as organization_id,";
            $sql .= " admin_log.entity_name, admin_log.record_id, admin_log.delta, admin_log.changed_at";
            $sql .= " FROM admin_log";
            $sql .= " LEFT JOIN user ON user.id=admin_log.user_id";
            $sql .= " LEFT JOIN organization ON organization.id=admin_log.organization_id";
            $sql .= " WHERE admin_log.user_id=".$this->getUser()->id;
        }
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'id' => array('Label'=>'Id', 'Style'=>NONE, 'dbFieldName'=>'id', 'Hidden'=>false, 'visibleInList'=>false, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'changedAt' => array('Label'=>'Changed At', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'changed_at', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true, 'hyperlink'=>array('className'=>'AdminLog', 'field'=>'id')),
            'organizationId' => array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'Required'=>REQUIRED, 'dbFieldName'=>'organization_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'userId' => array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::$USERSQL, 'Required'=>REQUIRED, 'dbFieldName'=>'user_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'entityName' => array('Label'=>'Entity', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'entity_name', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'method' => array('Label'=>'Method', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'method', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'recordId' => array('Label'=>'Record Id', 'Style'=>TEXTFIELD, 'Required'=>REQUIRED, 'dbFieldName'=>'record_id', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true),
            'delta' => array('Label'=>'Change Set', 'Style'=>TEXTFIELD, 'dbFieldName'=>'delta', 'onChange'=>'', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>true, 'visibleInCreate'=>true, 'visibleInEdit'=>true)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Admin Log',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>0,
            'orderByColumn'=>'changed_at',
            'order'=>'desc'
        );
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id')),
            'user_id'=>array('Label'=>'User', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'uod.organization_id')),
            'entity_name'=>array('Label'=>'Entity', 'Style'=>OPTIONS, 'sql'=>'SELECT DISTINCT entity as value, entity as name FROM permission'),
            'changed_at'=>array('Label'=>'Changed At', 'Style'=>DATEFILTER)
        );
    }
}
?>
