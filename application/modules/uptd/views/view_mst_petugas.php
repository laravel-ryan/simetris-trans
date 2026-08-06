<style>
	.container{
		width: 98% !important;
	}
	.input-relatif{
		width: 100%;
	}
	.btn{
        font-size: 11px;
    }
</style>

<div class="row-fluid">
    <span class="blinker right"><?php echo $title; ?></span>
</div>
<div class="row-fluid">
	<div class="span3">
		<br>
		<legend><h5>ISI PETUGAS </h5></legend>
		<button type="button" id="btnTambahPetugas" class="btn btn-success"><i class="icon-white icon-file"></i> DATA BARU </button>
		<button type="button" id="btnRefreshPetugas" class="btn btn-info"><i class="icon-white icon-refresh"></i> REFRESH </button>
		<br>
		<br>
		<div class="control-group">
			<label>KODE</label>
			<input type="text" name="KODE" id="KODE" readOnly class="input-relatif" placeholder="(otomatis)">
		</div>
		<form id="formInputPetugas" class="form-horizontal">
			<br>
			<div class="control-group">
				<label>JENIS PETUGAS</label>
				<select name="TIPE" id="TIPE" class="input-relatif">
					<option value="1">Dokter</option>
					<option value="0">Non-Dokter</option>
				</select>
			</div>
			<br>
			<div class="control-group">
				<label>GELAR DEPAN</label>
				<input type="text" name="GELAR_DEPAN" id="GELAR_DEPAN" maxlength="20" class="input-relatif" placeholder="mis. dr.">
			</div>
			<br>
			<div class="control-group">
				<label>NAMA <span style="color:red">*</span></label>
				<input type="text" name="NAMA" id="NAMA" maxlength="100" class="input-relatif">
			</div>
			<br>
			<div class="control-group">
				<label>GELAR BELAKANG</label>
				<input type="text" name="GELAR_BELAKANG" id="GELAR_BELAKANG" maxlength="30" class="input-relatif" placeholder="mis. Sp.PK">
			</div>
			<br>
			<div class="control-group">
				<label>NIP</label>
				<input type="text" name="NIP" id="NIP" maxlength="30" class="input-relatif">
			</div>
			<br>
			<div class="control-group">
				<label>JENIS KELAMIN</label>
				<select name="JK" id="JK" class="input-relatif">
					<option value="L">Laki-laki</option>
					<option value="P">Perempuan</option>
				</select>
			</div>
			<br>
			<div class="control-group">
				<label>AKTIF ?</label>
				<select name="IS_AKTIF" id="IS_AKTIF" class="input-relatif">
					<option value="1">Aktif</option>
					<option value="0">Tidak Aktif</option>
				</select>
			</div>
		</form>
		<button type="button" id="btnSimpanPetugas" class="btn btn-primary"><i class="icon-white icon-check"></i> SIMPAN </button>
		<button type="button" id="btnUbahPetugas" class="btn btn-warning" style="display:none;"><i class="icon-white icon-edit"></i> UBAH </button>
		<button type="button" id="btnBatalUbahPetugas" class="btn btn-inverse" style="display:none;"><i class="icon-white icon-remove"></i> BATAL </button>
		<button type="button" id="btnHapusPetugas" class="btn btn-danger" style="display:none;"><i class="icon-white icon-trash"></i> HAPUS </button>
		<br>
		<br>
	</div>
	<div class="span9">
		<br>
		<legend><h5>DATA PETUGAS </h5></legend>
		<div class="row-fluid">
			<table id="tbl_mst_petugas" class="table table-striped" width="100%"></table>
		</div>
		<br>
	</div>
	<br>
</div>
<br>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/trans_akuntansi.js"></script>

