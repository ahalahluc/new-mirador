<?php
include_once ADMIN_UTIL.'RenderUtil.php';
include_once VIEW."validation.php";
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
    $validation = new Validation();
    $visibleCheck = 'visibleInCreate';
    if ($id > 0) {
        $visibleCheck = 'visibleInEdit';
    }
?>
    <div class="content-wrapper bg-color-light-teal float-right dataTableContent" style="min-height: 489px;">
        <section class="content pt-4">
            <div class="container-fluid">
                <div class="card container">
                    <div class="card-body login-card-body">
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
                                </div>
                            <?php } ?>
                            <button type="submit" id="submit" value="submit" class="btn btn-dark" name="submit">Submit</button>
                            <button type="reset" id="reset" class="btn btn-secondary">Reset</button>
                            <a class="btn btn-secondary" href="<?=BASE_ADMIN.$type?>">Cancel</a>
                            <?php if (!empty($entity->id) && $entity->id>0) {
                                echo '<a class="btn btn-secondary float-right" onclick="passwordChangePopup()">Change Password</a>';
                            } ?>
                            <hr>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div id="passwordChangeModal" class="modal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Change Password</h4>
                </div>
                <div class="modal-body form-group">
                    <div id="edit-password-error"></div>
                    <label>Password</label>
                    <div class="input-group">
                        <input class="form-control w-75" type="password" name="password" id="password" >
                        <div class="input-group-append">
                            <div class="input-group-text" onclick="showPassword('password', 'passwordIcon')">
                                <span id="passwordIcon" class="cursorPointer fas fa-eye"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark mr-3" onclick="saveWifiPassword()">Submit</button>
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
    $('#submit').on('click', function(e) {
        e.preventDefault();
        var formSubmitResult = validateForm(type+"Form");
        if (formSubmitResult === true) {
            var formData = $("#<?=$type?>Form").serializeArray();
            console.log(formData);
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

function passwordChangePopup() {
    $("#edit-password-error").css('color', '');
    $("#edit-password-error").html('');
    $('#password').removeClass("is-invalid");
    $('#passwordChangeModal').modal('show');
}

function saveWifiPassword() {
    console.log("saveWifiPassword: "+$('#password').val());
    let error = false;
    let password = $.trim($('#password').val());
    $('#password').removeClass("is-invalid");
    $("#edit-password-error").css('color', '');
    $("#edit-password-error").html('');

    if (!validateEmpty(password)) {
        error = true;
        $('#password').addClass("is-invalid");
    }

    if (!error) {
        var formData = {'password':password};
        console.log(formData);
        var url = "<?=BASE_ADMIN?>WifiSetting/<?=$id?>/SavePassword";
        console.log(url);

        $.ajax({
            url: url,
            type: 'post',
            dataType: 'json',
            data: formData,
            success: function(response) {
                console.log(response);
                let message = response.message;
                if (response.code == 0) {
                    $('#password').val('');
                    $("#formMessage").addClass('valid-feedback');
                    $("#formMessage").removeClass('invalid-feedback');
                    $("#formMessage").html(message);
                    $('#passwordChangeModal').modal('toggle');
                } else {
                    $("#edit-password-error").css('color', '#dc3545');
                    $("#edit-password-error").html(message);
                }
            }
        });
    }
}
</script>
