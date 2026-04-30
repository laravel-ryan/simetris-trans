<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {

	echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style>
	.uppercase {
		text-transform: uppercase;
	}
	body {
		padding-bottom: 10px;
	}
	.currentRow, .handsontable .currentRow {
		/*background-color: rgba(82, 168, 236, 0.8);*/
		/*background-color: rgba(203, 77, 53, 0.98) !important;*/
		/*background-color: rgba(186, 74, 222, 0.88) !important*/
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
		width: 59px;
	}

	.nowrap {
		white-space: nowrap;
	}

	div.control-group span.add-on {
		margin-top: 0px;
	}

	table.dataTable thead {
		background-color: #EEE;
	}

	table.dataTable thead th {
		vertical-align: middle;
	}
	label.no-margin-bottom {
		margin-bottom: 0px;
	}
	b.v-align-middle {
		vertical-align: middle;
	}

	div.div-notif span.label {
		display: inline;
		padding: 4px 4px;
	}
	span#loading-notif::after {
		content: '\A';
		white-space: pre;
	}
</style>
<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">SDM - INFO IKU KSM</span>
</div>
<!--<div class="row-fluid">
		<div class="btn-group">
				<button type="button" id="btnTambahIkuKsm" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah Data Cuti</button>
		</div>
</div>-->

<div class="row-fluid well">
	<form id="frmIkuKsm" class="form-horizontal" onsubmit="return false;" style="margin-top: 12px;">
		<div class="span4">
			<div class="control-group">
				<label class="control-label" for="satuanKerja">KSM</label>
				<div class="controls">
					<input type="hidden" id="transId" name="transId">
					<?php dropdownAllSmf('id="smf" name="smf"'); ?>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="subKsm">Sub KSM</label>
				<div class="controls">
					<select id="subKsm" name="subKsm">
						<option value="">...</option>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="bulan">Periode</label>
				<div class="controls">
					<div class="input-prepend">
						<select id="bulan" name="bulan" class="input-small">
							<!-- <option value="">--Semua Bulan--</option> -->
							<?php
							$arrBulan = arrayBulanIndonesia();
							foreach ($arrBulan as $key => $value) {
								echo '<option value="' . $key . '">' . $value . '</option>';
							}
							?>
						</select>
					</div>
					<span style="margin: 0px 2px 0px 2px"></span>
					<div class="input-prepend">
						<?php dropdownTahun('id="tahun" name="tahun" class="input-small"', $options = array('startYear' => 2021)); ?>
					</div>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="target">Target</label>
				<div class="controls">
					<input type="text" id="target" name="target" class="decimal-masked">
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="reg">Reg</label>
				<div class="controls">
					<input type="text" id="reg" name="reg" class="decimal-masked">
				</div>
			</div>
		</div>
		<div class="span4">
			<div class="control-group">
				<label class="control-label" for="capaian">Capaian</label>
				<div class="controls">
					<input type="text" id="capaian" name="capaian" class="decimal-masked">
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="iku">IKU</label>
				<div class="controls">
					<input type="text" id="iku" name="iku" readonly>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="ikuDiakui">IKU Diakui</label>
				<div class="controls">
					<input type="text" id="ikuDiakui" name="ikuDiakui" class="decimal-masked">
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="ikuNormal">IKU Normal</label>
				<div class="controls">
					<input type="text" id="ikuNormal" name="ikuNormal" class="decimal-masked">
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for=""></label>
				<div class="controls">
					<button type="button" id="btnTambah" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah</button>
					<button type="button" id="btnSimpan" class="btn btn-success"><i class="fa fa-lg fa-save"></i> Simpan</button>
					<button type="button" id="btnBatal" class="btn btn-danger"><i class="fa fa-lg fa-undo"></i> Batal</button>
				</div>
			</div>		
		</div>
	</form>
