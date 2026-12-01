jQuery(document).ready(function(){
	setAppNav();
});

function setAppNav(){
	jQuery('li#sidebar-'+window.appSidebar).addClass("active");
	jQuery('li#sidebar-'+window.appSidebar+' ul').addClass("in");
	jQuery('li#submenu-'+window.appSubmenu).addClass("active");
	jQuery('li#submenu-'+window.appSubmenu+' a').addClass("active");
}
