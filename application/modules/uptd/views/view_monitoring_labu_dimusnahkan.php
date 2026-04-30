<style>
	.uppercase {
		text-transform: uppercase;
	}
	body {
		/*padding-bottom: 10px;*/
	}
	.handsontable .currentRow {
		/*background-color: rgba(82, 168, 236, 0.8);*/
		/*background-color: rgba(203, 77, 53, 0.98);*/
		background-color: rgba(186, 74, 222, 0.88) !important
	}
	.init-top {
		margin-top: -239px !important;
	}
	div.wrapper-judul {
		background-color: #333;
		color:#FFFFFF;
		margin: 0px;
		text-align: justify;
		/*width: 1250px;*/
		width: 100%;
	}
	h4.judul {
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}
	.input-small-cs {
		width: 60px;
	}
	.select-small {
		width: 170px !important;
	}
	.toggle-place-holder {
		position: absolute;
		border: 1px solid rgba(98, 148, 197, 0.63);
		height: 20px;
		width: 213px;
		background-color: rgba(185, 215, 99, 0.69);
		margin-top: -43px;
		color: black;
		text-align: center;
		font-size: 13px;
		padding-bottom: 0px;
	}
	.place-holder-text {
		margin-top: 2px;
	}
	.add-on {
		margin-top: 0px !important;
	}
	table.frm-container tr td:first-child {
		width: 120px;
	}
	.input-date {
		width: 105px;
	}
	/**********************
	 * Styles for DataTable
	 **********************/
	.ui-widget-header {
		font-weight: normal;
	}
	table.dataTable tr.odd td.sorting_1,
	table.dataTable tr.even td.sorting_1{
		background-color: inherit;
	}
	table.dataTable tr {
		cursor: pointer;
	}
	table.dataTable tr.odd {
		background-color: #eeeeee;
	}
	div.header_caption {
		text-align: center;
		font-weight: bold;
		padding: 0 5px;
		height: 30px;
		line-height: 30px;
		border-width: 0 0 1px 0;
		border-style: solid;
	}
	.dataTables_length select{
		width: 49px;
	}
	.dataTables_wrapper th {
		background-color: #f6f6f6;
		text-align: center;
	}
	.dataTable thead th {
		vertical-align: middle;
	}
	.dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
		color: #333333 !important;
		border: 1px solid #cacaca;
		background-color: white;
	}
	#spanTengah {
		padding-top: 320px;
		text-align: center;
	}
	@media (max-width: 767px) {
		#spanTengah {
			padding-top: 0px;
		}
	}
	button.inputPeserta {
		white-space: nowrap;
	}
	table.dataTable td.col-center {
		text-align: center;
	}
	table.dataTable td.col-right {
		text-align: right;
	}
	table.dataTable tr.selectedRow {
		background-color: #0088CC;
	}
	/*****END OF DATATABLE\'S STYLE***/

	.modal-medium-width{
		width: 850px !important;
		/* must be half of the width */
		margin-left: -425px;
	}
	#myModalCariPasien table span.add-on {
		margin-top: 5px !important;
	}
	.nowrap {
		white-space: nowrap;
	}

	.inputContainer .label {
		margin-top: 2px;
		margin-bottom: 2px;
	}

	.input-prepend .left-col {
		width: 120px;
		margin-bottom: 2px;
		text-align: left;
	}
	.input-prepend .left-col2 {
		width: 100px;
		margin-bottom: 2px;
		text-align: left;
	}
	.input-prepend .left-col3 {
		width: 35px;
		margin-bottom: 2px;
		text-align: left;
	}
	/*
	.input-prepend .checkbox {
		margin-top: 5px;
		margin-right: 7px;
		margin-left: 5px;
	}*/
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
	<span class="blinker right" style="padding-bottom: 5px;">UPTD - MONITORING LABU DARAH DIMUSNAHKAN</span>
