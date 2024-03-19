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
                                }
                                if ($key == 'type') {
                                    echo '<div style="border: 1px solid #ced4da; border-radius: .25rem; padding: 1rem 1rem 0; margin-bottom: 1rem;">';
                                }
                                ?>
                                <div class="form-group <?=($column['Style']==CHECKBOX)?'d-flex':''?>">
                                    <?=RenderUtil::getColumnComponent($key, $column, $entity, $prefilled)?>
                                </div>
                            <?php
                                if ($key == 'sleepTrigger') {
                                    echo '</div>';
                                }
                            }
                            ?>
                            <button type="submit" id="submit" value="submit" class="btn btn-dark" name="submit">Submit</button>
                            <button type="reset" id="reset" class="btn btn-secondary">Reset</button>
                            <a class="btn btn-secondary" href="<?=BASE_ADMIN.$type?>">Cancel</a><hr>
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
$(document).ready( function() {
    if ($('#type').val() == 'Persistent') {
        $('#inactivityTimeout').prop('readonly', true);
    }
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
</script>
