<form id="formInputDPHO" METHOD="POST" Action=""> 
	<table class="tablefortab table table-bordered" >
		<tbody id="data_input">
			<tr>
				<td>
					<input  class="input-large namadpho" name="input_master_data_farmasi_dpho[namadpho]" style="width:400px"/>
					&nbsp;
					<button class="btn SimpanDPHO" onClick="javascript:SimpanDPHOObat()" type="button" id="SimpanDPHO"><i class="icon-envelope"></i> Simpan DPHO/BPJS</button>
				</td>
			</tr>    
		</tbody>
	</table>
</form>


<script type="text/javascript">
var callActionSimpanDPHO = 0;
	$(document).ready(function() {

		$(".namadpho").select2({
			initSelection: function(element, callback) {
				return $.ajax({
					type: "POST",
					url: "<?php echo site_url('master/mst_farmasi/cariDPHO'); ?>",
					dataType: 'json',
					data: {
						MDPHO_KODE: '<?php echo !empty($tab_nama_generik)?$tab_nama_dpho:''; ?>'
					}
				}).done(function(data) {
					callback(data[0]);
				});
			},
			minimumInputLength: 3,
			placeholder: 'Pilih nama obat DPHO',
			ajax: {
				url: "<?php echo site_url('master/mst_farmasi/cariDPHO'); ?>",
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
			callActionSimpanDPHO = 1;
			console.log(e.added);
			
		});
		<?php 
		if($tab_nama_generik){
			?>
			$('.namadpho').select2('val',<?php echo $tab_nama_dpho; ?>);
			<?php
		}
		?>
		


	});

	function SimpanDPHOObat(){
	
		var checkKodeBarangHargaBarang = $(".kode_barang").val();
		if(checkKodeBarangHargaBarang==''){
			$("#btnAksiSimpan").click();
			callActionSimpanDPHO = 1;
			return false;
		}
		$("#loading").modal('show');
		var r=confirm("Apa anda yakin ingin menyimpan data?");
		if (r==true){
			actionSimpanDPHO();
		}
	}

	function actionSimpanDPHO(){
		var checkKodeBarangHargaBarang = $(".kode_barang").val();
		var theID = $(".namadpho").select2('data').id;
		var theSelection = $(".namadpho").select2('data').text;
		$.ajax({
			url: '<?php echo site_url('master/mst_farmasi/simpanDPHO') ?>',
			type: 'POST',
			data: {
				kodeBarang:checkKodeBarangHargaBarang,
				id: theID,
				text:theSelection
			},
			dataType: 'json',
			success: function(response) {

				if(response.status==1 && checkKodeBarangHargaBarang!=''){
					bootbox.alert("Berhasil menyimpan data.");
				}
				$(".SimpanDPHO").prop('disabled', false);
				$("#loading").modal('hide');
				callActionSimpanDPHO=0;
				return false;
			}
		});
	}

</script>
