<?php
include_once ADMIN_UTIL.'RenderUtil.php';
include_once VIEW."validation.php";

if ($this->ajax != true) {
    include 'header.php';
}

if (!isset($prefilled) || empty($prefilled)) {
    $prefilled = null;
}

if (isset($errorMessage) && !empty($errorMessage)) {
    echo $errorMessage;
} else {
    $validation = new Validation();
?>
    <div class="content-wrapper bg-color-light-teal float-right dataTableContent " style="min-height: 588px;">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-12">
                        <h1 class="m-0 color-dark-grey">Change Password</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="card container col-12 col-sm-12 col-md-8 col-lg-7 col-xl-6 p-0">
                    <div class="card-body login-card-body">
                        <form method="post" id="changePassword" action="<?=BASE_ADMIN?>User/<?=$_SESSION['user']->id?>/SavePassword" onsubmit="return validateChangePasswordForm()" >
                            <div id="edit-error" class="d-block"></div>
                            <span id="cpasswordErr" class="invalid-feedback d-block"></span>
                            <div class="input-group mb-3">
                                <label class="col-4 col-sm-4 col-md-4 col-lg-4">Old Password</label>
                                <input name="cpassword" id="cpassword" type="password" class="form-control" placeholder="Old Password" value="<?=(isset($_POST['oldpassword']))?$_POST['oldpassword'] : ''?>" maxlength="20" >
                                <div class="input-group-append">
                                    <div class="input-group-text" onclick="showPassword('cpassword', 'cpasswordIcon')">
                                        <span id="cpasswordIcon" class="cursorPointer fas fa-eye"></span>
                                    </div>
                                </div>
                            </div>
                            <span id="passwordErr" class="invalid-feedback d-block"></span>
                            <div class="input-group mb-3">
                                <label class="col-4 col-sm-4 col-md-4 col-lg-4">New Password</label>
                                <input name="password" id="password" type="password" class="form-control" placeholder="New Password" value="<?=(isset($_POST['newpassword']))?$_POST['newpassword'] : ''?>" maxlength="20" >
                                <div class="input-group-append">
                                    <div class="input-group-text" onclick="showPassword('password', 'passwordIcon')">
                                        <span id="passwordIcon" class="cursorPointer fas fa-eye"></span>
                                    </div>
                                </div>
                            </div>
                            <span id="cfpasswordErr" class="invalid-feedback d-block"></span>
                            <div class="input-group mb-3">
                                <label class="col-4 col-sm-4 col-md-4 col-lg-4">Confirm Password</label>
                                <input name="cfpassword" id="cfpassword" type="password" class="form-control" placeholder="Confirm Password" value="<?=(isset($_POST['newconfirmpassword']))?$_POST['newconfirmpassword'] : ''?>" maxlength="20" >
                                <div class="input-group-append">
                                    <div class="input-group-text" onclick="showPassword('cfpassword', 'cfpasswordIcon')">
                                        <span id="cfpasswordIcon" class="cursorPointer fas fa-eye"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 col-12 justify-content-center d-flex">
                                    <button id="submit" name="submit" type="submit" class="btn bg-color-blue color-white btn-block w-50">Change Password</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
<?php
}
include 'footer.php';
?>

<script>
$(document).ready(function() {
    $('#submit').on('click', function(e) {
        e.preventDefault();

        let error = false;
        let cpassword = $.trim($('#cpassword').val());
        let password = $.trim($('#password').val());
        let cfpassword = $.trim($('#cfpassword').val());

        let cpasswordErr = $("#cpasswordErr");
        let passwordErr = $("#passwordErr");
        let cfpasswordErr = $("#cfpasswordErr");
        cpasswordErr.text('');
        passwordErr.text('');
        cfpasswordErr.text('');
        $("#edit-error").text('');

        if (!validateEmpty(cpassword)) {
            error = true;
            cpasswordErr.text('<?=$validation->getSiteMessage("errorPassword")?>');
        }
        if (!validatePassword(password)) {
            error = true;
            passwordErr.text('<?=$validation->getSiteMessage("errorPassword")?>');
        }
        if (!validatePassword(cfpassword)) {
            error = true;
            cfpasswordErr.text('<?=$validation->getSiteMessage("errorPassword")?>');
        }
        if (!error) {
            if (!comparePassword(password, cfpassword)) {
                error = true;
                cfpasswordErr.text('<?=$validation->getSiteMessage("errorConfirmPassword")?>');
            }
        }

        if (!error) {
            var formData = $("#changePassword").serializeArray();
            console.log(formData);
            var url = "<?=BASE_ADMIN?>User/<?=$_SESSION['user']->id?>/SavePassword";
            console.log(url);

            $.ajax({
                url: url,
                type: 'post',
                dataType: 'json',
                data: formData,
                success: function(response) {
                    console.log(response.message);
                    let message = response.message;
                    if (response.code == 0) {
                        $("#edit-error").removeClass("invalid-feedback");
                        $("#edit-error").addClass("valid-feedback");
                        $("#edit-error").html(message);
                        $('#changePassword').trigger("reset");
                    } else {
                        if ($.isArray(message)) {
                            if ('cpasswordErr' in message) {
                                cpasswordErr.text(message['cpasswordErr']);
                            }
                            if ('passwordErr' in message) {
                                passwordErr.text(message['passwordErr']);
                            }
                            if ('cfpasswordErr' in message) {
                                cfpasswordErr.text(message['cfpasswordErr']);
                            }
                        } else {
                            $("#edit-error").removeClass("valid-feedback");
                            $("#edit-error").addClass("invalid-feedback");
                            $("#edit-error").html(message);
                        }
                    }
                }
            });
        }
    });
});
</script>
