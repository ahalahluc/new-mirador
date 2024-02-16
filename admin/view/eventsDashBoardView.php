<?php
    include 'header.php';
    include_once VIEW.'chart.php';
    include_once CONTROLLER.'TagHistoryController.php';
    $tagHistoryController = new TagHistoryController(false);
?>

    <div id="eventDashboardView" class="content-wrapper bg-color-light-teal py-4 px-3 " style="min-height: 588px;">
        <section class="content p-0">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-6 col-sm-6 col-md-4">
                        <div class="small-box bg-color-teal color-white text-center">
                            <div class="inner">
                                <div class="events-dashboard-cards">
                                    <p class="m-0">Compliance Average Last 30 Days</p>
                                </div>
                                <h3 id="monthToDateCompliance" class="m-0"><?=$complianceAverageMTD?>%</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-4">
                        <div class="small-box bg-color-teal color-white text-center">
                            <div class="inner">
                                <div class="events-dashboard-cards">
                                    <p class="m-0">Compliant Events Last 30 Days</p>
                                </div>
                                <h3 id="totalSanitization" class="m-0"><?=$sanitizationCount?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-4">
                        <div class="small-box bg-color-teal color-white text-center">
                            <div class="inner">
                                <div class="events-dashboard-cards">
                                    <p class="m-0">Missed Opportunities Last 30 Days</p>
                                </div>
                                <h3 id="totalMissedOpportunities" class="m-0"><?=$missedOpportunitiesCount?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="row bg-color-teal m-0 mb-3 rounded-edges p-3">
            <div class="dashboardFilterSection d-flex row ml-md-auto mr-md-0 col-12 col-md-auto">
                <div class="d-flex row align-items-baseline m-0 mb-2 mb-md-auto col-12 col-sm-6 col-md-auto px-0">
                    <div class="col-11 col-md-auto px-0">
                        <select id="organizationId" name="organizationId" class="searchableSelectClass" onchange="setDispenserGroup('organizationId', 'dispenserRoomId'); refreshEventsDashboard();" placeholdername="Organization">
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

                <div class="d-flex row align-items-baseline m-0 col-12 col-sm-6 col-md-auto px-0">
                    <div class="col-11 col-md-auto px-0">
                        <select id="dispenserRoomId" name="dispenserRoomId" class="searchableSelectClass" onchange="refreshEventsDashboard()" placeholdername="Group">
                            <option></option>
                            <?php
                            $dispenserGroupList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id'));
                            foreach ($dispenserGroupList as $key=>$value) {
                                $selected = "";
                                if ($key == $dispenserGroupId) {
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

        <div class="row content">
            <div id="missedOpportunitiesVSSanitizationChartDiv" class="col-12 col-sm-12 col-xl-8 px-0">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal">
                        <h3 class="card-title">Missed Opportunities vs Compliant Events</h3>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="missedOpportunitiesVSSanitizationChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="missedOpportunitiesVSSanitizationChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="activeTagsWithNoUser" class="col-12 col-sm-12 col-xl-4 mb-3 h-auto">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal">
                        <h3 class="card-title pl-0 color-white">Active Tags With No User Last 7 Days</h3>
                    </div>
                    <div class="card-body">
                        <table class='w-100'>
                            <thead>
                                <tr class="row py-3" style="background-color: #f2f2f2;">
                                    <td class="col-5">Name</td>
                                    <td class="col-4">Organization</td>
                                    <td class="text-center col-3">Total Events</td>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row content">
            <div id="complianceChartDiv" class="col-12 col-sm-12 col-xl-6 px-0">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal">
                        <h3 class="card-title">Compliance Trend</h3>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="complianceChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="complianceChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="sanitizationChartByDispenserGroupDiv" class="col-12 col-sm-12 col-xl-6 p-0 pl-xl-2">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal">
                        <h3 class="card-title">Top Ten Groups Last 30 Days</h3>
                    </div>
                    <div class="card-body p-0" style="margin: 0.7rem 1.25rem;">
                        <div id="sanitizationByDispensersChart" class="chart text-center">
                            <canvas id="sanitizationChartByDispenserGroup" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="sanitizationChartByDispenserGroupNoData" class="w-100 text-center" style="width: 100%; min-height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-sm-12 col-xl-12">
                <div>
                    <?php $tagHistoryController->renderReport('TagHistory', false); ?>
                </div>
    </div>
</div>

<?php include_once 'footer.php'; ?>
<script>
var charts=[];
$(document).ready(function() {
    refreshEventsDashboard();
});

function refreshEventsDashboard() {
    var organizationId = $('#organizationId').val();
    var dispenserGroupId = $('#dispenserRoomId').val();

    $.ajax({
        url: BASE_ADMIN+'Events?ajax=true',
        data: {"organizationId":organizationId, "dispenserGroupId":dispenserGroupId},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            $.each(jsonData,function(index, value) {
                if (index == "missedOpportunitiesVSSanitizationChart") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#missedOpportunitiesVSSanitizationChart').css('display', 'block');
                        $('#missedOpportunitiesVSSanitizationChartLegend').css('display', 'flex');
                        $('#missedOpportunitiesVSSanitizationChartNoData').css('display', 'none');
                        lineChart(value['date'], value['chartData'], 'missedOpportunitiesVSSanitizationChart', true);
                    } else {
                        $('#missedOpportunitiesVSSanitizationChart').css('display', 'none');
                        $('#missedOpportunitiesVSSanitizationChartLegend').css('display', 'none');
                        $('#missedOpportunitiesVSSanitizationChartNoData').css('display', 'block');
                    }
                }

                if (index == "complianceTrend") {
                    $('#complianceChartDiv .card').css('height', '');
                    if (!jQuery.isEmptyObject(value)) {
                        $('#complianceChart').css('display', 'block');
                        $('#complianceChartNoData').css('display', 'none');
                        lineChart(value['date'], value['compliance'], 'complianceChart', false, true);
                    } else {
                        $('#complianceChart').css('display', 'none');
                        $('#complianceChartNoData').css('display', 'block');
                    }
                }

                if (index == "sanitizationsByDispenserGroup") {
                    $('#sanitizationChartByDispenserGroupDiv .card').css('height', '');
                    if (!jQuery.isEmptyObject(value)) {
                        $('#sanitizationByDispensersChart').parent().css('margin', '1.25rem');
                        $('#sanitizationChartByDispenserGroup').remove();
                        $('<canvas id="sanitizationChartByDispenserGroup" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>').insertBefore('#sanitizationChartByDispenserGroupNoData');
                        $('#sanitizationChartByDispenserGroup').css('display', 'block');
                        $('#sanitizationChartByDispenserGroupNoData').css('display', 'none');
                        doughnutChart(value['dispensers'], value['sanitizations'], 'sanitizationChartByDispenserGroup');
                    } else {
                        $('#sanitizationChartByDispenserGroup').remove();
                        $('#sanitizationByDispensersChart').parent().css('margin', '');
                        $('#sanitizationChartByDispenserGroupNoData').css('display', 'block');
                    }
                }

                if (index == "activeTagsWithNoUser") {
                    if (jQuery.isEmptyObject(value)) {
                        $('#activeTagsWithNoUser thead').css('display', 'none');
                        value = '<tr><td class="text-center col-12"><b>No Data Available</b></td></tr>';
                    } else {
                        $('#activeTagsWithNoUser thead').css('display', 'block');
                    }
                    $('#activeTagsWithNoUser tbody').empty();
                    $('#activeTagsWithNoUser tbody').html(value);
                }

                if (index == 'tagHistory') {
                    if (!jQuery.isEmptyObject(value[0])) {
                        $('#organization_id').val(value[0]).change();
                    } else {
                        $('#organization_id').val('').change();
                    }
                    setTimeout(() => {
                        if (!jQuery.isEmptyObject(value[1])) {
                            $('#dispenser_group_id').val(value[1]).change();
                        } else {
                            $('#dispenser_group_id').val('').change();
                        }
                        filterData('filter');
                    }, 1000);
                }
            });

            if (getCookie('screenWidth') >= 1200) {
                if ($('#complianceChartDiv .card').height() > $('#sanitizationChartByDispenserGroupDiv .card').height()) {
                    $('#sanitizationChartByDispenserGroupDiv .card').css('height', $('#complianceChartDiv .card').height());
                    $('#complianceChartDiv .card').css('height', '');
                } else {
                    $('#sanitizationChartByDispenserGroupDiv .card').css('height', '');
                    $('#complianceChartDiv .card').css('height', $('#sanitizationChartByDispenserGroupDiv .card').height());
                }

                $('#activeTagsWithNoUser .card').css('height', $('#missedOpportunitiesVSSanitizationChartDiv .card').height());
            }
        }
    });
}
</script>
