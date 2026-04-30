<style type="text/css">
	.add-on {
		margin-top: 0px !important;
	}
	.input-append i.icon-calendar {
		margin-top: -1px !important;
	}
	.input-prepend .left-col {
		width: 120px;
		margin-bottom: 2px;
		text-align: left;
	}
	.input-prepend .right-col {
		width: 70px;
		margin-bottom: 2px;
		text-align: left;
	}
	.input-append input {
		border-radius: 0px;
	}
	input.date-single {
		width: 178px;
	}
	input.date-double {
		width: 72px;
	}
	input.input-double {
		width: 85px;
	}
	input.input-double-mid {
		border-radius: 0px !important;
	}
	.add-on-mid {
		border-radius: 0px !important;
	}
    table.dataTable tr {
        cursor: pointer;
    }
	.dataTable thead th {
		vertical-align: middle;
	}
	.col-center {
		text-align: center !important;
	}
	.nowrap {
		white-space: nowrap;
	}
	table.dataTable tbody tr.selected {
		background-color: #B0BED9 !important;
	}
	.form-horizontal .control-group {
		margin-bottom: 3px !important;
	}
	#form_instansi_luar textarea {
		resize: none;
		border-radius: 0px 4px 4px 0px;
		margin-bottom: 2px;
	}
</style>

<div class="row-fluid">
	<span class="blinker right"><?php echo $title ?></span>
</div>
<div class="row-fluid">
	<div class="btn-group">
		<button type="button" id="btn_instansi_luar_tambah" class="btn btn-primary"><i class="fa fa-plus"></i>&nbsp;Tambah</button>
		<button type="button" id="btn_instansi_luar_ubah" class="btn btn-warning" disabled><i class="fa fa-pencil"></i>&nbsp;Ubah</button>
		<button type="button" id="btn_instansi_luar_simpan" class="btn btn-success" onclick="simpan_master_instansi_luar()" disabled><i class="fa fa-save"></i>&nbsp;Simpan</button>
	</div>
</div>
<form id="form_instansi_luar" class="well form-horizontal">
	<div class="row-fluid">
		<div class="span6">
			<div class="control-group">
				<label class="control-label" for="input_instansi_luar_kode">Kode</label>
				<div class="controls">
					<input type="text" id="input_instansi_luar_kode" name="kode" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_instansi_luar_nama">Nama</label>
				<div class="controls">
					<input type="text" id="input_instansi_luar_nama" name="nama" maxlength="100" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="textarea_instansi_luar_alamat">Alamat</label>
				<div class="controls">
					<textarea id="textarea_instansi_luar_alamat" name="alamat" readonly spellcheck="false" rows="3"></textarea>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="textarea_instansi_luar_alamatsurat">Alamat Surat</label>
				<div class="controls">
					<textarea id="textarea_instansi_luar_alamatsurat" name="alamat_surat" readonly spellcheck="false" rows="3"></textarea>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_instansi_luar_kode_pos">Kode Pos</label>
				<div class="controls">
					<input type="text" id="input_instansi_luar_kode_pos" name="kode_pos" maxlength="10" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_instansi_luar_no_telepon">No. Telp</label>
				<div class="controls">
					<input type="text" id="input_instansi_luar_no_telepon" name="no_telepon" maxlength="50" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_instansi_luar_fax">Fax</label>
				<div class="controls">
					<input type="text" id="input_instansi_luar_fax" name="fax" maxlength="50" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_instansi_luar_no_npwp">No. NPWP</label>
				<div class="controls">
					<input type="text" id="input_instansi_luar_no_npwp" name="no_npwp" maxlength="50" readonly>
				</div>
			</div>
		</div>
		<div class="span6">
			<div class="control-group">
				<label class="control-label" for="select_instansi_luar_negara">Negara</label>
				<div class="controls">
					<select id="select_instansi_luar_negara" name="negara" disabled>
						<?php echo $option_negara ?>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="select_instansi_luar_provinsi">Provinsi</label>
				<div class="controls">
					<select id="select_instansi_luar_provinsi" name="provinsi" disabled>
						<option>...</option>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="select_instansi_luar_kabupaten_kota">Kabupaten / Kota</label>
				<div class="controls">
					<select id="select_instansi_luar_kabupaten_kota" name="kabupaten_kota" disabled>
						<option>...</option>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_instansi_luar_cp">CP</label>
				<div class="controls">
					<input type="text" id="input_instansi_luar_cp" name="cp" maxlength="100" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label">Jenis Instansi</label>
				<div class="controls">
					<input type="radio" id="radio_instansi_luar_jenis_pemerintah" name="jenis" value="pemerintah" style="margin: 3px;" disabled><label for="radio_instansi_luar_jenis_pemerintah" style="display: inline;">&nbsp;Instansi Pemerintah</label><br>
					<input type="radio" id="radio_instansi_luar_jenis_nonpemerintah" name="jenis" value="nonpemerintah" style="margin: 3px;" disabled><label for="radio_instansi_luar_jenis_nonpemerintah" style="display: inline;">&nbsp;Instansi Non Pemerintah</label><br>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="checkbox_instansi_luar_isaktif">Aktif</label>
				<div class="controls">
					<input type="checkbox" id="checkbox_instansi_luar_isaktif" name="is_aktif" disabled style="margin-top: 3px;">
				</div>
			</div>
		</div>
	</div>
