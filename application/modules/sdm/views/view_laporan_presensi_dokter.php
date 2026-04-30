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
	.modal-extra-width {
		left: 30%;
		width: 80%;
	}	
</style>
<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">SDM - LAPORAN PRESENSI DOKTER</span>
</div>
<div class="row-fluid well">
	<form id="frmFilter" class="form-horizontal" onsubmit="return false;">
		<div class="span6">
			<div class="control-group">
				<label class="control-label">
					Bulan/Tahun
				</label>
				<div class="controls">
					<div class="input-prepend">
					<!--<span class="add-on">Bulan</span>-->
						<select id="bulan" name="bulan" class="input-small">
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
						<?php dropdownTahun('id="tahun" name="tahun" class="input-small"', $options = array('startYear' => 2024)); ?>
					</div>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for="smf">KSM</label>
				<div class="controls">
					<select name="smf" id="smf">
						<option value="">--Tampilkan Semua--</option>
						<?php foreach($data_ksm->result() as $smf): ?>
							<option value="<?php echo $smf->KODE_SMF; ?>"><?php echo $smf->NAMA_SMF; ?></option>
						<?php endforeach ?>
					</select>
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
				<label class="control-label" for=""></label>
				<div class="controls">
					<button type="button" id="btnSubmitFilter" class="btn btn-primary"><i class="fa fa-lg fa-search"></i> Tampilkan</button>
					<button type="button" id="btnExportExcel" class="btn btn-success"><i class="fa fa-lg fa-download"></i> Ekspor <i>Resume</i></button>
					<button type="button" id="btnExportDetailExcel" class="btn btn-success"><i class="fa fa-lg fa-download"></i> Ekspor Detail</button>
				</div>
			</div>
		</div>
	</form>
</div>
<div class="row-fluid well">
	<table id="tblLaporanPresensi" class="table table-bordered" style="width: 100%;"></table>
</div>

