<?php
    include_once 'header.php';
    include_once CONTROLLER.'MaintenanceMonitoringController.php';
    include_once CONTROLLER.'DashboardController.php';
    include_once VIEW.'chart.php';

    $maintenanceMonitoringController = new MaintenanceMonitoringController();
    $dashboardController = new DashboardController();
?>

    <div id="dispenserDashboardView" class="content-wrapper bg-color py-4 px-2 " style="min-height: 588px;">
        <section class="content">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-6 col-sm-6 col-md-3 cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>DispenserStatus?ref=dashboard&type=online')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="dispensers-dashboard-cards">
                                    <p class="m-0">Active Dispensers</p>
                                </div>
                                <h3 id="activeDispensers"><?=$maintenanceMonitoringController->getActiveDeviceCount(); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-3 cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>DispenserStatus?ref=dashboard&type=offline')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="dispensers-dashboard-cards">
                                    <p class="m-0">Offline Dispensers</p>
                                </div>
                                <h3 id="dispenseCount"><?=$dashboardController->getOfflineDeviceCount(); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-3 cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>DispenserStatus?ref=dashboard&type=criticalbattery')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="dispensers-dashboard-cards">
                                    <p class="m-0">Dispensers Critical Battery</p>
                                </div>
                                <h3 id="hourlyDispenses"><?=$dashboardController->getLowBatteryCount(); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-3 cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>DispenserStatus?ref=dashboard&type=criticalliquid')">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="dispensers-dashboard-cards">
                                    <p class="m-0">Dispensers Critical Liquid</p>
                                </div>
                                <h3 id="hourlyDispenses"><?=$dashboardController->getLowLiquidLevel2Count(); ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid p-0">
                <div class="row mb-3 mx-0 report-header rounded-edges" style="padding: .75rem 1.25rem;">
                    <div class="float-left col-12 col-sm-4 p-0">
                        <a class="btn" id="printbutton">Print</a>
                    </div>
                    <div class="d-flex form-inline" style="margin-left: auto; margin-right: 0;">
                        <div style="width: 250px;">
                            <select id="organizationId" name="organizationId" class="searchableSelectClass" onchange="maintenanceMonitoringDashboardRefreshCharts('organizationId');" placeholdername="Organization">
                                <option></option>
                                <?php
                                $organizationList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'));
                                foreach ($organizationList as $key=>$value) {
                                    $selected = "";
                                    if ((empty($_COOKIE['dispenserDashboardOrgId']) && $key == $organizationId) || (!empty($_COOKIE['dispenserDashboardOrgId']) && $key == $_COOKIE['dispenserDashboardOrgId'])) {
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

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div id="maintenanceDepartmentDiv" class="col-12 col-sm-12 p-0">
                        <div class="card card-gray">
                            <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserStatus?ref=dashboard', 'organizationId')">
                                <h3 class="card-title pl-0">Maintenance Needs by Department</h3>
                            </div>
                            <div class="card-body chart-body">
                                <div class="chart" style="height: <?=$chartHeight?>px;">
                                    <canvas id="maintenanceDepartmentChart" style="max-height: 100%; max-width: 100%; width: 100% !important;" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                    <div id="maintenanceDepartmentChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                        <b>No Data Available for Selected Organization</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="criticalRefileAlertsGraphDataDiv" class="col-12 col-sm-12 col-xl-6 p-0">
                        <div class="card card-gray">
                            <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserStatus?ref=dashboard&type=criticalliquid', 'organizationId')">
                                <h3 class="card-title pl-0">Critical Refill Alerts By Department</h3>
                            </div>
                            <div class="card-body chart-body">
                                <div class="chart">
                                    <canvas id="criticalRefileAlertsChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                    <div id="criticalRefileAlertsChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                        <b>No Data Available for Selected Organization</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="criticalBatteryAlertsGraphDataDiv" class="col-12 col-sm-12 col-xl-6 pr-0">
                        <div class="card card-gray">
                            <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserStatus?ref=dashboard&type=criticalbattery', 'organizationId')">
                                <h3 class="card-title pl-0">Critical Battery Alerts By Department</h3>
                            </div>
                            <div class="card-body chart-body">
                                <div class="chart">
                                    <canvas id="criticalBatteryAlertsChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                    <div id="criticalBatteryAlertsChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                        <b>No Data Available for Selected Organization</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="lowRefileAlertsGraphDataDiv" class="col-12 col-sm-12 col-xl-6 p-0">
                        <div class="card card-gray">
                            <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserStatus?ref=dashboard&type=lowliquid', 'organizationId')">
                                <h3 class="card-title pl-0">Low Refill Alerts By Department</h3>
                            </div>
                            <div class="card-body chart-body">
                                <div class="chart">
                                    <canvas id="lowRefileAlertsChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                    <div id="lowRefileAlertsChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                        <b>No Data Available for Selected Organization</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="lowBatteryAlertsGraphDataDiv" class="col-12 col-sm-12 col-xl-6 pr-0">
                        <div class="card card-gray">
                            <div class="card-header bg-color cursorPointer" onclick="redirectPageWithParameters('<?=BASE_ADMIN?>DispenserStatus?ref=dashboard&type=lowbattery', 'organizationId')">
                                <h3 class="card-title pl-0">Low Battery Alerts By Department</h3>
                            </div>
                            <div class="card-body chart-body">
                                <div class="chart">
                                    <canvas id="lowBatteryAlertsChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                    <div id="lowBatteryAlertsChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                        <b>No Data Available for Selected Organization</b>
                                    </div>
                                </div>
                            </div>
                        </div>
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
    maintenanceMonitoringDashboardRefreshCharts('organizationId');
});

