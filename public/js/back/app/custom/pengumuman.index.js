$(document).ready(function() {
    jQuery('#announcement-date-archive').datepicker({
        format: "mm/yyyy",
        startView: 1,
        minViewMode: 1,
        maxViewMode: 2,
        orientation: 'auto bottom',
        autoclose: true,
        todayHighlight: true
    });
});

function showArchive(domID){
    var input       = $('#announcement-date-archive');
    var hasInput    = $(input).val().trim() != '';

    if(hasInput){
        var mmYYYY  = $(input).val();
        var arr     = mmYYYY.split('/');
        var month   = arr[0];
        var year    = arr[1];

        $(domID).attr('href', '/panel/pengumuman/'+month+'/'+year);
        $(domID).click();
    }else{
        alert('Pilih bulan dan tahun!');
    }
    return false;
}