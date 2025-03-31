<?php
    include 'header.php';
    include_once VIEW.'chart.php';
    include_once CONTROLLER.'TagHistoryController.php';
    include_once CONTROLLER.'StaffController.php';
    $staffController = new StaffController();
    $tagHistoryController = new TagHistoryController(false);
    $staffActivityBoxClass = "col-12 col-sm-12 col-md-12";
    if ($_SESSION['moduleAccessLevel'] == 4) {
        $staffActivityBoxClass = "col-6 col-sm-6 staffActivityBox";
    }
?>

    <div id="eventDashboardView" class="content-wrapper bg-color py-4 px-3 " style="min-height: 588px;">
        <section class="content p-0">
            <div class="container-fluid p-0">
                <div class="row">
                    <?php if ($_SESSION['moduleAccessLevel'] == 4) { ?>
                        <div class="<?=$staffActivityBoxClass;?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>StaffActivity?ref=dashboard&range=MTD')">
                            <div class="small-box bg-color text-center">
                                <div class="inner">
                                    <div class="events-dashboard-cards">
                                        <p class="m-0">Compliance Average Last 30 Days</p>
                                    </div>
                                    <h3 id="monthToDateCompliance" class="m-0"><?=$complianceAverageMTD?>%</h3>
                                </div>
                            </div>
                        </div>

                        <div class="<?=$staffActivityBoxClass;?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>TagHistory?ref=dashboard&dateRange=30days&is_compliant=1')">
                            <div class="small-box bg-color text-center">
                                <div class="inner">
                                    <div class="events-dashboard-cards">
                                        <p class="m-0">Compliant Events Last 30 Days</p>
                                    </div>
                                    <h3 id="totalSanitization" class="m-0"><?=$sanitizationCount?></h3>
                                </div>
                            </div>
                        </div>

                        <div class="<?=$staffActivityBoxClass;?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>TagHistory?ref=dashboard&dateRange=30days&is_compliant=0')">
                            <div class="small-box bg-color text-center">
                                <div class="inner">
                                    <div class="events-dashboard-cards">
                                        <p class="m-0">Missed Opportunities Last 30 Days</p>
                                    </div>
                                    <h3 id="totalMissedOpportunities" class="m-0"><?=$missedOpportunitiesCount?></h3>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="<?=$staffActivityBoxClass;?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>User?ref=staff')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="events-dashboard-cards">
                                    <p class="m-0">Active Users</p>
                                </div>
                                <h3 id="activeUsers" class="m-0"><?=$staffController->getActiveUsersCount()?></h3>
                            </div>
                        </div>
                    </div>

                    <?php if ($_SESSION['moduleAccessLevel'] == 4) { ?>
                        <div class="<?=$staffActivityBoxClass;?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>UnresponsiveUsers')">
                            <div class="small-box bg-color text-center">
                                <div class="inner">
                                    <div class="events-dashboard-cards">
                                        <p class="m-0">Unresponsive Users</p>
                                    </div>
                                    <h3 id="unresponsiveUsers" class="m-0"><?=$staffController->getWeeklyUnresponsiveUsersCount()?></h3>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>

        <div class="row report-header m-0 mb-3 rounded-edges p-3">
            <div class="float-left col-12 col-md-4 p-0">
                <a class="btn" id="printbutton">Print</a>
            </div>
            <div class="dashboardFilterSection d-flex row ml-md-auto mr-md-0 col-12 col-md-auto">
                <div class="d-flex row align-items-baseline m-0 mb-2 mb-md-auto col-12 col-sm-6 col-md-auto px-0">
                    <div class="col-11 col-md-auto px-0">
                        <select id="organizationId" name="organizationId" class="searchableSelectClass" onchange="setDispenserGroup('organizationId', 'dispenserRoomId'); refreshEventsDashboard();" placeholdername="Organization">
                            <option></option>
                            <?php
                            $organizationList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'));
                            foreach ($organizationList as $key=>$value) {
                                $selected = "";
                                if ((empty($_COOKIE['eventsDashboardOrgId']) && $key == $organizationId) || (!empty($_COOKIE['eventsDashboardOrgId']) && $key == $_COOKIE['eventsDashboardOrgId'])) {
                                    $selected = "selected";
                                }
                                echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <?php if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) { ?>
                    <div class="d-flex row align-items-baseline m-0 col-12 col-sm-6 col-md-auto px-0">
                        <div class="col-11 col-md-auto px-0">
                            <select id="dispenserRoomId" name="dispenserRoomId" class="searchableSelectClass" onchange="refreshEventsDashboard()" placeholdername="Group">
                                <option></option>
                                <?php
                                $dispenserGroupList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERGROUPSQL, 'organization_id'));
                                foreach ($dispenserGroupList as $key=>$value) {
                                    $selected = "";
                                    if ((empty($_COOKIE['eventsDashboardGroupId']) && $key == $dispenserGroupId) || (!empty($_COOKIE['eventsDashboardGroupId']) && $key == $_COOKIE['eventsDashboardGroupId'])) {
                                        $selected = "selected";
                                    }
                                    echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div class="row content">
            <?php if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) { ?>
                <div id="missedOpportunitiesVSSanitizationChartDiv" class="col-12 col-sm-12 col-xl-8 px-0">
                    <div class="card card-gray">
                        <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>TagHistory?ref=staff&event=Check In,Check Out', 'organizationId', 'dispenserRoomId')">
                            <h3 class="card-title">Missed Opportunities vs Compliant Events</h3>
                        </div>
                        <div class="card-body chart-body">
                            <div class="chart">
                                <canvas id="missedOpportunitiesVSSanitizationChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                <div id="missedOpportunitiesVSSanitizationChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                    <b>No Data Available</b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } else { ?>
                <div id="sanitizationChartDiv" class="col-12 col-sm-12 col-xl-8 px-0">
                    <div class="card card-gray">
                        <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=staff&dateRange=Year', 'organizationId')">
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
            <?php } ?>

            <div id="activeTagsWithNoUser" class="col-12 col-sm-12 col-xl-4 mb-3 h-auto">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>TagHistory?ref=staff&untagged=true&dateRange=Week', 'organizationId', 'dispenserRoomId')">
                        <h3 class="card-title pl-0">Active Tags With No User Last 7 Days</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div class="chart">
                            <table class='w-100'>
                                <thead>
                                    <tr class="row py-3 card-body-table-header">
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
        </div>

        <div class="row content">
            <?php if (in_array('Entry & Exit Compliance', $_SESSION['moduleAccess'])) { ?>
                <div id="complianceChartDiv" class="col-12 col-sm-12 col-xl-6 px-0">
                    <div class="card card-gray">
                        <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>TagHistory?ref=staff&dateRange=Year', 'organizationId', 'dispenserRoomId')">
                            <h3 class="card-title">Compliance Trend</h3>
                        </div>
                        <div class="card-body chart-body">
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
                        <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=staff&dateRange=30Days', 'organizationId')">
                            <h3 class="card-title">Top Ten Groups Last 30 Days</h3>
                        </div>
                        <div class="card-body chart-body">
                            <div id="sanitizationByDispensersChart" class="chart text-center">
                                <canvas id="sanitizationChartByDispenserGroup" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                <div id="sanitizationChartByDispenserGroupNoData" class="w-100 text-center" style="width: 100%; min-height: <?=$chartHeight?>px; display: none;">
                                    <b>No Data Available</b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="sanitizationChartDiv" class="col-12 col-sm-12">
                    <div class="card card-gray">
                        <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=staff&dateRange=Year', 'organizationId')">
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
            <?php } ?>

            <div id="totalEventsByUserTypesDiv" class="col-12 col-sm-12 col-xl-6 p-0 pr-xl-2">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=staff&dateRange=30Days', 'organizationId')">
                        <h3 class="card-title">Top Ten User Types Last 30 Days</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div id="totalEventsByUserTypesChart" class="chart text-center">
                            <canvas id="totalEventsByUserTypes" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="totalEventsByUserTypesNoData" class="w-100 text-center" style="width: 100%; min-height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="totalEventsByUsersDiv" class="col-12 col-sm-12 col-xl-6 p-0 pr-xl-2">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=staff&dateRange=30Days', 'organizationId')">
                        <h3 class="card-title">Top Ten Users Last 30 Days</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div id="totalEventsByUsersChart" class="chart text-center">
                            <canvas id="totalEventsByUsers" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="totalEventsByUsersNoData" class="w-100 text-center" style="width: 100%; min-height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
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
    checkUserSession();
    var organizationId = $('#organizationId').val();
    var dispenserGroupId = $('#dispenserRoomId').val();
    setCookie('eventsDashboardOrgId', organizationId, 30);
    setCookie('eventsDashboardGroupId', dispenserGroupId, 30);

    $.ajax({
        url: BASE_ADMIN+'StaffActivity?ajax=true',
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
                        $('#sanitizationChartByDispenserGroup').remove();
                        $('<canvas id="sanitizationChartByDispenserGroup" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>').insertBefore('#sanitizationChartByDispenserGroupNoData');
                        $('#sanitizationChartByDispenserGroup').css('display', 'block');
                        $('#sanitizationChartByDispenserGroupNoData').css('display', 'none');
                        doughnutChart(value['dispensers'], value['sanitizations'], 'sanitizationChartByDispenserGroup');
                    } else {
                        $('#sanitizationChartByDispenserGroup').remove();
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

                if (index == "totalEventsByUsers") {
                    $('#totalEventsByUsersDiv .card').css('height', '');
                    if (!jQuery.isEmptyObject(value)) {
                        $('#totalEventsByUsers').remove();
                        $('<canvas id="totalEventsByUsers" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>').insertBefore('#totalEventsByUsersNoData');
                        $('#totalEventsByUsers').css('display', 'block');
                        $('#totalEventsByUsersNoData').css('display', 'none');
                        doughnutChart(value['users'], value['events'], 'totalEventsByUsers');
                    } else {
                        $('#totalEventsByUsers').remove();
                        $('#totalEventsByUsersNoData').css('display', 'block');
                    }
                }

                if (index == "totalEventsByUserTypes") {
                    $('#totalEventsByUserTypesDiv .card').css('height', '');
                    if (!jQuery.isEmptyObject(value)) {
                        $('#totalEventsByUserTypes').remove();
                        $('<canvas id="totalEventsByUserTypes" style="display: inline;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>').insertBefore('#totalEventsByUserTypesNoData');
                        $('#totalEventsByUserTypes').css('display', 'block');
                        $('#totalEventsByUserTypesNoData').css('display', 'none');
                        doughnutChart(value['userTypes'], value['events'], 'totalEventsByUserTypes');
                    } else {
                        $('#totalEventsByUserTypes').remove();
                        $('#totalEventsByUserTypesNoData').css('display', 'block');
                    }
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
