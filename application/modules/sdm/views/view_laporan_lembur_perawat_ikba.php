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
	.modal-extra-width {
		left: 30%;
		width: 80%;
	}
	.dataTables_scrollBody {
		overflow-x: clip !important;
	}
</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">SDM - LAPORAN LEMBUR PERAWAT IKBA</span>
</div>
<div class="row-fluid">
	<div class="well">
		<form id="frmFilter" class="form-horizontal" onsubmit="return false;">
			<div>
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
					<label class="control-label" for=""></label>
					<div class="controls">
						<button type="button" id="btnSubmitFilter" class="btn btn-primary"><i class="fa fa-lg fa-search"></i> Tampilkan</button>
						<button type="button" id="btnExportExcel" class="btn btn-success"><i class="fa fa-lg fa-file-excel-o"></i> Unduh Excel</button>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>
<ul class="nav nav-tabs nav-well">
	<li class="active"><a href="#tabLemburOp" id="lnkLemburOp" data-toggle="tab">Lembur Operasi</a></li>
	<li><a href="#tabLemburRr" id="lnkLemburRr" data-toggle="tab">Lembur Ruang RR</a></li>
</ul>
<div class="tab-content">
	<div class="tab-pane active" id="tabLemburOp">
		<div class="row-fluid">
			<div class="well">
				<table id="tblLaporan" class="table table-bordered"></table>
			</div>
		</div>
	</div>
	<div class="tab-pane" id="tabLemburRr">
		<div class="row-fluid">
			<div class="well">
				<table id="tblLemburRr" class="table table-bordered"></table>
			</div>
		</div>
	</div>
</div>

<!-- The Modal -->
<div class="modal fade modal-extra-width modal-center" id="detailLemburModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Detail Lembur</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <table id="tblDetailLembur" class="table table-striped table-bordered" style="width: 100%;"></table>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

<!-- The Modal -->
<div class="modal fade modal-extra-width modal-center" id="detailLemburRrModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Detail Lembur RR</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <table id="tblDetailLemburRr" class="table table-striped table-bordered" style="width: 100%;"></table>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>

