<br/>
<br/>
<h4>Master Periode Stok Opname Persediaan</h4>
<br/>

<div class="row">
	<div class="span3">
		<table>
			<tr>
				<td nowrap="nowrap">
					Gudang Persediaan : &nbsp;&nbsp;
				</td>
				<td  nowrap="nowrap" style="width:300px">	
					<select onChange="load_data_table()" class="select_unit_instalasi">
						<option></option>
						<?php 
						foreach ($mst_instalasi as $key => $value) {
							echo '<option value="'.$value['MGBP_KODE'].'">'.$value['MGBP_NAMA'].'</option>';
						}
						?>
					</select>
				</td>
			</tr>
		</table>
		
	</div>
	<div class="span12">
		<br/>
		<div id="data_table" class="handsontable"></div>
	</div>
</div>

<br/>
<br/>
<div class="btn-group">
	<button class="btn " onclick="insertRow()"  type="button" id="tambahrow" ><i class="icon-plus"></i> Tambah </button>
	<!-- <button class="btn " type="button" id="hapusHargaBarang"><i class="icon-trash"></i> Hapus</button> -->
	<button class="btn" onclick="simpan_data()" type="button" id="simpan"><i class="icon-envelope"></i> Simpan</button>
	<button class="btn" onclick="hapus_data()" type="button" id="hapusdata"><i class="icon-envelope"></i> hapus</button>
</div>
<span class="label label-success"></span>
<div style="font-size:10px;float:right">
	<b>Ctrl+Enter</b>:Tambah Row.	<b>Ctrl+Del</b>:Hapus Row. 
</div>
<br/>


<script type="text/javascript">


	$(document).ready(function () {
		$(".select_unit_instalasi").select2({
			width:'100%'
		}); 
		$(document).on("keydown", "body", function(event) {
			if(event.altKey  && event.keyCode==83){
				alert('Tombol simpan, belum dibuat');
				return false;
			}
		});


		var ht = $('#data_table').handsontable('getInstance');

	});


	var objectData ;

	function ambil_data_periode(){
		var unit_instalasi_kode = $('.select_unit_instalasi').select2("val");
		$.ajax({
			url: "<?php echo site_url('master/mst_stok_opname_persediaan/loadDataStok') ?>/"+unit_instalasi_kode,
			dataType: "json",
			type: 'GET',
			success: function (response) {
				objectData = response;
				init_handsontable();
				reNumberingTable();
			}
		});
	}


	function init_handsontable(){
		var ht = $('#data_table').handsontable('getInstance');
		if(ht){
			ht.destroy();
		}
		var kolom_number = function (instance, td, row, col, prop, value, cellProperties) {
			Handsontable.TextCell.renderer.apply(this, arguments);
			$(td).css({
				textAlign:'center'
			});
		};

		var unit_instalasi_kode = $('.select_unit_instalasi').select2("val");

	//objectData = <?php echo $temp_harga_barang; ?>;
	
	/* initialization handsontable */
	$("#data_table").handsontable({
		stretchH: 'all',
		data:  objectData,
		fillHandle: false,
		enterBeginsEditing :false,
		enterMoves :{row: 0, col: 1},
		autoWrapRow :true,
		outsideClickDeselects:false,
		dataSchema: {
			id: null,
			nama_periode: null,
			tglAwal: null,
			tglAkhir: null,
			MPSTOK_KODE: null,
			exists :0

		},
		columns: [
		{
			data: 'id', 
			type: 'text', 
			readOnly:true,
			type: {renderer: kolom_number}
		},
		{
			data: 'kode', 
			type: 'text',
			readOnly: true
		},
		{
			data: 'nama_periode', 
			type: 'text'
		},
		{
			data: 'tglAwal', 
			type: 'date',
			dateFormat: 'dd/mm/yy'
		},
		{
			data: 'tglAkhir', 
			type: 'date',
			dateFormat: 'dd/mm/yy',
			text:'dd/mm/YYYY'
		},
		{
			data: 'NAMA_STOCK_OPNAME', 
			type: 'text'
		}	
		],
		colWidths: [10, null, null, null],
		colHeaders: ["No", "Kode","Nama Periode", "Tanggal Awal", "Tanggal Akhir","Nama Stock Opname"],
		beforeKeyDown : function (event){
			var ht = $('#data_table').handsontable('getInstance');
			if (event.keyCode === 13 || event.keyCode === 9) {
				/* press enter and tab */
				var sel = ht.getSelected();
				if (sel[3]==11){
					insertRow();
				}
			}

			if(event.ctrlKey && event.keyCode === 46){ 
				/*press del button */
				var sel = ht.getSelected();
				var input_temp = ht.getDataAtCell(sel[0],sel[1]);

				var cantdelete = ht.getDataAtRowProp(sel[0],'TPSTOP_KODE');

				if(cantdelete){
					alert("Maaf data ini tidak bisa dihapus karena telah digunakan pada stok opname!");
						//ambil_data_periode();
						return false;

					}

					var confirm_delete_harga = confirm("Anda yakin ingin menghapus data ini?");

					if(confirm_delete_harga==true){
						var sel = ht.getSelected();
						var kode_delete = ht.getDataAtCell(sel[0],1);
						$.ajax({
							url: "<?php echo site_url('master/mst_stok_opname_persediaan/delete_periode_stok_opname') ?>/",
							type: 'POST',
							data:{id_delete:kode_delete},
							success: function (response) {
								removeRow();			    	
							}
						});
					}else{
						//ambil_data_periode();
					}
					
				}

				if (event.ctrlKey && event.keyCode == 13) {
					insertRow();
				}

				if (event.ctrlKey  && event.keyCode == 83) {
					//simpan_data();
				}

			},
			beforeChange:function(chg, src){
				if (src === 'edit') {
					var ht = $('#data_table').handsontable('getInstance');
					kode = ht.getDataAtRowProp(chg[0][0],'TPSTOP_KODE');
					if(kode && chg[0][1]!=='NAMA_STOCK_OPNAME'){
						alert('Maaf data ini tidak bisa diganti karena sudah digunakan di stok opname, jika anda ingin mengubah data ini silakan hubungi administrator.');
						return false;
					}
					
				}
			},
			afterChange: function(chg, src) {

				if (src === 'edit') {
					if (chg) {
						var ht = $('#data_table').handsontable('getInstance');
						
						if(chg[0][1] == 'tglAwal'){

							var _ls_date = ht.getDataAtCell(chg[0][0]-1,4);
							if(_ls_date){
								_ls_date = _ls_date.split('/');
								var last_date_before = _ls_date[2]+_ls_date[1]+_ls_date[0];
								var tglAwal_ = ht.getDataAtCell(chg[0][0],3).split('/');							
								var tglAwalCompare = tglAwal_[2]+tglAwal_[1]+tglAwal_[0];

								if(tglAwalCompare && tglAwalCompare <= last_date_before){
									alert("Tanggal Awal tidak boleh lebih kecil dari Tanggal Akhir pada periode sebelumnya");
									ht.setDataAtCell(chg[0][0], 3,'');
									return false;
								}
							}
						}

						if(chg[0][1] == 'tglAwal' || chg[0][1] == 'tglAkhir' ) {
							//generateKode();
							
							var unit_instalasi_kode = $('.select_unit_instalasi').select2("val");
							if(unit_instalasi_kode && ht.getDataAtCell(chg[0][0],3) && ht.getDataAtCell(chg[0][0],4)){ 
								
								var tglAwal_ = ht.getDataAtCell(chg[0][0],3).split('/');
								var tglAkhir_ = ht.getDataAtCell(chg[0][0],4).split('/');
								var tglAwal_generate ='';
								tglAwal_generate = tglAwal_[0]+tglAwal_[1]+tglAwal_[2];
								var tglAwalCompare = tglAwal_[2]+tglAwal_[1]+tglAwal_[0];

								var tglAkhir_generate =''; 
								tglAkhir_generate = tglAkhir_[0]+tglAkhir_[1]+tglAkhir_[2];

								var tglAkhirCompare = tglAkhir_[2]+tglAkhir_[1]+tglAkhir_[0];

								if(tglAkhirCompare && tglAwalCompare > tglAkhirCompare ){
									alert("Maaf tanggal awal tidak boleh lebih besar dari tanggal akhir!");
									ht.setDataAtCell(chg[0][0], 3,ht.getDataAtCell(chg[0][0],4));
									return false;
								}


								if(tglAkhirCompare < tglAwalCompare){
									alert("Maaf tanggal akhir tidak boleh lebih kecil dari tanggal awal!");
									ht.setDataAtCell(chg[0][0], 4,ht.getDataAtCell(chg[0][0],3));
									return false;
								}

								

								ht.setDataAtCell(chg[0][0], 1, unit_instalasi_kode+tglAwal_generate+tglAkhir_generate);

							}
						}
					}
				}
				
			}

		});

}

