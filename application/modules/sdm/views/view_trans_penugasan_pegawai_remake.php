<style>
	.text-center{
		text-align: center
	}
	.standartTdWidth{
		width: 120px;
		padding-left: 10px;
	}
	.standartInputWidth{
		width: 150px;
	}
	.inputWidthDropDown{
		width: 160px;
	}
	.inputWidthAddOn{
		width: 82%;
	}
	#inputSkPenugasan td{
		padding-left: 10px;
	}
	.tanggal_cari{
		width:60px;
	}
	.modal-extra-width{
		left: 30%;
		width: 80%;
	}
	.img-responsive{
		height: 400px;
		width: auto;
		display: block; 
		margin:0 auto; 
	}
	td > label{
		display: inline;
	}
	.table thead th {
		text-align: center;
		vertical-align: middle;
	}
	table#tableProfilKiriAtas th, table#tableProfilKiriAtas td {
	    padding: 5px 5px 3px 5px;
	    font-size: 10px;
	    line-height: 10px;
	    text-align: left;
	    vertical-align: top;
	    border-top: 1px solid #dddddd;
	}

	.tableProfilKiriAtas tr td{
		/* padding: 1px; */
	    line-height: 11px;
	    text-align: left;
	    vertical-align: top;
	    border-top: 1px solid #dddddd;
	    padding-top: 3px;
	    padding-bottom: 1px;
	}
	#s2id_selectKonsultanKetenagakerjaan{
		width:160px;
	}
	#s2id_selectRuangKredensialPegawai{
		width:160px;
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
		/*margin: 0px;
		text-align: justify;*/
		/*width: 1250px;*/
		/*width: 100%;*/
	}
	div.wrapper-judul-black{
        background-color: #333;
        color:#FFFFFF;
        margin: 0px;
        text-align: justify;
        width: 100%;
    }
	h4.judul{
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}
	.input-num {
		width: 150px;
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
	.bigdrop.select2-container .select2-results {max-height: 300px;}
    .bigdrop .select2-results {max-height: 300px;}

    .select2-container .select2-choice {
	    height: 18px;
	}

	.select2-container .select2-choice div b {
	    background-position-y: -3px;
	}
	#btnTambahEvaluasiPembinaanPegawai{
		float: right;
	    margin-top: 6px;
	    margin-right: 30px;
	}

	table.tblNotifDoubleBeririsan {
	  display: block;
	  height: 110px;
	  overflow-y: scroll;
	  width: 100%;
	}

	.tblNotifDoubleBeririsan tr th{
		text-align: center;
		width: 100%;
	}
	.tblNotifDoubleBeririsan tr th:nth-child(1){
		width: 10px;
	}
	.tblNotifDoubleBeririsan tr td:nth-child(1){
		width: 10px;
	}
/*	#tblEvaluasiPembinaanPegawai{
		overflow-y: auto; height: 132px;
	}
	#tblEvaluasiPembinaanPegawai thead th { 
		position: sticky; top: 0; 
	}*/
	table#tblFrmCorpGrade{
		table-layout:fixed;
	}
	table#tblFrmCorpGrade tr td.w-20{
		width: 20px;
	}	
	.visuallyhidden {
	    border: 0;
	    clip: rect(0 0 0 0);
	    height: 1px;
	    margin: -1px;
	    overflow: hidden;
	    padding: 0;
	    position: absolute;
	    width: 1px;
	}
</style>

<script type="text/javascript">
		function refreshFoto(kodePegawai) {
			$('#imgFoto').prop('src', '');
			setTimeout(function () {
				$('#imgFoto').prop('src', '<?php echo site_url("sdm/trans_penugasan_pegawai/load_image_by_kode_pegawai/foto") ?>/' + kodePegawai + '?r=' + Math.random());
				$('#imgParaf').prop('src', '<?php echo site_url("sdm/trans_penugasan_pegawai/load_image_by_kode_pegawai/paraf") ?>/' + kodePegawai + '?r=' + Math.random());
			}, 500);
			$('#imgFotoPreview').hide();
		}
		function refreshFoto2(kodePegawai) {
			$('#imgFoto2').prop('src', '');
			setTimeout(function () {
				$('#imgFoto2').prop('src', '<?php echo site_url("sdm/trans_penugasan_pegawai/load_image_by_kode_pegawai/foto2") ?>/' + kodePegawai + '?r=' + Math.random());
			}, 500);
			$('#imgFotoPreview2').hide();
		}
</script>
<div class="row-fluid">
<div class="btn-group">
	<button data-toggle="modal" data-target="#mdlCariDataPegawai" id="btnCari" class="btn btn-info" ><i class="icon-search icon-white"></i> Cari Pegawai</button>
	<!-- aksi btnTambahPegawai ada di sdm/view_data_induk_pegawai -->
	<button id="btnTambahPegawai" class="btn btn-primary" ><i class="icon-plus-sign icon-white"></i> Tambah Pegawai</button>
</div>

