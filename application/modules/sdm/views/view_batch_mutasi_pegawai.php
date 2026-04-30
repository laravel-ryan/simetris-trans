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
	.form-horizontal .control-label {
		width: 80px;
	}
	.form-horizontal .controls {
		margin-left: 100px;
	}
	label.no-margin-bottom {
		margin-bottom: 0px;
	}
	table.dataTable tbody td.cell-no-padding {
		padding-top: 0px;
		padding-right: 0px;
		padding-bottom: 0px;
		padding-left: 0px;
	}
	h4.form-caption {
		margin: 5px 0px;
	}
	.twin-height {
		height: 90px;
	}
	.table-hover {
		cursor: pointer;
	}
</style>
<div class="row-fluid">
    <span class="blinker right" style="padding-bottom: 5px;">SDM - BATCH MUTASI PEGAWAI</span>
</div>
<div class="row-fluid">
	<div class="span6 well">
	<h4 class="form-caption">SATUAN KERJA ASAL</h4>
		<form id="frmFilter" class="form-horizontal" onsubmit="return false;">
			<div class="span12 twin-height">
				<div class="control-group">
					<label class="control-label" for="satkerCariDataPegawai">Satuan Kerja</label>
					<div class="controls">
						<?php showDropdownSatkerByUserPrivilege('name="satkerCariDataPegawai" id="satkerCariDataPegawai"'); ?>
						<button type="button" id="btnSubmitFilter" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Tampilkan</button>
					</div>
				</div>
			</div>
		</form>
    	<table id="tblSatkerAsal" class="table table-bordered table-hover" style="width: 100%;">
			<thead>
				<tr>
					<th><label class=""><input type="checkbox" id="chkSelectAll" style="margin-bottom: 1px;" disabled></label></th>
					<th>No.</th>
					<th>Satuan Kerja</th>
					<th>Handkey</th>
					<th>Nama</th>
					<th><?=strtoupper(LABEL_NIP)?></th>
				</tr>
			</thead>
		</table>
		<div class="row-fluid" style="margin-top: 15px;">
			<button type="button" id="btnTmpMutasi" class="btn btn-primary span12"><i class="fa fa-lg fa-angle-double-right"></i> Masukkan ke Daftar Mutasi</button>
		</div>
	</div>
	<div class="span6 well">
	<h4 class="form-caption">SATUAN KERJA TUJUAN</h4>
		<form id="frmMutasi" class="form-horizontal" onsubmit="return false;">
			<div class="span12 twin-height">
				<div class="control-group">
					<label class="control-label" for="satuanKerjaTujuan">Satuan Kerja</label>
					<div class="controls">
						<?php showDropdownSatkerByUserPrivilege('name="satuanKerjaTujuan" id="satuanKerjaTujuan" required'); ?>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label" for="noSk">NoSk</label>
					<div class="controls">
						<input type="text" name="noSk" id="noSk" class="input-medium" required>
					</div>
					<label class="control-label" for="tanggalMutasi">TMT</label>
					<div class="controls">
						<div id="dateTanggalMutasi" class="input-append date">
							<input class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalMutasi" id="tanggalMutasi" data-placement="bottom" required>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>					
					</div>					
				</div>
				<!-- <div class="control-group"> -->
					<!-- <label class="control-label" for="tanggalMutasi">TMT</label>
					<div class="controls">
						<div id="dateTanggalMutasi" class="input-append date">
							<input class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tanggalMutasi" id="tanggalMutasi" data-placement="bottom" required>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>					
					</div> -->
				<!-- </div> -->
				<div class="control-group">
					<label class="control-label" for="alasanMutasi">Alasan Pindah</label>
					<div class="controls">
						<input type="text" name="alasanMutasi" id="alasanMutasi" required>
					</div>
				</div>
			</div>
		</form>	
    	<table id="tblSatkerTujuan" class="table table-bordered" style="width: 100%;">
			<thead>
				<tr>
					<th><button type="button" id="btnRemoveAllPegawaiMutasi" class="btn btn-danger" disabled><i class="fa fa-lg fa-trash"></i></button></th>
					<th>No.</th>
					<th>Satuan Kerja</th>
					<th>Handkey</th>
					<th>Nama</th>
					<th><?=strtoupper(LABEL_NIP)?></th>
				</tr>
			</thead>
		</table>
		<div class="row-fluid" style="margin-top: 15px;">
			<button type="button" id="btnSubmitMutasi" class="btn btn-success span12"><i class="fa fa-lg fa-save"></i> Simpan</button>
		</div>		
	</div>
</div>

