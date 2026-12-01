$(document).ready(function() {
    "use strict";

    $.fn.editable.defaults.mode = 'inline';

    $.ajaxSetup({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
    });

    $('.schedule-date').editable();
});