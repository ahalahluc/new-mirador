<?php
    include_once 'header.php';
    include_once CONTROLLER.'DispenserActivityController.php';
    include_once CONTROLLER.'DashboardController.php';
    include_once HELPER.'BaseHelper.php';
    include_once VIEW.'chart.php';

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
?>

    <div id="dispenserDashboardView" class="content-wrapper bg-color py-4 px-2 " style="min-height: 588px;">
        <section class="content">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-6 col-sm-6 col-md-4">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div>
                                    <p class="m-0">Total Events Last 30 Days</p>
                                </div>
                                <h3 id="activeDispensers"><?=($thirtyDaysCompliantEvents+$thirtyDaysMissedOpportunities+$thirtyDaysUntaggedEvents); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-4">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div>
                                    <p class="m-0">Total Events Last 60 Days</p>
                                </div>
                                <h3 id="dispenseCount"><?=($sixtyDaysCompliantEvents+$sixtyDaysMissedOpportunities+$sixtyDaysUntaggedEvents); ?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 col-md-4">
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
            <div class="container-fluid p-0">
                <div class="row mb-3 mx-0 report-header rounded-edges" style="padding: .75rem 1.25rem;">
                    <div class="float-left col-12 col-sm-4 p-0">
                        <a class="btn" id="printbutton">Print</a>
                        <a class="btn pl-0" id="downloadCsv">CSV</a>
                    </div>
                    <div class="d-flex form-inline" style="margin-left: auto; margin-right: 0;">
                        <div style="width: 250px;">
                            <select id="organizationId" name="organizationId" class="searchableSelectClass" onchange="dispenserActivityDashboardRefreshCharts('organizationId');" placeholdername="Organization">
                                <option></option>
                                <?php
                                $organizationList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'));
                                foreach ($organizationList as $key=>$value) {
                                    $selected = "";
                                    if ((empty($_COOKIE['dispenserActivityDashboardOrgId']) && $key == $organizationId) || (!empty($_COOKIE['dispenserActivityDashboardOrgId']) && $key == $_COOKIE['dispenserActivityDashboardOrgId'])) {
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

        <div class="dataTables_scroll dispenser_activity_report" >
            <table id="yearlyTotalEventCounts" class="table dataTable no-footer" style="margin-top: 0px !important; margin-left: 0px; table-layout: fixed;" role="grid">
                <thead>
                    <tr role="row" class="text-center" style="vertical-align: middle;">
                        <th style="width: 15%; padding-right: 0.75rem;">&nbsp;</th>
                        <th colspan="12" style="width: 35%; padding-right: 0.75rem;">Sanitizer</th>
                        <th style="width: 5%; padding-right: 0.75rem;">Sanitizer Total</th>
                        <th colspan="12" style="width: 35%; padding-right: 0.75rem;">Soap</th>
                        <th style="width: 5%; padding-right: 0.75rem;">Soap Total</th>
                        <th style="width: 5%; padding-right: 0.75rem;">Grand Total</th>
                    </tr>
                </thead>

                <tbody>
                    <tr id="data-list" class="font-weight-bold" role="row">
                        <td style="padding-right: 0.75rem;">Row Labels</td>
                        <?php
                        $monthNamesShort = BaseController::$MONTHNAMESSHORT;
                        $monthNumber = ltrim(date('m'), '0');
                        for ($i=0; $i<12; $i++) {
                            echo '<td>'.$monthNamesShort[$monthNumber].'</td>';
                            $monthNumber -= 1;
                            if ($monthNumber == 0) {
                                $monthNumber = 12;
                            }
                        } ?>
                        <td style="padding-right: 0.75rem;">&nbsp;</td>
                        <?php
                        for ($i=0; $i<12; $i++) {
                            echo '<td>'.$monthNamesShort[$monthNumber].'</td>';
                            $monthNumber -= 1;
                            if ($monthNumber == 0) {
                                $monthNumber = 12;
                            }
                        } ?>
                        <td style="padding-right: 0.75rem;">&nbsp;</td>
                        <td style="padding-right: 0.75rem;">&nbsp;</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>


<?php include_once 'footer.php'; ?>
<script>
$(document).ready(function() {
    dispenserActivityDashboardRefreshCharts('organizationId');
});

function dispenserActivityDashboardRefreshCharts(orgField) {
    checkUserSession();
    let organizationId = $('#'+orgField).val();
    setCookie('dispenserActivityDashboardOrgId', organizationId, 30);
    $('#data-list').nextAll().remove();

    $.ajax({
        url: BASE_ADMIN+'DispenserActivity?ajax=true',
        data: {"organizationId":organizationId},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            $('#data-list').after(jsonData);
        }
    });
}
</script>