<span class="blinker right">SDM - TRANSAKSI PENUGASAN PEGAWAI</span>
</div>
<div class="row-fluid" style="padding-bottom: 5px; margin-bottom: 25px;">
	<div class="span3">
		<div class="well" style="margin-bottom: 10px;">
			<div class="row-fluid" style="background-color: #ffffff;">
				<div class="span12">
					<table style="margin-top: 5px;" id="tbl_image_profile">
						<tr>
							<td>
								<p style="margin-left: 5px;">Foto Resmi </p>
								<div style="padding: 0px 5px;  display: inline-block; position: relative;">
							      <div style="height: 116px; width: 86px; margin: auto; background: #CACACA; overflow-y: hidden;">
							        <img id="imgFoto" src="<?php echo site_url('sdm/ubah_data_pegawai/loadFotoPegawaiByKodePegawai/') ?>" alt="" width="100%" height="auto">
							      <canvas id="imgFotoPreview" height="115" width="87" style="position: absolute; left: 5px; top: 0px;"></canvas>
							      </div>
							    </div>
								<div style="width: 100px;">
									<form id="frmFotoProfil" enctype="multipart/form-data" onsubmit="return false">
										<div style="margin-left: 5px;">
											<input type="file" id="btnBrowse" name="foto" accept="image/jpg" class="visuallyhidden">
											<button type="button" class="btn" id="btnBrowseBayangan">Choose File</button>
											<br />
											<br />
											<button type="button" id="btnUploadFotoProfil" class="btn btn-primary"><i class="fa fa-lg fa-upload"></i> Upload</button>
										</div>
									</form>
								</div>
							</td>
							<td>
								<p style="margin-left: 5px;">Foto Casual </p>
								<div style="padding: 0px 5px;  display: inline-block; position: relative;">
							      <div style="height: 116px; width: 86px; margin: auto; background: #CACACA; overflow-y: hidden;">
							        <img id="imgFoto2" src="<?php echo site_url('sdm/ubah_data_pegawai/loadFotoPegawaiByKodePegawai2/') ?>" alt="" width="100%" height="auto">
							      <canvas id="imgFotoPreview2" height="115" width="87" style="position: absolute; left: 5px; top: 0px;"></canvas>
							      </div>
							    </div>
								<div style="width: 100px;">
									<form id="frmFotoProfil2" enctype="multipart/form-data" onsubmit="return false">
										<div style="margin-left: 5px;">
											<input type="file" id="btnBrowse2" name="foto2" accept="image/jpg" class="visuallyhidden">
											<button type="button" class="btn" id="btnBrowseBayangan2">Choose File</button>
											<br />
											<br />
											<button type="button" id="btnUploadFotoProfil2" class="btn btn-primary"><i class="fa fa-lg fa-upload"></i> Upload</button>
										</div>
									</form>
								</div>
							</td>
						</tr>
					</table>
				</div>
			</div>
			<div class="row-fluid" style="margin-top: 10px;">
				<div class="span12">
					<table class="table table-striped" id="tableProfilKiriAtas"><!--  tableProfilKiriAtas"> -->
						<tr>
							<td><strong>NAMA</strong></td>
							<td>:</td>
							<td><p id="nama"></p></td>
						</tr>
						<tr>
							<td><strong>NIP / HANDKEY</strong></td>
							<td>:</td>
							<td><p id="nipHandkey"></p></td>
						</tr>
						<tr>
							<td><strong>SATKER</strong></td>
							<td>:</td>
							<td><p id="mst_unit"></p></td>
						</tr>
						<tr>
								<input type="hidden" id="hiddenKodePegawai" name="kodePegawai" class="input-small" readonly>

								<input type="hidden" id="hiddenJenisKetenagakerjaan" name="hiddenJenisKetenagakerjaan" class="input-small" readonly>

								<input type="hidden" id="hiddenTipePegawai" name="hiddenTipePegawai" class="input-small" readonly>
							<td>
								<strong>TTL</strong>
							</td>
							<td>:</td>
							<td><p id="ttl"></p></td>
						</tr>
						<tr>
							<td>
								<strong>JENIS KELAMIN</strong>
							</td>
							<td>:</td>
							<td><p id="jenis_kelamin"></p></td>
						</tr>
						<tr>
							<td>
								<strong>NO HP / TELP</strong>
							</td>
							<td>:</td>
							<td><p id="no_hp"></p></td>
						</tr>
						<tr>
							<td>
								<strong>STATUS / GOLONGAN</strong>
							</td>
							<td>:</td>
							<td><p><span id="status_golongan"></span></p></td>
						</tr>
					</table>
				</div>
			</div>
		</div>
		<!-- <hr> -->
		<div class="well">
		<div class="row-fluid" style="font-size: 12px;">
			<div style="max-height:281px;  overflow-y: scroll;" class="tabbable tabs-left">
						<ul id="tabSonGoKu" class="nav nav-tabs span12 superSaiya">
							<?php
								foreach ($left_menu as $key => $value) {
									echo '<li><a id="'.$value['NAMA_TAB'].'" href="#'.$value['NAMA_LINK'].'" data-toggle="tab">'.$value['NAMA'].'</a></li>';
								}
							?>
							<!-- <li><a id="tabDataPenghargaan" href="#dataPenghargaan" data-toggle="tab">Data Penghargaan</a></li> -->
							
						    <!-- <li class="active"><a id="tabSkPenugasan" href="#skPenugasan" data-toggle="tab">SK Penugasan</a></li>
							<li><a id="tabSkKetenagakerjaan" href="#skKetenagakerjaan" data-toggle="tab">SK Ketenagakerjaan</a></li>
							<li><a id="tabSkSipDokter" href="#skSipDokter" data-toggle="tab">SK SIP Dokter</a></li>
							<li><a id="tabSkCorpGrade" href="#skCorpGrade" data-toggle="tab">Corp. Grade</a></li>
							<li><a id="tabSkJabFungsional" href="#skJabFungsional" data-toggle="tab">Jab. Fungsional</a></li>
							<li><a id="tabSkDokterSpesialis" href="#skDokterSpesialis" data-toggle="tab">Spesialisasi Dokter</a></li>
							<li><a id="tabSkKenaikanPangkat" href="#skKenaikanPangkat" data-toggle="tab" >Kenaikan Pangkat</a></li>
							<li><a id="tabSkCpns" href="#skCpns" data-toggle="tab" style="display: none;">SK CPNS</a></li>
							<li><a id="tabSkPns" href="#skPns" data-toggle="tab" style="display: none;">SK PNS</a></li>
							<li><a id="tabMasaAktifSipDokter" href="#masaAktifSipDokter" data-toggle="tab">Info Masa Berlaku SIP Dokter</a></li>
							<li><a id="tabTargetSkor" href="#targetSkor" data-toggle="tab">Target Skor</a></li>
							<li><a id="tabSkSpkDokter" href="#skSpkDokter" data-toggle="tab">SK SPK Dokter</a></li>
							<li><a id="tabJabStruktural" href="#jabStruktural" data-toggle="tab">Jab. Struktural</a></li> -->
						</ul>
			</div>	
		</div>
		</div>
	</div>
	<div class="span9 well" style="margin-left: 10px;">
		<div id="tabContent" class="tab-content">
			<div class="tab-pane active" id="dataIndukPegawai">
				<h4 style="padding-top: 5px;">DATA INDUK PEGAWAI</h4>
				<hr />
				<?php
				// load view form sk spk dokter
				$this->load->view('sdm/view_data_induk_pegawai');
				?>
			</div>
			<div class="tab-pane" id="skPenugasan">
				<h4 style="padding-top: 5px;">SK PENUGASAN DAN PERPINDAHAN PEGAWAI</h4>
				<hr />
				<form id="frmPenugasan">
					<table id="inputSkPenugasan">
						<tr>
							<td class="standartTdWidth">No. SK</td>
							<td>
								<input type="hidden" id="hiddenAksiPenugasan" name="hiddenAksiPenugasan" value="create">
								<input type="hidden" id="hiddenIdTransPenugasan" name="hiddenIdTransPenugasan" value="">
								<input class="standartInputWidth" type="text" id="inputNoSkPenugasan" name="noSkPenugasan" disabled required>
							</td>
							<td class="standartTdWidth">Tgl. Ditetapkan SK</td>
							<td>
								<div id="dateTanggalDitetapkanPenugasan" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input class="input-small date-masked inputWidthAddOn" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanPenugasan" name="tanggalDitetapkanPenugasan" data-placement="bottom" disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td class="standartTdWidth">Tgl. Akhir</td>
							<td>
								<div id="dateAkhirPenempatan" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input class="input-small date-masked inputWidthAddOn" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAkhirPenempatan" name="inputTanggalAkhirPenempatan" data-placement="bottom" disabled>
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
							<td class="standartTdWidth">TMT</td>
							<td>
								<div id="dateTmtPenugasan" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input class="input-small date-masked inputWidthAddOn" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTmtPenugasan" name="tmtPenugasan" data-placement="bottom" required disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td class="standartTdWidth">Nama Pejabat</td>
							<td>
								<input type="text" id="inputNamaPejabatPenugasan" name="namaPejabatPenugasan" class="inputWidthDropDown" disabled >
							</td>
							<td class="standartTdWidth">Dokumen Penugasan</td>
							<td>
								<input type="file" id="fileDokumenPenugasan" class="standartInputWidth" name="fileDokumenPenugasan" >
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">Berlaku sampai</td>
							<td>
								<div id="dateAkhirBerlakuPenugasan" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input class="input-small date-masked inputWidthAddOn" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputAkhirBerlakuPenugasan" name="akhirBerlakuPenugasan" data-placement="bottom" disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td class="standartTdWidth">Jabatan</td>
							<td>
								<select class="inputWidthDropDown" id="selectJabatanPenugasan" name="jabatanPenugasan" disabled>
								</select>								
							</td>
							<td class="standartTdWidth">Dokumen Penugasan Lain</td>
							<td>
								<input type="file" id="fileDokumenLainPenugasan" class="standartInputWidth" name="fileDokumenLainPenugasan" >
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">Satker</td>
							<td>
								<?php showDropdownSatkerTree('id="selectSatkerPenugasan" name="satkerPenugasan" class="inputWidthDropDown" disabled') ?>
							</td>
							<td class="standartTdWidth">Status Penugasan</td>
							<td>
								<select class="inputWidthDropDown" id="selectStatusPenugasanPenugasan" name="statusPenugasanPenugasan" required disabled>
									<option value="">...</option>
									<option value="1">Penugasan Orientasi</option>
									<option value="2">Penugasan Sementara</option>
									<option value="3">Penempatan Pegawai</option>
								</select>								
							</td>
						<td class="standartTdWidth">Keterangan</td>
						<td>
							<textarea name="keteranganDoublePenugasan" id="keteranganDoublePenugasan" class="standartInputWidth" disabled></textarea>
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
				<div style="margin-left: 0px;">
					<div id="htContent"></div>
				</div>
			</div>
			<div class="tab-pane" id="riwayatPendidikan">
				<h4 style="padding-top: 5px;">RIWAYAT PENDIDIKAN</h4>
				<hr />
				<?php
				// load view form sk spk dokter
				if(isset($tabRiwayatPendidikan)){
					$this->load->view('sdm/view_frm_riwayat_pendidikan', $data['tabRiwayatPendidikan'] = $tabRiwayatPendidikan);
				}
				else{
					$this->load->view('sdm/view_frm_riwayat_pendidikan');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Riwayat Pendidikan</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentRiwayatPendidikan"></div>
				</div>
			</div>
			<div class="tab-pane" id="kredensialPegawai">
				<h4 style="padding-top: 5px;">KREDENSIAL PEGAWAI</h4>
				<hr />
				<?php
				if(isset($tabKredensialPegawai)){
					$this->load->view('sdm/view_frm_kredensial_pegawai', $data['tabKredensialPegawai'] = $tabKredensialPegawai);
				}
				else{
					$this->load->view('sdm/view_frm_kredensial_pegawai');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Kredensial Pegawai</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentKredensialPegawai"></div>
				</div>
			</div>
			<div class="tab-pane" id="dataKeluargaPegawai">
				<h4 style="padding-top: 5px;">DATA KELUARGA PEGAWAI</h4>
				<hr />
				<?php
				// load view form sk spk dokter
				if(isset($tabDataKeluargaPegawai)){
					$this->load->view('sdm/view_frm_data_keluarga_pegawai', $data['tabDataKeluargaPegawai'] = $tabDataKeluargaPegawai);
				}
				else{
					$this->load->view('sdm/view_frm_data_keluarga_pegawai');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Keluarga Pegawai</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentDataKeluargaPegawai"></div>
				</div>
			</div>
			<div class="tab-pane" id="skKetenagakerjaan">
				<h4 style="padding-top: 5px;">SPK / SPKK</h4>
				<hr>
				<form id="frmKetenagakerjaan">
					<table>
						<tr>
							<td class="standartTdWidth">Ada SK</td>
							<td>
								<label class="inline">
									<input type="radio" id="isAdaSKYaKetenagakerjaan" name="isAdaSKKetenagakerjaan" value="1" disabled=""> Ya
								</label>
								<label class="inline">
									<input type="radio" id="isAdaSKTidakKetenagakerjaan" name="isAdaSKKetenagakerjaan" value="0" checked="" disabled=""> Tidak
								</label>
							</td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
						</tr>
						<tr>
							<td class="standartTdWidth">No. SK</td>
							<td>
								<input type="hidden" id="hiddenAksiKetenagakerjaan" name="hiddenAksiKetenagakerjaan" value="create">
								<input type="hidden" id="hiddenIdTransKetenagakerjaan" name="hiddenIdTransKetenagakerjaan" value="">
								<input type="hidden" id="hiddenJenisTipeKetenagakerjaan" name="hiddenJenisTipeKetenagakerjaan" value="">
								<input type="hidden" id="hiddenTanggalAwalKetenagakerjaanLama" name="hiddenTanggalAwalKetenagakerjaanLama">
								<input class="standartInputWidth" type="text" id="inputNoSkKetenagakerjaan" name="noSkKetenagakerjaan" disabled>
							</td>
							<td class="standartTdWidth">Gelar Depan</td>
							<td>
								<input type="text" class="standartInputWidth input-medium" id="inputGelarDepan" name="gelarDepan" disabled>
							</td>
							<td class="standartTdWidth">Tgl. Awal Berlaku</td>
							<td>
								<div id="dateTanggalAwalKetenagakerjaan" class="input-append date standartInputWidth" style="margin-top: 0px;">
									<input style="width: 82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAwalKetenagakerjaan" name="tanggalAwalKetenagakerjaan" data-placement="bottom" disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>								
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">Jenis Tenaga Kerja</td>
							<td>
								<?php dropdownJenisTengaKerja('id="selectJenisTenagaKerja" style="width:160px;" name="jenisKetenagakerjaan"  disabled', FALSE); ?>
							</td>
							<td class="standartTdWidth">Gelar Belakang</td>
							<td>
								<input type="text" class="input-medium standartInputWidth" id="inputGelarBelakang" name="gelarBelakang" disabled>
							</td>
							<td class="standartTdWidth">Tgl. Akhir Berlaku</td>
							<td>
								<div id="dateTanggalAkhirKetenagakerjaan" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input style="width: 82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAkhirKetenagakerjaan" name="tanggalAkhirKetenagakerjaan" data-placement="bottom" disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>								
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">Konsultan</td>
							<td>
								<div id="konsultanKetenagakerjaanContainer" class="standartInputWidth">
									<input type="hidden" id="selectKonsultanKetenagakerjaan" name="konsultanKetenagakerjaan">
									<span class="">
										<button type="button" id="btnSimpanKonsultanKetenagakerjaan" class="btn btn-success"><i class="fa fa-save fa-lg"></i>&nbsp;Simpan Konsultan</button>
									</span>
								</div>
								<div id="notifKonsultanKetenagakerjaan"></div>
							</td>
							<td class="standartTdWidth">Level</td>
							<td>
								<?php dropdownLevelPerawat('id="idLevelPerawatKetenagakerjaan" name="levelPerawatKetenagakerjaan" style="width:160px;" disabled', FALSE); ?>
							</td>
							<td class="standartTdWidth">Dokumen SK</td>
							<td>
								<input type="file" id="fileDokumenKetenagakerjaan" class="" name="fileDokumenKetenagakerjaan" class="standartInputWidth" style="margin-top: 4px;">
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth"></td>
							<td></td>

							<td class="standartTdWidth">Tgl. Ditetapkan SK</td>
							<td>
								<div id="dateTanggalDitetapkanKetenagakerjaan" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanKetenagakerjaan" name="tanggalDitetapkanKetenagakerjaan" data-placement="bottom" disabled>
									<span class="add-on" style="margin-top: 0px;">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td class="standartTdWidth">No Kredensial</td>
							<td>
								<input type="text" class="input-medium standartInputWidth" id="inputNoKompetensiKetenagakerjaan" name="noKompetensiKetenagakerjaan" disabled>
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">Spesialis</td>
							<td>
								<?php //dropdownAllJenisDokterSpesialis('id="idJenisDokterSpesialisSpkDokterKetenagakerjaan" name="jenisDokterSpesialisSpkDokterKetenagakerjaan" style="width:160px;" disabled', TRUE); ?>

								<select id="idJenisDokterSpesialisSpkDokterKetenagakerjaan" name="jenisDokterSpesialisSpkDokterKetenagakerjaan" style="width:160px;" disabled>
									<!-- <option value=""></option> -->
								</select>
							</td>
							<td class="standartTdWidth">No. Rekomendasi</td>
							<td><input type="text" class="input-medium standartInputWidth" id="inputNoSuratVerifKetenagakerjaan" name="inputNoSuratVerifKetenagakerjaan" disabled></td>

							<td class="standartTdWidth">File Rekomendasi</td>
							<td>
								<input type="file" id="fileVerifKetenagakerjaan" class="" name="fileVerifKetenagakerjaan" class="standartInputWidth" style="margin-top: 4px;">
							</td>
						</tr>
						<tr id="penandaTdNamaKSM">
							<td class="standartTdWidth">Nama KSM</td>
							<td>
								<?php dropdownAllSmf('id="idSmfSpkDokterKetenagakerjaan" style="width: 160px;" name="kodeSmfSpkDokterKetenagakerjaan" disabled', false); ?>
							</td>
							<td class="standartTdWidth">Tgl. Rekomendasi</td>
							<td>
								<div id="dateTanggalRekomendasiKetenagakerjaan" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input style="width: 82%;" class="input-small date-masked"  value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalRekomendasiKetenagakerjaan" name="tanggalRekomendasiKetenagakerjaan" data-placement="bottom" disabled>
									<span class="add-on" style="margin-top: 0px;">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td class="standartTdWidth">File Kredensial</td>
							<td>
								<input type="file" id="fileKredensialKetenagakerjaan" class="" name="fileKredensialKetenagakerjaan" class="standartInputWidth" style="margin-top: 4px;">
							</td>
						</tr>
						<tr id="penandaTdSubKSM">
							<div id="containerTdSubKSM">
								<td class="standartTdWidth">Sub. KSM</td>
								<td>
									<select id="selectSubSmfSpkDokterKetenagakerjaan" style="width: 160px;" name="kodeSubSmfSpkDokterKetenagakerjaan" disabled>
										<option value="">...</option>
									</select>
								</td>
							</div>
							<td class="standartTdWidth">Status Aktif</td>
							<td>
								<label class="inline">
									<input type="radio" id="radStatusAktifYaKetenagakerjaan" name="statusAktifKetenagakerjaan" value="1" disabled=""> Ya
								</label>
								<label class="inline">
									<input type="radio" id="radStatusAktifTidakKetenagakerjaan" name="statusAktifKetenagakerjaan" value="0" checked="" disabled=""> Tidak
								</label>
							</td>
							<td class="standartTdWidth">Status Remun</td>
							<td>
								<input type="checkbox" name="statusRemunKetenagakerjaan" id="statusRemunKetenagakerjaan">
							</td>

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
				<div class="wrapper-judul">
					<h4 class="judul">Histori Ketenagakerjaan Pegawai</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentKetenagakerjaan"></div>
				</div>
			</div>
			<div class="tab-pane" id="skSipDokter">
				<h4 style="padding-top: 5px;">SK SIP/SIK</h4>
				<hr>
				<?php
				// load view form sk sip dokter
				if(isset($tabSkSipDokter)){
					$this->load->view('sdm/view_frm_sk_sip_dokter', $data['tabSkSipDokter'] = $tabSkSipDokter);
				}
				else{
					$this->load->view('sdm/view_frm_sk_sip_dokter');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori SIP/SIK</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentSipDokter"></div>
				</div>
			</div>
			<div class="tab-pane" id="skCorpGrade">
				<h4 style="padding-top: 5px;">CORP. GRADE</h4>
				<hr>
				<form id="frmCorpGrade">
					<table id="tblFrmCorpGrade">
						<input type="hidden" id="hiddenAksiCorpGrade" name="hiddenAksiCorpGrade" value="create">
						<input type="hidden" id="hiddenIdTransCorpGrade" name="hiddenIdTransCorpGrade" value="">
						<tr>
							<td class="standartTdWidth">No. SK</td>
							<td>
								<input type="text" id="inputNoSkCorpGrade" class="standartInputWidth" name="noSkCorpGrade" disabled required>
							</td>
							<td class="standartTdWidth">Tgl. Ditetapkan SK</td>
							<td class="w-20">
								<div id="dateTanggalDitetapkanCorpGrade" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input style="width:82%;" class="input-small"value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanCorpGrade" name="tanggalDitetapkanCorpGrade" data-placement="bottom" readonly>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">Grade 1</td>
							<td style="width: 195px;">
								<?php dropdownCorpGrade('id="selectGrade1CorpGrade" style="width:160px;" name="grade1CorpGrade" required disabled', TRUE); ?>
							</td>
							<td class="standartTdWidth">Persentase Grade 1</td>
							<td class="w-20">
								<input type="text" id="inputPersenGrade1CorpGrade" class="input-num numeric_percent standartInputWidth" name="persenGrade1CorpGrade" required disabled>
							</td>
							<td nowrap>
								<input type="checkbox" name="isFixCostCorpGrade1" value="1" id="isFixCostCorpGrade1" /><label for="isFixCostCorpGrade1"> Fix Cost</label>
							</td>
							<td class="standartTdWidth">Nilai Jabatan 1</td>
							<td>
								<input type="number" id="inputNilaiGrade1CorpGrade" class="input-num numeric_percent standartInputWidth" name="nilaiGrade1CorpGrade" disabled>
							</td>
							<td nowrap>
								<input type="checkbox" name="radioP1DipakaiCorpGrade" value="1" id="radioP1DipakaiCorpGrade1" /><label for="radioP1DipakaiCorpGrade1" style="margin-right: 10px;">P1 Dipakai</label>
							</td>
							<td nowrap>
								<input type="checkbox" name="radioTppDipakaiCorpGrade1" id="radioTppDipakaiCorpGrade1" value="1"/><label for="radioTppDipakaiCorpGrade1" style="margin-right: 10px;">Is TPP</label>
							</td>	
						</tr>
						<tr>
							<td class="standartTdWidth">Grade 2</td>
							<td style="width: 195px;">
								<?php dropdownCorpGrade('id="selectGrade2CorpGrade" style="width:160px;" name="grade2CorpGrade" disabled', FALSE); ?>
							</td>
							<td class="standartTdWidth">Persentase Grade 2</td>
							<td  class="w-20">
								<input type="text" id="inputPersenGrade2CorpGrade" class="input-num standartInputWidth" name="persenGrade2CorpGrade" disabled>
							</td>
							<td nowrap>
								<input type="checkbox" name="isFixCostCorpGrade2" value="1" id="isFixCostCorpGrade2" /><label for="isFixCostCorpGrade2"> Fix Cost</label>
							</td>
							<td class="standartTdWidth">Nilai Jabatan 2</td>
							<td>
								<input type="number" id="inputNilaiGrade2CorpGrade" class="input-num standartInputWidth" name="nilaiGrade2CorpGrade" disabled>
							</td>
							<td nowrap>
								<input type="checkbox" name="radioP1DipakaiCorpGrade" value="2" id="radioP1DipakaiCorpGrade2" /><label for="radioP1DipakaiCorpGrade2" style="margin-right: 10px;">P1 Dipakai</label>
							</td>
							<td nowrap>
								<input type="checkbox" name="radioTppDipakaiCorpGrade2" id="radioTppDipakaiCorpGrade2" value="2" /><label for="radioTppDipakaiCorpGrade2" style="margin-right: 10px;">Is TPP</label>
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">Grade 3</td>
							<td style="width: 195px;">
								<?php dropdownCorpGrade('id="selectGrade3CorpGrade" style="width:160px;" name="grade3CorpGrade" disabled', FALSE); ?>
							</td>
							<td class="standartTdWidth">Persentase Grade 3</td>
							<td class="w-20">
								<input type="text" id="inputPersenGrade3CorpGrade" class="input-num numeric_percent standartInputWidth" name="persenGrade3CorpGrade" disabled>
							</td>
							<td nowrap>
								<input type="checkbox" name="isFixCostCorpGrade3" value="1" id="isFixCostCorpGrade3" /><label for="isFixCostCorpGrade3"> Fix Cost</label>
							</td>
							<td class="standartTdWidth">Nilai Jabatan 3</td>
							<td>
								<input type="number" id="inputNilaiGrade3CorpGrade" class="input-num numeric_percent standartInputWidth" name="nilaiGrade3CorpGrade" disabled>
							</td>
							<td nowrap>
								<input type="checkbox" name="radioP1DipakaiCorpGrade" value="3" id="radioP1DipakaiCorpGrade3" /><label for="radioP1DipakaiCorpGrade3" style="margin-right: 10px;">P1 Dipakai</label>
							</td>	
							<td nowrap>
								<input type="checkbox" name="radioTppDipakaiCorpGrade3" id="radioTppDipakaiCorpGrade3" value="3"/><label for="radioTppDipakaiCorpGrade3" style="margin-right: 10px;">Is Tpp</label>
							</td>	
						</tr>
						<tr>
							<td class="standartTdWidth">Grade 4</td>
							<td style="width: 195px;">
								<?php dropdownCorpGrade('id="selectGrade4CorpGrade" style="width:160px;" name="grade4CorpGrade" disabled', FALSE); ?>
							</td>
							<td class="standartTdWidth">Persentase Grade 4</td>
							<td class="w-20">
								<input type="text" id="inputPersenGrade4CorpGrade" class="input-num numeric_percent standartInputWidth" name="persenGrade4CorpGrade" disabled>
							</td>
							<td nowrap>
								<input type="checkbox" name="isFixCostCorpGrade4" value="1" id="isFixCostCorpGrade4" /><label for="isFixCostCorpGrade4"> Fix Cost</label>
							</td>
							<td class="standartTdWidth">Nilai Jabatan 4</td>
							<td>
								<input type="number" id="inputNilaiGrade4CorpGrade" class="input-num numeric_percent standartInputWidth" name="nilaiGrade4CorpGrade" disabled>
							</td>	
							<td nowrap>
								<input type="checkbox" name="radioP1DipakaiCorpGrade" value="4" id="radioP1DipakaiCorpGrade4" /><label for="radioP1DipakaiCorpGrade4" style="margin-right: 10px;">P1 Dipakai</label>
							</td>
							<td nowrap>
								<input type="checkbox" name="radioTppDipakaiCorpGrade4" id="radioTppDipakaiCorpGrade4" value="4" /><label for="radioTppDipakaiCorpGrade4" style="margin-right: 10px;">Is Tpp</label>
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">Status Aktif</td>
							<td>
								<input type="radio" name="statusAktifCorpGrade" value="1" id="inputStatusAktifCorpGradeYa" checked/><label for="inputStatusJabatanStrukturalYa" style="margin-right: 10px;">Ya</label>
								<input type="radio" name="statusAktifCorpGrade" value="0" id="inputStatusAktifCorpGradeTidak"/><label for="inputStatusJabatanStrukturalTidak">Tidak</label>
							</td>
							<td class="standartTdWidth"></td>
							<td class="w-20"></td>
							<td nowrap>
							</td>
							<td class="standartTdWidth">Nilai Jabatan Pelayanan</td>
							<td><input type="text" id="inputNilaiJabatanPelayananCorpGrade" class="input-num numeric_percent standartInputWidth" name="nilaiJabatanPelayananCorpGrade" disabled></td>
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
				<div style="margin-top: 12px;">
					<span><b>Keterangan: </b></span>
					<span class="label" style="background-color: #0fe09a;">Aktif</span>
					<span class="label"  style="background-color: #e3b7eb;">Tidak Aktif</span>
				</div>
				</div>

			</div>
			<div class="tab-pane" id="skJabFungsional">
				<h4 style="padding-top: 5px;">JABATAN FUNGSIONAL</h4>
				<hr>
				<form id="frmJabFungsional">
					<table>
						<input type="hidden" id="hiddenAksiJabFungsional" name="hiddenAksiJabFungsional" value="create">
						<input type="hidden" id="hiddenIdTransJabFungsional" name="hiddenIdTransJabFungsional" value="">
						<tr>
							<td class="standartTdWidth">Lingkup Jabatan</td>
							<td>
							    <label class="inline">
								<input type="radio" id="radLingkupJabFungsionalDalam" name="lingkupJabFungsional" value="0" checked disabled> Internal RS
							    </label>
							    &nbsp;
							    <label class="inline">
								<input type="radio" id="radLingkupJabFungsionalLuar" name="lingkupJabFungsional" value="1" disabled> Luar RS
							    </label>
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">Jenis Jabatan</td>
							<td>
								<select id="kategoriJabatanJabFungsional" style="width:160px;" name="kategoriJabatanJabFungsional" disabled>
									<option value="">---</option>
									<?php
										foreach ($dataJenisJabatanJabFung as $row) {
											echo '<option value="'.$row['id'].'">'.$row['text'].'</option>';
										}
									?>
								</select>
							</td>
							<td class="standartTdWidth">Tgl. Ditetapkan SK</td>
							<td>
								<div id="dateTanggalDitetapkanJabFungsional" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input style="width:82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanJabFungsional" name="tanggalDitetapkanJabFungsional" data-placement="bottom" required disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td class="standartTdWidth">No SK</td>
							<td>
								<input type="text" id="inputNoSKJabFungsional" class="standartInputWidth" name="NoSKJabFungsional" required disabled>
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">Nama Jabatan</td>
							<td>
								<div id="selectJenisJabatanFungsionalContainer" style="width: 160px;">
								<input type="hidden" id="selectJenisJabatanFungsional" name="jenisJabatanFungsional" class="inputWidthDropDown" disabled >
								</div>
								<input type="text" id="namaManualJenisJabatanFungsional" name="namaManualJenisJabatanFungsional" class="standartInputWidth" style="display: none;">
							</td>
							<td class="standartTdWidth">Tgl. SK Mulai</td>
							<td>
								<div id="dateTanggalSKMulaiJabFungsional" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input style="width:82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalSKMulaiJabFungsional" name="tanggalSKMulaiJabFungsional" data-placement="bottom" required disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td class="standartTdWidth">Dokumen SK</td>
							<td>
								<input class="standartInputWidth" type="file" id="fileDokumenJabfung" name="fileDokumenJabfung">
							</td>

						</tr>
						<tr>
							<td  class="standartTdWidth">Keterangan Jabatan</td>
							<td>
								<?php dropdownKeteranganJabatan('id="selectKeteranganJabatanJabFungsional" style="width:160px;" name="keteranganJabatanJabFungsional" required disabled', FALSE); ?>
							</td>
							<td class="standartTdWidth">Tgl. SK Selesai</td>
							<td>
								<div id="dateTanggalSKSelesaiJabFungsional" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input style="width:82%;" class="input-small date-masked" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalSKSelesaiJabFungsional" name="tanggalSKSelesaiJabFungsional" data-placement="bottom" disabled>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td class="standartTdWidth">Status Aktif</td>
							<td>
								<label class="inline">
									<input type="radio" id="radStatusAktifYaJabFungsional" name="statusAktifJabFungsional" value="1" disabled=""> Ya
								</label>
								<label class="inline">
									<input type="radio" id="radStatusAktifTidakJabFungsional" name="statusAktifJabFungsional" value="0" checked="" disabled=""> Tidak
								</label>
							</td>
							
						</tr>
						<tr>
							<td class="standartTdWidth">Unit</td>
							<td>
								<div id="unitJabFungsionalContainer" style="width: 160px;">
									<input type="hidden" id="selectUnitJabFungsional" name="unitJabFungsional" style="width: 160px;">
								</div>
								<input type="text" id="namaManualSatkerJabatanFungsional" name="namaManualSatkerJabatanFungsional" class="standartInputWidth" style="display: none;">
							</td>

							<td class="standartTdWidth">Pelaksana Tugas</td>
							<td>
								<input type="radio" name="isPltJabFungsional" value="0" id="inputIsPltJabFungsionalDefinitif" checked/><label for="inputIsPltJabFungsionalDefinitif" style="margin-right: 10px;">Definitif</label>
								<input type="radio" name="isPltJabFungsional" value="1" id="inputIsPltJabFungsionalPLT"/><label for="inputIsPltJabFungsionalPLT">PLT</label>
								<input type="radio" name="isPltJabFungsional" value="2" id="inputIsPltJabFungsionalPLH" /><label for="inputIsPltJabFungsionalPLH">PLH</label>
							</td>

							<td class="standartTdWidth"></td>
							<td>
							</td>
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
				<h4 style="padding-top: 5px;">SPESIALISASI DOKTER</h4>
				<hr>
				<form id="frmDokterSpesialis">
					<table>
						<input type="hidden" id="hiddenAksiDokterSpesialis" name="hiddenAksiDokterSpesialis" value="create">
						<input type="hidden" id="hiddenIdTransDokterSpesialis" name="hiddenIdTransDokterSpesialis" value="">
						<input type="hidden" id="hiddenIdUserVerif" name="hiddenIdUserVerif" value="">
						<input type="hidden" id="spesialisasiDokterSpesialisHidden" name="spesialisasiDokterSpesialisHidden" value="">
						<tr>
							<td class="standartTdWidth">No. SK</td>
							<td>
								<input type="text" class="standartInputWidth" id="inputNoSkDokterSpesialis" name="noSkDokterSpesialis" required disabled>
							</td>
							<td class="standartTdWidth">Tgl. Ditetapkan SK</td>
							<td>
								<div id="dateTanggalDitetapkanDokterSpesialis" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input style="width: 82%;" class="input-small" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanDokterSpesialis" name="tanggalDitetapkanDokterSpesialis" data-placement="bottom" readonly>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td class="standartTdWidth">Spesialisasi</td>
							<td>
								<?php dropdownAllJenisDokterSpesialis('id="selectSpesialisasiDokterSpesialis" style="width:160px;" name="spesialisasiDokterSpesialis" required disabled'); ?>
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">Spesialiasi Utama</td>
							<td>
								<label class="radio inline">
									<input type="radio" id="radSpesialisasiUtamaYaDokterSpesialis" name="spesialisasiUtamaDokterSpesialis" value="1" disabled> Ya
								</label>
								<label class="radio inline">
									<input type="radio" id="radSpesialisasiUtamaTidakDokterSpesialis" name="spesialisasiUtamaDokterSpesialis" value="0" checked disabled> Tidak
								</label>
							</td>
							<td class="standartTdWidth">Tanggal Mulai Berlaku</td>
							<td>
								<div id="dateTanggalAwalDokterSpesialis" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input style="width: 82%;" class="input-small" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalAwalDokterSpesialis" name="tanggalAwalDokterSpesialis" data-placement="bottom" readonly>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>                                                 
							</td>
							<td class="standartTdWidth">Tgl. Verif</td>
							<td>
								<div id="dateTanggalVerifDokterSpesialis" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input style="width:82%;" class="input-small"value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalVerifDokterSpesialis" name="tanggalVerifDokterSpesialis" data-placement="bottom" readonly>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">SMF</td>
							<td>
								<?php dropdownAllSmf('id="selectSmfDokterSpesialis" style="width:160px;" name="smfDokterSpesialis" required disabled'); ?>
							</td>
							<td class="standartTdWidth">Sudah Terverifikasi?</td>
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
			<div class="tab-pane" id="skKenaikanPangkat">
				<h4 style="padding-top: 5px;">Kenaikan Pangkat Pegawai</h4>
				<hr>
				<form id="frmGolonganPegawai">
					<table>
						<input type="hidden" id="hiddenAksiGolonganPegawai" name="hiddenAksiGolonganPegawai" value="create">
						<input type="hidden" id="hiddenIdTransGolonganPegawai" name="hiddenIdTransGolonganPegawai" value="">
						<input type="hidden" id="hiddenJabatanTextSKKenaikanPangkat" name="hiddenJabatanTextSKKenaikanPangkat" value="">
						<tr>
							<td class="standartTdWidth">Status</td>
							<td>
								<input type="hidden" id="inputStatusPegawaiKodeSKKenaikanPangkat" name="inputStatusPegawaiKodeSKKenaikanPangkat">
								<input type="text" id="inputStatusPegawaiTextSKKenaikanPangkat" name="inputStatusPegawaiTextSKKenaikanPangkat" class="input-small standartInputWidth" disabled></td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
						</tr>
						<tr>
							<td class="standartTdWidth">TMT</td>
							<td>
								<div id="dateTanggalDitetapkanGolonganPegawai" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input class="input-small date-masked inputWidthAddOn" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanGolonganPegawai" name="tanggalDitetapkanGolonganPegawai" data-placement="bottom" disabled required>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td class="standartTdWidth">Golongan / Setara Gol.</td>
							<td>
								<select id="selectGolonganPegawai" name="golonganPegawai" class="inputWidthDropDown" required disabled>
									
								</select>
								<?php //dropdownGolonganPegawaiByLevel('id="selectGolonganPegawai" name="golonganPegawai" class="inputWidthDropDown" required disabled', TRUE, array('level' => array('1'))); ?>
							</td>
							<td class="standartTdWidth">Tgl Ditetapkan SK</td>
							<td>
								<div id="dateTanggalDitetapkanSKKenaikanPangkat" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input class="input-small date-masked inputWidthAddOn" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="inputTanggalDitetapkanSKKenaikanPangkat" name="tanggalDitetapkanSKKenaikanPangkat" data-placement="bottom" disabled required>
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">Masa Jabatan / Kerja</td>
							<td>
								<div class="input-append">
							      <input name="tahunMJSKKenaikanPangkat" id="tahunMJSKKenaikanPangkat" class="input-small numeric-masked" type="text" style="width: 20px;" required disabled>
							      <span class="add-on" style="margin-top: 0px; margin-right: 5px;">Tahun</span>

							      <input name="bulanMJSKKenaikanPangkat" id="bulanMJSKKenaikanPangkat" class="input-small numeric-masked" type="text" style="width: 20px;" required disabled>
							      <span class="add-on" style="margin-top: 0px">Bulan</span>
							    </div>
								<!-- <input type="text" id="inputMasaJabatanGolonganPegawai" name="masaJabatanGolonganPegawai" class="input-small numeric-masked" maxlength="3" required disabled> -->
							</td>
							<td class="standartTdWidth">Status Aktif</td>
							<td>
								<label class="inline">
									<input type="radio" id="radStatusAktifYaGolonganPegawai" name="statusAktifGolonganPegawai" value="1" disabled> Ya
								</label>
								<label class="inline">
									<input type="radio" id="radStatusAktifTidakGolonganPegawai" name="statusAktifGolonganPegawai" value="0" checked disabled> Tidak
								</label>
							</td>
							<td class="standartTdWidth">Pejabat Penanda Tangan</td>
							<td>
								<label class="inline">
									<input type="radio" id="SKKenaikanPangkatJenisPejabatLuar" name="SKKenaikanPangkatJenisPejabat" value="luar" disabled> Luar RS
								</label>
								<label class="inline">
									<input type="radio" id="SKKenaikanPangkatJenisPejabatDalam" name="SKKenaikanPangkatJenisPejabat" value="dalam" checked disabled> Dalam RS
								</label><br />
								<span class="standartInputWidth">
									<input type="text" class="input-small" style="width: 160px;" name="pejabatPenandaTanganSKKenaikanPangkat" id="pejabatPenandaTanganSKKenaikanPangkat" disabled>
								</span>
							</td>
						</tr>
						<tr>
							<td class="standartTdWidth">No SK</td>
							<td>
								<input type="text" id="inputNoSKSKKenaikanPangkat" name="inputNoSKSKKenaikanPangkat" class="input-small standartInputWidth" required disabled>
							</td>

							<td class="standartTdWidth">Jenis File SK</td>
							<td>
								<?php
								dropdownJenisFileSKSDM('id="inputJenisFileSkSdmKenaikanPangkat" name="inputJenisFileSkSdmKenaikanPangkat" class="standartInputWidth" required disabled');
								?>
							</td>

							<td class="standartTdWidth"></td>
							<td></td>							
						</tr>
						<tr>
							<td class="standartTdWidth">Gaji</td>
							<td>
								<input type="text" id="inputSKKenaikanPangkatGaji" name="inputSKKenaikanPangkatGaji" class="input-small standartInputWidth currency-masked" required disabled>
							</td>

							<td class="standartTdWidth">File SK</td>
							<td><input type="file" name="fileSKKenaikanPangkat"></td>


							<td class="standartTdWidth">File Nota BKN</td>
							<td><input type="file" name="fileNotaBkn"></td>						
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
				<div class="row-fluid wrapper-judul" style="margin-top: 295px;">
				</div>
				<div style="margin-top: 0px;">
					<span><b>Keterangan: </b></span>
					<span class="label" style="background-color: #0fe09a;">Aktif</span>
					<span class="label"  style="background-color: #e3b7eb;">Tidak Aktif</span>
				</div>
			</div>
			<div class="tab-pane" id="masaAktifSipDokter">
				<h4 style="padding-top: 5px;">MASA BERLAKU SIP DAN SIK</h4>
				<hr>
				<form id="frmFilterMasaAktifSipDokter">
					<table>
						<tr>
							<td style="padding-right: 5px;">Pilihan Ijin</td>
							<td colspan="2">
								<label class="inline">
									<input type="radio" id="pilihanDokterIjinSSK" name="pilihanIjinSSK" value="dokter" checked> Dokter
								</label>
								<label class="inline">
									<input type="radio" id="pilihanPerawatIjinSSK" name="pilihanIjinSSK" value="perawat"> Perawat
								</label>
								<label class="inline">
									<input type="radio" id="pilihanNakesLainIjinSSK" name="pilihanIjinSSK" value="nakes_lain"> Nakes Lain
								</label>
							</td>
						</tr>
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
					<h4 class="judul judulSSK">Daftar SIP Yang Akan Habis Masa Berlaku</h4>
				</div>
				<div class="" style="margin-left: 0px; margin-bottom: 20px;">
					<div id="htContentMasaAktifSipDokter"></div>
				</div>
				<div class="row-fluid">
					<span class="label label-info">Keterangan: Klik 2x untuk menambah transaksi SIP baru</span>
				</div>
			</div>
			<div class="tab-pane" id="targetSkor">
				<h4 style="padding-top: 5px;">DATA TARGET SKOR</h4>
				<hr>
				<form id="frmTargetSkor">
					<table>
						<input type="hidden" id="hiddenIdTransTargetSkor" name="hiddenIdTransTargetSkor" value="">
						<tr>
							<td  class="standartTdWidth">
								Skor Usulan
							</td>
							<td>
								<input type="text" name="skorUsulanTargetSkor" id="skorUsulanTargetSkor" class="input standartInputWidth" value="" required="" disabled/>
							</td>
							<td  class="standartTdWidth">
								Tgl Awal Berlaku
							</td>
							<td>
								<div id="datePickerTanggalAwal" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input style="width: 82%;" class="input-small" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglAwalBerlakuTargetSkor" name="tglAwalBerlakuTargetSkor" data-placement="bottom" readonly required="">
									<span class="add-on" style="margin-top: 0px">
										<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
									</span>
								</div>
							</td>
							<td  class="standartTdWidth">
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
							<td  class="standartTdWidth">
								Skor Disetujui
							</td>
							<td>
								<input type="text" name="skorDisetujuiTargetSkor" id="skorDisetujuiTargetSkor" class="input standartInputWidth" value="" required="" disabled/>
							</td>
							<td class="standartTdWidth">
								Tgl Akhir Berlaku
							</td>
							<td>
								<div id="datePickerTanggalAkhir" class="input-append date standartInputWidth" style="margin-top: 0px">
									<input style="width: 82%;" class="input-small" value="" data-autoclose="true" data-format="dd-mm-yyyy" type="text" id="tglAkhirBerlakuTargetSkor" name="tglAkhirBerlakuTargetSkor" data-placement="bottom" readonly required="">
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
				<hr>
				<?php
				// load view form sk spk dokter
				// $data['tabSkSpkDokter']= $tabSkSpkDokter
				if(isset($tabSkSpkDokter)){
					$this->load->view('sdm/view_frm_sk_spk_dokter', $data['tabSkSpkDokter'] = $tabSkSpkDokter);
				}
				else{
					$this->load->view('sdm/view_frm_sk_spk_dokter');
				}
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
				<hr>
				<?php
				// load view form sk spk dokter
				//, $data['tabJabStruktural']= $tabJabStruktural
				if(isset($tabJabStruktural)){
					$this->load->view('sdm/view_frm_jab_struktural', $data['tabJabStruktural'] = $tabJabStruktural);
				}
				else{
					$this->load->view('sdm/view_frm_jab_struktural');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Jabatan Struktural</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentJabatanStruktural"></div>
				</div>
			</div>
			<div class="tab-pane" id="strPegawai">
				<h4 style="padding-top: 5px;">STR Pegawai</h4>
				<?php
				// load view form sk spk dokter
				//, $data['tabStrPegawai']= $tabStrPegawai
				if(isset($tabStrPegawai)){
					$this->load->view('sdm/view_frm_str_pegawai', $data['tabStrPegawai'] = $tabStrPegawai);
				}
				else{
					$this->load->view('sdm/view_frm_str_pegawai');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">HISTORI STR PEGAWAI</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentStrPegawai"></div>
				</div>
			</div>
			<div class="tab-pane" id="uploadDokumen">
				<h4 style="padding-top: 5px;">UPLOAD DOKUMEN</h4>
				<hr />
				<?php
				// load view form sk spk dokter
				if(isset($tabUploadDokumen)){
					$this->load->view('sdm/view_frm_upload_dokumen', $data['tabUploadDokumen'] = $tabUploadDokumen);
				}
				else{
					$this->load->view('sdm/view_frm_upload_dokumen');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">HISTORI UPLOAD DOKUMEN</h4>
					<div style="float: right; padding-right: 5px; display:block;margin-top: 6px;">
						<span style="background-color: #ffffff; color: #000000; padding: 5px;"><i class="fa fa-search fa-lg"></i></span>
						<?php dropdownJenisFileUploadDokumen('id="selectJenisFileUploadDokumenSearch" name="JenisFileUploadDokumenSearch" style="width: 160px;"', TRUE, 'Semua Jenis File') ?>
					</div>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div style="height:500px; overflow-x: scroll; overflow-y: scroll;" id="htContentUploadDokumen"></div>
				</div>
			</div>
			<div class="tab-pane" id="dataPenghargaan">
				<h4 style="padding-top: 5px;">DATA PENGHARGAAN</h4>
				<?php
				// load view form sk spk dokter
				//, $data['tabDataPenghargaan']= $tabDataPenghargaan
				if(isset($tabDataPenghargaan)){
					$this->load->view('sdm/view_frm_data_penghargaan', $data['tabDataPenghargaan'] = $tabDataPenghargaan);
				}
				else{
					$this->load->view('sdm/view_frm_data_penghargaan');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">HISTORI DATA PENGHARGAAN</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div style="height:500px; overflow-x: scroll; overflow-y: scroll;" id="htContentPenghargaanPegawai"></div>
				</div>
			</div>
			<div class="tab-pane" id="masaAktifStr">
				<?php $this->load->view('sdm/view_info_masa_aktif_str'); ?>
			</div>
			<div class="tab-pane" id="penilaianKinerja">
				<h4 style="padding-top: 5px;">PENILAIAN KINERJA PEGAWAI</h4>
				<hr />
				<?php
				if(isset($tabPenilaianKinerja)){
					$this->load->view('sdm/view_frm_penilaian_kinerja_pegawai', $data['tabPenilaianKinerja'] = $tabPenilaianKinerja);
				}
				else{
					$this->load->view('sdm/view_frm_penilaian_kinerja_pegawai');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Penilaian Kinerja</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentPenilaianKinerja"></div>
				</div>
			</div>
			<!-- Transaksi Perubahan Status Pegawai -->
			<div class="tab-pane" id="perubahanStatusPegawai">
				<h4 style="padding-top: 5px;">PERUBAHAN STATUS PEGAWAI</h4>
				<hr />
				<?php
				if(isset($tabPerubahanStatusPegawai)){
					$this->load->view('sdm/view_frm_perubahan_status_pegawai', $data['tabPerubahanStatusPegawai'] = $tabPerubahanStatusPegawai);
				}
				else{
					$this->load->view('sdm/view_frm_perubahan_status_pegawai');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Perubahan Status Pegawai</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentPerubahanStatusPegawai"></div>
				</div>
			</div>
			<!-- EndTransaksi Perubahan Status Pegawai -->
			<div class="tab-pane" id="dataPelatihan">
				<h4 style="padding-top: 5px;">DATA PELATIHAN</h4>
				<hr />
				<?php
				// load view form sk spk dokter
				$data['linkDataPelatihan'] = 'dataPelatihan';
				if(isset($tabDataPelatihan)){
					$data['tabDataPelatihan'] = $tabDataPelatihan;
					$this->load->view('sdm/view_frm_data_pelatihan_pegawai', $data);
				}
				else{
					$this->load->view('sdm/view_frm_data_pelatihan_pegawai', $data);
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Data Pelatihan Pegawai</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentPelatihanPegawai"></div>
				</div>
			</div>
			<div class="tab-pane" id="pembinaanPegawai">
				<h4 style="padding-top: 5px;">PEMBINAAN PEGAWAI</h4>
				<hr />
				<?php
				// load view form sk spk dokter
				if(isset($tabPembinaanPegawai)){
					$this->load->view('sdm/view_frm_pembinaan_pegawai', $data['tabPembinaanPegawai'] = $tabPembinaanPegawai);
				}
				else{
					$this->load->view('sdm/view_frm_pembinaan_pegawai');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Pembinaan Pegawai</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentPembinaanPegawai"></div>
				</div>
				<div class="row-fluid wrapper-judul" style="margin-top: 202px;">
					<h4 class="judul">Evaluasi Pembinaan Pegawai<span id="keteranganTitleEvaluasiPembinaanPegawai"></span></h4></span><span><button type="button" id="btnTambahEvaluasiPembinaanPegawai" class="btn btn-primary">Tambah Evaluasi</button></span>
				</div>
				<div class="span12 wrapperEvaluasiPembinaanPegawai" style="margin-bottom: 5px; margin-left: 0px; height: 132px; overflow-y:scroll;">
				<table class="table table-bordered" id="tblEvaluasiPembinaanPegawai">
				  <thead>
				    <tr>
				      <th>Evaluasi Ke-</th>
				      <th>Tgl</th>
				      <th>Status Evaluasi</th>
				      <th>Hasil Evaluasi</th>
				      <th>Pelaksana</th>
				      <th>Pembatalan</th>
				    </tr>
				  </thead>
				  <tbody>
				    <tr>
				      <td colspan="6"></td>
				      <!-- <td></td>
				      <td></td>
				      <td></td>
				      <td></td> -->
				    </tr>
				  </tbody>
				</table>
				</div>

				<div style="margin-top: 12px;">
					<span><b>Keterangan: </b></span>
					<span class="label" style="background-color: #0fe09a;">Aktif</span>
					<span class="label"  style="background-color: #e3b7eb;">Dibatalkan</span>
					<span><b>**Klik tombol evaluasi untuk memunculkan histori evaluasi.</b></span>
				</div>
			</div>
			<div class="tab-pane" id="KGB">
				<h4 style="padding-top: 5px;">SK KGB</h4>
				<hr />
				<?php
				// load view form sk spk dokter
				if(isset($tabKGB)){
					$this->load->view('sdm/view_frm_kgb', $data['tabKGB'] = $tabRiwayatPendidikan);
				}
				else{
					$this->load->view('sdm/view_frm_kgb');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Riwayat Kenaikan Gaji Berkala</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentKGB"></div>
				</div>
			</div>
			<div class="tab-pane" id="dataPAK">
				<h4 style="padding-top: 5px;">DATA PENILAIAN ANGKA KREDIT</h4>
				<hr />
				<?php
				// load view form sk spk dokter
				if(isset($tabPAK)){
					$this->load->view('sdm/view_pak', $data['tabPAK'] = $tabPAK);
				}
				else{
					$this->load->view('sdm/view_pak');
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Riwayat Penilaian Angka Kredit</h4>
				</div>
				<div class="span12 wrapperEvaluasiPembinaanPegawai" style="margin-bottom: 0px; margin-left: 0px; overflow-y:scroll;">
					<div id="htContentPAK"></div>
				</div>
				<div style="margin-top: 12px;">
					<span><b>Keterangan: </b></span>
					<span class="label"  style="background-color: #ef0f0f;">Dibatalkan</span>
				</div>
			</div>
			<div class="tab-pane" id="hasilPemeriksaanPegawai">
				<h4 style="padding-top: 5px;">HASIL PEMERIKSAAN PEGAWAI</h4>
				<hr>
				<?php
				if(isset($tabHasilPemeriksaanPegawai)){
					$this->load->view('sdm/view_frm_hasil_pemeriksaan_pegawai', $data['tabHasilPemeriksaanPegawai'] = $tabHasilPemeriksaanPegawai);
				}
				else{
					$this->load->view('sdm/view_frm_hasil_pemeriksaan_pegawai');
				}
				?>
			</div>
			<div class="tab-pane" id="skPenugasanDalamRs">
				<h4 style="padding-top: 5px;">SK PENUGASAN DALAM RS</h4>
				<hr>
				<?php
				$this->load->view('sdm/view_frm_sk_penugasan_dalam_rs');
				?>
			</div>
			<div class="tab-pane" id="penilaianAkhlakPegawai">
				<h4 style="padding-top: 5px;">Penilaian Akhlak Pegawai</h4>
				<hr />
				<?php
				$data['linkPenilaianAkhlakPegawai'] = 'penilaianAkhlakPegawai';
				if(isset($tabPenilaianAkhlakPegawai)){
					$data['tabPenilaianAkhlakPegawai'] = $tabPenilaianAkhlakPegawai;
					$this->load->view('sdm/view_frm_penilaian_akhlak_pegawai', $data);
				}
				else{
					$this->load->view('sdm/view_frm_penilaian_akhlak_pegawai', $data);
				}
				?>
				<div class="row-fluid wrapper-judul">
					<h4 class="judul">Histori Data Penilaian Akhlak Pegawai</h4>
				</div>
				<div class="span12" style="margin-left: 0px;">
					<div id="htContentPenilaianAkhlakPegawai"></div>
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
<div id="mdlCariDataPegawai" class="modal ide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlCariDataPegawaiLabel" aria-hidden="true"  data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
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

<!-- MODAL NOTIF DATA DOUBLE / BERIRISAN PEGAWAI -->
<div id="mdlNotifDoubleBeririsan" class="modal ide fade modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlNotifDoubleBeririsanLabel" aria-hidden="true"  data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">X</button>
		<h3 id="mdlNotifDoubleBeririsanLabel">Ditemukan data yang duplikat atau beririsan</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid well">
			<div class="alert alert-info">
			  <button type="button" class="close" data-dismiss="alert">&times;</button>
			  <i class="icon-info-sign icon-white"></i><strong> Klik pegawai untuk melihat detail.</strong>
			</div>
			<div id="wNotifDoubleSPKSPKK" style="display: none;">
				<div class="row-fluid wrapper-judul-black">
	                <div style="width: 20%; float: left">
	                    <h4 class="judul">SPK / SPKK</h4>
	                </div>
	            </div>
				<table class="tblNotifDoubleBeririsan table table-bordered">
					<thead>
					<tr>
						<th>No</th>
						<th>Nama</th>
						<th>Nip</th>
					</tr>
					</thead>
					<tbody id="tbNotifDoubleBeririsanSPKSPKK">
						
					</tbody>
				</table>
			</div>
			<div id="wNotifDoubleKenaikanPangkat" style="display: none;">
				<div class="row-fluid wrapper-judul-black">
	                <div style="width: 20%; float: left">
	                    <h4 class="judul">KENAIKAN PANGKAT</h4>
	                </div>
	            </div>
				<table class="tblNotifDoubleBeririsan table table-bordered">
					<thead>
					<tr>
						<th>No</th>
						<th>Nama</th>
						<th>Nip</th>
					</tr>
					</thead>
					<tbody id="tbNotifDoubleBeririsanKenaikanPangkat">
						
					</tbody>
				</table>
			</div>
			<div id="wNotifDoubleSipSik" style="display: none;">
				<div class="row-fluid wrapper-judul-black">
	                <div style="width: 20%; float: left">
	                    <h4 class="judul">SIP / SIK</h4>
	                </div>
	            </div>
				<table class="tblNotifDoubleBeririsan table table-bordered">
					<thead>
					<tr>
						<th>No</th>
						<th>Nama</th>
						<th>Nip</th>
					</tr>
					</thead>
					<tbody id="tbNotifDoubleBeririsanSipSik">
						
					</tbody>
				</table>
			</div>
			<div id="wNotifDoubleStr" style="display: none;">
				<div class="row-fluid wrapper-judul-black">
	                <div style="width: 20%; float: left">
	                    <h4 class="judul">STR</h4>
	                </div>
	            </div>
				<table class="tblNotifDoubleBeririsan table table-bordered">
					<thead>
					<tr>
						<th>No</th>
						<th>Nama</th>
						<th>Nip</th>
					</tr>
					</thead>
					<tbody id="tbNotifDoubleBeririsanStr">
						
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div> 

<!-- MODAL mdlPreviewUploadDokumen -->
<div id="mdlPreviewUploadDokumen" class="modal hide fade init-top modal-extra-width" tabindex="-1" role="dialog" aria-labelledby="mdlPreviewUploadDokumenLabel" aria-hidden="true" data-keyboard="false">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
		<h3 id="mdlPreviewUploadDokumenLabel">Preview Dokumen</h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<div class="span12">
				<span><img src="" class="img-responsive" alt="Responsive image"></span>
			</div>
		</div>

	</div>
	<div class="modal-footer">
		<button class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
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
	loginAsSdmAdmin = '<?php echo $loginAsSdmAdmin; ?>',
	loginAsSuperAdmin = '<?php echo $loginAsSuperAdmin; ?>';

	var setDataPegawai;
	var setDropdownPendidikanPegawai

	var status_pegawai_global;
	var status_pegawai_kode_global;

	// var $htContentPilihKewenanganKetenagakerjaan = $('#htContentPilihKewenanganKetenagakerjaan');
	// var $htInstancePilihKewenanganKetenagakerjaan;
	
	//make initfrom and htinstance load globally		
	var initFormRiwayatPendidikan;
	var initFormKetenagakerjaan;
	var initFormPenugasan;
	var initFormJabFungsional;
	var initFormGolonganPegawai;
	var initFormJabatanStruktural;
	var initFormCorpGrade;
	var initFormStrPegawai;
	var initFormSipDokter;
	var initFormDokterSpesialis;
	var initFormSpkDokter;
	var initFormTargetSkor;
	var initFormDataKeluargaPegawai;
	var initFormPenghargaanPegawai;
	var initFormUploadDokumen;
	var initFormKredensialPegawai;
	var initFormPenilaianKinerjaPegawai;
	var initFormPelatihanPegawai;
	var initFormStatusPegawai;
	var initFormPembinaanPegawai;
	var initFormKGB;
	var initFormPAK;



	var	$htInstanceRiwayatPendidikan;
	//var	$htInstanceKetenagakerjaan;
	var	$htInstance = null;
	$htContent = $('#htContent');
	var	$htInstanceJabFungsional;
	var $htInstanceJabatanStruktural
	var	$htInstanceGolonganPegawai;
	var	$htInstanceCorpGrade;
	var	$htInstanceStrPegawai;
	var	$htInstanceUploadDokumen;
	var	$htInstancePenghargaanPegawai;

	var $htInstanceDataKeluargaPegawai = null;
	$htContentDataKeluargaPegawai = $('#htContentDataKeluargaPegawai');

	var $htInstanceKetenagakerjaan = null;
	$htContentKetenagakerjaan = $('#htContentKetenagakerjaan');

	var	$htInstancePenghargaanPegawai;

	var	$htInstanceKredensialPegawai;

	var	$htInstancePenilaianKinerja;
	var $htInstancePelatihanPegawai;

	var	$htInstancePerubahanStatusPegawai;

	var $htInstancePembinaanPegawai;

	var $htInstanceKGB;

	var $htInstancePAK;

	var _mMasaAktifStr = null;

	var ajaxHistoryUploadDokumen;
	var arrJenisTenagaKerjaDokter = ['03', '04', '23', '32', '02', '01'];
	var arrEnabledLevelByTipeTK = ['3', '4'];

	var loadTabsWhenShown = function (id) {
		// console.log(id);
 		if ($(this).prop('id') == 'tabDataIndukPegawai') {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxLoadDataPegawaiByKodePegawai(kodePegawai);
		}
 		else if ($(this).prop('id') == 'tabSkPenugasan') {
 			initFormPenugasan();
			$htInstance.render();
			<?php
				if(isset($tabSkPenugasan)){
					if(!$tabSkPenugasan){
			?>
					$('#btnTambah').prop('disabled', true);
					$('#btnUbah').prop('disabled', true);
					$('#btnSimpan').prop('disabled', true);
					$('#btnBatal').prop('disabled', true);
			<?php
					}
				}
			?>
		} else if ($(this).prop('id') == 'tabSkKetenagakerjaan') {
			initFormKetenagakerjaan();
			$htInstanceKetenagakerjaan.render();
			<?php
				if(isset($tabSkKetenagakerjaan)){
					if(!$tabSkKetenagakerjaan){
			?>
					$('#btnTambahKetenagakerjaan').prop('disabled', true);
					$('#btnUbahKetenagakerjaan').prop('disabled', true);
					$('#btnSimpanKetenagakerjaan').prop('disabled', true);
					$('#btnBatalKetenagakerjaan').prop('disabled', true);
			<?php
					}
				}
			?>
		} else if ($(this).prop('id') == 'tabSkSipDokter') {
			initFormSipDokter();
			$htInstanceSipDokter.render();
			<?php
				if(isset($tabSkSipDokter)){
					if(!$tabSkSipDokter){
			?>
					$('#btnTambahSipDokter').prop('disabled', true);
					$('#btnUbahSipDokter').prop('disabled', true);
					$('#btnSimpanSipDokter').prop('disabled', true);
					$('#btnBatalSipDokter').prop('disabled', true);
			<?php
					}
				}
			?>
		} else if ($(this).prop('id') == 'tabSkCorpGrade') {
			initFormCorpGrade();
			$htInstanceCorpGrade.render();
			<?php
				
				if(isset($tabSkCorpGrade)){
					if(!$tabSkCorpGrade){
			?>
					$('#btnTambahCorpGrade').prop('disabled', true);
					$('#btnUbahCorpGrade').prop('disabled', true);
					$('#btnSimpanCorpGrade').prop('disabled', true);
					$('#btnBatalCorpGrade').prop('disabled', true);
			<?php
					}
				}
			?>
		} else if ($(this).prop('id') == 'tabSkJabFungsional') {
			initFormJabFungsional();
			$htInstanceJabFungsional.render();
			<?php
				if(isset($tabSkJabFungsional)){
					if(!$tabSkJabFungsional){
			?>
					$('#btnTambahJabFungsional').prop('disabled', true);
					$('#btnUbahJabFungsional').prop('disabled', true);
					$('#btnSimpanJabFungsional').prop('disabled', true);
					$('#btnBatalJabFungsional').prop('disabled', true);
			<?php
					}
				}
			?>
		} else if ($(this).prop('id') == 'tabSkDokterSpesialis') {
			initFormDokterSpesialis();
			$htInstanceDokterSpesialis.render();
			<?php
				
				if(isset($tabSkDokterSpesialis)){
					if(!$tabSkDokterSpesialis){
			?>
					$('#btnTambahDokterSpesialis').prop('disabled', true);
					$('#btnUbahDokterSpesialis').prop('disabled', true);
					$('#btnSimpanDokterSpesialis').prop('disabled', true);
					$('#btnBatalDokterSpesialis').prop('disabled', true);
			<?php
					}
				}
			?>
		} else if ($(this).prop('id') == 'tabSkKenaikanPangkat') {
			initFormGolonganPegawai();

			$htInstanceGolonganPegawai.render();
			<?php
				
				if(isset($tabSkKenaikanPangkat)){
					if(!$tabSkKenaikanPangkat){
			?>
					$('#btnTambahGolonganPegawai').prop('disabled', true);
					$('#btnUbahGolonganPegawai').prop('disabled', true);
					$('#btnSimpanGolonganPegawai').prop('disabled', true);
					$('#btnBatalGolonganPegawai').prop('disabled', true);
			<?php
					}
				}
			?>
		} else if ($(this).prop('id') == 'tabMasaAktifSipDokter') {
			$htInstanceMasaAktifSipDokter.render();
			$('a#tabMasaAktifSipDokter').removeClass('blinkTab label-warning');
			sndNotifMasaAktifSipDokter.pause();
		} else if ($(this).prop('id') == 'tabTargetSkor') {
			initFormTargetSkor();
			$htInstanceTargetSkor.render();
			<?php
				if(isset($tabTargetSkor)){
					if(!$tabTargetSkor){
			?>
					$('#btnTambahTargetSkor').prop('disabled', true);
					$('#btnUbahTargetSkor').prop('disabled', true);
					$('#btnSimpanTargetSkor').prop('disabled', true);
					$('#btnBatalTargetSkor').prop('disabled', true);
			<?php
					}
				}
			?>
		} else if ($(this).prop('id') == 'tabSkSpkDokter') {
			initFormSpkDokter();
			$htInstanceSpkDokter.render();
			<?php
				if(isset($tabSkSpkDokter)){
					if(!$tabSkSpkDokter){
			?>
					$('#btnTambahSpkDokter').prop('disabled', true);
					$('#btnUbahSpkDokter').prop('disabled', true);
					$('#btnSimpanSpkDokter').prop('disabled', true);
					$('#btnBatalSpkDokter').prop('disabled', true);
			<?php
					}
				}
			?>
		} else if ($(this).prop('id') == 'tabJabStruktural') {
			initFormJabatanStruktural();
			$htInstanceJabatanStruktural.render();
			<?php
				if(isset($tabJabStruktural)){
					if(!$tabJabStruktural){
			?>
					$('#btnTambahJabatanStruktural').prop('disabled', true);
					$('#btnUbahJabatanStruktural').prop('disabled', true);
					$('#btnSimpanJabatanStruktural').prop('disabled', true);
					$('#btnBatalJabatanStruktural').prop('disabled', true);
			<?php
					}
				}
			?>
		}
		else if ($(this).prop('id') == 'tabRiwayatPendidikan') {
			initFormRiwayatPendidikan();
			$htInstanceRiwayatPendidikan.render();
			<?php
				if(isset($tabRiwayatPendidikan)){
					if(!$tabRiwayatPendidikan){
			?>
					$('#btnTambahRiwayatPendidikan').prop('disabled', true);
					$('#btnUbahRiwayatPendidikan').prop('disabled', true);
					$('#btnSimpanRiwayatPendidikan').prop('disabled', true);
					$('#btnBatalRiwayatPendidikan').prop('disabled', true);
			<?php
					}
				}
			?>
		}
		else if ($(this).prop('id') == 'tabStrPegawai') {
			initFormStrPegawai();
			$htInstanceStrPegawai.render();
			<?php
				if(isset($tabStrPegawai)){
					if(!$tabStrPegawai){
			?>
					$('#btnTambahStrPegawai').prop('disabled', true);
					$('#btnUbahStrPegawai').prop('disabled', true);
					$('#btnSimpanStrPegawai').prop('disabled', true);
					$('#btnBatalStrPegawai').prop('disabled', true);
			<?php
					}
				}
			?>
		}
		else if ($(this).prop('id') == 'tabDataKeluargaPegawai') {
			initFormDataKeluargaPegawai();
			$htInstanceDataKeluargaPegawai.render();
			<?php
				if(isset($tabDataKeluargaPegawai)){
					if(!$tabDataKeluargaPegawai){
			?>
					$('#btnTambahDakepeg').prop('disabled', true);
					$('#btnUbahDakepeg').prop('disabled', true);
					$('#btnSimpanDakepeg').prop('disabled', true);
					$('#btnBatalDakepeg').prop('disabled', true);
			<?php
					}
				}
			?>
		}
		else if ($(this).prop('id') == 'tabUploadDokumen') {
			initFormUploadDokumen();
			$htInstanceUploadDokumen.render();
			var kodePegawai = $('#hiddenKodePegawai').val();
			// if(kodePegawai != '' && kodePegawai != undefined){
			// 	ajaxHistoryUploadDokumen(kodePegawai, function (response) {
			// 		$htInstanceUploadDokumen.render();
			// 		$htInstanceUploadDokumen.loadData(response.dataHistoryUploadDokumen);
			// 	});
			// }
			// else{
			// 	$htInstanceUploadDokumen.render();
			// }
			<?php
				if(isset($tabUploadDokumen)){
					if(!$tabUploadDokumen){
			?>
					$('#btnTambahUploadDokumen').prop('disabled', true);
					$('#btnUbahUploadDokumen').prop('disabled', true);
					$('#btnSimpanUploadDokumen').prop('disabled', true);
					$('#btnBatalUploadDokumen').prop('disabled', true);
			<?php
					}
				}
			?>		
		}
		else if ($(this).prop('id') == 'tabDataPenghargaan') {
			initFormPenghargaanPegawai();
			$htInstancePenghargaanPegawai.render();
			<?php
				if(isset($tabDataPenghargaan)){
					if(!$tabDataPenghargaan){

			?>
					$('#btnTambahPenghargaanPegawai').prop('disabled', true);
					$('#btnUbahPenghargaanPegawai').prop('disabled', true);
					$('#btnSimpanPenghargaanPegawai').prop('disabled', true);
					$('#btnBatalPenghargaanPegawai').prop('disabled', true);
			<?php
					}
				}
			?>
		}
		else if ($(this).prop('id') == 'tabKredensialPegawai') {
			initFormKredensialPegawai();
			$htInstanceKredensialPegawai.render();
			<?php
				if(isset($tabKredensialPegawai)){
					if(!$tabKredensialPegawai){

			?>
					$('#btnTambahKredensialPegawai').prop('disabled', true);
					$('#btnUbahKredensialPegawai').prop('disabled', true);
					$('#btnSimpanKredensialPegawai').prop('disabled', true);
					$('#btnBatalKredensialPegawai').prop('disabled', true);
			<?php
					}
				}
			?>
		}
		else if ($(this).prop('id') == 'tabPenilaianKinerja') {
			initFormPenilaianKinerjaPegawai();
			$htInstancePenilaianKinerja.render();
			<?php
				if(isset($tabPenilaianKinerja)){
					if(!$tabPenilaianKinerja){
			?>
					$('#btnTambahPenilaianKinerja').prop('disabled', true);
					$('#btnUbahPenilaianKinerja').prop('disabled', true);
					$('#btnSimpanPenilaianKinerja').prop('disabled', true);
					$('#btnBatalPenilaianKinerja').prop('disabled', true);
			<?php
					}
				}
			?>
		}
		else if ($(this).prop('id') == 'tabDataPelatihan') {
			initFormPelatihanPegawai();
			$htInstancePelatihanPegawai.render();
			<?php
				if(isset($tabDataPelatihan)){
					if(!$tabDataPelatihan){
			?>
					$('#btnTambahPelatihanPegawai').prop('disabled', true);
					$('#btnUbahPelatihanPegawai').prop('disabled', true);
					$('#btnSimpanPelatihanPegawai').prop('disabled', true);
					$('#btnBatalPelatihanPegawai').prop('disabled', true);
			<?php
					}
				}
			?>
		}
		//perubahan statuss pegawai
		else if ($(this).prop('id') == 'tabPerubahanStatusPegawai') {
			initFormStatusPegawai();
			$htInstancePerubahanStatusPegawai.render();
			<?php
				if(isset($tabPerubahanStatusPegawai)){
					if(!$tabPerubahanStatusPegawai){
			?>
					$('#btnTambahStatusPegawai').prop('disabled', true);
					$('#btnUbahStatusPegawai').prop('disabled', true);
					$('#btnSimpanStatusPegawai').prop('disabled', true);
					$('#btnBatalStatusPegawai').prop('disabled', true);
			<?php
					}
				}
			?>
		}
		else if ($(this).prop('id') == 'tabPembinaanPegawai') {
			initFormPembinaanPegawai();
			$htInstancePembinaanPegawai.render();
			<?php
				if(isset($tabPembinaanPegawai)){
					if(!$tabPembinaanPegawai){
			?>
					$('#btnTambahPembinaanPegawai').prop('disabled', true);
					$('#btnUbahPembinaanPegawai').prop('disabled', true);
					$('#btnSimpanPembinaanPegawai').prop('disabled', true);
					$('#btnBatalPembinaanPegawai').prop('disabled', true);
			<?php
					}
				}
			?>
		}
		else if ($(this).prop('id') == 'tabKGB') {
			initFormKGB();
			$htInstanceKGB.render();
			<?php
				if(isset($tabKGB)){
					if(!$tabKGB){
			?>
					$('#btnTambahKGB').prop('disabled', true);
					$('#btnUbahKGB').prop('disabled', true);
					$('#btnSimpanKGB').prop('disabled', true);
					$('#btnBatalKGB').prop('disabled', true);
			<?php
					}
				}
			?>
		}
		else if ($(this).prop('id') == 'tabPAK') {
			initFormPAK();
			$htInstancePAK.render();
			<?php
				if(isset($tabPAK)){
					if(!$tabPAK){
			?>
					$('#btnTambahPAK').prop('disabled', true);
					$('#btnUbahPAK').prop('disabled', true);
					$('#btnSimpanPAK').prop('disabled', true);
					$('#btnBatalPAK').prop('disabled', true);
			<?php
					}
				}
			?>
		}
		else if ($(this).prop('id') == 'tabMasaAktifStr') {
			_mMasaAktifStr.$htInstance.render();
		}
		else if ($(this).prop('id') == 'tabHasilPemeriksaanPegawai') {
			ajaxHistoryPemeriksaanPegawai($('#hiddenKodePegawai').val());
			ajaxHistoryPemeriksaanLuarPegawai($('#hiddenKodePegawai').val());
			ajaxHistoryPemeriksaanKesehatan($('#hiddenKodePegawai').val());
			ajaxHistoryDonorDarahPegawai($('#hiddenKodePegawai').val());
		}
		else if ($(this).prop('id') == 'tabSkPenugasanDalamRs') {
			ajaxHistoryPenugasanDalamRs($('#hiddenKodePegawai').val());
		}

		else if ($(this).prop('id') == 'tabPenilaianAkhlakPegawai') {
			initFormPenilaianAkhlakPegawai();
			$htInstancePenilaianAkhlakPegawai.render();
			<?php
				if(isset($tabPenilaianAkhlakPegawai)){
					if(!$tabPenilaianAkhlakPegawai){
			?>
					$('#btn_tambah_penilaian_akhlak_pegawai').prop('disabled', true);
					$('#btn_ubah_penilaian_akhlak_pegawai').prop('disabled', true);
					$('#btn_simpan_penilaian_akhlak_pegawai').prop('disabled', true);
					$('#btn_batal_penilaian_akhlak_pegawai').prop('disabled', true);
			<?php
					}
				}
			?>
		}
	};

	$(document).ready(function () {
		//$('#mdlNotifDoubleBeririsan').modal('show');	
		initNotifDoubleBeririsan();
		$('tbody#tbNotifDoubleBeririsanSPKSPKK').on( 'click', 'tr td', function (e) {
			var kode_pegawai_notif_beririsan = $(this).parents('tr').data('id');
			$.ajax({
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/cariDataPegawai'); ?>",
				type: 'post',
				dataType: 'json',
				data: {
					filter: 'kodePegawai',
					kodePegawai: kode_pegawai_notif_beririsan
				},
				success: function (response) {
					var simplifiedResponse = response['dataPegawai'][0];
					var params = {};
					var kodePegawai = simplifiedResponse.kodePegawai;

					//set variabel global for form that isset from start
					status_pegawai_global = simplifiedResponse.status_pegawai;
					status_pegawai_kode_global = simplifiedResponse.status_pegawai_kode;

					// set params property
					params.kodePegawai = kodePegawai;
					params.handkey = simplifiedResponse.handkey;
					params.status_pegawai = simplifiedResponse.status_pegawai;
					params.status_pegawai_kode = simplifiedResponse.status_pegawai_kode;
					params.nip = simplifiedResponse.nip;
					params.nama = simplifiedResponse.nama;
					params.jenisKelamin = simplifiedResponse.jenisKelamin;
					params.pangkat = simplifiedResponse.pangkat;
					params.golongan = simplifiedResponse.golongan;
					params.tempatLahir = simplifiedResponse.tempatLahir;
					params.tanggalLahir = simplifiedResponse.tanggalLahir;
					params.noHp = simplifiedResponse.noHp;
					params.noTelp = simplifiedResponse.noTelp;
					params.tipePegawai = simplifiedResponse.tipePegawai;
					params.jenisKetenagakerjaan = simplifiedResponse.jenisKetenagakerjaan;
					params.mstUnitKode = simplifiedResponse.mstUnitKode;
					params.mstUnitText = simplifiedResponse.mstUnitText;
					params.fromNotifDoubleBeririsan = 'spkSpkk';
					/*ketika pegawai dipilih, menu sebelah kiri akan dibuat sesuai hak akses (dokter / tidak)*/

					initDataPegawai(params);
				},
				error: function (jqXHR) {
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});

		$('tbody#tbNotifDoubleBeririsanKenaikanPangkat').on( 'click', 'tr td', function (e) {
			var kode_pegawai_notif_beririsan = $(this).parents('tr').data('id');
			$.ajax({
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/cariDataPegawai'); ?>",
				type: 'post',
				dataType: 'json',
				data: {
					filter: 'kodePegawai',
					kodePegawai: kode_pegawai_notif_beririsan
				},
				success: function (response) {
					var simplifiedResponse = response['dataPegawai'][0];
					var params = {};
					var kodePegawai = simplifiedResponse.kodePegawai;

					//set variabel global for form that isset from start
					status_pegawai_global = simplifiedResponse.status_pegawai;
					status_pegawai_kode_global = simplifiedResponse.status_pegawai_kode;

					// set params property
					params.kodePegawai = kodePegawai;
					params.handkey = simplifiedResponse.handkey;
					params.status_pegawai = simplifiedResponse.status_pegawai;
					params.status_pegawai_kode = simplifiedResponse.status_pegawai_kode;
					params.nip = simplifiedResponse.nip;
					params.nama = simplifiedResponse.nama;
					params.jenisKelamin = simplifiedResponse.jenisKelamin;
					params.pangkat = simplifiedResponse.pangkat;
					params.golongan = simplifiedResponse.golongan;
					params.tempatLahir = simplifiedResponse.tempatLahir;
					params.tanggalLahir = simplifiedResponse.tanggalLahir;
					params.noHp = simplifiedResponse.noHp;
					params.noTelp = simplifiedResponse.noTelp;
					params.tipePegawai = simplifiedResponse.tipePegawai;
					params.jenisKetenagakerjaan = simplifiedResponse.jenisKetenagakerjaan;
					params.mstUnitKode = simplifiedResponse.mstUnitKode;
					params.mstUnitText = simplifiedResponse.mstUnitText;
					params.fromNotifDoubleBeririsan = 'kenaikanPangkat';
					/*ketika pegawai dipilih, menu sebelah kiri akan dibuat sesuai hak akses (dokter / tidak)*/

					initDataPegawai(params);
				},
				error: function (jqXHR) {
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});

		$('tbody#tbNotifDoubleBeririsanSipSik').on( 'click', 'tr td', function (e) {
			var kode_pegawai_notif_beririsan = $(this).parents('tr').data('id');
			$.ajax({
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/cariDataPegawai'); ?>",
				type: 'post',
				dataType: 'json',
				data: {
					filter: 'kodePegawai',
					kodePegawai: kode_pegawai_notif_beririsan
				},
				success: function (response) {
					var simplifiedResponse = response['dataPegawai'][0];
					var params = {};
					var kodePegawai = simplifiedResponse.kodePegawai;

					//set variabel global for form that isset from start
					status_pegawai_global = simplifiedResponse.status_pegawai;
					status_pegawai_kode_global = simplifiedResponse.status_pegawai_kode;

					// set params property
					params.kodePegawai = kodePegawai;
					params.handkey = simplifiedResponse.handkey;
					params.status_pegawai = simplifiedResponse.status_pegawai;
					params.status_pegawai_kode = simplifiedResponse.status_pegawai_kode;
					params.nip = simplifiedResponse.nip;
					params.nama = simplifiedResponse.nama;
					params.jenisKelamin = simplifiedResponse.jenisKelamin;
					params.pangkat = simplifiedResponse.pangkat;
					params.golongan = simplifiedResponse.golongan;
					params.tempatLahir = simplifiedResponse.tempatLahir;
					params.tanggalLahir = simplifiedResponse.tanggalLahir;
					params.noHp = simplifiedResponse.noHp;
					params.noTelp = simplifiedResponse.noTelp;
					params.tipePegawai = simplifiedResponse.tipePegawai;
					params.jenisKetenagakerjaan = simplifiedResponse.jenisKetenagakerjaan;
					params.mstUnitKode = simplifiedResponse.mstUnitKode;
					params.mstUnitText = simplifiedResponse.mstUnitText;
					params.fromNotifDoubleBeririsan = 'sipSik';
					/*ketika pegawai dipilih, menu sebelah kiri akan dibuat sesuai hak akses (dokter / tidak)*/

					initDataPegawai(params);
				},
				error: function (jqXHR) {
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});

		$('tbody#tbNotifDoubleBeririsanStr').on( 'click', 'tr td', function (e) {
			var kode_pegawai_notif_beririsan = $(this).parents('tr').data('id');
			$.ajax({
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/cariDataPegawai'); ?>",
				type: 'post',
				dataType: 'json',
				data: {
					filter: 'kodePegawai',
					kodePegawai: kode_pegawai_notif_beririsan
				},
				success: function (response) {
					var simplifiedResponse = response['dataPegawai'][0];
					var params = {};
					var kodePegawai = simplifiedResponse.kodePegawai;

					//set variabel global for form that isset from start
					status_pegawai_global = simplifiedResponse.status_pegawai;
					status_pegawai_kode_global = simplifiedResponse.status_pegawai_kode;

					// set params property
					params.kodePegawai = kodePegawai;
					params.handkey = simplifiedResponse.handkey;
					params.status_pegawai = simplifiedResponse.status_pegawai;
					params.status_pegawai_kode = simplifiedResponse.status_pegawai_kode;
					params.nip = simplifiedResponse.nip;
					params.nama = simplifiedResponse.nama;
					params.jenisKelamin = simplifiedResponse.jenisKelamin;
					params.pangkat = simplifiedResponse.pangkat;
					params.golongan = simplifiedResponse.golongan;
					params.tempatLahir = simplifiedResponse.tempatLahir;
					params.tanggalLahir = simplifiedResponse.tanggalLahir;
					params.noHp = simplifiedResponse.noHp;
					params.noTelp = simplifiedResponse.noTelp;
					params.tipePegawai = simplifiedResponse.tipePegawai;
					params.jenisKetenagakerjaan = simplifiedResponse.jenisKetenagakerjaan;
					params.mstUnitKode = simplifiedResponse.mstUnitKode;
					params.mstUnitText = simplifiedResponse.mstUnitText;
					params.fromNotifDoubleBeririsan = 'str';
					/*ketika pegawai dipilih, menu sebelah kiri akan dibuat sesuai hak akses (dokter / tidak)*/

					initDataPegawai(params);
				},
				error: function (jqXHR) {
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});
		// $('#mdlNotifDoubleBeririsan').on('show', function(e) {

		// });	
		$htContent = $('#htContent'),
		$htInstance = $htContent.handsontable('getInstance'),
		$htContentCariDataPegawai = $('#htContentCariDataPegawai'),
		$htInstanceCariDataPegawai = $htContentCariDataPegawai.handsontable('getInstance'),
		$selectUnitKerjaCariDataPegawai = $('#selectSatkerCariDataPegawai'),
		$pejabatPenandaTanganSKKenaikanPangkat = $("#pejabatPenandaTanganSKKenaikanPangkat");
		$selectPegawaiCariDataPegawai = $('#selectPegawaiCariDataPegawai'),
		dataPegawai = [],
		/* FORM PENUGASAN */
		$hiddenAksiPenugasan = $('#hiddenAksiPenugasan'),
		$inputNamaPejabatPenugasan = $('#inputNamaPejabatPenugasan'),
		$selectRuangKredensialPegawai = $('#selectRuangKredensialPegawai'),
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
		$htInstanceSpkDokter = $htContentSpkDokter.handsontable('getInstance'),

		$htContentUploadDokumen = $('#htContentUploadDokumen'),
		$htInstanceUploadDokumen = $htContentUploadDokumen.handsontable('getInstance'),

		$htContentDataKeluargaPegawai = $('#htContentDataKeluargaPegawai'),
		$htInstanceDataKeluargaPegawai = $htContentDataKeluargaPegawai.handsontable('getInstance'),

		$htContentKredensialPegawai = $('#htContentKredensialPegawai'),
		$htInstanceKredensialPegawai = $htContentKredensialPegawai.handsontable('getInstance'),

		$htContentPembinaanPegawai = $('#htContentPembinaanPegawai'),
		$htInstancePembinaanPegawai = $htContentPembinaanPegawai.handsontable('getInstance'),

		$htContentKGB = $('#htContentKGB'),
		$htInstanceKGB = $htContentKGB.handsontable('getInstance'),

		$htContentPAK = $('#htContentPAK'),
		$htInstancePAK = $htContentPAK.handsontable('getInstance'),

		/***********************************************************************
		 * INIT ACT        
		 ***********************************************************************/
		$('#selectJenisTenagaKerja').select2({ width: $('#selectJenisTenagaKerja').width() + 5});
		$('#idJenisDokterSpesialisSpkDokterKetenagakerjaan').select2({ width: $('#idJenisDokterSpesialisSpkDokterKetenagakerjaan').width() + 5});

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
		$('#inputTanggalDitetapkanSKKenaikanPangkat').val(getServerDate());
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
		//$('#selectJenisJabatanFungsional').select2();
		// initTablePilihKewenanganKetenagakerjaan();
		initTable();
		initTableCariDataPegawai();
		initTableKetenagakerjaan();
		initTableSipDokter();
		initTableCorpGrade();
		initTableJabFungsional();
		initTableDokterSpesialis();
		initTableGolonganPegawai();
		initTableRiwayatPendidikan();
		initTableJabatanStruktural();
		initTableDataKeluargaPegawai();
		$selectPegawaiCariDataPegawai.html(optionsPegawai(dataDropdownPegawaiByUnit));
		initTableMasaAktifSipDokter();
		initTableTargetSkor();
		initTableUploadDokumen();
		initTableKredensialPegawai();
		initTablePelatihanPegawai();
		initTablePembinaanPegawai();
		initTableKGB();
		initTablePAK();
		initTablePenilaianAkhlakPegawai();
//              $('#selectKonsultanKetenagakerjaan').html(optionsKonsultan(dataDropdownKonsultan));
//              $('#selectKonsultanKetenagakerjaan').select2();

		ajaxLoadMasaAktifSipDokter(function (response) {
			historyTitleMasaAktifSipDokter(response['jumlahData']);
			if (response.data.length) {
				$htInstanceMasaAktifSipDokter.loadData(response['data']);

				$('a#tabMasaAktifSipDokter').addClass('blinkTab label-warning');
				sndNotifMasaAktifSipDokter.play();
			}
		});
		initTableSpkDokter();

		/***********************************************************************/

		$("#selectJenisFileUploadDokumenSearch").on('change',function(e) {
	    	q = $("#selectJenisFileUploadDokumenSearch").val();
	        $.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryUploadDokumenByJenis') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					kodePegawai: kodePegawai,
					key:q
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
				},
				success: function(response) {
					$htInstanceUploadDokumen.loadData(response.dataHistoryUploadDokumen);
				},
				error: function (jqXHR) {
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});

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
						bootbox.alert('Error dengan pesan : '+jqXHR.responseText);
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
		function ajaxHistoryDataKeluargaPegawai(kodePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryDataKeluargaPegawai') ?>',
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
		function ajaxHistoryKredensialPegawai(kodePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryKredensialPegawai') ?>',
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

				function getSpesialisKetenagakerjaanPegawai(kode_tenagaKerja) {
		$.ajax({
			url: "<?php echo site_url('sdm/trans_penugasan_pegawai/loadSpesialisKetenagakerjaan') ?>",
			type: 'post',
			data: {
				key: kode_tenagaKerja,
				type: ''
			},
			beforeSend: function () {
				$("#idJenisDokterSpesialisSpkDokterKetenagakerjaan").empty();
			},
			success: function (respon) {
				$("#idJenisDokterSpesialisSpkDokterKetenagakerjaan").html(respon);
			}
		});
	}

		function getSomeFormDataKetenagakerjaan(paramObject, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getSomeFormDataKetenagakerjaan') ?>',
				type: 'post',
				dataType: 'json',
				data: paramObject,
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang menyiapkan form. Mohon tunggu.');
				},
				success: function(response) {
					if(response.status){
						$('#penandaTdNamaKSM td:first-child').remove();
						$('#penandaTdNamaKSM td:first-child').remove();

						$('#penandaTdSubKSM td:first-child').remove();
						$('#penandaTdSubKSM td:first-child').remove();
						
						$("#penandaTdSubKSM").prepend(response.tdSubKSM);
						$("#penandaTdNamaKSM").prepend(response.tdNamaKSM);
						if(arrEnabledLevelByTipeTK.indexOf(response.tipeKetenagakerjaan) > -1){
							$('#idLevelPerawatKetenagakerjaan').prop('disabled', false);

							$("#idAreaKeperawatanKetenagakerjaan").prop('disabled', false);
							$("#selectKFKKetenagakerjaan").prop('disabled', false);
						}
						else{
							// $('#idJenisDokterSpesialisSpkDokterKetenagakerjaan').val('');
							// $("#idSmfSpkDokterKetenagakerjaan").val('');
							// $("#selectSubSmfSpkDokterKetenagakerjaan").empty();

							$('#idLevelPerawatKetenagakerjaan').prop('disabled', true);	
							if(response.tipeKetenagakerjaan == '1'){
								$("#idAreaKeperawatanKetenagakerjaan").prop('disabled', true);
								$("#selectKFKKetenagakerjaan").prop('disabled', true);
								$("#idSmfSpkDokterKetenagakerjaan").prop('disabled', false);
								$("#selectSubSmfSpkDokterKetenagakerjaan").prop('disabled', false);
							}
							if(response.tipeKetenagakerjaan == '2'){
								$("#idAreaKeperawatanKetenagakerjaan").prop('disabled', true);
								$("#selectKFKKetenagakerjaan").prop('disabled', true);
								$("#idSmfSpkDokterKetenagakerjaan").prop('disabled', true);
								$("#selectSubSmfSpkDokterKetenagakerjaan").prop('disabled', true);
							}
						}

						if (typeof(callback) === 'function') { 
				            callback();
				        }

					}
					else{
						bootbox.alert(response.msg);
					}
				},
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

		$(document).on('change', '#selectJenisTenagaKerja', function () {
			var $this = $(this);
			var paramObject = {jenisKetenagakerjaan:$this.val()};
			getSomeFormDataKetenagakerjaan(paramObject);
			
			$('#idJenisDokterSpesialisSpkDokterKetenagakerjaan').val('');
			$("#idJenisDokterSpesialisSpkDokterKetenagakerjaan").select2("val", null);
			$("#idAreaKeperawatanKetenagakerjaan").val('');
			$("#selectKFKKetenagakerjaan").empty();
			$("#idSmfSpkDokterKetenagakerjaan").val('');
			$("#selectSubSmfSpkDokterKetenagakerjaan").empty();
			
			if ($this.val() == kodeDokterKonsulenJenisKetenagakerjaan) {
				$('#selectKonsultanKetenagakerjaan').select2('enable', true);
				$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', false);
			} else {
				$('#selectKonsultanKetenagakerjaan').select2('enable', false);
				$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', true);
			}
			$isDokter = $.inArray( $this.val(), arrJenisTenagaKerjaDokter );
			if ($isDokter != -1 ) {
				getSpesialisKetenagakerjaanPegawai($this.val());
				$('#idJenisDokterSpesialisSpkDokterKetenagakerjaan').prop('disabled', false);
				$('#inputNoKompetensiKetenagakerjaan').prop('disabled', false);
				$('#idSmfSpkDokterKetenagakerjaan').prop('disabled', false);
				$('#selectSubSmfSpkDokterKetenagakerjaan').prop('disabled', false);
			} else {
				$('#idJenisDokterSpesialisSpkDokterKetenagakerjaan').prop('disabled', true);
				$('#inputNoKompetensiKetenagakerjaan').prop('disabled', true);
				$('#idSmfSpkDokterKetenagakerjaan').prop('disabled', true);
				$('#selectSubSmfSpkDokterKetenagakerjaan').prop('disabled', true);
			}
		});

		$(document).on('change', '#idAreaKeperawatanKetenagakerjaan', function (){
			var $this = $(this);
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getKFKByAreaKep') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					areaKeperawatan : $this.val(),
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang menyiapkan form. Mohon tunggu.');
				},
				success: function(response) {
					$('#selectKFKKetenagakerjaan').html(response.options);
				},
				error: function (jqXHR) {
					bootbox.alert('Error dengan pesan : '+jqXHR.responseText);
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		});

		$(document).on('click', '#btnBatal', function () {
			initFormPenugasan();
		});

		$(document).on('click', '#btnTambah', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				$('#selectSatkerPenugasan').select2("val", "00");
				$('#selectSatkerPenugasan').select2("enable", true);
				$inputNamaPejabatPenugasan.select2("val", "");
				$inputNamaPejabatPenugasan.select2("enable", true);
				$selectJabatanPenugasan.empty();
				$('#selectStatusPenugasanPenugasan').val('');

				enableForm('frmPenugasan');
				clearForm('frmPenugasan');
				resetValidationForm('frmPenugasan');
				$hiddenAksiPenugasan.val('create');

				$('#btnBatal').prop('disabled', false);
				$('#btnSimpan').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbah', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				$('#selectSatkerPenugasan').select2("enable", true);
				$inputNamaPejabatPenugasan.select2("enable", true);
				enableForm('frmPenugasan');
				$hiddenAksiPenugasan.val('update'); // set aksi update untuk menentukan query pencarian nama pejabat select2

				$('#btnBatal').prop('disabled', false);
				$('#btnSimpan').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
			
		});

		$(document).on('click', '#btnSimpan', function () {
			if ($('#frmPenugasan').valid()) {

				kodePegawai = $('#hiddenKodePegawai').val();
				tmtPenugasan = $('#inputTmtPenugasan').val();
				akhirBerlakuPenugasan = $('#inputAkhirBerlakuPenugasan').val();
				idTransPenugasan = $('#hiddenIdTransPenugasan').val();

				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/cekTmtPenugasanBeririsan') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						kodePegawai: kodePegawai,
						idTransPenugasan : idTransPenugasan,
						tmtPenugasan : tmtPenugasan,
						akhirBerlakuPenugasan : akhirBerlakuPenugasan,
					},
					beforeSend: function (jqXHR) {
						showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
					},
					success: function(response) {
						if(typeof(response.isExist) == 'boolean'){
							if(response.isExist){
								bootbox.dialog('Terdapat perpotongan TMT dengan SK Penugasan yang sebelumnya. Saat disimpan SK penugasan sebelumnya akan dihentikan. Apakah akan melanjutkan simpan?',[
	                                {
	                                    "label" : "Lanjutkan",
	                                    "class" : "btn-success",
	                                    "callback": function(e){
	                                    	simpanDataPenugasan()
	                                    }
	                                },
	                                {
	                                    "label" : "Batal",
	                                    "class" : "btn-danger",
	                                    "callback": function(e){
	      
	                                    }   
	                                }
	                            ]);
							}
							else{
								simpanDataPenugasan();
							}
						}
						else{
							if(response.status){
								simpanDataPenugasan();	
							}
							else{
								bootbox.alert(response.msg);
							}
						}
					},
					error: function (jqXHR) {
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
		});
		function simpanDataPenugasan() {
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
					bootbox.alert('Error dengan pesan : '+jqXHR.responseText);
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});		
		}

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
			// jabatanKode = $inputNamaPejabatPenugasan.select2('data').jabatanKode;
			// jabatanText = $inputNamaPejabatPenugasan.select2('data').jabatanText;

			// $selectJabatanPenugasan.empty();
			// attr = '<option value="' + jabatanKode + '">' + jabatanText + '</option>';
			// $selectJabatanPenugasan.html(attr);
			var jabatan = $inputNamaPejabatPenugasan.select2('data').jabatan;
			var expJabatan = jabatan.split("#");
			$selectJabatanPenugasan.empty();
			  //alert(typeOf(res));
			var attr = "";
			expJabatan.forEach(function(item, index) {
			  var expKodeDanTextJabatan = item.split('-');
			  attr += '<option value="' + expKodeDanTextJabatan['0'] + '">' + expKodeDanTextJabatan['1'] + '</option>';
			});
			$selectJabatanPenugasan.html(attr); 
		});


		/***********************************************************************
		 * HT SECTION
		 **********************************************************************/

		//initTableDataKeluargaPegawai
		function initTableDataKeluargaPegawai() {
			$htContentDataKeluargaPegawai.handsontable({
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
					MKP_KODE: null,
					REF_HUB_KEL_RHK_KODE: null,
					RHK_NAMA:null,
					MKP_NAMA: null,
					MKP_TGL_LAHIR: null,
					MKP_TMP_LAHIR: null,
					MKP_JK: null,
					REF_AGAMA_RAG_KODE: null,
					RAG_NAMA:null,
					REF_PEKERJAAN_RPK_KODE:null,
					RPK_NAMA:null,
					REF_MARITAL_RMA_KODE: null,
					RMA_NAMA:null,
					REF_GOLDAR_RGD_KODE: null,
					RGD_NAMA:null,
					MKP_NOKTP: null,
					MKP_NOLAIN: null,
					MKP_ALAMAT: null,
					MKP_NORM: null,
					MKP_RT: null,
					MKP_RW: null,
					MKP_KODEPOS: null,
					REF_NEGARA_RNE_KODE: null,
					REF_PROPINSI_RPR_KODE: null,
					REF_KOTAKAB_RKO_KODE: null,
					REF_KECAMATAN_RKC_KODE: null,
					REF_KELURAHAN_RKL_KODE: null,
					MKP_NO_TELP: null,
					MKP_HP: null,
					MKP_EMAIL: null,
					MKP_FOTO: null,
					MKP_FILE_IDENTITAS: null,
					MKP_FILE_AKTA_LAHIR: null,
					MKP_FILE_BPJS: null,
					MKP_FILE_AKTA_NIKAH: null,
					MKP_FILE_NPWP: null,
					MKP_IS_MENINGGAL: null,
					MKP_IS_DIJAMIN: null,
					MKP_KETERANGAN: null,
					MKP_IS_VERIF: null,
					MKP_LASTUPDATE: null,
					MKP_USERUPDATE: null,
					MST_PEGAWAI_MPG_KODE: null,
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>NAMA</b>',
					'<b>HUBUNGAN</b>',
					'<b>TGL LAHIR</b>',
					'<b>PEKERJAAN</b>',					
					'<b>ALAMAT</b>',
					'<b>NO RM</b>',
					'<b>PENYAKIT KOMORBID</b>',
					'<b>IS VAKSIN</b>',
					'<b>NAMA VAKSIN</b>',
					'<b>TGL VAKSIN</b>',
					'<b>FOTO</b>',
					'<b>IDENTITAS</b>',
					'<b>AKTA LAHIR</b>',
					'<b>BPJS</b>',
					'<b>AKTA NIKAH</b>',
					'<b>NPWP</b>',
					'<b>HAPUS</b>',
				],
				columns: [
					{
						data: 'MKP_NAMA',
						type: 'text',
						readOnly: true
					},
					{
						data: 'RHK_NAMA',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MKP_TGL_LAHIR',
						type: 'text',
						readOnly: true
					},
					{
						data: 'RPK_NAMA',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MKP_ALAMAT',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MKP_NORM',
						type: 'text',
						readOnly: true
					},
					{
						data: 'PENY_KOM_RJPK_NAMA',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MKP_IS_VAKSIN',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MPI_NAMA',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MKP_TGL_VAKSIN',
						type: 'text',
						readOnly: true
					},
					{
						data: 'FOTO_KELUARGA',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MKP_FILE_IDENTITAS',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MKP_FILE_AKTA_LAHIR',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MKP_FILE_BPJS',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MKP_FILE_AKTA_NIKAH',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MKP_FILE_NPWP',
						type: 'text',
						readOnly: true
					},
					{
						data: 'HAPUS',
						type: 'text',
						readOnly: true
					},
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRenderDataKeluargaPegawai;
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					<?php
						if(!isset($tabDataKeluargaPegawai)){
							echo 'afterSelectionEndDataKeluargaPegawai(row, col, row2, col2)';
						}
						elseif($tabDataKeluargaPegawai){
							echo 'afterSelectionEndDataKeluargaPegawai(row, col, row2, col2)';
						}
					?>
				},
			});
			$htInstanceDataKeluargaPegawai = $htContentDataKeluargaPegawai.handsontable('getInstance');
		}
		
		function tabelRenderDataKeluargaPegawai(instance, td, row, col, prop, value, cellProperties) {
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

			if(prop == 'FOTO_KELUARGA' || prop == 'MKP_FILE_IDENTITAS' || prop == 'MKP_FILE_AKTA_LAHIR' || prop == 'MKP_FILE_BPJS' || prop == 'MKP_FILE_AKTA_NIKAH' || prop == 'MKP_FILE_NPWP'){
				var $icon = '<i class="fa fa-lg fa-eye"></i>';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning');
			}

			var data = instance.getDataAtRow(row);

			if(prop == 'MKP_IS_VAKSIN'){
				if(data.MKP_IS_VAKSIN == '1'){
					var $icon = '<i class="fa fa-lg fa-check-square-o"></i>';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-success');
				}
				else{
					var $icon = '<i class="fa fa-lg fa-window-close-o"></i>';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-danger');
				}
			}
			<?php
				if(!isset($tabDataKeluargaPegawai) OR $tabDataKeluargaPegawai === TRUE){
			?>
					if(prop == 'HAPUS'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
					}
			<?php
				}
				else{
			?>
					if(prop == 'HAPUS'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
					}
			<?php
				}
			?>
			$('#htContentDataKeluargaPegawai td').on('click', function(e) {
				var selected = instance.getSelected();
				if(selected != undefined){
					var currentRow = selected[0]
					, currentCol = selected[1]
					, currentProp = instance.colToProp(currentCol)
					, MKP_KODE = instance.getDataAtRowProp(currentRow, 'MKP_KODE')

					params = '';

					if(currentProp == 'FOTO_KELUARGA'){
						params+='MKP_KODE='+MKP_KODE;
								//console.log('hey');
						window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFotoDakepeg'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					}
					if(currentProp == 'MKP_FILE_IDENTITAS'){
						params+='MKP_KODE='+MKP_KODE;
								//console.log('hey');
						window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileIdentitasDakepeg'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					}
					if(currentProp == 'MKP_FILE_AKTA_LAHIR'){
						params+='MKP_KODE='+MKP_KODE;
								//console.log('hey');
						window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileAktaLahirDakepeg'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					}
					if(currentProp == 'MKP_FILE_BPJS'){
						params+='MKP_KODE='+MKP_KODE;
								//console.log('hey');
						window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileBPJSDakepeg'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					}
					if(currentProp == 'MKP_FILE_AKTA_NIKAH'){
						params+='MKP_KODE='+MKP_KODE;
								//console.log('hey');
						window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileAktaNikahDakepeg'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					}
					if(currentProp == 'MKP_FILE_NPWP'){
						params+='MKP_KODE='+MKP_KODE;
								//console.log('hey');
						window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileNPWPDakepeg'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					}
					if(currentProp == 'HAPUS'){
						//console.log('tesst');
							<?php
								if(!isset($tabDataKeluargaPegawai) OR $tabDataKeluargaPegawai === TRUE){
							?>
									bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
									    if(result){
									    	$.ajax({
												url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deleteDataKeluargaPegawai') ?>',
												type: 'post',
												dataType: 'json',
												data: {
													transId : MKP_KODE,
													kodePegawai: $('#hiddenKodePegawai').val()
												},
												beforeSend: function (jqXHR) {
													showLoadingNotification('Sedang menghapus. Mohon tunggu.');
												},
												success: function(response) {
													bootbox.alert(response['msg']);
													if(response['status']){
														initFormDataKeluargaPegawai();
														$htInstanceDataKeluargaPegawai.loadData(response.dataKeluargaPegawai);
													}
												},
												error: function (jqXHR) {
												},
												complete: function (jqXHR) {
													hideLoadingNotification();
												}
											});
									    } 
									});
							<?php
								}
							?>
					}
					e.stopImmediatePropagation();
				}				
			});
			
		}

		function afterSelectionEndDataKeluargaPegawai(row, col, row2, col2) {
			// STRICT: multiSelect must be turned OFF (set to FALSE)
			var MKP_ID_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_KODE');
			var REF_HUB_KEL_RHK_KODE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'REF_HUB_KEL_RHK_KODE');
			var RHK_NAMA_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'RHK_NAMA');
			var MKP_NAMA_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_NAMA');
			var MKP_TGL_LAHIR_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_TGL_LAHIR');
			var MKP_TMP_LAHIR_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_TMP_LAHIR');
			var MKP_JK_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_JK');
			var REF_AGAMA_RAG_KODE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'REF_AGAMA_RAG_KODE');
			var REF_PEKERJAAN_RPK_KODE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'REF_PEKERJAAN_RPK_KODE');
			var RAG_NAMA_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'RAG_NAMA');
			var REF_MARITAL_RMA_KODE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'REF_MARITAL_RMA_KODE');
			var RMA_NAMA_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'RMA_NAMA');
			var REF_GOLDAR_RGD_KODE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'REF_GOLDAR_RGD_KODE');
			var RGD_NAMA_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'RGD_NAMA');
			var MKP_NOKTP_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_NOKTP');
			var MKP_NOLAIN_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_NOLAIN');
			var MKP_ALAMAT_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_ALAMAT');
			var MKP_RT_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_RT');
			var MKP_RW_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_RW');
			var MKP_KODEPOS_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_KODEPOS');
			var REF_NEGARA_RNE_KODE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'REF_NEGARA_RNE_KODE');
			var REF_PROPINSI_RPR_KODE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'REF_PROPINSI_RPR_KODE');
			var REF_KOTAKAB_RKO_KODE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'REF_KOTAKAB_RKO_KODE');
			var REF_KECAMATAN_RKC_KODE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'REF_KECAMATAN_RKC_KODE');
			var REF_KELURAHAN_RKL_KODE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'REF_KELURAHAN_RKL_KODE');
			var MKP_NO_TELP_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_NO_TELP');
			var MKP_HP_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_HP');
			var MKP_EMAIL_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_EMAIL');
			var MKP_FOTO_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_FOTO');
			var MKP_IS_MENINGGAL_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_IS_MENINGGAL');
			var MKP_IS_DIJAMIN_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_IS_DIJAMIN');
			var MKP_KETERANGAN_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_KETERANGAN');
			var MKP_IS_VERIF_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_IS_VERIF');
			var MKP_LASTUPDATE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_LASTUPDATE');
			var MKP_USERUPDATE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_USERUPDATE');
			var MST_PEGAWAI_MPG_KODE_DAKEPEG = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MST_PEGAWAI_MPG_KODE');

			var MKP_IS_PUNYA_KOMORBID = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_IS_PUNYA_KOMORBID'); 
			var REF_JENIS_PENY_KOM_RJPK_KODE = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'REF_JENIS_PENY_KOM_RJPK_KODE'); 
			var MKP_IS_VAKSIN = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_IS_VAKSIN'); 
			var MST_PROD_IMUNISASI_MPI_KODE = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MST_PROD_IMUNISASI_MPI_KODE'); 
			var MKP_TGL_VAKSIN = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_TGL_VAKSIN'); 
			var ARR_ID_PENY_KOM_RJPK_NAMA = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'ARR_ID_PENY_KOM_RJPK_NAMA'); 
			var MPI_NAMA = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MPI_NAMA');
			var ARR_MKP_TGL_VAKSIN_KODE = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'ARR_MKP_TGL_VAKSIN_KODE');
			var MKP_NORM = $htInstanceDataKeluargaPegawai.getDataAtRowProp(row, 'MKP_NORM');

			$('#idTransDataKeluargaPegawai').val(MKP_ID_DAKEPEG);
			$('#hubungan_keluarga_dakepeg').val(REF_HUB_KEL_RHK_KODE_DAKEPEG);
			//$('#').val('RHK_NAMA_DAKEPEG')
			$('#nama_keluarga_dakepeg').val(MKP_NAMA_DAKEPEG);
			$('#tgl_lahir_dakepeg').val(MKP_TGL_LAHIR_DAKEPEG);
			$('#tempat_lahir_dakepeg').val(MKP_TMP_LAHIR_DAKEPEG);
			//$('#').val(MKP_JK_DAKEPEG)
			if(MKP_JK_DAKEPEG == 'P'){
				$('#jenis_kelamin_dakepeg_p').prop('checked', true);
			}
			else if(MKP_JK_DAKEPEG == 'L'){
				$('#jenis_kelamin_dakepeg_l').prop('checked', true);
			}
			else{
				$(':radio[name="jenis_kelamin_dakepeg"]').prop('checked', false);
			}

			$('#agama_dakepeg').val(REF_AGAMA_RAG_KODE_DAKEPEG);
			$('#pekerjaan_dakepeg').val(REF_PEKERJAAN_RPK_KODE_DAKEPEG);
			//$('#').val(RAG_NAMA_DAKEPEG);
			$('#status_kawin_dakepeg').val(REF_MARITAL_RMA_KODE_DAKEPEG);
			//$('#').val(RMA_NAMA_DAKEPEG);
			$('#goldar_dakepeg').val(REF_GOLDAR_RGD_KODE_DAKEPEG);
			//$('#').val(RGD_NAMA_DAKEPEG);
			$('#no_ktp_dakepeg').val(MKP_NOKTP_DAKEPEG);
			$('#nolain_dakepeg').val(MKP_NOLAIN_DAKEPEG);
			$('#alamat_dakepeg').val(MKP_ALAMAT_DAKEPEG);
			$('#rt_dakepeg').val(MKP_RT_DAKEPEG);
			$('#rw_dakepeg').val(MKP_RW_DAKEPEG);
			$('#kode_post_dakepeg').val(MKP_KODEPOS_DAKEPEG);
			$('#kewarganegaraan_dakepeg').val(REF_NEGARA_RNE_KODE_DAKEPEG);
			$('#propinsi_dakepeg option:not(:first)').remove();
			if(MKP_IS_VAKSIN == '1'){
				$('#is_vaksin_dakepeg_1').prop('checked', true);
			}
			else{
				$('#is_vaksin_dakepeg_0').prop('checked', true);
			}
			$("#peny_komorbid_dakepeg").select2("val", ARR_ID_PENY_KOM_RJPK_NAMA);
			$('#vaksin_covid_dakepeg').val(MST_PROD_IMUNISASI_MPI_KODE);
			if (typeof ARR_MKP_TGL_VAKSIN_KODE[0] !== 'undefined') {
			  $('#tgl_vaksin_dakepeg1').val(ARR_MKP_TGL_VAKSIN_KODE[0]);
			}
			if (typeof ARR_MKP_TGL_VAKSIN_KODE[1] !== 'undefined') {
			  $('#tgl_vaksin_dakepeg2').val(ARR_MKP_TGL_VAKSIN_KODE[1]);
			}

			$('#no_rm_dakepeg').val(MKP_NORM);			

			if(REF_NEGARA_RNE_KODE_DAKEPEG != ''){
				//PROPINSI
				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getPropinsiByNegara') ?>',
					type: 'post',
					dataType: 'json',
					data: {
						kodeNegara: REF_NEGARA_RNE_KODE_DAKEPEG
					},
					beforeSend: function (xhr) {
						showLoadingNotification('Sedang mengambil data propinsi.');
					},
					success: function (response) {
						if (response.status == "1") {
							$('#propinsi_dakepeg').append(response.opsiPropinsi);
							$('#propinsi_dakepeg').val(REF_PROPINSI_RPR_KODE_DAKEPEG);

							$('#kabupaten_dakepeg option:not(:first)').remove();
							if(REF_PROPINSI_RPR_KODE_DAKEPEG != ''){
								//KABUPATEN
								$.ajax({
									url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getKabupatenByPropinsi') ?>',
									type: 'post',
									dataType: 'json',
									data: {
										kodePropinsi: REF_PROPINSI_RPR_KODE_DAKEPEG
									},
									beforeSend: function (xhr) {
										showLoadingNotification('Sedang mengambil data kota kabupaten.');
									},
									success: function (response) {
										if (response.status == "1") {
											$('#kabupaten_dakepeg').append(response.opsiKabupaten);
											$('#kabupaten_dakepeg').val(REF_KOTAKAB_RKO_KODE_DAKEPEG);

											$('#kecamatan_dakepeg option:not(:first)').remove();
											if(REF_KOTAKAB_RKO_KODE_DAKEPEG != ''){
												$.ajax({
													url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getKecamatanByKabupaten') ?>',
													type: 'post',
													dataType: 'json',
													data: {
														kodeKabupaten: REF_KOTAKAB_RKO_KODE_DAKEPEG
													},
													beforeSend: function (xhr) {
														showLoadingNotification('Sedang mengambil data kecamatan.');
													},
													success: function (response) {
														if (response.status == "1") {
															$('#kecamatan_dakepeg').append(response.opsiKecamatan);
															$('#kecamatan_dakepeg').val(REF_KECAMATAN_RKC_KODE_DAKEPEG)

															$('#kelurahan_dakepeg option:not(:first)').remove();
															if(REF_KECAMATAN_RKC_KODE_DAKEPEG != ''){
																$.ajax({
																	url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getKelurahanByKecamatan') ?>',
																	type: 'post',
																	dataType: 'json',
																	data: {
																		kodeKecamatan: REF_KECAMATAN_RKC_KODE_DAKEPEG
																	},
																	beforeSend: function (xhr) {
																		showLoadingNotification('Sedang mengambil data kelurahan.');
																	},
																	success: function (response) {
																		if (response.status == "1") {
																			$('#kelurahan_dakepeg').append(response.opsiKelurahan);
																			$('#kelurahan_dakepeg').val(REF_KELURAHAN_RKL_KODE_DAKEPEG);
																		} else {
																			//bootbox.alert(response.msg);
																			hideLoadingNotification();
																		}
																	},
																	error: function (xhr) {
																		bootbox.alert('Error saat mengambil data kelurahan.');
																	},
																	complete: function (jqXHR) {
																		hideLoadingNotification();
																	}
																});
															}

														} else {
															bootbox.alert(response.msg);
															hideLoadingNotification();
														}
													},
													error: function (xhr) {
														bootbox.alert('Error saat mengambil data kecamatan.');
													},
													complete: function (jqXHR) {
														hideLoadingNotification();
													}
												});
											}

										} else {
											//bootbox.alert(response.msg);
											hideLoadingNotification();
										}
									},
									error: function (xhr) {
										bootbox.alert('Error saat mengambil data kota kabupaten.');
									},
									complete: function (jqXHR) {
										hideLoadingNotification();
									}
								});
							}

						} else {
							//bootbox.alert(response.msg);
							hideLoadingNotification();
						}
					},
					error: function (xhr) {
						bootbox.alert('Error saat mengambil data propinsi.');
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
			
			// $('#propinsi_dakepeg').val(REF_PROPINSI_RPR_KODE_DAKEPEG).change();
			// $('#kabupaten_dakepeg').val(REF_KOTAKAB_RKO_KODE_DAKEPEG).change();
			// $('#kecamatan_dakepeg').val(REF_KECAMATAN_RKC_KODE_DAKEPEG).change();
			// $('#kelurahan_dakepeg').val(REF_KELURAHAN_RKL_KODE_DAKEPEG);
			$('#notelp_dakepeg').val(MKP_NO_TELP_DAKEPEG);
			$('#nohp_dakepeg').val(MKP_HP_DAKEPEG);
			$('#email_dakepeg').val(MKP_EMAIL_DAKEPEG);
			//$('#').val(MKP_FOTO_DAKEPEG);

			//radio is meninggal
			if(MKP_IS_MENINGGAL_DAKEPEG == '1'){
				$('#is_meninggal_1').prop('checked', true);
			}
			else if(MKP_IS_MENINGGAL_DAKEPEG == '0'){
				$('#is_meninggal_0').prop('checked', true);
			}
			else{
				$(':radio[name="is_meninggal"]').prop('checked', false);
			}

			//radio Dijamin
			if(MKP_IS_DIJAMIN_DAKEPEG == '1'){
				$('#is_dijamin_1').prop('checked', true);
			}
			else if(MKP_IS_DIJAMIN_DAKEPEG == '0'){
				$('#is_dijamin_0').prop('checked', true);
			}
			else{
				$(':radio[name="is_dijamin"]').prop('checked', false);
			}			

			$('#keterangan_dakepeg').val(MKP_KETERANGAN_DAKEPEG);


			disableForm('frmDataKeluargaPegawai');
			$('#btnTambahDakepeg').prop('disabled', false);
			$('#btnSimpanDakepeg').prop('disabled', true);
			$('#btnBatalDakepeg').prop('disabled', true);
			$('#btnUbahDakepeg').prop('disabled', false);
		}
		// EOL initTableDataKeluargaPegawai
		initFormDataKeluargaPegawai = function initFormDataKeluargaPegawai() {
			$('#peny_komorbid_dakepeg').select2({
				placeholder: "--Pilih--",
    			allowClear: true
			});
			$('#peny_komorbid_dakepeg').val(null).trigger("change");
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryDataKeluargaPegawai(kodePegawai, function (response) {
				$htInstanceDataKeluargaPegawai.loadData(response.dataKeluargaPegawai);
			});
			disableForm('frmDataKeluargaPegawai');
			$('#tgl_lahir_dakepeg').prop('disabled', true);
			clearForm('frmDataKeluargaPegawai');
			resetValidationForm('frmDataKeluargaPegawai');

			$('#btnTambahDakepeg').prop('disabled', false);
			$('#btnBatalDakepeg').prop('disabled', true);
			$('#btnUbahDakepeg').prop('disabled', true);
			$('#btnSimpanDakepeg').prop('disabled', true);
		}

		/***************************************************************************
		 * ACTIONS ON MST_KELUARGA_PEGAWAI / DAKEPEG / DATAKELUARGAPEGAWAI
		***************************************************************************/

		// $('#btnMinusFormTglVaksinDakepeg').on('click', function(e) {
		// 	e.preventDefault();
		// 	var inputs = $("#containerTglVaksinDakepeg").find('input[type=text]');
		// 	if(inputs.length > 1){
		// 		$('#containerTglVaksinDakepeg').find('input[type=text]:last').remove();
		// 	}
		// });
		// $('#btnPlusFormTglVaksinDakepeg').on('click', function(e) {
		// 	e.preventDefault();
		// 	$('#containerTglVaksinDakepeg').append('<input type="text" class="tgl_vaksin_dakepeg input-date" name="tgl_vaksin_dakepeg[]" data-autoclose="true" data-format="dd-mm-yyyy" data-placement="bottom" style="width: 81px;" disabled >');
		// 	$('.input-date').inputmask({mask: 'd-m-y'});
		// });

		$('input[type=radio][name=is_vaksin_dakepeg]').change(function() {
		    if (this.value != '1') {
		        $('#vaksin_covid_dakepeg').val('');
		    	$('#tgl_vaksin_dakepeg1').val('');
		    	$('#tgl_vaksin_dakepeg2').val('');
		    }
		});

		$('#vaksin_covid_dakepeg').change(function() {
			console.log(this.value);
			if(this.value != ''){
				$('#is_vaksin_dakepeg_1').prop('checked', true);
			}
		});

		$('#tgl_vaksin_dakepeg1').change(function() {
			console.log(this.value);
			if(this.value != ''){
				$('#is_vaksin_dakepeg_1').prop('checked', true);
			}
		});		

		$('#tgl_vaksin_dakepeg2').change(function() {
			if(this.value != ''){
				$('#is_vaksin_dakepeg_1').prop('checked', true);
			}
		});		

		$(document).on('click', '#btnTambahDakepeg', function () {
			kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				enableForm('frmDataKeluargaPegawai');
				clearForm('frmDataKeluargaPegawai');
				$('#peny_komorbid_dakepeg').select2('val','');
				resetValidationForm('frmDataKeluargaPegawai');

				$('#idTransDataKeluargaPegawai').val('');
				$('#btnTambahDakepeg').prop('disabled', false);
				$('#btnBatalDakepeg').prop('disabled', false);
				$('#btnUbahDakepeg').prop('disabled', true);
				$('#btnSimpanDakepeg').prop('disabled', false);
			}
			else{
				bootbox.alert('Pilih pegawai terlebih dahulu.');
			}
		});

		$(document).on('click', '#btnBatalDakepeg', function () {
			clearForm('frmDataKeluargaPegawai');
			$('#peny_komorbid_dakepeg').select2('val','');
			resetValidationForm('frmDataKeluargaPegawai');

			$('#idTransDataKeluargaPegawai').val('');
			$('#peny_komorbid_dakepeg').val('');
			disableForm('frmDataKeluargaPegawai');


			$('#btnTambahDakepeg').prop('disabled', false);
			$('#btnBatalDakepeg').prop('disabled', true);
			$('#btnUbahDakepeg').prop('disabled', true);
			$('#btnSimpanDakepeg').prop('disabled', true);
		});

		$(document).on('click', '#btnUbahDakepeg', function () {
			enableForm('frmDataKeluargaPegawai');

			$('#btnBatalDakepeg').prop('disabled', false);
			$('#btnSimpanDakepeg').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpanDakepeg', function () {
			$frmDataKeluargaPegawai = $('#frmDataKeluargaPegawai');
			if ($frmDataKeluargaPegawai.valid()) {
				var form = $frmDataKeluargaPegawai[0];
				var data = new FormData(form);

				var kodePegawai = $('#hiddenKodePegawai').val();
				data.append('kodePegawai', kodePegawai);


				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/saveDakepeg') ?>',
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
						if (response.status == "1") {
								initFormDataKeluargaPegawai();
								$htInstanceDataKeluargaPegawai.loadData(response.dataKeluargaPegawai);
								
								bootbox.alert(response.msg, function (event) {
									disableForm('frmDataKeluargaPegawai');
									$('#btnSimpanDakepeg').prop('disabled', true);
									$('#btnUbahDakepeg').prop('disabled', true);
									$('#btnBatalDakepeg').prop('disabled', true);
								});
						} else {
							bootbox.alert(response.msg);
							hideLoadingNotification();
						}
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

		$(document).on('change', '#kewarganegaraan_dakepeg', function () {
				kodeNegara = $(this).val();
				//remove all option when change
				$('#propinsi_dakepeg option:not(:first)').remove();
				$('#kabupaten_dakepeg option:not(:first)').remove();
				$('#kecamatan_dakepeg option:not(:first)').remove();
				$('#kelurahan_dakepeg option:not(:first)').remove();

				if(kodeNegara != ''){
					$.ajax({
						url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getPropinsiByNegara') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							kodeNegara: kodeNegara
						},
						beforeSend: function (xhr) {
							showLoadingNotification('Sedang mengambil data propinsi.');
						},
						success: function (response) {
							if (response.status == "1") {
								$('#propinsi_dakepeg').append(response.opsiPropinsi);
							} else {
								bootbox.alert(response.msg);
								hideLoadingNotification();
							}
						},
						error: function (xhr) {
							bootbox.alert('Error saat mengambil data propinsi.');
						},
						complete: function (jqXHR) {
							hideLoadingNotification();
						}
					});
				}
		});
		$(document).on('change', '#propinsi_dakepeg', function () {
				kodePropinsi = $(this).val();
				//remove all option when change
				$('#kabupaten_dakepeg option:not(:first)').remove();
				$('#kecamatan_dakepeg option:not(:first)').remove();
				$('#kelurahan_dakepeg option:not(:first)').remove();

				if(kodePropinsi != ''){
					$.ajax({
						url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getKabupatenByPropinsi') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							kodePropinsi: kodePropinsi
						},
						beforeSend: function (xhr) {
							showLoadingNotification('Sedang mengambil data kota kabupaten.');
						},
						success: function (response) {
							if (response.status == "1") {
								$('#kabupaten_dakepeg').append(response.opsiKabupaten);
							} else {
								bootbox.alert(response.msg);
								hideLoadingNotification();
							}
						},
						error: function (xhr) {
							bootbox.alert('Error saat mengambil data kota kabupaten.');
						},
						complete: function (jqXHR) {
							hideLoadingNotification();
						}
					});
				}
		});

		$(document).on('change', '#kabupaten_dakepeg', function () {
				kodeKabupaten = $(this).val();

				//remove all option when change
				$('#kecamatan_dakepeg option:not(:first)').remove();
				$('#kelurahan_dakepeg option:not(:first)').remove();

				if(kodeKabupaten != ''){
					$.ajax({
						url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getKecamatanByKabupaten') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							kodeKabupaten: kodeKabupaten
						},
						beforeSend: function (xhr) {
							showLoadingNotification('Sedang mengambil data kecamatan.');
						},
						success: function (response) {
							if (response.status == "1") {
								$('#kecamatan_dakepeg').append(response.opsiKecamatan);
							} else {
								bootbox.alert(response.msg);
								hideLoadingNotification();
							}
						},
						error: function (xhr) {
							bootbox.alert('Error saat mengambil data kecamatan.');
						},
						complete: function (jqXHR) {
							hideLoadingNotification();
						}
					});
				}
		});

		$(document).on('change', '#kecamatan_dakepeg', function () {
				kodeKecamatan = $(this).val();
				//remove all lower address option when change
				$('#kelurahan_dakepeg option:not(:first)').remove();

				if(kodeKecamatan != ''){
					$.ajax({
						url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getKelurahanByKecamatan') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							kodeKecamatan: kodeKecamatan
						},
						beforeSend: function (xhr) {
							showLoadingNotification('Sedang mengambil data kelurahan.');
						},
						success: function (response) {
							if (response.status == "1") {
								$('#kelurahan_dakepeg').append(response.opsiKelurahan);
							} else {
								bootbox.alert(response.msg);
								hideLoadingNotification();
							}
						},
						error: function (xhr) {
							bootbox.alert('Error saat mengambil data kelurahan.');
						},
						complete: function (jqXHR) {
							hideLoadingNotification();
						}
					});
				}
		});
		

		/***************************************************************************
		 * EOL ACTIONS ON MST_KELUARGA_PEGAWAI / DAKEPEG / DATAKELUARGAPEGAWAI
		***************************************************************************/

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
					noTelp: null,
					status_pegawai: null,
					handkey: null,
					tipePegawai:null
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>KODE PEGAWAI</b>',
					'<b>NIP</b>',
					'<b>NAMA</b>',
					'<b>SATKER</b>',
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
						data: 'mstUnitText',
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
			var params = {};
			var kodePegawai = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'kodePegawai');
			var varLeftMenu;

			//set variabel global for form that isset from start
			status_pegawai_global = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'status_pegawai');;
			status_pegawai_kode_global = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'status_pegawai_kode');;

			// set params property
			params.kodePegawai = kodePegawai;
			params.handkey = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'handkey');
			params.status_pegawai = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'status_pegawai');
			params.status_pegawai_kode = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'status_pegawai_kode');
			params.nip = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'nip');
			params.nama = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'nama');
			params.jenisKelamin = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'jenisKelamin');
			params.pangkat = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'pangkat');
			params.golongan = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'golongan');
			params.tempatLahir = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'tempatLahir');
			params.tanggalLahir = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'tanggalLahir');
			params.noHp = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'noHp');
			params.noTelp = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'noTelp');
			params.tipePegawai = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'tipePegawai');
			params.jenisKetenagakerjaan = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'jenisKetenagakerjaan');
			params.mstUnitKode = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'mstUnitKode');
			params.mstUnitText = $htInstanceCariDataPegawai.getDataAtRowProp(row, 'mstUnitText');
			/*ketika pegawai dipilih, menu sebelah kiri akan dibuat sesuai hak akses (dokter / tidak)*/

			initDataPegawai(params);
			
		}

		// penonaktifan pegawai melalui halaman data induk pegawai
		$('#btnSimpanPenonaktifan').on('click', function (event) {
			fileSuratPenonaktifan = document.getElementById("fileSuratPenonaktifan").files.length;
				if($('#selectAlasanPenonaktifan').val() == '' ){
					bootbox.alert("Alasan Penonaktifan Harus Diisi.", function() {
					});
				}
				else if($('#tglMulaiPenonaktifan').val() == ''){
					bootbox.alert("Tanggal Mulai Penonaktifan Harus Diisi.", function() {
					});
				}
				else if($('#noSuratPenonaktifan').val() == ''){
					bootbox.alert("No Surat Penonaktifan Harus Diisi.", function() {
					});
				}
				else if($('#noSuratPenonaktifan').val().length > 30){
					bootbox.alert("No Surat Penonaktifan maximal Karakter adalah 30.", function() {
					});
				}
				// else if(fileSuratPenonaktifan == 0){
				// 	bootbox.alert("File Penonaktifan Harus Diisi / Unggah.", function() {
				// 	});
				// }
				else{
					$frmAlasanPenonaktifan = $('#frmAlasanPenonaktifan');
					var form = $frmAlasanPenonaktifan[0];
					var data = new FormData(form);
					var kodePegawai = $('#hiddenKodePegawai').val();
					data.append('kodePegawai', kodePegawai);

					var is_checked_penonaktifan_status = $('#statusAktifPegawai').prop("checked");
					if(!is_checked_penonaktifan_status){
						/*CEK APAKAH PEGAWAI INI MEMILIKI SIP / STR YANG MASIH BERLAKU*/
						$('#wKonfStr').empty();
						$('#wKonfSip').empty();
						//$('#frmKonfirmasiSipStr label.checkbox').empty();
						$('#frmKonfirmasiSipStr').empty();
						$.ajax({
							url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getTableSipStrActive') ?>',
							type: 'post',
							dataType: 'json',
							data: {
								kodePegawai: kodePegawai
							},
							beforeSend: function (jqXHR) {
								showLoadingNotification('Pengecekan status pegawai. Mohon tunggu.');
							},
							success: function(response) {
								if(response.tableSip != ''){
									$('#wKonfSip').append(response.tableSip);
									$('#frmKonfirmasiSipStr').append('<label class="checkbox"> <input type="checkbox" id="konfirmasiSipHapus" name="konfirmasiSipHapus"> Hentikan masa aktif SIP.</label>');
								}
								if(response.tableStr != ''){
									$('#wKonfStr').append(response.tableStr);
									$('#frmKonfirmasiSipStr').append('<label class="checkbox"> <input type="checkbox" id="konfirmasiStrHapus" name="konfirmasiStrHapus"> Hentikan masa aktif STR.</label>');
								}
								if(response.tableSip != '' || response.tableStr != ''){
									$('#mdlKonfirmaiSipStr').modal('show');
									data.append('kodePegawai', kodePegawai);
									$('#btnSimpanKonfirmasiSipStr').on('click', function() {
										konfirmasiSipHapus =  $('#konfirmasiSipHapus').is(':checked'); 
										konfirmasiStrHapus = $('#konfirmasiStrHapus').is(':checked');
										centang = '';
										if(konfirmasiSipHapus != ''){
											centang = 'SIP'; 
										}
										if(konfirmasiStrHapus){
											if(centang != ''){
												centang += 'dan STR';
											}
											else{
												centang = 'STR';
											}
										}
										if(centang != ''){
											pesanKonfirmasi = 'Anda akan menonaktifkan pegawai serta menghentikan masa aktif '+centang;
										}
										else{
											pesanKonfirmasi = 'Anda akan menonaktifkan pegawai tanpa menghentikan masa aktif SIP atau STR.'
										}

			                            bootbox.dialog(pesanKonfirmasi,[
			                                {
			                                    "label" : "Lanjutkan",
			                                    "class" : "btn-success",
			                                    "callback": function(e){
			                                        data.append('konfirmasiSipHapus', konfirmasiSipHapus);
													data.append('konfirmasiStrHapus', konfirmasiStrHapus);
													penonaktifanPegawai(data);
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
								}
								else{
									bootbox.dialog('Apakah anda yakin akan menonaktifkan?',[
											{
			                                    "label" : "Lanjutkan",
			                                    "class" : "btn-success",
			                                    "callback": function(e){
													penonaktifanPegawai(data);
			                                    }
			                                },
			                                {
			                                    "label" : "Batal",
			                                    "class" : "btn-danger",
			                                    "callback": function(e){
			      
			                                    }   
			                                }
										]);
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
					else{
						penonaktifanPegawai(data);
					}
				}
			//$('#mdlAlasanPenonaktifan').modal('hide');
			//bootbox.alert("Penonaktifan <strong>berhasil disimpan</strong> sementara. Proses penonaktifan akan dieksekusi ketika simpan keseluruhan data induk pegawai.");
		});

		function penonaktifanPegawai(data) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/penonaktifanPegawai') ?>',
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
					msg = response.msg;
					if(response.status == '1'){
						if(response.updated.length){
							arrUpdated = response.updated;
							msg = msg+' Data yang diubah tanggal akhirnya atau dinonaktifkan : ';
							arrUpdated.forEach(function(element, index, arrayUpdated) {
								if(index != (arrayUpdated.length-1)){
									msg = msg+element['nama_tampil']+', ';
								}
								else{
									msg = msg+element['nama_tampil'];	
								}
							});
							
						}
						msg = msg+' Halaman akan termuat ulang setelah anda menutup kotak dialog ini.';
						bootbox.alert(msg, function() {
							$('#mdlAlasanPenonaktifan').modal('hide');
							location.reload();
						});
					}
					else{
						bootbox.alert(msg);
					}
				},
				error: function (xhr) {
					bootbox.alert('Penonaktifan pegawai belum berhasil disimpan.');
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		}

		/*Data induk pegawai btn simpannya ditulis disini karena untuk mengakses fungsi setDataPegawai harus dalam satu scope(not globally)*/

		$('#penyakitKomorbid').select2({
			placeholder: "--Pilih--",
			allowClear: true
		});
		$('#penyakitKomorbid').select2('val', '');

		$("#penyakitKomorbid").on('change', function(e) {
			if($(this).val() != null){
				$("#isKomorbid1").prop('checked', true);
			}
			else{
				$("#isKomorbid0").prop('checked', true);
			}
		})

		$('input[type=radio][name=isVaksin]').change(function() {
		    if (this.value != '1') {
		        $('#jenisVaksin').val('');
		    	$('#tanggalVaksin1').val('');
		    	$('#tanggalVaksin2').val('');
		    }
		});

		$('input[type=radio][name=isKomorbid]').change(function() {
		    if (this.value != '1') {
		        $('#penyakitKomorbid').select2('val', '');
		    }
		});

		$(document).on('click', '#btnSimpanDataIndukPegawai', function () {
			$frmMstPegawai = $('#frmMstPegawai');
			if ($frmMstPegawai.valid()) {
				var msg;
				var isNumber;
				var npwpLength;

				msg = '';
				isNumber = /^\d+$/.test($("#inputNoNpwp").val());
				if(!isNumber){
					msg = 'No NPWP hanya boleh berisi tepat 15 angka  (NPWP Lama) atau 16 angka (NPWP Baru) tanpa tanda baca apapun';
				}
				npwpLength = $("#inputNoNpwp").val().length;
				if(npwpLength < 15 || npwpLength > 16 ){
					if(msg == ''){
						msg = 'No NPWP hanya boleh berisi tepat 15 angka (NPWP Lama) atau 16 angka (NPWP Baru)';
					}
					else{
						msg += ', No NPWP hanya boleh berisi tepat 15 angka atau 16 angka (NPWP Baru)';
					}
				}
				noNikKTP = $("#inputNoKtp").val().length;
				if (isNaN(noNikKTP)){
			    	msg += 'Pengisian No KTP harus berisi angka';
			  	}
				if(noNikKTP != 16){
					if(msg == ''){
						msg = 'No KTP hanya boleh berisi tepat 16 angka';
					}
					else{
						msg += ', No KTP hanya boleh berisi tepat 16 angka';
					}
				}
				// var arrTanggalVaksinForCek = [];
				// $('[name^=tanggalVaksin]').each(function(i, val) {
				// 	arrTanggalVaksinForCek[i] = $(this).val();
				// });
				// $('[name^=jenisVaksin]').each(function(i, val) {
				// 	if($(this).val()){
						
				// 	}
				// });
				if(msg == ''){
					var form = $frmMstPegawai[0];
					var data = new FormData(form);

					var kodePegawai = $('#hiddenKodePegawai').val();
					data.append('kodePegawai', kodePegawai);


					$.ajax({
						url: '<?php echo site_url('sdm/trans_penugasan_pegawai/save') ?>',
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
									dataPegawai = response.dataPegawai;

									var params = {};
									var kodePegawai = dataPegawai['kodePegawai'];
									var varLeftMenu;

									// set params property
									params.kodePegawai = kodePegawai;
									params.handkey = dataPegawai['handkey'];
									params.status_pegawai = dataPegawai['status_pegawai'];
									params.nip = dataPegawai['nip'];
									params.nama = dataPegawai['nama'];
									params.jenisKelamin =dataPegawai['jenisKelamin'];
									params.pangkat = dataPegawai['pangkat'];
									params.golongan = dataPegawai['golongan'];
									params.tempatLahir = dataPegawai['tempatLahir'];
									params.tanggalLahir =dataPegawai['tanggalLahir'];
									params.noHp = dataPegawai['noHp'];
									params.noTelp = dataPegawai['noTelp'];
									params.tipePegawai = dataPegawai['tipePegawai'];
									params.jenisKetenagakerjaan = dataPegawai['jenisKetenagakerjaan'];

									/*ketika pegawai dipilih, menu sebelah kiri akan dibuat sesuai hak akses (dokter / tidak)*/
									$.ajax({
										url: '<?php echo site_url('sdm/trans_penugasan_pegawai/setLeftMenu') ?>',
										type: 'post',
										//dataType: 'json',
										data: {
											tipePegawai: params.tipePegawai, REF_JNS_TNGKRJ_RJKTK_KODE: params.jenisKetenagakerjaan 
										},
										beforeSend: function (jqXHR) {
											showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
											disableForm('frmMstPegawai');
												$('#btnSimpanDataIndukPegawai').prop('disabled', true);
												$('#btnUbahDataIndukPegawai').prop('disabled', true);
												$('#btnBatalDataIndukPegawai').prop('disabled', true);
										},
										success: function(response) {
											$(".superSaiya").empty();
											$(".superSaiya").append(response);
											setDataPegawai(params);

											/*fungsi on shown ini udah ada, tpi tetep harus diload ulang.*/
											$('a[data-toggle="tab"]').on('shown', function () {
												id = $(this).prop('id');
												loadTabsWhenShown(id);
											});
											
											$('#mdlCariDataPegawai').modal('hide');
										},
										error: function (jqXHR, textStatus, errorThrown) {
											$('#result').html('<p>status code: '+jqXHR.status+'</p><p>errorThrown: ' + errorThrown + '</p><p>jqXHR.responseText:</p><div>'+jqXHR.responseText + '</div>');
											errorMsg = "Terjadi kesalahan saat mengambil menu kiri. Status Kode : "+jqXHR.status+" Pesan : "+jqXHR.responseText; 
											bootbox.alert(errorMsg);
											hideLoadingNotification();
										},
										complete: function (jqXHR) {
											hideLoadingNotification();
										}
									});
									$('#infoKodePegawai').val(params.kodePegawai);

									bootbox.alert(response.msg, function (event) {

									disableForm('frmMstPegawai');
									$('#btnSimpanDataIndukPegawai').prop('disabled', true);
									
								});
							} else {
								bootbox.alert(response.msg);
								hideLoadingNotification();
							}
						},
						error: function (xhr) {
							bootbox.alert('Data pegawai belum berhasil disimpan.');
						},
						complete: function (jqXHR) {
							hideLoadingNotification();
						}
					});
				}
				else{
					bootbox.alert(msg);
				}
			}
		});

		//tempat setdatapegawai lama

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

		initFormPenugasan = function initFormPenugasan() {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryPenugasan(kodePegawai, function (response) {
				$htInstance.loadData(response.dataHistoryPenugasan);
			});

			$('#selectSatkerPenugasan').select2("enable", false);
			$inputNamaPejabatPenugasan.select2("val", "");
			$inputNamaPejabatPenugasan.select2("enable", false);
			$selectJabatanPenugasan.empty();

			disableForm('frmPenugasan');
			clearForm('frmPenugasan');
			$('#selectStatusPenugasanPenugasan').val('');
			resetValidationForm('frmPenugasan');
			$hiddenAksiPenugasan.val('create');

			$('#btnBatal').prop('disabled', true);
			$('#btnUbah').prop('disabled', true);
			$('#btnSimpan').prop('disabled', true);
		}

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
					statusAktif: null,
					statusPenugasan: null,
					deletedRow: false,
					newRow: false,
					editableRow: false,
					isHapus: null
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
					'<b>STATUS</b>',
					'<b>KETERANGAN</b>',
					'<b>FILE</b>',
					'<b>FILE LAIN</b>',
					'<b>HAPUS</b>',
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
						data: 'statusAktif',
						type: 'text',
						readOnly: true
					},
					{
						data: 'keteranganDoublePenugasan',
						type: 'text',
						readOnly: true
					},
					{
						data: 'fileSkPenugasan',
						type: 'text',
						readOnly: true
					},
					{
						data: 'fileSkPenugasanLain',
						type: 'text',
						readOnly: true
					},
					{
						data: 'hapus',
						type: 'text',
						readOnly: true
					},
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRender;
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					<?php
						if(!isset($tabSkPenugasan)){
							echo 'afterSelectionEnd(row, col, row2, col2)';
						}
						elseif($tabSkPenugasan){
							echo 'afterSelectionEnd(row, col, row2, col2)';
						}
					?>
				},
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

			var data = instance.getDataAtRow(row);
			if(prop == 'statusAktif'){
				if(data.statusAktif == '1'){
					var $icon = 'AKTIF';
					$(td).empty().append($icon);
					$(td).css({'background-color':'rgb(91, 183, 91)', 'color':'#ffffff', 'text-align': 'center'});
				}
				else{
					var $icon = 'TIDAK AKTIF';
					$(td).empty().append($icon);
					$(td).css({'background-color':'rgb(218, 79, 73)', 'color':'#ffffff', 'text-align': 'center'});
				}
			}
			<?php
				if(!isset($tabSkPenugasan) OR $tabSkPenugasan === TRUE){
			?>
					if(prop == 'hapus') {
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
					}
			<?php
				}
				else{
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
					}
			<?php
				}
			?>

			if(prop == 'fileSkPenugasan'){
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning skPenugasan');
			}
			if(prop == 'fileSkPenugasanLain'){
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning skPenugasanLain');
			}
			$('td').on('click', function (e) {
					var selected = instance.getSelected();
					if(selected != undefined){
								var currentRow = selected[0]
								, currentCol = selected[1]
								, currentProp = instance.colToProp(currentCol)
								, tupId = instance.getDataAtRowProp(currentRow, 'id');
								var params = '';
								params+='tup_id='+tupId;
								//console.log('hey');

						if(currentProp == 'fileSkPenugasan'){
							window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSkPenugasan'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
						}
						else if(currentProp == 'fileSkPenugasanLain'){
							window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSkPenugasanLain'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");	
						}
						else if(currentProp == 'hapus'){
							<?php
								if(!isset($tabSkPenugasan) OR $tabSkPenugasan === TRUE){
							?>
								bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
								    if(result){
								    	$.ajax({
											url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deleteDataPenugasan') ?>',
											type: 'post',
											dataType: 'json',
											data: {
												tupId : tupId,
												kodePegawai: $('#hiddenKodePegawai').val()
											},
											beforeSend: function (jqXHR) {
												showLoadingNotification('Sedang menghapus. Mohon tunggu.');
											},
											success: function(response) {
												bootbox.alert(response['msg']);
												if(response['status']){
													$htInstance.loadData(response['dataHistoryPenugasan']);
													initFormPenugasan();
												}
											},
											error: function (jqXHR) {
											},
											complete: function (jqXHR) {
												hideLoadingNotification();
											}
										});
								    } 
								});
							<?php
								}
							?>
						}
						e.stopImmediatePropagation();
					}
			});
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
			var statusPenugasan = $htInstance.getDataAtRowProp(row, 'statusPenugasan');
			var editableRow = $htInstance.getDataAtRowProp(row, 'editableRow');
			var keteranganDoublePenugasan = $htInstance.getDataAtRowProp(row, 'keteranganDoublePenugasan');
			var list_jabatan_pengesah =  $htInstance.getDataAtRowProp(row, 'list_jabatan_pengesah');

			$('#hiddenIdTransPenugasan').val(idTrans);
			$('#inputNoSkPenugasan').val(noSk);
			$('#inputTmtPenugasan').val(tmt);
			$('#selectSatkerPenugasan').select2("val", satuanKerja);
			$inputTanggalDitetapkanPenugasan.val(tanggalDitetapkanSk);
			$('#inputAkhirBerlakuPenugasan').val(tanggalAkhirBerlaku);
            $('#inputTanggalAkhirPenempatan').val(tanggalAkhirPenempatan);
            $('#selectStatusPenugasanPenugasan').val(statusPenugasan);
            $('#keteranganDoublePenugasan').val(keteranganDoublePenugasan);
			$inputNamaPejabatPenugasan.select2("data", {id: pejabatPenetapKode, text: pejabatPenetapText});
			
			opJabatan = '';
			$selectJabatanPenugasan.empty();
			if(list_jabatan_pengesah) {
				var expJabatan = list_jabatan_pengesah.split("#");
				$selectJabatanPenugasan.empty();
				  //alert(typeOf(res));
				var attr = "";
				expJabatan.forEach(function(item, index) {
				  var expKodeDanTextJabatan = item.split('-');
				  attr += '<option value="' + expKodeDanTextJabatan['0'] + '">' + expKodeDanTextJabatan['1'] + '</option>';
				});
				$selectJabatanPenugasan.html(attr); 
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


		/***********************************************************************
		 * FORM ACTION KETENAGAKERJAAN
		 ***********************************************************************/
		$('input[type=radio][name=isAdaSKKetenagakerjaan]').change(function() {
		    if (this.value == '1') {
		        $('#inputNoSkKetenagakerjaan').prop('disabled', false);
				$('#inputTanggalDitetapkanKetenagakerjaan').prop('disabled', false);
				$('#inputTanggalAwalKetenagakerjaan').prop('disabled', false);
				$('#inputTanggalAkhirKetenagakerjaan').prop('disabled', false);
				$('#fileDokumenKetenagakerjaan').prop('disabled', false);
		    }
		    else{
		    	$('#inputNoSkKetenagakerjaan').val('');
				$('#inputTanggalDitetapkanKetenagakerjaan').val('');
				$('#inputTanggalAwalKetenagakerjaan').val('');
				$('#inputTanggalAkhirKetenagakerjaan').val('');

		       	$('#inputNoSkKetenagakerjaan').prop('disabled', true);
				$('#inputTanggalDitetapkanKetenagakerjaan').prop('disabled', true);
				$('#inputTanggalAwalKetenagakerjaan').prop('disabled', true);
				$('#inputTanggalAkhirKetenagakerjaan').prop('disabled', true);
				$('#fileDokumenKetenagakerjaan').prop('disabled', true);
		    }
		});

		$(document).on('click', '#btnBatalKetenagakerjaan', function () {
			initFormKetenagakerjaan();
			$("#selectJenisTenagaKerja").select2("val", null);
			$("#idJenisDokterSpesialisSpkDokterKetenagakerjaan").select2("val", null);
		});

		$(document).on('click', '#btnTambahKetenagakerjaan', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				$('#isAdaSKYaKetenagakerjaan').prop('checked', true);
				$("#selectJenisTenagaKerja").select2("val", null);
				$("#idJenisDokterSpesialisSpkDokterKetenagakerjaan").select2("val", null);

				enableForm('frmKetenagakerjaan', '');
				clearForm('frmKetenagakerjaan', '#inputTanggalDitetapkanKetenagakerjaan');
				resetValidationForm('frmKetenagakerjaan');
				$hiddenAksiKetenagakerjaan.val('create');

				$('#frmKetenagakerjaan .date-masked').val(getServerDate());
				$('#inputTanggalRekomendasiKetenagakerjaan').val('');

				$.ajax({
					url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getDefaultRemunTercentang'); ?>",
					type: 'post',
					dataType: 'json',
					data: {
						kodePegawai: kodePegawai
					},
					success: function (response) {
						if(response.is_default_remun_tercentang){
							$('#statusRemunKetenagakerjaan').prop('checked', true);
						}
						else{
							$('#statusRemunKetenagakerjaan').prop('checked', false);
						}
					},
					error: function (jqXHR) {
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});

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
				if ($('#hiddenTipePegawai').val() == '1') {
					$('#idJenisDokterSpesialisSpkDokterKetenagakerjaan').prop('disabled', false);
					$('#inputNoKompetensiKetenagakerjaan').prop('disabled', false);
					$('#idSmfSpkDokterKetenagakerjaan').prop('disabled', false);
					$('#selectSubSmfSpkDokterKetenagakerjaan').prop('disabled', false);
				} else {
					$('#idJenisDokterSpesialisSpkDokterKetenagakerjaan').prop('disabled', true);
					$('#inputNoKompetensiKetenagakerjaan').prop('disabled', true);
					$('#fileKredensialKetenagakerjaan').prop('disabled', true);
					$('#idSmfSpkDokterKetenagakerjaan').prop('disabled', true);
					$('#selectSubSmfSpkDokterKetenagakerjaan').prop('disabled', true);
				}
				$('#radStatusAktifYaKetenagakerjaan').prop('checked', true);
				$('#selectKonsultanKetenagakerjaan').select2('data', '');
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu.");
			}

		});

		$(document).on('click', '#btnUbahKetenagakerjaan', function () {
			// enableForm('frmKetenagakerjaan', '#inputNoSuratVerifKetenagakerjaan, #inputTanggalRekomendasiKetenagakerjaan');
			enableForm('frmKetenagakerjaan', '');
			var isAdaSKKetenagakerjaan = $('input[name="isAdaSKKetenagakerjaan"]:checked').val();
			if(isAdaSKKetenagakerjaan == '0'){
				$('#inputNoSkKetenagakerjaan').prop('disabled', true);
				$('#inputTanggalDitetapkanKetenagakerjaan').prop('disabled', true);
				$('#inputTanggalAwalKetenagakerjaan').prop('disabled', true);
				$('#inputTanggalAkhirKetenagakerjaan').prop('disabled', true);
				$('#fileDokumenKetenagakerjaan').prop('disabled', true);
			}

			if ($('#selectJenisTenagaKerja').val() == kodeDokterKonsulenJenisKetenagakerjaan) {
				$('#selectKonsultanKetenagakerjaan').select2('enable', true);
				$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', false);
			} else {
				$('#selectKonsultanKetenagakerjaan').select2('enable', false);
				$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', true);
			}

			var jenisTipeTenagaKerja = $('#hiddenJenisTipeKetenagakerjaan').val();

			// if ($('#hiddenTipePegawai').val() == '1') {
			if (jenisTipeTenagaKerja == '1' || jenisTipeTenagaKerja == '3' || jenisTipeTenagaKerja == '4') {
				$('#idJenisDokterSpesialisSpkDokterKetenagakerjaan').prop('disabled', false);
				$('#inputNoKompetensiKetenagakerjaan').prop('disabled', false);
				$('#idSmfSpkDokterKetenagakerjaan').prop('disabled', false);
				$('#selectSubSmfSpkDokterKetenagakerjaan').prop('disabled', false);
			} else {
				$('#idJenisDokterSpesialisSpkDokterKetenagakerjaan').prop('disabled', true);
				$('#inputNoKompetensiKetenagakerjaan').prop('disabled', true);
				$('#fileKredensialKetenagakerjaan').prop('disabled', true);
				$('#idSmfSpkDokterKetenagakerjaan').prop('disabled', true);
				$('#selectSubSmfSpkDokterKetenagakerjaan').prop('disabled', true);
			}

			// if(jenisTipeTenagaKerja == '1'){
			// 	$('#idSmfSpkDokterKetenagakerjaan').prop('disabled', false);
			// 	$('#selectSubSmfSpkDokterKetenagakerjaan').prop('disabled', true);
			// }

			if(jenisTipeTenagaKerja == '2'){
				$('#idSmfSpkDokterKetenagakerjaan').prop('disabled', true);
				$('#selectSubSmfSpkDokterKetenagakerjaan').prop('disabled', true);
			}

			if(arrEnabledLevelByTipeTK.indexOf(jenisTipeTenagaKerja) == -1){
				$('#idLevelPerawatKetenagakerjaan').prop('disabled', true);
			}

			//jika ubah baris dg tglsk, tglawal, tglakhir kosong
			//dan ada rekomendasi
			var tgl_sk = $('#inputTanggalDitetapkanKetenagakerjaan').val();
			var tgl_awal = $('#inputTanggalAwalKetenagakerjaan').val();
			var tgl_akhir = $('#inputTanggalAkhirKetenagakerjaan').val();
			var no_rekomendasi = $('#inputNoSuratVerifKetenagakerjaan').val();

			if(tgl_sk =='' && tgl_awal =='' && tgl_akhir =='' && no_rekomendasi !=''){
				$('#radStatusAktifYaKetenagakerjaan').prop('checked', true);
				var kodePegawai = $('#hiddenKodePegawai').val();
				$.ajax({
					url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getDefaultRemunTercentang'); ?>",
					type: 'post',
					dataType: 'json',
					data: {
						kodePegawai: kodePegawai
					},
					success: function (response) {
						if(response.is_default_remun_tercentang){
							$('#statusRemunKetenagakerjaan').prop('checked', true);
						}
						else{
							$('#statusRemunKetenagakerjaan').prop('checked', false);
						}
					},
					error: function (jqXHR) {
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}

			$hiddenAksiKetenagakerjaan.val('update'); // set aksi update untuk menentukan query pencarian nama pejabat select2

			$('#btnUbahKetenagakerjaan').prop('disabled', true);
			$('#btnBatalKetenagakerjaan').prop('disabled', false);
			$('#btnSimpanKetenagakerjaan').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpanKetenagakerjaan', function () {
			/*cek dokter atau bukan berkaitan dengan mandatory ksm*/
			var jenisKetenagakerjaan = $('#selectJenisTenagaKerja').val();
			if(	jenisKetenagakerjaan == '03' || jenisKetenagakerjaan == '04' || jenisKetenagakerjaan == '23' || 
				jenisKetenagakerjaan == '32' || jenisKetenagakerjaan == '02' || jenisKetenagakerjaan == '01')
			{
			    if ($("#idSmfSpkDokterKetenagakerjaan").val() == '' || $("#selectSubSmfSpkDokterKetenagakerjaan").val() == '' ) {
					bootbox.alert('Untuk jenis tenaga kerja dokter KSM dan sub KSM harus diisi.');
					return;
			    }        
			}
			if(jenisKetenagakerjaan == ''){
				bootbox.alert('Jenis Tenaga Kerja harus diisi.');
				return;
			}
			var isAdaSKKetenagakerjaan = $('input[name="isAdaSKKetenagakerjaan"]:checked').val();
			if(isAdaSKKetenagakerjaan == '1'){
				var inputNoSkKetenagakerjaan = $('#inputNoSkKetenagakerjaan').val();
				if(inputNoSkKetenagakerjaan == ''){
					bootbox.alert('Jika memilih ada SK, No SK Harus Diisi.');
					$('#inputNoSkKetenagakerjaan').focus();
					return;
				}
				var inputTanggalDitetapkanKetenagakerjaan = $('#inputTanggalDitetapkanKetenagakerjaan').val();
				if(inputTanggalDitetapkanKetenagakerjaan == ''){
					bootbox.alert('Jika memilih ada SK, Tanggal ditetapkan SK Harus Diisi.');
					$('#inputTanggalDitetapkanKetenagakerjaan').focus();
					return;
				}
				var inputTanggalAwalKetenagakerjaan = $('#inputTanggalAwalKetenagakerjaan').val();
				if(inputTanggalAwalKetenagakerjaan == ''){
					bootbox.alert('Jika memilih ada SK, tgl. awal berlaku Harus Diisi.');
					$('#inputTanggalAwalKetenagakerjaan').focus();
					return;
				}
				var inputTanggalAkhirKetenagakerjaan = $('#inputTanggalAkhirKetenagakerjaan').val();
				if(inputTanggalAkhirKetenagakerjaan == ''){
					bootbox.alert('Jika memilih ada SK, tgl. akhir berlaku  No SK Harus Diisi.');
					$('#inputTanggalAkhirKetenagakerjaan').focus();
					return;
				}
				if ($('#fileDokumenKetenagakerjaan').get(0).files.length === 0 && $('#hiddenIdTransKetenagakerjaan').val() == '' ) {
				    bootbox.alert('Jika memilih ada SK, Dokumen SK harus diunggah.');
					return;
				}
				simpanDataKetenagakerjaan();
			}else{
	            bootbox.dialog('Anda memilih tidak ada SK. Maka data pada kolom No SK, Tgl Ditetapkan SK, Tgl. Awal Berlaku, Tgl. Akhir Berlaku dan Dokumen SK tidak akan disimpan. Apakah akan lanjut simpan?',[
                    {
                        "label" : "Lanjut Simpan",
                        "class" : "btn-warning",
                        "callback": function(e){
                        	$('#inputNoSkKetenagakerjaan').val('');
							$('#inputTanggalDitetapkanKetenagakerjaan').val('');
							$('#inputTanggalAwalKetenagakerjaan').val('');
							$('#inputTanggalAkhirKetenagakerjaan').val('');
							$('#fileDokumenKetenagakerjaan').val();
                            simpanDataKetenagakerjaan();
                        }
                    },
                    {
                        "label" : "Tidak",
                        "class" : "btn-primary",
                        "callback": function(e){
        					
                        }   
                    }
                ]);
			}
			function simpanDataKetenagakerjaan() {
				if ($('#frmKetenagakerjaan').valid()) {

					var kodePegawai = $('#hiddenKodePegawai').val();

					var form = $('#frmKetenagakerjaan')[0];
					var data = new FormData(form);

					data.append('kodePegawai', kodePegawai);
					tipePegawai = $('#hiddenTipePegawai').val();
					data.append('tipePegawai', tipePegawai);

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
								ajaxLoadDataPegawaiByKodePegawai(kodePegawai);
								initFormKetenagakerjaan();
								$('#selectSubSmfSpkDokterKetenagakerjaan').empty();
								$('#pilihKewenanganKetenagakerjaan').select2('val', '');
								$htInstanceKetenagakerjaan.loadData(response.dataHistoryKetenagakerjaan);
							}
							bootbox.alert(response.msg);
						},
						error: function (jqXHR) {
							bootbox.alert('Error dengan pesan : '+jqXHR.responseText);
						},
						complete: function (jqXHR) {
							hideLoadingNotification();
						}
					});
				}	
			}
		});

		$(document).on('change', '#idSmfSpkDokterKetenagakerjaan', function () {
			var kodeSmf = $('#idSmfSpkDokterKetenagakerjaan').val();
			var objParams = {};
			objParams.kodeSmf = kodeSmf;
			ajaxGetSubSmfByParamsSpkDokter(objParams, function(response) {
				var options = '';
				if (typeof objParams.kodeSubSmf !== 'undefined') {
					options = jsonToOptions(response.data, objParams.kodeSubSmf);
				} else {
					options = jsonToOptions(response.data);
				}
				$('#selectSubSmfSpkDokterKetenagakerjaan').html(options);
			});
		});

		initFormKetenagakerjaan = function initFormKetenagakerjaan() {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryKetenagakerjaan(kodePegawai, function (response) {
				$htInstanceKetenagakerjaan.loadData(response.dataHistoryKetenagakerjaan);
			});
			disableForm('frmKetenagakerjaan');
			clearForm('frmKetenagakerjaan', '#inputTanggalDitetapkanKetenagakerjaan');
			resetValidationForm('frmKetenagakerjaan');
			$("#selectKFKKetenagakerjaan").empty();

			$hiddenAksiKetenagakerjaan.val('create');
			$('#statusRemunKetenagakerjaan').prop('checked',false);
			$('#frmKetenagakerjaan .date-masked').val(getServerDate());
			$('#inputTanggalRekomendasiKetenagakerjaan').val('');

			$('#btnBatalKetenagakerjaan').prop('disabled', true);
			$('#btnUbahKetenagakerjaan').prop('disabled', true);
			$('#btnSimpanKetenagakerjaan').prop('disabled', true);

			$('#selectKonsultanKetenagakerjaan').select2('data', '');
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
					id : null,
					kodePegawai : null,
					jenisTenagaKerjaKode : null,
					jenisTenagaKerjaText : null,
					jenisTipeTenagaKerja : null,
					noSk : null,
					tglDitetapkanSk : null,
					tglRekomendasi : null,
					gelarDepan : null,
					gelarBelakang : null,
					jenisKonsultanKode : null,
					jenisKonsultanText : null,
					tglAwalSk : null,
					tglAkhirSk : null,
					spesialisKode : null,
					spesialisText : null,
					smfKode : null,
					smfText: null,
					subSmfKode: null,
					subSmfText: null,
					noSuratVerif: null,
					noKompetensi: null,
					statusAktif: null,
					editableRow: false
				},
				colHeaders: [
					'<b>NO. SK</b>',
					'<b>TANGGAL DITETAPKAN</b>',
					'<b>JENIS KETENAGAKERJAAN</b>',
					'<b>GELAR DEPAN</b>',
					'<b>GELAR BELAKANG</b>',
					'<b>NO. REKOMENDASI</b>',
					'<b>TGL. AWAL</b>',
					'<b>TGL. AKHIR</b>',
					'<b>TGL. REKOMENDASI</b>',
					'<b>DOKUMEN SK</b>',
					'<b>FILE REKOMENDASI</b>',
					'<b>FILE KREDENSIAL</b>',
					'<b>STATUS</b>',
					'<b>HAPUS</b>'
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
						data: 'noSuratVerif',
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
						data: 'tglRekomendasi',
						type: 'text',
						readOnly: true
					},
					{
						data: 'fileSkKetenagakerjaan',
						type: 'text',
						readOnly: true
					},
					{
						data: 'fileVerifKetenagakerjaan',
						type: 'text',
						readOnly: true
					},
					{
						data: 'fileKredensialKetenagakerjaan',
						type: 'text',
						readOnly: true
					},
					{
						data: 'statusAktif',
						type: 'text',
						readOnly: true
					},
					{
						data: 'hapus',
						type: 'text',
						readOnly: true
					},
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRenderKetenagakerjaan;
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					<?php
						if(!isset($tabSkKetenagakerjaan)){
							echo 'afterSelectionEndKetenagakerjaan(row, col, row2, col2)';
						}
						elseif($tabSkKetenagakerjaan){
							echo 'afterSelectionEndKetenagakerjaan(row, col, row2, col2)';
						}
					?>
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

			if(prop == 'fileSkKetenagakerjaan'){
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning skKetenagakerjaan');
			}
			if(prop == 'fileVerifKetenagakerjaan'){
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning verifKetenagakerjaan');
			}
			if(prop == 'fileKredensialKetenagakerjaan'){
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning fileKredensialKetenagakerjaan');
			}

			var data = instance.getDataAtRow(row);

			if (prop == 'statusAktif') {
				if(data.statusAktif == '1'){
					var $icon = 'AKTIF';
					$(td).empty().append($icon);
					$(td).css({'text-align': 'center'});
					$(td).addClass('btn-success');
				}
				else{
					var $icon = 'TIDAK AKTIF';
					$(td).empty().append($icon);
					$(td).css({'text-align': 'center'});
					$(td).addClass('btn-danger');
				}
			}

			<?php
				if(!isset($tabSkKetenagakerjaan)  OR $tabSkKetenagakerjaan === TRUE){
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
						if (data.isHapus == '0') {
							$(td).css('display','none');
						}
					}
			<?php
				}

				else{
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
						if (data.isHapus == '0') {
							$(td).css('display','none');
						}
					}
			<?php
				}
			?>

			$(td).on('click', function (e) {
					var selected = instance.getSelected();
					if(selected != undefined){
						var currentRow = selected[0]
						, currentCol = selected[1]
						, currentProp = instance.colToProp(currentCol)
						, TKTK_ID = instance.getDataAtRowProp(currentRow, 'id')
						, ID_KREDENSIAL = instance.getDataAtRowProp(currentRow, 'idKredensial');
						var params = '';
						params+='TKTK_ID='+TKTK_ID;

						// var paramsKredensial = '';
						// paramsKredensial+='KREDENSIAL_ID='+ID_KREDENSIAL;

						if(currentProp == 'fileVerifKetenagakerjaan') {
							window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileVerifKetenagakerjaan'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
						}
						else if(currentProp == 'fileSkKetenagakerjaan'){
							window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSkKetenagakerjaan'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
						}
						else if(currentProp == 'fileKredensialKetenagakerjaan'){
							window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileKredensialKetenagakerjaan'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
						}
						else if(currentProp == 'hapus') {
							<?php
								if(!isset($tabSkKetenagakerjaan)  OR $tabSkKetenagakerjaan === TRUE){
									//var_dump($tabSkKetenagakerjaan); die();
							?>
								bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
								    if(result){
								    	$.ajax({
											url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deleteDataKetenagakerjaan') ?>',
											type: 'post',
											dataType: 'json',
											data: {
												TKTK_ID : TKTK_ID,
												kodePegawai: $('#hiddenKodePegawai').val()

											},
											beforeSend: function (jqXHR) {
												showLoadingNotification('Sedang menghapus. Mohon tunggu.');
											},
											success: function(response) {
												bootbox.alert(response['msg']);
												if(response['status']){
													$htInstanceKetenagakerjaan.loadData(response['dataHistoryKetenagakerjaan']);
													initFormKetenagakerjaan();
												}
											},
											error: function (jqXHR) {
											},
											complete: function (jqXHR) {
												hideLoadingNotification();
											}
										});
								    } 
								});

							<?php
								}
							?>

						}
						e.stopImmediatePropagation();
					}
			});
		}

		function afterSelectionEndKetenagakerjaan(row, col, row2, col2) {

			// STRICT: multiSelect must be turned OFF (set to FALSE)
			var idTrans = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'id');
			var noSk = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'noSk');
			var tglDitetapkanSk = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'tglDitetapkanSk');
			var tglRekomendasi = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'tglRekomendasi');
			var jenisTenagaKerjaKode = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'jenisTenagaKerjaKode');
			var jenisTipeTenagaKerja = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'jenisTipeTenagaKerja');
			var gelarDepan = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'gelarDepan');
			var gelarBelakang = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'gelarBelakang');
			var jenisKonsultanKode = ($htInstanceKetenagakerjaan.getDataAtRowProp(row, 'jenisKonsultanKode')) ? $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'jenisKonsultanKode') : '';
			var jenisKonsultanText = ($htInstanceKetenagakerjaan.getDataAtRowProp(row, 'jenisKonsultanText')) ? $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'jenisKonsultanText') : '';
			var tglAwalSk = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'tglAwalSk');
			var tglAkhirSk = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'tglAkhirSk');
			var spesialisKode  = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'spesialisKode');
			var spesialisText  = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'spesialisText');
			var smfKode  = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'smfKode');
			var smfText = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'smfText');
			var subSmfKode = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'subSmfKode');
			var subSmfText = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'subSmfText');
			var noSuratVerif = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'noSuratVerif');
			var noKompetensi = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'noKompetensi');
			var	areaKeperawatan = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'areaKeperawatan');
			var	kfkKode = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'kfkKode');
			var	levelPerawatKode = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'levelPerawatKode');
			var statusAktif = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'statusAktif');
			var statusRemun = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'statusRemun'); 

			var editableRow = $htInstanceKetenagakerjaan.getDataAtRowProp(row, 'editableRow');

			$('#selectJenisTenagaKerja').val(null);
			clearForm('frmKetenagakerjaan');
			disableForm('frmKetenagakerjaan');

			$('#hiddenIdTransKetenagakerjaan').val(idTrans);
			$('#hiddenJenisTipeKetenagakerjaan').val(jenisTipeTenagaKerja);
			$('#hiddenTanggalAwalKetenagakerjaanLama').val(tglAwalSk);
			if(noSk != '' && noSk != null){
				$('#isAdaSKYaKetenagakerjaan').prop('checked', true);
				$('#inputNoSkKetenagakerjaan').val(noSk);
				$('#inputTanggalDitetapkanKetenagakerjaan').val(tglDitetapkanSk);
				$('#inputTanggalAwalKetenagakerjaan').val(tglAwalSk);
				$('#inputTanggalAkhirKetenagakerjaan').val(tglAkhirSk);
			}
			else{
				$('#isAdaSKTidakKetenagakerjaan').prop('checked', true);
				$('#inputNoSkKetenagakerjaan').val('');
				$('#inputTanggalDitetapkanKetenagakerjaan').val('');
				$('#inputTanggalAwalKetenagakerjaan').val('');
				$('#inputTanggalAkhirKetenagakerjaan').val('');	
			}

			$('#inputTanggalRekomendasiKetenagakerjaan').val(tglRekomendasi);
			$('#selectJenisTenagaKerja').val(jenisTenagaKerjaKode);
            $("#selectJenisTenagaKerja").select2("val", jenisTenagaKerjaKode);
			$('#inputGelarDepan').val(gelarDepan);
			$('#inputGelarBelakang').val(gelarBelakang);
			$('#selectKonsultanKetenagakerjaan').select2('data', {id: jenisKonsultanKode, text: jenisKonsultanText});
			$('#idLevelPerawatKetenagakerjaan').val(levelPerawatKode);


			$('#inputNoSuratVerifKetenagakerjaan').val(noSuratVerif);


			if (statusAktif == '1') {
				$('#radStatusAktifYaKetenagakerjaan').prop('checked', true);
			} else {
				$('#radStatusAktifTidakKetenagakerjaan').prop('checked', true);
			}
			$('#inputNoKompetensiKetenagakerjaan').val(noKompetensi);

			// $('#idSmfSpkDokterKetenagakerjaan').val(smfKode);
			// var objParams = {};
			// objParams.kodeSmf = smfKode;
			// objParams.kodeSubSmf = subSmfKode;
			// ajaxGetSubSmfByParamsSpkDokter(objParams, function(response) {
			// 	var options = '';
			// 	if (typeof objParams.kodeSubSmf !== 'undefined') {
			// 		options = jsonToOptions(response.data, objParams.kodeSubSmf);
			// 	} else {
			// 		options = jsonToOptions(response.data);
			// 	}
			// 	$('#selectSubSmfSpkDokterKetenagakerjaan').html(options);
			// });

			var paramGetSomeFormData = {};
			if(jenisTipeTenagaKerja == '3' || jenisTipeTenagaKerja == '4'){
				paramGetSomeFormData = {jenisKetenagakerjaan:jenisTenagaKerjaKode, selectedAreaKeperawatan : areaKeperawatan, selectedKFK : kfkKode};
			}
			else{
				paramGetSomeFormData = {jenisKetenagakerjaan:jenisTenagaKerjaKode, selectedMSMF : smfKode, selectedSubSMF : subSmfKode};
			}
			getSomeFormDataKetenagakerjaan(paramGetSomeFormData, function() {		
				$("#idAreaKeperawatanKetenagakerjaan").prop('disabled', true);
				$("#selectKFKKetenagakerjaan").prop('disabled', true);
				$("#idSmfSpkDokterKetenagakerjaan").prop('disabled', true);
				$("#selectSubSmfSpkDokterKetenagakerjaan").prop('disabled', true);
				$('#idLevelPerawatKetenagakerjaan').prop('disabled', true);
			});

			getSpesialisKetenagakerjaanPegawai(jenisTenagaKerjaKode);
			if(spesialisKode == ''){
				/*val = 00 karena set dari sebelumnya seperti itu, "Belum Spesialis" = 00*/
				$('#idJenisDokterSpesialisSpkDokterKetenagakerjaan').val('00');
				$("#idJenisDokterSpesialisSpkDokterKetenagakerjaan").select2("val", '00');
			}
			else{
				$('#idJenisDokterSpesialisSpkDokterKetenagakerjaan').val(spesialisKode);
				$("#idJenisDokterSpesialisSpkDokterKetenagakerjaan").select2("val", spesialisKode);

			}

			if(statusRemun == '1'){
				$('#statusRemunKetenagakerjaan').prop('checked', true);
			}
			else{
				$('#statusRemunKetenagakerjaan').prop('checked', false);
			}

			$('#selectKonsultanKetenagakerjaan').select2('enable', false);
			$('#btnSimpanKonsultanKetenagakerjaan').prop('disabled', true);

			$('#btnSimpanKetenagakerjaan').prop('disabled', true);
			$('#btnBatalKetenagakerjaan').prop('disabled', true);
			$('#btnUbahKetenagakerjaan').prop('disabled', false);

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
			if(kodePegawai != ''){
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
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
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

				var link = $('#frmSipDokter').parent().attr('id');
				data.append('link', link);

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

		initFormSipDokter = function initFormSipDokter() {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistorySipDokter(kodePegawai, function (response) {
				$htInstanceSipDokter.loadData(response);
			});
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
					'<b>TGL. AWAL BERLAKU SIP/SIK</b>',
					'<b>TGL. AKHIR BERLAKU SIP/SIK</b>',
					'<b>SPESIALIS/PROFESI</b>',
					'<b>NAMA KSM</b>',
					'<b>SUB KSM</b>',
					'<b>STATUS AKTIF</b>',
					'<b>VERIF</b>',
					'<b>FILE SIP/SIK</b>',
					'<b>FILE VERIF SIP/SIK</b>',
					'<b>HAPUS</b>',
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
						data: 'verif',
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
					},
					{
						data: 'hapus',
						type: 'text',
						readOnly: true
					}
				],
				cells: function (row, col, prop) {
					this.renderer = hotRenderSipDokter
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					<?php
						if(!isset($tabSkSipDokter)){
							echo 'onSelectSipDokter(row, col, row2, col2)';
						}
						elseif($tabSkSipDokter){
							echo 'onSelectSipDokter(row, col, row2, col2)';
						}
					?>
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

			var data = instance.getDataAtRow(row);

			if (prop == 'verif') {
				if(data.verif == 'true'){
					var $icon = 'Sudah Verif';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-danger');
				}
				else{
					var $icon = '<i class="fa fa-lg fa-check-square-o"></i> Verifikasi';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-primary');
				}
			}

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

			<?php
				if(!isset($tabSkSipDokter) OR $tabSkSipDokter === TRUE){
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
					}
			<?php
				}
				else{
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
					}
			<?php
				}
			?>

			$(td).on('click', function (e) {
				var selected = instance.getSelected();
				if(selected != undefined){
							var currentRow = selected[0]
							, currentCol = selected[1]
							, currentProp = instance.colToProp(currentCol)
							, idTrans = instance.getDataAtRowProp(currentRow, 'idTrans')
							, verif = instance.getDataAtRowProp(currentRow, 'verif')
							, noSk = instance.getDataAtRowProp(currentRow, 'noSk')
							, kodePegawai = instance.getDataAtRowProp(currentRow, 'kodePegawai')
							;
					if (currentProp == 'hapus') {
						<?php
							if(!isset($tabSkSipDokter) OR $tabSkSipDokter === TRUE){
						?>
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

						<?php
							}
						?>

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
					else if(currentProp == 'verif') {
						if(verif == 'false'){
							bootbox.confirm("Apakah akan verifikasi SIP dengan No. SK : "+noSk+" ?", function (confirm) {
								if (confirm) {
									$.ajax({
										url: '<?php echo site_url('sdm/trans_penugasan_pegawai/verifSipDokter') ?>',
										type: 'post',
										dataType: 'json',
										data: {
											idTrans: idTrans,
											kodePegawai: $('#hiddenKodePegawai').val()

										},
										beforeSend: function (jqXHR) {
											showLoadingNotification('Sedang memverifikasi. Mohon tunggu.');
										},
										success: function(response) {
											bootbox.alert(response['msg']);
											if(response['status'] == 1){
												$htInstanceSipDokter.loadData(response['dataHistorySipDokter']);
											}
										},
										error: function (jqXHR) {
											bootbox.alert('Terjadi Kesalahan Dengan Pesan Error : '+jqXHR.statusText);
										},
										complete: function (jqXHR) {
											hideLoadingNotification();
										}
									});
								}

							});
						}
					}

					e.stopImmediatePropagation();
				}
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
				$('#noSuratVerif').val($htInstanceSipDokter.getDataAtRowProp(row, 'noSuratVerif'));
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

				// if (editableRow) {
				// 	$('#btnUbahSipDokter').prop('disabled', false);
				// } else {
				// 	$('#btnUbahSipDokter').prop('disabled', true);
				// }

				$('#btnUbahSipDokter').prop('disabled', false);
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
		* FORM KREDENSIAL PEGAWAI
		***********************************************************************/

		initFormKredensialPegawai = function initFormKredensialPegawai() {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryKredensialPegawai(kodePegawai, function (response) {
				$htInstanceKredensialPegawai.loadData(response.dataHistoryKredensialPegawai);
			});
			disableForm('frmKredensialPegawai');

			$selectRuangKredensialPegawai.select2("val", "");
			$selectRuangKredensialPegawai.select2('enable', false);
			clearForm('frmKredensialPegawai');
			resetValidationForm('frmKredensialPegawai');

			$('#btnBatalKredensialPegawai').prop('disabled', true);
			$('#btnUbahKredensialPegawai').prop('disabled', true);
			$('#btnSimpanKredensialPegawai').prop('disabled', true);
		}

		function initTableKredensialPegawai() {
			$htContentKredensialPegawai.handsontable({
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
					id : null,
					tglKredensialPegawai : null,
					ruangKredensialPegawai : null,
					lokasiRuangKredensialPegawai  : null,
					ruangKredensialPegawaiText : null,
					timKredensialPegawai : null,
					timKredensialPegawaiText : null,
					noRekomendasiKredensialPegawai : null,
					tglRekomendasiKredensialPegawai : null,
					fileKredensialPegawai : null,
					fileRekomendasiKredensialPegawai : null,
					jenisKredensialPegawai : null,
					jenisKredensialPegawaiText : null,
					alasanKredensialPegawai : null,
					alasanKredensialPegawaiText : null,
					alasanLainKredensialPegawai : null,
					tglKredensialUlangKredensialPegawai : null,
				},
				colHeaders: [
					'<b>TGL. KREDENSIAL</b>',
					'<b>LOKASI</b>',
					'<b>NO REKOMENDASI</b>',
					'<b>TGL. REKOMENDASI</b>',
					'<b>FILE REKOMENDASI</b>',
					'<b>TIM KREDENSIAL</b>',
					'<b>FILE KREDENSIAL</b>',
					'<b>JENIS KREDENSIAL</b>',
					'<b>ALASAN KREDENSIAL</b>',
					'<b>ALASAN LAIN</b>',
					'<b>AKSI</b>',
				],
				columns: [
					{
						data: 'tglKredensialPegawai',
						type: 'text',
						readOnly: true
					},
					{
						data: 'lokasiRuangKredensialPegawai',
						type: 'text',
						readOnly: true
					},
					{
						data: 'noRekomendasiKredensialPegawai',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tglRekomendasiKredensialPegawai',
						type: 'text',
						readOnly: true
					},
					{
						data: 'fileRekomendasiKredensialPegawai',
						type: 'text',
						readOnly: true
					},
					{
						data: 'timKredensialPegawaiText',
						type: 'text',
						readOnly: true
					},
					{
						data: 'fileKredensialPegawai',
						type: 'text',
						readOnly: true
					},
					{
						data: 'jenisKredensialPegawaiText',
						type: 'text',
						readOnly: true
					},
					{
						data: 'alasanKredensialPegawaiText',
						type: 'text',
						readOnly: true
					},
					{
						data: 'alasanLainKredensialPegawai',
						type: 'text',
						readOnly: true
					},
					{
						data: 'hapus',
						type: 'text',
						readOnly: true
					}
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRenderKredensialPegawai;
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					<?php
						if(!isset($tabKredensialPegawai)){
							echo 'afterSelectionEndKredensialPegawai(row, col, row2, col2)';
						}
						elseif($tabKredensialPegawai){
							echo 'afterSelectionEndKredensialPegawai(row, col, row2, col2)';
						}
					?>
				}
			});
			$htInstanceKredensialPegawai = $htContentKredensialPegawai.handsontable('getInstance');
		}
		function tabelRenderKredensialPegawai(instance, td, row, col, prop, value, cellProperties) {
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

			if(prop == 'fileRekomendasiKredensialPegawai'){
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning fileRekomendasiKredensialPegawai');
			}
			if(prop == 'fileKredensialPegawai'){
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning fileKredensialPegawai');
			}

			var data = instance.getDataAtRow(row);

			<?php
				if(!isset($tabKredensialPegawai)  OR $tabKredensialPegawai === TRUE){
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
					}
			<?php
				}

				else{
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
					}
			<?php
				}
			?>

			$(td).on('click', function (e) {
					var selected = instance.getSelected();
					if(selected != undefined){
						var currentRow = selected[0]
						, currentCol = selected[1]
						, currentProp = instance.colToProp(currentCol)
						, idKredensial = instance.getDataAtRowProp(currentRow, 'id');
						var params = '';
						params+='idKredensial='+idKredensial;

						if(currentProp == 'fileRekomendasiKredensialPegawai') {
							window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileRekomendasiKredensialPegawai'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
						}
						else if(currentProp == 'fileKredensialPegawai'){
							window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileKredensialPegawai'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
						}
						else if(currentProp == 'hapus') {
							<?php
								if(!isset($tabKredensialPegawai)  OR $tabKredensialPegawai === TRUE){
									//var_dump($tabSkKetenagakerjaan); die();
							?>
								bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
								    if(result){
								    	$.ajax({
											url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deleteDataKredensialPegawai') ?>',
											type: 'post',
											dataType: 'json',
											data: {
												idKredensial : idKredensial,
												kodePegawai: $('#hiddenKodePegawai').val()

											},
											beforeSend: function (jqXHR) {
												showLoadingNotification('Sedang menghapus. Mohon tunggu.');
											},
											success: function(response) {
												bootbox.alert(response['msg']);
												if(response['status']){
													$htInstanceKredensialPegawai.loadData(response['dataHistoryKredensialPegawai']);
													initFormKredensialPegawai();
												}
											},
											error: function (jqXHR) {
											},
											complete: function (jqXHR) {
												hideLoadingNotification();
											}
										});
								    } 
								});

							<?php
								}
							?>

						}
						e.stopImmediatePropagation();
					}
			});
		}

		function afterSelectionEndKredensialPegawai(row, col, row2, col2) {

			// STRICT: multiSelect must be turned OFF (set to FALSE)
			var id = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'id');
			var tglKredensialPegawai = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'tglKredensialPegawai');
			var ruangKredensialPegawai = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'ruangKredensialPegawai');
			var ruangKredensialPegawaiText = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'ruangKredensialPegawaiText');
			var timKredensialPegawai = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'timKredensialPegawai');
			var timKredensialPegawaiText = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'timKredensialPegawaiText');
			var noRekomendasiKredensialPegawai = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'noRekomendasiKredensialPegawai');
			var tglRekomendasiKredensialPegawai = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'tglRekomendasiKredensialPegawai');
			var fileKredensialPegawai = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'fileKredensialPegawai');
			var fileRekomendasiKredensialPegawai = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'fileRekomendasiKredensialPegawai');
			var jenisKredensialPegawai = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'jenisKredensialPegawai');
			var jenisKredensialPegawaiText = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'jenisKredensialPegawaiText');
			var alasanKredensialPegawai = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'alasanKredensialPegawai');
			var alasanKredensialPegawaiText = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'alasanKredensialPegawaiText');
			var alasanLainKredensialPegawai = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'alasanLainKredensialPegawai');
			var tglKredensialUlangKredensialPegawai = $htInstanceKredensialPegawai.getDataAtRowProp(row, 'tglKredensialUlangKredensialPegawai');

			clearForm('frmKredensialPegawai');
			disableForm('frmKredensialPegawai');

			$('#hiddenIdKredensialPegawai').val(id);
			$('#tglKredensialPegawai').val(tglKredensialPegawai);
			$selectRuangKredensialPegawai.select2('data', {id: ruangKredensialPegawai, text: ruangKredensialPegawaiText});
			$selectRuangKredensialPegawai.select2('enable', false);
			$('#selectTimKredensialPegawai').val(timKredensialPegawai);
			$('#noRekomendasiKredensialPegawai').val(noRekomendasiKredensialPegawai);
			$('#tglRekomendasiKredensialPegawai').val(tglRekomendasiKredensialPegawai);

			if (jenisKredensialPegawai == '1') {
				$('#jenisKredensialPegawai1').prop('checked', true);
			} else {
				$('#jenisKredensialPegawai2').prop('checked', true);
			}
			$('#selectAlasanKredensialPegawai').val(alasanKredensialPegawai);
			$('#alasanLainKredensialPegawai').val(alasanLainKredensialPegawai);

			$('#btnSimpanKredensialPegawai').prop('disabled', true);
			$('#btnBatalKredensialPegawai').prop('disabled', true);
			$('#btnUbahKredensialPegawai').prop('disabled', false);

		}

		/***********************************************************************
		 * EOL FORM KREDENSIAL PEGAWAI
		 ***********************************************************************/


		/***********************************************************************
		* AKSI KREDENSIAL PEGAWAI
		***********************************************************************/
		$selectRuangKredensialPegawai.select2({
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getRuangKredensialPegawai'); ?>",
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

		$(document).on('click', '#selectAlasanKredensialPegawai', function () {
			var $this = $(this);

			if($this.val() == '0'){
				$('#alasanLainKredensialPegawai').prop('disabled', false);
			}
			else{
				$('#alasanLainKredensialPegawai').val('');
				$('#alasanLainKredensialPegawai').prop('disabled', true);
			}
		});
		$(document).on('click', '#btnTambahKredensialPegawai', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				enableForm('frmKredensialPegawai', '#alasanLainKredensialPegawai');
				$selectRuangKredensialPegawai.select2('enable', true);
				clearForm('frmKredensialPegawai');
				resetValidationForm('frmKredensialPegawai');

				$('#btnUbahKredensialPegawai').prop('disabled', true);
				$('#btnBatalKredensialPegawai').prop('disabled', false);
				$('#btnSimpanKredensialPegawai').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu.");
			}

		});

		$(document).on('click', '#btnUbahKredensialPegawai', function () {
			var alasanKredensialPegawai =  $('#selectAlasanKredensialPegawai').val();
			if(alasanKredensialPegawai == '0'){
				enableForm('frmKredensialPegawai');
			}
			else{
				enableForm('frmKredensialPegawai', '#alasanLainKredensialPegawai');
			}
			$selectRuangKredensialPegawai.select2('enable', true);

			$('#btnUbahKredensialPegawai').prop('disabled', true);
			$('#btnSimpanKredensialPegawai').prop('disabled', false);
			$('#btnBatalKredensialPegawai').prop('disabled', false);
		});

		$(document).on('click', '#btnBatalKredensialPegawai', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			initFormKredensialPegawai();

		});
		$(document).on('click', '#btnSimpanKredensialPegawai', function () {
			if ($('#frmKredensialPegawai').valid()) {
				var kodePegawai = $('#hiddenKodePegawai').val();

				var form = $('#frmKredensialPegawai')[0];
				var data = new FormData(form);

				data.append('kodePegawai', kodePegawai);

				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/simpanDataKredensialPegawai'); ?>',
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
							initFormKredensialPegawai();
							$htInstanceKredensialPegawai.loadData(response.dataHistoryKredensialPegawai);
						}
						bootbox.alert(response.msg);
					},
					error: function (jqXHR) {
						bootbox.alert('Error dengan pesan : '+jqXHR.responseText);
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
		});

		/***********************************************************************
		* EOL AKSI KREDENSIAL PEGAWAI
		***********************************************************************/

		/***********************************************************************
		 * FORM CORP GRADE
		 ***********************************************************************/
		$('input[name="radioP1DipakaiCorpGrade"]').on('change', function(e) {
			var isChecked = $(this).is(':checked');
			$('input[name="radioP1DipakaiCorpGrade"]').prop('checked', false);
			
			if( (isChecked) ){
				$(this).prop('checked', true);
			}
		});

		$(document).on('click', '#btnBatalCorpGrade', function () {
			initFormCorpGrade();
		});

		$(document).on('click', '#btnTambahCorpGrade', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			initFormCorpGrade();
			if(kodePegawai != ''){
				enableForm('frmCorpGrade');
				$('#radioP1DipakaiCorpGrade1').prop('checked', true);
				clearForm('frmCorpGrade');
				resetValidationForm('frmCorpGrade');
				$('#hiddenAksiCorpGrade').val('create');

				$('#btnUbahCorpGrade').prop('disabled', true);
				$('#btnSimpanCorpGrade').prop('disabled', false);
				$('#btnBatalCorpGrade').prop('disabled', false);
				$('#inputTanggalDitetapkanCorpGrade').val(getServerDate());
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}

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
						bootbox.alert('Terjadi kesalahan saat memproses simpan. Anda dapat mengulangi proses simpan atau hubungi administrator.');	
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
			}
		});

		initFormCorpGrade = function initFormCorpGrade() {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryCorpGrade(kodePegawai, function (response) {
				$htInstanceCorpGrade.loadData(response.dataHistoryCorpGrade);
			});
			disableForm('frmCorpGrade');
			clearForm('frmCorpGrade', '#inputTanggalDitetapkanJabFungsional');

			$('input[name="isFixCostCorpGrade1"]').prop('checked', false);
			$('input[name="isFixCostCorpGrade2"]').prop('checked', false);
			$('input[name="isFixCostCorpGrade3"]').prop('checked', false);
			$('input[name="isFixCostCorpGrade4"]').prop('checked', false);

			$('input[name="radioP1DipakaiCorpGrade"]').prop('checked', false);
			$('input[name="radioTppDipakaiCorpGrade1"]').prop('checked', false);
			$('input[name="radioTppDipakaiCorpGrade2"]').prop('checked', false);
			$('input[name="radioTppDipakaiCorpGrade3"]').prop('checked', false);
			$('input[name="radioTppDipakaiCorpGrade4"]').prop('checked', false);
			resetValidationForm('frmCorpGrade');
			$('#hiddenAksiCorpGrade').val('create');
			$('#inputTanggalDitetapkanJabFungsional').val(getServerDate());
			$('#inputStatusAktifCorpGradeYa').prop('checked', true);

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
					'<b>NILAI JABATAN 1</b>',
					'<b>FIX COST CG 1</b>',
					'<b>CORP. GRADE 2</b>',
					'<b>PERSENTASE GRADE 2</b>',
					'<b>NILAI JABATAN 2</b>',
					'<b>FIX COST CG 2</b>',
					'<b>CORP. GRADE 3</b>',
					'<b>PERSENTASE GRADE 3</b>',
					'<b>NILAI JABATAN 3</b>',
					'<b>FIX COST CG 3</b>',
					'<b>CORP. GRADE 4</b>',
					'<b>PERSENTASE GRADE 4</b>',
					'<b>NILAI JABATAN 4</b>',
					'<b>FIX COST CG 4</b>',
					'<b>NILAI JABATAN PELAYANAN</b>',
					'<b>HAPUS</b>'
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
						data: 'isFixCostText1',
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
					},
					{
						data: 'isFixCostText2',
						type: 'text',
						readOnly: true
					},
					{
						data: 'grade3CorpGradeText',
						type: 'text',
						readOnly: true
					},
					{
						data: 'persentaseCorpGrade3',
						type: 'text',
						readOnly: true
					},
					{
						data: 'nilaiCorpGrade3',
						type: 'text',
						readOnly: true
					},
					{
						data: 'isFixCostText3',
						type: 'text',
						readOnly: true
					},
					{
						data: 'grade4CorpGradeText',
						type: 'text',
						readOnly: true
					},
					{
						data: 'persentaseCorpGrade4',
						type: 'text',
						readOnly: true
					},
					{
						data: 'nilaiCorpGrade4',
						type: 'text',
						readOnly: true
					},
					{
						data: 'isFixCostText4',
						type: 'text',
						readOnly: true
					},
					{
						data: 'nilaiJabatanPelayanan',
						type: 'text',
						readOnly: true
					},
					{
						data: 'hapus',
						type: 'text',
						readOnly: true
					},
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRenderCorpGrade;
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					<?php
						if(!isset($tabSkCorpGrade)){
							echo 'afterSelectionEndCorpGrade(row, col, row2, col2)';
						}
						elseif($tabSkCorpGrade){
							echo 'afterSelectionEndCorpGrade(row, col, row2, col2)';
						}
					?>
				}
			});
			$htInstanceCorpGrade = $htContentCorpGrade.handsontable('getInstance');
		}

		function tabelRenderCorpGrade(instance, td, row, col, prop, value, cellProperties) {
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
			if (data.statusAktif == '1') {
				td.style.backgroundColor = '#0fe09a';
			} 
			else{
				td.style.backgroundColor = '#e3b7eb';
			}

			<?php
				if(!isset($tabSkCorpGrade) OR $tabSkCorpGrade === TRUE){
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
					}
			<?php
				}
				else{
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
					}
			<?php
				}
			?>

			$('td').on('click', function (e) {
				var selected = instance.getSelected();
				if(selected != undefined){
					var currentRow = selected[0]
					, currentCol = selected[1]
					, selectedProp = instance.colToProp(currentCol)
					, TCGP_ID = instance.getDataAtRowProp(currentRow, 'id');
					var params = '';
					params+='TCGP_ID='+TCGP_ID;
					if(selectedProp == 'hapus'){
						<?php
							if(!isset($tabSkCorpGrade) OR $tabSkCorpGrade === TRUE){
						?>
								bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
								    if(result){
								    	$.ajax({
											url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deleteDataCorpGrade') ?>',
											type: 'post',
											dataType: 'json',
											data: {
												idTrans : TCGP_ID,
												kodePegawai: $('#hiddenKodePegawai').val()
											},
											beforeSend: function (jqXHR) {
												showLoadingNotification('Sedang menghapus. Mohon tunggu.');
											},
											success: function(response) {
												bootbox.alert(response['msg']);
												if(response['status']){
													$htInstanceCorpGrade.loadData(response['dataHistoryCorpGrade']);
													initFormCorpGrade();
												}
											},
											error: function (jqXHR) {
											},
											complete: function (jqXHR) {
												hideLoadingNotification();
											}
										});
								    } 
								});
						<?php
							}
						?>
					}
					e.stopImmediatePropagation();
				}
			});
		}

		function afterSelectionEndCorpGrade(row, col, row2, col2) {

			// STRICT: multiSelect must be turned OFF (set to FALSE)
			var idTrans = $htInstanceCorpGrade.getDataAtRowProp(row, 'id');
			var noSk = $htInstanceCorpGrade.getDataAtRowProp(row, 'noSk');
			var tglDitetapkanSk = $htInstanceCorpGrade.getDataAtRowProp(row, 'tglDitetapkanSk');
			var grade1CorpGradeKode = $htInstanceCorpGrade.getDataAtRowProp(row, 'grade1CorpGradeKode');
			var grade2CorpGradeKode = $htInstanceCorpGrade.getDataAtRowProp(row, 'grade2CorpGradeKode');
			var grade3CorpGradeKode = $htInstanceCorpGrade.getDataAtRowProp(row, 'grade3CorpGradeKode');
			var grade4CorpGradeKode = $htInstanceCorpGrade.getDataAtRowProp(row, 'grade4CorpGradeKode');
			var persentaseCorpGrade1 = $htInstanceCorpGrade.getDataAtRowProp(row, 'persentaseCorpGrade1');
			var persentaseCorpGrade2 = $htInstanceCorpGrade.getDataAtRowProp(row, 'persentaseCorpGrade2');
			var persentaseCorpGrade3 = $htInstanceCorpGrade.getDataAtRowProp(row, 'persentaseCorpGrade3');
			var persentaseCorpGrade4 = $htInstanceCorpGrade.getDataAtRowProp(row, 'persentaseCorpGrade4');
			var nilaiCorpGrade1 = $htInstanceCorpGrade.getDataAtRowProp(row, 'nilaiCorpGrade1');
			var nilaiCorpGrade2 = $htInstanceCorpGrade.getDataAtRowProp(row, 'nilaiCorpGrade2');
			var nilaiCorpGrade3 = $htInstanceCorpGrade.getDataAtRowProp(row, 'nilaiCorpGrade3');
			var nilaiCorpGrade4 = $htInstanceCorpGrade.getDataAtRowProp(row, 'nilaiCorpGrade4');
			var isFixCost1 = $htInstanceCorpGrade.getDataAtRowProp(row, 'isFixCost1');
			var isFixCost2 = $htInstanceCorpGrade.getDataAtRowProp(row, 'isFixCost2');
			var isFixCost3 = $htInstanceCorpGrade.getDataAtRowProp(row, 'isFixCost3');
			var isFixCost4 = $htInstanceCorpGrade.getDataAtRowProp(row, 'isFixCost4');
			var nilaiJabatanPelayanan = $htInstanceCorpGrade.getDataAtRowProp(row, 'nilaiJabatanPelayanan');
			var p1dipakai = $htInstanceCorpGrade.getDataAtRowProp(row, 'p1dipakai');
			var tppdipakai1 = $htInstanceCorpGrade.getDataAtRowProp(row, 'tppdipakai1');
			var tppdipakai2 = $htInstanceCorpGrade.getDataAtRowProp(row, 'tppdipakai2');
			var tppdipakai3 = $htInstanceCorpGrade.getDataAtRowProp(row, 'tppdipakai3');
			var tppdipakai4 = $htInstanceCorpGrade.getDataAtRowProp(row, 'tppdipakai4');
			var statusAktif = $htInstanceCorpGrade.getDataAtRowProp(row, 'statusAktif');
			var editableRow = $htInstanceCorpGrade.getDataAtRowProp(row, 'editableRow');

			disableForm('frmCorpGrade');

			$('#hiddenIdTransCorpGrade').val(idTrans);
			$('#inputNoSkCorpGrade').val(noSk);
			$('#inputTanggalDitetapkanCorpGrade').val(tglDitetapkanSk);
			$('#selectGrade1CorpGrade').val(grade1CorpGradeKode);
			$('#selectGrade2CorpGrade').val(grade2CorpGradeKode);
			$('#selectGrade3CorpGrade').val(grade3CorpGradeKode);
			$('#selectGrade4CorpGrade').val(grade4CorpGradeKode);
			$('#inputPersenGrade1CorpGrade').val(persentaseCorpGrade1);
			$('#inputPersenGrade2CorpGrade').val(persentaseCorpGrade2);
			$('#inputPersenGrade3CorpGrade').val(persentaseCorpGrade3);
			$('#inputPersenGrade4CorpGrade').val(persentaseCorpGrade4);
			$('#inputNilaiGrade1CorpGrade').val(nilaiCorpGrade1);
			$('#inputNilaiGrade2CorpGrade').val(nilaiCorpGrade2);
			$('#inputNilaiGrade3CorpGrade').val(nilaiCorpGrade3);
			$('#inputNilaiGrade4CorpGrade').val(nilaiCorpGrade4);
			$('#inputNilaiJabatanPelayananCorpGrade').val(nilaiJabatanPelayanan);

			//IS FIX COST
			if(isFixCost1 == '1'){
				$('input[name="isFixCostCorpGrade1"]').prop('checked', true);
			}
			else{
				$('input[name="isFixCostCorpGrade1"]').prop('checked', false);
			}
			if(isFixCost2 == '1'){
				$('input[name="isFixCostCorpGrade2"]').prop('checked', true);
			}
			else{
				$('input[name="isFixCostCorpGrade2"]').prop('checked', false);
			}
			if(isFixCost3 == '1'){
				$('input[name="isFixCostCorpGrade3"]').prop('checked', true);
			}
			else{
				$('input[name="isFixCostCorpGrade3"]').prop('checked', false);
			}
			if(isFixCost4 == '1'){
				$('input[name="isFixCostCorpGrade4"]').prop('checked', true);
			}
			else{
				$('input[name="isFixCostCorpGrade4"]').prop('checked', false);
			}
			//IS FIX COST


			$('input[name="radioP1DipakaiCorpGrade"]').prop('checked', false);
			if(p1dipakai != ''){
				$('#radioP1DipakaiCorpGrade'+p1dipakai).prop('checked', true);
			}

			$('input[name="radioTppDipakaiCorpGrade1"]').prop('checked', false);
			$('input[name="radioTppDipakaiCorpGrade2"]').prop('checked', false);
			$('input[name="radioTppDipakaiCorpGrade3"]').prop('checked', false);
			$('input[name="radioTppDipakaiCorpGrade4"]').prop('checked', false);
			if(tppdipakai1 != ''){
				$('#radioTppDipakaiCorpGrade1').prop('checked', true);
			}
			if(tppdipakai2 != ''){
				$('#radioTppDipakaiCorpGrade2').prop('checked', true);
			}
			if(tppdipakai3 != ''){
				$('#radioTppDipakaiCorpGrade3').prop('checked', true);
			}
			if(tppdipakai4 != ''){
				$('#radioTppDipakaiCorpGrade4').prop('checked', true);
			}

			if (statusAktif == '1') {
				$('#inputStatusAktifCorpGradeYa').prop('checked', true);
			} else {
				$('#inputStatusAktifCorpGradeTidak').prop('checked', true);
			}

			$('#btnSimpanCorpGrade').prop('disabled', true);
			$('#btnBatalCorpGrade').prop('disabled', true);
			if (editableRow == true) {
				$('#btnUbahCorpGrade').prop('disabled', false);
			} else {
				$('#btnUbahCorpGrade').prop('disabled', true);
			}
		}

		//diminta pak amir menonaktifkan dua on keyup ini 07 april 2021
		// $('#inputPersenGrade1CorpGrade').on('keyup', function (event) {
		// 	var $this = $(this),
		// 			val = 0;

		// 	if ($this.val() != '') {
		// 		val = parseFloat($this.val())
		// 	}
		// 	$('#inputPersenGrade2CorpGrade').val(100 - val);
		// });

		// $('#inputPersenGrade2CorpGrade').on('keyup', function (event) {
		// 	var $this = $(this),
		// 			val = 0;

		// 	if ($this.val() != '') {
		// 		val = parseFloat($this.val())
		// 	}

		// 	$('#inputPersenGrade1CorpGrade').val(100 - parseFloat($this.val()));
		// });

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

		$("#inputPersenGrade3CorpGrade").inputmask({mask: "9[9][9]", placeholder: ' ', greedy: false, oncomplete: function (event) {
				var $this = $(this);
				if ($this.val() > 100) {
					bootbox.alert("Nilai maksimal persen tidak dapat melebihi 100.", function () {
						$this.val('');
						$this.focus();
					});

					return false;
				}
			}});
		$("#inputPersenGrade4CorpGrade").inputmask({mask: "9[9][9]", placeholder: ' ', greedy: false, oncomplete: function (event) {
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

		$('#selectJenisJabatanFungsional').select2({
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/listJenisJabatanFungsional'); ?>",
				type: 'post',
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term,
						kategoriJabatanJabFungsional: $('#kategoriJabatanJabFungsional').val(),
					};
				},
				results: function (data, page) {

					return {
						results: data
					};
				}
			}
		}).on("select2-open", function(){
			kategoriJabatanJabFungsional = $('#kategoriJabatanJabFungsional').val();
			if(kategoriJabatanJabFungsional == ''){
				bootbox.alert("Untuk memilih jabatan fungsional, harus memilih Kategori Jabatan lebih dulu.");
			}
		});

		$('#selectJenisJabatanFungsional').select2('enable', false);

		$(document).on('change', '#kategoriJabatanJabFungsional', function () {
			$('#selectJenisJabatanFungsional').select2('val', '');
			// $('#selectJenisJabatanFungsional option').not(':first').remove();
			// kategoriJabatanJabFungsional = $('#kategoriJabatanJabFungsional').val();
			// $.ajax({
			// 	url: '<?php //echo site_url('sdm/trans_penugasan_pegawai/getJabFungByRJJABF'); ?>',
			// 	type: 'post',
			// 	dataType: 'json',
			// 	data: {kategoriJabfung:kategoriJabatanJabFungsional},
			// 	beforeSend: function (jqXHR) {
			// 		showLoadingNotification('Sedang mengambil data kategori jabatan. Mohon tunggu.');
			// 	},
			// 	success: function (response) {
			// 		if (response.optJabFung != '') {
			// 			$('#selectJenisJabatanFungsional option').append(response.optJabFung);
			// 		}
			// 		else{
			// 			bootbox.alert(response.msg);
			// 		}
			// 	},
			// 	error: function (jqXHR) {
			// 		bootbox.alert('Terjadi kesalahan dengan pesan error : '+jqXHR.responseText);
			// 	},
			// 	complete: function (jqXHR) {
			// 		hideLoadingNotification();
			// 	}
			// });
		});

		$(document).on('click', '#btnTambahJabFungsional', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				enableForm('frmJabFungsional');
				
				$('#radLingkupJabFungsionalDalam').prop('checked', true);
				$('#selectJenisJabatanFungsionalContainer').show();
				$('#unitJabFungsionalContainer').show();
				$('#namaManualJenisJabatanFungsional').hide();
				$('#namaManualSatkerJabatanFungsional').hide();
				
				$('#selectUnitJabFungsional').select2('enable', true);
				$('#selectUnitJabFungsional').select2('val', '');
				$('#selectJenisJabatanFungsional').select2('enable', true);
				$('#selectJenisJabatanFungsional').select2('val', '');
				clearForm('frmJabFungsional');
				resetValidationForm('frmJabFungsional');
				$('#hiddenAksiJabFungsional').val('create');
				$('#radStatusAktifYaJabFungsional').prop('checked', true);

				$('#btnUbahJabFungsional').prop('disabled', true);
				$('#btnSimpanJabFungsional').prop('disabled', false);
				$('#btnBatalJabFungsional').prop('disabled', false);
				$('#inputTanggalDitetapkanJabFungsional').val(getServerDate());
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbahJabFungsional', function () {
			enableForm('frmJabFungsional');
			$('#selectUnitJabFungsional').select2('enable', true);
			$('#selectJenisJabatanFungsional').select2('enable', true);

			$('#hiddenAksiJabFungsional').val('update'); // set action

			$('#btnBatalJabFungsional').prop('disabled', false);
			$('#btnSimpanJabFungsional').prop('disabled', false);
			
			if($('#radLingkupJabFungsionalDalam').is(':checked')) {
			    $('#kategoriJabatanJabFungsional').prop('disabled', false);
			} else {
			    $('#kategoriJabatanJabFungsional').prop('disabled', true);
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
		$('#selectUnitJabFungsional').select2('enable', false);

		$(document).on('click', '#btnSimpanJabFungsional', function () {
		    if ($('#frmJabFungsional').valid()) {
			if($('#radLingkupJabFungsionalDalam').is(':checked')) {
			    if(!$('#selectJenisJabatanFungsional').select2('val')) {
				bootbox.alert('Jabatan fungsional RS harus diisi.', function() {
				    $('#selectJenisJabatanFungsional').select2('open');
				});

				return false;
			    }
			    if(!$('#selectUnitJabFungsional').select2('val')) {
				bootbox.alert('Unit instalasi harus diisi.', function() {
				    $('#selectUnitJabFungsional').select2('open');
				});

				return false;
			    }
			}

			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/jabFungIsExist'); ?>',
				type: 'post',
				dataType: 'json',
				data: {
					idTransJabFungsional : $('#hiddenIdTransJabFungsional').val(),
					refJabFung : $('#selectJenisJabatanFungsional').select2('val'),
					MST_UNIT_MSU_KODE: $('#selectUnitJabFungsional').select2('val'),
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Cek jabatan fungsional...');
				},
				success: function (response) {
					if (response.isExist == 'true' && response.error == '0') {
						bootbox.dialog('Jabatan Fungsional sudah ditempati oleh '+response.nama+' sebagai ('+response.jabatan+'). Apakah akan lanjut menyimpan?',[
				    {
					"label" : "Ya",
					"class" : "btn-warning",
					"callback": function(e){
							simpanJabFung();
					}
				    },
				    {
					"label" : "Batal Simpan",
					"class" : "btn-primary",
					"callback": function(e){

					}   
				    }
				]);
					}
					else if(response.isExist == 'true' && response.error == '1'){
						bootbox.dialog(response.msg+' Apakah Anda akan melanjutkan menyimpan?',[
				    {
					"label" : "Ya",
					"class" : "btn-warning",
					"callback": function(e){
							simpanJabFung();
					}
				    },
				    {
					"label" : "Batal Simpan",
					"class" : "btn-primary",
					"callback": function(e){

					}   
				    }
				]);
					}
					else{
						simpanJabFung();
					}
				},
				error: function (jqXHR) {
					bootbox.alert('Terjadi kesalahan dengan pesan error : '+jqXHR.responseText);
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		    }
		});
		
		$(document).on('change', '[name="lingkupJabFungsional"]', function () {
		    var $this = $('[name="lingkupJabFungsional"]:checked');
		    
		    $('#kategoriJabatanJabFungsional').val('');
		    $('#namaManualJenisJabatanFungsional').val('');
		    $('#namaManualSatkerJabatanFungsional').val('');
		    $('#selectJenisJabatanFungsional').select2('val','');
		    $('#selectUnitJabFungsional').select2('val', '');
		    
		    if($this.val() == '1') {
			$('#kategoriJabatanJabFungsional').prop('disabled', true);
			
			$('#namaManualJenisJabatanFungsional').show();
			$('#namaManualSatkerJabatanFungsional').show();	
			$('#selectJenisJabatanFungsionalContainer').hide();
			$('#unitJabFungsionalContainer').hide();
			
		    } else {
			$('#kategoriJabatanJabFungsional').prop('disabled', false);
			
			$('#namaManualJenisJabatanFungsional').hide();
			$('#namaManualSatkerJabatanFungsional').hide();
			$('#selectJenisJabatanFungsionalContainer').show();
			$('#unitJabFungsionalContainer').show();
		    }
		});

		function simpanJabFung() {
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

		initFormJabFungsional = function initFormJabFungsional() {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryJabFungsional(kodePegawai, function (response) {
				$htInstanceJabFungsional.loadData(response.dataHistoryJabFungsional);
			});
			disableForm('frmJabFungsional');
			clearForm('frmJabFungsional', '#inputTanggalDitetapkanJabFungsional');
			resetValidationForm('frmJabFungsional');
			$('#radLingkupJabFungsionalDalam').prop('checked', true);
			$('#selectJenisJabatanFungsional').select2('enable', false);
			$('#selectJenisJabatanFungsional').select2('val', '');
			$('#selectJenisJabatanFungsionalContainer').show();
			$('#namaManualJenisJabatanFungsional').hide();
			
			$('#selectUnitJabFungsional').select2('val', '');
			$('#selectUnitJabFungsional').select2('enable', false);
			$('#hiddenAksiJabFungsional').val('create');
			$('#inputTanggalDitetapkanJabFungsional').val(getServerDate());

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
					MASA_JABATAN_DARI_SELISIH: null,
					FILE_JABFUNG: null,
					IS_AKTIF: null,
					KET_JABATAN_FUNGSIONAL_TEXT:null,
					KET_JABATAN_FUNGSIONAL_KODE:null,
					EDITABLE_ROW: false,
					STATUS_PLT_TEXT : null,
					STATUS_PLT_KODE : null
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>TGL. DITETAPKAN SK</b>',
					'<b>LINGKUP JABATAN</b>',
					'<b>JENIS JABATAN FUNGSIONAL</b>',
					'<b>KETERANGAN JABATAN</b>',
					'<b>MASA JABATAN (BULAN)</b>',
					'<b>STATUS</b>',
					'<b>STATUS PLT</b>',
					'<b>FILE</b>',
					'<b>HAPUS</b>',
				],
				columns: [
					{
						data: 'TGL_DITETAPKAN_SK',
						type: 'text',
						readOnly: true
					},
					{
						data: 'LINGKUP_JABATAN_TEXT',
						type: 'text',
						readOnly: true
					},
					{
						data: 'JENIS_JABATAN_FUNGSIONAL_TEXT',
						type: 'text',
						readOnly: true
					},
					{
						data: 'KET_JABATAN_FUNGSIONAL_TEXT',
						type: 'text',
						readOnly: true
					},
					{
						data: 'MASA_JABATAN_DARI_SELISIH',
						type: 'text',
						readOnly: true
					},
					{
						data: 'IS_AKTIF',
						type: 'text',
						readOnly: true
					},
					{
						data: 'STATUS_PLT_TEXT',
						type: 'text',
						readOnly: true
					},
					{
						data: 'FILE_JABFUNG',
						type: 'text',
						readOnly: true
					},
					{
						data: 'HAPUS',
						type: 'text',
						readOnly: true
					}
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRenderJabfung;
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					<?php
						if(!isset($tabSkJabFungsional)){
							echo 'afterSelectionEndJabFungsional(row, col, row2, col2)';
						}
						elseif($tabSkJabFungsional){
							echo 'afterSelectionEndJabFungsional(row, col, row2, col2)';
						}
					?>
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
			var data = instance.getDataAtRow(row);

			if(prop == 'IS_AKTIF'){
				if(data.IS_AKTIF == 1){
					var $icon = 'AKTIF';
					$(td).empty().append($icon);
					$(td).css({'background-color':'rgb(91, 183, 91)', 'color':'#ffffff', 'text-align': 'center'});
				}
				else{
					var $icon = 'TIDAK AKTIF';
					$(td).empty().append($icon);
					$(td).css({'background-color':'rgb(218, 79, 73)', 'color':'#ffffff', 'text-align': 'center'});
				}
			}

			if(prop == 'FILE_JABFUNG'){
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning filejabfung');
			}

			<?php
				if(!isset($tabSkJabFungsional) OR $tabSkJabFungsional === TRUE){
			?>
					if(prop == 'HAPUS'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
					}
			<?php
				}
				else{
			?>
					if(prop == 'HAPUS'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
					}
			<?php
				}
			?>

			$('td').on('click', function (e) {
				var selected = instance.getSelected();
				if(selected != undefined){
					var currentRow = selected[0]
					, currentCol = selected[1]
					, selectedProp = instance.colToProp(currentCol)
					, TJFPEG_ID = instance.getDataAtRowProp(currentRow, 'ID');
					var params = '';
					params+='TJFPEG_ID='+TJFPEG_ID;
					if(selectedProp == 'FILE_JABFUNG'){
								//console.log('hey');
						window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSKJabfung'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					}
					else if(selectedProp == 'HAPUS'){
						<?php
							if(!isset($tabSkJabFungsional) OR $tabSkJabFungsional === TRUE){
						?>
						bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
						    if(result){
						    	$.ajax({
									url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deleteDataJabFungsional') ?>',
									type: 'post',
									dataType: 'json',
									data: {
										idTrans : TJFPEG_ID,
										kodePegawai: $('#hiddenKodePegawai').val()
									},
									beforeSend: function (jqXHR) {
										showLoadingNotification('Sedang menghapus. Mohon tunggu.');
									},
									success: function(response) {
										bootbox.alert(response['msg']);
										if(response['status']){
											$htInstanceJabFungsional.loadData(response['dataHistoryJabFungsional']);
											initFormJabFungsional();
										}
									},
									error: function (jqXHR) {
									},
									complete: function (jqXHR) {
										hideLoadingNotification();
									}
								});
						    } 
						});
						<?php
							}
						?>
					}
					e.stopImmediatePropagation();
				}
			});
		}

		function afterSelectionEndJabFungsional(row, col, row2, col2) {

			// STRICT: multiSelect must be turned OFF (set to FALSE)
			var idTrans = $htInstanceJabFungsional.getDataAtRowProp(row, 'ID');
			var tglDitetapkanSk = $htInstanceJabFungsional.getDataAtRowProp(row, 'TGL_DITETAPKAN_SK');
			var tglSkMulai = $htInstanceJabFungsional.getDataAtRowProp(row, 'TGL_SK_MULAI');
			var tglSkSelesai = $htInstanceJabFungsional.getDataAtRowProp(row, 'TGL_SK_SELESAI');
			var kategoriJabatanFungsionalKode = $htInstanceJabFungsional.getDataAtRowProp(row, 'RJJABF_JENIS_JABATAN');
			var jenisJabatanFungsionalKode = $htInstanceJabFungsional.getDataAtRowProp(row, 'JENIS_JABATAN_FUNGSIONAL_KODE');
			var jenisJabatanFungsionalText = $htInstanceJabFungsional.getDataAtRowProp(row, 'JENIS_JABATAN_FUNGSIONAL_TEXT');
			var jenisJabatanFungsionalKemenkesKode = $htInstanceJabFungsional.getDataAtRowProp(row, 'JENIS_JAB_FUNGSIONAL_KES_KODE');
			var mstUnitJabFung = $htInstanceJabFungsional.getDataAtRowProp(row, 'MST_UNIT_MSU_KODE');
			var mstUnitJabFungText = $htInstanceJabFungsional.getDataAtRowProp(row, 'MST_UNIT_MSU_TEXT');
			var keteranganJabatanJabFungsionalKode = $htInstanceJabFungsional.getDataAtRowProp(row, 'KET_JABATAN_FUNGSIONAL_KODE');
			var keteranganJabatanJabFungsionalText = $htInstanceJabFungsional.getDataAtRowProp(row, 'KET_JABATAN_FUNGSIONAL_TEXT');
			var noSk = $htInstanceJabFungsional.getDataAtRowProp(row, 'NO_SK');
			var editableRow = $htInstanceJabFungsional.getDataAtRowProp(row, 'EDITABLE_ROW');
			var statusAktif = $htInstanceJabFungsional.getDataAtRowProp(row, 'IS_AKTIF');
			var statusPLTText = $htInstanceJabFungsional.getDataAtRowProp(row, 'STATUS_PLT_TEXT');
			var statusPLTKode = $htInstanceJabFungsional.getDataAtRowProp(row, 'STATUS_PLT_KODE');
			var lingkupJabatanLuar = $htInstanceJabFungsional.getDataAtRowProp(row, 'IS_JAB_LUAR');

			disableForm('frmJabFungsional');

			$('#hiddenIdTransJabFungsional').val(idTrans);
			$('#kategoriJabatanJabFungsional').val(kategoriJabatanFungsionalKode);
			$('#selectJenisJabatanFungsionalKemenkes').select2('val', jenisJabatanFungsionalKemenkesKode);
			$('#selectUnitJabFungsional').select2('val', '');
			$('#selectUnitJabFungsional').select2('enable', false);
			$('#selectKeteranganJabatanJabFungsional').val(keteranganJabatanJabFungsionalKode);
			if(mstUnitJabFung != ''){
			    if(lingkupJabatanLuar == '1') {
				$('#selectUnitJabFungsional').select2('data', {id: '', text: ''});
			    } else {
				$('#selectUnitJabFungsional').select2('data', {id: mstUnitJabFung, text: mstUnitJabFungText});				
			    }
			}

			if (statusAktif == 1) {
				$('#radStatusAktifYaJabFungsional').prop('checked', true);
			} else {
				$('#radStatusAktifTidakJabFungsional').prop('checked', true);
			}

			
			$('#inputNoSKJabFungsional').val(noSk);
			$('#inputTanggalDitetapkanJabFungsional').val(tglDitetapkanSk);
			$('#inputTanggalSKMulaiJabFungsional').val(tglSkMulai);
			$('#inputTanggalSKSelesaiJabFungsional').val(tglSkSelesai);

			if (statusPLTKode == '0') {
				$('#inputIsPltJabFungsionalDefinitif').prop('checked', true);
			} else if(statusPLTKode == '1'){
				$('#inputIsPltJabFungsionalPLT').prop('checked', true);
			} else if(statusPLTKode == '2'){
				$('#inputIsPltJabFungsionalPLH').prop('checked', true);
			} else{
				bootbox.alert('Status Pelaksana tidak diketahui, sehingga otomatis memilih Definitif.');
				$('#inputIsPltJabFungsionalDefinitif').prop('checked', true);
			}


			$('#btnTambahJabFungsional').prop('disabled', false);
			$('#btnSimpanJabFungsional').prop('disabled', true);
			$('#btnBatalJabFungsional').prop('disabled', true);
			$('#btnUbahJabFungsional').prop('disabled', false);
			
			$('#selectJenisJabatanFungsional').select2('enable', false);
			if(lingkupJabatanLuar == '1') {
			    $('#radLingkupJabFungsionalLuar').prop('checked', true);    
			    $('#selectJenisJabatanFungsional').select2('data', {id: '', text: ''});
			    
			    $('#namaManualJenisJabatanFungsional').show();
			    $('#namaManualSatkerJabatanFungsional').show();
			    $('#selectJenisJabatanFungsionalContainer').hide();
			    $('#unitJabFungsionalContainer').hide();
			    
			    $('#namaManualJenisJabatanFungsional').val(jenisJabatanFungsionalText);
			    $('#namaManualSatkerJabatanFungsional').val(mstUnitJabFungText);
			    
			} else {
			    $('#radLingkupJabFungsionalDalam').prop('checked', true);
			    $('#selectJenisJabatanFungsional').select2('data', {id: jenisJabatanFungsionalKode, text: jenisJabatanFungsionalText});
			    
			    $('#namaManualJenisJabatanFungsional').hide();
			    $('#namaManualSatkerJabatanFungsional').hide();
			    $('#selectJenisJabatanFungsionalContainer').show();
			    $('#unitJabFungsionalContainer').show();
			}
			
			
			
			// if (editableRow == 'true') {
			// 	$('#btnUbahJabFungsional').prop('disabled', false);
			// } else {
			// 	$('#btnUbahJabFungsional').prop('disabled', true);
			// }
		}

		/***********************************************************************
		 * FORM TRANS DOKTER SPESIALIS
		 ***********************************************************************/
		$(document).on('click', '#btnBatalDokterSpesialis', function () {
			initFormDokterSpesialis();
		});

		$(document).on('click', '#btnTambahDokterSpesialis', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				enableForm('frmDokterSpesialis');
				clearForm('frmDokterSpesialis', '#inputTanggalDitetapkanDokterSpesialis, #inputTanggalAwalDokterSpesialis, #inputTanggalVerifDokterSpesialis');
				resetValidationForm('frmDokterSpesialis');
				$('#hiddenAksiDokterSpesialis').val('create');

				$('#btnUbahDokterSpesialis').prop('disabled', true);
				$('#btnSimpanDokterSpesialis').prop('disabled', false);
				$('#btnBatalDokterSpesialis').prop('disabled', false);
				$('#inputTanggalDitetapkanDokterSpesialis').val(getServerDate());
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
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

		initFormDokterSpesialis = function initFormDokterSpesialis() {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryDokterSpesialis(kodePegawai, function (response) {
				$htInstanceDokterSpesialis.loadData(response.dataHistoryDokterSpesialis);
			});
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
					<?php
						if(!isset($tabSkDokterSpesialis)){
							echo 'afterSelectionEndDokterSpesialis(row, col, row2, col2)';
						}
						elseif($tabSkDokterSpesialis){
							echo 'afterSelectionEndDokterSpesialis(row, col, row2, col2)';
						}
					?>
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
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				// $pejabatPenandaTanganSKKenaikanPangkat.select2("val", "");
				// $pejabatPenandaTanganSKKenaikanPangkat.select2("enable", true);	

				// enableForm('frmGolonganPegawai', '#inputStatusPegawaiTextSKKenaikanPangkat');
				// clearForm('frmGolonganPegawai', '#inputTanggalDitetapkanGolonganPegawai, #inputTanggalDitetapkanSKKenaikanPangkat');
				// resetValidationForm('frmGolonganPegawai');
				// $('#hiddenAksiGolonganPegawai').val('create');
				// $('#inputTanggalDitetapkanGolonganPegawai').val(getServerDate());
				// $('#inputTanggalDitetapkanSKKenaikanPangkat').val(getServerDate());
				initFormGolonganPegawai();
				enableForm('frmGolonganPegawai', '#inputStatusPegawaiTextSKKenaikanPangkat');
				$pejabatPenandaTanganSKKenaikanPangkat.select2("val", "");
				$pejabatPenandaTanganSKKenaikanPangkat.select2("enable", true);	

				$('#btnUbahGolonganPegawai').prop('disabled', true);
				$('#btnSimpanGolonganPegawai').prop('disabled', false);
				$('#btnBatalGolonganPegawai').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbahGolonganPegawai', function () {
			enableForm('frmGolonganPegawai', '#selectSpesialisasiGolonganPegawai, #inputStatusPegawaiTextSKKenaikanPangkat');
			$pejabatPenandaTanganSKKenaikanPangkat.select2("enable", true);
			$('#hiddenAksiGolonganPegawai').val('update'); // set action

			$('#btnBatalGolonganPegawai').prop('disabled', false);
			$('#btnSimpanGolonganPegawai').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpanGolonganPegawai', function () {
			kodePegawai = $('#hiddenKodePegawai').val();
			if ($('#frmGolonganPegawai').valid()) {
				var form = $('#frmGolonganPegawai')[0];
				var data = new FormData(form);

				var link = $('#frmGolonganPegawai').parent().attr('id');
				data.append('link', link);
				data.append('kodePegawai', kodePegawai);
				$disabled = $('#frmGolonganPegawai').find(':disabled').prop('disabled', false);


				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/simpanDataGolonganPegawai'); ?>',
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

		initFormGolonganPegawai = function initFormGolonganPegawai() {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistoryGolonganPegawai(kodePegawai, function (response) {
				$htInstanceGolonganPegawai.loadData(response.dataHistoryGolonganPegawai);
			});
			$('#pejabatPenandaTanganSKKenaikanPangkat').select2("val", "");
			$('#pejabatPenandaTanganSKKenaikanPangkat').select2("enable", false);

			disableForm('frmGolonganPegawai');
			clearForm('frmGolonganPegawai');
			resetValidationForm('frmGolonganPegawai');

			$('#selectGolonganPegawai').empty();
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/getDropdownOptionGolonganByStatusPegawai') ?>',
				type: 'post',
				dataType: 'json',
				data: {
					status_pegawai_kode : status_pegawai_kode_global,
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang memverifikasi. Mohon tunggu.');
				},
				success: function(response) {
					if(response['status']){
						$('#selectGolonganPegawai').append(response['optGolongan']);
					}
					else{
						bootbox.alert(response['msg']);
					}
				},
				error: function (jqXHR) {
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});

			$('#hiddenAksiGolonganPegawai').val('create');
			$('#inputTanggalDitetapkanGolonganPegawai').val(getServerDate());
			$('#inputTanggalDitetapkanSKKenaikanPangkat').val(getServerDate());
			$('#inputStatusPegawaiKodeSKKenaikanPangkat').val(status_pegawai_kode_global);
			$('#inputStatusPegawaiTextSKKenaikanPangkat').val(status_pegawai_global);

			$('#btnBatalGolonganPegawai').prop('disabled', true);
			$('#btnUbahGolonganPegawai').prop('disabled', true);
			$('#btnSimpanGolonganPegawai').prop('disabled', true);
		}

		function initTableGolonganPegawai() {
			$htContentGolonganPegawai.handsontable({
				data: [],
				readOnly: true,
				startRows: 1,
				height: 293,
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
					TGL_TMT: null,
					MASA_JABATAN: null,
					GOLONGAN_KODE: null,
					GOLONGAN_TEXT: null,
					STATUS_AKTIF: 'false',
					EDITABLE_ROW: false,
					TGL_DITETAPKAN_SK: null,
					GAJI: null,
					PEJABAT_DALAM_TTD: null,
					PEJABAT_LUAR_TTD: null,
					NO_SK: null,
					FILE_SK_GOLONGAN_PEGAWAI: null,
					FILE_NOTA_BKN: null,
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>TMT</b>',
					'<b>NO SK</b>',
					'<b>MASA JABATAN</b>',
					'<b>GOLONGAN</b>',
					'<b>STATUS PEGAWAI</b>',
					'<b>TGL DITETAPKAN SK</b>',
					'<b>GAJI</b>',
					'<b>VERIFIKASI</b>',
					'<b>JENIS FILE SK</b>',
					'<b>FILE SK</b>',
					'<b>FILE NOTA BKN</b>',
					'<b>HAPUS</b>',
				],
				columns: [
					{
						data: 'TGL_TMT',
						type: 'text',
						readOnly: true
					},
					{
						data: 'NO_SK',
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
					{
						data: 'STATUS_PEGAWAI_TEXT',
						type: 'text',
						readOnly: true
					},
					{
						data: 'TGL_DITETAPKAN_SK',
						type: 'text',
						readOnly: true
					},
					{
						data: 'GAJI',
						type: 'text',
						align: 'right',
						readOnly: true
					},
					{
						data: 'VERIF',
						type: 'text',
						readOnly: true
					},
					{
						data: 'JENIS_FILE_SK_TEXT',
						type: 'text',
						readOnly: true
					},
					{
						data: 'FILE_SK_GOLONGAN_PEGAWAI',
						type: 'text',
						readOnly: true
					},
					{
						data: 'FILE_NOTA_BKN',
						type: 'text',
						readOnly: true
					},
					{
						data: 'HAPUS',
						type: 'text',
						readOnly: true
					},
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRenderGolonganPegawai;
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					<?php
						if(!isset($tabSkKenaikanPangkat)){
							echo 'afterSelectionEndGolonganPegawai(row, col, row2, col2)';
						}
						elseif($tabSkKenaikanPangkat){
							echo 'afterSelectionEndGolonganPegawai(row, col, row2, col2)';
						}
					?>
				}
			});
			$htInstanceGolonganPegawai = $htContentGolonganPegawai.handsontable('getInstance');
		}

		// RENDER HANDS ON TABLE
		function tabelRenderGolonganPegawai(instance, td, row, col, prop, value, cellProperties) {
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
			if (data.STATUS_AKTIF == 'true') {
				td.style.backgroundColor = '#0fe09a';
			} 
			else{
				td.style.backgroundColor = '#e3b7eb';
			}

			if (prop == 'FILE_SK_GOLONGAN_PEGAWAI') {
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat Berkas';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning');
			}
			if (prop == 'FILE_NOTA_BKN') {
				var $icon = '<i class="fa fa-lg fa-file-text-o"></i> Lihat';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-warning');
			}			
			if (prop == 'VERIF') {
				if(data.VERIF == 'true'){
					var $icon = '<i class="fa fa-lg fa-undo"></i> Unverif';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-danger');
				}
				else{
					var $icon = '<i class="fa fa-lg fa-check-square-o"></i> Verifikasi';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-primary');
				}
			}

			<?php

				if(!isset($tabSkKenaikanPangkat) OR $tabSkKenaikanPangkat === TRUE){
			?>
					if(prop == 'HAPUS'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
					}
			<?php
				}
				else{
			?>
					if(prop == 'HAPUS'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
					}
			<?php
				}
			?>

			$(td).on('click', function (event) {
				var selectedCell = $htInstanceGolonganPegawai.getSelected();
				var selectedRow = selectedCell[0];
				var selectedCol = selectedCell[1];
				var selectedProp = instance.colToProp(selectedCol);
				var selectedData = $htInstanceGolonganPegawai.getDataAtRow(selectedRow);
				var idTrans = selectedData.ID;

				if(selectedProp == 'FILE_SK_GOLONGAN_PEGAWAI') {
					var params = '';
					params += 'idTrans=' + idTrans;
					
					window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSKKenaikanPangkat'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				}
				else if(selectedProp == 'FILE_NOTA_BKN') {
					var params = '';
					params += 'idTrans=' + idTrans;
					
					window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileNotaBkn'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
				}
				else if(selectedProp == 'VERIF') {
					$.ajax({
						url: '<?php echo site_url('sdm/trans_penugasan_pegawai/verifGolonganPegawai') ?>',
						type: 'post',
						dataType: 'json',
						data: {
							idTrans: idTrans,
							kodePegawai: $('#hiddenKodePegawai').val()

						},
						beforeSend: function (jqXHR) {
							showLoadingNotification('Sedang memverifikasi. Mohon tunggu.');
						},
						success: function(response) {
							bootbox.alert(response['msg']);
							if(response['status'] == 1){
								$htInstanceGolonganPegawai.loadData(response['dataHistoryGolonganPegawai']);
								initFormGolonganPegawai();
							}
						},
						error: function (jqXHR) {
						},
						complete: function (jqXHR) {
							hideLoadingNotification();
						}
					});
				}
				else if(selectedProp == 'HAPUS'){
					<?php
						if(!isset($tabSkKenaikanPangkat) OR $tabSkKenaikanPangkat === TRUE){
					?>
					bootbox.confirm("Apakah yakin akan menghapus?", function(result){ 
					    if(result){
					    	$.ajax({
								url: '<?php echo site_url('sdm/trans_penugasan_pegawai/deleteDataGolonganPegawai') ?>',
								type: 'post',
								dataType: 'json',
								data: {
									idTrans : idTrans,
									kodePegawai: $('#hiddenKodePegawai').val()
								},
								beforeSend: function (jqXHR) {
									showLoadingNotification('Sedang menghapus. Mohon tunggu.');
								},
								success: function(response) {
									bootbox.alert(response['msg']);
									if(response['status']){
										$htInstanceGolonganPegawai.loadData(response['dataHistoryGolonganPegawai']);
										initFormGolonganPegawai();
									}
								},
								error: function (jqXHR) {
								},
								complete: function (jqXHR) {
									hideLoadingNotification();
								}
							});
					    } 
					});
					<?php
						}
					?>
				}
				event.stopImmediatePropagation();
			});
		}

		function afterSelectionEndGolonganPegawai(row, col, row2, col2) {

			// STRICT: multiSelect must be turned OFF (set to FALSE)
			idTrans = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'ID');
			tglTmt = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'TGL_TMT');
			golonganKode = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'GOLONGAN_KODE');
			statusAktif = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'STATUS_AKTIF');
			masaJabatan = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'MASA_JABATAN');
			editableRow = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'EDITABLE_ROW');

			tglDitetapkanSk = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'TGL_DITETAPKAN_SK');
			gaji = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'GAJI');
			pejabatDalamTTD = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'PEJABAT_DALAM_TTD');
			pejabatLuarTTD = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'PEJABAT_LUAR_TTD');
			pejabatDalamTTDText = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'PEJABAT_DALAM_TTD_TEXT');
			pejabatLuarTTDText = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'PEJABAT_LUAR_TTD_TEXT');
			noSK = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'NO_SK');

			jenisFileSkSdm = $htInstanceGolonganPegawai.getDataAtRowProp(row, 'JENIS_FILE_SK');

			if (pejabatLuarTTD != null) {
				$('#SKKenaikanPangkatJenisPejabatLuar').prop('checked', true);
			} else {
				$('#SKKenaikanPangkatJenisPejabatDalam').prop('checked', true);
			}

			if(pejabatDalamTTD != null){
				$pejabatPenandaTanganSKKenaikanPangkat.select2('data', {id: pejabatDalamTTD, text: pejabatDalamTTDText});
			}
			else{
				$pejabatPenandaTanganSKKenaikanPangkat.select2('data', {id: pejabatLuarTTD, text: pejabatLuarTTDText});
			}

			if(pejabatDalamTTDText != ''){
				$('#hiddenJabatanTextSKKenaikanPangkat').val(pejabatDalamTTDText);
			}
			else{
				$('#hiddenJabatanTextSKKenaikanPangkat').val(pejabatLuarTTDText);
			}

			$('#inputTanggalDitetapkanSKKenaikanPangkat').val(tglDitetapkanSk);

			$('#inputJenisFileSkSdmKenaikanPangkat').val(jenisFileSkSdm);

			disableForm('frmGolonganPegawai');

			$('#hiddenIdTransGolonganPegawai').val(idTrans);
			$('#inputTanggalDitetapkanGolonganPegawai').val(tglTmt);

			//menghitung tahun bulan masaJabatan
			if(masaJabatan == ''){
				masaJabatan = 0;
			}
			intMasaJabatan = parseInt(masaJabatan);
			if(intMasaJabatan >= 12){
				jumlahTahun  = Math.floor(intMasaJabatan / 12);
				jumlahBulan = intMasaJabatan % 12;
			}
			else{
				jumlahTahun = 0;
				jumlahBulan = intMasaJabatan;
			}
			$('#tahunMJSKKenaikanPangkat').val(jumlahTahun);
			$('#bulanMJSKKenaikanPangkat').val(jumlahBulan);

			$('#selectGolonganPegawai').val(golonganKode);

			if (statusAktif == 'true') {
				$('#radStatusAktifYaGolonganPegawai').prop('checked', true);
			} else {
				$('#radStatusAktifTidakGolonganPegawai').prop('checked', true);
			}
			$('#inputNoSKSKKenaikanPangkat').val(noSK);
			$('#inputSKKenaikanPangkatGaji').val(gaji);

			$('#btnSimpanGolonganPegawai').prop('disabled', true);
			$('#btnBatalGolonganPegawai').prop('disabled', true);
			$('#btnUbahGolonganPegawai').prop('disabled', false);
		}

		$hiddenAksiGolonganPegawai = $("#hiddenAksiGolonganPegawai");
		$pejabatPenandaTanganSKKenaikanPangkat.select2({
			minimumInputLength: 1,
			ajax: {
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/listPejabatSKKenaikanPangkat'); ?>",
				type: 'post',
				dataType: 'json',
				data: function (term, page) {
					return {
						q: term,
						jenisPejabat: $(":input[name='SKKenaikanPangkatJenisPejabat']:checked").val(),
						tglDitetapkanSK: $('#inputTanggalDitetapkanSKKenaikanPangkat').val(),
						action: $("#hiddenAksiGolonganPegawai").val()
					};
				},
				results: function (data, page) {
					return {
						results: data
					};
				}
			}
		});

		$pejabatPenandaTanganSKKenaikanPangkat.change(function (event) {
			jabatanText = $pejabatPenandaTanganSKKenaikanPangkat.select2('data').jabatanText;
			$('#hiddenJabatanTextSKKenaikanPangkat').val(jabatanText);
		});

		$(":input[name='SKKenaikanPangkatJenisPejabat']").on('change', function () {
			$pejabatPenandaTanganSKKenaikanPangkat.select2("val", "");
			$('#hiddenJabatanTextSKKenaikanPangkat').val('');
		});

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
					'<b>SPESIALIS/PROFESI</b>',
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
				params.jenisKetenagakerjaan = selectedData.jenisKetenagakerjaan;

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
				historyTitleMasaAktifSipDokter(response['jumlahData']);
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
		
		function historyTitleMasaAktifSipDokter(response) {
			pilihanIjinSSK = $('input[name="pilihanIjinSSK"]:checked').val();
			if(pilihanIjinSSK == 'dokter'){
				$('h4.judulSSK').html('Daftar SIP Yang Akan Habis Masa Berlaku. (Jumlah Data: '+response+')');
			}
			else if(pilihanIjinSSK == 'perawat'){
				$('h4.judulSSK').html('Daftar SIK Yang Akan Habis Masa Berlaku. (Jumlah Data: '+response+')');
			}
			else if(pilihanIjinSSK == 'nakes_lain'){
				$('h4.judulSSK').html('Daftar Ijin Nakes Yang Akan Habis Masa Berlaku (Jumlah Data: '+response+')');
			}
			else{
				$('h4.judulSSK').html('Daftar Ijin Yang Akan Habis Masa Berlaku');
			}
		}
		
		/***********************************************************************
		 * FORM SK SPK DOKTER
		 ***********************************************************************/
		$(document).on('click', '#btnBatalSpkDokter', function () {
			initFormSpkDokter();
		});

		$(document).on('click', '#btnTambahSpkDokter', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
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
							ajaxGetSubSmfByParamsSpkDokter(objParams, function(response) {
								var options = '';
								if (typeof objParams.kodeSubSmf !== 'undefined') {
									options = jsonToOptions(response.data, objParams.kodeSubSmf);
								} else {
									options = jsonToOptions(response.data);
								}
								$('#selectSubSmfSpkDokter').html(options);
							});						
						}
					},
					complete: function () {
						hideLoadingNotification();
					}
				});
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}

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

		initFormSpkDokter = function initFormSpkDokter() {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxHistorySpkDokter(kodePegawai, function (response) {
				$htInstanceSpkDokter.loadData(response);
			});
			disableForm('frmSpkDokter');
			clearForm('frmSpkDokter', '#inputTanggalDitetapkanSpkDokter, #inputTanggalAwalBerlakuSpkDokter, #inputTanggalAkhirBerlakuSpkDokter');
			resetValidationForm('frmSpkDokter');

			var kodeSmf = $('#idSmfSpkDokter').val();
			var objParams = {};
			objParams.kodeSmf = kodeSmf;
			ajaxGetSubSmfByParamsSpkDokter(objParams, function(response) {
				var options = '';
				if (typeof objParams.kodeSubSmf !== 'undefined') {
					options = jsonToOptions(response.data, objParams.kodeSubSmf);
				} else {
					options = jsonToOptions(response.data);
				}
				$('#selectSubSmfSpkDokter').html(options);
			});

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
					<?php
						if(!isset($tabSkSpkDokter)){
							echo 'onSelectSpkDokter(row, col, row2, col2)';
						}
						elseif($tabSkSpkDokter){
							echo 'onSelectSpkDokter(row, col, row2, col2)';
						}
					?>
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

			<?php

				if(!isset($tabSkSpkDokter) OR $tabSkSpkDokter === TRUE){
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
					}
			<?php
				}
				else{
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
					}
			<?php
				}
			?>

			$(td).on('click', function (e) {
				var selected = instance.getSelected();
				if(selected != undefined){
							var currentRow = selected[0]
							, currentCol = selected[1]
							, currentProp = instance.colToProp(currentCol)
							, idTrans = instance.getDataAtRowProp(currentRow, 'idTrans')
							, kodePegawai = instance.getDataAtRowProp(currentRow, 'kodePegawai')
							;

					if (currentProp == 'hapus') {
							<?php
								if(!isset($tabSkSpkDokter) OR $tabSkSpkDokter === TRUE){
							?>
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

							<?php
								}
							?>

					} else if (currentProp == 'fileSpkDokter') {
						
						var params = '';
						params += 'idTrans=' + idTrans;
						params += '&';
						params += 'kodePegawai=' + kodePegawai;
					
						window.open('<?php echo site_url('sdm/trans_penugasan_pegawai/previewFileSpkDokter'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
					}

					e.stopImmediatePropagation();
				}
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

				ajaxGetSubSmfByParamsSpkDokter(objParams, function(response) {
					var options = '';
					if (typeof objParams.kodeSubSmf !== 'undefined') {
						options = jsonToOptions(response.data, objParams.kodeSubSmf);
					} else {
						options = jsonToOptions(response.data);
					}
					$('#selectSubSmfSpkDokter').html(options);
				});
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
			ajaxGetSubSmfByParamsSpkDokter(objParams, function(response) {
				var options = '';
				if (typeof objParams.kodeSubSmf !== 'undefined') {
					options = jsonToOptions(response.data, objParams.kodeSubSmf);
				} else {
					options = jsonToOptions(response.data);
				}
				$('#selectSubSmfSpkDokter').html(options);
			});
		});

		function ajaxGetSubSmfByParamsSpkDokter(objParams, callback) {
			$.ajax({
				url: "<?php echo site_url('sdm/trans_penugasan_pegawai/getSubSmfByParams'); ?>",
				type: 'get',
				dataType: 'json',
				data: objParams,
				beforeSend: function () {
					showLoadingNotification("Sedang mengambil data. Mohon tunggu..");
					$('#selectSubSmfSpkDokter').empty();
				},
				success: callback,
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
			id = $(this).prop('id');
			loadTabsWhenShown(id);
		});

		$('.numeric-masked').inputmask('integer');
		// $('.decimal-masked').inputmask('decimal');
		$(".currency-masked").inputmask('decimal', {
			'alias': 'numeric',
			'groupSeparator': '.',
			'autoGroup': true,
			'digits': 2,
			'radixPoint': ",",
			'digitsOptional': true,
			'allowMinus': false,
			// 'prefix': 'Rp ',
			'placeholder': ''
		});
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
					<?php
						if(!isset($tabTargetSkor)){
							echo 'afterSelectionEndTargetSkor(row, col, row2, col2)';
						}
						elseif($tabTargetSkor){
							echo 'afterSelectionEndTargetSkor(row, col, row2, col2)';
						}
					?>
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

		initFormTargetSkor = function initFormTargetSkor() {
			var kodePegawai = $('#hiddenKodePegawai').val();
			ajaxDataTargetSkor(kodePegawai, function (response) {
				if (response.data) {
					$htInstanceTargetSkor.loadData(response.data);
				} else {
					$htInstanceTargetSkor.loadData([]);
				}
			});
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
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				enableForm('frmTargetSkor');
				clearForm('frmTargetSkor');
				resetValidationForm('frmTargetSkor');

				$('#hiddenIdTransTargetSkor').val('');
				$('#statusAktifYaTargetSkor').prop('checked', true);

				$('#btnTambahTargetSkor').prop('disabled', true);
				$('#btnUbahTargetSkor').prop('disabled', true);
				$('#btnSimpanTargetSkor').prop('disabled', false);
				$('#btnBatalTargetSkor').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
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
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/load_data_target_skor'); ?>',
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

		/***********************************************************************
		 * FORM UPLOAD DOKUMEN
		 ***********************************************************************/
		$(document).on('click', '#btnBatalUploadDokumen', function () {
			initFormUploadDokumen();
		});

		$(document).on('click', '#btnTambahUploadDokumen', function () {
			var kodePegawai = $('#hiddenKodePegawai').val();
			if(kodePegawai != ''){
				enableForm('frmUploadDokumen');
				clearForm('frmUploadDokumen');
				resetValidationForm('frmUploadDokumen');

				$('#btnUbahUploadDokumen').prop('disabled', true);
				$('#btnSimpanUploadDokumen').prop('disabled', false);
				$('#btnBatalUploadDokumen').prop('disabled', false);
				$('#btnTambahUploadDokumen').prop('disabled', false);
			}
			else{
				bootbox.alert("Pilih Pegawai Terlebih Dahulu");
			}
		});

		$(document).on('click', '#btnUbahUploadDokumen', function () {
			enableForm('frmUploadDokumen');

			$('#btnUbahUploadDokumen').prop('disabled', true);
			$('#btnSimpanUploadDokumen').prop('disabled', false);
			$('#btnBatalUploadDokumen').prop('disabled', false);
			$('#btnTambahUploadDokumen').prop('disabled', false);
		});

		$(document).on('click', '#btnSimpanUploadDokumen', function () {
			if ($('#frmUploadDokumen').valid()) {
				if($('#hiddenIdUploadDokumen').val() == '' && $('#inputFileUploadDokumen').get(0).files.length === 0){
					bootbox.alert('Untuk penambahan dokumen, kolom file harus diisi. File boleh kosong saat ubah.');
				}
				else{
					simpanUploadDokumen();
				}
			}
		});

		function simpanUploadDokumen() {
				var link = $('#frmUploadDokumen').parent().attr('id');
				var kodePegawai = $('#hiddenKodePegawai').val();
				var form = $('#frmUploadDokumen')[0];
				var data = new FormData(form);

				data.append('kodePegawai', kodePegawai);
				data.append('link', link);
				$.ajax({
					url: '<?php echo site_url('sdm/trans_penugasan_pegawai/simpanDataUploadDokumen'); ?>',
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
							initFormUploadDokumen();
							$htInstanceUploadDokumen.loadData(response.dataHistoryUploadDokumen);
						}
						bootbox.alert(response.msg);
					},
					error: function (jqXHR) {
						console.log(jqXHR);
						bootbox.alert('Terjadi Kesalahan Dengan Pesan Error : '+jqXHR.responseText);
					},
					complete: function (jqXHR) {
						hideLoadingNotification();
					}
				});
		}

		initFormUploadDokumen = function initFormUploadDokumen() {
			ajaxHistoryUploadDokumen(kodePegawai, function (response) {
				$htInstanceUploadDokumen.loadData(response.dataHistoryUploadDokumen);
			});
			disableForm('frmUploadDokumen');
			clearForm('frmUploadDokumen');
			resetValidationForm('frmUploadDokumen');

			$('#btnBatalUploadDokumen').prop('disabled', true);
			$('#btnUbahUploadDokumen').prop('disabled', true);
			$('#btnSimpanUploadDokumen').prop('disabled', true);
			$('#btnTambahUploadDokumen').prop('disabled', false);
		}

		/*==========================================
		+	titleborder uploadDokumen								
		============================================*/
		
		function initTableUploadDokumen() {
			$htContentUploadDokumen.handsontable({
				data: [],
				readOnly: true,
				startRows: 1,
				// width: '100%',
				height: 500,
				wordWrap: true,
  				autoRowSize: true,
				currentRowClassName: 'currentRow',
				scrollH: 'scroll',
				scrollV: 'scroll',
				stretchH: 'all',
				stretchV: 'all',
				rowHeaders: true,
				multiSelect: false,
				fillHandle: false,
				removeRowPlugin: true,
				enterMoves: {row: 0, col: 1},
				enterBeginsEditing: false,
				dataSchema: {
					id: null,
					nama_file: null,
					id_jenis_file: null,
					jenis_file: null,
					status_verif: null,
					tgl_upload: null,
					//img_src: null,
					keterangan: null,
				},
				//colWidths: [5, 15, 8, 8],
				colHeaders: [
					'<b>PREVIEW</b>',
					'<b>JENIS FILE</b>',
					'<b>KETERANGAN</b>',
					'<b>STATUS VERIF</b>',
					'<b>TGL UPLOAD</b>',
					'<b>AKSI</b>',
					'<b>HAPUS</b>',
				],
				columns: [
					{
						data: 'preview',
						type: 'text',
						readOnly: true
					},
					{
						data: 'jenis_file',
						type: 'text',
						readOnly: true
					},
					{
						data: 'keterangan',
						type: 'text',
						readOnly: true
					},
					{
						data: 'status_verif',
						type: 'text',
						readOnly: true
					},
					{
						data: 'tgl_upload',
						type: 'text',
						readOnly: true
					},
					{
						data: 'aksi',
						type: 'text',
						readOnly: true
					},
					{
						data: 'hapus',
						type: 'text',
						readOnly: true
					},
				],
				cells: function (row, col, prop) {
					this.renderer = tabelRenderUploadDokumen;
				},
				afterSelectionEnd: function (row, col, row2, col2) {
					<?php
						if(!isset($tabUploadDokumen)){
							echo 'afterSelectionEndUploadDokumen(row, col, row2, col2)';
						}
						elseif($tabUploadDokumen){
							echo 'afterSelectionEndUploadDokumen(row, col, row2, col2)';
						}
					?>
				}
			});
			$htInstanceUploadDokumen = $htContentUploadDokumen.handsontable('getInstance');
		}

		function tabelRenderUploadDokumen(instance, td, row, col, prop, value, cellProperties) {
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

			idTrans = data.id;

			if(prop == 'nama_file'){

			}

			if(prop == 'status_verif'){
				if(data.status_verif == 1){
					var $icon = '<span class="glyphicon glyphicon-ok"></span> verif';
					$(td).empty().append($icon);
					$(td).css({'text-align': 'center'});
				}
				else{
					var $icon = '<span class="glyphicon glyphicon-ok"></span> belum verif';
					$(td).empty().append($icon);
					$(td).css({'background-color':'rgb(218, 79, 73)', 'color':'#ffffff', 'text-align': 'center'});
				}
			}

			if(prop == 'preview'){
				// $(td).empty().append('<img style="overflow:hidden; max-width:70px;" height="75px" src="data:image/png;base64,'+data.img_src+'"/>');
				// $(td).css({'cursor': 'pointer', 'text-align': 'center'});
				// $(td).addClass('');
				var $icon = '<i class="fa fa-lg fa-eye"></i> Lihat File';
				$(td).empty().append($icon);
				$(td).css({'cursor': 'pointer', 'text-align': 'center'});
				$(td).addClass('btn-success');
			}
			if(prop == 'aksi'){
				if(data.status_verif == 1){
					var $icon = 'Sudah Verif';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-danger');
				}
				else if(data.status_verif == 0){
					var $icon = '<i class="fa fa-lg fa-check-square-o"></i> Verifikasi';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-primary');
				}
				else{
					var $icon = 'Tidak Diketahui';
					$(td).empty().append($icon);
					$(td).css({'cursor': 'pointer', 'text-align': 'center'});
					$(td).addClass('btn-warning');
				}
			}
			<?php
				if(!isset($tabUploadDokumen) OR $tabUploadDokumen === TRUE){
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'cursor': 'pointer', 'text-align': 'center'});
						$(td).addClass('btn-danger');
					}
			<?php
				}
				else{
			?>
					if(prop == 'hapus'){
						var $icon = '<i class="fa fa-lg fa-file-trash-o"></i> Hapus';
						$(td).empty().append($icon);
						$(td).css({'background-color':'#eeeeee', 'color':'#868686','cursor': 'no-drop', 'text-align': 'center'});
					}
			<?php
				}
			?>

			$('#htContentUploadDokumen td').on('click', function(e) {
				var selected = instance.getSelected();
				if(selected != undefined){
					var currentRow = selected[0]
					, currentCol = selected[1]
					, currentProp = instance.colToProp(currentCol)
					, idTrans = instance.getDataAtRowProp(currentRow, 'id')
					, verif = instance.getDataAtRowProp(currentRow, 'verif')
					, status_verif = instance.getDataAtRowProp(currentRow, 'status_verif')
					, namaFile = instance.getDataAtRowProp(currentRow, 'nama_file')
					, kodePegawai = $('#hiddenKodePegawai').val()
					//,img_src = $(this).find('img').attr('src');
					;
					if(currentProp == 'preview'){
						ekstensiFile = namaFile.split('.').pop();
						ekstensiFile = ekstensiFile.toLowerCase();
						listEkstensiImage = ["png", "jpg", "jpeg", "gif"];
						if(ekstensiFile == 'pdf'){
							var params = '';
							params+='idTransUploadDokumen='+idTrans+'&mpg_kode='+kodePegawai;
							window.open('<?php echo site_url('/sdm/trans_penugasan_pegawai/viewUploadDokumen'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
						}
						else if( jQuery.inArray(ekstensiFile, listEkstensiImage) !== -1 ){/* == -1 berarti false di jQuery.inArray*/
							// $('#mdlPreviewUploadDokumen .modal-body img.img-responsive').attr('src', img_src);
							// $('#mdlPreviewUploadDokumen').modal('show');
							var params = '';
							params+='idTransUploadDokumen='+idTrans+'&mpg_kode='+kodePegawai;
							window.open('<?php echo site_url('/sdm/trans_penugasan_pegawai/viewUploadDokumen'); ?>?' + params , "Preview", "width=800 height=1000,top=50,left=50,toolbars=yes,scrollbars=yes,status=no,resizable=yes");
						}
						else{
							bootbox.alert('File tidak bisa dibuka, hanya support png, jpg, jpeg, gif, pdf. File ini memiliki ekstensi : '+ekstensiFile);
						}
					}

					else if(currentProp == 'aksi'){
						if(status_verif === '0'){
							bootbox.confirm("Apakah akan verifikasi "+data.nama_file+" ?", function (confirm) {
								if (confirm) {
									$.ajax({
										url: '<?php echo site_url('sdm/trans_penugasan_pegawai/verifUploadDokumen') ?>',
										type: 'post',
										dataType: 'json',
										data: {
											idTrans: idTrans,
											kodePegawai: $('#hiddenKodePegawai').val(),
										},
										beforeSend: function (jqXHR) {
											showLoadingNotification('Sedang memverifikasi. Mohon tunggu.');
										},
										success: function(response) {
											bootbox.alert(response['msg']);
											if(response['status'] == 1){
												$htInstanceUploadDokumen.loadData(response['dataHistoryUploadDokumen']);
											}
										},
										error: function (jqXHR) {
											console.log(jqXHR);
											bootbox.alert('Terjadi Kesalahan Dengan Pesan Error : '+jqXHR.responseText);
										},
										complete: function (jqXHR) {
											hideLoadingNotification();
										}
									});
								}

							});
						}
						else if(status_verif === '1'){
							//do nothing
						}
						else{
							bootbox.alert('Status verif tidak diketahui.');
						}
					}
					else if(currentProp == 'hapus'){
	//					if(data.status_verif == 0){
							<?php
								if(!isset($tabUploadDokumen) OR $tabUploadDokumen === TRUE){
							?>
									bootbox.confirm("Apakah Anda yakin akan menghapus "+data.nama_file+" ?", function (confirm) {
										if (confirm) {
											$.ajax({
												url: '<?php echo site_url('sdm/trans_penugasan_pegawai/hapusUploadDokumen') ?>',
												type: 'post',
												dataType: 'json',
												data: {
													idTrans: idTrans,
													kodePegawai: $('#hiddenKodePegawai').val()
												},
												beforeSend: function (jqXHR) {
													showLoadingNotification('Sedang memverifikasi. Mohon tunggu.');
												},
												success: function(response) {
													bootbox.alert(response['msg']);
													if(response['status'] == 1){
														$htInstanceUploadDokumen.loadData(response['dataHistoryUploadDokumen']);
													}
												},
												error: function (jqXHR) {
													console.log(jqXHR);
													bootbox.alert('Terjadi Kesalahan Dengan Pesan Error : '+jqXHR.responseText);
												},
												complete: function (jqXHR) {
													hideLoadingNotification();
												}
											});
										}

									});
							<?php
								}
							?>
	//					}
	//					else if(data.status_verif == 1){
	//						//do nothing
	//					}
	//					else{
	//						bootbox.alert('Status verif tidak diketahui.');
	//					}
					}
					e.stopImmediatePropagation();
				}
			});
		}

		function afterSelectionEndUploadDokumen(row, col, row2, col2){
			var idTrans = $htInstanceUploadDokumen.getDataAtRowProp(row, 'id');
			var jenis_file = $htInstanceUploadDokumen.getDataAtRowProp(row, 'jenis_file');
			var id_jenis_file = $htInstanceUploadDokumen.getDataAtRowProp(row, 'id_jenis_file');
			var keterangan = $htInstanceUploadDokumen.getDataAtRowProp(row, 'keterangan');

			$('#hiddenIdUploadDokumen').val(idTrans);
			$('#selectJenisFileUploadDokumen').val(id_jenis_file);
			$('#KeteranganFileUploadDokumen').val(keterangan);

			$('#btnTambahUploadDokumen').prop('disabled', false);
			$('#btnUbahUploadDokumen').prop('disabled', false);
			$('#btnSimpanUploadDokumen').prop('disabled', true);
			$('#btnBatalUploadDokumen').prop('disabled', true);
		}

		ajaxHistoryUploadDokumen = function ajaxHistoryUploadDokumen(kodePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataHistoryUploadDokumen') ?>',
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

		function viewUploadDokumenByImg(){

		}

		/*==========================================
		+	EOL uploadDokumen								
		============================================*/

		function setDataPegawai(params) {
			var kodePegawai = params.kodePegawai;
			var handkey = params.handkey;
			var status_pegawai = params.status_pegawai;
			var status_pegawai_kode = params.status_pegawai_kode;
			var nip = params.nip;
			var nama = params.nama;
			var jenisKelamin = params.jenisKelamin;
			var pangkat = params.pangkat;
			var golongan = params.golongan;
			var tempatLahir = params.tempatLahir;
			var tanggalLahir = params.tanggalLahir;
			var noHp = params.noHp;
			var noTelp = params.noTelp;
			var tipePegawai = params.tipePegawai;
			var jenisKetenagakerjaan = params.jenisKetenagakerjaan;
			var mstUnitKode = params.mstUnitKode;
			var mstUnitText = params.mstUnitText;

			$('#hiddenTipePegawai').val(tipePegawai);
			$('#hiddenJenisKetenagakerjaan').val(jenisKetenagakerjaan);
			$('#hiddenKodePegawai').val(kodePegawai);

			// reset upload file foto
			$('#btnBrowse').val('');
			
			$('#nipHandkey').html(nip+' / '+handkey);
			//$('#handkey').html(handkey);
			$('#nama').html(nama);
			$('#ttl').html(tempatLahir+' / '+tanggalLahir);
			if(jenisKelamin == 'L'){
				$('#jenis_kelamin').html('LAKI-LAKI');
			}
			if(jenisKelamin == 'P'){
				$('#jenis_kelamin').html('PEREMPUAN');
			}
			$('#status').html(status_pegawai);
			$('#no_hp').html(noHp+' / '+noTelp);
			$('#status_golongan').html(status_pegawai+' / '+golongan);
			$('#mst_unit').html(mstUnitText);
			// load history penugasan

			ajaxLoadDataPegawaiByKodePegawai(kodePegawai);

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
			initFormDataKeluargaPegawai();
			ajaxHistoryDataKeluargaPegawai(kodePegawai, function (response) {
				$htInstanceDataKeluargaPegawai.loadData(response.dataKeluargaPegawai);
			});
			// load history penghargaan pegawai
			initFormPenghargaanPegawai();
			ajaxHistoryPenghargaanPegawai(kodePegawai, function (response) {
				$htInstancePenghargaanPegawai.loadData(response.dataHistoryPenghargaanPegawai);
			});
			// load history kredensial pegawai
			initFormKredensialPegawai();
			ajaxHistoryKredensialPegawai(kodePegawai, function (response) {
				$htInstanceKredensialPegawai.loadData(response.dataHistoryKredensialPegawai);
			});
			// load history upload dokumen
			initFormUploadDokumen();
			ajaxHistoryUploadDokumen(kodePegawai, function (response) {
				$htInstanceUploadDokumen.loadData(response.dataHistoryUploadDokumen);
			});
			// load history penilaian kinerja
			initFormPenilaianKinerjaPegawai();
			ajaxHistoryPenilaianKinerjaPegawai(kodePegawai, function (response) {
				$htInstancePenilaianKinerja.loadData(response.data);
			});
			initFormPelatihanPegawai();
			ajaxHistoryPelatihanPegawai(kodePegawai, function (response) {
				$htInstancePelatihanPegawai.loadData(response.data);
			});
			// load history perubahan status pegawai
			initFormStatusPegawai();
			ajaxHistoryPerubahanStatusPegawai(kodePegawai, function (response) {
				$htInstancePerubahanStatusPegawai.loadData(response.data);
				// console.log('load history perubahan status pegawai');
			});
			initFormPembinaanPegawai();
			ajaxHistoryPembinaanPegawai(kodePegawai, function (response) {
				$htInstancePembinaanPegawai.loadData(response.dataHistoryPembinaanPegawai);
				var $trBody = '<tr>'+
				      '<td colspan="6" style="text-align:center;"><i>Belum ada data evaluasi.</i></td>'+ 
				    '</tr>';
				$('#tblEvaluasiPembinaanPegawai tbody').html($trBody); //ada di file view_frm_pembinaan_pegawai
			});
			initFormKGB();
			ajaxHistoryKGB(kodePegawai, function (response) {
				$htInstanceKGB.loadData(response.dataHistoryKGB);
				// console.log('load history perubahan status pegawai');
			});
			initFormPAK();
			ajaxHistoryPAK(kodePegawai, function (response) {
				$htInstancePAK.loadData(response.dataHistoryPAK);
				// console.log('load history perubahan status pegawai');
			});
			ajaxHistoryPemeriksaanPegawai(kodePegawai);
			ajaxHistoryPemeriksaanLuarPegawai(kodePegawai);
			initFormPenilaianAkhlakPegawai();
			ajaxHistoryPenilaianAkhlakPegawai(kodePegawai, function (response) {
				$htInstancePenilaianAkhlakPegawai.loadData(response.data);
			});
		}

		function setLeftMenu(tipePegawai, callback) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/setLeftMenu') ?>',
				type: 'post',
				//dataType: 'json',
				data: {
					tipePegawai: tipePegawai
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

		function initDataPegawai(params) {
			kodePegawai = params.kodePegawai;
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/setLeftMenu') ?>',
				type: 'post',
				//dataType: 'json',
				data: {
					tipePegawai: params.tipePegawai, REF_JNS_TNGKRJ_RJKTK_KODE: params.jenisKetenagakerjaan 
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
					disableForm('frmMstPegawai');
						$('#btnSimpanDataIndukPegawai').prop('disabled', true);
						$('#btnUbahDataIndukPegawai').prop('disabled', true);
						$('#btnBatalDataIndukPegawai').prop('disabled', true);
				},
				success: function(response) {
					$(".superSaiya").empty();
					$(".superSaiya").append(response);
					setDataPegawai(params);

					//activate data induk pegawai after load
					$('#tabContent').find('.tab-pane.active').removeClass('active');
					$('#tabContent').find('#dataIndukPegawai').addClass('active');
					//activate data induk pegawai on left menu
					$('#tabSonGoKu').find('#tabDataIndukPegawai').parent().addClass('active');

					/*fungsi on shown ini udah ada, tpi tetep harus diload ulang.*/
					$('a[data-toggle="tab"]').on('shown', function () {
						id = $(this).prop('id');
						loadTabsWhenShown(id);
					});
					
					$('#mdlCariDataPegawai').modal('hide');
					refreshFoto(kodePegawai);
					refreshFoto2(kodePegawai);

				},
				error: function (jqXHR, textStatus, errorThrown) {
					$('#result').html('<p>status code: '+jqXHR.status+'</p><p>errorThrown: ' + errorThrown + '</p><p>jqXHR.responseText:</p><div>'+jqXHR.responseText + '</div>');
					errorMsg = "Terjadi kesalahan saat mengambil menu kiri. Status Kode : "+jqXHR.status+" Pesan : "+jqXHR.responseText; 
					bootbox.alert(errorMsg);
					hideLoadingNotification();
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			}).promise().done(function(){
	    		if(params.fromNotifDoubleBeririsan != undefined){
					$('#mdlNotifDoubleBeririsan').modal('hide');
					if(params.fromNotifDoubleBeririsan == 'spkSpkk'){
						//activate after load
						$('#tabContent').find('.tab-pane.active').removeClass('active');
						$('#tabContent').find('#skKetenagakerjaan').addClass('active');
						//activate on left menu
						$('#tabSonGoKu li.active').removeClass('active');
						$('#tabSonGoKu').find('#tabSkKetenagakerjaan').parent().addClass('active');
					}
					if(params.fromNotifDoubleBeririsan == 'kenaikanPangkat'){
						//activate after load
						$('#tabContent').find('.tab-pane.active').removeClass('active');
						$('#tabContent').find('#skKenaikanPangkat').addClass('active');
						//activate on left menu
						$('#tabSonGoKu li.active').removeClass('active');
						$('#tabSonGoKu').find('#tabSkKenaikanPangkat').parent().addClass('active');
					}
					if(params.fromNotifDoubleBeririsan == 'sipSik'){
						//activate after load
						$('#tabContent').find('.tab-pane.active').removeClass('active');
						$('#tabContent').find('#skSipDokter').addClass('active');
						//activate on left menu
						$('#tabSonGoKu li.active').removeClass('active');
						$('#tabSonGoKu').find('#tabSkSipDokter').parent().addClass('active');
					}
					if(params.fromNotifDoubleBeririsan == 'str'){
						//activate after load
						$('#tabContent').find('.tab-pane.active').removeClass('active');
						$('#tabContent').find('#strPegawai').addClass('active');
						//activate on left menu
						$('#tabSonGoKu li.active').removeClass('active');
						$('#tabSonGoKu').find('#tabStrPegawai').parent().addClass('active');
					}
	    		}
	    	});			

			// setLeftMenu(params.tipePegawai, function(response) {
			// 	varLeftMenu = response;
			// 	setDataPegawai(params);
			// 	$(".menuLeft").empty();
			// 	$(".menuLeft").append(varLeftMenu);
			// 	// RE-INITIATE GLOBAL VARS
			// 	$('#mdlCariDataPegawai').modal('hide');
			// 	refreshFoto(kodePegawai);
			// });
		}

		function initNotifDoubleBeririsan(){
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/cekNotifDoubleBeririsan') ?>',
				type: 'post',
				dataType: 'json',
				data: {
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang menyiapkan data. Mohon tunggu.');
				},
				success: function(response) {
					$('#tbNotifDoubleBeririsanSPKSPKK').empty();
					if(response.spkspkk != ''){
						$('#wNotifDoubleSPKSPKK').show();
						$('#tbNotifDoubleBeririsanSPKSPKK').append(response.spkspkk);
					}
					$('#tbNotifDoubleBeririsanKenaikanPangkat').empty();
					if(response.kenaikanPangkat){
						$('#wNotifDoubleKenaikanPangkat').show();
						$('#tbNotifDoubleBeririsanKenaikanPangkat').append(response.kenaikanPangkat);
					}
					$('#tbNotifDoubleBeririsanSipSik').empty();
					if(response.sipSik){
						$('#wNotifDoubleSipSik').show();
						$('#tbNotifDoubleBeririsanSipSik').append(response.sipSik);
					}
					$('#tbNotifDoubleBeririsanStr').empty();
					if(response.str){
						$('#wNotifDoubleStr').show();
						$('#tbNotifDoubleBeririsanStr').append(response.str);
					}

					if(response.spkspkk != '' || response.kenaikanPangkat != '' || response.sipSik != '' || response.str != ''){
						$('#mdlNotifDoubleBeririsan').modal('show');
					}
				},
				error: function (jqXHR) {
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		}

	}); // end of document ready EOL $(document).ready(function

