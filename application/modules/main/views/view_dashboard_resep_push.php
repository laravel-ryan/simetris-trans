	<style>
		#slideContainer {
			min-height: 500px;
		}
		#container {
			width: 100%;
			display: flex;
		}
		.item {
			padding: 10px 40px;
			width: 50%;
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
			letter-spacing: 2px;
			line-height: 1.2em !important;
		}
		td {
			font-size: 1.4em;
			line-height: 1.1em !important;
			font-weight: bold;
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
	<div id="container" class="">
		<div id="statusResepContainerLeft" class="item" data-tipe="statusResepContainer" data-interval="10000">
			<table id="tblStatusResepLeft" class="table table-bordered main-table">
				<thead>
					<tr>
						<th style="width:20%">NO RESEP</th>
						<th style="width:0%">NAMA PASIEN</th>
						<th style="width:20%">WAKTU SELESAI</th>
						<th style="width:20%">STATUS</th>
					</tr>
				</thead>
				<tbody>
				</tbody>
			</table>
		</div>
		<div id="statusResepContainerRight" class="item" data-tipe="statusResepContainer" data-interval="10000">
			<table id="tblStatusResepRight" class="table table-bordered main-table">
				<thead>
					<tr>
						<th style="width:20%">NO RESEP</th>
						<th style="width:0%">NAMA PASIEN</th>
						<th style="width:20%">WAKTU SELESAI</th>
						<th style="width:20%">STATUS</th>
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
		var reload_interval = 40000; // per seribu detik
		var reload_page_interval = 600000; // per seribu detik
		var enable_auto_reload = true;
		var servertime = <?php echo time(); ?>;
		var lasttime;
		var maxrows = 12;

		if (enable_auto_reload) {
			// window.onload = setupRefresh;
		};

		function setupRefresh() {
			setTimeout("refreshPage();", reload_page_interval);
		}
		function refreshPage() {
			window.location = location.href.replace('#','');
		}

		$(document).ready(function() {
			loadStatusResep();
			$("#jamDigital").clock({"calendar":"false","format":"24","langSet":"simrs","timestamp":(servertime*1000)});
		});

		function initAll() {

		}

		function loadStatusResep(lasttime) {
			$.ajax({
				url: "<?php echo site_url('main/dashboard/push_status_resep') ?>",
				type: 'GET',
				dataType: 'json',
				data: {
					lasttime: lasttime,
				},
				cache: false,
			})
			.done(function(respon) {
				$tabel = $('#tblStatusResep');
				if (respon.hapus) {
					$.each(respon.hapus, function(index, vh) {
						$tabel.find('tr[id="'+vh.ID_RESEP+'"]').remove();
					});
				};
				if (respon.tambah) {
					var rows;
					$.each(respon.tambah, function(index, vt) {
						var row = '<tr id="'+vt.ID_RESEP+'">';
						row += '<td>'+vt.NO_RESEP+'</td>';
						row += '<td>'+vt.NAMA_PASIEN+'</td>';
						row += '<td>'+vt.WAKTU_SELESAI+'</td>';
						row += '<td>SELESAI - BISA DIAMBIL</td>';
						rows += row + '<tr>';
					});
					$tabel.append(rows);
				};
				if (respon.lasttime) {
					loadStatusResep(respon.lasttime);
				};
			});
		}
	});
	</script>