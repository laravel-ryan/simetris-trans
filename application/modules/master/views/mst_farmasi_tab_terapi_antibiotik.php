<style type="text/css">
th.th_center{
	text-align: center;
}
</style>
<form id="fromJenisTerapiAntibiotik" METHOD="POST" Action="">
	<div id="master_barang_jenis_terapi_antibiotik" style="width:80%" class="handsontable"></div>

	<br/>
	<br/>

	<div style="font-size:10px;float:right">
		<!-- <b>Alt+Enter</b>:Tambah Row. <b>Del</b>:Hapus Row -->
	</div>
	<br/>


	<div class="btn-group">
		<button class="btn " type="button" onClick="insertRowTerapiAntibiotik()"  ><i class="icon-plus"></i> Tambah </button>
		<button class="btn" onclick="simpan_jenis_terapi_antibiotik()" type="button" id="simpanHargaBarang"><i class="icon-envelope"></i> Simpan</button>
	</div>
	<span class="label label-success"></span>
</form>

<script type="text/javascript">
	var $hotJenisTerapiAntibiotik = $("#master_barang_jenis_terapi_antibiotik");
	var $hotJenisTerapiAntibiotikInstance ;
	var objectDataTerapiAntibiotik ;
	objectDataTerapiAntibiotik=<?php if(!empty($tab_jenis_terapi_antibiotik)){ echo $tab_jenis_terapi_antibiotik;}else{ echo '[]';}?>;
	$(document).ready(function () {
		initHtJenisTerapiAntibiotik();
		
		$(".tabs-18").click(function() { 
	   		loadJenisTerapiAntibiotik();	
		    return false;
		});
	});

	function loadJenisTerapiAntibiotik(){
		$.ajax({
			url: '<?php echo site_url('master/mst_farmasi/loadJenisTerapiAntibiotikByKode') ?>',
			type: 'POST',
			data: {
				data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
			},
			dataType: 'json',
			success: function(response) {
				$hotJenisTerapiAntibiotikInstance.loadData(response);
				objectDataTerapiAntibiotik = response;
			}
		});
	}

	function myAutocompleteRenderer(instance, td, row, col, prop, value, cellProperties) {
		Handsontable.AutocompleteCell.renderer.apply(this, arguments);
		td.title = 'Silakan tulis untuk mencari';
	}

	function getTanggal(jenis) {
		var today = new Date();
		var dd = today.getDate();
		var mm = today.getMonth()+1; //January is 0!
		var yyyy = today.getFullYear();
		if(dd<10){
			dd = '0'+dd;
		} 
		if(mm<10){
			mm = '0'+mm;
		} 
		if (jenis == 'akhir') { // tambahkan 5 tahun
			yyyy += 10;
		}
		return dd+'/'+mm+'/'+yyyy;
	}

	function initHtJenisTerapiAntibiotik(){
		/* initialization handsontable */
		$hotJenisTerapiAntibiotik.handsontable({
			stretchH: 'all',
			data:  [],
			rowHeaders:true,
			fillHandle: false,
			multiSelect :false,
			width:1200,
			dataSchema: {
				REF_JNS_TRP_ANTBTK_RJTA_KODE:'',
				MTBM_ISAKTIF:'1',
				MTBM_TGL_AWAL: getTanggal(),
				MTBM_TGL_AKHIR: getTanggal('akhir')
			},
			columns: [
			{	
				data:'REF_JNS_TRP_ANTBTK_RJTA_KODE',
				type: {renderer: myAutocompleteRenderer, editor: Handsontable.AutocompleteEditor},
			      options: {items: 10}, //`options` overrides `defaults` defined in bootstrap typeahead
			      source: function (query, process) {
			      	$.ajax({
			      		url: "<?php echo site_url('master/mst_farmasi/load_ref_jenis_antibiotik') ?>",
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
			  },
			  {data: 'MTBM_TGL_AWAL', type: 'date',dateFormat: 'dd/mm/yy'},
			  {data: 'MTBM_TGL_AKHIR', type: 'date',dateFormat: 'dd/mm/yy'},
			  {data: 'MTBM_ISAKTIF', type: 'checkbox', checkedTemplate: '1',uncheckedTemplate: '0'}
			  ],
			  colWidths: [100,100,100,10],
			  colHeaders: ["Jenis Antibiotik",  "Tanggal Awal", "Tanggal Akhir","Aktif",],
			  beforeKeyDown : function (event){
			  	if (event.altKey && event.keyCode == 13) {
				    //insertRowTerapiAntibiotik();
				}
			},
			afterChange: function(chg, src) {


			}

		});

		$hotJenisTerapiAntibiotikInstance = $hotJenisTerapiAntibiotik.handsontable('getInstance');
	}

	function insertRowTerapiAntibiotik(){
		$('#master_barang_jenis_terapi_antibiotik').handsontable('alter', 'insert_row');
		selectedRowTerapiAntibiotik();
	};

	function removeRowAntibiotik(){
		var ht = $('#master_barang_jenis_terapi_antibiotik').handsontable('getInstance');
		var sel = ht.getSelected();
		if(sel[0]!==''){ 
			$('#master_barang_jenis_terapi_antibiotik').handsontable('alter', 'remove_row',sel[0]);

		}
	}

	function selectedRowTerapiAntibiotik(){
		var ht = $('#master_barang_jenis_terapi_antibiotik').handsontable('getInstance');
		var jumlah_baris = ht.countRows();
		$("#master_barang_jenis_terapi_antibiotik").handsontable("selectCell", jumlah_baris-1, 0);
	}


	function simpan_jenis_terapi_antibiotik(){
		var checkJenisTerapiAntibiotik = $(".kode_barang").val();
		if(checkJenisTerapiAntibiotik==''){
			bootbox.alert('Maaf, anda harus menyimpan data master terlebih dahulu.');
			return false;
		}

		var r=confirm("Apa anda yakin ingin menyimpan data?");
		if (r==true){
			$.ajax({
				url: '<?php echo site_url('master/mst_farmasi/simpan_ref_jenis_antibiotik') ?>',
				type: 'POST',
				data: {
					data_master:$('#formaddmasterbarangfarmasi').serializeObject(),
					data_jenis_terapi_antibiotik:$('#master_barang_jenis_terapi_antibiotik').handsontable('getData')
				},
				dataType: 'json',
				success: function(response) {
					if(response.status==1){
						bootbox.alert("Data berhasil tersimpan!");
						loadJenisTerapiAntibiotik();
					}else{
						bootbox.alert("Gagal menyimpan data, silakan ulangi lagi!");
					}
					return false;
				}
			});
		}
	}
</script>

