<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'DispenserTagActivity.php');

class UnassignedTagsController extends ReportController {

    public function getModel() {
        return "DispenserTagActivity";
    }

    public function getSqlForTable($type) {
        $startDate = gmdate('Y-m-d', strtotime("-7 days"));
        /*$sql = "SELECT tag.name AS tag_id, organization.name AS organization_id, count(dispenser_tag_activity.id)*2 AS total_events ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN tag on tag.id=dispenser_tag_activity.tag_id ";
        $sql .= "LEFT JOIN organization on organization.id=tag.organization_id ";
        $sql .= "WHERE DATE(dispenser_tag_activity.created_at)>='".$startDate."' ";
        $sql .= "AND dispenser_tag_activity.user_id IS NULL AND dispenser_tag_activity.tag_id IS NOT NULL ";
        $sql .= "AND dispenser_tag_activity.organization_id IN (".implode(",", $_SESSION['organizationIdList']).") ";
        $sql .= "AND tag.organization_id IN (".implode(",", $_SESSION['organizationIdList']).") ";*/


        $sql = "SELECT tag.name AS tag_id, organization.name AS organization_id, count(tag_history.id) AS total_events ";
        $sql .= "FROM tag_history LEFT JOIN tag on tag.id=tag_history.tag_id ";
        $sql .= "LEFT JOIN organization on organization.id=tag.organization_id ";
        $sql .= "WHERE DATE(tag_history.created_at)>='".$startDate."' AND tag.user_id IS NULL ";
        $sql .= "AND tag_history.user_id IS NULL AND tag_history.tag_id IS NOT NULL AND tag_history.event!='Sanitized' ";
        $sql .= "AND tag_history.organization_id IN (".implode(",", $_SESSION['organizationIdList']).") ";
        $sql .= "AND tag.organization_id IN (".implode(",", $_SESSION['organizationIdList']).") ";
        $sql .= "AND tag.is_active=1 ";
        //$sql .= " AND ((tag_history.event='Check In' AND tag_history.dispenser_compliant_events IN (1,3))";
        //$sql .= " OR (tag_history.event='Check Out' AND tag_history.dispenser_compliant_events IN (2,3)))";
        return $sql;
    }

    public function getGroupBySqlForTable() {
        $sql = " GROUP BY tag_history.tag_id ";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'tagId' => array('Label'=>'Name', 'dbFieldName'=>'tag_id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'organizationId' => array('Label'=>'Organization', 'dbFieldName'=>'organization_id', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'totalEvents' => array('Label'=>'Total Events', 'dbFieldName'=>'total_events', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
        );
    }

    public function getTopOptions() {
        return array(
            'name'=>'Unassigned Tags',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
            'orderByIndex'=>2,
            'orderByColumn'=>'total_events',
            'order'=>'DESC',
            'useSqlForCount'=>true
        );
    }

    public function getTopFilters() {
        return array(
            'organization_id'=>array('Label'=>'Organization', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'), 'dbFieldName'=>'tag_history.organization_id', 'onChange'=>'setTag(\'organization_id\', \'tag_id\', \'\');'),
            'tag_id'=>array('Label'=>'Name', 'Style'=>OPTIONS, 'sql'=>BaseController::getFilteredSqlForOrganization(BaseController::$TAGSQL, 'organization_id'), 'dbFieldName'=>'tag_history.tag_id'),
        );
    }
}
?>
