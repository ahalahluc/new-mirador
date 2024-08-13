<?php include 'header.php'; ?>

<div class="content-wrapper bg-color float-right w-100">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-12">
                    <h1 class="m-0 color-dark-grey"><?=$topOptions['name']?></h1>
                </div>
            </div>
        </div>
    </section>
    <div style="width: 60%; margin: 0 auto;">
        <section class="content">
            <div class="container-fluid">
                <div class="row mb-3 mx-0 report-header rounded-edges" style="padding: .75rem 1.25rem;">
                    <div style="display: ruby;">
                        <a id="notificationShortIcon" class="fa-arrow-up-short-wide cursorPointer" onclick="changeNotificationShort()"></a>
                    </div>
                    <div class="d-flex form-inline" style="margin-left: auto; margin-right: 0;">
                        <input type="hidden" id="notificationShort" name="notificationShort" value="ASC" />
                        <div class="float-left mr-3" style="width: 250px;">
                            <select id="notificationType" name="notificationType" onchange="refreshNotification();" placeholdername="Show Only">
                                <option></option>
                                <option value="OfflineAlerts">Offline Alerts</option>
                                <option value="LiquidAlerts">Liquid Alerts</option>
                                <option value="BatteryAlerts">Battery Alerts</option>
                                <option value="TagAlerts">Tag Alerts</option>
                            </select>
                        </div>
                        <?php if (!in_array($_SESSION['role'], BaseController::$ADMIN_ROLES) && isset($_SESSION['emailNotificationUnRead']) && $_SESSION['emailNotificationUnRead']>0) {
                            echo '<button value="Mark all as read" id="readAllNotification" name="readAllNotification" class="btn btn-dark" type="button" onclick="readNotications()">Mark all as read</button>';
                        } ?>
                    </div>
                </div>
            </div>
        </section>

        <div id="noEmailNotifications" class="text-center" style="display: none;">There are no notifications!</div>
        <div id="emailNotifications" style="display: none;">
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="timeline">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
<script>
$(document).ready(function() {
    refreshNotification();
});
</script>
