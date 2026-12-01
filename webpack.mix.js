const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js([
        'public/js/back/login/jquery-3.2.1.min.js',
        'public/js/back/login/animsition.min.js',
        'public/js/back/login/popper.js',
        'public/js/back/login/bootstrap.min.js',
        'public/js/back/login/main.js',
        ], 'public/js/login.js')
   .styles([
        'public/css/back/login/bootstrap.min.css',
        'public/css/back/login/font-awesome.min.css',
        'public/css/back/login/material-design-iconic-font.min.css',
        'public/css/back/login/animate.css',
        'public/css/back/login/hamburgers.min.css',
        'public/css/back/login/util.css',
        'public/css/back/login/main.css',
        ], 'public/css/login.css')
     .autoload({
          jquery: ['$', 'window.jQuery',"jQuery","window.$","jquery","window.jquery"]
     });

