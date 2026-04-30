<style type="text/css">
th.th_center{
	text-align: center;
}
</style>
<form id="frominputsupplier" METHOD="POST" Action="">
<div id="table_harga_barang" class="handsontable"></div>

<br/>
<br/>

<div style="font-size:10px;float:right">
<b>Alt+Enter</b>:Tambah Row. <b>Del</b>:Hapus Row
</div>
<br/>



<div class="btn-group">
	<button class="btn " type="button" id="tambahHargaBarang" ><i class="icon-plus"></i> Tambah </button>
	<!-- <button class="btn " type="button" id="hapusHargaBarang"><i class="icon-trash"></i> Hapus</button> -->
	<button class="btn" onclick="simpan_harga()" type="button" id="simpanHargaBarang"><i class="icon-envelope"></i> Simpan</button>
</div>
<span class="label label-success"></span>
</form>

<script type="text/javascript">


$(document).ready(function () {
	var select_penyedia;
	select_penyedia = $('#penyedia option:selected').text();
	var nama_petugas; 
	nama_petugas = $('#nama_petugas').val();
	
	var objectData ;
	
	objectData =  <?php echo $temp_harga_barang; ?>
	
	/* initialization handsontable */
	$("#table_harga_barang").handsontable({
			stretchH: 'all',
			data:  objectData,
			fillHandle: false,
			multiSelect :false,
			dataSchema: {
				id: null,
				penyedia: select_penyedia,
				tglAwal: null,
				tglAkhir: null,
				tarif: 0,
				hargaJual: 0,
				hargaDasar: 0,
				persen: 0,
				ppn: 0,
				lineTotal: 0,
				transaksi: null,
				petugas:nama_petugas,
				besaran_margin:0,
				nominal_ppn:0,
				netto:0

			},
			columns: [
				{data: 'id', type: 'text', align: 'center'},
				{data: 'penyedia', type: 'text', readOnly: true},
				{data: 'tglAwal', type: 'date',dateFormat: 'mm/dd/yy'},
				{data: 'tglAkhir', type: 'date',dateFormat: 'mm/dd/yy'},
				{data: 'hargaDasar', type: 'numeric', format: '0.00'},
				{data: 'persen', type: 'numeric'},
				{data: 'ppn', type: 'numeric'},
				{data: 'tarif', type: 'numeric', format: '0.00',readOnly:true},
				{data: 'hargaJual', type: 'numeric', format: '0.00',readOnly:true},
				{data: 'lineTotal', type: 'numeric'},
				{data: 'transaksi', type: 'numeric'},
				{data: 'petugas', type: 'text', readOnly:true, align:'center'}
			],
			colHeaders: ["No", "Penyedia", "Tanggal Awal", "Tanggal Akhir","Harga Dasar","Disc Persen","PPN","Tarif (Netto+PPN)","Harga Jual","Line Total","No Transaksi","Nama Petugas"],
			beforeKeyDown : function (event){

				if (event.keyCode === 13 || event.keyCode === 9) {
					/* press enter and tab */
					var sel = ht.getSelected();
					if (sel[3]==11){
						insertRow();
					}

				}

				if(event.keyCode === 46){ 
					/*press del button */
					var confirm_delete_harga = confirm("Anda yakin ingin menghapus harga?");
					if(confirm_delete_harga==true){
						removeRow();
					}
				}

				if (event.ctrlKey && event.keyCode == 13) {
				    insertRow();
				}
			},
			afterChange: function(chg, src) {
					countingTable(chg, src);
					
			}

	});

	var ht = $('#table_harga_barang').handsontable('getInstance');

	function countingTable(chg, src){
		if (src === 'edit') {
			if (chg) {
				if(chg[0][1] == 'hargaDasar' || chg[0][1] == 'persen' || chg[0][1] == 'ppn') {
					var discount_persen = ht.getDataAtCell(chg[0][0],5);
					var harga_dasar = ht.getDataAtCell(chg[0][0],4);
					var harga_ppn = ht.getDataAtCell(chg[0][0],6);
					
					var besaran_discount = harga_dasar * (discount_persen/100);
					var netto = harga_dasar - besaran_discount;
					ht.setDataAtRowProp(chg[0][0],"netto",netto);
					var besaran_ppn = netto * (harga_ppn/100);
					ht.setDataAtRowProp(chg[0][0],"nominal_ppn",besaran_ppn);
					var harga_pokok = netto + besaran_ppn;
					ht.setDataAtCell(chg[0][0], 7, harga_pokok);
					
					
					var besaran_margin ;
					$.ajax({
						url: "<?php echo site_url('master/mst_farmasi/checkMarginUmum') ?>",
						type: 'POST',
						dataType: 'json',
						data: {
							harga_pokok: harga_pokok,
						},
					})
					.done(function(res) {
						var persen_margin = res.persen_margin;
						var besaran_margin = res.harga_margin;
						ht.setDataAtRowProp(chg[0][0],"besaran_margin",besaran_margin);
						var harga_jual = harga_pokok + besaran_margin;
						ht.setDataAtCell(chg[0][0], 8, harga_jual);
						
					})
					.always(function(margin) {
						return false;
					});


				}
			}
		}
	}

	
	function insertRow(){
			 $('#table_harga_barang').handsontable('alter', 'insert_row');
			 reNumberingTable();
	};

	function removeRow(){
		var sel = ht.getSelected();
		if(sel[0]!==''){ 
			$('#table_harga_barang').handsontable('alter', 'remove_row',sel[0]);
			reNumberingTable();
		}
	}

	function reNumberingTable(){
		var jumlah_baris = ht.countRows();
		for (var i =0 ; i <= jumlah_baris; i++) {
			ht.setDataAtCell(i, 0, i+1);
			ht.setDataAtCell(i, 1, $('#penyedia option:selected').text());
		};
	}
	

});

function simpan_harga(){
	var ht = $('#table_harga_barang').handsontable('getInstance');
	$.ajax({
		url: "<?php echo site_url('master/mst_farmasi/save_harga_barang') ?>",
		type: 'POST',
		data: {
			option_data:'',
			data_simpan: ht.getData(),
		},
	})
	.done(function() {
		console.log("success");
		$(".label-success").html("Data tersimpan...");
		setTimeout(function () {
            $(".label-success").html("");
          }, 1000);
	})
	.always(function() {
		$('#loading').modal('hide');
	});

}

function load_data(){
		//var handsontable = $('#table_harga_barang').data('handsontable');
		$.ajax({
		   url: "<?php echo site_url('master/mst_farmasi/loadHargaBarang') ?>",
		    dataType: 'json',
		    type: 'GET',
		    success: function (res) {
		      return res;
		      
		    }
	  	});
	}

</script>

