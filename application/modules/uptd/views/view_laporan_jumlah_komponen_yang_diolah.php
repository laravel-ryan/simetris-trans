<style type="text/css">
	.table-middle {
		vertical-align: center !important;
		text-align: center !important;
	}

	.table-middle-row {
		vertical-align: middle !important;
		text-align: center !important;
	}

	.tanggalRegistrasi {
		width: 105px;
		text-align: center;
	}

	.control-label {
		width: 100px !important;
	}

	.controls {
		margin-left: 115px !important;
	}

	.dropdown-laporan {
		width: 180px !important;
		margin-top: 5px;
	}

	.handsontable .htDimmed {
		color: #030000;
		font-size: 9pt;
	}

	.handsontable .wtBorder {
		display: none !important;
	}

	.handsontable table.htCore {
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

	.table-hover tbody tr:hover>td,
	.table-hover tbody tr:hover>th {
		background-color: #fee97d;
	}

	.row {
		margin-left: 0px;
	}

	.kriteria {
		display: inline;
	}

	.kriteria-label {
		display: inline-block;
		width: 105px !important;
	}

	.kriteria-input {
		display: inline-block;
		width: 370px;
	}

	.kriteria-input-pelayanan {
		display: inline-block;
		width: 200px;
	}

	thead {
		border-color: black !important;
	}

	select[name="tabelRawatInap_length"] {
		width: 50px;
	}

	div.dataTables_filter {
		display: none !important;
	}
</style>
<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">UPTD - LAPORAN JUMLAH KOMPONEN YANG DIOLAH</span>
</div>
<div class="row">
	<ul id="myTab" class="nav nav-tabs nav-well">
		<li id="D1Li" class="active"><a href="#lapD1" id="D1" class="" data-toggle="tab">LAPORAN D.1</a></li>
	</ul>
	<div id="myTabContent" class="tab-content well">
		<div class="tab-pane active" id="lapD1">
			<form id="formb1" class="form-inline">
				<div class="row">
					<div class="kriteria">
						<input type="checkbox" id="checkboxTanggalRegistrasi" name="checkboxTanggalRegistrasi" checked>
					</div>
					<div class="kriteria-label">Tanggal Pengolahan</div>
					<div class="kriteria-input">
						<div id="inputTanggalRegistrasi1" class="input-append date">
							<input id="tanggalRegistrasi1" class="tanggalRegistrasi" style="margin-top: 5px;" type="text" name="tanggalRegistrasi1" data-format="dd-MM-yyyy hh:mm" readonly />
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div> s/d
						<div id="inputTanggalRegistrasi2" class="input-append date">
							<input id="tanggalRegistrasi2" class="tanggalRegistrasi" style="margin-top: 5px;" type="text" name="tanggalRegistrasi2" data-format="dd-MM-yyyy hh:mm" readonly />
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>
					</div>

					<div class="kriteria" style="margin-left: 120px;">
						<button type="button" id="carilapD1" class="btn btn-primary" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-search"></i>Cari Laporan D.1</button>
						<button type="button" id="downloadExcelD1" class="btn btn-success" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-download-alt"></i>Download Laporan D.1</button>
					</div>
				</div>
			</form>
			<div class="wrapper-judul">
				<h4 class="judul">D.1 LAPORAN JUMLAH KOMPONEN YANG DIOLAH</h4>
			</div>
			<div id="tabelD1"></div>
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
	var $tabelD1Instance = null;
	var $tabelC2Instance = null;

	$(document).ready(function() {

		initHansontableTab1();

		function initHansontableTab1(response) {
			$('#tabelD1').addClass('table table-hover');
			var data = response;
			var headerB1merge = '<tr></tr><tr><th class="table-middle-row" rowspan="4"><div class="relative"><span class="colHeader">NO</div></div></th><th class="table-middle-row" rowspan="4"><div class="relative"><span class="colHeader">Golongan Darah</div></th><th class="table-middle-row" rowspan="4"><div class="relative"><span class="colHeader">Packed Red Cells (PRC)</div></div></th><th class="table-middle-row" rowspan="4"><div class="relative"><span class="colHeader">Thrombocyte Concentrate (TC)</div></div></th><th class="table-middle-row" rowspan="4"><div class="relative"><span class="colHeader">Fresh Frozen Plasma (FFP)</div></div></th><th class="table-middle-row" rowspan="4"><div class="relative"><span class="colHeader">Cryprecipitate (AHF)</div></div></th><th class="table-middle-row" rowspan="4"><div class="relative"><span class="colHeader">Washed Red Cell (WRC)</div></div></th> <th class="table-middle-row" rowspan="4"><div class="relative"><span class="colHeader">Thrombocyte Apheresis (TA)</div></div></th><th class="table-middle-row" rowspan="4"><div class="relative"><span class="colHeader">Fresh Plasma (FP)</div></div></th>';
			$("#tabelD1").handsontable({
				data: data,
				enterBeginsEditing: false,
				startRows: 5,
				stretchH: 'all',
				height: 350,
				startCols: 8,
				columnSorting: true,
				colWidths: [5, 5, 5, 5, 5, 5, 5, 5],
				rowHeaders: true,
				readOnly: true
			});
			$('#tabelD1 table thead').html(headerB1merge);
			$tabelD1Instance = $('#tabelD1').handsontable('getInstance');
		};

		$('.tanggalRegistrasi').val(getServerDate() + ' 00:00');

		$('.date').datetimepicker({
			language: 'pt-BR',
			pickTime: true,
			format: 'dd-MM-yyyy hh:mm',
			autoclose: true,
			endDate: new Date()
		});

		$('a[data-toggle="tab"]').on('shown', function() {
			if ($(this).prop('id') == 'D1') {
				//initHansontableTab1();
				$('#tabelD1').handsontable('render');
			}
		});

		function cari_laporan_d1() {
			$.ajax({
				url: "<?php echo site_url('uptd/laporan_jumlah_komponen_yang_diolah/cari_laporan_d1') ?>",
				type: 'POST',
				dataType: 'JSON',
				data: $('#formb1').serialize(),
				beforeSend: function() {
					$('#loading').modal('show');
				},
				success: function(response) {
					// console.log(response['detail_data']);
					if (response['detail_data'].length) {
						initHansontableTab1(response['detail_data']);
						$tabelD1Instance.alter('insert_row');
						var tabelLaporanRows = parseInt($tabelD1Instance.countRows() - 1);
						$tabelD1Instance.setDataAtCell(tabelLaporanRows, 0, 'JUMLAH');
						$tabelD1Instance.setDataAtCell(tabelLaporanRows, 1, response['total_1']);
						$tabelD1Instance.setDataAtCell(tabelLaporanRows, 2, response['total_2']);
						$tabelD1Instance.setDataAtCell(tabelLaporanRows, 3, response['total_3']);
						$tabelD1Instance.setDataAtCell(tabelLaporanRows, 4, response['total_4']);
						$tabelD1Instance.setDataAtCell(tabelLaporanRows, 5, response['total_5']);
						$tabelD1Instance.setDataAtCell(tabelLaporanRows, 6, response['total_6']);
						$tabelD1Instance.setDataAtCell(tabelLaporanRows, 7, response['total_7']);
						$tabelD1Instance.setDataAtCell(tabelLaporanRows, 8, response['total_8']);
					} else {
						toastr.info('Data tidak ditemukan, silakan ulangi pencarian');
					}
				},
				complete: function() {
					$('#loading').modal('hide');
				}
			});
		}

		$(document).on('click', '#carilapD1', function() {
			cari_laporan_d1();
		});

	});

	$(document).on('click', '#downloadExcelD1', function() {
		var urldownload = "<?php echo site_url('uptd/laporan_jumlah_komponen_yang_diolah/download_excel_d1/print/1') ?>";
		$.fileDownload(urldownload, {
			preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
			failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
			httpMethod: "POST",
			data: $('#formb1').serialize()
		});
		return false;
	});
</script>