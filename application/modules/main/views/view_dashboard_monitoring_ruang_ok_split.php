<style>
	#slideContainer {
		min-height: 500px;
	}
	.item {
		padding: 10px 40px;
	}
	.main-table {
		margin: auto;
		width: 100%;
	}
	th {
		text-align: center !important;
		vertical-align: middle !important;
		font-size: 1.4em;
		color: #FFF;
		background-color: #333;
	}
	td {
		font-size: 1.4em;
		line-height: 1.1em !important;
		font-weight: bold;
	}
	td:nth-child(5),
	td:nth-child(6),
	td:nth-child(7) {
		text-align: center;
	}
	td:nth-child(4),
	td:nth-child(8),
	td:nth-child(9) {
		white-space: nowrap;
	}
	.even {
		background-color: #C5E8F8;
	}
	#jamDigital{
		font-family: 'Verdana', serif;
		font-size: 220px;
		text-align: center;
		font-weight: bold;
		position: fixed;
		top: 350px;
		width: 100%;
		opacity: 0.2;
	}
	.halaman{
		padding: 10px 0;
		font-size: 1.4em;
		font-style: italic;
		font-weight: bold;
	}
	.th{
		font-size: 9px;
	}
	.ccol{
		background-color: #5bc0de;
	}
	.ccol_yellow{
		background-color: #ffc107;
	}
	.ccol_red{
		background-color: #dc3545;
	}
</style>

<div id="slideContainer" class="carousel slide">
	<!-- Carousel items -->
	<div class="row">
		<div class="col-sm-6 col-md-6" style=" padding-left: 0px; padding-right: 0px; ">
			<div id="slideContainerInner" class="carousel-inner" ></div>
		</div>
		<div class="col-sm-6 col-md-6" style=" padding-left: 0px; padding-right: 0px; ">
			<div id="slideContainerInner2" class="carousel-inner" style=" padding-right: 0px;"></div>
		</div>
	</div>
	
</div>
<div id="templateContainer" class="hide">
	<div id="inforuang_0" class="item" data-tipe="inforuang" data-interval="20000"  style=" padding-right: 5px;">
		<table class="table table-bordered main-table">
			<thead>
				<tr>
					<th style="font-size: 17px; width:13%">Kamar OK</th>
					<th style="font-size: 17px; width:52%">Pasien / Tindakan / DPJP OPR & ANS</th>
					<th style="font-size: 17px; width:10%">Rencana Durasi</th>
					<th style="font-size: 17px; width:10%">Total Durasi</th>
					<th style="font-size: 17px; width:15%">Status</th>
				</tr>
			</thead>
			<tbody>
			</tbody>
		</table>
	</div>
	<div id="inforuang_00" class="item" data-tipe="inforuang" data-interval="20000"  style=" padding-left: 5px;">
		<table class="table table-bordered main-table">
			<thead>
				<tr>
					<th style="font-size: 17px; width:13%">Kamar OK</th>
					<th style="font-size: 17px; width:52%">Pasien / Tindakan / DPJP OPR & ANS</th>
					<th style="font-size: 17px; width:10%">Rencana Durasi</th>
					<th style="font-size: 17px; width:10%">Total Durasi</th>
					<th style="font-size: 17px; width:15%">Status</th>
				</tr>
			</thead>
			<tbody>
			</tbody>
		</table>
	</div>
</div>

<div id="jamDigital">
</div>

