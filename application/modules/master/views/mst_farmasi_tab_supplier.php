<style type="text/css">
th.th_center{
	text-align: center;
}
</style>
<form id="frominputsupplier" METHOD="POST" Action="">
<div id="master_barang_supplier" style="width:80%" class="handsontable"></div>

<br/>
<br/>

<div style="font-size:10px;float:right">
<!-- <b>Alt+Enter</b>:Tambah Row. <b>Del</b>:Hapus Row -->
</div>
<br/>



<div class="btn-group">
	<button class="btn " type="button" onClick="insertRowSupplier()"  ><i class="icon-plus"></i> Tambah Supplier </button>
	<!-- <button class="btn " type="button" id="removeRowSupplier" onclick="removeRowSupplier()"><i class="icon-trash"></i> Hapus</button>  -->
	<button class="btn" onclick="simpan_tab_supplier()" type="button" id="simpanHargaBarang"><i class="icon-envelope"></i> Simpan Supplier</button>
</div>
<span class="label label-success"></span>
</form>

<script type="text/javascript">

$(document).ready(function () {
	
	var objectDataSupplier ;
	objectDataSupplier=<?php if(!empty($supplier_master)){ echo $supplier_master;}else{ echo '[]';}?>;
	
	//objectDataSupplier =[];
	function myAutocompleteRenderer(instance, td, row, col, prop, value, cellProperties) {
 		Handsontable.AutocompleteCell.renderer.apply(this, arguments);
 		td.title = 'Silakan tulis untuk mencari';
 	}
	/* initialization handsontable */
	$("#master_barang_supplier").handsontable({
			stretchH: 'all',
			data:  objectDataSupplier,
			rowHeaders:true,
			fillHandle: false,
			multiSelect :false,
			width:1200,
			dataSchema: {
				SUPPLIER:'',
				NO_URUT_SUPPLIER:'',
				STATUS:'1',

			},
			columns: [
		 		{	
		 			data:'SUPPLIER',
		 			type: {renderer: myAutocompleteRenderer, editor: Handsontable.AutocompleteEditor},
				      options: {items: 10}, //`options` overrides `defaults` defined in bootstrap typeahead
				      source: function (query, process) {
				      	$.ajax({
				      		url: "<?php echo site_url('master/mst_farmasi/load_supplier_like') ?>",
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
				{data: 'STATUS', type: 'checkbox', checkedTemplate: '1',uncheckedTemplate: '0'},
				{data: 'NO_URUT_SUPPLIER', type: 'text'}
			],
			colWidths: [500, 25, 200],
			colHeaders: ["Supplier", "Aktif", "No Supplier"],
			beforeKeyDown : function (event){

				/*if(event.keyCode === 46){ 
					//press del button 
					var confirm_delete_harga = confirm("Anda yakin ingin menghapus suppier harga?");
					if(confirm_delete_harga==true){
						removeRowSupplier();
					}
				}*/

				if (event.altKey && event.keyCode == 13) {
				    insertRowSupplier();
				}
			},
			afterChange: function(chg, src) {
					
					
			}

	});

	var ht = $('#master_barang_supplier').handsontable('getInstance');

	

});

function insertRowSupplier(){
		$('#master_barang_supplier').handsontable('alter', 'insert_row');
		selectedRowSupplier();
};

function removeRowSupplier(){
	var ht = $('#master_barang_supplier').handsontable('getInstance');
	var sel = ht.getSelected();
	if(sel[0]!==''){ 
		$('#master_barang_supplier').handsontable('alter', 'remove_row',sel[0]);
		
	}
}

function selectedRowSupplier(){
	var ht = $('#master_barang_supplier').handsontable('getInstance');
	var jumlah_baris = ht.countRows();
	$("#master_barang_supplier").handsontable("selectCell", jumlah_baris-1, 0);
}


function simpan_tab_supplier(){
	var checkKodeBarangSupplier = $(".kode_barang").val();
	if(checkKodeBarangSupplier==''){
		bootbox.alert('Maaf, anda harus menyimpan data master terlebih dahulu.');
		return false;
	}

	var r=confirm("Apa anda yakin ingin menyimpan data?");
	if (r==true){
		$.ajax({
		    url: '<?php echo site_url('master/mst_farmasi/simpanSupplier') ?>',
		    type: 'POST',
		    data: {
		    	data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
		    	data_supplier:$('#master_barang_supplier').handsontable('getData')
		    },
		    dataType: 'json',
		    success: function(response) {
		        if(response.status==1){
		        	bootbox.alert("Data Supplier berhasil tersimpan!");
		        }else{
		        	bootbox.alert("Gagal menyimpan data, silakan ulangi lagi!");
		        }
		        return false;
		    }
		});
	}
}
</script>

