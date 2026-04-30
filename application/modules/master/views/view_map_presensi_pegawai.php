<!-- Style bootbox -->
<style>
	.bootbox{
		width: 300px !important;
		margin-left: -150px !important;
	}
	.bootbox .btn{
		height: 16px !important;
		width: 48px !important;
		padding-top: 5px !important;
	}
</style>

<style>
	.dataTable tbody .result-search{
		background-color: #87e474 !important;
	}
	.dataTable tbody .canceled{
		background-color: #ff8989 !important;
	}
	.dataTable tbody .paid{
		background-color: #5cdc94 !important;
	}
	.dataTable tbody .verified{
		background-color: #87a7de !important;
	}
	.dataTable tbody .requested{
		background-color: #ffecb4 !important;
	}
	.dataTable tbody .selected{
		background-color: #71dada !important;
	}
	.dataTable thead th{
		white-space: nowrap;
	}
	.dataTable tbody td{
		padding-left: 2px !important;
		padding-right: 2px !important;
		vertical-align: middle !important;
	}

</style>

<style>
	.title{
		width:120px;
	}
	.tanggal{
		width:60px;
		margin-top: 5px;
	}
	.tanggalReadOnly{
		width:60px;
	}
	.title-batal{
		width:40%;
		color: #000000;
	}
	.date{
		margin-top: -5px;
	}
	.time{
		margin-top: -5px;
	}
	.contentTukar{
		cursor: pointer;
		position: relative;
	}
	.contentTukarSelect{
		background-color: #9aa8c1;
	}

	.controlSelect{
		position: absolute;
		top: 5px;
		right: 5px;
	}
</style>

<!-- part menu info loading proses -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="notif" class="label label-important">Data sedang diproses. Mohon tunggu..</span> 
	</div>
</div>

<!-- header -->
<div class="row-fluid">
	<span class="blinker right">MAPING LOKASI PRESENSI PEGAWAI</span>
</div>

<div class="row-fluid" style="margin-top: 3px;">
	<div class="span12 well">
		<form action="" method="POST" id="formMappingPresensi" class="form form-inline">
			<input type="hidden" name="inputIdMapping" id="inputIdMapping" value="">
			<div class="row-fluid">
				<div class="span4">
					<table>
						<tbody>
							<tr>
								<td class="title"><label for="inputMesinPresensi">Mesin Presensi</label></td>
								<td>
									<input type="text" name="inputMesinPresensi" id="inputMesinPresensi" style="width: 218px" />
								</td>
							</tr>
							<tr>
								<td class="title"><label for="inputJenisMapping">Jenis Mapping</label></td>
								<td>
									<select name="inputJenisMapping" id="inputJenisMapping">
										<option value=""> ... </option>
										<option value="pegawai">Pegawai</option>
										<!-- <option value="residen">Residen</option> -->
										<option value="unit">Unit</option>
										<!-- <option value="instalasi">Instalasi</option> -->
									</select>
								</td>
							</tr>
							<tr>
								<td class="title"><label for="inputPegawai">Pegawai</label></td>
								<td>
									<input type="text" name="inputPegawai" id="inputPegawai" style="width: 218px" />
								</td>
							</tr>
							<tr>
								<td class="title"><label for="inputUnit">Unit</label></td>
								<td>
									<input type="text" name="inputUnit" id="inputUnit" style="width: 218px" />
								</td>
							</tr>
							<tr style="display: none;">
								<td class="title"><label for="inputInstalasi">Instalasi</label></td>
								<td>
									<input type="text" name="inputInstalasi" id="inputInstalasi" style="width: 218px" />
								</td>
							</tr>
							<tr>
								<td class="title"><label for="inputStatusAktif">Status Aktif</label></td>
								<td>
									<input type="checkbox" name="inputStatusAktif" id="inputStatusAktif" value="1" />
								</td>
							</tr>
							<tr>
								<td class="title"></td>
								<td>&nbsp;</td>
							</tr>
							<tr>
								<td class="title"></td>
								<td style="text-align: left;">
									<button type="button" class="btn btn-primary" id="btnTambah"><i class="icon icon-white icon-plus"></i>Tambah Baru</button>
									<button type="submit" class="btn btn-info" id="btnSimpan"><i class="icon icon-white icon-save"></i>Simpan</button>
									<button type="button" class="btn btn-success" id="btnReset"><i class="icon icon-white icon-refresh"></i>Refresh</button>
								</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="span4">
					<table>
						<tbody>
						</tbody>
					</table> 
				</div>
			</div>
		</form>
	</div>