</div>
<div class="row-fluid well">
	<div class="row-fluid wrapper-judul">
		<div class="span3">
			<h4 class="judul">DAFTAR IKU</h4>
		</div>
		<div class="span9 right" style="padding-top: 4px;">

			<form id="frmFilter">
				<div id="tblPengajuanCutiHistory" style="margin-top: 5px; margin-right: 5px; text-align: right;">
					<label style="display: inline-block !important; margin-right: 10px;">Periode</label>
					<select id="bulan" name="bulan" class="input-small">
						<!-- <option value="">--Semua Bulan--</option> -->
						<?php
						$arrBulan = arrayBulanIndonesia();
						foreach ($arrBulan as $key => $value) {
							echo '<option value="' . $key . '">' . $value . '</option>';
						}
						?>
					</select>
					<span style="margin: 0px 2px 0px 2px"></span>
					<?php dropdownTahun('id="tahun" name="tahun" class="input-small"', $options = array('startYear' => 2021)); ?>
					
					<span style="margin: 0px 2px 0px 2px"></span>
					<label style="display: inline-block !important; margin-right: 10px;">KSM</label>

					<?php dropdownAllSmf('id="filterSmf" name="filterSmf"'); ?>

					<button type="button" id="btnListIkuKsm" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
				</div>
			</form>
		</div>
	</div>
	<table id="tblInfoIku" class="table table-bordered" style="width: 100%;"></table>
</div>

