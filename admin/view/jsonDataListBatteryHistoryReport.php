<?php
include_once UTIL.'dbUtil.php';
include_once ADMIN_UTIL.'RenderUtil.php';

$conn = DbUtil::connect();
$requestData = $_REQUEST;
$totalData = 0;
$result = false;

if (!empty($requestData['dispenser_id'])) {
    $controllerName = $type.'Controller';
    $controllerPath = CONTROLLER.$controllerName.'.php';
    if (file_exists($controllerPath)) {
        include_once $controllerPath;
        $controller = new $controllerName(true);
        $user = (!empty($_SESSION['user'])?$_SESSION['user']:"");
        $controller->setUser($user);
        if ($controller->getSqlForTable($type) !== false) {
            $sql = $controller->getSqlForTable($type);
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
    }

    $conn = DbUtil::connect();
    $totalData = 0;
    $countSql = 'SELECT COUNT(*) as count '.substr($sql, stripos($sql, 'from'));
    $result = DbUtil::getSelectResult($conn, $countSql);
    if ($result && $row = mysqli_fetch_array($result)) {
        $totalData = $row['count'];
    }

    if (!empty($requestData['order'])) {
        if (!empty($requestData['order'][0]['column']) && !empty($requestData['columns'][$requestData['order'][0]['column']]['data'])) {
            $sql .= " ORDER BY `".$requestData['columns'][$requestData['order'][0]['column']]['data']."` ".$requestData['order'][0]['dir']." ";
        } else {
            $sql .= " ORDER BY ".$dbcolumns[$requestData['order'][0]['column']]." ".$requestData['order'][0]['dir']." ";
        }
    } else if (!empty($topOptions['orderByColumn'])) {
        $sql .= " ORDER BY ".$topOptions['orderByColumn']." ".$topOptions['order']." ";
    }
    $_SESSION['listDataQuery'] = $sql;
    $limitStart = (!empty($requestData['start']))?$requestData['start']:0;
    $limitLength = (!empty($requestData['length']))?$requestData['length']:10;
    $sql .= " LIMIT ".$limitStart.",".$limitLength." ";
    $conn = DbUtil::connect();
    $result = DbUtil::getSelectResult($conn, $sql);
}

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
