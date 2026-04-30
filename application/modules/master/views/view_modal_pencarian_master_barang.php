<div class="myModalPencarianMasterBarang modal hide fade modalCustom" data-backdrop="static" data-keyboard="true">
  <div class="modal-header  btn-primary">
    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
    <h3>Barang Medis</h3>
  </div>
  <div class="modal-body">
  		Cari Barang : <input type="text" id="search_item" placholder="cari barang" class="input search_item excludeInput" name="search_item"/><br/><br/>
  		<div id="loading_barang" style="text-align:center"></div>
  		<div id="data_barang_medis" style="height:300px"></div>
  </div>
  <div class="modal-footer">
    <button class="btn" data-dismiss="modal" aria-hidden="true">Tutup</button>
  </div>
</div>
<script type="text/javascript">
$(document).ready(function () {
	$('.search_item').keypress(function(e) {
	    if(e.which == 13) {
	       ambil_barang_medis();
	    }
	});
	$('.myModalPencarianMasterBarang').on('shown', function(event) {
		$('#search_item').focus().select();
	});
});

function reNumberingTableBarang(){
	var ht = $('#data_barang_medis').handsontable('getInstance');
	var jumlah_baris = ht.countRows();
	for (var i =0 ; i < jumlah_baris; i++) {
		var angka = i+1;
		ht.setDataAtCell(i, 0,angka);
	};
}

function ambil_barang_medis(){
	var cari_barang = $('.search_item').val();
	var penyedia = $('#penyedia').val();

	if(!cari_barang && penyedia){
		$("#search_item").focus();
		objectData = [];
		init_table_barang();
		
		return false;
	}
	
	$("#loading_barang").html('Loading data....');
	$.ajax({
		url: "<?php echo site_url('master/mst_farmasi/search_barang_medis') ?>",
		dataType: "json",
		type: 'POST',
		data : {
			q:cari_barang,
			penyedia:penyedia
		},
		success: function (respone) {
			if(respone){
				objectData = respone;
				init_table_barang();
				//reNumberingTableBarang();
			}else{
				objectData = [];
				init_table_barang();
				$(".search_item").focus();
			}
		}
	});

}

function init_table_barang(){
	$("#loading_barang").html(' ');
	var ht = $('#data_barang_medis').handsontable('getInstance');
 	if(ht){
 		ht.destroy();
 	}

	var kolom_number = function (instance, td, row, col, prop, value, cellProperties) {
		Handsontable.TextCell.renderer.apply(this, arguments);
		$(td).css({
			textAlign:'center'
		});
	};

	var tombol_cari_gudang = function (instance, td, row, col, prop, value, cellProperties) {
		Handsontable.TextCell.renderer.apply(this, arguments);
		var $icon = $('<i></i>');
		$icon.addClass("icon-search");
		$(td).empty().append($icon);
		$(td).css('cursor','pointer');
		$(td).on('click', function (event) {
		 	var htBarang = $('#data_barang_medis').handsontable('getInstance');
			var sel = htBarang.getSelected();

		 	var nama_barang = htBarang.getDataAtRowProp(sel[0],'MBMDS_NAMA_DAGANG');
		 	var MBMDS_KODE = htBarang.getDataAtRowProp(sel[0],'MBMDS_KODE');  
		 	var KODE_SUPPLIER = htBarang.getDataAtRowProp(sel[0],'KODE_PABRIK'); 
		 	var KELOMPOK_BARANG = htBarang.getDataAtRowProp(sel[0],'KELOMPOK_BARANG');  

			$('#stokIdBarang').val(MBMDS_KODE);
			$('#stokNamaBarang').val(nama_barang);
			$('#stokKelompokBarang').val(KELOMPOK_BARANG);
			$('#myModalStokObat').modal('show');
			return false;
		});

		$(td).css({
			textAlign:'center'
		});
	};

	var tombol_pilih = function (instance, td, row, col, prop, value, cellProperties) {
		Handsontable.TextCell.renderer.apply(this, arguments);
		var $icon = $('<i></i>');
		$icon.addClass("icon-ok");
		$(td).empty().append($icon);
		$(td).css('cursor','pointer');
		$(td).on('click', function (event) {
		 	var htBarang = $('#data_barang_medis').handsontable('getInstance');
			var sel = htBarang.getSelected();
			
		 	var MBMDS_KODE = htBarang.getDataAtRowProp(sel[0],'MBMDS_KODE');
		 	window.location.href='<?php echo site_url('master/mst_farmasi/index/'); ?>'+MBMDS_KODE;
		 	return false;
		});

		$(td).css({
			textAlign:'center'
		});
	};


	/* initialization handsontable */
	$("#data_barang_medis").handsontable({
		stretchH: 'all',
		data:  objectData,
		fillHandle: false,
		multiSelect :false,
		enterBeginsEditing :false,
		enterMoves :{row: 0, col: 1},
		autoWrapRow :true,
		rowHeaders:true,
		height:300,
		outsideClickDeselects:false,	
		dataSchema: {
			id: null,
			nama_periode: null,
			tglAwal: null,
			tglAkhir: null,
			MPSTOK_KODE: null,
			exists :0,
			checked:0,
			EDITED: 0

		},
		columns: [
		{
			data: 'MBMDS_KODE', 
			type: 'text',
			readOnly: true
		},
		{
			data: 'MBMDS_NAMA_DAGANG', 
			type: 'text',
			readOnly:true
		},
		{
			data: 'KELOMPOK_BARANG', 
			type: 'text',
			readOnly:true
		},
		{
			data: 'KODE_PABRIK', 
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
		colWidths: [],
		colHeaders: function (col) {
			switch (col) {
				case 0:
					return "Id Barang";
				case 1:
					return "Nama Barang";
				case 2:
					return "Kelompok Barang";
				case 3:
					return "Kode Barang";
				case 4:
					return "Pilih";

			}
		},
		beforeKeyDown : function (event){
			var htBarang = $('#data_barang_medis').handsontable('getInstance');
			var sel = htBarang.getSelected();
			if (event.keyCode == 13) {
				var MBMDS_KODE = htBarang.getDataAtRowProp(sel[0],'MBMDS_KODE');
			 	window.location.href='<?php echo site_url('master/mst_farmasi/index/'); ?>'+MBMDS_KODE;
			 	return false;
			 }

		}

		});
	if(objectData){
 		$("#data_barang_medis").handsontable("selectCell", 0, 2);
 	}

}

</script>
