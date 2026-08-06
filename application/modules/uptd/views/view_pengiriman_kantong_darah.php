<?php echo init_bootstrap_table(2); ?>
<style type="text/css">
	.input-prepend .left-col{
		margin-bottom: 2px;
		text-align: left;
		width: 100px;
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

	#tableCariDataPengirimanDarah td {
		cursor: pointer;
	}
</style>
<div class="row-fluid">
	<span class="blinker right" style="padding-bottom: 5px;">UPTD - TRANSAKSI PENGIRIMAN KANTONG DAN SAMPLE DARAH</span>
</div>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false" data-default-loading-modal="">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sedang memproses data. Mohon tunggu.</span>
	</div>
</div>

<div class="row-fluid">
	<div class="btn-group">
		<button class="btn btn-info" id="btnModalCariTransaksi"><i class="fa fa-search"></i> Cari Transaksi</button>
		<button class="btn btn-primary" id="btnTambahTransaksi"><i class="fa fa-plus"></i> Tambah Baru</button>
		<button class="btn btn-success" id="btnSimpanTransaksi" disabled><i class="fa fa-save"></i> Simpan Transaksi</button>
		<button class="btn btn-danger" id="btnBatalTransaksi" disabled><i class="fa fa-times"></i> Batal Transaksi</button>
		<button class="btn btn-warning" id="btnEditTransaksi" disabled><i class="fa fa-edit"></i> Ubah Transaksi</button>
		<button class="btn btn-inverse" id="btnCetakTransaksi" disabled><i class="fa fa-print"></i> Cetak Bukti Transaksi</button>
	</div>
</div>
<div class="row-fluid well">
	<form method="post" action="" class="form-inline" id="formPengirimanKantongDarah">
		<div class="span4">
			<div class="input-prepend">
				<span class="add-on left-col">
					<label for="inputTglDaftar">Tanggal Pengiriman</label>
				</span>
				<input type="hidden" name="inputIdTransaksi" id="inputIdTransaksi" value="">
				<input id="inputTglPengiriman" type="text" name="inputTglPengiriman" class="input-date" readonly value="<?php echo date('d-m-Y H:i') ?>" style="width: 206px;">
			</div>
			<div class="input-prepend">
				<span class="add-on left-col">
					<label for="inputNoRegPengiriman">No. Reg pengiriman</label>
				</span>
				<input id="inputNoRegPengiriman" type="text" name="inputNoRegPengiriman" readonly>
			</div>
			<div class="input-prepend">
				<span class="add-on left-col">
					<label for="inputNamaPetugas">Nama Petugas</label>
				</span>
				<select id="inputKodePetugasPengiriman" name="inputKodePetugasPengiriman">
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
			<div class="input-prepend">
				<span class="add-on left-col">
					<label for="inputIsKirimLabu">Kirim Labu</label>
				</span>
				<span style="display: inline-block;margin-top: 5px; width: 100px;">
					<label style="margin-left: 5px;"><input id="inputIsKirimLabu_1" type="radio" name="inputIsKirimLabu" value="1" checked> Ya</label>
					<label style="margin-left: 10px;"><input id="inputIsKirimLabu_0" type="radio" name="inputIsKirimLabu" value="0"> Tidak</label>
				</span>
			</div>
			<div class="input-prepend">
				<span class="add-on left-col">
					<label for="inputIsKirimSample">Kirim Sample</label>
				</span>
				<span style="display: inline-block;margin-top: 5px;width: 160px;">
					<label style="margin-left: 5px;"><input id="inputIsKirimSample_1" type="radio" name="inputIsKirimSample" value="1" checked> Ya</label>
					<label style="margin-left: 10px;"><input id="inputIsKirimSample_0" type="radio" name="inputIsKirimSample" value="0"> Tidak</label>
				</span>
			</div>
			<div class="input-prepend">
				<span class="add-on left-col">
					<label for="inputIsKirimSample">Is Final Transaksi</label>
				</span>
				<label style="margin-left: 5px;"><input id="inputIsFinalTransaksi" type="checkbox" name="inputIsFinalTransaksi" value="1"> Ya</label>
			</div>
		</div>
	</form>
</div>
<div class="row-fluid well">
	<div class="row-fluid">
		<div class="row-fluid wrapper-judul">
			<div class="span8">
					<h4 class="judul">DATA PENGIRIMAN KANTONG DARAH</h4>
			</div>
			<div class="span4">
				<div class="text-right" style="margin-top: 5px; margin-right: 5px;">
					<div class="btn-group">
						<button class="btn btn-info" id="btnAddRowKantongDarah"><i class="fa fa-plus"></i> Tambah Kantong</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row-fluid">
		<div id="hotDataPengirimanKantongDarah"></div>
	</div>

	<div class="row-fluid">
		<div class="row-fluid wrapper-judul">
			<div class="span8">
					<h4 class="judul">DATA PENGIRIMAN SAMPLE DARAH</h4>
			</div>
			<div class="span4">
				<div class="text-right" style="margin-top: 5px; margin-right: 5px;">
					<div class="btn-group">
						<button class="btn btn-info" id="btnAddRowSampleDarah"><i class="fa fa-plus"></i> Tambah Sample</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="row-fluid">
		<div id="hotDataPengirimanSampleDarah"></div>
	</div>
