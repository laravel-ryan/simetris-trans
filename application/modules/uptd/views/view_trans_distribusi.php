<?php echo init_bootstrap_table(); ?>
<script type="text/javascript" src="<?=base_url()?>assets/js/jquery.table.search.js"></script>
<style type="text/css">
	.uppercase {
		text-transform: uppercase;
	}
	.handsontable .currentRow {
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
		width: 100%;
	}
	h4.judul {
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}
	.input-num {
		text-align: right;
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
	
	/**********************
	 * Styles for DataTable
	 **********************/
	.ui-widget-header {
		font-weight: normal;
	}
	table.dataTable tr.odd td.sorting_1,
	table.dataTable tr.even td.sorting_1{
		background-color: inherit;
	}
	table.dataTable tr {
		cursor: pointer;
	}
	table.dataTable tr.odd {
		background-color: #eeeeee;
	}
	div.header_caption {
		text-align: center;
		font-weight: bold;
		padding: 0 5px;
		height: 30px;
		line-height: 30px;
		border-width: 0 0 1px 0;
		border-style: solid;
	}
	.dataTables_length select{
		width: 49px;
	}
	.dataTables_wrapper th {
		background-color: #f6f6f6;
		text-align: center;
	}
	.dataTable thead th {
		vertical-align: middle;
	}
	.dataTables_wrapper .dataTables_paginate .paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
		color: #333333 !important;
		border: 1px solid #cacaca;
		background-color: white;
	}
	table.dataTable td.col-center {
		text-align: center;
	}
	table.dataTable td.col-right {
		text-align: right;
	}
	table.dataTable tr.selectedRow {
		background-color: #0088CC;
	}
	/*****END OF DATATABLE\'S STYLE***/

	.modal-medium-width{
		width: 850px !important;
		/* must be half of the width */
		margin-left: -425px;
	}
	.nowrap {
		white-space: nowrap;
	}

	.input-prepend .left-col {
		margin-bottom: 2px;
		text-align: left;
	}
	.col-small {
		width: 80px !important;
	}
	.col-medium {
		width: 100px !important;
	}
	.col-large {
		width: 130px !important;
	}
	.input-prepend .checkbox {
		margin-top: 5px;
		margin-right: 7px;
		margin-left: 5px;
	}
	.input-prepend i.icon-calendar {
		margin-top: -1px;
	}
	.add-on-textarea-body {
		height: 33px;
		resize: none;
	}
	.input-prepend .add-on-textarea {
		height: 33px;
	}
	.after-fluid-area {
		margin-top: -7px;
	}
	.input-prepend .right-col {
		width: 70px;
		margin-bottom: 2px;
		text-align: left;
	}

	.col-textarea {
		height: 33px !important;
	}

	#tblHasil, #tblDataKomponenDarah {
		background-color: #FFFFFF;
		border-collapse: collapse;
	}

	#tblHasil th {
		border-bottom: 2px solid #CCC;
	}

	#tblHasil.table-bordered th, #tblHasil.table-bordered td {
		border: 1px solid #AAAAAA !important;
	}

	#tblHasil td.centered {
		text-align: center;
	}

	#formDataKomponenDarah > div{
		float: right;
		padding: 10px;;
	}

	.keterangan {
		width: 5px;
		height: 8px;
		border:  1px solid #BBBBBB;
	}

	.distribusi {
		background-color: #C3E3C4;
	}

	.retur {
		background-color: #FFEDD4;
	}

	.batal {
		background-color: #FFCECE;
	}

	#main-window-container {
		width: 70% !important;
	}

	#mdlPencarian {
		width: 55% !important;
	}
</style>
<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI DISTRIBUSI LABU DARAH</span>
</div>

<div class="row-fluid">
	<div class="btn-group">
		<button type="button" id="btnCari" class="btn btn-info"><i class="fa fa-lg fa-search"></i> Cari Data WO</button>
		<button type="button" id="btnCariDistribusi" class="btn btn-primary show-modal-search-distribusi"><i class="fa fa-lg fa-list"></i> Cari Data Distribusi</button>
		<button type="button" id="btnPermintaanAmbilDarah" class="btn btn-success show-modal-search-permintaan"><i class="fa fa-lg fa-list"></i> Permintaan Ambil Darah</button>
	</div>
</div>

<div class="row-fluid well">
	<h4>DATA WO</h4>
	<div class="row-fluid">

		<div class="span4">
			<form id="frmPasien" class="form-inline">
				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputNoPermintaan">No. Permintaan</label>
					</span>
					<input id="inputNoPermintaan" type="text" name="inputNoPermintaan" class="input-medium" readonly>
				</div>

				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputTglPermintaan">Tanggal Permintaan</label>
					</span>
					<input id="inputTglPermintaan" type="text" name="inputTglPermintaan" class="input-date" readonly>
					&nbsp;&nbsp;
					<input id="inputJamPermintaan" type="text" name="inputJamPermintaan" class="input-date" readonly>
				</div>

				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputNoRegistrasi">No. Registrasi</label>
					</span>
					<input id="inputNoRegistrasi" type="text" name="inputNoRegistrasi" class="input-medium" readonly>
				</div>

				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputNoRm">No. RM / Nama Pasien</label>
					</span>
					<input id="inputNoRm" type="text" name="inputNoRm" class="input-date" readonly>
					&nbsp;&sol;&nbsp;
					<input id="inputNamaPasien" type="text" name="inputNamaPasien" class="input-medium" readonly>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputGolDarah">Gol. Darah / Rhesus</label>
					</span>
					<?php showDropdownGolongandarah('name="inputGolDarah" id="inputGolDarah" class="input-mini" disabled'); ?>
					&nbsp;&sol;&nbsp;
					<input id="inputRhesus" type="text" name="inputRhesus" class="input-mini" readonly>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputUmur">Tgl Lahir / Umur</label>
					</span>
					<input id="inputTglLahir" type="text" name="inputTglLahir" class="input-date" readonly>
					&nbsp;&sol;&nbsp;
					<input id="inputUmur" type="text" name="inputUmur" class="input-small" readonly>
				</div>

				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputAlamat">Alamat</label>
					</span>
					<input type="text" id="inputAlamat"  class="input-medium" name="inputAlamat" readonly> 
				</div>
			</form>
		</div>

		<div class="span4">
			<form id="frmTransWo" class="form-inline">
				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputRuang">Ruangan</label>
					</span>
					<select id="inputRuang" type="text" name="inputRuang" class="input-large" readonly>
						<?php echo showDropdownPoliklinikByLevel('3','...'); ?>
					</select>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputDokter">Dokter Pengirim</label>
					</span>
					<?php echo form_dropdown('inputDokter', getDataDokter('','...'), '', ' class="input-large" id="inputDokter" readonly'); ?>
				</div>
				<br><br><br>
				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputNoDistribusi">No Distribusi</label>
					</span>
					<input id="inputNoDistribusi" type="text" name="inputNoDistribusi" readonly>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputNoRegTujuan">No Registrasi Tujuan</label>
					</span>
					<input id="inputNoRegTujuan" type="text" name="inputNoRegTujuan" readonly style="width:161px;">
					<input type="hidden" name="inputTkpasIdTujuan" id="inputTkpasIdTujuan" value="">
					<input type="hidden" name="inputTppasIdTujuan" id="inputTppasIdTujuan" value="">
					<button type="button" id="buttonCariRegistrasiTujuan" class="btn btn-info" disabled>CARI</button>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputRuanganPoliTujuan">Ruangan/Poli</label>
					</span>
					<input id="inputRuanganPoliTujuan" type="text" name="inputRuanganPoliTujuan" readonly>
				</div>
				<div class="input-prepend">
					<span class="add-on left-col col-large">
						<label for="inputTglRegistrasiTujuan">Tanggal Registrasi</label>
					</span>
					<input id="inputTglRegistrasiTujuan" type="text" name="inputTglRegistrasiTujuan" readonly style="width: 148px;">
				</div>
			</form>
		</div>

		<div class="span4">
			<form id="frmInfoDataPasien" method="post">
				<input type="hidden" name="noWo" id="noWo" value="">
			</form>
			<table class="table table-bordered" id="tblInfoWorkOrder"></table>
		</div>
	</div>
</div>
<br>

