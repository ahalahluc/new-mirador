<script src="<?=JS?>datatableExport.js"></script>
<script>
    var sortIndex = <?=$sortIndex?>;
    var sortOrder = "<?=$sortOrder?>";
    var columnListCounter = <?=(!empty($columnListCounter)?$columnListCounter:0);?>;
    if (type.indexOf('Log')>0) {
        sortOrder = "desc";
    }
    var columnStr = <?=$columnStr?>;
    var dataTableColumnStr = columnStr;
    var pageLength = <?=(!empty($_SESSION['user']->entriesPerPage)?$_SESSION['user']->entriesPerPage:10)?>;
    var searching = <?=(isset($searching)?'false':'true')?>;
    var applyFilter = <?=(isset($applyFilter) && $applyFilter)?$applyFilter:0?>;
    var startDate = "<?=!empty($startDate)?$startDate:null?>";
    var endDate = "<?=!empty($endDate)?$endDate:null?>";
    var userId = "<?=(!empty($userId)?$userId:null)?>";
    var filterDispenserId = "<?=(!empty($filterDispenserId)?$filterDispenserId:null)?>";
    var filterTagId = "<?=(!empty($filterTagId)?$filterTagId:null)?>";
    var filterDispenserGroupId = "<?=(!empty($filterDispenserGroupId)?$filterDispenserGroupId:null)?>";
    var filterUserTypeId = "<?=(!empty($filterUserTypeId)?$filterUserTypeId:null)?>";
    var filterOrganizationId = "<?=(!empty($filterOrganizationId)?$filterOrganizationId:null)?>";
    var filterBatteryStatus = "<?=(isset($filterBatteryStatus)?$filterBatteryStatus:null)?>";
    var filterLiquidLevel = "<?=(isset($filterLiquidLevel)?$filterLiquidLevel:null)?>";
    var filterField = "<?=!empty($dashboardFilterField)?$dashboardFilterField:null?>";
    var filterIsCompliant = "<?=(isset($filterIsCompliant)?$filterIsCompliant:null)?>";
    var filterEvent = "<?=(isset($filterEvent)?$filterEvent:null)?>";
    var bInfo = "<?=(isset($bInfo)?$bInfo:true)?>";
    var showFilterOptions = "<?=(isset($showFilters)?true:false)?>";
    var columnsList = [];
    var columnDefs = "";
    if (type == 'User') {
        columnDefs = [{
                targets: [9],
                "className": "tableEditable d-flex pr-3 "
            }];
    }
    for (let i=columnListCounter; i<columnStr.length; i++) {
        columnsList.push(i);
    }

    var editPermission = <?=((isset($editPermission) && $editPermission)?'true':'false')?>;
    var datatable = null;

    var useCookie = "<?=(!empty($_GET['ref'])?false:true)?>";
    var cookieName = type;
    var ajaxUrl = "<?=BASE_ADMIN.$type?>/?ajax=true";
    var reverseConditionAdditionFilter = ['DispenserActivityHistory', 'MissedOpportunities', 'CompliantEvents'];
    let additionalFilterText = '<?=(!empty($getAdditionalFilter['title'])?$getAdditionalFilter['title']:"")?>';
    let dateRangeFilters = ['created_at', 'changed_at', 'requested_at', 'updated_at', 'wifi_activation_date', 'last_liquid_refill_date', 'sanitized_at', 'last_updated_at', 'activity_date', 'modified_at'];
    let setDateRangeFilters = {};
    let additionalFilterOption = {'DispenserActivityHistory':'false', 'StaffPerformance':'true', 'Dispenser':'true', 'Tag':'true', 'User':'true', 'CompliantEvents':'false', 'MissedOpportunities':'false'};
    let tempFilterOptions = {};
    let inlineEditing = "<?=(isset($topOptions['inlineEditing'])?$topOptions['inlineEditing']:false)?>";
    let fixedColumnNos = 0;
    let colReorderFixedCols = 0;
    if (type == 'Dispenser') {
        fixedColumnNos = 2;
        colReorderFixedCols = 2;
    } else if (type == 'DispenserGroup' || type == 'Tag' || type == 'User') {
        colReorderFixedCols = 1;
    }

    if (useCookie) {
        var cookieUrl = getCookie(cookieName);
        if (typeof cookieUrl !== 'undefined' && cookieUrl) {
            ajaxUrl = cookieUrl;
        }
        setCookie(cookieName, ajaxUrl, 30);

        if (ajaxUrl.includes("filter")) {
            var params = ajaxUrl.split('?');
            if (params.length > 1) {
                params = params[1].split('&');
                if (params.includes("filter=true")) {
                    showFilters();
                }
            }
            for (let i=0; i<params.length; i++) {
                var param = params[i].split('=');
                if (param.length > 1) {
                    if ($('#'+param[0]).length > 0 && param[1].length > 0) {
                        if ($('#filterForm #'+param[0]).prop('type') == 'text') {
                            if (dateRangeFilters.includes(param[0])) {
                                param[1] = param[1].replaceAll('+', ' ');
                                $('#filterForm #'+param[0]).val(param[1]);
                                setDateRangeFilters[param[0]] = param[1];
                            } else {
                                $('#filterForm #'+param[0]).val(param[1]);
                            }
                        } else if (param[0] == 'additionalFilter' && param[1] == 'false') {
                            $('#applyAdditionalFilter').prop('checked', true);
                        } else if ($('#filterForm #'+param[0]).prop('type') == 'select-multiple') {
                            tempFilterOptions = param[1].split(',');
                            $.each(tempFilterOptions, function(key, value) {
                                $('#filterForm #'+param[0]+' option[value="'+value+'"]').attr("selected", true);
                            });
                        } else {
                            $('#filterForm #'+param[0]+' option[value="'+param[1]+'"]').attr("selected", true);
                        }
                    }
                }
            }
        } else if (reverseConditionAdditionFilter.includes(type)) {
            $('#applyAdditionalFilter').prop('checked', true);
        }
    } else if (!useCookie && reverseConditionAdditionFilter.includes(type)) {
        $('#applyAdditionalFilter').prop('checked', true);
    }

    $(document).ready(function() {
        if (!$.isEmptyObject(setDateRangeFilters)) {
            for (var key in setDateRangeFilters) {
                $('#filterForm #'+key).val(setDateRangeFilters[key]).trigger('change');
            }
        }
        if (applyFilter) {
            var baseUrl = "<?=BASE_ADMIN.$type?>/?ajax=true&filter=true";
            if (startDate) {
                $('#'+filterField).val(startDate + ' - ' + endDate);
                baseUrl += "&"+filterField+"="+startDate + ' - ' + endDate;
            }
            if (filterOrganizationId) {
                $('#organization_id').val(filterOrganizationId).trigger('change');
                baseUrl += "&organization_id="+filterOrganizationId;
            }
            if (userId) {
                if (type == 'DispenserActivityHistory') {
                    $('#user_id').val(userId).trigger('change');
                    baseUrl += "&user_id="+userId;
                } else if (type == 'TagHistory') {
                    setTimeout(function(){
                        $('#user_id').val(userId).trigger('change');
                    }, 500);
                    baseUrl += "&user_id="+userId;
                } else {
                    $('#'+filterField).val(userId).trigger('change');
                    baseUrl += "&"+filterField+"="+userId;
                }
            }
            if (filterUserTypeId) {
                if (type == 'DispenserActivityHistory' || type == 'TagHistory') {
                    $('#user_type_id').val(filterUserTypeId).trigger('change');
                    baseUrl += "&user_type_id="+filterUserTypeId;
                } else {
                    $('#role_id').val(filterUserTypeId).trigger('change');
                    baseUrl += "&role_id="+filterUserTypeId;
                }
            }
            if (filterDispenserId) {
                $('#dispenser_id').val(filterDispenserId).trigger('change');
                baseUrl += "&dispenser_id="+filterDispenserId;
            }
            if (filterTagId) {
                $('#tag_id').val(filterTagId).trigger('change');
                baseUrl += "&tag_id="+filterTagId;
            }
            if (filterDispenserGroupId) {
                setTimeout(function(){
                    $('#dispenser_group_id').val(filterDispenserGroupId).trigger('change');
                }, 500);
                baseUrl += "&dispenser_group_id="+filterDispenserGroupId;
            }
            if (filterBatteryStatus) {
                $('#battery_status').val(filterBatteryStatus).trigger('change');
                baseUrl += "&battery_status="+filterBatteryStatus;
            }
            if (filterLiquidLevel) {
                $('#sanitization_counter').val(filterLiquidLevel).trigger('change');
                baseUrl += "&sanitization_counter="+filterLiquidLevel;
            }
            if (filterIsCompliant) {
                $('#is_compliant').val(filterIsCompliant).trigger('change');
                baseUrl += "&is_compliant="+filterIsCompliant;
            }
            if (filterEvent) {
                $.each(filterEvent.split(","), function(i,e){
                    $("#event option[value='"+e+"']").prop("selected", true);
                });
                $("#event").trigger('change');
                baseUrl += "&event="+filterEvent;
            }
            if ($('#additionalFilter').length && type != 'DispenserStatus') {
                if ($('#applyAdditionalFilter').is(":checked")) {
                    baseUrl += '&additionalFilter=false';
                } else {
                    baseUrl += '&additionalFilter=true';
                }
            }
            ajaxUrl = baseUrl;
        }

        if ($('#additionalFilter').length && $('#applyAdditionalFilter').is(":checked") && ajaxUrl.indexOf('additionalFilter') === -1) {
            ajaxUrl += '&additionalFilter='+additionalFilterOption[type];
        }
        datatable = $('#records').DataTable({
            "processing": true,
            "serverSide": true,
            "scrollX": true,
            "order": [[ sortIndex, sortOrder ]],
            "ajax": {
                "url": ajaxUrl,
                error: function() {
                    redirectPage(BASE_ADMIN);
                }
            },
            "columns": columnStr,
            "bInfo": false,
            "searching": searching,
            "pageLength": pageLength,
            "language": {
                "sZeroRecords": "No records found",
                "processing": "<i class=\"fa fa-spinner fa-spin fa-2x fa-fw\" style=\"color:#343a40\"></i><span class=\"sr-only\">Loading..n.</span>",
                "lengthMenu": "Items per page: _MENU_ "
            },
            "columnDefs": columnDefs,
            "pagingType": "input",
            //dom: 'flrtip',
            dom: '<"top"filp>rt<"bottom"ilp><"clear">',
            fixedColumns: {
                left: fixedColumnNos
            },
            buttons: [
                {
                    extend: 'csv',
                    title: 'Mirador Insights <?=$topOptions['name']?>',
                    action: newExportAction,
                    exportOptions: {
                        columns: columnsList
                    }
                },
                {
                    extend: 'excel',
                    title: 'Mirador Insights <?=$topOptions['name']?>',
                    action: newExportAction,
                    exportOptions: {
                        columns: columnsList
                    },
                    customizeData: function (data) {
                        for (var i=0; i<data.body.length; i++) {
                            for (var j=0; j<data.body[i].length; j++) {
                                data.body[i][j] = '\u200C' + data.body[i][j];
                            }
                        }
                    }
                }
            ],					
            initComplete: function () {
                datatable.buttons().container().appendTo( $('#export') );
                if (inlineEditing) {
                    $('.dataTables_scrollHead th').removeClass('tableEditable d-flex');
                    $(".dataTable").css("table-layout", "fixed");
                }
                if (type == 'DispenserActivityHistory') {
                    setDispenserActivityUser();
                }
            },
            stateLoadParams: function (settings, data) {
                let refreshPageLength = sessionStorage.getItem('refreshPageLength');
                if (!refreshPageLength) {
                    refreshPageLength = [];
                } else {
                    refreshPageLength = JSON.parse(refreshPageLength);
                }
                if (data.length != pageLength && refreshPageLength && !refreshPageLength.includes(type)) {
                    refreshPageLength.push(type);
                    sessionStorage.setItem('refreshPageLength', JSON.stringify(refreshPageLength));
                    delete data.length;
                }
            },
            colReorder: {
                fixedColumnsLeft: colReorderFixedCols,
            },
            stateSave: true
        });

        if ($('#records_wrapper').length && type == 'Dispenser') {
            $('#records_wrapper').prepend('<div class="row m-0 mb-3 color-dark-grey"><strong>"Strong" for Green, "Weak" for Yellow, and "Critical" for Red</strong></div>');
        }
        $('.dataTables_scrollHead').scroll(function() {
            $('.dataTables_scrollBody').scrollLeft($('.dataTables_scrollHead').scrollLeft());
        });
        $('.dataTables_scrollBody').scroll(function() {
            $('.dataTables_scrollHead').scrollLeft($('.dataTables_scrollBody').scrollLeft());
        });
        datatable.on('column-reorder', function() {
            var newColOrder = [];
            let newColumnStr = [];
            newColumnStr.push(dataTableColumnStr[0]);
            var colReorder = datatable.colReorder.order();
            $.each(colReorder, function(key, value) {
                if (columnsList.includes(value) && value != 0) {
                    newColOrder.push(value);
                    newColumnStr.push(dataTableColumnStr[value]);
                }
            });
            columnStr = newColumnStr;
            $(this).off(event);
        });
        if (applyFilter || (showFilterOptions && $("#filters").is(":visible") == false)) {
            showFilters();
        }

        $('#records tbody').on('mouseenter', '.tableEditable', function() {
            if ($(this).find('select.changeValue').length !== 0) {
                $(this).append('<div class="cancel"><i class="fa fa-times" style="font-size: 1rem"></i></div>');
            } else {
                $(this).append('<div class="edit"><i class="fa fa-pencil fa-fw editRecord" style="font-size: 1rem"></i></div>');
            }
        }).on('mouseleave', '.tableEditable', function() {
            $(this).children("div").remove();
        });

        $('#records tbody').on('click', '.tableEditable .edit', function() {
            if (!$('#records').hasClass("editing")) {
                $('#records').addClass("editing");
                var element = $(this).parent();
                $(element).find('div').remove();
                var cellData = $(element).html();
                var recordId = $(cellData).attr("recordId");
                var tagId = "";
                if ($(cellData).attr('href')) {
                    var urlParts = $(cellData).attr('href').split("/");
                    tagId = urlParts[urlParts.length-1];
                }
                var tagList = [];
                var options = '<option value=""></option>';
                $.ajax({
                    url: BASE_ADMIN+'User/?ajax=true&inlineEdit=true&userId='+recordId+'&tagId='+tagId,
                    data: {},
                    type: 'post',
                    success: function(response) {
                        var jsonResponse = JSON.parse(response);
                        if (jsonResponse.success == 1) {
                            var jsonData = jsonResponse.data;
                            /*tagList = jsonData;
                            jsonData = Object.entries(jsonData);
                            jsonData.sort((a, b) => a[0].localeCompare(b[0]));
                            jsonData = Object.fromEntries(jsonData);
                            for (var key in jsonData) {
                                selected = '';
                                if (key == tagId) {
                                    selected = 'selected';
                                }
                                options += '<option value="'+key+'" '+selected+'>'+jsonData[key]+'</option>';
                            }*/
                            $(element).html($('<select class="changeValue w-100" onchange="changeUserTag('+recordId+')"></select>').append(jsonData));
                            $(element).append(cellData);
                            $(element).find('a').addClass('d-none');
                        }
                    }
                });
            }
        });

        $('#records tbody').on('click', '.tableEditable .cancel', function() {
            var linkVal = $(this).parent().find("a");
            $(linkVal).removeClass("d-none");
            $(this).parent().html(linkVal);
            $('#records').removeClass("editing");
        });
    });

    function filterData(option, setPage) {
        if (typeof setPage === 'undefined') {
            setPage = false;
        }
        if ($("#bulk_action_section").is(":visible")) {
            $('#bulk_action_section').hide();
            $('#update_action').val('').trigger("change");
        }
        if ($('#filters').is(":hidden") && !setPage) {
            showFilters();
        }
        $(".dataTable").css("table-layout", "unset");
        var inlineEditing = "<?=(isset($topOptions['inlineEditing'])?$topOptions['inlineEditing']:false)?>";
        var baseUrl = "<?=BASE_ADMIN.$type?>";
        var searchTerm = "";
        var displayStart = "";
        if (option == "filter") {
            baseUrl += "/?ajax=true&filter=true&draw=1&";
            baseUrl += $($("#filterForm")[0].elements).not(".multiple").serialize();
            $(".multiple").each(function(){
                if ($(this).val()) {
                    baseUrl += '&'+this.id+'='+$(this).val();
                }
            });

            searchTerm = datatable.search();
            pageLength = datatable.page.len();
            if (setPage) {
                displayStart = datatable.page.info().page*pageLength;
            }
            datatable.state.clear();
        } else if (option == "reset") {
            baseUrl += "/?ajax=true";
            document.getElementById("filterForm").reset();
            searchTerm = datatable.search();
            datatable.colReorder.reset();
            datatable.state.clear();
            if ($('#dispenser_group_id').length) {
                $('#dispenser_group_id').val(null).trigger("change");
            }
            $('#filterForm *').filter(':input').each(function() {
                if ($(this).prop('type') == 'text') {
                    $(this).val('').trigger("change");
                } else {
                    $(this).val(null).trigger("change");
                }
            });
            if ($('#additionalFilter').length) {
                if (reverseConditionAdditionFilter.includes(type)) {
                    $('#applyAdditionalFilter').prop('checked', true);
                } else {
                    $('#applyAdditionalFilter').prop('checked', false);
                }
            }
        }
        if ($('#additionalFilter').length) {
            if (!$('#applyAdditionalFilter').is(":checked")) {
                baseUrl += '&additionalFilter=true';
            } else {
                baseUrl += '&additionalFilter=false';
            }
        }
        if (useCookie) {
            setCookie(cookieName, baseUrl, 30);
        }
        datatable.destroy();
        datatable = $('#records').DataTable({
            "processing": true,
            "serverSide": true,
            "scrollX": true,
            "order": [[ sortIndex, sortOrder ]],
            "ajax": {
                "url": baseUrl,
                error: function() {
                    redirectPage(BASE_ADMIN);
                }
            },
            "columns": columnStr,
            "bInfo": false,
            "searching": searching,
            "pageLength": pageLength,
            "displayStart": displayStart,
            "language": {
                "sZeroRecords": "No records found",
                "processing": "<i class=\"fa fa-spinner fa-spin fa-2x fa-fw\" style=\"color:#343a40\"></i><span class=\"sr-only\">Loading..n.</span>",
                "lengthMenu": "Items per page: _MENU_ "
            },
            "search": {
                "search": searchTerm
            },
            "columnDefs": columnDefs,
            "pagingType": "input",
            //dom: 'flrtip',
            dom: '<"top"filp>rt<"bottom"ilp><"clear">',
            fixedColumns: {
                left: fixedColumnNos
            },
            buttons: [
                {
                    extend: 'csv',
                    title: 'Mirador Insights <?=$topOptions['name']?>',
                    action: newExportAction,
                    exportOptions: {
                        columns: columnsList
                    }
                },
                {
                    extend: 'excel',
                    title: 'Mirador Insights <?=$topOptions['name']?>',
                    action: newExportAction,
                    exportOptions: {
                        columns: columnsList
                    },
                    customizeData: function (data) {
                        for (var i=0; i<data.body.length; i++) {
                            for (var j=0; j<data.body[i].length; j++) {
                                data.body[i][j] = '\u200C' + data.body[i][j];
                            }
                        }
                    }
                }
            ],
            initComplete: function() {
                datatable.buttons().container().appendTo($('#export'));
                if (inlineEditing) {
                    $('.dataTables_scrollHead th').removeClass('tableEditable d-flex');
                    $(".dataTable").css("table-layout", "fixed");
                }
            },
            colReorder: {
                fixedColumnsLeft: colReorderFixedCols,
            },
            stateSave: true
        });
        if (type == 'Dispenser') {
            $('#records_wrapper').prepend('<div class="row m-0 mb-3 color-dark-grey"><strong>"Strong" for Green, "Weak" for Yellow, and "Critical" for Red</strong></div>');
        }
        $('.dataTables_scrollHead').scroll(function() {
            $('.dataTables_scrollBody').scrollLeft($('.dataTables_scrollHead').scrollLeft());
        });
        $('.dataTables_scrollBody').scroll(function() {
            $('.dataTables_scrollHead').scrollLeft($('.dataTables_scrollBody').scrollLeft());
        });
    }
</script>
