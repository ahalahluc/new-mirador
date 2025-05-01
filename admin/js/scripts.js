function changeTheme(theme) {
    var d = new Date();
    d.setTime(d.getTime() + (365 * 24 * 60 * 60 * 1000));
    var expires = "expires=" + d.toUTCString();
    document.cookie = themeCookieName + "=" + theme + ";" + expires + ";path=/";
    location.reload();
}

function advSearch(searchTerm) {
    if (typeof searchTerm !== "undefined" && searchTerm && searchTerm.length > 2) {
        $.ajax({
            url: BASE_ADMIN+'Search/'+searchTerm,
            data: {},
            type: 'post',
            success: function(response) {
                var jsonResponse = JSON.parse(response);
                if (jsonResponse.success == 1) {
                    var jsonData = jsonResponse.data;
                    $('#related-search-result').html(jsonData);
                    $('#related-search-result').css('display', 'block');
                } else if (jsonResponse.success == 0) {
                    $('#related-search-result').html('');
                    $('#related-search-result').css('display', 'none');
                } else if (jsonResponse.success == -1) {
                    redirectPage(BASE_ADMIN);
                }
            }
        });
    } else {
        $('#related-search-result').css('display', 'none')
    }
}

function timeZoneAbbreviation() {
    var timeZoneOffect = "";
    var {1:tz} = new Date().toString().match(/\((.+)\)/);
    if (tz.includes(" ")) {
        timeZoneOffect = tz.split(" ").map(([first])=>first).join("");
    } else {
        timeZoneOffect = tz;
    }
    timeZoneOffect += ",";
    var offsetMinutes = new Date().getTimezoneOffset();
    timeZoneOffect += offsetMinutes;
    return timeZoneOffect;
}

function changeTimezone() {
    var newTimezone = $('#settimezone').val();
    redirectPage(BASE_ADMIN+'changeTimezone?timezone='+newTimezone);
}

function redirectPage(pageUrl) {
    if (pageUrl.indexOf('apiLog') !== -1) {
        window.open(pageUrl, '_blank');
    } else {
        window.location = pageUrl;
    }
}

function setDepartment(organizationField, departmentField) {
    let organizationId = 0;
    let departmentId = '';
    let selected = '';
    var options = '<option value="">Select Department</option>';

    if ($('#'+organizationField).length) {
        organizationId = $('#'+organizationField).val();
    }

    if ($('#'+departmentField).length) {
        departmentId = $('#'+departmentField).val();
    }
    $('#'+departmentField).empty();

    if (organizationId) {
        $.ajax({
            url: BASE_ADMIN+'Department/?ajax=true&organizationId='+organizationId+'&departmentId='+departmentId,
            data: {},
            type: 'post',
            success: function(response) {
                var jsonResponse = JSON.parse(response);
                if (jsonResponse.success == 1) {
                    var jsonData = jsonResponse.data;
                    jsonData = Object.entries(jsonData);
                    jsonData.sort((a, b) => a[0].localeCompare(b[0]));
                    jsonData = Object.fromEntries(jsonData);
                    for (var key in jsonData) {
                        selected = '';
                        if (jsonData[key] == departmentId) {
                            selected = 'selected';
                        }
                        options += '<option value="'+jsonData[key]+'" '+selected+'>'+key+'</option>';
                    }
                    $('#'+departmentField).append(options);
                } else if (jsonResponse.success == -1) {
                    redirectPage(BASE_ADMIN);
                }
            }
        });
        $('#'+departmentField).prop("disabled", false);
        if (departmentField == 'departmentId' && $('.dashboard-filter-suggestion').length) {
            $('.dashboard-filter-suggestion').css('display', 'none');
        } else if ($('.dropdown-suggestion').length) {
            $('.dropdown-suggestion').css('display', 'none');
        }
    } else {
        $('#'+departmentField).prop("disabled", true);
        if (departmentField == 'departmentId' && $('.dashboard-filter-suggestion').length) {
            $('.dashboard-filter-suggestion').css('display', 'block');
        } else if ($('.dropdown-suggestion').length) {
            $('.dropdown-suggestion').css('display', 'block');
        }
    }
}

function setDispenserGroup(organizationField, dispenserGroupField) {
    $('#'+dispenserGroupField).prop('disabled', true);
    let organizationId = 0;
    let dispenserGroupId = '';
    let selected = '';
    var options = '';

    if (type != 'UserEntryReport') {
        options = '<option value="">Select Group</option>';
    }

    if ($('#'+organizationField).length) {
        organizationId = $('#'+organizationField).val();
    }

    if ($('#'+dispenserGroupField).length) {
        dispenserGroupId = $('#'+dispenserGroupField).val();
    }
    $('#'+dispenserGroupField).empty();

    $.ajax({
        url: BASE_ADMIN+'DispenserGroup/?ajax=true&organizationId='+organizationId+'&dispenserGroupId='+dispenserGroupId,
        data: {},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.success == 1) {
                var jsonData = jsonResponse.data;
                jsonData = Object.entries(jsonData);
                jsonData.sort((a, b) => a[0].localeCompare(b[0]));
                jsonData = Object.fromEntries(jsonData);
                for (var key in jsonData) {
                    selected = '';
                    if (jsonData[key] == dispenserGroupId) {
                        selected = 'selected';
                    }
                    options += '<option value="'+jsonData[key]+'" '+selected+'>'+key+'</option>';
                }
                $('#'+dispenserGroupField).append(options);
                $('#'+dispenserGroupField).prop('disabled', false);
            } else if (jsonResponse.success == -1) {
                redirectPage(BASE_ADMIN);
            }
        }
    });
}

