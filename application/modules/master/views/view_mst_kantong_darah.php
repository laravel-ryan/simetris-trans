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
	#modal_batal_master_merk_kantong_darah, #modal_batal_lot {
		width: 380px;
	}
	#form_master_merk_kantong_darah .select2-container .select2-choice {
		width: 360px !important;
		text-align: left !important;
	}
	input.round-left {
		border-top-left-radius: 4px;
		border-bottom-left-radius: 4px;
	}
	input.round-left-large {
		width: 180px;
	}
</style>

<div class="row-fluid">
	<span class="blinker right"><?php echo $title ?></span>
</div>
<div class="row-fluid">
	<div class="btn-group">
		<button type="button" id="btn_tambah" class="btn btn-primary"><i class="fa fa-plus"></i>&nbsp;Tambah</button>
		<button type="button" id="btn_ubah" class="btn btn-warning" disabled><i class="fa fa-pencil"></i>&nbsp;Ubah</button>
		<button type="button" id="btn_simpan" class="btn btn-success" onclick="simpan_master_merk_kantong_darah()" disabled><i class="fa fa-save"></i>&nbsp;Simpan</button>
	</div>
</div>
<form id="form_master_merk_kantong_darah" class="well form-horizontal">
	<div class="row-fluid">
		<div class="span6">
			<div class="control-group">
				<label class="control-label" for="input_merk_kode">Kode Merk Kantong Darah</label>
				<div class="controls">
					<input type="text" id="input_merk_kode" name="merk_kode" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_merk">Merk Kantong Darah</label>
				<div class="controls">
					<input type="text" id="input_merk" name="merk" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_barang">Master Barang</label>
				<div class="controls">
					<input type="text" id="input_barang" name="barang">
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_pabrikan">Pabrikan</label>
				<div class="controls">
					<input type="text" id="input_pabrikan" name="pabrikan">
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="select_antikoagulan">Antikoagulan</label>
				<div class="controls">
					<select id="select_antikoagulan" name="antikoagulan" disabled>
						<?php echo $option_antikoagulan ?>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_no_ce">No. CE</label>
				<div class="controls">
					<input type="text" id="input_no_ce" name="no_ce" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_no_reg_akl">No. Registrasi (AKL)</label>
				<div class="controls">
					<input type="text" id="input_no_reg_akl" name="no_reg_akl" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_kapasitas_volume">Kapasitas Volume</label>
				<div class="controls">
					<div class="input-append">
						<input type="number" id="input_kapasitas_volume" class="round-left round-left-large" name="kapasitas_volume" min="0" readonly>
						<span class="add-on">mL</span>
					</div>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="select_jenis_kantong">Jenis Kantong</label>
				<div class="controls">
					<select id="select_jenis_kantong" name="jenis_kantong" disabled>
						<?php echo $option_jenis_kantong ?>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="checkbox_berat_sel_darah_merah">Kantong Sel Darah Merah</label>
				<div class="controls">
					<input type="checkbox" id="checkbox_berat_sel_darah_merah" name="is_berat_sel_darah_merah" disabled style="margin-top: 2px; margin-right: 3px;">
					<div class="input-append">
						<input type="number" id="input_berat_sel_darah_merah" class="round-left" name="berat_sel_darah_merah" placeholder="berat" min="0" readonly style="width: 50px;">
						<span class="add-on">gr</span>
					</div>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="checkbox_berat_trombosit">Kantong Trombosit</label>
				<div class="controls">
					<input type="checkbox" id="checkbox_berat_trombosit" name="is_berat_trombosit" disabled style="margin-top: 2px; margin-right: 3px;">
					<div class="input-append">
						<input type="number" id="input_berat_trombosit" class="round-left" name="berat_trombosit" placeholder="berat" min="0" readonly style="width: 50px;">
						<span class="add-on">gr</span>
					</div>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="checkbox_berat_plasma">Kantong Plasma</label>
				<div class="controls">
					<input type="checkbox" id="checkbox_berat_plasma" name="is_berat_plasma" disabled style="margin-top: 2px; margin-right: 3px;">
					<div class="input-append">
						<input type="number" id="input_berat_plasma" class="round-left" name="berat_plasma" placeholder="berat" min="0" readonly style="width: 50px;">
						<span class="add-on">gr</span>
					</div>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="checkbox_status_aktif">Aktif</label>
				<div class="controls">
					<input type="checkbox" id="checkbox_status_aktif" name="status_aktif" disabled style="margin-top: 3px;">
				</div>
			</div>
		</div>
	</div>
