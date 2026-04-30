<link href="<?php echo base_url('assets/css/bootstrap-multiselect.css') ?>" rel="stylesheet">
<?php
if (empty($bootstrap3)) {

    echo '<link href="' . base_url("assets/css/bootstrap-multiselect-ext-bs2.css") . '" rel="stylesheet">';
}
?>
<style>
	div.control-group span.add-on {
	margin-top: 0px;
	}

	table.dataTable thead {
	background-color: #EEE;
	}
</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">SDM - LAPORAN CUTI</span>
</div>
<div class="row-fluid well">
	<form id="frmFilter" class="form-horizontal" onsubmit="return false;">
		<div class="span6">
			<div class="control-group">
				<label class="control-label" for="satuanKerja">Satuan Kerja</label>
				<div class="controls">
					<?php showDropdownSatkerByUserPrivilege('name="satuanKerja[]" id="satuanKerja" multiple placeholder="-- Pilih Satuan Kerja --"'); ?>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="pegawai">Nama Pegawai</label>
				<div class="controls">
					<select id="pegawai" name="pegawai" placeholder="Pilih Pegawai">
					<option value="">--Tampilkan Semua--</option>
					</select>
					<span id="selectPegawaiSpinner" class="small-spinner" style="display: none;"></span>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="statusPegawai">Status Pegawai</label>
				<div class="controls">
					<?php dropdownStatusPegawai('id="statusPegawai" name="statusPegawai"'); ?>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label">
					<input type="radio" id="periodeBulanTahun" name="periode" value="periodeBulanTahun" checked>&nbsp;Bulan/Tahun
				</label>
				<div class="controls">
					<div class="input-prepend">
								<!--<span class="add-on">Bulan</span>-->
								<select id="bulan" name="bulan" class="input-small">
						<option value="">--Semua Bulan--</option>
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
								<!--<span class="add-on">Tahun</span>-->
					<?php dropdownTahun('id="tahun" name="tahun" class="input-small"', $options = array('startYear' => 2018)); ?>
							</div>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label">
					<input type="radio" id="periodeTanggal" name="periode" value="periodeTanggal">&nbsp;Tanggal
				</label>
				<div class="controls">
					<div id="dateTanggalAwal" class="input-append date">
						<input class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAwal" id="tanggalAwal" data-placement="bottom">
						<span class="add-on">
							<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
						</span>
					</div>
					<span style="margin: 0px 2px 0px 2px">s/d</span>
					<div id="dateTanggalAkhir" class="input-append date">
						<input class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" id="tanggalAkhir" data-placement="bottom">
						<span class="add-on">
							<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
						</span>
					</div>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="jenisCuti">Jenis Cuti</label>
				<div class="controls">
					<?php dropdownRefJenisCuti('id="jenisCuti" name="jenisCuti"', array('emptyFirstOption' => TRUE, 'emptyFirstOptionText' => '--Tampilkan Semua--')); ?>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="statusVerifPj">Status Verif PJ</label>
				<div class="controls">
					<select id="statusVerifPj" name="statusVerifPj" class="">
						<option value="">--Tampilkan Semua--</option>
						<option value="0">Belum Verif</option>
						<option value="1">Sudah Verif</option>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="statusDisetujui">Status Persetujuan</label>
				<div class="controls">
					<select id="statusDisetujui" name="statusDisetujui" class="">
						<option value="">--Tampilkan Semua--</option>
						<option value="0">Belum Disetujui</option>
						<option value="1" selected>Sudah Disetujui</option>
					</select>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for=""></label>
				<div class="controls">
					<button type="button" id="btnSubmitFilter" class="btn btn-primary"><i class="fa fa-lg fa-search"></i> Tampilkan</button>
					<button type="button" id="btnCetakPdf" class="btn btn-danger"><i class="fa fa-lg fa-print"></i> Cetak PDF</button>
					<button type="button" id="btnExportExcel" class="btn btn-success"><i class="fa fa-lg fa-file-excel-o"></i> Unduh Excel</button>
				</div>
			</div>
		</div>
	</form>
</div>
<div class="row-fluid well">
    <table id="tblLaporanCuti" class="table table-bordered"></table>
</div>

