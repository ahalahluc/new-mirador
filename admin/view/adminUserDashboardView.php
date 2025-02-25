        <?php
        $monthlyCompliantEvents = $baseHelper->getCompliantEventsCount('30days');
        $monthlyMissedOpportunities = $baseHelper->getMonthlyMissedOpportunitiesCount(implode(',', $_SESSION['organizationIdList']), null);
        $monthlyUntaggedEvents = $dashboardController->getUntaggedEventsCount('30days', implode(',', $_SESSION['organizationIdList']));

        $dashboardWidgetClass = 'dashboardBox';
        if ($_SESSION['moduleAccessLevel'] == 3) {
            $dashboardWidgetClass = 'col-6 col-sm-6 col-md-4 dashboardBox-lg text-center';
        }
        ?>
        <section class="content px-3 pt-4">
            <div class="container-fluid p-0">
                <div class="row">
                    <?php if ($_SESSION['moduleAccessLevel'] == 4) { ?>
                        <div class="<?=$dashboardWidgetClass?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>StaffActivity?ref=dashboard&range=MTD')">
                            <div class="small-box bg-color">
                                <div class="inner">
                                    <div class="dashboard-cards">
                                        <p class="mb-0">Compliance Average</p>
                                        <p class="mb-0">Last 30 Days</p>
                                    </div>
                                    <h3 id="monthToDateCompliance" class="mb-0"><?=$baseHelper->getMonthToDateCompliance();?>%</h3>
                                </div>
                            </div>
                        </div>

                        <div class="<?=$dashboardWidgetClass?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>TagHistory?ref=dashboard&dateRange=30days&is_compliant=1')">
                            <div class="small-box bg-color">
                                <div class="inner">
                                    <div class="dashboard-cards">
                                        <p class="mb-0">Compliant Events</p>
                                        <p class="mb-0">Last 30 Days</p>
                                    </div>
                                    <h3 id="totalSanitization" class="mb-0"><?=$monthlyCompliantEvents;?></h3>
                                </div>
                            </div>
                        </div>

                        <div class="<?=$dashboardWidgetClass?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>TagHistory?ref=dashboard&dateRange=30days&is_compliant=0')">
                            <div class="small-box bg-color">
                                <div class="inner">
                                    <div class="dashboard-cards">
                                        <p class="mb-0">Missed Opportunities</p>
                                        <p class="mb-0">Last 30 Days</p>
                                    </div>
                                    <h3 id="totalMissedOpportunities" class="mb-0"><?=$monthlyMissedOpportunities;?></h3>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="<?=$dashboardWidgetClass?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>DispenserActivityHistory?ref=dashboard&dateRange=30days&untagged=true')">
                        <div class="small-box bg-color">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Untagged Events</p>
                                    <p class="mb-0">Last 30 Days</p>
                                </div>
                                <h3 id="untaggedEvents" class="mb-0"><?=$monthlyUntaggedEvents;?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="<?=$dashboardWidgetClass?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>DispenserActivityHistory?ref=dashboard&dateRange=30days')">
                        <div class="small-box bg-color">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Total Events</p>
                                    <p class="mb-0">Last 30 Days</p>
                                </div>
                                <h3 id="totalEvents" class="mb-0"><?=$monthlyCompliantEvents+$monthlyMissedOpportunities+$monthlyUntaggedEvents;?></h3>
                            </div>
                        </div>
                    </div>

                    <?php if ($_SESSION['moduleAccessLevel'] == 4) { ?>
                        <div class="<?=$dashboardWidgetClass?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>UnresponsiveUsers?ref=dashboard')">
                            <div class="small-box bg-color">
                                <div class="inner">
                                    <div class="dashboard-cards">
                                        <p class="mb-0">Unresponsive Users</p>
                                    </div>
                                    <h3 id="unresponsiveUsersCount" class="mb-0"><?=$dashboardController->getWeeklyUnresponsiveUsersCount();?></h3>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="<?=$dashboardWidgetClass?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>DispenserStatus?ref=dashboard&type=offline')">
                        <div class="small-box bg-color">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Offline Dispensers</p>
                                </div>
                                <h3 id="activeDevices" class="mb-0"><?=$dashboardController->getOfflineDeviceCount();?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="<?=$dashboardWidgetClass?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>DispenserStatus?ref=dashboard&type=criticalbattery')">
                        <div class="small-box bg-color">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Dispensers Critical Battery</p>
                                </div>
                                <h3 id="deviceLowBatteryStatus" class="mb-0"><?=$dashboardController->getLowBatteryCount();?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="<?=$dashboardWidgetClass?> cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>DispenserStatus?ref=dashboard&type=criticalliquid')">
                        <div class="small-box bg-color">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Dispensers Critical Liquid</p>
                                </div>
                                <h3 id="deviceLowLiquidLevel" class="mb-0"><?=$dashboardController->getLowLiquidLevel2Count();?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="adminDashboardFilters" class="content mb-4">
            <div class="container-fluid">
                <div class="row m-0 report-header rounded-edges">
                    <div class="dashboardFilterSection w-100" style="padding: 9px 7.5px;">
                        <div class="float-left col-12 col-lg-4">
                            <a class="btn" id="printbutton">Print</a>
                        </div>

                        <div class="d-flex col-12 col-lg-8 row justify-content-lg-end">
                            <div class="d-flex row align-items-baseline m-0 mb-2 mb-md-auto col-12 col-md-auto px-0">
                                <div class="col-12 col-md-auto px-0">
                                    <select id="dashboardOrganizationFilter" name="dashboardOrganizationFilter" class="searchableSelectClass col-12 col-sm-5" onchange="dashboardRefreshCharts()" placeholdername="Organization">
                                        <option></option>
                                        <?php
                                        $organizationList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'));
                                        foreach ($organizationList as $key=>$value) {
                                            $selected = "";
                                            if (!empty($_COOKIE['adminDashboardOrganization']) && $key == $_COOKIE['adminDashboardOrganization']) {
                                                $selected = "selected";
                                            }
                                            echo '<option value="'.$key.'" '.$selected.'>'.$value.'</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex row align-items-baseline m-0 mb-2 mb-md-auto col-12 col-md-auto px-0">
                                <div class="col-12 col-md-auto px-0">
                                    <select id="dashboardUserRoleFilter" name="dashboardUserRoleFilter" class="searchableSelectClass col-12 col-sm-4" onchange="dashboardRefreshCharts()" placeholdername="Type">
                                        <option></option>
                                        <?php
                                        $userTypeList = $dashboardController->getAllUserType();
                                        foreach ($userTypeList as $userType) {
                                            $selected = "";
                                            if (!empty($_COOKIE['adminDashboardUserType']) && $userType->id == $_COOKIE['adminDashboardUserType']) {
                                                $selected = "selected";
                                            }
                                            echo '<option value="'.$userType->id.'" '.$selected.'>'.$userType->name.'</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex row align-items-baseline m-0 col-12 col-md-auto px-0">
                                <div class="col-12 col-md-auto px-0">
                                    <select id="dashboardDuration" name="dashboardDuration" onchange="dashboardRefreshCharts()" class="col-12 col-sm-3" placeholdername="Duration">
                                        <option value="Monthly" <?=(empty($_COOKIE['adminDashboardDateRange']) || (!empty($_COOKIE['adminDashboardDateRange']) && $_COOKIE['adminDashboardDateRange'] == 'Monthly'))?'selected=""':''?>>Monthly</option>
                                        <option value="BiWeekly" <?=(!empty($_COOKIE['adminDashboardDateRange']) && $_COOKIE['adminDashboardDateRange'] == 'BiWeekly')?'selected=""':''?>>Two Weeks</option>
                                        <option value="Weekly" <?=(!empty($_COOKIE['adminDashboardDateRange']) && $_COOKIE['adminDashboardDateRange'] == 'Weekly')?'selected=""':''?>>Weekly</option>
                                        <option value="Daily" <?=(!empty($_COOKIE['adminDashboardDateRange']) && $_COOKIE['adminDashboardDateRange'] == 'Daily')?'selected=""':''?>>Daily</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="row content m-0">
            <?php if ($_SESSION['moduleAccessLevel'] == 4) { ?>
                <div id="complianceChartDiv" class="col-12 col-sm-12">
                    <div class="card card-gray">
                        <div class="card-header bg-color cursorPointer" onclick="dashboardRedirect('<?=BASE_ADMIN?>TagHistory')">
                            <h3 class="card-title">Compliance Trend</h3>
                        </div>
                        <div class="card-body chart-body">
                            <div class="chart">
                                <canvas id="complianceChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                <div id="complianceChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                    <b>No Data Available</b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="dispenseEventsByEntryExitDiv" class="col-12 col-sm-12 col-xl-6">
                    <div class="card card-gray">
                        <div class="card-header bg-color cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>StaffActivity?ref=dashboard')">
                            <h3 class="card-title">Compliance by Room Entry & Exit</h3>
                        </div>
                        <div class="card-body chart-body">
                            <div class="chart">
                                <canvas id="dispenseEventsByEntryExitChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                <div id="dispenseEventsByEntryExitChartNoData" class="w-100 text-center" style="width: 100%; height: <?=$chartHeight?>px; display: none;">
                                    <b>No Data Available</b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="missedOpportunitiesByUser" class="col-12 col-sm-12 col-xl-6">
                    <div class="card card-gray">
                        <div class="card-header bg-color cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>Staff?ref=dashboard')">
                            <h3 class="card-title">Highest Missed Opportunities</h3>
                        </div>
                        <div class="card-body chart-body">
                            <div class="chart">
                                <table class='w-100'>
                                    <thead>
                                        <tr class="row py-3 card-body-table-header">
                                            <td class="col-3">Name</td>
                                            <td class="col-3">Last Dispense Event</td>
                                            <td class="text-center col-3 col-md-4 col-xl-3">Compliance</td>
                                            <td class="text-center col-3 col-md-2 col-xl-3">Missed Opportunities</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="row py-1">
                                            <td class="text-center col-12"><b>No Data Available</b></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <div id="sanitizationChartDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="dashboardRedirect('<?=BASE_ADMIN?>DispenserActivityHistory')">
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

            <div id="dispenseEventsByTypeDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color cursorPointer" onclick="dashboardRedirect('<?=BASE_ADMIN?>DispenserActivityHistory')">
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
        </div>