function setDispenser(organizationField, dispenserField) {
    let organizationId = 0;
    var dispenserOptions = '<option value="">Select Dispenser</option>';

    if ($('#'+organizationField).length) {
        organizationId = $('#'+organizationField).val();
    }

    $('#'+dispenserField).empty();

    $.ajax({
        url: BASE_ADMIN+'Dispenser/?ajax=true&organizationId='+organizationId,
        data: {},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.success == 1) {
                var jsonData = jsonResponse.data;
                jsonData = Object.entries(jsonData);
                jsonData.sort((a, b) => a[0].localeCompare(b[0]));
                jsonData = Object.fromEntries(jsonData);
                for (var key in jsonData) {
                    dispenserOptions += '<option value="'+jsonData[key]+'">'+key+'</option>';
                }
                $('#'+dispenserField).append(dispenserOptions);
            } else if (jsonResponse.success == -1) {
                redirectPage(BASE_ADMIN);
            }
        }
    });
}

function setDispenserAndUser(organizationField, dispenserField, userField) {
    let organizationId = 0;
    var dispenserOptions = '<option value="">Select Dispenser</option>';
    var userOptions = '<option value="">Select User</option>';

    if ($('#'+organizationField).length) {
        organizationId = $('#'+organizationField).val();
    }

    $('#'+dispenserField).empty();
    $('#'+userField).empty();

    $.ajax({
        url: BASE_ADMIN+'Dispenser/?ajax=true&organizationId='+organizationId,
        data: {},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.success == 1) {
                var jsonData = jsonResponse.data;
                jsonData = Object.entries(jsonData);
                jsonData.sort((a, b) => a[0].localeCompare(b[0]));
                jsonData = Object.fromEntries(jsonData);
                for (var key in jsonData) {
                    dispenserOptions += '<option value="'+jsonData[key]+'">'+key+'</option>';
                }
                $('#'+dispenserField).append(dispenserOptions);
            } else if (jsonResponse.success == -1) {
                redirectPage(BASE_ADMIN);
            }
        }
    });

    $.ajax({
        url: BASE_ADMIN+'User/?ajax=true&organizationId='+organizationId,
        data: {},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.success == 1) {
                var jsonData = jsonResponse.data;
                if (type == 'DispenserActivityHistory' || type == 'TagHistory') {
                    userOptions += '<option value="untagged">Unregistered Users</option>';
                }
                jsonData = Object.entries(jsonData);
                jsonData.sort((a, b) => a[0].localeCompare(b[0]));
                jsonData = Object.fromEntries(jsonData);
                for (var key in jsonData) {
                    userOptions += '<option value="'+jsonData[key]+'">'+key+'</option>';
                }
                $('#'+userField).append(userOptions);
            } else if (jsonResponse.success == -1) {
                redirectPage(BASE_ADMIN);
            }
        }
    });
}

function setUserDropdown(organizationField, userField) {
    let organizationId = 0;
    var userOptions = '<option value="">Select User</option>';

    if ($('#'+organizationField).length) {
        organizationId = $('#'+organizationField).val();
    }

    $('#'+userField).empty();

    $.ajax({
        url: BASE_ADMIN+'User/?ajax=true&organizationId='+organizationId,
        data: {},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.success == 1) {
                var jsonData = jsonResponse.data;
                for (var key in jsonData) {
                    userOptions += '<option value="'+jsonData[key]+'">'+key+'</option>';
                }
                $('#'+userField).append(userOptions);
            } else if (jsonResponse.success == -1) {
                redirectPage(BASE_ADMIN);
            }
        }
    });
}

function setTag(organizationField, tagField, recordIdField) {
    let organizationId = 0;
    let userId = "";
    if (recordIdField) {
        userId = $('#'+recordIdField).val();
    }
    var tagOptions = '<option value="">Select Tag Name</option>';

    if ($('#'+organizationField).length) {
        organizationId = $('#'+organizationField).val();
    }
    let tagId = $('#'+tagField).val();
    $('#'+tagField).empty();

    $.ajax({
        url: BASE_ADMIN+'Tag/?ajax=true&organizationId='+organizationId+'&userId='+userId,
        data: {},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.success == 1) {
                var jsonData = jsonResponse.data;
                var selected = "";
                jsonData = Object.entries(jsonData);
                jsonData.sort((a, b) => a[0].localeCompare(b[0]));
                jsonData = Object.fromEntries(jsonData);
                for (var key in jsonData) {
                    selected = "";
                    if (tagId !== '' && tagId == jsonData[key]) {
                        selected = "selected";
                    }
                    tagOptions += '<option value="'+jsonData[key]+'" '+selected+'>'+key+'</option>';
                }
                $('#'+tagField).append(tagOptions);
            } else if (jsonResponse.success == -1) {
                redirectPage(BASE_ADMIN);
            }
        }
    });
}

function setModuleAccess(parentOrganizationField, moduleAccessField) {
    let parentOrgId = $('#'+parentOrganizationField).val();
    let moduleAccessId = $('#'+moduleAccessField).val();
    var moduleAccessOptions = '<option value="">Select Access Level</option>';
    $('#'+moduleAccessField).empty();

    if (parentOrgId) {
        $.ajax({
            url: BASE_ADMIN+'Organization/?ajax=true&organizationId='+parentOrgId,
            data: {},
            type: 'post',
            success: function(response) {
                var jsonResponse = JSON.parse(response);
                if (jsonResponse.success == 1) {
                    var jsonData = jsonResponse.data;
                    for (var key in jsonData) {
                        let selected = "";
                        if (moduleAccessId == key) {
                            selected = "selected";
                        }
                        moduleAccessOptions += '<option value="'+key+'" '+selected+'>'+jsonData[key]+'</option>';
                    }
                    $('#'+moduleAccessField).append(moduleAccessOptions);
                } else if (jsonResponse.success == -1) {
                    redirectPage(BASE_ADMIN);
                }
            }
        });
    } else {
        $('#'+moduleAccessField).append(moduleAccessOptions);
    }
}

