<?php
    include 'header.php';
    include_once CONTROLLER.'DispenserBatteryHistoryController.php';
    include_once VIEW.'chart.php';
    $dispenserBatteryHistoryController = new DispenserBatteryHistoryController(false);
?>

    <div id="batteryHistoryDashboardView" class="content-wrapper bg-color " >
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-12">
                        <h1 class="m-0 color-dark-grey">Dispenser Battery History</h1>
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
                            <select id="dispenserId" name="dispenserId" class="searchableSelectClass" onchange="refreshBatteryHistoryDashboard();" placeholdername="Dispenser">
                                <option></option>
                                <?php
                                $organizationList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$DISPENSERSQL, 'organization_id'));
                                foreach ($organizationList as $key=>$value) {
                                    $selected = "";
                                    if ((!empty($dispenserId) && $key == $dispenserId) || (!empty($_COOKIE['batteryHistoryDispenserId']) && empty($dispenserId) && $key == $_COOKIE['batteryHistoryDispenserId'])) {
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
                    <div id="batteryHistoryDiv" class="col-12 col-sm-12 p-0">
                        <div class="card card-gray">
                            <div class="card-header bg-color">
                                <h3 class="card-title pl-0">Battery History - Last 30 Days</h3>
                            </div>
                            <div class="card-body chart-body">
                                <div class="chart" style="height: <?=$chartHeight?>px;">
                                    <canvas id="batteryHistoryChart" style="max-height: 100%; max-width: 100%; width: 100% !important;" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                    <div id="batteryHistoryChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                        <b>No Data Available for Selected Dispenser</b>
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
        <hr class="border-dark" style="border-width: medium;">
    </div>

    <div class="row mx-0">
        <div class="col-12 col-sm-12 col-xl-12 mt-3">
            <div style="padding: 0 0 15px;">
                <?php $dispenserBatteryHistoryController->renderReport('DispenserBatteryHistory', false); ?>
            </div>
</div>

<?php include_once 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-moment@1.0.0"></script>
<script>
var charts=[];
$(document).ready(function() {
    refreshBatteryHistoryDashboard();
});

function refreshBatteryHistoryDashboard() {
    checkUserSession();
    var dispenserId = $('#dispenserId').val();
    setCookie('batteryHistoryDispenserId', dispenserId, 30);

    $.ajax({
        url: BASE_ADMIN+'BatteryHistory?ajax=true',
        data: {"dispenserId":dispenserId},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            $.each(jsonData,function(index, value) {
                if (index == "batteryHistoryData") {
                    if (!jQuery.isEmptyObject(value['batteryVoltage'])) {
                    	$('#batteryHistoryChart').css('display', 'block');
                        $('#batteryHistoryChartNoData').css('display', 'none');
                        scatterChart(value['batteryVoltage'], 'batteryHistoryChart');
                    } else {
                    	$('#batteryHistoryChart').css('display', 'none');
                        $('#batteryHistoryChartNoData').css('display', 'block');
                    }
                }
                if (index == 'dispenserBatteryHistory') {
                    if (!jQuery.isEmptyObject(value[0])) {
                        $('#dispenser_id').val(value[0]).change();
                    } else {
                        $('#dispenser_id').val('').change();
                    }
                    setTimeout(() => {
                        filterData('filter');
                    }, 100);
                }
            });
        }
    });
}
</script>
