<?php
include_once ADMIN_UTIL.'RenderUtil.php';
include 'header.php';

if (!isset($prefilled) || empty($prefilled)) {
    $prefilled = null;
}
if (!isset($columns) || empty($columns)) {
    $errorMessage = "Column list not found!";
} else if (!isset($entity) || empty($entity)) {
    $errorMessage = "No Data found to be displayed!";
}
if (isset($errorMessage) && !empty($errorMessage)) {
    echo $errorMessage;
} else {
    $visibleCheck = 'visibleInCreate';
    if ($id > 0) {
        $visibleCheck = 'visibleInEdit';
    }
?>
    <div class="content-wrapper bg-color float-right dataTableContent" style="min-height: 489px;">
        <section class="content">
            <div class="container-fluid">
                <div class="card container">
                    <div class="card-body">
                        <div id="formMessage" class="invalid-feedback d-block" style="font-size: 0.85rem;"></div>
                        <form method="post" name="<?=$type?>Form" id="<?=$type?>Form" enctype="multipart/form-data" action="POST" onsubmit="return validateForm('<?=$type?>Form')">
                            <input type="hidden" id=<?=SAVE?> name=<?=SAVE?> value=<?=SAVE?>>
                            <?php
                            foreach($columns as $key=>$column) {
                                if(isset($column[$visibleCheck]) && $column[$visibleCheck] == false) {
                                    continue;
                                } ?>
                                <div class="form-group">
                                    <?php
                                    echo RenderUtil::getColumnComponent($key, $column, $entity, $prefilled);
                                    if ($key == 'firmwareUpdateId' && strtolower($entity->$key) != 'no') {
                                        echo '<a class="btn btn-dark float-right" onclick="updateModal(\'updateFirmware\')">Update RTOS Firmware</a>';
                                    }
                                    if ($key == 'bleFirmwareUpdateId' && strtolower($entity->$key) != 'no') {
                                        echo '<a class="btn btn-dark float-right" onclick="updateModal(\'updateBleFirmware\')">Update BLE Firmware</a>';
                                    }
                                    if ($key == 'wifiSettingUpdateId' && strtolower($entity->$key) != 'no') {
                                        echo '<a class="btn btn-dark float-right" onclick="updateModal(\'updateWifiSetting\')">Update Wi-Fi Setting</a>';
                                    }
                                    if ($key == 'configurationUpdateId' && strtolower($entity->$key) != 'no') {
                                        echo '<a class="btn btn-dark float-right" onclick="updateModal(\'updateConfiguration\')">Update Scan Parameters</a>';
                                    }
                                    if ($key == 'hardwareConfigurationUpdateId' && strtolower($entity->$key) != 'no') {
                                        echo '<a class="btn btn-dark float-right" onclick="updateModal(\'updateHardwareConfiguration\')">Update Hardware Configuration</a>';
                                    }
                                    ?>
                                </div>
                            <?php } ?>
                            <button type="submit" id="submit" value="submit" class="btn btn-dark" name="submit">Submit</button>
                            <button type="reset" id="reset" class="btn btn-secondary">Reset</button>
                            <a class="btn btn-secondary" href="<?=BASE_ADMIN.$type?>">Cancel</a><hr>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div id="updateFirmware" class="modal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Update RTOS Firmware</h4>
                </div>
                <div class="modal-body form-group">
                    <div id="edit-firmware-error"></div>
                    <label>RTOS Update Pending</label>
                    <select id="firmware_update_id" name="firmware_update_id">
                        <option value="1" selected="selected">Yes</option>
                        <option value="0">No</option>
                    </select>

                    <label class="mt-3">RTOS Update Schedule:</label>&nbsp;&nbsp;<?=$entity->firmwareActivationDate?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark mr-3" onclick="saveFirmwareUpdate()">Submit</button>
                    <button id="cancel_modal" type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div id="updateBleFirmware" class="modal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Update BLE Firmware</h4>
                </div>
                <div class="modal-body form-group">
                    <div id="edit-ble-firmware-error"></div>
                    <label>BLE Update Pending</label>
                    <select id="ble_firmware_update_id" name="ble_firmware_update_id">
                        <option value="1" selected="selected">Yes</option>
                        <option value="0">No</option>
                    </select>

                    <label class="mt-3">BLE Update Schedule:</label>&nbsp;&nbsp;<?=$entity->bleFirmwareActivationDate?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark mr-3" onclick="saveBleFirmwareUpdate()">Submit</button>
                    <button id="cancel_modal" type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div id="updateWifiSetting" class="modal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Update Wi-Fi Setting</h4>
                </div>
                <div class="modal-body form-group">
                    <div id="edit-wifisetting-error"></div>
                    <label>Wi-Fi Update Pending</label>
                    <select id="wifi_setting_update_id" name="wifi_setting_update_id">
                        <option value="1" selected="selected">Yes</option>
                        <option value="0">No</option>
                    </select>

                    <label class="mt-3">Wi-Fi Update Schedule:</label>&nbsp;&nbsp;<?=$entity->wifiActivationDate?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark mr-3" onclick="saveWifiSettingUpdate()">Submit</button>
                    <button id="cancel_modal" type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div id="updateConfiguration" class="modal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Update Scan Parameters</h4>
                </div>
                <div class="modal-body form-group">
                    <div id="edit-configuration-error"></div>
                    <label>Scan Parameters Update Pending</label>
                    <select id="configuration_update_id" name="configuration_update_id">
                        <option value="1" selected="selected">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark mr-3" onclick="saveConfigurationUpdate()">Submit</button>
                    <button id="cancel_modal" type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div id="updateHardwareConfiguration" class="modal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Update Hardware Configuration</h4>
                </div>
                <div class="modal-body form-group">
                    <div id="edit-hardware-configuration-error"></div>
                    <label>Hardware Configuration Update Pending</label>
                    <select id="hardware_configuration_update_id" name="hardware_configuration_update_id">
                        <option value="1" selected="selected">Yes</option>
                        <option value="0">No</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark mr-3" onclick="saveHardwareConfigurationUpdate()">Submit</button>
                    <button id="cancel_modal" type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
<?php
}
include 'footer.php';
?>
<script>
$(document).ready( function() {
    setHardwareConfiguration('dispenserModelId', 'hardwareConfigurationId', 'organizationId');
    $('#submit').on('click', function(e) {
        e.preventDefault();
        var formSubmitResult = validateForm(type+"Form");
        if (formSubmitResult === true) {
            var formData = $("#<?=$type?>Form").serializeArray();
            var url = window.location.href;
            $.ajax({
                url : url,
                type : 'post',
                dataType:'json',
                data : formData,
                success : function( response ) {
                    if (response.code == 0) {
                        window.location.assign("<?=BASE_ADMIN.$this->getModel()?>");
                    } else {
                        $("#formMessage").html(response.message);
                    }
                },
            });
        }
    });
});

