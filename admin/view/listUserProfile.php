<?php
include_once ADMIN_UTIL.'RenderUtil.php';
include 'header.php';
?>

<link rel="stylesheet" href="<?=CSS?>croppie.css" />

<div class="content-wrapper bg-color float-right w-100" style="min-height: 489px;">
    <section class="content">
        <div class="container-fluid">
            <div class="pt-4">
                <div class="w-100 mb-3 d-flex" style="align-items: center;">
                    <div class="col-6">
                        <h1 class="m-0 color-dark-grey">Profile</h1>
                    </div>
                    <?php if ($id == $user->id) { ?>
                        <div class="col-6">
                            <a class="ahref" href="<?=BASE_ADMIN?>User/<?=$_SESSION['userId']?>/ChangePassword" style="float: right; font-size: 1.2rem;">Change Password</a>
                        </div>
                    <?php } ?>
                </div>

                <div class="profilepic">
                    <div id="profileImage" class="profilepic__image" style="<?=($id == $user->id)?'cursor: pointer;':''?>">
                        <?php if (!empty($entity->profileImage) && file_exists(PROFILE_IMAGES.$entity->profileImage)) {
                            echo '<img src="'.PROFILE_IMAGES_URL.$entity->profileImage.'?'.rand(1000, 9999).'" width="100%" height="100%">';
                        } else {
                            echo '<img src="'.PROFILE_IMAGES_URL.'default.png" width="100%" height="100%">';
                        } ?>
                    </div>
                    <?php if ($id == $user->id) { ?>
                        <div class="profilepic__content">
                            <span class="profilepic__icon"><i class="fa fa-camera mr-2" style="font-size: 1.5rem; cursor: pointer;" onclick="uploadImagePopup()"></i></span>
                            <span class="profilepic__text"><i class="fa fa-trash" style="font-size: 1.5rem; cursor: pointer;" onclick="removeProfileImage()"></i></span>
                        </div>
                    <?php } ?>
                </div>

                <div class="card w-75" style="margin: 0 auto;">
                    <div class="card-body">
                        <?php foreach($columns as $key=>$column) {
                            if(isset($column['visibleInDetail']) && $column['visibleInDetail']==false) {
                                continue;
                            } ?>
                            <div class="form-group">
                                <?php echo '<label>'.RenderUtil::getColumnName($column).':&nbsp;&nbsp;</label>'.(property_exists($entity, $key)?$entity->$key:(!empty($otherData[$key])?$otherData[$key]:'')); ?>
                            </div>
                            <hr>
                        <?php } ?>
                        <?php if (isset($_SESSION['userRoleId']) && $_SESSION['userRoleId'] != 6) { ?>
                            <div class="form-group">
                                <label>Notification Emails:&nbsp;&nbsp;</label>
                                <?php
                                $notificationEmails = array();
                                if (property_exists($entity, 'offlineDispenserNotification') && $entity->offlineDispenserNotification) { $notificationEmails[] = 'Offline Dispensers'; }
                                if (property_exists($entity, 'liquidBatteryNotification') && $entity->liquidBatteryNotification) { $notificationEmails[] = 'Liquid & Battery Alerts'; }
                                if (property_exists($entity, 'tagExpiryNotification') && $entity->tagExpiryNotification) { $notificationEmails[] = 'Tag Expiry'; }
                                if (!empty($notificationEmails)) {
                                    echo implode(", ", $notificationEmails);
                                } else {
                                    echo 'None';
                                }
                                ?>
                            </div>
                            <hr>
                        <?php }
                        if ($id == $user->id) { ?>
                            <div class="row m-0"><button type="button" id="editProfile" value="Edit" class="btn btn-dark" name="editProfile" onclick="editProfileModal()">Edit</button></div>
                        <?php } else { ?>
                            <div class="row m-0 align-items-center">
                                <button type="button" id="editProfileNoHover" value="Edit" class="btn btn-dark" name="editProfileNoHover" style="cursor: unset !important;">Edit</button>
                                <span class="ml-3 font-italic">*The Profile page is view-only when shadowing a user.</span>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div id="uploadimageModal" class="modal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Upload Image</h4>
            </div>
            <div class="modal-body">
                <div class="row" style="display: none;">
                    <div class="text-center">
                        <div id="image_view"></div>
                    </div>
                </div>
                <div id="selectImage" style="display: none;">
                    <label>Profile Image: (GIF, JPG, PNG)</label>
                    <input class="form-control w-75" type="file" name="profile_image" id="profile_image" accept="image/gif, image/jpeg, image/png" >
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success crop_image mr-3" style="display: none;" >Upload</button>
                <button id="cancel_image" type="button" class="btn btn-default" data-dismiss="modal" >Cancel</button>
            </div>
        </div>
    </div>
</div>

<div id="editProfileModal" class="modal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Profile</h4>
            </div>
            <div class="modal-body">
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

<script src="<?=JS?>croppie.js"></script>
<script>
$(document).ready(function() {
    $image_crop = $('#image_view').croppie({
        enableExif: true,
        viewport: {
            width:200,
            height:200,
            type:'circle'
        },
        boundary:{
            width:300,
            height:300
        }
    });
    $('#profile_image').on('change', function() {
        var reader = new FileReader();
        reader.onload = function (event) {
            $image_crop.croppie('bind', {
                url: event.target.result
            });
        }
        reader.readAsDataURL(this.files[0]);
        $('.modal-body .row').show();
        $('.modal-footer .crop_image').show();
        $('#selectImage').hide();
    });

    $('.crop_image').click(function(event) {
        $image_crop.croppie('result', {
            type: 'canvas',
            size: 'viewport'
        }).then(function(response) {
            let url = window.location.href;
            $.ajax({
                url: url,
                type: 'post',
                data: {'Save':'Save', 'profileImage': response},
                success: function(data) {
                    window.location = url;
                }
            });
        })
    });

    $('#cancel_image').click(function(event) {
        $('#profile_image').val('');
        $('.modal-body .row').hide();
        $('#selectImage').hide();
        $('.modal-footer .crop_image').hide();
    });
});

function uploadImagePopup() {
    $('#uploadimageModal').modal('show');
    $('#selectImage').show();
}

function removeProfileImage() {
    let url = window.location.href;
    let result = confirm("Are you sure? This action cannot be reversed.");
    if (result) {
        $.ajax({
            url: url,
            type: 'post',
            data: {'Save': 'Save', 'profileImage': ''},
            success: function(data) {
                window.location = url;
            }
        });
    }
}

function editProfileModal() {
    let url = window.location.href+'/PUT';
    $.ajax({
        url: url,
        type: 'post',
        data: {},
        success: function(data) {
            $('#editProfileModal .modal-body').html(data);
        }
    });
    $('#editProfileModal').modal('show');
}

function changeUserSettings() {
    let url = window.location.href;
    $.ajax({
        url: url,
        type: 'post',
        data: {'Save':'Save', 'entriesPerPage': $('#entriesPerPage').val()},
        success: function(data) {
            sessionStorage.removeItem("refreshPageLength");
            window.location = url;
        }
    });
}
</script>
