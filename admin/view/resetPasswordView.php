<html>
    <?php
    include 'htmlHeader.php';
    require_once("validation.php");
    $validation = new Validation();
    ?>
    <body class="login-page" style="min-height: 445.2px;">
        <div class="login-box">
            <div class="card">
                <div class="card-body login-card-body">
                    <div class="login-logo">
                        <img class="w-75" src="<?=IMAGEURL?>mirador_insights_logo.png" />
                    </div>
                    <p class="login-box-msg">Reset Password</p>

                    <form method="post" action="reset" onsubmit="return validationResetPass()" >
                        <span id="passwordErr" class="<?=(!empty($class))?'invalid-feedback':''?> d-block"><?=(!empty($passwordErr))?$passwordErr:''?></span>
                        <div class="<?=(!empty($class))?'d-none':'d-block'?>">
                            <div class="input-group mb-3">
                                <input name="password" id="password" type="password" class="form-control" placeholder="Password" value="<?=(isset($_POST['password']))?htmlspecialchars($_POST['password']) : ''?>" >
                                <div class="input-group-append">
                                    <div class="input-group-text" onclick="showPassword('password', 'passwordIcon')">
                                        <span id="passwordIcon" class="cursorPointer fas fa-eye"></span>
                                    </div>
                                </div>
                            </div>
                            <span id="cpasswordErr" class="invalid-feedback d-block"><?=(!empty($cpasswordErr))?$cpasswordErr:''?></span>
                            <div class="input-group mb-3">
                                <input name="cpassword" id="cpassword" type="password" class="form-control" placeholder="Confirm Password" value="<?=(isset($_POST['cpassword']))?htmlspecialchars($_POST['cpassword']) : ''?>">
                                <div class="input-group-append">
                                    <div class="input-group-text" onclick="showPassword('cpassword', 'cpasswordIcon')">
                                        <span id="cpasswordIcon" class="cursorPointer fas fa-eye"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 col-4"></div>
                                <div class="col-md-6 col-8">
                                    <input type="hidden" name="action" value="resetPassword">
                                    <input type="hidden" name="token" value="<?=$token?>">
                                    <button type="submit" class="btn btn-dark btn-block">Reset Password</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php include 'footer.php'; ?>

        <script>
        function validationResetPass() {
            var error = false;
            var passwordErr = document.getElementById("passwordErr");
            var cpasswordErr = document.getElementById("cpasswordErr");
            var password = document.getElementById("password").value.trim();
            var cpassword = document.getElementById("cpassword").value.trim();
            passwordErr.innerHTML = '';
            cpasswordErr.innerHTML = '';

            if (!validatePassword(password)) {
                error = true;
                passwordErr.innerHTML = '<?=$validation->getSiteMessage("errorPassword")?>';
            }
            if (!comparePassword(password, cpassword)) {
                error = true;
                cpasswordErr.innerHTML = '<?=$validation->getSiteMessage("errorConfirmPassword")?>';
            }

            if (error)
                return false;

            return true;
        }
        </script>
    </body>
</html>
