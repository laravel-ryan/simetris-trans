<form id="formInputinteraksiObat" METHOD="POST" Action=""> 
	<table class=" table table-bordered formtambahInteraksiObat" style="display:none;background-color:whitesmoke" >
		<thead>
			<tr>
				<th></th>
			</tr>
		</thead>
		<tbody id="data_input">
			<tr>
				<td>
					<input  class="input-large interaksiObat" name="input_master_data_farmasi_generik[interaksiObat]" style="width:"/>			
				</td>
			</tr>   
			<tr>
				<td>
					<textarea placeholder="Notes" name="notesInteraksiObat" id="notesInteraksiObat" rows="10"></textarea>
				</td>
			</tr> 
			<tr>
				<td>
					<button class="btn simpanInteraksiObat" onClick="javascript:simpanInteraksiObatObat()" type="button" id="simpanInteraksiObat"><i class="icon-envelope"></i> Simpan Interaksi Obat</button>
					<button class="btn cancelInteraksiObat" onClick="javascript:cancelSimpanInteraksiObatObat()" type="button" id="cancelInteraksiObat"><i class="icon-remove"></i> Batal</button>
				</td>
			</tr>  
		</tbody>
	</table>

	<table class=" table table-bordered bikiniBottom" >
		<thead>
			<tr>
				<th>Interaksi Obat</th>
			</tr>
		</thead>
		<tbody id="data_input">
			<tr>
				<td>
					<button class="btn tambahInterkasiObatT" onClick="javascript:tambahInterkasiObat()" type="button" id="tambahInterkasiObatR"><i class="icon-envelope"></i> Tambah Interaksi Obat</button>
					<button class="btn hapusInteraksiObat" onClick="hapusInteraksiObatObat()" type="button" id="hapusInteraksiObat"><i class="icon-trash"></i> Hapus Interaksi Obat</button>
				</td>
			</tr>    
			<tr>
				<td>
					<div id="tableInteraksiObat" style="width:95%" class="handsontable"></div>
				</td>
			</tr>    
		</tbody>
	</table>
</form>