<script type="text/javascript">
	var $tblInfoIku = null;

	$(document).ready(function () {

		// window init
		initForm();

		$('.date-masked').val(getServerDate());
		$('.decimal-masked').inputmask('decimal');
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});

		var tblInfoIkuInitialized = false;
		$tblInfoIku = $('#tblInfoIku').DataTable({
			scrollY: "520px",
			scrollX: true,
			paging: false,
			//order: [[0, "asc"]],
			dom: 't',
			ajax: {
				url: '<?php echo site_url('sdm/trans_info_iku_ksm/loadDataRiwayatIkuKsm'); ?>',
				type: 'post',
				dataType: 'json',
				data: function (data, settings) {

					// to prevent to be executed on document ready
					if (tblInfoIkuInitialized) {
					var frm = $('#frmFilter').serializeObject()
						, result = $.extend({}, frm, data);
					;
					return result;
					}
				}
			},
			columns: [
				{data: null, className: 'dt-right nowrap', orderable: false},
				{data: "NAMA_KSM", title: "KSM", className: 'nowrap'},
				{data: "NAMA_SUB_KSM", title: "SUB KSM", className: 'nowrap'},
				{data: "TEXT_PERIODE", title: "PERIODE", className: 'nowrap'},
				{data: "TARGET", title: "TARGET", className: ' nowrap'},
				{data: "REG", title: "REG", className: 'nowrap'},
				{data: "CAPAIAN", title: "CAPAIAN", className: 'nowrap'},
				{data: "IKU", title: "IKU", className: 'dt-center nowrap'},
				{data: "IKU_DIAKUI", title: "IKU DIAKUI", className: 'nowrap'},
				{
					data: null, 
					title: "", 
					className: 'nowrap',
					render: function (data, type, row, meta) {
						let html = '<button type="button" class="btn btn-warning btnUbah"><i class="fa fa-lg fa-edit"></i> Ubah</button>';
						return html;
					}				
				},
			],
			rowCallback: function (row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);

			},
			initComplete: function (settings, json) {
				tblInfoIkuInitialized = true;
			}
		}); // $tblInfoIku

		$(document).on('change', '#smf', function() {
			let $this = $(this);
			let kodeSmf = $this.val();
			let params = {
				kodeSmf: kodeSmf
			};
			getSubSmfByParams(params);
		});

		$(document).on('click', '#tblInfoIku button', function (e) {
			let currentProp = $(this);
			let currentTr = currentProp.closest('tr');
			let data = $tblInfoIku.row(currentTr).data();
			let kodeTrans = data.TR_ID;
			;

			if (currentProp.hasClass('btnUbah')) {
				initForm();

				let transId = data.TR_ID;
				let smf = data.KODE_KSM;
				let subKsm = data.KODE_SUB_KSM;
				let bulan = data.BULAN;
				let tahun = data.TAHUN;
				let target = data.TARGET;
				let reg = data.REG;
				let capaian = data.CAPAIAN;
				let tmpIku = data.IKU.split('%');
				let iku = tmpIku[0];
				let ikuDiakui = data.IKU_DIAKUI;
				let ikuNormal = data.IKU_NORMAL;

				$('#transId').val(transId);
				$('#smf').val(smf);
				$('#subKsm').val(subKsm);
				$('#bulan').val(bulan);
				$('#tahun').val(tahun);
				$('#target').val(target);
				$('#reg').val(reg);
				$('#capaian').val(capaian);
				$('#iku').val(iku);
				$('#ikuDiakui').val(ikuDiakui);
				$('#ikuNormal').val(ikuNormal);

				enableForm('frmIkuKsm');
				$('#btnTambah').prop('disabled', true);


			} // end of btnUbah

			e.stopImmediatePropagation();
		});		

		$('#btnSimpan').on('click', function () {
			let $this = $(this);
			if ($('#frmIkuKsm').valid()) {
				var data = $('#frmIkuKsm').serializeObject();
				// data = $.extend(data, {trIdHapusDokumen: gTrIdHapusDokumen});

				$.ajax({
					url: '<?php echo site_url('sdm/trans_info_iku_ksm/simpan'); ?>',
					type: 'post',
					dataType: 'json',
					data: data,
					beforeSend: function () {
						showLoadingNotification("Sedang menyimpan. Mohon tunggu..");
						$this.prop('disabled', true);
					},
					success: function (response) {
						bootbox.alert(response.msg);
						if (response.status) {
							initForm();

							// reload table
							$('#btnListIkuKsm').click();
						} else {
							$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
							$this.prop('disabled', false);
						}
					},
					error: function () {
						bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
						$this.prop('disabled', false);
					},
					complete: function () {
						hideLoadingNotification();
					}
				});
			}
		});

		$(document).on('click', '#btnTambah', function() {
			enableForm('frmIkuKsm');
			$('#btnTambah').prop('disabled', true);
		});

		$(document).on('click', '#btnBatal', function() {
			initForm();
		});

		$('#btnListIkuKsm').on('click', function () {
			showLoadingNotification('Sedang memuat data. Mohon tunggu...');
				$tblInfoIku.ajax.reload(function (response) {
				hideLoadingNotification();
			});
		});

		$('input, textarea', '#frmFilter').on('keypress', function (event) {
			if (event.keyCode == 13) {
				$('#btnListIkuKsm').click();
			}
			event.stopImmediatePropagation();
		});

		$('#target, #capaian').on('change', function() {
			let $target = $('#target');
			let $capaian = $('#capaian');
			let nilaiIku = 0;

			if($target.val()) {
				if($target.val() && $capaian.val()) {
					nilaiIku = (($capaian.val() / $target.val()) * 100).toFixed(2);
				}

				$('#iku').val(nilaiIku);
			}
		});

	}); // end of document ready

	function initForm() {
		clearFields('frmIkuKsm');
		disableForm('frmIkuKsm');
		$('#btnTambah').prop('disabled', false);		
	}

	function getSubSmfByParams(objParams, setVal) {
		$.ajax({
			url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getSubSmfByParams'); ?>",
			type: 'get',
			dataType: 'json',
			data: objParams,
			beforeSend: function () {
				showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
			},
			success: function (response) {
				var options = '';
				if (typeof setVal !== 'undefined') {
					options = jsonToOptions(response.data, setVal);
				} else {
					options = jsonToOptions(response.data);
				}
				$('#subKsm').html(options);
			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat mengambil data Sub SMF dari server.");
			},
			complete: function () {
				hideLoadingNotification();
				;
			}
		});
	}		

</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>