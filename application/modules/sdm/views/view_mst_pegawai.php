<style>
	.tanggal_cari{
		width:60px;
	}
	.modal-extra-width{
		left: 30%;
		width: 80%;
	}
	td > label{
		display: inline;
	}
	.table thead th {
		text-align: center;
		vertical-align: middle;
	}

	.sectionPad {
		padding-bottom: 10px;
	}

	table.fixedCol td:first-child {
		width: 140px;
		text-align: right;
		padding-right: 10px;
	}
	.uppercase {
		text-transform: uppercase;
	}
	body {
		padding-bottom: 10px;
	}
	img#imgFoto {
		outline: 3px solid white;
		outline-offset: -4px;
	}
</style>
<link rel="stylesheet" href="<?php echo base_url('assets/css/croppie.css'); ?>">
<!--BEGIN NOTIFIKASI MODAL-->
<div id="notifikasi" class="alert hide">
	<button type="button" class="close" data-dismiss="alert">&times;</button>
	<h4><p id="notifJudul"></p></h4>
	<p id="notifTeks"></p>
</div>
<!--END OF NOTIFIKASI MODAL-->

<!--BEGIN LOADING MODAL-->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Menyimpan</span>
	</div>
</div>
<!--END OF LOADING MODAL-->

<form id="frmMstPegawai">
	<!--<div class="row-fluid">-->
	<div class="btn-group">
		<button class="btn btn-primary" type="button" id="btnTambah"><i class="fa fa-lg fa-plus"></i> Tambah Baru</button>
		<button class="btn btn-info" type="button" id="btnCari" data-toggle="modal"><i class="fa fa-lg fa-search"></i> Cari</button>
		<!--<button class="btn btn-inverse" type="button" id="btnCetak"><i class="fa fa-lg fa-print"></i> Cetak</button>-->
		<button class="btn" type="button" id="btnView"><i class="fa fa-lg fa-folder-open"></i> Daftar Pegawai</button>
	</div>

	<span class="blinker right">SDM - MASTER PEGAWAI</span>

	<input type="hidden" id="requestedPage" value="view">

	<!--FORM -->
	<div id="formPage" style="display: none;">
		<!--action control-->
		<input type="hidden" id="inputAksi" name="aksi" value="create">
		<input type="hidden" id="inputKodePegawai" name="kodePegawai">

		<div class="row-fluid" style="margin-bottom: 20px;">
			<div class="row span6">
				<?php $this->load->view('view_group_foto'); ?>
				<div class="well sectionPad">
					<?php $this->load->view('view_group_data_kepegawaian'); ?>
				</div>
				<div id="dataPribadiSection" class="well">
					<h4>Data Pribadi</h4>
					<?php $this->load->view('view_group_data_pribadi'); ?>
				</div>
			</div>

			<div class="row-fluid span6">
				<div id="dataAlamatSection" class="well" style="height: 406px;">
					<h4>Data Alamat</h4>
					<?php $this->load->view('view_group_data_alamat'); ?>
				</div>
				<div id="dataFisikSection" class="well">
					<h4>Data Fisik</h4>
					<?php $this->load->view('view_group_data_fisik'); ?>
				</div>
				<div class="well" style="text-align: center;">
					<div class="btn-group">
						<button class="btn btn-success" type="button" id="btnSimpan"><i class="icon-download-alt"></i> Simpan</button>
						<button class="btn btn-danger" type="button" id="btnBatal"><i class="icon-remove"></i> Batal</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</form>
<!--END OF FORM-->

<!--VIEW LIST PEGAWAI-->
<div id="viewPage" class="well" style="margin-top: -10px;">
	<div class="row-fluid form-inline">
		<label for="filterStatusKepegawaian">Status Kepegawaian</label>
		<?php dropdownStatusPegawai('id="filterStatusKepegawaian" name="filterStatusKepegawaian"'); ?>
		<button id="btnSubmitFilter" class="btn btn-success"><i class="icon-check"></i> Tampilkan</button>
	</div>
	<br/>
	<div id="htContent"></div>
	<div id="infoTblPegawaiSearchRes">
		<span class="label" style="margin-top: 18px; background-color: #3a87ad">*) Klik ganda untuk memilih pegawai</span>
	</div>
</div>
<!--END OF VIEW LIST PEGAWAI-->

