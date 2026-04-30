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
	textarea {
		resize: vertical;
	}
	#textarea_icd10_inklusi, #textarea_icd9cm_inklusi, #textarea_kueri_inklusi_lain {
		width: 320px;
	}
	input.icd10-icd9cm {
		width: 420px;
	}
	#tbl_icd10_inklusi .select2-container .select2-choice, #tbl_icd9cm_inklusi .select2-container .select2-choice {
		width: 420px !important;
		text-align: left !important;
	}
</style>

<div class="row-fluid">
	<span class="blinker right"><?php echo $title ?></span>
</div>
<div class="row-fluid">
	<div class="btn-group">
		<button type="button" id="btn_tambah" class="btn btn-primary"><i class="fa fa-plus"></i>&nbsp;Tambah</button>
		<button type="button" id="btn_ubah" class="btn btn-warning" disabled><i class="fa fa-pencil"></i>&nbsp;Ubah</button>
		<button type="button" id="btn_simpan" class="btn btn-success" onclick="simpan_master_clinical_pathway_rs()" disabled><i class="fa fa-save"></i>&nbsp;Simpan</button>
	</div>
</div>
<form id="form_master_clinical_pathway_rs" class="well form-horizontal">
	<div class="row-fluid">
		<div class="span6">
			<div class="control-group">
				<label class="control-label" for="input_kode_master_clinical_pathway_rs">Kode</label>
				<div class="controls">
					<input type="text" id="input_kode_master_clinical_pathway_rs" name="mcprs_kode" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_nama_cp">Nama CP</label>
				<div class="controls">
					<input type="text" id="input_nama_cp" name="nama_cp" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="textarea_keterangan_cp">Keterangan CP</label>
				<div class="controls">
					<textarea id="textarea_keterangan_cp" name="keterangan_cp" readonly></textarea>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="input_file_sop">File SOP</label>
				<div class="controls">
					<input type="file" id="input_file_sop" name="file_sop" accept=".pdf" disabled>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="checkbox_isaktif">Aktif</label>
				<div class="controls">
					<input type="checkbox" id="checkbox_isaktif" name="status_aktif_kode" disabled style="margin-top: 3px;">
				</div>
			</div>
		</div>
		<div class="span6">
			<div class="control-group">
				<label class="control-label" for="textarea_icd10_inklusi">ICD10 Utama Inklusi</label>
				<div class="controls">
					<textarea id="textarea_icd10_inklusi" name="icd10_inklusi" rows="2" readonly></textarea>
					<span id="span_edit_icd10_inklusi" style="cursor:pointer; vertical-align: top;" onclick="edit_icd10_inklusi(this)" is_disabled="ya">
						<i class="icon-pencil"></i>
					</span>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="textarea_icd9cm_inklusi">ICD9CM Inklusi</label>
				<div class="controls">
					<textarea id="textarea_icd9cm_inklusi" name="icd9cm_inklusi" rows="2" readonly></textarea>
					<span id="span_edit_icd9cm_inklusi" style="cursor:pointer; vertical-align: top;" onclick="edit_icd9cm_inklusi(this)" is_disabled="ya">
						<i class="icon-pencil"></i>
					</span>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="textarea_kueri_inklusi_lain">Kueri Inklusi Lain</label>
				<div class="controls">
					<textarea id="textarea_kueri_inklusi_lain" name="kueri_inklusi_lain" rows="5" readonly></textarea>
				</div>
			</div>
		</div>
	</div>
