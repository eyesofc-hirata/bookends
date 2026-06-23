/*
 hook-device
*/
(function(){
	var u=navigator.userAgent.toLowerCase(),c='';
	if(u.match(/iphone|ipod|android/)&&u.indexOf('mobile')!=-1){
		document.write('<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1,minimum-scale=1,user-scalable=no">');
		c+='dev-sp dev-sd';
	}else if(u.match(/ipad/)||u.match(/android/)&&u.indexOf('mobile')==-1){
		document.write('<meta name="viewport" content="width=1024">');
		c+='dev-tb dev-sd';
	}else{
		document.write('<meta name="viewport" content="width=1024">');
		c+='dev-pc';
	}
	var _html = document.getElementsByTagName('html')[0];
	_html.setAttribute('class',c);
}());

/*
 hook-browser.js
*/
(function(){
	var ua = navigator.userAgent.toLowerCase();
	var ver = navigator.appVersion.toLowerCase();

	// IE(not11)
	var isMSIE = (ua.indexOf('msie') > -1) && (ua.indexOf('opera') == -1);
	// IE6
	var isIE6 = isMSIE && (ver.indexOf('msie 6.') > -1);
	// IE7
	var isIE7 = isMSIE && (ver.indexOf('msie 7.') > -1);
	// IE8
	var isIE8 = isMSIE && (ver.indexOf('msie 8.') > -1);
	// IE9
	var isIE9 = isMSIE && (ver.indexOf('msie 9.') > -1);
	// IE10
	var isIE10 = isMSIE && (ver.indexOf('msie 10.') > -1);
	// IE11
	var isIE11 = (ua.indexOf('trident/7') > -1);
	// IE
	var isIE = isMSIE || isIE11;
	// Edge
	var isEdge = (ua.indexOf('edge') > -1);
	// Google Chrome
	var isChrome = (ua.indexOf('chrome') > -1) && (ua.indexOf('edge') == -1);
	// Firefox
	var isFirefox = (ua.indexOf('firefox') > -1);
	// Safari
	var isSafari = (ua.indexOf('safari') > -1) && (ua.indexOf('chrome') == -1);
	// Opera
	var isOpera = (ua.indexOf('opera') > -1);

	/* addclass */
	var _html = document.getElementsByTagName('html')[0];
	var cls = _html.getAttribute('class');
	var c = 'browser-unsupported';

	if(isIE) {
		c = 'browser-ie';
	}
	if(isIE6) {
		c = 'browser-ie browser-ie6';
	}
	if(isIE7) {
		c = 'browser-ie browser-ie7';
	}
	if(isIE8) {
		c = 'browser-ie browser-ie8';
	}
	if(isIE9) {
		c = 'browser-ie browser-ie9';
	}
	if(isIE10) {
		c = 'browser-ie browser-ie10';
	}
	if(isIE11) {
		c = 'browser-ie browser-ie11';
	}
	if(isEdge) {
		c = 'browser-ie browser-edge';
	}
	if(isChrome) {
		c = 'browser-chrome';
	}
	if(isFirefox) {
		c = 'browser-firefox';
	}
	if(isSafari) {
		c = 'browser-safari';
	}
	if(isOpera) {
		c = 'browser-opera';
	}
	_html.setAttribute('class',cls + ' ' + c);
}());

/*
 hook-os
*/
(function(){
	var _html = document.getElementsByTagName('html')[0];
	var cls = _html.getAttribute('class');
	var c = 'browser-unsupported';
	if (navigator.userAgent.indexOf('Win') > 0) {
		c = 'os-win';
	} else if (navigator.userAgent.indexOf('Mac') > 0){
		c = 'os-mac';
	}
	_html.setAttribute('class',cls + ' ' + c);
}());
