<style>
	.uppercase {
		text-transform: uppercase;
	}
	body {
		padding-bottom: 10px;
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
		width: 59px;
	}
	#tblFilterCariDataUsulanCutiPegawai td:nth-child(even) {
		padding-right: 15px;
	}
	.usulan-belum-verifikasi {
		background-color: #5BC0DE;
	}
	.usulan-verif-pj {
		background-color: #E5EC8A;
		color: #555;
	}
	.usulan-verif-atasan-langsung {
		background-color: #F3B664;
		color: #555;
	}
	.usulan-disetujui {
		background-color: #0FE09A;
	}
	.usulan-tidak-disetujui {
		background-color: #BD362F;
	}
	.usulan-dibatalkan {
		background-color: #E3B7EB;
	}
	#frmPengajuanCuti .input-append, 
	#frmPengajuanCuti .input-prepend {
		margin-bottom: 1px;
	}
	.input-mini-cs {
		width: 35.5px;
	}
	.nowrap {
		white-space: nowrap;
	}
	.modal-extra-width {
		width: 760px;
	}
</style>
<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">SDM - TRANSAKSI PENGAJUAN CUTI</span>
</div>
<div class="row-fluid">
	<div class="btn-group">
		<button type="button" id="btnTambahUsulanCuti" class="btn btn-primary"><i class="fa fa-lg fa-plus"></i> Tambah Data Cuti</button>
	<?php
	$userGroupId = $this->session->userdata('usergrouplist');
	$isAdmin = $this->session->userdata('isadmin');
	$arrGroup = array(GROUP_PELAKSANA_PRESENSI, GROUP_SUPERVISOR_CUTI);
	$arrIntersect = array_intersect($userGroupId, $arrGroup);

	// if (!empty($arrIntersect) || $isAdmin == '1'):
	if (!empty($isUserSupervisorCuti)):
		
		echo '<button type="button" id="btnMdlCariPegawai" class="btn btn-info"><i class="fa fa-lg fa-list"></i> Cari Pegawai</button>';

	endif;
	?>

	</div>
</div>
<div class="row-fluid well">
	<form id="frmPengajuanCuti">
		<div class="span4">
			<table class="frm-container">
				<tr>
					<td style="width: 20px;">Nama Pegawai</td>
					<td>
						<input type="hidden" id="hiddenKodeTrans" name="hiddenKodeTrans" readonly>
						<input type="hidden" id="hiddenKodePegawai" name="hiddenKodePegawai" readonly>
						<input type="text" id="inputNamaPegawai" name="namaPegawai" readonly>
					</td>
				</tr>
				<tr>
					<td>Pin Hand-Key</td>
					<td>
						<input type="text" id="inputPinHandKey" name="pinHandKey" readonly>
					</td>
				</tr>
				<tr>
					<td><?=strtoupper(LABEL_NIP)?></td>
					<td>
						<input type="text" id="inputNip" name="nip" readonly>
					</td>
				</tr>
				<tr>
					<td>Tanggal Cuti</td>
					<td>
						<div id="dateTanggalAwal" class="input-append date">
							<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAwal" id="inputTanggalAwal" data-placement="bottom" required>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>&nbsp;s/d&nbsp;
						<div id="dateTanggalAkhir" class="input-append date">
							<input class="input-date date-masked" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAkhir" id="inputTanggalAkhir" data-placement="bottom" required>
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>
					</td>
				</tr>
				<tr>
					<td>Akan Ambil Cuti</td>
					<td>
						<div class="input-append">
							<input class="input-small" id="inputAmbilCuti" name="jumlahRencanaAmbilCuti" type="text" readonly>
							<span class="add-on">Hari</span>
						</div>
					</td>
				</tr>
				<tr>
					<td>Jenis Cuti</td>
					<td>
						<?php dropdownRefJenisCuti('id="selectRefJenisCuti" name="refJenisCuti" required'); ?>
					</td>
				</tr>
				<tr>
					<td>Alasan Cuti</td>
					<td>
						<?php //dropdownRefAlasanCuti('id="selectRefAlasanCuti" name="refAlasanCuti" required'); ?>
						<select id="selectRefAlasanCuti" name="refAlasanCuti" required>
							<option value="">--</option>
						</select>
						<i class="fa fa-lg fa-spinner fa-spin hide" id="loadingAlasanCuti"></i>
					</td>
				</tr>
				<tr>
					<td>Keterangan Alasan Cuti</td>
					<td>
						<input type="text" id="inputKeteranganCuti" name="keteranganCuti" required>
					</td>
				</tr>
				<tr>
					<td>Alamat Ketika Cuti</td>
					<td>
						<input type="text" id="inputAlamatCuti" name="alamatCuti" required>
					</td>
				</tr>				
			</table>
		</div>
		<div class="span3">
			<table class="frm-container">
				<tr>
					<td>Cuti Tahunan Diambil / Jml. Hak</td>
					<td>
						<div class="controls controls-row">
							<input type="text" id="inputAmbilCutiTahunan" name="ambilCutiTahunan" class="input-mini-cs" readonly>
							/
							<div class="input-append">
								<input type="text" id="inputHakCutiTahunan" name="hakCutiTahunan" class="input-mini-cs" readonly>
								<span class="add-on">Hari</span>
							</div>
						</div>
					</td>
				</tr>
				<tr>
					<td>Sisa Cuti Tahunan</td>
					<td>
						<div class="input-append">
							<input type="text" id="inputSisaCutiTahunan" name="sisaCutiTahunan" class="input-small" readonly>
							<span class="add-on">Hari</span>
						</div>
					</td>
				</tr>
				<tr>
					<td>Cuti Bersama Diambil / Jml. Hak</td>
					<td>
						<div class="controls controls-row">
							<input type="text" id="inputAmbilCutiBersama" name="ambilCutiBersama" class="input-mini-cs" readonly>
							/
							<div class="input-append">
								<input type="text" id="inputHakCutiBersama" name="hakCutiBersama" class="input-mini-cs" readonly>
								<span class="add-on">Hari</span>
							</div>
						</div>
					</td>
				</tr>
				<tr>
					<td>Sisa Cuti Bersama</td>
					<td>
						<div class="input-append">
							<input type="text" id="inputSisaCutiBersama" name="sisaCutiBersama" class="input-small" readonly>
							<span class="add-on">Hari</span>
						</div>
					</td>
				</tr>
				<tr>
					<td>Kode Scan Bukti Izin</td>
					<td>
						<input type="text" id="kodeBuktiIzinCuti" name="kodeBuktiIzinCuti" class="input-small">
					</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>
						<div class="btn-group">
							<button type="button" id="btnSimpanFrmCuti" name="simpanFrmCuti" class="btn btn-success" disabled><i class="fa fa-lg fa-save"></i> Simpan</button>
							<button type="button" id="btnBatalFrmCuti" name="batalFrmCuti" class="btn btn-danger" disabled><i class="fa fa-lg fa-undo"></i> Reset</button>
						</div>
					</td>
				</tr>
			</table>
		</div>
		<div class="span5">
			<h4 style="margin-top: 4px;">Lampiran Cuti</h4>
			<table id="tblLampiranCuti" class="table table-bordered">
			<table id="tblSipDokter" class="table">
				<!-- <tr>
					<td></td>
					<td>
						<div id="lampiranCutiThumbContainer"></div>
					</td>
				</tr> -->
			</table>
			<i><p class="">**) Unggah file melalui scan.simetris.net kemudian masukkan kode unik ke dalam field lampiran</p></i>
			<div class="btn-group">
				<button type="button" id="btnTambahLampiran" class="btn btn-primary" disabled><i class="fa fa-lg fa-paperclip"></i> Tambah Lampiran</button>
			</div>
			<div style="margin-top: 15px;">
			<span class="label label-info"><i class="fa fa-lg fa-info-circle"></i> INFORMASI</span>
			<i>
			<table class="" style="margin-top: 5px;">
				<tr>
					<td><p class="">Berkas fisik/print out sudah harus diserahkan ke bagian SDM paling lambat 25 hari kerja sebelum tanggal pelaksanaan cuti</p></td>
				</tr>
				<tr>
					<td><p class="">Usulan Cuti akan diproses mulai berkas fisik/print out cuti diterima oleh bagian SDM dengan sudah ditandatangani pegawai yang bersangkutan dan atasan langsung</p></td>
				</tr>
			</table>
			</i>
			</div>
		</div>
	</form>
