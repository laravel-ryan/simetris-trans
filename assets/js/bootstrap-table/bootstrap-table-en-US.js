/**
 * Bootstrap Table English translation
 * Author: Zhixin Wen<wenzhixin2010@gmail.com>
 */
(function ($) {
    'use strict';

    $.fn.bootstrapTable.locales['en-US'] = {
        formatLoadingMessage: function () {
            return '<div align="center" style="padding:10px;"><img src="'+base_url+'assets/img/loading-bar-19x15.gif" /></div>';
        },
        formatRecordsPerPage: function (pageNumber) {
            return pageNumber + ' baris per halaman';
        },
        formatShowingRows: function (pageFrom, pageTo, totalRows) {
            return 'Menampilkan ' + pageFrom + ' ke ' + pageTo + ' dari ' + totalRows + ' baris';
        },
        formatSearch: function () {
            return 'Cari';
        },
        formatNoMatches: function () {
            return '<div align="center" style="color:red;">Tidak ada data ditemukan</div>';
        },
        formatPaginationSwitch: function () {
            return 'Tampilkan/sembunyikan paginasi';
        },
        formatRefresh: function () {
            return 'Refresh';
        },
        formatToggle: function () {
            return 'Beralih';
        },
        formatColumns: function () {
            return 'Kolom';
        },
        formatAllRows: function () {
            return 'Semua';
        }
    };

    $.extend($.fn.bootstrapTable.defaults, $.fn.bootstrapTable.locales['en-US']);

})(jQuery);