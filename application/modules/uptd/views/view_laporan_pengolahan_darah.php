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
	width: 115px !important;
}
.kriteria-input{
	display: inline-block;
	width: 370px !important;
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
	float:none;
	text-align:left;
	padding:10px 0px;;
}

</style>
<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">UPTD - LAPORAN PENGOLAHAN DARAH</span>
</div>
<div class="row">
	<div id="myTabContent" class="tab-content well">

		<div class="tab-pane active" id="lapC1">
			<form id="formb1" class="form-inline">			
				<div class="row">
					<div class="kriteria">
						<input type="checkbox" id="cbxTglPengolahan" name="cbxTglPengolahan" checked>						
					</div>
					<div class="kriteria-label">Tanggal Pengolahan</div>
					<div class="kriteria-input" style="margin-left: -10px;">
						<div id="inputTglAwalPengolahan" class="input-append date">
							<input id="inputTglAwalPengolahan" class="tanggalRegistrasi" type="text" name="inputTglAwalPengolahan" style="margin-top: 5px;" data-format="dd-MM-yyyy hh:mm" readonly/>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div> s/d
						<div id="inputTglAkhirPengolahan" class="input-append date">
							<input id="inputTglAkhirPengolahan" class="tanggalRegistrasi" type="text" name="inputTglAkhirPengolahan" style="margin-top: 5px;" data-format="dd-MM-yyyy hh:mm" readonly/>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>						
					</div>
					<br>
					<div class="kriteria-label">
						<label for="cbxNoRm"><input type="checkbox" id="cbxNoRm" />&nbsp;No. Barcode</label>
					</div>
					<div class="kriteria-input" style="margin-left: 5px;">
						<input type="text" id="inputNoBarcode" name="inputNoBarcode" class="input-medium"/>
					</div>
					<br>
					<div class="kriteria-label">
						<label for="cbxGoldar"><input type="checkbox" id="cbxGoldar" />&nbsp;No. Kantong</label>
					</div>
					<div class="kriteria-input" style="margin-left: 5px;">
						<input type="text" id="inputNoKantong" name="inputNoKantong" class="input-medium"/>
					</div>
					<br>
					<div class="kriteria" style="margin-left: 50px;">
						<button type="button" id="carilapC1" class="btn btn-primary" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-search"></i>Cari Laporan</button>
						<button type="button" id="downloadExcelC1" class="btn btn-success" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-download-alt"></i>Download Laporan</button>							
					</div>
				</div>			
			</form>	
			<div class="wrapper-judul">
				<h4 class="judul">LAPORAN PENGOLAHAN DARAH</h4>
			</div>
			<div id="tabelC1"></div>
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
<script type="text/javascript">

var $tabelC1Instance = null;

$(document).ready(function () {

	initHansontableTab1();

	function initHansontableTab1(response) {
		$('#tabelC1').addClass('table table-hover');
		var data = response;
		var headerB1merge = '<tr></tr><tr><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">No</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Tgl Aftap</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Tgl Olah</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">No Barcode </div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">No Kantong </div></div></th><th class="table-middle-row" colspan="4"><div class="relative"><span class="colHeader">Gol Darah</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Rhesus </div></div></th><th class="table-middle-row" colspan="6"><div class="relative"><span class="colHeader">Komponen Darah</div></div></th></tr><tr><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">A</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">B</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">O</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">AB</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">PRC</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">TC</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">FFP</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">AHF </div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">TA</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">FP</div></div></th></tr>';$("#tabelC1").handsontable({
			data: data,
			enterBeginsEditing: true,
			startRows: 5,
			stretchH: 'all',
			height: 350,
			startCols: 15,
			columnSorting: true,
			colWidths: [5, 5, 5, 5, 2, 2, 2, 2, 5, 2, 2, 2, 2, 2, 2],
			rowHeaders: true,
			readOnly: true
		});
		$('#tabelC1 table thead').html(headerB1merge);
		$tabelC1Instance = $('#tabelC1').handsontable('getInstance');
	}
	;


	$('.tanggalRegistrasi').val(getServerDate() + ' 00:00');

	$('.date').datetimepicker({
		language: 'pt-BR',
		pickTime: true,
		format: 'dd-MM-yyyy hh:mm',
		autoclose: true,
		endDate: new Date()
	});

	$('a[data-toggle="tab"]').on('shown', function () {
		if ($(this).prop('id') == 'C1') {
				//initHansontableTab1();
				$('#tabelC1').handsontable('render');
			} else if ($(this).prop('id') == 'C2') {
				//initHansontableTab2();
				$('#tabelC2').handsontable('render');
			}
		});

	function cariLaporanC1() {
		$.ajax({
			url: "<?php echo site_url('uptd/laporan_pengolahan_darah/load_data') ?>",
			type: 'POST',
			dataType: 'JSON',
			data: $('#formb1').serialize(),
			beforeSend: function () {
				$('#loading').modal('show');
				$tabelC1Instance.loadData([]);
			},
			success: function (response) {
				if (response['data'].length) {
					initHansontableTab1(response['data']);
				} 
				else {
					bootbox.alert(response['msg']);
				}
			},
			complete: function () {
				$('#loading').modal('hide');
			}
		});
	}

	$(document).on('click', '#carilapC1', function () {
		cariLaporanC1();
	});
});