</div>

<div id="modalCariTransaksiPengiriman" class="modal hide fade modal-medium-width modal-center" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
	<div class="modal-header">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
		<h3 id="mdlPencarianLabel"><span id="judulWo">Pencarian Data</span></h3>
	</div>
	<div class="modal-body">
		<div class="row-fluid">
			<div class="span6">
				<form method="post" action="" id="formPencarianDataTransaksi" class="form-inline">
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
							<button class="btn btn-success" id="btnCariTransaksi"><i class="fa fa-search"></i> Cari</button>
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
							<th data-field="jml_sample">JUMLAH SAMPLE</th>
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

<div id="modalBatalTransaksiPengiriman" class="modal hide fade modal-center" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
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
<script type="text/javascript">

var PengirimanKantongDarah = function(){
	self = this;
	this.formPengirimanKantongDarah			= $('#formPengirimanKantongDarah');
	this.btnModalCariTransaksi 				= $('#btnModalCariTransaksi');
	this.btnCariTransaksi 					= $('#btnCariTransaksi');
	this.btnAddRowKantongDarah 				= $('#btnAddRowKantongDarah');
	this.btnAddRowSampleDarah				= $('#btnAddRowSampleDarah');
	this.btnSimpanTransaksi 				= $('#btnSimpanTransaksi');
	this.btnBatalTransaksi 					= $('#btnBatalTransaksi');
	this.btnEditTransaksi 					= $('#btnEditTransaksi');
	this.btnCetakTransaksi 					= $('#btnCetakTransaksi');
	this.inputTglPengiriman					= $('#inputTglPengiriman');
	this.inputNoRegPengiriman				= $('#inputNoRegPengiriman');
	this.inputKodePetugasPengiriman			= $('#inputKodePetugasPengiriman');
	this.inputIdTransaksi					= $('#inputIdTransaksi');
	this.inputIsKirimLabu 					= $('input[name="inputIsKirimLabu"]');
	this.inputIsKirimSample					= $('input[name="inputIsKirimSample"]');
	this.inputIsKirimLabu_1					= $('#inputIsKirimLabu_1');
	this.inputIsKirimLabu_0					= $('#inputIsKirimLabu_0');
	this.inputIsKirimSample_1				= $('#inputIsKirimSample_1');
	this.inputIsKirimSample_0				= $('#inputIsKirimSample_0');
	this.inputIsFinalTransaksi 				= $('#inputIsFinalTransaksi');
	this.inputIsFinalTransaksiChecked		= $('input[name="inputIsFinalTransaksi"]:checked').val();
	this.hotDataPengirimanKantongDarah		= $('#hotDataPengirimanKantongDarah');
	this.hotDataPengirimanSampleDarah		= $('#hotDataPengirimanSampleDarah');
	this.modalCariTransaksiPengiriman		= $('#modalCariTransaksiPengiriman');
	this.tableCariDataPengirimanDarah		= $('#tableCariDataPengirimanDarah');
	this.formPencarianDataTransaksi 		= $('#formPencarianDataTransaksi');
	this.classDate							= $('.date');
	this.loading 							= $('#loading');
	this.inputCariTglAwalPengiriman			= $('#inputCariTglAwalPengiriman');
	this.inputCariTglAkhirPengiriman		= $('#inputCariTglAkhirPengiriman');
	this.inputCariKodePegawaiPengirim		= $('#inputCariKodePegawaiPengirim');
	this.inputCariNoRegistrasiPengiriman	= $('#inputCariNoRegistrasiPengiriman');
	this.modalBatalTransaksiPengiriman 		= $('#modalBatalTransaksiPengiriman');
	this.inputHiddenIdTransaksi 			= $('#inputHiddenIdTransaksi');
	this.inputAlasanBatalTransaksi 			= $('#inputAlasanBatalTransaksi');
	this.btnSimpanBatalTransaksi 			= $('#btnSimpanBatalTransaksi');
	this.btnTambahTransaksi					= $('#btnTambahTransaksi');

	this.listLokasiPengirimanLabu 			= <?php echo json_encode($lokasi_pengiriman_labu_darah); ?>;
	this.listLokasiPengirimanSample 		= <?php echo json_encode($lokasi_pengiriman_labu_darah); ?>;
	this.urlSaveDataTransaksi				= "<?php echo site_url('uptd/pengiriman_kantong_darah/ajax_save_pengiriman_kantong_darah'); ?>";
	this.urlGetDetailKantong 				= "<?php echo site_url("uptd/pengiriman_kantong_darah/ajax_get_detail_kantong"); ?>";
	this.urlSearchDataTransaksi 			= "<?php echo site_url("uptd/pengiriman_kantong_darah/ajax_search_data_transaksi"); ?>";
	this.urlGetDataPengirimanDarah 			= "<?php echo site_url("uptd/pengiriman_kantong_darah/ajax_get_pengiriman_darah"); ?>";
	this.urlSaveBatalTransaksi	 			= "<?php echo site_url("uptd/pengiriman_kantong_darah/ajax_save_batal_transaksi"); ?>";
	this.urlDeleteLabuDarah	 				= "<?php echo site_url("uptd/pengiriman_kantong_darah/ajax_delete_labu_darah"); ?>";
	this.urlDeleteSampleDarah	 			= "<?php echo site_url("uptd/pengiriman_kantong_darah/ajax_delete_sample_darah"); ?>";
	this.urlCetakBuktiPengiriman			= "<?php echo site_url('uptd/pengiriman_kantong_darah/print_bukti_pengiriman'); ?>";

	this.hotDataPengirimanKantongDarahInstance;
	this.hotDataPengirimanSampleDarahInstance;

	this.init = function(){
		this.initGridDataKantongDarah();
		this.initGridDataSampleDarah();

		this.classDate.datetimepicker({
			format: 'dd-MM-yyyy',
			pickTime: false,
			autoclose: true
		});
	};

	this.initGridDataKantongDarah = function(){
		this.hotDataPengirimanKantongDarah.handsontable({
			data: [],
			rowHeaders:false,
			fillHandle: false,
			autoWrapRow: false,
			currentRowClassName: 'currentRow',
			multiSelect :false,
			height:250,
			width: function () {
				return self.hotDataPengirimanKantongDarah.width();
			},
			dataSchema: {
				id_transaksi:null,
				jenis_darah:null,
				kode_jenis_darah:null,
				kode_golongan_darah:null,
				kode_volume_darah:null,
				jenis_kantong:null,
				kode_jenis_kantong:null,
				kode_barang:null,
				rhesus:null,
				no_barcode:null,
				no_kantong:null,
				golongan_darah:null,
				jenis_kantong:null,
				volume_darah:null,
				kondisi_kantong:null,
				suhu_kantong:null,
				lokasi_kirim:null
			},
			columns: 
			[
				{data:'no', width:50, type:'text'},
				{data:'no_barcode', width:120, type:'text'},
				{data:'no_kantong', width:120, type:'text',readOnly:true},
				{data:'golongan_darah', width:120, type:'text',readOnly:true},
				{data:'jenis_darah', width:180, type:'text',readOnly:true},
				{data:'jenis_kantong', width:130, type:'text',readOnly:true},
				{data:'volume_darah', width:140, type:'text',readOnly:true},
				{data:'kondisi_kantong', width:130, type:'autocomplete',source:["Baik","Rusak"]},
				{data:'suhu_kantong', width:200, type:'text'},
				//{data:'LOKASI_KIRIM', width:200, type:'text',type:'autocomplete',source:self.listLokasiPengirimanLabu},
				//{data:'LOKASI_KIRIM', width:200, type:'text',value:"06 ~ PENGOLAHAN"},
				{data:'aksi', width:50, type:'text',readOnly:true}
			],
			colHeaders: 
			[
				'NO',
				'NO BARCODE',
				'NO KANTONG',
				'GOLONGAN DARAH',
				'JENIS KOMPONEN DARAH',
				'JENIS KANTONG',
				'VOLUME DARAH (ml)',
				'KONDISI KANTONG',
				'SUHU PENGIRIMAN (&deg;C)',
				//'LOKASI KIRIM',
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

						var mode = self.hotDataPengirimanKantongDarah.handsontable('getDataAtRowProp',row,'MODE');
						if( mode !== 'NEW' ){
							self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'MODE','edit','manual');
							self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'IS_EDIT','1','manual');
						}

						let countKantong = self.hotDataPengirimanKantongDarah.handsontable('getData');
						if( field == 'no_barcode' )
						{

							if( countKantong.length > 0 ){
								for( let i = 0; i < countKantong.length; i++ ){
									if( i != row ){
										let kodeBarcode = self.hotDataPengirimanKantongDarah.handsontable('getDataAtRowProp',i,'NO_BARCODE');
										if( kodeBarcode == value ){
											self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'no_kantong','','manual');
											bootbox.alert("No. Barcode <b>" +value+ "</b> sudah ada pada baris ke-" +(i+1)+ ". Silahkan masukkan kode barcode lain.");
											return false;
										}
									}
								}
							}

							$.post(self.urlGetDetailKantong,{barcode:value},function(response){
								if(response.status == 1){

									if(response.data['status_diterima'] == 0 ){
										bootbox.alert("Status Labu Darah dengan kode labu <b>" +value+ "</b> ditolak pada proses Aftap. Labu darah tidak bisa dikirim");
										self.clearRow(row);
										return false;
									}else{
										self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'no_kantong',response.data['no_kantong'],'manual');
										self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'golongan_darah',response.data['golongan_darah'],'manual');
										self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'jenis_darah',response.data['jenis_darah'],'manual');
										self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'jenis_kantong',response.data['jenis_kantong'],'manual');
										self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'volume_darah',response.data['volume_darah'],'manual');
										self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'kode_jenis_darah',response.data['kode_jenis_darah'],'manual');
										self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'kode_golongan_darah',response.data['kode_golongan_darah'],'manual');
										self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'kode_volume_darah',response.data['kode_volume_darah'],'manual');
										self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'kode_jenis_kantong',response.data['kode_jenis_kantong'],'manual');
										self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'kode_barang',response.data['kode_barang'],'manual');
										self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'rhesus',response.data['rhesus'],'manual');
										self.hotDataPengirimanSampleDarah.handsontable('setDataAtRowProp',row,'no_barcode',response.data['kode_barcode'],'manual');
										self.hotDataPengirimanSampleDarah.handsontable('setDataAtRowProp',row,'no_kantong',response.data['no_kantong'],'manual');
									}

								}else{
									bootbox.alert(response.message);
									return false;
								}
							},'json');
						}
					}
				}
				
			},
			afterCreateRow: function(index,num){
				let countData = self.hotDataPengirimanKantongDarah.handsontable('getData');
				self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',index,'MODE','NEW','manual');
				if(countData > 0){
					self.btnSimpanTransaksi.prop('disabled',true);
				}else{
					self.btnSimpanTransaksi.prop('disabled',false);
				}

				
			},
			afterSelection: function (r, c, r2, c2) {
				getSelected = self.hotDataPengirimanKantongDarah.handsontable('getSelected');
			},
			beforeKeyDown: function(evt,a,b) {
				var getSelected = self.hotDataPengirimanKantongDarah.handsontable('getSelected');
				var getBarcode = self.hotDataPengirimanKantongDarah.handsontable('getDataAtRowProp',getSelected[0],'no_barcode');
			},
			cells: function(row, col, prop) {
				this.renderer = self.renderHotDataPengirimanKantongDarah;
			},
			afterRender: function(){
				//$('#contentMasterBarang table.htCore thead').empty().prepend(replacement_th_hot);
			}
		});

		self.hotDataPengirimanKantongDarahInstance = this.hotDataPengirimanKantongDarah.handsontable('getInstance');
	};

	this.initGridDataSampleDarah = function(){
		this.hotDataPengirimanSampleDarah.handsontable({
			data: [],
			rowHeaders:false,
			fillHandle: false,
			autoWrapRow: false,
			currentRowClassName: 'currentRow',
			multiSelect :false,
			height:250,
			width: function () {
				return self.hotDataPengirimanSampleDarah.width();
			},
			dataSchema: {
				id_transaksi:null,
				no_barcode:null,
				no_kantong:null,
				sample_edta:null,
				volume_sample:null,
				lokasi_kirim:null,
				jml_tabung_sample:null
			},
			columns: 
			[
				{data:'no', width:50, type:'text'},
				{data:'no_barcode', width:120, type:'text'},
				{data:'no_kantong', width:120, type:'text',readOnly:true},
				{data:'sample_edta', width:300, type:'autocomplete',source:["Ada","Tidak ada"]},
				{data:'volume_sample', width:300, type:'text',type:'autocomplete',source:["Penuh","Kurang","Kosong"]},
				//{data:'lokasi_kirim', width:250, type:'text',type:'autocomplete',source:self.listLokasiPengirimanSample},
				//{data:'lokasi_kirim', width:250, type:'text',source:["05 ~ IMLTD"]},
				{data:'jml_tabung_sample', width:250, type:'text'},
				{data:'aksi', width:100, type:'text',readOnly:true}
			],
			colHeaders: 
			[
				'NO',
				'NO BARCODE',
				'NO KANTONG',
				'SAMPLE EDTA',
				'VOLUME SAMPLE (3 ml)',
				//'LOKASI KIRIM',
				'JML TABUNG SAMPLE',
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

						var mode = self.hotDataPengirimanSampleDarah.handsontable('getDataAtRowProp',row,'MODE');
						let countKantong = self.hotDataPengirimanSampleDarah.handsontable('getData');

						if( mode !== 'NEW' ){
							self.hotDataPengirimanSampleDarah.handsontable('setDataAtRowProp',row,'MODE','edit','manual');
							self.hotDataPengirimanSampleDarah.handsontable('setDataAtRowProp',row,'IS_EDIT','1','manual');
						}

						if( field == 'no_barcode' )
						{
							if( countKantong.length > 0 ){
								for( let i = 0; i < countKantong.length; i++ ){
									if( i != row ){
										let kodeBarcode = self.hotDataPengirimanSampleDarah.handsontable('getDataAtRowProp',i,'no_barcode');
										if( kodeBarcode == value ){
											bootbox.alert("No. Barcode <b>" +value+ "</b> sudah ada pada baris ke-" +(i+1)+ ". Silahkan masukkan kode barcode lain.");
											return false;
										}
									}
								}
							}

							$.post(self.urlGetDetailKantong,{barcode:value},function(response){
								if(response.status == 1){
									self.hotDataPengirimanSampleDarah.handsontable('setDataAtRowProp',row,'no_kantong',response.data['no_kantong'],'manual');
								}else{
									bootbox.alert(response.message);
									return false;
								}
							},'json');
						}
					}
				}
			},
			afterCreateRow: function(index,num){
				let countData = self.hotDataPengirimanSampleDarah.handsontable('getData');
				self.hotDataPengirimanSampleDarah.handsontable('setDataAtRowProp',index,'MODE','NEW','manual');
				if(countData > 0){
					self.btnSimpanTransaksi.prop('disabled',true);
				}else{
					self.btnSimpanTransaksi.prop('disabled',false);
				}
			},
			afterSelection: function (r, c, r2, c2) {
				getSelected = self.hotDataPengirimanSampleDarah.handsontable('getSelected');
			},
			beforeKeyDown: function(evt,a,b) {
				var getSelected = self.hotDataPengirimanSampleDarah.handsontable('getSelected');
				var getBarcode = self.hotDataPengirimanSampleDarah.handsontable('getDataAtRowProp',getSelected[0],'no_barcode');
				
			},
			cells: function(row, col, prop) {
				this.renderer = self.renderHotDataPengirimanSampleDarah;
			},
			afterRender: function(){
				//$('#contentMasterBarang table.htCore thead').empty().prepend(replacement_th_hot);
			}
		});

		self.hotDataPengirimanSampleDarahInstance = this.hotDataPengirimanSampleDarah.handsontable('getInstance');
	};

	this.addNewRowKantongDarah = function(){
		this.hotDataPengirimanKantongDarahInstance.alter('insert_row');
		this.hotDataPengirimanKantongDarahInstance.selectCell(this.hotDataPengirimanKantongDarahInstance.countRows() - 1, 1);
		//this.addNewRowSampleDarah();
	};

	this.addNewRowSampleDarah = function(){
		this.hotDataPengirimanSampleDarahInstance.alter('insert_row');
		//this.hotDataPengirimanSampleDarahInstance.selectCell(this.hotDataPengirimanSampleDarahInstance.countRows() - 1, 1);
	};

	this.renderHotDataPengirimanKantongDarah = function(instance, td, row, col, prop, value, cellProperties) {
		var data = self.hotDataPengirimanKantongDarah.handsontable('getDataAtRow', row);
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

		if (prop === 'aksi') 
		{
			var curIdTransaksi = self.hotDataPengirimanKantongDarah.handsontable('getDataAtRowProp',row,'id_transaksi');
			// Ambil status final dari checkbox, bukan dari row data
			var isFinalTransaksiLabu = self.inputIsFinalTransaksi.is(':checked') ? 1 : 0;
			console.log("Status Final Transaksi Labu: " + isFinalTransaksiLabu); // Debugging

			var $icon = $('<div style="text-align:center"><i style="color:white;" class="icon-white icon-trash"></i></div>');
			$(td).empty().append($icon);
			$(td).css('cursor', 'pointer');

			var title = 'Hapus Transaksi';
			td.setAttribute('rel', 'tooltip');
			td.setAttribute('data-container', 'body');
			td.setAttribute('data-html', 'true');
			td.setAttribute('title', title);
			// Jika sudah final, jangan tampilkan tombol
			if( isFinalTransaksiLabu == 1 ){
				$(td).empty();
				$(td).css('cursor', 'default');
				return;
			}
			$(td).addClass('btn-danger');

			$(td).on('click', function(event) {
				var selected = self.hotDataPengirimanKantongDarah.handsontable('getSelected');
				var row_selected = selected[0];

				if( isFinalTransaksiLabu == 1 ){
					return false;
				}

				if( curIdTransaksi != null )
				{
					bootbox.confirm("Apakah anda yakin akan menghapus data ini?", function(result){
						if(result == true)
						{
							$.post(self.urlDeleteLabuDarah,{id_transaksi_labu:curIdTransaksi},function(response){
								if(response.status == 1){
									self.hotDataPengirimanKantongDarahInstance.alter('remove_row', row_selected);
								}
							},'json');
						}
					});
				}
				else
				{
					self.hotDataPengirimanKantongDarahInstance.alter('remove_row', row_selected);
				}

				event.stopImmediatePropagation();
			});
		}
	}

	this.renderHotDataPengirimanSampleDarah = function(instance, td, row, col, prop, value, cellProperties) {
		var data = self.hotDataPengirimanSampleDarah.handsontable('getDataAtRow', row);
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


		if (prop === 'aksi') 
		{
			// Ambil status final dari checkbox, bukan dari row data
		var isFinalTransaksiLabu = self.inputIsFinalTransaksi.is(':checked') ? 1 : 0;
			var $icon = $('<div style="text-align:center"><i style="color:white;" class="icon-white icon-trash"></i></div>');
			$(td).empty().append($icon);
			$(td).css('cursor', 'pointer');

			var title = 'Hapus Transaksi';
			td.setAttribute('rel', 'tooltip');
			td.setAttribute('data-container', 'body');
			td.setAttribute('data-html', 'true');
			td.setAttribute('title', title);

			// Jika sudah final, jangan tampilkan tombol
			if( isFinalTransaksiLabu == 1 ){
				$(td).empty();
				$(td).css('cursor', 'default');
				return;
			}
			$(td).addClass('btn-danger');

			var curIdTransaksi = self.hotDataPengirimanSampleDarah.handsontable('getDataAtRowProp',row,'id_transaksi');
			$(td).on('click', function(event) {

				if( isFinalTransaksiLabu == 1 ){
					return false;
				}

				var selected = self.hotDataPengirimanSampleDarah.handsontable('getSelected');
				var row_selected = selected[0];

				if( curIdTransaksi != null )
				{
					bootbox.confirm("Apakah anda yakin akan menghapus data ini?", function(result){
						if( result == true )
						{
							$.post(self.urlDeleteSampleDarah,{id_transaksi_sample:curIdTransaksi},function(response){
								if(response.status == 1){
									self.hotDataPengirimanSampleDarahInstance.alter('remove_row', row_selected);
								}
							},'json');
						}
					});
				}
				else
				{
					self.hotDataPengirimanSampleDarahInstance.alter('remove_row', row_selected);
				}

				event.stopImmediatePropagation();
			});
		}
	}

	this.getDetailKantong = function(barcode){
		var responseAjax = $.post(this.urlGetDetailKantong,{barcode:barcode},function(response){
			return response;
		},'json');
		return responseAjax.response;
	}

	this.saveDataPengirimanKantongDarah = function(){
		$.ajax({
			url: self.urlSaveDataTransaksi,
			type: "post",
			dataType: "json",
			data:{
				formdata: self.formPengirimanKantongDarah.serializeObject(),
				data_kantong: self.hotDataPengirimanKantongDarah.handsontable('getData'),
				data_sample: self.hotDataPengirimanSampleDarah.handsontable('getData')
			},
			beforeSend: function(){
				$('#loading').modal('show');
			}
		}).done(function(response){
			if(response.status == 1){
				self.getDataDarahTerkirim(response.id_transaksi);
				self.setToDefaultButton();
			}
			bootbox.alert(response.message);
		}).fail(function(response){
			bootbox.alert("Terjadi kesalahan sistem. Data tidak bisa disimpan");
		}).always(function(){
			$('#loading').modal('hide');
		})
	}

	this.getDataDarahTerkirim = function(idTransaksi){
		$.ajax({
			url: self.urlGetDataPengirimanDarah,
			type: "post",
			dataType: "json",
			data:{id_transaksi:idTransaksi},
			beforeSend: function(){
				self.loading.modal("show");
			}
		}).done(function(response){
			if(response.status == 1){
				self.modalCariTransaksiPengiriman.modal("hide");
				self.setDataAfterSearch(response);
			}
		}).fail(function(){
			bootbox.alert("Gagal ambil data pengiriman labu darah");
		}).always(function(){
			self.loading.modal("hide");
		});
	};

	this.searchDataTransaksi = function(){
		this.tableCariDataPengirimanDarah.bootstrapTable("refreshOptions",{
			url:self.urlSearchDataTransaksi,
			queryParams:self.formPencarianDataTransaksi.serializeObject(),
			onClickRow:function(row){
				self.getDataDarahTerkirim(row.tkldu_id);
			},
			onLoadSuccess:function(data,status,jxhr){
				if(data.length == 0){
					bootbox.alert("Data tidak ditemukan");
				}
			}
		});
	};

	this.setDataAfterSearch = function(params){
		this.inputIdTransaksi.val(params.data.detail['tkldu_id']);
		this.inputTglPengiriman.val(params.data.detail['tgl_kirim']);
		this.inputNoRegPengiriman.val(params.data.detail['no_dokumen']);
		
		// Enable dropdown first to ensure value can be set
		this.inputKodePetugasPengiriman.prop('disabled', false);
		this.inputKodePetugasPengiriman.val(params.data.detail['kode_pegawai']);

		if( params.data.detail['is_kirim_labu'] == 1 ){
			this.inputIsKirimLabu_0.prop('checked',false);
			this.inputIsKirimLabu_1.prop('checked',true);
		}else{
			this.inputIsKirimLabu_1.prop('checked',false);
			this.inputIsKirimLabu_0.prop('checked',true);
		}

		if( params.data.detail['is_kirim_sample'] == 1 ){
			this.inputIsKirimSample_0.prop('checked',false);
			this.inputIsKirimSample_1.prop('checked',true);
			this.btnAddRowSampleDarah.prop('disabled', false);
		}else{
			this.inputIsKirimSample_1.prop('checked',false);
			this.inputIsKirimSample_0.prop('checked',true);
			this.btnAddRowSampleDarah.prop('disabled', true);
		}

		// Set checkbox Is Final Transaksi
		if( params.data.detail['is_final'] == '1' || params.data.detail['is_final'] == 1 ){
			this.inputIsFinalTransaksi.prop('checked', true);
		}else{
			this.inputIsFinalTransaksi.prop('checked', false);
		}

		this.hotDataPengirimanKantongDarahInstance.loadData(params.data.row_labu);
		this.hotDataPengirimanSampleDarahInstance.loadData(params.data.row_sample);

		for( var i = 0; i <params.data.row_labu.length; i++ ){
			this.hotDataPengirimanKantongDarahInstance.getCellMeta(i,10);
		}

		this.btnAddRowKantongDarah.prop('disabled', true);
		this.btnAddRowSampleDarah.prop('disabled', true);
		//this.btnSimpanTransaksi.prop('disabled', false);
		if( params.data.detail['is_final'] == 1){
			// Jika sudah final, disable semua input dan tombol
			this.btnEditTransaksi.prop('disabled',true);
			this.btnSimpanTransaksi.prop('disabled',true);
			this.btnAddRowKantongDarah.prop('disabled',true);
			this.btnAddRowSampleDarah.prop('disabled',true);
			this.inputKodePetugasPengiriman.prop('disabled',true);
			this.inputIsKirimLabu.prop('disabled',true);
			this.inputIsKirimSample.prop('disabled',true);
			this.inputIsFinalTransaksi.prop('disabled',true);
			// Set tabel menjadi read-only
			this.hotDataPengirimanKantongDarahInstance.updateSettings({readOnly: true});
			this.hotDataPengirimanSampleDarahInstance.updateSettings({readOnly: true});
		}else{
			this.btnEditTransaksi.prop('disabled', false);
		}

		this.btnCetakTransaksi.prop('disabled', false);
	};

	this.resetFormCari = function(){
		this.inputCariTglAwalPengiriman.val( getServerDate() );
		this.inputCariTglAkhirPengiriman.val( getServerDate() );
		this.inputCariKodePegawaiPengirim.val('');
		this.inputCariNoRegistrasiPengiriman.val('');
	};

	this.validateForm = function(){
		if( this.inputKodePetugasPengiriman.val() == "" ){
			bootbox.alert("Silahkan mengisi nama petugas pengiriman");
			return false;
		}

		var listDataLabu = this.hotDataPengirimanKantongDarah.handsontable('getData');
		var emptyBarcode = 0;

		for(var i = 0; i<listDataLabu.length; i++){
			if(listDataLabu[i]['no_barcode'] == ""){
				emptyBarcode++;
			}
		}

		if( listDataLabu.length == emptyBarcode ){
			bootbox.alert("Silahkan mengisi nomor barcode kantong darah yang akan dikirim");
			return false;
		}

		return true;
	};

	this.setButtonReady = function(){
		this.btnSimpanTransaksi.prop('disabled',false);
		this.btnAddRowKantongDarah.prop('disabled',false);
		this.btnAddRowSampleDarah.prop('disabled',false);
		this.btnBatalTransaksi.prop('disabled',false);
		// Enable input fields
		this.inputKodePetugasPengiriman.prop('disabled',false);
		this.inputIsKirimLabu.prop('disabled',false);
		this.inputIsKirimSample.prop('disabled',false);
		this.inputIsFinalTransaksi.prop('disabled',false);
		// Set tabel menjadi editable
		this.hotDataPengirimanKantongDarahInstance.updateSettings({readOnly: false});
		this.hotDataPengirimanSampleDarahInstance.updateSettings({readOnly: false});
	};

	this.setToDefaultButton = function(){
		this.btnSimpanTransaksi.prop('disabled',true);
		this.btnAddRowKantongDarah.prop('disabled',true);
		this.btnAddRowSampleDarah.prop('disabled',true);
		this.btnBatalTransaksi.prop('disabled',true);
		this.btnEditTransaksi.prop('disabled',true);
		this.btnCetakTransaksi.prop('disabled',true);
	};

	this.saveBatalTransaksi = function(){
		let idTransaksi = this.inputHiddenIdTransaksi.val();
		let alasanBatal = this.inputAlasanBatalTransaksi.val();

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
					url: self.urlSaveBatalTransaksi,
					type: "post",
					dataType: "json",
					data:{id_transaksi:idTransaksi, alasan_batal:alasanBatal},
					beforeSend: function(){
						self.loading.modal("show");
					}
				}).done(function(response){
					if(response.status == 1){
						self.modalBatalTransaksiPengiriman.modal("hide");
						self.resetToDefaultForm();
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

	this.resetToDefaultForm = function(){
		this.inputIdTransaksi.val('');
		this.inputTglPengiriman.val( getServerDate() );
		this.inputNoRegPengiriman.val('');
		this.inputKodePetugasPengiriman.val('');
		this.inputIsKirimLabu_1.prop('checked', true);
		this.inputIsKirimSample_1.prop('checked', true);
		this.inputIsFinalTransaksi.prop('checked', false);
		// Enable semua input fields
		this.inputKodePetugasPengiriman.prop('disabled',false);
		this.inputIsKirimLabu.prop('disabled',false);
		this.inputIsKirimSample.prop('disabled',false);
		this.inputIsFinalTransaksi.prop('disabled',false);
		// Set tabel menjadi editable
		this.hotDataPengirimanKantongDarahInstance.updateSettings({readOnly: false});
		this.hotDataPengirimanSampleDarahInstance.updateSettings({readOnly: false});
		this.hotDataPengirimanKantongDarahInstance.loadData([]);
		this.hotDataPengirimanSampleDarahInstance.loadData([]);
		this.setToDefaultButton();
	};

	this.cetakBuktiPengiriman = function(){
		let idTransaksiCetak 	= this.inputIdTransaksi.val();
		let url 				= this.urlCetakBuktiPengiriman + "/" + idTransaksiCetak;
		let windowName 			= 'BUKTI PENGIRIMAN KANTONG DARAH';
		window.open(url, windowName, "height=900,width=900");
	};

	this.clearRow = function(row){
		self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'no_kantong','','manual');
		self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'golongan_darah','','manual');
		self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'jenis_darah','','manual');
		self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'jenis_kantong','','manual');
		self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'volume_darah','','manual');
		self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'kode_jenis_darah','','manual');
		self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'kode_golongan_darah','','manual');
		self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'kode_volume_darah','','manual');
		self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'kode_jenis_kantong','','manual');
		self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'kode_barang','','manual');
		self.hotDataPengirimanKantongDarah.handsontable('setDataAtRowProp',row,'rhesus','','manual');
		self.hotDataPengirimanSampleDarah.handsontable('setDataAtRowProp',row,'no_barcode','','manual');
		self.hotDataPengirimanSampleDarah.handsontable('setDataAtRowProp',row,'no_kantong','','manual');
	}
};


