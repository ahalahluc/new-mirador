<?php
include_once ADMIN_UTIL.'RenderUtil.php';
$role = (!empty($_SESSION['role'])?$_SESSION['role']:"");

if (!isset($columns) || empty($columns)) {
    $errorMessage = "Column list not found!";
}

$applyFilter = 0;
if (!empty($params) && !empty($params['ref']) && $params['ref']=='dashboard') {
    $applyFilter = 1;
    if (!empty($params['dateRange'])) {
        $startDate = gmdate('Y-m-d');
        $endDate = gmdate('Y-m-d');
        if ($params['dateRange'] == 'Monthly') {
            $startDate = gmdate('Y-m-d', strtotime("-1 month"));
        } else if ($params['dateRange'] == 'BiWeekly') {
            $startDate = gmdate('Y-m-d', strtotime("-15 days"));
        } else if ($params['dateRange'] == 'Weekly') {
            $startDate = gmdate('Y-m-d', strtotime("-7 days"));
        } else if ($params['dateRange'] == 'Daily') {
            $startDate = gmdate('Y-m-d', strtotime("-1 days"));
        }
    }
    if (!empty($params['organizationId'])) {
        $filterOrganizationId = $params['organizationId'];
    }
    if (!empty($params['userTypeId'])) {
        $filterUserTypeId = $params['userTypeId'];
    }
}

if (isset($errorMessage) && !empty($errorMessage)) {
    echo $errorMessage;
} else {
?>

<div class="content-wrapper bg-color" style="min-height: 593px;">
    <section class="content px-0">
        <div class="container-fluid px-0">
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
                        <?php if (!empty($getAdditionalFilter)) { ?>
                            <a id="additionalFilter" class="btn ahref" onclick="filterData('filter')"><?=$getAdditionalFilter?><input type="checkbox" name="applyAdditionalFilter" id="applyAdditionalFilter" value="true" /></a>
                        <?php } ?>
                        <?php if ((!empty($topOptions['showFilterIcon']) && $topOptions['showFilterIcon']) || (!isset($topOptions['showFilterIcon']) && !empty($topFilters))) { ?>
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
<?php include_once 'footer.php'; ?>
<script>
var charts=[];
function refreshDispenserRollupDashboard(chartHeight) {
    if (typeof chartHeight === 'undefined') {
        chartHeight = $("#monthDispenseCountChart").attr("height");
    }
    checkUserSession();
    var organizationId = $('#organizationId').val();
    setCookie('dispenserRollupOrgId', organizationId, 30);

    $.ajax({
        url: BASE_ADMIN+'DispenserRollup?ajax=true',
        data: {"organizationId":organizationId},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            $.each(jsonData,function(index, value) {
                if (index == "sanitizationCountChart") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#sanitizationChart').css('display', 'block');
                        $('#sanitizationChartNoData').css('display', 'none');
                        lineChart(value['date'], value['sanitizations'], 'sanitizationChart', false);
                    } else {
                        $('#sanitizationChart').css('display', 'none');
                        $('#sanitizationChartNoData').css('display', 'block');
                    }
                }

                if (index == "sanitizationsByDispenser") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#sanitizationChartByDispensers').css('display', 'block');
                        $('#sanitizationChartByDispensersNoData').css('display', 'none');
                        barChart(value['dispensers'], value['taggedSanitizations'], 'Tagged Dispense Count', value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDispensers', true);
                    } else {
                        $('#sanitizationChartByDispensers').css('display', 'none');
                        $('#sanitizationChartByDispensersNoData').css('display', 'block');
                    }
                }

                if (index == "monthDispenseCountChart") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#monthDispenseCountChart').remove();
                        $('<canvas id="monthDispenseCountChart" style="max-height: 100%; max-width: 100%;" width="731" height="'+chartHeight+'" class="chartjs-render-monitor"></canvas>').insertBefore('#monthDispenseCountChartNoData');
                        $('#monthDispenseCountChart').css('display', 'block');
                        $('#monthDispenseCountChartNoData').css('display', 'none');
                        doughnutChart(value['labels'], value['counts'], 'monthDispenseCountChart');
                    } else {
                        $('#monthDispenseCountChart').css('display', 'none');
                        $('#monthDispenseCountChartNoData').css('display', 'block');
                    }
                }

                if (index == "taggedUntaggedSanitizationsByDispenserGroup") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#sanitizationChartByDispensersGroup').css('display', 'block');
                        $('#sanitizationChartByDispensersGroupNoData').css('display', 'none');
                        barChart(value['dispenserGroups'], value['taggedSanitizations'], 'Tagged Dispense Count', value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDispensersGroup', true);
                    } else {
                        $('#sanitizationChartByDispensersGroup').css('display', 'none');
                        $('#sanitizationChartByDispensersGroupNoData').css('display', 'block');
                    }
                }

                if (index == "taggedUntaggedSanitizationsByDepartment") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#sanitizationChartByDepartment').css('display', 'block');
                        $('#sanitizationChartByDepartmentNoData').css('display', 'none');
                        barChart(value['departments'], value['taggedSanitizations'], 'Tagged Dispense Count', value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDepartment', true);
                    } else {
                        $('#sanitizationChartByDepartment').css('display', 'none');
                        $('#sanitizationChartByDepartmentNoData').css('display', 'block');
                    }
                }
            });
        }
    });
}
refreshDispenserRollupDashboard();
</script>
<?php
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
$columnListCounter = 0;
if (isset($searchEnable)) {
    $searching = $searchEnable;
}
include_once(VIEW.'datatablesJS.php');
?>
