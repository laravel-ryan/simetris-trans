<style type="text/css">
	.table-middle{
		vertical-align: center !important;
		text-align: center !important;
	}
	.table-middle-row{
		vertical-align: middle !important;
		text-align: center !important;	
	}
	.tanggalRegistrasi{
		width: 125px;
		text-align: center;	
	}
	div.wrapper-judul {
		margin: 0px;
		text-align: left;
		background-image: -moz-linear-gradient(top, #770000, #FF0000);
		background-image: -webkit-linear-gradient(top, #770000, #FF0000);
		background-image: linear-gradient(to bottom, #770000, #FF0000);
	}
	h4.judul {
		display: inline-block;
		margin: 10px;
		padding: 0px;
		text-shadow: 2px 2px 8px palevioletred;
	}
	.table-hover tbody tr:hover > td, .table-hover tbody tr:hover > th {
		background-color: #fee97d;
	}
	#tableLaporanAftap {
		background-color: #FFFFFF;
	}
	thead{
		border-color: black !important;
	}
	.fixed-table-header>table {
		background-color: #FFFFFF;
	}
	.trBatalColor{
		background-color: #fbb6b9;
	}
	.input-prepend .left-col {
		width: 120px;
		margin-bottom: 2px;
		text-align: left;
	}
	.add-on {
		margin-top: 0px !important;
	}
	.input-prepend .left-col {
		width: 120px;
		margin-bottom: 2px;
		text-align: left;
	}
	.input-prepend .checkbox {
		margin-top: 5px;
		margin-right: 7px;
		margin-left: 5px;
	}
	.input-prepend i.icon-calendar {
		margin-top: -1px;
	}
	.add-on-textarea-body {
		height: 33px;
		resize: none;
	}
	.input-prepend .add-on-textarea {
		height: 33px;
	}
	.after-fluid-area {
		margin-top: -7px;
	}
	.input-prepend .right-col {
		width: 70px;
		margin-bottom: 2px;
		text-align: left;
	}
	.input-uppercase {
		text-transform: uppercase;
	}
</style>
<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">UPTD - Laporan Kinerja User AFTAP</span>
</div>

<div class="row-fluid">
	<ul id="myTab" class="nav nav-tabs nav-well">
		<li id="SkrinningUlangIMLTD" class="active"><a href="#SkrinningUlang" class="" data-toggle="tab">LAPORAN AFTAP</a></li>
	</ul>
	<div id="myTabContent" class="tab-content well" style="overflow: hidden;">
		<div class="tab-pane active" id="SkrinningUlang">
			<form id="form" class="form-inline">			
				<div class="row-fluid">
					<div class="span5">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputTanggalRegistrasi1">Tanggal Registrasi</label>
							</span>
							<div id="inputTanggalRegistrasi1" class="input-append date">
								<input id="tanggalRegistrasi1" class="tanggalRegistrasi" type="text" name="tanggalRegistrasi1" data-format="dd-MM-yyyy hh:mm" readonly value="<?php echo date('d-m-Y') . ' 00:00'; ?>" />
								<span class="add-on">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
								</span>
							</div>
							<div id="inputTanggalRegistrasi2" class="input-append date">
								<input id="tanggalRegistrasi2" class="tanggalRegistrasi" type="text" name="tanggalRegistrasi2" data-format="dd-MM-yyyy hh:mm" readonly value="<?php echo date('d-m-Y') . ' 23:59'; ?>" />
								<span class="add-on">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
								</span>
							</div>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="golonganDarah">Golongan Darah</label>
							</span>
							<?php showDropdownGolongandarah('id="golonganDarah" name="golonganDarah"'); ?>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="statusDiterima">Status Diterima</label>
							</span>
							<select id="statusDiterima" name="statusDiterima">
								<option value="">...</option>
								<option value="1">Diterima</option>
								<option value="0">Ditolak</option>
							</select>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="jenisKantongDarah">Jenis Kantong</label>
							</span>
							<?php dropdownJenisKantongDarah('id="jenisKantongDarah" name="jenisKantongDarah"'); ?>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="statusApheresis">Apheresis?</label>
							</span>
							<label class="checkbox">
								<input type="checkbox" id="statusApheresis" name="statusApheresis" value="1">&nbsp;Ya
							</label>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="rhesus">Rhesus</label>
							</span>
							<select id="rhesus" name="rhesus">
								<option value="">...</option>
								<option value="1">Positif</option>
								<option value="2">Negatif</option>
							</select>
						</div>
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="noRmPasien">No. RM Pasien</label>
							</span>
							<input type="text" id="noRmPasien" name="noRmPasien" placeholder="Masukkan No. RM Pasien" style="width: 150px;" maxlength="8">
						</div>

					</div>
					<div class="span7">
						<div class="kriteria" style="margin-left: 120px;">
							<button type="button" id="carilap" class="btn btn-primary" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-search"></i>Cari Laporan</button>
							<button type="button" id="downloadExcel" class="btn btn-success" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-download-alt"></i>Download Laporan</button>							
						</div>
					</div>
				</div>			
			</form>	
				
			<div class="wrapper-judul">
				<h4 class="judul">LAPORAN KINERJA USER AFTAP</h4>
			</div>
			<div>
				<table id="tableLaporanAftap"></table>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sistem sedang memproses data, silakan tunggu sejenak...</span>
	</div>
</div>

<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/js/bootstrap-table2/bootstrap-table.css">
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/js/bootstrap-editable/version2/bootstrap-editable/css/bootstrap-editable.css">
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/bootstrap-table2/bootstrap-table.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/bootstrap-table2/locale/bootstrap-table-en-US.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>

<script type="text/javascript">
$(document).ready(function(){
	$('.date').datetimepicker({
		language: 'pt-BR',
		pickTime: true,
		format: 'dd-MM-yyyy hh:mm',
		autoclose: true,
		endDate: new Date()
	});

	$('#tableLaporanAftap').bootstrapTable({
		undefinedText: '',
		height: 350,
		columns:
		[
			{field:'no',title:'NO'},
			{field:'tgl_aftap',title:'TANGGAL/JAM'},
			{field:'no_kartu',title:'NO. KARTU DONOR'},
			{field:'nama_pendonor',title:'NAMA PENDONOR'},
			{field:'no_kantong',title:'NO. BARCODE'},
			{field:'no_fisik',title:'NO. FISIK'},
			{field:'jenis_kantong',title:'JENIS KANTONG'},
			{field:'golongan_darah',title:'GOLONGAN DARAH'},
			{field:'nama_rhesus',title:'RHESUS'},
			{field:'vol_darah',title:'VOLUME DARAH'},
			{field:'jenis_donor',title:'JENIS DONOR'},
			{field:'no_rm_pasien',title:'NO. RM PASIEN'},
			{field:'nama_pasien',title:'NAMA PASIEN'},
			{field:'status_diterima_labu_teks',title:'STATUS DITERIMA'},
			{field:'keterangan_ditolak',title:'KETERANGAN DITOLAK'},
			{field:'petugas_regis',title:'PETUGAS REGISTER DONOR'},
			{field:'petugas_awal',title:'PETUGAS PEMERIKSAAN AWAL'},
			{field:'petugas_aftap',title:'PETUGAS AFTAP'}
		]
	});

	$('#jenisKantongDarah').val('');
	
	$('#noRmPasien').on('input', function() {
		var value = $(this).val();
		value = value.replace(/[^0-9xX]/g, '');
		if (value.length > 8) {
			value = value.substring(0, 8);
		}
		$(this).val(value);
	});
	
	$('#noRmPasien').on('blur', function() {
		var value = $(this).val();
		if (value.length > 0) {
			if (/^[0-9]+$/.test(value)) {
				value = value.padStart(8, '0');
			}
			$(this).val(value);
		}
	});
});

$(document).on("click", "#carilap", function(){
	$.ajax({
		url: "<?php echo site_url('uptd/laporan_kinerja_user_aftap/load_data_laporan') ?>",
		type: 'POST',
		dataType: 'JSON',
		data: $('#form').serialize(),
		beforeSend: function () {
			$('#loading').modal('show');
		},
		success: function (response) {
			if (response['detail_data'].length) {
				$('#tableLaporanAftap').bootstrapTable('load',response.detail_data);
				if ($('#tableLaporanAftap tbody tr td spam').hasClass('btl_js')){
					$(this).parent('td').addClass("trBatalColor");
				}
				$('#tableLaporanAftap spam').each(function(){
					if($(this).hasClass('btl_js')) {
						$(this).parent().parent().addClass('trBatalColor');
					} 
				});
			} else {
				$('#tableLaporanAftap').bootstrapTable('load',[]);
				toastr.info('Data tidak ditemukan, silakan ulangi pencarian');
			}
		},
		complete: function () {
			$('#loading').modal('hide');
		}
	});
});

$(document).on('click', '#downloadExcel', function () {
	var urldownload = "<?php echo site_url('uptd/laporan_kinerja_user_aftap/download_excel/print') ?>";
	$.fileDownload(urldownload, {
		preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
		failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
		httpMethod: "POST",
		data: $('#form').serialize()
	});
	return false;
});

</script>