<script type="text/javascript">
    var mLaporan = null;

    $(document).ready(function () {
		mLaporan = (function () {
			var $tableInstance = null;
			var tblInitComplete = false;

			var initTable = function () {
				$tableInstance = $('#tblLaporanCuti').DataTable({
					scrollY: "460px",
					//scrollX: true,
					//scrollCollapse: true,
					paging: false,
					dom: 't',
					ajax: {
						url: '<?php echo site_url('sdm/laporan_cuti/loadData'); ?>',
						type: 'post',
						data: function (data, settings) {
							// to prevent to be executed on document ready
							if (tblInitComplete) {
							var frm = $('#frmFilter').serializeObject()
								, result = $.extend({}, frm, data);
							;
							return result;
							}
						}
					},
					columns: [
						{data: null, title: "No", className: 'nowrap'},
						{data: "NAMA", title: "Nama Pegawai", className: 'nowrap'},
						{data: "NIP", title: "<?=strtoupper(LABEL_NIP)?>", className: 'nowrap'},
						{data: "SATUAN_KERJA", title: "Satuan Kerja", className: 'nowrap'},
						{
							data: "TANGGAL_MULAI",
							title: "Tanggal Awal",
							className: 'nowrap',
							targets: 9

						},
						{
							data: "TANGGAL_SELESAI",
							title: "Tanggal Akhir",
							className: 'nowrap',
							targets: 10
						},
						{data: "LAMA_CUTI", title: "Lama Cuti (Hari)", className: 'nowrap dt-center'},
						{data: "NAMA_CUTI", title: "Jenis Cuti", className: 'nowrap'},
						{data: "NAMA_STATUS_VERIF", title: "Status Persetujuan", className: 'nowrap'},
						{data: "TANGGAL_MULAI_SORT", title: "Tanggal Akhir", className: 'nowrap', visible: false},
						{data: "TANGGAL_SELESAI_SORT", title: "Tanggal Akhir", className: 'nowrap', visible: false}
						/*
						{
						data: null,
						title: '',
						className: 'nowrap',
						render: function (data, type, full, meta) {
						return '<button type="button" class="btn btn-success selectCariPegawai"><i class="fa fa-lg fa-check"></i> Ambil</button>';
						},
						orderable: false
						},
						*/
					],
					rowCallback: function (row, data, index) {
						var no = index + 1;
						$(row).find('td:eq(0)').html(no);
					},
					initComplete: function (settings, json) {
						tblInitComplete = true;
					}
				}); // end of DataTable
			};

			var getPegawaiByUnit = function () {
				var idUnit = $('#satuanKerja').val();

				if (idUnit != '') {
					if (objAjaxGetPegawaiByUnit) {
					objAjaxGetPegawaiByUnit.abort();
					}

					var bulan = $('#selectBulanAwal').val();
					var tahun = $('#selectTahunAwal').val();

					var objAjaxGetPegawaiByUnit = $.ajax({
					url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
					type: "post",
					dataType: 'json',
					data: {
						idUnit: idUnit,
						bulan: bulan,
						tahun: tahun,
						//setFilterPegawaiAktif: true
					},
					success: function (response) {
						var $selectPegawai = $('#pegawai');

						$selectPegawai.empty();
						var paramsJsonToOpt = {
						keyValueDef: {
							id: 'pegawaiKode',
							text: 'pegawaiText'
						},
						emptyFirstOption: true,
						firstOptionText: '--Semua Pegawai--'
						};

						$selectPegawai.html(jsonToOptions(response.dataPegawai, null, paramsJsonToOpt));
					},
					error: function (jqXHR) {
						console.log('status: ' + jqXHR.statusText);
					},
					beforeSend: function () {
						$('#selectPegawaiSpinner').show();
					},
					complete: function () {
						$('#selectPegawaiSpinner').hide();
					}
					});
				}
			};

			var submitFilter = function () {
				showLoadingNotification();
				$tableInstance.ajax.reload(function (response) {
					if (!response.status) {
					bootbox.alert(response.msg);
					}

					hideLoadingNotification();
				});
			};

			var cetakPdf = function () {
				let frm = $('#frmFilter').serialize();

				window.open('<?php echo site_url('sdm/laporan_cuti/cetakPdf'); ?>?' + frm, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");

			};

			var exportExcel = function () {
				var urldownload = "<?php echo site_url('sdm/laporan_cuti/exportExcel') ?>";
				$.fileDownload(urldownload, {
					preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
					failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
					httpMethod: "POST",
					data:  $('#frmFilter').serialize(),
				});
				
				return false;

			};

			// execute
			initTable();
			$('#satuanKerja').multiselect({
			includeSelectAllOption: false,
			enableFiltering: true,
			enableCaseInsensitiveFiltering: true,
			maxHeight: 200,
			buttonClass: 'btn',
			buttonWidth: '350px',
			buttonText: function (options, select) {

				if (options.length === 0) {
				return '-- Silakan pilih --';
				} else {
				var labels = [];
				options.each(function () {
					if ($(this).attr('label') !== undefined) {
					labels.push($(this).attr('label').trim());
					} else {
					labels.push($(this).text().trim());
					}
				});
				return labels.join(', ') + '';
				}
			},
			templates: {
				filter: '<li class="multiselect-item filter"><div class="input-group"><span class="input-group-addon"><i class="fa fa-lg fa-search"></i></span><input class="form-control multiselect-search" type="text"></div></li>',
				filterClearBtn: '<span class="input-group-btn"><button class="btn btn-default multiselect-clear-filter" type="button"><i class="fa fa-lg fa-times-circle"></i></button></span>',
			},
			onChange: function (element, checked) {
				if (element) {
				var currentMsuKode = element.val();
				if (checked) {
					var arrChkElm = []
						, arrChkVal = []
						;

					$('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
					var regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
					var $currentVal = $(val)
						;


					if ($currentVal.val().match(regex)) {
						arrChkElm.push($currentVal);

						arrChkVal.push($(val).val());
					}
					});
					$('#satuanKerja').multiselect('select', arrChkVal);
				}
				getPegawaiByUnit();
				}
			}
			});

			return {
			dataTable: $tableInstance,
			getPegawaiByUnit: getPegawaiByUnit,
			submitFilter: submitFilter,
			cetakPdf: cetakPdf,
			exportExcel: exportExcel,
			};
		})();
	}); // end of document ready 

	$(document).ready(function () {
		// window init
		$('.date-masked').val(getServerDate());
		$('.date-masked').inputmask('dd-mm-yyyy');
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});

		$(document).on('click', '#btnSubmitFilter', function () {
			mLaporan.submitFilter();
		});

		$(document).on('click', '#btnCetakPdf', function () {
			mLaporan.cetakPdf();
		});

		$(document).on('click', '#btnExportExcel', function () {
			mLaporan.exportExcel();
		});
	}); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<?php $this->load->view('sdm/view_general'); ?>