<div class="row-fluid well">

	<div class="row-fluid">
		<div class="span6">
			<div class="btn-group" id="btn_group">
				<button type="button" id="btnSimpan" class="btn btn-success" ><i class="fa fa-lg fa-save"></i> Simpan</button>
				<button type="button" id="btnUbah" class="btn btn-warning" ><i class="fa fa-lg fa-pencil"></i> Ubah</button>
				<button type="button" id="btnBatal" class="btn btn-danger" ><i class="fa fa-lg fa-times"></i> Batal</button>
				<button type="button" id="btnCetakPdf" class="btn" ><i class="fa fa-lg fa-print"></i> Cetak Pdf</button>
				<button type="button" id="btnCetakDotMatrix" class="btn btn-inverse" ><i class="fa fa-lg fa-print"></i> Cetak Bukti Penyerahan Darah</button>
			</div>
		</div>
		<div class="span6 input-num text-right">
			<div style="margin-top: 5px;margin-right: 5px;">
				<input type="checkbox" id="cbSelesaiWo" name="cbSelesaiWo" value="1">  
				<span class="add-on left-col col-small">WO Selesai?</span>
			</div>
		</div>
	</div>

	<div class="row-fluid">
		<div class="span12">
			<div class="row-fluid wrapper-judul">
				<div class="span7">
					<h4 class="judul">DAFTAR HASIL CROSSMATCH</h4>
				</div>
				<div class="span5">

				</div>
			</div>
			<div class="row-fluid">
				<div>
					<form method="post" action="" id="formDataKomponenDarah">
						<table id="tblDataKomponenDarah" class="table table-bordered">
							<thead>
								<tr>
									<th>No.</th>
									<th>Distribusi</th>
									<th>Retur</th>
									<th>No. Barcode</th>
									<th>Jenis Darah</th>
									<th>No. Kantong</th>
									<th>Gol Darah</th>
									<th>Hasil Crossmatch</th>
									<th>Status Distribusi</th>
									<th>Tgl Retur</th>
									<th>Tgl Rencana Ambil</th>
									<th>User Pengambil</th>
								</tr>
							</thead>
							<tbody id="tbodyTableHasil"></tbody>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<br>
	<div class="row-fluid">
			<div style="float:left;margin-right: 10px;"><span class="label keterangan distribusi">&nbsp; </span> Sudah Distribusi </div>
			<div style="float:left;margin-right: 10px;"><span class="label keterangan retur">&nbsp; </span> Retur </div>
			<div><span class="label keterangan batal">&nbsp; </span> Batal Distribusi</div>
	</div>
	<br>
	<br>
</div>
<br>

<div class="row-fluid well">
	<div class="span4">
		<h5 style="margin-top:5px;">IDENTITAS PENGAMBIL</h5>
		<form id="frmAmbil" class="form-inline">
			<div class="input-prepend">
				<span class="add-on left-col col-large">
					<label for="inputTglDistribusi">Tanggal Distribusi</label>
				</span>
				<div id="dateTglDistribusi" class="input-append date">
					<input type="text" id="inputTglDistribusi" name="inputTglDistribusi" class="input-date date-masked" value="" data-format="dd-mm-yyyy" type="text" readonly>
					<span class="add-on hidetimedistribusi" id="pickTglDistribusi">
						<i data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
				<span class="add-on"> - </span>
				<div id="dateJamDistribusi" class="input-append hour">
					<input type="text" id="inputJamDistribusi" name="inputJamDistribusi" class="input-mini hour-masked" value="" data-format="hh:mm:ss" readonly/>
					<span class="add-on hidetimedistribusi">
						<i data-date-icon="icon-time" class="icon-time"></i>
					</span>
				</div>
			</div>
			<div class="input-prepend">
				<span class="add-on left-col col-large">
					<label for="inputNamaPengambil">Nama Pengambil</label>
				</span>
				<input id="inputNamaPengambil" type="text" name="inputNamaPengambil" class="input-large" readonly>
			</div>
		</form>
	</div>

	<div class="span4">
		<h5 style="margin-top:5px;">REAKSI TRANSFUSI</h5>
		<form id="frmReaksi" class="form-inline">
			<input type="hidden" name="inputIdDistribusi" id="inputIdDistribusi" value="">
			<div class="input-prepend" style="display: block;">
				<span class="add-on left-col col-large">
					<label for="inputAlasanReaksi">Reaksi Transfusi</label>
				</span>
				<label style="display: inline;"><input type="checkbox" name="inputIsReaksiTransfusi" id="inputIsReaksiTransfusi" value="1" disabled onchange="changeReaksi(this)" />Ya</label>
			</div>
			<div class="input-prepend">
				<span class="add-on left-col col-large">
					<label for="inputAlasanReaksi">Alasan Reaksi</label>
				</span>
				<select id="inputAlasanReaksi" name="inputAlasanReaksi" disabled>
					<option value="">...</option>
					<?php foreach($alasanReaksi as $alasan): ?>
						<option value="<?php echo $alasan->kode; ?>"><?php echo $alasan->nama; ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="input-prepend">
				<span class="add-on left-col col-large">
					<label for="inputTglReaksi">Tanggal Distribusi</label>
				</span>
				<div id="dateTglDistribusi" class="input-append date">
					<input type="text" id="inputTglReaksi" name="inputTglReaksi" class="input-date date-masked" value="" data-format="dd-mm-yyyy" type="text" readonly>
					<span class="add-on hidetimereaksi" id="pickTglReaksi">
						<i data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
				<span class="add-on"> - </span>
				<div id="dateJamReaksi" class="input-append hour">
					<input type="text" id="inputJamReaksi" name="inputJamReaksi" class="input-mini hour-masked" value="" data-format="hh:mm:ss" readonly/>
					<span class="add-on hidetimereaksi">
						<i data-date-icon="icon-time" class="icon-time"></i>
					</span>
				</div>
			</div>
		</form>
	</div>

	<div class="span4">
		<h5 style="margin-top:5px;">BATAL DISTRIBUSI</h5>
		<form id="frmBatalDistribusi" method="post" class="form-inline">

			<input type="hidden" name="inputIdBatalDistribusi" id="inputIdBatalDistribusi" value="">
			<div class="input-prepend">
				<span class="add-on left-col col-large">
					<label for="inputAlasanReaksi">Batal Distribusi?</label>
				</span>
				<label style="display: inline;"><input type="checkbox" name="inputIsBatalDistribusi" id="inputIsBatalDistribusi" value="1" disabled onchange="changeBatal(this)" />Ya</label>
			</div>

			<div class="input-prepend">
				<span class="add-on left-col col-large">
					<label for="inputAlasanBatal">Alasan batal</label>
				</span>
				<select id="inputAlasanBatal" name="inputAlasanBatal" disabled>
					<option value="">...</option>
					<?php foreach($alasanBatal as $batal): ?>
						<option value="<?php echo $batal->kode; ?>"><?php echo $batal->nama; ?></option>
					<?php endforeach; ?>
				</select>
			</div>

			<div class="input-prepend">
				<span class="add-on left-col col-large">
					<label for="inputAlasanReaksi">Keterangan</label>
				</span>
				<input type="text" name="inputAlasanBatalDistribusi" id="inputAlasanBatalDistribusi" value="" disabled />
			</div>

			<div class="input-prepend">
				<span class="add-on left-col col-large">
					<label for="inputTglReaksi">Tanggal Batal</label>
				</span>
				<div id="dateTglDistribusi" class="input-append date">
					<input type="text" id="inputTglBatalDistribusi" name="inputTglBatalDistribusi" class="input-date date-masked" value="" data-format="dd-mm-yyyy" type="text" readonly>
					<span class="add-on hidetimebatal" id="pickTglBatalDistribusi">
						<i data-date-icon="icon-calendar" class="icon-calendar"></i>
					</span>
				</div>
				<span class="add-on"> - </span>
				<div id="dateJamBatalDistribusi" class="input-append hour">
					<input type="text" id="inputJamBatalDistribusi" name="inputJamBatalDistribusi" class="input-mini hour-masked" value="" data-format="hh:mm:ss" readonly/>
					<span class="add-on hidetimebatal">
						<i data-date-icon="icon-time" class="icon-time"></i>
					</span>
				</div>
			</div>
		</form>
	</div>
</div>
<br>

