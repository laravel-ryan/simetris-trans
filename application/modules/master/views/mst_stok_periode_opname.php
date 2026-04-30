<style type="text/css">
	
	.handsontable .currentRow {
		background-color: #E7E8EF;
		font-weight: bold;
	}
</style>


<br/>
<br/>
<h4>Master Periode Stok Opname</h4>
<br/>
<div class="row">

	<div class="span12 well">
		<table>
			<tr>
				<td nowrap="nowrap">
					<strong>Gudang/ Unit Instalasi : &nbsp;&nbsp;</strong>
				</td>
				<td  nowrap="nowrap" style="width:300px">	
					<select onChange="load_data_table()" class="select_unit_instalasi">
						<option></option>
						<?php 
						foreach ($mst_instalasi as $key => $value) {
							echo '<option value="'.$value['SGBRGM_KODE'].'">'.$value['SGBRGM_NAMA'].'</option>';
						}
						?>
					</select>
				</td>
			</tr>
		</table>
	</div>
</div>

<div class="row">

	<div id="tablecontent" class="span12 hide">
		<hr>
		<div class="pull-right">
			<p class="text-center label-msg"></p>
			<button class="btn btn-primary" onclick="insertRow()"  type="button" id="tambahrow" >Tambah </button>
			<a href="<?php echo site_url('/master/mst_stok_opname/tambahperiode') ?>" class="btn btn-primary btnBulkAdd hide" type="button" title="Tambah master periode untuk semua unit">Tambah Bulk </a>
			<button class="btn btn-success" onclick="simpan_data()" type="button" id="simpan">Simpan</button>
			<button class="btn btn-danger" onclick="hapus_data()" type="button" id="hapusdata">Hapus</button>
			<br>
			<br>
		</div>
		<br/>
		<br/>
		<div id="data_table" class="handsontable"></div>

		<div class="pull-right" id="navigatebottom">
			<br>
			<p class="text-center label-msg"></p>
			<br>
			<button class="btn btn-primary" onclick="insertRow()"  type="button" id="tambahrow" >Tambah </button>
			<a href="/master/mst_stok_opname/tambahperiode" class="btn btn-primary btnBulkAdd hide" type="button" title="Tambah master periode untuk semua unit">Tambah Bulk </a>
			<button class="btn btn-success" onclick="simpan_data()" type="button" id="simpan">Simpan</button>
			<button class="btn btn-danger" onclick="hapus_data()" type="button" id="hapusdata">Hapus</button>
			<br>
			<br>
			<br>
			<br>
		</div> 
	</div>
</div>

<br/>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
	<div class="spinner"></div>
