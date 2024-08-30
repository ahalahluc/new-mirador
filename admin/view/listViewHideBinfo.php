<?php
include_once ADMIN_UTIL.'RenderUtil.php';
$role = (!empty($_SESSION['role'])?$_SESSION['role']:"");
if ($this->ajax != true) {
    include 'header.php';
}

$applyFilter = 0;
if (!empty($params) && !empty($params['ref']) && $params['ref']=='relatedReport' && !empty($params['dispenserId'])) {
    $applyFilter = 1;
    $filterDispenserId = $params['dispenserId'];
}

if (!isset($columns) || empty($columns)) {
    $errorMessage = "Column list not found!";
}

if (isset($errorMessage) && !empty($errorMessage)) {
    echo $errorMessage;
} else {
?>

<div class="content-wrapper bg-color" style="min-height: 593px;">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-12">
                    <h1 class="m-0 color-dark-grey"><?=$topOptions['name']?></h1>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="row bg-color report-header rounded-edges" style="min-height:55px;padding:9px 0px;margin:0 0 10px 0;">
                <div class="col-12 col-md-5">
                    <div id="export">
                    </div>
                    <div id="exportText">
                        <div class="color-white text-center text-md-left pb-1 pb-md-0" style="padding-left: 0.75rem; font-size: 0.7rem;">Export files containing over 10,000 records will be emailed.</div>
                    </div>
                </div>
                <div class="col-12 col-md-7">
                    <div style="float:right; display: table;" class="dt-buttons">
                        <?php if ($authenticationController->userHasPermission($user, $type, 'POST')) { ?>
                            <a class="btn ahref" href="<?=BASE_ADMIN.$type?>/-1/POST" style="min-width:50px;">Create New</a>
                        <?php } ?>
                        <?php if (!empty($topFilters)) { ?>
                            <button class="btn filter-btn" onclick="showFilters()" style="min-width:50px;margin-right:0px;">
                                <i class="fa fa-filter fa-1x" aria-hidden="true" style="line-height: 1.4em;"></i>
                            </button>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php if (!empty($topFilters)) {
                echo RenderUtil::getTopFilterBarHtml($topFilters);
            } ?>
            <div id="fieldconfig" class="row" style="display:none;margin:20px 0;border-bottom:1px solid #343a40;">
                <div class="form-group form-inline w-100">
                </div>
            </div>
            <table id="records" class="table table-bordered table-hover dataTable" style="width:100%; margin-top: 0px !important;">
                <thead>
                    <tr role="row">
                        <?php
                        foreach($columns as $key=>$column) {
                            if(isset($column['visibleInList']) && $column['visibleInList']==false) {
                                continue;
                            }
                            echo '<th>'.RenderUtil::getColumnName($column).'</th>';
                        } ?>
                    </tr>
                </thead>
            </table>
        </div>
    </section>
</div>
<?php
}
if($this->ajax != true) {
    include 'footer.php';
}

$columnStr = "[";
foreach ($columns as $key=>$column) {
    if(isset($column['visibleInList']) && $column['visibleInList']==false) {
        continue;
    }
    $dbField = $column['dbFieldName'];
    $columnStr .= '{"data":"'.$dbField.'"},';
}
$columnStr .= "]";

$sortIndex = (!empty($topOptions['orderByIndex']))?$topOptions['orderByIndex']:0;
$sortOrder = (!empty($topOptions['order']))?$topOptions['order']:'asc';
$bInfo = false;
$columnListCounter = 1;
$showFilters = true;
$searching = false;
include_once(VIEW.'datatablesJS.php');
?>
