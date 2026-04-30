<style type="text/css">
	.modalCustom{
		width:600px;
	}
	.modalCustom { left: 50%; margin-left: -500px; }
	.handsontable {
		color: black!important;
		font-weight: bold;
	}
	.handsontable .currentRow ,.handsontable .current{
		background-color: #E7E8EF;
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
</style>
<div class="row-fluid">
	<div class="control-aksi btn-group span6">
		
	</div>
	<div class="subheader span6">
		<span class="blinker">FARMASI - MASTER PABRIK </span>
	</div>
</div>

<div class="row-fluid" >
	<div class="span12 row-fluid">
		<div class="wrapper-judul">
			<h4 class="judul">DAFTAR MASTER PABRIK</h4>
			<div class="buttonDownloadKartuStok btn-group right" style="display:block;margin-top: 6px;"> &nbsp;
				<input placeholder="Cari Pabrik (Tulis lalu tekan enter) " type="text" id="search_field" value="" />
				<button class="btn btn-primary" onClick="tambah_pabrik()" type="button" id="tambahrow" > <i class="icon-white icon-plus "></i> Tambah Pabrik</button>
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

<div class="myModalPesananBarang modal hide fade modalCustom" data-backdrop="static" data-keyboard="true">
	<div class="modal-header btn-primary">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
		<h3>Tambah Data Master Pabrik </h3>
	</div>
	<div class="modal-body">
		<form name="form_tambah_data" id="form_tambah_data" class="form-horizontal" METHOD="POST">
			<fieldset>
				<!-- Text input-->
				<div class="control-group" style="display:none">
					<label class="control-label">Status</label>
					<div class="controls">
						<input type="text" value="" name="status" id="status" class="input-large" ></input>
					</div>
				</div>

				<div class="control-group">
					<label class="control-label">Nama</label>
					<div class="controls">
						<input type="text" value="" name="nama_supplier" id="nama_supplier" class="input-large" oninput="ambilDanTampilkanHurufDepan()"></input>
					</div>
				</div>

				<div class="control-group" style="display:block">
					<label class="control-label">Kode</label>
					<div class="controls">
						<input type="text" value="" name="kode_pabrik" id="kode_pabrik" class="input-large" ></input>
					</div>
				</div>

				<div class="control-group">
					<label class="control-label">Alamat</label>
					<div class="controls">
						<textarea rows="3"  name="alamat" id="alamat" ></textarea>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label">Alamat Surat</label>
					<div class="controls">
						<textarea rows="3"  name="alamat_surat" id="alamat_surat" ></textarea>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label">Provinsi</label>
					<div class="controls">
						<?php showDropdownReferensiPropinsi();?>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label">Kabupaten/Kotamadya</label>
					<div class="controls">
						<?php showDropdownReferensiKabupaten();?>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label">Kode POS</label>
					<div class="controls">
						<input type="text" value="" size="10" name="kode_pos" id="kode_pos" class="number input-large" ></input>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label">No Telp</label>
					<div class="controls">
						<input type="text" value="" name="no_telp" id="no_telp" class="number input-large" ></input>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label">Faksimili</label>
					<div class="controls">
						<input type="text" value="" name="fax" id="fax" class="input-large" ></input>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label">No NPWP</label>
					<div class="controls">
						<input type="text" value="" name="no_npwp" id="no_npwp" class="input-large" ></input>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label">Kontak Person</label>
					<div class="controls">
						<input type="text" value="" name="kontak_person" id="kontak_person" class="input-large" ></input>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label">Aktif</label>
					<div class="controls">
						<input type="checkbox" name="isaktif" value="1" id="isaktif" /> 
					</div>
				</div>

			</fieldset>
		</form>
	</div>
	<div class="modal-footer">
		<button class="btn btn-primary" onClick="simpan_data()" id="btn_simpan_data">Simpan</button>
		<button class="btn" data-dismiss="modal" aria-hidden="true">Batal</button>
	</div>
</div>

<script type="text/javascript">
	var objectData ;
	objectData = [];


	function ambilDanTampilkanHurufDepan() {
		if($("#status").val()=='tambah'){
			var kalimatInput = document.getElementById('nama_supplier').value;
			var hurufDepan = ambilHurufDepanSetiapKata(kalimatInput);
			console.log(hurufDepan);
			var hasilHurufDepan = document.getElementById('kode_pabrik');
			hasilHurufDepan.value = hurufDepan;
		}
	}

	function ambilHurufDepanSetiapKata(kalimat) {
		var kataKata = kalimat.split(' ');

		var hasil = '';

		for (var i = 0; i < kataKata.length; i++) {
			if(kataKata[i][0]){
				hasil += kataKata[i][0];
			}
		}

		return hasil;
	}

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

	function ambil_data_pabrik(){
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/mst_pabrik/get_all_pabrik') ?>",
			type: 'POST',
			dataType: "json",
			data :{
				filter:$('#search_field').val()	
			},
			success: function (response) {
				objectData = response;
				init_handsontable();

				$('#loading').modal('hide');
				return false;
			}
		});
	}

	function simpan_data(){

		if($("#kode_pabrik").val()==""){
			bootbox.alert("Kode pabrik tidak boleh kosong.");
			$("#kode_pabrik").focus();
			return false;
		}

		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('master/mst_pabrik/save_pabrik') ?>",
			type: 'POST',
			dataType: "json",
			data: $("#form_tambah_data").serializeObject(),
			success: function (response) {
				$('#loading').modal('hide');
				if(response.status==1){
					bootbox.alert(response.msg);
					clearForm("form_tambah_data");
					$('.myModalPesananBarang').modal('hide');
					ambil_data_pabrik();
				}else{
					bootbox.alert(response.msg);
				}
				
				
				return false;
			}
		});
	}

	function tambah_pabrik(){
		$("#status").val('tambah');
		$('.myModalPesananBarang').modal('show');
		clearForm("form_tambah_data");
		$("#kode_pabrik").prop("readonly",false);
	}

	function clearForm(id) {
		var group = document.getElementById(id);
		for (var i = 0; i < group.elements.length; i++){
			console.log(group.elements[i].name);
			if ('status' != group.elements[i].name &&  'reset' != group.elements[i].type && 'radio' != group.elements[i].type && 'checkbox' != group.elements[i].type){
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


				var MPBRK_KODE = ht.getDataAtRowProp(sel[0],'MPBRK_KODE');
				var MPBRK_NAMA = ht.getDataAtRowProp(sel[0],'MPBRK_NAMA');
				var MPBRK_ALAMAT = ht.getDataAtRowProp(sel[0],'MPBRK_ALAMAT');
				var MPBRK_ALAMAT_SURAT = ht.getDataAtRowProp(sel[0],'MPBRK_ALAMAT_SURAT');
				var MPBRK_KODEPOS = ht.getDataAtRowProp(sel[0],'MPBRK_KODEPOS');
				var MPBRK_NOTELP = ht.getDataAtRowProp(sel[0],'MPBRK_NOTELP');
				var MPBRK_FAX = ht.getDataAtRowProp(sel[0],'MPBRK_FAX');
				var MPBRK_NONPWP = ht.getDataAtRowProp(sel[0],'MPBRK_NONPWP');
				var MPBRK_CP = ht.getDataAtRowProp(sel[0],'MPBRK_CP');
				var MPBRK_ISAKTIF = ht.getDataAtRowProp(sel[0],'MPBRK_ISAKTIF');
				var MPBRK_LASTUPDATE = ht.getDataAtRowProp(sel[0],'MPBRK_LASTUPDATE');
				var RKO_NAMA = ht.getDataAtRowProp(sel[0],'RKO_NAMA');
				var RPR_NAMA = ht.getDataAtRowProp(sel[0],'RPR_NAMA');
				var MPBRK_MA_ID = ht.getDataAtRowProp(sel[0],'MPBRK_MA_ID');

				$("#status").val('edit');
				$("#kode_pabrik").val(MPBRK_KODE);
				$("#nama_supplier").val(MPBRK_NAMA);
				$("#alamat").val(MPBRK_ALAMAT);
				$("#alamat_surat").val(MPBRK_ALAMAT_SURAT);
				$("#kode_pos").val(MPBRK_KODEPOS);
				$("#no_telp").val(MPBRK_NOTELP);
				$("#fax").val(MPBRK_FAX);
				$("#no_npwp").val(MPBRK_NONPWP);
				$("#kontak_person").val(MPBRK_CP);
				console.log(MPBRK_ISAKTIF);
				if(MPBRK_ISAKTIF=='1'){
					$("#isaktif").prop('checked', true);
				}else{
					$("#isaktif").prop('checked', false);
				}
				$("#session").val(MPBRK_LASTUPDATE);
				$("#inputKabupaten").val(ht.getDataAtRowProp(sel[0],'RKO_KODE'));
				$("#inputPropinsi").val(ht.getDataAtRowProp(sel[0],'RPR_KODE'));
				$("#kode_pabrik").prop("readonly",true);

				$('.myModalPesananBarang').modal('show');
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
				data: 'pilih_barang', 
				type: {renderer: tombol_pilih},
				align: 'center',
				readOnly:true
			},
			{
				data: 'MPBRK_KODE',
				type: 'text',
				readOnly:true
			},
			{
				data:  'MPBRK_NAMA',
				type: 'text',
				readOnly:true,
				width:200
			},
			{
				data:  'MPBRK_ALAMAT',
				type: 'text',
				readOnly:true,
				width:300
			},
			{
				data:  'MPBRK_ALAMAT_SURAT',
				type: 'text',
				readOnly:true,
				width:300
			},
			{
				data:  'MPBRK_KODEPOS',
				type: 'text',
				readOnly:true
			},
			{
				data:  'MPBRK_NOTELP',
				type: 'text',
				readOnly:true
			},
			{
				data: 'MPBRK_FAX',
				type: 'text',
				readOnly:true
			},
			{
				data:  'MPBRK_NONPWP',
				type: 'text',
				readOnly:true
			},
			{
				data:'MPBRK_CP', 
				type: 'text',
				readOnly:true
			},
			{
				data: 'RKO_NAMA',
				type: 'text',
				readOnly:true
			},
			{
				data: 'RPR_NAMA',
				type: 'text',
				readOnly:true
			},
			{
				data:'MPBRK_ISAKTIF',
				type: 'text',
				readOnly:true
			},
			{
				data:'MPBRK_LASTUPDATE',
				type: 'text',
				readOnly:true
			},
			{
				data: 'pilih_barang', 
				type: {renderer: tombol_pilih},
				align: 'center',
				readOnly:true
			}

			],
			colHeaders: ['#','KODE', 'NAMA', 'ALAMAT', 'ALAMAT SURAT', 'KODE POS', 'NO.TELP', 'FAX', 'NO.NPWP', 'CP', 'KOTA', 'PROPINSI', 'AKTIF', 'LASTUPDATE',"EDIT"],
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
		ambil_data_pabrik();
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
				ambil_data_pabrik();
			}
		});

	});


</script>