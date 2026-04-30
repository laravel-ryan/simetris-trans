<style type="text/css">
.modalCustom{
	width:600px;
}
.modalCustom { left: 50%; margin-left: -500px; }
.handsontable .currentRow {
	background-color: yellow;
	font-weight: bold;
}
.handsontable .current {
	background-color: yellow;
	font-weight: bold;
}
.stokopname{
	min-height:100px!important;
	padding:10px;
}
#myModalListBarangStok .modal-header{
	background-color: #2ecc71; /*header hijau*/
}
#myModalKartuStokDetail .modal-header{
	background-color: #3498db; /* header biru*/
}
.filter tr{
	height: 30px
}
</style>
<style type="text/css">
div[id^="container"][class^="span"]{
	/*background-color: cyan;*/
	margin-bottom: 10px;
	padding-bottom: 0;
}
#hotProduk,
#hotTarif{
	/*background-color: green;*/
	width: 100%;
	overflow: auto;
}
div.wrapper-judul{
	background-color: #333;
	color: #FFF;
	margin: 0px;
	text-align: left;
	/*padding: 10px;*/
}
h4.judul{
	display: inline-block;
	margin: 10px;
	/*text-align: center;*/
	padding: 0px;
}
div.wrapper-judul > button{
	margin: 5px;
}
.fl-right{
	float: right;
}
.control-group{
	margin: 15px!important;
}
.control-label{
	font-weight: bold!important;
}
table{
	font-weight: bold;
	color:#000;
}
</style>
<div class="row-fluid">
	<div class="control-aksi btn-group span6">
		
	</div>
	<div class="subheader span6">
		<span class="blinker">FARMASI - MASTER SUPPLIER </span>
	</div>
</div>

<div class="row-fluid" >
	<div class="span12 row-fluid">
		<div class="wrapper-judul">
			<h4 class="judul">DAFTAR MASTER SUPPLIER</h4>
			<div class="buttonDownloadKartuStok btn-group right" style="display:block;margin-top: 6px;"> &nbsp;
				<input placeholder="Cari Supplier (Tulis lalu tekan enter) " type="text" id="search_field" value="" />
				<button class="btn btn-primary" onClick="tambah_data()" type="button" id="tambahrow" > <i class="icon-white icon-plus "></i> Tambah Data</button>
			</div>
		</div>

		<form id="formProduk" class="form-horizontal">
			<div id="data_table" class="">	
			</div>
		</form>
		<br/>
	</div>

</div>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
	<div class="div-notif">
		<span id="loading-notif" class="label label-important">Sedang melakukan proses, silakan tunggu.</span>
	</div>
</div>
<div id="modalTambahSupplier" class="modal hide fade">
 		<div class="modal-header">
 			<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
 			<h3>Tambah Data Supplier </h3>
 		</div>
 		<div class="modal-body">
 			<form id="form_tambah_supplier" class="form-horizontal" METHOD="POST">
 				<fieldset>
 					<!-- Text input-->
 					<div class="control-group" style="display:block">
 						<label class="control-label">Kode Suplier</label>
 						<div class="controls">
 							<input readonly="readonly" type="text" value="" name="kode_supplier" id="kode_supplier" class="input-large" ></input>
 						</div>
 					</div>
 					<div class="control-group">
 						<label class="control-label">Nama Suplier</label>
 						<div class="controls">
 							<input type="text" value="" name="nama_supplier" id="nama_supplier" class="input-large" ></input>
 						</div>
 					</div>
 					<div class="control-group">
 						<label class="control-label">Alamat Suplier</label>
 						<div class="controls">
 							<input type="text" value="" name="alamat_suplier" id="alamat_suplier" class="input-large" ></input>
 						</div>
 					</div>
 					<div class="control-group">
 						<label class="control-label">Kode POS</label>
 						<div class="controls">
 							<input type="text" value="" size="10" name="kode_pos_supplier" id="kode_pos_supplier" class="number input-large" ></input>
 						</div>
 					</div>
 					<div class="control-group">
 						<label class="control-label">No Telp</label>
 						<div class="controls">
 							<input type="text" value="" name="no_telp_suplier" id="no_telp_suplier" class="number input-large" ></input>
 						</div>
 					</div>
 					<div class="control-group">
 						<label class="control-label">Faks</label>
 						<div class="controls">
 							<input type="text" value="" name="fax_supplier" id="fax_supplier" class="input-large" ></input>
 						</div>
 					</div>
 					<div class="control-group">
 						<label class="control-label">Email</label>
 						<div class="controls">
 							<input type="text" value="" name="email_supplier" id="email_supplier" class="input-large" ></input>
 						</div>
 					</div>
 					<div class="control-group">
 						<label class="control-label">Kontak Person</label>
 						<div class="controls">
 							<input type="text" value="" name="kontak_person_supplier" id="kontak_person_supplier" class="input-large" ></input>
 						</div>
 					</div>
 					<div class="control-group">
 						<label class="control-label">Status Aktif</label>
 						<div class="controls">
 							<input type="radio" name="status_aktif" id="status_aktif" class="input-large radio_aktif" value="1"/> Aktif &nbsp;<input type="radio" value="0" name="status_aktif" id="status_aktif" class="input-large radio_non_aktif" /> Non Aktif 
 						</div>
 					</div>
 					<div class="control-group">
 						<label class="control-label">Pembayaran</label>
 						<div class="controls">
 							<select name="cara_bayar" id="cara_bayar">
 								<option value="1">Tunai</option>
 								<option value="2">Non Tunai</option>
 							</select>
 						</div>
 					</div>
 					<div class="control-group">
 						<label class="control-label">Termin</label>
 						<div class="controls">
 							<input type="text" value="30" name="termin_supplier" id="termin_supplier" class="number input-small" />&nbsp; Hari
 						</div>
 					</div>

 				</fieldset>
 			</form>
 		</div>
 		<div class="modal-footer">
 			<button class="btn btn-primary" id="btn_simpan_supplier" onclick="simpan_data()">Simpan</button>
 			<button class="btn" data-dismiss="modal" aria-hidden="true">Batal</button>
 		</div>
 	</div>

