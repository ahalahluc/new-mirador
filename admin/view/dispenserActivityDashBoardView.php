<?php
    include_once 'header.php';
    include_once CONTROLLER.'DispenserActivityController.php';
    include_once CONTROLLER.'DashboardController.php';
    include_once HELPER.'BaseHelper.php';
    include_once VIEW.'chart.php';

    include_once CONTROLLER.'DispenserEventHistoryController.php';
    $dispenserEventHistoryController = new DispenserEventHistoryController(false);

    $dashboardController = new DashboardController();
    $baseHelper = new BaseHelper();
    $thirtyDaysCompliantEvents = $baseHelper->getCompliantEventsCount('30days');
    $thirtyDaysMissedOpportunities = $baseHelper->getMonthlyMissedOpportunitiesCount(implode(',', $_SESSION['organizationIdList']), null, '30days');
    $thirtyDaysUntaggedEvents = $dashboardController->getUntaggedEventsCount('30days', implode(',', $_SESSION['organizationIdList']));

    $sixtyDaysCompliantEvents = $baseHelper->getCompliantEventsCount('60days');
    $sixtyDaysMissedOpportunities = $baseHelper->getMonthlyMissedOpportunitiesCount(implode(',', $_SESSION['organizationIdList']), null, '60days');
    $sixtyDaysUntaggedEvents = $dashboardController->getUntaggedEventsCount('60days', implode(',', $_SESSION['organizationIdList']));

    $ninetyDaysCompliantEvents = $baseHelper->getCompliantEventsCount('90days');
    $ninetyDaysMissedOpportunities = $baseHelper->getMonthlyMissedOpportunitiesCount(implode(',', $_SESSION['organizationIdList']), null, '90days');
    $ninetyDaysUntaggedEvents = $dashboardController->getUntaggedEventsCount('90days', implode(',', $_SESSION['organizationIdList']));

    $includeTaggedEvents = false;
    if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) {
        $includeTaggedEvents = true;
    }
?>

    <div id="dispenserDashboardView" class="content-wrapper bg-color py-4 px-2 " style="min-height: 588px;">
        <section class="content">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-6 col-sm-6 col-md-4 cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>DispenserActivityHistory?ref=dashboard&range=30Days')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div>
                                    <p class="m-0">Total Events Last 30 Days</p>
                                </div>
                                <h3 id="activeDispensers"><?=($thirtyDaysCompliantEvents+$thirtyDaysMissedOpportunities+$thirtyDaysUntaggedEvents); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-4 cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>DispenserActivityHistory?ref=dashboard&range=60Days')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div>
                                    <p class="m-0">Total Events Last 60 Days</p>
                                </div>
                                <h3 id="dispenseCount"><?=($sixtyDaysCompliantEvents+$sixtyDaysMissedOpportunities+$sixtyDaysUntaggedEvents); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-4 cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>DispenserActivityHistory?ref=dashboard&range=90Days')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div>
                                    <p class="m-0">Total Events Last 90 Days</p>
                                </div>
                                <h3 id="hourlyDispenses"><?=($ninetyDaysCompliantEvents+$ninetyDaysMissedOpportunities+$ninetyDaysUntaggedEvents); ?></h3>
                            </div>
                        </div>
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
                            <select id="organizationId" name="organizationId" class="searchableSelectClass" onchange="refreshDispenserRollupDashboard(<?=$includeTaggedEvents?>);" placeholdername="Organization">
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

            <div id="dispenseEventsByTypeDiv" class="col-12 col-sm-12">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserActivityHistory?ref=relatedReport&dateRange=Year', 'organizationId')">
                        <h3 class="card-title">Sanitizer vs Soap Dispense Counts</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div id="dispenseEventsByTypeChart" class="chart text-center" style="height:100%;">
                            <canvas id="dispenseEventsByType" style="display: block;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="dispenseEventsByTypeNoData" class="w-100 text-center" style="width: 100%; min-height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="sanitizationChartByDispensersDiv" class="col-12 col-sm-12 <?=(($includeTaggedEvents)?'col-xl-6':'col-xl-12')?>">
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

            <?php if ($includeTaggedEvents) { ?>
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

function refreshDispenserRollupDashboard(includeTaggedEvents) {
    checkUserSession();
    var organizationId = $('#organizationId').val();
    setCookie('dispenserRollupOrgId', organizationId, 30);

    $.ajax({
        url: BASE_ADMIN+'DispenserActivity?ajax=true',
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

                if (index == "dispenseEventsByType") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#dispenseEventsByType').css('display', 'block');
                        $('#dispenseEventsByTypeChartLegend').css('display', 'flex');
                        $('#dispenseEventsByTypeNoData').css('display', 'none');
                        lineChart(value['date'], value['sanitizations'], 'dispenseEventsByType', true);
                    } else {
                        $('#dispenseEventsByType').css('display', 'none');
                        $('#dispenseEventsByTypeChartLegend').css('display', 'none');
                        $('#dispenseEventsByTypeNoData').css('display', 'block');
                    }
                }

                if (index == "sanitizationsByDispenser") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#sanitizationChartByDispensers').css('display', 'block');
                        $('#sanitizationChartByDispensersNoData').css('display', 'none');
                        if (includeTaggedEvents) {
                            barChart(value['dispensers'], value['taggedSanitizations'], 'Tagged Dispense Count', value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDispensers', true);
                        } else {
                            barChartSingle(value['dispensers'], value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDispensers');
                        }
                    } else {
                        $('#sanitizationChartByDispensers').css('display', 'none');
                        $('#sanitizationChartByDispensersNoData').css('display', 'block');
                    }
                }

                if (index == "monthDispenseCountChart") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#monthDispenseCountChart').remove();
                        $('<canvas id="monthDispenseCountChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>').insertBefore('#monthDispenseCountChartNoData');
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
                        if (includeTaggedEvents) {
                            barChart(value['dispenserGroups'], value['taggedSanitizations'], 'Tagged Dispense Count', value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDispensersGroup', true);
                        } else {
                            barChartSingle(value['dispenserGroups'], value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDispensersGroup');
                        }
                    } else {
                        $('#sanitizationChartByDispensersGroup').css('display', 'none');
                        $('#sanitizationChartByDispensersGroupNoData').css('display', 'block');
                    }
                }

                if (index == "taggedUntaggedSanitizationsByDepartment") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#sanitizationChartByDepartment').css('display', 'block');
                        $('#sanitizationChartByDepartmentNoData').css('display', 'none');
                        if (includeTaggedEvents) {
                            barChart(value['departments'], value['taggedSanitizations'], 'Tagged Dispense Count', value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDepartment', true);
                        } else {
                            barChartSingle(value['departments'], value['untaggedSanitizations'], 'Untagged Dispense Count', 'sanitizationChartByDepartment');
                        }
                    } else {
                        $('#sanitizationChartByDepartment').css('display', 'none');
                        $('#sanitizationChartByDepartmentNoData').css('display', 'block');
                    }
                }
            });
        }
    });
}
refreshDispenserRollupDashboard(<?=$includeTaggedEvents?>);
</script>
