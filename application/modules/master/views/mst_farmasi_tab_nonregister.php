<style type="text/css">
th.th_center{
	text-align: center;
}
</style>
<form id="from_mst_farmasi_tab_nonregister" METHOD="POST" Action="">
<div id="master_mst_farmasi_tab_nonregister" style="width:80%" class="handsontable"></div>

<br/>
<br/>

<div style="font-size:10px;float:right">
<!-- <b>Alt+Enter</b>:Tambah Row. <b>Del</b>:Hapus Row -->
</div>
<br/>

<div class="btn-group">
	<button class="btn " type="button" onClick="insertRowNonRegister()"  ><i class="icon-plus"></i> Tambah Non Register </button>
	<button class="btn" onClick="update_init_nonregister()" type="button" id="update_nonregister"><i class="icon-refresh"></i> Batal</button>
	<button class="btn" onClick="lakukan_simpan_nonregister()" type="button" id="simpan_nonregister"><i class="icon-envelope"></i> Simpan Non Register</button>
</div>
<span class="label label-success"></span>
</form>

<script type="text/javascript">


$(document).ready(function () {
	var objectDataNonRegister ;
	objectDataNonRegister =<?php if(!empty($nonregister_barang)){ echo $nonregister_barang;}else{ echo '[]';}?>;
	//
	init_table_nonregister(objectDataNonRegister);
});



function init_table_nonregister(objectDataNonRegister){

	/* initialization handsontable */
	$("#master_mst_farmasi_tab_nonregister").handsontable({
			stretchH: 'all',
			data:  objectDataNonRegister,
			rowHeaders:true,
			fillHandle: false,
			multiSelect :false,
			autoWrapRow :true,
			enterMoves :{row: 0, col: 1},
			dataSchema: {
				MNRBM_ISAKTIF:'1'

			},
			columns: [
				{data: 'MNRBM_TGL_AWAL', type: 'date', dateFormat:'dd/mm/yy'},
				{data: 'MNRBM_TGL_AKHIR', type: 'date',dateFormat:'dd/mm/yy'},
				{data: 'MNRBM_ISAKTIF', type: 'checkbox', textAlign:'center', checkedTemplate: '1',uncheckedTemplate: '0'}
			],
			colWidths: [150,150,100],
			colHeaders: ["Tanggal Awal", "Tanggal Akhir", "Status Aktif"],
			beforeKeyDown : function (event){

				/*if(event.keyCode === 46){ 
					//press del button 
					var confirm_delete = confirm("Anda yakin ingin menghapus data?");
					if(confirm_delete==true){
						removeRowNonRegister();
					}
				}*/

				if (event.altKey && event.keyCode == 13) {
				    insertRowNonRegister();
				}
			},
			afterChange: function(chg, src) {
					
					
			}

		});

		var ht = $('#master_mst_farmasi_tab_nonregister').handsontable('getInstance');
	}
function insertRowNonRegister(){
	$('#master_mst_farmasi_tab_nonregister').handsontable('alter', 'insert_row');
};

function removeRowNonRegister(){
	var ht = $('#master_mst_farmasi_tab_nonregister').handsontable('getInstance');
	var sel = ht.getSelected();
	if(sel[0]!==''){ 
		$('#master_mst_farmasi_tab_nonregister').handsontable('alter', 'remove_row',sel[0]);
		
	}
};

function selectedRowStokBarang(){
	var ht = $('#master_mst_farmasi_tab_nonregister').handsontable('getInstance');
	var jumlah_baris = ht.countRows();
	$("#master_mst_farmasi_tab_nonregister").handsontable("selectCell", jumlah_baris-1, 0);
};

function lakukan_simpan_nonregister(){
	var checkKodeBarang = $(".kode_barang").val();
	if(checkKodeBarang==''){
		bootbox.alert('Maaf, anda harus menyimpan data master terlebih dahulu.');
		return false;
	}

	var r=confirm("Apa anda yakin ingin menyimpan data?");
	if (r==true){
		$.ajax({
		    url: '<?php echo site_url('master/mst_farmasi/simpanNonRegister') ?>',
		    type: 'POST',
		    data: {
		    	data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
		    	data_nonregister:$('#master_mst_farmasi_tab_nonregister').handsontable('getData')
		    },
		    dataType: 'json',
		    success: function(response) {
		        if(response.status==1){
					bootbox.alert("Data NonRegister tersimpan.")
					update_init_nonregister();
		        }else{
					bootbox.alert("Gagal menyimpan, Silakan ulangi lagi.")
					update_init_nonregister();
		        }
		        return false;
		    }
		});
	}
}

function update_init_nonregister(){
	
	$.ajax({
	   url: "<?php echo site_url('master/mst_farmasi/reload_tab_nonregister') ?>/"+$(".kode_barang").val(),
	    dataType: 'json',
	    type: 'GET',
	    success: function (res) {
	      objectDataNonRegister=res;
	      init_table_nonregister(objectDataNonRegister);
	    }
  	});
}

</script>

