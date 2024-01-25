<?php
    include 'header.php';
    include_once CONTROLLER.'DispenserEventHistoryController.php';
    include_once VIEW.'chart.php';
    $dispenserEventHistoryController = new DispenserEventHistoryController(false);
?>

    <div id="eventDashboardView" class="content-wrapper bg-color-light-teal float-right dataTableContent " style="min-height: 588px;">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-12">
                        <h1 class="m-0 color-dark-grey">Dispenser Rollup</h1>
                    </div>
                </div>
            </div>
        </section>
        <section class="content">
            <div class="container-fluid">
                <div class="row bg-color-teal mb-3 mx-0 rounded-edges" style="padding: .75rem 1.25rem;">
                    <div class="d-flex form-inline" style="margin-left: auto; margin-right: 0;">
                        <div style="width: 250px;">
                            <select id="organizationId" name="organizationId" class="searchableSelectClass" onchange="refreshDispenserRollupDashboard();" placeholdername="Organization">
                                <option></option>
                                <?php
                                $organizationList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'));
                                foreach ($organizationList as $key=>$value) {
                                    $selected = "";
                                    if ($key == $organizationId) {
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
            <div id="sanitizationChartDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal">
                        <h3 class="card-title">Total Dispense Count</h3>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="sanitizationChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="sanitizationChartNoData" class="w-100 text-center" style="width: 100%; height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="sanitizationChartByDispensersDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal">
                        <h3 class="card-title">Top Ten Dispensers Last 30 Days</h3>
                    </div>
                    <div class="card-body p-0" style="margin: 1.25rem;">
                        <div id="sanitizationByDispensersChart" class="chart text-center">
                            <canvas id="sanitizationChartByDispensers" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="sanitizationChartByDispensersNoData" class="w-100 text-center" style="width: 100%; height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="taggedSanitizationChartDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal">
                        <h3 class="card-title">Tagged Dispense Events</h3>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="taggedSanitizationChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="taggedSanitizationChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="unTaggedSanitizationChartDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal">
                        <h3 class="card-title">Untagged Dispense Events</h3>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="unTaggedSanitizationChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="unTaggedSanitizationChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mx-0">
            <div class="col-12 col-sm-12 col-xl-12">
                <div style="padding: 0 7.5px 15px;">
                    <?php $dispenserEventHistoryController->renderReport('DispenserEventHistory', false); ?>
                </div>
    </div>
</div>

<?php include_once 'footer.php'; ?>
<script>
var charts=[];
$(document).ready(function() {
    refreshDispenserRollupDashboard(true);
});

function refreshDispenserRollupDashboard(dateFilter) {
    if (typeof(dateFilter) === 'undefined') {
        dateFilter = false;
    }
    var organizationId = $('#organizationId').val();

    $.ajax({
        url: BASE_ADMIN+'DispenserRollup?ajax=true',
        data: {"organizationId":organizationId, 'dateFilter':dateFilter},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            $.each(jsonData,function(index, value) {
                if (index == "totalSanitizationCount") {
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
                        $('#sanitizationChartByDispensersChart').parent().css('margin', '1.25rem');
                        $('#sanitizationChartByDispensers').remove();
                        $('<canvas id="sanitizationChartByDispensers" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>').insertBefore('#sanitizationChartByDispensersNoData');
                        $('#sanitizationChartByDispensers').css('display', 'block');
                        $('#sanitizationChartByDispensersNoData').css('display', 'none');
                        //doughnutChart(value['dispensers'], value['sanitizations'], 'sanitizationChartByDispensers');
                        barChart(value['dispensers'], value['taggedSanitizations'], 'Tagged Dispense Count', value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDispensers', true);
                    } else {
                        $('#sanitizationChartByDispensersChart').parent().css('margin', '');
                        $('#sanitizationChartByDispensers').remove();
                        $('#sanitizationChartByDispensers').css('display', 'none');
                        $('#sanitizationChartByDispensersNoData').css('display', 'block');
                    }
                }

                if (index == "taggedSanitizationChart") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#taggedSanitizationChart').css('display', 'block');
                        $('#taggedSanitizationChartNoData').css('display', 'none');
                        lineChart(value['date'], value['sanitizations'], 'taggedSanitizationChart', false);
                    } else {
                        $('#taggedSanitizationChart').css('display', 'none');
                        $('#taggedSanitizationChartNoData').css('display', 'block');
                    }
                }

                if (index == "unTaggedSanitizationChart") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#unTaggedSanitizationChart').css('display', 'block');
                        $('#unTaggedSanitizationChartNoData').css('display', 'none');
                        lineChart(value['date'], value['sanitizations'], 'unTaggedSanitizationChart', false);
                    } else {
                        $('#unTaggedSanitizationChart').css('display', 'none');
                        $('#unTaggedSanitizationChartNoData').css('display', 'block');
                    }
                }

                if (index == 'dispenserEventHistory') {
                    if (!jQuery.isEmptyObject(value[0])) {
                        $('#organization_id').val(value[0]).change();
                    } else {
                        $('#organization_id').val('').change();
                    }
                    if (!jQuery.isEmptyObject(value[1])) {
                        $('#created_at').val(value[1]);
                    }
                    filterData('filter');
                }
            });

            if (getCookie('screenWidth') >= 1200) {
                if ($('#sanitizationChartByDispensersDiv .card').height() > $('#sanitizationChartDiv .card').height()) {
                    $('#sanitizationChartDiv .card').css('height', $('#sanitizationChartByDispensersDiv .card').height());
                    $('#sanitizationChartByDispensersDiv .card').css('height', '');
                } else {
                    $('#sanitizationChartDiv .card').css('height', '');
                    $('#sanitizationChartByDispensersDiv .card').css('height', $('#sanitizationChartDiv .card').height());
                }
            }
        }
    });
}
</script>