</div>
<div class="row-fluid well">
	<h4>FILTER PENCARIAN</h4>
	<div class="row-fluid">
		<form id="frmFilter" class="form-inline">
			<div class="row-fluid">
				<div class="span4">
					<div class="inputContainer">
						<input type="checkbox" id="cbCariTglLabuMusnah" name="cbCariTglLabuMusnah">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="cbCariTglLabuMusnah" class="checkbox">Tanggal Pemusnahan</label>
							</span>
							<div id="dateCariTglLabuMusnahAwal" class="input-append date">
								<input type="text" id="inputCariTglLabuMusnahAwal" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglAwal" data-placement="bottom" readonly>
								<span class="add-on">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
								</span>
							</div>
						</div>
						<div class="input-prepend">
							<label style="margin-left: 126px;">s/d&nbsp;&nbsp;</label>
							<div id="dateCariTglLabuMusnahAkhir" class="input-append date" style="margin-top: -1px;">
								<input type="text" id="inputCariTglLabuMusnahAkhir" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglAkhir" data-placement="bottom" readonly>
								<span class="add-on">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
								</span>
							</div>
						</div>			 
					</div>
					<div class="inputContainer">
						<input type="checkbox" id="cbCariTglHariIni" name="cbCariTglHariIni" checked>
						<label for="cbCariTglHariIni" class="checkbox">
							<span class="label label-info">Tampilkan Pemusnahan Hari Ini Saja</span>
						</label>
					</div>
				</div>

				<div class="span4">
					<div class="inputContainer">
						<input type="checkbox" id="cbCariKomponenDarah" name="cbCariKomponenDarah">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="selectCariKomponenDarah">Komponen Darah</label>
							</span>
							<select id="selectCariKomponenDarah" type="text" name="selectCariKomponenDarah" class="input-medium"></select>
						</div>
					</div>
					<div class="inputContainer">
						<input type="checkbox" id="cbCariNoBarcode" name="cbCariNoBarcode">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputCariNoBarcode">No. Barcode</label>
							</span>
							<input id="inputCariNoBarcode" type="text" name="inputCariNoBarcode" class="input-medium">
						</div>
					</div>
					<div class="inputContainer">
						<input type="checkbox" id="cbCariNoKantong" name="cbCariNoKantong">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputCariNoKantong">No. Kantong</label>
							</span>
							<input id="inputCariNoKantong" type="text" name="inputCariNoKantong" class="input-medium">
						</div>
					</div>
				</div>
			   
				<div class="span4">
					<div class="inputContainer">
						<input type="checkbox" id="cbCariGagalAftap" name="cbCariGagalAftap" checked>					   
						<label for="cbCariGagalAftap" class="checkbox">
							<span class="label label-info" style="width: 165px;">Tampilkan Gagal Aftap</span>
						</label>
						<div class="input-prepend">
							<span class="add-on left-col3">
								<label for="selectCariAlasanGagalAftap">Alasan</label>
							</span>
							<?php echo dropdownAlasanDitolakUptd('id="selectCariAlasanGagalAftap" name="selectCariAlasanGagalAftap" class="input-medium"', '', TRUE, array('ralsKode' => '14')); ?>
						</div>						
					</div>
					<div class="inputContainer">
						<input type="checkbox" id="cbCariGagalPengolahan" name="cbCariGagalPengolahan" checked>
						<label for="cbCariGagalPengolahan" class="checkbox">
							<span class="label label-info" style="width: 165px;">Tampilkan Reject Pengolahan</span>
						</label>
						<div class="input-prepend">
							<span class="add-on left-col3">
								<label for="selectCariAlasanGagalPengolahan">Alasan</label>
							</span>
							<?php echo dropdownAlasanDitolakUptd('id="selectCariAlasanGagalPengolahan" name="selectCariAlasanGagalPengolahan" class="input-medium"', '', TRUE, array('ralsKode' => '20')); ?>
						</div>
					</div>
					<div class="inputContainer">
						<input type="checkbox" id="cbCariRejectProductRelease" name="cbCariRejectProductRelease" checked>
						<label for="cbCariRejectProductRelease" class="checkbox">
							<span class="label label-info" style="width: 165px;">Tampilkan Reject Product Release</span>
						</label>
						<div class="input-prepend">
							<span class="add-on left-col3">
								<label for="selectCariAlasanRejectProductRelease">Alasan</label>
							</span>
							<?php echo dropdownAlasanDitolakUptd('id="selectCariAlasanRejectProductRelease" name="selectCariAlasanRejectProductRelease" class="input-medium"', '', TRUE, array('ralsKode' => '21')); ?>
						</div>
					</div>
					<div class="inputContainer">
						<input type="checkbox" id="cbCariMusnahPenyimpanan" name="cbCariMusnahPenyimpanan" checked>
						<label for="cbCariMusnahPenyimpanan" class="checkbox">
							<span class="label label-info" style="width: 165px;">Tampilkan Pemusnahan Penyimpanan</span>
						</label>
						<div class="input-prepend">
							<span class="add-on left-col3">
								<label for="selectCariAlasanMusnahPenyimpanan">Alasan</label>
							</span>
							<?php echo dropdownAlasanDitolakUptd('id="selectCariAlasanMusnahPenyimpanan" name="selectCariAlasanMusnahPenyimpanan" class="input-medium"', '', TRUE, array('ralsKode' => '16')); ?>
						</div>
					</div>
				</div>
			</div>
			<div class="row-fluid">
				<div class="control-group" style="margin-left: 20px;">
					<button type="button" class="btn btn-info" id="btnCari" style="margin-top: -2px;"><i class="fa fa-lg fa-search"></i> Cari</button>
					<button type="button" class="btn btn-primary" id="btnDownload" style="margin-top: -2px;"><i class="fa fa-lg fa-download"></i> Download</button>
				</div>
			</div>
		</form>
	</div>
