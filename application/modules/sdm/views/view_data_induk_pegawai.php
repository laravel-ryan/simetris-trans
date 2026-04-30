<link rel="stylesheet" href="<?php echo base_url('assets/css/croppie.css'); ?>">
<style type="text/css">
.input-append .add-on, .input-prepend .add-on{
	text-align: left;      
	margin-top: 0px;
}
.input-append .active, .input-prepend .active{
	background-color: #eeeeee;
	border-color: #ccc;	
}
.input-append, .input-prepend{
	margin-bottom: 3px;
}
/*mdlAlasanPenonaktifan style*/
.add-on-custom-w {
    width: 100px !important;
    text-align: right !important;
}
.add-on-custom-w2 {
    width: 140px !important;
    text-align: right !important;
}
.input-date {
    width: 179px;
}
form#frmAlasanPenonaktifan .add-on-textarea {
    height: 55px;
}
</style>
<!--BEGIN NOTIFIKASI MODAL-->
<div id="notifikasi" class="alert hide">
	<button type="button" class="close" data-dismiss="alert">&times;</button>
	<h4><p id="notifJudul"></p></h4>
	<p id="notifTeks"></p>
</div>
<!--END OF NOTIFIKASI MODAL-->
<form id="frmMstPegawai" class="form-horizontal">

	<input type="hidden" id="requestedPage" value="view">

	<!--FORM -->
	<div id="formPage">
		<!--action control-->
		<input type="hidden" id="inputAksi" name="aksi" value="create">
		<input type="hidden" id="inputKodePegawai" name="kodePegawai">

		<!-- <div class="row-fluid">
			<div class="span12">
				<?php
				$this->load->view('view_group_foto_remake');
				?>
			</div>
		</div> -->
		<div class="row-fluid">
			<div class="span6">
				<?php
					
					$this->load->view('view_group_data_kepegawaian_remake');

				?>
			</div>
			<div class="span6">
				<strong>Data Alamat</strong>
				<?php
				$this->load->view('view_group_data_alamat_remake');
				?>
			</div>
		</div>
		<hr />
		<div class="row-fluid">
			<div class="span6">
				<strong>Data Pribadi</strong>
				<?php $this->load->view('view_group_data_pribadi_remake'); ?>
				<hr />
				<strong>Informasi Rekening</strong>
				<?php $this->load->view('view_group_data_rekening_remake'); ?>
				<hr />
				<?php $this->load->view('view_group_data_induk_lain_lain_remake'); ?>
			</div>
			<div class="span6">
				<strong>Data Fisik</strong>
				<?php $this->load->view('view_group_data_fisik_remake'); ?>
				<hr />
				<strong>Data Medis</strong>
				<?php $this->load->view('view_group_data_medis_remake'); ?>
			</div>
		</div>
		<hr />
		<div class="row-fluid">
			<div class="span12 text-center">
				<div class="btn-group">
					<button class="btn btn-success" type="button" id="btnSimpanDataIndukPegawai"><i class="icon-download-alt"></i> Simpan</button>
					<button class="btn btn-warning" type="button" id="btnUbahDataIndukPegawai"><i class="icon-edit"></i> Ubah</button>
					<button class="btn btn-primary" type="button" id="btnHistoryUbahPegawai"><i class="icon-hdd"></i> History Ubah</button>
					<button class="btn btn-info" type="button" id="btnCetakRiwayatPegawai"><i class="icon-print"></i> Riwayat</button>
					<button class="btn btn-danger" type="button" id="btnHistoryPenonaktifanPegawai"><i class="icon-hdd"></i> Riwayat Penonaktifan</button>
				</div>
			</div>
		</div>
	</div>
</form>

<!-- MODAL SIP DOKTER -->
<div id="mdlSkSipDokter" class="modal hide fade modal-extra-width init-top" tabindex="-1" role="dialog" aria-labelledby="mdlSkSipDokterLabel" aria-hidden="true" data-keyboard="false">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlSkSipDokterLabel">SK SIP Dokter</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<h4 style="padding-top: 5px;">SK SURAT IJIN PRAKTEK DOKTER</h4>
			<?php $this->load->view('sdm/view_frm_sk_sip_dokter_viaDataIndukPegawai'); ?>
			<div class="row-fluid wrapper-judul">
				<h4 class="judul">Histori SIP Dokter</h4>
			</div>
			<div class="span12" style="margin-left: 0px;">
				<div id="htContentSipDokterViaDIP"></div>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div>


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

<!-- MODAL ALASAN PENONAKTIFAN -->
<div id="mdlAlasanPenonaktifan" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlAlasanPenonaktifanLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
       	<!-- <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button> -->
        <h3 id="mdlAlasanPenonaktifanLabel">Form Alasan Penonaktifan</h3>
    </div>
    <div class="modal-body">
        <form id="frmAlasanPenonaktifan" method="POST" action="#">
            <table>
                <tbody>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Alasan Penonaktifan</span>
                                <?php dropdownRefNonaktifPegawai('id="selectAlasanPenonaktifan" name="alasanPenonaktifan"', true); ?>
                            </div>

                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2 add-on-textarea">Keterangan</span>
                            	<textarea name="keteranganPenonaktifan" id="keteranganPenonaktifan" style="resize: none; height: 55px;"></textarea>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Tgl Mulai</span>
                                <div id="divTglMulai" class="input-append date">
                                    <input class="input-date" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" name="tglMulaiPenonaktifan" id="tglMulaiPenonaktifan" data-placement="bottom">
                                    <span class="add-on">
                                        <i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
                                    </span>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">No Surat</span>
                                <input type="text" name="noSuratPenonaktifan" id="noSuratPenonaktifan">
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">File Surat</span>
                            	<input type="file" id="fileSuratPenonaktifan" name="fileSuratPenonaktifan">
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-prepend"><span class="add-on add-on-custom-w2">Status Aktif Pegawai</span>
                            	  <label style="display: inline-block; margin-left: 5px; padding-top: 3px;" class="checkbox">
								    <input type="checkbox" id="statusAktifPegawai" name="statusAktifPegawai"> Otomatis di non aktifkan
								  </label>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </form>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiPenonaktifan">
            <button id="btnBatalPenonaktifan" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
            <button id="btnSimpanPenonaktifan" class="btn btn-success">Simpan</button>
        </div>
    </div>
</div>
<!-- EOL MODAL ALASAN PENONAKTIFAN -->