<script type="text/javascript">
	
	var tempPos;
	$(document).ready(function() {
		var objecDataInteraksiObat ;
		objecDataInteraksiObat = <?php if(!empty($tab_interaksi_obat)){ echo $tab_interaksi_obat;}else{ echo '[]';}?>;
		initInteraksiObat(objecDataInteraksiObat);

		$(".interaksiObat").select2({
			initSelection: function(element, callback) {
				return $.ajax({
					type: "POST",
					url: "<?php echo site_url('master/mst_farmasi/cariGenerik'); ?>",
					dataType: 'json',
					data: {
						RGBRGM_KODE: (element.val())
					}
				}).done(function(data) {
					callback(data[0]);
				});
			},
			minimumInputLength: 2,
			placeholder: 'Ketik Nama Generik',
			createSearchChoice: function(term, data) {
				return {id:term, text:term};
			},
			ajax: {
				url: "<?php echo site_url('master/mst_farmasi/cariGenerik'); ?>",
				dataType: 'json',
				type: 'post',
				data: function(term, page) {
					return {
						q: term
					};
				},
				results: function(data, page) {
					return {
						results: data
					};
				}
			}
		}).on('change', function(e){
			console.log(e.added);
			
		});

		
		

	});
	function tambahInterkasiObat(){
		$(".formtambahInteraksiObat").show("slow");
		$('html, body').animate({scrollTop:700}, 'slow');
	}
	function cancelSimpanInteraksiObatObat(){
		$(".formtambahInteraksiObat").hide("slow");
	}
	function simpanInteraksiObatObat(){
		var checkKodeBarangHargaBarang = $(".kode_barang").val();
		if(checkKodeBarangHargaBarang==''){
			bootbox.alert('Maaf, anda harus menyimpan data master terlebih dahulu.');
			return false;
		}
		var idGenerikObat = $(".namagenerik").select2('data').id;
		if(!idGenerikObat){
			bootbox.alert('Maaf obat ini belum memiliki generik obat, silakan seting generik obat terlebih dahulu.');
			return false;	
		}

		var r=confirm("Apa anda yakin ingin menyimpan data?");
		if (r==true){
			
			var theID = $(".interaksiObat").select2('data').id;
			var theSelection = $(".interaksiObat").select2('data').text;
			$.ajax({
				url: '<?php echo site_url('master/mst_farmasi/simpanInteraksiObat') ?>',
				type: 'POST',
				data: {
					idGenerikObat:idGenerikObat,
					kodeBarang:checkKodeBarangHargaBarang,
					id: theID,
					text:theSelection,
					notes:$("#notesInteraksiObat").val(),
				},
				dataType: 'json',
				success: function(response) {
					if(response==1){
						bootbox.alert("Berhasil menyimpan data.");
					}else{
						bootbox.alert("Terjadi kesalahan penyimpanan data.");
					}
					$(".simpaninteraksiObat").prop('disabled', false);
					getDataInteraksiObat();
					$(".formtambahInteraksiObat").hide("slow");
					return false;
				}
			});
		}
	}


	function removeRow(){
		
		if(tempPos[0]!==''){ 
			$('#tableInteraksiObat').handsontable('alter', 'remove_row',tempPos[0]);
		}
	}

	function hapusInteraksiObatObat(){
		var checkKodeBarangHargaBarang = $(".kode_barang").val();
		if(checkKodeBarangHargaBarang==''){
			bootbox.alert('Maaf, anda harus menyimpan data master terlebih dahulu.');
			return false;
		}
		var r=confirm("Apa anda yakin ingin menghapus data?");
		if (r==true){
			var ht = $('#tableInteraksiObat').handsontable('getInstance');
			var REF_GNRK_BRG_KODE_A = ht.getDataAtRowProp(tempPos[0],'REF_GNRK_BRG_KODE_A');
			var REF_GNRK_BRG_KODE_B = ht.getDataAtRowProp(tempPos[0],'REF_GNRK_BRG_KODE_B');
			removeRow();
		
			$.ajax({
				url: '<?php echo site_url('master/mst_farmasi/hapusInteraksiObat') ?>',
				type: 'POST',
				data: {
					REF_GNRK_BRG_KODE_A:REF_GNRK_BRG_KODE_A,
					REF_GNRK_BRG_KODE_B:REF_GNRK_BRG_KODE_B
				},
				dataType: 'json',
				success: function(response) {
					if(response==1){
						bootbox.alert("Data berhasil dihapus.");
					}else{
						bootbox.alert("Terjadi kesalahan penghapusan data.");
					}
					
					return false;
				}
			});
		}
	}


	function initInteraksiObat(objecDataInteraksiObat){

		/* initialization handsontable */
		$("#tableInteraksiObat").handsontable({
			stretchH: 'all',
			data:  objecDataInteraksiObat,
			rowHeaders:true,
			fillHandle: false,
			multiSelect :false,
			autoWrapRow :true,
			readOnly:true,
			enterMoves :{row: 0, col: 1},
			dataSchema: {
				STATUSFORNAS:'1'

			},
			columns: [
			{data: 'RGBRGM_NAMA_A', type: 'text',},
			{data: 'RGBRGM_NAMA_B', type: 'text',},
			{data: 'MIBRGM_CATATAN', type: 'text',}
			],
			colWidths: [50,50,100],
			colHeaders: ["Generik Obat", "Generik Obat Interaksi", "Notes"],
			beforeKeyDown : function (event){
				if (event.altKey && event.keyCode == 13) {
					insertRowFornas();
				}
			},
			afterSelection: function(r, c, r2, c2) {
				tempPos = $('#tableInteraksiObat').handsontable('getInstance').getSelected();

			},

		});

		var ht = $('#tableInteraksiObat').handsontable('getInstance');
	}

	function getDataInteraksiObat(){
		var idGenerikObat = $(".namagenerik").select2('data').id;
		if(idGenerikObat){
			$.ajax({
				url: '<?php echo site_url('master/mst_farmasi/getDataInteraksiObat') ?>',
				type: 'POST',
				data: {
					kodeBarangGenerik:idGenerikObat
				},
				dataType: 'json',
				success: function(response) {
					objecDataInteraksiObat = response;
					initInteraksiObat(objecDataInteraksiObat);
					return false;
				}
			});
		}
	}

	

</script>