function setHardwareConfiguration(dispenserModelField, hardwareConfigurationField, organizationField) {
    let organizationId = 0;
    let dispenserModelId = 0;
    let hardwareConfigurationId = 0;
    let selected = '';
    var hardwareConfigurationOptions = '<option value="">Select Hardware Configuration</option>';

    if ($('#'+dispenserModelField).length) {
        dispenserModelId = $('#'+dispenserModelField).val();
    }
    if ($('#'+organizationField).length) {
        organizationId = $('#'+organizationField).val();
    }

    hardwareConfigurationId = $('#'+hardwareConfigurationField).val();
    $('#'+hardwareConfigurationField).empty();

    $.ajax({
        url: BASE_ADMIN+'HardwareConfiguration/?ajax=true&dispenserModelId='+dispenserModelId+'&organizationId='+organizationId,
        data: {},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.success == 1) {
                var jsonData = jsonResponse.data;
                jsonData = Object.entries(jsonData);
                jsonData.sort((a, b) => a[0].localeCompare(b[0]));
                jsonData = Object.fromEntries(jsonData);
                for (var key in jsonData) {
                    selected = '';
                    if (jsonData[key] == hardwareConfigurationId) {
                        selected = 'selected';
                    }
                    hardwareConfigurationOptions += '<option value="'+jsonData[key]+'" '+selected+'>'+key+'</option>';
                }
                $('#'+hardwareConfigurationField).append(hardwareConfigurationOptions);
            } else if (jsonResponse.success == -1) {
                redirectPage(BASE_ADMIN);
            }
        }
    });
}

function setOptions(configType) {
    var dispenserConfig = {
        "Default":{"wakeUpTrigger":"None", "sleepTrigger":"Never", "interscanPeriod":40, "inactivityTimeout":200, "checkinThreshold":-90, "checkoutThreshold":-150, "hygieneThreshold":-90},
        "Motor | Timeout":{"wakeUpTrigger":"Motor", "sleepTrigger":"Timeout", "interscanPeriod":40, "inactivityTimeout":200, "checkinThreshold":-90, "checkoutThreshold":-150, "hygieneThreshold":-90},
        "Motor | Immediate":{"wakeUpTrigger":"Motor", "sleepTrigger":"Immediate", "interscanPeriod":40, "inactivityTimeout":200, "checkinThreshold":-90, "checkoutThreshold":-150, "hygieneThreshold":-90},
        "Persistent":{"wakeUpTrigger":"Both", "sleepTrigger":"Never", "interscanPeriod":40, "inactivityTimeout":0, "checkinThreshold":-90, "checkoutThreshold":-150, "hygieneThreshold":-90},
        "Custom":{"wakeUpTrigger":"Both", "sleepTrigger":"Never", "interscanPeriod":40, "inactivityTimeout":200, "checkinThreshold":-90, "checkoutThreshold":-150, "hygieneThreshold":-90},
        "Activity | Timeout":{"wakeUpTrigger":"Both", "sleepTrigger":"Timeout", "interscanPeriod":40, "inactivityTimeout":200, "checkinThreshold":-90, "checkoutThreshold":-150, "hygieneThreshold":-90}
    };

    if (dispenserConfig.hasOwnProperty(configType)) {
        for (const [key, value] of Object.entries(dispenserConfig[configType])) {
            if (key == 'wakeUpTrigger' || key == 'sleepTrigger' || key == 'checkinThreshold' || key == 'checkoutThreshold' || key == 'hygieneThreshold') {
                $("#"+key).val(value).change();
            } else if (key == 'interscanPeriod') {
                $("#"+key).val(value);
            } else if (key == 'inactivityTimeout') {
                $("#"+key).val(value);
                $('#'+key).prop('readonly', false);
                if (configType == 'Persistent') {
                    $('#'+key).prop('readonly', true);
                }
            } else {
                $("#"+key).prop("checked", false);
                if (value) {
                    $("#"+key).prop("checked", true);
                }
            }
        }
    }
    if (configType == 'Custom') {
        $('#wakeUpTrigger').prop('disabled', false);
        $('#sleepTrigger').prop('disabled', false);
    } else {
        $('#wakeUpTrigger').prop('disabled', true);
        $('#sleepTrigger').prop('disabled', true);
    }
}

function showMessage(inc) {
    if ($('#notificationRead'+inc).length) {
        let notificationRead = $('#notificationRead'+inc).text();
        if ($('#readMoreBtn'+inc).is(":visible") && notificationRead.indexOf(','+inc+',') == -1) {
            readNotications(inc);
            updateUnReadNotificationNumber();
        }
    }
    $('#dots'+inc).toggle();
    $('#showCompleteMessage'+inc).toggle();
    $('#readMoreBtn'+inc).toggle();
    $('#readLessBtn'+inc).toggle();
}