<div id="mdlRiwayatUbahPegawai" class="modal hide fade modal-extra-width init-top" tabindex="-1" role="dialog" aria-labelledby="mdlRiwayatUbahPegawaiLabel" aria-hidden="true" data-keyboard="false">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlRiwayatUbahPegawaiLabel">Detail Riwayat Data Pegawai</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<div id="wrapperHotContentRiwayatUbahPegawai" class="span6">
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">RIWAYAT PERUBAHAN</h4>
					<span id="loadingRiwayatDataPegawai" class="fa fa-2x fa-spinner fa-spin" style="display: none;"></span>
				</div>
				<div id="hotContentRiwayatUbahPegawai"></div>
			</div>
			<div id="wrapperHotContentRiwayatUbahPegawaiDetail" class="span6">
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">DETAIL RIWAYAT PERUBAHAN</h4>
					<span id="loadingRiwayatDataPegawaiDetail"class="fa fa-2x fa-spinner fa-spin" style="display: none;"></span>
				</div>
				<div id="hotContentRiwayatUbahPegawaiDetail"></div>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div>

<!-- MODAL HISTORY PENONAKTIFAN -->
<div id="mdlHistoryPenonaktifanPegawai" class="modal hide fade modal-extra-width init-top" tabindex="-1" role="dialog" aria-labelledby="mdlHistoryPenonaktifanPegawaiLabel" aria-hidden="true" data-keyboard="false">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlHistoryPenonaktifanPegawaiLabel">History Penonaktifan Pegawai</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<div id="wrapperHotContentRiwayatUbahPegawai" class="span12">
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">RIWAYAT PENONAKTIFAN</h4>
					<span id="loadingHistoryPenonaktifanPegawai" class="fa fa-2x fa-spinner fa-spin" style="display: none;"></span>
				</div>
				<div id="hotContentHistoryPenonaktifanPegawai"></div>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div>

<!-- MODAL ALASAN PENONAKTIFAN -->
<div id="mdlKonfirmaiSipStr" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlKonfirmaiSipStrLabel" aria-hidden="true" data-keyboard="false" data-backdrop="static">
    <div class="modal-header">
       	<!-- <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button> -->
        <h3 id="mdlKonfirmaiSipStrLabel">Konfirmasi Penonaktifan SIP dan STR</h3>
    </div>
    <div class="modal-body">
    	<div id="wKonfStr">
    		
    	</div>
    	<div id="wKonfSip">
    		
    	</div>
    	<hr />
    	<div>
			<form id="frmKonfirmasiSipStr">
			  	
			</form>
    	</div>
    </div>
    <div class="modal-footer">
        <div id="containerBtnAksiKonfirmasiSipStr">
            <button id="btnBatalKonfirmasiSipStr" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
            <button id="btnSimpanKonfirmasiSipStr" class="btn btn-success">Lanjutkan Simpan</button>
        </div>
    </div>
</div>
<!-- EOL MODAL ALASAN PENONAKTIFAN -->