</form>
<div class="bs-docs-example">
	<div class="row-fluid">
		<table class="table" id="tbl_merk_kantong_darah" style="margin: 0px;">
			<thead>
				<tr>
					<th>No.</th>
					<th>Nama Merk</th>
					<th>Jenis</th>
					<th>Kapasitas (mL)</th>
					<th>Antikoagulan</th>
					<th>Status</th>
					<th>Aksi</th>
				</tr>
			</thead>
			<tbody></tbody>
		</table>
	</div>
</div>
<div id="modal_batal_master_merk_kantong_darah" class="modal hide fade modal-center" tabindex="-1" role="dialog" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal"><i class="fa fa-sm fa-close"></i></button>
		<h4 style="margin-top: 7px;"><span>Hapus Data Master Merk Kantong Darah</span></h4>
	</div>
	<div class="modal-body">
		<div class="row-fluid" style="margin-top: 5px;">
			<form id="form_batal_master_merk_kantong_darah" class="form-inline">
				<input type="hidden" id="input_batal_master_merk_kantong_darah_merk_kode" name="merk_kode">
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_batal_master_merk_kantong_darah_password">Password</label>
					</span>
					<input type="password" autocomplete="off" id="input_batal_master_merk_kantong_darah_password" name="password">
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_batal_master_merk_kantong_darah_alasan">Alasan</label>
					</span>
					<input type="text" id="input_batal_master_merk_kantong_darah_alasan" name="alasan">
				</div>
			</form>
		</div>
		<div class="row-fluid">
			<div class="btn-group right">
				<button type="button" class="btn btn-warning" data-dismiss="modal">&nbsp;Cancel</button>
				<button type="button" class="btn btn-danger" onclick="batal_master_merk_kantong_darah()"><i class="fa fa-trash"></i>&nbsp;Hapus</button>
			</div>
		</div>
	</div>
