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
                            <input type="hidden" id="recordId" name="recordId" value="<?=$id?>">
                            <?php
                            foreach($columns as $key=>$column) {
                                if(isset($column[$visibleCheck]) && $column[$visibleCheck] == false) {
                                    continue;
                                }
                                if ($key == 'organizationId') {
                                    echo '<div id="organizationDepartmentSelection" class="form-group">';
                                    echo RenderUtil::getUserOrganizationDepartmentHtml($otherData, $column);
                                    echo '</div>';
                                    echo '<div id="organizationDepartmentSelection" class="form-group">';
                                    //echo '<a type="button" class="btn btn-dark" onclick="addOrganizationDepartmentSection()"><i class="fas fa-plus"></i> ADD</a>';
                                    echo '</div>';
                                } else if ($key == 'tagId') {
                                    echo '<div class="form-group">';
                                    $tagEntity = new StdClass();
                                    $tagEntity->tagId = (!empty($otherData['tagId'])?$otherData['tagId']:"");
                                    $column['sql'] .= ' union select `id` as value, `name` as name from tag where user_id='.$id.' and is_active=1';
                                    echo RenderUtil::getColumnComponent($key, $column, $tagEntity, $prefilled);
                                    echo '</div>';
                                } else { ?>
                                    <div class="form-group">
                                        <?=RenderUtil::getColumnComponent($key, $column, $entity, $prefilled)?>
                                    </div>
                                <?php } ?>
                            <?php } ?>
                            <button type="submit" id="submit" value="submit" class="btn btn-dark" name="submit">Submit</button>
                            <button type="reset" id="reset" class="btn btn-secondary">Reset</button>
                            <a class="btn btn-secondary" href="<?=BASE_ADMIN.$type?>">Cancel</a>
                            <?php if ($id < 0) { ?>
                                <div class="btn pr-0 float-right">
                                    <input type="checkbox" id="sendEmail" name="sendEmail" value="yes">
                                    <label>Send Welcome Email</label>
                                </div>
                            <?php } ?>
                            <hr>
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
var orgDeptCount = 1;
$(document).ready( function() {
    setTag('organizationId0', 'tagId', 'recordId');
    let setUserRoleId = '<?=(!empty($setUserRoleId)?$setUserRoleId:"")?>';
    if (setUserRoleId) {
        $('#roleId').val(setUserRoleId);
        $('#roleId').trigger('change');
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

function addOrganizationDepartmentSection() {
    var $div = $('div[id^="orgDeptSection"]:last');
    var counter = parseInt($div.prop("id").match(/\d+/g), 10)+1;
    let orgDeptSectionId = "orgDeptSection"+counter;
    let orgId = "organizationId"+counter;
    let deptId = "departmentId"+counter;

    let orgDeptSection = '<div class="row p-0 col-12 col-sm-12 mb-2" id="orgDeptSection'+counter+'">';
    orgDeptSection += '<div class="col-5 col-sm-5 mr-2"></div>';
    orgDeptSection += '<div class="col-5 col-sm-5 mr-2">';
    orgDeptSection += '<select class="form-control searchableSelectClass required" id="'+deptId+'" name="departmentId[]">';
    orgDeptSection += '<option></option>';
    orgDeptSection += '</select></div>';
    orgDeptSection += '<button type="button" onclick="deleteOrganizationDepartmentSection('+counter+')" class="btn btn-tool"><i class="fas fa-times"></i></button></div>';
    $('#organizationDepartmentSelection').append(orgDeptSection);

    $('select#organizationId0').clone().attr('id', orgId).appendTo('#'+orgDeptSectionId+' div');
    $('#'+orgId).removeClass('select2-hidden-accessible');
    $('#'+orgId).removeAttr('data-select2-id');
    $('#'+orgId).attr('onchange', 'setDepartment("'+orgId+'", "'+deptId+'")');
    $('#'+orgId).find('option:selected').removeAttr('selected data-select2-id');

    $('#'+orgId).select2({
        placeholder: "Select Organization",
        allowClear: true
    });
    $('#'+deptId).select2({
        placeholder: "Select Department",
        allowClear: true
    });
}

function deleteOrganizationDepartmentSection(counter) {
    $('#orgDeptSection'+counter).remove();
}
</script>
