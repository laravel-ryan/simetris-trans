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
		width: 125px;
	}
	.uppercase {
		text-transform: uppercase;
	}
	.handsontable .currentRow {
		background-color: #B8B8CE;
	}
	.handsontable .current {
		background-color: #B8B8CE;
	}
	.handsontable td.deletedRow {
		background:#FF6767  ; 
		/*background:#98D4A3; */
	}
	body {
		padding-bottom: 40px;
	}
	div.wrapper-judul{
		background-color: #333;
		color:#FFFFFF;
		margin: 0px;
		text-align: justify;
		/*width: 1250px;*/
		width: 100%;
	}
	h4.judul{
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}
	.input-num {
		width: 160px;
	}
	.tab-content {
		overflow: visible;
	}

	@-webkit-keyframes toggleColor {
		0%{opacity:0.25;}
		50%{opacity:1;}
		100%{opacity:0.25;}
	}
	@-moz-keyframes toggleColor {
		0%{opacity:0.25;}
		50%{opacity:1;}
		100%{opacity:0.25;}
	}
	@-o-keyframes toggleColor {
		0%{opacity:0.25;}
		50%{opacity:1;}
		100%{opacity:0.25;}
	}
	@keyframes toggleColor {
		0%{opacity:0.25;}
		50%{opacity:1;}
		100%{opacity:0.25;}
	}

	ul.nav-tabs li:not(.active) .blinkTab {
		-webkit-animation: toggleColor 1.25s infinite;
		-moz-animation: toggleColor 1.25s infinite;
		-o-animation: toggleColor 1.25s infinite;
		animation: toggleColor 1.25s infinite;
	}
</style>


<div class="btn-group">
	<button data-toggle="modal" data-target="#mdlCariDataPegawai" id="btnCari" class="btn btn-info" ><i class="icon-search"></i>Cari Pegawai</button>
</div>

<span class="blinker right">SDM - TRANSAKSI PENUGASAN PEGAWAI</span>
<div class="row-fluid well" style="padding-bottom: 15px;">
	<h4>Data Pegawai</h4>
	<table>
		<tr>
			<td style="width: 120px;">Kode Pegawai</td>
			<td style="width: 250px;">
				<input type="text" id="hiddenKodePegawai" name="kodePegawai" class="input-small" readonly>
			</td>
			<td style="width: 120px;"></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td>NIP</td>
			<td>
				<input type="text" id="inputNip" name="nip" disabled> 
			</td>
			<td>Jenis Kelamin</td>
			<td>
				<label class="radio inline">
					<input type="radio" id="radJenisKelaminL" name="radJenisKelamin" value="1" checked disabled> Laki-laki
				</label>
				<label class="radio inline">
					<input type="radio" id="radJenisKelaminP" name="radJenisKelamin" value="0" disabled> Perempuan
				</label>
			</td>
		</tr>
		<tr>
			<td>Nama</td>
			<td>
				<input type="text" id="inputNama" name="nama" disabled> 
			</td>
			<td>Agama</td>
			<td>
				<?php showDropdownAgama('id="selectAgama" name="agama" disabled'); ?>
			</td>
		</tr>
		<tr>
			<td>Tempat Lahir</td>
			<td>
				<input type="text" id="inputTempatLahir" name="tempatLahir" disabled> 
			</td>
			<td>No. HP / Telp.</td>
			<td>
				<input type="text" id="inputNoHp" name="noHp" class="input-small" disabled>
				<span>/</span>
				<input type="text" id="inputNoTelp" name="noTelp" class="input-small" disabled>
			</td>
		</tr>
		<tr>
			<td>Tanggal Lahir / Umur</td>
			<td>
				<input type="text" id="inputTanggalLahir" name="tanggalLahir" class="input-small" disabled>
				<span>/</span>
				<input type="text" id="inputUmur" name="umur" class="input-small" disabled>
			</td>
			<td>Pangkat / Golongan</td>
			<td>
				<input type="text" id="inputPangkat" name="pangkat" class="input-small" disabled>
				<span>/</span>
				<input type="text" id="inputGolongan" name="golongan" class="input-small" disabled>
			</td>
		</tr>
	</table> 
