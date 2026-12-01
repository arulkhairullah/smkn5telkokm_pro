function publishNews(ID){
    $.ajax({
        type    : 'POST',
        url     : '/berita/publish',
        data    : { id: ID, checked: true, _token: $('meta[name="csrf-token"]').attr('content') },
        cache   : false,
        success : function(data) {
            $("#status-sp-"+ID).html(data);
            $("#status-sp-"+ID).removeClass('label-danger');
            $("#status-sp-"+ID).addClass('label-success');
            $("#status-sp-"+ID).effect("pulsate", { times: "1" }, 3000);
            $("#pilihan-status-berita").html("<a href='#' class='dropdown-item' onclick='suspendNews("+ ID +"); return false;'>Berhentikan berita ini</a>");
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

function suspendNews(ID){
    $.ajax({
        type    : 'POST',
        url     : '/berita/publish',
        data    : { id: ID, checked: false, _token: $('meta[name="csrf-token"]').attr('content') },
        cache   : false,
        success : function(data) {
            $("#status-sp-"+ID).html(data);
            $("#status-sp-"+ID).removeClass('label-success');
            $("#status-sp-"+ID).addClass('label-danger');
            $("#status-sp-"+ID).effect("pulsate", { times: "1" }, 3000);
            $("#pilihan-status-berita").html("<a href='#' class='dropdown-item' onclick='publishNews("+ ID +"); return false;'>Terbitkan berita ini</a>");
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}
