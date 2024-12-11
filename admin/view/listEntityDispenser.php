<?php
include_once ADMIN_UTIL.'RenderUtil.php';
include 'header.php';

if (!isset($columns) || empty($columns)) {
    $errorMessage = "Column list not found!";
} else if (!isset($entity) || empty($entity)) {
    $errorMessage = "No Data found to be displayed!";
}

if (isset($errorMessage) && !empty($errorMessage)) {
    echo $errorMessage;
} else { ?>
    <div class="content-wrapper bg-color float-right dataTableContent" style="min-height: 489px;">
        <section class="content">
            <div class="container-fluid">
                <div style="width: 85%; margin: 0 auto; display: table;">
                    <div class="card container float-left" style="width: 66%; box-shadow: none;">
                        <div class="card-body">
                            <?php foreach($columns as $key=>$column) {
                                if(isset($column['visibleInDetail']) && $column['visibleInDetail']==false) {
                                    continue;
                                }
                            ?>
                                <div class="form-group">
                                    <label><?=RenderUtil::getColumnName($column)?>:&nbsp;&nbsp;</label><?=(property_exists($entity, $key)?RenderUtil::getColumnValue($column['Style'], $entity->$key):"")?>
                                </div>
                                <hr>
                            <?php } ?>
                            <?php if ($editPermission) { ?>
                                <a href="<?=BASE_ADMIN.$type?>/<?=$id?>/PUT" class="mr-2 ahref">
                                    <i class="fa fa-pencil fa-fw" style="font-size: 1.4rem"></i>
                                </a>
                            <?php } ?>
                            <?php if ($deletePermission) { ?>
                                <a class="mr-2 ahref float-right" role="button" onclick="deleteRecord(<?=$id?>)">
                                    <i class="fa fa-trash" style="font-size: 1.4rem"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="card container float-left" style="width: 32%; margin: 5% 0 0 2%; box-shadow: none;">
                        <div class="card-body">
                            <h5 class="m-0" style="text-align: center;">Related Records</h5>
                            <hr style="background-color: #666;">
                            <?php if (in_array('Maintenance Monitoring', $_SESSION['moduleAccess'])) { ?>
                                <div class="form-group">
                                    <a href="<?=BASE_ADMIN?>BatteryHistory?ref=relatedReport&dispenserId=<?=$id?>">Dispenser Battery History</a>
                                </div>
                            <?php } ?>
                            <?php if (in_array('Untagged Hygiene Events', $_SESSION['moduleAccess'])) { ?>
                                <hr>
                                <div class="form-group">
                                    <a href="<?=BASE_ADMIN?>DispenserActivityHistory?ref=relatedReport&dispenserId=<?=$id?>&dateRange=Weekly">Weekly Sanitization Events</a>
                                </div>
                            <?php } ?>
                            <hr>
                            <div class="form-group">
                                <label>Last Liquid Refill:&nbsp;&nbsp;</label><?=(!empty($entity->lastLiquidRefillDate)?$entity->lastLiquidRefillDate:'');?>
                            </div>
                            <?php //if ((count($_SESSION['moduleAccess']) == 1 && !in_array('Maintenance Monitoring', $_SESSION['moduleAccess'])) || count($_SESSION['moduleAccess']) > 1) { ?>
                            <?php if (in_array('Untagged Hygiene Events', $_SESSION['moduleAccess'])) { ?>
                                <hr>
                                <div class="form-group">
                                    <label>Last Tagged User Event:&nbsp;&nbsp;</label><?=(!empty($getLastTaggedUserEvent['last_updated_at'])?$getLastTaggedUserEvent['last_updated_at']:'');?>
                                </div>
                                <hr>
                                <div class="form-group">
                                    <label>Last Sanitization Event:&nbsp;&nbsp;</label><?=(!empty($getLastDispenseEvent['sanitized_at'])?$getLastDispenseEvent['sanitized_at']:'');?>
                                </div>
                            <?php } ?>
                        </div>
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
function deleteRecord(id) {
    var url = '<?=BASE_ADMIN.$type?>/'+id+'/DELETE';
    $.ajax({
        url: url,
        type: 'post',
        dataType:'json',
        data: '',
        success : function( response ) {
            if (response.code == 0) {
                window.location.assign("<?=BASE_ADMIN.$this->getModel()?>");
            } else {
                $("#view-record-loader").addClass("hidden");
                $("#view-error").html(response.message);
                $("#view-error").removeClass("hidden");
            }
        }
    });
}
</script>
