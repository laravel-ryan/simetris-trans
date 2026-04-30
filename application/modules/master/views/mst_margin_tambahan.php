 
<br/>
<br/>
<legend>Seting Margin Tambahan</legend>
<br/>

<br/>
<form id="form_margin_barang_medis" METHOD="POST" Action="<?php echo site_url('master/mst_margin_barang/saveMarginBarang') ?>">
	<!-- table  -->
	<div id="countainer_margin_barang_medis" class="row-fluid">
		<table class="table table-bordered table-striped table-hover " style="cursor: pointer;">
			<thead>
				<th>No</th>
				<th>Kode</th>
				<th>Jenis Margin</th>
				<th>Status Tuslag</th>
				<th>Status Margin</th>

			</thead>
			<tbody>
				<?php 
				$in=0;
				foreach ($jenis_margin as $key => $value_margin) {
					$in++;
					echo '<tr class="value" data-jenismargin="'.$value_margin->RJM_KODE.'|'.$value_margin->RJM_NAMA.'">';
					echo '<td>'.$in.'</td>';
					echo '<td>'.$value_margin->RJM_KODE.'</td>';
					echo '<td>'.$value_margin->RJM_NAMA.'</td>';
					if($value_margin->RJM_STATUS_TUSLAG==1){
						$status_ = "Dikenai tuslag";
					}else if($value_margin->RJM_STATUS_TUSLAG==2){
						$status_ = "Tidak dikenai tuslag";
					}
					echo '<td>'.$status_.'</td>';
					if($value_margin->RJM_SETTING_MARGIN==1){
						$status_margin = "Dari harga dasar";
					}else if($value_margin->RJM_SETTING_MARGIN==2){
						$status_margin = "Harga dasar ditambahkan prosentase Margin";
					}
					echo '<td>'.$status_margin.'</td>';					
					echo '</tr>';
				}
				?>
			</tbody>
		</table>
		<br/>
		<br/>
		<div class="blockbawah" style="display:none">
			<b>Jenis Margin : <span id="jenis_margin_selected" ></span></b>
		</div>
		<input type="hidden" name="id_jenis_margin_selected" class="input-large" readonly id="id_jenis_margin_selected" />
		<br/><br/>
		<div id="data_table" class="handsontable">
	</div>

	<br/>
<br/>
<div class="btn-group tombol_margin_tambahan" style="display:none">
	<button class="btn " onclick="insertRow()"  type="button" id="tambahrow" ><i class="icon-plus"></i> Tambah </button>
	<!-- <button class="btn " type="button" id="hapusHargaBarang"><i class="icon-trash"></i> Hapus</button> -->
	<button class="btn" onclick="simpan_data()" type="button" id="simpanHargaBarang"><i class="icon-envelope"></i> Simpan</button>
	<span style="margin-left:20px" class="label label-success"></span>
</div>
<div class="blockbawah" style="display:none">
<div style="font-size:10px;float:right">
<b>Ctrl+Enter</b>:Tambah Row.	<b>Ctrl+Del</b>:Hapus Row. 
</div>
<br/>
</div>
</form>


<script type="text/javascript">


