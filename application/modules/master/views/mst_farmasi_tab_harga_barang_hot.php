<style type="text/css">
	th.th_center{
		text-align: center;
	}
</style>
<form id="frominputsupplier" METHOD="POST" Action="">
	<div id="table_harga_barang_hot" style="width:90%" class="handsontable"></div>

	<br/>
	<br/>

	<div style="font-size:10px;float:right">
		<!-- <b>Alt+Enter</b>:Tambah Row.  -->
	</div>
	<br/>



	<div class="btn-group">
		<button class="btn " type="button" onClick="insertRowHargaBarangHot()" id="tambahHargaBarang" ><i class="icon-plus"></i> Tambah Harga Barang HOT</button>
		<!-- <button class="btn " type="button" id="hapusHargaBarang"><i class="icon-trash"></i> Hapus</button> -->
		<button class="btn" onclick="simpan_tab_harga_barang_hot()" type="button" id="simpanHargaBarang"><i class="icon-envelope"></i> Simpan Harga Barang HOT</button>
	</div>
	<span class="label label-success"></span>
</form>

<script type="text/javascript">


	$(document).ready(function () {
		var objectDataHargaBarangHot ;
		objectDataHargaBarangHot = <?php if(!empty($tab_harga_barang_hot)){ echo $tab_harga_barang_hot;}else{ echo '[]';}?>;
		init_handontable_harga_barang_hot(objectDataHargaBarangHot);
	});

	function init_handontable_harga_barang_hot(objectDataHargaBarangHot){
		var select_penyedia;
		select_penyedia = $('#penyedia option:selected').text();
		var nama_petugas; 
		nama_petugas = $('#nama_petugas').val();


		var htTabHargaBarang = $('#table_harga_barang_hot').handsontable('getInstance');
		if(htTabHargaBarang){
			htTabHargaBarang.destroy();
		}
		/* initialization handsontable */
		$("#table_harga_barang_hot").handsontable({
			stretchH: 'all',
			data:  objectDataHargaBarangHot,
			fillHandle: false,
			multiSelect :false,
			rowHeaders:true,
			dataSchema: {
				
				REF_PENYEDIA_BARANG: select_penyedia,
				MTBMH_TGL_AWAL: '',
				MTBMH_TGL_AKHIR: '',
				MTBMH_HPP: 0,
				MTBMH_HARGA_JUAL: 0,
				hargaDasar: 0,
				MTBMH_DISKON: 0,
				MTBMH_PERSEN_PPN: 0,
				lineTotal: 0,
				MTBMH_NO_TRANS_AKHIR: null,
				PETUGAS:nama_petugas,
				besaran_margin:0,
				nominal_ppn:0,
				netto:0,
				MTBMH_ISAKTIF:'0'
			},
			columns: [
			{data: 'MTBMH_TGL_AWAL', type: 'date',dateFormat: 'dd/mm/yy'},
			{data: 'MTBMH_TGL_AKHIR', type: 'date',dateFormat: 'dd/mm/yy'},
			{data: 'MTBMH_HARGA', type: 'numeric', format: '0.00'},
			{data: 'PETUGAS', type: 'text', readOnly:true, align:'center'},
			{data: 'MTBMH_ISAKTIF', type: 'checkbox', textAlign:'center', checkedTemplate: '1',uncheckedTemplate: '0'}
			],
			colHeaders: ["Tanggal Awal", "Tanggal Akhir","Harga Jual","Nama Petugas","Aktif"],
			beforeKeyDown : function (event){

				if (event.keyCode === 13 || event.keyCode === 9) {
					/* press enter and tab */
					var sel = ht.getSelected();
					if (sel[3]==11){
						insertRowHargaBarangHot();
					}
				}

				if (event.ctrlKey && event.keyCode == 13) {
					insertRowHargaBarangHot();
				}
			},
			afterChange: function(chg, src) {
				countingTable(chg, src);
			}

		});

var ht = $('#table_harga_barang_hot').handsontable('getInstance');

function countingTable(chg, src){
	if (src === 'edit') {
		if (chg[0][1] == 'MTRFBM_ISAKTIF' && chg[0][3] == '1') {
			var data = [];
			for (var i = ht.countRows() - 1; i >= 0; i--) {
				if (i != chg[0][0]) {
					data.push([i,'MTRFBM_ISAKTIF','0']);
				};
			};
			ht.setDataAtRowProp(data,'by_system');
		};
		if (chg[0][1] == 'MTRFBM_TGL_AWAL') {
			var data = [];
			var tglawalarr = chg[0][3].split('/');
			var tglawal = new Date(tglawalarr[2],parseInt(tglawalarr[1],10)-1,parseInt(tglawalarr[0],10));
			var dataTglAkhir = ht.getDataAtCol(ht.propToCol('MTRFBM_TGL_AKHIR'));
			$.each(dataTglAkhir, function(index, val) {
				var tglakhirarr = val.split('/');
				var tglakhir = new Date(tglakhirarr[2],parseInt(tglakhirarr[1],10)-1,parseInt(tglakhirarr[0],10));
				if (index != chg[0][0] && val != '' && (+tglakhir >= +tglawal)) {
					var newtglakhir = new Date(tglawalarr[2],parseInt(tglawalarr[1],10)-1,parseInt(tglawalarr[0],10)-1);
					data.push([index,'MTRFBM_TGL_AKHIR',('0'+(newtglakhir.getDate())).slice(-2)+'/'+('0'+(newtglakhir.getMonth()+1)).slice(-2)+'/'+newtglakhir.getFullYear()]);
				};
			});
			ht.setDataAtRowProp(data,'by_system');
		};
	}
}
}
function insertRowHargaBarangHot(){
	$('#table_harga_barang_hot').handsontable('alter', 'insert_row');
	 // reNumberingTable();
	};

	function removeRowHargaBarang(){
		var sel = ht.getSelected();
		if(sel[0]!==''){ 
			$('#table_harga_barang_hot').handsontable('alter', 'remove_row',sel[0]);
		// reNumberingTable();
	}
}



