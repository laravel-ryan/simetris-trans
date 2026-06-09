<?php echo init_bootstrap_table(2); ?>
<style type="text/css">
	.input-prepend .left-col{
		margin-bottom: 2px;
		text-align: left;
		width: 120px;
	}
	.add-on {
		margin-top: 0px !important;
	}
	.wrapper-judul {
		background-color: #333333 !important;
	}
	h4.judul {
		display: inline-block;
		margin: 10px;
		padding: 0px;
		color: #FFFFFF;
	}

	.span-form-radio {
		display: inline-block !important;
		margin-top: 5px;
		margin-left: 10px !important;
	}

	.span-form-radio>label {
		padding-left: 10px;
	}

	.modal-medium-width {
		width: 50%;
	}

	.input-date {
		width: 60px;
	}

	.fixed-table-container {
		background-color: #FFFFFF !important;
	}

	#tableCariDataPengirimanDarah td,
	#tableCariDataPenerimaanDarah td {
		cursor: pointer;
	}
</style>
<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI PENERIMAAN LABU DARAH</span>
</div>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
	</div>
</div>

<div class="row-fluid">
	<div class="btn-group">
		<button class="btn btn-info" id="btnModalCariTransaksiPengiriman"><i class="fa fa-search"></i> Cari Transaksi Pengiriman</button>
		<!-- <button class="btn btn-primary" id="btnAddRowKantongDarah"><i class="fa fa-plus"></i> Tambah Baru</button> -->
		<button class="btn btn-success" id="btnSimpanTransaksi" disabled><i class="fa fa-save"></i> Simpan Transaksi</button>
		<button class="btn btn-danger" id="btnBatalTransaksi" disabled><i class="fa fa-times"></i> Batal Transaksi</button>
		<button class="btn btn-warning" id="btnEditTransaksi" disabled><i class="fa fa-edit"></i> Ubah Transaksi</button>
		<button class="btn btn-inverse" id="btnCetakTransaksi" disabled><i class="fa fa-print"></i> Cetak Bukti Transaksi</button>
		<button class="btn btn-primary" id="btnDownloadExcel" disabled><i class="fa fa-download"></i> Download Excel</button>
		<button class="btn btn-info" id="btnModalCariTransaksiPenerimaan"><i class="fa fa-search"></i> Cari Transaksi Penerimaan</button>

	</div>
</div>
<div class="row-fluid well">
	<form method="post" action="" class="form-inline" id="formPenerimaanKantongDarah">
		<div class="span6 well">
			<h5>DATA PENGIRIMAN</h5>
			<div class="input-prepend">
				<span class="add-on left-col">
					<label for="inputTglDaftar">Tanggal Pengiriman</label>
				</span>
				<input type="hidden" name="inputIdTransaksiPengiriman" id="inputIdTransaksiPengiriman" value="">
				<input id="inputTglPengiriman" type="text" name="inputTglPengiriman" class="input-date" readonly value="" style="width: 206px;">
			</div>
			<div class="input-prepend">
				<span class="add-on left-col">
					<label for="inputNoRegPengiriman">No. Reg Pengiriman</label>
				</span>
				<input id="inputNoRegPengiriman" type="text" name="inputNoRegPengiriman" readonly>
			</div>
			<div class="input-prepend">
				<span class="add-on left-col">
					<label for="inputNamaPetugas">Nama Petugas</label>
				</span>
				<input id="inputKodePetugasPengiriman" type="text" name="inputKodePetugasPengiriman" readonly>
			</div>
		</div>
		<div class="span6 well">
			<h5>DATA PENERIMAAN</h5>
			<div class="input-prepend">
				<span class="add-on left-col">
					<label for="inputTglDaftar">Tanggal Penerimaan</label>
				</span>
				<input type="hidden" name="inputIdTransaksiPenerimaan" id="inputIdTransaksiPenerimaan" value="">
				<input id="inputTglPenerimaan" type="text" name="inputTglPenerimaan" class="input-date" readonly value="<?php echo date('d-m-Y H:i') ?>" style="width: 206px;">
			</div>
			<div class="input-prepend">
				<span class="add-on left-col">
					<label for="inputNoRegPenerimaan">No. Reg Penerimaan</label>
				</span>
				<input id="inputNoRegPenerimaan" type="text" name="inputNoRegPenerimaan" readonly>
			</div>
			<div class="input-prepend">
				<span class="add-on left-col">
					<label for="inputNamaPetugas">Nama Petugas</label>
				</span>
				<select id="inputKodePetugasPenerimaan" name="inputKodePetugasPenerimaan" disabled>
					<option value="">...</option>
					<?php 
						if($pegawai_pengirim->num_rows() > 0): 
							foreach($pegawai_pengirim->result() as $pegawai):
					?>
								<option value="<?php echo $pegawai->kode_pegawai; ?>"><?php echo $pegawai->nama_pegawai; ?></option>
					<?php 
							endforeach;
						endif; 
					?>
				</select>
			</div>
		</div>
	</form>
</div>

