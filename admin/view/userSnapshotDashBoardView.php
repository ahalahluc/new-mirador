<?php
    include 'header.php';
    include_once CONTROLLER.'UserTotalEventsController.php';
    include_once VIEW.'chart.php';
    $userTotalEventsController = new UserTotalEventsController(false);

    if (!empty($_SESSION['organizations'])) {
        $organizationConfiguration = json_decode($_SESSION['organizations'][0]->configuration, true);
    }
?>

    <div id="eventDashboardView" class="content-wrapper bg-color-light-teal " style="min-height: 588px;">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-12">
                        <h1 class="m-0 color-dark-grey">User Snapshot</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row bg-color-teal m-0 mb-3 rounded-edges p-3">
                    <div class="dashboardFilterSection d-flex row ml-md-auto mr-md-0">
                        <div class="d-flex row align-items-baseline m-0 mb-2 mb-md-auto mr-md-3 col-12 col-md-auto px-0">
                            <label class="color-white col-6 col-md-auto px-0">User&nbsp;&nbsp;</label>
                            <div class="col-6 col-md-auto px-0">
                                <select id="userId" name="userId" class="searchableSelectClass" onchange="refreshUserSnapshot()" placeholdername="User">
                                    <option></option>
                                    <?php
                                    $userList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'uod.organization_id'));
                                    foreach ($userList as $key=>$value) {
                                        $selected = "";
                                        if ($key == $userId) {
                                            $selected = "selected";
                                        }
                                        echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex row align-items-baseline m-0 col-12 col-md-auto px-0">
                            <label class="color-white col-6 col-md-auto px-0">Date Range&nbsp;&nbsp;</label>
                            <div class="col-6 col-md-auto px-0">
                                <select id="duration" name="duration" onchange="refreshUserSnapshot()" placeholdername="Duration">
                                    <option value="Monthly" selected="">Monthly</option>
                                    <option value="BiWeekly">Two Weeks</option>
                                    <option value="Weekly">Weekly</option>
                                    <option value="Daily">Daily</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row m-0 mb-3">
                    <div class="row m-0 d-flex w-100" style="padding: .75rem 0;">
                        <div class="col-12 col-md-4 text-md-left ">
                            <label>Last Login:&nbsp;&nbsp;</label>
                            <span class="text-nowrap" id="lastLogin"></span>
                        </div>
                        <div class="col-12 col-md-4 text-md-center">
                            <label>Last Dispenser Used:&nbsp;&nbsp;</label>
                            <span class="text-nowrap" id="lastDispenserUsed"></span>
                        </div>
                        <div class="col-12 col-md-4 text-md-right">
                            <label>Last Dispense Event:&nbsp;&nbsp;</label>
                            <span class="text-nowrap" id="lastDispenseEvent"></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row m-0">
                    <div id="complianceTrendChartDiv" class="col-12 col-sm-12 col-xl-12 p-0">
                      <div class="card card-gray">
                        <div id="complianceTrendChartLegend" class="chart-legend d-flex justify-content-center w-100">
                            <ul class="3-legend">
                                <li><h5 class="m-0" style="color: #666;">Compliance Trend</h5></li>
                            </ul>
                        </div>
                        <div class="card-body">
                          <div class="chart">
                            <canvas id="complianceTrendChart" style="max-height: 100%; max-width: 100%;" width="850" height="<?=$barChartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="complianceTrendChartNoData" class="w-100 text-center" style="height: <?=$barChartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>

                <div class="row m-0">
                    <div id="dispenseEventsByDepartmentChartDiv" class="col-12 col-sm-12 col-xl-6 p-0">
                        <div class="card card-gray">
                            <div class="card-header bg-color-teal">
                                <h3 class="card-title">Dispense Events By Department</h3>
                            </div>
                            <div class="card-body">
                                <div class="chart">
                                    <canvas id="dispenseEventsByDepartmentChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$barChartHeight?>" class="chartjs-render-monitor"></canvas>
                                    <div id="dispenseEventsByDepartmentChartNoData" class="w-100 text-center" style="height: <?=$barChartHeight?>px; display: none;">
                                        <b>No Data Available</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="missedOpportunitiesByDepartmentChartDiv" class="col-12 col-sm-12 col-xl-6 p-0 pl-xl-3">
                        <div class="card card-gray">
                            <div class="card-header bg-color-teal">
                                <h3 class="card-title">Missed Opportunities By Department</h3>
                            </div>
                            <div class="card-body">
                                <div class="chart">
                                    <canvas id="missedOpportunitiesByDepartmentChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$barChartHeight?>" class="chartjs-render-monitor"></canvas>
                                    <div id="missedOpportunitiesByDepartmentChartNoData" class="w-100 text-center" style="height: <?=$barChartHeight?>px; display: none;">
                                        <b>No Data Available</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row m-0">
                    <div class="col-12 col-sm-12 col-xl-12 p-0">
                        <div>
                            <?php
                            $userTotalEventsController->renderReport('UserTotalEvents', false);
                            ?>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<?php include_once 'footer.php'; ?>
<script>
var charts=[];
$(document).ready(function() {
    let dateRange = "<?=(!empty($dateRange)?$dateRange:'');?>";
    $('#filters').css('display', 'none');
    $('#user_id').val($('#userId').val()).change();
    $('#created_at').val(dateRange);
    filterData('filter');
    refreshUserSnapshot();
});

function refreshUserSnapshot() {
    var userId = $('#userId').val();
    var duration = $('#duration').val();

    $.ajax({
        url: BASE_ADMIN+'UserSnapshot?ajax=true',
        data: {"userId":userId, "duration":duration},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            $.each(jsonData,function(index, value) {
                if (index == 'lastLogin') {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#lastLogin').html(value);
                    } else {
                        $('#lastLogin').html('');
                    }
                }
                if (index == 'lastDispenserUsed') {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#lastDispenserUsed').html(value['name']);
                    } else {
                        $('#lastDispenserUsed').html('');
                    }
                }
                if (index == 'lastDispenseEvent') {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#lastDispenseEvent').html(value['sanitized_at']);
                    } else {
                        $('#lastDispenseEvent').html('');
                    }
                }
                if (index == "complianceTrendData") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#complianceTrendChart').css('display', 'block');
                        $('#complianceTrendChartNoData').css('display', 'none');
                        lineChart(value['date'], value['compliance'], 'complianceTrendChart', false, true);
                    } else {
                        $('#complianceTrendChart').css('display', 'none');
                        $('#complianceTrendChartNoData').css('display', 'block');
                    }
                }

                if (index == "dispenseEventsByDepartment") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#dispenseEventsByDepartmentChart').css('display', 'block');
                        $('#dispenseEventsByDepartmentChartNoData').css('display', 'none');
                        barChartSingle(value['name'], value['sanitizations'], 'Sanitization', 'dispenseEventsByDepartmentChart');
                    } else {
                        $('#dispenseEventsByDepartmentChart').css('display', 'none');
                        $('#dispenseEventsByDepartmentChartNoData').css('display', 'block');
                    }
                }

                if (index == "missedOpportunitiesByDepartment") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#missedOpportunitiesByDepartmentChart').css('display', 'block');
                        $('#missedOpportunitiesByDepartmentChartNoData').css('display', 'none');
                        barChartSingle(value['name'], value['missedopportunities'], 'Missed Opportunities', 'missedOpportunitiesByDepartmentChart');
                    } else {
                        $('#missedOpportunitiesByDepartmentChart').css('display', 'none');
                        $('#missedOpportunitiesByDepartmentChartNoData').css('display', 'block');
                    }
                }

                if (index == 'totalEvents') {
                    $('#user_id').val(value[0]).change();
                    $('#created_at').val(value[1]);
                    filterData('filter');
                }
            });
        }
    });
}
</script>
