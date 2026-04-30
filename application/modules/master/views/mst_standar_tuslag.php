 <br/>
 <br/>
 <div class="row">
 	<div class="span3">
 		<legend>Standar Tuslag</legend>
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
 		url: "<?php echo site_url('master/mst_tuslag/load_seting_tuslag') ?>/"+kode,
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
 			MSTUSLAG_KODE:null,
			MST_UNIT_INST_MINS_KODE:null,
			ST_GD_BR_MDS_SGBRGM_KODE:null,
			MSTUSLAG_JNS_OBAT:null,
			MSTUSLAG_TGL_AWAL:null,
			MSTUSLAG_TGL_AKHIR:null,
			MSTUSLAG_STATUS:null,
			MSTUSLAG_NILAI:null,
			MSTUSLAG_ISAKTIF:null,
			MSTUSLAG_LASTUPDATE:null,
			MSTUSLAG_USERUPDATE:null,
 			EDITED: 0
 		},
 		columns: [
 		{
 			data: 'id', 
 			type: 'text', 
 			readOnly:true,
 			type: {renderer: kolom_number}
 		},{
 			data: 'MSTUSLAG_KODE', 
 			type: 'text', 
 			readOnly:true,
 			type: {renderer: kolom_number}
 		},
 		{	
 			data:'INSTALASI',
 			type: {renderer: myAutocompleteRenderer, editor: Handsontable.AutocompleteEditor},
		      options: {items: 10}, //`options` overrides `defaults` defined in bootstrap typeahead
		      source: function (query, process) {
		      	$.ajax({
		      		url: "<?php echo site_url('master/mst_tuslag/load_instalasi') ?>",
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
		  	data:'GUDANG',
		  	type: {renderer: myAutocompleteRenderer, editor: Handsontable.AutocompleteEditor},
		      options: {items: 10}, //`options` overrides `defaults` defined in bootstrap typeahead
		      source: function (query, process) {
		      	$.ajax({
		      		url: "<?php echo site_url('master/mst_tuslag/load_gudang_unit') ?>",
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
		  	data:'JENIS_OBAT',
		  	type: {renderer: myAutocompleteRenderer, editor: Handsontable.AutocompleteEditor},
		      options: {items: 10}, //`options` overrides `defaults` defined in bootstrap typeahead
		     source: ["Barang Jadi", "Barang Racikan"],
		      strict: true
		  },
{		  	data: 'MSTUSLAG_TGL_AWAL', 
		  	type: 'date',
		  	dateFormat: 'dd/mm/yy'
		  },{
		  	data: 'MSTUSLAG_TGL_AKHIR', 
		  	type: 'date',
		  	dateFormat: 'dd/mm/yy'
		  },{
		  	data:'STATUS_TUSLAG',
		  	type: {renderer: myAutocompleteRenderer, editor: Handsontable.AutocompleteEditor},
		      options: {items: 10}, //`options` overrides `defaults` defined in bootstrap typeahead
		      source: ["Dikenakan Tuslag", "Tidak dikenakan Tuslag"],
		      strict: true
		  },{
		  	data: 'MSTUSLAG_NILAI', 
		  	type: 'numeric'
		  },
		  ],
		  colHeaders: ["No", "KODE","Instalasi","Unit/ Gudang","Jenis Obat","Tanggal Awal","Tanggal Akhir","Status Tuslag","Nilai Tuslag"],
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
		  		var confirm_ = confirm("Anda yakin ingin menghapus data ini?");
		  		if(confirm_==true){
		  			var sel = ht.getSelected();
		  			var kode_delete = ht.getDataAtCell(sel[0],1);

		  			$.ajax({
		  				url: "<?php echo site_url('master/mst_tuslag/delete_standar_tuslag') ?>",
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
		  			if(chg[0][1] == 'INSTALASI' || chg[0][1] == 'GUDANG'|| chg[0][1] == 'JENIS_OBAT'|| chg[0][1] == 'MSTUSLAG_TGL_AWAL'|| chg[0][1] == 'STATUS_TUSLAG' || chg[0][1] == 'MSTUSLAG_TGL_AKHIR' || chg[0][1] == 'MSTUSLAG_NILAI') {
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

	var confirm_simpan = confirm("Anda yakin ingin menyimpan data?");
		if(confirm_simpan==true){
		var ht = $('#data_table').handsontable('getInstance');
		$(".label-success").html("Menyimpan data...");

		$.ajax({
			url: "<?php echo site_url('master/mst_tuslag/simpan_standar_tuslag') ?>",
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
			load_data();
		})
		.always(function() {
			$('#loading').modal('hide');
		});
	}

}



</script>
