function getSchoolCity(domID){
    if (domID == 'blank') {
        setBlankSchoolCity();

        return false;
    }else{
        $.ajax({
            type    : 'GET',
            url     : '/panel/siswa/form/awal/kota/sekolah/'+domID,
            cache   : false,
            success : function(data) {
                $("#select-cities").html(data);
                $("#students-school-city-id").animate({backgroundColor:'#00c292'}, 200)
                                        .effect("pulsate", { times:1 }, 900)
                                        .delay(200)
                                        .animate({backgroundColor:'none'}, 200);
            },
            error 	: function(xhr, data){
                alert( "Request failed: " + data );
            }
        });
    }
}

function getCity(domID){
    if (domID == 'blank') {
        setBlankCity();
        setBlankDistrict();
        setBlankVillage();

        return false;
    }else{
        $.ajax({
            type    : 'GET',
            url     : '/panel/siswa/form/awal/kota/'+domID,
            cache   : false,
            success : function(data) {
                $("#select-cities").html(data);
                $("#students-city-id").animate({backgroundColor:'#00c292'}, 200)
                                        .effect("pulsate", { times:1 }, 900)
                                        .delay(200)
                                        .animate({backgroundColor:'none'}, 200);

                setBlankDistrict();
                setBlankVillage();
            },
            error 	: function(xhr, data){
                alert( "Request failed: " + data );
            }
        });
    }
}

function getDistrict(domID){
    if (domID == 'blank') {
        setBlankDistrict();
        setBlankVillage();
        
        return false;
    } else {
        $.ajax({
            type    : 'GET',
            url     : '/panel/siswa/form/awal/kec/'+domID,
            cache   : false,
            success : function(data) {
                $("#select-districts").html(data);
                $("#students-district-id").animate({backgroundColor:'#00c292'}, 200)
                                            .effect("pulsate", { times:1 }, 900)
                                            .delay(200)
                                            .animate({backgroundColor:'none'}, 200);
                
                setBlankVillage();
            },
            error 	: function(xhr, data){
                alert( "Request failed: " + data );
            }
        });
    }
}

function getVillage(domID){
    if (domID == 'blank') {
        setBlankVillage();

        return false;
    } else {
        $.ajax({
            type    : 'GET',
            url     : '/panel/siswa/form/awal/desa/'+domID,
            cache   : false,
            success : function(data) {
                $("#select-villages").html(data);
                $("#students-village-id").animate({backgroundColor:'#00c292'}, 200)
                                            .effect("pulsate", { times:1 }, 900)
                                            .delay(200)
                                            .animate({backgroundColor:'none'}, 200);
            },
            error 	: function(xhr, data){
                alert( "Request failed: " + data );
            }
        });
    }
}

function setBlankSchoolCity(){
    $.ajax({
        type    : 'GET',
        url     : '/panel/siswa/form/awal/blank/kota/sekolah',
        cache   : false,
        success : function(data) {
            $("#select-cities").html(data);
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

function setBlankCity(){
    $.ajax({
        type    : 'GET',
        url     : '/panel/siswa/form/awal/blank/kota',
        cache   : false,
        success : function(data) {
            $("#select-cities").html(data);
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

function setBlankDistrict(){
    $.ajax({
        type    : 'GET',
        url     : '/panel/siswa/form/awal/blank/kec',
        cache   : false,
        success : function(data) {
            $("#select-districts").html(data);
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

function setBlankVillage(){
    $.ajax({
        type    : 'GET',
        url     : '/panel/siswa/form/awal/blank/desa',
        cache   : false,
        success : function(data) {
            $("#select-villages").html(data);
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

window.achievementDOM = 50;

function addAchievement(){
    window.achievementDOM++;

    $.ajax({
        type    : 'GET',
        url     : '/panel/siswa/form/awal/achievement/'+window.achievementDOM,
        cache   : false,
        success : function(data) {
            $("#form-achievements").append(data);
        },
        error 	: function(xhr, data){
            alert( "Request failed: " + data );
        }
    });
}

function removeAchievement(numb){
    $('#add-form-achievement-'+numb).remove();
}