function saveFirmwareUpdate() {
    let firmwareUpdate = $('#firmware_update_id').val();
    if (firmwareUpdate == 1) {
        $('#updateFirmware').modal('hide');
    } else {
        var formData = {'firmwareUpdateId':null, 'firmwareActivationDate': null, 'updateCancellation': 1, 'Save':'Save'};
        var url = window.location.href;

        $.ajax({
            url: url,
            type: 'post',
            dataType: 'json',
            data: formData,
            success: function(response) {
                let message = response.message;
                if (response.code == 0) {
                    $('#updateFirmware').modal('hide');
                    window.location = window.location.href;
                } else {
                    $("#edit-firmware-error").css('color', '#dc3545');
                    $("#edit-firmware-error").html(message);
                }
            }
        });
    }
}

function saveBleFirmwareUpdate() {
    let firmwareUpdate = $('#ble_firmware_update_id').val();
    if (firmwareUpdate == 1) {
        $('#updateBleFirmware').modal('hide');
    } else {
        var formData = {'bleFirmwareUpdateId':null, 'bleFirmwareActivationDate': null, 'updateCancellation': 1, 'Save':'Save'};
        var url = window.location.href;

        $.ajax({
            url: url,
            type: 'post',
            dataType: 'json',
            data: formData,
            success: function(response) {
                let message = response.message;
                if (response.code == 0) {
                    $('#updateBleFirmware').modal('hide');
                    window.location = window.location.href;
                } else {
                    $("#edit-ble-firmware-error").css('color', '#dc3545');
                    $("#edit-ble-firmware-error").html(message);
                }
            }
        });
    }
}

function saveWifiSettingUpdate() {
    let firmwareUpdate = $('#wifi_setting_update_id').val();
    if (firmwareUpdate == 1) {
        $('#updateWifiSetting').modal('hide');
    } else {
        var formData = {'wifiSettingUpdateId':null, 'wifiActivationDate': null, 'updateCancellation': 1, 'Save':'Save'};
        var url = "<?=BASE_ADMIN?>DispenserDetail/<?=(!empty($dispenserDetailEntity->id)?$dispenserDetailEntity->id:-1)?>/PUT";

        $.ajax({
            url: url,
            type: 'post',
            dataType: 'json',
            data: formData,
            success: function(response) {
                let message = response.message;
                if (response.code == 0) {
                    $('#updateWifiSetting').modal('hide');
                    window.location = window.location.href;
                } else {
                    $("#edit-wifisetting-error").css('color', '#dc3545');
                    $("#edit-wifisetting-error").html(message);
                }
            }
        });
    }
}

function saveConfigurationUpdate() {
    let configurationUpdate = $('#configuration_update_id').val();
    if (configurationUpdate == 1) {
        $('#updateConfiguration').modal('hide');
    } else {
        var formData = {'configurationUpdateId':null, 'updateCancellation': 1, 'Save':'Save'};
        var url = window.location.href;

        $.ajax({
            url: url,
            type: 'post',
            dataType: 'json',
            data: formData,
            success: function(response) {
                let message = response.message;
                if (response.code == 0) {
                    $('#updateConfiguration').modal('hide');
                    window.location = window.location.href;
                } else {
                    $("#edit-configuration-error").css('color', '#dc3545');
                    $("#edit-configuration-error").html(message);
                }
            }
        });
    }
}
function saveHardwareConfigurationUpdate() {
    let hardwareConfigurationUpdate = $('#hardware_configuration_update_id').val();
    if (hardwareConfigurationUpdate == 1) {
        $('#updateHardwareConfiguration').modal('hide');
    } else {
        var formData = {'hardwareConfigurationUpdateId':null, 'updateCancellation': 1, 'Save':'Save'};
        var url = "<?=BASE_ADMIN?>DispenserDetail/<?=(!empty($dispenserDetailEntity->id)?$dispenserDetailEntity->id:-1)?>/PUT";

        $.ajax({
            url: url,
            type: 'post',
            dataType: 'json',
            data: formData,
            success: function(response) {
                let message = response.message;
                if (response.code == 0) {
                    $('#updateHardwareConfiguration').modal('hide');
                    window.location = window.location.href;
                } else {
                    $("#edit-hardware-configuration-error").css('color', '#dc3545');
                    $("#edit-hardware-configuration-error").html(message);
                }
            }
        });
    }
}
function updateModal(id) {
    $('#'+id).modal('show');
}
</script>
