<?php
abstract class ReportController extends BaseController {

    public function getDashboardFilterField($params) {
        return null;
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        $dashboardFilterField = $this->getDashboardFilterField($params);
        if (method_exists($this, 'getAdditionalFilter')) {
            $getAdditionalFilter = $this->getAdditionalFilter();
        }
        if ($this->ajax) {
            $dbcolumns = $this->getDbFields();
            include VIEW.'jsonDataList.php';
        } else {
            include VIEW.'listViewReport.php';
        }
    }
}
?>
