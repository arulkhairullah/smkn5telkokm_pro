$(document).ready(function() {
    "use strict";

    $.fn.editable.defaults.mode = 'inline';

    $.fn.editableform.template = '<form class="editableform">'+
    '<div class="control-group">' + 
    '<div><div class="editable-input"></div><div class="editable-buttons"></div></div>'+
    '<div class="editable-error-block"></div>' + 
    '</div>' + 
    '</form>';

    $.fn.editableform.errorGroupClass = 'has-danger';

    $.fn.editableform.errorBlockClass = 'editable-error form-control-feedback text-left';

    $.ajaxSetup({
        headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
    });

    $('.lesson-value').editable({
        validate: function(value) {
            if($.trim(value) == '') return 'Tidak boleh kosong';
        }
    });
});