</div>
<div class="row-fluid well">
	<div class="row-fluid wrapper-judul">
		<div class="span3">
			<h4 class="judul">RIWAYAT USULAN CUTI PEGAWAI</h4>
		</div>
		<div class="span9">
			<form id="frmPengajuanCutiHistory">
				<div id="tblPengajuanCutiHistory" style="margin-top: 5px; margin-right: 5px; text-align: right;">
					<label style="display: inline-block !important; margin-right: 10px;">
						<input type="checkbox" id="chkTanggalHistory" name="tanggalHistory" value="1">&nbsp;Tanggal
					</label>

					<div id="dateTanggalAwalHistory" class="input-append date" style="margin-bottom: 0px !important;">
						<input class="input-date" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAwalHistory" id="inputTanggalAwalHistory" data-placement="bottom" readonly>
						<span class="add-on">
							<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
						</span>
					</div>&nbsp;s/d&nbsp;
					<div id="dateTanggalAkhirHistory" class="input-append date" style="margin-bottom: 0px !important;">
						<input class="input-date" value="" data-autoclose="false" data-format="dd-mm-yyyy" type="text" name="tanggalAkhirHistory" id="inputTanggalAkhirHistory" data-placement="bottom" readonly>
						<span class="add-on">
							<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
						</span>
					</div>

					<button type="button" id="btnCariPengajuanCutiHistory" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari</button>
				</div>
			</form>
		</div>
	</div>
	<div id="hotPengajuanCutiHistory"></div>
	<div style="margin: 12px 0 12px 0;">
		<span><b>Keterangan: </b></span>
		<span class="label usulan-belum-verifikasi">Belum Verifikasi</span>
		<span class="label usulan-verif-pj">Diverifikasi oleh PJ</span>
		<span class="label usulan-verif-atasan-langsung">Sudah Ditandatangani Atasan Langsung</span>
		<span class="label usulan-disetujui">Disetujui</span>
		<span class="label usulan-tidak-disetujui">Tidak Disetujui</span>
		<span class="label usulan-dibatalkan">Dibatalkan</span>
		<span><b>**Klik ganda pada baris tabel riwayat untuk mengubah data pengajuan cuti (jika belum diverifikasi).</b></span>
	</div>
</div>

<div id="mdlBatalUsulanCuti" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlBatalUsulanCuti" aria-hidden="true" data-keyboard="false">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3>Form Batal Usulan Cuti</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid well">
			<form id="frmBatalUsulanCuti">
				<table>
					<tr>
						<td>Alasan Batal</td>
						<td>
							<input type="hidden" id="hiddenKodeTransBatal" name="hiddenKodeTransBatal">
				<?php dropdownRefAlasan($attributes = 'id="selectRefAlasan" name="refAlasan" required') ?>
						</td>
					</tr>
					<tr>
						<td>Keterangan Batal</td>
						<td>
							<input type="text" id="inputKeteranganBatalUsulanCuti" name="keteranganBatalUsulanCuti" required>
						</td>
					</tr>
					<tr>
						<td></td>
						<td style="text-align: right;">
							<button type="button" id="btnSubmitBatalUsulanCuti" name="submitUsulanCuti" class="btn btn-primary"><i class="fa fa-lg fa-save"></i> OK</button>
						</td>
					</tr>
				</table>
			</form>
		</div>
	</div>
	<div class="modal-footer">
		<button type="button" class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="fa fa-lg fa-arrow-circle-o-left"></i> Tutup</button>
	</div>
</div>

<!--MODAL CARI PEGAWAI-->
<div id="mdlCariPegawai" class="modal hide fade modal-extra-width modal-center" tabindex="-1" role="dialog" aria-labelledby="mdlCariPegawaiLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlCariPegawaiLabel">Cari Pegawai</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<div class="span12 well">
				<div class="">
					<form id="frmCariPegawai">
						<table id="tblFilterCariDataPegawai">
							<tr>
								<td style="width: 20px;">
									<input type="radio" id="radNamaCariDataPegawai" name="radCariDataPegawai" value="nama" checked>
								</td>
								<td style="width: 100px;"><label for="radNamaCariDataPegawai">Nama</label></td>
								<td>
									<input type="text" id="inputNamaCariDataPegawai" name="namaCariDataPegawai">
								</td>
							</tr>
							<tr>
								<td>
									<input type="radio" id="radNipCariDataPegawai" name="radCariDataPegawai" value="nip">
								</td>
								<td><label for="radNipCariDataPegawai"><?=strtoupper(LABEL_NIP)?></label></td>
								<td>
									<input type="text" id="inputNipCariDataPegawai" name="nipCariDataPegawai">
								</td>
							</tr>
							<tr>
								<td colspan="2">
								</td>
								<td>
									<button type="button" id="btnSubmitCariDataPegawai" class="btn btn-success"><i class="fa fa-lg fa-search"></i> Cari</button>
								</td>
							</tr>
						</table>
					</form>
				</div>
				<div class="">
					<table id="tblCariPegawai">
						<tbody id="tbdCariPegawai"></tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-warning" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div> <!--END OF MODAL-->

<!--PASSPHRASE------------------------------------------------------------------------------------------------------------->
<div id="mdlPassphrase" class="modal-center modal hide fade in" tabindex="-1" role="dialog" aria-labelledby="mdlLabelPassphrase" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<form method="POST" id="frmPassphrase" onsubmit="return false;">
		<div class="modal-header btn-primary">
			<h4 id="mdlLabelPassphrase">Form Konfirmasi Passphrase</h4>
		</div>
		<div class="modal-body">
			<p id="msgPassphrase" style="line-height: 1.5; text-align: center;"></p>
				<input id="passphrase" type="password" name="passphrase" class="input-block-level" required placeholder="Silakan masukkan passphrase anda">
		</div>
		<div class="modal-footer">
			<button type="button" class="btn" data-dismiss="modal" aria-hidden="true" id="btnTutupPassphrase"><i class="fa fa-lg fa-close"></i> Batal</button>
			<button type="button" class="btn btn-primary"  aria-hidden="true" id="btnConfirmPassphrase" ><i class="fa fa-lg fa-unlock-alt"></i> OK</button>
		</div>
	</form>
</div>
<!--END OF PASSPHRASE------------------------------------------------------------------------------------------------------------->
<?php $this->load->view('sdm/view_general'); ?>

