<?php
    include 'header.php';
    include_once CONTROLLER.'UserTotalEventsController.php';
    include_once VIEW.'chart.php';
    $userTotalEventsController = new UserTotalEventsController(false);
?>

    <div id="eventDashboardView" class="content-wrapper bg-color-light-teal py-4 px-3" style="min-height: 588px;">
        <section class="content p-0">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-6 col-sm-6 col-md-4">
                        <div class="small-box bg-color-teal color-white text-center">
                            <div class="inner">
                                <div class="staff-dashboard-cards">
                                    <p class="m-0">Compliance Average Last 30 Days</p>
                                </div>
                                <h3 id="monthToDateCompliance" class="m-0"><?=$compliancePercentage?>%</h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-4">
                        <div class="small-box bg-color-teal color-white text-center">
                            <div class="inner">
                                <div class="staff-dashboard-cards">
                                    <p class="m-0">Dispense Events Last 30 Days</p>
                                </div>
                                <h3 id="totalSanitization" class="m-0"><?=$sanitizationCount?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 col-md-4">
                        <div class="small-box bg-color-teal color-white text-center">
                            <div class="inner">
                                <div class="staff-dashboard-cards">
                                    <p class="m-0">Missed Opportunities Last 30 Days</p>
                                </div>
                                <h3 id="totalMissedOpportunities" class="m-0"><?=$missedOpportunitiesCount?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content p-0">
            <div class="container-fluid p-0">
                <div class="row m-0">
                    <div id="complianceTrendChartDiv" class="col-12 col-sm-12 col-xl-8 p-0">
                        <div class="card card-gray">
                            <div class="card-header bg-color-teal">
                                <h3 class="card-title">Compliance Trend</h3>
                            </div>
                            <div class="card-body">
                                <?php echo RenderUtil::getLegendHtml('complianceTrendChart', 'User', 'Organization'); ?>
                                <div class="chart">
                                    <canvas id="complianceTrendChart" style="max-height: 100%; max-width: 100%;" width="850" height="<?=$barChartHeight?>" class="chartjs-render-monitor"></canvas>
                                    <div id="complianceTrendChartNoData" class="w-100 text-center" style="width: 100%; height: <?=$barChartHeight?>px; display: none;">
                                        <b>No Data Available</b>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="relatedRecordsSection" class="col-12 col-sm-12 col-xl-4 mb-xl-3 h-auto">
                        <div class="card card-gray">
                            <div class="card-header bg-color-teal">
                                <h3 class="card-title pl-0 color-white">Related Records</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Last Sanitization Event:&nbsp;&nbsp;</label><?=(!empty($response['lastDispenseEvent']['sanitized_at'])?$response['lastDispenseEvent']['sanitized_at']:'');?>
                                </div>
                                <hr/>
                                <div class="form-group">
                                    <label>Last Dispenser Used:&nbsp;&nbsp;</label><?=(!empty($response['lastDispenserUsed'])?$response['lastDispenserUsed']['name']:'');?>
                                </div>
                                <hr/>
                                <div class="form-group">
                                    <label>Last Login:&nbsp;&nbsp;</label><?=(!empty($response['lastLogin'])?$response['lastLogin']:'');?>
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
        </section>
    </div>
</div>

<?php include_once 'footer.php'; ?>
<script>
var charts=[];
$(document).ready(function() {
    let dateRange = "<?=(!empty($dateRange)?$dateRange:'');?>";
    var isComplianceDataExists = <?=!empty($complianceTrendData)?'true':'false'?>;
    if (isComplianceDataExists) {
        $('#complianceTrendChart').css('display', 'block');
        $('#complianceTrendChartLegend').css('display', 'flex');
        $('#complianceTrendChartNoData').css('display', 'none');
        lineChart(<?=(!empty($complianceTrendData['date'])?json_encode($complianceTrendData['date']):json_encode(array()))?>, <?=(!empty($complianceTrendData['compliance'])?json_encode($complianceTrendData['compliance']):json_encode(array()))?>, 'complianceTrendChart', true, true);
    } else {
        $('#complianceTrendChart').css('display', 'none');
        $('#complianceTrendChartLegend').css('display', 'none');
        $('#complianceTrendChartNoData').css('display', 'block');
    }

    $('#filters #user_filter_container').removeClass('d-flex');
    $('#filters #user_filter_container').addClass('d-none');
    $('#filters #user_filter_container').parent('div').addClass('mb-0');
    $('#filters #dispensers_filter_container').removeClass('d-flex');
    $('#filters #dispensers_filter_container').addClass('d-none');
    $('#filters #dispensers_filter_container').parent('div').addClass('mb-0');
    $('#filters #group_filter_container').removeClass('d-flex');
    $('#filters #group_filter_container').addClass('d-none');
    $('#filters #group_filter_container').parent('div').addClass('mb-0');
    $('.btn-secondary').addClass('d-none');
    $('#user_id').val(<?=$userId?>).change();
    $('#created_at').val(dateRange);
    filterData('filter');
});
</script>
