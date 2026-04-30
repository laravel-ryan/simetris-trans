<style type="text/css">
.table-middle{
	vertical-align: center !important;
	text-align: center !important;
}
.table-middle-row{
	vertical-align: middle !important;
	text-align: center !important;	
}
.tanggal{
	width: 90px;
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
	width: 120px !important;
}
.kriteria-input{
	display: inline-block;
	width: 300px !important;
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
.add-on {
	margin-top: 0px !important;
}
</style>
<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">UPTD - LAPORAN PRODUCT RELEASE</span>
</div>
<div class="row">
	<div id="myTabContent" class="tab-content well">

		<div class="tab-pane active" id="lapC1">
			<form id="formb1" class="form-inline">
				<div class="row-fluid">
					<div class="span12">
						<div class="span6">
							<div class="inputContainer">
								<input type="checkbox" id="cbxTgl" name="cbxTgl" checked>
								<div class="input-prepend">
									<span class="add-on left-col">
										<label for="cbxTgl">Tanggal</label>
									</span>
									<div id="dateTglAwal" class="input-append date">
										<input id="inputTglAwal" class="tanggal" type="text" name="inputTglAwal" data-format="dd-MM-yyyy hh:mm" />
										<span class="add-on">
											<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
										</span>
									</div>
								</div>
								<span>s/d</span>
								<div id="dateTglAkhir" class="input-append date">
									<input id="inputTglAkhir" class="tanggal" type="text" name="inputTglAkhir" data-format="dd-MM-yyyy hh:mm" />
									<span class="add-on">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
									</span>
								</div>
							</div>
							<div class="inputContainer">
								<input type="checkbox" id="cbxStatus" checked>
								<div class="input-prepend">
									<span class="add-on left-col">
										<label for="status">Status</label>
									</span>
									<select name="status" id="status">
										<option value="0">Semua</option>
										<option value="1">Released</option>
										<option value="2">Hold</option>
										<option value="3">Rejected</option>
									</select>
								</div>
							</div>
						</div>
						<div class="span6">
							<div class="inputContainer">
								<input type="checkbox" id="cbxJenisKomponen" name="cbxJenisKomponen">
								<div class="input-prepend">
									<span class="add-on left-col">
										<label for="jenisKomponen">Jenis Komponen</label>
									</span>
									<select name="jenisKomponen" id="jenisKomponen">
										
									</select>
								</div>
							</div>
							<div class="inputContainer">
								<input type="checkbox" id="cbxisfractionation" name="cbxisfractionation">
								<div class="input-prepend">
									<span class="add-on left-col">
										<label for="isfractionation">For Fractionation</label>
									</span>
									<select name="isfractionation" id="isfractionation">
										<option value="">Semua Data</option>										
										<option value="1">Fractionation</option>
										<option value="2">Non Fractionation</option>
									</select>
								</div>
							</div>
							<div class="inputContainer">
								<button type="button" id="carilap" class="btn btn-primary" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-search"></i>Cari Laporan</button>
								<button type="button" id="downloadExcelC1" class="btn btn-success" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-download-alt"></i>Download Laporan</button>
							</div>

						</div>
						
					
					</div>
				</div>
			</form>	
			<div class="wrapper-judul">
				<h4 class="judul">LAPORAN PRODUCT RELEASE</h4>
			</div>
			<div id="tabelC1">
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
<script type="text/javascript">

var $tabelC1Instance = null;

$(document).ready(function () {

	initHansontableTab1();

	var jenisKomponenOptions = jsonToOptions(<?php jsonJenisDarah(TRUE); ?>);
	$('#jenisKomponen').html(jenisKomponenOptions);

	function initHansontableTab1(response) {
		$('#tabelC1').addClass('table table-hover');
		var data = response;
		var headerB1merge = '<tr></tr><tr><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">No</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Tgl</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">No Barcode </div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">No Kantong </div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Gol Darah </div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Tanggal & Jam Aftap</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Durasi Aftap (Menit) </div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Tanggal & Jam Olah</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Jenis Komponen</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Volume (ml)</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Status</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Alasan Hold/Reject</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Petugas Release</div></div></th><th class="table-middle-row" rowspan="3"><div class="relative"><span class="colHeader">Dicek Oleh</div></div></th></tr>';$("#tabelC1").handsontable({
			data: data,
			enterBeginsEditing: true,
			startRows: 5,
			stretchH: 'all',
			height: 350,
			startCols: 13,
			columnSorting: true,
			colWidths: [4, 5, 5, 3, 5, 3, 5, 4, 2, 3, 5, 5, 5, 5],
			rowHeaders: true,
			readOnly: true
		});
		$('#tabelC1 table thead').html(headerB1merge);
		$tabelC1Instance = $('#tabelC1').handsontable('getInstance');
	}
	;


	$('.tanggal').val(getServerDate() + ' 00:00');

	$('.date').datetimepicker({
		language: 'pt-BR',
		pickTime: true,
        format: 'dd-MM-yyyy hh:mm',
		autoclose: false,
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

	function cariLaporan() {
		$.ajax({
			url: "<?php echo site_url('uptd/laporan_product_release/cariLaporan') ?>",
			type: 'POST',
			dataType: 'JSON',
			data: $('#formb1').serialize(),
			beforeSend: function () {
				$('#loading').modal('show');
			},
			success: function (response) {
				if (response['valid']){
					if (response['data'].length) {
						initHansontableTab1(response['data']);
					} 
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

	$(document).on('click', '#carilap', function () {
		cariLaporan();
	});

	$('#formb1').find('input, select, textarea').each(function () {
		var $this = $(this);

		if ($this.is('[type="checkbox"]')) {
			$this.on('change', function () {
				if ($this.is(':checked')) {
					$this.next().find('input').focus();
				} else {
					$this.next().find('input').not('.date-masked').val('');
				}
			});
		} else {
			$this.on('focus', function () {
				$this.closest('div.inputContainer').find('[type="checkbox"]').prop('checked', true);
			});

			$this.on('keydown', function (e) {
				if (e.keyCode == 13) {
					$('#carilap').click();
				}
			});
		}
	});
}); // end of document ready

$(document).on('focus', '#inputTglAwal, #inputTglAkhir', function () {
	$(this).inputmask("99-99-9999 99:99");
});

$(document).on('change', '#cbxTgl', function () {
	if ($(this).is(':checked')) {
		$('#inputTglAwal, #inputTglAkhir').val(getServerDate() + ' 00:00');
	} else {
		$('#inputTglAwal, #inputTglAkhir').val('');
	}
});



$(document).on('change', '#cbxStatus', function () {
	if ($(this).is(':checked')) {
		$('#status').focus();
	} else {
		$('#status').val('');
	}
});

$(document).on('focus', '#status', function () {
	$('#cbxStatus').prop('checked', true);
});

$(document).on('change', '#cbxJenisKomponen', function () {
	if ($(this).is(':checked')) {
		$('#jenisKomponen').focus();
	} else {
		$('#jenisKomponen').val('');
	}
});

$(document).on('change', '#cbxisfractionation', function () {
	if ($(this).is(':checked')) {
		$('#isfractionation').focus();
	} else {
		$('#isfractionation').val('');
	}
});
$(document).on('click', '#btnRefresh', function () {
	clear_form('formCari');
	$('#cbxTgl').prop('checked', true);
	$('#inputTglAwal, #inputTglAkhir').val(getServerDate() + ' 00:00');
	$tableLaporan.clear().draw();
});


$(document).on('click', '#downloadExcelC1', function () {
	var urldownload = "<?php echo site_url('uptd/laporan_product_release/load_data_excel') ?>";
	$.fileDownload(urldownload, {
		preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
		failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
		httpMethod: "POST",
		data: $('#formb1').serialize()
	});
	return false;
});
</script>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>