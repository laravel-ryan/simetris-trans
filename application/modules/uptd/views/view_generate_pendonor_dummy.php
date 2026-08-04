<style>
	.generator-card {
		max-width: 760px;
		margin: 20px auto;
		padding: 20px;
	}
	.generator-card .help-block {
		margin-top: 8px;
	}
	#generatorResult {
		margin-top: 20px;
	}
	#generatorResult table {
		width: 100%;
	}
	#generatorResult th,
	#generatorResult td {
		vertical-align: middle;
	}
</style>

<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">UPTD - GENERATOR PENDONOR DUMMY</span>
</div>

<div class="well generator-card">
	<h4>Generate Pendonor untuk Uji Coba</h4>
	<p>
		Data akan disimpan sebagai registrasi pendonor baru, hasil pemeriksaan HB/golongan darah,
		dan hasil pemeriksaan dokter. Nomor kartu menggunakan format 9 digit
		<code>YYYYMMSSS</code>. Nomor kartu dan NIK sudah selalu diperiksa agar tidak duplikat.
	</p>

	<div class="alert alert-warning">
		<strong>Perhatian:</strong> fitur ini menulis data dummy ke database aktif.
		Setiap data ditandai dengan catatan <code>DATA DUMMY</code>.
	</div>

	<form id="formGeneratePendonor" class="form-inline">
		<label for="jumlahPendonor"><strong>Jumlah pendonor</strong></label>
		<input
			type="number"
			id="jumlahPendonor"
			name="jumlah"
			value="5"
			min="1"
			max="200"
			required
			style="width: 90px;"
		>
		<button type="submit" id="btnGeneratePendonor" class="btn btn-danger">
			<i class="fa fa-random"></i> Generate
		</button>
		<span class="help-block">Minimal 1 dan maksimal 200 data per proses.</span>
	</form>

	<div id="generatorMessage" style="display: none;"></div>
	<div id="generatorResult" style="display: none;">
		<h5>Data yang berhasil dibuat</h5>
		<div style="max-height: 430px; overflow: auto;">
			<table class="table table-bordered table-striped table-condensed">
				<thead>
					<tr>
						<th>No.</th>
						<th>No. Kartu</th>
						<th>NIK</th>
						<th>Nama</th>
						<th>JK</th>
						<th>Goldar</th>
						<th>HB</th>
						<th>BB/TB</th>
						<th>Tekanan Darah</th>
						<th>Petugas HB</th>
						<th>Dokter</th>
						<th>Status</th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(function () {
		function escapeHtml(value) {
			return $('<div>').text(value == null ? '' : value).html();
		}

		$('#formGeneratePendonor').on('submit', function (event) {
			event.preventDefault();

			var jumlah = parseInt($('#jumlahPendonor').val(), 10);
			if (!jumlah || jumlah < 1 || jumlah > 200) {
				$('#generatorMessage')
					.removeClass()
					.addClass('alert alert-error')
					.text('Jumlah pendonor harus antara 1 sampai 200.')
					.show();
				return;
			}

			if (!window.confirm('Generate dan simpan ' + jumlah + ' pendonor dummy ke database?')) {
				return;
			}

			var $button = $('#btnGeneratePendonor');
			$button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memproses...');
			$('#generatorMessage').hide();
			$('#generatorResult').hide().find('tbody').empty();

			$.ajax({
				url: '<?php echo site_url('uptd/generate_pendonor_dummy/generate'); ?>',
				type: 'POST',
				dataType: 'json',
				data: {jumlah: jumlah}
			}).done(function (response) {
				var statusClass = response.status ? 'alert alert-success' : 'alert alert-error';
				$('#generatorMessage').removeClass().addClass(statusClass).text(response.msg).show();

				if (response.status && response.data) {
					var rows = '';
					$.each(response.data, function (index, item) {
						rows += '<tr>' +
							'<td>' + (index + 1) + '</td>' +
							'<td><strong>' + escapeHtml(item.no_kartu) + '</strong></td>' +
							'<td>' + escapeHtml(item.nik) + '</td>' +
							'<td>' + escapeHtml(item.nama) + '</td>' +
							'<td>' + escapeHtml(item.gender) + '</td>' +
							'<td>' + escapeHtml(item.golongan_darah) + '</td>' +
							'<td>' + escapeHtml(item.hb) + '</td>' +
							'<td>' + escapeHtml(item.berat_tinggi) + '</td>' +
							'<td>' + escapeHtml(item.tekanan_darah) + '</td>' +
							'<td>' + escapeHtml(item.petugas_hb) + '</td>' +
							'<td>' + escapeHtml(item.dokter) + '</td>' +
							'<td>' + escapeHtml(item.status_dokter) + '</td>' +
						'</tr>';
					});
					$('#generatorResult tbody').html(rows);
					$('#generatorResult').show();
				}
			}).fail(function (xhr) {
				var message = xhr.status === 412
					? 'Sesi login berakhir. Silakan login kembali.'
					: 'Permintaan gagal diproses oleh server.';
				$('#generatorMessage').removeClass().addClass('alert alert-error').text(message).show();
			}).always(function () {
				$button.prop('disabled', false).html('<i class="fa fa-random"></i> Generate');
			});
		});
	});
</script>