</form>
<div class="bs-docs-example">
	<div class="row-fluid">
		<table class="table" id="tbl_instansi_luar" style="margin: 0px;">
			<thead>
				<tr>
					<th>No.</th>
					<th>Kode</th>
					<th>Nama</th>
					<th>Alamat</th>
					<th>No. Telp</th>
					<th>Jenis</th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody></tbody>
		</table>
	</div>
</div>

<div id="loading" class="modal hide fade" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif"><span id="notif" class="label label-important">Data sedang diproses. Mohon ditunggu.</span></div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript">
	let tabel_instansi_luar;

	$(document).ready(function() {
		load_instansi_luar(true);

		$(document).on('click', '#btn_instansi_luar_tambah', function() {
			reset_form('form_instansi_luar');
			toggle_form_instansi_luar('enable');
			$('#input_instansi_luar_nama').focus();
			$('#tbl_instansi_luar').find('tbody tr').removeClass('selected');
			$('#btn_instansi_luar_ubah').prop('disabled', true);
			$('#btn_instansi_luar_simpan').prop('disabled', false);
		});

		$(document).on('change', '#select_instansi_luar_negara', function() {
			get_option_provinsi($(this).val());
			$('#select_instansi_luar_kabupaten_kota').html('<option value="">...</option>');
		});

		$(document).on('change', '#select_instansi_luar_provinsi', function() {
			get_option_kabupaten_kota($(this).val());
		});

		$(document).on('click', '#btn_instansi_luar_ubah', function() {
			toggle_form_instansi_luar('enable');
			$('#btn_instansi_luar_tambah').prop('disabled', false);
			$('#btn_instansi_luar_ubah').prop('disabled', true);
			$('#btn_instansi_luar_simpan').prop('disabled', false);
		});

		$(document).on('click', '#tbl_instansi_luar tr:not(.selected)', function() {
			reset_form('form_instansi_luar');
			toggle_form_instansi_luar('disable');
			let data = tabel_instansi_luar.row($(this)).data();
			if (data.kode !== undefined && data.kode !== null && data.kode !== '') {
				detail_instansi_luar(data.kode);
			}
			$('#tbl_instansi_luar').find('tbody tr').removeClass('selected');
			$(this).addClass('selected');
			$('#btn_instansi_luar_ubah').prop('disabled', false);
			$('#btn_instansi_luar_simpan').prop('disabled', true);
		});

		tabel_instansi_luar = $('#tbl_instansi_luar').DataTable({
			scrollY: '340px',
			scrollX: false,
			paging: false,
			dom: 'ft',
			sort: true,
			searching: true,
			columns: [
				{data: null, name: 'no', className: 'col-center nowrap', width: '20px', orderable: false},
				{data: 'kode', className: 'col-center nowrap', width: '20px'},
				{data: 'nama', className: 'nowrap'},
				{data: 'alamat', className: 'nowrap'},
				{data: 'no_telepon', className: 'nowrap'},
				{data: 'jenis', className: 'nowrap'},
				{
					data: null,
					name: 'status',
					className: 'col-center nowrap',
					render: function (data, type, full, meta) {
						let html = '';
						if (data.status === 'Aktif') {
							html = '<span class="label label-success">Aktif</span>';
						} else if (data.status === 'Nonaktif') {
							html = '<span class="label label-important">Nonaktif</span>';
						}
						return html;
					}
				}
			],
			rowCallback: function(row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});
	})

	function reset_form(form) {
		$('#' + form).find('input[type="text"]').val('');
		$('#' + form).find('input[type="hidden"]').val('');
		$('#' + form).find('input[type="number"]').val('');
		$('#' + form).find('input[type="checkbox"]').prop('checked', false);
		$('#' + form).find('input[type="radio"]').prop('checked', false);
		$('#' + form).find('textarea').val('');
		$('#' + form).find('select').val('');
		$('#select_instansi_luar_provinsi').html('<option value="">...</option>');
		$('#select_instansi_luar_kabupaten_kota').html('<option value="">...</option>');
	}

	function toggle_form_instansi_luar(state) {
		if (state === 'enable') {
			$('#input_instansi_luar_kode').prop('readonly', true);

			$('#input_instansi_luar_nama').prop('readonly', false);
			$('#textarea_instansi_luar_alamat').prop('readonly', false);
			$('#textarea_instansi_luar_alamatsurat').prop('readonly', false);
			$('#input_instansi_luar_kode_pos').prop('readonly', false);
			$('#input_instansi_luar_no_telepon').prop('readonly', false);
			$('#input_instansi_luar_fax').prop('readonly', false);
			$('#input_instansi_luar_no_npwp').prop('readonly', false);
			$('#select_instansi_luar_negara').prop('disabled', false);
			$('#select_instansi_luar_provinsi').prop('disabled', false);
			$('#select_instansi_luar_kabupaten_kota').prop('disabled', false);
			$('#input_instansi_luar_cp').prop('readonly', false);
			$('#radio_instansi_luar_jenis_pemerintah').prop('disabled', false);
			$('#radio_instansi_luar_jenis_nonpemerintah').prop('disabled', false);
			$('#checkbox_instansi_luar_isaktif').prop('disabled', false);
		} else if (state === 'disable') {
			$('#input_instansi_luar_kode').prop('readonly', true);

			$('#input_instansi_luar_nama').prop('readonly', true);
			$('#textarea_instansi_luar_alamat').prop('readonly', true);
			$('#textarea_instansi_luar_alamatsurat').prop('readonly', true);
			$('#input_instansi_luar_kode_pos').prop('readonly', true);
			$('#input_instansi_luar_no_telepon').prop('readonly', true);
			$('#input_instansi_luar_fax').prop('readonly', true);
			$('#input_instansi_luar_no_npwp').prop('readonly', true);
			$('#select_instansi_luar_negara').prop('disabled', true);
			$('#select_instansi_luar_provinsi').prop('disabled', true);
			$('#select_instansi_luar_kabupaten_kota').prop('disabled', true);
			$('#input_instansi_luar_cp').prop('readonly', true);
			$('#radio_instansi_luar_jenis_pemerintah').prop('disabled', true);
			$('#radio_instansi_luar_jenis_nonpemerintah').prop('disabled', true);
			$('#checkbox_instansi_luar_isaktif').prop('disabled', true);
		}
	}

	function simpan_master_instansi_luar() {
		$.ajax({
			url: "<?php echo site_url('master/mst_instansi_luar_uptd/simpan_instansi_luar'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#form_instansi_luar').serializeObject(),
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					bootbox.alert(response.msg, function() {
						reset_form('form_instansi_luar');
						toggle_form_instansi_luar('disable');
						load_instansi_luar();
						$('#btn_instansi_luar_tambah').prop('disabled', false);
						$('#btn_instansi_luar_ubah').prop('disabled', true);
						$('#btn_instansi_luar_simpan').prop('disabled', true);
					});
				} else {
					bootbox.alert(response.msg);
				}
			},
			error: function () {
				bootbox.alert('Terjadi kesalahan.');
				$('#loading').modal('hide');
			},
			complete: function () {
				$('#loading').modal('hide');
			}
		});
	}

	function load_instansi_luar(init = false) {
		$.ajax({
			url: "<?php echo site_url('master/mst_instansi_luar_uptd/get_instansi_luar'); ?>",
			type: 'post',
			dataType: 'json',
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					tabel_instansi_luar.clear().draw();
					tabel_instansi_luar.rows.add(response.data).draw();
					tabel_instansi_luar.columns.adjust();
				} else {
					if (!init) {
						bootbox.alert(response.msg);
					}
				}
			},
			error: function () {
				bootbox.alert('Terjadi kesalahan.');
				$('#loading').modal('hide');
			},
			complete: function () {
				tabel_instansi_luar.columns.adjust();
				$('#loading').modal('hide');
			}
		});
	}

	function detail_instansi_luar(kode_instansi) {
		$.ajax({
			url: "<?php echo site_url('master/mst_instansi_luar_uptd/get_instansi_luar'); ?>",
			type: 'post',
			dataType: 'json',
			data: {kode_instansi: kode_instansi},
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					$('#input_instansi_luar_kode').val(response.data.kode);
					$('#input_instansi_luar_nama').val(response.data.nama);
					$('#textarea_instansi_luar_alamat').val(response.data.alamat);
					$('#textarea_instansi_luar_alamatsurat').val(response.data.alamat_surat);
					$('#input_instansi_luar_kode_pos').val(response.data.kode_pos);
					$('#input_instansi_luar_no_telepon').val(response.data.no_telepon);
					$('#input_instansi_luar_fax').val(response.data.fax);
					$('#input_instansi_luar_no_npwp').val(response.data.no_npwp);

					$('#select_instansi_luar_negara').val(response.data.negara_kode);
					get_option_provinsi(response.data.negara_kode, response.data.provinsi_kode);
					get_option_kabupaten_kota(response.data.provinsi_kode, response.data.kabupaten_kota_kode);

					$('#input_instansi_luar_cp').val(response.data.cp);
					$('input[name="jenis"][value="' + response.data.jenis_radio + '"]').prop('checked', true);
					if (response.data.status_kode === '1') {
						$('#checkbox_instansi_luar_isaktif').prop('checked', true);
					} else {
						$('#checkbox_instansi_luar_isaktif').prop('checked', false);
					}
				} else {
					bootbox.alert(response.msg);
				}
			},
			error: function () {
				bootbox.alert('Terjadi kesalahan.');
				$('#loading').modal('hide');
			},
			complete: function () {
				$('#loading').modal('hide');
			}
		});
	}

	function get_option_provinsi(kode_negara, pilih = '') {
		$.ajax({
			url: "<?php echo site_url('master/mst_instansi_luar_uptd/get_option_provinsi'); ?>",
			type: 'post',
			dataType: 'json',
			data: {kode_negara: kode_negara},
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				$('#select_instansi_luar_provinsi').html(response);
				$('#select_instansi_luar_provinsi').val(pilih);
			},
			error: function () {
				bootbox.alert('Terjadi kesalahan.');
				$('#loading').modal('hide');
			},
			complete: function () {
				$('#loading').modal('hide');
			}
		});
	}

	function get_option_kabupaten_kota(kode_provinsi, pilih = '') {
		$.ajax({
			url: "<?php echo site_url('master/mst_instansi_luar_uptd/get_option_kabupaten_kota'); ?>",
			type: 'post',
			dataType: 'json',
			data: {kode_provinsi: kode_provinsi},
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				$('#select_instansi_luar_kabupaten_kota').html(response);
				$('#select_instansi_luar_kabupaten_kota').val(pilih);
			},
			error: function () {
				bootbox.alert('Terjadi kesalahan.');
				$('#loading').modal('hide');
			},
			complete: function () {
				$('#loading').modal('hide');
			}
		});
	}
</script>