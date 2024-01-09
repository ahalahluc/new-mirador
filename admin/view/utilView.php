<?php
include 'header.php';
$role = $_SESSION['role'];
?>
<div class="box">
    <div class="box-body">
        <div id="records_wrapper" class="dataTables_wrapper form-inline dt-bootstrap">
        <?php if ($role == "SUPERUSER" || $role == "ADMIN" || $role == "APPUSER") { ?>
            <div class="row">
                <div class="col-sm-6"></div>
                <div class="col-sm-6"></div>
                <div class="row">
                    <div class="col-sm-12">
                        <a href="<?=BASE_ADMIN.$type?>/test1">Test1</a>
                    </div>
                </div>
            </div>
        <?php } if($role == "SUPERUSER" || $role == "ADMIN") { ?>
            <div class="row">
                <div class="col-sm-6"></div>
                <div class="col-sm-6"></div>
                <div class="row">
                    <div class="col-sm-12">
                        <a href="<?=BASE_ADMIN.$type?>/test2">Test2</a>
                    </div>
                </div>
            </div>
        <?php } ?>
        </div>
    </div>
</div>
<?php
include 'footer.php';
?>