<script type="text/javascript">

	var $tbl_mst_petugas;
	var UPDATE_MODE = false;
	var $selectedObj = {};

	$(document).ready(function(){

		$(document).on("keydown", "input,select", function(event) {
			if (event.keyCode == 13) {
				var formInput = $('#formInputPetugas').find('input,select');
				var idx = formInput.index(this);
				if (idx > -1 && (idx + 1 < formInput.length)) {
					var nextInput = formInput[idx + 1];
					while ((nextInput.disabled || nextInput.type == "hidden") && (idx + 1 < formInput.length)) {
						idx++;
						nextInput = formInput[idx + 1];
					}
					nextInput.focus();
				}
				return false;
			}
		});

		$tbl_mst_petugas = $('#tbl_mst_petugas').DataTable({
			scrollX: true,
			scrollCollapse: true,
			pagingType: 'full_numbers',
			pageLength: 15,
			bLengthChange: true,
			bPaginate: true,
			bFilter: true,
			bInfo: true,
			autoWidth: true,
			columns: [
				{title: 'PILIH', width: '6%', data: null, name: '',
					render: function (data, type, row, meta) {
						if (isEmpty(row.KODE)) {
							return '<i> Tidak Valid</i>';
						}
						return '<button type="button" class="btn-pilih-petugas btn btn-info btn-mini">&nbsp;Lihat</button>';
					}
				},
				{title: 'KODE', width: '6%', data: 'KODE', name: 'KODE'},
				{title: 'JENIS', width: '10%', data: 'TIPE', name: 'TIPE',
					render: function (data, type, row, meta) {
						return (row.TIPE == '1') ? 'Dokter' : 'Non-Dokter';
					}
				},
				{title: 'GELAR DEPAN', width: '10%', data: 'GELAR_DEPAN', name: 'GELAR_DEPAN'},
				{title: 'NAMA', width: '22%', data: 'NAMA', name: 'NAMA'},
				{title: 'GELAR BELAKANG', width: '12%', data: 'GELAR_BELAKANG', name: 'GELAR_BELAKANG'},
				{title: 'NIP', width: '16%', data: 'NIP', name: 'NIP'},
				{title: 'JK', width: '6%', data: 'JK', name: 'JK',
					render: function (data, type, row, meta) {
						return (row.JK == 'P') ? 'P' : 'L';
					}
				},
				{title: 'AKTIF ?', width: '8%', data: 'IS_AKTIF', name: 'IS_AKTIF',
					render: function (data, type, row, meta) {
						return (row.IS_AKTIF == '1') ? 'Aktif' : '<i>Tidak Aktif</i>';
					}
				},
			],
		});

		formModeNew();
		getPetugas();

		$('#btnTambahPetugas').on('click', function(event) {
			event.preventDefault();
			formModeNew();
		});

		$('#btnRefreshPetugas').on('click', function(event) {
			event.preventDefault();
			formModeNew();
			getPetugas();
		});

		$(document).on('click', '.btn-pilih-petugas', function () {
			var row  = $(this).closest('tr');
			var data = $tbl_mst_petugas.row(row).data();
			if (!isEmpty(data.KODE)) {
				$selectedObj = data;
				getObjPetugas();
			}
		});

		$('#btnSimpanPetugas').on('click', function(event) {
			event.preventDefault();
			if (checkDataInput()) {
				bootbox.dialog("Simpan data petugas baru ?", [{
					"label": "Tidak", "class": "btn-warning", "callback": function() { return; }
				}, {
					"label": "Ya", "class": "btn-success", "callback": function() { addPetugas(); }
				}]);
			}
		});

		$('#btnUbahPetugas').on('click', function(event) {
			event.preventDefault();
			if (checkDataInput()) {
				bootbox.dialog("Simpan perubahan data ?", [{
					"label": "Tidak", "class": "btn-warning", "callback": function() { return; }
				}, {
					"label": "Ya", "class": "btn-success", "callback": function() { updatePetugas(); }
				}]);
			}
		});

		$('#btnBatalUbahPetugas').on('click', function(event) {
			event.preventDefault();
			formModeNew();
		});

		$('#btnHapusPetugas').on('click', function(event) {
			event.preventDefault();
			if (isEmpty($('#KODE').val())) { return; }
			bootbox.dialog("Hapus data petugas ini ? Tindakan tidak dapat dibatalkan.", [{
				"label": "Tidak", "class": "btn-warning", "callback": function() { return; }
			}, {
				"label": "Ya, Hapus", "class": "btn-danger", "callback": function() { deletePetugas(); }
			}]);
		});

		function formModeNew(){
			UPDATE_MODE = false;
			$selectedObj = {};
			clear_form('formInputPetugas');
			enable_form('formInputPetugas');
			$('#KODE').val('');
			$('#TIPE').prop('selectedIndex', 0);
			$('#IS_AKTIF').prop('selectedIndex', 0);
			$('#GELAR_DEPAN').focus();
			$('#btnSimpanPetugas').show();
			$('#btnUbahPetugas').hide();
			$('#btnBatalUbahPetugas').hide();
			$('#btnHapusPetugas').hide();
		}

		function addPetugas(){
			collectingData();
			$('#loading').modal('show');
			$.ajax({
				url: '<?php echo site_url('uptd/mst_petugas/add_petugas') ?>',
				type: 'POST', dataType: 'json', data: $selectedObj
			})
			.done(function(res) {
				if (res.status == false) {
					bootbox.alert(res.msg);
					return false;
				}
				bootbox.dialog(res.msg, [{
					"label": "OK", "class": "btn-success", "callback": function() {
						getPetugas();
						formModeNew();
					}
				}]);
			})
			.fail(function() { bootbox.alert("Proses gagal, silakan ulangi proses"); })
			.always(function() { $('#loading').modal('hide'); });
		}

		function updatePetugas(){
			collectingData();
			$('#loading').modal('show');
			$.ajax({
				url: '<?php echo site_url('uptd/mst_petugas/update_petugas') ?>',
				type: 'POST', dataType: 'json', data: $selectedObj
			})
			.done(function(res) {
				if (res.status == false) {
					bootbox.alert(res.msg);
					return false;
				}
				bootbox.dialog(res.msg, [{
					"label": "OK", "class": "btn-success", "callback": function() {
						getPetugas();
						formModeNew();
					}
				}]);
			})
			.fail(function() { bootbox.alert("Proses gagal, silakan ulangi proses"); })
			.always(function() { $('#loading').modal('hide'); });
		}

		function deletePetugas(){
			$('#loading').modal('show');
			$.ajax({
				url: '<?php echo site_url('uptd/mst_petugas/delete_petugas') ?>',
				type: 'POST', dataType: 'json', data: { KODE: $('#KODE').val() }
			})
			.done(function(res) {
				if (res.status == false) {
					bootbox.alert(res.msg);
					return false;
				}
				bootbox.dialog(res.msg, [{
					"label": "OK", "class": "btn-success", "callback": function() {
						getPetugas();
						formModeNew();
					}
				}]);
			})
			.fail(function() { bootbox.alert("Proses gagal, silakan ulangi proses"); })
			.always(function() { $('#loading').modal('hide'); });
		}

		function getPetugas(){
			$('#loading').modal('show');
			$tbl_mst_petugas.clear().draw();
			$.ajax({
				url: "<?php echo site_url('uptd/mst_petugas/get_petugas') ?>",
				type: 'POST', dataType: 'json', data: {}
			})
			.done(function(response) {
				if (response.status) {
					$tbl_mst_petugas.rows.add(response.data).draw();
				}
			})
			.fail(function() { bootbox.alert('Pengambilan data gagal.'); })
			.always(function() { $('#loading').modal('hide'); });
		}

		function getObjPetugas(){
			$('#loading').modal('show');
			$.ajax({
				url: "<?php echo site_url('uptd/mst_petugas/get_obj_petugas') ?>",
				type: 'POST', dataType: 'json', data: $selectedObj
			})
			.done(function(response) {
				if (response) {
					$selectedObj = response;
					if (isEmpty($selectedObj.KODE)) {
						showNotification("error", "Data tidak ditemukan silakan refresh data.");
						return false;
					}
					UPDATE_MODE = true;
					enable_form('formInputPetugas');
					$('#KODE').val($selectedObj.KODE);
					$('#TIPE').val($selectedObj.TIPE == '1' ? '1' : '0');
					$('#GELAR_DEPAN').val($selectedObj.GELAR_DEPAN);
					$('#NAMA').val($selectedObj.NAMA);
					$('#GELAR_BELAKANG').val($selectedObj.GELAR_BELAKANG);
					$('#NIP').val($selectedObj.NIP);
					$('#JK').val($selectedObj.JK == 'P' ? 'P' : 'L');
					$('#IS_AKTIF').val($selectedObj.IS_AKTIF == '0' ? '0' : '1');

					$('#btnSimpanPetugas').hide();
					$('#btnUbahPetugas').show();
					$('#btnBatalUbahPetugas').show();
					$('#btnHapusPetugas').show();
				}
			})
			.fail(function() { bootbox.alert('Pengambilan data object gagal.'); })
			.always(function() { $('#loading').modal('hide'); });
		}

		function checkDataInput(){
			if (isEmpty($('#NAMA').val())) {
				showNotification("error", "Lengkapi data Nama Petugas.");
				$('#NAMA').focus();
				return false;
			}
			return true;
		}

		function collectingData(){
			$selectedObj.KODE           = $('#KODE').val();
			$selectedObj.TIPE           = $('#TIPE').val();
			$selectedObj.GELAR_DEPAN    = $('#GELAR_DEPAN').val();
			$selectedObj.NAMA           = $('#NAMA').val();
			$selectedObj.GELAR_BELAKANG = $('#GELAR_BELAKANG').val();
			$selectedObj.NIP            = $('#NIP').val();
			$selectedObj.JK             = $('#JK').val();
			$selectedObj.IS_AKTIF       = $('#IS_AKTIF').val();
		}

	});

	function clear_form(formId){
		$('#' + formId).find('input[type="text"], textarea').val('');
		$('#' + formId).find('select').prop('selectedIndex', 0);
	}
	function enable_form(formId){
		$('#' + formId).find('input, select, textarea').prop('disabled', false);
	}
	function disable_form(formId){
		$('#' + formId).find('input, select, textarea').prop('disabled', true);
	}

</script>
