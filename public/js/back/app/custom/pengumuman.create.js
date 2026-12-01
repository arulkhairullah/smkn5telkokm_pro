$(document).ready(function() {

    $('#announcement-begindate-archive').datepicker({
        format: "dd/mm/yyyy",
        autoclose: true,
        orientation: 'auto bottom',
        todayHighlight: true
    });

    $('#announcement-enddate-archive').datepicker({
        format: "dd/mm/yyyy",
        autoclose: true,
        orientation: 'auto bottom',
        todayHighlight: true
    });

    if ($("#mymce").length > 0) {
        tinymce.init({
            selector: "textarea#mymce",
            theme: "modern",
            height: 300,
            plugins: [
                "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                "save table contextmenu directionality emoticons template paste textcolor"
            ],
            toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | l      ink image | print preview media fullpage | forecolor backcolor emoticons",

        });
    }
    
});

window.announcementDOM = 0;

function addLink(){
    window.announcementDOM++;

    $.ajax({
        type    : 'GET',
        url     : '/panel/pengumuman/add_link/'+window.announcementDOM,
        cache   : false,
        success : function(data) {
            $("#announcement-add-links").append(data);
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });

    return false;
}

function removeLink(domID){
    $("#announcement-add-link-"+domID).remove();
    return false;
}

window.edit = function() {
    $(".click2edit").summernote()
},

window.save = function() {
    $(".click2edit").summernote('destroy');
}