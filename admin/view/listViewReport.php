<?php
include_once ADMIN_UTIL.'RenderUtil.php';
$role = (!empty($_SESSION['role'])?$_SESSION['role']:"");
if ($this->ajax != true) {
    include 'header.php';
}
$applyFilter = 0;

if (!empty($params) && !empty($params['ref']) && $params['ref']=='dashboard' && !empty($dashboardFilterField)) {
    $applyFilter = 1;
    $startDate = gmdate('Y-m-d');
    if (!empty($params['range'])) {
        if ($params['range'] == 'MTD') {
            $startDate = gmdate('Y-m-d', strtotime("-1 months"));
        } else if ($params['range'] == '30Days') {
            $startDate = gmdate('Y-m-d', strtotime("-30 days"));
        } else if ($params['range'] == '60Days') {
            $startDate = gmdate('Y-m-d', strtotime("-60 days"));
        } else if ($params['range'] == '90Days') {
            $startDate = gmdate('Y-m-d', strtotime("-90 days"));
        }
    }
    if (!empty($params['dateRange'])) {
        if ($params['dateRange'] == 'Monthly') {
            $startDate = gmdate('Y-m-d', strtotime("-11 months"));
        } else if ($params['dateRange'] == 'BiWeekly') {
            $startDate = gmdate('Y-m-d', strtotime("-19 weeks"));
        } else if ($params['dateRange'] == 'Weekly') {
            $startDate = gmdate('Y-m-d', strtotime("-9 weeks"));
        } else if ($params['dateRange'] == 'Daily') {
            $startDate = gmdate('Y-m-d', strtotime("-9 days"));
        } else if ($params['dateRange'] == '30days' || $params['dateRange'] == '30Days') {
            $startDate = gmdate('Y-m-d', strtotime("-30 days"));
        }
    }
    $endDate = gmdate('Y-m-d');
    if (!empty($params['organizationId'])) {
        $filterOrganizationId = $params['organizationId'];
    }
    if (!empty($params['untagged'])) {
        $userId = 'untagged';
    }
    if (array_key_exists('is_compliant', $params)) {
        $filterIsCompliant = $params['is_compliant'];
    }
    if (!empty($params['userTypeId'])) {
        $filterUserTypeId = $params['userTypeId'];
    }
}
if (!empty($params) && !empty($params['ref']) && $params['ref']=='relatedReport' && !empty($dashboardFilterField)) {
    $applyFilter = 1;
    $userId = (!empty($params['userId'])?$params['userId']:"");
}
if (!empty($params) && !empty($params['ref']) && $params['ref']=='relatedReport' && !empty($params['organizationId'])) {
    $applyFilter = 1;
    $filterOrganizationId = $params['organizationId'];
}
if (!empty($params) && !empty($params['ref']) && $params['ref']=='relatedReport' && !empty($params['dispenserId'])) {
    $applyFilter = 1;
    $filterDispenserId = $params['dispenserId'];
}
if (!empty($params) && !empty($params['ref']) && $params['ref']=='relatedReport' && !empty($params['tagId'])) {
    $applyFilter = 1;
    $filterTagId = $params['tagId'];
}
if (!empty($params) && !empty($params['ref']) && $params['ref']=='relatedReport' && !empty($params['dispenserGroupId'])) {
    $applyFilter = 1;
    $filterDispenserGroupId = $params['dispenserGroupId'];
}
if (!empty($params) && !empty($params['ref']) && $params['ref']=='relatedReport' && !empty($params['dateRange'])) {
    $applyFilter = 1;
    if ($params['dateRange'] == 'Weekly') {
        $startDate = gmdate('Y-m-d', strtotime("-7 days"));
    } else if ($params['dateRange'] == 'Year') {
        $startDate = gmdate('Y-m-d', strtotime("-11 months"));
    }
    $endDate = gmdate('Y-m-d');
}
if (!empty($params) && !empty($params['ref']) && $params['ref']=='dashboard' && !empty($params['type']) && $params['type'] == 'criticalbattery') {
    $applyFilter = 1;
    $filterBatteryStatus = 0;
}
if (!empty($params) && !empty($params['ref']) && $params['ref']=='dashboard' && !empty($params['type']) && $params['type'] == 'lowbattery') {
    $applyFilter = 1;
    $filterBatteryStatus = 1;
}
if (!empty($params) && !empty($params['ref']) && $params['ref']=='dashboard' && !empty($params['type']) && $params['type'] == 'criticalliquid') {
    $applyFilter = 1;
    $filterLiquidLevel = 0;
}
if (!empty($params) && !empty($params['ref']) && $params['ref']=='dashboard' && !empty($params['type']) && $params['type'] == 'lowliquid') {
    $applyFilter = 1;
    $filterLiquidLevel = 1;
}
if ($type == 'DispenserStatus' && !empty($params) && !empty($params['ref']) && $params['ref']=='dashboard' && !empty($params['organizationId'])) {
    $applyFilter = 1;
    $filterOrganizationId = $params['organizationId'];
}
if (!empty($params) && !empty($params['ref']) && ($params['ref']=='staff' || $params['ref']=='userSnapshot')) {
    $applyFilter = 1;
    if (array_key_exists('is_compliant', $params)) {
        $filterIsCompliant = $params['is_compliant'];
    }
    if (!empty($params['organizationId'])) {
        $filterOrganizationId = $params['organizationId'];
    }
    if (!empty($params['dateRange'])) {
        if ($params['dateRange'] == 'Year') {
            $startDate = gmdate('Y-m-d', strtotime("-11 months"));
        } else if ($params['dateRange'] == 'Monthly') {
            $startDate = gmdate('Y-m-d', strtotime("-1 months"));
        } else if ($params['dateRange'] == '30Days') {
            $startDate = gmdate('Y-m-d', strtotime("-30 days"));
        } else if ($params['dateRange'] == 'Week') {
            $startDate = gmdate('Y-m-d', strtotime("-7 days"));
        }
        $endDate = gmdate('Y-m-d');
    }
    if (!empty($params['snapshotDuration'])) {
        if ($params['snapshotDuration'] == 'Monthly') {
            $startDate = gmdate("Y-m-01", strtotime("-11 months"));
        } else if ($params['snapshotDuration'] == 'BiWeekly') {
            $startDate = gmdate("Y-m-d", strtotime("-19 weeks"));
        } else if ($params['snapshotDuration'] == 'Weekly') {
            $startDate = gmdate("Y-m-d", strtotime("-9 weeks"));
        } else if ($params['snapshotDuration'] == 'Week') {
            $startDate = gmdate("Y-m-d", strtotime("-7 days"));
        }
        $endDate = gmdate('Y-m-d');
    }
    if (!empty($params['userId'])) {
        $userId = $params['userId'];
    }
    if (!empty($params['untagged'])) {
        $userId = 'untagged';
    }
    if (!empty($params['event'])) {
        $filterEvent = $params['event'];
    }
    if (!empty($params['dispenserRoomId'])) {
        $filterDispenserGroupId = $params['dispenserRoomId'];
    }
}

