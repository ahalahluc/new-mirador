<?php
include_once ADMIN_UTIL.'RenderUtil.php';
$role = (!empty($_SESSION['role'])?$_SESSION['role']:"");
if ($this->ajax != true) {
    include 'header.php';
}

if (!isset($columns) || empty($columns)) {
    $errorMessage = "Column list not found!";
}

if (isset($errorMessage) && !empty($errorMessage)) {
    echo $errorMessage;
} else {
?>

<div class="content-wrapper bg-color float-right dataTableContent" style="min-height: 593px;">
    <section class="content">
        <div class="container-fluid">
            <div class="row bg-color report-header rounded-edges" style="min-height:55px;padding:9px 0px;margin:0 0 10px 0;">
                <div class="col-12 col-md-5 col-xl-4">
                    <div id="export">
                    </div>
                    <div id="exportText">
                        <div class="color-white text-center text-md-left pb-1 pb-md-0" style="padding-left: 0.75rem; font-size: 0.7rem;">Maximum 10000 records will be exported.</div>
                    </div>
                </div>
                <div class="col-12 col-md-7 col-xl-8">
                    <div style="float:right; display: table;" class="dt-buttons">
                        <a class="btn ahref" onclick="showModal('downloadArchiveFiles')">Download Archive Files</a>
                        <?php if ($authenticationController->userHasPermission($user, $type, 'POST')) { ?>
                            <a class="btn ahref" href="<?=BASE_ADMIN.$type?>/-1/POST" style="min-width:50px;">Create New</a>
                        <?php } ?>
                        <?php if (!empty($topFilters)) { ?>
                            <button class="btn filter-btn" onclick="showFilters()" style="min-width:50px;margin-right:0px;">
                                <i class="fa fa-filter fa-1x" aria-hidden="true" style="line-height: 1.4em;"></i>
                            </button>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php if (!empty($topFilters)) {
                echo RenderUtil::getTopFilterBarHtml($topFilters);
            } ?>
            <div id="fieldconfig" class="row" style="display:none;margin:20px 0;border-bottom:1px solid #343a40;">
                <div class="form-group form-inline w-100">
                </div>
            </div>
            <table id="records" class="table table-bordered table-hover dataTable" style="width:100%; margin-top: 0px !important;">
                <thead>
                    <tr role="row">
                        <?php
                        foreach($columns as $key=>$column) {
                            if(isset($column['visibleInList']) && $column['visibleInList']==false) {
                                continue;
                            }
                            echo '<th>'.RenderUtil::getColumnName($column).'</th>';
                        } ?>
                    </tr>
                </thead>
            </table>
        </div>
    </section>

    <div id="downloadArchiveFiles" class="modal" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post" id="logFile" name="logFile" action="<?=BASE_ADMIN?>download">
                    <div class="modal-header">
                        <h4 class="modal-title">Download Archive Files</h4>
                    </div>
                    <div class="modal-body form-group">
                        <div id="edit-ble-firmware-error"></div>
                        <label>Select File</label>
                        <select id="apiLogFile" name="apiLogFile">
                            <option value="">Select File</option>
                            <?php
                            foreach ($files as $file) {
                                if ($file != 'default.csv') {
                                    $fileName = str_replace("_", " ", $file);
                                    $fileName = str_replace(".csv", "", $fileName);
                                    echo '<option value="'.$file.'">'.$fileName.'</option>';
                                }
                            } ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-dark mr-3">Submit</button>
                        <button id="cancel_modal" type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
}
if($this->ajax != true) {
    include 'footer.php';
}

$columnStr = "[";
foreach ($columns as $key=>$column) {
    if(isset($column['visibleInList']) && $column['visibleInList']==false) {
        continue;
    }
    $dbField = $column['dbFieldName'];
    $columnStr .= '{"data":"'.$dbField.'"},';
}
$columnStr .= "]";

$sortIndex = (!empty($topOptions['orderByIndex']))?$topOptions['orderByIndex']:0;
$sortOrder = (!empty($topOptions['order']))?$topOptions['order']:'asc';
?>
<script src="<?=JS?>datatableExport.js"></script>
<script>
    var sortIndex = <?=$sortIndex?>;
    var sortOrder = "<?=$sortOrder?>";
    var columnStr = <?=$columnStr?>;
    var pageLength = <?=(!empty($_SESSION['user']->entriesPerPage)?$_SESSION['user']->entriesPerPage:10)?>;
    var columnsList = [];
    for (let i=0; i<columnStr.length; i++) {
        columnsList.push(i);
    }
    var datatable = null;

    var cookieName = type;
    var ajaxUrl = "<?=BASE_ADMIN.$type?>/?ajax=true";
    let setDateRangeFilters = {};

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
                        if (param[0] == 'requested_at') {
                            param[1] = param[1].replaceAll('+', ' ');
                            $('#filterForm #'+param[0]).val(param[1]);
                            setDateRangeFilters[param[0]] = param[1];
                        } else {
                            $('#filterForm #'+param[0]).val(param[1]);
                        }
                    } else if (param[0] == 'additionalFilter' && param[1] == 'false') {
                        $('#additionalFilter').text('<?=(!empty($getAdditionalFilter)?$getAdditionalFilter['changeTitle']:"")?>');
                    } else if (param[0] == 'url') {
                        let tempUrl = param[1].split(',');
                        $.each(tempUrl, function(key, value) {
                            $('#filterForm #'+param[0]+' option[value="'+value+'"]').attr("selected", true);
                        });
                    } else {
                        $('#filterForm #'+param[0]+' option[value="'+param[1]+'"]').attr("selected", true);
                    }
                }
            }
        }
    }

    function format(d) {
        return (
            'Header: ' +
            d.header +
            '<br><hr>' +
            'Request: ' +
            d.request_body +
            '<br><hr>' +
            'Response: ' +
            d.response
        );
    }

    $(document).ready(function() {
        if (!$.isEmptyObject(setDateRangeFilters)) {
            for (var key in setDateRangeFilters) {
                $('#filterForm #'+key).val(setDateRangeFilters[key]).trigger('change');
            }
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
            "columns": <?=$columnStr?>,
            "bInfo": false,
            "pageLength": pageLength,
            "language": {
                "sZeroRecords": "No records found",
                "processing": "<i class=\"fa fa-spinner fa-spin fa-2x fa-fw\" style=\"color:#343a40\"></i><span class=\"sr-only\">Loading..n.</span>",
                "lengthMenu": "Items per page: _MENU_ "
            },
            "columnDefs": [
                { "visible": false, "targets": [4, 5, 7] }
            ],
            "pagingType": "input",
            //dom: 'flrtip',
            dom: '<"top"filp>rt<"bottom"ilp><"clear">',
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
                },
                {
                    extend: 'print',
                    title: 'Mirador Insights <?=$topOptions['name']?>',
                    exportOptions: {
                        columns: columnsList
                    },
                    customize: function (doc) {
                        $(doc.document.body).css('left', '0');
                        $(doc.document.body).css('position', 'absolute');
                        $(doc.document.body).find('h1').css('font-size', '20px');
                        $(doc.document.body).find('table').removeClass('table-hover');
                        if (activeTheme == 'dark') {
                            $(doc.document.body).find('table').css('color', '#000000');
                            $(doc.document.body).find('table').css('background-color', '#FFFFFF');
                        }
                    }
                }
            ],					
            initComplete: function () {
                datatable.buttons().container().appendTo( $('#export') );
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
            rowCallback: function (row, data) {
                $(row).addClass('cursorPointer');
            },
            colReorder: false,
            stateSave: true
        });

        $('.dataTables_scrollHead').scroll(function() {
            $('.dataTables_scrollBody').scrollLeft($('.dataTables_scrollHead').scrollLeft());
        });
        $('.dataTables_scrollBody').scroll(function() {
            $('.dataTables_scrollHead').scrollLeft($('.dataTables_scrollBody').scrollLeft());
        });

        const detailRows = [];
 
        datatable.on('click', 'tbody tr.cursorPointer', function () {
            let tr = event.target.closest('tr');
            let row = datatable.row(tr);
            let idx = detailRows.indexOf(tr.id);

            if (row.child.isShown()) {
                tr.classList.remove('details');
                row.child.hide();

                detailRows.splice(idx, 1);
            }
            else {
                tr.classList.add('details');
                row.child(format(row.data()), 'bg-color-light-grey').show();

                if (idx === -1) {
                    detailRows.push(tr.id);
                }
            }
        });
    });

    function filterData(option) {
        if ($('#filters').is(":hidden")) {
            showFilters();
        }
        var baseUrl = "<?=BASE_ADMIN.$type?>";
        var searchTerm = "";
        if (option == "filter") {
            baseUrl += "/?ajax=true&filter=true&draw=1&";
            baseUrl += $($("#filterForm")[0].elements).not("#url").serialize();
            if ($('#url').length && $('#url').val()) {
                baseUrl += '&url='+$('#url').val();
            }
            searchTerm = datatable.search();
            //datatable.state.clear();
        } else if (option == "reset") {
            baseUrl += "/?ajax=true";
            document.getElementById("filterForm").reset();
            datatable.search('');
            datatable.state.clear();
            $('#filterForm *').filter(':input').each(function() {
                if ($(this).prop('type') == 'text') {
                    $(this).val('').trigger("change");
                } else {
                    $(this).val(null).trigger("change");
                }
            });
        }
        setCookie(cookieName, baseUrl, 30);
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
            "columns": <?=$columnStr?>,
            "bInfo": false,
            "pageLength": pageLength,
            "language": {
                "sZeroRecords": "No records found",
                "processing": "<i class=\"fa fa-spinner fa-spin fa-2x fa-fw\" style=\"color:#343a40\"></i><span class=\"sr-only\">Loading..n.</span>",
                "lengthMenu": "Items per page: _MENU_ "
            },
            "columnDefs": [
                { "visible": false, "targets": [4, 5, 7] }
            ],
            "search": {
                "search": searchTerm
            },
            "pagingType": "input",
            //dom: 'flrtip',
            dom: '<"top"filp>rt<"bottom"ilp><"clear">',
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
                },
                {
                    extend: 'print',
                    title: 'Mirador Insights <?=$topOptions['name']?>',
                    exportOptions: {
                        columns: columnsList
                    },
                    customize: function (doc) {
                        $(doc.document.body).css('left', '0');
                        $(doc.document.body).css('position', 'absolute');
                        $(doc.document.body).find('h1').css('font-size', '20px');
                        $(doc.document.body).find('table').removeClass('table-hover');
                        if (activeTheme == 'dark') {
                            $(doc.document.body).find('table').css('color', '#000000');
                            $(doc.document.body).find('table').css('background-color', '#FFFFFF');
                        }
                    }
                }
            ],
            initComplete: function() {
                datatable.buttons().container().appendTo($('#export'));
            },
            rowCallback: function (row, data) {
                $(row).addClass('cursorPointer');
            },
            colReorder: false,
            stateSave: true
        });

        $('.dataTables_scrollHead').scroll(function() {
            $('.dataTables_scrollBody').scrollLeft($('.dataTables_scrollHead').scrollLeft());
        });
        $('.dataTables_scrollBody').scroll(function() {
            $('.dataTables_scrollHead').scrollLeft($('.dataTables_scrollBody').scrollLeft());
        });
    }

    function showModal(id) {
        $('#'+id).modal('show');
    }
</script>
