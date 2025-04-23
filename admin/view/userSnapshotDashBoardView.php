<?php
    include 'header.php';
    include_once CONTROLLER.'UserTotalEventsController.php';
    include_once VIEW.'chart.php';
    $userTotalEventsController = new UserTotalEventsController(false);

    if (!empty($_SESSION['organizations'])) {
        $organizationConfiguration = json_decode($_SESSION['organizations'][0]->configuration, true);
    }
?>

    <div id="eventDashboardView" class="content-wrapper bg-color " style="min-height: 588px;">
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
                <div class="row report-header m-0 mb-3 rounded-edges p-3">
                    <div class="float-left col-12 col-md-4 p-0">
                        <a class="btn" id="printbutton">Print</a>
                    </div>
                    <div class="dashboardFilterSection d-flex row ml-md-auto mr-md-0 col-12 col-md-auto">
                        <div class="d-flex row align-items-baseline m-0 mb-2 mb-md-auto col-12 col-sm-6 col-md-auto px-0">
                            <div class="col-11 col-md-auto px-0">
                                <select id="userId" name="userId" class="searchableSelectClass" onchange="refreshUserSnapshot()" placeholdername="User">
                                    <option></option>
                                    <?php
                                    $userList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$USERSQL, 'uod.organization_id'));
                                    foreach ($userList as $key=>$value) {
                                        $selected = "";
                                        if ((empty($_COOKIE['userSnapshotUserId']) && $key == $userId) || (!empty($_COOKIE['userSnapshotUserId']) && $key == $_COOKIE['userSnapshotUserId'])) {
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
                                <select id="snapshotDuration" name="snapshotDuration" onchange="refreshUserSnapshot()" placeholdername="Duration">
                                    <option value="Monthly" <?=(empty($_COOKIE['userSnapshotDuration']) || (!empty($_COOKIE['userSnapshotDuration']) && $_COOKIE['adminDashboardDateRange'] == 'Monthly'))?'selected=""':''?>>Monthly</option>
                                    <option value="BiWeekly" <?=(!empty($_COOKIE['userSnapshotDuration']) && $_COOKIE['userSnapshotDuration'] == 'BiWeekly')?'selected=""':''?>>Two Weeks</option>
                                    <option value="Weekly" <?=(!empty($_COOKIE['userSnapshotDuration']) && $_COOKIE['userSnapshotDuration'] == 'Weekly')?'selected=""':''?>>Weekly</option>
                                    <option value="Daily" <?=(!empty($_COOKIE['userSnapshotDuration']) && $_COOKIE['userSnapshotDuration'] == 'Daily')?'selected=""':''?>>Daily</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-6 col-sm-6 col-md-3 cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>StaffActivity?ref=userSnapshot')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="events-dashboard-cards">
                                    <p class="m-0">Compliance Average Last 30 Days</p>
                                </div>
                                <h3 id="monthToDateCompliance" class="m-0"><?=$complianceAverageMTD?>%</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-3 cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>TagHistory?ref=userSnapshot&dateRange=30Days&is_compliant=1', 'userId')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="events-dashboard-cards">
                                    <p class="m-0">Compliant Events Last 30 Days</p>
                                </div>
                                <h3 id="compliantEvents" class="m-0"><?=$compliantEventsCount?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-3 cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>TagHistory?ref=userSnapshot&is_compliant=0&dateRange=30Days', 'userId')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="events-dashboard-cards">
                                    <p class="m-0">Missed Opportunities Last 30 Days</p>
                                </div>
                                <h3 id="totalMissedOpportunities" class="m-0"><?=$missedOpportunitiesCount?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-3 cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=userSnapshot&dateRange=30Days', 'userId')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="events-dashboard-cards">
                                    <p class="m-0">Dispense Events Last 30 Days</p>
                                </div>
                                <h3 id="totalSanitization" class="m-0"><?=$sanitizationCount?></h3>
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
                        <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>TagHistory?ref=userSnapshot', 'userId', 'snapshotDuration')">
                            <h1 class="card-title">Compliance Trend</h1>
                        </div>
                        <div class="card-body chart-body">
                          <div class="chart">
                            <canvas id="complianceTrendChart" style="max-height: 100%; max-width: 100%;" width="850" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="complianceTrendChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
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
                            <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=userSnapshot', 'userId', 'snapshotDuration')">
                                <h3 class="card-title">Dispense Counts By Department</h3>
                            </div>
                            <div class="card-body chart-body">
                                <div class="chart">
                                    <canvas id="dispenseEventsByDepartmentChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                    <div id="dispenseEventsByDepartmentChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                        <b>No Data Available</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="missedOpportunitiesVSSanitizationChartDiv" class="col-12 col-sm-12 col-xl-6">
                        <div class="card card-gray">
                            <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>TagHistory?ref=userSnapshot&event=Check In,Check Out', 'userId', 'snapshotDuration')">
                                <h3 class="card-title">Missed Opportunities vs. Compliant Events</h3>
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
                </div>
            </div>
        </section>
    </div>

    <div class="col-12">
        <hr class="border-dark mx-2" style="border-width: medium;">
    </div>

    <div class="row m-0 px-2">
        <div class="col-12 col-sm-12 col-xl-12 mt-3">
            <div>
                <?php $userTotalEventsController->renderReport('UserTotalEvents', false); ?>
        </div>
    </div>
</div>

<?php include_once 'footer.php'; ?>
<script>
var charts=[];
$(document).ready(function() {
    refreshUserSnapshot();
});

function refreshUserSnapshot() {
    checkUserSession();
    var userId = $('#userId').val();
    var duration = $('#snapshotDuration').val();
    setCookie('userSnapshotUserId', userId, 30);
    setCookie('userSnapshotDuration', duration, 30);

    $.ajax({
        url: BASE_ADMIN+'UserSnapshot?ajax=true',
        data: {"userId":userId, "duration":duration},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            $.each(jsonData,function(index, value) {
                if (index == 'complianceAverageMTD') {
                    $('#monthToDateCompliance').html(value+'%');
                }
                if (index == 'sanitizationCount') {
                    $('#totalSanitization').html(value);
                }
                if (index == 'missedOpportunitiesCount') {
                    $('#totalMissedOpportunities').html(value);
                }
                if (index == 'compliantEventsCount') {
                    $('#compliantEvents').html(value);
                }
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
                        barChartMultiple(value['date'], value['deptments'], 'dispenseEventsByDepartmentChart', true);
                    } else {
                        $('#dispenseEventsByDepartmentChart').css('display', 'none');
                        $('#dispenseEventsByDepartmentChartNoData').css('display', 'block');
                    }
                }

                if (index == "missedOpportunitiesVSSanitizationChart") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#missedOpportunitiesVSSanitizationChart').css('display', 'block');
                        $('#missedOpportunitiesVSSanitizationChartLegend').css('display', 'flex');
                        $('#missedOpportunitiesVSSanitizationChartNoData').css('display', 'none');
                        lineChart(value['date'], value['chartData'], 'missedOpportunitiesVSSanitizationChart', false);
                    } else {
                        $('#missedOpportunitiesVSSanitizationChart').css('display', 'none');
                        $('#missedOpportunitiesVSSanitizationChartLegend').css('display', 'none');
                        $('#missedOpportunitiesVSSanitizationChartNoData').css('display', 'block');
                    }
                }
            });
        }
    });
}
</script>
