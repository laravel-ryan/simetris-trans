<style type="text/css">
th.th_center{
	text-align: center;
}
</style>
<form id="frominputMstStokBarang" METHOD="POST" Action="">
<div id="master_barang_stok" style="width:90%" class="handsontable"></div>

<br/>
<br/>

<div style="font-size:10px;float:right">
<!-- <b>Alt+Enter</b>:Tambah Row. <b>Del</b>:Hapus Row -->
</div>
<br/>



<div class="btn-group">
	<button class="btn " type="button" onClick="insertRowMstStokBarang()"  ><i class="icon-plus"></i> Tambah Stok Gudang </button>
	<!-- <button class="btn " type="button" id="hapusHargaBarang"><i class="icon-trash"></i> Hapus</button> -->
	<button class="btn" onclick="simpan_stok_barang()" type="button" id="simpanHargaBarang"><i class="icon-envelope"></i> Simpan Stok Gudang</button>
</div>
<span class="label label-success"></span>
</form>

<script type="text/javascript">


$(document).ready(function () {
	
	var objectDataMstStokBarang ;
	
	objectDataMstStokBarang =<?php if(!empty($seting_stok_gudang)){ echo $seting_stok_gudang;}else{ echo '[]';}?>;
	function myAutocompleteRendererSetGudang(instance, td, row, col, prop, value, cellProperties) {
 		Handsontable.AutocompleteCell.renderer.apply(this, arguments);
 		td.title = 'Silakan tulis untuk mencari';
 	}
	/* initialization handsontable */
	$("#master_barang_stok").handsontable({
			stretchH: 'all',
			data:  objectDataMstStokBarang,
			rowHeaders:true,
			fillHandle: false,
			multiSelect :false,
			autoWrapRow :true,
			enterMoves :{row: 0, col: 1},
			dataSchema: {
				GUDANG:'',
				MIN_STOK:'',
				MAX_STOK:'',
				JUMLAH_MASUK:'',
				JUMLAH_KELUAR:'',
				SISA_STOK:'',
				RATA_PER_HARI:''

			},
			columns: [
				
		 		{	
		 			data:'GUDANG',
		 			type: {renderer: myAutocompleteRendererSetGudang, editor: Handsontable.AutocompleteEditor},
				      options: {items: 10}, //`options` overrides `defaults` defined in bootstrap typeahead
				      source: function (query, process) {
				      	$.ajax({
				      		url: "<?php echo site_url('master/mst_farmasi/load_stok_barang_like') ?>",
				      		dataType: 'json',
				      		type: 'POST',
				      		data: {
				      			query: query
				      		},
				      		success: function (response) {
				      			process(response);
				      		}
				      	});
				      },
				      strict: true
				},
				{data: 'MIN_STOK', type: 'numeric'},
				{data: 'MAX_STOK', type: 'numeric'},
				{data: 'JUMLAH_MASUK', type: 'numeric', readOnly:true},
				{data: 'JUMLAH_KELUAR', type: 'numeric',readOnly:true},
				{data: 'SISA_STOK', type: 'numeric',readOnly:true},
				{data: 'RATA_PER_HARI', type: 'numeric',readOnly:true}
			],
			colWidths: [200],
			colHeaders: ["Gudang", "Min Stok", "Max Stok","Jumlah Masuk","Jumlah Keluar","Sisa Stok","Rata per Hari"],
			beforeKeyDown : function (event){

				if (event.keyCode === 13 || event.keyCode === 9) {
					/* press enter and tab */
					var sel = ht.getSelected();
					if (sel[3]==11){
						insertRowMstStokBarang();
					}

				}

				/*if(event.keyCode === 46){ 
					// press del button 
					var confirm_delete_harga = confirm("Anda yakin ingin menghapus suppier harga?");
					if(confirm_delete_harga==true){
						removeRowMstStokBarang();
					}
				}*/

				if (event.ctrlKey && event.keyCode == 13) {
				    insertRowMstStokBarang();
				}
			},
			afterChange: function(chg, src) {
					
					
			}

	});

	var ht = $('#master_barang_stok').handsontable('getInstance');

	

});

function insertRowMstStokBarang(){
		$('#master_barang_stok').handsontable('alter', 'insert_row');
};

function removeRowMstStokBarang(){
	var ht = $('#master_barang_stok').handsontable('getInstance');
	var sel = ht.getSelected();
	if(sel[0]!==''){ 
		$('#master_barang_stok').handsontable('alter', 'remove_row',sel[0]);
		
	}
}

function selectedRowStokBarang(){
	var ht = $('#master_barang_stok').handsontable('getInstance');
	var jumlah_baris = ht.countRows();
	$("#master_barang_stok").handsontable("selectCell", jumlah_baris-1, 0);
}

function simpan_stok_barang(){
	var checkKodeBarang = $(".kode_barang").val();
	if(checkKodeBarang==''){
		bootbox.alert('Maaf, anda harus menyimpan data master terlebih dahulu.');
		return false;
	}

	var r=confirm("Apa anda yakin ingin menyimpan data?");
	if (r==true){
		$.ajax({
		    url: '<?php echo site_url('master/mst_farmasi/simpanStok') ?>',
		    type: 'POST',
		    data: {
		    	data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
		    	data_stok_barang:$('#master_barang_stok').handsontable('getData')
		    },
		    dataType: 'json',
		    success: function(response) {
		        if(response.status==1){
		        	bootbox.alert("Data stok berhasil disimpan.")
					/*$(".label-success").html("Data tersimpan...");
					setTimeout(function () {
			            $(".label-success").html("");
			          }, 1000);*/
		        }else{
		        	bootbox.alert("Gagal menyimpan data, silakan ulangi lagi.");
		        }
		        return false;
		    }
		});
	}
}

</script>