</form>
<div class="bs-docs-example">
	<div class="row-fluid">
		<table class="table" id="tbl_master_clinical_pathway_rs" style="margin: 0px;">
			<thead>
				<tr>
					<!-- <th>No.</th> -->
					<th>Kode</th>
					<th>Nama CP</th>
					<th>Keterangan CP</th>
					<th>SOP</th>
					<th>ICD10 Inklusi</th>
					<th>ICD9CM Inklusi</th>
					<th>Kueri Inklusi Lain</th>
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
<div id="modal_icd10_inklusi" class="modal hide fade modal-center" tabindex="-1" role="dialog" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" onclick="simpan_icd10_inklusi()"><i class="fa fa-sm fa-close"></i></button>
		<h4 style="margin-top: 7px;"><span>ICD10 Inklusi</span></h4>
	</div>
	<div class="modal-body">
		<div class="row-fluid" style="margin-bottom: 5px;">
			<div class="row-fluid">
				<div class="btn-group right">
					<button type="button" class="btn btn-primary" onclick="tambah_icd10_inklusi()"><i class="fa fa-plus"></i>&nbsp;Tambah</button>
					<button type="button" class="btn btn-success" onclick="simpan_icd10_inklusi()"><i class="fa fa-save"></i>&nbsp;Simpan</button>
				</div>
			</div>
			<table class="table" id="tbl_icd10_inklusi" style="margin: 0px;">
				<thead>
					<tr>
						<th>Kode - Penyakit</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</div>
	</div>
</div>
<div id="modal_icd9cm_inklusi" class="modal hide fade modal-center" tabindex="-1" role="dialog" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" onclick="simpan_icd9cm_inklusi()"><i class="fa fa-sm fa-close"></i></button>
		<h4 style="margin-top: 7px;"><span>ICD9CM Inklusi</span></h4>
	</div>
	<div class="modal-body">
		<div class="row-fluid" style="margin-bottom: 5px;">
			<div class="row-fluid">
				<div class="btn-group right">
					<button type="button" class="btn btn-primary" onclick="tambah_icd9cm_inklusi()"><i class="fa fa-plus"></i>&nbsp;Tambah</button>
					<button type="button" class="btn btn-success" onclick="simpan_icd9cm_inklusi()"><i class="fa fa-save"></i>&nbsp;Simpan</button>
				</div>
			</div>
			<table class="table" id="tbl_icd9cm_inklusi" style="margin: 0px;">
				<thead>
					<tr>
						<th>Kode - Keterangan</th>
						<th>Aksi</th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>
		</div>
	</div>