function updateEmailReadMessage(notificationId) {
    var formData = new FormData();
    formData.append('isRead', 1);
    formData.append('Save', 'Save');
    var url = BASE_ADMIN+"Email/"+notificationId+"/PUT";
    $.ajax({
        url: url,
        type: 'post',
        dataType:'json',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response['code'] == 0) {
                $('#notificationRead'+notificationId).text('1');
            }
        },
    });
}

function readNotications(notificationId) {
    if (typeof notificationId === 'undefined') {
        notificationId = "";
    }
    $.ajax({
        url: BASE_ADMIN+'Email?ajax=true',
        data: {'readNotification':true, 'notificationId':notificationId},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.success == 1) {
                updateUnReadNotificationNumber();
            }
        }
    });
}

function updateUnReadNotificationNumber() {
    $.ajax({
        url: BASE_ADMIN+'Email?ajax=true',
        data: {'unreadNotification':true},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.success == 1) {
                $('.iconClass .badge-notification').text(jsonResponse.data);
                if (jsonResponse.data == 0) {
                    $('.iconClass .badge-notification').css('display', 'none');
                    $('#readAllNotification').css('display', 'none');
                }
            }
        }
    });
}

function showSubOrg(type, code, id) {
    $('#recordId').html(id);
    let divId = code+'-'+id;
    if (code == 'org') {
        $('#relatedRecordsSection').css('display', 'block');
        if ($('#'+divId).attr('aria-expanded') == 'true') {
            if ($('#'+divId+' i').hasClass("fa-caret-right")) {
                $('#'+divId+' i.fa-caret-right').css("transform", "");
            }
            $('#'+divId).attr('aria-expanded', false);
            if ($('#subOrg-'+id).length > 0) {
                $('#subOrg-'+id).css('display', 'none');
            }
        } else {
            if ($('#'+divId+' i').hasClass("fa-caret-right")) {
                $('#'+divId+' i.fa-caret-right').css("transform", "rotate(90deg)");
            }
            $('#'+divId).attr('aria-expanded', true);
            $('#subOrg-'+id).css('display', 'flex');
        }
    } else {
        $('#relatedRecordsSection').css('display', 'none');
    }

    $.ajax({
        url: BASE_ADMIN+type+'/'+id+'/?ajax=true',
        data: {},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            $('#detailHtml').html(jsonResponse.data);
        }
    });

    $.ajax({
        url: BASE_ADMIN+'DispenserTagActivity',
        data: {'dailyCounter':'true', 'entityName':type, 'recordId':id},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (!jQuery.isEmptyObject(jsonResponse['totalEvents'])) {
                $('#totalEvents').html(jsonResponse['totalEvents']);
            } else {
                $('#totalEvents').html(0);
            }
            if (!jQuery.isEmptyObject(jsonResponse['registeredUsers'])) {
                $('#registeredUsers').html(jsonResponse['registeredUsers']);
            } else {
                $('#registeredUsers').html(0);
            }
            if (!jQuery.isEmptyObject(jsonResponse['unregisteredUsers'])) {
                $('#unregisteredUsers').html(jsonResponse['unregisteredUsers']);
            } else {
                $('#unregisteredUsers').html(0);
            }
        }
    });
}

function showBulkAction(id) {
    if (id == 'all') {
        var checked = $('#listIdAll').prop('checked');
        $('[id^=listIds]').each(function() {
            $(this).prop('checked', checked);
        });
    }
    var listIds = [];
    var listIdsCnt = 0;
    $('[id^=listIds]').each(function() {
        listIdsCnt = listIdsCnt + 1;
        if($(this).prop('checked') == true) {
            listIds.push(this.value);
        }
    });
    if (listIdsCnt != listIds.length) {
        $('#listIdAll').prop('checked', false);
    }
    if (listIds.length === 0) {
        $('#bulk_action_section').hide();
        if (typeof refreshPage !== 'undefined') {
            refreshPage = true;
            time = new Date().getTime();
            setTimeout(refresh, 10000);
        }
    } else {
        $('#update_action option:selected').removeAttr('selected');
        $("#update_action").val($("#update_action option:first").val());
        $('#bulk_action_section').show();
        if (typeof refreshPage !== 'undefined') {
            refreshPage = false;
        }
    }
}

function changeBulkActionOption(options) {
    let bulkActionOption = $('#update_action').val();
    Object.keys(options).forEach(function (key) {
        $('#'+key).css('display', 'none');
    });

    if($("#"+bulkActionOption).length != 0) {
        $('#'+bulkActionOption).css('display', 'block');
        $('#update_configuration_div').css('display', 'block');
    } else {
        $('#update_configuration_div').css('display', 'none');
    }
}