<script type="text/javascript">
	var objectData ;
	objectData = [];

	function insertRow(){
		$('#data_table').handsontable('alter', 'insert_row');
		selectedcell();
	};

	function removeRow(){
		var ht = $('#data_table').handsontable('getInstance');
		var sel = ht.getSelected();
		if(sel[0]!==''){ 
			$('#data_table').handsontable('alter', 'remove_row',sel[0]);
			selectedcell();
		}
	}

	function ambil_data_supplier(){
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/mst_supplier/get_all_supplier') ?>",
			dataType: "json",
			type: 'POST',
			success: function (respone) {
				objectData = respone;
				init_handsontable();

				$('#loading').modal('hide');
				return false;
			}
		});
	}

	function simpan_data(){
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/mst_supplier/simpan') ?>",
			type: 'POST',
			data: $("#form_tambah_supplier").serializeObject(),
			success: function (respone) {
				if(respone==1){
					bootbox.alert("Berhasil menyimpan data.");
				}else{
					bootbox.alert("Gagal menyimpan data.");
				}
				$('#loading').modal('hide');
				clearForm("form_tambah_supplier");
				$('#modalTambahSupplier').modal('hide');
				ambil_data_supplier();
				return false;
			}
		});
	}

	function tambah_data(){
		clearForm("form_tambah_supplier");
		$(".radio_aktif").attr('checked', 'checked');
		$("#status").val('tambah');
		$('#modalTambahSupplier').modal('show');
	}

	function clearForm(id) {
		var group = document.getElementById(id);
		for (var i = 0; i < group.elements.length; i++){
			if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type && 'radio' != group.elements[i].type){
				group.elements[i].checked = false;
				group.elements[i].value = '';
				group.elements[i].selectedIndex = 0;
			}
		}
	}

	function init_handsontable(){
		$("#load_data_table").html(' ');
		var ht = $('#data_table').handsontable('getInstance');
		if(ht){
			ht.destroy();
		}

		var kolom_number = function (instance, td, row, col, prop, value, cellProperties) {
			Handsontable.TextCell.renderer.apply(this, arguments);
			$(td).css({
				textAlign:'center'
			});
		};

		var tombol_pilih = function (instance, td, row, col, prop, value, cellProperties) {
			Handsontable.TextCell.renderer.apply(this, arguments);
			var $icon = $('<i></i>');
			$icon.addClass("icon-pencil");
			$(td).empty().append($icon);
			$(td).css('cursor','pointer');
			$(td).on('click', function (event) {
				var ht = $('#data_table').handsontable('getInstance');
				var sel = ht.getSelected();

				var kode_supplier =ht.getDataAtRowProp(sel[0],'MSUPP_KODE');
				var nama_supplier = ht.getDataAtRowProp(sel[0],'MSUPP_NAMA');
				var alamat_suplier = ht.getDataAtRowProp(sel[0],'MSUPP_ALAMAT');
				var kode_pos_supplier = ht.getDataAtRowProp(sel[0],'MSUPP_KODEPOS');
				var no_telp_suplier = ht.getDataAtRowProp(sel[0],'MSUPP_NOTELP');
				var fax_supplier = ht.getDataAtRowProp(sel[0],'MSUPP_FAX');
				var email_supplier = ht.getDataAtRowProp(sel[0],'MSUPP_EMAIL');
				var kontak_person_supplier = ht.getDataAtRowProp(sel[0],'MSUPP_CP');
				var cara_bayar = ht.getDataAtRowProp(sel[0],'MSUPP_DEFAULT_BAYAR');
				var status_aktif = ht.getDataAtRowProp(sel[0],'MSUPP_ISAKTIF');
				var termin_supplier = ht.getDataAtRowProp(sel[0],'MSUPP_DEFAULT_TERMIN');


				$("#kode_supplier").val(kode_supplier);
				$("#nama_supplier").val(nama_supplier);
				$("#alamat_suplier").val(alamat_suplier);
				$("#kode_pos_supplier").val(kode_pos_supplier);
				$("#no_telp_suplier").val(no_telp_suplier);
				$("#fax_supplier").val(fax_supplier);
				$("#email_supplier").val(email_supplier);
				$("#kontak_person_supplier").val(kontak_person_supplier);
				$("#cara_bayar").val(cara_bayar);
				console.log(status_aktif);
				if(status_aktif==1){
					$(".radio_aktif").attr('checked', 'checked');
				}else{
					$(".radio_non_aktif").attr('checked', 'checked');
				}
				//$("#status_aktif").val(status_aktif);
				$("#termin_supplier").val(termin_supplier);

				$('#modalTambahSupplier').modal('show');
				return false;
			});

			$(td).css({
				textAlign:'center'
			});
		};

		$("#data_table").handsontable({
			stretchH: 'all',
			data:  objectData,
			fillHandle: false,
			multiSelect :true,
			enterBeginsEditing :false,
			enterMoves :{row: 0, col: 1},
			autoWrapRow :true,
			height: function () {
				return $(window).height()-235;
			},
			rowHeaders:true,
			currentRowClassName: 'currentRow',
			outsideClickDeselects:false,	
			dataSchema: {
				id: null,
				CHECKED:"1",
				HARGA_SATUAN:0,
				QTY_RETUR:0,
				JUMLAH_HARGA:0,
				DISC:0,
				LINE_TOTAL:0,
				IS_PERSEN:"0"

			},
			columns: [
			{			
				data: 'MSUPP_KODE',
				type:'text',
				readOnly:true
			},
			{
				data: 'MSUPP_NAMA',
				type:'text',
				readOnly:true
			},
			{
				data: 'MSUPP_ALAMAT',
				type:'text',
				readOnly:true
			},
			// {
			// 	data: 'MSUPP_ALAMAT_SURAT',
			// 	type:'text',
			// 	readOnly:true
			// },
			{
				data: 'MSUPP_KODEPOS',
				type:'text',
				readOnly:true
			},
			{
				data: 'MSUPP_NOTELP',
				type:'text',
				readOnly:true
			},
			// {
			// 	data: 'MSUPP_FAX',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MSUPP_NONPWP',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'REF_PROPINSI_RPR_KODE',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'REF_KOTAKAB_RKO_KODE',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MSUPP_CP',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MSUPP_DEFAULT_BAYAR',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MSUPP_DEFAULT_TERMIN',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MSUPP_ISAKTIF',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MSUPP_LASTUPDATE',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MSUPP_USERUPDATE',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MSUPP_MA_ID',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MSUPP_IS_DALAM_KOTA',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MSUPP_NO_REKENING',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MST_BANK_MBA_KODE',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MSUPP_CABANG',
			// 	type:'text',
			// 	readOnly:true
			// },
			// {
			// 	data: 'MSUPP_EMAIL',
			// 	type:'text',
			// 	readOnly:true
			// },			

			{
				data: 'pilih_barang', 
				type: {renderer: tombol_pilih},
				align: 'center',
				readOnly:true
			}

			],
			colWidths: [25, 100, 100, 50, 50,20],
			colHeaders: [
			"KODE", "NAMA", "ALAMAT", "KODEPOS", "NOTELP","ACTION EDIT"],
			beforeKeyDown : function (event){
				var ht = $('#data_table').handsontable('getInstance');
				var sel = ht.getSelected();

				if(event.ctrlKey && event.keyCode === 46){ 
					hapus_data();
					return false;
				}

				if (sel[3]===1 && event.keyCode == 13) {
					$('.search_item').val(ht.getDataAtRowProp(sel[0],'MBMDS_NAMA_DAGANG'));
					$('#tempKodeUnitGudang').val($('#kode_gudang_unit').val());
					$('.myModalListBarang').modal('show');
					setTimeout(function(){
						ambil_barang_medis();
					}, 300);
					return false;
				}


			}

		});



	}

	$(document).ready(function () {
		ambil_data_supplier();
		$(document).on('change', '#inputPropinsi', function() {
			var val = $('#inputPropinsi').val();
			if (val.length) {
				$.ajax({
					url: "<?php echo site_url('registrasi/reg_rawat_jalan/loadKabupaten') ?>",
					type: 'post',
					data: {key: val, type: ''},
					success: function(html) {
						$("#inputKabupaten").empty();
						$("#inputKabupaten").append(html);
					}
				});
			}
		});
		var example = $("#data_table");
		$('#search_field').on('keyup', function (e) {
			var code = (e.keyCode ? e.keyCode : e.which);
			if (code==13) {
				var value = ('' + this.value).toLowerCase(), row, col, r_len, c_len, td;

				if (value) {
					for (row = 0, r_len = objectData.length; row < r_len; row++) {
						td = example.handsontable('getCell', row, 2);
						if ((''+objectData[row]['MSUPP_NAMA']).toLowerCase().indexOf(value) ==0) {
							$("#data_table").handsontable("selectCell", row, 1);
							$('html, body').animate({scrollTop:700}, 'slow');
							return false;
						}
					}
				}
			}
		});

	});


</script>