<script>
$(function() {
	var reload_interval = 10000; // per seribu detik
	var reload_page_interval = 600000; // per seribu detik
	var enable_auto_reload = true;
	var servertime = <?php echo time(); ?>;
	var list_room = '<?php echo $kode_divisi; ?>';

	if (enable_auto_reload) {
		window.onload = setupRefresh;
	};

	function setupRefresh() {
		setTimeout(function() { window.location = location.href.replace('#','');}, reload_page_interval);
	}

	$(document).ready(function() {
		loadInfoRuangRawat();
		$("#jamDigital").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertime*1000)});
	});

	function initAll() {
		$('#slideContainer').carousel({
			interval: reload_interval,
			pause: "false"
		});
	}

	function loadInfoRuangRawat() {
		$('#loading').fadeIn('fast');
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_ruangan_ok_split') ?>",
			type: 'POST',
			dataType: 'json',
			data: {
				r : list_room
			},
			cache: false,
		})
		.done(function(respon) {
			let respon_num = Object.keys(respon.data).length;
			if (respon) {
				$container = $('#slideContainerInner');
				$container.hide('slide', {direction: 'left'}, 500);
				$container.find('div[data-tipe="inforuang"]').remove();

				$container2 = $('#slideContainerInner2');
				$container2.hide('slide', {direction: 'left'}, 500);
				$container2.find('div[data-tipe="inforuang"]').remove();

				var b_atas = 10;
				var b_bawah = 0;
				var b_range = 10;

				var br_atas = 10;
				var br_bawah = 0;
				var b_page = 0;
				var page_all = respon_num/(b_range*2);
				var date_part = '';

				for(counter = 0; counter < respon_num;){
					b_page++;
					var $template = $('#inforuang_0').clone().prop('id', 'inforuang_'+(b_page));
					var $template2 = $('#inforuang_00').clone().prop('id', 'inforuang_'+(b_page));
					if (b_page == 1) {
						$template.addClass('active');
						$template2.addClass('active');
					};
					var $tabel = $template.find('table');
					$tabel.find("tr:gt(1)").remove();

					var $tabel2 = $template2.find('table');
					$tabel2.find("tr:gt(1)").remove();
					var 
						instalasi = '',
						ruang = '',
						kelas = '',
						oe = 'odd';
					
					// start container 1 =============================
					var rows = '';
					for(i = b_range; i > 0; i--){
						if (typeof respon.data[counter] != 'undefined' && respon.data[counter]) {
							respon.data[counter]['num'] = counter;
							if(respon.data[counter]['TJOPR_TGL_RENCANA_DAY'] != date_part){
								date_part = respon.data[counter]['TJOPR_TGL_RENCANA_DAY'];
								respon.data[counter]['date_part'] = true;
							}else{
								respon.data[counter]['date_part'] = false;
							}
						}
						rows += f_tabel(respon.data[counter]);
						counter++
					}
					$tabel.append(rows);
					$container.append($template).show('slide', {direction: 'right'}, 500);
					// end container 1 ===============================
					// start container 2 =============================
					var rows2 = '';
					for(i = b_range; i > 0; i--){
						if (typeof respon.data[counter] != 'undefined' && respon.data[counter]) {
							respon.data[counter]['num'] = counter;
							if(respon.data[counter]['TJOPR_TGL_RENCANA_DAY'] != date_part){
								date_part = respon.data[counter]['TJOPR_TGL_RENCANA_DAY'];
								respon.data[counter]['date_part'] = true;
							}else{
								respon.data[counter]['date_part'] = false;
							}
						}
						rows2 += f_tabel(respon.data[counter]);
						counter++
					}
					$tabel2.append(rows2);
					$template2.append('<div class="right halaman">'+b_page+'/'+Math.ceil(page_all)+'</div>')
					$container2.append($template2).show('slide', {direction: 'right'}, 500);
					// end container 2 =============================
				}
				
				setTimeout(function() { window.location = location.href.replace('#','');}, reload_interval*Math.ceil(page_all));
				if (enable_auto_reload) {
					//if (respon.length == 1) {
						//setTimeout(loadInfoRuangRawat, reload_interval);
					//}
					//else {
						initAll();
					//};
				}
				else {
					initAll();
				};
			};
		})
		.always(function() {
			$('#loading').fadeOut('fast');
		});
	}
});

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
function filtercolor_durasi(val, max, vmin, vmax){
	res = '';
	if(val >= max){
		if(vmax >= vmin+2  ){
			res = 'class = "ccol_red"';
		}else if(vmax >= vmin+1 ){
			res = 'class = "ccol_yellow"';
		}else{
			res = 'class = "ccol"';
		}
	}
	return res;
}

