        <?php
        $monthlyCompliantEvents = $dashboardController->getMonthlyCompliantEvents();
        $monthlyMissedOpportunities = $dashboardController->getMonthlyMissedOpportunitiesCount(implode(',', $_SESSION['organizationIdList']), null);
        $monthlyUntaggedEvents = $dashboardController->getUntaggedEventsCount('Month', implode(',', $_SESSION['organizationIdList']));
        ?>
        <section class="content px-3 pt-4">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="dashboardBox cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>Events?ref=dashboard&range=MTD')">
                        <div class="small-box bg-color-teal color-white">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Compliance Average</p>
                                    <p class="mb-0">Last 30 Days</p>
                                </div>
                                <h3 id="monthToDateCompliance" class="mb-0"><?=$dashboardController->getMonthToDateCompliance();?>%</h3>
                            </div>
                        </div>
                    </div>

                    <div class="dashboardBox cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>Sanitizations?ref=dashboard')">
                        <div class="small-box bg-color-teal color-white">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Compliant Events</p>
                                    <p class="mb-0">Last 30 Days</p>
                                </div>
                                <h3 id="totalSanitization" class="mb-0"><?=$monthlyCompliantEvents;?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="dashboardBox cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>MissedOpportunities?ref=dashboard')">
                        <div class="small-box bg-color-teal color-white">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Missed Opportunities</p>
                                    <p class="mb-0">Last 30 Days</p>
                                </div>
                                <h3 id="totalMissedOpportunities" class="mb-0"><?=$monthlyMissedOpportunities;?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="dashboardBox cursorPointer" onclick="">
                        <div class="small-box bg-color-teal color-white">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Untagged Events</p>
                                    <p class="mb-0">Last 30 Days</p>
                                </div>
                                <h3 id="untaggedEvents" class="mb-0"><?=$monthlyUntaggedEvents;?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="dashboardBox cursorPointer" onclick="">
                        <div class="small-box bg-color-teal color-white">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Total Events</p>
                                    <p class="mb-0">Last 30 Days</p>
                                </div>
                                <h3 id="totalEvents" class="mb-0"><?=$monthlyCompliantEvents+$monthlyMissedOpportunities+$monthlyUntaggedEvents;?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="dashboardBox cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>UnresponsiveUsers?ref=dashboard')">
                        <div class="small-box bg-color-teal color-white">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Unresponsive Users</p>
                                </div>
                                <h3 id="unresponsiveUsersCount" class="mb-0"><?=$dashboardController->getWeeklyUnresponsiveUsersCount();?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="dashboardBox cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>Dispensers?ref=dashboard&type=offline')">
                        <div class="small-box bg-color-teal color-white">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Offline Dispensers</p>
                                </div>
                                <h3 id="activeDevices" class="mb-0"><?=$dashboardController->getOfflineDeviceCount();?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="dashboardBox cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>Dispensers?ref=dashboard&type=lowbattery')">
                        <div class="small-box bg-color-teal color-white">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Dispensers Low Battery</p>
                                </div>
                                <h3 id="deviceLowBatteryStatus" class="mb-0"><?=$dashboardController->getLowBatteryCount();?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="dashboardBox cursorPointer" onclick="redirectPage('<?=BASE_ADMIN?>Dispensers?ref=dashboard&type=lowliquid')">
                        <div class="small-box bg-color-teal color-white">
                            <div class="inner">
                                <div class="dashboard-cards">
                                    <p class="mb-0">Dispensers Low Liquid</p>
                                </div>
                                <h3 id="deviceLowLiquidLevel" class="mb-0"><?=$dashboardController->getLowLiquidLevel2Count();?></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content mb-4">
            <div class="container-fluid">
                <div class="row m-0 bg-color-teal rounded-edges">
                    <div class="dashboardFilterSection w-100" style="padding: 9px 7.5px;">
                        <div class="float-left col-12 col-lg-4">
                            <a class="btn color-white" id="pdfPrint">PDF</a>
                            <a class="btn color-white" id="printbutton">Print</a>
                        </div>

                        <div class="d-flex col-12 col-lg-8 row justify-content-lg-end">
                            <div class="d-flex row align-items-baseline m-0 mb-2 mb-md-auto col-12 col-md-auto px-0">
                                <div class="col-12 col-md-auto px-0">
                                    <select id="dashboardOrganizationFilter" name="dashboardOrganizationFilter" class="searchableSelectClass col-12 col-sm-5" onchange="dashboardRefreshCharts()" placeholdername="Organization">
                                        <option></option>
                                        <?php
                                        $organizationList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'));
                                        foreach ($organizationList as $key=>$value) {
                                            echo '<option value="'.$key.'">'.$value.'</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex row align-items-baseline m-0 mb-2 mb-md-auto col-12 col-md-auto px-0">
                                <div class="col-12 col-md-auto px-0">
                                    <select id="dashboardUserRoleFilter" name="dashboardUserRoleFilter" class="searchableSelectClass col-12 col-sm-4" onchange="dashboardRefreshCharts()" placeholdername="User Role">
                                        <option></option>
                                        <?php
                                        $userTypeList = $dashboardController->getAllUserType();
                                        foreach ($userTypeList as $userType) {
                                            echo '<option value="'.$userType->id.'">'.$userType->name.'</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="d-flex row align-items-baseline m-0 col-12 col-md-auto px-0">
                                <div class="col-12 col-md-auto px-0">
                                    <select id="dashboardDuration" name="dashboardDuration" onchange="dashboardRefreshCharts()" class="col-12 col-sm-3" placeholdername="Duration">
                                        <option value="Monthly" selected="">Monthly</option>
                                        <option value="BiWeekly">Two Weeks</option>
                                        <option value="Weekly">Weekly</option>
                                        <option value="Daily">Daily</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="row content m-0">
            <?php $complianceTrendData = $baseHelper->getComplianceTrendData('getMonthlyAgreegates', 'Monthly', $_SESSION['organizationIdList']); ?>
            <div id="complianceChartDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal cursorPointer" onclick="dashboardRedirect('<?=BASE_ADMIN?>Events')">
                        <h3 class="card-title">Compliance Trend</h3>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="complianceChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="complianceChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php $dispenseEventsByEntryExitChart = $dashboardController->getComplianceByEntryExitData('getMonthlyComplianceByEntryExit', 'Monthly', $_SESSION['organizationIdList']); ?>
            <div id="dispenseEventsByEntryExitDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal cursorPointer" onclick="dashboardRedirect('<?=BASE_ADMIN?>Events')">
                        <h3 class="card-title">Compliance by Room Entry & Exit</h3>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="dispenseEventsByEntryExitChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="dispenseEventsByEntryExitChartNoData" class="w-100 text-center" style="width: 100%; height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php $missedOpportunitiesByUser = $dashboardController->getMissedOpportunitiesByUser('Monthly', $_SESSION['organizationIdList']); ?>
            <div id="missedOpportunitiesByUser" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal cursorPointer" onclick="dashboardRedirect('<?=BASE_ADMIN?>Staff')">
                        <h3 class="card-title">Compliance Rank - Highest Missed Opportunities</h3>
                    </div>
                    <div class="card-body">
                        <table class='w-100'>
                            <?php if (!empty($missedOpportunitiesByUser)) { ?>
                            <thead>
                                <tr class="row py-3" style="background-color: #f2f2f2;">
                                    <td class="col-3">Name</td>
                                    <td class="col-3">Last Dispense Event</td>
                                    <td class="text-center col-3">Compliance</td>
                                    <td class="text-center col-3">Missed Opportunities</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($missedOpportunitiesByUser as $row) {
                                    echo $dashboardController->getMissedOpportunitiesByUserHtml($row);
                                }
                            } else {
                            ?>
                                <tr class="row py-1">
                                    <td class="text-center col-12"><b>No Data Available</b></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php $dispenseEventsByType = $dashboardController->getDispenseEventsByType('getMonthlyDispenseEventsByType', 'Monthly', $_SESSION['organizationIdList']); ?>
            <div id="dispenseEventsByTypeDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color-teal cursorPointer" onclick="dashboardRedirect('<?=BASE_ADMIN?>Sanitizations')">
                        <h3 class="card-title">Sanitizer vs Soap Dispense Counts</h3>
                    </div>
                    <div class="card-body" style="padding: 0.43rem 1.25rem;">
                        <div id="dispenseEventsByTypeChart" class="chart text-center">
                            <canvas id="dispenseEventsByType" style="display: block;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="dispenseEventsByTypeNoData" class="w-100 text-center" style="width: 100%; min-height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
