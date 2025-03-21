<?php
require_once (CONTROLLER.'ReportController.php');
require_once (DB_MODEL.'DispenserTagActivity.php');

class UnassignedTagsController extends ReportController {

    public function getModel() {
        return "DispenserTagActivity";
    }

    public function getSqlForTable($type) {
        $startDate = gmdate('Y-m-d', strtotime("-7 days"));
        $sql = "SELECT tag.name, organization.name as organizationName, count(dispenser_tag_activity.id)*2 as totalEvents ";
        $sql .= "FROM dispenser_tag_activity LEFT JOIN tag on tag.id=dispenser_tag_activity.tag_id ";
        $sql .= "LEFT JOIN organization on organization.id=tag.organization_id ";
        $sql .= "WHERE DATE(dispenser_tag_activity.created_at)>='".$startDate."' ";
        $sql .= "AND dispenser_tag_activity.user_id IS NULL AND dispenser_tag_activity.tag_id IS NOT NULL ";
        $sql .= "AND dispenser_tag_activity.organization_id IN (".implode(",", $_SESSION['organizationIdList']).") ";
        $sql .= "AND tag.organization_id IN (".implode(",", $_SESSION['organizationIdList']).") ";
        return $sql;
    }

    public function getGroupBySqlForTable() {
        $sql = " GROUP BY dispenser_tag_activity.tag_id ";
        return $sql;
    }

    public function getColumnSpecs() {
        return array(
            'name' => array('Label'=>'Name', 'dbFieldName'=>'name', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'organizationName' => array('Label'=>'Organization', 'dbFieldName'=>'organizationName', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false),
            'totalEvents' => array('Label'=>'Total Events', 'dbFieldName'=>'totalEvents', 'Hidden'=>false, 'visibleInList'=>true, 'visibleInDetail'=>false, 'visibleInCreate'=>false, 'visibleInEdit'=>false)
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
            'orderByColumn'=>'totalEvents',
            'order'=>'DESC',
            'useSqlForCount'=>true
        );
    }

    public function getTopFilters() {
        return array();
    }
}
?>