function bulkUpdate(formId, updateAction) {
    let error = false;
    let type = $('#type').val();
    var listIds = [];
    var alertMessages = {
        'updateOrganizationDepartment':'Records Updated Successfully.',
        'updateFirmware':'Request for update submitted successfully. New versions will appear for each dispenser as they are updated.',
        'updateConfiguration':'Request for update submitted successfully. New Room Types will appear for each dispenser as they are updated.',
        'updateStatus':type+' status has been updated.',
        'updateWifiSetting':'Records Updated Successfully.',
        'updateDispenserGroup':'Records Updated Successfully.',
        'sendBulkEmail':'Email Sent Successfully.',
        'unassignTag':'Tag(s) Unassigned Successfully.',
        'updateDispenserModel':'Records Updated Successfully.',
        'updateLiquidThreshold':'Records Updated Successfully.',
        'updateCompliantEvents':'Records Updated Successfully.',
        'updateUserRole':'Records Updated Successfully.',
        'updateUserType':'Records Updated Successfully.',
        'updateHardwareConfiguration':'Request for update submitted successfully. New Hardware Configuration will appear for each dispenser as they are updated.'
    };
    var formData = new FormData($("#"+formId)[0]);

    for (const [key, value] of formData) {
        if (!value && key != 'update_department_id') {
            $('#select2-'+key+'-container').parent('.select2-selection').addClass("is-invalid");
            error = true;
        } else {
            $('#select2-'+key+'-container').parent('.select2-selection').removeClass("is-invalid");
        }
    }

    if (!error) {
        $('[id^=listIds]').each(function() {
            if($(this).prop('checked') == true) {
                listIds.push(this.value);
            }
        });

        formData.append('listIds', listIds.join(','));
        formData.append('updateAction', updateAction);
        formData.append('Save', 'Save');
        var url = BASE_ADMIN+type+"/-1/PUT";
        $.ajax({
            url : url,
            type : 'post',
            dataType:'json',
            data : formData,
            processData: false,
            contentType: false,
            success : function( response ) {
                if (response.code == 0) {
                    alert(alertMessages[updateAction]);
                    redirectPage(window.location.href);
                } else {
                    $("#edit-record-loader").addClass("hidden");
                    $("#edit-error").html(response.message);
                    $("#edit-error").removeClass("hidden");
                }
            },
        });
    }
}

function dashboardRefreshCharts() {
    checkUserSession();
    let organizationId = $('#dashboardOrganizationFilter').val();
    let userTypeId = $('#dashboardUserRoleFilter').val();
    let dateRange = $('#dashboardDuration').val();

    setCookie('adminDashboardOrganization', organizationId, 30);
    setCookie('adminDashboardUserType', userTypeId, 30);
    setCookie('adminDashboardDateRange', dateRange, 30);
    $.ajax({
        url: BASE_ADMIN+'Dashboard',
        data: {"type":"adminUser", "organizationId":organizationId, "userTypeId":userTypeId, "duration":dateRange},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            $.each(jsonData,function(index, value) {
                $('#missedOpportunitiesByUser .card').css('height', '');
                $('#dispenseEventsByTypeDiv .card').css('height', '');
                if (index == "complianceTrend") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#complianceChart').css('display', 'block');
                        $('#complianceChartNoData').css('display', 'none');
                        lineChart(value['date'], value['compliance'], 'complianceChart', false, true);
                    } else {
                        $('#complianceChart').css('display', 'none');
                        $('#complianceChartNoData').css('display', 'block');
                    }
                }

                if (index == "dispenseEventsByEntryExitChart") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#dispenseEventsByEntryExitChart').css('display', 'block');
                        $('#dispenseEventsByEntryExitChartLegend').css('display', 'flex');
                        $('#dispenseEventsByEntryExitChartNoData').css('display', 'none');
                        lineChart(value['date'], value['sanitizations'], 'dispenseEventsByEntryExitChart', true, true);
                    } else {
                        $('#dispenseEventsByEntryExitChart').css('display', 'none');
                        $('#dispenseEventsByEntryExitChartLegend').css('display', 'none');
                        $('#dispenseEventsByEntryExitChartNoData').css('display', 'block');
                    }
                }

                if (index == "sanitizationCountChart") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#sanitizationChart').css('display', 'block');
                        $('#sanitizationChartNoData').css('display', 'none');
                        lineChart(value['date'], value['sanitizations'], 'sanitizationChart', false);
                    } else {
                        $('#sanitizationChart').css('display', 'none');
                        $('#sanitizationChartNoData').css('display', 'block');
                    }
                }

                if (index == "dispenseEventsByType") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#dispenseEventsByType').css('display', 'block');
                        $('#dispenseEventsByTypeChartLegend').css('display', 'flex');
                        $('#dispenseEventsByTypeNoData').css('display', 'none');
                        lineChart(value['date'], value['sanitizations'], 'dispenseEventsByType', true);
                    } else {
                        $('#dispenseEventsByType').css('display', 'none');
                        $('#dispenseEventsByTypeChartLegend').css('display', 'none');
                        $('#dispenseEventsByTypeNoData').css('display', 'block');
                    }
                }

                if (index == 'missedOpportunitiesByUser') {
                    if (jQuery.isEmptyObject(value)) {
                        value='<td class="text-center col-12"><b>No Data Available</b></td>';
                        $('#missedOpportunitiesByUser thead').css('display', 'none');
                    } else {
                        $('#missedOpportunitiesByUser thead').css('display', 'block');
                    }
                    $('#missedOpportunitiesByUser').css('display', 'block');
                    $('#missedOpportunitiesByUser tbody').empty();
                    $('#missedOpportunitiesByUser tbody').html(value);
                }

                if (getCookie('screenWidth') >= 1200) {
                    if ($('#missedOpportunitiesByUser').length && $('#dispenseEventsByTypeDiv').length) {
                        if ($('#dispenseEventsByTypeDiv .card').height() > $('#missedOpportunitiesByUser .card').height()) {
                            $('#missedOpportunitiesByUser .card').css('height', $('#dispenseEventsByTypeDiv .card').height());
                        } else {
                            $('#dispenseEventsByTypeDiv .card').css('height', $('#missedOpportunitiesByUser .card').height());
                        }
                    }
                    if ($('#dispenseEventsByEntryExitDiv').length && $('#complianceChartDiv').length) {
                        if ($('#complianceChartDiv .card').height() > $('#dispenseEventsByEntryExitDiv .card').height()) {
                            $('#dispenseEventsByEntryExitDiv .card').css('height', $('#complianceChartDiv .card').height());
                        } else {
                            $('#complianceChartDiv .card').css('height', $('#dispenseEventsByEntryExitDiv .card').height());
                        }
                    }
                }
            });
        }
    });
}

