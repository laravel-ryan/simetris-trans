 <br/>
 <br/>
 <div class="row">
 	<div class="span3">
 		<legend>Standar Margin Cara Bayar</legend>
 	</div>
 </div>
 <br/>
 <br/>
 <div class="row">
 	<div class="span12">
 		<div id="data_table" class="handsontable"></div>
 		<br/>
 		<br/>
 		<br/>
 		<div class="btn-group tombol_margin_tambahan">
 			<button class="btn " onclick="insertRow()"  type="button" id="tambahrow" ><i class="icon-plus"></i> Tambah </button>
 			<button class="btn" onclick="simpan_data()" type="button" id="simpanHargaBarang"><i class="icon-envelope"></i> Simpan</button>
 			<span style="margin-left:20px" class="label label-success"></span>
 		</div>
 		<div class="blockbawah">
 			<div style="font-size:10px;float:right">
 				<b>Ctrl+Enter</b>:Tambah Row.	<b>Ctrl+Del</b>:Hapus Row. 
 			</div>
 			<br/>
 		</div>
 	</div>
 </div>


 <script type="text/javascript">


 $(document).ready(function () {
 	var ht = $('#data_table').handsontable('getInstance');
 	load_data('01');

 });


 var objectData ;
 var objectJenisMargin;

 function load_data(kode){
 	$.ajax({
 		url: "<?php echo site_url('master/mst_margin_barang/load_seting_margin_cara_bayar') ?>/"+kode,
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

 	function myAutocompleteRenderer(instance, td, row, col, prop, value, cellProperties) {
 		Handsontable.AutocompleteCell.renderer.apply(this, arguments);
 		td.title = 'Silakan tulis untuk mencari';
 	}


 	/* initialization handsontable */
 	$("#data_table").handsontable({
 		stretchH: 'all',
 		data:  objectData,
 		fillHandle: false,
 		multiSelect :false,
 		dataSchema: {
 			id:null,
 			REF_CARA_BAYAR_RCB_KODE: null,
 			REF_JENIS_MARGIN_RJM_KODE: null,
 			MSJM_ISAKTIF: null,
 			RCB_NAMA: null,
 			RJM_NAMA: null,
 			EDITED: 0
 		},
 		columns: [
 		{
 			data: 'id', 
 			type: 'text', 
 			readOnly:true,
 			type: {renderer: kolom_number}
 		},{
 			data: 'KODE', 
 			type: 'text', 
 			readOnly:true,
 			type: {renderer: kolom_number}
 		},
 		{	
 			data:'RCB_NAMA',
 			type: {renderer: myAutocompleteRenderer, editor: Handsontable.AutocompleteEditor},
		      options: {items: 10}, //`options` overrides `defaults` defined in bootstrap typeahead
		      source: function (query, process) {
		      	$.ajax({
		      		url: "<?php echo site_url('master/mst_margin_barang/load_jenis_jaminan') ?>",
		      		dataType: 'json',
		      		type: 'POST',
		      		data: {
		      			query: query
		      		},
		      		success: function (response) {
		      			process(response);
		      		}
		      	});
		      },
		      strict: true
		  },{
		  	data:'RJM_NAMA',
		  	type: {renderer: myAutocompleteRenderer, editor: Handsontable.AutocompleteEditor},
		      options: {items: 10}, //`options` overrides `defaults` defined in bootstrap typeahead
		      source: function (query, process) {
		      	$.ajax({
		      		url: "<?php echo site_url('master/mst_margin_barang/load_jenis_margin') ?>",
		      		dataType: 'json',
		      		type: 'POST',
		      		data: {
		      			query: query
		      		},
		      		success: function (response) {
		      			process(response);
		      		}
		      	});
		      },
		      strict: true
		  }
		  ],
		  colWidths: [5,10,null,null],
		  colHeaders: ["No", "RCB_KODE","Cara Bayar/ Jaminan","Jenis Margin"],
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
		  				url: "<?php echo site_url('master/mst_margin_barang/delete_standar_margin_cara_bayar') ?>",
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

		  	}
		  },
		  afterChange: function(chg, src) {

		  	if (src === 'edit') {
		  		if (chg) {
					if(chg[0][1] == 'RCB_NAMA' || chg[0][1] == 'RJM_NAMA' ) {
					var ht = $('#data_table').handsontable('getInstance');
					var kode_exist = ht.getDataAtCell(chg[0][0],1);
					if(kode_exist){
						ht.setDataAtRowProp(chg[0][0],"EDITED",1);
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
	var ht = $('#data_table').handsontable('getInstance');
	$(".label-success").html("Menyimpan data...");

	$.ajax({
		url: "<?php echo site_url('master/mst_margin_barang/simpan_standar_margin_cara_bayar') ?>",
		type: 'POST',
		data: {
			data_simpan: ht.getData(),
		},
	})
	.done(function(respone) {
		$(".label-success").html("Data berhasil tersimpan...");
		setTimeout(function (respons) {$(".label-success").html("");}, 1000);
		
		
		if(respone==1){
			setTimeout(function (respons) {$(".label-success").html("");}, 1000);
		}else if(respone==2){
			setTimeout(function (respons) {$(".label-success").html("");}, 1000);
		}else{
			alert('Terjadi duplikasi data, silakan periksa input anda.');
			setTimeout(function (respons) {$(".label-success").html("");}, 1000);
		}
	})
	.always(function() {
		$('#loading').modal('hide');
	});

}



</script>
