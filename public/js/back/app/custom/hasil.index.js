function setPass(id, domID)
{
    var pass = 0;

    if ($(domID).is(':checked')) {
        pass = 1;
    }  

    $.ajax({
        type    : 'GET',
        url     : '/panel/rekap/hasil/atur/kelulusan/'+id+'/'+pass,
        cache   : false,
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}