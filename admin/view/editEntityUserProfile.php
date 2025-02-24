<?php
include_once ADMIN_UTIL.'RenderUtil.php';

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
    <div>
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
                                <div class="form-group <?=($column['Style']==CHECKBOX)?'d-flex':''?>">
                                    <?=RenderUtil::getColumnComponent($key, $column, $entity, $prefilled)?>
                                    <?=($key == "email")?'<span style="font-size: 0.7rem; font-style: italic;">*Contact Organization Administrator for email address changes</span>':'';?>
                                </div>
                            <?php } ?>
                            <?php if (isset($_SESSION['userRoleId']) && $_SESSION['userRoleId'] != 6) { ?>
                                <div class="form-group row mx-0">
                                    <div class="col-6 p-0">
                                        <label>Notification Emails:</label>
                                    </div>
                                    <div class="col-6 p-0">
                                        <div><input type="checkbox" name="offlineDispenserNotification" id="offlineDispenserNotification" value="1" class="mr-2" <?=($entity->offlineDispenserNotification)?'checked':''?> />Offline Dispensers</div>
                                        <div><input type="checkbox" name="liquidBatteryNotification" id="liquidBatteryNotification" value="1" class="mr-2" <?=($entity->liquidBatteryNotification)?'checked':''?> />Liquid & Battery Alerts</div>
                                        <?php if (in_array('Tagged Hygiene Event Identification', $_SESSION['moduleAccess'])) { ?>
                                            <div><input type="checkbox" name="tagExpiryNotification" id="tagExpiryNotification" value="1" class="mr-2" <?=($entity->tagExpiryNotification)?'checked':''?> />Tag Expiry</div>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } ?>
                            <button type="submit" id="submit" value="submit" class="btn btn-dark" name="submit">Submit</button>
                            <button type="reset" id="reset" class="btn btn-secondary">Reset</button>
                            <a class="btn btn-secondary" data-dismiss="modal">Cancel</a><hr>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
<?php } ?>
<script>
$(document).ready( function() {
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
                        sessionStorage.removeItem("refreshPageLength");
                        window.location = url;
                    } else {
                        $("#formMessage").html(response.message);
                    }
                },
            });
        }
    });
});
</script>
