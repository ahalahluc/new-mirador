/**
 * Sometimes for quick navigation, it can be useful to allow an end user to
 * enter which page they wish to jump to manually. This paging control uses a
 * text input box to accept new paging numbers (arrow keys are also allowed
 * for), and four standard navigation buttons are also presented to the end
 * user.
 *
 *  @name Navigation with text input
 *  @summary Shows an input element into which the user can type a page number
 *  @author [Allan Jardine](http://sprymedia.co.uk)
 *  @author [Gordey Doronin](http://github.com/GDoronin)
 *
 *  @example
 *    $(document).ready(function() {
 *        $('#example').dataTable( {
 *            "pagingType": "input"
 *        } );
 *    } );
 */

(function ($) {
    function calcDisableClasses(oSettings) {
        var start = oSettings._iDisplayStart;
        var length = oSettings._iDisplayLength;
        var visibleRecords = oSettings.fnRecordsDisplay();
        var all = length === -1;

        // Gordey Doronin: Re-used this code from main jQuery.dataTables source code. To be consistent.
        var page = all ? 0 : Math.ceil(start / length);
        var pages = all ? 1 : Math.ceil(visibleRecords / length);

        var disableFirstPrevClass = (page > 0 ? '' : oSettings.oClasses.sPageButtonDisabled);
        var disableNextLastClass = (page < pages - 1 ? '' : oSettings.oClasses.sPageButtonDisabled);

        return {
            'first': disableFirstPrevClass,
            'previous': disableFirstPrevClass,
            'next': disableNextLastClass,
            'last': disableNextLastClass
        };
    }

    function calcCurrentPage(oSettings) {
        return Math.ceil(oSettings._iDisplayStart / oSettings._iDisplayLength) + 1;
    }

    function calcPages(oSettings) {
        return Math.ceil(oSettings.fnRecordsDisplay() / oSettings._iDisplayLength);
    }

    var firstClassName = 'first cursorPointer';
    var previousClassName = 'previous cursorPointer';
    var nextClassName = 'next cursorPointer';
    var lastClassName = 'last cursorPointer';

    var paginateClassName = 'paginate';
    var paginateOfClassName = 'paginate_of px-0';
    var paginatePageClassName = 'paginate_page';
    var paginateInputClassName = 'paginate_input';

    $.fn.dataTableExt.oPagination.input = {
        'fnInit': function (oSettings, nPaging, fnCallbackDraw) {
            var nPagination = document.createElement('ul');
            var nPageSelect = document.createElement('li');
            var nInputSpan = document.createElement('span');
            var nInput = document.createElement('select');
            var nPage = document.createElement('span');

            var nPageItem = document.createElement('li');
            var nFirst = document.createElement('a');
            var nPrevious = document.createElement('a');
            var nNext = document.createElement('a');
            var nLast = document.createElement('a');

            var nPageTotal = document.createElement('li');
            var nOf = document.createElement('span');

            var language = oSettings.oLanguage.oPaginate;
            var classes = oSettings.oClasses;

            nFirst.innerHTML = language.sFirst;
            nPrevious.innerHTML = language.sPrevious;
            nNext.innerHTML = language.sNext;
            nLast.innerHTML = language.sLast;

            nPagination.className = "pagination w-100 row";
            nPageSelect.className = "page-item col-12 col-lg-5 mb-3";
            nPageItem.className = "page-item col-12 col-lg-4 p-0 mb-3";
            nPageTotal.className = "page-item col-12 col-lg-3 mb-3 text-left text-lg-right p-lg-0";

            nFirst.className = firstClassName + ' page-link float-left';
            nPrevious.className = previousClassName + ' page-link float-left';
            nNext.className = nextClassName + ' page-link float-left';
            nLast.className = lastClassName + ' page-link float-left';

            nOf.className = "page-link " + paginateOfClassName;
            nPage.className = "page-link col-4 col-sm-3 col-md-2 col-lg-4 col-xl-3 px-0 d-flex float-left showRecords";
            nInputSpan.className = "col-6 col-sm-5 col-md-4 col-lg-8 col-xl-5 px-0 d-flex text-left";
            nInput.className = paginateInputClassName + ' searchableSelectClass w-100 ';

            if (oSettings.sTableId !== '') {
                nPaging.setAttribute('id', oSettings.sTableId + '_' + paginateClassName);
                nFirst.setAttribute('id', oSettings.sTableId + '_' + firstClassName);
                nPrevious.setAttribute('id', oSettings.sTableId + '_' + previousClassName);
                nNext.setAttribute('id', oSettings.sTableId + '_' + nextClassName);
                nLast.setAttribute('id', oSettings.sTableId + '_' + lastClassName);
            }

            nPaging.appendChild(nPagination);
            nPagination.appendChild(nPageItem);
            nPageItem.appendChild(nFirst);
            nPageItem.appendChild(nPrevious);
            nPageItem.appendChild(nNext);
            nPageItem.appendChild(nLast);

            nPagination.appendChild(nPageSelect);
            nPage.innerHTML = 'Show Records ';
            nPageSelect.appendChild(nPage);
            nPageSelect.appendChild(nInputSpan);
            nInputSpan.appendChild(nInput);

            nPagination.appendChild(nPageTotal);
            nPageTotal.appendChild(nOf)

            $(nFirst).click(function() {
                var iCurrentPage = calcCurrentPage(oSettings);
                if (iCurrentPage !== 1) {
                    oSettings.oApi._fnPageChange(oSettings, 'first');
                    fnCallbackDraw(oSettings);
                }
            });

            $(nPrevious).click(function() {
                var iCurrentPage = calcCurrentPage(oSettings);
                if (iCurrentPage !== 1) {
                    oSettings.oApi._fnPageChange(oSettings, 'previous');
                    fnCallbackDraw(oSettings);
                }
            });

            $(nNext).click(function() {
                var iCurrentPage = calcCurrentPage(oSettings);
                if (iCurrentPage !== calcPages(oSettings)) {
                    oSettings.oApi._fnPageChange(oSettings, 'next');
                    fnCallbackDraw(oSettings);
                }
            });

            $(nLast).click(function() {
                var iCurrentPage = calcCurrentPage(oSettings);
                if (iCurrentPage !== calcPages(oSettings)) {
                    oSettings.oApi._fnPageChange(oSettings, 'last');
                    fnCallbackDraw(oSettings);
                }
            });

            $(nInput).change(function (e) {
                // 38 = up arrow, 39 = right arrow
                if (e.which === 38 || e.which === 39) {
                    this.value++;
                }
                // 37 = left arrow, 40 = down arrow
                else if ((e.which === 37 || e.which === 40) && this.value > 1) {
                    this.value--;
                }

                if (this.value === '' || this.value.match(/[^0-9]/)) {
                    /* Nothing entered or non-numeric character */
                    this.value = this.value.replace(/[^\d]/g, ''); // don't even allow anything but digits
                    return;
                }

                var iNewStart = oSettings._iDisplayLength * (this.value - 1);
                if (iNewStart < 0) {
                    iNewStart = 0;
                }
                if (iNewStart >= oSettings.fnRecordsDisplay()) {
                    iNewStart = (Math.ceil((oSettings.fnRecordsDisplay()) / oSettings._iDisplayLength) - 1) * oSettings._iDisplayLength;
                }

                oSettings._iDisplayStart = iNewStart;
                fnCallbackDraw(oSettings);
            });

            // Take the brutal approach to cancelling text selection.
            $('li', nPaging).bind('mousedown', function () { return false; });
            $('li', nPaging).bind('selectstart', function() { return false; });

            // If we can't page anyway, might as well not show it.
            var iPages = calcPages(oSettings);
            if (iPages <= 1) {
                $(nPaging).hide();
            }
        },

        'fnUpdate': function (oSettings) {
            if (!oSettings.aanFeatures.p) {
                return;
            }

            var iPages = calcPages(oSettings);
            var iCurrentPage = calcCurrentPage(oSettings);

            var an = oSettings.aanFeatures.p;
            if (iPages <= 1) // hide paging when we can't page
            {
                $(an).hide();
                return;
            }

            var disableClasses = calcDisableClasses(oSettings);

            $(an).show();

            // Enable/Disable `first` button.
            $(an).children('.' + firstClassName)
                .removeClass(oSettings.oClasses.sPageButtonDisabled)
                .addClass(disableClasses[firstClassName]);

            // Enable/Disable `prev` button.
            $(an).children('.' + previousClassName)
                .removeClass(oSettings.oClasses.sPageButtonDisabled)
                .addClass(disableClasses[previousClassName]);

            // Enable/Disable `next` button.
            $(an).children('.' + nextClassName)
                .removeClass(oSettings.oClasses.sPageButtonDisabled)
                .addClass(disableClasses[nextClassName]);

            // Enable/Disable `last` button.
            $(an).children('.' + lastClassName)
                .removeClass(oSettings.oClasses.sPageButtonDisabled)
                .addClass(disableClasses[lastClassName]);

            // Paginate of N pages text
            $(an).children('.' + paginateInputClassName).children().remove().end()
            var i = 1;
            var from = 1;
            var to = 10;
            $(".paginate_input").empty();
            while (i <= iPages) {
                to = i * oSettings._iDisplayLength;
                if(to > oSettings._iRecordsTotal)
                    to = oSettings._iRecordsTotal;
                $(".paginate_input").append($("<option></option>")
                    .attr("value", i)
                    .text(from + " to " + to));
                /*
                $(an).children(".pagination").children('.' + paginateInputClassName)
                    .append($("<option></option>")
                    .attr("value", i)
                    .text(from + " to " + to));
                */
                from = i * oSettings._iDisplayLength + 1;
                i++;
            }
            $(".paginate_of").html('Total Records: ' + oSettings._iRecordsTotal);
            $("."+paginateInputClassName).val(iCurrentPage);
            $(".paginate_input.searchableSelectClass").select2({});
        }
    };
})(jQuery);