<!-- The Modal -->
<div class="modal fade modal-extra-width modal-center" id="detailPresensiModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Detail Presensi</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <table id="tblDetailPresensi" class="table table-striped table-bordered" style="width: 100%;"></table>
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
			let self = this;
			let $tableInstance = null;
			let $tableDetailInstance = null;
			self.objAjaxGetPegawaiBySmf = null;

			let initTable = function () {
				$tableInstance = $('#tblLaporanPresensi').DataTable({
					scrollY: "460px",
					scrollX: true,
					// scrollCollapse: true,
					paging: false,
					dom: 't',
					columns: [
						{data: null, title: "No", className: 'nowrap'},
						{data: "NIP", title: "NIP", className: 'nowrap'},
						{data: "NAMA", title: "NAMA", className: 'nowrap'},
						{data: "NAMA_KSM", title: "NAMA KSM", className: 'nowrap'},
						{data: "NAMA_STATUS_PEGAWAI", title: "STATUS PEGAWAI", className: 'nowrap'},
						{data: "TANGGAL_PRESENSI", title: "TANGGAL<br>PRESENSI", className: 'nowrap'},
						{data: "JAM_IN_FINAL", title: "JAM IN", className: 'nowrap'},
						{data: "JAM_OUT_FINAL", title: "JAM OUT", className: 'nowrap'},
						{data: "DURASI", title: "DURASI", className: 'nowrap'},
						{
							data: null,
							title: "DETAIL",
							className: 'nowrap',
							render: function (data, type, row) {
								let html = '';
								html += '<button type="button" class="btn btn-info btn-sm btnDetail" title="Detail Presensi"><i class="fa fa-lg fa-list"></i> Tampilkan</button>';

								return html;
							}
						},
						// {data: "STATUS_PRESENSI", title: "STATUS PRESENSI", className: 'nowrap'},
					],
					rowCallback: function (row, data, index) {
							let no = index + 1;
							$(row).find('td:eq(0)').html(no);
					},
				}); // end of DataTable

				$tableDetailInstance = $('#tblDetailPresensi').DataTable({
					scrollY: "460px",
					scrollX: true,
					// scrollCollapse: true,
					paging: false,
					dom: 't',
					columns: [
						{data: null, title: "No", className: 'nowrap'},
						{data: "NIP", title: "NIP", className: 'nowrap'},
						{data: "NAMA", title: "NAMA", className: 'nowrap'},
						{data: "NAMA_KSM", title: "NAMA KSM", className: 'nowrap'},
						{data: "NAMA_STATUS_PEGAWAI", title: "STATUS PEGAWAI", className: 'nowrap'},
						{data: "TANGGAL_PRESENSI", title: "TANGGAL<br>PRESENSI", className: 'nowrap'},
						{data: "JAM_IN_FINAL", title: "JAM IN", className: 'nowrap'},
						{data: "JAM_OUT_FINAL", title: "JAM OUT", className: 'nowrap'},
						{data: "STATUS_PRESENSI", title: "STATUS PRESENSI", className: 'nowrap'},
					],
					rowCallback: function (row, data, index) {
							let no = index + 1;
							$(row).find('td:eq(0)').html(no);
					},
				}); // end of DataTable
			};

			let getPegawaiBySmf = function () {
				let kodeSmf = $('#smf').val();

				if (self.objAjaxGetPegawaiBySmf) {
					self.objAjaxGetPegawaiBySmf.abort();
				}

				let bulan = $('#selectBulanAwal').val();
				let tahun = $('#selectTahunAwal').val();

				self.objAjaxGetPegawaiBySmf = $.ajax({
					url: "<?php echo site_url('sdm/laporan_presensi_dokter/getPegawaiBySmf'); ?>",
					type: "post",
					dataType: 'json',
					data: $('#frmFilter').serializeObject(),
					success: function (response) {
						let $selectPegawai = $('#pegawai');

						$selectPegawai.empty();
						let paramsJsonToOpt = {
						keyValueDef: {
							id: 'kodePegawai',
							text: 'namaPegawai'
						},
						emptyFirstOption: true,
						firstOptionText: '--Semua Pegawai--'
						};

						$selectPegawai.html(jsonToOptions(response.data, null, paramsJsonToOpt));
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

			};

			let submitFilter = function () {
				showLoadingNotification();

				$tableInstance.clear().draw();
				$.ajax({
					url: '<?php echo site_url('sdm/laporan_presensi_dokter/loadData'); ?>',
					type: 'post',
					data: $('#frmFilter').serializeObject(),
					dataType: 'json',
				}).done(function (response) {

					if (response.status) {
						$tableInstance.rows.add(response.data).draw();

					} else {
						bootbox.alert(response.msg);
					}
				}).always(function () {
					hideLoadingNotification();
				});
			}

			let getDetailPresensi = function ($row) {
				let data = $tableInstance.row($row).data();
				showLoadingNotification();

				$tableDetailInstance.clear().draw();
				$.ajax({
					url: '<?php echo site_url('sdm/laporan_presensi_dokter/loadDetailPresensi'); ?>',
					type: 'post',
					data: data,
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

			let exportExcel = function () {
				let urldownload = "<?php echo site_url('sdm/laporan_presensi_dokter/exportExcel'); ?>";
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

			let exportDetailExcel = function () {
				let urldownload = "<?php echo site_url('sdm/laporan_presensi_dokter/exportDetailExcel'); ?>";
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

			return {
				dataTable: $tableInstance,
				getPegawaiBySmf: getPegawaiBySmf,
				getDetailPresensi: getDetailPresensi,
				submitFilter: submitFilter,
				exportExcel: exportExcel,
				exportDetailExcel: exportDetailExcel,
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

		$(document).on('click', '#btnExportExcel', function () {
			mLaporan.exportExcel();
		});

		$(document).on('click', '#btnExportDetailExcel', function () {
			mLaporan.exportDetailExcel();
		});

		$(document).on("change","#smf, #bulan, #tahun", function() {
			mLaporan.getPegawaiBySmf();

		});

		$(document).on("click",".btnDetail", function() {
			let $this = $(this);
			let $row = $this.closest('tr');
			mLaporan.getDetailPresensi($row);
			$('#detailPresensiModal').modal('show');

		});
	}); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<?php $this->load->view('sdm/view_general'); ?>