<div class="row-fluid well">
	<div class="row-fluid">
		<div class="row-fluid wrapper-judul">
			<div class="span8">
				<h4 class="judul">DATA PENERIMAAN LABU DARAH</h4>
			</div>
			<div class="span2 text-right">
				<input type="text" id="inputCariDataLabu" name="inputCariDataLabu" placeholder="Cari data" disabled style="width: 200px; margin-right: 10px; margin-top: 5px;">
			</div>
			<div class="span2 text-right">
				<label style="margin-top:8px; margin-right: 10px;"><input type="checkbox" id="chbStatusTerima" disabled onChange="objPenerimaanKantongDarah.checkAllStatusTerima()" /> CHECK ALL STATUS TERIMA</label>
			</div>
		</div>
	</div>
	<div class="row-fluid">
		<div id="hotDataPenerimaanKantongDarah"></div>
	</div>
</div>

<div id="modalCariTransaksiPengiriman" class="modal hide fade modal-medium-width modal-center" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlPencarianLabel"><span id="judulWo">Pencarian Data Pengiriman</span></h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<div class="span6">
				<form method="post" action="" id="formPencarianDataTransaksiPengiriman" class="form-inline">
					<input type="hidden" name="isTerima" value="1">
					<input type="hidden" name="isFinal" value="1">
					<div class="inputContainer">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputCariTglAwalPengiriman">Tanggal Pengiriman</label>
							</span>
							<div id="dateCariTglRegDonorAftap" class="input-append date">
								<input type="text" id="inputCariTglAwalPengiriman" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" name="inputCariTglAwalPengiriman" data-placement="bottom" value="<?php echo date('d-m-Y') ?>">
								<span class="add-on">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
								</span>
							</div>
						</div>
						<span>s/d</span>
						<div id="dateCariTglRegDonorAkhirAftap" class="input-append date" style="margin-top: -1px;">
							<input type="text" id="inputCariTglAkhirPengiriman" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" name="inputCariTglAkhirPengiriman" data-placement="bottom" value="<?php echo date('d-m-Y') ?>">
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>
					</div>
					<div class="inputContainer">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputCariKodePegawaiPengirim">Pegawai pengirim</label>
							</span>
							<select id="inputCariKodePegawaiPengirim" name="inputCariKodePegawaiPengirim">
								<option value="">...</option>
								<?php 
									if($pegawai_pengirim->num_rows() > 0): 
										foreach($pegawai_pengirim->result() as $pegawai):
								?>
											<option value="<?php echo $pegawai->kode_pegawai; ?>"><?php echo $pegawai->nama_pegawai; ?></option>
								<?php 
										endforeach;
									endif; 
								?>
							</select>
						</div>
					</div>
					<div class="inputContainer">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputCariNoRegistrasiPengiriman">No. Reg Pengiriman</label>
							</span>
							<input id="inputCariNoRegistrasiPengiriman" type="text" name="inputCariNoRegistrasiPengiriman">
						</div>
					</div>
					<div class="inputContainer">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputCariNoBarcodePengiriman">No. Barcode</label>
							</span>
							<input id="inputCariNoBarcodePengiriman" type="text" name="inputCariNoBarcodePengiriman">
						</div>
					</div>
				</form>
			</div>
		</div>
		<div class="row-fluid well">
			<div class="row-fluid wrapper-judul">
				<div class="span8">
						<h4 class="judul">HASIL PENCARIAN</h4>
				</div>
				<div class="span4">
					<div class="text-right" style="margin-top: 5px; margin-right: 5px;">
						<div class="btn-group">
							<button class="btn btn-success" id="btnCariTransaksiPengiriman"><i class="fa fa-search"></i> Cari</button>
						</div>
					</div>
				</div>
			</div>
			<div class="row-fluid">
				<table id="tableCariDataPengirimanDarah" data-toggle="table" data-height="350" data-method="post" data-content-type="application/x-www-form-urlencoded" data-click-to-select="true" data-pagination="true">
					<thead>
						<tr>
							<th data-field="no">NO</th>
							<th data-field="no_dokumen">NO REG PENGIRIMAN</th>
							<th data-field="tgl_kirim">TGL PENGIRIMAN</th>
							<th data-field="nama_pegawai">NAMA PENGIRIM</th>
							<th data-field="jml_labu">JUMLAH LABU</th>
							<th data-field="count_labu_diterima">JUMLAH KANTONG DITERIMA</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		 <button id="btnBatalPencarian" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div>