if (!isset($columns) || empty($columns)) {
    $errorMessage = "Column list not found!";
}

if (isset($errorMessage) && !empty($errorMessage)) {
    echo $errorMessage;
} else {
?>

<div class="content-wrapper bg-color " style="min-height: 593px;">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-12">
                    <h1 class="m-0 color-dark-grey"><?=$topOptions['name']?></h1>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="row bg-color report-header rounded-edges" style="min-height:55px;padding:9px 0px;margin:0 0 10px 0;">
                <div class="col-12 col-md-5">
                    <div id="export">
                    </div>
                    <div id="exportText">
                        <div class="color-white text-center text-md-left pb-1 pb-md-0" style="padding-left: 0.75rem; font-size: 0.7rem;">Export files containing over 10,000 records will be emailed.</div>
                    </div>
                </div>
                <div class="col-12 col-md-7">
                    <div style="float:right; display: table;" class="dt-buttons">
                        <?php if (!empty($getAdditionalFilter)) { ?>
                            <a id="additionalFilter" class="btn ahref" onclick="filterData('filter')"><?=$getAdditionalFilter?><input type="checkbox" name="applyAdditionalFilter" id="applyAdditionalFilter" value="true" /></a>
                        <?php } ?>
                        <?php if (!empty($topFilters)) { ?>
                            <button class="btn filter-btn" onclick="showFilters()" style="min-width:50px;margin-right:0px;">
                                <i class="fa fa-filter fa-1x" aria-hidden="true" style="line-height: 1.4em;"></i>
                            </button>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php if (!empty($topFilters)) {
                echo RenderUtil::getTopFilterBarHtml($topFilters);
            } ?>
            <div id="fieldconfig" class="row" style="display:none;margin:20px 0;border-bottom:1px solid #343a40;">
                <div class="form-group form-inline w-100">
                </div>
            </div>
            <table id="records" class="table table-bordered table-hover dataTable" style="width:100%; margin-top: 0px !important;">
                <thead>
                    <tr role="row">
                        <?php
                        foreach($columns as $key=>$column) {
                            if(isset($column['visibleInList']) && $column['visibleInList']==false) {
                                continue;
                            }
                            echo '<th>'.RenderUtil::getColumnName($column).'</th>';
                        } ?>
                    </tr>
                </thead>
            </table>
        </div>
    </section>
</div>
<?php
}
if($this->ajax != true) {
    include 'footer.php';
}

$columnStr = "[";
foreach ($columns as $key=>$column) {
    if(isset($column['visibleInList']) && $column['visibleInList']==false) {
        continue;
    }
    $dbField = $column['dbFieldName'];
    $columnStr .= '{"data":"'.$dbField.'"},';
}
$columnStr .= "]";

$sortIndex = (!empty($topOptions['orderByIndex']))?$topOptions['orderByIndex']:0;
$sortOrder = (!empty($topOptions['order']))?$topOptions['order']:'asc';
$columnListCounter = 0;
$searching = false;
include_once(VIEW.'datatablesJS.php');
?>
