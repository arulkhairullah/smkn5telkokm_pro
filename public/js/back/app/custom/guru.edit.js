window.teacherDOM = 0;

function addLesson(){
    window.teacherDOM++;

    $.ajax({
        type    : 'GET',
        url     : '/panel/profil/guru/lesson/'+window.teacherDOM+'/add',
        cache   : false,
        success : function(data) {
            $("#teacher-add-lesson").append(data);
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });

    return false;
}

function removeLesson(domID){
    $("#teacher-add-lesson-"+domID).remove();
    return false;
}
