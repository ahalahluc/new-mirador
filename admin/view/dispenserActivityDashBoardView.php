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
            <div class="container-fluid p-0">
                <div class="row mb-3 mx-0 report-header rounded-edges" style="padding: .75rem 1.25rem;">
                    <div class="float-left col-12 col-sm-4 p-0">
                        <a class="btn" id="printbutton">Print</a>
                        <a class="btn pl-0" id="downloadCsv">CSV</a>
                    </div>
                    <div class="d-flex form-inline mr-0 ml-auto">
                        <div style="width: 250px;">
                            <select id="dispenserActivityOrganizationId" name="dispenserActivityOrganizationId" class="searchableSelectClass" onchange="dispenserActivityDashboardRefreshCharts();" placeholdername="Organization">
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
                    <div class="d-flex mr-0 ml-2">
                        <div style="width: 250px;">
                            <select id="dispenserActivityDuration" name="dispenserActivityDuration" class="col-12 col-sm-3" onchange="dispenserActivityDashboardRefreshCharts();" placeholdername="Duration">
                                <option value="Last12Months" <?=(empty($_COOKIE['dispenserActivityDateRange']) || (!empty($_COOKIE['dispenserActivityDateRange']) && $_COOKIE['dispenserActivityDateRange'] == 'Last12Months'))?'selected=""':''?>>Last 12 Months</option>
                                <option value="CurrentCalendarYear" <?=(!empty($_COOKIE['dispenserActivityDateRange']) && $_COOKIE['dispenserActivityDateRange'] == 'CurrentCalendarYear')?'selected=""':''?>>Current Calendar Year</option>
                                <option value="LastCalendarYear" <?=(!empty($_COOKIE['dispenserActivityDateRange']) && $_COOKIE['dispenserActivityDateRange'] == 'LastCalendarYear')?'selected=""':''?>>Last Calendar Year</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="dispenser-activity-report" >
            <table class="no-footer">
                <thead>
                    <tr class="text-center" style="vertical-align: middle;">
                        <th style="width: 150px;">&nbsp;</th>
                        <th id="sanitizer-columns" colspan="12" style="width: 720px;">Sanitizer</th>
                        <th class="gray-background" style="width: 100px;">Sanitizer Total</th>
                        <th id="soap-columns" colspan="12" style="width: 720px;">Soap</th>
                        <th class="gray-background" style="width: 100px;">Soap Total</th>
                        <th style="width: 100px;">Grand Total</th>
                    </tr>
                    <tr id="months-column-header" class="font-weight-bold">
                    </tr>
                </thead>

                <tbody id="data-list">
                </tbody>
            </table>
        </div>
    </div>


<?php include_once 'footer.php'; ?>
<script>
$(document).ready(function() {
    dispenserActivityDashboardRefreshCharts();
});

function dispenserActivityDashboardRefreshCharts() {
    checkUserSession();
    let organizationId = $('#dispenserActivityOrganizationId').val();
    setCookie('dispenserActivityDashboardOrgId', organizationId, 30);
    let dispenserActivityDuration = $('#dispenserActivityDuration').val();
    setCookie('dispenserActivityDateRange', dispenserActivityDuration, 30);

    $.ajax({
        url: BASE_ADMIN+'DispenserActivity?ajax=true',
        data: {"organizationId":organizationId, "dispenserActivityDuration":dispenserActivityDuration},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            let totalMonthsColumn = jsonData['totalMonthsColumn'];
            $('#sanitizer-columns').attr('colspan', totalMonthsColumn);
            $('#sanitizer-columns').css('width', 60*totalMonthsColumn);
            $('#soap-columns').attr('colspan', totalMonthsColumn);
            $('#soap-columns').css('width', 60*totalMonthsColumn);
            $('#months-column-header').html(jsonData['monthsHeader'])
            $('#data-list').html(jsonData['tableData']);
        }
    });
}
</script>
