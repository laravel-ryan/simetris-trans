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

	.select2-container .select2-choice abbr {
		top: 0;
		margin-top: 3px;
	}
	.nowrap {
		white-space: nowrap;
	}
</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">SDM - LAPORAN PRESENSI</span>
</div>
<div class="row-fluid well">
    <form id="frmFilter" class="form-horizontal" onsubmit="return false;">
		<div class="span6">
			<div class="control-group">
				<label class="control-label">Tanggal</label>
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
				<label class="control-label" for="satuanKerja">Satuan Kerja</label>
				<div class="controls">
					<?php showDropdownSatkerByUserPrivilege('name="satuanKerja[]" id="satuanKerja" multiple placeholder="-- Pilih Satuan Kerja --" style="width: 340px; height: 21px;"'); ?>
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
				<label class="control-label" for="mesinPresensi">Mesin Presensi</label>
				<div class="controls">
					<input type="hidden" id="mesinPresensi" name="mesinPresensi">
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for=""></label>
				<div class="controls">
					<button type="button" id="btnSubmitFilter" class="btn btn-primary"><i class="fa fa-lg fa-search"></i> Tampilkan</button>
					<button type="button" id="btnexportExcel" class="btn btn-success"><i class="fa fa-lg fa-download"></i> Ekspor ke Excel</button>
				</div>
			</div>
		</div>
    </form>
</div>
<div class="row-fluid well">
    <table id="tblLaporanPresensi" class="table table-bordered" style="width: 100%;"></table>
</div>

<script type="text/javascript">
    var mLaporan = null;

    $(document).ready(function () {
		mLaporan = (function () {
			var $tableInstance = null;
			var tblInitComplete = false;

			var initTable = function () {
				$tableInstance = $('#tblLaporanPresensi').DataTable({
					scrollY: "460px",
					scrollX: true,
					// scrollCollapse: true,
					paging: false,
					dom: 't',
					ajax: {
						url: '<?php echo site_url('sdm/laporan_presensi/loadData'); ?>',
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
						{data: "NAMA_SATKER", title: "Satuan Kerja", className: 'nowrap'},
						{
							data: "TANGGAL",
							title: "Tanggal",
							className: 'nowrap',
							targets: 8

						},
						{data: "NAMA_STATUS_PRESENSI", title: "Status Presensi", className: 'nowrap'},
						{data: "HANDKEY", title: "Handkey", className: 'nowrap'},
						{data: "NAMA_PEGAWAI", title: "Nama Pegawai", className: 'nowrap'},
						{data: "NAMA_JENIS_TENAGA", title: "Jenis Tenaga", className: 'nowrap'},
						{data: "NAMA_MESIN", title: "Nama Mesin", className: 'nowrap'},
						{data: "NAMA_LOKASI", title: "Lokasi", className: 'nowrap'},
						{data: "TANGGAL_SORT", title: "", className: 'nowrap', visible: false}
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

			var exportExcel = function () {
				var satuanKerja = $('#satuanKerja').val(),
					periode = $('[name="periode"]:checked').val(),
					bulan = $('#bulan').val(),
					tahun = $('#tahun').val(),
					tanggalAwal = $('#tanggalAwal').val(),
					tanggalAkhir = $('#tanggalAkhir').val(),
					mesinPresensi = $('#mesinPresensi').val()
					;

				var strSatuanKerja = '',
					countSatuanKerja = 0;
				;

				if (satuanKerja && satuanKerja.length) {
					countSatuanKerja = satuanKerja.length;

					$.each(satuanKerja, function (i, val) {
					strSatuanKerja += 'satuanKerja[]=' + val;

					if (i < countSatuanKerja - 1) {
						strSatuanKerja += '&';
					}
					});
				}

				var urldownload = "<?php echo site_url('sdm/laporan_presensi/exportExcel'); ?>";
				$.fileDownload(urldownload, {
					preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
					failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silakan ulangi lagi.</p>",
					httpMethod: 'post',
					data: $('#frmFilter').serializeObject(),
					successCallback: function (url) {
					},
					failCallback: function (html, url) {
						console.log(url);
					}
				});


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

			$('#mesinPresensi').select2({
				placeholder: "--Tampilkan Semua--",
				minimumInputLength: 0,
				allowClear: true,
				width: '350px',
				ajax: {
					url: "<?php echo site_url('sdm/laporan_presensi/loadMesinPresensi'); ?>",
					dataType: 'json',
					quietMillis: 250,
					data: function (term, page) { // page is the one-based page number tracked by Select2
						return {
							q: term, //search term
							page: page // page number
						};
					},
					results: function (data, page) {
						var more = (page * 30) < data.total_count; // whether or not there are more results available

						// notice we return the value of more so Select2 knows if more results can be loaded
						return {results: data.items, more: more};
					}
				},
				// formatResult: repoFormatResult, // omitted for brevity, see the source of this page
				// formatSelection: repoFormatSelection, // omitted for brevity, see the source of this page
				// dropdownCssClass: "bigdrop", // apply css that makes the dropdown taller
				// escapeMarkup: function (m) {
				// 	return m;
				// } // we do not want to escape markup since we are displaying html in results
			});

			return {
				dataTable: $tableInstance,
				getPegawaiByUnit: getPegawaiByUnit,
				submitFilter: submitFilter,
				exportExcel: exportExcel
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

		$(document).on('click', '#btnexportExcel', function () {
			mLaporan.exportExcel();
		});
    }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<?php $this->load->view('sdm/view_general'); ?>