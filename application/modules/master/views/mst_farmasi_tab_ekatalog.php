<style type="text/css">
th.th_center{
	text-align: center;
}
</style>
<form id="from_mst_farmasi_tab_ekatalog" METHOD="POST" Action="">
<div id="master_mst_farmasi_tab_ekatalog" style="width:80%" class="handsontable"></div>

<br/>
<br/>

<div style="font-size:10px;float:right">
<!-- <b>Alt+Enter</b>:Tambah Row. <b>Del</b>:Hapus Row -->
</div>
<br/>

<div class="btn-group">
	<button class="btn " type="button" onClick="insertRowEkatalog()"  ><i class="icon-plus"></i> Tambah E-Katalog </button>
	<button class="btn" onClick="update_init_ekatalog()" type="button" id="update_ekatalog"><i class="icon-refresh"></i> Batal</button>
	<button class="btn" onClick="lakukan_simpan_ekatalog()" type="button" id="simpan_ekatalog"><i class="icon-envelope"></i> Simpan E-Katalog</button>
</div>
<span class="label label-success"></span>
</form>

<script type="text/javascript">


$(document).ready(function () {
	var objectDataEkatalog ;
	objectDataEkatalog =<?php if(!empty($ekatalog_barang)){ echo $ekatalog_barang;}else{ echo '[]';}?>;
	//
	init_table_ekatalog(objectDataEkatalog);
});



function init_table_ekatalog(objectDataEkatalog){

	/* initialization handsontable */
	$("#master_mst_farmasi_tab_ekatalog").handsontable({
			stretchH: 'all',
			data:  objectDataEkatalog,
			rowHeaders:true,
			fillHandle: false,
			multiSelect :false,
			autoWrapRow :true,
			enterMoves :{row: 0, col: 1},
			dataSchema: {
				MEKABM_ISAKTIF:'1'

			},
			columns: [
				{data: 'MEKABM_TGL_AWAL', type: 'date', dateFormat:'dd/mm/yy'},
				{data: 'MEKABM_TGL_AKHIR', type: 'date',dateFormat:'dd/mm/yy'},
				{data: 'MEKABM_ISAKTIF', type: 'checkbox', textAlign:'center', checkedTemplate: '1',uncheckedTemplate: '0'}
			],
			colWidths: [150,150,100],
			colHeaders: ["Tanggal Awal", "Tanggal Akhir", "Status Aktif"],
			beforeKeyDown : function (event){

				/*if(event.keyCode === 46){ 
					//press del button 
					var confirm_delete = confirm("Anda yakin ingin menghapus data?");
					if(confirm_delete==true){
						removeRowEkatalog();
					}
				}*/

				if (event.altKey && event.keyCode == 13) {
				    insertRowEkatalog();
				}
			},
			afterChange: function(chg, src) {
					
					
			}

		});

		var ht = $('#master_mst_farmasi_tab_ekatalog').handsontable('getInstance');
	}
function insertRowEkatalog(){
	$('#master_mst_farmasi_tab_ekatalog').handsontable('alter', 'insert_row');
};

function removeRowEkatalog(){
	var ht = $('#master_mst_farmasi_tab_ekatalog').handsontable('getInstance');
	var sel = ht.getSelected();
	if(sel[0]!==''){ 
		$('#master_mst_farmasi_tab_ekatalog').handsontable('alter', 'remove_row',sel[0]);
		
	}
};

function selectedRowStokBarang(){
	var ht = $('#master_mst_farmasi_tab_ekatalog').handsontable('getInstance');
	var jumlah_baris = ht.countRows();
	$("#master_mst_farmasi_tab_ekatalog").handsontable("selectCell", jumlah_baris-1, 0);
};

function lakukan_simpan_ekatalog(){
	var checkKodeBarang = $(".kode_barang").val();
	if(checkKodeBarang==''){
		bootbox.alert('Maaf, anda harus menyimpan data master terlebih dahulu.');
		return false;
	}

	var r=confirm("Apa anda yakin ingin menyimpan data?");
	if (r==true){
		$.ajax({
		    url: '<?php echo site_url('master/mst_farmasi/simpanEkatalog') ?>',
		    type: 'POST',
		    data: {
		    	data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
		    	data_ekatalog:$('#master_mst_farmasi_tab_ekatalog').handsontable('getData')
		    },
		    dataType: 'json',
		    success: function(response) {
		        if(response.status==1){
					bootbox.alert("Data Ekatalog tersimpan.")
					update_init_ekatalog();
		        }else{
					bootbox.alert("Gagal menyimpan, Silakan ulangi lagi.")
					update_init_ekatalog();
		        }
		        return false;
		    }
		});
	}
}

function update_init_ekatalog(){
	
	$.ajax({
	   url: "<?php echo site_url('master/mst_farmasi/reload_tab_ekatalog') ?>/"+$(".kode_barang").val(),
	    dataType: 'json',
	    type: 'GET',
	    success: function (res) {
	      objectDataEkatalog=res;
	      init_table_ekatalog(objectDataEkatalog);
	    }
  	});
}

</script>