</div>
<div class="row-fluid" style="margin-top: 3px;">
	<ul id="menuTabBtn" class="nav nav-tabs nav-well">
		<li class="active"><a id="tabSkPenugasan" href="#skPenugasan" data-toggle="tab">SK Penugasan</a></li>
		<li><a id="tabSkKetenagakerjaan" href="#skKetenagakerjaan" data-toggle="tab">SK Ketenagakerjaan</a></li>
		<li><a id="tabSkSipDokter" href="#skSipDokter" data-toggle="tab">sip dokter / sik perawat</a></li>
		<li><a id="tabSkCorpGrade" href="#skCorpGrade" data-toggle="tab">Corp. Grade</a></li>
		<li><a id="tabSkJabFungsional" href="#skJabFungsional" data-toggle="tab">Jab. Fungsional</a></li>
		<li><a id="tabSkDokterSpesialis" href="#skDokterSpesialis" data-toggle="tab">Spesialisasi Dokter</a></li>
		<li><a id="tabSkGolonganPegawai" href="#skGolonganPegawai" data-toggle="tab" >Kenaikan Pangkat</a></li>
		<li><a id="tabSkCpns" href="#skCpns" data-toggle="tab" style="display: none;">SK CPNS</a></li>
		<li><a id="tabSkPns" href="#skPns" data-toggle="tab" style="display: none;">SK PNS</a></li>
		<li><a id="tabMasaAktifSipDokter" href="#masaAktifSipDokter" data-toggle="tab">Info Masa Berlaku SIP Dokter</a></li>
		<li><a id="tabTargetSkor" href="#targetSkor" data-toggle="tab">Target Skor</a></li>
		<li><a id="tabSkSpkDokter" href="#skSpkDokter" data-toggle="tab">SK SPK Dokter</a></li>
		<li><a id="tabJabStruktural" href="#jabStruktural" data-toggle="tab">Jab. Struktural</a></li>
		<li><a id="tabRiwayatPendidikan" href="#riwayatPendidikan" data-toggle="tab">Riwayat Pendidikan</a></li>
		<li><a id="tabStrPegawai" href="#strPegawai" data-toggle="tab">STR Pegawai</a></li>
	</ul>
	<div class="row-fluid well">
		<div id="tabContent" class="tab-content">
			<div class="tab-pane active" id="skPenugasan">
				<h4 style="padding-top: 5px;">SK PENUGASAN DAN PERPINDAHAN PEGAWAI</h4>
				<form id="frmPenugasan">
					<table>
						<tr>
							<td style="width: 80px;">No. SK</td>
							<td style="width: 370px;">
								<input type="hidden" id="hiddenAksiPenugasan" name="hiddenAksiPenugasan" value="create">
								<input type="hidden" id="hiddenIdTransPenugasan" name="hiddenIdTransPenugasan" value="">
								<input type="text" id="inputNoSkPenugasan" name="noSkPenugasan" disabled required>
							</td>
							<td style="width: 100px;">Tgl. Ditetapkan SK</td>
							<td>
								<div id="dateTanggalDitetapkanPenugasan" class="input-append date" style="margin-top: 0px">
									<input class="input-small" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanPenugasan" name="tanggalDitetapkanPenugasan" data-placement="bottom" readonly>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td style="width: 100px;">Tgl. Akhir</td>
							<td>
								<div id="dateAkhirPenempatan" class="input-append date" style="margin-top: 0px">
									<input class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAkhirPenempatan" name="inputTanggalAkhirPenempatan" data-placement="bottom" disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<!--<td>Status Aktif</td>
							<td>
								<label class="inline">
									<input type="radio" id="radStatusAktifYa" name="statusAktif" value="1" checked disabled> Ya
								</label>
								<label class="inline">
									<input type="radio" id="radStatusAktifTidak" name="statusAktif" value="0" disabled> Tidak
								</label>
							</td>-->
						</tr>
						<tr>
							<td>TMT</td>
							<td>
								<div id="dateTmtPenugasan" class="input-append date" style="margin-top: 0px">
									<input class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTmtPenugasan" name="tmtPenugasan" data-placement="bottom" disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td>Nama Pejabat</td>
							<td>
								<input type="text" id="inputNamaPejabatPenugasan" name="namaPejabatPenugasan" disabled style="width: 216px;">
							</td>
							<td>Dokumen Penugasan</td>
							<td>
								<input type="file" id="fileDokumenPenugasan" class="" name="fileDokumenPenugasan" style="margin-top: 4px;">
							</td>
						</tr>
						<tr>
							<td>Berlaku sampai</td>
							<td>
								<div id="dateAkhirBerlakuPenugasan" class="input-append date" style="margin-top: 0px">
									<input class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputAkhirBerlakuPenugasan" name="akhirBerlakuPenugasan" data-placement="bottom" disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td>Jabatan</td>
							<td>
								<select id="selectJabatanPenugasan" name="jabatanPenugasan" disabled>
								</select>								
							</td>
						</tr>
						<tr>
							<td>Satker</td>
							<td>
								<?php showDropdownSatkerTree('id="selectSatkerPenugasan" name="satkerPenugasan" style="width: 350px;" disabled') ?>
							</td>
							<td></td>
							<td>
							</td>
						</tr>
						<tr>
							<td colspan="3"></td>
							<td>
								<div class="btn-group" style="padding-top: 5px;">
									<button type="button" id="btnTambah" class="btn btn-primary">Tambah</button>
									<button type="button" id="btnUbah" class="btn btn-warning" disabled>Ubah</button>
									<button type="button" id="btnSimpan" class="btn btn-success" disabled>Simpan</button>
									<button type="button" id="btnBatal" class="btn btn-danger" disabled>Batal</button>
								</div>
							</td>
						</tr>
					</table>

				</form>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Penugasan Pegawai</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContent"></div>
				</div>
			</div>
			<div class="tab-pane" id="skKetenagakerjaan">
				<h4 style="padding-top: 5px;">SK JENIS KETENAGAKERJAAN PEGAWAI</h4>
				<form id="frmKetenagakerjaan">
					<table>
						<tr>
							<td style="width: 120px;">No. SK</td>
							<td style="width: 260px;">
								<input type="hidden" id="hiddenAksiKetenagakerjaan" name="hiddenAksiKetenagakerjaan" value="create">
								<input type="hidden" id="hiddenIdTransKetenagakerjaan" name="hiddenIdTransKetenagakerjaan" value="">
								<input type="text" id="inputNoSkKetenagakerjaan" name="noSkKetenagakerjaan" disabled required>
							</td>
							<td style="width: 100px;">Gelar Depan</td>
							<td>
								<input type="text" class="input-medium" id="inputGelarDepan" name="gelarDepan" disabled>
							</td>
							<td>Tgl. Awal Berlaku</td>
							<td>
								<div id="dateTanggalAwalKetenagakerjaan" class="input-append date" style="margin-top: 0px">
									<input class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAwalKetenagakerjaan" name="tanggalAwalKetenagakerjaan" data-placement="bottom" required disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>								
							</td>
						</tr>
						<tr>
							<td>Jenis Tenaga Kerja</td>
							<td>
								<?php dropdownJenisTengaKerja('id="selectJenisTenagaKerja" name="jenisKetenagakerjaan" required disabled', TRUE); ?>
							</td>
							<td style="width: 100px;">Gelar Belakang</td>
							<td>
								<input type="text" class="input-medium" id="inputGelarBelakang" name="gelarBelakang" disabled>
							</td>
							<td>Tgl. Akhir Berlaku</td>
							<td>
								<div id="dateTanggalAkhirKetenagakerjaan" class="input-append date" style="margin-top: 0px">
									<input class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAkhirKetenagakerjaan" name="tanggalAkhirKetenagakerjaan" data-placement="bottom" required disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>								
							</td>
						</tr>
						<tr>
							<td>Konsultan</td>
							<td>
								<div id="konsultanKetenagakerjaanContainer">
									<input type="hidden" id="selectKonsultanKetenagakerjaan" name="konsultanKetenagakerjaan" style="width: 140px;">
									<span class="">
										<button type="button" id="btnSimpanKonsultanKetenagakerjaan" class="btn btn-success"><i class="fa fa-save fa-lg"></i>&nbsp;Simpan Konsultan</button>
									</span>
								</div>
								<div id="notifKonsultanKetenagakerjaan"></div>
							</td>
							<td style="width: 100px;">Tgl. Ditetapkan SK</td>
							<td>
								<div id="dateTanggalDitetapkanKetenagakerjaan" class="input-append date" style="margin-top: 0px">
									<input class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanKetenagakerjaan" name="tanggalDitetapkanKetenagakerjaan" data-placement="bottom" required disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td>Dokumen SK</td>
							<td>
								<input type="file" id="fileDokumenKetenagakerjaan" class="" name="fileDokumenKetenagakerjaan" style="margin-top: 4px;">
							</td>
							<td></td>
						</tr>
						<tr>
							<td colspan="3"></td>
							<td>
								<div class="btn-group" style="padding-top: 5px;">
									<button type="button" id="btnTambahKetenagakerjaan" class="btn btn-primary">Tambah</button>
									<button type="button" id="btnUbahKetenagakerjaan" class="btn btn-warning" disabled>Ubah</button>
									<button type="button" id="btnSimpanKetenagakerjaan" class="btn btn-success" disabled>Simpan</button>
									<button type="button" id="btnBatalKetenagakerjaan" class="btn btn-danger" disabled>Batal</button>
								</div>
							</td>
							<td></td>
							<td></td>
						</tr>
					</table>

				</form>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Ketenagakerjaan Pegawai</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentKetenagakerjaan"></div>
				</div>
			</div>
			<div class="tab-pane" id="skSipDokter">
				<h4 style="padding-top: 5px;">SK SURAT IJIN PRAKTEK DOKTER</h4>

				<?php
				// load view form sk sip dokter
				$this->load->view('sdm/view_frm_sk_sip_dokter');
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori SIP Dokter</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentSipDokter"></div>
				</div>
			</div>
			<div class="tab-pane" id="skCorpGrade">
				<h4 style="padding-top: 5px;">Corp. Grade</h4>
				<form id="frmCorpGrade">
					<table>
						<input type="hidden" id="hiddenAksiCorpGrade" name="hiddenAksiCorpGrade" value="create">
						<input type="hidden" id="hiddenIdTransCorpGrade" name="hiddenIdTransCorpGrade" value="">
						<tr>
							<td style="width: 120px;">No. SK</td>
							<td style="width: 240px;">
								<input type="text" id="inputNoSkCorpGrade" name="noSkCorpGrade" disabled required>
							</td>
							<td>Grade 1</td>
							<td style="width: 240px;">
								<?php dropdownCorpGrade('id="selectGrade1CorpGrade" name="grade1CorpGrade" required disabled', TRUE); ?>
							</td>
							<td>Persentase Grade 1</td>
							<td style="width: 200px;">
								<input type="text" id="inputPersenGrade1CorpGrade" class="input-num numeric_percent" name="persenGrade1CorpGrade" required disabled>
							</td>
							<td>Nilai Grade 1</td>
							<td>
								<input type="text" id="inputNilaiGrade1CorpGrade" class="input-num numeric_percent" name="nilaiGrade1CorpGrade" required disabled>
							</td>
						</tr>
						<tr>
							<td style="width: 100px;">Tgl. Ditetapkan SK</td>
							<td>
								<div id="dateTanggalDitetapkanCorpGrade" class="input-append date" style="margin-top: 0px">
									<input class="input-small"value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanCorpGrade" name="tanggalDitetapkanCorpGrade" data-placement="bottom" readonly>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td>Grade 2</td>
							<td>
								<?php dropdownCorpGrade('id="selectGrade2CorpGrade" name="grade2CorpGrade" disabled', FALSE); ?>
							</td>
							<td>Persentase Grade 2</td>
							<td>
								<input type="text" id="inputPersenGrade2CorpGrade" class="input-num" name="persenGrade2CorpGrade" disabled>
							</td>
							<td>Nilai Grade 2</td>
							<td>
								<input type="text" id="inputNilaiGrade2CorpGrade" class="input-num" name="nilaiGrade2CorpGrade" disabled>
							</td>
						</tr>
						<tr>
							<td colspan="3"></td>
							<td>
								<div class="btn-group" style="padding-top: 5px;">
									<button type="button" id="btnTambahCorpGrade" class="btn btn-primary">Tambah</button>
									<button type="button" id="btnUbahCorpGrade" class="btn btn-warning" disabled>Ubah</button>
									<button type="button" id="btnSimpanCorpGrade" class="btn btn-success" disabled>Simpan</button>
									<button type="button" id="btnBatalCorpGrade" class="btn btn-danger" disabled>Batal</button>
								</div>
							</td>
						</tr>
					</table>
				</form>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Corp. Grade</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentCorpGrade"></div>
				</div>
			</div>
			<div class="tab-pane" id="skJabFungsional">
				<h4 style="padding-top: 5px;">Jabatan Fungsional</h4>
				<form id="frmJabFungsional">
					<table>
						<input type="hidden" id="hiddenAksiJabFungsional" name="hiddenAksiJabFungsional" value="create">
						<input type="hidden" id="hiddenIdTransJabFungsional" name="hiddenIdTransJabFungsional" value="">
						<tr>
							<td style="width: 170px;">Jenis Jabatan Fungs. RS</td>
							<td style="width: 240px;">
								<?php dropdownJenisJabatanFungsional('id="selectJenisJabatanFungsional" name="jenisJabatanFungsional" style="width: 217px;" disabled') ?>
							</td>
							<td>Masa Jabatan</td>
							<td style="width: 200px;">
								<input type="text" id="inputMasaJabFungsional" class="input-num numeric-masked" name="masaJabFungsional" required disabled>
							</td>
							<td>Dokumen SK</td>
							<td style="width: 200px;">
								<input type="file" id="fileDokumenJabfung" name="fileDokumenJabfung">
							</td>
						</tr>
						<tr>
							<td style="width: 170px;">Jenis Jabatan Fungs. Kemenkes</td>
							<td style="width: 240px;">
								<?php dropdownJenisJabatanFungsionalKemenkes('id="selectJenisJabatanFungsionalKemenkes" name="jenisJabatanFungsionalKemenkes" disabled') ?>
							</td>
							<td style="width: 100px;">Tgl. Ditetapkan SK</td>
							<td>
								<div id="dateTanggalDitetapkanJabFungsional" class="input-append date" style="margin-top: 0px">
									<input class="input-small"value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanJabFungsional" name="tanggalDitetapkanJabFungsional" data-placement="bottom" readonly>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td>Unit Instalasi</td>
							<td>
								<input type="text" id="selectUnitJabFungsional" name="unitJabFungsional" disabled style="width: 216px;">
							</td>
						</tr>
						<tr>
						    <td colspan="2">&nbsp;</td>
						    <td>Status Aktif</td>
						    <td>
							<input type="radio" name="statusAktifJabFungsional" value="1" id="inputStatusJabFungsionalYa" checked disabled/><label for="inputStatusJabFungsionalYa" style="margin-right: 10px;">Ya</label>
							<input type="radio" name="statusAktifJabFungsional" value="0" id="inputStatusJabFungsionalTidak" disabed/><label for="inputStatusJabFungsionalTidak">Tidak</label>
						    </td>
						    <td colspan="2">&nbsp;</td>
						</tr>
						<tr>
							<td colspan="3"></td>
							<td>
								<div class="btn-group" style="padding-top: 5px;">
									<button type="button" id="btnTambahJabFungsional" class="btn btn-primary">Tambah</button>
									<button type="button" id="btnUbahJabFungsional" class="btn btn-warning" disabled>Ubah</button>
									<button type="button" id="btnSimpanJabFungsional" class="btn btn-success" disabled>Simpan</button>
									<button type="button" id="btnBatalJabFungsional" class="btn btn-danger" disabled>Batal</button>
								</div>
							</td>
						</tr>
					</table>
				</form>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Jabatan Fungsional</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentJabFungsional"></div>
				</div>
			</div>
			<div class="tab-pane" id="skDokterSpesialis">
				<h4 style="padding-top: 5px;">Spesialisasi Dokter</h4>
				<form id="frmDokterSpesialis">
					<table>
						<input type="hidden" id="hiddenAksiDokterSpesialis" name="hiddenAksiDokterSpesialis" value="create">
						<input type="hidden" id="hiddenIdTransDokterSpesialis" name="hiddenIdTransDokterSpesialis" value="">
						<input type="hidden" id="hiddenIdUserVerif" name="hiddenIdUserVerif" value="">
						<tr>
							<td style="width: 120px;">No. SK</td>
							<td style="width: 240px;">
								<input type="text" id="inputNoSkDokterSpesialis" name="noSkDokterSpesialis" required disabled>
							</td>
							<td style="width: 150px;">Tgl. Ditetapkan SK</td>
							<td style="width: 240px;">
								<div id="dateTanggalDitetapkanDokterSpesialis" class="input-append date" style="margin-top: 0px">
									<input class="input-small"value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanDokterSpesialis" name="tanggalDitetapkanDokterSpesialis" data-placement="bottom" readonly>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td style="width: 100px;">Spesialisasi</td>
							<td style="width: 120px;">
								<input type="hidden" id="spesialisasiDokterSpesialisHidden" name="spesialisasiDokterSpesialisHidden">
								<?php dropdownAllJenisDokterSpesialis('id="selectSpesialisasiDokterSpesialis" name="spesialisasiDokterSpesialis" required disabled'); ?>
							</td>
						</tr>
						<tr>
							<td>Spesialiasi Utama</td>
							<td>
								<label class="radio inline">
									<input type="radio" id="radSpesialisasiUtamaYaDokterSpesialis" name="spesialisasiUtamaDokterSpesialis" value="1" disabled> Ya
								</label>
								<label class="radio inline">
									<input type="radio" id="radSpesialisasiUtamaTidakDokterSpesialis" name="spesialisasiUtamaDokterSpesialis" value="0" checked disabled> Tidak
								</label>
							</td>
							<td>Tanggal Mulai Berlaku</td>
							<td>
								<div id="dateTanggalAwalDokterSpesialis" class="input-append date" style="margin-top: 0px">
									<input class="input-small"value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAwalDokterSpesialis" name="tanggalAwalDokterSpesialis" data-placement="bottom" readonly>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>                                                 
							</td>
							<td>Tgl. Verif</td>
							<td>
								<div id="dateTanggalVerifDokterSpesialis" class="input-append date" style="margin-top: 0px">
									<input class="input-small"value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalVerifDokterSpesialis" name="tanggalVerifDokterSpesialis" data-placement="bottom" readonly>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
						</tr>
						<tr>
							<td>SMF</td>
							<td>
								<?php dropdownAllSmf('id="selectSmfDokterSpesialis" name="smfDokterSpesialis" required disabled'); ?>
							</td>
							<td>Sudah Terverifikasi?</td>
							<td>
								<label class="radio inline">
									<input type="radio" id="radStatusVerifYaDokterSpesialis" name="statusVerifDokterSpesialis" value="1" disabled> Ya
								</label>
								<label class="radio inline">
									<input type="radio" id="radStatusVerifTidakDokterSpesialis" name="statusVerifDokterSpesialis" value="0" checked disabled> Tidak
								</label>
							</td>                                          
							<td style="width: 100px;">&nbsp;</td>
							<td>&nbsp;</td>
							<td></td>
							<td></td>
						</tr>
						<tr>
							<td colspan="3"></td>
							<td>
								<div class="btn-group" style="padding-top: 5px;">
									<button type="button" id="btnTambahDokterSpesialis" class="btn btn-primary">Tambah</button>
									<button type="button" id="btnUbahDokterSpesialis" class="btn btn-warning" disabled>Ubah</button>
									<button type="button" id="btnSimpanDokterSpesialis" class="btn btn-success" disabled>Simpan</button>
									<button type="button" id="btnBatalDokterSpesialis" class="btn btn-danger" disabled>Batal</button>
								</div>
							</td>
						</tr>                        
					</table>
				</form>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Spesialisasi Dokter</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentDokterSpesialis"></div>
				</div>
			</div>
			<div class="tab-pane" id="skGolonganPegawai">
				<h4 style="padding-top: 5px;">Golongan Pegawai</h4>
				<form id="frmGolonganPegawai">
					<table>
						<input type="hidden" id="hiddenAksiGolonganPegawai" name="hiddenAksiGolonganPegawai" value="create">
						<input type="hidden" id="hiddenIdTransGolonganPegawai" name="hiddenIdTransGolonganPegawai" value="">
						<tr>
							<td style="width: 150px;">Tgl. Ditetapkan SK</td>
							<td style="width: 240px;">
								<div id="dateTanggalDitetapkanGolonganPegawai" class="input-append date" style="margin-top: 0px">
									<input class="input-small"value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanGolonganPegawai" name="tanggalDitetapkanGolonganPegawai" data-placement="bottom" readonly>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td style="width: 100px;">Golongan</td>
							<td style="width: 290px;">
								<?php dropdownGolonganPegawaiByLevel('id="selectGolonganPegawai" name="golonganPegawai" required disabled', TRUE, array('level' => array('1'))); ?>
							</td>
						</tr>
						<tr>
							<td>Masa Jabatan</td>
							<td>
								<input type="text" id="inputMasaJabatanGolonganPegawai" name="masaJabatanGolonganPegawai" class="input-small numeric-masked" maxlength="3" required disabled>
							</td>
							<td>Status Aktif</td>
							<td>
								<label class="inline">
									<input type="radio" id="radStatusAktifYaGolonganPegawai" name="statusAktifGolonganPegawai" value="1" disabled> Ya
								</label>
								<label class="inline">
									<input type="radio" id="radStatusAktifTidakGolonganPegawai" name="statusAktifGolonganPegawai" value="0" checked disabled> Tidak
								</label>
							</td>
						</tr>
						<tr>
							<td colspan="3"></td>
							<td>
								<div class="btn-group" style="padding-top: 5px;">
									<button type="button" id="btnTambahGolonganPegawai" class="btn btn-primary">Tambah</button>
									<button type="button" id="btnUbahGolonganPegawai" class="btn btn-warning" disabled>Ubah</button>
									<button type="button" id="btnSimpanGolonganPegawai" class="btn btn-success" disabled>Simpan</button>
									<button type="button" id="btnBatalGolonganPegawai" class="btn btn-danger" disabled>Batal</button>
								</div>
							</td>
						</tr>                        
					</table>
				</form>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Golongan Pegawai</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentGolonganPegawai"></div>
				</div>
			</div>
			<div class="tab-pane" id="masaAktifSipDokter">
				<h4 style="padding-top: 5px;">MASA BERLAKU SIP DOKTER</h4>
				<form id="frmFilterMasaAktifSipDokter">
					<table>
						<tr>
							<td style="padding-right: 5px;">Akan berakhir dalam</td>
							<td colspan="2">
								<select id="selectPeriodeFilterMasaAktifSipDokter" name="periodeFilter">
									<option value="3">3 Bulan</option>
									<option value="6">6 Bulan</option>
								</select>
							</td>
							<td style="padding-left: 2px; padding-right: 5px">
								<button type="button" id="btnPreviewMasaAktifSipDokter" class="btn btn-primary"><i class="icon-file icon-white"></i>Preview</button>
							</td>
						</tr>
					</table>
				</form>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Daftar SIP Dokter Yang Akan Habis Masa Berlaku</h4>
				</div>
				<div class="" style="margin-left: 0px; margin-bottom: 20px;">
					<div id="htContentMasaAktifSipDokter"></div>
				</div>
				<div class="row-fluid">
					<span class="label label-info">Keterangan: Klik 2x untuk menambah transaksi SIP baru</span>
				</div>
			</div>
			<div class="tab-pane" id="targetSkor">
				<h4 style="padding-top: 5px;">Data Target Skor</h4>
				<form id="frmTargetSkor">
					<table>
						<input type="hidden" id="hiddenIdTransTargetSkor" name="hiddenIdTransTargetSkor" value="">
						<tr>
							<td style="width: 100px;">
								Skor Usulan
							</td>
							<td style="width: 240px;">
								<input type="text" name="skorUsulanTargetSkor" id="skorUsulanTargetSkor" class="input" value="" required="" disabled/>
							</td>
							<td style="width: 100px;">
								Tgl Awal Berlaku
							</td>
							<td>
								<div id="datePickerTanggalAwal" class="input-append date" style="margin-top: 0px">
									<input class="input-small"value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglAwalBerlakuTargetSkor" name="tglAwalBerlakuTargetSkor" data-placement="bottom" readonly required="">
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td style="width: 100px;">
								Status Aktif
							</td>
							<td>
								<label class="inline">
									<input type="radio" id="statusAktifYaTargetSkor" name="statusAktifTargetSkor" value="1" disabled> Ya
								</label>
								<label class="inline">
									<input type="radio" id="statusAktifTidakTargetSkor" name="statusAktifTargetSkor" value="0" checked disabled> Tidak
								</label>
							</td>
						</tr>
						<tr>
							<td style="width: 100px;">
								Skor Disetujui
							</td>
							<td style="width: 200px;">
								<input type="text" name="skorDisetujuiTargetSkor" id="skorDisetujuiTargetSkor" class="input" value="" required="" disabled/>
							</td>
							<td style="width: 100px;">
								Tgl Akhir Berlaku
							</td>
							<td>
								<div id="datePickerTanggalAkhir" class="input-append date" style="margin-top: 0px">
									<input class="input-small"value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglAkhirBerlakuTargetSkor" name="tglAkhirBerlakuTargetSkor" data-placement="bottom" readonly required="">
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
						</tr>
						<tr>
							<td colspan="3"></td>
							<td>
								<div class="btn-group" style="padding-top: 5px;">
									<button type="button" id="btnTambahTargetSkor" class="btn btn-primary">Tambah</button>
									<button type="button" id="btnUbahTargetSkor" class="btn btn-warning" disabled>Ubah</button>
									<button type="button" id="btnSimpanTargetSkor" class="btn btn-success" disabled>Simpan</button>
									<button type="button" id="btnBatalTargetSkor" class="btn btn-danger" disabled>Batal</button>
								</div>
							</td>
						</tr>                        
					</table>
				</form>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Target Dokter</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentTargetSkor"></div>
				</div>
			</div>
			<div class="tab-pane" id="skSpkDokter">
				<h4 style="padding-top: 5px;">SK SURAT PENUGASAN KLINIS DOKTER</h4>

				<?php
				// load view form sk spk dokter
				$this->load->view('sdm/view_frm_sk_spk_dokter');
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori SPK Dokter</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentSpkDokter"></div>
				</div>
			</div>			
			<div class="tab-pane" id="jabStruktural">
				<h4 style="padding-top: 5px;">JABATAN STRUKTURAL</h4>

				<?php
				// load view form sk spk dokter
				$this->load->view('sdm/view_frm_jab_struktural');
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Jabatan Struktural</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentJabatanStruktural"></div>
				</div>
			</div>
			<div class="tab-pane" id="riwayatPendidikan">
				<h4 style="padding-top: 5px;">Riwayat Pendidikan</h4>
				<?php
				// load view form sk spk dokter
				$this->load->view('sdm/view_frm_riwayat_pendidikan');
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Riwayat Pendidikan</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentRiwayatPendidikan"></div>
				</div>
			</div>
			<div class="tab-pane" id="strPegawai">
				<h4 style="padding-top: 5px;">STR Pegawai</h4>
				<?php
				// load view form sk spk dokter
				$this->load->view('sdm/view_frm_str_pegawai');
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">HISTORI STR PEGAWAI</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentStrPegawai"></div>
				</div>
			</div>					
		</div>
	</div>
</div>

<!-- BEGIN LOADING MODAL -->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Menyimpan</span>
	</div>
</div>
<!-- END OF LOADING MODAL -->

