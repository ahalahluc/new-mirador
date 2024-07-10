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
    if (!empty($params) && !empty($params['ref']) && $params['ref']=='relatedReport' && !empty($params['organizationId'])) {
        $filterOrganizationId = $params['organizationId'];
    }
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
    var dataTableColumnStr = columnStr;
    var pageLength = <?=(!empty($_SESSION['user']->entriesPerPage)?$_SESSION['user']->entriesPerPage:10)?>;
    var filterOrganizationId = "<?=(!empty($filterOrganizationId)?$filterOrganizationId:null)?>";
    var columnsList = [];
    for (let i=0; i<columnStr.length; i++) {
        columnsList.push(i);
    }
    var datatable = null;

    $(document).ready(function() {
        let dateRange = '<?=date("Y-m-d", strtotime("-30 days"))." - ".date("Y-m-d")?>';
        $('#filterForm .dateRangeInput').val(dateRange);
        if (filterOrganizationId) {
            $('#organization_id').val(filterOrganizationId);
            $('#organization_id').trigger('change');
        }
        filterData('filter');
        $('#filters').toggle();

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
    });

    function filterData(option) {
        if ($('#filters').is(":hidden")) {
            showFilters();
        }
        var baseUrl = "<?=BASE_ADMIN.$type?>";
        var searchTerm = "";
        if (option == "filter") {
            baseUrl += "/?ajax=true&filter=true&draw=1&";
            baseUrl += $('#filterForm').serialize();
            searchTerm = datatable.search();
            /*if (datatable) {
                datatable.state.clear();
            }*/
        } else if (option == "reset") {
            baseUrl += "/?ajax=true";
            document.getElementById("filterForm").reset();
            datatable.search('');
            datatable.colReorder.reset();
            datatable.state.clear();
            $('#filterForm *').filter(':input').each(function() {
                if ($(this).prop('type') == 'text') {
                    $(this).val('');
                } else {
                    $(this).val(null).trigger("change");
                }
            });
        }
        if (datatable)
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
            "searching": false,
            "pageLength": pageLength,
            "language": {
                "sZeroRecords": "No records found",
                "processing": "<i class=\"fa fa-spinner fa-spin fa-2x fa-fw\" style=\"color:#343a40\"></i><span class=\"sr-only\">Loading..n.</span>",
                "lengthMenu": "Items per page: _MENU_ "
            },
            "search": {
                "search": searchTerm
            },
            "pagingType": "input",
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
            colReorder: true,
            stateSave: true
        });

        $('.dataTables_scrollHead').scroll(function() {
            $('.dataTables_scrollBody').scrollLeft($('.dataTables_scrollHead').scrollLeft());
        });
        $('.dataTables_scrollBody').scroll(function() {
            $('.dataTables_scrollHead').scrollLeft($('.dataTables_scrollBody').scrollLeft());
        });
    }
</script>
