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
</style>

<div class="row-fluid">
	<span class="blinker right"><?php echo $title ?></span>
</div>
<div class="row-fluid">
	<div class="btn-group">
		<button type="button" id="btn_pencatatan_master_penyimpanan_tambah" class="btn btn-primary"><i class="fa fa-plus"></i>&nbsp;Tambah</button>
		<button type="button" id="btn_pencatatan_master_penyimpanan_ubah" class="btn btn-warning" disabled><i class="fa fa-pencil"></i>&nbsp;Ubah</button>
		<button type="button" id="btn_pencatatan_master_penyimpanan_simpan" class="btn btn-success" onclick="simpan_master_penyimpanan()" disabled><i class="fa fa-save"></i>&nbsp;Simpan</button>
	</div>
</div>
<form id="form_pencatatan_master_penyimpanan" class="well form-horizontal">
	<div class="row-fluid">
		<div class="span6">
			<div class="control-group">
				<label class="control-label" for="input_pencatatan_master_penyimpanan_kode">Kode Alat</label>
				<div class="controls">
					<input type="text" id="input_pencatatan_master_penyimpanan_kode" name="kode" readonly>
				</div>
			</div>

			<div class="control-group">
				<label class="control-label" for="input_pencatatan_master_penyimpanan_nama">Nama Alat</label>
				<div class="controls">
					<input type="text" id="input_pencatatan_master_penyimpanan_nama" name="nama" maxlength="100" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_pencatatan_master_penyimpanan_label">Label</label>
				<div class="controls">
					<input type="text" id="input_pencatatan_master_penyimpanan_label" name="label" maxlength="30" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_pencatatan_master_penyimpanan_no_inventaris">No. Inventaris</label>
				<div class="controls">
					<input type="text" id="input_pencatatan_master_penyimpanan_no_inventaris" name="no_inventaris" maxlength="60" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_pencatatan_master_penyimpanan_ruangan">Ruangan</label>
				<div class="controls">
					<input type="text" id="input_pencatatan_master_penyimpanan_ruangan" name="ruangan" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_pencatatan_master_penyimpanan_peruntukan">Peruntukan</label>
				<div class="controls">
					<input type="radio" id="radio_pencatatan_master_penyimpanan_peruntukan_farmasi" name="peruntukan" value="farmasi" style="margin: 3px;" disabled><label for="radio_pencatatan_master_penyimpanan_peruntukan_farmasi" style="display: inline;">&nbsp;Farmasi</label><br>
					<input type="radio" id="radio_pencatatan_master_penyimpanan_peruntukan_uptd" name="peruntukan" value="uptd" style="margin: 3px;" disabled><label for="radio_pencatatan_master_penyimpanan_peruntukan_uptd" style="display: inline;">&nbsp;UPTD</label><br>
					<input type="radio" id="radio_pencatatan_master_penyimpanan_peruntukan_lab" name="peruntukan" value="lab" style="margin: 3px;" disabled><label for="radio_pencatatan_master_penyimpanan_peruntukan_lab" style="display: inline;">&nbsp;Lab</label><br>
					<input type="radio" id="radio_pencatatan_master_penyimpanan_peruntukan_pa" name="peruntukan" value="pa" style="margin: 3px;" disabled><label for="radio_pencatatan_master_penyimpanan_peruntukan_pa" style="display: inline;">&nbsp;PA</label><br>
					<input type="radio" id="radio_pencatatan_master_penyimpanan_peruntukan_lain" name="peruntukan" value="lain" style="margin: 3px;" disabled><label for="radio_pencatatan_master_penyimpanan_peruntukan_lain" style="display: inline;">&nbsp;Lain</label>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_pencatatan_master_penyimpanan_jumlah_rak">Jumlah Rak</label>
				<div class="controls">
					<input type="number" id="input_pencatatan_master_penyimpanan_jumlah_rak" name="jumlah_rak" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="checkbox_pencatatan_master_penyimpanan_isaktif">Aktif</label>
				<div class="controls">
					<input type="checkbox" id="checkbox_pencatatan_master_penyimpanan_isaktif" name="is_aktif" disabled style="margin-top: 3px;">
				</div>
			</div>
		</div>
	</div>