function staffUserDashboardRefreshCharts(userId, userTypeId) {
    let userIdsList = [userId];
    let organizationId = $('#staffDashboardOrganization').val();
    setCookie('staffDashboardOrganization', organizationId, 30);
    let dateRange = $('#staffDashboardDuration').val();
    setCookie('staffDashboardDateRange', dateRange, 30);
    var cardTitles = {"Monthly":"Last 365 Days","BiWeekly":"Last 140 Days", "Weekly":"Last 70 Days", "Daily":"Last 10 Days"};

    $.ajax({
        url: BASE_ADMIN+'Dashboard',
        data: {"type":"staffUser", "organizationId":organizationId, "typeId":userTypeId, "userIdsList":userIdsList, "duration":dateRange},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            $.each(jsonData,function(index, value) {
                if (index == "complianceTrend") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#complianceTrendChart').css('display', 'block');
                        $('#complianceTrendChartNoData').css('display', 'none');
                        lineChart(value['date'], value['compliance'], 'complianceTrendChart', true, true);
                    } else {
                        $('#complianceTrendChart').css('display', 'none');
                        $('#complianceTrendChartNoData').css('display', 'block');
                    }
                }

                if (index == 'dispenseEventsByDepartment') {
                    $('#department-card-title').html(cardTitles[dateRange]);
                    if (!jQuery.isEmptyObject(value)) {
                        $('#dispenseEventsByDepartmentChart').css('display', 'block');
                        $('#dispenseEventsByDepartmentChartNoData').css('display', 'none');
                        //barChartSingle(value['department'], value['dispenseEvents'], 'Dispense Events', 'dispenseEventsByDepartmentChart');
                        //barChartMultiple(value['date'], value['deptments'], 'dispenseEventsByDepartmentChart', true);
                        barChart(value['name'], value['soapDispenserCount'], 'Soap', value['sanitizeDispenserCount'], 'Sanitizer', 'dispenseEventsByDepartmentChart', true);
                    } else {
                        $('#dispenseEventsByDepartmentChart').css('display', 'none');
                        $('#dispenseEventsByDepartmentChartNoData').css('display', 'block');
                    }
                }

                if (index == 'dispenseEventsByGroup') {
                    $('#group-card-title').html(cardTitles[dateRange]);
                    if (!jQuery.isEmptyObject(value)) {
                        $('#dispenseEventsByGroupChart').css('display', 'block');
                        $('#dispenseEventsByGroupChartNoData').css('display', 'none');
                        //barChartSingle(value['dispenserGroup'], value['dispenseEvents'], 'Dispense Events', 'dispenseEventsByGroupChart');
                        barChart(value['name'], value['soapDispenserCount'], 'Soap', value['sanitizeDispenserCount'], 'Sanitizer', 'dispenseEventsByGroupChart', true);
                    } else {
                        $('#dispenseEventsByGroupChart').css('display', 'none');
                        $('#dispenseEventsByGroupChartNoData').css('display', 'block');
                    }
                }

                if (index == "totalEventTrends") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#dispenseCountTrendChart').css('display', 'block');
                        $('#dispenseCountTrendChartNoData').css('display', 'none');
                        lineChart(value['date'], value['totalEvents'], 'dispenseCountTrendChart', true);
                    } else {
                        $('#dispenseCountTrendChart').css('display', 'none');
                        $('#dispenseCountTrendChartNoData').css('display', 'block');
                    }
                }

                if (index == "missedOpportunitiesVSSanitizationChart") {
                    if (!jQuery.isEmptyObject(value)) {
                        $('#missedOpportunitiesVSSanitizationChart').css('display', 'block');
                        $('#missedOpportunitiesVSSanitizationChartLegend').css('display', 'flex');
                        $('#missedOpportunitiesVSSanitizationChartNoData').css('display', 'none');
                        lineChart(value['date'], value['chartData'], 'missedOpportunitiesVSSanitizationChart', false);
                    } else {
                        $('#missedOpportunitiesVSSanitizationChart').css('display', 'none');
                        $('#missedOpportunitiesVSSanitizationChartLegend').css('display', 'none');
                        $('#missedOpportunitiesVSSanitizationChartNoData').css('display', 'block');
                    }
                }

                if (getCookie('screenWidth') >= 1200) {
                    if ($('#missedOpportunitiesVSSanitizationChartDiv').length && $('#complianceChartDiv').length) {
                        if ($('#complianceChartDiv .card').height() > $('#missedOpportunitiesVSSanitizationChartDiv .card').height()) {
                            $('#missedOpportunitiesVSSanitizationChartDiv .card').css('height', $('#complianceChartDiv .card').height());
                        } else {
                            $('#complianceChartDiv .card').css('height', $('#missedOpportunitiesVSSanitizationChartDiv .card').height());
                        }
                    }
                }
            });
        }
    });
}

function changeUserRole(organizationUserField) {
    checkUserSession();
    let userId = $('#'+organizationUserField).val();
    if (userId) {
        let url = BASE_ADMIN+"ChangeUserRole/"+userId;
        $.ajax({
            url : url,
            type : 'post',
            dataType:'json',
            data : {},
            processData: false,
            contentType: false,
            success : function( response ) {
                if (response.code == 0) {
                    redirectPage(response.url);
                }
            },
        });
    }
}