$(document).on('focus', '#inputTglAwalPengolahan, #inputTglAkhirPengolahan', function () {
	$(this).inputmas("datetime");
});

$(document).on('change', '#cbxTglPengolahan', function () {
	if ($(this).is(':checked')) {
		$('#inputTglAwalPengolahan, #inputTglAkhirPengolahan').val(getServerDate());
	} else {
		$('#inputTglAwalPengolahan, #inputTglAkhirPengolahan').val('');
	}
});
$(document).on('change', '#cbxNoBarcode', function () {
	if ($(this).is(':checked')) {
		$('#inputNoBarcode').focus();
	} else {
		$('#inputNoBarcode').val('');
	}
});

$(document).on('change', '#cbxNoKantong', function () {
	if ($(this).is(':checked')) {
		$('#inputNoKantong').focus();
	} else {
		$('#inputNoKantong').val('');
	}
});

$(document).on('change', '#cbxNoRm', function () {
	if ($(this).is(':checked')) {
		$('#inputNoBarcode').focus();
	} else {
		$('#inputNoBarcode').val('');
	}
});

$(document).on('change', '#cbxGoldar', function () {
	if ($(this).is(':checked')) {
		$('#inputNoKantong').focus();
	} else {
		$('#inputNoKantong').val('');
	}
});

$(document).on('change', '#cbxKomponen', function () {
	if ($(this).is(':checked')) {
		$('#inputCariKomponen').focus();
	} else {
		$('#inputCariKomponen').val('');
	}
});

$(document).on('focus', '#inputNoBarcode', function () {
	$('#cbxNoRm').prop('checked', true);
});

$(document).on('focus', '#inputNoKantong', function () {
	$('#cbxGoldar').prop('checked', true);
});

$(document).on('focus', '#inputCariKomponen', function () {
	$('#cbxKomponen').prop('checked', true);
});

$(document).on('focus', '#inputNoBarcode', function () {
	$('#cbxNoBarcode').prop('checked', true);
});

$(document).on('focus', '#inputNoKantong', function () {
	$('#cbxNoKantong').prop('checked', true);
});


$(document).on('blur', '#inputNoBarcode', function () {
	if ($(this).val() === '') {
		$('#cbxNoBarcode').prop('checked', false);
	}
});

$(document).on('blur', '#inputNoKantong', function () {
	if ($(this).val() === '') {
		$('#cbxNoKantong').prop('checked', false);
	}
});

$(document).on('click', '#btnRefresh', function () {
	clear_form('formCari');
	$('#cbxTglPengolahan').prop('checked', true);
	$('#inputTglAwalPengolahan, #inputTglAkhirPengolahan').val(getServerDate());
	$tableLaporan.clear().draw();
});


$(document).on('click', '#downloadExcelC1', function () {
	var urldownload = "<?php echo site_url('uptd/laporan_pengolahan_darah/load_data_excel/print/1') ?>";
	$.fileDownload(urldownload, {
		preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
		failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
		httpMethod: "POST",
		data: $('#formb1').serialize()
	});
	return false;
});
</script>
