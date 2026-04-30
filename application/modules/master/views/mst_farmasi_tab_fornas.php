<style type="text/css">
	th.th_center{
		text-align: center;
	}
</style>
<form id="from_mst_farmasi_tab_formularium" METHOD="POST" Action="">
	<div id="master_mst_farmasi_tab_fornas" style="width:80%" class="handsontable"></div>

	<br/>
	<br/>

	<div style="font-size:10px;float:right">
		<!-- <b>Alt+Enter</b>:Tambah Row. <b>Del</b>:Hapus Row -->
	</div>
	<br/>

	<div class="btn-group">
		<button class="btn " type="button" onClick="insertRowFornas()"  ><i class="icon-plus"></i> Tambah Fornas </button>
		<!-- <button class="btn " type="button" id="hapusHargaBarang"><i class="icon-trash"></i> Hapus</button> -->
		<button class="btn" onClick="action_simpan_fornas()" type="button" id="simpan_formularium"><i class="icon-envelope"></i> Simpan Fornas</button>
	</div>
	<span class="label label-success"></span>
</form>
<script type="text/javascript">

	var callActionSimpanFornas = false;
	$(document).ready(function () {
		var objectDataFornas ;
		objectDataFornas =<?php if(!empty($fornas_stok_gudang)){ echo $fornas_stok_gudang;}else{ echo '[]';}?>;

		init_table_fornas(objectDataFornas);
	});
	function init_table_fornas(objectDataFornas){

		/* initialization handsontable */
		$("#master_mst_farmasi_tab_fornas").handsontable({
			stretchH: 'all',
			data:  objectDataFornas,
			rowHeaders:true,
			fillHandle: false,
			multiSelect :false,
			autoWrapRow :true,
			enterMoves :{row: 0, col: 1},
			dataSchema: {
				STATUSFORNAS:'1'

			},
			columns: [
				{data: 'NAMA_FORNAS_KEMKES', type: 'autocomplete', source: function (query, process) {
					$.ajax({
						url: "<?php echo site_url('master/mst_farmasi/cariFornasKemkes'); ?>",
						dataType: 'json',
						type: 'POST',
						data: {
							q: query
						},
						success: function (response) {
							process(response);
							return;
						}
					});

				}},
				{data: 'DATA_AWAL_FORNAS', type: 'date', dateFormat:'dd/mm/yy'},
				{data: 'DATA_AKHIR_FORNAS', type: 'date',dateFormat:'dd/mm/yy'},
				{data: 'STATUSFORNAS', type: 'checkbox', textAlign:'center', checkedTemplate: '1',uncheckedTemplate: '0'}
				],
			colWidths: [400,150,100],
			colHeaders: ["NAMA BARANG FORNAS KEMKES","Tanggal Awal", "Tanggal Akhir", "Status Aktif"],
			beforeKeyDown : function (event){

				/*if(event.keyCode === 46){ 
					//press del button 
					var confirm_delete = confirm("Anda yakin ingin menghapus data?");
					if(confirm_delete==true){
						removeRowFornas();
					}
				}*/

				if (event.altKey && event.keyCode == 13) {
					insertRowFornas();
				}
			},
			afterChange: function(chg, src) {


			}

		});

		var ht = $('#master_mst_farmasi_tab_fornas').handsontable('getInstance');
	}
	function insertRowFornas(){
		$('#master_mst_farmasi_tab_fornas').handsontable('alter', 'insert_row');
	};

	function removeRowFornas(){
		var ht = $('#master_mst_farmasi_tab_fornas').handsontable('getInstance');
		var sel = ht.getSelected();
		if(sel[0]!==''){ 
			$('#master_mst_farmasi_tab_fornas').handsontable('alter', 'remove_row',sel[0]);

		}
	};

	function selectedRowStokBarang(){
		var ht = $('#master_mst_farmasi_tab_fornas').handsontable('getInstance');
		var jumlah_baris = ht.countRows();
		$("#master_mst_farmasi_tab_fornas").handsontable("selectCell", jumlah_baris-1, 0);
	};

	function action_simpan_fornas(){
		var checkKodeBarang = $(".kode_barang").val();
		if(checkKodeBarang==''){
			callActionSimpanFornas = 1;
			bootbox.alert("Data fornas akan tersimpan setelah Anda menekan tombol simpan pada navigasi di atas");
			return false;
		}else{
			callActionSimpanFornas = 0;
		}

		var r=confirm("Apa anda yakin ingin menyimpan data?");
		if (r==true){
			actionSimpanFornas();
		}
	}

	function actionSimpanFornas(){
		$.ajax({
			url: '<?php echo site_url('master/mst_farmasi/simpanFornas') ?>',
			type: 'POST',
			data: {
				data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
				data_fornas:$('#master_mst_farmasi_tab_fornas').handsontable('getData')
			},
			dataType: 'json',
			success: function(response) {
				if(response.status==1){
					bootbox.alert("Data Fornas tersimpan.")
					update_init_fornas();
				}else{
					bootbox.alert("Gagal menyimpan, Silakan ulangi lagi.")
					update_init_fornas();
				}
				return false;
			}
		});
	}

	function update_init_fornas(){

		$.ajax({
			url: "<?php echo site_url('master/mst_farmasi/reload_tab_fornas') ?>/"+$(".kode_barang").val(),
			dataType: 'json',
			type: 'GET',
			success: function (res) {
				objectDataFornas=res;
				init_table_fornas(objectDataFornas);
			}
		});
	}

</script>

