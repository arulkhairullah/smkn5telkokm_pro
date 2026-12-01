jQuery(document).ready(function() {
  //set class name button curently
  setPublishNav();
});

function setPublishNav(){
  jQuery('nav#primary-menu li#menu-'+window.siteNav).addClass('current');
  if( window.siteSubNav.length != 0 ){
    jQuery('div#list-tab a#list-'+window.siteSubNav).addClass('active');
  }
}