</div>
<div class="row-fluid well" style="margin-bottom: 20px;">
	<div class="row-fluid">
		<div class="row-fluid wrapper-judul">
			<div class="span5">
				<h4 class="judul">DAFTAR LABU DARAH DIMUSNAHKAN</h4>
			</div>
		</div>
	</div>
	<div class="row-fluid">
		<div class="ui-widget-header ui-corner-all ui-helper-clearfix">
			<table id="tbl_daftar_labu_musnah">
				<thead>
					<tr>
						<th>No.</th>
						<th>No. Barcode</th>
						<th>No. Kantong Darah</th>
						<th>Golongan Darah</th>
						<th>Jenis Darah</th>
						<th>Tanggal Aftap</th>
						<th>Keterangan</th>
						<th>Tanggal Dimusnahkan</th>
						<th>Alasan</th>
						<th>Petugas</th>
					</tr>
				</thead>
				<tbody id="tbdDaftarLabuMusnah"></tbody>
			</table>
		</div>
	</div>
</div>

<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
	</div>
</div>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">
	$(document).ready(function () {
		toastr.options = {
			"closeButton": false,
			"debug": false,
			"newestOnTop": false,
			"progressBar": false,
			"positionClass": "toast-bottom-full-width",
			"preventDuplicates": false,
			"onclick": null,
			"showDuration": "300",
			"hideDuration": "1000",
			"timeOut": "5000",
			"extendedTimeOut": "1000",
			"showEasing": "swing",
			"hideEasing": "linear",
			"showMethod": "fadeIn",
			"hideMethod": "fadeOut"
		};

		$('#inputCariTglLabuMusnahAwal').val(getServerDate() + ' 00:00:00');
		$('#inputCariTglLabuMusnahAkhir').val(getServerDate() + ' 23:59:59');
		$('div.date').datetimepicker({
			format: 'dd-MM-yyyy hh:mm:ss',
			pickTime: true,
			autoclose: true
		});

		$('div.date').on("changeDate",function(){
			$('#cbCariTglLabuMusnah').prop('checked', true);
			$('#cbCariTglHariIni').prop('checked', false);
			onchangecbCariTglLabuMusnah();
			onchangecbCariTglHariIni();
		});

		let jenisDarahOptions = jsonToOptions(<?php jsonJenisDarah(TRUE); ?>);
		$('#selectCariKomponenDarah').html(jenisDarahOptions);

		$(document).on('change', '#cbCariTglLabuMusnah', function () {
			onchangecbCariTglLabuMusnah();
		});

		$(document).on('change', '#cbCariTglHariIni', function () {
			onchangecbCariTglHariIni();
		});

		function onchangecbCariTglLabuMusnah() {
			let $this = $('#cbCariTglLabuMusnah');
			if ($this.is(':checked')) {
				$('#cbCariTglHariIni').prop('checked', false);
				$('#cbCariTglHariIni').next('label').find('span').removeClass('label-info');
				$('#inputCariTglLabuMusnahAwal').prop('required', true);
				$('#inputCariTglLabuMusnahAkhir').prop('required', true);
			} else {
				$('#inputCariTglLabuMusnahAwal').prop('required', false);
				$('#inputCariTglLabuMusnahAkhir').prop('required', false);
			}
		}

		function onchangecbCariTglHariIni() {
			let $this = $('#cbCariTglHariIni');
			if ($this.is(':checked')) {
				$('#cbCariTglLabuMusnah').prop('checked', false);
				$('#cbCariTglHariIni').next('label').find('span').addClass('label-info');
				$('#inputCariTglLabuMusnahAwal').val('');
				$('#inputCariTglLabuMusnahAkhir').val('');
				$('#inputCariTglLabuMusnahAwal').prop('required', false);
				$('#inputCariTglLabuMusnahAkhir').prop('required', false);
			} else {
				$('#cbCariTglHariIni').next('label').find('span').removeClass('label-info');
			}
		}

		$(document).on('click', '#inputCariTglLabuMusnahAwal, #inputCariTglLabuMusnahAkhir', function () {
			$('#cbCariTglLabuMusnah').prop('checked', true);
			$('#cbCariTglHariIni').prop('checked', false);
			onchangecbCariTglLabuMusnah();
			onchangecbCariTglHariIni();
		});

		$('#frmFilter').find('input, select, textarea').each(function () {
			let $this = $(this);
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
			}
		});

		$(document).on('change', '#cbCariGagalAftap, #cbCariGagalPengolahan, #cbCariRejectProductRelease, #cbCariMusnahPenyimpanan', function () {
			let $this = $(this);
			let currentElmId = $this.prop('id');
			if ($this.is(':checked')) {
				if (currentElmId == 'cbCariGagalAftap') {
					$('#cbCariGagalAftap').next('label').find('span').addClass('label-info');
					$('#selectCariAlasanGagalAftap').prop('disabled', false);
				} else if (currentElmId == 'cbCariGagalPengolahan') {
					$('#cbCariGagalPengolahan').next('label').find('span').addClass('label-info');
					$('#selectCariAlasanGagalPengolahan').prop('disabled', false);
				} else if (currentElmId == 'cbCariRejectProductRelease') {
					$('#cbCariRejectProductRelease').next('label').find('span').addClass('label-info');
					$('#selectCariAlasanRejectProductRelease').prop('disabled', false);
				} else if (currentElmId == 'cbCariMusnahPenyimpanan') {
					$('#cbCariMusnahPenyimpanan').next('label').find('span').addClass('label-info');
					$('#selectCariAlasanMusnahPenyimpanan').prop('disabled', false);
				}
			} else {
				if (currentElmId == 'cbCariGagalAftap') {
					$('#cbCariGagalAftap').next('label').find('span').removeClass('label-info');
					$('#selectCariAlasanGagalAftap').val('');
					$('#selectCariAlasanGagalAftap').prop('disabled', true);
				} else if (currentElmId == 'cbCariGagalPengolahan') {
					$('#cbCariGagalPengolahan').next('label').find('span').removeClass('label-info');
					$('#selectCariAlasanGagalPengolahan').val('');
					$('#selectCariAlasanGagalPengolahan').prop('disabled', true);
				} else if (currentElmId == 'cbCariRejectProductRelease') {
					$('#cbCariRejectProductRelease').next('label').find('span').removeClass('label-info');
					$('#selectCariAlasanRejectProductRelease').val('');
					$('#selectCariAlasanRejectProductRelease').prop('disabled', true);
				} else if (currentElmId == 'cbCariMusnahPenyimpanan') {
					$('#cbCariMusnahPenyimpanan').next('label').find('span').removeClass('label-info');
					$('#selectCariAlasanMusnahPenyimpanan').val('');
					$('#selectCariAlasanMusnahPenyimpanan').prop('disabled', true);
				}
			}
		});

		let tbl_daftar_labu_musnah = $('#tbl_daftar_labu_musnah').DataTable({
			scrollY: "320px",
			scrollX: false,
			processing: true,
			serverSide: true,
			paging: true,
			order: [[1, "desc"]],
			dom: 'ltipr',
			ajax: {
				url: '<?php echo site_url('uptd/monitoring_labu_dimusnahkan/load_labu'); ?>',
				type: 'post',
				dataType: 'json',
				data: function (data, settings) {
					let frmFilter = $('#frmFilter').serializeObject();
					let result = $.extend({}, frmFilter, data);
					return result;
				}
			},
			columns: [
				{data: null, name: 'NO', orderable: false},
				{data: 'no_barcode', className: 'col-center nowrap'},
				{data: 'no_kantong', className: 'col-center nowrap'},
				{data: 'gol_darah', className: 'col-center', width: 50},
				{data: 'jenis_darah_str', className: 'col-center nowrap'},
				{data: 'tgl_aftap', className: 'col-center', width: 100},
				{data: 'keterangan', className: 'col-center nowrap'},
				{data: 'tgl_musnah_str', className: 'col-center', width: 100},
				{data: 'alasan', className: 'col-center', width: 100},
				{data: 'petugas_nama', className: 'col-left nowrap'},
			],
			rowCallback: function (row, data, index) {
				let page_info = tbl_daftar_labu_musnah.page.info();
				let start = page_info.start;
				let no = start + index + 1;
				$(row).find('td:eq(0)').html(no);
			},
			initComplete: function (settings, json) {
			}		   
		});

		$(document).on('click', '#btnCari', function () {
			if ($('#frmFilter').valid()) {
				showLoadingNotification();
				tbl_daftar_labu_musnah.ajax.reload(function (response) {
					tbl_daftar_labu_musnah.columns.adjust();
					hideLoadingNotification();
					if (!response.status) {
						toastr.warning(response.msg);
					}
				});
			}
		});

		$('#btnDownload').on('click', function() {
			if ($('#frmFilter').valid()) {
				let urldownload = "<?php echo site_url('uptd/monitoring_labu_dimusnahkan/export_excel') ?>" + "?" + $('#frmFilter').serialize();
				$.fileDownload(urldownload, {
					preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
					failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>"
				});
				return false;
			}
		});

	}); // end of document ready
</script>
<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>