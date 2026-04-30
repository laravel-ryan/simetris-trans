<div class="row">
	<div class="subheader span4" style="text-align: left;">
		<span class="blinker">STANDAR EMBALASE</span>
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

 function load_data(){
 	$.ajax({
 		url: "<?php echo site_url('master/mst_tuslag/load_seting_embalase') ?>",
 		dataType: "json",
 		type: 'GET',
 		success: function (respone) {
 			objectData = respone;
 			init_handsontable();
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
 		rowHeaders: true,
 		dataSchema: {
			SER_ID: null,
			SER_TGL_AWAL: null,
			SER_TGL_AKHIR: null,
			REF_JENIS_PELAYANAN_RJPLY_KODE: null,
			SER_JENIS_R_OBAT: null,
			SER_NOMINAL_EMBALACE: null,
 			EDITED: 0,
 			NEW: 1,
 		},
 		columns: [
 		{
 			data: 'SER_ID', 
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
		      		url: "<?php echo site_url('master/mst_tuslag/load_jenis_pelayanan') ?>",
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
		  	data:'JENIS_R_OBAT',
		  	type: {renderer: myAutocompleteRenderer, editor: Handsontable.AutocompleteEditor},
		      options: {items: 10}, //`options` overrides `defaults` defined in bootstrap typeahead
		     source: ["Resep Non Racikan", "Resep Racikan"],
		      strict: true
		  },
{		  	data: 'SER_TGL_AWAL', 
		  	type: 'date',
		  	dateFormat: 'dd/mm/yy'
		  },{
		  	data: 'SER_TGL_AKHIR', 
		  	type: 'date',
		  	dateFormat: 'dd/mm/yy'
		  },{
		  	data: 'SER_NOMINAL_EMBALACE', 
		  	type: 'numeric'
		  },
		  ],
		  colHeaders: ["KODE","JENIS PELAYANAN","JENIS RESEP","TANGGAL AWAL","TANGGAL AKHIR","NOMINAL EMBALASE"],
		  beforeKeyDown : function (event){
		  	var ht = $('#data_table').handsontable('getInstance');
		  	if (event.keyCode === 13 || event.keyCode === 9) {
		  		/* press enter and tab */
		  		var sel = ht.getSelected();
		  		if (sel[3]==11){
		  			insertRow();
		  		}
		  	} else if(event.ctrlKey && event.keyCode === 46){ 
		  		/*press del button */
		  		var confirm_ = confirm("Anda yakin ingin menghapus data ini?");
		  		if(confirm_==true){
		  			// var sel = ht.getSelected();
		  			// var kode_delete = ht.getDataAtCell(sel[0],1);

		  			// $.ajax({
		  			// 	url: "<?php echo site_url('master/mst_tuslag/delete_standar_tuslag') ?>",
		  			// 	type: 'POST',
		  			// 	data:{id_delete:kode_delete},
		  			// 	success: function (respone) {
		  			// 		removeRow();
		  			// 	}
		  			// });


		  		}
		  	} else if (event.ctrlKey && event.keyCode == 13) {
		  		insertRow();
		  	} else if (event.ctrlKey  && event.keyCode == 83) {

		  	}
		  },
		  afterChange: function(chg, src) {

		  	if (src === 'edit' || src === 'paste' ) {
		  		if (chg) {
		  			if(chg[0][1] != chg[0][2]) {
		  				var ht = $('#data_table').handsontable('getInstance');
		  				var kode_exist = $('#data_table').handsontable('getDataAtRowProp', chg[0][0], 'SER_ID');
		  				console.log(kode_exist);
		  				if(kode_exist){
		  					ht.setDataAtRowProp(chg[0][0],"EDITED",1, 'by_system');
		  				}

		  			}


		  		}
		  	}

		  }

		});

}

function insertRow(){
	$('#data_table').handsontable('alter', 'insert_row');
};

function removeRow(){
	var ht = $('#data_table').handsontable('getInstance');
	var sel = ht.getSelected();
	if(sel[0]!==''){ 
		$('#data_table').handsontable('alter', 'remove_row',sel[0]);
	}
}

function simpan_data(){

	var confirm_simpan = confirm("Anda yakin ingin menyimpan data?");
		if(confirm_simpan==true){
		var ht = $('#data_table').handsontable('getInstance');
		gShowLoading('Menyimpan Data')

		$.ajax({
			url: "<?php echo site_url('master/mst_tuslag/simpan_standar_embalase') ?>",
			type: 'POST',
			data: {
				data_simpan: ht.getData(),
			},
		})
		.done(function(respone) {
			if (respone.status == '1') {
				$(".label-success").html("Data berhasil tersimpan...");
				setTimeout(function (respons) {$(".label-success").html("");}, 1000);
				load_data();
			} else {
				$(".label-success").html(respone.msg);
			}
		})
		.always(function() {
			$('#loading').modal('hide');
			gHideLoading()
		});
	}

}



</script>