function showPassword(inputId, spanId) {
    let inputElement = $('#'+inputId);
    let type = inputElement.attr('type') === 'password'?'text':'password';
    $(inputElement).attr('type', type);
    if (type == 'text') {
        $('#'+spanId).removeClass('fa-eye');
        $('#'+spanId).addClass('fa-eye-slash');
    } else {
        $('#'+spanId).removeClass('fa-eye-slash');
        $('#'+spanId).addClass('fa-eye');
    }
}

function dashboardRedirect(url) {
    let organizationId = $('#dashboardOrganizationFilter').val();
    let userTypeId = $('#dashboardUserRoleFilter').val();
    let dateRange = $('#dashboardDuration').val();
    url += "?ref=dashboard";
    if (!jQuery.isEmptyObject(organizationId)) {
        url += "&organizationId="+organizationId;
    }
    if (!jQuery.isEmptyObject(userTypeId)) {
        url += "&userTypeId="+userTypeId;
    }
    if (!jQuery.isEmptyObject(dateRange)) {
        url += "&dateRange="+dateRange;
    }
    window.location = url;
}

function redirectPageWithParameters(url, fieldId1, fieldId2) {
    let fieldId1Value = $('#'+fieldId1).val();
    let fieldId2Value = "";
    if (typeof fieldId2 !== 'undefined') {
        fieldId2Value = $('#'+fieldId2).val();
    }
    if (!jQuery.isEmptyObject(fieldId1Value)) {
        url += "&"+fieldId1+"="+fieldId1Value;
    }
    if (!jQuery.isEmptyObject(fieldId2Value)) {
        url += "&"+fieldId2+"="+fieldId2Value;
    }
    redirectPage(url);
}

function organizationHierarchyRedirect(url) {
    let organizationId = $('#recordId').html();
    url += "?ref=relatedReport";
    if (!jQuery.isEmptyObject(organizationId)) {
        url += "&organizationId="+organizationId;
    }
    window.location = url;
}

function changeDateRange(value, cancelButtonId) {
    if (value) {
        $('#'+cancelButtonId).removeClass('d-none');
        $('#'+cancelButtonId).addClass('d-block');
    } else {
        $('#'+cancelButtonId).removeClass('d-block');
        $('#'+cancelButtonId).addClass('d-none');
    }
}

function refreshNotification() {
    let notificationType = $('#notificationType').val();
    let notificationShort = $('#notificationShort').val();
    let url = BASE_ADMIN+"Email?ajax=true";
    $.ajax({
        url: url,
        type: 'post',
        data: {'notificationType':notificationType, 'notificationShort':notificationShort},
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            var jsonData = jsonResponse.data;
            $.each(jsonData,function(index, value) {
                if (index == 'notifications') {
                    if (jQuery.isEmptyObject(value)) {
                        $('#emailNotifications').css('display', 'none');
                        $('#noEmailNotifications').css('display', 'block');
                    } else {
                        $('#noEmailNotifications').css('display', 'none');
                        $('#emailNotifications .timeline').empty();
                        $('#emailNotifications .timeline').html(value);
                        $('#emailNotifications').css('display', 'block');
                    }
                }
            });
        },
    });
}

function changeUserTag(recordId) {
    tagId = $(".changeValue").val();
    $.ajax({
        url: BASE_ADMIN+'User/?ajax=true&changesUserTag=true&userId='+recordId+'&tagId='+tagId,
        data: {},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.success == 1) {
                $('#records').removeClass("editing");
                filterData('filter', true);
            }
        }
    });
}

function checkUserSession() {
    $.ajax({
        url: BASE_ADMIN+'checkUserSession',
        data: {},
        type: 'post',
        success: function(response) {
            var jsonResponse = JSON.parse(response);
            if (jsonResponse.success == -1) {
                redirectPage($(location).attr("href"));
            }
        }
    });
}

function changeNotificationShort() {
    if ($('#notificationShortIcon').hasClass('fa-arrow-up-short-wide')) {
        $('#notificationShortIcon').removeClass('fa-arrow-up-short-wide');
        $('#notificationShortIcon').addClass('fa-arrow-down-short-wide');
        $('#notificationShort').val('DESC');
    } else {
        $('#notificationShortIcon').removeClass('fa-arrow-down-short-wide');
        $('#notificationShortIcon').addClass('fa-arrow-up-short-wide');
        $('#notificationShort').val('ASC');
    }
    refreshNotification();
}

function setDispenserActivityUser() {
    if ($('#user_id').val() == 'untagged') {
        $('#additionalFilter').css('display', 'none');
    } else {
        $('#additionalFilter').css('display', 'inline-block');
    }
}

$(document).click(function(e) {
    if($(e.target).closest('#related-search-result').length != 0) return false;
    $('#related-search-result').hide();
});

$("#printbutton").on('click', function () {
    if (activeTheme == 'light') {
        $(".content-wrapper").css('background-color', '#f2fbfc');
    } else if (activeTheme == 'bright') {
        $(".content-wrapper").css('background-color', '#c8f2f5');
    } else if (activeTheme == 'dark') {
        $(".content-wrapper").css('background-color', '#3d1b3a');
    }
    html2canvas($(".content-wrapper")[0]).then((canvas) => {
        var myImage = canvas.toDataURL("image/png");
        var tWindow = window.open("");
        $(tWindow.document.body).html("<img id='Image' src=" + myImage + " style='width:100%;'></img>");
        setTimeout(function() {
            tWindow.focus();
            tWindow.print();
            tWindow.close();
        }, 1500);
    });
    $(".content-wrapper").css('background-color', '');
});

