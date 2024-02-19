<?php
    include_once 'header.php';
    include_once CONTROLLER.'DispenserStatusController.php';
    include_once CONTROLLER.'DispensersController.php';
    include_once CONTROLLER.'DashboardController.php';
    include_once VIEW.'chart.php';

    $dispenserStatusController = new DispenserStatusController(false);
    $dispensersController = new DispensersController();
    $dashboardController = new DashboardController();

    if (!empty($_SESSION['organizations'])) {
        $organizationConfiguration = json_decode($_SESSION['organizations'][0]->configuration, true);
    }
    $organizationDropDownList = array($_SESSION['organizations'][0]->id=>$_SESSION['organizations'][0]->name);
    foreach ($subOrganizationlist as $key=>$value) {
        $organizationDropDownList[$key] = $value['name'];
    }
?>

    <div id="dispenserDashboardView" class="content-wrapper bg-color-light-teal py-4 px-2 " style="min-height: 588px;">
        <section class="content">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-6 col-sm-6 col-md-3">
                        <div class="small-box bg-color-teal color-white text-center">
                            <div class="inner">
                                <div class="dispensers-dashboard-cards">
                                    <p class="m-0">Active Dispensers</p>
                                </div>
                                <h3 id="activeDispensers"><?=$dispensersController->getActiveDeviceCount(); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-3">
                        <div class="small-box bg-color-teal color-white text-center">
                            <div class="inner">
                                <div class="dispensers-dashboard-cards">
                                    <p class="m-0">Offline Dispensers</p>
                                </div>
                                <h3 id="dispenseCount"><?=$dashboardController->getOfflineDeviceCount(); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-3">
                        <div class="small-box bg-color-teal color-white text-center">
                            <div class="inner">
                                <div class="dispensers-dashboard-cards">
                                    <p class="m-0">Dispensers Critical Battery</p>
                                </div>
                                <h3 id="hourlyDispenses"><?=$dashboardController->getLowBatteryCount(); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-3">
                        <div class="small-box bg-color-teal color-white text-center">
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
            <div class="container-fluid">
                <div class="row">
                    <div id="criticalRefileAlertsGraphDataDiv" class="col-12 col-sm-12 col-xl-6 p-0">
                        <div class="card card-gray">
                            <div class="card-header bg-color-teal">
                                <h3 class="btn card-title pl-0 color-white">Critical Refill Alerts By Department</h3>
                                <div class="col-12 col-md-5 col-lg-3 float-right">
                                    <select id="graphOrgId" name="graphOrgId" onchange="dispensersDashboardRefreshCharts('refileAlerts', 'graphOrgId')" placeholdername="Organization">
                                        <option></option>
                                        <?php foreach ($organizationDropDownList as $id=>$name) {
                                            $selected = "";
                                            if ($id == $_SESSION['organizationId']) {
                                                $selected = " selected ";
                                            }
                                            echo '<option value="'.$id.'" '.$selected.'>'.$name.'</option>';
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="card-body">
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
                            <div class="card-header bg-color-teal">
                                <h3 class="btn card-title pl-0 color-white">Critical Battery Alerts By Department</h3>
                                <div class="col-12 col-md-5 col-lg-3 float-right">
                                    <select id="batteryGraphOrgId" name="batteryGraphOrgId" onchange="dispensersDashboardRefreshCharts('batteryAlerts', 'batteryGraphOrgId')" placeholdername="Organization">
                                        <option></option>
                                        <?php foreach ($organizationDropDownList as $id=>$name) {
                                            $selected = "";
                                            if ($id == $_SESSION['organizationId']) {
                                                $selected = " selected ";
                                            }
                                            echo '<option value="'.$id.'" '.$selected.'>'.$name.'</option>';
                                        } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="chart">
                                    <canvas id="criticalBatteryAlertsChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                    <div id="criticalBatteryAlertsChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                        <b>No Data Available for Selected Organization</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xl-12 p-0">
                        <div>
                            <?php $dispenserStatusController->renderReport('DispenserStatus', false); ?>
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
    let isCriticalRefileAlerts = <?=!empty($criticalRefileAlerts)?'true':'false'?>;
    barChart(<?=(!empty($criticalRefileAlerts['name'])?json_encode($criticalRefileAlerts['name']):json_encode(array()))?>, <?=(!empty($criticalRefileAlerts['soapDispenserCount'])?json_encode($criticalRefileAlerts['soapDispenserCount']):json_encode(array()))?>, 'Soap', <?=(!empty($criticalRefileAlerts['sanitizeDispenserCount'])?json_encode($criticalRefileAlerts['sanitizeDispenserCount']):json_encode(array()))?>, 'Sanitizer', 'criticalRefileAlertsChart', true);
    if (isCriticalRefileAlerts) {
        $('#criticalRefileAlertsChart').css('display', 'block');
        $('#criticalRefileAlertsGraphDataLegend').css('display', 'flex');
        $('#criticalRefileAlertsChartNoData').css('display', 'none');
    } else {
        $('#criticalRefileAlertsChart').css('display', 'none');
        $('#criticalRefileAlertsGraphDataLegend').css('display', 'none');
        $('#criticalRefileAlertsChartNoData').css('display', 'block');
    }

    let isCriticalBatteryAlerts = <?=!empty($criticalBatteryAlerts)?'true':'false'?>;
    barChart(<?=(!empty($criticalBatteryAlerts['name'])?json_encode($criticalBatteryAlerts['name']):json_encode(array()))?>, <?=(!empty($criticalBatteryAlerts['soapDispenserCount'])?json_encode($criticalBatteryAlerts['soapDispenserCount']):json_encode(array()))?>, 'Soap', <?=(!empty($criticalBatteryAlerts['sanitizeDispenserCount'])?json_encode($criticalBatteryAlerts['sanitizeDispenserCount']):json_encode(array()))?>, 'Sanitizer', 'criticalBatteryAlertsChart', true);
    if (isCriticalBatteryAlerts) {
        $('#criticalBatteryAlertsChart').css('display', 'block');
        $('#criticalBatteryAlertsGraphDataLegend').css('display', 'flex');
        $('#criticalBatteryAlertsChartNoData').css('display', 'none');
    } else {
        $('#criticalBatteryAlertsChart').css('display', 'none');
        $('#criticalBatteryAlertsGraphDataLegend').css('display', 'none');
        $('#criticalBatteryAlertsChartNoData').css('display', 'block');
    }
});
</script>