<div id="modalCariTransaksiPenerimaan" class="modal hide fade modal-medium-width modal-center" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlPencarianLabel"><span id="judulWo">Pencarian Data Penerimaan</span></h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<div class="span6">
				<form method="post" action="" id="formPencarianDataTransaksiPenerimaan" class="form-inline">
					<div class="inputContainer">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputCariTglAwalPenerimaan">Tanggal Penerimaan</label>
							</span>
							<div id="dateCariTglRegDonorAftap" class="input-append date">
								<input type="text" id="inputCariTglAwalPenerimaan" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" name="inputCariTglAwalPenerimaan" data-placement="bottom" value="<?php echo date('d-m-Y') ?>">
								<span class="add-on">
									<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
								</span>
							</div>
						</div>
						<span>s/d</span>
						<div id="dateCariTglRegDonorAkhirAftap" class="input-append date" style="margin-top: -1px;">
							<input type="text" id="inputCariTglAkhirPenerimaan" class="input-date date-masked" data-autoclose="true" data-format="dd-mm-yyyy" name="inputCariTglAkhirPenerimaan" data-placement="bottom" value="<?php echo date('d-m-Y') ?>">
							<span class="add-on">
								<i data-time-icon="icon-time" data-date-icon="icon-calendar" class="icon-calendar"></i>
							</span>
						</div>
					</div>
					<div class="inputContainer">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputCariKodePegawaiPengirim">Pegawai pengirim</label>
							</span>
							<select id="inputCariKodePegawaiPengirim" name="inputCariKodePegawaiPengirim">
								<option value="">...</option>
								<?php 
									if($pegawai_pengirim->num_rows() > 0): 
										foreach($pegawai_pengirim->result() as $pegawai):
								?>
											<option value="<?php echo $pegawai->kode_pegawai; ?>"><?php echo $pegawai->nama_pegawai; ?></option>
								<?php 
										endforeach;
									endif; 
								?>
							</select>
						</div>
					</div>
					<div class="inputContainer">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputCariNoRegistrasiPenerimaan">No. Reg Penerimaan</label>
							</span>
							<input id="inputCariNoRegistrasiPenerimaan" type="text" name="inputCariNoRegistrasiPenerimaan">
						</div>
					</div>
					<div class="inputContainer">
						<div class="input-prepend">
							<span class="add-on left-col">
								<label for="inputCariNoBarcodePenerimaan">No. Barcode</label>
							</span>
							<input id="inputCariNoBarcodePenerimaan" type="text" name="inputCariNoBarcodePenerimaan">
						</div>
					</div>
				</form>
			</div>
		</div>
		<div class="row-fluid well">
			<div class="row-fluid wrapper-judul">
				<div class="span8">
						<h4 class="judul">HASIL PENCARIAN</h4>
				</div>
				<div class="span4">
					<div class="text-right" style="margin-top: 5px; margin-right: 5px;">
						<div class="btn-group">
							<button class="btn btn-success" id="btnCariTransaksiPenerimaan"><i class="fa fa-search"></i> Cari</button>
						</div>
					</div>
				</div>
			</div>
			<div class="row-fluid">
				<table id="tableCariDataPenerimaanDarah" data-toggle="table" data-height="350" data-method="post" data-content-type="application/x-www-form-urlencoded" data-click-to-select="true" data-pagination="true">
					<thead>
						<tr>
							<th data-field="no">NO</th>
							<th data-field="no_reg_penerimaan">NO REG PENERIMAAN</th>
							<th data-field="tgl_penerimaan_kantong">TGL PENERIMAAN</th>
							<th data-field="nama_pegawai_penerima">NAMA PENERIMA</th>
							<th data-field="jml_kantong_diterima">JUMLAH DITERIMA</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
	<div class="modal-footer">
		 <button id="btnBatalPencarian" class="btn btn-danger" data-dismiss="modal" aria-hidden="true">Tutup</button>
	</div>
</div>

<div id="modalBatalTransaksiPenerimaan" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlPencarianLabel"><span id="judulWo">Form Batal Transaksi</span></h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid well">
			<input type="hidden" name="inputHiddenIdTransaksi" id="inputHiddenIdTransaksi" value="">
			<textarea id="inputAlasanBatalTransaksi" name="inputAlasanBatalTransaksi" rows="4" style="width: 98%" placeholder="Masukkan alasan batal"></textarea>
		</div>
	</div>
	<div class="modal-footer">
		<button id="btnSimpanBatalTransaksiPenerimaanLabu" class="btn btn-success"><i class="fa fa-save"></i>  Simpan</button>
		<button id="btnBatalPencarian" class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="fa fa-times"></i> Tutup</button>
	</div>
</div>


<br><br>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>
<script type="text/javascript">