<!-- MODAL CARI PEGAWAI -->
<div id="mdlCariDataPegawai" class="modal ide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariDataPegawaiLabel" aria-hidden="true">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlCariDataPegawaiLabel">Cari Pegawai</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid well">
			<table>
				<tr>
					<td style="width: 20px;">
						<input type="radio" id="radKodeCariDataPegawai" name="radCariDataPegawai" value="kodePegawai">
					</td>
					<td style="width: 100px;"><label for="radKodeCariDataPegawai">Kode Pegawai</label></td>
					<td>
						<input type="text" id="inputKodeCariDataPegawai" name="kodeCariDataPegawai">
					</td>
				</tr>
				<tr>
					<td>
						<input type="radio" id="radNipCariDataPegawai" name="radCariDataPegawai" value="nip">
					</td>
                                        <td><label for="radNipCariDataPegawai">NIP</label></td>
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
						<input type="radio" id="radHandkeyCariDataPegawai" name="radCariDataPegawai" value="handkey">
					</td>
					<td><label for="radHandkeyCariDataPegawai">Pin Handkey</label></td>
					<td>
						<input type="text" id="inputHandkeyCariDataPegawai" name="handkeyCariDataPegawai">
						<button id="btnShowCariDataPegawai" class="btn btn-success">Cari</button>
					</td>
				</tr>
			</table> 
		</div>
		<div class="row-fluid well">
			<div id="htContentCariDataPegawai"></div>
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Batal</button>
	</div>
</div> 
<!-- END OF MODAL -->
<div>
    <iframe src="<?php echo base_url('assets/sound/silence.ogg'); ?>" allow="autoplay" id="audioShadow" style="display: none;"></iframe>
    <audio loop id="sndNotifMasaAktifSipDokter">
            <source src="<?php echo base_url('assets/sound/usulan_barang_baru.ogg'); ?>" type="audio/ogg">
            <i>Browser</i> yang Anda gunakan tidak mendukung pemutaran suara.
    </audio>
</div>
<script type="text/javascript">
	/***********************************************************************
	 * GLOBAL VAR
	 ***********************************************************************/
	var		dataDropdownPegawai = $.parseJSON('<?php echo $dataDropdownPegawai ?>'),
			dataDropdownPegawaiByUnit = []
			;
			
	$(document).ready(function () {
		var $htContent = $('#htContent'),
				$htInstance = $htContent.handsontable('getInstance'),
				$htContentCariDataPegawai = $('#htContentCariDataPegawai'),
				$htInstanceCariDataPegawai = $htContentCariDataPegawai.handsontable('getInstance'),
				$selectUnitKerjaCariDataPegawai = $('#selectSatkerCariDataPegawai'),
				$selectPegawaiCariDataPegawai = $('#selectPegawaiCariDataPegawai'),
				dataPegawai = [],
				/* FORM PENUGASAN */
				$hiddenAksiPenugasan = $('#hiddenAksiPenugasan'),
				$inputNamaPejabatPenugasan = $('#inputNamaPejabatPenugasan'),
				$inputTanggalDitetapkanPenugasan = $('#inputTanggalDitetapkanPenugasan'),
				$selectJabatanPenugasan = $('#selectJabatanPenugasan'),
				/* FORM KETENAGAKERJAAN  */
				$htContentKetenagakerjaan = $('#htContentKetenagakerjaan'),
				$htInstanceKetenagakerjaan = $htContentKetenagakerjaan.handsontable('getInstance'),
				$hiddenAksiKetenagakerjaan = $('#hiddenAksiKetenagakerjaan'),
				dataDropdownKonsultan = $.parseJSON('<?php echo $dataDropdownKonsultan ?>'),
				/* FORM SIP DOKTER */
				$htContentSipDokter = $('#htContentSipDokter'),
				$htInstanceSipDokter = $htContentSipDokter.handsontable('getInstance'),
				/* FORM CORP GRADE */
				$htContentCorpGrade = $('#htContentCorpGrade'),
				$htInstanceCorpGrade = $htContentCorpGrade.handsontable('getInstance'),
				/* FORM JAB FUNGSIONAL */
				$htContentJabFungsional = $('#htContentJabFungsional'),
				$htInstanceJabFungsional = $htContentJabFungsional.handsontable('getInstance'),
				/* FORM DOKTER SPESIALIS */
				$htContentDokterSpesialis = $('#htContentDokterSpesialis'),
				$htInstanceDokterSpesialis = $htContentDokterSpesialis.handsontable('getInstance'),
				/* FORM GOLONGAN PEGAWAI */
				$htContentGolonganPegawai = $('#htContentGolonganPegawai'),
				$htInstanceGolonganPegawai = $htContentGolonganPegawai.handsontable('getInstance'),
				kodeDokterKonsulenJenisKetenagakerjaan = '<?php echo $kodeDokterKonsulenJenisKetenagakerjaan ?>',
				$htContentMasaAktifSipDokter = $('#htContentMasaAktifSipDokter'),
				$htInstanceMasaAktifSipDokter = null,
				sndNotifMasaAktifSipDokter = document.getElementById('sndNotifMasaAktifSipDokter'),
				/* FORM TARGET SKOR*/
				$htContentTargetSkor = $('#htContentTargetSkor'),
				$htInstanceTargetSkor = $htContentTargetSkor.handsontable('getInstance'),
				/* FORM SPK DOKTER */
				$htContentSpkDokter = $('#htContentSpkDokter'),
				$htInstanceSpkDokter = $htContentSpkDokter.handsontable('getInstance')
				;



		/***********************************************************************
		 * INIT ACT        
		 ***********************************************************************/
		$('.date').datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			//endDate: currentDate(getServerDate()),
			autoclose: true
		});
		
		$('.date-masked').inputmask('d-m-y');

		$('#inputTmtPenugasan, #inputTanggalDitetapkanPenugasan').val(getServerDate());
		$('#inputTanggalDitetapkanKetenagakerjaan').val(getServerDate());
		$('#inputTanggalDitetapkanSipDokter').val(getServerDate());
		$('#inputTanggalAwalBerlakuSipDokter').val(getServerDate());
		$('#inputTanggalAkhirBerlakuSipDokter').val(getServerDate());
		$('#inputTanggalDitetapkanCorpGrade').val(getServerDate());
		$('#inputTanggalDitetapkanJabFungsional').val(getServerDate());
		$('#inputTanggalDitetapkanDokterSpesialis').val(getServerDate());
		$('#inputTanggalAwalDokterSpesialis').val(getServerDate());
		$('#inputTanggalVerifDokterSpesialis').val(getServerDate());
		$('#inputTanggalDitetapkanGolonganPegawai').val(getServerDate());
		$('#inputTanggalDitetapkanSpkDokter').val(getServerDate());
		$('#inputTanggalAwalBerlakuSpkDokter').val(getServerDate());
		$('#inputTanggalAkhirBerlakuSpkDokter').val(getServerDate());

		$('#inputTanggalDitetapkanSipDokter').prop('disabled', true);
		$('#inputTanggalAwalBerlakuSipDokter').prop('disabled', true);
		$('#inputTanggalAkhirBerlakuSipDokter').prop('disabled', true);
		
		$('#inputTanggalDitetapkanSpkDokter').prop('disabled', true);
		$('#inputTanggalAwalBerlakuSpkDokter').prop('disabled', true);
		$('#inputTanggalAkhirBerlakuSpkDokter').prop('disabled', true);

		// GENERATE PEGAWAI BY UNIT CODE
		$.each(dataDropdownPegawai, function (i, val) {
			kodeUnit = $selectUnitKerjaCariDataPegawai.val();
			genPegawaiByUnit(kodeUnit);
		});

		$('#selectSatkerPenugasan').select2();
		$('#selectJenisJabatanFungsional').select2();
		initTable();
		initTableCariDataPegawai();
		initTableKetenagakerjaan();
		initTableSipDokter();
		initTableCorpGrade();
		initTableJabFungsional();
		initTableDokterSpesialis();
		initTableGolonganPegawai();
		initTableRiwayatPendidikan();
		$selectPegawaiCariDataPegawai.html(optionsPegawai(dataDropdownPegawaiByUnit));
		initTableMasaAktifSipDokter();
		initTableTargetSkor();
