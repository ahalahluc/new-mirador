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
                    <div class="login-logo" style="margin-top: 0.6rem;">
                        <img class="w-75" src="<?=IMAGEURL?>mirador_insights_logo.png" />
                    </div>
                    <p class="login-box-msg">Forgot Password</p>

                    <form method="post" id="forgotPassword" name="forgotPassword" class="mb-0" onsubmit="return validateForgotPassword()">
                        <span id="emailErr" class="<?=(!empty($class))?'valid-feedback':'invalid-feedback'?> d-block"><?=(!empty($emailErr))?$emailErr:''?></span>
                        <div class="<?=(!empty($class))?'d-none':'d-block'?>">
                            <div class="input-group mb-3">
                                <input name="email" id="email" type="email" class="form-control" placeholder="Email" value="<?=(isset($_POST['email']))?htmlspecialchars($_POST['email']) : ''?>">
                                <div class="input-group-append">
                                    <div class="input-group-text">
                                        <span class="fas fa-envelope"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row row-eq-height">
                                <div class="col-8">
                                    <div class="d-flex h-100 align-items-center">
                                        <a href="login">Back to login</a>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <input type="hidden" name="action" value="forgotPassword">
                                    <button type="submit" class="btn btn-dark btn-block">Submit</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php //include 'footer.php'; ?>
        <script type="text/javascript" src="<?=JS?>validation.js"></script>
        <script>
        function validateForgotPassword() {
            var emailErr = document.getElementById("emailErr");
            var email = document.getElementById("email").value.trim();
            emailErr.innerHTML = '';

            if (!validateEmail(email)) {
                emailErr.innerHTML = '<?=$validation->getSiteMessage("errorEmail")?>';
                return false;
            }
            return true;
        }
        </script>
    </body>
</html>