<div class="row-fluid well">

	<div class="row-fluid">
		<div class="span12">
			<div class="row-fluid wrapper-judul">
				<div class="span7">
					<h4 class="judul">History Pengambilan</h4>
				</div>
				<div class="span5">

				</div>
			</div>
			<div class="row-fluid">
				<div>
					<form method="post" action="" id="formDataKomponenDarah">
						<table id="tblHasil" class="table table-bordered">
							<thead>
								<tr>
									<th>No.</th>
									<th>Tanggal Permintaan Ambil</th>
									<th>Tanggal Realisasi Ambil</th>
									<th>Jumlah Rencana Ambil</th>
									<th>Jumalah Realisasi Ambil</th>
									<th>Nama Pengambil</th>
									<th>Nama Pemberi</th>
								</tr>
							</thead>
							<tbody id="tbodyTableHistoryPengambilan"></tbody>
						</table>
					</form>
				</div>
			</div>
		</div>
	</div>
	<br>
</div>
<br>

<!--modal loading-->
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
	</div>
</div>
<!--modal cari wo-->

<form method="post" id="formHiddenTransaksi">
	<input type="hidden" name="hiddenIdWo" id="hiddenIdWo" value="" />
	<input type="hidden" name="hiddenNomorWo" id="hiddenNomorWo" value="" />
	<input type="hidden" name="hiddenStatusWna" id="hiddenStatusWna" value="" />
	<input type="hidden" name="hiddenStatusDistribusi" id="hiddenStatusDistribusi" value="" />
	<input type="hidden" name="hiddenIdKelasRawat" id="hiddenIdKelasRawat" value="" />
	<input type="hidden" name="hiddenIdRuangRawat" id="hiddenIdRuangRawat" value="" />
	<input type="hidden" name="hiddenTglRegistrasi" id="hiddenTglRegistrasi" value="" />
	<input type="hidden" name="hiddenIdDistribusi" id="hiddenIdDistribusi" value="" />
	<input type="hidden" name="hiddenNoDistribusi" id="hiddenNoDistribusi" value="" />
	<input type="hidden" name="hiddenIdKunjungan" id="hiddenIdKunjungan" value="" />
	<input type="hidden" name="hiddenLastIdDistribusi" id="hiddenLastIdDistribusi" value="" />
	<input type="hidden" name="hiddenLoadFrom" id="hiddenLoadFrom" value="" />
	<input type="hidden" name="hiddenCurrentStatus" id="hiddenCurrentStatus" value="" />
</form>

<?php $this->load->view('view_modal_cari_wo_distribusi'); ?>
<?php $this->load->view('view_modal_cari_kunjungan'); ?>
<?php $this->load->view('uptd/view_notif_cito_tanpa_crossmatch'); ?>

<script type="text/javascript">

