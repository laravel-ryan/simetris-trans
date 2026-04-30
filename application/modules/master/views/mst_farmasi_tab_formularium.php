<style type="text/css">
th.th_center{
	text-align: center;
}
</style>
<form id="from_mst_farmasi_tab_formularium" METHOD="POST" Action="">
<div id="master_mst_farmasi_tab_formularium" style="width:80%" class="handsontable"></div>

<br/>
<br/>

<div style="font-size:10px;float:right">
<!-- <b>Alt+Enter</b>:Tambah Row. <b>Del</b>:Hapus Row -->
</div>
<br/>

<div class="btn-group">
	<button class="btn " type="button" onClick="insertRowFormularium()"  ><i class="icon-plus"></i> Tambah Formularium </button>
	<!-- <button class="btn " type="button" id="hapusHargaBarang"><i class="icon-trash"></i> Hapus</button> -->
	<button class="btn" onClick="lakukan_simpan_formularium()" type="button" id="simpan_formularium"><i class="icon-envelope"></i> Simpan Formularium</button>
</div>
<span class="label label-success"></span>
</form>

<script type="text/javascript">


$(document).ready(function () {
	var objectDataFormularium ;
	objectDataFormularium =<?php if(!empty($formularium_stok_gudang)){ echo $formularium_stok_gudang;}else{ echo '[]';}?>;
	init_table_formularium(objectDataFormularium);
});

function init_table_formularium(objectDataFormularium){

/* initialization handsontable */
$("#master_mst_farmasi_tab_formularium").handsontable({
		stretchH: 'all',
		data:  objectDataFormularium,
		rowHeaders:true,
		fillHandle: false,
		multiSelect :false,
		autoWrapRow :true,
		enterMoves :{row: 0, col: 1},
		dataSchema: {
			STATUSFORMULARIUM:'1'

		},
		columns: [
			{data: 'DATA_AWAL_FORMULARIUM', type: 'date', dateFormat:'dd/mm/yy'},
			{data: 'DATA_AKHIR_FORMULARIUM', type: 'date',dateFormat:'dd/mm/yy'},
			{data: 'STATUSFORMULARIUM', type: 'checkbox', textAlign:'center', checkedTemplate: '1',uncheckedTemplate: '0'}
		],
		colWidths: [150,150,100],
		colHeaders: ["Tanggal Awal", "Tanggal Akhir", "Status Aktif"],
		beforeKeyDown : function (event){

			/*if(event.keyCode === 46){ 
				//press del button 
				var confirm_delete_harga = confirm("Anda yakin ingin menghapus data?");
				if(confirm_delete_harga==true){
					removeRowFormularium();
				}
			}*/

			if (event.altKey && event.keyCode == 13) {
			    insertRowFormularium();
			}
		},
		afterChange: function(chg, src) {
				
				
		}

	});

	var ht = $('#master_mst_farmasi_tab_formularium').handsontable('getInstance');
}


function insertRowFormularium(){
	$('#master_mst_farmasi_tab_formularium').handsontable('alter', 'insert_row');
};

function removeRowFormularium(){
	var ht = $('#master_mst_farmasi_tab_formularium').handsontable('getInstance');
	var sel = ht.getSelected();
	if(sel[0]!==''){ 
		$('#master_mst_farmasi_tab_formularium').handsontable('alter', 'remove_row',sel[0]);
		
	}
};

function selectedRowStokBarang(){
	var ht = $('#master_mst_farmasi_tab_formularium').handsontable('getInstance');
	var jumlah_baris = ht.countRows();
	$("#master_mst_farmasi_tab_formularium").handsontable("selectCell", jumlah_baris-1, 0);
};

function lakukan_simpan_formularium(){
	var checkKodeBarang = $(".kode_barang").val();
	if(checkKodeBarang==''){
		bootbox.alert('Maaf, anda harus menyimpan data master terlebih dahulu.');
		return false;
	}

	var r=confirm("Apa anda yakin ingin menyimpan data?");
	if (r==true){
		$.ajax({
		    url: '<?php echo site_url('master/mst_farmasi/simpanFormularium') ?>',
		    type: 'POST',
		    data: {
		    	data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
		    	data_formularium:$('#master_mst_farmasi_tab_formularium').handsontable('getData')
		    },
		    dataType: 'json',
		    success: function(response) {
		        if(response.status==1){
					/*$(".label-success").html("Data tersimpan...");
					setTimeout(function () {
			            $(".label-success").html("");
			          }, 3000);*/
					bootbox.alert("Data Formularium berhasil disimpan.");
					update_init_formularium();
		        }else{
		        	/*$(".label-success").html("Data gagal tersimpan...");
					setTimeout(function () {
			            $(".label-success").html("");
			          }, 3000);*/
					bootbox.alert("Gagal menyimpan data, Silakan ulangi lagi.");
					update_init_formularium();
		        }
		        return false;
		    }
		});
	}
}

function update_init_formularium(){
	
	$.ajax({
	   url: "<?php echo site_url('master/mst_farmasi/reload_formularium') ?>/"+$(".kode_barang").val(),
	    dataType: 'json',
	    type: 'GET',
	    success: function (res) {
	      objectDataFormularium=res;
	      init_table_formularium(objectDataFormularium);
	    }
  	});
}

</script>