function f_tabel(vt){
	res = '';
	if (typeof vt != 'undefined' && vt) {
		date_part ='';
		oe = 'odd';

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
		estatus_text = '';

		celc_durasirencana_jam = 0;
		celc_durasitotal_jam = 0;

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
				celc_durasirencana_jam =  parseInt(vt.DURASI_JAM);
				edurasi_durasi = parseInt(vt.DURASI_JAM)+'j ';
			}
		}
		if (typeof vt.DURASI_MENIT != 'undefined' && vt.DURASI_MENIT) { 
			if(parseInt(vt.DURASI_MENIT) != 0){
				edurasi_durasi = parseInt(vt.DURASI_MENIT)+'m';
			}
		}

		edurasi_total = ffilter_waktu(vt.TOTAL_JAM, vt.TOTAL_MENIT);
		if (typeof vt.TOTAL_JAM != 'undefined' && vt.TOTAL_JAM) { 
			celc_durasitotal_jam =  vt.TOTAL_JAM;
		}
		if (typeof vt.KIRIM_BANGSAL != 'undefined' && vt.KIRIM_BANGSAL) { 
			edurasi_bangsal =  vt.KIRIM_BANGSAL;
		}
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

		if (typeof vt.STATUS_POSISI != 'undefined' && vt.STATUS_POSISI) { 
			if(parseFloat(vt.STATUS_POSISI) >= 6){
				estatus_text = 'Selesai OK <br>'+edurasi_selesaiok;
			}else if(parseFloat(vt.STATUS_POSISI) >= 5){
				estatus_text = 'Sign OUT <br>'+edurasi_signout;
			}else if(parseFloat(vt.STATUS_POSISI) >= 4){
				estatus_text = 'Time OUT <br>'+edurasi_timeout;
			}else if(parseFloat(vt.STATUS_POSISI) >= 3){
				estatus_text = 'Sign IN <br>'+edurasi_signin;
			}else if(parseFloat(vt.STATUS_POSISI) >= 2){
				estatus_text = 'Terima OK <br>'+edurasi_terimaok;
			}else if(parseFloat(vt.STATUS_POSISI) >= 1){
				estatus_text = 'Kirim Bangsal <br>'+edurasi_bangsal;
			}else if(parseFloat(vt.STATUS_POSISI) >= 0){
				estatus_text = '-';
			}
		}

		
		if (typeof vt.ID !== 'undefined') {
			if (vt.num % 2 ==0) {
				oe ='even';
			}
			if(vt.date_part){
				date_part = vt.TJOPR_TGL_RENCANA_DAY;
				var row = '<tr><td colspan="10" style="text-align: center; background-color: #333; color:#FFF"><b>'+vt.TJOPR_TGL_RENCANA_DAY+'</b></td></tr>';
				row += '<tr id="'+vt.ID+'" class="'+oe+'">';
			}else{
				var row = '<tr id="'+vt.ID+'" class="'+oe+'">';
			}
			row += '<td '+filtercolor(estatus_color, 1)+'>'+vt.MKRWT_NAMA+'</td>';
			// row += '<td '+filtercolor(estatus_color, 1)+'>'+vt.num+'</td>';
			row += '<td style="font-size: 12px;"'+filtercolor(estatus_color, 1)+'>'+diagnosa+'</td>';
			row += '<td '+filtercolor(estatus_color, 1)+'>'+edurasi_durasi+'</td>';
			row += '<td '+filtercolor_durasi(estatus_color, 1, celc_durasirencana_jam,celc_durasitotal_jam)+'>'+edurasi_total+'</td>';
			row += '<td '+filtercolor(estatus_color, 1)+'>'+estatus_text+'</td>';
			res += row + '</tr>';
		}
	}
	return res;
}

</script>