function publishPartner(ID){
    $.ajax({
        type    : 'POST',
        url     : '/panel/mitra/publish',
        data    : { id: ID, checked: true, _token: $('meta[name="csrf-token"]').attr('content') },
        cache   : false,
        success : function(data) {
            $("#status-sp-"+ID).html(data);
            $("#status-sp-"+ID).removeClass('label-danger');
            $("#status-sp-"+ID).addClass('label-success');
            $("#status-sp-"+ID).effect("pulsate", { times: "1" }, 3000);
            $("#pilihan-status-berita").html("<a href='#' class='dropdown-item' onclick='suspendPartner("+ ID +"); return false;'>Berhentikan mitra ini</a>");
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

function suspendPartner(ID){
    $.ajax({
        type    : 'POST',
        url     : '/panel/mitra/publish',
        data    : { id: ID, checked: false, _token: $('meta[name="csrf-token"]').attr('content') },
        cache   : false,
        success : function(data) {
            $("#status-sp-"+ID).html(data);
            $("#status-sp-"+ID).removeClass('label-success');
            $("#status-sp-"+ID).addClass('label-danger');
            $("#status-sp-"+ID).effect("pulsate", { times: "1" }, 3000);
            $("#pilihan-status-berita").html("<a href='#' class='dropdown-item' onclick='publishPartner("+ ID +"); return false;'>Terbitkan mitra ini</a>");
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}