var PenerimaanKantongDarah = function(){
	self = this;

	this.inputIdTransaksiPengiriman = $('#inputIdTransaksiPengiriman');
	this.inputNoRegPengiriman = $('#inputNoRegPengiriman');
	this.inputKodePetugasPengiriman = $('#inputKodePetugasPengiriman');
	this.inputTglPengiriman = $('#inputTglPengiriman');
	this.inputTglPenerimaan = $('#inputTglPenerimaan');
	this.inputNoRegPenerimaan = $('#inputNoRegPenerimaan');
	this.inputKodePetugasPenerimaan = $('#inputKodePetugasPenerimaan');
	this.inputCariTglAwalPengiriman = $('#inputCariTglAwalPengiriman');
	this.inputCariTglAkhirPengiriman = $('#inputCariTglAkhirPengiriman');
	this.inputCariKodePegawaiPengirim = $('#inputCariKodePegawaiPengirim');
	this.inputCariNoRegistrasiPengiriman = $('#inputCariNoRegistrasiPengiriman');
	this.inputCariTglAwalPenerimaan = $('#inputCariTglAwalPenerimaan');
	this.inputCariTglAkhirPenerimaan = $('#inputCariTglAkhirPenerimaan');
	this.inputCariKodePegawaiPengirim = $('#inputCariKodePegawaiPengirim');
	this.inputCariNoRegistrasiPenerimaan = $('#inputCariNoRegistrasiPenerimaan');
	this.btnCariTransaksiPenerimaan = $('#btnCariTransaksiPenerimaan');
	this.inputHiddenIdTransaksi = $('#inputHiddenIdTransaksi');
	this.inputAlasanBatalTransaksi = $('#inputAlasanBatalTransaksi');
	this.btnSimpanBatalTransaksiPenerimaanLabu = $('#btnSimpanBatalTransaksiPenerimaanLabu');
	this.tableCariDataPengirimanDarah = $('#tableCariDataPengirimanDarah');
	this.tableCariDataPenerimaanDarah = $('#tableCariDataPenerimaanDarah');
	this.modalCariTransaksiPengiriman = $('#modalCariTransaksiPengiriman');
	this.modalCariTransaksiPenerimaan = $('#modalCariTransaksiPenerimaan');
	this.modalBatalTransaksiPenerimaan = $('#modalBatalTransaksiPenerimaan');
	this.classDate = $('.date');
	this.btnModalCariTransaksiPengiriman = $('#btnModalCariTransaksiPengiriman');
	this.btnSimpanTransaksi = $('#btnSimpanTransaksi');
	this.btnBatalTransaksi = $('#btnBatalTransaksi');
	this.btnEditTransaksi = $('#btnEditTransaksi');
	this.btnModalCariTransaksiPenerimaan = $('#btnModalCariTransaksiPenerimaan');
	this.btnCariTransaksiPengiriman = $('#btnCariTransaksiPengiriman');
	this.formPencarianDataTransaksiPengiriman = $('#formPencarianDataTransaksiPengiriman');
	this.loading = $('#loading');
	this.formPenerimaanKantongDarah = $('#formPenerimaanKantongDarah');
	this.formPencarianDataTransaksiPenerimaan = $('#formPencarianDataTransaksiPenerimaan');
	this.inputIdTransaksiPenerimaan = $('#inputIdTransaksiPenerimaan');
	this.btnCetakTransaksi = $('#btnCetakTransaksi');
	this.btnDownloadExcel = $('#btnDownloadExcel');
	this.chbStatusTerima = $('#chbStatusTerima');
	this.inputCariDataLabu = $('#inputCariDataLabu');

	this.hotDataPenerimaanKantongDarah = $('#hotDataPenerimaanKantongDarah');
	this.hotDataPenerimaanKantongDarahInstance;

	this.urlSearchDataTransaksiPengiriman = "<?php echo site_url("uptd/pengiriman_kantong_darah/ajax_search_data_transaksi"); ?>";
	this.urlGetDataLabuTerkirim             = "<?php echo site_url("uptd/penerimaan_labu_darah/ajax_get_data_kantong"); ?>";
	this.urlSavePenerimaanKantongDarah = "<?php echo site_url("uptd/penerimaan_labu_darah/ajax_save_penerimaan_kantong_darah"); ?>";
	this.urlSearchDataTransaksiPenerimaan = "<?php echo site_url("uptd/penerimaan_labu_darah/ajax_search_data_penerimaan_kantong_darah"); ?>";
	this.urlGetDataLabuDiterima = "<?php echo site_url("uptd/penerimaan_labu_darah/ajax_get_data_kantong_diterima"); ?>";
	this.urlSaveBatalTransaksi = "<?php echo site_url("uptd/penerimaan_labu_darah/ajax_save_batal_transaksi_penerimaan_labu"); ?>";
	this.urlBatalDataLabuPenerimaan = "<?php echo site_url("uptd/penerimaan_labu_darah/ajax_save_batal_penerimaan_labu"); ?>";
	this.urlCetakBuktiPenerimaan = "<?php echo site_url("uptd/penerimaan_labu_darah/cetak_bukti_penerimaan_kantong_darah"); ?>";
	this.urlDownloadExcelPenerimaan = "<?php echo site_url("uptd/penerimaan_labu_darah/download_excel_penerimaan_kantong_darah"); ?>";
	this.urlSearchDataKantong       = "<?php echo site_url("uptd/penerimaan_labu_darah/ajax_search_kantong"); ?>";

	this.initPenerimaanKantongDarah = function(){
		this.initGridDataKantongDarah();
		this.classDate.datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});
	};

	this.initGridDataKantongDarah = function(){
		this.hotDataPenerimaanKantongDarah.handsontable({
			data: [],
			rowHeaders:false,
			fillHandle: false,
			autoWrapRow: false,
			currentRowClassName: 'currentRow',
			multiSelect :false,
			height:250,
			width: function () {
				return self.hotDataPenerimaanKantongDarah.width();
			},
			dataSchema: {
				NO_BARCODE:null,
				NO_KANTONG:null,
				GOLONGAN_DARAH:null,
				JENIS_KOMPONEN:null,
				JENIS_KANTONG:null,
				VOLUME_DARAH:null,
				KONDISI_KEMASAN_TERIMA:null,
				SUHU_KEMASAN_TERIMA:null,
				SUHU_KEMASAN_TERIMA:null,
				STATUS_PENERIMAAN:null
			},
			columns: 
			[
				{data:'no', width:50, type:'text',readOnly:true},
				{data:'no_barcode', width:130, type:'text',readOnly:true},
				{data:'no_kantong', width:130, type:'text',readOnly:true},
				{data:'golongan_darah', width:80, type:'text',readOnly:true},
				{data:'jenis_komponen', width:170, type:'text',readOnly:true},
				{data:'jenis_kantong', width:120, type:'text',type:'text',readOnly:true},
				{data:'volume_darah', width:120, type:'text',readOnly:true},
				{data:'kondisi_kemasan_terima', width:120, type:'autocomplete',source:["Baik","Rusak"]},
				{data:'suhu_kemasan_terima', width:120, type:'text'},
				{data:'status_penerimaan', width:120,type:'checkbox',checkedTemplate: '1',uncheckedTemplate: '0',align:'center'},
				{data:'aksi', width:80, type:'text'},
			],
			colHeaders: 
			[
				'NO',
				'NO BARCODE',
				'NO KANTONG',
				'GOL DARAH',
				'JENIS KOMPONEN DARAH',
				'JENIS KANTONG',
				'VOLUME DARAH',
				'KONDISI KANTONG',
				'SUHU PENERIMAAN',
				'STATUS TERIMA',
				'AKSI'
			],
			afterChange: function(chg, src) {
				if( src == 'edit' || src == 'paste' )
				{
					if( chg )
					{	
						var field 	= chg[0][1];
						var row 	= chg[0][0];
						var value 	= chg[0][3];
					}
				}
			},
			afterCreateRow: function(index,num){
				let countData = self.hotDataPenerimaanKantongDarah.handsontable('getData');
			},
			afterSelection: function (r, c, r2, c2) {
				getSelected = self.hotDataPenerimaanKantongDarah.handsontable('getSelected');
			},
			beforeKeyDown: function(evt,a,b) {

			},
			cells: function(row, col, prop) {
				this.renderer = self.renderHotDataPenerimaanKantongDarah;
			},
			afterRender: function(){
				//$('#contentMasterBarang table.htCore thead').empty().prepend(replacement_th_hot);
			}
		});

		self.hotDataPenerimaanKantongDarahInstance = this.hotDataPenerimaanKantongDarah.handsontable('getInstance');
	};

	this.renderHotDataPenerimaanKantongDarah =  function(instance, td, row, col, prop, value, cellProperties) {
		var data = self.hotDataPenerimaanKantongDarah.handsontable('getDataAtRow', row);
		if (cellProperties.type === 'checkbox') {
			Handsontable.CheckboxCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'numeric') {
			Handsontable.NumericCell.renderer.apply(this, arguments);
		} else if (cellProperties.type === 'autocomplete') {
			Handsontable.AutocompleteCell.renderer.apply(this, arguments);
			td.title = 'Ketik untuk menampilkan pilihan...';
			return true;
		} else if (cellProperties.type === 'date') {
			Handsontable.DateCell.renderer.apply(this, arguments);
			return true;
		} else {
			Handsontable.TextCell.renderer.apply(this, arguments);
		}
		
		// Render row numbers for NO column
		if (prop === 'no') {
			td.innerHTML = row + 1;
		}

		// if( prop === 'STATUS_PENERIMAAN' ){
		// 	if(data.ID_PENERIMAAN != null){
		// 		cellProperties.readOnly = true;
		// 	}else{
		// 		cellProperties.readOnly = false;
		// 	}
		// }

		if (prop === 'aksi') 
		{
			var curIdTransaksi = self.hotDataPenerimaanKantongDarah.handsontable('getDataAtRowProp',row,'id_transaksi');
			var curIdPenerimaan = self.hotDataPenerimaanKantongDarah.handsontable('getDataAtRowProp',row,'id_penerimaan');
			var statusTerimaSample = self.hotDataPenerimaanKantongDarah.handsontable('getDataAtRowProp',row,'status_penerimaan');

			var $icon = $('<div style="text-align:center"><i style="color:white;" class="icon-white fa fa-times"></i> Batal</div>');
			$(td).empty().append($icon);
			$(td).css('cursor', 'pointer');

			var title = 'Hapus Transaksi';
			td.setAttribute('rel', 'tooltip');
			td.setAttribute('data-container', 'body');
			td.setAttribute('data-html', 'true');
			td.setAttribute('title', title);
			
			// Enable button only if status_penerimaan == 1 (sudah diterima) AND has id_penerimaan
			if( statusTerimaSample == 1  && curIdPenerimaan != null ){
				$(td).addClass('btn-danger');
			}else{
				$(td).addClass('btn-silver');
				$(td).css('cursor', 'not-allowed');
				$(td).css('opacity', '0.5');
			}

			$(td).on('click', function(event) {
				var selected = self.hotDataPenerimaanKantongDarah.handsontable('getSelected');
				var row_selected = selected[0];
				var isDisabledBtnSimpan = self.btnSimpanTransaksi.prop('disabled');

				if( isDisabledBtnSimpan ){
					console.log('disabled btn simpan');
					return false;
				}

				if( statusTerimaSample == 1 && curIdPenerimaan != null )
				{
					bootbox.confirm("Apakah anda yakin akan membatalkan penerimaan kantong darah ini?", function(result){
						if(result == true){
							$.ajax({
								url:self.urlBatalDataLabuPenerimaan,
								type: "post",
								dataType: "json",
								data:{id_transaksi:curIdTransaksi,id_penerimaan:curIdPenerimaan},
								beforeSend:function(){
									self.loading.modal("show");
								}
							}).done(function(response){
								if(response.status == 1)
								{
									self.hotDataPenerimaanKantongDarahInstance.alter('remove_row', row_selected);
									self.inputIdTransaksiPengiriman.val('');
									self.inputNoRegPengiriman.val('');
									self.inputKodePetugasPengiriman.val('');
									self.inputIdTransaksiPenerimaan.val('');
									self.inputTglPenerimaan.val('');
									self.inputNoRegPenerimaan.val('');
									self.inputKodePetugasPenerimaan.val('');
								}
								bootbox.alert(response.message);
							}).fail(function(){
								self.loading.modal("hide");
								bootbox.alert("Gagal membatalkan kantong darah. Silahkan ulangi");
							}).always(function(){
								self.loading.modal("hide");
							});
						}
					});
				}
				else
				{
					return false;
				}
				event.stopImmediatePropagation();
			});
		}
	};

	this.searchDataPengirimanLabu = function(){
		this.tableCariDataPengirimanDarah.bootstrapTable("refreshOptions",{
			url:self.urlSearchDataTransaksiPengiriman,
			queryParams:self.formPencarianDataTransaksiPengiriman.serializeObject(),
			onClickRow:function(row){
				self.getDataKantong(row.tkldu_id);
			},
			onLoadSuccess:function(data,status,jxhr){
				if(data.length == 0){
					bootbox.alert("Data tidak ditemukan");
				}
			}
		});
	};

	this.getDataKantong = function(idTransaksiPengiriman,idTransaksiPenerimaan,statusPenerimaan){
		$.ajax({
			url: self.urlGetDataLabuTerkirim,
			type: "post",
			dataType: "json",
			data:{
				id_transaksi_pengiriman:idTransaksiPengiriman,
				id_transaksi_penerimaan:idTransaksiPenerimaan,
				status_penerimaan:statusPenerimaan
			},
			beforeSend: function(){
				self.loading.modal("show");
			}
		}).done(function(response){
			console.log(response);
			if(response.status == 1){
				self.modalCariTransaksiPengiriman.modal("hide");
				self.setDataAfterSearchPengiriman(response.data);
			}
		}).fail(function(){
			bootbox.alert("Gagal ambil data pengiriman labu darah");
		}).always(function(){
			self.loading.modal("hide");
		});
	};

	this.setDataAfterSearchPengiriman = function(data){
		this.inputIdTransaksiPengiriman.val(data.data_detail['id_pengiriman']);
		this.inputNoRegPengiriman.val(data.data_detail['no_reg_pengiriman']);
		
		// Remove readonly temporarily to set value, then restore it
		this.inputKodePetugasPengiriman.prop('readonly', false);
		this.inputKodePetugasPengiriman.val(data.data_detail['nama_pegawai_pengirim']);
		this.inputKodePetugasPengiriman.prop('readonly', true);
		
		this.inputTglPengiriman.val(data.data_detail['tgl_pengiriman']);
		this.inputIdTransaksiPenerimaan.val(data.data_detail['id_penerimaan']);
		this.inputTglPenerimaan.val(data.data_detail['tgl_penerimaan']);
		this.inputNoRegPenerimaan.val(data.data_detail['no_reg_penerimaan']);
		
		// Enable dropdown before setting value
		this.inputKodePetugasPenerimaan.prop('disabled', false);
		this.inputKodePetugasPenerimaan.val(data.data_detail['kode_pegawai_penerima']);
		
		// If transaction already saved (id_penerimaan exists), disable dropdown
		if(data.data_detail['id_penerimaan']) {
			this.inputKodePetugasPenerimaan.prop('disabled', true);
		}
		
		this.hotDataPenerimaanKantongDarahInstance.loadData(data.data_labu);
		this.btnSimpanTransaksi.prop('disabled', false);
		this.modalCariTransaksiPenerimaan.modal('hide');

		this.chbStatusTerima.prop('disabled', false);
		this.inputCariDataLabu.prop('disabled', false);
	};

	this.savePenerimaanLabuDarah = function(){
		if( this.inputIdTransaksiPengiriman.val() == "" ){
			bootbox.alert("Silahkan pilih data kantong yang akan diterima. Gunakan pencarian data pengiriman");
			return false;
		}

		if( this.inputKodePetugasPenerimaan.val() == "" ){
			bootbox.alert("Silahkan pilih petugas penerima kantong");
			return false;
		}

		$.ajax({
			url: self.urlSavePenerimaanKantongDarah,
			type: "post",
			dataType: "json",
			data:{
				formdata: self.formPenerimaanKantongDarah.serializeObject(),
				data_kantong: self.hotDataPenerimaanKantongDarah.handsontable('getData')
			},
			beforeSend: function(){
				self.loading.modal('show');
			}
		}).done(function(response){
			if(response.status == 1){
				self.getDataKantong( self.inputIdTransaksiPengiriman.val(), response.data['id_transaksi_penerimaan'],2 );
				self.inputNoRegPenerimaan.val(response.data['kode_reg_penerimaan']);
				self.inputIdTransaksiPenerimaan.val(response.data['id_transaksi_penerimaan']);
				//self.btnSimpanTransaksi.prop('disabled',true);
				//self.btnBatalTransaksi.prop('disabled',true);
			}
			bootbox.alert(response.message);
		}).fail(function(response){
			bootbox.alert("Terjadi kesalahan sistem. Data tidak bisa disimpan");
		}).always(function(){
			self.loading.modal('hide');
		})
	};

	this.searchDataTransaksiPenerimaan = function(){
		this.tableCariDataPenerimaanDarah.bootstrapTable("refreshOptions",{
			url:self.urlSearchDataTransaksiPenerimaan,
			queryParams:self.formPencarianDataTransaksiPenerimaan.serializeObject(),
			onClickRow:function(row){
				self.setDataAfterSearchPenerimaan(row.id_penerimaan);
			},
			onLoadSuccess:function(data,status,jxhr){
				if(data.length == 0){
					bootbox.alert("Data tidak ditemukan");
				}
			}
		});
	};

	this.setDataAfterSearchPenerimaan = function(idTransaksiPenerimaan){
		$.ajax({
			url: self.urlGetDataLabuDiterima,
			type: "post",
			dataType: "json",
			data:{id_transaksi_penerimaan:idTransaksiPenerimaan},
			beforeSend: function(){
				self.loading.modal("show");
			}
		}).done(function(response){
			if(response.status == 1)
			{
				self.setDataAfterSearchPengiriman(response.data);
				self.btnEditTransaksi.prop('disabled', false);
				self.btnSimpanTransaksi.prop('disabled', true);
				self.btnCetakTransaksi.prop('disabled', false);
				self.btnDownloadExcel.prop('disabled', false);
			}
		}).fail(function(){
			bootbox.alert("Gagal ambil data pengiriman labu darah");
		}).always(function(){
			self.loading.modal("hide");
		});
	};

	this.saveBatalTransaksi = function(){
		let idTransaksi = this.inputHiddenIdTransaksi.val();
		let alasanBatal = this.inputAlasanBatalTransaksi.val();

		if( idTransaksi == "" ){
			bootbox.alert("Silahkan pilih data transaksi yang akan dibatalkan");
			return false;
		}

		if( alasanBatal == "" ){
			bootbox.alert("Silahkan masukkan alasan batal");
			return false;
		}

		bootbox.confirm("Apakah anda yakin akan membatalkan transaksi ini?", function(result){
			if(result == true)
			{
				$.ajax({
					url: self.urlSaveBatalTransaksi,
					type: "post",
					dataType: "json",
					data:{id_transaksi:idTransaksi, alasan_batal:alasanBatal},
					beforeSend: function(){
						self.loading.modal("show");
					}
				}).done(function(response){
					if(response.status == 1){
						self.modalBatalTransaksiPenerimaan.modal("hide");
						self.resetFormPenerimaan();
						self.hotDataPenerimaanKantongDarahInstance.loadData([]);
					}
					bootbox.alert(response.message);
				}).fail(function(){
					bootbox.alert("Gagal memproses request");
				}).always(function(){
					self.loading.modal("hide");
				});
			}
		});
	};

	this.resetFormPenerimaan = function(){
		this.inputIdTransaksiPengiriman.val('');
		this.inputTglPengiriman.val('');
		this.inputNoRegPengiriman.val('');
		this.inputKodePetugasPengiriman.val('');
		this.inputIdTransaksiPenerimaan.val('');
		this.inputTglPenerimaan.val('');
		this.inputNoRegPenerimaan.val('');
		this.inputKodePetugasPenerimaan.val('');
	};

	this.resetFormCariPengiriman = function(){
		$('#formPencarianDataTransaksiPengiriman').find('input:text, select').each(function(i, elm) {
			$(elm).val('');
		});
		this.inputCariTglAwalPengiriman.val( getServerDate() );
		this.inputCariTglAkhirPengiriman.val( getServerDate() );
		this.inputCariKodePegawaiPengirim.val('');
		this.inputCariNoRegistrasiPengiriman.val('');
		this.tableCariDataPengirimanDarah.bootstrapTable("load",[]);
	};

	this.resetFormCariPenerimaan = function(){
		$('#formPencarianDataTransaksiPenerimaan').find('input:text, select').each(function(i, elm) {
			$(elm).val('');
		});
		this.inputCariTglAwalPenerimaan.val( getServerDate() );
		this.inputCariTglAkhirPenerimaan.val( getServerDate() );
		this.inputCariKodePegawaiPengirim.val('');
		this.inputCariNoRegistrasiPenerimaan.val('');
		this.tableCariDataPenerimaanDarah.bootstrapTable("load",[]);
	};

	this.cetakTransaksi = function(){
		let idTransaksiCetak 	= this.inputIdTransaksiPenerimaan.val();
		let url 				= this.urlCetakBuktiPenerimaan + "/" + idTransaksiCetak;
		let windowName 			= 'BUKTI PENERIMAAN KANTONG DARAH';
		window.open(url, windowName, "height=900,width=900");
	};

	this.downloadExcel = function(){
		let idTransaksi 	= this.inputIdTransaksiPenerimaan.val();

		$.fileDownload( this.urlDownloadExcelPenerimaan, {
	        preparingMessageHtml: '<div class="alert alert-info text-center"><div><img src="<?php echo base_url(); ?>assets/img/balls.gif" width="80" /></div><div>Sedang memproses data.<br> Silahkan tunggu...</div></div>',
	        failMessageHtml:  '<div class="alert alert-danger text-center">Terjadi kesalahan saat memuat data. Silahkan hubungi administrator</div>',
	        httpMethod: "POST",
	        data: {
	        	id_penerimaan:idTransaksi
	        }
	    });
	};

	this.checkAllStatusTerima = function(){
		let isChecked = $('#chbStatusTerima').is(':checked');
		let dataLabu = self.hotDataPenerimaanKantongDarah.handsontable('getData');

		if(dataLabu.length == 0){
			bootbox.alert("Tidak ada data kantong darah yang akan diterima");
			return false;
		}

		for(let i = 0; i < dataLabu.length; i++){
			if( isChecked ){
				self.hotDataPenerimaanKantongDarahInstance.setDataAtCell(i, 9, '1');
				//self.hotDataPenerimaanKantongDarahInstance.render();
			}else{
				self.hotDataPenerimaanKantongDarahInstance.setDataAtCell(i, 9, '0');
				//self.hotDataPenerimaanKantongDarahInstance.render();
			}
		}
		// /self.hotDataPenerimaanKantongDarahInstance.render();
	};

	this.searchDataLabu = function(idPengiriman, keyword){
		if( idPengiriman == "" ){
			return false;
		}
		var statusDiterima = (self.inputIdTransaksiPenerimaan.val() == "") ? 1 : 2;;
		var idTransaksiPenerimaan = self.inputIdTransaksiPenerimaan.val()

		$.ajax({
			url: self.urlSearchDataKantong,
			type: "post",
			dataType: "json",
			data:{
				id_transaksi_pengiriman:idPengiriman, 
				keyword:keyword,
				idTransaksiPenerimaan:idTransaksiPenerimaan,
				status_penerimaan:statusDiterima
			},
			beforeSend: function(){
				//self.loading.modal("show");
			}
		}).done(function(response){
			if(response.status == 1){
				self.hotDataPenerimaanKantongDarahInstance.loadData(response.data);
			}else{
				self.hotDataPenerimaanKantongDarahInstance.loadData([]);
			}
		}).fail(function(){
			//bootbox.alert("Gagal ambil data kantong darah");
		}).always(function(){
			//self.loading.modal("hide");
		});
	}
}


