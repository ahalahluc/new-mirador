var oldExportAction = function (self, e, dt, button, config) {
    if (button[0].className.indexOf('buttons-excel') >= 0) {
        if ($.fn.dataTable.ext.buttons.excelHtml5.available(dt, config)) {
            $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config);
        } else {
            $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
        }
    } else if (button[0].className.indexOf('buttons-csv') >= 0) {
        if ($.fn.dataTable.ext.buttons.csvHtml5.available(dt, config)) {
            $.fn.dataTable.ext.buttons.csvHtml5.action.call(self, e, dt, button, config);
        } else {
            $.fn.dataTable.ext.buttons.csvFlash.action.call(self, e, dt, button, config);
        }
    } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
        if ($.fn.dataTable.ext.buttons.pdfHtml5.available(dt, config)) {
            $.fn.dataTable.ext.buttons.pdfHtml5.action.call(self, e, dt, button, config);
        } else {
            $.fn.dataTable.ext.buttons.pdfFlash.action.call(self, e, dt, button, config);
        }
    } else if (button[0].className.indexOf('buttons-print') >= 0) {
        $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
    }
};

var newExportAction = function (e, dt, button, config) {
    if (datatable.page.info().recordsDisplay > 10000) {
        let fileFormat = "";
        if (button[0].className.indexOf('buttons-excel') >= 0) {
            fileFormat = 'xlsx';
        } else if (button[0].className.indexOf('buttons-csv') >= 0) {
            fileFormat = 'csv';
        } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
            fileFormat = 'pdf';
        }
        $.ajax({
            url: BASE_ADMIN+'AsynchronousDownload/-1/POST',
            data: {'Save':'Save', 'entityName': type, 'fileFormat': fileFormat, 'query': ''},
            type: 'post',
            dataType:'json',
            success: function(response) {
                alert(" Export threshold exceeded. This request will continue processing offline. You will receive an email with a download link when the report is available to download, usually within one hour.");
            }
        });
    } else {
        var self = this;
        var oldStart = dt.settings()[0]._iDisplayStart;

        dt.one('preXhr', function (e, s, data) {
            data.start = 0;
            data.length = 10000;

            dt.one('preDraw', function (e, settings) {
                oldExportAction(self, e, dt, button, config);
                dt.one('preXhr', function (e, s, data) {
                    settings._iDisplayStart = oldStart;
                    data.start = oldStart;
                });
                setTimeout(dt.ajax.reload, 0);
                return false;
            });
        });
        dt.ajax.reload();
    }
};