</script> 
<script>



		function ajaxLoadDataPegawaiByKodePegawai(kode_pegawai) {
			$.ajax({
				url: '<?php echo site_url('sdm/trans_penugasan_pegawai/loadDataPegawaiByKodePegawaiDIP'); ?>',
				type: 'post',
				dataType: 'json',
				data: {
					kodePegawai: kode_pegawai
				},
				beforeSend: function (jqXHR) {
					showLoadingNotification('Sedang meminta data dari server. Mohon tunggu.');

					clearForm('frmMstPegawai', 'input[type="hidden"], input[type="radio"], #inputPetugas');
					$('#imgTtd').prop('src', '');
					$('#imgParaf').prop('src', '');
				},
				success: function (response) {
					setFormDataIndukPegawai(response);
				},
				error: function (jqXHR) {
					console.log(jqXHR.statusText);
				},
				complete: function (jqXHR) {
					hideLoadingNotification();
				}
			});
		}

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
			$('#' + container).find('input, select, textarea').not(notSelector).each(function (i, val) {
				$(this).prop('disabled', false);
			});
		}

		function disableForm(container) {
			$('#' + container).find('input, select, textarea').each(function (i, val) {
				$(this).prop('disabled', true);
			});
		}

		function clearForm(container, notSelector) {
			$('#' + container).find('input, hidden, select, textarea').not(notSelector).each(function (i, val) {
				$this = $(this);
				if ($this.prop('tagName').toLowerCase() == 'select') {
					$this.val($(this).find('option').eq(0).val());
				} else if ($this.prop('tagName').toLowerCase() == 'input') {
					if ($this.prop('type').toLowerCase() == 'text' || $this.prop('type').toLowerCase() == 'file' || $this.prop('type').toLowerCase() == 'hidden'  || $this.prop('type').toLowerCase() == 'number') {
						$this.val('');
					}
				}
				else{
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
			function jsonToOptions(objData, selectedVal, params) {
				var opt = '';

				var keyId = 'id';
				var keyText = 'text';
				
				if(typeof params !== 'undefined') {
					if(typeof params.keyValueDef !== 'undefined') {
						keyId = params.keyValueDef.id;
						keyText = params.keyValueDef.text;
					
					}
					
					if(typeof params.emptyFirstOption !== 'undefined' && params.emptyFirstOption) {
						var firstOptionText = '...';
						if(typeof params.firstOptionText !== 'undefined') {
							firstOptionText = params.firstOptionText;
						}
						opt += '<option value="">' + firstOptionText + '</option>';
					}
				}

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
<script>
$(document).ready(function() {
	var canvas = $('#imgFotoPreview').get(0);
	var context = canvas.getContext('2d');
	$('#btnBrowse').on('change', function(event) {
		$('#imgFotoPreview').show();
		var file = this.files[0];
		var reader = new FileReader();
		reader.onload = function(evt) {
		var img = new Image();
		img.onload = function() {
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
			context.font="15px verdana";
			context.fillStyle='rgba(255,255,255,0.5)';
			context.fillText('PREVIEW',10,20);
			context.fillStyle='rgba(0,0,0,0.5)';
			context.fillText('PREVIEW',10,110);
			var pngUrl = canvas.toDataURL();
		}
		img.src = evt.target.result;
		}
		reader.readAsDataURL(file);
	});

	$('#btnUploadFotoProfil').on('click', function() {
		let $frmMstPegawai = $('#frmFotoProfil');
		let form = $frmMstPegawai[0];
		let data = new FormData(form);

		let kodePegawai = $('#hiddenKodePegawai').val();

		if(!kodePegawai) {
			bootbox.alert("Belum ada pegawai yang dipilih.");
			return false;
		}
		data.append('kodePegawai', kodePegawai);


		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/uploadFotoProfil') ?>',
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
				if (response.status) {
					$('#btnBrowse').val('');
					refreshFoto(kodePegawai);
				}

				bootbox.alert(response.msg);
			},
			error: function (xhr) {
				bootbox.alert('Foto pegawai belum berhasil disimpan.');
			},
			complete: function (jqXHR) {
				hideLoadingNotification();
			}
		});
	});


	var canvas2 = $('#imgFotoPreview2').get(0);
	var context2 = canvas2.getContext('2d');
	$('#btnBrowse2').on('change', function(event) {
		$('#imgFotoPreview2').show();
		var file = this.files[0];
		var reader = new FileReader();
		reader.onload = function(evt) {
		var img = new Image();
		img.onload = function() {
			var width = canvas2.width;
			var height = canvas2.height;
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
			context2.clearRect(0, 0, canvas2.width, canvas2.height);
			context2.drawImage(this, x, y, new_width, new_height);
			context2.font="15px verdana";
			context2.fillStyle='rgba(255,255,255,0.5)';
			context2.fillText('PREVIEW',10,20);
			context2.fillStyle='rgba(0,0,0,0.5)';
			context2.fillText('PREVIEW',10,110);
			var pngUrl = canvas2.toDataURL();
		}
		img.src = evt.target.result;
		}
		reader.readAsDataURL(file);
	});

	$('#btnUploadFotoProfil2').on('click', function() {
		let $frmMstPegawai = $('#frmFotoProfil2');
		let form = $frmMstPegawai[0];
		let data = new FormData(form);

		let kodePegawai = $('#hiddenKodePegawai').val();

		if(!kodePegawai) {
			bootbox.alert("Belum ada pegawai yang dipilih.");
			return false;
		}
		data.append('kodePegawai', kodePegawai);


		$.ajax({
			url: '<?php echo site_url('sdm/trans_penugasan_pegawai/uploadFotoProfil2') ?>',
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
				if (response.status) {
					$('#btnBrowse2').val('');
					refreshFoto2(kodePegawai);
				}

				bootbox.alert(response.msg);
			},
			error: function (xhr) {
				bootbox.alert('Foto pegawai belum berhasil disimpan.');
			},
			complete: function (jqXHR) {
				hideLoadingNotification();
			}
		});
	});

	$(document).on('click', 'button#btnBrowseBayangan', function () {

		$('#btnBrowse').val('');

		$('#btnBrowse').click(); 
	});

	$(document).on('click', 'button#btnBrowseBayangan2', function () {

		$('#btnBrowse2').val('');

		$('#btnBrowse2').click(); 
	});
});
</script>