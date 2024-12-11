<?php
include_once UTIL.'dbUtil.php';
include_once ADMIN_UTIL.'RenderUtil.php';

$conn = DbUtil::connect();
$requestData = $_REQUEST;
$isEdit = (!empty($_REQUEST['edit'])?$_REQUEST['edit']:"");
$primaryKey = 'id';
$controllerName = $type.'Controller';
$controllerPath = CONTROLLER.$controllerName.'.php';
$filterSql = "";

if (file_exists($controllerPath)) {
    include_once $controllerPath;
    $controller = new $controllerName(true);
    $user = (!empty($_SESSION['user'])?$_SESSION['user']:"");
    $controller->setUser($user);
    if ($controller->getSqlForTable($type) !== false) {
        $sql = $controller->getSqlForTable($type);
        $pageUrl = $_SERVER['HTTP_REFERER'];
        $queryStr = parse_url($pageUrl, PHP_URL_QUERY);
        if (!empty($queryStr))
            parse_str($queryStr, $queryParams);
        if (!empty($queryParams['ref']) && $queryParams['ref'] == 'dashboard' && !empty($queryParams['type'])) {
            if ($queryParams['type'] == 'offline') {
                $sql .= " AND (dispenser.last_api_call_received<='".date('Y-m-d H:i:s')."' - INTERVAL 2 HOUR OR dispenser.last_api_call_received IS NULL)";
            }
        }
    }
}

$tableName = $controller->getTableName();

if (!empty($requestData['search']['value'])) { // if there is a search parameter, $requestData['search']['value'] contains search parameter
    $searchFields = $controller->getSearchFields();
    if (!empty($searchFields)) {
        $searchSql = BaseController::getSqlConditionalOperator($sql).RenderUtil::getSearchSql($conn, $searchFields, $requestData['search']['value']);
        $sql .= $searchSql;
    }
}
if (!empty($requestData['filter'])) {
    $filterSql = BaseController::getSqlConditionalOperator($sql).RenderUtil::getFilteredSql($topFilters, $requestData, $tableName);
    $sql .= $filterSql;
    if (($type == 'TagHistory' || $type == 'CompliantEvents' || $type == 'MissedOpportunities' || $type == 'UserEntryReport') && strpos($filterSql, 'organization_id') !== false) {
        $sql .= " AND t.organization_id=".$requestData['organization_id']." ";
    } else if (($type == 'DispenserActivityHistory' || $type == 'DispenserEventHistory' || $type == 'StaffPerformance') && strpos($filterSql, 'organization_id') !== false) {
        $sql .= " AND (dispenser_tag_activity.tag_id IS NULL OR (dispenser_tag_activity.tag_id IS NOT NULL AND tag.organization_id=".$requestData['organization_id'].")) ";
    }
}
if (method_exists($controller, 'getAdditionalConditionForTable')) {
    if (!isset($requestData['additionalFilter']) || (isset($requestData['additionalFilter']) && $requestData['additionalFilter'] === "true")) {
        $additionalSql = $controller->getAdditionalConditionForTable($filterSql);
        if (!empty($additionalSql)) {
            $sql .= BaseController::getSqlConditionalOperator($sql).$additionalSql;
        }
    }
}
if (method_exists($controller, 'getGroupBySqlForTable')) {
    $sql .= $controller->getGroupBySqlForTable();
}
if (method_exists($controller, 'getFinalSql')) {
    $sql = $controller->getFinalSql($sql);
}

$totalData = 0;
if (!empty($topOptions['useSqlForCount']) && $topOptions['useSqlForCount']) {
    $totalData = $controller->getNumRowsCount($sql);
} else {
    $totalData = $controller->getTotalDataCount($sql);
}

if (!empty($requestData['order'])) {
    if (!empty($requestData['order'][0]['column']) && !empty($requestData['columns'][$requestData['order'][0]['column']]['data'])) {
        $sql .= " ORDER BY `".$requestData['columns'][$requestData['order'][0]['column']]['data']."` ".$requestData['order'][0]['dir']." ";
    } else {
        $sql .= " ORDER BY `".$dbcolumns[$requestData['order'][0]['column']]."` ".$requestData['order'][0]['dir']." ";
    }
} else if (!empty($topOptions['orderByColumn'])) {
    $sql .= " ORDER BY `".$topOptions['orderByColumn']."` ".$topOptions['order']." ";
}

if ($type == 'TagHistory' || $type == 'UserTotalEvents' || $type == 'CompliantEvents' || $type == 'MissedOpportunities') {
    if (strpos($sql, 'ORDER BY') === false) {
        $sql .= " ORDER BY ";
    } else {
        $sql .= ", ";
    }
    $sql .= "tag_history.id desc ";
}

$_SESSION['listDataQuery'] = $sql;
$limitStart = (!empty($requestData['start']))?$requestData['start']:0;
$limitLength = (!empty($requestData['length']))?$requestData['length']:10;
$sql .= " LIMIT ".$limitStart.",".$limitLength." ";

$conn = DbUtil::connect();
$result = DbUtil::getSelectResult($conn, $sql);
$data = array();
if ($result !== false) {
    $data = RenderUtil::prepareJsonData($type, $result, $columns, $topOptions, $editPermission);
}

$json_data = array(
            "draw"            => intval( $requestData['draw'] ), // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw.
            "recordsTotal"    => intval( $totalData ), // total number of records
            "recordsFiltered" => intval( $totalData ), // total number of records after searching, if there is no searching then totalFiltered = totalData
            "data"            => $data // total data array
            );
echo json_encode($json_data); // send data as json format
?>
