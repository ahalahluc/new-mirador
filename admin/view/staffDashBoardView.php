<?php
    include_once 'header.php';
    include_once VIEW.'chart.php';
    include_once CONTROLLER.'StaffController.php';
    $staffController = new StaffController();
    include_once CONTROLLER.'StaffPerformanceController.php';
    $staffPerformanceController = new StaffPerformanceController(false);
    include_once HELPER.'BaseHelper.php';
    $baseHelper = new BaseHelper();
?>

    <div id="staffDashboardView" class="content-wrapper bg-color px-2 " style="min-height: 588px;">
        <section class="content-header">
            <div class="container-fluid p-0">
                <div class="row mb-2">
                    <div class="col-12">
                        <h1 class="m-0 color-dark-grey">Staff Performance</h1>
                    </div>
                </div>
            </div>
        </section>
        <section class="content">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-6 col-sm-6 col-md-4 cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>TagHistory?ref=dashboard&dateRange=30days')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="staff-dashboard-cards">
                                    <p class="m-0">Compliance Average Last 30 Days</p>
                                </div>
                                <h3 id="compliance" class="m-0"><?=$baseHelper->getMonthToDateCompliance()?>%</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-4 cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>User?ref=staff')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="staff-dashboard-cards">
                                    <p class="m-0">Active Users</p>
                                </div>
                                <h3 id="activeUsers" class="m-0"><?=$staffController->getActiveUsersCount()?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-4 cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>UnresponsiveUsers')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="staff-dashboard-cards">
                                    <p class="m-0">Unresponsive Users</p>
                                </div>
                                <h3 id="unresponsiveUsers" class="m-0"><?=$staffController->getWeeklyUnresponsiveUsersCount()?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid p-0">
                <div class="row report-header m-0 mb-3 rounded-edges p-3">
                    <div class="float-left col-12 col-md-4 p-0">
                        <a class="btn" id="printbutton">Print</a>
                    </div>
                    <div class="dashboardFilterSection d-flex row ml-md-auto mr-md-0 col-12 col-md-auto">
                        <div class="d-flex row align-items-baseline m-0 mb-2 mb-md-auto col-12 col-sm-6 col-md-auto px-0">
                            <div class="col-11 col-md-auto px-0">
                                <select id="organizationId" name="organizationId" class="searchableSelectClass" onchange="setDepartment('organizationId', 'departmentId'); saffDashboardRefreshCharts();" placeholdername="Organization">
                                    <option></option>
                                    <?php
                                    $organizationList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'));
                                    foreach ($organizationList as $key=>$value) {
                                        $selected = "";
                                        if ((empty($_COOKIE['staffDashboardOrgId']) && $key == $organizationId) || (!empty($_COOKIE['staffDashboardOrgId']) && $key == $_COOKIE['staffDashboardOrgId'])) {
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
                                <select id="departmentId" name="departmentId" class="searchableSelectClass" onchange="saffDashboardRefreshCharts();" placeholdername="Department">
                                    <option></option>
                                    <?php
                                    foreach ($departmentList as $key=>$value) {
                                        $selected = "";
                                        if (!empty($_COOKIE['staffDashboardDeptId']) && $key == $_COOKIE['staffDashboardDeptId']) {
                                            $selected = "selected";
                                        }
                                        echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="dashboard-filter-suggestion">
                        <p class="dropdown-suggestion m-0">Organization Not Selected</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="row content mx-0">
            <div id="totalMissedOpportunitiesChartDiv" class="col-12 p-0">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>TagHistory?ref=staff&is_compliant=0&dateRange=Year', 'organizationId')">
                        <h3 class="card-title">Total Missed Opportunities</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div class="chart">
                            <canvas id="totalMissedOpportunitiesChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="totalMissedOpportunitiesChartNoData" class="w-100 text-center" style="width: 100%; height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="totalEventsByUsersDiv" class="col-12 col-sm-12 col-xl-6 p-0 pr-xl-2">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>TagHistory?ref=staff&dateRange=30Days', 'organizationId')">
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

            <div id="missedOpportunitiesBreakupByDepartmentDiv" class="col-12 col-sm-12 col-xl-6 p-0 pl-xl-2">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>TagHistory?ref=staff&is_compliant=0&dateRange=Monthly', 'organizationId')">
                        <h3 class="card-title">Missed Opportunities by Department - Last Month</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div class="chart d-flex justify-content-center">
                            <canvas id="missedOpportunitiesBreakupByDepartment" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="missedOpportunitiesBreakupByDepartmentNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <hr class="border-dark mx-2" style="border-width: medium;">
    </div>
    <div class="row content mx-0 px-2">
        <div class="col-12 col-sm-12 col-xl-12 mt-3">
            <?php  $staffPerformanceController->renderReport('StaffPerformance', false, $params);?>
        </div>
    </div>
</div>

<?php include_once 'footer.php'; ?>
<script>
var charts=[];
/*$(document).ready(function() {
    setTimeout(() => {
        saffDashboardRefreshCharts(true);
    }, 200);
});*/

function saffDashboardRefreshCharts(dateFilter) {
    checkUserSession();
    if (typeof(dateFilter) === 'undefined') {
        dateFilter = false;
    }
    var organizationId = $('#organizationId').val();
    var departmentId = $('#departmentId').val();
    setCookie('staffDashboardOrgId', organizationId, 30);
    setCookie('staffDashboardDeptId', departmentId, 30);

    $.ajax({
        url: BASE_ADMIN+'Staff?ajax=true',
        data: {"organizationId":organizationId, "departmentId":departmentId, 'dateFilter':dateFilter},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            $.each(jsonData,function(index, value) {
                if (index == "totalMissedOpportunities") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#totalMissedOpportunitiesChart').css('display', 'block');
                        $('#totalMissedOpportunitiesChartNoData').css('display', 'none');
                        lineChart(value['date'], value['missedOpportunities'], 'totalMissedOpportunitiesChart', false);
                    } else {
                        $('#totalMissedOpportunitiesChart').css('display', 'none');
                        $('#totalMissedOpportunitiesChartNoData').css('display', 'block');
                    }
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

                if (index == "missedOpportunitiesBreakupByDepartment") {
                    $('#missedOpportunitiesBreakupByDepartmentDiv .card').css('height', '');
                    if (!jQuery.isEmptyObject(value)) {
                        $('#missedOpportunitiesBreakupByDepartment').css('display', 'block');
                        $('#missedOpportunitiesBreakupByDepartmentNoData').css('display', 'none');
                        barChartSingle(value['name'], value['missedopportunities'], 'Missed Opportunities', 'missedOpportunitiesBreakupByDepartment');
                    } else {
                        $('#missedOpportunitiesBreakupByDepartment').css('display', 'none');
                        $('#missedOpportunitiesBreakupByDepartmentNoData').css('display', 'block');
                    }
                }
            });

            if (getCookie('screenWidth') >= 1200) {
                if ($('#totalEventsByUsersDiv .card').height() > $('#missedOpportunitiesBreakupByDepartmentDiv .card').height()) {
                    $('#missedOpportunitiesBreakupByDepartmentDiv .card').css('height', $('#totalEventsByUsersDiv .card').height());
                    $('#totalEventsByUsersDiv .card').css('height', '');
                } else {
                    $('#missedOpportunitiesBreakupByDepartmentDiv .card').css('height', '');
                    $('#totalEventsByUsersDiv .card').css('height', $('#missedOpportunitiesBreakupByDepartmentDiv .card').height());
                }
            }
        }
    });
}

saffDashboardRefreshCharts(true);
</script>