var objPenerimaanKantongDarah = new PenerimaanKantongDarah;
$(document).ready(function(){
	objPenerimaanKantongDarah.initPenerimaanKantongDarah();

	objPenerimaanKantongDarah.btnModalCariTransaksiPengiriman.on("click", function(){
		objPenerimaanKantongDarah.resetFormCariPengiriman();
		objPenerimaanKantongDarah.modalCariTransaksiPengiriman.modal('show');
	});

	objPenerimaanKantongDarah.btnCariTransaksiPengiriman.on("click", function(){
		objPenerimaanKantongDarah.searchDataPengirimanLabu();
	});

	objPenerimaanKantongDarah.btnSimpanTransaksi.on("click", function(){
		objPenerimaanKantongDarah.savePenerimaanLabuDarah();
	});

	objPenerimaanKantongDarah.btnModalCariTransaksiPenerimaan.on("click", function(){
		objPenerimaanKantongDarah.resetFormCariPenerimaan();
		objPenerimaanKantongDarah.modalCariTransaksiPenerimaan.modal('show');
	});

	objPenerimaanKantongDarah.btnCariTransaksiPenerimaan.on("click", function(){
		objPenerimaanKantongDarah.searchDataTransaksiPenerimaan();
	});

	objPenerimaanKantongDarah.btnEditTransaksi.on("click", function(){
		objPenerimaanKantongDarah.btnBatalTransaksi.prop('disabled', false);
		objPenerimaanKantongDarah.btnSimpanTransaksi.prop('disabled', false);
	});

	objPenerimaanKantongDarah.btnBatalTransaksi.on("click", function(){
		var currIdTransaksi = objPenerimaanKantongDarah.inputIdTransaksiPenerimaan.val();
		objPenerimaanKantongDarah.inputHiddenIdTransaksi.val(currIdTransaksi);
		objPenerimaanKantongDarah.modalBatalTransaksiPenerimaan.modal('show');
	});

	objPenerimaanKantongDarah.btnSimpanBatalTransaksiPenerimaanLabu.on("click", function(){
		objPenerimaanKantongDarah.saveBatalTransaksi();
	});

	objPenerimaanKantongDarah.btnCetakTransaksi.on("click", function(){
		objPenerimaanKantongDarah.cetakTransaksi();
	});

	objPenerimaanKantongDarah.btnDownloadExcel.on("click", function(){
		objPenerimaanKantongDarah.downloadExcel();
	});

	objPenerimaanKantongDarah.inputCariDataLabu.on("keyup", function(){
		let keyword = $(this).val();
		let idPengiriman = objPenerimaanKantongDarah.inputIdTransaksiPengiriman.val();
		objPenerimaanKantongDarah.searchDataLabu(idPengiriman, keyword);
	});
});

</script>