function insertRow(){
	$('#data_table').handsontable('alter', 'insert_row');
	reNumberingTable();
};

function removeRow(){
	var ht = $('#data_table').handsontable('getInstance');
	var sel = ht.getSelected();
	if(sel[0]!==''){ 
		$('#data_table').handsontable('alter', 'remove_row',sel[0]);
		reNumberingTable();
	}
}

function reNumberingTable(){
	var ht = $('#data_table').handsontable('getInstance');
	var jumlah_baris = ht.countRows()-1;
	for (var i =0 ; i <= jumlah_baris; i++) {
		ht.setDataAtCell(i, 0, i+1);
	};
}



function simpan_data(){
	var unit_instalasi_kode = $('.select_unit_instalasi').select2("val");
	
	var ht = $('#data_table').handsontable('getInstance');
	$.ajax({
		url: "<?php echo site_url('master/mst_stok_opname_persediaan/simpan_periode_stok_opname') ?>",
		type: 'POST',
		data: {
			gudang_unit:unit_instalasi_kode,
			data_simpan: ht.getData(),
		},
	})
	.done(function(respons) {
		console.log("success");
		$(".label-success").html("Data tersimpan...");
		setTimeout(function (respons) {
			$(".label-success").html("");
		}, 2000);
		if(respons==1){
			bootbox.alert('Data berhasil disimpan');
		}
	})
	.always(function() {
		$('#loading').modal('hide');
	});

}

function hapus_data(){
	var ht = $('#data_table').handsontable('getInstance');
	var sel = ht.getSelected();
	if(sel){	
		var confirm_delete_harga = confirm("Anda yakin ingin menghapus data ini?");
		if(confirm_delete_harga==true){
			var kode_delete = ht.getDataAtCell(sel[0],1);
			$.ajax({
				url: "<?php echo site_url('master/mst_stok_opname_persediaan/delete_periode_stok_opname') ?>/",
				type: 'POST',
				data:{id_delete:kode_delete},
				success: function (response) {
					removeRow();			    	
				}
			});
		}
	}else{
		alert("Silakan pilih baris yang ingin dihapus terlebih dahulu.");
	}
}

function load_data_table(){
	ambil_data_periode();
	
}

</script>