<div id="mdlCariDataPegawai" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlCariDataPegawaiLabel" aria-hidden="true" data-keyboard="false">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlCariDataPegawaiLabel">Cari Pegawai</h3>
	</div>
	<div class="modal-body">
		<table>
			<tr>
				<td style="width: 20px;">
					<input type="radio" id="radNipCariDataPegawai" name="radCariDataPegawai" value="nip">
				</td>
				<td style="width: 100px;"><label for="radNipCariDataPegawai"><?=strtoupper(LABEL_NIP)?></label></td>
				<td>
					<input type="text" id="inputNipCariDataPegawai" name="nipCariDataPegawai">
				</td>
			</tr>
			<tr>
				<td>
					<input type="radio" id="radNamaCariDataPegawai" name="radCariDataPegawai" value="nama" checked>
				</td>
				<td><label for="radNamaCariDataPegawai">Nama</label></td>
				<td>
					<input type="text" id="inputNamaCariDataPegawai" name="namaCariDataPegawai">
				</td>
			</tr>
			<tr>
				<td>
					<input type="radio" id="radHandkeyCariDataPegawai" name="radCariDataPegawai" value="handKey">
				</td>
				<td><label for="radHandkeyCariDataPegawai">Pin Handkey</label></td>
				<td>
					<input type="text" id="inputHandkeyCariDataPegawai" name="handkeyCariDataPegawai">
				</td>
			</tr>
		</table> 
	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
		<button id="btnShowCariDataPegawai" class="btn btn-success">Cari</button>
	</div>
</div> <!--END OF MODAL-->

<!-- MODAL PRATINJAU TANDA TANGAN -->
<div id="mdlPreviewParaf" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlPreviewParafLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
	<div class="modal-header">
		<h3 id="mdlPreviewParafLabel"><i>Upload</i> Tanda Tangan</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid well" style="text-align: center;">
			<div id="divCropParaf"></div>
		</div>
	</div>
	<div class="modal-footer">
		<button id="btnCropParafOk" class="btn btn-success" data-dismiss="modal" aria-hidden="true">OK</button>
		<button id="btnCropParafBatal" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
	</div>
</div> 
<!-- END OF MODAL -->