<script type="text/javascript">
    let mLaporan = null;

    $(document).ready(function () {
		mLaporan = (function () {
			let $tableInstance = null;
			let $tableDetailInstance = null;
			let tblInitComplete = false;
			let $tableRrInstance = null;
			let $tableDetailRrInstance = null;
			let activeTab = 'tabLemburOp'; // default active tab


			let initTable = function () {
				$tableInstance = $('#tblLaporan').DataTable({
					scrollY: "460px",
					//scrollX: true,
					//scrollCollapse: true,
					paging: false,
					dom: 't',
					ajax: {
						url: '<?php echo site_url('sdm/laporan_lembur_perawat_ikba/loadData'); ?>',
						type: 'post',
						data: function (data, settings) {
							// to prevent to be executed on document ready
							if (tblInitComplete) {
							let frm = $('#frmFilter').serializeObject()
								, result = $.extend({}, frm, data);
							;
							return result;
							}
						}
					},
					columns: [
						{data: null, title: "No", className: 'nowrap'},
						{data: "NAMA_PERAWAT", title: "Nama Perawat", className: 'nowrap'},
						{data: "NIP", title: "<?=strtoupper(LABEL_NIP)?>", className: 'nowrap'},
						{data: "NAMA_SATKER", title: "Instalasi", className: 'nowrap'},
						{data: "JML_PASIEN_LEMBUR", title: "Jml. Pasien", className: 'nowrap'},
						{data: "JML_JAM_LEMBUR", title: "Jml. Jam Lembur", className: 'nowrap'},
						{data: "JML_JAM_OPERASI", title: "Durasi Operasi", className: 'nowrap'},
						{
							data: null,
							title: "DETAIL",
							className: 'nowrap',
							render: function (data, type, row) {
								let html = '';
								html += '<button type="button" class="btn btn-info btn-sm btnDetail" title="Detail Lembur"><i class="fa fa-lg fa-list"></i> Detail</button>';

								return html;
							}
						},
					],
					rowCallback: function (row, data, index) {
						let no = index + 1;
						$(row).find('td:eq(0)').html(no);
					},
					initComplete: function (settings, json) {
						tblInitComplete = true;
					}
				}); // end of DataTable

				$tableDetailInstance = $('#tblDetailLembur').DataTable({
					scrollY: "460px",
					scrollX: true,
					// scrollCollapse: true,
					paging: false,
					dom: 't',
					columns: [
						{data: null, title: "No", className: 'nowrap'},
						{data: "NIP", title: "Nip", className: 'nowrap'},
						{data: "NAMA_PERAWAT", title: "Nama", className: 'nowrap'},
						{data: "NAMA_SATKER", title: "Nama Satker", className: 'nowrap'},
						{data: "PRESENSI_IN", title: "Jam In", className: 'nowrap'},
						{data: "PRESENSI_OUT", title: "Jam Out", className: 'nowrap'},
						{data: "JAM_SHIFT_AWAL", title: "Jam Awal Shift", className: 'nowrap'},
						{data: "JAM_SHIFT_AKHIR", title: "Jam Akhir Shift", className: 'nowrap'},
						{data: "NAMA_STATUS_SHIFT", title: "Status Shift", className: 'nowrap'},
						{data: "TANGGAL_MULAI_OPERASI", title: "Jam Mulai Operasi", className: 'nowrap'},
						{data: "TANGGAL_SELESAI_OPERASI", title: "Jam Selesai Operasi", className: 'nowrap'},
						{data: "JML_JAM_LEMBUR", title: "Jml Jam Lembur", className: 'nowrap'},
						{data: "DURASI_JAM_OPERASI", title: "Durasi Jam Operasi", className: 'nowrap'},
					],
					rowCallback: function (row, data, index) {
							let no = index + 1;
							$(row).find('td:eq(0)').html(no);
					},
				}); // end of DataTable
			};

			let initTableLemburRr = function () {
				$tableRrInstance = $('#tblLemburRr').DataTable({
					scrollY: "460px",
					//scrollX: true,
					//scrollCollapse: true,
					paging: false,
					dom: 't',
					columns: [
						{data: null, title: "No", className: 'nowrap'},
						{data: "NAMA_PERAWAT", title: "Nama Perawat", className: 'nowrap'},
						{data: "NIP", title: "<?=strtoupper(LABEL_NIP)?>", className: 'nowrap'},
						{data: "NAMA_SATKER", title: "Instalasi", className: 'nowrap'},
						{data: "JML_PASIEN_LEMBUR", title: "Jml. Pasien", className: 'nowrap'},
						{data: "JML_JAM_LEMBUR", title: "Jml. Jam Lembur", className: 'nowrap'},
						{data: "JML_JAM_OPERASI", title: "Durasi Operasi", className: 'nowrap'},
						{
							data: null,
							title: "DETAIL",
							className: 'nowrap',
							render: function (data, type, row) {
								let html = '';
								html += '<button type="button" class="btn btn-info btn-sm btnDetailLemburRr" title="Detail Lembur"><i class="fa fa-lg fa-list"></i> Detail</button>';

								return html;
							}
						},
					],
					rowCallback: function (row, data, index) {
						let no = index + 1;
						$(row).find('td:eq(0)').html(no);
					},

				}); // end of DataTable

				$tableDetailRrInstance = $('#tblDetailLemburRr').DataTable({
					scrollY: "460px",
					scrollX: true,
					// scrollCollapse: true,
					paging: false,
					dom: 't',
					columns: [
						{data: null, title: "No", className: 'nowrap'},
						{data: "NIP", title: "Nip", className: 'nowrap'},
						{data: "NAMA_PERAWAT", title: "Nama", className: 'nowrap'},
						{data: "NAMA_SATKER", title: "Nama Satker", className: 'nowrap'},
						{data: "JAM_MASUK_RR", title: "Jam In", className: 'nowrap'},
						{data: "JAM_KELUAR_RR", title: "Jam Out", className: 'nowrap'},
						{data: "JAM_SHIFT_AWAL", title: "Jam Awal Shift", className: 'nowrap'},
						{data: "JAM_SHIFT_AKHIR", title: "Jam Akhir Shift", className: 'nowrap'},
						{data: "NAMA_STATUS_SHIFT", title: "Status Shift", className: 'nowrap'},
						{data: "JML_JAM_LEMBUR", title: "Jml Jam Lembur", className: 'nowrap'},
					],
					rowCallback: function (row, data, index) {
							let no = index + 1;
							$(row).find('td:eq(0)').html(no);
					},
				}); // end of DataTable
			};

			let getPegawaiByUnit = function () {
				let idUnit = $('#satuanKerja').val();

				if (idUnit != '') {
					if (objAjaxGetPegawaiByUnit) {
					objAjaxGetPegawaiByUnit.abort();
					}

					let bulan = $('#selectBulanAwal').val();
					let tahun = $('#selectTahunAwal').val();

					let objAjaxGetPegawaiByUnit = $.ajax({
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
						let $selectPegawai = $('#pegawai');

						$selectPegawai.empty();
						let paramsJsonToOpt = {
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

			let submitFilterRr = function () {
				let frm = $('#frmFilter').serializeObject()
					, result = $.extend({}, frm);
				showLoadingNotification();

				$tableRrInstance.clear().draw();
				$.ajax({
					url: '<?php echo site_url('sdm/laporan_lembur_perawat_ikba/loadDataRr'); ?>',
					type: 'post',
					data: result,
					dataType: 'json',
				}).done(function (response) {

					if (response.status) {
						$tableRrInstance.rows.add(response.data).draw();

					} else {
						bootbox.alert(response.msg);
					}
				}).always(function () {
					hideLoadingNotification();
				});

			};

			let getDetailLemburRr = function ($row) {
				let data = $tableRrInstance.row($row).data();
				let frm = $('#frmFilter').serializeObject()
					, result = $.extend({}, frm, data);
				showLoadingNotification();

				$tableDetailRrInstance.clear().draw();
				$.ajax({
					url: '<?php echo site_url('sdm/laporan_lembur_perawat_ikba/loadDetailLemburRr'); ?>',
					type: 'post',
					data: result,
					dataType: 'json',
				}).done(function (response) {

					if (response.status) {
						$tableDetailRrInstance.rows.add(response.data).draw();

					} else {
						bootbox.alert(response.msg);
					}
				}).always(function () {
					hideLoadingNotification();
				});
			}

			let cetakPdfRr = function () {
				let frm = $('#frmFilter').serialize();

				window.open('<?php echo site_url('sdm/laporan_lembur_perawat_ikba/cetakPdf'); ?>?' + frm, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");

			};

			let exportExcelRr = function () {
				let urldownload = "<?php echo site_url('sdm/laporan_lembur_perawat_ikba/exportExcelRr') ?>";
				$.fileDownload(urldownload, {
					preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
					failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
					httpMethod: "POST",
					data:  $('#frmFilter').serialize(),
				});
				
				return false;

			};

			let submitFilter = function () {
				showLoadingNotification();
				$tableInstance.ajax.reload(function (response) {
					if (!response.status) {
					bootbox.alert(response.msg);
					}

					hideLoadingNotification();
				});
			};

			let getDetailLembur = function ($row) {
				let data = $tableInstance.row($row).data();
				let frm = $('#frmFilter').serializeObject()
					, result = $.extend({}, frm, data);
				showLoadingNotification();

				$tableDetailInstance.clear().draw();
				$.ajax({
					url: '<?php echo site_url('sdm/laporan_lembur_perawat_ikba/loadDetailLembur'); ?>',
					type: 'post',
					data: result,
					dataType: 'json',
				}).done(function (response) {

					if (response.status) {
						$tableDetailInstance.rows.add(response.data).draw();

					} else {
						bootbox.alert(response.msg);
					}
				}).always(function () {
					hideLoadingNotification();
				});
			}

			let cetakPdf = function () {
				let frm = $('#frmFilter').serialize();

				window.open('<?php echo site_url('sdm/laporan_lembur_perawat_ikba/cetakPdf'); ?>?' + frm, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");

			};

			let exportExcel = function () {
				let urldownload = "<?php echo site_url('sdm/laporan_lembur_perawat_ikba/exportExcel') ?>";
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
			initTableLemburRr();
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
					let labels = [];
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
					let currentMsuKode = element.val();
					if (checked) {
						let arrChkElm = []
							, arrChkVal = []
							;

						$('ul.multiselect-container input[type="checkbox"]').each(function (i, val) {
						let regex = new RegExp('^' + currentMsuKode + '.*'); // LIKE VAR%
						let $currentVal = $(val)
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
				getPegawaiByUnit: getPegawaiByUnit,

				// lembur operasi
				dataTable: $tableInstance,
				dtLembur: $tableDetailInstance,
				submitFilter: submitFilter,
				getDetailLembur: getDetailLembur,
				cetakPdf: cetakPdf,
				exportExcel: exportExcel,
				
				// lembur ruang RR
				dataTableRr: $tableRrInstance,
				dtLemburRr: $tableDetailRrInstance,
				submitFilterRr: submitFilterRr,
				getDetailLemburRr: getDetailLemburRr,
				cetakPdfRr: cetakPdfRr,
				exportExcelRr: exportExcelRr,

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
			if(mLaporan.activeTab == 'tabLemburRr') {
				mLaporan.submitFilterRr();
			} else {
				mLaporan.submitFilter();
			}
		});

		$(document).on('click', '#btnCetakPdf', function () {
			if(mLaporan.activeTab == 'tabLemburRr') {
				mLaporan.cetakPdfRr();
			} else {
				mLaporan.cetakPdf();
			}
		});

		$(document).on('click', '#btnExportExcel', function () {
			if(mLaporan.activeTab == 'tabLemburRr') {
				mLaporan.exportExcelRr();
			} else {
				mLaporan.exportExcel();
			}
		});

		$(document).on("click",".btnDetail", function() {
			let $this = $(this);
			let $row = $this.closest('tr');
			mLaporan.getDetailLembur($row);
			$('#detailLemburModal').modal('show');

		});

		$('#detailLemburModal').on('shown', function () {
			mLaporan.dtLembur.columns.adjust();
		});

		$(document).on("click",".btnDetailLemburRr", function() {
			let $this = $(this);
			let $row = $this.closest('tr');
			mLaporan.getDetailLemburRr($row);
			$('#detailLemburRrModal').modal('show');

		});

		$('#detailLemburRrModal').on('shown', function () {
			mLaporan.dtLembur.columns.adjust();
		});

		$('a[data-toggle="tab"]').on('shown', function (e) {
			if($(e.target).prop('id') == 'lnkLemburRr') {
				mLaporan.dataTableRr.columns.adjust();

				mLaporan.activeTab = 'tabLemburRr';
			} else {
				mLaporan.dataTable.columns.adjust();

				mLaporan.activeTab = 'tabLemburOp';
			}
			// e.relatedTarget // previous tab
		})
	}); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<?php $this->load->view('sdm/view_general'); ?>