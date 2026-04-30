<form id="frominputstokbarang" METHOD="POST" Action=""> 
<table class=" table table-bordered" style="cursor: pointer;">
<thead>
    <tr>
        <th>No</th>
        <th>Gudang/Unit</th>
        <th>Min Stok</th>
        <th>Max Stok</th>
        <th>Jumlah Masuk</th>
        <th>Jumlah Keluar</th>
        <th>Sisa Stok</th>
        <th>Rata Per Hari</th>
    </tr>
</thead>
<tbody id="data_input_stok_barang">
	<?php 
	if($temp_session_stok_barang){
		$index = 0;
		foreach ($temp_session_stok_barang as $keys => $values) {
		$index ++;
	?>
	<tr>
		<td><?php echo $index ?></td>
		<td>
			<select class="gaweselect2" id="gaweselect2_" name="input_master_data_farmasi_stok_barang_<?php echo $index ?>[gudangunit]">
				<option></option>
				<?php 
					foreach ($gudang_unit as $key => $value) {
						if($value['MST_UNIT_INSTALASI_MINS_KODE'] == $values['gudangunit']){
							echo '<option selected value="'.$value['MST_UNIT_INSTALASI_MINS_KODE'].'">'.$value['SGBRGM_NAMA'].'</option>';
						}else{ 
							echo '<option value="'.$value['MST_UNIT_INSTALASI_MINS_KODE'].'">'.$value['SGBRGM_NAMA'].'</option>';
						}
					}
				 ?>
			</select>
		</td>
		<td><input class="nomber" value="<?php echo $values['min_stok_barang'] ; ?>" type="text" value="" name="input_master_data_farmasi_stok_barang_<?php echo $index ?>[min_stok_barang]"/></td>
		<td><input class="nomber" value="<?php echo $values['max_stok_barang'] ; ?>" type="text" value="" name="input_master_data_farmasi_stok_barang_<?php echo $index ?>1[max_stok_barang]"/></td>
		<td><input class="nomber" value="<?php echo $values['jumlah_masuk_stok'] ; ?>" type="text" value="" name="input_master_data_farmasi_stok_barang_<?php echo $index ?>1[jumlah_masuk_stok]"/></td>
		<td><input class="nomber" value="<?php echo $values['jumlah_keluar_stok'] ; ?>" type="text" value="" name="input_master_data_farmasi_stok_barang_<?php echo $index ?>[jumlah_keluar_stok]"/></td>
		<td><input class="nomber" value="<?php echo $values['sisa_stok'] ; ?>" type="text" value="" name="input_master_data_farmasi_stok_barang_<?php echo $index ?>[sisa_stok]"/></td>
		<td><input class="nomber" value="<?php echo $values['rata_per_hari_stok'] ; ?>" type="text" value="" name="input_master_data_farmasi_stok_barang_<?php echo $index ?>[rata_per_hari_stok]"/></td>

	</tr>    
	<?php 
		}

	}else{ 
	?>
	<!-- <tr>
		<td>1</td>
		<td>
			<select class="gaweselect2" id="gaweselect2_" name="input_master_data_farmasi_stok_barang_1[gudangunit]">
				<option></option>
				<?php 
					foreach ($gudang_unit as $key => $value) {
						echo '<option value="'.$value['MST_UNIT_INSTALASI_MINS_KODE'].'">'.$value['SGBRGM_NAMA'].'</option>';
					}
				 ?>
			</select>
		</td>
		<td><input class="nomber" type="text" value="" name="input_master_data_farmasi_stok_barang_1[min_stok_barang]"/></td>
		<td><input class="nomber" type="text" value="" name="input_master_data_farmasi_stok_barang_1[max_stok_barang]"/></td>
		<td><input class="nomber" type="text" value="" name="input_master_data_farmasi_stok_barang_1[jumlah_masuk_stok]"/></td>
		<td><input class="nomber" type="text" value="" name="input_master_data_farmasi_stok_barang_1[jumlah_keluar_stok]"/></td>
		<td><input class="nomber" type="text" value="" name="input_master_data_farmasi_stok_barang_1[sisa_stok]"/></td>
		<td><input class="nomber" type="text" value="" name="input_master_data_farmasi_stok_barang_1[rata_per_hari_stok]"/></td>
	</tr> -->
	<?php 
	} ?>
</tbody>
</table>
</form>

<!--  template append row -->
<table style="display:none">
<tbody id="tamplate_append_stok_barang" style="display:none" class="sembunyi">
	<tr>
		<td>blanko</td>
		<td>
			<select class="gaweselect2" id="gaweselect2_" name="input_master_data_farmasi_stok_barang_blanko[gudangunit]">
				<option></option>
				<?php 
					foreach ($gudang_unit as $key => $value) {
						echo '<option value="'.$value['MST_UNIT_INSTALASI_MINS_KODE'].'">'.$value['SGBRGM_NAMA'].'</option>';
					}
				 ?>
			</select>
		</td>
		<td><input class="nomber" type="text" value="" name="input_master_data_farmasi_stok_barang_blanko[min_stok_barang]"/></td>
		<td><input class="nomber" type="text" value="" name="input_master_data_farmasi_stok_barang_blanko[max_stok_barang]"/></td>
		<td><input class="nomber" type="text" value="" name="input_master_data_farmasi_stok_barang_blanko[jumlah_masuk_stok]"/></td>
		<td><input class="nomber" type="text" value="" name="input_master_data_farmasi_stok_barang_blanko[jumlah_keluar_stok]"/></td>
		<td><input class="nomber" type="text" value="" name="input_master_data_farmasi_stok_barang_blanko[sisa_stok]"/></td>
		<td><input class="nomber" type="text" value="" name="input_master_data_farmasi_stok_barang_blanko[rata_per_hari_stok]"/></td>

	</tr>      
</tbody>
</table>

<div class="btn-group">
	<button class="btn " type="button" id="btn-tambah-stok-gudang"><i class="icon-plus"></i> Tambah </button>
	<button class="btn " type="button" id="btnHapus_stok_barang"><i class="icon-trash"></i> Hapus</button>
	<button class="btn " type="button" id="btn-simpan-stok-gudang"><i class="icon-envelope"></i> Simpan</button>
</div>
<script type="text/javascript">
$(document).ready(function() { 

	$(document).on("click", "#btn-simpan-stok-gudang", function(event) {
		$.ajax({
		            url: '<?php echo site_url('master/mst_farmasi/save_stok_barang') ?>',
		            type: 'POST',
		            data: $('#frominputstokbarang').serialize(),
		            dataType: 'json',
		            success: function(response) {
		                return true;
		            }
		        });
		        return false;
		});

});
</script>