</div>
<script type="text/javascript">
	let tabel_master_clinical_pathway_rs;
	let tabel_icd10_inklusi;
	let tabel_icd9cm_inklusi;
	$(document).ready(function() {
		load_master_clinical_pathway_rs(true);
		$(document).on('click', '#btn_tambah', function() {
			reset_form('form_master_clinical_pathway_rs');
			tabel_icd10_inklusi.clear().draw();
			tabel_icd9cm_inklusi.clear().draw();
			toggle_form_master_clinical_pathway_rs('enable');
			$('#input_nama_cp').focus();
			$('#checkbox_isaktif').prop('checked', true);
			$('#tbl_master_clinical_pathway_rs').find('tbody tr').removeClass('selected');
			$('#btn_ubah').prop('disabled', true);
			$('#btn_simpan').prop('disabled', false);
		});
		$(document).on('click', '#btn_ubah', function() {
			toggle_form_master_clinical_pathway_rs('enable');
			$('#btn_tambah').prop('disabled', false);
			$('#btn_ubah').prop('disabled', true);
			$('#btn_simpan').prop('disabled', false);
		});
		$(document).on('click', '#tbl_master_clinical_pathway_rs tr:not(.selected)', function() {
			reset_form('form_master_clinical_pathway_rs');
			tabel_icd10_inklusi.clear().draw();
			tabel_icd9cm_inklusi.clear().draw();
			toggle_form_master_clinical_pathway_rs('disable');
			let data = tabel_master_clinical_pathway_rs.row($(this)).data();
			if (data.mcprs_kode !== undefined && data.mcprs_kode !== null && data.mcprs_kode !== '') {
				detail_master_clinical_pathway_rs(data.mcprs_kode);
			}
			$('#tbl_master_clinical_pathway_rs').find('tbody tr').removeClass('selected');
			$(this).addClass('selected');
			$('#btn_ubah').prop('disabled', false);
			$('#btn_simpan').prop('disabled', true);
		});
		tabel_master_clinical_pathway_rs = $('#tbl_master_clinical_pathway_rs').DataTable({
			scrollY: '480px',
			scrollX: false,
			paging: false,
			dom: 'ft',
			sort: true,
			searching: false,
			columns: [
				// {data: null, name: 'no', className: 'col-center nowrap', width: '20px', orderable: false},
				{data: 'mcprs_kode', className: 'col-center nowrap'},
				{data: 'nama_cp', className: 'nowrap'},
				{data: 'keterangan_cp', className: 'nowrap'},
				{
					data: null,
					name: 'file_sop',
					className: 'col-center nowrap',
					render: function (data, type, full, meta) {
						let html = '<button type="button" class="btn btn-success" onclick="view_file_sop(' + data.mcprs_kode + ')"><i class="fa fa-lg fa-eye"></i></button>';
						return html;
					}
				},
				{data: 'icd10_kode_inklusi', className: ''},
				{data: 'icd9cm_kode_inklusi', className: ''},
				{data: 'kueri_inklusi_lain', className: ''},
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
				}
			],
			rowCallback: function(row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});
		tabel_icd10_inklusi = $('#tbl_icd10_inklusi').DataTable({
			scrollY: '240px',
			scrollX: false,
			paging: false,
			dom: 'ft',
			sort: false,
			searching: false,
			columns: [
				{
					data: null,
					name: 'kode',
					className: 'col-center',
					render: function (data, type, full, meta) {
						let html;
						if (data.kode !== undefined && data.kode !== null && data.kode !== '') {
							html = '<input class="old-input-kode-icd10 input-kode-icd10 icd10-icd9cm" type="text">';
						} else {
							html = '<input class="new-input-kode-icd10 input-kode-icd10 icd10-icd9cm" type="text">';
						}
						return html;
					}
				},
				{
					data: null,
					name: 'aksi',
					className: 'col-center',
					render: function (data, type, full, meta) {
						let html = '<button type="button" class="btn btn-danger" onclick="hapus_icd10_inklusi(this)"><i class="fa fa-lg fa-trash"></i></button>';
						return html;
					}
				}
			],
			rowCallback: function(row, data, index) {
				let temp_kode = $(row).find('input.input-kode-icd10').val();
				if (temp_kode !== undefined && temp_kode !== null && temp_kode !== '') {
				} else {
					$(row).find('input.input-kode-icd10').select2({
						allowClear: true,
						placeholder: 'Pilih ICD10',
						minimumInputLength: 2,
						ajax: {
							url: "<?php echo site_url('master/mst_clinical_pathway_rs/get_icd10'); ?>",
							dataType: 'json',
							data: function (term, page) {
								return {kode: term};
							},
							results: function (data, page) {
								return {results: data};
							}
						}
					});
				}
				$(row).find('input.old-input-kode-icd10').select2('data', {id: data.kode, text: data.text});
			}
		});
		tabel_icd9cm_inklusi = $('#tbl_icd9cm_inklusi').DataTable({
			scrollY: '240px',
			scrollX: false,
			paging: false,
			dom: 'ft',
			sort: false,
			searching: false,
			columns: [
				{
					data: null,
					name: 'kode',
					className: 'col-center',
					render: function (data, type, full, meta) {
						let html;
						if (data.kode !== undefined && data.kode !== null && data.kode !== '') {
							html = '<input class="old-input-kode-icd9cm input-kode-icd9cm icd10-icd9cm" type="text">';
						} else {
							html = '<input class="new-input-kode-icd9cm input-kode-icd9cm icd10-icd9cm" type="text">';
						}
						return html;
					}
				},
				{
					data: null,
					name: 'aksi',
					className: 'col-center',
					render: function (data, type, full, meta) {
						let html = '<button type="button" class="btn btn-danger" onclick="hapus_icd9cm_inklusi(this)"><i class="fa fa-lg fa-trash"></i></button>';
						return html;
					}
				}
			],
			rowCallback: function(row, data, index) {
				let temp_kode = $(row).find('input.input-kode-icd9cm').val();
				if (temp_kode !== undefined && temp_kode !== null && temp_kode !== '') {
				} else {
					$(row).find('input.input-kode-icd9cm').select2({
						allowClear: true,
						placeholder: 'Pilih ICD9CM',
						minimumInputLength: 2,
						ajax: {
							url: "<?php echo site_url('master/mst_clinical_pathway_rs/get_icd9cm'); ?>",
							dataType: 'json',
							data: function (term, page) {
								return {kode: term};
							},
							results: function (data, page) {
								return {results: data};
							}
						}
					});
				}
				$(row).find('input.old-input-kode-icd9cm').select2('data', {id: data.kode, text: data.text});
			}
		});
	})
	function reset_form(form) {
		$('#' + form).find('input[type="text"]').val('');
		$('#' + form).find('input[type="file"]').val('');
		$('#' + form).find('input[type="hidden"]').val('');
		$('#' + form).find('input[type="number"]').val('');
		$('#' + form).find('input[type="checkbox"]').prop('checked', false);
		$('#' + form).find('input[type="radio"]').prop('checked', false);
		$('#' + form).find('textarea').val('');
		$('#' + form).find('select').val('').trigger('change');
	}
	function toggle_form_master_clinical_pathway_rs(state) {
		if (state === 'enable') {
			$('#input_kode_master_clinical_pathway_rs').prop('readonly', true);
			$('#textarea_icd10_inklusi').prop('readonly', true);
			$('#textarea_icd9cm_inklusi').prop('readonly', true);

			$('#input_nama_cp').prop('readonly', false);
			$('#textarea_keterangan_cp').prop('readonly', false);
			$('#input_file_sop').prop('disabled', false);
			$('#checkbox_isaktif').prop('disabled', false);
			$('#span_edit_icd10_inklusi').attr('is_disabled', 'tidak');
			$('#span_edit_icd9cm_inklusi').attr('is_disabled', 'tidak');
			$('#textarea_kueri_inklusi_lain').prop('readonly', false);
		} else if (state === 'disable') {
			$('#input_kode_master_clinical_pathway_rs').prop('readonly', true);
			$('#textarea_icd10_inklusi').prop('readonly', true);
			$('#textarea_icd9cm_inklusi').prop('readonly', true);

			$('#input_nama_cp').prop('readonly', true);
			$('#textarea_keterangan_cp').prop('readonly', true);
			$('#input_file_sop').prop('disabled', true);
			$('#checkbox_isaktif').prop('disabled', true);
			$('#span_edit_icd10_inklusi').attr('is_disabled', 'ya');
			$('#span_edit_icd9cm_inklusi').attr('is_disabled', 'ya');
			$('#textarea_kueri_inklusi_lain').prop('readonly', true);
		}
	}
	function edit_icd10_inklusi(span) {
		if ($(span).attr('is_disabled') === 'tidak') {
			$('#modal_icd10_inklusi').modal('show');
			tabel_icd10_inklusi.columns.adjust();
		}
	}
	function tambah_icd10_inklusi() {
		let data = [{
			'kode' : '',
			'penyakit': '',
			'text': ''
		}];
		tabel_icd10_inklusi.rows.add(data).draw();
		$('#tbl_icd10_inklusi').find('input.new-input-kode-icd10:last').select2('open');
	}
	function simpan_icd10_inklusi() {
		let arr_icd10 = [];
		$('#tbl_icd10_inklusi tbody tr').each(function(index, element) {
			let temp = $(element).find('input.input-kode-icd10').val();
			if (temp !== undefined && temp !== null && temp !== '') {
				arr_icd10.push(temp);
			}
		});
		let string_icd10 = arr_icd10.join('|');
		$('#textarea_icd10_inklusi').val(string_icd10);
		$('#modal_icd10_inklusi').modal('hide');
	}
	function hapus_icd10_inklusi(element) {
		tabel_icd10_inklusi.row($(element).parents('tr')).remove().draw();
	}
	function edit_icd9cm_inklusi(span) {
		if ($(span).attr('is_disabled') === 'tidak') {
			$('#modal_icd9cm_inklusi').modal('show');
			tabel_icd9cm_inklusi.columns.adjust();
		}
	}
	function tambah_icd9cm_inklusi() {
		let data = [{
			'kode' : '',
			'keterangan': '',
			'text': ''
		}];
		tabel_icd9cm_inklusi.rows.add(data).draw();
		$('#tbl_icd9cm_inklusi').find('input.new-input-kode-icd9cm:last').select2('open');
	}
	function simpan_icd9cm_inklusi() {
		let arr_icd9cm = [];
		$('#tbl_icd9cm_inklusi tbody tr').each(function(index, element) {
			let temp = $(element).find('input.input-kode-icd9cm').val();
			if (temp !== undefined && temp !== null && temp !== '') {
				arr_icd9cm.push(temp);
			}
		});
		let string_icd9cm = arr_icd9cm.join('|');
		$('#textarea_icd9cm_inklusi').val(string_icd9cm);
		$('#modal_icd9cm_inklusi').modal('hide');
	}
	function hapus_icd9cm_inklusi(element) {
		tabel_icd9cm_inklusi.row($(element).parents('tr')).remove().draw();
	}
	function load_master_clinical_pathway_rs(init = false) {
		$.ajax({
			url: "<?php echo site_url('master/mst_clinical_pathway_rs/get_mst_clinical_pathway_rs'); ?>",
			type: 'post',
			dataType: 'json',
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					tabel_master_clinical_pathway_rs.clear().draw();
					tabel_master_clinical_pathway_rs.rows.add(response.data).draw();
					tabel_master_clinical_pathway_rs.columns.adjust();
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
				tabel_master_clinical_pathway_rs.columns.adjust();
				$('#loading').modal('hide');
			}
		});
	}
	function detail_master_clinical_pathway_rs(mcprs_kode) {
		if (mcprs_kode !== undefined && mcprs_kode !== null && mcprs_kode !== '') {
			$.ajax({
				url: "<?php echo site_url('master/mst_clinical_pathway_rs/get_mst_clinical_pathway_rs'); ?>",
				type: 'post',
				dataType: 'json',
				data: {mcprs_kode: mcprs_kode},
				beforeSend: function () {
					reset_form('form_master_clinical_pathway_rs');
					tabel_icd10_inklusi.clear().draw();
					tabel_icd9cm_inklusi.clear().draw();
					$('#loading').modal('show');
				},
				success: function (response) {
					if (response.status) {
						$('#input_kode_master_clinical_pathway_rs').val(response.data.mcprs_kode);
						$('#input_nama_cp').val(response.data.nama_cp);
						$('#textarea_keterangan_cp').val(response.data.keterangan_cp);
						if (response.data.status_aktif_kode === '1') {
							$('#checkbox_isaktif').prop('checked', true);
						} else {
							$('#checkbox_isaktif').prop('checked', false);
						}
						$('#textarea_icd10_inklusi').val(response.data.icd10_kode_inklusi);
						$('#textarea_icd9cm_inklusi').val(response.data.icd9cm_kode_inklusi);
						$('#textarea_kueri_inklusi_lain').val(response.data.kueri_inklusi_lain);
						tabel_icd10_inklusi.clear().draw();
						tabel_icd10_inklusi.rows.add(response.data.list_icd10_inklusi).draw();
						tabel_icd10_inklusi.columns.adjust();
						tabel_icd9cm_inklusi.clear().draw();
						tabel_icd9cm_inklusi.rows.add(response.data.list_icd9cm_inklusi).draw();
						tabel_icd9cm_inklusi.columns.adjust();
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
	function simpan_master_clinical_pathway_rs() {
		$.ajax({
			url: "<?php echo site_url('master/mst_clinical_pathway_rs/simpan_mst_clinical_pathway_rs'); ?>",
			type: 'post',
			dataType: 'json',
			// data: $('#form_master_clinical_pathway_rs').serializeObject(),
			data: new FormData($('#form_master_clinical_pathway_rs')[0]),
            enctype: 'multipart/form-data',
            processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
            contentType: false,
            cache: false,
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response.status) {
					bootbox.alert(response.msg, function() {
						reset_form('form_master_clinical_pathway_rs');
						tabel_icd10_inklusi.clear().draw();
						tabel_icd9cm_inklusi.clear().draw();
						toggle_form_master_clinical_pathway_rs('disable');
						load_master_clinical_pathway_rs();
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
	function view_file_sop(mcprs_kode) {
		if (mcprs_kode !== undefined && mcprs_kode !== null && mcprs_kode !== '') {
			let params = 'id=' + mcprs_kode;
			window.open('<?php echo site_url('master/mst_clinical_pathway_rs/view_sop'); ?>?' + params , "Preview", "width=600 height=800,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
		}
	}
</script>