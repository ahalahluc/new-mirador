<?php
    include 'header.php';
    include_once VIEW.'chart.php';
    include_once CONTROLLER.'DashboardController.php';
?>

    <div id="eventDashboardView" class="content-wrapper bg-color " style="min-height: 588px;">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-12">
                        <h1 class="m-0 color-dark-grey">Dispenser Activity Rollup</h1>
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
        url: BASE_ADMIN+'DispenserRollup?ajax=true',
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