$(document).ready(function () {

	 $(document).on('click', 'tr.value',function() {
	 	var jenismargin = $(this).data('jenismargin').split('|');
        njupuk_data(jenismargin[0]);
        $('#jenis_margin_selected').html(jenismargin[1]);
        $('#id_jenis_margin_selected').val(jenismargin[0]);
        $('.tombol_margin_tambahan').css("display", "block");
        $('.blockbawah').css("display", "block");

    });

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

function njupuk_data(kode){
	
	$.ajax({
	   url: "<?php echo site_url('master/mst_margin_barang/load_margin_tambahan') ?>/"+kode,
	   	dataType: "json",
	    type: 'GET',
	    success: function (respone) {
	    	objectData = respone;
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

	
	/* initialization handsontable */
	$("#data_table").handsontable({
			stretchH: 'all',
			data:  objectData,
			fillHandle: false,
			multiSelect :false,
			dataSchema: {
				id:null,
				SMT_ID: null,
				SMT_RJM_KODE: null,
				SMT_TGL_AWAL: null,
				SMT_TGL_AKHIR: null,
				SMT_ISPERSEN: null,
				SMT_BESAR_MARGIN :0,
				SMT_ISAKTIF :1

			},
			columns: [
				{
					data: 'id', 
					type: 'text', 
					readOnly:true,
					type: {renderer: kolom_number}
				},
				{
					data: 'SMT_ID', 
					type: 'text', 
					readOnly:true
				},
				{
					data: 'SMT_TGL_AWAL', 
					type: 'date',
					dateFormat: 'dd/mm/yy'
				},
				{
					data: 'SMT_TGL_AKHIR', 
					type: 'date',
					dateFormat: 'dd/mm/yy'
				},
				{
					data:'SMT_ISPERSEN',
					type: "checkbox",
			        checkedTemplate: '1',
			        uncheckedTemplate: '0'

				},
				{
					data:'SMT_BESAR_MARGIN',
					type:'numeric'

				}
			],
			colWidths: [5,5, null, null, 3],
			colHeaders: ["No", "Kode","Tanggal Awal","Tanggal Akhir", "% ", "Jumlah"],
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
					var confirm_delete_harga = confirm("Anda yakin ingin menghapus data ini?");
					if(confirm_delete_harga==true){
						var sel = ht.getSelected();
						var kode_delete = ht.getDataAtCell(sel[0],1);
						$.ajax({
						   url: "<?php echo site_url('master/mst_margin_barang/delete_margin_tambahan') ?>/",
						    type: 'POST',
						    data:{id_delete:kode_delete},
						    success: function (respone) {
									removeRow();			    	
						    }
					  	});


					}
				}

				if (event.ctrlKey && event.keyCode == 13) {
				    insertRow();
				}

				if (event.ctrlKey  && event.keyCode == 83) {
					//simpan_data();
				}
			},
			afterChange: function(chg, src) {

				if (src === 'edit') {
					if (chg) {
						if(chg[0][1] == 'tglAwal' || chg[0][1] == 'tglAkhir' ) {
							//generateKode();
							var ht = $('#data_table').handsontable('getInstance');
							var unit_instalasi_kode = $('.select_unit_instalasi').select2("val");
							if(unit_instalasi_kode && ht.getDataAtCell(chg[0][0],3) && ht.getDataAtCell(chg[0][0],4)){ 
								var tglAwal_ = ht.getDataAtCell(chg[0][0],3).split('/');
								var tglAkhir_ = ht.getDataAtCell(chg[0][0],4).split('/');
								var tglAwal_generate ='';
								tglAwal_generate = tglAwal_[0]+tglAwal_[1]+tglAwal_[2];
								var tglAkhir_generate =''; 
								tglAkhir_generate = tglAkhir_[0]+tglAkhir_[1]+tglAkhir_[2];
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
	var jumlah_baris = ht.countRows();
	for (var i =0 ; i <= jumlah_baris; i++) {
		ht.setDataAtCell(i, 0, i+1);
	};
}

function simpan_data(){
	
	var jenis_margin = $("#id_jenis_margin_selected").val();
	var ht = $('#data_table').handsontable('getInstance');
	$(".label-success").html("Menyimpan data...");
	$.ajax({
		url: "<?php echo site_url('master/mst_margin_barang/simpan_margin_tambahan') ?>",
		type: 'POST',
		data: {
			jenis_margin_selected:jenis_margin,
			data_simpan: ht.getData(),
		},
	})
	.done(function(respone) {
		$(".label-success").html("Data berhasil tersimpan...");
		setTimeout(function (respons) {$(".label-success").html("");}, 1000);
		setTimeout(njupuk_data($('#id_jenis_margin_selected').val()), 1000);
		
		if(respone==1){
			//alert('Data berhasil disimpan');
		}
	})
	.always(function() {
		$('#loading').modal('hide');
	});

}



</script>
