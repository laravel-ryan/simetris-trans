<br/>

<div class="row" >
	<div class="span12">
		<div class="row-fluid">
			<div class="span12">
				<legend>Stok Barang Gudang</legend>
			</div>
		</div>
	</div>

	<div class="span12">
		<select class="input_gudang_id" id="input_gudang_id" name="input_gudang_id">
				<option></option>
				<?php 
					foreach ($gudang_unit as $key => $value) {
							echo '<option value="'.$value['MST_UNIT_INSTALASI_MINS_KODE'].'">'.$value['SGBRGM_NAMA'].'</option>';
					}
				 ?>
			</select>
		<br/>
		<br/>

		<div id="load_data_table" style='text-align:left' class="load_data_table"></div>
		<div id="data_table" style='text-align:left' class="handsontable"></div>

		<br/>
		<div class="span3">
			
		</div>
		<div class="span2"></div>	

		<br/>
	</div>
</div>
<div id="loading" class="modal active hide" role="dialog" aria-hidden="false" data-backdrop="static" data-keyboard="false">
    <div class="spinner"></div>
    <div class="div-notif">
        <span id="notif" class="label label-important"></span>
    </div>
</div>



<script type="text/javascript">
$(document).ready(function () {
	$('#input_gudang_id').change(function() {
		ambil_data_list_barang();
	});
});

var objectData ;
objectData = [];



function ambil_data_list_barang(){
	var input_gudang_id = $('#input_gudang_id').val();
	if(input_gudang_id==''){
		var ht = $('#data_table').handsontable('getInstance');
	 	if(ht){
	 		ht.destroy();
	 	}
		return false;
	}
	$("#load_data_table").html('Loading data');
	$.ajax({
		url: "<?php echo site_url('master/mst_farmasi/load_list_stok_barang') ?>",
		dataType: "json",
		type: 'POST',
		data : {
			mins_id:input_gudang_id,
		},
		success: function (respone) {
			objectData = respone;
			init_handsontable();
		}
	});
}

function init_handsontable(){
	$("#load_data_table").html(' ');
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
		enterBeginsEditing :false,
		enterMoves :{row: 0, col: 1},
		autoWrapRow :true,
		rowHeaders:true,
		outsideClickDeselects:false,	
		dataSchema: {
			id: null,
			CHECKED:"no",
			HARGA_SATUAN:0,
			QTY_BELI:0,
			JUMLAH_HARGA:0,
			DISC:0,
			LINE_TOTAL:0,
			IS_PERSEN:"0"

		},
		columns: [
		{
			data: 'MBMDS_KODE', 
			type: 'text',
			readOnly:true
		},
		{
			data: 'MBMDS_NAMA_DAGANG', 
			type: 'text',
			readOnly:true
		},
		{
			data: 'MSTOKBM_JML_STOCK', 
			type: 'numeric',
			readOnly:true
		}

		],
		//colWidths: [null, 25, 80, 144,65, null, null,65, 20, 55,65,120, null, null, null,null],
		colHeaders: ["Kode Barang", "Nama Barang","Stok Barang"],
			beforeKeyDown : function (event){
				var ht = $('#data_table').handsontable('getInstance');
				
				var sel = ht.getSelected();
				if (event.ctrlKey && event.keyCode==13){
					insertRow();
					var jumlah_baris = ht.countRows();
					$("#data_table").handsontable("selectCell", sel[0]+1, 2);
					return false;
				}

				if(event.ctrlKey && event.keyCode === 46){ 
					hapus_data();
				}

				if (event.keyCode == 13) {
				   if(sel[3]===3){

				   	$('.search_item').val(ht.getDataAtRowProp(sel[0],'MBMDS_NAMA_DAGANG'));
				   	$('#tempKodeUnitGudang').val($('#kode_gudang_unit').val());
				   	$('.myModalListBarang').modal('show');
					
					setTimeout(function(){
			            ambil_barang_medis();
			        }, 300);

				   	
				   }
				}


			},
		afterChange: function(chg, src) {
		  	if (src === 'edit') {
				if (chg) {
					var ht = $('#data_table').handsontable('getInstance');
					if(chg[0][1] == 'QTY_BELI' || chg[0][1] == 'HARGA_SATUAN' || chg[0][1] == 'IS_PERSEN'  || chg[0][1] == 'DISC' ) {

						
					}
				}
			}

		  }

		});

	

}




</script>