</div>
<div id="modal_lot" class="modal hide fade modal-center" tabindex="-1" role="dialog" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal"><i class="fa fa-sm fa-close"></i></button>
		<h4 style="margin-top: 7px;"><span>Data Lot</span></h4>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<div class="row-fluid">
				<div class="btn-group">
					<button type="button" id="btn_lot_tambah" class="btn btn-primary"><i class="fa fa-plus"></i>&nbsp;Tambah</button>
					<button type="button" id="btn_lot_ubah" class="btn btn-warning" disabled><i class="fa fa-pencil"></i>&nbsp;Ubah</button>
					<button type="button" id="btn_lot_simpan" class="btn btn-success" onclick="simpan_lot()" disabled><i class="fa fa-save"></i>&nbsp;Simpan</button>
				</div>
			</div>
			<form id="form_lot" class="form-inline">
				<input type="hidden" id="input_lot_merk_kode" name="merk_kode">
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_lot_lot_kode">Kode Lot</label>
					</span>
					<input type="text" id="input_lot_lot_kode" name="lot_kode" readonly>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_lot_lot">Lot</label>
					</span>
					<input type="text" id="input_lot_lot" name="lot">
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_lot_tgl_expired">Tgl. Expired</label>
					</span>
					<div class="input-append date">
						<input type="text" class="date-single" id="input_lot_tgl_expired" name="tgl_expired" readonly>
						<span class="add-on">
							<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
						</span>
					</div>
				</div><br>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="checkbox_lot_status_aktif">Status Aktif</label>
					</span>
					<input type="checkbox" id="checkbox_lot_status_aktif" name="status_aktif" style="margin-left: 6px; margin-top: 3px;">
				</div>
			</form>
			<div class="bs-docs-example">
				<div class="row-fluid">
					<table class="table" id="tbl_lot" style="margin: 0px;">
						<thead>
							<tr>
								<th>No.</th>
								<th>Lot</th>
								<th>Tgl. Expired</th>
								<th>Tgl. Expired Sort</th>
								<th>Status</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody></tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="modal_batal_lot" class="modal hide fade modal-center" tabindex="-1" role="dialog" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal"><i class="fa fa-sm fa-close"></i></button>
		<h4 style="margin-top: 7px;"><span>Hapus Data Lot</span></h4>
	</div>
	<div class="modal-body">
		<div class="row-fluid" style="margin-top: 5px;">
			<form id="form_batal_lot" class="form-inline">
				<input type="hidden" id="input_batal_lot_merk_kode" name="merk_kode">
				<input type="hidden" id="input_batal_lot_lot_kode" name="lot_kode">
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_batal_lot_password">Password</label>
					</span>
					<input type="password" autocomplete="off" id="input_batal_lot_password" name="password">
				</div>
				<div class="input-prepend">
					<span class="add-on left-col">
						<label for="input_batal_lot_alasan">Alasan</label>
					</span>
					<input type="text" id="input_batal_lot_alasan" name="alasan">
				</div>
			</form>
		</div>
		<div class="row-fluid">
			<div class="btn-group right">
				<button type="button" class="btn btn-warning" data-dismiss="modal">&nbsp;Cancel</button>
				<button type="button" class="btn btn-danger" onclick="batal_lot()"><i class="fa fa-trash"></i>&nbsp;Hapus</button>
			</div>
		</div>
	</div>
</div>
<div id="loading" class="modal hide fade" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif"><span id="notif" class="label label-important">Data sedang diproses. Mohon ditunggu.</span></div>
</div>