</div>

<div class="row-fluid" style="margin-top: 3px;">
	<div class="span12 well">
		<table class="table table-bordered table-hover" id="tableDataMapping" style="width: 100%;">
		</table>
	</div>
</div>
<br>
<br>

<!-- JS Global Function -->
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/global/global-function.js"></script>
<!-- js previllages -->
<script>
	/*
	 * deklarasi previlages
	 */
	var globalPrevilageView = parseInt("<?php echo!empty($previllage['view']) ? 1 : 0; ?>");
	var globalPrevilageAdd = parseInt("<?php echo!empty($previllage['add']) ? 1 : 0; ?>");
	var globalPrevilageEdit = parseInt("<?php echo!empty($previllage['edit']) ? 1 : 0; ?>");
	var globalPrevilageDel = parseInt("<?php echo!empty($previllage['delete']) ? 1 : 0; ?>");
	var globalPrevilageCetak = parseInt("<?php echo!empty($previllage['cetak']) ? 1 : 0; ?>");
	var globalPrevilageVerif = parseInt("<?php echo!empty($previllage['validasi']) ? 1 : 0; ?>");
	var globalPrevilageBatalVerif = parseInt("<?php echo!empty($previllage['batal_validasi']) ? 1 : 0; ?>");

</script>

<script>
	var dtMapping;

	$(document).ready(function () {
		dtMapping = $('#tableDataMapping').DataTable({
			data: null,
			scrollY: 400,
			scrollX: true,
			paging: true,
			info: false,
			searching: true,
			ordering: true,
			header: false,
			footer: true,
			oLanguage: {"sZeroRecords": "", "sEmptyTable": ""},
			columns: [
				{data: null, title: 'No', visible: true, width: "10px", className: "dt-center th-nowrap"},
				{name: '', data: '', title: 'Pilih', visible: true, className: "dt-center th-nowrap", render: function (data, type, row, meta) {
					return '<button typ="button" class="btn btn-warning btnPilihKunj">Ubah</button>';
				}},
				{name: 'ID_MAPPING', data: 'ID_MAPPING', title: 'ID_MAPPING', visible: false, className: "dt-left th-nowrap"},
				{name: 'JENIS_MAPPING', data: 'JENIS_MAPPING', title: 'JENIS_MAPPING', visible: false, className: "dt-left th-nowrap"},
				{name: 'MESIN_KODE', data: 'MESIN_KODE', title: 'MESIN_KODE', visible: false, className: "dt-left th-nowrap"},
				{name: 'MESIN_LOC_CODE', data: 'MESIN_LOC_CODE', title: 'MESIN LOC CODE', visible: true, className: "dt-left th-nowrap"},
				{name: 'MESIN_NAMA', data: 'MESIN_NAMA', title: 'MESIN NAMA', visible: true, className: "dt-left th-nowrap"},
				{name: 'MESIN_LOKASI', data: 'MESIN_LOKASI', title: 'MESIN LOKASI', visible: true, className: "dt-left th-nowrap"},
				{name: 'MESIN_IP', data: 'MESIN_IP', title: 'MESIN IP', visible: true, className: "dt-center th-nowrap "},
				{name: 'KODE_PEGAWAI', data: 'KODE_PEGAWAI', title: 'KODE_PEGAWAI', visible: false, className: "dt-left th-nowrap"},
				{name: 'NAMA_PEGAWAI', data: 'NAMA_PEGAWAI', title: 'NAMA PEGAWAI', visible: true, className: "dt-left th-nowrap"},
				{name: 'PENEMPATAN_PEGAWAI', data: 'PENEMPATAN_PEGAWAI', title: 'PENEMPATAN PEGAWAI', visible: true, className: "dt-left th-nowrap"},
				{name: 'KODE_UNIT', data: 'KODE_UNIT', title: 'KODE_UNIT', visible: false, className: "dt-left th-nowrap"},
				{name: 'NAMA_UNIT', data: 'NAMA_UNIT', title: 'NAMA UNIT', visible: true, className: "dt-left th-nowrap"},
				{name: 'KODE_INSTALASI', data: 'KODE_INSTALASI', title: 'KODE_INSTALASI', visible: false, className: "dt-left th-nowrap"},
				{name: 'NAMA_INSTALASI', data: 'NAMA_INSTALASI', title: 'NAMA INSTALASI', visible: false, className: "dt-left th-nowrap"},
				{name: 'IS_AKTIF', data: 'IS_AKTIF', title: 'IS_AKTIF', visible: false, className: "dt-center th-nowrap"},
				{name: '', data: null, title: 'STATUS', visible: true, className: "dt-center th-nowrap", orderable: true, render: function (data, type, row, meta) {
					var html = '';
					if (row.IS_AKTIF == '1') {
						html += 'Aktif';
					}else{
						html += 'Tidak Aktif';
					}
					return html;
				}},
				],
			rowCallback: function (row, data, index) {
				var page_info = dtMapping.page.info();
				var start = page_info.start;
				var no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});
		dtMapping.columns.adjust();

		load_data();
		formInitMapping();
		$('#btnTambah').click();
	});

	function formInitMapping(){
		$('#inputIdMapping').val('');
		$('#inputJenisMapping').val('');
		$('#inputMesinPresensi').select2('enable', false);
		$('#inputMesinPresensi').select2('val', '');
		$('#inputPegawai').select2('enable', false);
		$('#inputPegawai').select2('val', '');
		$('#inputUnit').select2('enable', false);
		$('#inputUnit').select2('val', '');
		$('#inputInstalasi').select2('enable', false);
		$('#inputInstalasi').select2('val', '');
		$('#inputStatusAktif').prop('checked', false);

		$('#btnTambah').prop('disabled', false);
		$('#btnSimpan').prop('disabled', false);
		$('#btnReset').prop('disabled', false);
	}

	$(document).on('click', '#btnTambah', function () {
		formInitMapping();
		$('#inputMesinPresensi').select2('enable', true);
		$('#inputStatusAktif').prop('checked', true);

		$('#btnTambah').prop('disabled', false);
		$('#btnSimpan').prop('disabled', false);
		$('#btnReset').prop('disabled', false);
	});

	$(document).on('click', '#btnReset', function () {
		formInitMapping();
	});

	$(document).on('click', '.btnPilihKunj', function () {
		var dataRow = dtMapping.row($(this).closest('tr')).data();
		if (dataRow) {
			formInitMapping();
			$('#inputIdMapping').val(dataRow.ID_MAPPING);
			$('#inputJenisMapping').val(dataRow.JENIS_MAPPING);
			
			$('#inputMesinPresensi').select2('enable', true);
			$('#inputMesinPresensi').select2("data", {id: dataRow.MESIN_KODE, text: dataRow.MESIN_NAMA+' ('+dataRow.MESIN_IP+')'});
			// $('#inputMesinPresensi').select2('val', dataRow.MESIN_KODE);

			if(dataRow.JENIS_MAPPING == 'pegawai'){
				$('#inputPegawai').select2('enable', true);
				$('#inputPegawai').select2("data", {id: dataRow.KODE_PEGAWAI, text: dataRow.NAMA_PEGAWAI+' ('+dataRow.KODE_PEGAWAI+')'});
			}else if(dataRow.JENIS_MAPPING == 'unit'){
				$('#inputUnit').select2('enable', true);
				$('#inputUnit').select2("data", {id: dataRow.KODE_UNIT, text: dataRow.NAMA_UNIT+' ('+dataRow.KODE_UNIT+')'});
			}else if(dataRow.JENIS_MAPPING == 'instalasi'){
				$('#inputInstalasi').select2('enable', true);
				$('#inputInstalasi').select2("data", {id: dataRow.KODE_INSTALASI, text: dataRow.NAMA_INSTALASI+' ('+dataRow.KODE_INSTALASI+')'});
			}

			if (dataRow.IS_AKTIF == '1') {
				$('#inputStatusAktif').prop('checked', true);
			}else{
				$('#inputStatusAktif').prop('checked', false);
			}
			// setSelected();
			$('#tableDataMapping tbody tr').removeClass('selected');
			$(this).closest('tr').addClass('selected');
		}else{
			bootbox.alert("data kosong");
		}
	});

	function setSelected() {
		var idKunj1 = $('#contentTukar1 .inputIdKunj').val();
		var idKunj2 = $('#contentTukar2 .inputIdKunj').val();
		$('#tableDataMapping tbody tr').removeClass('selected');
		$('#tableDataMapping tbody tr').each(function () {
			var dataRow = dtMapping.row($(this)).data();
			if (dataRow.ID_KUNJ == idKunj1 || dataRow.ID_KUNJ == idKunj2) {
				$(this).addClass('selected');
			}
		});
	}

	function load_data(){
		$.ajax({type: 'POST',
			url: "<?php echo site_url('master/map_presensi_pegawai/load_data'); ?>",
			data: {},
			dataType: 'json',
			beforeSend: function () {
				$("#loading").modal('show');
				dtMapping.clear().draw();
			},
			error: function (xhr, status) {
				$("#loading").modal('hide');
				bootbox.alert("Terjadi masalah saat request data");
			}, success: function (res) {
				$("#loading").modal('hide');
				if (res.data) {
					dtMapping.rows.add(res.data).draw();
				} else {
					bootbox.alert(res.message);
				}
				dtMapping.columns.adjust();
			}
		});
	}

	$(document).on('change', '#inputJenisMapping', function () {
		$('#inputPegawai').select2('enable', false);
		$('#inputPegawai').select2('val', '');

		$('#inputUnit').select2('enable', false);
		$('#inputUnit').select2('val', '');

		$('#inputInstalasi').select2('enable', false);
		$('#inputInstalasi').select2('val', '');

		var val = $(this).val();
		if (val) {
			if(val == 'pegawai'){
				$('#inputPegawai').select2('enable', true);
			}else if(val == 'unit'){
				$('#inputUnit').select2('enable', true);
			}else if(val == 'instalasi'){
				$('#inputInstalasi').select2('enable', true);
			}
		}else{
			$('#inputPegawai').select2('enable', false);
			$('#inputPegawai').select2('val', '');

			$('#inputUnit').select2('enable', false);
			$('#inputUnit').select2('val', '');
		}
	});

	$(document).ready(function () {
		$('#inputMesinPresensi').select2({
			minimumInputLength: 3,
			allowClear: true,
			placeholder: "...",
			ajax: {
				url: "<?php echo site_url('master/map_presensi_pegawai/load_mesin_presensi'); ?>",
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term
					};
				},
				results: function (data, page) {
					return {results: data};
				}
			}
		});

		$('#inputPegawai').select2({
			minimumInputLength: 3,
			allowClear: true,
			placeholder: "...",
			ajax: {
				url: "<?php echo site_url('master/map_presensi_pegawai/load_pegawai'); ?>",
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term
					};
				},
				results: function (data, page) {
					return {results: data};
				}
			}
		});

		$('#inputUnit').select2({
			minimumInputLength: 3,
			allowClear: true,
			placeholder: "...",
			ajax: {
				url: "<?php echo site_url('master/map_presensi_pegawai/load_unit'); ?>",
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term
					};
				},
				results: function (data, page) {
					return {results: data};
				}
			}
		});

		$('#inputInstalasi').select2({
			minimumInputLength: 3,
			allowClear: true,
			placeholder: "...",
			ajax: {
				url: "<?php echo site_url('master/map_presensi_pegawai/load_instalasi'); ?>",
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term
					};
				},
				results: function (data, page) {
					return {results: data};
				}
			}
		});
	});

	$(document).ready(function () {
		$('#formMappingPresensi').validate({
			submitHandler: function () {
				$.ajax({type: 'POST',
					url: "<?php echo site_url('master/map_presensi_pegawai/save_mapping'); ?>",
					data: $('#formMappingPresensi').serialize(),
					dataType: 'json',
					beforeSend: function () {
						$("#loading").modal('show');
					},
					error: function (xhr, status) {
						$("#loading").modal('hide');
						toastr.error("Terjadi masalah saat request data");
					},
					success: function (res) {
						$("#loading").modal('hide');
						if (res.status == 1) {
							load_data();
							$('#btnTambah').click();
							toastr.success(res.message);
						} else {
							toastr.warning(res.message);
						}
					}
				});
				return false;
			}
		});
	});

</script>