<script type="text/javascript" src="<?php echo base_url('assets/js/croppie.js'); ?>"></script>
<script type="text/javascript">
	var $requestedPage = $('#requestedPage');

	var $hotContentRiwayatUbahPegawai = $('#hotContentRiwayatUbahPegawai'),
		// $hotInstanceRiwayatUbahPegawai = $hotContentRiwayatUbahPegawai.handsontable('getInstance'),
		$hotContentRiwayatUbahPegawaiDetail = $('#hotContentRiwayatUbahPegawaiDetail');
		$hotContentHistoryPenonaktifanPegawai = $('#hotContentHistoryPenonaktifanPegawai');
		// $hotInstanceRiwayatUbahPegawaiDetail = $hotContentRiwayatUbahPegawaiDetail.handsontable('getInstance');
	$(document).ready(function () {

		$htContentSipDokterViaDIP = $('#htContentSipDokterViaDIP');
		$htInstanceSipDokterViaDIP = $htContentSipDokterViaDIP.handsontable('getInstance');
		initTableSipDokterViaDIP();
		//disable form Data Induk Pegawai
		disableForm('frmMstPegawai');
		disableButton('frmMstPegawai');
		initTableRiwayatUbahPegawai();
		initTableRiwayatUbahPegawaiDetail();
		initTableHistoryPenonaktifanPegawai();

		/***************************************************************************
		 * ACTION BUTTONS
		 ***************************************************************************/

		$('#btnHistoryUbahPegawai').on('click', function(e) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadRiwayatDataPegawai'); ?>',
				type: 'post',
				dataType: 'json',
				data: {
					kodePegawai: kodePegawai
				},
				beforeSend: function () {
					$('#loadingRiwayatDataPegawai').show();
				},
				success: function (response) {
					$hotInstanceRiwayatUbahPegawai.loadData(response.data);
				},
				error: function () {
					bootbox.alert('Terjadi kesalahan saat meminta data dari server. Mohon hubungi adminstrator.');
				},
				complete: function () {
					$('#loadingRiwayatDataPegawai').hide();
				}
			});

			$('#mdlRiwayatUbahPegawai').modal('show');
		});

		$('#btnHistoryPenonaktifanPegawai').on('click', function(e) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadHistoryPenonaktifanPegawai'); ?>',
				type: 'post',
				dataType: 'json',
				data: {
					kodePegawai: kodePegawai
				},
				beforeSend: function () {
					$('#loadingHistoryPenonaktifanPegawai').show();
				},
				success: function (response) {
					$hotInstanceHistoryPenonaktifanPegawai.loadData(response.data);
				},
				error: function () {
					bootbox.alert('Terjadi kesalahan saat meminta data dari server. Mohon hubungi adminstrator.');
				},
				complete: function () {
					$('#loadingHistoryPenonaktifanPegawai').hide();
				}
			});

			$('#mdlHistoryPenonaktifanPegawai').modal('show');
		});

		$('#mdlRiwayatUbahPegawai').on('shown', function (e) {
			$hotInstanceRiwayatUbahPegawai.render();
			$hotInstanceRiwayatUbahPegawaiDetail.loadData([]);
		});

		$('#mdlHistoryPenonaktifanPegawai').on('shown', function (e) {
			$hotInstanceHistoryPenonaktifanPegawai.render();
		});

		$('#btnCetakRiwayatPegawai').on('click', function(e){
			params = 'kodePegawai=' + kodePegawai;
			window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewRiwayat'); ?>?' + params, "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
		});

		$('#statusAktif').on('click', function (event) {

			//$("#statusAktif").removeClass('').addClass('btn-success active').attr('class-toggle', 'btn');
			//$("#statusNonAktif").removeClass('btn-danger active').addClass('btn').attr('class-toggle', 'btn-danger');

			bootbox.dialog('Apakah anda yakin akan mengaktifkan kembali pegawai ini?',[
				{
                    "label" : "Ya",
                    "class" : "btn-success",
                    "callback": function(e){
						$.ajax({
							url: '<?php echo site_url('sdm/trans_penugasan_pegawai/pengaktifanKembaliPegawai') ?>',
							type: 'post',
							dataType: 'json',
							data: {
								kodePegawai: kodePegawai
							},
							beforeSend: function (jqXHR) {
								showLoadingNotification('Pengaktifan kembali pegawai. Mohon tunggu.');
							},
							success: function(response) {
								if(response.status){
									clearForm('frmAlasanPenonaktifan');
									$('#fileSuratPenonaktifan').val('');
									$('#hiddenIsAktif').val('1');
									bootbox.alert('Berhasil mengaktifkan kembali. Mohon setting ulang kembali semua hal yang terkait kepegawaian. Halaman akan termuat ulang setelah anda menutup kotak dialog ini.',function() {
										location.reload();
									});
								}
								else{
									bootbox.alert('Terjadi kesalahan saat pengaktifan kembali. Mohon muat ulang halaman dan coba lagi. Jika masih gagal harap hubungi administrator.');
								}
							},
							error: function (jqXHR) {
								bootbox.alert('Terjadi kesalahan dengan pesan : '+jqXHR.statusText);
							},
							complete: function (jqXHR) {
								hideLoadingNotification();
							}
						});
                    }
                },
                {
                    "label" : "Batal",
                    "class" : "btn-danger",
                    "callback": function(e){

                    }   
                }
			]);
		});

		$('#statusNonAktif').on('click', function (event) {
			//$("#statusAktif").removeClass('btn-success active').addClass('btn').attr('class-toggle', 'btn-success');
			//$("#statusNonAktif").removeClass('').addClass('btn-danger active').attr('class-toggle', 'btn');
			hiddenIsAktif = $('#hiddenIsAktif').val();
			if(hiddenIsAktif == '1'){
				$('#mdlAlasanPenonaktifan').modal('show');
			}

			/*CEK APAKAH PEGAWAI INI MEMILIKI SIP / STR YANG MASIH BERLAKU*/
			// kodePegawai = $('#hiddenKodePegawai').val('');
			// $.ajax({
			// 	url: '<?php //echo site_url('sdm/trans_penugasan_pegawai/isSipStr') ?>',
			// 	type: 'post',
			// 	dataType: 'json',
			// 	data: {
			// 		kodePegawai: kodePegawai
			// 	},
			// 	beforeSend: function (jqXHR) {
			// 		showLoadingNotification('Pengecekan status pegawai. Mohon tunggu.');
			// 	},
			// 	success: function(response) {
					
			// 	},
			// 	error: function (jqXHR) {
			// 		bootbox.alert('Terjadi kesalahan dengan pesan : '+jqXHR.statusText);
			// 	},
			// 	complete: function (jqXHR) {
			// 		hideLoadingNotification();
			// 	}
			// });
		});

		$('#btnBatalPenonaktifan').on('click', function (event) {
			clearForm('frmAlasanPenonaktifan');
			$('#fileSuratPenonaktifan').val('');
		});

		$(document).on('click', '#btnTambahPegawai', function () {
			$('#nip').html('-');
			$('#handkey').html('-');
			$('#nama').html('-');
			$('#ttl').html('-');
			$('#jenis_kelamin').html('-');
			$('#status').html('-');
			$('#no_hp').html('-');
			$('#pangkat_golongan').html('-');

			//clear kodepegawai
			$('#hiddenKodePegawai').val('');

			//init and empty form
			initFormRiwayatPendidikan();
			initFormKetenagakerjaan();
			initFormPenugasan();
			initFormJabFungsional();
			initFormGolonganPegawai();
			initFormJabatanStruktural();
			initFormCorpGrade();
			initFormStrPegawai();

			initFormSipDokter();
			initFormDokterSpesialis();
			initFormSpkDokter();
			initFormTargetSkor();			
			//init all ht from all tabs
			//non medic
			$htInstanceRiwayatPendidikan.loadData([]);
			$htInstanceKetenagakerjaan.loadData([]);
			$htInstance.loadData([]);
			$htInstanceJabFungsional.loadData([]);
			$htInstanceGolonganPegawai.loadData([]);
			$htInstanceJabatanStruktural.loadData([]);
			$htInstanceCorpGrade.loadData([]);
			$htInstanceStrPegawai.loadData([]);

			//medic
			$htInstanceSipDokter.loadData([]);
			$htInstanceDokterSpesialis.loadData([]);
			$htInstanceSpkDokter.loadData([]);
			$htInstanceStrPegawai.loadData([]);

			$('#tabSonGoKu a[href="#dataIndukPegawai"]').tab('show'); 

			$('#btnMdlSkSipDokter').hide();

			$('#btnBrowse').val(''); //mengkosongkan button upload foto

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
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFilePemberkasan'); ?>?kodePegawai=' + kodePegawaiPemberkasan , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			});

			$('#lihatPemberkasan').prop('disabled', true);
			//$('#statusAktif').click();
			$('#selectNegara').val('62');

			var $selectSmfPegawai = $('#selectSmfPegawai');
			$selectSmfPegawai.prop('disabled', true);
			var $selectSubSmfPegawai = $('#selectSubSmfPegawai');
			$selectSubSmfPegawai.empty();
			$selectSubSmfPegawai.prop('disabled', true);

			//$('#statusAktif').click();
			$('#inputAksi').val('create');
			$('#inputKodePegawai').val('');
			$('#selectRefAlasan').prop('disabled', true);
			$('#txtAlasanUbah').prop('disabled', true);
			
			$('#btnSimpanDataIndukPegawai').prop('disabled', false);
			
			refreshFoto('');
		});

		$('[name="jenisTenaga"]').on('change', function () {
			var $this = $(this)
					, currentVal = $this.val()
					;
			onChangeJenisTenaga(currentVal);
		});

		$('#dateTanggalAkhirBerlakuSkDokterViaDIP').on('changeDate', function (e) {
			var tglAwal = $('#inputTanggalAwalBerlakuSipDokterViaDIP').val();
			var tglAkhir = $('#inputTanggalAkhirBerlakuSipDokterViaDIP').val();
			var tglValid = validateTglAwalAkhir(tglAwal, tglAkhir);

			if (!tglValid) {
				bootbox.alert("Tanggal akhir berlaku tidak boleh lebih kecil dari tanggal awal.", function () {
					$('#inputTanggalAwalBerlakuSipDokter').val(tglAkhir);
					$('#inputTanggalAkhirBerlakuSipDokter').focus();
				});
			}
			e.stopImmediatePropagation();
			return false;
		});

		/***************************************************************************
		 * FUNCTIONS
		 ***************************************************************************/

		$('#btnUbahDataIndukPegawai').on('click', function (event) {
			enableForm('frmMstPegawai','#rekeningGajiDIP, #rekeningRemunDIP, #rekeningLPDIP, #rekeningTaspenDIP, #selectStatusPegawai');
			if (loginAsSdmAdmin == '1' || loginAsSuperAdmin == '1') {
				$('#inputHandKey').prop('disabled', false);
			} else {
				$('#inputHandKey').prop('disabled', true);
			}

			$('#selectSmfPegawai').prop('disabled', true);
			$('#selectSubSmfPegawai').prop('disabled', true);
			jenisTenaga = $('input[name=jenisTenaga]:checked').val();
			onChangeJenisTenaga(jenisTenaga);
			$('#btnSimpanDataIndukPegawai').prop('disabled', false);
			$('#btnUbahDataIndukPegawai').prop('disabled', true);

		});

		$(document).on('click', '#btnTambahSipDokterViaDIP', function (event) {
			clearForm('frmSipDokterViaDIP');
			enableForm('frmSipDokterViaDIP');

			$('#idTransSipDokterViaDIP').val('');

			$('#btnSimpanSipDokterViaDIP').prop('disabled', false);
			$('#btnUbahSipDokterViaDIP').prop('disabled', true);
			$('#btnBatalSipDokterViaDIP').prop('disabled', false);
		});

		$(document).on('click', '#btnUbahSipDokterViaDIP', function (event) {
			enableForm('frmSipDokterViaDIP');

			$('#btnSimpanSipDokterViaDIP').prop('disabled', false);
			$('#btnUbahSipDokterViaDIP').prop('disabled', true);
			$('#btnBatalSipDokterViaDIP').prop('disabled', false);

		});

		$(document).on('click', '#btnSimpanSipDokterViaDIP', function (event) {
			if ($('#frmSipDokterViaDIP').valid()) {
				var kodePegawai = $('#inputKodePegawai').val();

				var form = $('#frmSipDokterViaDIP')[0];
				var data = new FormData(form);

				data.append('kodePegawai', kodePegawai);

				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/saveSipDokterViaDip'); ?>',
					type: 'post',
					dataType: 'json',
					enctype: 'multipart/form-data',
					processData: false, // Important! set to false to prevent jQuery form transforming the data into a query string
					contentType: false,
					cache: false,
					data: data,
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang menyimpan data. Mohon tunggu.');
					},
					success: function (response) {
						if (response.status) {
							$.ajax({
								url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistorySipDokter'); ?>',
								type: 'post',
								dataType: 'json',
								data: {
									kodePegawai: kodePegawai
								},
								success: function (response) {
									$htInstanceSipDokterViaDIP.loadData(response);
									// set new values to the fields
									var kodeSmf = response[0].kodeKsm;
									var subSmfPegawai = response[0].kodeSubKsm;

									$('#selectSmfPegawai').val(kodeSmf);
									$('#selectSubSmfPegawai').val(subSmfPegawai);
									var objParams = {};
									objParams.kodeSmf = kodeSmf;
									getSubSmfByParams(objParams, subSmfPegawai);
									clearForm('frmSipDokterViaDIP');
									$('#fileDokumenSipViaDIP').val('');
									$('#fileDokumenVerifSipViaDIP').val('');
									$('.input-date', '#frmSipDokterViaDIP').val(getServerDate());
									resetValidationForm('frmSipDokterViaDIP');
									disableForm('frmSipDokterViaDIP');
									$('#btnTambahSipDokterViaDIP').prop('disabled', false);
									$('#btnSimpanSipDokterViaDIP').prop('disabled', true);
									$('#btnUbahSipDokterViaDIP').prop('disabled', true);
									$('#btnBatalSipDokterViaDIP').prop('disabled', true);
								},
								error: function (jqXHR) {
									console.log(jqXHR);
									bootbox.alert('Terjadi Kesalahan Saat Load Histori SIP setelah berhasil Simpan / Ubah SIP. Mohon Hubungi administrator.');
								},
								complete: function (jqXHR) {
									hideLoadingNotification();
								}
							});
						}
						bootbox.alert(response.msg);
					},
					error: function (jqXHR) {
						console.log(jqXHR);
						bootbox.alert('Terjadi Kesalahan Saat Simpan / Ubah SIP. Mohon Hubungi administrator.');
						$('#btnSimpanSipDokterViaDIP').prop('disabled', false);
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
		});

		$('#btnBatalSipDokterViaDIP').on('click', function () {
			clearForm('frmSipDokterViaDIP');
			disableForm('frmSipDokterViaDIP');
			$('#mdlSkSipDokter').modal('hide');
		});


		$('#btnMdlSkSipDokter').on('click', function () {
			initFormSipDokterViaDIP();
		});
		
		$('#mdlSkSipDokter').on('shown', function() {
			$htInstanceSipDokterViaDIP.render();
		});

		$('input[type=radio][name=jenisTenaga]').change(function() {
			var jenis_tenaga = '';
		    if (this.value == '1') {
		        jenis_tenaga = '1';
		    }
		    else {
		    	jenis_tenaga = '2';
		    }

			getSelectSubTipePegawai(jenis_tenaga, selected = '', attr = 'id="selectSubTipePegawai" name="subTipePegawai"');
		});

		function initFormSipDokterViaDIP() {
			clearForm('frmSipDokterViaDIP');
			$('#fileDokumenSipViaDIP').val('');
			$('#fileDokumenVerifSipViaDIP').val('');
			$('.input-date', '#frmSipDokterViaDIP').val(getServerDate());
			resetValidationForm('frmSipDokterViaDIP');

			if ($('#rdoKesehatan').is(':checked')) {
				var kodePegawai = $('#inputKodePegawai').val();

				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadSpesialisasiDokter') ?>',
					type: 'post',
					dataType: 'json',
					beforeSend: function () {
						showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
						disableForm('frmSipDokterViaDIP');
						clearForm('frmSipDokterViaDIP');
						resetValidationForm('frmSipDokterViaDIP');
						$('.input-date', '#mdlSkSipDokter').val(getServerDate());
					},
					data: {
						kodePegawai: kodePegawai
					},
					success: function (response) {
						if (response) {
							if (response.dataSpesialisasi) {
								$('#idJenisDokterSpesialisViaDIP').val(response.dataSpesialisasi);
							} else {
								$('#idJenisDokterSpesialisViaDIP').val($('#idJenisDokterSpesialisViaDIP option:first').val());
							}

							if (response.dataSmf) {
								$('#idSmfViaDIP').val(response.dataSmf);
							} else {
								$('#idSmfViaDIP').val($('#idSmfViaDIP option:first').val());
							}

							var kodeSmf = $('#idSmfViaDIP').val();
							var objParams = {};
							objParams.kodeSmf = kodeSmf;

							var kodeSubSmf = response.dataSubSmf;
							getSubSmfByParams(objParams, kodeSubSmf, '#selectSubSmfViaDIP');
						}
					},
					error: function(jqXHR) {
						console.log(jqXHR);
						bootbox.alert('Terjadi kesalahan saat mengambil data spesialisasi dokter. Mohon hubungi administrator.');
					},
					complete: function () {
						hideLoadingNotification();
					}
				});

				ajaxHistorySipDokterViaDIP(kodePegawai, function (response) {
					$htInstanceSipDokterViaDIP.loadData(response);

					$('#mdlSkSipDokter').modal('show');
				});	
			}
		}


		function ajaxHistorySipDokterViaDIP(kodePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistorySipDokter') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					kodePegawai: kodePegawai
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
				},
				success: callback,
				error: function (jqXHR) {
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		}

		function initTableSipDokterViaDIP() {
			$htContentSipDokterViaDIP.handsontable({
				data: [],
				readOnly: true,
				startRows: 1,
				height: 250,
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
					idTrans: null,
					kodePegawai: null,
					noSk: null,
					tglDitetapkanSk: null,
					tglAwalBerlakuSk: null,
					tglAkhirBerlakuSk: null,
					kodeSpesialis: null,
					spesialis: null,
					kodeKsm: null,
					namaKsm: null,
					statusAktif: '0',
					labelStatusAktif: null,
					editableRow: false,
					hapus: false
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>NO. SK</b>',
					'<b>TGL. DITETAPKAN SK</b>',
					'<b>TGL. AWAL BERLAKU SIP</b>',
					'<b>TGL. AKHIR BERLAKU SIP</b>',
					'<b>SPESIALIS</b>',
					'<b>NAMA KSM</b>',
					'<b>SUB KSM</b>',
					'<b>STATUS AKTIF</b>',
					'<b>FILE SIP</b>',
					'<b>FILE VERIF</b>'
				],
				columns: [
					{
						data: 'noSk',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tglDitetapkanSk',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tglAwalBerlakuSk',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tglAkhirBerlakuSk',
						type: 'text',
						readOnly: true
					},
					{
						data: 'spesialis',
						type: 'text',
						readOnly: true
					},
					{
						data: 'namaKsm',
						type: 'text',
						readOnly: true
					},
					{
						data: 'namaSubKsm',
						type: 'text',
						readOnly: true
					},
					{
						data: 'labelStatusAktif',
						type: 'text',
						readOnly: true
					},
					{
						data: 'fileSipDokter',
						type: 'text',
						readOnly: true
					},
					{
						data: 'fileVerifSipDokter',
						type: 'text',
						readOnly: true
					}
				],
				cells: function (row, col, prop) {
					this.renderer = hotRenderSipDokterViaDIP
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					onSelectSipDokterViaDIP(row, col, row2, col2);
				}
			});
			$htInstanceSipDokterViaDIP = $htContentSipDokterViaDIP.handsontable('getInstance');
		}

		function hotRenderSipDokterViaDIP(instance, td, row, col, prop, value, cellProperties) {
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

			if (prop == 'fileSipDokter') {
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning');

			}

			if (prop == 'fileVerifSipDokter') {
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning');

			}			

			if (prop == 'hapus') {
				var $icon = '<i class="fa fa-lg fa-trash-o"></i> Hapus';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-danger');

			}

			$(td).on('click', function (e) {
				var selected = instance.getSelected()
						, currentRow = selected[0]
						, currentCol = selected[1]
						, currentProp = instance.colToProp(currentCol)
						, idTrans = instance.getDataAtRowProp(currentRow, 'idTrans')
						, kodePegawai = instance.getDataAtRowProp(currentRow, 'kodePegawai')
						;

				if (currentProp == 'hapus') {
					bootbox.confirm("Apakah Anda yakin akan menghapus baris data yang telah Anda pilih?", function (confirm) {
						if (confirm) {
							$.ajax({
								url: '<?php echo site_url('sdm/trans_penugasan_pegawai/removeSipDokter'); ?>',
								type: 'post',
								dataType: 'json',
								data: {
									idTrans: idTrans,
									kodePegawai: kodePegawai
								},
								beforeSend: function () {
									showLoadingNotification("Sedang memproses data. Mohon tunggu..");
								},
								success: function (response) {
									if (response.status) {
										$htInstanceSipDokterViaDIP.loadData(response.data);
									} else {
										$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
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
						}

					});

				} else if (currentProp == 'fileSipDokter') {
				
					var params = '';
					params += 'idTrans=' + idTrans;
					params += '&';
					params += 'kodePegawai=' + kodePegawai;
					
					window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSipDokter'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				}
				else if (currentProp == 'fileVerifSipDokter') {
				
					var params = '';
					params += 'idTrans=' + idTrans;
					params += '&';
					params += 'kodePegawai=' + kodePegawai;
					
					window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileVerifSipDokter'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				}

				e.stopImmediatePropagation();
			});
		}

		function onSelectSipDokterViaDIP(row, col, row2, col2) {
			var prop = $htInstanceSipDokterViaDIP.colToProp(col);

			if (prop != 'hapus') {

				// STRICT: multiSelect must be turned OFF (set to FALSE)            
				$('#idTransSipDokterViaDIP').val($htInstanceSipDokterViaDIP.getDataAtRowProp(row, 'idTrans'));
				$('#inputNoSkSipDokterViaDIP').val($htInstanceSipDokterViaDIP.getDataAtRowProp(row, 'noSk'));
				$('#inputTanggalDitetapkanSipDokterViaDIP').val($htInstanceSipDokterViaDIP.getDataAtRowProp(row, 'tglDitetapkanSk'));
				$('#inputTanggalAwalBerlakuSipDokterViaDIP').val($htInstanceSipDokterViaDIP.getDataAtRowProp(row, 'tglAwalBerlakuSk'));
				$('#inputTanggalAkhirBerlakuSipDokterViaDIP').val($htInstanceSipDokterViaDIP.getDataAtRowProp(row, 'tglAkhirBerlakuSk'));
				$('#idJenisDokterSpesialisViaDIP').val($htInstanceSipDokterViaDIP.getDataAtRowProp(row, 'kodeSpesialis'));

				var kodeSmf = $htInstanceSipDokterViaDIP.getDataAtRowProp(row, 'kodeKsm');
				$('#idSmfViaDIP').val(kodeSmf);


				var kodeSubSmf = $htInstanceSipDokterViaDIP.getDataAtRowProp(row, 'kodeSubKsm');

				$('#selectSubSmfViaDIP').val(kodeSubSmf);


				var objParams = {};
				objParams.kodeSmf = kodeSmf;
				objParams.kodeSubSmf = kodeSubSmf;

				getSubSmfByParams(objParams, kodeSubSmf);
				var editableRow = $htInstanceSipDokterViaDIP.getDataAtRowProp(row, 'editableRow');
				var statusAktif = $htInstanceSipDokterViaDIP.getDataAtRowProp(row, 'statusAktif');

				disableForm('frmSipDokterViaDIP');

				if (parseInt(statusAktif) === 1) {
					$('#inputStatusSipDokterYaViaDIP').prop('checked', true);
					$('#inputStatusSipDokterTidakViaDIP').prop('checked', false);
				} else {
					$('#inputStatusSipDokterYaViaDIP').prop('checked', false);
					$('#inputStatusSipDokterTidakViaDIP').prop('checked', true);
				}

				if (editableRow) {
					$('#btnUbahSipDokterViaDIP').prop('disabled', false);
				} else {
					$('#btnUbahSipDokterViaDIP').prop('disabled', true);
				}
				$('#btnSimpanSipDokterViaDIP').prop('disabled', true);
				$('#btnBatalSipDokterViaDIP').prop('disabled', true);
			}
		}


		$(document).on('change', '#idSmfViaDIP', function () {
			var kodeSmf = $('#idSmfViaDIP').val();
			var objParams = {};
			objParams.kodeSmf = kodeSmf;
			getSubSmfByParams(objParams);
		});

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
		$('.dateTanggalLahir').datetimepicker({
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

		$('.date-maskedTanggalLahir').inputmask('d-m-y', {
			"oncomplete": function () {
				tgl = $("#inputTanggalLahir").val();
				age = calcAge(tgl);
				$('#inputUmur').val(age);

			}
		});

		$('#inputNoNpwp').inputmask('999999999999999');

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

		//FUNGSI ENTER INPUT
		kolomSelector = $('#frmMstPegawai').find('input,select,textarea');
		$(document).on("keydown", kolomSelector, function (event) {
			if (event.keyCode == 13) {
				var formInput = kolomSelector;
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

		function enableForm(container, notSelector = '') {
			if(notSelector != ''){
				$('#' + container).find('input, select, textarea').not(notSelector).each(function (i, val) {
					$(this).prop('disabled', false);
				});
			}
			else{
				$('#' + container).find('input, select, textarea').each(function (i, val) {
					$(this).prop('disabled', false);
				});
			}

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

		function disableButton(container) {
			$('#' + container).find('button').each(function (i, val) {
				$(this).prop('disabled', true);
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
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/checkNipExist') ?>',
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
						$('#btnSimpanDataIndukPegawai').prop('disabled', true);
						bootbox.alert(response.msg);
					} else {
						$('#btnSimpanDataIndukPegawai').prop('disabled', false);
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

	
	/*
	 * INIT RIWAYAT
	 */
	function initTableRiwayatUbahPegawai() {
		$hotContentRiwayatUbahPegawai.handsontable({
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
				RIWAYAT_KODE: null,
				TANGGAL_UBAH: null,
				NAMA_PEGAWAI: null,
				USER_UBAH: null,
				ALASAN_UBAH: null,
				DETAIL: ''
			},
			//colWidths: [5, 15, 8, 8],
			colHeaders: [
				'<b>TANGGAL UBAH</b>',
				'<b>NAMA PEGAWAI</b>',
				'<b>USER UBAH</b>',
				'<b>ALASAN UBAH</b>'
			],
			columns: [
				{
					data: 'TANGGAL_UBAH',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NAMA_PEGAWAI',
					type: 'text',
					readOnly: true
				},
				{
					data: 'USER_UBAH',
					type: 'text',
					readOnly: true
				},
				{
					data: 'ALASAN_UBAH',
					type: 'text',
					readOnly: true
				}
			],
			cells: function (row, col, prop) {
				this.renderer = tabelRenderRiwayatUbahPegawai
			},
			afterSelectionEndByProp: function (r1, p1, r2, p2) {
				afterSelectionEndByPropRiwayatUbahPegawai(r1, p1, r2, p2);
			}
		});
		$hotInstanceRiwayatUbahPegawai = $hotContentRiwayatUbahPegawai.handsontable('getInstance');
	}
	// RENDER HANDS ON TABLE
	function tabelRenderRiwayatUbahPegawai(instance, td, row, col, prop, value, cellProperties) {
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

	}

	function afterSelectionEndByPropRiwayatUbahPegawai(r1, p1, r2, p2) {
		var riwayatKode = $hotInstanceRiwayatUbahPegawai.getDataAtRowProp(r1, 'RIWAYAT_KODE');

		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadRiwayatDataPegawaiDetail'); ?>',
			type: 'post',
			dataType: 'json',
			data: {
				riwayatKode: riwayatKode
			},
			beforeSend: function () {
				$('#loadingRiwayatDataPegawaiDetail').show();
			},
			success: function (response) {

				$hotInstanceRiwayatUbahPegawaiDetail.loadData(response.data);
			},
			error: function () {
				bootbox.alert('Terjadi kesalahan saat meminta data dari server. Mohon hubungi adminstrator.');
			},
			complete: function () {
				$('#loadingRiwayatDataPegawaiDetail').hide();
			}
		});
		if (p1 == 'DETAIL') {

			
		}
	}


	/*
	 * INIT RIWAYAT DETAIL
	 */
	function initTableRiwayatUbahPegawaiDetail() {
		$hotContentRiwayatUbahPegawaiDetail.handsontable({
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
				FIELD: null,
				DATA_LAMA: null,
				DATA_BARU: null
			},
			//colWidths: [5, 15, 8, 8],
			colHeaders: [
				'<b>FIELD</b>',
				'<b>DATA LAMA</b>',
				'<b>DATA BARU</b>'
			],
			columns: [
				{
					data: 'FIELD',
					type: 'text',
					readOnly: true
				},
				{
					data: 'DATA_LAMA',
					type: 'text',
					readOnly: true
				},
				{
					data: 'DATA_BARU',
					type: 'text',
					readOnly: true
				}
			],
			cells: function (row, col, prop) {
				this.renderer = tabelRenderRiwayatUbahPegawaiDetail
			}
		});
		$hotInstanceRiwayatUbahPegawaiDetail = $hotContentRiwayatUbahPegawaiDetail.handsontable('getInstance');
	}

	// RENDER HANDS ON TABLE
	function tabelRenderRiwayatUbahPegawaiDetail(instance, td, row, col, prop, value, cellProperties) {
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
	}

	/*
	 * INIT HISTORY PENONAKTIFAN
	 */
	function initTableHistoryPenonaktifanPegawai() {
		$hotContentHistoryPenonaktifanPegawai.handsontable({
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
				HISTORY_KODE: null,
				TANGGAL_SIMPAN: null,
				TANGGAL_MULAI: null,
				NO_SURAT: null,
				ALASAN: null,
				KETERANGAN: null,
				FILE_SURAT:''
			},
			//colWidths: [5, 15, 8, 8],
			colHeaders: [
				'<b>TANGGAL SIMPAN</b>',
				'<b>TANGGAL MULAI</b>',
				'<b>NO SURAT</b>',
				'<b>ALASAN</b>',
				'<b>KETERANGAN</b>',
				'<b>FILE</b>'
			],
			columns: [
				{
					data: 'TANGGAL_SIMPAN',
					type: 'text',
					readOnly: true
				},
				{
					data: 'TANGGAL_MULAI',
					type: 'text',
					readOnly: true
				},
				{
					data: 'NO_SURAT',
					type: 'text',
					readOnly: true
				},
				{
					data: 'ALASAN',
					type: 'text',
					readOnly: true
				},
				{
					data: 'KETERANGAN',
					type: 'text',
					readOnly: true
				},
				{
					data: 'FILE_SURAT',
					type: 'text',
					readOnly: true
				}
			],
			cells: function (row, col, prop) {
				this.renderer = tabelRenderHistoryPenonaktifanPegawai
			},
			afterSelectionEndByProp: function (r1, p1, r2, p2) {
				afterSelectionEndByPropHistoryPenonaktifanPegawai(r1, p1, r2, p2);
			}
		});
		$hotInstanceHistoryPenonaktifanPegawai = $hotContentHistoryPenonaktifanPegawai.handsontable('getInstance');
	}
	// RENDER HANDS ON TABLE
	function tabelRenderHistoryPenonaktifanPegawai(instance, td, row, col, prop, value, cellProperties) {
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

		var data = instance.getDataAtRow(row);
		if(prop == 'FILE_SURAT'){
			var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat';
			$(td).empty().append($icon);
			$(td).css({'cursor': 'pointer', 'text-align': 'center'});
			$(td).addClass('btn-warning');
		}

		
		$(td).on('click', function (e) {
			var selected = instance.getSelected()
						, currentRow = selected[0]
						, currentCol = selected[1]
						, currentProp = instance.colToProp(currentCol)
						, HISTORY_KODE = instance.getDataAtRowProp(currentRow, 'HISTORY_KODE');
						var params = '';
						params+='HISTORY_KODE='+HISTORY_KODE;
			if(currentProp == 'FILE_SURAT') {
				window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSuratPenonaktifanPegawai'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
			}
			e.stopImmediatePropagation();
		});
	}

	function afterSelectionEndByPropHistoryPenonaktifanPegawai(r1, p1, r2, p2) {
		var historyKode = $hotInstanceHistoryPenonaktifanPegawai.getDataAtRowProp(r1, 'HISTORY_KODE');
		console.log(r1);
		console.log(p1);
		console.log(r2);
		console.log(p2);
	}



	function onChangeJenisTenaga(currentSelectedVal) {
		if (currentSelectedVal == '1') {
			//$('#selectSmfPegawai').prop('disabled', false);
			//$('#selectSubSmfPegawai').prop('disabled', false);
			$('#btnMdlSkSipDokter').prop('disabled', false);
		} else {
			//$('#selectSmfPegawai').prop('disabled', true);
			//$('#selectSubSmfPegawai').prop('disabled', true);
			$('#btnMdlSkSipDokter').prop('disabled', true);
		}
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

	function getSelectSubTipePegawai(jenis_tenaga, selected = '', attr = 'id="selectSubTipePegawai" name="subTipePegawai"') {
		$.ajax({
			url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getSelectSubTipePegawai') ?>",
			type: 'post',
			data: {
				selected : selected,
				attr : attr,
				jenis_tenaga : jenis_tenaga
			},beforeSend: function () {
				showLoadingNotification("Sedang mengambil sub tipe pegawai. Mohon tunggu..");
				//$('#selectSubSmfPegawai').empty();
			},
			error: function () {
				bootbox.alert("Terjadi kesalahan saat mengambil pilihan sub tipe pegawai.");
			},
			complete: function () {
				hideLoadingNotification();
			},
			success: function (html) {
				$('#wrapperSelectSubTipePegawai').html(html);
			}
		});
	}

	function setFormDataIndukPegawai(response) {
		if (response.isAktif == '1' && response.transNonaktifId == null) {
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

		$('#infoKodePegawai').val(response.kodePegawai);
		$('#inputKodePegawai').val(response.kodePegawai);
		$('#inputNip').val(response.nip);
		$('#inputHandKey').val(response.handKey);
		$('#inputNoKarPeg').val(response.noKarPeg);
		$('#inputNIDKNIDNNIUP').val(response.NIDKNIDNNIUP);		

		var jenis_tenaga = '2'
		if (response.jenisTenaga == '1') {
			$('#rdoKesehatan').prop('checked', true);
			jenis_tenaga = '1'
		} else {
			$('#rdoNonKesehatan').prop('checked', true);
		}

		getSelectSubTipePegawai(jenis_tenaga, selected = response.subTipePegawai, attr = 'id="selectSubTipePegawai" name="subTipePegawai" disabled')

		$('#btnMdlSkSipDokter').prop('disabled', true);
		
		$('#selectSmfPegawai').prop('disabled', true);
		$('#selectSubSmfPegawai').prop('disabled', true);
		$('#selectSmfPegawai').val(response.smfPegawai);
		var objParams = {};
		objParams.kodeSmf = response.smfPegawai;

		getSubSmfByParams(objParams, response.subSmfPegawai, '#selectSubSmfPegawai');
		$('#selectStatusPegawai').val(response.statusPegawai);
		$('#selectJenisFasilitasPegawai').val(response.jenisFasilitasPegawai);
		$('#inputNoKtp').val(response.noKtp);
		$('#inputNoAsuransiKesehatan').val(response.noAsuransiKesehatan);
		$('#inputNoNpwp').val(response.noNpwp);
		$('#inputNamaNpwp').val(response.namaNpwp);
		$('#inputNamaLengkap').val(response.namaLengkap);
		$('#inputNamaPanggilan').val(response.namaPanggilan);
		$('#inputInisial').val(response.inisial);
		$('#inputNamaKartuPegawai').val(response.namaKartuPegawai);
		$('#inputGelarDepanDIP').val(response.gelarDepan);
		$('#inputGelarBelakangDIP').val(response.gelarBelakang);
		$('#inputTempatLahir').val(response.tempatLahir);
		$('#inputTanggalLahir').val(response.tanggalLahir);

		$('#lihatPemberkasan').data('lihatPemberkasan', response.kodePegawai);

		$('#lihatPemberkasan').on('click', function (event) {
			event.preventDefault();
			kodePegawaiPemberkasan = $(this).data('lihatPemberkasan');
			window.open('<?php echo site_url('sdm/mst_pegawai/previewFilePemberkasan'); ?>?kodePegawai=' + kodePegawaiPemberkasan , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
		});
		
		$('#filePemberkasan').val('');
		$('#lihatPemberkasan').prop('disabled', false);

		if(response.bisaWFH == '1'){
			$('#bisaWFH').prop('checked', true);
		}
		else{
			$('#bisaWFH').prop('checked', false);
		}

		$('#noRmDIP').val(response.noRmDIP);

		var age = calcAge(response.tanggalLahir);
		$('#inputUmur').val(age);

		if(response.umur_jika_meninggal != ''){
			$('#inputUmur').val(response.umur_jika_meninggal);
		}

		if (response.jenisKelamin != undefined && response.jenisKelamin.toLowerCase() == 'p') {
			$('#rdoGenderP').prop('checked', true);
		} else {
			$('#rdoGenderL').prop('checked', true);
		}
		$('#namaIbuDIP').val(response.namaIbuDIP);
		$('#selectAgama').val(response.agama);
		$('#selectGolonganDarah').val(response.golonganDarah);
		$('#selectStatusPerkawinan').val(response.statusPerkawinan);
		$('#txtHobi').val(response.hobi);

		$('#rekeningGajiDIP').val(response.rekeningGaji);
		$('#rekeningRemunDIP').val(response.rekeningRemun);
		$('#rekeningLPDIP').val(response.rekeningLp);
		$('#rekeningTaspenDIP').val(response.rekeningTaspen);

		if (response.statusSumberGaji == '1') {
			$('#statusSumberGajiRsDIP').prop('checked', true);
		} else {
			$('#statusSumberGajiLuarRsDIP').prop('checked', true);
		}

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
		$('#emailInstansiDIP').val(response.emailInstansiDIP);
		$('#inputTinggiBadan').val(response.tinggiBadan);
		$('#inputBeratBadan').val(response.beratBadan);
		$('#selectBentukRambut').val(response.bentukRambut);
		$('#selectBentukMuka').val(response.bentukMuka);
		$('#selectWarnaKulit').val(response.warnaKulit);
		$('#inputCiriKhusus').val(response.ciriKhusus);
		$('#inputCacatTubuh').val(response.cacatTubuh);
		$('#txtKeterangan').val(response.keterangan);

		if(response.isKomorbid == '1'){
			$("#isKomorbid1").prop('checked', false);
		}
		else{
			$('#isKomorbid0').prop('checked', false);
		}

		if(response.penyakitKomorbid){
			var resPenyakitKomorbid = response.penyakitKomorbid;
			var penyakitKomorbid = resPenyakitKomorbid.split('|');

			$("#penyakitKomorbid").select2("val", penyakitKomorbid);
		}
		else{
			$('#penyakitKomorbid').val(null).trigger("change");
		}

		if(response.isKomorbid == '1'){
			$("#isKomorbid1").prop('checked', true);
		}
		else{
			$('#isKomorbid0').prop('checked', true);
		}

		if(response.isVaksin == '1'){
			$("#isVaksin1").prop('checked', true);
		}
		else{
			$('#isVaksin0').prop('checked', true);
		}

		if(response.jenisVaksin) {
			arrJenisVaksin = response.jenisVaksin.split('|');
			$('[name^=jenisVaksin]').each(function(i, val) {
				let tmpJenisVaksin = '';
				if(arrJenisVaksin[i]) {
					tmpJenisVaksin = arrJenisVaksin[i];
				}
				$(val).val(tmpJenisVaksin);
			});
		}

		if(response.tanggalVaksin) {
			arrTanggalVaksin = response.tanggalVaksin.split('|');
			$('[name^=tanggalVaksin]').each(function(i, val) {
				let tmpTanggal = '';
				if(arrTanggalVaksin[i]) {
					tmpTanggal = arrTanggalVaksin[i];
				}
				$(val).val(tmpTanggal);
			});
		}

		if(response.tanggalVaksinHepatitisB) {
			arrTanggalVaksinHepatitisB = response.tanggalVaksinHepatitisB.split('|');
			$('[name^=tanggalVaksinHepatitisB]').each(function(i, val) {
				let tmpTanggal = '';
				if(arrTanggalVaksinHepatitisB[i]) {
					tmpTanggal = arrTanggalVaksinHepatitisB[i];
				}
				$(val).val(tmpTanggal);
			});
		}

		$('#btnUbahDataIndukPegawai').prop('disabled', false);
		$('#btnHistoryUbahPegawai').prop('disabled', false);
		$('#btnBatalDataIndukPegawai').prop('disabled', false);
		$('#btnCetakRiwayatPegawai').prop('disabled', false);
		$('#btnHistoryPenonaktifanPegawai').prop('disabled', false);

		$requestedPage.val('create');
		$requestedPage.trigger('change');

		// if (loginAsSdmAdmin == '1' || loginAsSuperAdmin == '1') {
		// 	$('#inputHandKey').prop('disabled', false);
		// } else {
		// 	$('#inputHandKey').prop('disabled', true);
		// }
		$('#btnMdlSkSipDokter').show();
		refreshFoto(kodePegawai);
	}

	function getSubSmfByParams(objParams, setVal, elmSelector) {
		$.ajax({
			url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getSubSmfByParams'); ?>",
			type: 'get',
			dataType: 'json',
			data: objParams,
			beforeSend: function () {
				showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
				//$('#selectSubSmfPegawai').empty();
			},
			success: function (response) {
				var options = '';
				if (typeof setVal !== 'undefined') {
					options = jsonToOptions(response.data, setVal);
				} else {
					options = jsonToOptions(response.data);
				}
				if(typeof elmSelector !== 'undefined') {
					$(elmSelector).html(options);

				} else {
					$('#selectSubSmfViaDIP').html(options);

				}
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