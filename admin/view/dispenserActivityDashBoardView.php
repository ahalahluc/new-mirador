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

        <div class="row content m-0">
            <div id="dispenserActivityListDiv" class="col-12 col-sm-12">
                <table class="table">
                    <tr class="font-weight-bold">
                        <td>&nbsp;</td>
                        <td class="text-center">Sanitizer</td>
                        <td>Sanitizer Total</td>
                        <td class="text-center">Soap</td>
                        <td>Soap Total</td>
                        <td>Grand Total</td>
                    </tr>
                    <tr id="data-list" class="font-weight-bold">
                        <td>Row Labels</td>
                        <td>
                            <table class="table m-0">
                                <tr>
                                    <?php
                                    for ($i=0; $i<12; $i++) {
                                        echo '<td>'.date("M", strtotime("-".$i." months")).'</td>';
                                    } ?>
                                </tr>
                            </table>
                        </td>
                        <td>&nbsp;</td>
                        <td>
                            <table class="table m-0">
                                <tr>
                                    <?php
                                    for ($i=0; $i<12; $i++) {
                                        echo '<td>'.date("M", strtotime("-".$i." months")).'</td>';
                                    } ?>
                                </tr>
                            </table>
                        </td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                </table>
            </div>
        </div>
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
            console.log(jsonResponse);
            var jsonData = jsonResponse.data;
            console.log(jsonData);
            $('#data-list').after(jsonData);
        }
    });
}
</script>
