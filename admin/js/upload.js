function showUploadModal(type) {
    $("#upload-error").html("");
    $('#upload-error').removeClass("error-msg");
    $('#select2-uploadOrganizationId-container').parent('.select2-selection').removeClass("is-invalid");
    $('#uploadFile').removeClass("is-invalid");
    $('#uploadModal').modal('show');
}

function saveUpload() {
    var formSubmitResult = validateForm("uploadForm");
    if (formSubmitResult === true) {
        var formData = new FormData($("#uploadForm")[0]);
        var url = window.location.href;
        $.ajax({
            url : url,
            type : 'post',
            dataType:'json',
            data : formData,
            processData: false,
            contentType: false,
            success : function( response ) {
                if (response.code == 0) {
                    alert('Upload Completed!');
                    window.location.assign(window.location.href);
                } else {
                    $('#upload-error').addClass("error-msg");
                    $("#upload-error").html(response.message);
                }
            },
        });
    }
}
