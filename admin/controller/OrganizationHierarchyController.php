<?php
require_once (DB_MODEL.'Organization.php');
require_once (DB_MODEL.'OrganizationType.php');
require_once (DB_MODEL.'User.php');

class OrganizationHierarchyController extends BaseController {

    public function getModel() {
        return "Organization";
    }

    public function getSqlForTable($type) {
        $sql = "SELECT * FROM organization WHERE id=##VALUES##";
        return $sql;
    }

    public function getColumnSpecs() {
    }

    public function getTopOptions() {
        return array(
            'name'=>'Organization Hierarchy',
            'showInNav'=>true,
            'bulkAction'=>false,
            'uploadOption'=>false,
            'showDeleted'=>false,
        );
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $subOrganizationIds = array();
        $organizationDepartmentList = array();
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        $sql = BaseController::getSqlWithSuffix($this->getSqlForTable($type), $_SESSION['organizationId']);
        $subOrganizationList = Organization::getSubOrganizationList($_SESSION['organizationId']);
        if (!empty($subOrganizationList)) {
            $subOrganizationIds = array_keys($subOrganizationList);
        }
        if (!empty($subOrganizationIds)) {
            $organizationDepartmentList = Department::getDepartmentsByOrganization(implode(',', $subOrganizationIds));
        }
        $organizationDepartment = Department::getDepartmentsByOrganization($_SESSION['organizationId']);
        include VIEW.'organizationHierarchyView.php';
    }
}
?>
