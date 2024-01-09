<?php
include_once ADMIN_UTIL.'RenderUtil.php';
$responseHtml = "";

if (!isset($columns) || empty($columns)) {
    $errorMessage = "Column list not found!";
} else if (!isset($entity) || empty($entity)) {
    $errorMessage = "No Data found to be displayed!";
}

if (empty($errorMessage)) {
    $responseHtml = '<section class="content">';
    $responseHtml .= '<div class="container-fluid p-0">';
    $responseHtml .= '<div style="width: 100%; margin: 0 auto; display: table;">';
    $responseHtml .= '<div class="card container-lg" style="box-shadow: none;">';
    $responseHtml .= '<div class="card-body login-card-body">';

    foreach($columns as $key=>$column) {
        if(isset($column['visibleInDetail']) && $column['visibleInDetail']==false) {
            continue;
        }
        $responseHtml .= '<div class="form-group">';
        $responseHtml .= '<label>'.RenderUtil::getColumnName($column).':&nbsp;&nbsp;</label>'.(property_exists($entity, $key)?$entity->$key:"");
        $responseHtml .= '</div>';
        $responseHtml .= '<hr>';
    }
    if ($editPermission) {
        $responseHtml .= '<a href="'.BASE_ADMIN.$type.'/'.$id.'/PUT" class="mr-2" style="color:#343a40">';
        $responseHtml .= '<i class="fa fa-pencil fa-fw" style="font-size: 1.4rem"></i>';
        $responseHtml .= '</a>';
    }
    $responseHtml .= '</div>';
    $responseHtml .= '</div>';
    $responseHtml .= '</section>';
} else {
    $responseHtml = $errorMessage;
}
$response = array('success'=>1, 'data'=>$responseHtml);
echo json_encode($response);
?>
