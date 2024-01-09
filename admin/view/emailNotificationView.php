<?php
include_once UTIL.'dbUtil.php';
include_once ADMIN_UTIL.'RenderUtil.php';

$conn = DbUtil::connect();
include 'header.php';

$notificationRes = DbUtil::getSelectResult($conn, $sql);
$dateArr = array();
?>

<div class="content-wrapper bg-color-light-teal float-right w-100">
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
        <?php
        if ($notificationRes->num_rows == 0) {
            echo '<div class="text-center">There are no notifications!</div>';
        } else {
        ?>
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="timeline">
                                <?php
                                while ($notificationRec = $notificationRes->fetch_assoc()) {
                                    if (!in_array($notificationRec['date'], $dateArr)) { ?>
                                        <div class="time-label">
                                            <span class="bg-color-teal color-white"><?=$notificationRec['date'];?></span>
                                        </div>
                                <?php
                                    }
                                    array_push($dateArr, $notificationRec['date']);
                                ?>
                                <div>
                                    <?php if ($_SESSION['roleId'] > 3) {
                                        echo '<span id="notificationRead'.$notificationRec['id'].'" class="d-none">'.$notificationRec['is_read'].'</span>';
                                    } ?>
                                    <i class="fas fa-envelope bg-color-teal color-white"></i>
                                    <div class="timeline-item">
                                        <span class="time"><i class="fas fa-clock"></i>&nbsp;<?=date("H:i", strtotime($notificationRec['time']));?></span>
                                        <h3 class="timeline-header"><span class="color-blue"><?=$notificationRec['subject'];?></span></h3>
                                        <div class="timeline-body">
                                            <?php if (strlen($notificationRec['message']) > 150) {
                                                echo '<span id="dots'.$notificationRec['id'].'">'.$notificationRec['subject'].'</span>';
                                                echo '<span id="showCompleteMessage'.$notificationRec['id'].'" style="display: none;">'.$notificationRec['message'].'</span>';
                                            ?>
                                            </div>
                                            <div class="timeline-footer">
                                                <a id="readMoreBtn<?=$notificationRec['id']?>" class="btn btn-dark" onclick="showMessage(<?=$notificationRec['id']?>)">Read</a>
                                                <a id="readLessBtn<?=$notificationRec['id']?>" class="btn btn-dark" onclick="showMessage(<?=$notificationRec['id']?>)" style="display: none;">Hide</a>
                                            </div>
                                            <?php } else { echo $notificationRec['message']."</div>"; } ?>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <?php } ?>
    </div>
</div>
<?php include 'footer.php'; ?>
