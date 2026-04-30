/**
 * modalEffects.js v1.0.0
 * http://tympanus.net/Development/ModalWindowEffects/
 *
 * Licensed under the MIT license.
 * http://www.opensource.org/licenses/mit-license.php
 * 
 * Copyright 2013, Codrops
 * http://www.codrops.com
 */
// var ModalEffects = (function() {

// 	function init() {

// 		var overlay = document.querySelector( '.md-overlay' );

// 		[].slice.call( document.querySelectorAll( '.md-trigger' ) ).forEach( function( el, i ) {

// 			var modal = document.querySelector( '#' + el.getAttribute( 'data-modal' ) ),
// 				close = modal.querySelector( '.md-close' );

// 			function removeModal( hasPerspective ) {
// 				classie.remove( modal, 'md-show' );

// 				if( hasPerspective ) {
// 					classie.remove( document.documentElement, 'md-perspective' );
// 				}
// 			}

// 			function removeModalHandler() {
// 				removeModal( classie.has( el, 'md-setperspective' ) ); 
// 			}

// 			el.addEventListener( 'click', function( ev ) {
// 				classie.add( modal, 'md-show' );
// 				overlay.removeEventListener( 'click', removeModalHandler );
// 				overlay.addEventListener( 'click', removeModalHandler );

// 				if( classie.has( el, 'md-setperspective' ) ) {
// 					setTimeout( function() {
// 						classie.add( document.documentElement, 'md-perspective' );
// 					}, 25 );
// 				}
// 			});

// 			close.addEventListener( 'click', function( ev ) {
// 				ev.stopPropagation();
// 				removeModalHandler();
// 			});

// 		} );

// 	}

// 	init();

// })();

function showMdPopupNotif(judul,isi,rgb,callback) {
	$('#popupNotif').removeClass('md-show');
	if (judul.length > 0) {
		$('#popupNotifJudul').text(judul);
	}
	$('#popupNotifIsi').html(isi);
	$('.md-overlay').css('background', 'rgba('+rgb+',.6)');
	$('#popupNotif .md-content').css('background', 'rgb('+rgb+')');
	$('#popupNotif').addClass('md-show');
	if (typeof callback === 'function') {
		$(document).off('click.bycall', '#popupNotif .md-close');
		$(document).on('click.bycall', '#popupNotif .md-close', function(event) {
			event.preventDefault();
			callback();
		});
	}
}
/**
 * by Nanda W
 * parameters : {
 *   judul: 'string', default: 'PENGUMUMAN'
 *   isi: 'string', default: ''
 *   warna: 'green|yellow|red|blue|grey', default: 'grey'
 * }
 * callback : a function will call on OK button click
 */

function showMdPopupAlert(parameters,callback) {
	$('#popupNotif').removeClass('md-show');
	if (typeof parameters.judul !== 'undefined') {
		$('#popupNotifJudul').text(parameters.judul);
	}
	if (typeof parameters.isi !== 'undefined') {
		$('#popupNotifIsi').html(parameters.isi);
	}
	var rgb = '66,66,66'
	if (typeof parameters.warna !== 'undefined') {
		switch (parameters.warna) {
			case 'green' : rgb = '56,142,60'; break;
			case 'yellow' : rgb = '249,168,37'; break;
			case 'red' : rgb = '198,40,40'; break;
			case 'blue' : rgb = '25,118,210'; break;
			default : rgb = '66,66,66'; break;
		}
	}
	$('.md-overlay').css('background', 'rgba('+rgb+',.6)');
	$('#popupNotif .md-content').css('background', 'rgb('+rgb+')');
	$('#popupNotif').addClass('md-show');
	if (typeof callback === 'function') {
		$(document).off('click.bycall', '#popupNotif .md-close');
		$(document).on('click.bycall', '#popupNotif .md-close', function(event) {
			event.preventDefault();
			callback();
			$('#popupNotif').removeClass('md-show');
		});
	}
}
/**
 * by Nanda W
 * parameters : {
 *   judul: 'string', default: 'KONFIRMASI'
 *   isi: 'string', default: ''
 *   warna: 'green|yellow|red|blue|grey', default: 'grey'
 *   button: 'string', text button OK, default: 'OK'
 * }
 * callback : a function will call on OK button click
 */

function showMdPopupConfirm(parameters,callback) {
	$('#popupConfirm').removeClass('md-show');
	if (typeof parameters.judul !== 'undefined') {
		$('#popupConfirmJudul').text(parameters.judul);
	}
	if (typeof parameters.isi !== 'undefined') {
		$('#popupConfirmIsi').html(parameters.isi);
	}
	if (typeof parameters.button !== 'undefined') {
		$('#popupConfirmOK').html(parameters.button);
	}
	var rgb = '66,66,66'
	if (typeof parameters.warna !== 'undefined') {
		switch (parameters.warna) {
			case 'green' : rgb = '56,142,60'; break;
			case 'yellow' : rgb = '249,168,37'; break;
			case 'red' : rgb = '198,40,40'; break;
			case 'blue' : rgb = '25,118,210'; break;
			default : rgb = '66,66,66'; break;
		}
	}
	$('.md-overlay').css('background', 'rgba('+rgb+',.6)');
	$('#popupConfirm .md-content').css('background', 'rgb('+rgb+')');
	$('#popupConfirm').addClass('md-show');
	if (typeof callback === 'function') {
		$(document).off('click.bycall', '#popupConfirmOK');
		$(document).on('click.bycall', '#popupConfirmOK', function(event) {
			event.preventDefault();
			callback();
			$('#popupConfirm').removeClass('md-show');
		});
	}
}

function showNotifLab(sod, isiNotif, noRm) {
	var dataSod = JSON.parse(sod);
	var dataIsi = JSON.parse(isiNotif);
	var dataRm = JSON.parse(noRm);

	var uniqueSod = [...new Set(dataSod)];
	var uniqueIsi = [...new Set(dataIsi)];
	var uniqueRm = [...new Set(dataRm)];


	//Mengembangkan senyuman akan membawa keberuntungan
	for (let i = 0; i < uniqueSod.length; i++) {
		if(uniqueSod[i] != undefined && uniqueIsi[i] != undefined  && uniqueRm[i] != undefined )
		supportToastr.info('','<div>'+uniqueIsi[i]+'</div><div><button type="button" id="okBtnNotifLab" class="btn btn-primary" onclick=redirectPelayananPenunjang('+uniqueSod[i]+') >Lihat</button><button type="button" id="okBtnNotifLab" onclick=clearNotif('+uniqueSod[i]+') class="btn btn-warning">Stop</button></div>',options);
	};
}

/* add by Ardhitya Wiedha Irawan | Sebagai loading default,  tidak perlu definisi per halaman*/
function showSystemLoading(msg){
	if (typeof msg !== 'undefined') {
		$(".label-system-loading").html(msg);
	}else{
		$(".label-system-loading").html('Loading...');
	}
	$("#system-loading").modal("show");
}

function hideSystemLoading(){
	$("#system-loading").modal("hide");	
}

$(document).ready(function() {
	$(document).on('click', '.md-modal .md-close', function(event) {
		event.preventDefault();
		$('.md-modal').removeClass('md-show');
	});
});