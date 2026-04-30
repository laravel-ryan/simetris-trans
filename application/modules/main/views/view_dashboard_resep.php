	<style>
		#slideContainer {
			min-height: 500px;
		}
		.row {
			width: 100%;
			margin: 0;
		}
		.item {
			padding: 10px 40px;
		}
		.span6 {
			width: 46%;
		}
		.main-table {
			margin: auto;
			width: 100%;
			table-layout: fixed;
		}
		.status-resep-left,
		.status-resep-right {
			width: 100%;
		}
		th {
			text-align: center !important;
			vertical-align: middle !important;
			font-size: 1.13vw;
			color: #FFF;
			background-color: #333;
			white-space: nowrap;
		}
		td {
			font-size: 1.13vw;
			line-height: 1.1em !important;
			font-weight: bold;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}
		td:nth-child(1),
		td:nth-child(4),
		td:nth-child(5) {
			text-align: center;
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
			font-size: 1.13vw;
			font-style: italic;
			font-weight: bold;
		}
	</style>

	<div id="slideContainer" class="carousel slide">
		<!-- Carousel items -->
		<div id="slideContainerInner" class="carousel-inner">
		</div>
	</div>
	<div id="templateContainer" class="hide">
		<div id="statusresep_0" class="item" data-tipe="statusresep" data-interval="20000">
			<div class="row">
				<div class="span6">
					<table class="table table-bordered main-table status-resep-0">
						<thead>
							<tr>
								<th style="width:10%">NO</th>
								<th style="width:27%">NO RESEP</th>
								<th style="width:35%;">NAMA PASIEN</th>
								<th style="width:10%">JAM</th>
								<th style="width:18%">STATUS</th>
							</tr>
						</thead>
						<tbody>
						</tbody>
					</table>
				</div>
				<div class="span6">
					<table class="table table-bordered main-table status-resep-1">
						<thead>
							<tr>
								<th style="width:10%">NO</th>
								<th style="width:27%">NO RESEP</th>
								<th style="width:35%;">NAMA PASIEN</th>
								<th style="width:10%">JAM</th>
								<th style="width:18%">STATUS</th>
							</tr>
						</thead>
						<tbody>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<div id="jamDigital">
	</div>

	<script>
	$(function() {
		var reload_interval = 20000; // per seribu detik
		var reload_interval_at_end = 20000; // per seribu detik
		var reload_page_interval = 600000; // per seribu detik
		var enable_auto_reload = true;
		var servertime = <?php echo time(); ?>;
		var maxpage = 1;

		if (enable_auto_reload) {
			window.onload = setupRefresh;
		};

		function setupRefresh() {
			setTimeout(function() { window.location = location.href.replace('#','');}, reload_page_interval);
		}

		$(document).ready(function() {
			loadStatusResep();
			$("#jamDigital").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertime*1000)});
			$('#slideContainer').on('slid', function(event) {
				if ($('#slideContainerInner .item:last').hasClass('active')) {
					$('#slideContainer').carousel('pause');
					setTimeout(loadStatusResep, reload_interval);
				};
			});
		});

		function initAll() {
			$('#slideContainer').carousel({
				// interval: reload_interval,
				pause: "false"
			});
		}

		function loadStatusResep() {
			$.ajax({
				url: "<?php echo site_url('main/dashboard/load_status_resep') ?>",
				type: 'POST',
				dataType: 'json',
				data: {},
				cache: false,
			})
			.done(function(respon) {
				$container = $('#slideContainerInner');
				$container.hide('slide', {direction: 'left'}, 500);
				$container.find('div[data-tipe="statusresep"]').remove();
				if (respon) {
					$.each(respon, function(i, val) {
						maxpage = i+1;
						var $template = $('#statusresep_0').clone().prop('id', 'statusresep_'+(i+1));
						if (i == 0) {
							$template.addClass('active');
						};
						$.each(val, function(ix, vl) {
							var $tabel = $template.find('table.status-resep-'+ix);
							$tabel.find("tr:gt(1)").remove();
							var 
								rows = '',
								oe = 'odd';
							$.each(vl, function(r, vt) {
								var row = '<tr id="'+vt.ID_RESEP+'" class="'+oe+'">';
								oe = oe == 'odd' ? 'even' : 'odd';
								row += '<td>'+vt.NO_PESANAN+'</td>';
								row += '<td>'+vt.NO_RESEP+'</td>';
								row += '<td>'+vt.NAMA_PASIEN+'</td>';
								row += '<td>'+vt.WAKTU_SELESAI+'</td>';
								row += '<td>SELESAI</td>';
								rows += row + '<tr>';
							});
							$tabel.append(rows);
						});
						$template.append('<div class="right halaman">'+(i+1)+'/'+respon.length+'</div>')
						$container.append($template).show('slide', {direction: 'right'}, 500);
					});
				};
				if (enable_auto_reload) {
					setTimeout(loadStatusResep, reload_interval);
				}
				else {
					initAll();
				};
			})
			.always(function() {
			});
		}
	});
	</script>