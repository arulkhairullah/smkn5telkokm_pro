$(document).ready(function(){
    "use strict";
    inputMaskInit();
    switcherInit();
    studentAddPayment();
 });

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
        url     : '/panel/daftar/ulang/siswa/find/'+NISN,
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
        url     : '/panel/daftar/ulang/siswa/set_form/'+domID,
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

function setDressSize(ID, size){
    $.ajax({
        type    : 'POST',
        url     : '/panel/daftar/ulang/ukuran/baju',
        data    : { id: ID, size: size, _token: $('meta[name="csrf-token"]').attr('content') },
        cache   : false,
        success : function(data) {
            $("#students-dress-size").animate({backgroundColor:'#00c292'}, 200)
                                    .effect("pulsate", { times:1 }, 900)
                                    .delay(200)
                                    .animate({backgroundColor:'none'}, 200);
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

function studentAddPayment(){
	$("#student-pay-form").submit(function(event) {
		/* stop form from submitting normally */
		event.preventDefault();

		$.ajax({
			type    : "POST",
			url     : $(this).attr('action'),
			data    : $(this).serialize(),
			cache   : false,
			success : function(data) {
				$('#payments-btn-close').click();
				$('#payments-text-amount').val('');
				$('#payments-text-note').val('');
				$('#add-payment-form-message').html('');
				$('#payment-table-list').html(data);
			},
			error 	: function(data){
                if(data.status === 422){
                	var $content = $("<div class='alert alert-danger'><h3 class='text-danger'><i class='fa fa-exclamation-triangle'></i> Perhatian</h3><ul id='add-payment-listing-messages'></ul></div>");
                	$('div#add-payment-form-message').html($content);

                    var json = data.responseJSON;
                    $.each(json.errors, function (key, value) {
                        $('#add-payment-listing-messages').append("<li>"+ value +"</li>");
                    });
                } else {
                	$('div#add-payment-form-message').html('Ada kesalahan pada aplikasi.');
                }
            }
		});
	});
}

function switcherInit(){
    // Switchery
    var elems = Array.prototype.slice.call(document.querySelectorAll('.js-switch'));
    $('.js-switch').each(function () {
        new Switchery($(this)[0], $(this).data());
    });
}

function reRegister(ID, domID){
    var register = 0;

    if ($(domID).is(':checked')) {
        register = 1;
    }  

    $.ajax({
        type    : 'POST',
        url     : '/panel/daftar/ulang/konfirmasi',
        data    : { id: ID, register: register, _token: $('meta[name="csrf-token"]').attr('content') },
        cache   : false,
        success : function(data) {
            $("#re-register-container").html(data);
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

function inputMaskInit(){
    $("#payments-text-amount").inputmask('decimal', { 
        rightAlign: false,
        groupSeparator: '.',
        autoGroup: true,
        unmaskAsNumber: true,
        removeMaskOnSubmit: true
    });
}

function deletePayment(ID){
    swal({   
        title: "Apakah anda yakin?",   
        text: "Anda akan menghapus pembayaran ini",   
        type: "warning",   
        showCancelButton: true,   
        confirmButtonColor: "#DD6B55",   
        confirmButtonText: "Ya",   
        cancelButtonText: "Tidak",
    })
    .then(function(result) {
        if (result.value) {
            deleteCurrentPayment(ID);
        }
    });
}

function deleteCurrentPayment(ID){
    $.ajax({
        type    : 'POST',
        url     : '/panel/daftar/ulang/pembayaran',
        data    : { id: ID, _token: $('meta[name="csrf-token"]').attr('content') },
        cache   : false,
        success : function(data) {
            $("#payment-table-list").html(data);
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

function detailPayment(ID){
    $.ajax({
        type    : 'GET',
        url     : '/panel/daftar/ulang/pembayaran/lihat/'+ID,
        cache   : false,
        success : function(data) {
            $("#student-payment-detail-content").html(data);
            $('#student-payment-detail').modal('show');
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    }); 
}