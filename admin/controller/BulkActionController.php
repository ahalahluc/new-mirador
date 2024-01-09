<?php
abstract class BulkActionController extends BaseController {

    public abstract function getBulkActionOptions();

    protected function updateOrganizationDepartment($listValues, $conditionalField, $updateFields) {
        return false;
    }

    protected function updateStatus($listValues, $conditionalField, $updateFields) {
        return false;
    }

    protected function handleUpdateAction($params) {
        $functionName = $params['updateAction'];
        $updateFields = $params;
        unset($updateFields['listIds']);
        unset($updateFields['updateAction']);
        unset($updateFields['Save']);
        $res = $this->$functionName($params['listIds'], "id", $updateFields);
        $response = new Response;
        if ($res === true) {
            $response->code = 0;
            $response->message = "SUCCESS";
        } else {
            $response->code = 1;
            $response->message = $res;
        }
        echo json_encode($response);
    }

    public function showList($type, $editPermission, $deletePermission, $ajax=false, $params=null) {
        $columns = $this->getColumnSpecs();
        $topFilters = $this->getTopFilters();
        $topOptions = $this->getTopOptions();
        $bulkActionOptions = $this->getBulkActionOptions();
        if (method_exists($this, 'getAdditionalFilter')) {
            $getAdditionalFilter = $this->getAdditionalFilter();
        }
        if ($this->ajax) {
            $dbcolumns = $this->getDbFields();
            include VIEW.'jsonDataList.php';
        } else {
            include VIEW.'listViewBulkAction.php';
        }
    }
}
