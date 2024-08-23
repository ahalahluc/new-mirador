<html>
    <?php
    include 'htmlHeader.php';
    require_once("validation.php");
    $validation = new Validation();
    ?>
    <body class="login-page">
        <div class="login-box">
            <div class="card login-card-body">
                <div class="card-body">
                    <div class="login-logo" style="margin-top: 0.6rem;">
                        <img class="w-75" src="<?=IMAGEURL?>mirador_insights_logo.png" />
                    </div>
                    <p class="login-box-msg">Sign in</p>

                    <span id="errorMessage" class="<?=(!empty($class))?'valid-feedback':'invalid-feedback'?> d-block"><?=(!empty($errorMessage))?$errorMessage:''?></span>
                    <form method="post" id="loginForm" name="loginForm" class="mb-0" onsubmit="return validateLogin()" >
                        <input name="redirectURL" id="redirectURL" type="hidden" value="<?=(!empty($redirectURL))?$redirectURL:''?>" >
                        <span id="emailErr" class="invalid-feedback d-block"><?=(!empty($emailErr))?$emailErr:''?></span>
                        <div class="input-group mb-3">
                            <input name="email" id="email" type="email" class="form-control" placeholder="Email" value="<?=(isset($_POST['email']))?htmlspecialchars($_POST['email']) : ''?>" >
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-envelope"></span>
                                </div>
                            </div>
                        </div>
                        <span id="passwordErr" class="invalid-feedback d-block"><?(!empty($passwordErr))?$passwordErr:''?></span>
                        <div class="input-group mb-3">
                            <input name="password" id="password" type="password" class="form-control" placeholder="Password" value="<?=(isset($_POST['password']))?htmlspecialchars($_POST['password']) : ''?>">
                            <div class="input-group-append">
                                <div class="input-group-text" onclick="showPassword('password', 'passwordIcon')">
                                    <span id="passwordIcon" class="cursorPointer fas fa-eye"></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-8">
                                <p class="mb-1">
                                    <a href="<?=BASE_ADMIN?>forgotPassword">I forgot my password</a>
                                </p>
                            </div>
                            <div class="col-4">
                                <button type="submit" value="Login" id="login" name="login" class="btn btn-dark btn-block">Sign In</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="color-grey privacyLine">
            <a href="https://miradorhealth.com/privacy-statement-cookie-policy" class="color-grey" target="_blank">Privacy Statement &amp; Cookie Policy.</a>&nbsp;
            Please contact your company's Mirador Administrator for Terms and Conditions of Use.
        </div>

        <?php include 'footer.php'; ?>
        <script>
        function validateLogin() {
            var error = false;
            var emailErr = document.getElementById("emailErr");
            var passwordErr = document.getElementById("passwordErr");
            var email = document.getElementById("email").value.trim();
            var password = document.getElementById("password").value.trim();
            emailErr.innerHTML = '';
            passwordErr.innerHTML = '';

            if (!validateEmail(email)) {
                error = true;
                emailErr.innerHTML = '<?=$validation->getSiteMessage("errorEmail")?>';
            }
            if (!validateEmpty(password)) {
                error = true;
                passwordErr.innerHTML = '<?=$validation->getSiteMessage("errorPassword")?>';
            }

            if (error) {
                return false;
            }

            return true;
        }
        </script>
    </body>
</html>
