<form id="formInputNamaGenerik" METHOD="POST" Action=""> 
	<table class="tablefortab table table-bordered" >
		<thead>
			<tr>
				<th>Nama Generik</th>
			</tr>
		</thead>
		<tbody id="data_input">
			<tr>
				<td>
					<input  class="input-large namagenerik" name="input_master_data_farmasi_generik[namagenerik]" style="width:400px"/>
					&nbsp;
					<button class="btn simpanNamaGenerik" onClick="javascript:simpanNamaGenerikObat()" type="button" id="simpanNamaGenerik"><i class="icon-envelope"></i> Simpan Nama Generik</button>
				</td>
			</tr>    
		</tbody>
	</table>
</form>


<script type="text/javascript">
var callActionSimpanNamaGenerik = 0;
var theIDGenerik = '';
var theSelectionGenerik = '';
	$(document).ready(function() {

		$(".namagenerik").select2({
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
			callActionSimpanNamaGenerik = 1;
			console.log(e.added);
			
		});
		<?php 
		if($tab_nama_generik){
			?>
			$('.namagenerik').select2('val',<?php echo $tab_nama_generik; ?>);
			<?php
		}
		?>
		


	});

	function simpanNamaGenerikObat(){
	
		$("#loading").modal('show');
		var checkKodeBarangHargaBarang = $(".kode_barang").val();
		if(checkKodeBarangHargaBarang==''){
			// $("#btnAksiSimpan").click();
			callActionSimpanNamaGenerik = 1;
			theIDGenerik = $(".namagenerik").select2('data').id;
			theSelectionGenerik = $(".namagenerik").select2('data').text;
			bootbox.alert("Data generik akan disimpan bersamaan dengan simpan master barang.");
			$("#loading").modal('hide');
			return false;
		}
		var r=confirm("Apa anda yakin ingin menyimpan data?");
		if (r==true){
			actionSimpanNamaGenerik();
		}
	}

	function actionSimpanNamaGenerik(){
		var checkKodeBarangHargaBarang = $(".kode_barang").val();
		theIDGenerik = $(".namagenerik").select2('data').id;
		theSelectionGenerik = $(".namagenerik").select2('data').text;
		$.ajax({
			url: '<?php echo site_url('master/mst_farmasi/simpanGenerikBarang') ?>',
			type: 'POST',
			data: {
				kodeBarang:checkKodeBarangHargaBarang,
				id: theIDGenerik,
				text:theSelectionGenerik
			},
			dataType: 'json',
			success: function(response) {

				if(response.status==1 && checkKodeBarangHargaBarang!=''){
					bootbox.alert("Berhasil menyimpan data.");
					theIDGenerik ='';
					theSelectionGenerik='';
				}

				$(".simpanNamaGenerik").prop('disabled', false);
				$("#loading").modal('hide');
				callActionSimpanNamaGenerik=0;
				return false;
			}
		});
	}

</script>
