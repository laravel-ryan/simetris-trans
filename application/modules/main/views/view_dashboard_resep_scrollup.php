	<style>
body { overflow: hidden; }
#slideContainer { min-height: 500px; }
.row { width: 100%; margin: 0; }
.item { padding: 10px 40px; }
.span6 { width: 46%; }
.main-table { margin: auto; width: 100%; table-layout: fixed; }
.status-resep-left, .status-resep-right { width: 100%; }
.table th { line-height: 20px; text-align: center; vertical-align: middle; font-size: 1.5vw; color: #FFF; background-color: #333; white-space: nowrap; }
.table td { font-size: 2.2vw; line-height: 2em; font-weight: bold; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; vertical-align: middle; }
td:nth-child(1), td:nth-child(3), td:nth-child(5), td:nth-child(6) { text-align: center; }
td:nth-child(3) { color: #006400; font-size: 2.5vw; font-family: fantasy; line-height: 1.1em; }
.even { background-color: #C5E8F8; }
.halaman { padding: 10px 0; font-size: 1.13vw; font-style: italic; font-weight: bold; }
#loading { width: 100%; position: absolute; left: 50px; margin-left: -64px; top: 200px; }
	</style>

	<div class="" style="width:100%; overflow: hidden;">
		<table id="header-table" class="table table-bordered main-table">
			<thead>
				<tr>
					<th style="width:8%">NO</th>
					<th style="width:22%">NO RESEP</th>
					<th style="width:5%"></th>
					<th style="width:35%">NAMA PASIEN</th>
					<th style="width:10%">JAM</th>
					<th style="width:20%">STATUS</th>
				</tr>
			</thead>
			<tbody>
			</tbody>
		</table>
		<div id="container-wrapper" style="overflow: hidden; position: absolute;">
			<div id="container-isi" class="hide" style="position: absolute; width: 100%; overflow: hidden;">
				<table id="tbl-isi" class="table main-table">
					<colgroup>
						<col style="width:8%">
						<col style="width:22%">
						<col style="width:5%">
						<col style="width:35%">
						<col style="width:10%">
						<col style="width:20%">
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
<script>
	var reload_interval = 20000; // per seribu detik
	var reload_interval_at_end = 20000; // per seribu detik
	var reload_page_interval = 600000; // per seribu detik
	var enable_auto_reload = false;
	var maxpage = 1;
	var maskHeight = $(document).height();
	var maskWidth = $('#header-table').width();

	$(document).ready(function() {
		$('#container-wrapper').css({
			'width': maskWidth,
			'height': maskHeight
		});
		loadStatusResep();
	});

	function initAll() {}

	function loadStatusResep() {
		$.ajax({
			url: "<?php echo site_url('main/dashboard/load_status_resep/all') ?>",
			type: 'POST',
			dataType: 'json',
			data: {kodeGudang:'<?php echo $this->uri->segment(4)?$this->uri->segment(4):'';?>'},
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
					var row = '<tr id="'+vt.ID_RESEP+'" class="'+oe+'">';
					oe = oe == 'odd' ? 'even' : 'odd';
					row += '<td>'+vt.NO_ANTRIAN+'</td>';
					row += '<td>'+vt.NO_RESEP+'</td>';
					row += '<td>'+vt.NAMA_PASIEN.substring(0,1)+'</td>';
					row += '<td>'+vt.NAMA_PASIEN+'</td>';
					row += '<td>'+vt.WAKTU_SELESAI+'</td>';
					if(vt.TRESEP_STATUS == 3){
						row += '<td style="color:red;">KONFIRMASI<br>KE LOKET</td>';
					}else{
						row += '<td>SELESAI</td>';
					}
					rows += row + '<tr>';
				});
				$tabel.html(rows);
				$('#container-isi').css("bottom", "-" + ($('#container-isi').height() - (maskHeight/4)) + "px").fadeIn('slow');
				$('#container-isi').animate({
					bottom: maskHeight + "px"
				}, {
					duration: speed *10000,
					easing: "linear",
					complete: function () {
						$('#container-isi').fadeOut();
						$('#loading').modal('show');
						window.location = location.href.replace('#','');
					}
				});
			} else {
				setTimeout(function() { window.location = location.href.replace('#','');}, reload_interval);
			};
		})
		.always(function() {
		});
	}
</script>