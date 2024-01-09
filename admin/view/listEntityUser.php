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
    <div class="content-wrapper bg-color-light-teal float-right dataTableContent" style="min-height: 489px;">
        <section class="content pt-4">
            <div class="container-fluid">
                <div style="width: 85%; margin: 0 auto; display: table;">
                    <div class="card container float-left" style="box-shadow: none; width: 65%;">
                        <div class="card-body login-card-body">
                            <?php
                            foreach($columns as $key=>$column) {
                                if(isset($column['visibleInDetail']) && $column['visibleInDetail']==false) {
                                    continue;
                                } ?>
                                <div class="form-group">
                                    <label><?=RenderUtil::getColumnName($column)?>:&nbsp;&nbsp;</label><?=(property_exists($entity, $key)?$entity->$key:(!empty($otherData[$key])?$otherData[$key]:''))?>
                                </div>
                                <hr>
                            <?php } ?>
                            <?php if ($editPermission) { ?>
                                <a href="<?=BASE_ADMIN.$type?>/<?=$id?>/PUT" class="mr-2" style="color:#343a40">
                                    <i class="fa fa-pencil fa-fw" style="font-size: 1.4rem"></i>
                                </a>
                            <?php } ?>
                            <?php if ($deletePermission) { ?>
                                <a class="mr-2 float-right" role="button" style="color:#343a40" onclick="deleteRecord(<?=$id?>)">
                                    <i class="fa fa-trash" style="font-size: 1.4rem"></i>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="card container float-left" style="margin: 5% 0 0 2%; width: 33%; box-shadow: none;">
                        <div class="card-body login-card-body">
                            <h5 class="m-0" style="text-align: center;">Related Records</h5>
                            <hr style="background-color: #666;">
                            <div class="form-group">
                                <a class="ahref" href="<?=BASE_ADMIN.'Sanitizations?ref=relatedReport&userId='.$id?>" >Sanitization Report</a>
                            </div>
                            <hr>
                            <div class="form-group">
                                <a class="ahref" href="<?=BASE_ADMIN.'MissedOpportunities?ref=relatedReport&userId='.$id?>" >Missed Opportunities Report</a>
                            </div>
                            <hr>
                            <div class="form-group">
                                <a class="ahref" href="<?=BASE_ADMIN.'UserSnapshot?ref=relatedReport&userId='.$id?>" >User Snapshot</a>
                            </div>
                            <hr>
                            <div class="form-group">
                                <label>Last Dispenser Used:&nbsp;&nbsp;</label><?=(!empty($lastDispenserUsed)?$lastDispenserUsed['name']." | ".$lastDispenserUsed['sanitized_at']:"");?>
                            </div>
                            <hr>
                            <div class="form-group">
                                <label>Last Login:&nbsp;&nbsp;</label><?=(!empty($entity->lastLogin)?$entity->lastLogin:"");?>
                            </div>
                            <hr/>
                            <div class="form-group">
                                <label>Last Dispense Event:&nbsp;&nbsp;</label><?=(!empty($lastDispenseEvent['sanitized_at'])?$lastDispenseEvent['sanitized_at']:'');?>
                            </div>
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