<script type="text/javascript">
	let tabel_merk_kantong_darah;
	let tabel_lot;
	$(document).ready(function() {
		$('.date').datetimepicker({
			language: 'pt-BR',
			format: 'dd-MM-yyyy hh:mm:ss',
			pickTime: true,
			autoclose: true
		});
		$('.date-only').datetimepicker({
			language: 'pt-BR',
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});
		$(document).on('click', '#btn_tambah', function() {
			reset_form('form_master_merk_kantong_darah');
			toggle_form_master_merk_kantong_darah('enable');
			$('#input_merk').focus();
			$('#checkbox_status_aktif').prop('checked', true);
			$('#tbl_merk_kantong_darah').find('tbody tr').removeClass('selected');
			$('#btn_ubah').prop('disabled', true);
			$('#btn_simpan').prop('disabled', false);
		});
		$(document).on('click', '#btn_ubah', function() {
			toggle_form_master_merk_kantong_darah('enable');
			$('#btn_tambah').prop('disabled', false);
			$('#btn_ubah').prop('disabled', true);
			$('#btn_simpan').prop('disabled', false);
		});
		$('#input_barang').select2({
			allowClear: true,
			placeholder: 'Pilih Master Barang',
			minimumInputLength: 2,
			ajax: {
				url: "<?php echo site_url('master/mst_kantong_darah/get_barang'); ?>",
				dataType: 'json',
				data: function (term, page) {
					return {kode: term};
				},
				results: function (data, page) {
					return {results: data};
				}
			}
		});
		$('#input_pabrikan').select2({
			allowClear: true,
			placeholder: 'Pilih Pabrikan',
			minimumInputLength: 2,
			ajax: {
				url: "<?php echo site_url('master/mst_kantong_darah/get_pabrikan'); ?>",
				dataType: 'json',
				data: function (term, page) {
					return {kode: term};
				},
				results: function (data, page) {
					return {results: data};
				}
			}
		});
		$('#input_barang').select2('enable', false);
		$('#input_pabrikan').select2('enable', false);
		$(document).on('change', '#checkbox_berat_sel_darah_merah', function() {
			if ($(this).prop('checked')) {
				$('#input_berat_sel_darah_merah').prop('readonly', false);
				$('#input_berat_sel_darah_merah').focus();
			} else {
				$('#input_berat_sel_darah_merah').prop('readonly', true);
				$('#input_berat_sel_darah_merah').val('');
			}
		});
		$(document).on('change', '#checkbox_berat_trombosit', function() {
			if ($(this).prop('checked')) {
				$('#input_berat_trombosit').prop('readonly', false);
				$('#input_berat_trombosit').focus();
			} else {
				$('#input_berat_trombosit').prop('readonly', true);
				$('#input_berat_trombosit').val('');
			}
		});
		$(document).on('change', '#checkbox_berat_plasma', function() {
			if ($(this).prop('checked')) {
				$('#input_berat_plasma').prop('readonly', false);
				$('#input_berat_plasma').focus();
			} else {
				$('#input_berat_plasma').prop('readonly', true);
				$('#input_berat_plasma').val('');
			}
		});
		tabel_merk_kantong_darah = $('#tbl_merk_kantong_darah').DataTable({
			scrollY: '340px',
			scrollX: false,
			paging: false,
			dom: 'ft',
			sort: true,
			searching: false,
			columns: [
				{data: null, name: 'no', className: 'col-center nowrap', width: '20px', orderable: false},
				{data: 'merk', className: 'col-center nowrap'},
				{data: 'jenis_kantong', className: 'col-center nowrap'},
				{data: 'kapasitas_volume', className: 'col-center nowrap'},
				{data: 'antikoagulan', className: 'col-center nowrap'},
				{
					data: null,
					name: 'status',
					className: 'col-center nowrap',
					render: function (data, type, full, meta) {
						let html = '';
						if (data.status_aktif === 'Aktif') {
							html = '<span class="label label-success">Aktif</span>';
						} else if (data.status_aktif === 'Nonaktif') {
							html = '<span class="label label-important">Nonaktif</span>';
						}
						return html;
					}
				},
				{
					data: null,
					name: 'aksi',
					className: 'col-center nowrap',
					orderable: false,
					render: function (data, type, full, meta) {
						let html = '';
						if (data.status_aktif === 'Aktif') {
							html = '<button type="button" class="btn btn-primary btn-lot" title="Input Data LOT" onclick="show_lot(\'' + data.merk_kode + '\')">LOT</button>&nbsp;';
							html += '<button type="button" class="btn btn-danger btn-batal" title="Hapus Master Merk" onclick="show_batal_merk(\'' + data.merk_kode + '\')"><i class="fa fa-trash"></i></button>';
						} else if (data.status_aktif === 'Nonaktif') {
							html = '<button type="button" class="btn btn-primary btn-lot" title="Input Data LOT" disabled>LOT</button>&nbsp;';
							html += '<button type="button" class="btn btn-danger btn-batal" title="Hapus Master Merk" onclick="show_batal_merk(\'' + data.merk_kode + '\')"><i class="fa fa-trash"></i></button>';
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
		load_master_merk_kantong_darah(true);
		$(document).on('click', '#tbl_merk_kantong_darah tr:not(.selected)', function() {
			reset_form('form_master_merk_kantong_darah');
			toggle_form_master_merk_kantong_darah('disable');
			let data = tabel_merk_kantong_darah.row($(this)).data();
			if (data.merk_kode !== undefined && data.merk_kode !== null && data.merk_kode !== '') {
				detail_master_merk_kantong_darah(data.merk_kode);
			}
			$('#tbl_merk_kantong_darah').find('tbody tr').removeClass('selected');
			$(this).addClass('selected');
			$('#btn_ubah').prop('disabled', false);
			$('#btn_simpan').prop('disabled', true);
		});
		$(document).on('click', '#btn_lot_tambah', function() {
			let temp_merk_kode = $('#input_lot_merk_kode').val();
			reset_form('form_lot');
			$('#input_lot_merk_kode').val(temp_merk_kode);
			toggle_form_lot('enable');
			$('#input_lot_lot').focus();
			$('#checkbox_lot_status_aktif').prop('checked', true);
			$('#tbl_lot').find('tbody tr').removeClass('selected');
			$('#btn_lot_ubah').prop('disabled', true);
			$('#btn_lot_simpan').prop('disabled', false);
		});
		$(document).on('click', '#btn_lot_ubah', function() {
			toggle_form_lot('enable');
			$('#btn_lot_tambah').prop('disabled', false);
			$('#btn_lot_ubah').prop('disabled', true);
			$('#btn_lot_simpan').prop('disabled', false);
		});
		$(document).on('click', '#tbl_lot tr:not(.selected)', function() {
			let temp_merk_kode = $('#input_lot_merk_kode').val();
			reset_form('form_lot');
			$('#input_lot_merk_kode').val(temp_merk_kode);
			toggle_form_lot('disable');
			let data = tabel_lot.row($(this)).data();
			if (data.merk_kode !== undefined && data.merk_kode !== null && data.merk_kode !== '' && data.lot_kode !== undefined && data.lot_kode !== null && data.lot_kode !== '') {
				detail_lot(data.merk_kode, data.lot_kode);
			}
			$('#tbl_lot').find('tbody tr').removeClass('selected');
			$(this).addClass('selected');
			$('#btn_lot_ubah').prop('disabled', false);
			$('#btn_lot_simpan').prop('disabled', true);
		});
		tabel_lot = $('#tbl_lot').DataTable({
			scrollY: '240px',
			scrollX: false,
			paging: false,
			dom: 'ft',
			sort: true,
			searching: false,
			columnDefs: [
				{targets: [2], orderData: [3]}
			],
			columns: [
				{data: null, name: 'no', className: 'col-center nowrap', width: '20px', orderable: false},
				{data: 'lot', className: 'nowrap'},
				{data: 'tgl_expired', className: 'col-center nowrap'},
				{data: 'tgl_expired_sort', className: 'col-center nowrap', visible: false},
				{
					data: null,
					name: 'status',
					className: 'col-center nowrap',
					render: function (data, type, full, meta) {
						let html = '';
						if (data.status_aktif === 'Aktif') {
							html = '<span class="label label-success">Aktif</span>';
						} else if (data.status_aktif === 'Nonaktif') {
							html = '<span class="label label-important">Nonaktif</span>';
						}
						return html;
					}
				},
				{
					data: null,
					name: 'aksi',
					className: 'col-center nowrap',
					orderable: false,
					render: function (data, type, full, meta) {
						let html = '<button type="button" class="btn btn-danger btn-batal" title="batal Lot" onclick="show_batal_lot(\'' + data.merk_kode + '\', \'' + data.lot_kode + '\')"><i class="fa fa-trash"></i></button>';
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
		$('#' + form).find('input[type="password"]').val('');
		$('#' + form).find('input[type="hidden"]').val('');
		$('#' + form).find('input[type="number"]').val('');
		$('#' + form).find('input[type="checkbox"]').prop('checked', false);
		$('#' + form).find('input[type="radio"]').prop('checked', false);
		$('#' + form).find('textarea').val('');
		$('#' + form).find('select').val('').trigger('change');

		if (form === 'form_master_merk_kantong_darah') {
			$('#input_barang').select2('data', null);
			$('#input_pabrikan').select2('data', null);
		}
	}
	function toggle_form_master_merk_kantong_darah(state) {
		if (state === 'enable') {
			$('#input_merk_kode').prop('readonly', true);

			$('#input_merk').prop('readonly', false);
			$('#input_barang').select2('enable', true);
			$('#input_pabrikan').select2('enable', true);
			$('#select_antikoagulan').prop('disabled', false);
			$('#input_no_ce').prop('readonly', false);
			$('#input_no_reg_akl').prop('readonly', false);
			$('#input_kapasitas_volume').prop('readonly', false);
			$('#select_jenis_kantong').prop('disabled', false);
			$('#checkbox_berat_sel_darah_merah').prop('disabled', false);
			if ($('#checkbox_berat_sel_darah_merah').prop('checked')) {
				$('#input_berat_sel_darah_merah').prop('readonly', false);
			} else {
				$('#input_berat_sel_darah_merah').prop('readonly', true);
			}
			$('#checkbox_berat_trombosit').prop('disabled', false);
			if ($('#checkbox_berat_trombosit').prop('checked')) {
				$('#input_berat_trombosit').prop('readonly', false);
			} else {
				$('#input_berat_trombosit').prop('readonly', true);
			}
			$('#checkbox_berat_plasma').prop('disabled', false);
			if ($('#checkbox_berat_plasma').prop('checked')) {
				$('#input_berat_plasma').prop('readonly', false);
			} else {
				$('#input_berat_plasma').prop('readonly', true);
			}
			$('#checkbox_status_aktif').prop('disabled', false);
		} else if (state === 'disable') {
			$('#input_merk_kode').prop('readonly', true);

			$('#input_merk').prop('readonly', true);
			$('#input_barang').select2('enable', false);
			$('#input_pabrikan').select2('enable', false);
			$('#select_antikoagulan').prop('disabled', true);
			$('#input_no_ce').prop('readonly', true);
			$('#input_no_reg_akl').prop('readonly', true);
			$('#input_kapasitas_volume').prop('readonly', true);
			$('#select_jenis_kantong').prop('disabled', true);
			$('#checkbox_berat_sel_darah_merah').prop('disabled', true);
			$('#input_berat_sel_darah_merah').prop('readonly', true);
			$('#checkbox_berat_trombosit').prop('disabled', true);
			$('#input_berat_trombosit').prop('readonly', true);
			$('#checkbox_berat_plasma').prop('disabled', true);
			$('#input_berat_plasma').prop('readonly', true);
			$('#checkbox_status_aktif').prop('disabled', true);
		}
	}
	function simpan_master_merk_kantong_darah() {
		$.ajax({
			url: "<?php echo site_url('master/mst_kantong_darah/simpan_master_merk_kantong_darah'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#form_master_merk_kantong_darah').serializeObject(),
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					bootbox.alert(response.msg, function() {
						reset_form('form_master_merk_kantong_darah');
						toggle_form_master_merk_kantong_darah('disable');
						load_master_merk_kantong_darah();
						$('#btn_tambah').prop('disabled', false);
						$('#btn_ubah').prop('disabled', true);
						$('#btn_simpan').prop('disabled', true);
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
	function load_master_merk_kantong_darah(init = false) {
		$.ajax({
			url: "<?php echo site_url('master/mst_kantong_darah/get_master_merk_kantong_darah'); ?>",
			type: 'post',
			dataType: 'json',
			beforeSend: function () {
				tabel_merk_kantong_darah.clear().draw();
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					tabel_merk_kantong_darah.clear().draw();
					tabel_merk_kantong_darah.rows.add(response.data).draw();
					tabel_merk_kantong_darah.columns.adjust();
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
				tabel_merk_kantong_darah.columns.adjust();
				$('#loading').modal('hide');
			}
		});
	}
	function detail_master_merk_kantong_darah(merk_kode) {
		if (merk_kode !== undefined && merk_kode !== null && merk_kode !== '') {
			$.ajax({
				url: "<?php echo site_url('master/mst_kantong_darah/get_master_merk_kantong_darah'); ?>",
				type: 'post',
				dataType: 'json',
				data: {merk_kode: merk_kode},
				beforeSend: function () {
					$('#loading').modal('show');
				},
				success: function (response) {
					if (response.status) {
						$('#input_merk_kode').val(response.data.merk_kode);
						$('#input_merk').val(response.data.merk);
						$('#input_barang').select2('data', {id: response.data.barang_kode, text: response.data.barang});
						$('#input_pabrikan').select2('data', {id: response.data.pabrikan_kode, text: response.data.pabrikan});
						$('#select_antikoagulan').val(response.data.antikoagulan_kode);
						$('#input_no_ce').val(response.data.no_ce);
						$('#input_no_reg_akl').val(response.data.no_reg_akl);
						$('#input_kapasitas_volume').val(response.data.kapasitas_volume);
						$('#select_jenis_kantong').val(response.data.jenis_kantong_kode);
						if (response.data.berat_sel_darah_merah !== undefined && response.data.berat_sel_darah_merah !== null && response.data.berat_sel_darah_merah !== '') {
							$('#checkbox_berat_sel_darah_merah').prop('checked', true);
							$('#input_berat_sel_darah_merah').val(response.data.berat_sel_darah_merah);
						}
						if (response.data.berat_trombosit !== undefined && response.data.berat_trombosit !== null && response.data.berat_trombosit !== '') {
							$('#checkbox_berat_trombosit').prop('checked', true);
							$('#input_berat_trombosit').val(response.data.berat_trombosit);
						}
						if (response.data.berat_plasma !== undefined && response.data.berat_plasma !== null && response.data.berat_plasma !== '') {
							$('#checkbox_berat_plasma').prop('checked', true);
							$('#input_berat_plasma').val(response.data.berat_plasma);
						}
						if (response.data.status_aktif_kode === '1') {
							$('#checkbox_status_aktif').prop('checked', true);
						} else {
							$('#checkbox_status_aktif').prop('checked', false);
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
	}
	function show_batal_merk(merk_kode) {
		if (merk_kode !== undefined && merk_kode !== null && merk_kode !== '') {
			bootbox.confirm('Menghapus Master Merk akan menghapus semua lot merk tersebut, apakah Anda yakin?', function(result) {
				if (result){
					reset_form('form_batal_master_merk_kantong_darah');
					$('#input_batal_master_merk_kantong_darah_merk_kode').val(merk_kode);
					$('#modal_batal_master_merk_kantong_darah').modal('show');
				}
			})
		} else {
			bootbox.alert('Silahkan pilih merk kantong darah.');
		}
	}
	function batal_master_merk_kantong_darah() {
		$.ajax({
			url: "<?php echo site_url('master/mst_kantong_darah/batal_master_merk_kantong_darah'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#form_batal_master_merk_kantong_darah').serializeObject(),
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					bootbox.alert(response.msg, function() {
						reset_form('form_master_merk_kantong_darah');
						reset_form('form_batal_master_merk_kantong_darah');
						$('#modal_batal_master_merk_kantong_darah').modal('hide');
						load_master_merk_kantong_darah();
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
	function toggle_form_lot(state) {
		if (state === 'enable') {
			$('#input_lot_lot_kode').prop('readonly', true);
			$('#input_lot_tgl_expired').prop('readonly', true);

			$('#input_lot_lot').prop('readonly', false);
			$('#checkbox_lot_status_aktif').prop('disabled', false);
		} else if (state === 'disable') {
			$('#input_lot_lot_kode').prop('readonly', true);
			$('#input_lot_tgl_expired').prop('readonly', true);

			$('#input_lot_lot').prop('readonly', true);
			$('#checkbox_lot_status_aktif').prop('disabled', true);
		}
	}
	function show_lot(merk_kode) {
		if (merk_kode !== undefined && merk_kode !== null && merk_kode !== '') {
			$('#modal_lot').modal('show');
			reset_form('form_lot');
			toggle_form_lot('disable');
			$('#input_lot_merk_kode').val(merk_kode);
			tabel_lot.clear().draw();
			tabel_lot.columns.adjust();
			$('#btn_lot_tambah').prop('disabled', false);
			$('#btn_lot_ubah').prop('disabled', true);
			$('#btn_lot_simpan').prop('disabled', true);
			load_lot(merk_kode, true);
		} else {
			bootbox.alert('Silahkan pilih merk kantong darah.');
		}
	}
	function simpan_lot() {
		$.ajax({
			url: "<?php echo site_url('master/mst_kantong_darah/simpan_lot'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#form_lot').serializeObject(),
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					bootbox.alert(response.msg, function() {
						let temp_merk_kode = $('#input_lot_merk_kode').val();
						reset_form('form_lot');
						$('#input_lot_merk_kode').val(temp_merk_kode);
						toggle_form_lot('disable');
						load_lot(temp_merk_kode);
						$('#btn_lot_tambah').prop('disabled', false);
						$('#btn_lot_ubah').prop('disabled', true);
						$('#btn_lot_simpan').prop('disabled', true);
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
	function load_lot(merk_kode, init = false) {
		if (merk_kode !== undefined && merk_kode !== null && merk_kode !== '') {
			$.ajax({
				url: "<?php echo site_url('master/mst_kantong_darah/get_lot'); ?>",
				type: 'post',
				dataType: 'json',
				data: {merk_kode: merk_kode},
				beforeSend: function () {
					tabel_lot.clear().draw();
					$('#loading').modal('show');
				},
				success: function (response) {
					if (response.status) {
						tabel_lot.clear().draw();
						tabel_lot.rows.add(response.data).draw();
						tabel_lot.columns.adjust();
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
					tabel_lot.columns.adjust();
					$('#loading').modal('hide');
				}
			});
		}
	}
	function detail_lot(merk_kode, lot_kode) {
		if (merk_kode !== undefined && merk_kode !== null && merk_kode !== '' && lot_kode !== undefined && lot_kode !== null && lot_kode !== '') {
			$.ajax({
				url: "<?php echo site_url('master/mst_kantong_darah/get_lot'); ?>",
				type: 'post',
				dataType: 'json',
				data: {merk_kode: merk_kode, lot_kode: lot_kode},
				beforeSend: function () {
					reset_form('form_lot');
					$('#input_lot_merk_kode').val(merk_kode);
					$('#loading').modal('show');
				},
				success: function (response) {
					if (response.status) {
						$('#input_lot_lot_kode').val(response.data.lot_kode);
						$('#input_lot_lot').val(response.data.lot);
						$('#input_lot_tgl_expired').val(response.data.tgl_expired);
						if (response.data.status_aktif_kode === '1') {
							$('#checkbox_lot_status_aktif').prop('checked', true);
						} else {
							$('#checkbox_lot_status_aktif').prop('checked', false);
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
	}
	function show_batal_lot(merk_kode, lot_kode) {
		if (merk_kode !== undefined && merk_kode !== null && merk_kode !== '' && lot_kode !== undefined && lot_kode !== null && lot_kode !== '') {
			reset_form('form_batal_lot');
			$('#input_batal_lot_merk_kode').val(merk_kode);
			$('#input_batal_lot_lot_kode').val(lot_kode);
			$('#modal_batal_lot').modal('show');
		} else {
			bootbox.alert('Silahkan pilih lot.');
		}
	}
	function batal_lot() {
		$.ajax({
			url: "<?php echo site_url('master/mst_kantong_darah/batal_lot'); ?>",
			type: 'post',
			dataType: 'json',
			data: $('#form_batal_lot').serializeObject(),
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					bootbox.alert(response.msg, function() {
						let temp_merk_kode = $('#input_lot_merk_kode').val();
						reset_form('form_lot');
						$('#input_lot_merk_kode').val(temp_merk_kode);
						reset_form('form_batal_lot');
						$('#modal_batal_lot').modal('hide');
						load_lot($('#input_lot_merk_kode').val());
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
</script>