<script type="text/javascript" src="<?php echo base_url('assets/js/croppie.js'); ?>"></script>
<script type="text/javascript">
	$(document).ready(function () {
		/***************************************************************************
		 * GLOBAL VAR
		 ***************************************************************************/
		var $requestedPage = $('#requestedPage'),
				$htContent = $('#htContent'),
				$htInstance = $htContent.handsontable('getInstance'),
				$filterStatusKepegawaian = $('#filterStatusKepegawaian')
				;

		initTable();
		/***************************************************************************
		 * ACTION BUTTONS
		 ***************************************************************************/
		$('#statusAktif').on('click', function (event) {

			//$("#statusAktif").removeClass('').addClass('btn-success active').attr('class-toggle', 'btn');
			//$("#statusNonAktif").removeClass('btn-danger active').addClass('btn').attr('class-toggle', 'btn-danger');
			$('#hiddenIsAktif').val('1');
		});

		$('#statusNonAktif').on('click', function (event) {
			//$("#statusAktif").removeClass('btn-success active').addClass('btn').attr('class-toggle', 'btn-success');
			//$("#statusNonAktif").removeClass('').addClass('btn-danger active').attr('class-toggle', 'btn');
			$('#hiddenIsAktif').val('0');
		});
		$(document).on('click', '#btnTambah', function () {
			$requestedPage.val('create');
			clearForm('frmMstPegawai', 'input[type="hidden"], input[type="radio"], #inputPetugas');
			$('#filePemberkasan').val('');
			$('#imgParaf').prop('src', '');
			$('#hiddenBase64ImageDataParaf').val('');
			
			enableForm('frmMstPegawai');
			$('#lihatPemberkasan').data('lihatPemberkasan', '');
			$('#lihatPemberkasan').on('click', function (event) {
				event.preventDefault();
				kodePegawaiPemberkasan = $(this).data('lihatPemberkasan');
				window.open('<?php echo site_url('sdm/mst_pegawai/previewFilePemberkasan'); ?>?kodePegawai=' + kodePegawaiPemberkasan , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			});
			$('#statusAktif').click();
			$('#selectNegara').val('62');

			var $selectSmfPegawai = $('#selectSmfPegawai');
			$selectSmfPegawai.prop('disabled', true);
			var $selectSubSmfPegawai = $('#selectSubSmfPegawai');
			$selectSubSmfPegawai.empty();
			$selectSubSmfPegawai.prop('disabled', true);

			$('#viewPage').hide();
			$('#formPage').show();

			$('#statusAktif').click();
			$('#inputAksi').val('create');
			$('#inputKodePegawai').val('');
			$('#btnSimpan').prop('disabled', false);
			$('#btnBatal').prop('disabled', false);
			refreshFoto('');
		});

		$(document).on('click', '#btnView', function () {
			$requestedPage.val('view');
			$('#viewPage').show();
			$('#formPage').hide();
		});

		$(document).on('click', '#btnSimpan', function () {
			$frmMstPegawai = $('#frmMstPegawai');
			if ($frmMstPegawai.valid()) {
				var form = $frmMstPegawai[0];
				var data = new FormData(form);


				$.ajax({
					url: '<?php echo site_url('sdm/mst_pegawai/save') ?>',
					type: 'post',
					dataType: 'json',
					enctype: 'multipart/form-data',
					processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
					contentType: false,
					cache: false,
					data: data,
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang menyimpan data..');
					},
					success: function (response) {

						if (response.save == "1") {
							bootbox.alert(response.msg, function (event) {

								disableForm('frmMstPegawai');
								$('#btnSimpan').prop('disabled', true);
								$('#btnBatal').prop('disabled', true);
							});
						} else {
							bootbox.alert(response.msg);
						}
						refreshFoto(response.kodePegawai);
						$('#infoKodePegawai').val(response.kodePegawai);
					},
					error: function (xhr) {
						bootbox.alert('Data pegawai belum berhasil disimpan.');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
		});

		function refreshFoto(kodePegawai) {
			$('#imgFoto').prop('src', '');
			setTimeout(function () {
				$('#imgFoto').prop('src', '<?php echo site_url("sdm/ubah_data_pegawai/loadFotoPegawaiByKodePegawai") ?>/' + kodePegawai + '?r=' + Math.random());
				$('#imgParaf').prop('src', '<?php echo site_url("sdm/ubah_data_pegawai/loadParafByKodePegawai") ?>/' + kodePegawai + '?r=' + Math.random());
			}, 500);
			$('#imgFotoPreview').hide();
		}

		$('#btnBatal').on('click', function (event) {
			clearForm('frmMstPegawai', 'input[type="hidden"], input[type="radio"], #inputPetugas');
			$('#imgParaf').prop('src', '');
			$('#hiddenBase64ImageDataParaf').val('');
			
			resetValidationForm('frmMstPegawai');
			disableForm('frmMstPegawai');

			$('#inputStatusMeninggalFalse').prop('checked', true);

			$('#statusAktif').click();
			$('#inputAksi').val('create');
			$('#inputKodePegawai').val('');
			$('#btnSimpan').prop('disabled', true);
			$('#btnBatal').prop('disabled', true);
		});

		$('#btnSubmitFilter').on('click', function (event) {
			$.ajax({
				url: '<?php echo site_url('sdm/mst_pegawai/loadDataPegawai') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					filterStatusKepegawaian: $filterStatusKepegawaian.val()
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang meminta data dari server. Mohon tunggu.');
				},
				success: function (response) {
					$htInstance.loadData(response.dataPegawai);
				},
				error: function (jqXHR) {
					console.log(jqXHR.statusText);
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});

		$('#btnShowCariDataPegawai').on('click', function (event) {
			$('#btnView').click();
			$.ajax({
				url: '<?php echo site_url('sdm/mst_pegawai/searchDataPegawai') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					filter: $('[name="radCariDataPegawai"]:checked').val(),
					nip: $('#inputNipCariDataPegawai').val(),
					nama: $('#inputNamaCariDataPegawai').val(),
					handKey: $('#inputHandkeyCariDataPegawai').val()
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang meminta data dari server. Mohon tunggu.');
				},
				success: function (response) {
					$htInstance.loadData(response.dataPegawai);
					$('#mdlCariDataPegawai').modal('hide');
				},
				error: function (jqXHR) {
					console.log(jqXHR.statusText);
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});

		$('#btnCari').on('click', function (event) {
			$('#mdlCariDataPegawai').modal('show');
		});

		$('#mdlCariDataPegawai').on('shown', function (event) {
			$('#inputNamaCariDataPegawai').focus();
		});

		$('#mdlCariDataPegawai').on('hidden', function (event) {
			clearForm('mdlCariDataPegawai', 'input[type="radio"]');
			$('#radNamaCariDataPegawai').prop('checked', true);
		});

		$('#inputNipCariDataPegawai').on('focus', function () {
			$('#radNipCariDataPegawai').prop('checked', true);
		});

		$('#inputNamaCariDataPegawai').on('focus', function () {
			$('#radNamaCariDataPegawai').prop('checked', true);
		});

		$('#inputHandkeyCariDataPegawai').on('focus', function () {
			$('#radHandkeyCariDataPegawai').prop('checked', true);
		});

		/***************************************************************************
		 * ACTIONS ON KEYDOWN
		 ***************************************************************************/
		$('#inputNipCariDataPegawai, #inputNamaCariDataPegawai, #inputHandkeyCariDataPegawai').on('keydown', function (event) {
			if (event.keyCode == 13) {
				$('#btnShowCariDataPegawai').click();
			}
		});

		/***************************************************************************
		 * FUNCTIONS
		 ***************************************************************************/
		function showLoadingNotification(msg) {
			if (msg == '' || msg == undefined) {
				msg = 'Loading...';
			}

			$('#loading-notif').text(msg);
			$('#loading').modal('show');
		}

		function hideLoadingNotification() {
			$('#loading').modal('hide');
		}

		function setNotification(type, msg) {
			if (type == 'success') {
				$('#notifikasi').removeClass('alert-error alert-info').addClass('alert-success').fadeIn('500');
				$('p#notifTeks').text(msg);

			} else if (type == 'error') {
				$('#notifikasi').removeClass('alert-success alert-info').addClass('alert-error').fadeIn('500');
				$('p#notifTeks').text(msg);

			} else {
				$('#notifikasi').removeClass('alert-success alert-error').addClass('alert-info').fadeIn('500');
				$('p#notifTeks').text(msg);
			}

			$('p#notifJudul').text('Informasi');
			$('#loading').modal('hide');
			window.setTimeout("$('#notifikasi').fadeOut('500')", 3000);
		}

		/***********************************************************************
		 * DATA ALAMAT PEGAWAI
		 ***********************************************************************/
		function setRegion(propKode, kabKode, kecKode, kelKode) {
			$('#selectPropinsi').val(propKode);
			$.ajax({
				url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadKabupaten') ?>",
				type: 'post',
				data: {key: propKode},
				success: function (html) {
					$kabupaten = $("#selectKabupaten");
					$kabupaten.empty();
					$kabupaten.html(html);
					$kabupaten.val(kabKode);

					$.ajax({
						url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadKecamatan') ?>",
						type: 'post',
						data: {key: kabKode},
						success: function (html) {
							$kecamatan = $("#selectKecamatan");
							$kecamatan.empty();
							$kecamatan.html(html);
							$kecamatan.val(kecKode);

							$.ajax({
								url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadKelurahan') ?>",
								type: 'post',
								data: {key: kecKode},
								success: function (html) {
									$kelurahan = $("#selectKelurahan");
									$kelurahan.empty();
									$kelurahan.html(html);
									$kelurahan.val(kelKode);
								} // end of ajax success loadKelurahan
							});
						} // end of ajax success loadKecamatan
					});
				}
			});
		}

		$(document).on('change', '#selectPropinsi', function () {
			$propinsi = $(this);
			propKode = $propinsi.val();

			$.ajax({
				url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadKabupaten') ?>",
				type: 'post',
				data: {key: propKode},
				success: function (html) {
					$kabupaten = $("#selectKabupaten");
					$kabupaten.empty();
					$kabupaten.html(html);

					kabupatenKode = $kabupaten.val();

					$.ajax({
						url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadKecamatan') ?>",
						type: 'post',
						data: {key: kabupatenKode},
						success: function (html) {
							$kecamatan = $("#selectKecamatan");
							$kecamatan.empty();
							$kecamatan.html(html);

							kecamatanKode = $kecamatan.val();

							$.ajax({
								url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadKelurahan') ?>",
								type: 'post',
								data: {key: kecamatanKode},
								success: function (html) {
									$kelurahan = $("#selectKelurahan");
									$kelurahan.empty();
									$kelurahan.html(html);
								} // end of ajax success loadKelurahan
							});
						} // end of ajax success loadKecamatan
					});
				} //end of ajax success loadKabupaten
			});
		});

		$(document).on('change', '#selectKabupaten', function () {
			$kabupaten = $(this);
			kabupatenKode = $kabupaten.val();

			kabupatenKode = $kabupaten.val();

			$.ajax({
				url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadKecamatan') ?>",
				type: 'post',
				data: {key: kabupatenKode},
				success: function (html) {
					$kecamatan = $("#selectKecamatan");
					$kecamatan.empty();
					$kecamatan.html(html);

					kecamatanKode = $kecamatan.val();

					$.ajax({
						url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadKelurahan') ?>",
						type: 'post',
						data: {key: kecamatanKode},
						success: function (html) {
							$kelurahan = $("#selectKelurahan");
							$kelurahan.empty();
							$kelurahan.html(html);
						} // end of ajax success loadKelurahan
					});
				} // end of ajax success loadKecamatan
			});
		});

		$(document).on('change', '#selectKecamatan', function () {
			$kecamatan = $(this);
			kecamatanKode = $kecamatan.val();

			kecamatanKode = $kecamatan.val();

			$.ajax({
				url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadKelurahan') ?>",
				type: 'post',
				data: {key: kecamatanKode},
				success: function (html) {
					$kelurahan = $("#selectKelurahan");
					$kelurahan.empty();
					$kelurahan.html(html);
				} // end of ajax success loadKelurahan
			});
		});

		/***********************************************************************
		 * FORM HELPER
		 ************************************************************************/
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			endDate: currentDate(getServerDate()),
			autoclose: true
		});

		function currentDate(strDate) {
			splitDate = strDate.split('-');
			d = splitDate[0];
			m = splitDate[1];
			y = splitDate[2];

			dNumber = parseInt(d);
			mNumber = parseInt(m) - 1;


			return new Date(y, mNumber, dNumber, 23, 59, 59);
		}

		$('.date-masked').inputmask('d-m-y', {
			"oncomplete": function () {
				tgl = $("#inputTanggalLahir").val();
				age = calcAge(tgl);
				$('#inputUmur').val(age);

			}
		});

		$('#dateTanggalLahir').on('changeDate', function () {
			tanggalLahir = $('#inputTanggalLahir').val();

			if (passToday(tanggalLahir)) {
				bootbox.alert('Tanggal tidak boleh lewat hari ini');
				return false;
			} else {
				tgl = $("#inputTanggalLahir").val();
				age = calcAge(tgl);
				$('#inputUmur').val(age);
			}
		});

		function passToday(tgl) {
			tglArr = tgl.split("-");
			tglInput = tglArr[2] + tglArr[1] + tglArr[0];
			today = new Date();
			date = today.getDate();
			if (date < 10)
				date = '0' + date.toString();
			month = today.getMonth() + 1;
			if (month < 10)
				month = '0' + month.toString();
			curDate = today.getFullYear() + month.toString() + date.toString();

			return(tglInput > curDate);
		}

		// SEPARATOR MENGGUNAKAN DASH (-)
		function calcAge(birthdate)
		{
			if (birthdate) {
				var senddate = getServerDate(); // in   "dd-mm-yyyy" format
				var x = birthdate.split("-");
				var y = senddate.split("-");
				var bdays = x[0];
				var bmonths = x[1];
				var byear = x[2];

				var sdays = y[0];
				var smonths = y[1];
				var syear = y[2];

				if (sdays < bdays)
				{
					sdays = parseInt(sdays) + 30;
					smonths = parseInt(smonths) - 1;
					var fdays = sdays - bdays;
				} else {
					var fdays = sdays - bdays;
				}

				if (smonths < bmonths)
				{
					smonths = parseInt(smonths) + 12;
					syear = syear - 1;
					var fmonths = smonths - bmonths;
				} else
				{
					var fmonths = smonths - bmonths;
				}

				var fyear = syear - byear;
				var age = fyear + ' th ' + fmonths + ' bl ' + fdays + ' hari';
				return age;
			}
		}


		//FUNGSI ENTER INPUT
		$(document).on("keydown", "input,select,textarea", function (event) {
			if (event.keyCode == 13) {
				var formInput = $(document).find('input,select,textarea');
				var idx = formInput.index(this);
				if (idx > -1 && (idx + 1 < formInput.length)) {
					var nextInput = formInput[idx + 1];
					while ((nextInput.disabled || nextInput.type == "hidden") && (idx + 1 < formInput.length)) {
						idx++;
						nextInput = formInput[idx + 1];
					}
					nextInput.focus();
				}
				return false;
			}
		});

		function enableForm(container) {
			$('#' + container).find('input, select, textarea').each(function (i, val) {
				$(this).prop('disabled', false);
			});
		}

		function disableForm(container) {
			$('#' + container).find('input, select, textarea').each(function (i, val) {
				$(this).prop('disabled', true);
			});
		}

		function clearForm(container, notSelector) {
			$('#' + container).find('input:text, select, textarea').not(notSelector).each(function (i, val) {
				$this = $(this);
				if ($this.prop('tagName').toLowerCase() == 'select') {
					$this.val($(this).find('option').eq(0).val());
				} else if ($this.prop('tagName').toLowerCase() == 'input' || $this.prop('tagName').toLowerCase() == 'textarea') {
					$this.val('');
				}
			});
		}

		function resetValidationForm(containerId, notId) {
			$("div[class*=popover]", '#' + containerId).not('.popover-inner, .popover-content').each(function () {
				$(this).hide();
			});
			strNotId = '';
			if (notId != undefined) {
				strNotId = strNotId + notId;
			}
			$('input,select,textarea', '#' + containerId).not('.select2-input, [id^=s2id_]' + strNotId).each(function () {
				$(this).removeClass('error');
				//                divError = $(this).parents("div[class*=error]:eq(0)");
				divError = $(this).parents("div[class*=error]").eq(0);
				divError.removeClass('error');
			});
		}

		/***********************************************************************
		 * HT SECTION
		 **********************************************************************/
		function initTable() {
			$htContent.handsontable({
				data: [],
				readOnly: true,
				startRows: 1,
				height: 350,
				currentRowClassName: 'currentRow',
				scrollH: 'auto',
				scrollV: 'auto',
				stretchH: 'all',
				rowHeaders: true,
				multiSelect: false,
				fillHandle: false,
				removeRowPlugin: true,
				enterMoves: {row: 0, col: 1},
				enterBeginsEditing: false,
				dataSchema: {
					kodePegawai: null,
					nip: null,
					pinHandKey: null,
					nama: null,
					tempatLahir: null,
					tanggalLahirUmur: null,
					alamat: null
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>KODE PEGAWAI</b>',
					'<b><?=strtoupper(LABEL_NIP)?></b>',
					'<b>PIN HANDKEY</b>',
					'<b>NAMA</b>',
					'<b>TEMPAT LAHIR</b>',
					'<b>TANGGAL LAHIR/UMUR</b>',
					'<b>ALAMAT</b>',
				],
				columns: [
					{
						data: 'kodePegawai',
						type: 'text',
						readOnly: true
					},
					{
						data: 'nip',
						type: 'text',
						readOnly: true
					},
					{
						data: 'pinHandKey',
						type: 'text',
						readOnly: true
					},
					{
						data: 'nama',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tempatLahir',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tanggalLahirUmur',
						type: 'text',
						readOnly: true
					},
					{
						data: 'alamat',
						type: 'text',
						readOnly: true
					},
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRender
				}
			});
			//            $htContent.handsontable({readOnly: true});
			$htInstance = $htContent.handsontable('getInstance');
		}

		// RENDER HANDS ON TABLE
		function tabelRender(instance, td, row, col, prop, value, cellProperties) {
			if (cellProperties.type === 'checkbox') {
				Handsontable.CheckboxCell.renderer.apply(this, arguments);
			} else if (cellProperties.type === 'numeric') {
				Handsontable.NumericCell.renderer.apply(this, arguments);
			} else if (cellProperties.type === 'date') {
				Handsontable.DateCell.renderer.apply(this, arguments);
			} else if (cellProperties.type === 'autocomplete') {
				Handsontable.AutocompleteCell.renderer.apply(this, arguments);
				td.title = 'Ketik untuk menampilkan pilihan...';
			} else {
				Handsontable.TextCell.renderer.apply(this, arguments);
			}
			;

			// styling readonly
			if (cellProperties.readOnly === true) {
				td.className = 'readOnly';
			}
			;
			// styling center
			if (cellProperties.align === 'center') {
				td.style.textAlign = 'center';
			}
			;
			// styling center
			if (cellProperties.align === 'right') {
				td.style.textAlign = 'right';
			}
			;

			// styling bg color
			if (cellProperties.backgroundColor) {
				td.style.backgroundColor = cellProperties.backgroundColor;
			}
			;


			$(td).on('dblclick', function (event) {
				selectedDetailRow = $htInstance.getSelected();
				kodePegawai = $htInstance.getDataAtRowProp(selectedDetailRow[0], 'kodePegawai')

				$.ajax({
					url: '<?php echo site_url('sdm/mst_pegawai/loadDataPegawaiByKodePegawai'); ?>',
					type: 'post',
					dataType: 'json',
					data: {
						kodePegawai: kodePegawai
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang meminta data dari server. Mohon tunggu.');

						disableForm('frmMstPegawai');
						$('#btnSimpan').prop('disabled', true);
						$('#btnBatal').prop('disabled', true);
					},
					success: function (response) {
						$('#filePemberkasan').val('');
						if (response.isAktif == '1') {
							$("#statusAktif").removeClass('').addClass('btn-success active').attr('class-toggle', 'btn');
							$("#statusNonAktif").removeClass('btn-danger active').addClass('btn').attr('class-toggle', 'btn-danger');
							$('#hiddenIsAktif').val('1');
						} else {
							$("#statusAktif").removeClass('btn-success active').addClass('btn').attr('class-toggle', 'btn-success');
							$("#statusNonAktif").removeClass('').addClass('btn-danger active').attr('class-toggle', 'btn');
							$('#hiddenIsAktif').val('0');
						}

						if (response.isMeninggal == '1') {
							$('#inputStatusMeninggalTrue').prop('checked', true);
						} else {
							$('#inputStatusMeninggalFalse').prop('checked', true);
						}

						$('#inputKodePegawai').val(response.kodePegawai);
						$('#infoKodePegawai').val(response.kodePegawai);
						$('#inputNip').val(response.nip);
						$('#inputHandKey').val(response.handKey);

						if (response.jenisTenaga == '1') {
							$('#rdoKesehatan').prop('checked', true);
						} else {
							$('#rdoNonKesehatan').prop('checked', true);
						}

						$('#selectSmfPegawai').val(response.smfPegawai);
						var objParams = {};
						objParams.kodeSmf = response.smfPegawai;

						getSubSmfByParams(objParams, response.subSmfPegawai);
						$('#selectStatusPegawai').val(response.statusPegawai);
						$('#selectJenisFasilitasPegawai').val(response.jenisFasilitasPegawai);
						$('#inputNoKtp').val(response.noKtp);
						$('#inputNoAsuransiKesehatan').val(response.noAsuransiKesehatan);
						$('#inputNoNpwp').val(response.noNpwp);
						$('#inputNamaLengkap').val(response.namaLengkap);
						$('#inputNamaPanggilan').val(response.namaPanggilan);
						$('#inputInisial').val(response.inisial);
						$('#inputNamaKartuPegawai').val(response.namaKartuPegawai);
						$('#inputGelarDepan').val(response.gelarDepan);
						$('#inputGelarBelakang').val(response.gelarBelakang);
						$('#inputTempatLahir').val(response.tempatLahir);
						$('#inputTanggalLahir').val(response.tanggalLahir);

						$('#lihatPemberkasan').data('lihatPemberkasan', response.kodePegawai);

						$('#lihatPemberkasan').on('click', function (event) {
							event.preventDefault();
							kodePegawaiPemberkasan = $(this).data('lihatPemberkasan');
							window.open('<?php echo site_url('sdm/mst_pegawai/previewFilePemberkasan'); ?>?kodePegawai=' + kodePegawaiPemberkasan , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
						});

						var age = calcAge(response.tanggalLahir);
						$('#inputUmur').val(age);

						if (response.jenisKelamin != undefined && response.jenisKelamin.toLowerCase() == 'p') { 
							$('#rdoGenderP').prop('checked', true);
						} else {
							$('#rdoGenderL').prop('checked', true);
						}

						$('#selectAgama').val(response.agama);
						$('#selectGolonganDarah').val(response.golonganDarah);
						$('#selectStatusPerkawinan').val(response.statusPerkawinan);
						$('#txtHobi').val(response.hobi);

						if (response.isWna == '1') {
							$('#rdoWna').prop('checked', true);
						} else {
							$('#rdoWni').prop('checked', true);
						}

						$('#selectNegara').val(response.negara);
						$('#txtAlamatSekarang').val(response.alamatSekarang);
						$('#inputKodePos').val(response.kodePos);
						$('#inputRt').val(response.rt);
						$('#inputRw').val(response.rw);

						setRegion(response.propinsi, response.kabupaten, response.kecamatan, response.kelurahan);

						$('#inputNoTelp').val(response.noTelp);
						$('#inputNoHp').val(response.noHp);
						$('#inputNoHp2').val(response.noHp2);
						$('#inputEmail').val(response.email);
						$('#inputEmailInstansi').val(response.emailInstansi);
						<?php
							if($this->session->userdata('isadmin')==1){
								echo "$('#btnResetEmail').html(response.btnResetEmail);";
							}
						?>
						$('#inputTinggiBadan').val(response.tinggiBadan);
						$('#inputBeratBadan').val(response.beratBadan);
						$('#selectBentukRambut').val(response.bentukRambut);
						$('#selectBentukMuka').val(response.bentukMuka);
						$('#selectWarnaKulit').val(response.warnaKulit);
						$('#inputCiriKhusus').val(response.ciriKhusus);
						$('#inputCacatTubuh').val(response.cacatTubuh);
						$('#txtKeterangan').val(response.keterangan);

						refreshFoto(response.kodePegawai);
						$('#viewPage').hide();
						$('#formPage').show();
					},
					error: function (jqXHR) {
						console.log(jqXHR.statusText);
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
				event.stopImmediatePropagation();
			});
		}

		function getSubSmfByParams(objParams, setVal) {
			$.ajax({
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getSubSmfByParams'); ?>",
				type: 'get',
				dataType: 'json',
				data: objParams,
				beforeSend: function () {
					showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
					$('#selectSubSmfPegawai').empty();
				},
				success: function (response) {
					var options = '';
					if (typeof setVal !== 'undefined') {
						options = jsonToOptions(response.data, setVal);
					} else {
						options = jsonToOptions(response.data);
					}
					$('#selectSubSmfPegawai').html(options);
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

		if (typeof window.jsonToOptions !== 'function') {
			function jsonToOptions(objData, selectedVal) {
				var opt = '';

				if (typeof objData !== 'undefined') {

					$.each(objData, function (key, val) {
						var selected = '';
						if (typeof selectedVal != 'undefined') {
							if (val.id == selectedVal) {
								selected = 'selected';
							}
						}
						opt += '<option value="' + val.id + '" ' + selected + '>' + val.text + '</option>';
					});
				}
				return opt;
			}
		}

		$('#inputNip').on('keyup', function (e) {
			var $this = $(this),
					nip = $this.val()
					;

			if (nip && $('#inputAksi').val() === 'create') {
				ajaxCheckNipExist(nip);
			}
		});

		var request;
		function ajaxCheckNipExist(nip) {

			if (request) {
				request.abort();
			}

			request = $.ajax({
				url: '<?php echo site_url('sdm/mst_pegawai/checkNipExist') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					nip: nip
				},
				beforeSend: function () {
					$('#spinnerInputNip').show();
				},
				success: function (response) {
					if (response.exist) {
						$('#btnSimpan').prop('disabled', true);
						bootbox.alert(response.msg);
					} else {
						$('#btnSimpan').prop('disabled', false);
					}
				},
				complete: function (jqXHR) {
					$('#spinnerInputNip').hide();
				}
			});
		}

		$('#inputStatusMeninggalTrue').on('click', function () {
			$('#statusNonAktif').click();
		});

		var cropWidth = 200;
		var cropHeight = 200;
		var $divCropParaf = $('#divCropParaf');
		$('#btnBrowseParaf').on('change', function (event) {

			var file = event.target.files[0];
			var reader = new FileReader();
			reader.onload = function (readerEvent) {

				$divCropParaf.croppie({
					enableExif: true,
					viewport: {width: cropWidth, height: cropHeight, type: 'square'},
					boundary: {width: 300, height: 300}
				});

				$divCropParaf.croppie('bind', {
					url: readerEvent.target.result
				}).then(function () {
					console.log('jQuery bind complete');
				});

			}; // end of reader.onload

			reader.readAsDataURL(file);

			$('#mdlPreviewParaf').modal('show');
		});

		$('#mdlPreviewParaf').on('shown', function () {
			$divCropParaf.croppie('bind');
		});

		$('#mdlPreviewParaf').on('hidden', function () {
			$divCropParaf.croppie('destroy');
		});

		$('#btnCropParafOk').on('click', function (event) {
			$divCropParaf.croppie('result', {
				type: 'canvas',
				size: 'viewport'
			}).then(function (response) {
				$('#imgParaf').prop('src', response);
				$('#hiddenBase64ImageDataParaf').val(response);
			});
		});

		$('#btnCropParafBatal').on('click', function (event) {
			$('#btnBrowseParaf').val('');
		});


		/*
		 * ADDITIONAL FUNCTION TO HANDLE BUTTONS-RADIO ON INACTIVE COLOR CHANGE
		 */
		$('.btn-group > .btn, .btn[data-toggle="button"]', '#toggleState').click(function (e) {
			var buttonClasses = ['btn-primary', 'btn-danger', 'btn-warning', 'btn-success', 'btn-info', 'btn-inverse', 'btn-default'];
			var $this = $(this);

			if ($(this).attr('class-toggle') != undefined && !$(this).hasClass('disabled')) {

				var btnGroup = $this.parent('.btn-group');
				var btnToggleClass = $this.attr('class-toggle');
				var btnCurrentClass = $this.hasAnyClass(buttonClasses);


				if (btnGroup.attr('data-toggle') == 'buttons-radio') {
					if ($this.hasClass('active')) {
						return false;
					}
					var activeButton = btnGroup.find('.btn.active');
					var activeBtnClass = activeButton.hasAnyClass(buttonClasses);

					activeButton.removeClass(activeBtnClass).addClass(activeButton.attr('class-toggle')).attr('class-toggle', activeBtnClass);
				}
				$this.removeClass(btnCurrentClass).addClass(btnToggleClass).attr('class-toggle', btnCurrentClass);
			}
			e.preventDefault();
		});

		$.fn.hasAnyClass = function (classesToCheck) {
			for (var i = 0; i < classesToCheck.length; i++) {
				if (this.hasClass(classesToCheck[i])) {
					return classesToCheck[i];
				}
			}
			return false;
		}
	}); // end of document ready
	var windowResetEmail ;
	function PopupCenter(url) {  
	    // Fixes dual-screen position                         Most browsers      Firefox  
	    var title = "window-reset-email";
	    var w = 450;
	    var h = 500;
		var dualScreenLeft = window.screenLeft != undefined ? window.screenLeft : screen.left;  
		var dualScreenTop = window.screenTop != undefined ? window.screenTop : screen.top;  

		width = window.innerWidth ? window.innerWidth : document.documentElement.clientWidth ? document.documentElement.clientWidth : screen.width;  
		height = window.innerHeight ? window.innerHeight : document.documentElement.clientHeight ? document.documentElement.clientHeight : screen.height;  

		var left = ((width / 2) - (w / 2)) + dualScreenLeft;  
		var top = ((height / 2) - (h / 2)) + dualScreenTop;  
		windowResetEmail = window.open(url, title, 'scrollbars=yes, width=' + w + ', height=' + h + ', top=' + top + ', left=' + left);  

	    // Puts focus on the windowResetEmail  
		if (window.focus) {  
			windowResetEmail.focus();  
		}  
	}  
</script>