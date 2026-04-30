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
	.control-label{
		width: 100px !important;
	}
	.controls{
		margin-left: 115px !important;
	}
	.dropdown-laporan{
		width: 180px !important;	
		margin-top: 5px;
	}

	.handsontable .htDimmed{
		color: #030000;
		font-size: 9pt;	
	}

	.handsontable .wtBorder {
		display: none !important;
	}

	.handsontable table.htCore{
		border-collapse: collapse !important;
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
	.row{
		margin-left: 0px;
	}
	.kriteria{
		display: inline;
	}
	.kriteria-label{
		display: inline-block;
		width: 100px !important;
	}
	.kriteria-input{
		display: inline-block;
		width: 370px;
	}
	.kriteria-input-pelayanan{
		display: inline-block;
		width: 200px;
	}
	thead{
		border-color: black !important;
	}
	select[name="tabelRawatInap_length"]{
		width: 50px;
	}
	div.dataTables_filter{
		display: none !important;
	}
	#tableLaporanSkrinningUlang {
		background-color: #FFFFFF;
	}
	#main-window-container {
		width: 75%;
	}
	.fixed-table-header>table {
		background-color: #FFFFFF;
	}
</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - LAPORAN SKRINNING ULANG IMLTD</span>
</div>

<div class="row-fluid">
	<ul id="myTab" class="nav nav-tabs nav-well">
		<li id="SkrinningUlangIMLTD" class="active"><a href="#SkrinningUlang" class="" data-toggle="tab">LAPORAN IMLTD</a></li>
	</ul>
	<div id="myTabContent" class="tab-content well">
		<div class="tab-pane active" id="SkrinningUlang">
			<form id="form" class="form-inline">			
				<div class="row">
					<div class="kriteria">
						<input type="checkbox" id="checkboxTanggalAftap" name="checkboxTanggalAftap" checked>						
					</div>
					<div class="kriteria-label">Tanggal Aftap</div>
					<div class="kriteria-input">
						<div id="inputTanggalAftap1" class="input-append date">
							<input id="tanggalAftap1" class="tanggalRegistrasi" style="margin-top: 5px;" type="text" name="tanggalAftap1" data-format="dd-MM-yyyy hh:mm" readonly value="<?php echo date('d-m-Y') . ' 00:00'; ?>" />
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div> s/d <div id="inputTanggalAftap2" class="input-append date">
							<input id="tanggalAftap2" class="tanggalRegistrasi" style="margin-top: 5px;" type="text" name="tanggalAftap2" data-format="dd-MM-yyyy hh:mm" readonly value="<?php echo date('d-m-Y') . ' 00:00'; ?>" />
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>						
					</div>

					<div class="kriteria">
						<input type="checkbox" id="checkboxTanggalSkrinning" name="checkboxTanggalSkrinning" checked>						
					</div>
					<div class="kriteria-label">Tanggal Skrinning</div>
					<div class="kriteria-input">
						<div id="inputTanggalSkrinning1" class="input-append date">
							<input id="tanggalSkrinning1" class="tanggalRegistrasi" style="margin-top: 5px;" type="text" name="tanggalSkrinning1" data-format="dd-MM-yyyy hh:mm" readonly value="<?php echo date('d-m-Y') . ' 00:00'; ?>" />
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div> s/d <div id="inputTanggalSkrinning2" class="input-append date">
							<input id="tanggalSkrinning2" class="tanggalRegistrasi" style="margin-top: 5px;" type="text" name="tanggalSkrinning2" data-format="dd-MM-yyyy hh:mm" readonly value="<?php echo date('d-m-Y') . ' 00:00'; ?>" />
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>						
					</div>

					<div class="row" style="margin-top: 10px;">
						<button type="button" id="carilap" class="btn btn-primary" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-search"></i>Cari Laporan</button>
						<button type="button" id="downloadExcel" class="btn btn-success" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-download-alt"></i>Download Laporan</button>							
					</div>
				</div>			
			</form>	
				
			<div class="wrapper-judul">
				<h4 class="judul">LAPORAN SKRINNING ULANG (IMLTD)</h4>
			</div>
			<div>
				<table id="tableLaporanSkrinningUlang"></table>
			</div>
		</div>
	</div>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sistem sedang memproses data, silakan tunggu sejenak...</span>
	</div>
</div>

<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/js/bootstrap-table2/bootstrap-table.css">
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

	$('#tableLaporanSkrinningUlang').bootstrapTable({
		height: 350,
		columns:
		[
			[
				{field:'NO',title:'NO',rowspan:2},
				{field:'NO_BARCODE', title:'NO BARCODE', rowspan:2},
				{field:'NO_KANTONG',title:'NO. KANTONG',rowspan:2},
				{field:'GOLDAR',title:'GOLDAR',rowspan:2},
				{title:'TANGGAL AFTAP', colspan:3, align:'center'},
				{field:'ASSAY_REAKTIF',title:'ASSAY REAKTIF',rowspan:2},
				{field:'HASIL_SKRINNING',title:'HASIL SKRINNING',rowspan:2},
				{title:'HASIL DUPLO SAMPLE',colspan:4,align:'center'},
				{field:'NAMA_DONOR',title:'NAMA DONOR',rowspan:2},
				{title:'TGL LAHIR',colspan:3, align:'center'},
				{field:'UMUR',title:'UMUR',rowspan:2},
				{field:'JENIS_DONOR',title:'DS/DL',rowspan:2},
				{field:'GENDER',title:'L/P',rowspan:2},
				{field:'ALAMAT',title:'ALAMAT',rowspan:2},
				{field:'PEKERJAAN',title:'PEKERJAAN',rowspan:2},
			],
			[
				{field:'TGL_AFTAP',title:'TGL'},
				{field:'BLN_AFTAP',title:'BLN'},
				{field:'THN_AFTAP',title:'THN'},
				{field:'SELANG_I',title:'SELANG I'},
				{field:'SELANG_II',title:'SELANG II'},
				{field:'TABUNG_I',title:'TABUNG I'},
				{field:'TABUNG_II',title:'TABUNG II'},
				{field:'TGL_LAHIR',title:'TGL', align:'center'},
				{field:'BLN_LAHIR',title:'BLN', align:'center'},
				{field:'THN_LAHIR',title:'THN', align:'center'}
			]
		]
	});

});

$(document).on("click", "#carilap", function(){
	$.ajax({
		url: "<?php echo site_url('uptd/laporan_skrinning_ulang/load_data_laporan') ?>",
		type: 'POST',
		dataType: 'JSON',
		data: $('#form').serialize(),
		beforeSend: function () {
			$('#loading').modal('show');
		},
		success: function (response) {
			$('#tableLaporanSkrinningUlang').bootstrapTable('load',response.data);
			if(response.status == 0){
				bootbox.alert("Data tidak ditemukan");
			}
		},
		complete: function () {
			$('#loading').modal('hide');
		}
	});
});

$(document).on('click', '#downloadExcel', function () {
	var urldownload = "<?php echo site_url('uptd/laporan_skrinning_ulang/export_excel') ?>";
	$.fileDownload(urldownload, {
		preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
		failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
		httpMethod: "GET",
		data: $('#form').serialize()
	});
	return false;
});

</script>