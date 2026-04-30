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
	</style>

	<div id="slideContainer" class="carousel slide">
		<!-- Carousel items -->
		<div id="slideContainerInner" class="carousel-inner">
		</div>
	</div>
	<div style="padding-left: 40px"><h4>*) Untuk informasi ketersediaan tempat tidur harap menghubungi <?php echo RS_TEXT_ADMISI ?> atau melalui website <?php echo RS_WEBSITE ?></h4></div> 
	<div id="templateContainer" class="hide">
		<div id="inforuang_0" class="item" data-tipe="inforuang" data-interval="20000">
			<table class="table table-bordered main-table">
				<thead>
					<tr>
						<th rowspan="2" style="width:0%">INSTALASI</th>
						<th rowspan="2" style="width:0%">RUANGAN</th>
						<th rowspan="2" style="width:7%">KELAS</th>
						<th rowspan="2" style="width:15%">KAMAR</th>
						<th rowspan="2" style="width:5%">LANTAI</th>
						<th colspan="2">TEMPAT TIDUR</th>
						<th rowspan="2" style="width:0%; line-height: 1.2em;">JENIS<br>KELAMIN</th>
						<th rowspan="2" style="width:0%">SMF</th>
					</tr>
					<tr>
						<th style="width:5%">ISI</th>
						<th style="width:7%">KOSONG</th>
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
		var reload_interval = 20000; // per seribu detik
		var reload_page_interval = 600000; // per seribu detik
		var enable_auto_reload = true;
		var servertime = <?php echo time(); ?>

		if (enable_auto_reload) {
			window.onload = setupRefresh;
		};

		function setupRefresh() {
			setTimeout(function() { window.location = location.href.replace('#','');}, reload_page_interval);
		}

		$(document).ready(function() {
			loadInfoRuangRawat();
			$("#jamDigital").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertime*1000)});
			//$('#slideContainer').on('slid', function(event) {
				//if ($('#slideContainerInner .item:last').hasClass('active')) {
					//$('#slideContainer').carousel('pause');
					//setTimeout(loadInfoRuangRawat, reload_interval);
				//};
			//});
		});

		function initAll() {
			$('#slideContainer').carousel({
				// interval: reload_interval,
				pause: "false"
			});
		}

		function loadInfoRuangRawat() {
			$('#loading').fadeIn('fast');
			$.ajax({
				url: "<?php echo site_url('main/dashboard/load_info_ruang_rawat') ?>",
				type: 'POST',
				dataType: 'json',
				data: {},
				cache: false,
			})
			.done(function(respon) {
				if (respon) {
					$container = $('#slideContainerInner');
					$container.hide('slide', {direction: 'left'}, 500);
					$container.find('div[data-tipe="inforuang"]').remove();
					$.each(respon, function(i, val) {
						var $template = $('#inforuang_0').clone().prop('id', 'inforuang_'+(i+1));
						if (i == 0) {
							$template.addClass('active');
						};
						var $tabel = $template.find('table');
						$tabel.find("tr:gt(1)").remove();
						var 
							rows = '',
							instalasi = '',
							ruang = '',
							kelas = '',
							oe = 'odd';
						$.each(val, function(r, vr) {
							var row = '<tr class="'+oe+'">';
							oe = oe == 'odd' ? 'even' : 'odd';
							if (instalasi == vr.NAMA_UNIT_INSTALASI) {
								row += '<td>&nbsp;</td>';
							}
							else{
								row += '<td>'+vr.NAMA_UNIT_INSTALASI+'</td>';
								instalasi = vr.NAMA_UNIT_INSTALASI;
							};
							if (ruang == vr.NAMA_RUANG) {
								row += '<td>&nbsp;</td>';
							}
							else{
								row += '<td>'+vr.NAMA_RUANG+'</td>';
								ruang = vr.NAMA_RUANG;
							};
							if (kelas == vr.NAMA_KELAS) {
								row += '<td>&nbsp;</td>';
							}
							else{
								row += '<td>'+vr.NAMA_KELAS+'</td>';
								kelas = vr.NAMA_KELAS;
							};
							row += '<td>'+vr.NAMA_KAMAR+'</td>';
							row += '<td>'+vr.LANTAI+'</td>';
							row += '<td>'+vr.JML_ISI+'</td>';
							row += '<td>'+vr.JML_KOSONG+'</td>';
							row += '<td>'+vr.GENDER+'</td>';
							row += '<td>'+vr.SMF+'</td>';
							rows += row + '<tr>';
						});
						$tabel.append(rows);
						$template.append('<div class="right halaman">'+(i+1)+'/'+respon.length+'</div>')
						$container.append($template).show('slide', {direction: 'right'}, 500);
					});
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
	</script>