</div>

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

		const scrollSmoothlyToBottom = (id) => {
			const element = $(`#${id}`);
			element.animate({
				scrollTop: element.prop("scrollHeight")
			}, 500);
		}

	});


	var objectData ;

	function ambil_data_periode(){
		$('#loading').modal('show');
		var unit_instalasi_kode = $('.select_unit_instalasi').select2("val");
		$.ajax({
			url: "<?php echo site_url('master/mst_stok_opname/loadDataStok') ?>/"+unit_instalasi_kode,
			dataType: "json",
			type: 'GET',
			success: function (respone) {
				objectData = respone;
				init_handsontable();
				$('#loading').modal('hide');
				if(unit_instalasi_kode=='<?php echo FARMASI_KODE_UNIT_GUDANG ?>'){
					$(".btnBulkAdd").removeClass("hide");
				}else{
					$(".btnBulkAdd").addClass("hide");
				}

			}
		});
	}


	function init_handsontable(){
		$("#tablecontent").removeClass("hide");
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

			rowHeaders:true,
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
			}	
			],
			colWidths: [ null, null, null],
			colHeaders: [ "Kode","Nama Periode", "Tanggal Awal", "Tanggal Akhir"],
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

					var cantdelete = ht.getDataAtRowProp(sel[0],'TPSTOK_KODE');

					if(cantdelete){
						alert("Maaf data ini tidak bisa dihapus karena telah digunakan pada stok opname!");
						//ambil_data_periode();
						return false;

					}

					var confirm_delete_harga = confirm("Anda yakin ingin menghapus data ini?");

					if(confirm_delete_harga==true){
						var sel = ht.getSelected();
						var kode_delete = ht.getDataAtRowProp(sel[0],'kode');
						$.ajax({
							url: "<?php echo site_url('master/mst_stok_opname/delete_periode_stok_opname') ?>/",
							type: 'POST',
							data:{id_delete:kode_delete},
							success: function (respone) {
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
					kode = ht.getDataAtRowProp(chg[0][0],'TPSTOK_KODE');
					if(kode){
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
									ht.setDataAtRowProp(chg[0][0],'tglAwal','');
									return false;
								}
							}
						}

						if(chg[0][1] == 'tglAwal' || chg[0][1] == 'tglAkhir' ) {
							//generateKode();
							
							var unit_instalasi_kode = $('.select_unit_instalasi').select2("val");
							if(unit_instalasi_kode && ht.getDataAtRowProp(chg[0][0],"tglAwal") && ht.getDataAtRowProp(chg[0][0],"tglAkhir")){ 
								
								var tglAwal_ = ht.getDataAtRowProp(chg[0][0],"tglAwal").split('/');
								var tglAkhir_ = ht.getDataAtRowProp(chg[0][0],"tglAkhir").split('/');
								var tglAwal_generate ='';
								tglAwal_generate = tglAwal_[0]+tglAwal_[1]+tglAwal_[2];
								var tglAwalCompare = tglAwal_[2]+tglAwal_[1]+tglAwal_[0];

								var tglAkhir_generate =''; 
								tglAkhir_generate = tglAkhir_[0]+tglAkhir_[1]+tglAkhir_[2];

								var tglAkhirCompare = tglAkhir_[2]+tglAkhir_[1]+tglAkhir_[0];

								if(tglAkhirCompare && tglAwalCompare > tglAkhirCompare ){
									alert("Maaf tanggal awal tidak boleh lebih besar dari tanggal akhir!");
									ht.setDataAtRowProp(chg[0][0],'tglAwal',ht.getDataAtRowProp(chg[0][0],"tglAkhir"));
									return false;
								}


								if(tglAkhirCompare < tglAwalCompare){
									alert("Maaf tanggal akhir tidak boleh lebih kecil dari tanggal awal!");
									ht.setDataAtRowProp(chg[0][0], 'tglAkhir',ht.getDataAtRowProp(chg[0][0],"tglAwal"));
									return false;
								}

								console.log(unit_instalasi_kode+tglAwal_generate+tglAkhir_generate);

								ht.setDataAtRowProp(chg[0][0], 'kode', unit_instalasi_kode+tglAwal_generate+tglAkhir_generate);

							}
						}
					}
				}
				
			}

		});


}

function insertRow(){
	$('#data_table').handsontable('alter', 'insert_row');
	document.getElementById("navigatebottom").scrollIntoView();
	selectLastRow();
};
function selectLastRow(){
	var ht = $('#data_table').handsontable('getInstance');
	var jumlah_baris = ht.countRows();
	
	$("#data_table").handsontable("selectCell", jumlah_baris-1, 1);
}

function removeRow(){
	var ht = $('#data_table').handsontable('getInstance');
	var sel = ht.getSelected();
	if(sel[0]!==''){ 
		$('#data_table').handsontable('alter', 'remove_row',sel[0]);
	}
}

function simpan_data(){
	var unit_instalasi_kode = $('.select_unit_instalasi').select2("val");
	
	var ht = $('#data_table').handsontable('getInstance');
	$.ajax({
		url: "<?php echo site_url('master/mst_stok_opname/simpan_periode_stok_opname') ?>",
		type: 'POST',
		data: {
			gudang_unit:unit_instalasi_kode,
			data_simpan: ht.getData(),
		},
	})
	.done(function(response) {
		console.log("success");
		
		
		if(response==1){
			$(".label-msg").html("Data tersimpan...");
			setTimeout(function (response) {
				$(".label-msg").html("");
			}, 2000);
			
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
		var kode_delete = ht.getDataAtRowProp(sel[0],'kode');
		var confirm_delete_harga = confirm("Anda yakin ingin menghapus data ini " +kode_delete+" ?");
	}else{
		alert("Silakan melakukan select pada tabe data terlebih dahulu!");
		return false;
	}

	if(confirm_delete_harga==true){
		
		$.ajax({
			url: "<?php echo site_url('master/mst_stok_opname/delete_periode_stok_opname') ?>/",
			type: 'POST',
			data:{id_delete:kode_delete},
			success: function (respone) {
				removeRow();			    	
			}
		});
	}else{
		//ambil_data_periode();
	}
}

function load_data_table(){
	ambil_data_periode();
	
}

</script>
