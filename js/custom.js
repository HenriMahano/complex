"use strict";

$(document).ready(function () {

    // Sidebar
    $('#sidebarCollapse').on('click', function () {
        $('#sidebar').toggleClass('active');
    });

    // Tooltips
    if ($.fn.tooltip) {
        $('[data-toggle="tooltip"]').tooltip();
    }

});

/* Scrollbar */
if (document.querySelector('#sidebar') && typeof PerfectScrollbar !== 'undefined') {
    new PerfectScrollbar('#sidebar');
}
