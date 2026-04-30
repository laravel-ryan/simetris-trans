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
		margin-left: -25% !important; /* Half of width for horizontal center */
	}

	/* .modal-center {
		position: fixed !important;
		top: 50% !important;
		left: 50% !important;
		transform: translate(-50%, -50%) !important;
		margin: 0 !important;
	} */

	.modal-center.fade.in {
		top: 50% !important;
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
	<span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI PENERIMAAN SAMPLE DARAH</span>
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
		<button class="btn btn-primary" id="btnDownloadTransaksi" disabled><i class="fa fa-download"></i> Download Excel</button>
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
				<select id="inputKodePetugasPenerimaan" name="inputKodePetugasPenerimaan">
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
				<h4 class="judul">DATA PENERIMAAN SAMPLE DARAH</h4>
			</div>
			<div class="span2 text-right">
				<input type="text" id="inputCariDataLabu" name="inputCariDataLabu" placeholder="Cari data" disabled style="width: 200px; margin-right: 10px; margin-top: 5px;">
			</div>
			<div class="span2 text-right">
				<label style="margin-top:8px; margin-right: 10px;"><input type="checkbox" id="chbStatusTerima" disabled onChange="_PenerimaanSampleDarah.checkAllStatusTerima()" /> CHECK ALL STATUS TERIMA</label>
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
			<div class="span12">
				<form method="post" action="" id="formPencarianDataTransaksiPengiriman" class="form-inline">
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
							<th data-field="NO">NO</th>
							<th data-field="NO_DOKUMEN">NO REG PENGIRIMAN</th>
							<th data-field="TGL_KIRIM">TGL PENGIRIMAN</th>
							<th data-field="NAMA_PEGAWAI">NAMA PENGIRIM</th>
							<th data-field="JML_LABU">JUMLAH LABU</th>
							<th data-field="JML_SAMPLE">JUMLAH SAMPLE</th>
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
			<div class="span12">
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
							<th data-field="NO">NO</th>
							<th data-field="NO_REG_PENERIMAAN">NO REG PENERIMAAN</th>
							<th data-field="TGL_PENERIMAAN_SAMPLE">TGL PENERIMAAN</th>
							<th data-field="NAMA_PEGAWAI_PENERIMA">NAMA PENERIMA</th>
							<th data-field="JML_SAMPLE_DITERIMA">JUMLAH DITERIMA</th>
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
		<button id="btnSimpanBatalTransaksi" class="btn btn-success"><i class="fa fa-save"></i>  Simpan</button>
		<button id="btnBatalPencarian" class="btn btn-danger" data-dismiss="modal" aria-hidden="true"><i class="fa fa-times"></i> Tutup</button>
	</div>
</div>


<br><br>

<script type="text/javascript" src="<?php echo base_url() ?>assets/js/global/jquery.fileDownload.js"></script>

<script type="text/javascript">
var PenerimaanSampleDarah = function(){
	self                                       = this;
	this._loading                              = $('#loading');
	this._btnModalCariTransaksiPengiriman      = $('#btnModalCariTransaksiPengiriman');
	this._btnSimpanTransaksi                   = $('#btnSimpanTransaksi');
	this._btnBatalTransaksi                    = $('#btnBatalTransaksi');
	this._btnEditTransaksi                     = $('#btnEditTransaksi');
	this._btnCetakTransaksi                    = $('#btnCetakTransaksi');
	this._formPenerimaanKantongDarah           = $('#formPenerimaanKantongDarah');
	this._inputTglPenerimaan                   = $('#inputTglPenerimaan');
	this._inputNoRegPenerimaan                 = $('#inputNoRegPenerimaan');
	this._inputKodePetugasPenerimaan           = $('#inputKodePetugasPenerimaan');
	this._modalCariTransaksiPengiriman         = $('#modalCariTransaksiPengiriman');
	this._inputCariTglAwalPengiriman           = $('#inputCariTglAwalPengiriman');
	this._inputCariTglAkhirPengiriman          = $('#inputCariTglAkhirPengiriman');
	this._inputCariKodePegawaiPengirim         = $('#inputCariKodePegawaiPengirim');
	this._inputCariNoRegistrasiPengiriman      = $('#inputCariNoRegistrasiPengiriman');
	this._inputIdTransaksiPengiriman           = $('#inputIdTransaksiPengiriman');
	this._inputIdTransaksiPenerimaan           = $('#inputIdTransaksiPenerimaan');
	this._btnCariTransaksiPengiriman           = $('#btnCariTransaksiPengiriman');
	this._tableCariDataPengirimanDarah         = $('#tableCariDataPengirimanDarah');
	this._tableCariDataPenerimaanDarah         = $('#tableCariDataPenerimaanDarah');
	this._btnBatalPencarian                    = $('#btnBatalPencarian');
	this._formPencarianDataTransaksiPengiriman = $('#formPencarianDataTransaksiPengiriman');
	this._formPencarianDataTransaksiPenerimaan = $('#formPencarianDataTransaksiPenerimaan');
	this._classDate                            = $('.date');
	this._inputTglPengiriman                   = $('#inputTglPengiriman');
	this._inputNoRegPengiriman                 = $('#inputNoRegPengiriman');
	this._inputKodePetugasPengiriman           = $('#inputKodePetugasPengiriman');
	this._hotDataPenerimaanKantongDarah        = $('#hotDataPenerimaanKantongDarah');
	this._btnModalCariTransaksiPenerimaan      = $('#btnModalCariTransaksiPenerimaan');
	this._modalCariTransaksiPenerimaan         = $('#modalCariTransaksiPenerimaan');
	this._btnCariTransaksiPenerimaan           = $('#btnCariTransaksiPenerimaan');
	this._inputCariTglAwalPenerimaan           = $('#inputCariTglAwalPenerimaan');
	this._inputCariTglAkhirPenerimaan          = $('#inputCariTglAkhirPenerimaan');
	this._inputCariKodePegawaiPengirim         = $('#inputCariKodePegawaiPengirim');
	this._inputCariNoRegistrasiPenerimaan      = $('#inputCariNoRegistrasiPenerimaan');
	this._btnCetakTransaksi                    = $('#btnCetakTransaksi');
	this._chbStatusTerima 					   = $('#chbStatusTerima');
	this._inputCariDataLabu 				   = $('#inputCariDataLabu');
	
	this._modalBatalTransaksiPenerimaan        = $('#modalBatalTransaksiPenerimaan');
	this._inputHiddenIdTransaksi               = $('#inputHiddenIdTransaksi');
	this._inputAlasanBatalTransaksi            = $('#inputAlasanBatalTransaksi');
	this._btnSimpanBatalTransaksi              = $('#btnSimpanBatalTransaksi');
	this._btnDownloadTransaksi                 = $('#btnDownloadTransaksi');
	
	this._urlSearchDataTransaksiPengiriman     = "<?php echo site_url("uptd/penerimaan_sample_darah/ajax_search_data_transaksi"); ?>";
	this._urlGetDataSampleTerkirim             = "<?php echo site_url("uptd/penerimaan_sample_darah/ajax_get_data_sample"); ?>";
	this._urlSavePenerimaanSampleDarah         = "<?php echo site_url("uptd/penerimaan_sample_darah/ajax_save_penerimaan_sample_darah"); ?>";
	this._urlSaveBatalTransaksi                = "<?php echo site_url("uptd/penerimaan_sample_darah/ajax_save_batal_penerimaan_sample"); ?>";
	this._urlGetDataSampleDiterima             = "<?php echo site_url("uptd/penerimaan_sample_darah/ajax_get_data_sample_diterima"); ?>";
	this._urlSearchDataTransaksiPenerimaan     = "<?php echo site_url("uptd/penerimaan_sample_darah/ajax_search_data_penerimaan_sample_darah"); ?>";
	this._urlBatalDataSamplePenerimaan         = "<?php echo site_url("uptd/penerimaan_sample_darah/ajax_save_batal_sample_darah"); ?>";
	this._urlCetakBuktiPenerimaan              = "<?php echo site_url("uptd/penerimaan_sample_darah/cetak_pdf_bukti_penerimaan"); ?>";
	this._urlDownloadExcel                     = "<?php echo site_url("uptd/penerimaan_sample_darah/export_excel"); ?>";
	this._urlSearchKantongSampleDarah          = "<?php echo site_url("uptd/penerimaan_sample_darah/ajax_search_data_kantong_darah"); ?>";
	this._hotDataPenerimaanSampleDarahInstance;


	this.initPenerimaanSampleDarah = function(){
		this.initGridDataSampleDarah();

		this._classDate.datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});
	};

	this.initGridDataSampleDarah = function(){
		this._hotDataPenerimaanKantongDarah.handsontable({
			data: [],
			rowHeaders:false,
			fillHandle: false,
			autoWrapRow: false,
			currentRowClassName: 'currentRow',
			multiSelect :false,
			height:250,
			width: function () {
				return self._hotDataPenerimaanKantongDarah.width();
			},
			dataSchema: {
				NO_BARCODE:null,
				NO_KANTONG:null,
				GOLONGAN_DARAH:null,
				SAMPLE_EDTA:null,
				VOLUME_SAMPLE:null,
				JUMLAH_SAMPLE:null,
				KONDISI_SAMPLE:null,
				KESIMPULAN:null,
				STATUS_TERIMA:null
			},
			columns: 
			[
				{data:'NO', width:50, type:'text'},
				{data:'NO_BARCODE', width:110, type:'text'},
				{data:'NO_KANTONG', width:110, type:'text',readOnly:true},
				{data:'GOLONGAN_DARAH', width:120, type:'text',readOnly:true},
				{data:'SAMPLE_EDTA', width:120, type:'text'},
				{data:'VOLUME_SAMPLE', width:120, type:'text',type:'text'},
				{data:'JUMLAH_SAMPLE', width:100, type:'text'},
				{data:'KONDISI_SAMPLE', width:120, type:'autocomplete',source:["Baik","Lipemik","Lisis","Tidak ada"]},
				{data:'KESIMPULAN', width:200, type:'autocomplete',source:["EDTA","Selang Kantong"]},
				{data:'STATUS_TERIMA', width:120,type:'checkbox',checkedTemplate: '1',uncheckedTemplate: '0',align:'center'},
				{data:'AKSI', width:70, type:'text'},
			],
			colHeaders: 
			[
				'NO',
				'NO BARCODE',
				'NO KANTONG',
				'GOLONGAN DARAH',
				'SAMPLE EDTA',
				'VOLUME SAMPLE',
				'JML SAMPLE',
				'KONDISI SAMPLE',
				'KESIMPULAN SAMPLE SKRINING',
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
				let countData = self._hotDataPenerimaanKantongDarah.handsontable('getData');
			},
			afterSelection: function (r, c, r2, c2) {
				getSelected = self._hotDataPenerimaanKantongDarah.handsontable('getSelected');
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

		self._hotDataPenerimaanSampleDarahInstance = this._hotDataPenerimaanKantongDarah.handsontable('getInstance');
	};

	this.renderHotDataPenerimaanKantongDarah = function(instance, td, row, col, prop, value, cellProperties) {
		var data = self._hotDataPenerimaanKantongDarah.handsontable('getDataAtRow', row);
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

		if (prop === 'AKSI') 
		{
			var curIdTransaksi = self._hotDataPenerimaanKantongDarah.handsontable('getDataAtRowProp',row,'ID_TRANSAKSI');
			var curIdPenerimaan = self._hotDataPenerimaanKantongDarah.handsontable('getDataAtRowProp',row,'ID_PENERIMAAN');
			var statusTerimaSample = self._hotDataPenerimaanKantongDarah.handsontable('getDataAtRowProp',row,'STATUS_TERIMA');

			var $icon = $('<div style="text-align:center"><i style="color:white;" class="icon-white fa fa-times"></i> Batal</div>');
			$(td).empty().append($icon);
			$(td).css('cursor', 'pointer');

			var title = 'Hapus Transaksi';
			td.setAttribute('rel', 'tooltip');
			td.setAttribute('data-container', 'body');
			td.setAttribute('data-html', 'true');
			td.setAttribute('title', title);
			$(td).addClass('btn-danger');

			// if( statusTerimaSample == 1  && curIdPenerimaan != null ){
			// 	$(td).addClass('btn-danger');
			// }else{
			// 	$(td).addClass('btn-silver');
			// }

			$(td).on('click', function(event) {
				var selected = self._hotDataPenerimaanKantongDarah.handsontable('getSelected');
				var row_selected = selected[0];
				var isDisabledBtnSimpan = self._btnSimpanTransaksi.prop('disabled');

				if( isDisabledBtnSimpan ){
					return false;
				}

				if( statusTerimaSample == 1 && curIdPenerimaan != null )
				{
					bootbox.confirm("Apakah anda yakin akan membatalkan penerimaan sample darah ini?", function(result){
						if(result == true){
							$.ajax({
								url:self._urlBatalDataSamplePenerimaan,
								type: "post",
								dataType: "json",
								data:{id_transaksi:curIdTransaksi,id_penerimaan:curIdPenerimaan},
								beforeSend:function(){
									self._loading.modal("show");
								}
							}).done(function(response){
								if(response.status == 1)
								{
									self._hotDataPenerimaanSampleDarahInstance.alter('remove_row', row_selected);
									self._inputIdTransaksiPengiriman.val('');
									self._inputNoRegPengiriman.val('');
									self._inputKodePetugasPengiriman.val('');
									self._inputIdTransaksiPenerimaan.val('');
									self._inputTglPenerimaan.val('');
									self._inputNoRegPenerimaan.val('');
									self._inputKodePetugasPenerimaan.val('');
								}
								bootbox.alert(response.message);
							}).fail(function(){
								self._loading.modal("hide");
								bootbox.alert("Gagal membatalkan sample darah. Silahkan ulangi");
							}).always(function(){
								self._loading.modal("hide");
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

	this.searchDataTransaksiPengiriman = function(){
		this._tableCariDataPengirimanDarah.bootstrapTable("refreshOptions",{
			url:self._urlSearchDataTransaksiPengiriman,
			queryParams:self._formPencarianDataTransaksiPengiriman.serializeObject(),
			onLoadSuccess:function(data){
				console.log("Data loaded:", data);
			},
			onClickRow:function(row){
				console.log("Row clicked:", row);
				self.getDataSampleTerkirim(row.TKLDU_ID);
			},
			onLoadSuccess:function(data,status,jxhr){
				if(data.length == 0){
					bootbox.alert("Data tidak ditemukan");
				}
			}
		});
	};

	this.getDataSampleTerkirim = function(idTransaksiPengiriman){
		$.ajax({
			url: self._urlGetDataSampleTerkirim,
			type: "post",
			dataType: "json",
			data:{id_transaksi:idTransaksiPengiriman},
			beforeSend: function(){
				self._loading.modal("show");
			}
		}).done(function(response){
			if(response.status == 1){
				self._modalCariTransaksiPengiriman.modal("hide");
				self.setDataAfterSearchPengiriman(response.data);
			}
		}).fail(function(){
			bootbox.alert("Gagal ambil data pengiriman labu darah");
		}).always(function(){
			self._loading.modal("hide");
		});
	};

	this.getDataSampleDiterima = function(idTransaksiPengiriman, idTransaksiPenerimaan){
		$.ajax({
			url: self._urlGetDataSampleDiterima,
			type: "post",
			dataType: "json",
			data:{id_transaksi_pengiriman:idTransaksiPengiriman,id_transaksi_penerimaan:idTransaksiPenerimaan},
			beforeSend: function(){
				self._loading.modal("show");
			}
		}).done(function(response){
			if(response.status == 1){
				self._modalCariTransaksiPenerimaan.modal("hide");
				self.setDataAfterSearchPengiriman(response.data);
			}
		}).fail(function(){
			bootbox.alert("Gagal ambil data pengiriman labu darah");
		}).always(function(){
			self._loading.modal("hide");
		});
	};

	this.setDataAfterSearchPengiriman = function(data){
		this._inputIdTransaksiPengiriman.val(data.detail_pengiriman['ID_PENGIRIMAN']);
		this._inputTglPengiriman.val(data.detail_pengiriman['TGL_PENGIRIMAN']);
		this._inputNoRegPengiriman.val(data.detail_pengiriman['NO_REG_PENGIRIMAN']);
		this._inputKodePetugasPengiriman.val(data.detail_pengiriman['NAMA_PEGAWAI_PENGIRIM']);
		this._hotDataPenerimaanSampleDarahInstance.loadData(data.data_sample);

		this._inputIdTransaksiPenerimaan.val(data.detail_pengiriman['ID_PENERIMAAN']);
		this._inputNoRegPenerimaan.val(data.detail_pengiriman['NO_DOKUMEN_TERIMA']);
		this._inputTglPenerimaan.val(data.detail_pengiriman['TGL_TERIMA']);
		this._inputKodePetugasPenerimaan.val(data.detail_pengiriman['KODE_PEGAWAI_PENERIMA']);

		//this._inputKodePetugasPenerimaan.val('');
		//this._inputTglPenerimaan.val( getServerDate() );

		this._btnSimpanTransaksi.prop('disabled',false);
		this._btnBatalTransaksi.prop('disabled',true);
		this._btnEditTransaksi.prop('disabled',true);
		this._btnCetakTransaksi.prop('disabled',true);

		this._chbStatusTerima.prop('disabled', false);
		this._inputCariDataLabu.prop('disabled', false);
	};

	this.saveDataPenerimaanSampleDarah = function(){

		if( this._inputIdTransaksiPengiriman.val() == "" ){
			bootbox.alert("Silahkan pilih data sample yang akan diterima. Gunakan pencarian data pengiriman");
			return false;
		}

		if( this._inputKodePetugasPenerimaan.val() == "" ){
			bootbox.alert("Silahkan pilih petugas penerima sample");
			return false;
		}

		$.ajax({
			url: self._urlSavePenerimaanSampleDarah,
			type: "post",
			dataType: "json",
			data:{
				formdata: self._formPenerimaanKantongDarah.serializeObject(),
				data_sample: self._hotDataPenerimaanKantongDarah.handsontable('getData')
			},
			beforeSend: function(){
				$('#loading').modal('show');
			}
		}).done(function(response){
			if(response.status == 1){
				self.getDataSampleDiterima( self._inputIdTransaksiPengiriman.val(), response.data['id_transaksi_penerimaan'] );
				self._inputNoRegPengiriman.val(response.data['kode_reg_penerimaan']);
				self._inputIdTransaksiPenerimaan.val(response.data['id_transaksi_penerimaan']);
			}
			bootbox.alert(response.message);
		}).fail(function(response){
			bootbox.alert("Terjadi kesalahan sistem. Data tidak bisa disimpan");
		}).always(function(){
			$('#loading').modal('hide');
		})
	}

	this.resetFormCariPengiriman = function(){
		$('#formPencarianDataTransaksiPengiriman').find('input:text, select').each(function(i, elm) {
			$(elm).val('');
		});
		this._inputCariTglAwalPengiriman.val( getServerDate() );
		this._inputCariTglAkhirPengiriman.val( getServerDate() );
		this._inputCariKodePegawaiPengirim.val('');
		this._inputCariNoRegistrasiPengiriman.val('');
	};

	this.resetFormCariPenerimaan = function(){
		$('#formPencarianDataTransaksiPenerimaan').find('input:text, select').each(function(i, elm) {
			$(elm).val('');
		});

		this._inputCariTglAwalPenerimaan.val( getServerDate() );
		this._inputCariTglAkhirPenerimaan.val( getServerDate() );
		this._inputCariKodePegawaiPengirim.val('');
		this._inputCariNoRegistrasiPenerimaan.val('');
	};

	this.saveBatalTransaksi = function(){
		let idTransaksi = this._inputHiddenIdTransaksi.val();
		let alasanBatal = this._inputAlasanBatalTransaksi.val();

		if( idTransaksi == "" ){
			bootbox.alert("Silahkan pilih data transaksi yang akan dibatalkan");
			return false;
		}

		if( alasanBatal == "" ){
			bootbox.alert("Silahkan masukkan alasan bataln");
			return false;
		}

		bootbox.confirm("Apakah anda yakin akan membatalkan transaksi ini?", function(result){
			if(result == true)
			{
				$.ajax({
					url: self._urlSaveBatalTransaksi,
					type: "post",
					dataType: "json",
					data:{id_transaksi:idTransaksi, alasan_batal:alasanBatal},
					beforeSend: function(){
						self._loading.modal("show");
					}
				}).done(function(response){
					if(response.status == 1){
						self._modalBatalTransaksiPenerimaan.modal("hide");
						self.resetFormPenerimaan();
						self._hotDataPenerimaanSampleDarahInstance.loadData([]);
					}
					bootbox.alert(response.message);
				}).fail(function(){
					bootbox.alert("Gagal memproses request");
				}).always(function(){
					self._loading.modal("hide");
				});
			}
		});
	};

	this.searchDataTransaksiPenerimaan = function(){
		this._tableCariDataPenerimaanDarah.bootstrapTable("refreshOptions",{
			url:self._urlSearchDataTransaksiPenerimaan,
			queryParams:self._formPencarianDataTransaksiPenerimaan.serializeObject(),
			onClickRow:function(row){
				self.setDataAfterSearchPenerimaan(row.ID_PENERIMAAN);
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
			url: self._urlGetDataSampleDiterima,
			type: "post",
			dataType: "json",
			data:{id_transaksi_penerimaan:idTransaksiPenerimaan},
			beforeSend: function(){
				self._loading.modal("show");
			}
		}).done(function(response){

			if(response.status == 1)
			{
				var datapenerimaan = response.data['data_sample'][0];
				self._modalCariTransaksiPenerimaan.modal("hide");
				self._inputTglPenerimaan.val(datapenerimaan['TGL_TERIMA']);
				self._inputNoRegPenerimaan.val(datapenerimaan['NO_DOKUMEN_TERIMA']);
				self._inputKodePetugasPenerimaan.val(datapenerimaan['KODE_PEGAWAI_PENERIMA']);
				self._inputIdTransaksiPenerimaan.val(datapenerimaan['ID_PENERIMAAN']);

				self._inputIdTransaksiPengiriman.val(response.data.detail_pengiriman['ID_PENGIRIMAN']);
				self._inputTglPengiriman.val(response.data.detail_pengiriman['TGL_PENGIRIMAN']);
				self._inputNoRegPengiriman.val(response.data.detail_pengiriman['NO_REG_PENGIRIMAN']);
				self._inputKodePetugasPengiriman.val(response.data.detail_pengiriman['NAMA_PEGAWAI_PENGIRIM']);
				self._hotDataPenerimaanSampleDarahInstance.loadData(response.data.data_sample);

				self._btnEditTransaksi.prop('disabled', false);
				self._btnCetakTransaksi.prop('disabled',false);
				self._btnDownloadTransaksi.prop('disabled',false);

				self._chbStatusTerima.prop('disabled', false);
				self._inputCariDataLabu.prop('disabled', false);
			}else{
				bootbox.alert("Gagal memuat data penerimaan. Data tidak ditemukan atau error.");
			}
		}).fail(function(){
			bootbox.alert("Terjadi kesalahan jaringan/server saat mengambil data.");
		}).always(function(){
			self._loading.modal("hide");
		});
	};

	this.resetFormPenerimaan = function(){
		this._inputIdTransaksiPengiriman.val('');
		this._inputTglPengiriman.val('');
		this._inputNoRegPengiriman.val('');
		this._inputKodePetugasPengiriman.val('');
		this._inputIdTransaksiPenerimaan.val('');
		this._inputTglPenerimaan.val('');
		this._inputNoRegPenerimaan.val('');
		this._inputKodePetugasPenerimaan.val('');
	};

	this.cetakBuktiPenerimaanSample = function(){
		let idTransaksiPenerimaan 	= this._inputIdTransaksiPenerimaan.val();
		let idTransaksiPengiriman 	= this._inputIdTransaksiPengiriman.val();
		let url 				= this._urlCetakBuktiPenerimaan + "?id_transaksi_penerimaan=" +idTransaksiPenerimaan+ '&id_transaksi_pengiriman=' +idTransaksiPengiriman;
		let windowName 			= 'BUKTI PENERIMAAN SAMPLE DARAH';
		window.open(url, windowName, "height=900,width=900");
	};

	this.downloadExcel = function(){
		let idTransaksiPenerimaan 	= this._inputIdTransaksiPenerimaan.val();
		let idTransaksiPengiriman 	= this._inputIdTransaksiPengiriman.val();

		$.fileDownload( this._urlDownloadExcel, {
	        preparingMessageHtml: '<div class="alert alert-info text-center"><div><img src="<?php echo base_url(); ?>assets/img/balls.gif" width="80" /></div><div>Sedang memproses data.<br> Silahkan tunggu...</div></div>',
	        failMessageHtml:  '<div class="alert alert-danger text-center">Terjadi kesalahan saat memuat data. Silahkan hubungi administrator</div>',
	        httpMethod: "POST",
	        data: {
	        	id_transaksi_pengiriman:idTransaksiPengiriman,
	        	id_transaksi_penerimaan:idTransaksiPenerimaan
	        }
	    });
	};

	this.checkAllStatusTerima = function(){
		let isChecked = $('#chbStatusTerima').is(':checked');
		let dataLabu = self._hotDataPenerimaanKantongDarah.handsontable('getData');

		if(dataLabu.length == 0){
			//bootbox.alert("Tidak ada data kantong darah yang akan diterima");
			return false;
		}

		for(let i = 0; i < dataLabu.length; i++){
			if( isChecked ){
				self._hotDataPenerimaanKantongDarah.handsontable('setDataAtCell',i, 9, '1');
				//self._hotDataPenerimaanKantongDarahInstance.render();
			}else{
				self._hotDataPenerimaanKantongDarah.handsontable('setDataAtCell',i, 9, '0');
				//self._hotDataPenerimaanKantongDarahInstance.render();
			}
		}
		//self._hotDataPenerimaanKantongDarahInstance.render();
	};

	this.searchDataKantong = function(idPengiriman, keyword){
		if( idPengiriman == "" ){
			return false;
		}
		var statusDiterima = (self._inputIdTransaksiPenerimaan.val() == "") ? 1 : 2;;
		var idTransaksiPenerimaan = self._inputIdTransaksiPenerimaan.val()

		$.ajax({
			url: self._urlSearchKantongSampleDarah,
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
				self._hotDataPenerimaanSampleDarahInstance.loadData(response.data);
			}else{
				self._hotDataPenerimaanSampleDarahInstance.loadData([]);
			}
		}).fail(function(){
			//bootbox.alert("Gagal ambil data kantong darah");
		}).always(function(){
			//self.loading.modal("hide");
		});
	}

}


var _PenerimaanSampleDarah = new PenerimaanSampleDarah;
$(document).ready(function(){
	_PenerimaanSampleDarah.initPenerimaanSampleDarah();

	_PenerimaanSampleDarah._btnModalCariTransaksiPengiriman.on("click", function(){
		_PenerimaanSampleDarah.resetFormCariPengiriman();
		_PenerimaanSampleDarah._tableCariDataPengirimanDarah.bootstrapTable("load",[]);
		_PenerimaanSampleDarah._modalCariTransaksiPengiriman.modal("show");
	});

	_PenerimaanSampleDarah._btnCariTransaksiPengiriman.on("click", function(){
		_PenerimaanSampleDarah.searchDataTransaksiPengiriman();
	});

	_PenerimaanSampleDarah._btnSimpanTransaksi.on("click", function(){
		_PenerimaanSampleDarah.saveDataPenerimaanSampleDarah();
	});

	_PenerimaanSampleDarah._btnBatalTransaksi.on("click", function(){
		var currIdTransaksi = _PenerimaanSampleDarah._inputIdTransaksiPenerimaan.val();
		_PenerimaanSampleDarah._inputHiddenIdTransaksi.val(currIdTransaksi);
		_PenerimaanSampleDarah._modalBatalTransaksiPenerimaan.modal("show");
	});

	_PenerimaanSampleDarah._btnSimpanBatalTransaksi.on("click", function(){
		_PenerimaanSampleDarah.saveBatalTransaksi();
	});

	_PenerimaanSampleDarah._btnModalCariTransaksiPenerimaan.on("click", function(){
		_PenerimaanSampleDarah.resetFormCariPenerimaan();
		_PenerimaanSampleDarah._tableCariDataPenerimaanDarah.bootstrapTable("load",[]);
		_PenerimaanSampleDarah._modalCariTransaksiPenerimaan.modal("show");
	});

	_PenerimaanSampleDarah._btnCariTransaksiPenerimaan.on("click", function(){
		_PenerimaanSampleDarah.searchDataTransaksiPenerimaan();
	});

	_PenerimaanSampleDarah._btnEditTransaksi.on("click", function(){
		_PenerimaanSampleDarah._btnSimpanTransaksi.prop('disabled', false);
		_PenerimaanSampleDarah._btnBatalTransaksi.prop('disabled', false);
	});

	_PenerimaanSampleDarah._btnCetakTransaksi.on("click", function(){
		_PenerimaanSampleDarah.cetakBuktiPenerimaanSample();
	});

	_PenerimaanSampleDarah._btnDownloadTransaksi.on("click", function(){
		_PenerimaanSampleDarah.downloadExcel();
	})

	_PenerimaanSampleDarah._inputCariDataLabu.on("keyup", function(){
		let keyword = $(this).val();
		let idPengiriman = _PenerimaanSampleDarah._inputIdTransaksiPengiriman.val();
		_PenerimaanSampleDarah.searchDataKantong(idPengiriman, keyword);
	});

});

</script>
