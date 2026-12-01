$(document).ready(function() {
    jQuery('#news-date-archive').datepicker({
        format: "d/mm/yyyy",
        orientation: 'auto bottom',
        autoclose: true,
        todayHighlight: true
    });
});

function showRecap(domID){
    var input       = $('#news-date-archive');
    var hasInput    = $(input).val().trim() != '';

    if(hasInput){
        var mmYYYY  = $(input).val();
        var arr     = mmYYYY.split('/');
        var day     = arr[0];
        var month   = arr[1];
        var year    = arr[2];

        $(domID).attr('href', '/panel/daftar/ulang/rekap/'+day+'/'+month+'/'+year);
        $(domID).click();
    }else{
        alert('Pilih bulan dan tahun!');
    }
    return false;
}

function showDailyReport(domID){
    var input       = $('#news-date-archive');
    var hasInput    = $(input).val().trim() != '';

    if(hasInput){
        var mmYYYY  = $(input).val();
        var arr     = mmYYYY.split('/');
        var day     = arr[0];
        var month   = arr[1];
        var year    = arr[2];

        $(domID).attr('href', '/panel/daftar/ulang/laporan/harian/'+day+'/'+month+'/'+year);
        $(domID).click();
    }else{
        alert('Pilih bulan dan tahun!');
    }
    return false;
}