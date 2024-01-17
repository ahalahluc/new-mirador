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
                    <div id="criticalRefileAlertsGraphDataDiv" class="col-12 col-sm-12 col-xl-9 p-0">
                        <div class="card card-gray">
                            <div class="card-header bg-color-teal">
                                <h3 class="btn card-title pl-0 color-white">Critical Refill Alerts By Department</h3>
                                <div class="col-12 col-md-5 col-lg-3 float-right">
                                    <select id="graphOrgId" name="graphOrgId" onchange="dispensersDashboardRefreshCharts()" placeholdername="Organization">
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
                                <div id="criticalRefileAlertsGraphDataLegend" class="chart-legend justify-content-center w-100" style="display: flex;">
                                    <ul class="3-legend">
                                        <li><span style="background-color: rgb(112, 24, 81);"></span>Soap</li>
                                        <li><span style="background-color: rgb(246, 105, 28);"></span>Sanitizer</li>
                                    </ul>
                                </div>
                                <div class="chart">
                                    <canvas id="criticalRefileAlertsChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$missOppoChartHeight?>" class="chartjs-render-monitor"></canvas>
                                    <div id="criticalRefileAlertsChartNoData" class="w-100 text-center" style="height: <?=$missOppoChartHeight?>px; display: none;">
                                        <b>No Data Available for Selected Organization</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="relatedRecordsSection" class="col-12 col-sm-12 col-xl-3 mb-xl-3 h-auto">
                        <div class="card card-gray">
                            <div class="card-header bg-color-teal">
                                <h3 class="btn card-title pl-0 color-white">Related Records</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <a class="ahref" href="<?=BASE_ADMIN?>DispenserBatteryHistory">Dispenser Battery History</a>
                                </div>
                                <hr/>
                                <div class="form-group">
                                    <a class="ahref" href="<?=BASE_ADMIN?>DispenserRollup">Dispenser Rollup</a>
                                </div>
                                <hr/>
                                <div class="form-group">
                                    <a class="ahref" href="<?=BASE_ADMIN?>Sanitizations">Dispense Count</a>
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
    barChart(<?=(!empty($criticalRefileAlerts['name'])?json_encode($criticalRefileAlerts['name']):json_encode(array()))?>, <?=(!empty($criticalRefileAlerts['soapDispenserCount'])?json_encode($criticalRefileAlerts['soapDispenserCount']):json_encode(array()))?>, 'Soap Dispensers', <?=(!empty($criticalRefileAlerts['sanitizeDispenserCount'])?json_encode($criticalRefileAlerts['sanitizeDispenserCount']):json_encode(array()))?>, 'Sanitize Dispensers', 'criticalRefileAlertsChart', true);
    if (isCriticalRefileAlerts) {
        $('#criticalRefileAlertsChart').css('display', 'block');
        $('#criticalRefileAlertsGraphDataLegend').css('display', 'flex');
        $('#criticalRefileAlertsChartNoData').css('display', 'none');
    } else {
        $('#criticalRefileAlertsChart').css('display', 'none');
        $('#criticalRefileAlertsGraphDataLegend').css('display', 'none');
        $('#criticalRefileAlertsChartNoData').css('display', 'block');
    }
});
</script>
