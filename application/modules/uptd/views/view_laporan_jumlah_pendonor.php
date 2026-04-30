<!-- 
*
*	   date 			  Author           			Description
* ============  ========================  ================================
*	03-04-2017	  Fajaris Ridho Al Haris    Develop Laporan Jumlah Pendonor 
-->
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

</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">UPTD - LAPORAN JUMLAH PENDONOR</span>
</div>
<div class="row">
	<ul id="myTab" class="nav nav-tabs nav-well">
		<li id="B1DonorLi" class="active"><a href="#lapB1Donor" id="B1Donor" class="" data-toggle="tab">B.1 (DONOR DARAH)</a></li>
		<li id="B2DonorLi"><a href="#lapB2Donor" id="B2Donor" class="" data-toggle="tab">B.2 (DONOR DARAH BARU / ULANG)</a></li>	    
	</ul>
	<div id="myTabContent" class="tab-content well">

		<div class="tab-pane active" id="lapB1Donor">
			<form id="formb1" class="form-inline">			
				<div class="row">
					<div class="kriteria">
						<input type="checkbox" id="checkboxTanggalRegistrasi" name="checkboxTanggalRegistrasi" checked>						
					</div>
					<div class="kriteria-label">Tanggal Registrasi</div>
					<div class="kriteria-input">
						<div id="inputTanggalRegistrasi1" class="input-append date">
							<input id="tanggalRegistrasi1" class="tanggalRegistrasi" style="margin-top: 5px;" type="text" name="tanggalRegistrasi1" data-format="dd-MM-yyyy hh:mm" readonly/>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div> s/d
						<div id="inputTanggalRegistrasi2" class="input-append date">
							<input id="tanggalRegistrasi2" class="tanggalRegistrasi" style="margin-top: 5px;" type="text" name="tanggalRegistrasi2" data-format="dd-MM-yyyy hh:mm" readonly/>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>						
					</div>

					<div class="kriteria" style="margin-left: 120px;">
						<button type="button" id="carilapB1Donor" class="btn btn-primary" style="margin-top: 5px; width: 64px; font-size: 12px;"><i class="icon-white icon-search"></i>Cari</button>
						<button type="button" id="downloadExcelB1" class="btn btn-success" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-download-alt"></i>Download Laporan</button>							
					</div>
				</div>			
			</form>					
			<div class="wrapper-judul">
				<h4 class="judul">LAPORAN JUMLAH PENDONOR (ORANG)</h4>
			</div>
			<div id="tabelB1Donor"></div>
		</div>	            
		<div class="tab-pane" id="lapB2Donor">
			<form id="formb2" class="form-inline">			
				<div class="row">
					<div class="kriteria">
						<input type="checkbox" id="checkboxTanggalRegistrasi1B" name="checkboxTanggalRegistrasi1B" checked>						
					</div>
					<div class="kriteria-label">Tanggal Registrasi</div>
					<div class="kriteria-input">
						<div id="inputTanggalRegistrasi1B" class="input-append date">
							<input id="tanggalRegistrasi1B" class="tanggalRegistrasi" style="margin-top: 5px;" type="text" name="tanggalRegistrasi1B" data-format="dd-MM-yyyy hh:mm" readonly/>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div> s/d
						<div id="inputTanggalRegistrasi2B" class="input-append date">
							<input id="tanggalRegistrasi2B" class="tanggalRegistrasi" style="margin-top: 5px;" type="text" name="tanggalRegistrasi2B" data-format="dd-MM-yyyy hh:mm" readonly/>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar"></i>
							</span>
						</div>						
					</div>

					<div class="kriteria" style="margin-left: 120px;">
						<button type="button" id="carilapB2Donor" class="btn btn-primary" style="margin-top: 5px; width: 64px; font-size: 12px;"><i class="icon-white icon-search"></i>Cari</button>
						<button type="button" id="downloadExcelB2" class="btn btn-success" style="margin-top: 5px; font-size: 12px;"><i class="icon-white icon-download-alt"></i>Download Laporan</button>							
					</div>
				</div>			
			</form>			

			<div class="wrapper-judul btn-primary">
				<h4 class="judul">LAPORAN JUMLAH PENDONOR BARU/ULANG (ORANG)</h4>
			</div>			
			<div id="tabelB2Donor"></div>				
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

	var $tabelB1DonorInstance = null;
	var $tabelB2DonorInstance = null;

	$(document).ready(function () {

		initHansontableTab1();
		initHansontableTab2();

		function initHansontableTab1(response) {
			$('#tabelB1Donor').addClass('table table-hover');
			var data = response;
			var headerB1merge = '<tr></tr><tr><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">No</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">Kelompok Umur</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">Jumlah Total <br />Donor (Orang)</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">Laki-Laki</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">Perempuan</div></div></th><th class="table-middle-row" rowspan="2"><div class="relative"><span class="colHeader">Lain-lain</div></div></th><th class="table-middle-row" colspan="2">Jenis Donor</th><th class="table-middle-row" colspan="2">Jumlah Donor Cekal Permanen</th><th class="table-middle-row" colspan="2"><div class="relative"><span class="colHeader">Jumlah Donor Cekal Sementara (orang)</div></div></th></tr><tr><th class="table-middle"><div class="relative"><span class="colHeader">Sukarela</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Pengganti</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Sukarela</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Pengganti</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Sukarela</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Pengganti</div></div></th></tr>';
			$("#tabelB1Donor").handsontable({
				data: data,
				enterBeginsEditing: false,
				startRows: 5,
				stretchH: 'all',
				height: 350,
				startCols: 11,
				columnSorting: true,
				colWidths: [10, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10],
				rowHeaders: true,
				readOnly: true
			});
			$('#tabelB1Donor table thead').html(headerB1merge);
			$tabelB1DonorInstance = $('#tabelB1Donor').handsontable('getInstance');
		}
		;


		function initHansontableTab2(response) {
			$('#tabelB2Donor').addClass('table table-hover');
			var data = response;
			var headerB2merge = '<tr></tr><tr><th class="table-middle-row" rowspan="4"><div class="relative"><span class="colHeader">No</div></div></th><th class="table-middle-row" rowspan="4"><div class="relative"><span class="colHeader">Kelompok<br /> Umur</div></div></th><th class="table-middle-row" rowspan="4"><div class="relative"><span class="colHeader">Total<br /> Donor</div></div></th><th class="table-middle-row" colspan="10"><div class="relative"><span class="colHeader">Jumlah Donor Darah Menurut Golongan dan Rh Darah</div></div></th><th class="table-middle-row" colspan="10"><div class="relative"><span class="colHeader">Jumlah Donor Darah Menurut Golongan dan Rh Darah</div></div></th></tr><tr><th class="table-middle" colspan="10"><div class="relative"><span class="colHeader">Baru</div></div></th><th class="table-middle" colspan="10"><div class="relative"><span class="colHeader">Ulang</div></div></th></tr><tr><th class="table-middle" colspan="2"><div class="relative"><span class="colHeader">O</div></div></th><th class="table-middle" colspan="2"><div class="relative"><span class="colHeader">A</div></div></th><th class="table-middle" colspan="2"><div class="relative"><span class="colHeader">B</div></div></th><th class="table-middle" colspan="2"><div class="relative"><span class="colHeader">AB</div></div></th><th class="table-middle" colspan="2"><div class="relative"><span class="colHeader">Tidak Tahu</div></div></th><th class="table-middle" colspan="2"><div class="relative"><span class="colHeader">O</div></div></th><th class="table-middle" colspan="2"><div class="relative"><span class="colHeader">A</div></div></th><th class="table-middle" colspan="2"><div class="relative"><span class="colHeader">B</div></div></th><th class="table-middle" colspan="2"><div class="relative"><span class="colHeader">AB</div></div></th><th class="table-middle" colspan="2"><div class="relative"><span class="colHeader">Tidak Tahu</div></div></th></tr><tr><th class="table-middle"><div class="relative"><span class="colHeader">Pos</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Neg</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Pos</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Neg</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Pos</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Neg</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Pos</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Neg</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Pos</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Neg</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Pos</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Neg</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Pos</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Neg</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Pos</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Neg</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Pos</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Neg</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Pos</div></div></th><th class="table-middle"><div class="relative"><span class="colHeader">Neg</div></div></th></tr>';
			$("#tabelB2Donor").handsontable({
				data: data,
				startRows: 5,
				stretchH: 'all',
				startCols: 22,
				height: 350,
				enterBeginsEditing: false,
				columnSorting: true,
				colWidths: [13, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10, 10],
				rowHeaders: true,
				readOnly: true
			});
			$('#tabelB2Donor table thead').html(headerB2merge);
			$tabelB2DonorInstance = $('#tabelB2Donor').handsontable('getInstance');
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
			if ($(this).prop('id') == 'B1Donor') {
				//initHansontableTab1();
				$('#tabelB1Donor').handsontable('render');
			} else if ($(this).prop('id') == 'B2Donor') {
				//initHansontableTab2();
				$('#tabelB2Donor').handsontable('render');
			}
		});

		function cari_laporan_b1() {
			$.ajax({
				url: "<?php echo site_url('uptd/laporan_jumlah_pendonor/cari_laporan_b1') ?>",
				type: 'POST',
				dataType: 'JSON',
				data: $('#formb1').serialize(),
				beforeSend: function () {
					$('#loading').modal('show');
				},
				success: function (response) {
					// console.log(response['detail_data']);
					if (response['detail_data'].length) {
						initHansontableTab1(response['detail_data']);
						$tabelB1DonorInstance.alter('insert_row');
						var tabelLaporanRows = parseInt($tabelB1DonorInstance.countRows() - 1);
						$tabelB1DonorInstance.setDataAtCell(tabelLaporanRows, 0, 'JUMLAH');
						$tabelB1DonorInstance.setDataAtCell(tabelLaporanRows, 1, response['total_1']);
						$tabelB1DonorInstance.setDataAtCell(tabelLaporanRows, 2, response['total_2']);
						$tabelB1DonorInstance.setDataAtCell(tabelLaporanRows, 3, response['total_3']);
						$tabelB1DonorInstance.setDataAtCell(tabelLaporanRows, 4, response['total_4']);
						$tabelB1DonorInstance.setDataAtCell(tabelLaporanRows, 5, response['total_5']);
						$tabelB1DonorInstance.setDataAtCell(tabelLaporanRows, 6, response['total_6']);
						$tabelB1DonorInstance.setDataAtCell(tabelLaporanRows, 7, response['total_7']);
						$tabelB1DonorInstance.setDataAtCell(tabelLaporanRows, 8, response['total_8']);
						$tabelB1DonorInstance.setDataAtCell(tabelLaporanRows, 9, response['total_9']);
						$tabelB1DonorInstance.setDataAtCell(tabelLaporanRows, 10, response['total_10']);

					} else {
						toastr.info('Data tidak ditemukan, silakan ulangi pencarian');
					}
				},
				complete: function () {
					$('#loading').modal('hide');
				}
			});
		}

		$(document).on('click', '#carilapB1Donor', function () {
			cari_laporan_b1();
		});

		function cari_laporan_b2() {
			$.ajax({
				url: "<?php echo site_url('uptd/laporan_jumlah_pendonor/cari_laporan_b2') ?>",
				type: 'POST',
				dataType: 'JSON',
				data: $('#formb2').serialize(),
				beforeSend: function () {
					$tabelB2DonorInstance.loadData([]);
					$('#loading').modal('show');
				},
				success: function (response) {
					// console.log(response['detail_data']);
					if (response['detail_data'].length) {
						initHansontableTab2(response['detail_data']);
						$tabelB2DonorInstance.alter('insert_row');
						var tabelLaporanRows = parseInt($tabelB2DonorInstance.countRows() - 1);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 0, 'JUMLAH');
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 1, response['total_1']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 2, response['total_2']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 3, response['total_3']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 4, response['total_4']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 5, response['total_5']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 6, response['total_6']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 7, response['total_7']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 8, response['total_8']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 9, response['total_9']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 10, response['total_10']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 11, response['total_11']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 12, response['total_12']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 13, response['total_13']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 14, response['total_14']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 15, response['total_15']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 16, response['total_16']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 17, response['total_17']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 18, response['total_18']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 19, response['total_19']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 20, response['total_20']);
						$tabelB2DonorInstance.setDataAtCell(tabelLaporanRows, 21, response['total_21']);
					} else {
						toastr.info('Data tidak ditemukan, silakan ulangi pencarian');
					}
				},
				complete: function () {
					$('#loading').modal('hide');
				}
			});
		}

		$(document).on('click', '#carilapB2Donor', function () {
			cari_laporan_b2();
		});

	});

	$(document).on('click', '#downloadExcelB1', function () {
		var urldownload = "<?php echo site_url('uptd/laporan_jumlah_pendonor/download_excel_b1/print/1') ?>";
		$.fileDownload(urldownload, {
			preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
			failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
			httpMethod: "POST",
			data: $('#formb1').serialize()
		});
		return false;
	});

	$(document).on('click', '#downloadExcelB2', function () {
		var urldownload = "<?php echo site_url('uptd/laporan_jumlah_pendonor/download_excel_b2/print/1') ?>";
		$.fileDownload(urldownload, {
			preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
			failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
			httpMethod: "POST",
			data: $('#formb2').serialize()
		});
		return false;
	});


</script>
