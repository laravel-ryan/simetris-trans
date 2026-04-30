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
	<span class="blinker right" style="padding-bottom: 5px;">SDM - LAPORAN PENDIDIKAN PEGAWAI</span>
</div>
<div class="row-fluid well">
	<form id="frmFilter" class="form-horizontal" onsubmit="return false;">
		<div class="span6">
			<div class="control-group">
				<label class="control-label" for="statusPegawai">Jenjang Pendidikan</label>
				<div class="controls">
					<?php dropdownRefPendidikan('id="selectRefPendidikan" name="refPendidikan"  style="width:160px;" required', TRUE); ?>
				</div>
			</div>
			<div class="control-group">
				<label class="control-label" for=""></label>
				<div class="controls">
					<button type="button" id="btnSubmitFilter" class="btn btn-primary"><i class="fa fa-lg fa-search"></i> Tampilkan</button>
					<button type="button" id="downloadAllFiles" class="btn btn-inverse"><i class="fa fa-lg fa-download"></i> Unduh File</button>
				</div>
			</div>
		</div>
	</form>
</div>
<div class="row-fluid well">
    <table id="tblLaporanDataPendidikan" class="table table-bordered"></table>
</div>

<script type="text/javascript">
	var mLaporan = null;

	$(document).ready(function () {
		mLaporan = (function () {
			var $tableInstance = null;
			var tblInitComplete = false;
			this.mainPathDownloadFile = '';
			// this.tipeLaporanDownloadFile = '';

			var initTable = function () {
				$tableInstance = $('#tblLaporanDataPendidikan').DataTable({
					scrollY: "460px",
					//scrollX: true,
					//scrollCollapse: true,
					paging: false,
					dom: 't',
					ajax: {
						url: '<?php echo site_url('sdm/laporan_data_pendidikan_pegawai/loadData'); ?>',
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
						{data: "NIP", title: "NIP", className: 'nowrap'},
						{data: "NO_IJAZAH", title: "NO. IJAZAH", className: 'nowrap'},
						// {data: "SATUAN_KERJA", title: "Satuan Kerja", className: 'nowrap'},
						{data: "JENJANG_PENDIDIKAN_TEXT", title: "Pendidikan", className: 'nowrap'},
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

			var submitFilter = function () {
				showLoadingNotification();
				$tableInstance.ajax.reload(function (response) {
					if (!response.status) {
					bootbox.alert(response.msg);
					}

					hideLoadingNotification();
				});
			};

			// execute
			initTable();


			return {
				dataTable: $tableInstance,
				submitFilter: submitFilter,
			};
		})();
	}); // end of document ready 

	$(document).ready(function () {
		// window init
		$(document).on('click', '#btnSubmitFilter', function () {
			mLaporan.submitFilter();
		});

		$(document).on('click', '#downloadAllFiles', function () {
			let data = mLaporan.dataTable.data().toArray();
			// console.log(data); return false;
			downloadSingleFile(data);
			
		});
		
		function downloadSingleFile(data, currentIdx) {
			if(typeof currentIdx === 'undefined') {
				currentIdx = 0;
				showLoadingNotification('Sedang memproses data. Mohon tunggu.. ');
				$('div#loading span#loading-notif').after('<span id="percentInfo" class="label label-important">0%</span>');
			}

			let currentNumData = currentIdx+1;
			let dataLength = data.length;
			let form = $('#frmFilter').serializeObject();
			let params = {};

			params = $.extend(form, {idTrans: data[currentIdx].TR_ID});

			if(typeof data.mainPath !== 'undefined') {
				params = $.extend(form, {mainPath: data.mainPath});
			}

			$.ajax({
				url: "<?php echo site_url('sdm/laporan_data_pendidikan_pegawai/downloadSingleFile'); ?>",
				type: 'post',
				dataType: 'json',
				data: params,
				beforeSend: function () {
					showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
				},
				success: function(response) {
					let mainPath = response.mainPath;

					// set mainPath to data
					data.mainPath = mainPath;
					
					if(currentIdx < (dataLength-1)) {
						downloadSingleFile(data, currentIdx+1);
					} else {
						mLaporan.mainPathDownloadFile = response.mainPath;
						// mLaporan.tipeLaporanDownloadFile = response.tipeLaporan;
						
						getZipFiles();
						hideLoadingNotification();
						$('#percentInfo').remove();
					}
				},
				error: function (jqXHR) {
					bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");

					hideLoadingNotification();
					$('#percentInfo').remove();
				},
				complete: function (jqXHR) {
					let percent = Math.round((currentNumData/dataLength) * 100);
					$('#percentInfo').text(percent + "% (" + currentNumData + ' dari ' + dataLength + ')');

					mLaporan.mainPathDownloadFile = '';
					// mLaporan.tipeLaporanDownloadFile = '';
				}
			});
		}

		function getZipFiles() {
			var urldownload = "<?php echo site_url('sdm/laporan_data_pendidikan_pegawai/getZipStrSipDokter') ?>";

			let form = $('#frmFilter').serializeObject();
			let params = {};
			
			params = $.extend(form, {
				mainPath:mLaporan.mainPathDownloadFile,
				// tipeLaporan:mLaporan.tipeLaporanDownloadFile,

			});

			$.fileDownload(urldownload, {
				preparingMessageHtml: "<br/><br/><p class='text-info text-center'>Sistem sedang memproses download data,<br/><br/>Silakan tunggu sejenak...</p>",
				failMessageHtml: "<br/><br/><p class='text-info text-center'>Terjadi kesalahan saat download data, silahkan hubungi administrator IT.</p>",
				httpMethod: "POST",
				// data:  $('#frmFilter').serializeObject(),
				data: params,
			});
			
			return false;
		}
	}); // end of document ready

	
</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<?php $this->load->view('sdm/view_general'); ?>