<script type="text/javascript">
    let mBatch = null;

    $(document).ready(function () {
		mBatch = (function () {
			let $tblSatkerAsal = null;
			let $tblSatkerTujuan = null;
			let initCompleteTblSatkerAsal = false;
			let initCompleteTblSatkerTujuan = false;

			let initTable = function () {
				$tblSatkerAsal = $('#tblSatkerAsal').DataTable({
					scrollY: "460px",
					scrollX: true,
					order: [[ 1, 'asc' ]],
					// scrollCollapse: true,
					paging: false,
					dom: 't',
					ajax: {
						url: '<?php echo site_url('sdm/batch_mutasi_pegawai/listPegawaiAktif'); ?>',
						type: 'post',
						data: function (data, settings) {
							// to prevent to be executed on document ready
							if (initCompleteTblSatkerAsal) {
							let frm = $('#frmFilter').serializeObject()
								, result = $.extend({}, frm, data, {radCariDataPegawai: 'satker'});
							;
							return result;
							}
						}
					},
					columns: [
						{
							data: null,
							className: 'dt-center nowrap cell-no-padding',
							render: function (data, type, full, meta) {
								return '<label class="no-margin-bottom"><input type="checkbox" class="chkSelect"></label>';
							},
							orderable: false
						},
						{data: null, className: 'nowrap'},
						{data: "satuan_kerja", className: 'nowrap'},
						{data: "handkey", className: 'nowrap'},
						{data: "nama", className: 'nowrap'},
						{data: "nip", className: 'nowrap'},
					],
					rowCallback: function (row, data, index) {
							let no = index + 1;
							$(row).find('td:eq(1)').html(no);
					},
					initComplete: function (settings, json) {
						initCompleteTblSatkerAsal = true;
					}
				}); // end of DataTable
			};

			let initTableMutasi = function () {
				$tblSatkerTujuan = $('#tblSatkerTujuan').DataTable({
					scrollY: "460px",
					scrollX: true,
					order: [[ 1, 'asc' ]],
					// scrollCollapse: true,
					paging: false,
					dom: 't',
					columns: [
						{
							data: null,
							className: 'dt-center nowrap cell-no-padding',
							render: function (data, type, full, meta) {
								return '<button type="button" class="btn btn-danger btnRemovePegawaiMutasi"><i class="fa fa-lg fa-trash"></i></button>';
							},
							orderable: false
						},
						{data: null, className: 'nowrap'},
						{data: "satuan_kerja", className: 'nowrap'},
						{data: "handkey", className: 'nowrap'},
						{data: "nama", className: 'nowrap'},
						{data: "nip", className: 'nowrap'},
					],
					rowCallback: function (row, data, index) {
							let no = index + 1;
							$(row).find('td:eq(1)').html(no);
					},
					initComplete: function (settings, json) {
						initCompleteTblSatkerTujuan = true;
					}
				}); // end of DataTable
			};

			let submitFilter = function () {
				showLoadingNotification();
				$tblSatkerAsal.ajax.reload(function (response) {
					$('#chkSelectAll').prop({
						checked: false,
						disabled: true,
					});

					if (!response.status) {
						bootbox.alert(response.msg);
					} else {
						$('#chkSelectAll').prop('disabled', false);
					}

					hideLoadingNotification();
				});
			};

			let confirmTmpMutasi = function() {
				let $checked = $('.chkSelect:checked', '#tblSatkerAsal');
				let arrData = [];
				let $this = $(this);

				if ($checked.length > 0) {
					$checked.each(function (i, val) {
						let $currentTr = $(val).closest('tr');
						let currentDtRowId = $currentTr.prop('id');
						let exist = false;

						$tblSatkerTujuan.data().each(function (r, subVal) {
							if (r.DT_RowId == currentDtRowId) {
								exist = true;
								return;
							}
						});

						// check if DT_RowId is not exist in tblSatkerTujuan
						if (!exist) {
						// store selected data into array
							arrData.push($tblSatkerAsal.row($currentTr).data());
						}

						// remove selected data from view
						$tblSatkerAsal.row($currentTr).remove();
					});

					$tblSatkerTujuan.rows.add(arrData).draw();
					$tblSatkerAsal.draw();
					$('#btnRemoveAllPegawaiMutasi').prop('disabled', false);

				} else {
					bootbox.alert('Tidak ada pegawai yang dipilih.');
				}

				$('#chkSelectAll').prop('checked', false);
			};

			let simpanMutasi = function() {
				let pegawai = $tblSatkerTujuan.data().toArray();
				let data = $.extend({}, $('#frmMutasi').serializeObject(), {pegawai: pegawai});
				if(!$('#frmMutasi').valid()) {
					bootbox.alert("Mohon lengkapi isian untuk melanjutkan proses simpan.");
					return false;
				}

				$.ajax({
					url: "<?php echo site_url('sdm/batch_mutasi_pegawai/simpan'); ?>",
					type: "post",
					dataType: 'json',
					data: data,
					success: function (response) {
						if(response.status) {
							clearFields('frmMutasi');
							$('#satuanKerjaTujuan').select2('val', '');
							$('#btnRemoveAllPegawaiMutasi').prop('disabled', true);
							$('.date-masked').val(getServerDate());
							$tblSatkerTujuan.clear().draw();
						}

						bootbox.alert(response.msg);
					},
					error: function (jqXHR) {
						console.log('status: ' + jqXHR.statusText);
					},
					beforeSend: function () {
						showLoadingNotification("Sedang memproses data mutasi pegawai. Mohon tunggu...");
					},
					complete: function () {
						hideLoadingNotification();
					}
				});
			};

			// execute
			initTable();
			initTableMutasi();
			$('.date-masked').inputmask('dd-mm-yyyy');
			$('#satkerCariDataPegawai, #satuanKerjaTujuan').select2({
				width: '350px'
			});

			return {
				dataTable: $tblSatkerAsal,
				dataTableTujuan: $tblSatkerTujuan,
				submitFilter: submitFilter,
				confirmTmpMutasi: confirmTmpMutasi,
				simpanMutasi: simpanMutasi
			};
		})();
    }); // end of document ready 

    $(document).ready(function () {
		// window init
		$('.date-masked').val(getServerDate());
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});

		$(document).on('click', '#btnSubmitFilter', function () {
			mBatch.submitFilter();
		});

		$(document).on('click', '#btnexportExcel', function () {
			mBatch.exportExcel();
		});

		$(document).on('change', '#chkSelectAll', function() {
			let $this = $(this);
			let isChecked = $this.is(':checked');

			$(document).find('#tblSatkerAsal input:checkbox:enabled.chkSelect').each(function(i, elm) {
				$(elm).prop('checked', isChecked);
			});
		});

		$(document).on('change', '#tblSatkerAsal .chkSelect:enabled', function() {
			let tmpStatus = null;
			$('.chkSelect:enabled').each(function(i, elm) {
				tmpStatus = $(elm).is(':checked');

				if(!tmpStatus) {
					return false;
				}
			});

			if(typeof tmpStatus !== 'null') {
				$('#chkSelectAll').prop('checked', tmpStatus);
			} else {
				$('#chkSelectAll').prop('checked', false);
			}
		});

		$(document).on('click', '#btnTmpMutasi', function () {
			mBatch.confirmTmpMutasi();
		});

		$(document).on('click', '#btnSubmitMutasi', function () {
			mBatch.simpanMutasi();
		});

		$(document).on('click', '#btnRemoveAllPegawaiMutasi', function () {
			bootbox.confirm("Apakah Anda yakin akan menghapus semua pegawai dari daftar mutasi?", function(confirm) {
				if(confirm) {
					mBatch.dataTableTujuan.clear().draw();
					$('#btnRemoveAllPegawaiMutasi').prop('disabled', true);
				}
			});
		});

		$(document).on('click', '.btnRemovePegawaiMutasi', function () {
			let $currentRow = $(this).closest('tr');

			if($currentRow) {
				let selectedRowData = mBatch.dataTableTujuan.row($currentRow);

				bootbox.confirm("Apakah Anda yakin akan menghapus " + selectedRowData.nama + " dari daftar mutasi?", function(confirm) {
					if(confirm) {
						mBatch.dataTableTujuan.row($currentRow).remove().draw();

						let data = mBatch.dataTableTujuan.data();
						if(data.toArray().length > 0) {
							$('#btnRemoveAllPegawaiMutasi').prop('disabled', false);
						} else {
							$('#btnRemoveAllPegawaiMutasi').prop('disabled', true);
						}
					}
				});
			}
		});

		$(document).on('click', '#tblSatkerAsal tbody tr td:not(:first-child)', function() {
			let $currentTr = $(this).closest('tr');
			let $currentCbState = $currentTr.find('td:eq(0) input[type="checkbox"]').is(':checked');
			$currentTr.find('td:eq(0) input[type="checkbox"]').prop('checked', !$currentCbState);
			$('#tblSatkerAsal .chkSelect:enabled').trigger('change');
		});


    }); // end of document ready
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/bootstrap-multiselect.js"></script>
<?php $this->load->view('sdm/view_general'); ?>