</form>
<div class="bs-docs-example">
	<div class="row-fluid">
		<table class="table" id="tbl_pencatatan_master_penyimpanan" style="margin: 0px;">
			<thead>
				<tr>
					<th>No.</th>
					<th>Kode Alat</th>
					<th>Nama Alat</th>
					<th>No. Inventaris</th>
					<th>Ruangan</th>
					<th>Peruntukan</th>
					<th>Jumlah Rak</th>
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
	let tabel_pencatatan_master_penyimpanan;

	$(document).ready(function() {
		load_master_penyimpanan(true);

		$(document).on('click', '#btn_pencatatan_master_penyimpanan_tambah', function() {
			reset_form('form_pencatatan_master_penyimpanan');
			toggle_form_pencatatan_master_penyimpanan('enable');
			$('#input_pencatatan_master_penyimpanan_nama').focus();
			$('#tbl_pencatatan_master_penyimpanan').find('tbody tr').removeClass('selected');
			$('#btn_pencatatan_master_penyimpanan_ubah').prop('disabled', true);
			$('#btn_pencatatan_master_penyimpanan_simpan').prop('disabled', false);
		});

		$(document).on('click', '#btn_pencatatan_master_penyimpanan_ubah', function() {
			toggle_form_pencatatan_master_penyimpanan('enable');
			$('#btn_pencatatan_master_penyimpanan_tambah').prop('disabled', false);
			$('#btn_pencatatan_master_penyimpanan_ubah').prop('disabled', true);
			$('#btn_pencatatan_master_penyimpanan_simpan').prop('disabled', false);
		});

		$(document).on('click', '#tbl_pencatatan_master_penyimpanan tr:not(.selected)', function() {
			reset_form('form_pencatatan_master_penyimpanan');
			toggle_form_pencatatan_master_penyimpanan('disable');
			let data = tabel_pencatatan_master_penyimpanan.row($(this)).data();
			if (data.alat_kode !== undefined && data.alat_kode !== null && data.alat_kode !== '') {
				detail_master_penyimpanan(data.alat_kode);
			}
			$('#tbl_pencatatan_master_penyimpanan').find('tbody tr').removeClass('selected');
			$(this).addClass('selected');
			$('#btn_pencatatan_master_penyimpanan_ubah').prop('disabled', false);
			$('#btn_pencatatan_master_penyimpanan_simpan').prop('disabled', true);
		});

		tabel_pencatatan_master_penyimpanan = $('#tbl_pencatatan_master_penyimpanan').DataTable({
			scrollY: '340px',
			scrollX: false,
			paging: false,
			dom: 'ft',
			sort: true,
			searching: true,
			columns: [
				{data: null, name: 'no', className: 'col-center nowrap', width: '20px', orderable: false},
				{data: 'alat_kode', className: 'col-center nowrap', width: '20px'},
				{data: 'alat', className: 'nowrap'},
				{data: 'no_inventaris', className: 'nowrap'},
				{data: 'ruangan', className: 'nowrap'},
				{data: 'peruntukan', className: 'nowrap'},
				{data: 'jumlah_rak', className: 'col-center nowrap'},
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
		$('#' + form).find('select').val('').trigger('change');
	}

	function toggle_form_pencatatan_master_penyimpanan(state) {
		if (state === 'enable') {
			$('#input_pencatatan_master_penyimpanan_kode').prop('readonly', true);

			$('#input_pencatatan_master_penyimpanan_nama').prop('readonly', false);
			$('#input_pencatatan_master_penyimpanan_label').prop('readonly', false);
			$('#input_pencatatan_master_penyimpanan_no_inventaris').prop('readonly', false);
			$('#input_pencatatan_master_penyimpanan_ruangan').prop('readonly', false);
			$('#input_pencatatan_master_penyimpanan_jumlah_rak').prop('readonly', false);
			$('#checkbox_pencatatan_master_penyimpanan_isaktif').prop('disabled', false);
			$('#radio_pencatatan_master_penyimpanan_peruntukan_farmasi').prop('disabled', false);
			$('#radio_pencatatan_master_penyimpanan_peruntukan_uptd').prop('disabled', false);
			$('#radio_pencatatan_master_penyimpanan_peruntukan_lab').prop('disabled', false);
			$('#radio_pencatatan_master_penyimpanan_peruntukan_pa').prop('disabled', false);
			$('#radio_pencatatan_master_penyimpanan_peruntukan_lain').prop('disabled', false);
		} else if (state === 'disable') {
			$('#input_pencatatan_master_penyimpanan_kode').prop('readonly', true);

			$('#input_pencatatan_master_penyimpanan_nama').prop('readonly', true);
			$('#input_pencatatan_master_penyimpanan_label').prop('readonly', true);
			$('#input_pencatatan_master_penyimpanan_no_inventaris').prop('readonly', true);
			$('#input_pencatatan_master_penyimpanan_ruangan').prop('readonly', true);
			$('#input_pencatatan_master_penyimpanan_jumlah_rak').prop('readonly', true);
			$('#checkbox_pencatatan_master_penyimpanan_isaktif').prop('disabled', true);
			$('#radio_pencatatan_master_penyimpanan_peruntukan_farmasi').prop('disabled', true);
			$('#radio_pencatatan_master_penyimpanan_peruntukan_uptd').prop('disabled', true);
			$('#radio_pencatatan_master_penyimpanan_peruntukan_lab').prop('disabled', true);
			$('#radio_pencatatan_master_penyimpanan_peruntukan_pa').prop('disabled', true);
			$('#radio_pencatatan_master_penyimpanan_peruntukan_lain').prop('disabled', true);
		}
	}

	function simpan_master_penyimpanan() {
		$.ajax({
			url: "<?php echo site_url('master/mst_tempat_cooler/simpan_master_penyimpanan'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#form_pencatatan_master_penyimpanan').serializeObject(),
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					bootbox.alert(response.msg, function() {
						reset_form('form_pencatatan_master_penyimpanan');
						toggle_form_pencatatan_master_penyimpanan('disable');
						load_master_penyimpanan();
						$('#btn_pencatatan_master_penyimpanan_tambah').prop('disabled', false);
						$('#btn_pencatatan_master_penyimpanan_ubah').prop('disabled', true);
						$('#btn_pencatatan_master_penyimpanan_simpan').prop('disabled', true);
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

	function load_master_penyimpanan(init = false) {
		$.ajax({
			url: "<?php echo site_url('master/mst_tempat_cooler/get_master_penyimpanan'); ?>",
			type: 'post',
			dataType: 'json',
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					tabel_pencatatan_master_penyimpanan.clear().draw();
					tabel_pencatatan_master_penyimpanan.rows.add(response.data).draw();
					tabel_pencatatan_master_penyimpanan.columns.adjust();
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
				tabel_pencatatan_master_penyimpanan.columns.adjust();
				$('#loading').modal('hide');
			}
		});
	}

	function detail_master_penyimpanan(kode_alat) {
		$.ajax({
			url: "<?php echo site_url('master/mst_tempat_cooler/get_master_penyimpanan'); ?>",
			type: 'post',
			dataType: 'json',
			data: {kode_alat: kode_alat},
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					$('#input_pencatatan_master_penyimpanan_kode').val(response.data.alat_kode);
					$('#input_pencatatan_master_penyimpanan_nama').val(response.data.alat);
					$('#input_pencatatan_master_penyimpanan_label').val(response.data.label);
					$('#input_pencatatan_master_penyimpanan_no_inventaris').val(response.data.no_inventaris);
					$('#input_pencatatan_master_penyimpanan_ruangan').val(response.data.ruangan);
					$('#input_pencatatan_master_penyimpanan_jumlah_rak').val(response.data.jumlah_rak);
					if (response.data.status_kode === '1') {
						$('#checkbox_pencatatan_master_penyimpanan_isaktif').prop('checked', true);
					} else {
						$('#checkbox_pencatatan_master_penyimpanan_isaktif').prop('checked', false);
					}
					$('input[name="peruntukan"][value="' + response.data.peruntukan_radio + '"]').prop('checked', true);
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
</script>