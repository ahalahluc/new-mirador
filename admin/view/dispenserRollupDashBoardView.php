<?php
    include 'header.php';
    include_once CONTROLLER.'DispenserEventHistoryController.php';
    include_once VIEW.'chart.php';
    $dispenserEventHistoryController = new DispenserEventHistoryController(false);
?>

    <div id="eventDashboardView" class="content-wrapper bg-color " style="min-height: 588px;">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-12">
                        <h1 class="m-0 color-dark-grey">Dispenser Activity Rollup</h1>
                    </div>
                </div>
            </div>
        </section>
        <section class="content">
            <div class="container-fluid">
                <div class="row mb-3 mx-0 report-header rounded-edges" style="padding: .75rem 1.25rem;">
                    <div class="float-left col-12 col-sm-4 p-0">
                        <a class="btn" id="printbutton">Print</a>
                    </div>
                    <div class="d-flex form-inline" style="margin-left: auto; margin-right: 0;">
                        <div style="width: 250px;">
                            <select id="organizationId" name="organizationId" class="searchableSelectClass" onchange="refreshDispenserRollupDashboard();" placeholdername="Organization">
                                <option></option>
                                <?php
                                $organizationList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'));
                                foreach ($organizationList as $key=>$value) {
                                    $selected = "";
                                    if ((empty($_COOKIE['dispenserRollupOrgId']) && $key == $organizationId) || (!empty($_COOKIE['dispenserRollupOrgId']) && $key == $_COOKIE['dispenserRollupOrgId'])) {
                                        $selected = "selected";
                                    }
                                    echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="row content m-0">
            <div id="sanitizationChartDiv" class="col-12 col-sm-12">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=relatedReport&dateRange=Year', 'organizationId')">
                        <h3 class="card-title">Dispense Counts</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div class="chart">
                            <canvas id="sanitizationChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="sanitizationChartNoData" class="w-100 text-center" style="width: 100%; height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="sanitizationChartByDispensersDiv" class="col-12 col-sm-12 <?=(in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])?'col-xl-6':'col-xl-12')?>">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=dashboard&range=30Days', 'organizationId')">
                        <h3 class="card-title">Top Ten Dispensers Last 30 Days</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div id="sanitizationByDispensersChart" class="chart text-center">
                            <canvas id="sanitizationChartByDispensers" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="sanitizationChartByDispensersNoData" class="w-100 text-center" style="width: 100%; height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) { ?>
                <div id="monthDispenseCountChartDiv" class="col-12 col-sm-12 col-xl-6">
                    <div class="card card-gray">
                        <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=dashboard&range=30Days', 'organizationId')">
                            <h3 class="card-title">Total Dispense Count Last 30 Days</h3>
                        </div>
                        <div class="card-body chart-body">
                            <div class="chart">
                                <canvas id="monthDispenseCountChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                <div id="monthDispenseCountChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                    <b>No Data Available</b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <div id="sanitizationChartByDispensersGroupDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=dashboard&range=30Days', 'organizationId')">
                        <h3 class="card-title">Top Ten Groups Last 30 Days</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div id="sanitizationByDispensersGroupChart" class="chart text-center">
                            <canvas id="sanitizationChartByDispensersGroup" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="sanitizationChartByDispensersGroupNoData" class="w-100 text-center" style="width: 100%; height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="sanitizationChartByDepartmentDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=dashboard&range=30Days', 'organizationId')">
                        <h3 class="card-title">Top Ten Departments Last 30 Days</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div id="sanitizationByDepartmentChart" class="chart text-center">
                            <canvas id="sanitizationChartByDepartment" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="sanitizationChartByDepartmentNoData" class="w-100 text-center" style="width: 100%; height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <hr class="mx-2 border-dark" style="border-width: medium;">
    </div>

    <div class="row mx-0">
        <div class="col-12 col-sm-12 col-xl-12 mt-3">
            <div style="padding: 0 7.5px 15px;">
                <?php $dispenserEventHistoryController->renderReport('DispenserEventHistory', false); ?>
            </div>
</div>

<?php include_once 'footer.php'; ?>
<script>
var charts=[];
$(document).ready(function() {
    refreshDispenserRollupDashboard(true);
});

function refreshDispenserRollupDashboard(dateFilter) {
    checkUserSession();
    if (typeof(dateFilter) === 'undefined') {
        dateFilter = false;
    }
    var organizationId = $('#organizationId').val();
    setCookie('dispenserRollupOrgId', organizationId, 30);

    $.ajax({
        url: BASE_ADMIN+'DispenserRollup?ajax=true',
        data: {"organizationId":organizationId, 'dateFilter':dateFilter},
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
                        $('#sanitizationChartByDispensers').remove();
                        $('<canvas id="sanitizationChartByDispensers" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>').insertBefore('#sanitizationChartByDispensersNoData');
                        $('#sanitizationChartByDispensers').css('display', 'block');
                        $('#sanitizationChartByDispensersNoData').css('display', 'none');
                        barChart(value['dispensers'], value['taggedSanitizations'], 'Tagged Dispense Count', value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDispensers', true);
                    } else {
                        $('#sanitizationChartByDispensers').remove();
                        $('#sanitizationChartByDispensers').css('display', 'none');
                        $('#sanitizationChartByDispensersNoData').css('display', 'block');
                    }
                }

                if (index == "monthDispenseCountChart") {
                    if (!jQuery.isEmptyObject(value)) {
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
                        $('#sanitizationChartByDispensersGroup').remove();
                        $('<canvas id="sanitizationChartByDispensersGroup" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>').insertBefore('#sanitizationChartByDispensersGroupNoData');
                        $('#sanitizationChartByDispensersGroup').css('display', 'block');
                        $('#sanitizationChartByDispensersGroupNoData').css('display', 'none');
                        barChart(value['dispenserGroups'], value['taggedSanitizations'], 'Tagged Dispense Count', value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDispensersGroup', true);
                    } else {
                        $('#sanitizationChartByDispensersGroup').remove();
                        $('#sanitizationChartByDispensersGroup').css('display', 'none');
                        $('#sanitizationChartByDispensersGroupNoData').css('display', 'block');
                    }
                }

                if (index == "taggedUntaggedSanitizationsByDepartment") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#sanitizationChartByDepartment').remove();
                        $('<canvas id="sanitizationChartByDepartment" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>').insertBefore('#sanitizationChartByDepartmentNoData');
                        $('#sanitizationChartByDepartment').css('display', 'block');
                        $('#sanitizationChartByDepartmentNoData').css('display', 'none');
                        barChart(value['departments'], value['taggedSanitizations'], 'Tagged Dispense Count', value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDepartment', true);
                    } else {
                        $('#sanitizationChartByDepartment').remove();
                        $('#sanitizationChartByDepartment').css('display', 'none');
                        $('#sanitizationChartByDepartmentNoData').css('display', 'block');
                    }
                }
            });

            /*if (getCookie('screenWidth') >= 1200) {
                if ($('#sanitizationChartByDispensersDiv .card').height() > $('#sanitizationChartDiv .card').height()) {
                    $('#sanitizationChartDiv .card').css('height', $('#sanitizationChartByDispensersDiv .card').height());
                    $('#sanitizationChartByDispensersDiv .card').css('height', '');
                } else {
                    $('#sanitizationChartDiv .card').css('height', '');
                    $('#sanitizationChartByDispensersDiv .card').css('height', $('#sanitizationChartDiv .card').height());
                }
            }*/
        }
    });
}
</script>
