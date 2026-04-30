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
	</style>

	<div class="" style="width:100%; overflow: hidden;">
		<table id="header-table" class="table table-bordered main-table">
			<thead>
				<tr>
					<th style="width:15%">LOKASI</th>
					<th style="width:15%">NAMA BARANG</th>
					<th style="width:10%">GROUP</th>
					<th style="width:15%">SPESIFIKASI</th>
					<th style="width:10%">DESKRIPSI</th>
					<th style="width:15%">KERUSAKAN</th>
					<th style="width:10%">PELAPOR</th>
					<th style="width:10%">TEKNISI</th>
					<th style="width:10%">STATUS</th>
				</tr>
			</thead>
			<tbody>
			</tbody>
		</table>
		<div id="container-wrapper" style="overflow: hidden; position: absolute;">
			<div id="container-isi" class="hide" style="position: absolute; width: 100%; overflow: hidden;">
				<table id="tbl-isi" class="table main-table">
					<colgroup>
						<col style="width:15%">
						<col style="width:15%">
						<col style="width:10%">
						<col style="width:15%">
						<col style="width:10%">
						<col style="width:15%">
						<col style="width:10%">
						<col style="width:10%">
						<col style="width:10%">
					</colgroup>
					<tbody>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<div id="jamDigital">
	</div>

	<div class="modalContainer">
		<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
			<div class="spinner"></div>
			<div class="div-notif">
				<span id="loading-notif" class="label label-important">Mengupdate data ...</span>
			</div>
		</div>
	</div>
<script>
	var row_interval = 3000; // per seribu detik
	var reload_interval = 20000; // per seribu detik
	var reload_interval_at_end = 4000; // per seribu detik
	var reload_page_interval = 600000; // per seribu detik
	var enable_auto_reload = false;
	var servertime = <?php echo time(); ?>;
	var maxpage = 1;
	var maskHeight = $(document).height();
	var maskWidth = $('#header-table').width();
	var ydiff = rnum = 0;

	$(document).ready(function() {
		$('#container-wrapper').css({
			'width': maskWidth,
			'height': maskHeight
		});
		loadKerusakan();
		$("#jamDigital").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertime*1000)});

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
			url: "<?php echo site_url('main/dashboard/load_kerusakan') ?>",
			type: 'POST',
			dataType: 'json',
			data: {},
			cache: false,
		})
		.done(function(respon) {
			if (respon) {
				var numrows = respon.length;
				var speed = numrows > 0 ? numrows/5 : 1;
				var $tabel = $('table#tbl-isi tbody');
				$tabel.empty();
				var rows = '', oe = 'odd';
				$.each(respon, function(r, vt) {
					if (typeof vt.NAMA_BARANG !== 'undefined') {
						var row = '<tr id="'+vt.KODE_MAINTENANCE+'" class="'+oe+'">';
						oe = oe == 'odd' ? 'even' : 'odd';
						row += '<td>'+vt.LOKASI_ALAT+'</td>';
						row += '<td>'+vt.NAMA_BARANG+'</td>';
						row += '<td>'+vt.GROUP_ALAT+'</td>';
						row += '<td>'+(vt.SPESIFIKASI_ALAT == '1' ? vt.SPESIFIKASI_ALAT : '-')+'</td>';
						row += '<td>'+vt.DESKRIPSI_ORDER+'</td>';
						row += '<td>'+(vt.JENIS_KERUSAKAN == '1' ? vt.JENIS_KERUSAKAN : '-')+'</td>';
						row += '<td>'+vt.NAMA_PELAPOR+'</td>';
						row += '<td>'+vt.NAMA_TEKNISI+'</td>';
						// row += '<td>'+(vt.STATUS_HASIL_MAINTENANCE == '1' ? 'CITO' : '-')+'</td>';
						row += '<td>'+vt.STATUS_ORDER+'</td>';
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
				// $('#container-isi').css("bottom", "-" + ($('#container-isi').height() - (maskHeight/4)) + "px").fadeIn('slow');
				// $('#container-isi').animate({
				// 	bottom: maskHeight + "px"
				// }, {
				// 	duration: speed *10000,
				// 	easing: "linear",
				// 	complete: function () {
				// 		$('#container-isi').fadeOut();
				// 		$('#loading').modal('show');
				// 		window.location = location.href.replace('#','');
				// 	}
				// });
			} else {
				setTimeout(function() { window.location = location.href.replace('#','');}, reload_interval);
			};
		})
		.always(function() {
		});
	}
</script>