var TransDistribusi = function(){

	this.btnCariWo 						= $('#btnCari');
	this.btnCariDistribusi 				= $('#btnCariDistribusi');
	this.btnPermintaanAmbilDarah 		= $('#btnPermintaanAmbilDarah');

	this.formDataKomponenDarah			= $('#formDataKomponenDarah');
	this.inputInformasiNoPermintaan 	= $('#inputNoPermintaan');
	this.inputInformasiTglPermintaan 	= $('#inputTglPermintaan');
	this.inputInformasiJamPermintaan 	= $('#inputJamPermintaan');
	this.inputInformasiNoRegistrasi 	= $('#inputNoRegistrasi');
	this.inputInformasiNoRm 			= $('#inputNoRm');
	this.inputInformasiNamaPasien 		= $('#inputNamaPasien');
	this.inputInformasiTglLahir 		= $('#inputTglLahir');
	this.inputInformasiUmur 			= $('#inputUmur');
	this.inputInformasiAlamat 			= $('#inputAlamat');

	this.hiddenIdWo						= $('#hiddenIdWo');
	this.hiddenNomorWo					= $('#hiddenNomorWo');
	this.hiddenStatusWna				= $('#hiddenStatusWna');
	this.hiddenStatusDistribusi			= $('#hiddenStatusDistribusi');
	this.hiddenIdKelasRawat				= $('#hiddenIdKelasRawat');
	this.hiddenIdRuangRawat				= $('#hiddenIdRuangRawat');
	this.hiddenTglRegistrasi			= $('#hiddenTglRegistrasi');
	this.hiddenIdDistribusi				= $('#hiddenIdDistribusi');
	this.hiddenNoDistribusi				= $('#hiddenNoDistribusi');
	this.hiddenIdKunjungan				= $('#hiddenIdKunjungan');
	this.hiddenLastIdDistribusi			= $('#hiddenLastIdDistribusi');
	this.hiddenLoadFrom					= $('#hiddenLoadFrom');
	this.hiddenCurrentStatus			= $('#hiddenCurrentStatus');

	this.inputInformasiNoDistribusi 	= $('#inputNoDistribusi');
	this.inputInformasiGolDarah 		= $('#inputGolDarah');
	this.inputInformasiRhesus 			= $('#inputRhesus');
	this.inputInformasiRuang 			= $('#inputRuang');
	this.inputInformasiDokter 			= $('#inputDokter');

	this.btnSimpanDistribusi			= $('#btnSimpan');
	this.btnUbahDistribusi				= $('#btnUbah');
	this.btnBatalAction					= $('#btnBatal');
	this.btnCetakPdfDistribusi			= $('#btnCetakPdf');
	this.checkboxSelesaiWo				= $('#cbSelesaiWo');
	this.btnCetakDotMatrix 				= $('#btnCetakDotMatrix');

	this.modalPencarianWo				= $('#mdlPencarian');
	this.formPencarianDataWo			= $('#frmPencarian');
	this.tableDataWo					= $('#tblHasilPencarian');
	this.tableRowDataWo					= $('#tblHasilPencarian tr');
	this.btnSubmitPencarianWo			= $('#btnSubmitPencarian');
	this.objTableDataWo;

	this.loading 						= $('#loading');
	this.formInfoKomponenDarah			= $('#frmInfoDataPasien');
	this.tabelInfoKomponenDarah			= $('#tblInfoWorkOrder');
	this.tbodyTableLabuDarah			= $('#tbodyTableHasil');
	this.objTabelInfoKomponenDarah;
	this.inputNoWoInfoKomponenDarah		= $('#noWo');

	this.inputTglDistribusi				= $('#inputTglDistribusi');
	this.inputJamDistribusi				= $('#inputJamDistribusi');
	this.inputNamaPengambil				= $('#inputNamaPengambil');

	this.inputIsReaksiTransfusi			= $('#inputIsReaksiTransfusi');
	this.inputAlasanReaksi				= $('#inputAlasanReaksi');
	this.inputTglReaksi					= $('#inputTglReaksi');
	this.inputJamReaksi					= $('#inputJamReaksi');

	this.inputIsBatalDistribusi			= $('#inputIsBatalDistribusi');
	this.inputAlasanBatal				= $('#inputAlasanBatal');
	this.inputAlasanBatalDistribusi		= $('#inputAlasanBatalDistribusi');
	this.inputTglBatalDistribusi		= $('#inputTglBatalDistribusi');
	this.inputJamBatalDistribusi		= $('#inputJamBatalDistribusi');

	this.hidetimedistribusi				= $('.hidetimedistribusi');
	this.hidetimereaksi					= $('.hidetimereaksi');
	this.hidetimebatal					= $('.hidetimebatal');
	this.toretur						= $('.toretur');

	this.inputNoRegTujuan 				= $('#inputNoRegTujuan');
	this.buttonCariRegistrasiTujuan 	= $('#buttonCariRegistrasiTujuan');
	this.inputRuanganPoliTujuan 		= $('#inputRuanganPoliTujuan');
	this.inputTglRegistrasiTujuan 		= $('#inputTglRegistrasiTujuan');
	this.modalPencarianKunjungan		= $('#modalPencarianKunjungan');
	this.inputTkpasIdTujuan				= $('#inputTkpasIdTujuan');
	this.inputTppasIdTujuan 			= $('#inputTppasIdTujuan');
	this.buttonSaveDataKunjungan		= $('#buttonSaveDataKunjungan');
	this.frmTransWo						= $('#frmTransWo');

	this.urlCariDataWo					= '<?php echo site_url('uptd/trans_distribusi/cariDataTransWo'); ?>';
	this.urlReloadInfoKomponenDarah		= '<?php echo site_url('uptd/trans_distribusi/loadInfoJmlKomponenDarahTerdistribusi'); ?>';
	this.urlLoadDataLabuDarah			= '<?php echo site_url('uptd/trans_distribusi/cariDataDistribusi') ?>';
	this.urlLoadDataInfoDistribusi		= '<?php echo site_url('uptd/trans_distribusi/getInfoDistribusi') ?>';
	this.urlSaveDistribusi				= '<?php echo site_url('uptd/trans_distribusi/simpanDistribusi') ?>';
	this.urlGetHistoryDistribusi		= '<?php echo site_url('uptd/trans_distribusi/loadDataHistoryDistribusi') ?>';
	this.urlSaveDataKunjungan			= '<?php echo site_url('uptd/trans_distribusi/save_data_kunjungan') ?>';

	var $this = this;

	this.init = function(){
		this.setButtonDefaultCondition();
		this.setDefaultTime();
		this.initSearchWo();
		this.initInformasiKomponenDarah();
	}

	this.setButtonDefaultCondition = function(){
		this.btnSimpanDistribusi.prop('disabled',true);
		this.btnUbahDistribusi.prop('disabled',true);
		this.btnBatalAction.prop('disabled',true);
		this.btnCetakPdfDistribusi.prop('disabled',true);
		this.btnCetakDotMatrix.prop('disabled', true);
	};

	this.setDefaultTime = function(){
		this.inputTglDistribusi.val( getServerDate() );
		this.inputJamDistribusi.val( getServerTime() );
		this.inputTglReaksi.val( getServerDate() );
		this.inputJamReaksi.val( getServerTime() );
		this.inputTglBatalDistribusi.val( getServerDate() );
		this.inputJamBatalDistribusi.val( getServerTime() );
	};

	this.setButtonAfterSaveDistribusi = function(){
		this.btnSimpanDistribusi.prop('disabled',true);
		this.btnUbahDistribusi.prop('disabled',false);
		this.btnBatalAction.prop('disabled',true);
		this.btnCetakPdfDistribusi.prop('disabled',false);
		this.btnCetakDotMatrix.prop('disabled', false);
	};

	this.showModal = function( selectorModal ){
		$( selectorModal ).modal('show');
	};

	this.hideModal = function( selectorModal ){
		$( selectorModal ).modal('hide');
	};

	this.showLoading = function(m){
		$('#loading').modal(m);
	};

	this.initForm = function(){
		clearFields('frmPasien');
		clearFields('frmTransWo');
		resetValidationForm('frmTransWo');
		disableForm('frmTransWo');
	};

	this.initSearchWo = function(){
		this.objTableDataWo = this.tableDataWo.DataTable({
			scrollY: "200px",
			scrollX: false,
			paging: false,
			bFilter: true,
			dom: 't',
			ajax: {
				url: $this.urlCariDataWo,
				type: 'post',
				data: function () {
					return $this.formPencarianDataWo.serializeObject();
				}
			},
			columns: [
				{data: null, name: "no"},
				{data: "NOREG", className: 'col-center'},
				{data: "TGL_WO", className: 'col-center'},
				{data: "NOMOR_WO", className: 'col-center'},
				{data: "NORM", className: 'col-center'},
				{data: "NAMA"},
				//{data: "RUANG"},
				//{data: "KAMAR"},
				//{data: "KELAS"}
			],
			rowCallback: function (row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});
	};

	this.initInformasiKomponenDarah = function(){
		this.objTabelInfoKomponenDarah = this.tabelInfoKomponenDarah.DataTable({
			scrollY: "80px",
			scrollX: true,
			autoWidth: false,
			paging: false,
			ordering: false,
			dom: 't',
			ajax: {
				url: $this.urlReloadInfoKomponenDarah,
				type: 'post',
				data: function () {
					return $this.formInfoKomponenDarah.serializeObject();
				},
				// success:function(response){
				// 	if( response.jmlTerpenuhi == 0 ){
				// 		bootbox.alert("Jumlah terpenuhi")
				// 	}
				// }
			},
			columns: [
				{data: null, name: "no", title: 'No.', className: ''},
				{data: "jenisDarahNama", name: "jenisDarahNama", title: 'Komponen Darah', className: ''},
				{data: "jumlahPermintaan", name: "jumlahPermintaan", title: 'Jml Minta', className: ''},
				{data: "jumlahTerpenuhi", name: "jumlahTerpenuhi", title: 'Jml Terpenuhi', className: ''},
				{data: "jumlahDistribusi", name: "jumlahDistribusi", title: 'Jml Distribusi', className: ''}
			],
			rowCallback: function (row, data, index) {
				var no = index + 1;
				$(row).find('td:eq(0)').html(no);
			}
		});
	};

	this.searchDataWO = function(){
		this.showLoading('show');
		this.objTableDataWo.ajax.reload(function (response) {
			if (!response.status) {
				_transDistribusi.alert(response.msg);
			}
			$this.showLoading('hide');
		});
	};

	this.setDataInformasiPasien = function(data){
		if (data && typeof data.NOMOR_WO !== 'undefined' ) 
		{
			this.inputInformasiNoPermintaan		.val(data.NO_PERMINTAAN);
			this.inputInformasiTglPermintaan	.val(data.TGL_WO);
			this.inputInformasiJamPermintaan	.val(data.JAM_WO);
			this.inputInformasiNoRegistrasi		.val(data.NOREG);
			this.inputInformasiNoRm 			.val(data.NORM);
			this.inputInformasiNamaPasien		.val(data.NAMA);
			this.inputInformasiTglLahir			.val(data.TGL_LAHIR);
			this.inputInformasiUmur				.val(data.UMUR);
			this.inputInformasiAlamat			.val(data.ALAMAT);
			this.inputInformasiNoDistribusi		.val(data.NO_DISTRIBUSI);
			this.inputInformasiGolDarah			.val(data.GOLDAR);
			this.inputInformasiRhesus			.val(data.RHESUS);
			this.inputInformasiRuang			.val(data.RUANG_KODE);
			this.inputInformasiDokter			.val(data.DOKTER);

			this.hiddenIdWo						.val(data.ID_WO);
			this.hiddenNomorWo					.val(data.NOMOR_WO);
			this.hiddenIdKelasRawat				.val(data.KODE_KELAS);
			this.hiddenIdRuangRawat				.val(data.TRRWT_ID);
			this.hiddenTglRegistrasi			.val(data.TGL_REG);
			this.hiddenIdKunjungan				.val(data.TKPAS_ID);
			this.hiddenStatusWna				.val(data.IS_WNA);
			this.hiddenLastIdDistribusi			.val(data.LASTID_DISTRIBUSI);

			this.inputNoRegTujuan.val(data.NOREG);
			this.inputRuanganPoliTujuan.val(data.RUANG);
			this.inputTglRegistrasiTujuan.val(data.TGL_REG);
			this.inputTkpasIdTujuan.val(data.TKPAS_ID);
			this.hiddenIdDistribusi.val('');;

			this.inputNoWoInfoKomponenDarah		.val(data.NOMOR_WO);
			this.loadInformasiKomponenDarahTerpenuhi();
			this.buttonCariRegistrasiTujuan.prop("disabled",false);
		}else{
			this.alert("Data tidak valid");
		}
		this.hideModal( this.modalPencarianWo );
	};

	this.loadDataLabuDarah = function(noWo, idDistribusi, jenisPelayanan, statusBayar, idTSHRWT, idTREGKEL){
		$.ajax({
			url: $this.urlLoadDataLabuDarah,
			type: 'post',
			dataType: 'json',
			data: {
				no_wo: noWo,
				id_distribusi:idDistribusi
			},
			beforeSend: function(){
				$this.showLoading('show');
				$this.tbodyTableLabuDarah.empty();
			},
			success: function(resp) {
				if(resp.status != false){
					$this.resetFormPengambil();
					$this.setDisableFormReaksi(true);
					$this.setDisableFormBatal(true);

					$this.setHtmlDataLabu(resp['data']);

					// if (jenisPelayanan == "01" && (statusBayar == "10" || statusBayar == "14")) {
					// 	console.log("1");
					// 	toastr.info('Pasien Rawat Jalan. Status pembayaran lunas.');
					// 	$this.btnUbahDistribusi.prop('disabled',true);
					// 	$this.btnSimpanDistribusi.prop('disabled',true);
					// 	$this.btnBatalAction.prop('disabled',true);
					// 	$this.btnCetakPdfDistribusi.prop('disabled',true);
					// } else 

					// n_n
					// Koreksi dari bro Ade Chandra
					// 15/07/2022 09:32
					// Tagihan rawat jalan masih bisa ubah/tambah distribusi mesti tagihan sudah lunas

					if (jenisPelayanan == "02" && (statusBayar == "10" || statusBayar == "14") && idTSHRWT != null) {
						toastr.info('Pasien Rawat Inap. Status pembayaran lunas dan telah Stop Hari Rawat');
						$this.btnUbahDistribusi.prop('disabled',true);
						$this.btnSimpanDistribusi.prop('disabled',true);
						$this.btnBatalAction.prop('disabled',true);
						$this.btnCetakPdfDistribusi.prop('disabled',true);
					} else if (jenisPelayanan == "03" && (statusBayar == "10" || statusBayar == "14") && idTREGKEL != null) {
						toastr.info('Pasien IGD. Status pembayaran lunas dan telah Reg Keluar');
						$this.btnUbahDistribusi.prop('disabled',true);
						$this.btnSimpanDistribusi.prop('disabled',true);
						$this.btnBatalAction.prop('disabled',true);
						$this.btnCetakPdfDistribusi.prop('disabled',true);
					} else {
						$this.btnUbahDistribusi.prop('disabled',false);
						$this.btnSimpanDistribusi.prop('disabled',true);
						$this.btnBatalAction.prop('disabled',true);
						$this.btnCetakPdfDistribusi.prop('disabled',false);
						$this.btnUbahDistribusi.prop('disabled', false)
						$this.btnUbahDistribusi.prop('disabled', false)
						$this.btnSimpanDistribusi.prop('disabled', true)
						$this.btnCetakPdfDistribusi.prop('disabled', false)
						$this.btnSimpanDistribusi.prop('disabled', false)
					}

					//$this.btnCetakDotMatrix.prop('disabled', false);
				}else{
					
					let infoKomponenDarah = $this.objTabelInfoKomponenDarah.data();
					let komponenTerpenuhi = 0;
					let komponenTerdistribusi = 0;
					let hasilCrosmatch = 0;

					$.each(infoKomponenDarah, function(i, row){
						komponenTerpenuhi += parseInt(row.jumlahTerpenuhi);
						komponenTerdistribusi += parseInt(row.jumlahDistribusi);
						hasilCrosmatch += parseInt(row.jumlahCrosmatch);
					});

					// if( komponenTerpenuhi == 0 && hasilCrosmatch == 0){
					// 	$this.setButtonDefaultCondition();
					// 	bootbox.alert("Data permintaan komponen darah belum memiliki hasil crosmatch");
					// } else if( komponenTerpenuhi == 0 && hasilCrosmatch > 0){
					// 	$this.setButtonDefaultCondition();
					// 	bootbox.alert("Data permintaan komponen darah belum memiliki belum dikirim atau belum ber status release");
					// }else if( komponenTerpenuhi == komponenTerdistribusi ){
					// 	$this.setButtonDefaultCondition();
					// 	bootbox.alert("Data permintaan komponen darah sudah didistribusikan");
					// }
				}
				$this.showLoading('hide');
			},
			error:function(){
				$this.showLoading('hide');
			}
		});
	};

	this.loadHasilDistribusi = function( noWo,idDistribusi,mode ){
		$.ajax({
			url: $this.urlGetHistoryDistribusi,
			type: 'post',
			dataType: 'json',
			data: {
				no_wo: noWo,
				id_distribusi:idDistribusi,
				mode:mode
			},
			beforeSend: function(){
				$this.showLoading('show');
				$this.tbodyTableLabuDarah.empty();
			},
			success: function(response) {
				$this.setHtmlDataLabu(response);
				$this.showLoading('hide');
			},
			error:function(){
				$this.showLoading('hide');
			}
		});
	};

	this.saveDistribusi = function(){
		$.ajax({
			url: $this.urlSaveDistribusi,
			type: 'post',
			dataType: 'json',
			data:
			{
				formdata 			:$this.formDataKomponenDarah.serializeObject(),
				id_wo				:$this.hiddenIdWo.val(),
				no_wo				:$this.hiddenNomorWo.val(),
				distribusi:{
					is_distribusi	:$this.hiddenStatusDistribusi.val(),
					id_distribusi	:$this.hiddenIdDistribusi.val(),
					no_distribusi	:$this.hiddenNoDistribusi.val(),
					tgl_distribusi	:$this.inputTglDistribusi.val(),
					jam_distribusi	:$this.inputJamDistribusi.val(),
					pengambil		:$this.inputNamaPengambil.val()
				},
				data_pasien:
				{
					tkpas_id 		:$this.hiddenIdKunjungan.val(),
					norm			:$this.inputInformasiNoRm.val(),
					noreg 			:$this.inputInformasiNoRegistrasi.val(),
					is_wna			:$this.hiddenStatusWna.val(),
					id_ruang_rawat	:$this.hiddenIdRuangRawat.val(),
					id_kelas_rawat	:$this.hiddenIdKelasRawat.val(),
					tgl_registrasi	:$this.hiddenTglRegistrasi.val(),
				},
				reaksi_transfusi:
				{
					is_reaksi		:$this.inputIsReaksiTransfusi.not(":disabled").is(':checked'),
					alasan_reaksi	:$this.inputAlasanReaksi.val(),
					tgl_reaksi		:$this.inputTglReaksi.val(),
					jam_reaksi		:$this.inputJamReaksi.val()
				},
				batal_distribusi:
				{
					is_batal		:$this.inputIsBatalDistribusi.is(':checked'),
					id_alasan_batal	:$this.inputAlasanBatal.val(),
					keterangan_batal:$this.inputAlasanBatalDistribusi.val(),
					tgl_batal		:$this.inputTglBatalDistribusi.val(),
					jam_batal		:$this.inputJamBatalDistribusi.val()
				},
				update_kunjungan:
				{
					noreg_tujuan	:$this.inputNoRegTujuan.val(),
					ruang_tujuan	:$this.inputRuanganPoliTujuan.val(),
					tgl_reg_tujuan	:$this.inputTglRegistrasiTujuan.val(),
					tkpasid_tujuan	:$this.inputTkpasIdTujuan.val(),
				},
				is_selesai_wo		: $this.checkboxSelesaiWo.is(':checked')
			},
			contentType:'application/x-www-form-urlencoded',
			beforeSend: function(){
				$this.showLoading('show');
			},
			success:function(response){
				if(response.status==1)
				{
					let nomorWo = response.no_wo;
					let idDistribusi = response.id_distribusi;
					let noDistribusi = response.no_distribusi;

					$this.hiddenLastIdDistribusi.val(idDistribusi);
					$this.inputInformasiNoDistribusi.val(noDistribusi);
					$this.loadHasilDistribusi( nomorWo, idDistribusi,'reload' );
					$this.loadDataLabuDarah(nomorWo);
					$this.loadInformasiDistribusi(nomorWo, idDistribusi);
					$this.loadInformasiKomponenDarahTerpenuhi();
					$this.setButtonAfterSaveDistribusi();
				}
				bootbox.alert(response.msg);
				$this.showLoading('hide');
			},
			error: function(){
				$this.showLoading('hide');
				bootbox.alert("Data gagal simpan. Terjadi kesalahan sistem");
			}
		})
	};

	this.setHtmlDataLabu = function(rowdata){

		var loadFrom = this.hiddenLoadFrom.val();
		var html = '';
		for(var i=0;i<rowdata.length;i++) 
		{
			var row = rowdata[i];

			// 2412000210|664323|ABC123BBB|1|811|020102202400000075001|01.11.009|020102
			var chbDistribusiValue = row['barcode']+'|'+row['ruang_rawat_id']+'|'+row['no_kantong']+'|'+row['kode_jenis_darah']+'|'+row['id_kunjungan']+'|'+row['noreg']+'|'+row['kode_produk']+'|'+row['kode_instalasi']+'"';
			var chbReturValue = row['detail_id']+'|'+row['tppas_id']+'|'+row['kode_jenis_darah']+'|'+row['noreg']+'|'+row['kode_produk']+'|'+row['barcode'];
			var statusDistribusi = ( row['is_distribusi'] == 1 ) ? ' disabled' : ' readonly';
			switch(row['status_akhir']){
				case '1': // Distribusi
					var classTr = ' class="distribusi"';
					var disRetur = '';
					var statusDistribusi = 'checked disabled';
				break;
				case '2': // Retur
					var classTr = ' class="retur"';
					var disRetur = ' disabled';
					var statusDistribusi = ' checked disabled';
				break;
				case '3': // Batal
					var classTr = (loadFrom == 'SEARCH_DISTRIBUSI') ? ' class="batal"' : '';
					var disRetur = ' disabled';
					var statusDistribusi = '';
				break;
				
				default:
					var classTr = '';
					var disRetur = ' disabled';
					var statusDistribusi = '';
				break;

			}

			var tglRetur = (row['tgl_retur'] == null) ? '-' : row['tgl_retur'];
			var tglRencanaAmbil = (row['tawld_tgl_rencana_ambil'] == null) ? '-' : row['tawld_tgl_rencana_ambil'];
			var pegawaiPengambil = (row['pegawai_pengambil'] == null) ? '-' : row['pegawai_pengambil'];

			html += '<tr' +classTr+ '>';
			html += '<td class="centered" width="5%">' +(i+1)+ '</td>';
			//html += '<td class="centered" width="5%"><input type="checkbox" name="data_distribusi[]" value="'+chbDistribusiValue+' onclick="return false;" onkeydown="return false;" '+statusDistribusi+' /></td>';
			html += '<td class="centered" width="5%"><input type="checkbox" class="chb-distirbusi" name="data_distribusi[]" value="'+chbDistribusiValue+'" '+statusDistribusi+' /></td>';
			html += '<td class="centered" width="5%"><input type="checkbox" class="toretur" name="data_retur[]" value="'+chbReturValue+'" onchange="disableReaksiNBatal(this)" '+disRetur+' /></td>';
			html += '<td>' +row['barcode']+ '</td>';
			html += '<td>' +row['jenis_darah']+ '</td>';
			html += '<td>' +row['no_kantong']+ '</td>';
			html += '<td>' +row['nama_goldar']+''+row['rhesus']+ '</td>';
			html += '<td>' +row['stat_cross']+ '</td>';
			html += '<td>' +row['stat_dist']+ '</td>';
			html += '<td>' +tglRetur+'</td>';
			html += '<td>' +tglRencanaAmbil+ '</td>';
			html += '<td>' +pegawaiPengambil+ '</td>';
			html += '</tr>';
		}

		$this.tbodyTableLabuDarah.html(html);
	};

	this.loadInformasiKomponenDarahTerpenuhi = function(){
		_transDistribusi.objTabelInfoKomponenDarah.ajax.reload();
	};

	this.loadInformasiDistribusi = function(noWo, idDistribusi, statusDisable){
		$.ajax({
			url: $this.urlLoadDataInfoDistribusi,
			type: 'post',
			dataType: 'json',
			data: {
				no_wo: noWo,
				id_distribusi: idDistribusi
			},
			beforeSend: function(){
				
			},
			success: function(response) {
				if(response.status == 1)
				{
					$this.buttonCariRegistrasiTujuan.prop("disabled",false);
					var putFrom = $this.hiddenLoadFrom.val();
					if( putFrom == 'SEARCH_WO' )
					{
						if( response.data['IS_BATAL'] == 1 )
						{
							$this.inputTglDistribusi.val('').prop('disabled',true);
							$this.inputJamDistribusi.val('').prop('disabled',true);
							$this.inputNamaPengambil.val('').prop('disabled',true);
							//$this.hiddenIdDistribusi.val('').prop('disabled',true);
							$this.hiddenStatusDistribusi.val('');
							$this.hiddenNoDistribusi.val('');

							$this.inputIsReaksiTransfusi.prop('checked',false).prop('disabled',true);
							$this.inputAlasanReaksi.val('').prop('disabled',true);
							$this.inputTglReaksi.val('').prop('disabled',true);
							$this.inputJamReaksi.val('').prop('disabled',true);

							$this.inputIsBatalDistribusi.prop('checked', false).prop('disabled',true);
							$this.inputAlasanBatal.val('').prop('disabled',true);
							$this.inputAlasanBatalDistribusi.val('').prop('disabled',true);
							$this.inputTglBatalDistribusi.val('').prop('disabled',true);
							$this.inputJamBatalDistribusi.val('').prop('disabled',true);
						}
						else
						{
							if( statusDisable == false )
							{
								$this.inputTglDistribusi.val(response.data['TGL_DISTRIBUSI']);
								$this.inputJamDistribusi.val(response.data['JAM_DISTRIBUSI']);
								$this.inputNamaPengambil.val(response.data['PENGAMBIL']);
								$this.hiddenIdDistribusi.val(response.data['ID_DISTRIBUSI']);
								$this.hiddenStatusDistribusi.val(response.data['IS_DISTRIBUSI']);
								$this.hiddenNoDistribusi.val(response.data['NO_DISTRIBUSI']);
								$this.inputInformasiNoDistribusi.val(response.data['NO_DISTRIBUSI']);
							}else{
								$this.inputTglDistribusi.val(response.data['TGL_DISTRIBUSI']).prop('disabled',true);
								$this.inputJamDistribusi.val(response.data['JAM_DISTRIBUSI']).prop('disabled',true);
								$this.inputNamaPengambil.val(response.data['PENGAMBIL']).prop('disabled',true);
								$this.hiddenIdDistribusi.val(response.data['ID_DISTRIBUSI']);
								$this.hiddenStatusDistribusi.val(response.data['IS_DISTRIBUSI']);
								$this.hiddenNoDistribusi.val(response.data['NO_DISTRIBUSI']);
								$this.inputInformasiNoDistribusi.val(response.data['NO_DISTRIBUSI']);
							}

							// Reaksi transfusi
							if( response.data['IS_REAKSI'] == 1 )
							{
								if(statusDisable == false){
									$this.inputIsReaksiTransfusi.prop('checked',true);
									$this.inputAlasanReaksi.val(response.data['ID_ALASAN_REAKSI']);
									$this.inputTglReaksi.val(response.data['TGL_REAKSI']);
									$this.inputJamReaksi.val(response.data['JAM_REAKSI']);
								}else{
									$this.inputIsReaksiTransfusi.prop('checked',true).prop('disabled',true);
									$this.inputAlasanReaksi.val(response.data['ID_ALASAN_REAKSI']).prop('disabled',true);
									$this.inputTglReaksi.val(response.data['TGL_REAKSI']).prop('disabled',true);
									$this.inputJamReaksi.val(response.data['JAM_REAKSI']).prop('disabled',true);
								}
							}else{
								$this.inputIsReaksiTransfusi.prop('checked',false);
								$this.inputAlasanReaksi.val('');
								$this.inputTglReaksi.val( getServerDate() );
								$this.inputJamReaksi.val( getServerTime() );
							}
							
							// Batal Distribusi
							$this.inputIsBatalDistribusi.prop('checked', false);
							$this.inputAlasanBatal.val('');
							$this.inputAlasanBatalDistribusi.val('');
							$this.inputTglBatalDistribusi.val( getServerDate() );
							$this.inputJamBatalDistribusi.val( getServerTime() );
						}
					}
					else
					{
						if( statusDisable == false )
						{
							$this.inputTglDistribusi.val(response.data['TGL_DISTRIBUSI']);
							$this.inputJamDistribusi.val(response.data['JAM_DISTRIBUSI']);
							$this.inputNamaPengambil.val(response.data['PENGAMBIL']);
							$this.hiddenIdDistribusi.val(response.data['ID_DISTRIBUSI']);
							$this.hiddenStatusDistribusi.val(response.data['IS_DISTRIBUSI']);
							$this.hiddenNoDistribusi.val(response.data['NO_DISTRIBUSI']);
						}else{
							$this.inputTglDistribusi.val(response.data['TGL_DISTRIBUSI']).prop('disabled',true);
							$this.inputJamDistribusi.val(response.data['JAM_DISTRIBUSI']).prop('disabled',true);
							$this.inputNamaPengambil.val(response.data['PENGAMBIL']).prop('disabled',true);
							$this.hiddenIdDistribusi.val(response.data['ID_DISTRIBUSI']);
							$this.hiddenStatusDistribusi.val(response.data['IS_DISTRIBUSI']).prop('disabled',true);
							$this.hiddenNoDistribusi.val(response.data['NO_DISTRIBUSI']).prop('disabled',true);
						}

						if( response.data['IS_REAKSI'] == 1 )
						{
							if(statusDisable == false)
							{
								$this.inputIsReaksiTransfusi.prop('checked',true);
								$this.inputAlasanReaksi.val(response.data['ID_ALASAN_REAKSI']);
								$this.inputTglReaksi.val(response.data['TGL_REAKSI']);
								$this.inputJamReaksi.val(response.data['JAM_REAKSI']);
							}else{
								$this.inputIsReaksiTransfusi.prop('checked',true).prop('disabled',true);
								$this.inputAlasanReaksi.val(response.data['ID_ALASAN_REAKSI']).prop('disabled',true);
								$this.inputTglReaksi.val(response.data['TGL_REAKSI']).prop('disabled',true);
								$this.inputJamReaksi.val(response.data['JAM_REAKSI']).prop('disabled',true);
							}
						}else{
							$this.inputIsReaksiTransfusi.prop('checked',false);
							$this.inputAlasanReaksi.val('');
							$this.inputTglReaksi.val( getServerDate() );
							$this.inputJamReaksi.val( getServerTime() );
						}

						if( response.data['IS_BATAL'] == 1 )
						{
							if(statusDisable == false){
								$this.inputIsBatalDistribusi.prop('checked', true);
								$this.inputAlasanBatal.val(response.data['ID_ALASAN_BATAL']);
								$this.inputAlasanBatalDistribusi.val(response.data['KETERANGAN_BATAL']);
								$this.inputTglBatalDistribusi.val(response.data['TGL_BATAL']);
								$this.inputJamBatalDistribusi.val(response.data['JAM_BATAL']);
							}else{
								$this.inputIsBatalDistribusi.prop('checked', true).prop('disabled',true);
								$this.inputAlasanBatal.val(response.data['ID_ALASAN_BATAL'] ).prop('disabled',true);
								$this.inputAlasanBatalDistribusi.val(response.data['KETERANGAN_BATAL']).prop('disabled',true);
								$this.inputTglBatalDistribusi.val(response.data['TGL_BATAL']).prop('disabled',true);
								$this.inputJamBatalDistribusi.val(response.data['JAM_BATAL']).prop('disabled',true);
							}
						}else{
							$this.inputIsBatalDistribusi.prop('checked', false);
							$this.inputAlasanBatal.val('');
							$this.inputAlasanBatalDistribusi.val('');
							$this.inputTglBatalDistribusi.val( getServerDate() );
							$this.inputJamBatalDistribusi.val( getServerTime() );
						}

						if( typeof response['distribusi'] != 'undefined' || response['distribusi'] != '' )
						{
							$this.inputNoRegTujuan.val(response['distribusi']['NOREG']);
							$this.inputRuanganPoliTujuan.val(response['distribusi']['NAMA_RUANG']);
							$this.inputTglRegistrasiTujuan.val(response['distribusi']['TG_REG']);
							$this.inputTkpasIdTujuan.val(response['distribusi']['TKPAS_ID']);
						}
					}


				}
			},
			error:function(){
				
			}
		});
	};

	this.setDisableFormReaksi = function(m){
		if(m == true)
		{
			this.inputAlasanReaksi.prop('disabled',true);
			this.inputTglReaksi.prop('disabled',true);
			this.inputJamReaksi.prop('disabled',true);
			this.hidetimereaksi.hide();
		}else{
			this.inputAlasanReaksi.prop('disabled',false);
			this.inputTglReaksi.prop('disabled',false);
			this.inputJamReaksi.prop('disabled',false);
			this.hidetimereaksi.show();
		}
	};

	this.setDisableFormBatal = function(m){
		if(m == true)
		{
			this.inputAlasanBatal.prop('disabled',true);
			this.inputAlasanBatalDistribusi.prop('disabled',true);
			this.inputTglBatalDistribusi.prop('disabled',true);
			this.inputJamBatalDistribusi.prop('disabled',true);
			this.hidetimebatal.hide();
		}else{
			this.inputAlasanBatal.prop('disabled',false);
			this.inputAlasanBatalDistribusi.prop('disabled',false);
			this.inputTglBatalDistribusi.prop('disabled',false);
			this.inputJamBatalDistribusi.prop('disabled',false);
			this.hidetimebatal.show();
		}
	};

	this.resetFormReaksi = function(){
		this.inputIsReaksiTransfusi.prop('checked',false).prop('disabled',false);
		this.inputAlasanReaksi.val('').prop('disabled',true);
		this.inputTglReaksi.prop('disabled',true);
		this.inputJamReaksi.prop('disabled',true);
		this.hidetimereaksi.hide();
	};

	this.resetFormBatal = function(){
		this.inputAlasanBatal.val('').prop('disabled',true);
		this.inputAlasanBatalDistribusi.val('').prop('disabled',true);
		this.inputTglBatalDistribusi.prop('disabled',true);
		this.inputJamBatalDistribusi.prop('disabled',true);
		this.hidetimebatal.hide();
	};

	this.resetFormPengambil = function(){
		this.hidetimedistribusi.hide();
		this.inputTglDistribusi.val(getServerDate());
		this.inputJamDistribusi.val(getServerTime());
		this.inputNamaPengambil.val('');
	};

	this.saveDataKunjungan = function(){
		$.ajax({
			url:_transDistribusi.urlSaveDataKunjungan,
			type: "post",
			dataType: "json",
			data:_transDistribusi.frmTransWo.serialize()+'&inputSearchIdLabuDarah='+_transDistribusi.hiddenIdWo.val()+'&inputSearchIdDistribusi='+_transDistribusi.hiddenIdDistribusi.val(),
			beforeSend:function(){
				$this.showLoading('show');
			}
		}).done(function(response){
			$this.showLoading('hide');
			if(response.status == 1){
				$this.buttonSaveDataKunjungan.prop("disabled",true);
			}
			bootbox.alert(response.message);
		}).fail(function(){
			$this.showLoading('hide');
		});
	};

	this.alert = function(msg){
		bootbox.alert(msg);
	};

}

var _transDistribusi = new TransDistribusi();
$(document).ready(function(){
	_transDistribusi.init();

	$tblHasilPencarian = _transDistribusi.objTableDataWo;

	$('.date-masked').inputmask('d-m-y');
	$('.date').datetimepicker({
		format: 'dd-MM-yyyy',
		pickTime: false,
		autoclose: true
	});
	$('.hour').datetimepicker({
		format: 'hh:mm:ss',
		pickDate: false,
		autoclose: true
	});
	$(document).on('focus', '.date-masked', function () {
		$(this).mask("99-99-9999");
	});
	$(document).on('focus', '.hour-masked', function () {
		$(this).mask("99:99:99");
	});

	$('.hidetimedistribusi').hide();
	$('.hidetimereaksi').hide();
	$('.hidetimebatal').hide();

	$('#tblDataKomponenDarah').sieve(); 
});

$( _transDistribusi.btnCariWo ).on("click", function(){
	$('#judulWo').text('Pencarian Data WO');
	_transDistribusi.showModal( _transDistribusi.modalPencarianWo );
});

$( _transDistribusi.btnSubmitPencarianWo ).on("click", function(){
	_transDistribusi.searchDataWO();
});

_transDistribusi.buttonCariRegistrasiTujuan.on("click",function(){
	_transDistribusi.modalPencarianKunjungan.modal("show");
});

_transDistribusi.buttonSaveDataKunjungan.on("click", function(){
	_transDistribusi.saveDataKunjungan();
});

$(document).on("click", "#tblHasilPencarian tr", function(){
	var $tr = $(this);
	var data = $tblHasilPencarian.row($tr).data();

	_transDistribusi.hiddenCurrentStatus.val(data.STATUS_WO);
	_transDistribusi.hiddenLoadFrom.val(data.PUTFROM);
	_transDistribusi.loadDataLabuDarah(data.NOMOR_WO, data.ID_DISTRIBUSI, data.JENIS_PELAYANAN, data.STATUS_BAYAR, data.TSHRWT_ID, data.TREGKEL_ID);
	_transDistribusi.setDataInformasiPasien( data );
	if(data.ID_DISTRIBUSI > 0){
		if(data.IS_BATAL == 1)
		{
			_transDistribusi.resetFormReaksi();
			_transDistribusi.resetFormBatal();
			_transDistribusi.resetFormPengambil();

			$('#inputIsReaksiTransfusi').prop('checked',false).prop('disabled',true);
			$('#inputIsBatalDistribusi').prop('checked',false).prop('disabled',true);
		}
		_transDistribusi.loadInformasiDistribusi(data.NOMOR_WO, data.ID_DISTRIBUSI);
	}else{
		_transDistribusi.resetFormReaksi();
		_transDistribusi.resetFormBatal();
		_transDistribusi.resetFormPengambil();

		$('#inputIsReaksiTransfusi').prop('checked',false).prop('disabled',true);
		$('#inputIsBatalDistribusi').prop('checked',false).prop('disabled',true);
	}
});
/* backup 03052021
$(document).on("click", "#tblHasilPencarian tr", function(){
	var $tr = $(this);
	var data = $tblHasilPencarian.row($tr).data();

	_transDistribusi.hiddenCurrentStatus.val(data.STATUS_WO);
	_transDistribusi.hiddenLoadFrom.val(data.PUTFROM);
	_transDistribusi.loadDataLabuDarah(data.NOMOR_WO);
	_transDistribusi.setDataInformasiPasien( data );
	if(data.ID_DISTRIBUSI > 0){
		if(data.IS_BATAL == 1)
		{
			_transDistribusi.resetFormReaksi();
			_transDistribusi.resetFormBatal();
			_transDistribusi.resetFormPengambil();

			$('#inputIsReaksiTransfusi').prop('checked',false).prop('disabled',true);
			$('#inputIsBatalDistribusi').prop('checked',false).prop('disabled',true);
		}
		_transDistribusi.loadInformasiDistribusi(data.NOMOR_WO, data.ID_DISTRIBUSI);
	}else{
		_transDistribusi.resetFormReaksi();
		_transDistribusi.resetFormBatal();
		_transDistribusi.resetFormPengambil();

		$('#inputIsReaksiTransfusi').prop('checked',false).prop('disabled',true);
		$('#inputIsBatalDistribusi').prop('checked',false).prop('disabled',true);
	}
});*/


var btn = document.querySelector('#btn_group');
var btn_ubah = btn.querySelector('#btnUbah');
var btn_cetak_pdf = btn.querySelector('#btnCetakPdf');
var btn_cetak_dot_matrix = btn.querySelector('#btnCetakDotMatrix');
var btn_simpan = btn.querySelector('#btnSimpan');
var chb_reaksi = document.querySelector('#inputIsReaksiTransfusi');
var chb_batal = document.querySelector('#inputIsBatalDistribusi');
var chb_retur = document.querySelector('.toretur');

btn_ubah.addEventListener('click', function(e) {

	var statusDistribusi = _transDistribusi.hiddenCurrentStatus.val();
	_transDistribusi.btnSimpanDistribusi.prop('disabled',false);
	_transDistribusi.btnBatalAction.prop('disabled',false);
	if( statusDistribusi == 'batal '){

	}

	_transDistribusi.inputTglDistribusi.prop('disabled', false);
	_transDistribusi.inputJamDistribusi.prop('disabled', false);
	_transDistribusi.inputNamaPengambil.prop('disabled', false);
	_transDistribusi.inputNamaPengambil.prop('readonly', false);

	if( _transDistribusi.hiddenStatusDistribusi.val() == 1 ){
		_transDistribusi.inputIsReaksiTransfusi.prop('disabled',false);
		_transDistribusi.inputIsBatalDistribusi.prop('disabled',false);
	}

	_transDistribusi.hidetimedistribusi.show();
});

btn_cetak_pdf.addEventListener('click', function(e) {
	var url = "<?php echo site_url('uptd/trans_distribusi/cetakPdfBuktiPenyerahan') ?>" + "?id_distribusi=" + $('#hiddenIdDistribusi').val();
	var windowName = 'BUKTI PENYERAHAN DARAH';
	window.open(url, windowName, "height=900,width=900");
});

btn_cetak_dot_matrix.addEventListener('click', function(e) {
	$.ajax({
		url: "<?php echo site_url('uptd/trans_distribusi/cetak_bukti_penyerahan') ?>",
		dataType: "json",
		type: "post",
		data:{id_distribusi:$('#hiddenIdDistribusi').val()},
		beforeSend:function(){
			$('#loading').modal("show");
		}
	}).done(function(response){
		$('#loading').modal("hide");
		bootbox.alert(response.message);
	}).fail(function(){
		$('#loading').modal("hide");
		bootbox.alert("Gagal cetak dokumen");
	});
});

chb_reaksi.addEventListener('change', function(e){
	if( $(this).is(':checked') ){
		_transDistribusi.setDisableFormReaksi(false);
		_transDistribusi.setDisableFormBatal(true);
		_transDistribusi.inputIsBatalDistribusi.prop('checked',false);
	}else{
		_transDistribusi.setDisableFormReaksi(true);
		_transDistribusi.setDisableFormBatal(false);
	}
	$('.toretur:checked').not(":disabled").prop('checked',false);
});

chb_batal.addEventListener('change', function(e){
	if( $(this).is(':checked') ){
		_transDistribusi.setDisableFormBatal(false);
		_transDistribusi.setDisableFormReaksi(true);
		_transDistribusi.inputIsReaksiTransfusi.prop('checked',false);
	}else{
		_transDistribusi.setDisableFormBatal(true);
		_transDistribusi.setDisableFormReaksi(false);
	}
	$('.toretur:checked').not(":disabled").prop('checked',false);
});

btn_simpan.addEventListener('click', function(e) {
	var totalDataToRetur = $('.toretur').not(":disabled").length;
	var totalCheckedDataToRetur = $('.toretur:checked').not(":disabled").length;
	var totalDistribusi = $('.chb-distirbusi:checked').not(':disabled').length;
	var isBatalChecked = _transDistribusi.inputIsBatalDistribusi.is(':checked');
	let idDistribusi = $('#hiddenIdDistribusi').val();

	if( totalDistribusi == 0 && isBatalChecked == false && idDistribusi == ""){
		bootbox.alert("Silahkan pilih data yang akan didistribusi");
		return false;
	}

	if( parseInt(totalDataToRetur) > 0 )
	{
		if( parseInt(totalDataToRetur) == parseInt(totalCheckedDataToRetur) )
		{
			bootbox.alert("<div class=\"alert alert-info\">Data komponen darah tidak bisa diretur. Harus ada minimal 1 kantong tersisa.  <br>Silahkan gunakan fitur batal distribusi untuk meretur seluruhnya </div>");
			return false;
		}
	}

	_transDistribusi.saveDistribusi();
});

function changeReaksi( obj )
{
	// if( $(this).is(':checked') ){
	// 	_transDistribusi.setDisableFormReaksi(false);
	// 	_transDistribusi.setDisableFormBatal(true);
	// 	_transDistribusi.inputIsBatalDistribusi.prop('checked',false);
	// }else{
	// 	_transDistribusi.setDisableFormReaksi(true);
	// 	_transDistribusi.setDisableFormBatal(false);
 // 	}
}

function changeBatal( obj )
{
	// if( $(this).is(':checked') ){
	// 	_transDistribusi.setDisableFormBatal(false);
	// 	_transDistribusi.setDisableFormReaksi(true);
	// 	_transDistribusi.inputIsReaksiTransfusi.prop('checked',false);
	// }else{
	// 	_transDistribusi.setDisableFormBatal(true);
	// 	_transDistribusi.setDisableFormReaksi(false);
	// }
}

function disableReaksiNBatal(obj)
{
	if( $(this).is(':checked') ){
		$('#inputIsReaksiTransfusi').prop('checked',false);
		$('#inputIsBatalDistribusi').prop('checked',false);
	}
}

$(document).on("keypress", function(e){
	if( e.keyCode == 13 ){
		e.preventDefault();
		return false;
	}
});

</script>

<?php $this->load->view('view_modal_cari_distribusi_labu_darah'); ?>

<script type="text/css" src="<?php echo base_url() ?>assets/css/global/global-function.css"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/global-function.js"></script>