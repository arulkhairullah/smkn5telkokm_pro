$(document).scannerDetection({
    timeBeforeScanTest: 200,
    avgTimeByChar: 40,
    endChar: [13], 
    ignoreIfFocusOn: 'input',
	onComplete: function(NISN, qty){
        findStudent(''+NISN);
    }
});

function findStudent(NISN){
    $.ajax({
        type    : 'GET',
        url     : '/panel/pengukur/badan/siswa/find/'+NISN,
        cache   : false,
        beforeSend: function(){
            $("#panel-container").html(htmlAjaxLoading());
        },
        success : function(data) {
            $("#panel-container").html(data);
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

function htmlAjaxLoading(){

    return `<div class="col-md-4">
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <img id="student-loading" src="/images/panel/ajax-loader.gif" alt="Loading...">
            </div>
        </div>
    </div>
    <div class="col-md-4">
    </div>
    `;
}

function getStudentForm(domID){
    $.ajax({
        type    : 'GET',
        url     : '/panel/pengukur/badan/siswa/set_form/'+domID,
        cache   : false,
        success : function(data) {
            $("#student-fields").html(data);
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

function removeStudentForm()
{
    $("#student-fields").html("");
}