function maintenanceMonitoringDashboardRefreshCharts(orgField) {
    checkUserSession();
    let organizationId = $('#'+orgField).val();
    setCookie('dispenserDashboardOrgId', organizationId, 30);

    $.ajax({
        url: BASE_ADMIN+'MaintenanceMonitoring?ajax=true',
        data: {"organizationId":organizationId},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            $.each(jsonData,function(index, value) {
                if (index == "maintenanceDepartmentAlerts") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#maintenanceDepartmentChart').css('display', 'block');
                        $('#maintenanceDepartmentChartNoData').css('display', 'none');
                        horizontalBarChart(value['name'], value['data'], 'maintenanceDepartmentChart', false);
                    } else {
                        $('#maintenanceDepartmentChart').css('display', 'none');
                        $('#maintenanceDepartmentChartNoData').css('display', 'block');
                    }
                }
                if (index == "criticalRefileAlerts") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#criticalRefileAlertsChart').css('display', 'block');
                        $('#criticalRefileAlertsGraphDataLegend').css('display', 'flex');
                        $('#criticalRefileAlertsChartNoData').css('display', 'none');
                        barChart(value['name'], value['soapDispenserCount'], 'Soap', value['sanitizeDispenserCount'], 'Sanitizer', 'criticalRefileAlertsChart', true);
                    } else {
                        $('#criticalRefileAlertsChart').css('display', 'none');
                        $('#criticalRefileAlertsGraphDataLegend').css('display', 'none');
                        $('#criticalRefileAlertsChartNoData').css('display', 'block');
                    }
                }
                if (index == "criticalBatteryAlerts") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#criticalBatteryAlertsChart').css('display', 'block');
                        $('#criticalBatteryAlertsGraphDataLegend').css('display', 'flex');
                        $('#criticalBatteryAlertsChartNoData').css('display', 'none');
                        barChart(value['name'], value['soapDispenserCount'], 'Soap', value['sanitizeDispenserCount'], 'Sanitizer', 'criticalBatteryAlertsChart', true);
                    } else {
                        $('#criticalBatteryAlertsChart').css('display', 'none');
                        $('#criticalBatteryAlertsGraphDataLegend').css('display', 'none');
                        $('#criticalBatteryAlertsChartNoData').css('display', 'block');
                    }
                }
                if (index == "lowRefileAlerts") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#lowRefileAlertsChart').css('display', 'block');
                        $('#lowRefileAlertsGraphDataLegend').css('display', 'flex');
                        $('#lowRefileAlertsChartNoData').css('display', 'none');
                        barChart(value['name'], value['soapDispenserCount'], 'Soap', value['sanitizeDispenserCount'], 'Sanitizer', 'lowRefileAlertsChart', true);
                    } else {
                        $('#lowRefileAlertsChart').css('display', 'none');
                        $('#lowRefileAlertsGraphDataLegend').css('display', 'none');
                        $('#lowRefileAlertsChartNoData').css('display', 'block');
                    }
                }
                if (index == "lowBatteryAlerts") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#lowBatteryAlertsChart').css('display', 'block');
                        $('#lowBatteryAlertsGraphDataLegend').css('display', 'flex');
                        $('#lowBatteryAlertsChartNoData').css('display', 'none');
                        barChart(value['name'], value['soapDispenserCount'], 'Soap', value['sanitizeDispenserCount'], 'Sanitizer', 'lowBatteryAlertsChart', true);
                    } else {
                        $('#lowBatteryAlertsChart').css('display', 'none');
                        $('#lowBatteryAlertsGraphDataLegend').css('display', 'none');
                        $('#lowBatteryAlertsChartNoData').css('display', 'block');
                    }
                }
            });
        }
    });
}
</script>
