var alphaNumerals = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

function validateEmail(str) {
    var emailChars = alphaNumerals+'@.+-_~';
    str = str.toLowerCase();
    str = str.trim();

    if(str.length < 5) { //no email can be less than five characters long
        return false;
    }

    //if the @ and a . are consecutive, it is invalid
    if(str.indexOf('@.') !== -1) {
        return false;
    }
    //if it contains a comma, semicolon, or space, it is invalid
    if(str.indexOf(',') !== -1) {
        return false;
    }
    if(str.indexOf(';') !== -1) {
        return false;
    }
    if(str.indexOf(' ') !== -1) {
        return false;
    }

    //check for ..
    if(str.indexOf('..') !== -1) {
        return false;
    }

    for(var i=0; i<str.length; i++) {
        var ch = str.substring(i, i+1);
        if(emailChars.indexOf(ch) === -1) {
            return false;
        }
    }
    //if it doesn't have exactly 1 @ it is invalid
    var tmp = str.replace(/@/g, '');
    if(tmp.length !== str.length-1) {
        return false;
    }
    //if it ends in . it is invalid
    var ch = str.substring(str.length-1,str.length);
    if(ch == '.') {
        return false;
    }
    //if it doesn't have at least 1 . after the @ it is invalid
    var tmp = str.substring(str.indexOf('@'))
    var foundDot = tmp.includes('.');
    if(foundDot === false) {
        return false;
    }
    //if email have more that 3 . after @ it is invalid
    if(charCount(tmp,'\\.') > 3) {
        return false
    }

    //anything else to check, add here

    //check for restricted characters
    var validEmailRegexParam = /^[_a-zA-Z0-9-+]+(\.[_+a-zA-Z0-9-+]+)*@+([^\.^\-@$][a-zA-Z0-9+-]*)+([^\.{2,}$]\.[a-zA-Z0-9\-]+)*(\.[a-zA-Z]{2,4})$/
    var validEmailRegex = new RegExp(validEmailRegexParam);
    if(validEmailRegex.test(str) == false)
        return false;

    return true;
}

function charCount(str, letter) {
    if(typeof(str) !== 'undefined') {
        return ( str.match( RegExp(letter,'g') ) || [] ).length;
    }
}

function validatePassword(str) {
    if (typeof(str) === 'undefined' || str == "") {
        return false;
    }

    var regName = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%^&*]).{8,16}$/;
    if (!regName.test(str)) {
        return false;
    }
    return true;
}

function comparePassword(password, cPassword) {
    if (typeof(password) === 'undefined' || password == "" || typeof(cPassword) === 'undefined' || cPassword == "") {
        return false;
    }

    if (password != cPassword) {
        return false;
    }
    return true;
}

function validateName(str) {
    if (typeof(str) === 'undefined' || str == "") {
        return false;
    }
    var regName = /^[a-zA-Z]([0-9a-zA-Z &!'./-]+)*$/;
    if (!regName.test(str)) {
        return false;
    }
    return true;
}

function validateFileName(str) {
    if (typeof(str) === 'undefined' || str == "") {
        return false;
    }
    var fileName = str.replace(/\\/g, '/');
    fileName = fileName.substring(fileName.lastIndexOf('/')+1, fileName.lastIndexOf('.'));
    var regName = /^([0-9a-zA-Z._-]+)*$/;
    if (!regName.test(fileName)) {
        return false;
    }
    return true;
}

function validatePhoneNumber(str) {
    if (typeof(str) === 'undefined' || str == "") {
        return false;
    }
    var regName = /^[2-9][0-9]{9}$/;
    if (!regName.test(str)) {
        return false;
    }
    return true;
}

function validateEmpty(str) {
    if (typeof(str) === 'undefined' || str == "") {
        return false;
    }
    return true;
}

function validateForm(formId) {
    var error = false;
    var formInput = $("#"+formId+" :input");
    var inputTypeArr = ["hidden", "submit", "reset"];
    var tableName = $('#tableName').val();
    $('#formMessage').html('');

    var errorMessage = "";
    formInput.each(function () {
        var inputId = $('#'+this.id);
        var inputVal = inputId.val();
        inputId.removeClass("is-invalid");
        if (this.type == 'select-one') {
            $('#select2-'+this.id+'-container').parent('.select2-selection').removeClass("is-invalid");
        }

        if(jQuery.inArray(this.type, inputTypeArr) == -1 && inputId.hasClass('required')) {
            if (!validateEmpty(inputVal)) {
                if (this.type == 'select-one') {
                    $('#select2-'+this.id+'-container').parent('.select2-selection').addClass("is-invalid");
                } else {
                    inputId.addClass("is-invalid");
                }
                error = true;
            }

            if(this.id == 'email' && (typeof(inputVal) === 'undefined' || inputVal == "" || !validateEmail(inputVal))) {
                inputId.addClass("is-invalid");
                errorMessage += "<br>Enter Valid Email Address";
                error = true;
            }

            if(this.type == 'password' && tableName == 'admin_user' && !validatePassword(inputVal)) {
                inputId.addClass("is-invalid");
                errorMessage += "<br>Password must be between 8 to 16 characters that include at least 1 lowercase character, 1 uppercase character, 1 number and special character in (!@#$%^&*)";
                error = true;
            }

            if((this.id == 'phone' || this.type == 'number') && !validatePhoneNumber(inputVal)) {
                inputId.addClass("is-invalid");
                errorMessage += "<br>Phone Number must include only numbers";
                error = true;
            }

            if (this.type == 'file' && !validateFileName(inputVal)) {
                inputId.addClass("is-invalid");
                errorMessage += "<br>File name should not contain any characters other than alphabets(a-z, A-Z), numbers(0-9), hyphen(-), underscore(_) and full stop(.)";
                error = true;
            }
        }

        if (formId == 'UserForm' && this.id == 'email') {
            if (typeof(inputVal) !== 'undefined' && inputVal != "" && !validateEmail(inputVal)) {
                inputId.addClass("is-invalid");
                errorMessage += "<br>Enter Valid Email Address";
                error = true;
            }
        }
    });
    if (error) {
        $('#formMessage').html('Please correct errors and submit the form.'+errorMessage);
        return false;
    }

    var dropdowns = $("#"+formId+" select");
    dropdowns.each(function() {
        if ($(this).prop('disabled')) {
            $('#'+this.id).prop('disabled', false);
        }
    });
    return true;
}
