<?php
include_once ADMIN_UTIL.'RenderUtil.php';
$role = (!empty($_SESSION['role'])?$_SESSION['role']:"");
$roleId = (!empty($_SESSION['roleId'])?$_SESSION['roleId']:0);
if ($this->ajax != true) {
    include 'header.php';
}

if (!isset($columns) || empty($columns)) {
    $errorMessage = "Column list not found!";
}

if (isset($errorMessage) && !empty($errorMessage)) {
    echo $errorMessage;
} else {
?>

<div class="content-wrapper bg-color float-right dataTableContent" style="min-height: 593px;">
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
                        <?php if ($authenticationController->userHasPermission($user, $type, 'POST')) { ?>
                            <a class="btn ahref" href="<?=BASE_ADMIN.$type?>/-1/POST" style="min-width:50px;">Create New</a>
                        <?php } ?>
                        <?php if (isset($topOptions['uploadOption']) && $topOptions['uploadOption'] && in_array($_SESSION['role'], BaseController::$ADMIN_ROLES)) { ?>
                            <a id="uploadBtn" class="btn ahref" style="min-width:50px;" onclick="showUploadModal('<?=$type?>')">Upload</a>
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

            <?php
            if (!empty($bulkActionOptions)) {
                echo RenderUtil::getBulkActionHtml($type, $bulkActionOptions, $roleId);
            }
            ?>

            <table id="records" class="table table-bordered table-hover dataTable" style="width:100%; margin-top: 0px !important;">
                <thead>
                    <tr role="row">
                        <?php
                        foreach($columns as $key=>$column) {
                            if(isset($column['visibleInList']) && $column['visibleInList']==false) {
                                continue;
                            }
                            if ($editPermission && $key == 'id' && isset($topOptions['bulkAction']) && $topOptions['bulkAction']) {
                                echo '<th class="no-sort sorting_disabled sorting_asc" data-orderable="false" rowspan="1" colspan="1" style="width: 14px;" data-column-index="0" aria-label="">';
                                echo '  <input type="checkbox" name="listIdAll" id="listIdAll" onclick="showBulkAction(\'all\')">';
                                echo '</th>';
                            } else {
                                echo '<th>'.RenderUtil::getColumnName($column).'</th>';
                            }
                        } ?>
                    </tr>
                </thead>
            </table>
        </div>
    </section>
</div>

<div id="uploadModal" class="modal" role="dialog">
    <div class="modal-dialog card-body p-0" style="background-color: unset;">
        <div class="modal-content">
            <form id="uploadForm" name="uploadForm">
                <input type="hidden" id="bulkUpload" name="bulkUpload" value="bulkUpload">
                <input type="hidden" id="<?=SAVE?>" name="<?=SAVE?>" value="<?=SAVE?>">
                <div class="modal-header">
                    <h4 class="login-logo mb-0 w-100">Upload File</h4>
                </div>
                <div class="modal-body">
                    <div id="upload-error"></div>
                    <div class="input-group mb-3">
                        <label>Organization <span class="text-danger"> * </span></label>
                        <select id="uploadOrganizationId" name="uploadOrganizationId" class="searchableSelectClass required" onChange="setDepartment('uploadOrganizationId', 'uploadDepartmentId')" placeholdername="Organization">
                            <option value="">Select Organization</option>
                            <?php
                            $organizationList = RenderUtil::getOptionData(BaseController::getFilteredSqlForOrganization(BaseController::$ORGANIZATIONSQL, 'id'));
                            foreach ($organizationList as $key=>$value) {
                                echo '<option value="'.$key.'">'.$value.'</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <label>Department</label>
                        <select id="uploadDepartmentId" name="uploadDepartmentId" class="searchableSelectClass" placeholdername="Department">
                            <option value="">Select Department</option>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <label>Scan Parameters <span class="text-danger"> * </span></label>
                        <select id="uploadConfigurationId" name="uploadConfigurationId" class="searchableSelectClass required" placeholdername="Scan Parameters">
                            <option value="">Select Scan Parameters</option>
                            <?php
                            $roomTypeList = RenderUtil::getOptionData(BaseController::$DISPENSERCONFIGURATIONSQL);
                            foreach ($roomTypeList as $key=>$value) {
                                echo '<option value="'.$key.'">'.$value.'</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <label>Dispenser Model <span class="text-danger"> * </span></label>
                        <select id="uploadDispenserModelId" name="uploadDispenserModelId" class="searchableSelectClass required" onChange="setHardwareConfiguration('uploadDispenserModelId', 'uploadHardwareConfigurationId', 'uploadOrganizationId')" placeholdername="Dispenser Model">
                            <option value="">Select Dispenser Model</option>
                            <?php
                            $dispenserModelList = RenderUtil::getOptionData(BaseController::$DISPENSERMODELSQL);
                            foreach ($dispenserModelList as $key=>$value) {
                                echo '<option value="'.$key.'">'.$value.'</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <label>Liquid Threshold <span class="text-danger"> * </span></label>
                        <select id="uploadLiquidThresholdId" name="uploadLiquidThresholdId" class="searchableSelectClass required" placeholdername="Liquid Threshold">
                            <option value="">Select Liquid Threshold</option>
                            <?php
                            $liquidThresholdList = RenderUtil::getOptionData(BaseController::$LIQUIDTHRESHOLDSQL);
                            foreach ($liquidThresholdList as $key=>$value) {
                                echo '<option value="'.$key.'">'.$value.'</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <label>Hardware Configuration <span class="text-danger"> * </span></label>
                        <select id="uploadHardwareConfigurationId" name="uploadHardwareConfigurationId" class="searchableSelectClass required" placeholdername="Hardware Configuration">
                            <option value="">Select Hardware Configuration</option>
                            <?php
                            $hardwareConfigurationList = RenderUtil::getOptionData(BaseController::$HARDWARECONFIGURATIONSQL);
                            foreach ($hardwareConfigurationList as $key=>$value) {
                                echo '<option value="'.$key.'">'.$value.'</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="input-group mb-3">
                        <label class="w-25">Select File <span class="text-danger"> * </span></label>
                        <input type="file" id="uploadFile" name="uploadFile" class="form-control required" accept=".csv">
                    </div>
                    <div class="input-group">
                        <a href="<?=SAMPLE_FILES_URL.strtolower($type)?>_data.csv" target="_blank">Download Sample File</a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark mr-3" onclick="saveUpload()">Submit</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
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
$columnListCounter = 1;
$columnsToIgnoreInPdf = array(10, 12, 13);
include_once(VIEW.'datatablesJS.php');
?>
<script>
    $(document).ready(function() {
        let timeZoneOffset = timeZoneAbbreviation();
        timeZoneOffset = timeZoneOffset.split(",");
        $('#rtosTimeZoneSpan').html(timeZoneOffset[0]);
        $('#rtosTimeZoneOffset').val(timeZoneOffset[1]);
        $('#bleTimeZoneSpan').html(timeZoneOffset[0]);
        $('#bleTimeZoneOffset').val(timeZoneOffset[1]);
        $('#wifiTimeZoneSpan').html(timeZoneOffset[0]);
        $('#wifiTimeZoneOffset').val(timeZoneOffset[1]);
    });
</script>
<script src="<?=JS?>upload.js"></script>
