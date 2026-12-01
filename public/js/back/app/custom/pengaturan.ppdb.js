$(document).ready(function(){
    "use strict";
    $('.js-switch').each(function () {
        new Switchery($(this)[0], $(this).data());
    });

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

function openRegistration(ID, domID){
    swal({   
        title: "Apakah anda yakin?",   
        text: "Melakukan kegiatan ini",   
        type: "warning",   
        showCancelButton: true,   
        confirmButtonColor: "#DD6B55",   
        confirmButtonText: "Ya",   
        cancelButtonText: "Tidak",
    })
    .then(function(result) {
        if (result.value) {
            postOpenRegistration(ID, domID);
        }
    });
}

function openSelectionResult(ID, domID){
    swal({   
        title: "Apakah anda yakin?",   
        text: "Melakukan kegiatan ini",   
        type: "warning",   
        showCancelButton: true,   
        confirmButtonColor: "#DD6B55",   
        confirmButtonText: "Ya",   
        cancelButtonText: "Tidak",
    })
    .then(function(result) {
        if (result.value) {
            postOpenSelectionResult(ID, domID);
        }
    });
}

function postOpenRegistration(ID, domID){
    var register = 0;

    if ($(domID).is(':checked')) {
        register = 1;
    }  

    $.ajax({
        type    : 'POST',
        url     : '/panel/pengaturan/open/registration',
        data    : { id: ID, register: register, _token: $('meta[name="csrf-token"]').attr('content') },
        cache   : false,
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

function postOpenSelectionResult(ID, domID){
    var register = 0;

    if ($(domID).is(':checked')) {
        register = 1;
    }  

    $.ajax({
        type    : 'POST',
        url     : '/panel/pengaturan/open/selection/result',
        data    : { id: ID, register: register, _token: $('meta[name="csrf-token"]').attr('content') },
        cache   : false,
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}