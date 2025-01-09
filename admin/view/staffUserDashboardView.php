        <?php
        include_once CONTROLLER.'UserTotalEventsController.php';
        $lastLogin = User::getUserLastLogin($user->id);
        $lastDispenserUsed = DispenserTagActivity::getLastDispenserUsedByUser($user->id);
        $lastDispenseEvent = DispenserTagActivity::getLastDispenseEvent(implode(',', $_SESSION['organizationIdList']), array($user->id));
        $userTotalEventsController = new UserTotalEventsController(false);
        $widgetBoxClass = 'col-md-3';
        if ($_SESSION['moduleAccessLevel'] == 4) {
            $widgetBoxClass = 'col-md-2';
        }
        ?>
        <section class="content px-3 pt-4">
            <div class="container-fluid p-0">
                <div class="row">
                    <?php if ($_SESSION['moduleAccessLevel'] == 4) { ?>
                        <div class="col-6 col-sm-6 <?=$widgetBoxClass?>">
                            <div class="small-box bg-color text-center">
                                <div class="inner">
                                    <div class="staff-dashboard-cards">
                                        <p class="m-0">Compliance Average Last 30 Days</p>
                                    </div>
                                    <h3 id="monthToDateCompliance" class="m-0"><?=$baseHelper->getMonthToDateCompliance(array($user->id));?>%</h3>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <div class="col-6 col-sm-6 <?=$widgetBoxClass?>">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="staff-dashboard-cards">
                                    <p class="m-0">Total Events Last 30 Days</p>
                                </div>
                                <h3 id="totalSanitization" class="m-0"><?=$userSnapshotHelper->getTotalEventsCount('30days', array($user->id));?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 <?=$widgetBoxClass?>">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="staff-dashboard-cards">
                                    <p class="m-0">Total Events Last 60 Days</p>
                                </div>
                                <h3 id="totalSanitization" class="m-0"><?=$userSnapshotHelper->getTotalEventsCount('60days', array($user->id));?></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-6 <?=$widgetBoxClass?>">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="staff-dashboard-cards">
                                    <p class="m-0">Total Events Last 90 Days</p>
                                </div>
                                <h3 id="totalSanitization" class="m-0"><?=$userSnapshotHelper->getTotalEventsCount('90days', array($user->id));?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-sm-6 <?=$widgetBoxClass?>">
                        <div class="small-box bg-color text-center">
                            <div class="inner">
                                <div class="staff-dashboard-cards">
                                    <p class="m-0">Dispense Events Last 30 Days</p>
                                </div>
                                <h3 id="totalSanitization" class="m-0"><?=$userSnapshotHelper->getMonthlySanitizationCount(array($user->id));?></h3>
                            </div>
                        </div>
                    </div>

                    <?php if ($_SESSION['moduleAccessLevel'] == 4) { ?>
                        <div class="col-6 col-sm-6 <?=$widgetBoxClass?>">
                            <div class="small-box bg-color text-center">
                                <div class="inner">
                                    <div class="staff-dashboard-cards">
                                        <p class="m-0">Missed Opportunities Last 30 Days</p>
                                    </div>
                                    <h3 id="totalMissedOpportunities" class="m-0"><?=$baseHelper->getMonthlyMissedOpportunitiesCount(implode(",", $_SESSION['organizationIdList']), array($user->id));?></h3>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>

        <section id="saffDashboardFilters" class="content mb-4">
            <div class="container-fluid">
                <div class="row m-0 report-header rounded-edges">
                    <div class="w-100" style="padding: 9px 7.5px;">
                        <div class="float-left">
                            <a class="btn" id="printbutton">Print</a>
                        </div>
                        <div class="dashboardFilterSection d-flex row ml-md-auto mr-md-0 col-12 col-md-auto justify-content-md-end">
                            <div class="d-flex row align-items-baseline m-0 col-12 col-sm-6 col-md-auto px-0">
                                <div class="col-11 col-md-auto px-0">
                                    <select id="staffDashboardDuration" name="staffDashboardDuration" onchange="staffUserDashboardRefreshCharts('<?=$user->id;?>', '<?=$user->userTypeId;?>')" placeholdername="Duration">
                                        <option value="Monthly" <?=(empty($_COOKIE['staffDashboardDateRange']) || (!empty($_COOKIE['staffDashboardDateRange']) && $_COOKIE['staffDashboardDateRange'] == 'Monthly'))?'selected=""':''?>>Monthly</option>
                                        <option value="BiWeekly" <?=(!empty($_COOKIE['staffDashboardDateRange']) && $_COOKIE['staffDashboardDateRange'] == 'BiWeekly')?'selected=""':''?>>Two Weeks</option>
                                        <option value="Weekly" <?=(!empty($_COOKIE['staffDashboardDateRange']) && $_COOKIE['staffDashboardDateRange'] == 'Weekly')?'selected=""':''?>>Weekly</option>
                                        <option value="Daily" <?=(!empty($_COOKIE['staffDashboardDateRange']) && $_COOKIE['staffDashboardDateRange'] == 'Daily')?'selected=""':''?>>Daily</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row m-0 mb-3">
                    <div class="row m-0 d-flex w-100" style="padding: .75rem 0;">
                        <div class="col-12 col-md-4 text-md-left ">
                            <label>Last Login:&nbsp;&nbsp;</label>
                            <span class="text-nowrap" id="lastLogin"><?=(!empty($lastLogin)?$lastLogin:'');?></span>
                        </div>
                        <div class="col-12 col-md-4 text-md-center">
                            <label>Last Dispenser Used:&nbsp;&nbsp;</label>
                            <span class="text-nowrap" id="lastDispenserUsed"><?=(!empty($lastDispenserUsed)?$lastDispenserUsed['name']:'');?></span>
                        </div>
                        <div class="col-12 col-md-4 text-md-right">
                            <label>Last Dispense Event:&nbsp;&nbsp;</label>
                            <span class="text-nowrap" id="lastDispenseEvent"><?=(!empty($lastDispenseEvent['sanitized_at'])?$lastDispenseEvent['sanitized_at']:'');?></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="row content m-0">
            <?php if ($_SESSION['moduleAccessLevel'] == 4) { ?>
                <div id="complianceTrendChartDiv" class="col-12 col-sm-12 col-xl-6">
                    <div class="card card-gray">
                        <div class="card-header bg-color">
                            <h3 class="card-title">Compliance Trends</h3>
                        </div>
                        <div class="card-body chart-body">
                            <div class="chart">
                                <canvas id="complianceTrendChart" style="max-height: 100%; max-width: 100%;" width="850" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                <div id="complianceTrendChartNoData" class="w-100 text-center" style="width: 100%; height: <?=$chartHeight?>px; display: none;">
                                    <b>No Data Available</b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="missedOpportunitiesVSSanitizationChartDiv" class="col-12 col-sm-12 col-xl-6">
                    <div class="card card-gray">
                        <div class="card-header bg-color">
                            <h3 class="card-title">Missed Opportunities vs. Compliant Events</h3>
                        </div>
                        <div class="card-body chart-body">
                            <div class="chart">
                                <canvas id="missedOpportunitiesVSSanitizationChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                                <div id="missedOpportunitiesVSSanitizationChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                    <b>No Data Available</b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <div id="dispenseCountTrendChartDiv" class="col-12 col-sm-12">
                <div class="card card-gray">
                    <div class="card-header bg-color">
                        <h3 class="card-title">Dispense Count Trends</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div class="chart">
                            <canvas id="dispenseCountTrendChart" style="max-height: 100%; max-width: 100%;" width="850" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="dispenseCountTrendChartNoData" class="w-100 text-center" style="width: 100%; height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="dispenseEventsByDepartmentChartDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color">
                        <h3 class="card-title">Dispense Events By Department</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div class="chart">
                            <canvas id="dispenseEventsByDepartmentChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="dispenseEventsByDepartmentChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="dispenseEventsByGroupChartDiv" class="col-12 col-sm-12 col-xl-6">
                <div class="card card-gray">
                    <div class="card-header bg-color">
                        <h3 class="card-title">Dispense Events By Group</h3>
                    </div>
                    <div class="card-body chart-body">
                        <div class="chart">
                            <canvas id="dispenseEventsByGroupChart" style="max-height: 100%; max-width: 100%;" width="731" height="<?=$chartHeight?>" class="chartjs-render-monitor"></canvas>
                            <div id="dispenseEventsByGroupChartNoData" class="w-100 text-center" style="height: <?=$chartHeight?>px; display: none;">
                                <b>No Data Available</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <hr class="border-dark mx-2" style="border-width: medium;">
        </div>

        <div class="row m-0 px-2">
            <div class="col-12 col-sm-12 col-xl-12 mt-3">
                <div>
                    <?php $userTotalEventsController->renderReport('UserTotalEvents', false); ?>
            </div>
        </div>
