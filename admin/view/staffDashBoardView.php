<?php
    include_once 'header.php';
    include_once VIEW.'chart.php';
    include_once CONTROLLER.'StaffController.php';
    $staffController = new StaffController();
    include_once CONTROLLER.'StaffPerformanceController.php';
    $staffPerformanceController = new StaffPerformanceController(false);
?>

    <div id="eventDashboardView" class="content-wrapper bg-color-light-teal py-4 px-2 " style="min-height: 588px;">
        <section class="content">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-6 col-sm-6 col-md-4">
                        <div class="small-box bg-color-teal color-white text-center">
                            <div class="inner">
                                <div class="staff-dashboard-cards">
                                    <p class="m-0">Compliance Average Last 30 Days</p>
                                </div>
                                <h3 id="compliance" class="m-0"><?=$staffController->getMonthToDateCompliance()?>%</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-4">
                        <div class="small-box bg-color-teal color-white text-center">
                            <div class="inner">
                                <div class="staff-dashboard-cards">
                                    <p class="m-0">Active Users</p>
                                </div>
                                <h3 id="activeUsers" class="m-0"><?=$staffController->getActiveUsersCount()?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-4">
                        <div class="small-box bg-color-teal color-white text-center">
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
                <div class="row bg-color-teal m-0 mb-3 rounded-edges p-3">
                    <div class="dashboardFilterSection d-flex row ml-md-auto mr-md-0">
                        <div class="d-flex row align-items-baseline m-0 mb-2 mb-md-auto mr-md-3 col-12 col-md-auto px-0">
                            <label class="color-white col-6 col-md-auto px-0">Organization&nbsp;&nbsp;</label>
                            <div class="col-6 col-md-auto px-0">
                                <select id="organizationId" name="organizationId" class="searchableSelectClass" onchange="setDepartment('organizationId', 'departmentId'); saffDashboardRefreshCharts();" placeholdername="Organization">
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

                        <div class="d-flex row align-items-baseline m-0 col-12 col-md-auto px-0">
                            <label class="color-white col-6 col-md-auto px-0">Department&nbsp;&nbsp;</label>
                            <div class="col-6 col-md-auto px-0">
                                <select id="departmentId" name="departmentId" class="searchableSelectClass" onchange="saffDashboardRefreshCharts();" placeholdername="Department">
                                    <option></option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="row content mx-0">
            <div id="totalMissedOpportunitiesChartDiv" class="col-12 col-sm-12 col-xl-8 p-0">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal">
                        <h3 class="card-title">Total Missed Opportunities</h3>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="totalMissedOpportunitiesChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$barChartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="totalMissedOpportunitiesChartNoData" class="w-100 text-center" style="width: 100%; height: <?=$barChartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="relatedRecordsSection" class="col-12 col-sm-12 col-xl-4 mb-3 h-auto">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal">
                        <h3 class="card-title pl-0 color-white">Related Records</h3>
                    </div>
                    <div class="card-body">
                        <!-- <div class="form-group">
                            <a class="ahref" href="#">Staff Rounding</a>
                        </div>
                        <hr/> -->
                        <div class="form-group">
                            <a class="ahref" href="<?=BASE_ADMIN?>UnresponsiveUsers">Unresponsive Users</a>
                        </div>
                        <hr/>
                        <div class="form-group">
                            <a class="ahref" href="<?=BASE_ADMIN?>UserSnapshot">User Snapshot</a>
                        </div>
                        <!-- <hr/>
                        <div class="form-group">
                            <a class="ahref" href="#">User Rounding</a>
                        </div> -->
                    </div>
                </div>
            </div>

            <div id="totalEventsByUsersDiv" class="col-12 col-sm-12 col-xl-6 p-0 pr-xl-2">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal">
                        <h3 class="card-title">Total Events by Volume - Top Ten Users Last 30 Days</h3>
                    </div>
                    <div class="card-body p-0" style="margin: 0.7rem 1.25rem;">
                        <div id="totalEventsByUsersChart" class="chart text-center">
                            <canvas id="totalEventsByUsers" style="display: inline;" width="731" height="<?=$pieChartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="totalEventsByUsersNoData" class="w-100 text-center" style="width: 100%; min-height: <?=$barChartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="missedOpportunitiesBreakupByDepartmentDiv" class="col-12 col-sm-12 col-xl-6 p-0 pl-xl-2">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal">
                        <h3 class="card-title">Missed Opportunities by Department - Last Month</h3>
                    </div>
                    <div class="card-body">
                        <div class="chart d-flex justify-content-center">
                            <canvas id="missedOpportunitiesBreakupByDepartment" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$barChartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="missedOpportunitiesBreakupByDepartmentNoData" class="w-100 text-center" style="height: <?=$barChartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row content mx-0">
            <div class="col-12 col-sm-12 col-xl-12 px-0">
                <?php  $staffPerformanceController->renderReport('StaffPerformance', false, $params);?>
            </div>
        </div>
    </div>
</div>

<?php include_once 'footer.php'; ?>
<script>
var charts=[];
$(document).ready(function() {
    setDepartment('organizationId', 'departmentId');
    saffDashboardRefreshCharts(true);
});

function saffDashboardRefreshCharts(dateFilter) {
    if (typeof(dateFilter) === 'undefined') {
        dateFilter = false;
    }
    var organizationId = $('#organizationId').val();
    var departmentId = $('#departmentId').val();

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
                        $('#totalEventsByUsersChart').parent().css('margin', '1.25rem');
                        $('#totalEventsByUsers').remove();
                        $('<canvas id="totalEventsByUsers" style="display: inline;" width="731" height="<?=$pieChartHeight?>" class="chartjs-render-monitor"></canvas>').insertBefore('#totalEventsByUsersNoData');
                        $('#totalEventsByUsers').css('display', 'block');
                        $('#totalEventsByUsersNoData').css('display', 'none');
                        doughnutChart(value['users'], value['events'], 'totalEventsByUsers');
                    } else {
                        $('#totalEventsByUsersChart').parent().css('margin', '');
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

                if (index == 'staffPerformance') {
                    if (!jQuery.isEmptyObject(value[0])) {
                        $('#organization_id').val(value[0]).change();
                    } else {
                        $('#organization_id').val('').change();
                    }
                    setTimeout(() => {
                        if (!jQuery.isEmptyObject(value[1])) {
                            $('#department_id').val(value[1]).change();
                        } else {
                            $('#department_id').val('').change();
                        }
                        if (!jQuery.isEmptyObject(value[2])) {
                           $('#activity_date').val(value[2]);
                        }
                        filterData('filter');
                    }, 1000);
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
</script>