<script type="text/javascript">
	let gTrIdHapusDokumen = [];
	let gKodePegawai;

	$(document).ready(function () {
		gKodePegawai = '<?php echo $userdata['KODE_PEGAWAI'] ?>'

		var gNip = '<?php echo $userdata['NIP'] ?>'
			, gNama = "<?php echo $userdata['NAMA'] ?>"
			, gHandKey = '<?php echo $userdata['HANDKEY'] ?>'
			, gAlamat = "<?php echo $userdata['ALAMAT'] ?>"
			, gStatusPegawai = "<?php echo $userdata['KODE_STATUS_PEG'] ?>"
			, $hotPengajuanCutiHistory = $('#hotPengajuanCutiHistory')
			, $hotInstancePengajuanCutiHistory = null
			, isUserSupervisorCuti = '<?php echo $isUserSupervisorCuti; ?>'
			, arrCutiTanpaEsign = $.parseJSON('<?php echo $arrCutiTanpaEsign; ?>')
			, arrStatusPegTanpaEsign = $.parseJSON('<?php echo $arrStatusPegTanpaEsign; ?>')
			;

		// window init
		$('.date-masked').val(getServerDate());
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});

		initHotPengajuanCutiHistory();
		initFormPengajuanCuti();
		initTanggalAwalHistory();

		// $('#btnSimpanFrmCuti').on('click', function () {
		// 	if ($('#frmPengajuanCuti').valid()) {
		// 	var data = $('#frmPengajuanCuti').serializeObject();
		// 	data = $.extend(data, {trIdHapusDokumen: gTrIdHapusDokumen});

		// 	$.ajax({
		// 		url: '<?php echo site_url('sdm/trans_pengajuan_cuti/simpanCuti'); ?>',
		// 		type: 'post',
		// 		dataType: 'json',
		// 		data: data,
		// 		beforeSend: function () {
		// 			showLoadingNotification("Sedang menyimpan. Mohon tunggu..");
		// 			$('#btnSimpanFrmCuti').prop('disabled', true);
		// 		},
		// 		success: function (response) {
		// 			bootbox.alert(response.msg);
		// 			if (response.status) {

		// 				disableForm('frmPengajuanCuti');

		// 				$('#btnSimpanFrmCuti').prop('disabled', true);
		// 				$('#btnBatalFrmCuti').prop('disabled', true);

		// 				// reload info sisa cuti
		// 				ajaxLoadSisaHakCuti();

		// 				// reload table usulan cuti
		// 				$('#btnCariPengajuanCutiHistory').click();
		// 			} else {
		// 				$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
		// 				$('#btnSimpanFrmCuti').prop('disabled', false);
		// 			}
		// 		},
		// 		error: function () {
		// 			bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
		// 			$('#btnSimpanFrmCuti').prop('disabled', false);
		// 		},
		// 		complete: function () {
		// 			hideLoadingNotification();
		// 		}
		// 	});
		// 	}
		// });

		$('#btnSimpanFrmCuti').on('click', function (event) {
			if ($('#frmPengajuanCuti').valid()) {
				simpanCuti();
			}

			event.stopImmediatePropagation();
		});

		$('#btnConfirmPassphrase').on('click', function (event) {
			let $this = $(this);
			let tipeTtd = $this.data('tipeTtd');

			if(tipeTtd && tipeTtd == 'ttdUlang') {
				let dataTtd = $this.data();
				dataTtd = $.extend(dataTtd, $('#frmPassphrase').serializeObject());
				
				ajaxTtdUlang(dataTtd);
				
			} else {
				if ($('#frmPengajuanCuti').valid()) {
					let data = $('#frmPengajuanCuti').serializeObject();
					let extendData = {
						trIdHapusDokumen: gTrIdHapusDokumen
					};
					data = $.extend(data, $('#frmPassphrase').serializeObject(), extendData);

					ajaxSimpanCuti(data);
				}
			}
		});

		$('#mdlPassphrase').on('shown', function() {
			setTimeout(function() {
				$('#passphrase').focus();

			}, 300);
		});

		$('#mdlPassphrase').on('hidden', function() {
			clearFields('frmPassphrase');
			$('#btnConfirmPassphrase').removeData('tipeTtd');
			$('#passphrase').val('');
		});

		$('#frmPassphrase ').find('input:text, input:password').on("keydown", function(event) {
			if(event.keyCode == 13) {
				$('#btnConfirmPassphrase').trigger('click');
			}

			event.stopImmediatePropagation();
		});

		function simpanCuti(data) {

			if(typeof data == 'undefined') {
				data = $('#frmPengajuanCuti').serializeObject();
				data = $.extend(data, {trIdHapusDokumen: gTrIdHapusDokumen});
				data.status = false;
			}


			if(gKodePegawai == $('#hiddenKodePegawai').val()) {
				// jika proses update atau jenis cuti "khusus tanpa esign" tidak perlu ttd ulang
				// if(data.hiddenKodeTrans || (arrCutiTanpaEsign.indexOf(data.refJenisCuti) > -1)) {
				if((arrCutiTanpaEsign.indexOf(data.refJenisCuti) > -1) && (arrStatusPegTanpaEsign.indexOf(gStatusPegawai) > -1)) {
					ajaxSimpanCuti(data);
					return false;	
				}

				if(data.status == false) {
					$('#mdlPassphrase').modal('show');
				}

			} else {
				ajaxSimpanCuti(data);
			}
		}

		function ajaxSimpanCuti(data) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_pengajuan_cuti/simpanCuti'); ?>',
				type: 'post',
				dataType: 'json',
				data: data,
				beforeSend: function () {
					showLoadingNotification("Sedang menyimpan. Mohon tunggu..");
					$('#btnSimpanFrmCuti').prop('disabled', true);
				},
				success: function (response) {

					if (response.status) {

						disableForm('frmPengajuanCuti');

						$('#btnSimpanFrmCuti').prop('disabled', true);
						$('#btnBatalFrmCuti').prop('disabled', true);

						// reload info sisa cuti
						ajaxLoadSisaHakCuti();

						// reload table usulan cuti
						$('#btnCariPengajuanCutiHistory').click();

						$('#mdlPassphrase').modal('hide');
						toastr.info(response.msg);

						// notifikasi cetak form cuti untuk jenis cuti tanpa e-sign
						if((arrCutiTanpaEsign.indexOf(data.refJenisCuti) > -1) && (arrStatusPegTanpaEsign.indexOf(gStatusPegawai) > -1)) {
							bootbox.alert(response.msg);
						}
					} else {
						//$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
						$('#btnSimpanFrmCuti').prop('disabled', false);
						toastr.options.onShown = function() { $('#passphrase').focus(); }
						toastr.error(response.msg);
					}

				},
				error: function () {
					bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
					$('#btnSimpanFrmCuti').prop('disabled', false);
				},
				complete: function () {
					hideLoadingNotification();
				}
			});
		}

		function ajaxTtdUlang(data) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_pengajuan_cuti/ttdUlang'); ?>',
				type: 'post',
				dataType: 'json',
				data: data,
				beforeSend: function () {
					showLoadingNotification("Sedang menyimpan. Mohon tunggu..");
				},
				success: function (response) {

					if (response.status) {
						// reload table usulan cuti
						$('#btnCariPengajuanCutiHistory').click();

						$('#mdlPassphrase').modal('hide');
						toastr.info(response.msg);
					} else {
						//$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
						toastr.options.onShown = function() { $('#passphrase').focus(); }
						toastr.error(response.msg);
					}

				},
				error: function () {
					bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
				},
				complete: function () {
					hideLoadingNotification();
				}
			});
		}

		$('#btnBatalFrmCuti').on('click', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			var nama = $('#inputNamaPegawai').val();
			var handkey = $('#inputPinHandKey').val();
			var nip = $('#inputNip').val();
			var alamat = $('#inputAlamatCuti').val();

			var params = {
				kode_pegawai: kodePegawai,
				nama: nama,
				handkey: handkey,
				nip: nip,
				alamat: alamat
			};

			initFormPengajuanCuti(params);
		});

		$('input, textarea', '#frmFilterUsulanCuti').on('keypress', function (event) {
			if (event.keyCode == 13) {
				if($('#frmFilterUsulanCuti').valid()) {
					$('#btnCariUsulanCuti').click();
				}
			}
		});


		$('#btnSubmitBatalUsulanCuti').on('click', function () {
			var $form = $('#frmBatalUsulanCuti')

				;
			if ($form.valid()) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_approval_cuti/batalUsulanCuti'); ?>',
				type: 'post',
				dataType: 'json',
				data: $form.serializeObject(),
				beforeSend: function () {
					showLoadingNotification('Sedang memproses permintaan batal usulan cuti.');
				},
				success: function (response) {
					if (response.status) {
						$('#btnCariPengajuanCutiHistory').trigger('click'); // =))
						$('#mdlBatalUsulanCuti').modal('hide');
					}

					bootbox.alert(response.msg);

				},
				error: function () {
					bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
				},
				complete: function () {
					hideLoadingNotification();
				}
			});
			} else {
			return false;
			}
		});

		$(document).on('changeDate', '#dateTanggalAwal, #dateTanggalAkhir', function (event) {
			var $this = $(this)
				, tanggalAwal = $('#inputTanggalAwal').val()
				, tanggalAkhir = $('#inputTanggalAkhir').val()
				, selisih = dateDiff(tanggalAwal, tanggalAkhir)
				;

			if (selisih < 0) {
				if ($this.prop('id') == 'dateTanggalAwal') {
					$('#inputTanggalAkhir').val(tanggalAwal);
					tanggalAkhir = $('#inputTanggalAkhir').val();

				} else if ($this.prop('id') == 'dateTanggalAkhir') {
					$('#inputTanggalAwal').val(tanggalAkhir);
					tanggalAwal = $('#inputTanggalAwal').val();
				}
			}

			onChangeTanggalCuti(tanggalAwal, tanggalAkhir);

			event.stopImmediatePropagation();

		});


		$('#inputTanggalAwal, #inputTanggalAkhir').inputmask('dd-mm-yyyy',
			{
				oncomplete: function () {
					var $this = $(this)
						, tanggalAwal = $('#inputTanggalAwal').val()
						, tanggalAkhir = $('#inputTanggalAkhir').val()
						, selisih = dateDiff(tanggalAwal, tanggalAkhir)
						;

					if (selisih < 0) {
						if ($this.prop('id') == 'inputTanggalAwal') {
						$('#inputTanggalAkhir').val(tanggalAwal);
						tanggalAkhir = $('#inputTanggalAkhir').val();

						} else if ($this.prop('id') == 'inputTanggalAkhir') {
						$('#inputTanggalAwal').val(tanggalAkhir);
						tanggalAwal = $('#inputTanggalAwal').val();
						}
					}

					onChangeTanggalCuti(tanggalAwal, tanggalAkhir);
				}
				
			});

		$(document).on('click', '#btnCariPengajuanCutiHistory', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			var paramsObj = $('#frmPengajuanCutiHistory').serializeObject();

			$.extend(paramsObj, {kodePegawai: kodePegawai});
			$.ajax({
			url: '<?php echo site_url('sdm/trans_pengajuan_cuti/loadRiwayatPengajuanCuti'); ?>',
			type: 'post',
			dataType: 'json',
			data: paramsObj,
			beforeSend: function () {
				showLoadingNotification("Sedang memuat data. Mohon tunggu..");
			},
			success: function (response) {

				$hotInstancePengajuanCutiHistory.loadData(response.data);
				if (response.data.length <= 0) {
				var $thisToast = toastr.info(response.msg, '<h4">Informasi:</h4>');
				//$thisToast.css({backgroundColor: "var(--labelBerkasKunjunganPenunjang-bg-color)"});
				}
			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
			},
			complete: function () {
				hideLoadingNotification();
			}
			});
		});

		$(document).on('change', '#chkTanggalHistory', function () {
			$('#btnCariPengajuanCutiHistory').trigger('click');
			var $this = $(this);
			if ($this.is(':checked')) {
			enableDatetimePicker('#frmPengajuanCutiHistory');
			} else {
			initTanggalAwalHistory();
			}
		});

		$(document).on('changeDate', '#dateTanggalAwalHistory, #dateTanggalAkhirHistory', function () {
			var $this = $(this);
			var tanggalAwal = $('#inputTanggalAwalHistory').val();
			var tanggalAkhir = $('#inputTanggalAkhirHistory').val();
			var selisih = dateDiff(tanggalAwal, tanggalAkhir);
			;

			if (selisih < 0) {
			if ($this.prop('id') == 'dateTanggalAwalHistory') {
				$('#inputTanggalAkhirHistory').val(tanggalAwal);

			} else if ($this.prop('id') == 'dateTanggalAkhirHistory') {
				$('#inputTanggalAwalHistory').val(tanggalAkhir);
			}
			}

		});

		$(document).on('click', '#btnTambahUsulanCuti', function () {
			initFormPengajuanCuti();
			enableDatetimePicker('#frmPengajuanCuti');
			enableForm('frmPengajuanCuti');
			onChangeRefJenisCuti();
		});

		function initTanggalAwalHistory() {
			var split = getServerDate().split('-');
			var d = split[0];
			var m = parseInt(split[1]) - 1; // month start from 0!
			var y = split[2];

			//var defaultTimeInt = new Date(Date.UTC(y, 0, 1));
			var $inputTanggalAwalHistory = $('#inputTanggalAwalHistory');
			var $inputTanggalAkhirHistory = $('#inputTanggalAkhirHistory');
			$inputTanggalAwalHistory.val('01-01-' + y);
			$inputTanggalAkhirHistory.val('31-12-' + y);

			disableDatetimePicker('#frmPengajuanCutiHistory');
		}

		function initFormPengajuanCuti(params) {
			clearFields('frmPengajuanCuti');
			disableForm('frmPengajuanCuti');
			resetErrorValidationField('#frmPengajuanCuti');

			if (typeof params !== 'undefined') {
				var kodePegawai = params.kode_pegawai;
				var nama = params.nama;
				var handkey = params.handkey;
				var nip = params.nip;
				var alamat = params.alamat;

				$('#hiddenKodePegawai').val(kodePegawai);
				$('#inputNamaPegawai').val(nama);
				$('#inputPinHandKey').val(handkey);
				$('#inputNip').val(nip);
				$('#inputAlamatCuti').val(alamat);
			} else {
				$('#hiddenKodePegawai').val(gKodePegawai);
				$('#inputNamaPegawai').val(gNama);
				$('#inputPinHandKey').val(gHandKey);
				$('#inputNip').val(gNip);
				$('#inputAlamatCuti').val(gAlamat);
			}

			$('#selectRefJenisCuti').val('<?php echo RSA_CUTI_TAHUNAN; ?>');
			$('#inputTanggalAwal').val(getServerDate());
			$('#inputTanggalAkhir').val(getServerDate());
			$('#inputAmbilCuti').val('1');
			$('#selectRefAlasanCuti').val($('#selectRefAlasanCuti option:first').val());
			$('#inputKeteranganCuti').val('');
			
			// clear image preview
			_mLampiran.initLampiranCuti();
			// reset gTrIdHapusDokumen
			gTrIdHapusDokumen = [];

			$('#btnSimpanFrmCuti').prop('disabled', true);
			$('#btnBatalFrmCuti').prop('disabled', true);
			disableDatetimePicker('#frmPengajuanCuti');

			ajaxLoadSisaHakCuti();
		}

		function initHotPengajuanCutiHistory() {
			$hotPengajuanCutiHistory.handsontable({
			data: [],
			readOnly: true,
			startRows: 1,
			height: 350,
			//currentRowClassName: 'currentRow',
			scrollH: 'auto',
			scrollV: 'auto',
			stretchH: 'all',
			rowHeaders: true,
			multiSelect: false,
			fillHandle: false,
			removeRowPlugin: true,
			enterMoves: {row: 0, col: 1},
			enterBeginsEditing: false,
			//colWidths: [5, 15, 8, 8],
			colHeaders: [
				'<b>BATAL</b>',
				'<b>CETAK</b>',
				'<b>TTD</b>',
				'<b>PIN HANDKEY</b>',
				'<b>NAMA</b>',
				'<b>TGL. AWAL</b>',
				'<b>TGL. AKHIR</b>',
				'<b>JENIS CUTI</b>',
				'<b>ALASAN CUTI</b>',
				'<b>KETERANGAN</b>',
				'<b>STATUS BATAL</b>',
				'<b>ALASAN BATAL</b>',
				'<b>KETERANGAN BATAL</b>',
				'<b>KETERANGAN VERIF DOK.</b>',
				'<b>STATUS VERIF</b>',
				'<b>KETERANGAN PERSETUJUAN</b>',
				'<b>ALAMAT KETIKA CUTI</b>'
			],
			dataSchema: {
				BATAL: null,
				CETAK: null,
				TTD: null,
				KODE_PEGAWAI: null,
				NIP: null,
				NAMA_PEGAWAI: null,
				PIN_HANDKEY: null,
				TANGGAL_MULAI: null,
				TANGGAL_SELESAI: null,
				KODE_ALASAN_CUTI: null,
				NAMA_ALASAN_CUTI: null,
				KETERANGAN: null,
				STATUS_BATAL: false,
				KODE_ALASAN_BATAL: null,
				NAMA_ALASAN_BATAL: null,
				KETERANGAN_BATAL: null,
				KETERANGAN_VERIF_DOK: null,
				KODE_STATUS_VERIF: null,
				STATUS_VERIF: null,
				KETERANGAN_VERIF: null,
				KODE_CUTI: null,
				NAMA_JENIS_CUTI: null,
				ALAMAT_CUTI: null,
				CETAK_PDF: null,
				TR_ID: null
			},
			columns: [
				{
					data: 'BATAL',
					type: 'text',
					readOnly: true
				},
				{
					data: 'CETAK_PDF',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TTD',
					type: 'text',
					readOnly: true
				},
				{
					data: 'PIN_HANDKEY',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NAMA_PEGAWAI',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TANGGAL_MULAI',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TANGGAL_SELESAI',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NAMA_JENIS_CUTI',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NAMA_ALASAN_CUTI',
					type: 'text',
					readOnly: true
				},
				{
					data: 'KETERANGAN',
					type: 'text',
					readOnly: true
				},
				{
					data: 'STATUS_BATAL',
					type: 'checkbox',
					align: 'center',
					readOnly: true
				},
				{
					data: 'NAMA_ALASAN_BATAL',
					type: 'text',
					readOnly: true
				},
				{
					data: 'KETERANGAN_BATAL',
					type: 'text',
					readOnly: true
				},
				{
					data: 'KETERANGAN_VERIF_DOK',
					type: 'text',
					readOnly: true
				},
				{
					data: 'STATUS_VERIF',
					type: 'text',
					readOnly: true
				},
				{
					data: 'KETERANGAN_VERIF',
					type: 'text',
					readOnly: true
				},
				{
					data: 'ALAMAT_CUTI',
					type: 'text',
					readOnly: true
				}
			],
			cells: function (row, col, prop) {
				this.renderer = hotRenderPengajuanCutiHistory
			}
			});
			//            $htContent.handsontable({readOnly: true});
			$hotInstancePengajuanCutiHistory = $hotPengajuanCutiHistory.handsontable('getInstance');
		}

		function hotRenderPengajuanCutiHistory(instance, td, row, col, prop, value, cellProperties) {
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

			var statusVerif = instance.getDataAtRowProp(row, 'KODE_STATUS_VERIF');
			var statusVerifPj = instance.getDataAtRowProp(row, 'KODE_STATUS_VERIF_PJ');
			var isSignedAtasanLangsung = instance.getDataAtRowProp(row, 'IS_SIGNED_ATASAN_LANGSUNG');
			var statusBatal = instance.getDataAtRowProp(row, 'STATUS_BATAL');

			if (statusVerif == '0') {
				if (statusVerifPj == '1') {
					td.style.backgroundColor = '#E5EC8A';
					
					if (isSignedAtasanLangsung == '1') {
						td.style.backgroundColor = '#F3B664';
					}
				} else {
					td.style.backgroundColor = '#5BC0DE';
				}
			} else if (statusVerif == '1') {
				td.style.backgroundColor = '#0FE09A';
			} else if (statusVerif == '2') {
				td.style.backgroundColor = '#BD362F';
			}

			if (statusBatal == 'true') {
				td.style.backgroundColor = '#E3B7EB';
			}
			;
			if (prop == 'BATAL') {
				var $icon = '<i class="fa fa-lg fa-undo"></i> Batal';
				$(td).empty().append($icon);
				$(td).css('cursor', 'pointer');

				// tidak batal dan belum diverifikasi
				if (statusBatal == 'false' && statusVerifPj == '0') {
					$(td).addClass('btn-danger');
				}

			}

			if (prop == 'CETAK_PDF') {
				var $icon = '<i class="fa fa-lg fa-print"></i> PDF';
				$(td).empty().append($icon);
				$(td).css('cursor', 'pointer');
				var statusBatal = instance.getDataAtRowProp(row, 'STATUS_BATAL');
				var statusVerifPj = instance.getDataAtRowProp(row, 'KODE_STATUS_VERIF_PJ');

				// if (statusBatal == 'false' && statusVerifPj == '1') {
				if (statusBatal == 'false') {
					$(td).addClass('btn-warning');
				}

			}

			if (prop == 'TTD') {
				var $icon = '<i class="fa fa-lg fa-check-circle"></i> E-SIGN';
				$(td).empty().append($icon);
				$(td).css('cursor', 'pointer');
				var statusBatal = instance.getDataAtRowProp(row, 'STATUS_BATAL');
				var statusVerifPj = instance.getDataAtRowProp(row, 'KODE_STATUS_VERIF_PJ');
				var statusTtd = instance.getDataAtRowProp(row, 'IS_SIGNED')
				let kodeJenisCuti = instance.getDataAtRowProp(row, 'KODE_JENIS_CUTI')
				let isCutiTanpaEsign = (arrCutiTanpaEsign.indexOf(kodeJenisCuti) > -1) && (arrStatusPegTanpaEsign.indexOf(gStatusPegawai) > -1);

				if ((statusBatal == 'false' && statusVerifPj == '0' && statusTtd == '0') && !isCutiTanpaEsign) {
					$(td).addClass('btn-primary');
				}

			}

			$(td).on('dblclick', function (e) {
				var selected = instance.getSelected()
					, currentRow = selected[0]
					, currentCol = selected[1]
					, currentProp = instance.colToProp(currentCol)
					, kodePegawai = instance.getDataAtRowProp(currentRow, 'KODE_PEGAWAI')
					, kodeTrans = instance.getDataAtRowProp(currentRow, 'TR_ID')
					, statusBatal = instance.getDataAtRowProp(currentRow, 'STATUS_BATAL')
					, statusVerifPj = instance.getDataAtRowProp(currentRow, 'KODE_STATUS_VERIF')
					, statusTtd = instance.getDataAtRowProp(currentRow, 'IS_SIGNED')
					;

				if (currentProp != 'BATAL') {
					// if ((statusBatal == 'false' && statusVerifPj == '0') || isUserSupervisorCuti) {
					// if (statusBatal == 'false' && statusVerifPj == '0' && statusTtd == '0') {
					if (statusBatal == 'false' && statusVerifPj == '0') {
						$('#hiddenKodeTrans').val(kodeTrans);
						setDataUsulanToFormPengajuanCuti(kodeTrans, kodePegawai);
					}
				}
				e.stopImmediatePropagation();
			});

			$(td).on('click', function (e) {
				var selected = instance.getSelected()
					, currentRow = selected[0]
					, currentCol = selected[1]
					, currentProp = instance.colToProp(currentCol)
					, kodePegawai = instance.getDataAtRowProp(currentRow, 'KODE_PEGAWAI')
					, kodeTrans = instance.getDataAtRowProp(currentRow, 'TR_ID')
					;

				if (currentProp == 'BATAL') {
					var statusBatal = instance.getDataAtRowProp(currentRow, 'STATUS_BATAL')
						, statusVerif = instance.getDataAtRowProp(currentRow, 'KODE_STATUS_VERIF')
						, statusVerifPj = instance.getDataAtRowProp(currentRow, 'KODE_STATUS_VERIF_PJ')
						;

					// tidak batal dan belum diverifikasi
					if (statusBatal == 'false' && statusVerifPj == '0') {
						clearFields('frmBatalUsulanCuti');

						$('#hiddenKodeTransBatal').val(kodeTrans);
						$('#mdlBatalUsulanCuti').modal('show');
					}

				}

				if (currentProp == 'CETAK_PDF') {
					var trId = instance.getDataAtRowProp(currentRow, 'TR_ID')
					var statusBatal = instance.getDataAtRowProp(currentRow, 'STATUS_BATAL');
					var statusVerifPj = instance.getDataAtRowProp(currentRow, 'KODE_STATUS_VERIF_PJ');
					;
					;
					// tidak batal
					// if (statusBatal == 'false' && statusVerifPj == '1') {
					if (statusBatal == 'false') {
					window.open('<?php echo site_url('sdm/trans_approval_cuti/printPdf'); ?>?trId=' + trId, "PrintWindow", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					}

				}

				if (currentProp == 'TTD') {
					var trId = instance.getDataAtRowProp(currentRow, 'TR_ID')
					var statusBatal = instance.getDataAtRowProp(currentRow, 'STATUS_BATAL')
						, statusVerif = instance.getDataAtRowProp(currentRow, 'KODE_STATUS_VERIF')
						, statusVerifPj = instance.getDataAtRowProp(currentRow, 'KODE_STATUS_VERIF_PJ')
						, statusTtd = instance.getDataAtRowProp(currentRow, 'IS_SIGNED')
						;

					let kodeJenisCuti = instance.getDataAtRowProp(row, 'KODE_JENIS_CUTI')
					let isCutiTanpaEsign = (arrCutiTanpaEsign.indexOf(kodeJenisCuti) > -1) && (arrStatusPegTanpaEsign.indexOf(gStatusPegawai) > -1);
					// tidak batal dan belum diverifikasi
					if ((statusBatal == 'false' && statusVerifPj == '0' && statusTtd == '0') && !isCutiTanpaEsign) {
						let dataTtd = {
							tipeTtd: 'ttdUlang',
							trId: trId
						};

						$('#btnConfirmPassphrase').data(dataTtd);
						$('#mdlPassphrase').modal('show');
					}

				}

				e.stopImmediatePropagation();
			});
		}

		function setDataUsulanToFormPengajuanCuti(kodeTrans, kodePegawai) {

			$.ajax({
				url: '<?php echo site_url('sdm/trans_approval_cuti/loadDataPegawaiUsulCutiById'); ?>',
				type: 'post',
				dataType: 'json',
				data: {
					kodeTrans: kodeTrans,
					kodePegawai: kodePegawai
				},
				beforeSend: function () {
					showLoadingNotification("Sedang menghubungi server. Mohon tunggu..");
				},
				success: function (response) {
					// grabbed from assets/global/global-function.js
					clearFields('frmPengajuanCuti', '#inputTanggalAwal, #inputTanggalAkhir');
					enableForm('frmPengajuanCuti');
					enableDatetimePicker('#frmPengajuanCuti');
					// reset gTrIdHapusDokumen
					gTrIdHapusDokumen = [];

					if (response.data) {
						var data = response.data;
						$('#hiddenKodeTrans').val(data.TR_ID);
						$('#hiddenKodePegawai').val(data.KODE_PEGAWAI);
						$('#inputNamaPegawai').val(data.NAMA_PEGAWAI);
						$('#inputPinHandKey').val(data.PIN_HANDKEY);
						$('#inputNip').val(data.NIP);

						$('#inputTanggalAwal').val(data.TANGGAL_MULAI);
						$('#inputTanggalAkhir').val(data.TANGGAL_SELESAI);

						$('#selectRefJenisCuti').val(data.KODE_CUTI);
						let extData = response.ext;

						$('#inputAmbilCuti').val(extData.jumlahAmbilCuti);
						$('#inputAlamatCuti').val(data.ALAMAT_CUTI);

						// if (data.STATUS_VERIF != '1' || isUserSupervisorCuti) {
						if (data.STATUS_VERIF != '1' ) {
							$('#btnSimpanFrmCuti').prop('disabled', false);
							$('#btnBatalFrmCuti').prop('disabled', false);
						} else {

							$('#btnSimpanFrmCuti').prop('disabled', true);
							$('#btnBatalFrmCuti').prop('disabled', true);
						}

						$.when(onChangeRefJenisCuti({kodeAlasanCuti: data.KODE_ALASAN_CUTI})).then(function(deferredData, textStatus, jqXHR) {

							// set keterangan setelah on change refJenisCuti
							$('#inputKeteranganCuti').val(data.KETERANGAN);
							let optionJenisDokumen = deferredData.jenisDokumen;

							if(data.NAMA_FILE) {
								_mLampiran.emptyTblLampiran();

								$.each(response.dataLampiran, function(i, val) {
									_mLampiran.addRow({optionJenisDokumen: optionJenisDokumen});

									let $currentRow = _mLampiran.tblLampiranCuti.find('tr').eq(i);

									$currentRow.find('.trIdDokumen').val(val.TR_ID_FILE);
									$currentRow.find('.jenisDokumen').val(val.KODE_JENIS_DOKUMEN);
									$currentRow.find('.kodeLampiranCuti').removeAttr('required');
									
									let namaFileLampiranCuti = val.NAMA_FILE;
									let imgSrc = '<?php echo site_url('sdm/trans_approval_cuti/getLampiranCuti'); ?>?namaFile=' + namaFileLampiranCuti + '&r=' + Math.random();
									let paramsImg = {src: imgSrc};
									
									setGambarLampiranCuti($currentRow, paramsImg);
								});
							} else {
								_mLampiran.initLampiranCuti();
								let isLampiranRequired = $('#selectRefJenisCuti option:selected').data('lampiranRequired');

								if(isLampiranRequired == '1') {
									_mLampiran.emptyTblLampiran();
									_mLampiran.addRow({optionJenisDokumen: optionJenisDokumen});
									
								}								
							}

							// set sip dokter
							if(data.NAMA_DOKTER) {
								$('#namaDokterSKD').val(data.NAMA_DOKTER);
							}

							if(data.NO_SIP_DOKTER) {
								$('#noSipDokterSKD').val(data.NO_SIP_DOKTER);
							}
						});

						// load data perhitungan sisa hak cuti
						ajaxLoadSisaHakCuti();

					} else {
						bootbox.alert(response.msg);
					}
				},
				error: function () {
					bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
				},
				complete: function () {
					hideLoadingNotification();
				}
			});
		}

		$(document).on('click', '#btnMdlCariPegawai', function () {
			clearFields('frmCariPegawai');
			$tblCariPegawai.clear().draw();
			$('#mdlCariPegawai').modal('show');
		});

		$('#mdlCariPegawai').on('shown', function () {
			// re-adjust the columns
			$tblCariPegawai.columns.adjust();
			$('#inputNamaCariDataPegawai').focus();
		});

		$('input, textarea, select', '#frmCariPegawai').on({
			'keypress': function (event) {
				if (event.keyCode == 13) {
					$('#btnSubmitCariDataPegawai').click();
				}
			},
			'focus': function (event) {
				var $this = $(this);
				$this.closest('tr').find('td:first').find('input:radio').prop('checked', true);
			}
		});

		$(document).on('click', '#btnSubmitCariDataPegawai', function () {
			showLoadingNotification();

			$tblCariPegawai.ajax.reload(function () {
			hideLoadingNotification();
			});
		});

		var $tblCariPegawai = $('#tblCariPegawai').DataTable({
			scrollY: "460px",
			//scrollX: true,
			//scrollCollapse: true,
			paging: false,
			dom: 't',
			ajax: {
			url: '<?php echo site_url('sdm/trans_pengajuan_cuti/listPegawaiAktif'); ?>',
			type: 'post',
			data: function () {
				var postObj = $('#frmCariPegawai').serializeObject();

				return postObj;
			}
			},
			columns: [
			// {
			// 	data: null,
			// 	title: 'Ambil',
			// 	render: function (data, type, full, meta) {
			// 		return '<input type="checkbox" class="selectPesertaTblCariPegawai">';
			// 	},
			// 	orderable: false
			// },
			{data: "nama", title: "Nama Pegawai"},
			{data: "nip", title: "<?=strtoupper(LABEL_NIP)?>"},
			{data: "satuan_kerja", title: "Satuan Kerja"},
			{
				data: null,
				title: '',
				className: 'nowrap',
				render: function (data, type, full, meta) {
				return '<button type="button" class="btn btn-success selectCariPegawai"><i class="fa fa-lg fa-check"></i> Ambil</button>';
				},
				orderable: false
			},
			]
		});

		$(document).on('click', '.selectCariPegawai', function () {
			var $this = $(this);
			var $currentTr = $this.closest('tr');
			$('#mdlCariPegawai').modal('hide');
			var paramsObj = {};

			var selectedPegawai = $tblCariPegawai.row($currentTr).data();
			$.extend(paramsObj, selectedPegawai);
			initFormPengajuanCuti(paramsObj);
			enableDatetimePicker('#frmPengajuanCuti');
			enableForm('frmPengajuanCuti');
			onChangeRefJenisCuti();
			$('#btnCariPengajuanCutiHistory').click();
		});

		$(document).on('keydown', '.kodeLampiranCuti', function (event) { 
			let $this = $(this);
			let $currentRow = $this.closest('tr');
			
			if (event.keyCode == 13) {
				if($this.val()) {
					setGambarLampiranCuti($currentRow);
				}
				
				event.stopImmediatePropagation();
			}
		});

		$(document).on('change', '.kodeLampiranCuti', function(event) {
			let $this = $(this);
			let $currentRow = $this.closest('tr');

			setGambarLampiranCuti($currentRow);
			event.stopImmediatePropagation();
		});
		
		$(document).on('click', '.btnPreviewLampiranCuti', function (event) {
			let $currentTr = $(this).closest('tr');
			let kodeLampiranCuti = $currentTr.find('.kodeLampiranCuti');
			
			if(kodeLampiranCuti.val()) {
				setGambarLampiranCuti($currentTr);
			}
			event.stopImmediatePropagation();
		});
		
		$(document).on('change', '#selectRefJenisCuti', function() {
			onChangeRefJenisCuti();
		});

		$(document).on('click', '#btnTambahLampiran', function() {
			_mLampiran.addRow();
		});

		$(document).on('click', '#tblLampiranCuti .btnHapusLampiran', function() {
			var $this = this;
			_mLampiran.removeRow($this);
		});

		$(document).on('change', '#selectRefAlasanCuti', function() {
			let $selectedOpt = $(this).find('option:selected');
			let text = $selectedOpt.text();

			$('#inputKeteranganCuti').val(text);
		});


	}); // end of document ready

	function ajaxLoadSisaHakCuti() {
		$.ajax({
			url: '<?php echo site_url('sdm/trans_pengajuan_cuti/loadSisaHakCutiById'); ?>',
			type: 'post',
			dataType: 'json',
			data: {
			kodePegawai: $('#hiddenKodePegawai').val()
			},
			beforeSend: function () {
				hideLoadingNotification('Sedang meminta data. Mohon tunggu..');
			},
			success: function (response) {
				var totalSisaCutiTahunan = (typeof response.sisaCutiTahunan.totalSisaCuti !== 'undefined') ? response.sisaCutiTahunan.totalSisaCuti : 0;
				$('#inputAmbilCutiTahunan').val(response.ambilCutiTahunan);
				$('#inputHakCutiTahunan').val(response.hakCutiTahunan);
				$('#inputSisaCutiTahunan').val(totalSisaCutiTahunan);

				var totalSisaCutiBersama = (typeof response.sisaCutiBersama.totalSisaCuti !== 'undefined') ? response.sisaCutiBersama.totalSisaCuti : 0;
				$('#inputAmbilCutiBersama').val(response.ambilCutiBersama);
				$('#inputHakCutiBersama').val(response.hakCutiBersama);
				$('#inputSisaCutiBersama').val(totalSisaCutiBersama);
			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
			},
			complete: function () {
				hideLoadingNotification();
			}
		});
	}

	function disableDatetimePicker(selector) {
		$(selector).find('div.date').each(function (i, val) {
			$(val).datetimepicker('disable');
		});
	}

	function enableDatetimePicker(selector) {
		$(selector).find('div.date').each(function (i, val) {
			$(val).datetimepicker('enable');
		});
	}

	let ajaxLoadCutiDiambilByParams = null;
	function onChangeTanggalCuti(tanggalAwal, tanggalAkhir) {
		if(ajaxLoadCutiDiambilByParams) {
			ajaxLoadCutiDiambilByParams.abort();
		}

		if (tanggalAwal && tanggalAkhir) {
			ajaxLoadCutiDiambilByParams = $.ajax({
				url: '<?php echo site_url('sdm/trans_pengajuan_cuti/loadCutiDiambilByParams'); ?>',
				type: 'post',
				dataType: 'json',
				data: {
					kodePegawai: $('#hiddenKodePegawai').val(),
					tanggalAwal: tanggalAwal,
					tanggalAkhir: tanggalAkhir
				},
				beforeSend: function () {
					showLoadingNotification("Sedang memuat data. Mohon tunggu..");
				},
				success: function (response) {
					if (response.status) {
						$('#inputAmbilCuti').val(response.jumlahAmbilCuti);
					} else {
						$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
						bootbox.alert(response.msg);
					}
				},
				error: function () {
					//bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
				},
				complete: function () {
					hideLoadingNotification();
				}
			});
		}

	}

	// FILE/DOKUMEN PENDUKUNG CUTI
	let gAjScanned = null;
	function setGambarLampiranCuti($currentRowElm, params) {
		var imgSrc = '';
		if(typeof params !== 'undefined' && typeof params.src !== 'undefined') {
			imgSrc = params.src;
			$currentRowElm.find('img.imgLampiranCutiThumb').prop('src', imgSrc);
		} else {
			var kodeGambar = $currentRowElm.find('.kodeLampiranCuti').val();
			if(gAjScanned) {
				gAjScanned.abort();
			}
			
			gAjScanned = $.ajax({
				url: '<?php echo site_url('emr/ajax/scanned'); ?>/' + kodeGambar + '/json',
				type: 'post',
				dataType: 'json',
				data: {},
				beforeSend: function() {
					showLoadingNotification();
				},
				success: function(response) {
					if(!response.status) {
						let msg = "<b>" + response.message + "</b>";
						msg += "<br>Pastikan kode scan yang Anda masukkan sudah benar.";
						bootbox.alert(msg);

						$('#btnSimpanFrmCuti').prop('disabled', true);

						return false;
					} else {
						$('#btnSimpanFrmCuti').prop('disabled', false);
					}
				},
				error: function(jqXHR) {
				},
				complete: function() {
					imgSrc = '<?php echo site_url('emr/ajax/scanned'); ?>/' + kodeGambar + '?r=' + Math.random();
					$currentRowElm.find('img.imgLampiranCutiThumb').prop('src', imgSrc);
					hideLoadingNotification();

					// reset gAjScanned
					gAjScanned = null;
				}
			});
		}
	}
	
	function onChangeRefJenisCuti(params) {
		var $selectedJenisCuti = $('#selectRefJenisCuti option:selected');
		var isLampiranRequired = $selectedJenisCuti.data('lampiranRequired');
		var isSipDokterRequired = $selectedJenisCuti.data('sipDokterRequired');
		var kodeTransIdUsulanCuti = $('#hiddenKodeTrans').val();
		
		if(typeof isLampiranRequired !== 'undefined' && isLampiranRequired == '1') {
			// jika kodeTransIdUsulanCuti kosong / proses insert, aktifkan required
			if(!kodeTransIdUsulanCuti) {
				$('.trIdDokumen').prop('disabled', false);
				$('.kodeLampiranCuti').prop('disabled', false);

				<?php  //cuti sakit 1 hari tidak wajib upload lampiran cuti ?>
				/*if($('#selectRefJenisCuti').val() == '<?= RSA_CUTI_SAKIT; ?>' && $('#inputAmbilCuti').val() == '1') {
					$('.kodeLampiranCuti').prop('required', false);
				} else {
					$('.kodeLampiranCuti').prop('required', true);
				}*/
				
				$('.kodeLampiranCuti').prop('required', true);
				$('.btnPreviewLampiranCuti').prop('disabled', false);
			} else {
				// jika proses update, abaikan set required lampiran file
				$('.kodeLampiranCuti').removeAttr('required');
				$('.kodeLampiranCuti').prop('disabled', false);
				$('.trIdDokumen').prop('disabled', false);
			}

			$('.jenisDokumen').prop('disabled', false);
			$('.jenisDokumen').attr('required', true);
			$('#btnTambahLampiran').prop('disabled', false);

			// set field sip dokter
			_mLampiran.emptyTblSipDokter();
			if(isSipDokterRequired == '1') {
				_mLampiran.addFieldSipDokter();
				if(!kodeTransIdUsulanCuti) {
					$('#namaDokterSKD').prop('required', true);
					$('#noSipDokterSKD').prop('required', true);
				} else {
					$('#namaDokterSKD').removeAttr('required');
					$('#noSipDokterSKD').removeAttr('required');
				}

			}


		} else {
			// $('.trIdDokumen').val('');
			// $('.trIdDokumen').prop('disabled', true);
			// $('.kodeLampiranCuti').val('');
			// $('.kodeLampiranCuti').prop('disabled', true);
			// $('.kodeLampiranCuti').removeAttr('required');
			// $('.btnPreviewLampiranCuti').prop('disabled', true);

			// $('.jenisDokumen').prop('disabled', true);
			// $('.jenisDokumen').removeAttr('required');
			// $('#btnTambahLampiran').prop('disabled', true);

			_mLampiran.initLampiranCuti();
		}

		var data = $('#frmPengajuanCuti').serializeObject();
		return $.ajax({
			url: '<?php echo site_url('sdm/trans_pengajuan_cuti/loadAlasanJenisDokumenByJenisCuti'); ?>',
			type: 'post',
			dataType: 'json',
			data: data,
			beforeSend: function () {
				$('#loadingAlasanCuti').show();
			},
			success: function (response) {
				var options = jsonToOptions(response.alasan);
				var $selectRefAlasanCuti = $('#selectRefAlasanCuti');
				$selectRefAlasanCuti.empty();
				$selectRefAlasanCuti.html(options);
				if(typeof params !== 'undefined' && typeof params.kodeAlasanCuti) {
					$selectRefAlasanCuti.val(params.kodeAlasanCuti);
				}

				let textAlasanCuti = $selectRefAlasanCuti.find('option:selected').text();
				$('#inputKeteranganCuti').val(textAlasanCuti);

				var options = jsonToOptions(response.jenisDokumen);
				var $selectJenisDokumen = $('.jenisDokumen');
				$selectJenisDokumen.empty();
				$selectJenisDokumen.html(options);
				if(typeof params !== 'undefined' && typeof params.kodeJenisDokumen) {
					$selectJenisDokumen.val(params.kodeJenisDokumen);
				}
			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat menghubungi server. Untuk bantuan, silakan hubungi administrator.");
			},
			complete: function () {
				$('#loadingAlasanCuti').hide();
			}
		});
	}

	let mLampiran = function() {
		let self = this;
		let $tblLampiranCuti = $('#tblLampiranCuti');
		this.tblLampiranCuti = $tblLampiranCuti;
		let $tblSipDokter = $('#tblSipDokter');
		this.tblSipDokter = $tblSipDokter;

		this.strElmLampiranCuti = function () {
			let html = "";
			html +='<tr class="rowLampiran">';
			html +='	<td style="white-space: nowrap; height: 85px;">Jenis Dokumen</td>';
			html +='	<td style="white-space: nowrap;">';
			html +='		<div class="input-append">';
			html +='			<input type="hidden" name="trIdDokumen[]" class="trIdDokumen">';
			html +='			<select name="jenisDokumen[]" class="jenisDokumen" style="width: 195px;">';
			html +='				<option value="">--</option>';
			html +='			</select>';
			html +='		</div>';
			html +='		<div>';
			html +='			<input type="text"  name="kodeLampiranCuti[]" class="input-medium kodeLampiranCuti" data-placement="bottom" placeholder="File Lampiran (kode scan**)">';
			html +='			<button type="button" class="btn btn-info btnPreviewLampiranCuti" title="Preview Lampiran"><i class="fa fa-lg fa-check-circle"></i></button>';
			html +='		</div>';
			html +='	</td>';
			html +='	<td style="text-align: center; vertical-align: middle;">';
			html +='		<img class="imgLampiranCutiThumb" src="<?php echo base_url('assets/img/no-image-found.jpg'); ?>" style="width: 80px;">';
			html +='	</td>';
			html +='	<td class="btnHapusLampiran" style="text-align: center; vertical-align: middle; cursor: pointer;">';
			html +='		<i class="fa fa-lg fa-trash"></i>';
			html +='	</td>';
			html +='</tr>';

			return html;
		};

		this.addRow = function (params) {
			let elmRowLampiran = $tblLampiranCuti.find('tr.rowLampiran:first');
			let optionJenisDokumen = '';

			if(typeof params !== 'undefined' && typeof params.optionJenisDokumen !== 'undefined') {
				optionJenisDokumen = jsonToOptions(params.optionJenisDokumen);
			} else {	
				elmRowLampiran.find('.jenisDokumen option').each(function(i, elm) { 
					optionJenisDokumen += '<option value="' + $(elm).val() + '">' + $(elm).text() + '</option>'; 
				});
			}

			$tblLampiranCuti.append(self.strElmLampiranCuti);
			$tblLampiranCuti.find('tr.rowLampiran:last').find('.jenisDokumen').prop('required', true);
			$tblLampiranCuti.find('tr.rowLampiran:last').find('.jenisDokumen').empty().append(optionJenisDokumen);

			$tblLampiranCuti.find('tr.rowLampiran:last').find('.kodeLampiranCuti').prop('required', true);
			$tblLampiranCuti.find('tr.rowLampiran:last').find('.btnHapusLampiran').addClass("btn-danger");
		};

		this.removeRow = function(currentBtn) {
			let numRows = $tblLampiranCuti.find('tr').length;
			if(numRows > 1) {
				bootbox.confirm("Apakah Anda yakin akan menghapus baris lampiran yang telah dipilih?", function(confirm) {
					if(confirm) {
						let $currentTr = $(currentBtn).closest('tr');
						
						// set gTrIdHapusDokumen
						gTrIdHapusDokumen.push($currentTr.find('.trIdDokumen').val());
						// remove row
						$currentTr.remove();
					}
				});
			} else {
				bootbox.alert("Tidak dapat menghapus baris pertama file lampiran.");
			}
		};

		this.emptyTblLampiran = function() {
			$tblLampiranCuti.empty();
		};

		this.initLampiranCuti = function() {
			self.emptyTblLampiran();
			self.addRow();
			self.emptyTblSipDokter();
			$tblLampiranCuti.find('input, select, button').prop('disabled', true);
			$('#btnTambahLampiran').prop('disabled', true);
		};

		this.addFieldSipDokter = function() {
			$tblSipDokter.append(self.strElmSipDokter);
			$tblSipDokter.show();
		};

		this.emptyTblSipDokter = function() {
			$tblSipDokter.empty();
			$tblSipDokter.hide();
		};		

		this.strElmSipDokter = function() {
			let html = "";
			html +='<tr class="rowSipDokter">';
			html +='	<td style="white-space: nowrap;">Nama Dokter</td>';
			html +='	<td style="white-space: nowrap;">';
			html +='		<input type="text" id="namaDokterSKD" name="namaDokterSKD" class="input-medium" data-placement="bottom" placeholder="Nama Dokter">';
			html +='	</td>';
			html +='</tr>';
			html +='<tr class="rowSipDokter">';
			html +='	<td style="white-space: nowrap;">No. SIP</td>';
			html +='	<td style="white-space: nowrap;">';
			html +='		<input type="text" id="noSipDokterSKD" name="noSipDokterSKD" class="input-medium" data-placement="bottom" placeholder="No. SIP Dokter">';
			html +='	</td>';
			html +='</tr>';

			return html;
		}
	};

	let _mLampiran = new mLampiran;

</script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>