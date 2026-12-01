<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::domain('app.'.env('APP_DOMAIN'))->group(function () {

    //authentication
    Route::namespace('Auth')->group(function () {
        Route::get('/login',			            'LoginController@showLoginForm')->name('login');
        Route::post('/make/login',		            'LoginController@login');
        Route::get('/password/change',              'ChangePasswordController@showChangePassword')->name('password.change')->middleware('auth');
        Route::put('/password/update',              'ChangePasswordController@updateChangePassword')->name('password.update')->middleware('auth');

        Route::get('/password/reset',    			'ResetPasswordController@reset')->name('password.reset.show');
        Route::post('/password/create/reset',    	'ResetPasswordController@create')->name('password.reset.create');
        Route::get('/password/reset/{token}',		'ResetPasswordController@change')->name('password.reset.change');
        Route::put('/password/reset/ubah/{token}',  'ResetPasswordController@update')->name('password.reset.update');

        Route::post('/login',			            'LoginController@login');
        Route::post('/logout',			            'LoginController@logout')->name('logout');
    });

    Route::group(['namespace' => 'Back', 'as' => 'app.', 'middleware' => 'auth'], function(){
        Route::get('/', 'HomeController@index')->name('root');

        //Relation
        Route::group(['namespace' => 'Relation', 'as' => 'relation.'], function(){

            Route::get('berita/search',     'NewsController@search')->name('berita.search');
            Route::post('berita/publish',   'NewsController@publish')->name('berita.publish');
            Route::resource('berita',       'NewsController');

        });

        //Shared
        Route::group(['namespace' => 'Shared', 'as' => 'shared.'], function(){
            Route::resource('/pengumuman',              'AnnouncementController');
			Route::post('/pengumuman/publish',          'AnnouncementController@publish')->name('pengumuman.publish');
			Route::get('/pengumuman/add_link/{number}', 'AnnouncementController@addLink')->name('pengumuman.add_link');
			Route::get('/pengumuman/{month}/{year}',    'AnnouncementController@archive')->name('pengumuman.archive');

        });
    });

});

Route::group(['domain' => env('APP_DOMAIN'), 'namespace' => 'Front\Site', 'as' => 'site.'], function(){

    Route::get('/',                             'HomeController@index')->name('root');
    Route::get('/beranda',                      'HomeController@index')->name('home');
    Route::get('/profil/sekolah',               'ProfileController@school')->name('profile.school');
    Route::get('/profil/struktur_organisasi',   'ProfileController@organization')->name('profile.organization');
    Route::get('/link/{code}',                  'Information\LinkController@go')->name('goto.link');

    Route::group(['prefix' => 'bagian', 'namespace' => 'Unit'], function(){
        Route::get('/tata_usaha',                   'AdministrationController@index')->name('administration.index');
        Route::get('/tata_usaha/tenaga/pendidik',   'AdministrationController@teacher')->name('administration.teacher');
        Route::get('/kurikulum',                    'CurriculumController@index')->name('curriculum.index');
        Route::get('/kesiswaan',                    'StudentController@index')->name('student.index');
        Route::get('/kesiswaan/tata_tertib_siswa',  'StudentController@rule')->name('student.rule');
        Route::get('/kesiswaan/osis',               'StudentController@osis')->name('student.osis');
        Route::get('/kesiswaan/ekstrakurikuler',    'StudentController@extracurricular')->name('student.extracurricular');
        Route::get('/sarana_prasarana',             'FacilityController@index')->name('facility.index');
        Route::get('/humas',                        'RelationController@index')->name('relation.index');
        Route::get('/humas/prakerin',               'RelationController@prakerin')->name('relation.prakerin');
    });

    Route::group(['prefix' => 'keahlian'], function(){
        Route::get('/teknik_jaringan_akses',    'VocationalController@tja')->name('vocational.tja');
        Route::get('/rekayasa_perangkat_lunak', 'VocationalController@rpl')->name('vocational.rpl');
        Route::get('/multimedia',               'VocationalController@mm')->name('vocational.mm');
    });

    Route::group(['prefix' => 'informasi', 'namespace' => 'Information'], function(){
        Route::get('/berita',                   'NewsController@index')->name('news.index');
        Route::get('/berita/{slug}',            'NewsController@show')->name('news.show');
        Route::get('/berita/arsip/{year}',      'NewsController@archive')->name('news.archive');
        Route::get('/berita/kategori/{tag}',    'NewsController@tag')->name('news.tag');
        Route::get('/pengumuman',               'AnnouncementController@index')->name('announcement.index');
        Route::get('/peta_situs',               'SiteMapController@index')->name('sitemap.index');
        Route::get('/link_terkait',             'RelatedLinkController@index')->name('related_link.index');
        Route::get('/faq',                      'FAQController@index')->name('faq.index');
    });

    Route::get('/kontak',   'ContactController@index')->name('contact');

});