$("#downloadCsv").click(function() {
    let xhr = new XMLHttpRequest();
    let organizationId = $('#dispenserActivityOrganizationId').val();
    let dispenserActivityDuration = $('#dispenserActivityDuration').val();

    xhr.open("POST", BASE_ADMIN+"DispenserActivity?ajax=true&downloadCSV=true&organizationId="+organizationId+"&dispenserActivityDuration="+dispenserActivityDuration, true);
    xhr.responseType = "blob"; // Expect a binary response

    xhr.onload = function () {
        if (xhr.status === 200) {
            // Extract filename from Content-Disposition header
            let filename = "download.csv";
            let disposition = xhr.getResponseHeader("Content-Disposition");
            if (disposition && disposition.indexOf("filename=") !== -1) {
                let matches = disposition.match(/filename="?([^"]+)"?/);
                if (matches && matches[1]) {
                    filename = matches[1];
                }
            }

            // Create a Blob from the response
            let blob = new Blob([xhr.response], { type: "text/csv" });
            let link = document.createElement("a");
            let url = window.URL.createObjectURL(blob);
            link.href = url;
            link.download = filename;

            // Append to body, trigger download, then cleanup
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(url);
        } else {
            alert("Failed to download CSV.");
        }
    };

    xhr.onerror = function () {
        alert("Error generating CSV.");
    };

    xhr.send(); // Send request
});

function mobileMenu() {
    $("#mobile-menu .mobile-menu-li .submenu").each(function() {
        $(this).css("display", "none");
    });
    return;
}

$(document).ready(function() {
    $('.dateRangeInput').daterangepicker({
        opens: 'left',
        locale: {
            format: 'YYYY-MM-DD',
            cancelLabel: 'Clear'
        }
    });
    $('.dateRangeInput').val('').trigger("change");
    $('.dateRangeInput').on('cancel.daterangepicker', function(ev, picker) {
        $(this).val('').trigger("change");
    });
    $('.cancelButton').click(function() {
        $(this).prev().val('').trigger("change");
    });

    let todayDate = new Date().toLocaleString("sv-SE");
    $('.update_datetime').daterangepicker({
        singleDatePicker: true,
        timePicker: true,
        timePicker24Hour: true,
        opens: 'left',
        minDate: todayDate,
        locale: {
            format: 'YYYY-MM-DD HH:mm',
            cancelLabel: 'Clear'
        }
    });

    if ($('#departmentId').length) {
        setDepartment('organizationId', 'departmentId');
    }
    if ($('#department_id').length) {
        setDepartment('organization_id', 'department_id');
    }
    if ($('#dispenserGroupId').length) {
        setDispenserGroup('organizationId', 'dispenserGroupId');
    }
    if ($('#dispenser_group_id').length) {
        setDispenserGroup('organization_id', 'dispenser_group_id');
    }

    var selectWidth = {'entriesPerPage':'25%', 'organizationUser':'26rem', 'staffDashboardDuration':'12rem'};
    var allDropdowns = $(".searchableSelectClass");
    var searchableSelectDropDowns = [];
    allDropdowns.each(function(){
        if (this.id) {
            searchableSelectDropDowns.push(this.id);
            let allowClear = true;
            if (this.id == 'dispenserActivityOrganizationId') {
                allowClear = false;
            }
            $("select#"+this.id).select2({
                placeholder: "Select "+$(this).attr('placeholdername'),
                allowClear: allowClear
            });
            if (this.id.indexOf("dashboardOrganizationFilter") !== -1 || this.id.indexOf("dashboardUserRoleFilter") !== -1 || this.id.indexOf("dashboardDuration") !== -1) {
                $("select#"+this.id).next("span").css("min-width", "12rem");
            } else if (this.id in selectWidth) {
                $("select#"+this.id).next("span").css("width", selectWidth[this.id]);
            } else {
                $("select#"+this.id).next("span").css("width", "100%");
            }
        }
    });

    var dropdowns = $("select");
    dropdowns.each(function() {
        if (this.id && searchableSelectDropDowns.indexOf(this.id) === -1) {
            let allowClear = true;
            if (this.id == 'dashboardDuration' || this.id == 'snapshotDuration' || this.id == 'staffDashboardDuration' || this.id == 'dispenserActivityDuration') {
                allowClear = false;
            }
            $("select#"+this.id).select2({
                dropdownCssClass: 'no-search',
                placeholder: "Select "+$(this).attr('placeholdername'),
                allowClear: allowClear
            });
            if (this.id in selectWidth) {
                $("select#"+this.id).next("span").css("width", selectWidth[this.id]);
            } else {
                $("select#"+this.id).next("span").css("width", "100%");
            }
            if (this.id.indexOf("entriesPerPage") !== -1) {
                $("select#"+this.id).next("span").css("margin-left", "3rem");
            }
        }
    });

    $("#mobile-menu .mobile-menu-li").on("touchstart",function(e) {
        if ($(this).children(".submenu").is(":visible")) {
            window.location = $(this).attr('href');
        } else {
            $("#mobile-menu .mobile-menu-li .submenu").each(function() {
                $(this).css("display", "none");
            });
            $(this).children(".submenu").css("display", "block");
            e.preventDefault();
        }
    });

    $(".menu .dropdown").on("touchstart",function(e) {
        if ($(this).children(".dropdown-menu").is(":visible")) {
            window.location = $(this).attr('href');
        } else {
            $(".menu .dropdown .dropdown-menu").each(function() {
                $(this).css("display", "none");
            });
            $(this).children(".dropdown-menu").css("display", "block");
            e.preventDefault();
        }
    });
});