function simpan_tab_harga_barang_hot(){
	var checkKodeBarangHargaBarang = $(".kode_barang").val();
	if(checkKodeBarangHargaBarang==''){
		bootbox.alert('Maaf, anda harus menyimpan data master terlebih dahulu.');
		return false;
	}

	var r=confirm("Apa anda yakin ingin menyimpan data?");
	if (r==true){
		$.ajax({
			url: '<?php echo site_url('master/mst_farmasi/simpanHargaBarangHot') ?>',
			type: 'POST',
			data: {
				data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
				data_harga_barang:$('#table_harga_barang_hot').handsontable('getData')
			},
			dataType: 'json',
			success: function(response) {
				if(response.status==1){
		        	/*$(".label-success").html("Data tersimpan...");
						setTimeout(function () {
			            $(".label-success").html("");
			        }, 3000);*/
		bootbox.alert("Berhasil menyimpan data.");
		update_init_harga_barang();
	}else{
		        	/*$(".label-success").html("Data gagal tersimpan...");
					setTimeout(function () {
			            $(".label-success").html("");
			        }, 3000);*/
		bootbox.alert("Gagal menyimpan data, silkan ulangi lagi.");
		update_init_harga_barang();
	}
	return false;
}
});
	}
}

function load_data(){
		//var handsontable = $('#table_harga_barang_hot').data('handsontable');
		$.ajax({
			url: "<?php echo site_url('master/mst_farmasi/loadHargaBarang') ?>",
			dataType: 'json',
			type: 'GET',
			success: function (res) {
				return res;

			}
		});
	}

	function update_init_harga_barang(){
		var checkKodeBarangHargaBarang = $(".kode_barang").val();
		$.ajax({
			url: "<?php echo site_url('master/mst_farmasi/reload_tab_harga_barang_hot') ?>/"+checkKodeBarangHargaBarang,
			dataType: 'json',
			type: 'GET',
			success: function (res) {
				objectDataHargaBarangHot=res;
				init_handontable_harga_barang_hot(objectDataHargaBarangHot);
			}
		});
	}

</script>