//              $('#selectKonsultanKetenagakerjaan').html(optionsKonsultan(dataDropdownKonsultan));
//              $('#selectKonsultanKetenagakerjaan').select2();

		ajaxLoadMasaAktifSipDokter(function (response) {
			if (response.data.length) {
				$htInstanceMasaAktifSipDokter.loadData(response['data']);

				$('a#tabMasaAktifSipDokter').addClass('blinkTab label-warning');
				sndNotifMasaAktifSipDokter.play();
			}
		});
		initTableSpkDokter();

		/***********************************************************************/

		$selectUnitKerjaCariDataPegawai.change(function (event) {
			idUnit = $selectUnitKerjaCariDataPegawai.val();
			if (idUnit != '') {
				$.ajax({
					url: "<?php echo site_url('sdm/trans_status_shift_absensi/getPegawaiByUnit'); ?>",
					type: "post",
					dataType: 'json',
					data: {
						idUnit: idUnit
					},
					success: function (response) {
						$selectPegawaiCariDataPegawai.empty();
						$selectPegawaiCariDataPegawai.html(optionsPegawai(response.dataPegawai));
					},
					error: function (jqXHR) {
					}
				});
			}
		});

		$(document).on('click', '#btnShowCariDataPegawai', function (event) {
			showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');

			$.ajax({
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/cariDataPegawai'); ?>",
				type: 'post',
				dataType: 'json',
				data: {
					filter: $('[name="radCariDataPegawai"]:checked').val(),
					kodePegawai: $('#inputKodeCariDataPegawai').val(),
					nip: $('#inputNipCariDataPegawai').val(),
					nama: $('#inputNamaCariDataPegawai').val(),
					handkey: $('#inputHandkeyCariDataPegawai').val()
				},
				success: function (response) {
					if (!$.isEmptyObject(response.dataPegawai)) {
						$htInstanceCariDataPegawai.loadData(response.dataPegawai);
					} else {
						bootbox.alert('Tidak ditemukan data yang cocok dengan kriteria pencarian', function (e) {
							$('#inputNamaCariDataPegawai').focus();
							e.preventDefault();
						});
					}
				},
				error: function (jqXHR) {
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});

		function ajaxHistoryPenugasan(kodePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryPenugasan') ?>',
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

		function ajaxHistoryKetenagakerjaan(kodePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryKetenagakerjaan') ?>',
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

		function ajaxHistoryCorpGrade(kodePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryCorpGrade') ?>',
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

		function ajaxHistoryJabFungsional(kodePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryJabFungsional') ?>',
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

		function ajaxHistoryDokterSpesialis(kodePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryDokterSpesialis') ?>',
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

		function ajaxHistoryGolonganPegawai(kodePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryGolonganPegawai') ?>',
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

		$('#mdlCariDataPegawai').on('shown', function (event) {
			$('#inputNamaCariDataPegawai').focus();
		});

		$('#mdlCariDataPegawai').on('hide', function (event) {
			$htInstanceCariDataPegawai.loadData([]);
			clearForm('mdlCariDataPegawai', 'input[type="radio"]');
			$('#radNamaCariDataPegawai').prop('checked', true);
		});

		$('#inputKodeCariDataPegawai').on('focus', function () {
			$('#radKodeCariDataPegawai').prop('checked', true);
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
		$('#inputKodeCariDataPegawai, #inputNipCariDataPegawai, #inputNamaCariDataPegawai, #inputHandkeyCariDataPegawai').on('keydown', function (event) {
			if (event.keyCode == 13) {
				$('#btnShowCariDataPegawai').click();
			}
		});

		$(document).on('click', '#btnBatal', function () {
			initFormPenugasan();
		});

		$(document).on('click', '#btnTambah', function () {
			$('#selectSatkerPenugasan').select2("val", "00");
			$('#selectSatkerPenugasan').select2("enable", true);
			$inputNamaPejabatPenugasan.select2("val", "");
			$inputNamaPejabatPenugasan.select2("enable", true);
			$selectJabatanPenugasan.empty();

			enableForm('frmPenugasan');
			clearForm('frmPenugasan', '#inputTmtPenugasan, #inputTanggalDitetapkanPenugasan');
			resetValidationForm('frmPenugasan');
			$hiddenAksiPenugasan.val('create');

			$('#btnBatal').prop('disabled', false);
			$('#btnSimpan').prop('disabled', false);
		});

		$(document).on('click', '#btnUbah', function () {
			$('#selectSatkerPenugasan').select2("enable", true);
			$inputNamaPejabatPenugasan.select2("enable", true);
			enableForm('frmPenugasan');
			$hiddenAksiPenugasan.val('update'); // set aksi update untuk menentukan query pencarian nama pejabat select2

			$('#btnBatal').prop('disabled', false);
			$('#btnSimpan').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpan', function () {
			if ($('#frmPenugasan').valid()) {
				kodePegawai = $('#hiddenKodePegawai').val();

				var form = $('#frmPenugasan')[0];
				var data = new FormData(form);

				data.append('kodePegawai', kodePegawai);

				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/simpanDataPenugasan'); ?>',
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
							initFormPenugasan();
							$htInstance.loadData(response.dataHistoryPenugasan);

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

		$inputNamaPejabatPenugasan.select2({
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/listPejabat'); ?>",
				type: 'post',
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term,
						tglDitetapkanPenugasan: $inputTanggalDitetapkanPenugasan.val(),
						action: $hiddenAksiPenugasan.val()
					};
				},
				results: function (data, page) {

					return {
						results: data
					};
				}
			}
		});

		$inputNamaPejabatPenugasan.change(function (event) {
			jabatanKode = $inputNamaPejabatPenugasan.select2('data').jabatanKode;
			jabatanText = $inputNamaPejabatPenugasan.select2('data').jabatanText;

			$selectJabatanPenugasan.empty();
			attr = '<option value="' + jabatanKode + '">' + jabatanText + '</option>';
			$selectJabatanPenugasan.html(attr);
		});


		/***********************************************************************
		 * HT SECTION
		 **********************************************************************/
		function initTable() {
			$htContent.handsontable({
				data: dataPegawai,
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
					id: null,
					noSk: null,
					tmt: null,
					satuanKerjaKode: null,
					satuanKerjaText: null,
					tanggalDitetapkanSk: null,
					tanggalAkhirBerlaku: null,
					pejabatPenetapKode: null,
					pejabatPenetapText: null,
					jabatanKode: null,
					jabatanText: null,
					satusAktif: null,
					deletedRow: false,
					newRow: false,
					editableRow: false
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>NO. SK</b>',
					'<b>TMT</b>',
					'<b>BERLAKU SAMPAI DG.</b>',
					'<b>SATUAN KERJA </b>',
					'<b>TGL. DITETAPKAN SK</b>',
					'<b>PEJABAT YANG MENETAPKAN</b>',
					'<b>JABATAN</b>',
					'<b>FILE</b>',
				],
				columns: [
					{
						data: 'noSk',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tmt',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tanggalAkhirBerlaku',
						type: 'text',
						readOnly: true
					},
					{
						data: 'satuanKerjaText',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tanggalDitetapkanSk',
						type: 'text',
						readOnly: true
					},
					{
						data: 'pejabatPenetapText',
						type: 'text',
						readOnly: true
					},
					{
						data: 'jabatanText',
						type: 'text',
						readOnly: true
					},
					{
						data: 'fileSkPenugasan',
						type: 'text',
						readOnly: true
					},
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRender
				},
				beforeKeyDown: function (event) {
					//beforeKeyDown(event);
				},
				afterChange: function (chg, src) {
					afterChange(chg, src);
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					afterSelectionEnd(row, col, row2, col2);
				},
				afterLoadData: function (row, col, prop, cellProperties) {
					//tabelTindakanAffterLoadData(row, col, prop, cellProperties);
				}
			});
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

			if(prop == 'fileSkPenugasan'){
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning skPenugasan');
			}
			$('td.skPenugasan').on('click', function (e) {
					var selected = instance.getSelected()
							, currentRow = selected[0]
							, currentCol = selected[1]
							, tupId = instance.getDataAtRowProp(currentRow, 'id');
							var params = '';
							params+='tup_id='+tupId;
							//console.log('hey');
					window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSkPenugasan'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					e.stopImmediatePropagation();
			});
		}

		function afterChange(chg, src) {
			if (src === 'edit') {
				if (chg) {
					// Fix bad value on checkbox delete/backspace
					$cellmeta = $htInstance.getCellMeta(chg[0][0], $htInstance.propToCol(chg[0][1]));
					if (typeof $cellmeta.checkedTemplate !== 'undefined') {
						if (chg[0][3] == '') {
							$htInstance.setDataAtRowProp(chg[0][0], chg[0][1], $cellmeta.uncheckedTemplate, 'manual');
						}
						;
					}
					;
				}
				;
			}
			;
		}
		function afterSelectionEnd(row, col, row2, col2) {
			// STRICT: multiSelect must be turned OFF (set to FALSE)          
			var idTrans = $htInstance.getDataAtRowProp(row, 'id');
			var noSk = $htInstance.getDataAtRowProp(row, 'noSk');
			var tmt = $htInstance.getDataAtRowProp(row, 'tmt');
			var tanggalAkhirBerlaku = $htInstance.getDataAtRowProp(row, 'tanggalAkhirBerlaku');
			var satuanKerja = $htInstance.getDataAtRowProp(row, 'satuanKerjaKode');
                        var tanggalAkhirPenempatan = $htInstance.getDataAtRowProp(row, 'tanggalAkhirPenempatan');
			var tanggalDitetapkanSk = $htInstance.getDataAtRowProp(row, 'tanggalDitetapkanSk');
			var pejabatPenetapKode = $htInstance.getDataAtRowProp(row, 'pejabatPenetapKode');
			var pejabatPenetapText = $htInstance.getDataAtRowProp(row, 'pejabatPenetapText');
			var jabatanKode = $htInstance.getDataAtRowProp(row, 'jabatanKode');
			var jabatanText = $htInstance.getDataAtRowProp(row, 'jabatanText');
			var statusAktif = $htInstance.getDataAtRowProp(row, 'statusAktif');
			var editableRow = $htInstance.getDataAtRowProp(row, 'editableRow');

			$('#hiddenIdTransPenugasan').val(idTrans);
			$('#inputNoSkPenugasan').val(noSk);
			$('#inputTmtPenugasan').val(tmt);
			$('#selectSatkerPenugasan').select2("val", satuanKerja);
			$inputTanggalDitetapkanPenugasan.val(tanggalDitetapkanSk);
			$('#inputAkhirBerlakuPenugasan').val(tanggalAkhirBerlaku);
                        $('#inputTanggalAkhirPenempatan').val(tanggalAkhirPenempatan);
			$inputNamaPejabatPenugasan.select2("data", {id: pejabatPenetapKode, text: pejabatPenetapText});
			
			opJabatan = '';
			$selectJabatanPenugasan.empty();
			if(jabatanKode) {
				optJabatan = '<option value="' + jabatanKode + '">' + jabatanText + '</option>';
				$selectJabatanPenugasan.html(optJabatan);
			}

			if (statusAktif == '1') {
				$('#radStatusAktifYa').prop('checked', true);
			} else {
				$('#radStatusAktifTidak').prop('checked', true);
			}

			disableForm('frmPenugasan');
			$('#btnSimpan').prop('disabled', true);
			$('#btnBatal').prop('disabled', true);
			$('#btnUbah').prop('disabled', false);
			//if (editableRow == true) {
			//       $('#btnUbah').prop('disabled', false);
			//} else {
			//       $('#btnUbah').prop('disabled', true);
			//}
		}

		function initTableCariDataPegawai() {
			$htContentCariDataPegawai.handsontable({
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
					nama: null,
					jenisKelamin: null,
					pangkat: null,
					golongan: null,
					tempatLahir: null,
					tanggalLahir: null,
					umur: null,
					kodeAgama: null,
					noHp: null,
					noTelp: null
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>KODE PEGAWAI</b>',
					'<b>NIP</b>',
					'<b>NAMA</b>',
					'<b>TEMPAT LAHIR</b>',
					'<b>TANGGAL LAHIR</b>',
					'<b>STATUS AKTIF PEGAWAI</b>',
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
						data: 'tanggalLahir',
						type: 'text',
						readOnly: true
					},
					{
						data: 'statusAktifPegawaiText',
						type: 'text',
						readOnly: true
					},
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRenderCariDataPegawai
				},				
				afterSelectionEnd: function (row, col, row2, col2) {
					afterSelectionEndCariDataPegawai(row, col, row2, col2);
				}
			});
			$htInstanceCariDataPegawai = $htContentCariDataPegawai.handsontable('getInstance');
		}
		
		function tabelRenderCariDataPegawai(instance, td, row, col, prop, value, cellProperties) {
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
			
			var rowData = $htInstanceCariDataPegawai.getDataAtRow(row);
			
			if(rowData.statusAktifPegawaiKode == '0') {
				td.style.backgroundColor = '#da4f49';
				td.style.color = '#fff !important';
			}
		}		

		function afterSelectionEndCariDataPegawai(row, col, row2, col2) {
			// STRICT: multiSelect must be turned OFF (set to FALSE)   
			var params = {};
			var kodePegawai = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'kodePegawai');

			// set params property
			params.kodePegawai = kodePegawai;
			params.nip = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'nip');
			params.nama = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'nama');
			params.jenisKelamin = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'jenisKelamin');
			params.pangkat = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'pangkat');
			params.golongan = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'golongan');
			params.tempatLahir = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'tempatLahir');
			params.tanggalLahir = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'tanggalLahir');
			params.umur = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'umur');
			params.kodeAgama = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'kodeAgama');
			params.noHp = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'noHp');
			params.noTelp = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'notelp');

			setDataPegawai(params);
			// RE-INITIATE GLOBAL VARS
			$('#mdlCariDataPegawai').modal('hide');
		}

		function setDataPegawai(params) {
			var kodePegawai = params.kodePegawai;
			var nip = params.nip;
			var nama = params.nama;
			var jenisKelamin = params.jenisKelamin;
			var pangkat = params.pangkat;
			var golongan = params.golongan;
			var tempatLahir = params.tempatLahir;
			var tanggalLahir = params.tanggalLahir;
			var umur = params.umur;
			var kodeAgama = params.kodeAgama;
			var noHp = params.noHp;
			var noTelp = params.notelp;

			$('#hiddenKodePegawai').val(kodePegawai);
			$('#inputNip').val(nip);
			$('#inputNama').val(nama);
			$('#inputTempatLahir').val(tempatLahir);
			$('#inputTanggalLahir').val(tanggalLahir);
			$('#inputUmur').val(umur);
			if (jenisKelamin.toLowerCase() == 'p') {
				$('#radJenisKelaminP').prop('checked', true);
			} else {
				$('#radJenisKelaminL').prop('checked', true);
			}
			$('#selectAgama').val(kodeAgama);
			$('#inputNoHp').val(noHp);
			$('#inputNoTelp').val(noTelp);
			$('#inputGolongan').val(golongan);
			$('#inputPangkat').val(pangkat);

			// load history penugasan
			initFormPenugasan();
			ajaxHistoryPenugasan(kodePegawai, function (response) {
				$htInstance.loadData(response.dataHistoryPenugasan);
			});

			// load history ketenagakerjaan
			initFormKetenagakerjaan();
			ajaxHistoryKetenagakerjaan(kodePegawai, function (response) {
				$htInstanceKetenagakerjaan.loadData(response.dataHistoryKetenagakerjaan);
			});

			// load history SIP Dokter
			initFormSipDokter();
			ajaxHistorySipDokter(kodePegawai, function (response) {
				$htInstanceSipDokter.loadData(response);
			});

			// load history CORP GRADE
			initFormCorpGrade();
			ajaxHistoryCorpGrade(kodePegawai, function (response) {
				$htInstanceCorpGrade.loadData(response.dataHistoryCorpGrade);
			});

			// load history JAB FUNGSIONAL
			initFormJabFungsional();
			ajaxHistoryJabFungsional(kodePegawai, function (response) {
				$htInstanceJabFungsional.loadData(response.dataHistoryJabFungsional);
			});

			// load history DOKTER SPESIALIS
			initFormDokterSpesialis();
			ajaxHistoryDokterSpesialis(kodePegawai, function (response) {
				$htInstanceDokterSpesialis.loadData(response.dataHistoryDokterSpesialis);
			});

			// load history GOLONGAN PEGAWAI
			initFormGolonganPegawai();
			ajaxHistoryGolonganPegawai(kodePegawai, function (response) {
				$htInstanceGolonganPegawai.loadData(response.dataHistoryGolonganPegawai);
			});

			// load data target skor
			initFormTargetSkor();
			ajaxDataTargetSkor(kodePegawai, function (response) {
				if (response.data) {
					$htInstanceTargetSkor.loadData(response.data);
				} else {
					$htInstanceTargetSkor.loadData([]);
				}
			});
			
			// load history SPK Dokter
			initFormSpkDokter();
			ajaxHistorySpkDokter(kodePegawai, function (response) {
				$htInstanceSpkDokter.loadData(response);
			});
			
			// load history Jabatan Struktural
			initFormJabatanStruktural();
			ajaxHistoryJabatanStruktural(kodePegawai, function (response) {
				$htInstanceJabatanStruktural.loadData(response.data);
			});
			initFormRiwayatPendidikan();
			ajaxHistoryRiwayatPendidikan(kodePegawai, function (response) {
				$htInstanceRiwayatPendidikan.loadData(response.data);
			});
			initFormStrPegawai();
			ajaxHistoryStrPegawai(kodePegawai, function (response) {
				$htInstanceStrPegawai.loadData(response.dataStrPegawai);
			});
		}

		function initFormPenugasan() {
			$('#selectSatkerPenugasan').select2("enable", false);
			$inputNamaPejabatPenugasan.select2("val", "");
			$inputNamaPejabatPenugasan.select2("enable", false);
			$selectJabatanPenugasan.empty();

			disableForm('frmPenugasan');
			clearForm('frmPenugasan', '#inputTmtPenugasan, #inputTanggalDitetapkanPenugasan');
			resetValidationForm('frmPenugasan');
			$hiddenAksiPenugasan.val('create');

			$('#btnBatal').prop('disabled', true);
			$('#btnUbah').prop('disabled', true);
			$('#btnSimpan').prop('disabled', true);
		}

		/***********************************************************************
		 * FORM KETENAGAKERJAAN
		 ***********************************************************************/
		$(document).on('click', '#btnBatalKetenagakerjaan', function () {
			initFormKetenagakerjaan();
		});

		$(document).on('click', '#btnTambahKetenagakerjaan', function () {
			enableForm('frmKetenagakerjaan');
			clearForm('frmKetenagakerjaan', '#inputTanggalDitetapkanKetenagakerjaan');
			resetValidationForm('frmKetenagakerjaan');
			$hiddenAksiKetenagakerjaan.val('create');

			$('#frmKetenagakerjaan .date-masked').val(getServerDate());

			$('#btnUbahKetenagakerjaan').prop('disabled', true);
			$('#btnBatalKetenagakerjaan').prop('disabled', false);
			$('#btnSimpanKetenagakerjaan').prop('disabled', false);

			if ($('#selectJenisTenagaKerja').val() == kodeDokterKonsulenJenisKetenagakerjaan) {
				$('#selectKonsultanKetenagakerjaan').select2('enable', true);
				$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', false);
			} else {
				$('#selectKonsultanKetenagakerjaan').select2('enable', false);
				$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', true);
			}
		});

		$(document).on('click', '#btnUbahKetenagakerjaan', function () {
			enableForm('frmKetenagakerjaan');
			$hiddenAksiKetenagakerjaan.val('update'); // set aksi update untuk menentukan query pencarian nama pejabat select2

			$('#btnBatalKetenagakerjaan').prop('disabled', false);
			$('#btnSimpanKetenagakerjaan').prop('disabled', false);

			$('#selectKonsultanKetenagakerjaan').select2('enable', true);
			$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpanKetenagakerjaan', function () {
			if ($('#frmKetenagakerjaan').valid()) {
				var kodePegawai = $('#hiddenKodePegawai').val();

				var form = $('#frmKetenagakerjaan')[0];
				var data = new FormData(form);

				data.append('kodePegawai', kodePegawai);

				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/simpanDataKetenagakerjaan'); ?>',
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
							initFormKetenagakerjaan();
							$htInstanceKetenagakerjaan.loadData(response.dataHistoryKetenagakerjaan);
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

		function initFormKetenagakerjaan() {

			disableForm('frmKetenagakerjaan');
			clearForm('frmKetenagakerjaan', '#inputTanggalDitetapkanKetenagakerjaan');
			resetValidationForm('frmKetenagakerjaan');
			$hiddenAksiKetenagakerjaan.val('create');
			$('#frmKetenagakerjaan .date-masked').val(getServerDate());

			$('#btnBatalKetenagakerjaan').prop('disabled', true);
			$('#btnUbahKetenagakerjaan').prop('disabled', true);
			$('#btnSimpanKetenagakerjaan').prop('disabled', true);

			$('#selectKonsultanKetenagakerjaan').select2('enable', false);
			$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', true);
		}

		function initTableKetenagakerjaan() {
			$htContentKetenagakerjaan.handsontable({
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
					id: null,
					kodePegawai: null,
					jenisTenagaKerjaKode: null,
					jenisTenagaKerjaText: null,
					noSk: null,
					tglDitetapkanSk: null,
					gelarDepan: null,
					gelarBelakang: null,
					jenisKonsultanKode: null,
					jenisKonsultanText: null,
					editableRow: false
				},
				colHeaders: [
					'<b>NO. SK</b>',
					'<b>TANGGAL DITETAPKAN</b>',
					'<b>JENIS KETENAGAKERJAAN</b>',
					'<b>GELAR DEPAN</b>',
					'<b>GELAR BELAKANG</b>',
					'<b>TGL. AWAL</b>',
					'<b>TGL. AKHIR</b>',
					'<b>File</b>'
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
						data: 'jenisTenagaKerjaText',
						type: 'text',
						readOnly: true
					},
					{
						data: 'gelarDepan',
						type: 'text',
						readOnly: true
					},
					{
						data: 'gelarBelakang',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tglAwalSk',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tglAkhirSk',
						type: 'text',
						readOnly: true
					},
					{
						data: 'fileSkKetanagakerjaan',
						type: 'text',
						readOnly: true
					},
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRenderKetenagakerjaan;
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					afterSelectionEndKetenagakerjaan(row, col, row2, col2);
				}
			});
			$htInstanceKetenagakerjaan = $htContentKetenagakerjaan.handsontable('getInstance');
		}

		function tabelRenderKetenagakerjaan(instance, td, row, col, prop, value, cellProperties) {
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

			if(prop == 'fileSkKetanagakerjaan'){
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning skKetanagakerjaan');
			}
			$('td.skKetanagakerjaan').on('click', function (e) {
					var selected = instance.getSelected()
							, currentRow = selected[0]
							, currentCol = selected[1]
							, TKTK_ID = instance.getDataAtRowProp(currentRow, 'id');
							var params = '';
							params+='TKTK_ID='+TKTK_ID;
							//console.log('hey');
					window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSkKetanagakerjaan'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					e.stopImmediatePropagation();
			});
		}

		function afterSelectionEndKetenagakerjaan(row, col, row2, col2) {

			// STRICT: multiSelect must be turned OFF (set to FALSE)
			var idTrans = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'id');
			var noSk = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'noSk');
			var tglDitetapkanSk = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'tglDitetapkanSk');
			var jenisTenagaKerjaKode = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'jenisTenagaKerjaKode');
			var gelarDepan = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'gelarDepan');
			var gelarBelakang = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'gelarBelakang');
			var jenisKonsultanKode = ($htInstanceKetenagakerjaan.getDataAtRowProp(row, 'jenisKonsultanKode')) ? $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'jenisKonsultanKode') : '';
			var jenisKonsultanText = ($htInstanceKetenagakerjaan.getDataAtRowProp(row, 'jenisKonsultanText')) ? $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'jenisKonsultanText') : '';
			var tglAwalSk = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'tglAwalSk');
			var tglAkhirSk = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'tglAkhirSk');
			var editableRow = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'editableRow');

			disableForm('frmKetenagakerjaan');

			$('#hiddenIdTransKetenagakerjaan').val(idTrans);
			$('#inputNoSkKetenagakerjaan').val(noSk);
			$('#inputTanggalDitetapkanKetenagakerjaan').val(tglDitetapkanSk);
			$('#selectJenisTenagaKerja').val(jenisTenagaKerjaKode);
			$('#inputGelarDepan').val(gelarDepan);
			$('#inputGelarBelakang').val(gelarBelakang);
			$('#selectKonsultanKetenagakerjaan').select2('data', {id: jenisKonsultanKode, text: jenisKonsultanText});
			$('#inputTanggalAwalKetenagakerjaan').val(tglAwalSk);
			$('#inputTanggalAkhirKetenagakerjaan').val(tglAkhirSk);

			$('#btnSimpanKetenagakerjaan').prop('disabled', true);
			$('#btnBatalKetenagakerjaan').prop('disabled', true);
			if (editableRow == true) {
				$('#btnUbahKetenagakerjaan').prop('disabled', false);
			} else {
				$('#btnUbahKetenagakerjaan').prop('disabled', true);
			}

			$('#selectKonsultanKetenagakerjaan').select2('enable', false);
			$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', true);
		}

		$('#frmKetenagakerjaan .date-masked').val(getServerDate());
		$('#frmKetenagakerjaan .date-masked').inputmask('d-m-y');

		$('#dateTanggalAwalKetenagakerjaan').on('changeDate', function (e) {
			var tglAwal = $('#inputTanggalAwalKetenagakerjaan').val();
			var tglAkhir = $('#inputTanggalAkhirKetenagakerjaan').val();
			var tglValid = validateTglAwalAkhir(tglAwal, tglAkhir);

			if (!tglValid) {
				bootbox.alert("Tanggal awal berlaku tidak boleh lebih besar dari tanggal akhir.", function () {
					$('#inputTanggalAkhirKetenagakerjaan').val(tglAwal);
					$('#inputTanggalAkhirKetenagakerjaan').focus();
				});
			}
			e.stopImmediatePropagation();
			return false;
		});

		$('#dateTanggalAkhirKetenagakerjaan').on('changeDate', function (e) {
			var tglAwal = $('#inputTanggalAwalKetenagakerjaan').val();
			var tglAkhir = $('#inputTanggalAkhirKetenagakerjaan').val();
			var tglValid = validateTglAwalAkhir(tglAwal, tglAkhir);

			if (!tglValid) {
				bootbox.alert("Tanggal akhir berlaku tidak boleh lebih kecil dari tanggal awal.", function () {
					$('#inputTanggalAwalKetenagakerjaan').val(tglAkhir);
					$('#inputTanggalAkhirKetenagakerjaan').focus();
				});
			}
			e.stopImmediatePropagation();
			return false;
		});

		/***********************************************************************
		 * FORM SK SIP DOKTER
		 ***********************************************************************/
		$(document).on('click', '#btnBatalSipDokter', function () {
			initFormSipDokter();
		});

		$(document).on('click', '#btnTambahSipDokter', function () {
			kodePegawai = $('#hiddenKodePegawai').val();
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadSpesialisasiDokter') ?>',
				type: 'post',
				dataType: 'json',
				beforeSend: function () {
					showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
					enableForm('frmSipDokter');
					clearForm('frmSipDokter', '#inputTanggalDitetapkanSipDokter, #inputTanggalAwalBerlakuSipDokter');
					resetValidationForm('frmSipDokter');
					
					$('#inputIdTransSipDokter').val('');
					$('#btnUbahSipDokter').prop('disabled', true);
					$('#btnSimpanSipDokter').prop('disabled', false);
					$('#btnBatalSipDokter').prop('disabled', false);
					$('#inputTanggalDitetapkanSipDokter').val(getServerDate());
					$('#inputTanggalAwalBerlakuSipDokter').val(getServerDate());
					$('#inputTanggalAkhirBerlakuSipDokter').val(getServerDate());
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
						objParams.kodeSubSmf = response.dataSubSmf;
						ajaxGetSubSmfByParams(objParams);						
					}
				},
				complete: function () {
					hideLoadingNotification();
				}
			});
		});

		$(document).on('click', '#btnUbahSipDokter', function () {
			enableForm('frmSipDokter');

			$('#btnBatalSipDokter').prop('disabled', false);
			$('#btnSimpanSipDokter').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpanSipDokter', function (event) {

			if ($('#frmSipDokter').valid()) {
				var kodePegawai = $('#hiddenKodePegawai').val();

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

		function initFormSipDokter() {
			disableForm('frmSipDokter');
			clearForm('frmSipDokter', '#inputTanggalDitetapkanSipDokter, #inputTanggalAwalBerlakuSipDokter');
			resetValidationForm('frmSipDokter');

			var kodeSmf = $('#idSmf').val();
			var objParams = {};
			objParams.kodeSmf = kodeSmf;
			ajaxGetSubSmfByParams(objParams);

			$('#btnBatalSipDokter').prop('disabled', true);
			$('#btnUbahSipDokter').prop('disabled', true);
			$('#btnSimpanSipDokter').prop('disabled', true);
			$('#inputTanggalDitetapkanSipDokter').prop('disabled', true);
			$('#inputTanggalAwalBerlakuSipDokter').prop('disabled', true);
			$('#inputTanggalAkhirBerlakuSipDokter').prop('disabled', true);
		}

		function initTableSipDokter() {
			$htContentSipDokter.handsontable({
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
					'<b>FILE VERIF SIP</b>',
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
					this.renderer = hotRenderSipDokter
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					onSelectSipDokter(row, col, row2, col2);
				}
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
										$htInstanceSipDokter.loadData(response.data);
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

		function onSelectSipDokter(row, col, row2, col2) {
			var prop = $htInstanceSipDokter.colToProp(col);

			if (prop != 'hapus') {

				// STRICT: multiSelect must be turned OFF (set to FALSE)            
				$('#inputIdTransSipDokter').val($htInstanceSipDokter.getDataAtRowProp(row, 'idTrans'));
				$('#inputNoSkSipDokter').val($htInstanceSipDokter.getDataAtRowProp(row, 'noSk'));
				$('#inputTanggalDitetapkanSipDokter').val($htInstanceSipDokter.getDataAtRowProp(row, 'tglDitetapkanSk'));
				$('#inputTanggalAwalBerlakuSipDokter').val($htInstanceSipDokter.getDataAtRowProp(row, 'tglAwalBerlakuSk'));
				$('#inputTanggalAkhirBerlakuSipDokter').val($htInstanceSipDokter.getDataAtRowProp(row, 'tglAkhirBerlakuSk'));
				$('#idJenisDokterSpesialis').val($htInstanceSipDokter.getDataAtRowProp(row, 'kodeSpesialis'));

				var kodeSmf = $htInstanceSipDokter.getDataAtRowProp(row, 'kodeKsm');
				$('#idSmf').val(kodeSmf);

				var kodeSubSmf = $htInstanceSipDokter.getDataAtRowProp(row, 'kodeSubKsm');
				var objParams = {};
				objParams.kodeSmf = kodeSmf;
				objParams.kodeSubSmf = kodeSubSmf;

				ajaxGetSubSmfByParams(objParams);
				var editableRow = $htInstanceSipDokter.getDataAtRowProp(row, 'editableRow');
				var statusAktif = $htInstanceSipDokter.getDataAtRowProp(row, 'statusAktif');

				if (parseInt(statusAktif) === 1) {
					$('#inputStatusSipDokterYa').prop('checked', true);
					$('#inputStatusSipDokterTidak').prop('checked', false);
				} else {
					$('#inputStatusSipDokterYa').prop('checked', false);
					$('#inputStatusSipDokterTidak').prop('checked', true);
				}

				if (editableRow) {
					$('#btnUbahSipDokter').prop('disabled', false);
				} else {
					$('#btnUbahSipDokter').prop('disabled', true);
				}

				$('#btnTambahSipDokter').prop('disabled', false);
				$('#btnSimpanSipDokter').prop('disabled', true);
				$('#btnBatalSipDokter').prop('disabled', true);
			}
		}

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
			var kodeSmf = $('#idSmf').val();
			var objParams = {};
			objParams.kodeSmf = kodeSmf;
			ajaxGetSubSmfByParams(objParams);
		});

		function ajaxGetSubSmfByParams(objParams) {
			$.ajax({
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getSubSmfByParams'); ?>",
				type: 'get',
				dataType: 'json',
				data: objParams,
				beforeSend: function () {
					showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
					$('#selectSubSmf').empty();
				},
				success: function (response) {
					var options = '';
					if (typeof objParams.kodeSubSmf !== 'undefined') {
						options = jsonToOptions(response.data, objParams.kodeSubSmf);
					} else {
						options = jsonToOptions(response.data);
					}
					$('#selectSubSmf').html(options);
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

		/***********************************************************************
		 * FORM CORP GRADE
		 ***********************************************************************/
		$(document).on('click', '#btnBatalCorpGrade', function () {
			initFormCorpGrade();
		});

		$(document).on('click', '#btnTambahCorpGrade', function () {
			enableForm('frmCorpGrade');
			clearForm('frmCorpGrade');
			resetValidationForm('frmCorpGrade');
			$('#hiddenAksiCorpGrade').val('create');

			$('#btnUbahCorpGrade').prop('disabled', true);
			$('#btnSimpanCorpGrade').prop('disabled', false);
			$('#btnBatalCorpGrade').prop('disabled', false);
			$('#inputTanggalDitetapkanCorpGrade').val(getServerDate());
		});

		$(document).on('click', '#btnUbahCorpGrade', function () {
			enableForm('frmCorpGrade');
			$('#hiddenAksiCorpGrade').val('update'); // set action

			$('#btnBatalCorpGrade').prop('disabled', false);
			$('#btnSimpanCorpGrade').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpanCorpGrade', function () {
			if ($('#frmCorpGrade').valid()) {
				kodePegawai = $('#hiddenKodePegawai').val();
				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/simpanDataCorpGrade'); ?>',
					type: 'post',
					dataType: 'json',
					data: {
						frmCorpGrade: postObjectFromArray($('#frmCorpGrade').serializeArray()),
						kodePegawai: kodePegawai
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang menyimpan data. Mohon tunggu.');
					},
					success: function (response) {
						if (response.status == 1) {
							initFormCorpGrade();
							$htInstanceCorpGrade.loadData(response.dataHistoryCorpGrade);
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

		function initFormCorpGrade() {
			disableForm('frmCorpGrade');
			clearForm('frmCorpGrade', '#inputTanggalDitetapkanJabFungsional');
			resetValidationForm('frmCorpGrade');
			$('#hiddenAksiCorpGrade').val('create');
			$('#inputTanggalDitetapkanJabFungsional').val(getServerDate());

			$('#btnBatalCorpGrade').prop('disabled', true);
			$('#btnUbahCorpGrade').prop('disabled', true);
			$('#btnSimpanCorpGrade').prop('disabled', true);
		}

		function initTableCorpGrade() {
			$htContentCorpGrade.handsontable({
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
					id: null,
					noSk: null,
					tglDitetapkanSk: null,
					grade1CorpGradeKode: null,
					grade1CorpGradeText: null,
					grade2CorpGradeKode: null,
					grade2CorpGradeText: null,
					persentaseCorpGrade1: null,
					persentaseCorpGrade2: null,
					nilaiCorpGrade1: null,
					nilaiCorpGrade2: null,
					editableRow: false
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>NO. SK</b>',
					'<b>TGL. DITETAPKAN SK</b>',
					'<b>CORP. GRADE 1</b>',
					'<b>PERSENTASE GRADE 1</b>',
					'<b>NILAI GRADE1</b>',
					'<b>CORP. GRADE 2</b>',
					'<b>PERSENTASE GRADE 2</b>',
					'<b>NILAI GRADE 2</b>'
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
						data: 'grade1CorpGradeText',
						type: 'text',
						readOnly: true
					},
					{
						data: 'persentaseCorpGrade1',
						type: 'text',
						readOnly: true
					},
					{
						data: 'nilaiCorpGrade1',
						type: 'text',
						readOnly: true
					},
					{
						data: 'grade2CorpGradeText',
						type: 'text',
						readOnly: true
					},
					{
						data: 'persentaseCorpGrade2',
						type: 'text',
						readOnly: true
					},
					{
						data: 'nilaiCorpGrade2',
						type: 'text',
						readOnly: true
					}
				],
				afterSelectionEnd: function (row, col, row2, col2) {
					afterSelectionEndCorpGrade(row, col, row2, col2);
				}
			});
			$htInstanceCorpGrade = $htContentCorpGrade.handsontable('getInstance');
		}

		function afterSelectionEndCorpGrade(row, col, row2, col2) {

			// STRICT: multiSelect must be turned OFF (set to FALSE)
			idTrans = $htInstanceCorpGrade.getDataAtRowProp(row, 'id');
			noSk = $htInstanceCorpGrade.getDataAtRowProp(row, 'noSk');
			tglDitetapkanSk = $htInstanceCorpGrade.getDataAtRowProp(row, 'tglDitetapkanSk');
			grade1CorpGradeKode = $htInstanceCorpGrade.getDataAtRowProp(row, 'grade1CorpGradeKode');
			grade2CorpGradeKode = $htInstanceCorpGrade.getDataAtRowProp(row, 'grade2CorpGradeKode');
			persentaseCorpGrade1 = $htInstanceCorpGrade.getDataAtRowProp(row, 'persentaseCorpGrade1');
			persentaseCorpGrade2 = $htInstanceCorpGrade.getDataAtRowProp(row, 'persentaseCorpGrade2');
			nilaiCorpGrade1 = $htInstanceCorpGrade.getDataAtRowProp(row, 'nilaiCorpGrade1');
			nilaiCorpGrade2 = $htInstanceCorpGrade.getDataAtRowProp(row, 'nilaiCorpGrade2');
			editableRow = $htInstanceCorpGrade.getDataAtRowProp(row, 'editableRow');

			disableForm('frmCorpGrade');

			$('#hiddenIdTransCorpGrade').val(idTrans);
			$('#inputNoSkCorpGrade').val(noSk);
			$('#inputTanggalDitetapkanCorpGrade').val(tglDitetapkanSk);
			$('#selectGrade1CorpGrade').val(grade1CorpGradeKode);
			$('#selectGrade2CorpGrade').val(grade2CorpGradeKode);
			$('#inputPersenGrade1CorpGrade').val(persentaseCorpGrade1);
			$('#inputPersenGrade2CorpGrade').val(persentaseCorpGrade2);
			$('#inputNilaiGrade1CorpGrade').val(nilaiCorpGrade1);
			$('#inputNilaiGrade2CorpGrade').val(nilaiCorpGrade2);

			$('#btnSimpanCorpGrade').prop('disabled', true);
			$('#btnBatalCorpGrade').prop('disabled', true);
			if (editableRow == true) {
				$('#btnUbahCorpGrade').prop('disabled', false);
			} else {
				$('#btnUbahCorpGrade').prop('disabled', true);
			}
		}

		$('#inputPersenGrade1CorpGrade').on('keyup', function (event) {
			var $this = $(this),
					val = 0;

			if ($this.val() != '') {
				val = parseFloat($this.val())
			}
			$('#inputPersenGrade2CorpGrade').val(100 - val);
		});

		$('#inputPersenGrade2CorpGrade').on('keyup', function (event) {
			var $this = $(this),
					val = 0;

			if ($this.val() != '') {
				val = parseFloat($this.val())
			}

			$('#inputPersenGrade1CorpGrade').val(100 - parseFloat($this.val()));
		});

		$("#inputPersenGrade1CorpGrade").inputmask({mask: "9[9][9]", placeholder: ' ', greedy: false, oncomplete: function (event) {
				var $this = $(this);
				if ($this.val() > 100) {
					bootbox.alert("Nilai maksimal persen tidak dapat melebihi 100.", function () {
						$this.val('');
						$this.focus();

					});

					return false;
				}
			}});

		$("#inputPersenGrade2CorpGrade").inputmask({mask: "9[9][9]", placeholder: ' ', greedy: false, oncomplete: function (event) {
				var $this = $(this);
				if ($this.val() > 100) {
					bootbox.alert("Nilai maksimal persen tidak dapat melebihi 100.", function () {
						$this.val('');
						$this.focus();
					});

					return false;
				}
			}});

		/***********************************************************************
		 * FORM TRANS JABATAN FUNGSIONAL
		 ***********************************************************************/
		$(document).on('click', '#btnBatalJabFungsional', function () {
			initFormJabFungsional();
		});

		$(document).on('click', '#btnTambahJabFungsional', function () {
			enableForm('frmJabFungsional');
			$('#selectUnitJabFungsional').select2('enable', true);
			$('#selectUnitJabFungsional').select2('val', '');
			clearForm('frmJabFungsional');
			resetValidationForm('frmJabFungsional');
			$('#hiddenAksiJabFungsional').val('create');
			$('#inputStatusJabFungsionalYa').prop('checked', true);

			$('#btnUbahJabFungsional').prop('disabled', true);
			$('#btnSimpanJabFungsional').prop('disabled', false);
			$('#btnBatalJabFungsional').prop('disabled', false);
			$('#inputTanggalDitetapkanJabFungsional').val(getServerDate());
		});

		$(document).on('click', '#btnUbahJabFungsional', function () {
			enableForm('frmJabFungsional');
			$('#selectUnitJabFungsional').select2('enable', true);
			$('#hiddenAksiJabFungsional').val('update'); // set action

			$('#btnBatalJabFungsional').prop('disabled', false);
			$('#btnSimpanJabFungsional').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpanJabFungsional', function () {
			if ($('#frmJabFungsional').valid()) {
                                if(!$('#selectJenisJabatanFungsional').select2('val')) {
                                    bootbox.alert('Jabatan fungsional RS harus diisi.', function() {
                                        $('#selectJenisJabatanFungsional').select2('open');
                                    });
                                    
                                    return false;
                                }
                                
				var kodePegawai = $('#hiddenKodePegawai').val();
				var form = $('#frmJabFungsional')[0];
				var data = new FormData(form);

				data.append('kodePegawai', kodePegawai);

				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/simpanDataJabFungsional'); ?>',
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
						if (response.status == 1) {
							initFormJabFungsional();
							$htInstanceJabFungsional.loadData(response.dataHistoryJabFungsional);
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

		$('#selectUnitJabFungsional').select2({
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/listMstUnitJabFungsional'); ?>",
				type: 'post',
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term
					};
				},
				results: function (data, page) {
					return {
						results: data
					};
				}
			}
		});

		function initFormJabFungsional() {
			disableForm('frmJabFungsional');
			clearForm('frmJabFungsional', '#inputTanggalDitetapkanJabFungsional');
			resetValidationForm('frmJabFungsional');
			$('#selectUnitJabFungsional').select2('val', '');
			$('#selectUnitJabFungsional').select2('enable', false);

			$('#hiddenAksiJabFungsional').val('create');
			$('#inputTanggalDitetapkanJabFungsional').val(getServerDate());
			$('#inputStatusJabFungsionalYa').prop('checked', true);

			$('#btnBatalJabFungsional').prop('disabled', true);
			$('#btnUbahJabFungsional').prop('disabled', true);
			$('#btnSimpanJabFungsional').prop('disabled', true);
		}

		function initTableJabFungsional() {
			$htContentJabFungsional.handsontable({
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
					ID: null,
					TGL_DITETAPKAN_SK: null,
					JENIS_JABATAN_FUNGSIONAL_KODE: null,
					JENIS_JABATAN_FUNGSIONAL_TEXT: null,
					JENIS_JAB_FUNGSIONAL_KES_KODE: null,
					JENIS_JAB_FUNGSIONAL_KES_TEXT: null,
					MASA_JABATAN: null,
					FILE_JABFUNG: null,
					EDITABLE_ROW: false
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>TGL. DITETAPKAN SK</b>',
					'<b>JENIS JABATAN FUNGSIONAL</b>',
					'<b>MASA JABATAN</b>',
					'<b>FILE</b>',
				],
				columns: [
					{
						data: 'TGL_DITETAPKAN_SK',
						type: 'text',
						readOnly: true
					},
					{
						data: 'JENIS_JABATAN_FUNGSIONAL_TEXT',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MASA_JABATAN',
						type: 'text',
						readOnly: true
					},
					{
						data: 'FILE_JABFUNG',
						type: 'text',
						readOnly: true
					},
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRenderJabfung;
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					afterSelectionEndJabFungsional(row, col, row2, col2);
				}
			});
			$htInstanceJabFungsional = $htContentJabFungsional.handsontable('getInstance');
		}

		function tabelRenderJabfung(instance, td, row, col, prop, value, cellProperties) {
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

			if(prop == 'FILE_JABFUNG'){
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning filejabfung');
			}
			$('td.filejabfung').on('click', function (e) {
					var selected = instance.getSelected()
							, currentRow = selected[0]
							, currentCol = selected[1]
							, TJFPEG_ID = instance.getDataAtRowProp(currentRow, 'ID');
							var params = '';
							params+='TJFPEG_ID='+TJFPEG_ID;
							//console.log('hey');
					window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSKJabfung'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					e.stopImmediatePropagation();
			});
		}

		function afterSelectionEndJabFungsional(row, col, row2, col2) {

			// STRICT: multiSelect must be turned OFF (set to FALSE)
			idTrans = $htInstanceJabFungsional.getDataAtRowProp(row, 'ID');
			tglDitetapkanSk = $htInstanceJabFungsional.getDataAtRowProp(row, 'TGL_DITETAPKAN_SK');
			jenisJabatanFungsionalKode = $htInstanceJabFungsional.getDataAtRowProp(row, 'JENIS_JABATAN_FUNGSIONAL_KODE');
			jenisJabatanFungsionalKemenkesKode = $htInstanceJabFungsional.getDataAtRowProp(row, 'JENIS_JAB_FUNGSIONAL_KES_KODE');
			masaJabatan = $htInstanceJabFungsional.getDataAtRowProp(row, 'MASA_JABATAN');
			mstUnitJabFung = $htInstanceJabFungsional.getDataAtRowProp(row, 'MST_UNIT_MSU_KODE');
			mstUnitJabFungText = $htInstanceJabFungsional.getDataAtRowProp(row, 'MST_UNIT_MSU_TEXT');
			editableRow = $htInstanceJabFungsional.getDataAtRowProp(row, 'EDITABLE_ROW');
			statusAktif = $htInstanceJabFungsional.getDataAtRowProp(row, 'IS_AKTIF');

			disableForm('frmJabFungsional');

			$('#hiddenIdTransJabFungsional').val(idTrans);
			$('#selectJenisJabatanFungsional').select2('val', jenisJabatanFungsionalKode);
			$('#selectJenisJabatanFungsionalKemenkes').select2('val', jenisJabatanFungsionalKemenkesKode);
			$('#selectUnitJabFungsional').select2('val', '');
			if(mstUnitJabFung != ''){
				$('#selectUnitJabFungsional').select2('data', {id: mstUnitJabFung, text: mstUnitJabFungText});				
			}
			$('#selectUnitJabFungsional').select2('enable', false);
			$('#inputTanggalDitetapkanJabFungsional').val(tglDitetapkanSk);
			$('#inputMasaJabFungsional').val(masaJabatan);
			
			if(statusAktif == '1') {
			    $('#inputStatusJabFungsionalYa').prop('checked', true);
			} else {
			    $('#inputStatusJabFungsionalTidak').prop('checked', true);
			}

			$('#btnSimpanJabFungsional').prop('disabled', true);
			$('#btnBatalJabFungsional').prop('disabled', true);
			if (editableRow == 'true') {
				$('#btnUbahJabFungsional').prop('disabled', false);
			} else {
				$('#btnUbahJabFungsional').prop('disabled', true);
			}
		}

		/***********************************************************************
		 * FORM TRANS DOKTER SPESIALIS
		 ***********************************************************************/
		$(document).on('click', '#btnBatalDokterSpesialis', function () {
			initFormDokterSpesialis();
		});

		$(document).on('click', '#btnTambahDokterSpesialis', function () {
			enableForm('frmDokterSpesialis');
			clearForm('frmDokterSpesialis', '#inputTanggalDitetapkanDokterSpesialis, #inputTanggalAwalDokterSpesialis, #inputTanggalVerifDokterSpesialis');
			resetValidationForm('frmDokterSpesialis');
			$('#hiddenAksiDokterSpesialis').val('create');

			$('#btnUbahDokterSpesialis').prop('disabled', true);
			$('#btnSimpanDokterSpesialis').prop('disabled', false);
			$('#btnBatalDokterSpesialis').prop('disabled', false);
			$('#inputTanggalDitetapkanDokterSpesialis').val(getServerDate());
		});

		$(document).on('click', '#btnUbahDokterSpesialis', function () {
			enableForm('frmDokterSpesialis');// awalnya ada not '#selectSpesialisasiDokterSpesialis'
			$('#hiddenAksiDokterSpesialis').val('update'); // set action

			$('#btnBatalDokterSpesialis').prop('disabled', false);
			$('#btnSimpanDokterSpesialis').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpanDokterSpesialis', function () {
			if ($('#frmDokterSpesialis').valid()) {
				$frm = $('#frmDokterSpesialis');
				$disabled = $frm.find(':disabled').prop('disabled', false);
				$serializedFrm = $frm.serializeArray();
				kodePegawai = $('#hiddenKodePegawai').val();
				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/simpanDataDokterSpesialis'); ?>',
					type: 'post',
					dataType: 'json',
					data: {
						frmDokterSpesialis: postObjectFromArray($serializedFrm),
						kodePegawai: kodePegawai
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang menyimpan data. Mohon tunggu.');
					},
					success: function (response) {
						if (response.status == 1) {
							initFormDokterSpesialis();
							$htInstanceDokterSpesialis.loadData(response.dataHistoryDokterSpesialis);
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

		function initFormDokterSpesialis() {
			disableForm('frmDokterSpesialis');
			clearForm('frmDokterSpesialis', '#inputTanggalDitetapkanDokterSpesialis, #inputTanggalAwalDokterSpesialis, #inputTanggalVerifDokterSpesialis');
			resetValidationForm('frmDokterSpesialis');
			$('#hiddenAksiDokterSpesialis').val('create');
			$('#inputTanggalDitetapkanDokterSpesialis').val(getServerDate());
			$('#inputTanggalAwalDokterSpesialis').val(getServerDate());

			$('#btnBatalDokterSpesialis').prop('disabled', true);
			$('#btnUbahDokterSpesialis').prop('disabled', true);
			$('#btnSimpanDokterSpesialis').prop('disabled', true);
		}

		function initTableDokterSpesialis() {
			$htContentDokterSpesialis.handsontable({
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
					NO_SK: null,
					TGL_DITETAPKAN_SK: null,
					SPESIALIASI_KODE: null,
					SPESIALISASI_TEXT: null,
					STATUS_SPESIALISASI_UTAMA: false,
					SMF_KODE: null,
					SMF_TEXT: null,
					TGL_AWAL: null,
					STATUS_VERIF: false,
					TGL_VERIF: false,
					USER_VERIF: false,
					EDITABLE_ROW: false
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>NO. SK</b>',
					'<b>TGL. DITETAPKAN SK</b>',
					'<b>SPESIALISASI</b>',
					'<b>SPESIALIS UTAMA</b>',
					'<b>SMF</b>',
					'<b>TGL. MULAI BERLAKU</b>',
					'<b>STATUS VERIF</b>',
					'<b>TANGGAL VERIF</b>',
					'<b>USER VERIF</b>'
				],
				columns: [
					{
						data: 'NO_SK',
						type: 'text',
						readOnly: true
					},
					{
						data: 'TGL_DITETAPKAN_SK',
						type: 'text',
						readOnly: true
					},
					{
						data: 'SPESIALISASI_TEXT',
						type: 'text',
						readOnly: true
					},
					{
						data: 'STATUS_SPESIALISASI_UTAMA',
						type: 'checkbox',
						readOnly: true
					},
					{
						data: 'SMF_TEXT',
						type: 'text',
						readOnly: true
					},
					{
						data: 'TGL_AWAL',
						type: 'text',
						readOnly: true
					},
					{
						data: 'STATUS_VERIF',
						type: 'checkbox',
						readOnly: true
					},
					{
						data: 'TGL_VERIF',
						type: 'text',
						readOnly: true
					},
					{
						data: 'USER_VERIF',
						type: 'text',
						readOnly: true
					},
				],
				afterSelectionEnd: function (row, col, row2, col2) {
					afterSelectionEndDokterSpesialis(row, col, row2, col2);
				}
			});
			$htInstanceDokterSpesialis = $htContentDokterSpesialis.handsontable('getInstance');
		}

		function afterSelectionEndDokterSpesialis(row, col, row2, col2) {

			// STRICT: multiSelect must be turned OFF (set to FALSE)
			noSk = $htInstanceDokterSpesialis.getDataAtRowProp(row, 'NO_SK');
			tglDitetapkanSk = $htInstanceDokterSpesialis.getDataAtRowProp(row, 'TGL_DITETAPKAN_SK');
			spesialisasiKode = $htInstanceDokterSpesialis.getDataAtRowProp(row, 'SPESIALISASI_KODE');
			statusSpesialisasiUtama = $htInstanceDokterSpesialis.getDataAtRowProp(row, 'STATUS_SPESIALISASI_UTAMA');
			smfKode = $htInstanceDokterSpesialis.getDataAtRowProp(row, 'SMF_KODE');
			tglAwal = $htInstanceDokterSpesialis.getDataAtRowProp(row, 'TGL_AWAL');
			statusVerif = $htInstanceDokterSpesialis.getDataAtRowProp(row, 'STATUS_VERIF');
			tglVerif = $htInstanceDokterSpesialis.getDataAtRowProp(row, 'TGL_VERIF');
			editableRow = $htInstanceDokterSpesialis.getDataAtRowProp(row, 'EDITABLE_ROW');

			disableForm('frmDokterSpesialis');

			//$('#hiddenIdTransDokterSpesialis').val(idTrans);
			$('#inputNoSkDokterSpesialis').val(noSk);
			$('#inputTanggalDitetapkanDokterSpesialis').val(tglDitetapkanSk);
			
			$('#spesialisasiDokterSpesialisHidden').val(spesialisasiKode);
			$('#selectSpesialisasiDokterSpesialis').val(spesialisasiKode);
			if (statusSpesialisasiUtama == 'true') {
				$('#radSpesialisasiUtamaYaDokterSpesialis').prop('checked', true);
			} else {
				$('#radSpesialisasiUtamaTidakDokterSpesialis').prop('checked', true);
			}

			$('#selectSmfDokterSpesialis').val(smfKode);
			$('#inputTanggalAwalDokterSpesialis').val(tglAwal);

			if (statusVerif == 'true') {
				$('#radStatusVerifYaDokterSpesialis').prop('checked', true);
			} else {
				$('#radStatusVerifTidakDokterSpesialis').prop('checked', true);
			}
			$('#inputTanggalVerifDokterSpesialis').val(tglVerif);

			$('#btnSimpanDokterSpesialis').prop('disabled', true);
			$('#btnBatalDokterSpesialis').prop('disabled', true);
			$('#btnUbahDokterSpesialis').prop('disabled', false);
		}

		/***********************************************************************
		 * FORM TRANS GOLONGAN PEGAWAI
		 ***********************************************************************/
		$(document).on('click', '#btnBatalGolonganPegawai', function () {
			initFormGolonganPegawai();
		});

		$(document).on('click', '#btnTambahGolonganPegawai', function () {
			enableForm('frmGolonganPegawai');
			clearForm('frmGolonganPegawai', '#inputTanggalDitetapkanGolonganPegawai');
			resetValidationForm('frmGolonganPegawai');
			$('#hiddenAksiGolonganPegawai').val('create');

			$('#btnUbahGolonganPegawai').prop('disabled', true);
			$('#btnSimpanGolonganPegawai').prop('disabled', false);
			$('#btnBatalGolonganPegawai').prop('disabled', false);
			$('#inputTanggalDitetapkanGolonganPegawai').val(getServerDate());
		});

		$(document).on('click', '#btnUbahGolonganPegawai', function () {
			enableForm('frmGolonganPegawai', '#selectSpesialisasiGolonganPegawai');
			$('#hiddenAksiGolonganPegawai').val('update'); // set action

			$('#btnBatalGolonganPegawai').prop('disabled', false);
			$('#btnSimpanGolonganPegawai').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpanGolonganPegawai', function () {
			if ($('#frmGolonganPegawai').valid()) {
				$frm = $('#frmGolonganPegawai');
				$disabled = $frm.find(':disabled').prop('disabled', false);
				$serializedFrm = $frm.serializeArray();
				kodePegawai = $('#hiddenKodePegawai').val();
				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/simpanDataGolonganPegawai'); ?>',
					type: 'post',
					dataType: 'json',
					data: {
						frmGolonganPegawai: postObjectFromArray($serializedFrm),
						kodePegawai: kodePegawai
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang menyimpan data. Mohon tunggu.');
					},
					success: function (response) {
						if (response.status == 1) {
							initFormGolonganPegawai();
							$htInstanceGolonganPegawai.loadData(response.dataHistoryGolonganPegawai);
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

		function initFormGolonganPegawai() {
			disableForm('frmGolonganPegawai');
			clearForm('frmGolonganPegawai');
			resetValidationForm('frmGolonganPegawai');
			$('#hiddenAksiGolonganPegawai').val('create');
			$('#inputTanggalDitetapkanGolonganPegawai').val(getServerDate());

			$('#btnBatalGolonganPegawai').prop('disabled', true);
			$('#btnUbahGolonganPegawai').prop('disabled', true);
			$('#btnSimpanGolonganPegawai').prop('disabled', true);
		}

		function initTableGolonganPegawai() {
			$htContentGolonganPegawai.handsontable({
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
					ID: null,
					TGL_DITETAPKAN_SK: null,
					MASA_JABATAN: null,
					GOLONGAN_KODE: null,
					GOLONGAN_TEXT: null,
					STATUS_AKTIF: 'false',
					EDITABLE_ROW: false
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>TGL. DITETAPKAN SK</b>',
					'<b>MASA JABATAN</b>',
					'<b>GOLONGAN</b>',
				],
				columns: [
					{
						data: 'TGL_DITETAPKAN_SK',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MASA_JABATAN',
						type: 'text',
						readOnly: true
					},
					{
						data: 'GOLONGAN_TEXT',
						type: 'text',
						readOnly: true
					},
				],
				afterSelectionEnd: function (row, col, row2, col2) {
					afterSelectionEndGolonganPegawai(row, col, row2, col2);
				}
			});
			$htInstanceGolonganPegawai = $htContentGolonganPegawai.handsontable('getInstance');
		}

		function afterSelectionEndGolonganPegawai(row, col, row2, col2) {

			// STRICT: multiSelect must be turned OFF (set to FALSE)
			idTrans = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'ID');
			tglDitetapkanSk = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'TGL_DITETAPKAN_SK');
			golonganKode = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'GOLONGAN_KODE');
			statusAktif = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'STATUS_AKTIF');
			masaJabatan = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'MASA_JABATAN');
			editableRow = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'EDITABLE_ROW');

			disableForm('frmGolonganPegawai');

			$('#hiddenIdTransGolonganPegawai').val(idTrans);
			$('#inputTanggalDitetapkanGolonganPegawai').val(tglDitetapkanSk);
			$('#inputMasaJabatanGolonganPegawai').val(masaJabatan);
			$('#selectGolonganPegawai').val(golonganKode);

			if (statusAktif == 'true') {
				$('#radStatusAktifYaGolonganPegawai').prop('checked', true);
			} else {
				$('#radStatusAktifTidakGolonganPegawai').prop('checked', true);
			}

			$('#btnSimpanGolonganPegawai').prop('disabled', true);
			$('#btnBatalGolonganPegawai').prop('disabled', true);
			$('#btnUbahGolonganPegawai').prop('disabled', false);
		}


		$('#btnSimpanKonsultanKetenagakerjaan').on('click', function () {
			var $this = $(this),
					$konsultanKetenagakerjaanContainer = $this.closest('span#konsultanKetenagakerjaanContainer'),
					searchBox = $konsultanKetenagakerjaanContainer.find('.select2-search');

		});

		$('#selectKonsultanKetenagakerjaan').select2({
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/listKonsultan'); ?>",
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term
					};
				},
				results: function (data, page) {
					if (!(data[0].id)) {
						$('#notifKonsultanKetenagakerjaan').html('<font color="red">Data baru. Harap klik "Simpan Konsultan" dahulu sebelum melanjutkan!</font>');
						$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', false);
					} else {
						$('#notifKonsultanKetenagakerjaan').html('');
						$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', true);
					}

					return {
						results: data
					};
				}
			}
		});

		$('#selectKonsultanKetenagakerjaan').select2('enable', false);
		$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', true);

		$('#btnSimpanKonsultanKetenagakerjaan').on('click', function () {
			var dataKonsultan = $('#selectKonsultanKetenagakerjaan').select2('data');
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/tambahRefKonsultan'); ?>',
				dataType: 'json',
				type: 'post',
				data: {
					refText: dataKonsultan.text
				},
				beforeSend: function () {
					showLoadingNotification('Sedang menyimpan data konsultan baru');
				},
				success: function (response) {
					if (response.id) {
						$('#selectKonsultanKetenagakerjaan').select2('data', {id: response.id, text: response.text})
					}
					bootbox.alert(response.msg);
				},
				complete: function () {
					$('#notifKonsultanKetenagakerjaan').html('');
					hideLoadingNotification();
				}
			});
		});

		$('#selectJenisTenagaKerja').on('change', function () {
			var $this = $(this);
			if ($this.val() == kodeDokterKonsulenJenisKetenagakerjaan) {
				$('#selectKonsultanKetenagakerjaan').select2('enable', true);
				$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', false);
			} else {
				$('#selectKonsultanKetenagakerjaan').select2('enable', false);
				$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', true);
			}
		});

		/***********************************************************************
		 * MASA AKTIF SIP DOKTER
		 ***********************************************************************/

		function initTableMasaAktifSipDokter() {
			$htContentMasaAktifSipDokter.handsontable({
				data: [],
				readOnly: true,
				startRows: 1,
				height: 350,
				currentRowClassName: 'currentRow',
				scrollH: 'auto',
				scrollV: 'auto',
				stretchH: 'all',
				rowHeaders: true,
				multiSelect: true,
				copyRowsLimit: 5000,
				fillHandle: false,
				removeRowPlugin: true,
				enterMoves: {row: 0, col: 1},
				enterBeginsEditing: false,
				//manualColumnResize: true,
				dataSchema: {
					nip: null,
					nama: null,
					spesialis: null,
					smf: null,
					tglAwal: null,
					tglAkhir: null,
					statusAktif: null,
					sisaMasaAktif: null,
					fileSkSipDokter: null
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>NIP</b>',
					'<b>NAMA</b>',
					'<b>SPESIALIS</b>',
					'<b>KSM</b>',
					'<b>TGL. AWAL</b>',
					'<b>TGL. AKHIR</b>',
					'<b>STATUS</b>',
					'<b>SISA MASA<BR>AKTIF (HARI)</b>',
					'<b>FILE</b>'
				],
				columns: [
					{
						data: 'nip',
						type: 'text',
						readOnly: true
					},
					{
						data: 'nama',
						type: 'text',
						readOnly: true
					},
					{
						data: 'spesialis',
						type: 'text',
						readOnly: true
					},
					{
						data: 'smf',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tglAwal',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tglAkhir',
						type: 'text',
						readOnly: true
					},
					{
						data: 'statusAktif',
						type: 'text',
						readOnly: true
					},
					{
						data: 'sisaMasaAktif',
						type: 'text',
						readOnly: true
					},
					{
						data: 'fileSkSipDokter',
						type: 'text',
						readOnly: true
					}
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRenderMasaAktifSipDokter;
				},
				beforeKeyDown: function (event) {
					//beforeKeyDown(event);
				},
				onSelection: function (chg, src) {
					//tabelTindakanOnSelec(chg, src);
				},
				afterLoadData: function (row, col, prop, cellProperties) {
					//tabelTindakanAffterLoadData(row, col, prop, cellProperties);
				}
			});
			//$htContent.handsontable({readOnly: true});
			$htInstanceMasaAktifSipDokter = $htContentMasaAktifSipDokter.handsontable('getInstance');
		}

		// RENDER HANDS ON TABLE
		function tabelRenderMasaAktifSipDokter(instance, td, row, col, prop, value, cellProperties) {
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
			
			if (prop == 'fileSkSipDokter') {
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning');
			}			

			$(td).on('dblclick', function (event) {
				var selectedCell = $htInstanceMasaAktifSipDokter.getSelected();
				var selectedRow = selectedCell[0];
				var selectedData = $htInstanceMasaAktifSipDokter.getDataAtRow(selectedRow);

				var params = {};
				var kodePegawai = selectedData.kodePegawai;

				params.kodePegawai = kodePegawai;
				params.nip = selectedData.nip;
				params.nama = selectedData.nama;
				params.jenisKelamin = selectedData.jenisKelamin;
				params.pangkat = selectedData.pangkat;
				params.golongan = selectedData.golongan;
				params.tempatLahir = selectedData.tempatLahir;
				params.tanggalLahir = selectedData.tanggalLahir;
				params.umur = selectedData.umur;
				params.kodeAgama = selectedData.kodeAgama;
				params.noHp = selectedData.noHp;
				params.noTelp = selectedData.noTelp;

				$('#tabSkSipDokter').tab('show');
				setDataPegawai(params);

				event.stopImmediatePropagation();
			});
			
			$(td).on('click', function (event) {
				var selectedCell = $htInstanceMasaAktifSipDokter.getSelected();
				var selectedRow = selectedCell[0];
				var selectedCol = selectedCell[1];
				var selectedProp = instance.colToProp(selectedCol);
				var selectedData = $htInstanceMasaAktifSipDokter.getDataAtRow(selectedRow);
				var idTrans = selectedData.idTransSipDokter;
				var kodePegawai = selectedData.kodePegawai;

				if(selectedProp == 'fileSkSipDokter') {
					var params = '';
					params += 'idTrans=' + idTrans;
					params += '&';
					params += 'kodePegawai=' + kodePegawai;
					
					window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSipDokter'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				}

				event.stopImmediatePropagation();
			});
		}

		$(document).on('click', '#btnPreviewMasaAktifSipDokter', function () {

			ajaxLoadMasaAktifSipDokter(function (response) {
				$htInstanceMasaAktifSipDokter.selectCell(0, 0);
				$htInstanceMasaAktifSipDokter.loadData(response['data']);
			});
		});

		function ajaxLoadMasaAktifSipDokter(callback) {
			$.ajax({
				url: "<?php echo site_url('sdm/laporan_masa_aktif_sip/previewLaporan'); ?>",
				type: 'post',
				dataType: 'json',
				data: $('#frmFilterMasaAktifSipDokter').serializeObject(),
				beforeSend: function () {
					showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
				},
				success: callback,
				error: function (jqXHR) {
					console.log('statusText: ' + jqXHR.statusText);
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
					$htContentMasaAktifSipDokter.handsontable({readOnly: true});
				}
			});
		}
		
		
		/***********************************************************************
		 * FORM SK SPK DOKTER
		 ***********************************************************************/
		$(document).on('click', '#btnBatalSpkDokter', function () {
			initFormSpkDokter();
		});

		$(document).on('click', '#btnTambahSpkDokter', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadSpesialisasiDokter') ?>',
				type: 'post',
				dataType: 'json',
				beforeSend: function () {
					showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
					enableForm('frmSpkDokter');
					clearForm('frmSpkDokter', '#inputTanggalDitetapkanSpkDokter, #inputTanggalAwalBerlakuSpkDokter, #inputTanggalAkhirBerlakuSpkDokter');
					resetValidationForm('frmSpkDokter');
					
					$('#inputIdTransSpkDokter').val('');
					$('#btnUbahSpkDokter').prop('disabled', true);
					$('#btnSimpanSpkDokter').prop('disabled', false);
					$('#btnBatalSpkDokter').prop('disabled', false);
					$('#inputTanggalDitetapkanSpkDokter').val(getServerDate());
					$('#inputTanggalAwalBerlakuSpkDokter').val(getServerDate());
					$('#inputTanggalAkhirBerlakuSpkDokter').val(getServerDate());
				},
				data: {
					kodePegawai: kodePegawai
				},
				success: function (response) {
					if (response) {
						if (response.dataSpesialisasi) {
							$('#idJenisDokterSpesialisSpkDokter').val(response.dataSpesialisasi);
						} else {
							$('#idJenisDokterSpesialisSpkDokter').val($('#idJenisDokterSpesialisSpkDokter option:first').val());
						}

						if (response.dataSmf) {
							$('#idSmfSpkDokter').val(response.dataSmf);
						} else {
							$('#idSmfSpkDokter').val($('#idSmfSpkDokter option:first').val());
						}
						
						var kodeSmf = $('#idSmfSpkDokter').val();
						var objParams = {};
						objParams.kodeSmf = kodeSmf;
						objParams.kodeSubSmf = response.dataSubSmf;
						ajaxGetSubSmfByParamsSpkDokter(objParams);						
					}
				},
				complete: function () {
					hideLoadingNotification();
				}
			});
		});

		$(document).on('click', '#btnUbahSpkDokter', function () {
			enableForm('frmSpkDokter');

			$('#btnBatalSpkDokter').prop('disabled', false);
			$('#btnSimpanSpkDokter').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpanSpkDokter', function (event) {

			if ($('#frmSpkDokter').valid()) {
				var kodePegawai = $('#hiddenKodePegawai').val();

				var form = $('#frmSpkDokter')[0];
				var data = new FormData(form);

				data.append('kodePegawai', kodePegawai);

				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/saveSpkDokter'); ?>',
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
							initFormSpkDokter();

							$.ajax({
								url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistorySpkDokter'); ?>',
								type: 'post',
								dataType: 'json',
								data: {
									kodePegawai: kodePegawai
								},
								success: function (response) {
									$htInstanceSpkDokter.loadData(response);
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

		function initFormSpkDokter() {
			disableForm('frmSpkDokter');
			clearForm('frmSpkDokter', '#inputTanggalDitetapkanSpkDokter, #inputTanggalAwalBerlakuSpkDokter, #inputTanggalAkhirBerlakuSpkDokter');
			resetValidationForm('frmSpkDokter');

			var kodeSmf = $('#idSmfSpkDokter').val();
			var objParams = {};
			objParams.kodeSmf = kodeSmf;
			ajaxGetSubSmfByParamsSpkDokter(objParams);

			$('#btnBatalSpkDokter').prop('disabled', true);
			$('#btnUbahSpkDokter').prop('disabled', true);
			$('#btnSimpanSpkDokter').prop('disabled', true);
			$('#inputTanggalDitetapkanSpkDokter').prop('disabled', true);
			$('#inputTanggalAwalBerlakuSpkDokter').prop('disabled', true);
			$('#inputTanggalAkhirBerlakuSpkDokter').prop('disabled', true);
		}

		function initTableSpkDokter() {
			$htContentSpkDokter.handsontable({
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
					'<b>TGL. AWAL BERLAKU SPK</b>',
					'<b>TGL. AKHIR BERLAKU SPK</b>',
					'<b>SPESIALIS</b>',
					'<b>NAMA KSM</b>',
					'<b>SUB KSM</b>',
					'<b>STATUS AKTIF</b>',
					'<b>FILE SPK</b>'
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
						data: 'fileSpkDokter',
						type: 'text',
						readOnly: true
					}
				],
				cells: function (row, col, prop) {
					this.renderer = hotRenderSpkDokter
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					onSelectSpkDokter(row, col, row2, col2);
				}
			});
			$htInstanceSpkDokter = $htContentSpkDokter.handsontable('getInstance');
		}

		function hotRenderSpkDokter(instance, td, row, col, prop, value, cellProperties) {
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

			if (prop == 'fileSpkDokter') {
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
								url: '<?php echo site_url('sdm/trans_penugasan_pegawai/removeSpkDokter'); ?>',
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
										$htInstanceSpkDokter.loadData(response.data);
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

				} else if (currentProp == 'fileSpkDokter') {
					
					var params = '';
					params += 'idTrans=' + idTrans;
					params += '&';
					params += 'kodePegawai=' + kodePegawai;
				
					window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSpkDokter'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				}

				e.stopImmediatePropagation();
			});
		}

		function onSelectSpkDokter(row, col, row2, col2) {
			var prop = $htInstanceSpkDokter.colToProp(col);

			if (prop != 'hapus') {
				// STRICT: multiSelect must be turned OFF (set to FALSE)            
				$('#inputIdTransSpkDokter').val($htInstanceSpkDokter.getDataAtRowProp(row, 'idTrans'));
				$('#inputNoSkSpkDokter').val($htInstanceSpkDokter.getDataAtRowProp(row, 'noSk'));
				$('#inputTanggalDitetapkanSpkDokter').val($htInstanceSpkDokter.getDataAtRowProp(row, 'tglDitetapkanSk'));
				$('#inputTanggalAwalBerlakuSpkDokter').val($htInstanceSpkDokter.getDataAtRowProp(row, 'tglAwalBerlakuSk'));
				$('#inputTanggalAkhirBerlakuSpkDokter').val($htInstanceSpkDokter.getDataAtRowProp(row, 'tglAkhirBerlakuSk'));
				$('#idJenisDokterSpesialisSpkDokter').val($htInstanceSpkDokter.getDataAtRowProp(row, 'kodeSpesialis'));

				var kodeSmf = $htInstanceSpkDokter.getDataAtRowProp(row, 'kodeKsm');
				$('#idSmfSpkDokter').val(kodeSmf);

				var kodeSubSmf = $htInstanceSpkDokter.getDataAtRowProp(row, 'kodeSubKsm');
				var objParams = {};
				objParams.kodeSmf = kodeSmf;
				objParams.kodeSubSmf = kodeSubSmf;

				ajaxGetSubSmfByParamsSpkDokter(objParams);
				var editableRow = $htInstanceSpkDokter.getDataAtRowProp(row, 'editableRow');
				var statusAktif = $htInstanceSpkDokter.getDataAtRowProp(row, 'statusAktif');

				if (parseInt(statusAktif) === 1) {
					$('#inputStatusSpkDokterYa').prop('checked', true);
					$('#inputStatusSpkDokterTidak').prop('checked', false);
				} else {
					$('#inputStatusSpkDokterYa').prop('checked', false);
					$('#inputStatusSpkDokterTidak').prop('checked', true);
				}

				if (editableRow == '1') {
					$('#btnUbahSpkDokter').prop('disabled', false);
				} else {
					$('#btnUbahSpkDokter').prop('disabled', true);
				}

				$('#btnTambahSpkDokter').prop('disabled', false);
				$('#btnSimpanSpkDokter').prop('disabled', true);
				$('#btnBatalSpkDokter').prop('disabled', true);
			}
		}

		$('#dateTanggalAwalBerlakuSkSpkDokter').on('changeDate', function (e) {
			var tglAwal = $('#inputTanggalAwalBerlakuSpkDokter').val();
			var tglAkhir = $('#inputTanggalAkhirBerlakuSpkDokter').val();
			var tglValid = validateTglAwalAkhir(tglAwal, tglAkhir);

			if (!tglValid) {
				bootbox.alert("Tanggal awal berlaku tidak boleh lebih besar dari tanggal akhir.", function () {
					$('#inputTanggalAkhirBerlakuSpkDokter').val(tglAwal);
					$('#inputTanggalAkhirBerlakuSpkDokter').focus();
				});
			}
			e.stopImmediatePropagation();
			return false;
		});

		$('#dateTanggalAkhirBerlakuSpkDokter').on('changeDate', function (e) {
			var tglAwal = $('#inputTanggalAwalBerlakuSpkDokter').val();
			var tglAkhir = $('#inputTanggalAkhirBerlakuSpkDokter').val();
			var tglValid = validateTglAwalAkhir(tglAwal, tglAkhir);

			if (!tglValid) {
				bootbox.alert("Tanggal akhir berlaku tidak boleh lebih kecil dari tanggal awal.", function () {
					$('#inputTanggalAwalBerlakuSpkDokter').val(tglAkhir);
					$('#inputTanggalAkhirBerlakuSpkDokter').focus();
				});
			}
			e.stopImmediatePropagation();
			return false;
		});

		$(document).on('change', '#idSmfSpkDokter', function () {
			var kodeSmf = $('#idSmfSpkDokter').val();
			var objParams = {};
			objParams.kodeSmf = kodeSmf;
			ajaxGetSubSmfByParamsSpkDokter(objParams);
		});

		function ajaxGetSubSmfByParamsSpkDokter(objParams) {
			$.ajax({
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getSubSmfByParams'); ?>",
				type: 'get',
				dataType: 'json',
				data: objParams,
				beforeSend: function () {
					showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
					$('#selectSubSmfSpkDokter').empty();
				},
				success: function (response) {
					var options = '';
					if (typeof objParams.kodeSubSmf !== 'undefined') {
						options = jsonToOptions(response.data, objParams.kodeSubSmf);
					} else {
						options = jsonToOptions(response.data);
					}
					$('#selectSubSmfSpkDokter').html(options);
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
		
		function ajaxHistorySpkDokter(kodePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistorySpkDokter') ?>',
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

		$('a[data-toggle="tab"]').on('shown', function () {

			if ($(this).prop('id') == 'tabSkPenugasan') {
				$htInstance.render();
			} else if ($(this).prop('id') == 'tabSkKetenagakerjaan') {
				$htInstanceKetenagakerjaan.render();
			} else if ($(this).prop('id') == 'tabSkSipDokter') {
				$htInstanceSipDokter.render();
			} else if ($(this).prop('id') == 'tabSkCorpGrade') {
				$htInstanceCorpGrade.render();
			} else if ($(this).prop('id') == 'tabSkJabFungsional') {
				$htInstanceJabFungsional.render();
			} else if ($(this).prop('id') == 'tabSkDokterSpesialis') {
				$htInstanceDokterSpesialis.render();
			} else if ($(this).prop('id') == 'tabSkGolonganPegawai') {
				$htInstanceGolonganPegawai.render();
			} else if ($(this).prop('id') == 'tabMasaAktifSipDokter') {
				$htInstanceMasaAktifSipDokter.render();
				$('a#tabMasaAktifSipDokter').removeClass('blinkTab label-warning');
				sndNotifMasaAktifSipDokter.pause();
			} else if ($(this).prop('id') == 'tabTargetSkor') {
				$htInstanceTargetSkor.render();
			} else if ($(this).prop('id') == 'tabSkSpkDokter') {
				$htInstanceSpkDokter.render();
			} else if ($(this).prop('id') == 'tabJabStruktural') {
				$htInstanceJabatanStruktural.render();
			}
			else if ($(this).prop('id') == 'tabRiwayatPendidikan') {
				$htInstanceRiwayatPendidikan.render();
			}
			else if ($(this).prop('id') == 'tabStrPegawai') {
				$htInstanceStrPegawai.render();
			}
		});

		$('.numeric-masked').inputmask('integer');
		$('.input-date').inputmask({mask: 'd-m-y'});

		/***********************************************************************
		 * TARGET SKOR DOKTER
		 ***********************************************************************/

		function initTableTargetSkor() {
			$htContentTargetSkor.handsontable({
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
					ID_TRANS: null,
					SKOR_USULAN: null,
					SKOR_DISETUJUI: null,
					TGL_AWAL_BERLAKU: null,
					TGL_AKHIR_BERLAKU: null,
					IS_AKTIF: 0,
					STATUS_AKTIF: null,
					EDITABLE_ROW: false
				},
				colHeaders: [
					'<b>SKOR USULAN</b>',
					'<b>SKOR DISETUJUI</b>',
					'<b>TGL AWAL BERLAKU</b>',
					'<b>TGL AKHIR BERLAKU</b>',
					'<b>STATUS AKTIF</b>'
				],
				columns: [
					{
						data: 'SKOR_USULAN',
						type: 'text',
						readOnly: true
					},
					{
						data: 'SKOR_DISETUJUI',
						type: 'text',
						readOnly: true
					},
					{
						data: 'TGL_AWAL_BERLAKU',
						type: 'text',
						readOnly: true
					},
					{
						data: 'TGL_AKHIR_BERLAKU',
						type: 'text',
						readOnly: true
					},
					{
						data: 'STATUS_AKTIF',
						type: 'text',
						readOnly: true
					}
				],
				afterSelectionEnd: function (row, col, row2, col2) {
					afterSelectionEndTargetSkor(row, col, row2, col2);
				}
			});
			$htInstanceTargetSkor = $htContentTargetSkor.handsontable('getInstance');
		}

		function afterSelectionEndTargetSkor(row, col, row2, col2) {
			var dataRow = $htInstanceTargetSkor.getDataAtRow(row);

			$('#hiddenIdTransTargetSkor').val(dataRow.ID_TRANS);
			$('#skorUsulanTargetSkor').val(dataRow.SKOR_USULAN);
			$('#skorDisetujuiTargetSkor').val(dataRow.SKOR_DISETUJUI);
			$('#tglAwalBerlakuTargetSkor').val(dataRow.TGL_AWAL_BERLAKU);
			$('#tglAkhirBerlakuTargetSkor').val(dataRow.TGL_AKHIR_BERLAKU);
			if (dataRow.IS_AKTIF == '1') {
				$('#statusAktifYaTargetSkor').prop('checked', true);
			} else {
				$('#statusAktifTidakTargetSkor').prop('checked', true);
			}

			disableForm('frmTargetSkor');

			$('#btnTambahTargetSkor').prop('disabled', false);
			$('#btnUbahTargetSkor').prop('disabled', false);
			$('#btnSimpanTargetSkor').prop('disabled', true);
			$('#btnBatalTargetSkor').prop('disabled', true);
		}

		function initFormTargetSkor() {
			disableForm('frmTargetSkor');
			clearForm('frmTargetSkor');
			resetValidationForm('frmTargetSkor');
			$('#hiddenIdTransTargetSkor').val('');

			$('#btnTambahTargetSkor').prop('disabled', false);
			$('#btnUbahTargetSkor').prop('disabled', true);
			$('#btnSimpanTargetSkor').prop('disabled', true);
			$('#btnBatalTargetSkor').prop('disabled', true);
		}

		$(document).on('click', '#btnBatalTargetSkor', function () {
			initFormTargetSkor();
		});

		$(document).on('click', '#btnTambahTargetSkor', function () {
			enableForm('frmTargetSkor');
			clearForm('frmTargetSkor');
			resetValidationForm('frmTargetSkor');

			$('#hiddenIdTransTargetSkor').val('');
			$('#statusAktifYaTargetSkor').prop('checked', true);

			$('#btnTambahTargetSkor').prop('disabled', true);
			$('#btnUbahTargetSkor').prop('disabled', true);
			$('#btnSimpanTargetSkor').prop('disabled', false);
			$('#btnBatalTargetSkor').prop('disabled', false);
		});

		$(document).on('click', '#btnUbahTargetSkor', function () {
			enableForm('frmTargetSkor');

			$('#btnTambahTargetSkor').prop('disabled', true);
			$('#btnUbahTargetSkor').prop('disabled', true);
			$('#btnSimpanTargetSkor').prop('disabled', false);
			$('#btnBatalTargetSkor').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpanTargetSkor', function () {
			if ($('#frmTargetSkor').valid()) {
				kodePegawai = $('#hiddenKodePegawai').val();
				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/simpan_target_skor'); ?>',
					type: 'post',
					dataType: 'json',
					data: {
						frm: postObjectFromArray($('#frmTargetSkor').serializeArray()),
						kodePegawai: kodePegawai
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang menyimpan data. Mohon tunggu.');
					},
					success: function (response) {
						if (response.status == 1) {
							initFormTargetSkor();
							if (response.data) {
								$htInstanceTargetSkor.loadData(response.data);
							} else {
								$htInstanceTargetSkor.loadData([]);
							}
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

		$(document).on('changeDate', '#datePickerTanggalAwal', function () {
			setAutoChangeDate();
		});

		$(document).on('changeDate', '#datePickerTanggalAkhir', function () {
			setAutoChangeDate();
		});

		function setAutoChangeDate() {
			var tglAwal = $('#tglAwalBerlakuTargetSkor').val();
			var tglAkhir = $('#tglAkhirBerlakuTargetSkor').val();
			var arrAwal = tglAwal.split('-');
			var arrAkhir = tglAkhir.split('-');
			var d1 = new Date(arrAwal[2], parseInt(arrAwal[1], 10) - 1, parseInt(arrAwal[0], 10) - 1);
			var d2 = new Date(arrAkhir[2], parseInt(arrAkhir[1], 10) - 1, parseInt(arrAkhir[0], 10) - 1);
			if (d1.getTime() > d2.getTime()) {
				$('#tglAkhirBerlakuTargetSkor').val($('#tglAwalBerlakuTargetSkor').val());
				bootbox.alert("Tanggal Awal tidak boleh lebih besar dari tanggal Akhir");
			}
		}

		function ajaxDataTargetSkor(kodePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/load_data_targer_skor'); ?>',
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

	}); // end of document ready
</script> 
<script>
		/***********************************************************************
		 * GLOBAL FUNCTIONS
		 ***********************************************************************/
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

		function optionsPegawai(optionsData) {
			html = '';
			$.each(optionsData, function (i, v) {
				html += '<option value="' + v.pegawaiKode + '">' + v.pegawaiText + '</option>';
			});

			return html;
		}

		function optionsKonsultan(optionsData) {
			html = '';
			$.each(optionsData, function (i, v) {
				html += '<option value="' + v.konsultanKode + '">' + v.konsultanText + '</option>';
			});

			return html;
		}

		function genPegawaiByUnit(kodeUnit) {
			if (kodeUnit != '00') {
				output = new Array();
				regex = new RegExp('^' + kodeUnit + '.*'); // LIKE VAR%
				$.each(dataDropdownPegawai, function (i, v) {
					currentKodeUnit = v.unitKode;
					if (currentKodeUnit.match(regex) || currentKodeUnit == '00') {
						output.push(v);
					}
				});
				dataDropdownPegawaiByUnit = output;
			} else {
				dataDropdownPegawaiByUnit = dataDropdownPegawai;
			}
		}

		function enableForm(container, notSelector) {
			$('#' + container).find('input, select').not(notSelector).each(function (i, val) {
				$(this).prop('disabled', false);
			});
		}

		function disableForm(container) {
			$('#' + container).find('input, select').each(function (i, val) {
				$(this).prop('disabled', true);
			});
		}

		function clearForm(container, notSelector) {
			$('#' + container).find('input, hidden, select').not(notSelector).each(function (i, val) {
				$this = $(this);
				if ($this.prop('tagName').toLowerCase() == 'select') {
					$this.val($(this).find('option').eq(0).val());
				} else if ($this.prop('tagName').toLowerCase() == 'input') {
					if ($this.prop('type').toLowerCase() == 'text' || $this.prop('type').toLowerCase() == 'file' || $this.prop('type').toLowerCase() == 'hidden') {
						$this.val('');
					}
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
				divError = $(this).parents("div[class*=error]").eq(0);
				divError.removeClass('error');
			});
		}

		function postObjectFromArray(serializedArrData) {
			returnObj = {};
			$.each(serializedArrData, function (i, val) {
				returnObj[val.name] = val.value;
			});

			return returnObj;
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
		
		function currentDate(strDate) {
			splitDate = strDate.split('-');
			d = splitDate[0];
			m = splitDate[1];
			y = splitDate[2];

			dNumber = parseInt(d);
			mNumber = parseInt(m) - 1;

			return new Date(y, mNumber, dNumber, 23, 59, 59);
		}		
</script>