 <style>
	body { overflow: hidden; }
	#slideContainer { min-height: 500px; }
	.row { width: 100%; margin: 0; }
	.item { padding: 10px 40px; }
	.span6 { width: 46%; }
	.main-table { margin: auto; width: 100%; table-layout: fixed; }
	.status-resep-left, .status-resep-right { width: 100%; }
	.table th { line-height: 20px; text-align: center; vertical-align: middle; font-size: 1.5vw; color: #FFF; background-color: #333; white-space: nowrap; }
	.table td { font-size: 2em; line-height: 2em; font-weight: bold; /* white-space: nowrap; text-overflow: ellipsis; */ overflow: hidden; vertical-align: top; font-family: /*'Pathway Gothic One',*/ sans-serif; }
	td:nth-child(2) { font-size: 2.4em; line-height: 1.6em; }
	.even { background-color: #C5E8F8; }
	#jamDigital { font-family: 'Verdana', serif; font-size: 4vw; text-align: right; font-weight: bold; position: fixed; top: 40px; width: 100%; opacity: 0.8; right: 150px; }
	.halaman { padding: 10px 0; font-size: 1.13vw; font-style: italic; font-weight: bold; }
	#loading { width: 100%; position: absolute; left: 50px; margin-left: -64px; top: 200px; }
	#container-isi { -webkit-transition: all 1s ease; -moz-transition: all 1s ease; -ms-transition: all 1s ease; -o-transition: all 1s ease; transition: all 1s ease; }
	.th{
		font-size: 9px;
	}
	.ccol{
		background-color: #5bc0de;
	}
</style>
<link rel="stylesheet" href="<?php echo base_url('assets/plugins/sweetalert2/bootstrap-4.min.css') ?>">

<div class="" style="width:100%; overflow: hidden;">
	<table id="header-table" class="table table-bordered main-table">
	<thead>
			<tr>
				<th style="font-size: 17px; width:5%">Kamar OK</th>
				<th style="font-size: 17px; width:15%">Pasien / Tindakan / DPJP OPR & ANS</th>
				<th style="font-size: 17px; width:5%">Rencana Durasi</th>
				<th style="font-size: 17px; width:5%">Total Durasi</th>
				<th style="font-size: 17px; width:5%">Kirim Bangsal</th>
				<th style="font-size: 17px; width:5%">Terima OK</th>
				<th style="font-size: 17px; width:5%">Sign IN</th>
				<th style="font-size: 17px; width:5%">Time OUT</th>
				<th style="font-size: 17px; width:5%">Sign OUT</th>
				<th style="font-size: 17px; width:5%">Selesai OK</th>
			</tr>
		</thead>
		<tbody>
			

			
		</tbody>
	</table>
	<div id="container-wrapper" style="overflow: hidden; position: absolute;">
		<div id="container-isi" class="hide" style="position: absolute; width: 100%; overflow: hidden;">
			<table id="tbl-isi" class="table main-table">
				<colgroup>
					<col style="width:5%">
					<col style="width:15%">
					<col style="width:5%">
					<col style="width:5%">
					<col style="width:5%">
					<col style="width:5%">
					<col style="width:5%">
					<col style="width:5%">
					<col style="width:5%">
					<col style="width:5%">
				</colgroup>
				<tbody>
				</tbody>
			</table>
		</div>
	</div>
</div>

<div class="modalContainer">
	<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
		<div class="spinner"></div>
		<div class="div-notif">
			<span id="loading-notif" class="label label-important">Mengupdate data ...</span>
		</div>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url('assets/plugins/sweetalert2/sweetalert2.min.js') ?>"></script>
<script>
	var row_interval = 10000; // per seribu detik
	var reload_interval = 50000; // per seribu detik
	var reload_interval_at_end = 4000; // per seribu detik
	var reload_page_interval = 1500000; // per seribu detik
	var enable_auto_reload = false;
	var maxpage = 1;
	var maskHeight = $(document).height();
	var maskWidth = $('#header-table').width();
	var ydiff = rnum = 0;
	var list_room = '<?php echo $kode_divisi ?>';

	$(document).ready(function() {
		$('#container-wrapper').css({
			'width': maskWidth,
			'height': maskHeight
		});
		loadKerusakan();

		$(document).on('click', 'tr', function(event) {
			
		});
	});

	function initAll() {}
	function animateTable() {
		var h = $('#tbl-isi tr').eq(rnum).height();
		ydiff += 500;
		rnum++;
		$('#container-isi').css({
			'-webkit-transform':'translate(0,-'+ydiff+'px)',
			'-ms-transform':'translate(0,-'+ydiff+'px)',
			'transform':'translate(0,-'+ydiff+'px)'
		});
		var v = $('#tbl-isi').outerHeight() + $('#tbl-isi').offset().top;
		var vp = $(window).height();
		if (v < vp) {
			setTimeout(function() { window.location = location.href.replace('#','');}, reload_interval_at_end);
		} else {
			setTimeout(function() { animateTable();}, row_interval);
		}
	}

	function loadKerusakan() {
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_ruangan_ok') ?>",
			type: 'POST',
			dataType: 'json',
		 	data: {
				r : list_room
			},
			cache: false,
			beforeSend: function() {
				Swal.fire({
					title: 'Mohon Menunggu...',
					html: 'Sedang Proses Mengambil Data',
					allowEscapeKey: false,
					showConfirmButton: false,
					allowOutsideClick: false,
					didOpen: () => {
						Swal.showLoading()
					}
				})
			}
		})
		.done(function(respon) {
			swal.close();
			if (respon) {
				var numrows = respon.length;
				var speed = numrows > 0 ? numrows/5 : 1;
				var $tabel = $('table#tbl-isi tbody');
				var date_part = '';
				$tabel.empty();
				var rows = '', oe = 'odd';
				$.each(respon['data'], function(r, vt) {
					nama_rm = '';
					nama_pasien = '';
					diagnosa = '';
					tgl_mulai = '';
					tgl_selesai = '';
					posisi = '';
					ruangan = '';
					nama_dokter = '';
					nama_dokter_o = '';

					edurasi_durasi = '-';
					edurasi_total = '-';
					edurasi_bangsal = '-';
					edurasi_terimaok = '-';
					edurasi_signin = '-';
					edurasi_timeout = '-';
					edurasi_signout = '-';
					edurasi_selesaiok = '-';
					estatus_color = '0';

					if (typeof vt.STATUS_POSISI != 'undefined' && vt.STATUS_POSISI) {
						estatus_color += vt.STATUS_POSISI;
					}
					if (typeof vt.NOMR != 'undefined' && vt.NOMR) {
						diagnosa += '[ '+vt.NOMR + ' - ';
					}
					if (typeof vt.NAMA_PASIEN != 'undefined' && vt.NAMA_PASIEN) { 
						stringArray   = vt.NAMA_PASIEN.toUpperCase().split(/(\s+)/);
						nma_inisial = '';
						$.each(stringArray, function (index2, value2) {
							if(typeof value2 != 'undefined' && value2){
								if(value2 != ' '){
									diagnosa += value2.substr(0, 1);
								}
							}
						});
						diagnosa += ' ] '
					}
					if (typeof vt.TINDAKAN != 'undefined' && vt.TINDAKAN) { 
						nama_tindakan_o =  vt.TINDAKAN;
						myArray = nama_tindakan_o.split("|");
						if(myArray.length>1){
							$.each(myArray, function(r2, vt2) {
								diagnosa += r2+1 +'] '+vt2+' ';
							});
						}else{
							diagnosa +=  vt.TINDAKAN;
						}
					}
					if (typeof vt.NAME_DOKTER != 'undefined' && vt.NAME_DOKTER) {
						nama_dokter_o = vt.NAME_DOKTER;
						myArray = nama_dokter_o.split("|");
						if(myArray.length >1){
							new_arr = Array.from(new Set(myArray));
							diagnosa +=  '<br>[ OPR';
							$.each(new_arr, function(r2, vt2) {
								diagnosa += ' - '+vt2;
							});
							diagnosa +=  ']';
						}else{
							diagnosa +=  '<br>[ OPR - '+nama_dokter_o+' ] ';
						}
					}
					if (typeof vt.NAME_DOKTER_ANES != 'undefined' && vt.NAME_DOKTER_ANES) { 
						nama_dokter_o = vt.NAME_DOKTER_ANES;
						myArray = nama_dokter_o.split("|");
						if(myArray.length >1){
							new_arr = Array.from(new Set(myArray));
							diagnosa +=  '<br>[ ANS';
							$.each(new_arr, function(r2, vt2) {
								diagnosa += ' - '+vt2;
							});
							diagnosa +=  ']';
						}else{
							diagnosa +=  '<br>[ ANS - '+nama_dokter_o+' ] ';
						}
					}
					if (typeof vt.NAME_PERAWAT != 'undefined' && vt.NAME_PERAWAT) { 
						nama_dokter_o = vt.NAME_PERAWAT;
						myArray = nama_dokter_o.split("|");
						if(myArray.length >1){
							new_arr = Array.from(new Set(myArray));
							diagnosa +=  '<br>[ PRW';
							$.each(new_arr, function(r2, vt2) {
								diagnosa += ' - '+vt2;
							});
							diagnosa +=  ']';
						}else{
							diagnosa +=  '<br>[ PRW - '+nama_dokter_o+' ] ';
						}
					}
					if (typeof vt.NAME_DOKTER != 'undefined' && vt.NAME_DOKTER) { 
						nama_dokter_o =  vt.NAME_DOKTER;
						myArray = nama_dokter_o.split("|");
						$.each(myArray, function(r2, vt2) {
							nama_dokter += r2+1 +') '+vt2+'<br>';
						});
					}

					if (typeof vt.DURASI_JAM != 'undefined' && vt.DURASI_JAM) { 
						if(parseInt(vt.DURASI_JAM) != 0){
							edurasi_durasi = parseInt(vt.DURASI_JAM)+'j ';
						}
					}
					if (typeof vt.DURASI_MENIT != 'undefined' && vt.DURASI_MENIT) { 
						if(parseInt(vt.DURASI_MENIT) != 0){
							edurasi_durasi = parseInt(vt.DURASI_MENIT)+'m';
						}
					}

					edurasi_total = ffilter_waktu(vt.TOTAL_JAM, vt.TOTAL_MENIT);
					// if (typeof vt.RUANG_OK != 'undefined' && vt.RUANG_OK) { 
					// 	edurasi_bangsal =  vt.RUANG_OK;
					// }
					if (typeof vt.RUANG_OK != 'undefined' && vt.RUANG_OK) { 
						edurasi_terimaok =  vt.RUANG_OK;
					}
					if (typeof vt.SIGNIN != 'undefined' && vt.SIGNIN) { 
						edurasi_signin =  vt.SIGNIN;
					}
					if (typeof vt.DATE_TIMEOUT != 'undefined' && vt.DATE_TIMEOUT) { 
						edurasi_timeout =  vt.DATE_TIMEOUT;
					}
					if (typeof vt.SIGNOUT != 'undefined' && vt.SIGNOUT) { 
						edurasi_signout =  vt.SIGNOUT;
					}
					if (typeof vt.SELESAI_OK != 'undefined' && vt.SELESAI_OK) { 
						edurasi_selesaiok =  vt.SELESAI_OK;
					}
				

					if (typeof vt.ID !== 'undefined') {
						if(vt.TJOPR_TGL_RENCANA_DAY != date_part){
							date_part = vt.TJOPR_TGL_RENCANA_DAY;
							var row = '<tr><td colspan="10" style="text-align: center; background-color: #333; color:#FFF"><b>'+vt.TJOPR_TGL_RENCANA_DAY+'</b></td></tr>';
							row += '<tr id="'+vt.ID+'" class="'+oe+'">';
						}else{
							var row = '<tr id="'+vt.ID+'" class="'+oe+'">';
						}
						// oe = oe == 'odd' ? 'even' : 'odd';
						row += '<td '+filtercolor(estatus_color, 1)+'>'+vt.MKRWT_NAMA+'</td>';
						row += '<td style="font-size: 12px;"'+filtercolor(estatus_color, 1)+'>'+diagnosa+'</td>';
						row += '<td '+filtercolor(estatus_color, 1)+'>'+edurasi_durasi+'</td>';
						row += '<td '+filtercolor(estatus_color, 1)+'>'+edurasi_total+'</td>';
						row += '<td '+filtercolor(estatus_color, 1)+'>'+edurasi_bangsal+'</td>';
						row += '<td '+filtercolor(estatus_color, 2)+'>'+edurasi_terimaok+'</td>';
						row += '<td '+filtercolor(estatus_color, 3)+'>'+edurasi_signin+'</td>';
						row += '<td '+filtercolor(estatus_color, 4)+'>'+edurasi_timeout+'</td>';
						row += '<td '+filtercolor(estatus_color, 5)+'>'+edurasi_signout+'</td>';
						row += '<td '+filtercolor(estatus_color, 6)+'>'+edurasi_selesaiok+'</td>';
						rows += row + '</tr>';
					}
				});
				$tabel.html(rows);
				$('#container-isi').fadeIn('slow');
				if ($(window).height() - $('#tbl-isi').offset().top > $('#tbl-isi').outerHeight()) {
					setTimeout(function() { window.location = location.href.replace('#','');}, reload_interval);
				} else {
					setTimeout(function() { animateTable();}, row_interval);
				}
			} else {
				setTimeout(function() { window.location = location.href.replace('#','');}, reload_interval);
			};
		})
		.fail(function(reason) {
			swal.close();
			toastr.warning('Mohon maaf terjadi kesalahan, refresh halaman atau hubungi Administator');
		})
		.always(function() {
		});
	}

	function ffilter_waktu(jam= '', menit=''){
		edurasi_total = '';
		if (typeof jam != 'undefined' && jam) {
			if(jam != 0){
				edurasi_total +=  jam+"j ";
			}
		}
		if (typeof menit != 'undefined' && menit) {
			if(menit != 0){
				edurasi_total +=  menit+"m ";
			}
		}
		return edurasi_total;
	}

	function filtercolor(val, max){
		res = '';
		if(val >= max){
			res = 'class = "ccol"';
		}
		return res;
	}
</script>