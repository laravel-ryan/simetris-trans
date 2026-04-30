<style type="text/css">
	.modalCustom{
		width:800px;
	}
	.modalCustom { left: 50%; margin-left: -500px; }
	.handsontable .currentRow {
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

<form id="frominputsupplier" > 
	<div id="data_table_isi_obat" style="height:30%;width:90%" class="handsontable"></div>
 </form>
 <br/>
 <br/>

<div class="btn-group">
	<button class="btn btn-primary" onClick="tambah_isi_obat()" type="button" id="tambahrow" > <i class="icon-white icon-plus "></i> Tambah Isi</button>
</div>



<div class="myModal modal hide fade modalCustom" data-backdrop="static" data-keyboard="true">
	<div class="modal-header btn-primary">
		<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
		<h3>Tambah Data Isi Obat </h3>
	</div>
	<div class="modal-body">
		<form name="form_tambah_data" id="form_tambah_data" class="form-horizontal" METHOD="POST">
			<fieldset>
				<!-- Text input-->
				<div class="control-group" style="display:block">
					<label class="control-label">Kode</label>
					<div class="controls">
						<input type="text" value="" name="kode" id="kode" class="input-large" ></input>
					</div>
				</div>
				<div class="control-group">
					<label class="control-label">Nama</label>
					<div class="controls">
						<input  class="input-large namaIsiObat" name="input_master_data_farmasi_generik[namaIsiObat]" style="width:400px"/>
					</div>
				</div>

			</fieldset>

		</form>
	</div>
	<div class="modal-footer">
		<button class="btn btn-primary" onClick="simpan_data_obat()" id="btn_simpan_data">Simpan</button>
		<button class="btn btn-danger" onClick="hapus_data_obat()" id="btn_hapus_data" style="display:none">Hapus</button>
		<button class="btn" data-dismiss="modal" aria-hidden="true">Batal</button>
	</div>
</div>

<script type="text/javascript">
	var objectDataIsiObat ;
	objectDataIsiObat = [];

	function insertRow(){
		$('#data_table_isi_obat').handsontable('alter', 'insert_row');
		selectedcell();
	};

	function removeRow(){
		var ht = $('#data_table_isi_obat').handsontable('getInstance');
		var sel = ht.getSelected();
		if(sel[0]!==''){ 
			$('#data_table_isi_obat').handsontable('alter', 'remove_row',sel[0]);
			selectedcell();
		}
	}

	function ambil_data_isi(){
		var checkKodeBarangHargaBarang ='';
		checkKodeBarangHargaBarang = $(".kode_barang").val();
		$.ajax({
			url: "<?php echo site_url('master/mst_farmasi/getIsiObat') ?>",
			dataType: "json",
			data : {kodeobat:checkKodeBarangHargaBarang},
			type: 'POST',
			success: function (respone) {
				objectData = respone;
				init_handsontable_isi_obat();
				return false;
			}
		});
	}

	function simpan_data(){
		$('#loading').modal('show');
		$.ajax({
			url: "<?php echo site_url('pno/master_produk_pno/save_pno') ?>",
			type: 'POST',
			data: $("#form_tambah_data").serializeObject(),
			success: function (respone) {
				if(respone==1){
					bootbox.alert("Berhasil menyimpan data.");
				}else{
					bootbox.alert("Gagal menyimpan data.");
				}
				$('#loading').modal('hide');
				clearForm("form_tambah_data");
				$('.myModal').modal('hide');
				ambil_data_isi();
				return false;
			}
		});
	}

	function hapus_data(){
		
		bootbox.confirm("Anda yakin akan mengapus data?", function(confirm_ubah_asien){
            if (confirm_ubah_asien==true){
            	$('#loading').modal('show');
            	$.ajax({
					url: "<?php echo site_url('pno/master_produk_pno/hapus_data') ?>",
					type: 'POST',
					data: $("#form_tambah_data").serializeObject(),
					success: function (respone) {
						if(respone==1){
							bootbox.alert("Data berhasil dihapus.");
						}else{
							bootbox.alert("Gagal menghapus data.");
						}
						$('#loading').modal('hide');
						clearForm("form_tambah_data");
						$('.myModal').modal('hide');
						ambil_data_isi();
						return false;
					}
				});
            }
         });
		
	}

	function tambah_isi_obat(){
		clearForm("form_tambah_data");
		$("#status").val('tambah');
		$("#btn_hapus_data").hide();
		$('.myModal').modal('show');
	}

	function clearForm(id) {
		var group = document.getElementById(id);
		for (var i = 0; i < group.elements.length; i++){
			if ('submit' != group.elements[i].type && 'reset' != group.elements[i].type && 'checkbox' != group.elements[i].type){
				group.elements[i].checked = false;
				group.elements[i].value = '';
				group.elements[i].selectedIndex = 0;
			}
			if('checkbox' == group.elements[i].type){
				group.elements[i].checked = false;
			}
		}
	}

	function init_handsontable_isi_obat(){
		$("#load_data_table").html(' ');
		var ht = $('#data_table_isi_obat').handsontable('getInstance');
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
				var ht = $('#data_table_isi_obat').handsontable('getInstance');
				var sel = ht.getSelected();
				
				var MPPNO_KODE = ht.getDataAtRowProp(sel[0],'MPPNO_KODE');
				var MPPNO_NAMA = ht.getDataAtRowProp(sel[0],'MPPNO_NAMA');
				var MPPNO_PARENT = ht.getDataAtRowProp(sel[0],'MPPNO_PARENT');
				var REF_KAT_PPNO_RKPPNO_KODE = ht.getDataAtRowProp(sel[0],'REF_KAT_PPNO_RKPPNO_KODE');
				var MPPNO_ISPARENT = ht.getDataAtRowProp(sel[0],'MPPNO_ISPARENT');
				var MPPNO_ISAKTIF = ht.getDataAtRowProp(sel[0],'MPPNO_ISAKTIF');
				var MPPNO_LASTUPDATE = ht.getDataAtRowProp(sel[0],'MPPNO_LASTUPDATE');
				var MPPNO_USERUPDATE = ht.getDataAtRowProp(sel[0],'MPPNO_USERUPDATE');

				$("#status").val('edit');
				$("#kode").val(MPPNO_KODE);
				$("#nama").val(MPPNO_NAMA);
				$("#parent").val(MPPNO_PARENT);
				$("#group").val(REF_KAT_PPNO_RKPPNO_KODE);
				$("#btn_hapus_data").show();
				
				if(MPPNO_ISAKTIF=='1'){
					$("#isaktif").prop('checked', true);
				}else{
					$("#isaktif").prop('checked', false);
				}

				if(MPPNO_ISPARENT=='1'){
					$("#isparent").prop('checked', true);
				}else{
					$("#isparent").prop('checked', false);
				}

			 	$('.myModal').modal('show');
				return false;
			});

			$(td).css({
				textAlign:'center'
			});
		};

		$("#data_table_isi_obat").handsontable({
			stretchH: 'all',
			data:  objectDataIsiObat,
			fillHandle: false,
			multiSelect :true,
			enterBeginsEditing :false,
			enterMoves :{row: 0, col: 1},
			autoWrapRow :true,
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
				data: "MPPNO_KODE", 
				type: 'text',
				readOnly:true
			},{
				data:  "MPPNO_NAMA",
				type: 'text',
				readOnly:true
			},{
				data: "RKPPNO_NAMA",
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
			colHeaders: ["KODE", "NAMA",  "GROUP", "EDIT"],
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
	
	var objectDataIsiObat ;
	objectDataIsiObat = <?php if(!empty($tab_isi_obat)){ echo $tab_isi_obat;}else{ echo '[]';}?>;
	init_handsontable_isi_obat();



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
					if ((''+objectData[row]['MPPNO_NAMA']).toLowerCase().indexOf(value) ==0) {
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


<script type="text/javascript">

 $(document).ready(function() {

		


  });



</script>
