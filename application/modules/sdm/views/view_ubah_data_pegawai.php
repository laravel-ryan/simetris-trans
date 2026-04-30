<style>
.tanggal_cari { width: 60px; }
.modal-extra-width { left: 28%; width: 80%; }
td > label { display: inline; }
.table thead th { text-align: center; vertical-align: middle; }
.sectionPad { padding-bottom: 10px; }
table.fixedCol td:first-child { width: 140px; text-align: right; padding-right: 10px; }
.uppercase { text-transform: uppercase; }
body { padding-bottom: 10px; }
.handsontable .currentRow { background-color: rgba(82, 168, 236, 0.8); }
.init-top { margin-top: -239px !important; }
div.wrapper-judul { background-color: #333; color: #FFFFFF; margin: 0px; text-align: justify;		/*width: 1250px;*/ width: 100%; }
h4.judul { display: inline-block; margin: 10px; padding: 0px; color: #FFFFFF; }
img#imgFoto { outline: 3px solid white; outline-offset: -4px; }
</style>
<link rel="stylesheet" href="<?php echo base_url('assets/css/croppie.css'); ?>">
<!--BEGIN NOTIFIKASI MODAL -->
<div id="notifikasi" class="alert hide">
	<button type="button" class="close" data-dismiss="alert">&times;</button>
	<h4><p id="notifJudul"></p></h4>
	<p id="notifTeks"></p>
</div>
<!-- END OF NOTIFIKASI MODAL -->

<!--BEGIN LOADING MODAL-->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Menyimpan</span>
	</div>
</div>
<!--END OF LOADING MODAL-->

<form id="frmMstPegawai" enctype="multipart/form-data">
	<!--<div class="row-fluid">-->

	<div class="btn-group">
	<?php if(empty($kode_pegawai)) : ?>
	  <!--<button class="btn btn-primary" type="button" id="btnTambah"><i class="fa fa-lg fa-plus"></i> Tambah Baru</button>-->
		<button class="btn btn-info" type="button" id="btnCari" data-toggle="modal"><i class="fa fa-lg fa-search"></i> Cari</button>
		<!--<button class="btn btn-inverse" type="button" id="btnCetak"><i class="fa fa-lg fa-print"></i> Cetak</button>-->
		<button class="btn" type="button" id="btnView"><i class="fa fa-lg fa-folder-open"></i> Daftar Pegawai</button>
	<?php endif; ?>
	</div>

	<span class="blinker right">SDM - UBAH DATA PEGAWAI</span>

	<input type="hidden" id="requestedPage" value="view">

	<!--FORM -->
	<div id="formPage" style="display: none;">
		<!--action control-->
		<input type="hidden" id="inputKodePegawai" name="kodePegawai">

		<div class="row-fluid">
			<div class="row span6">
				<div class="span12" class="sectionPad">
					<div class="span4">
						<div class="span12" style="padding: 10px; position: relative;">
							<div style="height: 200px; width: 150px; margin: 0; background: #CACACA; overflow-y: hidden;">
								<img id="imgFoto" src="<?php echo site_url('sdm/ubah_data_pegawai/loadFotoPegawaiByKodePegawai/') ?>" alt="" width="100%" height="auto">
							</div>
							<canvas id="imgFotoPreview" width="150" height="200" style="position: absolute; left: 10px; top: 10px;"></canvas>
						</div>
					</div>
					<div class="span6">
						<br/>
						<div class="control-group">
							<input type="file" id="btnBrowse" name="foto" accept="image/jpg">
							<p class="text-warning">* Ukuran/resolusi foto minimal 1200 x 1600 piksel</p>
						</div>
					</div>
					<div id="toggleState" class="span9" style="margin-top: 20px;">

						<input type="hidden" id="hiddenIsAktif" name="isAktif" value="1">

						<div class="btn-group" data-toggle="buttons-radio">
							<input type="button" class="btn btn-success active" class-toggle="btn" id="statusAktif" name="aktif" value="Aktif">
							<input type="button" class="btn" class-toggle="btn-danger" id="statusNonAktif" name="nonAktif" value="Nonaktif">
						</div>
					</div>
				</div>
				<div class="well sectionPad">
					<table class="fixedCol">
						<tr>
							<td>Status Meninggal:</td>
							<td style="width: 453px;">
								<div class="control-group">
									<label class="checkbox inline">
										<input type="radio" id="inputStatusMeninggalFalse" name="isMeninggal" value="0" checked>&nbsp;Belum
									</label>                                                          
									<label class="checkbox inline">
										<input type="radio" id="inputStatusMeninggalTrue" name="isMeninggal" value="1">&nbsp;Sudah Meninggal
									</label>
								</div>
							</td>
						</tr>
						<tr>
							<td>NIP</td>
							<td>
								<input type="text" id="inputNip" name="nip" maxlength="18" style="float: left;" required>
								<span id="spinnerInputNip" class="small-spinner" style="float: left; width: 30px; display: none;"></span>
								<span id="errorInputNip" style="color: red"></span>
							</td>
						</tr>
						<tr>
							<td>No. Hand Key</td>
							<td>
								<input type="text" id="inputHandKey" name="handKey" class="input-medium" maxlength="18" required>
								<button type="button" id="btnUbahHandKey" class="btn" style="display: none;">Ubah Pin</button>
							</td>
						</tr>
						<tr>
							<td>Kelompok Jenis Tenaga</td>
							<td>
								<div class="control-group">
									<label class="checkbox inline">
										<input type="radio" id="rdoKesehatan" name="jenisTenaga" value="1" checked> Kesehatan
									</label>
									<label class="checkbox inline">
										<input type="radio" id="rdoNonKesehatan" name="jenisTenaga" value="2"> Non Kesehatan
									</label>
								</div>
							</td>
						</tr>
						<tr>
							<td>KSM</td>
							<td>
								<?php dropdownAllSmf('id="selectSmfPegawai" name="smfPegawai" disabled'); ?>
								<button type="button" id="btnMdlSkSipDokter" class="btn btn-warning"><i class="fa fa-lg fa-file-text-o"></i> Input SIP</button>
							</td>
						</tr>
						<tr>
							<td>Sub KSM</td>
							<td>
								<select id="selectSubSmfPegawai" name="subSmfPegawai" disabled>
									<option value="">...</option>	
								</select>
							</td>
						</tr>			
						<tr>
							<td>Status Kepegawaian</td>
							<td>
								<?php dropdownStatusPegawai('id="selectStatusPegawai" name="statusPegawai"'); ?>
							</td>
						</tr>
						<tr>
							<td>Jenis Fasilitas Pegawai</td>
							<td>
								<?php dropdownJenisFasilitasPegawai('id="selectJenisFasilitasPegawai" name="jenisFasilitasPegawai"'); ?>
							</td>
						</tr>
						<tr>
							<td>No. KTP</td>
							<td>
								<input type="text" id="inputNoKtp" name="noKtp">
							</td>
						</tr>
						<tr>
							<td>No. Asuransi Kesehatan</td>
							<td>
								<input type="text" id="inputNoAsuransiKesehatan" name="noAsuransiKesehatan">
							</td>
						</tr>
						<tr>
							<td>No. NPWP</td>
							<td>
								<input type="text" id="inputNoNpwp" name="noNpwp">
							</td>
						</tr>
						<tr>
							<td>FILE PEMBERKASAN</td>
							<td>
								<input type="file" id="filePemberkasan" name="filePemberkasan">
							</td>
						</tr>
						<tr>
				                <td>Lihat Pemberkasan</td>
				                <td>
				                        <button class="btn btn-info" data-lihatPemberkasan="" id="lihatPemberkasan">Lihat Berkas</button>
				                </td>
				        </tr>
					</table>
				</div>
				<div id="dataPribadiSection" class="well" style="height: 333px;">
					<h4>Data Pribadi</h4>
					<table class="fixedCol">
						<tr>
							<td>Nama Lengkap</td>
							<td>
								<input type="text" id="inputNamaLengkap" name="namaLengkap" class="uppercase">
							</td>
						</tr>
						<tr>
							<td>Nama Panggilan</td>
							<td>
								<input type="text" id="inputNamaPanggilan" name="namaPanggilan" class="uppercase input-small">
								&nbsp;Inisial&nbsp;
								<input type="text" id="inputInisial" name="inisial" class="uppercase input-small">
							</td>
						</tr>
						<tr>
							<td>Nama Kartu Pegawai</td>
							<td>
								<input type="text" id="inputNamaKartuPegawai" name="namaKartuPegawai" class="uppercase">
							</td>
						</tr>
						<tr>
							<td>Gelar Depan/Belakang</td>
							<td>
								<input type="text" id="inputGelarDepan" class="input-small" name="gelarDepan">&nbsp;/&nbsp; 
								<input type="text" id="inputGelarBelakang" class="input-small" name="gelarBelakang">
							</td>
						</tr>
						<tr>
							<td>Tempat Lahir</td>
							<td>
								<input type="text" id="inputTempatLahir" class="uppercase" name="tempatLahir">
							</td>
						</tr>
						<tr>
							<td>Tanggal Lahir</td>
							<td>
								<div id="dateTanggalLahir" class="input-append date" style="margin-top: 0px">
									<input type="text" id="inputTanggalLahir" class="input-small date-masked" name="tanggalLahir">
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
								&nbsp; Umur &nbsp;
								<input type="text" id="inputUmur" name="umur" style="width: 30%" readonly>
							</td>
						</tr>
						<tr>
							<td>Jenis Kelamin</td>
							<td>
								<div class="control-group">
									<label for="rdoGenderL" class="checkbox inline">
										<input type="radio" id="rdoGenderL" name="jenisKelamin" value="L" checked> Laki-laki
									</label>
									<label for="rdoGenderP" class="checkbox inline">
										<input type="radio" id="rdoGenderP" name="jenisKelamin" value="P"> Perempuan
									</label>
								</div>
							</td>
						</tr>
						<tr>
							<td>Agama</td>
							<td>
								<?php showDropdownAgama('id="selectAgama" name="agama"') ?>
							</td>
						</tr>
						<tr>
							<td>Golongan Darah</td>
							<td>
								<?php showDropdownGolongandarah('id="selectGolonganDarah" name="golonganDarah"') ?>
							</td>
						</tr>
						<tr>
							<td>Status Perkawinan</td>
							<td>
								<?php showDropdownStatusPerkawinan('id="selectStatusPerkawinan" name="statusPerkawinan"') ?>
							</td>
						</tr>
						<tr>
							<td>Hobi</td>
							<td>
								<textarea id="txtHobi" name="hobi" class="uppercase" style="resize: none" rows="5"></textarea>
							</td>
						</tr>
					</table>
				</div>
			</div>

			<div class="row-fluid span6">
				<div id="dataAlamatSection" class="well" style="">
					<h4>Data Alamat</h4>
					<table class="fixedCol">
						<tr>
							<td>Warga Negara</td>
							<td>
								<div class="control-group">
									<label for="rdoWni" class="checkbox inline">
										<input type="radio" id="rdoWni" name="isWna" value="0" checked> Indonesia
									</label>
									<label for="rdoWna" class="checkbox inline">
										<input type="radio" id="rdoWna" name="isWna" value="1"> Asing
									</label>
								</div>
							</td>
						</tr>
						<tr>
							<td>Kewarganegaraan</td>    
							<td>
								<?php showDropdownReferensiNegara('id="selectNegara" name="negara"') ?>
							</td>
						</tr>
						<tr>
							<td>Alamat Sekarang</td>
							<td>
								<textarea id="txtAlamatSekarang" name="alamatSekarang" class="uppercase" style="resize: none;"></textarea>
							</td>
						</tr>
						<tr>
							<td>RT/RW</td>
							<td>
								<input type="text" id="inputRt" class="input-small" name="rt"> &nbsp;/&nbsp;
								<input type="text" id="inputRw" class="input-small" name="rw">
							</td>
						</tr>
						<tr>
							<td>Propinsi</td>
							<td><?php showDropdownReferensiPropinsi('id="selectPropinsi" name="propinsi" required') ?></td>
						</tr>
						<tr>
							<td>Kabupaten/Kotamadya</td>
							<td>
								<select id="selectKabupaten" name="kabupaten" required>        
								</select>
							</td>
						</tr>
						<tr>
							<td>Kecamatan</td>
							<td>
								<select id="selectKecamatan" name="kecamatan" required>        
								</select>
							</td>
						</tr>
						<tr>
							<td>Kelurahan</td>
							<td>
								<select id="selectKelurahan" name="kelurahan" required>
								</select>
							</td>
						</tr>
						<tr>
							<td>Kode Pos</td>
							<td>
								<input type="text" id="inputKodePos" name="kodePos" class="input-small">
							</td>
						</tr>
						<tr>
							<td>No. Telpon/No. Hp</td>
							<td>
								<input type="text" id="inputNoTelp" name="noTelp" class="input-small">
								&nbsp;/&nbsp;
								<input type="text" id="inputNoHp" name="noHp" class="input-small">
							</td>
						</tr>
						<tr>
							<td>No. Kontak Alternatif</td>
							<td>
								<input type="text" id="inputNoHp2" name="noHp2">
							</td>
						</tr>
						<tr>
							<td>Alamat Email</td>
							<td>
								<input type="text" id="inputEmail" name="email">
							</td>
						</tr>
					</table>
				</div>
				<div id="dataFisikSection" class="well">
					<h4>Data Fisik</h4>
					<table class="fixedCol">
						<tr>
							<td>Tinggi Badan</td>
							<td>
								<input type="text" id="inputTinggiBadan" name="tinggiBadan" style="width: 45px">&nbsp;Cm
								&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Berat Badan&nbsp;
								<input type="text" id="inputBeratBadan" name="beratBadan" style="width: 45px">&nbsp;Kg
							</td>
						</tr>
						<tr>
							<td>Bentuk Rambut</td>    
							<td>
								<?php dropdownBentukRambut('id="selectBentukRambut" name="bentukRambut"') ?>
							</td>
						</tr>
						<tr>
							<td>Bentuk Muka</td>    
							<td>
								<?php dropdownBentukMuka('id="selectBentukMuka" name="bentukMuka"') ?>
							</td>
						</tr>
						<tr>
							<td>Warna Kulit</td>    
							<td>
								<?php dropdownWarnaKulit('id="selectWarnaKulit" name="warnaKulit"') ?>
							</td>
						</tr>
						<tr>
							<td>Ciri-ciri Khusus</td>
							<td>
								<input type="text" id="inputCiriKhusus" name="ciriKhusus" class="uppercase">
							</td>
						</tr>
						<tr>
							<td>Cacat Tubuh</td>
							<td>
								<input type="text" id="inputCacatTubuh" name="cacatTubuh" class="uppercase">
							</td>
						</tr>
						<tr>
							<td>Keterangan</td>
							<td>
								<textarea id="txtKeterangan" name="keterangan" class="uppercase" rows="5" style="resize: none;"></textarea>
							</td>
						</tr>
						<tr>
							<td>Tanda Tangan</td>
							<td>
								<div class="" style="padding: 0px; position: relative;">
									<div style="min-height: 82px; width: 216px; margin: 0; background: #FFFFFF; border: 1px solid #CACACA;">
										<img id="imgTtd" src="<?php echo site_url('sdm/mst_pegawai/load_image_by_kode_pegawai/ttd/') ?>" alt="" width="100%" height="auto">
									</div>
								</div>
								<input type="file" id="btnBrowseTtd" name="ttd" accept="image/jpg">
								<input type="hidden" id="hiddenBase64ImageDataTtd" name="base64ImageDataTtd" accept="image/jpg">
							</td>
						</tr>
						<tr>
							<td>Paraf</td>
							<td>
								<div class="" style="padding: 0px; position: relative;">
									<div style="min-height: 82px; width: 216px; margin: 0; background: #FFFFFF; border: 1px solid #CACACA;">
										<img id="imgParaf" src="<?php echo site_url('sdm/mst_pegawai/load_image_by_kode_pegawai/paraf/') ?>" alt="" width="100%" height="auto">
									</div>
								</div>
								<input type="file" id="btnBrowseParaf" name="paraf" accept="image/jpg">
								<input type="hidden" id="hiddenBase64ImageDataParaf" name="base64ImageDataParaf" accept="image/jpg">
							</td>
						</tr>
						<tr>
							<td>Petugas Input</td>
							<td>
								<input type="text" id="inputPetugas" name="petugas" readonly value="<?php echo strtoupper($username); ?>">
							</td>
						</tr>
					</table>
				</div>
				<div class="well">
					<table class="fixedCol">
						<tr>
							<td>Alasan Ubah</td>
							<td>
								<?php dropdownRefAlasan($attributes = 'id="selectRefAlasan" name="refAlasan"'); ?>
							</td>
						</tr>
						<tr>
							<td>Keterangan Ubah</td>
							<td>
								<textarea id="txtAlasanUbah" name="alasanUbah" style="resize: none;" required></textarea>
							</td>
						</tr>
					</table>
				</div>
				<div class="well" style="text-align: center;">
					<div class="btn-group">
						<button class="btn btn-success" type="button" id="btnSimpan"><i class="icon-download-alt"></i> Simpan</button>
						<button class="btn btn-danger" type="button" id="btnBatal"><i class="icon-remove"></i> Batal</button>
					</div>
				</div>
			</div>
		</div>
		<div class="row-fluid">
			<div class="span12"></div>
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
				<td style="width: 100px;"><label for="radNipCariDataPegawai">NIP</label></td>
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


<div id="mdlRiwayat" class="modal hide fade modal-extra-width init-top" tabindex="-1" role="dialog" aria-labelledby="mdlRiwayatLabel" aria-hidden="true" data-keyboard="false">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlRiwayatLabel">Detail Riwayat Data Pegawai</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<div id="wrapperHotContentRiwayat" class="span6">
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">RIWAYAT PERUBAHAN</h4>
					<span id="loadingRiwayatDataPegawai" class="fa fa-2x fa-spinner fa-spin" style="display: none;"></span>
				</div>
				<div id="hotContentRiwayat"></div>
			</div>
			<div id="wrapperHotContentRiwayatDetail" class="span6">
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">DETAIL RIWAYAT PERUBAHAN</h4>
					<span id="loadingRiwayatDataPegawaiDetail"class="fa fa-2x fa-spinner fa-spin" style="display: none;"></span>
				</div>
				<div id="hotContentRiwayatDetail"></div>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div>

<div id="mdlSkSipDokter" class="modal hide fade modal-extra-width init-top" tabindex="-1" role="dialog" aria-labelledby="mdlSkSipDokterLabel" aria-hidden="true" data-keyboard="false">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlSkSipDokterLabel">SK SIP Dokter</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<h4 style="padding-top: 5px;">SK SURAT IJIN PRAKTEK DOKTER</h4>
			<?php $this->load->view('sdm/view_frm_sk_sip_dokter'); ?>
			<div class="row-fluid wrapper-judul">
				<h4 class="judul">Histori SIP Dokter</h4>
			</div>
			<div class="span12" style="margin-left: 0px;">
				<div id="htContentSipDokter"></div>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div>

<!-- MODAL PRATINJAU FILE -->
<div id="mdlPreviewFileSipDokter" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlPreviewFileSipDokterLabel" aria-hidden="true">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlPreviewFileSipDokterLabel">SIP Dokter</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid well" style="text-align: center;">
			<div id="previewFileSipDokter">
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div> 
<!-- END OF MODAL -->

<!-- MODAL PRATINJAU TANDA TANGAN -->
<div id="mdlPreviewTtd" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlPreviewTtdLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
	<div class="modal-header">
		<h3 id="mdlPreviewTtdLabel"><i>Upload</i> Tanda Tangan</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid well" style="text-align: center;">
			<div id="divCropTtd"></div>
		</div>
	</div>
	<div class="modal-footer">
		<button id="btnCropTtdOk" class="btn btn-success" data-dismiss="modal" aria-hidden="true">OK</button>
		<button id="btnCropTtdBatal" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
	</div>
</div> 
<!-- END OF MODAL -->

<!-- MODAL PRATINJAU TANDA TANGAN -->
<div id="mdlPreviewParaf" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="mdlPreviewParafLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
	<div class="modal-header">
		<h3 id="mdlPreviewParafLabel"><i>Upload</i> Paraf</h3>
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
				$hotContentRiwayat = $('#hotContentRiwayat'),
				$hotInstanceRiwayat = $hotContentRiwayat.handsontable('getInstance'),
				$hotContentRiwayatDetail = $('#hotContentRiwayatDetail'),
				$hotInstanceRiwayatDetail = $hotContentRiwayatDetail.handsontable('getInstance'),
				$filterStatusKepegawaian = $('#filterStatusKepegawaian'),
				loginAsSdmAdmin = '<?php echo $loginAsSdmAdmin; ?>',
				loginAsSuperAdmin = '<?php echo $loginAsSuperAdmin; ?>',
				$htContentSipDokter = $('#htContentSipDokter'),
				$htInstanceSipDokter = $htContentSipDokter.handsontable('getInstance')
				;

		initTable();
		initTableRiwayat();
		initTableRiwayatDetail();
		initTableSipDokter();

		// not allowed to edit handkey field
		$('#inputHandKey').prop('disabled', true);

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
			$('#imgTtd').prop('src', '');
			$('#imgParaf').prop('src', '');

			$('#statusAktif').click();
			$('#selectNegara').val('62');

			$('#viewPage').hide();
			$('#formPage').show();

			$('#statusAktif').click();
			$('#inputKodePegawai').val('');
			$('#btnSimpan').prop('disabled', false);

		});

		$(document).on('click', '#btnView', function () {
			$requestedPage.val('view');
			$('#viewPage').show();
			$('#formPage').hide();
		});

		$(document).on('click', '#btnSimpan', function () {
			$frmMstPegawai = $('#frmMstPegawai');
			if ($frmMstPegawai.valid()) {
				var formData = new FormData($('#frmMstPegawai')[0]);
				$.ajax({
					url: '<?php echo site_url('sdm/ubah_data_pegawai/save') ?>',
					type: 'post',
					dataType: 'json',
					// data: $frmMstPegawai.serialize(),
					enctype: 'multipart/form-data',
					data: formData,
					cache: false,
					contentType: false,
					processData: false,
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang menyimpan data..');
					},
					success: function (response) {

						if (response.save == "1") {
							bootbox.alert(response.msg, function (event) {
							});
						} else {
							bootbox.alert(response.msg);
						}
						refreshFoto(response.kodePegawai);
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

		$('#btnBatal').on('click', function (event) {
			clearForm('frmMstPegawai', 'input[type="hidden"], input[type="radio"], #inputPetugas');
			$('#imgTtd').prop('src', '');
			$('#imgParaf').prop('src', '');

			resetValidationForm('frmMstPegawai');
			$('#inputStatusMeninggalFalse').prop('checked', true);

			$('#statusAktif').click();
			$('#inputKodePegawai').val('');
			$('#btnSimpan').prop('disabled', false);
			$('#btnView').trigger('click');
		});

		$('#btnSubmitFilter').on('click', function (event) {
			$.ajax({
				url: '<?php echo site_url('sdm/ubah_data_pegawai/loadDataPegawai') ?>',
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
				url: '<?php echo site_url('sdm/ubah_data_pegawai/searchDataPegawai') ?>',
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
					if (response.dataPegawai.length) {
						$htInstance.loadData(response.dataPegawai);
						$('#mdlCariDataPegawai').modal('hide');
					} else {
						toastr.warning("Tidak ada data yang cocok dengan kriteria pencarian.");
						setTimeout(function () {
							$('#inputNamaCariDataPegawai').focus();
						}, 100);
					}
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


		var canvas = $('#imgFotoPreview').get(0);
		var context = canvas.getContext('2d');
		$('#btnBrowse').on('change', function (event) {
			$('#imgFotoPreview').show();
			var file = this.files[0];
			var reader = new FileReader();
			reader.onload = function (evt) {
				var img = new Image();
				img.onload = function () {
					var width = canvas.width;
					var height = canvas.height;
					var x = 0;
					var y = 0;
					var is_portrait = this.width / this.height < 1 ? true : false;
					if (is_portrait) {
						new_width = width;
						new_height = width * this.height / this.width;
						y = -((new_height / 2) - (height / 2));
					} else {
						new_width = height * this.width / this.height;
						new_height = height;
						x = -((new_width / 2) - (width / 2));
					}
					context.clearRect(0, 0, canvas.width, canvas.height);
					context.drawImage(this, x, y, new_width, new_height);
					context.font = "24px verdana";
					context.fillStyle = 'rgba(255,255,255,0.5)';
					context.fillText('PREVIEW', 10, 30);
					context.fillStyle = 'rgba(0,0,0,0.5)';
					context.fillText('PREVIEW', 10, 170);
					var pngUrl = canvas.toDataURL();
				}
				img.src = evt.target.result;
			}
			reader.readAsDataURL(file);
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
			//endDate: currentDate(getServerDate()),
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
			$('#' + container).find('input, select, button').each(function (i, val) {
				$(this).prop('disabled', false);
			});
		}

		function disableForm(container) {
			$('#' + container).find('input, select, button').each(function (i, val) {
				$(this).prop('disabled', true);
			});
		}

		function clearForm(container, notSelector) {
			$('#' + container).find('input:not([type="button"]), select, textarea').not(notSelector).each(function (i, val) {
				var $this = $(this);
				if ($this.prop('tagName').toLowerCase() == 'select') {
					$this.val($(this).find('option').eq(0).val());
				} else if ($this.prop('tagName').toLowerCase() == 'input') {
					if ($this.prop('type').toLowerCase() == 'checkbox') {
						$this.prop('checked', false);
					} else if ($this.prop('type').toLowerCase() == 'radio') {
						var tmpName = $this.prop('name');
						$('[name="' + tmpName + '"]:first').prop('checked', true);
					} else {
						$this.val('');
					}
				} else if ($this.prop('tagName').toLowerCase() == 'textarea') {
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
					alamat: null,
					detailRiwayat: 'null'
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>NIP</b>',
					'<b>PIN HANDKEY</b>',
					'<b>NAMA</b>',
					'<b>TEMPAT LAHIR</b>',
					'<b>TANGGAL LAHIR/UMUR</b>',
					'<b>ALAMAT</b>',
					'<b>UBAH</b>',
					'<b>DETAIL RIWAYAT</b>'
				],
				columns: [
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
					{
						data: 'ubah',
						type: 'text',
						readOnly: true
					},
					{
						data: 'detailRiwayat',
						type: 'text',
						readOnly: true
					},
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRender
				},
				afterSelectionEndByProp: function (r1, p1, r2, p2) {
					afterSelectionEndByProp(r1, p1, r2, p2);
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

			if (prop == 'detailRiwayat') {
				var $icon = $('<i></i>');
				$icon.addClass("fa fa-lg fa-history");
				$(td).empty().append($icon);
				$(td).css('cursor', 'pointer');
				$(td).addClass('btn-info');
				$(td).css({
					textAlign: 'center'
				});
			} else if (prop == 'ubah') {
				var $icon = $('<i></i>');
				$icon.addClass("fa fa-lg fa-edit");
				$(td).empty().append($icon);
				$(td).css('cursor', 'pointer');
				$(td).addClass('btn-warning');
				$(td).css({
					textAlign: 'center'
				});
			} else {

				$(td).on('dblclick', function (event) {
					ajaxLoadDataPegawaiByKodePegawai();

					event.stopImmediatePropagation();
				});
			}
		}

		function ajaxLoadDataPegawaiByKodePegawai(kode_pegawai) {
			var selectedDetailRow,
					kodePegawai
					;
			if (kode_pegawai) {
				kodePegawai = kode_pegawai;
			} else {
				selectedDetailRow = $htInstance.getSelected();
				kodePegawai = $htInstance.getDataAtRowProp(selectedDetailRow[0], 'kodePegawai');
			}

			$.ajax({
				url: '<?php echo site_url('sdm/ubah_data_pegawai/loadDataPegawaiByKodePegawai'); ?>',
				type: 'post',
				dataType: 'json',
				data: {
					kodePegawai: kodePegawai
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang meminta data dari server. Mohon tunggu.');

					clearForm('frmMstPegawai', 'input[type="hidden"], input[type="radio"], #inputPetugas');
					$('#imgTtd').prop('src', '');
					$('#imgParaf').prop('src', '');
				},
				success: function (response) {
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
					$('#inputNip').val(response.nip);
					$('#inputHandKey').val(response.handKey);

					if (response.jenisTenaga == '1') {
						$('#rdoKesehatan').prop('checked', true);
					} else {
						$('#rdoNonKesehatan').prop('checked', true);
					}
					onChangeJenisTenaga(response.jenisTenaga);

					$('#selectSmfPegawai').prop('disabled', true);
					$('#selectSubSmfPegawai').prop('disabled', true);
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
					$('#inputTinggiBadan').val(response.tinggiBadan);
					$('#inputBeratBadan').val(response.beratBadan);
					$('#selectBentukRambut').val(response.bentukRambut);
					$('#selectBentukMuka').val(response.bentukMuka);
					$('#selectWarnaKulit').val(response.warnaKulit);
					$('#inputCiriKhusus').val(response.ciriKhusus);
					$('#inputCacatTubuh').val(response.cacatTubuh);
					$('#txtKeterangan').val(response.keterangan);

					$('#viewPage').hide();
					$('#formPage').show();

					$requestedPage.val('create');
					$requestedPage.trigger('change');

					if (loginAsSdmAdmin == '1' || loginAsSuperAdmin == '1') {
						$('#inputHandKey').prop('disabled', false);
					} else {
						$('#inputHandKey').prop('disabled', true);
					}

					refreshFoto(kodePegawai);
				},
				error: function (jqXHR) {
					console.log(jqXHR.statusText);
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		}

		function refreshFoto(kodePegawai) {
			$('#imgFoto').prop('src', '');
			setTimeout(function () {
				$('#imgFoto').prop('src', '<?php echo site_url("sdm/mst_pegawai/load_image_by_kode_pegawai/foto") ?>/' + kodePegawai + '?r=' + Math.random());
				$('#imgTtd').prop('src', '<?php echo site_url("sdm/mst_pegawai/load_image_by_kode_pegawai/ttd") ?>/' + kodePegawai + '?r=' + Math.random());
				$('#imgParaf').prop('src', '<?php echo site_url("sdm/mst_pegawai/load_image_by_kode_pegawai/paraf") ?>/' + kodePegawai + '?r=' + Math.random());

			}, 500);
			$('#imgFotoPreview').hide();
		}

		$('#inputNip').on('keyup', function (e) {
			var $this = $(this),
					nip = $this.val()
					;

			ajaxCheckNipExist(nip);
		});

		var request;
		function ajaxCheckNipExist(nip) {

			if (request) {
				request.abort();
			}

			request = $.ajax({
				url: '<?php echo site_url('sdm/ubah_data_pegawai/checkNipExist') ?>',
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

		function afterSelectionEndByProp(r1, p1, r2, p2) {
			if (p1 == 'detailRiwayat') {

				var kodePegawai = $htInstance.getDataAtRowProp(r1, 'kodePegawai');

				$.ajax({
					url: '<?php echo site_url('sdm/ubah_data_pegawai/loadRiwayatDataPegawai'); ?>',
					type: 'post',
					dataType: 'json',
					data: {
						kodePegawai: kodePegawai
					},
					beforeSend: function () {
						$('#loadingRiwayatDataPegawai').show();
					},
					success: function (response) {
						$hotInstanceRiwayat.loadData(response.data);
					},
					error: function () {
						bootbox.alert('Terjadi kesalahan saat meminta data dari server. Mohon hubungi adminstrator.');
					},
					complete: function () {
						$('#loadingRiwayatDataPegawai').hide();
					}
				});

				$('#mdlRiwayat').modal('show');
			} else if (p1 == 'ubah') {
				ajaxLoadDataPegawaiByKodePegawai();
			}
		}

		$('#mdlRiwayat').on('shown', function (e) {
			$hotInstanceRiwayat.render();
			$hotInstanceRiwayatDetail.loadData([]);
		});

		$('#inputStatusMeninggalTrue').on('click', function () {
			$('#statusNonAktif').click();
		});

		/*
		 * INIT RIWAYAT
		 */
		function initTableRiwayat() {
			$hotContentRiwayat.handsontable({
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
					'<b>ALASAN UBAH</b>',
					'<b>DETAIL</b>'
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
					},
					{
						data: 'DETAIL',
						type: 'text',
						readOnly: true
					}
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRenderRiwayat
				},
				afterSelectionEndByProp: function (r1, p1, r2, p2) {
					afterSelectionEndByPropRiwayat(r1, p1, r2, p2);
				}
			});
			$hotInstanceRiwayat = $hotContentRiwayat.handsontable('getInstance');
		}

		// RENDER HANDS ON TABLE
		function tabelRenderRiwayat(instance, td, row, col, prop, value, cellProperties) {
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

			if (prop == 'DETAIL') {
				var $icon = $('<i></i>');
				$icon.addClass("fa fa-lg fa-check");
				$(td).empty().append($icon);
				$(td).css('cursor', 'pointer');
				$(td).addClass('btn-info');
				$(td).css({
					textAlign: 'center'
				});
			}
		}

		function afterSelectionEndByPropRiwayat(r1, p1, r2, p2) {
			if (p1 == 'DETAIL') {

				var riwayatKode = $hotInstanceRiwayat.getDataAtRowProp(r1, 'RIWAYAT_KODE');

				$.ajax({
					url: '<?php echo site_url('sdm/ubah_data_pegawai/loadRiwayatDataPegawaiDetail'); ?>',
					type: 'post',
					dataType: 'json',
					data: {
						riwayatKode: riwayatKode
					},
					beforeSend: function () {
						$('#loadingRiwayatDataPegawaiDetail').show();
					},
					success: function (response) {

						$hotInstanceRiwayatDetail.loadData(response.data);
					},
					error: function () {
						bootbox.alert('Terjadi kesalahan saat meminta data dari server. Mohon hubungi adminstrator.');
					},
					complete: function () {
						$('#loadingRiwayatDataPegawaiDetail').hide();
					}
				});
			}
		}
		/*
		 * INIT RIWAYAT DETAIL
		 */
		function initTableRiwayatDetail() {
			$hotContentRiwayatDetail.handsontable({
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
					this.renderer = tabelRenderRiwayatDetail
				}
			});
			$hotInstanceRiwayatDetail = $hotContentRiwayatDetail.handsontable('getInstance');
		}

		// RENDER HANDS ON TABLE
		function tabelRenderRiwayatDetail(instance, td, row, col, prop, value, cellProperties) {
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

		$('[name="jenisTenaga"]').on('change', function () {
			var $this = $(this)
					, currentVal = $this.val()
					;
			onChangeJenisTenaga(currentVal);
		});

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

		$('#selectSmfPegawai').on('focus', function () {
			$('#selectSmfPegawai').blur();
		});

		$('#btnMdlSkSipDokter').on('click', function () {
			initFormSipDokter();
		});

		function initFormSipDokter() {
			clearForm('frmSipDokter');
			$('.input-date', '#frmSipDokter').val(getServerDate());
			resetValidationForm('frmSipDokter');

			if ($('#rdoKesehatan').is(':checked')) {
				var kodePegawai = $('#inputKodePegawai').val();

				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadSpesialisasiDokter') ?>',
					type: 'post',
					dataType: 'json',
					beforeSend: function () {
						showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
						enableForm('frmSipDokter');
						clearForm('frmSipDokter');
						resetValidationForm('frmSipDokter');
						$('.input-date', '#mdlSkSipDokter').val(getServerDate());
					},
					data: {
						kodePegawai: kodePegawai
					},
					success: function (response) {
						if (response) {
							if (response.dataSpesialisasi) {
								$('#idJenisDokterSpesialis').val(response.dataSpesialisasi);
							} else {
								$('#idJenisDokterSpesialis').val($('#idJenisDokterSpesialis option:first').val());
							}

							if (response.dataSmf) {
								$('#idSmf').val(response.dataSmf);
							} else {
								$('#idSmf').val($('#idSmf option:first').val());
							}

							var kodeSmf = $('#idSmf').val();
							var objParams = {};
							objParams.kodeSmf = kodeSmf;

							var kodeSubSmf = response.dataSubSmf;
							getSubSmfByParams(objParams, kodeSubSmf, '#selectSubSmf');
						}
					},
					complete: function () {
						hideLoadingNotification();
					}
				});

				ajaxHistorySipDokter(kodePegawai, function (response) {
					$htInstanceSipDokter.loadData(response);

					$('#mdlSkSipDokter').modal('show');
				});
			}
		}

		function ajaxHistorySipDokter(kodePegawai, callback) {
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

		$('#mdlSkSipDokter').on('shown', function () {
			$htInstanceSipDokter.render();
		});

		$('#dateTanggalAwalBerlakuSkDokter').on('changeDate', function (e) {
			var tglAwal = $('#inputTanggalAwalBerlakuSipDokter').val();
			var tglAkhir = $('#inputTanggalAkhirBerlakuSipDokter').val();
			var tglValid = validateTglAwalAkhir(tglAwal, tglAkhir);

			if (!tglValid) {
				bootbox.alert("Tanggal awal berlaku tidak boleh lebih besar dari tanggal akhir.", function () {
					$('#inputTanggalAkhirBerlakuSipDokter').val(tglAwal);
					$('#inputTanggalAkhirBerlakuSipDokter').focus();
				});
			}
			e.stopImmediatePropagation();
			return false;
		});

		$('#dateTanggalAkhirBerlakuSkDokter').on('changeDate', function (e) {
			var tglAwal = $('#inputTanggalAwalBerlakuSipDokter').val();
			var tglAkhir = $('#inputTanggalAkhirBerlakuSipDokter').val();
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

		$(document).on('change', '#idSmf', function () {
			var objParams = {};
			objParams.kodeSmf = $(this).val();

			getSubSmfByParams(objParams, '', '#selectSubSmf');
		});

		$('.input-date').inputmask('d-m-y', {"oncomplete": function () {}});

		$('#btnTambahSipDokter').remove();
		$('#btnUbahSipDokter').remove();
		enableForm('frmSipDokter');

		$('#frmSipDokter table').find('tr:first').find('td:eq(3)').css({'width': '175px'});

		$('#btnBatalSipDokter').on('click', function () {
			$('#mdlSkSipDokter').modal('hide');
		});

		$(document).on('click', '#btnSimpanSipDokter', function (event) {

			if ($('#frmSipDokter').valid()) {
				var kodePegawai = $('#inputKodePegawai').val();

				var form = $('#frmSipDokter')[0];
				var data = new FormData(form);

				data.append('kodePegawai', kodePegawai);

				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/saveSipDokter'); ?>',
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
							initFormSipDokter();

							$.ajax({
								url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistorySipDokter'); ?>',
								type: 'post',
								dataType: 'json',
								data: {
									kodePegawai: kodePegawai
								},
								success: function (response) {
									$htInstanceSipDokter.loadData(response);

									// set new values to the fields
									var kodeSmf = response[0].kodeKsm;
									var subSmfPegawai = response[0].kodeSubKsm;

									$('#selectSmfPegawai').val(kodeSmf);
									var objParams = {};
									objParams.kodeSmf = kodeSmf;
									getSubSmfByParams(objParams, subSmfPegawai);
								},
								complete: function (jqXHR) {
									hideLoadingNotification();
								}
							});
						}
						bootbox.alert(response.msg);
					},
					error: function (jqXHR) {
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
		});

		var cropWidth = 200;
		var cropHeight = 200;

		var $divCropTtd = $('#divCropTtd');
		$('#btnBrowseTtd').on('change', function (event) {

			var file = event.target.files[0];
			var reader = new FileReader();
			reader.onload = function (readerEvent) {

				$divCropTtd.croppie({
					enableExif: true,
					viewport: {width: cropWidth, height: cropHeight, type: 'square'},
					boundary: {width: 300, height: 300}
				});

				$divCropTtd.croppie('bind', {
					url: readerEvent.target.result
				}).then(function () {
					console.log('jQuery bind complete');
				});

			}; // end of reader.onload

			reader.readAsDataURL(file);

			$('#mdlPreviewTtd').modal('show');
		});

		$('#mdlPreviewTtd').on('shown', function () {
			$divCropTtd.croppie('bind');
		});

		$('#mdlPreviewTtd').on('hidden', function () {
			$divCropTtd.croppie('destroy');
		});

		$('#btnCropTtdOk').on('click', function (event) {
			$divCropTtd.croppie('result', {
				type: 'canvas',
				size: 'viewport'
			}).then(function (response) {
				$('#imgTtd').prop('src', response);
				$('#hiddenBase64ImageDataTtd').val(response);
			});
		});

		$('#btnCropTtdBatal').on('click', function (event) {
			$('#btnBrowseTtd').val('');
		});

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

		function initTableSipDokter() {
			$htContentSipDokter.handsontable({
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
					'<b>NAMA SUB KSM</b>',
					'<b>STATUS AKTIF</b>',
					'<b>FILE SIP</b>'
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
					}
				],
				cells: function (row, col, prop) {
					this.renderer = hotRenderSipDokter;
				},
			});
			$htInstanceSipDokter = $htContentSipDokter.handsontable('getInstance');
		}

		function hotRenderSipDokter(instance, td, row, col, prop, value, cellProperties) {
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

				if (currentProp == 'fileSipDokter') {

					$.ajax({
						url: '<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSipDokter'); ?>',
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
								var $obj = null;
								if (response.mediaType.indexOf('application') > -1) {
									$obj = $('<object>');
									$obj.prop('type', response.mediaType);
									$obj.prop('data', response.src);
									$obj.css({
										"width": '100%',
										"min-height": '500px'
									});

								} else {
									$obj = $('<img>');
									$obj.prop('src', response.src);
								}

								$('#previewFileSipDokter').html($obj);
								$('#mdlPreviewFileSipDokter').modal('show');
							} else {
								$('.bootbox div.modal-body').before('<div class="modal-header btn-warning manual-header blinkHeader"><h4 class=""></h4></div>');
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

				e.stopImmediatePropagation();
			});
		}

		function getSubSmfByParams(objParams, setVal, targetIdSubSmf) {
			$.ajax({
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getSubSmfByParams'); ?>",
				type: 'get',
				dataType: 'json',
				data: objParams,
				beforeSend: function () {
					showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
				},
				success: function (response) {
					var subSmfSelector = '';
					if (typeof targetIdSubSmf === 'undefined') {
						subSmfSelector = '#selectSubSmfPegawai';
					} else {
						subSmfSelector = targetIdSubSmf;
					}

					$(subSmfSelector).empty();

					var options = '';
					if (typeof setVal !== 'undefined') {
						options = jsonToOptions(response.data, setVal);
					} else {
						options = jsonToOptions(response.data);
					}
					$(subSmfSelector).html(options);
				},
				error: function () {
					bootbox.alert("Terjadi kesalahan saat mengambil data Sub SMF dari server.");
				},
				complete: function () {
					hideLoadingNotification();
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

		function validateTglAwalAkhir(tglAwal, tglAkhir) {
			var splitTglAwal = tglAwal.split('-');
			var splitTglAkhir = tglAkhir.split('-');
			var revTglAwal = splitTglAwal.slice().reverse().join('');
			var revTglAkhir = splitTglAkhir.slice().reverse().join('');

			if (revTglAwal <= revTglAkhir) {
				return true;
			} else {
				return false;
			}
		}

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
		<?php if(!empty($kode_pegawai)) : ?>
		ajaxLoadDataPegawaiByKodePegawai('<?php echo $kode_pegawai ?>');
		<?php endif; ?>
	}); // end of document ready
</script>