var objPengirimanKantongDarah = new PengirimanKantongDarah();
$(document).ready(function(){
	objPengirimanKantongDarah.init();

	objPengirimanKantongDarah.btnAddRowKantongDarah.on("click", function(){
		objPengirimanKantongDarah.addNewRowKantongDarah();
		if( $('input[name="inputIsKirimSample"]:checked').val() == 1 ){
			objPengirimanKantongDarah.addNewRowSampleDarah();
		}
	});

	objPengirimanKantongDarah.btnAddRowSampleDarah.on("click", function(){
		objPengirimanKantongDarah.addNewRowSampleDarah();
	});

	objPengirimanKantongDarah.btnSimpanTransaksi.on("click", function(){
		var isFinalTransaksi = $('input[name="inputIsFinalTransaksi"]:checked').val();

		if( typeof isFinalTransaksi != "undefined" ){
			bootbox.confirm("Anda memilih checklist final transaksi. Data tidak bisa ditambah/diubah. Apakah anda yakin?", function(result){
				if(result == true){
					objPengirimanKantongDarah.saveDataPengirimanKantongDarah();
				}
			});
		}else{
		// n_n
		// 19/06/2025
		// Penmbahan popup untuk onfirmasiismpan data meski tidak checklist transaksi
			bootbox.confirm("Apakah anda akan tetap melanjutkan transaksi pengiriman tanpa checklist final transaksi?", function(result){
				if(result == true){
					objPengirimanKantongDarah.saveDataPengirimanKantongDarah();
				}
			});
		}
		
	});

	objPengirimanKantongDarah.btnModalCariTransaksi.on("click", function(){
		objPengirimanKantongDarah.resetFormCari();
		objPengirimanKantongDarah.tableCariDataPengirimanDarah.bootstrapTable("load",[]);
		objPengirimanKantongDarah.modalCariTransaksiPengiriman.modal("show");
	})

	objPengirimanKantongDarah.inputIsKirimSample.on("change", function(){
		if( $(this).val() == 1 ){
			objPengirimanKantongDarah.btnAddRowSampleDarah.prop('disabled', false);
		}else{
			objPengirimanKantongDarah.btnAddRowSampleDarah.prop('disabled', true);
		}
	});

	objPengirimanKantongDarah.btnCariTransaksi.on("click", function(){
		objPengirimanKantongDarah.searchDataTransaksi()
	});

	objPengirimanKantongDarah.btnEditTransaksi.on("click", function(){
		objPengirimanKantongDarah.setButtonReady();
	});

	objPengirimanKantongDarah.btnBatalTransaksi.on("click", function(){
		var currIdTransaksi = objPengirimanKantongDarah.inputIdTransaksi.val();
		objPengirimanKantongDarah.inputHiddenIdTransaksi.val(currIdTransaksi);
		objPengirimanKantongDarah.modalBatalTransaksiPengiriman.modal("show");
	});

	objPengirimanKantongDarah.btnSimpanBatalTransaksi.on("click", function(){
		objPengirimanKantongDarah.saveBatalTransaksi();
	});

	objPengirimanKantongDarah.btnCetakTransaksi.on("click", function(){
		objPengirimanKantongDarah.cetakBuktiPengiriman();
	});

	objPengirimanKantongDarah.btnTambahTransaksi.on("click", function(){
		objPengirimanKantongDarah.resetToDefaultForm();
		objPengirimanKantongDarah.btnAddRowKantongDarah.prop('disabled',false);
	});

});

</script>



